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

   
    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'cashfree' => [
        'env' => env('CASHFREE_ENV', 'production'),
        'client_id' => env('CASHFREE_CLIENT_ID'),
        'client_secret' => env('CASHFREE_CLIENT_SECRET'),
        'sandbox_public_key' => env('CASHFREE_CLIENT_SANDBOX_PUBLIC_KEY'),
        'prod_id' => env('CASHFREE_CLIENT_PROD_ID'),
        'prod_secret' => env('CASHFREE_CLIENT_PROD_SECRET'),
        'prod_public_key' => env('CASHFREE_CLIENT_PROD_PUBLIC_KEY'),
    ],

    'msg91' => [
        'auth_key' => env('MSG91_AUTHKEY'),
        'sender' => env('MSG91_SENDER', 'FMS1'),
    ],

];