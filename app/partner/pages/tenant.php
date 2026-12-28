<?php

declare(strict_types=1);
/**
 * Partner White-label Storefront & Access (app/partner/pages/tenant.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pten-*.
 */

$ptenE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ptenTenant = function_exists('nv_part_get_tenant') ? nv_part_get_tenant() : (is_array($nvPartTenant ?? null) ? $nvPartTenant : []);
$ptenId       = (string) ($ptenTenant['id'] ?? 'TNT-010372');
$ptenBrand    = (string) ($ptenTenant['brand'] ?? 'Coral Gifts');
$ptenDomain   = (string) ($ptenTenant['domain'] ?? 'shop.coralmedia.com');
$ptenDomStat  = (string) ($ptenTenant['domain_status'] ?? 'Pending DNS');
$ptenSslStat  = (string) ($ptenTenant['ssl_status'] ?? 'Pending DNS');
$ptenPlan     = (string) ($ptenTenant['plan'] ?? 'Growth');
$ptenLangs    = is_array($ptenTenant['languages'] ?? null) ? $ptenTenant['languages'] : ['English'];
$ptenLangText = implode(', ', array_map('strval', $ptenLangs));
$ptenEnabled  = is_array($ptenTenant['enabled_modules'] ?? null) ? $ptenTenant['enabled_modules'] : [];
$ptenBlocked  = is_array($ptenTenant['blocked_modules'] ?? null) ? $ptenTenant['blocked_modules'] : [];
$ptenMarkets  = is_array($ptenTenant['markets'] ?? null) ? $ptenTenant['markets'] : [];

$ptenCurrency = strtoupper((string) ($nvPartCurrency ?? ($ptenTenant['default_currency'] ?? 'USD')));
$ptenCurMeta  = is_array($nvPartCurMeta ?? null) ? $nvPartCurMeta : ['flag' => 'us', 'code' => $ptenCurrency];
$ptenCurFlag  = (string) ($ptenCurMeta['flag'] ?? 'us');

// Safely load central module registry
$ptenModFile = dirname(__DIR__, 3) . '/core/data/modules.php';
$ptenRegistry = [];
if (is_file($ptenModFile)) {
    $loadedMods = require $ptenModFile;
    if (is_array($loadedMods)) {
        $ptenRegistry = $loadedMods;
    }
}

$ptenFallbackLabels = [
    'gift_cards'       => ['Gift cards', 'Marketplace', 'Global and regional retail gift cards.'],
    'airtime'          => ['Airtime', 'Connectivity', 'Instant mobile airtime top-ups across approved carriers.'],
    'mobile_data'      => ['Mobile data', 'Connectivity', 'Data bundles and SME connectivity packages.'],
    'esim'             => ['eSIM', 'Connectivity', 'Country, regional, and global travel eSIM profiles.'],
    'gaming'           => ['Gaming', 'Marketplace', 'Console, PC, and mobile gaming voucher codes.'],
    'digital_products' => ['Digital products', 'Marketplace', 'Software licences and subscription vouchers.'],
    'rihana'           => ['Rihana assistant', 'Support', 'Rule-based customer helper embedded in storefront.'],
    'wallet'           => ['Wallet', 'Financial', 'Wallet services need licensing and approval in each country.'],
    'travel'           => ['Flights and hotels', 'Travel', 'Live travel booking needs an approved supplier.'],
    'utilities'        => ['Utility payments', 'Bills', 'Regional electricity, water, and TV bill payments.'],
    'virtual_cards'    => ['Virtual cards', 'Financial', 'Card issuing needs an approved issuing partner.'],
];

