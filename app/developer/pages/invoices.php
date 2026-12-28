<?php

declare(strict_types=1);
/**
 * Developer Invoices & Auto-Deduction History Page (app/developer/pages/invoices.php)
 * Single job: plan & overage bills across all 6 states (Due, Overdue, Processing, Paid, Failed, Refunded).
 * Strict rule: Receipt button appears ONLY for Paid invoices.
 * Scoped under .nv-dinv-*. One primary action button.
 */
require dirname(__DIR__, 2) . '/dashboard/partials/receipt-modal.php';

$diE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$diInvoices   = nv_dev_get_invoices();
$diDeductions = is_array($nvDevAutoDeductions ?? null) ? array_values($nvDevAutoDeductions) : [];
$diPrefs      = is_array($nvDevBillingPrefs ?? null) ? $nvDevBillingPrefs : [];
$diProfile    = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$diCurrency   = strtoupper((string) ($nvDevSettlementCurrency ?? 'USD'));
$diCurrencies = is_array($nvDevSupportedCurrencies ?? null) ? $nvDevSupportedCurrencies : [];
$diMeta       = $diCurrencies[$diCurrency] ?? ['code' => $diCurrency, 'symbol' => '$', 'rate' => 1.0, 'decimals' => 2];
$diRate       = max(0.01, (float) ($diMeta['rate'] ?? 1.0));
$diDec        = (int) ($diMeta['decimals'] ?? 2);
$diAutoOn     = !empty($diPrefs['auto_deduct']);
$diFailedDed  = array_values(array_filter($diDeductions, static fn(array $d): bool => strcasecmp((string) ($d['result'] ?? ''), 'Failed') === 0));

$diJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$diBootJson = json_encode([
    'currency' => $diCurrency,
    'symbol'   => (string) ($diMeta['symbol'] ?? '$'),
    'decimals' => $diDec,
    'org'      => (string) ($diProfile['org'] ?? 'Nimbus Labs'),
    'invoices' => array_map(static function (array $inv) use ($diRate, $diDec): array {
        return [
            'id'       => (string) ($inv['id'] ?? ''),
            'period'   => (string) ($inv['period'] ?? ''),
            'requests' => (int) ($inv['requests'] ?? 0),
            'plan'     => round(((float) ($inv['plan_usd'] ?? 0.0)) * $diRate, $diDec),
            'overage'  => round(((float) ($inv['overage_usd'] ?? 0.0)) * $diRate, $diDec),
            'total'    => round(((float) ($inv['usd'] ?? 0.0)) * $diRate, $diDec),
            'due'      => (string) ($inv['due'] ?? ''),
            'date_utc' => (string) ($inv['date_utc'] ?? ''),
            'status'   => (string) ($inv['status'] ?? 'Due'),
        ];
    }, $diInvoices),
], $diJsonFlags) ?: '{}';
?>
<style>
.nv-dinv { display: flex; flex-direction: column; gap: 18px; }
.nv-dinv-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dinv-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dinv-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); }
.nv-dinv-primary { display: inline-flex; align-items: center; height: 40px; padding: 0 18px; border-radius: 999px; border: 0; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dinv-alert { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 13px 16px; border-radius: 14px; border: 1px solid rgba(239,68,68,.3); background: rgba(239,68,68,.08); font-size: 13px; color: var(--nv-ink, #111318); }
.nv-dinv-alert a { color: #b91c1c; font-weight: 700; text-decoration: none; }
html[data-theme="dark"] .nv-dinv-alert a { color: #fca5a5; }
.nv-dinv-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; overflow: hidden; }
.nv-dinv-pad { padding: 18px 20px; }
.nv-dinv-h2 { margin: 0; font-size: 15.5px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dinv-p { margin: 3px 0 0; font-size: 12.5px; color: var(--nv-muted, #626670); }
.nv-dinv-filters { display: flex; flex-wrap: wrap; gap: 6px; padding: 14px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
.nv-dinv-fbtn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: transparent; color: var(--nv-muted, #626670); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-dinv-fbtn.is-active { background: var(--nv-ink, #111318); border-color: var(--nv-ink, #111318); color: #fff; }
.nv-dinv-wrap { overflow-x: auto; }
.nv-dinv-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dinv-tbl th { text-align: left; padding: 11px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); white-space: nowrap; }
.nv-dinv-tbl td { padding: 13px 16px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dinv-tbl tr:last-child td { border-bottom: 0; }
.nv-dinv-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
.nv-dinv-pill { display: inline-flex; align-items: center; height: 23px; padding: 0 9px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
.nv-dinv-pill--paid, .nv-dinv-pill--succeeded { background: rgba(16,185,129,.14); color: #047857; }
.nv-dinv-pill--due, .nv-dinv-pill--processing { background: rgba(43,91,255,.12); color: #1d4ed8; }
.nv-dinv-pill--overdue, .nv-dinv-pill--failed { background: rgba(239,68,68,.13); color: #b91c1c; }
.nv-dinv-pill--refunded { background: var(--nv-surface, #f0f1f4); color: var(--nv-muted, #626670); }
html[data-theme="dark"] .nv-dinv-pill--paid, html[data-theme="dark"] .nv-dinv-pill--succeeded { color: #6ee7b7; }
html[data-theme="dark"] .nv-dinv-pill--due, html[data-theme="dark"] .nv-dinv-pill--processing { color: #93c5fd; }
html[data-theme="dark"] .nv-dinv-pill--overdue, html[data-theme="dark"] .nv-dinv-pill--failed { color: #fca5a5; }
.nv-dinv-btn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.nv-dinv-btn--pay { background: #111318; border-color: #111318; color: #fff; }
.nv-dinv-actions { display: inline-flex; gap: 6px; }
.nv-dinv-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.52); }
.nv-dinv-modal[hidden] { display: none; }
.nv-dinv-dialog { width: 100%; max-width: 460px; border-radius: 18px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); padding: 22px; }
.nv-dinv-toast { position: fixed; right: 20px; bottom: 20px; z-index: 100; padding: 10px 14px; border-radius: 12px; background: #111318; color: #fff; font-size: 12.5px; font-weight: 600; }
.nv-dinv-toast[hidden] { display: none; }
</style>

<div class="nv-dinv">
    <header class="nv-dinv-head">
        <div>
            <h1 class="nv-dinv-title">Invoices</h1>
            <p class="nv-dinv-sub">Monthly plan fees and overage settlements in <strong><?= $diE($diCurrency) ?></strong>. Receipts are issued strictly for paid invoices.</p>
        </div>
        <button type="button" class="nv-dinv-primary" id="nv-dinv-export">Export CSV</button>
    </header>

    <?php if (!empty($diFailedDed)): ?>
        <div class="nv-dinv-alert" role="alert">
            <span><strong>Auto-deduction failed:</strong> <?= $diE($diFailedDed[0]['invoice_id']) ?> could not debit your <?= $diE($diFailedDed[0]['wallet']) ?> wallet (<?= $diE($diFailedDed[0]['reason']) ?>).</span>
            <a href="index.php?page=wallet">Top up wallet &rarr;</a>
        </div>
    <?php endif; ?>

    <!-- Invoices Table (All 6 states; Receipt ONLY for Paid) -->
    <section class="nv-dinv-card">
        <div class="nv-dinv-filters" role="group" aria-label="Filter invoices by status">
            <?php foreach (['All', 'Due', 'Overdue', 'Processing', 'Paid', 'Failed', 'Refunded'] as $st): ?>
                <button type="button" class="nv-dinv-fbtn<?= $st === 'All' ? ' is-active' : '' ?>" data-dinv-filter="<?= $diE($st) ?>"><?= $diE($st) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="nv-dinv-wrap">
            <table class="nv-dinv-tbl">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Period</th>
                        <th>Due date</th>
                        <th>Amount (<?= $diE($diCurrency) ?>)</th>
                        <th>Status</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-dinv-tbody"></tbody>
            </table>
        </div>
    </section>

    <!-- Auto-Deduction Settings & History -->
    <section class="nv-dinv-card">
        <div class="nv-dinv-pad" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;border-bottom:1px solid var(--nv-line,#e8e9ec)">
            <div>
                <h2 class="nv-dinv-h2">Automatic deductions</h2>
                <p class="nv-dinv-p">Charges debit your <strong><?= $diE($diCurrency) ?></strong> order wallet on the 5th of each month. Next scheduled date: <strong><?= $diE($diPrefs['next_billing_date'] ?? 'Jan 05, 2027') ?></strong>.</p>
            </div>
            <label style="display:inline-flex;align-items:center;gap:7px;font-size:13px;font-weight:600;color:var(--nv-ink,#111318);cursor:pointer">
                <input type="checkbox" id="nv-dinv-autodeduct" <?= $diAutoOn ? 'checked' : '' ?>> Auto-deduct enabled
            </label>
        </div>
        <div class="nv-dinv-wrap">
            <table class="nv-dinv-tbl">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Wallet</th>
                        <th>Amount</th>
                        <th>Date (UTC)</th>
                        <th>Result</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($diDeductions as $d): ?>
                        <?php $amtLocal = round(((float) ($d['amount_usd'] ?? 0.0)) * $diRate, $diDec); ?>
                        <tr>
                            <td class="nv-dinv-mono"><?= $diE($d['invoice_id']) ?></td>
                            <td><?= $diE($d['wallet']) ?></td>
                            <td><?= $diE(nv_dev_fmt_currency($amtLocal, $diCurrency)) ?></td>
                            <td class="nv-dinv-mono"><?= $diE(substr((string) $d['date_utc'], 0, 10)) ?></td>
                            <td><span class="nv-dinv-pill nv-dinv-pill--<?= $diE(strtolower((string) $d['result'])) ?>"><?= $diE($d['result']) ?></span></td>
                            <td style="color:var(--nv-muted,#626670)"><?= $diE($d['reason']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-dinv-modal" id="nv-dinv-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dinv-dialog">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h2 class="nv-dinv-h2" id="nv-dinv-mtitle">Invoice details</h2>
            <button type="button" class="nv-dinv-btn" id="nv-dinv-mclose">Close</button>
        </div>
        <div id="nv-dinv-mbody" style="font-size:13px;line-height:1.6;color:var(--nv-ink,#111318)"></div>
    </div>
</div>

<div class="nv-dinv-toast" id="nv-dinv-toast" role="status" aria-live="polite" hidden></div>

<script>
(() => {
    const BOOT = <?= $diBootJson ?>;
    let invoices = Array.isArray(BOOT.invoices) ? BOOT.invoices.slice() : [];
    let statusFilter = 'All';
    const toast = document.getElementById('nv-dinv-toast');
    let toastT = null;

    function fmt(n) {
        return `${BOOT.symbol}${Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: BOOT.decimals, maximumFractionDigits: BOOT.decimals })}`;
    }
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function notify(msg) {
        toast.textContent = msg;
        toast.hidden = false;
        if (toastT) clearTimeout(toastT);
        toastT = setTimeout(() => { toast.hidden = true; }, 2600);
    }

    function render() {
        const rows = invoices.filter((inv) => statusFilter === 'All' || inv.status === statusFilter);
        const tbody = document.getElementById('nv-dinv-tbody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="padding:26px;text-align:center;color:var(--nv-muted,#626670)">No invoices in this state.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((inv) => {
            const st = String(inv.status || 'Due');
            const stLower = st.toLowerCase();
            let actions = `<button type="button" class="nv-dinv-btn" data-di-view="${esc(inv.id)}">View invoice</button>`;
            if (st === 'Paid') {
                actions = `<button type="button" class="nv-dinv-btn" data-di-receipt="${esc(inv.id)}">Receipt</button>` + actions;
            } else if (st === 'Due' || st === 'Overdue' || st === 'Failed') {
                actions = `<button type="button" class="nv-dinv-btn nv-dinv-btn--pay" data-di-pay="${esc(inv.id)}">Pay now</button>` + actions;
            }
            return `<tr>
                <td class="nv-dinv-mono"><strong>${esc(inv.id)}</strong></td>
                <td>${esc(inv.period)}</td>
                <td>${esc(inv.due)}</td>
                <td>${esc(fmt(inv.total))}</td>
                <td><span class="nv-dinv-pill nv-dinv-pill--${esc(stLower)}">${esc(st)}</span></td>
                <td style="text-align:right"><div class="nv-dinv-actions">${actions}</div></td>
            </tr>`;
        }).join('');
    }

    document.querySelectorAll('[data-dinv-filter]').forEach((btn) => {
        btn.addEventListener('click', () => {
            statusFilter = btn.getAttribute('data-dinv-filter');
            document.querySelectorAll('[data-dinv-filter]').forEach((b) => b.classList.toggle('is-active', b === btn));
            render();
        });
    });

    document.getElementById('nv-dinv-tbody').addEventListener('click', async (e) => {
        const payBtn = e.target.closest('[data-di-pay]');
        if (payBtn) {
            const inv = invoices.find((x) => x.id === payBtn.getAttribute('data-di-pay'));
            if (!inv) return;
            inv.status = 'Paid';
            if (window.nvDevApi) await window.nvDevApi.dispatch('billing.pay_invoice', { invoice_id: inv.id, currency: BOOT.currency });
            render();
            notify(`Invoice ${inv.id} paid. Receipt is now available.`);
            return;
        }
        const recBtn = e.target.closest('[data-di-receipt]');
        if (recBtn) {
            const inv = invoices.find((x) => x.id === recBtn.getAttribute('data-di-receipt'));
            if (!inv || inv.status !== 'Paid') return;
            if (typeof window.nvOpenReceipt === 'function') {
                window.nvOpenReceipt({
                    inv: inv.id,
                    order: inv.id,
                    ref: inv.id,
                    item: `API Plan & Usage (${inv.period})`,
                    date: inv.due,
                    method: `${BOOT.currency} order wallet`,
                    localSub: fmt(inv.plan),
                    localFee: fmt(inv.overage),
                    localTotal: fmt(inv.total),
                    billedTo: BOOT.org,
                });
            }
            return;
        }
        const viewBtn = e.target.closest('[data-di-view]');
        if (viewBtn) {
            const inv = invoices.find((x) => x.id === viewBtn.getAttribute('data-di-view'));
            if (!inv) return;
            document.getElementById('nv-dinv-mtitle').textContent = `Invoice ${inv.id}`;
            document.getElementById('nv-dinv-mbody').innerHTML = `
                <p><strong>Period:</strong> ${esc(inv.period)}<br>
                <strong>Status:</strong> ${esc(inv.status)}<br>
                <strong>Due date:</strong> ${esc(inv.due)}<br>
                <strong>Requests billed:</strong> ${Number(inv.requests || 0).toLocaleString()}</p>
                <hr style="border:0;border-top:1px solid var(--nv-line,#e8e9ec);margin:12px 0">
                <p>Plan fee: <strong>${esc(fmt(inv.plan))}</strong><br>
                Usage overage: <strong>${esc(fmt(inv.overage))}</strong><br>
                Total: <strong>${esc(fmt(inv.total))}</strong></p>
                ${inv.status === 'Paid' ? '' : '<p style="font-size:12px;color:var(--nv-muted,#626670)">A payment receipt is generated only after this invoice is marked Paid.</p>'}
            `;
            document.getElementById('nv-dinv-modal').hidden = false;
        }
    });

    document.getElementById('nv-dinv-mclose').addEventListener('click', () => { document.getElementById('nv-dinv-modal').hidden = true; });
    document.getElementById('nv-dinv-modal').addEventListener('click', (e) => { if (e.target.id === 'nv-dinv-modal') e.target.hidden = true; });

    document.getElementById('nv-dinv-autodeduct').addEventListener('change', async (e) => {
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.save_autopay', { enabled: e.target.checked, wallet: BOOT.currency });
        notify(`Auto-deduct ${e.target.checked ? 'enabled' : 'disabled'}.`);
    });

    document.getElementById('nv-dinv-export').addEventListener('click', async () => {
        const header = ['id', 'period', 'due', 'total', 'currency', 'status'];
        const csv = [header.join(',')].concat(invoices.map((r) => [r.id, r.period, r.due, r.total, BOOT.currency, r.status].map((v) => `"${String(v).replace(/"/g, '""')}"`).join(','))).join('\n');
        if (window.nvDevApi) await window.nvDevApi.dispatch('billing.export', { count: invoices.length });
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'nesvra-developer-invoices.csv';
        a.click();
        URL.revokeObjectURL(a.href);
    });

    render();
})();
</script>
