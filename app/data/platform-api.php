<?php

declare(strict_types=1);
/**
 * Unified Platform Data Facade & REST API Bridge (app/data/platform-api.php)
 * Single source of truth for the Landing Page (app/*.php) and all 4 Dashboards:
 *   Customer (app/dashboard/), Merchant (app/merchant/), Agent (app/agent/), Corporate (app/corporate/).
 *
 * Flip $nvPlatformApi['server_base'] / ['endpoint_base'] when connecting the live backend API.
 */
require_once __DIR__ . '/brands.php';
require_once __DIR__ . '/gift-cards.php';
require_once __DIR__ . '/telecom.php';
require_once __DIR__ . '/bills.php';
require_once __DIR__ . '/esim.php';

$nvPlatformApi = [
    'server_base'   => '', // Set e.g. 'https://api.nesvra.example' for live SSR hydration
    'endpoint_base' => '', // Set e.g. 'https://api.nesvra.example' for live client fetch() calls
    'csrf_header'   => 'X-CSRF-Token',
    'routes'        => [
        'brands'     => '/api/v1/catalog/brands',
        'gift_cards' => '/api/v1/catalog/gift-cards',
        'telecom'    => '/api/v1/telecom',      // append /{cc} for single country
        'bills'      => '/api/v1/bills',        // append /{cc} for single country
        'esims'      => '/api/v1/esim/plans',
    ],
];

