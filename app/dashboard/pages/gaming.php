<?php

declare(strict_types=1);
/**
 * Gaming Purchases (app/dashboard/pages/gaming.php)
 * Tostra flush table with search, status filter pills (All / Delivered / Pending),
 * brand SVGs, reveal/copy code modal (.nv-qmodal), and printed receipt modal.
 */

require dirname(__DIR__) . '/partials/receipt-modal.php';

$nvGamingOrders = [
    [
        'id'       => 'GMG-4821',
        'order'    => 'ORD-8425',
        'inv'      => 'INV-8425',
        'product'  => 'PlayStation Store Gift Card $50',
        'brand'    => 'PlayStation',
        'logo'     => '../assets/images/brands/playstation.svg',
        'bg'       => '#00439C',
        'platform' => 'PS4 / PS5',
        'region'   => 'United States (US)',
        'date'     => 'Nov 24, 2026',
        'status'   => 'Delivered',
        'usd'      => 50.00,
        'fee'      => 0.00,
        'method'   => 'USD Wallet',
        'ref'      => 'TXN-991204',
        'masked'   => '••••-••••-P2GH',
        'full'     => 'PSN5-9C6V-P2GH',
        'steps'    => [
            'Sign in to your PlayStation Network account on PS5, PS4, or store.playstation.com.',
            'Select your profile avatar or open the PlayStation Store sidebar and choose Redeem Codes.',
            'Enter the 12-character code carefully without spaces and confirm to add funds.',
        ],
    ],
    [
        'id'       => 'GMG-4807',
        'order'    => 'ORD-8407',
        'inv'      => 'INV-8407',
        'product'  => 'Steam PC Wallet Code $25',
        'brand'    => 'Steam',
        'logo'     => '../assets/images/brands/steam.svg',
        'bg'       => '#1B2838',
        'platform' => 'PC / Steam',
        'region'   => 'Global (USD)',
        'date'     => 'Nov 20, 2026',
        'status'   => 'Delivered',
        'usd'      => 25.00,
        'fee'      => 0.00,
        'method'   => 'USD Wallet',
        'ref'      => 'TXN-989744',
        'masked'   => '••••-••••-R7QP',
        'full'     => 'STM2-4K8D-R7QP',
        'steps'    => [
            'Open the Steam desktop client and sign in to your Steam account.',
            'Click Games in the top menu bar, then select Redeem a Steam Wallet Code.',
            'Paste your key and click Continue to credit your Steam Wallet immediately.',
        ],
    ],
    [
        'id'       => 'GMG-4794',
        'order'    => 'ORD-8398',
        'inv'      => 'INV-8398',
        'product'  => 'Roblox Digital Credit $20',
        'brand'    => 'Roblox',
        'logo'     => '../assets/images/brands/roblox.svg',
        'bg'       => '#4F46E5',
        'platform' => 'Cross-platform',
        'region'   => 'United States (US)',
        'date'     => 'Nov 17, 2026',
        'status'   => 'Delivered',
        'usd'      => 20.00,
        'fee'      => 0.00,
        'method'   => 'Card ending 4417',
        'ref'      => 'TXN-988910',
        'masked'   => '••••-••••-R8MN',
        'full'     => 'RBLX-7D2Q-R8MN',
        'steps'    => [
            'Visit roblox.com/redeem in a web browser and log in to your Roblox account.',
            'Enter your digital PIN into the Code box and click Redeem.',
            'Convert the added credit into Robux or a Roblox Premium plan from the same page.',
        ],
    ],
    [
        'id'       => 'GMG-4781',
        'order'    => 'ORD-8387',
        'inv'      => 'INV-8387',
        'product'  => 'Epic Games Wallet Top-up $30',
        'brand'    => 'Epic Games',
        'logo'     => '../assets/images/brands/epicgames.svg',
        'bg'       => '#18181B',
        'platform' => 'PC / Epic Launcher',
        'region'   => 'Global (USD)',
        'date'     => 'Nov 12, 2026',
        'status'   => 'Delivered',
        'usd'      => 30.00,
        'fee'      => 0.00,
        'method'   => 'USD Wallet',
        'ref'      => 'TXN-987612',
        'masked'   => '••••-••••-E4KT',
        'full'     => 'EPIC-6M9W-E4KT',
        'steps'    => [
            'Open the Epic Games Launcher or go to epicgames.com/redeem.',
            'Sign in to the account where you want the balance or game content applied.',
            'Enter the 12-character code and click Redeem to confirm.',
        ],
    ],
    [
        'id'       => 'GMG-4769',
        'order'    => 'ORD-8376',
        'inv'      => 'INV-8376',
        'product'  => 'PlayStation Plus Essential, 3 Months',
        'brand'    => 'PlayStation',
        'logo'     => '../assets/images/brands/playstation.svg',
        'bg'       => '#00439C',
        'platform' => 'PS4 / PS5',
        'region'   => 'United Kingdom (UK)',
        'date'     => 'Nov 09, 2026',
        'status'   => 'Pending',
        'usd'      => 24.99,
        'fee'      => 0.00,
        'method'   => 'Card ending 4417',
        'ref'      => 'TXN-986904',
        'masked'   => '••••-••••-PEND',
        'full'     => '',
        'steps'    => [
            'This order is awaiting distributor verification and will appear automatically once issued.',
            'Most gaming vouchers clear within 2 to 5 minutes.',
        ],
    ],
    [
        'id'       => 'GMG-4752',
        'order'    => 'ORD-8354',
        'inv'      => 'INV-8354',
        'product'  => 'Steam PC Wallet Code $50',
        'brand'    => 'Steam',
        'logo'     => '../assets/images/brands/steam.svg',
        'bg'       => '#1B2838',
        'platform' => 'PC / Steam',
        'region'   => 'Europe (EUR)',
        'date'     => 'Oct 29, 2026',
        'status'   => 'Delivered',
        'usd'      => 50.00,
        'fee'      => 0.00,
        'method'   => 'USD Wallet',
        'ref'      => 'TXN-984901',
        'masked'   => '••••-••••-S9VX',
        'full'     => 'STM5-3N7P-S9VX',
        'steps'    => [
            'Open the Steam client and log in to your account.',
            'Go to Games -> Redeem a Steam Wallet Code and enter the code.',
            'Confirm the currency matches your Steam store region before redeeming.',
        ],
    ],
];

