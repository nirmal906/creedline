@extends('layouts.app')
@section('content')
<div class="mx-auto px-4 md:px-20 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-gray-700 transition">Home</a>
        <svg class="w-4 h-4 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-700 font-medium">My Profile</span>
    </nav>
    <div class="flex flex-col md:flex-row gap-6 md:items-stretch">
        <!-- Sidebar - Desktop -->
        <aside class="w-full md:w-1/4 desktopSidebar">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 h-full">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">Hello!</h2>
                <p class="text-sm text-gray-600 mb-6 break-words">
                    @if(isset($user->email) && $user->email)
                        {{ $user->email }}
                    @else
                        Email not available
                    @endif
                </p>
                <!-- Navigation Links -->
                <nav class="space-y-2 hidden md:block">
                    <a href="#profile" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg transition tab-btn active-tab bg-black text-white" 
                       data-tab="profile-tab">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profile</span>
                    </a>
                    <a href="#orders" id="orders-tab-btn" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg transition tab-btn {{ request()->query('tab') == 'orders' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="orders-tab">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Orders</span>
                    </a>
                    <a href="#addresses" id="addresses-tab-btn" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg transition tab-btn {{ request()->query('tab') == 'addresses' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="addresses-tab">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Addresses</span>
                    </a>
                    <a href="#reviews" id="reviews-tab-btn" 
                       class="flex items-center gap-3 px-4 py-3 rounded-lg transition tab-btn {{ request()->query('tab') == 'reviews' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="reviews-tab">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <span>My Reviews</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 px-4 py-3 w-full text-gray-700 hover:bg-gray-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </nav>
                <!-- Legal Links - Desktop -->
                <div class="mt-auto pt-6 border-t border-gray-200 hidden md:block">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Legal</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/terms" class="text-gray-600 hover:text-gray-900 transition">Terms of use</a></li>
                        <li><a href="/privacy" class="text-gray-600 hover:text-gray-900 transition">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </aside>
        <!-- Main Content Area -->
        <main class="w-full md:w-3/4">
            <!-- Mobile Navigation Tabs -->
            <div class="md:hidden bg-white rounded-lg shadow-sm border border-gray-200 p-2 mb-6 overflow-x-auto">
                <div class="flex gap-2 min-w-max">
                    <a href="#profile" 
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm whitespace-nowrap transition tab-btn-mobile active-tab bg-black text-white" 
                       data-tab="profile-tab">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profile</span>
                    </a>
                    <a href="#orders" id="orders-tab-btn-mobile" 
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm whitespace-nowrap transition tab-btn-mobile {{ request()->query('tab') == 'orders' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="orders-tab">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span>Orders</span>
                    </a>
                    <a href="#addresses" id="addresses-tab-btn-mobile" 
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm whitespace-nowrap transition tab-btn-mobile {{ request()->query('tab') == 'addresses' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="addresses-tab">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Addresses</span>
                    </a>
                    <a href="#reviews" id="reviews-tab-btn-mobile" 
                       class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm whitespace-nowrap transition tab-btn-mobile {{ request()->query('tab') == 'reviews' ? 'bg-black text-white' : 'text-gray-700 hover:bg-gray-50' }}" 
                       data-tab="reviews-tab">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <span>Reviews</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline-block">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm whitespace-nowrap transition text-gray-700 hover:bg-gray-50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
            <div class="tab-content">
                <!-- Profile Tab -->
                <div id="profile-tab" class="tab-pane">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 min-h-[500px]">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">Account Information</h2>
                        <form id="custProfileForm">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <!-- First Name -->
                                <div>
                                    <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        First Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="first_name" 
                                           name="first_name" 
                                           value="{{ $user->first_name ?? '' }}" 
                                           placeholder="Enter first name" 
                                           required
                                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5" />
                                    <p class="mt-1 text-sm text-red-600 hidden" id="first_name_error"></p>
                                </div>
                                <!-- Last Name -->
                                <div>
                                    <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Last Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="last_name" 
                                           name="last_name" 
                                           value="{{ $user->last_name ?? '' }}" 
                                           placeholder="Enter last name" 
                                           required
                                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5" />
                                    <p class="mt-1 text-sm text-red-600 hidden" id="last_name_error"></p>
                                </div>
                                <!-- Email -->
                                <div>
                                    <div class="flex justify-between items-center mb-2">
                                        <label class="text-sm font-medium text-gray-700">Email</label>
                                        @if($user->email)
                                            <span class="text-xs text-gray-500">Not editable</span>
                                        @endif
                                    </div>
                                    <input type="email" 
                                           name="email" 
                                           value="{{ $user->email ?? '' }}" 
                                           placeholder="Email" 
                                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5" 
                                           @if($user->email) readonly @endif />
                                </div>
                                <!-- Phone -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                                    <input type="tel" 
                                           name="mobile" 
                                           value="{{ $user->mobile ?? '' }}" 
                                           placeholder="Phone number" 
                                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5" 
                                           @if($user->mobile) readonly @endif />
                                </div>
                                <!-- Date of Birth -->
                                <div>
                                    <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                    <input type="date" 
                                           id="date_of_birth" 
                                           name="date_of_birth" 
                                           value="{{ $user->date_of_birth ?? '' }}" 
                                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-gray-500 focus:border-gray-500 block w-full p-2.5" />
                                </div>
                                <!-- Gender -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-3">Gender</label>
                                    <div class="flex items-center gap-6">
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" 
                                                   name="gender" 
                                                   value="1" 
                                                   {{ isset($user->gender) && $user->gender == 1 ? 'checked' : '' }} 
                                                   class="w-4 h-4 text-gray-600 bg-gray-100 border-gray-300 focus:ring-gray-500 focus:ring-2" />
                                            <span class="ml-2 text-sm text-gray-700">Male</span>
                                        </label>
                                        <label class="flex items-center cursor-pointer">
                                            <input type="radio" 
                                                   name="gender" 
                                                   value="2" 
                                                   {{ isset($user->gender) && $user->gender == 2 ? 'checked' : '' }} 
                                                   class="w-4 h-4 text-gray-600 bg-gray-100 border-gray-300 focus:ring-gray-500 focus:ring-2" />
                                            <span class="ml-2 text-sm text-gray-700">Female</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Submit Button -->
                            <div class="mt-6">
                                <button type="submit" 
                                        id="submitBtn" 
                                        class="text-white bg-black hover:bg-gray-900 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-6 py-2.5 focus:outline-none transition-all duration-200">
                                    <span id="submitBtnText">Update Profile</span>
                                    <svg id="submitBtnLoader" class="hidden inline w-4 h-4 ml-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                </button>
                            </div>
                            <!-- Delete Account Section -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800 mb-2">Danger Zone</h3>
                                <p class="text-sm text-gray-600 mb-4">Once you delete your account, there is no going back. Please be certain.</p>
                                <button type="button" 
                                        id="deleteAccountBtn" 
                                        class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-6 py-2.5 focus:outline-none transition-all duration-200 inline-flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete My Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- Orders Tab -->
                <div id="orders-tab" class="tab-pane {{ request()->query('tab') == 'orders' ? '' : 'hidden' }}">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 min-h-[500px]">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">Orders</h2>
                        @if($orders->isEmpty())
                            <!-- Empty State -->
                            <div class="py-12 text-center">
                                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
                                <p class="text-gray-500 mb-6">Looks like you haven't placed any orders yet.</p>
                                <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-2.5 bg-black text-white rounded-lg hover:bg-gray-800 transition font-medium">
                                    <span>Start Shopping</span>
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>
                        @else
                            <!-- Search Input -->
                            <div class="mb-6">
                                <input type="text" placeholder="Search orders..." onkeyup="filterOrders(this)" 
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent transition" />
                            </div>
                            <!-- Order List -->
                            <div class="space-y-4 max-h-96 overflow-y-auto pr-2" id="orderList">
                                @foreach($orders as $order)
                                    <div class="order-item border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition">
                                        <div class="flex justify-between items-start mb-2">
                                            <div>
                                                <span class="font-medium text-gray-800">Order #{{ $order->order_number }}</span>
                                                <div class="text-sm text-gray-600 mt-1">Total: {{$companyDetails->price_type}}{{ $order->final_amount }}</div>
                                            </div>
                                            <button class="text-sm text-gray-500 hover:text-gray-700 font-medium view-order-btn" data-order-id="{{ $order->id }}">
                                                View Details →
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <!-- Addresses Tab -->
                <div id="addresses-tab" class="tab-pane {{ request()->query('tab') == 'addresses' ? '' : 'hidden' }}">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 min-h-[500px]">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">Addresses</h2>
                        <div id="addressContainer" class="space-y-4">
                            @foreach ($address as $addr)
                                @php
                                    $companyCountry = json_decode($companyDetails->country, true);
                                @endphp
                                @if(
                                    (count($companyCountry) === 1 && $companyCountry[0] === '1' && $addr->country_code === '+91') ||
                                    (count($companyCountry) === 1 && $companyCountry[0] === '2' && $addr->country_code === '+974') ||
                                    (count($companyCountry) === 1 && $companyCountry[0] === '3' && $addr->country_code === '+30') ||
                                    (count($companyCountry) >= 2)
                                )
                                    <div class="border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition" id="addressDiv_{{$addr->id}}">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-800">
                                                    {{ $addr->type == 1 ? 'Home' : ($addr->type == 2 ? 'Office' : 'Apartment') }}
                                                </h3>
                                                <span class="text-sm text-gray-500">
                                                    {{ $addr->country_code == '+974' ? 'Qatar' : ($addr->country_code == '+30' ? 'Greece' : 'India') }}
                                                </span>
                                            </div>
                                            <div class="flex gap-3">
                                                <button class="text-gray-600 hover:text-gray-700 text-sm font-medium edit-address-btn" data-id="{{ $addr->id }}">Edit</button>
                                                <button class="text-red-600 hover:text-red-700 delete-address-btn" data-id="{{ $addr->id }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-600 leading-relaxed">
                                            @if($addr->country_code == '+974')
                                                @if($addr->type == 1)
                                                    Zone: {{ $addr->zone_no }}, Street: {{ $addr->street_name }}, House: {{ $addr->house_no }}<br>
                                                    {{ $addr->special_directives }}
                                                @elseif($addr->type == 3)
                                                    Zone: {{ $addr->zone_no }}, Street: {{ $addr->street_name }}<br>
                                                    Building: {{ $addr->building_name }}, Floor: {{ $addr->floor }}, Apt: {{ $addr->apartment_no }}<br>
                                                    {{ $addr->special_directives }}
                                                @else
                                                    Zone: {{ $addr->zone_no }}, Street: {{ $addr->street_name }}<br>
                                                    Building: {{ $addr->building_name }}, Floor: {{ $addr->floor }}, Office: {{ $addr->office_no }}<br>
                                                    {{ $addr->special_directives }}
                                                @endif
                                            @elseif($addr->country_code == '+30')
                                                @if($addr->type == 1)
                                                    {{ $addr->house_no }}, {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @elseif($addr->type == 3)
                                                    {{ $addr->building_name }}, Apt {{ $addr->apartment_no }}, Floor {{ $addr->floor }}<br>
                                                    {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @else
                                                    {{ $addr->building_name }}, Office {{ $addr->office_no }}, Floor {{ $addr->floor }}<br>
                                                    {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @endif
                                            @else
                                                @if($addr->type == 1)
                                                    {{ $addr->house_no }}, {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @elseif($addr->type == 3)
                                                    {{ $addr->building_name }}, Apt {{ $addr->apartment_no }}, Floor {{ $addr->floor }}<br>
                                                    {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @else
                                                    {{ $addr->building_name }}, Office {{ $addr->office_no }}, Floor {{ $addr->floor }}<br>
                                                    {{ $addr->street_name }}, {{ $addr->area_locality }}<br>
                                                    {{ $addr->city }}, {{ $addr->state }} - {{ $addr->pin_code }}<br>
                                                    {{ $addr->special_directives }}
                                                @endif
                                            @endif
                                        </p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <!-- Add New Address Button -->
                        <button class="mt-6 flex items-center text-gray-600 hover:text-gray-700 font-medium add-address-btn">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                            </svg>
                            Add New Address
                        </button>
                    </div>
                </div>
                <!-- Reviews Tab -->
                <div id="reviews-tab" class="tab-pane {{ request()->query('tab') == 'reviews' ? '' : 'hidden' }}">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 min-h-[500px]">
                        <h2 class="text-xl font-semibold text-gray-800 mb-6">My Reviews</h2>
                        <!-- Search and Filter -->
                        <div class="flex flex-col sm:flex-row gap-3 mb-6">
                            <input type="text" id="searchReviews" placeholder="Search your reviews..." 
                                   class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition" />
                            <select id="filterReviewStatus" class="px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                                <option value="all">All Reviews</option>
                                <option value="1">Approved</option>
                                <option value="0">Pending</option>
                                <option value="2">Rejected</option>
                            </select>
                        </div>
                        <!-- Reviews List -->
                        <div id="reviewsList" class="space-y-4 max-h-96 overflow-y-auto">
                            <div class="text-center py-12 text-gray-500">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                </svg>
                                <p>Loading your reviews...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Legal Links - Mobile -->
            <div class="mt-8 pt-6 border-t border-gray-200 md:hidden">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Legal</h3>
                <ul class="flex flex-wrap gap-4 text-sm">
                    <li><a href="/terms" class="text-gray-600 hover:text-gray-900 transition">Terms of use</a></li>
                    <li><a href="/privacy" class="text-gray-600 hover:text-gray-900 transition">Privacy Policy</a></li>
                </ul>
            </div>
        </main>
    </div>
</div>
<!-- Order Details Modal -->
<div id="orderModal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm"></div>    
    <div class="relative p-4 w-full max-w-5xl max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">Order Details</h3>
                <button type="button" data-modal-hide="orderModal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" onclick="closeOrderModal()">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div id="orderContent" class="space-y-4 max-h-[calc(100vh-200px)] overflow-y-auto">
                <div class="text-center p-12 text-gray-500">
                    <svg class="w-8 h-8 mx-auto mb-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <p>Loading order details...</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Hidden button to open the Address modal - REQUIRED for your current JS code -->
<button id="addressModalTrigger"
        data-modal-target="addressEditModal"
        data-modal-toggle="addressEditModal"
        type="button"
        class="hidden">
    Open Address Modal
</button>
<!-- Address Edit Modal -->
<div id="addressEditModal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-5xl max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">Edit Address</h3>
                <button type="button" data-modal-hide="addressEditModal" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5 space-y-4 max-h-[calc(100vh-200px)] overflow-y-auto">
                <form id="addressEditForm" method="POST" action="{{ route('address.update') }}" class="space-y-5">
                    @csrf
                    <input type="hidden" id="hiddenAddId" name="hiddenAddId">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name*</label>
                            <input type="text" name="name" placeholder="John Doe" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email*</label>
                            <input type="email" name="email" placeholder="john@example.com" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mobile number*</label>
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                            <select id="country_code" name="country_code" class="px-3 py-2 bg-gray-50 border-r border-gray-300 focus:outline-none">
                                @if(in_array('1', json_decode($companyDetails->country, true)))
                                    <option value="+91">+91</option>
                                @endif
                                @if(in_array('2', json_decode($companyDetails->country, true)))
                                    <option value="+974">+974</option>
                                @endif
                                @if(in_array('3', json_decode($companyDetails->country, true)))
                                    <option value="+30">+30</option>
                                @endif
                            </select>
                            <input type="tel" name="mobile" placeholder="Enter mobile number" class="border border-gray-300 flex-1 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Country*</label>
                        <select id="country_select" name="country" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @if(in_array('1', json_decode($companyDetails->country, true)))
                                <option value="India">India</option>
                            @endif
                            @if(in_array('2', json_decode($companyDetails->country, true)))
                                <option value="Qatar">Qatar</option>
                            @endif
                            @if(in_array('3', json_decode($companyDetails->country, true)))
                                <option value="Greece">Greece</option>
                            @endif
                        </select>
                    </div>
                    <div class="flex items-center gap-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="type" value="1" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500" checked>
                            <span class="ml-2 text-gray-700">Home</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="type" value="3" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Apartment</span>
                        </label>
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="type" value="2" class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                            <span class="ml-2 text-gray-700">Office</span>
                        </label>
                    </div>
                    <div id="dynamic_fields" class="grid grid-cols-1 sm:grid-cols-2 gap-4"></div>
                    <div class="flex items-center justify-between py-3">
                        <span class="text-sm font-medium text-gray-700">Make this as default</span>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="default_add" value="1" class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-300 rounded-full peer-checked:bg-blue-600 transition-all"></div>
                            <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
                        </label>
                    </div>
                    <button type="submit" class="w-full bg-gray-900 text-white font-semibold py-3 rounded-lg hover:bg-gray-800 focus:ring-4 focus:ring-gray-300 transition">
                        Save Address
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Delete Account Confirmation Modal -->
<div id="deleteAccountModal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="absolute inset-0 bg-black bg-opacity-60 backdrop-blur-sm"></div>    
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-white rounded-lg shadow">
            <!-- Modal Header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                <h3 class="text-xl font-semibold text-gray-600">Delete Account</h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" onclick="closeDeleteModal()">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="p-4 md:p-5">
                <!-- Warning Icon -->
                <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h4 class="text-lg font-semibold text-center text-gray-900 mb-3">Are you absolutely sure?</h4>
                <!-- OTP Verification Step -->
                <div id="otpStep" class="hidden">
                    <p class="text-sm text-gray-600 mb-3">We've sent an OTP to your mobile number for verification.</p>
                    <input type="text" 
                           id="deleteOtp" 
                           placeholder="Enter 6-digit OTP" 
                           maxlength="6"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-center text-lg tracking-widest mb-3">
                    <p class="text-xs text-gray-500 text-center">Didn't receive? <button type="button" id="resendOtpBtn" class="text-red-600 hover:text-red-700 font-medium">Resend OTP</button></p>
                </div>
                <!-- Action Buttons -->
                <div class="flex gap-3 mt-4">
                    <button type="button" 
                            onclick="closeDeleteModal()" 
                            class="flex-1 text-gray-700 bg-gray-100 hover:bg-gray-200 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none">
                        Cancel
                    </button>
                    <button type="button" 
                            id="confirmDeleteBtn" 
                            class="flex-1 text-white bg-black hover:bg-gray-700 focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 focus:outline-none inline-flex items-center justify-center">
                        <span id="deleteButtonText">Send OTP</span>
                        <svg id="deleteButtonLoader" class="hidden w-4 h-4 ml-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    let AppState = {
        countryCode: '+91',
        addressType: '1',
        companyCountry: @json(json_decode($companyDetails->country, true)),
        selectedRating: 0,
        currentReviewProductId: null,
        currentOrderId: null,
        currentOrderData: null,
        reviewedProducts: [] // Track reviewed products
    };
    
    // Load reviewed products on page load
    loadReviewedProducts();
    initializeCountrySettings();
    
    // Handle tab clicks (desktop)
    $('.tab-btn').on('click', function(e){
        e.preventDefault();
        const tabId = $(this).data('tab');
        switchTab(tabId);
        history.pushState(null, null, '#' + tabId.replace('-tab', ''));
        // Load reviews when reviews tab is clicked
        if(tabId === 'reviews-tab'){
            loadUserReviews();
        }
    });
    
    // Handle tab clicks (mobile)
    $('.tab-btn-mobile').on('click', function(e){
        e.preventDefault();
        const tabId = $(this).data('tab');
        switchTab(tabId);
        history.pushState(null, null, '#' + tabId.replace('-tab', ''));
        // Load reviews when reviews tab is clicked
        if(tabId === 'reviews-tab'){
            loadUserReviews();
        }
    });
    
    // Handle browser back/forward buttons
    $(window).on('hashchange', function(){
        const hash = window.location.hash.replace('#', '');
        if(hash){
            const tabId = hash + '-tab';
            switchTab(tabId);
            if(tabId === 'reviews-tab'){
                loadUserReviews();
            }
        }
    });
    
    // Check if reviews tab should be loaded on page load
    const currentHash = window.location.hash.replace('#', '');
    if(currentHash === 'reviews'){
        loadUserReviews();
    }
    
    // Profile Form Submit Handler
    $('#custProfileForm').on('submit', function(e){
        e.preventDefault();
        const formData        = new FormData(this);
        const submitBtn       = $('#submitBtn');
        const submitBtnText   = $('#submitBtnText');
        const submitBtnLoader = $('#submitBtnLoader');
        submitBtn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');
        submitBtnText.text('Updating...');
        submitBtnLoader.removeClass('hidden');
        fetch("{{ route('custSubmit') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                "Accept": "application/json"
            },
            body: formData
        })
        .then(response => {
            if(!response.ok){
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if(data.success){
                toastr.success(data.message || 'Profile updated successfully!');
                if(data.user && data.user.email){
                    $('.break-words').text(data.user.email);
                }
            } else {
                const errorMsg = data.message || 'Something went wrong. Please try again.';
                toastr.error(errorMsg);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            const errorMsg = 'An error occurred while updating your profile. Please try again.';
            toastr.error(errorMsg);
        })
        .finally(() => {
            submitBtn.prop('disabled', false).removeClass('opacity-75 cursor-not-allowed');
            submitBtnText.text('Update Profile');
            submitBtnLoader.addClass('hidden');
        });
    });
    
    // View Order Details
    $(document).on('click', '.view-order-btn', function(){
        const orderId = $(this).data('order-id');
        showOrder(orderId);
    });

    // Handle Write Review Button Click
    $(document).on('click', '.write-review-btn', function(){
        const productId    = $(this).data('product-id');
        const productName  = $(this).data('product-name');
        const productImage = $(this).data('product-image');
        const orderId      = $(this).data('order-id');
        const orderNumber  = $(this).data('order-number');
        showReviewForm(productId, productName, productImage, orderId, orderNumber);
    });

    // Handle Star Rating Click
    $(document).on('click', '.star-btn', function(e){
        e.preventDefault();
        const rating = parseInt($(this).data('rating'));
        AppState.selectedRating = rating;
        $('#rating').val(rating);
        updateStarDisplay(rating);
    });

    // Handle Image Preview
    $(document).on('change', '#reviewImages', function(){
        handleImagePreview(this);
    });

    // Handle Review Form Submit
    $(document).on('submit', '#reviewForm', function(e){
        handleReviewSubmit.call(this, e);
    });

    // Handle Back to Order Button
    $(document).on('click', '#backToOrderBtn, #backToOrderBtn2', function(){
        showOrderContent();
    });

    // Search and filter reviews
    $('#searchReviews').on('keyup', function(){
        filterReviews();
    });

    $('#filterReviewStatus').on('change', function(){
        filterReviews();
    });

    // Country code change
    $('#country_code').on('change', handleCountryCodeChange);
    
    // Country select change
    $('#country_select').on('change', handleCountrySelectChange);
    
    // Address type change
    $('input[name="type"]').on('change', handleAddressTypeChange);
    
    // Add address
    $(document).on('click', '.add-address-btn', openAddAddressModal);
    
    // Submit address form
    $('#addressEditForm').on('submit', handleAddressSubmit);
    
    // Edit address
    $(document).on('click', '.edit-address-btn', handleEditAddress);
    
    // Delete address
    $(document).on('click', '.delete-address-btn', handleDeleteAddress);

    let deleteAccountState = {
        otpSent: false,
        mobile: '{{ $user->mobile }}'
    };

    // Open delete modal
    $('#deleteAccountBtn').on('click', function(){
        openDeleteModal();
    });

    // Confirm delete / Send OTP / Verify OTP
    $('#confirmDeleteBtn').on('click', function(){
        if(!deleteAccountState.otpSent){
            // Send OTP
            sendDeleteOTP();
        }else{
            // Verify OTP and delete account
            verifyAndDeleteAccount();
        }
    });

    // Resend OTP
    $('#resendOtpBtn').on('click', function(){
        sendDeleteOTP();
    });

    // Close modal when clicking outside
    $('#deleteAccountModal').on('click', function(e){
        if(e.target === this){
            closeDeleteModal();
        }
    });

    // ============================================================================
    // DELETE ACCOUNT
    // ============================================================================
    function openDeleteModal(){
        $('#deleteAccountModal').removeClass('hidden').addClass('flex');
        document.body.style.overflow = 'hidden';
        deleteAccountState.otpSent = false;
        $('#otpStep').addClass('hidden');
        $('#deleteOtp').val('');
        $('#deleteButtonText').text('Send OTP');
    }

    function sendDeleteOTP(){
        const btn       = $('#confirmDeleteBtn');
        const btnText   = $('#deleteButtonText');
        const btnLoader = $('#deleteButtonLoader');
        btn.prop('disabled', true);
        btnText.text('Sending...');
        btnLoader.removeClass('hidden');
        $.ajax({
            url: "{{ route('account.delete.request') }}",
            method: 'POST',
            data: {
                mobile: deleteAccountState.mobile,
                _token: '{{ csrf_token() }}'
            },
            success: function(response){
                if(response.success){
                    toastr.success(response.message || 'OTP sent successfully');
                    deleteAccountState.otpSent = true;
                    $('#otpStep').removeClass('hidden');
                    btnText.text('Verify & Delete');
                    $('#deleteOtp').focus();
                }else{
                    toastr.error(response.message || 'Failed to send OTP');
                }
            },
            error: function(xhr){
                const message = xhr.responseJSON?.message || 'Error sending OTP';
                toastr.error(message);
            },
            complete: function(){
                btn.prop('disabled', false);
                btnLoader.addClass('hidden');
            }
        });
    }

    function verifyAndDeleteAccount(){
        const otp = $('#deleteOtp').val().trim();
        if(!otp || otp.length !== 6){
            toastr.error('Please enter a valid 6-digit OTP');
            return;
        }
        const btn       = $('#confirmDeleteBtn');
        const btnText   = $('#deleteButtonText');
        const btnLoader = $('#deleteButtonLoader');
        btn.prop('disabled', true);
        btnText.text('Deleting...');
        btnLoader.removeClass('hidden');
        $.ajax({
            url: "{{ route('account.delete.verify') }}",
            method: 'POST',
            data: {
                mobile: deleteAccountState.mobile,
                otp: otp,
                _token: '{{ csrf_token() }}'
            },
            success: function(response){
                if(response.success){
                    toastr.success(response.message || 'Account deleted successfully');
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 2000);
                }else{
                    toastr.error(response.message || 'Failed to delete account');
                    btn.prop('disabled', false);
                    btnText.text('Verify & Delete');
                    btnLoader.addClass('hidden');
                }
            },
            error: function(xhr){
                const message = xhr.responseJSON?.message || 'Error deleting account';
                toastr.error(message);
                btn.prop('disabled', false);
                btnText.text('Verify & Delete');
                btnLoader.addClass('hidden');
            }
        });
    }

    // ============================================================================
    // REVIEW FUNCTIONS
    // ============================================================================
    function loadReviewedProducts(){
        $.ajax({
            url: '{{ route("reviews.user") }}',
            method: 'GET',
            success: function(response){
                if(response.success){
                    AppState.reviewedProducts = response.reviews.map(r => r.product_id);
                }
            },
            error: function(xhr){
                console.error('Error loading reviewed products:', xhr);
            }
        });
    }

    function loadUserReviews(){
        $('#reviewsList').html(`
            <div class="text-center py-12 text-gray-500">
                <svg class="w-8 h-8 mx-auto mb-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <p>Loading your reviews...</p>
            </div>
        `);
        
        $.ajax({
            url: '{{ route("reviews.user") }}',
            method: 'GET',
            success: function(response){
                if(response.success){
                    AppState.reviewedProducts = response.reviews.map(r => r.product_id);
                    displayReviews(response.reviews);
                }
            },
            error: function(){
                $('#reviewsList').html('<p class="text-center text-red-500 py-8">Error loading reviews</p>');
            }
        });
    }

    function displayReviews(reviews){
        const reviewsList = $('#reviewsList');
        reviewsList.empty();
        
        if(reviews.length === 0){
            reviewsList.html(`
                <div class="text-center py-12 text-gray-500">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No reviews yet</h3>
                    <p class="text-gray-500 mb-6">You haven't written any reviews yet.</p>
                    <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-2.5 bg-black text-white rounded-lg hover:bg-gray-800 transition font-medium">
                        <span>Browse Products</span>
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            `);
            return;
        }
        
        reviews.forEach(review => {
            const statusBadge = getStatusBadge(review.status);
            const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
            const assetBase = "{{ asset('images/products') }}";
            
            reviewsList.append(`
                <div class="review-card border border-gray-200 rounded-lg p-4 hover:border-gray-300 transition" 
                     data-review-id="${review.id}" 
                     data-status="${review.status}"
                     data-product-name="${review.products_en || ''}"
                     data-review-text="${review.review_text || ''}">
                    <div class="flex gap-4">
                        <img src="${assetBase}/${review.product_image}" 
                             alt="${review.products_en}" 
                             class="w-20 h-20 object-cover rounded-lg border border-gray-200 flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex justify-between items-start mb-2 gap-2">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 truncate">${review.products_en}</h4>
                                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                                        <span class="text-yellow-400 text-lg">${stars}</span>
                                        <span class="text-xs text-gray-500">${formatDate(review.created_at)}</span>
                                    </div>
                                </div>
                                ${statusBadge}
                            </div>
                            ${review.title ? `<h5 class="font-medium text-gray-700 mb-1">${review.title}</h5>` : ''}
                            <p class="text-sm text-gray-600 mb-2 line-clamp-3">${review.review_text}</p>
                            ${review.admin_response ? `
                                <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mt-2 text-sm rounded">
                                    <p class="font-medium text-blue-800 mb-1">Response from Admin:</p>
                                    <p class="text-gray-700">${review.admin_response}</p>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `);
        });
    }

    function getStatusBadge(status){
        const statusInt = parseInt(status);
        const badges = {
            0: '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>',
            1: '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>',
            2: '<span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Rejected</span>'
        };
        return badges[statusInt] || badges[0];
    }

    function filterReviews(){
        const searchTerm   = $('#searchReviews').val().toLowerCase();
        const statusFilter = $('#filterReviewStatus').val();
        let visibleCount   = 0;
        $('.review-card').each(function(){
            const card          = $(this);
            const productName   = card.data('product-name').toLowerCase();
            const reviewText    = card.data('review-text').toLowerCase();
            const status        = card.data('status').toString();
            const matchesSearch = productName.includes(searchTerm) || reviewText.includes(searchTerm);
            const matchesStatus = statusFilter === 'all' || status === statusFilter;
            if(matchesSearch && matchesStatus){
                card.show();
                visibleCount++;
            }else{
                card.hide();
            }
        });
        // If no reviews match the filter, show "no results" message
        if(visibleCount === 0){
            if($('#reviewsList .no-reviews-message').length === 0){
                $('#reviewsList').html(`
                    <div class="text-center py-12 text-gray-500 no-reviews-message">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No reviews found</h3>
                        <p class="text-gray-500">Try adjusting your search or filter.</p>
                    </div>
                `);
            }
        } else {
            $('#reviewsList .no-reviews-message').remove();
        }
    }

    // ============================================================================
    // ADDRESS HANDLERS
    // ============================================================================

    function getDefaultCountryCode() {
        let defaultCountryCode = '+91';
        if (AppState.companyCountry.length === 1) {
            if (AppState.companyCountry[0] === '1') defaultCountryCode = '+91';
            else if (AppState.companyCountry[0] === '2') defaultCountryCode = '+974';
            else if (AppState.companyCountry[0] === '3') defaultCountryCode = '+30';
        }
        return defaultCountryCode;
    }

    function setCountrySelect(countryCode) {
        if (countryCode === '+974') {
            $('#country_select').val('Qatar');
        } else if (countryCode === '+30') {
            $('#country_select').val('Greece');
        } else {
            $('#country_select').val('India');
        }
    }

    function getCountryCode(country) {
        if (country === 'Qatar') return '+974';
        if (country === 'Greece') return '+30';
        return '+91';
    }

    function initializeCountrySettings(){
        const defaultCountryCode = getDefaultCountryCode();
        $('#country_code').val(defaultCountryCode);
        AppState.countryCode = defaultCountryCode;
        AppState.addressType = $('input[name="type"]:checked').val();
        updateDynamicFields(AppState.countryCode, AppState.addressType);
        setCountrySelect(defaultCountryCode);
    }

    function handleCountryCodeChange(){
        AppState.countryCode = $(this).val();
        AppState.addressType = $('input[name="type"]:checked').val();
        updateDynamicFields(AppState.countryCode, AppState.addressType);
        setCountrySelect(AppState.countryCode);
    }

    function handleCountrySelectChange(){
        const country        = $(this).val();
        AppState.countryCode = getCountryCode(country);
        $('#country_code').val(AppState.countryCode);
        AppState.addressType = $('input[name="type"]:checked').val();
        updateDynamicFields(AppState.countryCode, AppState.addressType);
    }

    function handleAddressTypeChange(){
        AppState.addressType = $(this).val();
        updateDynamicFields(AppState.countryCode, AppState.addressType);
    }

    function openAddAddressModal(){
        $('#addressEditForm').trigger("reset");
        $('#hiddenAddId').val('');
        const defaultCountryCode = getDefaultCountryCode();
        $('#country_code').val(defaultCountryCode);
        setCountrySelect(defaultCountryCode);
        AppState.countryCode = $('#country_code').val();
        AppState.addressType = $('input[name="type"]:checked').val();
        updateDynamicFields(AppState.countryCode, AppState.addressType);
        $('.error-text').remove();
        document.getElementById('addressModalTrigger').click();
    }

    function handleAddressSubmit(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response){
                if(response.success){
                    toastr.success("Address updated successfully");
                    updateAddressList(response.addressData);
                    document.querySelector('[data-modal-hide="addressEditModal"]').click();
                    window.location.reload();
                }else{
                    toastr.error("An error occurred. Please try again");
                }
            },
            error: function(xhr){
                handleFormErrors(xhr);
            }
        });
    }

    function handleEditAddress(e){
        e.preventDefault();
        const addId = $(this).data('id');
        $.ajax({
            url: '{{ route("address.edit") }}',
            method: 'POST',
            data: {
                addId: addId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response){
                if(response.success){
                    populateAddressForm(response.addressData);
                    document.getElementById('addressModalTrigger').click();
                    $('.error-text').remove();
                }else{
                    toastr.error("Error fetching address data.");
                }
            },
            error: function(xhr){
                toastr.error("An error occurred: " + xhr.statusText);
            }
        });
    }

    function handleDeleteAddress(e){
        e.preventDefault();
        const deleteId = $(this).data('id');
        if(confirm("Are you sure you want to delete this address?")){
            $.ajax({
                url: '{{ route("address.delete") }}',
                method: 'POST',
                data: {
                    deleteId: deleteId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response){
                    if(response.success){
                        $('#addressDiv_' + deleteId).remove();
                        toastr.success("Address deleted successfully");
                        window.location.reload();
                    }else{
                        toastr.error("Error deleting address.");
                    }
                },
                error: function(xhr){
                    toastr.error("An error occurred: " + xhr.statusText);
                }
            });
        }
    }

    function populateAddressForm(address){
        $('#hiddenAddId').val(address.id);
        $('#addressEditForm').find('input[name="name"]').val(address.name);
        $('#addressEditForm').find('input[name="email"]').val(address.email);
        $('#addressEditForm').find('input[name="mobile"]').val(address.mobile);
        $('#country_code').val(address.country_code).trigger('change');
        setCountrySelect(address.country_code);
        $('#addressEditForm').find(`input[name="type"][value="${address.type}"]`).prop('checked', true).trigger('change');
        $('#addressEditForm').find('input[name="default_add"]').prop('checked', address.default_add == 1);
        if(address.country_code == '+974'){
            populateQatarFields(address);
        }else{
            populateIndiaGreceFields(address);
        }
    }

    function populateQatarFields(address){
        $('#addressEditForm').find('input[name="zone_no"]').val(address.zone_no || '');
        $('#addressEditForm').find('input[name="street_name"]').val(address.street_name || '');
        if(address.type == 1){
            $('#addressEditForm').find('input[name="house_no"]').val(address.house_no || '');
        }else 
        if(address.type == 3){
            $('#addressEditForm').find('input[name="building_name"]').val(address.building_name || '');
            $('#addressEditForm').find('input[name="floor"]').val(address.floor || '');
            $('#addressEditForm').find('input[name="apartment_no"]').val(address.apartment_no || '');
        }else{
            $('#addressEditForm').find('input[name="building_name"]').val(address.building_name || '');
            $('#addressEditForm').find('input[name="floor"]').val(address.floor || '');
            $('#addressEditForm').find('input[name="office_no"]').val(address.office_no || '');
        }
        $('#addressEditForm').find('textarea[name="special_directives"]').val(address.special_directives || '');
    }

    function populateIndiaGreceFields(address){
        if (address.type == 1){
            $('#addressEditForm').find('input[name="house_no"]').val(address.house_no || '');
            $('#addressEditForm').find('input[name="street_name"]').val(address.street_name || '');
            $('#addressEditForm').find('input[name="area_locality"]').val(address.area_locality || '');
        } else if (address.type == 3) {
            $('#addressEditForm').find('input[name="building_name"]').val(address.building_name || '');
            $('#addressEditForm').find('input[name="apartment_no"]').val(address.apartment_no || '');
            $('#addressEditForm').find('input[name="floor"]').val(address.floor || '');
            $('#addressEditForm').find('input[name="street_name"]').val(address.street_name || '');
            $('#addressEditForm').find('input[name="area_locality"]').val(address.area_locality || '');
        } else {
            $('#addressEditForm').find('input[name="building_name"]').val(address.building_name || '');
            $('#addressEditForm').find('input[name="office_no"]').val(address.office_no || '');
            $('#addressEditForm').find('input[name="floor"]').val(address.floor || '');
            $('#addressEditForm').find('input[name="street_name"]').val(address.street_name || '');
            $('#addressEditForm').find('input[name="area_locality"]').val(address.area_locality || '');
        }
        
        $('#addressEditForm').find('input[name="city"]').val(address.city || '');
        $('#addressEditForm').find('input[name="pin_code"]').val(address.pin_code || '');
        $('#addressEditForm').find('input[name="state"]').val(address.state || '');
        $('#addressEditForm').find('textarea[name="special_directives"]').val(address.special_directives || '');
    }

    function updateDynamicFields(countryCode, addressType) {
        const dynamicFields = $('#dynamic_fields');
        dynamicFields.empty();
        
        if (countryCode == '+974') {
            appendQatarFields(dynamicFields, addressType);
        } else {
            appendIndiaGreceFields(dynamicFields, addressType, countryCode);
        }
    }

    function appendQatarFields(container, addressType){
        container.append(`
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Zone No*</label>
                <input type="text" name="zone_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" placeholder="e.g., 61" value="">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Street Name*</label>
                <input type="text" name="street_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" placeholder="e.g., Al Waab Street" value="">
            </div>
        `);
        if(addressType == '1'){
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">House No*</label>
                    <input type="text" name="house_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Villa 12">
                </div>
            `);
        }else
        if(addressType == '3'){
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Building Name*</label>
                    <input type="text" name="building_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Al Fardan Towers">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Floor</label>
                    <input type="text" name="floor" class="w-full border border border-gray-300-md px-3 py-2 text-sm" value="" placeholder="e.g., 5">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Apartment No*</label>
                    <input type="text" name="apartment_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 502">
                </div>
            `);
        }else{
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Building Name*</label>
                    <input type="text" name="building_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Burj Al Gassar">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Floor</label>
                    <input type="text" name="floor" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 10">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Office No*</label>
                    <input type="text" name="office_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 1003">
                </div>
            `);
        }
        container.append(`
            <div class="col-span-2">
                <label class="text-sm font-medium text-gray-700 block mb-1">Special Directives</label>
                <textarea name="special_directives" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"></textarea>
            </div>
        `);
    }

    function appendIndiaGreceFields(container, addressType, countryCode){
        if(addressType == '1'){
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">House No*</label>
                    <input type="text" name="house_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., B-23">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Street Name*</label>
                    <input type="text" name="street_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., MG Road">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Area/Locality*</label>
                    <input type="text" name="area_locality" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., MG Road">
                </div>
            `);
        }else 
        if(addressType == '3'){
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Building Name*</label>
                    <input type="text" name="building_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Prestige Towers">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Flat/Apartment No*</label>
                    <input type="text" name="apartment_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., A-405">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Floor</label>
                    <input type="text" name="floor" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 4">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Street Name*</label>
                    <input type="text" name="street_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Sarjapur Road">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Area/Locality*</label>
                    <input type="text" name="area_locality" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., HSR Layout">
                </div>
            `);
        }else{
            container.append(`
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Building Name*</label>
                    <input type="text" name="building_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Ecospace Business Park">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Office No*</label>
                    <input type="text" name="office_no" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 3B-204">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Floor</label>
                    <input type="text" name="floor" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., 2">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Street Name*</label>
                    <input type="text" name="street_name" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Outer Ring Road">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">Area/Locality*</label>
                    <input type="text" name="area_locality" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="e.g., Bellandur">
                </div>
            `);
        }
        const cityPlaceholder    = countryCode === '+30' ? 'e.g., Athens' : 'e.g., Bangalore';
        const pincodePlaceholder = countryCode === '+30' ? 'e.g., 10431' : 'e.g., 560034';
        const statePlaceholder   = countryCode === '+30' ? 'e.g., Attica' : 'e.g., Karnataka';
        container.append(`
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">City*</label>
                <input type="text" name="city" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="${cityPlaceholder}">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">Pincode*</label>
                <input type="text" name="pin_code" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="${pincodePlaceholder}">
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700 block mb-1">State*</label>
                <input type="text" name="state" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" value="" placeholder="${statePlaceholder}">
            </div>
            <div class="col-span-2">
                <label class="text-sm font-medium text-gray-700 block mb-1">Special Directives</label>
                <textarea name="special_directives" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm"></textarea>
            </div>
        `);
    }

    function updateAddressList(addressList) {
        $('#addressContainer').empty();
        addressList.forEach(function(address) {
            if (shouldDisplayAddress(address)) {
                const addressHtml = generateAddressHTML(address);
                $('#addressContainer').append(addressHtml);
            }
        });
    }

    function shouldDisplayAddress(address) {
        return (
            (AppState.companyCountry.length === 1 && AppState.companyCountry[0] === '1' && address.country_code === '+91') ||
            (AppState.companyCountry.length === 1 && AppState.companyCountry[0] === '2' && address.country_code === '+974') ||
            (AppState.companyCountry.length === 2)
        );
    }

    function generateAddressHTML(address) {
        const addressType    = address.type == 1 ? 'Home' : (address.type == 2 ? 'Office' : 'Apartment');
        const countryName    = address.country_code == '+974' ? 'Qatar' : (address.country_code == '+30' ? 'Greece' : 'India');
        const addressDetails = address.country_code == '+974' ? getQatarAddressDetails(address) : getIndiaGreeceAddressDetails(address);
        return `
            <div class="border rounded p-4 mb-4" id="addressDiv_${address.id}">
                <div class="flex justify-between items-start mb-3">
                    <p class="text-gray-900 text-lg font-semibold">
                        ${addressType} Address
                        <span class="text-sm text-gray-500">(${countryName})</span>
                    </p>
                    <div class="flex flex-col items-end space-y-2">
                        <a href="#" class="text-blue-500 hover:text-blue-700 text-sm edit-address-btn" data-id="${address.id}">Edit</a>
                        <a href="#" class="text-red-500 hover:text-red-700 text-sm delete-address-btn" data-id="${address.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <p class="text-gray-700 text-sm">${addressDetails}</p>
            </div>
        `;
    }

    function getQatarAddressDetails(address){
        let details = '';
        if(address.type == 1){
            details = `Zone No: ${address.zone_no ?? ''}, Street: ${address.street_name ?? ''}, House: ${address.house_no ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }else 
        if(address.type == 3){
            details = `Zone No: ${address.zone_no ?? ''}, Street: ${address.street_name ?? ''}, Building: ${address.building_name ?? ''}, Floor: ${address.floor ?? ''}, Apartment No: ${address.apartment_no ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }else{
            details = `Zone No: ${address.zone_no ?? ''}, Street: ${address.street_name ?? ''}, Building: ${address.building_name ?? ''}, Floor: ${address.floor ?? ''}, Office No: ${address.office_no ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }
        return details;
    }

    function getIndiaGreeceAddressDetails(address){
        let details = '';
        if(address.type == 1){
            details = `House No: ${address.house_no ?? ''}, Street: ${address.street_name ?? ''}, Area/Locality: ${address.area_locality ?? ''}<br>
                City: ${address.city ?? ''}, Pincode: ${address.pin_code ?? ''}, State: ${address.state ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }else 
        if(address.type == 3){
            details = `Building: ${address.building_name ?? ''}, Flat/Apartment No: ${address.apartment_no ?? ''}, Floor: ${address.floor ?? ''}<br>
                Street: ${address.street_name ?? ''}, Area/Locality: ${address.area_locality ?? ''}<br>
                City: ${address.city ?? ''}, Pincode: ${address.pin_code ?? ''}, State: ${address.state ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }else{
            details = `Building: ${address.building_name ?? ''}, Office No: ${address.office_no ?? ''}, Floor: ${address.floor ?? ''}<br>
                Street: ${address.street_name ?? ''}, Area/Locality: ${address.area_locality ?? ''}<br>
                City: ${address.city ?? ''}, Pincode: ${address.pin_code ?? ''}, State: ${address.state ?? ''}<br>
                Special Directives: ${address.special_directives ?? ''}`;
        }
        return details;
    }

    // ============================================================================
    // ORDER HANDLERS
    // ============================================================================
    function showOrder(id){
        document.getElementById('orderContent').innerHTML = '<div class="text-center p-12 text-gray-500"><svg class="w-8 h-8 mx-auto mb-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg><p>Loading order details...</p></div>';
        openOrderModal();
        const url = "{{ route('order.details', ':id') }}".replace(':id', id);
        $.ajax({
            url: url,
            method: 'GET',
            success: function(response){
                if(response.success){
                    AppState.currentOrderData = response.data;
                    AppState.currentOrderId = id;
                    renderOrderDetails(response.data, id);
                }else{
                    showOrderError();
                }
            },
            error: function(){
                document.getElementById('orderContent').innerHTML = '<p class="text-red-500 text-center p-6">An error occurred while fetching the order details.</p>';
            }
        });
    }

    function renderOrderDetails(data, orderId){
        const statusInfo = getOrderStatusInfo(data.status);
        const assetBase  = "{{ asset('images/products') }}";
        const totalItems = data.products.length;
        const orderHTML  = `
            <div class="bg-white rounded-lg overflow-hidden">
                ${generateOrderHeader(data, statusInfo)}
                ${generateOrderInfoCards(data)}
                ${data.notes ? generateOrderNotes(data.notes) : ''}
                ${generateProductsSection(data.products, totalItems)}
                ${generateOrderSummary(data.products)}
                ${generateOrderTimeline(data.status)}
                ${generateOrderActions(data, statusInfo.code)}
            </div>
        `;
        document.getElementById('orderContent').innerHTML = orderHTML;
        setupProductPagination(data.products, data.status, orderId, data.order_number);
    }

    function generateOrderHeader(data, statusInfo){
        return `
            <div class="border-b border-gray-200 p-6 bg-white">
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">#${data.order_number}</h2>
                        <p class="text-sm text-gray-500 mt-1">Placed on ${formatDate(data.date)}</p>
                    </div>
                    <div class="flex items-center ${statusInfo.class} px-4 py-2 rounded-md text-sm font-semibold">
                        ${statusInfo.text}
                    </div>
                </div>
            </div>
        `;
    }

    function generateOrderInfoCards(data){
        return `
            <div class="p-6 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-3 gap-6">
                    <div>
                        <div class="text-sm text-gray-600 mb-1">Payment</div>
                        <div class="font-semibold text-gray-900">${data.payment_method}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600 mb-1">Total</div>
                        <div class="font-semibold text-gray-900">{{$companyDetails->price_type}}${formatPrice(data.final_amt ?? 0)}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-600 mb-1">Delivery</div>
                        <div class="font-semibold text-gray-900">${data.delivery_date || 'TBD'}</div>
                    </div>
                </div>
            </div>
        `;
    }

    function generateOrderNotes(notes){
        return `
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-sm font-medium text-gray-800 mb-1"><i class="fas fa-sticky-note text-amber-500 mr-1"></i>Notes</h3>
                <div class="bg-amber-50 p-3 rounded-lg text-sm text-gray-700 border-l-4 border-amber-300">
                    <i class="fas fa-quote-left text-amber-300 opacity-50 mr-1"></i>${notes}<i class="fas fa-quote-right text-amber-300 opacity-50 ml-1"></i>
                </div>
            </div>
        `;
    }

    function generateProductsSection(products, totalItems){
        const assetComboBase   = "{{ asset('images/combos') }}";
        const assetVariantBase = "{{ asset('images/variants') }}";
        const assetBase        = "{{ asset('images/products') }}";
        let productsHTML       = '<div class="border-t border-gray-200"><div class="p-6"><h3 class="text-lg font-semibold mb-4">Order Items</h3><div id="productsList" class="space-y-4">';
        products.forEach((product, index) => {
            if(product.is_combo){
                // Render combo item (unchanged)
                productsHTML += `
                    <div class="product-item flex items-start gap-4 p-4 bg-gradient-to-r from-amber-50 to-orange-50 rounded-lg border border-amber-200" data-index="${index}">
                        <div class="flex-shrink-0">
                            <img src="${assetComboBase}/${product.image}" alt="${product.products}" class="w-24 h-24 object-cover rounded-lg">
                            <span class="inline-block mt-2 px-2 py-1 bg-amber-600 text-white text-xs rounded-full">COMBO OFFER</span>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">${product.products}</h4>
                            <p class="text-sm text-gray-600 mt-1">${product.description || ''}</p>
                            <div class="mt-2 text-sm text-gray-700">
                                <div class="font-medium mb-1">Includes:</div>
                                <ul class="list-disc list-inside space-y-1">
                                    ${product.combo_products.map(cp => `
                                        <li>${cp.products} x ${cp.quantity}</li>
                                    `).join('')}
                                </ul>
                            </div>
                            <div class="mt-2 flex items-center gap-3 text-sm">
                                <span class="text-gray-500">Quantity: ${product.orderQuantity}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">₹${parseFloat(product.orderPrice).toFixed(2)}</div>
                            ${product.actualPrice ? `
                                <div class="text-sm text-gray-500 line-through">₹${parseFloat(product.actualPrice).toFixed(2)}</div>
                                <div class="text-sm text-green-600 font-medium">Save ₹${parseFloat(product.discount).toFixed(2)}</div>
                            ` : ''}
                        </div>
                    </div>
                `;
            }else{
                // Render regular product with variant info
                const productImage = product.variant_image || product.image;
                const imagePath = productImage.includes('variants/') ? productImage : `${assetVariantBase}/${productImage}`;
                console.log("Product Image Path:", imagePath);
                productsHTML += `
                    <div class="product-item flex items-start gap-4 p-4 bg-gray-50 rounded-lg" data-index="${index}">
                        <img src="${imagePath}" alt="${product.products}" class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-900">${product.products}</h4>
                            <p class="text-sm text-gray-600 mt-1">${product.description || ''}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm">
                                ${product.color ? `
                                    <div class="flex items-center gap-1.5">
                                        ${product.color_code ? `
                                            <span class="w-4 h-4 rounded-full border border-gray-300" style="background-color: ${product.color_code}"></span>
                                        ` : ''}
                                        <span class="text-gray-500">Color: ${product.color}</span>
                                    </div>
                                ` : ''}
                                ${product.orderSize ? `<span class="text-gray-500">Size: ${product.orderSize}</span>` : ''}
                                <span class="text-gray-500">Quantity: ${product.orderQuantity}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">₹${parseFloat(product.orderPrice).toFixed(2)}</div>
                            ${product.actualPrice ? `
                                <div class="text-sm text-gray-500 line-through">₹${parseFloat(product.actualPrice).toFixed(2)}</div>
                                <div class="text-sm text-green-600">Save ₹${parseFloat(product.discount).toFixed(2)}</div>
                            ` : ''}
                        </div>
                    </div>
                `;
            }
        });
        
        productsHTML += '</div></div></div>';
        return productsHTML;
    }

    function generatePaginationControls(totalProducts){
        return `
            <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-200">
                <div class="text-sm text-gray-600">
                    Showing <span id="paginationStart">1</span>-<span id="paginationEnd">${Math.min(2, totalProducts)}</span> of ${totalProducts}
                </div>
                <div class="flex gap-2">
                    <button id="prevPageBtn" class="px-3 py-1.5 text-sm bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Previous
                    </button>
                    <button id="nextPageBtn" class="px-3 py-1.5 text-sm bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 ${totalProducts <= 2 ? 'disabled:opacity-50 disabled:cursor-not-allowed' : ''}">
                        Next
                    </button>
                </div>
            </div>
        `;
    }

    function generateOrderSummary(products){
        let subtotal = 0;
        let totalDiscount = 0;
        products.forEach(product => {
            const qty = parseInt(product.orderQuantity) || 1;
            subtotal += parseFloat(product.orderPrice) * qty;
            if(product.discount){
                totalDiscount += parseFloat(product.discount) * qty;
            }
        });
        return `
            <div class="border-t border-gray-200 p-6 bg-gray-50">
                <h3 class="text-lg font-semibold mb-4">Order Summary</h3>
                <div class="space-y-2">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span>₹${subtotal.toFixed(2)}</span>
                    </div>
                    ${totalDiscount > 0 ? `
                        <div class="flex justify-between text-green-600">
                            <span>Total Savings</span>
                            <span>-₹${totalDiscount.toFixed(2)}</span>
                        </div>
                    ` : ''}
                    <div class="flex justify-between text-xl font-bold text-gray-900 pt-2 border-t border-gray-300">
                        <span>Total</span>
                        <span>₹${subtotal.toFixed(2)}</span>
                    </div>
                </div>
            </div>
        `;
    }

    function generateOrderTimeline(statusCode) {
        const status = parseInt(statusCode);
        return `
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Timeline</h3>
                <div class="flex justify-between items-center relative">
                    <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200 -z-10"></div>
                    ${generateTimelineStep(1, status, 'Placed')}
                    ${generateTimelineStep(2, status, 'Processing')}
                    ${generateTimelineStep(3, status, 'Shipped')}
                    ${generateTimelineStep(4, status, 'Delivered')}
                    ${status >= 5 ? generateSpecialTimelineStep(status) : ''}
                </div>
            </div>
        `;
    }

    function generateTimelineStep(step, currentStatus, label) {
        const isActive = currentStatus >= step;
        const colors = {
            1: 'blue',
            2: 'yellow',
            3: 'indigo',
            4: 'green'
        };
        const color = colors[step] || 'gray';
        
        return `
            <div class="flex flex-col items-center relative z-10">
                <div class="w-10 h-10 rounded-full flex items-center justify-center ${isActive ? `bg-${color}-500` : 'bg-gray-300'}">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        ${isActive ? '<path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>' : '<circle cx="10" cy="10" r="3"/>'}
                    </svg>
                </div>
                <div class="mt-2 text-sm font-medium ${isActive ? 'text-gray-900' : 'text-gray-500'}">${label}</div>
            </div>
        `;
    }

    function generateSpecialTimelineStep(status) {
        if (status === 5) {
            return `
                <div class="flex flex-col items-center relative z-10">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center bg-red-500">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="mt-2 text-sm font-medium text-gray-900">Cancelled</div>
                </div>
            `;
        } else if (status === 6) {
            return `
                <div class="flex flex-col items-center relative z-10">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center bg-purple-500">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="mt-2 text-sm font-medium text-gray-900">Return</div>
                </div>
            `;
        } else if (status === 7) {
            return `
                <div class="flex flex-col items-center relative z-10">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center bg-teal-500">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="mt-2 text-sm font-medium text-gray-900">Refunded</div>
                </div>
            `;
        }
        return '';
    }

    function generateOrderActions(data, statusCode) {
        const returnButton = statusCode === 4 ? `
            <button class="px-4 py-2 bg-purple-600 rounded-md text-sm text-white hover:bg-purple-700 transition">
                Request Return
            </button>
        ` : '';
        
        return `
            <div class="p-6 flex gap-3 justify-end bg-white">
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-700 hover:bg-gray-50 transition" onclick="downloadInvoice('${data.order_number}')">
                    Print Invoice
                </button>
                ${returnButton}
            </div>
        `;
    }

    function setupProductPagination(products, statusCode, orderId, orderNumber) {
        const productsPerPage = 2;
        let currentPage = 1;
        const totalPages = Math.ceil(products.length / productsPerPage);
        const assetBase = "{{ asset('images/products') }}";
        const assetVariantBase = "{{ asset('images/variants') }}";
        const status = parseInt(statusCode);
        
        function renderProducts(){
            const start = (currentPage - 1) * productsPerPage;
            const end = Math.min(start + productsPerPage, products.length);
            const currentProducts = products.slice(start, end);
            
            const productsHTML = currentProducts.map((product, index) => {
                const isDelivered = status === 4;
                const hasReviewed = AppState.reviewedProducts.includes(product.id);
                const productImage = product.variant_image || product.image;
                const imagePath = productImage.includes('variants/') ? productImage : `${assetVariantBase}/${productImage}`;
                
                return `
                    <div class="flex items-start justify-between gap-4 pb-4 ${index !== currentProducts.length - 1 ? 'border-b border-gray-200' : ''}">
                        <div class="flex gap-4">
                            <div class="w-20 h-20 rounded-lg border border-gray-200 overflow-hidden bg-white flex-shrink-0">
                                <img src="${imagePath}" 
                                    alt="${product.products}" 
                                    class="w-full h-full object-cover" />
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 text-base">${product.products}</h4>
                                <p class="text-sm text-gray-600 mt-1">
                                    {{$companyDetails->price_type}}${formatPrice(product.orderPrice)} × ${product.orderQuantity || 1}
                                </p>
                                ${product.color ? `
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        ${product.color_code ? `
                                            <span class="w-3 h-3 rounded-full border border-gray-300" style="background-color: ${product.color_code}"></span>
                                        ` : ''}
                                        <p class="text-xs text-gray-500">${product.color}</p>
                                    </div>
                                ` : ''}
                                ${product.orderSize ? `<p class="text-xs text-gray-500 mt-0.5">Size: ${product.orderSize}</p>` : ''}
                            </div>
                        </div>
                        ${isDelivered && !hasReviewed ? `
                        <div class="flex items-center">
                            <button class="write-review-btn text-sm px-4 py-2 bg-black text-white rounded-md hover:bg-gray-700 transition inline-flex items-center whitespace-nowrap"
                                    data-product-id="${product.id}"
                                    data-product-name="${product.products}"
                                    data-product-image="${productImage}"
                                    data-order-id="${orderId}"
                                    data-order-number="${orderNumber}">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Write Review
                            </button>
                        </div>
                        ` : isDelivered && hasReviewed ? `
                        <div class="flex items-center">
                            <span class="text-sm px-4 py-2 bg-green-100 text-green-700 rounded-md inline-flex items-center whitespace-nowrap">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Reviewed
                            </span>
                        </div>
                        ` : ''}
                    </div>
                `;
            }).join('');
            
            document.getElementById('productsContainer').innerHTML = productsHTML;
            
            if(products.length > productsPerPage){
                document.getElementById('paginationStart').textContent = start + 1;
                document.getElementById('paginationEnd').textContent = end;
                document.getElementById('prevPageBtn').disabled = currentPage === 1;
                document.getElementById('nextPageBtn').disabled = currentPage === totalPages;
            }
        }
        
        renderProducts();
        
        if(products.length > productsPerPage){
            document.getElementById('prevPageBtn').addEventListener('click', function(){
                if(currentPage > 1){
                    currentPage--;
                    renderProducts();
                }
            });
            
            document.getElementById('nextPageBtn').addEventListener('click', function(){
                if(currentPage < totalPages){
                    currentPage++;
                    renderProducts();
                }
            });
        }
    }

    // ============================================================================
    // REVIEW FORM HANDLERS
    // ============================================================================
    function showReviewForm(productId, productName, productImage, orderId, orderNumber){
        AppState.currentReviewProductId = productId;
        AppState.currentOrderId = orderId;
        const assetBase = "{{ asset('images/products') }}";
        
        const reviewFormHTML = `
            <div class="bg-white rounded-lg overflow-hidden">
                <div class="border-b border-gray-200 p-6 bg-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Write a Review</h2>
                            <p class="text-sm text-gray-500 mt-1">Share your experience with this product</p>
                        </div>
                        <button id="backToOrderBtn" class="text-sm text-gray-600 hover:text-gray-900 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Order
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <form id="reviewForm" enctype="multipart/form-data">
                        <input type="hidden" id="reviewProductId" name="product_id" value="${productId}">
                        <input type="hidden" id="reviewOrderId" name="order_id" value="${orderId}">
                        
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-4">
                                <img src="${assetBase}/${productImage}" alt="${productName}" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                                <div>
                                    <h3 class="font-semibold text-gray-800 text-base">${productName}</h3>
                                    <p class="text-xs text-gray-500 mt-1">Order #${orderNumber}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Rating <span class="text-red-500">*</span></label>
                            <div id="ratingStars" class="flex gap-2">
                                <button type="button" class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition" data-rating="1">★</button>
                                <button type="button" class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition" data-rating="2">★</button>
                                <button type="button" class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition" data-rating="3">★</button>
                                <button type="button" class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition" data-rating="4">★</button>
                                <button type="button" class="star-btn text-4xl text-gray-300 hover:text-yellow-400 transition" data-rating="5">★</button>
                            </div>
                            <input type="hidden" id="rating" name="rating" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Review Title (Optional)</label>
                            <input type="text" id="reviewTitle" name="title" placeholder="Sum up your experience" 
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent">
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Your Review <span class="text-red-500">*</span></label>
                            <textarea id="reviewText" name="review_text" rows="5" 
                                      placeholder="Share your experience with this product..." 
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-black focus:border-transparent" 
                                      required minlength="10" maxlength="1000"></textarea>
                            <p class="text-xs text-gray-500 mt-1">Minimum 10 characters, maximum 1000</p>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Add Photos (Optional)</label>
                            <input type="file" id="reviewImages" name="images[]" multiple accept="image/*" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                            <p class="text-xs text-gray-500 mt-1">Upload up to 5 images (JPEG, PNG, max 2MB each)</p>
                            <div id="imagePreview" class="mt-3 flex gap-2 flex-wrap"></div>
                        </div>
                        
                        <div class="flex gap-3">
                            <button type="button" id="backToOrderBtn2" class="flex-1 bg-gray-100 text-gray-700 font-medium py-3 rounded-lg hover:bg-gray-200 transition">
                                Cancel
                            </button>
                            <button type="submit" class="flex-1 bg-black text-white font-semibold py-3 rounded-lg hover:bg-gray-800 transition">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        `;
        
        document.getElementById('orderContent').innerHTML = reviewFormHTML;
        AppState.selectedRating = 0;
    }

    function showOrderContent(){
        if(AppState.currentOrderData && AppState.currentOrderId){
            renderOrderDetails(AppState.currentOrderData, AppState.currentOrderId);
        }
    }

    function updateStarDisplay(rating){
        $('.star-btn').each(function(){
            const starRating = parseInt($(this).data('rating'));
            if(starRating <= rating){
                $(this).removeClass('text-gray-300').addClass('text-yellow-400');
            }else{
                $(this).removeClass('text-yellow-400').addClass('text-gray-300');
            }
        });
    }

    function handleImagePreview(input){
        const preview = $('#imagePreview');
        preview.empty();
        if(input.files && input.files.length > 0){
            if(input.files.length > 5){
                toastr.warning('Maximum 5 images allowed');
                input.value = '';
                return;
            }
            [...input.files].forEach((file, index) => {
                if(file.size > 2 * 1024 * 1024){
                    toastr.error(`Image ${index + 1} is too large. Maximum size is 2MB`);
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e){
                    preview.append(`
                        <div class="relative">
                            <img src="${e.target.result}" alt="Preview" class="w-20 h-20 object-cover rounded-lg border border-gray-200">
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            });
        }
    }

    function handleReviewSubmit(e){
        e.preventDefault();
        
        if(!AppState.selectedRating || AppState.selectedRating === 0){
            toastr.error('Please select a rating');
            return;
        }
        
        const reviewText = $('#reviewText').val().trim();
        if(reviewText.length < 10){
            toastr.error('Review must be at least 10 characters long');
            return;
        }
        
        const form = document.getElementById('reviewForm');
        const formData = new FormData(form);
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('rating', AppState.selectedRating);
        
        const submitBtn = $('#reviewForm').find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Submitting...');
        
        $.ajax({
            url: "{{ route('reviews.submit') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response){
                if(response.success){
                    toastr.success(response.message || 'Review submitted successfully!');
                    
                    // Add product to reviewed list
                    if(AppState.currentReviewProductId){
                        AppState.reviewedProducts.push(parseInt(AppState.currentReviewProductId));
                    }
                    
                    resetReviewForm();
                    showOrderContent();
                }else{
                    toastr.error(response.message || 'Failed to submit review');
                }
            },
            error: function(xhr){
                if(xhr.status === 422){
                    const errors = xhr.responseJSON.errors;
                    Object.values(errors).forEach(error => {
                        toastr.error(error[0]);
                    });
                }else{
                    toastr.error('Error submitting review. Please try again.');
                }
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    }

    function resetReviewForm(){
        $('#reviewForm')[0].reset();
        AppState.selectedRating = 0;
        $('#rating').val('');
        $('#imagePreview').empty();
        updateStarDisplay(0);
    }

    function showOrderError(){
        document.getElementById('orderContent').innerHTML = `
            <div class="bg-white rounded-lg shadow-md p-6 text-center">
                <svg class="w-16 h-16 mx-auto text-red-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-red-500 text-lg font-medium">Failed to load order details.</p>
            </div>
        `;
    }

    function getOrderStatusInfo(statusCode) {
        const status = parseInt(statusCode);
        const statusMap = {
            1: { text: 'Order Placed', class: 'text-blue-700 bg-blue-100', code: 1 },
            2: { text: 'Processing', class: 'text-yellow-700 bg-yellow-100', code: 2 },
            3: { text: 'Shipped', class: 'text-indigo-700 bg-indigo-100', code: 3 },
            4: { text: 'Delivered', class: 'text-green-700 bg-green-100', code: 4 },
            5: { text: 'Cancelled', class: 'text-red-700 bg-red-100', code: 5 },
            6: { text: 'Return Requested', class: 'text-purple-700 bg-purple-100', code: 6 },
            7: { text: 'Refund Processed', class: 'text-teal-700 bg-teal-100', code: 7 }
        };
        return statusMap[status] || { text: 'Unknown', class: 'text-gray-700 bg-gray-100', code: 0 };
    }

    // ============================================================================
    // HELPER FUNCTIONS
    // ============================================================================
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
    }

    function formatPrice(price) {
        return parseFloat(price).toFixed(2);
    }

    window.downloadInvoice = function(orderNumber) {
        console.log('Download invoice for order:', orderNumber);
        toastr.info('Invoice download feature coming soon!');
    };
});

// Tab Switching Functionality
function switchTab(tabId){
    $('.tab-pane').addClass('hidden');
    $('#' + tabId).removeClass('hidden');
    $('.tab-btn').removeClass('active-tab bg-black text-white').addClass('text-gray-700 hover:bg-gray-50');
    $('.tab-btn[data-tab="' + tabId + '"]').removeClass('text-gray-700 hover:bg-gray-50').addClass('active-tab bg-black text-white');
    $('.tab-btn-mobile').removeClass('active-tab bg-black text-white').addClass('text-gray-700 hover:bg-gray-50');
    $('.tab-btn-mobile[data-tab="' + tabId + '"]').removeClass('text-gray-700 hover:bg-gray-50').addClass('active-tab bg-black text-white');
}

// Filter Orders
function filterOrders(input){
    const filter     = input.value.toLowerCase();
    const orderItems = document.querySelectorAll('.order-item');
    orderItems.forEach(item => {
        const text   = item.textContent.toLowerCase();
        if(text.includes(filter)){
            item.style.display = '';
        }else{
            item.style.display = 'none';
        }
    });
}

// Modal Functions - Fixed to avoid Flowbite conflicts
function openOrderModal(){
    const modal = document.getElementById('orderModal');
    if(modal){
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeOrderModal(){
    const modal = document.getElementById('orderModal');
    if(modal){
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
}

function closeDeleteModal(){
    $('#deleteAccountModal').addClass('hidden').removeClass('flex');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('orderModal');
    if(modal){
        modal.addEventListener('click', function(e){
            if(e.target === this){
                closeOrderModal();
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    // Initialize Order Modal
    const orderModalEl = document.getElementById('orderModal');
    if (orderModalEl && typeof Modal !== 'undefined') {
        new Modal(orderModalEl, {
            backdrop: 'static',
            closable: true
        });
    }
    // Initialize Address Edit Modal
    const addressModalEl = document.getElementById('addressEditModal');
    if (addressModalEl && typeof Modal !== 'undefined') {
        new Modal(addressModalEl, {
            backdrop: 'static',
            closable: true
        });
    }
});
// ======================================================
</script>
@endsection