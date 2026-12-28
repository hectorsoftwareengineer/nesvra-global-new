<?php

declare(strict_types=1);
/**
 * Ops Finance Reconciliation & Close Packs (app/ops/pages/reconciliation.php)
 * Consolidates payment-matching, provider-recon, and close.
 */

$rcE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rcProfile = nv_ops_get_profile();
$rcPerms   = is_array($rcProfile['permissions'] ?? null) ? $rcProfile['permissions'] : [];
$rcCanFin  = !empty($rcPerms['can_approve_finance']);
$rcRecon   = nv_ops_get_reconciliation();

$rcPreset = strtolower(trim((string) ($nvOpsPresetTab ?? 'unmatched')));
$rcTab    = in_array($rcPreset, ['unmatched', 'statements', 'close'], true) ? $rcPreset : 'unmatched';

$rcPayload = [
    'initialTab' => $rcTab,
    'canFin'     => $rcCanFin,
    'unmatched'  => array_map(static fn(array $u): array => array_merge($u, [
        'expected_label' => nv_ops_fmt((float) ($u['expected_usd'] ?? 0)),
        'received_label' => nv_ops_fmt((float) ($u['received_usd'] ?? 0)),
        'variance_label' => nv_ops_fmt((float) ($u['variance_usd'] ?? 0)),
    ]), is_array($rcRecon['unmatched'] ?? null) ? $rcRecon['unmatched'] : []),
    'statements' => array_map(static fn(array $s): array => array_merge($s, [
        'expected_label'  => nv_ops_fmt((float) ($s['expected_usd'] ?? 0)),
        'statement_label' => nv_ops_fmt((float) ($s['statement_usd'] ?? 0)),
        'variance_label'  => nv_ops_fmt((float) ($s['variance_usd'] ?? 0)),
    ]), is_array($rcRecon['provider_statements'] ?? null) ? $rcRecon['provider_statements'] : []),
    'closePacks' => array_map(static fn(array $c): array => array_merge($c, [
        'net_label' => nv_ops_fmt((float) ($c['net_usd'] ?? 0)),
    ]), is_array($rcRecon['close_packs'] ?? null) ? $rcRecon['close_packs'] : []),
];
$rcJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-rec { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-rec-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-rtab {
    display: inline-flex; align-items: center; gap: 7px; height: 35px; padding: 0 14px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-rtab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-rec .nv-table th:first-child, .nv-ops-rec .nv-table td:first-child { padding-left: 20px; }
.nv-ops-rec .nv-table th:last-child, .nv-ops-rec .nv-table td:last-child { padding-right: 20px; }
.nv-ops-rec button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-ops-var-bad { color: var(--nv-bad); font-weight: 700; }
</style>

<div class="nv-ops-rec">
    <div class="nv-ops-rec-tabs" role="tablist" aria-label="Reconciliation views">
        <button type="button" role="tab" class="nv-ops-rtab<?= $rcTab === 'unmatched' ? ' is-active' : '' ?>" data-rc-tab="unmatched">Unmatched payments</button>
        <button type="button" role="tab" class="nv-ops-rtab<?= $rcTab === 'statements' ? ' is-active' : '' ?>" data-rc-tab="statements">Provider statements</button>
        <button type="button" role="tab" class="nv-ops-rtab<?= $rcTab === 'close' ? ' is-active' : '' ?>" data-rc-tab="close">Financial close packs</button>
    </div>

    <section class="nv-card nv-card--flush" id="nv-ops-rc-unmatched"<?= $rcTab === 'unmatched' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Unmatched gateway payments</h2>
                <small>Correlate missing webhook events or FX fee deductions with an audit reason</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID / Gateway Ref</th>
                        <th>Source</th>
                        <th class="is-right">Expected</th>
                        <th class="is-right">Received</th>
                        <th class="is-right">Variance</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-rc-um-body"></tbody>
            </table>
        </div>
    </section>

    <section class="nv-card nv-card--flush" id="nv-ops-rc-statements"<?= $rcTab === 'statements' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Provider statement matching</h2>
                <small>Compare internal ledger expectations against supplier settlement statements</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Statement / Provider</th>
                        <th>Period</th>
                        <th class="is-right">Expected</th>
                        <th class="is-right">Statement</th>
                        <th class="is-right">Variance</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-rc-st-body"></tbody>
            </table>
        </div>
    </section>

    <section class="nv-card nv-card--flush" id="nv-ops-rc-close"<?= $rcTab === 'close' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Monthly financial close packs</h2>
                <small>Download finalized ledger reconciliation packs for accounting export</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Pack ID</th>
                        <th>Month</th>
                        <th class="is-right">Transactions</th>
                        <th class="is-right">Net volume</th>
                        <th>Generated</th>
                        <th>Status</th>
                        <th class="is-right">Export</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-rc-cl-body"></tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($rcPayload, $rcJsonFlags) ?>;
    const unmatched = Array.isArray(data.unmatched) ? data.unmatched.map((x) => Object.assign({}, x)) : [];
    const statements = Array.isArray(data.statements) ? data.statements.map((x) => Object.assign({}, x)) : [];
    const closePacks = Array.isArray(data.closePacks) ? data.closePacks : [];

    const pUm = document.getElementById('nv-ops-rc-unmatched');
    const pSt = document.getElementById('nv-ops-rc-statements');
    const pCl = document.getElementById('nv-ops-rc-close');
    const bUm = document.getElementById('nv-ops-rc-um-body');
    const bSt = document.getElementById('nv-ops-rc-st-body');
    const bCl = document.getElementById('nv-ops-rc-cl-body');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }
    function csvCell(v) {
        let s = String(v ?? '');
        if (/^[=+\-@\t\r]/.test(s)) s = "'" + s;
        return '"' + s.replace(/"/g, '""') + '"';
    }

    function renderUnmatched() {
        if (!bUm) return;
        bUm.innerHTML = '';
        unmatched.forEach((u) => {
            const tr = document.createElement('tr');
            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'ID');
            tdId.appendChild(make('b', 'nv-mono', u.id));
            const rf = make('div', 'nv-mono', u.ref + ' · ' + u.note);
            rf.style.fontSize = '11.5px'; rf.style.color = 'var(--nv-muted)';
            tdId.appendChild(rf);

            const tdSrc = make('td', '', u.source); tdSrc.setAttribute('data-label', 'Source');
            const tdExp = make('td', 'is-right nv-mono', u.expected_label); tdExp.setAttribute('data-label', 'Expected');
            const tdRec = make('td', 'is-right nv-mono', u.received_label); tdRec.setAttribute('data-label', 'Received');
            const tdVar = make('td', 'is-right nv-mono' + (u.variance_usd < 0 ? ' nv-ops-var-bad' : ''), u.variance_label);
            tdVar.setAttribute('data-label', 'Variance');

            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status');
            const isDone = u.status === 'Matched';
            tdSt.appendChild(make('span', 'nv-pill ' + (isDone ? 'is-good' : 'is-warn'), u.status));

            const tdAct = make('td', 'is-right'); tdAct.setAttribute('data-label', 'Action');
            if (isDone) {
                tdAct.appendChild(make('span', '', 'Resolved'));
            } else {
                const btn = make('button', 'nv-pbtn nv-pbtn--add', 'Match');
                btn.type = 'button'; btn.style.height = '29px'; btn.style.padding = '0 12px'; btn.style.fontSize = '12px';
                btn.disabled = !data.canFin;
                btn.addEventListener('click', () => {
                    window.nvOpsUi.openAuditReasonModal({
                        title: 'Match payment ' + u.ref,
                        desc: 'Record correlation or write-off for variance ' + u.variance_label + ' (' + u.source + ').',
                        confirmLabel: 'Mark matched',
                        onConfirm: async (reason) => {
                            const res = window.nvOpsApi
                                ? await window.nvOpsApi.dispatch('reconciliation.match', { id: u.id, ref: u.ref, reason })
                                : { ok: true };
                            if (!res || !res.ok) { toast((res && res.error) || 'Failed to match.'); return false; }
                            u.status = 'Matched';
                            u.note = reason;
                            renderUnmatched();
                            toast(u.id + ' matched and logged.');
                            return true;
                        },
                    });
                });
                tdAct.appendChild(btn);
            }
            tr.appendChild(tdId); tr.appendChild(tdSrc); tr.appendChild(tdExp);
            tr.appendChild(tdRec); tr.appendChild(tdVar); tr.appendChild(tdSt); tr.appendChild(tdAct);
            bUm.appendChild(tr);
        });
    }

    function renderStatements() {
        if (!bSt) return;
        bSt.innerHTML = '';
        statements.forEach((s) => {
            const tr = document.createElement('tr');
            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Statement');
            tdId.appendChild(make('b', 'nv-mono', s.id));
            const sn = make('div', '', s.source + ' · ' + s.note);
            sn.style.fontSize = '11.5px'; sn.style.color = 'var(--nv-muted)';
            tdId.appendChild(sn);

            const tdPd = make('td', '', s.period); tdPd.setAttribute('data-label', 'Period');
            const tdExp = make('td', 'is-right nv-mono', s.expected_label); tdExp.setAttribute('data-label', 'Expected');
            const tdStm = make('td', 'is-right nv-mono', s.statement_label); tdStm.setAttribute('data-label', 'Statement');
            const tdVar = make('td', 'is-right nv-mono' + (s.variance_usd < 0 ? ' nv-ops-var-bad' : ''), s.variance_label);
            tdVar.setAttribute('data-label', 'Variance');

            const isOk = s.status === 'Reconciled';
            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + (isOk ? 'is-good' : 'is-bad'), s.status));

            const tdAct = make('td', 'is-right'); tdAct.setAttribute('data-label', 'Action');
            if (isOk) {
                tdAct.appendChild(make('span', '', 'Balanced'));
            } else {
                const btn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Mark reconciled');
                btn.type = 'button'; btn.style.height = '29px'; btn.style.padding = '0 12px'; btn.style.fontSize = '12px';
                btn.disabled = !data.canFin;
                btn.addEventListener('click', () => {
                    window.nvOpsUi.openAuditReasonModal({
                        title: 'Reconcile ' + s.source + ' (' + s.id + ')',
                        desc: 'Document resolution for variance ' + s.variance_label + '.',
                        confirmLabel: 'Reconcile',
                        onConfirm: async (reason) => {
                            const res = window.nvOpsApi
                                ? await window.nvOpsApi.dispatch('reconciliation.resolve', { id: s.id, reason })
                                : { ok: true };
                            if (!res || !res.ok) { toast((res && res.error) || 'Failed to reconcile.'); return false; }
                            s.status = 'Reconciled';
                            s.note = reason;
                            renderStatements();
                            toast(s.id + ' marked reconciled.');
                            return true;
                        },
                    });
                });
                tdAct.appendChild(btn);
            }
            tr.appendChild(tdId); tr.appendChild(tdPd); tr.appendChild(tdExp);
            tr.appendChild(tdStm); tr.appendChild(tdVar); tr.appendChild(tdSt); tr.appendChild(tdAct);
            bSt.appendChild(tr);
        });
    }

    function renderClose() {
        if (!bCl) return;
        bCl.innerHTML = '';
        closePacks.forEach((c) => {
            const tr = document.createElement('tr');
            const tdId = document.createElement('td'); tdId.setAttribute('data-label', 'Pack'); tdId.appendChild(make('b', 'nv-mono', c.id));
            const tdMo = make('td', '', c.month); tdMo.setAttribute('data-label', 'Month');
            const tdRw = make('td', 'is-right nv-mono', Number(c.rows || 0).toLocaleString()); tdRw.setAttribute('data-label', 'Transactions');
            const tdNet = make('td', 'is-right nv-mono'); tdNet.setAttribute('data-label', 'Net volume'); tdNet.appendChild(make('b', '', c.net_label));
            const tdGen = make('td', 'nv-mono', c.generated); tdGen.setAttribute('data-label', 'Generated');
            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status'); tdSt.appendChild(make('span', 'nv-pill is-good', c.status));
            const tdAct = make('td', 'is-right'); tdAct.setAttribute('data-label', 'Export');
            const btn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Export CSV');
            btn.type = 'button'; btn.style.height = '29px'; btn.style.padding = '0 12px'; btn.style.fontSize = '12px';
            btn.addEventListener('click', () => {
                const csv = [
                    ['Pack ID', 'Month', 'Transactions', 'Net USD', 'Generated', 'Status'].map(csvCell).join(','),
                    [c.id, c.month, c.rows, Number(c.net_usd || 0).toFixed(2), c.generated, c.status].map(csvCell).join(','),
                ].join('\r\n') + '\r\n';
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url; a.download = c.id.toLowerCase() + '.csv';
                document.body.appendChild(a); a.click(); document.body.removeChild(a);
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                toast('Exported ' + c.id + '.csv');
            });
            tdAct.appendChild(btn);

            tr.appendChild(tdId); tr.appendChild(tdMo); tr.appendChild(tdRw);
            tr.appendChild(tdNet); tr.appendChild(tdGen); tr.appendChild(tdSt); tr.appendChild(tdAct);
            bCl.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-rc-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.getAttribute('data-rc-tab') || 'unmatched';
            document.querySelectorAll('[data-rc-tab]').forEach((b) => b.classList.toggle('is-active', b === btn));
            if (pUm) pUm.hidden = t !== 'unmatched';
            if (pSt) pSt.hidden = t !== 'statements';
            if (pCl) pCl.hidden = t !== 'close';
        });
    });

    renderUnmatched();
    renderStatements();
    renderClose();
})();
</script>
