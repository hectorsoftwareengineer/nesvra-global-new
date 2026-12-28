<?php

declare(strict_types=1);
/**
 * Ops Live Transaction Monitor (app/ops/pages/monitor.php)
 * Cross-channel stream hydrated via nv_ops_get_transactions() with filtering,
 * quick inspect modal, CSV export, and 1-click jump to Investigation.
 */

$mnE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mnTxns = nv_ops_get_transactions();
$mnTotal = count($mnTxns);
$mnDelivered = count(array_filter($mnTxns, static fn(array $t): bool => $t['status'] === 'Delivered'));
$mnUnknownTimeout = count(array_filter($mnTxns, static fn(array $t): bool => in_array($t['status'], ['Unknown', 'Timeout'], true)));
$mnVolume = (float) array_sum(array_map(static fn(array $t): float => (float) ($t['amount_usd'] ?? 0), $mnTxns));

$mnChannels = ['All', 'Customer', 'Agent', 'Merchant', 'Corporate', 'Partner', 'API'];
$mnStatuses = ['All', 'Delivered', 'Pending', 'Unknown', 'Timeout', 'Failed', 'Manual', 'Reversed'];

$mnStatusClass = static function (string $s): string {
    $l = strtolower(trim($s));
    if ($l === 'delivered') return 'is-good';
    if ($l === 'unknown' || $l === 'timeout' || $l === 'failed') return 'is-bad';
    if ($l === 'manual' || $l === 'reversed') return 'is-info';
    return 'is-warn';
};

