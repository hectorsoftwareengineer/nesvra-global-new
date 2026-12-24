<?php

declare(strict_types=1);
/**
 * Customer Dashboard Overview (app/dashboard/index.php)
 * Multi-currency wallet bento hero using partials/wallet-balance.php alongside KPI cards & Quick Actions.
 */
require __DIR__ . '/partials/layout-start.php';
require_once __DIR__ . '/partials/wallets-data.php';

$nvQuickAlias = [
    'buy-airtime' => 'airtime',
    'buy-data'    => 'mobile-data',
    'add-money'   => 'deposits',
    'two-factor'  => 'security',
];
if (isset($nvQuickAlias[$activeSlug])) {
    $activeSlug = $nvQuickAlias[$activeSlug];
}

if ($activeSlug === 'marketplace') {
    require __DIR__ . '/pages/marketplace.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'notifications') {
    require __DIR__ . '/pages/notifications.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'orders') {
    require __DIR__ . '/pages/orders.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'codes') {
    require __DIR__ . '/pages/codes.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'receipts') {
    require __DIR__ . '/pages/receipts.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'reorder') {
    require __DIR__ . '/pages/reorder.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug === 'wallet') {
    require __DIR__ . '/pages/wallet.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if (in_array($activeSlug, ['deposits', 'send', 'withdraw', 'exchange', 'cards', 'activity', 'limits', 'esims', 'airtime', 'mobile-data', 'saved-numbers', 'bulk-recharge', 'scheduled-recharge', 'giftcards', 'gift-recipients', 'gaming', 'software', 'redemption-help', 'flights', 'hotels', 'bookings', 'passengers', 'pay-bill', 'bill-history', 'saved-billers', 'cart', 'wishlist', 'compare', 'offers', 'rewards', 'referrals', 'tickets', 'new-ticket', 'help-centre', 'feedback', 'account', 'verify', 'security', 'reset-password', 'reset-pin'], true)) {
    require __DIR__ . '/pages/' . $activeSlug . '.php';
    require __DIR__ . '/partials/layout-end.php';
    return;
}

if ($activeSlug !== 'overview'):
?>
<div class="nv-stage-blank">
    <span class="nv-stage-blank__badge">
        <?= htmlspecialchars($activeGroup . ' / ' . $activeLabel, ENT_QUOTES, 'UTF-8') ?>
    </span>
    <h2><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></h2>
    <p>
        This section is ready to wire up next. Use the sidebar dropdowns or <strong>&#8984;K</strong> quick search to navigate back to <strong>Overview</strong>.
    </p>
</div>
<?php
    require __DIR__ . '/partials/layout-end.php';
    return;
endif;

// Multi-currency wallets (core/views/workspace/views/wallet.php) + KPI metrics
$ovWallets     = nv_get_wallets();
$ovTotalUsd    = nv_wallets_usd_total($ovWallets);
$usdSpentNov   = 154.00;
$rewardPts     = 1240;
$rewardUsd     = 12.40;
$isConverted   = ($nvActiveCur !== 'USD');

$kpiCards = [
    [
        'cur'   => $nvActiveCur,
        'label' => 'Spent this month',
        'value' => nv_fmt_local($usdSpentNov),
        'sub'   => ($isConverted ? 'Approx. ' . nv_fmt_usd($usdSpentNov) . ' · ' : '') . '+12% vs October',
        'spark' => '2,18 14,15 26,12 38,14 50,9 62,10 72,5',
        'href'  => 'index.php?page=orders',
        'svg'   => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    ],
    [
        'cur'   => 'LIVE',
        'label' => 'Active orders & eSIMs',
        'value' => '3 items',
        'sub'   => '2 pending orders · 1 eSIM ready',
        'spark' => '2,14 14,16 26,13 38,15 50,12 62,11 72,10',
        'href'  => 'index.php?page=esims',
        'svg'   => '<rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M9 9h6v6H9z"/>',
    ],
    [
        'cur'   => 'PTS',
        'label' => 'Reward points',
        'value' => number_format($rewardPts),
        'sub'   => 'About ' . nv_fmt_local($rewardUsd) . ' to spend',
        'spark' => '2,22 14,19 26,16 38,14 50,11 62,8 72,4',
        'href'  => 'index.php?page=rewards',
        'svg'   => '<circle cx="12" cy="8" r="5"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
    ],
];

