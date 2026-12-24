<?php
/**
 * Multi-Currency & Display Currency Helper (app/dashboard/partials/currency.php)
 * Reads the indicative FX rate table directly from core/data/geo.php.
 * Product catalogue prices remain anchored in USD and convert for display via nv_fmt_local(),
 * while native multi-currency wallet balances format directly via nv_fmt_money().
 */
$nvGeoFile = dirname(__DIR__, 3) . '/core/data/geo.php';
$nvCurrencies = [
    'USD' => ['name' => 'US Dollar',        'symbol' => '$',    'rate' => 1,    'decimals' => 2],
    'NGN' => ['name' => 'Nigerian Naira',   'symbol' => '₦',    'rate' => 1520, 'decimals' => 0],
    'INR' => ['name' => 'Indian Rupee',     'symbol' => '₹',    'rate' => 84.1, 'decimals' => 0],
    'GBP' => ['name' => 'British Pound',    'symbol' => '£',    'rate' => 0.79, 'decimals' => 2],
    'EUR' => ['name' => 'Euro',             'symbol' => '€',    'rate' => 0.92, 'decimals' => 2],
    'GHS' => ['name' => 'Ghanaian Cedi',    'symbol' => 'GH₵',  'rate' => 15.4, 'decimals' => 2],
    'KES' => ['name' => 'Kenyan Shilling',  'symbol' => 'KSh ', 'rate' => 129,  'decimals' => 0],
];

if (is_file($nvGeoFile)) {
    // Load the real $currencies array defined inside core/data/geo.php
    $loadedGeo = (static function (string $path): array {
        $currencies = [];
        $data = @include $path;
        return is_array($currencies) && !empty($currencies) ? $currencies : [];
    })($nvGeoFile);
    if (!empty($loadedGeo)) {
        $nvCurrencies = $loadedGeo;
    }
}

$requestedCur = strtoupper(trim((string) ($_GET['cur'] ?? '')));
if ($requestedCur !== '' && isset($nvCurrencies[$requestedCur])) {
    setcookie('nv_currency', $requestedCur, [
        'expires'  => time() + 60 * 60 * 24 * 90,
        'path'     => '/',
        'samesite' => 'Lax',
    ]);
    $nvActiveCur = $requestedCur;
} else {
    $cookieCur = strtoupper(trim((string) ($_COOKIE['nv_currency'] ?? 'USD')));
    $nvActiveCur = isset($nvCurrencies[$cookieCur]) ? $cookieCur : 'USD';
}

$nvCurMeta = $nvCurrencies[$nvActiveCur];

if (!function_exists('nv_fmt_usd')) {
    function nv_fmt_usd(float $usd): string
    {
        return '$' . number_format($usd, 2);
    }
}

if (!function_exists('nv_fmt_local')) {
    function nv_fmt_local(float $usd, ?string $code = null): string
    {
        global $nvCurrencies, $nvActiveCur;
        $c = $code && isset($nvCurrencies[$code]) ? $code : $nvActiveCur;
        $m = $nvCurrencies[$c] ?? $nvCurrencies['USD'];
        return $m['symbol'] . number_format($usd * (float) $m['rate'], (int) $m['decimals']);
    }
}
