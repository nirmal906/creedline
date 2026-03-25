<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Auth;
    use Razorpay\Api\Api;
    use Exception;
    class PaymentController extends Controller{
        private $razorpayId;
        private $razorpayKey;
        public function __construct(){
            $this->razorpayId  = env('RAZORPAY_KEY_ID');
            $this->razorpayKey = env('RAZORPAY_KEY_SECRET');
        }

        # Initiate Razorpay Payment Order
        public function initiatePayment(Request $request){
            try{
                $userId = Auth::id();
                if(!$userId){
                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 401);
                }
                $request->validate([
                    'amount'         => 'required|numeric|min:1',
                    'currency'       => 'required|string',
                    'order_metadata' => 'required|array'
                ]);
                // Snapshot NORMAL cart items
                $normalCartItems = DB::table('cart')
                    ->join('products', 'cart.product_id', '=', 'products.id')
                    ->leftJoin('product_variants', 'cart.variant_id', '=', 'product_variants.id')
                    ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                    ->where('cart.user_id', $userId)
                    ->where('cart.is_combo', 0)
                    ->whereNotNull('cart.product_id')
                    ->where('products.status', 1)
                    ->select(
                        'cart.id as cart_id',
                        'cart.product_id',
                        'cart.variant_id',
                        'cart.size',
                        'cart.cart_quantity',
                        'cart.is_combo',
                        DB::raw('NULL as combo_id'),
                        'products.products_en as product_name',
                        'products.price',
                        'products.actualPrice',
                        'products.sku',
                        'product_variants.variant_sku',
                        'colors.color_name_en as color_name',
                        'colors.color_code'
                    )
                    ->get();
                // Snapshot COMBO cart items
                $comboCartItems = DB::table('cart')
                    ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
                    ->where('cart.user_id', $userId)
                    ->where('cart.is_combo', 1)
                    ->where('combo_offers.is_active', 1)
                    ->select(
                        'cart.id as cart_id',
                        'cart.combo_id',
                        'cart.is_combo',
                        DB::raw('NULL as product_id'),
                        DB::raw('NULL as variant_id'),
                        DB::raw('NULL as size'),
                        DB::raw('1 as cart_quantity'),
                        'combo_offers.combo_name_en as product_name',
                        'combo_offers.combo_price as price',
                        'combo_offers.original_total_price as actualPrice',
                        DB::raw('NULL as sku'),
                        DB::raw('NULL as variant_sku'),
                        DB::raw('NULL as color_name'),
                        DB::raw('NULL as color_code')
                    )
                    ->get();
                // Merge both into one snapshot
                $cartSnapshot = $normalCartItems->merge($comboCartItems)->values()->toArray();
                // Merge snapshot into metadata
                $metadata = array_merge($request->order_metadata, [
                    'cart_snapshot' => $cartSnapshot
                ]);
                $api = new Api($this->razorpayId, $this->razorpayKey);
                # Create Razorpay Order
                $orderData = [
                    'receipt'        => 'order_' . time() . '_' . $userId,
                    'amount'         => $request->amount * 100, // Amount in paise
                    'currency'       => $request->currency,
                    'notes'          => [
                        'user_id'    => $userId,
                        'order_type' => 'ecommerce'
                    ]
                ];
                $razorpayOrder       = $api->order->create($orderData);
                $paymentId           = DB::table('payments')->insertGetId([
                    'user_id'        => $userId,
                    'order_id'       => $razorpayOrder['id'],
                    'amount'         => $request->amount,
                    'currency'       => $request->currency,
                    'status'         => 'pending',
                    'payment_method' => 'razorpay',
                    'metadata'       => json_encode($metadata),
                    'created_at'     => now(),
                    'updated_at'     => now()
                ]);
                return response()->json([
                    'success'        => true,
                    'message'        => 'Payment order created successfully',
                    'data'           => [
                        'order_id'   => $razorpayOrder['id'],
                        'amount'     => $razorpayOrder['amount'],
                        'currency'   => $razorpayOrder['currency'],
                        'payment_id' => $paymentId
                    ]
                ]);
            }catch(Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create payment order',
                    'error'   => $e->getMessage()
                ], 500);
            }
        }

        # Verify Razorpay Payment Signature
        public function verifyPayment(Request $request){
            try{
                $request->validate([
                    'razorpay_order_id'   => 'required|string',
                    'razorpay_payment_id' => 'required|string',
                    'razorpay_signature'  => 'required|string'
                ]);
                $userId = Auth::id();
                # Find payment record
                $payment = DB::table('payments')
                    ->where('order_id', $request->razorpay_order_id)
                    ->where('user_id', $userId)
                    ->where('created_at', '>', now()->subMinutes(30))
                    ->first();
                if(!$payment){
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment record not found or expired'
                    ], 404);
                }
                # Verify signature
                $api = new Api($this->razorpayId, $this->razorpayKey);
                $attributes = [
                    'razorpay_order_id'   => $request->razorpay_order_id,
                    'razorpay_payment_id' => $request->razorpay_payment_id,
                    'razorpay_signature'  => $request->razorpay_signature
                ];
                try{
                    $api->utility->verifyPaymentSignature($attributes);
                    # Signature is valid - Update payment status
                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update([
                            'payment_id' => $request->razorpay_payment_id,
                            'signature' => $request->razorpay_signature,
                            'status' => 'success',
                            'updated_at' => now()
                        ]);
                    $metadata = json_decode($payment->metadata, true);
                    return response()->json([
                        'success' => true,
                        'message' => 'Payment verified successfully',
                        'data' => [
                            'payment_id' => $payment->id,
                            'metadata' => $metadata
                        ]
                    ]);
                }catch(\Razorpay\Api\Errors\SignatureVerificationError $e){
                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update([
                            'status' => 'failed',
                            'updated_at' => now()
                        ]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid payment signature'
                    ], 400);
                }
            }catch(Exception $e){
                return response()->json([
                    'success' => false,
                    'message' => 'Payment verification failed',
                    'error'   => $e->getMessage()
                ], 500);
            }
        }

        # Handle Payment Webhook from Razorpay
        public function handleWebhook(Request $request){
            try{
                $webhookSignature = $request->header('X-Razorpay-Signature');
                $webhookSecret    = env('RAZORPAY_WEBHOOK_SECRET');
                $webhookBody      = file_get_contents('php://input');
                // Verify webhook signature
                $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);
                if($webhookSignature !== $expectedSignature){
                    return response()->json(['message' => 'Invalid signature'], 400);
                }
                $payload = json_decode($webhookBody, true);
                $event   = $payload['event'];
                // Handle different webhook events
                switch($event){
                    case 'payment.captured':
                        $this->handlePaymentCaptured($payload['payload']['payment']['entity']);
                        break;
                    case 'payment.failed':
                        $this->handlePaymentFailed($payload['payload']['payment']['entity']);
                        break;
                }
                return response()->json(['message' => 'Webhook processed'], 200);
            }catch(Exception $e){
                return response()->json(['message' => 'Webhook processing failed'], 500);
            }
        }

        private function handlePaymentCaptured($paymentData){
            DB::table('payments')
                ->where('order_id', $paymentData['order_id'])
                ->update([
                    'status' => 'success',
                    'payment_id' => $paymentData['id'],
                    'updated_at' => now()
                ]);
        }

        private function handlePaymentFailed($paymentData){
            DB::table('payments')
                ->where('order_id', $paymentData['order_id'])
                ->update([
                    'status' => 'failed',
                    'updated_at' => now()
                ]);
        }
    }
?>