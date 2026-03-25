<div id="footer-content" class="hidden md:block" style="display: none;">
    <!-- Contact Bar -->
    <div class="bg-gray-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-0">
            <div class="flex flex-col sm:flex-row justify-center sm:justify-between items-center gap-4 sm:gap-6 {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                <!-- Talk to us -->
                <a href="tel:+1234567890" class="flex items-center w-full sm:w-auto py-3 sm:py-2 rounded-lg transition {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white flex items-center justify-center border border-gray-200 shadow-sm {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <span class="text-sm sm:text-base font-medium text-gray-800">{{ __('messages.talk_to_us') }}</span>
                </a>
                <!-- Write to us -->
                <a href="mailto:support@example.com" class="flex items-center w-full sm:w-auto py-3 sm:py-2  transition {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white flex items-center justify-center border border-gray-200 shadow-sm {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                    <span class="text-sm sm:text-base font-medium text-gray-800">{{ __('messages.write_to_us') }}</span>
                </a>
                <!-- B2B Helpcenter -->
                <a href="/helpcenter" class="flex items-center w-full sm:w-auto py-3 sm:py-2 rounded-lg transition {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }}">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-white flex items-center justify-center border border-gray-200 shadow-sm {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-sm sm:text-base font-medium text-gray-800">{{ __('messages.b2b_helpcenter') }}</span>
                </a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
    <footer class="{{ app()->getLocale() == 'ar' ? 'text-right' : 'text-left' }}" style="background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }}; color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
        <div class="container mx-auto px-4 sm:px-6 lg:px-0">
            <!-- Top Navigation Section -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-x-6 gap-y-10 {{ app()->getLocale() == 'ar' ? 'direction-rtl' : '' }}">
                <!-- General -->
                <div>
                    <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ __('messages.general') }}</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('aboutus') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.about_us') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('refund-policy') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.return_refund') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contactus') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.contact_us') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('stores') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.stores') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Policies -->
                <div>
                    <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ __('messages.policies') }}</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('privacy-policy') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.privacy_policy') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('terms') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.terms_conditions') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- Categories -->
                <div>
                    <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ __('messages.categories') }}</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('category') }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                {{ __('messages.all_categories') }}
                            </a>
                        </li>
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('category.show', $category->slug) }}" class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                    {{ $category->category }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <!-- First Category (Men) -->
                @if($firstCategory)
                    <div class="sm:block">
                        <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ $firstCategory->category }}</h3>
                        <ul class="space-y-2">
                            @forelse ($firstCategorySubcategories as $subcategory)
                                <li>
                                    <a href="{{ route('subcategory.specific', [$firstCategory->slug, $subcategory->slug]) }}"
                                    class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                        {{ $subcategory->subCategory }}
                                    </a>
                                </li>
                            @empty
                                <li>
                                    <span class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                        {{ __('messages.no_subcategories') }}
                                    </span>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                @endif

                <!-- Second Category (Women) -->
                @if($secondCategory)
                    <div class="sm:block">
                        <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ $secondCategory->category }}</h3>
                        <ul class="space-y-2">
                            @forelse ($secondCategorySubcategories as $subcategory)
                                <li>
                                    <a href="{{ route('subcategory.specific', [$secondCategory->slug, $subcategory->slug]) }}"
                                    class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                        {{ $subcategory->subCategory }}
                                    </a>
                                </li>
                            @empty
                                <li>
                                    <span class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                                        {{ __('messages.no_subcategories') }}
                                    </span>
                                </li>
                            @endforelse
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Social Media and Download Section -->
            <div class="mt-8 pt-6 border-t" style="border-color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                <div class="flex flex-col md:flex-row md:justify-between items-center">
                    <!-- Follow Us Section (Left on larger screens) -->
                    @if($socialmedia && $socialmedia->show_social_links)
                        <div class="flex flex-col items-center mb-6 md:mb-0">
                            <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ __('messages.follow_us') }}</h3>
                            <div class="flex flex-wrap justify-center gap-3">
                                <!-- Facebook -->
                                @if($socialmedia->social_facebook_active)
                                    <a href="{{ $socialmedia->social_facebook_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="Facebook">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.987C18.343 21.128 22 16.991 22 12z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- Instagram -->
                                @if($socialmedia->social_instagram_active)
                                    <a href="{{ $socialmedia->social_instagram_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="Instagram">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.332.014 7.052.072 3.668.227 1.981 1.97 1.826 5.333.014 8.332 0 8.741 0 12c0 3.259.014 3.668.072 7.052.155 3.363 1.898 5.05 5.261 5.205C8.332 23.986 8.741 24 12 24c3.259 0 3.668-.014 7.052-.072 3.363-.155 5.05-1.898 5.205-5.261C23.986 15.668 24 15.259 24 12c0-3.259-.014-3.668-.072-7.052-.155-3.363-1.898-5.05-5.261-5.205C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- Twitter -->
                                @if($socialmedia->social_twitter_active)
                                    <a href="{{ $socialmedia->social_twitter_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="Twitter">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- LinkedIn -->
                                @if($socialmedia->social_linkedin_active)
                                    <a href="{{ $socialmedia->social_linkedin_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="LinkedIn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- YouTube -->
                                @if($socialmedia->social_youtube_active)
                                    <a href="{{ $socialmedia->social_youtube_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="YouTube">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- Pinterest -->
                                @if($socialmedia->social_pinterest_active)
                                    <a href="{{ $socialmedia->social_pinterest_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="Pinterest">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm0 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm-1.12 5.5c-1.725 0-2.614.914-2.614 2.146 0 1.086.914 1.914 2.614 1.914.614 0 1.314-.314 1.614-.614.614-.614.614-1.6 0-2.314-.314-.314-.914-.614-1.614-.614zm-3.88 2.146c0-1.914 1.314-3.614 3.614-3.614 2.314 0 3.614 1.6 3.614 3.614 0 2.314-1.314 3.914-3.614 3.914-2.314 0-3.614-1.6-3.614-3.914zm6.614 5.614c-.314 0-.614-.086-.914-.314-.614-.614-.614-1.6 0-2.314l2.314-2.314c.614-.614 1.6-.614 2.314 0 .614.614.614 1.6 0 2.314l-2.314 2.314c-.314.314-.614.314-.914.314z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- TikTok -->
                                @if($socialmedia->social_tiktok_active)
                                    <a href="{{ $socialmedia->social_tiktok_url }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="TikTok">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.55 2.89 2.89 0 0 1 2.89 2.89V0h3.45a8.28 8.28 0 0 0 4.25 7.19v3.45a11.72 11.72 0 0 1-7.19-3.45v7.19a6.34 6.34 0 0 0 11.53 3.67A6.34 6.34 0 0 0 19.59 6.69z"/>
                                        </svg>
                                    </a>
                                @endif
                                <!-- WhatsApp -->
                                @if($socialmedia->social_whatsapp_active)
                                    <a href="{{ $socialmedia->social_whatsapp_number }}" class="flex items-center justify-center h-10 w-10 rounded-full"
                                       style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }}; background: {{ $socialmedia->footer_background ?? 'linear-gradient(to right, #ff7e5f, #feb47b)' }};"
                                       target="_blank" rel="noopener" aria-label="WhatsApp">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                            <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 22c-5.523 0-10-4.477-10-10S6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Download Section (Right on larger screens) -->
                    @if($socialmedia && ($socialmedia->social_playstore_active || $socialmedia->social_ios_active))
                        <div class="flex flex-col items-center">
                            <h3 class="font-bold text-lg mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">{{ __('messages.download_on') }}</h3>
                            <div class="flex flex-wrap justify-center gap-4">
                                <!-- Play Store -->
                                @if($socialmedia->social_playstore_active)
                                    <a href="{{ $socialmedia->social_playstore_url }}" class="inline-block w-40" target="_blank" rel="noopener" aria-label="Download on Google Play">
                                        <div class="bg-black rounded-lg p-2 h-14 flex items-center justify-center">
                                            <img src="{{ asset('images/common/play_store.png') }}" alt="Google Play Store" class="h-10 w-auto object-contain" />
                                        </div>
                                    </a>
                                @endif
                                <!-- App Store -->
                                @if($socialmedia->social_ios_active)
                                    <a href="{{ $socialmedia->social_ios_url }}" class="inline-block w-40" target="_blank" rel="noopener" aria-label="Download on App Store">
                                        <div class="bg-black rounded-lg p-2 h-14 flex items-center justify-center">
                                            <img src="{{ asset('images/common/app_store.svg') }}" alt="Apple App Store" class="h-10 w-auto object-contain" />
                                        </div>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Copyright -->
            <div class="mt-8 pt-6 border-t" style="border-color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                <div class="flex flex-col items-center text-center">
                    <p class="text-base mb-4" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                        {{ str_replace([':year', ':companyName'], [date('Y'), strtoupper($companyDetails->companyName)], __('messages.copyright')) }}
                    </p>
                    <p class="text-base" style="color: {{ $socialmedia->footer_text_color ?? '#ffffff' }};">
                        {!! __('messages.developed_by') !!}
                    </p>
                </div>
            </div>
        </div>
    </footer>
</div>
<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.0/flowbite.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.10.3/cdn.min.js" defer></script>
<script src="{{ asset('js/app.js') }}"></script>