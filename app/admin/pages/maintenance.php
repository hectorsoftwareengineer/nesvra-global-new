<?php

declare(strict_types=1);
/**
 * Admin Maintenance Mode (app/admin/pages/maintenance.php)
 * Single-function high-visibility kill-switch page hydrated strictly via nv_adm_get_*() getters.
 */
$mtE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mtProfile = nv_adm_get_profile();
$mtCan     = !empty($mtProfile['permissions']['can_toggle_modules']);
$mtCfg     = nv_adm_get_settings();

$mtState = [
    'site_name'        => (string) ($mtCfg['site_name'] ?? 'NESVRA Global'),
    'default_currency' => (string) ($mtCfg['default_currency'] ?? 'USD'),
    'default_lang'     => (string) ($mtCfg['default_lang'] ?? 'en'),
    'primary_color'    => (string) ($mtCfg['primary_color'] ?? '#061B52'),
    'accent_color'     => (string) ($mtCfg['accent_color'] ?? '#FF8A00'),
    'guest_checkout'   => !empty($mtCfg['guest_checkout']),
    'staff_2fa'        => !empty($mtCfg['staff_2fa']),
    'session_minutes'  => (int) ($mtCfg['session_minutes'] ?? 30),
    'pwa_enabled'      => !empty($mtCfg['pwa_enabled']),
    'ios_url'          => (string) ($mtCfg['ios_url'] ?? ''),
    'android_url'      => (string) ($mtCfg['android_url'] ?? ''),
    'maintenance_on'   => !empty($mtCfg['maintenance_on']),
    'maintenance_msg'  => (string) ($mtCfg['maintenance_msg'] ?? ''),
    'email_provider'   => (string) ($mtCfg['email_provider'] ?? 'Amazon SES'),
    'sms_provider'     => (string) ($mtCfg['sms_provider'] ?? 'Termii'),
];

