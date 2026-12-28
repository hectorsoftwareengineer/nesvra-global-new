<?php

declare(strict_types=1);
/**
 * Admin Consent & Privacy Policy Matrix (app/admin/pages/consent.php)
 * Strictly single-function page displaying versioned consent policies, legal bases, and opt-in rates.
 * Hydrated strictly via nv_adm_get_profile().
 */
$csE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$csProfile = nv_adm_get_profile();
$csCan     = !empty($csProfile['permissions']['can_manage_risk']);

$csMatrix = [
    [
        'policy'  => 'Essential Auth',
        'desc'    => 'Session tokens, 2FA verification, and fraud device fingerprinting.',
        'version' => 'v3.2',
        'basis'   => 'Contractual necessity',
        'rate'    => 100,
        'status'  => 'Enforced',
    ],
    [
        'policy'  => 'Analytics',
        'desc'    => 'Anonymised storefront funnel metrics and Core Web Vitals telemetry.',
        'version' => 'v2.4',
        'basis'   => 'Legitimate interest / Opt-in',
        'rate'    => 74,
        'status'  => 'Active',
    ],
    [
        'policy'  => 'Marketing Emails',
        'desc'    => 'Promotional discounts, product announcements, and partner offers.',
        'version' => 'v2.1',
        'basis'   => 'Explicit consent (GDPR/NDPR)',
        'rate'    => 48,
        'status'  => 'Active',
    ],
    [
        'policy'  => 'KYC Biometric Processing',
        'desc'    => 'Selfie liveness verification and identity document matching.',
        'version' => 'v1.8',
        'basis'   => 'Explicit consent & AML mandate',
        'rate'    => 92,
        'status'  => 'Enforced',
    ],
];

$csTotal    = count($csMatrix);
$csEnforced = count(array_filter($csMatrix, static fn(array $r): bool => $r['status'] === 'Enforced'));
$csAvgRate  = $csTotal > 0 ? (int) round(array_sum(array_column($csMatrix, 'rate')) / $csTotal) : 0;
?>
<style>
.nv-adm-cs { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: rgba(245, 158, 11, 0.1);
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }

