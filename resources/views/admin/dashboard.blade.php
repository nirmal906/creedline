@extends('admin.layouts.app')
@section('content')
<div class="container-fluid px-4">
    <!-- Header with Quick Actions -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center my-4 md:my-6">
        <div class="mb-4 md:mb-0">
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ __('messages.welcome_back_admin') }}</h1>
            <p class="text-sm md:text-base text-gray-500">{{ __('messages.store_status') }}</p>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6 mb-6">
        <!-- Total Orders -->
        <div class="bg-white rounded-xl shadow hover:shadow-md p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('messages.total_orders') }}</p>
                    <h2 class="text-xl font-semibold text-green-600 mt-2">{{ $totalOrders }}</h2>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M3 8h18M3 13h18M3 18h18" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-xl shadow hover:shadow-md p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('messages.total_products') }}</p>
                    <h2 class="text-xl font-semibold text-blue-600 mt-2">{{ $totalProducts }}</h2>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2h-6m8 8h-8m-4 0H4v-6a2 2 0 012-2h4m0 0V3m0 2h6" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow hover:shadow-md p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('messages.total_users') }}</p>
                    <h2 class="text-xl font-semibold text-purple-600 mt-2">{{ $totalUsers }}</h2>
                </div>
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H7v-2a4 4 0 014-4h2m0 0a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Sales -->
        <div class="bg-white rounded-xl shadow hover:shadow-md p-5">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm">{{ __('messages.total_sales') }}</p>
                    <h2 class="text-xl font-semibold text-red-600 mt-2">{{ $companyDetails->price_type }}{{ number_format($totalSales, 2) }}</h2>
                </div>
                <div class="p-3 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Top Products -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow p-4 md:p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-base md:text-lg">{{ __('messages.recent_orders') }}</h3>
                <a href="{{ route('admin.orders') }}" class="text-blue-600 text-xs md:text-sm">{{ __('messages.view_all') }}</a>
            </div>

            <!-- For Mobile: Card-based layout -->
            <div class="lg:hidden space-y-3">
                @foreach($orders as $order)
                    @php
                        $statusLabels = [
                            0 => __('messages.order_status_not_confirmed'),
                            1 => __('messages.order_status_confirmed'),
                            2 => __('messages.order_status_processing'),
                            3 => __('messages.order_status_shipped'),
                            4 => __('messages.order_status_delivered'),
                            5 => __('messages.order_status_return'),
                            6 => __('messages.order_status_refund'),
                            7 => __('messages.order_status_cancelled'),
                        ];

                        $statusClasses = [
                            'NotConfirmed' => 'bg-gray-200 text-gray-800',
                            'Confirmed'    => 'bg-indigo-100 text-indigo-800',
                            'Processing'   => 'bg-yellow-100 text-yellow-800',
                            'Shipped'      => 'bg-blue-100 text-blue-800',
                            'Delivered'    => 'bg-green-100 text-green-800',
                            'Return'       => 'bg-orange-100 text-orange-800',
                            'Refund'       => 'bg-purple-100 text-purple-800',
                            'Cancelled'    => 'bg-red-100 text-red-800',
                        ];

                        $statusKeys = array_keys($statusLabels); // Original keys for mapping to classes
                        $statusCode = $order->admin_order_sts;
                        $statusText = $statusLabels[$statusCode] ?? __('messages.order_status_unknown');
                        $statusKey = $statusKeys[$statusCode] ?? 'Unknown';
                    @endphp
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold text-gray-900">#{{ $order->order_number }}</span>
                            <span class="font-medium text-gray-800">{{ $companyDetails->price_type }}{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 text-sm">{{ $order->customer_name }}</span>
                            <div class="inline-block px-2 py-1 text-xs font-medium rounded-full {{ $statusClasses[$statusKey] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $statusText }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- For Desktop: Table layout -->
            <div class="hidden lg:block overflow-x-auto">
                <div class="min-w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg overflow-hidden shadow-sm">
                    <!-- Header -->
                    <div class="bg-gray-50 text-xs font-semibold text-gray-600 uppercase tracking-wider flex">
                        <div class="px-4 py-3 flex-1">{{ __('messages.order_id') }}</div>
                        <div class="px-4 py-3 flex-1">{{ __('messages.customer') }}</div>
                        <div class="px-4 py-3 flex-1">{{ __('messages.status') }}</div>
                        <div class="px-4 py-3 flex-1">{{ __('messages.amount') }}</div>
                    </div>

                    <!-- Table Body -->
                    <div class="divide-y divide-gray-200 bg-white">
                        @foreach($orders as $order)
                            @php
                                $statusLabels = [
                                    0 => __('messages.order_status_not_confirmed'),
                                    1 => __('messages.order_status_confirmed'),
                                    2 => __('messages.order_status_processing'),
                                    3 => __('messages.order_status_shipped'),
                                    4 => __('messages.order_status_delivered'),
                                    5 => __('messages.order_status_return'),
                                    6 => __('messages.order_status_refund'),
                                    7 => __('messages.order_status_cancelled'),
                                ];

                                $statusClasses = [
                                    'NotConfirmed' => 'bg-gray-200 text-gray-800',
                                    'Confirmed'    => 'bg-indigo-100 text-indigo-800',
                                    'Processing'   => 'bg-yellow-100 text-yellow-800',
                                    'Shipped'      => 'bg-blue-100 text-blue-800',
                                    'Delivered'    => 'bg-green-100 text-green-800',
                                    'Return'       => 'bg-orange-100 text-orange-800',
                                    'Refund'       => 'bg-purple-100 text-purple-800',
                                    'Cancelled'    => 'bg-red-100 text-red-800',
                                ];

                                $statusKeys = array_keys($statusLabels); // Original keys for mapping to classes
                                $statusCode = $order->admin_order_sts;
                                $statusText = $statusLabels[$statusCode] ?? __('messages.order_status_unknown');
                                $statusKey = $statusKeys[$statusCode] ?? 'Unknown';
                            @endphp

                            <div class="hover:bg-gray-50 transition duration-150 ease-in-out flex">
                                <div class="px-4 py-3 font-semibold text-gray-900 whitespace-nowrap flex-1">#{{ $order->order_number }}</div>
                                <div class="px-4 py-3 flex-1">{{ $order->customer_name }}</div>
                                <div class="px-4 py-3 flex-1">
                                    <div class="inline-block px-2 py-1 text-xs font-medium rounded-full {{ $statusClasses[$statusKey] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusText }}
                                    </div>
                                </div>
                                <div class="px-4 py-3 font-medium text-gray-800 flex-1">{{ $companyDetails->price_type }}{{ number_format($order->total_amount, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="bg-white rounded-xl shadow p-4 md:p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-base md:text-lg">{{ __('messages.latest_products') }}</h3>
                <a href="{{ route('admin.products') }}" class="text-blue-600 text-xs md:text-sm">{{ __('messages.view_all') }}</a>
            </div>
            <div class="space-y-3 md:space-y-4">
                @forelse($products as $product)
                    <div class="flex items-center p-2 md:p-3 hover:bg-gray-50 rounded-lg">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-gray-200 rounded-lg mr-3 md:mr-4 flex-shrink-0">
                            @if($product->image)
                                <img src="{{ asset('images/products/'.$product->image) }}"
                                     alt="{{ app()->getLocale() == 'ar' ? ($product->product_name_ar ?? $product->product_name) : ($product->product_name ?? $product->product_name_ar) }}"
                                     class="w-full h-full object-cover rounded-lg">
                            @endif
                        </div>
                        <div class="flex-grow min-w-0">
                            <h4 class="text-gray-800 font-medium text-sm md:text-base truncate">
                                {{ app()->getLocale() == 'ar' ? ($product->product_name_ar ?? $product->product_name) : ($product->product_name ?? $product->product_name_ar) }}
                            </h4>
                            <p class="text-gray-500 text-xs md:text-sm">
                                {{ app()->getLocale() == 'ar' ? ($product->category_name_ar ?? $product->category_name) : ($product->category_name ?? $product->category_name_ar) }}
                            </p>
                        </div>
                        <div class="text-right ml-2">
                            <p class="text-gray-800 font-medium text-sm md:text-base">{{ $companyDetails->price_type }}{{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-gray-500">
                        {{ __('messages.no_products_available') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection