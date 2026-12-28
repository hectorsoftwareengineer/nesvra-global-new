<?php

declare(strict_types=1);
/**
 * Admin Bulk Batches (app/admin/pages/batches.php)
 * Dedicated single-function view for cross-channel bulk batches and failed-row inspection.
 */

$btE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$btProfile = nv_adm_get_profile();
$btData = nv_adm_get_batches();
$btBatches = is_array($btData['batches'] ?? null) ? array_values($btData['batches']) : [];

$btTotalRows = 0;
$btOkRows = 0;
$btFailedRows = 0;
foreach ($btBatches as $b) {
    $btTotalRows += (int) ($b['rows'] ?? 0);
    $btOkRows += (int) ($b['ok'] ?? 0);
    $btFailedRows += (int) ($b['failed'] ?? 0);
}

$btPayload = [
    'roleLabel' => (string) ($btProfile['role_label'] ?? 'Read only'),
    'batches'   => array_map(static fn(array $r): array => array_merge($r, [
        'total_fmt' => nv_adm_fmt((float) ($r['total_usd'] ?? 0)),
    ]), $btBatches),
];
$btJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-bat { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-bat-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-bat-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-bat-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-bat-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-bat-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--bt-bg); color: var(--bt-fg);
}
.nv-adm-bat-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-bat-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-bat-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.bt-tone-blue    { --bt-bg: rgba(43, 91, 255, 0.12);  --bt-fg: #2b5bff; }
.bt-tone-violet  { --bt-bg: rgba(123, 92, 250, 0.13); --bt-fg: #6d4aff; }
.bt-tone-emerald { --bt-bg: rgba(10, 143, 94, 0.12);  --bt-fg: #0a8f5e; }
.bt-tone-rose    { --bt-bg: rgba(225, 29, 72, 0.12);  --bt-fg: #be123c; }
html[data-theme="dark"] .bt-tone-blue    { --bt-bg: rgba(96, 165, 250, 0.18); --bt-fg: #93c5fd; }
html[data-theme="dark"] .bt-tone-violet  { --bt-bg: rgba(167, 139, 250, 0.18);--bt-fg: #c4b5fd; }
html[data-theme="dark"] .bt-tone-emerald { --bt-bg: rgba(52, 211, 153, 0.18); --bt-fg: #6ee7b7; }
html[data-theme="dark"] .bt-tone-rose    { --bt-bg: rgba(251, 113, 133, 0.18);--bt-fg: #fda4af; }

.nv-adm-bat-ro-note { font-size: 12px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-bat-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-bat-search {
    flex: 1 1 240px; max-width: 360px; height: 34px; padding: 0 12px;
    border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 12.5px;
}
html[data-theme="dark"] .nv-adm-bat-search { background: var(--nv-card-2); }

.nv-adm-bat .nv-table th:first-child, .nv-adm-bat .nv-table td:first-child { padding-left: 20px; }
.nv-adm-bat .nv-table th:last-child, .nv-adm-bat .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-bat-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-bat-prog { min-width: 128px; }
.nv-adm-bat-prog__top { display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; color: var(--nv-ink); margin-bottom: 4px; }
.nv-adm-bat-track { height: 7px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-adm-bat-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0a8f5e 0%, #34d399 100%); }
.nv-adm-bat-fill.is-partial { background: linear-gradient(90deg, #d97706 0%, #fbbf24 100%); }
.nv-adm-bat-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-bat-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-bat-dm[hidden] { display: none; }
.nv-adm-bat-dm-box {
    width: 100%; max-width: 580px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-bat-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-bat-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-bat-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-bat-kvgrid { background: var(--nv-card-2); }
.nv-adm-bat-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-bat-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-bat-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-bat-faillist {
    margin: 10px 0 0; padding: 0; list-style: none; border: 1px solid var(--nv-line); border-radius: 12px; overflow: hidden;
}
.nv-adm-bat-faillist li {
    display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 10px 12px; font-size: 12.5px; border-bottom: 1px solid var(--nv-line); background: var(--nv-card);
}
.nv-adm-bat-faillist li:last-child { border-bottom: 0; }
.nv-adm-bat-ops-link { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }

@media (max-width: 1080px) { .nv-adm-bat-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-bat-kgrid, .nv-adm-bat-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-bat">
    <section class="nv-adm-bat-kgrid" aria-label="Bulk batches KPIs">
        <article class="nv-adm-bat-kcard bt-tone-blue">
            <div class="nv-adm-bat-kcard__top">
                <span class="nv-adm-bat-kcard__lbl">Bulk Batches</span>
                <span class="nv-adm-bat-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
            </div>
            <b class="nv-adm-bat-kcard__val"><?= $btE(number_format(count($btBatches))) ?></b>
            <span class="nv-adm-bat-kcard__sub">Merchant, Corporate &amp; Agent runs</span>
        </article>
        <article class="nv-adm-bat-kcard bt-tone-violet">
            <div class="nv-adm-bat-kcard__top">
                <span class="nv-adm-bat-kcard__lbl">Total Rows</span>
                <span class="nv-adm-bat-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg></span>
            </div>
            <b class="nv-adm-bat-kcard__val"><?= $btE(number_format($btTotalRows)) ?></b>
            <span class="nv-adm-bat-kcard__sub">Uploaded recipient lines</span>
        </article>
        <article class="nv-adm-bat-kcard bt-tone-emerald">
            <div class="nv-adm-bat-kcard__top">
                <span class="nv-adm-bat-kcard__lbl">Completed Rows</span>
                <span class="nv-adm-bat-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-bat-kcard__val"><?= $btE(number_format($btOkRows)) ?></b>
            <span class="nv-adm-bat-kcard__sub">Delivered cleanly upstream</span>
        </article>
        <article class="nv-adm-bat-kcard bt-tone-rose">
            <div class="nv-adm-bat-kcard__top">
                <span class="nv-adm-bat-kcard__lbl">Partial / Failed Rows</span>
                <span class="nv-adm-bat-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-bat-kcard__val"><?= $btE(number_format($btFailedRows)) ?></b>
            <span class="nv-adm-bat-kcard__sub">Rows queued for Ops resend check</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Cross-channel bulk batches</h2>
                <small>Monitor upload completion ratios and inspect failed rows prior to Ops resend</small>
            </div>
            <span class="nv-adm-bat-ro-note">Read-only inspection &middot; Resend via <a href="../ops/index.php?page=fulfilment" style="color:var(--nv-brand-blue,#2b5bff);text-decoration:none;font-weight:700">Ops Console &rarr;</a></span>
        </div>
        <div class="nv-adm-bat-filters">
            <input type="search" id="bt-search-batches" class="nv-adm-bat-search" placeholder="Search batch ID, account, or channel..." aria-label="Search bulk batches">
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Batch ID</th>
                        <th>Account / Channel</th>
                        <th>Progress (ok / rows)</th>
                        <th class="is-right">Failed</th>
                        <th class="is-right">Total (USD)</th>
                        <th>Status</th>
                        <th>Created (UTC)</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="bt-body-batches"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-bat-dm" id="bt-modal" hidden role="dialog" aria-modal="true" aria-labelledby="bt-m-title">
    <div class="nv-adm-bat-dm-box">
        <div class="nv-adm-bat-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="bt-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Batch detail</h3>
                        <span id="bt-m-status" class="nv-pill"></span>
                    </div>
                    <p id="bt-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="bt-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-bat-kvgrid" id="bt-m-kv"></div>
            <div id="bt-m-extra"></div>
            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="bt-m-done" style="height:34px;padding:0 14px;font-size:12.5px">Done</button>
                <a href="../ops/index.php?page=fulfilment" class="nv-pbtn nv-pbtn--add nv-adm-bat-ops-link" style="height:34px;padding:0 15px;font-size:12.5px">Escalate / resend in Ops &rarr;</a>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($btPayload, $btJsonFlags) ?>;
    const batches = Array.isArray(data.batches) ? data.batches : [];
    const modal = document.getElementById('bt-modal');

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function fmtUtc(iso) {
        const s = String(iso || '');
        if (!s) return '-';
        return s.replace('T', ' ').replace('Z', ' UTC').slice(0, 20);
    }
    function statusCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'completed') return 'is-good';
        if (s === 'partial' || s === 'pending') return 'is-warn';
        return 'is-bad';
    }
    function openBatchModal(b) {
        document.getElementById('bt-m-title').textContent = b.id;
        const stEl = document.getElementById('bt-m-status');
        stEl.className = 'nv-pill ' + statusCls(b.status);
        stEl.textContent = b.status;
        document.getElementById('bt-m-sub').textContent = b.account + ' · ' + b.channel + ' · ' + fmtUtc(b.created_utc);

        document.getElementById('bt-m-kv').innerHTML =
            '<div class="nv-adm-bat-kv"><span>Account</span><strong>' + esc(b.account) + '</strong></div>' +
            '<div class="nv-adm-bat-kv"><span>Channel</span><strong>' + esc(b.channel) + '</strong></div>' +
            '<div class="nv-adm-bat-kv"><span>Rows completed</span><strong class="nv-mono">' + esc(b.ok) + ' / ' + esc(b.rows) + '</strong></div>' +
            '<div class="nv-adm-bat-kv"><span>Total value</span><strong class="nv-mono">' + esc(b.total_fmt) + '</strong></div>';

        const failedCount = Number(b.failed || 0);
        const extra = document.getElementById('bt-m-extra');
        if (failedCount > 0) {
            const sampleReasons = [
                'Upstream supplier timeout (status check required)',
                'Recipient denomination temporarily out of stock',
                'Carrier validation rejected destination number',
            ];
            let items = '';
            for (let i = 0; i < Math.min(failedCount, 5); i++) {
                const rowNum = Number(b.ok || 0) + i + 1;
                items +=
                    '<li><div><b class="nv-mono">' + esc(b.id) + '-R' + String(rowNum).padStart(2, '0') + '</b>' +
                    '<div class="nv-adm-bat-sub">' + esc(sampleReasons[i % sampleReasons.length]) + '</div></div>' +
                    '<span class="nv-pill is-bad">Failed</span></li>';
            }
            extra.innerHTML =
                '<div style="font-size:12px;font-weight:700;color:var(--nv-ink);text-transform:uppercase;letter-spacing:0.04em">Failed rows requiring review (' + failedCount + ')</div>' +
                '<ul class="nv-adm-bat-faillist">' + items + '</ul>';
        } else {
            extra.innerHTML = '<div style="padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line);background:var(--nv-surface);font-size:12.5px;color:var(--nv-ink-2)">All ' + esc(b.rows) + ' rows completed cleanly with zero delivery exceptions.</div>';
        }
        modal.hidden = false;
    }

    function renderBatches() {
        const q = (document.getElementById('bt-search-batches')?.value || '').trim().toLowerCase();
        const body = document.getElementById('bt-body-batches');
        const list = batches.filter((b) => !q || [b.id, b.account, b.channel, b.status].join(' ').toLowerCase().includes(q));
        body.innerHTML = '';
        if (!list.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-bat-empty">No bulk batches match your search.</td></tr>';
            return;
        }
        list.forEach((b) => {
            const total = Math.max(1, Number(b.rows || 0));
            const ok = Number(b.ok || 0);
            const pct = Math.round((ok / total) * 100);
            const failed = Number(b.failed || 0);
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="Batch ID"><b>' + esc(b.id) + '</b></td>' +
                '<td data-label="Account"><b>' + esc(b.account) + '</b><div class="nv-adm-bat-sub">' + esc(b.channel) + '</div></td>' +
                '<td data-label="Progress"><div class="nv-adm-bat-prog"><div class="nv-adm-bat-prog__top"><span class="nv-mono">' + ok + ' / ' + Number(b.rows || 0) + '</span><span>' + pct + '%</span></div><div class="nv-adm-bat-track"><div class="nv-adm-bat-fill' + (failed > 0 ? ' is-partial' : '') + '" style="width:' + pct + '%"></div></div></div></td>' +
                '<td class="is-right nv-mono" data-label="Failed"><b style="color:' + (failed > 0 ? 'var(--nv-bad,#be123c)' : 'var(--nv-muted)') + '">' + failed + '</b></td>' +
                '<td class="is-right nv-mono" data-label="Total"><b>' + esc(b.total_fmt) + '</b></td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusCls(b.status) + '">' + esc(b.status) + '</span></td>' +
                '<td class="nv-mono" data-label="Created" style="font-size:12px;color:var(--nv-muted);white-space:nowrap">' + esc(fmtUtc(b.created_utc)) + '</td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Inspect</button></td>';
            tr.querySelector('button').addEventListener('click', () => openBatchModal(b));
            body.appendChild(tr);
        });
    }

    document.getElementById('bt-search-batches')?.addEventListener('input', renderBatches);
    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('bt-m-close')?.addEventListener('click', closeModal);
    document.getElementById('bt-m-done')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    renderBatches();
})();
</script>
