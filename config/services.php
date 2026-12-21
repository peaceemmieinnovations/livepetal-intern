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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', 'https://livepetalintern.com.ng/auth/google/callback'),
    ],

    'ai' => [
        // Order providers are tried in; the first successful answer wins.
        'order' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('AI_PROVIDER_ORDER', 'gemini,groq,openrouter')),
        ))),

        'gemini' => [
            'key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),
        ],

        'groq' => [
            'key' => env('GROQ_API_KEY'),
            'model' => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
        ],

        'openrouter' => [
            'key' => env('OPENROUTER_API_KEY'),
            'model' => env('OPENROUTER_MODEL', 'meta-llama/llama-3.3-70b-instruct:free'),
        ],
    ],

    'ai_image' => [
        // Order providers are tried in; the first real image wins.
        'order' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('AI_IMAGE_PROVIDER_ORDER', 'gemini,cloudflare,openrouter,pollinations')),
        ))),

        // Reuses the AiTutor Gemini key; image model is separate.
        'gemini' => [
            'key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_IMAGE_MODEL', 'gemini-2.5-flash-image'),
        ],

        // Best free route: Workers AI FLUX.1 schnell, 10k neurons/day.
        'cloudflare' => [
            'account_id' => env('CLOUDFLARE_ACCOUNT_ID'),
            'key' => env('CLOUDFLARE_API_TOKEN'),
            'model' => env('CLOUDFLARE_IMAGE_MODEL', '@cf/black-forest-labs/flux-1-schnell'),
        ],

        // Reuses the AiTutor OpenRouter key; keep a :free image model.
        'openrouter' => [
            'key' => env('OPENROUTER_API_KEY'),
            'model' => env('OPENROUTER_IMAGE_MODEL', 'bytedance-seed/seedream-4.5:free'),
        ],

        // Keyed Quest route is clean; keyless classic watermarks and is
        // emergency-only, so it needs explicit opt-in.
        'pollinations' => [
            'key' => env('POLLINATIONS_API_KEY'),
            'model' => env('POLLINATIONS_IMAGE_MODEL', 'flux'),
            'classic' => env('AI_IMAGE_POLLINATIONS_CLASSIC', false),
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
