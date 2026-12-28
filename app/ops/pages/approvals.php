<?php

declare(strict_types=1);
/**
 * Ops Finance Approvals Desk (app/ops/pages/approvals.php)
 * Consolidates finance-queue, deposit-review, refund-review, settlement-review, and dual-approval.
 * Clean single Review button per row opening a structured Finance Decision modal (never stacked buttons).
 * Enforces 4-eyes Maker-Checker and mandatory audit reasons.
 */

$apE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$apProfile   = nv_ops_get_profile();
$apPerms     = is_array($apProfile['permissions'] ?? null) ? $apProfile['permissions'] : [];
$apCanFin    = !empty($apPerms['can_approve_finance']);
$apCanDual   = !empty($apPerms['can_dual_approve']);
$apActor     = (string) ($apProfile['name'] ?? 'Omar Haddad');
$apRoleLabel = (string) ($apProfile['role_label'] ?? 'Operator');

$apItems = nv_ops_get_finance_queue();
$apValidTabs = ['all', 'dual_approval', 'withdrawal', 'refund', 'deposit', 'settlement'];
$apPreset = strtolower(trim((string) ($nvOpsPresetTab ?? 'all')));
$apInitialTab = in_array($apPreset, $apValidTabs, true) ? $apPreset : 'all';

