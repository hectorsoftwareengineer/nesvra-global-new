<?php

declare(strict_types=1);
/**
 * Admin FX Corridor Rates & Spread Controls (app/admin/pages/fx.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$fxE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$fxProfile = nv_adm_get_profile();
$fxCan     = !empty($fxProfile['permissions']['can_manage_finance']);
$fxData    = nv_adm_get_reconciliation();
$fxRaw     = is_array($fxData['fx'] ?? null) ? array_values($fxData['fx']) : [];

$fxCcyToFlag = [
    'NGN' => 'ng', 'GHS' => 'gh', 'KES' => 'ke', 'GBP' => 'gb', 'EUR' => 'eu', 'ZAR' => 'za', 'CAD' => 'ca', 'USD' => 'us',
];
$fxRows = array_map(static function (array $f) use ($fxCcyToFlag): array {
    $pair  = (string) ($f['pair'] ?? 'USD / USD');
    $parts = explode('/', $pair);
    $quote = strtoupper(trim((string) end($parts)));
    $fk    = $fxCcyToFlag[$quote] ?? 'us';
    return array_merge($f, ['flag_svg' => nv_adm_flag_svg($fk)]);
}, $fxRaw);

$fxPayload = [
    'canManage' => $fxCan,
    'fx'        => $fxRows,
];
$fxFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-fx { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-fx-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-fx-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-fx-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-fx-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-fx-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--fx-bg); color: var(--fx-fg);
}
.nv-adm-fx-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-fx-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-fx-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.fx-tone-blue    { --fx-bg: rgba(43, 91, 255, 0.12);  --fx-fg: #2b5bff; }
.fx-tone-emerald { --fx-bg: rgba(10, 143, 94, 0.12);  --fx-fg: #0a8f5e; }
.fx-tone-amber   { --fx-bg: rgba(245, 158, 11, 0.14); --fx-fg: #b45309; }
.fx-tone-violet  { --fx-bg: rgba(123, 92, 250, 0.13); --fx-fg: #6d4aff; }
html[data-theme="dark"] .fx-tone-blue    { --fx-bg: rgba(96, 165, 250, 0.18); --fx-fg: #93c5fd; }
html[data-theme="dark"] .fx-tone-emerald { --fx-bg: rgba(52, 211, 153, 0.18); --fx-fg: #6ee7b7; }
html[data-theme="dark"] .fx-tone-amber   { --fx-bg: rgba(245, 189, 92, 0.18); --fx-fg: #f5bd5c; }
html[data-theme="dark"] .fx-tone-violet  { --fx-bg: rgba(167, 139, 250, 0.18);--fx-fg: #c4b5fd; }

.nv-adm-fx-flag { width: 20px; height: 20px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-fx .nv-table th:first-child, .nv-adm-fx .nv-table td:first-child { padding-left: 20px; }
.nv-adm-fx .nv-table th:last-child, .nv-adm-fx .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-fx-num { font-variant-numeric: tabular-nums; }
.nv-adm-fx button[disabled] { opacity: 0.48; cursor: not-allowed; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 490px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-fx-in {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px;
}
html[data-theme="dark"] .nv-adm-fx-in { background: var(--nv-card-2); }
.nv-adm-fx-kv {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px;
    padding: 12px 13px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    margin: 12px 0; font-size: 12px;
}
html[data-theme="dark"] .nv-adm-fx-kv { background: var(--nv-card-2); }
.nv-adm-fx-kv small { display: block; color: var(--nv-muted); margin-bottom: 2px; font-size: 11px; }
.nv-adm-fx-kv b { color: var(--nv-ink); font-variant-numeric: tabular-nums; font-size: 13.5px; }

@media (max-width: 1180px) { .nv-adm-fx-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-fx-kgrid, .nv-adm-fx-kv { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-fx">
    <?php if (!$fxCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only FX controls view for <strong><?= $fxE($fxProfile['role_label'] ?? 'Read only') ?></strong>. Editing FX corridor spreads requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-fx-kgrid" aria-label="FX corridor KPIs">
        <article class="nv-adm-fx-kcard fx-tone-blue">
            <div class="nv-adm-fx-kcard__top">
                <span class="nv-adm-fx-kcard__lbl">Active FX corridors</span>
                <span class="nv-adm-fx-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg></span>
            </div>
            <b class="nv-adm-fx-kcard__val" id="fx-kpi-count"><?= count($fxRows) ?></b>
            <span class="nv-adm-fx-kcard__sub">Managed spread pairs</span>
        </article>
        <article class="nv-adm-fx-kcard fx-tone-emerald">
            <div class="nv-adm-fx-kcard__top">
                <span class="nv-adm-fx-kcard__lbl">Average spread</span>
                <span class="nv-adm-fx-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
            </div>
            <b class="nv-adm-fx-kcard__val" id="fx-kpi-avg">0.00%</b>
            <span class="nv-adm-fx-kcard__sub">Across active corridors</span>
        </article>
        <article class="nv-adm-fx-kcard fx-tone-violet">
            <div class="nv-adm-fx-kcard__top">
                <span class="nv-adm-fx-kcard__lbl">Lowest spread</span>
                <span class="nv-adm-fx-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg></span>
            </div>
            <b class="nv-adm-fx-kcard__val" id="fx-kpi-min">0.00%</b>
            <span class="nv-adm-fx-kcard__sub">Tightest corridor markup</span>
        </article>
        <article class="nv-adm-fx-kcard fx-tone-amber">
            <div class="nv-adm-fx-kcard__top">
                <span class="nv-adm-fx-kcard__lbl">Highest spread</span>
                <span class="nv-adm-fx-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
            </div>
            <b class="nv-adm-fx-kcard__val" id="fx-kpi-max">0.00%</b>
            <span class="nv-adm-fx-kcard__sub">Widest corridor markup</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>FX corridor rates &amp; spread controls</h2>
                <small>Effective buy and sell quotes computed live from mid-market rate +/- configured spread %</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Currency pair</th>
                        <th class="is-right">Mid-market</th>
                        <th class="is-right">Spread %</th>
                        <th class="is-right">Effective buy</th>
                        <th class="is-right">Effective sell</th>
                        <th>Updated</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="fx-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="fx-modal" hidden role="dialog" aria-modal="true" aria-labelledby="fx-m-title">
    <div class="nv-adm-dm-box">
        <div class="nv-adm-dm-in">
            <div style="display:flex;justify-content:space-between;gap:12px">
                <div>
                    <h3 id="fx-m-title" style="margin:0;font-size:17px">Edit FX spread</h3>
                    <p id="fx-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="fx-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="fx-form" style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
                <div>
                    <label for="fx-m-spread" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Spread percentage (%)</label>
                    <input id="fx-m-spread" name="spread_pct" type="number" min="0" max="10" step="0.05" required class="nv-adm-fx-in">
                </div>
                <div class="nv-adm-fx-kv">
                    <div><small>Mid-market</small><b id="fx-m-mid">0.00</b></div>
                    <div><small>Effective buy</small><b id="fx-m-buy">0.00</b></div>
                    <div><small>Effective sell</small><b id="fx-m-sell">0.00</b></div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="fx-m-cancel" style="height:35px;padding:0 14px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$fxCan ? ' disabled' : '' ?>>Save spread</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($fxPayload, $fxFlags) ?>;
    let curFx = null;

    const fBody = document.getElementById('fx-body');
    const fxModal = document.getElementById('fx-modal');
    const fxSpreadIn = document.getElementById('fx-m-spread');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtRate(mid, n) {
        const dec = Number(mid) < 5 ? 4 : 2;
        return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: dec, maximumFractionDigits: dec });
    }
    function updateKpis() {
        const list = data.fx || [];
        document.getElementById('fx-kpi-count').textContent = String(list.length);
        if (!list.length) {
            document.getElementById('fx-kpi-avg').textContent = '0.00%';
            document.getElementById('fx-kpi-min').textContent = '0.00%';
            document.getElementById('fx-kpi-max').textContent = '0.00%';
            return;
        }
        const spreads = list.map((f) => Number(f.spread_pct || 0));
        const sum = spreads.reduce((a, b) => a + b, 0);
        document.getElementById('fx-kpi-avg').textContent = (sum / spreads.length).toFixed(2) + '%';
        document.getElementById('fx-kpi-min').textContent = Math.min(...spreads).toFixed(2) + '%';
        document.getElementById('fx-kpi-max').textContent = Math.max(...spreads).toFixed(2) + '%';
    }
    function updateFxPreview() {
        if (!curFx) return;
        const mid = Number(String(curFx.mid || 0).replace(/,/g, ''));
        const sp = Number(fxSpreadIn.value || 0);
        const safeSp = Number.isFinite(sp) && sp >= 0 ? sp : 0;
        const buy = mid * (1 - safeSp / 100);
        const sell = mid * (1 + safeSp / 100);
        document.getElementById('fx-m-mid').textContent = fmtRate(mid, mid);
        document.getElementById('fx-m-buy').textContent = fmtRate(mid, buy);
        document.getElementById('fx-m-sell').textContent = fmtRate(mid, sell);
    }
    function renderFx() {
        if (!fBody) return;
        fBody.innerHTML = '';
        const list = data.fx || [];
        if (!list.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="7" style="text-align:center;color:var(--nv-muted);padding:24px">No FX corridors configured.</td>';
            fBody.appendChild(tr);
            return;
        }
        list.forEach((f) => {
            const mid = Number(String(f.mid || 0).replace(/,/g, ''));
            const sp = Number(f.spread_pct || 0);
            const buy = mid * (1 - sp / 100);
            const sell = mid * (1 + sp / 100);
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><span style="display:inline-flex;align-items:center;gap:8px"><span class="nv-adm-fx-flag">' + f.flag_svg + '</span><b class="nv-mono">' + esc(f.pair) + '</b></span></td>' +
                '<td class="is-right nv-adm-fx-num"><b>' + esc(fmtRate(mid, mid)) + '</b></td>' +
                '<td class="is-right nv-adm-fx-num"><span class="nv-pill is-info">' + esc(sp.toFixed(2)) + '%</span></td>' +
                '<td class="is-right nv-adm-fx-num">' + esc(fmtRate(mid, buy)) + '</td>' +
                '<td class="is-right nv-adm-fx-num">' + esc(fmtRate(mid, sell)) + '</td>' +
                '<td style="color:var(--nv-muted);font-size:12px">' + esc(f.updated) + '</td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px"' + (!data.canManage ? ' disabled' : '') + '>Edit spread</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                if (!data.canManage) return;
                curFx = f;
                document.getElementById('fx-m-title').textContent = 'Edit FX spread: ' + f.pair;
                document.getElementById('fx-m-sub').textContent = 'Current mid-market rate ' + fmtRate(mid, mid) + ' (updated ' + f.updated + ')';
                fxSpreadIn.value = String(sp);
                updateFxPreview();
                fxModal.hidden = false;
            });
            fBody.appendChild(tr);
        });
    }

    fxSpreadIn?.addEventListener('input', updateFxPreview);

    document.getElementById('fx-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!curFx || !data.canManage) return;
        const fx = curFx;
        const spread_pct = Math.round(Number(fxSpreadIn.value) * 100) / 100;
        if (!(Number.isFinite(spread_pct) && spread_pct >= 0 && spread_pct <= 10)) {
            window.nvAdminUi.toast('Enter a spread between 0.00% and 10.00%.');
            return;
        }
        fxModal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update FX spread for ' + fx.pair,
            desc: 'New spread: ' + spread_pct.toFixed(2) + '% around mid-market ' + fx.mid + '.',
            confirmLabel: 'Save FX spread',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('recon.save_fx', {
                    pair: fx.pair,
                    mid: fx.mid,
                    spread_pct,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to update spread.');
                    return false;
                }
                fx.spread_pct = spread_pct;
                fx.spread = spread_pct.toFixed(2) + '%';
                fx.updated = 'Just now';
                updateKpis();
                renderFx();
                window.nvAdminUi.toast('Updated ' + fx.pair + ' spread to ' + spread_pct.toFixed(2) + '%.');
                return true;
            },
        });
    });

    ['fx-m-close', 'fx-m-cancel'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', () => { fxModal.hidden = true; });
    });
    fxModal?.addEventListener('click', (e) => { if (e.target === fxModal) fxModal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && fxModal && !fxModal.hidden) fxModal.hidden = true;
    });

    updateKpis();
    renderFx();
})();
</script>
