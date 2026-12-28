<?php

declare(strict_types=1);
/**
 * Partner White-label Custom Domain & DNS (app/partner/pages/domain.php)
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pdom-*.
 */

$pdomE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pdomTenant = function_exists('nv_part_get_tenant')
    ? nv_part_get_tenant()
    : (is_array($nvPartTenant ?? null) ? $nvPartTenant : []);
$pdomDns = function_exists('nv_part_get_domain') ? nv_part_get_domain() : [];

$pdomTenantId   = trim((string) ($pdomDns['tenant_id'] ?? ($pdomTenant['id'] ?? 'TNT-010372')));
$pdomBrand      = trim((string) ($pdomTenant['brand'] ?? 'Storefront'));
$pdomDomain     = strtolower(trim((string) ($pdomDns['domain'] ?? ($pdomTenant['domain'] ?? 'shop.coralmedia.com'))));
$pdomDomStatus  = trim((string) ($pdomDns['domain_status'] ?? ($pdomTenant['domain_status'] ?? 'Pending DNS')));
$pdomSslStatus  = trim((string) ($pdomDns['ssl_status'] ?? ($pdomTenant['ssl_status'] ?? 'Pending DNS')));
$pdomTtl        = trim((string) ($pdomDns['ttl'] ?? 'Auto'));
$pdomFailReason = trim((string) ($pdomDns['failure_reason'] ?? ''));
$pdomLastCheck  = trim((string) ($pdomDns['last_checked_utc'] ?? ''));

$pdomCnameHost     = trim((string) ($pdomDns['cname_host'] ?? ''));
$pdomCnameTarget   = trim((string) ($pdomDns['cname_target'] ?? ''));
$pdomCnameVerified = array_key_exists('cname_verified', $pdomDns)
    ? (bool) $pdomDns['cname_verified']
    : (strcasecmp($pdomDomStatus, 'Verified') === 0 || strcasecmp($pdomDomStatus, 'Active') === 0);

$pdomTxtHost     = trim((string) ($pdomDns['txt_host'] ?? ''));
$pdomTxtTarget   = trim((string) ($pdomDns['txt_value'] ?? ''));
$pdomTxtVerified = array_key_exists('txt_verified', $pdomDns)
    ? (bool) $pdomDns['txt_verified']
    : (strcasecmp($pdomDomStatus, 'Verified') === 0 || strcasecmp($pdomDomStatus, 'Active') === 0);

$pdomIsVerified   = ($pdomCnameVerified && $pdomTxtVerified);
$pdomPendingCount = ($pdomCnameVerified ? 0 : 1) + ($pdomTxtVerified ? 0 : 1);
$pdomIsSslLive    = (strcasecmp($pdomSslStatus, 'Active HTTPS') === 0 || strcasecmp($pdomSslStatus, 'Active') === 0);

$pdomDomPillClass   = $pdomIsVerified ? 'is-good' : (($pdomCnameVerified || $pdomTxtVerified) ? 'is-info' : 'is-warn');
$pdomCnamePillClass = $pdomCnameVerified ? 'is-good' : 'is-warn';
$pdomTxtPillClass   = $pdomTxtVerified ? 'is-good' : 'is-warn';
$pdomSslPillClass   = $pdomIsSslLive ? 'is-good' : ($pdomIsVerified ? 'is-info' : (strcasecmp($pdomSslStatus, 'Failed') === 0 ? 'is-bad' : 'is-warn'));

$pdomStep1State = $pdomIsVerified ? 'is-done' : 'is-current';
$pdomStep2State = $pdomIsSslLive ? 'is-done' : ($pdomIsVerified ? 'is-current' : 'is-pending');
$pdomStep3State = ($pdomIsVerified && $pdomIsSslLive) ? 'is-done' : 'is-pending';

$pdomStep1Meta = $pdomIsVerified ? 'Records verified' : (($pdomCnameVerified || $pdomTxtVerified) ? '1 of 2 records verified' : 'Waiting for DNS propagation');
$pdomStep2Meta = $pdomIsSslLive ? 'TLS certificate issued' : ($pdomIsVerified ? 'Provisioning certificate' : 'Awaiting DNS verification');
$pdomStep3Meta = ($pdomIsVerified && $pdomIsSslLive) ? 'Serving HTTPS traffic' : 'Pending SSL activation';

$pdomPayload = [
    'tenantId'       => $pdomTenantId,
    'brand'          => $pdomBrand,
    'domain'         => $pdomDomain,
    'cnameHost'      => $pdomCnameHost,
    'cnameTarget'    => $pdomCnameTarget,
    'cnameVerified'  => $pdomCnameVerified,
    'txtHost'        => $pdomTxtHost,
    'txtTarget'      => $pdomTxtTarget,
    'txtVerified'    => $pdomTxtVerified,
    'ttl'            => $pdomTtl,
    'sslStatus'      => $pdomSslStatus,
    'sslActive'      => $pdomIsSslLive,
    'failureReason'  => $pdomFailReason,
    'lastCheckedUtc' => $pdomLastCheck,
];
$pdomJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pdom {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pdom-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pdom-head__copy {
    min-width: 0;
    flex: 1 1 320px;
}
.nv-pdom-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pdom-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
    max-width: 68ch;
}
.nv-pdom-head__cta {
    height: 42px;
    padding: 0 20px;
    white-space: nowrap;
}
.nv-pdom-head__cta.is-loading {
    opacity: 0.85;
    cursor: progress;
}
.nv-pdom-spinner {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.35);
    border-top-color: #ffffff;
    animation: nv-pdom-spin 0.7s linear infinite;
    display: none;
    flex: none;
}
.nv-pdom-head__cta.is-loading .nv-pdom-spinner {
    display: inline-block;
}
.nv-pdom-head__cta.is-loading .nv-pdom-btn-ico {
    display: none;
}
@keyframes nv-pdom-spin {
    to { transform: rotate(360deg); }
}

