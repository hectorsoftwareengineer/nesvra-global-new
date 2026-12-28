<?php

declare(strict_types=1);
/**
 * Admin Quarterly Access Reviews (app/admin/pages/access-review.php)
 * Dedicated single-function view for periodic staff MFA & least-privilege attestation.
 */

$arE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$arProfile = nv_adm_get_profile();
$arCan = !empty($arProfile['permissions']['can_manage_staff']);
$arStaff = array_values(nv_adm_get_staff());

$arTotal = count($arStaff);
$arMfa = 0;
foreach ($arStaff as $s) {
    if (strcasecmp((string) ($s['mfa'] ?? ''), 'Enforced') === 0) {
        $arMfa++;
    }
}
?>
<style>
.nv-adm-ar { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-ar-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-ar-rbac { background: rgba(245, 189, 92, 0.12); color: #f5bd5c; border-color: rgba(245, 189, 92, 0.32); }
.nv-adm-ar button[disabled] { opacity: 0.45; cursor: not-allowed; }
.nv-adm-ar .nv-table th:first-child, .nv-adm-ar .nv-table td:first-child { padding-left: 20px; }
.nv-adm-ar .nv-table th:last-child, .nv-adm-ar .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
</style>

<div class="nv-adm-ar">
    <?php if (!$arCan): ?>
        <div class="nv-adm-ar-rbac">Read-only view for <strong><?= $arE($arProfile['role_label'] ?? 'Read only') ?></strong>. Signing quarterly access attestations requires Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-card">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div>
                <h2 style="margin:0 0 6px;font-size:16px">Q4 2026 Quarterly Access Review</h2>
                <p style="margin:0;font-size:13px;color:var(--nv-muted)"><?= $arE($arMfa) ?> of <?= $arE($arTotal) ?> active staff administrators have enforced MFA and verified role assignments.</p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="st-attest-btn" style="height:36px;padding:0 16px"<?= !$arCan ? ' disabled' : '' ?>>Attest access review</button>
        </div>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Accounts in review scope</h2>
                <small>Verify role scope and mandatory 2FA enrollment prior to signing attestation</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Staff ID / Name</th>
                        <th>Assigned role</th>
                        <th>MFA status</th>
                        <th>Last seen</th>
                        <th>Account status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($arStaff)): ?>
                        <tr><td colspan="5" style="padding:32px 20px;text-align:center;color:var(--nv-muted);font-size:13px">No staff accounts found in review scope.</td></tr>
                    <?php else: ?>
                        <?php foreach ($arStaff as $s):
                            $mfaOk = strcasecmp((string) ($s['mfa'] ?? ''), 'Enforced') === 0;
                        ?>
                            <tr>
                                <td data-label="Staff ID / Name"><b class="nv-mono"><?= $arE($s['id'] ?? '') ?></b><div style="font-size:12px;color:var(--nv-muted)"><?= $arE($s['name'] ?? '') ?> &middot; <?= $arE($s['email'] ?? '') ?></div></td>
                                <td data-label="Assigned role"><span class="nv-pill is-info"><?= $arE($s['role'] ?? '') ?></span></td>
                                <td data-label="MFA status"><span class="nv-pill <?= $mfaOk ? 'is-good' : 'is-warn' ?>"><?= $arE($s['mfa'] ?? '') ?></span></td>
                                <td data-label="Last seen"><?= $arE($s['last_seen'] ?? '-') ?></td>
                                <td data-label="Account status"><span class="nv-pill is-good"><?= $arE($s['status'] ?? '') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
(() => {
    document.getElementById('st-attest-btn')?.addEventListener('click', () => {
        window.nvAdminUi.openAuditReasonModal({
            title: 'Attest Q4 2026 Access Review',
            desc: 'Certifies all internal administrator permissions are least-privilege and MFA-enforced.',
            confirmLabel: 'Sign attestation',
            onConfirm: async () => { window.nvAdminUi.toast('Q4 2026 Access Review attested and logged.'); return true; },
        });
    });
})();
</script>