.nv-adm-cs-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-cs-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-cs-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-cs-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-cs-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-cs-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--cs-bg); color: var(--cs-fg);
}
.nv-adm-cs-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-cs-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-cs-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.cs-tone-emerald { --cs-bg: rgba(10, 143, 94, 0.12);  --cs-fg: #0a8f5e; }
.cs-tone-blue    { --cs-bg: rgba(43, 91, 255, 0.12);  --cs-fg: #2b5bff; }
.cs-tone-violet  { --cs-bg: rgba(123, 92, 250, 0.13); --cs-fg: #6d4aff; }
.cs-tone-amber   { --cs-bg: rgba(245, 158, 11, 0.14); --cs-fg: #b45309; }
html[data-theme="dark"] .cs-tone-emerald { --cs-bg: rgba(52, 211, 153, 0.18); --cs-fg: #6ee7b7; }
html[data-theme="dark"] .cs-tone-blue    { --cs-bg: rgba(96, 165, 250, 0.18); --cs-fg: #93c5fd; }
html[data-theme="dark"] .cs-tone-violet  { --cs-bg: rgba(167, 139, 250, 0.18); --cs-fg: #c4b5fd; }
html[data-theme="dark"] .cs-tone-amber   { --cs-bg: rgba(251, 191, 36, 0.18); --cs-fg: #fcd34d; }

.nv-adm-cs .nv-table th:first-child, .nv-adm-cs .nv-table td:first-child { padding-left: 20px; }
.nv-adm-cs .nv-table th:last-child, .nv-adm-cs .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-cs-score { display: flex; align-items: center; gap: 10px; min-width: 145px; }
.nv-adm-cs-bar { flex: 1; height: 7px; border-radius: 999px; background: var(--nv-line); overflow: hidden; }
.nv-adm-cs-bar > span { display: block; height: 100%; border-radius: 999px; background: #2b5bff; }
.nv-adm-cs-bar.is-warn > span { background: var(--nv-warn, #d97706); }
.nv-adm-cs-bar.is-good > span { background: var(--nv-good, #0a8f5e); }

@media (max-width: 1020px) { .nv-adm-cs-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-cs-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-cs">
    <?php if (!$csCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only consent policy matrix for <strong><?= $csE($csProfile['role_label'] ?? 'Read only') ?></strong>. Policy version updates are governed by Compliance and Legal under <code>can_manage_risk</code>.
        </div>
    <?php endif; ?>

    <section class="nv-adm-cs-kgrid" aria-label="Consent compliance summary metrics">
        <article class="nv-adm-cs-kcard">
            <div class="nv-adm-cs-kcard__top">
                <span class="nv-adm-cs-kcard__lbl">Consent Compliance</span>
                <span class="nv-adm-cs-kcard__ico cs-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-cs-kcard__val">100%</strong>
            <span class="nv-adm-cs-kcard__sub">Versioned consent gates live</span>
        </article>
        <article class="nv-adm-cs-kcard">
            <div class="nv-adm-cs-kcard__top">
                <span class="nv-adm-cs-kcard__lbl">Active Policies</span>
                <span class="nv-adm-cs-kcard__ico cs-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
            </div>
            <strong class="nv-adm-cs-kcard__val"><?= $csTotal ?></strong>
            <span class="nv-adm-cs-kcard__sub">Tracked legal scopes</span>
        </article>
        <article class="nv-adm-cs-kcard">
            <div class="nv-adm-cs-kcard__top">
                <span class="nv-adm-cs-kcard__lbl">Enforced Scopes</span>
                <span class="nv-adm-cs-kcard__ico cs-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <strong class="nv-adm-cs-kcard__val"><?= $csEnforced ?></strong>
            <span class="nv-adm-cs-kcard__sub">Mandatory for account use</span>
        </article>
        <article class="nv-adm-cs-kcard">
            <div class="nv-adm-cs-kcard__top">
                <span class="nv-adm-cs-kcard__lbl">Avg Opt-In Rate</span>
                <span class="nv-adm-cs-kcard__ico cs-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></span>
            </div>
            <strong class="nv-adm-cs-kcard__val"><?= $csAvgRate ?>%</strong>
            <span class="nv-adm-cs-kcard__sub">Across all 4 policy scopes</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Consent and Privacy Policy matrix">
        <div class="nv-chead">
            <div>
                <h2>Consent &amp; Privacy Policy matrix</h2>
                <small>Active legal bases, policy versions, and verified opt-in coverage across NESVRA surfaces</small>
            </div>
            <span class="nv-pill is-good"><?= $csTotal ?> active versions</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Policy scope</th>
                        <th>Active version</th>
                        <th>Legal basis</th>
                        <th>Opt-in rate</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($csMatrix as $row):
                        $rate = (int) $row['rate'];
                        $barCls = $rate >= 85 ? 'is-good' : ($rate >= 60 ? '' : 'is-warn');
                        $pillCls = $row['status'] === 'Enforced' ? 'is-good' : 'is-info';
                    ?>
                        <tr>
                            <td data-label="Policy scope">
                                <b style="color:var(--nv-ink)"><?= $csE($row['policy']) ?></b>
                                <div style="font-size:12px;color:var(--nv-muted);margin-top:2px"><?= $csE($row['desc']) ?></div>
                            </td>
                            <td data-label="Active version"><span class="nv-pill nv-mono" style="background:var(--nv-card-2);border:1px solid var(--nv-line-2)"><?= $csE($row['version']) ?></span></td>
                            <td data-label="Legal basis"><?= $csE($row['basis']) ?></td>
                            <td data-label="Opt-in rate">
                                <div class="nv-adm-cs-score">
                                    <div class="nv-adm-cs-bar <?= $barCls ?>"><span style="width:<?= $rate ?>%"></span></div>
                                    <span class="nv-mono" style="font-size:12px;font-weight:700;min-width:38px;text-align:right"><?= $rate ?>%</span>
                                </div>
                            </td>
                            <td data-label="Status"><span class="nv-pill <?= $pillCls ?>"><?= $csE($row['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
