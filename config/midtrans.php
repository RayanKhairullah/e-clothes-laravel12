<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Server Key
    |--------------------------------------------------------------------------
    |
    | Your Midtrans server key from the Midtrans Dashboard.
    |
    */
    'server_key' => env('MIDTRANS_SERVER_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Midtrans Client Key
    |--------------------------------------------------------------------------
    |
    | Your Midtrans client key from the Midtrans Dashboard.
    |
    */
    'client_key' => env('MIDTRANS_CLIENT_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Midtrans Merchant ID
    |--------------------------------------------------------------------------
    |
    | Your Midtrans merchant ID.
    |
    */
    'merchant_id' => env('MIDTRANS_MERCHANT_ID'),

    /*
    |--------------------------------------------------------------------------
    | Production Mode
    |--------------------------------------------------------------------------
    |
    | Set to true for production, false for sandbox/testing.
    |
    */
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /*
    |--------------------------------------------------------------------------
    | Sanitize
    |--------------------------------------------------------------------------
    |
    | Enable input sanitization.
    |
    */
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),

    /*
    |--------------------------------------------------------------------------
    | 3D Secure
    |--------------------------------------------------------------------------
    |
    | Enable 3D Secure for credit card transactions.
    |
    */
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    /*
    |--------------------------------------------------------------------------
    | Snap API URL
    |--------------------------------------------------------------------------
    |
    | Midtrans Snap API URL (automatically set based on environment).
    |
    */
    'snap_url' => env('MIDTRANS_IS_PRODUCTION', false) 
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions',

    /*
    |--------------------------------------------------------------------------
    | API URL
    |--------------------------------------------------------------------------
    |
    | Midtrans Core API URL (automatically set based on environment).
    |
    */
    'api_url' => env('MIDTRANS_IS_PRODUCTION', false)
        ? 'https://api.midtrans.com/v2'
        : 'https://api.sandbox.midtrans.com/v2',

    /*
    |--------------------------------------------------------------------------
    | Notification URL
    |--------------------------------------------------------------------------
    |
    | URL for Midtrans to send payment notifications.
    |
    */
    'notification_url' => env('MIDTRANS_NOTIFICATION_URL', env('APP_URL') . '/api/midtrans/notification'),

    /*
    |--------------------------------------------------------------------------
    | Finish URL
    |--------------------------------------------------------------------------
    |
    | URL to redirect after successful payment.
    |
    */
    'finish_url' => env('MIDTRANS_FINISH_URL', env('APP_URL') . '/shop/payment/finish'),

    /*
    |--------------------------------------------------------------------------
    | Unfinish URL
    |--------------------------------------------------------------------------
    |
    | URL to redirect if payment is not completed.
    |
    */
    'unfinish_url' => env('MIDTRANS_UNFINISH_URL', env('APP_URL') . '/shop/payment/unfinish'),

    /*
    |--------------------------------------------------------------------------
    | Error URL
    |--------------------------------------------------------------------------
    |
    | URL to redirect if payment fails.
    |
    */
    'error_url' => env('MIDTRANS_ERROR_URL', env('APP_URL') . '/shop/payment/error'),

    /*
    |--------------------------------------------------------------------------
    | Enabled Payment Methods
    |--------------------------------------------------------------------------
    |
    | Payment methods to enable in Midtrans Snap.
    |
    */
    'enabled_payments' => [
        'credit_card',
        'gopay',
        'shopeepay',
        'other_qris',
        'bca_va',
        'bni_va',
        'bri_va',
        'permata_va',
        'other_va',
        'echannel', // Mandiri Bill
        'alfamart',
        'indomaret',
    ],

    /*
    |--------------------------------------------------------------------------
    | Credit Card Settings
    |--------------------------------------------------------------------------
    */
    'credit_card' => [
        'secure' => true,
        'bank' => 'bca', // acquiring bank
        'installment' => [
            'required' => false,
            'terms' => [
                'bni' => [3, 6, 12],
                'mandiri' => [3, 6, 12],
                'cimb' => [3],
                'bca' => [3, 6, 12],
                'mega' => [3, 6, 12],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Expiry Settings
    |--------------------------------------------------------------------------
    |
    | Payment expiry duration and unit.
    |
    */
    'expiry' => [
        'duration' => 24, // hours
        'unit' => 'hour',
    ],
];
