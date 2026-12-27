<?php

declare(strict_types=1);
/**
 * Agent Reports & Exports (app/agent/pages/analytics.php)
 * Tostra 4-tab layout: Sales | Products | Branches | Export centre
 * All USD-anchored values convert live via nv_fmt_local().
 */

$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '' && $requestedSlug === 'exports') {
    $rawTab = 'exports';
}
$activeTab = in_array($rawTab, ['sales', 'products', 'branches', 'exports'], true) ? $rawTab : 'sales';

$ytdRows   = array_values(array_filter($nvAgentYear2026, static fn(array $m): bool => empty($m['forecast'])));
$ytdSales  = array_sum(array_column($ytdRows, 'sales'));
$ytdComm   = array_sum(array_column($ytdRows, 'comm'));
$ytdOrders = array_sum(array_column($ytdRows, 'orders'));
$avgRate   = $ytdSales > 0 ? ($ytdComm / $ytdSales) * 100 : 0.0;

$maxProdRev = max(1.0, ...array_column($nvAgentProductAnalytics, 'rev_ytd'));
$maxBranchSales = max(1.0, ...array_column($nvAgentBranches, 'sales_30d'));

$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
$slaRows = $nvAgentSlaRows;
?>

<style>
.nv-aan-panel[hidden] { display: none !important; }
.nv-aan-stack { display: flex; flex-direction: column; gap: var(--nv-gap); }
.nv-aan-grid2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: var(--nv-gap);
}
@media (max-width: 960px) { .nv-aan-grid2 { grid-template-columns: minmax(0, 1fr); } }

