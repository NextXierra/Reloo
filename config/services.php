<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'payment' => [
        'driver' => env('PAYMENT_DRIVER', 'mock'),
    ],

    'shipping' => [
        'driver' => env('SHIPPING_DRIVER', 'mock'),
    ],

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY'),
        'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
        'origin_id' => (int) env('RAJAONGKIR_DEFAULT_ORIGIN_ID', 17473),
        'timeout' => (int) env('RAJAONGKIR_TIMEOUT', 10),
        'verify_ssl' => filter_var(env('RAJAONGKIR_VERIFY_SSL', false), FILTER_VALIDATE_BOOLEAN),
    ],

    'mock_control' => [
        'enabled' => filter_var(env('MOCK_CONTROL_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    ],

];
