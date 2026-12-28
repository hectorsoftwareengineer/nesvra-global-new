<?php

declare(strict_types=1);
/**
 * Developer Go Live / Production Access Page (app/developer/pages/production.php)
 * Calm, high-trust production review application, readiness check, NGN wallet balance check,
 * and 3-step post-submission timeline. Scoped under .nv-dprod-*.
 */

$dprodEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dprodProfile   = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$dprodApps      = is_array($nvDevApps ?? null) ? array_values($nvDevApps) : [];
$dprodChecklist = is_array($nvDevChecklist ?? null) ? array_values($nvDevChecklist) : [];
$dprodWebhooks  = is_array($nvDevWebhooks ?? null) ? array_values($nvDevWebhooks) : [];
$dprodWallet    = is_array($nvDevHomeWallet ?? null) ? $nvDevHomeWallet : ['code' => 'NGN', 'symbol' => '₦', 'amount' => 0.0, 'decimals' => 0];

$dprodOrg        = (string) ($dprodProfile['org'] ?? 'Developer org');
$dprodOwner      = (string) ($dprodProfile['owner'] ?? '');
$dprodEmail      = (string) ($dprodProfile['email'] ?? '');
$dprodPlan       = (string) ($dprodProfile['plan'] ?? 'Growth API');
$dprodStatusRaw  = (string) ($dprodProfile['prod_status'] ?? 'Not requested');
$dprodRpm        = (int) ($dprodProfile['rate_limit_rpm'] ?? 600);

$dprodWalletCode   = (string) ($dprodWallet['code'] ?? 'NGN');
$dprodWalletAmount = (float) ($dprodWallet['amount'] ?? 0.0);
$dprodWalletFmt    = function_exists('nv_fmt_money')
    ? nv_fmt_money($dprodWalletAmount, $dprodWalletCode)
    : ((string) ($dprodWallet['symbol'] ?? '₦') . number_format($dprodWalletAmount, (int) ($dprodWallet['decimals'] ?? 0)));

// Prefill webhook URL from the first active HTTPS webhook endpoint if present
$dprodDefaultWebhookUrl = '';
foreach ($dprodWebhooks as $whk) {
    $whkStatus = strtolower(trim((string) ($whk['status'] ?? '')));
    $whkUrl    = trim((string) ($whk['url'] ?? ''));
    if ($whkStatus === 'active' && str_starts_with(strtolower($whkUrl), 'https://')) {
        $dprodDefaultWebhookUrl = $whkUrl;
        break;
    }
}
if ($dprodDefaultWebhookUrl === '') {
    foreach ($dprodWebhooks as $whk) {
        $whkUrl = trim((string) ($whk['url'] ?? ''));
        if (str_starts_with(strtolower($whkUrl), 'https://')) {
            $dprodDefaultWebhookUrl = $whkUrl;
            break;
        }
    }
}

// Required checklist steps for SSR initial render
$dprodRequiredSteps = array_values(array_filter(
    $dprodChecklist,
    static fn(array $step): bool => !empty($step['required'])
));
$dprodReqTotal = count($dprodRequiredSteps);
$dprodReqDone  = count(array_filter($dprodRequiredSteps, static fn(array $step): bool => !empty($step['done'])));
$dprodReqPct   = $dprodReqTotal > 0 ? (int) round(($dprodReqDone / $dprodReqTotal) * 100) : 0;

$dprodVolumeOptions = [
    'Under 1,000'     => 'Under 1,000 orders / month',
    '1,000 - 10,000'  => '1,000 - 10,000 orders / month',
    '10,000 - 50,000' => '10,000 - 50,000 orders / month',
    '50,000+'         => '50,000+ orders / month',
];

$dprodProducts = [
    'Gift cards',
    'Airtime & data',
    'Bill payments',
    'Travel eSIMs',
];

$dprodJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dprodBootstrapJson = json_encode([
    'org'               => $dprodOrg,
    'owner'             => $dprodOwner,
    'email'             => $dprodEmail,
    'plan'              => $dprodPlan,
    'rateLimitRpm'      => $dprodRpm,
    'prodStatus'        => $dprodStatusRaw,
    'defaultWebhookUrl' => $dprodDefaultWebhookUrl,
    'apps'              => array_map(static fn(array $a): array => [
        'id'     => (string) ($a['id'] ?? ''),
        'name'   => (string) ($a['name'] ?? ''),
        'status' => (string) ($a['status'] ?? ''),
    ], $dprodApps),
    'checklist'         => array_map(static fn(array $c): array => [
        'id'       => (string) ($c['id'] ?? ''),
        'title'    => (string) ($c['title'] ?? ''),
        'sub'      => (string) ($c['sub'] ?? ''),
        'page'     => (string) ($c['page'] ?? 'overview'),
        'tab'      => (string) ($c['tab'] ?? ''),
        'done'     => !empty($c['done']),
        'required' => !empty($c['required']),
    ], $dprodChecklist),
], $dprodJsonFlags) ?: '{}';
?>

