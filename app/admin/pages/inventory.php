<?php

declare(strict_types=1);
/**
 * Admin Encrypted Digital Code Vault (app/admin/pages/inventory.php)
 * Masked listings, audit-logged 30s plaintext reveal, and client-side CSV batch parser/uploader.
 */
$inE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$inProfile  = nv_adm_get_profile();
$inCan      = !empty($inProfile['permissions']['can_manage_catalogue']);
$inRows     = nv_adm_get_inventory();
$inProducts = nv_adm_get_products();

$inAvail    = count(array_filter($inRows, static fn(array $r): bool => ($r['status'] ?? '') === 'Available'));
$inReserved = count(array_filter($inRows, static fn(array $r): bool => ($r['status'] ?? '') === 'Reserved'));
$inLowSkus  = count(array_filter($inProducts, static fn(array $p): bool => stripos((string) ($p['stock_state'] ?? ''), 'low') !== false || ($p['status'] ?? '') === 'Low stock'));

$inSkuMap = [];
foreach ($inProducts as $p) {
    $s = (string) ($p['sku'] ?? '');
    if ($s !== '') {
        $inSkuMap[$s] = (string) ($p['name'] ?? $s);
    }
}

$inPayload = [
    'canManage'  => $inCan,
    'roleLabel'  => (string) ($inProfile['role_label'] ?? 'Read only'),
    'rows'       => array_values($inRows),
    'skuMap'     => $inSkuMap,
    'lowSkuCnt'  => $inLowSkus,
];
$inFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-in { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-in button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-in-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-in-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-in-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-in-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-in-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--in-bg); color: var(--in-fg);
}
.nv-adm-in-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-in-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-in-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.in-tone-emerald { --in-bg: rgba(10, 143, 94, 0.12);  --in-fg: #0a8f5e; }
.in-tone-blue    { --in-bg: rgba(43, 91, 255, 0.12);  --in-fg: #2b5bff; }
.in-tone-amber   { --in-bg: rgba(245, 158, 11, 0.14); --in-fg: #b45309; }
.in-tone-violet  { --in-bg: rgba(123, 92, 250, 0.13); --in-fg: #6d4aff; }
html[data-theme="dark"] .in-tone-emerald { --in-bg: rgba(52, 211, 153, 0.18); --in-fg: #6ee7b7; }
html[data-theme="dark"] .in-tone-blue    { --in-bg: rgba(96, 165, 250, 0.18); --in-fg: #93c5fd; }
html[data-theme="dark"] .in-tone-amber   { --in-bg: rgba(245, 189, 92, 0.18); --in-fg: #f5bd5c; }
html[data-theme="dark"] .in-tone-violet  { --in-bg: rgba(167, 139, 250, 0.18); --in-fg: #c4b5fd; }

.nv-adm-in-bar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
.nv-adm-in-pills { display: flex; gap: 6px; flex-wrap: wrap; }
.nv-adm-in-pill {
    height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-adm-in-pill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-in-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-in-input {
    height: 34px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
    min-width: 210px;
}
html[data-theme="dark"] .nv-adm-in-input { background: var(--nv-card-2); }

.nv-adm-in .nv-table th:first-child, .nv-adm-in .nv-table td:first-child { padding-left: 20px; }
.nv-adm-in .nv-table th:last-child, .nv-adm-in .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-in-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-in-codewrap { display: inline-flex; align-items: center; gap: 6px; flex-wrap: nowrap; }
.nv-adm-in-code {
    font-family: var(--nv-mono); font-size: 12.5px; font-weight: 600;
    padding: 4px 8px; border-radius: 8px; background: var(--nv-card-2); color: var(--nv-ink);
    letter-spacing: 0.02em;
}
.nv-adm-in-code.is-clear {
    background: rgba(245, 158, 11, 0.14); color: #92400e;
    box-shadow: inset 0 0 0 1px rgba(245, 158, 11, 0.4);
}
html[data-theme="dark"] .nv-adm-in-code.is-clear { background: rgba(245, 158, 11, 0.2); color: #fcd34d; }
.nv-adm-in-timer {
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
    color: #b45309; padding: 2px 6px; border-radius: 999px; background: rgba(245, 158, 11, 0.14);
}
html[data-theme="dark"] .nv-adm-in-timer { color: #fcd34d; }
.nv-adm-in-copy {
    height: 24px; padding: 0 7px; border-radius: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer;
}
.nv-adm-in-copy:hover { border-color: var(--nv-ink); color: var(--nv-ink); }
.nv-adm-in-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-in-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-in-modal[hidden] { display: none; }
.nv-adm-in-mbox {
    width: 100%; max-width: 680px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-in-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-in-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-in-ta {
    width: 100%; min-height: 118px; margin-top: 8px; padding: 10px 12px; border-radius: 12px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: var(--nv-mono); font-size: 12px; line-height: 1.5; resize: vertical;
}
html[data-theme="dark"] .nv-adm-in-ta { background: var(--nv-card-2); }
.nv-adm-in-uploadbar {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    margin-top: 12px;
}
.nv-adm-in-sum {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-top: 12px; font-size: 12.5px;
}
.nv-adm-in-prevwrap {
    max-height: 220px; overflow: auto; margin-top: 10px;
    border: 1px solid var(--nv-line); border-radius: 12px;
}
.nv-adm-in-prevtbl { width: 100%; border-collapse: collapse; font-size: 12px; }
.nv-adm-in-prevtbl th, .nv-adm-in-prevtbl td {
    padding: 8px 10px; text-align: left; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-in-prevtbl th {
    position: sticky; top: 0; background: var(--nv-card-2); font-size: 11px; color: var(--nv-muted);
    text-transform: uppercase; letter-spacing: 0.03em;
}
.nv-adm-in-errtxt { color: #be123c; font-weight: 600; font-size: 11.5px; }
html[data-theme="dark"] .nv-adm-in-errtxt { color: #fda4af; }

@media (max-width: 1024px) {
    .nv-adm-in-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .nv-adm-in-kgrid { grid-template-columns: 1fr; }
    .nv-adm-in-input { min-width: 100%; }
}
</style>

<div class="nv-adm-in">
    <?php if (!$inCan): ?>
        <div class="nv-adm-rbac">Read-only vault view for <strong><?= $inE($inProfile['role_label'] ?? 'Read only') ?></strong>. Uploading CSV code batches or revealing encrypted codes requires Operations or Super Admin catalogue permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-in-kgrid" aria-label="Vault summary metrics">
        <article class="nv-adm-in-kcard">
            <div class="nv-adm-in-kcard__top">
                <span class="nv-adm-in-kcard__lbl">Available codes</span>
                <span class="nv-adm-in-kcard__ico in-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <strong class="nv-adm-in-kcard__val" id="in-kpi-avail"><?= number_format($inAvail) ?></strong>
            <span class="nv-adm-in-kcard__sub">Ready for instant fulfilment</span>
        </article>
        <article class="nv-adm-in-kcard">
            <div class="nv-adm-in-kcard__top">
                <span class="nv-adm-in-kcard__lbl">Reserved in-flight</span>
                <span class="nv-adm-in-kcard__ico in-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <strong class="nv-adm-in-kcard__val" id="in-kpi-res"><?= number_format($inReserved) ?></strong>
            <span class="nv-adm-in-kcard__sub">Locked during checkout</span>
        </article>
        <article class="nv-adm-in-kcard">
            <div class="nv-adm-in-kcard__top">
                <span class="nv-adm-in-kcard__lbl">Low-stock SKUs</span>
                <span class="nv-adm-in-kcard__ico in-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-in-kcard__val" id="in-kpi-low"><?= number_format($inLowSkus) ?></strong>
            <span class="nv-adm-in-kcard__sub">Below replenishment alert</span>
        </article>
        <article class="nv-adm-in-kcard">
            <div class="nv-adm-in-kcard__top">
                <span class="nv-adm-in-kcard__lbl">Vault encryption</span>
                <span class="nv-adm-in-kcard__ico in-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            </div>
            <strong class="nv-adm-in-kcard__val">AES-256</strong>
            <span class="nv-adm-in-kcard__sub">GCM at rest &middot; 30s reveal cap</span>
        </article>
    </section>

    <div class="nv-adm-in-bar">
        <div class="nv-adm-in-pills" role="group" aria-label="Filter vault status">
            <?php foreach (['All', 'Available', 'Reserved', 'Redeemed', 'Expired'] as $st): ?>
                <button type="button" class="nv-adm-in-pill<?= $st === 'All' ? ' is-active' : '' ?>" data-in-st="<?= $inE($st) ?>"><?= $inE($st) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="nv-adm-in-tools">
            <input type="search" id="in-search" class="nv-adm-in-input" placeholder="Search SKU, brand, or batch ref">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="in-upload-open" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$inCan ? ' disabled' : '' ?>>+ Upload CSV batch</button>
        </div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Digital code vault</h2>
                <small>All voucher PINs are masked by default. Plaintext reveals require an audit reason and auto-mask after 30 seconds.</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Vault ID / Batch</th>
                        <th>SKU / Brand</th>
                        <th>Encrypted code</th>
                        <th>Cost (USD)</th>
                        <th>Expires</th>
                        <th>Uploaded</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="in-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- CSV Batch Upload Modal -->
<div class="nv-adm-in-modal" id="in-upload-modal" hidden role="dialog" aria-modal="true" aria-labelledby="in-um-title">
    <div class="nv-adm-in-mbox">
        <div class="nv-adm-in-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="in-um-title" style="margin:0;font-size:17px">Upload encrypted CSV batch</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Format: <code class="nv-mono">code,sku,cost_usd,expires</code> (header row optional). All rows are validated before upload.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="in-um-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>

            <div class="nv-adm-in-uploadbar">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                    <label for="in-csv-file" class="nv-pbtn nv-pbtn--ghost" style="height:32px;padding:0 12px;font-size:12px;cursor:pointer;display:inline-flex;align-items:center">Choose CSV file</label>
                    <input type="file" id="in-csv-file" accept=".csv,text/csv" style="position:absolute;width:1px;height:1px;opacity:0;pointer-events:none">
                    <span id="in-csv-fname" style="font-size:12px;color:var(--nv-muted)">Or paste CSV rows below</span>
                </div>
                <div style="display:flex;gap:8px">
                    <input type="text" id="in-batch-ref" class="nv-adm-in-input" style="min-width:150px;height:32px;font-family:var(--nv-mono);font-size:12px" placeholder="Batch ref">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="in-csv-sample" style="height:32px;padding:0 11px;font-size:12px">Load sample</button>
                </div>
            </div>

            <textarea id="in-csv-ta" class="nv-adm-in-ta" placeholder="code,sku,cost_usd,expires&#10;PSN9-AB12-CD34-5678,GM-PSN-50,46.50,2028-12-31&#10;AMZ4-EF56-GH78-9012,GC-AMZ-US,94.00,2030-06-30"></textarea>

            <div class="nv-adm-in-sum" id="in-csv-sum">
                <span class="nv-pill is-info">Paste or select a CSV file to preview</span>
            </div>

            <div class="nv-adm-in-prevwrap" id="in-csv-prevwrap" hidden>
                <table class="nv-adm-in-prevtbl">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Masked preview</th>
                            <th>SKU</th>
                            <th>Cost</th>
                            <th>Expires</th>
                            <th>Validation</th>
                        </tr>
                    </thead>
                    <tbody id="in-csv-prevbody"></tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="in-um-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="in-um-submit" style="height:35px;padding:0 16px;font-size:12.5px" disabled>Upload valid batch</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($inPayload, $inFlags) ?>;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    const skuMap = data.skuMap || {};
    const canManage = !!data.canManage;

    let filter = 'All';
    // Track currently revealed codes: { [id]: { clearCode, remaining, timer } }
    const revealed = {};
    let parsedValid = [];
    let parsedInvalidCount = 0;

    const body = document.getElementById('in-body');
    const modal = document.getElementById('in-upload-modal');
    const csvTa = document.getElementById('in-csv-ta');
    const csvFile = document.getElementById('in-csv-file');
    const batchRefInput = document.getElementById('in-batch-ref');
    const submitBtn = document.getElementById('in-um-submit');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(v) { return '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function maskCode(raw) {
        const s = String(raw || '').trim();
        if (s.length <= 8) return '****-' + s.slice(-4);
        const parts = s.split('-');
        if (parts.length >= 3) {
            return parts[0] + '-' + parts.slice(1, -1).map((p) => '*'.repeat(p.length)).join('-') + '-' + parts[parts.length - 1];
        }
        return s.slice(0, 4) + '-****-****-' + s.slice(-4);
    }
    function statusPill(st) {
        if (st === 'Available') return 'is-good';
        if (st === 'Reserved') return 'is-info';
        if (st === 'Redeemed') return 'is-warn';
        if (st === 'Expired') return 'is-bad';
        return 'is-info';
    }
    function defaultBatchRef() {
        const d = new Date();
        const ym = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
        return 'VBT-' + ym + 'X';
    }

    function updateKpis() {
        document.getElementById('in-kpi-avail').textContent = rows.filter((r) => r.status === 'Available').length.toLocaleString('en-US');
        document.getElementById('in-kpi-res').textContent = rows.filter((r) => r.status === 'Reserved').length.toLocaleString('en-US');
    }

    function hideCode(id) {
        const entry = revealed[id];
        if (!entry) return;
        if (entry.timer) clearInterval(entry.timer);
        delete revealed[id];
        render();
    }

    function startReveal(row, clearCode) {
        hideCode(row.id);
        revealed[row.id] = { clearCode, remaining: 30, timer: null };
        revealed[row.id].timer = setInterval(() => {
            const cur = revealed[row.id];
            if (!cur) return;
            cur.remaining -= 1;
            if (cur.remaining <= 0) {
                hideCode(row.id);
                window.nvAdminUi.toast(row.id + ' auto-masked after 30s.');
                return;
            }
            const tEl = document.querySelector('[data-in-timer="' + CSS.escape(row.id) + '"]');
            if (tEl) tEl.textContent = cur.remaining + 's';
        }, 1000);
        render();
    }

    function render() {
        const q = (document.getElementById('in-search')?.value || '').trim().toLowerCase();
        const filtered = rows.filter((r) => {
            if (filter !== 'All' && r.status !== filter) return false;
            if (q) {
                const hay = (r.id + ' ' + r.sku + ' ' + r.brand + ' ' + r.batch_ref).toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });

        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-in-empty">No vault codes match the selected filter.</td></tr>';
            return;
        }

        body.innerHTML = '';
        filtered.forEach((r) => {
            const rev = revealed[r.id];
            const tr = document.createElement('tr');

            const codeCell = rev
                ? '<div class="nv-adm-in-codewrap">' +
                    '<span class="nv-adm-in-code is-clear">' + esc(rev.clearCode) + '</span>' +
                    '<span class="nv-adm-in-timer" data-in-timer="' + esc(r.id) + '">' + rev.remaining + 's</span>' +
                    '<button type="button" class="nv-adm-in-copy" data-copy-id="' + esc(r.id) + '">Copy</button>' +
                  '</div>'
                : '<span class="nv-adm-in-code">' + esc(r.masked) + '</span>';

            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(r.id) + '</b><div class="nv-adm-in-sub nv-mono">' + esc(r.batch_ref) + '</div></td>' +
                '<td><b class="nv-mono">' + esc(r.sku) + '</b><div class="nv-adm-in-sub">' + esc(r.brand) + '</div></td>' +
                '<td>' + codeCell + '</td>' +
                '<td class="nv-mono">' + esc(fmtUsd(r.cost_usd)) + '</td>' +
                '<td class="nv-mono">' + esc(r.expires) + '</td>' +
                '<td class="nv-mono">' + esc(r.uploaded) + '</td>' +
                '<td><span class="nv-pill ' + statusPill(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn ' + (rev ? 'nv-pbtn--add' : 'nv-pbtn--ghost') + '" data-act-btn style="height:30px;padding:0 13px;font-size:12px"' + (!canManage && !rev ? ' disabled' : '') + '>' + (rev ? 'Hide code' : 'Reveal (audit)') + '</button></td>';

            const copyBtn = tr.querySelector('[data-copy-id]');
            if (copyBtn && rev) {
                copyBtn.addEventListener('click', () => {
                    window.nvAdminUi.copy(rev.clearCode, 'Clear code copied. Auto-masking shortly.');
                });
            }

            tr.querySelector('[data-act-btn]').addEventListener('click', () => {
                if (revealed[r.id]) {
                    hideCode(r.id);
                    return;
                }
                if (!canManage) return;
                window.nvAdminUi.openAuditReasonModal({
                    title: 'Reveal plaintext code ' + r.id + ' (' + r.sku + ')',
                    desc: 'Permanent audit entry will be recorded with your identity and reason. Code auto-masks after 30 seconds.',
                    confirmLabel: 'Reveal & log',
                    onConfirm: async (reason) => {
                        const res = await window.nvAdminApi.dispatch('inventory.reveal', { id: r.id, sku: r.sku, reason });
                        if (!res || !res.ok) {
                            window.nvAdminUi.toast((res && res.error) || 'Failed to reveal code.');
                            return false;
                        }
                        const clear = (res.data && res.data.clear_code) || r.sample_clear_code || r.masked;
                        startReveal(r, clear);
                        window.nvAdminUi.toast(r.id + ' revealed for 30s (audit logged).');
                        return true;
                    },
                });
            });
            body.appendChild(tr);
        });
    }

    function splitCsvLine(line) {
        const out = [];
        let cur = '', inQ = false;
        for (let i = 0; i < line.length; i++) {
            const ch = line[i];
            if (ch === '"') {
                if (inQ && line[i + 1] === '"') { cur += '"'; i++; }
                else inQ = !inQ;
            } else if (ch === ',' && !inQ) {
                out.push(cur.trim()); cur = '';
            } else {
                cur += ch;
            }
        }
        out.push(cur.trim());
        return out;
    }

    function parseAndPreviewCsv() {
        const raw = (csvTa?.value || '').trim();
        const sumEl = document.getElementById('in-csv-sum');
        const prevWrap = document.getElementById('in-csv-prevwrap');
        const prevBody = document.getElementById('in-csv-prevbody');
        parsedValid = [];
        parsedInvalidCount = 0;

        if (!raw) {
            sumEl.innerHTML = '<span class="nv-pill is-info">Paste or select a CSV file to preview</span>';
            prevWrap.hidden = true;
            submitBtn.disabled = true;
            return;
        }

        const lines = raw.split(/\r?\n/).map((l) => l.trim()).filter(Boolean);
        let startIdx = 0;
        if (lines.length && /^code\s*,/i.test(lines[0])) {
            startIdx = 1;
        }

        const seen = new Set();
        const previewRows = [];

        for (let i = startIdx; i < lines.length; i++) {
            const cols = splitCsvLine(lines[i]);
            const lineNo = i + 1;
            const code = (cols[0] || '').trim();
            const sku = (cols[1] || '').trim().toUpperCase();
            const costRaw = (cols[2] || '').trim();
            const expires = (cols[3] || '').trim();
            const cost = Number(costRaw);
            const errs = [];

            if (code.length < 6) errs.push('Code min 6 chars');
            else if (seen.has(code)) errs.push('Duplicate in batch');
            if (!/^[A-Z0-9-]{3,32}$/.test(sku)) errs.push('Invalid SKU');
            if (costRaw === '' || !Number.isFinite(cost) || cost <= 0) errs.push('Invalid cost_usd');
            if (!/^\d{4}-\d{2}-\d{2}$/.test(expires) || Number.isNaN(Date.parse(expires))) errs.push('Use YYYY-MM-DD');

            if (code) seen.add(code);

            if (errs.length === 0) {
                parsedValid.push({ code, masked: maskCode(code), sku, cost_usd: Math.round(cost * 100) / 100, expires });
            } else {
                parsedInvalidCount += 1;
            }
            previewRows.push({ lineNo, masked: code ? maskCode(code) : '-', sku: sku || '-', costRaw: costRaw || '-', expires: expires || '-', errs });
        }

        if (!previewRows.length) {
            sumEl.innerHTML = '<span class="nv-pill is-warn">Header detected, no data rows found</span>';
            prevWrap.hidden = true;
            submitBtn.disabled = true;
            return;
        }

        sumEl.innerHTML =
            '<span class="nv-pill is-good">' + parsedValid.length + ' valid row' + (parsedValid.length === 1 ? '' : 's') + '</span>' +
            (parsedInvalidCount > 0 ? '<span class="nv-pill is-bad">' + parsedInvalidCount + ' invalid (will skip)</span>' : '<span class="nv-pill is-info">0 errors</span>');

        prevBody.innerHTML = previewRows.map((p) =>
            '<tr>' +
                '<td class="nv-mono">' + p.lineNo + '</td>' +
                '<td class="nv-mono">' + esc(p.masked) + '</td>' +
                '<td class="nv-mono">' + esc(p.sku) + '</td>' +
                '<td class="nv-mono">' + esc(p.costRaw) + '</td>' +
                '<td class="nv-mono">' + esc(p.expires) + '</td>' +
                '<td>' + (p.errs.length ? '<span class="nv-adm-in-errtxt">' + esc(p.errs.join(' · ')) + '</span>' : '<span class="nv-pill is-good">Valid</span>') + '</td>' +
            '</tr>'
        ).join('');
        prevWrap.hidden = false;
        submitBtn.disabled = !canManage || parsedValid.length === 0;
    }

    function openUploadModal() {
        batchRefInput.value = defaultBatchRef();
        parseAndPreviewCsv();
        modal.hidden = false;
    }
    function closeUploadModal() { modal.hidden = true; }

    document.querySelectorAll('[data-in-st]').forEach((b) => {
        b.addEventListener('click', () => {
            filter = b.getAttribute('data-in-st');
            document.querySelectorAll('[data-in-st]').forEach((x) => x.classList.toggle('is-active', x === b));
            render();
        });
    });
    document.getElementById('in-search')?.addEventListener('input', render);
    document.getElementById('in-upload-open')?.addEventListener('click', openUploadModal);
    document.getElementById('in-um-close')?.addEventListener('click', closeUploadModal);
    document.getElementById('in-um-cancel')?.addEventListener('click', closeUploadModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeUploadModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeUploadModal(); });

    csvTa?.addEventListener('input', parseAndPreviewCsv);
    csvFile?.addEventListener('change', (e) => {
        const f = e.target.files && e.target.files[0];
        if (!f) return;
        document.getElementById('in-csv-fname').textContent = f.name;
        const reader = new FileReader();
        reader.onload = () => {
            csvTa.value = String(reader.result || '');
            parseAndPreviewCsv();
        };
        reader.readAsText(f);
    });

    document.getElementById('in-csv-sample')?.addEventListener('click', () => {
        csvTa.value =
            'code,sku,cost_usd,expires\n' +
            'PSN9-AB12-CD34-5678,GM-PSN-50,46.50,2028-12-31\n' +
            'AMZ4-EF56-GH78-9012,GC-AMZ-US,94.00,2030-06-30\n' +
            'BAD,gm_bad,-5,not-a-date';
        parseAndPreviewCsv();
    });

    submitBtn?.addEventListener('click', () => {
        if (!canManage || parsedValid.length === 0) return;
        const batchRef = (batchRefInput.value || '').trim() || defaultBatchRef();
        const validSnapshot = parsedValid.slice();
        const skipped = parsedInvalidCount;
        closeUploadModal();

        window.nvAdminUi.openAuditReasonModal({
            title: 'Upload ' + validSnapshot.length + ' encrypted code' + (validSnapshot.length === 1 ? '' : 's') + ' (' + batchRef + ')',
            desc: 'Encrypts codes at rest with AES-256 and logs batch import.' + (skipped > 0 ? ' ' + skipped + ' invalid row(s) skipped.' : ''),
            confirmLabel: 'Upload & encrypt',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('inventory.upload', {
                    batch_ref: batchRef,
                    rows: validSnapshot,
                    skipped_invalid: skipped,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'CSV batch upload failed.');
                    return false;
                }
                const today = new Date().toISOString().slice(0, 10);
                let maxNum = 905;
                rows.forEach((r) => {
                    const m = String(r.id || '').match(/(\d+)$/);
                    if (m) maxNum = Math.max(maxNum, Number(m[1]));
                });
                validSnapshot.forEach((item, idx) => {
                    rows.unshift({
                        id: 'VLT-' + (maxNum + idx + 1),
                        sku: item.sku,
                        brand: skuMap[item.sku] || item.sku,
                        masked: item.masked,
                        sample_clear_code: item.code,
                        cost_usd: item.cost_usd,
                        batch_ref: batchRef,
                        expires: item.expires,
                        status: 'Available',
                        uploaded: today,
                    });
                });
                csvTa.value = '';
                if (csvFile) csvFile.value = '';
                document.getElementById('in-csv-fname').textContent = 'Or paste CSV rows below';
                updateKpis();
                render();
                window.nvAdminUi.toast('Uploaded ' + validSnapshot.length + ' codes to ' + batchRef + '.');
                return true;
            },
        });
    });

    window.addEventListener('beforeunload', () => {
        Object.keys(revealed).forEach((id) => {
            if (revealed[id] && revealed[id].timer) clearInterval(revealed[id].timer);
        });
    });

    updateKpis();
    render();
})();
</script>
