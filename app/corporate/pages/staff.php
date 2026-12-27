<?php

declare(strict_types=1);
/**
 * Corporate Dashboard Access (app/corporate/pages/staff.php)
 * 4 live tabs: Team directory | Roles & permissions | Approver setup | Activity log
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = match ($requestedSlug ?? '') {
        'roles'          => 'roles',
        'approvers'      => 'approvers',
        'staff-activity' => 'activity',
        default          => 'directory',
    };
}
if ($rawTab === 'staff-activity') $rawTab = 'activity';
$activeTab = in_array($rawTab, ['directory', 'roles', 'approvers', 'activity'], true) ? $rawTab : 'directory';

$curRate     = (float) ($nvCurMeta['rate'] ?? 1);
$curSym      = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec      = (int) ($nvCurMeta['decimals'] ?? 2);
$ownerName   = (string) ($nvCorpProfile['owner_name'] ?? 'Adaobi Nnaji');
$initSingle  = (float) ($nvCorpProfile['single_approval_usd'] ?? 500.00);
$initDual    = (float) ($nvCorpProfile['dual_approval_usd'] ?? 5000.00);
$initAp1     = (string) ($nvCorpProfile['approver_1'] ?? '');
$initAp2     = (string) ($nvCorpProfile['approver_2'] ?? '');

// Merge departments from $nvCorpDepartments and any existing staff departments (e.g. Finance)
$deptSet = [];
foreach ($nvCorpDepartments as $d) {
    $n = trim((string) ($d['name'] ?? ''));
    if ($n !== '') $deptSet[$n] = true;
}
foreach ($nvCorpStaff as $s) {
    $n = trim((string) ($s['dept'] ?? ''));
    if ($n !== '') $deptSet[$n] = true;
}
$deptOptions = array_keys($deptSet);
sort($deptOptions);

$totalMembers   = count($nvCorpStaff);
$activeMembers  = count(array_filter($nvCorpStaff, static fn($m) => $m['status'] === 'Active'));
$invitedMembers = count(array_filter($nvCorpStaff, static fn($m) => $m['status'] === 'Invited'));
$twofaMembers   = count(array_filter($nvCorpStaff, static fn($m) => !empty($m['twofa'])));
$twofaPct       = $totalMembers > 0 ? round(($twofaMembers / $totalMembers) * 100) : 0;
?>
<style>
.nv-cstf-user { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-cstf-av { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-size: 12px; font-weight: 700; flex: 0 0 auto; border: 1px solid rgba(0, 0, 0, 0.06); }
.nv-cstf-av--0 { background: rgba(10, 143, 94, 0.14); color: #0A8F5E; }
.nv-cstf-av--1 { background: rgba(37, 99, 235, 0.14); color: #2563EB; }
.nv-cstf-av--2 { background: rgba(124, 58, 237, 0.14); color: #7C3AED; }
.nv-cstf-av--3 { background: rgba(217, 119, 6, 0.14); color: #B45309; }
.nv-cstf-av--4 { background: rgba(220, 38, 38, 0.12); color: #DC2626; }
.nv-cstf-filters { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cstf-sel { height: 38px; padding: 0 30px 0 12px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card); color: var(--nv-ink); font: 500 12.5px/1 var(--nv-font); cursor: pointer; }
.nv-cstf-sel:focus { outline: none; border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }
.nv-cstf-err { display: block; font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 4px; }
.nv-cstf-err[hidden] { display: none !important; }
.nv-cstf-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }

/* Roles summary grid & permissions matrix */
.nv-cstf-rgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: var(--nv-gap); }
@media (max-width: 1120px) { .nv-cstf-rgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-cstf-rgrid { grid-template-columns: minmax(0, 1fr); } }
.nv-cstf-rcard { display: flex; flex-direction: column; gap: 8px; }
.nv-cstf-rcard__top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
.nv-cstf-rcard__name { margin: 0; font-size: 15px; font-weight: 700; color: var(--nv-ink); }
.nv-cstf-rcard__cnt { font-size: 24px; font-weight: 800; color: var(--nv-ink); line-height: 1.1; }
.nv-cstf-rcard__desc { font-size: 12.5px; color: var(--nv-muted); line-height: 1.45; margin: 0; flex: 1; }
.nv-cstf-matrix th.is-center, .nv-cstf-matrix td.is-center { text-align: center; }
.nv-cstf-grp td { background: var(--nv-card-2) !important; font-size: 11px !important; font-weight: 700 !important; letter-spacing: 0.06em; text-transform: uppercase; color: var(--nv-muted) !important; padding: 9px 16px !important; }
.nv-cstf-mark { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 999px; font-size: 12px; font-weight: 700; }
.nv-cstf-mark.is-yes { background: rgba(10, 143, 94, 0.14); color: #0A8F5E; }
.nv-cstf-mark.is-no  { background: var(--nv-card-2); color: var(--nv-muted); border: 1px solid var(--nv-line); }
.nv-cstf-mark.is-lim { width: auto; padding: 0 8px; background: rgba(37, 99, 235, 0.12); color: #2563EB; font-size: 11px; }

/* Approver flow preview */
.nv-cstf-equiv { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: var(--nv-muted); margin-top: 5px; }
.nv-cstf-equiv strong { color: var(--nv-ink); font-weight: 700; }
.nv-cstf-flow { display: grid; grid-template-columns: 1fr auto 1fr auto 1fr; gap: 10px; align-items: stretch; margin-top: 16px; }
@media (max-width: 860px) {
    .nv-cstf-flow { grid-template-columns: minmax(0, 1fr); }
    .nv-cstf-arrow { transform: rotate(90deg); justify-self: center; }
}
.nv-cstf-step { padding: 14px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-card-2); display: flex; flex-direction: column; gap: 4px; }
.nv-cstf-step__tag { font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--nv-muted); }
.nv-cstf-step__range { font-size: 15px; font-weight: 800; color: var(--nv-ink); }
.nv-cstf-step__rule { font-size: 12.5px; font-weight: 600; color: var(--nv-accent); }
.nv-cstf-step__who { font-size: 12px; color: var(--nv-muted); line-height: 1.4; }
.nv-cstf-arrow { display: grid; place-items: center; color: var(--nv-muted); font-size: 18px; }

