<?php

declare(strict_types=1);
/**
 * Digital Delivery & Codes (app/dashboard/pages/codes.php)
 * Tight Tostra-style flush table matching Orders:
 * - No extra KPI cards above the table
 * - Search + type filter pills (All / Gift card code / Game key / Licence key)
 * - Masked monospace code chip with Reveal/Hide toggle & one-click Copy + toast
 * - Real brand products & clean security footnote underneath
 */

$nvCodes = [
    ['id' => 'DLV-5421', 'order' => 'ORD-8421', 'product' => 'Amazon Gift Card $50',       'brand' => 'Amazon',      'logo' => '../assets/images/brands/amazon.svg',      'bg' => '#FF9900', 'type' => 'Gift card code', 'date' => 'Nov 24, 2026', 'masked' => '••••-••••-8F2K', 'full' => 'AMZN-9X4L-8F2K', 'status' => 'Delivered', 'guide' => 'Redeem at amazon.com/redeem'],
    ['id' => 'DLV-5407', 'order' => 'ORD-8407', 'product' => 'Steam PC Wallet Code $25',   'brand' => 'Steam',       'logo' => '../assets/images/brands/steam.svg',       'bg' => '#1B2838', 'type' => 'Game key',       'date' => 'Nov 20, 2026', 'masked' => '••••-••••-R7QP', 'full' => 'STM2-4K8D-R7QP', 'status' => 'Delivered', 'guide' => 'Open Steam → Games → Redeem a Wallet Code'],
    ['id' => 'DLV-5396', 'order' => 'ORD-8396', 'product' => 'NordVPN, 1 year licence',    'brand' => 'NordVPN',     'logo' => '../assets/images/brands/nordvpn.svg',     'bg' => '#2563EB', 'type' => 'Licence key',    'date' => 'Nov 16, 2026', 'masked' => '••••-••••-N3VB', 'full' => 'NORD-7P2M-N3VB', 'status' => 'Delivered', 'guide' => 'Activate at my.nordaccount.com'],
    ['id' => 'DLV-5392', 'order' => 'ORD-8392', 'product' => 'Netflix Gift Card $30',      'brand' => 'Netflix',     'logo' => '../assets/images/brands/netflix.svg',     'bg' => '#E50914', 'type' => 'Gift card code', 'date' => 'Nov 14, 2026', 'masked' => '••••-••••-K9WM', 'full' => 'NFLX-6H3T-K9WM', 'status' => 'Delivered', 'guide' => 'Redeem at netflix.com/redeem'],
    ['id' => 'DLV-5379', 'order' => 'ORD-8379', 'product' => 'Figma Pro, 1 year licence',  'brand' => 'Figma',       'logo' => '../assets/images/brands/figma.svg',       'bg' => '#7C3AED', 'type' => 'Licence key',    'date' => 'Nov 08, 2026', 'masked' => '••••-••••-F4YZ', 'full' => 'FGMA-2J8C-F4YZ', 'status' => 'Delivered', 'guide' => 'Apply inside Billing → Promo / Licence'],
    ['id' => 'DLV-5368', 'order' => 'ORD-8368', 'product' => 'Spotify Premium, 3 months',  'brand' => 'Spotify',     'logo' => '../assets/images/brands/spotify.svg',     'bg' => '#1DB954', 'type' => 'Gift card code', 'date' => 'Nov 02, 2026', 'masked' => '••••-••••-S5LX', 'full' => 'SPTF-8N4R-S5LX', 'status' => 'Delivered', 'guide' => 'Redeem at spotify.com/redeem'],
    ['id' => 'DLV-5354', 'order' => 'ORD-8354', 'product' => 'PlayStation Credit $50',     'brand' => 'PlayStation', 'logo' => '../assets/images/brands/playstation.svg', 'bg' => '#00439C', 'type' => 'Game key',       'date' => 'Oct 29, 2026', 'masked' => '••••-••••-P2GH', 'full' => 'PSN5-9C6V-P2GH', 'status' => 'Delivered', 'guide' => 'Open PS Store → Redeem Codes'],
    ['id' => 'DLV-5341', 'order' => 'ORD-8341', 'product' => 'Apple Store Card $25',       'brand' => 'Apple',       'logo' => '../assets/images/brands/apple.svg',       'bg' => '#1D1D1F', 'type' => 'Gift card code', 'date' => 'Oct 21, 2026', 'masked' => '••••-••••-A1ZT', 'full' => 'APPL-3V7K-A1ZT', 'status' => 'Delivered', 'guide' => 'App Store → Profile → Redeem Gift Card'],
    ['id' => 'DLV-5330', 'order' => 'ORD-8330', 'product' => 'Notion Plus, 1 year',        'brand' => 'Notion',      'logo' => '../assets/images/brands/notion.svg',      'bg' => '#18181B', 'type' => 'Licence key',    'date' => 'Oct 14, 2026', 'masked' => '••••-••••-Q6DE', 'full' => 'NTN1-5B9X-Q6DE', 'status' => 'Pending',   'guide' => 'Awaiting carrier delivery confirmation'],
    ['id' => 'DLV-5312', 'order' => 'ORD-8312', 'product' => 'Roblox Digital Credit $10',  'brand' => 'Roblox',      'logo' => '../assets/images/brands/roblox.svg',      'bg' => '#4F46E5', 'type' => 'Game key',       'date' => 'Sep 28, 2026', 'masked' => '••••-••••-R8MN', 'full' => 'RBLX-7D2Q-R8MN', 'status' => 'Expired',   'guide' => 'Code window elapsed, contact support if unused'],
];

