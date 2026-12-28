<?php

declare(strict_types=1);
/**
 * Ops Safe Fulfilment Engine (app/ops/pages/fulfilment.php)
 * Production hung-transaction workflow with single clean Resolve button per row
 * opening a 4-outcome Resolution Modal:
 *   1. Delivered at provider (lost webhook) -> Reconcile as Delivered (no double send)
 *   2. Still processing (slow carrier) -> Lock retry/refund + Copy supplier escalation
 *   3. Confirmed failed -> Retry primary, Failover retry backup provider, or Refund
 *   4. Supervisor override -> Force resolve with external supplier proof ref
 */

$flE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$flIsPreview = (trim((string) ($nvOpsApi['endpoint_base'] ?? '')) === '');
$flProfile   = nv_ops_get_profile();
$flPerms     = is_array($flProfile['permissions'] ?? null) ? $flProfile['permissions'] : [];
$flCanRetry  = !empty($flPerms['can_retry']);
$flRoleKey   = (string) ($flProfile['role_key'] ?? 'ops_agent');
$flRoleLbl   = (string) ($flProfile['role_label'] ?? 'Operator');
$flIsSuper   = ($flRoleKey === 'supervisor');

$flRawTxns = nv_ops_get_transactions();
$flQueueStatuses = ['Pending', 'Unknown', 'Timeout', 'Failed', 'Manual'];
$flItems = array_values(array_filter(
    $flRawTxns,
    static fn(array $t): bool => in_array((string) ($t['status'] ?? ''), $flQueueStatuses, true)
));

$flValidTabs = ['all', 'pending', 'unknown', 'timeout', 'failed', 'manual'];
$flPreset = strtolower(trim((string) ($nvOpsPresetTab ?? '')));
if ($flPreset === 'timeouts') {
    $flPreset = 'timeout';
} elseif ($flPreset === 'retry') {
    $flPreset = 'failed';
}
$flInitialTab = in_array($flPreset, $flValidTabs, true) ? $flPreset : 'all';

