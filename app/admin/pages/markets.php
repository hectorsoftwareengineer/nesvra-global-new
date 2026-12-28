<?php

declare(strict_types=1);
/**
 * Admin Operating Countries / Markets (app/admin/pages/markets.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$mkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mkProfile   = nv_adm_get_profile();
$mkCan       = !empty($mkProfile['permissions']['can_toggle_modules']);
$mkData      = nv_adm_get_markets();
$mkCountries = is_array($mkData['countries'] ?? null) ? array_values($mkData['countries']) : [];

$mkFlagSvgs = [];
$mkOperating = 0;
$mkDisabled = 0;
$mkCurrenciesSet = [];
$mkPendingLic = 0;
foreach ($mkCountries as $c) {
    $cc = strtolower(trim((string) ($c['code'] ?? '')));
    if ($cc !== '') {
        $mkFlagSvgs[$cc] = nv_adm_flag_svg($cc);
    }
    if (!empty($c['enabled'])) {
        $mkOperating++;
    } else {
        $mkDisabled++;
    }
    $cur = strtoupper(trim((string) ($c['currency'] ?? '')));
    if ($cur !== '') {
        $mkCurrenciesSet[$cur] = true;
    }
    if (stripos((string) ($c['wallet_licence'] ?? ''), 'review') !== false) {
        $mkPendingLic++;
    }
}

$mkPayload = [
    'canManage' => $mkCan,
    'countries' => $mkCountries,
    'flags'     => $mkFlagSvgs,
];
$mkFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-mk { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-mk button[disabled],
.nv-adm-mk input[disabled],
.nv-adm-mk select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-mk-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-mk-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-mk-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-mk-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-mk-kcard__val { font-size: 26px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-adm-mk-kcard__val.is-warn { color: var(--nv-warn); }
.nv-adm-mk-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-mk .nv-table th:first-child, .nv-adm-mk .nv-table td:first-child { padding-left: 20px; }
.nv-adm-mk .nv-table th:last-child, .nv-adm-mk .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-mk-country { display: inline-flex; align-items: center; gap: 10px; font-weight: 600; color: var(--nv-ink); }
.nv-adm-mk-flag {
    width: 28px; height: 28px; border-radius: 50%; overflow: hidden; flex: 0 0 28px;
    display: inline-flex; align-items: center; justify-content: center;
    box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.12); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-mk-flag { box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.14); }
.nv-adm-mk-flag svg { width: 100%; height: 100%; display: block; }
.nv-adm-mk-act { height: 30px; padding: 0 13px; font-size: 12px; }
.nv-adm-mk-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-mk-modal[hidden] { display: none; }
.nv-adm-mk-mbox {
    width: 100%; max-width: 470px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-mk-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-mk-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-mk-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-mk-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-mk-sel { background: var(--nv-card-2); }
.nv-adm-mk-chk {
    display: flex; align-items: center; gap: 9px; padding: 10px 12px; border-radius: 10px;
    border: 1px solid var(--nv-line); background: var(--nv-surface); font-size: 13px; font-weight: 600; color: var(--nv-ink);
    cursor: pointer;
}
html[data-theme="dark"] .nv-adm-mk-chk { background: var(--nv-card-2); }
.nv-adm-mk-chk input { width: 16px; height: 16px; accent-color: var(--nv-accent, #ff8a00); }
@media (max-width: 1020px) { .nv-adm-mk-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-mk-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-mk">
    <?php if (!$mkCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only operating countries view for <strong><?= $mkE($mkProfile['role_label'] ?? 'Current role') ?></strong>. Updating country availability requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-mk-kgrid" aria-label="Operating countries metrics">
        <article class="nv-adm-mk-kcard">
            <span class="nv-adm-mk-kcard__lbl">Operating Countries</span>
            <span class="nv-adm-mk-kcard__val" id="mk-kpi-enabled"><?= $mkOperating ?></span>
            <span class="nv-adm-mk-kcard__sub" id="mk-kpi-enabled-sub"><?= $mkOperating ?> of <?= count($mkCountries) ?> enabled</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <span class="nv-adm-mk-kcard__lbl">Disabled Storefronts</span>
            <span class="nv-adm-mk-kcard__val" id="mk-kpi-disabled"><?= $mkDisabled ?></span>
            <span class="nv-adm-mk-kcard__sub">Paused or pre-launch markets</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <span class="nv-adm-mk-kcard__lbl">Settlement Currencies</span>
            <span class="nv-adm-mk-kcard__val"><?= count($mkCurrenciesSet) ?></span>
            <span class="nv-adm-mk-kcard__sub">Distinct ISO codes assigned</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <span class="nv-adm-mk-kcard__lbl">Pending Licence Reviews</span>
            <span class="nv-adm-mk-kcard__val is-warn" id="mk-kpi-licences"><?= $mkPendingLic ?></span>
            <span class="nv-adm-mk-kcard__sub">Markets awaiting sign-off</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Operating countries</h2>
                <small>Regional storefronts, settlement currencies, and wallet licensing posture</small>
            </div>
            <span class="nv-pill is-info"><?= count($mkCountries) ?> countries</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>ISO Code</th>
                        <th>Currency</th>
                        <th>Wallet Licence</th>
                        <th>Enabled</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="mk-countries-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-mk-modal" id="mk-country-modal" hidden role="dialog" aria-modal="true" aria-labelledby="mk-cm-title">
    <div class="nv-adm-mk-mbox"><div class="nv-adm-mk-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="mk-cm-title" style="margin:0;font-size:17px">Manage country</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-mk-close="mk-country-modal" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <p id="mk-cm-sub" style="margin:6px 0 14px;font-size:12.5px;color:var(--nv-muted)"></p>
        <form id="mk-country-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <label class="nv-adm-mk-chk"><input type="checkbox" id="mk-cm-enabled"> Enable country for storefront operations</label>
            <div>
                <label class="nv-adm-mk-lbl" for="mk-cm-licence">Wallet licence status</label>
                <select id="mk-cm-licence" class="nv-adm-mk-sel">
                    <option value="Partner rail">Partner rail</option>
                    <option value="Approved">Approved</option>
                    <option value="Not required">Not required</option>
                    <option value="Pending review">Pending review</option>
                    <option value="State review">State review</option>
                    <option value="Suspended">Suspended</option>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-mk-close="mk-country-modal" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$mkCan ? ' disabled' : '' ?>>Save changes</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($mkPayload, $mkFlags) ?>;
    const countries = Array.isArray(data.countries) ? data.countries : [];
    const flags = data.flags || {};
    const canManage = Boolean(data.canManage);
    let curCountry = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function flagHtml(code) {
        const key = String(code || '').toLowerCase();
        const svg = flags[key] || '';
        return '<span class="nv-adm-mk-flag" aria-hidden="true">' + (svg || esc(String(code || '').toUpperCase().slice(0, 2))) + '</span>';
    }

    function licencePillClass(lic) {
        const s = String(lic || '').toLowerCase();
        if (s.includes('suspend')) return 'is-bad';
        if (s.includes('review')) return 'is-warn';
        return 'is-good';
    }

    function updateKpis() {
        const opCount = countries.filter((c) => Boolean(c.enabled)).length;
        const pendingLic = countries.filter((c) => String(c.wallet_licence || '').toLowerCase().includes('review')).length;
        $('mk-kpi-enabled').textContent = String(opCount);
        $('mk-kpi-enabled-sub').textContent = opCount + ' of ' + countries.length + ' enabled';
        $('mk-kpi-disabled').textContent = String(countries.length - opCount);
        $('mk-kpi-licences').textContent = String(pendingLic);
    }

    function openCountryModal(c) {
        curCountry = c;
        $('mk-cm-title').textContent = 'Manage market: ' + c.name;
        $('mk-cm-sub').textContent = c.code + ' \u00B7 Settlement currency ' + c.currency;
        $('mk-cm-enabled').checked = Boolean(c.enabled);
        $('mk-cm-licence').value = c.wallet_licence || 'Pending review';
        $('mk-country-modal').hidden = false;
    }

    function renderCountries() {
        const body = $('mk-countries-body');
        body.innerHTML = '';
        countries.forEach((c) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Country"><div class="nv-adm-mk-country">' + flagHtml(c.code) + '<span>' + esc(c.name) + '</span></div></td>' +
                '<td class="nv-mono" data-label="ISO Code">' + esc(c.code) + '</td>' +
                '<td class="nv-mono" data-label="Currency">' + esc(c.currency) + '</td>' +
                '<td data-label="Wallet Licence"><span class="nv-pill ' + licencePillClass(c.wallet_licence) + '">' + esc(c.wallet_licence) + '</span></td>' +
                '<td data-label="Enabled"><span class="nv-pill ' + (c.enabled ? 'is-good' : 'is-bad') + '">' + (c.enabled ? 'Enabled' : 'Disabled') + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-mk-act"' + (!canManage ? ' disabled' : '') + '>Manage</button></td>';
            tr.querySelector('button').addEventListener('click', () => openCountryModal(c));
            body.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-mk-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const m = $(btn.getAttribute('data-mk-close'));
            if (m) m.hidden = true;
        });
    });
    const modal = $('mk-country-modal');
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (modal && !modal.hidden) modal.hidden = true;
    });

    $('mk-country-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !curCountry) return;
        const target = curCountry;
        const nextEnabled = $('mk-cm-enabled').checked;
        const nextLic = $('mk-cm-licence').value;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update country: ' + target.name + ' (' + target.code + ')',
            desc: 'Set market enabled=' + String(nextEnabled) + ' and wallet licence status to "' + nextLic + '".',
            confirmLabel: 'Confirm & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('markets.toggle', {
                    entity: 'country',
                    code: target.code,
                    enabled: nextEnabled,
                    wallet_licence: nextLic,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Update failed.');
                    return false;
                }
                target.enabled = nextEnabled;
                target.wallet_licence = nextLic;
                updateKpis();
                renderCountries();
                window.nvAdminUi.toast(target.name + ' market settings saved.');
                return true;
            },
        });
    });

    updateKpis();
    renderCountries();
})();
</script>
