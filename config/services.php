<?php

return [
    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'key' => env('SUPABASE_ANON_KEY'),
        // Server-side only. Never expose this key through Vite or browser code.
        'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
        'auto_confirm' => env('SUPABASE_AUTO_CONFIRM', false),
        'public_bucket' => env('SUPABASE_PUBLIC_BUCKET', 'project-images'),
        'private_bucket' => env('SUPABASE_PRIVATE_BUCKET', 'return-evidence'),
        // Informational display only; the actual token lifetime is controlled in Supabase Dashboard.
        'recovery_link_minutes' => (int) env('SUPABASE_RECOVERY_LINK_MINUTES', 60),
    ],

    // Asisten AI kontekstual. Semua kunci hanya dipakai di sisi server.
    'ai' => [
        // Satu atau lebih API key Gemini dipisahkan koma; dirotasi otomatis saat kena limit.
        'gemini_keys' => env('GEMINI_API_KEYS', ''),
        // Model utama, lalu cadangan (dicoba berurutan saat 503/429/404 sebelum pindah ke Groq).
        'gemini_model' => env('GEMINI_MODEL', 'gemini-3.8-flash'),
        'gemini_fallback_models' => env('GEMINI_FALLBACK_MODELS', 'gemini-2.5-flash-lite,gemini-2.0-flash-lite,gemini-2.5-flash'),
        // GROQ_API_KEYS (dipisahkan koma) dan/atau GROQ_API_KEY tunggal; keduanya digabung.
        'groq_keys' => env('GROQ_API_KEYS', ''),
        'groq_key' => env('GROQ_API_KEY'),
        'groq_model' => env('GROQ_MODEL', 'openai/gpt-oss-20b'),
        'groq_fallback_models' => env('GROQ_FALLBACK_MODELS', 'llama-3.1-8b-instant,llama-3.3-70b-versatile'),
        // Timeout per panggilan (detik) dan batas total satu reply() termasuk semua fallback.
        'timeout' => (int) env('AI_HTTP_TIMEOUT', 25),
        'total_budget' => (int) env('AI_TOTAL_BUDGET', 90),
        // Saring model konfigurasi dengan daftar model aktif dari endpoint /models (cache 1 jam).
        'discover_models' => (bool) env('AI_DISCOVER_MODELS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'wilayah_url' => env('WILAYAH_API_URL', 'https://emsifa.github.io/api-wilayah-indonesia/api'),

    'admin_whatsapp' => env('ADMIN_WHATSAPP_NUMBER'),
    'admin_support_hours' => env('ADMIN_SUPPORT_HOURS', ''),

    'cnc_whatsapp' => env('CNC_WHATSAPP_NUMBER'),
    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'order_chat_id' => env('TELEGRAM_ORDER_CHAT_ID'),
        'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET'),
        'allowed_user_ids' => env('TELEGRAM_ALLOWED_USER_IDS', ''),
    ],
    'meldapay' => ['key' => env('MELDAPAY_API_KEY')],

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

];