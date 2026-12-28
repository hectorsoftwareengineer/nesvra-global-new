<?php

declare(strict_types=1);
/**
 * Admin Notification Providers & Transactional Templates (app/admin/pages/templates.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$tpE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$tpProfile = nv_adm_get_profile();
$tpCan     = !empty($tpProfile['permissions']['can_toggle_modules']);
$tpCfg     = nv_adm_get_settings();

$tpState = [
    'site_name'        => (string) ($tpCfg['site_name'] ?? 'NESVRA Global'),
    'default_currency' => (string) ($tpCfg['default_currency'] ?? 'USD'),
    'default_lang'     => (string) ($tpCfg['default_lang'] ?? 'en'),
    'primary_color'    => (string) ($tpCfg['primary_color'] ?? '#061B52'),
    'accent_color'     => (string) ($tpCfg['accent_color'] ?? '#FF8A00'),
    'guest_checkout'   => !empty($tpCfg['guest_checkout']),
    'staff_2fa'        => !empty($tpCfg['staff_2fa']),
    'session_minutes'  => (int) ($tpCfg['session_minutes'] ?? 30),
    'pwa_enabled'      => !empty($tpCfg['pwa_enabled']),
    'ios_url'          => (string) ($tpCfg['ios_url'] ?? ''),
    'android_url'      => (string) ($tpCfg['android_url'] ?? ''),
    'maintenance_on'   => !empty($tpCfg['maintenance_on']),
    'maintenance_msg'  => (string) ($tpCfg['maintenance_msg'] ?? ''),
    'email_provider'   => (string) ($tpCfg['email_provider'] ?? 'Amazon SES'),
    'sms_provider'     => (string) ($tpCfg['sms_provider'] ?? 'Termii'),
];

$tpTemplates = [
    ['key' => 'order_receipt',   'label' => 'Order Receipt & Voucher Delivery', 'channel' => 'Email', 'trigger' => 'Order fulfilled'],
    ['key' => 'kyc_decision',    'label' => 'KYC Review Decision Notice',       'channel' => 'Email', 'trigger' => 'Compliance decision'],
    ['key' => 'password_reset',  'label' => 'Password Reset Link',              'channel' => 'Email', 'trigger' => 'Account recovery'],
    ['key' => 'stepup_otp',      'label' => 'Step-Up Verification OTP',         'channel' => 'SMS',   'trigger' => 'Sensitive action / login'],
    ['key' => 'delivery_alert',  'label' => 'Critical Delivery Alert',          'channel' => 'SMS',   'trigger' => 'Delayed or failed fulfilment'],
];

$tpPayload = [
    'canManage' => $tpCan,
    'settings'  => $tpState,
];
$tpFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-tp { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-tp button[disabled],
.nv-adm-tp select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-tp-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-tp-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-tp-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-tp-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-tp-kcard__val { font-size: 22px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.2; margin-top: 4px; }
.nv-adm-tp-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-tp-panel { max-width: 820px; }
.nv-adm-tp-form { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-tp-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.nv-adm-tp-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-tp-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-tp-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-tp-sel {
    width: 100%; height: 39px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-tp-sel { background: var(--nv-card-2); }
.nv-adm-tp-toggle-row {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line);
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-tp-toggle-row { background: var(--nv-card-2); }
.nv-adm-tp-footer {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
.nv-adm-tp .nv-table th:first-child, .nv-adm-tp .nv-table td:first-child { padding-left: 20px; }
.nv-adm-tp .nv-table th:last-child, .nv-adm-tp .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
@media (max-width: 780px) { .nv-adm-tp-kgrid, .nv-adm-tp-grid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-tp">
    <?php if (!$tpCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only notification templates view for <strong><?= $tpE($tpProfile['role_label'] ?? 'Current role') ?></strong>. Updating delivery providers requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-tp-kgrid" aria-label="Notification delivery summary">
        <article class="nv-adm-tp-kcard">
            <span class="nv-adm-tp-kcard__lbl">Email Provider</span>
            <span class="nv-adm-tp-kcard__val" id="tp-kpi-email"><?= $tpE($tpState['email_provider']) ?></span>
            <span class="nv-adm-tp-kcard__sub">Transactional email rail</span>
        </article>
        <article class="nv-adm-tp-kcard">
            <span class="nv-adm-tp-kcard__lbl">SMS &amp; OTP Provider</span>
            <span class="nv-adm-tp-kcard__val" id="tp-kpi-sms"><?= $tpE($tpState['sms_provider']) ?></span>
            <span class="nv-adm-tp-kcard__sub">OTP &amp; critical alerts rail</span>
        </article>
        <article class="nv-adm-tp-kcard">
            <span class="nv-adm-tp-kcard__lbl">Transactional Templates</span>
            <span class="nv-adm-tp-kcard__val nv-mono"><?= count($tpTemplates) ?></span>
            <span class="nv-adm-tp-kcard__sub">Active email &amp; SMS routes</span>
        </article>
    </section>

    <section class="nv-card nv-adm-tp-panel">
        <h2 style="margin:0 0 4px;font-size:17px">Email &amp; SMS delivery providers</h2>
        <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Select upstream email and SMS delivery providers for transactional receipts, OTPs, and alerts.</p>
        <form id="tp-form-templates" class="nv-adm-tp-form" novalidate>
            <div class="nv-adm-tp-grid">
                <div class="nv-adm-tp-field">
                    <label class="nv-adm-tp-lbl" for="tp-email-prov">Email delivery provider</label>
                    <select id="tp-email-prov" class="nv-adm-tp-sel"<?= !$tpCan ? ' disabled' : '' ?>>
                        <?php foreach (['Amazon SES', 'Postmark', 'SendGrid', 'Mailgun', 'Resend'] as $ep): ?>
                            <option value="<?= $tpE($ep) ?>"<?= $tpState['email_provider'] === $ep ? ' selected' : '' ?>><?= $tpE($ep) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="nv-adm-tp-help">Handles receipts, KYC decisions, and password resets.</span>
                </div>
                <div class="nv-adm-tp-field">
                    <label class="nv-adm-tp-lbl" for="tp-sms-prov">SMS &amp; OTP provider</label>
                    <select id="tp-sms-prov" class="nv-adm-tp-sel"<?= !$tpCan ? ' disabled' : '' ?>>
                        <?php foreach (['Termii', 'Twilio', "Africa's Talking", 'MessageBird', 'Infobip'] as $sp): ?>
                            <option value="<?= $tpE($sp) ?>"<?= $tpState['sms_provider'] === $sp ? ' selected' : '' ?>><?= $tpE($sp) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="nv-adm-tp-help">Handles step-up OTP codes and critical delivery alerts.</span>
                </div>
            </div>
            <div class="nv-adm-tp-toggle-row">
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--nv-ink)">Active template routing</div>
                    <div class="nv-adm-tp-help" id="tp-summary">Email via <?= $tpE($tpState['email_provider']) ?> &middot; SMS via <?= $tpE($tpState['sms_provider']) ?></div>
                </div>
                <span class="nv-pill is-good">Configured</span>
            </div>
            <div class="nv-adm-tp-footer">
                <span class="nv-adm-tp-help">API keys are stored in the encrypted secrets vault, never in this form.</span>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$tpCan ? ' disabled' : '' ?>>Save providers</button>
            </div>
        </form>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Transactional templates</h2>
                <small>Core system messages automatically routed through your active email and SMS providers</small>
            </div>
            <span class="nv-pill is-info"><?= count($tpTemplates) ?> templates</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Template</th>
                        <th>Key</th>
                        <th>Channel</th>
                        <th>Active Provider</th>
                        <th>Trigger</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tp-routes-body">
                    <?php foreach ($tpTemplates as $tpl): ?>
                        <?php $isEmail = $tpl['channel'] === 'Email'; ?>
                        <tr>
                            <td><b><?= $tpE($tpl['label']) ?></b></td>
                            <td class="nv-mono"><?= $tpE($tpl['key']) ?></td>
                            <td><span class="nv-pill <?= $isEmail ? 'is-info' : 'is-warn' ?>"><?= $tpE($tpl['channel']) ?></span></td>
                            <td data-tp-prov-cell="<?= $isEmail ? 'email' : 'sms' ?>"><?= $tpE($isEmail ? $tpState['email_provider'] : $tpState['sms_provider']) ?></td>
                            <td style="color:var(--nv-muted);font-size:12.5px"><?= $tpE($tpl['trigger']) ?></td>
                            <td><span class="nv-pill is-good">Active</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($tpPayload, $tpFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = Object.assign({}, data.settings || {});
    const $ = (id) => document.getElementById(id);

    function syncProviderDisplay() {
        const ep = String(state.email_provider || 'Amazon SES');
        const sp = String(state.sms_provider || 'Termii');
        $('tp-kpi-email').textContent = ep;
        $('tp-kpi-sms').textContent = sp;
        $('tp-summary').textContent = 'Email via ' + ep + ' \u00B7 SMS via ' + sp;
        document.querySelectorAll('[data-tp-prov-cell="email"]').forEach((el) => { el.textContent = ep; });
        document.querySelectorAll('[data-tp-prov-cell="sms"]').forEach((el) => { el.textContent = sp; });
    }

    $('tp-form-templates').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const changes = {
            email_provider: $('tp-email-prov').value,
            sms_provider: $('tp-sms-prov').value,
        };
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save notification providers',
            desc: 'Switch email provider to ' + changes.email_provider + ' and SMS provider to ' + changes.sms_provider + '.',
            confirmLabel: 'Save & log',
            onConfirm: async (reason) => {
                const nextSettings = Object.assign({}, state, changes);
                const res = await window.nvAdminApi.dispatch('settings.save', {
                    section: 'templates',
                    changes,
                    settings: nextSettings,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save notification providers.');
                    return false;
                }
                Object.assign(state, changes);
                syncProviderDisplay();
                window.nvAdminUi.toast('Templates providers saved and audit-logged.');
                return true;
            },
        });
    });

    syncProviderDisplay();
})();
</script>
