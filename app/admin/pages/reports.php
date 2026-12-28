<?php

declare(strict_types=1);
/**
 * Admin Report Packs (app/admin/pages/reports.php)
 * Strictly single-function page for report packs table, family filters, Generate report modal, and live CSV download.
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_reports().
 */
$rpE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rpProfile = nv_adm_get_profile();
$rpCan     = !empty($rpProfile['permissions']['can_manage_finance']) || !empty($rpProfile['permissions']['can_manage_risk']);
$rpPacks   = array_values(nv_adm_get_reports());

$rpReadyCount = 0;
$rpTotalRows  = 0;
$rpFamilies   = [];
foreach ($rpPacks as $pk) {
    if (strcasecmp((string) ($pk['status'] ?? ''), 'Ready') === 0) {
        $rpReadyCount++;
    }
    $rpTotalRows += (int) ($pk['rows'] ?? 0);
    $fam = trim((string) ($pk['family'] ?? ''));
    if ($fam !== '' && !in_array($fam, $rpFamilies, true)) {
        $rpFamilies[] = $fam;
    }
}

$rpPayload = [
    'canGenerate' => $rpCan,
    'actor'       => (string) ($rpProfile['name'] ?? 'Grace Mwangi'),
    'packs'       => $rpPacks,
];
$rpFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rp { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rp-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rp-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-rp-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rp-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-rp-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-rp-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rp-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rp-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rp-bg); color: var(--rp-fg);
}
.nv-adm-rp-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-rp-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-rp-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.rp-tone-emerald { --rp-bg: rgba(10, 143, 94, 0.12);  --rp-fg: #0a8f5e; }
.rp-tone-blue    { --rp-bg: rgba(43, 91, 255, 0.12);  --rp-fg: #2b5bff; }
.rp-tone-violet  { --rp-bg: rgba(123, 92, 250, 0.13); --rp-fg: #6d4aff; }
.rp-tone-amber   { --rp-bg: rgba(245, 158, 11, 0.14); --rp-fg: #b45309; }
html[data-theme="dark"] .rp-tone-emerald { --rp-bg: rgba(52, 211, 153, 0.18); --rp-fg: #6ee7b7; }
html[data-theme="dark"] .rp-tone-blue    { --rp-bg: rgba(96, 165, 250, 0.18); --rp-fg: #93c5fd; }
html[data-theme="dark"] .rp-tone-violet  { --rp-bg: rgba(167, 139, 250, 0.18);--rp-fg: #c4b5fd; }
html[data-theme="dark"] .rp-tone-amber   { --rp-bg: rgba(245, 189, 92, 0.18); --rp-fg: #f5bd5c; }

.nv-adm-rp-top { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-adm-rp-fams { display: flex; gap: 7px; flex-wrap: wrap; align-items: center; }
.nv-adm-rfam {
    height: 30px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12px; font-weight: 600; cursor: pointer;
}
.nv-adm-rfam.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-rp button[disabled] { opacity: 0.45; cursor: not-allowed; }

.nv-adm-rp .nv-table th:first-child, .nv-adm-rp .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rp .nv-table th:last-child, .nv-adm-rp .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rp-num { font-variant-numeric: tabular-nums; }
.nv-adm-rp-empty { padding: 28px 20px !important; text-align: center; color: var(--nv-muted); font-size: 13px; }

.nv-adm-rp-dm {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-rp-dm[hidden] { display: none; }
.nv-adm-rp-dmbox {
    width: 100%; max-width: 470px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-rp-dmbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-rp-dmin { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rp-in, .nv-adm-rp-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-rp-in,
html[data-theme="dark"] .nv-adm-rp-sel { background: var(--nv-card-2); }
.nv-adm-rp-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }

@media (max-width: 1180px) { .nv-adm-rp-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-rp-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-rp">
    <?php if (!$rpCan): ?>
        <div class="nv-adm-rp-rbac" role="note">Read-only access for <strong><?= $rpE($rpProfile['role_label'] ?? 'Read only') ?></strong>. Generating custom report packs requires Finance Manager, Compliance Officer, or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-rp-kgrid" aria-label="Report packs KPIs">
        <article class="nv-adm-rp-kcard rp-tone-emerald">
            <div class="nv-adm-rp-kcard__top">
                <span class="nv-adm-rp-kcard__lbl">Report Packs Ready</span>
                <span class="nv-adm-rp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-rp-kcard__val" id="rp-kpi-ready"><?= $rpE(number_format($rpReadyCount)) ?></b>
            <span class="nv-adm-rp-kcard__sub">Pre-compiled &amp; downloadable</span>
        </article>
        <article class="nv-adm-rp-kcard rp-tone-blue">
            <div class="nv-adm-rp-kcard__top">
                <span class="nv-adm-rp-kcard__lbl">Indexed Rows</span>
                <span class="nv-adm-rp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></span>
            </div>
            <b class="nv-adm-rp-kcard__val" id="rp-kpi-rows"><?= $rpE(number_format($rpTotalRows)) ?></b>
            <span class="nv-adm-rp-kcard__sub">Across active reporting periods</span>
        </article>
        <article class="nv-adm-rp-kcard rp-tone-violet">
            <div class="nv-adm-rp-kcard__top">
                <span class="nv-adm-rp-kcard__lbl">Report Families</span>
                <span class="nv-adm-rp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg></span>
            </div>
            <b class="nv-adm-rp-kcard__val" id="rp-kpi-fams"><?= $rpE(number_format(count($rpFamilies))) ?></b>
            <span class="nv-adm-rp-kcard__sub">Executive, Finance &amp; Compliance</span>
        </article>
        <article class="nv-adm-rp-kcard rp-tone-amber">
            <div class="nv-adm-rp-kcard__top">
                <span class="nv-adm-rp-kcard__lbl">Export Format</span>
                <span class="nv-adm-rp-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>
            </div>
            <b class="nv-adm-rp-kcard__val">CSV</b>
            <span class="nv-adm-rp-kcard__sub">UTF-8 &middot; Formula-safe export</span>
        </article>
    </section>

    <div class="nv-adm-rp-top">
        <div class="nv-adm-rp-fams" role="group" aria-label="Filter report packs by family">
            <?php foreach (['All', 'Executive', 'Finance', 'Compliance'] as $fm): ?>
                <button type="button" class="nv-adm-rfam<?= $fm === 'All' ? ' is-active' : '' ?>" data-rp-fam="<?= $rpE($fm) ?>"><?= $rpE($fm) ?></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="nv-pbtn nv-pbtn--add" id="rp-gen-open" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$rpCan ? ' disabled' : '' ?>>+ Generate report</button>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Available report packs">
        <div class="nv-chead">
            <div>
                <h2>Report packs</h2>
                <small>Download structured CSV datasets; every download and custom run is logged</small>
            </div>
            <span class="nv-pill is-info" id="rp-cnt-packs"><?= $rpE(count($rpPacks)) ?> packs</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Report Name</th>
                        <th>Family</th>
                        <th>Period</th>
                        <th class="is-right">Rows</th>
                        <th>Status</th>
                        <th class="is-right">Export</th>
                    </tr>
                </thead>
                <tbody id="rp-packs-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-rp-dm" id="rp-gen-modal" role="dialog" aria-modal="true" aria-labelledby="rp-gm-title" hidden>
    <div class="nv-adm-rp-dmbox">
        <div class="nv-adm-rp-dmin">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="rp-gm-title" style="margin:0;font-size:17px;color:var(--nv-ink)">Generate custom report</h3>
                    <p style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)">Creates a new CSV report pack and records an audit reason.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rp-gm-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="rp-gen-form" style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
                <div>
                    <label class="nv-adm-rp-lbl" for="rp-f-name">Report name</label>
                    <input class="nv-adm-rp-in" id="rp-f-name" name="name" required placeholder="e.g. Q4 Margin &amp; FX Exposure Pack">
                </div>
                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px">
                    <div>
                        <label class="nv-adm-rp-lbl" for="rp-f-fam">Family</label>
                        <select class="nv-adm-rp-sel" id="rp-f-fam" name="family">
                            <option value="Executive">Executive</option>
                            <option value="Finance">Finance</option>
                            <option value="Compliance">Compliance</option>
                        </select>
                    </div>
                    <div>
                        <label class="nv-adm-rp-lbl" for="rp-f-period">Period</label>
                        <input class="nv-adm-rp-in" id="rp-f-period" name="period" required value="Dec 2026" placeholder="e.g. Dec 2026">
                    </div>
                </div>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="rp-gm-cancel" style="height:36px;padding:0 14px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px">Continue to audit sign-off</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const state = <?= json_encode($rpPayload, $rpFlags) ?>;
    const packsBody = document.getElementById('rp-packs-body');
    const genModal = document.getElementById('rp-gen-modal');
    const genForm = document.getElementById('rp-gen-form');
    let activeFamily = 'All';
    let nextReportNum = 304 + Math.max(0, (state.packs || []).length - 3);

    function esc(v) {
        return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function csvCell(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }
    function famClass(fam) {
        const f = String(fam || '').toLowerCase();
        if (f === 'executive') return 'is-info';
        if (f === 'finance') return 'is-good';
        if (f === 'compliance') return 'is-warn';
        return 'is-info';
    }
    function nowUtcIso() {
        return new Date().toISOString().replace(/\.\d{3}Z$/, 'Z');
    }
    function updateKpis() {
        const packs = state.packs || [];
        const ready = packs.filter((p) => String(p.status || '').toLowerCase() === 'ready').length;
        const rowsSum = packs.reduce((acc, p) => acc + (Number(p.rows) || 0), 0);
        const fams = new Set(packs.map((p) => String(p.family || '').trim()).filter(Boolean));
        const rEl = document.getElementById('rp-kpi-ready');
        const rwEl = document.getElementById('rp-kpi-rows');
        const fEl = document.getElementById('rp-kpi-fams');
        const cpEl = document.getElementById('rp-cnt-packs');
        if (rEl) rEl.textContent = ready.toLocaleString();
        if (rwEl) rwEl.textContent = rowsSum.toLocaleString();
        if (fEl) fEl.textContent = fams.size.toLocaleString();
        if (cpEl) cpEl.textContent = packs.length + (packs.length === 1 ? ' pack' : ' packs');
    }

    function triggerDownload(pack) {
        const lines = [
            ['Report ID', 'Report Name', 'Family', 'Period', 'Indexed Rows', 'Status', 'Generated By', 'Exported UTC'].map(csvCell).join(','),
            [pack.id, pack.name, pack.family, pack.period, pack.rows, pack.status, state.actor || 'Admin', nowUtcIso()].map(csvCell).join(','),
            ['Sample Metric', 'Segment', 'Value', 'Unit', 'Period', 'Verification', 'Owner', 'Notes'].map(csvCell).join(','),
            ['Platform GTV', pack.family, '1284520.00', 'USD', pack.period, 'Verified', state.actor || 'Admin', 'Executive summary row'].map(csvCell).join(','),
            ['Net Revenue', pack.family, '68240.00', 'USD', pack.period, 'Verified', state.actor || 'Admin', 'Margin reconciled'].map(csvCell).join(','),
            ['Fulfilment Rate', pack.family, '98.4', 'PCT', pack.period, 'Verified', state.actor || 'Admin', 'All divisions'].map(csvCell).join(','),
        ];
        const slug = String(pack.id || 'report').toLowerCase().replace(/[^a-z0-9-]+/g, '-');
        const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'nesvra-' + slug + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        if (window.nvAdminUi) window.nvAdminUi.toast('Downloaded ' + pack.name + ' (' + a.download + ').');
    }

    function renderPacks() {
        if (!packsBody) return;
        packsBody.innerHTML = '';
        const list = (state.packs || []).filter((p) => activeFamily === 'All' || String(p.family || '') === activeFamily);
        if (list.length === 0) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="7" class="nv-adm-rp-empty">No report packs found in the ' + esc(activeFamily) + ' family.</td>';
            packsBody.appendChild(tr);
            return;
        }
        list.forEach((p) => {
            const tr = document.createElement('tr');
            const stCls = String(p.status || '').toLowerCase() === 'ready' ? 'is-good' : 'is-warn';
            tr.innerHTML =
                '<td class="nv-mono" data-label="ID"><b>' + esc(p.id) + '</b></td>' +
                '<td data-label="Report Name"><span style="font-weight:600;color:var(--nv-ink)">' + esc(p.name) + '</span></td>' +
                '<td data-label="Family"><span class="nv-pill ' + famClass(p.family) + '">' + esc(p.family) + '</span></td>' +
                '<td data-label="Period">' + esc(p.period) + '</td>' +
                '<td class="is-right nv-mono nv-adm-rp-num" data-label="Rows">' + Number(p.rows || 0).toLocaleString() + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + stCls + '">' + esc(p.status || 'Ready') + '</span></td>' +
                '<td class="is-right" data-label="Export"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:29px;padding:0 12px;font-size:12px">Download CSV</button></td>';
            tr.querySelector('button').addEventListener('click', () => triggerDownload(p));
            packsBody.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-rp-fam]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeFamily = btn.getAttribute('data-rp-fam') || 'All';
            document.querySelectorAll('[data-rp-fam]').forEach((b) => b.classList.toggle('is-active', b === btn));
            renderPacks();
        });
    });

    function closeGenModal() { if (genModal) genModal.hidden = true; }
    document.getElementById('rp-gen-open')?.addEventListener('click', () => {
        if (!state.canGenerate) return;
        if (genModal) genModal.hidden = false;
    });
    document.getElementById('rp-gm-close')?.addEventListener('click', closeGenModal);
    document.getElementById('rp-gm-cancel')?.addEventListener('click', closeGenModal);
    genModal?.addEventListener('click', (e) => { if (e.target === genModal) closeGenModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && genModal && !genModal.hidden) closeGenModal(); });

    genForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const fd = new FormData(genForm);
        const name = String(fd.get('name') || '').trim();
        const family = String(fd.get('family') || 'Executive');
        const period = String(fd.get('period') || 'Dec 2026').trim();
        if (!name || !period) return;
        closeGenModal();
        window.nvAdminUi.openAuditReasonModal({
            title: 'Generate report: ' + name,
            desc: 'Compiles a new ' + family + ' CSV pack for ' + period + ' and logs the request.',
            confirmLabel: 'Generate & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('reports.generate', { name, family, period, reason });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Report generation failed.');
                    return false;
                }
                const estRows = family === 'Finance' ? 4280 : (family === 'Compliance' ? 640 : 2150);
                const pack = {
                    id: 'RPT-' + (nextReportNum++),
                    name,
                    family,
                    period,
                    rows: estRows,
                    status: 'Ready',
                };
                state.packs.unshift(pack);
                renderPacks();
                updateKpis();
                genForm.reset();
                const periodInput = document.getElementById('rp-f-period');
                if (periodInput) periodInput.value = 'Dec 2026';
                window.nvAdminUi.toast('Report pack ' + pack.id + ' generated and logged.');
                return true;
            },
        });
    });

    renderPacks();
    updateKpis();
})();
</script>
