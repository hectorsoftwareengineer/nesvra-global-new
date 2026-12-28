<?php

declare(strict_types=1);
/**
 * Admin Branding & Platform Defaults (app/admin/pages/settings.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$stE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$stProfile = nv_adm_get_profile();
$stCan     = !empty($stProfile['permissions']['can_toggle_modules']);
$stCfg     = nv_adm_get_settings();
$stMarkets = nv_adm_get_markets();

$stCurrs = [];
foreach ((array) ($stMarkets['currencies'] ?? []) as $c) {
    $code = strtoupper(trim((string) ($c['code'] ?? '')));
    if ($code !== '') {
        $stCurrs[] = ['code' => $code, 'name' => (string) ($c['name'] ?? $code)];
    }
}
if (!$stCurrs) {
    $stCurrs = [['code' => (string) ($stCfg['default_currency'] ?? 'USD'), 'name' => (string) ($stCfg['default_currency'] ?? 'USD')]];
}

$stLangs = [];
foreach ((array) ($stMarkets['languages'] ?? []) as $l) {
    $code = strtolower(trim((string) ($l['code'] ?? '')));
    if ($code !== '') {
        $stLangs[] = ['code' => $code, 'name' => (string) ($l['name'] ?? strtoupper($code))];
    }
}
if (!$stLangs) {
    $stLangs = [['code' => (string) ($stCfg['default_lang'] ?? 'en'), 'name' => strtoupper((string) ($stCfg['default_lang'] ?? 'en'))]];
}

$stState = [
    'site_name'        => (string) ($stCfg['site_name'] ?? 'NESVRA Global'),
    'default_currency' => (string) ($stCfg['default_currency'] ?? 'USD'),
    'default_lang'     => (string) ($stCfg['default_lang'] ?? 'en'),
    'primary_color'    => (string) ($stCfg['primary_color'] ?? '#061B52'),
    'accent_color'     => (string) ($stCfg['accent_color'] ?? '#FF8A00'),
    'guest_checkout'   => !empty($stCfg['guest_checkout']),
    'staff_2fa'        => !empty($stCfg['staff_2fa']),
    'session_minutes'  => (int) ($stCfg['session_minutes'] ?? 30),
    'pwa_enabled'      => !empty($stCfg['pwa_enabled']),
    'ios_url'          => (string) ($stCfg['ios_url'] ?? ''),
    'android_url'      => (string) ($stCfg['android_url'] ?? ''),
    'maintenance_on'   => !empty($stCfg['maintenance_on']),
    'maintenance_msg'  => (string) ($stCfg['maintenance_msg'] ?? ''),
    'email_provider'   => (string) ($stCfg['email_provider'] ?? 'Amazon SES'),
    'sms_provider'     => (string) ($stCfg['sms_provider'] ?? 'Termii'),
];

$stPayload = [
    'canManage' => $stCan,
    'settings'  => $stState,
];
$stFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-gs { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-gs button[disabled],
.nv-adm-gs input[disabled],
.nv-adm-gs select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-gs-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-gs-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-gs-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-gs-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-gs-kcard__val { font-size: 22px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.2; margin-top: 4px; }
.nv-adm-gs-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-gs-swatch {
    display: inline-block; width: 14px; height: 14px; border-radius: 4px;
    vertical-align: -2px; margin-right: 6px; box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-gs-swatch { box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.22); }
.nv-adm-gs-panel { max-width: 820px; }
.nv-adm-gs-form { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-gs-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.nv-adm-gs-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-gs-field--full { grid-column: 1 / -1; }
.nv-adm-gs-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-gs-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-gs-in, .nv-adm-gs-sel {
    width: 100%; height: 39px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-gs-in,
html[data-theme="dark"] .nv-adm-gs-sel { background: var(--nv-card-2); }
.nv-adm-gs-color { display: flex; align-items: center; gap: 8px; }
.nv-adm-gs-color input[type="color"] {
    width: 44px; height: 39px; padding: 3px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); cursor: pointer; flex: 0 0 44px;
}
html[data-theme="dark"] .nv-adm-gs-color input[type="color"] { background: var(--nv-card-2); }
.nv-adm-gs-preview {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 14px 16px; border-radius: 14px; color: #fff;
}
.nv-adm-gs-preview__badge {
    padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; color: #fff;
}
.nv-adm-gs-footer {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
@media (max-width: 1020px) { .nv-adm-gs-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) {
    .nv-adm-gs-kgrid { grid-template-columns: 1fr; }
    .nv-adm-gs-grid { grid-template-columns: 1fr; }
}
</style>

<div class="nv-adm-gs">
    <?php if (!$stCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only branding settings for <strong><?= $stE($stProfile['role_label'] ?? 'Current role') ?></strong>. Saving configuration changes requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-gs-kgrid" aria-label="Branding settings summary">
        <article class="nv-adm-gs-kcard">
            <span class="nv-adm-gs-kcard__lbl">Default Currency</span>
            <span class="nv-adm-gs-kcard__val nv-mono" id="gs-kpi-currency"><?= $stE($stState['default_currency']) ?></span>
            <span class="nv-adm-gs-kcard__sub">Storefront base currency</span>
        </article>
        <article class="nv-adm-gs-kcard">
            <span class="nv-adm-gs-kcard__lbl">Default Language</span>
            <span class="nv-adm-gs-kcard__val nv-mono" id="gs-kpi-lang"><?= $stE(strtoupper($stState['default_lang'])) ?></span>
            <span class="nv-adm-gs-kcard__sub">Fallback locale code</span>
        </article>
        <article class="nv-adm-gs-kcard">
            <span class="nv-adm-gs-kcard__lbl">Primary Color</span>
            <span class="nv-adm-gs-kcard__val nv-mono" id="gs-kpi-primary"><span class="nv-adm-gs-swatch" id="gs-kpi-primary-sw" style="background:<?= $stE($stState['primary_color']) ?>"></span><?= $stE(strtoupper($stState['primary_color'])) ?></span>
            <span class="nv-adm-gs-kcard__sub">Headers &amp; shell</span>
        </article>
        <article class="nv-adm-gs-kcard">
            <span class="nv-adm-gs-kcard__lbl">Accent Color</span>
            <span class="nv-adm-gs-kcard__val nv-mono" id="gs-kpi-accent"><span class="nv-adm-gs-swatch" id="gs-kpi-accent-sw" style="background:<?= $stE($stState['accent_color']) ?>"></span><?= $stE(strtoupper($stState['accent_color'])) ?></span>
            <span class="nv-adm-gs-kcard__sub">Buttons &amp; highlights</span>
        </article>
    </section>

    <section class="nv-card nv-adm-gs-panel">
        <h2 style="margin:0 0 4px;font-size:17px">Brand identity &amp; defaults</h2>
        <p style="margin:0 0 18px;font-size:13px;color:var(--nv-muted)">Configure global site name, theme palette, default settlement currency, and default locale.</p>
        <form id="gs-form-branding" class="nv-adm-gs-form" novalidate>
            <div class="nv-adm-gs-grid">
                <div class="nv-adm-gs-field nv-adm-gs-field--full">
                    <label class="nv-adm-gs-lbl" for="gs-site-name">Site name</label>
                    <input type="text" id="gs-site-name" class="nv-adm-gs-in" value="<?= $stE($stState['site_name']) ?>"<?= !$stCan ? ' disabled' : '' ?>>
                </div>
                <div class="nv-adm-gs-field">
                    <label class="nv-adm-gs-lbl" for="gs-def-currency">Default currency</label>
                    <select id="gs-def-currency" class="nv-adm-gs-sel"<?= !$stCan ? ' disabled' : '' ?>>
                        <?php foreach ($stCurrs as $c): ?>
                            <option value="<?= $stE($c['code']) ?>"<?= $stState['default_currency'] === $c['code'] ? ' selected' : '' ?>><?= $stE($c['code'] . ' - ' . $c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-adm-gs-field">
                    <label class="nv-adm-gs-lbl" for="gs-def-lang">Default language</label>
                    <select id="gs-def-lang" class="nv-adm-gs-sel"<?= !$stCan ? ' disabled' : '' ?>>
                        <?php foreach ($stLangs as $l): ?>
                            <option value="<?= $stE($l['code']) ?>"<?= $stState['default_lang'] === $l['code'] ? ' selected' : '' ?>><?= $stE($l['name'] . ' (' . $l['code'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-adm-gs-field">
                    <label class="nv-adm-gs-lbl" for="gs-primary-hex">Primary brand color</label>
                    <div class="nv-adm-gs-color">
                        <input type="color" id="gs-primary-picker" value="<?= $stE($stState['primary_color']) ?>" aria-label="Primary color picker"<?= !$stCan ? ' disabled' : '' ?>>
                        <input type="text" id="gs-primary-hex" class="nv-adm-gs-in nv-mono" value="<?= $stE($stState['primary_color']) ?>" pattern="^#[0-9A-Fa-f]{6}$"<?= !$stCan ? ' disabled' : '' ?>>
                    </div>
                </div>
                <div class="nv-adm-gs-field">
                    <label class="nv-adm-gs-lbl" for="gs-accent-hex">Accent brand color</label>
                    <div class="nv-adm-gs-color">
                        <input type="color" id="gs-accent-picker" value="<?= $stE($stState['accent_color']) ?>" aria-label="Accent color picker"<?= !$stCan ? ' disabled' : '' ?>>
                        <input type="text" id="gs-accent-hex" class="nv-adm-gs-in nv-mono" value="<?= $stE($stState['accent_color']) ?>" pattern="^#[0-9A-Fa-f]{6}$"<?= !$stCan ? ' disabled' : '' ?>>
                    </div>
                </div>
            </div>
            <div class="nv-adm-gs-preview" id="gs-brand-preview" style="background:<?= $stE($stState['primary_color']) ?>">
                <strong id="gs-brand-preview-name" style="font-size:15px"><?= $stE($stState['site_name']) ?></strong>
                <span class="nv-adm-gs-preview__badge" id="gs-brand-preview-cta" style="background:<?= $stE($stState['accent_color']) ?>">Primary action preview</span>
            </div>
            <div class="nv-adm-gs-footer">
                <span class="nv-adm-gs-help">Changes apply to emails, receipts, and public headers after audit approval.</span>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$stCan ? ' disabled' : '' ?>>Save branding</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($stPayload, $stFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = Object.assign({}, data.settings || {});
    const $ = (id) => document.getElementById(id);

    function updateKpis() {
        const pri = String(state.primary_color || '#061B52').toUpperCase();
        const acc = String(state.accent_color || '#FF8A00').toUpperCase();
        $('gs-kpi-currency').textContent = String(state.default_currency || 'USD').toUpperCase();
        $('gs-kpi-lang').textContent = String(state.default_lang || 'en').toUpperCase();
        const pEl = $('gs-kpi-primary');
        pEl.innerHTML = '<span class="nv-adm-gs-swatch" style="background:' + pri + '"></span>' + pri;
        const aEl = $('gs-kpi-accent');
        aEl.innerHTML = '<span class="nv-adm-gs-swatch" style="background:' + acc + '"></span>' + acc;
    }

    function syncBrandPreview() {
        const name = ($('gs-site-name').value || '').trim() || 'NESVRA Global';
        const pri = /^#[0-9A-Fa-f]{6}$/.test($('gs-primary-hex').value) ? $('gs-primary-hex').value : '#061B52';
        const acc = /^#[0-9A-Fa-f]{6}$/.test($('gs-accent-hex').value) ? $('gs-accent-hex').value : '#FF8A00';
        $('gs-brand-preview-name').textContent = name;
        $('gs-brand-preview').style.background = pri;
        $('gs-brand-preview-cta').style.background = acc;
    }

    $('gs-site-name').addEventListener('input', syncBrandPreview);
    $('gs-primary-picker').addEventListener('input', (e) => { $('gs-primary-hex').value = e.target.value.toUpperCase(); syncBrandPreview(); });
    $('gs-primary-hex').addEventListener('input', (e) => {
        const v = e.target.value.trim();
        if (/^#[0-9A-Fa-f]{6}$/.test(v)) $('gs-primary-picker').value = v;
        syncBrandPreview();
    });
    $('gs-accent-picker').addEventListener('input', (e) => { $('gs-accent-hex').value = e.target.value.toUpperCase(); syncBrandPreview(); });
    $('gs-accent-hex').addEventListener('input', (e) => {
        const v = e.target.value.trim();
        if (/^#[0-9A-Fa-f]{6}$/.test(v)) $('gs-accent-picker').value = v;
        syncBrandPreview();
    });

    $('gs-form-branding').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const pri = $('gs-primary-hex').value.trim();
        const acc = $('gs-accent-hex').value.trim();
        if (!/^#[0-9A-Fa-f]{6}$/.test(pri) || !/^#[0-9A-Fa-f]{6}$/.test(acc)) {
            window.nvAdminUi.toast('Enter valid 6-digit hex colors (e.g. #061B52).');
            return;
        }
        const changes = {
            site_name: ($('gs-site-name').value || '').trim() || 'NESVRA Global',
            default_currency: $('gs-def-currency').value,
            default_lang: $('gs-def-lang').value,
            primary_color: pri.toUpperCase(),
            accent_color: acc.toUpperCase(),
        };
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save branding settings',
            desc: 'Updates global site name, theme palette, default currency (' + changes.default_currency + '), and default language (' + changes.default_lang + ').',
            confirmLabel: 'Save & log',
            onConfirm: async (reason) => {
                const nextSettings = Object.assign({}, state, changes);
                const res = await window.nvAdminApi.dispatch('settings.save', {
                    section: 'branding',
                    changes,
                    settings: nextSettings,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save settings.');
                    return false;
                }
                Object.assign(state, changes);
                updateKpis();
                window.nvAdminUi.toast('Branding settings saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
})();
</script>
