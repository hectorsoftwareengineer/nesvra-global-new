<?php

declare(strict_types=1);
/**
 * Reorder / Repeat Purchase (app/dashboard/pages/reorder.php)
 * Tight Tostra-style flush table matching Orders, Codes & Receipts.
 */

$nvReorders = [
    ['id' => 'ORD-8421', 'item' => 'Amazon Gift Card $50',      'group' => 'Gift cards',   'recipient' => 'ada.okafor@nesvra.example', 'last' => 'Nov 24, 2026', 'times' => 4, 'usd' => 50.00, 'bg' => '#FF9900', 'logo' => '../assets/images/brands/amazon.svg',      'tone' => 'orange'],
    ['id' => 'ORD-8418', 'item' => 'MTN 5GB Data Bundle',       'group' => 'Connectivity', 'recipient' => '+234 803 551 0912',         'last' => 'Nov 23, 2026', 'times' => 6, 'usd' => 8.50,  'bg' => '',        'logo' => '',                                        'tone' => 'sky'],
    ['id' => 'ORD-8407', 'item' => 'Steam PC Wallet Code $25',  'group' => 'Gaming',       'recipient' => 'ada.okafor@nesvra.example', 'last' => 'Nov 20, 2026', 'times' => 3, 'usd' => 25.00, 'bg' => '#1B2838', 'logo' => '../assets/images/brands/steam.svg',       'tone' => 'blue'],
    ['id' => 'ORD-8401', 'item' => 'IKEDC Prepaid Power',       'group' => 'Bills',        'recipient' => 'Meter 0419-8820-11',        'last' => 'Nov 18, 2026', 'times' => 5, 'usd' => 30.00, 'bg' => '',        'logo' => '',                                        'tone' => 'teal'],
    ['id' => 'ORD-8392', 'item' => 'Netflix Gift Card $30',     'group' => 'Gift cards',   'recipient' => 'kofi.m@example.com',        'last' => 'Nov 14, 2026', 'times' => 2, 'usd' => 30.00, 'bg' => '#E50914', 'logo' => '../assets/images/brands/netflix.svg',     'tone' => 'orange'],
    ['id' => 'ORD-8384', 'item' => 'Airtel Airtime Top-up',     'group' => 'Connectivity', 'recipient' => '+234 802 908 4412',         'last' => 'Nov 10, 2026', 'times' => 7, 'usd' => 10.00, 'bg' => '',        'logo' => '',                                        'tone' => 'emerald'],
    ['id' => 'ORD-8354', 'item' => 'PlayStation Credit $50',    'group' => 'Gaming',       'recipient' => 'ada.okafor@nesvra.example', 'last' => 'Oct 29, 2026', 'times' => 2, 'usd' => 50.00, 'bg' => '#00439C', 'logo' => '../assets/images/brands/playstation.svg', 'tone' => 'blue'],
    ['id' => 'ORD-8341', 'item' => 'Apple Store Card $25',      'group' => 'Gift cards',   'recipient' => 'ada.okafor@nesvra.example', 'last' => 'Oct 21, 2026', 'times' => 3, 'usd' => 25.00, 'bg' => '#1D1D1F', 'logo' => '../assets/images/brands/apple.svg',       'tone' => 'slate'],
];

$groups = ['All', 'Gift cards', 'Gaming', 'Connectivity', 'Bills'];
$isConverted = ($nvActiveCur !== 'USD');

$fallbackSvg = static fn(string $g): string => match ($g) {
    'Connectivity' => '<rect x="6" y="2" width="12" height="20" rx="2.5"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
    'Bills'        => '<path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/>',
    default        => '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5" rx="1"/>',
};
?>

<div class="nv-ov" id="nv-reord-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-ro-q" placeholder="Search previous purchases or recipients..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <select id="nv-ro-wallet" class="nv-mkt-sort" style="height:38px" aria-label="Pay from wallet"></select>
                <a href="index.php?page=marketplace" class="nv-link-pill"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>Browse marketplace</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Reorder category filter">
            <?php foreach ($groups as $i => $g):
                $cnt = $g === 'All' ? count($nvReorders) : count(array_filter($nvReorders, static fn($r) => $r['group'] === $g));
            ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    data-ro-grp="<?= htmlspecialchars(strtolower($g), ENT_QUOTES, 'UTF-8') ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                >
                    <?= htmlspecialchars($g, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-ro-table">
                <thead>
                    <tr>
                        <th>Product &amp; recipient</th>
                        <th>Category</th>
                        <th>Last ordered</th>
                        <th>Times bought</th>
                        <th class="is-right">Price</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvReorders as $r): ?>
                        <tr
                            data-ro-row
                            data-grp="<?= htmlspecialchars(strtolower($r['group']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($r['id'] . ' ' . $r['item'] . ' ' . $r['recipient'] . ' ' . $r['group']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <?php if ($r['logo'] !== ''): ?>
                                        <span class="nv-brand-sq" style="background:<?= htmlspecialchars($r['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                            <img src="<?= htmlspecialchars($r['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        </span>
                                    <?php else: ?>
                                        <span class="nv-ord-ico tone-<?= htmlspecialchars($r['tone'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= $fallbackSvg($r['group']) ?></svg>
                                        </span>
                                    <?php endif; ?>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($r['item'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-ord-recip" style="font-size:12px"><?= htmlspecialchars($r['recipient'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($r['group'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($r['last'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><span class="nv-mono"><?= (int) $r['times'] ?>&times;</span></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $r['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $r['usd']) ?></small><?php endif; ?>
                            </td>
                            <td class="is-right">
                                <button
                                    type="button"
                                    class="nv-pbtn nv-pbtn--add"
                                    data-ro-id="<?= htmlspecialchars($r['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-ro-usd="<?= htmlspecialchars(number_format((float) $r['usd'], 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>"
                                    data-ro-buy="<?= htmlspecialchars($r['item'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-ro-price="<?= htmlspecialchars(nv_fmt_local((float) $r['usd']), ENT_QUOTES, 'UTF-8') ?>"
                                    style="height:32px;padding:0 14px;font-size:12px"
                                >
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
                                    Reorder
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-ro-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No previous orders match</b>
            <p>Try another keyword or clear your category filter.</p>
            <button type="button" class="nv-link-pill" id="nv-ro-reset" style="margin-top:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-ro-foot">
            <span id="nv-ro-info"></span>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Reordering adds the same item and recipient to your cart. Prices update automatically to current rates before you pay.
    </p>

</div>

<div class="nv-toast" id="nv-ro-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows = Array.from(document.querySelectorAll('[data-ro-row]'));
    const qInput = document.getElementById('nv-ro-q');
    const grpBtns = Array.from(document.querySelectorAll('button[data-ro-grp]'));
    const tableEl = document.getElementById('nv-ro-table');
    const emptyEl = document.getElementById('nv-ro-empty');
    const footEl = document.getElementById('nv-ro-foot');
    const infoEl = document.getElementById('nv-ro-info');
    const toast = document.getElementById('nv-ro-toast');
    let toastTimer, curGrp = 'all';

    const showToast = (msg) => {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    };

    function render() {
        const q = (qInput.value || '').trim().toLowerCase();
        let shown = 0;
        rows.forEach((r) => {
            const ok = (curGrp === 'all' || r.dataset.grp === curGrp) && (!q || r.dataset.q.includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        tableEl.style.display = shown > 0 ? '' : 'none';
        emptyEl.hidden = shown > 0;
        footEl.style.display = shown > 0 ? '' : 'none';
        infoEl.innerHTML = `Showing <b>${shown}</b> repeat purchases`;
    }

    grpBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curGrp = b.dataset.roGrp;
            grpBtns.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
            render();
        });
    });
    qInput.addEventListener('input', render);
    document.getElementById('nv-ro-reset').addEventListener('click', () => {
        qInput.value = ''; curGrp = 'all';
        grpBtns.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        render();
    });
    const roWalletSel = document.getElementById('nv-ro-wallet');
    if (roWalletSel && window.nvCustomerWallets) {
        window.nvCustomerWallets.syncSelect(roWalletSel, window.nvCustomerWallets.defaultCode);
    }
    document.querySelectorAll('[data-ro-buy]').forEach((b) => {
        b.addEventListener('click', () => {
            const usd = Number(b.dataset.roUsd || 0);
            const code = roWalletSel ? roWalletSel.value : (window.nvCustomerWallets?.defaultCode || 'NGN');
            const ws = window.nvCustomerWallets;
            if (ws && !ws.canAfford(usd, code)) {
                showToast(`Insufficient balance in ${code} wallet`);
                return;
            }
            if (ws) {
                ws.debitUsd(usd, code);
                if (roWalletSel) ws.syncSelect(roWalletSel, code);
            }
            const nativeAmt = ws ? ws.nativeFromUsd(usd, code) : usd;
            window.nvCustomerApi?.dispatch('orders.reorder', {
                order_id: b.dataset.roId,
                item: b.dataset.roBuy,
                usd,
                wallet: code,
                native_amount: nativeAmt,
            });
            showToast(`Reordered ${b.dataset.roBuy} from ${code} wallet (${ws ? ws.fmtNative(nativeAmt, code) : b.dataset.roPrice})`);
        });
    });
    render();
})();
</script>
