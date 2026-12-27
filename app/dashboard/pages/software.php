<?php

declare(strict_types=1);
/**
 * Software & Licences (app/dashboard/pages/software.php)
 * Tostra flush table with search, status filter pills (All / Active / Expiring soon),
 * brand SVGs, reveal/copy licence key modal (.nv-qmodal), and printed receipt modal.
 */

require dirname(__DIR__) . '/partials/receipt-modal.php';

$nvSoftwareLicences = [
    [
        'id'      => 'LIC-3904',
        'order'   => 'ORD-8379',
        'inv'     => 'INV-8379',
        'product' => 'Figma Professional, Annual Plan',
        'brand'   => 'Figma',
        'logo'    => '../assets/images/brands/figma.svg',
        'bg'      => '#7C3AED',
        'term'    => 'Team seat (1-year key)',
        'seats'   => '1 Editor seat assigned to ada.okafor@nesvra.example',
        'expiry'  => 'Nov 08, 2027',
        'status'  => 'Active',
        'usd'     => 107.10,
        'fee'     => 0.00,
        'method'  => 'Card ending 4417',
        'ref'     => 'TXN-986599',
        'masked'  => '••••-••••-F4YZ',
        'full'    => 'FGMA-2J8C-F4YZ',
        'portal'  => 'Download Figma Desktop or manage seats at figma.com/settings',
        'steps'   => [
            'Sign in to your Figma workspace as an admin at figma.com.',
            'Open Admin -> Billing -> Plan & Seats and select Apply Promo / Licence Key.',
            'Paste your licence key to activate 1 Professional Editor seat for 12 months.',
        ],
    ],
    [
        'id'      => 'LIC-3896',
        'order'   => 'ORD-8396',
        'inv'     => 'INV-8396',
        'product' => 'NordVPN Complete, 1-Year Subscription',
        'brand'   => 'NordVPN',
        'logo'    => '../assets/images/brands/nordvpn.svg',
        'bg'      => '#2563EB',
        'term'    => '6 devices (1-year key)',
        'seats'   => 'Up to 6 simultaneous devices across desktop & mobile',
        'expiry'  => 'Nov 16, 2027',
        'status'  => 'Active',
        'usd'     => 31.20,
        'fee'     => 0.00,
        'method'  => 'Card ending 4417',
        'ref'     => 'TXN-988632',
        'masked'  => '••••-••••-N3VB',
        'full'    => 'NORD-7P2M-N3VB',
        'portal'  => 'Download apps for Windows, macOS, iOS & Android at my.nordaccount.com',
        'steps'   => [
            'Go to my.nordaccount.com/activate and sign in or create a Nord Account.',
            'Enter your activation code and confirm via the verification email.',
            'Install the NordVPN app on up to 6 devices using the same account.',
        ],
    ],
    [
        'id'      => 'LIC-3842',
        'order'   => 'ORD-8330',
        'inv'     => 'INV-8330',
        'product' => 'Notion Plus, Team Workspace',
        'brand'   => 'Notion',
        'logo'    => '../assets/images/brands/notion.svg',
        'bg'      => '#18181B',
        'term'    => 'Team seat (1-year key)',
        'seats'   => '2 Member seats with unlimited file uploads & version history',
        'expiry'  => 'Dec 14, 2026',
        'status'  => 'Expiring soon',
        'usd'     => 96.00,
        'fee'     => 0.00,
        'method'  => 'USD Wallet',
        'ref'     => 'TXN-983110',
        'masked'  => '••••-••••-Q6DE',
        'full'    => 'NTN1-5B9X-Q6DE',
        'portal'  => 'Manage workspace members and billing at notion.so/my-account',
        'steps'   => [
            'Open your Notion workspace and navigate to Settings & Members -> Billing.',
            'Click Redeem Activation Key under the Plus Plan section.',
            'Assign seats to team members from the Members tab.',
        ],
    ],
    [
        'id'      => 'LIC-3788',
        'order'   => 'ORD-8291',
        'inv'     => 'INV-8291',
        'product' => 'NordVPN Standard, 1-Year Renewal',
        'brand'   => 'NordVPN',
        'logo'    => '../assets/images/brands/nordvpn.svg',
        'bg'      => '#2563EB',
        'term'    => '6 devices (1-year key)',
        'seats'   => 'Up to 6 devices (personal & travel laptop)',
        'expiry'  => 'Dec 06, 2026',
        'status'  => 'Expiring soon',
        'usd'     => 28.50,
        'fee'     => 0.00,
        'method'  => 'USD Wallet',
        'ref'     => 'TXN-981045',
        'masked'  => '••••-••••-K8LP',
        'full'    => 'NORD-4Q9T-K8LP',
        'portal'  => 'Extend your existing Nord Account directly at my.nordaccount.com',
        'steps'   => [
            'Log in to my.nordaccount.com with your existing email.',
            'Select Billing -> Redeem Code and paste this renewal key.',
            'Remaining days are stacked automatically onto your current expiry date.',
        ],
    ],
];

