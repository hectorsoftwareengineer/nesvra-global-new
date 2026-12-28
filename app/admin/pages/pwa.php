<?php

declare(strict_types=1);
/**
 * Admin PWA & Mobile App Store Links (app/admin/pages/pwa.php)
 * Single-function page merging PWA install prompt and iOS/Android store links.
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$pwE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pwProfile = nv_adm_get_profile();
$pwCan     = !empty($pwProfile['permissions']['can_toggle_modules']);
$pwCfg     = nv_adm_get_settings();

require_once dirname(__DIR__, 2) . '/data/pwa-config.php';
$pwLive    = nv_data_pwa_config();
$pwHasFile = is_file(nv_data_pwa_config_path());

$pwState = [
    'pwa_enabled'              => $pwHasFile ? !empty($pwLive['pwa_enabled']) : !empty($pwCfg['pwa_enabled']),
    'download_section_enabled' => !empty($pwLive['download_section_enabled']),
    'download_eyebrow'         => (string) ($pwLive['download_eyebrow'] ?? 'Mobile App'),
    'download_title'           => (string) ($pwLive['download_title'] ?? 'Download the NESVRA app'),
    'download_subtitle'        => (string) ($pwLive['download_subtitle'] ?? ''),
    'ios_url'                  => $pwHasFile ? (string) ($pwLive['ios_url'] ?? '') : (string) ($pwCfg['ios_url'] ?? $pwLive['ios_url'] ?? ''),
    'android_url'              => $pwHasFile ? (string) ($pwLive['android_url'] ?? '') : (string) ($pwCfg['android_url'] ?? $pwLive['android_url'] ?? ''),
    'updated_at'               => (string) ($pwLive['updated_at'] ?? ''),
];

$pwPayload = [
    'canManage' => $pwCan,
    'settings'  => $pwState,
];
$pwFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pw { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pw button[disabled],
.nv-adm-pw input[disabled],
.nv-adm-pw textarea[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-pw-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-pw-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-pw-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-pw-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-pw-kcard__val { font-size: 22px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.2; margin-top: 4px; }
.nv-adm-pw-kcard__val.is-good { color: var(--nv-good); }
.nv-adm-pw-kcard__val.is-warn { color: var(--nv-warn); }
.nv-adm-pw-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-pw-panel { max-width: 860px; }
.nv-adm-pw-head {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 16px;
    flex-wrap: wrap; margin-bottom: 18px;
}
.nv-adm-pw-preview-link {
    display: inline-flex; align-items: center; gap: 6px;
    height: 34px; padding: 0 13px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface);
    color: var(--nv-ink); font-size: 12.5px; font-weight: 600; text-decoration: none;
    white-space: nowrap; transition: border-color 0.16s ease, background 0.16s ease;
}
.nv-adm-pw-preview-link:hover { border-color: var(--nv-ink-2); }
.nv-adm-pw-form { display: flex; flex-direction: column; gap: 16px; }
.nv-adm-pw-grid2 { display: grid; grid-template-columns: 1fr 1.6fr; gap: 14px; }
.nv-adm-pw-field { display: flex; flex-direction: column; gap: 6px; }
.nv-adm-pw-lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-pw-help { font-size: 11.5px; color: var(--nv-muted); line-height: 1.4; }
.nv-adm-pw-in {
    width: 100%; height: 39px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
.nv-adm-pw-ta {
    width: 100%; min-height: 78px; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
    line-height: 1.45; resize: vertical;
}
html[data-theme="dark"] .nv-adm-pw-in,
html[data-theme="dark"] .nv-adm-pw-ta { background: var(--nv-card-2); }
.nv-adm-pw-toggle-row {
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line);
    background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-pw-toggle-row { background: var(--nv-card-2); }
.nv-adm-pw-switch { position: relative; display: inline-flex; width: 46px; height: 26px; flex: 0 0 46px; cursor: pointer; }
.nv-adm-pw-switch input { opacity: 0; width: 0; height: 0; }
.nv-adm-pw-slider {
    position: absolute; inset: 0; border-radius: 999px; background: var(--nv-line-2);
    transition: background 0.18s ease;
}
.nv-adm-pw-slider::before {
    content: ""; position: absolute; left: 3px; top: 3px; width: 20px; height: 20px; border-radius: 50%;
    background: #fff; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25); transition: transform 0.18s ease;
}
.nv-adm-pw-switch input:checked + .nv-adm-pw-slider { background: var(--nv-good); }
.nv-adm-pw-switch input:checked + .nv-adm-pw-slider::before { transform: translateX(20px); }
.nv-adm-pw-switch input:disabled + .nv-adm-pw-slider { opacity: 0.45; cursor: not-allowed; }
.nv-adm-pw-urlrow { display: flex; align-items: center; gap: 8px; }
.nv-adm-pw-divider { border: 0; border-top: 1px solid var(--nv-line); margin: 4px 0; }
.nv-adm-pw-footer {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding-top: 12px; border-top: 1px solid var(--nv-line);
}
@media (max-width: 1020px) { .nv-adm-pw-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 680px) {
    .nv-adm-pw-kgrid { grid-template-columns: 1fr; }
    .nv-adm-pw-grid2 { grid-template-columns: 1fr; }
}
</style>

<div class="nv-adm-pw">
    <?php if (!$pwCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only PWA &amp; app links settings for <strong><?= $pwE($pwProfile['role_label'] ?? 'Current role') ?></strong>. Saving changes requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-pw-kgrid" aria-label="PWA and mobile app status">
        <article class="nv-adm-pw-kcard">
            <span class="nv-adm-pw-kcard__lbl">PWA Install Prompt</span>
            <span class="nv-adm-pw-kcard__val <?= $pwState['pwa_enabled'] ? 'is-good' : 'is-warn' ?>" id="pw-kpi-pwa"><?= $pwState['pwa_enabled'] ? 'Enabled' : 'Disabled' ?></span>
            <span class="nv-adm-pw-kcard__sub">Manifest &amp; service worker</span>
        </article>
        <article class="nv-adm-pw-kcard">
            <span class="nv-adm-pw-kcard__lbl">Landing section</span>
            <span class="nv-adm-pw-kcard__val <?= $pwState['download_section_enabled'] ? 'is-good' : 'is-warn' ?>" id="pw-kpi-section"><?= $pwState['download_section_enabled'] ? 'Visible' : 'Hidden' ?></span>
            <span class="nv-adm-pw-kcard__sub">Download our app band</span>
        </article>
        <article class="nv-adm-pw-kcard">
            <span class="nv-adm-pw-kcard__lbl">iOS App Store Link</span>
            <span class="nv-adm-pw-kcard__val <?= $pwState['ios_url'] !== '' ? 'is-good' : 'is-warn' ?>" id="pw-kpi-ios"><?= $pwState['ios_url'] !== '' ? 'Configured' : 'Not set' ?></span>
            <span class="nv-adm-pw-kcard__sub">Apple App Store badge</span>
        </article>
        <article class="nv-adm-pw-kcard">
            <span class="nv-adm-pw-kcard__lbl">Google Play Link</span>
            <span class="nv-adm-pw-kcard__val <?= $pwState['android_url'] !== '' ? 'is-good' : 'is-warn' ?>" id="pw-kpi-android"><?= $pwState['android_url'] !== '' ? 'Configured' : 'Not set' ?></span>
            <span class="nv-adm-pw-kcard__sub">Play Store smart banner</span>
        </article>
    </section>

    <section class="nv-card nv-adm-pw-panel">
        <div class="nv-adm-pw-head">
            <div>
                <h2 style="margin:0 0 4px;font-size:17px">Progressive Web App &amp; mobile store links</h2>
                <p style="margin:0;font-size:13px;color:var(--nv-muted)">Control browser installability prompts, offline shell caching, the Download Our App landing section, and canonical iOS/Android URLs.</p>
            </div>
            <a href="../index.php#app-download" target="_blank" rel="noopener noreferrer" class="nv-adm-pw-preview-link">View on landing page &rarr;</a>
        </div>

        <form id="pw-form" class="nv-adm-pw-form" novalidate>
            <div class="nv-adm-pw-toggle-row">
                <div>
                    <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)">Enable PWA installation &amp; offline support</div>
                    <div class="nv-adm-pw-help">Serves web app manifest and registers service worker for "Add to Home Screen".</div>
                </div>
                <label class="nv-adm-pw-switch" aria-label="Toggle PWA enablement">
                    <input type="checkbox" id="pw-enabled"<?= $pwState['pwa_enabled'] ? ' checked' : '' ?><?= !$pwCan ? ' disabled' : '' ?>>
                    <span class="nv-adm-pw-slider"></span>
                </label>
            </div>

            <div class="nv-adm-pw-toggle-row">
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--nv-ink)">Manifest &amp; offline shell status</div>
                    <div class="nv-adm-pw-help" id="pw-status-text"><?= $pwState['pwa_enabled'] ? 'Install prompt enabled for supported browsers.' : 'Install prompt disabled; standard web delivery active.' ?></div>
                </div>
                <span class="nv-pill <?= $pwState['pwa_enabled'] ? 'is-good' : 'is-warn' ?>" id="pw-pill"><?= $pwState['pwa_enabled'] ? 'Enabled' : 'Disabled' ?></span>
            </div>

            <hr class="nv-adm-pw-divider">

            <div>
                <h3 style="margin:0 0 4px;font-size:15px">Download Our App landing section</h3>
                <p style="margin:0;font-size:12.5px;color:var(--nv-muted)">Controls the <code>#app-download</code> showcase rendered on the public homepage.</p>
            </div>

            <div class="nv-adm-pw-toggle-row">
                <div>
                    <div style="font-size:13.5px;font-weight:600;color:var(--nv-ink)">Show "Download our app" section on landing page</div>
                    <div class="nv-adm-pw-help" id="pw-dl-status-text"><?= $pwState['download_section_enabled'] ? 'Section is visible on the landing page.' : 'Section is currently hidden from visitors.' ?></div>
                </div>
                <label class="nv-adm-pw-switch" aria-label="Toggle Download our app landing section">
                    <input type="checkbox" id="pw-dl-enabled"<?= $pwState['download_section_enabled'] ? ' checked' : '' ?><?= !$pwCan ? ' disabled' : '' ?>>
                    <span class="nv-adm-pw-slider"></span>
                </label>
            </div>

            <div class="nv-adm-pw-grid2">
                <div class="nv-adm-pw-field">
                    <label class="nv-adm-pw-lbl" for="pw-dl-eyebrow">Eyebrow label</label>
                    <input type="text" id="pw-dl-eyebrow" class="nv-adm-pw-in" maxlength="60" placeholder="Mobile App" value="<?= $pwE($pwState['download_eyebrow']) ?>"<?= !$pwCan ? ' disabled' : '' ?>>
                </div>
                <div class="nv-adm-pw-field">
                    <label class="nv-adm-pw-lbl" for="pw-dl-title">Section heading</label>
                    <input type="text" id="pw-dl-title" class="nv-adm-pw-in" maxlength="120" placeholder="Download the NESVRA app" value="<?= $pwE($pwState['download_title']) ?>"<?= !$pwCan ? ' disabled' : '' ?>>
                </div>
            </div>

            <div class="nv-adm-pw-field">
                <label class="nv-adm-pw-lbl" for="pw-dl-subtitle">Section subtitle</label>
                <textarea id="pw-dl-subtitle" class="nv-adm-pw-ta" maxlength="260" placeholder="Send airtime, buy travel eSIMs, grab gift cards, and pay bills in seconds from your phone."<?= !$pwCan ? ' disabled' : '' ?>><?= $pwE($pwState['download_subtitle']) ?></textarea>
            </div>

            <hr class="nv-adm-pw-divider">

            <div>
                <h3 style="margin:0 0 4px;font-size:15px">Mobile app store links</h3>
                <p style="margin:0;font-size:12.5px;color:var(--nv-muted)">Canonical download URLs displayed on the landing page, storefront footers, smart banners, and onboarding emails.</p>
            </div>

            <div class="nv-adm-pw-field">
                <label class="nv-adm-pw-lbl" for="pw-ios-url">iOS App Store URL</label>
                <div class="nv-adm-pw-urlrow">
                    <input type="url" id="pw-ios-url" class="nv-adm-pw-in nv-mono" placeholder="https://apps.apple.com/app/..." value="<?= $pwE($pwState['ios_url']) ?>"<?= !$pwCan ? ' disabled' : '' ?>>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pw-copy-ios" style="height:39px;padding:0 13px;font-size:12px">Copy</button>
                </div>
            </div>

            <div class="nv-adm-pw-field">
                <label class="nv-adm-pw-lbl" for="pw-android-url">Google Play Store URL</label>
                <div class="nv-adm-pw-urlrow">
                    <input type="url" id="pw-android-url" class="nv-adm-pw-in nv-mono" placeholder="https://play.google.com/store/apps/details?id=..." value="<?= $pwE($pwState['android_url']) ?>"<?= !$pwCan ? ' disabled' : '' ?>>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pw-copy-android" style="height:39px;padding:0 13px;font-size:12px">Copy</button>
                </div>
            </div>

            <div class="nv-adm-pw-footer">
                <span class="nv-adm-pw-help">Changes save directly to <code>app/data/pwa-config.json</code>. Only HTTPS URLs are permitted for store badges.</span>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$pwCan ? ' disabled' : '' ?>>Save PWA &amp; app links</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($pwPayload, $pwFlags) ?>;
    const canManage = Boolean(data.canManage);
    const state = Object.assign({}, data.settings || {});
    const $ = (id) => document.getElementById(id);

    function validHttpsUrl(val) {
        if (!val) return true;
        return /^https:\/\/[^\s]+$/i.test(val);
    }

    function updateKpis() {
        const pwaOn = Boolean(state.pwa_enabled);
        const pwaEl = $('pw-kpi-pwa');
        pwaEl.textContent = pwaOn ? 'Enabled' : 'Disabled';
        pwaEl.classList.toggle('is-good', pwaOn);
        pwaEl.classList.toggle('is-warn', !pwaOn);

        const secOn = Boolean(state.download_section_enabled);
        const secEl = $('pw-kpi-section');
        secEl.textContent = secOn ? 'Visible' : 'Hidden';
        secEl.classList.toggle('is-good', secOn);
        secEl.classList.toggle('is-warn', !secOn);

        const iosSet = Boolean(String(state.ios_url || '').trim());
        const iosEl = $('pw-kpi-ios');
        iosEl.textContent = iosSet ? 'Configured' : 'Not set';
        iosEl.classList.toggle('is-good', iosSet);
        iosEl.classList.toggle('is-warn', !iosSet);

        const andSet = Boolean(String(state.android_url || '').trim());
        const andEl = $('pw-kpi-android');
        andEl.textContent = andSet ? 'Configured' : 'Not set';
        andEl.classList.toggle('is-good', andSet);
        andEl.classList.toggle('is-warn', !andSet);
    }

    $('pw-enabled').addEventListener('change', (e) => {
        const on = Boolean(e.target.checked);
        $('pw-pill').textContent = on ? 'Enabled' : 'Disabled';
        $('pw-pill').classList.toggle('is-good', on);
        $('pw-pill').classList.toggle('is-warn', !on);
        $('pw-status-text').textContent = on
            ? 'Install prompt enabled for supported browsers.'
            : 'Install prompt disabled; standard web delivery active.';
    });

    $('pw-dl-enabled').addEventListener('change', (e) => {
        const on = Boolean(e.target.checked);
        $('pw-dl-status-text').textContent = on
            ? 'Section is visible on the landing page.'
            : 'Section is currently hidden from visitors.';
    });

    $('pw-copy-ios').addEventListener('click', () => window.nvAdminUi.copy($('pw-ios-url').value, 'iOS App Store URL copied.'));
    $('pw-copy-android').addEventListener('click', () => window.nvAdminUi.copy($('pw-android-url').value, 'Google Play URL copied.'));

    $('pw-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const pwaOn = $('pw-enabled').checked;
        const dlOn = $('pw-dl-enabled').checked;
        const eyebrow = ($('pw-dl-eyebrow').value || '').trim();
        const title = ($('pw-dl-title').value || '').trim();
        const subtitle = ($('pw-dl-subtitle').value || '').trim();
        const ios = ($('pw-ios-url').value || '').trim();
        const android = ($('pw-android-url').value || '').trim();

        if (!validHttpsUrl(ios) || !validHttpsUrl(android)) {
            window.nvAdminUi.toast('App store URLs must start with https://');
            return;
        }

        const changes = {
            pwa_enabled: pwaOn,
            download_section_enabled: dlOn,
            download_eyebrow: eyebrow,
            download_title: title,
            download_subtitle: subtitle,
            ios_url: ios,
            android_url: android,
        };

        window.nvAdminUi.openAuditReasonModal({
            title: 'Save PWA & app store links',
            desc: 'Set PWA install prompt to ' + (pwaOn ? 'Enabled' : 'Disabled')
                + ', landing section to ' + (dlOn ? 'Visible' : 'Hidden')
                + ', and update app store copy and URLs.',
            confirmLabel: 'Save & publish',
            onConfirm: async (reason) => {
                try {
                    const resp = await fetch('api/pwa-config.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(Object.assign({}, changes, { reason })),
                    });
                    const res = await resp.json().catch(() => null);
                    if (!resp.ok || !res || !res.ok) {
                        window.nvAdminUi.toast((res && res.error) || 'Failed to save PWA and app links.');
                        return false;
                    }
                    const saved = res.config || changes;
                    Object.assign(state, saved);
                    $('pw-dl-eyebrow').value = saved.download_eyebrow || '';
                    $('pw-dl-title').value = saved.download_title || '';
                    $('pw-dl-subtitle').value = saved.download_subtitle || '';
                    $('pw-ios-url').value = saved.ios_url || '';
                    $('pw-android-url').value = saved.android_url || '';
                    updateKpis();
                    window.nvAdminUi.toast('PWA & app section saved to live config.');
                    return true;
                } catch (err) {
                    window.nvAdminUi.toast('Network error while saving PWA configuration.');
                    return false;
                }
            },
        });
    });

    updateKpis();
})();
</script>
