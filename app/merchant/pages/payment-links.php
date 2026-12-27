<?php

declare(strict_types=1);
/**
 * Merchant Payment Links (app/merchant/pages/payment-links.php)
 * - 2 Tostra .nv-tabs: Active links | Create payment link
 * - Copy URL, deterministic SVG QR modal, Pause/Resume toggle, and live checkout preview
 */

$tabParam = $_GET['tab'] ?? 'links';
$activeTab = in_array($tabParam, ['links', 'create'], true) ? $tabParam : 'links';

$cntAll    = count($nvMerchantPaymentLinks);
$cntActive = count(array_filter($nvMerchantPaymentLinks, static fn($l) => $l['status'] === 'Active'));
$cntPaused = count(array_filter($nvMerchantPaymentLinks, static fn($l) => $l['status'] === 'Paused'));
?>
<div class="nv-ov" id="nv-mplk-page">

    <nav class="nv-tabs" role="tablist" aria-label="Payment links workspace">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'links' ? ' is-active' : '' ?>" data-mplk-tab="links" role="tab" aria-selected="<?= $activeTab === 'links' ? 'true' : 'false' ?>">
            Active links <span class="nv-tabs__badge" id="nv-mplk-countbadge"><?= $cntAll ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'create' ? ' is-active' : '' ?>" data-mplk-tab="create" role="tab" aria-selected="<?= $activeTab === 'create' ? 'true' : 'false' ?>">
            Create payment link
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Active links -->
    <section class="nv-card nv-card--flush" data-mplk-panel="links"<?= $activeTab === 'links' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mplk-q" placeholder="Search link title, currency or URL..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" id="nv-mplk-gocreate" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Create link</button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Payment link status filter">
            <?php foreach ([
                ['all',    'All',    $cntAll],
                ['active', 'Active', $cntActive],
                ['paused', 'Paused', $cntPaused],
            ] as [$k, $lbl, $cnt]): ?>
                <button type="button"
                    class="nv-mkt-tab<?= $k === 'all' ? ' is-active' : '' ?>"
                    data-mplk-status="<?= $k ?>"
                    role="tab"
                    aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>">
                    <?= $lbl ?> <span class="nv-mkt-tab__n"><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mplk-table">
                <thead>
                    <tr>
                        <th>Payment link</th>
                        <th>Currency &amp; Amount</th>
                        <th class="is-num">Payments</th>
                        <th class="is-num">Collected</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvMerchantPaymentLinks as $lnk):
                        $colStr = nv_fmt_money((float) $lnk['collected'], $lnk['cur']);
                        $amtLabel = ($lnk['type'] === 'Fixed' && $lnk['amount'] !== null)
                            ? nv_fmt_money((float) $lnk['amount'], $lnk['cur'])
                            : 'Customer chooses';
                        $isActive = $lnk['status'] === 'Active';
                        $searchStr = strtolower($lnk['id'] . ' ' . $lnk['title'] . ' ' . $lnk['url'] . ' ' . $lnk['cur']);
                    ?>
                        <tr data-status="<?= $isActive ? 'active' : 'paused' ?>"
                            data-id="<?= htmlspecialchars($lnk['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-search="<?= htmlspecialchars($searchStr, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Payment link">
                                <strong><?= htmlspecialchars($lnk['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:12px;font-family:ui-monospace,Menlo,Consolas,monospace"><?= htmlspecialchars($lnk['url'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Amount">
                                <strong><?= htmlspecialchars($lnk['cur'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <span class="nv-muted"> · <?= htmlspecialchars($amtLabel, ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td data-label="Payments" class="is-num"><?= (int) $lnk['payments'] ?></td>
                            <td data-label="Collected" class="is-num">
                                <strong><?= htmlspecialchars($colStr, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($lnk['cur'] !== 'USD'): ?>
                                    <div class="nv-muted" style="font-size:11px"><?= nv_fmt_local((float) $lnk['usd']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status">
                                <span class="nv-pill nv-mplk-pill <?= $isActive ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($lnk['status'], ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td data-label="Actions" class="is-num">
                                <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end">
                                    <button type="button" class="nv-btn-ghost nv-mplk-copy" data-url="<?= htmlspecialchars($lnk['url'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">Copy URL</button>
                                    <button type="button" class="nv-btn-ghost nv-mplk-qr" data-title="<?= htmlspecialchars($lnk['title'], ENT_QUOTES, 'UTF-8') ?>" data-url="<?= htmlspecialchars($lnk['url'], ENT_QUOTES, 'UTF-8') ?>" style="height:30px;padding:0 10px;font-size:12px">QR</button>
                                    <button type="button" class="nv-btn-ghost nv-mplk-toggle" style="height:30px;padding:0 10px;font-size:12px"><?= $isActive ? 'Pause' : 'Resume' ?></button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-table-empty" id="nv-mplk-empty" hidden>
            <strong>No payment links match your filter</strong>
            <span>Try switching status pills or clearing the search box.</span>
        </div>

        <div class="nv-tablefoot" id="nv-mplk-foot">
            <span class="nv-tablefoot__info" id="nv-mplk-info">Showing 1-<?= $cntAll ?> of <?= $cntAll ?> links</span>
        </div>
    </section>

    <!-- Tab 2: Create payment link -->
    <div data-mplk-panel="create"<?= $activeTab === 'create' ? '' : ' hidden' ?>>
        <div class="nv-rcg-grid">
            <section class="nv-card">
                <h2 class="nv-card__title" style="margin:0 0 4px">Create multi-currency payment link</h2>
                <p class="nv-muted" style="margin:0 0 16px;font-size:13px">Share a hosted checkout link via WhatsApp, email, or social channels. Funds settle straight into the selected currency wallet.</p>

                <form id="nv-mplk-cform" style="display:flex;flex-direction:column;gap:14px">
                    <div>
                        <label class="nv-field__label" for="nv-mplk-title">Link title</label>
                        <input type="text" id="nv-mplk-title" class="nv-input" value="Weekend Gift Card Checkout" required>
                    </div>
                    <div class="nv-fgrid-2">
                        <div>
                            <label class="nv-field__label" for="nv-mplk-cur">Settlement currency</label>
                            <select id="nv-mplk-cur" class="nv-input">
                                <option value="USD" data-sym="$">USD</option>
                                <option value="NGN" data-sym="₦">NGN</option>
                                <option value="EUR" data-sym="€">EUR</option>
                                <option value="GBP" data-sym="£">GBP</option>
                                <option value="GHS" data-sym="GH₵">GHS</option>
                                <option value="KES" data-sym="KSh ">KES</option>
                            </select>
                        </div>
                        <div>
                            <label class="nv-field__label" for="nv-mplk-mode">Pricing mode</label>
                            <select id="nv-mplk-mode" class="nv-input">
                                <option value="Fixed">Fixed amount</option>
                                <option value="Custom">Customer chooses amount</option>
                            </select>
                        </div>
                    </div>
                    <div id="nv-mplk-amt-wrap">
                        <label class="nv-field__label" for="nv-mplk-amt">Fixed checkout amount</label>
                        <input type="number" id="nv-mplk-amt" class="nv-input" min="1" step="0.01" value="50.00">
                    </div>
                    <div>
                        <label class="nv-field__label" for="nv-mplk-note">Customer note (optional)</label>
                        <input type="text" id="nv-mplk-note" class="nv-input" placeholder="Instant digital delivery after payment.">
                    </div>
                </form>
            </section>

            <section class="nv-rcg-navy">
                <div class="nv-rcg-navy__top">
                    <span class="nv-rcg-navy__tag">HOSTED CHECKOUT PREVIEW</span>
                    <span class="nv-pill is-good">Active</span>
                </div>
                <h3 id="nv-mplk-p-title" style="margin:0 0 4px;font-size:18px;font-weight:700;color:var(--nv-ink)">Weekend Gift Card Checkout</h3>
                <div class="nv-muted" style="font-size:12px;font-family:ui-monospace,Menlo,Consolas,monospace;word-break:break-all" id="nv-mplk-p-url">pay.nesvra.example/brightpath/weekend-gift-card</div>

                <div class="nv-rcg-navy__dl" style="margin-top:16px">
                    <div><span>Settlement</span><b id="nv-mplk-p-settle">Settles directly to your USD Business Wallet</b></div>
                </div>

                <div class="nv-rcg-navy__hero">
                    <small>Amount to pay</small>
                    <b id="nv-mplk-p-amt"><?= nv_fmt_local(50) ?></b>
                </div>

                <button type="submit" form="nv-mplk-cform" class="nv-pbtn nv-pbtn--add" style="width:100%;justify-content:center">
                    Create payment link
                </button>
            </section>
        </div>
    </div>
</div>

<!-- QR Code Preview Modal -->
<div class="nv-modal" id="nv-mplk-qrmodal" hidden>
    <div class="nv-modal__backdrop" data-mplk-qrclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-mplk-qrtitle" style="max-width:380px;text-align:center">
        <button type="button" class="nv-modal__close" aria-label="Close QR preview" data-mplk-qrclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <span class="nv-modal__cat">Scan to pay</span>
        <h3 class="nv-modal__title" id="nv-mplk-qrtitle">Payment link QR</h3>
        <div id="nv-mplk-qrbox" style="margin:16px auto;width:196px;height:196px;padding:12px;border-radius:16px;background:#FFFFFF;border:1px solid var(--nv-line);display:grid;place-items:center"></div>
        <div id="nv-mplk-qrurl" style="font-size:11.5px;color:var(--nv-muted);font-family:ui-monospace,Menlo,Consolas,monospace;word-break:break-all;margin-bottom:14px"></div>
        <button type="button" id="nv-mplk-qrcopy" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Copy link</button>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mplk-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mplk-panel]'));
    const line = document.querySelector('#nv-mplk-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }
    const initActive = document.querySelector('#nv-mplk-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));

    function switchTab(target) {
        tabs.forEach((x) => {
            const on = x.dataset.mplkTab === target;
            x.classList.toggle('is-active', on);
            x.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) moveLine(x);
        });
        panels.forEach((p) => { p.hidden = p.dataset.mplkPanel !== target; });
    }
    tabs.forEach((t) => t.addEventListener('click', () => switchTab(t.dataset.mplkTab)));
    document.getElementById('nv-mplk-gocreate').addEventListener('click', () => switchTab('create'));

    // Filter
    const curSymbols = { USD: '$', NGN: '₦', EUR: '€', GBP: '£', GHS: 'GH₵', KES: 'KSh ' };
    const zeroLocal = <?= json_encode(nv_fmt_local(0), JSON_HEX_TAG) ?>;
    const qEl = document.getElementById('nv-mplk-q');
    const pills = Array.from(document.querySelectorAll('[data-mplk-status]'));
    const linkBody = document.querySelector('#nv-mplk-table tbody');
    const emptyEl = document.getElementById('nv-mplk-empty');
    const infoEl = document.getElementById('nv-mplk-info');
    const countBadge = document.getElementById('nv-mplk-countbadge');
    let curStatus = 'all';

    function escHtml(str) {
        return String(str || '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function getRows() {
        return linkBody ? Array.from(linkBody.querySelectorAll('tr')) : [];
    }
    function syncCounts() {
        const rows = getRows();
        if (countBadge) countBadge.textContent = String(rows.length);
        pills.forEach((p) => {
            const k = p.dataset.mplkStatus;
            const n = k === 'all' ? rows.length : rows.filter((r) => r.dataset.status === k).length;
            const span = p.querySelector('.nv-mkt-tab__n');
            if (span) span.textContent = String(n);
        });
    }

    function applyFilter() {
        const rows = getRows();
        const q = (qEl.value || '').trim().toLowerCase();
        let shown = 0;
        rows.forEach((tr) => {
            const ok = (curStatus === 'all' || tr.dataset.status === curStatus) && (!q || (tr.dataset.search || '').includes(q));
            tr.hidden = !ok;
            if (ok) shown++;
        });
        emptyEl.hidden = shown > 0;
        infoEl.textContent = `Showing ${shown} of ${rows.length} links`;
    }
    pills.forEach((p) => {
        p.addEventListener('click', () => {
            pills.forEach((x) => { x.classList.remove('is-active'); x.setAttribute('aria-selected', 'false'); });
            p.classList.add('is-active');
            p.setAttribute('aria-selected', 'true');
            curStatus = p.dataset.mplkStatus;
            applyFilter();
        });
    });
    qEl.addEventListener('input', applyFilter);

    function copyText(txt) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(txt).catch(() => {});
        }
        if (typeof window.nvToast === 'function') {
            window.nvToast('Payment link copied to clipboard.');
        }
    }

    // Deterministic SVG QR preview
    const qrModal = document.getElementById('nv-mplk-qrmodal');
    let curQrUrl = '';
    function qrSvg(seed) {
        let h = 2166136261;
        for (const ch of String(seed)) { h ^= ch.charCodeAt(0); h = Math.imul(h, 16777619); }
        let s = h >>> 0;
        const rnd = () => { s = (Math.imul(s, 1664525) + 1013904223) >>> 0; return s / 4294967296; };
        const n = 21;
        let rects = '';
        const finder = (ox, oy) => {
            rects += `<rect x="${ox}" y="${oy}" width="7" height="7" fill="#061B52"/>`
                + `<rect x="${ox + 1}" y="${oy + 1}" width="5" height="5" fill="#FFFFFF"/>`
                + `<rect x="${ox + 2}" y="${oy + 2}" width="3" height="3" fill="#061B52"/>`;
        };
        for (let y = 0; y < n; y++) {
            for (let x = 0; x < n; x++) {
                const inF = (x < 8 && y < 8) || (x >= n - 8 && y < 8) || (x < 8 && y >= n - 8);
                if (!inF && rnd() > 0.48) rects += `<rect x="${x}" y="${y}" width="1" height="1" fill="#061B52"/>`;
            }
        }
        finder(0, 0); finder(n - 7, 0); finder(0, n - 7);
        return `<svg viewBox="0 0 ${n} ${n}" width="168" height="168" shape-rendering="crispEdges">${rects}</svg>`;
    }

    // Event delegation on table body (handles live-appended rows)
    if (linkBody) {
        linkBody.addEventListener('click', async (e) => {
            const copyBtn = e.target.closest('.nv-mplk-copy');
            if (copyBtn) { copyText(copyBtn.dataset.url || ''); return; }

            const qrBtn = e.target.closest('.nv-mplk-qr');
            if (qrBtn) {
                curQrUrl = qrBtn.dataset.url || '';
                document.getElementById('nv-mplk-qrtitle').textContent = qrBtn.dataset.title || 'Payment link QR';
                document.getElementById('nv-mplk-qrurl').textContent = curQrUrl;
                document.getElementById('nv-mplk-qrbox').innerHTML = qrSvg(curQrUrl);
                qrModal.hidden = false;
                return;
            }

            const toggleBtn = e.target.closest('.nv-mplk-toggle');
            if (toggleBtn) {
                const tr = toggleBtn.closest('tr');
                const pill = tr.querySelector('.nv-mplk-pill');
                const isAct = tr.dataset.status === 'active';
                const nextStatus = isAct ? 'Paused' : 'Active';
                try {
                    if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                        await window.nvMerchantApi.dispatch('payment_links.toggle', {
                            id: tr.dataset.id || '',
                            status: nextStatus,
                        });
                    }
                    tr.dataset.status = isAct ? 'paused' : 'active';
                    pill.textContent = nextStatus;
                    pill.classList.toggle('is-good', !isAct);
                    pill.classList.toggle('is-warn', isAct);
                    toggleBtn.textContent = isAct ? 'Resume' : 'Pause';
                    syncCounts();
                    applyFilter();
                    if (typeof window.nvToast === 'function') {
                        window.nvToast(isAct ? 'Payment link paused.' : 'Payment link resumed.');
                    }
                } catch (err) {
                    if (typeof window.nvToast === 'function') window.nvToast(err.message || 'Unable to update link status.');
                }
            }
        });
    }

    document.querySelectorAll('[data-mplk-qrclose]').forEach((el) => {
        el.addEventListener('click', () => { qrModal.hidden = true; });
    });
    document.getElementById('nv-mplk-qrcopy').addEventListener('click', () => copyText(curQrUrl));

    // Create payment link preview
    const tEl = document.getElementById('nv-mplk-title');
    const cEl = document.getElementById('nv-mplk-cur');
    const mEl = document.getElementById('nv-mplk-mode');
    const aEl = document.getElementById('nv-mplk-amt');
    const aWrap = document.getElementById('nv-mplk-amt-wrap');

    function syncPreview() {
        const title = (tEl.value || 'Payment link').trim();
        const slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'checkout';
        const cOpt = cEl.options[cEl.selectedIndex];
        const sym = cOpt.dataset.sym || '$';
        const isFixed = mEl.value === 'Fixed';
        aWrap.hidden = !isFixed;
        aEl.disabled = !isFixed;
        document.getElementById('nv-mplk-p-title').textContent = title;
        document.getElementById('nv-mplk-p-url').textContent = 'pay.nesvra.example/brightpath/' + slug;
        document.getElementById('nv-mplk-p-amt').textContent = isFixed
            ? sym + (parseFloat(aEl.value) || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
            : 'Customer chooses';
        document.getElementById('nv-mplk-p-settle').textContent = `Settles directly to your ${cOpt.value} Business Wallet`;
    }
    [tEl, cEl, mEl, aEl].forEach((el) => el.addEventListener('input', syncPreview));
    syncPreview();

    document.getElementById('nv-mplk-cform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const title = (tEl.value || 'Payment link').trim();
        const slug = title.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '') || 'checkout';
        const url = 'https://pay.nesvra.example/brightpath/' + slug;
        const cur = cEl.value;
        const sym = curSymbols[cur] || '$';
        const mode = mEl.value;
        const isFixed = mode === 'Fixed';
        const amt = isFixed ? Math.max(1, parseFloat(aEl.value) || 0) : null;
        const note = (document.getElementById('nv-mplk-note').value || '').trim();
        const id = 'PLK-' + Math.floor(5022 + Math.random() * 4500);
        const amtLabel = isFixed ? (sym + amt.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })) : 'Customer chooses';
        const colStr = sym + (cur === 'NGN' || cur === 'KES' ? '0' : '0.00');

        try {
            if (window.nvMerchantApi && typeof window.nvMerchantApi.dispatch === 'function') {
                await window.nvMerchantApi.dispatch('payment_links.create', {
                    id, title, slug, url, currency: cur, type: mode, amount: amt, note,
                });
            }
            if (linkBody) {
                const tr = document.createElement('tr');
                tr.dataset.status = 'active';
                tr.dataset.id = id;
                tr.dataset.search = `${id} ${title} ${url} ${cur}`.toLowerCase();
                const usdSub = cur !== 'USD' ? `<div class="nv-muted" style="font-size:11px">${escHtml(zeroLocal)}</div>` : '';
                tr.innerHTML = `
                    <td data-label="Payment link">
                        <strong>${escHtml(title)}</strong>
                        <div class="nv-muted" style="font-size:12px;font-family:ui-monospace,Menlo,Consolas,monospace">${escHtml(url)}</div>
                    </td>
                    <td data-label="Amount"><strong>${escHtml(cur)}</strong><span class="nv-muted"> · ${escHtml(amtLabel)}</span></td>
                    <td data-label="Payments" class="is-num">0</td>
                    <td data-label="Collected" class="is-num"><strong>${escHtml(colStr)}</strong>${usdSub}</td>
                    <td data-label="Status"><span class="nv-pill nv-mplk-pill is-good">Active</span></td>
                    <td data-label="Actions" class="is-num">
                        <div style="display:inline-flex;align-items:center;gap:6px;justify-content:flex-end">
                            <button type="button" class="nv-btn-ghost nv-mplk-copy" data-url="${escHtml(url)}" style="height:30px;padding:0 10px;font-size:12px">Copy URL</button>
                            <button type="button" class="nv-btn-ghost nv-mplk-qr" data-title="${escHtml(title)}" data-url="${escHtml(url)}" style="height:30px;padding:0 10px;font-size:12px">QR</button>
                            <button type="button" class="nv-btn-ghost nv-mplk-toggle" style="height:30px;padding:0 10px;font-size:12px">Pause</button>
                        </div>
                    </td>`;
                linkBody.prepend(tr);
            }
            curStatus = 'all';
            pills.forEach((x) => {
                const on = x.dataset.mplkStatus === 'all';
                x.classList.toggle('is-active', on);
                x.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            syncCounts();
            applyFilter();
            if (typeof window.nvToast === 'function') {
                window.nvToast(`Payment link "${title}" created.`);
            }
            switchTab('links');
        } catch (err) {
            if (typeof window.nvToast === 'function') window.nvToast(err.message || 'Unable to create payment link.');
        }
    });
})();
</script>
