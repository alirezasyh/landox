<?php

return [

    'melipayamak' => [
        'username' => env('MELIPAYAMAK_USERNAME'),
        'password' => env('MELIPAYAMAK_PASSWORD'),
        'sender' => env('MELIPAYAMAK_SENDER'),
    ],

    'ippanel' => [
        'api_key' => env('IPPANEL_API_KEY'),
    ],

    'telegram' => [
        'enabled' => env('TELEGRAM_NOTIFICATIONS_ENABLED', false),
        'webhook_url' => env('TELEGRAM_WEBHOOK_URL'),
        'webhook_api_key' => env('TELEGRAM_WEBHOOK_API_KEY'),
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

    'device_registry' => [
        'url' => env('DEVICE_REGISTRY_URL'),
        'api_key' => env('DEVICE_REGISTRY_API_KEY'),
    ],

    'payment' => [
        'api_url' => env('PAYMENT_API_URL'),
        'api_key' => env('PAYMENT_API_KEY'),
        'payping_token' => env('PAYPING_TOKEN'),
    ],

    'balance' => [
        'api_key' => env('BALANCE_API_KEY'),
        'sms_price' => (int) env('SMS_PRICE', 200),
    ],

    'registration' => [
        'api_key' => env('REGISTER_API_KEY'),
        'client_api_key' => env('REGISTER_CLIENT_API_KEY'),
    ],

    'server' => [
        'address' => env('SERVER_ADDRESS', 'localhost'),
        'sms_srv' => env('SMSSRV', 'local'),
    ],

];
