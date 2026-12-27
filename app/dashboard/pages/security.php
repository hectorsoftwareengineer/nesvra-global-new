<?php

declare(strict_types=1);
/**
 * Account Security (app/dashboard/pages/security.php)
 * Tostra settings design (.setcard, .row-set, .nv-tabs) covering:
 * 1. Overview & 2FA (posture summary + interactive Two-Step Verification setup)
 * 2. Password & PIN (2-column .nv-rcg-grid)
 * 3. Devices & sessions (Active sessions + Trusted devices persisted in nv_security_devices_v1)
 * 4. Login history & recovery (filterable login history + recovery options + backup codes)
 */

$nvSecTabs = [
    'overview' => 'Overview & 2FA',
    'password' => 'Password & PIN',
    'devices'  => 'Devices & sessions',
    'history'  => 'Login history & recovery',
];

$rawTab = (string) ($_GET['tab'] ?? ($nvSecurityAlias[$requestedSlug ?? 'security'] ?? 'overview'));
$activeTab = array_key_exists($rawTab, $nvSecTabs) ? $rawTab : 'overview';

$twoFaMethods = [
    [
        'id'    => 'totp',
        'label' => 'Authenticator app (TOTP)',
        'badge' => 'Recommended',
        'desc'  => 'Google Authenticator, Microsoft Authenticator, 1Password, or any TOTP app.',
        'svg'   => '<rect x="5" y="2" width="14" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/><path d="M9 8h6M9 12h4"/>',
    ],
    [
        'id'    => 'passkey',
        'label' => 'Passkey on this device',
        'badge' => 'Fastest',
        'desc'  => 'Face, fingerprint, or device PIN where your browser supports passkeys.',
        'svg'   => '<path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/><path d="M14 13.12c0 2.38 0 6.38-1 8.88"/><path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/><path d="M2 12a10 10 0 0 1 18-6"/><path d="M2 16h.01"/><path d="M21.8 16c.2-2 .131-5.354 0-6"/><path d="M5 19.5C5.5 18 6 15 6 12a6 6 0 0 1 .34-2"/><path d="M8.65 22c.21-.66.45-1.32.57-2"/><path d="M9 6.8a6 6 0 0 1 9 5.2v2"/>',
    ],
    [
        'id'    => 'sms',
        'label' => 'SMS code',
        'badge' => '',
        'desc'  => 'A 6-digit verification code sent by SMS to +234 803 *** 0912.',
        'svg'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
    ],
    [
        'id'    => 'email',
        'label' => 'Email code',
        'badge' => '',
        'desc'  => 'A 6-digit verification code sent to ada.okafor@nesvra.example.',
        'svg'   => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
    ],
];

$activeSessions = [
    [
        'id'      => 'SES-01',
        'device'  => 'Chrome on Windows',
        'loc'     => 'Lagos, NG',
        'ip'      => '102.89.34.118',
        'time'    => 'Current session',
        'current' => true,
    ],
    [
        'id'      => 'SES-02',
        'device'  => 'iPhone 15 Pro · Safari',
        'loc'     => 'Lagos, NG',
        'ip'      => '102.89.41.204',
        'time'    => '2 hours ago',
        'current' => false,
    ],
];

$trustedDevicesSeed = [
    [
        'id'     => 'DEV-101',
        'name'   => 'MacBook Pro 14"',
        'os'     => 'macOS Sequoia · Safari 18',
        'loc'    => 'Lagos, NG',
        'added'  => 'Oct 14, 2026',
        'last'   => 'Yesterday',
    ],
    [
        'id'     => 'DEV-102',
        'name'   => 'iPhone 15 Pro',
        'os'     => 'iOS 18.1 · NESVRA App',
        'loc'    => 'Lagos, NG',
        'added'  => 'Sep 02, 2026',
        'last'   => '2 hours ago',
    ],
    [
        'id'     => 'DEV-103',
        'name'   => 'Windows Desktop',
        'os'     => 'Windows 11 · Chrome 131',
        'loc'    => 'Abuja, NG',
        'added'  => 'Aug 19, 2026',
        'last'   => 'Current session',
    ],
];

$loginHistory = [
    ['status' => 'Approved', 'device' => 'Chrome on Windows',     'loc' => 'Lagos, NG',  'ip' => '102.89.34.118', 'method' => 'Password + 2FA', 'date' => 'Nov 28, 2026 · 09:42'],
    ['status' => 'Approved', 'device' => 'iPhone 15 Pro · Safari', 'loc' => 'Lagos, NG',  'ip' => '102.89.41.204', 'method' => 'Passkey',        'date' => 'Nov 28, 2026 · 07:15'],
    ['status' => 'Blocked',  'device' => 'Firefox on Linux',      'loc' => 'Frankfurt, DE', 'ip' => '185.220.101.4', 'method' => 'Password + 2FA', 'date' => 'Nov 25, 2026 · 22:18'],
    ['status' => 'Approved', 'device' => 'MacBook Pro 14"',       'loc' => 'Lagos, NG',  'ip' => '102.89.34.112', 'method' => 'Passkey',        'date' => 'Nov 24, 2026 · 14:06'],
    ['status' => 'Failed',   'device' => 'Android · Chrome',      'loc' => 'Accra, GH',  'ip' => '154.160.19.88', 'method' => 'Password',       'date' => 'Nov 21, 2026 · 19:51'],
    ['status' => 'Approved', 'device' => 'Windows Desktop',       'loc' => 'Abuja, NG',  'ip' => '197.210.55.90', 'method' => 'Password + 2FA', 'date' => 'Nov 18, 2026 · 11:30'],
];
?>

<style>
.nv-rcg-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: var(--nv-gap);
    align-items: start;
}
@media (max-width: 960px) {
    .nv-rcg-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

/* Tostra Settings Card (.setcard) & Row (.row-set) */
.setcard {
    position: relative;
    min-width: 0;
    background: var(--nv-card);
    border-radius: var(--nv-radius);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    padding: var(--nv-pad);
}
.setcard--flush {
    padding: 0;
    overflow: hidden;
}
.setcard__head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}
.setcard--flush .setcard__head {
    padding: 20px 22px 14px;
    margin-bottom: 0;
    border-bottom: 1px solid var(--nv-line);
}
.setcard__head h2,
.setcard__head h3 {
    margin: 0;
    font-size: 16.5px;
    font-weight: 600;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}
.setcard__head p {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.row-set {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 14px 22px;
    border-bottom: 1px solid var(--nv-line);
}
.row-set:last-child {
    border-bottom: 0;
}
.setcard:not(.setcard--flush) .row-set {
    padding-left: 0;
    padding-right: 0;
}
.row-set__info {
    min-width: 0;
    flex: 1;
}
.row-set__info b {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--nv-ink);
}
.row-set__info small {
    display: block;
    margin-top: 2px;
    font-size: 12.5px;
    color: var(--nv-muted);
    line-height: 1.45;
}
.row-set__end {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}
@media (max-width: 640px) {
    .row-set {
        flex-wrap: wrap;
    }
}

