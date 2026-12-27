<?php

declare(strict_types=1);
/**
 * Compare Plans (app/dashboard/pages/compare.php)
 * Side-by-side eSIM & Data Plan Comparison Matrix using $nvShopComparePlans.
 * Syncs with localStorage: nv_cart_v1.
 */
require dirname(__DIR__) . '/partials/shop-data.php';

$isConverted = ($nvActiveCur !== 'USD');
$curCode     = $nvActiveCur;
$curSymbol   = (string) ($nvCurMeta['symbol'] ?? '$');
$curRate     = (float) ($nvCurMeta['rate'] ?? 1);
$curDecimals = (int) ($nvCurMeta['decimals'] ?? 2);

$planVisuals = [
    'PRD-ESM-EU10' => ['mono' => 'EU', 'bg' => '#2B5BFF'],
    'PRD-ESM-UK5'  => ['mono' => 'UK', 'bg' => '#061B52'],
    'PRD-ESM-US10' => ['mono' => 'US', 'bg' => '#E11D48'],
    'PRD-ESM-GL3'  => ['mono' => 'GL', 'bg' => '#0D9488'],
    'PRD-ESM-AF5'  => ['mono' => 'AF', 'bg' => '#D97706'],
];

$comparePlans = [];
foreach ($nvShopComparePlans as $idx => $p) {
    $vis = $planVisuals[$p['id']] ?? ['mono' => 'ES', 'bg' => '#2B5BFF'];
    $perGbUsd = ($p['gb'] > 0) ? ($p['usd'] / $p['gb']) : $p['usd'];
    $comparePlans[] = array_merge($p, [
        'mono'          => $vis['mono'],
        'bg'            => $vis['bg'],
        'per_gb_usd'    => $perGbUsd,
        'per_gb_local'  => nv_fmt_local($perGbUsd),
        'per_gb_usd_f'  => nv_fmt_usd($perGbUsd),
        'total_local'   => nv_fmt_local((float) $p['usd']),
        'total_usd_f'   => nv_fmt_usd((float) $p['usd']),
        'default_on'    => $idx < 3,
    ]);
}
?>
<style>
.nv-cmp-wrap {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.nv-cmp-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 16px 20px;
}
.nv-cmp-bar__left {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.nv-cmp-bar__title {
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: -0.01em;
}
.nv-cmp-bar__sub {
    font-size: 12.5px;
    color: var(--nv-muted);
}
.nv-cmp-pills {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 0 20px 18px;
}
.nv-cmp-toggle {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 36px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
    transition: background-color .16s ease, border-color .16s ease, color .16s ease, transform .14s ease;
}
.nv-cmp-toggle:hover {
    border-color: var(--nv-accent);
}
.nv-cmp-toggle input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}
.nv-cmp-toggle__dot {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 1.5px solid var(--nv-line-2);
    display: grid;
    place-items: center;
    background: var(--nv-card);
    transition: background-color .16s ease, border-color .16s ease;
}
.nv-cmp-toggle__dot svg {
    width: 10px;
    height: 10px;
    opacity: 0;
    color: #151515;
    transition: opacity .14s ease;
}
.nv-cmp-toggle.is-selected {
    background: var(--nv-accent-soft);
    border-color: var(--nv-accent);
    color: var(--nv-ink);
}
.nv-cmp-toggle.is-selected .nv-cmp-toggle__dot {
    background: var(--nv-accent);
    border-color: var(--nv-accent);
}
.nv-cmp-toggle.is-selected .nv-cmp-toggle__dot svg {
    opacity: 1;
}
.nv-cmp-reset {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 34px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color .16s ease, border-color .16s ease, color .16s ease;
}
.nv-cmp-reset:hover {
    background: var(--nv-card-2);
    border-color: var(--nv-ink-2);
}

