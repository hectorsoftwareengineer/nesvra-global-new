<?php

declare(strict_types=1);
/**
 * Ops Disputes & SLA Settings (app/ops/pages/disputes.php)
 * Consolidates disputes and sla.
 */

$dsE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$dsProfile  = nv_ops_get_profile();
$dsPerms    = is_array($dsProfile['permissions'] ?? null) ? $dsProfile['permissions'] : [];
$dsCanSla   = !empty($dsPerms['can_edit_sla']);
$dsRoleLbl  = (string) ($dsProfile['role_label'] ?? 'Operator');
$dsDisputes = nv_ops_get_disputes();
$dsSla      = nv_ops_get_sla();

$dsPreset = strtolower(trim((string) ($nvOpsPresetTab ?? 'disputes')));
$dsTab    = ($dsPreset === 'sla') ? 'sla' : 'disputes';

$dsPayload = [
    'initialTab' => $dsTab,
    'canSla'     => $dsCanSla,
    'disputes'   => array_map(static fn(array $d): array => array_merge($d, [
        'amount_label' => nv_ops_fmt((float) ($d['amount_usd'] ?? 0)),
    ]), $dsDisputes),
    'sla'        => $dsSla,
];
$dsJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-dsp { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-dsp-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-dtab {
    height: 35px; padding: 0 15px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-card); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-dtab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-dsp .nv-table th:first-child, .nv-ops-dsp .nv-table td:first-child { padding-left: 20px; }
.nv-ops-dsp .nv-table th:last-child, .nv-ops-dsp .nv-table td:last-child { padding-right: 20px; }
.nv-ops-sla-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-ops-field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 6px; }
.nv-ops-field input[type="number"] {
    width: 100%; height: 40px; padding: 0 12px; border-radius: 11px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: var(--nv-mono); font-size: 14px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-field input[type="number"] { background: var(--nv-card-2); }
.nv-ops-field input[disabled] { opacity: 0.55; cursor: not-allowed; }
.nv-ops-ferr { margin: 5px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad); }
.nv-ops-ferr[hidden] { display: none; }
.nv-ops-dsp-rbac {
    margin-bottom: 14px; padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
@media (max-width: 720px) { .nv-ops-sla-grid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-ops-dsp">
    <div class="nv-ops-dsp-tabs" role="tablist" aria-label="Disputes and SLA views">
        <button type="button" role="tab" class="nv-ops-dtab<?= $dsTab === 'disputes' ? ' is-active' : '' ?>" data-ds-tab="disputes">Dispute cases</button>
        <button type="button" role="tab" class="nv-ops-dtab<?= $dsTab === 'sla' ? ' is-active' : '' ?>" data-ds-tab="sla">SLA targets</button>
    </div>

    <section class="nv-card nv-card--flush" id="nv-ops-ds-cases"<?= $dsTab === 'disputes' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Refund &amp; dispute cases</h2>
                <small>Track response deadlines, evidence notes, and linked orders</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Dispute / Order</th>
                        <th>Customer</th>
                        <th>Reason</th>
                        <th class="is-right">Amount</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-ds-tbody"></tbody>
            </table>
        </div>
    </section>

    <section class="nv-card" id="nv-ops-ds-sla"<?= $dsTab === 'sla' ? '' : ' hidden' ?> style="max-width:740px">
        <h2 style="margin:0 0 4px;font-size:16.5px">First-response SLA targets</h2>
        <p style="margin:0 0 16px;font-size:13px;color:var(--nv-muted)">Applies across all incoming support tickets and Rihana AI handovers.</p>
        <?php if (!$dsCanSla): ?>
            <div class="nv-ops-dsp-rbac" role="note">Read-only for role <strong><?= $dsE($dsRoleLbl) ?></strong>. Editing SLA targets requires <em>Supervisor</em> permissions.</div>
        <?php endif; ?>
        <form id="nv-ops-sla-form" novalidate>
            <div class="nv-ops-sla-grid">
                <div class="nv-ops-field">
                    <label for="sla-urgent">Urgent (minutes)</label>
                    <input type="number" id="sla-urgent" name="urgent_minutes" min="5" value="<?= $dsE((int) ($dsSla['urgent_minutes'] ?? 30)) ?>"<?= !$dsCanSla ? ' disabled' : '' ?>>
                    <p class="nv-ops-ferr" data-field-err="urgent_minutes" hidden></p>
                </div>
                <div class="nv-ops-field">
                    <label for="sla-high">High (hours)</label>
                    <input type="number" id="sla-high" name="high_hours" min="1" value="<?= $dsE((int) ($dsSla['high_hours'] ?? 4)) ?>"<?= !$dsCanSla ? ' disabled' : '' ?>>
                    <p class="nv-ops-ferr" data-field-err="high_hours" hidden></p>
                </div>
                <div class="nv-ops-field">
                    <label for="sla-normal">Normal (hours)</label>
                    <input type="number" id="sla-normal" name="normal_hours" min="1" value="<?= $dsE((int) ($dsSla['normal_hours'] ?? 24)) ?>"<?= !$dsCanSla ? ' disabled' : '' ?>>
                    <p class="nv-ops-ferr" data-field-err="normal_hours" hidden></p>
                </div>
            </div>
            <label style="display:flex;align-items:center;gap:10px;margin-top:16px;font-size:13px;font-weight:600;color:var(--nv-ink);cursor:pointer">
                <input type="checkbox" id="sla-auto" name="auto_assign"<?= !empty($dsSla['auto_assign']) ? ' checked' : '' ?><?= !$dsCanSla ? ' disabled' : '' ?> style="width:16px;height:16px;accent-color:#2b5bff">
                <span>Auto-assign new tickets round-robin by queue</span>
            </label>
            <div style="margin-top:18px;display:flex;justify-content:flex-end">
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-ops-sla-save" style="height:38px;padding:0 18px"<?= !$dsCanSla ? ' disabled' : '' ?>>Save SLA targets</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($dsPayload, $dsJsonFlags) ?>;
    const disputes = Array.isArray(data.disputes) ? data.disputes.map((x) => Object.assign({}, x)) : [];
    const pCases = document.getElementById('nv-ops-ds-cases');
    const pSla = document.getElementById('nv-ops-ds-sla');
    const tbody = document.getElementById('nv-ops-ds-tbody');
    const slaForm = document.getElementById('nv-ops-sla-form');
    const slaBtn = document.getElementById('nv-ops-sla-save');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }

    function renderDisputes() {
        if (!tbody) return;
        tbody.innerHTML = '';
        disputes.forEach((d) => {
            const tr = document.createElement('tr');
            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Dispute');
            tdId.appendChild(make('b', 'nv-mono', d.id));
            const ol = make('a', 'nv-mono', d.order_id);
            ol.href = 'index.php?page=investigate&q=' + encodeURIComponent(d.order_id);
            ol.style.display = 'block'; ol.style.fontSize = '11.5px'; ol.style.color = 'var(--nv-brand-blue, #2b5bff)';
            tdId.appendChild(ol);

            const tdCu = make('td', '', d.customer); tdCu.setAttribute('data-label', 'Customer');
            const tdRs = make('td', '', d.reason); tdRs.setAttribute('data-label', 'Reason');
            const tdAm = make('td', 'is-right nv-mono'); tdAm.setAttribute('data-label', 'Amount'); tdAm.appendChild(make('b', '', d.amount_label));
            const tdDl = make('td', 'nv-mono', d.deadline); tdDl.setAttribute('data-label', 'Deadline');
            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + (d.status === 'Resolved' ? 'is-good' : 'is-warn'), d.status));

            const tdAct = make('td', 'is-right'); tdAct.setAttribute('data-label', 'Action');
            if (d.status === 'Resolved') {
                tdAct.appendChild(make('span', '', 'Closed'));
            } else {
                const btn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Submit evidence');
                btn.type = 'button'; btn.style.height = '29px'; btn.style.padding = '0 11px'; btn.style.fontSize = '12px';
                btn.addEventListener('click', () => {
                    window.nvOpsUi.openAuditReasonModal({
                        title: 'Update dispute ' + d.id,
                        desc: 'Attach evidence summary or resolution note for ' + d.order_id + ' (' + d.amount_label + ').',
                        confirmLabel: 'Submit & log',
                        onConfirm: async (reason) => {
                            const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('disputes.update', { id: d.id, reason }) : { ok: true };
                            if (!res || !res.ok) { toast((res && res.error) || 'Update failed.'); return false; }
                            d.status = 'Resolved';
                            d.reason = reason;
                            renderDisputes();
                            toast('Evidence submitted and ' + d.id + ' resolved.');
                            return true;
                        },
                    });
                });
                tdAct.appendChild(btn);
            }
            tr.appendChild(tdId); tr.appendChild(tdCu); tr.appendChild(tdRs);
            tr.appendChild(tdAm); tr.appendChild(tdDl); tr.appendChild(tdSt); tr.appendChild(tdAct);
            tbody.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-ds-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const t = btn.getAttribute('data-ds-tab') || 'disputes';
            document.querySelectorAll('[data-ds-tab]').forEach((b) => b.classList.toggle('is-active', b === btn));
            if (pCases) pCases.hidden = t !== 'disputes';
            if (pSla) pSla.hidden = t !== 'sla';
        });
    });

    if (slaForm) {
        slaForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!data.canSla) return;
            const payload = {
                urgent_minutes: Number(document.getElementById('sla-urgent')?.value || 30),
                high_hours: Number(document.getElementById('sla-high')?.value || 4),
                normal_hours: Number(document.getElementById('sla-normal')?.value || 24),
                auto_assign: Boolean(document.getElementById('sla-auto')?.checked),
            };
            if (slaBtn) slaBtn.disabled = true;
            const res = window.nvOpsApi ? await window.nvOpsApi.dispatch('sla.update', payload) : { ok: true };
            if (slaBtn) slaBtn.disabled = false;
            if (!res || !res.ok) {
                const fe = window.nvOpsUi.applyFieldErrors(slaForm, res && res.fieldErrors);
                toast(fe || (res && res.error) || 'Could not save SLA targets.');
                return;
            }
            window.nvOpsUi.applyFieldErrors(slaForm, {});
            toast('SLA targets saved.');
        });
    }

    renderDisputes();
})();
</script>
