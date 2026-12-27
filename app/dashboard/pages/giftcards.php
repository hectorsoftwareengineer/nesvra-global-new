<?php

declare(strict_types=1);
/**
 * Gift Card Purchases (app/dashboard/pages/giftcards.php)
 * Tostra-style flush table with search, status filter pills, brand SVGs,
 * Gift Card Details modal (code reveal/copy, PIN, region lock), and printed receipt modal.
 */

require dirname(__DIR__) . '/partials/receipt-modal.php';

$nvGiftCards = [
    [
        'id'        => 'ORD-8421',
        'inv'       => 'INV-8421',
        'ref'       => 'PRV-991042',
        'brand'     => 'Amazon',
        'card'      => 'Amazon Gift Card $50',
        'logo'      => '../assets/images/brands/amazon.svg',
        'bg'        => '#FF9900',
        'region'    => 'United States (US Store)',
        'recipName' => 'Self',
        'recipMail' => 'ada.okafor@nesvra.example',
        'date'      => 'Nov 24, 2026',
        'timestamp' => 'Nov 24, 2026 at 2:14 PM UTC',
        'status'    => 'Delivered',
        'usd'       => 50.00,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-8F2K',
        'code'      => 'AMZN-9X4L-8F2K',
        'pin'       => null,
    ],
    [
        'id'        => 'ORD-8392',
        'inv'       => 'INV-8392',
        'ref'       => 'PRV-988190',
        'brand'     => 'Netflix',
        'card'      => 'Netflix Gift Card $30',
        'logo'      => '../assets/images/brands/netflix.svg',
        'bg'        => '#E50914',
        'region'    => 'Global (USD)',
        'recipName' => 'Kofi Mensah',
        'recipMail' => 'kofi.m@example.com',
        'date'      => 'Nov 14, 2026',
        'timestamp' => 'Nov 14, 2026 at 7:55 PM UTC',
        'status'    => 'Delivered',
        'usd'       => 30.00,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-K9WM',
        'code'      => 'NFLX-6H3T-K9WM',
        'pin'       => '4819',
    ],
    [
        'id'        => 'ORD-8374',
        'inv'       => 'INV-8374',
        'ref'       => 'PRV-986121',
        'brand'     => 'Apple',
        'card'      => 'Apple Store Card $25',
        'logo'      => '../assets/images/brands/apple.svg',
        'bg'        => '#1D1D1F',
        'region'    => 'United States (US Apple ID)',
        'recipName' => 'Self',
        'recipMail' => 'ada.okafor@nesvra.example',
        'date'      => 'Nov 05, 2026',
        'timestamp' => 'Nov 05, 2026 at 12:30 PM UTC',
        'status'    => 'Pending',
        'usd'       => 25.00,
        'fee'       => 0.00,
        'method'    => 'Card ending 4417',
        'masked'    => '••••-••••-A1ZT',
        'code'      => 'APPL-3V7K-A1ZT',
        'pin'       => null,
    ],
    [
        'id'        => 'ORD-8368',
        'inv'       => 'INV-8368',
        'ref'       => 'PRV-985418',
        'brand'     => 'Spotify',
        'card'      => 'Spotify Premium, 3 Months',
        'logo'      => '../assets/images/brands/spotify.svg',
        'bg'        => '#1DB954',
        'region'    => 'United Kingdom (UK)',
        'recipName' => 'Amara Nwosu',
        'recipMail' => 'amara.nwosu@example.com',
        'date'      => 'Nov 02, 2026',
        'timestamp' => 'Nov 02, 2026 at 8:11 AM UTC',
        'status'    => 'Delivered',
        'usd'       => 33.00,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-S5LX',
        'code'      => 'SPTF-8N4R-S5LX',
        'pin'       => null,
    ],
    [
        'id'        => 'ORD-8341',
        'inv'       => 'INV-8341',
        'ref'       => 'PRV-984122',
        'brand'     => 'Apple',
        'card'      => 'Apple Gift Card $50',
        'logo'      => '../assets/images/brands/apple.svg',
        'bg'        => '#1D1D1F',
        'region'    => 'United States (US Apple ID)',
        'recipName' => 'Tunde Adeyemi',
        'recipMail' => 'tunde.a@example.com',
        'date'      => 'Oct 21, 2026',
        'timestamp' => 'Oct 21, 2026 at 3:42 PM UTC',
        'status'    => 'Delivered',
        'usd'       => 50.00,
        'fee'       => 0.00,
        'method'    => 'Card ending 4417',
        'masked'    => '••••-••••-9M4P',
        'code'      => 'APPL-7Q2W-9M4P',
        'pin'       => '9024',
    ],
    [
        'id'        => 'ORD-8319',
        'inv'       => 'INV-8319',
        'ref'       => 'PRV-982410',
        'brand'     => 'Amazon',
        'card'      => 'Amazon Gift Card $25',
        'logo'      => '../assets/images/brands/amazon.svg',
        'bg'        => '#FF9900',
        'region'    => 'United Kingdom (UK Store)',
        'recipName' => 'Chidi Eze',
        'recipMail' => 'chidi.eze@example.com',
        'date'      => 'Oct 09, 2026',
        'timestamp' => 'Oct 09, 2026 at 10:05 AM UTC',
        'status'    => 'Refunded',
        'usd'       => 25.00,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-4C8J',
        'code'      => 'AMZN-5R1N-4C8J',
        'pin'       => null,
    ],
    [
        'id'        => 'ORD-8298',
        'inv'       => 'INV-8298',
        'ref'       => 'PRV-980915',
        'brand'     => 'Netflix',
        'card'      => 'Netflix Gift Card $15',
        'logo'      => '../assets/images/brands/netflix.svg',
        'bg'        => '#E50914',
        'region'    => 'United States (US)',
        'recipName' => 'Self',
        'recipMail' => 'ada.okafor@nesvra.example',
        'date'      => 'Sep 26, 2026',
        'timestamp' => 'Sep 26, 2026 at 6:20 PM UTC',
        'status'    => 'Delivered',
        'usd'       => 15.00,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-L2VX',
        'code'      => 'NFLX-3D9B-L2VX',
        'pin'       => '1175',
    ],
    [
        'id'        => 'ORD-8280',
        'inv'       => 'INV-8280',
        'ref'       => 'PRV-979304',
        'brand'     => 'Spotify',
        'card'      => 'Spotify Individual, 1 Month',
        'logo'      => '../assets/images/brands/spotify.svg',
        'bg'        => '#1DB954',
        'region'    => 'Global (USD)',
        'recipName' => 'Zainab Bello',
        'recipMail' => 'zainab.b@example.com',
        'date'      => 'Sep 15, 2026',
        'timestamp' => 'Sep 15, 2026 at 9:48 AM UTC',
        'status'    => 'Delivered',
        'usd'       => 11.99,
        'fee'       => 0.00,
        'method'    => 'USD Wallet',
        'masked'    => '••••-••••-P6KT',
        'code'      => 'SPTF-4M7H-P6KT',
        'pin'       => null,
    ],
];

