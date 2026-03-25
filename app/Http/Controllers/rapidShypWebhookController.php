<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\rapidShypService;

class RapidShypWebhookController extends Controller
{
    protected $rapidShypService;

    public function __construct(rapidShypService $rapidShypService)
    {
        $this->rapidShypService = $rapidShypService;
    }

    /**
     * Handle webhook from RapidShyp for tracking updates.
     *
     * DB reference:
     *   orders.admin_order_sts  : 0=Not Confirmed, 1=Confirmed, 2=Processing,
     *                             3=Shipped, 4=Delivered, 5=Returned,
     *                             6=Refunded, 7=Cancelled
     *   orders.order_status     : 1=Order Placed, 2=Processing, 3=Shipped,
     *                             4=Delivered, 5=Cancelled
     *   order_logs.order_sts    : 1=Order Placed, 2=Confirmed, 3=Payment Received,
     *                             4=Processing, 5=Shipped, 6=Delivered,
     *                             7=Returned, 8=Refunded, 9=Cancelled
     */
    public function handleTrackingUpdate(Request $request)
    {
        try {
            Log::info('RapidShyp webhook received', ['payload' => $request->all()]);

            // ── 1. Extract payload ───────────────────────────────────────────────
            $orderNumber       = $request->input('orderId');
            $awb               = $request->input('awb');
            $status            = $request->input('status');
            $statusDescription = $request->input('statusDescription');
            $timestamp         = $request->input('timestamp');
            $location          = $request->input('location');
            $remarks           = $request->input('remarks');

            if (!$orderNumber || !$status) {
                Log::error('RapidShyp webhook missing required fields', ['payload' => $request->all()]);
                return response()->json(['success' => false, 'message' => 'Missing required fields: orderId or status'], 400);
            }

            // ── 2. Find order ────────────────────────────────────────────────────
            $order = DB::table('orders')->where('order_number', $orderNumber)->first();

            if (!$order) {
                Log::error('RapidShyp webhook - order not found', ['order_number' => $orderNumber]);
                return response()->json(['success' => false, 'message' => 'Order not found'], 404);
            }

            // ── 3. Build tracking history entry ─────────────────────────────────
            $trackingEntry = [
                'status'             => $status,
                'status_description' => $statusDescription ?? $status,
                'location'           => $location,
                'remarks'            => $remarks,
                'timestamp'          => $timestamp ?? Carbon::now()->toDateTimeString(),
            ];

            $trackingHistory   = json_decode($order->tracking_history ?? '[]', true) ?? [];
            $trackingHistory[] = $trackingEntry;

            // ── 4. Base update (always applied) ─────────────────────────────────
            $updateData = [
                'current_status'     => strtolower($status),
                'status_description' => $statusDescription ?? $status,
                'tracking_history'   => json_encode($trackingHistory),
                'updated_at'         => Carbon::now(),
            ];

            // Update AWB if provided and not already set
            if (!empty($awb) && empty($order->awb_number)) {
                $updateData['awb_number']            = $awb;
                $updateData['rapidshyp_tracking_id'] = $awb;
            }

            // ── 5. Status-specific logic ─────────────────────────────────────────
            // Only move forward in the lifecycle (never regress to a lower status).
            $logStatus   = null;   // order_logs.order_sts value
            $currentSts  = (int) $order->admin_order_sts;

            // Normalise status to uppercase for comparison
            $statusUpper = strtoupper($status);

            switch (true) {

                // ── DELIVERED ───────────────────────────────────────────────────
                case ($statusUpper === 'DEL'):
                    if ($currentSts < 4) {
                        $updateData['admin_order_sts'] = 4;
                        $updateData['order_status']    = 4;
                        $updateData['delivered_date']  = Carbon::now();
                        $logStatus = 6; // Delivered
                    }
                    break;

                // ── IN TRANSIT / OUT FOR DELIVERY ───────────────────────────────
                case in_array($statusUpper, ['OFD', 'INT', 'IND', 'PKD', 'RAD', 'ARV', 'RAP', 'NDR', 'UND']):
                    // Keep as Shipped (3); only promote if currently lower
                    if ($currentSts < 3) {
                        $updateData['admin_order_sts'] = 3;
                        $updateData['order_status']    = 3;
                        $logStatus = 5; // Shipped
                    }
                    break;

                // ── RTO (Return to Origin) ──────────────────────────────────────
                case in_array($statusUpper, ['RTO_REQ', 'RTO', 'RTO_INT', 'RTO_RAD', 'RTO_OFD', 'RTO_UND', 'RTO_DEL']):
                    if ($currentSts < 5) {
                        $updateData['admin_order_sts'] = 5;
                        $updateData['order_status']    = 5;
                        $updateData['return_date']     = Carbon::now();
                        $logStatus = 7; // Returned
                    }
                    break;

                // ── CANCELLED / DISPOSED ────────────────────────────────────────
                case in_array($statusUpper, ['CAN', 'PCN', 'DPO']):
                    if ($currentSts < 7) {
                        $updateData['admin_order_sts']  = 7;
                        $updateData['order_status']     = 5;
                        $updateData['cancelled_date']   = Carbon::now();
                        $updateData['current_status']   = 'cancelled';
                        $logStatus = 9; // Cancelled
                    }
                    break;

                // ── LOST / DAMAGED ───────────────────────────────────────────────
                case in_array($statusUpper, ['LST', 'DMG']):
                    if ($currentSts < 5) {
                        $updateData['admin_order_sts'] = 5;
                        $updateData['order_status']    = 5;
                        $updateData['return_date']     = Carbon::now();
                        $logStatus = 7; // Returned
                    }
                    break;

                // ── SHIPMENT PICKED UP (first scan) ─────────────────────────────
                case in_array($statusUpper, ['PKP', 'PKUP', 'PKU']):
                    if ($currentSts < 3) {
                        $updateData['admin_order_sts'] = 3;
                        $updateData['order_status']    = 3;
                        $updateData['shipped_date']    = $updateData['shipped_date'] ?? Carbon::now();
                        $logStatus = 5; // Shipped
                    }
                    break;

                // ── DEFAULT: any unknown status ──────────────────────────────────
                default:
                    // Only promote to Shipped if we're still below it
                    if ($currentSts < 3) {
                        $updateData['admin_order_sts'] = 3;
                        $updateData['order_status']    = 3;
                        $logStatus = 5; // Shipped
                    }
                    break;
            }

            // ── 6. Persist ───────────────────────────────────────────────────────
            DB::table('orders')->where('id', $order->id)->update($updateData);

            if ($logStatus !== null) {
                DB::table('order_logs')->insert([
                    'order_id'   => $order->id,
                    'status'     => 1,
                    'order_sts'  => $logStatus,
                    'created_at' => Carbon::now(),
                ]);
            }

            Log::info('RapidShyp webhook processed', [
                'order_id'         => $order->id,
                'order_number'     => $orderNumber,
                'incoming_status'  => $status,
                'new_admin_sts'    => $updateData['admin_order_sts'] ?? $currentSts,
                'log_status'       => $logStatus,
            ]);

            return response()->json(['success' => true, 'message' => 'Tracking update processed successfully']);

        } catch (\Exception $e) {
            Log::error('RapidShyp webhook exception', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'payload' => $request->all(),
            ]);

            return response()->json(['success' => false, 'message' => 'Internal server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Test endpoint — simulate a webhook event during development.
     * Usage: POST /admin/rapidshyp/test-webhook?orderId=ORD-XXX&status=DEL
     */
    public function testWebhook(Request $request)
    {
        $testPayload = [
            'orderId'           => $request->input('orderId', 'ORD-UZXF5YHSY'),
            'awb'               => $request->input('awb', '153767750412103'),
            'status'            => $request->input('status', 'DEL'),
            'statusDescription' => $request->input('statusDescription', 'Delivered'),
            'timestamp'         => Carbon::now()->toDateTimeString(),
            'location'          => $request->input('location', 'Mumbai'),
            'remarks'           => $request->input('remarks', 'Test webhook'),
        ];

        $testRequest = new Request($testPayload);
        return $this->handleTrackingUpdate($testRequest);
    }
}