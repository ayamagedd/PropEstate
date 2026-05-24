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

    'google' => [
        // Treat the .env.example placeholder as "not configured" so we don't
        // try to load Google Maps with an obviously-invalid key.
        'maps_api_key' => (function () {
            $key = env('GOOGLE_MAPS_API_KEY');
            if (!is_string($key)) return null;
            $key = trim($key);
            if ($key === '' || str_contains($key, 'your-google-maps-api-key')) {
                return null;
            }
            return $key;
        })(),
    ],

    'twilio' => [
        'sid'        => env('TWILIO_ACCOUNT_SID'),
        'token'      => env('TWILIO_AUTH_TOKEN'),
        'from'       => env('TWILIO_FROM_NUMBER'),
        'enabled'    => env('TWILIO_ENABLED', false),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