$cntAll       = count($nvGamingOrders);
$cntDelivered = count(array_filter($nvGamingOrders, static fn($g) => $g['status'] === 'Delivered'));
$cntPending   = count(array_filter($nvGamingOrders, static fn($g) => $g['status'] === 'Pending'));
$isConverted  = ($nvActiveCur !== 'USD');

$statusCls = static fn(string $st): string => match ($st) {
    'Delivered' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-info',
};
?>
<style>
.nv-sn-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    flex-wrap: nowrap;
    white-space: nowrap;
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
    text-decoration: none;
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-act:hover { background: #FF8A00; color: #FFFFFF; }
.nv-sn-act.is-data { background: rgba(43, 91, 255, 0.12); color: #2B5BFF; }
.nv-sn-act.is-data:hover { background: #2B5BFF; color: #FFFFFF; }
.nv-gm-keybox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    margin-bottom: 16px;
}
.nv-gm-keybox code {
    font-family: var(--nv-mono);
    font-size: 14.5px;
    font-weight: 600;
    letter-spacing: 0.04em;
    color: var(--nv-ink);
}
.nv-gm-steps {
    margin: 0 0 18px;
    padding-left: 18px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-ink-2);
}
</style>

<div class="nv-ov" id="nv-gaming-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-gm-q" placeholder="Search game, brand, platform or order ID..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <a href="index.php?page=marketplace&cat=gaming" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Browse gaming</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Gaming order status filter">
            <?php foreach ([
                ['all',       'All',       $cntAll],
                ['delivered', 'Delivered', $cntDelivered],
                ['pending',   'Pending',   $cntPending],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-gm-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-gm-table">
                <thead>
                    <tr>
                        <th>Product &amp; Brand</th>
                        <th>Platform / Region</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvGamingOrders as $g):
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $g['inv'],
                            'order'      => $g['order'],
                            'ref'        => $g['ref'],
                            'item'       => $g['product'],
                            'date'       => $g['date'],
                            'method'     => $g['method'],
                            'localSub'   => nv_fmt_local((float) $g['usd']),
                            'localFee'   => nv_fmt_local((float) $g['fee']),
                            'localTotal' => nv_fmt_local((float) ($g['usd'] + $g['fee'])),
                        ]), ENT_QUOTES, 'UTF-8');
                        $modalPayload = htmlspecialchars(json_encode([
                            'id'       => $g['id'],
                            'order'    => $g['order'],
                            'product'  => $g['product'],
                            'brand'    => $g['brand'],
                            'logo'     => $g['logo'],
                            'bg'       => $g['bg'],
                            'platform' => $g['platform'],
                            'region'   => $g['region'],
                            'status'   => $g['status'],
                            'masked'   => $g['masked'],
                            'full'     => $g['full'],
                            'steps'    => $g['steps'],
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-gm-row
                            data-status="<?= htmlspecialchars(strtolower($g['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($g['id'] . ' ' . $g['order'] . ' ' . $g['product'] . ' ' . $g['brand'] . ' ' . $g['platform'] . ' ' . $g['region']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-brand-sq" style="background:<?= htmlspecialchars($g['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <img src="<?= htmlspecialchars($g['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($g['product'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($g['order'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($g['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="nv-ord-copy">
                                    <b><?= htmlspecialchars($g['platform'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <span><?= htmlspecialchars($g['region'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($g['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($g['status']) ?>"><?= htmlspecialchars($g['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $g['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $g['usd']) ?></small><?php endif; ?>
                            </td>
                            <td class="is-right">
                                <div class="nv-sn-actions">
                                    <button type="button" class="nv-sn-act" data-gm-view="<?= $modalPayload ?>">View code</button>
                                    <a href="index.php?page=marketplace&cat=gaming" class="nv-sn-act is-data">Buy again</a>
                                    <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcpPayload ?>" style="height:30px;padding:0 12px;font-size:12px">Receipt</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-gm-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching gaming purchases</b>
            <p>Try another title, platform, or reset your status filter.</p>
            <button type="button" class="nv-link-pill" id="nv-gm-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-gm-foot">
            <span id="nv-gm-info"></span>
            <div class="nv-pager__btns" id="nv-gm-pager"></div>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        All amounts are shown in <?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?>). Match your voucher region with your console or PC store account before redeeming.
    </p>
</div>

<!-- View Code Modal -->
<div class="nv-qmodal" id="nv-gm-modal" aria-hidden="true">
    <div class="nv-qmodal__box is-gm" role="dialog" aria-modal="true" aria-labelledby="nv-gm-mtitle">
        <button type="button" class="nv-qmodal__close" id="nv-gm-mclose" aria-label="Close">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-qmodal__art" id="nv-gm-mart" style="background:#00439C">
            <span class="nv-qm-deco nv-qm-deco--dots" aria-hidden="true"></span>
            <img class="nv-qm-logo" id="nv-gm-mlogo" src="" alt="">
        </div>

        <div class="nv-qmodal__body">
            <div class="nv-qmodal__eyebrow" id="nv-gm-meyebrow"></div>
            <h2 id="nv-gm-mtitle"></h2>
            <p class="nv-qmodal__desc" id="nv-gm-mmeta"></p>

            <div class="nv-qmodal__label">Redemption code</div>
            <div class="nv-gm-keybox">
                <code id="nv-gm-mcode">••••-••••-••••</code>
                <div style="display:flex;gap:6px">
                    <button type="button" class="nv-code-btn" id="nv-gm-mreveal" title="Reveal or hide code" aria-label="Reveal or hide code">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button type="button" class="nv-code-btn" id="nv-gm-mcopy" title="Copy code" aria-label="Copy code">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    </button>
                </div>
            </div>

            <div class="nv-qmodal__label">Platform instructions</div>
            <ol class="nv-gm-steps" id="nv-gm-msteps"></ol>

            <div class="nv-qmodal__foot" style="flex-wrap:wrap;gap:10px">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <select id="nv-gm-wallet" class="nv-mkt-sort" style="height:36px;font-size:12px" aria-label="Pay from wallet"></select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-gm-rebuy" style="padding:0 14px;height:36px;font-size:12.5px">Buy again</button>
                </div>
                <a href="index.php?page=redemption-help" class="nv-link-pill" id="nv-qm-add" style="padding:0 14px;height:36px">Redemption help</a>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-gm-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows    = Array.from(document.querySelectorAll('[data-gm-row]'));
    const qInput  = document.getElementById('nv-gm-q');
    const stBtns  = Array.from(document.querySelectorAll('button[data-gm-status]'));
    const tableEl = document.getElementById('nv-gm-table');
    const emptyEl = document.getElementById('nv-gm-empty');
    const footEl  = document.getElementById('nv-gm-foot');
    const infoEl  = document.getElementById('nv-gm-info');
    const pagerEl = document.getElementById('nv-gm-pager');
    const toast   = document.getElementById('nv-gm-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    let curStatus = 'all';
    let curPage   = 1;
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const matched = rows.filter((r) => (curStatus === 'all' || r.dataset.status === curStatus) && (!q || r.dataset.q.includes(q)));
        const per   = perPage();
        const pages = Math.max(1, Math.ceil(matched.length / per));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * per;
        const end   = start + per;

        rows.forEach((r) => { r.style.display = 'none'; });
        matched.slice(start, end).forEach((r) => { r.style.display = ''; });

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        if (has) {
            infoEl.innerHTML = `Showing <b>${start + 1}-${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> purchases`;
            pagerEl.innerHTML = '';
            {
                const mk = (lbl, page, dis, act) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'nv-pg' + (act ? ' is-active' : '');
                    b.textContent = lbl;
                    b.disabled = dis;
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
            curStatus = b.dataset.gmStatus;
            stBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));
    document.getElementById('nv-gm-reset').addEventListener('click', () => {
        qInput.value = '';
        curStatus = 'all';
        stBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });

    /* View Code Modal */
    const modal    = document.getElementById('nv-gm-modal');
    const mArt     = document.getElementById('nv-gm-mart');
    const mLogo    = document.getElementById('nv-gm-mlogo');
    const mEye     = document.getElementById('nv-gm-meyebrow');
    const mTitle   = document.getElementById('nv-gm-mtitle');
    const mMeta    = document.getElementById('nv-gm-mmeta');
    const mCode    = document.getElementById('nv-gm-mcode');
    const mReveal  = document.getElementById('nv-gm-mreveal');
    const mCopy    = document.getElementById('nv-gm-mcopy');
    const mSteps   = document.getElementById('nv-gm-msteps');
    let curItem    = null;
    let isRevealed = false;

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    };
    document.getElementById('nv-gm-mclose').addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    document.querySelectorAll('[data-gm-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                curItem = JSON.parse(btn.dataset.gmView);
                isRevealed = false;
                mArt.style.background = curItem.bg;
                mLogo.src = curItem.logo;
                mLogo.alt = curItem.brand;
                mEye.textContent = `${curItem.order} · ${curItem.status}`;
                mTitle.textContent = curItem.product;
                mMeta.textContent = `${curItem.platform} · ${curItem.region}`;

                const hasCode = Boolean(curItem.full);
                mCode.textContent = hasCode ? curItem.masked : 'Pending delivery';
                mReveal.style.display = hasCode ? '' : 'none';
                mCopy.style.display = hasCode ? '' : 'none';

                mSteps.innerHTML = '';
                (curItem.steps || []).forEach((step) => {
                    const li = document.createElement('li');
                    li.textContent = step;
                    mSteps.appendChild(li);
                });

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            } catch (e) {}
        });
    });

    const gmWalletSel = document.getElementById('nv-gm-wallet');
    const gmRebuyBtn  = document.getElementById('nv-gm-rebuy');
    if (gmWalletSel && window.nvCustomerWallets) {
        window.nvCustomerWallets.syncSelect(gmWalletSel, window.nvCustomerWallets.defaultCode);
    }

    if (gmRebuyBtn) {
        gmRebuyBtn.addEventListener('click', async () => {
            if (!curItem) return;
            const ws = window.nvCustomerWallets;
            const walCode = gmWalletSel ? gmWalletSel.value : (ws ? ws.defaultCode : 'NGN');
            const usd = Number(curItem.usd || 0);
            if (ws && !ws.canAfford(usd, walCode)) {
                showToast(`Insufficient balance in ${walCode} wallet`);
                return;
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, walCode) : usd;
            gmRebuyBtn.disabled = true;
            try {
                await window.nvCustomerApi?.dispatch('catalog.buy', {
                    division: 'gaming',
                    product: curItem.product,
                    brand: curItem.brand,
                    amount_usd: usd,
                    wallet: walCode,
                    amount_native: nativeAmt,
                });
                if (ws) {
                    ws.debitUsd(usd, walCode);
                    if (gmWalletSel) ws.syncSelect(gmWalletSel, walCode);
                }
                showToast(`Purchased ${curItem.product} from ${walCode} wallet`);
                closeModal();
            } catch (err) {
                showToast((err && err.message) || 'Purchase failed');
            } finally {
                gmRebuyBtn.disabled = false;
            }
        });
    }

    mReveal.addEventListener('click', () => {
        if (!curItem || !curItem.full) return;
        isRevealed = !isRevealed;
        mCode.textContent = isRevealed ? curItem.full : curItem.masked;
        if (isRevealed) {
            window.nvCustomerApi?.dispatch('codes.reveal', { id: curItem.id, order: curItem.order });
        }
    });

    mCopy.addEventListener('click', async () => {
        if (!curItem || !curItem.full) return;
        try { await navigator.clipboard.writeText(curItem.full); } catch (e) {}
        showToast('Gaming code copied to clipboard');
    });

    render(true);
})();
</script>
