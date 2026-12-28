<?php

declare(strict_types=1);
/**
 * Admin Security & Session Policies (app/admin/pages/security-policies.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$spE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$spProfile = nv_adm_get_profile();
$spCan     = !empty($spProfile['permissions']['can_toggle_modules']);
$spCfg     = nv_adm_get_settings();

$spState = [
    'site_name'        => (string) ($spCfg['site_name'] ?? 'NESVRA Global'),
    'default_currency' => (string) ($spCfg['default_currency'] ?? 'USD'),
    'default_lang'     => (string) ($spCfg['default_lang'] ?? 'en'),
    'primary_color'    => (string) ($spCfg['primary_color'] ?? '#061B52'),
    'accent_color'     => (string) ($spCfg['accent_color'] ?? '#FF8A00'),
    'guest_checkout'   => !empty($spCfg['guest_checkout']),
    'staff_2fa'        => !empty($spCfg['staff_2fa']),
    'session_minutes'  => (int) ($spCfg['session_minutes'] ?? 30),
    'pwa_enabled'      => !empty($spCfg['pwa_enabled']),
    'ios_url'          => (string) ($spCfg['ios_url'] ?? ''),
    'android_url'      => (string) ($spCfg['android_url'] ?? ''),
    'maintenance_on'   => !empty($spCfg['maintenance_on']),
    'maintenance_msg'  => (string) ($spCfg['maintenance_msg'] ?? ''),
    'email_provider'   => (string) ($spCfg['email_provider'] ?? 'Amazon SES'),
    'sms_provider'     => (string) ($spCfg['sms_provider'] ?? 'Termii'),
];

$spPayload = [
    'canManage' => $spCan,
    'settings'  => $spState,
];
$spFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-sp { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-sp button[disabled],
.nv-adm-sp input[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-sp-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-sp-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-sp-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-sp-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-sp-kcard__val { font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; }
.nv-adm-sp-kcard__val.is-good { color: var(--nv-good); }
.nv-adm-sp-kcard__val.is-bad { color: var(--nv-bad); }
.nv-adm-sp-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-sp-panel { max-width: 820px; }
.nv-adm-sp-form { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-sp-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-sp-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-sp-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-sp-in {
    width: 100%; height: 39px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-sp-in { background: var(--nv-card-2); }
.nv-adm-sp-toggle-row {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line);
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-sp-toggle-row { background: var(--nv-card-2); }
.nv-adm-sp-switch { position: relative; display: inline-flex; width: 46px; height: 26px; flex: 0 0 46px; cursor: pointer; }
.nv-adm-sp-switch input { opacity: 0; width: 0; height: 0; }
.nv-adm-sp-slider {
    position: absolute; inset: 0; border-radius: 999px; background: var(--nv-line-2);
    transition: background 0.18s ease;
}
.nv-adm-sp-slider::before {
    content: ""; position: absolute; left: 3px; top: 3px; width: 20px; height: 20px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25); transition: transform 0.18s ease;
}
.nv-adm-sp-switch input:checked + .nv-adm-sp-slider { background: var(--nv-good); }
.nv-adm-sp-switch input:checked + .nv-adm-sp-slider::before { transform: translateX(20px); }
.nv-adm-sp-switch input:disabled + .nv-adm-sp-slider { opacity: 0.45; cursor: not-allowed; }
.nv-adm-sp-footer {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
@media (max-width: 780px) { .nv-adm-sp-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-sp">
    <?php if (!$spCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only security policies for <strong><?= $spE($spProfile['role_label'] ?? 'Current role') ?></strong>. Saving policy changes requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-sp-kgrid" aria-label="Security policy status">
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Staff 2FA Enforcement</span>
            <span class="nv-adm-sp-kcard__val <?= $spState['staff_2fa'] ? 'is-good' : 'is-bad' ?>" id="sp-kpi-2fa"><?= $spState['staff_2fa'] ? 'Enforced' : 'Optional' ?></span>
            <span class="nv-adm-sp-kcard__sub">Internal administrator accounts</span>
        </article>
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Session Timeout</span>
            <span class="nv-adm-sp-kcard__val nv-mono" id="sp-kpi-session"><?= $spState['session_minutes'] ?> min</span>
            <span class="nv-adm-sp-kcard__sub">Idle admin session expiry</span>
        </article>
        <article class="nv-adm-sp-kcard">
            <span class="nv-adm-sp-kcard__lbl">Guest Checkout</span>
            <span class="nv-adm-sp-kcard__val" id="sp-kpi-guest"><?= $spState['guest_checkout'] ? 'Enabled' : 'Disabled' ?></span>
            <span class="nv-adm-sp-kcard__sub">Unauthenticated orders policy</span>
        </article>
    </section>

    <section class="nv-card nv-adm-sp-panel">
        <h2 style="margin:0 0 4px;font-size:17px">Security &amp; session policies</h2>
        <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Enforce administrator multi-factor authentication, guest checkout rules, and idle session expiry.</p>
        <form id="sp-form-security" class="nv-adm-sp-form" novalidate>
            <div class="nv-adm-sp-toggle-row">
                <div>
                    <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)">Mandatory staff 2FA</div>
                    <div class="nv-adm-sp-help">Require TOTP or hardware security keys on every internal administrator account.</div>
                </div>
                <label class="nv-adm-sp-switch" aria-label="Toggle mandatory staff 2FA">
                    <input type="checkbox" id="sp-staff-2fa"<?= $spState['staff_2fa'] ? ' checked' : '' ?><?= !$spCan ? ' disabled' : '' ?>>
                    <span class="nv-adm-sp-slider"></span>
                </label>
            </div>
            <div class="nv-adm-sp-toggle-row">
                <div>
                    <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)">Allow guest checkout</div>
                    <div class="nv-adm-sp-help">Let unauthenticated customers complete eligible gift card and airtime orders without signing in.</div>
                </div>
                <label class="nv-adm-sp-switch" aria-label="Toggle guest checkout">
                    <input type="checkbox" id="sp-guest-checkout"<?= $spState['guest_checkout'] ? ' checked' : '' ?><?= !$spCan ? ' disabled' : '' ?>>
                    <span class="nv-adm-sp-slider"></span>
                </label>
            </div>
            <div class="nv-adm-sp-field" style="max-width:260px">
                <label class="nv-adm-sp-lbl" for="sp-session-min">Admin session timeout (minutes)</label>
                <input type="number" id="sp-session-min" class="nv-adm-sp-in nv-mono" min="5" max="480" value="<?= $spState['session_minutes'] ?>"<?= !$spCan ? ' disabled' : '' ?>>
                <span class="nv-adm-sp-help">Recommended: 15 to 60 minutes (allowed range: 5 to 480).</span>
            </div>
            <div class="nv-adm-sp-footer">
                <span class="nv-adm-sp-help">Disabling staff 2FA triggers a high-severity compliance warning.</span>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$spCan ? ' disabled' : '' ?>>Save security policy</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($spPayload, $spFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = Object.assign({}, data.settings || {});
    const $ = (id) => document.getElementById(id);

    function updateKpis() {
        const el2fa = $('sp-kpi-2fa');
        el2fa.textContent = state.staff_2fa ? 'Enforced' : 'Optional';
        el2fa.classList.toggle('is-good', Boolean(state.staff_2fa));
        el2fa.classList.toggle('is-bad', !state.staff_2fa);
        $('sp-kpi-session').textContent = String(Number(state.session_minutes || 30)) + ' min';
        $('sp-kpi-guest').textContent = state.guest_checkout ? 'Enabled' : 'Disabled';
    }

    $('sp-form-security').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const mins = parseInt($('sp-session-min').value || '30', 10);
        if (Number.isNaN(mins) || mins < 5 || mins > 480) {
            window.nvAdminUi.toast('Session timeout must be between 5 and 480 minutes.');
            return;
        }
        const staff2fa = $('sp-staff-2fa').checked;
        const guest = $('sp-guest-checkout').checked;
        const desc = staff2fa
            ? 'Enforces mandatory staff 2FA, guest checkout=' + String(guest) + ', and ' + mins + '-minute session timeout.'
            : 'SECURITY WARNING: Disabling mandatory staff 2FA lowers admin account protection. Document executive risk approval.';
        window.nvAdminUi.openAuditReasonModal({
            title: staff2fa ? 'Save security policy' : '[Warning] Save security policy',
            desc,
            confirmLabel: 'Save & log',
            onConfirm: async (reason) => {
                const changes = {
                    staff_2fa: staff2fa,
                    guest_checkout: guest,
                    session_minutes: mins,
                };
                const nextSettings = Object.assign({}, state, changes);
                const res = await window.nvAdminApi.dispatch('settings.save', {
                    section: 'security',
                    changes,
                    settings: nextSettings,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save security policy.');
                    return false;
                }
                Object.assign(state, changes);
                updateKpis();
                window.nvAdminUi.toast('Security policy saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
})();
</script>
