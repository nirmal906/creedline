@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-0 text-left rtl:text-right ">
    <!-- Breadcrumbs -->
    <div class="flex items-center text-sm py-4 flex-row rtl:flex-row-reverse">
        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">{{ __('messages.home') }}</a>
        <span class="mx-2 text-gray-400">/</span>
        <span class="font-medium">{{ __('messages.my_cart') }}</span>
    </div>

    <!-- Progress Steps -->
    <div class="py-6">
        <div class="flex justify-center">
            <div class="w-full max-w-2xl flex items-center">
                <div class="flex-1 text-center">
                    <span class="font-medium text-gray-600">{{ __('messages.cart') }}</span>
                    <div class="mt-2 h-1 bg-gray-600"></div>
                </div>
                <div class="flex-1 text-center">
                    <span class="font-medium text-gray-400">{{ __('messages.checkout') }}</span>
                    <div class="mt-2 h-1 bg-gray-300"></div>
                </div>
            </div>
        </div>
    </div>

    @if(count($cartItems) > 0)
        <!-- Cart with items -->
        <div class="flex flex-col lg:flex-row gap-6 pb-6" id="cartSection">
            <!-- Cart Items -->
            <div class="flex-grow">
                <h1 class="text-2xl font-bold mb-6" id="cartPageCount">
                    {{ __('messages.your_cart') }} (
                    <span id="cartCountNumber">{{ count($cartItems) }}</span>
                    {{ count($cartItems) == 1 ? __('messages.item') : __('messages.items') }})
                </h1>

                <div class="bg-white rounded-lg shadow-sm">
                    @foreach($cartItems as $item)
                        <div id="{{ $item->item_type == 'combo' ? 'combo_' . $item->combo_id : 'product_' . $item->cart_id }}"
                            class="border-b last:border-b-0 flex flex-col sm:flex-row gap-4 relative py-4">
                            
                            <!-- Remove Button -->
                            <button type="button"
                                    class="absolute top-4 ltr:right-4 rtl:left-4 text-gray-400 hover:text-gray-600 z-10"
                                    data-cart-id="{{ $item->cart_id }}"
                                    data-product-id="{{ $item->id }}"
                                    data-variant-id="{{ $item->variant_id }}"
                                    data-size="{{ $item->cart_size }}"
                                    onclick="{{ $item->item_type == 'combo' ? "removeComboFromCart({$item->combo_id})" : "removeCartItem(this)" }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <!-- Image -->
                            <div class="w-24 h-24 sm:h-32 flex-shrink-0">
                                @if($item->item_type == 'combo')
                                    @php
                                        $firstComboProduct = DB::table('combo_products')
                                            ->join('products', 'combo_products.product_id', '=', 'products.id')
                                            ->join('category', 'products.category', '=', 'category.id')
                                            ->join('subCategory', 'products.subCategory', '=', 'subCategory.id')
                                            ->where('combo_products.combo_id', $item->combo_id)
                                            ->select('products.slug as product_slug', 'category.slug as category_slug', 'subCategory.slug as subcategory_slug')
                                            ->first();
                                    @endphp
                                    @if($firstComboProduct)
                                        <a href="{{ route('category.productDetails', [$firstComboProduct->category_slug, $firstComboProduct->subcategory_slug, $firstComboProduct->product_slug]) }}">
                                            <img src="{{ asset('images/combos/' . $item->combo_image) }}"
                                                alt="{{ $item->combo_name }}"
                                                class="w-full h-full object-cover rounded hover:opacity-90 transition">
                                        </a>
                                    @else
                                        <img src="{{ asset('images/combos/' . $item->combo_image) }}"
                                            alt="{{ $item->combo_name }}"
                                            class="w-full h-full object-cover rounded">
                                    @endif
                                @else
                                    <a href="{{ route('category.productDetails', [$item->category_slug, $item->subcategory_slug, $item->product_slug]) }}">
                                        <img src="{{ asset('images/variants/' . $item->variant_image) }}"
                                            alt="{{ $item->products }}"
                                            class="w-full h-full object-cover rounded hover:opacity-90 transition">
                                    </a>
                                @endif
                            </div>

                            <!-- Details -->
                            <div class="flex-grow ltr:pr-8 rtl:pl-8">
                                <h3 class="font-medium text-gray-800 mb-2">
                                    @if($item->item_type == 'combo')
                                        <span class="text-xs sm:text-sm text-gray-600 font-bold block mb-1">[Combo Offer Products]</span>
                                        @if($firstComboProduct ?? false)
                                            <a href="{{ route('category.productDetails', [$firstComboProduct->category_slug, $firstComboProduct->subcategory_slug, $firstComboProduct->product_slug]) }}"
                                            class="hover:text-gray-600 underline">
                                                {{ $item->combo_name }}
                                            </a>
                                        @else
                                            {{ $item->combo_name }}
                                        @endif
                                    @else
                                        <a href="{{ route('category.productDetails', [$item->category_slug, $item->subcategory_slug, $item->product_slug]) }}"
                                        class="hover:text-gray-600 underline">
                                            {{ $item->products }}
                                        </a>
                                    @endif
                                </h3>

                                <!-- Size Selector - Only for normal products -->
                                @if($item->item_type == 'normal' && $item->sizes)
                                    @php $sizes = explode(',', $item->sizes); @endphp
                                    <div class="flex items-center gap-2 mb-3 flex-wrap">
                                        <label class="text-sm font-medium text-gray-600 whitespace-nowrap">{{ __('messages.size') }}:</label>
                                        <div class="relative cart-item">
                                            <select id="size_{{ $item->cart_id }}" 
                                                    name="size"
                                                    data-product-id="{{ $item->id }}"
                                                    data-variant-id="{{ $item->variant_id }}"
                                                    class="size-select appearance-none border border-gray-300 rounded-md px-3 py-1.5 ltr:pr-8 rtl:pl-8 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 bg-white min-w-[120px]">
                                                <option disabled {{ !$item->cart_size ? 'selected' : '' }} value="0">{{ __('messages.select_size') }}</option>
                                                @foreach($sizes as $size)
                                                    @php $trimmedSize = trim($size); @endphp
                                                    <option value="{{ $trimmedSize }}" {{ $item->cart_size == $trimmedSize ? 'selected' : '' }}>
                                                        {{ $trimmedSize }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="pointer-events-none absolute inset-y-0 ltr:right-0 rtl:left-0 flex items-center ltr:pr-2 rtl:pl-2">
                                                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Quantity & Price -->
                                <div class="flex items-center justify-between gap-4 flex-wrap">
                                    <!-- Quantity - Only for normal items -->
                                    @if($item->item_type == 'normal')
                                        <div class="flex items-center border rounded">
                                            <button type="button" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition"
                                                    onclick="updateQuantity('{{ $item->cart_id }}', 'decrease')">−</button>
                                            <input type="text" id="quantity-{{ $item->cart_id }}" value="{{ $item->cart_quantity }}"
                                                class="w-12 text-center border-x py-1 focus:outline-none" readonly>
                                            <button type="button" class="px-3 py-1 text-gray-600 hover:bg-gray-100 transition"
                                                    onclick="updateQuantity('{{ $item->cart_id }}', 'increase')">+</button>
                                        </div>
                                    @else
                                        <div class="text-sm text-gray-500">Qty: 1 (Combo)</div>
                                    @endif

                                    <!-- Price -->
                                    <div class="ltr:text-right rtl:text-left">
                                        <div class="flex items-center gap-2 flex-wrap justify-end">
                                            <span class="font-bold text-lg">{{ $companyDetails->price_type ?? 'USD' }} {{ $item->price }}</span>
                                            @if($item->actualPrice && $item->actualPrice > $item->price)
                                                <span class="text-gray-400 line-through text-sm">
                                                    {{ $companyDetails->price_type ?? 'USD' }} {{ $item->actualPrice }}
                                                </span>
                                            @endif
                                        </div>
                                        @if($item->item_type == 'normal')
                                            <small class="text-xs text-gray-500 block mt-1">× {{ $item->cart_quantity }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-full lg:w-80 flex-shrink-0 mb-20 lg:mb-0">
                <div class="lg:sticky lg:top-20">
                    <div class="bg-white rounded-lg shadow-sm lg:p-4">
                        <h2 class="text-base sm:text-lg font-bold mb-3 sm:mb-4">{{ __('messages.order_summary') }}</h2>
                        <div class="space-y-2 sm:space-y-3 border-b pb-3 sm:pb-4 mb-3 sm:mb-4">
                            <div class="flex justify-between items-center text-sm sm:text-base">
                                <span class="text-gray-600">{{ __('messages.subtotal') }}</span>
                                <span id="subTotalSpan" class="font-medium">{{ $companyDetails->price_type ?? 'USD' }} {{ $subtotal }}</span>
                            </div>
                            <div class="flex justify-between items-center text-sm sm:text-base">
                                <span class="text-gray-600">{{ __('messages.discount') }}</span>
                                <span class="text-green-500 font-medium" id="discountSpan">-{{ $companyDetails->price_type ?? 'USD' }} {{ $discount }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center font-bold text-base sm:text-lg mb-4 sm:mb-6">
                            <span>{{ __('messages.total') }}</span>
                            <span id="totalSpan">{{ $companyDetails->price_type ?? 'USD' }} {{ $total }}</span>
                        </div>
                        <button type="button" id="checkoutButton"
                            class="w-full bg-black text-white py-2.5 sm:py-3 rounded font-medium hover:bg-gray-700 transition text-sm sm:text-base">
                            {{ __('messages.proceed_to_checkout') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="min-h-[40vh] flex flex-col justify-center items-center text-center px-4 mb-8">
            <img src="{{ asset('images/common/cartImg.png') }}" alt="{{ __('messages.your_cart_is_empty') }}" class="w-52 mb-6">
            <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_cart_is_empty') }}</h2>
            <p class="text-gray-500">{{ __('messages.add_to_cart_instruction') }}</p>
            <a href="{{ route('home') }}" class="mt-6 bg-gray-600 text-white px-6 py-2 rounded font-medium hover:bg-gray-700 transition">
                {{ __('messages.continue_shopping') }}
            </a>
        </div>
    @endif

    <!-- Empty Cart Message (hidden by default) -->
    <div class="min-h-[40vh] flex flex-col justify-center items-center text-center px-4 mb-8" id="emptyCartMessage" style="display:none">
        <img src="{{ asset('images/common/cartImg.png') }}" alt="{{ __('messages.your_cart_is_empty') }}" class="w-52 mb-6">
        <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_cart_is_empty') }}</h2>
        <p class="text-gray-500">{{ __('messages.add_to_cart_instruction') }}</p>
        <a href="{{ route('home') }}" class="mt-6 bg-gray-600 text-white px-6 py-2 rounded font-medium hover:bg-gray-700 transition">
            {{ __('messages.continue_shopping') }}
        </a>
    </div>

    <!-- Order Being Placed Overlay -->
    @if(session('order_processing'))
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4 text-center">
                <img src="{{ asset('images/common/cartImg.png') }}" alt="{{ __('messages.your_order_being_placed') }}" class="w-32 mx-auto mb-6">
                <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_order_being_placed') }}</h2>
                <p class="text-gray-500">{{ __('messages.please_wait_processing') }}</p>
                <div class="mt-6 flex justify-center">
                    <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-gray-600"></div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function(){
    // Size change handler
    $('.size-select').on('change', function(){
        const cartId = $(this).attr('id').split('_')[1];
        const size = $(this).val();
        saveSize(cartId, size);
    });
});

// ==============================================
// Helper function to update cart badge count
// ==============================================
function updateCartBadge(count){
    const $cartBadges = $('a[href*="cart"] span.bg-green-500, button.open-login-modal + a span.bg-green-500');
    console.log(count);
    if(count > 0){
        $cartBadges.each(function(){
            $(this).text(count).show();
        });
        $('a[href*="cart"]').each(function(){
            if($(this).find('span.bg-green-500').length === 0){
                $(this).css('position', 'relative').append(`
                    <span class="absolute top-[-4px] right-[-4px] bg-green-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center" style="font-size: 10px;">
                        ${count}
                    </span>
                `);
            }
        });
    }else{
        $cartBadges.hide();
    }
    $('#cartCountNumber').text(count);
    const itemText = count === 1 ? '{{ __("messages.item") }}' : '{{ __("messages.items") }}';
    $('#cartPageCount').html(`{{ __("messages.your_cart") }} (<span id="cartCountNumber">${count}</span> ${itemText})`);
}

// ==============================================
// Remove Combo from Cart
// ==============================================
function removeComboFromCart(comboId){
    toastr.info(window.translations.sending); 
    $.ajax({
        url: "{{ route('combo.removeFromCart') }}",
        type: 'POST',
        data: { comboId: comboId },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        dataType: 'json',
        success: function(response){
            toastr.clear();
            if(response.success){
                $(`#combo_${comboId}`).fadeOut(300, function(){ 
                    $(this).remove();
                    if(response.cartlistcount === 0 || response.cartlistcount === '0'){
                        $('#cartSection').fadeOut(200, function(){
                            $(this).hide();
                            $('#emptyCartMessage').fadeIn(300).css('display', 'flex');
                        });
                    }
                });
                updateCartSummary(response);
                if(response.cartlistcount !== undefined){
                    updateCartBadge(response.cartlistcount);
                }
                toastr.success(response.message || 'Combo removed successfully!');
            }else{
                toastr.error(response.message || window.translations.something_went_wrong);
            }
        },
        error: function(){
            toastr.clear();
            toastr.error(window.translations.something_went_wrong);
        }
    });
}

// ==============================================
// Update Cart Summary
// ==============================================
function updateCartSummary(response){
    const priceType = "{{ $companyDetails->price_type ?? 'USD' }} ";
    $("#subTotalSpan").html(priceType + response.subtotal);
    $("#discountSpan").html("-" + priceType + response.discount);
    $("#totalSpan").html(priceType + response.total);
}

// ==============================================
// Remove Normal Product from Cart
// ==============================================
function removeCartItem(button){
    const $btn = $(button);
    const cartId = $btn.data('cart-id');
    const productId = $btn.data('product-id');
    const variantId = $btn.data('variant-id');
    const size = $btn.data('size');
    
    const url = "{{ route('product.removeCart') }}";
    $.ajax({
        url: url,
        type: 'POST',
        data: { 
            cartId: cartId,
            productId: productId,
            variantId: variantId,
            size: size,
            action: 'remove' 
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function(response){
            toastr.clear();
            if(response.success){
                const productCard = document.querySelector('#product_' + cartId);
                if (productCard) {
                    $(productCard).fadeOut(300, function(){
                        $(this).remove();
                        if(response.cartlistcount === 0 || response.cartlistcount === '0'){
                            $('#cartSection').fadeOut(200, function(){
                                $(this).hide();
                                $('#emptyCartMessage').fadeIn(300).css('display', 'flex');
                            });
                        }
                    });
                }
                updateCartSummary(response);
                if(response.cartlistcount !== undefined){
                    updateCartBadge(response.cartlistcount);
                }
                toastr.success('Product removed from cart!');
            }else{
                toastr.error(response.message || window.translations.something_went_wrong);
            }
        },
        error: function(){
            toastr.clear();
            toastr.error(window.translations.something_went_wrong);
        }
    });
}

// ==============================================
// Update Quantity
// ==============================================
function updateQuantity(cartId, action){
    const inputElement = document.getElementById(`quantity-${cartId}`);
    if (!inputElement) return;
    
    toastr.info(window.translations.sending);  
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    const $sizeSelect = $(`#size_${cartId}`);
    const itemSize = $sizeSelect.val();
    const productId = $sizeSelect.data('product-id');
    const variantId = $sizeSelect.data('variant-id');
    
    if(!itemSize || itemSize == '0'){   
        toastr.clear();
        toastr.error(window.translations.please_select_size);
        return false;
    }
    
    $.ajax({
        url: "{{ route('cart.addQuantitycart') }}",
        type: "POST",
        data: {
            cartId: cartId,
            productId: productId,
            variantId: variantId,
            size: itemSize,
            action: action
        },
        success: function(response){
            toastr.clear();
            if(response.success){
                console.log(response);
                updateCartSummary(response);
                
                let quantity = parseInt(inputElement.value);
                if(action === 'increase'){
                    quantity += 1;
                }else if (action === 'decrease' && quantity > 1){
                    quantity -= 1;
                }
                inputElement.value = quantity;
                
                // Badge shows number of unique items (doesn't change when quantity changes)
                // Only update if response includes cartlistcount
                if(response.cartlistcount !== undefined){
                    updateCartBadge(response.cartlistcount);
                }
                
                toastr.success('Quantity updated!');
            }else{
                toastr.error(response.message || window.translations.something_went_wrong);
            }
        },
        error: function(xhr){   
            toastr.clear();
            toastr.error(window.translations.something_went_wrong);
        }
    });
}

// ==============================================
// Save Size (Cart Page Specific)
// ==============================================
function saveSize(cartId, size){
    toastr.info(window.translations.sending);
    
    // Get product_id and variant_id from the cart item
    const $productRow = $(`#product_${cartId}`);
    const productId = $productRow.find('.size-select').data('product-id');
    const variantId = $productRow.find('.size-select').data('variant-id');
    
    $.ajax({
        url: "{{ route('cart.updateSize') }}",
        method: 'POST',
        data: {
            cartId: cartId,
            productId: productId,
            variantId: variantId,
            size: size
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response){
            toastr.clear();
            if(response.success){
                toastr.success('Size updated!');
            }else{
                toastr.error(response.message || window.translations.something_went_wrong);
            }
        },
        error: function(xhr, status, error){
            toastr.clear();
            toastr.error(window.translations.something_went_wrong);
        }
    });
}

// ==============================================
// Checkout Button Handler
// ==============================================
document.getElementById("checkoutButton").addEventListener("click", function(event) {
    let allNormalItemsHaveSize = true;
    
    document.querySelectorAll('.cart-item').forEach(function(cartItemContainer){
        const productRow = cartItemContainer.closest('.border-b');
        if(!productRow) return;
        
        const isCombo = !productRow.querySelector('.size-select');
        
        if(!isCombo){
            let sizeSelect = cartItemContainer.querySelector('.size-select');
            if(!sizeSelect || !sizeSelect.value || sizeSelect.value === '0'){
                allNormalItemsHaveSize = false;
            }
        }
    });
    
    if(!allNormalItemsHaveSize){
        event.preventDefault();
        toastr.error(window.translations.please_select_size);
    }else{
        window.location.href = "{{ route('checkout') }}";
    }
});
</script>
@endsection