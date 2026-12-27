<?php

declare(strict_types=1);
/**
 * Agent Branches, Staff, Permissions & Float Approvals (app/agent/pages/branches.php)
 * Consolidates 4 demo pages into tabs with Add Branch (#nv-abr-add-modal) & Add Staff (#nv-abr-stf-modal) modals.
 */
$defaultTab = 'branches';
if ($requestedSlug === 'branches/staff') $defaultTab = 'staff';
elseif ($requestedSlug === 'branches/permissions') $defaultTab = 'permissions';
elseif ($requestedSlug === 'branches/approvals') $defaultTab = 'approvals';
$rawTab = strtolower(trim((string) ($_GET['tab'] ?? $defaultTab)));
$activeTab = in_array($rawTab, ['branches', 'staff', 'permissions', 'approvals'], true) ? $rawTab : $defaultTab;

$pendingAllocs = array_values(array_filter($nvAgentAllocations, static fn($a) => $a['status'] === 'Awaiting approval'));
$permMatrix = $nvAgentBranchPermMatrix;
$curRate = (float) ($nvCurMeta['rate'] ?? 1);
$curSym  = (string) ($nvCurMeta['symbol'] ?? '$');
$curDec  = (int) ($nvCurMeta['decimals'] ?? 2);
?>

<div class="nv-ov" id="nv-abr-page">
    <nav class="nv-tabs" role="tablist" aria-label="Branch management">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'branches' ? ' is-active' : '' ?>" data-abr-tab="branches" role="tab">Branches <span class="nv-tabs__badge" id="nv-abr-bcnt"><?= count($nvAgentBranches) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'staff' ? ' is-active' : '' ?>" data-abr-tab="staff" role="tab">Branch staff <span class="nv-tabs__badge" id="nv-abr-scnt"><?= count($nvAgentStaff) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'permissions' ? ' is-active' : '' ?>" data-abr-tab="permissions" role="tab">Permissions</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'approvals' ? ' is-active' : '' ?>" data-abr-tab="approvals" role="tab">Float approvals <span class="nv-tabs__badge" id="nv-abr-pcnt"><?= count($pendingAllocs) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <div data-abr-panel="branches"<?= $activeTab === 'branches' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Branches</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Locations, managers, assigned float, and monthly sales.</p></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-abr-addopen" style="height:38px;padding:0 16px">+ Add branch</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Branch</th><th>Manager</th><th class="is-num">Staff</th><th class="is-num">Float</th><th class="is-num">Sales (30d)</th><th>Status</th></tr></thead>
                    <tbody id="nv-abr-bbody">
                        <?php foreach ($nvAgentBranches as $b): ?>
                            <tr>
                                <td data-label="Branch"><strong><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($b['id'] . ' · ' . $b['location'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Manager"><?= htmlspecialchars($b['manager'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Staff" class="is-num"><?= (int) $b['staff'] ?></td>
                                <td data-label="Float" class="is-num"><?= nv_fmt_local((float) $b['float_usd']) ?></td>
                                <td data-label="Sales (30d)" class="is-num"><strong><?= nv_fmt_local((float) $b['sales_30d']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-abr-panel="staff"<?= $activeTab === 'staff' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div><h2 class="nv-card__title" style="margin:0">Branch staff</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Tellers, supervisors, and daily selling limits.</p></div>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nv-abr-stfopen" style="height:38px;padding:0 16px">+ Add staff</button>
            </div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Name</th><th>Role</th><th>Branch</th><th class="is-num">Daily limit</th><th class="is-num">Sales (30d)</th><th>Status</th></tr></thead>
                    <tbody id="nv-abr-sbody">
                        <?php foreach ($nvAgentStaff as $st): ?>
                            <tr>
                                <td data-label="Name"><strong><?= htmlspecialchars($st['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($st['email'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Role"><span class="nv-muted"><?= htmlspecialchars($st['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Branch"><?= htmlspecialchars($st['branch'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Daily limit" class="is-num"><?= nv_fmt_local((float) $st['limit_usd']) ?></td>
                                <td data-label="Sales (30d)" class="is-num"><strong><?= nv_fmt_local((float) $st['sales_30d']) ?></strong></td>
                                <td data-label="Status"><span class="nv-pill <?= $st['status'] === 'Active' ? 'is-good' : 'is-warn' ?>"><?= htmlspecialchars($st['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-abr-panel="permissions"<?= $activeTab === 'permissions' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead"><h2 class="nv-card__title" style="margin:0">Role permission matrix</h2></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Capability</th><th style="text-align:center">Agent owner</th><th style="text-align:center">Branch manager</th><th style="text-align:center">Teller</th></tr></thead>
                    <tbody>
                        <?php foreach ($permMatrix as [$cap, $o, $m, $t]): ?>
                            <tr>
                                <td data-label="Capability"><strong><?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td data-label="Agent owner" style="text-align:center"><span class="nv-pill <?= $o ? 'is-good' : 'is-bad' ?>"><?= $o ? 'Allowed' : 'No' ?></span></td>
                                <td data-label="Branch manager" style="text-align:center"><span class="nv-pill <?= $m ? 'is-good' : 'is-info' ?>"><?= $m ? 'Allowed' : 'Restricted' ?></span></td>
                                <td data-label="Teller" style="text-align:center"><span class="nv-pill <?= $t ? 'is-good' : 'is-info' ?>"><?= $t ? 'Allowed' : 'Restricted' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div data-abr-panel="approvals"<?= $activeTab === 'approvals' ? '' : ' hidden' ?>>
        <section class="nv-card nv-card--flush">
            <div class="nv-tablehead">
                <div>
                    <h2 class="nv-card__title" style="margin:0">Pending float approvals</h2>
                    <p class="nv-muted" style="margin:2px 0 0;font-size:13px">Available float balance: <strong id="nv-abr-avail"><?= nv_fmt_local((float) $nvAgentProfile['float_avail_usd']) ?></strong></p>
                </div>
            </div>
            <div id="nv-abr-warn" hidden style="margin:0 20px 14px;padding:10px 12px;border-radius:10px;background:rgba(220,38,38,0.08);border:1px solid rgba(220,38,38,0.25);color:#B91C1C;font-size:12.5px;font-weight:600"></div>
            <div class="nv-table-wrap">
                <table class="nv-table nv-table--cards">
                    <thead><tr><th>Request</th><th>Requested by</th><th>Note</th><th class="is-num">Amount</th><th class="is-num">Decision</th></tr></thead>
                    <tbody>
                        <?php foreach ($nvAgentAllocations as $al): ?>
                            <tr data-abr-arow>
                                <td data-label="Request"><strong><?= htmlspecialchars($al['to'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:11.5px"><?= htmlspecialchars($al['id'] . ' · ' . $al['date'], ENT_QUOTES, 'UTF-8') ?></div></td>
                                <td data-label="Requested by"><?= htmlspecialchars($al['by'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td data-label="Note"><span class="nv-muted"><?= htmlspecialchars($al['note'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td data-label="Amount" class="is-num"><strong><?= nv_fmt_local((float) $al['usd']) ?></strong></td>
                                <td data-label="Decision" class="is-num" data-abr-acts>
                                    <?php if ($al['status'] === 'Awaiting approval'): ?>
                                        <button type="button" class="nv-pbtn nv-pbtn--add" data-abr-dec="Approved" data-ref="<?= htmlspecialchars($al['id'], ENT_QUOTES, 'UTF-8') ?>" data-to="<?= htmlspecialchars($al['to'], ENT_QUOTES, 'UTF-8') ?>" data-usd="<?= number_format((float) $al['usd'], 2, '.', '') ?>" style="height:32px;padding:0 12px;font-size:12px">Approve</button>
                                        <button type="button" class="nv-btn-ghost" data-abr-dec="Rejected" data-ref="<?= htmlspecialchars($al['id'], ENT_QUOTES, 'UTF-8') ?>" data-to="<?= htmlspecialchars($al['to'], ENT_QUOTES, 'UTF-8') ?>" data-usd="<?= number_format((float) $al['usd'], 2, '.', '') ?>" style="height:32px;padding:0 12px;font-size:12px;margin-left:6px">Reject</button>
                                    <?php else: ?>
                                        <span class="nv-pill <?= $al['status'] === 'Completed' ? 'is-good' : 'is-bad' ?>"><?= htmlspecialchars($al['status'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<!-- Add Branch Modal -->
<div class="nv-modal" id="nv-abr-add-modal" hidden>
    <div class="nv-modal__backdrop" data-abr-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-abr-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Add branch location</h3>
        <form id="nv-abr-addform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Branch name</label><input type="text" id="nv-abr-bname" class="nv-input" required placeholder="e.g. Victoria Island Hub"></div>
            <div><label class="nv-field__label">Street address</label><input type="text" id="nv-abr-bloc" class="nv-input" required placeholder="Adeola Odeku, VI"></div>
            <div><label class="nv-field__label">Manager name</label><input type="text" id="nv-abr-bmgr" class="nv-input" required placeholder="Tola Ade"></div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Create branch</button>
        </form>
    </div>
</div>

<!-- Add Staff Modal -->
<div class="nv-modal" id="nv-abr-stf-modal" hidden>
    <div class="nv-modal__backdrop" data-abr-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-abr-close>&times;</button>
        <h3 class="nv-modal__title" style="margin:0 0 12px">Add branch staff</h3>
        <form id="nv-abr-stfform" style="display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label">Full name</label><input type="text" id="nv-abr-sname" class="nv-input" required placeholder="e.g. Grace Eze"></div>
            <div><label class="nv-field__label">Email</label><input type="email" id="nv-abr-semail" class="nv-input" required placeholder="grace@kofi-agent.example"></div>
            <div class="nv-fgrid-2">
                <div><label class="nv-field__label">Role</label><select id="nv-abr-srole" class="nv-input"><option>Teller</option><option>Branch manager</option></select></div>
                <div><label class="nv-field__label">Daily limit (USD)</label><input type="number" id="nv-abr-slim" class="nv-input" value="500" min="50"></div>
            </div>
            <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:40px;justify-content:center">Send invite</button>
        </form>
    </div>
</div>

<script>
(() => {
    const curRate = <?= json_encode($curRate) ?>, curSym = <?= json_encode($curSym) ?>, curDec = <?= json_encode($curDec) ?>;
    const fmtLocal = (u) => curSym + (Number(u || 0) * curRate).toLocaleString(undefined, { minimumFractionDigits: curDec, maximumFractionDigits: curDec });
    const escHtml = (s) => String(s ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    let availFloatUsd = <?= json_encode((float) $nvAgentProfile['float_avail_usd']) ?>;
    const availEl = document.getElementById('nv-abr-avail');
    const warnEl = document.getElementById('nv-abr-warn');

    const tabs = Array.from(document.querySelectorAll('[data-abr-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-abr-panel]'));
    const line = document.querySelector('#nv-abr-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const act = document.querySelector('#nv-abr-page .nv-tabs__item.is-active');
    if (act) requestAnimationFrame(() => moveLine(act));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const k = t.dataset.abrTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.abrPanel !== k; });
    }));

    const bm = document.getElementById('nv-abr-add-modal'), sm = document.getElementById('nv-abr-stf-modal');
    document.querySelectorAll('[data-abr-close]').forEach((el) => el.addEventListener('click', () => { bm.hidden = true; sm.hidden = true; }));
    document.getElementById('nv-abr-addopen').addEventListener('click', () => { bm.hidden = false; });
    document.getElementById('nv-abr-stfopen').addEventListener('click', () => { sm.hidden = false; });

    document.getElementById('nv-abr-addform').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-abr-bname').value.trim();
        const loc = document.getElementById('nv-abr-bloc').value.trim();
        const mgr = document.getElementById('nv-abr-bmgr').value.trim();
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Branch"><strong>${escHtml(name)}</strong><div class="nv-muted" style="font-size:11.5px">BR-NEW · ${escHtml(loc)}</div></td><td data-label="Manager">${escHtml(mgr)}</td><td data-label="Staff" class="is-num">1</td><td data-label="Float" class="is-num">${escHtml(fmtLocal(0))}</td><td data-label="Sales (30d)" class="is-num"><strong>${escHtml(fmtLocal(0))}</strong></td><td data-label="Status"><span class="nv-pill is-good">Active</span></td>`;
        document.getElementById('nv-abr-bbody').prepend(tr);
        document.getElementById('nv-abr-bcnt').textContent = String(document.querySelectorAll('#nv-abr-bbody tr').length);
        e.target.reset();
        bm.hidden = true;
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('branches.create', { name, location: loc, manager: mgr }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Branch ${name} created.`);
    });

    document.getElementById('nv-abr-stfform').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('nv-abr-sname').value.trim();
        const email = document.getElementById('nv-abr-semail').value.trim();
        const role = document.getElementById('nv-abr-srole').value;
        const lim = Math.max(0, parseFloat(document.getElementById('nv-abr-slim').value) || 0);
        const tr = document.createElement('tr');
        tr.innerHTML = `<td data-label="Name"><strong>${escHtml(name)}</strong><div class="nv-muted" style="font-size:11.5px">${escHtml(email)}</div></td><td data-label="Role"><span class="nv-muted">${escHtml(role)}</span></td><td data-label="Branch">Ikeja Main</td><td data-label="Daily limit" class="is-num">${escHtml(fmtLocal(lim))}</td><td data-label="Sales (30d)" class="is-num"><strong>${escHtml(fmtLocal(0))}</strong></td><td data-label="Status"><span class="nv-pill is-warn">Invited</span></td>`;
        document.getElementById('nv-abr-sbody').prepend(tr);
        document.getElementById('nv-abr-scnt').textContent = String(document.querySelectorAll('#nv-abr-sbody tr').length);
        e.target.reset();
        sm.hidden = true;
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('branches.add_staff', { name, email, role, daily_limit_usd: lim }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(`Invited ${name} as ${role}.`);
    });

    document.querySelectorAll('[data-abr-dec]').forEach((btn) => btn.addEventListener('click', () => {
        const st = btn.dataset.abrDec;
        const ref = btn.dataset.ref;
        const to = btn.dataset.to || ref;
        const usd = Math.max(0, parseFloat(btn.dataset.usd || '0') || 0);

        if (st === 'Approved' && usd > availFloatUsd + 1e-6) {
            if (warnEl) {
                warnEl.hidden = false;
                warnEl.textContent = `Insufficient available float to approve ${ref} (${fmtLocal(usd)} needed, ${fmtLocal(availFloatUsd)} available).`;
            }
            if (window.nvToast) window.nvToast(`Insufficient float for ${ref}. Available: ${fmtLocal(availFloatUsd)}.`, 'bad');
            return;
        }
        if (warnEl) { warnEl.hidden = true; warnEl.textContent = ''; }
        if (st === 'Approved') {
            availFloatUsd = Math.max(0, availFloatUsd - usd);
            if (availEl) availEl.textContent = fmtLocal(availFloatUsd);
        }
        const cell = btn.closest('[data-abr-acts]');
        cell.innerHTML = `<span class="nv-pill ${st === 'Approved' ? 'is-good' : 'is-bad'}">${st}</span>`;
        const left = document.querySelectorAll('[data-abr-dec="Approved"]').length;
        document.getElementById('nv-abr-pcnt').textContent = String(left);
        if (window.nvAgentApi && typeof window.nvAgentApi.dispatch === 'function') {
            window.nvAgentApi.dispatch('branches.decide_approval', { ref, to, decision: st.toLowerCase(), amount_usd: usd }).catch(() => {});
        }
        if (window.nvToast) window.nvToast(st === 'Approved' ? `${ref} approved (${fmtLocal(usd)} deducted).` : `${ref} rejected.`);
    }));
})();
</script>
