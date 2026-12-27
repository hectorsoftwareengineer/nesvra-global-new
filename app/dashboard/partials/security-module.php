<?php

declare(strict_types=1);
/**
 * Shared Security Module (app/dashboard/partials/security-module.php)
 * Reusable 3-tab Security UI across Corporate, Developer, Partner, and future workspaces.
 * Pass $nvSecCfg = [
 *   'email','phone','totp_key','pin_desc','devices','sessions',
 *   // optional:
 *   'twofa_method','alerts_enabled','api' => ['endpoint_base','csrf_header','routes']
 * ].
 */
$nvSecCfg = is_array($nvSecCfg ?? null) ? $nvSecCfg : [];
$sEmail   = (string) ($nvSecCfg['email'] ?? 'admin@example.com');
$sPhone   = (string) ($nvSecCfg['phone'] ?? '+234 800 000 0000');
$sTotp    = (string) ($nvSecCfg['totp_key'] ?? 'NSVR-SEC-4419-KEY');
$sPinDesc = (string) ($nvSecCfg['pin_desc'] ?? 'A 4 to 6 digit PIN confirms high-value approvals and payouts.');

$twofaLabels = [
    'totp'  => 'Authenticator',
    'sms'   => 'SMS OTP',
    'email' => 'Email OTP',
];
$rawTwofa = strtolower(trim((string) ($nvSecCfg['twofa_method'] ?? 'totp')));
$sTwofaMethod = match (true) {
    str_contains($rawTwofa, 'sms')   => 'sms',
    str_contains($rawTwofa, 'email') => 'email',
    default                          => 'totp',
};
$sTwofaLabel = $twofaLabels[$sTwofaMethod];

$sAlertsEnabled = array_key_exists('alerts_enabled', $nvSecCfg)
    ? (bool) $nvSecCfg['alerts_enabled']
    : true;

$sDevices = is_array($nvSecCfg['devices'] ?? null) ? array_values($nvSecCfg['devices']) : [
    ['id' => 'DEV-0', 'name' => 'Chrome on Windows', 'loc' => 'Lagos, NG', 'seen' => 'Active now', 'current' => true],
];
$sSessions = is_array($nvSecCfg['sessions'] ?? null) ? array_values($nvSecCfg['sessions']) : [
    ['id' => 'SES-0', 'user' => 'Account Owner', 'role' => 'Admin', 'ip' => '102.89.32.14', 'seen' => 'Active now'],
];

$otherDevCount = 0;
foreach ($sDevices as $dv) {
    if (empty($dv['current'])) {
        $otherDevCount++;
    }
}

$hasExplicitCurrentSess = false;
foreach ($sSessions as $ss) {
    if (!empty($ss['current'])) {
        $hasExplicitCurrentSess = true;
        break;
    }
}
$otherSessCount = 0;
foreach ($sSessions as $i => $ss) {
    $isOwner = $hasExplicitCurrentSess ? !empty($ss['current']) : ($i === 0);
    if (!$isOwner) {
        $otherSessCount++;
    }
}

$rawApi = is_array($nvSecCfg['api'] ?? null) ? $nvSecCfg['api'] : [];
$rawRoutes = is_array($rawApi['routes'] ?? null) ? $rawApi['routes'] : [];
$sApiRoutes = [];
foreach ($rawRoutes as $rk => $rv) {
    $sApiRoutes[(string) $rk] = (string) $rv;
}
$sApi = [
    'endpoint_base' => trim((string) ($rawApi['endpoint_base'] ?? '')),
    'csrf_header'   => trim((string) ($rawApi['csrf_header'] ?? 'X-CSRF-Token')),
    'routes'        => $sApiRoutes,
];

$sBootConfig = [
    'twofa_method'   => $sTwofaMethod,
    'twofa_labels'   => $twofaLabels,
    'alerts_enabled' => $sAlertsEnabled,
    'email'          => $sEmail,
    'phone'          => $sPhone,
    'api'            => $sApi,
];
$sBootJson = json_encode(
    $sBootConfig,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES
) ?: '{}';

