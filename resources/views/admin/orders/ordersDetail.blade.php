@extends('admin.layouts.app')
@section('content')
<div class="container-fluid py-2" @if(app()->getLocale() == 'ar') dir="rtl" @endif>
    <!-- Header Section with Status Badge -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div class="flex flex-col sm:flex-row sm:items-center">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.orders') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </a>
                <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.order') }} #{{ $order->order_number }}</h1>
                <span class="ml-2 px-3 py-1 {{ $order->payment_status == 1 ? 'bg-yellow-100 text-yellow-800' : ($order->payment_status == 2 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }} text-xs font-medium rounded-full">
                    {{ $order->payment_status == 1 ? __('messages.payment_pending') : ($order->payment_status == 2 ? __('messages.paid') : __('messages.payment_failed')) }}
                </span>
            </div>
            <div class="mt-2 sm:mt-0 sm:ml-4 text-gray-600 text-sm">
                <span>{{ __('messages.placed_on') }} {{ date('F d, Y \a\t h:i A', strtotime($order->created_at)) }}</span>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            <!-- Download Invoice -->
            <button class="inline-flex items-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition-colors" id="downloadInvoice">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                {{ __('messages.download_invoice') }}
            </button>
            <!-- Confirm Order -->
            @if($order->admin_order_sts == 0)
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors changeStsBtn" id="confirmOrderBtn">
                    {{ __('messages.confirm_order') }}
                </button>
            @endif
            <!-- Mark As Processing -->
            @if($order->admin_order_sts == 1)
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors changeStsBtn" id="markProcessingBtn">
                    {{ __('messages.mark_as_processing') }}
                </button>
            @endif
            <!-- Mark As Shipped -->
            @if($order->admin_order_sts == 2)
                @if($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1)
                    {{-- Self-delivery: Simple button without package details --}}
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center changeStsBtn" id="markShippedBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Mark as Shipped (Self-Delivery)
                    </button>
                @else
                    {{-- RapidShyp delivery: Show package details dialog --}}
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors flex items-center changeStsBtn" id="markShippedBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Create Shipment in RapidShyp
                    </button>
                @endif
            @endif
            <!-- Mark as Delivered (for self-delivery) -->
            @if($order->admin_order_sts == 3 && ($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1))
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors changeStsBtn" id="markDeliveredBtn">
                    {{ __('messages.mark_as_delivered') }}
                </button>
            @endif
            <!-- Show delivery type badge -->
            <div class="inline-flex items-center {{ ($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1) ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} px-3 py-1 rounded-full text-xs font-medium">
                @if($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1)
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Self-Delivery
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7h2.7A1.3 1.3 0 0118 8.3v5.2a1.5 1.5 0 01-.1.5 2.5 2.5 0 01-4.9 0H12a1 1 0 01-1-1v-5a1 1 0 011-1h2z"/>
                    </svg>
                    RapidShyp Delivery
                @endif
            </div>
            <!-- Cancel Order (Only before delivery) -->
            @if(in_array($order->admin_order_sts, [0, 1, 2, 3]))
                <button class="bg-white border border-red-500 text-red-500 hover:bg-red-50 px-4 py-2 rounded-md text-sm font-medium transition-colors changeStsBtn" id="cancelOrderBtn">
                    {{ __('messages.cancel_order') }}
                </button>
            @endif
        </div>
    </div>
    <!-- Shipping Tracking Information -->
    @if(!empty($order->rapidshyp_tracking_id))
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.shipping_details') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border-l-4 border-blue-500 pl-4">
                <p class="text-sm text-gray-600">{{ __('messages.tracking_id') }}</p>
                <p class="font-semibold text-gray-900">{{ $order->rapidshyp_tracking_id }}</p>
            </div>
            @if(!empty($order->awb_number))
            <div class="border-l-4 border-green-500 pl-4">
                <p class="text-sm text-gray-600">{{ __('messages.awb_number') }}</p>
                <p class="font-semibold text-gray-900">{{ $order->awb_number }}</p>
            </div>
            @endif
            @if(!empty($order->courier_name))
            <div class="border-l-4 border-purple-500 pl-4">
                <p class="text-sm text-gray-600">{{ __('messages.courier') }}</p>
                <p class="font-semibold text-gray-900">{{ $order->courier_name }}</p>
            </div>
            @endif
        </div>
        @if(!empty($order->shipping_label_url))
        <div class="mt-4">
            <a href="{{ $order->shipping_label_url }}" target="_blank" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                {{ __('messages.download_shipping_label') }}
            </a>
        </div>
        @endif
    </div>
    @endif
    <!-- Order Progress Tracker -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <input type="hidden" name="" id="order_id" value="{{ $order->id }}">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">{{ __('messages.order_status') }}</h2>
        <div class="flex flex-col md:flex-row items-center justify-between mb-2">
            @php
                $current_step = 0;
                $statusLabels = [
                    0 => __('messages.order_not_confirmed'),
                    1 => __('messages.order_confirmed'),
                    2 => __('messages.processing'),
                    3 => __('messages.shipping'),
                    4 => __('messages.delivered'),
                    5 => __('messages.returned'),
                    6 => __('messages.refunded'),
                    7 => __('messages.cancelled'),
                ];
                $currentStatus = $order->admin_order_sts;
                if($currentStatus == 1 && $order->payment_status == 2){
                    $current_step = 1;
                }else{
                    $current_step = $currentStatus;
                }
                $steps = [
                    ['name' => __('messages.order_not_confirmed'), 'status' => $current_step >= 0 ? 'complete' : 'upcoming', 'icon' => 'clipboard'],
                    ['name' => __('messages.order_confirmed'), 'status' => $current_step >= 1 ? 'complete' : ($current_step == 0 ? 'current' : 'upcoming'), 'icon' => 'check'],
                    ['name' => __('messages.processing'), 'status' => $current_step >= 2 ? 'complete' : ($current_step == 1 ? 'current' : 'upcoming'), 'icon' => 'refresh'],
                    ['name' => __('messages.shipping'), 'status' => $current_step >= 3 ? 'complete' : ($current_step == 2 ? 'current' : 'upcoming'), 'icon' => 'truck'],
                    ['name' => __('messages.delivered'), 'status' => $current_step >= 4 ? 'complete' : ($current_step == 3 ? 'current' : 'upcoming'), 'icon' => 'package'],
                ];
                if ($current_step == 5) {
                    $steps[] = ['name' => __('messages.returned'), 'status' => 'complete', 'icon' => 'arrow-left'];
                } elseif ($current_step == 6) {
                    $steps[] = ['name' => __('messages.refunded'), 'status' => 'complete', 'icon' => 'currency-dollar'];
                }
                $orderDate = new DateTime($order->created_at);
                $expectedDeliveryStart = clone $orderDate;
                $expectedDeliveryStart->modify('+4 days');
                $expectedDeliveryEnd = clone $orderDate;
                $expectedDeliveryEnd->modify('+5 days');
            @endphp
            @foreach($steps as $index => $step)
                <div class="flex flex-col items-center w-full">
                    <div class="relative">
                        <div class="flex items-center justify-center w-10 h-10 rounded-full
                            {{ $step['status'] === 'complete' ? 'bg-green-500 text-white' :
                            ($step['status'] === 'current' ? 'bg-gray-200 text-gray-500' : 'bg-gray-200 text-gray-500') }}">
                            @if($step['status'] === 'complete')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
                            @elseif($step['icon'] === 'clipboard')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M8 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" />
                                    <path d="M6 3a2 2 0 00-2 2v11a2 2 0 002 2h8a2 2 0 002-2V5a2 2 0 00-2-2 3 3 0 01-3 3H9a3 3 0 01-3-3z" />
                                </svg>
                            @elseif($step['icon'] === 'refresh')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
                                </svg>
                            @elseif($step['icon'] === 'truck')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                    <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7h2.7A1.3 1.3 0 0118 8.3v5.2a1.5 1.5 0 01-.1.5 2.5 2.5 0 01-4.9 0H12a1 1 0 01-1-1v-5a1 1 0 011-1h2z" />
                                </svg>
                            @elseif($step['icon'] === 'package')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z" />
                                </svg>
                            @elseif($step['icon'] === 'arrow-left')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                                </svg>
                            @elseif($step['icon'] === 'currency-dollar')
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                </svg>
                            @else
                                <span class="text-sm font-medium">{{ $index + 1 }}</span>
                            @endif
                        </div>
                    </div>
                    <span class="mt-2 text-sm font-medium {{
                        $step['status'] === 'complete' ? 'text-green-600' :
                        ($step['status'] === 'current' ? 'text-gray-500' : 'text-gray-500')
                    }}">{{ $step['name'] }}</span>
                    @if($index < count($steps) - 1)
                        <div class="hidden md:block w-full h-[2px] bg-gray-200 absolute top-5 left-1/2" style="z-index: -1;"></div>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="text-sm text-gray-500 text-center mt-4">
            @if($current_step < 5)
                <!-- Additional steps can be handled here -->
            @elseif($current_step == 5)
                <span class="font-medium text-amber-600">{{ __('messages.order_has_been_returned') }}</span>
            @elseif($current_step == 6)
                <span class="font-medium text-blue-600">{{ __('messages.order_has_been_refunded') }}</span>
            @elseif($current_step == 7)
                <span class="font-medium text-red-600">{{ __('messages.order_has_been_cancelled') }}</span>
            @endif
        </div>
        <div class="mt-4 p-3 bg-gray-50 rounded-md">
            <p class="text-sm text-gray-600">
                <span class="font-medium">{{ __('messages.current_status') }}:</span>
                <span class="{{
                    $current_step == 4 ? 'text-green-600' :
                    ($current_step == 5 ? 'text-amber-600' :
                    ($current_step == 6 ? 'text-blue-600' :
                    ($current_step == 7 ? 'text-red-600' : 'text-gray-800')))
                }}">{{ $statusLabels[$current_step] }}</span>
            </p>
        </div>
    </div>
    <!-- Order Details Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Products -->
        <div class="lg:col-span-8 space-y-6">
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('messages.products') }}</h2>
                    <span class="text-sm text-gray-500">{{ $order->total_items }} {{ __('messages.items') }}</span>
                </div>
                <div class="">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left font-medium text-white">{{ __('messages.product') }}</th>
                                <th class="px-6 py-3 text-left font-medium text-white">{{ __('messages.details') }}</th>
                                <th class="px-6 py-3 text-left font-medium text-white">{{ __('messages.qty') }}</th>
                                <th class="px-6 py-3 text-left font-medium text-white">{{ __('messages.price') }}</th>
                                <th class="px-6 py-3 text-left font-medium text-white">{{ __('messages.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($products as $index => $product)
                                @php
                                    $itemTotal = $product->orderPrice * $product->orderQuantity;
                                @endphp
                                <tr class="{{ $product->combo_id ? 'bg-amber-50' : '' }}">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="h-16 w-16 flex-shrink-0 bg-gray-100 rounded-md overflow-hidden">
                                                @if($product->combo_id)
                                                    <img src="{{ asset('images/combos/' . $product->image) }}" 
                                                        alt="{{ $product->name }}" 
                                                        class="h-full w-full object-cover">
                                                @else
                                                    @php
                                                        // Use variant image if available, otherwise use product image
                                                        $displayImage = $product->variantImage ?? $product->image;
                                                    @endphp
                                                    <img src="{{ asset('images/variants/' . $displayImage) }}" 
                                                        alt="{{ $product->name }}" 
                                                        class="h-full w-full object-cover">
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                                @if($product->combo_id)
                                                    <span class="inline-block mt-1 px-2 py-1 bg-amber-600 text-white text-xs rounded-full">
                                                        {{ __('messages.combo_offer') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($product->combo_id)
                                            <!-- Combo products list with size and color -->
                                            <div class="text-sm text-gray-700">
                                                <div class="space-y-2">
                                                    @foreach($product->combo_products as $cp)
                                                        <div class="bg-white border border-gray-200 rounded-md p-2">
                                                            <div class="flex items-start justify-between">
                                                                <div class="flex-1">
                                                                    <p class="text-sm font-medium text-gray-900">{{ $cp->products }}</p>
                                                                    <div class="mt-1 space-y-1">
                                                                        <!-- Quantity -->
                                                                        <div class="flex items-center text-xs text-gray-600">
                                                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"/>
                                                                            </svg>
                                                                            <span>Qty: {{ $cp->quantity }}</span>
                                                                        </div>
                                                                        
                                                                        <!-- SKU if available -->
                                                                        @if($cp->variant_sku)
                                                                            <div class="flex items-center">
                                                                                <span class="text-xs text-gray-500 mr-1">SKU:</span>
                                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-mono font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                                                    {{ $cp->variant_sku }}
                                                                                </span>
                                                                            </div>
                                                                        @endif
                                                                        
                                                                        <!-- Size -->
                                                                        @if($cp->size)
                                                                            <div class="flex items-center">
                                                                                <span class="text-xs text-gray-500 mr-1">Size:</span>
                                                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                                                    {{ $cp->size }}
                                                                                </span>
                                                                            </div>
                                                                        @endif
                                                                        
                                                                        <!-- Color -->
                                                                        @if($cp->color_name)
                                                                            <div class="flex items-center">
                                                                                <span class="text-xs text-gray-500 mr-1">Color:</span>
                                                                                <div class="flex items-center">
                                                                                    @if($cp->color_code)
                                                                                        <span class="inline-block w-3 h-3 rounded-full border border-gray-300 mr-1" 
                                                                                            style="background-color: {{ $cp->color_code }}"></span>
                                                                                    @endif
                                                                                    <span class="text-xs font-medium text-gray-700">{{ $cp->color_name }}</span>
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <!-- Regular product size and color -->
                                            <div class="space-y-2">
                                                @if($product->variantSKU)
                                                    <div class="flex items-center">
                                                        <span class="text-xs text-gray-600 mr-2">{{ __('messages.sku') }}:</span>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-mono font-medium bg-blue-50 text-blue-700 border border-blue-200">
                                                            {{ $product->variantSKU }}
                                                        </span>
                                                    </div>
                                                @endif
                                                @if($product->orderColor)
                                                    <div class="flex items-center">
                                                        <span class="text-xs text-gray-600 mr-2">{{ __('messages.color') }}:</span>
                                                        <div class="flex items-center">
                                                            @if($product->orderColorCode)
                                                                <span class="inline-block w-4 h-4 rounded-full border border-gray-300 mr-1" 
                                                                    style="background-color: {{ $product->orderColorCode }}"></span>
                                                            @endif
                                                            <span class="text-sm font-medium text-gray-700">{{ $product->orderColor }}</span>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if($product->orderSize)
                                                    <div class="flex items-center">
                                                        <span class="text-xs text-gray-600 mr-2">{{ __('messages.size') }}:</span>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                            {{ $product->orderSize }}
                                                        </span>
                                                    </div>
                                                @endif
                                                @if(!$product->variantSKU && !$product->orderColor && !$product->orderSize)
                                                    <span class="text-gray-400 text-sm">-</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-700">{{ $product->orderQuantity }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-900 font-medium">₹{{ number_format($product->orderPrice, 2) }}</div>
                                        @if($product->actualPrice && $product->actualPrice > $product->orderPrice)
                                            <div class="text-xs text-gray-500 line-through">₹{{ number_format($product->actualPrice, 2) }}</div>
                                            @if($product->discount)
                                                <div class="text-xs text-green-600">Save ₹{{ number_format($product->discount, 2) }}</div>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">₹{{ number_format($itemTotal, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-6 py-3"></td>
                                <td class="px-6 py-3 text-right font-medium text-gray-700">{{ __('messages.total') }}:</td>
                                <td class="px-6 py-3 font-bold text-lg">₹{{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <!-- Timeline -->
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('messages.order_timeline') }}</h2>
                    <span class="text-xs text-gray-500">{{ __('messages.all_times_in_ist') }}</span>
                </div>
                <div class="p-6 relative">
                    @php
                        $orderDate = new DateTime($order->created_at);
                        $timeline = [
                            [
                                'status' => 'completed',
                                'title' => __('messages.order_placed'),
                                'date' => $orderDate->format('n/d/Y'),
                                'time' => $orderDate->format('g:i A'),
                                'details' => str_replace(':number', $order->order_number, __('messages.order_placed_details')),
                            ],
                        ];
                        if ($order->admin_order_sts >= 1) {
                            $confirmedDate = new DateTime($order->order_confirm_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.order_confirmed'),
                                'date' => $confirmedDate->format('n/d/Y'),
                                'time' => $confirmedDate->format('g:i A'),
                                'details' => __('messages.order_confirmed'),
                            ];
                        } else {
                            $timeline[] = [
                                'status' => 'pending',
                                'title' => __('messages.order_confirmed'),
                                'details' => __('messages.awaiting_confirmation'),
                            ];
                        }
                        if ($order->admin_order_sts >= 2) {
                            $processingDate = new DateTime($order->processing_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.processing'),
                                'date' => $processingDate->format('n/d/Y'),
                                'time' => $processingDate->format('g:i A'),
                                'details' => __('messages.order_prepared_for_shipping'),
                            ];
                        } else {
                            $timeline[] = [
                                'status' => 'pending',
                                'title' => __('messages.processing'),
                                'details' => __('messages.pending'),
                            ];
                        }
                        if ($order->admin_order_sts >= 3) {
                            $shippingDate = new DateTime($order->shipped_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.shipping'),
                                'date' => $shippingDate->format('n/d/Y'),
                                'time' => $shippingDate->format('g:i A'),
                                'details' => __('messages.order_shipped'),
                            ];
                        } else {
                            $timeline[] = [
                                'status' => 'pending',
                                'title' => __('messages.shipping'),
                                'details' => __('messages.pending'),
                            ];
                        }
                        if ($order->admin_order_sts >= 4) {
                            $deliveredDate = new DateTime($order->delivered_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.delivered'),
                                'date' => $deliveredDate->format('n/d/Y'),
                                'time' => $deliveredDate->format('g:i A'),
                                'details' => __('messages.order_delivered_successfully'),
                            ];
                        } else {
                            $timeline[] = [
                                'status' => 'pending',
                                'title' => __('messages.delivered'),
                            ];
                        }
                        if ($order->admin_order_sts == 5) {
                            $returnDate = new DateTime($order->return_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.returned'),
                                'date' => $returnDate->format('n/d/Y'),
                                'time' => $returnDate->format('g:i A'),
                                'details' => __('messages.order_has_been_returned'),
                            ];
                        }
                        if ($order->admin_order_sts == 6) {
                            $refundDate = new DateTime($order->refund_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.refunded'),
                                'date' => $refundDate->format('n/d/Y'),
                                'time' => $refundDate->format('g:i A'),
                                'details' => __('messages.order_has_been_refunded'),
                            ];
                        }
                        if ($order->admin_order_sts == 7) {
                            $cancelDate = new DateTime($order->cancelled_date);
                            $timeline[] = [
                                'status' => 'completed',
                                'title' => __('messages.cancelled'),
                                'date' => $cancelDate->format('n/d/Y'),
                                'time' => $cancelDate->format('g:i A'),
                                'details' => __('messages.order_has_been_cancelled'),
                            ];
                        }
                    @endphp
                    <div class="relative ml-4 border-l-2 border-gray-200">
                        @foreach($timeline as $index => $event)
                            @php
                                $statusColors = [
                                    'completed' => [
                                        'dot' => 'bg-green-500',
                                        'text' => 'text-gray-800',
                                        'time' => 'text-gray-600'
                                    ],
                                    'pending' => [
                                        'dot' => 'border-2 border-gray-300 bg-white',
                                        'text' => 'text-gray-500',
                                        'time' => 'text-gray-400'
                                    ]
                                ];
                            @endphp
                            <div class="relative pl-8 pb-8 last:pb-0">
                                <!-- Dot -->
                                <div class="absolute left-[-5px] top-1 w-3 h-3 rounded-full z-10 {{ $statusColors[$event['status']]['dot'] }}"></div>
                                <!-- Content -->
                                <div class="flex flex-col">
                                    <div class="flex items-baseline">
                                        <h4 class="text-sm font-medium {{ $statusColors[$event['status']]['text'] }}">{{ $event['title'] }}</h4>

                                        @if(isset($event['date']) && isset($event['time']))
                                            <span class="ml-2 text-xs {{ $statusColors[$event['status']]['time'] }}">{{ $event['date'] }} • {{ $event['time'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- Payment & Customer Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('messages.payment_details') }}</h2>
                </div>
                <div class="p-4 space-y-4">
                    @if($order->payment_status == 1)
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 rounded">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                <p class="text-sm text-yellow-700">{{ __('messages.payment_pending_confirmation') }}</p>
                            </div>
                        </div>
                    @elseif($order->payment_status == 2)
                        <div class="bg-green-50 border-l-4 border-green-400 p-3 rounded">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <p class="text-sm text-green-700">{{ __('messages.payment_confirmed') }}</p>
                            </div>
                        </div>
                    @else
                        <div class="bg-red-50 border-l-4 border-red-400 p-3 rounded">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-400 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                                <p class="text-sm text-red-700">{{ __('messages.payment_failed') }}</p>
                            </div>
                        </div>
                    @endif
                    <dl class="divide-y divide-gray-200">
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm text-gray-600">{{ __('messages.payment_method') }}</dt>
                            <dd class="text-sm font-medium text-gray-900">{{ $order->payment_method == 'cod' ? __('messages.cash_on_delivery') : ucfirst($order->payment_method) }}</dd>
                        </div>
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm text-gray-600">{{ __('messages.subtotal') }}</dt>
                            <dd class="text-sm font-medium text-gray-900">₹{{ number_format($order->subtotal, 2) }}</dd>
                        </div>
                        @foreach($taxDetails as $tax)
                            <div class="py-3 flex justify-between">
                                <dt class="text-sm text-gray-600">{{ $tax->tax_name }}</dt>
                                <dd class="text-sm font-medium text-gray-900">₹{{ number_format($tax->tax_amount, 2) }}</dd>
                            </div>
                        @endforeach
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm text-gray-600">{{ __('messages.shipping') }}</dt>
                            <dd class="text-sm font-medium text-gray-900">₹{{ number_format($order->shipping_charge, 2) }}</dd>
                        </div>
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm text-gray-600">{{ __('messages.total_amount') }}</dt>
                            <dd class="text-sm font-medium text-gray-900">₹{{ number_format($order->total, 2) }}</dd>
                        </div>
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm text-gray-600">{{ __('messages.coupon_discount') }}</dt>
                            <dd class="text-sm font-medium {{ $order->coupon_amt > 0 ? 'text-green-600' : 'text-gray-900' }}">-₹{{ number_format($order->coupon_amt, 2) }}</dd>
                        </div>
                        <div class="py-3 flex justify-between">
                            <dt class="text-sm font-bold text-gray-900">{{ __('messages.grand_total') }}</dt>
                            <dd class="text-sm font-bold text-gray-900">₹{{ number_format($order->final_amount, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm">
                <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-lg font-semibold text-gray-800">{{ __('messages.customer_details') }}</h2>
                </div>
                <div class="p-4 space-y-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center justify-center h-10 w-10 rounded-full bg-gray-500 text-white text-lg font-medium">
                                {{ substr($order->name, 0, 1) }}
                            </span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">{{ $order->name }}</p>
                            @if(!empty($order->user_email))
                                <p class="text-sm text-gray-500">{{ $order->user_email }}</p>
                            @else
                                <p class="text-sm text-gray-400 italic">{{ __('messages.email_not_provided') }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="pt-2">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">{{ __('messages.contact_information') }}</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                @if(!empty($order->mobile))
                                    <a href="tel:{{ $order->mobile }}" class="text-blue-600 hover:text-blue-800 transition-colors">
                                        {{ $order->mobile }}
                                    </a>
                                @else
                                    <span class="text-gray-500 italic">{{ __('messages.not_provided') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">{{ __('messages.shipping_address') }}</h3>
                        <address class="text-sm text-gray-500 not-italic">
                            @if(!empty($address->building_name))
                                <p>{{ $address->building_name }}</p>
                            @endif
                            @if(!empty($address->street_name))
                                <p>{{ $address->street_name }}</p>
                            @endif
                            @if(!empty($address->city) || !empty($address->pin_code))
                                <p>{{ $address->city }}{{ !empty($address->city) && !empty($address->pin_code) ? ',' : '' }} {{ $address->pin_code }}</p>
                            @endif
                            @if(!empty($address->country))
                                <p>{{ $address->country }}</p>
                            @endif
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    $('.changeStsBtn').on('click', function(){
        const btnId = $(this).attr('id');
        changeOrderStatus(btnId);
    });
    $('#downloadInvoice').on('click', function(){
        downloadInvoice();
    });
});

function changeOrderStatus(btnId) {
    const isSelfDelivery = {{ ($order->delivery_type === 'self_delivery' || $order->is_pincode_offer_delivery == 1) ? 'true' : 'false' }};
    if(btnId === 'markShippedBtn'){
        if(isSelfDelivery){
            // Self-delivery: Skip package details dialog
            $.confirm({
                title: '<div class="text-lg font-semibold text-gray-800">Mark as Shipped (Self-Delivery)</div>',
                content: '<div class="text-sm text-gray-600">This order will be marked as shipped for self-delivery. The company will handle delivery.</div>',
                type: 'blue',
                useBootstrap: false,
                boxWidth: '400px',
                backgroundDismiss: true,
                buttons: {
                    confirm: {
                        text: 'Yes, Mark as Shipped',
                        btnClass: 'btn-blue',
                        action: function () {
                            const order_id = $('#order_id').val();
                            submitOrderStatusChange(order_id, btnId, null);
                        }
                    },
                    cancel: {
                        text: 'Cancel',
                        btnClass: 'btn-light'
                    }
                }
            });
        }else{
            // RapidShyp delivery: Show package details dialog
            showPackageDetailsDialog();
        }
        return;
    }
    const messages = {
        confirmOrderBtn: {
            title: '{{ __('messages.confirm_order') }}',
            content: '{{ __('messages.confirm_order_confirm') }}',
            confirmText: '{{ __('messages.yes_confirm_order') }}'
        },
        markProcessingBtn: {
            title: '{{ __('messages.mark_as_processing') }}',
            content: '{{ __('messages.mark_processing_confirm') }}',
            confirmText: '{{ __('messages.yes_mark_as_processing') }}'
        },
        cancelOrderBtn: {
            title: '{{ __('messages.cancel_order') }}',
            content: '{{ __('messages.cancel_order_confirm') }}',
            confirmText: '{{ __('messages.yes_cancel_order') }}'
        }
    };

    const message = messages[btnId] || {
        title: '{{ __('messages.confirm_action') }}',
        content: '{{ __('messages.confirm_action_content') }}',
        confirmText: '{{ __('messages.yes_proceed') }}'
    };

    $.confirm({
        title: `<div class="text-lg font-semibold text-gray-800">${message.title}</div>`,
        content: `<div class="text-sm text-gray-600">${message.content}</div>`,
        type: 'blue',
        useBootstrap: false,
        boxWidth: '400px',
        backgroundDismiss: true,
        buttons: {
            confirm: {
                text: message.confirmText,
                btnClass: 'btn-blue',
                action: function () {
                    const order_id = $('#order_id').val();
                    submitOrderStatusChange(order_id, btnId, null);
                }
            },
            cancel: {
                text: '{{ __('messages.cancel') }}',
                btnClass: 'btn-light'
            }
        }
    });
}

function showPackageDetailsDialog() {
    $.confirm({
        title: '<div class="text-lg font-semibold text-gray-800">Create Shipment in RapidShyp</div>',
        content: `
            <form id="packageDetailsForm" class="space-y-4">
                <div class="text-sm text-gray-600 mb-4">
                    Please provide package dimensions and weight for shipment creation.
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <!-- Package Weight -->
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Package Weight (grams) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="packageWeight" 
                               name="packageWeight" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., 1000"
                               value="500"
                               min="100"
                               required>
                        <span class="text-xs text-gray-500">Minimum: 100g</span>
                    </div>

                    <!-- Package Length -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Length (cm) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="packageLength" 
                               name="packageLength" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="20"
                               value="20"
                               min="1"
                               step="0.1"
                               required>
                    </div>

                    <!-- Package Breadth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Breadth (cm) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="packageBreadth" 
                               name="packageBreadth" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="15"
                               value="15"
                               min="1"
                               step="0.1"
                               required>
                    </div>

                    <!-- Package Height -->
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Height (cm) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               id="packageHeight" 
                               name="packageHeight" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="10"
                               value="10"
                               min="1"
                               step="0.1"
                               required>
                    </div>
                </div>

                <div class="bg-blue-50 border-l-4 border-blue-400 p-3 rounded mt-4">
                    <div class="flex items-start">
                        <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                This will create a shipment in RapidShyp and generate shipping labels automatically.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        `,
        type: 'blue',
        useBootstrap: false,
        boxWidth: '500px',
        backgroundDismiss: false,
        buttons: {
            confirm: {
                text: 'Create Shipment',
                btnClass: 'btn-blue',
                action: function () {
                    // Validate form
                    const weight = parseFloat($('#packageWeight').val());
                    const length = parseFloat($('#packageLength').val());
                    const breadth = parseFloat($('#packageBreadth').val());
                    const height = parseFloat($('#packageHeight').val());

                    if (!weight || weight < 100) {
                        toastr.error('Package weight must be at least 100 grams');
                        return false;
                    }

                    if (!length || length < 1) {
                        toastr.error('Package length must be at least 1 cm');
                        return false;
                    }

                    if (!breadth || breadth < 1) {
                        toastr.error('Package breadth must be at least 1 cm');
                        return false;
                    }

                    if (!height || height < 1) {
                        toastr.error('Package height must be at least 1 cm');
                        return false;
                    }

                    // Collect package details
                    const packageDetails = {
                        packageWeight: weight,
                        packageLength: length,
                        packageBreadth: breadth,
                        packageHeight: height
                    };

                    const order_id = $('#order_id').val();
                    submitOrderStatusChange(order_id, 'markShippedBtn', packageDetails);
                }
            },
            cancel: {
                text: 'Cancel',
                btnClass: 'btn-light'
            }
        },
        onContentReady: function () {
            // Focus on first input
            $('#packageWeight').focus();
        }
    });
}

function submitOrderStatusChange(order_id, btnId, packageDetails) {
    const requestData = {
        _token: '{{ csrf_token() }}',
        order_id: order_id,
        btnId: btnId
    };

    // Add package details if provided
    if (packageDetails) {
        requestData.packageDetails = packageDetails;
    }

    $.ajax({
        url: "{{ route('admin.orders.changeOrderStatus') }}",
        type: 'POST',
        data: requestData,
        success: function (response) {
            if (response.success) {
                toastr.success(response.message);
                $('#' + btnId).remove();
                setTimeout(() => window.location.reload(), 1500);
            } else {
                toastr.error(response.message || '{{ __('messages.something_went_wrong') }}');
            }
        },
        error: function (xhr) {
            const errorMsg = xhr.responseJSON?.message || '{{ __('messages.error_processing_request') }}';
            toastr.error(errorMsg);
        }
    });
}

function downloadInvoice() {
    const orderId    = "{{ $order->order_number }}";
    const invoiceUrl = "{{ route('admin.orders.invoice', ['order_id' => ':order_id']) }}".replace(':order_id', orderId);
    $.ajax({
        url: invoiceUrl,
        method: 'GET',
        xhrFields: {
            responseType: 'blob'
        },
        success: function(data, status, xhr) {
            const disposition = xhr.getResponseHeader('content-disposition');
            let filename = 'invoice.pdf';
            if (disposition && disposition.indexOf('filename=') !== -1) {
                filename = disposition.split('filename=')[1].replace(/"/g, '');
            }

            const blob = new Blob([data], { type: 'application/pdf' });
            const link = document.createElement('a');
            link.href     = window.URL.createObjectURL(blob);
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            toastr.success('Invoice downloaded successfully.');
        },
        error: function(xhr, status, error) {
            toastr.error('Failed to generate the invoice.');
        }
    });
}
</script>
@endsection