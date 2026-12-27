<?php

declare(strict_types=1);
/**
 * Customer Virtual Cards Hub (app/dashboard/pages/cards.php)
 * Features 2 interactive 3D-styled virtual cards (NESVRA Navy Debit + Orange Travel),
 * live Reveal/Hide number & CVV, Freeze/Unfreeze toggle, Copy card number, monthly spend
 * meter, card controls panel with switches & limit slider, and card transactions table.
 */

$isConverted = ($nvActiveCur !== 'USD');
$fxRate      = (float) $nvCurMeta['rate'];
$fxSymbol    = (string) $nvCurMeta['symbol'];
$fxDecimals  = (int) $nvCurMeta['decimals'];

$nvCards = [
    [
        'id'         => 'navy_4417',
        'name'       => 'NESVRA Navy Debit (USD Wallet)',
        'short'      => 'Navy ·•4417',
        'wallet'     => 'USD',
        'theme'      => 'navy',
        'network'    => 'VISA',
        'masked'     => '••••  ••••  ••••  4417',
        'number'     => '4532 8910 2234 4417',
        'cvv'        => '482',
        'expiry'     => '11/29',
        'holder'     => 'ADA OKAFOR',
        'spent'      => 312.40,
        'limit'      => 500,
        'frozen'     => false,
        'online'     => true,
        'intl'       => false,
        'contactless'=> true,
    ],
    [
        'id'         => 'orange_8820',
        'name'       => 'NESVRA Orange Travel (EUR Wallet)',
        'short'      => 'Orange ·•8820',
        'wallet'     => 'EUR',
        'theme'      => 'orange',
        'network'    => 'MASTERCARD',
        'masked'     => '••••  ••••  ••••  8820',
        'number'     => '5412 7534 9081 8820',
        'cvv'        => '917',
        'expiry'     => '06/28',
        'holder'     => 'ADA OKAFOR',
        'spent'      => 148.00,
        'limit'      => 300,
        'frozen'     => false,
        'online'     => true,
        'intl'       => true,
        'contactless'=> true,
    ],
];

$nvCardTx = [
    ['id' => 'CRD-90412', 'card' => 'navy_4417',   'cardLabel' => 'Navy ••4417',   'merchant' => 'Figma Pro Subscription',   'cat' => 'Software',  'tone' => 'violet',  'date' => 'Nov 24, 11:20 AM', 'status' => 'Completed', 'usd' => 15.00],
    ['id' => 'CRD-90398', 'card' => 'orange_8820', 'cardLabel' => 'Orange ••8820', 'merchant' => 'British Airways Lounge',   'cat' => 'Travel',    'tone' => 'orange',  'date' => 'Nov 23, 3:05 PM',  'status' => 'Completed', 'usd' => 48.00],
    ['id' => 'CRD-90381', 'card' => 'navy_4417',   'cardLabel' => 'Navy ••4417',   'merchant' => 'AWS Cloud Services',       'cat' => 'Cloud',     'tone' => 'blue',    'date' => 'Nov 21, 9:44 PM',  'status' => 'Completed', 'usd' => 62.40],
    ['id' => 'CRD-90364', 'card' => 'orange_8820', 'cardLabel' => 'Orange ••8820', 'merchant' => 'Uber London Trip',         'cat' => 'Transport', 'tone' => 'emerald', 'date' => 'Nov 20, 6:12 PM',  'status' => 'Pending',   'usd' => 34.50],
    ['id' => 'CRD-90350', 'card' => 'navy_4417',   'cardLabel' => 'Navy ••4417',   'merchant' => 'Netflix Premium',          'cat' => 'Streaming', 'tone' => 'orange',  'date' => 'Nov 18, 8:00 AM',  'status' => 'Completed', 'usd' => 22.99],
    ['id' => 'CRD-90339', 'card' => 'orange_8820', 'cardLabel' => 'Orange ••8820', 'merchant' => 'Booking.com Hotel Hold',   'cat' => 'Hotel',     'tone' => 'sky',     'date' => 'Nov 15, 2:18 PM',  'status' => 'Declined',  'usd' => 120.00],
    ['id' => 'CRD-90322', 'card' => 'navy_4417',   'cardLabel' => 'Navy ••4417',   'merchant' => 'Apple iCloud+ 2TB',        'cat' => 'Cloud',     'tone' => 'slate',   'date' => 'Nov 12, 7:30 AM',  'status' => 'Completed', 'usd' => 9.99],
];

