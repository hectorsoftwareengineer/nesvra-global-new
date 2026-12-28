<?php

declare(strict_types=1);
/**
 * Admin Double-Entry Journals (app/admin/pages/journal.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$jnE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$jnProfile  = nv_adm_get_profile();
$jnCan      = !empty($jnProfile['permissions']['can_manage_finance']);
$jnData     = nv_adm_get_ledger();
$jnAccounts = is_array($jnData['accounts'] ?? null) ? array_values($jnData['accounts']) : [];
$jnJournals = is_array($jnData['journals'] ?? null) ? array_values($jnData['journals']) : [];

$jnVariance = 0.0;
$jnPending  = 0;
$jnPosted   = 0;
foreach ($jnJournals as $jrn) {
    $jnVariance += ((float) ($jrn['debit_usd'] ?? 0)) - ((float) ($jrn['credit_usd'] ?? 0));
    $st = (string) ($jrn['status'] ?? '');
    if (stripos($st, 'Awaiting') !== false || stripos($st, 'Pending') !== false) {
        $jnPending++;
    } elseif ($st === 'Posted') {
        $jnPosted++;
    }
}

$jnPayload = [
    'accounts' => $jnAccounts,
    'journals' => $jnJournals,
];
$jnFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-jrn { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-jrn-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-jrn-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-jrn-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-jrn-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-jrn-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--jn-bg); color: var(--jn-fg);
}
.nv-adm-jrn-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-jrn-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-jrn-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.jn-tone-blue    { --jn-bg: rgba(43, 91, 255, 0.12);  --jn-fg: #2b5bff; }
.jn-tone-emerald { --jn-bg: rgba(10, 143, 94, 0.12);  --jn-fg: #0a8f5e; }
.jn-tone-violet  { --jn-bg: rgba(123, 92, 250, 0.13); --jn-fg: #6d4aff; }
.jn-tone-amber   { --jn-bg: rgba(245, 158, 11, 0.14); --jn-fg: #b45309; }
html[data-theme="dark"] .jn-tone-blue    { --jn-bg: rgba(96, 165, 250, 0.18); --jn-fg: #93c5fd; }
html[data-theme="dark"] .jn-tone-emerald { --jn-bg: rgba(52, 211, 153, 0.18); --jn-fg: #6ee7b7; }
html[data-theme="dark"] .jn-tone-violet  { --jn-bg: rgba(167, 139, 250, 0.18);--jn-fg: #c4b5fd; }
html[data-theme="dark"] .jn-tone-amber   { --jn-bg: rgba(245, 189, 92, 0.18); --jn-fg: #f5bd5c; }

.nv-adm-jrn .nv-table th:first-child, .nv-adm-jrn .nv-table td:first-child { padding-left: 20px; }
.nv-adm-jrn .nv-table th:last-child, .nv-adm-jrn .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-jrn-num { font-variant-numeric: tabular-nums; }

.nv-adm-jrn-notice {
    padding: 12px 16px; border-radius: 14px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.48;
}
html[data-theme="dark"] .nv-adm-jrn-notice { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-jrn-notice strong { color: var(--nv-ink); }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 540px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-jrn-legtbl { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 12.5px; }
.nv-adm-jrn-legtbl th, .nv-adm-jrn-legtbl td { padding: 9px 10px; border-bottom: 1px solid var(--nv-line); text-align: left; }
.nv-adm-jrn-legtbl th.is-right, .nv-adm-jrn-legtbl td.is-right { text-align: right; font-variant-numeric: tabular-nums; }

@media (max-width: 1180px) { .nv-adm-jrn-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-jrn-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-jrn">
    <?php if (!$jnCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only journal view for <strong><?= $jnE($jnProfile['role_label'] ?? 'Read only') ?></strong>. Submitting 4-eyes manual journal adjustments requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-jrn-kgrid" aria-label="Double-entry journal KPIs">
        <article class="nv-adm-jrn-kcard jn-tone-blue">
            <div class="nv-adm-jrn-kcard__top">
                <span class="nv-adm-jrn-kcard__lbl">Total journals</span>
                <span class="nv-adm-jrn-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
            </div>
            <b class="nv-adm-jrn-kcard__val"><?= count($jnJournals) ?></b>
            <span class="nv-adm-jrn-kcard__sub">Immutable double-entry log</span>
        </article>
        <article class="nv-adm-jrn-kcard jn-tone-violet">
            <div class="nv-adm-jrn-kcard__top">
                <span class="nv-adm-jrn-kcard__lbl">Posted entries</span>
                <span class="nv-adm-jrn-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-jrn-kcard__val"><?= $jnE((string) $jnPosted) ?></b>
            <span class="nv-adm-jrn-kcard__sub">Settled to control accounts</span>
        </article>
        <article class="nv-adm-jrn-kcard jn-tone-emerald">
            <div class="nv-adm-jrn-kcard__top">
                <span class="nv-adm-jrn-kcard__lbl">Trial balance variance</span>
                <span class="nv-adm-jrn-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-jrn-kcard__val"><?= $jnE(nv_adm_fmt($jnVariance)) ?></b>
            <span class="nv-adm-jrn-kcard__sub">Debits must strictly equal credits</span>
        </article>
        <article class="nv-adm-jrn-kcard jn-tone-amber">
            <div class="nv-adm-jrn-kcard__top">
                <span class="nv-adm-jrn-kcard__lbl">Pending 4-eyes adjustments</span>
                <span class="nv-adm-jrn-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-jrn-kcard__val"><?= $jnE((string) $jnPending) ?></b>
            <span class="nv-adm-jrn-kcard__sub">Queued awaiting checker sign-off</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Double-entry journals</h2>
                <small>Every entry carries balanced debit and credit legs, maker identity, and 4-eyes approval status</small>
            </div>
            <span class="nv-pill is-info"><?= count($jnJournals) ?> entries</span>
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
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="jn-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="jn-modal" hidden role="dialog" aria-modal="true" aria-labelledby="jn-m-title">
    <div class="nv-adm-dm-box">
        <div class="nv-adm-dm-in">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
                <div>
                    <h3 id="jn-m-title" style="margin:0;font-size:17px">Inspect journal entry</h3>
                    <p id="jn-m-sub" style="margin:5px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="jn-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <table class="nv-adm-jrn-legtbl">
                <thead>
                    <tr><th>Account</th><th>Leg</th><th class="is-right">Debit USD</th><th class="is-right">Credit USD</th></tr>
                </thead>
                <tbody id="jn-m-legs"></tbody>
            </table>
            <div id="jn-m-meta" style="margin-top:14px;font-size:12.5px;color:var(--nv-muted);line-height:1.5"></div>
            <div id="jn-m-4eyes" style="margin-top:12px"></div>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($jnPayload, $jnFlags) ?>;
    const acctMap = {};
    (data.accounts || []).forEach((a) => { acctMap[String(a.code)] = a; });

    const jBody = document.getElementById('jn-body');
    const modal = document.getElementById('jn-modal');

    function esc(v) { return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtUsd(n) {
        const num = Number(n || 0);
        const neg = num < 0 ? '-' : '';
        return neg + '$' + Math.abs(num).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function acctLabel(code) {
        const a = acctMap[String(code)];
        return a ? (a.code + ' - ' + a.name) : String(code || '');
    }
    function statusPill(st) {
        const s = String(st || '');
        if (s === 'Posted') return 'is-good';
        if (s.toLowerCase().includes('awaiting') || s.toLowerCase().includes('pending')) return 'is-warn';
        if (s.toLowerCase().includes('reject')) return 'is-bad';
        return 'is-info';
    }
    function openInspect(j) {
        document.getElementById('jn-m-title').textContent = j.id + ': Posting legs';
        document.getElementById('jn-m-sub').textContent = j.memo || 'Journal entry';
        const legs = document.getElementById('jn-m-legs');
        legs.innerHTML =
            '<tr><td><b class="nv-mono">' + esc(acctLabel(j.debit_acct)) + '</b></td><td><span class="nv-pill is-info">Debit</span></td><td class="is-right"><b>' + esc(fmtUsd(j.debit_usd)) + '</b></td><td class="is-right" style="color:var(--nv-muted)">-</td></tr>' +
            '<tr><td><b class="nv-mono">' + esc(acctLabel(j.credit_acct)) + '</b></td><td><span class="nv-pill is-warn">Credit</span></td><td class="is-right" style="color:var(--nv-muted)">-</td><td class="is-right"><b>' + esc(fmtUsd(j.credit_usd)) + '</b></td></tr>';
        const bal = Math.abs(Number(j.debit_usd || 0) - Number(j.credit_usd || 0)) < 0.005;
        document.getElementById('jn-m-meta').innerHTML =
            'Maker: <strong>' + esc(j.maker) + '</strong> &middot; Date: <span class="nv-mono">' + esc(j.date) + '</span> &middot; Status: <span class="nv-pill ' + statusPill(j.status) + '">' + esc(j.status) + '</span>' +
            (j.entity_ref ? ' &middot; Entity: <span class="nv-mono">' + esc(j.entity_ref) + '</span>' : '') +
            '<div style="margin-top:6px">Double-entry check: <span class="nv-pill ' + (bal ? 'is-good' : 'is-bad') + '">' + (bal ? 'Debit = Credit ($0.00 variance)' : 'Out of balance') + '</span></div>';
        const box = document.getElementById('jn-m-4eyes');
        if (String(j.status || '').toLowerCase().includes('awaiting')) {
            box.innerHTML = '<div class="nv-adm-jrn-notice"><strong>4-Eyes Pending:</strong> A second authorized Finance Manager or Super Admin must review and approve this journal entry via <code>ledger.adjust</code> before balances update.</div>';
        } else {
            box.innerHTML = '';
        }
        modal.hidden = false;
    }
    function renderJournals() {
        if (!jBody) return;
        jBody.innerHTML = '';
        const list = data.journals || [];
        if (!list.length) {
            const tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="8" style="text-align:center;color:var(--nv-muted);padding:24px">No journal entries found.</td>';
            jBody.appendChild(tr);
            return;
        }
        list.forEach((j) => {
            const dr = Number(j.debit_usd || 0);
            const cr = Number(j.credit_usd || 0);
            const bal = Boolean(j.balanced) && Math.abs(dr - cr) < 0.005;
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(j.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(j.date) + '</div></td>' +
                '<td><b>' + esc(j.memo) + '</b><div style="font-size:12px;color:var(--nv-muted)">Maker: ' + esc(j.maker) + '</div></td>' +
                '<td><span class="nv-mono" style="font-size:12px">Dr ' + esc(j.debit_acct) + ' / Cr ' + esc(j.credit_acct) + '</span></td>' +
                '<td class="is-right nv-adm-jrn-num">' + esc(fmtUsd(dr)) + '</td>' +
                '<td class="is-right nv-adm-jrn-num">' + esc(fmtUsd(cr)) + '</td>' +
                '<td><span class="nv-pill ' + (bal ? 'is-good' : 'is-bad') + '">' + (bal ? 'Debit=Credit' : 'Variance') + '</span></td>' +
                '<td><span class="nv-pill ' + statusPill(j.status) + '">' + esc(j.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px">Inspect</button></td>';
            tr.querySelector('button').addEventListener('click', () => openInspect(j));
            jBody.appendChild(tr);
        });
    }

    document.getElementById('jn-m-close')?.addEventListener('click', () => { modal.hidden = true; });
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) modal.hidden = true; });

    renderJournals();
})();
</script>
