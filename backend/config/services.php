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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'graph_version' => env('WA_GRAPH_API_VERSION', 'v23.0'),
        'phone_number_id' => env('WA_PHONE_NUMBER_ID', ''),
        'business_account_id' => env('WA_BUSINESS_ACCOUNT_ID', ''),
        'access_token' => env('WA_ACCESS_TOKEN', ''),
        'app_secret' => env('WA_APP_SECRET', ''),
        'verify_token' => env('WA_VERIFY_TOKEN', ''),
        'mock_mode' => filter_var(env('WA_MOCK_MODE', false), FILTER_VALIDATE_BOOLEAN),
        'business_phone' => env('WA_BUSINESS_PHONE', '6287782130481'),
        'otp_template' => env('WA_OTP_TEMPLATE', ''),
        'otp_template_lang' => env('WA_OTP_TEMPLATE_LANG', 'id'),
        'booking_template' => env('WA_BOOKING_TEMPLATE', ''),
        'booking_template_lang' => env('WA_BOOKING_TEMPLATE_LANG', 'id'),
        'reminder_template' => env('WA_REMINDER_TEMPLATE', ''),
        'reminder_template_lang' => env('WA_REMINDER_TEMPLATE_LANG', 'id'),
        'fonnte_token' => env('FONNTE_TOKEN', ''),
        'gateway_url' => env('WA_GATEWAY_URL', 'https://api.fonnte.com/send'),
        'gateway_token' => env('WA_GATEWAY_TOKEN', env('FONNTE_TOKEN', '')),
        'admin_phone' => env('WA_ADMIN_PHONE', '6287782130481'),
    ],

];