$cntAll = count($nvCodes);
$cntGift = count(array_filter($nvCodes, static fn($c) => $c['type'] === 'Gift card code'));
$cntGame = count(array_filter($nvCodes, static fn($c) => $c['type'] === 'Game key'));
$cntLic = count(array_filter($nvCodes, static fn($c) => $c['type'] === 'Licence key'));

$statusCls = static fn(string $st): string => match ($st) {
    'Delivered' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};
?>

<div class="nv-ov" id="nv-codes-page">

    <section class="nv-card nv-card--flush">
        <!-- Integrated Table Head Toolbar -->
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-code-q" placeholder="Search product, order or code ID..." autocomplete="off">
            </div>

            <div class="nv-tablehead__right">
                <a href="index.php?page=marketplace" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Buy more codes</a>
            </div>
        </div>

        <!-- Type Filter Pills -->
        <div class="nv-ord-pills" role="tablist" aria-label="Code type filter">
            <?php foreach ([
                ['all',            'All',            $cntAll],
                ['gift card code', 'Gift card code', $cntGift],
                ['game key',       'Game key',       $cntGame],
                ['licence key',    'Licence key',    $cntLic],
            ] as [$k, $lbl, $cnt]): ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-code-type="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
                >
                    <?= $lbl ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Codes Table (Auto-stacks to cards on mobile) -->
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-code-table">
                <thead>
                    <tr>
                        <th>Product &amp; ID</th>
                        <th>Type</th>
                        <th>Code / PIN</th>
                        <th>Delivered</th>
                        <th>Status</th>
                        <th class="is-right">Guide</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvCodes as $c): ?>
                        <tr
                            data-code-row
                            data-id="<?= htmlspecialchars($c['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-order="<?= htmlspecialchars($c['order'], ENT_QUOTES, 'UTF-8') ?>"
                            data-type="<?= htmlspecialchars(strtolower($c['type']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($c['id'] . ' ' . $c['order'] . ' ' . $c['product'] . ' ' . $c['type']), ENT_QUOTES, 'UTF-8') ?>"
                            data-revealed="0"
                            data-masked="<?= htmlspecialchars($c['masked'], ENT_QUOTES, 'UTF-8') ?>"
                            data-full="<?= htmlspecialchars($c['full'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-brand-sq" style="background:<?= htmlspecialchars($c['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                                        <img src="<?= htmlspecialchars($c['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($c['product'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($c['id'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($c['order'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($c['type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <div class="nv-code-chip">
                                    <code data-code-val><?= htmlspecialchars($c['masked'], ENT_QUOTES, 'UTF-8') ?></code>
                                    <?php if ($c['status'] === 'Delivered'): ?>
                                        <button type="button" class="nv-code-btn" data-code-toggle title="Reveal / hide code" aria-label="Reveal or hide code">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>
                                        <button type="button" class="nv-code-btn" data-code-copy title="Copy code" aria-label="Copy code">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($c['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="nv-pill <?= $statusCls($c['status']) ?>"><?= htmlspecialchars($c['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="is-right">
                                <button type="button" class="nv-attn__go" data-code-guide="<?= htmlspecialchars($c['guide'], ENT_QUOTES, 'UTF-8') ?>" data-code-name="<?= htmlspecialchars($c['product'], ENT_QUOTES, 'UTF-8') ?>">
                                    How to redeem
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-code-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching codes</b>
            <p>Try another search term or switch back to all code types.</p>
            <button type="button" class="nv-link-pill" id="nv-code-reset" style="margin-top:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-code-foot">
            <span id="nv-code-info"></span>
            <div class="nv-pager__btns" id="nv-code-pager"></div>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Codes stay masked until you reveal them. Treat revealed PINs and licence keys like cash and never share them publicly.
    </p>

</div>

<div class="nv-toast" id="nv-code-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows = Array.from(document.querySelectorAll('[data-code-row]'));
    const qInput = document.getElementById('nv-code-q');
    const typeBtns = Array.from(document.querySelectorAll('button[data-code-type]'));
    const tableEl = document.getElementById('nv-code-table');
    const emptyEl = document.getElementById('nv-code-empty');
    const footEl = document.getElementById('nv-code-foot');
    const infoEl = document.getElementById('nv-code-info');
    const pagerEl = document.getElementById('nv-code-pager');
    const toast = document.getElementById('nv-code-toast');
    let toastTimer;

    function showToast(msg) {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    }

    let curType = 'all';
    let curPage = 1;
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const matched = rows.filter((r) => (curType === 'all' || r.dataset.type === curType) && (!q || r.dataset.q.includes(q)));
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
            infoEl.innerHTML = `Showing <b>${start + 1}–${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> items`;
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

    typeBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curType = b.dataset.codeType;
            typeBtns.forEach((x) => {
                x.classList.toggle('is-active', x === b);
                x.setAttribute('aria-selected', x === b ? 'true' : 'false');
            });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));
    document.getElementById('nv-code-reset').addEventListener('click', () => {
        qInput.value = '';
        curType = 'all';
        typeBtns.forEach((x, i) => {
            x.classList.toggle('is-active', i === 0);
            x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
        });
        render(true);
    });

    rows.forEach((row) => {
        const val = row.querySelector('[data-code-val]');
        row.querySelector('[data-code-toggle]')?.addEventListener('click', () => {
            const on = row.dataset.revealed === '1';
            row.dataset.revealed = on ? '0' : '1';
            val.textContent = on ? row.dataset.masked : row.dataset.full;
            row.querySelector('.nv-code-chip')?.classList.toggle('is-open', !on);
            if (!on) {
                window.nvCustomerApi?.dispatch('codes.reveal', { id: row.dataset.id, order: row.dataset.order });
            }
        });
        row.querySelector('[data-code-copy]')?.addEventListener('click', async () => {
            try { await navigator.clipboard.writeText(row.dataset.full); } catch (e) {}
            showToast('Code copied to clipboard');
        });
    });

    document.querySelectorAll('[data-code-guide]').forEach((b) => {
        b.addEventListener('click', () => showToast(`${b.dataset.codeName}: ${b.dataset.codeGuide}`));
    });

    render(true);
})();
</script>
