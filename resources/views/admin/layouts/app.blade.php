@include('admin.layouts.header')
<!-- Navbar -->
<nav class="fixed top-0 {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} z-40 bg-white w-full border-b border-gray-200 shadow-sm {{ app()->getLocale() == 'ar' ? 'sm:mr-64' : 'sm:ml-64' }}">
    <div class="px-4 py-7 lg:px-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <button data-drawer-target="sidebar" data-drawer-toggle="sidebar" aria-controls="sidebar" type="button" class="inline-flex items-center p-2 text-sm text-gray-600 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                    </svg>
                </button>
            </div>
            <div class="flex items-center space-x-4 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                <!-- Shopping Button -->
                <a href="{{ route('home') }}" class="flex items-center text-gray-700 hover:text-blue-600 transition-colors">
                    <i data-lucide="shopping-bag" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                    <span class="text-sm font-medium hidden sm:inline-block">{{ __('messages.shopping') }}</span>
                </a>
                <!-- Profile Dropdown -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center text-gray-700 hover:text-blue-600 transition-colors focus:outline-none">
                        <i data-lucide="user" class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-1' : 'mr-1' }}"></i>
                        <span class="text-sm font-medium hidden sm:inline-block">{{ __('messages.profile') }}</span>
                        <i data-lucide="chevron-down" class="w-4 h-4 {{ app()->getLocale() == 'ar' ? 'mr-1' : 'ml-1' }}"></i>
                    </button>
                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.outside="open = false"
                         class="absolute {{ app()->getLocale() == 'ar' ? 'left-0' : 'right-0' }} mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50"
                         x-cloak>
                        <div class="py-1">
                            <div class="border-t border-gray-100"></div>
                            <a href="{{ route('admin.logout') }}" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">{{ __('messages.logout') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<!-- Sidebar -->
