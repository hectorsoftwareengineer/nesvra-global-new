<?php

declare(strict_types=1);
/**
 * Admin Immutable Audit Log (app/admin/pages/audit.php)
 * Strictly single-function page for append-only audit events, search/role filter, formula-safe CSV export, and JSON Inspect modal.
 * Hydrated strictly via nv_adm_get_audit().
 */
$auE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$auLogs = array_values(nv_adm_get_audit());

$auTotalCount      = count($auLogs);
$auFinanceCount    = 0;
$auComplianceCount = 0;
$auRoles           = [];

foreach ($auLogs as $lg) {
    $act = strtoupper((string) ($lg['action'] ?? ''));
    $role = trim((string) ($lg['role'] ?? ''));
    if ($role !== '' && !in_array($role, $auRoles, true)) {
        $auRoles[] = $role;
    }
    if (preg_match('/SETTLEMENT|LEDGER|TREASURY|REFUND|PAYOUT|RECON|FINANCE|ADJUST/', $act)) {
        $auFinanceCount++;
    }
    if (preg_match('/KYC|KYB|RISK|PRIVACY|AML|COMPLIANCE|SANCTION|FRAUD/', $act)) {
        $auComplianceCount++;
    }
}
sort($auRoles);

$auFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-aud { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-aud-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-aud-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-aud-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-aud-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-aud-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-aud-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--au-bg); color: var(--au-fg);
}
.nv-adm-aud-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-aud-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-aud-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.au-tone-blue    { --au-bg: rgba(43, 91, 255, 0.12);  --au-fg: #2b5bff; }
.au-tone-amber   { --au-bg: rgba(245, 158, 11, 0.14); --au-fg: #b45309; }
.au-tone-violet  { --au-bg: rgba(123, 92, 250, 0.13); --au-fg: #6d4aff; }
.au-tone-emerald { --au-bg: rgba(10, 143, 94, 0.12);  --au-fg: #0a8f5e; }
html[data-theme="dark"] .au-tone-blue    { --au-bg: rgba(96, 165, 250, 0.18); --au-fg: #93c5fd; }
html[data-theme="dark"] .au-tone-amber   { --au-bg: rgba(245, 189, 92, 0.18); --au-fg: #f5bd5c; }
html[data-theme="dark"] .au-tone-violet  { --au-bg: rgba(167, 139, 250, 0.18);--au-fg: #c4b5fd; }
html[data-theme="dark"] .au-tone-emerald { --au-bg: rgba(52, 211, 153, 0.18); --au-fg: #6ee7b7; }

.nv-adm-aud-lock {
    display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; border-radius: 999px;
    border: 1px solid rgba(10, 143, 94, 0.3); background: rgba(10, 143, 94, 0.08);
    color: #0a8f5e; font-size: 12px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-aud-lock {
    color: #6ee7b7; background: rgba(52, 211, 153, 0.12); border-color: rgba(52, 211, 153, 0.32);
}
.nv-adm-aud-lock svg { width: 13px; height: 13px; }

.nv-adm-aud-tools { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
.nv-adm-aud-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-aud-q, .nv-adm-aud-sel {
    height: 34px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
.nv-adm-aud-q { min-width: 240px; }
html[data-theme="dark"] .nv-adm-aud-q,
html[data-theme="dark"] .nv-adm-aud-sel { background: var(--nv-card-2); }

.nv-adm-aud .nv-table th:first-child, .nv-adm-aud .nv-table td:first-child { padding-left: 20px; }
.nv-adm-aud .nv-table th:last-child, .nv-adm-aud .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-aud-empty { padding: 28px 20px !important; text-align: center; color: var(--nv-muted); font-size: 13px; }

.nv-adm-aud-dm {
    position: fixed; inset: 0; z-index: 138; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-aud-dm[hidden] { display: none; }
.nv-adm-aud-dmbox {
    width: 100%; max-width: 560px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-aud-dmbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-aud-dmin {
    border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line);
}
.nv-adm-aud-json {
    margin: 14px 0 0; padding: 14px 16px; border-radius: 12px;
    border: 1px solid var(--nv-line); background: var(--nv-surface); color: var(--nv-ink);
    font-family: var(--nv-mono); font-size: 12px; line-height: 1.55;
    overflow-x: auto; max-height: 320px; white-space: pre;
}
html[data-theme="dark"] .nv-adm-aud-json { background: #14151a; color: #e2e8f0; border-color: rgba(255, 255, 255, 0.08); }

@media (max-width: 1180px) { .nv-adm-aud-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-aud-kgrid { grid-template-columns: minmax(0, 1fr); } .nv-adm-aud-q { min-width: 0; width: 100%; } }
</style>

<div class="nv-adm-aud">
    <section class="nv-adm-aud-kgrid" aria-label="Audit trail KPIs">
        <article class="nv-adm-aud-kcard au-tone-blue">
            <div class="nv-adm-aud-kcard__top">
                <span class="nv-adm-aud-kcard__lbl">Audit Events</span>
                <span class="nv-adm-aud-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-aud-kcard__val"><?= $auE(number_format($auTotalCount)) ?></b>
            <span class="nv-adm-aud-kcard__sub">Indexed administrative records</span>
        </article>
        <article class="nv-adm-aud-kcard au-tone-amber">
            <div class="nv-adm-aud-kcard__top">
                <span class="nv-adm-aud-kcard__lbl">Finance / 4-Eyes Actions</span>
                <span class="nv-adm-aud-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-aud-kcard__val"><?= $auE(number_format($auFinanceCount)) ?></b>
            <span class="nv-adm-aud-kcard__sub">Settlement, ledger &amp; payout approvals</span>
        </article>
        <article class="nv-adm-aud-kcard au-tone-violet">
            <div class="nv-adm-aud-kcard__top">
                <span class="nv-adm-aud-kcard__lbl">Compliance Decisions</span>
                <span class="nv-adm-aud-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <b class="nv-adm-aud-kcard__val"><?= $auE(number_format($auComplianceCount)) ?></b>
            <span class="nv-adm-aud-kcard__sub">KYC, risk &amp; privacy determinations</span>
        </article>
        <article class="nv-adm-aud-kcard au-tone-emerald">
            <div class="nv-adm-aud-kcard__top">
                <span class="nv-adm-aud-kcard__lbl">Storage Mode</span>
                <span class="nv-adm-aud-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            </div>
            <b class="nv-adm-aud-kcard__val">Immutable</b>
            <span class="nv-adm-aud-kcard__sub">Append-only &middot; Read-only retention</span>
        </article>
    </section>

    <div class="nv-adm-aud-tools">
        <div class="nv-adm-aud-filters">
            <input type="search" id="nv-adm-au-q" class="nv-adm-aud-q" placeholder="Search actor, action, target, reason..." aria-label="Search audit events">
            <select id="nv-adm-au-role" class="nv-adm-aud-sel" aria-label="Filter by role">
                <option value="">All roles</option>
                <?php foreach ($auRoles as $rl): ?>
                    <option value="<?= $auE($rl) ?>"><?= $auE($rl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="nv-adm-aud-filters">
            <span class="nv-adm-aud-lock" aria-label="Immutable read-only storage">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Immutable &middot; Read-only
            </span>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-adm-au-csv" style="height:34px;padding:0 15px;font-size:12.5px">Export CSV</button>
        </div>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Immutable platform audit log">
        <div class="nv-chead">
            <div>
                <h2>Immutable audit trail</h2>
                <small>Read-only ledger of privileged actions, approvals, and configuration changes</small>
            </div>
            <span class="nv-pill is-info" id="nv-adm-au-cnt"><?= $auE($auTotalCount) ?> events</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Actor &amp; Role</th>
                        <th>Action</th>
                        <th>Target</th>
                        <th>Reason</th>
                        <th>Time (UTC)</th>
                        <th class="is-right">Record</th>
                    </tr>
                </thead>
                <tbody id="nv-adm-au-body">
                    <?php foreach ($auLogs as $lg):
                        $rec = [
                            'id'       => (string) ($lg['id'] ?? ''),
                            'actor'    => (string) ($lg['actor'] ?? ''),
                            'role'     => (string) ($lg['role'] ?? ''),
                            'action'   => (string) ($lg['action'] ?? ''),
                            'target'   => (string) ($lg['target'] ?? ''),
                            'reason'   => (string) ($lg['reason'] ?? ''),
                            'time_utc' => (string) ($lg['time_utc'] ?? ''),
                            'storage'  => 'immutable_append_only',
                        ];
                        $searchBlob = strtolower(implode(' ', [$rec['id'], $rec['actor'], $rec['role'], $rec['action'], $rec['target'], $rec['reason']]));
                        $recJson = json_encode($rec, $auFlags);
                    ?>
                        <tr data-au-row
                            data-role="<?= $auE($rec['role']) ?>"
                            data-search="<?= $auE($searchBlob) ?>"
                            data-record="<?= $auE($recJson) ?>">
                            <td class="nv-mono" data-label="ID"><b><?= $auE($rec['id']) ?></b></td>
                            <td data-label="Actor &amp; Role">
                                <span style="font-weight:600;color:var(--nv-ink)"><?= $auE($rec['actor']) ?></span>
                                <div style="font-size:11.5px;color:var(--nv-muted)"><?= $auE($rec['role']) ?></div>
                            </td>
                            <td data-label="Action"><span class="nv-pill is-info nv-mono"><?= $auE($rec['action']) ?></span></td>
                            <td class="nv-mono" data-label="Target"><?= $auE($rec['target']) ?></td>
                            <td data-label="Reason"><?= $auE($rec['reason']) ?></td>
                            <td class="nv-mono" data-label="Time (UTC)" style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $auE($rec['time_utc']) ?></td>
                            <td class="is-right" data-label="Record">
                                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-au-inspect style="height:29px;padding:0 12px;font-size:12px">Inspect</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <tr id="nv-adm-au-empty" hidden>
                        <td colspan="7" class="nv-adm-aud-empty">No audit events match your current search or role filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-aud-dm" id="nv-adm-au-modal" role="dialog" aria-modal="true" aria-labelledby="nv-adm-au-mtitle" hidden>
    <div class="nv-adm-aud-dmbox">
        <div class="nv-adm-aud-dmin">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
                <div>
                    <h3 id="nv-adm-au-mtitle" style="margin:0;font-size:17px;color:var(--nv-ink)">Audit Event Record</h3>
                    <p style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)">Immutable snapshot stored in append-only retention.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-adm-au-mclose" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <pre class="nv-adm-aud-json" id="nv-adm-au-mjson">{}</pre>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-adm-au-copy" style="height:34px;padding:0 16px;font-size:12.5px">Copy JSON</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-au-row]'));
    const qEl = document.getElementById('nv-adm-au-q');
    const roleEl = document.getElementById('nv-adm-au-role');
    const cntEl = document.getElementById('nv-adm-au-cnt');
    const emptyEl = document.getElementById('nv-adm-au-empty');
    const csvBtn = document.getElementById('nv-adm-au-csv');
    const modal = document.getElementById('nv-adm-au-modal');
    const mTitle = document.getElementById('nv-adm-au-mtitle');
    const mJson = document.getElementById('nv-adm-au-mjson');
    const mClose = document.getElementById('nv-adm-au-mclose');
    const mCopy = document.getElementById('nv-adm-au-copy');
    let activeJson = '{}';

    function applyFilter() {
        const q = qEl ? qEl.value.trim().toLowerCase() : '';
        const role = roleEl ? roleEl.value : '';
        let vis = 0;
        rows.forEach((tr) => {
            const okRole = !role || tr.getAttribute('data-role') === role;
            const okQ = !q || (tr.getAttribute('data-search') || '').includes(q);
            const show = okRole && okQ;
            tr.hidden = !show;
            if (show) vis++;
        });
        if (cntEl) cntEl.textContent = vis + (vis === 1 ? ' event' : ' events');
        if (emptyEl) emptyEl.hidden = vis !== 0;
    }

    if (qEl) qEl.addEventListener('input', applyFilter);
    if (roleEl) roleEl.addEventListener('change', applyFilter);

    function openRecord(rec) {
        activeJson = JSON.stringify(rec, null, 2);
        if (mTitle) mTitle.textContent = 'Audit Event Record: ' + (rec.id || '');
        if (mJson) mJson.textContent = activeJson;
        if (modal) modal.hidden = false;
    }
    function closeRecord() { if (modal) modal.hidden = true; }

    rows.forEach((tr) => {
        const btn = tr.querySelector('[data-au-inspect]');
        if (!btn) return;
        btn.addEventListener('click', () => {
            try {
                const rec = JSON.parse(tr.getAttribute('data-record') || '{}');
                openRecord(rec);
            } catch (err) {
                openRecord({ error: 'Unable to parse audit record' });
            }
        });
    });

    if (mClose) mClose.addEventListener('click', closeRecord);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeRecord(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeRecord(); });
    if (mCopy) {
        mCopy.addEventListener('click', () => {
            if (window.nvAdminUi) window.nvAdminUi.copy(activeJson, 'Audit event JSON copied.');
        });
    }

    function csvCell(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }

    if (csvBtn) {
        csvBtn.addEventListener('click', () => {
            const visible = rows.filter((tr) => !tr.hidden);
            const lines = [['ID', 'Actor', 'Role', 'Action', 'Target', 'Reason', 'Timestamp UTC'].map(csvCell).join(',')];
            visible.forEach((tr) => {
                try {
                    const r = JSON.parse(tr.getAttribute('data-record') || '{}');
                    lines.push([r.id, r.actor, r.role, r.action, r.target, r.reason, r.time_utc].map(csvCell).join(','));
                } catch (err) {}
            });
            const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'nesvra-admin-audit.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            if (window.nvAdminUi) window.nvAdminUi.toast('Exported ' + visible.length + ' audit events to nesvra-admin-audit.csv.');
        });
    }
})();
</script>