.nv-aan-chart {
    position: relative;
    padding: 10px 0 26px 58px;
}
.nv-aan-y {
    position: absolute;
    left: 0; top: 8px; bottom: 26px; width: 50px;
    display: flex; flex-direction: column; justify-content: space-between;
    text-align: right; font-size: 11px; color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-aan-svg { width: 100%; height: 240px; display: block; overflow: visible; }
.nv-aan-x { display: flex; justify-content: space-between; margin-top: 6px; font-size: 11px; color: var(--nv-muted); }
.nv-aan-tip {
    position: absolute;
    pointer-events: none;
    background: #151515;
    color: #fff;
    padding: 8px 11px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.4;
    transform: translate(-50%, -115%);
    white-space: nowrap;
    box-shadow: 0 10px 26px -10px rgba(0,0,0,0.45);
    z-index: 6;
}
.nv-aan-tip[hidden] { display: none; }

.nv-aan-bars { display: flex; flex-direction: column; gap: 13px; margin-top: 12px; }
.nv-aan-bar {
    display: grid;
    grid-template-columns: minmax(0, 190px) minmax(0, 1fr) auto;
    align-items: center;
    gap: 12px;
}
@media (max-width: 640px) { .nv-aan-bar { grid-template-columns: minmax(0, 1fr) auto; } .nv-aan-bar__track { grid-column: span 2; } }
.nv-aan-bar__name { display: inline-flex; align-items: center; gap: 9px; font-size: 13.5px; font-weight: 600; color: var(--nv-ink); min-width: 0; }
.nv-aan-bar__name span { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.nv-aan-bar__track { height: 10px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-aan-bar__fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #FF8A00, #FFB020); }
.nv-aan-bar__fill.is-blue { background: linear-gradient(90deg, #2B5BFF, #00B5E2); }
.nv-aan-bar__val { font-size: 13px; font-weight: 700; color: var(--nv-ink); font-variant-numeric: tabular-nums; }

.nv-aan-sla {
    display: flex;
    height: 12px;
    border-radius: 999px;
    overflow: hidden;
    gap: 2px;
    margin: 14px 0 12px;
}
</style>

<div class="nv-ov" id="nv-aan-page">
    <nav class="nv-tabs" role="tablist" aria-label="Agent analytics tabs">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'sales' ? ' is-active' : '' ?>" data-aan-tab="sales" role="tab" aria-selected="<?= $activeTab === 'sales' ? 'true' : 'false' ?>">Sales</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'products' ? ' is-active' : '' ?>" data-aan-tab="products" role="tab" aria-selected="<?= $activeTab === 'products' ? 'true' : 'false' ?>">Products</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'branches' ? ' is-active' : '' ?>" data-aan-tab="branches" role="tab" aria-selected="<?= $activeTab === 'branches' ? 'true' : 'false' ?>">Branches</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'exports' ? ' is-active' : '' ?>" data-aan-tab="exports" role="tab" aria-selected="<?= $activeTab === 'exports' ? 'true' : 'false' ?>">Export centre <span class="nv-tabs__badge"><?= count($nvAgentReports) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Sales -->
    <div class="nv-aan-panel" data-aan-panel="sales"<?= $activeTab === 'sales' ? '' : ' hidden' ?>>
        <div class="nv-aan-stack">
            <section class="nv-tstats" aria-label="Year to date metrics">
                <article class="nv-tstat">
                    <span class="nv-tstat__ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
                    <span class="nv-tstat__label">Sales (Jan-Nov)</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $ytdSales) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-blue" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg></span>
                    <span class="nv-tstat__label">Completed sales</span>
                    <span class="nv-tstat__v"><?= number_format((int) $ytdOrders) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-green" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></span>
                    <span class="nv-tstat__label">Commission earned</span>
                    <span class="nv-tstat__v"><?= nv_fmt_local((float) $ytdComm) ?></span>
                </article>
                <article class="nv-tstat">
                    <span class="nv-tstat__ico is-violet" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg></span>
                    <span class="nv-tstat__label">Avg. commission rate</span>
                    <span class="nv-tstat__v"><?= number_format($avgRate, 2) ?>%</span>
                </article>
            </section>

            <section class="nv-card">
                <div class="nv-chead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">2026 sales trajectory</h2>
                        <small class="nv-muted">Monthly counter &amp; portal sales with December forecast.</small>
                    </div>
                    <button type="button" class="nv-btn-ghost" id="nv-aan-csv-btn" style="height:36px;padding:0 14px">Export CSV</button>
                </div>
                <div class="nv-aan-chart" id="nv-aan-chart">
                    <div class="nv-aan-y" id="nv-aan-y"></div>
                    <svg class="nv-aan-svg" id="nv-aan-svg" viewBox="0 0 720 240" preserveAspectRatio="none"></svg>
                    <div class="nv-aan-x" id="nv-aan-x"></div>
                    <div class="nv-aan-tip" id="nv-aan-tip" hidden></div>
                </div>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <h2 class="nv-card__title" style="margin:0">Monthly sales &amp; commission ledger</h2>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="is-num">Orders</th>
                                <th class="is-num">Sales volume</th>
                                <th class="is-num">Float cost</th>
                                <th class="is-num">Commission</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nvAgentYear2026 as $mo): ?>
                                <tr>
                                    <td data-label="Month"><strong><?= htmlspecialchars($mo['m'], ENT_QUOTES, 'UTF-8') ?> 2026</strong></td>
                                    <td data-label="Orders" class="is-num"><?= number_format((int) $mo['orders']) ?></td>
                                    <td data-label="Sales volume" class="is-num"><strong><?= nv_fmt_local((float) $mo['sales']) ?></strong></td>
                                    <td data-label="Float cost" class="is-num"><span class="nv-muted"><?= nv_fmt_local((float) $mo['cost']) ?></span></td>
                                    <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+<?= nv_fmt_local((float) $mo['comm']) ?></strong></td>
                                    <td data-label="Type">
                                        <span class="nv-pill <?= $mo['forecast'] ? 'is-info' : 'is-good' ?>"><?= $mo['forecast'] ? 'Forecast' : 'Closed' ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 2: Products -->
    <div class="nv-aan-panel" data-aan-panel="products"<?= $activeTab === 'products' ? '' : ' hidden' ?>>
        <div class="nv-aan-stack">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0">Top selling brands (YTD)</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Revenue distribution by telecom network and digital brand.</p>
                <div class="nv-aan-bars">
                    <?php foreach ($nvAgentProductAnalytics as $p):
                        $wPct = round(((float) $p['rev_ytd'] / $maxProdRev) * 100, 1);
                    ?>
                        <div class="nv-aan-bar">
                            <div class="nv-aan-bar__name">
                                <?= nv_brand_badge_html($p['brand'], 28) ?>
                                <span><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div class="nv-aan-bar__track"><div class="nv-aan-bar__fill" style="width:<?= $wPct ?>%"></div></div>
                            <b class="nv-aan-bar__val"><?= nv_fmt_local((float) $p['rev_ytd']) ?></b>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <h2 class="nv-card__title" style="margin:0">Product margin &amp; commission breakdown</h2>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th class="is-num">Sales count</th>
                                <th class="is-num">YTD volume</th>
                                <th class="is-num">Comm. rate</th>
                                <th class="is-num">Earned</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nvAgentProductAnalytics as $p): ?>
                                <tr>
                                    <td data-label="Product">
                                        <div class="nv-ord-item">
                                            <?= nv_brand_badge_html($p['brand'], 32) ?>
                                            <div class="nv-ord-item__meta"><strong><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                                        </div>
                                    </td>
                                    <td data-label="Category"><span class="nv-muted"><?= htmlspecialchars($p['cat'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Sales count" class="is-num"><?= number_format((int) $p['orders']) ?></td>
                                    <td data-label="YTD volume" class="is-num"><strong><?= nv_fmt_local((float) $p['rev_ytd']) ?></strong></td>
                                    <td data-label="Comm. rate" class="is-num"><?= number_format((float) $p['comm_rate'], 1) ?>%</td>
                                    <td data-label="Earned" class="is-num"><strong style="color:#0A8F5E">+<?= nv_fmt_local((float) $p['margin_usd']) ?></strong></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 3: Branches -->
    <div class="nv-aan-panel" data-aan-panel="branches"<?= $activeTab === 'branches' ? '' : ' hidden' ?>>
        <div class="nv-aan-stack">
            <div class="nv-aan-grid2">
                <section class="nv-card">
                    <h2 class="nv-card__title" style="margin:0">Branch sales (30 days)</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Monthly volume across your 4 active outlets.</p>
                    <div class="nv-aan-bars">
                        <?php foreach ($nvAgentBranches as $b):
                            $wPct = round(((float) $b['sales_30d'] / $maxBranchSales) * 100, 1);
                        ?>
                            <div class="nv-aan-bar" style="grid-template-columns:120px minmax(0,1fr) auto">
                                <span style="font-size:13px;font-weight:600;color:var(--nv-ink)"><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></span>
                                <div class="nv-aan-bar__track"><div class="nv-aan-bar__fill is-blue" style="width:<?= $wPct ?>%"></div></div>
                                <b class="nv-aan-bar__val"><?= nv_fmt_local((float) $b['sales_30d']) ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="nv-card">
                    <h2 class="nv-card__title" style="margin:0">Fulfilment SLA health</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Delivery speed and status distribution across all counter sales.</p>
                    <div class="nv-aan-sla">
                        <?php foreach ($slaRows as $sr): ?>
                            <div style="width:<?= $sr['pct'] ?>%;background:<?= $sr['color'] ?>" title="<?= htmlspecialchars($sr['label'] . ' ' . $sr['pct'] . '%', ENT_QUOTES, 'UTF-8') ?>"></div>
                        <?php endforeach; ?>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:8px">
                        <?php foreach ($slaRows as $sr): ?>
                            <div style="display:flex;align-items:center;justify-content:space-between;font-size:13px">
                                <span style="display:inline-flex;align-items:center;gap:8px;color:var(--nv-ink)">
                                    <i style="width:9px;height:9px;border-radius:50%;background:<?= $sr['color'] ?>"></i>
                                    <?= htmlspecialchars($sr['label'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <strong><?= number_format($sr['pct'], 1) ?>%</strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <h2 class="nv-card__title" style="margin:0">Teller &amp; branch manager leaderboard</h2>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Staff member</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th class="is-num">Daily limit</th>
                                <th class="is-num">30d sales</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($nvAgentStaff as $st): ?>
                                <tr>
                                    <td data-label="Staff">
                                        <strong><?= htmlspecialchars($st['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($st['id'] . ' · ' . $st['email'], ENT_QUOTES, 'UTF-8') ?></div>
                                    </td>
                                    <td data-label="Role"><span class="nv-muted"><?= htmlspecialchars($st['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td data-label="Branch"><?= htmlspecialchars($st['branch'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td data-label="Daily limit" class="is-num"><?= nv_fmt_local((float) $st['limit_usd']) ?></td>
                                    <td data-label="30d sales" class="is-num"><strong><?= nv_fmt_local((float) $st['sales_30d']) ?></strong></td>
                                    <td data-label="Status"><span class="nv-pill <?= $st['status'] === 'Active' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($st['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 4: Export Centre -->
    <div class="nv-aan-panel" data-aan-panel="exports"<?= $activeTab === 'exports' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Export centre</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Download ready-made CSV and PDF reports for bookkeeping and branch audits.</p>
                </div>
                <div class="nv-mkt-search" style="max-width:260px;height:38px;box-shadow:none">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-aan-rq" placeholder="Search reports..." autocomplete="off">
                </div>
            </div>

            <div class="nv-ord-pills" role="group" aria-label="Filter exports by format">
                <button type="button" class="nv-mkt-tab is-active" data-aan-fmt="all">All <span><?= count($nvAgentReports) ?></span></button>
                <button type="button" class="nv-mkt-tab" data-aan-fmt="CSV">CSV</button>
                <button type="button" class="nv-mkt-tab" data-aan-fmt="PDF">PDF</button>
            </div>

            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards" id="nv-aan-rtable">
                    <thead>
                        <tr>
                            <th>Report</th>
                            <th>Period</th>
                            <th>Format</th>
                            <th>Generated</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($nvAgentReports as $rpt): ?>
                            <tr data-fmt="<?= htmlspecialchars($rpt['format'], ENT_QUOTES, 'UTF-8') ?>" data-q="<?= htmlspecialchars(strtolower($rpt['id'] . ' ' . $rpt['name'] . ' ' . $rpt['period']), ENT_QUOTES, 'UTF-8') ?>">
                                <td data-label="Report">
                                    <strong><?= htmlspecialchars($rpt['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($rpt['id'] . ' · ' . $rpt['size'], ENT_QUOTES, 'UTF-8') ?></div>
                                </td>
                                <td data-label="Period"><?= htmlspecialchars($rpt['period'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Format"><span class="nv-pill <?= $rpt['format'] === 'CSV' ? 'is-info' : 'is-warn' ?>"><?= htmlspecialchars($rpt['format'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Generated"><span class="nv-muted"><?= htmlspecialchars($rpt['generated'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Action" class="is-num">
                                    <button type="button" class="nv-btn-ghost" data-aan-dl="<?= htmlspecialchars($rpt['name'], ENT_QUOTES, 'UTF-8') ?>" data-aan-dlfmt="<?= htmlspecialchars($rpt['format'], ENT_QUOTES, 'UTF-8') ?>" style="height:34px;padding:0 12px">
                                        Download <?= htmlspecialchars($rpt['format'], ENT_QUOTES, 'UTF-8') ?>
                                    </button>
                                </td>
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
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const activeCur = <?= json_encode((string) ($nvActiveCur ?? 'USD'), JSON_HEX_TAG) ?>;
    const agentName = <?= json_encode((string) ($nvAgentProfile['name'] ?? 'Agent'), JSON_HEX_TAG) ?>;
    const agentBiz  = <?= json_encode((string) ($nvAgentProfile['business'] ?? 'NESVRA Agent'), JSON_HEX_TAG) ?>;
    const yearData = <?= json_encode($nvAgentYear2026, JSON_HEX_TAG) ?>;
    const branchData = <?= json_encode($nvAgentBranches, JSON_HEX_TAG) ?>;
    const productData = <?= json_encode($nvAgentProductAnalytics, JSON_HEX_TAG) ?>;
    const slaData = <?= json_encode($nvAgentSlaRows, JSON_HEX_TAG) ?>;
    const escHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtShort = (usd) => {
        const v = Number(usd || 0) * curRate;
        if (v >= 1000000) return curSym + (v / 1000000).toFixed(1) + 'm';
        if (v >= 1000) return curSym + (v / 1000).toFixed(0) + 'k';
        return curSym + v.toFixed(0);
    };

    const tabs = Array.from(document.querySelectorAll('[data-aan-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-aan-panel]'));
    const line = document.querySelector('#nv-aan-page .nv-tabs__line');
    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initAct = document.querySelector('#nv-aan-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));

    tabs.forEach((t) => t.addEventListener('click', () => {
        const target = t.dataset.aanTab;
        tabs.forEach((x) => {
            const on = x === t;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.aanPanel !== target; });
        try {
            const u = new URL(window.location.href);
            if (target === 'sales') u.searchParams.delete('tab');
            else u.searchParams.set('tab', target);
            window.history.replaceState({}, '', u.toString());
        } catch (err) {}
    }));

    // Sales trajectory area chart
    const svg = document.getElementById('nv-aan-svg');
    const yEl = document.getElementById('nv-aan-y');
    const xEl = document.getElementById('nv-aan-x');
    const tip = document.getElementById('nv-aan-tip');
    const chartWrap = document.getElementById('nv-aan-chart');
    if (svg) {
        const W = 720, H = 240, padT = 16, padB = 8;
        const maxV = Math.max(...yearData.map((m) => m.sales)) * 1.12;
        yEl.innerHTML = [1, 0.75, 0.5, 0.25, 0].map((t) => `<span>${fmtShort(maxV * t)}</span>`).join('');
        xEl.innerHTML = yearData.map((m) => `<span>${m.m}</span>`).join('');
        const pts = yearData.map((m, i) => [(i / (yearData.length - 1)) * W, padT + (1 - m.sales / maxV) * (H - padT - padB)]);
        let d = `M${pts[0][0].toFixed(1)},${pts[0][1].toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
            d += ` C${(p1[0] + (p2[0] - p0[0]) / 6).toFixed(1)},${(p1[1] + (p2[1] - p0[1]) / 6).toFixed(1)} ${(p2[0] - (p3[0] - p1[0]) / 6).toFixed(1)},${(p2[1] - (p3[1] - p1[1]) / 6).toFixed(1)} ${p2[0].toFixed(1)},${p2[1].toFixed(1)}`;
        }
        const areaD = `${d} L${W},${H} L0,${H} Z`;
        const grid = [0, 0.25, 0.5, 0.75, 1].map((t) => `<line x1="0" y1="${padT + t * (H - padT - padB)}" x2="${W}" y2="${padT + t * (H - padT - padB)}" stroke="rgba(148,163,184,0.22)" stroke-width="1"/>`).join('');
        const hits = pts.map((p, i) => `<circle cx="${p[0]}" cy="${p[1]}" r="4.5" fill="${yearData[i].forecast ? '#2B5BFF' : '#FF8A00'}" stroke="#fff" stroke-width="2"/><rect x="${Math.max(0, p[0] - 30)}" y="0" width="60" height="${H}" fill="transparent" data-ai="${i}" style="cursor:pointer"/>`).join('');
        svg.innerHTML = `<defs><linearGradient id="nvAanGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2B5BFF" stop-opacity="0.22"/><stop offset="100%" stop-color="#2B5BFF" stop-opacity="0"/></linearGradient></defs>${grid}<path d="${areaD}" fill="url(#nvAanGrad)"/><path d="${d}" fill="none" stroke="#2B5BFF" stroke-width="2.6"/>${hits}`;
        svg.querySelectorAll('[data-ai]').forEach((h) => {
            h.addEventListener('mouseenter', () => {
                const i = parseInt(h.dataset.ai, 10), m = yearData[i], p = pts[i];
                tip.hidden = false;
                tip.style.left = (58 + (p[0] / W) * (chartWrap.clientWidth - 58)) + 'px';
                tip.style.top = (10 + (p[1] / H) * 240) + 'px';
                tip.innerHTML = `<small>${m.m} 2026${m.forecast ? ' (Forecast)' : ''}</small><br><b>${fmtLocal(m.sales)}</b><br><small>Comm: ${fmtLocal(m.comm)}</small>`;
            });
            h.addEventListener('mouseleave', () => { tip.hidden = true; });
        });
    }

    function downloadCsv(filename, rows) {
        const csv = rows.map((r) => r.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = filename; a.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function downloadPrintableReport(reportName) {
        const closed = yearData.filter((m) => !m.forecast);
        const sumSales = closed.reduce((acc, m) => acc + Number(m.sales || 0), 0);
        const sumComm = closed.reduce((acc, m) => acc + Number(m.comm || 0), 0);
        const sumOrders = closed.reduce((acc, m) => acc + Number(m.orders || 0), 0);
        const generatedAt = new Date().toISOString().slice(0, 10);

        const branchRowsHtml = branchData.map((b) => `<tr><td>${escHtml(b.name)}</td><td>${escHtml(b.manager)}</td><td style="text-align:right">${Number(b.orders || 0).toLocaleString()}</td><td style="text-align:right">${escHtml(fmtLocal(b.sales_30d))}</td><td style="text-align:right">${escHtml(fmtLocal(b.float_usd))}</td></tr>`).join('');
        const productRowsHtml = productData.map((p) => `<tr><td>${escHtml(p.name)}</td><td>${escHtml(p.cat)}</td><td style="text-align:right">${Number(p.orders || 0).toLocaleString()}</td><td style="text-align:right">${escHtml(fmtLocal(p.rev_ytd))}</td><td style="text-align:right">${Number(p.comm_rate || 0).toFixed(1)}%</td><td style="text-align:right">${escHtml(fmtLocal(p.margin_usd))}</td></tr>`).join('');
        const slaRowsHtml = slaData.map((s) => `<tr><td>${escHtml(s.label)}</td><td style="text-align:right">${Number(s.pct || 0).toFixed(1)}%</td></tr>`).join('');

        const html = `<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>${escHtml(reportName)} - ${escHtml(agentBiz)}</title>
<style>
body{font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#0f172a;margin:32px;line-height:1.45}
h1{margin:0 0 4px;font-size:22px}
.meta{color:#475569;font-size:13px;margin-bottom:20px}
.kpis{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px}
.kpi{border:1px solid #cbd5e1;border-radius:10px;padding:12px 14px}
.kpi small{color:#64748b;display:block;font-size:12px}
.kpi b{font-size:18px}
h2{font-size:15px;margin:20px 0 8px;border-bottom:1px solid #e2e8f0;padding-bottom:4px}
table{width:100%;border-collapse:collapse;font-size:13px;margin-bottom:12px}
th,td{padding:8px 10px;border-bottom:1px solid #e2e8f0;text-align:left}
th{background:#f8fafc;font-weight:600}
.print-btn{margin-bottom:16px;padding:8px 14px;border:1px solid #cbd5e1;background:#fff;border-radius:8px;cursor:pointer;font-weight:600}
@media print{.print-btn{display:none}body{margin:12px}}
</style></head><body>
<button class="print-btn" onclick="window.print()">Print / Save as PDF</button>
<h1>${escHtml(reportName)}</h1>
<div class="meta">${escHtml(agentBiz)} (${escHtml(agentName)}) | Generated ${escHtml(generatedAt)} | Display currency: ${escHtml(activeCur)}</div>
<div class="kpis">
  <div class="kpi"><small>YTD Sales (Jan-Nov)</small><b>${escHtml(fmtLocal(sumSales))}</b></div>
  <div class="kpi"><small>Completed Orders</small><b>${sumOrders.toLocaleString()}</b></div>
  <div class="kpi"><small>Commission Earned</small><b>${escHtml(fmtLocal(sumComm))}</b></div>
</div>
<h2>Branch Performance (30 Days)</h2>
<table><thead><tr><th>Branch</th><th>Manager</th><th style="text-align:right">Orders</th><th style="text-align:right">Sales (30d)</th><th style="text-align:right">Float</th></tr></thead><tbody>${branchRowsHtml}</tbody></table>
<h2>Top Products (YTD)</h2>
<table><thead><tr><th>Product</th><th>Category</th><th style="text-align:right">Orders</th><th style="text-align:right">Volume</th><th style="text-align:right">Rate</th><th style="text-align:right">Earned</th></tr></thead><tbody>${productRowsHtml}</tbody></table>
<h2>Fulfilment SLA Health</h2>
<table><thead><tr><th>Status</th><th style="text-align:right">Share</th></tr></thead><tbody>${slaRowsHtml}</tbody></table>
</body></html>`;

        const slug = reportName.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') || 'report';
        const blob = new Blob([html], { type: 'text/html;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `${slug}-printable-report.html`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    function dispatchAnalyticsExport(payload) {
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('analytics.export', payload).catch(() => {});
        }
    }

    const csvBtn = document.getElementById('nv-aan-csv-btn');
    if (csvBtn) {
        csvBtn.addEventListener('click', () => {
            const rows = [['Month', 'Orders', 'Sales (USD)', 'Float Cost (USD)', 'Commission (USD)', 'Type']];
            yearData.forEach((m) => rows.push([m.m + ' 2026', m.orders, m.sales, m.cost, m.comm, m.forecast ? 'Forecast' : 'Closed']));
            downloadCsv('agent-sales-2026.csv', rows);
            dispatchAnalyticsExport({ report: '2026 sales trajectory', format: 'CSV', rows: yearData.length, currency: activeCur });
            if (typeof window.nvToast === 'function') window.nvToast('Downloaded agent-sales-2026.csv');
        });
    }

    // Export centre filter & download
    const rRows = Array.from(document.querySelectorAll('#nv-aan-rtable tbody tr'));
    const rQ = document.getElementById('nv-aan-rq');
    let rFmt = 'all';
    function filterReports() {
        const q = String((rQ && rQ.value) || '').trim().toLowerCase();
        rRows.forEach((tr) => {
            const okF = rFmt === 'all' || tr.dataset.fmt === rFmt;
            const okQ = !q || (tr.dataset.q || '').includes(q);
            tr.style.display = (okF && okQ) ? '' : 'none';
        });
    }
    document.querySelectorAll('[data-aan-fmt]').forEach((b) => {
        b.addEventListener('click', () => {
            rFmt = b.dataset.aanFmt;
            document.querySelectorAll('[data-aan-fmt]').forEach((x) => x.classList.toggle('is-active', x === b));
            filterReports();
        });
    });
    if (rQ) rQ.addEventListener('input', filterReports);

    document.querySelectorAll('[data-aan-dl]').forEach((b) => {
        b.addEventListener('click', () => {
            const name = b.dataset.aanDl;
            const fmt = b.dataset.aanDlfmt;
            if (fmt === 'CSV') {
                const rows = [['Report', 'Agent', 'Display Currency', 'Month', 'Orders', 'Sales (USD)', 'Commission (USD)']];
                yearData.filter((m) => !m.forecast).forEach((m) => {
                    rows.push([name, agentName, activeCur, m.m + ' 2026', m.orders, m.sales, m.comm]);
                });
                downloadCsv(name.toLowerCase().replace(/[^a-z0-9]+/g, '-') + '.csv', rows);
                if (typeof window.nvToast === 'function') window.nvToast(`Downloaded ${name} (CSV).`);
            } else {
                downloadPrintableReport(name);
                if (typeof window.nvToast === 'function') window.nvToast(`Downloaded printable ${name} report (open to Print / Save as PDF).`);
            }
            dispatchAnalyticsExport({ report: name, format: fmt, currency: activeCur });
        });
    });
})();
</script>
