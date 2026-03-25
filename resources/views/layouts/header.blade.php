<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
@if(app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('css/rtl.css') }}">
@else
    <link rel="stylesheet" href="{{ asset('css/ltr.css') }}">
@endif
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0KSE6DNYCP"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-0KSE6DNYCP');
</script>
<!-- Header Content -->
<header class="fixed z-40 w-full bg-white shadow-sm overflow-visible" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="container mx-auto px-4 sm:px-6 lg:px-0">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="shrink-0">
                <div class="aspect-[126/52] w-[100px] md:w-[150px] relative flex items-center justify-center">
                    <img src="{{ asset('images/customization/company/' . $companyDetails->companyLogo) }}" alt="{{ $companyDetails->companyName }}" class="object-contain">
                </div>
            </a>
            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center space-x-8 text-sm font-medium text-gray-800 ps-10 pe-4">
                @foreach($headCat as $category)
                    <div class="relative group">
                        <a href="{{ route('category.show', $category->slug) }}"
                        class="py-2 block hover:text-blue-600 transition-colors duration-200">
                            {{ $category->category }}
                        </a>
                        @if(count($category->subcategories) > 0)
                            <div class="category-dropdown fixed pt-2 w-48 z-[100] hidden">
                                <div class="bg-white rounded-lg shadow-lg border border-gray-100 py-2">
                                    @foreach($category->subcategories as $subcategory)
                                        <a href="{{ route('subcategory.specific', [$category->slug, $subcategory->slug]) }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600 transition-colors duration-200">
                                            {{ $subcategory->subCategory }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </nav>
            <!-- Center Search Bar (Desktop Only) -->
            <div class="hidden md:block w-full max-w-md mx-4">
                <form action="{{ route('search.products') }}" method="GET" class="relative w-full overflow-visible">
                    <div class="relative flex items-center w-full">
                        <input type="text" id="searchQuery" name="query" class="w-full ps-10 pe-10 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-start" placeholder="{{ __('messages.search_placeholder') }}">
                        <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <button type="button" class="absolute inset-y-0 end-0 pe-3 flex items-center search-icon text-gray-400 hover:text-gray-600">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button type="button" class="absolute inset-y-0 end-0 pe-8 flex items-center clear-search-icon text-gray-400 hover:text-gray-600 hidden">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 8.586L6.707 5.293a1 1 0 00-1.414 1.414L8.586 10l-3.293 3.293a1 1 0 101.414 1.414L10 11.414l3.293 3.293a1 1 0 001.414-1.414L11.414 10l3.293-3.293a1 1 0 00-1.414-1.414L10 8.586z"/>
                            </svg>
                        </button>
                    </div>
                    <div id="searchResults" class="fixed mt-1 bg-white z-[100] hidden w-full max-w-md rounded-lg shadow-lg border border-gray-100 transition-opacity duration-200"></div>
                </form>
            </div>
            <!-- Right-side Icons -->
            <div class="flex items-center space-x-6">
                <!-- Mobile Search Toggle Button -->
                <button id="mobileSearchToggle" class="md:hidden text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </button>
                <!-- Language Switcher -->
                <!-- <div class="relative flex-shrink-0">
                    <button id="languageDropdownButton" class="flex items-center text-gray-700 hover:text-blue-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                    </button>
                    <div id="languageDropdownMenu" class="fixed mt-3 w-32 bg-white rounded-lg shadow-lg border border-gray-100 z-[100] hidden">
                        <form action="{{ route('language.switch') }}" method="POST">
                            @csrf
                            <button type="submit" name="locale" value="en" class="block w-full text-start px-4 py-2 text-sm text-gray-800 hover:bg-gray-100 rounded-t-lg {{ app()->getLocale() == 'en' ? 'bg-gray-100' : '' }}">
                                {{ __('messages.english') }}
                            </button>
                            <button type="submit" name="locale" value="ar" class="block w-full text-start px-4 py-2 text-sm text-gray-800 hover:bg-gray-100 rounded-b-lg {{ app()->getLocale() == 'ar' ? 'bg-gray-100' : '' }}">
                                {{ __('messages.arabic') }}
                            </button>
                        </form>
                    </div>
                </div> -->
                <!-- Support Icon -->
                <div class="relative">
                    <button id="supportDropdownButton" class="flex items-center text-gray-700 hover:text-blue-600 transition-colors focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </button>
                    <!-- Support Popup -->
                    <div id="supportDropdownMenu" class="fixed mt-3 w-32 bg-white rounded-lg shadow-lg border border-gray-200 z-[100] hidden overflow-hidden">
                        <div class="flex">
                            <!-- Phone Icon -->
                            @if(!empty($companyDetails->whatsappLink))
                            <a href="tel:{{ $companyDetails->whatsappLink }}" class="w-1/2 flex flex-col items-center justify-center py-3 hover:bg-blue-50 transition-colors border-r border-gray-200 group">
                                <svg class="h-6 w-6 text-blue-600 group-hover:text-blue-700 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <p class="text-xs text-gray-500 font-medium">Call</p>
                            </a>
                            @endif
                            <!-- Email Icon -->
                            @if(!empty($companyDetails->emailLink))
                            <a href="mailto:{{ $companyDetails->emailLink }}" class="w-1/2 flex flex-col items-center justify-center py-3 hover:bg-green-50 transition-colors group">
                                <svg class="h-6 w-6 text-green-600 group-hover:text-green-700 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <p class="text-xs text-gray-500 font-medium">Mail</p>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- Wishlist Icon (Hidden on Mobile) -->
                @auth
                    @php
                        $wishlistCount = DB::table('wishlist')
                            ->where('user_id', Auth::id())
                            ->where('status', 1)
                            ->count();
                    @endphp
                    <a href="{{ route('wishlist') }}" class="relative flex items-center text-gray-700 hover:text-blue-600 transition-colors hidden md:flex">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                        @if($wishlistCount > 0)
                            <span class="absolute top-[-4px] right-[-4px] bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center cart-count-badge" style="font-size: 10px;">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    </a>
                @else
                    <button class="relative flex items-center text-gray-700 hover:text-blue-600 transition-colors open-login-modal hidden md:flex">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </button>
                @endauth
                <!-- Shopping Cart Icon (Hidden on Mobile) -->
                @auth
                    @php
                        $cartCount = DB::table('cart')
                            ->where('user_id', Auth::id())
                            ->where('status', 1)
                            ->count();
                    @endphp
                    <a href="{{ route('cart') }}" class="relative flex items-center text-gray-700 hover:text-blue-600 transition-colors hidden md:flex">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"></path>
                        </svg>      
                        @if($cartCount > 0)
                            <span class="absolute top-[-4px] right-[-4px] bg-green-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center cart-count-badge" style="font-size: 10px;">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                @else
                    <button class="relative flex items-center text-gray-700 hover:text-blue-600 transition-colors open-login-modal hidden md:flex">
                        <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"></path>
                        </svg>
                    </button>
                @endauth
                <!-- User Profile / Login Icon -->
                @auth
                    <div class="relative">
                        <button id="profileDropdownButton" class="flex items-center text-gray-700 hover:text-blue-600 transition-colors focus:outline-none" data-dropdown="profile">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </button>
                        <div id="profileDropdownMenu" class="fixed mt-3 w-44 bg-white rounded-lg shadow-lg border border-gray-100 z-[100] hidden">
                            <ul class="text-sm text-gray-800">
                                <li>
                                    <a href="{{ route('custProfile') }}" class="block px-4 py-2 hover:bg-gray-100 rounded-t-lg">{{ __('messages.my_profile') }}</a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-start px-4 py-2 hover:bg-gray-100 rounded-b-lg">
                                            {{ __('messages.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                @else
                    <button class="flex items-center text-gray-700 hover:text-blue-600 transition-colors open-login-modal">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </button>
                @endauth
            </div>
        </div>
    </div>
    <!-- Mobile Search (Hidden by Default) -->
    <div id="mobileSearch" class="md:hidden w-full px-4 py-3 bg-white border-t border-gray-100 hidden">
        <form action="{{ route('search.products') }}" method="GET" class="relative w-full overflow-visible">
            <div class="relative flex items-center w-full">
                <input type="text" id="mobileSearchQuery" name="query" class="w-full ps-10 pe-10 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 text-start" placeholder="{{ __('messages.search_placeholder') }}">
                <div class="absolute inset-y-0 start-0 ps-3 flex items-center pointer-events-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>
                <button type="button" class="absolute inset-y-0 end-0 pe-3 flex items-center search-icon text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </button>
                <button type="button" class="absolute inset-y-0 end-0 pe-8 flex items-center clear-search-icon text-gray-400 hover:text-gray-600 hidden">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 8.586L6.707 5.293a1 1 0 00-1.414 1.414L8.586 10l-3.293 3.293a1 1 0 101.414 1.414L10 11.414l3.293 3.293a1 1 0 001.414-1.414L11.414 10l3.293-3.293a1 1 0 00-1.414-1.414L10 8.586z"/>
                    </svg>
                </button>
            </div>
            <div id="mobileSearchResults" class="fixed mt-1 bg-white z-[100] hidden w-[calc(100%-2rem)] rounded-lg shadow-lg border border-gray-100 transition-opacity duration-200"></div>
        </form>
    </div>
</header>
<!-- Mobile Navbar-->
<nav class="fixed bottom-0 left-0 w-full bg-white shadow-t-md z-40 md:hidden" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="flex justify-around py-2">
        <!-- Home -->
        <a href="{{ route('home') }}" class="flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="text-xs font-medium">{{ __('messages.home') }}</span>
        </a>
        <!-- Categories -->
        <a href="{{ route('category') }}" class="flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            <span class="text-xs font-medium">{{ __('messages.categories') }}</span>
        </a>
        <!-- Wishlist -->
        @auth
            @php
                $wishlistCount = DB::table('wishlist')
                    ->where('user_id', Auth::id())
                    ->where('status', 1)
                    ->count();
            @endphp
            <a href="{{ route('wishlist') }}" class="relative flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span class="text-xs font-medium">{{ __('messages.wishlist') }}</span>
                @if($wishlistCount > 0)
                    <span class="absolute top-[-4px] right-[-4px] bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center cart-count-badge" style="font-size: 10px;">
                        {{ $wishlistCount }}
                    </span>
                @endif
            </a>
        @else
            <button class="relative flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors open-login-modal">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                </svg>
                <span class="text-xs font-medium">{{ __('messages.wishlist') }}</span>
            </button>
        @endauth
        <!-- Bag (Cart) -->
        @auth
            @php
                $cartCount = DB::table('cart')
                    ->where('user_id', Auth::id())
                    ->where('status', 1)
                    ->count();
            @endphp
            <a href="{{ route('cart') }}" class="relative flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"></path>
                </svg>
                <span class="text-xs font-medium">{{ __('messages.bag') }}</span>
                @if($cartCount > 0)
                    <span class="absolute top-[-4px] right-[-4px] bg-green-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center cart-count-badge" style="font-size: 10px;">
                        {{ $cartCount }}
                    </span>
                @endif
            </a>
        @else
            <button class="relative flex flex-col items-center text-gray-700 hover:text-blue-600 transition-colors open-login-modal">
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"></path>
                </svg>
                <span class="text-xs font-medium">{{ __('messages.bag') }}</span>
            </button>
        @endauth
    </div>
</nav>
<!-- Login Modal -->
<div id="signupModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black bg-opacity-75" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8 relative mx-4 transform transition-all duration-300">
        <!-- Close button -->
        <button id="closeModal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-900 text-2xl transition-colors duration-200">×</button>
        <h2 class="text-2xl font-bold text-gray-900 mb-2 text-start">{{ __('messages.welcome_back') }}</h2>
        <p class="text-sm text-gray-600 mb-6 text-start">{{ __('messages.sign_in') }}</p>
        <form id="signupForm" action="" method="POST" class="space-y-6">
            <!-- OTP Section -->
            <div id="otpSection" class="space-y-4">
                <!-- Login type selector -->
                <div class="flex mb-2 border rounded-lg overflow-hidden">
                    <button type="button" id="phoneTabBtn" class="w-1/2 py-2 text-center text-sm font-medium bg-black text-white">{{ __('messages.phone') }}</button>
                    <button type="button" id="emailTabBtn" class="w-1/2 py-2 text-center text-sm font-medium bg-white text-gray-700">{{ __('messages.email') }}</button>
                </div>
                <!-- Phone number input -->
                <div id="phoneInputSection">
                    <label for="phone" class="block text-sm font-medium text-start">{{ __('messages.mobile_number') }}</label>
                    <input type="text" id="phone" placeholder="{{ __('messages.enter_mobile_number') }}" required
                           class="w-full p-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-start">
                </div>
                <!-- Email input (initially hidden) -->
                <div id="emailInputSection" class="hidden">
                    <label for="email" class="block text-sm font-medium text-start">{{ __('messages.email_address') }}</label>
                    <input type="email" id="email" placeholder="{{ __('messages.enter_email_address') }}"
                           class="w-full p-3 mt-1 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black text-start">
                </div>
            </div>
            <!-- OTP Verification Section (initially hidden) -->
            <div id="otpVerificationSection" class="hidden space-y-4">
                <div class="bg-gray-100 p-4 rounded-lg text-start">
                    <p class="text-sm">{{ __('messages.otp_sent_to') }} <span id="otpSentTo" class="font-medium"></span></p>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-start">{{ __('messages.enter_otp') }}</label>
                    <div class="flex justify-between gap-2">
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                        <input type="text" maxlength="1" class="otp-input w-1/6 h-12 text-center text-xl border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-black focus:border-black" />
                    </div>
                    <input type="hidden" id="fullOtp" name="otp" />
                </div>
                <!-- Resend OTP -->
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">{{ __('messages.didnt_receive_otp') }}</span>
                    <button type="button" id="resendOtpBtn" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        {{ __('messages.resend_otp') }}
                    </button>
                </div>
            </div>
            <!-- Single action button that changes based on context -->
            <button type="button" id="actionBtn" class="w-full bg-black text-white py-3 rounded-lg font-medium hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                {{ __('messages.send_otp') }}
            </button>
            <!-- Terms and Conditions -->
            <div class="text-xs text-center text-gray-500">
                {{ __('messages.by_continuing') }}
                <a href="{{ route('terms') }}" class="text-gray-500 hover:underline">{{ __('messages.terms_of_service') }}</a>
                {{ __('messages.and') }}
                <a href="{{ route('privacy-policy') }}" class="text-gray-500 hover:underline">{{ __('messages.privacy_policy') }}</a>
            </div>
        </form>
    </div>
</div>
<!-- Offers Popup Modal -->
<div id="offersPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[9999] flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full relative overflow-hidden my-auto">
        <button onclick="closeOffersPopup()" class="absolute top-4 right-4 z-10 text-gray-400 hover:text-gray-600 transition-colors bg-white rounded-full p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <div class="relative">
            <div id="offersSlider" class="overflow-hidden">
                <div id="slidesContainer" class="flex transition-transform duration-500 ease-in-out">
                </div>
            </div>
            <!-- Navigation Arrows -->
            <button onclick="previousSlide()" id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white bg-opacity-80 hover:bg-opacity-100 rounded-full p-2 shadow-lg transition-all hidden">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button onclick="nextSlide()" id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white bg-opacity-100 hover:bg-opacity-100 rounded-full p-2 shadow-lg transition-all hidden">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
            <!-- Slide Indicators -->
            <div id="slideIndicators" class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
            </div>
        </div>
    </div>
</div>
<script>
    // Clear sessionStorage flag on login/logout
    @if(session('clear_offers_popup_flag'))
        sessionStorage.removeItem('offersPopupShown');
    @endif
    // Show popup on page load based on conditions - ONLY ON HOME PAGE
    document.addEventListener('DOMContentLoaded', function() {
        // Check if current page is home page
        const isHomePage = window.location.pathname === '/' || window.location.pathname === '/home';
        if (!isHomePage) {
            return; // Exit if not on home page
        }
        @auth
            // For authenticated users - show if within 90 days and haven't closed it this session
            @if(auth()->user()->created_at->diffInDays(now()) <= 90)
                const hasClosedPopup = sessionStorage.getItem('offersPopupShown');
                if (!hasClosedPopup) {
                    setTimeout(showOffersPopup, 1000);
                }
            @endif
        @else
            // For guests - always show popup on home page (every time)
            setTimeout(showOffersPopup, 1000);
        @endauth
    });
    // Support Popup Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const supportButton = document.getElementById('supportDropdownButton');
        const supportMenu = document.getElementById('supportDropdownMenu');
        const closeSupportBtn = document.getElementById('closeSupportPopup');
        if(supportButton && supportMenu){
            // Toggle popup on button click
            supportButton.addEventListener('click', function(e) {
                e.stopPropagation();
                supportMenu.classList.toggle('hidden');
                // Position the popup
                const rect = supportButton.getBoundingClientRect();
                const isRTL = document.dir === 'rtl' || document.documentElement.dir === 'rtl';
                if (isRTL) {
                    supportMenu.style.left = rect.left + 'px';
                } else {
                    supportMenu.style.right = (window.innerWidth - rect.right) + 'px';
                }
            });
            // Close popup when clicking the X button
            if (closeSupportBtn) {
                closeSupportBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    supportMenu.classList.add('hidden');
                });
            }
            // Close popup when clicking outside
            document.addEventListener('click', function(e) {
                if (!supportButton.contains(e.target) && !supportMenu.contains(e.target)) {
                    supportMenu.classList.add('hidden');
                }
            });
        }
    });
</script>
