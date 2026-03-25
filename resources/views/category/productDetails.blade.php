@extends('layouts.app')
@section('content')
<div class="px-4 sm:px-6 lg:px-20 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
    <div class="container mx-auto mt-6 sm:mt-8 md:mt-10 lg:mt-12">
        <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8 {{ app()->getLocale() == 'ar' ? 'lg:flex-row-reverse' : '' }}">
            <!-- Product Images -->
            <div class="w-full lg:w-1/3 relative">
                <div class="relative group cursor-pointer" id="mainImageContainer">
                    @php
                        $primaryVariant = $colorVariants->firstWhere('is_primary_image', 1);
                        $defaultVariant = $colorVariants->firstWhere('is_default', 1);
                        $displayVariant = $primaryVariant ?? $defaultVariant ?? $colorVariants->first();
                        $mainImage      = $displayVariant->variant_image ?? $product->image;
                        $extraImages    = $displayVariant->variant_images 
                            ? json_decode($displayVariant->variant_images, true) 
                            : json_decode($product->product_images ?? '[]', true);
                    @endphp
                    <img id="mainImage"
                        src="{{ asset('images/variants/' . ltrim($mainImage, '/')) }}"
                        alt="{{ $product->products }}"
                        class="w-full object-cover h-[350px] sm:h-[450px] md:h-[500px] lg:h-[550px] rounded-lg border transition-transform duration-300">
                    <!-- Thumbnails -->
                    @if(!empty($extraImages) && is_array($extraImages))
                        <div class="absolute bottom-3 left-0 right-0 flex justify-center px-2">
                            <div class="bg-black/30 backdrop-blur-sm p-1.5 sm:p-2 rounded-lg flex gap-1.5 sm:gap-2 overflow-x-auto max-w-[95%] sm:max-w-[90%] scrollbar-hide {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <!-- Main image as first thumbnail -->
                                <img src="{{ asset('images/variants/' . ltrim($mainImage, '/')) }}"
                                    data-main-image="true"
                                    alt="{{ $product->products }}"
                                    class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 object-cover rounded border-2 border-white cursor-pointer thumbnail active-thumbnail flex-shrink-0">

                                @foreach($extraImages as $img)
                                    <img src="{{ asset('images/variants/' . ltrim($img, '/')) }}"
                                        alt="{{ __('messages.product_image') }}"
                                        class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 object-cover rounded border border-white/60 hover:border-white transition-all duration-200 cursor-pointer thumbnail flex-shrink-0">
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <!-- Share Button -->
                    <button id="shareButton" class="absolute top-3 {{ app()->getLocale() == 'ar' ? 'left-3' : 'right-3' }} p-2 bg-white rounded-full shadow hover:bg-gray-100 transition-all z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- Product Content -->
            <div class="w-full lg:w-1/3">
                <h1 class="text-xl sm:text-2xl font-bold mb-2">{{ $product->products }}</h1>
                <!-- Dynamic Pricing based on selected variant -->
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-4 sm:mb-6 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <span class="text-xl sm:text-2xl font-bold" id="currentPrice">
                        {{ $companyDetails->price_type }} {{ $displayVariant->price ?? $product->price }}
                    </span>
                    <span class="text-red-500 bg-red-100 py-1 px-2 rounded text-xs sm:text-sm" id="savingsAmount" style="{{ ($displayVariant->actualPrice ?? $product->actualPrice) > ($displayVariant->price ?? $product->price) ? '' : 'display:none;' }}">
                        {{ __('messages.save') }}: {{ $companyDetails->price_type }} 
                        <span id="savingsValue">{{ ($displayVariant->actualPrice ?? $product->actualPrice) - ($displayVariant->price ?? $product->price) }}</span>
                    </span>
                    <span class="text-gray-400 line-through text-xs sm:text-sm" id="actualPrice" style="{{ ($displayVariant->actualPrice ?? $product->actualPrice) > ($displayVariant->price ?? $product->price) ? '' : 'display:none;' }}">
                        {{ $companyDetails->price_type }} {{ $displayVariant->actualPrice ?? $product->actualPrice }}
                    </span>
                </div>
                <!-- Color Selection -->
                @if($colorVariants->isNotEmpty())
                    <div class="mb-4 sm:mb-6">
                        <p class="font-medium text-gray-700 text-sm sm:text-base mb-2">
                            <span id="selectedColorName" class="font-semibold">
                                {{-- CHANGED: Show primary variant color name first --}}
                                {{ $displayVariant->color_name ?? $colorVariants->first()->color_name }}
                            </span>
                        </p>
                        <div class="flex flex-wrap gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            @foreach($colorVariants as $index => $variant)
                                <label class="cursor-pointer relative group">
                                    <input
                                        type="radio"
                                        name="selected_color"
                                        value="{{ $variant->variant_id }}"
                                        data-variant-id="{{ $variant->variant_id }}"
                                        data-color-id="{{ $variant->color_id }}"
                                        data-color-name="{{ $variant->color_name }}"
                                        data-color-code="{{ $variant->color_code }}"
                                        data-main-image="{{ $variant->variant_image }}"
                                        data-extra-images='@json(json_decode($variant->variant_images ?? "[]"))'
                                        data-price="{{ $variant->price ?? $product->price }}"
                                        data-actual-price="{{ $variant->actualPrice ?? $product->actualPrice }}"
                                        data-sizes='@json($variant->sizes)'
                                        class="peer sr-only color-radio"
                                        id="color_{{ $index }}"
                                        {{-- CHANGED: Check based on primary image first, then default --}}
                                        {{ $variant->is_primary_image ? 'checked' : ($variant->is_default && !$primaryVariant ? 'checked' : '') }}
                                    >
                                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border-2 border-gray-300 peer-checked:border-gray-800 peer-checked:ring-2 peer-checked:ring-gray-800 peer-checked:ring-offset-2 transition-all relative overflow-hidden"
                                        style="background-color: {{ $variant->color_code }}">
                                        <div class="absolute inset-0 hidden peer-checked:flex items-center justify-center">
                                            <svg class="w-5 h-5 text-white drop-shadow-lg" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 px-2 py-1 bg-gray-800 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap pointer-events-none">
                                        {{ $variant->color_name }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
                <!-- Size Options -->
                <div class="mb-4 sm:mb-6" id="sizeContainer">
                    <div class="flex items-center justify-between mb-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <p class="font-medium text-gray-700 text-sm sm:text-base">{{ __('messages.available_sizes') }}</p>
                        @if($product->measurement_image || $product->size_chart_image)
                            <button type="button" id="openSizeGuide" class="flex items-center gap-1 text-xs sm:text-sm text-black hover:text-gray-800 transition-colors">
                                <span class="underline">{{ __('messages.size_guide') }}</span>
                            </button>
                        @endif
                    </div>
                    <div class="flex flex-wrap gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}" id="sizesWrapper">
                        <!-- Sizes will be populated dynamically via JS -->
                    </div>
                    <p class="text-xs text-gray-500 mt-2" id="stockInfo"></p>
                </div>
                <!-- Product Description -->
                <div class="mb-4 sm:mb-6">
                    <h3 class="font-bold text-base sm:text-lg mb-2 sm:mb-3">{{ __('messages.about_this_product') }}</h3>
                    @php
                        // Split description into lines
                        $descriptionLines   = array_filter(array_map('trim', explode('.', $product->description)));
                        $totalLines         = count($descriptionLines);
                        // Set the number of lines to show initially (you can adjust this)
                        $initialLinesToShow = 3;
                        $hasMoreContent     = $totalLines > $initialLinesToShow;
                    @endphp
                    <div class="relative">
                        <!-- Description Content -->
                        <ul class="list-disc list-outside {{ app()->getLocale() == 'ar' ? 'pr-4 sm:pr-5' : 'pl-4 sm:pl-5' }} space-y-1.5 sm:space-y-2 text-sm sm:text-base text-gray-700" 
                            id="productDescription">
                            @foreach($descriptionLines as $index => $line)
                                @if(trim($line))
                                    <li class="description-line {{ $index >= $initialLinesToShow ? 'hidden' : '' }}" 
                                        data-line-index="{{ $index }}">
                                        {{ trim($line) }}
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                        <!-- Show More/Less Button -->
                        @if($hasMoreContent)
                            <div class="mt-3">
                                <button 
                                    type="button" 
                                    id="toggleDescriptionBtn"
                                    class="text-sm sm:text-base font-medium text-gray-600 hover:text-gray-800 transition-colors flex items-center gap-1 focus:outline-none"
                                    onclick="toggleProductDescription()">
                                    <span id="toggleDescriptionText">{{ __('messages.show_more') }}</span>
                                    <svg id="toggleDescriptionIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- Refund/Return Policy -->
                @if(!empty($refundPolicy))
                    <div class="mb-4 sm:mb-6">
                        <h3 class="font-bold text-base sm:text-lg mb-2 sm:mb-3">{{ __('messages.return_policy') }}</h3>
                        <div class="relative">
                            <div class="prose prose-sm sm:prose-base max-w-none text-gray-700 ql-editor policy-content collapsed" id="returnPolicyContent">
                                {!! $refundPolicy !!}
                            </div>
                            <!-- Show More/Less Button for Policy -->
                            <div class="mt-3">
                                <button 
                                    type="button" 
                                    id="togglePolicyBtn"
                                    class="text-sm sm:text-base font-medium text-gray-600 hover:text-gray-800 transition-colors flex items-center gap-1 focus:outline-none"
                                    onclick="toggleReturnPolicy()">
                                    <span id="togglePolicyText">{{ __('messages.show_more') }}</span>
                                    <svg id="togglePolicyIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <!-- Add to Cart & Payment Options -->
            <div class="w-full lg:w-1/3 bg-white rounded-lg p-4 sm:p-6 lg:p-8 lg:sticky lg:top-4 lg:self-start">
                @php
                    $cartProductIds = session('cart_product_ids', []);
                    $isInCart       = in_array($product->id, $cartProductIds);
                    $productUrl     = route('category.productDetails',[
                        $product->category_slug,
                        $product->subcategory_slug,
                        $product->product_slug
                    ]);
                    $productName       = $product->products;
                    $productSize       = explode(',', $product->size ?? '')[0] ?? '';
                    $productColor      = $product->color ?? 'N/A';
                    $whatsappNumber    = $companyDetails->whatsappLink ?? '6383075799';
                    $whatsappNumber    = preg_replace('/[^0-9]/', '', $whatsappNumber);
                    $whatsappMessage   = "Hi, I am interested in your product - {$productName} - {$productSize}, {$productColor} {$productUrl}";
                    $whatsappShareLink = 'https://api.whatsapp.com/send?phone=' . $whatsappNumber . '&text=' . urlencode($whatsappMessage);
                @endphp
                <!-- WhatsApp Button -->
                @if($companyDetails->displayWhatsapp === 'Yes')
                    <a href="#" id="whatsappLink"
                    class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:opacity-90 text-white py-2.5 sm:py-3 rounded font-semibold text-base sm:text-lg shadow transition mb-3 sm:mb-4 flex items-center justify-center"
                    target="_blank">
                        {{ __('messages.contact_via_whatsapp') }}
                    </a>
                @endif
                <button
                    type="button"
                    id="add-to-cart-btn"
                    style="background: {{ $companyDetails->add_to_bag_background_color ?? 'linear-gradient(to right, #fc4a1a, #f7b733)' }}; color: {{ $companyDetails->add_to_bag_text_color ?? '#ffffff' }};"
                    class="w-full py-2.5 sm:py-3 rounded font-semibold text-base sm:text-lg shadow transition mb-3 sm:mb-4"
                    onmouseover="this.style.opacity='0.9'"
                    onmouseout="this.style.opacity='1'"
                >
                    {{ __('messages.add_to_bag') }}
                </button>
                <!-- Payment Logos -->
                <div class="flex flex-wrap items-center gap-2 mb-3 sm:mb-4 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    @foreach(['apple.png', 'visa.png', 'master.png', 'gpay.png', 'sumsung.png'] as $logo)
                        <img src="{{ asset('images/footer/' . $logo) }}" class="h-5 sm:h-6" alt="{{ __('messages.payment_method') }}">
                    @endforeach
                </div>
                <!-- Available Coupons Section -->
                @if(isset($availableCoupons) && $availableCoupons->isNotEmpty())
                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            {{ __('messages.available_coupons') }}
                        </h3>
                        <!-- Available Coupons List -->
                        <div class="space-y-3 max-h-80 overflow-y-auto pr-2 coupon-scroll">
                            @foreach($availableCoupons as $coupon)
                                <div class="bg-gradient-to-r from-gray-50 to-gray-50 rounded-lg p-3 border border-gray-200">
                                    <!-- Coupon Header -->
                                    <div class="flex items-start gap-2 mb-2">
                                        <div class="flex-shrink-0 mt-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-2">
                                                <!-- Coupon Code -->
                                                <div class="bg-white px-3 py-1 rounded border border-gray-300">
                                                    <code class="text-gray-800 font-bold text-xs tracking-wider">
                                                        {{ $coupon->{'coupon_code_' . app()->getLocale()} ?? $coupon->coupon_code_en }}
                                                    </code>
                                                </div>
                                                <!-- Copy Button -->
                                                <button class="copy-coupon-btn text-gray-600 hover:text-gray-800 transition" 
                                                        data-code="{{ $coupon->{'coupon_code_' . app()->getLocale()} ?? $coupon->coupon_code_en }}" 
                                                        title="{{ __('messages.copy_code') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <h4 class="font-semibold text-gray-800 text-sm">{{ $coupon->{'coupon_name_' . app()->getLocale()} ?? $coupon->coupon_name_en }}</h4>
                                            <!-- Coupon Details -->
                                            <div class="mt-1 space-y-1">
                                                <!-- Discount Badge -->
                                                <div class="inline-flex items-center gap-1 bg-gray-600 text-white px-2 py-1 rounded text-xs font-bold">
                                                    @if($coupon->discount_type === 'percentage')
                                                        {{ $coupon->percentage }}% {{ __('messages.off') }}
                                                        @if($coupon->max_discount_amount)
                                                            ({{ __('messages.max') }} {{ $companyDetails->price_type }} {{ $coupon->max_discount_amount }})
                                                        @endif
                                                    @else
                                                        {{ $companyDetails->price_type }} {{ $coupon->fixed_amount }} {{ __('messages.off') }}
                                                    @endif
                                                </div>
                                                <!-- Minimum Order Amount -->
                                                @if($coupon->min_order_value)
                                                    <p class="text-xs text-gray-600">
                                                        {{ __('messages.min_order') }}: {{ $companyDetails->price_type }} {{ $coupon->min_order_value }}
                                                    </p>
                                                @endif
                                                <!-- Usage Limit -->
                                                @if($coupon->usage_limit)
                                                    <p class="text-xs text-gray-600">
                                                        {{ __('messages.uses_left') }}: {{ $coupon->usage_limit - $coupon->usage_count }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Valid Dates -->
                                    @if($coupon->valid_until)
                                        <div class="mt-2 pt-2 border-t border-gray-200 flex items-center gap-1 text-xs text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>
                                                {{ __('messages.valid_until') }}: {{ \Carbon\Carbon::parse($coupon->valid_until)->format('d M Y') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                <!-- Pincode Offers Section -->
                @if($pincodeOffers->isNotEmpty())
                    <div class="mt-4 border-t pt-4">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ __('messages.pincode_offers') }}
                        </h3>
                        <!-- Single Pincode Input for All Offers -->
                        <div class="mb-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-2">
                                <input 
                                    type="text" 
                                    id="globalPincodeInput"
                                    placeholder="{{ __('messages.enter_pincode') }}"
                                    class="flex-1 px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent"
                                    maxlength="6"
                                >
                                <button 
                                    id="checkAllOffersBtn"
                                    class="px-4 py-2 bg-black text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition">
                                    {{ __('messages.check') }}
                                </button>
                            </div>
                            <div id="globalPincodeResult" class="mt-2 text-xs"></div>
                        </div>
                        <!-- Available Offers List -->
                        <div class="space-y-3 max-h-80 overflow-y-auto pr-2 pincode-scroll">
                            @foreach($pincodeOffers as $offer)
                                @php
                                    $pincodes = json_decode($offer->pincodes, true);
                                @endphp
                                <div class="bg-gradient-to-r from-gray-50 to-gray-50 rounded-lg p-3 border border-gray-200 offer-card" 
                                    data-offer-id="{{ $offer->id }}"
                                    data-pincodes='@json($pincodes)'>
                                    <!-- Offer Title -->
                                    <div class="flex items-start gap-2 mb-2">
                                        <div class="flex-shrink-0 mt-0.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-gray-800 text-sm">{{ $offer->title }}</h4>
                                            <!-- Offer Details -->
                                            <div class="mt-1 space-y-1">
                                                <!-- Discount Badge -->
                                                <div class="inline-flex items-center gap-1 bg-gray-600 text-white px-2 py-1 rounded text-xs font-bold">
                                                    @if($offer->offer_type === 'percentage')
                                                        {{ $offer->offer_value }}% {{ __('messages.off') }}
                                                        @if($offer->max_discount)
                                                            ({{ __('messages.max') }} {{ $companyDetails->price_type }} {{ $offer->max_discount }})
                                                        @endif
                                                    @else
                                                        {{ $companyDetails->price_type }} {{ $offer->offer_value }} {{ __('messages.off') }}
                                                    @endif
                                                </div>
                                                <!-- Minimum Order Amount -->
                                                @if($offer->min_order_amount)
                                                    <p class="text-xs text-gray-600">
                                                        {{ __('messages.min_order') }}: {{ $companyDetails->price_type }} {{ $offer->min_order_amount }}
                                                    </p>
                                                @endif
                                                <!-- Description -->
                                                @if($offer->description)
                                                    <p class="text-xs text-gray-700 mt-1">{{ $offer->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Availability Status (Hidden by default, shown after check) -->
                                    <div class="offer-status mt-2 pt-2 border-t border-gray-200 hidden"></div>
                                    <!-- Valid Dates -->
                                    @if($offer->start_date || $offer->end_date)
                                        <div class="mt-2 pt-2 border-t border-gray-200 flex items-center gap-1 text-xs text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>
                                                {{ __('messages.valid') }}: 
                                                {{ $offer->start_date ? \Carbon\Carbon::parse($offer->start_date)->format('d M Y') : __('messages.now') }}
                                                {{ __('messages.to') }}
                                                {{ $offer->end_date ? \Carbon\Carbon::parse($offer->end_date)->format('d M Y') : __('messages.ongoing') }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <!-- Image Zoom Modal -->
        <div id="zoomModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden items-center justify-center p-4 backdrop-blur-sm transition-all duration-300">
            <div class="relative w-full max-w-6xl mx-auto h-full md:h-auto">
                <!-- Container for Image and Buttons -->
                <div class="relative rounded-xl overflow-hidden ring-1 ring-white ring-opacity-10 h-[calc(100vh-6rem)] md:h-auto">
                    <!-- Zoomed Image -->
                    <img id="zoomedImage" src="" class="w-full h-full md:max-h-[85vh] object-contain mx-auto transition-transform duration-300">
                    <!-- Image Counter -->
                    <div class="absolute top-3 sm:top-4 {{ app()->getLocale() == 'ar' ? 'right-3 sm:right-4' : 'left-3 sm:left-4' }} bg-black bg-opacity-60 text-white text-xs sm:text-sm px-2 sm:px-3 py-1 rounded-full backdrop-blur-sm">
                        <span id="currentIndex">1</span>/<span id="totalImages">5</span>
                    </div>
                    <!-- Navigation Controls - Desktop -->
                    <div class="absolute inset-x-0 bottom-0 p-4 hidden md:flex justify-between items-center bg-gradient-to-t from-black to-transparent {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <!-- Left Side Controls -->
                        <div class="flex gap-3">
                            <button class="text-white hover:text-blue-300 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                            <button class="text-white hover:text-blue-300 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                            </button>
                        </div>
                        <!-- Right Side Controls -->
                        <div>
                            <button id="closeZoom" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg backdrop-blur-sm transition">
                                {{ __('messages.close') }}
                            </button>
                        </div>
                    </div>
                    <!-- Mobile Navigation Controls -->
                    <div class="absolute inset-x-0 bottom-0 p-3 sm:p-4 flex md:hidden justify-between items-center bg-gradient-to-t from-black to-transparent {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <div class="flex gap-2 sm:gap-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <button class="text-white text-sm bg-black bg-opacity-50 rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                            </button>
                            <button class="text-white text-sm bg-black bg-opacity-50 rounded-full p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                                </svg>
                            </button>
                        </div>
                        <button id="mobileCloseZoom" class="text-white text-xs sm:text-sm bg-white bg-opacity-20 px-3 py-2 rounded-lg">
                            {{ __('messages.close') }}
                        </button>
                    </div>
                    <!-- Left Arrow (Inside Image) -->
                    <button id="prevImage" class="absolute {{ app()->getLocale() == 'ar' ? 'right-2 sm:right-4' : 'left-2 sm:left-4' }} top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-60 text-white rounded-full p-2 sm:p-3 backdrop-blur-sm transition-all hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7' }}" />
                        </svg>
                    </button>
                    <!-- Right Arrow (Inside Image) -->
                    <button id="nextImage" class="absolute {{ app()->getLocale() == 'ar' ? 'left-2 sm:left-4' : 'right-2 sm:right-4' }} top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-60 text-white rounded-full p-2 sm:p-3 backdrop-blur-sm transition-all hover:scale-110">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ app()->getLocale() == 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!--  Combo Offers Section -->
        @if($activeCombos->isNotEmpty())
            <div class="mt-8 sm:mt-10 lg:mt-12">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-4 sm:mb-6">
                    {{ __('messages.combo_offers') }}
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($activeCombos as $combo)
                    <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                        <!-- Combo Image -->
                        @if($combo->image)
                        <div class="relative">
                            <img src="{{ asset('images/combos/' . $combo->image) }}"
                                alt="{{ $combo->{'combo_name_' . app()->getLocale()} ?? $combo->combo_name_en }}"
                                class="w-full h-48 object-cover">
                            <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">
                                {{ round($combo->discount_percentage) }}% {{ __('messages.off') }}
                            </div>
                        </div>
                        @endif
                        <div class="p-4 sm:p-6">
                            <!-- Combo Name -->
                            <h4 class="font-bold text-base sm:text-lg mb-2">
                                {{ $combo->{'combo_name_' . app()->getLocale()} ?? $combo->combo_name_en }}
                            </h4>
                            <!-- Prices -->
                            <div class="flex items-center gap-3 mb-4">
                                <span class="text-xl sm:text-2xl font-bold text-gray-800">
                                    {{ $companyDetails->price_type }} {{ number_format($combo->combo_price, 2) }}
                                </span>
                                <span class="text-sm text-gray-500 line-through">
                                    {{ $companyDetails->price_type }} {{ number_format($combo->original_total_price, 2) }}
                                </span>
                            </div>
                            <!-- Products in Combo with Variant & Size (CLICKABLE) -->
                            <div class="space-y-3 mb-4">
                                @foreach($combo->products as $comboProduct)
                                @php
                                    // Generate product URL
                                    $productUrl = route('category.productDetails', [
                                        $comboProduct->category_slug ?? 'default',
                                        $comboProduct->subcategory_slug ?? 'default',
                                        $comboProduct->product_slug ?? 'default'
                                    ]);
                                @endphp
                                
                                <!-- CLICKABLE Product Card -->
                                <a href="{{ $productUrl }}" 
                                class="flex items-start gap-3 p-2 bg-gray-50 rounded-lg border border-gray-200 hover:bg-gray-100 hover:border-gray-300 transition-all cursor-pointer group"
                                title="{{ __('messages.view_product') }}: {{ $comboProduct->name }}">
                                    
                                    <!-- Product Image with hover effect -->
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ asset('images/variants/' . $comboProduct->image) }}"
                                            alt="{{ $comboProduct->name }}"
                                            class="w-16 h-16 object-cover rounded border group-hover:scale-105 transition-transform">
                                        <!-- View icon on hover -->
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded flex items-center justify-center transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </div>
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <!-- Product Name -->
                                        <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900 truncate mb-1">
                                            {{ $comboProduct->name }}
                                        </p>
                                        
                                        <!-- Color & Size Info -->
                                        <div class="flex flex-wrap items-center gap-2 text-xs">
                                            <!-- Color -->
                                            @if($comboProduct->color_name)
                                            <div class="flex items-center gap-1.5 bg-white px-2 py-1 rounded border group-hover:border-gray-400 transition-colors">
                                                <div class="w-3 h-3 rounded-full border border-gray-300" 
                                                    style="background-color: {{ $comboProduct->color_code ?? '#ccc' }}"
                                                    title="{{ $comboProduct->color_name }}">
                                                </div>
                                                <span class="text-gray-600">{{ $comboProduct->color_name }}</span>
                                            </div>
                                            @endif
                                            
                                            <!-- Size -->
                                            @if($comboProduct->size_name)
                                            <div class="bg-white px-2 py-1 rounded border group-hover:border-gray-400 transition-colors">
                                                <span class="text-gray-600">{{ __('messages.size') }}: </span>
                                                <span class="font-medium text-gray-800">{{ $comboProduct->size_name }}</span>
                                            </div>
                                            @endif
                                            
                                            <!-- Quantity -->
                                            <div class="bg-white px-2 py-1 rounded border group-hover:border-gray-400 transition-colors">
                                                <span class="text-gray-600">{{ __('messages.qty') }}: </span>
                                                <span class="font-medium text-gray-800">{{ $comboProduct->quantity }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Arrow indicator -->
                                    <div class="flex-shrink-0 self-center opacity-0 group-hover:opacity-100 transition-opacity">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                            
                            <!-- Add to Cart Button for Combo -->
                            <button type="button"
                                    class="add-combo-to-cart-btn w-full bg-gradient-to-r from-gray-600 to-gray-800 hover:from-gray-700 hover:to-gray-900 text-white font-semibold py-2.5 rounded-lg transition"
                                    data-combo-id="{{ $combo->id }}"
                                    onclick="event.stopPropagation();">
                                {{ __('messages.add_combo_to_cart') }}
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-8 sm:mt-10 lg:mt-12">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">{{ __('messages.related_products') }}</h3>
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="flex-shrink-0">
                            <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition snap-start">
                                <a href="{{ route('category.productDetails', [$relatedProduct->category_slug, $relatedProduct->subcategory_slug, $relatedProduct->product_slug]) }}" class="group block">
                                    <div class="relative aspect-[3/4]">
                                        <img src="{{ asset('images/variants/' . $relatedProduct->image) }}" alt="{{ $relatedProduct->products }}" class="w-full h-full object-cover">
                                        <!-- Wishlist Button -->
                                        <button
                                            type="button"
                                            class="stop-link wishlist-btn absolute top-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} w-7 h-7 sm:w-8 sm:h-8 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-gray-50 transition"
                                            data-product-id="{{ $relatedProduct->id }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 {{ in_array($relatedProduct->id, session('wishlist_product_ids', [])) ? 'text-red-500 fill-current' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </button>
                                        @if($relatedProduct->actualPrice && $relatedProduct->actualPrice > $relatedProduct->price)
                                            <div class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0 rounded-tl-md' : 'left-0 rounded-tr-md' }} bg-red-100 text-red-600 text-[10px] sm:text-xs font-bold px-1.5 sm:px-2 py-0.5 sm:py-1">
                                                {{ __('messages.save') }} {{ $companyDetails->price_type }} {{ $relatedProduct->actualPrice - $relatedProduct->price }}
                                            </div>
                                        @endif
                                        @if(!in_array($relatedProduct->id, session('cart_product_ids', [])))
                                            <div class="absolute bottom-0 left-0 right-0 px-1.5 sm:px-2 py-1 bg-black bg-opacity-50 hidden group-hover:flex items-center justify-center gap-1 overflow-x-auto scrollbar-hide {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                @foreach(explode(',', $relatedProduct->size ?? '') as $size)
                                                    <label class="text-white text-[10px] sm:text-xs bg-gray-800 bg-opacity-80 px-1.5 sm:px-2 py-0.5 rounded whitespace-nowrap cursor-pointer size-option flex-shrink-0">
                                                        <input
                                                            type="radio"
                                                            id="size_{{ $relatedProduct->id }}_{{ $size }}"
                                                            name="size_{{ $relatedProduct->id }}"
                                                            value="{{ $size }}"
                                                            class="sr-only size-input"
                                                            onclick="selectSize(this)">
                                                        {{ $size }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </a>
                                <div class="p-2.5 sm:p-3 md:p-4">
                                    <h2 class="text-xs sm:text-sm font-medium text-gray-800 mb-1.5 sm:mb-2 line-clamp-2 h-8 sm:h-10">
                                        {{ $relatedProduct->products }}
                                    </h2>
                                    <div class="flex flex-wrap items-center gap-x-1.5 sm:gap-x-2 gap-y-1 mb-2 sm:mb-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                        <span class="font-bold text-gray-800 text-sm sm:text-base">{{ $companyDetails->price_type }} {{ $relatedProduct->price }}</span>
                                        @if($relatedProduct->actualPrice && $relatedProduct->actualPrice > $relatedProduct->price)
                                            <span class="text-gray-400 line-through text-xs sm:text-sm">{{ $companyDetails->price_type }} {{ $relatedProduct->actualPrice }}</span>
                                            @php
                                                $discountPercentage = round((($relatedProduct->actualPrice - $relatedProduct->price) / $relatedProduct->actualPrice) * 100);
                                            @endphp
                                            <span class="text-green-600 font-bold text-xs sm:text-sm">{{ $discountPercentage }} {{ __('messages.percent_off') }}</span>
                                        @endif
                                    </div>
                                    <!-- Button Row -->
                                    <div class="flex gap-1.5 sm:gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                        @if($companyDetails->displayWhatsapp === 'Yes')
                                            @php
                                                $relatedProductUrl = route('category.productDetails', [
                                                    $relatedProduct->category_slug,
                                                    $relatedProduct->subcategory_slug,
                                                    $relatedProduct->product_slug
                                                ]);
                                                $relatedProductName = $relatedProduct->products;
                                                $relatedProductSize = explode(',', $relatedProduct->size ?? '')[0] ?? '';
                                                $relatedProductColor = $relatedProduct->color ?? 'N/A';
                                                $whatsappMessage = "Hi, I am interested in your product - {$relatedProductName} - {$relatedProductSize}, {$relatedProductColor} {$relatedProductUrl}";
                                                $whatsappNumber = $companyDetails->whatsappLink ?? '6383075799';
                                                $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                                                $whatsappShareLink = 'https://api.whatsapp.com/send?phone=' . $whatsappNumber . '&text=' . urlencode($whatsappMessage);
                                            @endphp
                                            <a href="{{ $whatsappShareLink }}"
                                               class="w-5 h-5 sm:w-6 sm:h-6 flex items-center justify-center hover:bg-green-100 transition rounded flex-shrink-0 {{ $whatsappShareLink === '#' ? 'opacity-50 cursor-not-allowed' : '' }}"
                                               target="_blank">
                                                <img src="{{ asset('images/common/whatsapp.svg') }}" alt="WhatsApp" class="h-5 w-5 sm:h-6 sm:w-6" />
                                            </a>
                                        @endif
                                        <!-- Add to Bag/Go to Cart Button -->
                                        @if(in_array($relatedProduct->id, session('cart_product_ids', [])))
                                            <button
                                                onclick="window.location='{{ route('cart') }}'"
                                                class="stop-link flex-1 border border-gray-800 text-gray-800 text-[10px] sm:text-xs font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-1 sm:py-1.5 px-1.5 sm:px-2 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                            >
                                                {{ __('messages.go_to_cart') }}
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="stop-link add-to-bag-btn flex-1 border border-gray-800 text-gray-800 text-[10px] sm:text-xs font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-1 sm:py-1.5 px-1.5 sm:px-2 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                data-product-id="{{ $relatedProduct->id }}"
                                            >
                                                {{ __('messages.add_to_bag') }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <!-- Customer Reviews Section -->
        <div class="bg-white rounded-lg shadow-sm border p-4 sm:p-6 my-6 sm:my-8">
            <h2 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6">Customer Reviews</h2>
            <!-- Rating Summary -->
            <div id="ratingSummary" class="mb-6 sm:mb-8 pb-4 sm:pb-6 border-b">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                    <!-- Overall Rating -->
                    <div class="flex items-center gap-4 sm:gap-6">
                        <div class="text-center">
                            <div class="text-4xl sm:text-5xl font-bold text-gray-800" id="averageRating">0.0</div>
                            <div class="flex justify-center my-2" id="averageStars">
                                <span class="text-yellow-400 text-xl sm:text-2xl">☆☆☆☆☆</span>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600"><span id="totalReviews">0</span> reviews</p>
                        </div>
                    </div>
                    <!-- Rating Distribution -->
                    <div class="space-y-1.5 sm:space-y-2">
                        <div class="flex items-center gap-2" data-star="5">
                            <span class="text-xs sm:text-sm w-6 sm:w-8">5★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 w-10 sm:w-12 text-right">0</span>
                        </div>
                        <div class="flex items-center gap-2" data-star="4">
                            <span class="text-xs sm:text-sm w-6 sm:w-8">4★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 w-10 sm:w-12 text-right">0</span>
                        </div>
                        <div class="flex items-center gap-2" data-star="3">
                            <span class="text-xs sm:text-sm w-6 sm:w-8">3★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 w-10 sm:w-12 text-right">0</span>
                        </div>
                        <div class="flex items-center gap-2" data-star="2">
                            <span class="text-xs sm:text-sm w-6 sm:w-8">2★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 w-10 sm:w-12 text-right">0</span>
                        </div>
                        <div class="flex items-center gap-2" data-star="1">
                            <span class="text-xs sm:text-sm w-6 sm:w-8">1★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs sm:text-sm text-gray-600 w-10 sm:w-12 text-right">0</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Filters and Sort -->
            <div class="flex flex-col sm:flex-row justify-between gap-3 sm:gap-4 mb-4 sm:mb-6">
                <div class="flex gap-1.5 sm:gap-2 flex-wrap">
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50 active" data-rating="all">
                        All Reviews
                    </button>
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50" data-rating="5">
                        5★
                    </button>
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50" data-rating="4">
                        4★
                    </button>
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50" data-rating="3">
                        3★
                    </button>
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50" data-rating="2">
                        2★
                    </button>
                    <button class="rating-filter-btn px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm hover:bg-gray-50" data-rating="1">
                        1★
                    </button>
                </div>
                <select id="sortReviews" class="px-3 sm:px-4 py-1.5 sm:py-2 border rounded-lg text-xs sm:text-sm">
                    <option value="recent">Most Recent</option>
                    <option value="helpful">Most Helpful</option>
                    <option value="rating_high">Highest Rating</option>
                    <option value="rating_low">Lowest Rating</option>
                </select>
            </div>
            <!-- Reviews List -->
            <div id="reviewsContainer" class="space-y-4 sm:space-y-6">
                <div class="text-center py-8 text-gray-500">
                    <p class="text-sm sm:text-base">Loading reviews...</p>
                </div>
            </div>
            <!-- Load More Button -->
            <div class="text-center mt-4 sm:mt-6">
                <button id="loadMoreReviews" class="px-4 sm:px-6 py-2 border border-gray-300 rounded-lg text-sm sm:text-base hover:bg-gray-50 hidden">
                    Load More Reviews
                </button>
            </div>
        </div>
    </div>
</div>
<!-- Size Guide Offcanvas -->
@if($product->measurement_image || $product->size_chart_image)
    <div id="sizeGuideOffcanvas" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" id="sizeGuideBackdrop"></div>
        <!-- Offcanvas Panel -->
        <div class="fixed {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} top-0 h-full w-full sm:w-96 md:w-[450px] bg-white shadow-2xl transform transition-transform duration-300 translate-x-full {{ app()->getLocale() == 'ar' ? '-translate-x-full' : 'translate-x-full' }}" id="sizeGuidePanel">
            <!-- Header -->
            <div class="flex items-center justify-between p-4 border-b {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <h3 class="text-lg sm:text-xl font-bold text-gray-800">
                    {{ __('messages.size_guide') }}
                    @if($product->size_type_name)
                        <span class="text-sm font-normal text-gray-500">({{ $product->size_type_name }})</span>
                    @endif
                </h3>
                <button type="button" id="closeSizeGuide" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <!-- Content -->
            <div class="overflow-y-auto h-[calc(100vh-73px)] p-4">
                @if($product->measurement_image)
                    <div class="mb-6">
                        <h4 class="text-base font-semibold text-gray-800 mb-3 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            {{ __('messages.how_to_measure') }}
                        </h4>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                            <img src="{{ asset('images/size_types/' . $product->measurement_image) }}" 
                                alt="{{ __('messages.measurement_guide') }}" 
                                class="w-full h-auto rounded cursor-pointer hover:opacity-90 transition"
                                onclick="openImageModal(this.src)">
                        </div>
                    </div>
                @endif
                @if($product->size_chart_image)
                    <div class="mb-6">
                        <h4 class="text-base font-semibold text-gray-800 mb-3 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
                            {{ __('messages.size_chart') }}
                        </h4>
                        <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                            <img src="{{ asset('images/size_types/' . $product->size_chart_image) }}" 
                                alt="{{ __('messages.size_chart') }}" 
                                class="w-full h-auto rounded cursor-pointer hover:opacity-90 transition"
                                onclick="openImageModal(this.src)">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
<style>
    .rating-filter-btn.active {
        background-color: #000;
        color: #fff;
        border-color: #000;
    }

    .helpful-btn.marked {
        color: #3B82F6;
        font-weight: 600;
    }

    .review-item {
        transition: all 0.3s ease;
    }

    .review-item:hover {
        background-color: #F9FAFB;
    }
    
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    @media (max-width: 640px) {
        #shareOptions {
            left: 0.75rem;
            right: 0.75rem;
            max-width: calc(100vw - 1.5rem);
        }
    }
    /* Return Policy Content - Collapsed State */
    .policy-content.collapsed {
        max-height: 120px; /* Approximately 3 lines */
        overflow: hidden;
        position: relative;
    }

    .policy-content.collapsed::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 40px;
        background: linear-gradient(to bottom, transparent, white);
    }

    .policy-content {
        transition: max-height 0.3s ease-in-out;
    }

    .policy-content:not(.collapsed) {
        max-height: none;
    }
</style>
@endsection
@section('scripts')
<script type="text/javascript">
let currentProductId = {{ $product->id ?? 0 }}; 
let currentPage = 1;
let currentRatingFilter = 'all';
let currentSort = 'recent';
$(document).ready(function(){

    // Copy coupon code
    $('.copy-coupon-btn').on('click', function(e){
        e.preventDefault();
        const code = $(this).data('code');
        const $btn = $(this);
        // Copy to clipboard
        navigator.clipboard.writeText(code).then(() => {
            // Show success feedback
            const originalHtml = $btn.html();
            $btn.html(`
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            `);
            // Show toast notification
            toastr.success('Coupon code copied!');
            // Reset button after 2 seconds
            setTimeout(() => {
                $btn.html(originalHtml);
            }, 2000);
        }).catch(err => {
            toastr.error('Failed to copy coupon code');
            console.error('Copy failed:', err);
        });
    });

    // Initialize sizes for default variant on page load
    initializeSizes();

    // ========================================
    // COLOR SELECTION HANDLER
    // ========================================
    $('.color-radio').on('change', function() {
        const $this = $(this);
        
        // ── Update Images ───────────────────────────────────────
        const baseVariantPath = '{{ asset("images/variants/") }}/';
        const mainImg = $this.data('main-image') || '';
        
        if (mainImg) {
            const fullMainSrc = baseVariantPath + mainImg.replace(/^\/+/, '');
            $('#mainImage').attr('src', fullMainSrc);
        }

        // ── Update Extra Images / Thumbnails ────────────────────
        const extraImages = $this.data('extra-images') || [];
        let thumbsHtml = '';
        
        // Add main image as first thumbnail
        if (mainImg) {
            thumbsHtml += `
                <img src="${baseVariantPath}${mainImg.replace(/^\/+/, '')}" 
                     data-main-image="true" 
                     alt="Product Image"
                     class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 object-cover rounded border-2 border-white cursor-pointer thumbnail active-thumbnail flex-shrink-0">
            `;
        }
        
        // Add extra images
        if (Array.isArray(extraImages)) {
            extraImages.forEach(img => {
                if (img && typeof img === 'string' && img.trim()) {
                    thumbsHtml += `
                        <img src="${baseVariantPath}${img.trim().replace(/^\/+/, '')}" 
                             alt="Product Image"
                             class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 object-cover rounded border border-white/60 hover:border-white transition-all duration-200 cursor-pointer thumbnail flex-shrink-0">
                    `;
                }
            });
        }
        
        // Replace all thumbnails
        const $thumbContainer = $('#mainImageContainer .absolute.bottom-3 .flex');
        if ($thumbContainer.length) {
            $thumbContainer.html(thumbsHtml);
        }

        // ── Update Price ────────────────────────────────────────
        const currency = '{{ $companyDetails->price_type }} ';
        const price = parseFloat($this.data('price')) || 0;
        const actual = parseFloat($this.data('actual-price')) || 0;

        $('#currentPrice').text(currency + price.toFixed(2).replace('.00', ''));

        if (actual > price) {
            const savings = actual - price;
            $('#savingsValue').text(savings.toFixed(2).replace('.00', ''));
            $('#actualPrice').text(currency + actual.toFixed(2).replace('.00', ''));
            $('#savingsAmount, #actualPrice').show();
        } else {
            $('#savingsAmount, #actualPrice').hide();
        }

        // ── Update Color Name ───────────────────────────────────
        $('#selectedColorName').text($this.data('color-name') || '—');

        // ── Update Sizes ────────────────────────────────────────
        updateSizesForVariant($this.data('variant-id'));
        
        // Reset size selection
        $('input[name="selected_size"]').prop('checked', false);
        $('#stockInfo').text('');
    });

    // ========================================
    // SIZE UPDATE FUNCTION
    // ========================================
    function updateSizesForVariant(variantId) {
        const $selectedRadio = $(`.color-radio[data-variant-id="${variantId}"]`);
        const sizes = $selectedRadio.data('sizes') || [];
        
        const $sizesWrapper = $('#sizesWrapper');
        $sizesWrapper.empty();

        if (!sizes || sizes.length === 0) {
            $sizesWrapper.html('<p class="text-sm text-gray-500">No sizes available for this color</p>');
            return;
        }

        // Build size buttons
        sizes.forEach(sizeObj => {
            const isOutOfStock = sizeObj.current_quantity <= 0;
            const buttonClass = isOutOfStock 
                ? 'bg-gray-100 text-gray-400 cursor-not-allowed line-through' 
                : 'border-gray-300 hover:border-gray-800 hover:bg-gray-800 hover:text-white cursor-pointer';
            
            const sizeHtml = `
                <label class="relative ${isOutOfStock ? 'cursor-not-allowed' : 'cursor-pointer'}">
                    <input 
                        type="radio" 
                        name="selected_size" 
                        value="${sizeObj.size}" 
                        data-stock="${sizeObj.current_quantity}"
                        data-size-id="${sizeObj.size_id}"
                        class="peer sr-only size-radio"
                        ${isOutOfStock ? 'disabled' : ''}
                    >
                    <div class="px-4 py-2 border ${buttonClass} rounded transition-all peer-checked:border-gray-800 peer-checked:bg-gray-800 peer-checked:text-white">
                        ${sizeObj.size}
                    </div>
                    ${isOutOfStock ? '<span class="absolute -top-1 -right-1 w-full h-full border-2 border-red-500 rounded opacity-30"></span>' : ''}
                </label>
            `;
            $sizesWrapper.append(sizeHtml);
        });

        // Bind size selection handler
        bindSizeSelection();
    }

    // ========================================
    // INITIALIZE SIZES ON PAGE LOAD
    // ========================================
    function initializeSizes() {
        const $defaultVariant = $('.color-radio:checked');
        if ($defaultVariant.length) {
            updateSizesForVariant($defaultVariant.data('variant-id'));
        }
    }

    // ========================================
    // SIZE SELECTION HANDLER
    // ========================================
    function bindSizeSelection() {
        $('.size-radio').off('change').on('change', function() {
            const stock = $(this).data('stock');
            const size = $(this).val();
            
            if (stock > 0) {
                $('#stockInfo').html(`
                    <span class="text-green-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        ${stock} items available
                    </span>
                `);
            } else {
                $('#stockInfo').html('<span class="text-red-600">Out of stock</span>');
            }
        });
    }

    // ========================================
    // SINGLE PINCODE INPUT FOR ALL OFFERS
    // ========================================
    
    // Only allow numbers in pincode input
    $('#globalPincodeInput').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Check pincode against all offers
    $('#checkAllOffersBtn').on('click', function() {
        checkPincodeForAllOffers();
    });

    // Allow checking pincode with Enter key
    $('#globalPincodeInput').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            checkPincodeForAllOffers();
        }
    });

    function checkPincodeForAllOffers() {
        const pincode       = $('#globalPincodeInput').val().trim();
        const $globalResult = $('#globalPincodeResult');
        // Clear previous results
        $globalResult.html('');
        $('.offer-status').addClass('hidden').html('');
        // Validate input
        if(!pincode){
            $globalResult.html(`
                <div class="flex items-center gap-1 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __('messages.please_enter_pincode') }}</span>
                </div>
            `);
            return;
        }
        if(!/^\d{6}$/.test(pincode)){
            $globalResult.html(`
                <div class="flex items-center gap-1 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __('messages.invalid_pincode') }}</span>
                </div>
            `);
            return;
        }
        // Check pincode against all offers
        let availableOffersCount   = 0;
        let unavailableOffersCount = 0;
        $('.offer-card').each(function(){
            const $offerCard = $(this);
            const pincodes   = $offerCard.data('pincodes');
            const $statusDiv = $offerCard.find('.offer-status');
            if(pincodes && pincodes.includes(pincode)){
                // Offer is available for this pincode
                availableOffersCount++;
                $offerCard.removeClass('opacity-50').addClass('ring-2 ring-green-500');
                $statusDiv.removeClass('hidden').html(`
                    <div class="flex items-center gap-1 text-green-600 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('messages.offer_available') }}</span>
                    </div>
                `);
            }else{
                // Offer is not available for this pincode
                unavailableOffersCount++;
                $offerCard.removeClass('ring-2 ring-green-500').addClass('opacity-50');
                $statusDiv.removeClass('hidden').html(`
                    <div class="flex items-center gap-1 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('messages.not_available') }}</span>
                    </div>
                `);
            }
        });
        // Display summary message
        if(availableOffersCount > 0){
            const plural = availableOffersCount > 1 ? 's' : '';
            $globalResult.html(`
                <div class="flex items-center gap-1 text-green-600 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>${availableOffersCount} offer${plural} available for pincode ${pincode}</span>
                </div>
            `);
        }else{
            $globalResult.html(`
                <div class="flex items-center gap-1 text-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>No offers available for pincode ${pincode}</span>
                </div>
            `);
        }
    }

    // Size Guide Offcanvas functionality
    const $sizeGuideOffcanvas = $('#sizeGuideOffcanvas');
    const $sizeGuidePanel     = $('#sizeGuidePanel');
    const $sizeGuideBackdrop  = $('#sizeGuideBackdrop');
    const $openSizeGuide      = $('#openSizeGuide');
    const $closeSizeGuide     = $('#closeSizeGuide');
    function openSizeGuide(){
        $sizeGuideOffcanvas.removeClass('hidden');
        // Trigger reflow
        $sizeGuidePanel[0].offsetHeight;
        // Add show class
        const isArabic = '{{ app()->getLocale() }}' === 'ar';
        if(isArabic){
            $sizeGuidePanel.removeClass('-translate-x-full');
        }else{
            $sizeGuidePanel.removeClass('translate-x-full');
        }
        // Prevent body scroll
        $('body').addClass('overflow-hidden');
    }

    function closeSizeGuide(){
        const isArabic = '{{ app()->getLocale() }}' === 'ar';
        if(isArabic){
            $sizeGuidePanel.addClass('-translate-x-full');
        }else{
            $sizeGuidePanel.addClass('translate-x-full');
        }
        // Allow body scroll
        $('body').removeClass('overflow-hidden');
        // Hide after transition
        setTimeout(() => {
            $sizeGuideOffcanvas.addClass('hidden');
        }, 300);
    }

    // Open size guide
    $openSizeGuide.on('click', function(e){
        e.preventDefault();
        e.stopPropagation();
        openSizeGuide();
    });

    // Close size guide
    $closeSizeGuide.on('click', function(e){
        e.preventDefault();
        closeSizeGuide();
    });

    // Close on backdrop click
    $sizeGuideBackdrop.on('click', function(){
        closeSizeGuide();
    });

    // Close with ESC key
    $(document).on('keydown', function(e){
        if(e.key === 'Escape' && !$sizeGuideOffcanvas.hasClass('hidden')){
            closeSizeGuide();
        }
    });

    // Enhanced image modal for size guide images
    window.openImageModal = function(src){
        const modal = $(`
            <div class="fixed inset-0 bg-black bg-opacity-90 z-[60] flex items-center justify-center p-4" id="imageZoomModal">
                <div class="relative max-w-5xl w-full">
                    <button class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75 transition z-10" onclick="$('#imageZoomModal').remove(); $('body').removeClass('overflow-hidden');">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <img src="${src}" class="max-w-full max-h-[90vh] object-contain mx-auto rounded-lg shadow-2xl" alt="{{ __('messages.size_guide') }}">
                </div>
            </div>
        `);
        // Close on backdrop click
        modal.on('click', function(e){
            if($(e.target).is(modal)){
                modal.remove();
                $('body').removeClass('overflow-hidden');
            }
        });
        
        $('body').append(modal).addClass('overflow-hidden');
    };

    loadProductReviews();

    // Rating filter buttons
    $('.rating-filter-btn').on('click', function() {
        $('.rating-filter-btn').removeClass('active');
        $(this).addClass('active');
        currentRatingFilter = $(this).data('rating');
        currentPage = 1;
        loadProductReviews();
    });

    // Sort dropdown
    $('#sortReviews').on('change', function() {
        currentSort = $(this).val();
        currentPage = 1;
        loadProductReviews();
    });

    // Load more reviews
    $('#loadMoreReviews').on('click', function() {
        currentPage++;
        loadProductReviews(true);
    });

    // Mark as helpful
    $(document).on('click', '.helpful-btn', function(){
        const reviewId = $(this).data('review-id');
        const button = $(this);
        $.ajax({
            url: "{{ url('reviews') }}/" + reviewId + "/helpful",
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    if (response.action === 'added') {
                        button.addClass('marked');
                        const count = parseInt(button.find('.helpful-count').text());
                        button.find('.helpful-count').text(count + 1);
                    } else {
                        button.removeClass('marked');
                        const count = parseInt(button.find('.helpful-count').text());
                        button.find('.helpful-count').text(count - 1);
                    }
                }
            }
        });
    });

    function loadProductReviews(append = false) {
        const params = {
            per_page: 10,
            sort_by: currentSort,
            page: currentPage
        };
        if (currentRatingFilter !== 'all') {
            params.rating_filter = currentRatingFilter;
        }
        $.ajax({
            url: "{{ url('reviews/product') }}/" + currentProductId,
            method: 'GET',
            data: params,
            success: function(response) {
                if (response.success) {
                    updateRatingSummary(response.statistics);
                    displayReviews(response.reviews, append);
                }
            },
            error: function() {
                $('#reviewsContainer').html('<p class="text-center text-red-500 text-sm sm:text-base">Error loading reviews</p>');
            }
        });
    }

    function updateRatingSummary(stats) {
        const avgRating = parseFloat(stats.average_rating || 0).toFixed(1);
        const totalReviews = stats.total_reviews || 0;
        $('#averageRating').text(avgRating);
        $('#totalReviews').text(totalReviews);
        // Update stars
        const fullStars = Math.floor(avgRating);
        const hasHalfStar = (avgRating % 1) >= 0.5;
        let starsHtml = '★'.repeat(fullStars);
        if (hasHalfStar) starsHtml += '⯨';
        starsHtml += '☆'.repeat(5 - Math.ceil(avgRating));
        $('#averageStars').html(`<span class="text-yellow-400 text-xl sm:text-2xl">${starsHtml}</span>`);
        // Update distribution
        [5, 4, 3, 2, 1].forEach(star => {
            const count = stats[`${['', 'one', 'two', 'three', 'four', 'five'][star]}_star`] || 0;
            const percentage = totalReviews > 0 ? (count / totalReviews * 100) : 0;
            
            const element = $(`[data-star="${star}"]`);
            element.find('.bg-yellow-400').css('width', percentage + '%');
            element.find('.text-right').text(count);
        });
    }

    function displayReviews(reviews, append = false) {
        const container = $('#reviewsContainer');
        if (!append) {
            container.empty();
        }
        if (reviews.data.length === 0 && !append) {
            container.html(`
                <div class="text-center py-12 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 sm:h-20 w-16 sm:w-20 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                    <p class="text-base sm:text-lg">No reviews yet</p>
                    <p class="text-xs sm:text-sm mt-2">Be the first to review this product!</p>
                </div>
            `);
            $('#loadMoreReviews').addClass('hidden');
            return;
        }
        reviews.data.forEach(review => {
            const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
            const userName = review.first_name ? `${review.first_name} ${review.last_name || ''}` : review.user_name;
            const verifiedBadge = review.is_verified_purchase ? 
                '<span class="ml-2 px-2 py-1 bg-green-100 text-green-700 text-xs rounded">Verified Purchase</span>' : '';
            let imagesHtml = '';
            if (review.images) {
                const images = JSON.parse(review.images);
                imagesHtml = '<div class="flex gap-2 mt-3 overflow-x-auto">';
                images.forEach(img => {
                    imagesHtml += `<img src="{{ asset('images/reviews') }}/${img}" alt="Review image" class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded cursor-pointer hover:opacity-75 flex-shrink-0" onclick="openImageModal(this.src)">`;
                });
                imagesHtml += '</div>';
            }

            const reviewHtml = `
                <div class="review-item border-b pb-4 sm:pb-6">
                    <div class="flex justify-between items-start mb-2 sm:mb-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-semibold text-sm sm:text-base text-gray-800">${userName}</span>
                                ${verifiedBadge}
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-yellow-400 text-sm sm:text-base">${stars}</span>
                                <span class="text-sm text-gray-500">${formatReviewDate(review.created_at)}</span>
                            </div>
                        </div>
                    </div>
                    
                    ${review.title ? `<h4 class="font-semibold text-gray-800 mb-2">${review.title}</h4>` : ''}
                    <p class="text-gray-700 mb-3">${review.review_text}</p>
                    
                    ${imagesHtml}
                    
                    ${review.admin_response ? `
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mt-4">
                            <p class="font-medium text-blue-800 mb-1">Response from Store</p>
                            <p class="text-gray-700 text-sm">${review.admin_response}</p>
                            <p class="text-xs text-gray-500 mt-2">${formatReviewDate(review.admin_response_date)}</p>
                        </div>
                    ` : ''}
                    
                    <div class="flex items-center gap-4 mt-4">
                        <button class="helpful-btn text-sm text-gray-600 hover:text-blue-600 flex items-center gap-1" data-review-id="${review.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                            </svg>
                            Helpful (<span class="helpful-count">${review.helpful_count}</span>)
                        </button>
                    </div>
                </div>
            `;
            
            container.append(reviewHtml);
        });
        // Show/hide load more button
        if (reviews.current_page < reviews.last_page) {
            $('#loadMoreReviews').removeClass('hidden');
        } else {
            $('#loadMoreReviews').addClass('hidden');
        }
    }

    function formatReviewDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffTime = Math.abs(now - date);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if (diffDays === 0) return 'Today';
        if (diffDays === 1) return 'Yesterday';
        if (diffDays < 7) return `${diffDays} days ago`;
        if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
        
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function openImageModal(src) {
        // Create a simple image modal
        const modal = $(`
            <div class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" onclick="this.remove()">
                <img src="${src}" class="max-w-full max-h-full object-contain">
            </div>
        `);
        $('body').append(modal);
    }

    // Size selection function
    function selectSize(input){
        // Get all size options for the current product
        let $sizes = $(input).closest('.relative').find('.size-option');
        // Reset the selected state for all sizes
        $sizes.removeClass('bg-green-600 text-white');
        // Mark the selected size
        $(input).closest('label').addClass('bg-green-600 text-white');
    }

    // Bind size selection to radio inputs
    $('.size-input').on('click', function(){
        selectSize(this);
    });

    // Modal elements
    const $modal          = $('#zoomModal');
    const $closeBtn       = $('#closeZoom');
    const $mobileCloseBtn = $('#mobileCloseZoom');
    const $nextBtn        = $('#nextImage');
    const $prevBtn        = $('#prevImage');
    const $zoomedImage    = $('#zoomedImage');
    const $modalContent   = $modal.find('.relative');

    // Close modal function
    function closeModal(){
        $modal.addClass('opacity-0');
        setTimeout(() => {
            $modal.removeClass('flex').addClass('hidden').removeClass('opacity-0');
        }, 300);
    }

    // Close modal on button clicks
    $closeBtn.on('click', function(e){
        e.stopPropagation();
        closeModal();
    });

    $mobileCloseBtn.on('click', function(e){
        e.stopPropagation();
        closeModal();
    });

    // Prevent modal content clicks from closing
    $modalContent.on('click', function(e) {
        e.stopPropagation();
    });

    // Close modal on backdrop click
    $modal.on('click', function(e){
        if($(e.target).is($modal)){
            closeModal();
        }
    });

    // Close modal with ESC key
    $(document).on('keydown', function(e){
        if(e.key === 'Escape' && !$modal.hasClass('hidden')){
            closeModal();
        }
    });

    // Prevent image dragging
    $zoomedImage.on('dragstart', function(e){
        e.preventDefault();
    });

    // Touch swipe handling
    let touchstartX = 0;
    let touchendX   = 0;
    let isSwiping   = false;

    $modal.on('touchstart', function(e){
        touchstartX = e.originalEvent.changedTouches[0].screenX;
        isSwiping   = true;
    });

    $modal.on('touchend', function(e){
        if (!isSwiping) return;
        touchendX = e.originalEvent.changedTouches[0].screenX;
        handleSwipe();
        isSwiping = false;
    });

    $modal.on('touchcancel', function(){
        isSwiping = false;
    });

    function handleSwipe(){
        if(touchendX < touchstartX - 50){
            // Swipe left - next image
            $nextBtn.trigger('click');
        }
        if(touchendX > touchstartX + 50){
            // Swipe right - previous image
            $prevBtn.trigger('click');
        }
    }

    // Thumbnail functionality
    const $mainImage  = $('#mainImage');
    const $thumbnails = $('.thumbnail');
    $thumbnails.on('click', function() {
        // Update main image src
        $mainImage.attr('src', $(this).attr('src'));
        // Update active state
        $thumbnails.removeClass('active-thumbnail border-2 border-white').addClass('border border-white/60');
        $(this).addClass('active-thumbnail border-2 border-white').removeClass('border border-white/60');
    });

    // Set initial active state on the first thumbnail
    const $mainThumbnail = $('[data-main-image="true"]');
    if($mainThumbnail.length){
        $mainThumbnail.addClass('active-thumbnail border-2 border-white').removeClass('border border-white/60');
    }

    // ========================================
    // ADD TO CART FUNCTION
    // ========================================
    function addToCart(productId, selectedSize, variantId) {
        const cartUrl = $('meta[name="cart-url"]').attr('content');
        
        $.ajax({
            url: cartUrl,
            type: 'POST',
            data: { 
                productId: productId, 
                selectedSize: selectedSize,
                variantId: variantId
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    toastr.success('Product added to cart successfully!');
                    
                    // Update cart badge
                    if (response.cartlistcount !== undefined) {
                        updateCartBadge(response.cartlistcount);
                    }
                } else {
                    toastr.error(response.message || 'Failed to add to cart');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                toastr.error('Error adding to cart');
            }
        });
    }

    // Bind add to cart
    $('#add-to-cart-btn').on('click', function() {
        const $selectedSize = $('input[name="selected_size"]:checked');
        const $selectedColor = $('.color-radio:checked');
        if (!$selectedColor.length) {
            toastr.error('Please select a color');
            return;
        }
        if (!$selectedSize.length) {
            toastr.error('Please select a size');
            return;
        }
        const productId = {{ $product->id ?? 0 }};
        const variantId = $selectedColor.data('variant-id');
        const size = $selectedSize.val();
        const stock = $selectedSize.data('stock');
        if (stock <= 0) {
            toastr.error('Selected size is out of stock');
            return;
        }
        // Call add to cart function
        addToCart(productId, size, variantId);
    });

    // ========================================
    // UPDATE WHATSAPP LINK
    // ========================================
    $('.color-radio, .size-radio').on('change', function() {
        updateWhatsAppLink();
    });

    function updateWhatsAppLink() {
        const $selectedColor = $('.color-radio:checked');
        const $selectedSize = $('input[name="selected_size"]:checked');
        
        if ($selectedColor.length && $selectedSize.length) {
            const productName = '{{ $product->products }}';
            const colorName = $selectedColor.data('color-name');
            const size = $selectedSize.val();
            const productUrl = window.location.href;
            const whatsappNumber = '{{ preg_replace("/[^0-9]/", "", $companyDetails->whatsappLink ?? "6383075799") }}';
            
            const message = `Hi, I am interested in your product - ${productName} - Size: ${size}, Color: ${colorName} ${productUrl}`;
            const whatsappLink = `https://api.whatsapp.com/send?phone=${whatsappNumber}&text=${encodeURIComponent(message)}`;
            
            $('#whatsappLink').attr('href', whatsappLink);
        }
    }

    // ========================================
    // THUMBNAIL CLICK HANDLER
    // ========================================
    $(document).on('click', '.thumbnail', function() {
        const newSrc = $(this).attr('src');
        $('#mainImage').attr('src', newSrc);
        
        // Update active state
        $('.thumbnail').removeClass('active-thumbnail border-2 border-white').addClass('border border-white/60');
        $(this).addClass('active-thumbnail border-2 border-white').removeClass('border border-white/60');
    });
    
    // Attach click handler for combo buttons
    $('.add-combo-to-cart-btn').on('click', function(){
        const comboId = $(this).data('combo-id');
        addComboToCart(comboId);
    });

    // Share button functionality
    const $shareButton       = $('#shareButton');
    const $shareOptions      = $('#shareOptions');
    const $closeShareOptions = $('#closeShareOptions');
    const $copyLink          = $('#copyLink');
    const $copyConfirmation  = $('#copyConfirmation');
    $shareButton.on('click', function(e){
        e.stopPropagation();
        $shareOptions.toggleClass('hidden');
        if(!$shareOptions.hasClass('hidden')){
            $shareOptions.removeClass('scale-95 opacity-0').addClass('scale-100 opacity-100');
        }
    });

    $closeShareOptions.on('click', function(){
        $shareOptions.addClass('scale-95 opacity-0');
        setTimeout(() => {
            $shareOptions.addClass('hidden');
        }, 200);
    });

    $(document).on('click', function(e){
        if(!$shareOptions.is(e.target) && !$shareOptions.has(e.target).length && !$(e.target).is($shareButton)){
            $shareOptions.addClass('scale-95 opacity-0');
            setTimeout(() => {
                $shareOptions.addClass('hidden');
            }, 200);
        }
    });

    $copyLink.on('click', function(){
        navigator.clipboard.writeText(window.location.href).then(() => {
            $copyConfirmation.removeClass('hidden');
            setTimeout(() => {
                $copyConfirmation.addClass('hidden');
            }, 2000);
        });
    });

// Image modal functionality
let imageList = [];
let currentIndex = 0;
const $currentIndexDisplay = $('#currentIndex');
const $totalImagesDisplay  = $('#totalImages');

// Function to rebuild image list from current thumbnails
function rebuildImageList() {
    imageList = [];
    $('.thumbnail').each(function() {
        const src = $(this).attr('src');
        if (src && src.trim() !== "") {
            imageList.push(src);
        }
    });
}

// Initialize image list
rebuildImageList();

function updateZoomImage(index){
    if (imageList.length === 0) return;
    $zoomedImage.attr('src', imageList[index]);
    $currentIndexDisplay.text(index + 1);
    $totalImagesDisplay.text(imageList.length);
}

$mainImage.on('click', function(){
    // Rebuild image list to get current variant's images
    rebuildImageList();
    
    const clickedSrc = $(this).attr('src');
    currentIndex = imageList.indexOf(clickedSrc);
    if (currentIndex === -1) currentIndex = 0;
    updateZoomImage(currentIndex);
    $modal.removeClass('hidden').addClass('flex');
});

$prevBtn.on('click', function(e){
    e.stopPropagation();
    if (imageList.length === 0) return;
    currentIndex = (currentIndex - 1 + imageList.length) % imageList.length;
    updateZoomImage(currentIndex);
});

$nextBtn.on('click', function(e){
    e.stopPropagation();
    if (imageList.length === 0) return;
    currentIndex = (currentIndex + 1) % imageList.length;
    updateZoomImage(currentIndex);
});
});

