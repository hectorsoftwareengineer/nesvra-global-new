<?php

declare(strict_types=1);

/**
 * Rihana Live Catalogue & Plans API (app/rihana-api.php)
 *
 * Searches across all NESVRA master data sources:
 * - Travel eSIM plans (app/data/esim.php)
 * - Gift cards, gaming & software (app/data/gift-cards.php)
 * - Telecom countries, operators & data bundles (app/data/telecom.php)
 * - Utility & bill payment providers (app/data/bills.php)
 */

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

require_once __DIR__ . '/data/esim.php';
require_once __DIR__ . '/data/gift-cards.php';
require_once __DIR__ . '/data/telecom.php';
require_once __DIR__ . '/data/bills.php';

$q = trim((string) ($_GET['q'] ?? $_POST['q'] ?? ''));
$qLower = mb_strtolower($q, 'UTF-8');

$tokens = array_values(array_filter(
    preg_split('/[\s,?.!\/]+/u', $qLower) ?: [],
    static function (string $t): bool {
        static $stop = [
            'a', 'an', 'the', 'for', 'to', 'in', 'on', 'of', 'with', 'my', 'me', 'i',
            'do', 'you', 'have', 'any', 'what', 'which', 'how', 'much', 'is', 'are',
            'can', 'get', 'find', 'show', 'buy', 'need', 'want', 'all', 'plans', 'plan',
            'available', 'price', 'prices', 'cost', 'from', 'please', 'tell', 'about',
        ];
        return mb_strlen($t, 'UTF-8') >= 2 && !in_array($t, $stop, true);
    }
));

$results = [];

$scoreText = static function (string $haystack, array $tokens, string $qLower): int {
    $h = mb_strtolower($haystack, 'UTF-8');
    $score = 0;
    if ($qLower !== '' && str_contains($h, $qLower)) {
        $score += 10;
    }
    foreach ($tokens as $tok) {
        if (str_contains($h, $tok)) {
            $score += 4;
        }
    }
    return $score;
};

$wantAllEsim   = (bool) preg_match('/\b(esim|esims|roaming|travel data)\b/i', $qLower);
$wantAllCards  = (bool) preg_match('/\b(gift\s*card|giftcards|voucher|gaming|game|software)\b/i', $qLower);
$wantAllTelco  = (bool) preg_match('/\b(airtime|top\s*up|recharge|mobile\s*data|carrier|network)\b/i', $qLower);
$wantAllBills  = (bool) preg_match('/\b(bill|bills|electricity|utility|utilities|cable|water|internet)\b/i', $qLower);

/* 1. Travel eSIM Plans */
foreach (nv_data_esim_plans() as $plan) {
    $hay = implode(' ', [
        $plan['slug'] ?? '',
        $plan['name'] ?? '',
        $plan['destination'] ?? '',
        $plan['scope'] ?? '',
        $plan['target'] ?? '',
        implode(' ', $plan['networks'] ?? []),
        ($plan['data_gb'] ?? '') . 'gb',
    ]);
    $score = $scoreText($hay, $tokens, $qLower);
    if ($wantAllEsim && $score === 0 && empty($tokens)) {
        $score = 2;
    } elseif ($wantAllEsim && $score > 0) {
        $score += 3;
    }
    if ($score > 0) {
        $results[] = [
            'score'    => $score + (int) (($plan['pop'] ?? 50) / 30),
            'category' => 'eSIM Plan',
            'title'    => (string) $plan['name'],
            'subtitle' => ($plan['data_gb'] ?? '') . ' GB · ' . ($plan['days'] ?? '') . ' days' . (!empty($plan['five_g']) ? ' · 5G' : ''),
            'price'    => '$' . number_format((float) ($plan['price'] ?? 0), 0),
            'href'     => 'esim-plan?plan=' . urlencode((string) $plan['slug']),
        ];
    }
}

