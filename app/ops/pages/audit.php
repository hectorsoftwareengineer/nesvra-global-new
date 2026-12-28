<?php

declare(strict_types=1);
/**
 * Ops Immutable Audit Log (app/ops/pages/audit.php)
 * Read-only record of every manual retry, approval decision, code reveal, and routing change.
 */

$auE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$auLogs = nv_ops_get_audit_log();
$auActions = ['All'];
foreach ($auLogs as $lg) {
    $act = (string) ($lg['action'] ?? '');
    if ($act !== '' && !in_array($act, $auActions, true)) {
        $auActions[] = $act;
    }
}
?>
<style>
.nv-ops-aud { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-aud-bar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-ops-aud-pills { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-ops-apill {
    height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-family: var(--nv-mono); font-size: 11.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-apill.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-aud-q {
    height: 34px; min-width: 220px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px;
}
html[data-theme="dark"] .nv-ops-aud-q { background: var(--nv-card-2); }
.nv-ops-aud .nv-table th:first-child, .nv-ops-aud .nv-table td:first-child { padding-left: 20px; }
.nv-ops-aud .nv-table th:last-child, .nv-ops-aud .nv-table td:last-child { padding-right: 20px; }
</style>

<div class="nv-ops-aud">
    <div class="nv-ops-aud-bar">
        <div class="nv-ops-aud-pills" role="group" aria-label="Filter by audit action">
            <?php foreach ($auActions as $ac): ?>
                <button type="button" class="nv-ops-apill<?= $ac === 'All' ? ' is-active' : '' ?>" data-au-act="<?= $auE($ac) ?>"><?= $auE($ac) ?></button>
            <?php endforeach; ?>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <input type="search" id="nv-ops-au-q" class="nv-ops-aud-q" placeholder="Search actor, target, reason...">
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ops-au-csv" style="height:34px;padding:0 15px;font-size:12.5px">Export CSV</button>
        </div>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Immutable audit trail">
        <div class="nv-chead">
            <div>
                <h2>Operations audit trail</h2>
                <small>Append-only, read-only log of sensitive actions taken across all Ops roles</small>
            </div>
            <span class="nv-pill is-info" id="nv-ops-au-cnt"><?= $auE(count($auLogs)) ?> entries</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Audit ID</th>
                        <th>Actor &amp; Role</th>
                        <th>Action</th>
                        <th>Target</th>
                        <th>Reason</th>
                        <th class="is-right">Time (UTC)</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-au-body">
                    <?php foreach ($auLogs as $lg):
                        $target = (string) ($lg['target'] ?? '');
                        $isOrder = str_starts_with($target, 'ORD-');
                        $blob = strtolower(implode(' ', [$lg['id'], $lg['actor'], $lg['role'], $lg['action'], $target, $lg['reason']]));
                    ?>
                        <tr data-au-row
                            data-action="<?= $auE($lg['action']) ?>"
                            data-search="<?= $auE($blob) ?>"
                            data-id="<?= $auE($lg['id']) ?>"
                            data-actor="<?= $auE($lg['actor']) ?>"
                            data-role="<?= $auE($lg['role']) ?>"
                            data-target="<?= $auE($target) ?>"
                            data-reason="<?= $auE($lg['reason']) ?>"
                            data-time="<?= $auE($lg['time_utc']) ?>">
                            <td class="nv-mono" data-label="Audit ID"><b><?= $auE($lg['id']) ?></b></td>
                            <td data-label="Actor">
                                <span style="font-weight:600;color:var(--nv-ink)"><?= $auE($lg['actor']) ?></span>
                                <div style="font-size:11.5px;color:var(--nv-muted)"><?= $auE($lg['role']) ?></div>
                            </td>
                            <td data-label="Action"><span class="nv-pill is-info nv-mono"><?= $auE($lg['action']) ?></span></td>
                            <td data-label="Target">
                                <?php if ($isOrder): ?>
                                    <a class="nv-mono" href="index.php?page=investigate&amp;q=<?= urlencode($target) ?>" style="color:var(--nv-brand-blue,#2b5bff);font-weight:600"><?= $auE($target) ?></a>
                                <?php else: ?>
                                    <span class="nv-mono"><?= $auE($target) ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Reason"><?= $auE($lg['reason']) ?></td>
                            <td class="is-right nv-mono" data-label="Time" style="font-size:12px;color:var(--nv-muted);white-space:nowrap"><?= $auE($lg['time_utc']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const rows = Array.from(document.querySelectorAll('[data-au-row]'));
    const qEl = document.getElementById('nv-ops-au-q');
    const cntEl = document.getElementById('nv-ops-au-cnt');
    const csvBtn = document.getElementById('nv-ops-au-csv');
    let activeAction = 'All';

    function apply() {
        const q = qEl ? qEl.value.trim().toLowerCase() : '';
        let vis = 0;
        rows.forEach((tr) => {
            const okA = activeAction === 'All' || tr.getAttribute('data-action') === activeAction;
            const okQ = !q || (tr.getAttribute('data-search') || '').includes(q);
            const show = okA && okQ;
            tr.hidden = !show;
            if (show) vis++;
        });
        if (cntEl) cntEl.textContent = vis + (vis === 1 ? ' entry' : ' entries');
    }

    document.querySelectorAll('[data-au-act]').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeAction = btn.getAttribute('data-au-act') || 'All';
            document.querySelectorAll('[data-au-act]').forEach((b) => b.classList.toggle('is-active', b === btn));
            apply();
        });
    });
    if (qEl) qEl.addEventListener('input', apply);

    function csvCell(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }

    if (csvBtn) {
        csvBtn.addEventListener('click', () => {
            const list = rows.filter((r) => !r.hidden);
            const lines = [['Audit ID', 'Actor', 'Role', 'Action', 'Target', 'Reason', 'Timestamp UTC'].map(csvCell).join(',')];
            list.forEach((r) => {
                lines.push([
                    r.getAttribute('data-id'),
                    r.getAttribute('data-actor'),
                    r.getAttribute('data-role'),
                    r.getAttribute('data-action'),
                    r.getAttribute('data-target'),
                    r.getAttribute('data-reason'),
                    r.getAttribute('data-time'),
                ].map(csvCell).join(','));
            });
            const blob = new Blob([lines.join('\r\n') + '\r\n'], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url; a.download = 'ops-audit-log.csv';
            document.body.appendChild(a); a.click(); document.body.removeChild(a);
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            if (window.nvOpsUi) window.nvOpsUi.toast('Exported ' + list.length + ' audit entries.');
        });
    }
})();
</script>
