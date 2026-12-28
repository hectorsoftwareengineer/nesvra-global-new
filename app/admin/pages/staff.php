<?php

declare(strict_types=1);
/**
 * Admin Staff Directory (app/admin/pages/staff.php)
 * Dedicated single-function view for internal administrator directory and staff invitations.
 */

$stE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$stProfile = nv_adm_get_profile();
$stCan = !empty($stProfile['permissions']['can_manage_staff']);
$stStaff = array_values(nv_adm_get_staff());

$stRoles = [
    'super_admin' => 'Super administrator',
    'finance'     => 'Finance manager',
    'operations'  => 'Operations agent',
    'support'     => 'Support agent',
    'compliance'  => 'Compliance officer',
    'content'     => 'Content editor',
    'read_only'   => 'Read only',
];

$stActive = 0;
$stMfaOk = 0;
foreach ($stStaff as $s) {
    if (strcasecmp((string) ($s['status'] ?? ''), 'Active') === 0) {
        $stActive++;
    }
    if (strcasecmp((string) ($s['mfa'] ?? ''), 'Enforced') === 0) {
        $stMfaOk++;
    }
}

$stPayload = ['canManage' => $stCan, 'staff' => $stStaff, 'roleKeys' => array_keys($stRoles)];
$stFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-st { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
.nv-adm-st-kgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.nv-adm-st-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-st-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-st-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-st-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--st-bg); color: var(--st-fg);
}
.nv-adm-st-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-st-kcard__val { display: block; margin-top: 10px; font-size: 25px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-st-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); }
.st-tone-blue    { --st-bg: rgba(43, 91, 255, 0.12);  --st-fg: #2b5bff; }
.st-tone-emerald { --st-bg: rgba(10, 143, 94, 0.12);  --st-fg: #0a8f5e; }
.st-tone-violet  { --st-bg: rgba(123, 92, 250, 0.13); --st-fg: #6d4aff; }
html[data-theme="dark"] .st-tone-blue    { --st-bg: rgba(96, 165, 250, 0.18); --st-fg: #93c5fd; }
html[data-theme="dark"] .st-tone-emerald { --st-bg: rgba(52, 211, 153, 0.18); --st-fg: #6ee7b7; }
html[data-theme="dark"] .st-tone-violet  { --st-bg: rgba(167, 139, 250, 0.18);--st-fg: #c4b5fd; }
.nv-adm-st-rbac {
    padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245, 158, 11, 0.35);
    background: rgba(245, 158, 11, 0.09); color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-st-rbac { background: rgba(245, 189, 92, 0.12); color: #f5bd5c; border-color: rgba(245, 189, 92, 0.32); }
.nv-adm-st .nv-table th:first-child, .nv-adm-st .nv-table td:first-child { padding-left: 20px; }
.nv-adm-st .nv-table th:last-child, .nv-adm-st .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-st button[disabled] { opacity: 0.45; cursor: not-allowed; }
.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 470px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-st-in, .nv-adm-st-sel { width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; }
html[data-theme="dark"] .nv-adm-st-in, html[data-theme="dark"] .nv-adm-st-sel { background: var(--nv-card-2); }
@media (max-width: 900px) { .nv-adm-st-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-st-kgrid { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-st">
    <?php if (!$stCan): ?>
        <div class="nv-adm-st-rbac">Read-only view for <strong><?= $stE($stProfile['role_label'] ?? 'Read only') ?></strong>. Inviting staff and role changes require Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-st-kgrid" aria-label="Staff KPIs">
        <article class="nv-adm-st-kcard st-tone-blue">
            <div class="nv-adm-st-kcard__top">
                <span class="nv-adm-st-kcard__lbl">Total staff</span>
                <span class="nv-adm-st-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            </div>
            <b class="nv-adm-st-kcard__val" id="st-kpi-total"><?= $stE(number_format(count($stStaff))) ?></b>
            <span class="nv-adm-st-kcard__sub">Internal administrator accounts</span>
        </article>
        <article class="nv-adm-st-kcard st-tone-emerald">
            <div class="nv-adm-st-kcard__top">
                <span class="nv-adm-st-kcard__lbl">Active admins</span>
                <span class="nv-adm-st-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <b class="nv-adm-st-kcard__val" id="st-kpi-active"><?= $stE(number_format($stActive)) ?></b>
            <span class="nv-adm-st-kcard__sub">Currently enabled seats</span>
        </article>
        <article class="nv-adm-st-kcard st-tone-violet">
            <div class="nv-adm-st-kcard__top">
                <span class="nv-adm-st-kcard__lbl">MFA enforced</span>
                <span class="nv-adm-st-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg></span>
            </div>
            <b class="nv-adm-st-kcard__val" id="st-kpi-mfa"><?= $stE(number_format($stMfaOk)) ?></b>
            <span class="nv-adm-st-kcard__sub">Mandatory 2FA policy active</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Internal administrators</h2>
                <small>All staff accounts enforce mandatory 2FA</small>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="st-inv-open" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$stCan ? ' disabled' : '' ?>>Invite staff</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID / Name</th>
                        <th>Role</th>
                        <th>MFA</th>
                        <th>Last seen</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="st-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-dm" id="st-modal" hidden role="dialog" aria-modal="true" aria-labelledby="st-m-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;gap:12px"><h3 id="st-m-title" style="margin:0;font-size:17px">Invite staff member</h3><button type="button" class="nv-pbtn nv-pbtn--ghost" id="st-m-close" style="height:29px;padding:0 11px;font-size:12px">Close</button></div>
        <form id="st-inv-form" style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Full name</label><input class="nv-adm-st-in" name="name" required placeholder="e.g. David Chen"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Work email</label><input class="nv-adm-st-in" name="email" type="email" required placeholder="name@nesvra.example"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Role</label>
                <select class="nv-adm-st-sel" name="role">
                    <?php foreach ($stRoles as $rk => $rl): ?><option value="<?= $stE($rk) ?>"><?= $stE($rl) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:4px"><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px">Send invite</button></div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($stPayload, $stFlags) ?>;
    const body = document.getElementById('st-body');
    const modal = document.getElementById('st-modal');
    function esc(v) { return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
    function updateKpis() {
        const list = data.staff || [];
        const active = list.filter((s) => String(s.status || '').toLowerCase() === 'active').length;
        const mfa = list.filter((s) => String(s.mfa || '').toLowerCase() === 'enforced').length;
        const elT = document.getElementById('st-kpi-total');
        const elA = document.getElementById('st-kpi-active');
        const elM = document.getElementById('st-kpi-mfa');
        if (elT) elT.textContent = list.length.toLocaleString();
        if (elA) elA.textContent = active.toLocaleString();
        if (elM) elM.textContent = mfa.toLocaleString();
    }
    function render() {
        body.innerHTML = '';
        (data.staff || []).forEach((s) => {
            const tr = document.createElement('tr');
            const mfaCls = String(s.mfa || '').toLowerCase() === 'enforced' ? 'is-good' : 'is-warn';
            const stCls = String(s.status || '').toLowerCase() === 'active' ? 'is-good' : 'is-info';
            tr.innerHTML =
                '<td data-label="ID / Name"><b class="nv-mono">' + esc(s.id) + '</b><div style="font-size:12px;color:var(--nv-muted)">' + esc(s.name) + ' &middot; ' + esc(s.email) + '</div></td>' +
                '<td data-label="Role"><span class="nv-pill is-info">' + esc(s.role) + '</span></td>' +
                '<td data-label="MFA"><span class="nv-pill ' + mfaCls + '">' + esc(s.mfa) + '</span></td>' +
                '<td data-label="Last seen">' + esc(s.last_seen) + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + stCls + '">' + esc(s.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 12px;font-size:12px"' + (!data.canManage ? ' disabled' : '') + '>Change role</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                window.nvAdminUi.openAuditReasonModal({
                    title: 'Update role for ' + s.name,
                    desc: 'Current role: ' + s.role + '. Enter justification to log role reassignment request.',
                    confirmLabel: 'Record update',
                    onConfirm: async (reason) => {
                        const res = await window.nvAdminApi.dispatch('staff.update_role', { id: s.id, role: s.role, reason });
                        if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                        window.nvAdminUi.toast('Role review recorded for ' + s.name + '.'); return true;
                    },
                });
            });
            body.appendChild(tr);
        });
    }
    document.getElementById('st-inv-open')?.addEventListener('click', () => { modal.hidden = false; });
    document.getElementById('st-m-close')?.addEventListener('click', () => { modal.hidden = true; });
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal && !modal.hidden) modal.hidden = true; });
    document.getElementById('st-inv-form')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(e.currentTarget);
        const name = String(fd.get('name') || '').trim();
        const email = String(fd.get('email') || '').trim();
        const role = String(fd.get('role') || 'read_only');
        const res = await window.nvAdminApi.dispatch('staff.invite', { name, email, role });
        if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Invite failed.'); return; }
        data.staff.push({ id: 'STF-0' + (data.staff.length + 1), name, email, role, mfa: 'Pending', last_seen: 'Invited', status: 'Invited' });
        e.currentTarget.reset(); modal.hidden = true; updateKpis(); render(); window.nvAdminUi.toast('Invited ' + name + ' (' + role + ').');
    });
    render();
})();
</script>
