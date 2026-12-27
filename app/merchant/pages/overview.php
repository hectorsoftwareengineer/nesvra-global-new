<?php

declare(strict_types=1);
/**
 * Merchant Business Overview (app/merchant/pages/overview.php)
 * 4-card top KPI row (with compact multi-currency wallet), full-width Quick Actions,
 * Sales & margin trend chart + API/KYB/Settlement rail, and full-width Recent Orders table.
 */

$m = $nvMerchantProfile;
$recentOrders = array_slice($nvMerchantOrders, 0, 6);

$kpiCards = [
    [
        'label' => 'Gross sales (30d)',
        'value' => nv_fmt_local((float) $m['gross_sales_30d']),
        'sub'   => '+6.4% vs October',
        'spark' => '2,20 14,17 26,15 38,12 50,9 62,7 72,4',
        'href'  => 'index.php?page=analytics',
        'svg'   => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    ],
    [
        'label' => 'Orders & net margin',
        'value' => number_format((int) $m['orders_30d']),
        'sub'   => nv_fmt_local((float) $m['margin_30d']) . ' net margin (7.1%)',
        'spark' => '2,18 14,16 26,14 38,13 50,10 62,8 72,5',
        'href'  => 'index.php?page=orders',
        'svg'   => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
    ],
    [
        'label' => 'Fulfilment success',
        'value' => number_format((float) $m['fulfilment_pct'], 1) . '%',
        'sub'   => (int) $m['pending_orders'] . ' pending · 0 unknown',
        'spark' => '2,10 14,11 26,9 38,8 50,9 62,7 72,6',
        'href'  => 'index.php?page=orders&status=pending',
        'svg'   => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
    ],
];

$quickActions = [
    ['catalogue',     'Catalogue',    'Wholesale SKUs',  'qa-orange',  '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/>'],
    ['bulk-orders',   'Bulk order',   'CSV & batches',   'qa-sky',     '<rect x="3" y="4" width="18" height="4" rx="1"/><rect x="3" y="10" width="18" height="4" rx="1"/><rect x="3" y="16" width="18" height="4" rx="1"/>'],
    ['invoices',      'Invoice',      'Bill customers',  'qa-coral',   '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>'],
    ['payment-links', 'Pay link',     'Share & collect', 'qa-violet',  '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>'],
    ['payouts',       'New payout',   'Bank & MoMo',     'qa-amber',   '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>'],
    ['developers',    'API & keys',   'Live & sandbox',  'qa-teal',    '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>'],
    ['webhooks',      'Webhooks',     '99.2% success',   'qa-emerald', '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>'],
    ['settlements',   'Settlements',  'Next: ' . nv_fmt_local((float) $m['next_settle_usd']),    'qa-indigo',  '<path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M6 10v8"/><path d="M18 10v8"/>'],
];

$maxSales = 52000;
$statusCls = static fn(string $st): string => match ($st) {
    'Completed'  => 'is-good',
    'Pending', 'Processing' => 'is-warn',
    default      => 'is-bad',
};
?>

<style>
.nv-ov .nv-figs {
    grid-template-columns: minmax(0, 1.42fr) repeat(3, minmax(0, 1fr));
    align-items: stretch;
}
@media (max-width: 1160px) {
    .nv-ov .nv-figs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
    .nv-ov .nv-figs { grid-template-columns: minmax(0, 1fr); }
}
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
@media (max-width: 1120px) {
    .nv-ov-qa-full .nv-qa-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 760px) {
    .nv-ov-qa-full .nv-qa-row { display: flex; overflow-x: auto; padding-bottom: 4px; }
    .nv-ov-qa-full .nv-qa { flex: 0 0 156px; }
}
.nv-ov-chart-card {
    display: flex;
    flex-direction: column;
    height: 100%;
}
.nv-ov-chart-card .nv-chart {
    flex: 1;
    min-height: 230px;
}
</style>

