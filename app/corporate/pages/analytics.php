<?php

declare(strict_types=1);
/**
 * Corporate Spend Reports & Exports (app/corporate/pages/analytics.php)
 * Tostra 4-tab layout: Spend | Departments | Campaigns | Export centre
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '' && $requestedSlug === 'exports') $rawTab = 'exports';
$activeTab = in_array($rawTab, ['spend', 'departments', 'campaigns', 'exports'], true) ? $rawTab : 'spend';

$ytd = array_values(array_filter($nvCorpYear2026, static fn($m) => empty($m['forecast'])));
$ytdSpend = array_sum(array_map(static fn($m) => $m['gift'] + $m['airtime'] + $m['data'] + $m['digital'], $ytd));
$ytdOrders = array_sum(array_column($ytd, 'orders'));
$maxDept = max(1.0, ...array_column($nvCorpDepartments, 'budget_usd'));
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
?>
<style>
.nv-can-chart { position: relative; padding: 10px 0 26px 58px; }
.nv-can-y { position: absolute; left: 0; top: 8px; bottom: 26px; width: 50px; display: flex; flex-direction: column; justify-content: space-between; text-align: right; font-size: 11px; color: var(--nv-muted); }
.nv-can-svg { width: 100%; height: 240px; display: block; overflow: visible; }
.nv-can-x { display: flex; justify-content: space-between; margin-top: 6px; font-size: 11px; color: var(--nv-muted); }
.nv-can-tip { position: absolute; pointer-events: none; background: #151515; color: #fff; padding: 8px 11px; border-radius: 10px; font-size: 12px; transform: translate(-50%, -115%); white-space: nowrap; z-index: 6; }
.nv-can-tip[hidden] { display: none; }
</style>

<div class="nv-ov" id="nv-can-page">
    <nav class="nv-tabs" role="tablist" aria-label="Corporate reports">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'spend' ? ' is-active' : '' ?>" data-can-tab="spend" role="tab">Spend</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'departments' ? ' is-active' : '' ?>" data-can-tab="departments" role="tab">Departments</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'campaigns' ? ' is-active' : '' ?>" data-can-tab="campaigns" role="tab">Campaigns</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'exports' ? ' is-active' : '' ?>" data-can-tab="exports" role="tab">Export centre <span class="nv-tabs__badge"><?= count($nvCorpReports) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div data-can-panel="spend"<?= $activeTab === 'spend' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-tstats">
                <article class="nv-tstat"><span class="nv-tstat__ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span><span class="nv-tstat__label">Spend (Jan-Nov)</span><span class="nv-tstat__v"><?= nv_fmt_local((float) $ytdSpend) ?></span></article>
                <article class="nv-tstat"><span class="nv-tstat__ico is-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/></svg></span><span class="nv-tstat__label">Orders placed</span><span class="nv-tstat__v"><?= number_format((int) $ytdOrders) ?></span></article>
                <article class="nv-tstat"><span class="nv-tstat__ico is-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="20 6 9 17 4 12"/></svg></span><span class="nv-tstat__label">Rewards delivered</span><span class="nv-tstat__v"><?= number_format((int) $nvCorpProfile['rewards_delivered']) ?></span></article>
                <article class="nv-tstat"><span class="nv-tstat__ico is-violet"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/></svg></span><span class="nv-tstat__label">Avg. budget used</span><span class="nv-tstat__v"><?= (int) $nvCorpProfile['budget_used_pct'] ?>%</span></article>
            </section>

            <section class="nv-card">
                <div class="nv-chead">
                    <div><h2 class="nv-card__title" style="margin:0">2026 corporate spend trajectory</h2><small class="nv-muted">Monthly totals with December forecast.</small></div>
                    <button type="button" class="nv-btn-ghost" id="nv-can-csv" style="height:36px;padding:0 14px">Export CSV</button>
                </div>
                <div class="nv-can-chart" id="nv-can-chart">
                    <div class="nv-can-y" id="nv-can-y"></div>
                    <svg class="nv-can-svg" id="nv-can-svg" viewBox="0 0 720 240" preserveAspectRatio="none"></svg>
                    <div class="nv-can-x" id="nv-can-x"></div>
                    <div class="nv-can-tip" id="nv-can-tip" hidden></div>
                </div>
            </section>
        </div>
    </div>

    <div data-can-panel="departments"<?= $activeTab === 'departments' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Spend by department &amp; cost centre</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Department</th><th>Cost centre</th><th>Head</th><th class="is-num">Budget</th><th class="is-num">Spent</th><th>Utilization</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvCorpDepartments as $d):
                            $pct = min(100, round(($d['spent_usd'] / max(1, $d['budget_usd'])) * 100));
                        ?>
                            <tr>
                                <td data-label="Department"><strong><?= htmlspecialchars($d['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Cost centre"><code><?= htmlspecialchars($d['cc'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td data-label="Head"><?= htmlspecialchars($d['head'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Budget" class="is-num"><?= nv_fmt_local((float) $d['budget_usd']) ?></td>
                                <td data-label="Spent" class="is-num"><strong><?= nv_fmt_local((float) $d['spent_usd']) ?></strong></td>
                                <td data-label="Utilization"><span class="nv-pill <?= $pct >= 85 ? 'is-warn' : 'is-good' ?>"><?= $pct ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-can-panel="campaigns"<?= $activeTab === 'campaigns' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Campaign delivery performance</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Campaign</th><th>Department</th><th class="is-num">Recipients</th><th class="is-num">Delivered</th><th class="is-num">Failed</th><th class="is-num">Spend</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvCorpCampaigns as $cp): ?>
                            <tr>
                                <td data-label="Campaign"><div class="nv-ord-item"><?= nv_brand_badge_html($cp['brand'], 30) ?><div class="nv-ord-item__meta"><strong><?= htmlspecialchars($cp['name'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($cp['id'], ENT_QUOTES, 'UTF-8') ?></small></div></div></td>
                                <td data-label="Department"><?= htmlspecialchars($cp['dept'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Recipients" class="is-num"><?= (int) $cp['recipients'] ?></td>
                                <td data-label="Delivered" class="is-num" style="color:#0A8F5E"><strong><?= (int) $cp['delivered'] ?></strong></td>
                                <td data-label="Failed" class="is-num" style="color:<?= $cp['failed'] > 0 ? '#DC2626' : 'var(--nv-muted)' ?>"><strong><?= (int) $cp['failed'] ?></strong></td>
                                <td data-label="Spend" class="is-num"><strong><?= nv_fmt_local((float) $cp['usd']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $cp['status'] === 'Completed' ? 'is-good' : ($cp['status'] === 'Scheduled' ? 'is-info' : 'is-warn') ?>"><?= htmlspecialchars($cp['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-can-panel="exports"<?= $activeTab === 'exports' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Export centre</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Report</th><th>Period</th><th>Format</th><th>Generated</th><th class="is-num">Action</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvCorpReports as $r): ?>
                            <tr>
                                <td data-label="Report"><strong><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($r['id'] . ' · ' . $r['size'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Period"><?= htmlspecialchars($r['period'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Format"><span class="nv-pill <?= $r['format'] === 'CSV' ? 'is-info' : 'is-warn' ?>"><?= htmlspecialchars($r['format'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Generated"><span class="nv-muted"><?= htmlspecialchars($r['generated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-can-dl="<?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?>" data-can-id="<?= htmlspecialchars($r['id'], ENT_QUOTES, 'UTF-8') ?>" data-can-format="<?= htmlspecialchars($r['format'], ENT_QUOTES, 'UTF-8') ?>" data-can-period="<?= htmlspecialchars($r['period'], ENT_QUOTES, 'UTF-8') ?>" style="height:32px;padding:0 12px;font-size:12px">Download</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const yearData = <?= json_encode($nvCorpYear2026, JSON_HEX_TAG) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtShort = (u) => { const v = Number(u || 0) * curRate; return v >= 1000000 ? curSym + (v/1e6).toFixed(1) + 'm' : (v >= 1000 ? curSym + (v/1e3).toFixed(0) + 'k' : curSym + v.toFixed(0)); };

    const tabs = Array.from(document.querySelectorAll('[data-can-tab]')), panels = Array.from(document.querySelectorAll('[data-can-panel]'));
    const line = document.querySelector('#nv-can-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-can-page .nv-tabs__item.is-active'); if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.canTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.canPanel !== k; });
    }));

    const svg = document.getElementById('nv-can-svg'), yEl = document.getElementById('nv-can-y'), xEl = document.getElementById('nv-can-x'), tip = document.getElementById('nv-can-tip'), cw = document.getElementById('nv-can-chart');
    if (svg) {
        const W = 720, H = 240, pT = 16, pB = 8;
        const vals = yearData.map((m) => m.gift + m.airtime + m.data + m.digital);
        const maxV = Math.max(...vals) * 1.12;
        yEl.innerHTML = [1, 0.75, 0.5, 0.25, 0].map((t) => `<span>${fmtShort(maxV * t)}</span>`).join('');
        xEl.innerHTML = yearData.map((m) => `<span>${m.m}</span>`).join('');
        const pts = vals.map((v, i) => [(i / (vals.length - 1)) * W, pT + (1 - v / maxV) * (H - pT - pB)]);
        let d = `M${pts[0][0].toFixed(1)},${pts[0][1].toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
            d += ` C${(p1[0] + (p2[0] - p0[0]) / 6).toFixed(1)},${(p1[1] + (p2[1] - p0[1]) / 6).toFixed(1)} ${(p2[0] - (p3[0] - p1[0]) / 6).toFixed(1)},${(p2[1] - (p3[1] - p1[1]) / 6).toFixed(1)} ${p2[0].toFixed(1)},${p2[1].toFixed(1)}`;
        }
        const grid = [0, 0.25, 0.5, 0.75, 1].map((t) => `<line x1="0" y1="${pT + t * (H - pT - pB)}" x2="${W}" y2="${pT + t * (H - pT - pB)}" stroke="rgba(148,163,184,0.22)"/>`).join('');
        const hits = pts.map((p, i) => `<circle cx="${p[0]}" cy="${p[1]}" r="4.5" fill="${yearData[i].forecast ? '#2B5BFF' : '#FF8A00'}" stroke="#fff" stroke-width="2"/><rect x="${Math.max(0, p[0] - 28)}" y="0" width="56" height="${H}" fill="transparent" data-ci="${i}" style="cursor:pointer"/>`).join('');
        svg.innerHTML = `<defs><linearGradient id="nvCanG" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2B5BFF" stop-opacity="0.22"/><stop offset="100%" stop-color="#2B5BFF" stop-opacity="0"/></linearGradient></defs>${grid}<path d="${d} L${W},${H} L0,${H} Z" fill="url(#nvCanG)"/><path d="${d}" fill="none" stroke="#2B5BFF" stroke-width="2.6"/>${hits}`;
        svg.querySelectorAll('[data-ci]').forEach((h) => {
            h.addEventListener('mouseenter', () => {
                const i = parseInt(h.dataset.ci, 10), m = yearData[i], p = pts[i];
                tip.hidden = false; tip.style.left = (58 + (p[0] / W) * (cw.clientWidth - 58)) + 'px'; tip.style.top = (10 + (p[1] / H) * 240) + 'px';
                tip.innerHTML = `<small>${m.m} 2026${m.forecast ? ' (Forecast)' : ''}</small><br><b>${fmtLocal(vals[i])}</b>`;
            });
            h.addEventListener('mouseleave', () => { tip.hidden = true; });
        });
    }

    document.getElementById('nv-can-csv').addEventListener('click', () => {
        window.nvCorpApi?.dispatch('analytics.export', {
            format: 'CSV',
            report_id: 'spend-trajectory-2026',
            name: 'corporate-spend-2026.csv',
            period: 'Jan-Dec 2026',
        })?.catch((err) => { if (window.nvToast) window.nvToast(err?.message || 'Export request failed.', 'bad'); });
        const csv = [['Month', 'Gift Cards', 'Airtime', 'Data', 'Digital', 'Orders'], ...yearData.map((m) => [m.m, m.gift, m.airtime, m.data, m.digital, m.orders])].map((r) => r.join(',')).join('\n');
        const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' })); a.download = 'corporate-spend-2026.csv'; a.click();
        if (window.nvToast) window.nvToast('Exported corporate-spend-2026.csv');
    });
    document.querySelectorAll('[data-can-dl]').forEach((b) => b.addEventListener('click', () => {
        window.nvCorpApi?.dispatch('analytics.export', {
            format: b.dataset.canFormat || 'CSV',
            report_id: b.dataset.canId || '',
            name: b.dataset.canDl || '',
            period: b.dataset.canPeriod || '',
        })?.catch((err) => { if (window.nvToast) window.nvToast(err?.message || 'Export request failed.', 'bad'); });
        if (window.nvToast) window.nvToast(`Downloaded ${b.dataset.canDl}.`);
    }));
})();
</script>
