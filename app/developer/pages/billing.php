<?php

declare(strict_types=1);
/**
 * Developer Billing, API Wallet & Subscription Plans Hub (app/developer/pages/billing.php)
 * Tostra design system with light/dark CSS tokens. Scoped under .nv-dbil-*.
 * 3-tab architecture synced to ?tab=overview|plans|invoices:
 *   1. Overview & API wallet (Single-focus NGN API Wallet + NGN sufficiency + auto-deduct + active plan)
 *   2. Developer plans (4-tier comparison grid + upgrade/switch modal with balance guard)
 *   3. Invoices & settlements (unpaid Due invoices show Pay now / View invoice ONLY; Paid show Receipt)
 * Wired exclusively to registered window.nvDevApi.dispatch() routes:
 *   billing.topup, billing.save_autopay, billing.change_plan, billing.pay_invoice, billing.export
 */
require dirname(__DIR__, 2) . '/dashboard/partials/receipt-modal.php';

$dbilE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dbilAllowedTabs = ['overview', 'plans', 'invoices'];
$dbilQueryTab    = isset($_GET['tab']) ? strtolower(trim((string) $_GET['tab'])) : '';
$dbilActiveTab   = in_array($dbilQueryTab, $dbilAllowedTabs, true) ? $dbilQueryTab : 'overview';

$dbilProfile       = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dbilMetrics       = is_array($nvDevMetrics ?? null) ? $nvDevMetrics : [];
$dbilWallets       = is_array($nvDevWallets ?? null) ? array_values($nvDevWallets) : [];
$dbilPlans         = is_array($nvDevPlans ?? null) ? array_values($nvDevPlans) : [];
$dbilBillingPrefs  = is_array($nvDevBillingPrefs ?? null) ? $nvDevBillingPrefs : [];
$dbilInvoices      = is_array($nvDevInvoices ?? null) ? array_values($nvDevInvoices) : [];
$dbilDefaultWallet = strtoupper((string) ($nvDevDefaultWallet ?? 'NGN'));

$dbilOrg  = (string) ($dbilProfile['org'] ?? 'Developer org');
$dbilOwner = (string) ($dbilProfile['owner'] ?? $dbilOrg);
$dbilUsed = max(0, (int) ($dbilMetrics['monthly_used'] ?? 0));

// Resolve active plan from $nvDevPlans with safe fallback to $nvDevProfile
$dbilActivePlan = null;
foreach ($dbilPlans as $p) {
    if (!empty($p['current'])) {
        $dbilActivePlan = $p;
        break;
    }
}
if (!$dbilActivePlan) {
    $profilePlanName = (string) ($dbilProfile['plan'] ?? 'Growth API');
    foreach ($dbilPlans as $p) {
        if (strcasecmp((string) ($p['name'] ?? ''), $profilePlanName) === 0) {
            $dbilActivePlan = $p;
            break;
        }
    }
}
if (!$dbilActivePlan) {
    $dbilActivePlan = [
        'id'              => 'growth',
        'name'            => (string) ($dbilProfile['plan'] ?? 'Growth API'),
        'price_usd'       => 49.0,
        'rpm'             => (int) ($dbilProfile['rate_limit_rpm'] ?? 600),
        'monthly_quota'   => (int) ($dbilProfile['monthly_quota'] ?? 250000),
        'overage_per_1k'  => (float) ($dbilProfile['overage_per_1k'] ?? 0.45),
        'webhook_retries' => '7 retries + auto-dead-letter',
        'sla'             => '99.9% uptime SLA',
        'tagline'         => 'Production scale for fintechs, wallets, and high-volume platforms.',
        'features'        => [],
        'current'         => true,
    ];
}

// Normalize prefs
$dbilPrefs = [
    'auto_deduct'          => !empty($dbilBillingPrefs['auto_deduct']),
    'billing_wallet'       => 'NGN',
    'low_balance_usd'      => max(0.0, (float) ($dbilBillingPrefs['low_balance_usd'] ?? 150.0)),
    'next_billing_date'    => (string) ($dbilBillingPrefs['next_billing_date'] ?? 'Dec 05, 2026'),
    'est_7d_api_spend_usd' => max(0.0, (float) ($dbilBillingPrefs['est_7d_api_spend_usd'] ?? 280.0)),
];

// Normalize invoices with default method metadata for Paid items
foreach ($dbilInvoices as &$__inv) {
    $isPaidRow = strcasecmp((string) ($__inv['status'] ?? ''), 'Paid') === 0;
    if (!isset($__inv['method'])) {
        $__inv['method'] = $isPaidRow ? 'NGN Wallet' : '';
    }
    if (!isset($__inv['ref'])) {
        $__inv['ref'] = $isPaidRow ? ('TXN-' . str_replace('DEV-', '', (string) ($__inv['id'] ?? ''))) : '';
    }
}
unset($__inv);

// Single-focus NGN home API wallet
$dbilHomeWallet = is_array($nvDevHomeWallet ?? null)
    ? $nvDevHomeWallet
    : (function_exists('nv_find_wallet')
        ? nv_find_wallet($dbilWallets, 'NGN')
        : [
            'code'     => 'NGN',
            'name'     => 'Nigerian Naira',
            'symbol'   => '₦',
            'amount'   => 854000.0,
            'pending'  => 0.0,
            'reserved' => 50000.0,
            'rate'     => 1520.0,
            'decimals' => 0,
        ]);
$dbilHomeCode     = strtoupper((string) ($dbilHomeWallet['code'] ?? 'NGN'));
$dbilHomeRate     = max(0.0001, (float) ($dbilHomeWallet['rate'] ?? 1520.0));
$dbilHomeDecimals = (int) ($dbilHomeWallet['decimals'] ?? 0);
$dbilHomeAvail    = (float) ($dbilHomeWallet['amount'] ?? 0.0);
$dbilHomeReserved = (float) ($dbilHomeWallet['reserved'] ?? 0.0);
$homeUsdEq        = function_exists('nv_wallet_to_usd')
    ? round(nv_wallet_to_usd($dbilHomeAvail, $dbilHomeCode), 2)
    : round($dbilHomeAvail / $dbilHomeRate, 2);

// Totals & NGN sufficiency calculation
$dbilDueCount = 0;
$dbilDueUsd   = 0.0;
foreach ($dbilInvoices as $inv) {
    if (strcasecmp((string) ($inv['status'] ?? ''), 'Due') === 0) {
        $dbilDueCount++;
        $dbilDueUsd += (float) ($inv['usd'] ?? 0.0);
    }
}

$dbilDueNgn          = round($dbilDueUsd * $dbilHomeRate, $dbilHomeDecimals);
$dbilEst7dNgn        = round($dbilPrefs['est_7d_api_spend_usd'] * $dbilHomeRate, $dbilHomeDecimals);
$dbilRequiredNgn     = round($dbilDueNgn + $dbilEst7dNgn, $dbilHomeDecimals);
$dbilCushionNgn      = round($dbilHomeAvail - $dbilRequiredNgn, $dbilHomeDecimals);
$dbilIsSufficient    = $dbilCushionNgn >= 0;
$dbilDailySpendNgn   = $dbilEst7dNgn > 0 ? ($dbilEst7dNgn / 7.0) : 0.0;
$dbilRunwayDays      = $dbilDailySpendNgn > 0 ? (int) floor(max(0.0, $dbilHomeAvail - $dbilDueNgn) / $dbilDailySpendNgn) : 99;
$dbilLowThresholdNgn = round($dbilPrefs['low_balance_usd'] * $dbilHomeRate, $dbilHomeDecimals);
$dbilPrefs['low_balance_ngn'] = $dbilLowThresholdNgn;

// Plan quota metrics
$dbilPlanName    = (string) ($dbilActivePlan['name'] ?? 'Growth API');
$dbilPlanPrice   = (float) ($dbilActivePlan['price_usd'] ?? 49.0);
$dbilPlanRpm     = (int) ($dbilActivePlan['rpm'] ?? 600);
$dbilPlanQuota   = max(1, (int) ($dbilActivePlan['monthly_quota'] ?? 250000));
$dbilPlanOverage = (float) ($dbilActivePlan['overage_per_1k'] ?? 0.45);
$dbilUsedPct     = min(100, (int) round(($dbilUsed / $dbilPlanQuota) * 100));
$dbilRawPct      = round(($dbilUsed / $dbilPlanQuota) * 100, 1);
$dbilRemaining   = max(0, $dbilPlanQuota - $dbilUsed);
$dbilOverBy      = max(0, $dbilUsed - $dbilPlanQuota);
$dbilMeterTone   = $dbilRawPct >= 100 ? 'is-bad' : ($dbilRawPct >= 80 ? 'is-warn' : 'is-good');

// Currency meta for JS
$dbilActiveCode = strtoupper((string) ($nvActiveCur ?? 'USD'));
$dbilDisplayMeta = is_array($nvCurMeta ?? null)
    ? $nvCurMeta
    : (function_exists('nv_wallet_currency_meta') ? nv_wallet_currency_meta($dbilActiveCode) : ['name' => 'US Dollar', 'symbol' => '', 'rate' => 1.0, 'decimals' => 2]);

$dbilDefaultWalletObj = function_exists('nv_find_wallet')
    ? nv_find_wallet($dbilWallets, $dbilDefaultWallet)
    : ($dbilWallets[0] ?? ['code' => 'NGN', 'name' => 'Nigerian Naira', 'symbol' => '₦', 'amount' => 0.0, 'decimals' => 0, 'rate' => 1520.0]);
$dbilDefaultWalletCode = strtoupper((string) ($dbilDefaultWalletObj['code'] ?? $dbilDefaultWallet));

$dbilBuildReceiptPayload = static function (array $inv) use ($dbilOrg, $dbilPlanName): array {
    $invId   = (string) ($inv['id'] ?? '');
    $period  = (string) ($inv['period'] ?? '');
    $planUsd = (float) ($inv['plan_usd'] ?? 0.0);
    $overUsd = (float) ($inv['overage_usd'] ?? 0.0);
    $totUsd  = (float) ($inv['usd'] ?? ($planUsd + $overUsd));
    $due     = (string) ($inv['due'] ?? '');
    $method  = (string) ($inv['method'] ?? 'Developer Wallet');
    $ref     = (string) ($inv['ref'] ?? ('TXN-' . str_replace('DEV-', '', $invId)));
    return [
        'inv'        => $invId,
        'order'      => 'API-' . $invId,
        'ref'        => $ref !== '' ? $ref : ('TXN-' . str_replace('DEV-', '', $invId)),
        'item'       => $dbilPlanName . ' usage (' . $period . ')',
        'date'       => 'Settled · Due ' . $due,
        'method'     => $method !== '' ? $method : 'Developer Wallet',
        'localSub'   => nv_fmt_local($totUsd),
        'localFee'   => nv_fmt_local(0.0),
        'localTotal' => nv_fmt_local($totUsd),
        'billedTo'   => $dbilOrg,
    ];
};

$dbilJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dbilStateJson = json_encode([
    'activeTab'     => $dbilActiveTab,
    'org'           => $dbilOrg,
    'owner'         => $dbilOwner,
    'monthlyUsed'   => $dbilUsed,
    'defaultWallet' => $dbilHomeCode,
    'homeWallet'    => $dbilHomeWallet,
    'displayCur'    => [
        'code'     => $dbilActiveCode,
        'symbol'   => (string) ($dbilDisplayMeta['symbol'] ?? ''),
        'rate'     => (float) ($dbilDisplayMeta['rate'] ?? 1.0),
        'decimals' => (int) ($dbilDisplayMeta['decimals'] ?? 2),
    ],
    'billingPrefs'  => $dbilPrefs,
    'wallets'       => $dbilWallets,
    'plans'         => $dbilPlans,
    'invoices'      => $dbilInvoices,
], $dbilJsonFlags) ?: '{}';
?>

