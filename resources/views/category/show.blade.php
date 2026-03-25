@extends('layouts.app')
@section('content')
<div class="px-4 sm:px-6 lg:px-20 {{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}">
    <div class="container mx-auto mt-14 sm:mt-10 md:mt-12 lg:mt-16 xl:mt-10">
        <!-- Breadcrumb Navigation -->
        <nav class="flex overflow-x-auto {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3 whitespace-nowrap {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="text-xs sm:text-sm text-gray-500 hover:text-gray-700">{{ __('messages.home') }}</a>
                </li>
                <li>
                    <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <svg class="w-3 h-3 text-gray-400 mx-1 {{ app()->getLocale() == 'ar' ? 'transform rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                        <span class="text-xs sm:text-sm text-gray-500 ml-1 md:ml-2 {{ app()->getLocale() == 'ar' ? 'mr-1 md:mr-2 ml-0' : '' }}">{{ $category->category }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        <!-- Main Content -->
        <div class="container mx-auto">
            <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 py-4 sm:py-5">
                <!-- Filter Button (Mobile Only) -->
                <div class="lg:hidden mb-4">
                    <button id="mobile-filter-btn" class="w-full flex items-center justify-center gap-2 border rounded-md px-4 py-2 bg-gray-50 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ app()->getLocale() == 'ar' ? 'transform scale-x-[-1]' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>{{ __('messages.filters') }}</span>
                    </button>
                </div>
                <!-- Sidebar Filters (Hidden on Mobile) -->
                <div id="filters-sidebar" class="hidden lg:block w-64 flex-shrink-0">
                    <div class="sticky top-4">
                        <div class="border-b pb-4 mb-4">
                            <h3 class="font-bold text-lg mb-4">{{ __('messages.filters') }}</h3>
                        </div>
                        <!-- Price Filter -->
                        <div class="price-slider-container">
                            <h4 class="font-bold text-base mb-4">{{ __('messages.price') }}</h4>
                            <div class="price-labels mb-2 flex justify-between text-sm text-gray-500 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <span id="min-price-label">{{ $companyDetails->price_type }}0</span>
                                <span id="max-price-label">{{ $companyDetails->price_type }}5000</span>
                            </div>
                            <div class="price-slider mb-4">
                                <div id="price-range" class="price-range"></div>
                                <div id="min-price-handle" class="price-handle"></div>
                                <div id="max-price-handle" class="price-handle"></div>
                            </div>
                            <div class="price-inputs flex gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                <input type="number" id="min-price" class="price-input w-full border border-gray-300 rounded px-2 py-1 text-sm {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}" value="0" min="0" max="4999" />
                                <input type="number" id="max-price" class="price-input w-full border border-gray-300 rounded px-2 py-1 text-sm {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}" value="5000" min="0" max="5000" />
                            </div>
                        </div>
                        <!-- Subcategories Filter -->
                        <div class="mb-6 mt-6">
                            <h4 class="font-bold text-base mb-4">{{ __('messages.subcategories') }}</h4>
                            <div class="space-y-2">
                                @foreach($subCategory as $subcategory)
                                <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                    <input type="checkbox" id="sub-{{ $subcategory->id }}" name="subcategories[]" class="subcategory-checkbox h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" value="{{ $subcategory->id }}">
                                    <label for="sub-{{ $subcategory->id }}" class="ml-2 text-sm text-gray-700 {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ $subcategory->subCategory }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-1 sm:mt-0 md:mt-4 lg:mt-6">
                    <!-- Subcategory Navigation -->
                    <div class="overflow-x-auto pb-4 mb-6">
                        <div class="flex gap-4 md:gap-6 snap-x snap-mandatory {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            @foreach($subCategory as $subcategory)
                            <a href="{{ route('subcategory.specific', [$category->slug, $subcategory->slug]) }}"
                               class="flex flex-col items-center flex-shrink-0 w-20 md:w-24 snap-start">
                                <div class="w-16 h-16 md:w-20 md:h-20 rounded-full overflow-hidden mb-2 border border-gray-200">
                                    <img src="{{ asset('images/subCategory/' . $subcategory->image) }}"
                                         alt="{{ $subcategory->subCategory }}"
                                         class="w-full h-full object-cover">
                                </div>
                                <span class="text-xs md:text-sm text-center">{{ $subcategory->subCategory }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    <!-- Product Listing Header -->
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <h2 class="text-xl sm:text-2xl font-bold">{{ $category->category }}</h2>
                        <div class="hidden sm:block w-full sm:w-40">
                            <select id="sort-options" class="w-full border rounded px-3 py-2 text-sm {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                                <option value="1">{{ __('messages.newest') }}</option>
                                <option value="2">{{ __('messages.price_low_to_high') }}</option>
                                <option value="3">{{ __('messages.price_high_to_low') }}</option>
                            </select>
                        </div>
                    </div>
                    <!-- Product Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6">
                        @foreach($products as $product)
                            <div class="flex-shrink-0 sm:w-auto group">
                                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition snap-start">
                                    <a href="{{ route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->product_slug]) }}" class="block">
                                        <div class="relative aspect-[3/4]">
                                            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->products }}" class="w-full h-full object-cover">
                                            <!-- Wishlist Button -->
                                            <button
                                                type="button"
                                                class="stop-link wishlist-btn absolute top-2 {{ app()->getLocale() == 'ar' ? 'left-2' : 'right-2' }} w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-gray-50 transition"
                                                data-product-id="{{ $product->id }}"
                                                aria-label="{{ in_array($product->id, session('wishlist_product_ids', [])) ? __('messages.remove_from_wishlist') : __('messages.add_to_wishlist') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ in_array($product->id, session('wishlist_product_ids', [])) ? 'text-red-500 fill-current' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                </svg>
                                            </button>
                                            @if($product->actualPrice && $product->actualPrice > $product->price)
                                                <div class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0 rounded-tl-md' : 'left-0 rounded-tr-md' }} bg-red-100 text-red-600 text-xs font-bold px-2 py-1">
                                                    {{ __('messages.save') }} {{ $companyDetails->price_type }} {{ $product->actualPrice - $product->price }}
                                                </div>
                                            @endif
                                            <!-- Size Options -->
                                            @if(!in_array($product->id, session('cart_product_ids', [])) && $product->sizes)
                                                <div class="absolute bottom-0 left-0 right-0 px-2 py-1 bg-black bg-opacity-50 hidden group-hover:flex items-center justify-center space-x-1 overflow-x-auto scrollbar-hide {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                                    @foreach(explode(',', $product->sizes) as $size)
                                                        <label class="text-white text-xs bg-gray-800 bg-opacity-80 px-2 py-0.5 rounded whitespace-nowrap cursor-pointer size-option {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}">
                                                            <input
                                                                type="radio"
                                                                id="size_{{ $product->id }}_{{ $size }}"
                                                                name="size_{{ $product->id }}"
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
                                    <div class="p-3 md:p-4">
                                        <h2 class="text-xs md:text-sm font-medium text-gray-800 mb-2 line-clamp-2 h-8 md:h-10 {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                                            {{ $product->products }}
                                        </h2>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mb-3 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                            <span class="font-bold text-gray-800 text-sm md:text-base">{{ $companyDetails->price_type }} {{ $product->price }}</span>
                                            @if($product->actualPrice && $product->actualPrice > $product->price)
                                                <span class="text-gray-400 line-through text-xs md:text-sm">{{ $companyDetails->price_type }} {{ $product->actualPrice }}</span>
                                                @php
                                                    $discountPercentage = round((($product->actualPrice - $product->price) / $product->actualPrice) * 100);
                                                @endphp
                                                <span class="text-green-600 font-bold text-xs md:text-sm whitespace-nowrap">{{ $discountPercentage }} {{ __('messages.percent_off') }}</span>
                                            @endif
                                        </div>
                                        <!-- Button Row -->
                                        <div class="flex space-x-2 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                            @if($companyDetails->displayWhatsapp === 'Yes')
                                                @php
                                                    $productUrl = route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->product_slug]);
                                                    $productName = $product->products;
                                                    $productSize = explode(',', $product->sizes ?? '')[0] ?? 'N/A';
                                                    $productColor = $product->color ?? 'N/A';
                                                    $whatsappMessage = "Hi, I am interested in your product - {$productName} - {$productSize}, {$productColor} {$productUrl}";
                                                    $whatsappNumber = $companyDetails->whatsappLink ?? '6383075799';
                                                    $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                                                    $whatsappShareLink = 'https://api.whatsapp.com/send?phone=' . $whatsappNumber . '&text=' . urlencode($whatsappMessage);
                                                @endphp
                                                <a href="{{ $whatsappShareLink }}"
                                                class="w-8 h-8 flex items-center justify-center hover:bg-green-100 transition rounded-md {{ $whatsappShareLink === '#' ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                target="_blank">
                                                    <img src="{{ asset('images/common/whatsapp.svg') }}" alt="WhatsApp" class="h-5 w-5" />
                                                </a>
                                            @endif
                                            <!-- Add to Bag/Go to Cart Button -->
                                            @if(in_array($product->id, session('cart_product_ids', [])))
                                                <button
                                                    onclick="window.location='{{ route('cart') }}'"
                                                    class="stop-link flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300">
                                                    {{ __('messages.go_to_cart') }}
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    class="stop-link add-to-bag-btn flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                    data-product-id="{{ $product->id }}"  data-default-variant-id="{{ $product->variant_id ?? '' }}">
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
            </div>
        </div>
        <!-- Mobile Filter Bottom Sheet (Hidden by default) -->
        <div id="mobile-filter-panel" class="fixed inset-x-0 bottom-0 z-50 bg-white shadow-lg rounded-t-xl transform transition-transform duration-300 translate-y-full lg:hidden">
            <div class="flex justify-between items-center p-4 border-b {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <h3 class="font-bold text-lg">{{ __('messages.filters_sort') }}</h3>
                <button id="close-filter-panel" class="text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 {{ app()->getLocale() == 'ar' ? 'transform scale-x-[-1]' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-4 overflow-y-auto max-h-[70vh] {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}">
                <!-- Sort Options -->
                <div class="mb-6">
                    <h4 class="font-bold text-base mb-3">{{ __('messages.sort_by') }}</h4>
                    <div class="space-y-2">
                        <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <input type="radio" id="sort-newest" name="mobile-sort" value="1" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500" checked>
                            <label for="sort-newest" class="ml-2 text-sm text-gray-700 {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ __('messages.newest') }}</label>
                        </div>
                        <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <input type="radio" id="sort-price-asc" name="mobile-sort" value="2" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <label for="sort-price-asc" class="ml-2 text-sm text-gray-700 {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ __('messages.price_low_to_high') }}</label>
                        </div>
                        <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <input type="radio" id="sort-price-desc" name="mobile-sort" value="3" class="h-4 w-4 border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <label for="sort-price-desc" class="ml-2 text-sm text-gray-700 {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ __('messages.price_high_to_low') }}</label>
                        </div>
                    </div>
                </div>
                <!-- Subcategories Filter -->
                <div class="mb-6">
                    <h4 class="font-bold text-base mb-3">{{ __('messages.subcategories') }}</h4>
                    <div class="space-y-2">
                        @foreach($subCategory as $subcategory)
                        <div class="flex items-center {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <input type="checkbox" id="mobile-sub-{{ $subcategory->id }}" name="subcategories[]" class="subcategory-checkbox h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" value="{{ $subcategory->id }}">
                            <label for="mobile-sub-{{ $subcategory->id }}" class="ml-2 text-sm text-gray-700 {{ app()->getLocale() == 'ar' ? 'mr-2 ml-0' : '' }}">{{ $subcategory->subCategory }}</label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- Price Filter -->
                <div class="price-slider-container mb-6">
                    <h4 class="font-bold text-base mb-3">{{ __('messages.price_range') }}</h4>
                    <div class="price-labels flex justify-between {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <span id="mobile-min-price-label">{{ $companyDetails->price_type }}0</span>
                        <span id="mobile-max-price-label">{{ $companyDetails->price_type }}5000</span>
                    </div>
                    <div class="price-slider">
                        <div id="mobile-price-range" class="price-range"></div>
                        <div id="mobile-min-price-handle" class="price-handle"></div>
                        <div id="mobile-max-price-handle" class="price-handle"></div>
                    </div>
                    <div class="price-inputs flex gap-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                        <input type="number" id="mobile-min-price" class="price-input w-full {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}" value="0" min="0" max="4999" />
                        <input type="number" id="mobile-max-price" class="price-input w-full {{ app()->getLocale() == 'ar' ? 'text-right' : '' }}" value="5000" min="0" max="5000" />
                    </div>
                </div>
            </div>
            <!-- Apply Filters Button -->
            <div class="p-4 border-t sticky bottom-0 bg-white">
                <button id="apply-mobile-filters" class="w-full bg-gray-800 text-white font-bold py-3 px-4 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    {{ __('messages.apply_filters') }}
                </button>
            </div>
        </div>
        <!-- Mobile filter backdrop -->
        <div id="mobile-filter-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const price_type = "{{ $companyDetails->price_type }}";
    const displayWhatsapp = "{{ $companyDetails->displayWhatsapp === 'Yes' ? 'true' : 'false' }}";
    const locale = "{{ app()->getLocale() }}";
    function selectSize(input) {
        let sizes = input.closest('.relative').querySelectorAll('.size-option');
        sizes.forEach(function(size) {
            size.classList.remove('bg-green-600', 'text-white');
        });
        input.closest('label').classList.add('bg-green-600', 'text-white');
    }

    function filterCall(minPrice, maxPrice, sort, subCategory) {
        const categoryId = "{{ $categoryId }}";
        sort = sort || document.querySelector('input[name="mobile-sort"]:checked')?.value || '1';
        $.ajax({
            url: '{{ route('filter.products') }}',
            type: 'GET',
            data: {
                min_price: minPrice,
                max_price: maxPrice,
                categoryId: categoryId,
                sort: sort,
                subCategory: subCategory
            },
            success: function(response) {
                if (response.success && Array.isArray(response.products)) {
                    const productGrid = document.querySelector('.grid');
                    let productCardsHtml = '';
                    if (response.products.length > 0) {
                        response.products.forEach(function(product) {
                            let discountPercentage = '';
                            let discountElement = '';
                            let saveElement = '';
                            if (product.actualPrice && product.actualPrice > product.price) {
                                discountPercentage = Math.round(((product.actualPrice - product.price) / product.actualPrice) * 100);
                                discountElement = `
                                    <span class="text-gray-400 line-through text-xs md:text-sm">${price_type} ${product.actualPrice}</span>
                                    <span class="text-green-600 font-bold text-xs md:text-sm">${discountPercentage}% ${translations.percent_off}</span>
                                `;
                                saveElement = `
                                    <div class="absolute bottom-0 ${locale === 'ar' ? 'right-0 rounded-tl-md' : 'left-0 rounded-tr-md'} bg-red-100 text-red-600 text-xs font-bold px-2 py-1">
                                        ${translations.save} ${price_type} ${product.actualPrice - product.price}
                                    </div>
                                `;
                            }
                            const isInWishlist = response.wishlistProductIds.includes(String(product.id));
                            const isInCart = response.cartProductIds.includes(String(product.id));
                            const productCard = `
                                <div class="flex-shrink-0 sm:w-auto">
                                    <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition snap-start">
                                        <a href="${window.assetPaths.baseUrl}/${product.category_slug}/${product.subcategory_slug}/${product.product_slug}" class="block">
                                            <div class="relative aspect-[3/4]">
                                                <img src="${window.assetPaths.searchImages}/${product.image}" alt="${product.products}" class="w-full h-full object-cover" loading="lazy">
                                                <button
                                                    type="button"
                                                    class="stop-link wishlist-btn absolute top-2 ${locale === 'ar' ? 'left-2' : 'right-2'} w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-gray-50 transition"
                                                    data-product-id="${product.id}"
                                                    aria-label="${isInWishlist ? translations.remove_from_wishlist : translations.add_to_wishlist}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ${isInWishlist ? 'text-red-500 fill-current' : 'text-gray-400'}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                </button>
                                                ${saveElement}
                                                ${!isInCart ? `
                                                <div class="absolute bottom-0 left-0 right-0 px-2 py-1 bg-black bg-opacity-50 hidden group-hover:flex items-center justify-center space-x-1 overflow-x-auto scrollbar-hide ${locale === 'ar' ? 'space-x-reverse' : ''}">
                                                    ${product.size ? product.size.split(',').map(size => `
                                                        <label class="text-white text-xs bg-gray-800 bg-opacity-80 px-2 py-0.5 rounded whitespace-nowrap cursor-pointer size-option ${locale === 'ar' ? 'ml-1' : 'mr-1'}" data-product-id="${product.id}">
                                                            <input
                                                                type="radio"
                                                                name="size_${product.id}"
                                                                value="${size}"
                                                                class="sr-only size-input"
                                                                onclick="selectSize(this)">
                                                            ${size}
                                                        </label>
                                                    `).join('') : ''}
                                                </div>` : ''}
                                            </div>
                                        </a>
                                         <div class="p-3 md:p-4">
                                            <h2 class="text-xs md:text-sm font-medium text-gray-800 mb-2 line-clamp-2 h-8 md:h-10 ${locale === 'ar' ? 'text-right' : ''}">
                                                ${product.products}
                                            </h2>
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 mb-3 ${locale === 'ar' ? 'flex-row-reverse' : ''}">
                                                <span class="font-bold text-gray-800 text-sm md:text-base">${price_type} ${product.price}</span>
                                                ${discountElement}
                                            </div>
                                            <div class="flex space-x-2 ${locale === 'ar' ? 'space-x-reverse' : ''}">
                                                ${displayWhatsapp === 'true' ? `
                                                    <a href="https://api.whatsapp.com/send?phone=${encodeURIComponent('{{ $companyDetails->whatsappLink ?? '6381455279' }}')}&text=${encodeURIComponent(`Hi, I am interested in your product - ${product.products} - ${product.size ? product.size.split(',')[0] : ''}, ${product.color || 'N/A'} ${window.assetPaths.baseUrl}/${product.category_slug}/${product.subcategory_slug}/${product.slug}`)}"
                                                       class="w-8 h-8 flex items-center justify-center hover:bg-green-100 transition rounded-md"
                                                       target="_blank"
                                                       aria-label="${translations.share_on_whatsapp}">
                                                        <img src="${window.assetPaths.baseUrl}/images/common/whatsapp.svg" alt="WhatsApp" class="h-5 w-5" />
                                                    </a>
                                                ` : ''}
                                                ${isInCart ? `
                                                    <button
                                                        onclick="window.location='${$('meta[name="go-to-cart"]').attr('content')}'"
                                                        class="stop-link go-to-cart-btn flex-1 border border-gray-800 text-gray-800 text-xs font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                        aria-label="${translations.go_to_cart}">
                                                        ${translations.go_to_cart}
                                                    </button>
                                                ` : `
                                                    <button
                                                        type="button"
                                                        class="stop-link add-to-bag-btn flex-1 border border-gray-800 text-gray-800 text-xs font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                        data-product-id="${product.id}" data-default-variant-id="${product.variant_id || ''}"
                                                        aria-label="${translations.add_to_bag}">
                                                        ${translations.add_to_bag}
                                                    </button>
                                                `}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            productCardsHtml += productCard;
                        });
                        productGrid.className = 'grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 ' + (locale === 'ar' ? 'text-right' : 'text-left');
                        productGrid.innerHTML = productCardsHtml;
                        setupButtonEventListeners();
                    } else {
                        productGrid.innerHTML = `<p>${translations.no_products_found}</p>`;
                    }
                } else {
                    toastr.error(translations.invalid_response);
                }
            },
            error: function(xhr) {
                toastr.error(translations.something_went_wrong);
            }
        });
    }

    $(document).ready(function(){
        $('.subcategory-checkbox').prop('checked', false);
        $('#sort-options').on('change', function(){
            const sortVal = $(this).val();
            filterCall('', '', sortVal, '');
        });
        $('.subcategory-checkbox').on('change', function(){
            let subCat = [];
            $('.subcategory-checkbox:checked').each(function(){
                subCat.push($(this).val());
            });
            filterCall('', '', '', subCat);
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        setupButtonEventListeners();
        setupMobileFilterPanel();
        setupPriceSlider('min-price-handle', 'max-price-handle', 'price-range',
                        'min-price', 'max-price', 'min-price-label', 'max-price-label');
        setupPriceSlider('mobile-min-price-handle', 'mobile-max-price-handle', 'mobile-price-range',
                        'mobile-min-price', 'mobile-max-price', 'mobile-min-price-label', 'mobile-max-price-label');
        addMobileBottomBar();
    });

    function setupButtonEventListeners() {
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const productId = this.getAttribute('data-product-id');
            });
        });

        if (!window.addToBagListenerAttached) {
            window.addToBagListenerAttached = true;
            document.body.addEventListener('click', function(e) {
                const button = e.target.closest('.add-to-bag-btn');
                if (button) {
                    e.preventDefault();
                    e.stopPropagation();
                    const productId = button.getAttribute('data-product-id');
                    const selectedSizeInput = document.querySelector(`input[name="size_${productId}"]:checked`);
                    const selectedSize = selectedSizeInput ? selectedSizeInput.value : null;
                    if (!selectedSize) {
                        toastr.error(translations.please_select_size);
                        return;
                    }
                }
            });
        }
    }

    function setupPriceSlider(minHandleId, maxHandleId, rangeId, minInputId, maxInputId, minLabelId, maxLabelId) {
        const minPriceHandle = document.getElementById(minHandleId);
        const maxPriceHandle = document.getElementById(maxHandleId);
        const priceRange = document.getElementById(rangeId);
        const minPriceInput = document.getElementById(minInputId);
        const maxPriceInput = document.getElementById(maxInputId);
        const minPriceLabel = document.getElementById(minLabelId);
        const maxPriceLabel = document.getElementById(maxLabelId);
        const sliderElement = minPriceHandle?.closest('.price-slider');

        if (!minPriceHandle || !maxPriceHandle || !priceRange || !minPriceInput || !maxPriceInput || !minPriceLabel || !maxPriceLabel || !sliderElement) {
            console.error('Price slider elements missing:', { minHandleId, maxHandleId, rangeId, minInputId, maxInputId, minLabelId, maxLabelId });
            return;
        }

        const minLimit = 0;
        const maxLimit = 5000;
        let minPrice = parseInt(minPriceInput.value);
        let maxPrice = parseInt(maxPriceInput.value);
        let activeHandle = null;

        function formatPrice(price) {
            return price_type + price;
        }

        function priceToPercent(price) {
            return (price / maxLimit) * 100;
        }

        function percentToPrice(percent) {
            return Math.round((percent / 100) * maxLimit);
        }

        function getHandlePosition(e) {
            const sliderRect = sliderElement.getBoundingClientRect();
            let percent = ((e.clientX - sliderRect.left) / sliderRect.width) * 100;
            percent = Math.min(Math.max(0, percent), 100);
            return percent;
        }

        function updateSlider(onload = null) {
            const minPercent = priceToPercent(minPrice);
            const maxPercent = priceToPercent(maxPrice);
            minPriceHandle.style.left = `${minPercent}%`;
            maxPriceHandle.style.left = `${maxPercent}%`;
            priceRange.style.left = `${minPercent}%`;
            priceRange.style.width = `${maxPercent - minPercent}%`;
            minPriceInput.value = minPrice;
            maxPriceInput.value = maxPrice;
            minPriceLabel.textContent = formatPrice(minPrice);
            maxPriceLabel.textContent = formatPrice(maxPrice);

            if (!onload && minHandleId === 'min-price-handle') {
                filterCall(minPrice, maxPrice, '', '');
            }

            if (minHandleId === 'min-price-handle' && document.getElementById('mobile-min-price')) {
                document.getElementById('mobile-min-price').value = minPrice;
                document.getElementById('mobile-min-price-label').textContent = formatPrice(minPrice);
                document.getElementById('mobile-min-price-handle').style.left = `${minPercent}%`;
                document.getElementById('mobile-price-range').style.left = `${minPercent}%`;
                document.getElementById('mobile-price-range').style.width = `${maxPercent - minPercent}%`;
            } else if (minHandleId === 'mobile-min-price-handle' && document.getElementById('min-price')) {
                document.getElementById('min-price').value = minPrice;
                document.getElementById('min-price-label').textContent = formatPrice(minPrice);
                document.getElementById('min-price-handle').style.left = `${minPercent}%`;
                document.getElementById('price-range').style.left = `${minPercent}%`;
                document.getElementById('price-range').style.width = `${maxPercent - minPercent}%`;
            }

            if (maxHandleId === 'max-price-handle' && document.getElementById('mobile-max-price')) {
                document.getElementById('mobile-max-price').value = maxPrice;
                document.getElementById('mobile-max-price-label').textContent = formatPrice(maxPrice);
                document.getElementById('mobile-max-price-handle').style.left = `${maxPercent}%`;
                document.getElementById('mobile-price-range').style.width = `${maxPercent - minPercent}%`;
            } else if (maxHandleId === 'mobile-max-price-handle' && document.getElementById('max-price')) {
                document.getElementById('max-price').value = maxPrice;
                document.getElementById('max-price-label').textContent = formatPrice(maxPrice);
                document.getElementById('max-price-handle').style.left = `${maxPercent}%`;
                document.getElementById('price-range').style.width = `${maxPercent - minPercent}%`;
            }
        }

        function handleDragStart(e, handle) {
            e.preventDefault();
            activeHandle = handle;
            handle.classList.add('active');
            document.addEventListener('mousemove', handleDragMove);
            document.addEventListener('mouseup', handleDragEnd);
            document.addEventListener('touchmove', handleDragMove, { passive: false });
            document.addEventListener('touchend', handleDragEnd);
        }

        function handleDragMove(e) {
            if (!activeHandle) return;
            e.preventDefault();
            const clientX = e.clientX || (e.touches && e.touches[0].clientX);
            if (!clientX) return;
            const percent = getHandlePosition({ clientX });
            const newPrice = percentToPrice(percent);
            if (activeHandle === minPriceHandle) {
                minPrice = Math.min(newPrice, maxPrice - 1);
            } else {
                maxPrice = Math.max(newPrice, minPrice + 1);
            }
            updateSlider();
        }

        function handleDragEnd() {
            if (activeHandle) {
                activeHandle.classList.remove('active');
                activeHandle = null;
            }
            document.removeEventListener('mousemove', handleDragMove);
            document.removeEventListener('mouseup', handleDragEnd);
            document.removeEventListener('touchmove', handleDragMove);
            document.removeEventListener('touchend', handleDragEnd);
        }

        function handleInputChange(e) {
            let value = parseInt(e.target.value);
            value = Math.max(minLimit, Math.min(maxLimit, value));
            if (e.target === minPriceInput) {
                minPrice = Math.min(value, maxPrice - 1);
                e.target.value = minPrice;
            } else {
                maxPrice = Math.max(value, minPrice + 1);
                e.target.value = maxPrice;
            }
            updateSlider();
        }

        minPriceHandle.addEventListener('mousedown', e => handleDragStart(e, minPriceHandle));
        maxPriceHandle.addEventListener('mousedown', e => handleDragStart(e, maxPriceHandle));
        minPriceHandle.addEventListener('touchstart', e => handleDragStart(e, minPriceHandle), { passive: false });
        maxPriceHandle.addEventListener('touchstart', e => handleDragStart(e, maxPriceHandle), { passive: false });
        minPriceInput.addEventListener('change', handleInputChange);
        maxPriceInput.addEventListener('change', handleInputChange);
        updateSlider(1);
    }

    function setupMobileFilterPanel() {
        const filterBtn = document.getElementById('mobile-filter-btn');
        const filterPanel = document.getElementById('mobile-filter-panel');
        const closeBtn = document.getElementById('close-filter-panel');
        const backdrop = document.getElementById('mobile-filter-backdrop');
        const applyBtn = document.getElementById('apply-mobile-filters');
        const desktopSort = document.getElementById('sort-options');

        if (!filterBtn || !filterPanel || !closeBtn || !backdrop || !applyBtn) {
            console.error('Mobile filter panel elements missing');
            return;
        }

        filterBtn.addEventListener('click', function() {
            filterPanel.classList.remove('translate-y-full');
            backdrop.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
            syncFilters();
        });

        function closeFilterPanel() {
            filterPanel.classList.add('translate-y-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        closeBtn.addEventListener('click', closeFilterPanel);
        backdrop.addEventListener('click', closeFilterPanel);

        applyBtn.addEventListener('click', function() {
            const selectedSort = document.querySelector('input[name="mobile-sort"]:checked')?.value || '1';
            if (desktopSort) {
                desktopSort.value = selectedSort;
            }
            const minPrice = document.getElementById('mobile-min-price').value;
            const maxPrice = document.getElementById('mobile-max-price').value;
            const selectedSubcategories = [];
            document.querySelectorAll('.subcategory-checkbox:checked').forEach(checkbox => {
                selectedSubcategories.push(checkbox.value);
            });
            filterCall(minPrice, maxPrice, selectedSort, selectedSubcategories);
            closeFilterPanel();
        });

        if (desktopSort) {
            desktopSort.addEventListener('change', function() {
                const value = this.value;
                const radioBtn = document.querySelector(`input[name="mobile-sort"][value="${value}"]`);
                if (radioBtn) {
                    radioBtn.checked = true;
                }
            });

            const currentSortValue = desktopSort.value;
            const radioBtn = document.querySelector(`input[name="mobile-sort"][value="${currentSortValue}"]`);
            if (radioBtn) {
                radioBtn.checked = true;
            }
        }
    }

    function syncFilters() {
        const desktopSort = document.getElementById('sort-options');
        const checkedMobileSort = document.querySelector('input[name="mobile-sort"]:checked');
        if (desktopSort && checkedMobileSort && desktopSort.value !== checkedMobileSort.value) {
            desktopSort.value = checkedMobileSort.value;
        }

        const desktopMinPrice = document.getElementById('min-price');
        const desktopMaxPrice = document.getElementById('max-price');
        const mobileMinPrice = document.getElementById('mobile-min-price');
        const mobileMaxPrice = document.getElementById('mobile-max-price');

        if (desktopMinPrice && mobileMinPrice && desktopMinPrice.value !== mobileMinPrice.value) {
            mobileMinPrice.value = desktopMinPrice.value;
            document.getElementById('mobile-min-price-label').textContent = price_type + desktopMinPrice.value;
        }

        if (desktopMaxPrice && mobileMaxPrice && desktopMaxPrice.value !== mobileMaxPrice.value) {
            mobileMaxPrice.value = desktopMaxPrice.value;
            document.getElementById('mobile-max-price-label').textContent = price_type + desktopMaxPrice.value;
        }

        const desktopMinPriceVal = parseInt(desktopMinPrice?.value || 0);
        const desktopMaxPriceVal = parseInt(desktopMaxPrice?.value || 5000);
        const maxLimit = 5000;
        const minPercent = (desktopMinPriceVal / maxLimit) * 100;
        const maxPercent = (desktopMaxPriceVal / maxLimit) * 100;

        const mobileMinHandle = document.getElementById('mobile-min-price-handle');
        const mobileMaxHandle = document.getElementById('mobile-max-price-handle');
        const mobilePriceRange = document.getElementById('mobile-price-range');

        if (mobileMinHandle) mobileMinHandle.style.left = `${minPercent}%`;
        if (mobileMaxHandle) mobileMaxHandle.style.left = `${maxPercent}%`;
        if (mobilePriceRange) {
            mobilePriceRange.style.left = `${minPercent}%`;
            mobilePriceRange.style.width = `${maxPercent - minPercent}%`;
        }

        document.querySelectorAll('[id^="sub-"]').forEach(checkbox => {
            const id = checkbox.id.replace('sub-', '');
            const mobileCheckbox = document.getElementById('mobile-sub-' + id);
            if (mobileCheckbox && checkbox.checked !== mobileCheckbox.checked) {
                mobileCheckbox.checked = checkbox.checked;
            }
        });
    }

    function addMobileBottomBar() {
        if (window.innerWidth >= 1024) return;
        if (document.getElementById('mobile-bottom-bar')) return;

        const bottomBar = document.createElement('div');
        bottomBar.id = 'mobile-bottom-bar';
        bottomBar.className = 'fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 flex items-center justify-around py-3 px-4 z-30 lg:hidden';
        bottomBar.innerHTML = `
            <button class="flex items-center justify-center gap-1.5 text-sm font-medium ${locale === 'ar' ? 'flex-row-reverse' : ''}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ${locale === 'ar' ? 'transform scale-x-[-1]' : ''}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                ${translations.filters}
            </button>
            <button class="flex items-center justify-center gap-1.5 text-sm font-medium ${locale === 'ar' ? 'flex-row-reverse' : ''}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ${locale === 'ar' ? 'transform scale-x-[-1]' : ''}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12" />
                </svg>
                ${translations.sort}
            </button>
        `;
        document.body.appendChild(bottomBar);

        bottomBar.querySelectorAll('button').forEach((btn, index) => {
            btn.addEventListener('click', function() {
                syncFilters();
                document.getElementById('mobile-filter-panel').classList.remove('translate-y-full');
                document.getElementById('mobile-filter-backdrop').classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                if (index === 1) {
                    setTimeout(() => {
                        const sortSection = document.querySelector('#mobile-filter-panel h4:first-of-type');
                        sortSection?.scrollIntoView({ behavior: 'smooth' });
                    }, 300);
                }
            });
        });

        const footer = document.querySelector('footer');
        if (footer) {
            footer.style.paddingBottom = bottomBar.offsetHeight + 'px';
        }
    }

    window.addEventListener('resize', function() {
        if (window.innerWidth < 1024) {
            addMobileBottomBar();
        } else {
            const bottomBar = document.getElementById('mobile-bottom-bar');
            if (bottomBar) {
                bottomBar.remove();
                const footer = document.querySelector('footer');
                if (footer) {
                    footer.style.paddingBottom = '';
                }
            }
            document.getElementById('mobile-filter-panel').classList.add('translate-y-full');
            document.getElementById('mobile-filter-backdrop').classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });

    window.addEventListener('load', addMobileBottomBar);
</script>
<style>
    .price-slider-container {
        padding: 20px 10px;
        font-family: system-ui, -apple-system, sans-serif;
    }
    .price-slider {
        position: relative;
        height: 6px;
        background-color: #e5e7eb;
        border-radius: 9999px;
        margin: 30px 0 20px;
    }
    .price-range {
        position: absolute;
        height: 100%;
        background-color: #6b7280;
        border-radius: 9999px;
        transition: left 0.1s ease, width 0.1s ease;
    }
    .price-handle {
        position: absolute;
        width: 20px;
        height: 20px;
        background-color: #111;
        border-radius: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: transform 0.1s ease, box-shadow 0.1s ease;
        z-index: 10;
    }
    .price-handle:hover, .price-handle.active {
        transform: translate(-50%, -50%) scale(1.15);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.3);
    }
    .price-inputs {
        display: flex;
        justify-content: space-between;
        gap: 16px;
    }
    .price-input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        padding: 8px 12px;
        text-align: center;
        font-size: 14px;
    }
    .price-input:focus {
        outline: 2px solid rgba(107, 114, 128, 0.5);
        border-color: #6b7280;
    }
    .price-labels {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-weight: 500;
        font-size: 14px;
    }
    #mobile-filter-panel {
        height: auto;
        max-height: 90vh;
        box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1), 0 -2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    body.overflow-hidden {
        overflow: hidden;
    }
    #mobile-filter-panel, #mobile-filter-backdrop {
        transition: all 0.3s ease-in-out;
    }
    #mobile-bottom-bar {
        height: 65px;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
    }
    @media (max-width: 1023px) {
        .container {
            padding-bottom: 60px;
        }
    }
</style>
@endsection