$txStatusCls = static fn(string $st): string => match ($st) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};

$activeVcTab = (($_GET['tab'] ?? '') === 'transactions') ? 'transactions' : 'cards';
?>

<style>
.nv-vc-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
    gap: var(--nv-gap);
    align-items: start;
}
.nv-vc-deck {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 16px;
}
.nv-vc-card {
    position: relative;
    border-radius: 20px;
    padding: 20px;
    min-height: 196px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    color: #ffffff;
    cursor: pointer;
    overflow: hidden;
    text-align: left;
    border: 2px solid transparent;
    box-shadow: 0 18px 34px -18px rgba(6, 27, 82, 0.55);
    transition: transform .28s var(--nv-ease), box-shadow .28s var(--nv-ease), border-color .2s var(--nv-ease), filter .2s var(--nv-ease);
    transform-style: preserve-3d;
}
.nv-vc-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 86% 12%, rgba(255, 255, 255, 0.22), transparent 46%),
                radial-gradient(circle at 12% 96%, rgba(255, 255, 255, 0.12), transparent 48%);
    pointer-events: none;
}
.nv-vc-card--navy {
    background: linear-gradient(135deg, #0b2a7a 0%, #061b52 58%, #041236 100%);
}
.nv-vc-card--orange {
    background: linear-gradient(135deg, #ff9d1c 0%, #ff7a00 54%, #c74a00 100%);
    box-shadow: 0 18px 34px -18px rgba(199, 74, 0, 0.55);
}
.nv-vc-card:hover {
    transform: translateY(-4px) rotateX(2deg) rotateY(-2deg);
}
.nv-vc-card.is-selected {
    border-color: var(--nv-ink);
    box-shadow: 0 0 0 3px var(--nv-accent-soft), 0 22px 38px -18px rgba(6, 27, 82, 0.52);
}
html[data-theme="dark"] .nv-vc-card.is-selected {
    border-color: #ffffff;
}
.nv-vc-card.is-frozen {
    filter: saturate(0.28) brightness(0.88);
}
.nv-vc-frozen-tag {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(15, 23, 42, 0.82);
    color: #ffffff;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(6px);
    display: none;
    z-index: 2;
}
.nv-vc-card.is-frozen .nv-vc-frozen-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.nv-vc-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}
.nv-vc-top img {
    height: 19px;
    width: auto;
    object-fit: contain;
}
.nv-vc-badge {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    padding: 3px 9px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
}
.nv-vc-chip {
    position: relative;
    z-index: 1;
    width: 34px;
    height: 24px;
    border-radius: 6px;
    background: linear-gradient(135deg, #f3d27a, #cfa23f);
    box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.16);
    margin: 14px 0 8px;
}
.nv-vc-num {
    position: relative;
    z-index: 1;
    font: 600 15.5px/1.3 var(--nv-mono);
    letter-spacing: .06em;
    font-variant-numeric: tabular-nums;
    margin-bottom: 12px;
    white-space: nowrap;
}
.nv-vc-foot {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 12px;
    font-size: 11px;
    letter-spacing: .05em;
}
.nv-vc-foot small {
    display: block;
    font-size: 9.5px;
    text-transform: uppercase;
    opacity: .72;
    margin-bottom: 2px;
}
.nv-vc-foot b {
    font-weight: 600;
    font-size: 12px;
}
.nv-vc-net {
    font: 800 12.5px/1 var(--nv-font);
    letter-spacing: .08em;
    opacity: .95;
}
.nv-vc-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 16px;
}
.nv-vc-spendbox {
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    background: var(--nv-surface);
    padding: 14px 16px;
}
.nv-vc-spendbox__head {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 8px;
}
.nv-vc-spendbox__head b {
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-vc-spendbox__head span {
    font-size: 12.5px;
    color: var(--nv-muted);
    font-variant-numeric: tabular-nums;
}
.nv-vc-ctrl-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid var(--nv-line);
}
.nv-vc-ctrl-row:last-of-type {
    border-bottom: 0;
}
.nv-vc-ctrl-row b {
    display: block;
    font-size: 13.5px;
    color: var(--nv-ink);
}
.nv-vc-ctrl-row small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}
/* Accessible toggle switch */
.nv-sw {
    position: relative;
    display: inline-block;
    width: 44px;
    height: 24px;
    flex-shrink: 0;
}
.nv-sw input {
    opacity: 0;
    width: 0;
    height: 0;
}
.nv-sw span {
    position: absolute;
    inset: 0;
    border-radius: 999px;
    background: var(--nv-well);
    border: 1px solid var(--nv-line-2);
    cursor: pointer;
    transition: background .18s var(--nv-ease), border-color .18s var(--nv-ease);
}
.nv-sw span::before {
    content: "";
    position: absolute;
    width: 18px;
    height: 18px;
    left: 2px;
    top: 2px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.22);
    transition: transform .18s var(--nv-ease);
}
.nv-sw input:checked + span {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
}
.nv-sw input:checked + span::before {
    transform: translateX(20px);
}
.nv-vc-slider-wrap {
    margin-top: 14px;
    padding: 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}