$cntAll      = count($nvSoftwareLicences);
$cntActive   = count(array_filter($nvSoftwareLicences, static fn($s) => $s['status'] === 'Active'));
$cntExpiring = count(array_filter($nvSoftwareLicences, static fn($s) => $s['status'] === 'Expiring soon'));
$isConverted = ($nvActiveCur !== 'USD');

$statusCls = static fn(string $st): string => match ($st) {
    'Active'        => 'is-good',
    'Expiring soon' => 'is-warn',
    default         => 'is-info',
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
    white-space: nowrap;
    transition: background-color .16s ease, color .16s ease;
}
.nv-sn-act:hover { background: #FF8A00; color: #FFFFFF; }
.nv-sn-act.is-data { background: rgba(43, 91, 255, 0.12); color: #2B5BFF; }
.nv-sn-act.is-data:hover { background: #2B5BFF; color: #FFFFFF; }
.nv-sw-keybox {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    background: var(--nv-card-2);
    border: 1.5px solid var(--nv-line);
    margin-bottom: 14px;
}
.nv-sw-keybox code {
    font-family: var(--nv-mono);
    font-size: 14.5px;
    font-weight: 600;
    letter-spacing: 0.04em;
    color: var(--nv-ink);
}
.nv-sw-note {
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    font-size: 12.5px;
    color: var(--nv-ink-2);
    line-height: 1.45;
    margin-bottom: 14px;
}
.nv-sw-steps {
    margin: 0 0 16px;
    padding-left: 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-ink-2);
}
</style>

<div class="nv-ov" id="nv-software-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-sw-q" placeholder="Search software, plan, seat or order ID..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <a href="index.php?page=marketplace&cat=software" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Buy licence</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Licence status filter">
            <?php foreach ([
                ['all',           'All',           $cntAll],
                ['active',        'Active',        $cntActive],
                ['expiring soon', 'Expiring soon', $cntExpiring],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-sw-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-sw-table">
                <thead>
                    <tr>
                        <th>Software &amp; Plan</th>
                        <th>Seats / Term</th>
                        <th>Renewal / Expiry</th>
                        <th>Status</th>
                        <th class="is-right">Amount</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvSoftwareLicences as $s):
                        $rcpPayload = htmlspecialchars(json_encode([
                            'inv'        => $s['inv'],
                            'order'      => $s['order'],
                            'ref'        => $s['ref'],
                            'item'       => $s['product'],
                            'date'       => $s['expiry'],
                            'method'     => $s['method'],
                            'localSub'   => nv_fmt_local((float) $s['usd']),
                            'localFee'   => nv_fmt_local((float) $s['fee']),
                            'localTotal' => nv_fmt_local((float) ($s['usd'] + $s['fee'])),
                        ]), ENT_QUOTES, 'UTF-8');
                        $modalPayload = htmlspecialchars(json_encode([
                            'id'      => $s['id'],
                            'order'   => $s['order'],
                            'product' => $s['product'],
                            'brand'   => $s['brand'],
                            'logo'    => $s['logo'],
                            'bg'      => $s['bg'],
                            'term'    => $s['term'],
                            'seats'   => $s['seats'],
                            'expiry'  => $s['expiry'],
                            'status'  => $s['status'],
                            'masked'  => $s['masked'],
                            'full'    => $s['full'],
                            'portal'  => $s['portal'],
                            'steps'   => $s['steps'],
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-sw-row
                            data-status="<?= htmlspecialchars(strtolower($s['status']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($s['id'] . ' ' . $s['order'] . ' ' . $s['product'] . ' ' . $s['brand'] . ' ' . $s['term']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-brand-sq" style="background:<?= htmlspecialchars($s['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <img src="<?= htmlspecialchars($s['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($s['product'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($s['order'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($s['term'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($s['expiry'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($s['status']) ?>"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $s['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $s['usd']) ?></small><?php endif; ?>
                            </td>
                            <td class="is-right">
                                <div class="nv-sn-actions">
                                    <button type="button" class="nv-sn-act" data-sw-view="<?= $modalPayload ?>">View key</button>
                                    <a href="index.php?page=redemption-help" class="nv-sn-act is-data">Guide</a>
                                    <button type="button" class="nv-link-pill" data-rcp-open="<?= $rcpPayload ?>" style="height:30px;padding:0 12px;font-size:12px">Receipt</button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-sw-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching licences</b>
            <p>Try another software name or switch back to all licences.</p>
            <button type="button" class="nv-link-pill" id="nv-sw-reset" style="margin-top:8px">Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-sw-foot">
            <span id="nv-sw-info"></span>
            <div class="nv-pager__btns" id="nv-sw-pager"></div>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Pricing shown in <?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?>). Keep your licence keys private; seats can be reassigned inside each vendor portal.
    </p>
</div>

<!-- View Licence Key Modal -->
<div class="nv-qmodal" id="nv-sw-modal" aria-hidden="true">
    <div class="nv-qmodal__box is-sw" role="dialog" aria-modal="true" aria-labelledby="nv-sw-mtitle">
        <button type="button" class="nv-qmodal__close" id="nv-sw-mclose" aria-label="Close">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <div class="nv-qmodal__art" id="nv-sw-mart" style="background:#2563EB">
            <span class="nv-qm-contour" aria-hidden="true"></span>
            <img class="nv-qm-logo" id="nv-sw-mlogo" src="" alt="">
        </div>

        <div class="nv-qmodal__body">
            <div class="nv-qmodal__eyebrow" id="nv-sw-meyebrow"></div>
            <h2 id="nv-sw-mtitle"></h2>
            <p class="nv-qmodal__desc" id="nv-sw-mseats"></p>

            <div class="nv-qmodal__label">Licence key</div>
            <div class="nv-sw-keybox">
                <code id="nv-sw-mkey">••••-••••-••••</code>
                <div style="display:flex;gap:6px">
                    <button type="button" class="nv-code-btn" id="nv-sw-mreveal" title="Reveal or hide key" aria-label="Reveal or hide key">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <button type="button" class="nv-code-btn" id="nv-sw-mcopy" title="Copy key" aria-label="Copy key">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                    </button>
                </div>
            </div>

            <div class="nv-sw-note" id="nv-sw-mportal"></div>

            <div class="nv-qmodal__foot" style="flex-wrap:wrap;gap:10px">
                <div>
                    <small>Renewal / Expiry</small>
                    <span id="nv-sw-mexpiry" style="font-size:13.5px;font-weight:600;color:var(--nv-ink)"></span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <select id="nv-sw-wallet" class="nv-mkt-sort" style="height:36px;font-size:12px" aria-label="Pay from wallet"></select>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-sw-rebuy" style="padding:0 14px;height:36px;font-size:12.5px">Renew key</button>
                    <a href="index.php?page=redemption-help" class="nv-link-pill" id="nv-qm-add" style="padding:0 12px;height:36px">Guide</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="nv-toast" id="nv-sw-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows    = Array.from(document.querySelectorAll('[data-sw-row]'));
    const qInput  = document.getElementById('nv-sw-q');
    const stBtns  = Array.from(document.querySelectorAll('button[data-sw-status]'));
    const tableEl = document.getElementById('nv-sw-table');
    const emptyEl = document.getElementById('nv-sw-empty');
    const footEl  = document.getElementById('nv-sw-foot');
    const infoEl  = document.getElementById('nv-sw-info');
    const pagerEl = document.getElementById('nv-sw-pager');
    const toast   = document.getElementById('nv-sw-toast');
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
            infoEl.innerHTML = `Showing <b>${start + 1}-${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> licences`;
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
            curStatus = b.dataset.swStatus;
            stBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));
    document.getElementById('nv-sw-reset').addEventListener('click', () => {
        qInput.value = '';
        curStatus = 'all';
        stBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });

    /* View Licence Key Modal */
    const modal   = document.getElementById('nv-sw-modal');
    const mArt    = document.getElementById('nv-sw-mart');
    const mLogo   = document.getElementById('nv-sw-mlogo');
    const mEye    = document.getElementById('nv-sw-meyebrow');
    const mTitle  = document.getElementById('nv-sw-mtitle');
    const mSeats  = document.getElementById('nv-sw-mseats');
    const mKey    = document.getElementById('nv-sw-mkey');
    const mReveal = document.getElementById('nv-sw-mreveal');
    const mCopy   = document.getElementById('nv-sw-mcopy');
    const mPortal = document.getElementById('nv-sw-mportal');
    const mExpiry = document.getElementById('nv-sw-mexpiry');
    let curItem   = null;
    let isRevealed = false;

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    };
    document.getElementById('nv-sw-mclose').addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    document.querySelectorAll('[data-sw-view]').forEach((btn) => {
        btn.addEventListener('click', () => {
            try {
                curItem = JSON.parse(btn.dataset.swView);
                isRevealed = false;
                mArt.style.background = curItem.bg;
                mLogo.src = curItem.logo;
                mLogo.alt = curItem.brand;
                mEye.textContent = `${curItem.order} · ${curItem.status}`;
                mTitle.textContent = curItem.product;
                mSeats.textContent = curItem.seats;
                mKey.textContent = curItem.masked;
                mPortal.textContent = curItem.portal;
                mExpiry.textContent = curItem.expiry;

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            } catch (e) {}
        });
    });

    const swWalletSel = document.getElementById('nv-sw-wallet');
    const swRebuyBtn  = document.getElementById('nv-sw-rebuy');
    if (swWalletSel && window.nvCustomerWallets) {
        window.nvCustomerWallets.syncSelect(swWalletSel, window.nvCustomerWallets.defaultCode);
    }

    if (swRebuyBtn) {
        swRebuyBtn.addEventListener('click', async () => {
            if (!curItem) return;
            const ws = window.nvCustomerWallets;
            const walCode = swWalletSel ? swWalletSel.value : (ws ? ws.defaultCode : 'NGN');
            const usd = Number(curItem.usd || 0);
            if (ws && !ws.canAfford(usd, walCode)) {
                showToast(`Insufficient balance in ${walCode} wallet`);
                return;
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, walCode) : usd;
            swRebuyBtn.disabled = true;
            try {
                await window.nvCustomerApi?.dispatch('catalog.buy', {
                    division: 'digital-products',
                    product: curItem.product,
                    brand: curItem.brand,
                    amount_usd: usd,
                    wallet: walCode,
                    amount_native: nativeAmt,
                });
                if (ws) {
                    ws.debitUsd(usd, walCode);
                    if (swWalletSel) ws.syncSelect(swWalletSel, walCode);
                }
                showToast(`Renewed ${curItem.product} from ${walCode} wallet`);
                closeModal();
            } catch (err) {
                showToast((err && err.message) || 'Renewal failed');
            } finally {
                swRebuyBtn.disabled = false;
            }
        });
    }

    mReveal.addEventListener('click', () => {
        if (!curItem || !curItem.full) return;
        isRevealed = !isRevealed;
        mKey.textContent = isRevealed ? curItem.full : curItem.masked;
        if (isRevealed) {
            window.nvCustomerApi?.dispatch('codes.reveal', { id: curItem.id, order: curItem.order });
        }
    });

    mCopy.addEventListener('click', async () => {
        if (!curItem || !curItem.full) return;
        try { await navigator.clipboard.writeText(curItem.full); } catch (e) {}
        showToast('Licence key copied to clipboard');
    });

    render(true);
})();
</script>
