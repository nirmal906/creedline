<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="wishlist-url" content="{{ url('/addTowish') }}">
    <meta name="cart-url" content="{{ url('/addToCart') }}">
    <meta name="go-to-cart" content="{{ url('/cart') }}">
    <meta name="store-otp-session-url" content="{{ url('/store-otp-session') }}">
    <meta name="store-otp-session-email-url" content="{{ url('/store-otp-session-email') }}">
    <meta name="search-url" content="{{ route('search.products') }}">
    <meta name="send-otp-mail-url" content="{{ route('sendOtpMail') }}">
    <meta name="check-otp-mail-url" content="{{ route('checkOtpMail') }}">
    <meta name="check-otp-session-url" content="{{ url('/check-otp-session') }}">
    <meta name="user-authenticated" content="{{ auth()->check() ? 'true' : 'false' }}">
    <meta name="offers-active-route" content="{{ route('offers.active') }}">
    <meta name="offers-images-path" content="{{ asset('images/offers') }}">
    <title>{{ $companyDetails->companyName }}</title>
    <link rel="icon" href="{{ asset('images/customization/company/' . $companyDetails->favicon) }}" type="image/x-icon">
    <script>
        window.assetPaths = {
            productImages: "{{ asset('images/variants') }}",
            searchImages: "{{ asset('images/products') }}",
            placeholderImage: "{{ asset('images/placeholder.jpg') }}",
            baseUrl: "{{ url('/') }}"
        };
        window.translations = {
            please_select_size: "{{ __('messages.please_select_size') }}",
            something_went_wrong: "{{ __('messages.something_went_wrong') }}",
            go_to_cart: "{{ __('messages.go_to_cart') }}",
            generic_error: "{{ __('messages.generic_error') }}",
            searching: "{{ __('messages.searching') }}",
            no_results_found: "{{ __('messages.no_results_found') }}",
            error_fetching_results: "{{ __('messages.error_fetching_results') }}",
            please_enter_search_term: "{{ __('messages.please_enter_search_term') }}",
            search_error: "{{ __('messages.search_error') }}",
            invalid_phone: "{{ __('messages.invalid_phone') }}",
            invalid_email: "{{ __('messages.invalid_email') }}",
            send_otp: "{{ __('messages.send_otp') }}",
            verify_continue: "{{ __('messages.verify_continue') }}",
            sending: "{{ __('messages.sending') }}",
            verifying: "{{ __('messages.verifying') }}",
            otp_sent_phone: "{{ __('messages.otp_sent_phone') }}",
            otp_sent_email: "{{ __('messages.otp_sent_email') }}",
            otp_resent: "{{ __('messages.otp_resent') }}",
            invalid_otp: "{{ __('messages.invalid_otp') }}",
            verification_failed: "{{ __('messages.verification_failed') }}",
            invalid_otp_code: "{{ __('messages.invalid_otp_code') }}",
            otp_verified: "{{ __('messages.otp_verified') }}",
            verify_first: "{{ __('messages.verify_first') }}",
            failed_send_otp: "{{ __('messages.failed_send_otp') }}",
            filters: "{{ __('messages.filters') }}",
            sort: "{{ __('messages.sort') }}",
            price: "{{ __('messages.price') }}",
            newest: "{{ __('messages.newest') }}",
            price_low_to_high: "{{ __('messages.price_low_to_high') }}",
            price_high_to_low: "{{ __('messages.price_high_to_low') }}",
            add_to_bag: "{{ __('messages.add_to_bag') }}",
            save_amount: "{{ __('messages.save_amount') }}",
            percent_off_dynamic: "{{ __('messages.percent_off_dynamic') }}",
            filters_sort: "{{ __('messages.filters_sort') }}",
            price_range: "{{ __('messages.price_range') }}",
            apply_filters: "{{ __('messages.apply_filters') }}",
            no_products_found: "{{ __('messages.no_products_found') }}",
            invalid_response: "{{ __('messages.invalid_response') }}",
            save: "{{ __('messages.save') }}",
            percent_off: "{{ __('messages.percent_off') }}"
        };
    </script>
    @include('layouts.header')
</head>
<body class="bg-white text-gray-900 font-{{ app()->getLocale() == 'ar' ? 'cairo' : 'inter' }}">
    <main class="pt-14 md:pt-16 lg:pt-16">
        @yield('content')
    </main>
    @include('layouts.footer')
    @yield('scripts')
</body>
</html>