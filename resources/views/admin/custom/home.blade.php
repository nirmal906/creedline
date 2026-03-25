@extends('admin.layouts.app')
@section('content')
<div class="container-fluid">
    <div class="flex flex-wrap justify-between items-center my-4 md:my-6">
        <h1 class="text-xl md:text-2xl font-bold">{{ __('messages.customise_home_page') }}</h1>
    </div>
    <div class="flex flex-col lg:flex-row">
        <!-- Sidebar -->
        <div class="w-full lg:w-1/5 bg-white rounded-lg p-4 md:p-6 mb-4 lg:mb-0 lg:mr-6 shadow-sm overflow-hidden">
            <ul class="flex flex-col space-y-6" id="sidebarMenu">
                <li>
                    <a href="#" data-tab="logoFavicon" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-blue-600 font-medium">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-100 transition-opacity duration-300"></span>
                        {{ __('messages.logo_favicon') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="homepageSections" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.homepage_sections') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="hero" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.hero') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="sections" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.sections') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="banners" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.banners') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="reels" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.reels') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="navbar" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.navbar') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="circle" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.circle') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="stores" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.stores') }}
                    </a>
                </li>
                <li>
                    <a href="#" data-tab="footer" class="sidebar-item relative pl-5 transition-all duration-300 flex items-center gap-2 text-gray-700">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-6 bg-blue-600 rounded-full opacity-0 transition-opacity duration-300"></span>
                        {{ __('messages.footer') }}
                    </a>
                </li>
            </ul>
        </div>
        <!-- Content Area -->
        <div class="w-full lg:w-4/5 bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Logo & Favicon Content -->
            <div id="logoFavicon" class="content-tab">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.logo_favicon') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.customize_visual_identity') }}</p>
                </div>
                <div class="p-6">
                    <form id="logoFaviconForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="id" name="id" value="{{ $company->id ?? '' }}">
                        <!-- Row 1: Company Name (English and Arabic) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Company Name (English) -->
                            <div>
                                <label for="companyName_en" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.company_name_en') }}</label>
                                <input type="text" id="companyName_en" name="companyName_en"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    value="{{ $company->companyName_en ?? '' }}" placeholder="{{ __('messages.company_name_en') }}">
                            </div>
                            <!-- Company Name (Arabic) -->
                            <div>
                                <label for="companyName_ar" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.company_name_ar') }}</label>
                                <input type="text" id="companyName_ar" name="companyName_ar"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    value="{{ $company->companyName_ar ?? '' }}" placeholder="{{ __('messages.company_name_ar') }}" dir="rtl">
                            </div>
                        </div>
                        <!-- Row 2: Description (English and Arabic) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Description (English) -->
                            <div>
                                <label for="description_en" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.description_en') }}</label>
                                <textarea id="description_en" name="description_en" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    placeholder="{{ __('messages.description_en') }}">{{ $company->description_en ?? '' }}</textarea>
                            </div>
                            <!-- Description (Arabic) -->
                            <div>
                                <label for="description_ar" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.description_ar') }}</label>
                                <textarea id="description_ar" name="description_ar" rows="4"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    placeholder="{{ __('messages.description_ar') }}" dir="rtl">{{ $company->description_ar ?? '' }}</textarea>
                            </div>
                        </div>
                        <!-- Row 3: Company Logo and Favicon -->
                        <div class="flex flex-col md:flex-row gap-6 mb-6">
                            <!-- Company Logo -->
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.company_logo') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @php
                                            $hasCompanyLogo = isset($company->companyLogo) && !empty($company->companyLogo);
                                        @endphp
                                        @if($hasCompanyLogo)
                                            <img id="companyLogoPreview" src="{{ asset('images/customization/company/' . $company->companyLogo) }}" alt="Company Logo" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition" id="removeCompanyLogo">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="companyLogoPreview" src="" alt="No Logo" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="companyLogoInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName_en) && !empty($company->companyName_en) ? substr($company->companyName_en, 0, 1) : 'C' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="companyLogo" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="companyLogo" name="companyLogo" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.logo_size') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Favicon -->
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.favicon') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @php
                                            $hasFavicon = isset($company->companyLogo) && !empty($company->favicon);
                                        @endphp
                                        @if($hasFavicon)
                                            <img id="faviconPreview" src="{{ asset('images/customization/company/' . $company->favicon) }}" alt="Favicon" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition" id="removeFavicon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="faviconPreview" src="" alt="No Favicon" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="faviconInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName_en) && !empty($company->companyName_en) ? substr($company->companyName_en, 0, 1) : 'C' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="favicon" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="favicon" name="favicon" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.favicon_size') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Row 4: WhatsApp -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label for="whatsappLink" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.whatsapp_link') }}</label>
                                <input type="text" id="whatsappLink" name="whatsappLink"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    placeholder="https://wa.me/yournumber" value="{{ $company->whatsappLink ?? '' }}">
                                <p class="mt-1 text-sm text-gray-500">{{ __('messages.whatsapp_link_help') }}</p>
                            </div>
                            <div>
                                <label for="emailLink" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.whatsapp_link') }}</label>
                                <input type="text" id="emailLink" name="emailLink"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    placeholder="deepika23@gmail.com" value="{{ $company->emailLink ?? '' }}">
                                <p class="mt-1 text-sm text-gray-500">{{ __('messages.email_link_help') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.display_whatsapp') }}
                                    <div class="mt-2 flex items-center">
                                        <input type="hidden" name="displayWhatsapp" id="displayWhatsappValue" value="{{ !empty($company->displayWhatsapp) && $company->displayWhatsapp == 'Yes' ? 'Yes' : 'No' }}">
                                        <input type="checkbox" id="displayWhatsapp" class="toggle-checkbox"
                                            {{ !empty($company->displayWhatsapp) && $company->displayWhatsapp == 'Yes' ? 'checked' : '' }}>
                                        <label for="displayWhatsapp" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($company->displayWhatsapp) && $company->displayWhatsapp == 'Yes' ? __('messages.yes') : __('messages.no') }}
                                        </span>
                                    </div>
                                </label>
                                <p class="mt-1 text-sm text-gray-500">{{ __('messages.display_whatsapp_help') }}</p>
                            </div>
                        </div>
                        <!-- Row 5: Add to Bag Background Color and Text Color -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Add to Bag Background Color -->
                            <div>
                                <label for="addToBagBackgroundColor" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.add_to_bag_background_color') }}</label>
                                <input type="text" id="addToBagBackgroundColor" name="addToBagBackgroundColor"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                    value="{{ $company->add_to_bag_background_color ?? 'linear-gradient(to right, #fc4a1a, #f7b733)' }}"
                                    placeholder="{{ __('messages.add_to_bag_background_color_placeholder') }}"
                                    oninput="document.getElementById('addToBagPreview').style.background = this.value">
                                <div id="addToBagPreview" class="mt-2 h-10 rounded-md border border-gray-200" style="background: {{ $company->add_to_bag_background_color ?? 'linear-gradient(to right, #fc4a1a, #f7b733)' }}"></div>
                                <p class="mt-1 text-sm text-gray-500">{{ __('messages.add_to_bag_background_color_help') }}</p>
                            </div>
                            <!-- Add to Bag Text Color -->
                            <div>
                                <label for="addToBagTextColor" class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.add_to_bag_text_color') }}</label>
                                <input type="color" id="addToBagTextColor" name="addToBagTextColor"
                                    class="w-full h-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                    value="{{ $company->add_to_bag_text_color ?? '#ffffff' }}"
                                    oninput="document.getElementById('addToBagPreviewText').style.color = this.value">
                                <div id="addToBagPreviewText" class="text-center leading-10" style="color: {{ $company->add_to_bag_text_color ?? '#ffffff' }}">{{ __('messages.add_to_bag') }}</div>
                                <p class="mt-1 text-sm text-gray-500">{{ __('messages.add_to_bag_text_color_help') }}</p>
                            </div>
                        </div>
                        <!-- Row 6: Save Changes Button -->
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-200 flex items-center">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Homepage Sections Content -->
            <div id="homepageSections" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.homepage_sections') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.customize_sections') }}</p>
                </div>
                <div class="p-6">
                    <div id="homepageSectionList" class="space-y-4 mb-6">
                        @foreach($homepageSections as $section)
                            <div class="section-card border rounded-md p-4 flex items-center" data-section-id="{{ $section->id }}">
                                <div class="drag-handle mr-3 cursor-move text-gray-400 hover:text-blue-600" title="{{ __('messages.drag_to_reorder') }}">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                                    </svg>
                                </div>
                                <div class="flex-grow">
                                    <p class="text-gray-800">{{ ucfirst(str_replace('_', ' ', $section->section_type)) }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ __('messages.status') }}: {{ $section->is_enabled ? __('messages.enabled') : __('messages.disabled') }}
                                    </p>
                                </div>
                                <div class="flex space-x-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" class="toggle-section-status rounded border-gray-300 text-blue-600 focus:ring-blue-200" data-section-id="{{ $section->id }}" {{ $section->is_enabled ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-600">{{ __('messages.enable') }}</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Hero Content -->
            <div id="hero" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.hero') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.create_hero_section') }}</p>
                </div>
                <div class="p-6">
                    <form id="heroForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $heroSlides->id ?? '' }}">
                        <!-- Hero Preview -->
                        <div class="mb-8 border border-gray-200 rounded-lg overflow-hidden shadow-sm relative">
                            <div id="heroSlider" class="w-full h-64 bg-gray-100 relative overflow-hidden">
                                @if(!empty($heroSlides) && !empty($heroSlides->enableHeroSlider) && $heroSlides->enableHeroSlider == 1 && !empty($heroSlides->heroSliderImages))
                                    <?php $sliderImages = json_decode($heroSlides->heroSliderImages, true); ?>
                                    <div class="hero-slide-container flex transition-transform duration-500 ease-in-out" id="heroSlideContainer">
                                        @foreach($sliderImages as $index => $image)
                                            <div class="hero-slide flex-shrink-0 w-full h-64 relative" data-slide-index="{{ $index }}">
                                                <img class="w-full h-full object-cover" src="{{ asset('images/customization/hero/' . $image) }}" alt="Hero Slide {{ $index + 1 }}">
                                                <!-- Overlay Content for Each Slide -->
                                                <div class="absolute inset-0 flex flex-col items-center justify-center text-white hero-overlay">
                                                    <div class="hero-title-preview {{ (!empty($heroSlides->showHeroTitle) && $heroSlides->showHeroTitle == 1) ? '' : 'hidden' }}">
                                                        <h1 class="text-2xl md:text-4xl font-bold text-center">
                                                            {{ app()->getLocale() == 'ar' ? ($heroSlides->heroTitle_ar ?? $heroSlides->heroTitle_en ?? '') : ($heroSlides->heroTitle_en ?? $heroSlides->heroTitle_ar ?? '') }}
                                                        </h1>
                                                        <p class="text-sm md:text-lg text-center mt-2">
                                                            {{ app()->getLocale() == 'ar' ? ($heroSlides->heroSubtitle_ar ?? $heroSlides->heroSubtitle_en ?? '') : ($heroSlides->heroSubtitle_en ?? $heroSlides->heroSubtitle_ar ?? '') }}
                                                        </p>
                                                    </div>
                                                    <div class="hero-cta-preview {{ (!empty($heroSlides->showHeroCTA) && $heroSlides->showHeroCTA == 1) ? '' : 'hidden' }} mt-4">
                                                        <a href="{{ $heroSlides->heroCTALink ?? '#' }}" class="px-6 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-gray-100 transition duration-200">
                                                            {{ app()->getLocale() == 'ar' ? ($heroSlides->heroCTAText_ar ?? $heroSlides->heroCTAText_en ?? '') : ($heroSlides->heroCTAText_en ?? $heroSlides->heroCTAText_ar ?? '') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <!-- Navigation Arrows (Hidden if only one image) -->
                                    @if (count($sliderImages) > 1)
                                        <button type="button" id="prevSlide" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white text-blue-600 p-2 rounded-full shadow-md hover:bg-gray-100 transition opacity-75 hover:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                            </svg>
                                        </button>
                                        <button type="button" id="nextSlide" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white text-blue-600 p-2 rounded-full shadow-md hover:bg-gray-100 transition opacity-75 hover:opacity-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                        <!-- Navigation Dots (Hidden if only one image) -->
                                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2" id="sliderDots">
                                            @foreach ($sliderImages as $index => $image)
                                                <button type="button" class="w-3 h-3 rounded-full {{ $index === 0 ? 'bg-white' : 'bg-gray-400' }} hover:bg-gray-200 transition" data-slide="{{ $index }}"></button>
                                            @endforeach
                                        </div>
                                    @endif
                                @else
                                    <div class="hero-slide-container">
                                        <div class="hero-slide active">
                                            @if (!empty($heroSlides) && !empty($heroSlides->heroBackgroundDesktop))
                                                <img id="heroPreview" class="w-full h-full object-cover" src="{{ asset('images/customization/hero/' . $heroSlides->heroBackgroundDesktop) }}" alt="Hero Preview">
                                                <span id="noHeroImageText" class="text-white text-2xl font-bold absolute inset-0 flex items-center justify-center" style="display: none;">{{ __('messages.no_image') }}</span>
                                            @else
                                                <img id="heroPreview" class="w-full h-full object-cover" src="" alt="Hero Preview" style="display: none;">
                                                <span id="noHeroImageText" class="text-blue-600 text-2xl font-bold absolute inset-0 flex items-center justify-center">{{ __('messages.no_image') }}</span>
                                            @endif
                                            <!-- Overlay Content -->
                                            <div class="absolute inset-0 flex flex-col items-center justify-center text-white hero-overlay">
                                                <div id="heroTitlePreview" class="{{ (!empty($heroSlides) && !empty($heroSlides->showHeroTitle) && $heroSlides->showHeroTitle == 1) ? '' : 'hidden' }}">
                                                    <h1 class="text-2xl md:text-4xl font-bold text-center">
                                                        {{ app()->getLocale() == 'ar' ? ($heroSlides->heroTitle_ar ?? $heroSlides->heroTitle_en ?? '') : ($heroSlides->heroTitle_en ?? $heroSlides->heroTitle_ar ?? '') }}
                                                    </h1>
                                                    <p class="text-sm md:text-lg text-center mt-2">
                                                        {{ app()->getLocale() == 'ar' ? ($heroSlides->heroSubtitle_ar ?? $heroSlides->heroSubtitle_en ?? '') : ($heroSlides->heroSubtitle_en ?? $heroSlides->heroSubtitle_ar ?? '') }}
                                                    </p>
                                                </div>
                                                <div id="heroCTAPreview" class="{{ (!empty($heroSlides) && !empty($heroSlides->showHeroCTA) && $heroSlides->showHeroCTA == 1) ? '' : 'hidden' }} mt-4">
                                                    <a href="{{ $heroSlides->heroCTALink ?? '#' }}" class="px-6 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-gray-100 transition duration-200">
                                                        {{ app()->getLocale() == 'ar' ? ($heroSlides->heroCTAText_ar ?? $heroSlides->heroCTAText_en ?? '') : ($heroSlides->heroCTAText_en ?? $heroSlides->heroCTAText_ar ?? '') }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <!-- Options Toggles -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 justify-items-center">
                            <!-- Show Title Toggle -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.show_content') }}
                                    <div class="mt-2 flex items-center justify-center">
                                        <input type="checkbox" id="showTitle" name="showHeroTitle" class="toggle-checkbox"
                                               {{ !empty($heroSlides) && !empty($heroSlides->showHeroTitle) && $heroSlides->showHeroTitle == 1 ? 'checked' : '' }}>
                                        <label for="showTitle" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($heroSlides) && !empty($heroSlides->showHeroTitle) && $heroSlides->showHeroTitle == 1 ? __('messages.on') : __('messages.off') }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                            <!-- Show CTA Toggle -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.show_button') }}
                                    <div class="mt-2 flex items-center justify-center">
                                        <input type="checkbox" id="showCTA" name="showHeroCTA" class="toggle-checkbox"
                                               {{ !empty($heroSlides) && !empty($heroSlides->showHeroCTA) && $heroSlides->showHeroCTA == 1 ? 'checked' : '' }}>
                                        <label for="showCTA" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($heroSlides) && !empty($heroSlides->showHeroCTA) && $heroSlides->showHeroCTA == 1 ? __('messages.on') : __('messages.off') }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                            <!-- Enable Slider Toggle -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.enable_slider') }}
                                    <div class="mt-2 flex items-center justify-center">
                                        <input type="checkbox" id="enableSlider" name="enableHeroSlider" class="toggle-checkbox"
                                               {{ !empty($heroSlides) && !empty($heroSlides->enableHeroSlider) && $heroSlides->enableHeroSlider == 1 ? 'checked' : '' }}>
                                        <label for="enableSlider" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($heroSlides) && !empty($heroSlides->enableHeroSlider) && $heroSlides->enableHeroSlider == 1 ? __('messages.on') : __('messages.off') }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <!-- Hero and CTA Form Section -->
                        <div id="heroFormSection">
                            <div class="flex flex-wrap gap-4 {{ (!empty($heroSlides) && !empty($heroSlides->showHeroTitle) && $heroSlides->showHeroTitle == 1) ? '' : 'hidden' }}" id="titleContentSection">
                                <!-- Hero Title (English) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="heroTitle_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_title_en') }}</label>
                                    <input type="text" id="heroTitle_en" name="heroTitle_en"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.hero_title_en') }}" value="{{ $heroSlides->heroTitle_en ?? '' }}">
                                </div>
                                <!-- Hero Title (Arabic) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="heroTitle_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_title_ar') }}</label>
                                    <input type="text" id="heroTitle_ar" name="heroTitle_ar"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.hero_title_ar') }}" value="{{ $heroSlides->heroTitle_ar ?? '' }}" dir="rtl">
                                </div>
                                <!-- Hero Description (English) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="heroSubtitle_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_description_en') }}</label>
                                    <textarea id="heroSubtitle_en" name="heroSubtitle_en" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                              placeholder="{{ __('messages.hero_description_en') }}">{{ $heroSlides->heroSubtitle_en ?? '' }}</textarea>
                                </div>
                                <!-- Hero Description (Arabic) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="heroSubtitle_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_description_ar') }}</label>
                                    <textarea id="heroSubtitle_ar" name="heroSubtitle_ar" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                              placeholder="{{ __('messages.hero_description_ar') }}" dir="rtl">{{ $heroSlides->heroSubtitle_ar ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-4 mt-5 {{ (!empty($heroSlides) && !empty($heroSlides->showHeroCTA) && $heroSlides->showHeroCTA == 1) ? '' : 'hidden' }}" id="ctaContentSection">
                                <!-- CTA Button Text (English) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="ctaText_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_button_text_en') }}</label>
                                    <input type="text" id="ctaText_en" name="heroCTAText_en"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.hero_button_text_en') }}" value="{{ $heroSlides->heroCTAText_en ?? '' }}">
                                </div>
                                <!-- CTA Button Text (Arabic) -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="ctaText_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_button_text_ar') }}</label>
                                    <input type="text" id="ctaText_ar" name="heroCTAText_ar"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.hero_button_text_ar') }}" value="{{ $heroSlides->heroCTAText_ar ?? '' }}" dir="rtl">
                                </div>
                                <!-- CTA Button Link -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="ctaLink" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.hero_button_link') }}</label>
                                    <input type="text" id="ctaLink" name="ctaLink"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="/products" value="{{ $heroSlides->heroCTALink ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <!-- Desktop and Mobile Background -->
                        <div class="flex flex-col md:flex-row gap-6 mt-5" id="backgroundImagesSection">
                            <!-- Desktop Background -->
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.background_desktop') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @if(!empty($heroSlides) && !empty($heroSlides->heroBackgroundDesktop))
                                            <img id="desktopBackgroundPreview" src="{{ asset('images/customization/hero/' . $heroSlides->heroBackgroundDesktop) }}" alt="Desktop Background" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-desktop-background" id="removeDesktopBackground">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="desktopBackgroundPreview" src="" alt="No Desktop Background" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="desktopBackgroundInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName_en) && !empty($company->companyName_en) ? substr($company->companyName_en, 0, 1) : 'D' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="heroBackgroundDesktop" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="heroBackgroundDesktop" name="heroBackgroundDesktop" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.recommended_size_desktop') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Background -->
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.background_mobile') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @if(!empty($heroSlides) && !empty($heroSlides->heroBackgroundMobile))
                                            <img id="mobileBackgroundPreview" src="{{ asset('images/customization/hero/' . $heroSlides->heroBackgroundMobile) }}" alt="Mobile Background" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-mobile-background" id="removeMobileBackground">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="mobileBackgroundPreview" src="" alt="No Mobile Background" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="mobileBackgroundInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName_en) && !empty($company->companyName_en) ? substr($company->companyName_en, 0, 1) : 'C' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="heroBackgroundMobile" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="heroBackgroundMobile" name="heroBackgroundMobile" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.recommended_size_mobile') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slider Images (Shown when Enable Slider is checked) -->
                        <div class="w-full mt-5 {{ (!empty($heroSlides) && !empty($heroSlides->enableHeroSlider) && $heroSlides->enableHeroSlider == 1) ? '' : 'hidden' }}" id="sliderImagesSection">
                            <div class="flex flex-col md:flex-row gap-6">
                                <!-- Desktop Slider Images -->
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.desktop_slider_images') }}</label>
                                    <div class="flex items-start gap-4">
                                        <div class="flex gap-2 flex-wrap">
                                            <!-- Placeholder for Preview Images -->
                                            @if(!empty($heroSlides) && !empty($heroSlides->heroSliderImages))
                                                <?php $sliderImages = json_decode($heroSlides->heroSliderImages, true); ?>
                                                @foreach ($sliderImages as $index => $image)
                                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative slider-image-preview" data-index="{{ $index }}">
                                                        <img src="{{ asset('images/customization/hero/' . $image) }}" alt="Slider Image {{ $index + 1 }}" class="max-w-full max-h-full object-contain">
                                                        <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-slider-image" data-index="{{ $index }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative slider-image-preview hidden" data-index="0">
                                                    <img src="" alt="Slider Image" class="max-w-full max-h-full object-contain !hidden">
                                                    <div class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">S</div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <label for="heroSliderImages" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                {{ __('messages.upload') }}
                                            </label>
                                            <input type="file" id="heroSliderImages" name="heroSliderImages[]" accept="image/*" multiple class="hidden">
                                        </div>
                                    </div>
                                </div>
                                <!-- Mobile Slider Images -->
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.mobile_slider_images') }}</label>
                                    <div class="flex items-start gap-4">
                                        <div class="flex gap-2 flex-wrap">
                                            <!-- Placeholder for Mobile Slider Images -->
                                            @if(!empty($heroSlides) && !empty($heroSlides->heroMobileSliderImages))
                                                <?php $mobileSliderImages = json_decode($heroSlides->heroMobileSliderImages, true); ?>
                                                @foreach ($mobileSliderImages as $index => $image)
                                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative mobile-slider-image-preview" data-index="{{ $index }}">
                                                        <img src="{{ asset('images/customization/hero/' . $image) }}" alt="Mobile Slider Image {{ $index + 1 }}" class="max-w-full max-h-full object-contain">
                                                        <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-mobile-slider-image" data-index="{{ $index }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-jointype="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative mobile-slider-image-preview hidden" data-index="0">
                                                    <img src="" alt="Mobile Slider Image" class="max-w-full max-h-full object-contain !hidden">
                                                    <div class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">M</div>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <label for="heroMobileSliderImages" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-jointype="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                {{ __('messages.upload') }}
                                            </label>
                                            <input type="file" id="heroMobileSliderImages" name="heroMobileSliderImages[]" accept="image/*" multiple class="hidden">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Banner Link -->
                        <div class="mt-5">
                            <label for="bannerLink" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.banner_link') }}</label>
                            <input type="text" id="bannerLink" name="bannerLink"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                   placeholder="/shop?category=2" value="{{ $heroSlides->heroLink ?? '' }}">
                        </div>
                        <!-- Row 3: Save Changes Button -->
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-200 flex items-center">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Sections Content -->
            <div id="sections" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold">{{ __('messages.sections') }}</h2>
                        <p class="text-sm opacity-90 mt-1">{{ __('messages.customize_sections') }}</p>
                    </div>
                    <button id="addButton" class="bg-white text-blue-600 px-3 py-2 rounded-xl font-medium hover:bg-blue-100 transition-colors" data-modal-target="sectionModal" data-modal-toggle="sectionModal">
                        {{ __('messages.add') }}
                    </button>
                </div>
                <div class="p-6">
                    <div id="sectionList" class="space-y-4">
                        @if(count($productSections) > 0)
                            @foreach($productSections as $section)
                                <div class="section-card border rounded-md p-4 flex items-center" data-section-id="{{ $section->id }}">
                                    <div class="drag-handle mr-3 cursor-move text-gray-400 hover:text-blue-600" title="{{ __('messages.drag_to_reorder') }}">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-gray-800">
                                            {{ app()->getLocale() == 'ar' ? ($section->sectionTitle_ar ?? $section->sectionTitle_en) : ($section->sectionTitle_en ?? $section->sectionTitle_ar) }}
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            {{ __('messages.products') }}:
                                            @php
                                                $productIds   = explode(',', $section->products);
                                                $locale       = app()->getLocale(); 
                                                $field        = $locale === 'ar' ? 'products_ar' : 'products_en'; 
                                                $productNames = $products->whereIn('id', $productIds)->pluck($field)->implode(', ');
                                            @endphp
                                            {{ $productNames ?: __('messages.none') }}
                                        </p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button class="edit-section text-gray-600 hover:text-blue-600" data-section-id="{{ $section->id }}" data-modal-target="sectionModal" data-modal-toggle="sectionModal">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button class="delete-section text-red-600 hover:text-red-800" data-section-id="{{ $section->id }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v1h8V5a2 2 0 00-2-2zm-3 4h10"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state p-6 text-center border rounded-md bg-gray-50">
                                <p class="text-gray-600">{{ __('messages.no_sections_found') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Banners Content -->
            <div id="banners" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.banners') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.banner_description') }}</p>
                </div>
                <div class="p-6">
                    <form id="bannerForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $bannerContent->id ?? '' }}">
                        <!-- Banner Preview -->
                        <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
                            <div id="bannerPreviewContainer" class="w-full h-80 relative overflow-hidden bg-gray-100">
                                @if(!empty($bannerContent->bannerBackgroundDesktop))
                                    <img id="bannerImagePreview" class="w-full h-full object-contain transition-all duration-700" src="{{ asset('images/customization/banner/' . $bannerContent->bannerBackgroundDesktop) }}" alt="Banner Preview">
                                @else
                                    <img id="bannerImagePreview" class="w-full h-full object-contain transition-all duration-700 hidden" src="" alt="Banner Preview">
                                    <div class="w-full h-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">
                                        <span id="noBannerImageText" class="text-white text-2xl font-light">{{ __('messages.no_image_uploaded') }}</span>
                                    </div>
                                @endif
                                <!-- Modern Overlay Content -->
                                <div class="absolute inset-0 flex items-center justify-start px-12 pointer-events-none">
                                    <div class="max-w-md backdrop-blur-sm bg-black/40 p-8 rounded-xl border border-white/20 pointer-events-auto">
                                        <div id="bannerTitlePreview" class="{{ (!empty($bannerContent->showBannerTitle) && $bannerContent->showBannerTitle == 1) ? '' : 'hidden' }}">
                                            <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                                                {{ app()->getLocale() == 'ar' ? ($bannerContent->bannerTitle_ar ?? $bannerContent->bannerTitle_en ?? __('messages.your_banner_title')) : ($bannerContent->bannerTitle_en ?? $bannerContent->bannerTitle_ar ?? __('messages.your_banner_title')) }}
                                            </h1>
                                            <div class="w-20 h-1 bg-white mt-4 mb-4"></div>
                                            <p class="text-base md:text-lg text-white/90 font-light">
                                                {{ app()->getLocale() == 'ar' ? ($bannerContent->bannerSubtitle_ar ?? $bannerContent->bannerSubtitle_en ?? __('messages.your_banner_description')) : ($bannerContent->bannerSubtitle_en ?? $bannerContent->bannerSubtitle_ar ?? __('messages.your_banner_description')) }}
                                            </p>
                                        </div>
                                        <div id="bannerCTAPreview" class="{{ (!empty($bannerContent->showBannerCTA) && $bannerContent->showBannerCTA == 1) ? '' : 'hidden' }} mt-6">
                                            <a href="{{ $bannerContent->bannerLink ?? '#' }}" class="inline-block px-8 py-3 bg-white text-black rounded-full font-medium hover:bg-opacity-90 transition duration-300 shadow-lg">
                                                {{ app()->getLocale() == 'ar' ? ($bannerContent->bannerCTAText_ar ?? $bannerContent->bannerCTAText_en ?? __('messages.shop_now')) : ($bannerContent->bannerCTAText_en ?? $bannerContent->bannerCTAText_ar ?? __('messages.shop_now')) }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Options Toggles -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 justify-items-center">
                            <!-- Show Title Toggle -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.show_content') }}
                                    <div class="mt-2 flex items-center justify-center">
                                        <input type="checkbox" id="showBannerTitle" name="showBannerTitle" class="toggle-checkbox"
                                               {{ !empty($bannerContent->showBannerTitle) && $bannerContent->showBannerTitle == 1 ? 'checked' : '' }}>
                                        <label for="showBannerTitle" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($bannerContent->showBannerTitle) && $bannerContent->showBannerTitle == 1 ? __('messages.on') : __('messages.off') }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                            <!-- Show CTA Toggle -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('messages.show_button') }}
                                    <div class="mt-2 flex items-center justify-center">
                                        <input type="checkbox" id="showBannerCTA" name="showBannerCTA" class="toggle-checkbox"
                                               {{ !empty($bannerContent->showBannerCTA) && $bannerContent->showBannerCTA == 1 ? 'checked' : '' }}>
                                        <label for="showBannerCTA" class="toggle-label"></label>
                                        <span class="toggle-status ml-2 text-sm text-gray-600">
                                            {{ !empty($bannerContent->showBannerCTA) && $bannerContent->showBannerCTA == 1 ? __('messages.on') : __('messages.off') }}
                                        </span>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <!-- Banner and CTA Form Section -->
                        <div id="bannerFormSection">
                            <div class="flex flex-wrap gap-4 {{ (!empty($bannerContent->showBannerTitle) && $bannerContent->showBannerTitle == 1) ? '' : 'hidden' }}" id="bannerTitleContentSection">
                                <!-- Banner Title English -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerTitle_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.title_en') }}</label>
                                    <input type="text" id="bannerTitle_en" name="bannerTitle_en"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.enter_banner_title_en') }}" value="{{ $bannerContent->bannerTitle_en ?? '' }}">
                                </div>
                                <!-- Banner Title Arabic -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerTitle_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.title_ar') }}</label>
                                    <input type="text" id="bannerTitle_ar" name="bannerTitle_ar"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.enter_banner_title_ar') }}" value="{{ $bannerContent->bannerTitle_ar ?? '' }}">
                                </div>
                                <!-- Banner Description English -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerSubtitle_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.subtitle_en') }}</label>
                                    <textarea id="bannerSubtitle_en" name="bannerSubtitle_en" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                              placeholder="{{ __('messages.enter_banner_description_en') }}">{{ $bannerContent->bannerSubtitle_en ?? '' }}</textarea>
                                </div>
                                <!-- Banner Description Arabic -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerSubtitle_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.subtitle_ar') }}</label>
                                    <textarea id="bannerSubtitle_ar" name="bannerSubtitle_ar" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                              placeholder="{{ __('messages.enter_banner_description_ar') }}">{{ $bannerContent->bannerSubtitle_ar ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-4 mt-5 {{ (!empty($bannerContent->showBannerCTA) && $bannerContent->showBannerCTA == 1) ? '' : 'hidden' }}" id="bannerCTAContentSection">
                                <!-- CTA Button Text English -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerCTAText_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.cta_text_en') }}</label>
                                    <input type="text" id="bannerCTAText_en" name="bannerCTAText_en"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.shop_now') }}" value="{{ $bannerContent->bannerCTAText_en ?? '' }}">
                                </div>
                                <!-- CTA Button Text Arabic -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerCTAText_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.cta_text_ar') }}</label>
                                    <input type="text" id="bannerCTAText_ar" name="bannerCTAText_ar"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="{{ __('messages.shop_now') }}" value="{{ $bannerContent->bannerCTAText_ar ?? '' }}">
                                </div>
                                <!-- Banner Link -->
                                <div class="flex-1 min-w-[200px]">
                                    <label for="bannerLink" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.banner_link') }}</label>
                                    <input type="text" id="bannerLink" name="bannerLink"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none bg-[#F5F5F5]"
                                           placeholder="/shop?category=2" value="{{ $bannerContent->bannerLink ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <!-- Desktop and Mobile Background -->
                        <div class="flex flex-col md:flex-row gap-6 mt-5" id="bannerBackgroundImagesSection">
                            <!-- Desktop Background -->omization/bann
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.background_desktop') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @if(!empty($bannerContent->bannerBackgroundDesktop))
                                            <img id="bannerDesktopBackgroundPreview" src="{{ asset('images/customization/banner/' . $bannerContent->bannerBackgroundDesktop) }}" alt="Desktop Background" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-desktop-background" id="removeBannerDesktopBackground">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="bannerDesktopBackgroundPreview" src="" alt="No Desktop Background" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="bannerDesktopBackgroundInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName) && !empty($company->companyName) ? substr($company->companyName, 0, 1) : 'C' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="bannerBackgroundDesktop" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="bannerBackgroundDesktop" name="bannerBackgroundDesktop" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.recommended_size_desktop') }}</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Mobile Background -->
                            <div class="w-full md:w-1/2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.background_mobile') }}</label>
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative">
                                        @if(!empty($bannerContent->bannerBackgroundMobile))
                                            <img id="bannerMobileBackgroundPreview" src="{{ asset('images/customization/banner/' . $bannerContent->bannerBackgroundMobile) }}" alt="Mobile Background" class="max-w-full max-h-full object-contain">
                                            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-mobile-background" id="removeBannerMobileBackground">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        @else
                                            <img id="bannerMobileBackgroundPreview" src="" alt="No Mobile Background" class="max-w-full max-h-full object-contain !hidden">
                                            <div id="bannerMobileBackgroundInitial" class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl">
                                                {{ isset($company->companyName) && !empty($company->companyName) ? substr($company->companyName, 0, 1) : 'C' }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <label for="bannerBackgroundMobile" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            {{ __('messages.upload') }}
                                        </label>
                                        <input type="file" id="bannerBackgroundMobile" name="bannerBackgroundMobile" accept="image/*" class="hidden">
                                        <p class="mt-1 text-sm text-gray-500">{{ __('messages.recommended_size_mobile') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Save Changes Button -->
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveBannerChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-300 flex items-center">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Reels Content -->
            <div id="reels" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.reels') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.reels_description') }}</p>
                </div>
                <div class="p-6">
                    <form id="reelsForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $reelsContent->id ?? '' }}">
                        <!-- Brand Title Section -->
                        <div class="flex flex-wrap gap-4 mb-4">
                            <!-- Brand Title English -->
                            <div class="flex-1 min-w-[200px]">
                                <label for="brandTitle_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.brand_title_en') }}</label>
                                <input type="text" id="brandTitle_en" name="brand_title_en" value="{{ $company->brand_heading_en ?? '' }}" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 bg-[#F5F5F5]" placeholder="{{ __('messages.enter_brand_title_en') }}">
                            </div>
                            <!-- Brand Title Arabic -->
                            <div class="flex-1 min-w-[200px]">
                                <label for="brandTitle_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.brand_title_ar') }}</label>
                                <input type="text" id="brandTitle_ar" name="brand_title_ar" value="{{ $company->brand_heading_ar ?? '' }}" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 bg-[#F5F5F5]" placeholder="{{ __('messages.enter_brand_title_ar') }}">
                            </div>
                        </div>
                        <!-- Description Section -->
                        <div class="flex flex-wrap gap-4 mb-4">
                            <!-- Description English -->
                            <div class="flex-1 min-w-[200px]">
                                <label for="description_en" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.description_en') }}</label>
                                <textarea id="description_en" name="description_en" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_en') }}" rows="2">{{ $company->brand_description_en ?? '' }}</textarea>
                            </div>
                            <!-- Description Arabic -->
                            <div class="flex-1 min-w-[200px]">
                                <label for="description_ar" class="block mb-2 text-sm font-medium text-gray-700">{{ __('messages.description_ar') }}</label>
                                <textarea id="description_ar" name="description_ar" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 bg-[#F5F5F5]" placeholder="{{ __('messages.enter_description_ar') }}" rows="2">{{ $company->brand_description_ar ?? '' }}</textarea>
                            </div>
                        </div>
                        <!-- Reels Upload Section -->
                        <div class="w-full mt-6" id="reelsUploadSection">
                            <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('messages.reels_videos') }}</label>
                            <div class="flex flex-col space-y-4">
                                <div class="flex flex-wrap gap-4" id="reelsPreviewContainer">
                                    @if(!empty($reelsContent->reels_videos))
                                        <?php 
                                            $reelsVideos = json_decode($reelsContent->reels_videos, true); 
                                            $reelsLinks = json_decode($reelsContent->reels_links, true) ?? [];
                                        ?>
                                        @foreach ($reelsVideos as $index => $video)
                                            <div class="w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative reels-video-preview existing-video" data-index="{{ $index }}">
                                                <video src="{{ asset('videos/reels/' . $video) }}" class="max-w-full max-h-full object-contain" muted></video>
                                                <div class="w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl !hidden">R</div>
                                                <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-reels-video" data-index="{{ $index }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                                <button type="button" class="absolute bottom-0 right-0 bg-blue-500 text-white p-1 rounded-full shadow-md hover:bg-blue-600 transition set-reel-link" data-index="{{ $index }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                                    </svg>
                                                </button>
                                                <input type="hidden" name="reelLinks[{{ $index }}]" class="reel-link" value="{{ $reelsLinks[$index] ?? '' }}">
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="flex items-center gap-3 mt-2">
                                    <label for="reelsVideos" class="cursor-pointer inline-flex items-center p-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                        </svg>
                                        {{ __('messages.upload_videos') }}
                                    </label>
                                    <input type="file" id="reelsVideos" name="reelsVideos[]" accept="video/mp4,video/quicktime,video/x-msvideo" multiple class="hidden">
                                    <div class="text-sm text-gray-500">
                                        <p>{{ __('messages.reels_video_format') }}</p>
                                        <p>{{ __('messages.reels_video_instructions') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Save Changes Button -->
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveReelsChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-200 flex items-center">
                                <span>{{ __('messages.save_changes') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Navbar Content -->
            <div id="navbar" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.navbar_categories') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.navbar_categories_description') }}</p>
                </div>
                <div class="p-6">
                    <form id="categoryForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $selectedCategories->id ?? '' }}">
                        <div class="mb-4">
                            <label for="headerCategories" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.select_categories_for_navbar') }}</label>
                            <select id="headerCategories" name="headerCategories[]" class="w-full select2" multiple="multiple" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ isset($selectedCategories->name) && in_array($category->id, explode(',', $selectedCategories->name)) ? 'selected' : '' }}>
                                        {{ app()->getLocale() == 'ar' ? ($category->category_ar ?? $category->category ?? htmlspecialchars($category->category)) : ($category->category ?? $category->category_ar ?? htmlspecialchars($category->category)) }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-500">{{ __('messages.navbar_categories_instruction') }}</p>
                        </div>
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveCategoryChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-200 flex items-center">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Circle Content -->
            <div id="circle" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.subcategories') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.subcategories_description') }}</p>
                </div>
                <div class="p-6">
                    <form id="subcategoryForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $selectedSubcategories->id ?? '' }}">
                        <div class="mb-4">
                            <label for="headerSubcategories" class="block text-sm font-medium text-gray-700 mb-1">{{ __('messages.select_subcategories_for_navbar') }}</label>
                            <select id="headerSubcategories" name="headerSubcategories[]" class="w-full select2" multiple="multiple" required>
                                @foreach($subcategories as $subcategory)
                                    <option value="{{ $subcategory->id }}"
                                        {{ isset($selectedSubcategories->name) && in_array($subcategory->id, explode(',', $selectedSubcategories->name)) ? 'selected' : '' }}>
                                        {{ $subcategory->subCategory }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-500">{{ __('messages.subcategories_instruction') }}</p>
                        </div>
                        <div class="flex justify-end mt-6 pt-4 border-t border-gray-200">
                            <button type="submit" id="saveSubcategoryChangesBtn" class="px-6 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition duration-200 flex items-center">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- Stores Content -->
            <div id="stores" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold">{{ __('messages.stores') }}</h2>
                        <p class="text-sm opacity-90 mt-1">{{ __('messages.customize_stores') }}</p>
                    </div>
                    <button id="addStoreButton" class="bg-white text-blue-600 px-3 py-2 rounded-xl font-medium hover:bg-blue-100 transition-colors" data-modal-target="storeModal" data-modal-toggle="storeModal">
                        {{ __('messages.add') }}
                    </button>
                </div>
                <div class="p-6">
                    <div id="storeList" class="space-y-4">
                        @if($stores->isNotEmpty())
                            @foreach($stores as $store)
                                <div class="store-card border rounded-lg p-5 flex flex-col md:flex-row md:items-center shadow-sm hover:shadow-md transition-shadow" data-store-id="{{ $store->id }}">
                                    <div class="flex-grow">
                                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $store->name ?? __('messages.not_available') }}</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2 text-gray-600">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                {{ $store->email ?? __('messages.not_available') }}
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                {{ $store->address ?? __('messages.not_available') }}
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $store->working_hours ?? __('messages.not_available') }}
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                                {{ $store->contact_person ?? __('messages.not_available') }}
                                            </div>
                                            @if($store->google_location_link)
                                                <div class="flex items-center md:col-span-2 mt-1">
                                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                                    </svg>
                                                    <a href="{{ $store->google_location_link }}" target="_blank" class="text-blue-600 hover:underline">
                                                        {{ __('messages.view_on_map') }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex space-x-3 mt-4 md:mt-0 md:ml-4">
                                        <button class="edit-store text-gray-600 hover:text-blue-600 p-2 rounded-full hover:bg-gray-100" data-store-id="{{ $store->id }}" data-modal-target="storeModal" data-modal-toggle="storeModal">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button class="delete-store text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-50" data-store-id="{{ $store->id }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v1h8V5a2 2 0 00-2-2zm-3 4h10"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="empty-state p-6 text-center border rounded-md bg-gray-50">
                                <p class="text-gray-600">{{ __('messages.no_stores_found') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Footer Content -->
            <div id="footer" class="content-tab hidden">
                <div class="bg-blue-600 text-white px-6 py-4">
                    <h2 class="text-xl font-bold">{{ __('messages.footer_settings') }}</h2>
                    <p class="text-sm opacity-90 mt-1">{{ __('messages.footer_settings_description') }}</p>
                </div>
                <div class="p-6">
                    <form id="footerSettingsForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $socialmediaContent->id ?? '' }}">
                        <div class="mb-4">
                            <div class="flex items-center mb-4">
                                <input type="checkbox" name="show_social_links" id="show_social_links" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                    {{ isset($socialmediaContent->show_social_links) && $socialmediaContent->show_social_links ? 'checked' : '' }}>
                                <label for="show_social_links" class="ml-2 font-medium">{{ __('messages.show_social_links') }}</label>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg mb-6">
                            <table class="w-full">
                                <thead class="!bg-black !text-white">
                                    <tr class="bg-gray-50 border-b border-gray-200">
                                        <th style="background: black;" class="p-3 text-left w-16">{{ __('messages.active') }}</th>
                                        <th style="background: black;" class="p-3 text-left">{{ __('messages.platform') }}</th>
                                        <th style="background: black;" class="p-3 text-left">{{ __('messages.url') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Facebook -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_facebook_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_facebook_active) && $socialmediaContent->social_facebook_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_facebook') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_facebook_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_facebook') }}" value="{{ $socialmediaContent->social_facebook_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- Instagram -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_instagram_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_instagram_active) && $socialmediaContent->social_instagram_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_instagram') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_instagram_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_instagram') }}" value="{{ $socialmediaContent->social_instagram_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- LinkedIn -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_linkedin_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_linkedin_active) && $socialmediaContent->social_linkedin_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_linkedin') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_linkedin_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_linkedin') }}" value="{{ $socialmediaContent->social_linkedin_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- Twitter/X -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_twitter_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_twitter_active) && $socialmediaContent->social_twitter_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_twitter') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_twitter_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_twitter') }}" value="{{ $socialmediaContent->social_twitter_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- YouTube -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_youtube_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_youtube_active) && $socialmediaContent->social_youtube_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_youtube') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_youtube_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_youtube') }}" value="{{ $socialmediaContent->social_youtube_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- Pinterest -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_pinterest_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_pinterest_active) && $socialmediaContent->social_pinterest_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_pinterest') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_pinterest_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_pinterest') }}" value="{{ $socialmediaContent->social_pinterest_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- WhatsApp -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_whatsapp_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_whatsapp_active) && $socialmediaContent->social_whatsapp_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_whatsapp') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_whatsapp_number" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_whatsapp') }}" value="{{ $socialmediaContent->social_whatsapp_number ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- TikTok -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_tiktok_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_tiktok_active) && $socialmediaContent->social_tiktok_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_tiktok') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_tiktok_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_tiktok') }}" value="{{ $socialmediaContent->social_tiktok_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- Play Store -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_playstore_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_playstore_active) && $socialmediaContent->social_playstore_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_playstore') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_playstore_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_playstore') }}" value="{{ $socialmediaContent->social_playstore_url ?? '' }}">
                                        </td>
                                    </tr>
                                    <!-- iOS App Store -->
                                    <tr class="border-b border-gray-200">
                                        <td class="p-3">
                                            <input type="checkbox" name="social_ios_active" class="rounded border-gray-300 text-blue-600 focus:ring-blue-200"
                                                {{ isset($socialmediaContent->social_ios_active) && $socialmediaContent->social_ios_active ? 'checked' : '' }}>
                                        </td>
                                        <td class="p-3 font-medium">{{ __('messages.platform_ios') }}</td>
                                        <td class="p-3">
                                            <input type="text" name="social_ios_url" class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                                placeholder="{{ __('messages.placeholder_ios') }}" value="{{ $socialmediaContent->social_ios_url ?? '' }}">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- Footer Background and Text Color -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Footer Background -->
                            <div>
                                <label for="footer_background" class="block font-medium mb-2">{{ __('messages.footer_background') }}</label>
                                <input type="text" name="footer_background" id="footer_background"
                                    class="w-full rounded-md border-gray-300 text-sm focus:border-blue-300 focus:ring-blue-200"
                                    placeholder="{{ __('messages.placeholder_footer_background') }}"
                                    value="{{ $socialmediaContent->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }}"
                                    oninput="document.getElementById('footerBackgroundPreview').style.background = this.value">
                                <div id="footerBackgroundPreview" class="mt-2 h-10 rounded-md border border-gray-200" style="background: {{ $socialmediaContent->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }}; color: {{ $socialmediaContent->footer_text_color ?? '#ffffff' }};">
                                    <span class="text-center leading-10 block">{{ __('messages.footer_preview_text') }}</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">{{ __('messages.footer_background_description') }}</p>
                            </div>
                            <!-- Footer Text Color -->
                            <div>
                                <label for="footer_text_color" class="block font-medium mb-2">{{ __('messages.footer_text_color') }}</label>
                                <input type="color" name="footer_text_color" id="footer_text_color"
                                    class="w-full h-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-300 focus:outline-none"
                                    value="{{ $socialmediaContent->footer_text_color ?? '#ffffff' }}"
                                    oninput="document.getElementById('footerBackgroundPreview').style.color = this.value">
                                <p class="text-sm text-gray-500 mt-1">{{ __('messages.footer_text_color_description') }}</p>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" id="saveFooterSettingsBtn" class="px-4 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 focus:ring-4 focus:ring-blue-200 transition">
                                {{ __('messages.save_changes') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <div>
</div>
<!-- Section Modal -->
<div id="sectionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50" aria-hidden="true">
    <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
        <button type="button" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600" data-modal-toggle="sectionModal">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <h3 id="modalTitle" class="text-lg font-semibold">{{ __('messages.add_section') }}</h3>
        <form id="sectionForm" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" id="sectionId" name="sectionId">
            <div>
                <label for="sectionTitle_en" class="block text-sm font-medium text-gray-700">{{ __('messages.section_title_en') }}</label>
                <input type="text" id="sectionTitle_en" name="sectionTitle_en" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="sectionTitle_ar" class="block text-sm font-medium text-gray-700">{{ __('messages.section_title_ar') }}</label>
                <input type="text" id="sectionTitle_ar" name="sectionTitle_ar" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="products" class="block text-sm font-medium text-gray-700">{{ __('messages.products') }}</label>
                <select id="products" name="products[]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" multiple required>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">
                            {{ app()->getLocale() == 'ar' ? ($product->products_ar ?? $product->products_en) : ($product->products_en ?? $product->products_ar) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300" data-modal-toggle="sectionModal">{{ __('messages.cancel') }}</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>
</div>
<!-- Store Modal -->
<div id="storeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50" aria-hidden="true">
    <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
        <button type="button" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600" data-modal-toggle="storeModal">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        <h3 id="storeModalTitle" class="text-lg font-semibold">{{ __('messages.add_store') }}</h3>
        <form id="storeForm" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" id="storeId" name="storeId">
            <div>
                <label for="storeName" class="block text-sm font-medium text-gray-700">{{ __('messages.store_name') }}</label>
                <input type="text" id="storeName" name="name" placeholder="{{ __('messages.placeholder_store_name') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="storeEmail" class="block text-sm font-medium text-gray-700">{{ __('messages.email') }}</label>
                <input type="email" id="storeEmail" name="email" placeholder="{{ __('messages.placeholder_email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="storeAddress" class="block text-sm font-medium text-gray-700">{{ __('messages.address') }}</label>
                <textarea id="storeAddress" name="address" placeholder="{{ __('messages.placeholder_address') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required></textarea>
            </div>
            <div>
                <label for="workingHours" class="block text-sm font-medium text-gray-700">{{ __('messages.working_hours') }}</label>
                <input type="text" id="workingHours" name="working_hours" placeholder="{{ __('messages.placeholder_working_hours') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="googleLocation" class="block text-sm font-medium text-gray-700">{{ __('messages.google_location') }}</label>
                <input type="url" id="googleLocation" name="google_location_link" placeholder="{{ __('messages.placeholder_google_location') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div>
                <label for="contactPerson" class="block text-sm font-medium text-gray-700">{{ __('messages.contact_person') }}</label>
                <input type="text" id="contactPerson" name="contact_person" placeholder="{{ __('messages.placeholder_contact_person') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300" data-modal-toggle="storeModal">{{ __('messages.cancel') }}</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">{{ __('messages.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
@section('scripts')
<script>
$(document).ready(function(){
    const config = {
        saveCompany     : '{{ route("updateCompanyData") }}',
        saveHero        : '{{ route("updateHeroSection") }}',
        saveProducts    : '{{ route("updateProductSection") }}',
        updateOrder     : '{{ route("updateSectionOrder") }}',
        saveBanner      : '{{ route("updateBannerSection") }}',
        saveReels       : '{{ route("updateReelsSection") }}',
        saveCategory    : '{{ route("updateCategorySection") }}',
        saveSubcategory : '{{ route("updateSubcategorySection") }}',
        footer          : '{{ route("updateFooterSection") }}',
        updateHomepageSectionOrder: '{{ route("updateHomepageSectionOrder") }}',
        toggleSectionStatus: '{{ route("toggleSectionStatus") }}',
        getSection      : function(id){
            return '{{ route("getSection", ":id") }}'.replace(':id', id);
        },
        deleteSection   : function(id){
            return '{{ route("deleteSection", ":id") }}'.replace(':id', id);
        },
        saveStore       : '{{ route("saveStore") }}',
        getStore        : function(id){
            return '{{ route("getStore", ":id") }}'.replace(':id', id);
        },
        deleteStore     : function(id){
            return '{{ route("deleteStore", ":id") }}'.replace(':id', id);
        },
    };

    // Mark existing desktop slider images
    $('#sliderImagesSection .flex.gap-2').first().find('.slider-image-preview').each(function(){
        $(this).addClass('existing-image');
    });
    
    // Mark existing mobile slider images
    $('#sliderImagesSection .flex.gap-2').last().find('.mobile-slider-image-preview').each(function(){
        $(this).addClass('existing-image');
    });

    // Reset store modal for adding a new store
    $('#addStoreButton').on('click', function(){
        $('#storeModalTitle').text('{{ __("messages.add_store") }}');
        $('#storeForm')[0].reset();
        $('#storeId').val('');
        $('#storeName').val('');
        $('#storeEmail').val('');
        $('#storeAddress').val('');
        $('#workingHours').val('');
        $('#googleLocation').val('');
        $('#contactPerson').val('');
        $('#storeModal').removeClass('hidden');
    });

    // Edit store
    $('.edit-store').on('click', function(){
        const storeId = $(this).data('store-id');
        $('#storeModalTitle').text('{{ __("messages.edit_store") }}');
        $('#storeId').val(storeId);
        $.ajax({
            url: '{{ route("getStore", ":id") }}'.replace(':id', storeId),
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    const storeData = res.data;
                    $('#storeName').val(storeData.name);
                    $('#storeEmail').val(storeData.email);
                    $('#storeAddress').val(storeData.address);
                    $('#workingHours').val(storeData.working_hours);
                    $('#googleLocation').val(storeData.google_location_link);
                    $('#contactPerson').val(storeData.contact_person);
                    $('#storeModal').removeClass('hidden');
                }else{
                    toastr.error(res.message || '{{ __("messages.failed_to_fetch_store") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_fetch_store") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    });

    // Delete store
    $('.delete-store').on('click', function(){
        const storeId = $(this).data('store-id');
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_store") }}',
            type: 'blue',
            useBootstrap: false,
            buttons: {
                delete: {
                    text: '{{ __("messages.delete") }}',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: '{{ route("deleteStore", ":id") }}'.replace(':id', storeId),
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(res){
                                if(res.success){
                                    toastr.success(res.message || '{{ __("messages.store_deleted") }}');
                                    $(`[data-store-id="${storeId}"]`).remove();
                                    if($('#storeList').children().length === 0){
                                        $('#storeList').html(`
                                            <div class="empty-state p-6 text-center border rounded-md bg-gray-50">
                                                <p class="text-gray-600">{{ __("messages.no_stores_found") }}</p>
                                            </div>
                                        `);
                                    }
                                }else{
                                    toastr.error(res.message || '{{ __("messages.failed_to_delete_store") }}');
                                }
                            },
                            error: function(xhr){
                                toastr.error('{{ __("messages.failed_to_delete_store") }}');
                            }
                        });
                    }
                },
                cancel: {
                    text: '{{ __("messages.cancel") }}',
                    btnClass: 'btn-default'
                }
            }
        });
    });

    // Handle Display WhatsApp toggle
    $('#displayWhatsapp').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#displayWhatsappValue').val(isChecked ? 'Yes' : 'No');
    });

    // Initialize Sortable for Homepage Sections
    $('#homepageSectionList').sortable({
        handle: '.drag-handle',
        placeholder: 'section-placeholder bg-blue-50 border-2 border-dashed border-blue-300 rounded-md p-4 mb-4',
        forcePlaceholderSize: true,
        opacity: 0.8,
        cursor: 'move',
        tolerance: 'pointer',
        helper: 'clone',
        start: function(event, ui){
            $(ui.item).addClass('sorting');
            $(ui.placeholder).height($(ui.item).height());
        },
        stop: function(event, ui){
            $(ui.item).removeClass('sorting');
        },
        update: function(event, ui){
            const order = $(this).sortable('toArray', { attribute: 'data-section-id' });
            updateHomepageSectionOrder(order);
        }
    }).disableSelection();

    // Toggle Section Status
    $('.toggle-section-status').on('change', function(){
        const sectionId = $(this).data('section-id');
        const isEnabled = $(this).is(':checked') ? 1 : 0;
        $.ajax({
            url: config.toggleSectionStatus,
            method: 'POST',
            data: {
                section_id: sectionId,
                is_enabled: isEnabled
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $(`[data-section-id="${sectionId}"] .text-sm`).text(`{{ __("messages.status") }}: ${isEnabled ? '{{ __("messages.enabled") }}' : '{{ __("messages.disabled") }}'}`);
                }else{
                    toastr.error(res.message || '{{ __("messages.failed_to_update_section_status") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.failed_to_update_section_status") }}');
            }
        });
    });

    // Update Homepage Section Order
    function updateHomepageSectionOrder(order){
        $.ajax({
            url: config.updateHomepageSectionOrder,
            method: 'POST',
            data: { order: order },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                }else{
                    toastr.error(res.message || '{{ __("messages.failed_to_update_section_order") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.failed_to_update_section_order") }}');
            }
        });
    }

    // Initialize jQuery UI Sortable for Product Sections
    $('#sectionList').sortable({
        handle: '.drag-handle',
        placeholder: 'section-placeholder bg-blue-50 border-2 border-dashed border-blue-300 rounded-md p-4 mb-4',
        forcePlaceholderSize: true,
        opacity: 0.8,
        cursor: 'move',
        tolerance: 'pointer',
        helper: 'clone',
        start: function(event, ui){
            $(ui.item).addClass('sorting');
            $(ui.placeholder).height($(ui.item).height());
        },
        stop: function(event, ui){
            $(ui.item).removeClass('sorting');
        },
        update: function(event, ui){
            const order = $(this).sortable('toArray', { attribute: 'data-section-id' });
            updateSectionOrder(order);
        }
    }).disableSelection();

    // Function to update section order
    function updateSectionOrder(order){
        $.ajax({
            url: config.updateOrder,
            method: 'POST',
            data: { order: order },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.section_order_updated") }}');
                }else{
                    toastr.error(res.message || '{{ __("messages.failed_to_update_section_order") }}');
                }
            },
            error: function(xhr){
                toastr.error('{{ __("messages.failed_to_update_section_order") }}');
            }
        });
    }

    // Reset modal when opening for a new section
    $('#addButton').on('click', function(){
        $('#modalTitle').text('{{ __("messages.add_section") }}');
        $('#sectionForm')[0].reset();
        $('#sectionId').val('');
        $('#sectionTitle_en').val('');
        $('#sectionTitle_ar').val('');
        $('#products').val([]).trigger('change');
        $('#sectionModal').removeClass('hidden');
    });

    // Edit section
    $('.edit-section').on('click', function(){
        const sectionId = $(this).data('section-id');
        $('#modalTitle').text('{{ __("messages.edit_section") }}');
        $('#sectionId').val(sectionId);
        $.ajax({
            url: config.getSection(sectionId),
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    const sectionData = res.data;
                    $('#sectionTitle_en').val(sectionData.sectionTitle_en);
                    $('#sectionTitle_ar').val(sectionData.sectionTitle_ar);
                    $('#products').val(sectionData.products).trigger('change');
                    $('#sectionModal').removeClass('hidden');
                }else{
                    toastr.error(res.message || '{{ __("messages.failed_to_fetch_section") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_fetch_section") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    });

    // Delete section
    $('.delete-section').on('click', function(){
        const sectionId = $(this).data('section-id');
        $.confirm({
            title: '{{ __("messages.delete_confirmation") }}',
            content: '{{ __("messages.confirm_delete_section") }}',
            type: 'blue',
            useBootstrap: false,
            buttons: {
                delete: {
                    text: '{{ __("messages.delete") }}',
                    btnClass: 'btn-blue',
                    action: function(){
                        $.ajax({
                            url: config.deleteSection(sectionId),
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(res){
                                if(res.success){
                                    toastr.success(res.message || '{{ __("messages.section_deleted") }}');
                                    $(`[data-section-id="${sectionId}"]`).remove();
                                    if($('#sectionList').children().length === 0){
                                        $('#sectionList').html(`
                                            <div class="empty-state p-6 text-center border rounded-md bg-gray-50">
                                                <p class="text-gray-600">{{ __("messages.no_sections_found") }}</p>
                                            </div>
                                        `);
                                    }
                                }else{
                                    toastr.error(res.message || '{{ __("messages.failed_to_delete_section") }}');
                                }
                            },
                            error: function(xhr){
                                toastr.error('{{ __("messages.failed_to_delete_section") }}');
                            }
                        });
                    }
                },
                cancel: {
                    text: '{{ __("messages.cancel") }}',
                    btnClass: 'btn-default'
                }
            }
        });
    });

    // Initialize Select2 for dropdowns
    $('#products, #headerCategories, #headerSubcategories').select2({
        placeholder: "{{ __("messages.select") }}",
        allowClear: true,
        width: '100%'
    });

    // Hero Slider Navigation
    (function(){
        const $sliderContainer = $('#heroSlideContainer');
        const $slides = $sliderContainer.find('.hero-slide');
        const $prevButton = $('#prevSlide');
        const $nextButton = $('#nextSlide');
        const $dots = $('#sliderDots button');
        let currentIndex = 0;
        const totalSlides = $slides.length;

        function updateSlider(){
            const offset = -currentIndex * 100;
            $sliderContainer.css('transform', `translateX(${offset}%)`);
            $dots.removeClass('bg-white').addClass('bg-gray-400');
            $dots.eq(currentIndex).removeClass('bg-gray-400').addClass('bg-white');
            const $currentSlide = $slides.eq(currentIndex);
            const $overlay = $currentSlide.find('.hero-overlay');
            const showTitle = $('#showTitle').is(':checked');
            const showCTA = $('#showCTA').is(':checked');
            $overlay.find('.hero-title-preview').toggleClass('hidden', !showTitle);
            $overlay.find('.hero-cta-preview').toggleClass('hidden', !showCTA);
        }

        $prevButton.on('click', function(){
            if(currentIndex > 0){
                currentIndex--;
            }else{
                currentIndex = totalSlides - 1;
            }
            updateSlider();
        });

        $nextButton.on('click', function(){
            if(currentIndex < totalSlides - 1){
                currentIndex++;
            }else{
                currentIndex = 0;
            }
            updateSlider();
        });

        $dots.on('click', function(){
            const slideIndex = $(this).data('slide');
            currentIndex = slideIndex;
            updateSlider();
        });

        if(totalSlides > 1){
            updateSlider();
        }else{
            const $overlay = $slides.find('.hero-overlay');
            const showTitle = $('#showTitle').is(':checked');
            const showCTA = $('#showCTA').is(':checked');
            $overlay.find('.hero-title-preview').toggleClass('hidden', !showTitle);
            $overlay.find('.hero-cta-preview').toggleClass('hidden', !showCTA);
        }
    })();

    // Sidebar navigation functionality
    $('.sidebar-item').on('click', function(e){
        e.preventDefault();
        const tabId = $(this).data('tab');
        $('.sidebar-item').removeClass('text-blue-600 font-medium').addClass('text-gray-700');
        $('.sidebar-item span').removeClass('opacity-100').addClass('opacity-0');
        $(this).removeClass('text-gray-700').addClass('text-blue-600 font-medium');
        $(this).find('span').removeClass('opacity-0').addClass('opacity-100');
        $('.content-tab').addClass('hidden');
        $('#' + tabId).removeClass('hidden');
    });

    // Function to create remove button
    function createRemoveButton(id, className){
        return `
            <button type="button" class="absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition ${className}" id="${id}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        `;
    }

    // Add hidden inputs to track removal status
    if(!$('#removeLogoFlag').length){
        $('#logoFaviconForm').append('<input type="hidden" id="removeLogoFlag" name="removeLogoFlag" value="false">');
    }
    if(!$('#removeFaviconFlag').length){
        $('#logoFaviconForm').append('<input type="hidden" id="removeFaviconFlag" name="removeFaviconFlag" value="false">');
    }
    if(!$('#removeDesktopBackgroundFlag').length){
        $('#heroForm').append('<input type="hidden" id="removeDesktopBackgroundFlag" name="removeDesktopBackgroundFlag" value="false">');
    }
    if(!$('#removeMobileBackgroundFlag').length){
        $('#heroForm').append('<input type="hidden" id="removeMobileBackgroundFlag" name="removeMobileBackgroundFlag" value="false">');
    }
    if(!$('#removeSliderImagesFlag').length){
        $('#heroForm').append('<input type="hidden" id="removeSliderImagesFlag" name="removeSliderImagesFlag" value="">');
    }
    if(!$('#removeMobileSliderImagesFlag').length){
        $('#heroForm').append('<input type="hidden" id="removeMobileSliderImagesFlag" name="removeMobileSliderImagesFlag" value="">');
    }
    if(!$('#removeBannerDesktopBackgroundFlag').length){
        $('#bannerForm').append('<input type="hidden" id="removeBannerDesktopBackgroundFlag" name="removeBannerDesktopBackgroundFlag" value="false">');
    }
    if(!$('#removeBannerMobileBackgroundFlag').length){
        $('#bannerForm').append('<input type="hidden" id="removeBannerMobileBackgroundFlag" name="removeBannerMobileBackgroundFlag" value="false">');
    }
    if(!$('#removeReelsVideosFlag').length){
        $('#reelsForm').append('<input type="hidden" id="removeReelsVideosFlag" name="removeReelsVideosFlag" value="">');
    }

    // Common function to set initial letter for all image inputs
    function setInitialLetter(){
        const companyName = $('#companyName_en').val() || 'C';
        const firstLetter = companyName.charAt(0).toUpperCase();

        // Company Logo
        if($('#companyLogoPreview').hasClass('!hidden') || !$('#companyLogoPreview').attr('src') || $('#companyLogoPreview').attr('src') === ''){
            $('#companyLogoInitial').html(firstLetter);
            $('#companyLogoInitial').removeClass('!hidden').addClass('flex');
            $('#companyLogoPreview').addClass('!hidden');
        }else{
            $('#companyLogoInitial').addClass('!hidden').removeClass('flex');
            $('#companyLogoPreview').removeClass('!hidden');
        }

        // Favicon
        if($('#faviconPreview').hasClass('!hidden') || !$('#faviconPreview').attr('src') || $('#faviconPreview').attr('src') === ''){
            $('#faviconInitial').html(firstLetter);
            $('#faviconInitial').removeClass('!hidden').addClass('flex');
            $('#faviconPreview').addClass('!hidden');
        }else{
            $('#faviconInitial').addClass('!hidden').removeClass('flex');
            $('#faviconPreview').removeClass('!hidden');
        }

        // Desktop Background
        if($('#desktopBackgroundPreview').hasClass('!hidden') || !$('#desktopBackgroundPreview').attr('src') || $('#desktopBackgroundPreview').attr('src') === ''){
            $('#desktopBackgroundInitial').html(firstLetter);
            $('#desktopBackgroundInitial').removeClass('!hidden').addClass('flex');
            $('#desktopBackgroundPreview').addClass('!hidden');
            $('#heroPreview').hide();
            $('#noHeroImageText').show();
        }else{
            $('#desktopBackgroundInitial').addClass('!hidden').removeClass('flex');
            $('#desktopBackgroundPreview').removeClass('!hidden');
            $('#heroPreview').show();
            $('#noHeroImageText').hide();
        }

        // Mobile Background
        if($('#mobileBackgroundPreview').hasClass('!hidden') || !$('#mobileBackgroundPreview').attr('src') || $('#mobileBackgroundPreview').attr('src') === ''){
            $('#mobileBackgroundInitial').html(firstLetter);
            $('#mobileBackgroundInitial').removeClass('!hidden').addClass('flex');
            $('#mobileBackgroundPreview').addClass('!hidden');
        }else{
            $('#mobileBackgroundInitial').addClass('!hidden').removeClass('flex');
            $('#mobileBackgroundPreview').removeClass('!hidden');
        }

        // Desktop Slider Images Initials
        $('.slider-image-preview').each(function(){
            if($(this).find('img').hasClass('!hidden') || !$(this).find('img').attr('src') || $(this).find('img').attr('src') === ''){
                $(this).find('div').html('S');
                $(this).find('div').removeClass('!hidden').addClass('flex');
                $(this).find('img').addClass('!hidden');
            }else{
                $(this).find('div').addClass('!hidden').removeClass('flex');
                $(this).find('img').removeClass('!hidden');
            }
        });

        // Mobile Slider Images Initials
        $('.mobile-slider-image-preview').each(function(){
            if($(this).find('img').hasClass('!hidden') || !$(this).find('img').attr('src') || $(this).find('img').attr('src') === ''){
                $(this).find('div').html('M');
                $(this).find('div').removeClass('!hidden').addClass('flex');
                $(this).find('img').addClass('!hidden');
            }else{
                $(this).find('div').addClass('!hidden').removeClass('flex');
                $(this).find('img').removeClass('!hidden');
            }
        });

        // Reels Videos Initials
        $('.reels-video-preview').each(function(){
            if($(this).find('video').hasClass('!hidden') || !$(this).find('video').attr('src') || $(this).find('video').attr('src') === ''){
                $(this).find('div').html('R');
                $(this).find('div').removeClass('!hidden').addClass('flex');
                $(this).find('video').addClass('!hidden');
            }else{
                $(this).find('div').addClass('!hidden').removeClass('flex');
                $(this).find('video').removeClass('!hidden');
            }
        });

        // Banner Desktop Background
        if($('#bannerDesktopBackgroundPreview').hasClass('!hidden') || !$('#bannerDesktopBackgroundPreview').attr('src') || $('#bannerDesktopBackgroundPreview').attr('src') === ''){
            $('#bannerDesktopBackgroundInitial').html(firstLetter);
            $('#bannerDesktopBackgroundInitial').removeClass('!hidden').addClass('flex');
            $('#bannerDesktopBackgroundPreview').addClass('!hidden');
            $('#bannerImagePreview').hide();
            $('#noBannerImageText').show();
        }else{
            $('#bannerDesktopBackgroundInitial').addClass('!hidden').removeClass('flex');
            $('#bannerDesktopBackgroundPreview').removeClass('!hidden');
            $('#bannerImagePreview').show();
            $('#noBannerImageText').hide();
        }

        // Banner Mobile Background
        if($('#bannerMobileBackgroundPreview').hasClass('!hidden') || !$('#bannerMobileBackgroundPreview').attr('src') || $('#bannerMobileBackgroundPreview').attr('src') === ''){
            $('#bannerMobileBackgroundInitial').html(firstLetter);
            $('#bannerMobileBackgroundInitial').removeClass('!hidden').addClass('flex');
            $('#bannerMobileBackgroundPreview').addClass('!hidden');
        }else{
            $('#bannerMobileBackgroundInitial').addClass('!hidden').removeClass('flex');
            $('#bannerMobileBackgroundPreview').removeClass('!hidden');
        }
    }

    // Call on page load
    setInitialLetter();

    // Update initials when company name changes
    $('#companyName_en').on('input', function(){
        setInitialLetter();
    });

    // File input preview functionality for company logo
    $('#companyLogo').change(function(){
        if(this.files && this.files[0]){
            var reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#companyLogoPreview').closest('div');
                $('#companyLogoPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#companyLogoInitial').addClass('!hidden');
                $('#removeLogoFlag').val('false');
                $previewContainer.find('#removeCompanyLogo').remove();
                $previewContainer.append(createRemoveButton('removeCompanyLogo', ''));
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove company logo functionality
    $(document).on('click', '#removeCompanyLogo', function(){
        $('#companyLogo').val('');
        $('#companyLogoPreview').attr('src', '').addClass('!hidden');
        $('#companyLogoInitial').removeClass('!hidden');
        $('#removeLogoFlag').val('true');
        $(this).remove();
        setInitialLetter();
    });

    // File input preview functionality for favicon
    $('#favicon').change(function(){
        if(this.files && this.files[0]){
            var reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#faviconPreview').closest('div');
                $('#faviconPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#faviconInitial').addClass('!hidden');
                $('#removeFaviconFlag').val('false');
                $previewContainer.find('#removeFavicon').remove();
                $previewContainer.append(createRemoveButton('removeFavicon', ''));
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove favicon functionality
    $(document).on('click', '#removeFavicon', function(){
        $('#favicon').val('');
        $('#faviconPreview').attr('src', '').addClass('!hidden');
        $('#faviconInitial').removeClass('!hidden');
        $('#removeFaviconFlag').val('true');
        $(this).remove();
        setInitialLetter();
    });

    // Hero background desktop file handling
    $('#heroBackgroundDesktop').change(function(){
        if(this.files && this.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#desktopBackgroundPreview').closest('div');
                $('#desktopBackgroundPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#desktopBackgroundInitial').addClass('!hidden');
                $('#removeDesktopBackgroundFlag').val('false');
                $previewContainer.find('.remove-desktop-background').remove();
                $previewContainer.append(createRemoveButton('removeDesktopBackground', 'remove-desktop-background'));
                $('#heroPreview').attr('src', e.target.result).show();
                $('#noHeroImageText').hide();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove desktop background
    $(document).on('click', '.remove-desktop-background', function(){
        $('#heroBackgroundDesktop').val('');
        $('#desktopBackgroundPreview').attr('src', '').addClass('!hidden');
        $('#desktopBackgroundInitial').removeClass('!hidden');
        $('#removeDesktopBackgroundFlag').val('true');
        $(this).remove();
        $('#heroPreview').hide();
        $('#noHeroImageText').show();
        setInitialLetter();
    });

    // Hero background mobile file handling
    $('#heroBackgroundMobile').change(function(){
        if(this.files && this.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#mobileBackgroundPreview').closest('div');
                $('#mobileBackgroundPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#mobileBackgroundInitial').addClass('!hidden');
                $('#removeMobileBackgroundFlag').val('false');
                $previewContainer.find('.remove-mobile-background').remove();
                $previewContainer.append(createRemoveButton('removeMobileBackground', 'remove-mobile-background'));
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove mobile background
    $(document).on('click', '.remove-mobile-background', function(){
        $('#heroBackgroundMobile').val('');
        $('#mobileBackgroundPreview').attr('src', '').addClass('!hidden');
        $('#mobileBackgroundInitial').removeClass('!hidden');
        $('#removeMobileBackgroundFlag').val('true');
        $(this).remove();
        setInitialLetter();
    });

    // Hero slider images file handling
    $('#heroSliderImages').change(function(){
        if(this.files && this.files.length > 0){
            const $previewContainer = $('#sliderImagesSection .flex.gap-2').first();
            const existingPreviews = $previewContainer.find('.slider-image-preview');
            const totalImages = existingPreviews.length + this.files.length;
            if(totalImages > 5){
                toastr.error('{{ __("messages.max_5_desktop_slider_images") }}');
                $(this).val(''); // Clear the file input
                return;
            }
            $.each(this.files, function(index, file){
                const reader = new FileReader();
                reader.onload = function(e){
                    const newIndex = 'new-' + Date.now() + '-' + index;
                    const $previewDiv = $('<div>').addClass('w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative slider-image-preview').attr('data-index', newIndex);
                    const $img = $('<img>').attr({
                        src: e.target.result,
                        alt: `Slider Image`,
                        class: 'max-w-full max-h-full object-contain'
                    });
                    const $removeButton = $(createRemoveButton(`removeSliderImage${newIndex}`, 'remove-slider-image')).attr('data-index', newIndex);
                    const $initialDiv = $('<div>').addClass('w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl !hidden').html('S');
                    $previewDiv.append($img).append($removeButton).append($initialDiv);
                    $previewContainer.append($previewDiv);
                    updateSliderPreview();
                };
                reader.readAsDataURL(file);
            });
        }
    });

    // Remove desktop slider image
    $(document).on('click', '.remove-slider-image', function(){
        const $preview = $(this).closest('.slider-image-preview');
        // Check if this is an existing image (has data from server)
        if($preview.hasClass('existing-image')){
            const index = $preview.data('index');
            let indices = $('#removeSliderImagesFlag').val() ? $('#removeSliderImagesFlag').val().split(',').filter(Boolean).map(Number) : [];
            if(!indices.includes(index)){
                indices.push(index);
            }
            $('#removeSliderImagesFlag').val(indices.join(','));
        }
        // Remove the preview
        $preview.remove();
        // Update remaining previews - don't reindex existing images
        let existingIndex = 0;
        $('.slider-image-preview').each(function(i){
            if($(this).hasClass('existing-image')){
                // Keep original index for existing images
            } else {
                // New images get sequential indices after existing ones
                $(this).attr('data-index', 'new-' + i);
                $(this).find('.remove-slider-image').attr('data-index', 'new-' + i);
            }
        });
        updateSliderPreview();
    });

    // Hero mobile slider images file handling
    $('#heroMobileSliderImages').change(function(){
        if(this.files && this.files.length > 0){
            const $previewContainer = $('#sliderImagesSection .flex.gap-2').last();
            const existingPreviews = $previewContainer.find('.mobile-slider-image-preview');
            const totalImages = existingPreviews.length + this.files.length;
            if(totalImages > 5){
                toastr.error('{{ __("messages.max_5_mobile_slider_images") }}');
                $(this).val(''); // Clear the file input
                return;
            }
            $.each(this.files, function(index, file){
                const reader = new FileReader();
                reader.onload = function(e){
                    const newIndex = 'new-' + Date.now() + '-' + index;
                    const $previewDiv = $('<div>').addClass('w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative mobile-slider-image-preview').attr('data-index', newIndex);
                    const $img = $('<img>').attr({
                        src: e.target.result,
                        alt: `Mobile Slider Image`,
                        class: 'max-w-full max-h-full object-contain'
                    });
                    const $removeButton = $(createRemoveButton(`removeMobileSliderImage${newIndex}`, 'remove-mobile-slider-image')).attr('data-index', newIndex);
                    const $initialDiv = $('<div>').addClass('w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl !hidden').html('M');
                    $previewDiv.append($img).append($removeButton).append($initialDiv);
                    $previewContainer.append($previewDiv);
                    updateSliderPreview();
                };
                reader.readAsDataURL(file);
            });
        }
    });

    // Remove mobile slider image
    $(document).on('click', '.remove-mobile-slider-image', function(){
        const $preview = $(this).closest('.mobile-slider-image-preview');
        // Check if this is an existing image (has data from server)
        if($preview.hasClass('existing-image')){
            const index = $preview.data('index');
            let indices = $('#removeMobileSliderImagesFlag').val() ? $('#removeMobileSliderImagesFlag').val().split(',').filter(Boolean).map(Number) : [];
            if(!indices.includes(index)){
                indices.push(index);
            }
            $('#removeMobileSliderImagesFlag').val(indices.join(','));
        }
        // Remove the preview
        $preview.remove();
        // Update remaining previews - don't reindex existing images
        $('.mobile-slider-image-preview').each(function(i){
            if($(this).hasClass('existing-image')){
                // Keep original index for existing images
            } else {
                // New images get sequential indices
                $(this).attr('data-index', 'new-' + i);
                $(this).find('.remove-mobile-slider-image').attr('data-index', 'new-' + i);
            }
        });
        updateSliderPreview();
    });

    // Update slider preview based on form inputs
    function updateSliderPreview(){
        const titleEn = $('#heroTitle_en').val();
        const titleAr = $('#heroTitle_ar').val();
        const subtitleEn = $('#heroSubtitle_en').val();
        const subtitleAr = $('#heroSubtitle_ar').val();
        const ctaTextEn = $('#ctaText_en').val();
        const ctaTextAr = $('#ctaText_ar').val();
        const ctaLink = $('#ctaLink').val();
        const showTitle = $('#showTitle').is(':checked');
        const showCTA = $('#showCTA').is(':checked');
        const enableSlider = $('#enableSlider').is(':checked');
        const locale = '{{ app()->getLocale() }}';

        const title = locale === 'ar' ? (titleAr || titleEn) : (titleEn || titleAr);
        const subtitle = locale === 'ar' ? (subtitleAr || subtitleEn) : (subtitleEn || subtitleAr);
        const ctaText = locale === 'ar' ? (ctaTextAr || ctaTextEn) : (ctaTextEn || ctaTextAr);

        $('.hero-title-preview h1').text(title || '');
        $('.hero-title-preview p').text(subtitle || '');
        $('.hero-cta-preview a').text(ctaText || '').attr('href', ctaLink || '#');
        $('.hero-title-preview').toggleClass('hidden', !showTitle);
        $('.hero-cta-preview').toggleClass('hidden', !showCTA);

        // Reset visibility for all preview elements
        $('#heroSlideContainer').addClass('hidden');
        $('#heroPreview').hide();
        $('#noHeroImageText').hide();
        $('#desktopBackgroundPreview').addClass('!hidden');
        $('#mobileBackgroundPreview').addClass('!hidden');

        if (enableSlider) {
            // Show slider and hide background images
            $('#heroSlider').removeClass('hidden');
            $('#desktopBackgroundPreview').addClass('!hidden');
            $('#mobileBackgroundPreview').addClass('!hidden');
            $('#backgroundImagesSection').addClass('!hidden');
            const $slides = $('.slider-image-preview:not(.hidden) img, .mobile-slider-image-preview:not(.hidden) img');
            if ($slides.length > 0) {
                const $container = $('#heroSlideContainer').empty().removeClass('hidden');
                $slides.each(function(index){
                    const $slide = $('<div>').addClass('hero-slide flex-shrink-0 w-full h-64 relative').attr('data-slide-index', index);
                    const $img = $('<img>').addClass('w-full h-full object-cover').attr('src', $(this).attr('src'));
                    const $overlay = $('<div>').addClass('absolute inset-0 flex flex-col items-center justify-center text-white hero-overlay');
                    const $titleDiv = $('<div>').addClass('hero-title-preview').toggleClass('hidden', !showTitle);
                    $titleDiv.append($('<h1>').addClass('text-2xl md:text-4xl font-bold text-center').text(title || ''));
                    $titleDiv.append($('<p>').addClass('text-sm md:text-lg text-center mt-2').text(subtitle || ''));
                    const $ctaDiv = $('<div>').addClass('hero-cta-preview mt-4').toggleClass('hidden', !showCTA);
                    $ctaDiv.append($('<a>').attr('href', ctaLink || '#').addClass('px-6 py-2 bg-white text-blue-600 rounded-lg font-medium hover:bg-gray-100 transition duration-200').text(ctaText || ''));
                    $overlay.append($titleDiv).append($ctaDiv);
                    $slide.append($img).append($overlay);
                    $container.append($slide);
                });
                const $dotsContainer = $('#sliderDots').empty();
                $slides.each(function(index){
                    $dotsContainer.append($('<button>').attr('type', 'button').addClass(`w-3 h-3 rounded-full ${index === 0 ? 'bg-white' : 'bg-gray-400'} hover:bg-gray-200 transition`).attr('data-slide', index));
                });
                $('#prevSlide, #nextSlide').toggleClass('hidden', $slides.length <= 1);
                $('#sliderDots').toggleClass('hidden', $slides.length <= 1);
            } else {
                $('#noHeroImageText').show();
            }
        } else {
            $('#backgroundImagesSection').removeClass('!hidden');
            // Hide slider and show appropriate background image
            $('#heroSlider').addClass('hidden');
            const $desktopPreview = $('#desktopBackgroundPreview');
            const $mobilePreview = $('#mobileBackgroundPreview');
            const isMobileView = window.innerWidth < 768; // Adjust breakpoint as needed
            const $targetPreview = isMobileView && $mobilePreview.attr('src') ? $mobilePreview : $desktopPreview;

            if ($targetPreview.attr('src') && !$targetPreview.hasClass('!hidden')) {
                $('#heroPreview').attr('src', $targetPreview.attr('src')).show();
                $('#noHeroImageText').hide();
                $targetPreview.removeClass('!hidden');
            } else {
                $('#heroPreview').hide();
                $('#noHeroImageText').show();
                $targetPreview.addClass('!hidden');
            }
        }
    }

    // Update banner preview based on form inputs
    function updateBannerPreview() {
        const titleEn = $('#bannerTitle_en').val();
        const titleAr = $('#bannerTitle_ar').val();
        const subtitleEn = $('#bannerSubtitle_en').val();
        const subtitleAr = $('#bannerSubtitle_ar').val();
        const ctaTextEn = $('#bannerCTAText_en').val();
        const ctaTextAr = $('#bannerCTAText_ar').val();
        const bannerLink = $('#bannerLink').val();
        const showTitle = $('#showBannerTitle').is(':checked');
        const showCTA = $('#showBannerCTA').is(':checked');
        const locale = '{{ app()->getLocale() }}';

        const title = locale === 'ar' ? (titleAr || titleEn) : (titleEn || titleAr);
        const subtitle = locale === 'ar' ? (subtitleAr || subtitleEn) : (subtitleEn || subtitleAr);
        const ctaText = locale === 'ar' ? (ctaTextAr || ctaTextEn) : (ctaTextEn || ctaTextAr);

        $('#bannerTitlePreview h1').text(title || '{{ __("messages.your_banner_title") }}');
        $('#bannerTitlePreview p').text(subtitle || '{{ __("messages.your_banner_description") }}');
        $('#bannerCTAPreview a').text(ctaText || '{{ __("messages.shop_now") }}').attr('href', bannerLink || '#');
        $('#bannerTitlePreview').toggleClass('hidden', !showTitle);
        $('#bannerCTAPreview').toggleClass('hidden', !showCTA);

        // Handle image visibility
        const $desktopPreview = $('#bannerDesktopBackgroundPreview');
        const $mobilePreview = $('#bannerMobileBackgroundPreview');
        const isMobileView = window.innerWidth < 768;
        
        const desktopSrc = $desktopPreview.attr('src');
        const mobileSrc = $mobilePreview.attr('src');
        const hasDesktop = desktopSrc && desktopSrc !== '' && !$desktopPreview.hasClass('!hidden');
        const hasMobile = mobileSrc && mobileSrc !== '' && !$mobilePreview.hasClass('!hidden');
        
        const $targetPreview = (isMobileView && hasMobile) ? $mobilePreview : (hasDesktop ? $desktopPreview : null);

        if ($targetPreview && $targetPreview.attr('src')) {
            $('#bannerImagePreview').attr('src', $targetPreview.attr('src')).removeClass('hidden');
            $('#noBannerImageText').parent().hide();
        } else {
            $('#bannerImagePreview').addClass('hidden');
            $('#noBannerImageText').parent().show();
        }
    }

    // Banner background desktop file handling
    $('#bannerBackgroundDesktop').change(function(){
        if(this.files && this.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#bannerDesktopBackgroundPreview').closest('div');
                $('#bannerDesktopBackgroundPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#bannerDesktopBackgroundInitial').addClass('!hidden');
                $('#removeBannerDesktopBackgroundFlag').val('false');
                $previewContainer.find('.remove-desktop-background').remove();
                $previewContainer.append(createRemoveButton('removeBannerDesktopBackground', 'remove-desktop-background'));
                $('#bannerImagePreview').attr('src', e.target.result).show();
                $('#noBannerImageText').hide();
                updateBannerPreview();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove banner desktop background
    $(document).on('click', '#removeBannerDesktopBackground', function(){
        $('#bannerBackgroundDesktop').val('');
        $('#bannerDesktopBackgroundPreview').attr('src', '').addClass('!hidden');
        $('#bannerDesktopBackgroundInitial').removeClass('!hidden');
        $('#removeBannerDesktopBackgroundFlag').val('true');
        $(this).remove();
        $('#bannerImagePreview').hide();
        $('#noBannerImageText').show();
        setInitialLetter();
        updateBannerPreview();
    });

    // Banner background mobile file handling
    $('#bannerBackgroundMobile').change(function(){
        if(this.files && this.files[0]){
            const reader = new FileReader();
            reader.onload = function(e){
                const $previewContainer = $('#bannerMobileBackgroundPreview').closest('div');
                $('#bannerMobileBackgroundPreview').attr('src', e.target.result).removeClass('!hidden');
                $('#bannerMobileBackgroundInitial').addClass('!hidden');
                $('#removeBannerMobileBackgroundFlag').val('false');
                $previewContainer.find('.remove-mobile-background').remove();
                $previewContainer.append(createRemoveButton('removeBannerMobileBackground', 'remove-mobile-background'));
                updateBannerPreview();
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    // Remove banner mobile background
    $(document).on('click', '#removeBannerMobileBackground', function(){
        $('#bannerBackgroundMobile').val('');
        $('#bannerMobileBackgroundPreview').attr('src', '').addClass('!hidden');
        $('#bannerMobileBackgroundInitial').removeClass('!hidden');
        $('#removeBannerMobileBackgroundFlag').val('true');
        $(this).remove();
        setInitialLetter();
        updateBannerPreview();
    });

    // Handle banner toggle switches
    $('#showBannerTitle').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#bannerTitleContentSection').toggleClass('hidden', !isChecked);
        updateBannerPreview();
    });

    $('#showBannerCTA').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#bannerCTAContentSection').toggleClass('hidden', !isChecked);
        updateBannerPreview();
    });

    // Real-time input updates for banner bilingual fields
    $('#bannerTitle_en, #bannerTitle_ar, #bannerSubtitle_en, #bannerSubtitle_ar, #bannerCTAText_en, #bannerCTAText_ar, #bannerLink').on('input', updateBannerPreview);

    // Reels videos file handling
    $('#reelsVideos').change(function(){
        if(this.files && this.files.length > 0){
            const $previewContainer = $('#reelsPreviewContainer');
            const existingPreviews  = $previewContainer.find('.reels-video-preview:not(.hidden)');
            const totalVideos       = existingPreviews.length + this.files.length;
            // Validate total videos
            if(totalVideos > 10){
                toastr.error('You can upload a maximum of 10 videos.');
                return;
            }
            // Validate file sizes (100MB = 100 * 1024 * 1024 bytes)
            const maxSize  = 100 * 1024 * 1024;
            let validFiles = true;
            for(let file of this.files){
                if(file.size > maxSize){
                    toastr.error(`File "${file.name}" exceeds 100MB limit.`);
                    validFiles = false;
                    break;
                }
            }
            if(!validFiles) return;
            $.each(this.files, function(index, file){
                const reader  = new FileReader();
                reader.onload = function(e){
                    const videoIndex  = existingPreviews.length + index;
                    const $previewDiv = $('<div>').addClass('w-16 h-16 bg-gray-100 border border-gray-300 rounded-md flex items-center justify-center overflow-hidden relative reels-video-preview').attr('data-index', videoIndex);
                    const $video = $('<video>').attr({
                        src: e.target.result,
                        class: 'max-w-full max-h-full object-contain',
                        muted: true
                    });
                    const $removeButton = $('<button>').attr({
                        type: 'button',
                        class: 'absolute top-0 right-0 bg-red-500 text-white p-1 rounded-full shadow-md hover:bg-red-600 transition remove-reels-video',
                        'data-index': videoIndex
                    }).html(`
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    `);
                    const $linkButton = $('<button>').attr({
                        type: 'button',
                        class: 'absolute bottom-0 right-0 bg-blue-500 text-white p-1 rounded-full shadow-md hover:bg-blue-600 transition set-reel-link',
                        'data-index': videoIndex
                    }).html(`
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    `);
                    const $initialDiv = $('<div>').addClass('w-full h-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold text-2xl').html('R');
                    // Initially hide the placeholder as we have a video
                    $initialDiv.addClass('!hidden');
                    const $linkInput = $('<input>').attr({
                        type: 'hidden',
                        name: `reelLinks[${videoIndex}]`,
                        class: 'reel-link',
                        value: ''
                    });
                    $previewDiv.append($video).append($initialDiv).append($removeButton).append($linkButton).append($linkInput);
                    $previewContainer.append($previewDiv);
                    // Play the video preview for a moment
                    $video[0].play();
                    setTimeout(function() {
                        $video[0].pause();
                    }, 2000);
                    toastr.success('Reel added. Click the link button to set a product link.');
                    updateReelIndices(); // Update indices after adding
                };
                reader.readAsDataURL(file);
            });
        }
    });

    // Update indices for all reel previews and inputs
    function updateReelIndices(){
        const $previewContainer = $('#reelsPreviewContainer');
        $previewContainer.find('.reels-video-preview').each(function(index){
            const oldIndex = $(this).attr('data-index');
            // Update data index
            $(this).attr('data-index', index);
            // Update remove button index
            $(this).find('.remove-reels-video').attr('data-index', index);
            // Update link button index
            $(this).find('.set-reel-link').attr('data-index', index);
            // Update link input name with new index
            $(this).find('.reel-link').attr('name', `reelLinks[${index}]`);
            // If this is a newly added video, we won't add it to removal tracking
            if(!$(this).hasClass('existing-video')){
                return;
            }
            // If the index changed and it's an existing video, update in removal tracking
            const removeReelsVideosFlag = $('#removeReelsVideosFlag').val();
            if(removeReelsVideosFlag){
                const indices = removeReelsVideosFlag.split(',').filter(Boolean);
                const indexInRemoval = indices.indexOf(oldIndex);
                if(indexInRemoval !== -1){
                    indices[indexInRemoval] = index.toString();
                    $('#removeReelsVideosFlag').val(indices.join(','));
                }
            }
        });
    }

    // Remove reels video
    $(document).on('click', '.remove-reels-video', function(){
        const $previewDiv = $(this).closest('.reels-video-preview');
        const index = $previewDiv.data('index');
        if($previewDiv.hasClass('existing-video')){
            // This is an existing video, track for deletion on the server
            const removeReelsVideosFlag = $('#removeReelsVideosFlag').val();
            const indices = removeReelsVideosFlag ? removeReelsVideosFlag.split(',').filter(Boolean) : [];
            indices.push(index.toString());
            $('#removeReelsVideosFlag').val(indices.join(','));
        }
        // Remove the preview
        $previewDiv.remove();
        // Update indices after removal
        updateReelIndices();
        toastr.info('Reel removed. Changes will be applied when you save.');
    });

    // Set reel link
    $(document).on('click', '.set-reel-link', function(e) {
        e.stopPropagation(); // Prevent the video click event
        const $previewDiv = $(this).closest('.reels-video-preview');
        const videoIndex  = $previewDiv.data('index');
        const currentLink = $previewDiv.find('.reel-link').val();
        $.confirm({
            title: 'Set Product Link',
            content: `
                <form id="reelLinkForm">
                    <label for="reelLink">Product Link</label>
                    <input type="url" id="reelLink" class="border p-2 w-full" placeholder="https://example.com/product" value="${currentLink}" />
                </form>
            `,
            type: 'blue',
            useBootstrap: false,
            buttons: {
                save: {
                    text: 'Save',
                    btnClass: 'btn-blue',
                    action: function(){
                        const link = $('#reelLink').val();
                        if(link && !/^(https?:\/\/)/i.test(link)){
                            toastr.error('Please enter a valid URL starting with http:// or https://');
                            return false;
                        }
                        $previewDiv.find('.reel-link').val(link || '');
                        toastr.success('Product link updated.');
                    }
                },
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-default'
                }
            }
        });
    });

    // Handle reel click to play/pause video
    $(document).on('click', '.reels-video-preview', function(e){
        // Ignore clicks on buttons
        if($(e.target).hasClass('remove-reels-video') || 
           $(e.target).hasClass('set-reel-link') || 
           $(e.target).closest('.remove-reels-video').length || 
           $(e.target).closest('.set-reel-link').length) {
            return;
        }
        const $video = $(this).find('video')[0];
        if($video){
            if($video.paused){
                $video.play();
            }else{
                $video.pause();
            }
        }
    });

    // Initialize existing videos with proper class
    $(document).ready(function(){
        $('#reelsPreviewContainer').find('.reels-video-preview').each(function(){
            $(this).addClass('existing-video');
            // Ensure videos are properly displayed
            const $video = $(this).find('video');
            const $placeholder = $(this).find('div:not(.remove-reels-video):not(.set-reel-link)').first();
            if($video.length && $video.attr('src')){
                $placeholder.addClass('!hidden');
            }else{
                $video.addClass('!hidden');
            }
        });
    });

    // Handle toggle switches for hero section
    $('#showTitle').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#titleContentSection').toggleClass('hidden', !isChecked);
        updateSliderPreview();
    });

    $('#showCTA').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#ctaContentSection').toggleClass('hidden', !isChecked);
        updateSliderPreview();
    });

    $('#enableSlider').on('change', function(){
        const isChecked = $(this).is(':checked');
        $(this).next('.toggle-label').toggleClass('bg-blue-600', isChecked).toggleClass('bg-gray-300', !isChecked);
        $(this).closest('label').find('.toggle-status').text(isChecked ? '{{ __("messages.on") }}' : '{{ __("messages.off") }}');
        $('#sliderImagesSection').toggleClass('hidden', !isChecked);
        updateSliderPreview();
    });

    // Real-time input updates for hero bilingual fields
    $('#heroTitle_en, #heroTitle_ar, #heroSubtitle_en, #heroSubtitle_ar, #ctaText_en, #ctaText_ar, #ctaLink').on('input', updateSliderPreview);

    // Form submission for Logo & Favicon
    $('#logoFaviconForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: config.saveCompany,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message);
                    $('#removeLogoFlag').val('false');
                    $('#removeFaviconFlag').val('false');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_company") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Form submission for hero section
    $('#heroForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        // Explicitly set the removal flags
        formData.set('removeDesktopBackgroundFlag', $('#removeDesktopBackgroundFlag').val());
        formData.set('removeMobileBackgroundFlag', $('#removeMobileBackgroundFlag').val());
        formData.set('removeSliderImagesFlag', $('#removeSliderImagesFlag').val());
        formData.set('removeMobileSliderImagesFlag', $('#removeMobileSliderImagesFlag').val());
        formData.append('showHeroTitle', $('#showTitle').is(':checked') ? 1 : 0);
        formData.append('showHeroCTA', $('#showCTA').is(':checked') ? 1 : 0);
        formData.append('enableHeroSlider', $('#enableSlider').is(':checked') ? 1 : 0);
        $('#saveChangesBtn').prop('disabled', true).text('{{ __("messages.saving") }}...');
        $.ajax({
            url: config.saveHero,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.hero_section_saved") }}');
                    if(res.data && res.data.id){
                        $('#heroForm input[name="id"]').val(res.data.id);
                    }
                    // Reset flags after successful save
                    $('#removeDesktopBackgroundFlag').val('false');
                    $('#removeMobileBackgroundFlag').val('false');
                    $('#removeSliderImagesFlag').val('');
                    $('#removeMobileSliderImagesFlag').val('');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.something_went_wrong") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                $('#saveChangesBtn').prop('disabled', false).text('{{ __("messages.save_changes") }}');
            }
        });
    });

    // Form submission for section
    $('#sectionForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: config.saveProducts,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.section_saved") }}');
                    $('#sectionModal').addClass('hidden');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.something_went_wrong") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    });

    // Form submission for banner section
    $('#bannerForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);
        
        // Explicitly set the removal flags
        formData.set('removeBannerDesktopBackgroundFlag', $('#removeBannerDesktopBackgroundFlag').val());
        formData.set('removeBannerMobileBackgroundFlag', $('#removeBannerMobileBackgroundFlag').val());
        
        formData.append('showBannerTitle', $('#showBannerTitle').is(':checked') ? 1 : 0);
        formData.append('showBannerCTA', $('#showBannerCTA').is(':checked') ? 1 : 0);
        
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        
        $.ajax({
            url: config.saveBanner,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.banner_section_saved") }}');
                    $('#removeBannerDesktopBackgroundFlag').val('false');
                    $('#removeBannerMobileBackgroundFlag').val('false');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_banner") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Form submission for Categories
    $('#categoryForm').submit(function(e){
        e.preventDefault();
        let formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: config.saveCategory,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.category_section_saved") }}');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_category") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Handle subcategory form submission
    $('#subcategoryForm').submit(function(e){
        e.preventDefault();
        let formData       = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: config.saveSubcategory,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.subcategory_section_saved") }}');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_subcategory") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Store form submission
    $('#storeForm').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        $.ajax({
            url: '{{ route("saveStore") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.store_saved") }}');
                    $('#storeModal').addClass('hidden');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.something_went_wrong") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            }
        });
    });

    // Handle Footer form submission
    $('#footerSettingsForm').on('submit', function(e){
        e.preventDefault();
        const formData     = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: config.footer,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res){
                if(res.success){
                    toastr.success('{{ __("messages.footer_section_saved") }}');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_footer") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Form submission for Reels
    $('#reelsForm').submit(function(e){
        e.preventDefault();
        const formData     = new FormData(this);
        const submitBtn    = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        // Disable the button and show loading state
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> {{ __("messages.saving") }}');
        $.ajax({
            url: config.saveReels,
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                if(res.success){
                    toastr.success(res.message || '{{ __("messages.reels_section_saved") }}');
                    // Clear the removal flag after successful save
                    $('#removeReelsVideosFlag').val('');
                    location.reload();
                }else{
                    toastr.error(res.message || '{{ __("messages.something_went_wrong") }}');
                }
            },
            error: function(xhr){
                let errorMessage = '{{ __("messages.failed_to_save_reels") }}';
                if(xhr.responseJSON && xhr.responseJSON.message){
                    errorMessage = xhr.responseJSON.message;
                }
                toastr.error(errorMessage);
            },
            complete: function(){
                // Restore button state
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });

    // Initialize previews on page load
    updateSliderPreview();
    updateBannerPreview();
});
</script>
@endsection