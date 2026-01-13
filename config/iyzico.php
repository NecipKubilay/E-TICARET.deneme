<?php

return [
    /*
    |--------------------------------------------------------------------------
    | iyzico API Ayarları
    |--------------------------------------------------------------------------
    |
    | iyzico ödeme gateway'i için gerekli API anahtarları ve URL'ler.
    | Sandbox (test) ve production (canlı) ortamlar için ayrı ayarlar.
    |
    */

    'api_key' => env('IYZICO_API_KEY', 'sandbox-xxx'),
    'secret_key' => env('IYZICO_SECRET_KEY', 'sandbox-yyy'),
    'base_url' => env('IYZICO_BASE_URL', 'https://sandbox-api.iyzipay.com'),

    /*
    |--------------------------------------------------------------------------
    | Callback URL'leri
    |--------------------------------------------------------------------------
    */

    'callback_url' => env('APP_URL') . '/payment/callback',

    /*
    |--------------------------------------------------------------------------
    | Taksit Ayarları
    |--------------------------------------------------------------------------
    */

    'installments' => [
        1 => 'Tek Çekim',
        2 => '2 Taksit',
        3 => '3 Taksit',
        6 => '6 Taksit',
        9 => '9 Taksit',
        12 => '12 Taksit',
    ],

    /*
    |--------------------------------------------------------------------------
    | Test Kartları (Sandbox)
    |--------------------------------------------------------------------------
    */

    'test_cards' => [
        'success' => [
            'number' => '5528790000000008',
            'expire_month' => '12',
            'expire_year' => '2030',
            'cvv' => '123',
            'holder' => 'Test Kullanıcı',
        ],
        'failed' => [
            'number' => '5406670000000009',
            'expire_month' => '12',
            'expire_year' => '2030',
            'cvv' => '123',
            'holder' => 'Test Kullanıcı',
        ],
    ],
];