$apPayload = [
    'initialTab' => $apInitialTab,
    'actor'      => $apActor,
    'roleLabel'  => $apRoleLabel,
    'canFin'     => $apCanFin,
    'canDual'    => $apCanDual,
    'items'      => array_map(static fn(array $f): array => array_merge($f, [
        'amount_label' => nv_ops_fmt((float) ($f['amount_usd'] ?? 0)),
    ]), $apItems),
];
$apJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-ops-app { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-ops-app-guard {
    display: flex; align-items: flex-start; gap: 12px; padding: 13px 16px; border-radius: 14px;
    border: 1px solid rgba(10, 143, 94, 0.28); background: rgba(10, 143, 94, 0.06);
    font-size: 13px; line-height: 1.48; color: var(--nv-ink-2);
}
html[data-theme="dark"] .nv-ops-app-guard { border-color: rgba(52, 211, 153, 0.28); background: rgba(16, 185, 129, 0.12); }
.nv-ops-app-guard svg { width: 18px; height: 18px; color: var(--nv-good); flex: none; margin-top: 2px; }
.nv-ops-app-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-ops-app-rbac { background: rgba(245, 158, 11, 0.14); color: #fcd34d; }

.nv-ops-app-tabs { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-ops-atab {
    display: inline-flex; align-items: center; gap: 7px; height: 34px; padding: 0 13px;
    border-radius: 999px; border: 1px solid var(--nv-line); background: var(--nv-card);
    color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
}
.nv-ops-atab.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-ops-acnt {
    display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px;
    padding: 0 6px; border-radius: 999px; background: var(--nv-card-2); color: var(--nv-ink-2);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 700;
}
.nv-ops-atab.is-active .nv-ops-acnt { background: rgba(255, 255, 255, 0.2); color: inherit; }
.nv-ops-app-actcell { display: inline-flex; align-items: center; justify-content: flex-end; white-space: nowrap; }
.nv-ops-app-revbtn { height: 32px; padding: 0 14px; font-size: 12.5px; white-space: nowrap; }
.nv-ops-4eyes { margin-top: 4px; font-size: 11px; font-weight: 700; color: var(--nv-bad); }
.nv-ops-app .nv-table th:first-child, .nv-ops-app .nv-table td:first-child { padding-left: 20px; }
.nv-ops-app .nv-table th:last-child, .nv-ops-app .nv-table td:last-child { padding-right: 20px; width: 124px; }
.nv-ops-app-empty { padding: 36px 20px; text-align: center; color: var(--nv-muted); font-size: 13px; }
.nv-ops-app-empty[hidden] { display: none; }

/* Finance Decision Modal */
.nv-ops-apm {
    position: fixed; inset: 0; z-index: 132; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-ops-apm[hidden] { display: none; }
.nv-ops-apm-box {
    width: 100%; max-width: 520px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%);
    box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-ops-apm-box {
    background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%);
    box-shadow: 0 28px 64px rgba(0, 0, 0, 0.72);
}
.nv-ops-apm-inner {
    border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line);
}
.nv-ops-apm-kv {
    display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 14px 0;
}
.nv-ops-apm-kv div {
    padding: 10px 12px; border-radius: 11px; background: var(--nv-surface); border: 1px solid var(--nv-line);
}
html[data-theme="dark"] .nv-ops-apm-kv div { background: var(--nv-card-2); }
.nv-ops-apm-kv span { display: block; font-size: 11px; font-weight: 600; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.03em; }
.nv-ops-apm-kv strong { display: block; margin-top: 3px; font-size: 13.5px; color: var(--nv-ink); }
.nv-ops-apm-warn {
    padding: 10px 12px; border-radius: 11px; margin-bottom: 12px;
    background: var(--nv-bad-soft); color: var(--nv-bad); font-size: 12.5px; font-weight: 600; line-height: 1.4;
}
.nv-ops-apm-warn[hidden] { display: none; }
.nv-ops-apm-btns {
    display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; margin-top: 16px;
}
.nv-ops-apm-btns button[disabled] { opacity: 0.45; cursor: not-allowed; }
.nv-ops-apm-reject { color: var(--nv-bad); border-color: rgba(217, 45, 32, 0.35); }
.nv-ops-apm-reject:hover { background: var(--nv-bad-soft); }
</style>

<div class="nv-ops-app">
    <aside class="nv-ops-app-guard" aria-label="Maker-checker policy">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <polyline points="9 12 11 14 15 10"/>
        </svg>
        <div>
            <strong>4-Eyes Maker-Checker enforced.</strong> Items requiring a second approver cannot be signed off by their initiator (currently signed in as <strong><?= $apE($apActor) ?></strong>). Click <strong>Review</strong> on any row to inspect details and record Approve, Hold, or Reject with an audit reason.
        </div>
    </aside>

    <?php if (!$apCanFin): ?>
        <div class="nv-ops-app-rbac" role="note">
            Read-only finance queue for role <strong><?= $apE($apRoleLabel) ?></strong>. Approval decisions require <em>Finance operations</em> or <em>Supervisor</em> permissions.
        </div>
    <?php endif; ?>

    <div class="nv-ops-app-tabs" role="tablist" aria-label="Finance approval queues">
        <?php foreach ([
            'all'           => 'All items',
            'dual_approval' => 'Dual approval',
            'withdrawal'    => 'Withdrawals',
            'refund'        => 'Refunds',
            'deposit'       => 'Deposits',
            'settlement'    => 'Settlements',
        ] as $tk => $tl): ?>
            <button type="button" role="tab" class="nv-ops-atab<?= $apInitialTab === $tk ? ' is-active' : '' ?>" data-ap-tab="<?= $apE($tk) ?>" aria-selected="<?= $apInitialTab === $tk ? 'true' : 'false' ?>">
                <span><?= $apE($tl) ?></span>
                <span class="nv-ops-acnt" data-ap-count="<?= $apE($tk) ?>">0</span>
            </button>
        <?php endforeach; ?>
    </div>

    <section class="nv-card nv-card--flush" aria-label="Finance approval items">
        <div class="nv-chead">
            <div>
                <h2 id="nv-ops-ap-heading">Finance approvals</h2>
                <small>Single clean action per row. Every decision submits with an X-Idempotency-Key header.</small>
            </div>
            <a href="index.php?page=reconciliation" class="nv-pbtn nv-pbtn--ghost" style="height:32px;padding:0 13px;font-size:12px">Reconciliation</a>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table" id="nv-ops-ap-table">
                <thead>
                    <tr>
                        <th>ID / Request</th>
                        <th>Account &amp; Type</th>
                        <th>Initiator (Maker)</th>
                        <th class="is-right">Amount</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nv-ops-ap-tbody"></tbody>
            </table>
            <div class="nv-ops-app-empty" id="nv-ops-ap-empty" hidden>No items in this approval queue.</div>
        </div>
    </section>
</div>

<!-- Finance Decision Modal -->
<div class="nv-ops-apm" id="nv-ops-ap-modal" role="dialog" aria-modal="true" aria-labelledby="nv-ops-apm-title" hidden>
    <div class="nv-ops-apm-box">
        <div class="nv-ops-apm-inner">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px">
                <div>
                    <h3 id="nv-ops-apm-title" style="margin:0;font-size:17.5px;color:var(--nv-ink)">Review finance request</h3>
                    <p id="nv-ops-apm-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-ops-apm-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>

            <div class="nv-ops-apm-kv">
                <div><span>Account</span><strong id="nv-ops-apm-account">-</strong></div>
                <div><span>Amount</span><strong class="nv-mono" id="nv-ops-apm-amount">-</strong></div>
                <div><span>Maker (Initiator)</span><strong id="nv-ops-apm-maker">-</strong></div>
                <div><span>Queue / Age</span><strong id="nv-ops-apm-kind">-</strong></div>
            </div>

            <p id="nv-ops-apm-note" style="margin:0 0 12px;font-size:12.5px;color:var(--nv-ink-2);line-height:1.45;padding:10px 12px;border-radius:10px;background:var(--nv-card-2)"></p>

            <div class="nv-ops-apm-warn" id="nv-ops-apm-warn" hidden></div>

            <div id="nv-ops-apm-reason-wrap">
                <label for="nv-ops-apm-reason" style="font-size:12.5px;font-weight:600;color:var(--nv-ink-2)">Audit reason (required, min 8 characters)</label>
                <textarea id="nv-ops-apm-reason" class="nv-ops-reason-ta" placeholder="Document verification reference or reason for your decision."></textarea>
                <p id="nv-ops-apm-err" class="nv-ops-merr" role="alert" hidden></p>
            </div>

            <div class="nv-ops-apm-btns">
                <button type="button" class="nv-pbtn nv-pbtn--ghost nv-ops-apm-reject" data-apm-dec="reject" style="height:36px;padding:0 15px">Reject</button>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-apm-dec="hold" style="height:36px;padding:0 15px">Hold</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" data-apm-dec="approve" style="height:36px;padding:0 18px">Approve &amp; log</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($apPayload, $apJsonFlags) ?>;
    const state = {
        tab: String(data.initialTab || 'all'),
        items: Array.isArray(data.items) ? data.items.map((x) => Object.assign({}, x)) : [],
        activeItem: null,
    };
    const tbody = document.getElementById('nv-ops-ap-tbody');
    const emptyEl = document.getElementById('nv-ops-ap-empty');
    const tableEl = document.getElementById('nv-ops-ap-table');

    const modal = document.getElementById('nv-ops-ap-modal');
    const mTitle = document.getElementById('nv-ops-apm-title');
    const mSub = document.getElementById('nv-ops-apm-sub');
    const mAccount = document.getElementById('nv-ops-apm-account');
    const mAmount = document.getElementById('nv-ops-apm-amount');
    const mMaker = document.getElementById('nv-ops-apm-maker');
    const mKind = document.getElementById('nv-ops-apm-kind');
    const mNote = document.getElementById('nv-ops-apm-note');
    const mWarn = document.getElementById('nv-ops-apm-warn');
    const mReason = document.getElementById('nv-ops-apm-reason');
    const mErr = document.getElementById('nv-ops-apm-err');
    const mClose = document.getElementById('nv-ops-apm-close');
    const decBtns = Array.from(document.querySelectorAll('[data-apm-dec]'));

    const kindLabels = {
        dual_approval: 'Dual approval',
        withdrawal: 'Withdrawal',
        refund: 'Refund',
        deposit: 'Deposit',
        settlement: 'Settlement',
    };

    function toast(msg) { if (window.nvOpsUi && window.nvOpsUi.toast) window.nvOpsUi.toast(msg); }
    function make(tag, cls, txt) {
        const el = document.createElement(tag);
        if (cls) el.className = cls;
        if (txt !== undefined && txt !== null) el.textContent = String(txt);
        return el;
    }
    function isDecided(st) {
        const l = String(st || '').toLowerCase();
        return l === 'approved' || l === 'rejected';
    }
    function pillCls(st) {
        const l = String(st || '').toLowerCase();
        if (l === 'approved') return 'is-good';
        if (l === 'rejected') return 'is-bad';
        if (l === 'on hold') return 'is-info';
        return 'is-warn';
    }
    function isSelfBlocked(it) {
        return Boolean(it.checker_needed) && String(it.initiator || '').toLowerCase() === String(data.actor || '').toLowerCase();
    }

    function updateCounts() {
        const c = { all: 0, dual_approval: 0, withdrawal: 0, refund: 0, deposit: 0, settlement: 0 };
        state.items.forEach((it) => {
            if (isDecided(it.status)) return;
            c.all++;
            if (it.kind in c) c[it.kind]++;
        });
        Object.keys(c).forEach((k) => {
            const el = document.querySelector('[data-ap-count="' + k + '"]');
            if (el) el.textContent = String(c[k]);
        });
        document.querySelectorAll('[data-ap-tab]').forEach((b) => {
            const on = b.getAttribute('data-ap-tab') === state.tab;
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
    }

    function openDecisionModal(item) {
        if (!modal) return;
        state.activeItem = item;
        const selfBlk = isSelfBlocked(item);
        const hasPerm = item.checker_needed ? data.canDual : data.canFin;
        const locked = selfBlk || !hasPerm || isDecided(item.status);

        if (mTitle) mTitle.textContent = 'Review ' + item.id;
        if (mSub) mSub.textContent = item.title;
        if (mAccount) mAccount.textContent = item.account;
        if (mAmount) mAmount.textContent = item.amount_label;
        if (mMaker) mMaker.textContent = item.initiator;
        if (mKind) mKind.textContent = (kindLabels[item.kind] || item.kind) + ' · ' + item.age;
        if (mNote) mNote.textContent = item.note || 'No additional maker note attached.';

        if (mWarn) {
            if (selfBlk) {
                mWarn.textContent = '4-eyes Maker-Checker violation blocked: you initiated this request and cannot approve or reject it. Another Finance Ops or Supervisor must sign off.';
                mWarn.hidden = false;
            } else if (!hasPerm) {
                mWarn.textContent = 'Read-only view for ' + data.roleLabel + '. Switch to Finance operations or Supervisor to decide.';
                mWarn.hidden = false;
            } else {
                mWarn.hidden = true;
            }
        }
        if (mReason) {
            mReason.value = '';
            mReason.disabled = locked;
            mReason.classList.remove('is-invalid');
        }
        if (mErr) { mErr.textContent = ''; mErr.hidden = true; }
        decBtns.forEach((b) => { b.disabled = locked; });
        modal.hidden = false;
        if (!locked && mReason) setTimeout(() => mReason.focus(), 30);
    }

    function closeDecisionModal() {
        if (modal) modal.hidden = true;
        state.activeItem = null;
    }

    if (mClose) mClose.addEventListener('click', closeDecisionModal);
    if (modal) modal.addEventListener('click', (e) => { if (e.target === modal) closeDecisionModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) closeDecisionModal(); });
    if (mReason) {
        mReason.addEventListener('input', () => {
            mReason.classList.remove('is-invalid');
            if (mErr) { mErr.textContent = ''; mErr.hidden = true; }
        });
    }

    decBtns.forEach((btn) => {
        btn.addEventListener('click', async () => {
            const item = state.activeItem;
            if (!item || btn.disabled) return;
            const decision = btn.getAttribute('data-apm-dec') || 'approve';
            const reason = mReason ? mReason.value.trim() : '';
            if (reason.length < 8) {
                if (mErr) { mErr.textContent = 'Enter an audit reason of at least 8 characters.'; mErr.hidden = false; }
                if (mReason) { mReason.classList.add('is-invalid'); mReason.focus(); }
                return;
            }
            decBtns.forEach((b) => { b.disabled = true; });
            const res = window.nvOpsApi
                ? await window.nvOpsApi.dispatch('approvals.decide', { id: item.id, decision, reason })
                : { ok: true, mode: 'preview' };
            if (!res || !res.ok) {
                decBtns.forEach((b) => { b.disabled = false; });
                if (mErr) { mErr.textContent = (res && res.error) || 'Decision failed.'; mErr.hidden = false; }
                return;
            }
            const labelMap = { approve: 'Approved', hold: 'On hold', reject: 'Rejected' };
            item.status = labelMap[decision] || 'Approved';
            item.note = item.status + ' by ' + data.actor + ': ' + reason;
            closeDecisionModal();
            render();
            toast(item.id + ' marked ' + item.status + ' (idempotent audit log recorded).');
        });
    });

    function render() {
        updateCounts();
        const vis = state.items.filter((it) => state.tab === 'all' || it.kind === state.tab);
        if (tbody) tbody.innerHTML = '';
        if (emptyEl) emptyEl.hidden = vis.length > 0;
        if (tableEl) tableEl.hidden = vis.length === 0;

        vis.forEach((it) => {
            const tr = document.createElement('tr');
            const selfBlk = isSelfBlocked(it);

            const tdId = document.createElement('td');
            tdId.setAttribute('data-label', 'Request');
            const b = make('b', 'nv-mono', it.id); b.style.fontSize = '12.5px'; b.style.color = 'var(--nv-ink)';
            const t = make('div', '', it.title); t.style.fontWeight = '600'; t.style.color = 'var(--nv-ink)'; t.style.marginTop = '2px';
            const n = make('div', '', it.note); n.style.fontSize = '11.5px'; n.style.color = 'var(--nv-muted)'; n.style.marginTop = '2px';
            tdId.appendChild(b); tdId.appendChild(t); tdId.appendChild(n);

            const tdAcc = document.createElement('td');
            tdAcc.setAttribute('data-label', 'Account');
            tdAcc.appendChild(make('div', '', it.account));
            const kp = make('span', 'nv-pill is-info', kindLabels[it.kind] || it.kind); kp.style.marginTop = '4px';
            tdAcc.appendChild(kp);

            const tdMk = document.createElement('td');
            tdMk.setAttribute('data-label', 'Maker');
            tdMk.appendChild(make('div', '', it.initiator));
            const ag = make('div', '', 'Age: ' + it.age); ag.style.fontSize = '11.5px'; ag.style.color = 'var(--nv-muted)';
            tdMk.appendChild(ag);
            if (selfBlk && !isDecided(it.status)) {
                tdMk.appendChild(make('div', 'nv-ops-4eyes', 'Self-approval blocked (4-eyes)'));
            }

            const tdAmt = make('td', 'is-right nv-mono');
            tdAmt.setAttribute('data-label', 'Amount');
            tdAmt.appendChild(make('b', '', it.amount_label));

            const tdSt = document.createElement('td');
            tdSt.setAttribute('data-label', 'Status');
            tdSt.appendChild(make('span', 'nv-pill ' + pillCls(it.status), it.status));

            const tdAct = make('td', 'is-right');
            tdAct.setAttribute('data-label', 'Action');
            const actWrap = make('div', 'nv-ops-app-actcell');
            if (isDecided(it.status)) {
                const done = make('span', '', 'Finalized');
                done.style.fontSize = '12px'; done.style.color = 'var(--nv-muted)';
                actWrap.appendChild(done);
            } else {
                const revBtn = make('button', 'nv-pbtn ' + (selfBlk ? 'nv-pbtn--ghost' : 'nv-pbtn--add') + ' nv-ops-app-revbtn', selfBlk ? 'View' : 'Review');
                revBtn.type = 'button';
                revBtn.addEventListener('click', () => openDecisionModal(it));
                actWrap.appendChild(revBtn);
            }
            tdAct.appendChild(actWrap);

            tr.appendChild(tdId); tr.appendChild(tdAcc); tr.appendChild(tdMk);
            tr.appendChild(tdAmt); tr.appendChild(tdSt); tr.appendChild(tdAct);
            if (tbody) tbody.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-ap-tab]').forEach((btn) => {
        btn.addEventListener('click', () => {
            state.tab = btn.getAttribute('data-ap-tab') || 'all';
            render();
        });
    });

    render();
})();
</script>