<style>
.nv-dprod-page {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* 1. Top Environment Status Banner */
.nv-dprod-banner {
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 18px;
    padding: 20px 24px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.nv-dprod-banner__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.nv-dprod-banner__left {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 240px;
    flex: 1;
}

.nv-dprod-banner__pills {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-dprod-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: -0.01em;
    border: 1px solid transparent;
}

.nv-dprod-status-pill::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: currentColor;
}

.nv-dprod-status-pill.is-sandbox {
    color: var(--nv-warn);
    background: color-mix(in srgb, var(--nv-warn) 12%, transparent);
    border-color: color-mix(in srgb, var(--nv-warn) 28%, transparent);
}

.nv-dprod-status-pill.is-review {
    color: var(--nv-good);
    background: color-mix(in srgb, var(--nv-good) 12%, transparent);
    border-color: color-mix(in srgb, var(--nv-good) 28%, transparent);
}

.nv-dprod-meta-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dprod-meta-chip code {
    font-family: var(--nv-mono, ui-monospace, SFMono-Regular, Menlo, monospace);
    font-size: 11px;
    color: var(--nv-ink);
}

.nv-dprod-banner__title {
    margin: 0;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
    line-height: 1.25;
}

.nv-dprod-banner__note {
    margin: 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.55;
    max-width: 780px;
}

.nv-dprod-banner__note code {
    font-family: var(--nv-mono, ui-monospace, SFMono-Regular, Menlo, monospace);
    font-size: 12px;
    padding: 1px 6px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}

.nv-dprod-banner__ref {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    padding: 10px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dprod-banner__ref strong {
    color: var(--nv-ink);
    font-weight: 600;
}

.nv-dprod-banner__ref[hidden] {
    display: none !important;
}

/* 2. 2-Column Clean Layout */
.nv-dprod-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
    gap: 18px;
    align-items: start;
}

@media (max-width: 1020px) {
    .nv-dprod-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dprod-col {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Cards */
.nv-dprod-card {
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 18px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.nv-dprod-card__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.nv-dprod-card__title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-dprod-card__sub {
    margin: 4px 0 0;
    font-size: 13px;
    color: var(--nv-muted);
    line-height: 1.45;
}

/* Application Form */
.nv-dprod-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dprod-form[hidden] {
    display: none !important;
}

.nv-dprod-field-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}

@media (max-width: 640px) {
    .nv-dprod-field-row {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dprod-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nv-dprod-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.nv-dprod-hint {
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}

.nv-dprod-input,
.nv-dprod-select,
.nv-dprod-textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid var(--nv-line);
    border-radius: 11px;
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font: 500 13.5px/1.4 var(--nv-font, inherit);
    padding: 10px 12px;
    transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
}

.nv-dprod-input:focus,
.nv-dprod-select:focus,
.nv-dprod-textarea:focus {
    outline: none;
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px color-mix(in srgb, var(--nv-accent) 16%, transparent);
    background: var(--nv-card);
}

.nv-dprod-textarea {
    min-height: 104px;
    resize: vertical;
}

/* Product checkboxes grid */
.nv-dprod-products {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

@media (max-width: 520px) {
    .nv-dprod-products {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dprod-check-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 11px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    cursor: pointer;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    transition: border-color 0.15s ease, background-color 0.15s ease;
    user-select: none;
}

.nv-dprod-check-card:hover {
    border-color: var(--nv-accent);
}

.nv-dprod-check-card input {
    width: 16px;
    height: 16px;
    margin: 0;
    accent-color: var(--nv-accent);
    flex: 0 0 auto;
    cursor: pointer;
}

/* Compliance checkbox */
.nv-dprod-compliance {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
    cursor: pointer;
    font-size: 13px;
    line-height: 1.45;
    color: var(--nv-ink);
}

.nv-dprod-compliance input {
    width: 17px;
    height: 17px;
    margin: 2px 0 0;
    accent-color: var(--nv-accent);
    flex: 0 0 auto;
    cursor: pointer;
}

/* Form error banner */
.nv-dprod-error {
    padding: 10px 14px;
    border-radius: 11px;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-bad);
    background: color-mix(in srgb, var(--nv-bad) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--nv-bad) 28%, transparent);
}

.nv-dprod-error[hidden] {
    display: none !important;
}

/* Buttons */
.nv-dprod-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding-top: 4px;
}

.nv-dprod-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 40px;
    padding: 0 18px;
    border-radius: 999px;
    font: 600 13px/1 var(--nv-font, inherit);
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: opacity 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
    white-space: nowrap;
}

.nv-dprod-btn--primary {
    background: var(--nv-accent);
    color: var(--nv-accent-ink, #ffffff);
}

.nv-dprod-btn--primary:hover {
    opacity: 0.92;
}

.nv-dprod-btn--primary:disabled {
    opacity: 0.55;
    cursor: not-allowed;
}

.nv-dprod-btn--ghost {
    background: var(--nv-card-2);
    color: var(--nv-ink);
    border-color: var(--nv-line);
}

.nv-dprod-btn--ghost:hover {
    border-color: var(--nv-accent);
}

.nv-dprod-btn--sm {
    height: 32px;
    padding: 0 12px;
    font-size: 12px;
}

/* Submitted Summary View */
.nv-dprod-summary {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.nv-dprod-summary[hidden] {
    display: none !important;
}

.nv-dprod-summary__banner {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 14px;
    background: color-mix(in srgb, var(--nv-good) 10%, transparent);
    border: 1px solid color-mix(in srgb, var(--nv-good) 26%, transparent);
}

.nv-dprod-summary__icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--nv-good);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
}

.nv-dprod-summary__banner h4 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dprod-summary__banner p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-dprod-dl {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin: 0;
}

@media (max-width: 560px) {
    .nv-dprod-dl {
        grid-template-columns: minmax(0, 1fr);
    }
}

.nv-dprod-dl__item {
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    min-width: 0;
}

.nv-dprod-dl__item--full {
    grid-column: 1 / -1;
}

.nv-dprod-dl__item dt {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-muted);
    margin: 0 0 4px;
}

.nv-dprod-dl__item dd {
    margin: 0;
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-word;
    line-height: 1.45;
}

.nv-dprod-dl__item dd.is-mono {
    font-family: var(--nv-mono, ui-monospace, SFMono-Regular, Menlo, monospace);
    font-size: 12px;
    font-weight: 500;
}

/* Right Column: Readiness Card */
.nv-dprod-progress-wrap {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.nv-dprod-progress-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-dprod-progress-meta strong {
    color: var(--nv-ink);
    font-weight: 700;
}

.nv-dprod-progress-pct {
    font-family: var(--nv-mono, ui-monospace, SFMono-Regular, Menlo, monospace);
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-dprod-meter {
    height: 9px;
    width: 100%;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    overflow: hidden;
}

.nv-dprod-meter__fill {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: var(--nv-accent);
    transition: width 0.3s ease, background-color 0.25s ease;
}

.nv-dprod-meter__fill.is-complete {
    background: var(--nv-good);
}

.nv-dprod-steps {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.nv-dprod-step {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-dprod-step__left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    flex: 1;
}

.nv-dprod-step__dot {
    width: 20px;
    height: 20px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    border: 1.5px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-muted);
}

.nv-dprod-step.is-done .nv-dprod-step__dot {
    background: var(--nv-good);
    border-color: var(--nv-good);
    color: #ffffff;
}

.nv-dprod-step__title {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    line-height: 1.35;
}

.nv-dprod-step.is-done .nv-dprod-step__title {
    color: var(--nv-muted);
}

.nv-dprod-step__link {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-accent);
    text-decoration: none;
    white-space: nowrap;
}

.nv-dprod-step__link:hover {
    text-decoration: underline;
}

.nv-dprod-step__done-tag {
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-good);
    white-space: nowrap;
}

/* NGN Funding Check Mini-Row */
.nv-dprod-wallet {
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: 16px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
}

.nv-dprod-wallet__info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.nv-dprod-wallet__label {
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}

.nv-dprod-wallet__bal {
    font-size: 19px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}

.nv-dprod-wallet__sub {
    font-size: 12px;
    color: var(--nv-muted);
}

/* 3-Step Timeline */
.nv-dprod-timeline {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.nv-dprod-tstep {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.nv-dprod-tstep__num {
    width: 26px;
    height: 26px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    margin-top: 1px;
}

.nv-dprod-tstep__body h4 {
    margin: 0;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.35;
}

.nv-dprod-tstep__body p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.5;
}

.nv-dprod-tstep__body code {
    font-family: var(--nv-mono, ui-monospace, SFMono-Regular, Menlo, monospace);
    font-size: 11.5px;
    padding: 1px 5px;
    border-radius: 5px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}
</style>

<div class="nv-dprod-page" id="nv-dprod-root">
    <?php $dprodIsPreview = (trim((string) ($nvDevApi['endpoint_base'] ?? '')) === ''); ?>

    <?php if ($dprodStatusRaw === 'Approved'): ?>
        <div class="nv-dprod-card" style="padding:16px 20px;border-color:rgba(16,185,129,.38);background:rgba(16,185,129,.08);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px" role="status">
            <div>
                <strong style="font-size:15px;color:var(--nv-ink)">Production access approved</strong>
                <div style="font-size:13px;color:var(--nv-muted);margin-top:2px">Live mode is unlocked in the top bar switch and <code>nv_live_</code> keys are enabled on API keys.</div>
            </div>
            <button type="button" class="nv-dev-btn-3d" id="nv-dprod-switch-live" style="height:36px;padding:0 16px">Switch to Live mode</button>
        </div>
    <?php elseif ($dprodStatusRaw === 'More information needed'): ?>
        <div class="nv-dprod-card" style="padding:16px 20px;border-color:rgba(245,158,11,.42);background:rgba(245,158,11,.08)" role="alert">
            <strong style="font-size:14.5px;color:var(--nv-ink)">More information needed</strong>
            <p style="margin:4px 0 10px;font-size:13px;color:var(--nv-muted)">Compliance requested confirmation of your director ID and live callback URL before approving production keys.</p>
            <form id="nv-dprod-reply-form" style="display:flex;gap:8px;flex-wrap:wrap">
                <input type="text" id="nv-dprod-reply-input" placeholder="Paste document link or reply to Compliance..." required style="flex:1;min-width:220px;height:36px;padding:0 12px;border-radius:10px;border:1px solid var(--nv-line-2);background:var(--nv-card);color:var(--nv-ink);font-size:13px">
                <button type="submit" class="nv-dev-btn-3d" style="height:36px;padding:0 16px">Send reply</button>
            </form>
        </div>
    <?php elseif ($dprodStatusRaw === 'Rejected'): ?>
        <div class="nv-dprod-card" style="padding:16px 20px;border-color:rgba(239,68,68,.38);background:rgba(239,68,68,.08);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px" role="alert">
            <div>
                <strong style="font-size:14.5px;color:var(--nv-ink)">Application rejected</strong>
                <div style="font-size:13px;color:var(--nv-muted);margin-top:2px">Reason: Website URL could not be verified. Update your business website and re-apply.</div>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-nv-prod-sim="Not requested" style="height:34px;padding:0 14px">Re-apply</button>
        </div>
    <?php endif; ?>

    <?php if ($dprodIsPreview): ?>
        <div class="nv-dprod-card" style="padding:13px 18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;border:1px dashed rgba(255,138,0,.45);background:rgba(255,138,0,.06)" aria-label="Preview compliance review switcher">
            <div style="font-size:12.5px;color:var(--nv-ink)">
                <strong>Preview review control:</strong> Current status is <code><?= $dprodEsc($dprodStatusRaw) ?></code>. Switch state to test the full approval lifecycle (hidden when live backend is connected).
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px">
                <?php foreach (['Not requested' => 'Not requested', 'In review' => 'In review', 'More information needed' => 'More info', 'Approved' => 'Approve (Unlock Live)', 'Rejected' => 'Reject'] as $psVal => $psLbl): ?>
                    <?php $psOn = (strcasecmp($dprodStatusRaw, $psVal) === 0); ?>
                    <button
                        type="button"
                        data-nv-prod-sim="<?= $dprodEsc($psVal) ?>"
                        style="height:28px;padding:0 11px;border-radius:999px;font-size:11.5px;font-weight:600;cursor:pointer;border:1px solid <?= $psOn ? '#FF8A00' : 'var(--nv-line-2)' ?>;background:<?= $psOn ? '#FF8A00' : 'var(--nv-card)' ?>;color:<?= $psOn ? '#fff' : 'var(--nv-ink)' ?>">
                        <?= $dprodEsc($psLbl) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- 1. Top Environment Status Banner -->
    <section class="nv-dprod-banner" aria-labelledby="nv-dprod-heading">
        <div class="nv-dprod-banner__top">
            <div class="nv-dprod-banner__left">
                <div class="nv-dprod-banner__pills">
                    <span class="nv-dprod-status-pill is-sandbox" id="nv-dprod-status-pill">Sandbox only</span>
                    <span class="nv-dprod-meta-chip"><?= $dprodEsc($dprodOrg) ?></span>
                    <span class="nv-dprod-meta-chip"><?= $dprodEsc($dprodPlan) ?> &middot; <?= $dprodRpm ?> req/min</span>
                </div>
                <h1 class="nv-dprod-banner__title" id="nv-dprod-heading">Go live with NESVRA Production API</h1>
                <p class="nv-dprod-banner__note">
                    Sandbox keys (<code>nv_test_</code>) never charge real NGN. Once approved, <code>nv_live_</code> keys unlock in API keys &amp; apps and live orders debit your NGN API wallet.
                </p>
            </div>
        </div>
        <div class="nv-dprod-banner__ref" id="nv-dprod-banner-ref" hidden>
            <span>Reference: <strong id="nv-dprod-banner-ref-id"></strong></span>
            <span>&middot;</span>
            <span>Submitted: <strong id="nv-dprod-banner-ref-time"></strong></span>
            <span>&middot;</span>
            <span>Review SLA: <strong>Under 24 hours</strong></span>
        </div>
    </section>

    <!-- 2. 2-Column Clean Layout -->
    <div class="nv-dprod-grid">

        <!-- Left Column: Production Access Application Card -->
        <div class="nv-dprod-col">
            <section class="nv-dprod-card" aria-labelledby="nv-dprod-app-heading">
                <div class="nv-dprod-card__head">
                    <div>
                        <h2 class="nv-dprod-card__title" id="nv-dprod-app-heading">Production access application</h2>
                        <p class="nv-dprod-card__sub" id="nv-dprod-app-sub">
                            Share your live application details so our engineering team can unlock <code>nv_live_</code> keys for <?= $dprodEsc($dprodOrg) ?>.
                        </p>
                    </div>
                </div>

                <!-- Application Form -->
                <form class="nv-dprod-form" id="nv-dprod-form" novalidate>
                    <div class="nv-dprod-error" id="nv-dprod-error" role="alert" hidden></div>

                    <div class="nv-dprod-field-row">
                        <div class="nv-dprod-field">
                            <label class="nv-dprod-label" for="nv-dprod-app">Application to promote</label>
                            <select class="nv-dprod-select" id="nv-dprod-app" name="app_id" required>
                                <?php if (count($dprodApps) === 0): ?>
                                    <option value="">No applications found</option>
                                <?php else: ?>
                                    <?php foreach ($dprodApps as $app):
                                        $appId     = (string) ($app['id'] ?? '');
                                        $appName   = (string) ($app['name'] ?? $appId);
                                        $appStatus = (string) ($app['status'] ?? '');
                                    ?>
                                        <option value="<?= $dprodEsc($appId) ?>">
                                            <?= $dprodEsc($appName) ?> (<?= $dprodEsc($appId) ?><?= $appStatus !== '' ? ' - ' . $dprodEsc($appStatus) : '' ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="nv-dprod-field">
                            <label class="nv-dprod-label" for="nv-dprod-volume">Expected monthly order volume</label>
                            <select class="nv-dprod-select" id="nv-dprod-volume" name="monthly_volume" required>
                                <?php foreach ($dprodVolumeOptions as $val => $label): ?>
                                    <option value="<?= $dprodEsc($val) ?>"<?= $val === '1,000 - 10,000' ? ' selected' : '' ?>>
                                        <?= $dprodEsc($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="nv-dprod-field">
                        <span class="nv-dprod-label">Primary products</span>
                        <div class="nv-dprod-products" role="group" aria-label="Primary products">
                            <?php foreach ($dprodProducts as $idx => $prod): ?>
                                <label class="nv-dprod-check-card">
                                    <input
                                        type="checkbox"
                                        name="products"
                                        value="<?= $dprodEsc($prod) ?>"
                                        <?= $idx < 2 ? 'checked' : '' ?>
                                    >
                                    <span><?= $dprodEsc($prod) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <span class="nv-dprod-hint">Select at least one product line you plan to sell or distribute in production.</span>
                    </div>

                    <div class="nv-dprod-field">
                        <label class="nv-dprod-label" for="nv-dprod-webhook">Production HTTPS webhook URL</label>
                        <input
                            type="url"
                            class="nv-dprod-input"
                            id="nv-dprod-webhook"
                            name="webhook_url"
                            placeholder="https://api.yourdomain.com/webhooks/nesvra"
                            value="<?= $dprodEsc($dprodDefaultWebhookUrl) ?>"
                            required
                        >
                        <span class="nv-dprod-hint">Must use HTTPS and return HTTP 200 after verifying the <code>X-Nesvra-Signature</code> header.</span>
                    </div>

                    <div class="nv-dprod-field">
                        <label class="nv-dprod-label" for="nv-dprod-usecase">
                            <span>Plain-English use case</span>
                            <span class="nv-dprod-hint" id="nv-dprod-char-count">0 / 20 min chars</span>
                        </label>
                        <textarea
                            class="nv-dprod-textarea"
                            id="nv-dprod-usecase"
                            name="use_case"
                            minlength="20"
                            placeholder="Explain how your customers buy or receive products through your app (for example: instant MTN/Airtel data top-ups and Amazon gift cards inside our Nigerian mobile wallet)."
                            required
                        ></textarea>
                    </div>

                    <label class="nv-dprod-compliance" for="nv-dprod-compliance">
                        <input type="checkbox" id="nv-dprod-compliance" name="compliance_confirmed" required>
                        <span>I have tested idempotent orders and HMAC webhook verification in sandbox</span>
                    </label>

                    <div class="nv-dprod-actions">
                        <span class="nv-dprod-hint">
                            Contact email: <strong><?= $dprodEsc($dprodEmail !== '' ? $dprodEmail : 'Workspace owner') ?></strong>
                        </span>
                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            <button type="button" class="nv-dprod-btn nv-dprod-btn--ghost" id="nv-dprod-cancel-edit" hidden>Cancel</button>
                            <button type="submit" class="nv-dprod-btn nv-dprod-btn--primary" id="nv-dprod-submit">
                                Submit for production review
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Submitted Summary Card -->
                <div class="nv-dprod-summary" id="nv-dprod-summary" hidden>
                    <div class="nv-dprod-summary__banner">
                        <span class="nv-dprod-summary__icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </span>
                        <div>
                            <h4>Application submitted and under review</h4>
                            <p>Our engineering team is reviewing your webhook endpoint and business use case. You will receive an email at <strong><?= $dprodEsc($dprodEmail !== '' ? $dprodEmail : 'your account email') ?></strong> as soon as <code>nv_live_</code> keys are enabled.</p>
                        </div>
                    </div>

                    <dl class="nv-dprod-dl" id="nv-dprod-summary-dl"></dl>

                    <div class="nv-dprod-actions">
                        <a href="index.php?page=keys" class="nv-dprod-btn nv-dprod-btn--ghost">Open API keys &amp; apps</a>
                        <button type="button" class="nv-dprod-btn nv-dprod-btn--primary" id="nv-dprod-edit-btn">Update request</button>
                    </div>
                </div>
            </section>
        </div>

        <!-- Right Column: Go-Live Readiness, NGN Funding Check, and What Happens Next -->
        <div class="nv-dprod-col">

            <!-- Readiness Card -->
            <section class="nv-dprod-card" aria-labelledby="nv-dprod-ready-heading">
                <div class="nv-dprod-card__head">
                    <div>
                        <h2 class="nv-dprod-card__title" id="nv-dprod-ready-heading">Go-live readiness</h2>
                        <p class="nv-dprod-card__sub">Synced with your integration checklist in sandbox.</p>
                    </div>
                    <a href="index.php?page=checklist" class="nv-dprod-btn nv-dprod-btn--ghost nv-dprod-btn--sm">Open full checklist</a>
                </div>

                <div class="nv-dprod-progress-wrap">
                    <div class="nv-dprod-progress-meta">
                        <span id="nv-dprod-ready-count"><strong><?= $dprodReqDone ?> of <?= $dprodReqTotal ?></strong> required steps completed</span>
                        <span class="nv-dprod-progress-pct" id="nv-dprod-ready-pct"><?= $dprodReqPct ?>%</span>
                    </div>
                    <div
                        class="nv-dprod-meter"
                        role="progressbar"
                        id="nv-dprod-ready-bar"
                        aria-label="Required go-live steps completed"
                        aria-valuemin="0"
                        aria-valuemax="<?= $dprodReqTotal ?>"
                        aria-valuenow="<?= $dprodReqDone ?>"
                    >
                        <span
                            class="nv-dprod-meter__fill<?= ($dprodReqTotal > 0 && $dprodReqDone >= $dprodReqTotal) ? ' is-complete' : '' ?>"
                            id="nv-dprod-ready-fill"
                            style="width: <?= $dprodReqPct ?>%"
                        ></span>
                    </div>
                </div>

                <ul class="nv-dprod-steps" id="nv-dprod-steps-list">
                    <?php foreach ($dprodRequiredSteps as $step):
                        $sId    = (string) ($step['id'] ?? '');
                        $sTitle = (string) ($step['title'] ?? '');
                        $sPage  = (string) ($step['page'] ?? 'overview');
                        $sTab   = trim((string) ($step['tab'] ?? ''));
                        $sDone  = !empty($step['done']);
                        $sHref  = 'index.php?page=' . rawurlencode($sPage) . ($sTab !== '' ? '&tab=' . rawurlencode($sTab) : '');
                    ?>
                        <li class="nv-dprod-step<?= $sDone ? ' is-done' : '' ?>" data-step-id="<?= $dprodEsc($sId) ?>">
                            <div class="nv-dprod-step__left">
                                <span class="nv-dprod-step__dot" aria-hidden="true">
                                    <?php if ($sDone): ?>
                                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg>
                                    <?php endif; ?>
                                </span>
                                <span class="nv-dprod-step__title"><?= $dprodEsc($sTitle) ?></span>
                            </div>
                            <?php if ($sDone): ?>
                                <span class="nv-dprod-step__done-tag">Done</span>
                            <?php elseif ($sPage === 'production'): ?>
                                <a href="#nv-dprod-form" class="nv-dprod-step__link">Complete</a>
                            <?php else: ?>
                                <a href="<?= $dprodEsc($sHref) ?>" class="nv-dprod-step__link">Complete</a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>

            <!-- NGN Funding Check Mini-Row -->
            <section class="nv-dprod-wallet" aria-label="NGN API wallet balance">
                <div class="nv-dprod-wallet__info">
                    <span class="nv-dprod-wallet__label">NGN API wallet balance</span>
                    <span class="nv-dprod-wallet__bal"><?= $dprodEsc($dprodWalletFmt) ?></span>
                    <span class="nv-dprod-wallet__sub">Live orders debit this wallet automatically in <?= $dprodEsc($dprodWalletCode) ?>.</span>
                </div>
                <a href="index.php?page=billing" class="nv-dprod-btn nv-dprod-btn--ghost nv-dprod-btn--sm">Fund NGN wallet</a>
            </section>

            <!-- What Happens After You Submit -->
            <section class="nv-dprod-card" aria-labelledby="nv-dprod-next-heading">
                <div class="nv-dprod-card__head">
                    <div>
                        <h2 class="nv-dprod-card__title" id="nv-dprod-next-heading">What happens after you submit?</h2>
                        <p class="nv-dprod-card__sub">Clear, predictable steps from review to your first live order.</p>
                    </div>
                </div>

                <ol class="nv-dprod-timeline">
                    <li class="nv-dprod-tstep">
                        <span class="nv-dprod-tstep__num">1</span>
                        <div class="nv-dprod-tstep__body">
                            <h4>Compliance &amp; webhook check (&lt; 24h)</h4>
                            <p>Our engineering team verifies your HTTPS webhook and business details.</p>
                        </div>
                    </li>
                    <li class="nv-dprod-tstep">
                        <span class="nv-dprod-tstep__num">2</span>
                        <div class="nv-dprod-tstep__body">
                            <h4><code>nv_live_</code> keys unlocked</h4>
                            <p>Generate live keys under API keys &amp; apps and switch <code>NESVRA_BASE_URL</code> to <code>https://api.nesvra.com/v1</code>.</p>
                        </div>
                    </li>
                    <li class="nv-dprod-tstep">
                        <span class="nv-dprod-tstep__num">3</span>
                        <div class="nv-dprod-tstep__body">
                            <h4>Real-time NGN settlement</h4>
                            <p>Live <code>POST /v1/orders</code> calls debit your NGN API wallet automatically.</p>
                        </div>
                    </li>
                </ol>
            </section>

        </div>
    </div>
</div>

<script>
(() => {
    'use strict';

    const BOOT = <?= $dprodBootstrapJson ?>;
    const PROD_STORAGE_KEY = 'nv_dev_prod_req_v1';
    const CHECKLIST_STORAGE_KEY = 'nv_dev_checklist_v1';

    const statusPillEl = document.getElementById('nv-dprod-status-pill');
    const bannerRefEl = document.getElementById('nv-dprod-banner-ref');
    const bannerRefIdEl = document.getElementById('nv-dprod-banner-ref-id');
    const bannerRefTimeEl = document.getElementById('nv-dprod-banner-ref-time');

    const formEl = document.getElementById('nv-dprod-form');
    const summaryEl = document.getElementById('nv-dprod-summary');
    const summaryDlEl = document.getElementById('nv-dprod-summary-dl');
    const errorEl = document.getElementById('nv-dprod-error');
    const submitBtn = document.getElementById('nv-dprod-submit');
    const editBtn = document.getElementById('nv-dprod-edit-btn');
    const cancelEditBtn = document.getElementById('nv-dprod-cancel-edit');

    const appSelect = document.getElementById('nv-dprod-app');
    const volumeSelect = document.getElementById('nv-dprod-volume');
    const webhookInput = document.getElementById('nv-dprod-webhook');
    const usecaseInput = document.getElementById('nv-dprod-usecase');
    const charCountEl = document.getElementById('nv-dprod-char-count');
    const complianceInput = document.getElementById('nv-dprod-compliance');

    const readyCountEl = document.getElementById('nv-dprod-ready-count');
    const readyPctEl = document.getElementById('nv-dprod-ready-pct');
    const readyBarEl = document.getElementById('nv-dprod-ready-bar');
    const readyFillEl = document.getElementById('nv-dprod-ready-fill');
    const stepsListEl = document.getElementById('nv-dprod-steps-list');

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function readJsonStorage(key) {
        try {
            const raw = localStorage.getItem(key);
            if (!raw) return null;
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    }

    function writeJsonStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch (e) {}
    }

    /**
     * Reads nv_dev_checklist_v1 supporting both:
     * - id -> boolean map (e.g. { "ck-app": true, "ck-webhook": false })
     * - array of completed IDs or objects (e.g. ["ck-app", "ck-secret"] or [{ id: "ck-app", done: true }])
     */
    function getChecklistDoneMap() {
        const map = {};
        const items = Array.isArray(BOOT.checklist) ? BOOT.checklist : [];
        items.forEach((item) => {
            if (item && item.id) {
                map[item.id] = Boolean(item.done);
            }
        });

        const saved = readJsonStorage(CHECKLIST_STORAGE_KEY);
        if (Array.isArray(saved)) {
            const doneSet = new Set();
            let hasObjectEntries = false;
            saved.forEach((entry) => {
                if (typeof entry === 'string') {
                    doneSet.add(entry);
                } else if (entry && typeof entry === 'object' && entry.id) {
                    hasObjectEntries = true;
                    map[String(entry.id)] = Boolean(entry.done);
                }
            });
            if (!hasObjectEntries) {
                Object.keys(map).forEach((id) => {
                    map[id] = doneSet.has(id);
                });
            }
        } else if (saved && typeof saved === 'object') {
            Object.keys(saved).forEach((id) => {
                map[id] = Boolean(saved[id]);
            });
        }
        return map;
    }

    function markProdChecklistDone() {
        const map = getChecklistDoneMap();
        map['step-golive'] = true;
        writeJsonStorage(CHECKLIST_STORAGE_KEY, map);
        document.cookie = 'nv_dev_prod_status=' + encodeURIComponent('In review') + '; path=/; max-age=2592000; SameSite=Lax';
        if (window.nvDevEnvBar && typeof window.nvDevEnvBar.markProgress === 'function') {
            window.nvDevEnvBar.markProgress('step-golive');
        }
        renderReadiness();
    }

    document.querySelectorAll('[data-nv-prod-sim]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextStatus = btn.getAttribute('data-nv-prod-sim') || 'Not requested';
            document.cookie = 'nv_dev_prod_status=' + encodeURIComponent(nextStatus) + '; path=/; max-age=2592000; SameSite=Lax';
            if (nextStatus !== 'Approved') {
                document.cookie = 'nv_dev_env=test; path=/; max-age=2592000; SameSite=Lax';
            }
            window.location.reload();
        });
    });

    const switchLiveBtn = document.getElementById('nv-dprod-switch-live');
    if (switchLiveBtn) {
        switchLiveBtn.addEventListener('click', () => {
            document.cookie = 'nv_dev_env=live; path=/; max-age=2592000; SameSite=Lax';
            window.location.href = 'index.php?page=overview&env=live';
        });
    }

    const replyForm = document.getElementById('nv-dprod-reply-form');
    if (replyForm) {
        replyForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = String((document.getElementById('nv-dprod-reply-input') || {}).value || '').trim();
            if (!msg) return;
            if (window.nvDevApi) await window.nvDevApi.dispatch('production.reply', { message: msg });
            document.cookie = 'nv_dev_prod_status=' + encodeURIComponent('In review') + '; path=/; max-age=2592000; SameSite=Lax';
            window.location.reload();
        });
    }

    function renderReadiness() {
        const items = Array.isArray(BOOT.checklist) ? BOOT.checklist : [];
        const required = items.filter((item) => Boolean(item && item.required));
        const doneMap = getChecklistDoneMap();

        let doneCount = 0;
        const rowsHtml = required.map((step) => {
            const id = String(step.id || '');
            const title = String(step.title || '');
            const page = String(step.page || 'overview');
            const tab = String(step.tab || '').trim();
            const isDone = Boolean(doneMap[id]);
            if (isDone) doneCount++;

            const href = page === 'production'
                ? '#nv-dprod-form'
                : ('index.php?page=' + encodeURIComponent(page) + (tab ? '&tab=' + encodeURIComponent(tab) : ''));

            const checkIcon = isDone
                ? '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg>'
                : '';

            const actionHtml = isDone
                ? '<span class="nv-dprod-step__done-tag">Done</span>'
                : '<a href="' + esc(href) + '" class="nv-dprod-step__link">Complete</a>';

            return (
                '<li class="nv-dprod-step' + (isDone ? ' is-done' : '') + '" data-step-id="' + esc(id) + '">' +
                    '<div class="nv-dprod-step__left">' +
                        '<span class="nv-dprod-step__dot" aria-hidden="true">' + checkIcon + '</span>' +
                        '<span class="nv-dprod-step__title">' + esc(title) + '</span>' +
                    '</div>' +
                    actionHtml +
                '</li>'
            );
        }).join('');

        const total = required.length;
        const pct = total > 0 ? Math.round((doneCount / total) * 100) : 0;

        if (stepsListEl) stepsListEl.innerHTML = rowsHtml;
        if (readyCountEl) {
            readyCountEl.innerHTML = '<strong>' + esc(doneCount) + ' of ' + esc(total) + '</strong> required steps completed';
        }
        if (readyPctEl) readyPctEl.textContent = pct + '%';
        if (readyBarEl) {
            readyBarEl.setAttribute('aria-valuemax', String(total));
            readyBarEl.setAttribute('aria-valuenow', String(doneCount));
        }
        if (readyFillEl) {
            readyFillEl.style.width = pct + '%';
            readyFillEl.classList.toggle('is-complete', total > 0 && doneCount >= total);
        }
    }

    function formatTimestamp(isoString) {
        try {
            const dt = new Date(isoString);
            if (Number.isNaN(dt.getTime())) return String(isoString || '');
            return dt.toLocaleString(undefined, {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            });
        } catch (e) {
            return String(isoString || '');
        }
    }

    function generateRef() {
        const yr = new Date().getFullYear();
        const rand = Math.floor(100000 + Math.random() * 900000);
        return 'PROD-' + yr + '-' + rand;
    }

    function showError(msg) {
        if (!errorEl) return;
        if (!msg) {
            errorEl.hidden = true;
            errorEl.textContent = '';
            return;
        }
        errorEl.textContent = msg;
        errorEl.hidden = false;
    }

    function updateCharCount() {
        if (!usecaseInput || !charCountEl) return;
        const len = usecaseInput.value.trim().length;
        charCountEl.textContent = len >= 20
            ? (len + ' chars (ready)')
            : (len + ' / 20 min chars');
    }

    function getSelectedProducts() {
        if (!formEl) return [];
        return Array.from(formEl.querySelectorAll('input[name="products"]:checked'))
            .map((cb) => String(cb.value || '').trim())
            .filter(Boolean);
    }

    function getAppNameById(appId) {
        const apps = Array.isArray(BOOT.apps) ? BOOT.apps : [];
        const found = apps.find((a) => String(a.id) === String(appId));
        return found ? (found.name + ' (' + found.id + ')') : String(appId || '');
    }

    function populateFormFromSaved(saved) {
        if (!saved || typeof saved !== 'object') return;
        if (appSelect && saved.app_id) appSelect.value = String(saved.app_id);
        if (volumeSelect && saved.monthly_volume) volumeSelect.value = String(saved.monthly_volume);
        if (webhookInput && saved.webhook_url) webhookInput.value = String(saved.webhook_url);
        if (usecaseInput && typeof saved.use_case === 'string') usecaseInput.value = saved.use_case;
        if (complianceInput) complianceInput.checked = Boolean(saved.compliance_confirmed);

        if (formEl && Array.isArray(saved.products)) {
            const set = new Set(saved.products.map(String));
            formEl.querySelectorAll('input[name="products"]').forEach((cb) => {
                cb.checked = set.has(String(cb.value));
            });
        }
        updateCharCount();
    }

    function renderSubmissionState(saved, editing) {
        const hasSubmission = Boolean(saved && typeof saved === 'object' && saved.ref);

        if (statusPillEl) {
            statusPillEl.textContent = hasSubmission ? 'Under review' : 'Sandbox only';
            statusPillEl.classList.toggle('is-review', hasSubmission);
            statusPillEl.classList.toggle('is-sandbox', !hasSubmission);
        }

        if (bannerRefEl) {
            bannerRefEl.hidden = !hasSubmission;
            if (hasSubmission) {
                if (bannerRefIdEl) bannerRefIdEl.textContent = String(saved.ref || '');
                if (bannerRefTimeEl) bannerRefTimeEl.textContent = formatTimestamp(saved.submitted_at);
            }
        }

        if (!hasSubmission || editing) {
            if (formEl) formEl.hidden = false;
            if (summaryEl) summaryEl.hidden = true;
            if (cancelEditBtn) cancelEditBtn.hidden = !hasSubmission;
            if (submitBtn) {
                submitBtn.textContent = hasSubmission ? 'Save updated request' : 'Submit for production review';
            }
            if (hasSubmission) {
                populateFormFromSaved(saved);
            }
            return;
        }

        // Show clean submitted summary card
        if (formEl) formEl.hidden = true;
        if (summaryEl) summaryEl.hidden = false;

        if (summaryDlEl) {
            const productsText = Array.isArray(saved.products) && saved.products.length > 0
                ? saved.products.join(', ')
                : 'None selected';
            summaryDlEl.innerHTML =
                '<div class="nv-dprod-dl__item">' +
                    '<dt>Submission reference</dt>' +
                    '<dd class="is-mono">' + esc(saved.ref) + '</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item">' +
                    '<dt>Submitted at</dt>' +
                    '<dd>' + esc(formatTimestamp(saved.submitted_at)) + '</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item">' +
                    '<dt>Application</dt>' +
                    '<dd>' + esc(saved.app_label || getAppNameById(saved.app_id)) + '</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item">' +
                    '<dt>Expected monthly volume</dt>' +
                    '<dd>' + esc(saved.monthly_volume) + ' orders / month</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item nv-dprod-dl__item--full">' +
                    '<dt>Primary products</dt>' +
                    '<dd>' + esc(productsText) + '</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item nv-dprod-dl__item--full">' +
                    '<dt>Production HTTPS webhook URL</dt>' +
                    '<dd class="is-mono">' + esc(saved.webhook_url) + '</dd>' +
                '</div>' +
                '<div class="nv-dprod-dl__item nv-dprod-dl__item--full">' +
                    '<dt>Use case</dt>' +
                    '<dd>' + esc(saved.use_case) + '</dd>' +
                '</div>';
        }
    }

    if (usecaseInput) {
        usecaseInput.addEventListener('input', updateCharCount);
    }

    if (editBtn) {
        editBtn.addEventListener('click', () => {
            showError('');
            const saved = readJsonStorage(PROD_STORAGE_KEY);
            renderSubmissionState(saved, true);
        });
    }

    if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', () => {
            showError('');
            const saved = readJsonStorage(PROD_STORAGE_KEY);
            renderSubmissionState(saved, false);
        });
    }

    if (formEl) {
        formEl.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            showError('');

            const appId = appSelect ? String(appSelect.value || '').trim() : '';
            const monthlyVolume = volumeSelect ? String(volumeSelect.value || '').trim() : '';
            const products = getSelectedProducts();
            const webhookUrl = webhookInput ? String(webhookInput.value || '').trim() : '';
            const useCase = usecaseInput ? String(usecaseInput.value || '').trim() : '';
            const complianceConfirmed = Boolean(complianceInput && complianceInput.checked);

            if (!appId) {
                showError('Please select an application to promote to production.');
                if (appSelect) appSelect.focus();
                return;
            }
            if (products.length === 0) {
                showError('Please select at least one primary product line.');
                return;
            }
            if (!/^https:\/\/[^\s/$.?#].[^\s]*$/i.test(webhookUrl)) {
                showError('Please enter a valid production HTTPS webhook URL starting with https://.');
                if (webhookInput) webhookInput.focus();
                return;
            }
            if (useCase.length < 20) {
                showError('Please describe your use case in at least 20 characters so our team can review it quickly.');
                if (usecaseInput) usecaseInput.focus();
                return;
            }
            if (!complianceConfirmed) {
                showError('Please confirm that you have tested idempotent orders and HMAC webhook verification in sandbox.');
                if (complianceInput) complianceInput.focus();
                return;
            }

            const existing = readJsonStorage(PROD_STORAGE_KEY);
            const record = {
                ref: (existing && existing.ref) ? String(existing.ref) : generateRef(),
                submitted_at: new Date().toISOString(),
                status: 'Under review',
                org: String(BOOT.org || ''),
                app_id: appId,
                app_label: getAppNameById(appId),
                monthly_volume: monthlyVolume,
                products,
                webhook_url: webhookUrl,
                use_case: useCase,
                compliance_confirmed: true,
            };

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Submitting...';
            }

            try {
                if (window.nvDevApi && typeof window.nvDevApi.dispatch === 'function') {
                    await window.nvDevApi.dispatch('production.request', record);
                }
                writeJsonStorage(PROD_STORAGE_KEY, record);
                markProdChecklistDone();
                renderSubmissionState(record, false);
                if (typeof window.nvToast === 'function') {
                    window.nvToast('Production access request submitted (' + record.ref + ').');
                }
            } catch (err) {
                showError((err && err.message) ? err.message : 'Unable to submit your production request right now.');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                }
            }
        });
    }

    // Initial hydration
    updateCharCount();
    renderReadiness();
    renderSubmissionState(readJsonStorage(PROD_STORAGE_KEY), false);

    // Stay synced if checklist is updated in another tab
    window.addEventListener('storage', (ev) => {
        if (ev.key === CHECKLIST_STORAGE_KEY) {
            renderReadiness();
        } else if (ev.key === PROD_STORAGE_KEY) {
            renderSubmissionState(readJsonStorage(PROD_STORAGE_KEY), false);
        }
    });
})();
</script>
