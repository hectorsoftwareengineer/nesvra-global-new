<?php

declare(strict_types=1);
/**
 * Developer Request Logs Page (app/developer/pages/logs.php)
 * Single job: search, filter, inspect request/response JSON, and export CSV.
 * Scoped under .nv-dlog-*. One primary action button.
 */

$dlE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dlLogs = nv_dev_get_logs();
$dlApps = nv_dev_get_apps();

$dlJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$dlLogsJson = json_encode($dlLogs, $dlJsonFlags) ?: '[]';
?>
<style>
.nv-dlog { display: flex; flex-direction: column; gap: 18px; }
.nv-dlog-head { display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px; }
.nv-dlog-title { margin: 0; font-size: clamp(22px, 2.4vw, 27px); font-weight: 700; letter-spacing: -0.02em; color: var(--nv-ink, #111318); }
.nv-dlog-sub { margin: 5px 0 0; font-size: 13.5px; color: var(--nv-muted, #626670); }
.nv-dlog-primary { display: inline-flex; align-items: center; gap: 7px; height: 40px; padding: 0 18px; border-radius: 999px; border: 0; background: #FF8A00; color: #111318; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 0 rgba(180,83,9,.35); white-space: nowrap; }
.nv-dlog-card { background: var(--nv-card, #fff); border: 1px solid var(--nv-line, #e8e9ec); border-radius: 16px; overflow: hidden; }
.nv-dlog-toolbar { display: grid; grid-template-columns: minmax(0,1.4fr) repeat(3, minmax(0,0.65fr)); gap: 10px; padding: 14px 18px; border-bottom: 1px solid var(--nv-line, #e8e9ec); }
@media (max-width: 820px) { .nv-dlog-toolbar { grid-template-columns: 1fr 1fr; } }
@media (max-width: 520px) { .nv-dlog-toolbar { grid-template-columns: 1fr; } }
.nv-dlog-input, .nv-dlog-select { height: 36px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line, #d7dae0); background: var(--nv-surface, #f8f9fb); color: var(--nv-ink, #111318); font-size: 13px; width: 100%; }
.nv-dlog-wrap { overflow-x: auto; }
.nv-dlog-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.nv-dlog-tbl th { text-align: left; padding: 11px 16px; font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: var(--nv-muted, #626670); border-bottom: 1px solid var(--nv-line, #e8e9ec); white-space: nowrap; }
.nv-dlog-tbl td { padding: 13px 16px; border-bottom: 1px solid var(--nv-line, #e8e9ec); color: var(--nv-ink, #111318); vertical-align: middle; }
.nv-dlog-tbl tr:last-child td { border-bottom: 0; }
.nv-dlog-mono { font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; }
.nv-dlog-badge { display: inline-flex; align-items: center; height: 22px; padding: 0 8px; border-radius: 999px; font-family: "Geist Mono", ui-monospace, monospace; font-size: 11.5px; font-weight: 700; }
.nv-dlog-badge--2xx { background: rgba(16,185,129,.14); color: #047857; }
.nv-dlog-badge--4xx { background: rgba(245,158,11,.16); color: #b45309; }
.nv-dlog-badge--5xx { background: rgba(239,68,68,.14); color: #b91c1c; }
html[data-theme="dark"] .nv-dlog-badge--2xx { color: #6ee7b7; }
html[data-theme="dark"] .nv-dlog-badge--4xx { color: #fcd34d; }
html[data-theme="dark"] .nv-dlog-badge--5xx { color: #fca5a5; }
.nv-dlog-btn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); color: var(--nv-ink, #111318); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-dlog-modal { position: fixed; inset: 0; z-index: 90; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.52); }
.nv-dlog-modal[hidden] { display: none; }
.nv-dlog-dialog { width: 100%; max-width: 620px; max-height: 88vh; overflow-y: auto; border-radius: 18px; border: 1px solid var(--nv-line, #e8e9ec); background: var(--nv-card, #fff); padding: 22px; }
.nv-dlog-dialog h2 { margin: 0 0 6px; font-size: 17px; font-weight: 700; color: var(--nv-ink, #111318); }
.nv-dlog-pre { margin: 6px 0 14px; padding: 12px; border-radius: 10px; background: #101218; color: #f1f5f9; font-family: "Geist Mono", ui-monospace, monospace; font-size: 12px; overflow-x: auto; white-space: pre; }
.nv-dlog-lbl { font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: var(--nv-muted, #626670); }
</style>

<div class="nv-dlog">
    <header class="nv-dlog-head">
        <div>
            <h1 class="nv-dlog-title">Request logs</h1>
            <p class="nv-dlog-sub">Inspect API request and response payloads, latency, and status codes.</p>
        </div>
        <button type="button" class="nv-dlog-primary" id="nv-dlog-export">Export CSV</button>
    </header>

    <section class="nv-dlog-card">
        <div class="nv-dlog-toolbar">
            <input type="search" class="nv-dlog-input" id="nv-dlog-search" placeholder="Search path, request ID, or key...">
            <select class="nv-dlog-select" id="nv-dlog-method" aria-label="Filter by HTTP method">
                <option value="all">All methods</option>
                <option value="GET">GET</option>
                <option value="POST">POST</option>
                <option value="DELETE">DELETE</option>
            </select>
            <select class="nv-dlog-select" id="nv-dlog-status" aria-label="Filter by status class">
                <option value="all">All statuses</option>
                <option value="2xx">2xx Success</option>
                <option value="4xx">4xx Client / Limit</option>
                <option value="5xx">5xx Server Error</option>
            </select>
            <select class="nv-dlog-select" id="nv-dlog-app" aria-label="Filter by app">
                <option value="all">All apps</option>
                <?php foreach ($dlApps as $app): ?>
                    <option value="<?= $dlE($app['name']) ?>"><?= $dlE($app['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="nv-dlog-wrap">
            <table class="nv-dlog-tbl">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Method &amp; Path</th>
                        <th>App</th>
                        <th>Latency</th>
                        <th>Date</th>
                        <th style="text-align:right">Inspect</th>
                    </tr>
                </thead>
                <tbody id="nv-dlog-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-dlog-modal" id="nv-dlog-modal" role="dialog" aria-modal="true" hidden>
    <div class="nv-dlog-dialog">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px">
            <h2 id="nv-dlog-mtitle">Request detail</h2>
            <button type="button" class="nv-dlog-btn" id="nv-dlog-mclose">Close</button>
        </div>
        <div id="nv-dlog-mmeta" style="font-size:12.5px;color:var(--nv-muted,#626670);margin-bottom:14px"></div>
        <div class="nv-dlog-lbl">Request payload</div>
        <pre class="nv-dlog-pre" id="nv-dlog-mreq"></pre>
        <div class="nv-dlog-lbl">Response body</div>
        <pre class="nv-dlog-pre" id="nv-dlog-mres"></pre>
    </div>
</div>

<script>
(() => {
    let logs = <?= $dlLogsJson ?>;
    try {
        const extra = JSON.parse(sessionStorage.getItem('nv_dev_console_logs') || '[]');
        if (Array.isArray(extra) && extra.length) logs = extra.concat(logs);
    } catch (e) {}

    const tbody = document.getElementById('nv-dlog-tbody');
    const modal = document.getElementById('nv-dlog-modal');
    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    }
    function statusClass(code) {
        const n = Number(code || 0);
        if (n >= 500) return '5xx';
        if (n >= 400) return '4xx';
        return '2xx';
    }
    function getFiltered() {
        const q = document.getElementById('nv-dlog-search').value.trim().toLowerCase();
        const m = document.getElementById('nv-dlog-method').value;
        const st = document.getElementById('nv-dlog-status').value;
        const app = document.getElementById('nv-dlog-app').value;
        return logs.filter((r) => {
            if (m !== 'all' && String(r.method).toUpperCase() !== m) return false;
            if (st !== 'all' && statusClass(r.status_code) !== st) return false;
            if (app !== 'all' && String(r.app || '') !== app) return false;
            if (!q) return true;
            return `${r.id} ${r.path} ${r.key} ${r.app}`.toLowerCase().includes(q);
        });
    }
    function render() {
        const rows = getFiltered();
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="padding:28px;text-align:center;color:var(--nv-muted,#626670)">No request logs match your filters.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((r, i) => {
            const cls = statusClass(r.status_code);
            return `<tr>
                <td><span class="nv-dlog-badge nv-dlog-badge--${cls}">${esc(r.status_code)}</span></td>
                <td class="nv-dlog-mono"><strong>${esc(r.method)}</strong> ${esc(r.path)}</td>
                <td>${esc(r.app || 'Sandbox')}</td>
                <td class="nv-dlog-mono">${esc(r.duration)} ms</td>
                <td>${esc(r.date)}</td>
                <td style="text-align:right"><button type="button" class="nv-dlog-btn" data-dl-idx="${i}">Inspect</button></td>
            </tr>`;
        }).join('');
    }

    ['nv-dlog-search', 'nv-dlog-method', 'nv-dlog-status', 'nv-dlog-app'].forEach((id) => {
        document.getElementById(id).addEventListener('input', render);
        document.getElementById(id).addEventListener('change', render);
    });

    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-dl-idx]');
        if (!btn) return;
        const row = getFiltered()[Number(btn.getAttribute('data-dl-idx'))];
        if (!row) return;
        document.getElementById('nv-dlog-mtitle').textContent = `${row.method} ${row.path}`;
        document.getElementById('nv-dlog-mmeta').textContent = `ID: ${row.id} · Status: ${row.status_code} · Latency: ${row.duration} ms · Key: ${row.key || 'n/a'}`;
        document.getElementById('nv-dlog-mreq').textContent = JSON.stringify(row.req || {}, null, 2);
        document.getElementById('nv-dlog-mres').textContent = JSON.stringify(row.res || {}, null, 2);
        modal.hidden = false;
    });
    document.getElementById('nv-dlog-mclose').addEventListener('click', () => { modal.hidden = true; });
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });

    document.getElementById('nv-dlog-export').addEventListener('click', async () => {
        const rows = getFiltered();
        const header = ['id', 'date', 'method', 'path', 'status_code', 'duration_ms', 'app'];
        const csv = [header.join(',')].concat(rows.map((r) => header.map((k) => `"${String(r[k === 'duration_ms' ? 'duration' : k] ?? '').replace(/"/g, '""')}"`).join(','))).join('\n');
        if (window.nvDevApi) await window.nvDevApi.dispatch('logs.export', { count: rows.length });
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'nesvra-api-logs.csv';
        a.click();
        URL.revokeObjectURL(a.href);
    });

    render();
})();
</script>
