<?php
    namespace App\Http\Controllers;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Session;
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use Illuminate\Support\Facades\Cache;
    use PDF;
    class checkoutController extends Controller{
        public function index(){
            $userId = Auth::id();
            $locale = app()->getLocale();
            if(!$userId){
                return redirect()->route('login');
            }
            # Normal products with variant info
            $normalItems = DB::table('cart')
                ->join('products', 'cart.product_id', '=', 'products.id')
                ->leftJoin('product_variants', 'cart.variant_id', '=', 'product_variants.id')
                ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                ->where('cart.user_id', $userId)
                ->where('cart.is_combo', 0)
                ->whereNotNull('cart.product_id')
                ->where('products.status', 1)
                ->select(
                    'products.id',
                    'cart.variant_id',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                    DB::raw("COALESCE(product_variants.variant_image, products.image) as product_image"),
                    'products.image',
                    'products.price',
                    'products.actualPrice',
                    'cart.cart_quantity',
                    'cart.size as cart_size',
                    DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                    'colors.color_code',
                    DB::raw("'normal' as item_type"),
                    DB::raw("NULL as combo_id"),
                    DB::raw("NULL as combo_name"),
                    DB::raw("NULL as combo_image")
                )
                ->get();
            # Combo offers
            $comboItems = DB::table('cart')
            ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
            ->where('cart.user_id', $userId)
            ->where('cart.is_combo', 1)
            ->where('combo_offers.is_active', 1)
            ->select(
                'combo_offers.id as combo_id',
                DB::raw("COALESCE(combo_offers.combo_name_{$locale}, combo_offers.combo_name_en) as combo_name"),
                'combo_offers.combo_price as price',
                'combo_offers.original_total_price as actualPrice',
                'combo_offers.image as combo_image',
                DB::raw("1 as cart_quantity"),
                DB::raw("NULL as cart_size"),
                DB::raw("'combo' as item_type"),
                DB::raw("NULL as products"),
                DB::raw("NULL as image")
            )
            ->get();
            # Merge both
            $cartItems = $normalItems->merge($comboItems);
            if($cartItems->isEmpty()){
                return redirect()->route('cart')->with('error', 'Your cart is empty');
            }
            # Calculate totals
            $subtotal = 0;
            $discount = 0;
            foreach($normalItems as $item){
                $subtotal += $item->price * $item->cart_quantity;
                $discount += ($item->actualPrice - $item->price) * $item->cart_quantity;
            }
            foreach($comboItems as $item){
                $subtotal += $item->price;
                $discount += ($item->actualPrice - $item->price);
            }
            $shippingCharge = 0; // or make dynamic
            $total = $subtotal + $shippingCharge;
            # Fetch addresses
            $address = DB::table('custAddress')->where('user_id', $userId)
                ->where('status','1')
                ->get();
            $selectedAddress = DB::table('custAddress')
                ->where('user_id', $userId)
                ->where('status', '1')
                ->where('default_add', 1)
                ->first();
            if(!$selectedAddress){
                $selectedAddress = DB::table('custAddress')
                    ->where('user_id', $userId)
                    ->where('status', '1')
                    ->first();
            }
            # Fetch taxes
            $selectTax       = DB::table('tax')->where('status','1')
                ->where('active_status','1')
                ->get();
            $total_tax       = 0;
            foreach($selectTax as $tax){
                $tax_type    = $tax->tax_type;
                $tax_amt     = 0;
                if($tax_type == 'price'){
                    $tax_amt = $tax->price;
                }else{
                    $tax_per = $tax->percentage;
                    $tax_amt = ($subtotal * $tax_per) / 100;
                }
                $total_tax  += $tax_amt;
            }
            $total   = $total + $total_tax;
            # Check pincode offer for selected address
            $pincodeDiscount = 0;
            $pincodeOffer = null;
            if($selectedAddress && $selectedAddress->pin_code){
                $pincodeOffer = $this->getPincodeOffer($selectedAddress->pin_code, $subtotal);
                if($pincodeOffer){
                    $pincodeDiscount = $this->calculatePincodeDiscount($pincodeOffer, $subtotal);
                }
            }
            # Fetch available coupons (active, valid, and applicable)
            $now = now();
            # Only show coupons valid for this source: mobile=all+mobile, web=all+web
            $appSource = session('app_source', 'web'); // 'mobile' if WebView, else 'web'

            $availableCoupons = DB::table('coupon')
                ->select(
                    'id',
                    "coupon_name_en",
                    "coupon_name_ar",
                    "coupon_code_en",
                    "coupon_code_ar",
                    'discount_type',
                    'percentage',
                    'fixed_amount',
                    'max_discount_amount',
                    'min_order_value',
                    'usage_limit',
                    'usage_count',
                    'per_user_limit',
                    'applicable_for',
                    'valid_from',
                    'valid_until'
                )
                ->where('status', 1)
                // Filter by platform: web sees 'all' and 'web' only; mobile sees 'all' and 'mobile' only
                ->where(function($query) use ($appSource){
                    $query->where('applicable_for', 'all')
                          ->orWhere('applicable_for', $appSource);
                })
                ->where(function($query) use ($now){
                    $query->whereNull('valid_from')
                        ->orWhere('valid_from', '<=', $now);
                })
                ->where(function($query) use ($now){
                    $query->whereNull('valid_until')
                        ->orWhere('valid_until', '>=', $now);
                })
                ->where(function($query){
                    $query->whereNull('usage_limit')
                        ->orWhereRaw('usage_count < usage_limit');
                })
                ->where(function($query) use ($subtotal){
                    $query->whereNull('min_order_value')
                        ->orWhere('min_order_value', '<=', $subtotal);
                })
                ->orderBy('discount_type', 'desc')
                ->orderBy('percentage', 'desc')
                ->orderBy('fixed_amount', 'desc')
                ->limit(10)
                ->get();
            return view('checkout.checkout', compact('cartItems', 'subtotal', 'discount', 'shippingCharge', 'selectTax', 'total','address','selectedAddress', 'pincodeDiscount', 'pincodeOffer','availableCoupons'));
        }

        # ORDER PLACEMENT
        public function orderPlacement(Request $request){
            $userId        = Auth::id();
            $locale        = app()->getLocale();
            $paymentMethod = $request->payment_method;
            if($paymentMethod == 'cod'){
                return $this->processCODOrder($request, $userId, $locale);
            }
            return response()->json([
                'error' => true,
                'message' => 'Invalid payment method'
            ]);
        }

        # PROCESS COD ORDER IMMEDIATELY
        private function processCODOrder($request, $userId, $locale){
            return DB::transaction(function () use ($request, $userId, $locale){
                $normalCartItems = $this->getNormalCartItems($userId, $locale);
                $comboCartItems  = $this->getComboCartItems($userId, $locale);
                if($normalCartItems->isEmpty() && $comboCartItems->isEmpty()){
                    return response()->json(['error' => true, 'message' => 'Your cart is empty']);
                }
                $totals      = $this->calculateTotals($normalCartItems, $comboCartItems, $request);
                $orderNumber = 'ORD-' . strtoupper(Str::random(10));
                $address     = DB::table('custAddress')
                    ->where('id', $request->selected_address_id)
                    ->where('user_id', $userId)
                    ->where('status', 1)
                    ->first();
                if(!$address){
                    return response()->json([
                        'error'   => true, 
                        'message' => 'Invalid or unauthorized address'
                    ]);
                }
                # Check if pincode is in self-delivery zone
                $deliveryType           = 'rapidshyp';
                $isPincodeOfferDelivery = false;
                $deliveryNotes          = null;
                if($address->pin_code && $totals['pincodeDiscount'] > 0){
                    $pincodeOffer       = $this->getPincodeOffer($address->pin_code, $totals['subtotal']);
                    if($pincodeOffer){
                        $deliveryType   = 'self_delivery';
                        $isPincodeOfferDelivery = true;
                        $deliveryNotes  = 'Self-delivery zone - Pincode offer area. Do not ship via RapidShyp.';
                    }
                }
                
                # Create order
                $orderId = DB::table('orders')->insertGetId([
                    'user_id'                    => $userId,
                    'order_number'               => $orderNumber,
                    'delivery_type'              => $deliveryType,
                    'is_pincode_offer_delivery'  => $isPincodeOfferDelivery,
                    'delivery_pincode'           => $address->pin_code,
                    'delivery_notes'             => $deliveryNotes,
                    'shipping_address_id'        => $request->selected_address_id,
                    'payment_method'             => 'cod',
                    'subtotal'                   => $totals['subtotal'],
                    'discount'                   => $totals['discount'],
                    'shipping_charge'            => $totals['shippingCharge'],
                    'total'                      => $totals['total'],
                    'final_amount'               => $totals['finalAmount'],
                    'total_items'                => $normalCartItems->count() + $comboCartItems->count(),
                    'coupon_code'                => !empty($request->coupon_code) ? $request->coupon_code : null,
                    'coupon_amt'                 => (float)($totals['couponAmt'] ?? 0),
                    'pincode_discount'           => $totals['pincodeDiscount'] ?? 0, 
                    'order_status'               => 1,
                    'payment_status'             => 1,
                    'created_at'                 => now(),
                    'updated_at'                 => now(),
                ]);
                # Process order items and reduce stock
                $this->processOrderItems($orderId, $orderNumber, $normalCartItems, $comboCartItems);
                # Increment usage for all applied coupons (supports comma-separated)
                if($request->coupon_code){
                    $this->incrementCouponUsage($request->coupon_code);
                }
                # Clear cart
                DB::table('cart')->where('user_id', $userId)->delete();
                session()->forget('cart_product_ids');
                # Log order
                DB::table('order_logs')->insert([
                    'user_id'    => $userId,
                    'order_id'   => $orderId,
                    'order_sts'  => 1,
                    'created_at' => now(),
                ]);
                return response()->json([
                    'success'      => true,
                    'order_id'     => $orderId,
                    'order_number' => $orderNumber,
                    'message'      => 'Order placed successfully!'
                ]);
            });
        }

        # COMPLETE RAZORPAY ORDER AFTER PAYMENT VERIFICATION
        public function completeRazorpayOrder(Request $request){
            $request->validate([
                'payment_id' => 'required|integer',
                'order_id'   => 'nullable|string'
            ]);
            $userId = Auth::id();
            $locale = app()->getLocale();
            return DB::transaction(function () use ($request, $userId, $locale){
                $paymentId = $request->payment_id;
                // Get payment record
                $payment = DB::table('payments')
                    ->where('id', $paymentId)
                    ->where('user_id', $userId)
                    ->where('status', 'success')
                    ->where('created_at', '>', now()->subMinutes(30))
                    ->first();
                if(!$payment){
                    return response()->json(['error' => true, 'message' => 'Payment not found']);
                }
                $metadata        = json_decode($payment->metadata, true);
                $normalCartItems = $this->getNormalCartItems($userId, $locale);
                $comboCartItems  = $this->getComboCartItems($userId, $locale);
                if($normalCartItems->isEmpty() && $comboCartItems->isEmpty()){
                    return response()->json(['error' => true, 'message' => 'Cart is empty']);
                }
                
                $address = DB::table('custAddress')
                    ->where('id', $metadata['selected_address_id'])
                    ->where('user_id', $userId)
                    ->where('status', 1)
                    ->first();
                if(!$address){
                    return response()->json([
                        'error'   => true, 
                        'message' => 'Invalid or unauthorized address'
                    ]);
                }
                
                $orderNumber = 'ORD-' . strtoupper(Str::random(10));
                
                # Check if pincode is in self-delivery zone
                $deliveryType           = 'rapidshyp';
                $isPincodeOfferDelivery = false;
                $deliveryNotes          = null;
                $pincodeDiscount        = $metadata['pincode_discount'] ?? 0;
                if($address->pin_code && $pincodeDiscount > 0){
                    $pincodeOffer       = $this->getPincodeOffer($address->pin_code, $metadata['subtotal']);
                    if($pincodeOffer){
                        $deliveryType   = 'self_delivery';
                        $isPincodeOfferDelivery = true;
                        $deliveryNotes  = 'Self-delivery zone - Pincode offer area. Do not ship via RapidShyp.';
                    }
                }
                
                # Create order
                $orderId = DB::table('orders')->insertGetId([
                    'user_id'                    => $userId,
                    'order_number'               => $orderNumber,
                    'delivery_type'              => $deliveryType,
                    'is_pincode_offer_delivery'  => $isPincodeOfferDelivery,
                    'delivery_pincode'           => $address->pin_code,
                    'delivery_notes'             => $deliveryNotes,
                    'shipping_address_id'        => $metadata['selected_address_id'],
                    'payment_method'             => 'razorpay',
                    'razorpay_order_id'          => $payment->order_id,
                    'razorpay_payment_id'        => $payment->payment_id,
                    'razorpay_signature'         => $payment->signature,
                    'subtotal'                   => $metadata['subtotal'],
                    'discount'                   => $metadata['discount'],
                    'shipping_charge'            => $metadata['shipping_charge'],
                    'total'                      => $metadata['total'],
                    'final_amount'               => $payment->amount,
                    'total_items'                => $metadata['total_items'],
                    'coupon_code'                => !empty($metadata['coupon_code']) ? $metadata['coupon_code'] : null,
                    'coupon_amt'                 => (float)($metadata['coupon_amt'] ?? 0),
                    'pincode_discount'           => $metadata['pincode_discount'] ?? 0,
                    'order_status'               => 1,
                    'payment_status'             => 2,
                    'payment_date'               => now(),
                    'created_at'                 => now(),
                    'updated_at'                 => now(),
                ]);
                # Process order items
                $this->processOrderItems($orderId, $orderNumber, $normalCartItems, $comboCartItems);
                # Increment usage for all applied coupons (supports comma-separated)
                if(!empty($metadata['coupon_code'])){
                    $this->incrementCouponUsage($metadata['coupon_code']);
                }
                # Clear cart
                DB::table('cart')->where('user_id', $userId)->delete();
                session()->forget('cart_product_ids');
                # Log order
                DB::table('order_logs')->insert([
                    'user_id'    => $userId,
                    'order_id'   => $orderId,
                    'order_sts'  => 1,
                    'created_at' => now(),
                ]);
                return response()->json([
                    'success'      => true,
                    'order_id'     => $orderId,
                    'order_number' => $orderNumber,
                    'message'      => 'Order completed successfully!'
                ]);
            });
        }

        # INCREMENT COUPON USAGE — supports single code OR comma-separated multiple codes
        private function incrementCouponUsage($couponCode){
            if(!$couponCode){
                return;
            }
            // Split by comma to support multiple coupons e.g. "SAVE150,FIRST100"
            $codes = array_filter(array_map('trim', explode(',', $couponCode)));

            foreach($codes as $code){
                if(empty($code)) continue;
                DB::table('coupon')
                    ->where(function($query) use ($code){
                        $query->where('coupon_code_en', $code)
                              ->orWhere('coupon_code_ar', $code);
                    })
                    ->where('status', 1)
                    ->increment('usage_count');
            }
        }

        # HELPER METHODS
        private function getNormalCartItems($userId, $locale) {
            return DB::table('cart')
                ->join('products', 'cart.product_id', '=', 'products.id')
                ->leftJoin('product_variants', 'cart.variant_id', '=', 'product_variants.id')
                ->leftJoin('colors', 'product_variants.color_id', '=', 'colors.id')
                ->leftJoin('product_storage', function ($join) {
                    $join->on('product_storage.product_id', '=', 'products.id')
                        ->on('product_storage.variant_id', '=', 'cart.variant_id')
                        ->join('sizes', 'product_storage.size_id', '=', 'sizes.id')
                        ->whereColumn('sizes.size', 'cart.size');
                })
                ->where('cart.user_id', $userId)
                ->where('cart.is_combo', 0)
                ->whereNotNull('cart.product_id')
                ->where('products.status', 1)
                ->where('product_storage.status', 1)
                ->select(
                    'cart.id as cart_id',
                    'products.id as product_id',
                    'cart.variant_id',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as product_name"),
                    'products.price',
                    'products.actualPrice',
                    'cart.cart_quantity',
                    'cart.size',
                    DB::raw("COALESCE(colors.color_name_{$locale}, colors.color_name_en) as color_name"),
                    'colors.color_code',
                    DB::raw("COALESCE(product_variants.variant_image, products.image) as product_image"),
                    'product_storage.id as storage_id',
                    'product_storage.current_quantity'
                )
                ->get();
        }

        private function getComboCartItems($userId, $locale){
            return DB::table('cart')
                ->join('combo_offers', 'cart.combo_id', '=', 'combo_offers.id')
                ->where('cart.user_id', $userId)
                ->where('cart.is_combo', 1)
                ->where('combo_offers.is_active', 1)
                ->select(
                    'combo_offers.id as combo_id',
                    DB::raw("COALESCE(combo_offers.combo_name_{$locale}, combo_offers.combo_name_en) as combo_name"),
                    'combo_offers.combo_price as price',
                    'combo_offers.original_total_price as actualPrice'
                )
                ->get();
        }

        private function calculateTotals($normalCartItems, $comboCartItems, $request){
            $subtotal = 0;
            $discount = 0;
            foreach($normalCartItems as $item){
                $subtotal += $item->price * $item->cart_quantity;
                $discount += ($item->actualPrice - $item->price) * $item->cart_quantity;
            }
            foreach($comboCartItems as $item){
                $subtotal += $item->price;
                $discount += ($item->actualPrice - $item->price);
            }
            $shippingCharge  = $request->shipping_charge ?? 45;
            $total           = $subtotal + $shippingCharge;
            $pincodeDiscount = $request->pincode_discount ?? 0;
            $couponAmt       = (float)($request->coupon_amt ?? 0);
            $finalAmount     = $total - $pincodeDiscount - $couponAmt;
            return [
                'subtotal'        => $subtotal,
                'discount'        => $discount + $pincodeDiscount,
                'shippingCharge'  => $shippingCharge,
                'total'           => $total,
                'couponAmt'       => $couponAmt,
                'pincodeDiscount' => $pincodeDiscount,
                'finalAmount'     => $finalAmount
            ];
        }

        private function processOrderItems($orderId, $orderNumber, $normalCartItems, $comboCartItems){
            $orderItems = [];

            # Normal products with atomic stock check
            foreach($normalCartItems as $item){
                $affected = DB::table('product_storage')
                    ->where('id', $item->storage_id)
                    ->where('current_quantity', '>=', $item->cart_quantity)
                    ->decrement('current_quantity', $item->cart_quantity);

                if($affected === 0){
                    throw new \Exception("Insufficient stock for {$item->product_name} (Size: {$item->size}, Color: {$item->color_name}). Please refresh and try again.");
                }

                $orderItems[] = [
                    'order_number' => $orderNumber,
                    'order_id'     => $orderId,
                    'product_id'   => $item->product_id,
                    'variant_id'   => $item->variant_id,
                    'combo_id'     => null,
                    'is_combo'     => 0,
                    'quantity'     => $item->cart_quantity,
                    'price'        => $item->price,
                    'size'         => $item->size,
                    'color'        => $item->color_name,
                    'options'      => json_encode([
                        'color_code'    => $item->color_code,
                        'product_image' => $item->product_image
                    ]),
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            # Combo offers with atomic stock check
            foreach($comboCartItems as $combo){
                $comboProducts = DB::table('combo_products')
                    ->where('combo_id', $combo->combo_id)
                    ->get();

                foreach($comboProducts as $cp){
                    $affected = DB::table('product_storage')
                        ->where('product_id', $cp->product_id)
                        ->where('status', 1)
                        ->where('current_quantity', '>=', $cp->quantity)
                        ->decrement('current_quantity', $cp->quantity);

                    if($affected === 0){
                        throw new \Exception("Insufficient stock for combo product. Please refresh and try again.");
                    }
                }

                $orderItems[] = [
                    'order_number' => $orderNumber,
                    'order_id'     => $orderId,
                    'product_id'   => null,
                    'variant_id'   => null,
                    'combo_id'     => $combo->combo_id,
                    'is_combo'     => 1,
                    'quantity'     => 1,
                    'price'        => $combo->price,
                    'size'         => null,
                    'color'        => null,
                    'options'      => json_encode(['type' => 'combo', 'name' => $combo->combo_name]),
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ];
            }

            if(!empty($orderItems)){
                DB::table('order_items')->insert($orderItems);
            }

            if($normalCartItems->isNotEmpty()){
                $productIds = $normalCartItems->pluck('product_id')->filter()->unique()->toArray();
                app(\App\Services\inventoryService::class)->syncProductQuantities($productIds);
            }
        }

        # APPLY COUPON
        public function applyCoupon(Request $request){
            $request->validate([
                'coupon_code'  => 'required|string',
                'total_amount' => 'required|numeric|min:0',
            ]);
            $userId = Auth::id();
            $locale = app()->getLocale();
            $coupon = DB::table('coupon')
                ->select(
                    'id',
                    DB::raw("COALESCE(coupon_code_{$locale}, coupon_code_en) as coupon_code"),
                    DB::raw("COALESCE(coupon_name_{$locale}, coupon_name_en) as coupon_name"),
                    'discount_type',
                    'percentage',
                    'fixed_amount',
                    'max_discount_amount',
                    'min_order_value',
                    'usage_limit',
                    'usage_count',
                    'per_user_limit',
                    'applicable_for',
                    'valid_from',
                    'valid_until',
                    'status'
                )
                ->where(function($query) use ($request, $locale){
                    $query->where("coupon_code_en", $request->coupon_code)
                        ->orWhere("coupon_code_{$locale}", $request->coupon_code);
                })
                ->where('status', 1)
                ->first();
            if(!$coupon){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.invalid_coupon_code')
                ], 404);
            }

            # Check platform restriction via session (set when WebView loads /set-app-source)
            $source        = session('app_source', 'web'); // 'mobile' if WebView, 'web' otherwise
            $applicableFor = $coupon->applicable_for ?? 'all';
            if($applicableFor !== 'all' && $applicableFor !== $source){
                $platformMsg = $applicableFor === 'mobile'
                    ? __('messages.coupon_mobile_only')
                    : __('messages.coupon_web_only');
                return response()->json([
                    'success' => false,
                    'message' => $platformMsg
                ], 400);
            }

            # Check validity period
            $now = now();
            if($coupon->valid_from && $now < $coupon->valid_from){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.coupon_not_yet_active')
                ], 400);
            }
            if($coupon->valid_until && $now > $coupon->valid_until){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.coupon_expired')
                ], 400);
            }
            # Check minimum order value
            if($coupon->min_order_value && $request->total_amount < $coupon->min_order_value){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.min_order_not_met', [
                        'amount' => number_format($coupon->min_order_value, 2)
                    ])
                ], 400);
            }
            # Check total usage limit
            if($coupon->usage_limit && $coupon->usage_count >= $coupon->usage_limit){
                return response()->json([
                    'success' => false,
                    'message' => __('messages.coupon_usage_limit_reached')
                ], 400);
            }
            # Check per user limit
            if($userId && $coupon->per_user_limit){
                $userUsageCount = DB::table('orders')
                    ->where('user_id', $userId)
                    ->where(function($query) use ($coupon){
                        // Handle both single code and comma-separated codes in the coupon_code column
                        $query->where('coupon_code', $coupon->coupon_code)
                              ->orWhere('coupon_code', 'LIKE', $coupon->coupon_code . ',%')
                              ->orWhere('coupon_code', 'LIKE', '%,' . $coupon->coupon_code)
                              ->orWhere('coupon_code', 'LIKE', '%,' . $coupon->coupon_code . ',%');
                    })
                    ->whereNotNull('coupon_code')
                    ->count();
                if($userUsageCount >= $coupon->per_user_limit){
                    return response()->json([
                        'success' => false,
                        'message' => __('messages.coupon_user_limit_reached')
                    ], 400);
                }
            }
            # Calculate discount
            $discountAmt = 0;
            $totalAmount = $request->total_amount;
            if($coupon->discount_type === 'percentage'){
                $discountAmt = ($coupon->percentage / 100) * $totalAmount;
                if($coupon->max_discount_amount && $discountAmt > $coupon->max_discount_amount){
                    $discountAmt = $coupon->max_discount_amount;
                }
            }else{
                $discountAmt = $coupon->fixed_amount;
                if($discountAmt > $totalAmount){
                    $discountAmt = $totalAmount;
                }
            }
            return response()->json([
                'success' => true,
                'coupon' => [
                    'id'          => $coupon->id,
                    'code'        => $coupon->coupon_code,
                    'name'        => $coupon->coupon_name,
                    'type'        => $coupon->discount_type,
                    'percentage'  => $coupon->percentage,
                    'fixedAmount' => $coupon->fixed_amount,
                    'discountAmt' => round($discountAmt, 2),
                ]
            ]);
        }

        # SET APP SOURCE — called by WebView as its first URL (/set-app-source)
        public function setAppSource(){
            session(['app_source' => 'mobile']);
            return redirect('/');
        }

        # CLEAR APP SOURCE — optional, call on WebView destroy/logout
        public function clearAppSource(){
            session()->forget('app_source');
            return response()->json(['success' => true]);
        }

        # GET ACTIVE PINCODE OFFER
        private function getPincodeOffer($pincode, $subtotal){
            $today = date('Y-m-d');
            $offers = DB::table('pincode_offers')
                ->where('status', 1)
                ->where('is_active', 1)
                ->where(function($query) use ($today) {
                    $query->whereNull('start_date')
                        ->orWhere('start_date', '<=', $today);
                })
                ->where(function($query) use ($today) {
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', $today);
                })
                ->orderBy('display_order', 'asc')
                ->get();
            foreach($offers as $offer){
                $pincodes = json_decode($offer->pincodes, true);
                if(is_array($pincodes) && in_array($pincode, $pincodes)){
                    if($offer->min_order_amount && $subtotal < $offer->min_order_amount){
                        continue;
                    }
                    return $offer;
                }
            }
            return null;
        }

        # CALCULATE PINCODE DISCOUNT
        private function calculatePincodeDiscount($offer, $subtotal){
            if($offer->offer_type == 'percentage'){
                $discount = ($subtotal * $offer->offer_value) / 100;
                if($offer->max_discount && $discount > $offer->max_discount){
                    $discount = $offer->max_discount;
                }
                return round($discount, 2);
            }else{
                return $offer->offer_value;
            }
        }

        # GET PINCODE OFFER VIA AJAX
        public function checkPincodeOffer(Request $request){
            $addressId = $request->address_id;
            $subtotal  = $request->subtotal;
            $address   = DB::table('custAddress')
                ->where('id', $addressId)
                ->where('status', 1)
                ->first();
            if(!$address || !$address->pin_code){
                return response()->json([
                    'success' => false,
                    'discount' => 0,
                    'offer' => null
                ]);
            }
            $offer = $this->getPincodeOffer($address->pin_code, $subtotal);
            if($offer){
                $discount = $this->calculatePincodeDiscount($offer, $subtotal);
                $locale = app()->getLocale();
                $offerTitle = $locale == 'ar' ? $offer->title_ar : $offer->title_en;
                return response()->json([
                    'success' => true,
                    'discount' => $discount,
                    'offer' => [
                        'title' => $offerTitle,
                        'type' => $offer->offer_type,
                        'value' => $offer->offer_value
                    ]
                ]);
            }
            return response()->json([
                'success' => false,
                'discount' => 0,
                'offer' => null
            ]);
        }

        # ORDER PLACED MAIL
        public function sendMail($orderNumber ,$userMail){
            $toMail         = $userMail;
            $mail           = new PHPMailer(true);
            $companyDetails = DB::table('companyInformation')->where('status', 1)->first();
            list($pdf, $invoiceFilename) = $this->downloadInvoice($orderNumber);
            if(!$pdf){
                return 'Invoice generation failed.';
            }
            try{
                $mail->isSMTP();
                $mail->Host       = $companyDetails->email_host;
                $mail->SMTPAuth   = true;
                $mail->Username   = $companyDetails->email_username;
                $mail->Password   = $companyDetails->email_password;
                $mail->SMTPSecure = $companyDetails->smtp_secure;
                $mail->Port       = $companyDetails->port;
                $mail->setFrom($companyDetails->email_username, $companyDetails->companyName);
                $mail->addAddress($toMail, 'Recipient');
                $logoUrl          = asset('images/customization/company/' . $companyDetails->companyLogo); 
                $mail->isHTML(true);
                $mail->Subject    = 'Order Confirmation' . $companyDetails->companyName;
                $mail->Body = '
                    <html>
                        <head>
                            <style>
                                body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
                                .container { background-color: #ffffff; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
                                .header { text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eee; }
                                .header img { max-height: 60px; }
                                .content { padding-top: 20px; }
                                .content h2 { color: #333333; }
                                .content p { font-size: 14px; color: #555555; line-height: 1.5; }
                                .footer { text-align: center; font-size: 12px; color: #999999; margin-top: 30px; padding-top: 10px; border-top: 1px solid #eee; }
                                a { color: #1d4ed8; text-decoration: none; }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                <div class="header">
                                <img src="' . $logoUrl . '" alt="' . htmlspecialchars($companyDetails->companyName) . ' Logo">
                                </div>
                                <div class="content">
                                <h2>Order Confirmed 🎉</h2>
                                <p>Dear Customer,</p>
                                <p>Thank you for shopping with <strong>' . htmlspecialchars($companyDetails->companyName) . '</strong>. Your order has been <strong>successfully confirmed</strong>.</p>
                                <p><strong>Invoice Date:</strong> ' . date("F j, Y") . '</p>
                                <p><strong>Status:</strong> Confirmed</p>
                                </div>
                                <div class="footer">
                                &copy; ' . date("Y") . ' ' . htmlspecialchars($companyDetails->companyName) . '. All rights reserved.
                                </div>
                            </div>
                        </body>
                    </html>
                ';
                $mail->AltBody = 'Your order has been successfully confirmed. Invoice Date: ' . date("F j, Y") . '. Thank you for shopping with ' . $companyDetails->companyName . '.';
                $mail->addStringAttachment($pdf->output(), $invoiceFilename);
                $mail->send();
                return 'Message has been sent successfully';
            }catch(Exception $e){
                return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }
        }

        # DOWNLOAD INVOICE
        public function downloadInvoice($order_id){
            $locale = app()->getLocale();
            $order  = DB::table('orders')->where('order_number', $order_id)->first();
            if(!$order){
                return [null, null];
            }
            $products = DB::table('order_items')
                ->where('order_items.order_id', $order->id)
                ->join('products', 'order_items.product_id', '=', 'products.id')
                ->select(
                    'products.id',
                    DB::raw("COALESCE(products.products_{$locale}, products.products_en) as products"),
                    DB::raw("COALESCE(products.description_{$locale}, products.description_en) as description"),
                    'products.image',
                    'products.color',
                    'products.slug',
                    'order_items.size as orderSize',
                    'order_items.price as orderPrice',
                    'order_items.quantity as orderQuantity'
                )
                ->get();
            $taxDetails = DB::table('order_tax')
                ->join('tax', 'order_tax.tax_id', '=', 'tax.id')
                ->where('order_tax.status', '1')
                ->where('order_tax.order_id', $order->id)
                ->select('order_tax.tax_amount', 'tax.tax_name')
                ->get();
            $companyInfo = DB::table('companyInformation')->where('status', '1')->first();
            $pdf         = PDF::loadView('admin.orders.invoice', compact('order', 'products', 'companyInfo', 'taxDetails'));
            $filename    = 'invoice_' . Str::slug($order->order_number) . '.pdf';
            return [$pdf, $filename];
        }
    }