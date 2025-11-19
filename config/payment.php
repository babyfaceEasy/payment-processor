<?php
return [
    'default' => env('PAYMENT_DEFAULT', 'transvoucher'),
    'gateways' => [
        'transvoucher' => [
            'api_key' => env('TRANSVOUCHER_API_KEY'),
            'env' => env('TRANSVOUCHER_ENV', 'sandbox'),
            'sandbox_base' => env('TRANSVOUCHER_SANDBOX_BASE'),
            'production_base' => env('TRANSVOUCHER_PRODUCTION_BASE'),
        ],
        'flashpay' => [
            'merchant_number' => env('FLASHPAY_MERCHANT_NUMBER'),
            'application_id' => env('FLASHPAY_APPLICATION_ID'),
        ],
    ],
];
