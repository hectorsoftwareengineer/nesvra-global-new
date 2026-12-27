<?php

declare(strict_types=1);
/**
 * Corporate Employees Directory (app/corporate/pages/employees.php)
 * Manages company employees who receive rewards, gift cards, airtime, and data.
 * Employees do NOT create NESVRA logins or access the dashboard.
 * 3-state lifecycle: Active | Paused | Offboarded
 */
$empDeptNames = [];
$empDeptLookup = [];
foreach ($nvCorpDepartments as $d) {
    $dn = trim((string) ($d['name'] ?? ''));
    $did = trim((string) ($d['id'] ?? ''));
    if ($dn !== '') {
        $empDeptNames[] = $dn;
        $empDeptLookup[strtolower($dn)] = $dn;
        if ($did !== '') {
            $empDeptLookup[strtolower($did)] = $dn;
        }
    }
}

$rawDept = trim((string) ($_GET['dept'] ?? ''));
$initDept = ($rawDept !== '' && isset($empDeptLookup[strtolower($rawDept)]))
    ? $empDeptLookup[strtolower($rawDept)]
    : 'All';

$ownerName = (string) ($nvCorpProfile['owner_name'] ?? 'Adaobi Nnaji');

$initTotal      = count($nvCorpEmployees);
$initActive     = count(array_filter($nvCorpEmployees, static fn($e) => ($e['status'] ?? '') === 'Active'));
$initPaused     = count(array_filter($nvCorpEmployees, static fn($e) => ($e['status'] ?? '') === 'Paused'));
$initOffboarded = count(array_filter($nvCorpEmployees, static fn($e) => ($e['status'] ?? '') === 'Offboarded'));
?>
<style>
.nv-cemp-helper { display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; padding: 14px 18px; border-radius: 14px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-cemp-helper__lead { display: flex; align-items: flex-start; gap: 12px; min-width: 0; flex: 1 1 320px; }
.nv-cemp-helper__ico { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; flex: 0 0 auto; background: var(--nv-accent-soft); color: var(--nv-accent); }
.nv-cemp-helper__text { margin: 0; font-size: 13px; line-height: 1.5; color: var(--nv-muted); }
.nv-cemp-helper__text strong { color: var(--nv-ink); font-weight: 700; }
.nv-cemp-helper__link { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card-2); color: var(--nv-ink); font: 600 12.5px/1 var(--nv-font); text-decoration: none; white-space: nowrap; transition: border-color .15s ease, color .15s ease, background .15s ease; }
.nv-cemp-helper__link:hover { border-color: var(--nv-accent); color: var(--nv-accent); background: var(--nv-accent-soft); }

