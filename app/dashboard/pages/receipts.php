<?php

declare(strict_types=1);
/**
 * Receipts & Invoices (app/dashboard/pages/receipts.php)
 * Tight Tostra-style flush table matching Orders & Codes + crisp printable Invoice Preview modal.
 */

$nvReceipts = [];
foreach ($nvCustomerOrders as $o) {
    if (($o['status'] ?? '') !== 'Completed') {
        continue;
    }
    $nvReceipts[] = [
        'inv'    => 'INV-' . substr((string) $o['id'], 4),
        'order'  => (string) $o['id'],
        'item'   => (string) $o['item'],
        'group'  => (string) ($o['group'] ?? $o['service']),
        'date'   => (string) ($o['date_short'] ?? $o['date']),
        'method' => (string) $o['method'],
        'ref'    => (string) $o['ref'],
        'usd'    => (float) $o['usd'],
        'fee'    => (float) ($o['fee'] ?? 0.0),
    ];
}
foreach ($nvCustomerArchiveReceipts as $ar) {
    $nvReceipts[] = $ar;
}

$totalUsd = array_sum(array_column($nvReceipts, 'usd'));
$isConverted = ($nvActiveCur !== 'USD');
$groups = ['All', 'Gift cards', 'Gaming', 'Digital products', 'Connectivity'];
?>