/* 2FA Setup Hidden Guard */
.nv-sec-setup[hidden] {
    display: none;
}

/* 2FA Method Selector & Setup Box */
.nv-sec-methods {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
@media (max-width: 720px) {
    .nv-sec-methods {
        grid-template-columns: minmax(0, 1fr);
    }
}
.nv-sec-method {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    cursor: pointer;
    transition: border-color .16s ease, background-color .16s ease;
}
.nv-sec-method:hover {
    border-color: var(--nv-line-2);
}
.nv-sec-method.is-selected {
    background: var(--nv-card);
    border-color: #2B5BFF;
}
.nv-sec-method input {
    margin-top: 3px;
    accent-color: #2B5BFF;
}
.nv-sec-method__ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line);
    display: grid;
    place-items: center;
    color: var(--nv-ink);
    flex-shrink: 0;
}
.nv-sec-method__body {
    min-width: 0;
    flex: 1;
}
.nv-sec-method__title {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-sec-method__desc {
    display: block;
    margin-top: 3px;
    font-size: 12px;
    color: var(--nv-muted);
    line-height: 1.45;
}

.nv-sec-setup {
    margin-top: 18px;
    padding: 18px;
    border-radius: 16px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 20px;
}
.nv-sec-qr {
    width: 144px;
    height: 144px;
    padding: 10px;
    border-radius: 14px;
    background: #FFFFFF;
    border: 1px solid var(--nv-line);
    display: grid;
    place-items: center;
    flex-shrink: 0;
}
.nv-sec-setup__meta {
    flex: 1 1 260px;
    min-width: 0;
}
.nv-sec-keyrow {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
}
.nv-sec-key {
    display: inline-flex;
    align-items: center;
    padding: 7px 12px;
    border-radius: 10px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.06em;
    color: var(--nv-ink);
}
.nv-sec-qr[hidden],
.nv-sec-keyrow[hidden],
.nv-sec-verify[hidden],
#nv-2fa-passkey-action[hidden],
#nv-2fa-otp-sendrow[hidden],
#nv-2fa-disable-btn[hidden] {
    display: none !important;
}
.nv-sec-verify {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 10px;
    margin-top: 14px;
}

/* Recovery Codes Grid */
.nv-sec-codes {
    margin-top: 16px;
    padding: 16px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-sec-codes__grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    margin: 12px 0 14px;
}
@media (max-width: 560px) {
    .nv-sec-codes__grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
.nv-sec-code-item {
    padding: 8px 10px;
    border-radius: 10px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 12.5px;
    font-weight: 600;
    text-align: center;
    color: var(--nv-ink);
}

/* Form Controls */
.nv-sec-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.nv-sec-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-ink-2);
    margin-bottom: 6px;
}
.nv-sec-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.nv-sec-input {
    width: 100%;
    height: 44px;
    padding: 0 42px 0 14px;
    border-radius: 13px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    color: var(--nv-ink);
    font: inherit;
    font-size: 13.5px;
    outline: none;
    transition: border-color .16s ease, background-color .16s ease;
}
.nv-sec-input:focus {
    background: var(--nv-card);
    border-color: #2B5BFF;
}
.nv-sec-input--mono {
    font-family: var(--nv-mono);
    letter-spacing: 0.08em;
}
.nv-sec-eye {
    position: absolute;
    right: 10px;
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    color: var(--nv-muted);
}
.nv-sec-eye:hover {
    background: var(--nv-card);
    color: var(--nv-ink);
}

/* Password Rules */
.nv-sec-rules {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 14px;
    margin-top: 8px;
    padding: 0;
    list-style: none;
}
.nv-sec-rules li {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: var(--nv-muted);
    transition: color .15s ease;
}
.nv-sec-rules li::before {
    content: "";
    width: 7px;
    height: 7px;
    border-radius: 999px;
    background: var(--nv-line-2);
    transition: background-color .15s ease;
}
.nv-sec-rules li.is-met {
    color: var(--nv-good);
    font-weight: 500;
}
.nv-sec-rules li.is-met::before {
    background: var(--nv-good);
}

/* Filter Pills Bar */
.nv-sec-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.nv-sec-fbtn {
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
    font-weight: 500;
    color: var(--nv-ink-2);
    transition: background-color .15s ease, color .15s ease, border-color .15s ease;
}
.nv-sec-fbtn:hover {
    border-color: var(--nv-line-2);
}
.nv-sec-fbtn.is-active {
    background: var(--nv-ink);
    border-color: var(--nv-ink);
    color: var(--nv-card);
    font-weight: 600;
}

/* Switch Toggle */
.nv-switch {
    position: relative;
    display: inline-flex;
    align-items: center;
    width: 44px;
    height: 26px;
    flex: none;
    cursor: pointer;
}
.nv-switch input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.nv-switch__track {
    width: 100%;
    height: 100%;
    border-radius: 999px;
    background: var(--nv-line-2);
    transition: background-color 0.2s ease;
    position: relative;
}
.nv-switch__track::after {
    content: "";
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
    transition: transform 0.2s var(--nv-ease);
}
.nv-switch input:checked + .nv-switch__track {
    background: var(--nv-accent);
}
.nv-switch input:checked + .nv-switch__track::after {
    transform: translateX(18px);
}
.nv-switch input:focus-visible + .nv-switch__track {
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}
.nv-sec-step-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 16px;
}
</style>

