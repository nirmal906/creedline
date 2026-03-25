@extends('layouts.app')
@section('content')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const please_select_address = "{{ __('messages.please_select_address') }}";
    const only_cod_available    = "{{ __('messages.only_cod_available') }}";
    const coupon_applied        = "{{ __('messages.coupon_applied') }}";
    const failed_apply_coupon   = "{{ __('messages.failed_apply_coupon') }}";
    const place_order           = "{{ __('messages.place_order') }}";
    const placing_order         = "{{ __('messages.placing_order') }}";
    const price_type            = "{{ $companyDetails->price_type }}";
    const razorpay_key          = "{{ env('RAZORPAY_KEY_ID') }}";
    const user_name             = "{{ Auth::user()->name ?? 'Customer' }}";
    const user_email            = "{{ Auth::user()->email ?? '' }}";
    const user_mobile           = "{{ Auth::user()->mobile ?? '' }}";
    let pincodeDiscount         = {{ $pincodeDiscount ?? 0 }};
    let pincodeOfferTitle       = "{{ $pincodeOffer ? ($pincodeOffer->title_en ?? '') : '' }}";
</script>
<div class="container mx-auto px-4 sm:px-6 lg:px-0 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
    
    <!-- Breadcrumbs -->
    <div class="flex items-center text-sm py-4 overflow-x-auto whitespace-nowrap {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">{{ __('messages.home') }}</a>
        <span class="mx-2 text-gray-400">/</span>
        <a href="{{ route('cart') }}" class="text-gray-500 hover:text-gray-700">{{ __('messages.my_cart') }}</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="font-medium">{{ __('messages.checkout') }}</span>
    </div>
    @include('components.coupon-banner')
    <!-- Progress Steps -->
    <div class="pb-8">
        <div class="flex justify-center">
            <div class="w-full max-w-2xl flex items-center">
                <div class="flex-1 text-center">
                    <a href="{{ route('cart') }}" class="font-medium text-gray-400">{{ __('messages.cart') }}</a>
                    <div class="mt-2 h-1 bg-gray-300"></div>
                </div>
                <div class="flex-1 text-center">
                    <span class="font-medium text-gray-600">{{ __('messages.checkout') }}</span>
                    <div class="mt-2 h-1 bg-gray-600"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Pincode Offer Banner -->
    @if($pincodeOffer)
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 flex items-start gap-3">
        <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 class="font-semibold text-green-800">{{ __('messages.pincode_offer_applied') }}</h3>
            <p class="text-sm text-green-700">
                {{ app()->getLocale() == 'ar' ? $pincodeOffer->title_ar : $pincodeOffer->title_en }}
                - {{ __('messages.you_save') }} {{ $companyDetails->price_type }}{{ $pincodeDiscount }}
            </p>
        </div>
    </div>
    @endif
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Checkout Form -->
        <div class="flex-grow">
            <h1 class="text-2xl font-bold mb-6">{{ __('messages.checkout') }}</h1>
            <!-- Display Selected Address -->
            <div id="selected-address-container" class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <div class="flex justify-between items-center mb-4 flex-wrap gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <h2 class="text-lg font-bold">{{ __('messages.delivery_address') }}</h2>
                    @if ($selectedAddress)
                        <button @click="showAddressModal = true" class="text-gray-600 hover:text-gray-800 text-sm" id="showAddressModalBtn">
                            {{ __('messages.change_address') }}
                        </button>
                    @else
                        <a href="{{ route('custProfile') }}?tab=addresses&action=add" class="text-gray-600 hover:text-gray-800 text-sm" id="addNewAddressBtn">
                            {{ __('messages.add_new_address') }}
                        </a>
                    @endif
                </div>
                <div id="address-details" class="text-gray-700">
                    @if ($selectedAddress)
                        <p class="font-medium">{{ $selectedAddress->name }}</p>
                        @if($selectedAddress->country == "Qatar")
                            <p class="address-line1">
                                @if($selectedAddress->zone_no)
                                    {{ __('messages.zone') }} {{ $selectedAddress->zone_no }},
                                @endif
                                @if($selectedAddress->street_name)
                                    {{ __('messages.street') }} {{ $selectedAddress->street_name }},
                                @endif
                                @if($selectedAddress->building_name || $selectedAddress->house_no)
                                    {{ __('messages.building') }} {{ $selectedAddress->building_name ?? $selectedAddress->house_no }},
                                @endif
                                @if($selectedAddress->floor)
                                    {{ __('messages.floor') }} {{ $selectedAddress->floor }},
                                @endif
                                @if($selectedAddress->apartment_no)
                                    {{ __('messages.unit') }} {{ $selectedAddress->apartment_no }},
                                @endif
                                @if($selectedAddress->area_locality)
                                    {{ $selectedAddress->area_locality }}
                                @endif
                            </p>
                            <p class="address-country">{{ $selectedAddress->country }}</p>
                        @else
                            <p class="address-line1">
                                @if($selectedAddress->building_name)
                                    {{ $selectedAddress->building_name }},
                                @endif
                                @if($selectedAddress->apartment_no)
                                    {{ __('messages.apt') }} {{ $selectedAddress->apartment_no }},
                                @endif
                                @if($selectedAddress->floor)
                                    {{ __('messages.floor') }} {{ $selectedAddress->floor }},
                                @endif
                                @if($selectedAddress->house_no)
                                    {{ $selectedAddress->house_no }},
                                @endif
                                {{ $selectedAddress->street_name }}
                            </p>
                            <p class="address-line2">
                                @if($selectedAddress->area_locality)
                                    {{ $selectedAddress->area_locality }},
                                @endif
                                @if($selectedAddress->city)
                                    {{ $selectedAddress->city }},
                                @endif
                                @if($selectedAddress->state)
                                    {{ $selectedAddress->state }}
                                @endif
                                @if($selectedAddress->pin_code)
                                    - {{ $selectedAddress->pin_code }}
                                @endif
                            </p>
                            <p class="address-country">{{ $selectedAddress->country }}</p>
                        @endif
                        
                        @if($selectedAddress->mobile)
                            <p class="address-contact">{{ $selectedAddress->country_code }} {{ $selectedAddress->mobile }}</p>
                        @endif
                        @if($selectedAddress->special_directives)
                            <p class="mt-2 italic text-sm address-note">{{ __('messages.note') }}: {{ $selectedAddress->special_directives }}</p>
                        @endif
                    @else
                        <p class="text-gray-500 text-sm italic">{{ __('messages.no_address_selected') }}</p>
                    @endif
                </div>
            </div>
            <!-- Payment Methods -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <h2 class="text-lg font-bold mb-4">{{ __('messages.payment_method') }}</h2>
                <!-- Credit/Debit Card Option -->
                <div class="border rounded p-4 mb-4 relative">
                    <div class="flex items-center flex-wrap gap-2">
                        <input type="radio" id="payment-razorpay" name="payment_method" value="razorpay" 
                            class="h-4 w-4 text-gray-600" checked>
                        <label for="payment-razorpay" class="text-gray-800 font-medium">
                            {{ __('messages.credit_debit_card') }} / UPI / Netbanking
                        </label>
                        <div class="ml-auto flex items-center gap-2">
                            <img src="{{ asset('images/footer/visa.png') }}" alt="Visa" class="h-6">
                            <img src="{{ asset('images/footer/master.png') }}" alt="Mastercard" class="h-6">
                            <img src="{{ asset('images/footer/upi.jpeg') }}" alt="UPI" class="h-10">
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2 ml-6">
                        Secure payment via Razorpay. Pay with cards, UPI, netbanking & more.
                    </p>
                </div>
                <!-- Cash on Delivery Option -->
                <div class="border rounded p-4 relative">
                    <div class="flex items-center justify-between flex-wrap gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <div class="flex items-center">
                            <input type="radio" id="payment-cod" name="payment_method" value="cod" class="h-4 w-4 text-gray-600">
                            <label for="payment-cod" class="ml-2 text-gray-800 font-medium {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ __('messages.cash_on_delivery') }}</label>
                        </div>
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 4h12M6 8h12M6 4a4 4 0 014 4c0 2.21-1.79 4-4 4h3l6 8H6" />
                            </svg>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500 mt-1 {{ app()->getLocale() == 'ar' ? 'mr-6 text-right' : 'ml-6' }}">{{ __('messages.extra_charge_applicable') }}</div>
                </div>
            </div>
        </div>
        <!-- Address Selection Modal -->
        <div x-show="showAddressModal" id="showAddressModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" style="display: none;">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg max-h-[80vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <h2 class="text-lg font-semibold">{{ __('messages.select_delivery_address') }}</h2>
                    <button type="button" @click="showAddressModal = false" class="text-gray-500 hover:text-gray-700 showAddressModalCloseBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div>
                    @foreach ($address as $addr)
                        <label for="addr_{{ $addr->id }}" class="block border rounded p-4 mb-3 cursor-pointer hover:border-gray-500 {{ $addr->id == $selectedAddress->id ? 'border-gray-200' : '' }} {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}" data-pincode="{{ $addr->pin_code }}">
                            <div class="flex items-start gap-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <input type="radio" name="selected_address_id" id="addr_{{ $addr->id }}" value="{{ $addr->id }}"
                                    {{ $addr->id == $selectedAddress->id ? 'checked' : '' }} class="mt-1">
                                <div class="w-full">
                                    <p class="text-gray-800 font-medium">{{ $addr->name }}</p>
                                    @if($addr->country == "Qatar")
                                        <div class="text-gray-600 text-sm address-line1">
                                            @if($addr->zone_no)
                                                <span>{{ __('messages.zone') }} {{ $addr->zone_no }}, </span>
                                            @endif
                                            @if($addr->street_name)
                                                <span>{{ __('messages.street') }} {{ $addr->street_name }}, </span>
                                            @endif
                                            @if($addr->building_name || $addr->house_no)
                                                <span>{{ __('messages.building') }} {{ $addr->building_name ?? $addr->house_no }}, </span>
                                            @endif
                                            @if($addr->floor)
                                                <span>{{ __('messages.floor') }} {{ $addr->floor }}, </span>
                                            @endif
                                            @if($addr->apartment_no)
                                                <span>{{ __('messages.unit') }} {{ $addr->apartment_no }}</span>
                                            @endif
                                            @if($addr->area_locality)
                                                <span>, {{ $addr->area_locality }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-gray-600 text-sm address-line1">
                                            @if($addr->house_no)
                                                <span>{{ $addr->house_no }}, </span>
                                            @endif
                                            @if($addr->building_name)
                                                <span>{{ $addr->building_name }}, </span>
                                            @endif
                                            <span>{{ $addr->street_name }}</span>
                                            @if($addr->area_locality)
                                                <span>, {{ $addr->area_locality }}</span>
                                            @endif
                                            @if($addr->city)
                                                <span>, {{ $addr->city }}</span>
                                            @endif
                                        </div>
                                        <div class="text-gray-600 text-sm address-line2">
                                            @if($addr->state)
                                                <span>{{ $addr->state }}</span>
                                            @endif
                                            @if($addr->pin_code)
                                                <span> - {{ $addr->pin_code }}</span>
                                            @endif
                                        </div>
                                    @endif
                                    <p class="text-gray-500 text-sm mt-1 address-country">
                                        {{ $addr->country }} | {{ $addr->country_code }} {{ $addr->mobile }}
                                    </p>
                                    @if($addr->special_directives)
                                        <p class="text-gray-500 italic text-xs mt-1 address-note">{{ __('messages.note') }}: {{ $addr->special_directives }}</p>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                <div class="flex justify-end mt-4 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <button type="button" @click="showAddressModal = false" class="mr-3 px-4 py-2 text-sm border rounded showAddressModalCloseBtn {{ app()->getLocale() == 'ar' ? 'ml-3 mr-0' : '' }}">{{ __('messages.cancel') }}</button>
                    <button type="button" onclick="selectAddress()" class="bg-gray-600 text-white px-4 py-2 rounded text-sm hover:bg-gray-700">{{ __('messages.use_this_address') }}</button>
                </div>
            </div>
        </div>
        <!-- Order Summary -->
        <div class="w-full lg:w-80 flex-shrink-0 mb-20 lg:mb-0">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-lg font-bold mb-4">{{ __('messages.order_summary') }}</h2>
                <div class="border-b pb-4 mb-4">
                    @foreach($cartItems as $item)
                        <div class="flex items-center gap-3 mb-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <div class="w-16 h-16 flex-shrink-0">
                                @if($item->item_type == 'combo' && $item->combo_image)
                                    <img src="{{ asset('images/combos/' . $item->combo_image) }}"
                                        alt="{{ $item->combo_name }}"
                                        class="w-full h-full object-cover rounded">
                                @else
                                    <img src="{{ asset('images/variants/' . ($item->product_image ?? $item->image)) }}"
                                        alt="{{ $item->products }}"
                                        class="w-full h-full object-cover rounded">
                                @endif
                            </div>
                            <div class="flex-grow {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                                <p class="text-gray-800 text-sm font-medium">
                                    @if($item->item_type == 'combo')
                                        <span class="font-bold text-gray-600">[COMBO]</span> {{ $item->combo_name }}
                                    @else
                                        {{ $item->products }}
                                    @endif
                                </p>
                                @if($item->item_type == 'normal')
                                    <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 mt-1">
                                        @if($item->color_name)
                                            <div class="flex items-center gap-1">
                                                <span class="w-3 h-3 rounded-full border border-gray-300" style="background-color: {{ $item->color_code }}"></span>
                                                <span>{{ $item->color_name }}</span>
                                            </div>
                                            <span>•</span>
                                        @endif
                                        <span>{{ __('messages.size') }}: {{ $item->cart_size }}</span>
                                        <span>•</span>
                                        <span>{{ __('messages.qty') }}: {{ $item->cart_quantity }}</span>
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500 mt-1">Qty: 1 (Combo Offer)</div>
                                @endif
                            </div>
                            <div class="{{ app()->getLocale() == 'ar' ? 'text-left' : 'text-right' }}">
                                <span class="font-medium text-base">
                                    {{ $companyDetails->price_type }}
                                    @if($item->item_type == 'normal')
                                        {{ number_format($item->price * $item->cart_quantity, 2) }}
                                    @else
                                        {{ number_format($item->price, 2) }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Voucher Input -->
                <div class="mb-3">
                    <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <input type="text" placeholder="{{ __('messages.enter_voucher') }}"
                            class="flex-grow border px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-gray-500 {{ app()->getLocale() == 'ar' ? 'rounded-r rounded-l-none text-right' : 'rounded-l' }}" id="couponCode">
                        <button type="button" onclick="applyCoupon()"
                            class="bg-black text-white px-4 py-2 {{ app()->getLocale() == 'ar' ? 'rounded-l rounded-r-none' : 'rounded-r' }} hover:bg-gray-700 transition whitespace-nowrap">
                            {{ __('messages.apply') }}
                        </button>
                    </div>
                </div>

                <!-- Applied Coupons List -->
                <div id="appliedCouponsList" class="mb-4 space-y-2"></div>

                <!-- Hidden fields for coupon data -->
                <input type="hidden" id="coupon_amt" value="0">
                <input type="hidden" id="coupon_codes" value="">

                <!-- Price Breakdown -->
                <div class="space-y-3 border-b pb-4 mb-4">
                    <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span class="text-gray-600 text-sm">{{ __('messages.subtotal') }} ({{ count($cartItems) }} {{ count($cartItems) == 1 ? __('messages.item') : __('messages.items') }})</span>
                        <span class="text-sm">{{ $companyDetails->price_type }}{{ $subtotal }}</span>
                    </div>
                    <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span class="text-gray-600 text-sm">{{ __('messages.discount') }}</span>
                        <span class="text-green-500 text-sm">-{{ $companyDetails->price_type }}{{ $discount }}</span>
                    </div>
                    <!-- Pincode Discount -->
                    <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}" id="pincodeDiscountRow" style="{{ $pincodeDiscount > 0 ? '' : 'display:none' }}">
                        <span class="text-gray-600 text-sm">{{ __('messages.pincode_offer') }}</span>
                        <span class="text-green-500 text-sm" id="pincodeDiscountAmt">-{{ $companyDetails->price_type }}{{ $pincodeDiscount }}</span>
                        <input type="hidden" name="pincode_discount" id="pincode_discount" value="{{ $pincodeDiscount }}">
                    </div>
                    <!-- Coupon Discounts Row (shown when at least 1 coupon applied) -->
                    <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}" id="couponDiscountRow" style="display:none">
                        <span class="text-gray-600 text-sm">{{ __('messages.coupon_discount') }}</span>
                        <span class="text-green-500 text-sm" id="couponAmt"></span>
                    </div>
                    <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span class="text-gray-600 text-sm">{{ __('messages.shipping_charge') }}</span>
                        <span class="text-sm">{{ $companyDetails->price_type }}{{ $shippingCharge }}</span>
                    </div>
                    @foreach($selectTax as $tax)
                        <div class="flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <span class="text-gray-600 text-sm">{{ $tax->tax_name }} ({{ ucfirst($tax->tax_type) }})</span>
                            <span class="text-sm">
                                @if($tax->tax_type == 'price')
                                    {{ $companyDetails->price_type }}{{ number_format($tax->price, 2) }}
                                @else
                                    {{ $tax->percentage }}% ({{ $companyDetails->price_type }}{{ number_format(($subtotal * $tax->percentage) / 100, 2) }})
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
                <!-- Total -->
                <div class="flex justify-between font-bold text-lg mb-6 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <span>{{ __('messages.total') }}</span>
                    <span id="finalAmount">{{ $companyDetails->price_type }}{{ number_format($total - $pincodeDiscount, 2) }}</span>
                </div>
                <!-- Checkout Button -->
                <button type="button" id="placeOrderBtn" onclick="completeOrder()"
                    class="w-full bg-black text-white py-3 rounded font-medium hover:bg-gray-700 transition">
                    {{ __('messages.place_order') }}
                </button>
            </div>
        </div>
    </div>
    <!-- Order Processing Overlay -->
    <div id="order-processing-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4 text-center">
            <img src="{{ asset('images/common/cartImg.png') }}" alt="{{ __('messages.processing') }}" class="w-32 mx-auto mb-6">
            <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_order_being_placed') }}</h2>
            <p class="text-gray-500">{{ __('messages.please_wait_processing') }}</p>
            <div class="mt-6 flex justify-center">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-gray-600"></div>
            </div>
        </div>
    </div>
    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40 hidden" style="padding-top:90px">
        <div class="bg-white rounded-lg shadow-xl p-6 text-center w-[90%] max-w-sm mx-auto transform transition-all duration-300">
            <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-green-100 rounded-full">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-900">{{ __('messages.purchase_successful') }}</h2>
            <p class="text-gray-600 mt-2">{{ __('messages.payment_processed') }}</p>
            <a href="{{ route('custProfile') }}#orders" class="mt-4 inline-block bg-black text-white px-4 py-2 rounded hover:bg-gray-800">{{ __('messages.view_my_order') }}</a>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
    $(document).ready(function(){
        $('#showAddressModalBtn').on('click', function(){
            $('#showAddressModal').show();
        });
        $('.showAddressModalCloseBtn').on('click', function(){
            $('#showAddressModal').hide();
        });
    });

    let selectedAddressId = {{ $selectedAddress ? $selectedAddress->id : 'null' }};

    function selectAddress(){
        selectedAddressId = $('input[name="selected_address_id"]:checked').val();
        if(!selectedAddressId){
            toastr.error(please_select_address);
            return;
        }
        const $selectedLabel = $(`#addr_${selectedAddressId}`).closest('label');
        const sanitize = (str) => $('<div>').text(str || '').html();
        const name     = sanitize($selectedLabel.find('.text-gray-800.font-medium').text());
        const line1    = $selectedLabel.find('.address-line1').html() || '';
        const line2    = $selectedLabel.find('.address-line2').html() || '';
        const country  = sanitize($selectedLabel.find('.address-country').text().split('|')[0].trim());
        const contact  = $selectedLabel.find('.address-country').text().includes('|') 
            ? sanitize($selectedLabel.find('.address-country').text().split('|')[1].trim()) 
            : '';
        const note               = $selectedLabel.find('.address-note').html() || '';
        let addressHtml          = `<p class="font-medium">${name}</p>`;
        if(line1) addressHtml   += `<p class="address-line1">${line1}</p>`;
        if(line2) addressHtml   += `<p class="address-line2">${line2}</p>`;
        addressHtml             += `<p class="address-country">${country}</p>`;
        if(contact) addressHtml += `<p class="address-contact">${contact}</p>`;
        if(note) addressHtml    += `<p class="mt-2 italic text-sm address-note">${note}</p>`;
        $('#address-details').html(addressHtml);
        $('#selected-address-container').find('a#addNewAddressBtn').replaceWith(
            `<button onclick="$('#showAddressModal').show()" class="text-gray-600 hover:text-gray-800 text-sm" id="showAddressModalBtn">
                {{ __('messages.change_address') }}
            </button>`
        );
        checkPincodeOfferForAddress(selectedAddressId);
        $('#showAddressModal').hide();
    }

    function checkPincodeOfferForAddress(addressId){
        let subtotal = {{ $subtotal }};
        $.ajax({
            url: "{{ route('check.pincode.offer') }}",
            method: 'POST',
            data: {
                address_id: addressId,
                subtotal: subtotal,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                if(response.success && response.discount > 0){
                    pincodeDiscount = response.discount;
                    $('#pincode_discount').val(pincodeDiscount);
                    $('#pincodeDiscountAmt').html(`-${price_type}${pincodeDiscount}`);
                    $('#pincodeDiscountRow').show();
                    recalculateTotal();
                }else{
                    pincodeDiscount = 0;
                    $('#pincode_discount').val(0);
                    $('#pincodeDiscountRow').hide();
                    recalculateTotal();
                }
            },
            error: function(){
                pincodeDiscount = 0;
                $('#pincode_discount').val(0);
                $('#pincodeDiscountRow').hide();
                recalculateTotal();
            }
        });
    }

    // =============================================
    // MULTIPLE COUPON SUPPORT
    // =============================================
    let appliedCoupons = []; // [{code, discountAmt, name}]

    function applyCoupon(){
        let couponCode = $("#couponCode").val().trim();
        if(!couponCode){
            toastr.error('Please enter a coupon code');
            return;
        }

        // Check if already applied
        if(appliedCoupons.find(c => c.code.toUpperCase() === couponCode.toUpperCase())){
            toastr.warning('This coupon is already applied');
            return;
        }

        let total             = {{ $total }};
        let pincodeAmt        = parseFloat($('#pincode_discount').val()) || 0;
        let existingCouponAmt = appliedCoupons.reduce((sum, c) => sum + parseFloat(c.discountAmt), 0);
        let adjustedTotal     = total - pincodeAmt - existingCouponAmt;

        $.ajax({
            url: "{{ route('apply.coupon') }}",
            type: 'POST',
            data: {
                coupon_code:  couponCode,
                total_amount: adjustedTotal,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    appliedCoupons.push({
                        code:        res.coupon.code,
                        discountAmt: parseFloat(res.coupon.discountAmt),
                        name:        res.coupon.name
                    });
                    let message = coupon_applied.replace(':amount', price_type + res.coupon.discountAmt);
                    toastr.success(message);
                    $("#couponCode").val('');
                    renderAppliedCoupons();
                    recalculateTotal();
                }else{
                    toastr.error(res.message || 'Failed to apply coupon');
                }
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || failed_apply_coupon);
            }
        });
    }

    function removeCoupon(code){
        appliedCoupons = appliedCoupons.filter(c => c.code !== code);
        renderAppliedCoupons();
        recalculateTotal();
        toastr.info('Coupon removed');
    }

    function renderAppliedCoupons(){
        let container = $('#appliedCouponsList');
        container.empty();

        if(appliedCoupons.length === 0){
            $('#couponDiscountRow').hide();
            $('#couponAmt').text('');
            return;
        }

        appliedCoupons.forEach(function(c){
            container.append(`
                <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded px-3 py-2 text-sm">
                    <div>
                        <span class="font-semibold text-green-800">${c.code}</span>
                        <span class="text-green-600 ml-2">-${price_type}${parseFloat(c.discountAmt).toFixed(2)}</span>
                    </div>
                    <button onclick="removeCoupon('${c.code}')" class="text-red-500 hover:text-red-700 ml-3 text-xs font-medium">
                        ✕ Remove
                    </button>
                </div>
            `);
        });

        let totalCouponDisc = appliedCoupons.reduce((sum, c) => sum + parseFloat(c.discountAmt), 0);
        $('#couponDiscountRow').show();
        $('#couponAmt').text(`-${price_type}${totalCouponDisc.toFixed(2)}`);
    }

    function recalculateTotal(){
        let subtotal       = {{ $subtotal }};
        let shippingCharge = {{ $shippingCharge }};
        let totalTax       = {{ $total_tax ?? 0 }};
        let pincodeAmt     = parseFloat($('#pincode_discount').val()) || 0;
        let couponAmt      = appliedCoupons.reduce((sum, c) => sum + parseFloat(c.discountAmt), 0);

        // Update hidden fields
        $('#coupon_amt').val(couponAmt.toFixed(2));
        $('#coupon_codes').val(appliedCoupons.map(c => c.code).join(','));

        let total = subtotal + shippingCharge + totalTax - pincodeAmt - couponAmt;
        $('#finalAmount').text(`${price_type}${total.toFixed(2)}`);
    }

    // =============================================
    // ORDER PLACEMENT
    // =============================================
    function completeOrder(){
        if(!selectedAddressId){
            toastr.error(please_select_address);
            return false;
        }
        let payment_method   = $('input[name="payment_method"]:checked').val();
        let subtotal         = {{ $subtotal }};
        let discount         = {{ $discount }};
        let shippingCharge   = {{ $shippingCharge }};
        let total            = {{ $total }};
        let coupon_codes     = $('#coupon_codes').val() || '';       // comma-separated e.g. "SAVE150,FIRST100"
        let coupon_amt       = parseFloat($('#coupon_amt').val()) || 0;
        let pincode_discount = $('#pincode_discount').val() || 0;
        let total_items      = {{ count($cartItems) }};

        if(payment_method == 'razorpay'){
            processRazorpayPayment(subtotal, discount, shippingCharge, total, coupon_codes, coupon_amt, pincode_discount, total_items);
        }else if(payment_method == 'cod'){
            processCODOrder(subtotal, discount, shippingCharge, total, coupon_codes, coupon_amt, pincode_discount, total_items);
        }
    }

    function processRazorpayPayment(subtotal, discount, shippingCharge, total, coupon_codes, coupon_amt, pincode_discount, total_items) {
        let $placeOrderBtn = $('#placeOrderBtn');
        let finalAmount    = total - parseFloat(pincode_discount) - parseFloat(coupon_amt);
        $.ajax({
            url: "{{ route('payment.initiate') }}",
            method: 'POST',
            data: {
                amount:   finalAmount,
                currency: 'INR',
                order_metadata: {
                    selected_address_id: selectedAddressId,
                    subtotal:            subtotal,
                    discount:            discount,
                    shipping_charge:     shippingCharge,
                    total:               total,
                    payment_method:      'razorpay',
                    coupon_code:         coupon_codes || null,   // comma-separated, null if empty
                    coupon_amt:          parseFloat(coupon_amt) || 0,
                    pincode_discount:    pincode_discount,
                    total_items:         total_items
                },
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function(){
                $placeOrderBtn.prop('disabled', true).text(placing_order);
            },
            success: function(response){
                if(response.success){
                    openRazorpayCheckout(response.data, finalAmount);
                }else{
                    toastr.error('Failed to initiate payment');
                    $placeOrderBtn.prop('disabled', false).text(place_order);
                }
            },
            error: function(xhr){
                toastr.error(xhr.responseJSON?.message || 'Payment initiation failed');
                $placeOrderBtn.prop('disabled', false).text(place_order);
            }
        });
    }

    function openRazorpayCheckout(paymentData, finalAmount){
        if(typeof Razorpay === 'undefined'){
            toastr.error('Payment gateway failed to load. Please refresh the page.');
            $('#placeOrderBtn').prop('disabled', false).text(place_order);
            return;
        }
        let options = {
            key:         razorpay_key,
            amount:      paymentData.amount,
            currency:    paymentData.currency,
            name:        "{{ $companyDetails->company_name ?? 'Our Store' }}",
            description: 'Order Payment',
            order_id:    paymentData.order_id,
            handler: function(response) {
                verifyRazorpayPayment(response, paymentData.payment_id);
            },
            prefill: {
                name:    user_name,
                email:   user_email,
                contact: user_mobile
            },
            theme: {
                color: '#374151'
            },
            modal: {
                ondismiss: function(){ 
                    $('#placeOrderBtn').prop('disabled', false).text(place_order);
                    toastr.warning('Payment cancelled');
                }
            }
        };
        let rzp = new Razorpay(options);
        rzp.open();
    }

    function verifyRazorpayPayment(razorpayResponse, paymentId){
        $('#order-processing-overlay').removeClass('hidden');
        $.ajax({
            url: "{{ route('payment.verify') }}",
            method: 'POST',
            data: {
                razorpay_order_id:   razorpayResponse.razorpay_order_id,
                razorpay_payment_id: razorpayResponse.razorpay_payment_id,
                razorpay_signature:  razorpayResponse.razorpay_signature,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                if(response.success){
                    completeRazorpayOrder(paymentId, response.data.payment_id);
                }else{
                    $('#order-processing-overlay').addClass('hidden');
                    toastr.error('Payment verification failed');
                    $('#placeOrderBtn').prop('disabled', false).text(place_order);
                }
            },
            error: function(){
                $('#order-processing-overlay').addClass('hidden');
                toastr.error('Payment verification failed');
                $('#placeOrderBtn').prop('disabled', false).text(place_order);
            }
        });
    }

    function completeRazorpayOrder(orderId, paymentId){
        $.ajax({
            url: "{{ route('order.complete.razorpay') }}",
            method: 'POST',
            data: {
                order_id:   orderId,
                payment_id: paymentId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response){
                $('#order-processing-overlay').addClass('hidden');
                if(response.success){
                    $('#successModal').removeClass('hidden');
                    setTimeout(function(){
                        window.location.href = "{{ route('custProfile') }}#orders";
                    }, 3000);
                }else{
                    toastr.error(response.message || 'Order completion failed');
                    $('#placeOrderBtn').prop('disabled', false).text(place_order);
                }
            },
            error: function(){
                $('#order-processing-overlay').addClass('hidden');
                toastr.error('Order completion failed');
                $('#placeOrderBtn').prop('disabled', false).text(place_order);
            }
        });
    }

    function processCODOrder(subtotal, discount, shippingCharge, total, coupon_codes, coupon_amt, pincode_discount, total_items) {
        let $placeOrderBtn = $('#placeOrderBtn');
        $.ajax({
            url: "{{ route('order.place') }}",
            method: 'POST',
            data: {
                selected_address_id: selectedAddressId,
                subtotal:            subtotal,
                discount:            discount,
                shipping_charge:     shippingCharge,
                total:               total,
                payment_method:      'cod',
                coupon_code:         coupon_codes || null,   // comma-separated, null if empty
                coupon_amt:          parseFloat(coupon_amt) || 0,
                pincode_discount:    pincode_discount,
                total_items:         total_items,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function(){
                $placeOrderBtn.prop('disabled', true).text(placing_order);
                $('#order-processing-overlay').removeClass('hidden');
            },
            success: function(response){
                $('#order-processing-overlay').addClass('hidden');
                if(response.error){
                    toastr.error(response.message || 'An error occurred');
                    $placeOrderBtn.prop('disabled', false).text(place_order);
                    return false;
                }
                $('#successModal').removeClass('hidden');
                setTimeout(function() {
                    window.location.href = "{{ route('custProfile') }}#orders";
                }, 3000);
            },
            error: function(xhr){
                $('#order-processing-overlay').addClass('hidden');
                toastr.error(xhr.responseJSON?.message || 'Order placement failed');
                $placeOrderBtn.prop('disabled', false).text(place_order);
            }
        });
    }
</script>
@endsection