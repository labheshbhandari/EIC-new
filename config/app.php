<?php

return [
    'name'     => env('APP_NAME', 'Exim Integrated Club'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => env('APP_DEBUG', false),
    'url'      => env('APP_URL', 'http://localhost'),
    'key'      => env('APP_KEY', ''),
    'timezone' => env('APP_TIMEZONE', 'Asia/Kolkata'),

    'session' => [
        'lifetime' => (int) env('SESSION_LIFETIME', 120),
        'secure'   => filter_var(env('SESSION_SECURE', false), FILTER_VALIDATE_BOOLEAN),
        'httponly' => filter_var(env('SESSION_HTTPONLY', true), FILTER_VALIDATE_BOOLEAN),
        'samesite' => env('SESSION_SAMESITE', 'Lax'),
    ],

    'mail' => [
        'driver'     => env('MAIL_DRIVER', 'smtp'),
        'host'       => env('MAIL_HOST', ''),
        'port'       => (int) env('MAIL_PORT', 587),
        'username'   => env('MAIL_USERNAME', ''),
        'password'   => env('MAIL_PASSWORD', ''),
        'encryption' => env('MAIL_ENCRYPTION', 'tls'),
        'from' => [
            'address' => env('MAIL_FROM_ADDRESS', ''),
            'name'    => env('MAIL_FROM_NAME', ''),
        ],
    ],

    'recaptcha' => [
        'site_key'   => env('RECAPTCHA_SITE_KEY', ''),
        'secret_key' => env('RECAPTCHA_SECRET_KEY', ''),
        'threshold'  => (float) env('RECAPTCHA_THRESHOLD', 0.5),
    ],

    'razorpay' => [
        'key_id'         => env('RAZORPAY_KEY_ID', ''),
        'key_secret'     => env('RAZORPAY_KEY_SECRET', ''),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET', ''),
    ],

    'rate_limit' => [
        'login'        => (int) env('RATE_LIMIT_LOGIN', 5),
        'login_window' => (int) env('RATE_LIMIT_LOGIN_WINDOW', 900),
    ],
];