/* 2. Gift Cards, Gaming & Software */
foreach (nv_data_gift_cards() as $item) {
    $div = (string) ($item['division'] ?? 'gift-cards');
    $hay = implode(' ', [
        $item['name'] ?? '',
        $item['sub'] ?? '',
        $item['region'] ?? '',
        $div,
        $item['sku'] ?? '',
    ]);
    $score = $scoreText($hay, $tokens, $qLower);
    if ($wantAllCards && $score === 0 && empty($tokens)) {
        $score = 2;
    } elseif ($wantAllCards && $score > 0) {
        $score += 3;
    }
    if ($score > 0) {
        $page = match ($div) {
            'gaming'   => 'gaming-item',
            'software' => 'software-item',
            default    => 'gift-card',
        };
        $results[] = [
            'score'    => $score + (int) (($item['popularity'] ?? 50) / 35),
            'category' => ucwords(str_replace('-', ' ', $div)),
            'title'    => (string) $item['name'],
            'subtitle' => ($item['sub'] ?? 'Digital') . ' · ' . ($item['region'] ?? 'Global'),
            'price'    => 'From $' . number_format((float) ($item['price_from'] ?? 0), 0),
            'href'     => $page . '?item=' . urlencode((string) $item['slug']),
        ];
    }
}

/* 3. Telecom Countries & Operators */
foreach (nv_data_telecom_countries() as $code => $country) {
    $opNames = array_map(static fn(array $op): string => (string) ($op['name'] ?? ''), $country['operators'] ?? []);
    $hay = implode(' ', [
        $country['name'] ?? '',
        $code,
        $country['currency'] ?? '',
        implode(' ', $opNames),
    ]);
    $score = $scoreText($hay, $tokens, $qLower);
    if ($wantAllTelco && $score === 0 && empty($tokens)) {
        $score = 1;
    } elseif ($wantAllTelco && $score > 0) {
        $score += 3;
    }
    if ($score > 0) {
        $results[] = [
            'score'    => $score,
            'category' => 'Airtime & Data',
            'title'    => ($country['name'] ?? $code) . ' (' . ($country['currency'] ?? '') . ')',
            'subtitle' => implode(', ', array_slice($opNames, 0, 3)),
            'price'    => 'Instant top-up',
            'href'     => 'airtime?country=' . urlencode((string) $code),
        ];
    }
}

/* 4. Bills & Utilities */
$billCountries = nv_data_bill_countries();
$billCategories = nv_data_bill_categories();
foreach (nv_data_bill_providers() as $prov) {
    $cCode = (string) ($prov['cc'] ?? '');
    $cName = $billCountries[$cCode]['name'] ?? $cCode;
    $catSlug = (string) ($prov['cat'] ?? '');
    $catLabel = $billCategories[$catSlug] ?? ucfirst($catSlug);
    $hay = implode(' ', [
        $prov['name'] ?? '',
        $catLabel,
        $cName,
        $cCode,
    ]);
    $score = $scoreText($hay, $tokens, $qLower);
    if ($wantAllBills && $score === 0 && empty($tokens)) {
        $score = 2;
    } elseif ($wantAllBills && $score > 0) {
        $score += 3;
    }
    if ($score > 0) {
        $results[] = [
            'score'    => $score,
            'category' => 'Bill Payment',
            'title'    => (string) ($prov['name'] ?? 'Utility Provider'),
            'subtitle' => $catLabel . ' · ' . $cName,
            'price'    => 'Fee $' . number_format((float) ($prov['fee_usd'] ?? 0), 2),
            'href'     => 'bills',
        ];
    }
}

usort($results, static fn(array $a, array $b): int => $b['score'] <=> $a['score']);

$top = array_slice(array_map(static function (array $r): array {
    unset($r['score']);
    return $r;
}, $results), 0, 5);

echo json_encode([
    'ok'      => true,
    'query'   => $q,
    'count'   => count($top),
    'total'   => count($results),
    'results' => $top,
    'counts'  => [
        'esim_plans'       => count(nv_data_esim_plans()),
        'digital_products' => count(nv_data_gift_cards()),
        'telecom_markets'  => count(nv_data_telecom_countries()),
        'bill_providers'   => count(nv_data_bill_providers()),
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
