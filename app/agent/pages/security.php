<?php

declare(strict_types=1);
/**
 * Agent Security (app/agent/pages/security.php)
 * Clean 3-tab Tostra layout so too much information is never shown at once:
 * - Sign-in & 2FA: 4 clean 1-row-per-card controls + method-specific 2FA & 2-step OTP modals
 * - Trusted devices: device list with live Revoke action
 * - Active sessions: staff sessions across branches with live Sign out / Sign out others
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? 'overview')));
$activeTab = in_array($rawTab, ['overview', 'devices', 'sessions'], true) ? $rawTab : 'overview';

$devices = [
    ['name' => 'Chrome on Windows · Ikeja Main PC', 'loc' => 'Lagos, NG', 'seen' => 'Active now',  'current' => true],
    ['name' => 'iPhone 15 · Kofi Mobile',         'loc' => 'Lagos, NG', 'seen' => '2 hours ago', 'current' => false],
    ['name' => 'Android POS · Lekki Store',       'loc' => 'Lagos, NG', 'seen' => 'Yesterday',   'current' => false],
];
$sessions = [
    ['user' => 'Kofi Mensah (Owner)', 'branch' => 'Ikeja Main',  'ip' => '102.89.32.14', 'seen' => 'Active now'],
    ['user' => 'Damilola Sanni',      'branch' => 'Lekki Store', 'ip' => '102.89.44.88', 'seen' => '18 mins ago'],
    ['user' => 'Seyi Ogunleye',       'branch' => 'Yaba Kiosk',  'ip' => '197.210.52.9', 'seen' => '1 hour ago'],
];
?>

<style>
.nv-asec-stack { display: flex; flex-direction: column; gap: 12px; }
.nv-asec-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 20px;
    border-radius: var(--nv-radius);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    flex-wrap: wrap;
}
.nv-asec-row h3 { margin: 0 0 3px; font-size: 15px; font-weight: 700; color: var(--nv-ink); }
.nv-asec-row p { margin: 0; font-size: 13px; color: var(--nv-muted); }
.nv-asec-opts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-bottom: 14px; }
.nv-asec-opt { padding: 10px 8px; border-radius: 10px; border: 1.5px solid var(--nv-line); background: var(--nv-card); color: var(--nv-ink); font-size: 12.5px; font-weight: 600; cursor: pointer; text-align: center; }
.nv-asec-opt.is-active { border-color: var(--nv-accent); background: rgba(255,138,0,0.09); color: var(--nv-accent); }
</style>

<div class="nv-ov" id="nv-asec-page">
    <nav class="nv-tabs" role="tablist" aria-label="Agent security sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'overview' ? ' is-active' : '' ?>" data-asec-tab="overview" role="tab" aria-selected="<?= $activeTab === 'overview' ? 'true' : 'false' ?>">
            Sign-in &amp; 2FA
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'devices' ? ' is-active' : '' ?>" data-asec-tab="devices" role="tab" aria-selected="<?= $activeTab === 'devices' ? 'true' : 'false' ?>">
            Trusted devices <span class="nv-tabs__badge" id="nv-asec-dcnt"><?= count($devices) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'sessions' ? ' is-active' : '' ?>" data-asec-tab="sessions" role="tab" aria-selected="<?= $activeTab === 'sessions' ? 'true' : 'false' ?>">
            Active sessions <span class="nv-tabs__badge" id="nv-asec-scnt"><?= count($sessions) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Sign-in & 2FA -->
    <div data-asec-panel="overview"<?= $activeTab === 'overview' ? '' : ' hidden' ?>>
        <div class="nv-asec-stack">
            <section class="nv-asec-row">
                <div>
                    <h3>Two-step verification (2FA) <span class="nv-pill is-good" id="nv-asec-2fastatus" style="margin-left:8px">Enabled</span></h3>
                    <p>Protect float allocations, payouts, and staff logins with an authenticator app, SMS, or email OTP.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asec-2faopen" style="height:38px;padding:0 16px">Configure 2FA</button>
            </section>

            <section class="nv-asec-row">
                <div>
                    <h3>Account password</h3>
                    <p>Requires OTP verification before setting a new password. Last changed 42 days ago.</p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-asec-pwdopen" style="height:38px;padding:0 16px">Reset password</button>
            </section>

            <section class="nv-asec-row">
                <div>
                    <h3>Transaction PIN</h3>
                    <p>A 4 to 6 digit PIN authorizes commission payouts and large float transfers.</p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-asec-pinopen" style="height:38px;padding:0 16px">Reset PIN</button>
            </section>

            <section class="nv-asec-row">
                <div>
                    <h3>Login &amp; high-value alerts</h3>
                    <p>Receive an instant email whenever a new device signs in to any branch account.</p>
                </div>
                <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer">
                    <input type="checkbox" id="nv-asec-alert" checked> Enabled
                </label>
            </section>
        </div>
    </div>

    <!-- Tab 2: Trusted Devices -->
    <div data-asec-panel="devices"<?= $activeTab === 'devices' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Trusted devices</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Devices allowed to skip repeat sign-in prompts for your agent account.</p>
                </div>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Device</th><th>Location</th><th>Last seen</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-asec-dbody">
                        <?php foreach ($devices as $dv): ?>
                            <tr data-asec-dev>
                                <td data-label="Device"><strong><?= htmlspecialchars($dv['name'], ENT_QUOTES, 'UTF-8') ?></strong><?= $dv['current'] ? ' <span class="nv-pill is-info" style="margin-left:6px">Current</span>' : '' ?></td>
                                <td data-label="Location"><?= htmlspecialchars($dv['loc'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Last seen"><span class="nv-muted"><?= htmlspecialchars($dv['seen'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <?php if (!$dv['current']): ?><button type="button" class="nv-btn-ghost" data-asec-revoke style="height:32px;padding:0 12px;font-size:12px">Revoke</button><?php else: ?><span class="nv-muted">Active</span><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Tab 3: Active Staff Sessions -->
    <div data-asec-panel="sessions"<?= $activeTab === 'sessions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Active staff sessions</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Review and revoke live sign-ins across your branches.</p>
                </div>
                <button type="button" class="nv-btn-ghost" id="nv-asec-killall" style="height:34px;padding:0 12px;font-size:12px">Sign out others</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>User</th><th>Branch</th><th>IP address</th><th>Activity</th><th class="is-num">Action</th></tr></thead>
                    <tbody id="nv-asec-sbody">
                        <?php foreach ($sessions as $i => $ss): ?>
                            <tr data-asec-sess="<?= $i === 0 ? 'owner' : 'other' ?>">
                                <td data-label="User"><strong><?= htmlspecialchars($ss['user'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Branch"><?= htmlspecialchars($ss['branch'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="IP"><code><?= htmlspecialchars($ss['ip'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Activity"><span class="nv-muted"><?= htmlspecialchars($ss['seen'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <?php if ($i > 0): ?><button type="button" class="nv-btn-ghost" data-asec-so style="height:32px;padding:0 12px;font-size:12px">Sign out</button><?php else: ?><span class="nv-pill is-good">This session</span><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- 2FA Modal (method-specific flows: TOTP / SMS / Email) -->
<div class="nv-modal" id="nv-asec-2fa-modal" hidden>
    <div class="nv-modal__backdrop" data-asec-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asec-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 10px">Configure two-step verification</h3>
        <div class="nv-asec-opts">
            <button type="button" class="nv-asec-opt is-active" data-2fa-m="totp">Authenticator</button>
            <button type="button" class="nv-asec-opt" data-2fa-m="sms">SMS OTP</button>
            <button type="button" class="nv-asec-opt" data-2fa-m="email">Email OTP</button>
        </div>

        <div data-2fa-body="totp" style="font-size:13px">
            <p class="nv-muted" style="margin:0 0 10px">Scan this setup key in Google Authenticator, Authy, or 1Password:</p>
            <div style="padding:14px;border-radius:12px;background:var(--nv-card-2);border:1px dashed var(--nv-line-2);text-align:center;margin-bottom:12px">
                <strong style="letter-spacing:0.12em">NSVR-KOFI-4419-GOLD</strong>
                <div class="nv-muted" style="font-size:11.5px;margin-top:4px">Manual TOTP secret key</div>
            </div>
        </div>
        <div data-2fa-body="sms" hidden style="font-size:13px;margin-bottom:12px">
            <p class="nv-muted" style="margin:0 0 8px">Send a 6-digit verification code via SMS to <strong>+234 803 555 0192</strong>.</p>
            <button type="button" class="nv-btn-ghost" data-send-otp="SMS" style="height:36px;padding:0 14px">Send SMS code</button>
        </div>
        <div data-2fa-body="email" hidden style="font-size:13px;margin-bottom:12px">
            <p class="nv-muted" style="margin:0 0 8px">Send a 6-digit verification code to <strong>ops@kofi-agent.example</strong>.</p>
            <button type="button" class="nv-btn-ghost" data-send-otp="Email" style="height:36px;padding:0 14px">Send email code</button>
        </div>

        <form id="nv-asec-2faform" style="display:flex;flex-direction:column;gap:10px">
            <div><label class="nv-field__label">Enter 6-digit code</label><input type="text" class="nv-input" maxlength="6" pattern="[0-9]{6}" placeholder="123456" required></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Verify &amp; save 2FA method</button>
        </form>
    </div>
</div>

<!-- 2-Step Password Reset Modal -->
<div class="nv-modal" id="nv-asec-pwd-modal" hidden>
    <div class="nv-modal__backdrop" data-asec-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asec-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 8px">Reset account password</h3>
        <div id="nv-asec-pwd-s1">
            <p class="nv-muted" style="margin:0 0 12px;font-size:13px">Step 1 of 2: Verify your identity with a one-time code.</p>
            <select class="nv-input" style="margin-bottom:10px"><option>Email OTP (ops@kofi-agent.example)</option><option>SMS OTP (+234 803 555 0192)</option><option>Authenticator App</option></select>
            <input type="text" class="nv-input" id="nv-asec-pwdotp" maxlength="6" placeholder="Enter 6-digit code" style="margin-bottom:12px">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asec-pwdnext" style="width:100%;height:40px;justify-content:center">Verify &amp; continue</button>
        </div>
        <form id="nv-asec-pwd-s2" hidden style="display:flex;flex-direction:column;gap:12px">
            <p class="nv-muted" style="margin:0;font-size:13px">Step 2 of 2: Choose your new strong password.</p>
            <div><label class="nv-field__label">New password</label><input type="password" class="nv-input" minlength="8" required></div>
            <div><label class="nv-field__label">Confirm password</label><input type="password" class="nv-input" minlength="8" required></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Update password</button>
        </form>
    </div>
</div>

<!-- 2-Step Transaction PIN Reset Modal -->
<div class="nv-modal" id="nv-asec-pin-modal" hidden>
    <div class="nv-modal__backdrop" data-asec-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-asec-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 8px">Reset transaction PIN</h3>
        <div id="nv-asec-pin-s1">
            <p class="nv-muted" style="margin:0 0 12px;font-size:13px">Step 1 of 2: Verify your identity before changing your payout PIN.</p>
            <select class="nv-input" style="margin-bottom:10px"><option>SMS OTP (+234 803 555 0192)</option><option>Email OTP (ops@kofi-agent.example)</option><option>Authenticator App</option></select>
            <input type="text" class="nv-input" id="nv-asec-pinotp" maxlength="6" placeholder="Enter 6-digit code" style="margin-bottom:12px">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asec-pinnext" style="width:100%;height:40px;justify-content:center">Verify &amp; continue</button>
        </div>
        <form id="nv-asec-pin-s2" hidden style="display:flex;flex-direction:column;gap:12px">
            <p class="nv-muted" style="margin:0;font-size:13px">Step 2 of 2: Enter a new 4 to 6 digit transaction PIN.</p>
            <div><label class="nv-field__label">New PIN</label><input type="password" class="nv-input" pattern="[0-9]{4,6}" placeholder="••••" required></div>
            <div><label class="nv-field__label">Confirm PIN</label><input type="password" class="nv-input" pattern="[0-9]{4,6}" placeholder="••••" required></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Save new PIN</button>
        </form>
    </div>
</div>

<script>
(() => {
    // Tabs with sliding line + URL sync
    const tabs = Array.from(document.querySelectorAll('[data-asec-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-asec-panel]'));
    const line = document.querySelector('#nv-asec-page .nv-tabs__line');
    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initAct = document.querySelector('#nv-asec-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));

    tabs.forEach((t) => t.addEventListener('click', () => {
        const target = t.dataset.asecTab;
        tabs.forEach((x) => {
            const on = x === t;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.asecPanel !== target; });
        try {
            const u = new URL(window.location.href);
            if (target === 'overview') u.searchParams.delete('tab');
            else u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (err) {}
    }));

    function syncCounts() {
        const dCnt = document.getElementById('nv-asec-dcnt');
        const sCnt = document.getElementById('nv-asec-scnt');
        if (dCnt) dCnt.textContent = String(document.querySelectorAll('[data-asec-dev]').length);
        if (sCnt) sCnt.textContent = String(document.querySelectorAll('[data-asec-sess]').length);
    }

    const m2fa = document.getElementById('nv-asec-2fa-modal');
    const mpwd = document.getElementById('nv-asec-pwd-modal');
    const mpin = document.getElementById('nv-asec-pin-modal');
    document.querySelectorAll('[data-asec-close]').forEach((el) => el.addEventListener('click', () => { m2fa.hidden = true; mpwd.hidden = true; mpin.hidden = true; }));

    document.getElementById('nv-asec-2faopen').addEventListener('click', () => { m2fa.hidden = false; });
    document.getElementById('nv-asec-pwdopen').addEventListener('click', () => {
        document.getElementById('nv-asec-pwd-s1').hidden = false;
        document.getElementById('nv-asec-pwd-s2').hidden = true;
        mpwd.hidden = false;
    });
    document.getElementById('nv-asec-pinopen').addEventListener('click', () => {
        document.getElementById('nv-asec-pin-s1').hidden = false;
        document.getElementById('nv-asec-pin-s2').hidden = true;
        mpin.hidden = false;
    });

    document.querySelectorAll('[data-2fa-m]').forEach((b) => b.addEventListener('click', () => {
        const m = b.dataset['2faM'];
        document.querySelectorAll('[data-2fa-m]').forEach((x) => x.classList.toggle('is-active', x === b));
        document.querySelectorAll('[data-2fa-body]').forEach((p) => { p.hidden = p.dataset['2faBody'] !== m; });
    }));
    document.querySelectorAll('[data-send-otp]').forEach((b) => b.addEventListener('click', () => {
        if (window.nvToast) window.nvToast(`${b.dataset.sendOtp} verification code sent.`);
    }));
    document.getElementById('nv-asec-2faform').addEventListener('submit', (e) => {
        e.preventDefault(); m2fa.hidden = true;
        if (window.nvToast) window.nvToast('Two-step verification updated.');
    });

    document.getElementById('nv-asec-pwdnext').addEventListener('click', () => {
        if (!document.getElementById('nv-asec-pwdotp').value.trim()) { if (window.nvToast) window.nvToast('Enter the verification code.', 'warn'); return; }
        document.getElementById('nv-asec-pwd-s1').hidden = true;
        document.getElementById('nv-asec-pwd-s2').hidden = false;
    });
    document.getElementById('nv-asec-pwd-s2').addEventListener('submit', (e) => { e.preventDefault(); mpwd.hidden = true; if (window.nvToast) window.nvToast('Password updated successfully.'); });

    document.getElementById('nv-asec-pinnext').addEventListener('click', () => {
        if (!document.getElementById('nv-asec-pinotp').value.trim()) { if (window.nvToast) window.nvToast('Enter the verification code.', 'warn'); return; }
        document.getElementById('nv-asec-pin-s1').hidden = true;
        document.getElementById('nv-asec-pin-s2').hidden = false;
    });
    document.getElementById('nv-asec-pin-s2').addEventListener('submit', (e) => { e.preventDefault(); mpin.hidden = true; if (window.nvToast) window.nvToast('Transaction PIN updated.'); });

    document.getElementById('nv-asec-alert').addEventListener('change', (e) => {
        if (window.nvToast) window.nvToast(`Login alerts ${e.target.checked ? 'enabled' : 'disabled'}.`);
    });
    document.querySelectorAll('[data-asec-revoke]').forEach((b) => b.addEventListener('click', () => {
        b.closest('tr').remove();
        syncCounts();
        if (window.nvToast) window.nvToast('Trusted device revoked.');
    }));
    document.querySelectorAll('[data-asec-so]').forEach((b) => b.addEventListener('click', () => {
        b.closest('tr').remove();
        syncCounts();
        if (window.nvToast) window.nvToast('Staff session signed out.');
    }));
    document.getElementById('nv-asec-killall').addEventListener('click', () => {
        document.querySelectorAll('[data-asec-sess="other"]').forEach((r) => r.remove());
        syncCounts();
        if (window.nvToast) window.nvToast('All other staff sessions signed out.');
    });
})();
</script>
