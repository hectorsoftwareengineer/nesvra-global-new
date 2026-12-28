<?php

declare(strict_types=1);
/**
 * Admin Country Delivery Rails (app/admin/pages/delivery-rails.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$drE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$drProfile   = nv_adm_get_profile();
$drCan       = !empty($drProfile['permissions']['can_manage_providers']);
$drRoutes    = array_values(nv_adm_get_routing());
$drMarkets   = nv_adm_get_markets();
$drCountries = is_array($drMarkets['countries'] ?? null) ? array_values($drMarkets['countries']) : [];
$drProviders = nv_adm_get_providers();
$drSuppliers = is_array($drProviders['suppliers'] ?? null) ? array_values($drProviders['suppliers']) : [];

$drSupplierNames = [];
foreach ($drSuppliers as $sup) {
    $nm = trim((string) ($sup['name'] ?? ''));
    if ($nm !== '' && !in_array($nm, $drSupplierNames, true)) {
        $drSupplierNames[] = $nm;
    }
}
$drRailOptions = array_merge($drSupplierNames, ['Internal Vault', 'Disabled']);

$drPrimaryFor = static function (array $routes, string $needle, string $fallback): string {
    foreach ($routes as $r) {
        if (str_contains(strtolower((string) ($r['service'] ?? '')), $needle)) {
            $p = trim((string) ($r['primary'] ?? ''));
            if ($p !== '' && strcasecmp($p, 'None') !== 0) {
                return $p;
            }
        }
    }
    return $fallback;
};

$drAirDef  = $drPrimaryFor($drRoutes, 'airtime', $drSupplierNames[0] ?? 'Disabled');
$drGiftDef = $drPrimaryFor($drRoutes, 'gift', $drSupplierNames[0] ?? 'Disabled');
$drEsimDef = $drPrimaryFor($drRoutes, 'esim', $drSupplierNames[0] ?? 'Disabled');
$drBillDef = $drPrimaryFor($drRoutes, 'bill', 'Disabled');

$drRails = [];
$drEnabledSlots = 0;
$drDisabledSlots = 0;
$drActiveCountries = 0;
foreach ($drCountries as $c) {
    $code = strtoupper(trim((string) ($c['code'] ?? '')));
    if ($code === '') {
        continue;
    }
    $isNg = $code === 'NG';
    $enabled = !empty($c['enabled']);
    if ($enabled) {
        $drActiveCountries++;
    }
    $row = [
        'code'           => $code,
        'name'           => (string) ($c['name'] ?? $code),
        'currency'       => (string) ($c['currency'] ?? 'USD'),
        'wallet_licence' => (string) ($c['wallet_licence'] ?? 'Review'),
        'enabled'        => $enabled,
        'flag_svg'       => nv_adm_flag_svg(strtolower($code)),
        'airtime_rail'   => $enabled ? $drAirDef : 'Disabled',
        'giftcard_rail'  => $enabled ? $drGiftDef : 'Disabled',
        'esim_rail'      => $enabled ? $drEsimDef : 'Disabled',
        'bill_rail'      => ($enabled && $isNg) ? $drBillDef : 'Disabled',
    ];
    foreach (['airtime_rail', 'giftcard_rail', 'esim_rail', 'bill_rail'] as $k) {
        if (strcasecmp($row[$k], 'Disabled') !== 0 && strcasecmp($row[$k], 'None') !== 0 && $row[$k] !== '') {
            $drEnabledSlots++;
        } else {
            $drDisabledSlots++;
        }
    }
    $drRails[] = $row;
}

$drPayload = [
    'canManage'   => $drCan,
    'rails'       => $drRails,
    'railOptions' => $drRailOptions,
];
$drFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-dr { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-dr-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-dr-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-dr-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-dr-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-dr-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--dr-bg); color: var(--dr-fg);
}
.nv-adm-dr-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-dr-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-dr-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.dr-tone-violet  { --dr-bg: rgba(123, 92, 250, 0.13); --dr-fg: #6d4aff; }
.dr-tone-emerald { --dr-bg: rgba(10, 143, 94, 0.12);  --dr-fg: #0a8f5e; }
.dr-tone-blue    { --dr-bg: rgba(43, 91, 255, 0.12);  --dr-fg: #2b5bff; }
.dr-tone-amber   { --dr-bg: rgba(245, 158, 11, 0.14); --dr-fg: #b45309; }
html[data-theme="dark"] .dr-tone-violet  { --dr-bg: rgba(167, 139, 250, 0.18); --dr-fg: #c4b5fd; }
html[data-theme="dark"] .dr-tone-emerald { --dr-bg: rgba(52, 211, 153, 0.18);  --dr-fg: #6ee7b7; }
html[data-theme="dark"] .dr-tone-blue    { --dr-bg: rgba(96, 165, 250, 0.18);  --dr-fg: #93c5fd; }
html[data-theme="dark"] .dr-tone-amber   { --dr-bg: rgba(245, 189, 92, 0.18);  --dr-fg: #f5bd5c; }

.nv-adm-dr .nv-table th:first-child, .nv-adm-dr .nv-table td:first-child { padding-left: 20px; }
.nv-adm-dr .nv-table th:last-child, .nv-adm-dr .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-dr-rowbtn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-adm-dr button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-dr-none { color: var(--nv-muted); font-size: 12.5px; }
.nv-adm-dr-flagwrap { display: inline-flex; align-items: center; gap: 10px; }
.nv-adm-dr-flag { width: 22px; height: 22px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-dr-flag svg { width: 100%; height: 100%; display: block; }
.nv-adm-dr-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-dr-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-dr-sel { background: var(--nv-card-2); }
.nv-adm-dr-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-dr-g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }

@media (max-width: 1180px) { .nv-adm-dr-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-dr-kgrid, .nv-adm-dr-g2 { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-dr">
    <?php if (!$drCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only delivery rails view for <strong><?= $drE($drProfile['role_label'] ?? 'Read only') ?></strong>. Updating country delivery rails requires Provider Operations or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-dr-kgrid" aria-label="Delivery rail KPIs">
        <article class="nv-adm-dr-kcard dr-tone-violet">
            <div class="nv-adm-dr-kcard__top">
                <span class="nv-adm-dr-kcard__lbl">Markets Tracked</span>
                <span class="nv-adm-dr-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
            </div>
            <b class="nv-adm-dr-kcard__val" id="dr-kpi-markets"><?= count($drRails) ?></b>
            <span class="nv-adm-dr-kcard__sub"><?= $drE((string) $drActiveCountries) ?> enabled storefronts</span>
        </article>
        <article class="nv-adm-dr-kcard dr-tone-emerald">
            <div class="nv-adm-dr-kcard__top">
                <span class="nv-adm-dr-kcard__lbl">Active Rail Slots</span>
                <span class="nv-adm-dr-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-dr-kcard__val" id="dr-kpi-enabled"><?= $drE((string) $drEnabledSlots) ?></b>
            <span class="nv-adm-dr-kcard__sub" id="dr-kpi-enabled-sub">Of <?= count($drRails) * 4 ?> total rail slots</span>
        </article>
        <article class="nv-adm-dr-kcard dr-tone-amber">
            <div class="nv-adm-dr-kcard__top">
                <span class="nv-adm-dr-kcard__lbl">Disabled Slots</span>
                <span class="nv-adm-dr-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></span>
            </div>
            <b class="nv-adm-dr-kcard__val" id="dr-kpi-disabled"><?= $drE((string) $drDisabledSlots) ?></b>
            <span class="nv-adm-dr-kcard__sub">Not routed in market</span>
        </article>
        <article class="nv-adm-dr-kcard dr-tone-blue">
            <div class="nv-adm-dr-kcard__top">
                <span class="nv-adm-dr-kcard__lbl">Available Rails</span>
                <span class="nv-adm-dr-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="8" rx="2"/><rect x="2" y="13" width="20" height="8" rx="2"/></svg></span>
            </div>
            <b class="nv-adm-dr-kcard__val"><?= count($drRailOptions) ?></b>
            <span class="nv-adm-dr-kcard__sub">Suppliers + Internal Vault</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Country delivery rail matrix</h2>
                <small>Assigned fulfilment rail per market across airtime, gift cards, eSIM, and bill payments</small>
            </div>
            <span class="nv-pill is-info"><?= count($drRails) ?> markets</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>Airtime rail</th>
                        <th>Gift card rail</th>
                        <th>eSIM rail</th>
                        <th>Bill rail</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="dr-rails-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Country Delivery Rails Configure Modal -->
<div class="nv-adm-dm" id="dr-rail-modal" hidden role="dialog" aria-modal="true" aria-labelledby="dr-cm-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="dr-cm-title" style="margin:0;font-size:17px">Configure delivery rails</h3>
                <p id="dr-cm-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-dr-close="dr-rail-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="dr-rail-form" style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div class="nv-adm-dr-g2">
                <div>
                    <label for="dr-cm-air" class="nv-adm-dr-lbl">Airtime rail</label>
                    <select id="dr-cm-air" name="airtime_rail" class="nv-adm-dr-sel"></select>
                </div>
                <div>
                    <label for="dr-cm-gift" class="nv-adm-dr-lbl">Gift card rail</label>
                    <select id="dr-cm-gift" name="giftcard_rail" class="nv-adm-dr-sel"></select>
                </div>
                <div>
                    <label for="dr-cm-esim" class="nv-adm-dr-lbl">eSIM rail</label>
                    <select id="dr-cm-esim" name="esim_rail" class="nv-adm-dr-sel"></select>
                </div>
                <div>
                    <label for="dr-cm-bill" class="nv-adm-dr-lbl">Bill rail</label>
                    <select id="dr-cm-bill" name="bill_rail" class="nv-adm-dr-sel"></select>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-dr-close="dr-rail-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$drCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const state = <?= json_encode($drPayload, $drFlags) ?>;
    const railsBody = document.getElementById('dr-rails-body');
    const railModal = document.getElementById('dr-rail-modal');
    let activeRailIdx = -1;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function isNone(v) {
        const s = String(v || '').trim().toLowerCase();
        return s === '' || s === 'none';
    }
    function railBadge(val) {
        const s = String(val || 'Disabled');
        if (s.toLowerCase() === 'disabled' || isNone(s)) {
            return '<span class="nv-adm-dr-none">Disabled</span>';
        }
        return '<span class="nv-pill is-good">' + esc(s) + '</span>';
    }
    function closeModal(el) { if (el) el.hidden = true; }

    function updateKpis() {
        const rails = state.rails || [];
        let enabledSlots = 0;
        let disabledSlots = 0;
        rails.forEach((c) => {
            ['airtime_rail', 'giftcard_rail', 'esim_rail', 'bill_rail'].forEach((k) => {
                if (String(c[k] || '').toLowerCase() !== 'disabled' && !isNone(c[k])) enabledSlots++;
                else disabledSlots++;
            });
        });
        const elMarkets = document.getElementById('dr-kpi-markets');
        const elEnabled = document.getElementById('dr-kpi-enabled');
        const elEnabledSub = document.getElementById('dr-kpi-enabled-sub');
        const elDisabled = document.getElementById('dr-kpi-disabled');
        if (elMarkets) elMarkets.textContent = String(rails.length);
        if (elEnabled) elEnabled.textContent = String(enabledSlots);
        if (elEnabledSub) elEnabledSub.textContent = 'Of ' + (rails.length * 4) + ' total rail slots';
        if (elDisabled) elDisabled.textContent = String(disabledSlots);
    }

    function renderRails() {
        railsBody.innerHTML = '';
        state.rails.forEach((c, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><span class="nv-adm-dr-flagwrap"><span class="nv-adm-dr-flag">' + c.flag_svg + '</span><span><b>' + esc(c.name) + '</b> <span class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(c.code) + '</span><div class="nv-adm-dr-sub">' + esc(c.currency) + ' &middot; ' + esc(c.wallet_licence) + '</div></span></span></td>' +
                '<td>' + railBadge(c.airtime_rail) + '</td>' +
                '<td>' + railBadge(c.giftcard_rail) + '</td>' +
                '<td>' + railBadge(c.esim_rail) + '</td>' +
                '<td>' + railBadge(c.bill_rail) + '</td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-dr-rowbtn"' + (!state.canManage ? ' disabled' : '') + '>Configure</button></td>';
            tr.querySelector('button').addEventListener('click', () => openRailModal(idx));
            railsBody.appendChild(tr);
        });
    }

    function fillSelect(sel, options, selected) {
        if (!sel) return;
        const list = Array.isArray(options) && options.length ? options : ['Disabled'];
        sel.innerHTML = list.map((o) => '<option value="' + esc(o) + '">' + esc(o) + '</option>').join('');
        sel.value = list.includes(selected) ? selected : list[0];
    }

    function openRailModal(idx) {
        const c = state.rails[idx];
        if (!c) return;
        activeRailIdx = idx;
        document.getElementById('dr-cm-title').textContent = 'Configure rails: ' + c.name + ' (' + c.code + ')';
        document.getElementById('dr-cm-sub').textContent = 'Currency: ' + c.currency + ' \u00B7 Licence: ' + c.wallet_licence;
        fillSelect(document.getElementById('dr-cm-air'), state.railOptions, c.airtime_rail);
        fillSelect(document.getElementById('dr-cm-gift'), state.railOptions, c.giftcard_rail);
        fillSelect(document.getElementById('dr-cm-esim'), state.railOptions, c.esim_rail);
        fillSelect(document.getElementById('dr-cm-bill'), state.railOptions, c.bill_rail);
        railModal.hidden = false;
    }

    document.querySelectorAll('[data-dr-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(document.getElementById(btn.getAttribute('data-dr-close'))));
    });
    if (railModal) {
        railModal.addEventListener('click', (e) => { if (e.target === railModal) closeModal(railModal); });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (railModal && !railModal.hidden) closeModal(railModal);
    });

    document.getElementById('dr-rail-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const c = state.rails[activeRailIdx];
        if (!c || !state.canManage) return;
        const airtimeRail = document.getElementById('dr-cm-air').value;
        const giftcardRail = document.getElementById('dr-cm-gift').value;
        const esimRail = document.getElementById('dr-cm-esim').value;
        const billRail = document.getElementById('dr-cm-bill').value;
        closeModal(railModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save delivery rails for ' + c.name,
            desc: 'Airtime: ' + airtimeRail + ' \u00B7 Gift card: ' + giftcardRail + ' \u00B7 eSIM: ' + esimRail + ' \u00B7 Bills: ' + billRail + '.',
            confirmLabel: 'Save rails',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('routing.save', {
                    kind: 'rails',
                    country: c.code,
                    airtime_rail: airtimeRail,
                    giftcard_rail: giftcardRail,
                    esim_rail: esimRail,
                    bill_rail: billRail,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save country delivery rails.');
                    return false;
                }
                c.airtime_rail = airtimeRail;
                c.giftcard_rail = giftcardRail;
                c.esim_rail = esimRail;
                c.bill_rail = billRail;
                renderRails();
                updateKpis();
                window.nvAdminUi.toast('Delivery rails updated for ' + c.name + '.');
                return true;
            },
        });
    });

    renderRails();
    updateKpis();
})();
</script>
