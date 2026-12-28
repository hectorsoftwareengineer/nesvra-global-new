<?php

declare(strict_types=1);
/**
 * Ops Digital Codes & Bulk Batches (app/ops/pages/codes.php)
 * Tab 1: Masked digital code review with audit-logged reveal & reissue.
 * Tab 2: Cross-channel bulk batch monitor with failed-row drill-down modal & retry/refund.
 */

$cdE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$cdProfile = nv_ops_get_profile();
$cdPerms   = is_array($cdProfile['permissions'] ?? null) ? $cdProfile['permissions'] : [];
$cdCanReveal = !empty($cdPerms['can_reveal_codes']);
$cdCanRetry  = !empty($cdPerms['can_retry']);
$cdRoleLbl   = (string) ($cdProfile['role_label'] ?? 'Operator');

$cdCodes   = nv_ops_get_codes();
$cdBatches = nv_ops_get_batches();
$cdPreset  = strtolower(trim((string) ($nvOpsPresetTab ?? 'codes')));
$cdTab     = ($cdPreset === 'batches') ? 'batches' : 'codes';

$cdFlaggedCount = count(array_filter($cdCodes, static fn(array $c): bool => in_array((string) ($c['status'] ?? ''), ['Flagged', 'Held'], true)));
$cdPartialCount = count(array_filter($cdBatches, static fn(array $b): bool => (int) ($b['failed'] ?? 0) > 0));

