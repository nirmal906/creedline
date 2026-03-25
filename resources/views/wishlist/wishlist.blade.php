@extends('layouts.app')
@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-0 text-left rtl:text-right">
        @if(count($products) == 0)
            <!-- Empty Cart -->
            <div class="min-h-[40vh] flex flex-col justify-center items-center text-center px-4">
                <img src="{{ asset('images/common/nowish.png') }}" alt="{{ __('messages.your_wishlist_is_empty') }}" class="w-52 mb-6">
                <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_wishlist_is_empty') }}</h2>
                <p class="text-gray-500">{{ __('messages.add_to_wishlist_instruction') }}</p>
                <a href="{{ route('home') }}" class="mt-6 bg-gray-600 text-white px-6 py-2 rounded font-medium hover:bg-gray-700 transition">
                    {{ __('messages.continue_shopping') }}
                </a>
            </div>
        @else
            <div id="wishlistSection">
                <h2 class="text-2xl font-semibold py-4">{{ __('messages.my_wishlist') }}</h2>
                <!-- Wishlist Item Card -->
                <div class="flex overflow-x-auto space-x-3 sm:grid sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 sm:gap-3 md:gap-4 snap-x snap-mandatory -mx-1 px-1 hide-scrollbar">
                @foreach($products as $product)
                            <div class="flex-shrink-0 sm:w-auto group">
                                <div class="bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition snap-start">
                                    <a href="{{ route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->product_slug]) }}" class="block">
                                        <div class="relative aspect-[3/4]">
                                            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->products }}" class="w-full h-full object-cover" loading="lazy">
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
                                            @if($product->discount && $product->discount < $product->actualPrice)
                                                <div class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0 rounded-tl-md' : 'left-0 rounded-tr-md' }} bg-red-100 text-red-600 text-xs font-bold px-2 py-1">
                                                    {{ __('messages.save_amount', ['amount' => $companyDetails->price_type . ' ' . ($product->actualPrice - $product->price)]) }}
                                                </div>
                                            @endif
                                            <!-- Size Options -->
                                            @if(!in_array($product->id, session('cart_product_ids', [])) && $product->sizes)
                                                <div class="absolute bottom-0 left-0 right-0 px-2 py-1 bg-black bg-opacity-50 hidden group-hover:flex items-center justify-center space-x-1 overflow-x-auto scrollbar-hide {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                                    @foreach(explode(',', $product->sizes) as $size)
                                                        <label class="text-white text-xs bg-gray-800 bg-opacity-80 px-2 py-0.5 rounded whitespace-nowrap cursor-pointer size-option {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"
                                                               data-product-id="{{ $product->id }}">
                                                            <input
                                                                type="radio"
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
                                            @if($product->discount && $product->discount < $product->actualPrice)
                                                <span class="text-gray-400 line-through text-xs md:text-sm">{{ $companyDetails->price_type }}{{ $product->actualPrice }}</span>
                                                @php
                                                    $discountPercentage = round((($product->actualPrice - $product->price) / $product->actualPrice) * 100);
                                                @endphp
                                                <span class="text-green-600 font-bold text-xs md:text-sm">{{ __('messages.percent_off_dynamic', ['percent' => $discountPercentage]) }}</span>
                                            @endif
                                        </div>
                                        <!-- Button Row -->
                                        <div class="flex space-x-2 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                            @if($companyDetails->displayWhatsapp === 'Yes')
                                                @php
                                                    $productUrl = route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->product_slug]);
                                                    $productName = $product->products;
                                                    $productSize = explode(',', $product->sizes ?? '')[0] ?? 'N/A';
                                                    $whatsappMessage = "Hi, I am interested in your product - {$productName} - Size: {$productSize} - {$productUrl}";
                                                    $whatsappNumber = $companyDetails->whatsappLink ?? '6381455279';
                                                    $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                                                    $whatsappShareLink = 'https://api.whatsapp.com/send?phone=' . $whatsappNumber . '&text=' . urlencode($whatsappMessage);
                                                @endphp
                                                <a href="{{ $whatsappShareLink }}"
                                                   class="w-8 h-8 flex items-center justify-center hover:bg-green-100 transition rounded-md {{ $whatsappShareLink === '#' ? 'opacity-50 cursor-not-allowed' : '' }}"
                                                   target="_blank"
                                                   aria-label="{{ __('messages.share_on_whatsapp') }}">
                                                    <img src="{{ asset('images/common/whatsapp.svg') }}" alt="WhatsApp" class="h-5 w-5" />
                                                </a>
                                            @endif
                                            <!-- Add to Bag/Go to Cart Button -->
                                            @if(in_array($product->id, session('cart_product_ids', [])))
                                                <button
                                                    onclick="window.location='{{ route('cart') }}'"
                                                    class="stop-link go-to-cart-btn flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                    aria-label="{{ __('messages.go_to_cart') }}">
                                                    {{ __('messages.go_to_cart') }}
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    class="stop-link add-to-bag-btn flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-2 px-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                    data-product-id="{{ $product->id }}"
                                                    aria-label="{{ __('messages.add_to_bag') }}">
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
        <div class="min-h-[40vh] flex flex-col justify-center items-center text-center px-4" id="emptyWishlist" style="display:none;">
            <img src="{{ asset('images/common/nowish.png') }}" alt="{{ __('messages.your_wishlist_is_empty') }}" class="w-52 mb-6">
            <h2 class="text-2xl font-semibold mb-2">{{ __('messages.your_wishlist_is_empty') }}</h2>
            <p class="text-gray-500">{{ __('messages.add_to_wishlist_instruction') }}</p>
            <a href="{{ route('home') }}" class="mt-6 bg-gray-600 text-white px-6 py-2 rounded font-medium hover:bg-gray-700 transition">
                {{ __('messages.continue_shopping') }}
            </a>
        </div>
    </div>
@endsection