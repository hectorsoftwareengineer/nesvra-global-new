<?php

declare(strict_types=1);
/**
 * Agent Overview (app/agent/pages/overview.php)
 * - Row 1: Compact multi-currency wallet-balance.php + 3 companion KPI cards
 * - Row 2: 8 Quick Sell & Agent action tiles
 * - Row 3: Smooth cubic-Bezier Sales Performance area chart (Week / Month toggle) + Product Mix donut
 * - Row 4: Recent sales table with real brand badges and global Receipt viewer
 */

$a = $nvAgentProfile;
$recentSales = array_slice($nvAgentSales, 0, 7);
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);

$kpiCards = [
    [
        'label' => 'Sales today',
        'value' => nv_fmt_local((float) $a['sales_today_usd']),
        'sub'   => '+12.4% vs yesterday · ' . (int) $a['orders_today'] . ' sales',
        'spark' => '2,20 14,16 26,18 38,12 50,9 62,6 72,8',
        'href'  => 'index.php?page=sales',
        'svg'   => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    ],
    [
        'label' => 'Commission (Nov)',
        'value' => nv_fmt_local((float) $a['comm_month_usd']),
        'sub'   => '+8.1% · ' . nv_fmt_local((float) $a['comm_avail_usd']) . ' withdrawable',
        'spark' => '2,21 14,18 26,15 38,13 50,10 62,7 72,4',
        'href'  => 'index.php?page=commissions',
        'svg'   => '<line x1="19" y1="5" x2="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
    ],
    [
        'label' => 'Pending & alerts',
        'value' => (int) $a['pending_sales'] . ' sales',
        'sub'   => (int) $a['pending_approvals'] . ' branch float approvals waiting',
        'spark' => '2,12 14,14 26,11 38,13 50,10 62,11 72,9',
        'href'  => 'index.php?page=notifications',
        'svg'   => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/>',
    ],
];

$quickActions = [
    ['sell&mode=airtime',    'Sell airtime',  'Fast recharge',    'qa-orange',  '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>'],
    ['sell&mode=data',       'Sell data',     'Bundles & SME',    'qa-sky',     '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>'],
    ['catalogue',            'Gift card',     'Visual catalogue', 'qa-coral',   '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5" rx="1"/><line x1="12" y1="22" x2="12" y2="7"/>'],
    ['sell&mode=bills',      'Pay bill',      'Power & cable TV', 'qa-amber',   '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="13" y2="12"/>'],
    ['float&tab=topup',      'Top up float',  'Add selling fund', 'qa-emerald', '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>'],
    ['bulk',                 'Bulk upload',   'CSV & batches',    'qa-violet',  '<rect x="3" y="4" width="18" height="4" rx="1"/><rect x="3" y="10" width="18" height="4" rx="1"/><rect x="3" y="16" width="18" height="4" rx="1"/>'],
    ['float&tab=allocations','Allocate float','To branches',      'qa-teal',    '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>'],
    ['payouts&tab=new',      'Request payout','Withdraw earned',  'qa-indigo',  '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>'],
];

$monthLast4 = [
    ['l' => 'Week 1', 'v' => 6200],
    ['l' => 'Week 2', 'v' => 7100],
    ['l' => 'Week 3', 'v' => 6900],
    ['l' => 'Week 4', 'v' => 7954],
];

$statusCls = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};

$mixTotalUsd = array_sum(array_column($nvAgentProductMix, 'usd'));
?>

<style>
.nv-ov .nv-figs {
    grid-template-columns: minmax(0, 1.42fr) repeat(3, minmax(0, 1fr));
    align-items: stretch;
}
@media (max-width: 1160px) { .nv-ov .nv-figs { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-ov .nv-figs { grid-template-columns: minmax(0, 1fr); } }
.nv-ov .nv-figs > .wb { height: 100%; }
.nv-ov .nv-figs .nv-fig {
    height: 100%;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.nv-ov-qa-full .nv-qa-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}
@media (max-width: 1120px) { .nv-ov-qa-full .nv-qa-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 760px) {
    .nv-ov-qa-full .nv-qa-row { display: flex; overflow-x: auto; padding-bottom: 4px; }
    .nv-ov-qa-full .nv-qa { flex: 0 0 156px; }
}
.nv-aov-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
    gap: var(--nv-gap);
    align-items: stretch;
}
@media (max-width: 1040px) { .nv-aov-grid { grid-template-columns: minmax(0, 1fr); } }

