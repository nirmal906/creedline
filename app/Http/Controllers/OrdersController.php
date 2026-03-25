<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Str;
    use Carbon\Carbon;
    use PDF;
    use Yajra\DataTables\Facades\DataTables;
    use App\Services\rapidShypService;
    use App\Services\inventoryService;
    use Illuminate\Support\Facades\Log;
    use PhpOffice\PhpSpreadsheet\Spreadsheet;
    use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
    use PhpOffice\PhpSpreadsheet\Style\Fill;
    use PhpOffice\PhpSpreadsheet\Style\Alignment;
    use PhpOffice\PhpSpreadsheet\Style\Border;

    class OrdersController extends Controller{
        protected $rapidShypService;
        protected $inventoryService;

        public function __construct(rapidShypService $rapidShypService, inventoryService $inventoryService){
            $this->rapidShypService = $rapidShypService;
            $this->inventoryService = $inventoryService; 
        }

        public function index(Request $request){
            $completedOrders = DB::table('orders')
                ->where('status', '1')
                ->where('admin_order_sts', 4)
                ->count();
            $pendingOrders = DB::table('orders')
                ->where('status', '1')
                ->whereIn('admin_order_sts', [1, 2, 3])
                ->count();
            $thisWeekOrders = DB::table('orders')
                ->where('status', '1')
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()])
                ->count();
            return view('admin/orders.orders', compact('completedOrders', 'pendingOrders', 'thisWeekOrders'));
        }

        # ORDERS DATATABLE
        public function datatable(Request $request){
            $locale = app()->getLocale();
            $query  = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->where('orders.status', '1')
                ->select(
                    'orders.*',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                    'users.first_name',
                    'users.last_name',
                    'users.mobile',
                    'users.email'
                );

            if($request->filled('status') && $request->status !== ''){
                $query->where('orders.admin_order_sts', $request->status);
            }
            if($request->filled('date_from') && $request->filled('date_to')){
                $dateFrom = Carbon::parse($request->date_from)->startOfDay();
                $dateTo   = Carbon::parse($request->date_to)->endOfDay();
                $query->whereBetween('orders.created_at', [$dateFrom, $dateTo]);
            }

            return DataTables::of($query)
                ->filterColumn('customer_details', function($query, $keyword) {
                    // ── FIX: search the real underlying columns, not the alias ──
                    $query->where(function($q) use ($keyword) {
                        $q->where('users.first_name', 'like', "%{$keyword}%")
                          ->orWhere('users.last_name',  'like', "%{$keyword}%")
                          ->orWhere('users.mobile',     'like', "%{$keyword}%")
                          ->orWhere('users.email',      'like', "%{$keyword}%")
                          ->orWhereRaw("CONCAT(users.first_name, ' ', users.last_name) LIKE ?", ["%{$keyword}%"]);
                    });
                })
                ->addColumn('order_number', function ($order){
                    return '<span class="font-medium text-blue-600">' . $order->order_number . '</span>';
                })
                ->addColumn('customer_details', function ($order){
                    return '<div class="text-center">
                        <div class="font-medium">' . $order->name . '</div>
                        <div class="text-gray-500 text-xs">' . $order->mobile . '</div>
                        <div class="text-xs text-gray-500 mt-1">' . $order->email . '</div>
                    </div>';
                })
                ->addColumn('products_sku', function ($order) use ($locale) {
                    $orderItems = DB::table('order_items')
                        ->leftJoin('product_variants', 'order_items.variant_id', '=', 'product_variants.id')
                        ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                        ->leftJoin('combo_offers', 'order_items.combo_id', '=', 'combo_offers.id')
                        ->where('order_items.order_id', $order->id)
                        ->where('order_items.status', 1)
                        ->select(
                            'order_items.quantity',
                            'product_variants.variant_sku',
                            'products.sku as product_sku',
                            DB::raw("COALESCE(
                                products.products_{$locale}, 
                                products.products_en, 
                                combo_offers.combo_name_{$locale}, 
                                combo_offers.combo_name_en,
                                'Unknown Product'
                            ) as product_name"),
                            DB::raw("CASE 
                                WHEN order_items.combo_id IS NOT NULL THEN 'combo'
                                WHEN order_items.product_id IS NOT NULL THEN 'product'
                                ELSE 'unknown'
                            END as item_type")
                        )
                        ->get();

                    if($orderItems->isEmpty()){
                        return '<span class="text-gray-400 text-xs">No products</span>';
                    }

                    $html = '<div class="space-y-1 max-w-xs">';
                    foreach($orderItems as $item){
                        if($item->item_type === 'combo'){
                            $html .= '<div class="flex items-center gap-1 text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"/>
                                    </svg>
                                    COMBO
                                </span>
                                <span class="text-gray-600">×' . $item->quantity . '</span>
                            </div>';
                        } else {
                            $sku = $item->variant_sku ?? $item->product_sku ?? 'N/A';
                            $html .= '<div class="flex items-center gap-1 text-xs">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-blue-700 border border-blue-200 font-mono text-[10px]">
                                    ' . htmlspecialchars($sku) . '
                                </span>
                            </div>';
                        }
                    }
                    
                    $html .= '</div>';
                    return $html;
                })
                ->addColumn('amount', function ($order){
                    $paymentStyles = [
                        'tabby'  => 'bg-blue-100 text-blue-800',
                        'cod'    => 'bg-amber-100 text-amber-800',
                        'card'   => 'bg-purple-100 text-purple-800',
                        'tamara' => 'bg-green-100 text-green-800',
                    ];
                    $style = $paymentStyles[$order->payment_method] ?? 'bg-gray-100 text-gray-800';
                    return '<div class="font-semibold">₹' . number_format($order->final_amount, 2) . '</div>
                    <span class="mt-1 inline-block text-xs px-2 py-1 rounded-full ' . $style . '">
                        ' . $order->payment_method . '
                    </span>';
                })
                ->addColumn('date', function ($order){
                    return '<div>' . Carbon::parse($order->created_at)->format('M d, Y') . '</div>
                            <div class="text-xs text-gray-500">' . Carbon::parse($order->created_at)->format('h:i A') . '</div>';
                })
                ->addColumn('status', function ($order){
                    $statuses = [
                        0 => ['bg-gray-100 text-gray-800', __('messages.not_confirmed')],
                        1 => ['bg-blue-100 text-blue-800', __('messages.confirmed')],
                        2 => ['bg-orange-100 text-orange-800', __('messages.processing')],
                        3 => ['bg-indigo-100 text-indigo-800', __('messages.shipped')],
                        4 => ['bg-green-100 text-green-800', __('messages.delivered')],
                        5 => ['bg-red-100 text-red-800', __('messages.return')],
                        6 => ['bg-pink-100 text-pink-800', __('messages.refund')],
                        7 => ['bg-yellow-100 text-yellow-800', __('messages.cancelled')],
                    ];
                    $status = $statuses[$order->admin_order_sts] ?? ['bg-gray-100 text-gray-800', __('messages.unknown')];
                    return '<span class="inline-block w-32 text-center px-3 py-1 rounded-full text-xs font-medium ' . $status[0] . '">
                        ' . $status[1] . '
                    </span>';
                })
                ->addColumn('payment_status', function ($order){
                    $statuses = [
                        0 => ['bg-gray-100 text-gray-800', __('messages.unknown')],
                        1 => ['bg-red-100 text-red-800', __('messages.un_paid')],
                        2 => ['bg-green-100 text-green-800', __('messages.paid')],
                    ];
                    $status = $statuses[$order->payment_status] ?? ['bg-gray-100 text-gray-800', __('messages.unknown')];
                    return '<span class="inline-block w-32 text-center px-3 py-1 rounded-full text-xs font-medium ' . $status[0] . '">
                        ' . $status[1] . '
                    </span>';
                })
                ->addColumn('actions', function ($order){
                    return '<div class="flex justify-center items-center space-x-2">
                                <a href="' . route('admin.orders.detail', $order->id) . '" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1 rounded-md text-xs transition-colors duration-150">
                                    ' . __('messages.view') . '
                                </a>
                            </div>';
                })
                ->rawColumns(['order_number', 'customer_details', 'products_sku', 'amount', 'date', 'status', 'payment_status', 'actions'])
                ->make(true);
        }

        # ORDERS DETAILS
        public function orderDetails(Request $request){
            $locale  = app()->getLocale();
            $orderId = $request->id;
            $order   = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->where('orders.status', '1')
                ->where('orders.id', $orderId)
                ->select(
                    'orders.*',
                    'users.mobile',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                    'users.email as user_email'
                )
                ->first();
            if(!$order){
                return abort(404, 'Order not found');
            }
            $orderItems = DB::table('order_items')
            ->where('order_items.order_id', $orderId)
            ->where('order_items.status', 1)
            ->get();
            $products = [];
            foreach($orderItems as $item){
                if($item->combo_id){
                    $combo = DB::table('combo_offers')
                        ->where('id', $item->combo_id)
                        ->first();
                    if($combo){
                        $comboProducts = DB::table('combo_products')
                            ->join('products', 'combo_products.product_id', '=', 'products.id')
                            ->leftJoin('sizes', 'combo_products.size_id', '=', 'sizes.id')
                            ->leftJoin('product_variants', 'combo_products.variant_id', '=', 'product_variants.id')
                            ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                            ->where('combo_products.combo_id', $item->combo_id)
                            ->select(
                                'products.id',
                                DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                                'products.image',
                                'products.price',
                                'combo_products.quantity',
                                'sizes.size',
                                'product_variants.variant_image',
                                'product_variants.variant_sku',
                                DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                                'colors.color_code'
                            )
                            ->get();
                        $comboNameField      = "combo_name_{$locale}";
                        $comboDescField      = "description_{$locale}";
                        $comboName           = $combo->$comboNameField ?? $combo->combo_name_en;
                        $comboDesc           = $combo->$comboDescField ?? $combo->description_en;
                        $comboProduct        = (object)[
                            'id'             => $combo->id,
                            'is_combo'       => true,
                            'combo_id'       => $combo->id,
                            'name'           => $comboName,
                            'description'    => $comboDesc,
                            'image'          => $combo->image,
                            'price'          => $combo->combo_price,
                            'discount'       => $combo->discount_amount,
                            'actualPrice'    => $combo->original_total_price,
                            'orderSize'      => null,
                            'orderColor'     => null,
                            'orderPrice'     => $item->price,
                            'orderQuantity'  => $item->quantity,
                            'combo_products' => $comboProducts
                        ];
                        $products[] = $comboProduct;
                    }
                }else 
                if($item->product_id){
                    $product = DB::table('products')
                        ->where('id', $item->product_id)
                        ->select(
                            'id',
                            DB::raw("COALESCE(products_{$locale}, products_en) as name"),
                            DB::raw("COALESCE(description_{$locale}, description_en) as description"),
                            'image',
                            'price',
                            'discount',
                            'actualPrice'
                        )
                        ->first();
                    if($product){
                        $colorName    = null;
                        $colorCode    = null;
                        $variantImage = null;
                        $variantSKU   = null;
                        if($item->variant_id){
                            $variantData = DB::table('product_variants')
                                ->join('colors', 'product_variants.color_id', '=', 'colors.id')
                                ->where('product_variants.id', $item->variant_id)
                                ->select(
                                    DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                                    'colors.color_code',
                                    'product_variants.variant_image',
                                    'product_variants.variant_sku'
                                )
                                ->first();
                            if($variantData){
                                $colorName    = $variantData->color_name;
                                $colorCode    = $variantData->color_code;
                                $variantImage = $variantData->variant_image;
                                $variantSKU   = $variantData->variant_sku;
                            }
                        }
                        $product->is_combo       = false;
                        $product->combo_id       = null;
                        $product->orderSize      = $item->size;
                        $product->orderColor     = $colorName;
                        $product->orderColorCode = $colorCode;
                        $product->variantImage   = $variantImage;
                        $product->variantSKU     = $variantSKU;
                        $product->orderPrice     = $item->price;
                        $product->orderQuantity  = $item->quantity;
                        $product->combo_products = null;
                        $products[]              = $product;
                    }
                }
            }
            $addId   = $order->shipping_address_id;
            $address = DB::table('custAddress')
                ->where('id', $addId)
                ->first();
            $taxDetails = DB::table('order_tax')
                ->join('tax', 'order_tax.tax_id', '=', 'tax.id')
                ->where('order_tax.status', '1')
                ->where('order_tax.order_id', $orderId)
                ->select(
                    'order_tax.tax_amount',
                    'tax.tax_name'
                )
                ->get();
            return view('admin.orders.ordersDetail', compact('order', 'products', 'address', 'taxDetails'));
        }

        # Handle order status changes
        public function changeOrderStatus(Request $request){
            $order     = DB::table('orders')->where('id', $request->order_id)->first();
            $btnId     = $request->btnId;
            $newStatus = 0;
            $logStatus = 0;
            $message   = '';
            $cust_sts  = 0;
            $date      = null;
            $additionalUpdate = [];

            $isSelfDelivery = ($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1);

            switch($btnId){
                case 'confirmOrderBtn':
                    $newStatus = 1;
                    $logStatus = 2;
                    $message   = 'Order Confirmed';
                    $date      = 'order_confirm_date';
                    break;

                case 'markProcessingBtn':
                    $newStatus = 2;
                    $logStatus = 4;
                    $cust_sts  = 2;
                    $message   = 'Order is now being processed';
                    $date      = 'processing_date';
                    break;

                case 'markShippedBtn':
                    if($isSelfDelivery){
                        $newStatus = 3;
                        $logStatus = 5;
                        $cust_sts  = 3;
                        $message   = 'Order marked as shipped (Self-Delivery)';
                        $date      = 'shipped_date';
                        $additionalUpdate = [
                            'delivery_notes' => 'Self-delivery - Pincode offer area. Company will handle delivery.',
                            'current_status' => 'Out for delivery (Self-Delivery)'
                        ];
                    }else{
                        $request->validate([
                            'packageDetails'                => 'required|array',
                            'packageDetails.packageWeight'  => 'required|numeric|min:100',
                            'packageDetails.packageLength'  => 'required|numeric|min:1',
                            'packageDetails.packageBreadth' => 'required|numeric|min:1',
                            'packageDetails.packageHeight'  => 'required|numeric|min:1',
                        ]);
                        $shipmentResult = $this->createRapidShypShipment(
                            $order->id, 
                            $request->input('packageDetails')
                        );
                        if(!$shipmentResult['success']){
                            return response()->json([
                                'success' => false,
                                'message' => 'Failed to create shipment: ' . $shipmentResult['error']
                            ], 400);
                        }
                        $newStatus        = 3;
                        $logStatus        = 5;
                        $cust_sts         = 3;
                        $courierName      = $shipmentResult['courier_name'] ?? 'courier';
                        $message          = "Shipment created successfully in RapidShyp via {$courierName}";
                        $date             = 'shipped_date';
                        $additionalUpdate = [];
                    }
                    break;

                case 'markDeliveredBtn':
                    $newStatus = 4;
                    $logStatus = 6;
                    $cust_sts  = 4;
                    $message   = $isSelfDelivery ? 'Order delivered (Self-Delivery)' : 'Order delivered';
                    $date      = 'delivered_date';
                    $this->inventoryService->confirmSale((int) $request->order_id);
                    break;

                case 'cancelOrderBtn':
                    if($isSelfDelivery){
                        // Self-delivery: cancel locally, no RapidShyp
                        $newStatus = 7;
                        $logStatus = 9;
                        $cust_sts  = 5;
                        $message   = 'Order has been cancelled (Self-Delivery)';
                        $date      = 'cancelled_date';
                        $additionalUpdate = [
                            'current_status' => 'cancelled',
                            'delivery_notes' => 'Cancelled - Self-delivery order'
                        ];
                    }else{
                        // ── RapidShyp delivery ────────────────────────────────
                        // ✅ FIX: Only call RapidShyp if a shipment was actually created.
                        // rapidshyp_shipment_id is NULL until "Mark as Shipped" is clicked.
                        // order_number is ALWAYS set (ORD-XXXX) so it cannot be used as the guard.
                        $hasRapidShypShipment = !empty($order->rapidshyp_shipment_id);

                        if($hasRapidShypShipment){
                            // Shipment exists in RapidShyp → must de-allocate + cancel there
                            $cancellationResult = $this->cancelRapidShypOrder($order);
                            if(!$cancellationResult['success']){
                                Log::error('RapidShyp cancellation failed', [
                                    'order_id' => $order->id,
                                    'error'    => $cancellationResult['error'] ?? ''
                                ]);
                                return response()->json([
                                    'success' => false,
                                    'message' => $cancellationResult['message'] ?? 'Failed to cancel shipment in RapidShyp'
                                ], 400);
                            }
                            $message = $cancellationResult['message'] ?? 'Order cancelled successfully';
                            Log::info('RapidShyp cancellation successful', ['order_id' => $order->id]);
                        }else{
                            // No shipment was ever created in RapidShyp — cancel locally only
                            $message = 'Order cancelled successfully (no shipment was created)';
                            Log::info('Order cancelled locally — no RapidShyp shipment existed', [
                                'order_id' => $order->id
                            ]);
                        }

                        $newStatus = 7;
                        $logStatus = 9;
                        $cust_sts  = 5;
                        $date      = 'cancelled_date';
                        $additionalUpdate = ['current_status' => 'cancelled'];
                    }

                    // Restore stock for both self-delivery and RapidShyp orders
                    $restoreResult = $this->inventoryService->restoreStock((int) $request->order_id);
                    if(!$restoreResult['success']){
                        Log::warning('cancelOrderBtn: stock restore had issues', [
                            'order_id' => $request->order_id,
                            'reason'   => $restoreResult['message'] ?? 'unknown',
                        ]);
                    }
                    break;

                default:
                    return response()->json(['error' => 'Invalid button ID'], 400);
            }

            // Update order status
            $update_data = [
                'admin_order_sts' => $newStatus,
                'updated_at'      => Carbon::now(),
            ];
            if($date){
                $update_data[$date] = Carbon::now();
            }
            if($cust_sts){
                $update_data['order_status'] = $cust_sts;
            }
            if(!empty($additionalUpdate)){
                $update_data = array_merge($update_data, $additionalUpdate);
            }

            DB::table('orders')
                ->where('id', $request->order_id)
                ->update($update_data);

            $this->updateLog($request->order_id, $logStatus);

            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        # Cancel shipment in RapidShyp
        # Only called when rapidshyp_shipment_id exists — i.e. shipment was actually created
        protected function cancelRapidShypOrder($order){
            if($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1){
                return ['success' => true, 'message' => 'Self-delivery order cancelled locally'];
            }
            try{
                // Step 1: De-allocate AWB if shipment was allocated
                if(!empty($order->rapidshyp_shipment_id)){
                    Log::info('RapidShyp: de-allocating shipment', [
                        'order_id'    => $order->id,
                        'shipment_id' => $order->rapidshyp_shipment_id
                    ]);
                    $deallocateResult = $this->rapidShypService->deallocateShipment(
                        $order->order_number,
                        $order->rapidshyp_shipment_id
                    );
                    if(!$deallocateResult['success']){
                        Log::error('RapidShyp: de-allocation failed', [
                            'order_id' => $order->id,
                            'error'    => $deallocateResult['error']
                        ]);
                        return [
                            'success' => false,
                            'error'   => $deallocateResult['error'],
                            'message' => 'Cannot cancel — de-allocation failed: ' . $deallocateResult['error']
                        ];
                    }
                    Log::info('RapidShyp: shipment de-allocated', ['order_id' => $order->id]);
                }

                // Step 2: Cancel the order in RapidShyp
                // ✅ FIX: Only cancel in RapidShyp if a shipment_id existed.
                // Previously this used order_number which is ALWAYS set,
                // causing RapidShyp API to be called even for unshipped orders.
                Log::info('RapidShyp: cancelling order', [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number
                ]);
                $cancelResult = $this->rapidShypService->cancelOrder(
                    $order->order_number,
                    'DEFAULT'
                );
                if(!$cancelResult['success']){
                    Log::error('RapidShyp: order cancellation failed', [
                        'order_id' => $order->id,
                        'error'    => $cancelResult['error']
                    ]);
                    return [
                        'success' => false,
                        'error'   => $cancelResult['error'],
                        'message' => 'Order cancellation failed: ' . $cancelResult['error']
                    ];
                }

                Log::info('RapidShyp: order cancelled successfully', ['order_id' => $order->id]);
                return ['success' => true, 'message' => 'Order cancelled successfully in RapidShyp'];

            }catch(\Exception $e){
                Log::error('RapidShyp: exception during cancellation', [
                    'order_id' => $order->id,
                    'error'    => $e->getMessage()
                ]);
                return [
                    'success' => false,
                    'error'   => $e->getMessage(),
                    'message' => 'Cancellation failed: ' . $e->getMessage()
                ];
            }
        }

        # Create shipment in RapidShyp
        protected function createRapidShypShipment($orderId, $packageDetails){
            $locale = app()->getLocale();
            $order  = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->where('orders.id', $orderId)
                ->select(
                    'orders.*',
                    'users.mobile',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                    'users.email as user_email'
                )
                ->first();
            if($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1){
                return ['success' => false, 'error' => 'Cannot create RapidShyp shipment for self-delivery order'];
            }
            $address = DB::table('custAddress')
                ->where('id', $order->shipping_address_id)
                ->first();
            if(!$address){
                return ['success' => false, 'error' => 'Shipping address not found'];
            }
            $orderItems = DB::table('order_items')
                ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                ->leftJoin('product_variants', 'order_items.variant_id', '=', 'product_variants.id')   
                ->leftJoin('combo_offers', 'order_items.combo_id', '=', 'combo_offers.id')
                ->where('order_items.order_id', $orderId)
                ->where('order_items.status', 1)
                ->select(
                    'order_items.*',
                    DB::raw("COALESCE(
                        products.products_{$locale}, 
                        products.products_en, 
                        combo_offers.combo_name_{$locale}, 
                        combo_offers.combo_name_en
                    ) as name"),
                    'product_variants.variant_sku',      
                    'products.sku as product_sku',          
                    'products.weight',
                    'products.length',
                    'products.breadth',
                    'products.height'
                )
                ->get();
            $result = $this->rapidShypService->createShipment($order, $orderItems, $address, $packageDetails);
            if($result['success']){
                DB::table('orders')->where('id', $orderId)->update([
                    'rapidshyp_shipment_id' => $result['shipment_id'],
                    'rapidshyp_tracking_id' => $result['tracking_id'],
                    'awb_number'            => $result['awb_number'],
                    'courier_name'          => $result['courier_name'] ?? null,
                    'shipping_label_url'    => $result['label_url'] ?? null,
                    'manifest_url'          => $result['manifest_url'] ?? null,
                    'rapidshyp_response'    => json_encode($result['data']),
                    'current_status'        => 'shipped',
                    'updated_at'            => Carbon::now(),
                ]);
                return [
                    'success'      => true,
                    'courier_name' => $result['courier_name'] ?? 'Courier',
                    'tracking_id'  => $result['tracking_id'],
                    'shipment_id'  => $result['shipment_id'],
                ];
            }
            return $result;
        }

        # Update order log
        public function updateLog($id, $sts){
            DB::table('order_logs')->insert([
                'order_id'   => $id,
                'status'     => 1,
                'order_sts'  => $sts,
                'created_at' => Carbon::now(),
            ]);
            return true;
        }

        # CSV EXPORT
        public function exportOrders(Request $request){
            $locale = app()->getLocale();
        
            // ── 1. Fetch orders ──────────────────────────────────────────────────
            $query = DB::table('orders')
                ->join('users', 'orders.user_id', '=', 'users.id')
                ->where('orders.status', '1')
                ->select(
                    'orders.id',
                    'orders.order_number',
                    'orders.delivery_type',
                    'orders.delivery_pincode',
                    'orders.subtotal',
                    'orders.discount',
                    'orders.shipping_charge',
                    'orders.coupon_code',
                    'orders.coupon_amt',
                    'orders.final_amount',
                    'orders.admin_order_sts',
                    'orders.payment_status',
                    'orders.payment_method',
                    'orders.created_at',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                    'users.mobile',
                    'users.email'
                );
        
            if ($request->filled('status') && $request->status !== '') {
                $query->where('orders.admin_order_sts', $request->status);
            }
            if ($request->filled('date_from') && $request->filled('date_to')) {
                $dateFrom = Carbon::parse($request->date_from)->startOfDay();
                $dateTo   = Carbon::parse($request->date_to)->endOfDay();
                $query->whereBetween('orders.created_at', [$dateFrom, $dateTo]);
            }
        
            $orders = $query->orderBy('orders.created_at', 'desc')->get();
        
            // ── 2. Status / color maps ───────────────────────────────────────────
            $statusMap = [
                0 => 'Not Confirmed',
                1 => 'Confirmed',
                2 => 'Processing',
                3 => 'Shipped',
                4 => 'Delivered',
                5 => 'Return',
                6 => 'Refund',
                7 => 'Cancelled',
            ];
            $paymentStatusMap = [
                0 => 'Unknown',
                1 => 'Unpaid',
                2 => 'Paid',
            ];
            // ARGB hex colors for status text
            $statusColors = [
                0 => 'FF9E9E9E',
                1 => 'FF2196F3',
                2 => 'FFFF9800',
                3 => 'FF3F51B5',
                4 => 'FF4CAF50',
                5 => 'FFF44336',
                6 => 'FFE91E63',
                7 => 'FFFFC107',
            ];
            $paymentColors = [
                0 => 'FF9E9E9E',
                1 => 'FFF44336',
                2 => 'FF4CAF50',
            ];
        
            // ── 3. Create spreadsheet ────────────────────────────────────────────
            $spreadsheet = new Spreadsheet();
            $sheet       = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Orders Export');
        
            // Column headers & widths
            $headers = [
                'A' => 'Order Number',       'B' => 'Date & Time',
                'C' => 'Customer Name',      'D' => 'Mobile',
                'E' => 'Email',              'F' => 'Pincode',
                'G' => 'Delivery Type',      'H' => 'Products',
                'I' => 'Subtotal (₹)',       'J' => 'Discount (₹)',
                'K' => 'Coupon Code',        'L' => 'Coupon Discount (₹)',
                'M' => 'Shipping (₹)',       'N' => 'Final Amount (₹)',
                'O' => 'Order Status',       'P' => 'Payment Status',
                'Q' => 'Payment Method',
            ];
            $colWidths = [
                'A' => 20, 'B' => 22, 'C' => 22, 'D' => 15, 'E' => 30,
                'F' => 12, 'G' => 16, 'H' => 55, 'I' => 14, 'J' => 14,
                'K' => 15, 'L' => 18, 'M' => 12, 'N' => 16, 'O' => 18,
                'P' => 16, 'Q' => 16,
            ];
        
            foreach ($headers as $col => $label) {
                $sheet->setCellValue("{$col}1", $label);
                $sheet->getColumnDimension($col)->setWidth($colWidths[$col]);
            }
        
            // Header style — dark navy background, white bold text
            $sheet->getStyle('A1:Q1')->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                    'name'  => 'Arial',
                    'size'  => 10,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1F3864'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'wrapText'   => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['argb' => 'FFCCCCCC'],
                    ],
                ],
            ]);
            $sheet->getRowDimension(1)->setRowHeight(30);
        
            // ── 4. Write each order as one row ───────────────────────────────────
            $rowIndex  = 2;
            $rowFills  = ['FFF8F9FA', 'FFFFFFFF']; // alternating light grey / white
        
            foreach ($orders as $order) {
        
                // Fetch items for this order
                $items = DB::table('order_items')
                    ->leftJoin('products',        'order_items.product_id', '=', 'products.id')
                    ->leftJoin('product_variants', 'order_items.variant_id', '=', 'product_variants.id')
                    ->leftJoin('colors',           'product_variants.color_id', '=', 'colors.id')
                    ->leftJoin('combo_offers',     'order_items.combo_id', '=', 'combo_offers.id')
                    ->where('order_items.order_id', $order->id)
                    ->where('order_items.status', 1)
                    ->select(
                        'order_items.quantity',
                        'order_items.price',
                        'order_items.size',
                        'order_items.combo_id',
                        'product_variants.variant_sku',
                        'products.sku as product_sku',
                        DB::raw("COALESCE(products.products_{$locale}, products.products_en) as product_name"),
                        DB::raw("COALESCE(combo_offers.combo_name_{$locale}, combo_offers.combo_name_en) as combo_name"),
                        DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                        DB::raw("CASE WHEN order_items.combo_id IS NOT NULL THEN 'combo' ELSE 'product' END as item_type")
                    )
                    ->get();
        
                // Build multi-line product summary string
                $productLines = [];
                $itemNum      = 1;
                foreach ($items as $item) {
                    $qty   = $item->quantity;
                    $price = '₹' . number_format($item->price, 2);
        
                    if ($item->item_type === 'combo') {
                        $comboName      = $item->combo_name ?? 'Combo';
                        $productLines[] = "{$itemNum}. {$comboName} (COMBO)\n   Qty: {$qty} | {$price}";
                    } else {
                        $name           = $item->product_name ?? 'Unknown Product';
                        $sku            = $item->variant_sku ?? $item->product_sku ?? 'N/A';
                        $color          = $item->color_name ? "Color: {$item->color_name} | " : '';
                        $size           = $item->size        ? "Size: {$item->size} | "        : '';
                        $productLines[] = "{$itemNum}. {$name}\n   SKU: {$sku} | {$color}{$size}Qty: {$qty} | {$price}";
                    }
                    $itemNum++;
                }
                $productsText = implode("\n\n", $productLines);
        
                // Row fill (alternates per row)
                $fillArgb = $rowFills[$rowIndex % 2];
        
                // Write cell values
                $rowData = [
                    'A' => $order->order_number,
                    'B' => Carbon::parse($order->created_at)->format('M d, Y h:i A'),
                    'C' => trim($order->name) ?: 'N/A',
                    'D' => $order->mobile,
                    'E' => $order->email ?? 'N/A',
                    'F' => $order->delivery_pincode ?? 'N/A',
                    'G' => $order->delivery_type === 'self_delivery' ? 'Self Delivery' : 'RapidShyp',
                    'H' => $productsText,
                    'I' => (float) ($order->subtotal       ?? 0),
                    'J' => (float) ($order->discount        ?? 0),
                    'K' => $order->coupon_code              ?? '-',
                    'L' => (float) ($order->coupon_amt      ?? 0),
                    'M' => (float) ($order->shipping_charge ?? 0),
                    'N' => (float) ($order->final_amount    ?? 0),
                    'O' => $statusMap[$order->admin_order_sts]   ?? 'Unknown',
                    'P' => $paymentStatusMap[$order->payment_status] ?? 'Unknown',
                    'Q' => ucfirst($order->payment_method   ?? 'N/A'),
                ];
        
                foreach ($rowData as $col => $value) {
                    $sheet->setCellValue("{$col}{$rowIndex}", $value);
                }
        
                // Base row style (all columns)
                $sheet->getStyle("A{$rowIndex}:Q{$rowIndex}")->applyFromArray([
                    'font' => [
                        'name' => 'Arial',
                        'size' => 9,
                    ],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => $fillArgb],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color'       => ['argb' => 'FFCCCCCC'],
                        ],
                    ],
                ]);
        
                // Products column — left-align and wrap text
                $sheet->getStyle("H{$rowIndex}")
                      ->getAlignment()
                      ->setHorizontal(Alignment::HORIZONTAL_LEFT)
                      ->setWrapText(true);
        
                // Colored bold text for status columns
                $statusArgb  = $statusColors[$order->admin_order_sts]   ?? 'FF9E9E9E';
                $paymentArgb = $paymentColors[$order->payment_status]    ?? 'FF9E9E9E';
                $sheet->getStyle("O{$rowIndex}")->getFont()->setBold(true)->getColor()->setARGB($statusArgb);
                $sheet->getStyle("P{$rowIndex}")->getFont()->setBold(true)->getColor()->setARGB($paymentArgb);
        
                // Currency number format for monetary columns
                foreach (['I', 'J', 'L', 'M', 'N'] as $col) {
                    $sheet->getStyle("{$col}{$rowIndex}")
                          ->getNumberFormat()
                          ->setFormatCode('₹#,##0.00');
                }
        
                // Auto row height based on lines in products text
                $lineCount = substr_count($productsText, "\n") + 1;
                $sheet->getRowDimension($rowIndex)->setRowHeight(max(40, $lineCount * 14));
        
                $rowIndex++;
            }
        
            // ── 5. Totals row ────────────────────────────────────────────────────
            $lastDataRow = $rowIndex - 1;
            $totalRow    = $rowIndex;
        
            $sheet->setCellValue("H{$totalRow}", 'TOTALS');
            $sheet->getStyle("H{$totalRow}")->applyFromArray([
                'font'      => ['bold' => true, 'name' => 'Arial', 'size' => 10],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
            ]);
        
            foreach (['I', 'J', 'L', 'M', 'N'] as $col) {
                $sheet->setCellValue("{$col}{$totalRow}", "=SUM({$col}2:{$col}{$lastDataRow})");
                $sheet->getStyle("{$col}{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'name' => 'Arial', 'size' => 10],
                    'fill' => [
                        'fillType'   => Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFE8F0FE'],
                    ],
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color'       => ['argb' => 'FFCCCCCC'],
                        ],
                    ],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getStyle("{$col}{$totalRow}")
                      ->getNumberFormat()
                      ->setFormatCode('₹#,##0.00');
            }
            $sheet->getRowDimension($totalRow)->setRowHeight(22);
        
            // ── 6. Polish: freeze header + auto-filter ───────────────────────────
            $sheet->freezePane('A2');
            $sheet->setAutoFilter("A1:Q{$lastDataRow}");
        
            // ── 7. Stream file to browser ────────────────────────────────────────
            $filename = 'orders_' . date('Y-m-d_His') . '.xlsx';
            $writer   = new Xlsx($spreadsheet);
        
            return response()->streamDownload(function () use ($writer) {
                $writer->save('php://output');
            }, $filename, [
                'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control'       => 'max-age=0',
            ]);
        }

        # DOWNLOAD INVOICE
        public function downloadInvoice($order_id){
            $locale = app()->getLocale();
            $order = DB::table('orders')
                ->where('order_number', $order_id)
                ->first();
            if(!$order){
                return response()->json(['error' => 'Order not found.'], 404);
            }
            $products = DB::table('order_items')
                ->where('order_items.order_id', $order->id)
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->select(
                    'products.*',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as name"),
                    'order_items.size as orderSize',
                    'order_items.price as orderPrice',
                    'order_items.quantity as orderQuantity'
                )
                ->get();
            $taxDetails = DB::table('order_tax')
                ->join('tax', 'order_tax.tax_id', '=', 'tax.id')
                ->where('order_tax.status', '1')
                ->where('order_tax.order_id', $order->id)
                ->select(
                    'order_tax.tax_amount',
                    DB::raw("COALESCE(tax.tax_name_{$locale}, tax.tax_name_en) as tax_name")
                )
                ->get();
            $companyInfo = DB::table('companyInformation')
                ->where('status', '1')
                ->first();
            $pdf = PDF::loadView('admin.orders.invoice', compact('order', 'products', 'companyInfo', 'taxDetails'));
            $filename = 'invoice_' . Str::slug($order->order_number) . '.pdf';
            return response($pdf->output(), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }
    }