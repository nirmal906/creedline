@extends('layouts.app')
@section('content')
<div id="loading-state" class="w-full md:hidden">
    <!-- Hero Section Shimmer -->
    <div class="container-fluid pb-4">
        <div class="relative">
            <!-- Mobile: 4:5 aspect ratio shimmer -->
            <div class="w-full aspect-[4/5] shimmer rounded-lg"></div>
        </div>
    </div>
    <!-- Circle Categories Section Shimmer -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-0">
        <div class="flex space-x-4 overflow-hidden">
            @foreach($subcategories->take(6) as $subcategory)
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 shimmer rounded-full"></div>
                    <div class="w-16 h-3 mt-1 shimmer rounded"></div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Product Section Shimmer -->
    @foreach($sectionedProducts as $sectionId => $section)
        <div class="container mx-auto px-4 sm:px-6 lg:px-0">
            <div class="py-2">
                <!-- Section Heading Shimmer -->
                <div class="flex justify-between items-center mb-4">
                    <div class="w-40 h-8 shimmer rounded"></div>
                    <div class="w-16 h-6 shimmer rounded"></div>
                </div>
                <!-- Product Cards Shimmer -->
                <div class="flex space-x-6 overflow-hidden">
                    @foreach($section['products']->take(6) as $product)
                        <div class="flex-shrink-0 w-[224px] product-card-shimmer">
                            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-sm">
                                <div class="relative aspect-[3/4] shimmer"></div>
                                <div class="p-2">
                                    <div class="w-full h-8 shimmer rounded mb-2"></div>
                                    <div class="flex space-x-2 mb-2">
                                        <div class="w-16 h-4 shimmer rounded"></div>
                                        <div class="w-12 h-4 shimmer rounded"></div>
                                    </div>
                                    <div class="flex space-x-1 mb-1">
                                        <div class="w-6 h-6 shimmer rounded-full"></div>
                                        <div class="flex-1 h-6 shimmer rounded-md"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
    <!-- Secondary Banner Section Shimmer -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-0">
        <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
            <div class="w-full h-[{{ $bannerSlides->bannerHeightMobile ?? '64' }}px] shimmer"></div>
        </div>
    </div>
    <!-- Reels Section Shimmer -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-0">
        <!-- Reels Header Shimmer -->
        <div class="text-center mb-8">
            <div class="w-64 h-8 shimmer rounded mx-auto mb-2"></div>
            <div class="w-96 h-6 shimmer rounded mx-auto"></div>
        </div>
        <!-- Reels Cards Shimmer -->
        <div class="flex space-x-6 overflow-hidden">
            @php
                $videos = json_decode($reelsSlides->reels_videos ?? '[]', true) ?? [];
            @endphp
            @foreach(array_slice($videos, 0, 6) as $video)
                <div class="flex-shrink-0 w-[224px]">
                    <div class="aspect-[9/16] shimmer rounded-xl"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<div id="main-content" class="w-full" style="display: none;">
    @foreach($homepageSections->where('is_enabled', 1)->sortBy('order_position') as $section)
        <!-- Apply container-fluid for hero section, container for others -->
        <div class="{{ $section->section_type === 'hero' ? 'container-fluid' : 'container mx-auto' }} {{ $section->section_type === 'hero' ? ' pb-4' : 'py-2' }}">
            @if($section->section_type === 'hero' && isset($heroSlides))
                <!-- Hero Section -->
                @if($heroSlides->enableHeroSlider && ($heroSlides->heroSliderImages || $heroSlides->heroMobileSliderImages))
                    <!-- Desktop Carousel (hidden on mobile) - 16:9 aspect ratio -->
                    <div class="hidden md:block relative w-full" id="desktop-carousel" data-carousel="slide">
                        <div class="relative aspect-video overflow-hidden">
                            @php
                                $desktopImages = $heroSlides->heroSliderImages ? json_decode($heroSlides->heroSliderImages, true) : [];
                            @endphp
                            @foreach($desktopImages as $index => $image)
                                <div class="{{ $index === 0 ? 'block' : 'hidden' }} duration-1000 ease-linear" data-carousel-item>
                                    @if($heroSlides->showHeroCTA)
                                        <a href="{{ $heroSlides->heroCTALink }}" class="block w-full h-full">
                                    @endif
                                        <img src="{{ asset('images/customization/hero/' . $image) }}" class="absolute block w-full h-full object-cover top-0 left-0" alt="Desktop Hero image {{ $index + 1 }}">
                                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white {{ $heroSlides->showHeroCTA ? 'pointer-events-none' : '' }}">
                                            @if($heroSlides->showHeroTitle)
                                                <h2 class="text-xl md:text-3xl font-bold mb-2">{{ $heroSlides->heroTitle }}</h2>
                                                <p class="text-base md:text-xl mb-4">{{ $heroSlides->heroSubtitle }}</p>
                                            @endif
                                        </div>
                                    @if($heroSlides->showHeroCTA)
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if(count($desktopImages) > 1)
                            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                @foreach($desktopImages as $index => $image)
                                    <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white/50' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}" data-carousel-slide-to="{{ $index }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <!-- Mobile Carousel - 4:5 aspect ratio -->
                    <div class="block md:hidden relative w-full" id="mobile-carousel" data-carousel="slide">
                        <div class="relative aspect-[4/5] overflow-hidden">
                            @php
                                $mobileImages = $heroSlides->heroMobileSliderImages ? json_decode($heroSlides->heroMobileSliderImages, true) : ($heroSlides->heroSliderImages ? json_decode($heroSlides->heroSliderImages, true) : []);
                            @endphp
                            @foreach($mobileImages as $index => $image)
                                <div class="{{ $index === 0 ? 'block' : 'hidden' }} duration-2000 ease-linear" data-carousel-item>
                                    @if($heroSlides->showHeroCTA)
                                        <a href="{{ $heroSlides->heroCTALink }}" class="block w-full h-full">
                                    @endif
                                        <img src="{{ asset('images/customization/hero/' . $image) }}" class="absolute block w-full h-full object-cover top-0 left-0" alt="Mobile Hero image {{ $index + 1 }}">
                                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white {{ $heroSlides->showHeroCTA ? 'pointer-events-none' : '' }}">
                                            @if($heroSlides->showHeroTitle)
                                                <h2 class="text-xl md:text-3xl font-bold mb-2">{{ $heroSlides->heroTitle }}</h2>
                                                <p class="text-base md:text-xl mb-4">{{ $heroSlides->heroSubtitle }}</p>
                                            @endif
                                        </div>
                                    @if($heroSlides->showHeroCTA)
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        @if(count($mobileImages) > 1)
                            <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                                @foreach($mobileImages as $index => $image)
                                    <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-white/50' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}" data-carousel-slide-to="{{ $index }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="relative">
                        @if($heroSlides->showHeroCTA)
                            <a href="{{ $heroSlides->heroCTALink }}" class="block">
                        @endif
                            <!-- Desktop image - 16:9 aspect ratio -->
                            <div class="hidden md:block">
                                <img src="{{ asset('images/customization/hero/' . $heroSlides->heroBackgroundDesktop) }}" alt="Hero Image"
                                    class="w-full aspect-video object-cover"
                                >
                            </div>
                            <!-- Mobile image - 4:5 aspect ratio -->
                            <div class="block md:hidden">
                                <img src="{{ asset('images/customization/hero/' . $heroSlides->heroBackgroundMobile) }}" alt="Hero Image"
                                    class="w-full aspect-[4/5] object-cover"
                                >
                            </div>
                            <!-- Content overlay -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center {{ $heroSlides->showHeroCTA ? 'pointer-events-none' : '' }}">
                                @if($heroSlides->showHeroTitle)
                                    <h2 class="text-xl md:text-3xl font-bold mb-1 px-4">{{ $heroSlides->heroTitle }}</h2>
                                    <p class="text-base md:text-xl mb-3 px-4">{{ $heroSlides->heroSubtitle }}</p>
                                @endif
                            </div>
                        @if($heroSlides->showHeroCTA)
                            </a>
                        @endif
                    </div>
                @endif
            @elseif($section->section_type === 'circle' && $subcategories->isNotEmpty())
                <!-- Circle Categories Section -->
                <section class="md:py-6 bg-white">
                    <div class="container mx-auto px-4 sm:px-6 lg:px-0">
                        <!-- Desktop View - Using Swiper -->
                        <div class="hidden md:block">
                            <div class="swiper category-swiper-desktop" style="width: 100%; padding-left: 16px;" data-swiper-id="category-circles-desktop">
                                <div class="swiper-wrapper" style="justify-content: flex-start;">
                                    @foreach($subcategories as $subcategory)
                                        <div class="swiper-slide" style="width: auto; display: flex; margin-right: 32px;">
                                            <div class="flex flex-col items-center">
                                                <a href="{{ route('subcategory.specific', [$subcategory->category_slug, $subcategory->slug]) }}" class="group">
                                                    <div style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;" class="aspect-square relative bg-slate-50 overflow-hidden rounded-full shadow-md transition-transform group-hover:scale-105">
                                                        <img src="{{ asset('images/subCategory/' . $subcategory->image) }}" 
                                                             alt="{{ $subcategory->subCategory }}" 
                                                             class="object-cover w-full h-full"
                                                             style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                                    </div>
                                                    <span class="mt-3 block text-center text-sm font-medium text-gray-800 group-hover:text-gray-900" style="margin-top: 0.75rem;">
                                                        {{ $subcategory->subCategory }}
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                    <!-- View All -->
                                    <div class="swiper-slide" style="width: auto; display: flex; margin-right: 32px;">
                                        <div class="flex flex-col items-center">
                                            <a href="{{ route('category') }}" class="group">
                                                <div style="width: 8rem; height: 8rem; min-width: 8rem; min-height: 8rem;" class="aspect-square relative bg-slate-50 overflow-hidden rounded-full border-2 border-gray-200 shadow-md transition-transform group-hover:scale-105">
                                                    <img src="{{ asset('images/common/all_cat.jpg') }}" 
                                                         alt="{{ __('messages.all_categories') }}" 
                                                         class="object-cover w-full h-full"
                                                         style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                                </div>
                                                <span class="mt-3 block text-center text-sm font-medium text-gray-800 group-hover:text-gray-900" style="margin-top: 0.75rem;">
                                                    {{ __('messages.view_all') }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Mobile View - Keeping your original Swiper implementation with inline styles -->
                        <div class="md:hidden">
                            <div class="swiper category-swiper" style="width: 100%;" data-swiper-id="category-circles">
                                <div class="swiper-wrapper" style="justify-content: flex-start;">
                                    @foreach($subcategories as $subcategory)
                                        <div class="swiper-slide" style="width: auto; display: flex; margin-right: 32px; flex-direction: column; align-items: center;">
                                            <a href="{{ route('subcategory.specific', [$subcategory->category_slug, $subcategory->slug]) }}" class="group">
                                                <div style="width: 4rem; height: 4rem; min-width: 4rem; min-height: 4rem;" class="aspect-square relative bg-slate-50 overflow-hidden rounded-full shadow-md">
                                                    <img src="{{ asset('images/subCategory/' . $subcategory->image) }}" 
                                                         alt="{{ $subcategory->subCategory }}" 
                                                         class="object-cover w-full h-full"
                                                         style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                                </div>
                                                <span class="mt-1 block text-center text-xs font-medium text-gray-800 max-w-16" style="margin-top: 0.25rem; max-width: 4rem;">
                                                    {{ $subcategory->subCategory }}
                                                </span>
                                            </a>
                                        </div>
                                    @endforeach
                                    <!-- View All -->
                                    <div class="swiper-slide" style="width: auto; display: flex; margin-right: 32px; flex-direction: column; align-items: center;">
                                        <a href="{{ route('category') }}" class="group">
                                            <div style="width: 4rem; height: 4rem; min-width: 4rem; min-height: 4rem;" class="aspect-square relative bg-slate-50 overflow-hidden rounded-full border-2 border-gray-200 shadow-md">
                                                <img src="{{ asset('images/common/all_cat.jpg') }}" 
                                                     alt="{{ __('messages.all_categories') }}" 
                                                     class="object-cover w-full h-full"
                                                     style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                                            </div>
                                            <span class="mt-1 block text-center text-xs font-medium text-gray-800 max-w-16" style="margin-top: 0.25rem; max-width: 4rem;">
                                                {{ __('messages.view_all') }}
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @elseif($section->section_type === 'product' && !empty($sectionedProducts))
                <!-- Product Section -->
                @foreach($sectionedProducts as $sectionId => $section)
                    <!-- Section Container -->
                    <div class="mx-auto px-4 sm:px-6 lg:px-0">
                        <div class="flex justify-between items-center mb-4 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                            <h1 class="text-xl md:text-2xl font-bold">{{ $section['name'] }}</h1>
                            <!-- View All Link -->
                            <a href="{{ route('category') }}" class="text-sm font-medium text-blue-600 hover:underline {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                {{ __('messages.view_all') }}
                            </a>
                        </div>
                        <!-- Swiper Slider -->
                        <div class="swiper product-swiper mb-3" data-swiper-id="product-swiper-{{ $sectionId }}">
                            <div class="swiper-wrapper">
                                @foreach($section['products'] as $product)
                                    <!-- Product Card -->
                                    <div class="swiper-slide" style="width: 275.2px; margin-right: 24px;">
                                        <div class="group bg-gray-100 rounded-lg overflow-hidden shadow-sm">
                                            <a href="{{ route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->slug]) }}" class="block" draggable="false">
                                                <div class="relative aspect-[3/4]">
                                                    <!-- Product Image -->
                                                    <img 
                                                        src="{{ asset('images/products/' . ltrim($product->image, '/')) }}" 
                                                        alt="{{ $product->products }}" 
                                                        class="w-full h-full object-cover" 
                                                        draggable="false"
                                                    >
                                                    
                                                    <!-- Wishlist Button -->
                                                    <button
                                                        type="button"
                                                        class="stop-link wishlist-btn absolute top-1 {{ app()->getLocale() == 'ar' ? 'left-1' : 'right-1' }} w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm hover:bg-gray-50 transition z-10"
                                                        data-product-id="{{ $product->id }}"
                                                    >
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 {{ in_array($product->id, session('wishlist_product_ids', [])) ? 'text-red-500 fill-current' : 'text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                                        </svg>
                                                    </button>
                                                    
                                                    <!-- Discount Badge -->
                                                    @if($product->actualPrice && $product->actualPrice > $product->price)
                                                        <div class="absolute bottom-0 {{ app()->getLocale() == 'ar' ? 'right-0 rounded-tl-md' : 'left-0 rounded-tr-md' }} bg-red-100 text-red-600 text-[10px] font-bold px-1 py-0.5">
                                                            {{ __('messages.save') }} {{ $companyDetails->price_type }} {{ $product->actualPrice - $product->price }}
                                                        </div>
                                                    @endif
                                                    
                                                    <!-- Size Options Overlay -->
                                                    @if(!in_array($product->id, session('cart_product_ids', [])) && !empty($product->sizes))
                                                        <div class="absolute bottom-0 left-0 right-0 px-1 py-1 bg-black bg-opacity-60 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center gap-1 overflow-x-auto scrollbar-hide {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                            @foreach(explode(',', $product->sizes) as $size)
                                                                @if(trim($size))
                                                                    <label class="text-white text-[10px] bg-gray-800 bg-opacity-90 px-2 py-1 rounded whitespace-nowrap cursor-pointer hover:bg-gray-700 transition flex-shrink-0 size-option">
                                                                        <input
                                                                            type="radio"
                                                                            name="size_{{ $product->id }}"
                                                                            value="{{ trim($size) }}"
                                                                            class="sr-only size-input"
                                                                            data-product-id="{{ $product->id }}"
                                                                            data-variant-id="{{ $product->variant_id ?? '' }}"
                                                                            onclick="event.stopPropagation(); selectSize(this)"
                                                                        >
                                                                        {{ trim($size) }}
                                                                    </label>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <!-- Product Info -->
                                                <div class="p-2">
                                                    <h2 class="text-[10px] font-medium text-gray-800 mb-1 line-clamp-2 h-8">
                                                        {{ $product->products }}
                                                    </h2>
                                                    
                                                    <!-- Pricing -->
                                                    <div class="flex flex-wrap items-center gap-x-1 gap-y-1 mb-2 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                        <span class="font-bold text-gray-800 text-xs">{{ $companyDetails->price_type }} {{ $product->price }}</span>
                                                        @if($product->actualPrice && $product->actualPrice > $product->price)
                                                            <span class="text-gray-400 line-through text-[10px]">{{ $companyDetails->price_type }} {{ $product->actualPrice }}</span>
                                                            @php
                                                                $discountPercentage = round((($product->actualPrice - $product->price) / $product->actualPrice) * 100);
                                                            @endphp
                                                            <span class="text-green-600 font-bold text-[10px]">{{ $discountPercentage }}{{ __('messages.percent_off') }}</span>
                                                        @endif
                                                    </div>
                                                    
                                                    <!-- Action Buttons -->
                                                    <div class="flex gap-1 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                                                        <!-- WhatsApp Button -->
                                                        @if($companyDetails->displayWhatsapp === 'Yes')
                                                            @php
                                                                $productUrl = route('category.productDetails', [$product->category_slug, $product->subcategory_slug, $product->slug]);
                                                                $productName = $product->products;
                                                                $productSize = !empty($product->sizes) ? explode(',', $product->sizes)[0] : 'N/A';
                                                                $whatsappMessage = "Hi, I am interested in your product - {$productName} - {$productSize} {$productUrl}";
                                                                $whatsappNumber = $companyDetails->whatsappLink ?? '6381455279';
                                                                $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
                                                                $whatsappShareLink = 'https://api.whatsapp.com/send?phone=' . $whatsappNumber . '&text=' . urlencode($whatsappMessage);
                                                            @endphp
                                                            <a href="{{ $whatsappShareLink }}"
                                                            class="w-6 h-6 flex items-center justify-center hover:bg-green-100 transition rounded flex-shrink-0"
                                                            target="_blank"
                                                            onclick="event.stopPropagation()">
                                                                <img src="{{ asset('images/common/whatsapp.svg') }}" alt="WhatsApp" class="h-5 w-5" />
                                                            </a>
                                                        @endif
                                                        
                                                        <!-- Add to Bag / Go to Cart Button -->
                                                        @if(in_array($product->id, session('cart_product_ids', [])))
                                                            <button
                                                                onclick="event.stopPropagation(); window.location='{{ route('cart') }}'"
                                                                class="stop-link flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-1 px-2 focus:outline-none focus:ring-2 focus:ring-gray-300"
                                                            >
                                                                {{ __('messages.go_to_cart') }}
                                                            </button>
                                                        @else
                                                            <button
                                                                type="button"
                                                                class="stop-link add-to-bag-btn flex-1 border border-gray-800 text-gray-800 text-[10px] font-bold rounded-md hover:bg-gray-800 hover:text-white transition py-1 px-2 focus:outline-none focus:ring-2 focus:ring-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                                                data-product-id="{{ $product->id }}"
                                                                data-default-variant-id="{{ $product->variant_id ?? '' }}"
                                                                {{ empty($product->sizes) ? 'disabled' : '' }}
                                                                onclick="event.stopPropagation()"
                                                            >
                                                                {{ __('messages.add_to_bag') }}
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            @elseif($section->section_type === 'banner' && isset($bannerSlides))
                <!-- Banner Section -->
                <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
                    <div class="w-full h-64 md:h-96 lg:h-120 xl:h-144 relative">
                        @if(!empty($bannerSlides->showBannerCTA) && $bannerSlides->showBannerCTA == 1 && !empty($bannerSlides->bannerLink))
                            <a href="{{ $bannerSlides->bannerLink }}" class="block w-full h-full">
                        @endif
                            <!-- Mobile Image -->
                            <div class="block md:hidden w-full h-full">
                                @if(!empty($bannerSlides->bannerBackgroundMobile))
                                    <img class="w-full h-full object-contain object-center transition-all duration-700 hover:scale-105"
                                        src="{{ asset('images/customization/banner/' . $bannerSlides->bannerBackgroundMobile) }}"
                                        alt="Banner Image">
                                @elseif(!empty($bannerSlides->bannerBackgroundDesktop))
                                    <img class="w-full h-full object-contain object-center transition-all duration-700 hover:scale-105"
                                        src="{{ asset('images/customization/banner/' . $bannerSlides->bannerBackgroundDesktop) }}"
                                        alt="Banner Image">
                                @else
                                    <div class="w-full h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                        <span class="text-white text-xl font-light">{{ __('messages.add_your_banner_image') }}</span>
                                    </div>
                                @endif
                            </div>
                            <!-- Desktop Image -->
                            <div class="hidden md:block w-full h-full">
                                @if(!empty($bannerSlides->bannerBackgroundDesktop))
                                    <img id="bannerImagePreview" class="w-full h-full object-contain object-center transition-all duration-700 hover:scale-105"
                                        src="{{ asset('images/customization/banner/' . $bannerSlides->bannerBackgroundDesktop) }}"
                                        alt="Banner Preview">
                                @else
                                    <div class="w-full h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                        <span id="noBannerImageText" class="text-white text-2xl font-light">{{ __('messages.add_your_banner_image') }}</span>
                                    </div>
                                @endif
                            </div>
                            <!-- Banner Overlay Content -->
                            @if(!empty($bannerSlides->showBannerTitle) && $bannerSlides->showBannerTitle == 1)
                                <div class="absolute inset-0 flex items-center {{ app()->getLocale() == 'ar' ? 'justify-end' : 'justify-start' }} {{ (!empty($bannerSlides->showBannerCTA) && $bannerSlides->showBannerCTA == 1) ? 'pointer-events-none' : '' }}">
                                    <div class="max-w-md backdrop-blur-sm bg-black/40 p-4 md:p-8 m-4 md:m-0 md:mx-12 rounded-xl border border-white/20">
                                        <!-- Title and Subtitle -->
                                        <div>
                                            <h1 class="text-2xl md:text-4xl font-bold text-white tracking-tight">
                                                {{ $bannerSlides->bannerTitle ?? 'Your Banner Title' }}
                                            </h1>
                                            <div class="w-16 md:w-20 h-1 bg-white mt-3 mb-3 md:mt-4 md:mb-4"></div>
                                            <p class="text-sm md:text-lg text-white/90 font-light">
                                                {{ $bannerSlides->bannerSubtitle ?? 'Your banner description goes here' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @if(!empty($bannerSlides->showBannerCTA) && $bannerSlides->showBannerCTA == 1 && !empty($bannerSlides->bannerLink))
                            </a>
                        @endif
                    </div>
                </div>
            @elseif($section->section_type === 'reels' && isset($reelsSlides) && !empty($reelsSlides->reels_videos))
                <!-- Brand Heading and Description as Reels Header -->
                @if($companyDetails && !empty($companyDetails->brand_heading) && !empty($companyDetails->brand_description))
                    <div class="text-center mb-8 {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
                        <h1 class="text-xl md:text-3xl font-extrabold text-gray-900 uppercase tracking-tight mb-2">
                            {{ $companyDetails->brand_heading }}
                        </h1>
                        <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto">
                            {{ $companyDetails->brand_description }}
                        </p>
                    </div>
                @endif
                <!-- Swiper Slider -->
                <div class="swiper reels-swiper mx-auto px-4 sm:px-6 lg:px-0" data-swiper-id="reels-swiper">
                    <div class="swiper-wrapper">
                        @php
                            $videos = json_decode($reelsSlides->reels_videos ?? '[]', true) ?? [];
                            $links = json_decode($reelsSlides->reels_links ?? '[]', true) ?? [];
                        @endphp
                        @forelse ($videos as $index => $video)
                            @php
                                $link = isset($links[$index]) && !empty($links[$index]) ? $links[$index] : '';
                            @endphp
                            <div class="swiper-slide reel-video-container" style="width: 275.2px; margin-right: 24px;">
                                <div class="aspect-[9/16] bg-black overflow-hidden border border-gray-200 rounded-xl {{ $link ? 'cursor-pointer' : 'cursor-default' }}"
                                     data-link="{{ $link }}">
                                    <video
                                        src="{{ asset('videos/reels/' . $video) }}"
                                        autoplay
                                        muted
                                        loop
                                        playsinline
                                        class="w-full h-full object-fill pointer-events-none rounded-xl"
                                    ></video>
                                </div>
                            </div>
                        @empty
                            <div class="w-full text-center text-gray-600 py-4">
                                {{ __('messages.no_reels_available') }}
                            </div>
                        @endforelse
                    </div>
                    <!-- Pagination Element -->
                    <div class="swiper-pagination-reels mt-4"></div>
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection