<?php
/**
 * NESVRA Global frontend
 * Central application configuration.
 *
 * Edit the values in this file to adapt the deployment. No secrets belong here.
 * Credentials (OAuth client secrets, API tokens) are read from server environment
 * variables, never from this file and never from browser code.
 */

return [
    'app' => [
        'name'        => 'NESVRA Global',
        'short_name'  => 'NESVRA',
        'tagline'     => 'Your World. One Wallet. Everything Digital.',
        // Plain-language positioning used by the homepage, metadata and structured data.
        'positioning' => 'NESVRA is a global digital marketplace where you buy eSIMs, international airtime and data, gift cards, game credits, software, travel and bill payments, and where businesses sell, distribute and integrate the same catalogue.',
        'environment' => 'production',       // production | staging
        'version'     => '2.0.0',
        'release_date'=> '2026-12-07',
    ],

    // Base URL handling.
    // 'base_url' empty means auto detection from the request (works at domain root and in a subdirectory).
    // Set it explicitly (for example 'https://example.com/nesvra') if auto detection is not suitable.
    'url' => [
        'base_url'     => '',
        // true: clean URLs such as /gift-cards (requires the supplied .htaccess and mod_rewrite)
        // false: query URLs such as /index.php?route=/gift-cards (works on any PHP host)
        'pretty_urls'  => true,
        'asset_path'   => 'assets',
        'canonical_host' => '',              // for example https://www.YOUR-DOMAIN once the domain is confirmed
    ],

    // Backend API. The frontend talks to it through the adapter layer (core/lib/ApiClient.php and assets/js/api.js).
    //  adapter 'local': no backend. Catalogue, content and configuration come from core/data; account,
    //                   settings, CMS and other platform-owned records are kept in the browser's local store.
    //                   Operations that need an external service (payments, supplier fulfilment, messaging,
    //                   payouts, bookings) are never simulated: they return a 'service_unavailable' result.
    //  adapter 'http':  every call goes to api.base_url using the contracts in docs/API-INTEGRATION-SPECIFICATION.md.
    'api' => [
        'base_url'   => '',                  // API origin without the version, for example https://api.YOUR-DOMAIN (paths already include /v1)
        'version'    => 'v1',
        'adapter'    => 'local',             // local | http
        'timeout_ms' => 15000,
        // Cookies the backend sets on the shared parent domain that server-rendered pages forward to the API.
        'forward_cookies' => ['nesvra_session'],
    ],

    // Access model for the workspaces.
    //  'walkthrough': sign-in, verification and workspace selection run against the local adapter so every
    //                 workspace can be reviewed without server accounts. See docs/DASHBOARD-ACCESS-GUIDE.md.
    //                 No real account is created and no message is sent in this mode.
    //  'live':        sign-in is handled by the backend identity service through the http adapter.
    'access' => [
        'mode' => 'walkthrough',
    ],

    // Social sign-in. Client IDs and secrets are read from environment variables on the server.
    // A provider button is active only when its client ID and secret are present AND api.adapter is 'http',
    // because finishing a social sign-in needs the backend to create or link the account.
    'oauth' => [
        'providers' => [
            'google' => [
                'label' => 'Google', 'icon' => 'google-fill',
                'authorize_url' => 'https://accounts.google.com/o/oauth2/v2/auth',
                'token_url' => 'https://oauth2.googleapis.com/token',
                'userinfo_url' => 'https://openidconnect.googleapis.com/v1/userinfo',
                'scope' => 'openid email profile', 'oidc' => true, 'pkce' => true,
                'client_id_env' => 'NESVRA_GOOGLE_CLIENT_ID', 'client_secret_env' => 'NESVRA_GOOGLE_CLIENT_SECRET',
            ],
            'facebook' => [
                'label' => 'Facebook', 'icon' => 'facebook-circle-fill',
                'authorize_url' => 'https://www.facebook.com/v19.0/dialog/oauth',
                'token_url' => 'https://graph.facebook.com/v19.0/oauth/access_token',
                'userinfo_url' => 'https://graph.facebook.com/me?fields=id,name,email',
                'scope' => 'email public_profile', 'oidc' => false, 'pkce' => true,
                'client_id_env' => 'NESVRA_FACEBOOK_APP_ID', 'client_secret_env' => 'NESVRA_FACEBOOK_APP_SECRET',
            ],
            // Further providers (Apple, Microsoft) can be added with the same keys.
        ],
    ],

    // Risk-based verification policy. The backend enforces these rules; the frontend mirrors them so
    // people see the right verification step before a sensitive action.
    'security' => [
        'otp_length'          => 6,
        'otp_ttl_seconds'     => 300,
        'otp_max_attempts'    => 5,
        'otp_resend_seconds'  => 30,
        'trusted_device_days' => 30,
        'methods'             => ['totp' => 'Authenticator app', 'email' => 'Email code', 'sms' => 'Text message (SMS)'],
        // Actions that always need step-up verification (backend list must match).
        'step_up_actions'     => [
            'withdrawal', 'transfer', 'payout', 'beneficiary', 'wallet_funding', 'virtual_card', 'api_key',
            'password_change', 'email_change', 'phone_change', 'two_factor_change', 'pin_change', 'account_close',
            'role_change', 'module_change', 'provider_change', 'security_policy', 'code_reveal',
        ],
    ],

    'locale' => [
        'default_language' => 'en',
        'fallback_language'=> 'en',
        'languages' => [
            'en' => ['label' => 'English',    'native' => 'English',   'dir' => 'ltr'],
            'fr' => ['label' => 'French',     'native' => 'Français',  'dir' => 'ltr'],
            'es' => ['label' => 'Spanish',    'native' => 'Español',   'dir' => 'ltr'],
            'pt' => ['label' => 'Portuguese', 'native' => 'Português', 'dir' => 'ltr'],
            'ar' => ['label' => 'Arabic',     'native' => 'العربية',    'dir' => 'rtl'],
            'de' => ['label' => 'German',     'native' => 'Deutsch',   'dir' => 'ltr'],
            'zh' => ['label' => 'Chinese',    'native' => '中文',        'dir' => 'ltr'],
        ],
        'default_currency' => 'USD',
        'default_country'  => 'GLOBAL',
        'timezone'         => 'UTC',
    ],

    'pagination' => ['per_page' => 10, 'per_page_options' => [10, 25, 50]],

    // Search engines. Set 'indexing' to false on staging copies so nothing is indexed.
    'seo' => [
        'indexing'      => true,
        'default_image' => 'img/og/og-default.png',
        'twitter_site'  => '',               // for example @nesvra once the account is verified
        'organization'  => ['logo' => 'img/brand/icon-512.png'],
    ],

    // Contact and social details: shown only when filled in with verified details.
    'company' => [
        'legal_entity'   => '',
        'address'        => '',
        'support_email'  => '',
        'press_email'    => '',
        'phone'          => '',
        'social'         => [],  // ['x' => 'https://...', 'linkedin' => 'https://...'] once verified
    ],

    // App distribution: links appear only when a genuine published package exists.
    'apps' => [
        'android_apk' => '',
        'ios_store'   => '',
        'play_store'  => '',
    ],
];