.nv-cmp-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.nv-cmp-table {
    width: 100%;
    min-width: 640px;
    border-collapse: collapse;
    table-layout: fixed;
}
.nv-cmp-table th,
.nv-cmp-table td {
    padding: 15px 18px;
    border-bottom: 1px solid var(--nv-line);
    text-align: left;
    vertical-align: middle;
    font-size: 13.5px;
    color: var(--nv-ink);
}
.nv-cmp-table thead th {
    padding: 20px 18px 18px;
    vertical-align: top;
    background: var(--nv-card);
}
.nv-cmp-table tbody tr:last-child td,
.nv-cmp-table tbody tr:last-child th {
    border-bottom: 0;
}
.nv-cmp-feat {
    width: 190px;
    font-size: 12.5px !important;
    font-weight: 600;
    color: var(--nv-muted) !important;
    letter-spacing: 0.01em;
}
.nv-cmp-col-best {
    background: rgba(255, 138, 0, 0.06) !important;
    box-shadow: inset 2px 0 0 rgba(255, 138, 0, 0.35), inset -2px 0 0 rgba(255, 138, 0, 0.35);
}
thead .nv-cmp-col-best {
    box-shadow: inset 2px 2px 0 rgba(255, 138, 0, 0.45), inset -2px 0 0 rgba(255, 138, 0, 0.45);
}
tbody tr:last-child .nv-cmp-col-best {
    box-shadow: inset 2px -2px 0 rgba(255, 138, 0, 0.45), inset -2px 0 0 rgba(255, 138, 0, 0.45);
}
.nv-cmp-planhead {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.nv-cmp-planhead__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    min-height: 24px;
}
.nv-cmp-mono {
    display: inline-grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    color: #ffffff;
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    flex: none;
}
.nv-cmp-best-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 22px;
    padding: 0 9px;
    border-radius: 999px;
    background: #FF8A00;
    color: #151515;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.01em;
    white-space: nowrap;
}
.nv-cmp-planname {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nv-ink);
    line-height: 1.25;
}
.nv-cmp-price {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.nv-cmp-price b {
    font-family: var(--nv-mono);
    font-size: 16px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-cmp-price small {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-cmp-val-strong {
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-cmp-hotspot {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #15803d;
}
html[data-theme="dark"] .nv-cmp-hotspot {
    color: #4ade80;
}
.nv-sn-act {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 16px;
    border: 0;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
    background: rgba(255, 138, 0, 0.14);
    color: #B85D00;
    transition: background-color .16s ease, color .16s ease, transform .14s ease;
}
html[data-theme="dark"] .nv-sn-act {
    color: #FFB04D;
}
.nv-sn-act:hover {
    background: #FF8A00;
    color: #151515;
}
.nv-cmp-col-best .nv-sn-act {
    background: #FF8A00;
    color: #151515;
}
.nv-cmp-col-best .nv-sn-act:hover {
    background: #E67C00;
}
.nv-cmp-empty {
    padding: 40px 22px;
    text-align: center;
    color: var(--nv-muted);
    font-size: 13.5px;
}
</style>

<div class="nv-cmp-wrap" id="nv-cmp-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-cmp-bar">
            <div class="nv-cmp-bar__left">
                <div class="nv-cmp-bar__title">Select up to 3 eSIM plans to compare</div>
                <div class="nv-cmp-bar__sub">
                    Prices shown in <strong><?= htmlspecialchars($curCode, ENT_QUOTES, 'UTF-8') ?></strong>
                    <?php if ($isConverted): ?>
                        (<?= htmlspecialchars($curSymbol . number_format($curRate, $curDecimals), ENT_QUOTES, 'UTF-8') ?> per <?= htmlspecialchars(nv_fmt_usd(1.00), ENT_QUOTES, 'UTF-8') ?>)
                    <?php endif; ?>
                    &middot; <span id="nv-cmp-count">3</span> of 3 selected
                </div>
            </div>
            <button type="button" class="nv-cmp-reset" id="nv-cmp-reset">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                Reset to top 3
            </button>
        </div>

        <div class="nv-cmp-pills" id="nv-cmp-pills" role="group" aria-label="Choose plans to compare">
            <?php foreach ($comparePlans as $p): ?>
                <label class="nv-cmp-toggle <?= $p['default_on'] ? 'is-selected' : '' ?>" data-plan-toggle="<?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="checkbox" value="<?= htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $p['default_on'] ? 'checked' : '' ?>>
                    <span class="nv-cmp-toggle__dot" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <span><?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-cmp-scroll" id="nv-cmp-matrix-wrap"></div>
    </section>
</div>

<div class="nv-toast" id="nv-cmp-toast" role="status" aria-live="polite"></div>

<script>
(() => {
    const PLANS = <?= json_encode($comparePlans, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const CART_SEED = <?= json_encode($nvShopCartSeed, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    const IS_CONVERTED = <?= $isConverted ? 'true' : 'false' ?>;
    const CART_KEY = 'nv_cart_v1';

    const DEFAULT_IDS = PLANS.slice(0, 3).map((p) => p.id);
    let selectedIds = [...DEFAULT_IDS];

    const pillsWrap = document.getElementById('nv-cmp-pills');
    const matrixWrap = document.getElementById('nv-cmp-matrix-wrap');
    const countEl = document.getElementById('nv-cmp-count');
    const resetBtn = document.getElementById('nv-cmp-reset');
    const toastEl = document.getElementById('nv-cmp-toast');
    let toastTimer = null;

    function esc(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function showToast(msg) {
        if (!toastEl) return;
        toastEl.textContent = msg;
        toastEl.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toastEl.classList.remove('is-show'), 2400);
    }

    function syncToggles() {
        countEl.textContent = String(selectedIds.length);
        pillsWrap.querySelectorAll('[data-plan-toggle]').forEach((label) => {
            const id = label.getAttribute('data-plan-toggle');
            const input = label.querySelector('input[type="checkbox"]');
            const active = selectedIds.includes(id);
            label.classList.toggle('is-selected', active);
            if (input) input.checked = active;
        });
    }

    function renderMatrix() {
        const activePlans = selectedIds
            .map((id) => PLANS.find((p) => p.id === id))
            .filter(Boolean);

        if (activePlans.length === 0) {
            matrixWrap.innerHTML = '<div class="nv-cmp-empty">Select at least one eSIM plan above or click <strong>Reset to top 3</strong> to compare.</div>';
            return;
        }

        const headerCols = activePlans.map((p) => `
            <th class="${p.best ? 'nv-cmp-col-best' : ''}">
                <div class="nv-cmp-planhead">
                    <div class="nv-cmp-planhead__top">
                        <span class="nv-cmp-mono" style="background:${esc(p.bg)}">${esc(p.mono)}</span>
                        ${p.best ? '<span class="nv-cmp-best-badge">Best value</span>' : ''}
                    </div>
                    <div class="nv-cmp-planname">${esc(p.name)}</div>
                </div>
            </th>
        `).join('');

        const rows = [
            {
                label: 'Region / Coverage',
                cell: (p) => `<span>${esc(p.region)}</span>`,
            },
            {
                label: 'Data allowance',
                cell: (p) => `<span class="nv-cmp-val-strong">${esc(p.data)}</span>`,
            },
            {
                label: 'Validity',
                cell: (p) => `<span>${esc(p.days)}</span>`,
            },
            {
                label: 'Network speed',
                cell: (p) => `<span>${esc(p.speed)}</span>`,
            },
            {
                label: 'Hotspot sharing',
                cell: (p) => `
                    <span class="nv-cmp-hotspot">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        ${esc(p.hotspot)}
                    </span>
                `,
            },
            {
                label: 'Price per GB',
                cell: (p) => `
                    <div class="nv-cmp-price">
                        <span class="nv-cmp-val-strong" style="font-family:var(--nv-mono)">${esc(p.per_gb_local)}</span>
                        ${IS_CONVERTED ? `<small>${esc(p.per_gb_usd_f)} / GB</small>` : ''}
                    </div>
                `,
            },
            {
                label: 'Total price',
                cell: (p) => `
                    <div class="nv-cmp-price">
                        <b>${esc(p.total_local)}</b>
                        ${IS_CONVERTED ? `<small>USD ${esc(p.total_usd_f)}</small>` : ''}
                    </div>
                `,
            },
            {
                label: '',
                cell: (p) => `
                    <button type="button" class="nv-sn-act" data-add-plan="${esc(p.id)}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        Add to cart
                    </button>
                `,
            },
        ];

        const bodyRows = rows.map((row) => `
            <tr>
                <th scope="row" class="nv-cmp-feat">${esc(row.label)}</th>
                ${activePlans.map((p) => `<td class="${p.best ? 'nv-cmp-col-best' : ''}">${row.cell(p)}</td>`).join('')}
            </tr>
        `).join('');

        matrixWrap.innerHTML = `
            <table class="nv-cmp-table">
                <thead>
                    <tr>
                        <th class="nv-cmp-feat">Specification</th>
                        ${headerCols}
                    </tr>
                </thead>
                <tbody>
                    ${bodyRows}
                </tbody>
            </table>
        `;
    }

    function addPlanToCart(planId) {
        const plan = PLANS.find((p) => p.id === planId);
        if (!plan) return;

        let cart = [];
        try {
            const raw = localStorage.getItem(CART_KEY);
            cart = raw ? JSON.parse(raw) : CART_SEED.map((item) => ({ ...item }));
            if (!Array.isArray(cart)) cart = CART_SEED.map((item) => ({ ...item }));
        } catch (e) {
            cart = CART_SEED.map((item) => ({ ...item }));
        }

        const existing = cart.find((item) => item && item.id === plan.id);
        if (existing) {
            existing.qty = (Number(existing.qty) || 1) + 1;
        } else {
            cart.push({
                id: plan.id,
                name: plan.name + ' Travel eSIM',
                cat: 'eSIM',
                region: plan.region,
                logo: '',
                bg: plan.bg,
                usd: Number(plan.usd),
                qty: 1,
                mono: plan.mono,
            });
        }

        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        } catch (e) {
            // Ignore storage quota errors
        }

        if (window.nvCustomerWallets && typeof window.nvCustomerWallets.syncCartBadge === 'function') {
            window.nvCustomerWallets.syncCartBadge();
        }
        if (window.nvCustomerApi && typeof window.nvCustomerApi.dispatch === 'function') {
            window.nvCustomerApi.dispatch('catalog.add_cart', {
                id: plan.id,
                slug: plan.slug || '',
                name: plan.name + ' Travel eSIM',
                cat: 'eSIM',
                region: plan.region,
                usd: Number(plan.usd),
                qty: 1,
                source: 'compare',
            });
        }

        showToast('Added ' + plan.name + ' (' + plan.total_local + ') to cart');
    }

    pillsWrap.addEventListener('change', (e) => {
        const input = e.target;
        if (!input || input.type !== 'checkbox') return;
        const id = input.value;

        if (input.checked) {
            if (selectedIds.length >= 3) {
                input.checked = false;
                showToast('You can compare up to 3 plans at a time');
                return;
            }
            if (!selectedIds.includes(id)) {
                selectedIds.push(id);
            }
        } else {
            selectedIds = selectedIds.filter((item) => item !== id);
        }

        syncToggles();
        renderMatrix();
    });

    resetBtn.addEventListener('click', () => {
        selectedIds = [...DEFAULT_IDS];
        syncToggles();
        renderMatrix();
        showToast('Reset to top 3 plans');
    });

    matrixWrap.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-add-plan]');
        if (!btn) return;
        addPlanToCart(btn.getAttribute('data-add-plan'));
    });

    syncToggles();
    renderMatrix();
})();
</script>