$quickActions = [
    ['airtime',     'Airtime',    'Top up fast',   'qa-orange',  '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>'],
    ['mobile-data', 'Data',       'Bundles & SIM', 'qa-sky',     '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>'],
    ['marketplace', 'Gift cards', 'Instant codes', 'qa-coral',   '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5" rx="1"/><line x1="12" y1="22" x2="12" y2="7"/>'],
    ['esims',       'eSIM',       'Travel data',   'qa-violet',  '<rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M9 9h6v6H9z"/>'],
    ['pay-bill',    'Pay bill',   'Power & TV',    'qa-amber',   '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="13" y2="12"/>'],
    ['flights',     'Flights',    'Book trips',    'qa-teal',    '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>'],
    ['deposits',    'Add money',  'Fund wallet',   'qa-emerald', '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>'],
    ['send',        'Send',       'P2P transfer',  'qa-indigo',  '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>'],
];

// Monthly spending stored in USD (from core/views/workspace/overview/app.php)
$months = [
    ['m' => 'Jun', 'gc' => 40, 'rc' => 22, 'es' => 0],
    ['m' => 'Jul', 'gc' => 65, 'rc' => 18, 'es' => 24],
    ['m' => 'Aug', 'gc' => 30, 'rc' => 30, 'es' => 0],
    ['m' => 'Sep', 'gc' => 80, 'rc' => 26, 'es' => 13],
    ['m' => 'Oct', 'gc' => 55, 'rc' => 34, 'es' => 0],
    ['m' => 'Nov', 'gc' => 92, 'rc' => 28, 'es' => 34],
];
$maxTotal = 160;

// Recent orders stored in USD; display auto-converts via nv_fmt_local()
$recentOrders = [
    ['id' => 'ORD-8421', 'item' => 'Apple Gift Card $50', 'service' => 'Gift cards', 'date' => 'Nov 24, 2:14 PM', 'method' => 'USD Wallet', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 50.00],
    ['id' => 'ORD-8418', 'item' => 'MTN 5GB Data Bundle', 'service' => 'Mobile data', 'date' => 'Nov 23, 6:40 PM', 'method' => 'NGN Wallet', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 8.50],
    ['id' => 'ORD-8412', 'item' => 'Europe Travel eSIM · 10GB', 'service' => 'eSIM', 'date' => 'Nov 22, 11:05 AM', 'method' => 'EUR Wallet', 'status' => 'Pending', 'cls' => 'is-warn', 'usd' => 24.00],
    ['id' => 'ORD-8407', 'item' => 'Steam Wallet $25', 'service' => 'Gaming', 'date' => 'Nov 20, 9:32 PM', 'method' => 'USD Wallet', 'status' => 'Completed', 'cls' => 'is-good', 'usd' => 25.00],
    ['id' => 'ORD-8401', 'item' => 'Metro Power Prepaid', 'service' => 'Bills', 'date' => 'Nov 18, 4:19 PM', 'method' => 'NGN Wallet', 'status' => 'Pending', 'cls' => 'is-warn', 'usd' => 30.00],
];
?>

