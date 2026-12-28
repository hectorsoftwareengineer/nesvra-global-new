<?php

declare(strict_types=1);
/**
 * Admin General Ledger - Chart of Accounts (app/admin/pages/ledger.php)
 * Hydrated strictly via nv_adm_get_*() getters.
 */
$lgE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$lgProfile  = nv_adm_get_profile();
$lgCan      = !empty($lgProfile['permissions']['can_manage_finance']);
$lgData     = nv_adm_get_ledger();
$lgAccounts = is_array($lgData['accounts'] ?? null) ? array_values($lgData['accounts']) : [];
$lgJournals = is_array($lgData['journals'] ?? null) ? array_values($lgData['journals']) : [];

$lgAssets = 0.0;
$lgLiab   = 0.0;
foreach ($lgAccounts as $acct) {
    $type = (string) ($acct['type'] ?? '');
    if ($type === 'Asset') {
        $lgAssets += (float) ($acct['balance_usd'] ?? 0);
    } elseif ($type === 'Liability') {
        $lgLiab += (float) ($acct['balance_usd'] ?? 0);
    }
}

$lgVariance = 0.0;
$lgPending  = 0;
foreach ($lgJournals as $jrn) {
    $lgVariance += ((float) ($jrn['debit_usd'] ?? 0)) - ((float) ($jrn['credit_usd'] ?? 0));
    if (stripos((string) ($jrn['status'] ?? ''), 'Awaiting') !== false || stripos((string) ($jrn['status'] ?? ''), 'Pending') !== false) {
        $lgPending++;
    }
}
?>
<style>
.nv-adm-ldg { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-ldg-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-ldg-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-ldg-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-ldg-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-ldg-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--lg-bg); color: var(--lg-fg);
}
.nv-adm-ldg-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-ldg-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-ldg-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }

.lg-tone-blue    { --lg-bg: rgba(43, 91, 255, 0.12);  --lg-fg: #2b5bff; }
.lg-tone-emerald { --lg-bg: rgba(10, 143, 94, 0.12);  --lg-fg: #0a8f5e; }
.lg-tone-violet  { --lg-bg: rgba(123, 92, 250, 0.13); --lg-fg: #6d4aff; }
.lg-tone-amber   { --lg-bg: rgba(245, 158, 11, 0.14); --lg-fg: #b45309; }
html[data-theme="dark"] .lg-tone-blue    { --lg-bg: rgba(96, 165, 250, 0.18); --lg-fg: #93c5fd; }
html[data-theme="dark"] .lg-tone-emerald { --lg-bg: rgba(52, 211, 153, 0.18); --lg-fg: #6ee7b7; }
html[data-theme="dark"] .lg-tone-violet  { --lg-bg: rgba(167, 139, 250, 0.18);--lg-fg: #c4b5fd; }
html[data-theme="dark"] .lg-tone-amber   { --lg-bg: rgba(245, 189, 92, 0.18); --lg-fg: #f5bd5c; }

.nv-adm-ldg .nv-table th:first-child, .nv-adm-ldg .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ldg .nv-table th:last-child, .nv-adm-ldg .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-ldg-num { font-variant-numeric: tabular-nums; }

@media (max-width: 1180px) { .nv-adm-ldg-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-ldg-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-ldg">
    <?php if (!$lgCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only ledger view for <strong><?= $lgE($lgProfile['role_label'] ?? 'Read only') ?></strong>. Submitting 4-eyes manual journal adjustments requires Finance Manager or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-ldg-kgrid" aria-label="General Ledger KPIs">
        <article class="nv-adm-ldg-kcard lg-tone-blue">
            <div class="nv-adm-ldg-kcard__top">
                <span class="nv-adm-ldg-kcard__lbl">Total assets</span>
                <span class="nv-adm-ldg-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg></span>
            </div>
            <b class="nv-adm-ldg-kcard__val"><?= $lgE(nv_adm_fmt($lgAssets)) ?></b>
            <span class="nv-adm-ldg-kcard__sub">Operating, safeguarding &amp; prepayments</span>
        </article>
        <article class="nv-adm-ldg-kcard lg-tone-violet">
            <div class="nv-adm-ldg-kcard__top">
                <span class="nv-adm-ldg-kcard__lbl">Total liabilities</span>
                <span class="nv-adm-ldg-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg></span>
            </div>
            <b class="nv-adm-ldg-kcard__val"><?= $lgE(nv_adm_fmt($lgLiab)) ?></b>
            <span class="nv-adm-ldg-kcard__sub">Wallets &amp; settlements due</span>
        </article>
        <article class="nv-adm-ldg-kcard lg-tone-emerald">
            <div class="nv-adm-ldg-kcard__top">
                <span class="nv-adm-ldg-kcard__lbl">Trial balance variance</span>
                <span class="nv-adm-ldg-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-ldg-kcard__val"><?= $lgE(nv_adm_fmt($lgVariance)) ?></b>
            <span class="nv-adm-ldg-kcard__sub">Debits must strictly equal credits</span>
        </article>
        <article class="nv-adm-ldg-kcard lg-tone-amber">
            <div class="nv-adm-ldg-kcard__top">
                <span class="nv-adm-ldg-kcard__lbl">Pending 4-eyes adjustments</span>
                <span class="nv-adm-ldg-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <b class="nv-adm-ldg-kcard__val"><?= $lgE((string) $lgPending) ?></b>
            <span class="nv-adm-ldg-kcard__sub">Queued awaiting checker sign-off</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Chart of accounts</h2>
                <small>Authoritative double-entry control accounts across assets, liabilities, revenue, and expense</small>
            </div>
            <span class="nv-pill is-info"><?= count($lgAccounts) ?> accounts</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Account name</th>
                        <th>Type</th>
                        <th class="is-right">Balance USD</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lgAccounts as $acct):
                        $t = (string) ($acct['type'] ?? '');
                        $tCls = $t === 'Asset' ? 'is-info' : ($t === 'Liability' ? 'is-warn' : ($t === 'Revenue' ? 'is-good' : 'is-bad'));
                    ?>
                        <tr>
                            <td><b class="nv-mono"><?= $lgE($acct['code'] ?? '') ?></b></td>
                            <td><b><?= $lgE($acct['name'] ?? '') ?></b></td>
                            <td><span class="nv-pill <?= $lgE($tCls) ?>"><?= $lgE($t) ?></span></td>
                            <td class="is-right nv-adm-ldg-num"><b><?= $lgE(nv_adm_fmt((float) ($acct['balance_usd'] ?? 0))) ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