$mtPayload = [
    'canManage' => $mtCan,
    'settings'  => $mtState,
];
$mtFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-mt { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-mt button[disabled],
.nv-adm-mt input[disabled],
.nv-adm-mt textarea[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-mt-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-mt-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-mt-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-mt-kcard.is-maint-active {
    background: var(--nv-bad-soft, rgba(220, 38, 38, 0.12));
    box-shadow: inset 0 0 0 1px rgba(220, 38, 38, 0.4);
}
.nv-adm-mt-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-mt-kcard__val { font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; }
.nv-adm-mt-kcard__val.is-good { color: var(--nv-good); }
.nv-adm-mt-kcard__val.is-bad { color: var(--nv-bad); }
.nv-adm-mt-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-mt-panel { max-width: 820px; }
.nv-adm-mt-form { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-mt-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-mt-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-mt-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-mt-ta {
    width: 100%; min-height: 92px; padding: 10px 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px; resize: vertical; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-mt-ta { background: var(--nv-card-2); }
.nv-adm-mt-toggle-row {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 15px 17px; border-radius: 14px;
    border: 1.5px solid rgba(220, 38, 38, 0.38);
    background: var(--nv-bad-soft, rgba(220, 38, 38, 0.1));
}
.nv-adm-mt-switch { position: relative; display: inline-flex; width: 48px; height: 28px; flex: 0 0 48px; cursor: pointer; }
.nv-adm-mt-switch input { opacity: 0; width: 0; height: 0; }
.nv-adm-mt-slider {
    position: absolute; inset: 0; border-radius: 999px; background: var(--nv-line-2);
    transition: background 0.18s ease;
}
.nv-adm-mt-slider::before {
    content: ""; position: absolute; left: 3px; top: 3px; width: 22px; height: 22px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25); transition: transform 0.18s ease;
}
.nv-adm-mt-switch input:checked + .nv-adm-mt-slider { background: var(--nv-bad); }
.nv-adm-mt-switch input:checked + .nv-adm-mt-slider::before { transform: translateX(20px); }
.nv-adm-mt-switch input:disabled + .nv-adm-mt-slider { opacity: 0.45; cursor: not-allowed; }
.nv-adm-mt-banner {
    padding: 15px 18px; border-radius: 14px; font-size: 13.5px; line-height: 1.45;
    display: flex; flex-direction: column; gap: 4px;
}
.nv-adm-mt-banner.is-live {
    background: var(--nv-good-soft, rgba(22, 163, 74, 0.12));
    border: 1px solid rgba(22, 163, 74, 0.34); color: var(--nv-good);
}
.nv-adm-mt-banner.is-active {
    background: var(--nv-bad-soft, rgba(220, 38, 38, 0.14));
    border: 1.5px solid rgba(220, 38, 38, 0.55); color: var(--nv-bad);
}
.nv-adm-mt-preview {
    padding: 14px 16px; border-radius: 12px; border: 1px dashed var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-mt-preview { background: var(--nv-card-2); }
.nv-adm-mt-footer {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
@media (max-width: 780px) { .nv-adm-mt-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-mt">
    <?php if (!$mtCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only maintenance mode view for <strong><?= $mtE($mtProfile['role_label'] ?? 'Current role') ?></strong>. Toggling the global kill-switch requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-mt-kgrid" aria-label="Maintenance mode status">
        <article class="nv-adm-mt-kcard<?= $mtState['maintenance_on'] ? ' is-maint-active' : '' ?>" id="mt-kpi-maint-card">
            <span class="nv-adm-mt-kcard__lbl">Maintenance Mode</span>
            <span class="nv-adm-mt-kcard__val <?= $mtState['maintenance_on'] ? 'is-bad' : 'is-good' ?>" id="mt-kpi-maint"><?= $mtState['maintenance_on'] ? 'ACTIVE' : 'Off (Live)' ?></span>
            <span class="nv-adm-mt-kcard__sub" id="mt-kpi-maint-sub"><?= $mtState['maintenance_on'] ? 'Customer traffic gated' : 'All storefronts accepting traffic' ?></span>
        </article>
        <article class="nv-adm-mt-kcard">
            <span class="nv-adm-mt-kcard__lbl">Admin Console Access</span>
            <span class="nv-adm-mt-kcard__val is-good">Always On</span>
            <span class="nv-adm-mt-kcard__sub">Internal sessions bypass gate</span>
        </article>
        <article class="nv-adm-mt-kcard">
            <span class="nv-adm-mt-kcard__lbl">Audit Requirement</span>
            <span class="nv-adm-mt-kcard__val">Mandatory</span>
            <span class="nv-adm-mt-kcard__sub">Reason logged on every toggle</span>
        </article>
    </section>

    <section class="nv-card nv-adm-mt-panel">
        <div class="nv-adm-mt-banner <?= $mtState['maintenance_on'] ? 'is-active' : 'is-live' ?>" id="mt-banner" role="alert">
            <strong id="mt-banner-title"><?= $mtState['maintenance_on'] ? 'WARNING: MAINTENANCE MODE IS ACTIVE' : 'Platform status: Live and accepting traffic' ?></strong>
            <span id="mt-banner-desc"><?= $mtState['maintenance_on'] ? 'Customer storefronts and checkout endpoints are currently gated behind the maintenance banner below.' : 'Enabling maintenance mode immediately blocks customer checkout and shows the custom banner across public pages.' ?></span>
        </div>

        <form id="mt-form-maintenance" class="nv-adm-mt-form" novalidate style="margin-top:16px">
            <div class="nv-adm-mt-toggle-row">
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--nv-bad)">Global maintenance kill-switch</div>
                    <div class="nv-adm-mt-help" style="color:var(--nv-ink-2)">Internal Admin sessions remain accessible while public customer routes show maintenance status.</div>
                </div>
                <label class="nv-adm-mt-switch" aria-label="Toggle maintenance mode kill-switch">
                    <input type="checkbox" id="mt-on"<?= $mtState['maintenance_on'] ? ' checked' : '' ?><?= !$mtCan ? ' disabled' : '' ?>>
                    <span class="nv-adm-mt-slider"></span>
                </label>
            </div>

            <div class="nv-adm-mt-field">
                <label class="nv-adm-mt-lbl" for="mt-msg">Customer-facing maintenance message</label>
                <textarea id="mt-msg" class="nv-adm-mt-ta" placeholder="We are making improvements and will be back shortly."<?= !$mtCan ? ' disabled' : '' ?>><?= $mtE($mtState['maintenance_msg']) ?></textarea>
            </div>

            <div class="nv-adm-mt-field">
                <span class="nv-adm-mt-lbl">Live banner preview</span>
                <div class="nv-adm-mt-preview" id="mt-preview"><?= $mtE($mtState['maintenance_msg'] !== '' ? $mtState['maintenance_msg'] : 'We are making improvements and will be back shortly.') ?></div>
            </div>

            <div class="nv-adm-mt-footer">
                <span class="nv-adm-mt-help">Every toggle or message update is permanently recorded in the admin audit log.</span>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$mtCan ? ' disabled' : '' ?>>Save maintenance settings</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($mtPayload, $mtFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = Object.assign({}, data.settings || {});
    const $ = (id) => document.getElementById(id);

    function updateStatus() {
        const maintOn = Boolean(state.maintenance_on);
        const maintEl = $('mt-kpi-maint');
        maintEl.textContent = maintOn ? 'ACTIVE' : 'Off (Live)';
        maintEl.classList.toggle('is-bad', maintOn);
        maintEl.classList.toggle('is-good', !maintOn);
        $('mt-kpi-maint-card').classList.toggle('is-maint-active', maintOn);
        $('mt-kpi-maint-sub').textContent = maintOn ? 'Customer traffic gated' : 'All storefronts accepting traffic';

        const banner = $('mt-banner');
        banner.classList.toggle('is-active', maintOn);
        banner.classList.toggle('is-live', !maintOn);
        $('mt-banner-title').textContent = maintOn
            ? 'WARNING: MAINTENANCE MODE IS ACTIVE'
            : 'Platform status: Live and accepting traffic';
        $('mt-banner-desc').textContent = maintOn
            ? 'Customer storefronts and checkout endpoints are currently gated behind the maintenance banner below.'
            : 'Enabling maintenance mode immediately blocks customer checkout and shows the custom banner across public pages.';
    }

    $('mt-msg').addEventListener('input', (e) => {
        $('mt-preview').textContent = e.target.value || 'We are making improvements and will be back shortly.';
    });

    $('mt-form-maintenance').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const on = $('mt-on').checked;
        const msg = ($('mt-msg').value || '').trim() || 'We are making improvements and will be back shortly.';
        const title = on ? '[CRITICAL] Enable Maintenance Mode' : 'Disable Maintenance Mode';
        const desc = on
            ? 'CRITICAL WARNING: Enabling maintenance mode immediately gates public customer traffic and checkout across all markets with your maintenance message.'
            : 'Restores full public storefront traffic and checkout across all active markets.';
        window.nvAdminUi.openAuditReasonModal({
            title,
            desc,
            confirmLabel: 'Save & log',
            onConfirm: async (reason) => {
                const changes = {
                    maintenance_on: on,
                    maintenance_msg: msg,
                };
                const nextSettings = Object.assign({}, state, changes);
                const res = await window.nvAdminApi.dispatch('settings.save', {
                    section: 'maintenance',
                    changes,
                    settings: nextSettings,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save maintenance settings.');
                    return false;
                }
                Object.assign(state, changes);
                updateStatus();
                window.nvAdminUi.toast('Maintenance settings saved and audit-logged.');
                return true;
            },
        });
    });

    updateStatus();
})();
</script>