// ==============================================
// Add Combo to Cart
// ==============================================
function addComboToCart(comboId) {
    $.ajax({
        url: "{{ route('combo.addToCart') }}",
        type: 'POST',
        data: { 
            comboId: comboId 
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function(response){
            console.log('Add combo response:', response);
            if(response.success){
                toastr.success(response.message || 'Combo added to cart successfully!');
                
                // Update the button to "Go to Cart"
                const $btn = $(`.add-combo-to-cart-btn[data-combo-id="${comboId}"]`);
                $btn.text("Go to Cart")
                    .removeClass('add-combo-to-cart-btn bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900')
                    .addClass('go-to-combo-cart bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900')
                    .off('click')
                    .on('click', function(){
                        window.location.href = "{{ route('cart') }}";
                    });
                
                // Update cart badge count
                if(response.cartlistcount !== undefined){
                    updateCartBadge(response.cartlistcount);
                }
                
                // Update cart totals if on cart page
                if(response.subtotal !== undefined){
                    $('.cart-subtotal').text(response.subtotal);
                    $('.cart-discount').text(response.discount);
                    $('.cart-total').text(response.total);
                }
            }else{
                toastr.error(response.message || 'An error occurred');
            }
        },
        error: function(xhr, status, error){
            console.error('Error:', error);
            toastr.error("Error adding combo to cart");
        }
    });
}

// ==============================================
// Remove Combo from Cart
// ==============================================
function removeComboFromCart(comboId) {
    if(!confirm("Are you sure you want to remove this combo?")){
        return;
    }
    $.ajax({
        url: "{{ route('combo.removeFromCart') }}",
        type: 'POST',
        data: { 
            comboId: comboId 
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        dataType: 'json',
        success: function(response){
            if(response.success){
                toastr.success(response.message || 'Combo removed successfully!');
                
                // Remove combo item from DOM
                $(`#combo-item-${comboId}`).fadeOut(300, function(){
                    $(this).remove();
                    
                    // Check if cart is empty
                    if($('.cart-item').length === 0){
                        location.reload();
                    }
                });
                
                // Update cart badge count
                if(response.cartlistcount !== undefined){
                    updateCartBadge(response.cartlistcount);
                }
                
                // Update totals
                if(response.subtotal !== undefined){
                    $('.cart-subtotal').text(response.subtotal);
                    $('.cart-discount').text(response.discount);
                    $('.cart-total').text(response.total);
                }
            }else{
                toastr.error(response.message || 'An error occurred');
            }
        },
        error: function(xhr, status, error){
            console.error('Error:', error);
            toastr.error("Error removing combo");
        }
    });
}

// ========================================
// UPDATE CART BADGE
// ========================================
function updateCartBadge(count) {
    const $cartBadges = $('a[href*="cart"] span.bg-green-500');
    
    if (count > 0) {
        $cartBadges.each(function() {
            $(this).text(count).show();
        });
        
        // Create badge if doesn't exist
        $('a[href*="cart"]').each(function() {
            if ($(this).find('span.bg-green-500').length === 0) {
                $(this).css('position', 'relative').append(`
                    <span class="absolute top-[-4px] right-[-4px] bg-green-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center" style="font-size: 10px;">
                        ${count}
                    </span>
                `);
            }
        });
    } else {
        $cartBadges.hide();
    }
}

function toggleReturnPolicy() {
    const content = document.getElementById('returnPolicyContent');
    const text = document.getElementById('togglePolicyText');
    const icon = document.getElementById('togglePolicyIcon');
    const isCollapsed = content.classList.contains('collapsed');
    if (isCollapsed) {
        // Expand
        content.classList.remove('collapsed');
        text.textContent = '{{ __('messages.show_less') }}';
        icon.style.transform = 'rotate(180deg)';
    } else {
        // Collapse
        content.classList.add('collapsed');
        text.textContent = '{{ __('messages.show_more') }}';
        icon.style.transform = 'rotate(0deg)';
        // Smooth scroll to policy section
        content.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'nearest' 
        });
    }
}

