<?php

declare(strict_types=1);

/**
 * Central Per-Page SEO & OG Image Registry (app/data/seo.php)
 */

if (!function_exists('nv_seo_origin')) {
    function nv_seo_origin(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        return $scheme . '://' . $host;
    }
}

if (!function_exists('nv_seo_base_url')) {
    function nv_seo_base_url(): string
    {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/app/index.php'));
        $dir = trim(dirname($script), '/.');
        return nv_seo_origin() . ($dir !== '' ? '/' . $dir : '');
    }
}

if (!function_exists('nv_seo_meta')) {
    /**
     * Returns [description, robots, og_image_rel, is_public] for the current script.
     *
     * @return array{desc:string,robots:string,og:string,public:bool}
     */
    function nv_seo_meta(?string $scriptName = null): array
    {
        $file = preg_replace('/\.php$/i', '', strtolower(basename($scriptName ?? (string) ($_SERVER['SCRIPT_NAME'] ?? 'index'))));
        if ($file === 'index') {
            $file = './';
        }

        $private = [
            'login', 'register', 'verify', 'account-type', 'onboarding',
            'forgot-password', 'reset-password', 'cart', 'favourites',
            'track-order', 'dashboard', '404.php',
        ];
        if (in_array($file, $private, true)) {
            return [
                'desc'   => 'NESVRA Global account and order services.',
                'robots' => 'noindex,nofollow',
                'og'     => 'assets/img/og/og-default.png',
                'public' => false,
            ];
        }

        $map = [
            './'                => ['eSIMs, airtime and data, gift cards, gaming, software, travel and bill payments in one account.', 'og-home.png'],
            'esim'                 => ['Instant travel eSIM plans across 190+ countries and regions with 5G where available.', 'og-esim.png'],
            'esim-plan'            => ['Compare data allowance, validity, networks and instant QR delivery for your travel eSIM.', 'og-esim.png'],
            'esim-setup'           => ['Step-by-step guide to installing and activating your NESVRA eSIM on iOS and Android.', 'og-esim.png'],
            'airtime'              => ['Send instant mobile airtime top-ups to 150+ countries with live exchange rates upfront.', 'og-airtime.png'],
            'bulk-airtime'         => ['Send bulk airtime and mobile data rewards to teams and customers worldwide.', 'og-airtime.png'],
            'mobile-data'          => ['Instant mobile data bundles across major local and international telecom carriers.', 'og-data.png'],
            'gift-cards'           => ['Digital gift cards for shopping, streaming, dining and entertainment delivered in seconds.', 'og-giftcards.png'],
            'gift-card'            => ['Buy digital gift cards with instant email and account delivery.', 'og-giftcards.png'],
            'gaming'               => ['Gaming wallet credits, console top-ups and PC activation keys with instant delivery.', 'og-gaming.png'],
            'gaming-item'          => ['Instant digital gaming credit and key delivery from NESVRA Global.', 'og-gaming.png'],
            'software'             => ['Software licences, VPNs, cloud and productivity subscriptions delivered instantly.', 'og-digital.png'],
            'software-item'        => ['Verified digital software licences and subscriptions from NESVRA Global.', 'og-digital.png'],
            'travel'               => ['Search and book international flights, hotels and travel eSIMs in one place.', 'og-travel.png'],
            'flights'              => ['Compare international and regional flights with transparent pricing.', 'og-travel.png'],
            'flight-results'       => ['Available flight itineraries and fares on NESVRA Travel.', 'og-travel.png'],
            'flight-booking'       => ['Complete your flight booking securely with NESVRA Travel.', 'og-travel.png'],
            'hotels'               => ['Book hotels worldwide with instant confirmation and local currency display.', 'og-travel.png'],
            'hotel-results'        => ['Available hotels and rates on NESVRA Travel.', 'og-travel.png'],
            'hotel-booking'        => ['Complete your hotel reservation with NESVRA Travel.', 'og-travel.png'],
            'travel-manage'        => ['Manage your flight and hotel bookings with NESVRA Travel.', 'og-travel.png'],
            'travel-help'          => ['Travel booking terms, baggage rules and support guidance.', 'og-travel.png'],
            'bills'                => ['Pay electricity, cable TV, internet and water bills across supported markets.', 'og-bills.png'],
            'marketplace'          => ['Explore NESVRA Global digital products across eSIMs, airtime, gift cards, gaming and bills.', 'og-marketplace.png'],
            'deals'                => ['Current discounts and featured digital offers across NESVRA Global.', 'og-marketplace.png'],
            'brands'               => ['Browse global brands, telecom operators and utility providers on NESVRA.', 'og-marketplace.png'],
            'business'             => ['Enterprise, merchant, agent, corporate and partner solutions on NESVRA Global.', 'og-business.png'],
            'business-agents'      => ['Earn commission selling airtime, data, eSIMs and gift cards as a NESVRA Agent.', 'og-agents.png'],
            'business-merchants'   => ['Wholesale digital products and API fulfilment for merchants and resellers.', 'og-merchants.png'],
            'business-corporate'   => ['Bulk digital rewards, department budgets and approvals for corporate teams.', 'og-corporate.png'],
            'business-partners'    => ['Partner with NESVRA Global across affiliate, reseller and white-label programmes.', 'og-partners.png'],
            'business-affiliate'   => ['Join the NESVRA affiliate programme and earn on referred digital sales.', 'og-partners.png'],
            'business-white-label' => ['Launch a branded digital marketplace powered by NESVRA Global.', 'og-partners.png'],
            'business-contact'     => ['Speak with the NESVRA Global business and partnerships team.', 'og-business.png'],
            'developers'           => ['Integrate NESVRA eSIMs, airtime, gift cards and bills via REST API and webhooks.', 'og-developers.png'],
            'about'                => ['About NESVRA Global — cross-border digital commerce in one account.', 'og-default.png'],
            'country-guides'       => ['Explore supported countries, local currencies, operators and services on NESVRA.', 'og-coverage.png'],
            'security'             => ['How NESVRA protects your account with 2FA, passkeys, step-up checks and masking.', 'og-security.png'],
            'help'                 => ['Help Centre — answers on orders, eSIM setup, payments and account security.', 'og-help.png'],
            'faqs'                 => ['Frequently asked questions about NESVRA Global products, wallets and delivery.', 'og-help.png'],
            'guides'               => ['Step-by-step product and setup guides from NESVRA Global.', 'og-knowledge.png'],
            'blog'                 => ['Stories, travel connectivity tips and digital commerce guides from NESVRA.', 'og-knowledge.png'],
            'blog-post'            => ['Read NESVRA Global guides on eSIMs, gift cards, international airtime, travel and security.', 'og-knowledge.png'],
            'newsroom'             => ['Press releases, announcements and media resources from NESVRA Global.', 'og-newsroom.png'],
            'contact'              => ['Contact NESVRA Global customer support or start a live chat with Rihana.', 'og-help.png'],
            'careers'              => ['Build cross-border digital commerce with the NESVRA Global team.', 'og-default.png'],
            'legal'                => ['Terms of service, privacy policy, refund policy and cookie settings.', 'og-default.png'],
        ];

        $entry = $map[$file] ?? ['NESVRA Global digital marketplace — eSIMs, airtime, gift cards, travel and bills.', 'og-default.png'];
        $ogRel = 'assets/img/og/' . $entry[1];
        if (!is_file(dirname(__DIR__) . '/' . $ogRel)) {
            $ogRel = 'assets/img/og/og-default.png';
        }

        return [
            'desc'   => $entry[0],
            'robots' => 'index,follow',
            'og'     => $ogRel,
            'public' => true,
        ];
    }
}
