<?php

declare(strict_types=1);
/**
 * Admin eSIM Operations Queue (app/admin/pages/esim-ops.php)
 * Dedicated single-function view for eSIM ICCID allocation, QR delivery, and Ops escalation.
 */

$esE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$esData = nv_adm_get_batches();
$esRows = is_array($esData['esim'] ?? null) ? array_values($esData['esim']) : [];

$esMaskIccid = static function (string $iccid): string {
    $clean = trim($iccid);
    if (strlen($clean) <= 10) {
        return $clean;
    }
    return substr($clean, 0, 6) . '******' . substr($clean, -4);
};

$esActivated = 0;
$esQrPending = 0;
$esExceptions = 0;
foreach ($esRows as $es) {
    $st = strtolower(trim((string) ($es['state'] ?? '')));
    if ($st === 'activated') {
        $esActivated++;
    } elseif ($st === 'qr pending') {
        $esQrPending++;
        $esExceptions++;
    } else {
        $esExceptions++;
    }
}

$esPayload = [
    'esim' => array_map(static fn(array $r): array => array_merge($r, [
        'iccid_masked' => $esMaskIccid((string) ($r['iccid'] ?? '')),
    ]), $esRows),
];
$esJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-es { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-es-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-es-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-es-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-es-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-es-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--es-bg); color: var(--es-fg);
}
.nv-adm-es-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-es-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-es-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.es-tone-blue    { --es-bg: rgba(43, 91, 255, 0.12);  --es-fg: #2b5bff; }
.es-tone-emerald { --es-bg: rgba(10, 143, 94, 0.12);  --es-fg: #0a8f5e; }
.es-tone-amber   { --es-bg: rgba(245, 158, 11, 0.14); --es-fg: #b45309; }
.es-tone-rose    { --es-bg: rgba(225, 29, 72, 0.12);  --es-fg: #be123c; }
html[data-theme="dark"] .es-tone-blue    { --es-bg: rgba(96, 165, 250, 0.18); --es-fg: #93c5fd; }
html[data-theme="dark"] .es-tone-emerald { --es-bg: rgba(52, 211, 153, 0.18); --es-fg: #6ee7b7; }
html[data-theme="dark"] .es-tone-amber   { --es-bg: rgba(245, 189, 92, 0.18); --es-fg: #f5bd5c; }
html[data-theme="dark"] .es-tone-rose    { --es-bg: rgba(251, 113, 133, 0.18);--es-fg: #fda4af; }

.nv-adm-es-filters {
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-bottom: 1px solid var(--nv-line);
}
.nv-adm-es-search {
    flex: 1 1 240px; max-width: 380px; height: 34px; padding: 0 12px;
    border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 12.5px;
}
html[data-theme="dark"] .nv-adm-es-search { background: var(--nv-card-2); }
.nv-adm-es .nv-table th:first-child, .nv-adm-es .nv-table td:first-child { padding-left: 20px; }
.nv-adm-es .nv-table th:last-child, .nv-adm-es .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-bat-iccid {
    font-family: var(--nv-mono); font-size: 12px; color: var(--nv-ink-2);
    cursor: pointer; border-bottom: 1px dashed var(--nv-line-2);
}
.nv-adm-bat-iccid:hover { color: var(--nv-brand-blue, #2b5bff); border-bottom-color: var(--nv-brand-blue, #2b5bff); }
.nv-adm-es-empty { padding: 34px 20px; text-align: center; font-size: 13px; color: var(--nv-muted); }

/* Modal */
.nv-adm-es-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-es-dm[hidden] { display: none; }
.nv-adm-es-dm-box {
    width: 100%; max-width: 560px; max-height: 92vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-es-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-es-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-es-kvgrid {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 14px;
    margin: 14px 0; padding: 12px 14px; border-radius: 12px;
    background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-adm-es-kvgrid { background: var(--nv-card-2); }
.nv-adm-es-kv { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-adm-es-kv span { font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-adm-es-kv strong { font-size: 13px; color: var(--nv-ink); word-break: break-word; }
.nv-adm-es-copy {
    height: 22px; padding: 0 8px; border-radius: 6px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer; margin-left: 6px;
}
.nv-adm-es-copy:hover { border-color: var(--nv-brand-blue, #2b5bff); color: var(--nv-brand-blue, #2b5bff); }
.nv-adm-es-ops-link { display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }

@media (max-width: 1080px) { .nv-adm-es-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-es-kgrid, .nv-adm-es-kvgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-es">
    <section class="nv-adm-es-kgrid" aria-label="eSIM ops KPIs">
        <article class="nv-adm-es-kcard es-tone-blue">
            <div class="nv-adm-es-kcard__top">
                <span class="nv-adm-es-kcard__lbl">eSIM Records</span>
                <span class="nv-adm-es-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg></span>
            </div>
            <b class="nv-adm-es-kcard__val"><?= $esE(number_format(count($esRows))) ?></b>
            <span class="nv-adm-es-kcard__sub">ICCID allocations tracked</span>
        </article>
        <article class="nv-adm-es-kcard es-tone-emerald">
            <div class="nv-adm-es-kcard__top">
                <span class="nv-adm-es-kcard__lbl">Activated</span>
                <span class="nv-adm-es-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-es-kcard__val"><?= $esE(number_format($esActivated)) ?></b>
            <span class="nv-adm-es-kcard__sub">Registered on roaming network</span>
        </article>
        <article class="nv-adm-es-kcard es-tone-amber">
            <div class="nv-adm-es-kcard__top">
                <span class="nv-adm-es-kcard__lbl">QR Pending</span>
                <span class="nv-adm-es-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-es-kcard__val"><?= $esE(number_format($esQrPending)) ?></b>
            <span class="nv-adm-es-kcard__sub">Awaiting installation scan</span>
        </article>
        <article class="nv-adm-es-kcard es-tone-rose">
            <div class="nv-adm-es-kcard__top">
                <span class="nv-adm-es-kcard__lbl">eSIM Exceptions</span>
                <span class="nv-adm-es-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-es-kcard__val"><?= $esE(number_format($esExceptions)) ?></b>
            <span class="nv-adm-es-kcard__sub">QR pending or install errors</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>eSIM activations &amp; exceptions</h2>
                <small>Track QR delivery, ICCID allocation, and open Ops cases (click any ICCID to copy full value)</small>
            </div>
            <a href="../ops/index.php?page=fulfilment" class="nv-link-pill">Escalate in Ops &rarr;</a>
        </div>
        <div class="nv-adm-es-filters">
            <input type="search" id="bt-search-esim" class="nv-adm-es-search" placeholder="Search eSIM ID, Order ID, account, region, or provider..." aria-label="Search eSIM activations">
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>eSIM ID</th>
                        <th>Order ID</th>
                        <th>Account</th>
                        <th>Region plan</th>
                        <th>ICCID</th>
                        <th>Provider</th>
                        <th>State</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="bt-body-esim"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-es-dm" id="es-modal" hidden role="dialog" aria-modal="true" aria-labelledby="es-m-title">
    <div class="nv-adm-es-dm-box">
        <div class="nv-adm-es-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <h3 id="es-m-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">eSIM detail</h3>
                        <span id="es-m-status" class="nv-pill"></span>
                    </div>
                    <p id="es-m-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="es-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-adm-es-kvgrid" id="es-m-kv"></div>
            <div id="es-m-extra"></div>
            <div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;margin-top:20px;padding-top:14px;border-top:1px solid var(--nv-line)">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="es-m-done" style="height:34px;padding:0 14px;font-size:12.5px">Done</button>
                <a id="es-m-ops-link" href="../ops/index.php?page=fulfilment" class="nv-pbtn nv-pbtn--add nv-adm-es-ops-link" style="height:34px;padding:0 15px;font-size:12.5px">Escalate in Ops &rarr;</a>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($esPayload, $esJsonFlags) ?>;
    const esim = Array.isArray(data.esim) ? data.esim : [];
    const modal = document.getElementById('es-modal');

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function statusCls(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'activated') return 'is-good';
        if (s === 'qr pending') return 'is-warn';
        return 'is-bad';
    }
    function openEsimModal(es) {
        document.getElementById('es-m-title').textContent = es.id;
        const stEl = document.getElementById('es-m-status');
        stEl.className = 'nv-pill ' + statusCls(es.state);
        stEl.textContent = es.state;
        document.getElementById('es-m-sub').textContent = es.region + ' · Order ' + es.order_id;

        document.getElementById('es-m-kv').innerHTML =
            '<div class="nv-adm-es-kv"><span>Order ID</span><strong class="nv-mono">' + esc(es.order_id) + '</strong></div>' +
            '<div class="nv-adm-es-kv"><span>Account</span><strong>' + esc(es.account) + '</strong></div>' +
            '<div class="nv-adm-es-kv"><span>Plan region</span><strong>' + esc(es.region) + '</strong></div>' +
            '<div class="nv-adm-es-kv"><span>Provider</span><strong>' + esc(es.provider) + '</strong></div>' +
            '<div class="nv-adm-es-kv" style="grid-column:1 / -1"><span>ICCID</span><strong><span class="nv-mono">' + esc(es.iccid) + '</span><button type="button" class="nv-adm-es-copy" id="bt-copy-iccid">Copy ICCID</button></strong></div>';

        document.getElementById('bt-copy-iccid')?.addEventListener('click', () => {
            if (window.nvAdminUi) window.nvAdminUi.copy(es.iccid, 'ICCID copied.');
        });

        const msg = String(es.state || '').toLowerCase() === 'activated'
            ? 'SIM profile is installed and registered on the destination roaming network.'
            : 'Exception flagged. Resend QR or check carrier provisioning state from Ops.';
        document.getElementById('es-m-extra').innerHTML =
            '<div style="padding:12px 14px;border-radius:12px;border:1px solid var(--nv-line);background:var(--nv-surface);font-size:12.5px;color:var(--nv-ink-2)">' + esc(msg) + '</div>';

        const opsLink = document.getElementById('es-m-ops-link');
        opsLink.href = es.case_href ? es.case_href : '../ops/index.php?page=fulfilment';
        opsLink.textContent = es.case_href ? 'Open case in Ops \u2192' : 'Escalate in Ops \u2192';
        modal.hidden = false;
    }

    function renderEsim() {
        const q = (document.getElementById('bt-search-esim')?.value || '').trim().toLowerCase();
        const body = document.getElementById('bt-body-esim');
        const list = esim.filter((es) => !q || [es.id, es.order_id, es.account, es.region, es.iccid, es.provider, es.state].join(' ').toLowerCase().includes(q));
        body.innerHTML = '';
        if (!list.length) {
            body.innerHTML = '<tr><td colspan="8" class="nv-adm-es-empty">No eSIM records match your search.</td></tr>';
            return;
        }
        list.forEach((es) => {
            const actionHtml = es.case_href
                ? '<a href="' + esc(es.case_href) + '" class="nv-pbtn nv-pbtn--add nv-adm-es-ops-link" style="height:30px;padding:0 13px;font-size:12px">Open case &rarr;</a>'
                : '<button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Inspect</button>';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="eSIM ID"><b>' + esc(es.id) + '</b></td>' +
                '<td class="nv-mono" data-label="Order ID">' + esc(es.order_id) + '</td>' +
                '<td data-label="Account">' + esc(es.account) + '</td>' +
                '<td data-label="Region plan">' + esc(es.region) + '</td>' +
                '<td data-label="ICCID"><span class="nv-adm-bat-iccid" title="Click to copy full ICCID" data-copy-iccid="' + esc(es.iccid) + '">' + esc(es.iccid_masked) + '</span></td>' +
                '<td data-label="Provider">' + esc(es.provider) + '</td>' +
                '<td data-label="State"><span class="nv-pill ' + statusCls(es.state) + '">' + esc(es.state) + '</span></td>' +
                '<td class="is-right" data-label="Action">' + actionHtml + '</td>';

            tr.querySelector('[data-copy-iccid]')?.addEventListener('click', () => {
                if (window.nvAdminUi) window.nvAdminUi.copy(es.iccid, 'ICCID copied.');
            });
            const inspectBtn = tr.querySelector('button');
            if (inspectBtn) {
                inspectBtn.addEventListener('click', () => openEsimModal(es));
            }
            body.appendChild(tr);
        });
    }

    document.getElementById('bt-search-esim')?.addEventListener('input', renderEsim);
    const closeModal = () => { if (modal) modal.hidden = true; };
    document.getElementById('es-m-close')?.addEventListener('click', closeModal);
    document.getElementById('es-m-done')?.addEventListener('click', closeModal);
    modal?.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });
    renderEsim();
})();
</script>
