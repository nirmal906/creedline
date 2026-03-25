<?php
    namespace App\Services;
    use Illuminate\Support\Facades\Http;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\DB;
    use Exception;
    class rapidShypService{
        protected $apiKey;
        protected $baseUrl;
        protected $pickupAddress;
        public function __construct(){
            $this->apiKey        = config('rapidshyp.api_key');
            $this->baseUrl       = config('rapidshyp.base_url');
            $this->pickupAddress = config('rapidshyp.pickup_address');
        }

        # Create shipment order using Forward Wrapper API
        # This API creates order + shipment + generates labels in one call
        public function createShipment($order, $orderItems, $shippingAddress, $packageDetails){
            try{
                $companyConfig = \DB::table('companyInformation')
                    ->select('rapidshyp_pickup_address_name')
                    ->first();
                if(!$companyConfig){
                    return [
                        'success' => false,
                        'error'   => 'Kindly submit the Rapidshyp pickup address name in the dashboard'
                    ];
                }
                $pickupAddressName = trim($companyConfig?->rapidshyp_pickup_address_name);
                $items = [];
                foreach($orderItems as $item){
                    // ✅ FIX 1: Use variant_sku first, fall back to product_sku, then combo_id, then item id
                    $sku = null;
                    if(!empty($item->variant_sku)){
                        $sku = (string) $item->variant_sku;
                    } elseif(!empty($item->product_sku)){
                        $sku = (string) $item->product_sku;
                    } elseif(!empty($item->combo_id)){
                        $sku = 'COMBO-' . $item->combo_id;
                    } else {
                        $sku = 'ITEM-' . $item->id;
                    }

                    $itemData = [
                        'itemName'         => (string) ($item->name ?? 'Product'),
                        'sku'              => $sku,                             // ✅ Correct SKU
                        'description'      => (string) ($item->name ?? 'Product description'),
                        'units'            => (int) $item->quantity,
                        'unitPrice'        => (float) $item->price,
                        'tax'              => 0.0,
                        'hsn'              => '',
                        'brand'            => '',
                        'imageURL'         => '',
                        'isFragile'        => false,
                        'isPersonalisable' => false
                    ];
                    if(!empty($item->weight)){
                        $itemData['productWeight']  = (float) $item->weight;
                    }
                    if(!empty($item->length)){
                        $itemData['productLength']  = (float) $item->length;
                    }
                    if(!empty($item->breadth)){
                        $itemData['productBreadth'] = (float) $item->breadth;
                    }
                    if(!empty($item->height)){
                        $itemData['productHeight']  = (float) $item->height;
                    }
                    $items[] = $itemData;
                }

                // ⚠️ packageWeight: admin UI sends GRAMS (e.g. 500), RapidShyp expects KG (e.g. 0.5)
                $packageWeightKg = (float) $packageDetails['packageWeight'] / 1000;
                $packageLength   = (float) ($packageDetails['packageLength']);
                $packageBreadth  = (float) ($packageDetails['packageBreadth']);
                $packageHeight   = (float) ($packageDetails['packageHeight']);

                // ──────────────────────────────────────────────────────────────
                // PRICING EXPLANATION
                // ──────────────────────────────────────────────────────────────
                // orders.discount   = MRP markdown already baked into the unit selling price.
                //                     We send unitPrice = selling price, so DO NOT subtract
                //                     this again — doing so causes the wrong declared value.
                //                     e.g. 3 shirts at ₹549+₹549+₹999 = ₹2097 subtotal
                //                          discount = ₹1900 (MRP reduction) → NOT a further cut
                //
                // orders.coupon_amt   = extra reduction from coupon applied at checkout
                // orders.final_amount = actual amount customer paid / owes
                //
                // RapidShyp calculates:
                //   totalOrderValue = Σ(unitPrice × units) − totalDiscount + shippingCharges
                // → totalDiscount must only be coupon + pincode (reductions below selling price)
                // ──────────────────────────────────────────────────────────────
                $shippingCharge  = (float) ($order->shipping_charge ?? 0);
                $couponAmt       = (float) ($order->coupon_amt ?? 0);
                $pincodeDiscount = (float) ($order->pincode_discount ?? 0);
                $finalAmount     = (float) ($order->final_amount ?? 0);

                // Only real additional discounts, NOT the MRP-to-selling-price markdown
                $totalDiscount   = $couponAmt + $pincodeDiscount;

                // COD  → agent collects finalAmount at door, prepaid = 0
                // Prepaid → already paid online, agent collects 0
                $isCOD             = strtolower($order->payment_method) === 'cod';
                $collectableAmount = $isCOD ? $finalAmount : 0.0;
                $prepaidAmount     = $isCOD ? 0.0 : $finalAmount;
                $paymentMethod     = $isCOD ? 'COD' : 'PREPAID';

                # Build the request payload according to Forward Wrapper API
                $requestData = [
                    'orderId'               => (string) $order->order_number,
                    'orderDate'             => (string) date('Y-m-d', strtotime($order->created_at)),
                    'pickupAddressName'     => (string) $pickupAddressName,
                    'pickupLocation'        => [
                        'contactName'       => (string) $this->pickupAddress['contact_name'],
                        'pickupName'        => (string) $this->pickupAddress['name'],
                        'pickupEmail'       => (string) $this->pickupAddress['email'],
                        'pickupPhone'       => (string) $this->pickupAddress['phone'],
                        'pickupAddress1'    => (string) $this->pickupAddress['address_line_1'],
                        'pickupAddress2'    => (string) ($this->pickupAddress['address_line_2'] ?? ''),
                        'pinCode'           => (string) $this->pickupAddress['pincode'],
                    ],
                    'storeName'             => 'DEFAULT',
                    'billingIsShipping'     => true,
                    'shippingAddress'       => [
                        'firstName'         => (string) $this->splitName($shippingAddress->name)['first'],
                        'lastName'          => (string) $this->splitName($shippingAddress->name)['last'],
                        'addressLine1'      => (string) $this->buildAddressLine1($shippingAddress),
                        'addressLine2'      => (string) $this->buildAddressLine2($shippingAddress),
                        'pinCode'           => (string) $shippingAddress->pin_code,
                        'email'             => (string) ($shippingAddress->email ?? $order->user_email ?? ''),
                        'phone'             => (string) ($shippingAddress->mobile ?? $order->mobile ?? ''),
                    ],
                    'billingAddress'        => [
                        'firstName'         => (string) $this->splitName($shippingAddress->name)['first'],
                        'lastName'          => (string) $this->splitName($shippingAddress->name)['last'],
                        'addressLine1'      => (string) $this->buildAddressLine1($shippingAddress),
                        'addressLine2'      => (string) $this->buildAddressLine2($shippingAddress),
                        'pinCode'           => (string) $shippingAddress->pin_code,
                        'email'             => (string) ($shippingAddress->email ?? $order->user_email ?? ''),
                        'phone'             => (string) ($shippingAddress->mobile ?? $order->mobile ?? ''),
                    ],
                    'orderItems'            => $items,
                    'paymentMethod'         => $paymentMethod,             
                    'shippingCharges'       => $shippingCharge,          
                    'giftWrapCharges'       => 0.0,
                    'transactionCharges'    => 0.0,
                    'totalDiscount'         => $totalDiscount,       # coupon + pincode only (NOT MRP markdown)
                    'codCharges'            => $isCOD ? 0.0 : 0.0,   # set if your agreement has COD charges
                    'collectableAmount'     => $collectableAmount,   # finalAmount for COD, 0 for prepaid
                    'prepaidAmount'         => $prepaidAmount,       # 0 for COD, finalAmount for prepaid
                    'packageDetails'        => [
                        'packageLength'     => $packageLength,
                        'packageBreadth'    => $packageBreadth,
                        'packageHeight'     => $packageHeight,
                        'packageWeight'     => $packageWeightKg,     # in KG (e.g. 0.5, not 500)
                    ],
                ];

                Log::info('Creating RapidShyp shipment via Forward Wrapper API', [
                    'order_number'       => $order->order_number,
                    'payment_method'     => $paymentMethod,
                    'final_amount'       => $finalAmount,
                    'coupon_amt'         => $couponAmt,
                    'pincode_discount'   => $pincodeDiscount,
                    'total_discount'     => $totalDiscount,       # coupon+pincode only
                    'shipping_charge'    => $shippingCharge,
                    'collectable_amount' => $collectableAmount,
                    'prepaid_amount'     => $prepaidAmount,
                    'package_weight_kg'  => $packageWeightKg,
                    'package_details'    => $requestData['packageDetails'],
                    'item_skus'          => array_column($items, 'sku'),
                ]);

                $response = Http::withHeaders([
                    'Content-Type'    => 'application/json',
                    'rapidshyp-token' => $this->apiKey,
                ])->post($this->baseUrl . 'v1/wrapper', $requestData);

                if($response->successful()){
                    $data = $response->json();
                    Log::info('RapidShyp shipment created successfully', [
                        'order_number' => $order->order_number,
                        'response'     => $data
                    ]);
                    $shipment = $data['shipment'][0] ?? null;
                    return [
                        'success'            => true,
                        'data'               => $data,
                        'order_created'      => $data['orderCreated'] ?? false,
                        'shipment_id'        => $shipment['shipmentId'] ?? null,
                        'awb_number'         => $shipment['awb'] ?? null,
                        'tracking_id'        => $shipment['awb'] ?? null,
                        'courier_code'       => $shipment['courierCode'] ?? null,
                        'courier_name'       => $shipment['courierName'] ?? null,
                        'label_url'          => $shipment['labelURL'] ?? null,
                        'manifest_url'       => $shipment['manifestURL'] ?? null,
                        'pickup_scheduled'   => $shipment['pickupScheduled'] ?? false,
                        'routing_code'       => $shipment['routingCode'] ?? null,
                        'collectable_amount' => $shipment['collectableAmount'] ?? 0,
                    ];
                }else{
                    $errorData = $response->json();
                    Log::error('RapidShyp shipment creation failed', [
                        'order_number' => $order->order_number,
                        'status'       => $response->status(),
                        'response'     => $errorData
                    ]);
                    return [
                        'success' => false,
                        'error'   => $errorData['remarks'] ?? $errorData['message'] ?? 'Failed to create shipment',
                        'status'  => $errorData['status'] ?? 'ERROR',
                    ];
                }
            }catch(Exception $e){
                Log::error('RapidShyp shipment exception', [
                    'order_number' => $order->order_number ?? 'unknown',
                    'error'        => $e->getMessage(),
                    'trace'        => $e->getTraceAsString()
                ]);
                return [
                    'success' => false,
                    'error'   => $e->getMessage(),
                ];
            }
        }

        # De-allocate shipment AWB from RapidShyp
        public function deallocateShipment($orderId, $shipmentId){
            try{
                $requestData = [
                    'orderId'    => (string) $orderId,
                    'shipmentId' => (string) $shipmentId,
                ];
                $response = Http::withHeaders([
                    'Content-Type'    => 'application/json',
                    'rapidshyp-token' => $this->apiKey,
                ])->post($this->baseUrl . 'v1/de_allocate_shipment', $requestData);
                if($response->successful()){
                    $data = $response->json();
                    Log::info('RapidShyp shipment de-allocated successfully', [
                        'order_id'    => $orderId,
                        'shipment_id' => $shipmentId,
                        'response'    => $data
                    ]);
                    return [
                        'success' => true,
                        'message' => $data['remarks'] ?? 'Shipment successfully de-allocated',
                        'data'    => $data
                    ];
                }else{
                    $errorData = $response->json();
                    Log::error('RapidShyp shipment de-allocation failed', [
                        'order_id'    => $orderId,
                        'shipment_id' => $shipmentId,
                        'status'      => $response->status(),
                        'response'    => $errorData
                    ]);
                    return [
                        'success' => false,
                        'error'   => $errorData['remarks'] ?? $errorData['message'] ?? 'Failed to de-allocate shipment'
                    ];
                }
            }catch(Exception $e){
                Log::error('RapidShyp de-allocation exception', [
                    'order_id'    => $orderId,
                    'shipment_id' => $shipmentId,
                    'error'       => $e->getMessage(),
                ]);
                return [
                    'success' => false,
                    'error'   => $e->getMessage(),
                ];
            }
        }

        # Cancel order in RapidShyp
        public function cancelOrder($orderId, $storeName = 'DEFAULT'){
            try{
                $requestData = [
                    'orderId'   => (string) $orderId,
                    'storeName' => (string) $storeName,
                ];
                $response = Http::withHeaders([
                    'Content-Type'    => 'application/json',
                    'rapidshyp-token' => $this->apiKey,
                ])->post($this->baseUrl . 'v1/cancel_order', $requestData);
                if($response->successful()){
                    $data = $response->json();
                    Log::info('RapidShyp order canceled successfully', [
                        'order_id' => $orderId,
                        'response' => $data
                    ]);
                    return [
                        'success' => true,
                        'message' => $data['remarks'] ?? 'Order canceled successfully',
                        'data'    => $data
                    ];
                }else{
                    $errorData = $response->json();
                    Log::error('RapidShyp order cancellation failed', [
                        'order_id' => $orderId,
                        'status'   => $response->status(),
                        'response' => $errorData
                    ]);
                    return [
                        'success' => false,
                        'error'   => $errorData['remarks'] ?? $errorData['message'] ?? 'Failed to cancel order'
                    ];
                }
            }catch(Exception $e){
                Log::error('RapidShyp order cancellation exception', [
                    'order_id' => $orderId,
                    'error'    => $e->getMessage(),
                ]);
                return [
                    'success' => false,
                    'error'   => $e->getMessage(),
                ];
            }
        }

        # Split full name into first and last name
        private function splitName($fullName){
            $parts = explode(' ', trim($fullName), 2);
            return [
                'first' => $parts[0] ?? 'Customer',
                'last'  => $parts[1] ?? ''
            ];
        }

        # Build address line 1 from shipping address
        private function buildAddressLine1($shippingAddress){
            $parts = array_filter([
                $shippingAddress->house_no ?? null,
                $shippingAddress->street_name ?? null,
                $shippingAddress->building_name ?? null,
            ]);
            $address = implode(', ', $parts);
            return strlen($address) >= 3 ? $address : 'Address Line 1';
        }

        # Build address line 2 from shipping address
        private function buildAddressLine2($shippingAddress){
            return $shippingAddress->area_locality ?? '';
        }

        # Map RapidShyp tracking status to internal order status
        public function mapTrackingStatus($rapidshypStatus){
            $statusMap = [
                'SCB'     => ['admin_sts' => 3, 'name' => 'Shipment Booked'],
                'PSH'     => ['admin_sts' => 3, 'name' => 'Pickup Scheduled'],
                'OFP'     => ['admin_sts' => 3, 'name' => 'Out for Pickup'],
                'PUE'     => ['admin_sts' => 3, 'name' => 'Pickup Exception'],
                'PCN'     => ['admin_sts' => 7, 'name' => 'Pickup Cancelled'],
                'PUC'     => ['admin_sts' => 3, 'name' => 'Pickup Completed'],
                'SPD'     => ['admin_sts' => 3, 'name' => 'Shipped/Dispatched'],
                'INT'     => ['admin_sts' => 3, 'name' => 'In Transit'],
                'RAD'     => ['admin_sts' => 3, 'name' => 'Reached at Destination'],
                'DED'     => ['admin_sts' => 3, 'name' => 'Delivery Delayed'],
                'OFD'     => ['admin_sts' => 3, 'name' => 'Out for Delivery'],
                'DEL'     => ['admin_sts' => 4, 'name' => 'Delivered'],
                'UND'     => ['admin_sts' => 3, 'name' => 'Undelivered'],
                'RTO_REQ' => ['admin_sts' => 5, 'name' => 'RTO Requested'],
                'RTO'     => ['admin_sts' => 5, 'name' => 'RTO Confirmed'],
                'RTO_INT' => ['admin_sts' => 5, 'name' => 'RTO In Transit'],
                'RTO_RAD' => ['admin_sts' => 5, 'name' => 'RTO - Reached at Destination'],
                'RTO_OFD' => ['admin_sts' => 5, 'name' => 'RTO Out for Delivery'],
                'RTO_DEL' => ['admin_sts' => 5, 'name' => 'RTO Delivered'],
                'RTO_UND' => ['admin_sts' => 5, 'name' => 'RTO Undelivered'],
                'CAN'     => ['admin_sts' => 7, 'name' => 'Shipment Cancelled'],
                'ONH'     => ['admin_sts' => 3, 'name' => 'Shipment On Hold'],
                'LST'     => ['admin_sts' => 5, 'name' => 'Shipment Lost'],
                'DMG'     => ['admin_sts' => 5, 'name' => 'Shipment Damaged'],
                'MSR'     => ['admin_sts' => 3, 'name' => 'Shipment Misrouted'],
                'DPO'     => ['admin_sts' => 7, 'name' => 'Shipment Disposed-Off'],
            ];
            return $statusMap[$rapidshypStatus] ?? ['admin_sts' => 3, 'name' => 'Unknown Status'];
        }
    }
?>