<div class="nv-ov" id="nv-rcp-page">

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-rcp-q" placeholder="Search invoice #, order # or item..." autocomplete="off">
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-link-pill" id="nv-rcp-export">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export CSV
                </button>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Receipt category filter">
            <?php foreach ($groups as $i => $g):
                $cnt = $g === 'All' ? count($nvReceipts) : count(array_filter($nvReceipts, static fn($r) => $r['group'] === $g));
            ?>
                <button
                    type="button"
                    class="nv-mkt-tab<?= $i === 0 ? ' is-active' : '' ?>"
                    data-rcp-grp="<?= htmlspecialchars(strtolower($g), ENT_QUOTES, 'UTF-8') ?>"
                    role="tab"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                >
                    <?= htmlspecialchars($g, ENT_QUOTES, 'UTF-8') ?> <span><?= $cnt ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-rcp-table">
                <thead>
                    <tr>
                        <th>Invoice &amp; item</th>
                        <th>Date</th>
                        <th>Paid with</th>
                        <th class="is-right">Total</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvReceipts as $r):
                        $payload = htmlspecialchars(json_encode($r + [
                            'localTotal' => nv_fmt_local((float) ($r['usd'] + $r['fee'])),
                            'localSub'   => nv_fmt_local((float) $r['usd']),
                            'localFee'   => nv_fmt_local((float) $r['fee']),
                            'usdFmt'     => nv_fmt_usd((float) $r['usd']),
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                        <tr
                            data-rcp-row
                            data-grp="<?= htmlspecialchars(strtolower($r['group']), ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars(strtolower($r['inv'] . ' ' . $r['order'] . ' ' . $r['item'] . ' ' . $r['ref']), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td>
                                <div class="nv-ord-cell">
                                    <span class="nv-ord-ico tone-orange" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l3-2 2 2 3-2 3 2 2-2 3 2V4a2 2 0 0 0-2-2z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="13" y2="12"/></svg>
                                    </span>
                                    <div class="nv-ord-copy">
                                        <b><?= htmlspecialchars($r['item'], ENT_QUOTES, 'UTF-8') ?></b>
                                        <span class="nv-mono"><?= htmlspecialchars($r['inv'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($r['order'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-hide-phone><?= htmlspecialchars($r['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-hide-phone><?= htmlspecialchars($r['method'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="is-right">
                                <b><?= nv_fmt_local((float) $r['usd']) ?></b>
                                <?php if ($isConverted): ?><small><?= nv_fmt_usd((float) $r['usd']) ?></small><?php endif; ?>
                            </td>
                            <td class="is-right">
                                <button type="button" class="nv-rcp-btn" data-rcp-open="<?= $payload ?>">
                                    <span class="nv-rcp-btn__ico" aria-hidden="true"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l3-2 3 2 2-2 2 2 3-2 3 2V2H4z"/><line x1="8" y1="8" x2="16" y2="8"/><line x1="8" y1="12" x2="14" y2="12"/></svg></span>
                                    <span>View receipt</span>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nv-empty" id="nv-rcp-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </span>
            <b>No matching receipts</b>
            <p>Try another invoice number or switch back to all categories.</p>
            <button type="button" class="nv-link-pill" id="nv-rcp-reset" style="margin-top:8px"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>Reset filters</button>
        </div>

        <div class="nv-tablefoot" id="nv-rcp-foot">
            <span id="nv-rcp-info"></span>
            <div class="nv-pager__btns" id="nv-rcp-pager"></div>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        <?= count($nvReceipts) ?> paid receipts totalling <b><?= nv_fmt_local((float) $totalUsd) ?></b><?= $isConverted ? ' (≈ ' . nv_fmt_usd((float) $totalUsd) . ' USD)' : '' ?>.
    </p>

</div>

<?php require dirname(__DIR__) . '/partials/receipt-modal.php'; ?>

<div class="nv-toast" id="nv-rcp-toast" role="status" aria-live="polite"></div>

<script>
(function () {
    'use strict';
    const rows = Array.from(document.querySelectorAll('[data-rcp-row]'));
    const qInput = document.getElementById('nv-rcp-q');
    const grpBtns = Array.from(document.querySelectorAll('button[data-rcp-grp]'));
    const tableEl = document.getElementById('nv-rcp-table');
    const emptyEl = document.getElementById('nv-rcp-empty');
    const footEl = document.getElementById('nv-rcp-foot');
    const infoEl = document.getElementById('nv-rcp-info');
    const pagerEl = document.getElementById('nv-rcp-pager');
    const toast = document.getElementById('nv-rcp-toast');
    let toastTimer;
    const showToast = (msg) => {
        toast.textContent = msg;
        toast.classList.add('is-show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-show'), 2200);
    };

    let curGrp = 'all', curPage = 1;
    const perPage = () => (window.innerWidth >= 1024 ? 8 : 6);

    function render(reset = true) {
        if (reset) curPage = 1;
        const q = (qInput.value || '').trim().toLowerCase();
        const matched = rows.filter((r) => (curGrp === 'all' || r.dataset.grp === curGrp) && (!q || r.dataset.q.includes(q)));
        const per = perPage();
        const pages = Math.max(1, Math.ceil(matched.length / per));
        if (curPage > pages) curPage = pages;
        const start = (curPage - 1) * per, end = start + per;

        rows.forEach((r) => { r.style.display = 'none'; });
        matched.slice(start, end).forEach((r) => { r.style.display = ''; });

        const has = matched.length > 0;
        tableEl.style.display = has ? '' : 'none';
        emptyEl.hidden = has;
        footEl.style.display = has ? '' : 'none';

        if (has) {
            infoEl.innerHTML = `Showing <b>${start + 1}–${Math.min(end, matched.length)}</b> of <b>${matched.length}</b> receipts`;
            pagerEl.innerHTML = '';
            {
                const mk = (lbl, p, dis, act) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'nv-pg' + (act ? ' is-active' : '');
                    b.textContent = lbl;
                    b.disabled = dis;
                    b.addEventListener('click', () => { curPage = p; render(false); });
                    return b;
                };
                pagerEl.appendChild(mk('Prev', curPage - 1, curPage <= 1, false));
                for (let i = 1; i <= pages; i++) pagerEl.appendChild(mk(String(i), i, false, i === curPage));
                pagerEl.appendChild(mk('Next', curPage + 1, curPage >= pages, false));
            }
        }
    }

    grpBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curGrp = b.dataset.rcpGrp;
            grpBtns.forEach((x) => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', x === b ? 'true' : 'false'); });
            render(true);
        });
    });
    qInput.addEventListener('input', () => render(true));
    window.addEventListener('resize', () => render(false));
    document.getElementById('nv-rcp-reset').addEventListener('click', () => {
        qInput.value = '';
        curGrp = 'all';
        grpBtns.forEach((x, i) => { x.classList.toggle('is-active', i === 0); x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'); });
        render(true);
    });
    const rcpData = <?= json_encode($nvReceipts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    document.getElementById('nv-rcp-export').addEventListener('click', () => {
        const csvEsc = (v) => '"' + String(v ?? '').replace(/"/g, '""') + '"';
        const lines = [['Invoice', 'Order', 'Item', 'Group', 'Date', 'Method', 'Reference', 'Amount USD', 'Fee USD'].map(csvEsc).join(',')];
        const filtered = rcpData.filter((r) => {
            const q = (qInput.value || '').trim().toLowerCase();
            return (curGrp === 'all' || String(r.group).toLowerCase() === curGrp) &&
                (!q || (r.inv + ' ' + r.order + ' ' + r.item + ' ' + r.ref).toLowerCase().includes(q));
        });
        filtered.forEach((r) => {
            lines.push([r.inv, r.order, r.item, r.group, r.date, r.method, r.ref, Number(r.usd).toFixed(2), Number(r.fee || 0).toFixed(2)].map(csvEsc).join(','));
        });
        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'nesvra-receipts.csv';
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        window.nvCustomerApi?.dispatch('orders.export', { source: 'receipts', rows: filtered.length, group: curGrp });
        showToast(`Exported ${filtered.length} receipts to CSV`);
    });

    render(true);
})();
</script>
