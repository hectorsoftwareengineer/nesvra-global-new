<?php

declare(strict_types=1);
/**
 * Admin 7-Role RBAC Permission Matrix (app/admin/pages/roles.php)
 * Dedicated single-function view for least-privilege role capabilities.
 */

$rlE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$rlProfile = nv_adm_get_profile();
$rlActiveKey = (string) ($rlProfile['role_key'] ?? '');

$rlRoles = [
    'super_admin' => ['label' => 'Super administrator', 'can_manage_users' => true,  'can_approve_kyc' => true,  'can_manage_finance' => true,  'can_manage_providers' => true,  'can_toggle_modules' => true,  'can_manage_cms' => true,  'can_manage_risk' => true,  'can_manage_staff' => true],
    'finance'     => ['label' => 'Finance manager',     'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_finance' => true,  'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
    'operations'  => ['label' => 'Operations agent',    'can_manage_users' => true,  'can_approve_kyc' => false, 'can_manage_finance' => false, 'can_manage_providers' => true,  'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
    'support'     => ['label' => 'Support agent',       'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
    'compliance'  => ['label' => 'Compliance officer',  'can_manage_users' => true,  'can_approve_kyc' => true,  'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_risk' => true,  'can_manage_staff' => false],
    'content'     => ['label' => 'Content editor',      'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => true,  'can_manage_risk' => false, 'can_manage_staff' => false],
    'read_only'   => ['label' => 'Read only',           'can_manage_users' => false, 'can_approve_kyc' => false, 'can_manage_finance' => false, 'can_manage_providers' => false, 'can_toggle_modules' => false, 'can_manage_cms' => false, 'can_manage_risk' => false, 'can_manage_staff' => false],
];

$rlPermCols = [
    'can_manage_users'     => 'Users',
    'can_approve_kyc'      => 'KYC',
    'can_manage_finance'   => 'Finance',
    'can_manage_providers' => 'Providers',
    'can_toggle_modules'   => 'Modules',
    'can_manage_cms'       => 'CMS',
    'can_manage_risk'      => 'Risk',
    'can_manage_staff'     => 'Staff',
];
?>
<style>
.nv-adm-rl { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-rl .nv-table th:first-child, .nv-adm-rl .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rl .nv-table th:last-child, .nv-adm-rl .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rl tr.is-current-role td { background: rgba(43, 91, 255, 0.05); }
html[data-theme="dark"] .nv-adm-rl tr.is-current-role td { background: rgba(96, 165, 250, 0.08); }
</style>

<div class="nv-adm-rl">
    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>7-role RBAC permission matrix</h2>
                <small>Least-privilege enforcement across all platform controls</small>
            </div>
            <span class="nv-pill is-info">Active role: <?= $rlE($rlProfile['role_label'] ?? 'Read only') ?></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <?php foreach ($rlPermCols as $pl): ?>
                            <th style="text-align:center"><?= $rlE($pl) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rlRoles as $rk => $rv):
                        $isCur = ($rk === $rlActiveKey);
                    ?>
                        <tr class="<?= $isCur ? 'is-current-role' : '' ?>">
                            <td data-label="Role">
                                <b><?= $rlE($rv['label']) ?></b>
                                <?php if ($isCur): ?>
                                    <span class="nv-pill is-good" style="margin-left:6px;height:20px;padding:0 7px;font-size:10.5px">Current</span>
                                <?php endif; ?>
                            </td>
                            <?php foreach ($rlPermCols as $pk => $pl):
                                $on = !empty($rv[$pk]);
                            ?>
                                <td style="text-align:center" data-label="<?= $rlE($pl) ?>">
                                    <span class="nv-pill <?= $on ? 'is-good' : 'is-info' ?>"><?= $on ? 'Allow' : '-' ?></span>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