/* Segmented period pill */
.nv-aov-seg {
    display: inline-flex;
    padding: 3px;
    border-radius: 10px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    gap: 2px;
}
.nv-aov-seg button {
    height: 28px;
    padding: 0 12px;
    border: 0;
    border-radius: 7px;
    background: transparent;
    color: var(--nv-muted);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}
.nv-aov-seg button.is-active {
    background: var(--nv-card);
    color: var(--nv-ink);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
}

/* Smooth area chart */
.nv-aov-chart {
    position: relative;
    margin-top: 12px;
    padding: 8px 0 26px 56px;
    user-select: none;
}
.nv-aov-y {
    position: absolute;
    left: 0;
    top: 6px;
    bottom: 26px;
    width: 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    text-align: right;
    font-size: 11px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-aov-svg {
    width: 100%;
    height: 220px;
    display: block;
    overflow: visible;
}
.nv-aov-x {
    display: flex;
    justify-content: space-between;
    margin-top: 6px;
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-aov-tip {
    position: absolute;
    pointer-events: none;
    background: #151515;
    color: #fff;
    padding: 8px 11px;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.4;
    box-shadow: 0 10px 26px -10px rgba(0, 0, 0, 0.5);
    transform: translate(-50%, -115%);
    white-space: nowrap;
    z-index: 6;
}
.nv-aov-tip[hidden] { display: none; }
.nv-aov-tip b { display: block; font-size: 13px; }
.nv-aov-tip small { color: rgba(255, 255, 255, 0.72); font-size: 11px; }

/* Donut card */
.nv-aov-donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    margin-top: 6px;
}
.nv-aov-donut {
    position: relative;
    width: 196px;
    height: 196px;
}
.nv-aov-donut svg { width: 100%; height: 100%; transform: rotate(-90deg); }
.nv-aov-donut circle[data-dseg] {
    cursor: pointer;
    transition: opacity .15s ease, stroke-width .15s ease;
}
.nv-aov-donut circle[data-dseg]:hover { opacity: 0.88; }
.nv-aov-dcenter {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    pointer-events: none;
}
.nv-aov-dcenter small { font-size: 11.5px; color: var(--nv-muted); }
.nv-aov-dcenter b { font-size: 19px; font-weight: 700; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-aov-legend {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.nv-aov-legrow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
}
.nv-aov-legrow span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--nv-ink);
}
.nv-aov-legrow i {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex: 0 0 auto;
}
</style>

