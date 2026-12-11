<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Client Key
    |--------------------------------------------------------------------------
    |
    | Your Yandex SmartCaptcha client key for frontend widget.
    | Get it from: https://console.yandex.cloud -> SmartCaptcha -> Your Captcha
    |
    */
    'client_key' => env('YANDEX_CAPTCHA_CLIENT_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Secret Key
    |--------------------------------------------------------------------------
    |
    | Your Yandex SmartCaptcha server secret key for backend validation.
    | Get it from: https://console.yandex.cloud -> SmartCaptcha -> Your Captcha
    |
    */
    'secret_key' => env('YANDEX_CAPTCHA_SECRET_KEY'),

    'expected_hosts' => env('YANDEX_CAPTCHA_EXPECTED_HOSTS'),

    /*
    |--------------------------------------------------------------------------
    | Language
    |--------------------------------------------------------------------------
    |
    | Widget language. Supported: ru, en, be, kk, tt, uk, uz, tr
    | Default: en
    |
    */
    'language' => env('YANDEX_CAPTCHA_LANGUAGE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    |
    | Widget theme. Supported: light, dark
    | Default: light
    |
    */
    'theme' => env('YANDEX_CAPTCHA_THEME', 'light'),

    /*
    |--------------------------------------------------------------------------
    | Test Mode
    |--------------------------------------------------------------------------
    |
    | Use "test" to always display a challenge during development.
    | The server still verifies every token in this mode.
    |
    */
    'test_mode' => env('YANDEX_CAPTCHA_TEST_MODE', 'prod'),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Enable logging for captcha validation errors
    |
    */
    'logging' => [
        'enabled' => env('YANDEX_CAPTCHA_LOGGING', false),
        'channel' => env('YANDEX_CAPTCHA_LOG_CHANNEL', 'stack'),
    ],
];