/* Manage member modal header & danger actions */
.nv-cstf-mhead { display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 14px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin: 8px 0 14px; }
.nv-cstf-mhead__info { min-width: 0; flex: 1; }
.nv-cstf-mhead__name { font-size: 15px; font-weight: 700; color: var(--nv-ink); }
.nv-cstf-mhead__email { font-size: 12.5px; color: var(--nv-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.nv-cstf-macts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 12px 0; border-top: 1px solid var(--nv-line); border-bottom: 1px solid var(--nv-line); margin: 4px 0 12px; }
.nv-cstf-btn-danger { color: #DC2626 !important; border-color: rgba(220, 38, 38, 0.3) !important; }
.nv-cstf-btn-danger:hover { background: rgba(220, 38, 38, 0.08) !important; border-color: #DC2626 !important; }
.nv-cstf-rm-confirm { padding: 11px 12px; border-radius: 12px; background: rgba(220, 38, 38, 0.07); border: 1px solid rgba(220, 38, 38, 0.25); display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: #B91C1C; margin-bottom: 12px; }
.nv-cstf-rm-confirm[hidden] { display: none !important; }
.nv-cstf-foot { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--nv-line); }

/* Subtle helper banner linking to Employees */
.nv-cstf-banner { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 13px 18px; border-radius: 14px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-cstf-banner__lead { display: flex; align-items: flex-start; gap: 11px; min-width: 0; flex: 1 1 320px; }
.nv-cstf-banner__ico { width: 32px; height: 32px; border-radius: 9px; display: grid; place-items: center; flex: 0 0 auto; background: var(--nv-accent-soft); color: var(--nv-accent); }
.nv-cstf-banner__text { margin: 0; font-size: 13px; line-height: 1.5; color: var(--nv-muted); }
.nv-cstf-banner__text strong { color: var(--nv-ink); font-weight: 700; }
.nv-cstf-banner__link { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card-2); color: var(--nv-ink); font: 600 12.5px/1 var(--nv-font); text-decoration: none; white-space: nowrap; transition: border-color .15s ease, color .15s ease, background .15s ease; }
.nv-cstf-banner__link:hover { border-color: var(--nv-accent); color: var(--nv-accent); background: var(--nv-accent-soft); }
</style>

<div class="nv-ov" id="nv-cstf-page">
    <div class="nv-cstf-banner" role="note">
        <div class="nv-cstf-banner__lead">
            <span class="nv-cstf-banner__ico" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            </span>
            <p class="nv-cstf-banner__text">
                <strong>Dashboard access</strong> manages team members who sign in to NESVRA. To manage company employees who receive rewards and allowances, open <a href="index.php?page=employees" style="color:var(--nv-accent);font-weight:700;text-decoration:none">Employees &rarr;</a>
            </p>
        </div>
        <a class="nv-cstf-banner__link" href="index.php?page=employees">Open Employees &rarr;</a>
    </div>

    <section class="nv-tstats" aria-label="Staff summary metrics">
        <article class="nv-tstat">
            <span class="nv-tstat__ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="nv-tstat__label">Total members</span>
            <span class="nv-tstat__v" id="nv-cstf-kpi-total"><?= (int) $totalMembers ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            <span class="nv-tstat__label">Active</span>
            <span class="nv-tstat__v" id="nv-cstf-kpi-active"><?= (int) $activeMembers ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
            <span class="nv-tstat__label">Pending invites</span>
            <span class="nv-tstat__v" id="nv-cstf-kpi-invited"><?= (int) $invitedMembers ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-violet"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            <span class="nv-tstat__label">2FA enabled</span>
            <span class="nv-tstat__v" id="nv-cstf-kpi-2fa"><?= (int) $twofaMembers ?> (<?= (int) $twofaPct ?>%)</span>
        </article>
    </section>

    <nav class="nv-tabs" role="tablist" aria-label="Dashboard access navigation">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'directory' ? ' is-active' : '' ?>" data-cstf-tab="directory" role="tab" aria-selected="<?= $activeTab === 'directory' ? 'true' : 'false' ?>">
            Team directory <span class="nv-tabs__badge" id="nv-cstf-dir-cnt"><?= (int) $totalMembers ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'roles' ? ' is-active' : '' ?>" data-cstf-tab="roles" role="tab" aria-selected="<?= $activeTab === 'roles' ? 'true' : 'false' ?>">
            Roles &amp; permissions
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'approvers' ? ' is-active' : '' ?>" data-cstf-tab="approvers" role="tab" aria-selected="<?= $activeTab === 'approvers' ? 'true' : 'false' ?>">
            Approver setup
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'activity' ? ' is-active' : '' ?>" data-cstf-tab="activity" role="tab" aria-selected="<?= $activeTab === 'activity' ? 'true' : 'false' ?>">
            Activity log <span class="nv-tabs__badge" id="nv-cstf-act-cnt"><?= count($nvCorpActivity) ?></span>
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Directory -->
    <div data-cstf-panel="directory"<?= $activeTab === 'directory' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Staff directory</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Manage team members, department assignments, roles, and two-factor authentication posture.</p>
                </div>
                <div class="nv-tablehead__right">
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cstf-open-inv" style="height:38px;padding:0 16px;font-size:12.5px">+ Invite staff</button>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:0 22px 14px">
                <label class="nv-tablehead__search" aria-label="Search staff directory" style="min-width:220px;flex:1 1 220px;max-width:340px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-cstf-q" placeholder="Search name, email, dept, ID...">
                </label>
                <div class="nv-cstf-filters">
                    <select class="nv-cstf-sel" id="nv-cstf-f-dept" aria-label="Filter by department">
                        <option value="All">All departments</option>
                        <?php foreach ($deptOptions as $dn): ?>
                        <option value="<?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select class="nv-cstf-sel" id="nv-cstf-f-role" aria-label="Filter by role">
                        <option value="All">All roles</option>
                        <option value="Corporate admin">Corporate admin</option>
                        <option value="Approver">Approver</option>
                        <option value="Requester">Requester</option>
                        <option value="Finance viewer">Finance viewer</option>
                    </select>
                    <select class="nv-cstf-sel" id="nv-cstf-f-status" aria-label="Filter by status">
                        <option value="All">All statuses</option>
                        <option value="Active">Active</option>
                        <option value="Invited">Invited</option>
                        <option value="Suspended">Suspended</option>
                    </select>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cstf-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>2FA</th>
                            <th>Status</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cstf-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cstf-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No staff members found</b>
                <p>Adjust your search query or filters to view matching team members.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cstf-reset" style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>

    <!-- Tab 2: Roles & Permissions -->
    <div data-cstf-panel="roles"<?= $activeTab === 'roles' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <div class="nv-cstf-rgrid" id="nv-cstf-role-cards"></div>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Roles &amp; permissions matrix</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Capability boundaries enforced across budgets, bulk orders, wallet funding, staff, and security logs.</p>
                    </div>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-cstf-matrix">
                        <thead>
                            <tr>
                                <th>Capability</th>
                                <th class="is-center">Corporate admin</th>
                                <th class="is-center">Approver</th>
                                <th class="is-center">Requester</th>
                                <th class="is-center">Finance viewer</th>
                            </tr>
                        </thead>
                        <tbody id="nv-cstf-matrix-body"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    <!-- Tab 3: Approvers -->
    <div data-cstf-panel="approvers"<?= $activeTab === 'approvers' ? '' : ' hidden' ?>>
        <form id="nv-cstf-appr-form" novalidate style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <section class="nv-card">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Approver routing &amp; thresholds</h2>
                        <p class="nv-muted" style="margin:3px 0 0;font-size:13px">Assign authorised signatories for single and dual approval tiers and tune spend thresholds in USD.</p>
                    </div>
                    <span class="nv-pill is-info" id="nv-cstf-appr-badge">Dual approval active</span>
                </div>

                <div class="nv-fgrid-2">
                    <div class="nv-field">
                        <label class="nv-label" for="nv-cstf-ap1">1st Approver (Primary signatory) <span style="color:#DC2626">*</span></label>
                        <select class="nv-select" id="nv-cstf-ap1" required></select>
                        <div class="nv-muted" id="nv-cstf-ap1-meta" style="font-size:11.5px;margin-top:4px">-</div>
                        <span class="nv-cstf-err" id="nv-cstf-ape-ap1" hidden></span>
                    </div>
                    <div class="nv-field">
                        <label class="nv-label" for="nv-cstf-ap2">2nd Approver (Dual-approval co-signatory) <span style="color:#DC2626">*</span></label>
                        <select class="nv-select" id="nv-cstf-ap2" required></select>
                        <div class="nv-muted" id="nv-cstf-ap2-meta" style="font-size:11.5px;margin-top:4px">-</div>
                        <span class="nv-cstf-err" id="nv-cstf-ape-ap2" hidden></span>
                    </div>
                    <div class="nv-field">
                        <label class="nv-label" for="nv-cstf-th1">Single approval threshold (USD) <span style="color:#DC2626">*</span></label>
                        <input class="nv-input" type="number" id="nv-cstf-th1" min="0" step="10" value="<?= number_format($initSingle, 2, '.', '') ?>" required>
                        <div class="nv-cstf-equiv">Local equivalent: <strong id="nv-cstf-th1-eq"><?= nv_fmt_local($initSingle) ?></strong></div>
                        <span class="nv-cstf-err" id="nv-cstf-ape-th1" hidden></span>
                    </div>
                    <div class="nv-field">
                        <label class="nv-label" for="nv-cstf-th2">Dual approval threshold (USD) <span style="color:#DC2626">*</span></label>
                        <input class="nv-input" type="number" id="nv-cstf-th2" min="1" step="10" value="<?= number_format($initDual, 2, '.', '') ?>" required>
                        <div class="nv-cstf-equiv">Local equivalent: <strong id="nv-cstf-th2-eq"><?= nv_fmt_local($initDual) ?></strong></div>
                        <span class="nv-cstf-err" id="nv-cstf-ape-th2" hidden></span>
                    </div>
                </div>

                <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--nv-line)">
                    <div style="font-size:12px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:var(--nv-muted)">Live approval flow preview</div>
                    <div class="nv-cstf-flow" aria-live="polite">
                        <div class="nv-cstf-step">
                            <span class="nv-cstf-step__tag">Step 1</span>
                            <span class="nv-cstf-step__range" id="nv-cstf-fl-r1">Under <?= nv_fmt_local($initSingle) ?></span>
                            <span class="nv-cstf-step__rule">Auto-approved</span>
                            <span class="nv-cstf-step__who">Dispatched immediately if department budget allows.</span>
                        </div>
                        <div class="nv-cstf-arrow" aria-hidden="true">&rarr;</div>
                        <div class="nv-cstf-step">
                            <span class="nv-cstf-step__tag">Step 2</span>
                            <span class="nv-cstf-step__range" id="nv-cstf-fl-r2"><?= nv_fmt_local($initSingle) ?> to <?= nv_fmt_local($initDual) ?></span>
                            <span class="nv-cstf-step__rule">1st Approver</span>
                            <span class="nv-cstf-step__who" id="nv-cstf-fl-w1">Sign-off required from primary approver.</span>
                        </div>
                        <div class="nv-cstf-arrow" aria-hidden="true">&rarr;</div>
                        <div class="nv-cstf-step">
                            <span class="nv-cstf-step__tag">Step 3</span>
                            <span class="nv-cstf-step__range" id="nv-cstf-fl-r3">Above <?= nv_fmt_local($initDual) ?></span>
                            <span class="nv-cstf-step__rule">1st + 2nd Approver</span>
                            <span class="nv-cstf-step__who" id="nv-cstf-fl-w2">Dual sign-off from both selected signatories.</span>
                        </div>
                    </div>
                </div>

                <div class="nv-cstf-foot">
                    <span class="nv-muted" id="nv-cstf-appr-saved" style="font-size:12px">Changes are recorded in the Staff Activity log.</span>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="nv-btn-ghost" id="nv-cstf-appr-reset">Reset</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save approver rules</button>
                    </div>
                </div>
            </section>
        </form>
    </div>

    <!-- Tab 4: Activity -->
    <div data-cstf-panel="activity"<?= $activeTab === 'activity' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Staff activity log</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Live audit trail of invitations, role changes, suspensions, approver rule edits, and order actions.</p>
                </div>
                <div class="nv-tablehead__right">
                    <label class="nv-tablehead__search" aria-label="Search activity log">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-cstf-act-q" placeholder="Search actor, action, IP...">
                    </label>
                    <select class="nv-cstf-sel" id="nv-cstf-act-status" aria-label="Filter activity status">
                        <option value="All">All statuses</option>
                        <option value="Completed">Completed</option>
                        <option value="Pending">Pending</option>
                        <option value="Blocked">Blocked</option>
                    </select>
                    <button type="button" class="nv-btn-ghost" id="nv-cstf-act-csv" style="height:38px;padding:0 14px">Export CSV</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cstf-act-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Timestamp</th>
                            <th>Actor</th>
                            <th>Action</th>
                            <th>IP address</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cstf-act-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cstf-act-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No activity entries found</b>
                <p>No audit log record matches your search or status filter.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cstf-act-reset" style="margin-top:8px">Reset filters</button>
            </div>
        </section>
    </div>
</div>

<!-- Invite Staff Modal -->
<div class="nv-modal" id="nv-cstf-inv-modal" hidden>
    <div class="nv-modal__backdrop" data-cstf-close="inv"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cstf-inv-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cstf-close="inv">&times;</button>
        <span class="nv-modal__cat">INVITE MEMBER</span>
        <h3 class="nv-modal__title" id="nv-cstf-inv-title" style="margin:6px 0 14px">Invite staff member</h3>

        <form id="nv-cstf-inv-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-field">
                <label class="nv-label" for="nv-cstf-i-name">Full name <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="text" id="nv-cstf-i-name" placeholder="e.g. Zainab Yusuf" required>
                <span class="nv-cstf-err" id="nv-cstf-ie-name" hidden></span>
            </div>
            <div class="nv-field">
                <label class="nv-label" for="nv-cstf-i-email">Corporate email <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="email" id="nv-cstf-i-email" placeholder="name@northstar.example" required>
                <span class="nv-cstf-err" id="nv-cstf-ie-email" hidden></span>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cstf-i-role">Role <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cstf-i-role" required>
                        <option value="Requester">Requester</option>
                        <option value="Approver">Approver</option>
                        <option value="Finance viewer">Finance viewer</option>
                        <option value="Corporate admin">Corporate admin</option>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cstf-i-dept">Department <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cstf-i-dept" required>
                        <?php foreach ($deptOptions as $dn): ?>
                        <option value="<?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="nv-field">
                <label class="nv-label" for="nv-cstf-i-note">Invitation note (optional)</label>
                <textarea class="nv-textarea" id="nv-cstf-i-note" rows="2" placeholder="Welcome message or onboarding context included in the invite email..."></textarea>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-cstf-close="inv" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Send invitation</button>
            </div>
        </form>
    </div>
</div>

<!-- Manage Member Modal -->
<div class="nv-modal" id="nv-cstf-edit-modal" hidden>
    <div class="nv-modal__backdrop" data-cstf-close="edit"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cstf-edit-title" style="max-width:520px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cstf-close="edit">&times;</button>
        <span class="nv-modal__cat" id="nv-cstf-em-id">USR-101</span>
        <h3 class="nv-modal__title" id="nv-cstf-edit-title" style="margin:6px 0 0">Manage member</h3>

        <div class="nv-cstf-mhead">
            <span class="nv-cstf-av nv-cstf-av--0" id="nv-cstf-em-av">AN</span>
            <div class="nv-cstf-mhead__info">
                <div class="nv-cstf-mhead__name" id="nv-cstf-em-name">Name</div>
                <div class="nv-cstf-mhead__email" id="nv-cstf-em-email">email@example.com</div>
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:5px">
                <span class="nv-pill is-good" id="nv-cstf-em-status">Active</span>
                <span class="nv-muted" id="nv-cstf-em-2fa" style="font-size:11px">2FA enabled</span>
            </div>
        </div>

        <form id="nv-cstf-edit-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cstf-e-role">Role</label>
                    <select class="nv-select" id="nv-cstf-e-role">
                        <option value="Corporate admin">Corporate admin</option>
                        <option value="Approver">Approver</option>
                        <option value="Requester">Requester</option>
                        <option value="Finance viewer">Finance viewer</option>
                    </select>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cstf-e-dept">Department</label>
                    <select class="nv-select" id="nv-cstf-e-dept">
                        <?php foreach ($deptOptions as $dn): ?>
                        <option value="<?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($dn, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="nv-cstf-macts">
                <button type="button" class="nv-btn-ghost" id="nv-cstf-em-resend" hidden>Resend invite</button>
                <button type="button" class="nv-btn-ghost" id="nv-cstf-em-toggle">Suspend member</button>
                <button type="button" class="nv-btn-ghost nv-cstf-btn-danger" id="nv-cstf-em-rm-open" style="margin-left:auto">Remove member</button>
            </div>

            <div class="nv-cstf-rm-confirm" id="nv-cstf-rm-box" hidden>
                <span>Remove this member permanently from the workspace?</span>
                <div style="display:flex;gap:6px">
                    <button type="button" class="nv-btn-ghost" id="nv-cstf-rm-cancel" style="height:30px;padding:0 10px;font-size:12px">Keep</button>
                    <button type="button" class="nv-btn-ghost nv-cstf-btn-danger" id="nv-cstf-rm-yes" style="height:30px;padding:0 10px;font-size:12px">Confirm remove</button>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" class="nv-btn-ghost" data-cstf-close="edit" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save changes</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate      = <?= json_encode($curRate) ?>;
    const curSym       = <?= json_encode($curSym) ?>;
    const curDec       = <?= json_encode($curDec) ?>;
    const ownerName    = <?= json_encode($ownerName) ?>;
    const seedStaff    = <?= json_encode($nvCorpStaff, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const seedAct      = <?= json_encode($nvCorpActivity, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const initTh1      = <?= json_encode($initSingle) ?>;
    const initTh2      = <?= json_encode($initDual) ?>;
    const initAp1      = <?= json_encode($initAp1) ?>;
    const initAp2      = <?= json_encode($initAp2) ?>;
    const roleMeta     = <?= json_encode($nvCorpRoleMeta, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const matrixGroups = <?= json_encode($nvCorpPermissionMatrix, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };
    const isValidEmail = (e) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
    const nowStamp = () => {
        const d = new Date();
        return `${d.toLocaleString(undefined, { month: 'short' })} ${d.getDate()}, ${d.toLocaleString(undefined, { hour: 'numeric', minute: '2-digit' })}`;
    };
    const initials = (name) => {
        const parts = String(name || '?').trim().split(/\s+/);
        return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
    };
    const avClass = (id) => {
        let sum = 0;
        for (const ch of String(id || '')) sum += ch.charCodeAt(0);
        return `nv-cstf-av nv-cstf-av--${sum % 5}`;
    };

    let staff       = seedStaff.map((m) => ({ ...m, twofa: !!m.twofa }));
    let activity    = seedAct.map((a) => ({ ...a }));
    let editId      = null;

    let savedRules = {
        ap1: initAp1,
        ap2: initAp2,
        th1: Number(initTh1),
        th2: Number(initTh2),
    };
    // Ensure initial approver ids exist in eligible list
    function ensureValidApprovers() {
        const elig = staff.filter((m) => (m.role === 'Corporate admin' || m.role === 'Approver') && m.status !== 'Suspended');
        if (!elig.some((m) => m.id === savedRules.ap1)) savedRules.ap1 = elig[0]?.id || '';
        if (!elig.some((m) => m.id === savedRules.ap2) || savedRules.ap2 === savedRules.ap1) {
            const alt = elig.find((m) => m.id !== savedRules.ap1);
            savedRules.ap2 = alt?.id || '';
        }
    }
    ensureValidApprovers();

    function pushActivity(action, status = 'Completed', actor = ownerName) {
        const maxN = activity.reduce((mx, a) => {
            const m = /^ACT-(\d+)$/.exec(a.id);
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 410);
        activity.unshift({
            id: `ACT-${maxN + 1}`,
            time: nowStamp(),
            actor,
            action,
            ip: '102.89.32.10',
            status,
        });
    }

    function countActiveAdmins(excludeId = null) {
        return staff.filter((m) => m.id !== excludeId && m.role === 'Corporate admin' && m.status === 'Active').length;
    }

    function rolePillClass(role) {
        if (role === 'Corporate admin') return 'nv-pill is-info';
        if (role === 'Approver') return 'nv-pill is-good';
        if (role === 'Requester') return 'nv-pill is-warn';
        return 'nv-pill nv-pill--plain';
    }
    function statusPillClass(st) {
        if (st === 'Active' || st === 'Completed') return 'nv-pill is-good';
        if (st === 'Invited' || st === 'Pending') return 'nv-pill is-info';
        return 'nv-pill is-bad';
    }

    // ---- Tabs ----
    const tabs   = Array.from(document.querySelectorAll('[data-cstf-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-cstf-panel]'));
    const line   = document.querySelector('#nv-cstf-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(key, pushUrl = true) {
        if (!['directory', 'roles', 'approvers', 'activity'].includes(key)) key = 'directory';
        tabs.forEach((t) => {
            const on = t.dataset.cstfTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.cstfPanel !== key; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'staff');
            url.searchParams.set('tab', key);
            url.searchParams.delete('dept');
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.cstfTab)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-cstf-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    function renderKpis() {
        const total   = staff.length;
        const active  = staff.filter((m) => m.status === 'Active').length;
        const invited = staff.filter((m) => m.status === 'Invited').length;
        const twofa   = staff.filter((m) => m.twofa).length;
        const pct     = total > 0 ? Math.round((twofa / total) * 100) : 0;

        document.getElementById('nv-cstf-kpi-total').textContent   = String(total);
        document.getElementById('nv-cstf-kpi-active').textContent  = String(active);
        document.getElementById('nv-cstf-kpi-invited').textContent = String(invited);
        document.getElementById('nv-cstf-kpi-2fa').textContent     = `${twofa} (${pct}%)`;
        document.getElementById('nv-cstf-dir-cnt').textContent     = String(total);
        document.getElementById('nv-cstf-act-cnt').textContent     = String(activity.length);

        const act = document.querySelector('#nv-cstf-page .nv-tabs__item.is-active');
        if (act) requestAnimationFrame(() => moveLine(act));
    }

    // ---- Directory ----
    function renderDirectory() {
        const q    = document.getElementById('nv-cstf-q').value.trim().toLowerCase();
        const dept = document.getElementById('nv-cstf-f-dept').value;
        const role = document.getElementById('nv-cstf-f-role').value;
        const st   = document.getElementById('nv-cstf-f-status').value;

        const rows = staff.filter((m) => {
            if (dept !== 'All' && m.dept !== dept) return false;
            if (role !== 'All' && m.role !== role) return false;
            if (st !== 'All' && m.status !== st) return false;
            if (q && !`${m.name} ${m.email} ${m.dept} ${m.role} ${m.id}`.toLowerCase().includes(q)) return false;
            return true;
        });

        const body  = document.getElementById('nv-cstf-tbody');
        const wrap  = document.getElementById('nv-cstf-wrap');
        const empty = document.getElementById('nv-cstf-empty');

        if (rows.length === 0) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;
        body.innerHTML = rows.map((m) => `<tr>
            <td data-label="Member">
                <div class="nv-cstf-user">
                    <span class="${avClass(m.id)}" aria-hidden="true">${esc(initials(m.name))}</span>
                    <div style="min-width:0">
                        <strong style="display:block;color:var(--nv-ink)">${esc(m.name)}</strong>
                        <span class="nv-muted" style="font-size:12px">${esc(m.email)}</span>
                    </div>
                </div>
            </td>
            <td data-label="Role"><span class="${rolePillClass(m.role)}">${esc(m.role)}</span></td>
            <td data-label="Department">${esc(m.dept)}</td>
            <td data-label="2FA"><span class="nv-pill ${m.twofa ? 'is-good' : 'is-warn'}">${m.twofa ? 'Enabled' : 'Not set'}</span></td>
            <td data-label="Status"><span class="${statusPillClass(m.status)}">${esc(m.status)}</span></td>
            <td data-label="Action" class="is-num"><button type="button" class="nv-btn-ghost" data-cstf-manage="${esc(m.id)}" style="height:32px;padding:0 12px;font-size:12px">Manage</button></td>
        </tr>`).join('');
    }

    ['nv-cstf-q', 'nv-cstf-f-dept', 'nv-cstf-f-role', 'nv-cstf-f-status'].forEach((id) => {
        const el = document.getElementById(id);
        el.addEventListener(id === 'nv-cstf-q' ? 'input' : 'change', renderDirectory);
    });
    document.getElementById('nv-cstf-reset').addEventListener('click', () => {
        document.getElementById('nv-cstf-q').value = '';
        document.getElementById('nv-cstf-f-dept').value = 'All';
        document.getElementById('nv-cstf-f-role').value = 'All';
        document.getElementById('nv-cstf-f-status').value = 'All';
        renderDirectory();
    });

    // ---- Roles Tab ----
    function renderRoles() {
        const cards = document.getElementById('nv-cstf-role-cards');
        cards.innerHTML = roleMeta.map((rm) => {
            const count = staff.filter((m) => m.role === rm.role).length;
            return `<article class="nv-card nv-cstf-rcard">
                <div class="nv-cstf-rcard__top">
                    <h3 class="nv-cstf-rcard__name">${esc(rm.role)}</h3>
                    <span class="${rolePillClass(rm.role)}">${count === 1 ? '1 member' : count + ' members'}</span>
                </div>
                <div class="nv-cstf-rcard__cnt">${count}</div>
                <p class="nv-cstf-rcard__desc">${esc(rm.desc)}</p>
                <button type="button" class="nv-btn-ghost" data-cstf-filter-role="${esc(rm.role)}" style="height:32px;font-size:12px;align-self:flex-start">View members</button>
            </article>`;
        }).join('');

        const cellHtml = (code) => {
            if (code === 'yes') return '<span class="nv-cstf-mark is-yes" aria-label="Allowed">&#10003;</span>';
            if (code === 'lim') return '<span class="nv-cstf-mark is-lim" aria-label="Scoped access">Scoped</span>';
            return '<span class="nv-cstf-mark is-no" aria-label="Not allowed">&minus;</span>';
        };
        const mBody = document.getElementById('nv-cstf-matrix-body');
        mBody.innerHTML = matrixGroups.map((g) => {
            const head = `<tr class="nv-cstf-grp"><td colspan="5">${esc(g.group)}</td></tr>`;
            const body = g.rows.map((r) => `<tr>
                <td>${esc(r[0])}</td>
                <td class="is-center">${cellHtml(r[1])}</td>
                <td class="is-center">${cellHtml(r[2])}</td>
                <td class="is-center">${cellHtml(r[3])}</td>
                <td class="is-center">${cellHtml(r[4])}</td>
            </tr>`).join('');
            return head + body;
        }).join('');
    }

    // ---- Approvers Tab ----
    const ap1Sel = document.getElementById('nv-cstf-ap1');
    const ap2Sel = document.getElementById('nv-cstf-ap2');
    const th1Inp = document.getElementById('nv-cstf-th1');
    const th2Inp = document.getElementById('nv-cstf-th2');

    function populateApproverDropdowns(keepSelection = true) {
        const cur1 = keepSelection ? (ap1Sel.value || savedRules.ap1) : savedRules.ap1;
        const cur2 = keepSelection ? (ap2Sel.value || savedRules.ap2) : savedRules.ap2;
        const elig = staff.filter((m) => (m.role === 'Corporate admin' || m.role === 'Approver') && m.status !== 'Suspended');

        const opts = elig.length
            ? elig.map((m) => `<option value="${esc(m.id)}">${esc(m.name)} (${esc(m.role)})</option>`).join('')
            : '<option value="">No eligible approvers</option>';

        ap1Sel.innerHTML = opts;
        ap2Sel.innerHTML = opts;

        if (elig.some((m) => m.id === cur1)) ap1Sel.value = cur1;
        else if (elig[0]) ap1Sel.value = elig[0].id;

        if (elig.some((m) => m.id === cur2)) ap2Sel.value = cur2;
        else if (elig.length > 1) ap2Sel.value = elig.find((m) => m.id !== ap1Sel.value)?.id || elig[0].id;
        else if (elig[0]) ap2Sel.value = elig[0].id;

        updateApproverPreview();
    }

    function updateApproverPreview() {
        const m1 = staff.find((m) => m.id === ap1Sel.value);
        const m2 = staff.find((m) => m.id === ap2Sel.value);
        const t1 = Math.max(0, Number(th1Inp.value || 0));
        const t2 = Math.max(0, Number(th2Inp.value || 0));

        document.getElementById('nv-cstf-ap1-meta').textContent = m1 ? `${m1.email} · ${m1.dept}` : 'Assign an eligible Corporate admin or Approver.';
        document.getElementById('nv-cstf-ap2-meta').textContent = m2 ? `${m2.email} · ${m2.dept}` : 'Assign a second distinct signatory.';
        document.getElementById('nv-cstf-th1-eq').textContent = fmtLocal(t1);
        document.getElementById('nv-cstf-th2-eq').textContent = fmtLocal(t2);

        document.getElementById('nv-cstf-fl-r1').textContent = `Under ${fmtLocal(t1)}`;
        document.getElementById('nv-cstf-fl-r2').textContent = `${fmtLocal(t1)} to ${fmtLocal(t2)}`;
        document.getElementById('nv-cstf-fl-r3').textContent = `Above ${fmtLocal(t2)}`;
        document.getElementById('nv-cstf-fl-w1').textContent = m1 ? `Requires sign-off from ${m1.name}.` : 'Assign 1st approver above.';
        document.getElementById('nv-cstf-fl-w2').textContent = (m1 && m2 && m1.id !== m2.id)
            ? `Dual sign-off by ${m1.name} and ${m2.name}.`
            : 'Select two distinct approvers for dual sign-off.';

        const badge = document.getElementById('nv-cstf-appr-badge');
        if (m1 && m2 && m1.id !== m2.id && t2 > t1) {
            badge.textContent = 'Dual approval active';
            badge.className = 'nv-pill is-good';
        } else {
            badge.textContent = 'Action required';
            badge.className = 'nv-pill is-warn';
        }
    }

    [ap1Sel, ap2Sel, th1Inp, th2Inp].forEach((el) => {
        el.addEventListener('input', updateApproverPreview);
        el.addEventListener('change', updateApproverPreview);
    });

    function clearApprErrs() {
        ['ap1', 'ap2', 'th1', 'th2'].forEach((k) => {
            document.getElementById(`nv-cstf-${k}`).classList.remove('nv-cstf-invalid');
            const e = document.getElementById(`nv-cstf-ape-${k}`);
            e.hidden = true;
            e.textContent = '';
        });
    }

    document.getElementById('nv-cstf-appr-reset').addEventListener('click', () => {
        clearApprErrs();
        th1Inp.value = Number(savedRules.th1).toFixed(2);
        th2Inp.value = Number(savedRules.th2).toFixed(2);
        populateApproverDropdowns(false);
        toast('Approver form reverted to last saved rules.');
    });

    document.getElementById('nv-cstf-appr-form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearApprErrs();
        const ap1 = ap1Sel.value;
        const ap2 = ap2Sel.value;
        const t1  = Number(th1Inp.value);
        const t2  = Number(th2Inp.value);

        let firstBad = null;
        const bad = (k, msg) => {
            const inp = document.getElementById(`nv-cstf-${k}`);
            const err = document.getElementById(`nv-cstf-ape-${k}`);
            inp.classList.add('nv-cstf-invalid');
            err.textContent = msg;
            err.hidden = false;
            if (!firstBad) firstBad = inp;
        };

        if (!ap1) bad('ap1', 'Select a primary approver.');
        if (!ap2) bad('ap2', 'Select a second approver.');
        else if (ap1 && ap1 === ap2) bad('ap2', '2nd approver must be a different person than the 1st approver.');
        if (!Number.isFinite(t1) || t1 < 0) bad('th1', 'Enter a non-negative USD threshold.');
        if (!Number.isFinite(t2) || t2 <= t1) bad('th2', 'Dual approval threshold must be greater than single threshold.');

        if (firstBad) {
            firstBad.focus();
            toast('Please resolve the highlighted approver rule errors.', 'bad');
            return;
        }

        savedRules = { ap1, ap2, th1: t1, th2: t2 };
        window.nvCorpApi?.dispatch('staff.save_approvers', {
            approver_1: ap1,
            approver_2: ap2,
            single_approval_usd: t1,
            dual_approval_usd: t2,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        const m1 = staff.find((m) => m.id === ap1);
        const m2 = staff.find((m) => m.id === ap2);
        pushActivity(`Updated approver rules: ${m1 ? m1.name : ap1} / ${m2 ? m2.name : ap2} (${fmtLocal(t1)} single, ${fmtLocal(t2)} dual)`);
        renderKpis();
        renderActivity();
        document.getElementById('nv-cstf-appr-saved').textContent = `Rules saved at ${nowStamp()}`;
        toast('Approver rules saved and logged to Activity.');
    });

    // ---- Activity Tab ----
    function getFilteredActivity() {
        const q  = document.getElementById('nv-cstf-act-q').value.trim().toLowerCase();
        const st = document.getElementById('nv-cstf-act-status').value;
        return activity.filter((a) => {
            if (st !== 'All' && a.status !== st) return false;
            if (q && !`${a.id} ${a.actor} ${a.action} ${a.ip} ${a.time}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }

    function renderActivity() {
        const rows  = getFilteredActivity();
        const tbody = document.getElementById('nv-cstf-act-tbody');
        const wrap  = document.getElementById('nv-cstf-act-wrap');
        const empty = document.getElementById('nv-cstf-act-empty');

        if (rows.length === 0) {
            tbody.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;
        tbody.innerHTML = rows.map((a) => `<tr>
            <td data-label="Timestamp"><span class="nv-muted">${esc(a.time)}</span><div style="font-family:var(--nv-mono);font-size:11px;color:var(--nv-muted)">${esc(a.id)}</div></td>
            <td data-label="Actor"><strong>${esc(a.actor)}</strong></td>
            <td data-label="Action">${esc(a.action)}</td>
            <td data-label="IP address"><code>${esc(a.ip)}</code></td>
            <td data-label="Status"><span class="${statusPillClass(a.status)}">${esc(a.status)}</span></td>
        </tr>`).join('');
    }

    document.getElementById('nv-cstf-act-q').addEventListener('input', renderActivity);
    document.getElementById('nv-cstf-act-status').addEventListener('change', renderActivity);
    document.getElementById('nv-cstf-act-reset').addEventListener('click', () => {
        document.getElementById('nv-cstf-act-q').value = '';
        document.getElementById('nv-cstf-act-status').value = 'All';
        renderActivity();
    });

    document.getElementById('nv-cstf-act-csv').addEventListener('click', () => {
        const rows = getFilteredActivity();
        if (rows.length === 0) {
            toast('No activity entries to export.', 'warn');
            return;
        }
        const csvEsc = (v) => `"${String(v ?? '').replace(/"/g, '""')}"`;
        const lines = [
            ['ID', 'Timestamp', 'Actor', 'Action', 'IP Address', 'Status'].join(','),
            ...rows.map((a) => [a.id, a.time, a.actor, a.action, a.ip, a.status].map(csvEsc).join(',')),
        ];
        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'northstar-staff-activity.csv';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        toast(`Exported ${rows.length} activity log rows to CSV.`);
    });

    // ---- Modals ----
    const invModal  = document.getElementById('nv-cstf-inv-modal');
    const editModal = document.getElementById('nv-cstf-edit-modal');
    const rmBox     = document.getElementById('nv-cstf-rm-box');

    document.querySelectorAll('[data-cstf-close]').forEach((el) => el.addEventListener('click', () => {
        const k = el.dataset.cstfClose;
        if (k === 'inv') invModal.hidden = true;
        if (k === 'edit') { editModal.hidden = true; editId = null; rmBox.hidden = true; }
    }));
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (!editModal.hidden) { editModal.hidden = true; editId = null; rmBox.hidden = true; }
        else if (!invModal.hidden) invModal.hidden = true;
    });

    // Invite Staff
    document.getElementById('nv-cstf-open-inv').addEventListener('click', () => {
        document.getElementById('nv-cstf-inv-form').reset();
        ['name', 'email'].forEach((k) => {
            document.getElementById(`nv-cstf-i-${k}`).classList.remove('nv-cstf-invalid');
            document.getElementById(`nv-cstf-ie-${k}`).hidden = true;
        });
        invModal.hidden = false;
        document.getElementById('nv-cstf-i-name').focus();
    });

    document.getElementById('nv-cstf-inv-form').addEventListener('submit', (e) => {
        e.preventDefault();
        ['name', 'email'].forEach((k) => {
            document.getElementById(`nv-cstf-i-${k}`).classList.remove('nv-cstf-invalid');
            document.getElementById(`nv-cstf-ie-${k}`).hidden = true;
        });
        const name  = document.getElementById('nv-cstf-i-name').value.trim();
        const email = document.getElementById('nv-cstf-i-email').value.trim().toLowerCase();
        const role  = document.getElementById('nv-cstf-i-role').value;
        const dept  = document.getElementById('nv-cstf-i-dept').value;

        let firstBad = null;
        const bad = (k, msg) => {
            const inp = document.getElementById(`nv-cstf-i-${k}`);
            const err = document.getElementById(`nv-cstf-ie-${k}`);
            inp.classList.add('nv-cstf-invalid');
            err.textContent = msg;
            err.hidden = false;
            if (!firstBad) firstBad = inp;
        };
        if (!name) bad('name', 'Full name is required.');
        if (!email || !isValidEmail(email)) bad('email', 'Enter a valid corporate email address.');
        else if (staff.some((m) => m.email.toLowerCase() === email)) bad('email', 'A staff member with this email already exists.');

        if (firstBad) {
            firstBad.focus();
            toast('Please review the highlighted invitation fields.', 'bad');
            return;
        }

        const maxN = staff.reduce((mx, m) => {
            const mt = /^USR-(\d+)$/.exec(m.id);
            return mt ? Math.max(mx, parseInt(mt[1], 10)) : mx;
        }, 106);
        const id = `USR-${maxN + 1}`;
        const note = document.getElementById('nv-cstf-i-note').value.trim();
        const newMember = { id, name, email, role, dept, twofa: false, status: 'Invited' };
        staff.unshift(newMember);
        window.nvCorpApi?.dispatch('staff.invite', { ...newMember, note }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });

        pushActivity(`Invited ${name} (${email}) as ${role} in ${dept}`, 'Pending');
        invModal.hidden = true;
        renderAll();
        toast(`Invitation sent to ${name}.`);
    });

    // Manage Member Modal
    function openEditModal(id) {
        const m = staff.find((x) => x.id === id);
        if (!m) return;
        editId = m.id;
        rmBox.hidden = true;

        document.getElementById('nv-cstf-em-id').textContent = m.id;
        const av = document.getElementById('nv-cstf-em-av');
        av.className = avClass(m.id);
        av.textContent = initials(m.name);
        document.getElementById('nv-cstf-em-name').textContent = m.name;
        document.getElementById('nv-cstf-em-email').textContent = m.email;
        const stEl = document.getElementById('nv-cstf-em-status');
        stEl.className = statusPillClass(m.status);
        stEl.textContent = m.status;
        document.getElementById('nv-cstf-em-2fa').textContent = m.twofa ? '2FA enabled' : '2FA not set';
        document.getElementById('nv-cstf-e-role').value = m.role;
        document.getElementById('nv-cstf-e-dept').value = m.dept;

        document.getElementById('nv-cstf-em-resend').hidden = m.status !== 'Invited';
        const tglBtn = document.getElementById('nv-cstf-em-toggle');
        if (m.status === 'Suspended') {
            tglBtn.textContent = 'Reactivate member';
            tglBtn.classList.remove('nv-cstf-btn-danger');
        } else {
            tglBtn.textContent = 'Suspend member';
            tglBtn.classList.add('nv-cstf-btn-danger');
        }
        editModal.hidden = false;
    }

    document.getElementById('nv-cstf-em-resend').addEventListener('click', () => {
        const m = staff.find((x) => x.id === editId);
        if (!m) return;
        window.nvCorpApi?.dispatch('staff.resend_invite', { id: m.id, email: m.email }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        pushActivity(`Resent workspace invitation to ${m.name} (${m.email})`, 'Pending');
        renderKpis();
        renderActivity();
        toast(`Invitation email resent to ${m.email}.`);
    });

    document.getElementById('nv-cstf-em-toggle').addEventListener('click', () => {
        const m = staff.find((x) => x.id === editId);
        if (!m) return;
        if (m.status === 'Suspended') {
            m.status = 'Active';
            window.nvCorpApi?.dispatch('staff.toggle_status', { id: m.id, status: m.status }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            pushActivity(`Reactivated staff account for ${m.name} (${m.id})`);
            toast(`${m.name} has been reactivated.`);
        } else {
            if (m.role === 'Corporate admin' && m.status === 'Active' && countActiveAdmins(m.id) === 0) {
                toast('Cannot suspend the last active Corporate admin. Promote another admin first.', 'bad');
                return;
            }
            m.status = 'Suspended';
            window.nvCorpApi?.dispatch('staff.toggle_status', { id: m.id, status: m.status }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            pushActivity(`Suspended staff account for ${m.name} (${m.id})`, 'Blocked');
            toast(`${m.name} has been suspended.`, 'warn');
        }
        ensureValidApprovers();
        renderAll();
        openEditModal(m.id);
    });

    document.getElementById('nv-cstf-em-rm-open').addEventListener('click', () => {
        const m = staff.find((x) => x.id === editId);
        if (!m) return;
        if (m.role === 'Corporate admin' && m.status === 'Active' && countActiveAdmins(m.id) === 0) {
            toast('Cannot remove the last active Corporate admin.', 'bad');
            return;
        }
        rmBox.hidden = false;
    });
    document.getElementById('nv-cstf-rm-cancel').addEventListener('click', () => { rmBox.hidden = true; });
    document.getElementById('nv-cstf-rm-yes').addEventListener('click', () => {
        const idx = staff.findIndex((x) => x.id === editId);
        if (idx === -1) return;
        const m = staff[idx];
        if (m.role === 'Corporate admin' && m.status === 'Active' && countActiveAdmins(m.id) === 0) {
            toast('Cannot remove the last active Corporate admin.', 'bad');
            rmBox.hidden = true;
            return;
        }
        staff.splice(idx, 1);
        window.nvCorpApi?.dispatch('staff.remove', { id: m.id, email: m.email }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        pushActivity(`Removed ${m.name} (${m.email}) from staff directory`, 'Completed');
        editModal.hidden = true;
        editId = null;
        rmBox.hidden = true;
        ensureValidApprovers();
        renderAll();
        toast(`${m.name} removed from directory.`);
    });

    document.getElementById('nv-cstf-edit-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const m = staff.find((x) => x.id === editId);
        if (!m) return;
        const newRole = document.getElementById('nv-cstf-e-role').value;
        const newDept = document.getElementById('nv-cstf-e-dept').value;

        if (m.role === 'Corporate admin' && newRole !== 'Corporate admin' && m.status === 'Active' && countActiveAdmins(m.id) === 0) {
            toast('Cannot demote the last active Corporate admin. Promote another member first.', 'bad');
            return;
        }

        const changes = [];
        if (m.role !== newRole) changes.push(`role ${m.role} -> ${newRole}`);
        if (m.dept !== newDept) changes.push(`department ${m.dept} -> ${newDept}`);
        m.role = newRole;
        m.dept = newDept;

        if (changes.length > 0) {
            window.nvCorpApi?.dispatch('staff.update', { id: m.id, role: m.role, dept: m.dept }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            pushActivity(`Updated ${m.name}: ${changes.join(', ')}`);
            toast(`${m.name} updated and logged to Activity.`);
        } else {
            toast(`No changes detected for ${m.name}.`, 'warn');
        }
        editModal.hidden = true;
        editId = null;
        ensureValidApprovers();
        renderAll();
    });

    // Global click delegation
    document.getElementById('nv-cstf-page').addEventListener('click', (e) => {
        const manBtn = e.target.closest('[data-cstf-manage]');
        if (manBtn) { openEditModal(manBtn.dataset.cstfManage); return; }

        const rfBtn = e.target.closest('[data-cstf-filter-role]');
        if (rfBtn) {
            document.getElementById('nv-cstf-f-role').value = rfBtn.dataset.cstfFilterRole;
            renderDirectory();
            setTab('directory');
        }
    });

    function renderAll() {
        renderKpis();
        renderDirectory();
        renderRoles();
        populateApproverDropdowns(true);
        renderActivity();
    }

    renderAll();
    const initAct = document.querySelector('#nv-cstf-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