$flPayload = [
    'isPreview'    => $flIsPreview,
    'initialTab'   => $flInitialTab,
    'canRetry'     => $flCanRetry,
    'isSupervisor' => $flIsSuper,
    'roleLabel'    => $flRoleLbl,
    'actor'        => (string) ($flProfile['name'] ?? 'Operator'),
    'items'        => array_map(static fn(array $t): array => [
        'id'               => (string) ($t['id'] ?? ''),
        'txn_id'           => (string) ($t['txn_id'] ?? ''),
        'provider_ref'     => (string) ($t['provider_ref'] ?? ''),
        'channel'          => (string) ($t['channel'] ?? ''),
        'account'          => (string) ($t['account'] ?? ''),
        'service'          => (string) ($t['service'] ?? ''),
        'product'          => (string) ($t['product'] ?? ''),
        'recipient'        => (string) ($t['recipient'] ?? ''),
        'provider'         => (string) ($t['provider'] ?? ''),
        'backup_providers' => is_array($t['backup_providers'] ?? null) ? array_values($t['backup_providers']) : [],
        'amount_usd'       => (float) ($t['amount_usd'] ?? 0),
        'amount_label'     => nv_ops_fmt((float) ($t['amount_usd'] ?? 0)),
        'ledger_state'     => (string) ($t['ledger_state'] ?? 'Reserved'),
        'stuck_age'        => (string) ($t['stuck_age'] ?? '15m'),
        'status'           => (string) ($t['status'] ?? 'Pending'),
        'status_checked'   => !empty($t['status_checked']),
        'check_outcome'    => (!empty($t['status_checked']) && strcasecmp((string) ($t['status'] ?? ''), 'Failed') === 0) ? 'failed' : '',
        'check_result'     => (string) ($t['check_result'] ?? ''),
        'attempts'         => (int) ($t['attempts'] ?? 0),
        'reason'           => (string) ($t['reason'] ?? ''),
        'date_utc'         => (string) ($t['date_utc'] ?? ''),
    ], $flItems),
];
$flJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-ful { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-ful-guard {
    display: flex; align-items: flex-start; gap: 12px; padding: 13px 16px; border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.24); background: rgba(43, 91, 255, 0.06);
    font-size: 13px; line-height: 1.48; color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-ops-ful-guard { border-color: rgba(147, 197, 253, 0.25); background: rgba(43, 91, 255, 0.12); }
.nv-ops-ful-guard svg { width: 18px; height: 18px; color: var(--nv-brand-blue, #2b5bff); flex: none; margin-top: 2px; }
html[data-theme="dark"] .nv-ops-ful-guard svg { color: #93c5fd; }
.nv-ops-ful-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-ful-rbac { background: rgba(245, 158, 11, 0.14); color: #fcd34d; }

.nv-ops-ful-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-ftab {
    display: inline-flex; align-items: center; gap: 7px; height: 34px; padding: 0 13px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-ftab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-fcount {
    display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px;
    padding: 0 6px; border-radius: 999px; background: var(--nv-card-2); color: var(--nv-ink-2);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
}
.nv-ops-ftab.is-active .nv-ops-fcount { background: rgba(255, 255, 255, 0.2); color: inherit; }

.nv-ops-ful-bulk {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 10px 16px; border-bottom: 1px solid var(--nv-line); background: rgba(43, 91, 255, 0.05);
    font-size: 12.5px; font-weight: 600; color: var(--nv-ink);
}
.nv-ops-ful-bulk[hidden] { display: none; }
.nv-ops-ful-acts { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: nowrap; white-space: nowrap; }
.nv-ops-ful-btn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-ops-ful-submeta { margin-top: 3px; font-size: 11px; color: var(--nv-muted); font-weight: 600; }
.nv-ops-ful-submeta.is-bad { color: var(--nv-bad); }
.nv-ops-ful-submeta.is-good { color: var(--nv-good); }
.nv-ops-ful-empty { padding: 38px 20px; text-align: center; color: var(--nv-muted); font-size: 13px; }
.nv-ops-ful-empty[hidden] { display: none; }
.nv-ops-ful .nv-table th:first-child, .nv-ops-ful .nv-table td:first-child { padding-left: 18px; width: 38px; }
.nv-ops-ful .nv-table th:last-child, .nv-ops-ful .nv-table td:last-child { padding-right: 18px; width: 165px; }
.nv-ops-ful-chk { width: 15px; height: 15px; accent-color: #2b5bff; cursor: pointer; }

/* Hung Transaction Resolution Modal */
.nv-ops-fm {
    position: fixed; inset: 0; z-index: 132; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(4px);
}
.nv-ops-fm[hidden] { display: none; }
.nv-ops-fm-box {
    width: 100%; max-width: 600px; max-height: 90vh; overflow-y: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.36);
}
html[data-theme="dark"] .nv-ops-fm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-ops-fm-inner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); display: flex; flex-direction: column; gap: 14px; }
.nv-ops-fm-kv { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 9px; }
.nv-ops-fm-kv div { padding: 9px 11px; border-radius: 10px; background: var(--nv-surface); border: 1px solid var(--nv-line); }
html[data-theme="dark"] .nv-ops-fm-kv div { background: var(--nv-card-2); }
.nv-ops-fm-kv span { display: block; font-size: 10.5px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-ops-fm-kv strong { display: block; margin-top: 2px; font-size: 12.5px; color: var(--nv-ink); }
.nv-ops-fm-panel { padding: 14px; border-radius: 13px; border: 1px solid var(--nv-line); background: var(--nv-surface); }
html[data-theme="dark"] .nv-ops-fm-panel { background: var(--nv-card-2); }
.nv-ops-fm-panel.is-good { border-color: rgba(10, 143, 94, 0.35); background: rgba(10, 143, 94, 0.07); }
.nv-ops-fm-panel.is-warn { border-color: rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.08); }
.nv-ops-fm-panel.is-bad  { border-color: rgba(217, 45, 32, 0.34); background: rgba(217, 45, 32, 0.06); }
.nv-ops-fm-sel, .nv-ops-fm-in {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-card); color: var(--nv-ink); font-family: inherit; font-size: 13px; font-weight: 600;
}
.nv-ops-fm-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
.nv-ops-fm-panel details summary { cursor: pointer; font-size: 12.5px; font-weight: 700; color: var(--nv-ink-2); }
@media (max-width: 600px) { .nv-ops-fm-kv { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>

<div class="nv-ops-ful" id="nv-ops-ful-page">
    <aside class="nv-ops-ful-guard" aria-label="Safe retry enforcement">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <polyline points="9 12 11 14 15 10"/>
        </svg>
        <div>
            <strong>4-Outcome Hung Transaction Protocol.</strong> Click <strong>Resolve</strong> on any queued order to run a provider status check and handle all real-world outcomes: <em>Reconcile Delivered</em> (lost webhook), <em>Still Processing</em> (escalate safely), <em>Retry / Failover Backup Provider / Refund</em>, or <em>Supervisor Override</em>.
        </div>
    </aside>

    <?php if (!$flCanRetry): ?>
        <div class="nv-ops-ful-rbac" role="note">
            Read-only mode for role <strong><?= $flE($flRoleLbl) ?></strong>. Fulfilment actions require <em>Operations agent</em> or <em>Supervisor</em> permissions.
        </div>
    <?php endif; ?>

    <div class="nv-ops-ful-tabs" role="tablist" aria-label="Fulfilment queue filters">
        <?php foreach ([
            'all'     => 'All queues',
            'pending' => 'Pending',
            'unknown' => 'Unknown status',
            'timeout' => 'Timeouts',
            'failed'  => 'Failed / Retry',
            'manual'  => 'Manual',
        ] as $tk => $tl): ?>
            <button type="button" role="tab" class="nv-ops-ftab<?= $flInitialTab === $tk ? ' is-active' : '' ?>" data-ful-tab="<?= $flE($tk) ?>" aria-selected="<?= $flInitialTab === $tk ? 'true' : 'false' ?>">
                <span><?= $flE($tl) ?></span>
                <span class="nv-ops-fcount" data-ful-count="<?= $flE($tk) ?>">0</span>
            </button>
        <?php endforeach; ?>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Fulfilment work queue">
        <div class="nv-chead">
            <div>
                <h2 id="nv-ops-ful-heading">Fulfilment queue</h2>
                <small>All writes include automatic X-Idempotency-Key protection against double retries or refunds</small>
            </div>
            <a href="index.php?page=monitor" class="nv-pbtn nv-pbtn--ghost" style="height:32px;padding:0 13px;font-size:12px">Live monitor</a>
        </div>

        <div class="nv-ops-ful-bulk" id="nv-ops-ful-bulk" hidden>
            <span id="nv-ops-ful-bulk-count">0 orders selected</span>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
                <button type="button" class="nv-pbtn nv-pbtn--add nv-ops-ful-btn" id="nv-ops-bulk-refund"<?= !$flCanRetry ? ' disabled' : '' ?>>Send selected to refund queue</button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost nv-ops-ful-btn" id="nv-ops-bulk-clear">Clear</button>
            </div>
        </div>

        <div class="nv-table-wrap">
            <table class="nv-table" id="nv-ops-ful-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="nv-ops-ful-selall" class="nv-ops-ful-chk" aria-label="Select all visible orders"></th>
                        <th>Order / Account</th>
                        <th>Product &amp; Stuck Age</th>
                        <th>Provider</th>
                        <th class="is-right">Amount</th>
                        <th>Status &amp; Check</th>
                        <th class="is-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-ful-tbody"></tbody>
            </table>
            <div class="nv-ops-ful-empty" id="nv-ops-ful-empty" hidden>No orders currently waiting in this queue.</div>
        </div>
    </section>
</div>

<!-- Hung Transaction Resolution Modal -->
<div class="nv-ops-fm" id="nv-ops-ful-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ops-fm-title" hidden>
    <div class="nv-ops-fm-box">
        <div class="nv-ops-fm-inner">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
                <div>
                    <h3 id="nv-ops-fm-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Resolve order</h3>
                    <p id="nv-ops-fm-sub" style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-fm-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <div class="nv-ops-fm-kv" id="nv-ops-fm-kv"></div>
            <div id="nv-ops-fm-body" style="display:flex;flex-direction:column;gap:12px"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const payload = <?= json_encode($flPayload, $flJsonFlags) ?>;
    const state = {
        tab: String(payload.initialTab || 'all'),
        canRetry: Boolean(payload.canRetry),
        isSupervisor: Boolean(payload.isSupervisor),
        isPreview: Boolean(payload.isPreview),
        roleLabel: String(payload.roleLabel || 'Operator'),
        items: Array.isArray(payload.items) ? payload.items.map((x) => Object.assign({}, x)) : [],
        selected: new Set(),
        activeOrder: null,
        previewOutcome: 'failed',
    };

    const activeStatuses = ['Pending', 'Unknown', 'Timeout', 'Failed', 'Manual'];
    const tbody = document.getElementById('nv-ops-ful-tbody');
    const emptyEl = document.getElementById('nv-ops-ful-empty');
    const tableEl = document.getElementById('nv-ops-ful-table');
    const selAllEl = document.getElementById('nv-ops-ful-selall');
    const bulkEl = document.getElementById('nv-ops-ful-bulk');
    const bulkCountEl = document.getElementById('nv-ops-ful-bulk-count');
    const bulkRefundBtn = document.getElementById('nv-ops-bulk-refund');
    const bulkClearBtn = document.getElementById('nv-ops-bulk-clear');
    const headingEl = document.getElementById('nv-ops-ful-heading');

    const modal = document.getElementById('nv-ops-ful-modal');
    const fmTitle = document.getElementById('nv-ops-fm-title');
    const fmSub = document.getElementById('nv-ops-fm-sub');
    const fmKv = document.getElementById('nv-ops-fm-kv');
    const fmBody = document.getElementById('nv-ops-fm-body');
    const fmClose = document.getElementById('nv-ops-fm-close');

    const tabTitles = {
        all: 'All fulfilment queues', pending: 'Pending queue', unknown: 'Unknown status queue',
        timeout: 'Provider timeout queue', failed: 'Failed / Retry review', manual: 'Manual fulfilment queue',
    };

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function esc(v) {
        return String(v === null || v === undefined ? '' : v)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }
    function pillClass(status) {
        const s = String(status || '').toLowerCase();
        if (s === 'delivered' || s === 'completed') return 'is-good';
        if (s === 'unknown' || s === 'timeout' || s === 'failed') return 'is-bad';
        if (s === 'manual' || s === 'refund queued') return 'is-info';
        return 'is-warn';
    }
    function requiresCheck(item) {
        return (item.status === 'Unknown' || item.status === 'Timeout') && !item.status_checked;
    }
    function visibleItems() {
        return state.items.filter((it) => activeStatuses.includes(it.status) && (state.tab === 'all' || it.status.toLowerCase() === state.tab));
    }

    function updateCounts() {
        const counts = { all: 0, pending: 0, unknown: 0, timeout: 0, failed: 0, manual: 0 };
        state.items.forEach((it) => {
            if (!activeStatuses.includes(it.status)) return;
            counts.all++;
            const k = it.status.toLowerCase();
            if (k in counts) counts[k]++;
        });
        Object.keys(counts).forEach((k) => {
            const el = document.querySelector('[data-ful-count="' + k + '"]');
            if (el) el.textContent = String(counts[k]);
        });
        document.querySelectorAll('[data-ful-tab]').forEach((b) => {
            const on = b.getAttribute('data-ful-tab') === state.tab;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        if (headingEl) headingEl.textContent = tabTitles[state.tab] || 'Fulfilment queue';
    }

    function syncBulkBar() {
        const vis = visibleItems();
        const visIds = new Set(vis.map((x) => x.id));
        Array.from(state.selected).forEach((id) => { if (!visIds.has(id)) state.selected.delete(id); });
        const n = state.selected.size;
        if (bulkEl) bulkEl.hidden = n === 0;
        if (bulkCountEl) bulkCountEl.textContent = n + ' ' + (n === 1 ? 'order' : 'orders') + ' selected';
        if (selAllEl) selAllEl.checked = vis.length > 0 && n === vis.length;
    }

    function closeModal() { if (modal) modal.hidden = true; state.activeOrder = null; }
    if (fmClose) fmClose.addEventListener('click', closeModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });

    function openResolveModal(item) {
        if (!modal || !fmKv || !fmBody) return;
        state.activeOrder = item;
        if (fmTitle) fmTitle.textContent = 'Resolve ' + item.id;
        if (fmSub) fmSub.textContent = item.product + ' · ' + item.account + ' (' + item.channel + ')';

        fmKv.innerHTML =
            '<div><span>Provider & Ref</span><strong class="nv-mono">' + esc(item.provider + ' · ' + item.provider_ref) + '</strong></div>' +
            '<div><span>Amount / Ledger</span><strong class="nv-mono">' + esc(item.amount_label + ' · ' + item.ledger_state) + '</strong></div>' +
            '<div><span>Status / Stuck Age</span><strong>' + esc(item.status + ' · ' + item.stuck_age) + '</strong></div>';

        renderModalBody(item);
        modal.hidden = false;
    }

    function getReasonVal() {
        const el = document.getElementById('nv-fm-reason');
        return el ? el.value.trim() : '';
    }
    function requireReason() {
        const el = document.getElementById('nv-fm-reason');
        const err = document.getElementById('nv-fm-err');
        const val = getReasonVal();
        if (val.length < 8) {
            if (err) { err.textContent = 'Enter an audit reason of at least 8 characters.'; err.hidden = false; }
            if (el) { el.classList.add('is-invalid'); el.focus(); }
            return '';
        }
        if (err) err.hidden = true;
        if (el) el.classList.remove('is-invalid');
        return val;
    }

    function renderModalBody(item) {
        fmBody.innerHTML = '';
        const locked = requiresCheck(item);

        // Outcome 0: Manual vault fulfilment
        if (item.status === 'Manual') {
            fmBody.innerHTML =
                '<div class="nv-ops-fm-panel">' +
                    '<b style="font-size:13.5px">Manual vault fulfilment</b>' +
                    '<p style="margin:4px 0 10px;font-size:12.5px;color:var(--nv-muted)">Assign an encrypted voucher from internal inventory to ' + esc(item.recipient) + '.</p>' +
                    '<label style="font-size:12px;font-weight:600;color:var(--nv-ink-2)">Audit reason (min 8 chars)</label>' +
                    '<textarea id="nv-fm-reason" class="nv-ops-reason-ta" placeholder="e.g. Verified corporate reward approval PR-441; assigned from vault."></textarea>' +
                    '<p id="nv-fm-err" class="nv-ops-merr" hidden></p>' +
                    '<div class="nv-ops-fm-row">' +
                        '<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-fm-manual-btn" style="height:36px;padding:0 16px"' + (!state.canRetry ? ' disabled' : '') + '>Fulfill from vault</button>' +
                    '</div>' +
                '</div>';
            document.getElementById('nv-fm-manual-btn')?.addEventListener('click', async () => {
                const reason = requireReason(); if (!reason) return;
                const res = await window.nvOpsApi.dispatch('fulfilment.manual_fill', { order_id: item.id, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Failed to fulfill.'); return; }
                item.status = 'Delivered'; item.ledger_state = 'Captured'; item.reason = reason;
                closeModal(); render(); toast(item.id + ' fulfilled from vault and audit-logged.');
            });
            return;
        }

        // Step 1: Status Check Panel
        const checkPanel = document.createElement('div');
        checkPanel.className = 'nv-ops-fm-panel';
        checkPanel.innerHTML =
            '<div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap">' +
                '<div><b style="font-size:13.5px">Step 1: Live provider status check</b>' +
                '<div style="font-size:12px;color:var(--nv-muted);margin-top:2px">' + esc(item.status_checked ? ('Last check: ' + (item.check_result || 'Verified')) : 'Required before retry or refund to prevent double-delivery.') + '</div></div>' +
                '<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-fm-check-btn" style="height:34px;padding:0 14px;font-size:12.5px"' + (!state.canRetry ? ' disabled' : '') + '>' + (item.status_checked ? 'Re-check status' : 'Run status check') + '</button>' +
            '</div>' +
            (state.isPreview
                ? '<div style="margin-top:10px;padding-top:10px;border-top:1px dashed var(--nv-line-2);display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:12px;color:var(--nv-muted)">' +
                    '<span>Preview simulate provider reply:</span>' +
                    '<select id="nv-fm-sim" class="nv-ops-fm-sel" style="width:auto;height:30px;font-size:12px">' +
                        '<option value="failed"' + (state.previewOutcome === 'failed' ? ' selected' : '') + '>Confirmed Failed (safe to retry/refund)</option>' +
                        '<option value="delivered"' + (state.previewOutcome === 'delivered' ? ' selected' : '') + '>Delivered at Provider (lost webhook)</option>' +
                        '<option value="still_processing"' + (state.previewOutcome === 'still_processing' ? ' selected' : '') + '>Still Processing (slow carrier)</option>' +
                    '</select>' +
                  '</div>'
                : '');
        fmBody.appendChild(checkPanel);

        document.getElementById('nv-fm-sim')?.addEventListener('change', (e) => {
            state.previewOutcome = e.target.value || 'failed';
        });
        document.getElementById('nv-fm-check-btn')?.addEventListener('click', async (e) => {
            const btn = e.currentTarget;
            btn.disabled = true; btn.textContent = 'Checking provider...';
            const res = await window.nvOpsApi.dispatch('fulfilment.check_status', {
                order_id: item.id, provider: item.provider, provider_ref: item.provider_ref,
            });
            if (!res || !res.ok) {
                btn.disabled = false; btn.textContent = 'Run status check';
                toast((res && res.error) || 'Status check failed.');
                return;
            }
            const outcome = (res.mode === 'live' && res.data && res.data.provider_status)
                ? String(res.data.provider_status).toLowerCase()
                : state.previewOutcome;
            item.status_checked = true;
            item.check_outcome = outcome;
            if (outcome === 'delivered') {
                item.check_result = 'Provider confirmed DELIVERED (webhook lost)';
            } else if (outcome === 'still_processing') {
                item.check_result = 'Provider reports STILL PROCESSING';
            } else {
                item.check_result = 'Confirmed FAILED by ' + item.provider;
                item.status = 'Failed';
            }
            render();
            openResolveModal(item);
        });

        // Outcome A: Delivered at Provider (lost webhook)
        if (item.check_outcome === 'delivered') {
            const p = document.createElement('div');
            p.className = 'nv-ops-fm-panel is-good';
            p.innerHTML =
                '<b style="font-size:13.5px;color:var(--nv-good)">Provider delivered this order (lost callback)</b>' +
                '<p style="margin:4px 0 10px;font-size:12.5px;color:var(--nv-ink-2)">Do NOT retry or refund. Reconcile as Delivered to settle reserved funds and notify the customer.</p>' +
                '<label style="font-size:12px;font-weight:600;color:var(--nv-ink-2)">Provider receipt / token (optional)</label>' +
                '<input id="nv-fm-receipt" class="nv-ops-fm-in" style="margin-top:4px;margin-bottom:10px" placeholder="e.g. ' + esc(item.provider_ref) + '-ACK">' +
                '<label style="font-size:12px;font-weight:600;color:var(--nv-ink-2)">Audit reason (min 8 chars)</label>' +
                '<textarea id="nv-fm-reason" class="nv-ops-reason-ta" placeholder="e.g. Confirmed delivery via provider status check; webhook missed."></textarea>' +
                '<p id="nv-fm-err" class="nv-ops-merr" hidden></p>' +
                '<div class="nv-ops-fm-row"><button type="button" class="nv-pbtn nv-pbtn--add" id="nv-fm-reconcile" style="height:36px;padding:0 16px"' + (!state.canRetry ? ' disabled' : '') + '>Reconcile as Delivered</button></div>';
            fmBody.appendChild(p);
            document.getElementById('nv-fm-reconcile')?.addEventListener('click', async () => {
                const reason = requireReason(); if (!reason) return;
                const receipt = (document.getElementById('nv-fm-receipt')?.value || '').trim();
                const res = await window.nvOpsApi.dispatch('fulfilment.reconcile', { order_id: item.id, receipt, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Reconcile failed.'); return; }
                item.status = 'Delivered'; item.ledger_state = 'Captured'; item.reason = reason;
                closeModal(); render(); toast(item.id + ' reconciled as Delivered. No duplicate sent.');
            });
        }

        // Outcome B: Still Processing (keep locked)
        if (item.check_outcome === 'still_processing') {
            const p = document.createElement('div');
            p.className = 'nv-ops-fm-panel is-warn';
            p.innerHTML =
                '<b style="font-size:13.5px;color:var(--nv-warn)">Order is still processing upstream</b>' +
                '<p style="margin:4px 0 10px;font-size:12.5px;color:var(--nv-ink-2)">Retry and Refund remain locked while ' + esc(item.provider) + ' finishes processing. Escalate to supplier support with the ticket summary below.</p>' +
                '<div class="nv-ops-fm-row"><button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-fm-copy-esc" style="height:34px;padding:0 14px;font-size:12.5px">Copy supplier escalation</button></div>';
            fmBody.appendChild(p);
            document.getElementById('nv-fm-copy-esc')?.addEventListener('click', () => {
                const txt = 'Escalation | Order: ' + item.id + ' | Txn: ' + item.txn_id + ' | Provider Ref: ' + item.provider_ref + ' | Amount: ' + item.amount_label + ' | UTC: ' + item.date_utc + ' | Issue: Still processing (' + item.stuck_age + ')';
                window.nvOpsUi.copy(txt, 'Copied supplier escalation details.');
            });
        }

        // Outcome C: Confirmed Failed (safe retry / failover / refund)
        if (!locked && item.check_outcome === 'failed') {
            const backups = item.backup_providers || [];
            const opts = backups.map((bp) => '<option value="' + esc(bp) + '">Failover to ' + esc(bp) + '</option>').join('');
            const p = document.createElement('div');
            p.className = 'nv-ops-fm-panel is-bad';
            p.innerHTML =
                '<b style="font-size:13.5px;color:var(--nv-bad)">Safe recovery unlocked (confirmed failed)</b>' +
                '<p style="margin:4px 0 10px;font-size:12.5px;color:var(--nv-ink-2)">Choose whether to retry on ' + esc(item.provider) + ', route to a backup provider, or refund ' + esc(item.amount_label) + '.</p>' +
                (backups.length
                    ? '<label style="font-size:12px;font-weight:600;color:var(--nv-ink-2)">Target provider for retry</label>' +
                      '<select id="nv-fm-prov" class="nv-ops-fm-sel" style="margin-top:4px;margin-bottom:10px">' +
                          '<option value="' + esc(item.provider) + '">Retry primary: ' + esc(item.provider) + '</option>' + opts +
                      '</select>'
                    : '') +
                '<label style="font-size:12px;font-weight:600;color:var(--nv-ink-2)">Audit reason (min 8 chars)</label>' +
                '<textarea id="nv-fm-reason" class="nv-ops-reason-ta" placeholder="e.g. Status check confirmed 503 failure; failing over to DT One."></textarea>' +
                '<p id="nv-fm-err" class="nv-ops-merr" hidden></p>' +
                '<div class="nv-ops-fm-row">' +
                    '<button type="button" class="nv-pbtn nv-pbtn--add" id="nv-fm-retry" style="height:36px;padding:0 16px"' + (!state.canRetry ? ' disabled' : '') + '>Retry / Failover</button>' +
                    '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-fm-refund" style="height:36px;padding:0 16px"' + (!state.canRetry ? ' disabled' : '') + '>Reverse &amp; Refund</button>' +
                '</div>';
            fmBody.appendChild(p);
            document.getElementById('nv-fm-retry')?.addEventListener('click', async () => {
                const reason = requireReason(); if (!reason) return;
                const target = document.getElementById('nv-fm-prov')?.value || item.provider;
                const res = await window.nvOpsApi.dispatch('fulfilment.retry', { order_id: item.id, provider: item.provider, failover_provider: target, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Retry failed.'); return; }
                item.provider = target; item.status = 'Delivered'; item.ledger_state = 'Captured'; item.reason = reason;
                closeModal(); render(); toast(item.id + ' retried via ' + target + ' and delivered.');
            });
            document.getElementById('nv-fm-refund')?.addEventListener('click', async () => {
                const reason = requireReason(); if (!reason) return;
                const res = await window.nvOpsApi.dispatch('fulfilment.send_refund', { order_id: item.id, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Refund failed.'); return; }
                item.status = 'Refund queued'; item.ledger_state = 'Refunded'; item.reason = reason;
                closeModal(); render(); toast(item.id + ' queued for refund to ' + item.account + '.');
            });
        }

        // Outcome D: Supervisor Manual Override
        if (state.isSupervisor) {
            const ov = document.createElement('div');
            ov.className = 'nv-ops-fm-panel';
            ov.innerHTML =
                '<details><summary>Supervisor manual override (provider API down)</summary>' +
                '<p style="margin:6px 0 8px;font-size:12px;color:var(--nv-muted)">Use only after verifying delivery or cancellation directly on the supplier portal or by phone.</p>' +
                '<input id="nv-fm-extref" class="nv-ops-fm-in" style="margin-bottom:8px" placeholder="External supplier confirmation ref / ticket #">' +
                '<textarea id="nv-fm-ovreason" class="nv-ops-reason-ta" style="min-height:66px;margin-top:0" placeholder="Mandatory override audit reason (min 8 chars)"></textarea>' +
                '<div class="nv-ops-fm-row">' +
                    '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-fm-force-del" style="height:32px;padding:0 12px;font-size:12px">Force Delivered</button>' +
                    '<button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-fm-force-ref" style="height:32px;padding:0 12px;font-size:12px">Force Refund</button>' +
                '</div></details>';
            fmBody.appendChild(ov);
            const runForce = async (outcome) => {
                const extRef = (document.getElementById('nv-fm-extref')?.value || '').trim();
                const reason = (document.getElementById('nv-fm-ovreason')?.value || '').trim();
                if (!extRef || reason.length < 8) { toast('Enter supplier confirmation ref and an 8+ char audit reason.'); return; }
                const res = await window.nvOpsApi.dispatch('fulfilment.force_resolve', { order_id: item.id, outcome, external_ref: extRef, reason });
                if (!res || !res.ok) { toast((res && res.error) || 'Override rejected.'); return; }
                item.status = outcome === 'delivered' ? 'Delivered' : 'Refund queued';
                item.ledger_state = outcome === 'delivered' ? 'Captured' : 'Refunded';
                item.reason = 'Supervisor override (' + extRef + '): ' + reason;
                closeModal(); render(); toast('Supervisor override applied to ' + item.id + '.');
            };
            document.getElementById('nv-fm-force-del')?.addEventListener('click', () => runForce('delivered'));
            document.getElementById('nv-fm-force-ref')?.addEventListener('click', () => runForce('refund'));
        }
    }

    function render() {
        updateCounts();
        const vis = visibleItems();
        if (tbody) tbody.innerHTML = '';
        if (emptyEl) emptyEl.hidden = vis.length > 0;
        if (tableEl) tableEl.hidden = vis.length === 0;

        vis.forEach((item) => {
            const tr = document.createElement('tr');
            const locked = requiresCheck(item);

            const tdChk = document.createElement('td');
            const cb = document.createElement('input');
            cb.type = 'checkbox'; cb.className = 'nv-ops-ful-chk';
            cb.checked = state.selected.has(item.id);
            cb.addEventListener('change', () => {
                if (cb.checked) state.selected.add(item.id); else state.selected.delete(item.id);
                syncBulkBar();
            });
            tdChk.appendChild(cb);

            const tdOrd = document.createElement('td'); tdOrd.setAttribute('data-label', 'Order');
            const bId = make('b', 'nv-mono', item.id); bId.style.fontSize = '12.5px'; bId.style.color = 'var(--nv-ink)';
            const acc = make('div', '', item.account + ' · ' + item.channel); acc.style.fontSize = '11.5px'; acc.style.color = 'var(--nv-muted)';
            tdOrd.appendChild(bId); tdOrd.appendChild(acc);

            const tdProd = document.createElement('td'); tdProd.setAttribute('data-label', 'Product');
            const pr = make('span', '', item.product); pr.style.fontWeight = '600'; pr.style.color = 'var(--nv-ink)';
            const meta = make('div', 'nv-ops-ful-submeta', 'Stuck ' + item.stuck_age + ' · Funds ' + item.ledger_state);
            tdProd.appendChild(pr); tdProd.appendChild(meta);

            const tdProv = document.createElement('td'); tdProv.setAttribute('data-label', 'Provider');
            tdProv.appendChild(make('span', '', item.provider));
            const pref = make('div', 'nv-mono', item.provider_ref); pref.style.fontSize = '11px'; pref.style.color = 'var(--nv-muted)';
            tdProv.appendChild(pref);

            const tdAmt = make('td', 'is-right nv-mono'); tdAmt.setAttribute('data-label', 'Amount');
            tdAmt.appendChild(make('b', '', item.amount_label));

            const tdSt = document.createElement('td'); tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + pillClass(item.status), item.status));
            if (locked) tdSt.appendChild(make('div', 'nv-ops-ful-submeta is-bad', 'Check required'));
            else if (item.check_result) tdSt.appendChild(make('div', 'nv-ops-ful-submeta is-good', item.check_result));

            const tdAct = make('td', 'is-right'); tdAct.setAttribute('data-label', 'Actions');
            const acts = make('div', 'nv-ops-ful-acts');
            const resBtn = make('button', 'nv-pbtn nv-pbtn--add nv-ops-ful-btn', 'Resolve');
            resBtn.type = 'button';
            resBtn.addEventListener('click', () => openResolveModal(item));
            const invLink = make('a', 'nv-pbtn nv-pbtn--ghost nv-ops-ful-btn', 'Inspect');
            invLink.href = 'index.php?page=investigate&q=' + encodeURIComponent(item.id);
            acts.appendChild(resBtn);
            acts.appendChild(invLink);
            tdAct.appendChild(acts);

            tr.appendChild(tdChk); tr.appendChild(tdOrd); tr.appendChild(tdProd);
            tr.appendChild(tdProv); tr.appendChild(tdAmt); tr.appendChild(tdSt); tr.appendChild(tdAct);
            if (tbody) tbody.appendChild(tr);
        });
        syncBulkBar();
    }

    document.querySelectorAll('[data-ful-tab]').forEach((btn) => {
        btn.addEventListener('click', () => { state.tab = btn.getAttribute('data-ful-tab') || 'all'; render(); });
    });
    if (selAllEl) {
        selAllEl.addEventListener('change', () => {
            const vis = visibleItems();
            if (selAllEl.checked) vis.forEach((x) => state.selected.add(x.id)); else vis.forEach((x) => state.selected.delete(x.id));
            render();
        });
    }
    if (bulkClearBtn) bulkClearBtn.addEventListener('click', () => { state.selected.clear(); render(); });
    if (bulkRefundBtn) {
        bulkRefundBtn.addEventListener('click', () => {
            const ids = Array.from(state.selected);
            if (!ids.length) return;
            window.nvOpsUi.openAuditReasonModal({
                title: 'Send ' + ids.length + ' selected orders to refund queue',
                desc: 'All selected orders will be routed to Finance Ops Refund Review.',
                confirmLabel: 'Queue refunds',
                onConfirm: async (reason) => {
                    const res = await window.nvOpsApi.dispatch('fulfilment.send_refund', { order_ids: ids, reason });
                    if (!res || !res.ok) { toast((res && res.error) || 'Bulk refund failed.'); return false; }
                    state.items.forEach((it) => { if (ids.includes(it.id)) { it.status = 'Refund queued'; it.ledger_state = 'Refunded'; it.reason = reason; } });
                    state.selected.clear(); render(); toast(ids.length + ' orders queued for refund.');
                    return true;
                },
            });
        });
    }

    render();
})();
</script>