<div class="nv-ov">

    <!-- Row 1: 4 Equal-Height KPI Cards (Multi-Currency Business Wallet + 3 Merchant KPIs) -->
    <section class="nv-figs" aria-label="Business wallet and key performance metrics">
        <?php
        $wbWallets    = $nvMerchantWallets;
        $wbDefaultCur = $nvMerchantDefaultWallet;
        $wbMode       = 'compact';
        $wbFill       = true;
        $wbWalletHref = 'index.php?page=balances';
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

    <!-- Row 2: Full-Width Merchant Quick Actions -->
    <section class="nv-qa-sec nv-ov-qa-full" aria-label="Quick actions">
        <div class="nv-qa-head">
            <h2>Quick actions</h2>
            <span class="nv-qa-hint" aria-hidden="true">
                Swipe for more
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </span>
        </div>
        <div class="nv-qa-scroller">
            <div class="nv-qa-row">
                <?php foreach ($quickActions as [$slug, $label, $sub, $tone, $svg]): ?>
                    <a href="index.php?page=<?= urlencode($slug) ?>" class="nv-qa <?= htmlspecialchars($tone, ENT_QUOTES, 'UTF-8') ?>">
                        <span class="nv-qa__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $svg ?></svg>
                        </span>
                        <span class="nv-qa__copy">
                            <b><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></b>
                            <small><?= htmlspecialchars($sub, ENT_QUOTES, 'UTF-8') ?></small>
                        </span>
                        <svg class="nv-qa__arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Row 3: Sales & Margin Trend Chart + API / KYB / Settlement Rail -->
    <div class="nv-ov-grid" style="align-items:stretch">
        <div class="nv-ov-main" style="display:flex;flex-direction:column">
            <section class="nv-card nv-ov-chart-card">
                <div class="nv-chead">
                    <div>
                        <h2>Sales &amp; margin</h2>
                        <small>Monthly wholesale &amp; collection volume (USD equiv.)</small>
                    </div>
                    <div class="nv-legend">
                        <span><i style="background:var(--nv-brand-blue)"></i>Gross sales</span>
                        <span><i style="background:var(--nv-brand-orange)"></i>Net margin</span>
                    </div>
                </div>

                <div class="nv-chart" role="img" aria-label="Monthly sales and margin bar chart from June to November">
                    <?php foreach ($nvMerchantMonthly as $mo):
                        $hSales = round(($mo['sales'] / $maxSales) * 100, 1);
                        $hMargin = max(6, round(($mo['margin'] / $maxSales) * 100, 1));
                    ?>
                        <div class="nv-chart__col" title="<?= $mo['m'] ?>: Sales <?= nv_fmt_local((float) $mo['sales']) ?>, Margin <?= nv_fmt_local((float) $mo['margin']) ?>">
                            <div class="nv-chart__stack">
                                <span class="nv-chart__seg" style="height:<?= $hSales ?>%;background:var(--nv-brand-blue)"></span>
                                <span class="nv-chart__seg" style="height:<?= $hMargin ?>%;background:var(--nv-brand-orange)"></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="nv-chart__labels">
                    <?php foreach ($nvMerchantMonthly as $mo): ?>
                        <div>
                            <span class="nv-chart__total"><?= nv_fmt_local((float) $mo['sales']) ?></span>
                            <?= htmlspecialchars($mo['m'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <aside class="nv-ov-rail" aria-label="Merchant integration and settlement rail">
            <!-- Business KYB & Environment Card -->
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:12px">
                    <h2>Business status</h2>
                    <span class="nv-pill is-good"><?= htmlspecialchars($m['kyb_status'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="nv-verif" style="margin-bottom:12px">
                    <span class="nv-verif__ico" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div class="nv-verif__copy">
                        <b><?= htmlspecialchars($m['legal'], ENT_QUOTES, 'UTF-8') ?></b>
                        <small><?= htmlspecialchars($m['reg_no'], ENT_QUOTES, 'UTF-8') ?> &middot; Production active</small>
                    </div>
                </div>
                <a href="index.php?page=business&amp;tab=kyb" class="nv-link-pill" style="width:100%;justify-content:center;height:38px">
                    View KYB &amp; documents
                </a>
            </section>

            <!-- Integration & Webhook Health -->
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:10px">
                    <h2>Integration health</h2>
                    <span class="nv-pill is-good">Healthy</span>
                </div>
                <ul class="nv-attn">
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        </span>
                        <span class="nv-attn__text"><?= (int) $m['api_apps'] ?> active API apps</span>
                        <a href="index.php?page=developers" class="nv-attn__go">Open</a>
                    </li>
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        </span>
                        <span class="nv-attn__text">Webhooks <?= number_format((float) $m['webhook_rate'], 1) ?>% delivered</span>
                        <a href="index.php?page=webhooks" class="nv-attn__go">Logs</a>
                    </li>
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
                        </span>
                        <span class="nv-attn__text">Key rotation in <?= (int) $m['key_rotate_days'] ?> days</span>
                        <a href="index.php?page=developers&amp;tab=keys" class="nv-attn__go">Rotate</a>
                    </li>
                </ul>
            </section>

            <!-- Next Settlement Spotlight -->
            <section class="nv-drum">
                <span class="nv-drum__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M3 10h18"/><path d="M5 6l7-3 7 3"/><path d="M6 10v8"/><path d="M18 10v8"/></svg>
                </span>
                <div class="nv-drum__copy">
                    <b>Next settlement: <?= nv_fmt_local((float) $m['next_settle_usd']) ?></b>
                    <small>Cleared &amp; scheduled for payout tomorrow.</small>
                </div>
                <a href="index.php?page=settlements" class="nv-drum__go" aria-label="View settlements">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </section>
        </aside>
    </div>

    <!-- Row 4: Full-Width Recent Merchant Orders -->
    <section class="nv-card nv-card--flush" aria-label="Recent merchant orders">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Recent orders</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Latest fulfilment across Portal, API, and Bulk uploads</small>
            </div>
            <a href="index.php?page=orders" class="nv-link-pill">
                All orders
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" data-nv-auto-pager>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Product</th>
                        <th>Channel</th>
                        <th>Qty</th>
                        <th>Status</th>
                        <th class="is-right">Value &amp; margin</th>
                        <th class="is-right">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o):
                        $valStr = nv_fmt_money((float) $o['value'], $o['cur']);
                        $marStr = nv_fmt_money((float) $o['margin'], $o['cur']);
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $o['id'],
                            'order'      => $o['id'],
                            'ref'        => $o['id'],
                            'item'       => $o['qty'] . 'x ' . $o['product'],
                            'date'       => $o['date'],
                            'method'     => $o['channel'] . ' (' . $o['cur'] . ' Wallet)',
                            'localSub'   => $valStr,
                            'localFee'   => nv_fmt_money(0, $o['cur']),
                            'localTotal' => $valStr,
                            'billedTo'   => $m['legal'],
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr>
                            <td><span class="nv-mono" style="font-weight:600"><?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($o['product'], 34) ?>
                                    <div class="nv-ord-item__meta">
                                        <b><?= htmlspecialchars($o['product'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <small><?= htmlspecialchars($o['date'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="nv-pill is-info"><?= htmlspecialchars($o['channel'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= (int) $o['qty'] ?></td>
                            <td><span class="nv-pill <?= $statusCls($o['status']) ?>"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?></b>
                                <small style="color:var(--nv-good)">+<?= htmlspecialchars($marStr, ENT_QUOTES, 'UTF-8') ?> margin</small>
                            </td>
                            <td class="is-right">
                                <?php if ($o['status'] === 'Completed'): ?>
                                    <button type="button" data-rcp-open="<?= $rcpPayload ?>">View receipt</button>
                                <?php else: ?>
                                    <span style="font-size:12px;color:var(--nv-muted)"><?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <div class="nv-footnote">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span><strong>Merchant multi-currency portfolio: <?= nv_fmt_local($nvMerchantTotalUsd) ?> <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> equiv.</strong> Balances settle per currency from invoices and payment links, while wholesale API orders remain anchored in USD.</span>
    </div>

</div>
