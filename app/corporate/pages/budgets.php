<?php

declare(strict_types=1);
/**
 * Corporate Departments, Cost Centres & Monthly Budgets (app/corporate/pages/budgets.php)
 * 2 live tabs: Departments & cost centres | Monthly budgets & limits
 */
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? '')));
if ($rawTab === '') {
    $rawTab = ($requestedSlug === 'cost-centres') ? 'departments' : (($requestedSlug === 'budgets') ? 'budgets' : 'departments');
}
if ($rawTab === 'cost-centres') $rawTab = 'departments';
$activeTab = in_array($rawTab, ['departments', 'budgets'], true) ? $rawTab : 'departments';

$curRate   = (float) ($nvCurMeta['rate'] ?? 1);
$curSym    = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec    = (int) ($nvCurMeta['decimals'] ?? 2);
$ownerName = (string) ($nvCorpProfile['owner_name'] ?? 'Adaobi Nnaji');

$initBudgetSum = array_sum(array_column($nvCorpDepartments, 'budget_usd'));
$initSpentSum  = array_sum(array_column($nvCorpDepartments, 'spent_usd'));
$initRemSum    = $initBudgetSum - $initSpentSum;
$initUtilPct   = $initBudgetSum > 0 ? round(($initSpentSum / $initBudgetSum) * 100) : 0;

