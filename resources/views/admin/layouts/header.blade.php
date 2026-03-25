<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $companyDetails->companyName }}-{{ __('messages.admin_title_suffix') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Offers Popup Meta Tags -->
    <meta name="offers-active-route" content="{{ route('offers.active') }}">
    <meta name="offers-images-path" content="{{ asset('images/offers') }}">
    <link rel="icon" href="{{ asset('images/customization/company/' . $companyDetails->favicon) }}" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @if(app()->getLocale() == 'ar')
        <style>
            #sidebar {
                left: auto;
                right: 0;
                transform: translateX(100%);
            }
            #sidebar.sm\:translate-x-0 {
                transform: translateX(0);
            }
            nav {
                right: auto;
                left: 0;
            }
            @media (min-width: 640px) {
                nav {
                    margin-right: 224px; 
                    margin-left: 0;
                }
            }
        </style>
    @endif
</head>
<body style="background: #F5F5F5 !important;">