/* Domain & SSL Status Card */
.nv-pdom-topcard {
    display: flex;
    flex-direction: column;
    gap: 20px;
}
.nv-pdom-status-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 18px;
}
.nv-pdom-status-row h2 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: -0.01em;
}
.nv-pdom-status-row small {
    display: block;
    margin-top: 3px;
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-pdom-badges {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pdom-urlchip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 28px;
    padding: 0 11px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pdom-urlchip svg {
    width: 13px;
    height: 13px;
    color: var(--nv-good);
    flex: none;
}
.nv-pdom-urlchip.is-pending svg {
    color: var(--nv-warn);
}

/* Editable Domain Input Bar */
.nv-pdom-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 16px;
    border-radius: 16px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-pdom-form__label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-pdom-form__row {
    display: flex;
    align-items: stretch;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pdom-inputwrap {
    flex: 1 1 280px;
    display: flex;
    align-items: stretch;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    overflow: hidden;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-pdom-inputwrap:focus-within {
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-pdom-inputwrap.is-invalid {
    border-color: var(--nv-bad);
    box-shadow: 0 0 0 3px rgba(217, 45, 32, 0.12);
}
.nv-pdom-scheme {
    display: inline-flex;
    align-items: center;
    padding: 0 12px;
    background: var(--nv-card-2);
    border-right: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-muted);
    white-space: nowrap;
}
.nv-pdom-input {
    flex: 1;
    min-width: 0;
    height: 42px;
    padding: 0 13px;
    border: 0;
    background: transparent;
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 13.5px;
    font-weight: 600;
    outline: none;
}
.nv-pdom-savebtn {
    height: 44px;
    padding: 0 18px;
    white-space: nowrap;
}
.nv-pdom-hint {
    margin: 0;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.4;
}
.nv-pdom-err {
    margin: 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}
.nv-pdom-err[hidden] {
    display: none;
}

/* 3-Stage Visual Stepper */
.nv-pdom-stepper {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    position: relative;
}
.nv-pdom-step {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 15px 16px;
    border-radius: 15px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
    transition: border-color .22s ease, background-color .22s ease, box-shadow .22s ease;
    min-width: 0;
}
.nv-pdom-step.is-done {
    border-color: rgba(10, 143, 94, 0.34);
    background: rgba(10, 143, 94, 0.06);
}
html[data-theme="dark"] .nv-pdom-step.is-done {
    border-color: rgba(52, 211, 153, 0.32);
    background: rgba(16, 185, 129, 0.11);
}
.nv-pdom-step.is-current {
    border-color: rgba(255, 138, 0, 0.42);
    background: rgba(255, 138, 0, 0.06);
    box-shadow: 0 6px 18px -14px rgba(255, 138, 0, 0.45);
}
html[data-theme="dark"] .nv-pdom-step.is-current {
    border-color: rgba(255, 168, 58, 0.4);
    background: rgba(255, 138, 0, 0.12);
}
.nv-pdom-step.is-checking {
    border-color: rgba(43, 91, 255, 0.4);
    background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-pdom-step.is-checking {
    border-color: rgba(96, 165, 250, 0.42);
    background: rgba(43, 91, 255, 0.15);
}
.nv-pdom-step__node {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    flex: none;
    font-size: 13px;
    font-weight: 700;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    border: 1px solid var(--nv-line-2);
    transition: background-color .22s ease, color .22s ease, border-color .22s ease;
}
.nv-pdom-step.is-done .nv-pdom-step__node {
    background: #0a8f5e;
    border-color: #0a8f5e;
    color: #fff;
}
.nv-pdom-step.is-current .nv-pdom-step__node {
    background: #ff8a00;
    border-color: #ff8a00;
    color: #fff;
}
.nv-pdom-step.is-checking .nv-pdom-step__node {
    background: #2b5bff;
    border-color: #2b5bff;
    color: #fff;
}
.nv-pdom-step__node svg {
    width: 16px;
    height: 16px;
    display: none;
}
.nv-pdom-step.is-done .nv-pdom-step__node .nv-pdom-step__num {
    display: none;
}
.nv-pdom-step.is-done .nv-pdom-step__node svg {
    display: block;
}
.nv-pdom-step__body {
    flex: 1;
    min-width: 0;
}
.nv-pdom-step__title {
    margin: 0;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.3;
}
.nv-pdom-step__meta {
    display: block;
    margin-top: 3px;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.35;
}
.nv-pdom-step.is-done .nv-pdom-step__meta {
    color: var(--nv-good);
    font-weight: 600;
}
.nv-pdom-step.is-current .nv-pdom-step__meta {
    color: var(--nv-accent-text, #c26500);
    font-weight: 600;
}
.nv-pdom-step.is-checking .nv-pdom-step__meta {
    color: var(--nv-brand-blue, #2b5bff);
    font-weight: 600;
}
html[data-theme="dark"] .nv-pdom-step.is-checking .nv-pdom-step__meta {
    color: #93c5fd;
}

/* Verification Checking Inline Banner */
.nv-pdom-checking {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1px solid rgba(43, 91, 255, 0.28);
    background: rgba(43, 91, 255, 0.07);
    color: var(--nv-brand-blue, #2b5bff);
    font-size: 12.5px;
    font-weight: 600;
}
.nv-pdom-checking[hidden] {
    display: none;
}
.nv-pdom-fail {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid rgba(217, 45, 32, 0.28);
    background: var(--nv-bad-soft);
    color: var(--nv-bad);
    font-size: 12.5px;
    line-height: 1.45;
}
.nv-pdom-fail[hidden] {
    display: none;
}
.nv-pdom-fail svg {
    width: 16px;
    height: 16px;
    margin-top: 1px;
    flex: none;
}
.nv-pdom-fail b {
    display: block;
    font-weight: 700;
    margin-bottom: 2px;
}
html[data-theme="dark"] .nv-pdom-checking {
    border-color: rgba(147, 197, 253, 0.3);
    background: rgba(43, 91, 255, 0.16);
    color: #93c5fd;
}
.nv-pdom-checking__dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid currentColor;
    border-right-color: transparent;
    animation: nv-pdom-spin 0.75s linear infinite;
    flex: none;
}

/* DNS Records Table */
.nv-pdom-card .nv-table th,
.nv-pdom-card .nv-table td {
    padding-left: 14px;
    padding-right: 14px;
}
.nv-pdom-card .nv-table th:first-child,
.nv-pdom-card .nv-table td:first-child {
    padding-left: 20px;
}
.nv-pdom-card .nv-table th:last-child,
.nv-pdom-card .nv-table td:last-child {
    padding-right: 20px;
}
.nv-pdom-rtype {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 62px;
    height: 26px;
    padding: 0 9px;
    border-radius: 8px;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.03em;
}
.nv-pdom-rtype--cname {
    background: rgba(43, 91, 255, 0.11);
    color: #2b5bff;
}
.nv-pdom-rtype--txt {
    background: rgba(123, 92, 250, 0.12);
    color: #6d4aff;
}
html[data-theme="dark"] .nv-pdom-rtype--cname {
    background: rgba(96, 165, 250, 0.18);
    color: #93c5fd;
}
html[data-theme="dark"] .nv-pdom-rtype--txt {
    background: rgba(167, 139, 250, 0.2);
    color: #c4b5fd;
}
.nv-pdom-mono-cell {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    max-width: 100%;
    min-width: 0;
}
.nv-pdom-code {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 7px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
}
.nv-pdom-mini-copy {
    width: 26px;
    height: 26px;
    border-radius: 7px;
    display: grid;
    place-items: center;
    color: var(--nv-muted);
    background: transparent;
    border: 1px solid transparent;
    flex: none;
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.nv-pdom-mini-copy:hover {
    background: var(--nv-card-2);
    border-color: var(--nv-line-2);
    color: var(--nv-ink);
}
.nv-pdom-mini-copy svg {
    width: 13px;
    height: 13px;
}
.nv-pdom-copybtn {
    height: 32px;
    padding: 0 12px;
    font-size: 12px;
    gap: 5px;
    white-space: nowrap;
}
.nv-pdom-copybtn svg {
    width: 13px;
    height: 13px;
}
.nv-pdom-ttl {
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-muted);
}

/* Cloudflare / DNS Setup Note */
.nv-pdom-note {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    padding: 15px 18px;
    border-radius: 16px;
    border: 1px solid rgba(43, 91, 255, 0.24);
    background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-pdom-note {
    border-color: rgba(147, 197, 253, 0.24);
    background: rgba(43, 91, 255, 0.12);
}
.nv-pdom-note__ico {
    width: 36px;
    height: 36px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    flex: none;
    background: rgba(43, 91, 255, 0.13);
    color: #2b5bff;
}
html[data-theme="dark"] .nv-pdom-note__ico {
    background: rgba(96, 165, 250, 0.2);
    color: #93c5fd;
}
.nv-pdom-note__ico svg {
    width: 18px;
    height: 18px;
}
.nv-pdom-note__body {
    flex: 1;
    min-width: 0;
}
.nv-pdom-note__body b {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pdom-note__body p {
    margin: 4px 0 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--nv-muted);
}
.nv-pdom-note__body strong {
    color: var(--nv-ink-2);
    font-weight: 600;
}

@media (max-width: 960px) {
    .nv-pdom-stepper {
        grid-template-columns: minmax(0, 1fr);
    }
}
@media (max-width: 720px) {
    .nv-pdom-title {
        font-size: 21px;
    }
    .nv-pdom-head__cta {
        width: 100%;
    }
    .nv-pdom-savebtn {
        width: 100%;
    }
}
</style>

<div class="nv-pdom" id="nv-pdom-page">
    <!-- Header -->
    <div class="nv-pdom-head" style="justify-content:flex-end">
        <button type="button" class="nv-pbtn nv-pbtn--add nv-pdom-head__cta" id="nv-pdom-verify-btn">
            <span class="nv-pdom-spinner" aria-hidden="true"></span>
            <svg class="nv-pdom-btn-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                <polyline points="9 12 11 14 15 10"/>
            </svg>
            <span id="nv-pdom-verify-label">Verify DNS</span>
        </button>
    </div>

    <!-- Domain & SSL Status Card -->
    <section class="nv-card nv-pdom-topcard" aria-label="Domain and SSL status">
        <div class="nv-pdom-status-row">
            <div>
                <h2>Domain &amp; SSL status</h2>
                <small>Tenant ID <span class="nv-mono"><?= $pdomE($pdomTenantId) ?></span> &middot; White-label storefront routing</small>
            </div>
            <div class="nv-pdom-badges">
                <span class="nv-pdom-urlchip <?= $pdomIsSslLive ? '' : 'is-pending' ?>" id="nv-pdom-urlchip">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    <span id="nv-pdom-live-url">https://<?= $pdomE($pdomDomain) ?></span>
                </span>
                <span class="nv-pill <?= $pdomE($pdomDomPillClass) ?>" id="nv-pdom-dom-pill"><?= $pdomE($pdomDomStatus) ?></span>
                <span class="nv-pill <?= $pdomE($pdomSslPillClass) ?>" id="nv-pdom-ssl-pill"><?= $pdomE($pdomSslStatus) ?></span>
            </div>
        </div>

        <!-- Editable Custom Domain Input -->
        <form class="nv-pdom-form" id="nv-pdom-form" novalidate>
            <label class="nv-pdom-form__label" for="nv-pdom-input">Storefront hostname</label>
            <div class="nv-pdom-form__row">
                <div class="nv-pdom-inputwrap" id="nv-pdom-inputwrap">
                    <span class="nv-pdom-scheme" aria-hidden="true">https://</span>
                    <input
                        type="text"
                        id="nv-pdom-input"
                        class="nv-pdom-input"
                        name="domain"
                        value="<?= $pdomE($pdomDomain) ?>"
                        placeholder="shop.yourdomain.com"
                        autocomplete="off"
                        autocapitalize="none"
                        spellcheck="false"
                        aria-describedby="nv-pdom-hint nv-pdom-err">
                </div>
                <button type="submit" class="nv-pbtn nv-pbtn--ghost nv-pdom-savebtn" id="nv-pdom-save-btn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Save domain
                </button>
            </div>
            <p class="nv-pdom-hint" id="nv-pdom-hint">
                Enter a subdomain or root hostname without protocol or trailing path (for example, <span class="nv-mono">shop.coralmedia.com</span>).
            </p>
            <p class="nv-pdom-err" id="nv-pdom-err" role="alert" hidden></p>
        </form>

        <!-- Checking Indicator -->
        <div class="nv-pdom-checking" id="nv-pdom-checking" role="status" aria-live="polite" hidden>
            <span class="nv-pdom-checking__dot" aria-hidden="true"></span>
            <span id="nv-pdom-checking-text">Querying authoritative DNS records for <?= $pdomE($pdomDomain) ?>...</span>
        </div>

        <!-- DNS Failure Banner -->
        <div class="nv-pdom-fail" id="nv-pdom-fail-banner" role="alert"<?= $pdomFailReason === '' ? ' hidden' : '' ?>>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <b>DNS verification issue</b>
                <span id="nv-pdom-fail-text"><?= $pdomE($pdomFailReason) ?></span>
            </div>
        </div>

        <!-- 3-Stage Visual Stepper -->
        <div class="nv-pdom-stepper" role="list" aria-label="Domain setup stages">
            <div class="nv-pdom-step <?= $pdomE($pdomStep1State) ?>" id="nv-pdom-step-1" role="listitem">
                <div class="nv-pdom-step__node" aria-hidden="true">
                    <span class="nv-pdom-step__num">1</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="nv-pdom-step__body">
                    <h3 class="nv-pdom-step__title">1. DNS records</h3>
                    <span class="nv-pdom-step__meta" id="nv-pdom-step-1-meta"><?= $pdomE($pdomStep1Meta) ?></span>
                </div>
            </div>

            <div class="nv-pdom-step <?= $pdomE($pdomStep2State) ?>" id="nv-pdom-step-2" role="listitem">
                <div class="nv-pdom-step__node" aria-hidden="true">
                    <span class="nv-pdom-step__num">2</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="nv-pdom-step__body">
                    <h3 class="nv-pdom-step__title">2. SSL certificate</h3>
                    <span class="nv-pdom-step__meta" id="nv-pdom-step-2-meta"><?= $pdomE($pdomStep2Meta) ?></span>
                </div>
            </div>

            <div class="nv-pdom-step <?= $pdomE($pdomStep3State) ?>" id="nv-pdom-step-3" role="listitem">
                <div class="nv-pdom-step__node" aria-hidden="true">
                    <span class="nv-pdom-step__num">3</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>
                <div class="nv-pdom-step__body">
                    <h3 class="nv-pdom-step__title">3. Live HTTPS</h3>
                    <span class="nv-pdom-step__meta" id="nv-pdom-step-3-meta"><?= $pdomE($pdomStep3Meta) ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- Required DNS Records Table -->
    <section class="nv-card nv-card--flush nv-pdom-card" aria-label="Required DNS records">
        <div class="nv-chead">
            <div>
                <h2>Required DNS records</h2>
                <small>Add both records at your DNS provider for <span class="nv-mono" id="nv-pdom-table-domain"><?= $pdomE($pdomDomain) ?></span></small>
            </div>
            <span class="nv-pill <?= $pdomE($pdomDomPillClass) ?>" id="nv-pdom-table-pill"><?= $pdomIsVerified ? 'All verified' : ($pdomPendingCount . ' pending') ?></span>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Host</th>
                        <th>Target / Value</th>
                        <th>TTL</th>
                        <th>Status</th>
                        <th class="is-right">Copy</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Type">
                            <span class="nv-pdom-rtype nv-pdom-rtype--cname">CNAME</span>
                        </td>
                        <td data-label="Host">
                            <span class="nv-pdom-mono-cell">
                                <code class="nv-pdom-code" id="nv-pdom-cname-host"><?= $pdomE($pdomCnameHost) ?></code>
                                <button type="button" class="nv-pdom-mini-copy" data-pdom-copy-ref="cname-host" title="Copy CNAME host" aria-label="Copy CNAME host">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                </button>
                            </span>
                        </td>
                        <td data-label="Target / Value">
                            <code class="nv-pdom-code" id="nv-pdom-cname-target"><?= $pdomE($pdomCnameTarget) ?></code>
                        </td>
                        <td data-label="TTL">
                            <span class="nv-pdom-ttl"><?= $pdomE($pdomTtl) ?></span>
                        </td>
                        <td data-label="Status">
                            <span class="nv-pill <?= $pdomE($pdomCnamePillClass) ?>" id="nv-pdom-cname-pill"><?= $pdomCnameVerified ? 'Verified' : 'Pending DNS' ?></span>
                        </td>
                        <td class="is-right" data-label="Copy">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost nv-pdom-copybtn" data-pdom-copy-ref="cname-target">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                Copy
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td data-label="Type">
                            <span class="nv-pdom-rtype nv-pdom-rtype--txt">TXT</span>
                        </td>
                        <td data-label="Host">
                            <span class="nv-pdom-mono-cell">
                                <code class="nv-pdom-code" id="nv-pdom-txt-host"><?= $pdomE($pdomTxtHost) ?></code>
                                <button type="button" class="nv-pdom-mini-copy" data-pdom-copy-ref="txt-host" title="Copy TXT host" aria-label="Copy TXT host">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                </button>
                            </span>
                        </td>
                        <td data-label="Target / Value">
                            <code class="nv-pdom-code" id="nv-pdom-txt-target"><?= $pdomE($pdomTxtTarget) ?></code>
                        </td>
                        <td data-label="TTL">
                            <span class="nv-pdom-ttl"><?= $pdomE($pdomTtl) ?></span>
                        </td>
                        <td data-label="Status">
                            <span class="nv-pill <?= $pdomE($pdomTxtPillClass) ?>" id="nv-pdom-txt-pill"><?= $pdomTxtVerified ? 'Verified' : 'Pending DNS' ?></span>
                        </td>
                        <td class="is-right" data-label="Copy">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost nv-pdom-copybtn" data-pdom-copy-ref="txt-target">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                Copy
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Compact DNS Setup Note -->
    <aside class="nv-pdom-note" aria-label="DNS provider tip">
        <span class="nv-pdom-note__ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
        </span>
        <div class="nv-pdom-note__body">
            <b>Cloudflare &amp; DNS propagation tip</b>
            <p>
                If you manage DNS with Cloudflare, set the CNAME proxy toggle to <strong>DNS-only (grey cloud)</strong> during verification so automated SSL certificate issuance completes cleanly. DNS changes usually propagate within 5 to 15 minutes, though some registrars may take longer.
            </p>
        </div>
    </aside>
</div>

<script>
(() => {
    const initial = <?= json_encode($pdomPayload, $pdomJsonFlags) ?>;
    const state = {
        domain: String(initial.domain || ''),
        cnameHost: String(initial.cnameHost || ''),
        cnameTarget: String(initial.cnameTarget || ''),
        cnameVerified: Boolean(initial.cnameVerified),
        txtHost: String(initial.txtHost || ''),
        txtTarget: String(initial.txtTarget || ''),
        txtVerified: Boolean(initial.txtVerified),
        sslStatus: String(initial.sslStatus || 'Pending DNS'),
        sslActive: Boolean(initial.sslActive),
        failureReason: String(initial.failureReason || ''),
        lastCheckedUtc: String(initial.lastCheckedUtc || ''),
        checking: false,
    };

    const formEl = document.getElementById('nv-pdom-form');
    const inputEl = document.getElementById('nv-pdom-input');
    const inputWrapEl = document.getElementById('nv-pdom-inputwrap');
    const errEl = document.getElementById('nv-pdom-err');
    const saveBtn = document.getElementById('nv-pdom-save-btn');
    const verifyBtn = document.getElementById('nv-pdom-verify-btn');
    const verifyLabel = document.getElementById('nv-pdom-verify-label');
    const checkingEl = document.getElementById('nv-pdom-checking');
    const checkingTextEl = document.getElementById('nv-pdom-checking-text');
    const failBannerEl = document.getElementById('nv-pdom-fail-banner');
    const failTextEl = document.getElementById('nv-pdom-fail-text');

    const urlChipEl = document.getElementById('nv-pdom-urlchip');
    const liveUrlEl = document.getElementById('nv-pdom-live-url');
    const domPillEl = document.getElementById('nv-pdom-dom-pill');
    const sslPillEl = document.getElementById('nv-pdom-ssl-pill');
    const tableDomainEl = document.getElementById('nv-pdom-table-domain');
    const tablePillEl = document.getElementById('nv-pdom-table-pill');
    const cnameHostEl = document.getElementById('nv-pdom-cname-host');
    const cnameTargetEl = document.getElementById('nv-pdom-cname-target');
    const cnamePillEl = document.getElementById('nv-pdom-cname-pill');
    const txtHostEl = document.getElementById('nv-pdom-txt-host');
    const txtTargetEl = document.getElementById('nv-pdom-txt-target');
    const txtPillEl = document.getElementById('nv-pdom-txt-pill');

    const step1 = document.getElementById('nv-pdom-step-1');
    const step2 = document.getElementById('nv-pdom-step-2');
    const step3 = document.getElementById('nv-pdom-step-3');
    const step1Meta = document.getElementById('nv-pdom-step-1-meta');
    const step2Meta = document.getElementById('nv-pdom-step-2-meta');
    const step3Meta = document.getElementById('nv-pdom-step-3-meta');

    function extractPrefix(host) {
        const parts = String(host || '').toLowerCase().trim().split('.').filter(Boolean);
        if (parts.length <= 2) return '@';
        parts.pop();
        parts.pop();
        return parts.join('.');
    }

    function applyServerPayload(raw) {
        const d = (raw && typeof raw === 'object' && raw.data && typeof raw.data === 'object') ? raw.data : raw;
        if (!d || typeof d !== 'object') return;
        if (typeof d.domain === 'string' && d.domain.trim()) state.domain = d.domain.trim().toLowerCase();
        if (typeof d.cname_host === 'string' && d.cname_host.trim()) state.cnameHost = d.cname_host.trim();
        if (typeof d.cname_target === 'string' && d.cname_target.trim()) state.cnameTarget = d.cname_target.trim();
        if (typeof d.cname_verified === 'boolean') state.cnameVerified = d.cname_verified;
        if (typeof d.txt_host === 'string' && d.txt_host.trim()) state.txtHost = d.txt_host.trim();
        if (typeof d.txt_value === 'string' && d.txt_value.trim()) state.txtTarget = d.txt_value.trim();
        if (typeof d.txt_verified === 'boolean') state.txtVerified = d.txt_verified;
        if (typeof d.ssl_status === 'string' && d.ssl_status.trim()) {
            state.sslStatus = d.ssl_status.trim();
            state.sslActive = /^active(\s+https)?$/i.test(state.sslStatus);
        }
        if (typeof d.failure_reason === 'string') state.failureReason = d.failure_reason.trim();
        if (typeof d.last_checked_utc === 'string') state.lastCheckedUtc = d.last_checked_utc.trim();
    }

    function validateHostname(raw) {
        const val = String(raw || '').trim().toLowerCase();
        if (!val) {
            return { ok: false, error: 'Enter a hostname such as shop.coralmedia.com.' };
        }
        if (/^https?:\/\//i.test(val) || val.includes('/')) {
            return { ok: false, error: 'Enter the hostname only, without https:// or any path.' };
        }
        if (val.length > 253 || !val.includes('.')) {
            return { ok: false, error: 'Enter a valid domain name containing at least one dot.' };
        }
        const hostRe = /^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/;
        if (!hostRe.test(val)) {
            return { ok: false, error: 'Invalid hostname format. Use letters, numbers, hyphens, and dots only.' };
        }
        return { ok: true, value: val };
    }

    function setError(msg) {
        if (!errEl || !inputWrapEl) return;
        if (msg) {
            errEl.textContent = msg;
            errEl.hidden = false;
            inputWrapEl.classList.add('is-invalid');
        } else {
            errEl.textContent = '';
            errEl.hidden = true;
            inputWrapEl.classList.remove('is-invalid');
        }
    }

    function setPill(el, cls, text) {
        if (!el) return;
        el.className = 'nv-pill ' + cls;
        el.textContent = text;
    }

    function setStep(el, cls, metaEl, metaText) {
        if (el) {
            el.classList.remove('is-done', 'is-current', 'is-pending', 'is-checking');
            el.classList.add(cls);
        }
        if (metaEl) metaEl.textContent = metaText;
    }

    function renderState() {
        const fallbackPrefix = extractPrefix(state.domain);
        const cnameHost = state.cnameHost || fallbackPrefix;
        const txtHost = state.txtHost || (fallbackPrefix === '@' ? '_nesvra-verify' : '_nesvra-verify.' + fallbackPrefix);

        if (liveUrlEl) liveUrlEl.textContent = 'https://' + state.domain;
        if (urlChipEl) urlChipEl.classList.toggle('is-pending', !state.sslActive);
        if (tableDomainEl) tableDomainEl.textContent = state.domain;
        if (cnameHostEl) cnameHostEl.textContent = cnameHost;
        if (cnameTargetEl) cnameTargetEl.textContent = state.cnameTarget;
        if (txtHostEl) txtHostEl.textContent = txtHost;
        if (txtTargetEl) txtTargetEl.textContent = state.txtTarget;

        if (failBannerEl && failTextEl) {
            if (!state.checking && state.failureReason) {
                failTextEl.textContent = state.failureReason;
                failBannerEl.hidden = false;
            } else {
                failTextEl.textContent = '';
                failBannerEl.hidden = true;
            }
        }

        if (state.checking) {
            if (checkingEl) checkingEl.hidden = false;
            if (checkingTextEl) checkingTextEl.textContent = 'Querying authoritative DNS records for ' + state.domain + '...';
            if (verifyBtn) {
                verifyBtn.disabled = true;
                verifyBtn.classList.add('is-loading');
            }
            if (verifyLabel) verifyLabel.textContent = 'Checking DNS...';
            setPill(domPillEl, 'is-info', 'Checking DNS');
            setPill(sslPillEl, 'is-info', 'Waiting');
            setPill(tablePillEl, 'is-info', 'Checking...');
            setPill(cnamePillEl, 'is-info', 'Checking');
            setPill(txtPillEl, 'is-info', 'Checking');
            setStep(step1, 'is-checking', step1Meta, 'Checking CNAME and TXT records');
            setStep(step2, 'is-pending', step2Meta, 'Awaiting DNS verification');
            setStep(step3, 'is-pending', step3Meta, 'Pending SSL activation');
            return;
        }

        if (checkingEl) checkingEl.hidden = true;
        if (verifyBtn) {
            verifyBtn.disabled = false;
            verifyBtn.classList.remove('is-loading');
        }
        if (verifyLabel) verifyLabel.textContent = 'Verify DNS';

        const bothVerified = state.cnameVerified && state.txtVerified;
        const partialVerified = !bothVerified && (state.cnameVerified || state.txtVerified);
        const pendingCount = (state.cnameVerified ? 0 : 1) + (state.txtVerified ? 0 : 1);

        const domCls = bothVerified ? 'is-good' : (partialVerified ? 'is-info' : 'is-warn');
        const sslCls = state.sslActive ? 'is-good' : (bothVerified ? 'is-info' : (/^failed$/i.test(state.sslStatus) ? 'is-bad' : 'is-warn'));
        const domTxt = bothVerified ? 'Verified' : (partialVerified ? 'Partially verified' : 'Pending DNS');
        const sslTxt = state.sslStatus || (state.sslActive ? 'Active HTTPS' : (bothVerified ? 'Issuing SSL' : 'Pending DNS'));

        setPill(domPillEl, domCls, domTxt);
        setPill(sslPillEl, sslCls, sslTxt);
        setPill(tablePillEl, domCls, bothVerified ? 'All verified' : (pendingCount + ' pending'));
        setPill(cnamePillEl, state.cnameVerified ? 'is-good' : 'is-warn', state.cnameVerified ? 'Verified' : 'Pending DNS');
        setPill(txtPillEl, state.txtVerified ? 'is-good' : 'is-warn', state.txtVerified ? 'Verified' : 'Pending DNS');

        setStep(
            step1,
            bothVerified ? 'is-done' : 'is-current',
            step1Meta,
            bothVerified ? 'Records verified' : (partialVerified ? '1 of 2 records verified' : 'Waiting for DNS propagation')
        );
        setStep(
            step2,
            state.sslActive ? 'is-done' : (bothVerified ? 'is-current' : 'is-pending'),
            step2Meta,
            state.sslActive ? 'TLS certificate issued' : (bothVerified ? 'Provisioning certificate' : 'Awaiting DNS verification')
        );
        setStep(
            step3,
            (bothVerified && state.sslActive) ? 'is-done' : 'is-pending',
            step3Meta,
            (bothVerified && state.sslActive) ? 'Serving HTTPS traffic' : 'Pending SSL activation'
        );
    }

    function toast(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function copyVal(text, label) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.copy === 'function') {
            window.nvPartnerUi.copy(text, label);
        }
    }

    if (inputEl) {
        inputEl.addEventListener('input', () => setError(''));
    }

    if (formEl) {
        formEl.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            if (state.checking) return;
            const check = validateHostname(inputEl ? inputEl.value : '');
            if (!check.ok) {
                setError(check.error);
                if (inputEl) inputEl.focus();
                return;
            }
            setError('');
            const nextDomain = check.value;
            const changed = nextDomain !== state.domain;

            if (saveBtn) saveBtn.disabled = true;
            const res = window.nvPartnerApi && typeof window.nvPartnerApi.dispatch === 'function'
                ? await window.nvPartnerApi.dispatch('domain.save', { domain: nextDomain })
                : { ok: true, mode: 'preview' };
            if (saveBtn) saveBtn.disabled = false;

            if (!res || !res.ok) {
                const fieldErr = (window.nvPartnerUi && typeof window.nvPartnerUi.applyFieldErrors === 'function')
                    ? window.nvPartnerUi.applyFieldErrors(formEl, res && res.fieldErrors)
                    : '';
                const msg = fieldErr || (res && res.error) || 'Could not save domain. Please try again.';
                setError(msg);
                toast(msg);
                return;
            }

            state.domain = nextDomain;
            if (changed) {
                const nextPrefix = extractPrefix(nextDomain);
                state.cnameHost = nextPrefix;
                state.txtHost = nextPrefix === '@' ? '_nesvra-verify' : '_nesvra-verify.' + nextPrefix;
                state.cnameVerified = false;
                state.txtVerified = false;
                state.sslStatus = 'Pending DNS';
                state.sslActive = false;
                state.failureReason = '';
            }
            if (res.mode === 'live' && res.data) {
                applyServerPayload(res.data);
            }
            if (inputEl) inputEl.value = state.domain;
            renderState();
            toast(changed
                ? 'Saved ' + state.domain + '. Update your DNS records and click Verify DNS.'
                : 'Domain settings saved for ' + state.domain + '.');
        });
    }

    if (verifyBtn) {
        verifyBtn.addEventListener('click', async () => {
            if (state.checking) return;
            const currentInput = inputEl ? inputEl.value.trim().toLowerCase() : state.domain;
            if (currentInput && currentInput !== state.domain) {
                const check = validateHostname(currentInput);
                if (!check.ok) {
                    setError(check.error);
                    if (inputEl) inputEl.focus();
                    return;
                }
                const nextPrefix = extractPrefix(check.value);
                state.domain = check.value;
                state.cnameHost = nextPrefix;
                state.txtHost = nextPrefix === '@' ? '_nesvra-verify' : '_nesvra-verify.' + nextPrefix;
                if (inputEl) inputEl.value = check.value;
            }
            setError('');
            state.failureReason = '';
            state.checking = true;
            renderState();

            const started = Date.now();
            const res = window.nvPartnerApi && typeof window.nvPartnerApi.dispatch === 'function'
                ? await window.nvPartnerApi.dispatch('domain.verify', { domain: state.domain })
                : { ok: true, mode: 'preview' };

            const elapsed = Date.now() - started;
            const minWait = (res && res.mode === 'preview') ? 850 : 400;
            if (elapsed < minWait) {
                await new Promise((r) => setTimeout(r, minWait - elapsed));
            }

            state.checking = false;
            if (!res || !res.ok) {
                state.failureReason = (res && res.error) || 'DNS verification failed. Check records and retry.';
                renderState();
                toast(state.failureReason);
                return;
            }

            if (res.mode === 'live') {
                applyServerPayload(res.data || {});
                renderState();
                if (state.cnameVerified && state.txtVerified && state.sslActive) {
                    toast('DNS verified for ' + state.domain + '. Active HTTPS is now live.');
                } else if (state.cnameVerified && state.txtVerified) {
                    toast('DNS verified for ' + state.domain + '. SSL status: ' + state.sslStatus + '.');
                } else if (state.cnameVerified || state.txtVerified) {
                    toast(state.failureReason || 'Partial DNS propagation detected. Check the pending record and retry.');
                } else {
                    toast(state.failureReason || 'DNS records are not yet propagated. Please retry shortly.');
                }
                return;
            }

            state.cnameVerified = true;
            state.txtVerified = true;
            state.sslStatus = 'Active HTTPS';
            state.sslActive = true;
            state.failureReason = '';
            renderState();
            toast('DNS verified for ' + state.domain + '. Active HTTPS is now live.');
        });
    }

    document.querySelectorAll('[data-pdom-copy-ref]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const ref = btn.getAttribute('data-pdom-copy-ref') || '';
            const fallbackPrefix = extractPrefix(state.domain);
            const cnameHost = state.cnameHost || fallbackPrefix;
            const txtHost = state.txtHost || (fallbackPrefix === '@' ? '_nesvra-verify' : '_nesvra-verify.' + fallbackPrefix);
            if (ref === 'cname-host') {
                copyVal(cnameHost, 'Copied CNAME host: ' + cnameHost);
            } else if (ref === 'cname-target') {
                copyVal(state.cnameTarget, 'Copied CNAME target: ' + state.cnameTarget);
            } else if (ref === 'txt-host') {
                copyVal(txtHost, 'Copied TXT host: ' + txtHost);
            } else if (ref === 'txt-target') {
                copyVal(state.txtTarget, 'Copied TXT verification value.');
            }
        });
    });

    renderState();
})();
</script>