$ptenResolveModule = static function (string $key, bool $isBlocked = false) use ($ptenRegistry, $ptenFallbackLabels): array {
    if (isset($ptenRegistry[$key]) && is_array($ptenRegistry[$key])) {
        $row = $ptenRegistry[$key];
        $label = (string) ($row[0] ?? ucwords(str_replace('_', ' ', $key)));
        $group = (string) ($row[1] ?? 'Module');
        $providerNote = (string) ($row[8] ?? '');
        $msg = trim((string) ($row[11] ?? ''));
        $desc = $msg !== '' ? $msg : ($isBlocked ? ($providerNote !== '' ? $providerNote : 'Additional compliance review required.') : 'Active on your white-label storefront.');
        return ['key' => $key, 'label' => $label, 'group' => $group, 'desc' => $desc];
    }
    if (isset($ptenFallbackLabels[$key])) {
        return [
            'key'   => $key,
            'label' => $ptenFallbackLabels[$key][0],
            'group' => $ptenFallbackLabels[$key][1],
            'desc'  => $ptenFallbackLabels[$key][2],
        ];
    }
    return [
        'key'   => $key,
        'label' => ucwords(str_replace('_', ' ', $key)),
        'group' => 'Storefront',
        'desc'  => $isBlocked ? 'Licence and partner approval required before activation.' : 'Active on your white-label storefront.',
    ];
};

$ptenFlagSvg = static function (string $code): string {
    $k = strtolower(trim($code));
    if ($k === 'de') {
        return '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false"><rect width="72" height="24" fill="#151515"/><rect y="24" width="72" height="24" fill="#dd0000"/><rect y="48" width="72" height="24" fill="#ffce00"/></svg>';
    }
    if ($k === 'fr') {
        return '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false"><rect width="24" height="72" fill="#002395"/><rect x="24" width="24" height="72" fill="#ffffff"/><rect x="48" width="24" height="72" fill="#ed2939"/></svg>';
    }
    if ($k === 'in') {
        return '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false"><rect width="72" height="24" fill="#ff9933"/><rect y="24" width="72" height="24" fill="#ffffff"/><rect y="48" width="72" height="24" fill="#138808"/><circle cx="36" cy="36" r="7.5" fill="none" stroke="#000080" stroke-width="2"/><circle cx="36" cy="36" r="1.8" fill="#000080"/></svg>';
    }
    if (function_exists('nv_part_flag_svg')) {
        return nv_part_flag_svg($k);
    }
    return '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false"><rect width="72" height="72" fill="#2b5bff"/><text x="36" y="43" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' . htmlspecialchars(strtoupper(substr($k, 0, 2)), ENT_QUOTES, 'UTF-8') . '</text></svg>';
};

$ptenDomVerified = stripos($ptenDomStat, 'verified') !== false || stripos($ptenDomStat, 'active') !== false;

// Candidate markets available for expansion requests
$ptenExpansionCandidates = [
    ['code' => 'CA', 'name' => 'Canada',  'flag' => 'ca'],
    ['code' => 'DE', 'name' => 'Germany', 'flag' => 'de'],
    ['code' => 'FR', 'name' => 'France',  'flag' => 'fr'],
    ['code' => 'IN', 'name' => 'India',   'flag' => 'in'],
];

$ptenCandidateFlags = [];
foreach ($ptenExpansionCandidates as $cand) {
    $ptenCandidateFlags[$cand['code']] = $ptenFlagSvg($cand['flag']);
}

$ptenModOptions = [];
foreach ($ptenBlocked as $bKey) {
    $bInfo = $ptenResolveModule((string) $bKey, true);
    $ptenModOptions[] = ['key' => $bInfo['key'], 'label' => $bInfo['label'] . ' (Licence required)'];
}
foreach (['utilities', 'virtual_cards'] as $extraKey) {
    if (!in_array($extraKey, $ptenBlocked, true) && !in_array($extraKey, $ptenEnabled, true)) {
        $eInfo = $ptenResolveModule($extraKey, true);
        $ptenModOptions[] = ['key' => $eInfo['key'], 'label' => $eInfo['label']];
    }
}

$ptenJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$ptenClientPayload = [
    'tenantId'        => $ptenId,
    'existingMarkets' => array_values(array_map(static fn(array $m): string => strtoupper((string) ($m['code'] ?? '')), $ptenMarkets)),
    'flagSvgs'        => $ptenCandidateFlags,
];
?>
<style>
.nv-pten {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pten-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pten-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-pten-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pten-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pten-sub code {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    padding: 1px 6px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

/* Glossy Tenant Summary Card */
.nv-pten-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px 26px;
    flex-wrap: wrap;
}
.nv-pten-hero__left {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
    min-width: 220px;
    flex: 1 1 260px;
}
.nv-pten-pills {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pten-sdot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    flex: none;
    background: #fbbf24;
    box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.25);
}
.nv-pten-sdot.is-verified {
    background: #4ade80;
    box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.28);
}
.nv-pten-brand {
    margin: 2px 0 0;
    font-size: clamp(24px, 2.5vw, 30px);
    font-weight: 700;
    letter-spacing: -0.025em;
    line-height: 1.1;
    color: #fff;
}
.nv-pten-domain {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.9);
}
.nv-pten-domain svg {
    width: 14px;
    height: 14px;
    opacity: 0.85;
}
.nv-pten-hero__mid {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pten-hero__mid .nv-pt-glass-stat {
    min-width: 126px;
    padding: 10px 15px;
}
.nv-pten-hero__right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pten-curbtn {
    cursor: pointer;
    height: 40px;
    padding: 0 13px;
    font-size: 12.5px;
    transition: background-color .16s ease, border-color .16s ease, transform .14s ease;
}
.nv-pten-curbtn:hover {
    background: rgba(255, 255, 255, 0.28);
    border-color: rgba(255, 255, 255, 0.56);
    transform: translateY(-1px);
}
.nv-pten-curbtn .nv-pt-flag {
    width: 17px;
    height: 17px;
    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.5);
}
.nv-pten-curbtn svg.nv-pten-chev {
    width: 13px;
    height: 13px;
    opacity: 0.82;
}
.nv-pten-hero__cta {
    height: 42px;
    padding: 0 19px;
    white-space: nowrap;
    text-decoration: none;
}

