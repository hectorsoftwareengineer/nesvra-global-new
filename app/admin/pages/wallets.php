<?php

declare(strict_types=1);
/**
 * Admin Platform Wallets (Read-Only) (app/admin/pages/wallets.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$wlE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$wlProfile = nv_adm_get_profile();
$wlCan     = !empty($wlProfile['permissions']['can_manage_finance']);
$wlData    = nv_adm_get_finance();
$wlWallets = is_array($wlData['wallets'] ?? null) ? array_values($wlData['wallets']) : [];

$wlTotalAvail = 0.0;
$wlTotalResv  = 0.0;
$wlTypes      = [];
foreach ($wlWallets as $w) {
    $wlTotalAvail += (float) ($w['available_usd'] ?? 0);
    $wlTotalResv  += (float) ($w['reserved_usd'] ?? 0);
    $t = trim((string) ($w['type'] ?? ''));
    if ($t !== '') {
        $wlTypes[$t] = true;
    }
}
$wlTypeOptions = array_values(array_unique(array_merge(
    ['Customer', 'Agent', 'Merchant', 'Corporate', 'Developer', 'Partner'],
    array_keys($wlTypes)
)));

$wlPayload = [
    'wallets' => $wlWallets,
];
$wlFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-wl { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-wl-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-wl-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-wl-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-wl-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-wl-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--wl-bg); color: var(--wl-fg);
}
.nv-adm-wl-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-wl-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-wl-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.wl-tone-blue    { --wl-bg: rgba(43, 91, 255, 0.12);  --wl-fg: #2b5bff; }
.wl-tone-emerald { --wl-bg: rgba(10, 143, 94, 0.12);  --wl-fg: #0a8f5e; }
.wl-tone-orange  { --wl-bg: rgba(255, 138, 0, 0.14);  --wl-fg: #c26500; }
.wl-tone-violet  { --wl-bg: rgba(123, 92, 250, 0.13); --wl-fg: #6d4aff; }
html[data-theme="dark"] .wl-tone-blue    { --wl-bg: rgba(96, 165, 250, 0.18); --wl-fg: #93c5fd; }
html[data-theme="dark"] .wl-tone-emerald { --wl-bg: rgba(52, 211, 153, 0.18); --wl-fg: #6ee7b7; }
html[data-theme="dark"] .wl-tone-orange  { --wl-bg: rgba(255, 168, 58, 0.2);  --wl-fg: #ffb04d; }
html[data-theme="dark"] .wl-tone-violet  { --wl-bg: rgba(167, 139, 250, 0.18);--wl-fg: #c4b5fd; }

.nv-adm-wl-note {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 12px 16px; border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-wl-note { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-wl-note strong { color: var(--nv-ink); }

.nv-adm-wl-tools { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-adm-wl-flbl { font-size: 12px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-wl-sel {
    height: 34px; min-width: 170px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface);
    color: var(--nv-ink); font-size: 12.5px; font-weight: 600; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-wl-sel { background: var(--nv-card-2); }

.nv-adm-wl-qlink {
    display: inline-flex; align-items: center; gap: 6px; height: 30px; padding: 0 12px;
    border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card);
    color: var(--nv-ink); font-size: 12px; font-weight: 600; text-decoration: none; white-space: nowrap;
}
.nv-adm-wl-qlink:hover { border-color: #2b5bff; color: #2b5bff; }
html[data-theme="dark"] .nv-adm-wl-qlink:hover { border-color: #93c5fd; color: #93c5fd; }

.nv-adm-wl .nv-table th:first-child, .nv-adm-wl .nv-table td:first-child { padding-left: 20px; }
.nv-adm-wl .nv-table th:last-child, .nv-adm-wl .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-wl-num { font-variant-numeric: tabular-nums; }

@media (max-width: 1180px) { .nv-adm-wl-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-wl-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-wl">
    <?php if (!$wlCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only wallet view for <strong><?= $wlE($wlProfile['role_label'] ?? 'Read only') ?></strong>. Financial adjustments, treasury movements, and approvals require Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-wl-kgrid" aria-label="Platform wallets KPIs">
        <article class="nv-adm-wl-kcard wl-tone-blue">
            <div class="nv-adm-wl-kcard__top">
                <span class="nv-adm-wl-kcard__lbl">Tracked wallets</span>
                <span class="nv-adm-wl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 12h.01"/></svg></span>
            </div>
            <b class="nv-adm-wl-kcard__val" id="wl-kpi-count"><?= count($wlWallets) ?></b>
            <span class="nv-adm-wl-kcard__sub">Across all entity types</span>
        </article>
        <article class="nv-adm-wl-kcard wl-tone-emerald">
            <div class="nv-adm-wl-kcard__top">
                <span class="nv-adm-wl-kcard__lbl">Available USD</span>
                <span class="nv-adm-wl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
            </div>
            <b class="nv-adm-wl-kcard__val" id="wl-kpi-avail"><?= $wlE(nv_adm_fmt($wlTotalAvail)) ?></b>
            <span class="nv-adm-wl-kcard__sub">Unencumbered balances</span>
        </article>
        <article class="nv-adm-wl-kcard wl-tone-orange">
            <div class="nv-adm-wl-kcard__top">
                <span class="nv-adm-wl-kcard__lbl">Reserved USD</span>
                <span class="nv-adm-wl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            </div>
            <b class="nv-adm-wl-kcard__val" id="wl-kpi-resv"><?= $wlE(nv_adm_fmt($wlTotalResv)) ?></b>
            <span class="nv-adm-wl-kcard__sub">Holds &amp; pending settlements</span>
        </article>
        <article class="nv-adm-wl-kcard wl-tone-violet">
            <div class="nv-adm-wl-kcard__top">
                <span class="nv-adm-wl-kcard__lbl">Combined USD</span>
                <span class="nv-adm-wl-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v10"/><path d="M9 10h6"/><path d="M9 14h6"/></svg></span>
            </div>
            <b class="nv-adm-wl-kcard__val" id="wl-kpi-total"><?= $wlE(nv_adm_fmt($wlTotalAvail + $wlTotalResv)) ?></b>
            <span class="nv-adm-wl-kcard__sub">Available plus reserved</span>
        </article>
    </section>

    <div class="nv-adm-wl-note" role="note">
        <span><strong>Read-only wallet balances:</strong> Direct balance editing is disabled by policy. Wallet balances only move through balanced double-entry postings approved under <strong>4-Eyes Maker-Checker</strong> enforcement in the General Ledger.</span>
        <a href="index.php?page=adjustments" class="nv-adm-wl-qlink">Request 4-eyes adjustment</a>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Platform wallets</h2>
                <small>Read-only ledger view of available and reserved funds across all entity types</small>
            </div>
            <div class="nv-adm-wl-tools">
                <label for="wl-type-filter" class="nv-adm-wl-flbl">Entity type</label>
                <select id="wl-type-filter" class="nv-adm-wl-sel" aria-label="Filter wallets by entity type">
                    <option value="All">All entities</option>
                    <?php foreach ($wlTypeOptions as $wt): ?>
                        <option value="<?= $wlE($wt) ?>"><?= $wlE($wt) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="nv-pill is-info" id="wl-count"><?= count($wlWallets) ?> accounts</span>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Account ID / Entity</th>
                        <th>Type</th>
                        <th>Currency</th>
                        <th class="is-right">Available USD</th>
                        <th class="is-right">Reserved USD</th>
                        <th class="is-right">Total USD</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="wl-body"></tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($wlPayload, $wlFlags) ?>;
    const wBody = document.getElementById('wl-body');
    const wCount = document.getElementById('wl-count');
    const filterSel = document.getElementById('wl-type-filter');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        const num = Number(n || 0);
        const neg = num < 0 ? '-' : '';
        return neg + '$' + Math.abs(num).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function renderWallets() {
        if (!wBody) return;
        const activeType = filterSel ? filterSel.value : 'All';
        wBody.innerHTML = '';
        let shown = 0;
        let availSum = 0;
        let resvSum = 0;
        (data.wallets || []).forEach((w) => {
            if (activeType !== 'All' && String(w.type) !== activeType) return;
            shown += 1;
            const avail = Number(w.available_usd || 0);
            const resv = Number(w.reserved_usd || 0);
            const total = avail + resv;
            availSum += avail;
            resvSum += resv;
            const href = String(w.dossier_href || '#');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(w.account_id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(w.entity) + '</div></td>' +
                '<td><span class="nv-pill is-info">' + esc(w.type) + '</span></td>' +
                '<td><b class="nv-mono">' + esc(w.currency) + '</b></td>' +
                '<td class="is-right nv-adm-wl-num">' + esc(fmtUsd(avail)) + '</td>' +
                '<td class="is-right nv-adm-wl-num" style="color:var(--nv-muted)">' + esc(fmtUsd(resv)) + '</td>' +
                '<td class="is-right nv-adm-wl-num"><b>' + esc(fmtUsd(total)) + '</b></td>' +
                '<td class="is-right"><a class="nv-adm-wl-qlink" href="' + esc(href) + '">Open 360 -&gt;</a></td>';
            wBody.appendChild(tr);
        });
        if (!shown) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="7" style="text-align:center;color:var(--nv-muted);padding:24px">No wallet accounts match this filter.</td>';
            wBody.appendChild(tr);
        }
        if (wCount) wCount.textContent = shown + (shown === 1 ? ' account' : ' accounts');
        const cEl = document.getElementById('wl-kpi-count');
        const aEl = document.getElementById('wl-kpi-avail');
        const rEl = document.getElementById('wl-kpi-resv');
        const tEl = document.getElementById('wl-kpi-total');
        if (cEl) cEl.textContent = String(shown);
        if (aEl) aEl.textContent = fmtUsd(availSum);
        if (rEl) rEl.textContent = fmtUsd(resvSum);
        if (tEl) tEl.textContent = fmtUsd(availSum + resvSum);
    }

    filterSel?.addEventListener('change', renderWallets);
    renderWallets();
})();
</script>