$rawTab = strtolower(trim((string) ($_GET['tab'] ?? 'overview')));
$activeTab = in_array($rawTab, ['overview', 'devices', 'sessions'], true) ? $rawTab : 'overview';
?>
<style>
.nv-smod-stack { display: flex; flex-direction: column; gap: 12px; }
.nv-smod-row {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 18px 20px; border-radius: var(--nv-radius);
    background: var(--nv-card); border: 1px solid var(--nv-line); flex-wrap: wrap;
}
.nv-smod-row h3 { margin: 0 0 3px; font-size: 15px; font-weight: 700; color: var(--nv-ink); }
.nv-smod-row p { margin: 0; font-size: 13px; color: var(--nv-muted); }
.nv-smod-opts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-bottom: 14px; }
.nv-smod-opt {
    padding: 10px 8px; border-radius: 10px; border: 1.5px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600; cursor: pointer; text-align: center;
}
.nv-smod-opt.is-active { border-color: var(--nv-accent); background: rgba(255,138,0,0.09); color: var(--nv-accent); }
.nv-smod-inline { display: flex; gap: 8px; align-items: center; margin-bottom: 10px; }
.nv-smod-inline .nv-input { flex: 1; min-width: 0; margin-bottom: 0; }
.nv-smod-err { margin: 0 0 10px; font-size: 12.5px; font-weight: 600; color: #dc2626; }
.nv-smod-empty { text-align: center; padding: 20px 14px !important; color: var(--nv-muted); font-size: 13px; }
.nv-smod-btn-sm { height: 38px; padding: 0 14px; white-space: nowrap; flex-shrink: 0; }
</style>

<div class="nv-ov" id="nv-smod-page">
    <nav class="nv-tabs" role="tablist" aria-label="Security sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'overview' ? ' is-active' : '' ?>" data-smod-tab="overview" role="tab" aria-selected="<?= $activeTab === 'overview' ? 'true' : 'false' ?>" aria-controls="nv-smod-panel-overview">Sign-in &amp; 2FA</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'devices' ? ' is-active' : '' ?>" data-smod-tab="devices" role="tab" aria-selected="<?= $activeTab === 'devices' ? 'true' : 'false' ?>" aria-controls="nv-smod-panel-devices">Trusted devices <span class="nv-tabs__badge" id="nv-smod-dcnt"><?= count($sDevices) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'sessions' ? ' is-active' : '' ?>" data-smod-tab="sessions" role="tab" aria-selected="<?= $activeTab === 'sessions' ? 'true' : 'false' ?>" aria-controls="nv-smod-panel-sessions">Active sessions <span class="nv-tabs__badge" id="nv-smod-scnt"><?= count($sSessions) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div id="nv-smod-panel-overview" role="tabpanel" data-smod-panel="overview"<?= $activeTab === 'overview' ? '' : ' hidden' ?>>
        <div class="nv-smod-stack">
            <section class="nv-smod-row">
                <div>
                    <h3>Two-step verification (2FA) <span class="nv-pill is-good" id="nv-smod-2fa-pill" style="margin-left:8px">Enabled &middot; <?= htmlspecialchars($sTwofaLabel, ENT_QUOTES, 'UTF-8') ?></span></h3>
                    <p id="nv-smod-2fa-sub">Active method: <?= htmlspecialchars($sTwofaLabel, ENT_QUOTES, 'UTF-8') ?>. Switch between authenticator app, SMS, or email OTP anytime.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-smod-2faopen" style="height:38px;padding:0 16px">Configure 2FA</button>
            </section>
            <section class="nv-smod-row">
                <div>
                    <h3>Account password</h3>
                    <p>Requires 6-digit OTP verification before setting a new password.</p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-smod-pwdopen" style="height:38px;padding:0 16px">Reset password</button>
            </section>
            <section class="nv-smod-row">
                <div>
                    <h3>Transaction PIN</h3>
                    <p><?= htmlspecialchars($sPinDesc, ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-smod-pinopen" style="height:38px;padding:0 16px">Reset PIN</button>
            </section>
            <section class="nv-smod-row">
                <div>
                    <h3>Login &amp; high-value alerts</h3>
                    <p>Receive an instant notification when a new device signs in.</p>
                </div>
                <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer">
                    <input type="checkbox" id="nv-smod-alert"<?= $sAlertsEnabled ? ' checked' : '' ?>>
                    <span id="nv-smod-alert-lbl"><?= $sAlertsEnabled ? 'Enabled' : 'Disabled' ?></span>
                </label>
            </section>
        </div>
    </div>

    <div id="nv-smod-panel-devices" role="tabpanel" data-smod-panel="devices"<?= $activeTab === 'devices' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Trusted devices</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Devices allowed to skip repeat sign-in prompts.</p>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Device</th><th>Location</th><th>Last seen</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-smod-dev-body">
                        <?php foreach ($sDevices as $i => $dv): ?>
                            <?php
                            $isCurrent = !empty($dv['current']);
                            $devId = (string) ($dv['id'] ?? $i);
                            $devName = (string) ($dv['name'] ?? '');
                            $devLoc = (string) ($dv['loc'] ?? '');
                            $devSeen = (string) ($dv['seen'] ?? '');
                            ?>
                            <tr data-smod-dev="<?= $isCurrent ? 'current' : 'other' ?>" data-id="<?= htmlspecialchars($devId, ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Device"><strong><?= htmlspecialchars($devName, ENT_QUOTES, 'UTF-8') ?></strong><?= $isCurrent ? ' <span class="nv-pill is-info" style="margin-left:6px">Current</span>' : '' ?></td>
                                <td data-label="Location"><?= htmlspecialchars($devLoc, ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Last seen"><span class="nv-muted"><?= htmlspecialchars($devSeen, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num"><?php if (!$isCurrent): ?><button type="button" class="nv-btn-ghost" data-smod-revoke style="height:32px;padding:0 12px;font-size:12px">Revoke</button><?php else: ?><span class="nv-muted">Active</span><?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr data-smod-dev-empty<?= $otherDevCount > 0 ? ' hidden' : '' ?>>
                            <td colspan="4" class="nv-smod-empty"><?= count($sDevices) === 0 ? 'No trusted devices found.' : 'No other trusted devices. Only your current device is trusted.' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div id="nv-smod-panel-sessions" role="tabpanel" data-smod-panel="sessions"<?= $activeTab === 'sessions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Active sessions</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Review and sign out active browser or team sessions.</p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-smod-killall" style="height:34px;padding:0 12px;font-size:12px"<?= $otherSessCount === 0 ? ' disabled' : '' ?>>Sign out others</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>User</th><th>Role / Context</th><th>IP address</th><th>Activity</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-smod-sess-body">
                        <?php foreach ($sSessions as $i => $ss): ?>
                            <?php
                            $isOwner = $hasExplicitCurrentSess ? !empty($ss['current']) : ($i === 0);
                            $sessId = (string) ($ss['id'] ?? $i);
                            $sessUser = (string) ($ss['user'] ?? '');
                            $sessRole = (string) ($ss['role'] ?? '');
                            $sessIp = (string) ($ss['ip'] ?? '');
                            $sessSeen = (string) ($ss['seen'] ?? '');
                            ?>
                            <tr data-smod-sess="<?= $isOwner ? 'owner' : 'other' ?>" data-id="<?= htmlspecialchars($sessId, ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="User"><strong><?= htmlspecialchars($sessUser, ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Role"><?= htmlspecialchars($sessRole, ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="IP"><code><?= htmlspecialchars($sessIp, ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Activity"><span class="nv-muted"><?= htmlspecialchars($sessSeen, ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num"><?php if (!$isOwner): ?><button type="button" class="nv-btn-ghost" data-smod-so style="height:32px;padding:0 12px;font-size:12px">Sign out</button><?php else: ?><span class="nv-pill is-good">This session</span><?php endif; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr data-smod-sess-empty<?= $otherSessCount > 0 ? ' hidden' : '' ?>>
                            <td colspan="5" class="nv-smod-empty"><?= count($sSessions) === 0 ? 'No active sessions found.' : 'No other active sessions. Only this session is signed in.' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- 2FA Modal -->
<div class="nv-modal" id="nv-smod-2fa" hidden>
    <div class="nv-modal__backdrop" data-smod-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-smod-2fa-title" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-smod-close>&times;</button>
        <h3 class="nv-modal__title" id="nv-smod-2fa-title" style="margin:0 0 10px">Configure two-step verification</h3>
        <div class="nv-smod-opts" role="group" aria-label="2FA method">
            <button type="button" class="nv-smod-opt<?= $sTwofaMethod === 'totp' ? ' is-active' : '' ?>" data-smod-2m="totp">Authenticator</button>
            <button type="button" class="nv-smod-opt<?= $sTwofaMethod === 'sms' ? ' is-active' : '' ?>" data-smod-2m="sms">SMS OTP</button>
            <button type="button" class="nv-smod-opt<?= $sTwofaMethod === 'email' ? ' is-active' : '' ?>" data-smod-2m="email">Email OTP</button>
        </div>
        <div data-smod-2b="totp"<?= $sTwofaMethod === 'totp' ? '' : ' hidden' ?> style="font-size:13px;margin-bottom:12px">
            <p class="nv-muted" style="margin:0 0 8px">Add this setup key to Google Authenticator, Authy, or 1Password:</p>
            <div style="padding:12px;border-radius:12px;background:var(--nv-card-2);border:1px dashed var(--nv-line-2);text-align:center"><strong style="letter-spacing:0.1em"><?= htmlspecialchars($sTotp, ENT_QUOTES, 'UTF-8') ?></strong></div>
        </div>
        <div data-smod-2b="sms"<?= $sTwofaMethod === 'sms' ? '' : ' hidden' ?> style="font-size:13px;margin-bottom:12px">
            <p class="nv-muted" style="margin:0 0 8px">Send a 6-digit code to <strong><?= htmlspecialchars($sPhone, ENT_QUOTES, 'UTF-8') ?></strong>.</p>
            <button type="button" class="nv-btn-ghost" data-smod-send="sms" style="height:36px;padding:0 14px">Send SMS code</button>
        </div>
        <div data-smod-2b="email"<?= $sTwofaMethod === 'email' ? '' : ' hidden' ?> style="font-size:13px;margin-bottom:12px">
            <p class="nv-muted" style="margin:0 0 8px">Send a 6-digit code to <strong><?= htmlspecialchars($sEmail, ENT_QUOTES, 'UTF-8') ?></strong>.</p>
            <button type="button" class="nv-btn-ghost" data-smod-send="email" style="height:36px;padding:0 14px">Send email code</button>
        </div>
        <form id="nv-smod-2fform" novalidate style="display:flex;flex-direction:column;gap:10px">
            <div>
                <label class="nv-field__label" for="nv-smod-2fcode">6-digit code</label>
                <input type="text" class="nv-input" id="nv-smod-2fcode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="123456" required>
            </div>
            <p class="nv-smod-err" id="nv-smod-2ferr" hidden></p>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Verify &amp; save 2FA</button>
        </form>
    </div>
</div>

<!-- 2-Step Password Modal -->
<div class="nv-modal" id="nv-smod-pwd" hidden>
    <div class="nv-modal__backdrop" data-smod-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-smod-pwd-title" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-smod-close>&times;</button>
        <h3 class="nv-modal__title" id="nv-smod-pwd-title" style="margin:0 0 8px">Reset password</h3>
        <div id="nv-smod-pw1">
            <p class="nv-muted" style="margin:0 0 12px;font-size:13px">Step 1 of 2: Verify your identity with a one-time code.</p>
            <div class="nv-smod-inline">
                <select class="nv-input" id="nv-smod-pwch" aria-label="Verification channel">
                    <option value="email">Email OTP (<?= htmlspecialchars($sEmail, ENT_QUOTES, 'UTF-8') ?>)</option>
                    <option value="sms">SMS OTP (<?= htmlspecialchars($sPhone, ENT_QUOTES, 'UTF-8') ?>)</option>
                    <option value="totp">Authenticator App</option>
                </select>
                <button type="button" class="nv-btn-ghost nv-smod-btn-sm" id="nv-smod-pwsend">Send code</button>
            </div>
            <input type="text" class="nv-input" id="nv-smod-pwotp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="Enter 6-digit code" style="margin-bottom:10px">
            <p class="nv-smod-err" id="nv-smod-pw1err" hidden></p>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-smod-pwnext" style="width:100%;height:40px;justify-content:center">Verify &amp; continue</button>
        </div>
        <form id="nv-smod-pw2" hidden novalidate style="display:flex;flex-direction:column;gap:12px">
            <p class="nv-muted" style="margin:0;font-size:13px">Step 2 of 2: Set your new strong password.</p>
            <div>
                <label class="nv-field__label" for="nv-smod-pwnew">New password</label>
                <input type="password" class="nv-input" id="nv-smod-pwnew" minlength="8" autocomplete="new-password" required>
            </div>
            <div>
                <label class="nv-field__label" for="nv-smod-pwconf">Confirm password</label>
                <input type="password" class="nv-input" id="nv-smod-pwconf" minlength="8" autocomplete="new-password" required>
            </div>
            <p class="nv-smod-err" id="nv-smod-pw2err" hidden></p>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Update password</button>
        </form>
    </div>
</div>

<!-- 2-Step PIN Modal -->
<div class="nv-modal" id="nv-smod-pin" hidden>
    <div class="nv-modal__backdrop" data-smod-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-smod-pin-title" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-smod-close>&times;</button>
        <h3 class="nv-modal__title" id="nv-smod-pin-title" style="margin:0 0 8px">Reset transaction PIN</h3>
        <div id="nv-smod-pi1">
            <p class="nv-muted" style="margin:0 0 12px;font-size:13px">Step 1 of 2: Verify your identity before changing your PIN.</p>
            <div class="nv-smod-inline">
                <select class="nv-input" id="nv-smod-pich" aria-label="Verification channel">
                    <option value="sms">SMS OTP (<?= htmlspecialchars($sPhone, ENT_QUOTES, 'UTF-8') ?>)</option>
                    <option value="email">Email OTP (<?= htmlspecialchars($sEmail, ENT_QUOTES, 'UTF-8') ?>)</option>
                    <option value="totp">Authenticator App</option>
                </select>
                <button type="button" class="nv-btn-ghost nv-smod-btn-sm" id="nv-smod-pisend">Send code</button>
            </div>
            <input type="text" class="nv-input" id="nv-smod-piotp" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="Enter 6-digit code" style="margin-bottom:10px">
            <p class="nv-smod-err" id="nv-smod-pi1err" hidden></p>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-smod-pinext" style="width:100%;height:40px;justify-content:center">Verify &amp; continue</button>
        </div>
        <form id="nv-smod-pi2" hidden novalidate style="display:flex;flex-direction:column;gap:12px">
            <p class="nv-muted" style="margin:0;font-size:13px">Step 2 of 2: Choose a 4 to 6 digit transaction PIN.</p>
            <div>
                <label class="nv-field__label" for="nv-smod-pinew">New PIN</label>
                <input type="password" class="nv-input" id="nv-smod-pinew" inputmode="numeric" maxlength="6" autocomplete="new-password" placeholder="4 to 6 digits" required>
            </div>
            <div>
                <label class="nv-field__label" for="nv-smod-piconf">Confirm PIN</label>
                <input type="password" class="nv-input" id="nv-smod-piconf" inputmode="numeric" maxlength="6" autocomplete="new-password" placeholder="Repeat PIN" required>
            </div>
            <p class="nv-smod-err" id="nv-smod-pi2err" hidden></p>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Save PIN</button>
        </form>
    </div>
</div>

<script>
(() => {
    const cfg = <?= $sBootJson ?>;
    const page = document.getElementById('nv-smod-page');
    if (!page) return;

    const api = cfg.api && typeof cfg.api === 'object' ? cfg.api : {};
    const twofaLabels = cfg.twofa_labels || { totp: 'Authenticator', sms: 'SMS OTP', email: 'Email OTP' };
    let savedTwofaMethod = cfg.twofa_method && twofaLabels[cfg.twofa_method] ? cfg.twofa_method : 'totp';
    let selectedTwofaMethod = savedTwofaMethod;
    let pwVerified = { channel: 'email', otp: '' };
    let piVerified = { channel: 'sms', otp: '' };

    const OTP_RE = /^[0-9]{6}$/;
    const PIN_RE = /^[0-9]{4,6}$/;

    function esc(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toast(msg, tone) {
        if (window.nvToast) window.nvToast(msg, tone);
    }

    function setErr(el, msg) {
        if (!el) return;
        if (msg) {
            el.textContent = msg;
            el.hidden = false;
        } else {
            el.textContent = '';
            el.hidden = true;
        }
    }

    function joinEndpoint(base, route) {
        const b = String(base || '').trim();
        const r = String(route || '').trim();
        if (!b || !r) return '';
        if (/^https?:\/\//i.test(r)) return r;
        return b.replace(/\/+$/, '') + '/' + r.replace(/^\/+/, '');
    }

    function nvSecDispatch(action, payload) {
        const routes = api.routes && typeof api.routes === 'object' ? api.routes : {};
        const route = typeof routes[action] === 'string' ? routes[action].trim() : '';
        const url = joinEndpoint(api.endpoint_base, route);
        const eventEndpoint = url || route;

        window.dispatchEvent(new CustomEvent('nv:security:action', {
            detail: { action, payload, endpoint: eventEndpoint }
        }));

        if (url) {
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            };
            const csrfHeader = String(api.csrf_header || 'X-CSRF-Token').trim();
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? String(csrfMeta.getAttribute('content') || '').trim() : '';
            if (csrfHeader && csrfToken) {
                headers[csrfHeader] = csrfToken;
            }
            return fetch(url, {
                method: 'POST',
                headers,
                body: JSON.stringify(payload)
            }).then(async (res) => {
                let data = null;
                try { data = await res.json(); } catch (e) {}
                if (!res.ok) {
                    const err = new Error((data && data.message) ? String(data.message) : 'Security request failed.');
                    err.status = res.status;
                    err.data = data;
                    throw err;
                }
                return data || { ok: true, action, payload };
            });
        }

        return Promise.resolve({ ok: true, mode: 'preview', action, payload });
    }

    function channelLabel(ch) {
        if (ch === 'sms') return 'SMS';
        if (ch === 'email') return 'Email';
        return 'Authenticator';
    }

    function channelTarget(ch) {
        if (ch === 'sms') return String(cfg.phone || '');
        if (ch === 'email') return String(cfg.email || '');
        return '';
    }

    // Tabs and sliding underline
    const tabs = Array.from(page.querySelectorAll('[data-smod-tab]'));
    const panels = Array.from(page.querySelectorAll('[data-smod-panel]'));
    const line = page.querySelector('.nv-tabs__line');

    function moveLine(el) {
        if (line && el) {
            line.style.width = el.offsetWidth + 'px';
            line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
        }
    }

    function recalcLine() {
        const active = page.querySelector('.nv-tabs__item.is-active');
        if (active) moveLine(active);
    }

    requestAnimationFrame(recalcLine);
    window.addEventListener('resize', () => requestAnimationFrame(recalcLine));

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const key = tab.dataset.smodTab;
            tabs.forEach((btn) => {
                const isOn = btn === tab;
                btn.classList.toggle('is-active', isOn);
                btn.setAttribute('aria-selected', isOn ? 'true' : 'false');
                if (isOn) moveLine(btn);
            });
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.smodPanel !== key;
            });
            try {
                const url = new URL(window.location.href);
                if (key === 'overview') url.searchParams.delete('tab');
                else url.searchParams.set('tab', key);
                window.history.replaceState({}, '', url.toString());
            } catch (e) {}
        });
    });

    // Badge counts and empty-state synchronization
    const devCountEl = document.getElementById('nv-smod-dcnt');
    const sessCountEl = document.getElementById('nv-smod-scnt');
    const devEmptyRow = page.querySelector('[data-smod-dev-empty]');
    const sessEmptyRow = page.querySelector('[data-smod-sess-empty]');
    const killAllBtn = document.getElementById('nv-smod-killall');

    function sync() {
        const allDevs = page.querySelectorAll('[data-smod-dev]');
        const otherDevs = page.querySelectorAll('[data-smod-dev="other"]');
        if (devCountEl) devCountEl.textContent = String(allDevs.length);
        if (devEmptyRow) {
            devEmptyRow.hidden = otherDevs.length > 0;
            const cell = devEmptyRow.querySelector('td');
            if (cell) {
                cell.textContent = allDevs.length === 0
                    ? 'No trusted devices found.'
                    : 'No other trusted devices. Only your current device is trusted.';
            }
        }

        const allSess = page.querySelectorAll('[data-smod-sess]');
        const otherSess = page.querySelectorAll('[data-smod-sess="other"]');
        if (sessCountEl) sessCountEl.textContent = String(allSess.length);
        if (sessEmptyRow) {
            sessEmptyRow.hidden = otherSess.length > 0;
            const cell = sessEmptyRow.querySelector('td');
            if (cell) {
                cell.textContent = allSess.length === 0
                    ? 'No active sessions found.'
                    : 'No other active sessions. Only this session is signed in.';
            }
        }
        if (killAllBtn) killAllBtn.disabled = otherSess.length === 0;
    }

    // Modals
    const m2 = document.getElementById('nv-smod-2fa');
    const mp = document.getElementById('nv-smod-pwd');
    const mi = document.getElementById('nv-smod-pin');

    function closeAllModals() {
        if (m2) m2.hidden = true;
        if (mp) mp.hidden = true;
        if (mi) mi.hidden = true;
    }

    document.querySelectorAll('[data-smod-close]').forEach((el) => {
        el.addEventListener('click', closeAllModals);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && ((m2 && !m2.hidden) || (mp && !mp.hidden) || (mi && !mi.hidden))) {
            closeAllModals();
        }
    });

    // 2FA Modal
    const twofaPill = document.getElementById('nv-smod-2fa-pill');
    const twofaSub = document.getElementById('nv-smod-2fa-sub');
    const twofaCode = document.getElementById('nv-smod-2fcode');
    const twofaErr = document.getElementById('nv-smod-2ferr');
    const twofaForm = document.getElementById('nv-smod-2fform');
    const twofaOpts = Array.from(document.querySelectorAll('[data-smod-2m]'));
    const twofaBodies = Array.from(document.querySelectorAll('[data-smod-2b]'));

    function setTwofaTab(method) {
        selectedTwofaMethod = twofaLabels[method] ? method : 'totp';
        twofaOpts.forEach((btn) => {
            btn.classList.toggle('is-active', btn.dataset.smod2m === selectedTwofaMethod);
        });
        twofaBodies.forEach((body) => {
            body.hidden = body.dataset.smod2b !== selectedTwofaMethod;
        });
        setErr(twofaErr, '');
    }

    function updateTwofaOverview(method) {
        const label = twofaLabels[method] || 'Authenticator';
        if (twofaPill) twofaPill.innerHTML = 'Enabled &middot; ' + esc(label);
        if (twofaSub) twofaSub.textContent = 'Active method: ' + label + '. Switch between authenticator app, SMS, or email OTP anytime.';
    }

    document.getElementById('nv-smod-2faopen').addEventListener('click', () => {
        setTwofaTab(savedTwofaMethod);
        if (twofaCode) twofaCode.value = '';
        setErr(twofaErr, '');
        m2.hidden = false;
        if (twofaCode) setTimeout(() => twofaCode.focus(), 20);
    });

    twofaOpts.forEach((btn) => {
        btn.addEventListener('click', () => setTwofaTab(btn.dataset.smod2m));
    });

    document.querySelectorAll('[data-smod-send]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const channel = String(btn.dataset.smodSend || 'sms').toLowerCase();
            const label = channelLabel(channel);
            const target = channelTarget(channel);
            nvSecDispatch('send_otp', { context: '2fa', channel, target })
                .then(() => {
                    toast(target ? `${label} OTP code sent to ${target}.` : `${label} OTP code sent.`);
                })
                .catch((err) => {
                    toast((err && err.message) || `Unable to send ${label} code.`, 'bad');
                });
        });
    });

    twofaForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const code = twofaCode ? twofaCode.value.trim() : '';
        if (!OTP_RE.test(code)) {
            setErr(twofaErr, 'Enter a valid 6-digit numeric code.');
            toast('Enter a valid 6-digit numeric code.', 'warn');
            if (twofaCode) twofaCode.focus();
            return;
        }
        setErr(twofaErr, '');
        const method = selectedTwofaMethod;
        const submitBtn = twofaForm.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        nvSecDispatch('update_2fa', { method, code })
            .then(() => {
                savedTwofaMethod = method;
                updateTwofaOverview(method);
                m2.hidden = true;
                twofaForm.reset();
                toast(`Two-step verification updated (${twofaLabels[method] || 'Authenticator'}).`);
            })
            .catch((err) => {
                const msg = (err && err.message) || 'Unable to update two-step verification.';
                setErr(twofaErr, msg);
                toast(msg, 'bad');
            })
            .finally(() => {
                if (submitBtn) submitBtn.disabled = false;
            });
    });

    // Password Modal
    const pw1 = document.getElementById('nv-smod-pw1');
    const pw2 = document.getElementById('nv-smod-pw2');
    const pwCh = document.getElementById('nv-smod-pwch');
    const pwOtp = document.getElementById('nv-smod-pwotp');
    const pwNew = document.getElementById('nv-smod-pwnew');
    const pwConf = document.getElementById('nv-smod-pwconf');
    const pw1Err = document.getElementById('nv-smod-pw1err');
    const pw2Err = document.getElementById('nv-smod-pw2err');

    function resetPwdModal() {
        pwVerified = { channel: 'email', otp: '' };
        if (pwCh) pwCh.selectedIndex = 0;
        if (pwOtp) pwOtp.value = '';
        if (pwNew) pwNew.value = '';
        if (pwConf) pwConf.value = '';
        setErr(pw1Err, '');
        setErr(pw2Err, '');
        if (pw1) pw1.hidden = false;
        if (pw2) pw2.hidden = true;
    }

    document.getElementById('nv-smod-pwdopen').addEventListener('click', () => {
        resetPwdModal();
        mp.hidden = false;
        if (pwOtp) setTimeout(() => pwOtp.focus(), 20);
    });

    document.getElementById('nv-smod-pwsend').addEventListener('click', () => {
        const channel = pwCh ? pwCh.value : 'email';
        const label = channelLabel(channel);
        const target = channelTarget(channel);
        nvSecDispatch('send_otp', { context: 'password_reset', channel, target })
            .then(() => {
                if (channel === 'totp') {
                    toast('Open your authenticator app for your 6-digit code.');
                } else {
                    toast(target ? `${label} OTP code sent to ${target}.` : `${label} OTP code sent.`);
                }
            })
            .catch((err) => {
                toast((err && err.message) || `Unable to send ${label} code.`, 'bad');
            });
    });

    document.getElementById('nv-smod-pwnext').addEventListener('click', () => {
        const code = pwOtp ? pwOtp.value.trim() : '';
        if (!OTP_RE.test(code)) {
            setErr(pw1Err, 'Enter a valid 6-digit numeric OTP code.');
            toast('Enter a valid 6-digit numeric OTP code.', 'warn');
            if (pwOtp) pwOtp.focus();
            return;
        }
        setErr(pw1Err, '');
        pwVerified = { channel: pwCh ? pwCh.value : 'email', otp: code };
        pw1.hidden = true;
        pw2.hidden = false;
        if (pwNew) setTimeout(() => pwNew.focus(), 20);
    });

    pw2.addEventListener('submit', (e) => {
        e.preventDefault();
        const newPassword = pwNew ? pwNew.value : '';
        const confirmPassword = pwConf ? pwConf.value : '';
        if (newPassword.length < 8) {
            setErr(pw2Err, 'Password must be at least 8 characters.');
            toast('Password must be at least 8 characters.', 'warn');
            if (pwNew) pwNew.focus();
            return;
        }
        if (newPassword !== confirmPassword) {
            setErr(pw2Err, 'Passwords do not match.');
            toast('Passwords do not match.', 'warn');
            if (pwConf) pwConf.focus();
            return;
        }
        setErr(pw2Err, '');
        const submitBtn = pw2.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        nvSecDispatch('reset_password', {
            channel: pwVerified.channel,
            otp: pwVerified.otp,
            new_password: newPassword,
            confirm_password: confirmPassword
        })
            .then(() => {
                mp.hidden = true;
                resetPwdModal();
                toast('Password updated.');
            })
            .catch((err) => {
                const msg = (err && err.message) || 'Unable to update password.';
                setErr(pw2Err, msg);
                toast(msg, 'bad');
            })
            .finally(() => {
                if (submitBtn) submitBtn.disabled = false;
            });
    });

    // PIN Modal
    const pi1 = document.getElementById('nv-smod-pi1');
    const pi2 = document.getElementById('nv-smod-pi2');
    const piCh = document.getElementById('nv-smod-pich');
    const piOtp = document.getElementById('nv-smod-piotp');
    const piNew = document.getElementById('nv-smod-pinew');
    const piConf = document.getElementById('nv-smod-piconf');
    const pi1Err = document.getElementById('nv-smod-pi1err');
    const pi2Err = document.getElementById('nv-smod-pi2err');

    function resetPinModal() {
        piVerified = { channel: 'sms', otp: '' };
        if (piCh) piCh.selectedIndex = 0;
        if (piOtp) piOtp.value = '';
        if (piNew) piNew.value = '';
        if (piConf) piConf.value = '';
        setErr(pi1Err, '');
        setErr(pi2Err, '');
        if (pi1) pi1.hidden = false;
        if (pi2) pi2.hidden = true;
    }

    document.getElementById('nv-smod-pinopen').addEventListener('click', () => {
        resetPinModal();
        mi.hidden = false;
        if (piOtp) setTimeout(() => piOtp.focus(), 20);
    });

    document.getElementById('nv-smod-pisend').addEventListener('click', () => {
        const channel = piCh ? piCh.value : 'sms';
        const label = channelLabel(channel);
        const target = channelTarget(channel);
        nvSecDispatch('send_otp', { context: 'pin_reset', channel, target })
            .then(() => {
                if (channel === 'totp') {
                    toast('Open your authenticator app for your 6-digit code.');
                } else {
                    toast(target ? `${label} OTP code sent to ${target}.` : `${label} OTP code sent.`);
                }
            })
            .catch((err) => {
                toast((err && err.message) || `Unable to send ${label} code.`, 'bad');
            });
    });

    document.getElementById('nv-smod-pinext').addEventListener('click', () => {
        const code = piOtp ? piOtp.value.trim() : '';
        if (!OTP_RE.test(code)) {
            setErr(pi1Err, 'Enter a valid 6-digit numeric OTP code.');
            toast('Enter a valid 6-digit numeric OTP code.', 'warn');
            if (piOtp) piOtp.focus();
            return;
        }
        setErr(pi1Err, '');
        piVerified = { channel: piCh ? piCh.value : 'sms', otp: code };
        pi1.hidden = true;
        pi2.hidden = false;
        if (piNew) setTimeout(() => piNew.focus(), 20);
    });

    pi2.addEventListener('submit', (e) => {
        e.preventDefault();
        const newPin = piNew ? piNew.value.trim() : '';
        const confirmPin = piConf ? piConf.value.trim() : '';
        if (!PIN_RE.test(newPin)) {
            setErr(pi2Err, 'PIN must be 4 to 6 numeric digits.');
            toast('PIN must be 4 to 6 numeric digits.', 'warn');
            if (piNew) piNew.focus();
            return;
        }
        if (newPin !== confirmPin) {
            setErr(pi2Err, 'PINs do not match.');
            toast('PINs do not match.', 'warn');
            if (piConf) piConf.focus();
            return;
        }
        setErr(pi2Err, '');
        const submitBtn = pi2.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;

        nvSecDispatch('reset_pin', {
            channel: piVerified.channel,
            otp: piVerified.otp,
            new_pin: newPin,
            confirm_pin: confirmPin
        })
            .then(() => {
                mi.hidden = true;
                resetPinModal();
                toast('Transaction PIN updated.');
            })
            .catch((err) => {
                const msg = (err && err.message) || 'Unable to update transaction PIN.';
                setErr(pi2Err, msg);
                toast(msg, 'bad');
            })
            .finally(() => {
                if (submitBtn) submitBtn.disabled = false;
            });
    });

    // Login alerts toggle
    const alertToggle = document.getElementById('nv-smod-alert');
    const alertLabel = document.getElementById('nv-smod-alert-lbl');
    if (alertToggle) {
        alertToggle.addEventListener('change', (e) => {
            const enabled = Boolean(e.target.checked);
            if (alertLabel) alertLabel.textContent = enabled ? 'Enabled' : 'Disabled';
            nvSecDispatch('toggle_alerts', { enabled })
                .then(() => {
                    toast(`Login alerts ${enabled ? 'enabled' : 'disabled'}.`);
                })
                .catch((err) => {
                    e.target.checked = !enabled;
                    if (alertLabel) alertLabel.textContent = !enabled ? 'Enabled' : 'Disabled';
                    toast((err && err.message) || 'Unable to update alert preference.', 'bad');
                });
        });
    }

    // Trusted devices revoke
    page.querySelectorAll('[data-smod-revoke]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('tr');
            if (!row) return;
            const id = String(row.dataset.id || '');
            btn.disabled = true;
            nvSecDispatch('revoke_device', { id })
                .then(() => {
                    row.remove();
                    sync();
                    toast('Trusted device revoked.');
                })
                .catch((err) => {
                    btn.disabled = false;
                    toast((err && err.message) || 'Unable to revoke trusted device.', 'bad');
                });
        });
    });

    // Active sessions sign out
    page.querySelectorAll('[data-smod-so]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const row = btn.closest('tr');
            if (!row) return;
            const id = String(row.dataset.id || '');
            btn.disabled = true;
            nvSecDispatch('signout_session', { id })
                .then(() => {
                    row.remove();
                    sync();
                    toast('Session signed out.');
                })
                .catch((err) => {
                    btn.disabled = false;
                    toast((err && err.message) || 'Unable to sign out session.', 'bad');
                });
        });
    });

    if (killAllBtn) {
        killAllBtn.addEventListener('click', () => {
            const others = Array.from(page.querySelectorAll('[data-smod-sess="other"]'));
            if (others.length === 0) {
                toast('No other active sessions to sign out.', 'warn');
                return;
            }
            const ids = others.map((row) => String(row.dataset.id || ''));
            killAllBtn.disabled = true;
            nvSecDispatch('signout_others', { ids })
                .then(() => {
                    others.forEach((row) => row.remove());
                    sync();
                    toast('All other sessions signed out.');
                })
                .catch((err) => {
                    killAllBtn.disabled = false;
                    toast((err && err.message) || 'Unable to sign out other sessions.', 'bad');
                });
        });
    }

    sync();
})();
</script>
