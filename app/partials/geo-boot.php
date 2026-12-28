<?php

declare(strict_types=1);

/**
 * Shared Geo, Location, Language & Currency Bootstrap (app/partials/geo-boot.php)
 *
 * Syncs nv_country, nv_currency, and nv_lang cookies across all public landing
 * pages and dashboards, reading the indicative FX table from core/data/geo.php.
 */

if (!isset($GLOBALS['NV_GEO_BOOTED'])) {
    $GLOBALS['NV_GEO_BOOTED'] = true;

    $nvGeoFile = dirname(__DIR__) . '/data/geo.php';
    $nvCurrencies = [
        'USD' => ['name' => 'US Dollar',       'symbol' => '$',    'rate' => 1,    'decimals' => 2],
        'NGN' => ['name' => 'Nigerian Naira',  'symbol' => '₦',    'rate' => 1520, 'decimals' => 0],
        'INR' => ['name' => 'Indian Rupee',    'symbol' => '₹',    'rate' => 84.1, 'decimals' => 0],
        'GBP' => ['name' => 'British Pound',   'symbol' => '£',    'rate' => 0.79, 'decimals' => 2],
        'EUR' => ['name' => 'Euro',            'symbol' => '€',    'rate' => 0.92, 'decimals' => 2],
        'GHS' => ['name' => 'Ghanaian Cedi',   'symbol' => 'GH₵',  'rate' => 15.4, 'decimals' => 2],
        'KES' => ['name' => 'Kenyan Shilling', 'symbol' => 'KSh ', 'rate' => 129,  'decimals' => 0],
    ];

    if (is_file($nvGeoFile)) {
        $loadedGeo = (static function (string $path): array {
            $currencies = [];
            @include $path;
            return is_array($currencies) && !empty($currencies) ? $currencies : [];
        })($nvGeoFile);
        if (!empty($loadedGeo)) {
            $nvCurrencies = $loadedGeo;
        }
    }

    $nvMarkets = [
        'GLOBAL' => 'Global',
        'NG'     => 'Nigeria',
        'GH'     => 'Ghana',
        'KE'     => 'Kenya',
        'ZA'     => 'South Africa',
        'GB'     => 'United Kingdom',
        'US'     => 'United States',
        'CA'     => 'Canada',
        'AE'     => 'United Arab Emirates',
        'IN'     => 'India',
        'FR'     => 'France',
        'DE'     => 'Germany',
    ];

    $cookieOpts = [
        'expires'  => time() + 60 * 60 * 24 * 90,
        'path'     => '/',
        'samesite' => 'Lax',
    ];

    $reqCur = strtoupper(trim((string) ($_GET['cur'] ?? '')));
    if ($reqCur !== '' && isset($nvCurrencies[$reqCur])) {
        if (!headers_sent()) {
            setcookie('nv_currency', $reqCur, $cookieOpts);
        }
        $nvActiveCur = $reqCur;
    } else {
        $cookieCur = strtoupper(trim((string) ($_COOKIE['nv_currency'] ?? 'USD')));
        $nvActiveCur = isset($nvCurrencies[$cookieCur]) ? $cookieCur : 'USD';
    }

    $reqCountry = strtoupper(trim((string) ($_GET['country'] ?? '')));
    if ($reqCountry !== '' && isset($nvMarkets[$reqCountry])) {
        if (!headers_sent()) {
            setcookie('nv_country', $reqCountry, $cookieOpts);
        }
        $nvActiveCountry = $reqCountry;
    } else {
        $cookieCountry = strtoupper(trim((string) ($_COOKIE['nv_country'] ?? 'GLOBAL')));
        $nvActiveCountry = isset($nvMarkets[$cookieCountry]) ? $cookieCountry : 'GLOBAL';
    }

    $reqLang = strtolower(trim((string) ($_GET['lang'] ?? '')));
    $nvSupportedLangs = ['en', 'fr', 'es', 'ar'];
    if ($reqLang !== '' && in_array($reqLang, $nvSupportedLangs, true)) {
        if (!headers_sent()) {
            setcookie('nv_lang', $reqLang, $cookieOpts);
        }
        $nvActiveLang = $reqLang;
    } else {
        $cookieLang = strtolower(trim((string) ($_COOKIE['nv_lang'] ?? 'en')));
        $nvActiveLang = in_array($cookieLang, $nvSupportedLangs, true) ? $cookieLang : 'en';
    }

    $nvCurMeta = $nvCurrencies[$nvActiveCur];

    $GLOBALS['NV_CURRENCIES']     = $nvCurrencies;
    $GLOBALS['NV_MARKETS']        = $nvMarkets;
    $GLOBALS['NV_ACTIVE_CUR']     = $nvActiveCur;
    $GLOBALS['NV_ACTIVE_COUNTRY'] = $nvActiveCountry;
    $GLOBALS['NV_ACTIVE_LANG']    = $nvActiveLang;
}

if (!function_exists('nv_fmt_usd')) {
    function nv_fmt_usd(float $usd): string
    {
        return '$' . number_format($usd, 2);
    }
}

if (!function_exists('nv_fmt_local')) {
    function nv_fmt_local(float $usd, ?string $code = null): string
    {
        $currencies = $GLOBALS['NV_CURRENCIES'] ?? [];
        $active = $GLOBALS['NV_ACTIVE_CUR'] ?? 'USD';
        $c = $code && isset($currencies[$code]) ? $code : $active;
        $m = $currencies[$c] ?? ['symbol' => '$', 'rate' => 1, 'decimals' => 2];
        return $m['symbol'] . number_format($usd * (float) $m['rate'], (int) $m['decimals']);
    }
}
