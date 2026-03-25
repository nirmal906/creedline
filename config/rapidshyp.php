<?php
return [

    /*
    |--------------------------------------------------------------------------
    | RapidShyp API Key
    |--------------------------------------------------------------------------
    |
    | Your RapidShyp API key from the dashboard.
    |
    */
    'api_key' => env('RAPIDSHYP_API_KEY', 'b219d33cb88f2d5d7793cacc20d4181d941419752cda9604990b0ab939a25dd5'),

    /*
    |--------------------------------------------------------------------------
    | RapidShyp API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for RapidShyp API.
    |
    */
    'base_url' => env('RAPIDSHYP_BASE_URL', 'https://api.rapidshyp.com/rapidshyp/apis/'),

    /*
    |--------------------------------------------------------------------------
    | Webhook Secret
    |--------------------------------------------------------------------------
    |
    | Secret key for validating webhook signatures.
    |
    */
    'webhook_secret' => env('RAPIDSHYP_WEBHOOK_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Default Pickup Address
    |--------------------------------------------------------------------------
    |
    | Your warehouse/store address for pickups.
    |
    */
    'pickup_address' => [
        'contact_name' => env('RAPIDSHYP_CONTACT_NAME', 'Your Store Name'),
        'name' => env('RAPIDSHYP_PICKUP_NAME', 'Your Store Name'),
        'email' => env('RAPIDSHYP_EMAIL', ''),
        'phone' => env('RAPIDSHYP_PICKUP_PHONE', ''),
        'address_line_1' => env('RAPIDSHYP_PICKUP_ADDRESS_1', ''),
        'address_line_2' => env('RAPIDSHYP_PICKUP_ADDRESS_2', ''),
        'pincode' => env('RAPIDSHYP_PICKUP_PINCODE', ''),
    ],
];