/* 2-Column Tostra Grid */
.nv-pten-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.18fr) minmax(0, 0.82fr);
    gap: 18px;
    align-items: start;
}
.nv-pten-card {
    display: flex;
    flex-direction: column;
    gap: 16px;
    min-width: 0;
}
.nv-pten-cardhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.nv-pten-cardhead h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: -0.01em;
}
.nv-pten-cardhead p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.nv-pten-counts {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

/* Modules List */
.nv-pten-modgroup {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.nv-pten-modlabel {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.055em;
    color: var(--nv-muted);
    margin: 2px 0 0;
}
.nv-pten-modlist {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.nv-pten-modrow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 13px;
    border-radius: 13px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    transition: border-color .16s ease, background-color .16s ease;
}
.nv-pten-modrow:hover {
    border-color: var(--nv-line-2);
}
.nv-pten-modrow.is-blocked {
    background: rgba(245, 158, 11, 0.06);
    border-color: rgba(245, 158, 11, 0.2);
}
html[data-theme="dark"] .nv-pten-modrow.is-blocked {
    background: rgba(245, 158, 11, 0.08);
    border-color: rgba(251, 191, 36, 0.22);
}
.nv-pten-modmeta {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}
.nv-pten-modico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex: none;
    background: rgba(22, 163, 74, 0.11);
    color: var(--nv-good);
}
.nv-pten-modrow.is-blocked .nv-pten-modico {
    background: rgba(245, 158, 11, 0.15);
    color: var(--nv-warn);
}
.nv-pten-modico svg {
    width: 16px;
    height: 16px;
}
.nv-pten-modtext {
    min-width: 0;
}
.nv-pten-modtitle {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
    font-size: 13.5px;
    font-weight: 650;
    color: var(--nv-ink);
}
.nv-pten-modcat {
    font-size: 10.5px;
    font-weight: 600;
    color: var(--nv-muted);
    padding: 1px 6px;
    border-radius: 999px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-pten-moddesc {
    display: block;
    margin-top: 2px;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}
.nv-pten-modrow .nv-pill {
    flex: none;
    white-space: nowrap;
}

/* Markets Chips */
.nv-pten-mchips {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}
.nv-pten-mchip {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 7px 12px 7px 8px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-size: 13px;
    font-weight: 600;
    transition: border-color .16s ease, transform .14s ease;
}
.nv-pten-mchip:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
    transform: translateY(-1px);
}
.nv-pten-mchip .nv-pt-flag {
    width: 22px;
    height: 22px;
}
.nv-pten-mchip.is-pending {
    border-style: dashed;
    border-color: rgba(245, 158, 11, 0.45);
    background: rgba(245, 158, 11, 0.08);
}
html[data-theme="dark"] .nv-pten-mchip.is-pending {
    background: rgba(245, 158, 11, 0.12);
    border-color: rgba(251, 191, 36, 0.4);
}
.nv-pten-mcode {
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
    color: var(--nv-muted);
}
.nv-pten-mchip .nv-pill {
    height: 20px;
    padding: 0 7px;
    font-size: 10.5px;
}

.nv-pten-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 13px;
    border-radius: 12px;
    border: 1px solid rgba(43, 91, 255, 0.2);
    background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    line-height: 1.48;
}
html[data-theme="dark"] .nv-pten-note {
    border-color: rgba(147, 197, 253, 0.24);
    background: rgba(43, 91, 255, 0.14);
}
.nv-pten-note svg {
    width: 16px;
    height: 16px;
    flex: none;
    margin-top: 1px;
    color: var(--nv-brand-blue, #2b5bff);
}
html[data-theme="dark"] .nv-pten-note svg {
    color: #93c5fd;
}

.nv-pten-mfoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding-top: 12px;
    border-top: 1px solid var(--nv-line);
}
.nv-pten-mfoot small {
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-pten-reqbtn {
    height: 38px;
    padding: 0 15px;
    font-size: 13px;
    font-weight: 650;
    white-space: nowrap;
}

/* Info Strip below Markets */
.nv-pten-kv {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
.nv-pten-kvbox {
    padding: 11px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-pten-kvbox span {
    display: block;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-muted);
}
.nv-pten-kvbox strong {
    display: block;
    margin-top: 3px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
}

/* Request Market Expansion Modal */
.nv-pten-modal {
    position: fixed;
    inset: 0;
    z-index: 126;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, 0.56);
    backdrop-filter: blur(4px);
}
.nv-pten-modal[hidden] {
    display: none;
}
.nv-pten-mbox {
    width: 100%;
    max-width: 520px;
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    padding: 8px;
    border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-pten-mbox {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-pten-minner {
    border-radius: 16px;
    padding: 22px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}
.nv-pten-mhead {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
}
.nv-pten-mhead h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pten-mhead p {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.nv-pten-mclose {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    flex: none;
    cursor: pointer;
    border: 0;
}
.nv-pten-mclose:hover {
    color: var(--nv-ink);
}
.nv-pten-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
    margin-top: 16px;
}
.nv-pten-flabel {
    display: block;
    margin-bottom: 7px;
    font-size: 12.5px;
    font-weight: 650;
    color: var(--nv-ink-2);
}
.nv-pten-flabel span {
    font-weight: 500;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-pten-candgrid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 9px;
}
.nv-pten-cand {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
}
.nv-pten-cand:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
}
.nv-pten-cand.is-checked {
    border-color: #2b5bff;
    background: rgba(43, 91, 255, 0.08);
}
html[data-theme="dark"] .nv-pten-cand.is-checked {
    border-color: #60a5fa;
    background: rgba(59, 130, 246, 0.16);
}
.nv-pten-cand.is-disabled {
    opacity: 0.56;
    cursor: not-allowed;
}
.nv-pten-cand input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #2b5bff;
    flex: none;
    margin: 0;
}
.nv-pten-cand .nv-pt-flag {
    width: 22px;
    height: 22px;
}
.nv-pten-cand__txt {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.nv-pten-cand__txt b {
    font-size: 13px;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pten-cand__txt small {
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}
.nv-pten-select,
.nv-pten-textarea {
    width: 100%;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13.5px;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-pten-select {
    height: 40px;
    padding: 0 12px;
}
.nv-pten-textarea {
    min-height: 86px;
    padding: 10px 12px;
    resize: vertical;
    line-height: 1.45;
}
.nv-pten-select:focus,
.nv-pten-textarea:focus {
    outline: none;
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-pten-err {
    margin: 6px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}
.nv-pten-mactions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 4px;
}

@media (max-width: 1040px) {
    .nv-pten-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 640px) {
    .nv-pten-title {
        font-size: 21px;
    }
    .nv-pten-hero__right {
        width: 100%;
    }
    .nv-pten-hero__cta {
        flex: 1 1 auto;
    }
    .nv-pten-candgrid {
        grid-template-columns: 1fr;
    }
    .nv-pten-modrow {
        flex-direction: column;
        align-items: flex-start;
    }
    .nv-pten-kv {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="nv-pten" id="nv-pten-page">
    <!-- Header -->


    <!-- Compact Horizontal Glossy Radiant-Blue Tenant Summary Card -->
    <section class="nv-pt-glossy-frame" aria-label="Tenant summary">
        <div class="nv-pt-glossy-inner">
            <div class="nv-pten-hero">
                <div class="nv-pten-hero__left">
                    <div class="nv-pten-pills">
                        <span class="nv-pt-glass-pill">Tenant <?= $ptenE($ptenId) ?></span>
                        <span class="nv-pt-glass-pill">
                            <span class="nv-pten-sdot<?= $ptenDomVerified ? ' is-verified' : '' ?>" aria-hidden="true"></span>
                            <?= $ptenE($ptenDomStat) ?>
                        </span>
                    </div>
                    <h2 class="nv-pten-brand"><?= $ptenE($ptenBrand) ?></h2>
                    <span class="nv-pten-domain">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="2" y1="12" x2="22" y2="12"/>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                        </svg>
                        <?= $ptenE($ptenDomain) ?>
                    </span>
                </div>

                <div class="nv-pten-hero__mid">
                    <div class="nv-pt-glass-stat">
                        <span>Plan</span>
                        <strong><?= $ptenE($ptenPlan) ?></strong>
                    </div>
                    <div class="nv-pt-glass-stat">
                        <span>Languages</span>
                        <strong><?= $ptenE($ptenLangText) ?></strong>
                    </div>
                </div>

                <div class="nv-pten-hero__right">
                    <button
                        type="button"
                        class="nv-pt-glass-pill nv-pten-curbtn"
                        id="nv-pten-cur-trigger"
                        aria-label="Change settlement currency (currently <?= $ptenE($ptenCurrency) ?>)">
                        <span class="nv-pt-flag"><?= $ptenFlagSvg($ptenCurFlag) ?></span>
                        <span><?= $ptenE($ptenCurrency) ?></span>
                        <svg class="nv-pten-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <a href="index.php?page=branding" class="nv-pbtn nv-pbtn--add nv-pten-hero__cta">
                        Open Branding studio
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2-Column Tostra Grid -->
    <div class="nv-pten-grid">
        <!-- Card 1: Modules in your agreement -->
        <section class="nv-card nv-pten-card" aria-labelledby="nv-pten-mods-h">
            <div class="nv-pten-cardhead">
                <div>
                    <h2 id="nv-pten-mods-h">Modules in your agreement</h2>
                    <p>Product divisions synced from the central NESVRA module registry for tenant <?= $ptenE($ptenId) ?>.</p>
                </div>
                <div class="nv-pten-counts">
                    <span class="nv-pill is-good"><?= count($ptenEnabled) ?> enabled</span>
                    <?php if (count($ptenBlocked) > 0): ?>
                        <span class="nv-pill is-warn"><?= count($ptenBlocked) ?> licence required</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="nv-pten-modgroup">
                <span class="nv-pten-modlabel">Enabled modules</span>
                <div class="nv-pten-modlist">
                    <?php foreach ($ptenEnabled as $mKey):
                        $mod = $ptenResolveModule((string) $mKey, false);
                    ?>
                        <div class="nv-pten-modrow">
                            <div class="nv-pten-modmeta">
                                <span class="nv-pten-modico" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>
                                <div class="nv-pten-modtext">
                                    <div class="nv-pten-modtitle">
                                        <span><?= $ptenE($mod['label']) ?></span>
                                        <span class="nv-pten-modcat"><?= $ptenE($mod['group']) ?></span>
                                    </div>
                                    <span class="nv-pten-moddesc"><?= $ptenE($mod['desc']) ?></span>
                                </div>
                            </div>
                            <span class="nv-pill is-good">Enabled</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (count($ptenBlocked) > 0): ?>
                <div class="nv-pten-modgroup">
                    <span class="nv-pten-modlabel">Restricted modules</span>
                    <div class="nv-pten-modlist">
                        <?php foreach ($ptenBlocked as $bKey):
                            $mod = $ptenResolveModule((string) $bKey, true);
                        ?>
                            <div class="nv-pten-modrow is-blocked">
                                <div class="nv-pten-modmeta">
                                    <span class="nv-pten-modico" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </span>
                                    <div class="nv-pten-modtext">
                                        <div class="nv-pten-modtitle">
                                            <span><?= $ptenE($mod['label']) ?></span>
                                            <span class="nv-pten-modcat"><?= $ptenE($mod['group']) ?></span>
                                        </div>
                                        <span class="nv-pten-moddesc"><?= $ptenE($mod['desc']) ?></span>
                                    </div>
                                </div>
                                <span class="nv-pill is-warn">Licence required</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Card 2: Approved markets -->
        <section class="nv-card nv-pten-card" aria-labelledby="nv-pten-markets-h">
            <div class="nv-pten-cardhead">
                <div>
                    <h2 id="nv-pten-markets-h">Approved markets</h2>
                    <p>Countries cleared for live storefront checkout and digital fulfilment.</p>
                </div>
                <span class="nv-pill is-info" id="nv-pten-market-count"><?= count($ptenMarkets) ?> approved</span>
            </div>

            <div class="nv-pten-mchips" id="nv-pten-markets-list" aria-live="polite">
                <?php foreach ($ptenMarkets as $mkt):
                    $mCode = strtoupper((string) ($mkt['code'] ?? ''));
                    $mName = (string) ($mkt['name'] ?? $mCode);
                    $mFlag = (string) ($mkt['flag'] ?? strtolower($mCode));
                ?>
                    <span class="nv-pten-mchip" data-pten-market="<?= $ptenE($mCode) ?>">
                        <span class="nv-pt-flag"><?= $ptenFlagSvg($mFlag) ?></span>
                        <span><?= $ptenE($mName) ?></span>
                        <span class="nv-pten-mcode"><?= $ptenE($mCode) ?></span>
                    </span>
                <?php endforeach; ?>
            </div>

            <div class="nv-pten-kv">
                <div class="nv-pten-kvbox">
                    <span>HTTPS / SSL</span>
                    <strong><?= $ptenE($ptenSslStat) ?></strong>
                </div>
                <div class="nv-pten-kvbox">
                    <span>Settlement currency</span>
                    <strong><?= $ptenE($ptenCurrency) ?></strong>
                </div>
            </div>

            <div class="nv-pten-note">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="16" x2="12" y2="12"/>
                    <line x1="12" y1="8" x2="12.01" y2="8"/>
                </svg>
                <span>Market expansion requests are reviewed by Compliance and Partnerships within 2 business days before checkout opens in a new country.</span>
            </div>

            <div class="nv-pten-mfoot">
                <small id="nv-pten-pending-hint">Expand into CA, DE, FR, or IN anytime.</small>
                <button type="button" class="nv-pbtn nv-pbtn--ghost nv-pten-reqbtn" id="nv-pten-open-modal">
                    Request market expansion
                </button>
            </div>
        </section>
    </div>
</div>

<!-- Request Market Expansion Modal -->
<div class="nv-pten-modal" id="nv-pten-modal" role="dialog" aria-modal="true" aria-labelledby="nv-pten-modal-title" hidden>
    <div class="nv-pten-mbox">
        <div class="nv-pten-minner">
            <div class="nv-pten-mhead">
                <div>
                    <h3 id="nv-pten-modal-title">Request market expansion</h3>
                    <p>Select target countries to add to storefront <?= $ptenE($ptenBrand) ?> (<?= $ptenE($ptenId) ?>).</p>
                </div>
                <button type="button" class="nv-pten-mclose" id="nv-pten-modal-close" aria-label="Close modal">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                </button>
            </div>

            <form class="nv-pten-form" id="nv-pten-form" novalidate>
                <div>
                    <span class="nv-pten-flabel">Target markets <span>(select one or more)</span></span>
                    <div class="nv-pten-candgrid" id="nv-pten-candgrid">
                        <?php foreach ($ptenExpansionCandidates as $cand): ?>
                            <label class="nv-pten-cand" data-pten-cand="<?= $ptenE($cand['code']) ?>">
                                <input type="checkbox" name="markets[]" value="<?= $ptenE($cand['code']) ?>" data-name="<?= $ptenE($cand['name']) ?>">
                                <span class="nv-pt-flag"><?= $ptenCandidateFlags[$cand['code']] ?></span>
                                <span class="nv-pten-cand__txt">
                                    <b><?= $ptenE($cand['name']) ?></b>
                                    <small><?= $ptenE($cand['code']) ?></small>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <p class="nv-pten-err" id="nv-pten-err" hidden></p>
                </div>

                <div>
                    <label class="nv-pten-flabel" for="nv-pten-module">Additional module <span>(optional)</span></label>
                    <select class="nv-pten-select" id="nv-pten-module" name="module">
                        <option value="">Current enabled modules only</option>
                        <?php foreach ($ptenModOptions as $opt): ?>
                            <option value="<?= $ptenE($opt['key']) ?>"><?= $ptenE($opt['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="nv-pten-flabel" for="nv-pten-note">Justification note <span>(optional)</span></label>
                    <textarea
                        class="nv-pten-textarea"
                        id="nv-pten-note"
                        name="note"
                        maxlength="500"
                        placeholder="Share expected monthly volume, audience location, or payment methods needed..."></textarea>
                </div>

                <div class="nv-pten-mactions">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pten-cancel" style="height:38px;padding:0 15px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-pten-submit" style="height:38px;padding:0 18px">Submit request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($ptenClientPayload, $ptenJsonFlags) ?>;
    const modal = document.getElementById('nv-pten-modal');
    const openBtn = document.getElementById('nv-pten-open-modal');
    const closeBtn = document.getElementById('nv-pten-modal-close');
    const cancelBtn = document.getElementById('nv-pten-cancel');
    const curBtn = document.getElementById('nv-pten-cur-trigger');
    const form = document.getElementById('nv-pten-form');
    const errEl = document.getElementById('nv-pten-err');
    const submitBtn = document.getElementById('nv-pten-submit');
    const marketList = document.getElementById('nv-pten-markets-list');
    const marketCountEl = document.getElementById('nv-pten-market-count');
    const pendingHint = document.getElementById('nv-pten-pending-hint');

    const requestedCodes = new Set();

    function toast(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function openModal() {
        if (!modal) return;
        errEl.hidden = true;
        errEl.textContent = '';
        modal.hidden = false;
        const firstBox = modal.querySelector('input[type="checkbox"]:not(:disabled)');
        if (firstBox) setTimeout(() => firstBox.focus(), 30);
    }

    function closeModal() {
        if (modal) modal.hidden = true;
    }

    function syncCheckStyles() {
        if (!modal) return;
        modal.querySelectorAll('.nv-pten-cand').forEach((label) => {
            const box = label.querySelector('input[type="checkbox"]');
            label.classList.toggle('is-checked', Boolean(box && box.checked && !box.disabled));
            label.classList.toggle('is-disabled', Boolean(box && box.disabled));
        });
    }

    function updateMarketMeta() {
        const pendingCount = requestedCodes.size;
        const approvedCount = (Array.isArray(data.existingMarkets) ? data.existingMarkets.length : 0);
        if (marketCountEl) {
            marketCountEl.textContent = pendingCount > 0
                ? `${approvedCount} approved, ${pendingCount} in review`
                : `${approvedCount} approved`;
        }
        if (pendingHint) {
            pendingHint.textContent = pendingCount > 0
                ? `${pendingCount} expansion ${pendingCount === 1 ? 'request' : 'requests'} submitted for review.`
                : 'Expand into CA, DE, FR, or IN anytime.';
        }
    }

    function appendPendingChip(code, name) {
        if (!marketList) return;
        if (marketList.querySelector(`[data-pten-market="${CSS.escape(code)}"]`)) return;

        const chip = document.createElement('span');
        chip.className = 'nv-pten-mchip is-pending';
        chip.setAttribute('data-pten-market', code);

        const flag = document.createElement('span');
        flag.className = 'nv-pt-flag';
        flag.innerHTML = (data.flagSvgs && data.flagSvgs[code]) || '';

        const label = document.createElement('span');
        label.textContent = name;

        const codeSpan = document.createElement('span');
        codeSpan.className = 'nv-pten-mcode';
        codeSpan.textContent = code;

        const badge = document.createElement('span');
        badge.className = 'nv-pill is-warn';
        badge.textContent = 'In review';

        chip.append(flag, label, codeSpan, badge);
        marketList.appendChild(chip);
    }

    if (curBtn) {
        curBtn.addEventListener('click', () => {
            if (window.nvPartnerBar && typeof window.nvPartnerBar.openCurrencyModal === 'function') {
                window.nvPartnerBar.openCurrencyModal();
            }
        });
    }

    if (openBtn) openBtn.addEventListener('click', openModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        modal.addEventListener('change', (e) => {
            if (e.target && e.target.matches('input[type="checkbox"]')) {
                errEl.hidden = true;
                syncCheckStyles();
            }
        });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const checked = Array.from(form.querySelectorAll('input[name="markets[]"]:checked:not(:disabled)'));
            if (checked.length === 0) {
                errEl.textContent = 'Please select at least one country to request.';
                errEl.hidden = false;
                return;
            }

            const selected = checked.map((box) => ({
                code: String(box.value || '').toUpperCase(),
                name: String(box.getAttribute('data-name') || box.value || ''),
            }));
            const moduleVal = String((document.getElementById('nv-pten-module') || {}).value || '').trim();
            const noteVal = String((document.getElementById('nv-pten-note') || {}).value || '').trim();

            const payload = {
                tenant_id: data.tenantId,
                markets: selected.map((m) => m.code),
                module: moduleVal || null,
                note: noteVal,
            };

            const origText = submitBtn ? submitBtn.textContent : 'Submit request';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            }

            try {
                let res = { ok: true };
                if (window.nvPartnerApi && typeof window.nvPartnerApi.dispatch === 'function') {
                    res = await window.nvPartnerApi.dispatch('tenant.request_market', payload);
                }
                if (!res || res.ok === false) {
                    errEl.textContent = (res && res.error) ? res.error : 'Could not submit request. Please try again.';
                    errEl.hidden = false;
                    return;
                }

                selected.forEach((m) => {
                    requestedCodes.add(m.code);
                    appendPendingChip(m.code, m.name);
                    const box = form.querySelector(`input[value="${CSS.escape(m.code)}"]`);
                    if (box) {
                        box.checked = false;
                        box.disabled = true;
                    }
                });

                form.reset();
                syncCheckStyles();
                updateMarketMeta();
                closeModal();

                const names = selected.map((m) => m.code).join(', ');
                toast(`Market expansion request submitted for ${names}.`);
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = origText;
                }
            }
        });
    }

    syncCheckStyles();
})();
</script>