<style>
.nv-ov .nv-figs {
    grid-template-columns: minmax(0, 1.42fr) repeat(3, minmax(0, 1fr));
    align-items: stretch;
}
@media (max-width: 1160px) {
    .nv-ov .nv-figs {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 640px) {
    .nv-ov .nv-figs {
        grid-template-columns: minmax(0, 1fr);
    }
}
.nv-ov .nv-figs > .wb {
    height: 100%;
}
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
    .nv-ov-qa-full .nv-qa-row {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 760px) {
    .nv-ov-qa-full .nv-qa-row {
        display: flex;
        overflow-x: auto;
        padding-bottom: 4px;
    }
    .nv-ov-qa-full .nv-qa {
        flex: 0 0 156px;
    }
}

/* Balance Row 4 chart height beside rail */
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

    <!-- Row 1: 4 Equal-Height KPI Cards (Compact Multi-Currency Wallet + 3 Companion KPIs) -->
    <section class="nv-figs" aria-label="Multi-currency wallet and key metrics">
        <?php
        $wbWallets      = $ovWallets;
        $wbDefaultCur   = 'USD';
        $wbMode         = 'compact';
        $wbFill         = true;
        $wbWalletHref   = 'index.php?page=wallet';
        require __DIR__ . '/partials/wallet-balance.php';
        ?>

        <?php foreach ($kpiCards as $w): ?>
            <a href="<?= htmlspecialchars($w['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-fig">
                <div class="nv-fig__top">
                    <span class="nv-fig__label">
                        <?= htmlspecialchars($w['label'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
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

    <!-- Row 2: Full-Width Quick Actions -->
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

    <!-- Row 3: Promotional / Advertisement Banner Row (Self-contained partial) -->
    <section class="nv-qa-sec" aria-label="Promotions and offers">
        <div class="nv-qa-head">
            <h2>Promotions &amp; offers</h2>
            <a href="index.php?page=offers" class="nv-link-pill" style="height:30px;font-size:12px">
                All offers
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
        </div>
        <?php require __DIR__ . '/partials/promo-banner.php'; ?>
    </section>

    <!-- Row 4: Spending by Month Chart (Left) + Verification / Attention / Referrals Rail (Right) -->
    <div class="nv-ov-grid" style="align-items:stretch">

        <div class="nv-ov-main" style="display:flex;flex-direction:column">
            <section class="nv-card nv-ov-chart-card">
                <div class="nv-chead">
                    <div>
                        <h2>Spending by month</h2>
                        <small>June to November activity in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <div class="nv-legend">
                        <span><i style="background:var(--nv-brand-orange)"></i>Gift cards</span>
                        <span><i style="background:var(--nv-brand-blue)"></i>Recharge</span>
                        <span><i style="background:var(--nv-brand-violet)"></i>eSIM</span>
                    </div>
                </div>

                <div class="nv-chart" role="img" aria-label="Stacked bar chart showing monthly spending from June to November">
                    <?php foreach ($months as $mo):
                        $total = $mo['gc'] + $mo['rc'] + $mo['es'];
                        $hGc = round(($mo['gc'] / $maxTotal) * 100, 1);
                        $hRc = round(($mo['rc'] / $maxTotal) * 100, 1);
                        $hEs = round(($mo['es'] / $maxTotal) * 100, 1);
                    ?>
                        <div class="nv-chart__col" title="<?= $mo['m'] ?>: <?= nv_fmt_local((float) $total) ?> total (Gift cards <?= nv_fmt_local((float) $mo['gc']) ?>, Recharge <?= nv_fmt_local((float) $mo['rc']) ?>, eSIM <?= nv_fmt_local((float) $mo['es']) ?>)">
                            <div class="nv-chart__stack">
                                <?php if ($mo['gc'] > 0): ?><span class="nv-chart__seg" style="height:<?= $hGc ?>%;background:var(--nv-brand-orange)"></span><?php endif; ?>
                                <?php if ($mo['rc'] > 0): ?><span class="nv-chart__seg" style="height:<?= $hRc ?>%;background:var(--nv-brand-blue)"></span><?php endif; ?>
                                <?php if ($mo['es'] > 0): ?><span class="nv-chart__seg" style="height:<?= $hEs ?>%;background:var(--nv-brand-violet)"></span><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="nv-chart__labels">
                    <?php foreach ($months as $mo): $total = $mo['gc'] + $mo['rc'] + $mo['es']; ?>
                        <div>
                            <span class="nv-chart__total"><?= nv_fmt_local((float) $total) ?></span>
                            <?= $mo['m'] ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <!-- Right Stacked Rail: Verification + Needs Attention + Navy Spotlight -->
        <aside class="nv-ov-rail" aria-label="Account status and actions">
            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:12px">
                    <h2>Verification</h2>
                    <span class="nv-pill is-good">Level 1</span>
                </div>
                <div class="nv-verif">
                    <span class="nv-verif__ico" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div class="nv-verif__copy">
                        <b>Identity verified</b>
                        <small>Monthly limit <?= nv_fmt_usd(1000) ?></small>
                    </div>
                </div>
                <div class="nv-meter" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                    <i style="width:50%"></i>
                </div>
                <div class="nv-meter-meta">
                    <span><?= nv_fmt_usd(500) ?> used this month</span>
                    <span>50%</span>
                </div>
                <a href="index.php?page=verify" class="nv-link-pill" style="width:100%;justify-content:center;height:38px">
                    Upgrade to level 2
                </a>
            </section>

            <section class="nv-card">
                <div class="nv-chead" style="margin-bottom:10px">
                    <h2>Needs attention</h2>
                    <span class="nv-pill is-warn">3 items</span>
                </div>
                <ul class="nv-attn">
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                        </span>
                        <span class="nv-attn__text">2 orders are pending</span>
                        <a href="index.php?page=orders&amp;status=pending" class="nv-attn__go">View</a>
                    </li>
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <span class="nv-attn__text">Turn on 2-step verification</span>
                        <a href="index.php?page=security" class="nv-attn__go">Set up</a>
                    </li>
                    <li>
                        <span class="nv-attn__ico" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2.5"/><path d="M9 9h6v6H9z"/></svg>
                        </span>
                        <span class="nv-attn__text">An eSIM is not installed yet</span>
                        <a href="index.php?page=esims" class="nv-attn__go">Install</a>
                    </li>
                </ul>
            </section>

            <section class="nv-drum">
                <span class="nv-drum__ico" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                </span>
                <div class="nv-drum__copy">
                    <b>Invite friends</b>
                    <small>Share your link and both get a reward on their first order.</small>
                </div>
                <a href="index.php?page=referrals" class="nv-drum__go" aria-label="Get referral link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </section>
        </aside>
    </div>

    <!-- Row 5: Full-Width Recent Activity / Orders Table -->
    <section class="nv-card nv-card--flush" aria-label="Recent orders and activity">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Recent activity</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Latest digital codes, recharges, and bill payments across your wallets</small>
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
                        <th>Item</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o):
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $o['id'],
                            'order'      => $o['id'],
                            'ref'        => $o['id'],
                            'item'       => $o['item'],
                            'date'       => $o['date'],
                            'method'     => $o['method'],
                            'localSub'   => nv_fmt_local((float) $o['usd']),
                            'localFee'   => nv_fmt_local(0),
                            'localTotal' => nv_fmt_local((float) $o['usd']),
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr>
                            <td><span class="nv-mono" style="font-weight:600"><?= htmlspecialchars($o['id'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <b><?= htmlspecialchars($o['item'], ENT_QUOTES, 'UTF-8') ?></b>
                                <small><?= htmlspecialchars($o['date'], ENT_QUOTES, 'UTF-8') ?></small>
                            </td>
                            <td><?= htmlspecialchars($o['service'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="nv-pill <?= htmlspecialchars($o['cls'], ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($o['status'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $o['usd']) ?></b>
                                <?php if ($isConverted): ?>
                                    <small><?= nv_fmt_usd((float) $o['usd']) ?> USD</small>
                                <?php endif; ?>
                            </td>
                            <td class="is-right">
                                <button type="button" data-rcp-open="<?= $rcpPayload ?>">View receipt</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Multi-Currency Wallet Disclosure Footnote -->
    <div class="nv-footnote">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span><strong>Multi-currency wallet availability.</strong> Hold balances in USD, NGN, EUR, GBP, GHS, and KES where NESVRA or its licensed partners are authorised in your country. Portfolio total: <strong><?= nv_fmt_usd($ovTotalUsd) ?> USD equiv.</strong> Display prices in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> use the current admin reference rate (1 USD = <?= $nvCurMeta['symbol'] . number_format((float) $nvCurMeta['rate'], (int) $nvCurMeta['decimals']) ?>).</span>
    </div>

</div>

<?php require __DIR__ . '/partials/receipt-modal.php'; ?>

<?php require __DIR__ . '/partials/layout-end.php'; ?>