<div class="nv-ov" id="nv-sec-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Security settings sections">
        <?php foreach ($nvSecTabs as $tSlug => $tLabel): ?>
            <button
                type="button"
                data-sec-tab="<?= htmlspecialchars($tSlug, ENT_QUOTES, 'UTF-8') ?>"
                role="tab"
                aria-selected="<?= $activeTab === $tSlug ? 'true' : 'false' ?>"
            >
                <?= htmlspecialchars($tLabel, ENT_QUOTES, 'UTF-8') ?>
            </button>
        <?php endforeach; ?>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- ===================================================================
         TAB 1: OVERVIEW & 2FA
         =================================================================== -->
    <section id="nv-sec-panel-overview" role="tabpanel"<?= $activeTab === 'overview' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">

            <!-- Security List (1-per-row .row-set inside .setcard.setcard--flush) -->
            <div class="setcard setcard--flush">
                <div class="setcard__head">
                    <div>
                        <h2>Account security</h2>
                        <p>Manage two-step verification, credentials, trusted devices, and sign-in alerts.</p>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Two-step verification</b>
                        <small id="nv-posture-2fa-sub">Protect sign-ins, payouts, and security changes</small>
                    </div>
                    <div class="row-set__end">
                        <span class="nv-pill is-warn" id="nv-posture-2fa-pill">Disabled</span>
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sec-open-2fa" style="height:34px;padding:0 14px;font-size:12.5px">Set up 2FA</button>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Password</b>
                        <small>Changed 4 months ago</small>
                    </div>
                    <div class="row-set__end">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" data-sec-jump="password" style="height:34px;padding:0 14px;font-size:12.5px">Change</button>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Transaction PIN</b>
                        <small id="nv-posture-pin-sub">Set · 4-digit PIN</small>
                    </div>
                    <div class="row-set__end">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" data-sec-jump="password" style="height:34px;padding:0 14px;font-size:12.5px">Update PIN</button>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Trusted devices</b>
                        <small>Verified browsers and apps skipping extra prompts</small>
                    </div>
                    <div class="row-set__end">
                        <span class="nv-pill is-info" id="nv-posture-dev-pill">3 devices</span>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" data-sec-jump="devices" style="height:34px;padding:0 14px;font-size:12.5px">Manage</button>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Active sessions</b>
                        <small>Signed-in browsers right now</small>
                    </div>
                    <div class="row-set__end">
                        <span class="nv-pill is-good" id="nv-posture-ses-pill">2 active</span>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" data-sec-jump="devices" style="height:34px;padding:0 14px;font-size:12.5px">Review</button>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Login alerts</b>
                        <small>Email &amp; push alerts for unrecognised sign-ins</small>
                    </div>
                    <div class="row-set__end">
                        <label class="nv-switch" aria-label="Toggle login alerts">
                            <input type="checkbox" id="nv-login-alerts-toggle" checked>
                            <span class="nv-switch__track"></span>
                        </label>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Two-Step Verification Setup Modal -->
    <div class="nv-qmodal" id="nv-sec-2fa-modal" aria-hidden="true">
        <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-2fa-modal-title" style="max-width:640px;padding:24px">
            <button type="button" class="nv-qmodal__close" id="nv-2fa-x" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div class="setcard__head" style="padding-right:36px">
                <div>
                    <h2 id="nv-2fa-modal-title">Two-Step Verification</h2>
                    <p id="nv-2fa-card-sub">Choose how you want to verify your identity during sign-ins and payouts.</p>
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <span class="nv-pill is-info" id="nv-2fa-step-pill">Step 1 of 3</span>
                    <span class="nv-pill is-warn" id="nv-2fa-status-pill">Disabled</span>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-disable-btn" hidden style="height:30px;font-size:12px">Disable 2FA</button>
                </div>
            </div>

                <!-- Step 1: Choose Method -->
                <div id="nv-2fa-step-1">
                    <div class="nv-sec-methods" id="nv-2fa-methods" role="radiogroup" aria-label="2FA verification method">
                        <?php foreach ($twoFaMethods as $idx => $m): ?>
                            <label class="nv-sec-method<?= $idx === 0 ? ' is-selected' : '' ?>" data-method-card="<?= htmlspecialchars($m['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <input
                                    type="radio"
                                    name="nv_2fa_method"
                                    value="<?= htmlspecialchars($m['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $idx === 0 ? 'checked' : '' ?>
                                >
                                <span class="nv-sec-method__ico" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $m['svg'] ?></svg>
                                </span>
                                <span class="nv-sec-method__body">
                                    <span class="nv-sec-method__title">
                                        <?= htmlspecialchars($m['label'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php if ($m['badge'] !== ''): ?>
                                            <span class="nv-pill nv-pill--plain <?= $m['id'] === 'totp' ? 'is-good' : 'is-info' ?>" style="height:20px;font-size:11px;padding:0 8px"><?= htmlspecialchars($m['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="nv-sec-method__desc"><?= htmlspecialchars($m['desc'], ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>

                    <div class="nv-sec-step-actions">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-cancel">Cancel</button>
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-2fa-step1-next" style="padding:0 20px">Continue</button>
                    </div>
                </div>

                <!-- Step 2: Verify Selected Method -->
                <div id="nv-2fa-step-2" hidden>
                    <div class="nv-sec-setup" id="nv-2fa-setup-box" style="margin-top:0">
                        <div class="nv-sec-qr" id="nv-2fa-qr" role="img" aria-label="QR code for authenticator app setup" hidden>
                            <svg viewBox="0 0 120 120" width="120" height="120" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges">
                                <rect width="120" height="120" fill="#FFFFFF"/>
                                <!-- Top-left finder -->
                                <rect x="6" y="6" width="30" height="30" fill="#0B1220"/>
                                <rect x="11" y="11" width="20" height="20" fill="#FFFFFF"/>
                                <rect x="16" y="16" width="10" height="10" fill="#0B1220"/>
                                <!-- Top-right finder -->
                                <rect x="84" y="6" width="30" height="30" fill="#0B1220"/>
                                <rect x="89" y="11" width="20" height="20" fill="#FFFFFF"/>
                                <rect x="94" y="16" width="10" height="10" fill="#0B1220"/>
                                <!-- Bottom-left finder -->
                                <rect x="6" y="84" width="30" height="30" fill="#0B1220"/>
                                <rect x="11" y="89" width="20" height="20" fill="#FFFFFF"/>
                                <rect x="16" y="94" width="10" height="10" fill="#0B1220"/>
                                <!-- Data modules -->
                                <rect x="44" y="8" width="6" height="6" fill="#0B1220"/>
                                <rect x="56" y="8" width="6" height="6" fill="#0B1220"/>
                                <rect x="68" y="14" width="6" height="6" fill="#0B1220"/>
                                <rect x="44" y="20" width="12" height="6" fill="#0B1220"/>
                                <rect x="62" y="26" width="12" height="6" fill="#0B1220"/>
                                <rect x="8" y="44" width="6" height="12" fill="#0B1220"/>
                                <rect x="20" y="50" width="12" height="6" fill="#0B1220"/>
                                <rect x="38" y="44" width="12" height="12" fill="#0B1220"/>
                                <rect x="56" y="44" width="6" height="6" fill="#0B1220"/>
                                <rect x="68" y="50" width="12" height="6" fill="#0B1220"/>
                                <rect x="86" y="44" width="12" height="6" fill="#0B1220"/>
                                <rect x="104" y="50" width="10" height="12" fill="#0B1220"/>
                                <rect x="14" y="68" width="12" height="6" fill="#0B1220"/>
                                <rect x="32" y="62" width="6" height="12" fill="#0B1220"/>
                                <rect x="44" y="68" width="12" height="6" fill="#0B1220"/>
                                <rect x="62" y="62" width="12" height="12" fill="#0B1220"/>
                                <rect x="80" y="68" width="6" height="6" fill="#0B1220"/>
                                <rect x="92" y="62" width="12" height="12" fill="#0B1220"/>
                                <rect x="44" y="84" width="6" height="12" fill="#0B1220"/>
                                <rect x="56" y="90" width="12" height="6" fill="#0B1220"/>
                                <rect x="74" y="84" width="12" height="12" fill="#0B1220"/>
                                <rect x="92" y="90" width="6" height="12" fill="#0B1220"/>
                                <rect x="104" y="84" width="10" height="6" fill="#0B1220"/>
                                <rect x="44" y="102" width="12" height="12" fill="#0B1220"/>
                                <rect x="68" y="102" width="6" height="12" fill="#0B1220"/>
                                <rect x="80" y="108" width="12" height="6" fill="#0B1220"/>
                                <rect x="104" y="102" width="10" height="12" fill="#0B1220"/>
                            </svg>
                        </div>

                        <div class="nv-sec-setup__meta">
                            <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)" id="nv-2fa-setup-title">Scan QR code or enter setup key</div>
                            <p style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)" id="nv-2fa-setup-desc">
                                Open your authenticator app, scan the QR code, or copy the manual key below.
                            </p>

                            <div class="nv-sec-keyrow" id="nv-2fa-keyrow" hidden>
                                <code class="nv-sec-key" id="nv-2fa-secret">JBSWY3DPEHPK3PXP</code>
                                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-copy-key" style="height:32px;font-size:12px">Copy key</button>
                            </div>

                            <div id="nv-2fa-passkey-action" style="margin-top:14px" hidden>
                                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-2fa-passkey-btn" style="height:40px;padding:0 20px">Confirm with passkey</button>
                            </div>

                            <div id="nv-2fa-otp-sendrow" style="display:flex;align-items:center;gap:10px;margin-top:12px" hidden>
                                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-send-otp" style="height:34px;padding:0 14px;font-size:12.5px">Send code</button>
                                <small id="nv-2fa-otp-sent-hint" style="font-size:12px;color:var(--nv-muted)"></small>
                            </div>

                            <form class="nv-sec-verify" id="nv-2fa-verify-form" novalidate>
                                <div style="flex:0 1 200px">
                                    <label for="nv-2fa-code" style="display:block;font-size:11.5px;font-weight:600;color:var(--nv-ink-2);margin-bottom:5px">6-digit verification code</label>
                                    <input
                                        type="text"
                                        id="nv-2fa-code"
                                        class="nv-sec-input nv-sec-input--mono"
                                        maxlength="6"
                                        inputmode="numeric"
                                        autocomplete="one-time-code"
                                        placeholder="000000"
                                        style="height:40px;padding:0 12px"
                                    >
                                </div>
                                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;padding:0 20px">Verify &amp; enable</button>
                            </form>
                        </div>
                    </div>

                    <div class="nv-sec-step-actions">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-step2-back">Back</button>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-step2-cancel">Cancel</button>
                    </div>
                </div>

                <!-- Step 3: Recovery Codes -->
                <div id="nv-2fa-step-3" hidden>
                    <div class="nv-sec-codes" id="nv-2fa-recovery-box" style="margin-top:0">
                        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px">
                            <div>
                                <strong style="font-size:14px;color:var(--nv-ink)">One-time recovery codes</strong>
                                <p style="margin:2px 0 0;font-size:12px;color:var(--nv-muted)">Save these codes in a safe place. Each code works once if you lose access to your primary 2FA method.</p>
                            </div>
                            <div style="display:flex;gap:8px">
                                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-copy-codes" style="height:32px;font-size:12px">Copy</button>
                                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-2fa-dl-codes" style="height:32px;font-size:12px">Download</button>
                            </div>
                        </div>
                        <div class="nv-sec-codes__grid" id="nv-2fa-codes-grid"></div>
                    </div>

                    <div class="nv-sec-step-actions">
                        <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-2fa-done-btn" style="padding:0 22px">Done</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         TAB 2: PASSWORD & PIN (Clean 2-row list linking to 2-step OTP sub-pages)
         =================================================================== -->
    <section id="nv-sec-panel-password" role="tabpanel"<?= $activeTab === 'password' ? '' : ' hidden' ?>>
        <div class="setcard setcard--flush">
            <div class="setcard__head">
                <div>
                    <h2>Password &amp; transaction PIN</h2>
                    <p>Both credentials require one-time verification before you can set a new value.</p>
                </div>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <b>Account password</b>
                    <small>Last changed 4 months ago &middot; Minimum 10 characters with uppercase &amp; number</small>
                </div>
                <div class="row-set__end">
                    <span class="nv-pill is-good">Active</span>
                    <a href="index.php?page=reset-password" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 16px;font-size:12.5px">Reset password</a>
                </div>
            </div>

            <div class="row-set">
                <div class="row-set__info">
                    <b>Transaction PIN</b>
                    <small>4 to 6 digit numeric PIN used to confirm withdrawals and transfers</small>
                </div>
                <div class="row-set__end">
                    <span class="nv-pill is-good">Set</span>
                    <a href="index.php?page=reset-pin" class="nv-pbtn nv-pbtn--ghost" style="height:36px;padding:0 16px;font-size:12.5px">Reset transaction PIN</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         TAB 3: DEVICES & SESSIONS
         =================================================================== -->
    <section id="nv-sec-panel-devices" role="tabpanel"<?= $activeTab === 'devices' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">

            <!-- Active Sessions Flush Table -->
            <div class="setcard setcard--flush">
                <div class="setcard__head">
                    <div>
                        <h2>Active sessions</h2>
                        <p>Browsers and apps currently signed in to your NESVRA account.</p>
                    </div>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-signout-others">Sign out other sessions</button>
                </div>

                <div class="nv-table-wrap" style="margin-top:0">
                    <table class="nv-table nv-table--cards" id="nv-sessions-table">
                        <thead>
                            <tr>
                                <th>Session</th>
                                <th>Location</th>
                                <th>IP address</th>
                                <th>Last active</th>
                                <th class="r">Status</th>
                            </tr>
                        </thead>
                        <tbody id="nv-sessions-tbody">
                            <?php foreach ($activeSessions as $ses): ?>
                                <tr data-session-id="<?= htmlspecialchars($ses['id'], ENT_QUOTES, 'UTF-8') ?>" data-current="<?= $ses['current'] ? '1' : '0' ?>">
                                    <td><b><?= htmlspecialchars($ses['device'], ENT_QUOTES, 'UTF-8') ?></b></td>
                                    <td><?= htmlspecialchars($ses['loc'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="mono"><?= htmlspecialchars($ses['ip'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($ses['time'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="r">
                                        <?php if ($ses['current']): ?>
                                            <span class="nv-pill is-good">Current session</span>
                                        <?php else: ?>
                                            <span class="nv-pill is-info">Active</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Trusted Devices Flush Table -->
            <div class="setcard setcard--flush">
                <div class="setcard__head">
                    <div>
                        <h2>Trusted devices</h2>
                        <p>Devices you marked as trusted during two-step verification.</p>
                    </div>
                    <span class="nv-pill is-info" id="nv-devices-count-pill">3 devices</span>
                </div>

                <div class="nv-table-wrap" style="margin-top:0">
                    <table class="nv-table nv-table--cards" id="nv-devices-table">
                        <thead>
                            <tr>
                                <th>Device</th>
                                <th>Location</th>
                                <th>Added</th>
                                <th>Last used</th>
                                <th class="r">Action</th>
                            </tr>
                        </thead>
                        <tbody id="nv-devices-tbody"></tbody>
                    </table>
                </div>

                <div id="nv-devices-empty" style="padding:28px 22px;text-align:center;color:var(--nv-muted);font-size:13.5px" hidden>
                    No trusted devices remaining. Future sign-ins will require two-step verification.
                </div>
            </div>

        </div>
    </section>

    <!-- ===================================================================
         TAB 4: LOGIN HISTORY & RECOVERY
         =================================================================== -->
    <section id="nv-sec-panel-history" role="tabpanel"<?= $activeTab === 'history' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">

            <!-- Login History Flush Table -->
            <div class="setcard setcard--flush">
                <div class="setcard__head">
                    <div>
                        <h2>Login history</h2>
                        <p>Recent sign-in attempts across browsers, mobile apps, and locations.</p>
                    </div>
                    <div class="nv-sec-filters" role="group" aria-label="Filter login history by status">
                        <button type="button" class="nv-sec-fbtn is-active" data-hist-filter="all">All</button>
                        <button type="button" class="nv-sec-fbtn" data-hist-filter="approved">Approved</button>
                        <button type="button" class="nv-sec-fbtn" data-hist-filter="blocked">Blocked</button>
                        <button type="button" class="nv-sec-fbtn" data-hist-filter="failed">Failed</button>
                    </div>
                </div>

                <div class="nv-table-wrap" style="margin-top:0">
                    <table class="nv-table nv-table--cards" id="nv-history-table">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Device</th>
                                <th>Location</th>
                                <th>IP address</th>
                                <th>Method</th>
                                <th class="r">Date</th>
                            </tr>
                        </thead>
                        <tbody id="nv-history-tbody">
                            <?php foreach ($loginHistory as $row):
                                $st = strtolower($row['status']);
                                $pillCls = match ($st) {
                                    'approved' => 'is-good',
                                    'blocked'  => 'is-warn',
                                    default    => 'is-bad',
                                };
                            ?>
                                <tr data-hist-status="<?= htmlspecialchars($st, ENT_QUOTES, 'UTF-8') ?>">
                                    <td><span class="nv-pill <?= $pillCls ?>"><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><b><?= htmlspecialchars($row['device'], ENT_QUOTES, 'UTF-8') ?></b></td>
                                    <td><?= htmlspecialchars($row['loc'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="mono"><?= htmlspecialchars($row['ip'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['method'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="r"><?= htmlspecialchars($row['date'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recovery Options Card -->
            <div class="setcard setcard--flush">
                <div class="setcard__head">
                    <div>
                        <h2>Recovery options</h2>
                        <p>Keep backup contact channels and one-time codes ready if you lose your device.</p>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Recovery email</b>
                        <small>ada.okafor@nesvra.example</small>
                    </div>
                    <div class="row-set__end">
                        <span class="nv-pill is-good">Verified</span>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Recovery phone</b>
                        <small>+234 803 *** 0912</small>
                    </div>
                    <div class="row-set__end">
                        <span class="nv-pill is-good">Verified</span>
                    </div>
                </div>

                <div class="row-set">
                    <div class="row-set__info">
                        <b>Backup recovery codes</b>
                        <small>Generate a fresh set of 6 one-time codes. Previous unused codes will be invalidated.</small>
                    </div>
                    <div class="row-set__end">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-gen-backup-btn">Generate new backup codes</button>
                    </div>
                </div>

                <div id="nv-backup-confirm-bar" style="padding:14px 22px;background:var(--nv-card-2);border-top:1px solid var(--nv-line)" hidden>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
                        <span style="font-size:13px;color:var(--nv-ink)">
                            <strong>Confirm replacement?</strong> Old backup codes will stop working immediately.
                        </span>
                        <div style="display:flex;gap:8px">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-backup-cancel" style="height:32px;font-size:12px">Cancel</button>
                            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-backup-confirm" style="height:32px;font-size:12px">Yes, generate codes</button>
                        </div>
                    </div>
                </div>

                <div id="nv-backup-result" style="padding:16px 22px;border-top:1px solid var(--nv-line)" hidden>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px">
                        <strong style="font-size:13.5px;color:var(--nv-ink)">New backup codes</strong>
                        <div style="display:flex;gap:8px">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-backup-copy" style="height:30px;font-size:12px">Copy</button>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-backup-dl" style="height:30px;font-size:12px">Download</button>
                        </div>
                    </div>
                    <div class="nv-sec-codes__grid" id="nv-backup-grid" style="margin:0"></div>
                </div>
            </div>

        </div>
    </section>

</div>

<div class="nv-toast" id="nv-sec-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';

    const TWOFA_KEY = 'nv_security_2fa_v1';
    const DEVICES_KEY = 'nv_security_devices_v1';
    const DEVICES_SEED = <?= json_encode($trustedDevicesSeed, JSON_HEX_TAG | JSON_HEX_AMP) ?>;

    const toastEl = document.getElementById('nv-sec-toast');
    let toastTimer;
    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2800);
    }

    function generateCodes() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        const out = [];
        for (let i = 0; i < 6; i++) {
            let partA = '';
            let partB = '';
            for (let j = 0; j < 4; j++) {
                partA += chars[Math.floor(Math.random() * chars.length)];
                partB += chars[Math.floor(Math.random() * chars.length)];
            }
            out.push(partA + '-' + partB);
        }
        return out;
    }

    function downloadCodes(codes, filename) {
        const body = 'NESVRA Account Recovery Codes\nStore these safely. Each code works once.\n\n' + codes.join('\n') + '\n';
        const blob = new Blob([body], { type: 'text/plain;charset=utf-8' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }

    function copyText(text, okMsg) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => showToast(okMsg)).catch(() => showToast(okMsg));
        } else {
            showToast(okMsg);
        }
    }

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[ch]));
    }

    async function dispatchSecApi(routeKey, payload) {
        if (!window.nvCustomerApi || typeof window.nvCustomerApi.dispatch !== 'function') {
            return { ok: true, mode: 'preview' };
        }
        return await window.nvCustomerApi.dispatch(routeKey, payload);
    }

    /* ---------------------------------------------------------------------
     * 1. Tabs Switching (Synced with dashboard.js .nv-tabs underline)
     * --------------------------------------------------------------------- */
    const tabBtns = Array.from(document.querySelectorAll('[data-sec-tab]'));
    const tabPanels = {
        overview: document.getElementById('nv-sec-panel-overview'),
        password: document.getElementById('nv-sec-panel-password'),
        devices:  document.getElementById('nv-sec-panel-devices'),
        history:  document.getElementById('nv-sec-panel-history'),
    };

    function activateTab(slug) {
        if (!tabPanels[slug]) return;
        tabBtns.forEach((btn) => {
            const on = btn.getAttribute('data-sec-tab') === slug;
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        Object.entries(tabPanels).forEach(([k, el]) => {
            if (el) el.hidden = (k !== slug);
        });
        window.dispatchEvent(new Event('resize'));
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => activateTab(btn.getAttribute('data-sec-tab')));
    });

    document.querySelectorAll('[data-sec-jump]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activateTab(btn.getAttribute('data-sec-jump'));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    /* ---------------------------------------------------------------------
     * 2. Login Alerts Toggle
     * --------------------------------------------------------------------- */
    const alertToggle = document.getElementById('nv-login-alerts-toggle');
    if (alertToggle) {
        alertToggle.addEventListener('change', async () => {
            const nextVal = alertToggle.checked;
            try {
                await dispatchSecApi('security.update_2fa', {
                    action: 'login_alerts',
                    login_alerts: nextVal,
                });
                showToast(nextVal ? 'Login alerts enabled' : 'Login alerts paused');
            } catch (err) {
                alertToggle.checked = !nextVal;
                showToast((err && err.message) || 'Could not update login alerts.');
            }
        });
    }

    /* ---------------------------------------------------------------------
     * 3. Two-Step Verification (localStorage: nv_security_2fa_v1)
     * --------------------------------------------------------------------- */
    const methodPillLabels = {
        totp: 'Authenticator',
        passkey: 'Passkey',
        sms: 'SMS',
        email: 'Email',
    };

    function loadTwoFa() {
        try {
            const raw = localStorage.getItem(TWOFA_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && typeof parsed === 'object') return parsed;
            }
        } catch (e) {}
        return { enabled: false, method: 'totp', codes: [] };
    }

    function saveTwoFa(state) {
        try {
            localStorage.setItem(TWOFA_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    let twoFaState = loadTwoFa();
    let pendingMethod = twoFaState.method || 'totp';
    let currentStep = 1;

    const twoFaModal = document.getElementById('nv-sec-2fa-modal');
    const open2faBtn = document.getElementById('nv-sec-open-2fa');
    const cardSub2fa = document.getElementById('nv-2fa-card-sub');
    const stepPill2fa = document.getElementById('nv-2fa-step-pill');
    const statusPill2fa = document.getElementById('nv-2fa-status-pill');
    const disable2faBtn = document.getElementById('nv-2fa-disable-btn');
    const posture2faPill = document.getElementById('nv-posture-2fa-pill');

    const step1El = document.getElementById('nv-2fa-step-1');
    const step2El = document.getElementById('nv-2fa-step-2');
    const step3El = document.getElementById('nv-2fa-step-3');

    const qrBox = document.getElementById('nv-2fa-qr');
    const keyRow = document.getElementById('nv-2fa-keyrow');
    const passkeyAction = document.getElementById('nv-2fa-passkey-action');
    const verifyForm = document.getElementById('nv-2fa-verify-form');
    const setupTitle = document.getElementById('nv-2fa-setup-title');
    const setupDesc = document.getElementById('nv-2fa-setup-desc');
    const codesGrid = document.getElementById('nv-2fa-codes-grid');
    const codeInput = document.getElementById('nv-2fa-code');

    function renderMethodCards(selected) {
        document.querySelectorAll('[data-method-card]').forEach((card) => {
            const m = card.getAttribute('data-method-card');
            const radio = card.querySelector('input[type="radio"]');
            const active = m === selected;
            card.classList.toggle('is-selected', active);
            if (radio) radio.checked = active;
        });
    }

    function renderMethodDetails(method) {
        const isTotp = method === 'totp';
        const isPasskey = method === 'passkey';
        const isOtpChannel = (method === 'sms' || method === 'email');
        if (qrBox) qrBox.hidden = !isTotp;
        if (keyRow) keyRow.hidden = !isTotp;
        if (passkeyAction) passkeyAction.hidden = !isPasskey;
        if (verifyForm) verifyForm.hidden = isPasskey;
        const otpRow = document.getElementById('nv-2fa-otp-sendrow');
        const otpHint = document.getElementById('nv-2fa-otp-sent-hint');
        if (otpRow) otpRow.hidden = !isOtpChannel;
        if (otpHint) otpHint.textContent = '';

        if (setupTitle && setupDesc) {
            if (isTotp) {
                setupTitle.textContent = 'Scan QR code or enter setup key';
                setupDesc.textContent = 'Open your authenticator app, scan the QR code, or copy the manual key below.';
            } else if (isPasskey) {
                setupTitle.textContent = 'Confirm with your device passkey';
                setupDesc.textContent = 'Use Touch ID, Face ID, or your device PIN to register this passkey for two-step verification.';
            } else if (method === 'sms') {
                setupTitle.textContent = 'Verify SMS delivery';
                setupDesc.textContent = 'Click Send code to receive a 6-digit SMS at +234 803 *** 0912.';
            } else {
                setupTitle.textContent = 'Verify email delivery';
                setupDesc.textContent = 'Click Send code to receive a 6-digit code at ada.okafor@nesvra.example.';
            }
        }
    }
    document.getElementById('nv-2fa-send-otp')?.addEventListener('click', () => {
        const otpHint = document.getElementById('nv-2fa-otp-sent-hint');
        const dest = pendingMethod === 'sms' ? '+234 803 *** 0912' : 'ada.okafor@nesvra.example';
        if (otpHint) otpHint.textContent = 'Code sent to ' + dest;
        showToast('6-digit code sent to ' + dest);
    });

    function renderRecoveryCodes() {
        const list = (twoFaState.codes && twoFaState.codes.length === 6) ? twoFaState.codes : generateCodes();
        if (!twoFaState.codes || twoFaState.codes.length !== 6) {
            twoFaState.codes = list;
            saveTwoFa(twoFaState);
        }
        if (codesGrid) {
            codesGrid.innerHTML = list.map((c) => '<div class="nv-sec-code-item">' + c + '</div>').join('');
        }
    }

    function set2faStep(step) {
        currentStep = step;
        if (step1El) step1El.hidden = (step !== 1);
        if (step2El) step2El.hidden = (step !== 2);
        if (step3El) step3El.hidden = (step !== 3);

        if (stepPill2fa) {
            stepPill2fa.textContent = 'Step ' + step + ' of 3';
        }
        if (cardSub2fa) {
            if (step === 1) {
                cardSub2fa.textContent = 'Choose how you want to verify your identity during sign-ins and payouts.';
            } else if (step === 2) {
                cardSub2fa.textContent = 'Complete verification to activate your selected two-step method.';
            } else {
                cardSub2fa.textContent = 'Two-step verification is active. Store your one-time recovery codes safely.';
            }
        }

        if (step === 1) {
            renderMethodCards(pendingMethod);
        } else if (step === 2) {
            renderMethodDetails(pendingMethod);
        } else if (step === 3) {
            renderRecoveryCodes();
        }
    }

    function renderTwoFaSummary() {
        const shortLabel = methodPillLabels[twoFaState.method] || 'Authenticator';
        if (twoFaState.enabled) {
            if (posture2faPill) {
                posture2faPill.textContent = 'Enabled · ' + shortLabel;
                posture2faPill.className = 'nv-pill is-good';
            }
            if (open2faBtn) {
                open2faBtn.textContent = 'Manage';
                open2faBtn.className = 'nv-pbtn nv-pbtn--ghost';
            }
            if (statusPill2fa) {
                statusPill2fa.textContent = 'Enabled · ' + shortLabel;
                statusPill2fa.className = 'nv-pill is-good';
            }
            if (disable2faBtn) disable2faBtn.hidden = false;
        } else {
            if (posture2faPill) {
                posture2faPill.textContent = 'Disabled';
                posture2faPill.className = 'nv-pill is-warn';
            }
            if (open2faBtn) {
                open2faBtn.textContent = 'Set up 2FA';
                open2faBtn.className = 'nv-pbtn nv-pbtn--add';
            }
            if (statusPill2fa) {
                statusPill2fa.textContent = 'Disabled';
                statusPill2fa.className = 'nv-pill is-warn';
            }
            if (disable2faBtn) disable2faBtn.hidden = true;
        }
    }

    function open2faCard(step) {
        if (!twoFaModal) return;
        pendingMethod = twoFaState.method || 'totp';
        set2faStep(step);
        twoFaModal.classList.add('is-open');
        twoFaModal.setAttribute('aria-hidden', 'false');
    }

    function close2faCard() {
        if (twoFaModal) {
            twoFaModal.classList.remove('is-open');
            twoFaModal.setAttribute('aria-hidden', 'true');
        }
        if (codeInput) codeInput.value = '';
    }
    document.getElementById('nv-2fa-x')?.addEventListener('click', close2faCard);
    twoFaModal?.addEventListener('click', (e) => { if (e.target === twoFaModal) close2faCard(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && twoFaModal?.classList.contains('is-open')) close2faCard(); });

    async function complete2faSetup(method, verificationCode) {
        try {
            await dispatchSecApi('security.update_2fa', {
                action: 'enable',
                enabled: true,
                method: method,
                code: verificationCode || '',
            });
            twoFaState.enabled = true;
            twoFaState.method = method;
            twoFaState.codes = generateCodes();
            saveTwoFa(twoFaState);
            if (codeInput) codeInput.value = '';
            renderTwoFaSummary();
            set2faStep(3);
            showToast('Two-step verification enabled');
        } catch (err) {
            showToast((err && err.message) || 'Could not enable two-step verification.');
        }
    }

    open2faBtn?.addEventListener('click', () => {
        open2faCard(twoFaState.enabled ? 3 : 1);
    });

    document.querySelectorAll('input[name="nv_2fa_method"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            pendingMethod = radio.value;
            renderMethodCards(pendingMethod);
        });
    });

    document.getElementById('nv-2fa-step1-next')?.addEventListener('click', () => {
        set2faStep(2);
    });

    document.getElementById('nv-2fa-cancel')?.addEventListener('click', close2faCard);
    document.getElementById('nv-2fa-step2-cancel')?.addEventListener('click', close2faCard);
    document.getElementById('nv-2fa-step2-back')?.addEventListener('click', () => set2faStep(1));
    document.getElementById('nv-2fa-done-btn')?.addEventListener('click', close2faCard);

    document.getElementById('nv-2fa-copy-key')?.addEventListener('click', () => {
        copyText('JBSWY3DPEHPK3PXP', 'Setup key copied');
    });

    document.getElementById('nv-2fa-passkey-btn')?.addEventListener('click', async (e) => {
        const btn = e.currentTarget;
        btn.disabled = true;
        await complete2faSetup('passkey', '');
        btn.disabled = false;
    });

    verifyForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const code = (codeInput?.value || '').trim();
        if (!/^\d{6}$/.test(code)) {
            showToast('Enter a 6-digit verification code');
            codeInput?.focus();
            return;
        }
        const submitBtn = verifyForm.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        await complete2faSetup(pendingMethod, code);
        if (submitBtn) submitBtn.disabled = false;
    });

    disable2faBtn?.addEventListener('click', async () => {
        disable2faBtn.disabled = true;
        try {
            await dispatchSecApi('security.update_2fa', {
                action: 'disable',
                enabled: false,
                method: twoFaState.method,
            });
            twoFaState.enabled = false;
            twoFaState.codes = [];
            saveTwoFa(twoFaState);
            renderTwoFaSummary();
            close2faCard();
            showToast('Two-step verification disabled');
        } catch (err) {
            showToast((err && err.message) || 'Could not disable two-step verification.');
        } finally {
            disable2faBtn.disabled = false;
        }
    });

    document.getElementById('nv-2fa-copy-codes')?.addEventListener('click', () => {
        copyText((twoFaState.codes || []).join('\n'), 'Recovery codes copied');
    });

    document.getElementById('nv-2fa-dl-codes')?.addEventListener('click', () => {
        downloadCodes(twoFaState.codes || [], 'nesvra-recovery-codes.txt');
        showToast('Recovery codes downloaded');
    });

    renderTwoFaSummary();

    /* ---------------------------------------------------------------------
     * 4. Password & PIN Forms
     * --------------------------------------------------------------------- */
    document.querySelectorAll('[data-toggle-vis]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.getAttribute('data-toggle-vis'));
            if (!target) return;
            target.type = target.type === 'password' ? 'text' : 'password';
        });
    });

    const pwNew = document.getElementById('nv-pw-new');
    const pwRules = {
        len:   document.querySelector('[data-rule="len"]'),
        upper: document.querySelector('[data-rule="upper"]'),
        num:   document.querySelector('[data-rule="num"]'),
    };

    function checkPwRules(val) {
        const res = {
            len: val.length >= 10,
            upper: /[A-Z]/.test(val),
            num: /\d/.test(val),
        };
        Object.entries(res).forEach(([k, ok]) => {
            pwRules[k]?.classList.toggle('is-met', ok);
        });
        return res.len && res.upper && res.num;
    }

    pwNew?.addEventListener('input', () => checkPwRules(pwNew.value));

    document.getElementById('nv-pw-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const cur = document.getElementById('nv-pw-current')?.value || '';
        const nw = pwNew?.value || '';
        const cf = document.getElementById('nv-pw-confirm')?.value || '';
        if (!cur) {
            showToast('Enter your current password');
            return;
        }
        if (!checkPwRules(nw)) {
            showToast('New password must meet all 3 rules');
            return;
        }
        if (nw !== cf) {
            showToast('New passwords do not match');
            return;
        }
        e.target.reset();
        checkPwRules('');
        showToast('Password updated successfully');
    });

    document.getElementById('nv-pin-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const pw = document.getElementById('nv-pin-pw')?.value || '';
        const p1 = document.getElementById('nv-pin-new')?.value.trim() || '';
        const p2 = document.getElementById('nv-pin-confirm')?.value.trim() || '';
        if (!pw) {
            showToast('Enter your account password');
            return;
        }
        if (!/^\d{4,6}$/.test(p1)) {
            showToast('PIN must be 4 to 6 digits');
            return;
        }
        if (p1 !== p2) {
            showToast('PIN confirmation does not match');
            return;
        }
        e.target.reset();
        const pinPill = document.getElementById('nv-posture-pin-pill');
        if (pinPill) {
            pinPill.textContent = 'Set';
            pinPill.className = 'nv-pill is-good';
        }
        showToast('Transaction PIN saved');
    });

    /* ---------------------------------------------------------------------
     * 5. Active Sessions & Trusted Devices (localStorage: nv_security_devices_v1)
     * --------------------------------------------------------------------- */
    const sesTbody = document.getElementById('nv-sessions-tbody');
    const signoutBtn = document.getElementById('nv-signout-others');
    const postureSesPill = document.getElementById('nv-posture-ses-pill');

    signoutBtn?.addEventListener('click', async () => {
        if (!sesTbody) return;
        const others = Array.from(sesTbody.querySelectorAll('tr[data-current="0"]'));
        if (!others.length) {
            showToast('No other active sessions');
            return;
        }
        const sessionIds = others.map((tr) => tr.getAttribute('data-session-id')).filter(Boolean);
        signoutBtn.disabled = true;
        try {
            await dispatchSecApi('security.signout_session', {
                scope: 'others',
                session_ids: sessionIds,
            });
            others.forEach((tr) => tr.remove());
            if (postureSesPill) postureSesPill.textContent = '1 active';
            signoutBtn.textContent = 'Only this session active';
            showToast('Signed out of all other sessions');
        } catch (err) {
            signoutBtn.disabled = false;
            showToast((err && err.message) || 'Could not sign out other sessions.');
        }
    });

    function loadDevices() {
        try {
            const raw = localStorage.getItem(DEVICES_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) {}
        return DEVICES_SEED.slice();
    }

    function saveDevices(list) {
        try {
            localStorage.setItem(DEVICES_KEY, JSON.stringify(list));
        } catch (e) {}
    }

    let trustedDevices = loadDevices();
    const devTbody = document.getElementById('nv-devices-tbody');
    const devEmpty = document.getElementById('nv-devices-empty');
    const devCountPill = document.getElementById('nv-devices-count-pill');
    const postureDevPill = document.getElementById('nv-posture-dev-pill');

    function renderDevices() {
        const count = trustedDevices.length;
        const label = count + ' ' + (count === 1 ? 'device' : 'devices');
        if (devCountPill) devCountPill.textContent = label;
        if (postureDevPill) postureDevPill.textContent = label;

        if (!devTbody) return;
        if (!count) {
            devTbody.innerHTML = '';
            if (devEmpty) devEmpty.hidden = false;
            return;
        }
        if (devEmpty) devEmpty.hidden = true;
        devTbody.innerHTML = trustedDevices.map((d) => (
            '<tr>' +
                '<td><b>' + esc(d.name) + '</b><small>' + esc(d.os) + '</small></td>' +
                '<td>' + esc(d.loc) + '</td>' +
                '<td>' + esc(d.added) + '</td>' +
                '<td>' + esc(d.last) + '</td>' +
                '<td class="r"><button type="button" class="nv-pbtn nv-pbtn--ghost" data-revoke-dev="' + esc(d.id) + '" style="height:30px;font-size:12px">Revoke</button></td>' +
            '</tr>'
        )).join('');
    }

    devTbody?.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-revoke-dev]');
        if (!btn) return;
        const id = btn.getAttribute('data-revoke-dev');
        const target = trustedDevices.find((d) => d.id === id);
        btn.disabled = true;
        try {
            await dispatchSecApi('security.revoke_device', {
                device_id: id,
                name: target ? target.name : '',
            });
            trustedDevices = trustedDevices.filter((d) => d.id !== id);
            saveDevices(trustedDevices);
            renderDevices();
            showToast((target ? target.name : 'Device') + ' revoked');
        } catch (err) {
            btn.disabled = false;
            showToast((err && err.message) || 'Could not revoke device.');
        }
    });

    renderDevices();

    /* ---------------------------------------------------------------------
     * 6. Login History Filter & Backup Codes Confirmation
     * --------------------------------------------------------------------- */
    const histBtns = Array.from(document.querySelectorAll('[data-hist-filter]'));
    const histRows = Array.from(document.querySelectorAll('#nv-history-tbody tr'));

    histBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-hist-filter');
            histBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            histRows.forEach((row) => {
                const st = row.getAttribute('data-hist-status');
                row.hidden = (filter !== 'all' && st !== filter);
            });
        });
    });

    const genBackupBtn = document.getElementById('nv-gen-backup-btn');
    const backupConfirmBar = document.getElementById('nv-backup-confirm-bar');
    const backupResult = document.getElementById('nv-backup-result');
    const backupGrid = document.getElementById('nv-backup-grid');
    let latestBackupCodes = [];

    genBackupBtn?.addEventListener('click', () => {
        if (backupConfirmBar) backupConfirmBar.hidden = false;
    });

    document.getElementById('nv-backup-cancel')?.addEventListener('click', () => {
        if (backupConfirmBar) backupConfirmBar.hidden = true;
    });

    document.getElementById('nv-backup-confirm')?.addEventListener('click', async (e) => {
        const btn = e.currentTarget;
        btn.disabled = true;
        try {
            await dispatchSecApi('security.update_2fa', {
                action: 'regenerate_codes',
                enabled: Boolean(twoFaState.enabled),
                method: twoFaState.method,
            });
            latestBackupCodes = generateCodes();
            if (backupConfirmBar) backupConfirmBar.hidden = true;
            if (backupGrid) {
                backupGrid.innerHTML = latestBackupCodes.map((c) => '<div class="nv-sec-code-item">' + c + '</div>').join('');
            }
            if (backupResult) backupResult.hidden = false;
            showToast('Generated 6 new backup codes');
        } catch (err) {
            showToast((err && err.message) || 'Could not regenerate backup codes.');
        } finally {
            btn.disabled = false;
        }
    });

    document.getElementById('nv-backup-copy')?.addEventListener('click', () => {
        copyText(latestBackupCodes.join('\n'), 'Backup codes copied');
    });

    document.getElementById('nv-backup-dl')?.addEventListener('click', () => {
        downloadCodes(latestBackupCodes, 'nesvra-backup-codes.txt');
        showToast('Backup codes downloaded');
    });
})();
</script>