<style>
.nv-dbil {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dbil .nv-tabs {
    margin-bottom: 2px;
}

.nv-dbil .nv-tabs__badge.is-warn {
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
}

.nv-dbil-panel {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dbil-panel[hidden] {
    display: none !important;
}

/* ---------- Buttons ---------- */
.nv-dbil-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 36px;
    padding: 0 15px;
    border: 0;
    border-radius: 999px;
    background: var(--nv-accent);
    color: var(--nv-accent-ink);
    font: 600 12.5px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.16s ease, transform 0.12s ease;
}

.nv-dbil-btn-primary:hover:not(:disabled) {
    background: var(--nv-accent-hi);
}

.nv-dbil-btn-primary:disabled {
    opacity: 0.48;
    cursor: not-allowed;
}

.nv-dbil-btn-primary--sm {
    height: 32px;
    padding: 0 13px;
    font-size: 12px;
}

.nv-dbil-btn-ghost {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 14px;
    border: 1px solid var(--nv-line-2);
    border-radius: 999px;
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 12.5px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}

.nv-dbil-btn-ghost:hover:not(:disabled) {
    background: var(--nv-card-2);
    color: var(--nv-ink);
    border-color: var(--nv-muted);
}

.nv-dbil-btn-ghost:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.nv-dbil-btn-ghost--sm {
    height: 32px;
    padding: 0 12px;
    font-size: 12px;
}

.nv-dbil-rcp-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    padding: 0 12px;
    border: 1px solid var(--nv-line-2);
    border-radius: 999px;
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font: 600 12px/1 var(--nv-font);
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.nv-dbil-rcp-btn:hover {
    background: var(--nv-card-2);
    color: var(--nv-ink);
}

/* ---------- Tab 1: Overview Bento ---------- */
.nv-dbil-bento {
    display: grid;
    grid-template-columns: minmax(320px, 420px) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}

/* Single-Focus NGN API Wallet Card */
.nv-dbil-wallet {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 18px;
    min-width: 0;
}

.nv-dbil-wallet__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dbil-wallet__eyebrow {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.01em;
    color: var(--nv-muted);
}

.nv-dbil-wallet__balance {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.nv-dbil-wallet__balance-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dbil-wallet__amount {
    font-size: 34px;
    font-weight: 800;
    letter-spacing: -0.035em;
    line-height: 1.08;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-wallet__stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.nv-dbil-wallet__stat {
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.nv-dbil-wallet__stat span {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dbil-wallet__stat strong {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-wallet__helper {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.48;
    color: var(--nv-muted);
}

.nv-dbil-wallet__cta {
    width: 100%;
    height: 40px;
    font-size: 13px;
}

/* Sufficiency & Auto-Deduct Card */
.nv-dbil-suff-card {
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

.nv-dbil-suff-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}

.nv-dbil-suff-head {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 210px;
    flex: 1;
}

.nv-dbil-suff-head h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dbil-suff-head p {
    margin: 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dbil-suff-banner {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
}

.nv-dbil-suff-banner.is-good {
    border-color: rgba(21, 128, 61, 0.24);
    background: var(--nv-good-soft);
}

.nv-dbil-suff-banner.is-warn {
    border-color: rgba(154, 91, 0, 0.28);
    background: var(--nv-warn-soft);
}

.nv-dbil-suff-banner__row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dbil-suff-banner__msg {
    font-size: 12.5px;
    font-weight: 500;
    color: var(--nv-ink);
    line-height: 1.4;
}

.nv-dbil-suff-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}

.nv-dbil-suff-stat {
    padding: 10px 12px;
    border-radius: 11px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.nv-dbil-suff-stat span {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dbil-suff-stat strong {
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-suff-stat strong.is-good {
    color: var(--nv-good);
}

.nv-dbil-suff-stat strong.is-warn {
    color: var(--nv-warn);
}

/* Auto-deduct form */
.nv-dbil-autopay {
    border-top: 1px solid var(--nv-line);
    padding-top: 16px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.nv-dbil-autopay__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-dbil-autopay__head h4 {
    margin: 0;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dbil-switch {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    user-select: none;
}

.nv-dbil-switch input {
    width: 17px;
    height: 17px;
    accent-color: var(--nv-accent);
    cursor: pointer;
    margin: 0;
}

.nv-dbil-autopay__grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 12px;
}

.nv-dbil-autopay__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 2px;
}

.nv-dbil-autopay__note {
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}

/* Fields */
.nv-dbil-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nv-dbil-field label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-dbil-field select,
.nv-dbil-field input[type="number"],
.nv-dbil-field input[type="text"] {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font: 600 13px/1 var(--nv-font);
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
    font-variant-numeric: tabular-nums;
}

.nv-dbil-field select:focus,
.nv-dbil-field input[type="number"]:focus,
.nv-dbil-field input[type="text"]:focus {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-dbil-field__hint {
    font-size: 11.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

/* ---------- Tab 1 Row 2: Active Plan & Quota ---------- */
.nv-dbil-plan {
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dbil-plan__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.nv-dbil-plan__heading {
    min-width: 240px;
    flex: 1;
}

.nv-dbil-plan__eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.nv-dbil-plan__title {
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    line-height: 1.25;
}

.nv-dbil-plan__sub {
    margin: 6px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dbil-plan__actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dbil-plan__metrics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.nv-dbil-metric {
    padding: 13px 15px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.nv-dbil-metric__label {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dbil-metric__val {
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-metric__note {
    font-size: 11.5px;
    color: var(--nv-muted);
}

.nv-dbil-quota {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.nv-dbil-quota__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    font-size: 12.5px;
}

.nv-dbil-quota__top strong {
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-quota__top span {
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}

.nv-dbil-quota .nv-meter {
    height: 10px;
    margin: 0;
}

.nv-dbil-quota .nv-meter i.is-good {
    background: var(--nv-good);
}

.nv-dbil-quota .nv-meter i.is-warn {
    background: var(--nv-accent);
}

.nv-dbil-quota .nv-meter i.is-bad {
    background: var(--nv-bad);
}

/* ---------- Tab 2: Plans Grid ---------- */
.nv-dbil-plans-intro {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px 20px;
}

.nv-dbil-plans-intro h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dbil-plans-intro p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dbil-plan-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    align-items: stretch;
}

.nv-dbil-pcard {
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 20px;
    border-radius: 18px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
    min-width: 0;
}

.nv-dbil-pcard.is-current {
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 1px var(--nv-accent), 0 14px 30px -22px rgba(255, 138, 0, 0.35);
}

.nv-dbil-pcard__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.nv-dbil-pcard__name {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dbil-pcard__price {
    display: flex;
    align-items: baseline;
    gap: 5px;
    font-variant-numeric: tabular-nums;
}

.nv-dbil-pcard__price strong {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -0.03em;
    color: var(--nv-ink);
}

.nv-dbil-pcard__price span {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dbil-pcard__tag {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.45;
    color: var(--nv-muted);
    min-height: 36px;
}

.nv-dbil-pcard__specs {
    display: grid;
    grid-template-columns: 1fr;
    gap: 7px;
    padding: 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
}

.nv-dbil-pcard__spec {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.nv-dbil-pcard__spec span {
    color: var(--nv-muted);
}

.nv-dbil-pcard__spec strong {
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    text-align: right;
}

.nv-dbil-pcard__list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
    flex: 1;
}

.nv-dbil-pcard__list li {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.4;
}

.nv-dbil-pcard__list svg {
    flex: 0 0 14px;
    margin-top: 2px;
    color: var(--nv-good);
}

.nv-dbil-pcard__cta {
    width: 100%;
    height: 38px;
    margin-top: 4px;
}

/* ---------- Tab 3: Invoices Table ---------- */
.nv-dbil-head-copy h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dbil-head-copy p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dbil-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    flex-wrap: nowrap;
}

.nv-dbil-mono {
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    white-space: nowrap;
}

.nv-dbil-num {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dbil-num--bold {
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dbil-muted {
    font-size: 12.5px;
    color: var(--nv-muted);
    white-space: nowrap;
}

.nv-dbil-method-cell {
    display: flex;
    flex-direction: column;
    gap: 2px;
    font-size: 12.5px;
}

.nv-dbil-method-cell strong {
    color: var(--nv-ink);
    font-weight: 600;
}

.nv-dbil-method-cell small {
    font-family: var(--nv-mono);
    font-size: 11px;
    color: var(--nv-muted);
}

/* ---------- Modals ---------- */
.nv-dbil-modal-box {
    max-width: 490px;
    padding: 0;
    border: 1px solid var(--nv-line);
}

.nv-dbil-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 20px 22px 14px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-dbil-modal-head h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dbil-modal-head p {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dbil-modal-close {
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}

.nv-dbil-modal-close:hover {
    background: var(--nv-well);
    color: var(--nv-ink);
}

.nv-dbil-modal-body {
    padding: 18px 22px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.nv-dbil-inv-card {
    padding: 14px 16px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.nv-dbil-inv-card strong {
    display: block;
    font-size: 14px;
    color: var(--nv-ink);
}

.nv-dbil-inv-card span {
    display: block;
    margin-top: 2px;
    font-size: 12px;
    color: var(--nv-muted);
}

.nv-dbil-inv-card__amt {
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.nv-dbil-presets {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dbil-preset-btn {
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font: 600 12px/1 var(--nv-font);
    font-variant-numeric: tabular-nums;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

.nv-dbil-preset-btn:hover {
    border-color: var(--nv-accent);
    color: var(--nv-ink);
}

.nv-dbil-breakdown {
    padding: 13px 15px;
    border-radius: 13px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.nv-dbil-breakdown__row {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    font-size: 13px;
}

.nv-dbil-breakdown__row span {
    color: var(--nv-muted);
}

.nv-dbil-breakdown__row strong {
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
    text-align: right;
}

.nv-dbil-breakdown__row.is-debit strong {
    font-size: 15px;
}

.nv-dbil-breakdown__row.is-short strong {
    color: var(--nv-bad);
}

.nv-dbil-warn-box {
    display: none;
    align-items: flex-start;
    gap: 9px;
    padding: 11px 13px;
    border-radius: 12px;
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.45;
}

.nv-dbil-warn-box.is-visible {
    display: flex;
}

.nv-dbil-warn-box svg {
    flex: 0 0 16px;
    margin-top: 1px;
}

.nv-dbil-proforma-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.nv-dbil-proforma-note {
    padding: 11px 13px;
    border-radius: 11px;
    background: var(--nv-warn-soft);
    color: var(--nv-warn);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.45;
}

.nv-dbil-modal-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 22px 20px;
    border-top: 1px solid var(--nv-line);
    flex-wrap: wrap;
}

/* ---------- Responsive ---------- */
@media (max-width: 1220px) {
    .nv-dbil-plan-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 1020px) {
    .nv-dbil-bento {
        grid-template-columns: minmax(0, 1fr);
    }

    .nv-dbil-plan__metrics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 680px) {
    .nv-dbil-plan-grid,
    .nv-dbil-plan__metrics,
    .nv-dbil-suff-stats,
    .nv-dbil-autopay__grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .nv-dbil-actions {
        flex-wrap: wrap;
        justify-content: flex-start;
    }
}
</style>

<div class="nv-dbil" id="nv-dbil-root">
    <!-- 3 Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Developer billing sections" id="nv-dbil-tabs">
        <button
            type="button"
            role="tab"
            id="nv-dbil-tab-overview"
            aria-controls="nv-dbil-panel-overview"
            aria-selected="<?= $dbilActiveTab === 'overview' ? 'true' : 'false' ?>"
            data-dbil-tab="overview"
        >
            Overview &amp; API wallet
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dbil-tab-plans"
            aria-controls="nv-dbil-panel-plans"
            aria-selected="<?= $dbilActiveTab === 'plans' ? 'true' : 'false' ?>"
            data-dbil-tab="plans"
        >
            Developer plans
            <span class="nv-tabs__badge" id="nv-dbil-badge-plans"><?= count($dbilPlans) ?></span>
        </button>
        <button
            type="button"
            role="tab"
            id="nv-dbil-tab-invoices"
            aria-controls="nv-dbil-panel-invoices"
            aria-selected="<?= $dbilActiveTab === 'invoices' ? 'true' : 'false' ?>"
            data-dbil-tab="invoices"
        >
            Invoices &amp; settlements
            <span class="nv-tabs__badge<?= $dbilDueCount > 0 ? ' is-warn' : '' ?>" id="nv-dbil-badge-invoices">
                <?= $dbilDueCount > 0 ? ($dbilDueCount . ' due') : count($dbilInvoices) ?>
            </span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- ================================================================
         TAB 1: OVERVIEW & API WALLET
         ================================================================ -->
    <section
        class="nv-dbil-panel"
        role="tabpanel"
        id="nv-dbil-panel-overview"
        aria-labelledby="nv-dbil-tab-overview"
        <?= $dbilActiveTab !== 'overview' ? 'hidden' : '' ?>
    >
        <!-- Row 1 Bento: Single-Focus NGN API Wallet + Sufficiency & Auto-Deduct -->
        <div class="nv-dbil-bento">
            <section class="nv-card nv-dbil-wallet" id="nv-dbil-wallet-card" aria-label="NGN API Wallet">
                <div class="nv-dbil-wallet__top">
                    <span class="nv-dbil-wallet__eyebrow">Primary API Wallet · Nigeria (NGN)</span>
                    <span class="nv-pill is-good">Active</span>
                </div>

                <div class="nv-dbil-wallet__balance">
                    <span class="nv-dbil-wallet__balance-label">Available balance</span>
                    <strong class="nv-dbil-wallet__amount" id="nv-dbil-home-avail"><?= $dbilE(nv_fmt_money($dbilHomeAvail, 'NGN')) ?></strong>
                </div>

                <div class="nv-dbil-wallet__stats">
                    <div class="nv-dbil-wallet__stat">
                        <span>Reserved (pending orders)</span>
                        <strong id="nv-dbil-home-reserved"><?= $dbilE(nv_fmt_money($dbilHomeReserved, 'NGN')) ?></strong>
                    </div>
                    <div class="nv-dbil-wallet__stat">
                        <span>USD equivalent</span>
                        <strong id="nv-dbil-home-usd"><?= $dbilE(nv_fmt_usd($homeUsdEq)) ?></strong>
                    </div>
                </div>

                <p class="nv-dbil-wallet__helper">
                    Live API orders and monthly developer plan fees debit directly from your NGN wallet.
                </p>

                <button type="button" class="nv-dbil-btn-primary nv-dbil-wallet__cta" id="nv-dbil-open-topup">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Fund NGN wallet</span>
                </button>
            </section>

            <div class="nv-card nv-dbil-suff-card" aria-label="NGN wallet sufficiency and auto-pay settings">
                <div class="nv-dbil-suff-top">
                    <div class="nv-dbil-suff-head">
                        <h3>NGN wallet sufficiency &amp; auto-deduct</h3>
                        <p>Keep your NGN API wallet funded to prevent interrupted orders, webhooks, or monthly renewals.</p>
                    </div>
                    <span class="nv-pill <?= $dbilIsSufficient ? 'is-good' : 'is-warn' ?>" id="nv-dbil-suff-pill">
                        <?= $dbilIsSufficient ? 'Sufficient' : 'Top up recommended' ?>
                    </span>
                </div>

                <!-- Live NGN Balance Sufficiency Banner -->
                <div class="nv-dbil-suff-banner <?= $dbilIsSufficient ? 'is-good' : 'is-warn' ?>" id="nv-dbil-suff-banner">
                    <div class="nv-dbil-suff-banner__row">
                        <span class="nv-dbil-suff-banner__msg" id="nv-dbil-suff-msg">
                            <?php if ($dbilIsSufficient): ?>
                                Your NGN balance covers upcoming due invoices plus 7-day estimated API spend (about <?= $dbilRunwayDays ?> days runway).
                            <?php else: ?>
                                Short by <?= $dbilE(nv_fmt_money(abs($dbilCushionNgn), 'NGN')) ?> to cover due invoices and 7-day estimated API spend.
                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="nv-dbil-suff-stats">
                        <div class="nv-dbil-suff-stat">
                            <span>Available (NGN)</span>
                            <strong id="nv-dbil-suff-avail"><?= $dbilE(nv_fmt_money($dbilHomeAvail, 'NGN')) ?></strong>
                        </div>
                        <div class="nv-dbil-suff-stat">
                            <span>Due + 7d est. spend</span>
                            <strong id="nv-dbil-suff-req"><?= $dbilE(nv_fmt_money($dbilRequiredNgn, 'NGN')) ?></strong>
                        </div>
                        <div class="nv-dbil-suff-stat">
                            <span id="nv-dbil-suff-diff-label"><?= $dbilIsSufficient ? 'Surplus cushion' : 'Recommended top-up' ?></span>
                            <strong class="<?= $dbilIsSufficient ? 'is-good' : 'is-warn' ?>" id="nv-dbil-suff-diff"><?= $dbilE(nv_fmt_money(abs($dbilCushionNgn), 'NGN')) ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Automated Deduction Form -->
                <form class="nv-dbil-autopay" id="nv-dbil-autopay-form" novalidate>
                    <div class="nv-dbil-autopay__head">
                        <h4>Automated deduction (Auto-Pay)</h4>
                        <span class="nv-pill <?= $dbilPrefs['auto_deduct'] ? 'is-good' : '' ?>" id="nv-dbil-autopay-badge">
                            <?= $dbilPrefs['auto_deduct'] ? 'Auto-pay: NGN' : 'Manual payment' ?>
                        </span>
                    </div>

                    <label class="nv-dbil-switch" for="nv-dbil-autopay-toggle">
                        <input type="checkbox" id="nv-dbil-autopay-toggle" <?= $dbilPrefs['auto_deduct'] ? 'checked' : '' ?>>
                        <span>Auto-deduct invoices from NGN wallet on due date</span>
                    </label>

                    <div class="nv-dbil-autopay__grid">
                        <div class="nv-dbil-field">
                            <label for="nv-dbil-low-threshold">Low-balance alert threshold (NGN)</label>
                            <input
                                type="number"
                                id="nv-dbil-low-threshold"
                                min="0"
                                step="1000"
                                value="<?= $dbilE((string) ((int) round($dbilLowThresholdNgn))) ?>"
                            >
                            <span class="nv-dbil-field__hint" id="nv-dbil-threshold-hint">
                                Alert when NGN balance drops below <?= $dbilE(nv_fmt_money($dbilLowThresholdNgn, 'NGN')) ?> (approx. <?= $dbilE(nv_fmt_usd($dbilPrefs['low_balance_usd'])) ?>)
                            </span>
                        </div>
                    </div>

                    <div class="nv-dbil-autopay__foot">
                        <span class="nv-dbil-autopay__note" id="nv-dbil-autopay-note">
                            <?php if ($dbilPrefs['auto_deduct']): ?>
                                Next scheduled renewal on <?= $dbilE($dbilPrefs['next_billing_date']) ?> via NGN wallet.
                            <?php else: ?>
                                Invoices will remain open until you pay them manually under Invoices &amp; settlements.
                            <?php endif; ?>
                        </span>
                        <button type="submit" class="nv-dbil-btn-ghost" id="nv-dbil-autopay-save">
                            Save auto-pay settings
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Row 2: Active Subscription Plan & Quota Card -->
        <section class="nv-card nv-dbil-plan" aria-label="Active subscription plan and quota">
            <div class="nv-dbil-plan__top">
                <div class="nv-dbil-plan__heading">
                    <div class="nv-dbil-plan__eyebrow">
                        <span class="nv-pill is-good">Active plan</span>
                        <span class="nv-pill <?= $dbilDueCount > 0 ? 'is-warn' : 'is-good' ?>" id="nv-dbil-due-pill">
                            <?= $dbilDueCount > 0 ? ($dbilDueCount . ' invoice due') : 'All invoices settled' ?>
                        </span>
                    </div>
                    <h2 class="nv-dbil-plan__title" id="nv-dbil-active-plan-name"><?= $dbilE($dbilPlanName) ?></h2>
                    <p class="nv-dbil-plan__sub" id="nv-dbil-active-plan-sub">
                        Monthly API billing for <?= $dbilE($dbilOrg) ?>. Base fee covers <?= $dbilE(number_format($dbilPlanQuota)) ?> requests per cycle.
                    </p>
                </div>

                <div class="nv-dbil-plan__actions">
                    <button type="button" class="nv-dbil-btn-ghost" id="nv-dbil-goto-invoices" <?= $dbilDueCount === 0 ? 'hidden' : '' ?>>
                        Pay due invoice
                    </button>
                    <button type="button" class="nv-dbil-btn-primary" id="nv-dbil-goto-plans">
                        Compare &amp; switch plans
                    </button>
                </div>
            </div>

            <div class="nv-dbil-plan__metrics">
                <div class="nv-dbil-metric">
                    <span class="nv-dbil-metric__label">Base fee</span>
                    <strong class="nv-dbil-metric__val" id="nv-dbil-active-plan-fee"><?= $dbilE(nv_fmt_local($dbilPlanPrice)) ?>/mo</strong>
                    <span class="nv-dbil-metric__note" id="nv-dbil-active-plan-rpm"><?= $dbilE(number_format($dbilPlanRpm)) ?> req/min limit</span>
                </div>
                <div class="nv-dbil-metric">
                    <span class="nv-dbil-metric__label">Overage rate</span>
                    <strong class="nv-dbil-metric__val" id="nv-dbil-active-plan-overage"><?= $dbilE(nv_fmt_local($dbilPlanOverage)) ?></strong>
                    <span class="nv-dbil-metric__note">Per 1,000 requests over quota</span>
                </div>
                <div class="nv-dbil-metric">
                    <span class="nv-dbil-metric__label">Next billing date</span>
                    <strong class="nv-dbil-metric__val" id="nv-dbil-next-billing"><?= $dbilE($dbilPrefs['next_billing_date']) ?></strong>
                    <span class="nv-dbil-metric__note" id="nv-dbil-active-plan-sla"><?= $dbilE((string) ($dbilActivePlan['sla'] ?? '99.9% uptime SLA')) ?></span>
                </div>
                <div class="nv-dbil-metric">
                    <span class="nv-dbil-metric__label">Balance due</span>
                    <strong class="nv-dbil-metric__val" id="nv-dbil-due-total"><?= $dbilE(nv_fmt_local($dbilDueUsd)) ?></strong>
                    <span class="nv-dbil-metric__note" id="nv-dbil-due-note">
                        <?= $dbilDueCount > 0 ? ($dbilDueCount . ' open usage invoice' . ($dbilDueCount > 1 ? 's' : '')) : 'No unpaid invoices' ?>
                    </span>
                </div>
            </div>

            <div class="nv-dbil-quota">
                <div class="nv-dbil-quota__top">
                    <strong id="nv-dbil-quota-title">Monthly request quota: <?= $dbilE(number_format($dbilUsed)) ?> / <?= $dbilE(number_format($dbilPlanQuota)) ?> (<?= $dbilE((string) $dbilRawPct) ?>%)</strong>
                    <span id="nv-dbil-quota-rem">
                        <?php if ($dbilOverBy > 0): ?>
                            <?= $dbilE(number_format($dbilOverBy)) ?> requests in overage
                        <?php else: ?>
                            <?= $dbilE(number_format($dbilRemaining)) ?> requests remaining
                        <?php endif; ?>
                    </span>
                </div>
                <div class="nv-meter" id="nv-dbil-quota-meter" role="progressbar" aria-label="Monthly API quota usage" aria-valuemin="0" aria-valuemax="<?= $dbilPlanQuota ?>" aria-valuenow="<?= $dbilUsed ?>">
                    <i class="<?= $dbilE($dbilMeterTone) ?>" id="nv-dbil-quota-bar" style="width:<?= $dbilUsedPct ?>%"></i>
                </div>
            </div>
        </section>
    </section>

    <!-- ================================================================
         TAB 2: DEVELOPER PLANS
         ================================================================ -->
    <section
        class="nv-dbil-panel"
        role="tabpanel"
        id="nv-dbil-panel-plans"
        aria-labelledby="nv-dbil-tab-plans"
        <?= $dbilActiveTab !== 'plans' ? 'hidden' : '' ?>
    >
        <div class="nv-card nv-dbil-plans-intro">
            <div>
                <h3>Developer API plans</h3>
                <p>Compare throughput, included monthly requests, overage pricing, webhook retries, and uptime SLAs. Upgrades apply immediately.</p>
            </div>
            <span class="nv-pill is-good" id="nv-dbil-plans-cur-pill">Current: <?= $dbilE($dbilPlanName) ?></span>
        </div>

        <div class="nv-dbil-plan-grid" id="nv-dbil-plan-grid">
            <?php foreach ($dbilPlans as $p):
                $pId      = (string) ($p['id'] ?? '');
                $pName    = (string) ($p['name'] ?? '');
                $pPrice   = (float) ($p['price_usd'] ?? 0.0);
                $pRpm     = (int) ($p['rpm'] ?? 0);
                $pQuota   = (int) ($p['monthly_quota'] ?? 0);
                $pOver    = (float) ($p['overage_per_1k'] ?? 0.0);
                $pRetries = (string) ($p['webhook_retries'] ?? '');
                $pSla     = (string) ($p['sla'] ?? '');
                $pTag     = (string) ($p['tagline'] ?? '');
                $pFeats   = is_array($p['features'] ?? null) ? $p['features'] : [];
                $isCur    = ($pId === (string) ($dbilActivePlan['id'] ?? ''));
                $isUp     = $pPrice > $dbilPlanPrice;
                $btnLabel = $isCur ? 'Current plan' : ($isUp ? ('Upgrade to ' . $pName) : ('Switch to ' . $pName));
            ?>
            <article class="nv-dbil-pcard<?= $isCur ? ' is-current' : '' ?>" data-plan-card="<?= $dbilE($pId) ?>">
                <div class="nv-dbil-pcard__head">
                    <h4 class="nv-dbil-pcard__name"><?= $dbilE($pName) ?></h4>
                    <?php if ($isCur): ?>
                        <span class="nv-pill is-good">Current</span>
                    <?php endif; ?>
                </div>

                <div class="nv-dbil-pcard__price">
                    <strong><?= $dbilE(nv_fmt_local($pPrice)) ?></strong>
                    <span><?= $pPrice <= 0 ? '/mo (free)' : '/ month' ?></span>
                </div>

                <p class="nv-dbil-pcard__tag"><?= $dbilE($pTag) ?></p>

                <div class="nv-dbil-pcard__specs">
                    <div class="nv-dbil-pcard__spec">
                        <span>Rate limit</span>
                        <strong><?= $dbilE(number_format($pRpm)) ?> req/min</strong>
                    </div>
                    <div class="nv-dbil-pcard__spec">
                        <span>Monthly quota</span>
                        <strong><?= $dbilE(number_format($pQuota)) ?> req</strong>
                    </div>
                    <div class="nv-dbil-pcard__spec">
                        <span>Overage / 1k</span>
                        <strong><?= $pOver > 0 ? $dbilE(nv_fmt_local($pOver)) : 'Hard cap' ?></strong>
                    </div>
                    <div class="nv-dbil-pcard__spec">
                        <span>Webhook retries</span>
                        <strong><?= $dbilE($pRetries) ?></strong>
                    </div>
                    <div class="nv-dbil-pcard__spec">
                        <span>Uptime SLA</span>
                        <strong><?= $dbilE($pSla) ?></strong>
                    </div>
                </div>

                <ul class="nv-dbil-pcard__list">
                    <?php foreach ($pFeats as $feat): ?>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                        <span><?= $dbilE($feat) ?></span>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <button
                    type="button"
                    class="<?= $isCur ? 'nv-dbil-btn-ghost' : ($isUp ? 'nv-dbil-btn-primary' : 'nv-dbil-btn-ghost') ?> nv-dbil-pcard__cta"
                    data-plan-select="<?= $dbilE($pId) ?>"
                    <?= $isCur ? 'disabled' : '' ?>
                >
                    <?= $dbilE($btnLabel) ?>
                </button>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ================================================================
         TAB 3: INVOICES & SETTLEMENTS
         ================================================================ -->
    <section
        class="nv-dbil-panel"
        role="tabpanel"
        id="nv-dbil-panel-invoices"
        aria-labelledby="nv-dbil-tab-invoices"
        <?= $dbilActiveTab !== 'invoices' ? 'hidden' : '' ?>
    >
        <section class="nv-card nv-card--flush" aria-label="Usage invoices and settlements">
            <div class="nv-tablehead">
                <div class="nv-dbil-head-copy">
                    <h3>Invoices &amp; settlements</h3>
                    <p>Unpaid invoices can be previewed as proforma statements or settled immediately from any funded wallet. Paid invoices unlock official receipts.</p>
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-dbil-btn-ghost" id="nv-dbil-export-csv">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        <span>Export CSV</span>
                    </button>
                </div>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-dbil-invoices-table">
                    <thead>
                        <tr>
                            <th>Invoice ID</th>
                            <th>Period</th>
                            <th>Requests</th>
                            <th>Plan fee</th>
                            <th>Overage</th>
                            <th>Total</th>
                            <th>Due date</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th style="text-align:right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="nv-dbil-invoices-body">
                        <?php foreach ($dbilInvoices as $inv):
                            $iId      = (string) ($inv['id'] ?? '');
                            $iPeriod  = (string) ($inv['period'] ?? '');
                            $iReq     = (int) ($inv['requests'] ?? 0);
                            $iPlanUsd = (float) ($inv['plan_usd'] ?? 0.0);
                            $iOverUsd = (float) ($inv['overage_usd'] ?? 0.0);
                            $iTotUsd  = (float) ($inv['usd'] ?? ($iPlanUsd + $iOverUsd));
                            $iDue     = (string) ($inv['due'] ?? '');
                            $iStatus  = (string) ($inv['status'] ?? 'Due');
                            $isPaid   = strcasecmp($iStatus, 'Paid') === 0;
                            $iMethod  = (string) ($inv['method'] ?? '');
                            $iRef     = (string) ($inv['ref'] ?? '');
                        ?>
                        <tr data-inv-id="<?= $dbilE($iId) ?>">
                            <td data-label="Invoice ID"><span class="nv-dbil-mono"><?= $dbilE($iId) ?></span></td>
                            <td data-label="Period"><?= $dbilE($iPeriod) ?></td>
                            <td data-label="Requests"><span class="nv-dbil-num"><?= $dbilE(number_format($iReq)) ?></span></td>
                            <td data-label="Plan fee"><span class="nv-dbil-num"><?= $dbilE(nv_fmt_local($iPlanUsd)) ?></span></td>
                            <td data-label="Overage"><span class="nv-dbil-num"><?= $dbilE(nv_fmt_local($iOverUsd)) ?></span></td>
                            <td data-label="Total"><span class="nv-dbil-num--bold"><?= $dbilE(nv_fmt_local($iTotUsd)) ?></span></td>
                            <td data-label="Due date"><span class="nv-dbil-muted"><?= $dbilE($iDue) ?></span></td>
                            <td data-label="Method" data-inv-method="<?= $dbilE($iId) ?>">
                                <?php if ($isPaid): ?>
                                    <div class="nv-dbil-method-cell">
                                        <strong><?= $dbilE($iMethod !== '' ? $iMethod : 'Developer Wallet') ?></strong>
                                        <?php if ($iRef !== ''): ?>
                                            <small><?= $dbilE($iRef) ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="nv-dbil-muted">Awaiting payment</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill <?= $isPaid ? 'is-good' : 'is-warn' ?>" data-inv-status-pill="<?= $dbilE($iId) ?>">
                                    <?= $dbilE($isPaid ? 'Paid' : 'Due') ?>
                                </span>
                            </td>
                            <td data-label="Actions" style="text-align:right">
                                <div class="nv-dbil-actions" data-inv-actions="<?= $dbilE($iId) ?>">
                                    <?php if ($isPaid):
                                        $rcpJson = json_encode($dbilBuildReceiptPayload($inv), $dbilJsonFlags) ?: '{}';
                                    ?>
                                        <button
                                            type="button"
                                            class="nv-dbil-rcp-btn"
                                            data-rcp-raw="1"
                                            data-rcp-open="<?= $dbilE($rcpJson) ?>"
                                            data-inv-rcp="<?= $dbilE($iId) ?>"
                                        >
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/>
                                                <line x1="8" y1="8" x2="16" y2="8"/>
                                                <line x1="8" y1="12" x2="14" y2="12"/>
                                            </svg>
                                            <span>Receipt</span>
                                        </button>
                                    <?php else: ?>
                                        <button
                                            type="button"
                                            class="nv-dbil-btn-ghost nv-dbil-btn-ghost--sm"
                                            data-dbil-view-id="<?= $dbilE($iId) ?>"
                                        >
                                            View invoice
                                        </button>
                                        <button
                                            type="button"
                                            class="nv-dbil-btn-primary nv-dbil-btn-primary--sm"
                                            data-dbil-pay-id="<?= $dbilE($iId) ?>"
                                        >
                                            Pay now
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</div>

<!-- ====================================================================
     MODAL 1: FUND NGN API WALLET (#nv-dbil-topup-modal)
     ==================================================================== -->
<div class="nv-qmodal" id="nv-dbil-topup-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dbil-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dbil-topup-title">
        <div class="nv-dbil-modal-head">
            <div>
                <h3 id="nv-dbil-topup-title">Fund NGN API wallet</h3>
                <p>Add Nigerian Naira (NGN) liquidity to cover live API orders, overages, and monthly developer plan renewals.</p>
            </div>
            <button type="button" class="nv-dbil-modal-close" data-dbil-close="nv-dbil-topup-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <form id="nv-dbil-topup-form" novalidate>
            <div class="nv-dbil-modal-body">
                <div class="nv-dbil-field">
                    <label for="nv-dbil-topup-amount" id="nv-dbil-topup-amount-label">Amount (NGN)</label>
                    <input type="number" id="nv-dbil-topup-amount" min="1000" step="1000" placeholder="Enter NGN amount" required>
                    <div class="nv-dbil-presets" id="nv-dbil-topup-presets"></div>
                </div>

                <div class="nv-dbil-field">
                    <label for="nv-dbil-topup-rail">Payment rail</label>
                    <select id="nv-dbil-topup-rail">
                        <option value="bank_transfer">Bank transfer / Dedicated NGN virtual account</option>
                        <option value="paystack">Paystack checkout (Instant NGN)</option>
                        <option value="card">Naira debit card (Verve / Mastercard / Visa)</option>
                    </select>
                </div>

                <div class="nv-dbil-breakdown">
                    <div class="nv-dbil-breakdown__row is-debit">
                        <span>Credit to NGN wallet</span>
                        <strong id="nv-dbil-topup-credit"></strong>
                    </div>
                    <div class="nv-dbil-breakdown__row">
                        <span>USD equivalent</span>
                        <strong id="nv-dbil-topup-usd-eq"></strong>
                    </div>
                    <div class="nv-dbil-breakdown__row">
                        <span>New NGN balance</span>
                        <strong id="nv-dbil-topup-new-bal"></strong>
                    </div>
                </div>

                <div class="nv-dbil-warn-box" id="nv-dbil-topup-warn" role="alert">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                    <span id="nv-dbil-topup-warn-text"></span>
                </div>
            </div>

            <div class="nv-dbil-modal-foot">
                <button type="button" class="nv-dbil-btn-ghost" data-dbil-close="nv-dbil-topup-modal" style="height:38px;padding:0 16px">Cancel</button>
                <button type="submit" class="nv-dbil-btn-primary" id="nv-dbil-topup-confirm" style="height:38px;padding:0 18px;font-size:13px">Fund NGN wallet</button>
            </div>
        </form>
    </div>
</div>

<!-- ====================================================================
     MODAL 2: CHANGE PLAN (#nv-dbil-plan-modal)
     ==================================================================== -->
<div class="nv-qmodal" id="nv-dbil-plan-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dbil-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dbil-plan-modal-title">
        <div class="nv-dbil-modal-head">
            <div>
                <h3 id="nv-dbil-plan-modal-title">Change subscription plan</h3>
                <p id="nv-dbil-plan-modal-sub">Review rate limit, quota, and billing impact before confirming.</p>
            </div>
            <button type="button" class="nv-dbil-modal-close" data-dbil-close="nv-dbil-plan-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="nv-dbil-modal-body">
            <div class="nv-dbil-inv-card">
                <div>
                    <strong id="nv-dbil-pm-transition"></strong>
                    <span id="nv-dbil-pm-specs"></span>
                </div>
                <div class="nv-dbil-inv-card__amt" id="nv-dbil-pm-price"></div>
            </div>

            <div class="nv-dbil-field" id="nv-dbil-pm-wallet-wrap">
                <label for="nv-dbil-pm-wallet">Pay from wallet</label>
                <select id="nv-dbil-pm-wallet"></select>
            </div>

            <div class="nv-dbil-breakdown">
                <div class="nv-dbil-breakdown__row">
                    <span>Current plan fee</span>
                    <strong id="nv-dbil-pm-cur-fee"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>New plan fee</span>
                    <strong id="nv-dbil-pm-new-fee"></strong>
                </div>
                <div class="nv-dbil-breakdown__row is-debit">
                    <span id="nv-dbil-pm-due-label">Upgrade difference due today</span>
                    <strong id="nv-dbil-pm-due"></strong>
                </div>
                <div class="nv-dbil-breakdown__row" id="nv-dbil-pm-bal-row">
                    <span>Available wallet balance</span>
                    <strong id="nv-dbil-pm-bal"></strong>
                </div>
                <div class="nv-dbil-breakdown__row" id="nv-dbil-pm-after-row">
                    <span id="nv-dbil-pm-after-label">Balance after switch</span>
                    <strong id="nv-dbil-pm-after"></strong>
                </div>
            </div>

            <div class="nv-dbil-warn-box" id="nv-dbil-pm-warn" role="alert">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span id="nv-dbil-pm-warn-text"></span>
            </div>
        </div>

        <div class="nv-dbil-modal-foot">
            <button type="button" class="nv-dbil-btn-ghost" data-dbil-close="nv-dbil-plan-modal" style="height:38px;padding:0 16px">Cancel</button>
            <button type="button" class="nv-dbil-btn-primary" id="nv-dbil-pm-confirm" style="height:38px;padding:0 18px;font-size:13px">Confirm plan change</button>
        </div>
    </div>
</div>

<!-- ====================================================================
     MODAL 3: PAY DUE INVOICE (#nv-dbil-pay-modal)
     ==================================================================== -->
<div class="nv-qmodal" id="nv-dbil-pay-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dbil-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dbil-pay-title">
        <div class="nv-dbil-modal-head">
            <div>
                <h3 id="nv-dbil-pay-title">Pay usage invoice</h3>
                <p>Select a funded wallet to settle this API billing statement immediately.</p>
            </div>
            <button type="button" class="nv-dbil-modal-close" data-dbil-close="nv-dbil-pay-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="nv-dbil-modal-body">
            <div class="nv-dbil-inv-card">
                <div>
                    <strong id="nv-dbil-pay-inv-id"></strong>
                    <span id="nv-dbil-pay-inv-meta"></span>
                </div>
                <div class="nv-dbil-inv-card__amt" id="nv-dbil-pay-inv-local"></div>
            </div>

            <div class="nv-dbil-field">
                <label for="nv-dbil-wallet-select">Pay from wallet</label>
                <select id="nv-dbil-wallet-select"></select>
            </div>

            <div class="nv-dbil-breakdown">
                <div class="nv-dbil-breakdown__row is-debit">
                    <span>Native wallet debit</span>
                    <strong id="nv-dbil-pay-debit"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>Available wallet balance</span>
                    <strong id="nv-dbil-pay-balance"></strong>
                </div>
                <div class="nv-dbil-breakdown__row" id="nv-dbil-pay-after-row">
                    <span id="nv-dbil-pay-after-label">Balance after payment</span>
                    <strong id="nv-dbil-pay-after"></strong>
                </div>
            </div>

            <div class="nv-dbil-warn-box" id="nv-dbil-pay-warn" role="alert">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <span id="nv-dbil-pay-warn-text"></span>
            </div>
        </div>

        <div class="nv-dbil-modal-foot">
            <button type="button" class="nv-dbil-btn-ghost" data-dbil-close="nv-dbil-pay-modal" style="height:38px;padding:0 16px">Cancel</button>
            <button type="button" class="nv-dbil-btn-primary" id="nv-dbil-pay-confirm" style="height:38px;padding:0 18px;font-size:13px">Confirm payment</button>
        </div>
    </div>
</div>

<!-- ====================================================================
     MODAL 4: UNPAID INVOICE PROFORMA (#nv-dbil-proforma-modal)
     ==================================================================== -->
<div class="nv-qmodal" id="nv-dbil-proforma-modal" aria-hidden="true">
    <div class="nv-qmodal__box nv-dbil-modal-box" role="dialog" aria-modal="true" aria-labelledby="nv-dbil-pf-title">
        <div class="nv-dbil-modal-head">
            <div>
                <span class="nv-dbil-proforma-badge">UNPAID INVOICE</span>
                <h3 id="nv-dbil-pf-title">Invoice statement</h3>
                <p id="nv-dbil-pf-sub"></p>
            </div>
            <button type="button" class="nv-dbil-modal-close" data-dbil-close="nv-dbil-proforma-modal" aria-label="Close modal">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="nv-dbil-modal-body">
            <div class="nv-dbil-inv-card">
                <div>
                    <strong id="nv-dbil-pf-id"></strong>
                    <span id="nv-dbil-pf-billed"></span>
                </div>
                <div class="nv-dbil-inv-card__amt" id="nv-dbil-pf-total-top"></div>
            </div>

            <div class="nv-dbil-breakdown">
                <div class="nv-dbil-breakdown__row">
                    <span>Billing period</span>
                    <strong id="nv-dbil-pf-period"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>Due date</span>
                    <strong id="nv-dbil-pf-due"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>Total API requests</span>
                    <strong id="nv-dbil-pf-reqs"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>Base subscription fee</span>
                    <strong id="nv-dbil-pf-plan"></strong>
                </div>
                <div class="nv-dbil-breakdown__row">
                    <span>Usage overage</span>
                    <strong id="nv-dbil-pf-over"></strong>
                </div>
                <div class="nv-dbil-breakdown__row is-debit">
                    <span>Amount due</span>
                    <strong id="nv-dbil-pf-total"></strong>
                </div>
            </div>

            <div class="nv-dbil-proforma-note">
                This is an unpaid statement, not a payment receipt. An official receipt becomes available immediately after settlement.
            </div>
        </div>

        <div class="nv-dbil-modal-foot">
            <button type="button" class="nv-dbil-btn-ghost" data-dbil-close="nv-dbil-proforma-modal" style="height:38px;padding:0 16px">Close</button>
            <button type="button" class="nv-dbil-btn-primary" id="nv-dbil-pf-pay-btn" style="height:38px;padding:0 18px;font-size:13px">Pay this invoice now</button>
        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const state = <?= $dbilStateJson ?>;
    const ALLOWED_TABS = new Set(['overview', 'plans', 'invoices']);
    let activeInvoiceId = null;
    let proformaInvoiceId = null;
    let pendingPlanId = null;

    const $ = (id) => document.getElementById(id);

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function roundTo(val, dec) {
        const f = Math.pow(10, dec);
        return Math.round(Number(val || 0) * f) / f;
    }

    function getWallet(code) {
        const c = String(code || '').toUpperCase();
        return state.wallets.find((w) => String(w.code || '').toUpperCase() === c) || state.homeWallet || state.wallets[0] || null;
    }

    function getHomeWallet() {
        const code = String((state.homeWallet && state.homeWallet.code) || state.defaultWallet || 'NGN').toUpperCase();
        const match = state.wallets.find((w) => String(w.code || '').toUpperCase() === code);
        if (match) return match;
        if (state.homeWallet) return state.homeWallet;
        return { code: 'NGN', name: 'Nigerian Naira', symbol: '\u20A6', amount: 854000, pending: 0, reserved: 50000, rate: 1520, decimals: 0 };
    }

    const usdFormatter = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    function fmtUsd(usd) {
        return usdFormatter.format(Number(usd || 0));
    }

    function getActivePlan() {
        return state.plans.find((p) => Boolean(p.current)) || state.plans[0] || {
            id: 'growth', name: 'Growth API', price_usd: 49, rpm: 600, monthly_quota: 250000, overage_per_1k: 0.45, sla: '99.9% uptime SLA',
        };
    }

    function fmtLocal(usd) {
        const m = state.displayCur || { code: 'USD', symbol: '', rate: 1, decimals: 2 };
        const dec = Number.isFinite(Number(m.decimals)) ? Number(m.decimals) : 2;
        const val = Number(usd || 0) * Number(m.rate || 1);
        return String(m.symbol || '') + val.toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function fmtNative(amount, code, spaceAfterSymbol) {
        const w = getWallet(code);
        const rawSym = w ? String(w.symbol || '') : '';
        const sym = (spaceAfterSymbol && rawSym && !rawSym.endsWith(' ')) ? (rawSym.trim() + ' ') : rawSym;
        const dec = w && Number.isFinite(Number(w.decimals)) ? Number(w.decimals) : 2;
        const val = Number(amount || 0);
        return sym + val.toLocaleString(undefined, {
            minimumFractionDigits: dec,
            maximumFractionDigits: dec,
        });
    }

    function usdToNative(usd, wallet) {
        if (!wallet) return 0;
        const dec = Number.isFinite(Number(wallet.decimals)) ? Number(wallet.decimals) : 2;
        return roundTo(Number(usd || 0) * Number(wallet.rate || 1), dec);
    }

    function nativeToUsd(amount, wallet) {
        if (!wallet) return 0;
        const rate = Number(wallet.rate || 1);
        return rate > 0 ? roundTo(Number(amount || 0) / rate, 2) : 0;
    }

    function toast(msg, tone) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg, tone);
        }
    }

    async function apiCall(routeKey, payload) {
        if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
            return window.nvDevApi.dispatch(routeKey, payload);
        }
        return { ok: true, mode: 'preview', routeKey, payload };
    }

    function nowStampLabel() {
        const d = new Date();
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        let h = d.getHours();
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        const m = String(d.getMinutes()).padStart(2, '0');
        return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' · ' + h + ':' + m + ' ' + ampm;
    }

    function populateWalletDropdown(selectEl, selectedCode) {
        if (!selectEl) return;
        const chosen = String(selectedCode || state.defaultWallet || 'NGN').toUpperCase();
        selectEl.innerHTML = state.wallets.map((w) => {
            const code = String(w.code || '').toUpperCase();
            const label = code + ' - ' + String(w.name || code) + ' (' + fmtNative(w.amount, code) + ')';
            return '<option value="' + esc(code) + '"' + (code === chosen ? ' selected' : '') + '>' + esc(label) + '</option>';
        }).join('');
    }

    /* ---------------- Live Sync for Single-Focus NGN API Wallet Card ---------------- */
    function syncHomeWalletCard() {
        const hw = getHomeWallet();
        if (!hw) return;
        const availEl = $('nv-dbil-home-avail');
        const resEl = $('nv-dbil-home-reserved');
        const usdEl = $('nv-dbil-home-usd');
        if (availEl) availEl.textContent = fmtNative(hw.amount, hw.code);
        if (resEl) resEl.textContent = fmtNative(hw.reserved || 0, hw.code);
        if (usdEl) usdEl.textContent = fmtUsd(nativeToUsd(hw.amount, hw));
    }

    /* ---------------- Tabs & URL Sync ---------------- */
    const tabBar = $('nv-dbil-tabs');
    const tabButtons = tabBar ? Array.from(tabBar.querySelectorAll('[data-dbil-tab]')) : [];
    const tabLine = tabBar ? tabBar.querySelector('.nv-tabs__line') : null;
    const panels = {
        overview: $('nv-dbil-panel-overview'),
        plans: $('nv-dbil-panel-plans'),
        invoices: $('nv-dbil-panel-invoices'),
    };

    function placeTabLine() {
        if (!tabBar || !tabLine) return;
        const activeBtn = tabButtons.find((b) => b.dataset.dbilTab === state.activeTab) || tabButtons[0];
        if (!activeBtn) return;
        const br = tabBar.getBoundingClientRect();
        const er = activeBtn.getBoundingClientRect();
        tabLine.style.width = er.width + 'px';
        tabLine.style.transform = 'translate3d(' + (er.left - br.left + tabBar.scrollLeft) + 'px, 0, 0)';
        tabLine.style.opacity = '1';
    }

    function activateTab(tabName, syncUrl) {
        if (!ALLOWED_TABS.has(tabName)) tabName = 'overview';
        state.activeTab = tabName;

        tabButtons.forEach((btn) => {
            const on = btn.dataset.dbilTab === tabName;
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
            btn.setAttribute('tabindex', on ? '0' : '-1');
        });

        Object.keys(panels).forEach((key) => {
            if (panels[key]) panels[key].hidden = (key !== tabName);
        });

        if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabName);
                window.history.replaceState({}, '', url.pathname + url.search + url.hash);
            } catch (e) {}
        }

        requestAnimationFrame(placeTabLine);
    }

    tabButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => activateTab(btn.dataset.dbilTab, true));
        btn.addEventListener('keydown', (ev) => {
            if (ev.key !== 'ArrowRight' && ev.key !== 'ArrowLeft') return;
            ev.preventDefault();
            const dir = ev.key === 'ArrowRight' ? 1 : -1;
            const next = tabButtons[(idx + dir + tabButtons.length) % tabButtons.length];
            if (next) {
                next.focus();
                activateTab(next.dataset.dbilTab, true);
            }
        });
    });

    window.addEventListener('resize', placeTabLine);
    requestAnimationFrame(placeTabLine);

    const gotoPlansBtn = $('nv-dbil-goto-plans');
    if (gotoPlansBtn) gotoPlansBtn.addEventListener('click', () => activateTab('plans', true));

    const gotoInvoicesBtn = $('nv-dbil-goto-invoices');
    if (gotoInvoicesBtn) gotoInvoicesBtn.addEventListener('click', () => activateTab('invoices', true));

    /* ---------------- Live Overview & NGN Sufficiency Sync ---------------- */
    function syncAllMetrics() {
        const hw = getHomeWallet();
        const homeCode = hw ? hw.code : 'NGN';
        const homeDec = hw && Number.isFinite(Number(hw.decimals)) ? Number(hw.decimals) : 0;
        const homeAvail = roundTo(Number((hw && hw.amount) || 0), homeDec);

        const dueInvs = state.invoices.filter((i) => String(i.status || '').toLowerCase() === 'due');
        const dueCount = dueInvs.length;
        const dueUsd = roundTo(dueInvs.reduce((acc, i) => acc + Number(i.usd || 0), 0), 2);
        const est7dUsd = Math.max(0, Number((state.billingPrefs && state.billingPrefs.est_7d_api_spend_usd) || 0));

        const dueNgn = usdToNative(dueUsd, hw);
        const est7dNgn = usdToNative(est7dUsd, hw);
        const reqNgn = roundTo(dueNgn + est7dNgn, homeDec);
        const cushionNgn = roundTo(homeAvail - reqNgn, homeDec);
        const isGood = cushionNgn >= 0;
        const dailyNgn = est7dNgn > 0 ? (est7dNgn / 7) : 0;
        const runway = dailyNgn > 0 ? Math.floor(Math.max(0, homeAvail - dueNgn) / dailyNgn) : 99;

        syncHomeWalletCard();

        const banner = $('nv-dbil-suff-banner');
        const pill = $('nv-dbil-suff-pill');
        const msg = $('nv-dbil-suff-msg');
        const availEl = $('nv-dbil-suff-avail');
        const reqEl = $('nv-dbil-suff-req');
        const diffLabel = $('nv-dbil-suff-diff-label');
        const diffEl = $('nv-dbil-suff-diff');

        if (banner) {
            banner.classList.toggle('is-good', isGood);
            banner.classList.toggle('is-warn', !isGood);
        }
        if (pill) {
            pill.className = 'nv-pill ' + (isGood ? 'is-good' : 'is-warn');
            pill.textContent = isGood ? 'Sufficient' : 'Top up recommended';
        }
        if (msg) {
            msg.textContent = isGood
                ? ('Your NGN balance covers upcoming due invoices plus 7-day estimated API spend (about ' + runway + ' days runway).')
                : ('Short by ' + fmtNative(Math.abs(cushionNgn), homeCode) + ' to cover due invoices and 7-day estimated API spend.');
        }
        if (availEl) availEl.textContent = fmtNative(homeAvail, homeCode);
        if (reqEl) reqEl.textContent = fmtNative(reqNgn, homeCode);
        if (diffLabel) diffLabel.textContent = isGood ? 'Surplus cushion' : 'Recommended top-up';
        if (diffEl) {
            diffEl.className = isGood ? 'is-good' : 'is-warn';
            diffEl.textContent = fmtNative(Math.abs(cushionNgn), homeCode);
        }

        // Due badges & pills
        const duePill = $('nv-dbil-due-pill');
        if (duePill) {
            duePill.className = 'nv-pill ' + (dueCount > 0 ? 'is-warn' : 'is-good');
            duePill.textContent = dueCount > 0 ? (dueCount + ' invoice due') : 'All invoices settled';
        }
        const dueTotal = $('nv-dbil-due-total');
        if (dueTotal) dueTotal.textContent = fmtLocal(dueUsd);
        const dueNote = $('nv-dbil-due-note');
        if (dueNote) {
            dueNote.textContent = dueCount > 0
                ? (dueCount + ' open usage invoice' + (dueCount > 1 ? 's' : ''))
                : 'No unpaid invoices';
        }
        if (gotoInvoicesBtn) gotoInvoicesBtn.hidden = dueCount === 0;

        const invBadge = $('nv-dbil-badge-invoices');
        if (invBadge) {
            invBadge.className = 'nv-tabs__badge' + (dueCount > 0 ? ' is-warn' : '');
            invBadge.textContent = dueCount > 0 ? (dueCount + ' due') : String(state.invoices.length);
        }

        // Active plan & quota sync
        const plan = getActivePlan();
        const quota = Math.max(1, Number(plan.monthly_quota || 250000));
        const used = Math.max(0, Number(state.monthlyUsed || 0));
        const rawPct = Math.round((used / quota) * 1000) / 10;
        const barPct = Math.min(100, Math.round((used / quota) * 100));
        const overBy = Math.max(0, used - quota);
        const rem = Math.max(0, quota - used);
        const tone = rawPct >= 100 ? 'is-bad' : (rawPct >= 80 ? 'is-warn' : 'is-good');

        const setTxt = (id, t) => { const el = $(id); if (el) el.textContent = t; };
        setTxt('nv-dbil-active-plan-name', plan.name);
        setTxt('nv-dbil-active-plan-sub', 'Monthly API billing for ' + state.org + '. Base fee covers ' + quota.toLocaleString() + ' requests per cycle.');
        setTxt('nv-dbil-active-plan-fee', fmtLocal(plan.price_usd) + '/mo');
        setTxt('nv-dbil-active-plan-rpm', Number(plan.rpm || 0).toLocaleString() + ' req/min limit');
        setTxt('nv-dbil-active-plan-overage', Number(plan.overage_per_1k || 0) > 0 ? fmtLocal(plan.overage_per_1k) : 'Hard cap');
        setTxt('nv-dbil-active-plan-sla', plan.sla || '99.9% uptime SLA');
        setTxt('nv-dbil-plans-cur-pill', 'Current: ' + plan.name);
        setTxt('nv-dbil-quota-title', 'Monthly request quota: ' + used.toLocaleString() + ' / ' + quota.toLocaleString() + ' (' + rawPct + '%)');
        setTxt('nv-dbil-quota-rem', overBy > 0 ? (overBy.toLocaleString() + ' requests in overage') : (rem.toLocaleString() + ' requests remaining'));

        const meter = $('nv-dbil-quota-meter');
        const bar = $('nv-dbil-quota-bar');
        if (meter) {
            meter.setAttribute('aria-valuemax', String(quota));
            meter.setAttribute('aria-valuenow', String(used));
        }
        if (bar) {
            bar.className = tone;
            bar.style.width = barPct + '%';
        }
    }

    function renderPlanCards() {
        const grid = $('nv-dbil-plan-grid');
        if (!grid) return;
        const activePlan = getActivePlan();
        const curPrice = Number(activePlan.price_usd || 0);
        const checkSvg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';

        grid.innerHTML = state.plans.map((p) => {
            const isCur = Boolean(p.current);
            const pPrice = Number(p.price_usd || 0);
            const isUp = pPrice > curPrice;
            const btnClass = isCur ? 'nv-dbil-btn-ghost' : (isUp ? 'nv-dbil-btn-primary' : 'nv-dbil-btn-ghost');
            const btnLabel = isCur ? 'Current plan' : (isUp ? ('Upgrade to ' + p.name) : ('Switch to ' + p.name));
            const feats = Array.isArray(p.features) ? p.features : [];
            const overLabel = Number(p.overage_per_1k || 0) > 0 ? fmtLocal(p.overage_per_1k) : 'Hard cap';

            return (
                '<article class="nv-dbil-pcard' + (isCur ? ' is-current' : '') + '" data-plan-card="' + esc(p.id) + '">' +
                    '<div class="nv-dbil-pcard__head">' +
                        '<h4 class="nv-dbil-pcard__name">' + esc(p.name) + '</h4>' +
                        (isCur ? '<span class="nv-pill is-good">Current</span>' : '') +
                    '</div>' +
                    '<div class="nv-dbil-pcard__price">' +
                        '<strong>' + esc(fmtLocal(pPrice)) + '</strong>' +
                        '<span>' + (pPrice <= 0 ? '/mo (free)' : '/ month') + '</span>' +
                    '</div>' +
                    '<p class="nv-dbil-pcard__tag">' + esc(p.tagline || '') + '</p>' +
                    '<div class="nv-dbil-pcard__specs">' +
                        '<div class="nv-dbil-pcard__spec"><span>Rate limit</span><strong>' + esc(Number(p.rpm || 0).toLocaleString()) + ' req/min</strong></div>' +
                        '<div class="nv-dbil-pcard__spec"><span>Monthly quota</span><strong>' + esc(Number(p.monthly_quota || 0).toLocaleString()) + ' req</strong></div>' +
                        '<div class="nv-dbil-pcard__spec"><span>Overage / 1k</span><strong>' + esc(overLabel) + '</strong></div>' +
                        '<div class="nv-dbil-pcard__spec"><span>Webhook retries</span><strong>' + esc(p.webhook_retries || '') + '</strong></div>' +
                        '<div class="nv-dbil-pcard__spec"><span>Uptime SLA</span><strong>' + esc(p.sla || '') + '</strong></div>' +
                    '</div>' +
                    '<ul class="nv-dbil-pcard__list">' +
                        feats.map((f) => '<li>' + checkSvg + '<span>' + esc(f) + '</span></li>').join('') +
                    '</ul>' +
                    '<button type="button" class="' + btnClass + ' nv-dbil-pcard__cta" data-plan-select="' + esc(p.id) + '"' + (isCur ? ' disabled' : '') + '>' +
                        esc(btnLabel) +
                    '</button>' +
                '</article>'
            );
        }).join('');
    }

    /* ---------------- Generic Modal Helpers ---------------- */
    function openModal(id) {
        const m = $(id);
        if (!m) return;
        m.classList.add('is-open');
        m.setAttribute('aria-hidden', 'false');
    }

    function closeModal(id) {
        const m = $(id);
        if (!m) return;
        m.classList.remove('is-open');
        m.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-dbil-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.getAttribute('data-dbil-close')));
    });

    ['nv-dbil-topup-modal', 'nv-dbil-plan-modal', 'nv-dbil-pay-modal', 'nv-dbil-proforma-modal'].forEach((mid) => {
        const m = $(mid);
        if (m) {
            m.addEventListener('click', (e) => {
                if (e.target === m) closeModal(mid);
            });
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        ['nv-dbil-pay-modal', 'nv-dbil-proforma-modal', 'nv-dbil-plan-modal', 'nv-dbil-topup-modal'].forEach((mid) => {
            const m = $(mid);
            if (m && m.classList.contains('is-open')) closeModal(mid);
        });
    });

    /* ---------------- Auto-Pay Preferences Form ---------------- */
    const apForm = $('nv-dbil-autopay-form');
    const apToggle = $('nv-dbil-autopay-toggle');
    const apThreshold = $('nv-dbil-low-threshold');
    const apThresholdHint = $('nv-dbil-threshold-hint');
    const apSaveBtn = $('nv-dbil-autopay-save');

    function syncThresholdHint() {
        if (!apThreshold || !apThresholdHint) return;
        const hw = getHomeWallet();
        const valNgn = Math.max(0, roundTo(Number(apThreshold.value || 0), 0));
        const valUsd = nativeToUsd(valNgn, hw);
        apThresholdHint.textContent = 'Alert when NGN balance drops below ' + fmtNative(valNgn, hw.code) + ' (approx. ' + fmtUsd(valUsd) + ')';
    }

    if (apThreshold) apThreshold.addEventListener('input', syncThresholdHint);

    if (apForm) {
        apForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const hw = getHomeWallet();
            const enabled = Boolean(apToggle && apToggle.checked);
            const thresholdNgn = Math.max(0, roundTo(Number(apThreshold ? apThreshold.value : 0), 0));
            const thresholdUsd = nativeToUsd(thresholdNgn, hw);

            if (apSaveBtn) {
                apSaveBtn.disabled = true;
                apSaveBtn.textContent = 'Saving...';
            }

            try {
                await apiCall('billing.save_autopay', {
                    auto_deduct: enabled,
                    billing_wallet: hw.code,
                    low_balance_ngn: thresholdNgn,
                    low_balance_usd: thresholdUsd,
                });

                state.billingPrefs.auto_deduct = enabled;
                state.billingPrefs.billing_wallet = hw.code;
                state.billingPrefs.low_balance_ngn = thresholdNgn;
                state.billingPrefs.low_balance_usd = thresholdUsd;

                const badge = $('nv-dbil-autopay-badge');
                if (badge) {
                    badge.className = 'nv-pill ' + (enabled ? 'is-good' : '');
                    badge.textContent = enabled ? ('Auto-pay: ' + hw.code) : 'Manual payment';
                }
                const note = $('nv-dbil-autopay-note');
                if (note) {
                    note.textContent = enabled
                        ? ('Next scheduled renewal on ' + state.billingPrefs.next_billing_date + ' via ' + hw.code + ' wallet.')
                        : 'Invoices will remain open until you pay them manually under Invoices & settlements.';
                }
                syncThresholdHint();
                toast('Auto-pay preferences saved (' + (enabled ? (hw.code + ' wallet') : 'manual pay') + ')', 'good');
            } catch (err) {
                toast((err && err.message) || 'Could not save auto-pay settings.', 'bad');
            } finally {
                if (apSaveBtn) {
                    apSaveBtn.disabled = false;
                    apSaveBtn.textContent = 'Save auto-pay settings';
                }
            }
        });
    }

    /* ---------------- Modal 1: Fund NGN API Wallet ---------------- */
    const topupForm = $('nv-dbil-topup-form');
    const topupAmountInput = $('nv-dbil-topup-amount');
    const topupRailSel = $('nv-dbil-topup-rail');
    const topupPresets = $('nv-dbil-topup-presets');
    const topupConfirmBtn = $('nv-dbil-topup-confirm');
    const NGN_PRESETS = [50000, 150000, 500000, 1000000];

    function renderTopupPresets() {
        const hw = getHomeWallet();
        if (!topupPresets || !hw) return;
        topupPresets.innerHTML = NGN_PRESETS.map((amt) => (
            '<button type="button" class="nv-dbil-preset-btn" data-topup-preset="' + esc(String(amt)) + '">' +
                esc(fmtNative(amt, hw.code)) +
            '</button>'
        )).join('');
    }

    function updateTopupPreview() {
        const hw = getHomeWallet();
        if (!hw) return;
        const dec = Number.isFinite(Number(hw.decimals)) ? Number(hw.decimals) : 0;
        const amt = Math.max(0, roundTo(Number(topupAmountInput ? topupAmountInput.value : 0), dec));
        const usdEq = nativeToUsd(amt, hw);
        const newBal = roundTo(Number(hw.amount || 0) + amt, dec);

        const creditEl = $('nv-dbil-topup-credit');
        const usdEl = $('nv-dbil-topup-usd-eq');
        const newBalEl = $('nv-dbil-topup-new-bal');
        const warnBox = $('nv-dbil-topup-warn');
        const warnText = $('nv-dbil-topup-warn-text');

        if (creditEl) creditEl.textContent = fmtNative(amt, hw.code);
        if (usdEl) usdEl.textContent = fmtUsd(usdEq);
        if (newBalEl) newBalEl.textContent = fmtNative(newBal, hw.code);

        const invalid = !Number.isFinite(amt) || amt <= 0;
        if (warnBox && warnText) {
            warnBox.classList.toggle('is-visible', false);
            warnText.textContent = '';
        }
        if (topupConfirmBtn) topupConfirmBtn.disabled = invalid;
    }

    function openTopupModal() {
        renderTopupPresets();
        if (topupAmountInput) {
            topupAmountInput.value = '150000';
        }
        updateTopupPreview();
        openModal('nv-dbil-topup-modal');
        if (topupAmountInput) requestAnimationFrame(() => topupAmountInput.focus());
    }

    const openTopupBtn = $('nv-dbil-open-topup');
    if (openTopupBtn) openTopupBtn.addEventListener('click', openTopupModal);

    if (topupAmountInput) topupAmountInput.addEventListener('input', updateTopupPreview);

    if (topupPresets) {
        topupPresets.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-topup-preset]');
            if (!btn || !topupAmountInput) return;
            topupAmountInput.value = btn.getAttribute('data-topup-preset');
            updateTopupPreview();
        });
    }

    if (topupForm) {
        topupForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const hw = getHomeWallet();
            if (!hw) return;
            const dec = Number.isFinite(Number(hw.decimals)) ? Number(hw.decimals) : 0;
            const amt = roundTo(Number(topupAmountInput ? topupAmountInput.value : 0), dec);
            const rail = topupRailSel ? String(topupRailSel.value || 'bank_transfer') : 'bank_transfer';

            if (!Number.isFinite(amt) || amt <= 0) {
                const warnBox = $('nv-dbil-topup-warn');
                const warnText = $('nv-dbil-topup-warn-text');
                if (warnBox && warnText) {
                    warnBox.classList.add('is-visible');
                    warnText.textContent = 'Enter a top-up amount greater than zero.';
                }
                return;
            }

            if (topupConfirmBtn) {
                topupConfirmBtn.disabled = true;
                topupConfirmBtn.textContent = 'Crediting...';
            }

            try {
                await apiCall('billing.topup', {
                    wallet_code: hw.code,
                    amount_native: amt,
                    amount_usd: nativeToUsd(amt, hw),
                    rail,
                });

                hw.amount = roundTo(Number(hw.amount || 0) + amt, dec);
                if (state.homeWallet && state.homeWallet !== hw) {
                    state.homeWallet.amount = hw.amount;
                }
                syncHomeWalletCard();
                syncAllMetrics();
                closeModal('nv-dbil-topup-modal');
                toast('Added ' + fmtNative(amt, hw.code) + ' to ' + hw.code + ' API wallet', 'good');
            } catch (err) {
                toast((err && err.message) || 'Wallet top-up failed. Please try again.', 'bad');
            } finally {
                if (topupConfirmBtn) {
                    topupConfirmBtn.disabled = false;
                    topupConfirmBtn.textContent = 'Fund NGN wallet';
                }
            }
        });
    }

    /* ---------------- Modal 2: Change Subscription Plan ---------------- */
    const planGrid = $('nv-dbil-plan-grid');
    const pmWalletSel = $('nv-dbil-pm-wallet');
    const pmConfirmBtn = $('nv-dbil-pm-confirm');

    function updatePlanModalPreview() {
        const cur = getActivePlan();
        const target = state.plans.find((p) => String(p.id) === String(pendingPlanId));
        if (!target) return;

        const curPrice = Number(cur.price_usd || 0);
        const targetPrice = Number(target.price_usd || 0);
        const diffUsd = Math.max(0, roundTo(targetPrice - curPrice, 2));
        const isUpgrade = targetPrice > curPrice;
        const isPaid = targetPrice > 0;

        const walletWrap = $('nv-dbil-pm-wallet-wrap');
        const balRow = $('nv-dbil-pm-bal-row');
        const afterRow = $('nv-dbil-pm-after-row');
        const warnBox = $('nv-dbil-pm-warn');
        const warnText = $('nv-dbil-pm-warn-text');

        const setTxt = (id, t) => { const el = $(id); if (el) el.textContent = t; };
        setTxt('nv-dbil-pm-transition', cur.name + ' to ' + target.name);
        setTxt('nv-dbil-pm-specs', Number(target.rpm || 0).toLocaleString() + ' req/min · ' + Number(target.monthly_quota || 0).toLocaleString() + ' req/mo');
        setTxt('nv-dbil-pm-price', fmtLocal(targetPrice) + '/mo');
        setTxt('nv-dbil-pm-cur-fee', fmtLocal(curPrice) + '/mo');
        setTxt('nv-dbil-pm-new-fee', fmtLocal(targetPrice) + '/mo');

        if (walletWrap) walletWrap.style.display = isPaid ? 'flex' : 'none';
        if (balRow) balRow.style.display = isPaid ? 'flex' : 'none';
        if (afterRow) afterRow.style.display = isPaid ? 'flex' : 'none';

        if (!isPaid) {
            setTxt('nv-dbil-pm-due-label', 'Due today');
            setTxt('nv-dbil-pm-due', fmtLocal(0));
            if (warnBox) warnBox.classList.remove('is-visible');
            if (pmConfirmBtn) {
                pmConfirmBtn.disabled = false;
                pmConfirmBtn.textContent = 'Switch to ' + target.name;
            }
            return;
        }

        const w = getWallet(pmWalletSel ? pmWalletSel.value : (state.billingPrefs.billing_wallet || state.defaultWallet));
        if (!w) return;
        const dec = Number.isFinite(Number(w.decimals)) ? Number(w.decimals) : 2;
        const debitNative = isUpgrade ? usdToNative(diffUsd, w) : 0;
        const avail = roundTo(Number(w.amount || 0), dec);
        const after = roundTo(avail - debitNative, dec);
        const insufficient = isUpgrade && avail < debitNative;

        setTxt('nv-dbil-pm-due-label', isUpgrade ? 'Upgrade difference due today' : 'Due today (renewal next cycle)');
        setTxt('nv-dbil-pm-due', isUpgrade ? fmtNative(debitNative, w.code) : fmtLocal(0));
        setTxt('nv-dbil-pm-bal', fmtNative(avail, w.code));
        if (afterRow) afterRow.classList.toggle('is-short', insufficient);
        setTxt('nv-dbil-pm-after-label', insufficient ? 'Shortfall' : 'Balance after switch');
        setTxt('nv-dbil-pm-after', fmtNative(Math.abs(after), w.code));

        if (warnBox && warnText) {
            warnBox.classList.toggle('is-visible', insufficient);
            warnText.textContent = insufficient
                ? ('Insufficient ' + w.code + ' wallet balance for this upgrade. Top up by at least ' + fmtNative(Math.abs(after), w.code) + ' or select another funded wallet.')
                : '';
        }

        if (pmConfirmBtn) {
            pmConfirmBtn.disabled = insufficient;
            pmConfirmBtn.textContent = isUpgrade ? ('Confirm upgrade to ' + target.name) : ('Confirm switch to ' + target.name);
        }
    }

    if (planGrid) {
        planGrid.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-plan-select]');
            if (!btn || btn.disabled) return;
            const pid = btn.getAttribute('data-plan-select');
            const target = state.plans.find((p) => String(p.id) === String(pid));
            if (!target || target.current) return;

            pendingPlanId = pid;
            populateWalletDropdown(pmWalletSel, state.billingPrefs.billing_wallet || state.defaultWallet);
            updatePlanModalPreview();
            openModal('nv-dbil-plan-modal');
        });
    }

    if (pmWalletSel) pmWalletSel.addEventListener('change', updatePlanModalPreview);

    if (pmConfirmBtn) {
        pmConfirmBtn.addEventListener('click', async () => {
            const cur = getActivePlan();
            const target = state.plans.find((p) => String(p.id) === String(pendingPlanId));
            if (!target) return;

            const curPrice = Number(cur.price_usd || 0);
            const targetPrice = Number(target.price_usd || 0);
            const diffUsd = Math.max(0, roundTo(targetPrice - curPrice, 2));
            const isUpgrade = targetPrice > curPrice;
            const w = getWallet(pmWalletSel ? pmWalletSel.value : (state.billingPrefs.billing_wallet || state.defaultWallet));
            const dec = w && Number.isFinite(Number(w.decimals)) ? Number(w.decimals) : 2;
            const debitNative = (isUpgrade && w) ? usdToNative(diffUsd, w) : 0;

            if (isUpgrade && w && Number(w.amount || 0) < debitNative) {
                updatePlanModalPreview();
                return;
            }

            pmConfirmBtn.disabled = true;
            pmConfirmBtn.textContent = 'Updating plan...';

            try {
                await apiCall('billing.change_plan', {
                    from_plan: cur.id,
                    to_plan: target.id,
                    difference_usd: diffUsd,
                    wallet_code: targetPrice > 0 && w ? w.code : null,
                    native_debit: debitNative,
                });

                if (isUpgrade && w && debitNative > 0) {
                    w.amount = Math.max(0, roundTo(Number(w.amount || 0) - debitNative, dec));
                    if (state.homeWallet && String(w.code).toUpperCase() === String(state.homeWallet.code).toUpperCase()) {
                        state.homeWallet.amount = w.amount;
                    }
                    syncHomeWalletCard();
                }

                state.plans.forEach((p) => {
                    p.current = (String(p.id) === String(target.id));
                });

                renderPlanCards();
                syncAllMetrics();
                closeModal('nv-dbil-plan-modal');
                pendingPlanId = null;

                if (isUpgrade && w && debitNative > 0) {
                    toast('Upgraded to ' + target.name + ' (' + fmtNative(debitNative, w.code) + ' debited from ' + w.code + ')', 'good');
                } else {
                    toast('Switched active plan to ' + target.name, 'good');
                }
            } catch (err) {
                pmConfirmBtn.disabled = false;
                updatePlanModalPreview();
                toast((err && err.message) || 'Could not change plan. Please try again.', 'bad');
            }
        });
    }

    /* ---------------- Modal 3 & 4: Pay Invoice & Unpaid Proforma ---------------- */
    const walletSelect = $('nv-dbil-wallet-select');
    const confirmPayBtn = $('nv-dbil-pay-confirm');

    function updatePayPreview() {
        const inv = state.invoices.find((i) => String(i.id) === String(activeInvoiceId));
        const w = getWallet(walletSelect ? walletSelect.value : state.defaultWallet);
        if (!inv || !w) return;

        const dec = Number.isFinite(Number(w.decimals)) ? Number(w.decimals) : 2;
        const debit = usdToNative(inv.usd, w);
        const avail = roundTo(Number(w.amount || 0), dec);
        const diff = roundTo(avail - debit, dec);
        const insufficient = avail < debit;

        const setTxt = (id, t) => { const el = $(id); if (el) el.textContent = t; };
        setTxt('nv-dbil-pay-debit', fmtNative(debit, w.code));
        setTxt('nv-dbil-pay-balance', fmtNative(avail, w.code));
        setTxt('nv-dbil-pay-after-label', insufficient ? 'Shortfall' : 'Balance after payment');
        setTxt('nv-dbil-pay-after', fmtNative(Math.abs(diff), w.code));

        const afterRow = $('nv-dbil-pay-after-row');
        if (afterRow) afterRow.classList.toggle('is-short', insufficient);

        const warnBox = $('nv-dbil-pay-warn');
        const warnText = $('nv-dbil-pay-warn-text');
        if (warnBox && warnText) {
            warnBox.classList.toggle('is-visible', insufficient);
            warnText.textContent = insufficient
                ? ('Insufficient ' + w.code + ' wallet balance. Top up at least ' + fmtNative(Math.abs(diff), w.code) + ' or select another funded wallet.')
                : '';
        }

        if (confirmPayBtn) {
            confirmPayBtn.disabled = insufficient;
            confirmPayBtn.textContent = 'Confirm payment';
        }
    }

    function openPayModal(invId) {
        const inv = state.invoices.find((i) => String(i.id) === String(invId));
        if (!inv || String(inv.status || '').toLowerCase() === 'paid') return;

        activeInvoiceId = inv.id;
        const setTxt = (id, t) => { const el = $(id); if (el) el.textContent = t; };
        setTxt('nv-dbil-pay-inv-id', inv.id);
        setTxt('nv-dbil-pay-inv-meta', inv.period + ' · ' + Number(inv.requests || 0).toLocaleString() + ' requests · Due ' + inv.due);
        setTxt('nv-dbil-pay-inv-local', fmtLocal(inv.usd));

        populateWalletDropdown(walletSelect, state.defaultWallet);
        updatePayPreview();
        openModal('nv-dbil-pay-modal');
        if (walletSelect) requestAnimationFrame(() => walletSelect.focus());
    }

    function openProformaModal(invId) {
        const inv = state.invoices.find((i) => String(i.id) === String(invId));
        if (!inv || String(inv.status || '').toLowerCase() === 'paid') return;

        proformaInvoiceId = inv.id;
        const setTxt = (id, t) => { const el = $(id); if (el) el.textContent = t; };
        setTxt('nv-dbil-pf-title', 'Statement ' + inv.id);
        setTxt('nv-dbil-pf-sub', 'Issued for ' + inv.period + ' · Payment required by ' + inv.due);
        setTxt('nv-dbil-pf-id', inv.id);
        setTxt('nv-dbil-pf-billed', 'Billed to ' + state.org);
        setTxt('nv-dbil-pf-total-top', fmtLocal(inv.usd));
        setTxt('nv-dbil-pf-period', inv.period);
        setTxt('nv-dbil-pf-due', inv.due);
        setTxt('nv-dbil-pf-reqs', Number(inv.requests || 0).toLocaleString());
        setTxt('nv-dbil-pf-plan', fmtLocal(inv.plan_usd));
        setTxt('nv-dbil-pf-over', fmtLocal(inv.overage_usd));
        setTxt('nv-dbil-pf-total', fmtLocal(inv.usd));

        openModal('nv-dbil-proforma-modal');
    }

    const pfPayBtn = $('nv-dbil-pf-pay-btn');
    if (pfPayBtn) {
        pfPayBtn.addEventListener('click', () => {
            const targetId = proformaInvoiceId;
            closeModal('nv-dbil-proforma-modal');
            if (targetId) openPayModal(targetId);
        });
    }

    if (walletSelect) walletSelect.addEventListener('change', updatePayPreview);

    const invBody = $('nv-dbil-invoices-body');
    if (invBody) {
        invBody.addEventListener('click', (e) => {
            const payBtn = e.target.closest('button[data-dbil-pay-id]');
            if (payBtn) {
                openPayModal(payBtn.getAttribute('data-dbil-pay-id'));
                return;
            }
            const viewBtn = e.target.closest('button[data-dbil-view-id]');
            if (viewBtn) {
                openProformaModal(viewBtn.getAttribute('data-dbil-view-id'));
            }
        });
    }

    if (confirmPayBtn) {
        confirmPayBtn.addEventListener('click', async () => {
            const inv = state.invoices.find((i) => String(i.id) === String(activeInvoiceId));
            const w = getWallet(walletSelect ? walletSelect.value : state.defaultWallet);
            if (!inv || !w) return;

            const dec = Number.isFinite(Number(w.decimals)) ? Number(w.decimals) : 2;
            const debit = usdToNative(inv.usd, w);
            if (Number(w.amount || 0) < debit) {
                updatePayPreview();
                return;
            }

            confirmPayBtn.disabled = true;
            confirmPayBtn.textContent = 'Processing...';

            try {
                await apiCall('billing.pay_invoice', {
                    invoice_id: inv.id,
                    period: inv.period,
                    amount_usd: Number(inv.usd || 0),
                    wallet_code: w.code,
                    native_debit: debit,
                    native_currency: w.code,
                });

                w.amount = Math.max(0, roundTo(Number(w.amount || 0) - debit, dec));
                if (state.homeWallet && String(w.code).toUpperCase() === String(state.homeWallet.code).toUpperCase()) {
                    state.homeWallet.amount = w.amount;
                }
                inv.status = 'Paid';

                const methodLabel = w.code + ' Wallet';
                const methodWithAmt = w.code + ' Wallet (' + fmtNative(debit, w.code) + ')';
                const txnRef = 'TXN-' + String(inv.id).replace('DEV-', '') + '-' + w.code;
                inv.method = methodLabel;
                inv.ref = txnRef;

                const activePlan = getActivePlan();
                const receiptPayload = {
                    inv: inv.id,
                    order: 'API-' + inv.id,
                    ref: txnRef,
                    item: activePlan.name + ' usage (' + inv.period + ')',
                    date: nowStampLabel(),
                    method: methodWithAmt,
                    localSub: fmtNative(debit, w.code),
                    localFee: fmtNative(0, w.code),
                    localTotal: fmtNative(debit, w.code),
                    billedTo: state.org,
                };

                const statusPill = document.querySelector('[data-inv-status-pill="' + CSS.escape(inv.id) + '"]');
                if (statusPill) {
                    statusPill.className = 'nv-pill is-good';
                    statusPill.textContent = 'Paid';
                }

                const methodCell = document.querySelector('[data-inv-method="' + CSS.escape(inv.id) + '"]');
                if (methodCell) {
                    methodCell.innerHTML =
                        '<div class="nv-dbil-method-cell">' +
                            '<strong>' + esc(methodLabel) + '</strong>' +
                            '<small>' + esc(txnRef) + '</small>' +
                        '</div>';
                }

                // Replace Pay now / View invoice actions strictly with Receipt button
                const actionsCell = document.querySelector('[data-inv-actions="' + CSS.escape(inv.id) + '"]');
                if (actionsCell) {
                    const rcpBtn = document.createElement('button');
                    rcpBtn.type = 'button';
                    rcpBtn.className = 'nv-dbil-rcp-btn';
                    rcpBtn.setAttribute('data-rcp-raw', '1');
                    rcpBtn.setAttribute('data-inv-rcp', inv.id);
                    rcpBtn.dataset.rcpOpen = JSON.stringify(receiptPayload);
                    rcpBtn.innerHTML =
                        '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                            '<path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/>' +
                            '<line x1="8" y1="8" x2="16" y2="8"/>' +
                            '<line x1="8" y1="12" x2="14" y2="12"/>' +
                        '</svg><span>Receipt</span>';
                    actionsCell.innerHTML = '';
                    actionsCell.appendChild(rcpBtn);
                }

                syncHomeWalletCard();
                syncAllMetrics();
                closeModal('nv-dbil-pay-modal');
                closeModal('nv-dbil-proforma-modal');
                activeInvoiceId = null;
                toast('Paid ' + inv.id + ' from ' + w.code + ' wallet (' + fmtNative(debit, w.code) + ')', 'good');
            } catch (err) {
                confirmPayBtn.disabled = false;
                confirmPayBtn.textContent = 'Confirm payment';
                toast((err && err.message) || 'Payment failed. Please try again.', 'bad');
            }
        });
    }

    /* ---------------- Export CSV ---------------- */
    const exportBtn = $('nv-dbil-export-csv');
    if (exportBtn) {
        exportBtn.addEventListener('click', async () => {
            exportBtn.disabled = true;
            const curCode = (state.displayCur && state.displayCur.code) || 'USD';
            const csvCell = (v) => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"';

            try {
                await apiCall('billing.export', {
                    format: 'csv',
                    currency: curCode,
                    count: state.invoices.length,
                });

                const header = ['Invoice ID', 'Period', 'Requests', 'Currency', 'Plan Fee', 'Overage', 'Total', 'Due Date', 'Method', 'Reference', 'Status'];
                const lines = [header.map(csvCell).join(',')];

                state.invoices.forEach((inv) => {
                    lines.push([
                        inv.id,
                        inv.period,
                        inv.requests,
                        curCode,
                        fmtLocal(inv.plan_usd),
                        fmtLocal(inv.overage_usd),
                        fmtLocal(inv.usd),
                        inv.due,
                        inv.method || (String(inv.status || '').toLowerCase() === 'paid' ? 'Developer Wallet' : 'Awaiting payment'),
                        inv.ref || '',
                        inv.status,
                    ].map(csvCell).join(','));
                });

                const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'nesvra-developer-invoices.csv';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                setTimeout(() => URL.revokeObjectURL(url), 1000);

                toast('Exported ' + state.invoices.length + ' invoices to CSV', 'good');
            } catch (err) {
                toast((err && err.message) || 'Could not export CSV.', 'bad');
            } finally {
                exportBtn.disabled = false;
            }
        });
    }
})();
</script>