.nv-vc-slider-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin-bottom: 10px;
}
.nv-vc-slider-head span {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}
.nv-vc-slider-head b {
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
    font-variant-numeric: tabular-nums;
}
.nv-vc-range {
    width: 100%;
    accent-color: var(--nv-accent);
    cursor: pointer;
}
.nv-vc-note {
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-info-soft);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    line-height: 1.5;
}
@media (max-width: 1080px) {
    .nv-vc-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 680px) {
    .nv-vc-deck {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="nv-ov" id="nv-cards-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Virtual cards sections">
        <button type="button" data-vc-tab="cards" role="tab" aria-selected="<?= $activeVcTab === 'cards' ? 'true' : 'false' ?>">
            Cards &amp; controls
        </button>
        <button type="button" data-vc-tab="transactions" role="tab" aria-selected="<?= $activeVcTab === 'transactions' ? 'true' : 'false' ?>">
            Card transactions
            <span class="nv-tabs__badge" id="nv-vc-txcnt"><?= count($nvCardTx) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Tab 1: Virtual Cards Deck + Card Controls Panel -->
    <div id="nv-vc-panel-cards" role="tabpanel"<?= $activeVcTab === 'cards' ? '' : ' hidden' ?>>
    <div class="nv-vc-grid">

        <!-- Left: 3D Virtual Cards + Action Bar + Monthly Spend Progress -->
        <section class="nv-card" aria-label="Your virtual cards">
            <div class="nv-chead" style="margin-bottom:14px">
                <div>
                    <h2>Your virtual cards</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)">Select a card to manage details, controls and limits</small>
                </div>
                <span class="nv-pill is-good" id="nv-vc-active-status">Active</span>
            </div>

            <div class="nv-vc-deck" id="nv-vc-deck">
                <?php foreach ($nvCards as $i => $c): ?>
                    <button
                        type="button"
                        class="nv-vc-card nv-vc-card--<?= htmlspecialchars($c['theme'], ENT_QUOTES, 'UTF-8') ?><?= $i === 0 ? ' is-selected' : '' ?>"
                        data-vc-select="<?= htmlspecialchars($c['id'], ENT_QUOTES, 'UTF-8') ?>"
                        aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                    >
                        <span class="nv-vc-frozen-tag">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            Frozen
                        </span>

                        <div>
                            <div class="nv-vc-top">
                                <img src="../../assets/img/brand/nesvra-logo-white.png" alt="NESVRA">
                                <span class="nv-vc-badge"><?= htmlspecialchars($c['wallet'] ?? 'USD', ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div class="nv-vc-chip" aria-hidden="true"></div>
                        </div>

                        <div>
                            <div class="nv-vc-num" data-vc-num><?= htmlspecialchars($c['masked'], ENT_QUOTES, 'UTF-8') ?></div>
                            <div class="nv-vc-foot">
                                <div>
                                    <small>Card holder</small>
                                    <b><?= htmlspecialchars($c['holder'], ENT_QUOTES, 'UTF-8') ?></b>
                                </div>
                                <div>
                                    <small>Expires</small>
                                    <b><?= htmlspecialchars($c['expiry'], ENT_QUOTES, 'UTF-8') ?></b>
                                </div>
                                <div>
                                    <small>CVV</small>
                                    <b data-vc-cvv>&bull;&bull;&bull;</b>
                                </div>
                                <span class="nv-vc-net"><?= htmlspecialchars($c['network'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        </div>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Action Controls for Active Card -->
            <div class="nv-vc-actions">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-vc-reveal" style="height:38px;padding:0 16px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>Reveal details</span>
                </button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-vc-copy" style="height:38px;padding:0 16px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    <span>Copy number</span>
                </button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-vc-freeze" style="height:38px;padding:0 16px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Freeze card</span>
                </button>
            </div>

            <!-- Monthly Spend Progress Bar -->
            <div class="nv-vc-spendbox">
                <div class="nv-vc-spendbox__head">
                    <div>
                        <small style="display:block;font-size:12px;color:var(--nv-muted);margin-bottom:2px" id="nv-vc-spend-title">Monthly spend &middot; NESVRA Navy Debit (USD Wallet)</small>
                        <b id="nv-vc-spend-val"><?= nv_fmt_usd($nvCards[0]['spent']) ?></b>
                    </div>
                    <span id="nv-vc-spend-lim">of <?= nv_fmt_usd((float) $nvCards[0]['limit']) ?> limit</span>
                </div>
                <div class="nv-meter" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="62" id="nv-vc-meter-wrap">
                    <i id="nv-vc-meter-bar" style="width:62%"></i>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:7px;font-size:12px;color:var(--nv-muted)">
                    <span id="nv-vc-spend-pct">62% used this month</span>
                    <span id="nv-vc-spend-rem"><?= nv_fmt_usd($nvCards[0]['limit'] - $nvCards[0]['spent']) ?> remaining</span>
                </div>
            </div>
        </section>

        <!-- Right: Card Controls Panel -->
        <section class="nv-card" aria-label="Card controls">
            <div class="nv-chead" style="margin-bottom:8px">
                <div>
                    <h2>Card controls</h2>
                    <small style="font-size:12.5px;color:var(--nv-muted)" id="nv-vc-ctrl-sub">Applying settings to NESVRA Navy Debit</small>
                </div>
            </div>

            <div>
                <div class="nv-vc-ctrl-row">
                    <div>
                        <b>Online payments</b>
                        <small>Allow e-commerce and web checkouts</small>
                    </div>
                    <label class="nv-sw" aria-label="Toggle online payments">
                        <input type="checkbox" id="nv-vc-online" checked>
                        <span></span>
                    </label>
                </div>

                <div class="nv-vc-ctrl-row">
                    <div>
                        <b>International spend</b>
                        <small>Allow foreign currency merchants</small>
                    </div>
                    <label class="nv-sw" aria-label="Toggle international spend">
                        <input type="checkbox" id="nv-vc-intl">
                        <span></span>
                    </label>
                </div>

                <div class="nv-vc-ctrl-row">
                    <div>
                        <b>Contactless payments</b>
                        <small>Allow tap-to-pay and mobile wallets</small>
                    </div>
                    <label class="nv-sw" aria-label="Toggle contactless payments">
                        <input type="checkbox" id="nv-vc-contactless" checked>
                        <span></span>
                    </label>
                </div>
            </div>

            <div class="nv-vc-slider-wrap">
                <div class="nv-vc-slider-head">
                    <span>Monthly spending limit</span>
                    <b id="nv-vc-limit-out"><?= nv_fmt_usd(500.0) ?></b>
                </div>
                <input
                    type="range"
                    class="nv-vc-range"
                    id="nv-vc-limit-slider"
                    min="100"
                    max="2000"
                    step="50"
                    value="500"
                    aria-label="Monthly spending limit in USD"
                >
                <div style="display:flex;justify-content:space-between;font-size:11.5px;color:var(--nv-muted);margin-top:4px">
                    <span><?= nv_fmt_usd(100.0) ?></span>
                    <span id="nv-vc-limit-local"><?= $isConverted ? '≈ ' . nv_fmt_local(500) : 'USD base limit' ?></span>
                    <span><?= nv_fmt_usd(2000.0) ?></span>
                </div>
            </div>

            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-vc-save" style="width:100%;height:42px;margin-top:14px">
                Save card controls
            </button>

            <div class="nv-vc-note">
                Virtual cards are issued by a licensed issuing partner and are available only in markets where card issuing is authorised, after identity verification. Full card details auto-hide after 20 seconds.
            </div>
        </section>
    </div>
    </div>

    <!-- Tab 2: Recent Card Transactions -->
    <div id="nv-vc-panel-tx" role="tabpanel"<?= $activeVcTab === 'transactions' ? '' : ' hidden' ?>>
    <section class="nv-card nv-card--flush" aria-label="Recent card transactions">
        <div class="nv-tablehead">
            <div>
                <h2 style="margin:0;font-size:16.5px;font-weight:600;letter-spacing:-0.02em;color:var(--nv-ink)">Recent card transactions</h2>
                <small style="font-size:12.5px;color:var(--nv-muted)">Filter activity across both virtual cards</small>
            </div>
            <div class="nv-mkt-search" style="max-width:290px;height:38px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-vctx-q" placeholder="Search merchant or reference..." autocomplete="off">
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Filter transactions by card">
            <button type="button" class="nv-mkt-tab is-active" data-vctx-card="all" role="tab" aria-selected="true">
                All cards <span><?= count($nvCardTx) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-vctx-card="navy_4417" role="tab" aria-selected="false">
                Navy ••4417 <span><?= count(array_filter($nvCardTx, static fn($t) => $t['card'] === 'navy_4417')) ?></span>
            </button>
            <button type="button" class="nv-mkt-tab" data-vctx-card="orange_8820" role="tab" aria-selected="false">
                Orange ••8820 <span><?= count(array_filter($nvCardTx, static fn($t) => $t['card'] === 'orange_8820')) ?></span>
            </button>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-vctx-table">
                <thead>
                    <tr>
                        <th>Merchant &amp; reference</th>
                        <th>Card</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvCardTx as $t): ?>
                        <tr
                            data-vctx-row
                            data-card="<?= htmlspecialchars($t['card'], ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($t['id'] . ' ' . $t['merchant'] . ' ' . $t['cat'] . ' ' . $t['cardLabel']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-<?= htmlspecialchars($t['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($t['merchant'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($t['cat'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($t['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($t['cardLabel'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($t['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $txStatusCls($t['status']) ?>"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $t['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $t['usd']) ?></small><?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-vctx-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No card transactions found</b>
            <p>Try another keyword or show all cards.</p>
            <button type="button" class="nv-link-pill" id="nv-vctx-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-vctx-foot">
            <span id="nv-vctx-info"></span>
        </div>
    </section>
    </div>

</div>

<div class="nv-toast" id="nv-vc-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const FX_RATE = <?= json_encode($fxRate) ?>;
    const FX_SYM  = <?= json_encode($fxSymbol) ?>;
    const FX_DEC  = <?= json_encode($fxDecimals) ?>;
    const IS_CONV = <?= json_encode($isConverted) ?>;
    const cards   = <?= json_encode($nvCards) ?>;

    const fmtUsd = (n) => '$' + Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtLoc = (n) => FX_SYM + (Number(n) * FX_RATE).toLocaleString('en-US', { minimumFractionDigits: FX_DEC, maximumFractionDigits: FX_DEC });

    const toast = document.getElementById('nv-vc-toast');
    let toastTimer;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2400);
    }

    /* Tostra underline tab switching */
    const panelCards = document.getElementById('nv-vc-panel-cards');
    const panelTx    = document.getElementById('nv-vc-panel-tx');
    const vcTabBtns  = Array.from(document.querySelectorAll('[data-vc-tab]'));

    function switchVcTab(t) {
        const isTx = t === 'transactions';
        if (panelCards) panelCards.hidden = isTx;
        if (panelTx) panelTx.hidden = !isTx;
        vcTabBtns.forEach((b) => {
            b.setAttribute('aria-selected', b.dataset.vcTab === t ? 'true' : 'false');
        });
        window.dispatchEvent(new Event('resize'));
        try {
            const u = new URL(window.location.href);
            if (isTx) u.searchParams.set('tab', 'transactions');
            else u.searchParams.delete('tab');
            window.history.replaceState({}, '', u.toString());
        } catch (e) {}
    }

    vcTabBtns.forEach((b) => {
        b.addEventListener('click', () => switchVcTab(b.dataset.vcTab));
    });

    let activeId = cards[0].id;
    const revealed = {};
    const hideTimers = {};

    const cardEls     = Array.from(document.querySelectorAll('[data-vc-select]'));
    const statusPill  = document.getElementById('nv-vc-active-status');
    const revealBtn   = document.getElementById('nv-vc-reveal');
    const freezeBtn   = document.getElementById('nv-vc-freeze');
    const copyBtn     = document.getElementById('nv-vc-copy');
    const spendTitle  = document.getElementById('nv-vc-spend-title');
    const spendVal    = document.getElementById('nv-vc-spend-val');
    const spendLim    = document.getElementById('nv-vc-spend-lim');
    const spendPct    = document.getElementById('nv-vc-spend-pct');
    const spendRem    = document.getElementById('nv-vc-spend-rem');
    const meterWrap   = document.getElementById('nv-vc-meter-wrap');
    const meterBar    = document.getElementById('nv-vc-meter-bar');
    const ctrlSub     = document.getElementById('nv-vc-ctrl-sub');
    const onlineEl    = document.getElementById('nv-vc-online');
    const intlEl      = document.getElementById('nv-vc-intl');
    const contactEl   = document.getElementById('nv-vc-contactless');
    const sliderEl    = document.getElementById('nv-vc-limit-slider');
    const limitOut    = document.getElementById('nv-vc-limit-out');
    const limitLocal  = document.getElementById('nv-vc-limit-local');

    const getCard = () => cards.find((c) => c.id === activeId) || cards[0];

    function renderCards() {
        const cur = getCard();
        if (!cur) return;
        cardEls.forEach((el) => {
            const c = cards.find((x) => x.id === el.dataset.vcSelect);
            if (!c) return;
            const isSel = c.id === activeId;
            const isRev = !!revealed[c.id];
            el.classList.toggle('is-selected', isSel);
            el.classList.toggle('is-frozen', !!c.frozen);
            el.setAttribute('aria-pressed', isSel ? 'true' : 'false');
            const numEl = el.querySelector('[data-vc-num]');
            const cvvEl = el.querySelector('[data-vc-cvv]');
            if (numEl) numEl.textContent = isRev ? c.number : c.masked;
            if (cvvEl) cvvEl.textContent = isRev ? c.cvv : '•••';
        });

        if (statusPill) {
            statusPill.textContent = cur.frozen ? 'Frozen' : 'Active';
            statusPill.className = 'nv-pill ' + (cur.frozen ? 'is-bad' : 'is-good');
        }

        const revealSpan = revealBtn ? revealBtn.querySelector('span') : null;
        if (revealSpan) revealSpan.textContent = revealed[cur.id] ? 'Hide details' : 'Reveal details';
        const freezeSpan = freezeBtn ? freezeBtn.querySelector('span') : null;
        if (freezeSpan) freezeSpan.textContent = cur.frozen ? 'Unfreeze card' : 'Freeze card';

        const pct = Math.min(100, Math.round((cur.spent / Math.max(1, cur.limit)) * 100));
        if (spendTitle) spendTitle.textContent = 'Monthly spend · ' + cur.name;
        if (spendVal) spendVal.textContent = fmtUsd(cur.spent);
        if (spendLim) spendLim.textContent = 'of ' + fmtUsd(cur.limit) + ' limit';
        if (meterWrap) meterWrap.setAttribute('aria-valuenow', String(pct));
        if (meterBar) meterBar.style.width = pct + '%';
        if (spendPct) spendPct.textContent = pct + '% used this month';
        if (spendRem) spendRem.textContent = fmtUsd(Math.max(0, cur.limit - cur.spent)) + ' remaining';

        if (ctrlSub) ctrlSub.textContent = 'Applying settings to ' + cur.name;
        if (onlineEl) onlineEl.checked = !!cur.online;
        if (intlEl) intlEl.checked = !!cur.intl;
        if (contactEl) contactEl.checked = !!cur.contactless;
        if (sliderEl) sliderEl.value = String(cur.limit);
        if (limitOut) limitOut.textContent = fmtUsd(cur.limit);
        if (limitLocal) limitLocal.textContent = IS_CONV ? '≈ ' + fmtLoc(cur.limit) : 'USD base limit';
    }

    cardEls.forEach((el) => {
        el.addEventListener('click', () => {
            activeId = el.dataset.vcSelect;
            renderCards();
        });
    });

    if (revealBtn) {
        revealBtn.addEventListener('click', () => {
            const cur = getCard();
            if (!cur) return;
            revealed[cur.id] = !revealed[cur.id];
            clearTimeout(hideTimers[cur.id]);
            if (revealed[cur.id]) {
                window.nvCustomerApi?.dispatch('wallet.card_action', { action: 'reveal', card_id: cur.id });
                showToast('Card details revealed. Auto-hiding in 20 seconds.');
                hideTimers[cur.id] = setTimeout(() => {
                    revealed[cur.id] = false;
                    renderCards();
                }, 20000);
            }
            renderCards();
        });
    }

    if (freezeBtn) {
        freezeBtn.addEventListener('click', () => {
            const cur = getCard();
            if (!cur) return;
            cur.frozen = !cur.frozen;
            renderCards();
            window.nvCustomerApi?.dispatch('wallet.card_action', { action: cur.frozen ? 'freeze' : 'unfreeze', card_id: cur.id });
            showToast(cur.frozen
                ? `${cur.name} is now frozen. New payments will be declined.`
                : `${cur.name} has been unfrozen and is active again.`);
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            const cur = getCard();
            if (!cur) return;
            const text = cur.number.replace(/\s+/g, '');
            try {
                await navigator.clipboard.writeText(text);
            } catch (e) {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
            }
            showToast(`Card number for ${cur.name} copied.`);
        });
    }

    if (sliderEl) {
        sliderEl.addEventListener('input', () => {
            const v = Number(sliderEl.value);
            if (limitOut) limitOut.textContent = fmtUsd(v);
            if (limitLocal) limitLocal.textContent = IS_CONV ? '≈ ' + fmtLoc(v) : 'USD base limit';
        });
    }

    const saveBtn = document.getElementById('nv-vc-save');
    if (saveBtn) {
        saveBtn.addEventListener('click', () => {
            const cur = getCard();
            if (!cur) return;
            if (onlineEl) cur.online = onlineEl.checked;
            if (intlEl) cur.intl = intlEl.checked;
            if (contactEl) cur.contactless = contactEl.checked;
            if (sliderEl) cur.limit = Number(sliderEl.value);
            renderCards();
            window.nvCustomerApi?.dispatch('wallet.card_action', {
                action: 'update_controls',
                card_id: cur.id,
                online: cur.online,
                intl: cur.intl,
                contactless: cur.contactless,
                limit_usd: cur.limit,
            });
            showToast(`Controls saved for ${cur.name}.`);
        });
    }

    /* Recent transactions filtering */
    const txRows   = Array.from(document.querySelectorAll('[data-vctx-row]'));
    const txBtns   = Array.from(document.querySelectorAll('button[data-vctx-card]'));
    const txQ      = document.getElementById('nv-vctx-q');
    const txTable  = document.getElementById('nv-vctx-table');
    const txEmpty  = document.getElementById('nv-vctx-empty');
    const txFoot   = document.getElementById('nv-vctx-foot');
    const txInfo   = document.getElementById('nv-vctx-info');
    const txReset  = document.getElementById('nv-vctx-reset');
    let curCardFilter = 'all';

    function renderTx() {
        const q = (txQ && txQ.value ? txQ.value : '').trim().toLowerCase();
        let n = 0;
        txRows.forEach((r) => {
            const ok = (curCardFilter === 'all' || r.dataset.card === curCardFilter) && (!q || (r.dataset.q || '').includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) n++;
        });
        if (txTable) txTable.style.display = n > 0 ? '' : 'none';
        if (txEmpty) txEmpty.hidden = n > 0;
        if (txFoot) txFoot.style.display = n > 0 ? '' : 'none';
        if (txInfo) txInfo.innerHTML = `Showing <b>${n}</b> card transaction${n === 1 ? '' : 's'}`;
    }

    txBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curCardFilter = b.dataset.vctxCard;
            txBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            renderTx();
        });
    });
    if (txQ) txQ.addEventListener('input', renderTx);
    if (txReset) {
        txReset.addEventListener('click', () => {
            if (txQ) txQ.value = '';
            curCardFilter = 'all';
            txBtns.forEach((x, i) => {
                x.classList.toggle('is-active', i === 0);
                x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
            });
            renderTx();
        });
    }

    renderCards();
    renderTx();
})();
</script>