<div class="nv-ov" id="nv-aov-page">
    <!-- Row 1: Compact Multi-Currency Float Wallet + 3 KPIs -->
    <section class="nv-figs" aria-label="Agent float wallet and key metrics">
        <?php
        $wbWallets    = $nvAgentWallets;
        $wbDefaultCur = 'USD';
        $wbMode       = 'compact';
        $wbFill       = true;
        $wbWalletHref = 'index.php?page=float';
        require dirname(__DIR__, 2) . '/dashboard/partials/wallet-balance.php';
        ?>

        <?php foreach ($kpiCards as $w): ?>
            <a href="<?= htmlspecialchars($w['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-fig">
                <div class="nv-fig__top">
                    <span class="nv-fig__label"><?= htmlspecialchars($w['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="nv-fig__ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $w['svg'] ?></svg>
                    </span>
                </div>
                <b class="nv-fig__value"><?= htmlspecialchars($w['value'], ENT_QUOTES, 'UTF-8') ?></b>
                <div class="nv-fig__foot">
                    <span class="nv-fig__sub"><?= htmlspecialchars($w['sub'], ENT_QUOTES, 'UTF-8') ?></span>
                    <svg class="nv-fig__spark" viewBox="0 0 74 26" fill="none" aria-hidden="true">
                        <polyline points="<?= $w['spark'] ?>" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </a>
        <?php endforeach; ?>
    </section>

    <!-- Row 2: Quick Sell & Actions -->
    <section class="nv-qa-sec nv-ov-qa-full" aria-label="Quick sell actions">
        <div class="nv-qa-head">
            <h2>Quick sell &amp; actions</h2>
            <span class="nv-qa-hint" aria-hidden="true">
                Serve walk-in customers faster
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
        </div>
        <div class="nv-qa-scroller">
            <div class="nv-qa-row">
                <?php foreach ($quickActions as [$slug, $label, $sub, $tone, $svg]): ?>
                    <a href="index.php?page=<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>" class="nv-qa <?= htmlspecialchars($tone, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="nv-qa__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><?= $svg ?></svg>
                        </span>
                        <span class="nv-qa__copy">
                            <b><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars($sub, ENT_QUOTES, 'UTF-8') ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Row 3: Sales Performance Smooth Area Chart + Product Mix Donut -->
    <section class="nv-aov-grid">
        <article class="nv-card">
            <div class="nv-chead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Sales performance</h2>
                    <small class="nv-muted" id="nv-aov-sub">This week vs last week across all 4 branches</small>
                </div>
                <div class="nv-aov-seg" role="tablist" aria-label="Sales chart period">
                    <button type="button" class="is-active" data-aov-period="week" role="tab" aria-selected="true">Week</button>
                    <button type="button" data-aov-period="month" role="tab" aria-selected="false">Month</button>
                </div>
            </div>

            <div class="nv-aov-chart" id="nv-aov-chart">
                <div class="nv-aov-y" id="nv-aov-y"></div>
                <svg class="nv-aov-svg" id="nv-aov-svg" viewBox="0 0 600 220" preserveAspectRatio="none" aria-label="Agent sales trend"></svg>
                <div class="nv-aov-x" id="nv-aov-x"></div>
                <div class="nv-aov-tip" id="nv-aov-tip" hidden></div>
            </div>
        </article>

        <article class="nv-card">
            <div class="nv-chead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Sales by product</h2>
                    <small class="nv-muted">Share of November sales</small>
                </div>
                <a href="index.php?page=analytics&amp;tab=products" class="nv-link-pill">Report</a>
            </div>

            <div class="nv-aov-donut-wrap">
                <div class="nv-aov-donut">
                    <svg viewBox="0 0 200 200" aria-label="Sales share by product">
                        <?php
                        $offset = 0.0;
                        foreach ($nvAgentProductMix as $seg):
                            $pct = (float) $seg['pct'];
                        ?>
                            <circle
                                cx="100" cy="100" r="76"
                                fill="none"
                                stroke="<?= htmlspecialchars($seg['color'], ENT_QUOTES, 'UTF-8') ?>"
                                stroke-width="26"
                                pathLength="100"
                                stroke-dasharray="<?= max(0.5, $pct - 1.2) ?> <?= 100 - max(0.5, $pct - 1.2) ?>"
                                stroke-dashoffset="<?= -$offset ?>"
                                data-dseg
                                data-dlabel="<?= htmlspecialchars($seg['label'], ENT_QUOTES, 'UTF-8') ?>"
                                data-dval="<?= htmlspecialchars(nv_fmt_local((float) $seg['usd']), ENT_QUOTES, 'UTF-8') ?>"
                                data-dpct="<?= (int) $seg['pct'] ?>%"
                            />
                        <?php
                            $offset += $pct;
                        endforeach;
                        ?>
                    </svg>
                    <div class="nv-aov-dcenter">
                        <small id="nv-aov-dlbl">Total sales</small>
                        <b id="nv-aov-dval"><?= nv_fmt_local((float) $mixTotalUsd) ?></b>
                    </div>
                </div>

                <div class="nv-aov-legend">
                    <?php foreach ($nvAgentProductMix as $seg): ?>
                        <div class="nv-aov-legrow">
                            <span><i style="background:<?= htmlspecialchars($seg['color'], ENT_QUOTES, 'UTF-8') ?>"></i><?= htmlspecialchars($seg['label'], ENT_QUOTES, 'UTF-8') ?></span>
                            <strong><?= (int) $seg['pct'] ?>% <small class="nv-muted" style="font-weight:500"><?= nv_fmt_local((float) $seg['usd']) ?></small></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </article>
    </section>

    <!-- Row 4: Recent Sales Table -->
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Recent sales</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Latest counter, portal, and branch sales with commission earned.</p>
            </div>
            <a href="index.php?page=sales" class="nv-link-pill">View all sales</a>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th>Sale &amp; product</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th class="is-num">Value</th>
                        <th class="is-num">Commission</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentSales as $s):
                        $valStr = nv_fmt_local((float) $s['usd']);
                        $comStr = nv_fmt_local((float) $s['comm']);
                    ?>
                        <tr>
                            <td data-label="Sale">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($s['brand'], 34) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($s['item'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($s['id'] . ' · ' . $s['date'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Customer">
                                <strong><?= htmlspecialchars($s['customer'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($s['recipient'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Branch"><span class="nv-muted"><?= htmlspecialchars($s['branch'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Value" class="is-num"><strong><?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+<?= htmlspecialchars($comStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($s['status']) ?>"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <button type="button"
                                    class="nv-rcp-btn"
                                    data-rcp-open
                                    data-rcp-id="<?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-ref="<?= htmlspecialchars($s['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-date="<?= htmlspecialchars($s['date'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-item="<?= htmlspecialchars($s['item'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-method="<?= htmlspecialchars($s['branch'] . ' · Float wallet', ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-total="<?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-billed="<?= htmlspecialchars($s['customer'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                    View receipt
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="nv-footnote">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span><strong>Agent float portfolio: <?= nv_fmt_local($nvAgentTotalUsd) ?> <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> equiv.</strong> Low-float alert triggers below <?= nv_fmt_local((float) $a['low_float_threshold']) ?>.</span>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>;
    const curSym  = <?= json_encode($curSym) ?>;
    const curDec  = <?= json_encode($curDec) ?>;
    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const fmtShort = (usd) => {
        const v = Number(usd || 0) * curRate;
        if (v >= 1000000) return curSym + (v / 1000000).toFixed(1) + 'm';
        if (v >= 1000) return curSym + (v / 1000).toFixed(1) + 'k';
        return curSym + v.toFixed(0);
    };

    const weekData = <?= json_encode($nvAgentWeekSeries, JSON_HEX_TAG) ?>;
    const monthData = <?= json_encode($monthLast4, JSON_HEX_TAG) ?>;
    const svg = document.getElementById('nv-aov-svg');
    const yEl = document.getElementById('nv-aov-y');
    const xEl = document.getElementById('nv-aov-x');
    const tip = document.getElementById('nv-aov-tip');
    const sub = document.getElementById('nv-aov-sub');
    const chartWrap = document.getElementById('nv-aov-chart');

    function smoothPath(pts) {
        if (!pts.length) return '';
        let d = `M${pts[0][0].toFixed(1)},${pts[0][1].toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i - 1] || pts[i];
            const p1 = pts[i];
            const p2 = pts[i + 1];
            const p3 = pts[i + 2] || p2;
            const c1x = p1[0] + (p2[0] - p0[0]) / 6;
            const c1y = p1[1] + (p2[1] - p0[1]) / 6;
            const c2x = p2[0] - (p3[0] - p1[0]) / 6;
            const c2y = p2[1] - (p3[1] - p1[1]) / 6;
            d += ` C${c1x.toFixed(1)},${c1y.toFixed(1)} ${c2x.toFixed(1)},${c2y.toFixed(1)} ${p2[0].toFixed(1)},${p2[1].toFixed(1)}`;
        }
        return d;
    }

    function renderChart(mode) {
        const W = 600, H = 220, padT = 14, padB = 8;
        const labels = mode === 'week' ? weekData.labels : monthData.map((m) => m.l);
        const vals = mode === 'week' ? weekData.this : monthData.map((m) => m.v);
        const comp = mode === 'week' ? weekData.last : null;
        const maxVal = Math.max(...vals, ...(comp || [0])) * 1.12;
        sub.textContent = mode === 'week' ? 'This week vs last week across all 4 branches' : 'Weekly totals for November 2026';

        yEl.innerHTML = [1, 0.75, 0.5, 0.25, 0].map((t) => `<span>${fmtShort(maxVal * t)}</span>`).join('');
        xEl.innerHTML = labels.map((l) => `<span>${l}</span>`).join('');

        const n = vals.length;
        const toPt = (v, i) => [n < 2 ? W / 2 : (i / (n - 1)) * W, padT + (1 - v / maxVal) * (H - padT - padB)];
        const pts = vals.map(toPt);
        const lineD = smoothPath(pts);
        const areaD = `${lineD} L${pts[n - 1][0].toFixed(1)},${H} L${pts[0][0].toFixed(1)},${H} Z`;

        let compSvg = '';
        if (comp) {
            const cPts = comp.map(toPt);
            compSvg = `<path d="${smoothPath(cPts)}" fill="none" stroke="#94A3B8" stroke-width="2" stroke-dasharray="5 5" />`;
        }

        const gridSvg = [0, 0.25, 0.5, 0.75, 1].map((t) => {
            const y = padT + t * (H - padT - padB);
            return `<line x1="0" y1="${y}" x2="${W}" y2="${y}" stroke="rgba(148,163,184,0.22)" stroke-width="1"/>`;
        }).join('');

        const dotsSvg = pts.map((p, i) => `
            <circle cx="${p[0]}" cy="${p[1]}" r="5" fill="#FF8A00" stroke="#fff" stroke-width="2"/>
            <rect x="${Math.max(0, p[0] - W / (n * 2))}" y="0" width="${W / n}" height="${H}" fill="transparent" data-hidx="${i}" style="cursor:pointer"/>
        `).join('');

        svg.innerHTML = `
            <defs>
                <linearGradient id="nvAovGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#FF8A00" stop-opacity="0.28"/>
                    <stop offset="100%" stop-color="#FF8A00" stop-opacity="0"/>
                </linearGradient>
            </defs>
            ${gridSvg}
            <path d="${areaD}" fill="url(#nvAovGrad)"/>
            ${compSvg}
            <path d="${lineD}" fill="none" stroke="#FF8A00" stroke-width="2.8" stroke-linecap="round"/>
            ${dotsSvg}
        `;

        svg.querySelectorAll('[data-hidx]').forEach((hit) => {
            hit.addEventListener('mouseenter', () => {
                const i = parseInt(hit.dataset.hidx, 10);
                const p = pts[i];
                tip.hidden = false;
                tip.style.left = (56 + (p[0] / W) * (chartWrap.clientWidth - 56)) + 'px';
                tip.style.top = (8 + (p[1] / H) * 220) + 'px';
                const extra = comp ? `<br><small>Last week: ${fmtLocal(comp[i])}</small>` : '';
                tip.innerHTML = `<small>${labels[i]}</small><b>${fmtLocal(vals[i])}</b>${extra}`;
            });
            hit.addEventListener('mouseleave', () => { tip.hidden = true; });
        });
    }

    document.querySelectorAll('[data-aov-period]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-aov-period]').forEach((b) => {
                const on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            renderChart(btn.dataset.aovPeriod);
        });
    });
    renderChart('week');

    // Donut interactive center readout
    const dLbl = document.getElementById('nv-aov-dlbl');
    const dVal = document.getElementById('nv-aov-dval');
    const defVal = <?= json_encode(nv_fmt_local((float) $mixTotalUsd), JSON_HEX_TAG) ?>;
    document.querySelectorAll('[data-dseg]').forEach((seg) => {
        seg.addEventListener('mouseenter', () => {
            dLbl.textContent = `${seg.dataset.dlabel} (${seg.dataset.dpct})`;
            dVal.textContent = seg.dataset.dval;
        });
        seg.addEventListener('mouseleave', () => {
            dLbl.textContent = 'Total sales';
            dVal.textContent = defVal;
        });
    });
})();
</script>