if (!function_exists('nv_platform_fetch')) {
    /**
     * Server-side JSON GET helper. Returns API data when $nvPlatformApi['server_base']
     * is set and responds with HTTP 2xx; otherwise falls back cleanly to local seed data.
     */
    function nv_platform_fetch(string $endpointPath, $fallback, int $timeoutSec = 3)
    {
        global $nvPlatformApi;
        $base = rtrim((string) ($nvPlatformApi['server_base'] ?? ''), '/');
        if ($base === '') {
            return $fallback;
        }
        $url = $base . '/' . ltrim($endpointPath, '/');
        $ctx = stream_context_create([
            'http' => [
                'method'        => 'GET',
                'timeout'       => $timeoutSec,
                'header'        => "Accept: application/json\r\n",
                'ignore_errors' => true,
            ],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
        if (!is_string($raw) || $raw === '') {
            return $fallback;
        }
        $statusLine = (string) ($http_response_header[0] ?? '');
        if (!preg_match('/\s2\d\d\s/', $statusLine)) {
            return $fallback;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return $fallback;
        }
        return array_key_exists('data', $decoded) ? $decoded['data'] : $decoded;
    }
}

if (!function_exists('nv_platform_asset_url')) {
    /**
     * Joins an app-relative asset path (e.g. 'assets/images/brands/amazon.svg') with
     * the caller's prefix ('' for app/*.php, '../' for app/<workspace>/index.php).
     */
    function nv_platform_asset_url(string $relativeFromApp, string $appPrefix = ''): string
    {
        $rel = ltrim($relativeFromApp, '/');
        if ($rel === '') {
            return '';
        }
        $prefix = trim($appPrefix);
        if ($prefix === '') {
            return $rel;
        }
        return rtrim($prefix, '/') . '/' . $rel;
    }
}

if (!function_exists('nv_platform_country_code')) {
    /**
     * Resolves a country name or ISO code (e.g. 'Kenya' -> 'KE', 'Nigeria' -> 'NG').
     */
    function nv_platform_country_code(string $countryNameOrCode, string $default = 'NG'): string
    {
        $raw = trim($countryNameOrCode);
        if ($raw === '') {
            return $default;
        }
        $upper = strtoupper($raw);
        $countries = nv_data_telecom_countries();
        if (isset($countries[$upper])) {
            return $upper;
        }
        $needle = strtolower($raw);
        foreach ($countries as $cc => $meta) {
            if (strtolower((string) ($meta['name'] ?? '')) === $needle) {
                return (string) $cc;
            }
        }
        $extra = [
            'uk'             => 'GB',
            'great britain'  => 'GB',
            'usa'            => 'US',
            'united states'  => 'US',
            'cote divoire'   => 'CI',
            'ivory coast'    => 'CI',
            'uae'            => 'AE',
            'turkey'         => 'TR',
            'turkiye'        => 'TR',
        ];
        return $extra[$needle] ?? $default;
    }
}

if (!function_exists('nv_platform_brands')) {
    /**
     * Canonical brand registry with resolved SVG URLs ready for the caller's depth.
     */
    function nv_platform_brands(string $appPrefix = ''): array
    {
        $raw = nv_platform_fetch('/api/v1/catalog/brands', nv_data_brands());
        $out = [];
        foreach ($raw as $id => $b) {
            $dir  = (string) ($b['logo_dir'] ?? 'none');
            $file = (string) ($b['logo_file'] ?? '');
            $logo = ($dir !== 'none' && $file !== '')
                ? nv_platform_asset_url('assets/images/' . $dir . '/' . $file, $appPrefix)
                : '';
            $b['logo'] = $logo;
            $out[$id] = $b;
        }
        return $out;
    }
}

if (!function_exists('nv_platform_gift_cards')) {
    /**
     * Global gift cards, gaming & software catalog hydrated with brand colors & SVG URLs.
     */
    function nv_platform_gift_cards(string $appPrefix = ''): array
    {
        $brands = nv_platform_brands($appPrefix);
        $items  = nv_platform_fetch('/api/v1/catalog/gift-cards', nv_data_gift_cards());
        $out    = [];
        foreach ($items as $item) {
            $bid = (string) ($item['brand_id'] ?? '');
            $b   = $brands[$bid] ?? null;
            $item['brand']  = (string) ($item['brand'] ?? ($b['name'] ?? 'NESVRA'));
            $item['colors'] = $b ? $b['colors'] : ['#061B52', '#2B5BFF'];
            $item['logo']   = $b ? (string) $b['logo'] : '';
            $item['bg']     = $b ? (string) $b['bg'] : '#061B52';
            $item['mono']   = $b ? (string) $b['mono'] : strtoupper(substr((string) $item['brand'], 0, 2));
            $out[] = $item;
        }
        return $out;
    }
}

if (!function_exists('nv_platform_telecom')) {
    /**
     * Country-keyed airtime & mobile data catalog hydrated with carrier SVG URLs.
     * Pass $cc (e.g. 'KE' or 'Nigeria') to return a single country entry, or null for all.
     */
    function nv_platform_telecom(?string $cc = null, string $appPrefix = ''): array
    {
        $brands    = nv_platform_brands($appPrefix);
        $countries = nv_platform_fetch('/api/v1/telecom', nv_data_telecom_countries());

        $hydrate = static function (array $country) use ($brands, $appPrefix): array {
            $flagFile = (string) ($country['flag_file'] ?? (strtolower((string) $country['code']) . '.svg'));
            $country['flag'] = nv_platform_asset_url('../assets/img/flags/' . $flagFile, $appPrefix);
            $ops = [];
            foreach (($country['operators'] ?? []) as $op) {
                $bid = (string) ($op['brand_id'] ?? '');
                $b   = $brands[$bid] ?? null;
                $op['logo']  = $b ? (string) $b['logo'] : '';
                $op['bg']    = $b ? (string) $b['bg'] : (string) ($op['color'] ?? '#2B5BFF');
                $op['mono']  = $b ? (string) $b['mono'] : strtoupper(substr((string) ($op['name'] ?? 'NV'), 0, 2));
                $op['color'] = (string) ($op['color'] ?? ($b['colors'][0] ?? '#2B5BFF'));
                $ops[] = $op;
            }
            $country['operators'] = $ops;
            return $country;
        };

        if ($cc !== null && trim($cc) !== '') {
            $code = nv_platform_country_code($cc, '');
            if ($code !== '' && isset($countries[$code])) {
                return $hydrate($countries[$code]);
            }
            return [];
        }

        $out = [];
        foreach ($countries as $code => $meta) {
            $out[$code] = $hydrate($meta);
        }
        return $out;
    }
}

if (!function_exists('nv_platform_bills')) {
    /**
     * Country-keyed bills & utilities providers hydrated with canonical brand info.
     * Pass $cc to filter providers to a single ISO country code.
     */
    function nv_platform_bills(?string $cc = null, string $appPrefix = ''): array
    {
        $brands    = nv_platform_brands($appPrefix);
        $providers = nv_platform_fetch('/api/v1/bills', nv_data_bill_providers());
        $filterCc  = ($cc !== null && trim($cc) !== '') ? nv_platform_country_code($cc, '') : '';
        $out       = [];
        foreach ($providers as $p) {
            if ($filterCc !== '' && strtoupper((string) ($p['cc'] ?? '')) !== $filterCc) {
                continue;
            }
            $bid = (string) ($p['brand_id'] ?? '');
            $b   = $brands[$bid] ?? null;
            $p['logo']  = $b ? (string) $b['logo'] : '';
            $p['color'] = (string) ($p['color'] ?? ($b['colors'][0] ?? '#2B5BFF'));
            $p['mono']  = (string) ($p['mono'] ?? ($b['mono'] ?? 'BL'));
            $out[] = $p;
        }
        return $out;
    }
}

if (!function_exists('nv_platform_esims')) {
    /**
     * Travel eSIM plans optionally filtered by scope ('country'|'regional'|'global').
     */
    function nv_platform_esims(?string $scope = null, string $appPrefix = ''): array
    {
        $brands = nv_platform_brands($appPrefix);
        $plans  = nv_platform_fetch('/api/v1/esim/plans', nv_data_esim_plans());
        $filter = ($scope !== null) ? strtolower(trim($scope)) : '';
        $out    = [];
        foreach ($plans as $pl) {
            if ($filter !== '' && strtolower((string) ($pl['scope'] ?? '')) !== $filter) {
                continue;
            }
            $cBrands = [];
            foreach (($pl['carrier_brand_ids'] ?? []) as $bid) {
                if (isset($brands[$bid])) {
                    $cBrands[] = $brands[$bid];
                }
            }
            $pl['carrier_brands'] = $cBrands;
            $out[] = $pl;
        }
        return $out;
    }
}