<aside id="sidebar" class="fixed top-0 {{ app()->getLocale() == 'ar' ? 'right-0' : 'left-0' }} z-50 w-56 h-screen transition-transform {{ app()->getLocale() == 'ar' ? 'translate-x-full' : '-translate-x-full' }} sm:translate-x-0 shadow-lg bg-gray-900 text-white">
    <!-- Logo section -->
    <div class="flex justify-center items-center py-4 border-b border-gray-700">
        <a href="/" class="flex items-center">
            <img src="{{ asset('images/customization/company/' . $companyDetails->companyLogo) }}" alt="{{ $companyDetails->companyName }}" class="h-11">
        </a>
    </div>
    <!-- Navigation -->
    <div class="h-[calc(100vh-80px)] overflow-y-auto px-2 py-4">
        @if(session('role') == 1)
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('admin.dashboard.view') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/dashboard') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 md:w-6 md:h-6 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="7" height="9" x="3" y="3" rx="1"></rect>
                            <rect width="7" height="5" x="14" y="3" rx="1"></rect>
                            <rect width="7" height="9" x="14" y="12" rx="1"></rect>
                            <rect width="7" height="5" x="3" y="16" rx="1"></rect>
                        </svg>
                        <span>{{ __('messages.dashboard') }}</span>
                    </a>
                </li>
                <!-- Catalog Section -->
                <li>
                    <a href="{{ route('admin.category') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/category') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        <span>{{ __('messages.navbar_categories') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.subCategory') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/subCategory*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-9l-2-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/>
                            <path d="M10 13h8a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-8a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1z"/>
                        </svg>
                        <span>{{ __('messages.subcategories') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/products*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                        </svg>
                        <span>{{ __('messages.products') }}</span>
                    </a>
                </li>
                <li>
                <li>
                    <a href="{{ route('admin.sizetypes.index') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/size-types') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 6H3"></path>
                            <path d="M21 12H3"></path>
                            <path d="M21 18H3"></path>
                            <path d="M3 6V18"></path>
                            <path d="M21 6V18"></path>
                        </svg>
                        <span>{{ __('messages.size') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/orders*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <path d="M3 6h18"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        <span>{{ __('messages.orders') }}</span>
                    </a>
                </li>
                <!-- Offers -->
                <li>
                    <a href="{{ route('admin.coupon') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/coupon*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9a3 3 0 1 1 0 6v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a3 3 0 1 1 0-6V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3z"/>
                            <path d="M9 9h.01M9 15h.01M15 9h.01M15 15h.01"/>
                        </svg>
                        <span>{{ __('messages.coupon') }}</span>
                    </a>
                </li>
                <!-- Tax -->
                <li>
                    <a href="{{ route('admin.tax') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/tax*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 2l6 2 6-2M12 4v14m-7 4h14M5 10l2 5 2-5m10 0l-2 5-2-5" />
                        </svg>
                        <span>{{ __('messages.tax') }}</span>
                    </a>
                </li>
                <!-- Vendor -->
                <li>
                    <a href="{{ route('admin.vendor') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/vendor*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/>
                            <path d="M3 9V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v4"/>
                            <path d="M3 9l2.2-3.3a1 1 0 0 1 1.7 0L8.8 9"/>
                            <path d="M8.8 9l1.9-2.8a1 1 0 0 1 1.7 0l1.9 2.8"/>
                            <path d="M15.3 9l1.9-2.8a1 1 0 0 1 1.7 0L21 9"/>
                            <path d="M9 15l3 3m0-3l-3 3"/>
                        </svg>
                        <span>{{ __('messages.vendor') }}</span>
                    </a>
                </li>
                <!-- Home Config -->
                <li>
                    <a href="{{ route('home.config') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('home-configuration') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                            <polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>{{ __('messages.customize_page') }}</span>
                    </a>
                </li>
                <!-- Company Config -->
                <li>
                    <a href="{{ route('admin.configuration') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/configuration') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l-.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                        <span>{{ __('messages.configuration') }}</span>
                    </a>
                </li>
                <!-- Offers Config -->
                <li>
                    <a href="{{ route('admin.offers') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/offers') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-5 h-5 text-blue-400" 
                            viewBox="0 0 24 24" 
                            fill="none" 
                            stroke="currentColor" 
                            stroke-width="2" 
                            stroke-linecap="round" 
                            stroke-linejoin="round">
                            <line x1="19" y1="5" x2="5" y2="19"/>
                            <circle cx="6.5" cy="6.5" r="2.5"/>
                            <circle cx="17.5" cy="17.5" r="2.5"/>
                        </svg>
                        <span>{{ __('messages.offers') }}</span>
                    </a>
                </li>
                <!-- Pincode Offers Config -->
                <li>
                    <a href="{{ route('admin.pincode.offers') }}"
                    class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 
                    {{ Request::is('admin/pincode-offers*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} 
                    {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-blue-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10z"/>
                            <circle cx="12" cy="11" r="2.5"/>
                        </svg>

                        <span>{{ __('messages.pincode_offers') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/reviews*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span>{{ __('messages.reviews') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.combo.offers') }}"
                    class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200
                    {{ Request::is('admin/combo-offers*')
                        ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md'
                        : 'hover:bg-gray-800 hover:scale-[1.02]' }}
                    {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <!-- Combo Offers Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-5 h-5 text-blue-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="2" y="7" width="20" height="14" rx="2"/>
                            <path d="M12 7v14"/>
                            <path d="M2 12h20"/>
                            <path d="M7 7a3 3 0 1 1 5-3 3 3 0 1 1 5 3"/>
                        </svg>
                        <span>{{ __('messages.combo_offers') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.colors.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200
                            {{ Request::is('admin/colors*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }}
                            {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <!-- Color Palette Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="13" cy="13" r="8"/>
                            <circle cx="7" cy="7" r="4"/>
                            <path d="M17 17l-4-4"/>
                            <path d="M8 8l-4 4"/>
                            <circle cx="17" cy="9" r="2" fill="#FF0000"/>
                            <circle cx="9" cy="17" r="2" fill="#00FF00"/>
                            <circle cx="15" cy="15" r="2" fill="#0000FF"/>
                        </svg>
                        <span>{{ __('messages.color') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.stock-monitor.index') }}"
                    class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200
                            {{ Request::is('admin/stock-monitor*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }}
                            {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        {{-- Stock / Inventory icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 3h18v4H3z"/>
                            <path d="M3 10h18v4H3z"/>
                            <path d="M3 17h18v4H3z"/>
                            <circle cx="18" cy="5"  r="2" fill="#ef4444" stroke="none"/>
                            <circle cx="18" cy="12" r="2" fill="#eab308" stroke="none"/>
                            <circle cx="18" cy="19" r="2" fill="#22c55e" stroke="none"/>
                        </svg>
                        <span>Stock Monitor</span>
                    </a>
                </li>
            </ul>
        @elseif(session('role') == 2)
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{ route('admin.products') }}" class="flex items-center space-x-3 p-3 rounded-md transition-all duration-200 {{ Request::is('admin/products*') ? 'bg-gradient-to-r from-blue-600 to-blue-800 shadow-md' : 'hover:bg-gray-800 hover:scale-[1.02]' }} {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <path d="M3 6h18"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        <span>{{ __('messages.products') }}</span>
                    </a>
                </li>
            </ul>
        @endif
    </div>
</aside>
<!-- Main content area -->
<main class="p-6 {{ app()->getLocale() == 'ar' ? 'sm:mr-56' : 'sm:ml-56' }} pt-20">
    @yield('content')
</main>
<!-- Footer -->
<footer class="relative w-full text-center py-4 text-black {{ app()->getLocale() == 'ar' ? 'sm:pr-64' : 'sm:pl-64' }}">
    <p class="text-base text-black">{!! __('messages.developed_by') !!}</p>
</footer>
@include('admin.layouts.footer')
@yield('scripts')
</body>
</html>