.nv-cemp-ico--amber { background: rgba(217, 119, 6, 0.14) !important; color: #B45309 !important; }
.nv-cemp-ico--muted { background: var(--nv-card-2) !important; color: var(--nv-muted) !important; border: 1px solid var(--nv-line); }

.nv-cemp-user { display: flex; align-items: center; gap: 10px; min-width: 0; }
.nv-cemp-av { width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-size: 12px; font-weight: 700; flex: 0 0 auto; border: 1px solid rgba(0, 0, 0, 0.06); }
.nv-cemp-av--0 { background: rgba(10, 143, 94, 0.14); color: #0A8F5E; }
.nv-cemp-av--1 { background: rgba(37, 99, 235, 0.14); color: #2563EB; }
.nv-cemp-av--2 { background: rgba(124, 58, 237, 0.14); color: #7C3AED; }
.nv-cemp-av--3 { background: rgba(217, 119, 6, 0.14); color: #B45309; }
.nv-cemp-av--4 { background: rgba(220, 38, 38, 0.12); color: #DC2626; }

.nv-cemp-dpills { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding: 0 22px 14px; }
.nv-cemp-dpill { display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card); color: var(--nv-ink); font: 600 12.5px/1 var(--nv-font); cursor: pointer; transition: border-color .15s ease, background .15s ease, color .15s ease; }
.nv-cemp-dpill:hover { border-color: var(--nv-accent); color: var(--nv-accent); }
.nv-cemp-dpill.is-active { background: var(--nv-accent); border-color: var(--nv-accent); color: #fff; }
.nv-cemp-dpill__cnt { font-size: 11px; font-weight: 700; opacity: 0.85; }

.nv-cemp-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 0 22px 14px; }
.nv-cemp-toolbar__left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1 1 320px; min-width: 0; }
.nv-cemp-toolbar__right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cemp-sel { height: 38px; padding: 0 30px 0 12px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card); color: var(--nv-ink); font: 500 12.5px/1 var(--nv-font); cursor: pointer; }
.nv-cemp-sel:focus { outline: none; border-color: var(--nv-accent); box-shadow: 0 0 0 3px var(--nv-accent-soft); }

.nv-cemp-bulkbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin: 0 22px 14px; padding: 10px 14px; border-radius: 12px; background: var(--nv-accent-soft); border: 1px solid rgba(10, 143, 94, 0.28); }
.nv-cemp-bulkbar[hidden] { display: none !important; }
.nv-cemp-bulkbar__count { font-size: 13px; font-weight: 700; color: var(--nv-ink); }
.nv-cemp-bulkbar__acts { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

.nv-cemp-chk-col { width: 42px; text-align: center; }
.nv-cemp-chk { width: 16px; height: 16px; accent-color: var(--nv-accent); cursor: pointer; vertical-align: middle; }
.nv-cemp-row.is-selected td { background: rgba(10, 143, 94, 0.05); }
.nv-cemp-row.is-offboarded { opacity: 0.78; }

.nv-cemp-contact { display: flex; flex-direction: column; gap: 2px; min-width: 0; }
.nv-cemp-contact__primary { font-size: 12.5px; color: var(--nv-ink); word-break: break-word; }
.nv-cemp-contact__sub { font-size: 12px; color: var(--nv-muted); }

.nv-cemp-lifecycle { margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--nv-line); display: flex; flex-direction: column; gap: 10px; }
.nv-cemp-lifecycle[hidden] { display: none !important; }
.nv-cemp-lifecycle__lbl { font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: var(--nv-muted); }
.nv-cemp-lifecycle__row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cemp-acts { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; white-space: nowrap; }
.nv-cemp-act-btn { height: 32px; padding: 0 14px; font-size: 12px; border-radius: 999px; display: inline-flex; align-items: center; text-decoration: none; white-space: nowrap; }
.nv-cemp-btn-warn { color: #B45309 !important; border-color: rgba(217, 119, 6, 0.32) !important; }
.nv-cemp-btn-warn:hover { background: rgba(217, 119, 6, 0.1) !important; border-color: #B45309 !important; }
.nv-cemp-btn-good { color: #0A8F5E !important; border-color: rgba(10, 143, 94, 0.32) !important; }
.nv-cemp-btn-good:hover { background: rgba(10, 143, 94, 0.1) !important; border-color: #0A8F5E !important; }
.nv-cemp-btn-danger { color: #DC2626 !important; border-color: rgba(220, 38, 38, 0.3) !important; }
.nv-cemp-btn-danger:hover { background: rgba(220, 38, 38, 0.08) !important; border-color: #DC2626 !important; }

.nv-cemp-err { display: block; font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 4px; }
.nv-cemp-err[hidden] { display: none !important; }
.nv-cemp-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
.nv-cemp-elig-hint { font-size: 12px; color: var(--nv-muted); margin-top: 5px; line-height: 1.4; padding: 8px 10px; border-radius: 10px; background: var(--nv-card-2); border: 1px solid var(--nv-line); }

.nv-cemp-dropzone { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; width: 100%; box-sizing: border-box; min-height: 162px; padding: 22px 18px; border-radius: 14px; border: 1.5px dashed var(--nv-line-2); background: var(--nv-card-2); text-align: center; cursor: pointer; transition: border-color .15s ease, background .15s ease; }
.nv-cemp-dropzone:hover, .nv-cemp-dropzone.is-drag { border-color: var(--nv-accent); background: var(--nv-accent-soft); }
.nv-cemp-dropzone__ico { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; background: var(--nv-card); border: 1px solid var(--nv-line); color: var(--nv-accent); }
.nv-cemp-dropzone__title { font-size: 13.5px; font-weight: 700; color: var(--nv-ink); }
.nv-cemp-dropzone__sub { font-size: 12px; color: var(--nv-muted); }
.nv-cemp-csv-sum { padding: 12px 14px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); display: flex; flex-direction: column; gap: 8px; font-size: 12.5px; }
.nv-cemp-csv-sum[hidden] { display: none !important; }
.nv-cemp-csv-badges { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-cemp-csv-errs { margin: 0; padding-left: 18px; color: #B91C1C; font-size: 12px; line-height: 1.45; }
.nv-cemp-move-summary { padding: 12px 14px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); font-size: 13px; color: var(--nv-ink); line-height: 1.45; }
</style>

<div class="nv-ov" id="nv-cemp-page">
    <div class="nv-cemp-helper" role="note">
        <div class="nv-cemp-helper__lead">
            <span class="nv-cemp-helper__ico" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            </span>
            <p class="nv-cemp-helper__text">
                <strong>Registered employees do not need a NESVRA login.</strong> Add them by department so HR and admins can send gift cards, airtime, data, and automated birthday rewards.
            </p>
        </div>
        <a class="nv-cemp-helper__link" href="index.php?page=staff">Dashboard access &rarr;</a>
    </div>

    <section class="nv-tstats" aria-label="Employee summary metrics">
        <article class="nv-tstat">
            <span class="nv-tstat__ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            <span class="nv-tstat__label">Total registered</span>
            <span class="nv-tstat__v" id="nv-cemp-kpi-total"><?= (int) $initTotal ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-green" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            <span class="nv-tstat__label">Active (eligible for rewards)</span>
            <span class="nv-tstat__v" id="nv-cemp-kpi-active"><?= (int) $initActive ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico nv-cemp-ico--amber" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="10"/><line x1="10" y1="15" x2="10" y2="9"/><line x1="14" y1="15" x2="14" y2="9"/></svg></span>
            <span class="nv-tstat__label">Paused (temporarily excluded)</span>
            <span class="nv-tstat__v" id="nv-cemp-kpi-paused"><?= (int) $initPaused ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico nv-cemp-ico--muted" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></svg></span>
            <span class="nv-tstat__label">Offboarded (archived)</span>
            <span class="nv-tstat__v" id="nv-cemp-kpi-offboarded"><?= (int) $initOffboarded ?></span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-tablehead">
            <div>
                <h2 class="nv-card__title" style="margin:0">Employees</h2>
                <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Central recipient directory organised by department for gift cards, airtime, data, and automated milestone rewards.</p>
            </div>
            <div class="nv-tablehead__right">
                <button type="button" class="nv-btn-ghost" id="nv-cemp-export" style="height:38px;padding:0 14px">Export CSV</button>
                <button type="button" class="nv-btn-ghost" id="nv-cemp-import-open" style="height:38px;padding:0 14px">Import CSV</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cemp-add-open" style="height:38px;padding:0 16px;font-size:12.5px">+ Register employee</button>
            </div>
        </div>

        <div class="nv-cemp-dpills" id="nv-cemp-dpills" role="group" aria-label="Filter employees by department"></div>

        <div class="nv-cemp-toolbar">
            <div class="nv-cemp-toolbar__left">
                <label class="nv-tablehead__search" aria-label="Search employees" style="min-width:220px;flex:1 1 240px;max-width:380px">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="search" id="nv-cemp-q" placeholder="Search name, email, phone, title...">
                </label>
                <select class="nv-cemp-sel" id="nv-cemp-status" aria-label="Filter employees by status">
                    <option value="All">All statuses</option>
                    <option value="Active">Active</option>
                    <option value="Paused">Paused</option>
                    <option value="Offboarded">Offboarded</option>
                </select>
            </div>
            <div class="nv-cemp-toolbar__right">
                <span class="nv-muted" id="nv-cemp-showing" style="font-size:12.5px">Showing <?= (int) $initTotal ?> of <?= (int) $initTotal ?></span>
            </div>
        </div>

        <div class="nv-cemp-bulkbar" id="nv-cemp-bulkbar" role="region" aria-label="Bulk employee actions" hidden>
            <span class="nv-cemp-bulkbar__count" id="nv-cemp-bulk-count">0 selected</span>
            <div class="nv-cemp-bulkbar__acts">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cemp-bulk-reward" style="height:32px;padding:0 14px;font-size:12px">Send reward</button>
                <button type="button" class="nv-btn-ghost" id="nv-cemp-bulk-move-open" style="height:32px;padding:0 12px;font-size:12px;background:var(--nv-card)">Move department</button>
                <button type="button" class="nv-btn-ghost nv-cemp-btn-warn" id="nv-cemp-bulk-pause" style="height:32px;padding:0 12px;font-size:12px;background:var(--nv-card)">Pause selected</button>
                <button type="button" class="nv-btn-ghost nv-cemp-btn-good" id="nv-cemp-bulk-reactivate" style="height:32px;padding:0 12px;font-size:12px;background:var(--nv-card)">Reactivate selected</button>
                <button type="button" class="nv-btn-ghost" id="nv-cemp-bulk-export" style="height:32px;padding:0 12px;font-size:12px;background:var(--nv-card)">Export selected CSV</button>
                <button type="button" class="nv-btn-ghost" id="nv-cemp-bulk-clear" style="height:32px;padding:0 12px;font-size:12px;background:var(--nv-card)">Clear</button>
            </div>
        </div>

        <div class="nv-table-wrap" id="nv-cemp-wrap">
            <table class="nv-table nv-table--cards">
                <thead>
                    <tr>
                        <th class="nv-cemp-chk-col">
                            <input type="checkbox" class="nv-cemp-chk" id="nv-cemp-check-all" aria-label="Select all visible employees">
                        </th>
                        <th>Employee</th>
                        <th>Contact</th>
                        <th>Department</th>
                        <th>Birthday &amp; start</th>
                        <th>Status</th>
                        <th class="is-num">Actions</th>
                    </tr>
                </thead>
                <tbody id="nv-cemp-tbody"></tbody>
            </table>
        </div>

        <div class="nv-pager" id="nv-cemp-pager" hidden>
            <div class="nv-pager__info" id="nv-cemp-pg-info">Showing <b>1-10</b> of <b><?= (int) $initTotal ?></b> employees</div>
            <div class="nv-pager__btns" id="nv-cemp-pg-btns"></div>
        </div>

        <div class="nv-empty" id="nv-cemp-empty" hidden>
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="17" y1="11" x2="23" y2="11"/></svg>
            </span>
            <b>No employees found</b>
            <p>No registered employee matches your current search, department, or status filter.</p>
            <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-top:8px">
                <button type="button" class="nv-btn-ghost" id="nv-cemp-reset">Reset filters</button>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cemp-empty-add" style="height:36px;padding:0 16px;font-size:12.5px">+ Register employee</button>
            </div>
        </div>
    </section>
</div>

<!-- Modal 1: Register / Edit / Move Employee -->
<div class="nv-modal" id="nv-cemp-modal" hidden>
    <div class="nv-modal__backdrop" data-cemp-close="emp"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cemp-modal-title" style="max-width:560px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cemp-close="emp">&times;</button>
        <span class="nv-modal__cat" id="nv-cemp-modal-cat">NEW EMPLOYEE</span>
        <h3 class="nv-modal__title" id="nv-cemp-modal-title" style="margin:6px 0 14px">Register employee</h3>

        <form id="nv-cemp-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-name">Full name <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cemp-f-name" placeholder="e.g. Chika Obi" required>
                    <span class="nv-cemp-err" id="nv-cemp-e-name" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-email">Work email <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="email" id="nv-cemp-f-email" placeholder="name@northstar.example" required>
                    <span class="nv-cemp-err" id="nv-cemp-e-email" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-phone">Phone number</label>
                    <input class="nv-input" type="tel" id="nv-cemp-f-phone" placeholder="+234 803 000 0000">
                    <span class="nv-cemp-err" id="nv-cemp-e-phone" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-dept">Department <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cemp-f-dept" required>
                        <?php foreach ($empDeptNames as $edn): ?>
                        <option value="<?= htmlspecialchars($edn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($edn, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="nv-cemp-err" id="nv-cemp-e-dept" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-title">Job title <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cemp-f-title" placeholder="e.g. Account Manager" required>
                    <span class="nv-cemp-err" id="nv-cemp-e-title" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-bday">Birthday (MM-DD)</label>
                    <input class="nv-input" type="text" id="nv-cemp-f-bday" placeholder="MM-DD" maxlength="5" inputmode="numeric">
                    <span class="nv-cemp-err" id="nv-cemp-e-bday" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-start">Start date</label>
                    <input class="nv-input" type="date" id="nv-cemp-f-start">
                    <span class="nv-cemp-err" id="nv-cemp-e-start" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cemp-f-status">Status <span style="color:#DC2626">*</span></label>
                    <select class="nv-select" id="nv-cemp-f-status" required>
                        <option value="Active">Active</option>
                        <option value="Paused">Paused</option>
                        <option value="Offboarded">Offboarded</option>
                    </select>
                </div>
            </div>
            <div class="nv-cemp-elig-hint" id="nv-cemp-elig-hint" aria-live="polite">
                Active employees are included in gift card campaigns, airtime allowances, and automated birthday rewards.
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px">
                <button type="button" class="nv-btn-ghost" data-cemp-close="emp" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-cemp-save-btn" style="height:38px;padding:0 18px">Register employee</button>
            </div>
        </form>

        <div class="nv-cemp-lifecycle" id="nv-cemp-lifecycle" hidden>
            <span class="nv-cemp-lifecycle__lbl">Lifecycle &amp; quick actions</span>
            <div class="nv-cemp-lifecycle__row" id="nv-cemp-lifecycle-row"></div>
        </div>
    </div>
</div>

<!-- Modal 2: Bulk CSV Import -->
<div class="nv-modal" id="nv-cemp-csv-modal" hidden>
    <div class="nv-modal__backdrop" data-cemp-close="csv"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cemp-csv-title" style="max-width:560px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cemp-close="csv">&times;</button>
        <span class="nv-modal__cat">BULK IMPORT</span>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:6px 0 12px">
            <h3 class="nv-modal__title" id="nv-cemp-csv-title" style="margin:0">Import employees via CSV</h3>
            <button type="button" class="nv-btn-ghost" id="nv-cemp-sample-csv" style="height:32px;padding:0 12px;font-size:12px">Download sample CSV</button>
        </div>
        <p class="nv-muted" style="margin:0 0 12px;font-size:12.5px">Expected columns: <code>name,email,phone,department,title,birthday</code> (optional: <code>start_date</code>, <code>status</code> accepting <code>Active</code>, <code>Paused</code>, or <code>Offboarded</code>).</p>

        <input type="file" id="nv-cemp-csv-file" accept=".csv,text/csv" hidden>
        <label for="nv-cemp-csv-file" class="nv-cemp-dropzone" id="nv-cemp-dropzone">
            <span class="nv-cemp-dropzone__ico" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
            </span>
            <span class="nv-cemp-dropzone__title" id="nv-cemp-dz-title">Drop your CSV file here or click to browse</span>
            <span class="nv-cemp-dropzone__sub" id="nv-cemp-dz-sub">UTF-8 .csv files with quoted fields supported</span>
        </label>

        <div class="nv-cemp-csv-sum" id="nv-cemp-csv-sum" hidden style="margin-top:12px">
            <div class="nv-cemp-csv-badges">
                <span class="nv-pill is-good" id="nv-cemp-csv-ok">0 valid</span>
                <span class="nv-pill is-bad" id="nv-cemp-csv-bad" hidden>0 skipped</span>
                <span class="nv-muted" id="nv-cemp-csv-fname" style="font-size:12px;margin-left:auto"></span>
            </div>
            <ul class="nv-cemp-csv-errs" id="nv-cemp-csv-errs" hidden></ul>
            <div id="nv-cemp-csv-preview" style="font-size:12px;color:var(--nv-muted)"></div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
            <button type="button" class="nv-btn-ghost" data-cemp-close="csv" style="height:38px;padding:0 14px">Cancel</button>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cemp-csv-submit" disabled style="height:38px;padding:0 18px;opacity:.55">Import employees</button>
        </div>
    </div>
</div>

<!-- Modal 3: Bulk Move Department -->
<div class="nv-modal" id="nv-cemp-bulk-move-modal" hidden>
    <div class="nv-modal__backdrop" data-cemp-close="bulkmove"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cemp-bulk-move-title" style="max-width:460px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cemp-close="bulkmove">&times;</button>
        <span class="nv-modal__cat">BULK ACTION</span>
        <h3 class="nv-modal__title" id="nv-cemp-bulk-move-title" style="margin:6px 0 12px">Move selected employees</h3>

        <form id="nv-cemp-bulk-move-form" novalidate style="display:flex;flex-direction:column;gap:14px">
            <div class="nv-cemp-move-summary" id="nv-cemp-bulk-move-summary">
                Move <strong>0 employees</strong> to a new department. Headcounts and reward filters will update immediately.
            </div>
            <div class="nv-field">
                <label class="nv-label" for="nv-cemp-bulk-move-dept">Target department <span style="color:#DC2626">*</span></label>
                <select class="nv-select" id="nv-cemp-bulk-move-dept" required>
                    <?php foreach ($empDeptNames as $edn): ?>
                    <option value="<?= htmlspecialchars($edn, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($edn, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" class="nv-btn-ghost" data-cemp-close="bulkmove" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="nv-cemp-bulk-move-confirm" style="height:38px;padding:0 18px">Confirm move</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const seedEmployees = <?= json_encode($nvCorpEmployees, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const deptNames     = <?= json_encode($empDeptNames, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const initDeptVal   = <?= json_encode($initDept, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const VALID_STATUSES = ['Active', 'Paused', 'Offboarded'];
    const STATUS_HINTS = {
        Active: 'Active employees are included in gift card campaigns, airtime allowances, and automated birthday rewards.',
        Paused: 'Paused employees are temporarily excluded from scheduled rewards and automated birthdays until reactivated.',
        Offboarded: 'Offboarded employees are archived and excluded from all future rewards. You can restore them or remove them permanently.',
    };

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };
    const isValidEmail = (e) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(e);
    const isValidBirthday = (v) => {
        if (!v) return true;
        const m = /^(\d{2})-(\d{2})$/.exec(v);
        if (!m) return false;
        const mm = parseInt(m[1], 10);
        const dd = parseInt(m[2], 10);
        return mm >= 1 && mm <= 12 && dd >= 1 && dd <= 31;
    };
    const todayIso = () => {
        const d = new Date();
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    };
    const initials = (name) => {
        const parts = String(name || '?').trim().split(/\s+/);
        return ((parts[0]?.[0] || '') + (parts[1]?.[0] || parts[0]?.[1] || '')).toUpperCase();
    };
    const avClass = (id) => {
        let sum = 0;
        for (const ch of String(id || '')) sum += ch.charCodeAt(0);
        return `nv-cemp-av nv-cemp-av--${sum % 5}`;
    };
    const statusPillClass = (st) => {
        if (st === 'Active') return 'nv-pill is-good';
        if (st === 'Paused') return 'nv-pill is-warn';
        return 'nv-pill nv-pill--plain';
    };
    const canonicalDept = (val) => {
        const needle = String(val || '').trim().toLowerCase();
        return deptNames.find((d) => d.toLowerCase() === needle) || '';
    };
    const normalizeStatus = (val) => {
        const s = String(val || '').trim().toLowerCase();
        if (s === 'paused') return 'Paused';
        if (s === 'offboarded') return 'Offboarded';
        return 'Active';
    };

    let employees = seedEmployees.map((e) => ({
        ...e,
        status: normalizeStatus(e.status),
    }));
    let activeDept = deptNames.includes(initDeptVal) ? initDeptVal : 'All';
    let selectedIds = new Set();
    let editId = null;
    let empPage = 1;
    const PAGE_SIZE = 10;
    let csvParsed = { filename: '', rows: [], errors: [] };

    function launchRewardFlow(list) {
        const items = Array.isArray(list) ? list : [];
        const active = items.filter((e) => e && e.status === 'Active');
        if (!active.length) {
            toast('Only Active employees can receive rewards. Paused or Offboarded employees are excluded.', 'warn');
            return;
        }
        const depts = Array.from(new Set(active.map((e) => e.dept).filter(Boolean)));
        const payload = {
            source: 'employees',
            dept: depts.length === 1 ? depts[0] : '',
            skipped: items.length - active.length,
            employees: active.map((e) => ({
                id: e.id,
                name: e.name,
                email: e.email || '',
                phone: e.phone || '',
                dept: e.dept || '',
                title: e.title || '',
            })),
        };
        try {
            window.sessionStorage.setItem('nv_corp_bulk_prefill', JSON.stringify(payload));
        } catch (err) {
            toast('Unable to prepare reward batch in browser storage.', 'bad');
            return;
        }
        window.location.href = 'index.php?page=bulk&tab=manual&from=employees';
    }

    function nextEmpId() {
        const maxN = employees.reduce((mx, e) => {
            const m = /^EMP-(\d+)$/.exec(e.id || '');
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 118);
        return `EMP-${maxN + 1}`;
    }

    function syncDeptUrl() {
        const url = new URL(window.location.href);
        url.searchParams.set('page', 'employees');
        if (activeDept !== 'All') url.searchParams.set('dept', activeDept);
        else url.searchParams.delete('dept');
        window.history.replaceState({}, '', url.toString());
    }

    function getFilteredRows() {
        const q = document.getElementById('nv-cemp-q').value.trim().toLowerCase();
        const st = document.getElementById('nv-cemp-status').value;
        return employees.filter((emp) => {
            if (activeDept !== 'All' && emp.dept !== activeDept) return false;
            if (st !== 'All' && emp.status !== st) return false;
            if (q && !`${emp.name} ${emp.email} ${emp.phone || ''} ${emp.title || ''} ${emp.dept || ''} ${emp.id || ''}`.toLowerCase().includes(q)) return false;
            return true;
        });
    }

    function pruneSelection() {
        const liveIds = new Set(employees.map((e) => e.id));
        Array.from(selectedIds).forEach((id) => {
            if (!liveIds.has(id)) selectedIds.delete(id);
        });
    }

    function renderKpis() {
        const total = employees.length;
        const active = employees.filter((e) => e.status === 'Active').length;
        const paused = employees.filter((e) => e.status === 'Paused').length;
        const offboarded = employees.filter((e) => e.status === 'Offboarded').length;

        document.getElementById('nv-cemp-kpi-total').textContent = String(total);
        document.getElementById('nv-cemp-kpi-active').textContent = String(active);
        document.getElementById('nv-cemp-kpi-paused').textContent = String(paused);
        document.getElementById('nv-cemp-kpi-offboarded').textContent = String(offboarded);
    }

    function renderDeptPills() {
        const box = document.getElementById('nv-cemp-dpills');
        const counts = {};
        deptNames.forEach((d) => { counts[d] = 0; });
        employees.forEach((emp) => {
            if (counts[emp.dept] !== undefined) counts[emp.dept] += 1;
        });
        const allBtn = `<button type="button" class="nv-cemp-dpill${activeDept === 'All' ? ' is-active' : ''}" data-cemp-dept="All" aria-pressed="${activeDept === 'All' ? 'true' : 'false'}">All <span class="nv-cemp-dpill__cnt">(${employees.length})</span></button>`;
        const deptBtns = deptNames.map((d) => {
            const on = activeDept === d;
            return `<button type="button" class="nv-cemp-dpill${on ? ' is-active' : ''}" data-cemp-dept="${esc(d)}" aria-pressed="${on ? 'true' : 'false'}">${esc(d)} <span class="nv-cemp-dpill__cnt">(${counts[d] || 0})</span></button>`;
        }).join('');
        box.innerHTML = allBtn + deptBtns;
    }

    function renderBulkBar(visibleRows) {
        const bar = document.getElementById('nv-cemp-bulkbar');
        const countEl = document.getElementById('nv-cemp-bulk-count');
        const checkAll = document.getElementById('nv-cemp-check-all');
        const n = selectedIds.size;

        if (n > 0) {
            bar.hidden = false;
            countEl.textContent = `${n} selected`;
        } else {
            bar.hidden = true;
            countEl.textContent = '0 selected';
        }

        if (!visibleRows.length) {
            checkAll.checked = false;
            checkAll.indeterminate = false;
            checkAll.disabled = true;
        } else {
            checkAll.disabled = false;
            const checkedVisible = visibleRows.filter((r) => selectedIds.has(r.id)).length;
            checkAll.checked = checkedVisible === visibleRows.length;
            checkAll.indeterminate = checkedVisible > 0 && checkedVisible < visibleRows.length;
        }
    }

    function buildRowActions(emp) {
        return `<div class="nv-cemp-acts"><button type="button" class="nv-btn-ghost nv-cemp-act-btn" data-cemp-edit="${esc(emp.id)}">Manage</button></div>`;
    }

    function renderLifecycleActions(emp) {
        const box = document.getElementById('nv-cemp-lifecycle');
        const row = document.getElementById('nv-cemp-lifecycle-row');
        if (!emp) {
            box.hidden = true;
            row.innerHTML = '';
            return;
        }
        const parts = [];
        if (emp.status === 'Active') {
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-good" data-cemp-reward-id="${esc(emp.id)}">Send reward</button>`);
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-warn" data-cemp-status-to="Paused" data-cemp-id="${esc(emp.id)}">Pause</button>`);
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-danger" data-cemp-status-to="Offboarded" data-cemp-id="${esc(emp.id)}">Offboard</button>`);
        } else if (emp.status === 'Paused') {
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-good" data-cemp-status-to="Active" data-cemp-id="${esc(emp.id)}">Reactivate</button>`);
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-danger" data-cemp-status-to="Offboarded" data-cemp-id="${esc(emp.id)}">Offboard</button>`);
        } else {
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-good" data-cemp-status-to="Active" data-cemp-id="${esc(emp.id)}">Restore to Active</button>`);
            parts.push(`<button type="button" class="nv-btn-ghost nv-cemp-act-btn nv-cemp-btn-danger" data-cemp-rm="${esc(emp.id)}">Remove permanently</button>`);
        }
        row.innerHTML = parts.join('');
        box.hidden = false;
    }

    function renderTable() {
        pruneSelection();
        renderKpis();
        renderDeptPills();

        const rows = getFilteredRows();
        const tbody = document.getElementById('nv-cemp-tbody');
        const wrap = document.getElementById('nv-cemp-wrap');
        const empty = document.getElementById('nv-cemp-empty');
        const showing = document.getElementById('nv-cemp-showing');
        const pager = document.getElementById('nv-cemp-pager');

        if (rows.length === 0) {
            showing.textContent = `Showing 0 of ${employees.length}`;
            renderBulkBar([]);
            tbody.innerHTML = '';
            wrap.hidden = true;
            pager.hidden = true;
            empty.hidden = false;
            return;
        }

        const totalPages = Math.max(1, Math.ceil(rows.length / PAGE_SIZE));
        if (empPage > totalPages) empPage = totalPages;
        if (empPage < 1) empPage = 1;
        const start = (empPage - 1) * PAGE_SIZE;
        const pageRows = rows.slice(start, start + PAGE_SIZE);
        const end = start + pageRows.length;

        showing.textContent = `Showing ${start + 1}-${end} of ${rows.length}`;
        renderBulkBar(pageRows);

        wrap.hidden = false;
        empty.hidden = true;
        tbody.innerHTML = pageRows.map((emp) => {
            const isSel = selectedIds.has(emp.id);
            const rowCls = ['nv-cemp-row', isSel ? 'is-selected' : '', emp.status === 'Offboarded' ? 'is-offboarded' : ''].filter(Boolean).join(' ');
            return `<tr class="${rowCls}">
                <td class="nv-cemp-chk-col" data-label="Select">
                    <input type="checkbox" class="nv-cemp-chk" data-cemp-select="${esc(emp.id)}" aria-label="Select ${esc(emp.name)}"${isSel ? ' checked' : ''}>
                </td>
                <td data-label="Employee">
                    <div class="nv-cemp-user">
                        <span class="${avClass(emp.id)}" aria-hidden="true">${esc(initials(emp.name))}</span>
                        <div style="min-width:0">
                            <strong style="display:block;color:var(--nv-ink)">${esc(emp.name)}</strong>
                            <span class="nv-muted" style="font-size:12px">${esc(emp.title || 'Employee')}</span>
                        </div>
                    </div>
                </td>
                <td data-label="Contact">
                    <div class="nv-cemp-contact">
                        <span class="nv-cemp-contact__primary">${esc(emp.email)}</span>
                        <span class="nv-cemp-contact__sub">${esc(emp.phone || '-')}</span>
                    </div>
                </td>
                <td data-label="Department"><span class="nv-pill nv-pill--plain">${esc(emp.dept)}</span></td>
                <td data-label="Birthday & start">
                    <div class="nv-cemp-contact">
                        <span class="nv-cemp-contact__primary">${esc(emp.birthday || '-')}</span>
                        <span class="nv-cemp-contact__sub">${esc(emp.start_date || '-')}</span>
                    </div>
                </td>
                <td data-label="Status"><span class="${statusPillClass(emp.status)}">${esc(emp.status)}</span></td>
                <td data-label="Actions" class="is-num">${buildRowActions(emp)}</td>
            </tr>`;
        }).join('');

        pager.hidden = false;
        document.getElementById('nv-cemp-pg-info').innerHTML = `Showing <b>${start + 1}-${end}</b> of <b>${rows.length}</b> employee${rows.length === 1 ? '' : 's'}`;
        let pHtml = `<button type="button" class="nv-pg" data-cemp-pg="${empPage - 1}"${empPage <= 1 ? ' disabled' : ''}>Prev</button>`;
        for (let i = 1; i <= totalPages; i += 1) {
            pHtml += `<button type="button" class="nv-pg${i === empPage ? ' is-active' : ''}" data-cemp-pg="${i}">${i}</button>`;
        }
        pHtml += `<button type="button" class="nv-pg" data-cemp-pg="${empPage + 1}"${empPage >= totalPages ? ' disabled' : ''}>Next</button>`;
        document.getElementById('nv-cemp-pg-btns').innerHTML = pHtml;
    }

    function exportEmployeesCsv(rows, filename) {
        if (!rows.length) {
            toast('No employees to export.', 'warn');
            return;
        }
        const csvEsc = (v) => `"${String(v ?? '').replace(/"/g, '""')}"`;
        const lines = [
            ['id', 'name', 'email', 'phone', 'department', 'title', 'birthday', 'start_date', 'status'].join(','),
            ...rows.map((emp) => [emp.id, emp.name, emp.email, emp.phone || '', emp.dept, emp.title || '', emp.birthday || '', emp.start_date || '', emp.status].map(csvEsc).join(',')),
        ];
        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = filename;
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        toast(`Exported ${rows.length} employee${rows.length === 1 ? '' : 's'} to CSV.`);
    }

    function statusImpactMessage(emp, nextStatus, prevStatus) {
        if (nextStatus === 'Paused') {
            return `${emp.name} paused. Excluded from scheduled rewards and birthday automations until reactivated.`;
        }
        if (nextStatus === 'Offboarded') {
            return `${emp.name} offboarded and archived. Excluded from all future rewards and campaigns.`;
        }
        if (prevStatus === 'Offboarded') {
            return `${emp.name} restored to Active and eligible for rewards again.`;
        }
        return `${emp.name} reactivated and eligible for rewards again.`;
    }

    // Search & filters
    document.getElementById('nv-cemp-q').addEventListener('input', () => { empPage = 1; renderTable(); });
    document.getElementById('nv-cemp-status').addEventListener('change', () => { empPage = 1; renderTable(); });

    document.getElementById('nv-cemp-reset').addEventListener('click', () => {
        activeDept = 'All';
        empPage = 1;
        document.getElementById('nv-cemp-q').value = '';
        document.getElementById('nv-cemp-status').value = 'All';
        syncDeptUrl();
        renderTable();
    });

    document.getElementById('nv-cemp-export').addEventListener('click', () => {
        const rows = getFilteredRows();
        const slug = activeDept === 'All' ? 'northstar-employees.csv' : `northstar-employees-${activeDept.toLowerCase().replace(/[^a-z0-9]+/g, '-')}.csv`;
        exportEmployeesCsv(rows, slug);
    });

    // Select all visible on current page
    document.getElementById('nv-cemp-check-all').addEventListener('change', (ev) => {
        const rows = getFilteredRows();
        const start = (empPage - 1) * PAGE_SIZE;
        const pageRows = rows.slice(start, start + PAGE_SIZE);
        if (ev.target.checked) pageRows.forEach((r) => selectedIds.add(r.id));
        else pageRows.forEach((r) => selectedIds.delete(r.id));
        renderTable();
    });

    // Modals
    const empModal = document.getElementById('nv-cemp-modal');
    const csvModal = document.getElementById('nv-cemp-csv-modal');
    const bulkMoveModal = document.getElementById('nv-cemp-bulk-move-modal');

    document.querySelectorAll('[data-cemp-close]').forEach((el) => {
        el.addEventListener('click', () => {
            const k = el.dataset.cempClose;
            if (k === 'emp') { empModal.hidden = true; editId = null; }
            if (k === 'csv') { csvModal.hidden = true; }
            if (k === 'bulkmove') { bulkMoveModal.hidden = true; }
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (!bulkMoveModal.hidden) bulkMoveModal.hidden = true;
        else if (!csvModal.hidden) csvModal.hidden = true;
        else if (!empModal.hidden) { empModal.hidden = true; editId = null; }
    });

    // Bulk actions
    document.getElementById('nv-cemp-bulk-reward').addEventListener('click', () => {
        const picked = employees.filter((e) => selectedIds.has(e.id));
        launchRewardFlow(picked);
    });

    document.getElementById('nv-cemp-bulk-clear').addEventListener('click', () => {
        selectedIds.clear();
        renderTable();
    });

    document.getElementById('nv-cemp-bulk-export').addEventListener('click', () => {
        const rows = employees.filter((e) => selectedIds.has(e.id));
        exportEmployeesCsv(rows, 'northstar-employees-selected.csv');
    });

    document.getElementById('nv-cemp-bulk-pause').addEventListener('click', () => {
        const ids = Array.from(selectedIds);
        if (!ids.length) return;
        let changed = 0;
        employees.forEach((e) => {
            if (selectedIds.has(e.id) && e.status !== 'Paused') {
                e.status = 'Paused';
                changed += 1;
            }
        });
        window.nvCorpApi?.dispatch('employees.bulk_action', { action: 'pause', ids, dept: null })
            .catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        selectedIds.clear();
        renderTable();
        toast(changed > 0
            ? `Paused ${changed} employee${changed === 1 ? '' : 's'}. Excluded from scheduled rewards.`
            : 'Selected employees are already paused.', changed > 0 ? 'warn' : undefined);
    });

    document.getElementById('nv-cemp-bulk-reactivate').addEventListener('click', () => {
        const ids = Array.from(selectedIds);
        if (!ids.length) return;
        let changed = 0;
        employees.forEach((e) => {
            if (selectedIds.has(e.id) && e.status !== 'Active') {
                e.status = 'Active';
                changed += 1;
            }
        });
        window.nvCorpApi?.dispatch('employees.bulk_action', { action: 'reactivate', ids, dept: null })
            .catch((err) => { if (err?.message) toast(err.message, 'bad'); });
        selectedIds.clear();
        renderTable();
        toast(changed > 0
            ? `Reactivated ${changed} employee${changed === 1 ? '' : 's'}. Eligible for rewards again.`
            : 'Selected employees are already Active.');
    });

    document.getElementById('nv-cemp-bulk-move-open').addEventListener('click', () => {
        const n = selectedIds.size;
        if (!n) return;
        document.getElementById('nv-cemp-bulk-move-summary').innerHTML =
            `Move <strong>${n} selected employee${n === 1 ? '' : 's'}</strong> to a new department. Department counts and filters will update immediately.`;
        if (activeDept !== 'All' && deptNames.includes(activeDept)) {
            const alt = deptNames.find((d) => d !== activeDept);
            if (alt) document.getElementById('nv-cemp-bulk-move-dept').value = alt;
        }
        bulkMoveModal.hidden = false;
        document.getElementById('nv-cemp-bulk-move-dept').focus();
    });

    document.getElementById('nv-cemp-bulk-move-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const ids = Array.from(selectedIds);
        const dept = document.getElementById('nv-cemp-bulk-move-dept').value;
        if (!ids.length || !deptNames.includes(dept)) return;

        let moved = 0;
        employees.forEach((emp) => {
            if (selectedIds.has(emp.id) && emp.dept !== dept) {
                emp.dept = dept;
                moved += 1;
            }
        });
        window.nvCorpApi?.dispatch('employees.bulk_action', { action: 'move_department', ids, dept })
            .catch((err) => { if (err?.message) toast(err.message, 'bad'); });

        bulkMoveModal.hidden = true;
        selectedIds.clear();
        renderTable();
        toast(moved > 0
            ? `Moved ${moved} employee${moved === 1 ? '' : 's'} to ${dept}.`
            : `Selected employees are already in ${dept}.`);
    });

    // Register / Edit Employee Modal
    const statusSel = document.getElementById('nv-cemp-f-status');
    const eligHint = document.getElementById('nv-cemp-elig-hint');
    function updateEligHint() {
        eligHint.textContent = STATUS_HINTS[statusSel.value] || STATUS_HINTS.Active;
    }
    statusSel.addEventListener('change', updateEligHint);

    function clearEmpErrors() {
        ['name', 'email', 'phone', 'dept', 'title', 'bday', 'start'].forEach((k) => {
            const inp = document.getElementById(`nv-cemp-f-${k}`);
            const err = document.getElementById(`nv-cemp-e-${k}`);
            if (inp) inp.classList.remove('nv-cemp-invalid');
            if (err) { err.hidden = true; err.textContent = ''; }
        });
    }

    function openEmpModal(id = null) {
        clearEmpErrors();
        document.getElementById('nv-cemp-form').reset();
        const catEl = document.getElementById('nv-cemp-modal-cat');
        const titleEl = document.getElementById('nv-cemp-modal-title');
        const saveBtn = document.getElementById('nv-cemp-save-btn');

        if (id) {
            const emp = employees.find((x) => x.id === id);
            if (!emp) return;
            editId = emp.id;
            catEl.textContent = `MANAGE EMPLOYEE (${emp.id})`;
            titleEl.textContent = emp.name;
            saveBtn.textContent = 'Save changes';
            document.getElementById('nv-cemp-f-name').value = emp.name || '';
            document.getElementById('nv-cemp-f-email').value = emp.email || '';
            document.getElementById('nv-cemp-f-phone').value = emp.phone || '';
            document.getElementById('nv-cemp-f-dept').value = deptNames.includes(emp.dept) ? emp.dept : deptNames[0];
            document.getElementById('nv-cemp-f-title').value = emp.title || '';
            document.getElementById('nv-cemp-f-bday').value = emp.birthday || '';
            document.getElementById('nv-cemp-f-start').value = emp.start_date || '';
            document.getElementById('nv-cemp-f-status').value = VALID_STATUSES.includes(emp.status) ? emp.status : 'Active';
            renderLifecycleActions(emp);
        } else {
            editId = null;
            catEl.textContent = 'NEW EMPLOYEE';
            titleEl.textContent = 'Register employee';
            saveBtn.textContent = 'Register employee';
            if (activeDept !== 'All' && deptNames.includes(activeDept)) {
                document.getElementById('nv-cemp-f-dept').value = activeDept;
            }
            document.getElementById('nv-cemp-f-status').value = 'Active';
            document.getElementById('nv-cemp-f-start').value = todayIso();
            renderLifecycleActions(null);
        }
        updateEligHint();
        empModal.hidden = false;
        document.getElementById('nv-cemp-f-name').focus();
    }

    document.getElementById('nv-cemp-add-open').addEventListener('click', () => openEmpModal(null));
    document.getElementById('nv-cemp-empty-add').addEventListener('click', () => openEmpModal(null));

    document.getElementById('nv-cemp-form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearEmpErrors();

        const name = document.getElementById('nv-cemp-f-name').value.trim();
        const email = document.getElementById('nv-cemp-f-email').value.trim().toLowerCase();
        const phone = document.getElementById('nv-cemp-f-phone').value.trim();
        const dept = document.getElementById('nv-cemp-f-dept').value;
        const title = document.getElementById('nv-cemp-f-title').value.trim();
        const birthday = document.getElementById('nv-cemp-f-bday').value.trim();
        const start_date = document.getElementById('nv-cemp-f-start').value.trim();
        const status = normalizeStatus(document.getElementById('nv-cemp-f-status').value);

        let firstBad = null;
        const bad = (k, msg) => {
            const inp = document.getElementById(`nv-cemp-f-${k}`);
            const err = document.getElementById(`nv-cemp-e-${k}`);
            if (inp) inp.classList.add('nv-cemp-invalid');
            if (err) { err.textContent = msg; err.hidden = false; }
            if (!firstBad && inp) firstBad = inp;
        };

        if (!name) bad('name', 'Full name is required.');
        if (!email || !isValidEmail(email)) bad('email', 'Enter a valid work email address.');
        else if (employees.some((x) => x.id !== editId && x.email.toLowerCase() === email)) {
            bad('email', 'An employee with this email is already registered.');
        }
        if (!deptNames.includes(dept)) bad('dept', 'Select a valid department.');
        if (!title) bad('title', 'Job title is required.');
        if (birthday && !isValidBirthday(birthday)) bad('bday', 'Use MM-DD format (for example 04-18).');
        if (start_date && !/^\d{4}-\d{2}-\d{2}$/.test(start_date)) bad('start', 'Use YYYY-MM-DD format.');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted employee fields.', 'bad');
            return;
        }

        if (editId) {
            const emp = employees.find((x) => x.id === editId);
            if (!emp) return;
            const prevDept = emp.dept;
            const prevStatus = emp.status;
            emp.name = name;
            emp.email = email;
            emp.phone = phone;
            emp.dept = dept;
            emp.title = title;
            emp.birthday = birthday;
            emp.start_date = start_date;
            emp.status = status;

            window.nvCorpApi?.dispatch('employees.update', { ...emp })
                .catch((err) => { if (err?.message) toast(err.message, 'bad'); });

            if (prevStatus !== status) toast(statusImpactMessage(emp, status, prevStatus), status === 'Active' ? undefined : 'warn');
            else if (prevDept !== dept) toast(`${emp.name} moved to ${dept}.`);
            else toast(`${emp.name} updated.`);
        } else {
            const rec = {
                id: nextEmpId(),
                name,
                email,
                phone,
                dept,
                title,
                birthday,
                start_date: start_date || todayIso(),
                status,
            };
            employees.unshift(rec);
            window.nvCorpApi?.dispatch('employees.create', { ...rec })
                .catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            toast(`${rec.name} registered in ${rec.dept} (${rec.status}).`);
        }

        empModal.hidden = true;
        editId = null;
        renderTable();
    });

    // CSV Import Modal (quoted-field parser)
    function parseCsvRows(text) {
        const clean = String(text || '').replace(/^\uFEFF/, '');
        const rows = [];
        let row = [];
        let field = '';
        let inQuotes = false;

        for (let i = 0; i < clean.length; i += 1) {
            const ch = clean[i];
            if (inQuotes) {
                if (ch === '"') {
                    if (clean[i + 1] === '"') {
                        field += '"';
                        i += 1;
                    } else {
                        inQuotes = false;
                    }
                } else {
                    field += ch;
                }
            } else if (ch === '"') {
                inQuotes = true;
            } else if (ch === ',') {
                row.push(field);
                field = '';
            } else if (ch === '\r') {
                if (clean[i + 1] === '\n') i += 1;
                row.push(field);
                rows.push(row);
                row = [];
                field = '';
            } else if (ch === '\n') {
                row.push(field);
                rows.push(row);
                row = [];
                field = '';
            } else {
                field += ch;
            }
        }
        if (field.length > 0 || row.length > 0) {
            row.push(field);
            rows.push(row);
        }
        return rows.filter((r) => r.some((cell) => String(cell).trim() !== ''));
    }

    function resetCsvModal() {
        csvParsed = { filename: '', rows: [], errors: [] };
        document.getElementById('nv-cemp-csv-file').value = '';
        document.getElementById('nv-cemp-dz-title').textContent = 'Drop your CSV file here or click to browse';
        document.getElementById('nv-cemp-dz-sub').textContent = 'UTF-8 .csv files with quoted fields supported';
        document.getElementById('nv-cemp-csv-sum').hidden = true;
        document.getElementById('nv-cemp-csv-errs').innerHTML = '';
        document.getElementById('nv-cemp-csv-errs').hidden = true;
        document.getElementById('nv-cemp-csv-preview').innerHTML = '';
        const btn = document.getElementById('nv-cemp-csv-submit');
        btn.disabled = true;
        btn.style.opacity = '.55';
        btn.textContent = 'Import employees';
    }

    function renderCsvSummary() {
        const sumEl = document.getElementById('nv-cemp-csv-sum');
        const okEl = document.getElementById('nv-cemp-csv-ok');
        const badEl = document.getElementById('nv-cemp-csv-bad');
        const fnameEl = document.getElementById('nv-cemp-csv-fname');
        const errsEl = document.getElementById('nv-cemp-csv-errs');
        const prevEl = document.getElementById('nv-cemp-csv-preview');
        const btn = document.getElementById('nv-cemp-csv-submit');

        sumEl.hidden = false;
        okEl.textContent = `${csvParsed.rows.length} valid`;
        fnameEl.textContent = csvParsed.filename;

        if (csvParsed.errors.length > 0) {
            badEl.hidden = false;
            badEl.textContent = `${csvParsed.errors.length} skipped`;
            errsEl.hidden = false;
            const shown = csvParsed.errors.slice(0, 5);
            const extra = csvParsed.errors.length - shown.length;
            errsEl.innerHTML = shown.map((er) => `<li>${esc(er)}</li>`).join('')
                + (extra > 0 ? `<li>+${extra} more issue${extra === 1 ? '' : 's'}</li>` : '');
        } else {
            badEl.hidden = true;
            errsEl.hidden = true;
            errsEl.innerHTML = '';
        }

        if (csvParsed.rows.length > 0) {
            const sample = csvParsed.rows.slice(0, 4).map((r) => `${r.name} (${r.dept})`).join(', ');
            const more = csvParsed.rows.length > 4 ? ` +${csvParsed.rows.length - 4} more` : '';
            prevEl.textContent = `Ready to import: ${sample}${more}`;
            btn.disabled = false;
            btn.style.opacity = '1';
            btn.textContent = `Import ${csvParsed.rows.length} employee${csvParsed.rows.length === 1 ? '' : 's'}`;
        } else {
            prevEl.textContent = 'No valid rows found in this file.';
            btn.disabled = true;
            btn.style.opacity = '.55';
            btn.textContent = 'Import employees';
        }
    }

    function processCsvFile(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            const rawRows = parseCsvRows(String(reader.result || ''));
            if (rawRows.length < 2) {
                csvParsed = {
                    filename: file.name,
                    rows: [],
                    errors: ['File must contain a header row and at least one employee row.'],
                };
                renderCsvSummary();
                return;
            }
            const headers = rawRows[0].map((h) => String(h || '').trim().toLowerCase());
            const idxOf = (...keys) => headers.findIndex((h) => keys.includes(h));
            const iName = idxOf('name', 'full_name', 'fullname');
            const iEmail = idxOf('email', 'work_email');
            const iPhone = idxOf('phone', 'telephone', 'mobile');
            const iDept = idxOf('department', 'dept');
            const iTitle = idxOf('title', 'job_title', 'role');
            const iBday = idxOf('birthday', 'dob', 'birth_date');
            const iStart = idxOf('start_date', 'hire_date', 'start');
            const iStatus = idxOf('status');

            if (iName === -1 || iEmail === -1) {
                csvParsed = {
                    filename: file.name,
                    rows: [],
                    errors: ['Missing required header columns: name and email.'],
                };
                renderCsvSummary();
                return;
            }

            const existingEmails = new Set(employees.map((e) => e.email.toLowerCase()));
            const seenEmails = new Set();
            const validRows = [];
            const errors = [];

            for (let r = 1; r < rawRows.length; r += 1) {
                const cols = rawRows[r];
                const rowNum = r + 1;
                const name = String(cols[iName] ?? '').trim();
                const email = String(cols[iEmail] ?? '').trim().toLowerCase();
                const phone = iPhone >= 0 ? String(cols[iPhone] ?? '').trim() : '';
                const deptIn = iDept >= 0 ? String(cols[iDept] ?? '').trim() : '';
                const title = iTitle >= 0 ? String(cols[iTitle] ?? '').trim() : 'Team Member';
                const bday = iBday >= 0 ? String(cols[iBday] ?? '').trim() : '';
                const start = iStart >= 0 ? String(cols[iStart] ?? '').trim() : '';
                const stIn = iStatus >= 0 ? String(cols[iStatus] ?? '').trim().toLowerCase() : 'active';

                if (!name) { errors.push(`Row ${rowNum}: Missing name.`); continue; }
                if (!email || !isValidEmail(email)) { errors.push(`Row ${rowNum}: Invalid email "${email}".`); continue; }
                if (existingEmails.has(email)) { errors.push(`Row ${rowNum}: Email "${email}" already exists.`); continue; }
                if (seenEmails.has(email)) { errors.push(`Row ${rowNum}: Duplicate email "${email}" in CSV.`); continue; }

                const dept = canonicalDept(deptIn);
                if (!dept) { errors.push(`Row ${rowNum}: Unknown department "${deptIn || 'empty'}".`); continue; }
                if (bday && !isValidBirthday(bday)) { errors.push(`Row ${rowNum}: Birthday "${bday}" must use MM-DD.`); continue; }
                if (start && !/^\d{4}-\d{2}-\d{2}$/.test(start)) { errors.push(`Row ${rowNum}: Start date "${start}" must use YYYY-MM-DD.`); continue; }

                let status = 'Active';
                if (stIn === 'paused') status = 'Paused';
                else if (stIn === 'offboarded') status = 'Offboarded';
                else if (stIn && stIn !== 'active') {
                    errors.push(`Row ${rowNum}: Invalid status "${stIn}" (use Active, Paused, or Offboarded).`);
                    continue;
                }

                seenEmails.add(email);
                validRows.push({
                    name,
                    email,
                    phone,
                    dept,
                    title: title || 'Team Member',
                    birthday: bday,
                    start_date: start || todayIso(),
                    status,
                });
            }

            csvParsed = { filename: file.name, rows: validRows, errors };
            document.getElementById('nv-cemp-dz-title').textContent = file.name;
            document.getElementById('nv-cemp-dz-sub').textContent = 'Drop another file to replace this preview';
            renderCsvSummary();
        };
        reader.onerror = () => {
            csvParsed = { filename: file.name, rows: [], errors: ['Could not read the selected file.'] };
            renderCsvSummary();
        };
        reader.readAsText(file);
    }

    document.getElementById('nv-cemp-import-open').addEventListener('click', () => {
        resetCsvModal();
        csvModal.hidden = false;
    });

    document.getElementById('nv-cemp-sample-csv').addEventListener('click', () => {
        const sampleLines = [
            'name,email,phone,department,title,birthday',
            '"Nadia Bello","nadia@northstar.example","+234 803 555 0141","Sales","Account Executive","04-12"',
            '"Samuel Osei","samuel@northstar.example","+234 802 555 0142","Engineering","QA Engineer","09-25"',
            '"Amina Yusuf","amina@northstar.example","+234 809 555 0143","People and Culture","People Ops Specialist","11-08"',
        ];
        const blob = new Blob([sampleLines.join('\r\n')], { type: 'text/csv;charset=utf-8' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'northstar-employees-sample.csv';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
        toast('Sample CSV downloaded.');
    });

    const csvFile = document.getElementById('nv-cemp-csv-file');
    const dropzone = document.getElementById('nv-cemp-dropzone');
    csvFile.addEventListener('change', () => {
        if (csvFile.files && csvFile.files[0]) processCsvFile(csvFile.files[0]);
    });
    ['dragenter', 'dragover'].forEach((evName) => {
        dropzone.addEventListener(evName, (ev) => {
            ev.preventDefault();
            ev.stopPropagation();
            dropzone.classList.add('is-drag');
        });
    });
    ['dragleave', 'drop'].forEach((evName) => {
        dropzone.addEventListener(evName, (ev) => {
            ev.preventDefault();
            ev.stopPropagation();
            dropzone.classList.remove('is-drag');
        });
    });
    dropzone.addEventListener('drop', (ev) => {
        const f = ev.dataTransfer?.files?.[0];
        if (f) processCsvFile(f);
    });

    document.getElementById('nv-cemp-csv-submit').addEventListener('click', () => {
        if (!csvParsed.rows.length) return;
        const created = csvParsed.rows.map((r) => {
            const rec = { id: nextEmpId(), ...r };
            employees.unshift(rec);
            return rec;
        });
        window.nvCorpApi?.dispatch('employees.import_csv', {
            filename: csvParsed.filename,
            rows: created,
        }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });

        csvModal.hidden = true;
        renderTable();
        toast(`Imported ${created.length} employee${created.length === 1 ? '' : 's'}.`);
    });

    // Event delegation on page container
    const pageEl = document.getElementById('nv-cemp-page');
    pageEl.addEventListener('change', (e) => {
        const chk = e.target.closest('[data-cemp-select]');
        if (!chk) return;
        const id = chk.dataset.cempSelect;
        if (chk.checked) selectedIds.add(id);
        else selectedIds.delete(id);
        renderTable();
    });

    pageEl.addEventListener('click', (e) => {
        const pgBtn = e.target.closest('[data-cemp-pg]');
        if (pgBtn && !pgBtn.disabled) {
            empPage = parseInt(pgBtn.dataset.cempPg, 10) || 1;
            renderTable();
            return;
        }

        const deptBtn = e.target.closest('[data-cemp-dept]');
        if (deptBtn) {
            activeDept = deptBtn.dataset.cempDept;
            empPage = 1;
            syncDeptUrl();
            renderTable();
            return;
        }

        const editBtn = e.target.closest('[data-cemp-edit]');
        if (editBtn) {
            openEmpModal(editBtn.dataset.cempEdit);
            return;
        }
    });

    // Lifecycle & quick actions inside Manage Employee modal
    document.getElementById('nv-cemp-lifecycle').addEventListener('click', (e) => {
        const rewardBtn = e.target.closest('[data-cemp-reward-id]');
        if (rewardBtn) {
            const emp = employees.find((x) => x.id === rewardBtn.dataset.cempRewardId);
            if (emp) launchRewardFlow([emp]);
            return;
        }

        const statusBtn = e.target.closest('[data-cemp-status-to]');
        if (statusBtn) {
            const id = statusBtn.dataset.cempId;
            const nextStatus = statusBtn.dataset.cempStatusTo;
            const emp = employees.find((x) => x.id === id);
            if (!emp || !VALID_STATUSES.includes(nextStatus) || emp.status === nextStatus) return;

            const prevStatus = emp.status;
            emp.status = nextStatus;
            window.nvCorpApi?.dispatch('employees.update_status', {
                id: emp.id,
                status: nextStatus,
                prev_status: prevStatus,
            }).catch((err) => { if (err?.message) toast(err.message, 'bad'); });

            empModal.hidden = true;
            editId = null;
            renderTable();
            toast(statusImpactMessage(emp, nextStatus, prevStatus), nextStatus === 'Active' ? undefined : 'warn');
            return;
        }

        const rmBtn = e.target.closest('[data-cemp-rm]');
        if (rmBtn) {
            const id = rmBtn.dataset.cempRm;
            const idx = employees.findIndex((x) => x.id === id);
            if (idx === -1) return;
            const emp = employees[idx];
            if (!window.confirm(`Permanently delete ${emp.name} (${emp.email})? This removes their record completely. To keep an archived record instead, click Cancel and leave them as Offboarded.`)) {
                return;
            }
            employees.splice(idx, 1);
            selectedIds.delete(emp.id);
            window.nvCorpApi?.dispatch('employees.remove', { id: emp.id, name: emp.name, dept: emp.dept })
                .catch((err) => { if (err?.message) toast(err.message, 'bad'); });
            empModal.hidden = true;
            editId = null;
            renderTable();
            toast(`${emp.name} permanently removed.`);
        }
    });

    renderTable();
})();
</script>