$mnFmtUtc = static function (string $iso): string {
    $ts = $iso !== '' ? strtotime($iso) : false;
    return $ts ? gmdate('M d, H:i', $ts) . ' UTC' : $iso;
};
$mnJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-mon { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-mon-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-ops-mon-acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-mon-kpis .nv-fig:first-child { background: var(--nv-card); }
.nv-ops-mon-filters {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 0 20px 14px; border-bottom: 1px solid var(--nv-line);
}
.nv-ops-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-ops-pill {
    height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-surface); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer;
}
html[data-theme="dark"] .nv-ops-pill { background: var(--nv-card-2); }
.nv-ops-pill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-mon-inputs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-search, .nv-ops-sel {
    height: 34px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 12.5px; font-weight: 500;
}
html[data-theme="dark"] .nv-ops-search, html[data-theme="dark"] .nv-ops-sel { background: var(--nv-card-2); }
.nv-ops-search { min-width: 210px; }
.nv-ops-flag { width: 18px; height: 18px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-ops-ctry { display: inline-flex; align-items: center; gap: 7px; }
.nv-ops-mon .nv-table th:first-child, .nv-ops-mon .nv-table td:first-child { padding-left: 20px; }
.nv-ops-mon .nv-table th:last-child, .nv-ops-mon .nv-table td:last-child { padding-right: 20px; }
.nv-ops-lat-slow { color: var(--nv-bad); font-weight: 700; }
.nv-ops-empty { padding: 36px 20px; text-align: center; color: var(--nv-muted); font-size: 13px; }
.nv-ops-empty[hidden] { display: none; }
</style>

<div class="nv-ops-mon">
    <div class="nv-ops-mon-bar" style="justify-content:flex-end">
        <div class="nv-ops-mon-acts">
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-mon-refresh" style="height:38px;padding:0 15px">Refresh stream</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ops-mon-csv" style="height:38px;padding:0 16px">Export CSV</button>
        </div>
    </div>

    <section class="nv-figs nv-ops-mon-kpis" aria-label="Transaction stream metrics">
        <article class="nv-fig">
            <div class="nv-fig__top"><span class="nv-fig__label">Visible stream</span></div>
            <b class="nv-fig__value"><?= $mnE($mnTotal) ?></b>
            <div class="nv-fig__foot"><span class="nv-fig__sub">Cross-channel orders</span></div>
        </article>
        <article class="nv-fig">
            <div class="nv-fig__top"><span class="nv-fig__label">Delivered</span></div>
            <b class="nv-fig__value" style="color:var(--nv-good)"><?= $mnE($mnDelivered) ?></b>
            <div class="nv-fig__foot"><span class="nv-fig__sub"><?= $mnTotal > 0 ? $mnE(round(($mnDelivered / $mnTotal) * 100, 1)) : 0 ?>% completion</span></div>
        </article>
        <article class="nv-fig">
            <div class="nv-fig__top"><span class="nv-fig__label">Unknown / Timeout</span></div>
            <b class="nv-fig__value" style="color:var(--nv-bad)"><?= $mnE($mnUnknownTimeout) ?></b>
            <div class="nv-fig__foot"><span class="nv-fig__sub">Check provider before retry</span></div>
        </article>
        <article class="nv-fig">
            <div class="nv-fig__top"><span class="nv-fig__label">Stream volume</span></div>
            <b class="nv-fig__value"><?= $mnE(nv_ops_fmt($mnVolume)) ?></b>
            <div class="nv-fig__foot"><span class="nv-fig__sub">Gross USD equivalent</span></div>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Live transaction feed">
        <div class="nv-chead">
            <div>
                <h2>Transaction stream</h2>
                <small id="nv-ops-mon-count">Showing <?= $mnE($mnTotal) ?> of <?= $mnE($mnTotal) ?> transactions</small>
            </div>
        </div>

        <div class="nv-ops-mon-filters">
            <div class="nv-ops-pills" role="group" aria-label="Filter by status">
                <?php foreach ($mnStatuses as $st): ?>
                    <button type="button" class="nv-ops-pill<?= $st === 'All' ? ' is-active' : '' ?>" data-mon-status="<?= $mnE($st) ?>"><?= $mnE($st) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="nv-ops-mon-inputs">
                <input type="search" id="nv-ops-mon-q" class="nv-ops-search" placeholder="Search order, txn, ref, account...">
                <select id="nv-ops-mon-ch" class="nv-ops-sel" aria-label="Filter by channel">
                    <?php foreach ($mnChannels as $ch): ?>
                        <option value="<?= $mnE($ch) ?>"><?= $ch === 'All' ? 'All channels' : $mnE($ch) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table" id="nv-ops-mon-table">
                <thead>
                    <tr>
                        <th>Order / Txn</th>
                        <th>Account &amp; Channel</th>
                        <th>Product</th>
                        <th>Provider</th>
                        <th class="is-right">Latency</th>
                        <th class="is-right">Amount</th>
                        <th>Status</th>
                        <th class="is-right">Time</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-mon-tbody">
                    <?php foreach ($mnTxns as $t):
                        $lat = (int) ($t['latency_ms'] ?? 0);
                        $searchBlob = strtolower(implode(' ', [$t['id'], $t['txn_id'], $t['provider_ref'], $t['account'], $t['product'], $t['provider']]));
                    ?>
                        <tr data-mon-row
                            data-status="<?= $mnE($t['status']) ?>"
                            data-channel="<?= $mnE($t['channel']) ?>"
                            data-search="<?= $mnE($searchBlob) ?>"
                            data-order="<?= $mnE($t['id']) ?>"
                            data-txn="<?= $mnE($t['txn_id']) ?>"
                            data-pref="<?= $mnE($t['provider_ref']) ?>"
                            data-amount="<?= $mnE(number_format((float) $t['amount_usd'], 2, '.', '')) ?>">
                            <td data-label="Order / Txn">
                                <b class="nv-mono" style="font-size:12.5px;color:var(--nv-ink)"><?= $mnE($t['id']) ?></b>
                                <div class="nv-mono" style="font-size:11px;color:var(--nv-muted)"><?= $mnE($t['txn_id']) ?></div>
                            </td>
                            <td data-label="Account">
                                <span class="nv-ops-ctry">
                                    <span class="nv-ops-flag"><?= nv_ops_flag_svg((string) $t['country']) ?></span>
                                    <span style="font-weight:600;color:var(--nv-ink)"><?= $mnE($t['account']) ?></span>
                                </span>
                                <div style="font-size:11px;color:var(--nv-muted);margin-top:2px"><?= $mnE($t['channel']) ?> &middot; <?= $mnE($t['country_name']) ?></div>
                            </td>
                            <td data-label="Product">
                                <span><?= $mnE($t['product']) ?></span>
                                <div style="font-size:11px;color:var(--nv-muted)"><?= $mnE($t['recipient']) ?></div>
                            </td>
                            <td data-label="Provider">
                                <span><?= $mnE($t['provider']) ?></span>
                                <div class="nv-mono" style="font-size:11px;color:var(--nv-muted)"><?= $mnE($t['provider_ref']) ?></div>
                            </td>
                            <td class="is-right nv-mono" data-label="Latency">
                                <span class="<?= $lat >= 5000 ? 'nv-ops-lat-slow' : '' ?>"><?= $lat > 0 ? $mnE(number_format($lat) . 'ms') : '-' ?></span>
                            </td>
                            <td class="is-right nv-mono" data-label="Amount"><b><?= $mnE(nv_ops_fmt((float) $t['amount_usd'])) ?></b></td>
                            <td data-label="Status"><span class="nv-pill <?= $mnE($mnStatusClass((string) $t['status'])) ?>"><?= $mnE($t['status']) ?></span></td>
                            <td class="is-right" data-label="Time">
                                <time datetime="<?= $mnE($t['date_utc']) ?>" data-ops-utc="<?= $mnE($t['date_utc']) ?>" style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $mnE($mnFmtUtc((string) $t['date_utc'])) ?></time>
                            </td>
                            <td class="is-right" data-label="Action">
                                <a href="index.php?page=investigate&amp;q=<?= urlencode((string) $t['id']) ?>" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 11px;font-size:12px">Investigate</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="nv-ops-empty" id="nv-ops-mon-empty" hidden>No transactions match the current filter criteria.</div>
        </div>
    </section>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-mon-row]'));
    const statusBtns = Array.from(document.querySelectorAll('[data-mon-status]'));
    const searchEl = document.getElementById('nv-ops-mon-q');
    const chEl = document.getElementById('nv-ops-mon-ch');
    const countEl = document.getElementById('nv-ops-mon-count');
    const emptyEl = document.getElementById('nv-ops-mon-empty');
    const tableEl = document.getElementById('nv-ops-mon-table');
    const refreshBtn = document.getElementById('nv-ops-mon-refresh');
    const csvBtn = document.getElementById('nv-ops-mon-csv');

    let activeStatus = 'All';

    document.querySelectorAll('[data-ops-utc]').forEach((el) => {
        const dt = new Date(el.getAttribute('data-ops-utc') || '');
        if (!Number.isNaN(dt.getTime())) {
            try {
                el.textContent = new Intl.DateTimeFormat(undefined, { month: 'short', day: '2-digit', hour: '2-digit', minute: '2-digit' }).format(dt);
            } catch (e) {}
        }
    });

    function filterRows() {
        const q = searchEl ? searchEl.value.trim().toLowerCase() : '';
        const ch = chEl ? chEl.value : 'All';
        let visible = 0;
        rows.forEach((tr) => {
            const okSt = activeStatus === 'All' || tr.getAttribute('data-status') === activeStatus;
            const okCh = ch === 'All' || tr.getAttribute('data-channel') === ch;
            const okQ = !q || (tr.getAttribute('data-search') || '').includes(q);
            const show = okSt && okCh && okQ;
            tr.hidden = !show;
            if (show) visible++;
        });
        if (countEl) countEl.textContent = 'Showing ' + visible + ' of ' + rows.length + ' transactions';
        if (emptyEl) emptyEl.hidden = visible > 0;
        if (tableEl) tableEl.hidden = visible === 0;
    }

    statusBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeStatus = btn.getAttribute('data-mon-status') || 'All';
            statusBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
            filterRows();
        });
    });
    if (searchEl) searchEl.addEventListener('input', filterRows);
    if (chEl) chEl.addEventListener('change', filterRows);

    if (refreshBtn) {
        refreshBtn.addEventListener('click', async () => {
            refreshBtn.disabled = true;
            refreshBtn.textContent = 'Refreshing...';
            const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('monitor.list', {}, { method: 'GET' }) : { ok: true };
            refreshBtn.disabled = false;
            refreshBtn.textContent = 'Refresh stream';
            if (window.nvOpsUi) {
                window.nvOpsUi.toast(res && res.ok ? 'Transaction stream refreshed.' : ((res && res.error) || 'Failed to refresh stream.'));
            }
        });
    }

    function csvCell(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }

    if (csvBtn) {
        csvBtn.addEventListener('click', () => {
            const target = rows.filter((r) => !r.hidden);
            const list = target.length ? target : rows;
            const lines = [['Order ID', 'Txn ID', 'Provider Ref', 'Channel', 'Status', 'Amount USD'].map(csvCell).join(',')];
            list.forEach((r) => {
                lines.push([
                    r.getAttribute('data-order'),
                    r.getAttribute('data-txn'),
                    r.getAttribute('data-pref'),
                    r.getAttribute('data-channel'),
                    r.getAttribute('data-status'),
                    r.getAttribute('data-amount'),
                ].map(csvCell).join(','));
            });
            const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'ops-transaction-monitor.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            if (window.nvOpsUi) window.nvOpsUi.toast('Exported ' + list.length + ' transaction rows.');
        });
    }
})();
</script>