$seedAudit = $nvCorpBudgetAudit;
?>
<style>
.nv-cbud-cards { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: var(--nv-gap); }
@media (max-width: 900px) { .nv-cbud-cards { grid-template-columns: minmax(0, 1fr); } }
.nv-cbud-card { display: flex; flex-direction: column; gap: 12px; }
.nv-cbud-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
.nv-cbud-card__title { margin: 0; font-size: 16px; font-weight: 700; color: var(--nv-ink); }
.nv-cbud-card__meta { font-size: 12px; color: var(--nv-muted); margin-top: 2px; }
.nv-cbud-bar { height: 10px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; border: 1px solid var(--nv-line); }
.nv-cbud-bar__fill { height: 100%; border-radius: 999px; transition: width 0.25s ease; }
.nv-cbud-bar__fill.is-good { background: linear-gradient(90deg, #0A8F5E, #10B981); }
.nv-cbud-bar__fill.is-warn { background: linear-gradient(90deg, #D97706, #F59E0B); }
.nv-cbud-bar__fill.is-bad  { background: linear-gradient(90deg, #DC2626, #EF4444); }
.nv-cbud-figs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; padding: 10px 12px; border-radius: 12px; background: var(--nv-card-2); border: 1px solid var(--nv-line); font-size: 12px; }
@media (max-width: 480px) { .nv-cbud-figs { grid-template-columns: minmax(0, 1fr); } }
.nv-cbud-figs span { display: block; color: var(--nv-muted); font-size: 11px; margin-bottom: 2px; }
.nv-cbud-figs strong { font-size: 13px; color: var(--nv-ink); }
.nv-cbud-inline { display: flex; align-items: flex-end; gap: 10px; flex-wrap: wrap; padding-top: 4px; border-top: 1px dashed var(--nv-line-2); }
.nv-cbud-inline .nv-field { flex: 1 1 160px; }
.nv-cbud-err { font-size: 12px; color: #DC2626; font-weight: 600; margin-top: 2px; }
.nv-cbud-err[hidden] { display: none !important; }
.nv-cbud-invalid { border-color: #DC2626 !important; box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14) !important; }
.nv-cbud-compare { display: grid; grid-template-columns: 1fr auto 1fr; gap: 10px; align-items: center; padding: 14px; border-radius: 14px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin: 14px 0; text-align: center; }
.nv-cbud-compare small { display: block; font-size: 11px; color: var(--nv-muted); margin-bottom: 3px; }
.nv-cbud-compare strong { font-size: 18px; color: var(--nv-ink); }
.nv-cbud-delta { text-align: center; font-size: 12.5px; margin: -6px 0 14px; }
.nv-cbud-util-cell { display: flex; align-items: center; gap: 8px; }
.nv-cbud-mini-bar { width: 58px; height: 6px; border-radius: 999px; background: var(--nv-card-2); overflow: hidden; flex: 0 0 auto; }
.nv-cbud-mini-bar > div { height: 100%; border-radius: 999px; }
.nv-cbud-mini-bar > div.is-good { background: #0A8F5E; }
.nv-cbud-mini-bar > div.is-warn { background: #D97706; }
.nv-cbud-mini-bar > div.is-bad  { background: #DC2626; }
.nv-cbud-row-actions { display: inline-flex; align-items: center; justify-content: flex-end; gap: 6px; flex-wrap: wrap; }
.nv-cbud-roster-strip { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12.5px; color: var(--nv-muted); }
.nv-cbud-ros-head { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; padding-right: 32px; }
.nv-cbud-ros-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin: 14px 0 12px; }
.nv-cbud-ros-toolbar .nv-tablehead__search { flex: 1 1 220px; min-width: 0; }
.nv-cbud-ros-add { padding: 14px; border-radius: 14px; background: var(--nv-card-2); border: 1px solid var(--nv-line); margin-bottom: 12px; display: flex; flex-direction: column; gap: 10px; }
.nv-cbud-ros-add[hidden] { display: none !important; }
.nv-cbud-ros-add__head { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.nv-cbud-ros-add__head strong { font-size: 13px; color: var(--nv-ink); }
.nv-cbud-ros-scroll { max-height: 330px; overflow-y: auto; border: 1px solid var(--nv-line); border-radius: 12px; }
.nv-cbud-ros-list { display: flex; flex-direction: column; }
.nv-cbud-ros-item { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 14px; border-bottom: 1px solid var(--nv-line); }
.nv-cbud-ros-item:last-child { border-bottom: 0; }
.nv-cbud-ros-person { display: flex; align-items: center; gap: 11px; min-width: 0; flex: 1 1 auto; }
.nv-cbud-ros-avatar { width: 36px; height: 36px; border-radius: 50%; background: var(--nv-accent-soft, rgba(43, 91, 255, 0.12)); color: var(--nv-accent, #2B5BFF); font-size: 12px; font-weight: 800; display: grid; place-items: center; flex: 0 0 auto; letter-spacing: 0.02em; }
.nv-cbud-ros-meta { min-width: 0; }
.nv-cbud-ros-meta strong { display: block; font-size: 13.5px; color: var(--nv-ink); line-height: 1.25; }
.nv-cbud-ros-meta small { display: block; font-size: 12px; color: var(--nv-muted); margin-top: 2px; overflow-wrap: anywhere; }
.nv-cbud-ros-contact { display: flex; flex-direction: column; align-items: flex-end; gap: 3px; text-align: right; font-size: 12px; color: var(--nv-ink-2, var(--nv-ink)); flex: 0 0 auto; max-width: 240px; overflow-wrap: anywhere; }
.nv-cbud-ros-contact span { color: var(--nv-muted); font-size: 11.5px; }
.nv-cbud-ros-actions { display: flex; align-items: center; gap: 8px; flex: 0 0 auto; }
.nv-cbud-ros-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--nv-line); }
@media (max-width: 560px) {
    .nv-cbud-ros-item { flex-direction: column; align-items: flex-start; }
    .nv-cbud-ros-contact { align-items: flex-start; text-align: left; max-width: none; padding-left: 47px; }
    .nv-cbud-ros-actions { padding-left: 47px; }
}
</style>

<div class="nv-ov" id="nv-cbud-page">
    <section class="nv-tstats" aria-label="Budget summary metrics">
        <article class="nv-tstat">
            <span class="nv-tstat__ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg></span>
            <span class="nv-tstat__label">Total monthly budget</span>
            <span class="nv-tstat__v" id="nv-cbud-kpi-bud"><?= nv_fmt_local((float) $initBudgetSum) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-blue"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
            <span class="nv-tstat__label">Spent this month</span>
            <span class="nv-tstat__v" id="nv-cbud-kpi-spent"><?= nv_fmt_local((float) $initSpentSum) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-green"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polyline points="20 6 9 17 4 12"/></svg></span>
            <span class="nv-tstat__label">Remaining budget</span>
            <span class="nv-tstat__v" id="nv-cbud-kpi-rem"><?= nv_fmt_local((float) $initRemSum) ?></span>
        </article>
        <article class="nv-tstat">
            <span class="nv-tstat__ico is-violet"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg></span>
            <span class="nv-tstat__label">Overall utilization</span>
            <span class="nv-tstat__v" id="nv-cbud-kpi-util"><?= (int) $initUtilPct ?>%</span>
        </article>
    </section>

    <nav class="nv-tabs" role="tablist" aria-label="Departments and budgets navigation">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'departments' ? ' is-active' : '' ?>" data-cbud-tab="departments" role="tab" aria-selected="<?= $activeTab === 'departments' ? 'true' : 'false' ?>">
            Departments &amp; cost centres <span class="nv-tabs__badge" id="nv-cbud-dcnt"><?= count($nvCorpDepartments) ?></span>
        </button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'budgets' ? ' is-active' : '' ?>" data-cbud-tab="budgets" role="tab" aria-selected="<?= $activeTab === 'budgets' ? 'true' : 'false' ?>">
            Monthly budgets &amp; limits
        </button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Departments & Cost Centres -->
    <div data-cbud-panel="departments"<?= $activeTab === 'departments' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Departments &amp; cost centres</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Manage organisational units, assigned cost centres, department heads, and live employee counts.</p>
                </div>
                <div class="nv-tablehead__right">
                    <label class="nv-tablehead__search" aria-label="Search departments">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" id="nv-cbud-q" placeholder="Search name, code, head...">
                    </label>
                    <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cbud-open-add" style="height:38px;padding:0 16px;font-size:12.5px">+ Add department</button>
                </div>
            </div>

            <div class="nv-table-wrap" id="nv-cbud-tbl-wrap">
                <table class="nv-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Cost centre</th>
                            <th>Head</th>
                            <th class="is-num">Staff</th>
                            <th class="is-num">Budget</th>
                            <th class="is-num">Spent</th>
                            <th>Utilization %</th>
                            <th class="is-num">Action</th>
                        </tr>
                    </thead>
                    <tbody id="nv-cbud-tbody"></tbody>
                </table>
            </div>

            <div class="nv-empty" id="nv-cbud-empty" hidden>
                <span class="nv-empty__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <b>No departments found</b>
                <p>No department or cost centre matches your search query.</p>
                <button type="button" class="nv-btn-ghost" id="nv-cbud-reset-q" style="margin-top:8px">Clear search</button>
            </div>
        </section>
    </div>

    <!-- Tab 2: Monthly Budgets & Limits -->
    <div data-cbud-panel="budgets"<?= $activeTab === 'budgets' ? '' : ' hidden' ?>>
        <div style="display:flex;flex-direction:column;gap:var(--nv-gap)">
            <div class="nv-cbud-cards" id="nv-cbud-cards"></div>

            <section class="nv-card nv-card--flush">
                <div class="nv-tablehead">
                    <div>
                        <h2 class="nv-card__title" style="margin:0">Budget change audit log</h2>
                        <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Immutable trail of monthly limit adjustments and business justifications.</p>
                    </div>
                </div>
                <div class="nv-table-wrap">
                    <table class="nv-table nv-table--cards">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Department</th>
                                <th>Change</th>
                                <th class="is-num">Delta</th>
                                <th>Changed by</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody id="nv-cbud-audit-body"></tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- Add Department Modal -->
<div class="nv-modal" id="nv-cbud-add-modal" hidden>
    <div class="nv-modal__backdrop" data-cbud-close="add"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cbud-add-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cbud-close="add">&times;</button>
        <span class="nv-modal__cat">NEW DEPARTMENT</span>
        <h3 class="nv-modal__title" id="nv-cbud-add-title" style="margin:6px 0 14px">Add department &amp; cost centre</h3>
        <form id="nv-cbud-add-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-a-name">Department name <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-a-name" placeholder="e.g. Product Design" required>
                    <span class="nv-cbud-err" id="nv-cbud-ae-name" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-a-cc">Cost centre <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-a-cc" placeholder="e.g. CC-107" required>
                    <span class="nv-cbud-err" id="nv-cbud-ae-cc" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-a-head">Department head <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-a-head" placeholder="Full name" required>
                    <span class="nv-cbud-err" id="nv-cbud-ae-head" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label">Registered employees</label>
                    <div class="nv-input" style="display:flex;align-items:center;background:var(--nv-card-2);color:var(--nv-muted);font-size:12.5px">Derived from Employees directory</div>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-a-budget">Monthly budget (USD) <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="number" id="nv-cbud-a-budget" min="0.01" step="0.01" placeholder="e.g. 3000" required>
                    <span class="nv-cbud-err" id="nv-cbud-ae-budget" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-a-spent">Initial spent (USD)</label>
                    <input class="nv-input" type="number" id="nv-cbud-a-spent" min="0" step="0.01" value="0" placeholder="0.00">
                    <span class="nv-cbud-err" id="nv-cbud-ae-spent" hidden></span>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px">
                <button type="button" class="nv-btn-ghost" data-cbud-close="add" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Add department</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Department Modal -->
<div class="nv-modal" id="nv-cbud-edit-modal" hidden>
    <div class="nv-modal__backdrop" data-cbud-close="edit"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cbud-edit-title" style="max-width:500px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cbud-close="edit">&times;</button>
        <span class="nv-modal__cat" id="nv-cbud-edit-id">DPT-01</span>
        <h3 class="nv-modal__title" id="nv-cbud-edit-title" style="margin:6px 0 14px">Edit department</h3>
        <form id="nv-cbud-edit-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-e-name">Department name <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-e-name" required>
                    <span class="nv-cbud-err" id="nv-cbud-ee-name" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-e-cc">Cost centre <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-e-cc" required>
                    <span class="nv-cbud-err" id="nv-cbud-ee-cc" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-e-head">Department head <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-e-head" required>
                    <span class="nv-cbud-err" id="nv-cbud-ee-head" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label">Registered employees</label>
                    <div class="nv-input" id="nv-cbud-e-staff-summary" style="display:flex;align-items:center;background:var(--nv-card-2);color:var(--nv-muted);font-size:12.5px">0 registered</div>
                </div>
            </div>
            <div class="nv-field">
                <label class="nv-label" for="nv-cbud-e-budget">Monthly budget (USD) <span style="color:#DC2626">*</span></label>
                <input class="nv-input" type="number" id="nv-cbud-e-budget" min="0.01" step="0.01" required>
                <span class="nv-cbud-err" id="nv-cbud-ee-budget" hidden></span>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px;flex-wrap:wrap">
                <button type="button" class="nv-btn-ghost" id="nv-cbud-delete" style="height:38px;padding:0 14px;color:#DC2626;border-color:rgba(220,38,38,0.35)">Delete department</button>
                <div style="display:flex;gap:8px">
                    <button type="button" class="nv-btn-ghost" data-cbud-close="edit" style="height:38px;padding:0 14px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Save changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Department Roster Modal -->
<div class="nv-modal" id="nv-cbud-roster-modal" hidden>
    <div class="nv-modal__backdrop" data-cbud-close="roster"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cbud-ros-title" style="max-width:680px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cbud-close="roster">&times;</button>
        <div class="nv-cbud-ros-head">
            <span class="nv-pill is-info" id="nv-cbud-ros-cc">CC-101</span>
            <span class="nv-pill is-plain" id="nv-cbud-ros-count">0 people</span>
        </div>
        <h3 class="nv-modal__title" id="nv-cbud-ros-title" style="margin:8px 0 2px">Department roster</h3>
        <p class="nv-muted" id="nv-cbud-ros-sub" style="margin:0;font-size:12.5px">Registered employees assigned to this department.</p>

        <div class="nv-cbud-ros-toolbar">
            <label class="nv-tablehead__search" aria-label="Search employees in this department">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-cbud-ros-q" placeholder="Search name, title, email, phone...">
            </label>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-cbud-ros-add-toggle" aria-expanded="false" aria-controls="nv-cbud-ros-add-form" style="height:38px;padding:0 14px;font-size:12.5px">+ Add employee to this department</button>
        </div>

        <form id="nv-cbud-ros-add-form" class="nv-cbud-ros-add" novalidate hidden>
            <div class="nv-cbud-ros-add__head">
                <strong id="nv-cbud-ros-add-label">Quick add employee</strong>
                <button type="button" class="nv-btn-ghost" id="nv-cbud-ros-add-cancel" style="height:28px;padding:0 10px;font-size:11.5px">Cancel</button>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-r-name">Full name <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="text" id="nv-cbud-r-name" placeholder="e.g. Tolu Adeyemi" required style="height:38px">
                    <span class="nv-cbud-err" id="nv-cbud-re-name" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-r-email">Email <span style="color:#DC2626">*</span></label>
                    <input class="nv-input" type="email" id="nv-cbud-r-email" placeholder="name@northstar.example" required style="height:38px">
                    <span class="nv-cbud-err" id="nv-cbud-re-email" hidden></span>
                </div>
            </div>
            <div class="nv-fgrid-2">
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-r-phone">Phone</label>
                    <input class="nv-input" type="tel" id="nv-cbud-r-phone" placeholder="+234 803 000 0000" style="height:38px">
                    <span class="nv-cbud-err" id="nv-cbud-re-phone" hidden></span>
                </div>
                <div class="nv-field">
                    <label class="nv-label" for="nv-cbud-r-title">Job title</label>
                    <input class="nv-input" type="text" id="nv-cbud-r-title" placeholder="e.g. Account Executive" style="height:38px">
                    <span class="nv-cbud-err" id="nv-cbud-re-title" hidden></span>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 16px;font-size:12.5px">Save employee</button>
            </div>
        </form>

        <div class="nv-cbud-ros-scroll" id="nv-cbud-ros-wrap">
            <div class="nv-cbud-ros-list" id="nv-cbud-ros-list"></div>
        </div>

        <div class="nv-empty" id="nv-cbud-ros-empty" hidden style="padding:28px 16px;border:1px dashed var(--nv-line-2);border-radius:12px">
            <span class="nv-empty__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
            </span>
            <b id="nv-cbud-ros-empty-title">No employees registered</b>
            <p id="nv-cbud-ros-empty-msg">Add an employee above to register them in this department roster.</p>
            <button type="button" class="nv-btn-ghost" id="nv-cbud-ros-clear-q" hidden style="margin-top:8px;height:32px;padding:0 12px;font-size:12px">Clear search</button>
        </div>

        <div class="nv-cbud-ros-foot">
            <a class="nv-btn-ghost" id="nv-cbud-ros-manage" href="index.php?page=employees" style="height:36px;padding:0 14px;font-size:12.5px;display:inline-flex;align-items:center;text-decoration:none">Open in Employees &rarr;</a>
            <button type="button" class="nv-btn-ghost" data-cbud-close="roster" style="height:36px;padding:0 16px;font-size:12.5px">Close</button>
        </div>
    </div>
</div>

<!-- Confirm Monthly Budget Update Modal -->
<div class="nv-modal" id="nv-cbud-confirm-modal" hidden>
    <div class="nv-modal__backdrop" data-cbud-close="confirm"></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="nv-cbud-cfm-title" style="max-width:480px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-cbud-close="confirm">&times;</button>
        <span class="nv-modal__cat" id="nv-cbud-cfm-cc">CC-101</span>
        <h3 class="nv-modal__title" id="nv-cbud-cfm-title" style="margin:6px 0 4px">Confirm budget update</h3>
        <p class="nv-muted" id="nv-cbud-cfm-dept" style="margin:0;font-size:13px">Department</p>

        <div class="nv-cbud-compare">
            <div><small>Current budget</small><strong id="nv-cbud-cfm-old">-</strong></div>
            <span aria-hidden="true" style="font-size:18px;color:var(--nv-muted)">&rarr;</span>
            <div><small>New budget</small><strong id="nv-cbud-cfm-new">-</strong></div>
        </div>
        <div class="nv-cbud-delta" id="nv-cbud-cfm-delta"></div>

        <form id="nv-cbud-confirm-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div class="nv-field">
                <label class="nv-label" for="nv-cbud-c-reason">Reason for budget change <span style="color:#DC2626">*</span></label>
                <textarea class="nv-textarea" id="nv-cbud-c-reason" rows="3" placeholder="Provide approval reference or business justification..." required></textarea>
                <span class="nv-cbud-err" id="nv-cbud-ce-reason" hidden>A reason is required to update a monthly budget.</span>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" class="nv-btn-ghost" data-cbud-close="confirm" style="height:38px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">Confirm update</button>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate   = <?= json_encode($curRate) ?>;
    const curSym    = <?= json_encode($curSym) ?>;
    const curDec    = <?= json_encode($curDec) ?>;
    const ownerName = <?= json_encode($ownerName) ?>;
    const seedDepts = <?= json_encode($nvCorpDepartments, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const seedAudit = <?= json_encode($seedAudit, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let employees = <?= json_encode($nvCorpEmployees, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    const fmtLocal = (usd) => curSym + (Number(usd || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const nowStamp = () => {
        const d = new Date();
        return `${d.toLocaleString(undefined, { month: 'short' })} ${d.getDate()}, ${d.toLocaleString(undefined, { hour: 'numeric', minute: '2-digit' })}`;
    };
    const toast = (msg, tone) => { if (window.nvToast) window.nvToast(msg, tone); };

    let depts = seedDepts.map((d) => ({
        id: d.id,
        name: d.name,
        head: d.head,
        budget_usd: Number(d.budget_usd || 0),
        spent_usd: Number(d.spent_usd || 0),
        cc: d.cc,
    }));
    let auditLog = seedAudit.map((a) => ({ ...a }));
    let editId = null;
    let pendingUpdate = null;
    let rosterDeptName = null;

    function deptEmployees(deptName) {
        const key = String(deptName || '').trim().toLowerCase();
        return employees.filter((emp) => String(emp.dept || '').trim().toLowerCase() === key);
    }
    function deptStats(deptName) {
        const list = deptEmployees(deptName);
        let active = 0;
        let paused = 0;
        let offboarded = 0;
        list.forEach((emp) => {
            const st = String(emp.status || 'Active');
            if (st === 'Active') active += 1;
            else if (st === 'Paused') paused += 1;
            else if (st === 'Offboarded') offboarded += 1;
        });
        return { list, total: list.length, active, paused, offboarded };
    }
    function formatStaffLabel(total) {
        return `${total} ${total === 1 ? 'employee' : 'employees'}`;
    }
    function formatBreakdown(stats) {
        if (stats.total === 0) return '0 registered';
        const parts = [];
        if (stats.active > 0) parts.push(`${stats.active} active`);
        if (stats.paused > 0) parts.push(`${stats.paused} paused`);
        if (stats.offboarded > 0) parts.push(`${stats.offboarded} offboarded`);
        return parts.length > 0 ? parts.join(' \u00b7 ') : '0 registered';
    }
    function initials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
        if (parts.length === 0) return 'NV';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }
    function empStatusTone(status) {
        if (status === 'Active') return 'is-good';
        if (status === 'Paused') return 'is-warn';
        return 'nv-pill--plain';
    }

    function utilPct(d) {
        if (d.budget_usd <= 0) return d.spent_usd > 0 ? 100 : 0;
        return Math.round((d.spent_usd / d.budget_usd) * 100);
    }
    function utilTone(pct) {
        if (pct >= 90) return 'is-bad';
        if (pct >= 75) return 'is-warn';
        return 'is-good';
    }

    // Tabs
    const tabs = Array.from(document.querySelectorAll('[data-cbud-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-cbud-panel]'));
    const line = document.querySelector('#nv-cbud-page .nv-tabs__line');

    function moveLine(el) {
        if (!line || !el) return;
        line.style.width = el.offsetWidth + 'px';
        line.style.transform = 'translateX(' + el.offsetLeft + 'px)';
    }

    function setTab(key, pushUrl = true) {
        if (!['departments', 'budgets'].includes(key)) key = 'departments';
        tabs.forEach((t) => {
            const on = t.dataset.cbudTab === key;
            t.classList.toggle('is-active', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
            if (on) requestAnimationFrame(() => moveLine(t));
        });
        panels.forEach((p) => { p.hidden = p.dataset.cbudPanel !== key; });
        if (pushUrl) {
            const url = new URL(window.location.href);
            url.searchParams.set('page', 'budgets');
            url.searchParams.set('tab', key);
            window.history.replaceState({}, '', url.toString());
        }
    }

    tabs.forEach((t) => t.addEventListener('click', () => setTab(t.dataset.cbudTab)));
    window.addEventListener('resize', () => {
        const act = document.querySelector('#nv-cbud-page .nv-tabs__item.is-active');
        if (act) moveLine(act);
    });

    function renderKpis() {
        const totBud = depts.reduce((s, d) => s + d.budget_usd, 0);
        const totSpt = depts.reduce((s, d) => s + d.spent_usd, 0);
        const totRem = totBud - totSpt;
        const pct = totBud > 0 ? Math.round((totSpt / totBud) * 100) : 0;
        document.getElementById('nv-cbud-kpi-bud').textContent = fmtLocal(totBud);
        document.getElementById('nv-cbud-kpi-spent').textContent = fmtLocal(totSpt);
        const remEl = document.getElementById('nv-cbud-kpi-rem');
        remEl.textContent = totRem >= 0 ? fmtLocal(totRem) : `-${fmtLocal(Math.abs(totRem))}`;
        remEl.style.color = totRem < 0 ? '#DC2626' : '';
        document.getElementById('nv-cbud-kpi-util').textContent = `${pct}%`;
        document.getElementById('nv-cbud-dcnt').textContent = String(depts.length);
        const act = document.querySelector('#nv-cbud-page .nv-tabs__item.is-active');
        if (act) requestAnimationFrame(() => moveLine(act));
    }

    function renderDepartments() {
        const q = document.getElementById('nv-cbud-q').value.trim().toLowerCase();
        const rows = depts.filter((d) => !q || `${d.name} ${d.cc} ${d.head} ${d.id}`.toLowerCase().includes(q));
        const body = document.getElementById('nv-cbud-tbody');
        const wrap = document.getElementById('nv-cbud-tbl-wrap');
        const empty = document.getElementById('nv-cbud-empty');

        if (rows.length === 0) {
            body.innerHTML = '';
            wrap.hidden = true;
            empty.hidden = false;
            return;
        }
        wrap.hidden = false;
        empty.hidden = true;
        body.innerHTML = rows.map((d) => {
            const pct = utilPct(d);
            const tone = utilTone(pct);
            const barW = Math.min(100, Math.max(0, pct));
            const stats = deptStats(d.name);
            return `<tr>
                <td data-label="Department"><strong>${esc(d.name)}</strong><div class="nv-muted" style="font-size:11.5px">${esc(d.id)}</div></td>
                <td data-label="Cost centre"><code>${esc(d.cc)}</code></td>
                <td data-label="Head">${esc(d.head)}</td>
                <td data-label="Staff" class="is-num"><strong>${formatStaffLabel(stats.total)}</strong><div class="nv-muted" style="font-size:11px">${esc(formatBreakdown(stats))}</div></td>
                <td data-label="Budget" class="is-num">${fmtLocal(d.budget_usd)}</td>
                <td data-label="Spent" class="is-num"><strong>${fmtLocal(d.spent_usd)}</strong></td>
                <td data-label="Utilization %">
                    <div class="nv-cbud-util-cell">
                        <div class="nv-cbud-mini-bar"><div class="${tone}" style="width:${barW}%"></div></div>
                        <span class="nv-pill ${tone}">${pct}%</span>
                    </div>
                </td>
                <td data-label="Action" class="is-num">
                    <div class="nv-cbud-row-actions">
                        <button type="button" class="nv-btn-ghost" data-cbud-roster="${esc(d.name)}" style="height:32px;padding:0 11px;font-size:12px">View people (${stats.total})</button>
                        <button type="button" class="nv-btn-ghost" data-cbud-edit="${esc(d.id)}" style="height:32px;padding:0 12px;font-size:12px">Edit</button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }

    function renderBudgetCards() {
        const grid = document.getElementById('nv-cbud-cards');
        grid.innerHTML = depts.map((d) => {
            const pct = utilPct(d);
            const tone = utilTone(pct);
            const barW = Math.min(100, Math.max(0, pct));
            const rem = d.budget_usd - d.spent_usd;
            const remLbl = rem >= 0 ? fmtLocal(rem) : `Over ${fmtLocal(Math.abs(rem))}`;
            const stats = deptStats(d.name);
            const liveLine = stats.total === 0 ? '0 employees \u00b7 0 registered' : `${formatStaffLabel(stats.total)} \u00b7 ${formatBreakdown(stats)}`;
            return `<article class="nv-card nv-cbud-card" data-cbud-card="${esc(d.id)}">
                <div class="nv-cbud-card__head">
                    <div>
                        <h3 class="nv-cbud-card__title">${esc(d.name)}</h3>
                        <div class="nv-cbud-card__meta"><code>${esc(d.cc)}</code> &middot; Head: ${esc(d.head)}</div>
                    </div>
                    <span class="nv-pill ${tone}">${pct}% used</span>
                </div>
                <div class="nv-cbud-bar" role="progressbar" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100" aria-label="${esc(d.name)} budget utilization">
                    <div class="nv-cbud-bar__fill ${tone}" style="width:${barW}%"></div>
                </div>
                <div class="nv-cbud-figs">
                    <div><span>Monthly budget</span><strong>${fmtLocal(d.budget_usd)}</strong></div>
                    <div><span>Spent</span><strong>${fmtLocal(d.spent_usd)}</strong></div>
                    <div><span>Remaining</span><strong style="color:${rem < 0 ? '#DC2626' : '#0A8F5E'}">${remLbl}</strong></div>
                </div>
                <div class="nv-cbud-roster-strip">
                    <span>${esc(liveLine)}</span>
                    <button type="button" class="nv-btn-ghost" data-cbud-roster="${esc(d.name)}" style="height:30px;padding:0 12px;font-size:12px">View people (${stats.total})</button>
                </div>
                <div class="nv-cbud-inline">
                    <div class="nv-field">
                        <label class="nv-label" for="nv-cbud-inp-${esc(d.id)}">New monthly budget (USD)</label>
                        <input class="nv-input" type="number" id="nv-cbud-inp-${esc(d.id)}" data-cbud-newinp="${esc(d.id)}" min="0.01" step="0.01" value="${d.budget_usd.toFixed(2)}" style="height:40px">
                    </div>
                    <button type="button" class="nv-pbtn nv-pbtn--add" data-cbud-upd="${esc(d.id)}" style="height:40px;padding:0 16px;font-size:12.5px">Update budget</button>
                </div>
            </article>`;
        }).join('');
    }

    function renderAudit() {
        const body = document.getElementById('nv-cbud-audit-body');
        body.innerHTML = auditLog.map((a) => {
            const delta = a.new_usd - a.old_usd;
            const dCls = delta >= 0 ? '#0A8F5E' : '#DC2626';
            const dSign = delta >= 0 ? '+' : '-';
            return `<tr>
                <td data-label="Date"><span class="nv-muted">${esc(a.date)}</span><div style="font-family:var(--nv-mono);font-size:11px;color:var(--nv-muted)">${esc(a.id)}</div></td>
                <td data-label="Department"><strong>${esc(a.dept)}</strong><div class="nv-muted" style="font-size:11.5px"><code>${esc(a.cc)}</code></div></td>
                <td data-label="Change">${fmtLocal(a.old_usd)} <span class="nv-muted">&rarr;</span> <strong>${fmtLocal(a.new_usd)}</strong></td>
                <td data-label="Delta" class="is-num"><strong style="color:${dCls}">${dSign}${fmtLocal(Math.abs(delta))}</strong></td>
                <td data-label="Changed by">${esc(a.by)}</td>
                <td data-label="Reason"><span class="nv-muted" style="font-size:12.5px">${esc(a.reason)}</span></td>
            </tr>`;
        }).join('');
    }

    function renderAll() {
        renderKpis();
        renderDepartments();
        renderBudgetCards();
        renderAudit();
    }

    function pushAudit(dept, oldUsd, newUsd, reason) {
        const maxNum = auditLog.reduce((mx, a) => {
            const m = /^BAL-(\d+)$/.exec(a.id);
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 102);
        auditLog.unshift({
            id: `BAL-${maxNum + 1}`,
            date: nowStamp(),
            dept: dept.name,
            cc: dept.cc,
            old_usd: oldUsd,
            new_usd: newUsd,
            by: ownerName,
            reason,
        });
    }

    // Search
    document.getElementById('nv-cbud-q').addEventListener('input', renderDepartments);
    document.getElementById('nv-cbud-reset-q').addEventListener('click', () => {
        document.getElementById('nv-cbud-q').value = '';
        renderDepartments();
    });

    // Modals helper
    const addModal     = document.getElementById('nv-cbud-add-modal');
    const editModal    = document.getElementById('nv-cbud-edit-modal');
    const confirmModal = document.getElementById('nv-cbud-confirm-modal');
    const rosterModal  = document.getElementById('nv-cbud-roster-modal');

    function closeModal(which) {
        if (which === 'add') addModal.hidden = true;
        if (which === 'edit') { editModal.hidden = true; editId = null; }
        if (which === 'confirm') { confirmModal.hidden = true; pendingUpdate = null; }
        if (which === 'roster') {
            rosterModal.hidden = true;
            rosterDeptName = null;
            toggleRosterAddForm(false);
        }
    }
    document.querySelectorAll('[data-cbud-close]').forEach((el) => el.addEventListener('click', () => closeModal(el.dataset.cbudClose)));
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (!rosterModal.hidden) closeModal('roster');
        else if (!confirmModal.hidden) closeModal('confirm');
        else if (!editModal.hidden) closeModal('edit');
        else if (!addModal.hidden) closeModal('add');
    });

    function clearErrs(prefix, fields) {
        fields.forEach((f) => {
            const inp = document.getElementById(`nv-cbud-${prefix[0]}-${f}`);
            const err = document.getElementById(`nv-cbud-${prefix}-${f}`);
            if (inp) inp.classList.remove('nv-cbud-invalid');
            if (err) { err.hidden = true; err.textContent = ''; }
        });
    }
    function setErr(prefix, field, msg) {
        const inp = document.getElementById(`nv-cbud-${prefix[0]}-${field}`);
        const err = document.getElementById(`nv-cbud-${prefix}-${field}`);
        if (inp) inp.classList.add('nv-cbud-invalid');
        if (err) { err.hidden = false; err.textContent = msg; }
        return inp;
    }

    // Add Department
    document.getElementById('nv-cbud-open-add').addEventListener('click', () => {
        document.getElementById('nv-cbud-add-form').reset();
        document.getElementById('nv-cbud-a-spent').value = '0';
        const nextNum = 101 + depts.length;
        document.getElementById('nv-cbud-a-cc').value = `CC-${nextNum}`;
        clearErrs('ae', ['name', 'cc', 'head', 'budget', 'spent']);
        addModal.hidden = false;
        document.getElementById('nv-cbud-a-name').focus();
    });

    document.getElementById('nv-cbud-add-form').addEventListener('submit', (e) => {
        e.preventDefault();
        clearErrs('ae', ['name', 'cc', 'head', 'budget', 'spent']);
        const name = document.getElementById('nv-cbud-a-name').value.trim();
        const cc = document.getElementById('nv-cbud-a-cc').value.trim().toUpperCase();
        const head = document.getElementById('nv-cbud-a-head').value.trim();
        const budget = Number(document.getElementById('nv-cbud-a-budget').value);
        const spent = Number(document.getElementById('nv-cbud-a-spent').value || 0);

        let firstBad = null;
        const bad = (f, m) => { const el = setErr('ae', f, m); if (!firstBad) firstBad = el; };

        if (!name) bad('name', 'Department name is required.');
        else if (depts.some((d) => d.name.toLowerCase() === name.toLowerCase())) bad('name', 'Department name already exists.');
        if (!cc) bad('cc', 'Cost centre code is required.');
        else if (depts.some((d) => d.cc.toLowerCase() === cc.toLowerCase())) bad('cc', 'Cost centre already exists.');
        if (!head) bad('head', 'Department head is required.');
        if (!Number.isFinite(budget) || budget <= 0) bad('budget', 'Budget must be greater than 0.');
        if (!Number.isFinite(spent) || spent < 0) bad('spent', 'Spent cannot be negative.');

        if (firstBad) {
            firstBad.focus();
            toast('Please review the highlighted department fields.', 'bad');
            return;
        }

        const maxNum = depts.reduce((mx, d) => {
            const m = /^DPT-(\d+)$/.exec(d.id);
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 6);
        const id = `DPT-${String(maxNum + 1).padStart(2, '0')}`;

        const newDept = { id, name, cc, head, budget_usd: Math.round(budget * 100) / 100, spent_usd: Math.round(spent * 100) / 100 };
        depts.push(newDept);
        window.nvCorpApi?.dispatch('budgets.create', { ...newDept, staff: deptStats(name).total })?.catch((err) => toast(err?.message || 'Could not create department.', 'bad'));
        closeModal('add');
        renderAll();
        toast(`${name} (${cc}) added.`);
    });

    // Department Roster Modal logic
    const rosSearch     = document.getElementById('nv-cbud-ros-q');
    const rosList       = document.getElementById('nv-cbud-ros-list');
    const rosWrap       = document.getElementById('nv-cbud-ros-wrap');
    const rosEmpty      = document.getElementById('nv-cbud-ros-empty');
    const rosEmptyTitle = document.getElementById('nv-cbud-ros-empty-title');
    const rosEmptyMsg   = document.getElementById('nv-cbud-ros-empty-msg');
    const rosClearQ     = document.getElementById('nv-cbud-ros-clear-q');
    const rosAddForm    = document.getElementById('nv-cbud-ros-add-form');
    const rosAddToggle  = document.getElementById('nv-cbud-ros-add-toggle');

    function toggleRosterAddForm(show) {
        rosAddForm.hidden = !show;
        rosAddToggle.setAttribute('aria-expanded', show ? 'true' : 'false');
        if (show) {
            clearErrs('re', ['name', 'email', 'phone', 'title']);
            rosAddForm.reset();
            document.getElementById('nv-cbud-r-name').focus();
        }
    }

    function renderRosterModal() {
        if (!rosterDeptName) return;
        const deptObj = depts.find((d) => d.name.toLowerCase() === rosterDeptName.toLowerCase());
        const stats = deptStats(rosterDeptName);
        const deptPeople = stats.list;
        const q = rosSearch.value.trim().toLowerCase();
        const filtered = deptPeople.filter((emp) => {
            if (!q) return true;
            return `${emp.name} ${emp.title} ${emp.email} ${emp.phone} ${emp.id} ${emp.status}`.toLowerCase().includes(q);
        });

        document.getElementById('nv-cbud-ros-title').textContent = `${rosterDeptName} roster`;
        document.getElementById('nv-cbud-ros-cc').textContent = deptObj ? deptObj.cc : 'DEPT';
        document.getElementById('nv-cbud-ros-count').textContent = formatStaffLabel(stats.total);
        document.getElementById('nv-cbud-ros-sub').textContent = deptObj
            ? `Head: ${deptObj.head} \u00b7 ${formatBreakdown(stats)}.`
            : `Registered employees assigned to this department \u00b7 ${formatBreakdown(stats)}.`;
        document.getElementById('nv-cbud-ros-add-label').textContent = `Add employee to ${rosterDeptName}`;
        document.getElementById('nv-cbud-ros-manage').href = `index.php?page=employees&dept=${encodeURIComponent(rosterDeptName)}`;

        if (filtered.length === 0) {
            rosList.innerHTML = '';
            rosWrap.hidden = true;
            rosEmpty.hidden = false;
            if (deptPeople.length === 0) {
                rosEmptyTitle.textContent = 'No employees registered yet';
                rosEmptyMsg.textContent = `No one is registered under ${rosterDeptName}. Use "+ Add employee to this department" to add someone now.`;
                rosClearQ.hidden = true;
            } else {
                rosEmptyTitle.textContent = 'No matching employees';
                rosEmptyMsg.textContent = 'No employee matches your search query in this department.';
                rosClearQ.hidden = false;
            }
            return;
        }

        rosWrap.hidden = false;
        rosEmpty.hidden = true;
        rosList.innerHTML = filtered.map((emp) => {
            const st = emp.status || 'Active';
            const tone = empStatusTone(st);
            const toggleBtn = st === 'Active'
                ? `<button type="button" class="nv-btn-ghost" data-cbud-emp-toggle="${esc(emp.id)}" data-next-status="Paused" style="height:28px;padding:0 10px;font-size:11.5px">Pause</button>`
                : (st === 'Paused'
                    ? `<button type="button" class="nv-btn-ghost" data-cbud-emp-toggle="${esc(emp.id)}" data-next-status="Active" style="height:28px;padding:0 10px;font-size:11.5px">Reactivate</button>`
                    : '');
            return `<div class="nv-cbud-ros-item">
                <div class="nv-cbud-ros-person">
                    <span class="nv-cbud-ros-avatar" aria-hidden="true">${esc(initials(emp.name))}</span>
                    <div class="nv-cbud-ros-meta">
                        <strong>${esc(emp.name)}</strong>
                        <small>${esc(emp.title || 'Team member')} &middot; <span style="font-family:var(--nv-mono);font-size:11px">${esc(emp.id)}</span></small>
                    </div>
                </div>
                <div class="nv-cbud-ros-contact">
                    <div>${esc(emp.email || 'No email')}</div>
                    <span>${esc(emp.phone || 'No phone')}</span>
                </div>
                <div class="nv-cbud-ros-actions">
                    ${toggleBtn}
                    <span class="nv-pill ${tone}">${esc(st)}</span>
                </div>
            </div>`;
        }).join('');
    }

    rosList.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-cbud-emp-toggle]');
        if (!btn) return;
        const empId = btn.dataset.cbudEmpToggle;
        const nextStatus = btn.dataset.nextStatus;
        const emp = employees.find((x) => x.id === empId);
        if (!emp || (nextStatus !== 'Active' && nextStatus !== 'Paused')) return;
        const prevStatus = emp.status || 'Active';
        if (prevStatus === nextStatus) return;
        emp.status = nextStatus;
        window.nvCorpApi?.dispatch('employees.update_status', {
            id: emp.id,
            status: nextStatus,
            prev_status: prevStatus,
        })?.catch((err) => toast(err?.message || 'Could not update employee status.', 'bad'));
        renderAll();
        renderRosterModal();
        toast(
            nextStatus === 'Paused'
                ? `${emp.name} paused and excluded from new rewards.`
                : `${emp.name} reactivated and eligible for rewards.`,
            nextStatus === 'Paused' ? 'warn' : 'good'
        );
    });

    function openRosterModal(deptName) {
        rosterDeptName = deptName;
        rosSearch.value = '';
        toggleRosterAddForm(false);
        renderRosterModal();
        rosterModal.hidden = false;
        rosSearch.focus();
    }

    rosSearch.addEventListener('input', renderRosterModal);
    rosClearQ.addEventListener('click', () => {
        rosSearch.value = '';
        renderRosterModal();
        rosSearch.focus();
    });
    rosAddToggle.addEventListener('click', () => toggleRosterAddForm(rosAddForm.hidden));
    document.getElementById('nv-cbud-ros-add-cancel').addEventListener('click', () => toggleRosterAddForm(false));

    rosAddForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!rosterDeptName) return;
        clearErrs('re', ['name', 'email', 'phone', 'title']);

        const name  = document.getElementById('nv-cbud-r-name').value.trim();
        const email = document.getElementById('nv-cbud-r-email').value.trim().toLowerCase();
        const phone = document.getElementById('nv-cbud-r-phone').value.trim();
        const title = document.getElementById('nv-cbud-r-title').value.trim() || 'Team member';

        let firstBad = null;
        const bad = (f, m) => { const el = setErr('re', f, m); if (!firstBad) firstBad = el; };

        if (!name) bad('name', 'Full name is required.');
        if (!email) bad('email', 'Email address is required.');
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) bad('email', 'Enter a valid email address.');
        else if (employees.some((emp) => String(emp.email || '').toLowerCase() === email)) bad('email', 'An employee with this email already exists.');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted employee fields.', 'bad');
            return;
        }

        const maxNum = employees.reduce((mx, emp) => {
            const m = /^EMP-(\d+)$/.exec(String(emp.id || ''));
            return m ? Math.max(mx, parseInt(m[1], 10)) : mx;
        }, 100);
        const today = new Date().toISOString().slice(0, 10);
        const payload = {
            id: `EMP-${maxNum + 1}`,
            name,
            email,
            phone,
            dept: rosterDeptName,
            title,
            birthday: '',
            start_date: today,
            status: 'Active',
        };
        employees.push(payload);
        window.nvCorpApi?.dispatch('employees.create', payload)?.catch((err) => toast(err?.message || 'Could not add employee.', 'bad'));
        toggleRosterAddForm(false);
        renderAll();
        renderRosterModal();
        toast(`${name} added to ${rosterDeptName}.`, 'good');
    });

    // Edit Department & Roster clicks
    document.getElementById('nv-cbud-page').addEventListener('click', (e) => {
        const rb = e.target.closest('[data-cbud-roster]');
        if (rb) {
            openRosterModal(rb.dataset.cbudRoster);
            return;
        }

        const eb = e.target.closest('[data-cbud-edit]');
        if (eb) {
            const d = depts.find((x) => x.id === eb.dataset.cbudEdit);
            if (!d) return;
            editId = d.id;
            clearErrs('ee', ['name', 'cc', 'head', 'budget']);
            const stats = deptStats(d.name);
            document.getElementById('nv-cbud-edit-id').textContent = d.id;
            document.getElementById('nv-cbud-e-name').value = d.name;
            document.getElementById('nv-cbud-e-cc').value = d.cc;
            document.getElementById('nv-cbud-e-head').value = d.head;
            document.getElementById('nv-cbud-e-staff-summary').textContent = stats.total === 0 ? '0 registered' : `${formatStaffLabel(stats.total)} \u00b7 ${formatBreakdown(stats)}`;
            document.getElementById('nv-cbud-e-budget').value = d.budget_usd.toFixed(2);
            editModal.hidden = false;
            document.getElementById('nv-cbud-e-name').focus();
            return;
        }

        const ub = e.target.closest('[data-cbud-upd]');
        if (ub) {
            const id = ub.dataset.cbudUpd;
            const d = depts.find((x) => x.id === id);
            if (!d) return;
            const inp = document.querySelector(`[data-cbud-newinp="${CSS.escape(id)}"]`);
            const newUsd = Number(inp ? inp.value : 0);
            if (!Number.isFinite(newUsd) || newUsd <= 0) {
                if (inp) { inp.classList.add('nv-cbud-invalid'); inp.focus(); }
                toast('Enter a valid positive monthly budget in USD.', 'bad');
                return;
            }
            if (Math.abs(newUsd - d.budget_usd) < 0.005) {
                toast('Enter a different amount to update the budget.', 'warn');
                if (inp) inp.focus();
                return;
            }
            if (inp) inp.classList.remove('nv-cbud-invalid');

            pendingUpdate = { id: d.id, oldUsd: d.budget_usd, newUsd: Math.round(newUsd * 100) / 100 };
            const delta = pendingUpdate.newUsd - d.budget_usd;
            const newPct = pendingUpdate.newUsd > 0 ? Math.round((d.spent_usd / pendingUpdate.newUsd) * 100) : 0;

            document.getElementById('nv-cbud-cfm-cc').textContent = d.cc;
            document.getElementById('nv-cbud-cfm-dept').textContent = `${d.name} (Head: ${d.head})`;
            document.getElementById('nv-cbud-cfm-old').textContent = fmtLocal(d.budget_usd);
            document.getElementById('nv-cbud-cfm-new').textContent = fmtLocal(pendingUpdate.newUsd);
            document.getElementById('nv-cbud-cfm-delta').innerHTML = `<span style="font-weight:700;color:${delta >= 0 ? '#0A8F5E' : '#DC2626'}">${delta >= 0 ? '+' : '-'}${fmtLocal(Math.abs(delta))}</span> <span class="nv-muted">&middot; Projected utilization: <strong>${newPct}%</strong></span>`;
            document.getElementById('nv-cbud-c-reason').value = '';
            clearErrs('ce', ['reason']);
            confirmModal.hidden = false;
            document.getElementById('nv-cbud-c-reason').focus();
        }
    });

    document.getElementById('nv-cbud-edit-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const d = depts.find((x) => x.id === editId);
        if (!d) return;
        clearErrs('ee', ['name', 'cc', 'head', 'budget']);

        const name = document.getElementById('nv-cbud-e-name').value.trim();
        const cc = document.getElementById('nv-cbud-e-cc').value.trim().toUpperCase();
        const head = document.getElementById('nv-cbud-e-head').value.trim();
        const budget = Number(document.getElementById('nv-cbud-e-budget').value);

        let firstBad = null;
        const bad = (f, m) => { const el = setErr('ee', f, m); if (!firstBad) firstBad = el; };

        if (!name) bad('name', 'Department name is required.');
        else if (depts.some((x) => x.id !== d.id && x.name.toLowerCase() === name.toLowerCase())) bad('name', 'Department name already exists.');
        if (!cc) bad('cc', 'Cost centre code is required.');
        else if (depts.some((x) => x.id !== d.id && x.cc.toLowerCase() === cc.toLowerCase())) bad('cc', 'Cost centre already exists.');
        if (!head) bad('head', 'Department head is required.');
        if (!Number.isFinite(budget) || budget <= 0) bad('budget', 'Budget must be greater than 0.');

        if (firstBad) {
            firstBad.focus();
            toast('Please fix the highlighted fields.', 'bad');
            return;
        }

        const oldName = d.name;
        const oldBud = d.budget_usd;
        const newBud = Math.round(budget * 100) / 100;
        d.name = name;
        d.cc = cc;
        d.head = head;
        d.budget_usd = newBud;
        if (oldName && oldName.toLowerCase() !== name.toLowerCase()) {
            employees.forEach((emp) => {
                if (String(emp.dept || '').toLowerCase() === oldName.toLowerCase()) emp.dept = name;
            });
        }
        if (Math.abs(newBud - oldBud) >= 0.005) {
            pushAudit(d, oldBud, newBud, 'Updated via department edit form.');
        }
        window.nvCorpApi?.dispatch('budgets.update', {
            id: d.id,
            name: d.name,
            cc: d.cc,
            head: d.head,
            staff: deptStats(d.name).total,
            old_budget_usd: oldBud,
            budget_usd: d.budget_usd,
            reason: Math.abs(newBud - oldBud) >= 0.005 ? 'Updated via department edit form.' : 'Department metadata update.',
        })?.catch((err) => toast(err?.message || 'Could not update department.', 'bad'));

        closeModal('edit');
        renderAll();
        toast(`${d.name} updated.`);
    });

    // Delete Department
    document.getElementById('nv-cbud-delete').addEventListener('click', () => {
        const d = depts.find((x) => x.id === editId);
        if (!d) return;
        if (!window.confirm(`Delete ${d.name} (${d.cc})?`)) return;
        depts = depts.filter((x) => x.id !== d.id);
        window.nvCorpApi?.dispatch('budgets.delete', { id: d.id, name: d.name, cc: d.cc })?.catch((err) => toast(err?.message || 'Could not delete department.', 'bad'));
        closeModal('edit');
        renderAll();
        toast(`${d.name} (${d.cc}) deleted.`, 'warn');
    });

    // Confirm Monthly Budget Update
    document.getElementById('nv-cbud-c-reason').addEventListener('input', () => clearErrs('ce', ['reason']));
    document.getElementById('nv-cbud-confirm-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!pendingUpdate) return;
        const reason = document.getElementById('nv-cbud-c-reason').value.trim();
        if (!reason) {
            const el = setErr('ce', 'reason', 'A reason is required to update a monthly budget.');
            if (el) el.focus();
            toast('Please enter a reason for the budget change.', 'bad');
            return;
        }
        const d = depts.find((x) => x.id === pendingUpdate.id);
        if (!d) return;
        const oldUsd = d.budget_usd;
        d.budget_usd = pendingUpdate.newUsd;
        pushAudit(d, oldUsd, d.budget_usd, reason);
        window.nvCorpApi?.dispatch('budgets.update', {
            id: d.id,
            name: d.name,
            cc: d.cc,
            old_budget_usd: oldUsd,
            budget_usd: d.budget_usd,
            reason,
        })?.catch((err) => toast(err?.message || 'Could not update monthly budget.', 'bad'));

        closeModal('confirm');
        renderAll();
        toast(`${d.name} monthly budget updated to ${fmtLocal(d.budget_usd)}.`);
    });

    // Initial render
    renderAll();
    const initAct = document.querySelector('#nv-cbud-page .nv-tabs__item.is-active');
    if (initAct) requestAnimationFrame(() => moveLine(initAct));
})();
</script>
