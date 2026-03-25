@extends('layouts.app')
@section('content')
<div class="min-h-screen flex flex-col">
    <!-- Container for centering content -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl flex-grow">
        <!-- Header -->
        <div class="text-center pt-8 sm:pt-20 md:pt-24 lg:pt-10">
            <h1 class="text-2xl sm:text-4xl md:text-5xl font-bold text-gray-900 mb-4 tracking-tight">
                {{ __('messages.stores') }}
            </h1>
            <div class="mx-auto w-20 h-1 bg-blue-600 rounded-full"></div>
        </div>
	    <!-- Stores Section -->
        <div class="p-6 sm:p-8 mb-12">
	        @if(isset($stores) && $stores->count() > 0)
	            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16">
	                @foreach($stores as $store)
	                    <div class="bg-white border border-gray-100 rounded-lg overflow-hidden transition-all duration-300 hover:shadow-lg">
	                        <div class="p-1">
	                            <!-- Store header with subtle pattern background -->
	                            <div class="h-20 bg-gray-50 flex items-center justify-center mb-6 border-b border-gray-100 relative overflow-hidden">
	                                <div class="absolute inset-0 opacity-5 pattern-dots-lg"></div>
	                                <h2 class="text-2xl font-light tracking-wider text-gray-900">{{ $store->name }}</h2>
	                            </div>
	                            
	                            <div class="px-8 pb-8">
	                                <!-- Store details -->
	                                <div class="space-y-4 mb-8">
	                                    <div class="flex items-start group">
	                                        <div class="w-10 h-10 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center mr-4 group-hover:bg-blue-100 transition-colors">
	                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
	                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
	                                            </svg>
	                                        </div>
	                                        <div>
	                                            <span class="block text-sm text-gray-500 mb-1">Address</span>
	                                            <span class="text-gray-800">{{ $store->address }}</span>
	                                        </div>
	                                    </div>
	                                    
	                                    <div class="flex items-start group">
	                                        <div class="w-10 h-10 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center mr-4 group-hover:bg-blue-100 transition-colors">
	                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
	                                            </svg>
	                                        </div>
	                                        <div>
	                                            <span class="block text-sm text-gray-500 mb-1">Working Hours</span>
	                                            <span class="text-gray-800">{{ $store->working_hours }}</span>
	                                        </div>
	                                    </div>
	                                    
	                                    <div class="flex items-start group">
	                                        <div class="w-10 h-10 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center mr-4 group-hover:bg-blue-100 transition-colors">
	                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
	                                            </svg>
	                                        </div>
	                                        <div>
	                                            <span class="block text-sm text-gray-500 mb-1">Contact Person</span>
	                                            <span class="text-gray-800">{{ $store->contact_person }}</span>
	                                        </div>
	                                    </div>
	                                    
	                                    <div class="flex items-start group">
	                                        <div class="w-10 h-10 flex-shrink-0 bg-blue-50 rounded-full flex items-center justify-center mr-4 group-hover:bg-blue-100 transition-colors">
	                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
	                                            </svg>
	                                        </div>
	                                        <div>
	                                            <span class="block text-sm text-gray-500 mb-1">Email</span>
	                                            <span class="text-gray-800">{{ $store->email }}</span>
	                                        </div>
	                                    </div>
	                                </div>
	                                
	                                @if($store->google_location_link)
	                                    <a href="{{ $store->google_location_link }}" target="_blank" 
	                                       class="block w-full text-center py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-300 transform hover:-translate-y-0.5">
	                                        <span class="mr-2">View on Map</span>
	                                        <svg class="w-4 h-4 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
	                                        </svg>
	                                    </a>
	                                @endif
	                            </div>
	                        </div>
	                    </div>
	                @endforeach
	            </div>
	        @else
	            <div class="flex flex-col items-center justify-center py-20">
	                <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
	                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
	                </svg>
	                <p class="text-xl text-gray-400">No stores available at the moment</p>
	            </div>
	        @endif
	    </div>
    </div>
</div>
@endsection