$cdPayload = [
    'initialTab' => $cdTab,
    'canReveal'  => $cdCanReveal,
    'canRetry'   => $cdCanRetry,
    'roleLabel'  => $cdRoleLbl,
    'codes'      => $cdCodes,
    'batches'    => array_map(static fn(array $b): array => array_merge($b, [
        'total_label' => nv_ops_fmt((float) ($b['total_usd'] ?? 0)),
        'failed_rows' => array_map(static fn(array $fr): array => array_merge($fr, [
            'amount_label' => nv_ops_fmt((float) ($fr['amount_usd'] ?? 0)),
        ]), is_array($b['failed_rows'] ?? null) ? $b['failed_rows'] : []),
    ]), $cdBatches),
];
$cdJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-cod { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-cod-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-ctab {
    display: inline-flex; align-items: center; gap: 7px; height: 36px; padding: 0 15px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 13px; font-weight: 600; cursor: pointer;
}
.nv-ops-ctab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-ccnt {
    display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px;
    padding: 0 6px; border-radius: 999px; background: var(--nv-card-2); color: var(--nv-ink-2);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
}
.nv-ops-ctab.is-active .nv-ops-ccnt { background: rgba(255, 255, 255, 0.2); color: inherit; }

.nv-ops-codechip {
    display: inline-flex; align-items: center; gap: 6px; padding: 4px 9px; border-radius: 8px;
    background: var(--nv-card-2); border: 1px solid var(--nv-line); font-family: var(--nv-mono);
    font-size: 12px; font-weight: 600; color: var(--nv-ink);
}
.nv-ops-progwrap { display: flex; align-items: center; gap: 9px; min-width: 150px; }
.nv-ops-progbar { flex: 1; height: 7px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; }
.nv-ops-progfill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #0a8f5e 0%, #22c55e 100%); }
.nv-ops-progfill.is-partial { background: linear-gradient(90deg, #f59e0b 0%, #d97706 100%); }
.nv-ops-cod .nv-table th:first-child, .nv-ops-cod .nv-table td:first-child { padding-left: 20px; }
.nv-ops-cod .nv-table th:last-child, .nv-ops-cod .nv-table td:last-child { padding-right: 20px; }
.nv-ops-cod-acts { display: inline-flex; align-items: center; gap: 6px; flex-wrap: nowrap; white-space: nowrap; justify-content: flex-end; }
.nv-ops-cod-acts button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-ops-cod-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-cod-rbac { background: rgba(245, 158, 11, 0.14); color: #fcd34d; }

.nv-ops-bm-modal {
    position: fixed; inset: 0; z-index: 128; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-ops-bm-modal[hidden] { display: none; }
.nv-ops-bm-box {
    width: 100%; max-width: 680px; max-height: 86vh; overflow-y: auto; padding: 8px;
    border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-ops-bm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-ops-bm-inner { border-radius: 16px; padding: 20px; background: var(--nv-card); border: 1px solid var(--nv-line); }
</style>

<div class="nv-ops-cod">
    <?php if (!$cdCanReveal): ?>
        <div class="nv-ops-cod-rbac" role="note">
            Read-only code access for role <strong><?= $cdE($cdRoleLbl) ?></strong>. Revealing masked codes requires <em>Operations agent</em> or <em>Supervisor</em> permissions.
        </div>
    <?php endif; ?>

    <div class="nv-ops-cod-tabs" role="tablist" aria-label="Codes and batches views">
        <button type="button" role="tab" class="nv-ops-ctab<?= $cdTab === 'codes' ? ' is-active' : '' ?>" data-cd-tab="codes" aria-selected="<?= $cdTab === 'codes' ? 'true' : 'false' ?>">
            <span>Digital code review</span>
            <span class="nv-ops-ccnt"><?= $cdE($cdFlaggedCount) ?></span>
        </button>
        <button type="button" role="tab" class="nv-ops-ctab<?= $cdTab === 'batches' ? ' is-active' : '' ?>" data-cd-tab="batches" aria-selected="<?= $cdTab === 'batches' ? 'true' : 'false' ?>">
            <span>Bulk batch monitor</span>
            <span class="nv-ops-ccnt"><?= $cdE($cdPartialCount) ?></span>
        </button>
    </div>

    <!-- Panel 1: Digital Code Review -->
    <section class="nv-card nv-card--flush" id="nv-ops-cd-panel-codes"<?= $cdTab === 'codes' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Digital code delivery review</h2>
                <small>All voucher values remain masked by default. Every reveal or reissue logs an audit reason.</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Code ID / Order</th>
                        <th>Brand &amp; Value</th>
                        <th>Code value</th>
                        <th>Flag reason</th>
                        <th>Status</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-cd-tbody"></tbody>
            </table>
        </div>
    </section>

    <!-- Panel 2: Bulk Batch Monitor -->
    <section class="nv-card nv-card--flush" id="nv-ops-cd-panel-batches"<?= $cdTab === 'batches' ? '' : ' hidden' ?>>
        <div class="nv-chead">
            <div>
                <h2>Bulk batch monitor</h2>
                <small>Cross-channel batch submissions with failed-row drill-down, retry, and refund controls</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Batch / Account</th>
                        <th>Channel &amp; Type</th>
                        <th>Progress</th>
                        <th class="is-right">Failed</th>
                        <th class="is-right">Total</th>
                        <th>Status</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-bt-tbody"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Failed Rows Drill-Down Modal -->
<div class="nv-ops-bm-modal" id="nv-ops-bm-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ops-bm-title" hidden>
    <div class="nv-ops-bm-box">
        <div class="nv-ops-bm-inner">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:14px">
                <div>
                    <h3 id="nv-ops-bm-title" style="margin:0;font-size:17px;color:var(--nv-ink)">Failed batch rows</h3>
                    <p id="nv-ops-bm-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-bm-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <div class="nv-table-wrap" style="border:1px solid var(--nv-line);border-radius:12px">
                <table class="nv-table">
                    <thead>
                        <tr>
                            <th>Row</th>
                            <th>Recipient</th>
                            <th>Item</th>
                            <th class="is-right">Amount</th>
                            <th>Failure reason</th>
                        </tr>
                    </thead>
                    <tbody id="nv-ops-bm-tbody"></tbody>
                </table>
            </div>
            <div style="display:flex;align-items:center;justify-content:flex-end;gap:8px;margin-top:16px;flex-wrap:wrap">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-bm-refund" style="height:36px;padding:0 15px"<?= !$cdCanRetry ? ' disabled' : '' ?>>Refund failed rows</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-ops-bm-retry" style="height:36px;padding:0 16px"<?= !$cdCanRetry ? ' disabled' : '' ?>>Retry failed rows</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($cdPayload, $cdJsonFlags) ?>;
    const codes = Array.isArray(data.codes) ? data.codes.map((x) => Object.assign({}, x)) : [];
    const batches = Array.isArray(data.batches) ? data.batches.map((x) => Object.assign({}, x)) : [];
    const revealed = new Set();
    let activeTab = String(data.initialTab || 'codes');
    let activeBatch = null;

    const codePanel = document.getElementById('nv-ops-cd-panel-codes');
    const batchPanel = document.getElementById('nv-ops-cd-panel-batches');
    const codeTbody = document.getElementById('nv-ops-cd-tbody');
    const batchTbody = document.getElementById('nv-ops-bt-tbody');
    const bmModal = document.getElementById('nv-ops-bm-modal');
    const bmTitle = document.getElementById('nv-ops-bm-title');
    const bmSub = document.getElementById('nv-ops-bm-sub');
    const bmTbody = document.getElementById('nv-ops-bm-tbody');
    const bmClose = document.getElementById('nv-ops-bm-close');
    const bmRetry = document.getElementById('nv-ops-bm-retry');
    const bmRefund = document.getElementById('nv-ops-bm-refund');

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }

    function codePillClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'delivered' || s === 'reissued') return 'is-good';
        if (s === 'flagged') return 'is-bad';
        return 'is-warn';
    }

    function renderCodes() {
        if (!codeTbody) return;
        codeTbody.innerHTML = '';
        codes.forEach((c) => {
            const tr = document.createElement('tr');
            const isShown = revealed.has(c.id);

            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Code ID');
            tdId.appendChild(make('b', 'nv-mono', c.id));
            const ord = make('div', 'nv-mono', c.order_id);
            ord.style.fontSize = '11px'; ord.style.color = 'var(--nv-muted)';
            tdId.appendChild(ord);

            const tdBr = document.createElement('td');
            tdBr.setAttribute('data-label', 'Brand');
            tdBr.appendChild(make('span', '', c.brand));
            const fc = make('div', '', c.face);
            fc.style.fontSize = '11.5px'; fc.style.color = 'var(--nv-muted)';
            tdBr.appendChild(fc);

            const tdVal = document.createElement('td');
            tdVal.setAttribute('data-label', 'Code');
            tdVal.appendChild(make('code', 'nv-ops-codechip', isShown ? c.plain : c.masked));

            const tdRsn = document.createElement('td');
            tdRsn.setAttribute('data-label', 'Flag reason');
            tdRsn.appendChild(make('span', '', c.flag_reason));

            const tdSt = document.createElement('td');
            tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + codePillClass(c.status), c.status));

            const tdAct = make('td', 'is-right');
            tdAct.setAttribute('data-label', 'Actions');
            const acts = make('div', 'nv-ops-cod-acts');

            if (isShown) {
                const cpBtn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Copy');
                cpBtn.type = 'button'; cpBtn.style.height = '29px'; cpBtn.style.padding = '0 10px'; cpBtn.style.fontSize = '12px';
                cpBtn.addEventListener('click', () => { if (window.nvOpsUi) window.nvOpsUi.copy(c.plain, 'Copied code for ' + c.id); });
                const hideBtn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Mask');
                hideBtn.type = 'button'; hideBtn.style.height = '29px'; hideBtn.style.padding = '0 10px'; hideBtn.style.fontSize = '12px';
                hideBtn.addEventListener('click', () => { revealed.delete(c.id); renderCodes(); });
                acts.appendChild(cpBtn);
                acts.appendChild(hideBtn);
            } else {
                const revBtn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Reveal');
                revBtn.type = 'button'; revBtn.style.height = '29px'; revBtn.style.padding = '0 11px'; revBtn.style.fontSize = '12px';
                revBtn.disabled = !data.canReveal;
                if (!data.canReveal) revBtn.title = 'Requires Operations agent or Supervisor role';
                revBtn.addEventListener('click', () => {
                    window.nvOpsUi.openAuditReasonModal({
                        title: 'Reveal masked code ' + c.id,
                        desc: 'Revealing plaintext code for ' + c.order_id + ' (' + c.brand + ') is logged permanently in the audit trail.',
                        confirmLabel: 'Reveal & log',
                        onConfirm: async (reason) => {
                            const res = window.nvOpsApi
                                ? await window.nvOpsApi.dispatch('codes.reveal', { code_id: c.id, order_id: c.order_id, reason })
                                : { ok: true, mode: 'preview' };
                            if (!res || !res.ok) { toast((res && res.error) || 'Reveal blocked by server.'); return false; }
                            if (res.mode === 'live' && res.data && res.data.code) c.plain = String(res.data.code);
                            revealed.add(c.id);
                            renderCodes();
                            toast('Code ' + c.id + ' revealed and audit-logged.');
                            return true;
                        },
                    });
                });
                acts.appendChild(revBtn);
            }

            const reiBtn = make('button', 'nv-pbtn nv-pbtn--add', 'Reissue');
            reiBtn.type = 'button'; reiBtn.style.height = '29px'; reiBtn.style.padding = '0 11px'; reiBtn.style.fontSize = '12px';
            reiBtn.disabled = !data.canReveal;
            reiBtn.addEventListener('click', () => {
                window.nvOpsUi.openAuditReasonModal({
                    title: 'Reissue replacement code for ' + c.order_id,
                    desc: 'Voids ' + c.id + ' and sends a fresh voucher to the recipient.',
                    confirmLabel: 'Reissue code',
                    onConfirm: async (reason) => {
                        const res = window.nvOpsApi
                            ? await window.nvOpsApi.dispatch('codes.reissue', { code_id: c.id, order_id: c.order_id, reason })
                            : { ok: true, mode: 'preview' };
                        if (!res || !res.ok) { toast((res && res.error) || 'Reissue failed.'); return false; }
                        c.status = 'Reissued';
                        c.flag_reason = 'Reissued: ' + reason;
                        renderCodes();
                        toast('Replacement code issued for ' + c.order_id + '.');
                        return true;
                    },
                });
            });
            acts.appendChild(reiBtn);

            tdAct.appendChild(acts);
            tr.appendChild(tdId); tr.appendChild(tdBr); tr.appendChild(tdVal);
            tr.appendChild(tdRsn); tr.appendChild(tdSt); tr.appendChild(tdAct);
            codeTbody.appendChild(tr);
        });
    }

    function openBatchModal(batch) {
        activeBatch = batch;
        if (!bmModal || !bmTbody) return;
        if (bmTitle) bmTitle.textContent = 'Failed rows in ' + batch.id;
        if (bmSub) bmSub.textContent = batch.account + ' · ' + batch.failed + ' failed of ' + batch.total_rows + ' rows';
        bmTbody.innerHTML = '';
        (batch.failed_rows || []).forEach((fr) => {
            const tr = document.createElement('tr');
            tr.appendChild(make('td', 'nv-mono', '#' + fr.row));
            tr.appendChild(make('td', '', fr.recipient));
            tr.appendChild(make('td', '', fr.item));
            tr.appendChild(make('td', 'is-right nv-mono', fr.amount_label));
            tr.appendChild(make('td', '', fr.reason));
            bmTbody.appendChild(tr);
        });
        bmModal.hidden = false;
    }

    function closeBatchModal() { if (bmModal) bmModal.hidden = true; activeBatch = null; }

    function renderBatches() {
        if (!batchTbody) return;
        batchTbody.innerHTML = '';
        batches.forEach((b) => {
            const pct = b.total_rows > 0 ? Math.round((b.succeeded / b.total_rows) * 100) : 0;
            const tr = document.createElement('tr');

            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Batch');
            tdId.appendChild(make('b', 'nv-mono', b.id));
            const acc = make('div', '', b.account);
            acc.style.fontSize = '11.5px'; acc.style.color = 'var(--nv-muted)';
            tdId.appendChild(acc);

            const tdCh = document.createElement('td');
            tdCh.setAttribute('data-label', 'Channel');
            tdCh.appendChild(make('span', 'nv-pill is-info', b.channel));
            const tp = make('div', '', b.type);
            tp.style.fontSize = '11.5px'; tp.style.color = 'var(--nv-muted)'; tp.style.marginTop = '3px';
            tdCh.appendChild(tp);

            const tdPr = document.createElement('td');
            tdPr.setAttribute('data-label', 'Progress');
            const pw = make('div', 'nv-ops-progwrap');
            const pb = make('div', 'nv-ops-progbar');
            const pf = make('div', 'nv-ops-progfill' + (b.failed > 0 ? ' is-partial' : ''));
            pf.style.width = pct + '%';
            pb.appendChild(pf);
            pw.appendChild(pb);
            pw.appendChild(make('span', 'nv-mono', b.succeeded + '/' + b.total_rows));
            tdPr.appendChild(pw);

            const tdF = make('td', 'is-right');
            tdF.setAttribute('data-label', 'Failed');
            tdF.appendChild(make('span', 'nv-pill ' + (b.failed > 0 ? 'is-bad' : 'is-good'), String(b.failed)));

            const tdTot = make('td', 'is-right nv-mono');
            tdTot.setAttribute('data-label', 'Total');
            tdTot.appendChild(make('b', '', b.total_label));

            const tdSt = document.createElement('td');
            tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + (b.failed > 0 ? 'is-warn' : 'is-good'), b.status));

            const tdAct = make('td', 'is-right');
            tdAct.setAttribute('data-label', 'Actions');
            if (b.failed > 0) {
                const btn = make('button', 'nv-pbtn nv-pbtn--ghost', 'Inspect ' + b.failed + ' failed');
                btn.type = 'button'; btn.style.height = '30px'; btn.style.padding = '0 12px'; btn.style.fontSize = '12px';
                btn.addEventListener('click', () => openBatchModal(b));
                tdAct.appendChild(btn);
            } else {
                const ok = make('span', '', 'All delivered');
                ok.style.fontSize = '12px'; ok.style.color = 'var(--nv-muted)';
                tdAct.appendChild(ok);
            }

            tr.appendChild(tdId); tr.appendChild(tdCh); tr.appendChild(tdPr);
            tr.appendChild(tdF); tr.appendChild(tdTot); tr.appendChild(tdSt); tr.appendChild(tdAct);
            batchTbody.appendChild(tr);
        });
    }

    function setTab(t) {
        activeTab = t;
        document.querySelectorAll('[data-cd-tab]').forEach((btn) => {
            const on = btn.getAttribute('data-cd-tab') === t;
            btn.classList.toggle('is-active', on);
            btn.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        if (codePanel) codePanel.hidden = t !== 'codes';
        if (batchPanel) batchPanel.hidden = t !== 'batches';
    }

    document.querySelectorAll('[data-cd-tab]').forEach((btn) => {
        btn.addEventListener('click', () => setTab(btn.getAttribute('data-cd-tab') || 'codes'));
    });

    if (bmClose) bmClose.addEventListener('click', closeBatchModal);
    if (bmModal) bmModal.addEventListener('click', (e) => { if (e.target === bmModal) closeBatchModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && bmModal && !bmModal.hidden) closeBatchModal(); });

    function batchAction(kind) {
        if (!activeBatch || !data.canRetry) return;
        const b = activeBatch;
        const isRetry = kind === 'retry';
        window.nvOpsUi.openAuditReasonModal({
            title: (isRetry ? 'Retry ' : 'Refund ') + b.failed + ' failed rows in ' + b.id,
            desc: isRetry ? 'Re-dispatches failed rows to backup supplier route.' : 'Queues full refund to ' + b.account + ' for failed rows.',
            confirmLabel: isRetry ? 'Retry failed' : 'Queue refund',
            onConfirm: async (reason) => {
                const route = isRetry ? 'batches.retry_failed' : 'batches.refund_failed';
                const res = window.nvOpsApi
                    ? await window.nvOpsApi.dispatch(route, { batch_id: b.id, reason })
                    : { ok: true, mode: 'preview' };
                if (!res || !res.ok) { toast((res && res.error) || 'Batch action failed.'); return false; }
                if (isRetry) { b.succeeded = b.total_rows; b.status = 'Completed'; }
                else { b.status = 'Failed refunded'; }
                b.failed = 0; b.failed_rows = [];
                renderBatches();
                closeBatchModal();
                toast((isRetry ? 'Retried' : 'Refunded') + ' failed rows for ' + b.id + '.');
                return true;
            },
        });
    }

    if (bmRetry) bmRetry.addEventListener('click', () => batchAction('retry'));
    if (bmRefund) bmRefund.addEventListener('click', () => batchAction('refund'));

    renderCodes();
    renderBatches();
})();
</script>