$cntAll       = count($nvGiftCards);
$cntDelivered = count(array_filter($nvGiftCards, static fn($g) => $g['status'] === 'Delivered'));
$cntPending   = count(array_filter($nvGiftCards, static fn($g) => $g['status'] === 'Pending'));
$cntRefunded  = count(array_filter($nvGiftCards, static fn($g) => $g['status'] === 'Refunded'));
$totalUsd     = array_sum(array_map(static fn($g) => $g['status'] === 'Delivered' ? $g['usd'] : 0.0, $nvGiftCards));

$initStatus = strtolower(trim((string) ($_GET['status'] ?? 'all')));
if (!in_array($initStatus, ['all', 'delivered', 'pending', 'refunded'], true)) {
    $initStatus = 'all';
}

$statusCls = static fn(string $st): string => match ($st) {
    'Delivered' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-info',
};

$isConverted = ($nvActiveCur !== 'USD');
?>

<style>
.nv-gc-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
.nv-sn-act {
    display: inline-flex;
    align-items: center;
    height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    background: rgba(255, 138, 0, 0.14);
    color: #B85D00;
    border: 0;
    cursor: pointer;
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-act:hover { background: #FF8A00; color: #FFFFFF; }
.nv-gc-recip {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.nv-gc-recip b {
    font-size: 13px;
    font-weight: 600;
    color: var(--nv-ink);
}
.nv-gc-recip span {
    font-size: 12px;
    color: var(--nv-muted);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    max-width: 210px;
}
.nv-gc-mhead {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
}
.nv-gc-codebox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    margin-bottom: 16px;
}
.nv-gc-codebox code {
    font-family: var(--nv-mono);
    font-size: 15px;
    font-weight: 700;
    letter-spacing: .04em;
    color: var(--nv-ink);
}
.nv-gc-codebtns {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
</style>

<div class="nv-ov" id="nv-gc-page">

    <section class="nv-card nv-card--flush">

        <!-- Integrated Table Head Toolbar -->
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-gc-q" placeholder="Search brand, card, order ID or email..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <a href="index.php?page=gift-recipients" class="nv-link-pill" style="height:38px;padding:0 14px">Gift recipients</a>
                <a href="index.php?page=marketplace&cat=gift-cards" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Buy gift card</a>
            </div>
        </div>

        <!-- Status Filter Pills -->
        <div class="nv-ord-pills" role="tablist" aria-label="Gift card status filter">
            <?php foreach ([
                ['all',       'All',       $cntAll],
                ['delivered', 'Delivered', $cntDelivered],
                ['pending',   'Pending',   $cntPending],
                ['refunded',  'Refunded',  $cntRefunded],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $initStatus === $k ? ' is-active' : '' ?>"
                    data-gc-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $initStatus === $k ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Flush Table -->
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-gc-table">
                <thead>
                    <tr>
                        <th>Card &amp; Brand</th>
                        <th>Recipient</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvGiftCards as $g):
                        $localTotal = nv_fmt_local((float) ($g['usd'] + $g['fee']));
                        $localSub   = nv_fmt_local((float) $g['usd']);
                        $localFee   = nv_fmt_local((float) $g['fee']);
                        $usdFmt     = nv_fmt_usd((float) $g['usd']);

                        $viewPayload = htmlspecialchars(json_encode([
                            'id'        => $g['id'],
                            'brand'     => $g['brand'],
                            'card'      => $g['card'],
                            'logo'      => $g['logo'],
                            'bg'        => $g['bg'],
                            'region'    => $g['region'],
                            'recipName' => $g['recipName'],
                            'recipMail' => $g['recipMail'],
                            'timestamp' => $g['timestamp'],
                            'status'    => $g['status'],
                            'masked'    => $g['masked'],
                            'code'      => $g['code'],
                            'pin'       => $g['pin'],
                            'amount'    => $localTotal . ($isConverted ? " ({$usdFmt} USD)" : ''),
                        ]), ENT_QUOTES, 'UTF-8');

                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $g['inv'],
                            'order'      => $g['id'],
                            'ref'        => $g['ref'],
                            'item'       => $g['card'],
                            'date'       => $g['date'],
                            'method'     => $g['method'],
                            'localSub'   => $localSub,
                            'localFee'   => $localFee,
                            'localTotal' => $localTotal,
                            'billedTo'   => $g['recipName'] === 'Self' ? 'Ada Okafor' : $g['recipName'],
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-gc-row
                            data-status="<?= htmlspecialchars(strtolower($g['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($g['id'] . ' ' . $g['brand'] . ' ' . $g['card'] . ' ' . $g['region'] . ' ' . $g['recipName'] . ' ' . $g['recipMail']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-brand-sq" style="background:<?= htmlspecialchars($g['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <img src="<?= htmlspecialchars($g['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($g['brand'], ENT_QUOTES, 'UTF-8') ?>">
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($g['card'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($g['id'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($g['region'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone>
                                <div class="nv-gc-recip">
                                    <b><?= htmlspecialchars($g['recipName'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <span><?= htmlspecialchars($g['recipMail'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($g['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($g['status']) ?>"><?= htmlspecialchars($g['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= $localTotal ?></b>
                                <?php if ($isConverted): ?><small><?= $usdFmt ?></small><?php endif; ?>
                            </td>
                            <td class="is-right">
                                <div class="nv-gc-actions">
                                    <button type="button" class="nv-sn-act" data-gc-view="<?= $viewPayload ?>">View</button>
                                    <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcpPayload ?>" style="height:30px;padding:0 12px;font-size:12px">Receipt</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div class="nv-empty" id="nv-gc-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No gift cards match</b>
            <p>Try clearing your search or switching back to all statuses.</p>
            <button type="button" class="nv-link-pill" id="nv-gc-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <!-- Pagination Footer -->
        <div class="nv-tablefoot" id="nv-gc-foot">
            <span id="nv-gc-info"></span>
            <div class="nv-pager__btns" id="nv-gc-pager"></div>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Delivered gift card total: <b><?= nv_fmt_local((float) $totalUsd) ?></b><?= $isConverted ? ' (' . nv_fmt_usd((float) $totalUsd) . ' USD)' : '' ?> across <?= $cntDelivered ?> cards (displayed in <?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?>). Codes are region-locked to the store shown on each card.
    </p>

</div>

<!-- Gift Card Details Modal -->
<div class="nv-qmodal" id="nv-gc-modal" aria-hidden="true">
    <div class="nv-qmodal__box" role="dialog" aria-modal="true" aria-labelledby="nv-gcm-title" style="max-width:480px">
        <button type="button" class="nv-qmodal__close" id="nv-gcm-close" aria-label="Close" style="background:var(--nv-card-2);color:var(--nv-ink)">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-qmodal__body" style="padding:26px">
            <div class="nv-gc-mhead">
                <span class="nv-brand-sq" id="nv-gcm-sq" style="width:46px;height:46px;border-radius:14px" aria-hidden="true">
                    <img id="nv-gcm-logo" src="" alt="" style="width:24px;height:24px">
                </span>
                <div style="min-width:0">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                        <span class="nv-pill" id="nv-gcm-status">Delivered</span>
                        <span class="nv-mono" id="nv-gcm-id" style="font-size:12px;color:var(--nv-muted)">ORD-0000</span>
                    </div>
                    <h2 id="nv-gcm-title" style="margin:0;font-size:18px;line-height:1.25">Gift Card</h2>
                </div>
            </div>

            <div class="nv-gc-codebox" id="nv-gcm-codewrap">
                <div style="min-width:0">
                    <div style="font-size:11px;font-weight:600;color:var(--nv-muted);text-transform:uppercase;letter-spacing:.06em;margin-bottom:2px">Gift code</div>
                    <code id="nv-gcm-code">••••-••••-0000</code>
                </div>
                <div class="nv-gc-codebtns">
                    <button type="button" class="nv-link-pill" id="nv-gcm-toggle" style="height:32px;padding:0 12px;font-size:12px">Reveal</button>
                    <button type="button" class="nv-sn-act" id="nv-gcm-copy" style="height:32px;padding:0 14px">Copy</button>
                </div>
            </div>

            <dl class="nv-om-dl">
                <div><dt>Region lock</dt><dd id="nv-gcm-region"></dd></div>
                <div id="nv-gcm-pinrow" hidden><dt>Security PIN</dt><dd class="nv-mono" id="nv-gcm-pin"></dd></div>
                <div><dt>Recipient email</dt><dd id="nv-gcm-email"></dd></div>
                <div><dt>Delivered at</dt><dd id="nv-gcm-time"></dd></div>
                <div><dt>Amount</dt><dd><b id="nv-gcm-amt"></b></dd></div>
            </dl>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line);flex-wrap:wrap">
                <a href="index.php?page=redemption-help" class="nv-pbtn nv-pbtn--ghost" style="padding:0 14px;height:36px">Redemption help</a>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <select id="nv-gcm-wallet" class="nv-mkt-sort" style="height:36px;font-size:12px" aria-label="Pay from wallet"></select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-gcm-rebuy" style="padding:0 16px;height:36px">Buy another</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-gc-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows = Array.from(document.querySelectorAll('[data-gc-row]'));
    const qInput = document.getElementById('nv-gc-q');
    const stBtns = Array.from(document.querySelectorAll('button[data-gc-status]'));
    const tableEl = document.getElementById('nv-gc-table');
    const emptyEl = document.getElementById('nv-gc-empty');
    const footEl = document.getElementById('nv-gc-foot');
    const infoEl = document.getElementById('nv-gc-info');
    const pagerEl = document.getElementById('nv-gc-pager');
    const resetBtn = document.getElementById('nv-gc-reset');
    const toast = document.getElementById('nv-gc-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    let curStatus = <?= json_encode($initStatus) ?>;
    let curPage = 1;
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const matched = rows.filter((r) =>
            (curStatus === 'all' || r.dataset.status === curStatus) &&
            (!q || r.dataset.q.includes(q))
        );

        const per = perPage();
        const pages = Math.max(1, Math.ceil(matched.length / per));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * per;
        const end = start + per;

        rows.forEach((r) => { r.style.display = 'none'; });
        matched.slice(start, end).forEach((r) => { r.style.display = ''; });

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        if (has) {
            infoEl.innerHTML = `Showing <b>${start + 1}-${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> gift cards`;
            pagerEl.innerHTML = '';
            {
                const mk = (lbl, page, disabled, active) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'nv-pg' + (active ? ' is-active' : '');
                    b.textContent = lbl;
                    b.disabled = disabled;
                    b.addEventListener('click', () => { curPage = page; render(false); });
                    return b;
                };
                pagerEl.appendChild(mk('Prev', curPage - 1, curPage <= 1, false));
                for (let i = 1; i <= pages; i++) pagerEl.appendChild(mk(String(i), i, false, i === curPage));
                pagerEl.appendChild(mk('Next', curPage + 1, curPage >= pages, false));
            }
        }
    }

    stBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curStatus = b.dataset.gcStatus;
            stBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));
    resetBtn.addEventListener('click', () => {
        qInput.value = '';
        curStatus = 'all';
        stBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });
    render(true);

    /* Gift Card Details Modal */
    const modal = document.getElementById('nv-gc-modal');
    const stCls = { Delivered: 'is-good', Pending: 'is-warn', Refunded: 'is-info' };
    const codeEl = document.getElementById('nv-gcm-code');
    const toggleBtn = document.getElementById('nv-gcm-toggle');
    const copyBtn = document.getElementById('nv-gcm-copy');
    const codeWrap = document.getElementById('nv-gcm-codewrap');
    const pinRow = document.getElementById('nv-gcm-pinrow');
    let activeCard = null;
    let isRevealed = false;

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    };
    document.getElementById('nv-gcm-close').addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    function syncCodeView() {
        if (!activeCard) return;
        codeEl.textContent = isRevealed ? activeCard.code : activeCard.masked;
        toggleBtn.textContent = isRevealed ? 'Hide' : 'Reveal';
    }

    const gcmWalletSel = document.getElementById('nv-gcm-wallet');
    const gcmRebuyBtn  = document.getElementById('nv-gcm-rebuy');
    if (gcmWalletSel && window.nvCustomerWallets) {
        window.nvCustomerWallets.syncSelect(gcmWalletSel, window.nvCustomerWallets.defaultCode);
    }

    if (gcmRebuyBtn) {
        gcmRebuyBtn.addEventListener('click', async () => {
            if (!activeCard) return;
            const ws = window.nvCustomerWallets;
            const walCode = gcmWalletSel ? gcmWalletSel.value : (ws ? ws.defaultCode : 'NGN');
            const usd = Number(activeCard.usd || 0);
            if (ws && !ws.canAfford(usd, walCode)) {
                showToast(`Insufficient balance in ${walCode} wallet`);
                return;
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, walCode) : usd;
            gcmRebuyBtn.disabled = true;
            try {
                await window.nvCustomerApi?.dispatch('catalog.buy', {
                    division: 'gift-cards',
                    product: activeCard.card,
                    brand: activeCard.brand,
                    amount_usd: usd,
                    wallet: walCode,
                    amount_native: nativeAmt,
                });
                if (ws) {
                    ws.debitUsd(usd, walCode);
                    if (gcmWalletSel) ws.syncSelect(gcmWalletSel, walCode);
                }
                showToast(`Purchased ${activeCard.card} from ${walCode} wallet`);
                closeModal();
            } catch (err) {
                showToast((err && err.message) || 'Purchase failed');
            } finally {
                gcmRebuyBtn.disabled = false;
            }
        });
    }

    toggleBtn.addEventListener('click', () => {
        isRevealed = !isRevealed;
        syncCodeView();
        if (isRevealed && activeCard) {
            window.nvCustomerApi?.dispatch('codes.reveal', { id: activeCard.id, order: activeCard.id });
        }
    });

    copyBtn.addEventListener('click', () => {
        if (!activeCard) return;
        const val = activeCard.code;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(val).then(() => showToast('Gift code copied to clipboard')).catch(() => showToast('Copy failed'));
        } else {
            const ta = document.createElement('textarea');
            ta.value = val;
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); showToast('Gift code copied to clipboard'); } catch (e) {}
            document.body.removeChild(ta);
        }
    });

    document.querySelectorAll('[data-gc-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                const d = JSON.parse(btn.dataset.gcView);
                activeCard = d;
                isRevealed = false;

                document.getElementById('nv-gcm-sq').style.background = d.bg || '#151515';
                const logoEl = document.getElementById('nv-gcm-logo');
                logoEl.src = d.logo || '';
                logoEl.alt = d.brand || '';

                const st = document.getElementById('nv-gcm-status');
                st.textContent = d.status;
                st.className = 'nv-pill ' + (stCls[d.status] || 'is-info');

                document.getElementById('nv-gcm-id').textContent = d.id;
                document.getElementById('nv-gcm-title').textContent = d.card;
                document.getElementById('nv-gcm-region').textContent = d.region;
                document.getElementById('nv-gcm-email').textContent = d.recipMail;
                document.getElementById('nv-gcm-time').textContent = d.timestamp;
                document.getElementById('nv-gcm-amt').textContent = d.amount;

                if (d.status === 'Delivered') {
                    codeWrap.style.display = '';
                    syncCodeView();
                } else {
                    codeWrap.style.display = 'none';
                }

                if (d.pin && d.status === 'Delivered') {
                    document.getElementById('nv-gcm-pin').textContent = d.pin;
                    pinRow.hidden = false;
                } else {
                    pinRow.hidden = true;
                }

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            } catch (e) {}
        });
    });
})();
</script>
