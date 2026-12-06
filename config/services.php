<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'ai_agent' => [
        'provider' => env('AI_AGENT_PROVIDER', 'gemini'),
        'api_key' => env('AI_AGENT_API_KEY', env('GEMINI_API_KEY')),
        'base_url' => env('AI_AGENT_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta/'),
        'model' => env('AI_AGENT_MODEL', 'gemini-3.5-flash-lite'),
        'timeout' => (int) env('AI_AGENT_TIMEOUT', 60),
        'max_iterations' => (int) env('AI_AGENT_MAX_ITERATIONS', 5),
        'temperature' => (float) env('AI_AGENT_TEMPERATURE', 0.2),
    ],

];