function toggleProductDescription(){
    const lines       = document.querySelectorAll('.description-line');
    const btn         = document.getElementById('toggleDescriptionBtn');
    const text        = document.getElementById('toggleDescriptionText');
    const icon        = document.getElementById('toggleDescriptionIcon');
    const hiddenLines = Array.from(lines).filter(line => line.classList.contains('hidden'));
    const isExpanded  = hiddenLines.length === 0;
    if(isExpanded){
        // Collapse - hide lines beyond initial count
        lines.forEach((line, index) => {
            if (index >= {{ $initialLinesToShow }}) {
                line.classList.add('hidden');
            }
        });
        text.textContent = '{{ __('messages.show_more') }}';
        icon.style.transform = 'rotate(0deg)';
        // Smooth scroll to description
        document.getElementById('productDescription').scrollIntoView({ 
            behavior: 'smooth', 
            block: 'nearest' 
        });
    }else{
        // Expand - show all lines
        lines.forEach(line => {
            line.classList.remove('hidden');
        });
        text.textContent = '{{ __('messages.show_less') }}';
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>

<style>
/* Smooth transition for description lines */
.description-line {
    transition: all 0.3s ease-in-out;
}

/* Optional: Add fade effect */
.description-line.hidden {
    opacity: 0;
    max-height: 0;
    overflow: hidden;
    margin: 0 !important;
    padding: 0 !important;
}

.description-line:not(.hidden) {
    opacity: 1;
    max-height: 500px; /* Adjust as needed */
}

.coupon-scroll::-webkit-scrollbar,
.pincode-scroll::-webkit-scrollbar {
    width: 6px;
}

.coupon-scroll::-webkit-scrollbar-track,
.pincode-scroll::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.coupon-scroll::-webkit-scrollbar-thumb,
.pincode-scroll::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}

.coupon-scroll::-webkit-scrollbar-thumb:hover,
.pincode-scroll::-webkit-scrollbar-thumb:hover {
    background: #555;
}

/* Firefox scrollbar styling */
.coupon-scroll,
.pincode-scroll {
    scrollbar-width: thin;
    scrollbar-color: #888 #f1f1f1;
}

</style>

@endsection