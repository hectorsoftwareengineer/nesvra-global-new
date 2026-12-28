<?php

declare(strict_types=1);
/**
 * Admin 4-Eyes Manual Ledger Adjustments (app/admin/pages/adjustments.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$ajE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ajProfile  = nv_adm_get_profile();
$ajCan      = !empty($ajProfile['permissions']['can_manage_finance']);
$ajData     = nv_adm_get_ledger();
$ajAccounts = is_array($ajData['accounts'] ?? null) ? array_values($ajData['accounts']) : [];
$ajJournals = is_array($ajData['journals'] ?? null) ? array_values($ajData['journals']) : [];

$ajPayload = [
    'canManage' => $ajCan,
    'makerName' => (string) ($ajProfile['name'] ?? 'Admin'),
    'accounts'  => $ajAccounts,
    'journals'  => $ajJournals,
];
$ajFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-adj { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-adj-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-adj-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-adj-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-adj-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-adj-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--aj-bg); color: var(--aj-fg);
}
.nv-adm-adj-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-adj-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-adj-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.aj-tone-amber   { --aj-bg: rgba(245, 158, 11, 0.14); --aj-fg: #b45309; }
.aj-tone-violet  { --aj-bg: rgba(123, 92, 250, 0.13); --aj-fg: #6d4aff; }
.aj-tone-emerald { --aj-bg: rgba(10, 143, 94, 0.12);  --aj-fg: #0a8f5e; }
.aj-tone-blue    { --aj-bg: rgba(43, 91, 255, 0.12);  --aj-fg: #2b5bff; }
html[data-theme="dark"] .aj-tone-amber   { --aj-bg: rgba(245, 189, 92, 0.18); --aj-fg: #f5bd5c; }
html[data-theme="dark"] .aj-tone-violet  { --aj-bg: rgba(167, 139, 250, 0.18);--aj-fg: #c4b5fd; }
html[data-theme="dark"] .aj-tone-emerald { --aj-bg: rgba(52, 211, 153, 0.18); --aj-fg: #6ee7b7; }
html[data-theme="dark"] .aj-tone-blue    { --aj-bg: rgba(96, 165, 250, 0.18); --aj-fg: #93c5fd; }

.nv-adm-adj-notice {
    padding: 12px 16px; border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.48;
}
html[data-theme="dark"] .nv-adm-adj-notice { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-adj-notice strong { color: var(--nv-ink); }

.nv-adm-adj-formgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.nv-adm-adj-field { display: flex; flex-direction: column; gap: 5px; }
.nv-adm-adj-field.is-full { grid-column: 1 / -1; }
.nv-adm-adj-field label { font-size: 12px; font-weight: 600; color: var(--nv-ink-2); }
.nv-adm-adj-in, .nv-adm-adj-sel, .nv-adm-adj-ta {
    width: 100%; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
.nv-adm-adj-in, .nv-adm-adj-sel { height: 39px; }
.nv-adm-adj-ta { min-height: 76px; padding: 10px 12px; resize: vertical; }
html[data-theme="dark"] .nv-adm-adj-in,
html[data-theme="dark"] .nv-adm-adj-sel,
html[data-theme="dark"] .nv-adm-adj-ta { background: var(--nv-card-2); }

.nv-adm-adj-check {
    display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)) auto; gap: 12px; align-items: center;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-surface);
}
html[data-theme="dark"] .nv-adm-adj-check { background: var(--nv-card-2); }
.nv-adm-adj-check small { display: block; font-size: 11px; color: var(--nv-muted); text-transform: uppercase; letter-spacing: 0.04em; }
.nv-adm-adj-check b { font-size: 15px; color: var(--nv-ink); font-variant-numeric: tabular-nums; }

.nv-adm-adj .nv-table th:first-child, .nv-adm-adj .nv-table td:first-child { padding-left: 20px; }
.nv-adm-adj .nv-table th:last-child, .nv-adm-adj .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-adj-num { font-variant-numeric: tabular-nums; }
.nv-adm-adj button[disabled] { opacity: 0.48; cursor: not-allowed; }

@media (max-width: 1180px) { .nv-adm-adj-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } .nv-adm-adj-check { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 680px)  { .nv-adm-adj-formgrid { grid-template-columns: minmax(0, 1fr); } }
@media (max-width: 560px)  { .nv-adm-adj-kgrid, .nv-adm-adj-check { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-adj">
    <?php if (!$ajCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only adjustment view for <strong><?= $ajE($ajProfile['role_label'] ?? 'Read only') ?></strong>. Submitting 4-eyes manual journal adjustments requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-adj-kgrid" aria-label="Adjustment queue KPIs">
        <article class="nv-adm-adj-kcard aj-tone-amber">
            <div class="nv-adm-adj-kcard__top">
                <span class="nv-adm-adj-kcard__lbl">Pending 4-eyes adjustments</span>
                <span class="nv-adm-adj-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-adj-kcard__val" id="aj-kpi-pending">0</b>
            <span class="nv-adm-adj-kcard__sub">Queued awaiting checker sign-off</span>
        </article>
        <article class="nv-adm-adj-kcard aj-tone-violet">
            <div class="nv-adm-adj-kcard__top">
                <span class="nv-adm-adj-kcard__lbl">Pending volume USD</span>
                <span class="nv-adm-adj-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            </div>
            <b class="nv-adm-adj-kcard__val" id="aj-kpi-vol">$0.00</b>
            <span class="nv-adm-adj-kcard__sub">Awaiting independent approval</span>
        </article>
        <article class="nv-adm-adj-kcard aj-tone-emerald">
            <div class="nv-adm-adj-kcard__top">
                <span class="nv-adm-adj-kcard__lbl">Trial balance variance</span>
                <span class="nv-adm-adj-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-adj-kcard__val" id="aj-kpi-var">$0.00</b>
            <span class="nv-adm-adj-kcard__sub">Debits must strictly equal credits</span>
        </article>
        <article class="nv-adm-adj-kcard aj-tone-blue">
            <div class="nv-adm-adj-kcard__top">
                <span class="nv-adm-adj-kcard__lbl">Control accounts</span>
                <span class="nv-adm-adj-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg></span>
            </div>
            <b class="nv-adm-adj-kcard__val"><?= count($ajAccounts) ?></b>
            <span class="nv-adm-adj-kcard__sub">Available debit &amp; credit accounts</span>
        </article>
    </section>

    <section class="nv-card">
        <div class="nv-chead">
            <div>
                <h2>Request manual ledger adjustment (4-eyes)</h2>
                <small>Balanced double-entry maker-checker proposal routed to the approval queue</small>
            </div>
            <span class="nv-pill is-warn">4-eyes enforced</span>
        </div>

        <div class="nv-adm-adj-notice" role="note" style="margin-bottom:16px">
            <strong>Maker-Checker / 4-Eyes Policy:</strong> Manual journal adjustments <strong>never</strong> post instantly or silently edit wallet balances. Submissions enter the ledger as <strong>Awaiting 4-eyes</strong> and require independent approval from a second authorized Finance Manager or Super Admin before posting via <code>ledger.adjust</code>.
        </div>

        <form id="aj-form" novalidate style="display:flex;flex-direction:column;gap:16px">
            <div class="nv-adm-adj-formgrid">
                <div class="nv-adm-adj-field">
                    <label for="aj-debit">Debit account (Dr)</label>
                    <select id="aj-debit" name="debit_acct" class="nv-adm-adj-sel"<?= !$ajCan ? ' disabled' : '' ?>>
                        <?php foreach ($ajAccounts as $idx => $acct): ?>
                            <option value="<?= $ajE($acct['code']) ?>"<?= $idx === 6 ? ' selected' : '' ?>><?= $ajE($acct['code'] . ' - ' . $acct['name'] . ' (' . $acct['type'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-adm-adj-field">
                    <label for="aj-credit">Credit account (Cr)</label>
                    <select id="aj-credit" name="credit_acct" class="nv-adm-adj-sel"<?= !$ajCan ? ' disabled' : '' ?>>
                        <?php foreach ($ajAccounts as $idx => $acct): ?>
                            <option value="<?= $ajE($acct['code']) ?>"<?= $idx === 3 ? ' selected' : '' ?>><?= $ajE($acct['code'] . ' - ' . $acct['name'] . ' (' . $acct['type'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-adm-adj-field">
                    <label for="aj-amount">Amount (USD equivalent)</label>
                    <input id="aj-amount" name="amount_usd" type="number" min="0.01" step="0.01" class="nv-adm-adj-in" placeholder="0.00"<?= !$ajCan ? ' disabled' : '' ?>>
                </div>
                <div class="nv-adm-adj-field">
                    <label for="aj-currency">Original currency</label>
                    <select id="aj-currency" name="currency" class="nv-adm-adj-sel"<?= !$ajCan ? ' disabled' : '' ?>>
                        <?php foreach (['USD', 'NGN', 'GBP', 'EUR', 'KES', 'GHS', 'ZAR', 'CAD'] as $ccy): ?>
                            <option value="<?= $ajE($ccy) ?>"><?= $ajE($ccy) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="nv-adm-adj-field is-full">
                    <label for="aj-entity">Entity reference (account, order, or provider ID)</label>
                    <input id="aj-entity" name="entity_ref" type="text" class="nv-adm-adj-in" placeholder="e.g. USR-1042, MRC-301, or ORD-010294"<?= !$ajCan ? ' disabled' : '' ?>>
                </div>
                <div class="nv-adm-adj-field is-full">
                    <label for="aj-memo">Journal memo</label>
                    <textarea id="aj-memo" name="memo" class="nv-adm-adj-ta" placeholder="Describe the accounting basis, reference document, and reason for this double-entry adjustment."<?= !$ajCan ? ' disabled' : '' ?>></textarea>
                </div>
            </div>

            <div class="nv-adm-adj-check" aria-live="polite">
                <div><small>Total Debit</small><b id="aj-chk-dr">$0.00</b></div>
                <div><small>Total Credit</small><b id="aj-chk-cr">$0.00</b></div>
                <div><small>Variance (Dr - Cr)</small><b id="aj-chk-var">$0.00</b></div>
                <div><span class="nv-pill is-warn" id="aj-chk-pill">Enter valid amount</span></div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap">
                <button type="reset" class="nv-pbtn nv-pbtn--ghost" style="height:36px;padding:0 15px"<?= !$ajCan ? ' disabled' : '' ?>>Clear form</button>
                <button type="submit" id="aj-submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px" disabled>Submit for 4-eyes approval</button>
            </div>
        </form>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Pending 4-eyes adjustments</h2>
                <small>Live queue of balanced adjustment proposals awaiting independent checker sign-off</small>
            </div>
            <span class="nv-pill is-warn" id="aj-pcount">0 pending</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Journal ID / Date</th>
                        <th>Memo / Maker</th>
                        <th>Posting pair</th>
                        <th class="is-right">Debit USD</th>
                        <th class="is-right">Credit USD</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="aj-pbody"></tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($ajPayload, $ajFlags) ?>;
    const form = document.getElementById('aj-form');
    const drSel = document.getElementById('aj-debit');
    const crSel = document.getElementById('aj-credit');
    const amtIn = document.getElementById('aj-amount');
    const ccySel = document.getElementById('aj-currency');
    const entIn = document.getElementById('aj-entity');
    const memoIn = document.getElementById('aj-memo');
    const submitBtn = document.getElementById('aj-submit');
    const pBody = document.getElementById('aj-pbody');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        const num = Number(n || 0);
        const neg = num < 0 ? '-' : '';
        return neg + '$' + Math.abs(num).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function isPending(j) {
        const s = String(j.status || '').toLowerCase();
        return s.includes('awaiting') || s.includes('pending');
    }
    function renderPending() {
        const all = data.journals || [];
        let pendingCount = 0;
        let pendingVol = 0;
        let variance = 0;
        if (pBody) pBody.innerHTML = '';

        all.forEach((j) => {
            const dr = Number(j.debit_usd || 0);
            const cr = Number(j.credit_usd || 0);
            variance += dr - cr;
            if (!isPending(j)) return;
            pendingCount += 1;
            pendingVol += dr;
            if (!pBody) return;
            const bal = Boolean(j.balanced) && Math.abs(dr - cr) < 0.005;
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(j.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(j.date) + '</div></td>' +
                '<td><b>' + esc(j.memo) + '</b><div style="font-size:12px;color:var(--nv-muted)">Maker: ' + esc(j.maker) + '</div></td>' +
                '<td><span class="nv-mono" style="font-size:12px">Dr ' + esc(j.debit_acct) + ' / Cr ' + esc(j.credit_acct) + '</span></td>' +
                '<td class="is-right nv-adm-adj-num">' + esc(fmtUsd(dr)) + '</td>' +
                '<td class="is-right nv-adm-adj-num">' + esc(fmtUsd(cr)) + '</td>' +
                '<td><span class="nv-pill ' + (bal ? 'is-good' : 'is-bad') + '">' + (bal ? 'Debit=Credit' : 'Variance') + '</span></td>' +
                '<td><span class="nv-pill is-warn">' + esc(j.status) + '</span></td>';
            pBody.appendChild(tr);
        });

        if (pBody && !pendingCount) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="7" style="text-align:center;color:var(--nv-muted);padding:24px">No pending 4-eyes adjustments in queue.</td>';
            pBody.appendChild(tr);
        }

        const pEl = document.getElementById('aj-kpi-pending');
        const vEl = document.getElementById('aj-kpi-vol');
        const varEl = document.getElementById('aj-kpi-var');
        const pcEl = document.getElementById('aj-pcount');
        if (pEl) pEl.textContent = String(pendingCount);
        if (vEl) vEl.textContent = fmtUsd(pendingVol);
        if (varEl) varEl.textContent = fmtUsd(variance);
        if (pcEl) pcEl.textContent = pendingCount + ' pending';
    }
    function validateAdjustment() {
        const dr = drSel ? drSel.value : '';
        const cr = crSel ? crSel.value : '';
        const amt = Number(amtIn ? amtIn.value : 0);
        const memo = (memoIn ? memoIn.value : '').trim();
        const ent = (entIn ? entIn.value : '').trim();

        const drEl = document.getElementById('aj-chk-dr');
        const crEl = document.getElementById('aj-chk-cr');
        const vEl = document.getElementById('aj-chk-var');
        const pEl = document.getElementById('aj-chk-pill');

        const safeAmt = (Number.isFinite(amt) && amt > 0) ? amt : 0;
        if (drEl) drEl.textContent = fmtUsd(safeAmt);
        if (crEl) crEl.textContent = fmtUsd(safeAmt);
        if (vEl) vEl.textContent = fmtUsd(0);

        let valid = true;
        let msg = 'Balanced & ready';
        let tone = 'is-good';

        if (!data.canManage) {
            valid = false; msg = 'Read-only role'; tone = 'is-warn';
        } else if (!dr || !cr || dr === cr) {
            valid = false; msg = 'Same account blocked'; tone = 'is-bad';
        } else if (!(Number.isFinite(amt) && amt > 0)) {
            valid = false; msg = 'Enter amount > $0.00'; tone = 'is-warn';
        } else if (!ent) {
            valid = false; msg = 'Entity ref required'; tone = 'is-warn';
        } else if (memo.length < 4) {
            valid = false; msg = 'Add journal memo'; tone = 'is-warn';
        }

        if (pEl) {
            pEl.className = 'nv-pill ' + tone;
            pEl.textContent = msg;
        }
        if (submitBtn) submitBtn.disabled = !valid;
        return valid;
    }

    [drSel, crSel, amtIn, ccySel, entIn, memoIn].forEach((el) => {
        if (!el) return;
        el.addEventListener('input', validateAdjustment);
        el.addEventListener('change', validateAdjustment);
    });
    form?.addEventListener('reset', () => setTimeout(validateAdjustment, 0));
    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!validateAdjustment()) return;
        const debit_acct = drSel.value;
        const credit_acct = crSel.value;
        const amount_usd = Math.round(Number(amtIn.value) * 100) / 100;
        const currency = ccySel.value;
        const entity_ref = entIn.value.trim();
        const memo = memoIn.value.trim();

        window.nvAdminUi.openAuditReasonModal({
            title: 'Queue 4-eyes adjustment (' + fmtUsd(amount_usd) + ')',
            desc: 'Dr ' + debit_acct + ' / Cr ' + credit_acct + ' for ' + entity_ref + '. Enters queue as Awaiting 4-eyes for independent checker sign-off.',
            confirmLabel: 'Queue 4-eyes entry',
            onConfirm: async (reason) => {
                const payload = { debit_acct, credit_acct, amount_usd, currency, entity_ref, memo, reason };
                const res = await window.nvAdminApi.dispatch('ledger.request_adjustment', payload);
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to queue adjustment.');
                    return false;
                }
                const nextId = 'JRN-' + (4412 + (data.journals || []).length);
                const today = new Date().toISOString().slice(0, 10);
                data.journals.unshift({
                    id: nextId,
                    memo: memo + ' (' + entity_ref + ', ' + currency + ')',
                    debit_acct,
                    credit_acct,
                    debit_usd: amount_usd,
                    credit_usd: amount_usd,
                    balanced: true,
                    maker: data.makerName || 'Admin',
                    status: 'Awaiting 4-eyes',
                    date: today,
                    entity_ref,
                });
                form.reset();
                renderPending();
                validateAdjustment();
                window.nvAdminUi.toast(nextId + ' queued as Awaiting 4-eyes.');
                return true;
            },
        });
    });

    renderPending();
    validateAdjustment();
})();
</script>
