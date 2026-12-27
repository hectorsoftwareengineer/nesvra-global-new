<?php

declare(strict_types=1);
/**
 * Agent Sales History (app/agent/pages/sales.php)
 * Searchable, filterable by service/branch/status, bulk row checkboxes with CSV export
 * and Flag-for-review modal (#nv-asal-flag-modal), plus global Receipt viewer.
 */
$services = array_values(array_unique(array_column($nvAgentSales, 'service')));
$branches = array_values(array_unique(array_column($nvAgentSales, 'branch')));
$statusCls = static fn(string $s): string => match ($s) {
    'Completed' => 'is-good',
    'Pending'   => 'is-warn',
    default     => 'is-bad',
};
?>

<div class="nv-ov" id="nv-asal-page">
    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:300px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-asal-q" placeholder="Search sale ID, customer, phone..." autocomplete="off">
            </div>

            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                <select id="nv-asal-branch" class="nv-mkt-sort" style="height:38px" aria-label="Filter by branch">
                    <option value="all">All branches</option>
                    <?php foreach ($branches as $br): ?>
                        <option value="<?= htmlspecialchars($br, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($br, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="nv-asal-status" class="nv-mkt-sort" style="height:38px" aria-label="Filter by status">
                    <option value="all">All statuses</option>
                    <option value="Completed">Completed</option>
                    <option value="Pending">Pending</option>
                    <option value="Failed">Failed</option>
                </select>
                <a href="index.php?page=sell" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ New sale</a>
            </div>
        </div>

        <div class="nv-ord-pills" role="tablist" aria-label="Filter sales by service">
            <button type="button" class="nv-mkt-tab is-active" data-asal-svc="all">All <span><?= count($nvAgentSales) ?></span></button>
            <?php foreach ($services as $sv): ?>
                <button type="button" class="nv-mkt-tab" data-asal-svc="<?= htmlspecialchars($sv, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($sv, ENT_QUOTES, 'UTF-8') ?></button>
            <?php endforeach; ?>
        </div>

        <!-- Bulk Action Bar (appears when rows selected) -->
        <div id="nv-asal-bulk" hidden style="align-items:center;justify-content:space-between;gap:12px;padding:10px 20px;background:rgba(43,91,255,0.06);border-top:1px solid var(--nv-line);border-bottom:1px solid var(--nv-line);flex-wrap:wrap">
            <strong style="font-size:13px"><span id="nv-asal-selcnt">0</span> selected</strong>
            <div style="display:flex;gap:8px">
                <button type="button" class="nv-btn-ghost" id="nv-asal-export" style="height:34px;padding:0 12px;font-size:12px">Export selected CSV</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-asal-flagbtn" style="height:34px;padding:0 12px;font-size:12px">Flag for review</button>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-asal-table" data-nv-auto-pager>
                <thead>
                    <tr>
                        <th style="width:36px"><input type="checkbox" id="nv-asal-all" aria-label="Select all sales"></th>
                        <th>Sale &amp; product</th>
                        <th>Customer</th>
                        <th>Branch</th>
                        <th class="is-num">Value</th>
                        <th class="is-num">Commission</th>
                        <th>Status</th>
                        <th class="is-num">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($nvAgentSales as $s):
                        $valStr = nv_fmt_local((float) $s['usd']);
                        $comStr = nv_fmt_local((float) $s['comm']);
                        $qText = strtolower($s['id'] . ' ' . $s['ref'] . ' ' . $s['item'] . ' ' . $s['customer'] . ' ' . $s['recipient'] . ' ' . $s['branch']);
                    ?>
                        <tr
                            data-asal-row
                            data-id="<?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>"
                            data-svc="<?= htmlspecialchars($s['service'], ENT_QUOTES, 'UTF-8') ?>"
                            data-branch="<?= htmlspecialchars($s['branch'], ENT_QUOTES, 'UTF-8') ?>"
                            data-status="<?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?>"
                            data-q="<?= htmlspecialchars($qText, ENT_QUOTES, 'UTF-8') ?>"
                            data-csv="<?= htmlspecialchars($s['id'] . '|' . $s['service'] . '|' . $s['customer'] . '|' . $s['branch'] . '|' . $s['usd'] . '|' . $s['status'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <td><input type="checkbox" class="nv-asal-chk" aria-label="Select <?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>"></td>
                            <td data-label="Sale">
                                <div class="nv-ord-item">
                                    <?= nv_brand_badge_html($s['brand'], 34) ?>
                                    <div class="nv-ord-item__meta">
                                        <strong><?= htmlspecialchars($s['item'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <small><?= htmlspecialchars($s['id'] . ' · ' . $s['date'], ENT_QUOTES, 'UTF-8') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Customer">
                                <strong><?= htmlspecialchars($s['customer'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($s['recipient'], ENT_QUOTES, 'UTF-8') ?></div>
                            </td>
                            <td data-label="Branch"><span class="nv-muted"><?= htmlspecialchars($s['branch'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Value" class="is-num"><strong><?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Commission" class="is-num"><strong style="color:#0A8F5E">+<?= htmlspecialchars($comStr, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td data-label="Status"><span class="nv-pill <?= $statusCls($s['status']) ?>"><?= htmlspecialchars($s['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Receipt" class="is-num">
                                <button type="button"
                                    class="nv-rcp-btn"
                                    data-rcp-open
                                    data-rcp-id="<?= htmlspecialchars($s['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-ref="<?= htmlspecialchars($s['ref'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-date="<?= htmlspecialchars($s['date'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-item="<?= htmlspecialchars($s['item'], ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-method="<?= htmlspecialchars($s['branch'] . ' · Float wallet', ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-total="<?= htmlspecialchars($valStr, ENT_QUOTES, 'UTF-8') ?>"
                                    data-rcp-billed="<?= htmlspecialchars($s['customer'], ENT_QUOTES, 'UTF-8') ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M8 7h8"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
                                    View receipt
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div id="nv-asal-empty" hidden style="padding:28px;text-align:center;color:var(--nv-muted)">No sales match your current filters.</div>
    </section>
</div>

<!-- Flag for Review Modal (#nv-asal-flag-modal) -->
<div class="nv-modal" id="nv-asal-flag-modal" hidden>
    <div class="nv-modal__backdrop" data-asal-fclose></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-asal-ftitle" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close flag modal" data-asal-fclose>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <h3 class="nv-modal__title" id="nv-asal-ftitle" style="margin:0 0 6px">Flag selected sales for review</h3>
        <p class="nv-muted" id="nv-asal-fdesc" style="margin:0 0 14px;font-size:13px">Escalates the selected transactions to NESVRA Agent Support.</p>
        <form id="nv-asal-fform" style="display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-field__label" for="nv-asal-freason">Reason</label>
                <select id="nv-asal-freason" class="nv-input">
                    <option>Customer did not receive value</option>
                    <option>Duplicate debit inquiry</option>
                    <option>Wrong recipient entered</option>
                    <option>Commission calculation mismatch</option>
                </select>
            </div>
            <div>
                <label class="nv-field__label" for="nv-asal-fnote">Notes for support</label>
                <textarea id="nv-asal-fnote" class="nv-input" rows="3" style="height:auto;padding:10px" placeholder="Add context or customer phone details..."></textarea>
            </div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Submit review flag</button>
        </form>
    </div>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-asal-row]'));
    const qInput = document.getElementById('nv-asal-q');
    const brSel = document.getElementById('nv-asal-branch');
    const stSel = document.getElementById('nv-asal-status');
    const allChk = document.getElementById('nv-asal-all');
    const bulkBar = document.getElementById('nv-asal-bulk');
    const selCnt = document.getElementById('nv-asal-selcnt');
    let curSvc = 'all';

    function filter() {
        const q = (qInput.value || '').trim().toLowerCase();
        const br = brSel.value, st = stSel.value;
        let shown = 0;
        rows.forEach((r) => {
            const ok = (curSvc === 'all' || r.dataset.svc === curSvc) && (br === 'all' || r.dataset.branch === br) && (st === 'all' || r.dataset.status === st) && (!q || r.dataset.q.includes(q));
            r.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        document.getElementById('nv-asal-empty').hidden = shown > 0;
    }
    function syncBulk() {
        const checked = rows.filter((r) => r.querySelector('.nv-asal-chk').checked);
        bulkBar.hidden = checked.length === 0;
        bulkBar.style.display = checked.length === 0 ? 'none' : 'flex';
        selCnt.textContent = String(checked.length);
    }

    document.querySelectorAll('[data-asal-svc]').forEach((b) => b.addEventListener('click', () => {
        curSvc = b.dataset.asalSvc;
        document.querySelectorAll('[data-asal-svc]').forEach((x) => x.classList.toggle('is-active', x === b));
        filter();
    }));
    [qInput, brSel, stSel].forEach((el) => el.addEventListener('input', filter));
    allChk.addEventListener('change', () => {
        rows.forEach((r) => { if (r.style.display !== 'none') r.querySelector('.nv-asal-chk').checked = allChk.checked; });
        syncBulk();
    });
    rows.forEach((r) => r.querySelector('.nv-asal-chk').addEventListener('change', syncBulk));

    document.getElementById('nv-asal-export').addEventListener('click', async () => {
        const checked = rows.filter((r) => r.querySelector('.nv-asal-chk').checked);
        if (!checked.length) return;
        const ids = checked.map((r) => r.dataset.id);
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('sales.export', {
                    ids,
                    count: checked.length,
                    format: 'csv',
                    branch: brSel.value,
                    status: stSel.value,
                    service: curSvc,
                });
            }
            const csv = [['Sale ID', 'Service', 'Customer', 'Branch', 'Amount (USD base)', 'Status'], ...checked.map((r) => r.dataset.csv.split('|'))].map((ln) => ln.map((v) => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
            const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' })); a.download = 'agent-sales-export.csv'; a.click();
            if (window.nvToast) window.nvToast(`Exported ${checked.length} selected sale(s) to CSV.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to export sales.', 'bad');
        }
    });

    const fModal = document.getElementById('nv-asal-flag-modal');
    document.getElementById('nv-asal-flagbtn').addEventListener('click', () => {
        const n = rows.filter((r) => r.querySelector('.nv-asal-chk').checked).length;
        document.getElementById('nv-asal-fdesc').textContent = `Escalating ${n} selected sale(s) to NESVRA Agent Support.`;
        fModal.hidden = false;
    });
    document.querySelectorAll('[data-asal-fclose]').forEach((el) => el.addEventListener('click', () => { fModal.hidden = true; }));
    document.getElementById('nv-asal-fform').addEventListener('submit', async (e) => {
        e.preventDefault();
        const checked = rows.filter((r) => r.querySelector('.nv-asal-chk').checked);
        const ids = checked.map((r) => r.dataset.id);
        const reason = document.getElementById('nv-asal-freason').value;
        const note = document.getElementById('nv-asal-fnote').value.trim();
        try {
            if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
                await window.nvAgentApi.dispatch('sales.flag', {
                    ids,
                    reason,
                    note,
                });
            }
            fModal.hidden = true;
            document.getElementById('nv-asal-fnote').value = '';
            rows.forEach((r) => { r.querySelector('.nv-asal-chk').checked = false; });
            allChk.checked = false; syncBulk();
            if (window.nvToast) window.nvToast(`Flagged ${ids.length} selected sale(s) for review.`);
        } catch (err) {
            if (window.nvToast) window.nvToast(err.message || 'Unable to flag sales for review.', 'bad');
        }
    });
})();
</script>
