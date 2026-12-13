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

    // Bot rekap pendampingan. pengirim: ID Telegram yang boleh menyimpan rekap, dipisah koma.
    'telegram' => [
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'rahasia_webhook' => env('TELEGRAM_WEBHOOK_SECRET'),
        'pengirim' => env('TELEGRAM_PENGIRIM', ''),
        // ID chat/grup penerima pengingat program kerja tiap awal bulan, pisahkan dengan koma.
        'pengingat' => env('TELEGRAM_CHAT_PENGINGAT', ''),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
