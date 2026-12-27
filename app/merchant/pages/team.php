<?php

declare(strict_types=1);
/**
 * Merchant Team & Permissions (app/merchant/pages/team.php)
 * 3 Tostra .nv-tabs: Staff members | Roles & permissions | Activity log
 */

$tabParam = $_GET['tab'] ?? 'staff';
if (!isset($_GET['tab'])) {
    $tabParam = match ($requestedSlug) {
        'roles'    => 'roles',
        'activity' => 'activity',
        default    => 'staff',
    };
}
$activeTab = in_array($tabParam, ['staff', 'roles', 'activity'], true) ? $tabParam : 'staff';
?>
<div class="nv-ov" id="nv-mteam-page">

    <nav class="nv-tabs" role="tablist" aria-label="Team and access sections">
        <button type="button" class="nv-tabs__item<?= $activeTab === 'staff' ? ' is-active' : '' ?>" data-mteam-tab="staff" role="tab" aria-selected="<?= $activeTab === 'staff' ? 'true' : 'false' ?>">Staff members <span class="nv-tabs__badge" id="nv-mteam-cnt"><?= count($nvMerchantTeam) ?></span></button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'roles' ? ' is-active' : '' ?>" data-mteam-tab="roles" role="tab" aria-selected="<?= $activeTab === 'roles' ? 'true' : 'false' ?>">Roles &amp; permissions</button>
        <button type="button" class="nv-tabs__item<?= $activeTab === 'activity' ? ' is-active' : '' ?>" data-mteam-tab="activity" role="tab" aria-selected="<?= $activeTab === 'activity' ? 'true' : 'false' ?>">Activity log <span class="nv-tabs__badge"><?= count($nvMerchantAuditLog) ?></span></button>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </nav>

    <!-- Tab 1: Staff members -->
    <section class="nv-card nv-card--flush" data-mteam-panel="staff"<?= $activeTab === 'staff' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Team members</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">All staff accounts enforce two-factor authentication.</p></div>
            <button type="button" id="nv-mteam-invbtn" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">+ Invite member</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mteam-stable">
                <thead><tr><th>Member</th><th>Role</th><th>2FA</th><th>Last active</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantTeam as $tm): ?>
                        <tr>
                            <td data-label="Member"><strong><?= htmlspecialchars($tm['name'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($tm['email'], ENT_QUOTES, 'UTF-8') ?></div></td>
                            <td data-label="Role"><span class="nv-pill is-info"><?= htmlspecialchars($tm['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="2FA"><span class="nv-pill is-good"><?= htmlspecialchars($tm['tfa'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Last active"><span class="nv-muted"><?= htmlspecialchars($tm['last_active'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Status"><span class="nv-pill is-good"><?= htmlspecialchars($tm['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 2: Roles & permissions matrix -->
    <section class="nv-card nv-card--flush" data-mteam-panel="roles"<?= $activeTab === 'roles' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div><h2 class="nv-card__title" style="margin:0">Roles &amp; permissions matrix</h2><p class="nv-muted" style="margin:2px 0 0;font-size:13px">Configure module access across your organization roles.</p></div>
            <button type="button" id="nv-mteam-saveroles" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 16px">Save matrix</button>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mteam-rtable">
                <thead><tr><th>Capability</th><th>Owner</th><th>Finance</th><th>Developer</th><th>Support</th><th>Viewer</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantTeamMatrix as $row):
                        $cap = (string) ($row['cap'] ?? '');
                    ?>
                        <tr data-cap="<?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Capability"><strong><?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <?php foreach (['owner' => 'Owner', 'finance' => 'Finance', 'developer' => 'Developer', 'support' => 'Support', 'viewer' => 'Viewer'] as $rKey => $rLbl): ?>
                                <td data-label="<?= $rLbl ?>"><input type="checkbox" class="nv-mteam-perm" data-cap="<?= htmlspecialchars($cap, ENT_QUOTES, 'UTF-8') ?>" data-role="<?= $rKey ?>" <?= !empty($row[$rKey]) ? 'checked' : '' ?> <?= $rKey === 'owner' ? 'disabled' : '' ?> style="width:16px;height:16px;accent-color:#2B5BFF"></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tab 3: Immutable activity log -->
    <section class="nv-card nv-card--flush" data-mteam-panel="activity"<?= $activeTab === 'activity' ? '' : ' hidden' ?>>
        <div class="nv-tablehead">
            <div class="nv-mkt-search" style="max-width:340px;height:40px;box-shadow:none">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" id="nv-mteam-q" placeholder="Search actor, action or target..." autocomplete="off">
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table nv-table--cards" id="nv-mteam-atable">
                <thead><tr><th>Action</th><th>Team member</th><th>Target</th><th>IP address</th><th>Timestamp</th></tr></thead>
                <tbody>
                    <?php foreach ($nvMerchantAuditLog as $a):
                        $s = strtolower($a['id'] . ' ' . $a['actor'] . ' ' . $a['action'] . ' ' . $a['target']);
                    ?>
                        <tr data-search="<?= htmlspecialchars($s, ENT_QUOTES, 'UTF-8') ?>">
                            <td data-label="Action"><strong><?= htmlspecialchars($a['action'], ENT_QUOTES, 'UTF-8') ?></strong><div class="nv-muted" style="font-size:12px"><?= htmlspecialchars($a['id'], ENT_QUOTES, 'UTF-8') ?></div></td>
                            <td data-label="Member"><?= htmlspecialchars($a['actor'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td data-label="Target"><code><?= htmlspecialchars($a['target'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td data-label="IP"><span class="nv-muted"><?= htmlspecialchars($a['ip'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td data-label="Timestamp"><span class="nv-muted"><?= htmlspecialchars($a['time'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-modal" id="nv-mteam-modal" hidden>
    <div class="nv-modal__backdrop" data-mteam-close></div>
    <div class="nv-modal__dialog" role="dialog" aria-modal="true" style="max-width:440px">
        <button type="button" class="nv-modal__close" aria-label="Close" data-mteam-close>&times;</button>
        <span class="nv-modal__cat">Team invite</span>
        <h3 class="nv-modal__title">Invite staff member</h3>
        <form id="nv-mteam-form" style="margin-top:14px;display:flex;flex-direction:column;gap:12px">
            <div><label class="nv-field__label" for="nv-mteam-email">Work email</label><input type="email" id="nv-mteam-email" class="nv-input" placeholder="colleague@brightpath.example" required></div>
            <div><label class="nv-field__label" for="nv-mteam-role">Role</label><select id="nv-mteam-role" class="nv-input"><option>Finance</option><option>Developer</option><option>Support</option><option>Viewer</option></select></div>
            <div style="display:flex;justify-content:flex-end;gap:10px"><button type="button" class="nv-btn-ghost" data-mteam-close>Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Send invite</button></div>
        </form>
    </div>
</div>

<script>
(() => {
    const tabs = Array.from(document.querySelectorAll('[data-mteam-tab]'));
    const panels = Array.from(document.querySelectorAll('[data-mteam-panel]'));
    const line = document.querySelector('#nv-mteam-page .nv-tabs__line');
    function moveLine(el) { if (line && el) { line.style.width = el.offsetWidth + 'px'; line.style.transform = 'translateX(' + el.offsetLeft + 'px)'; } }
    const initActive = document.querySelector('#nv-mteam-page .nv-tabs__item.is-active');
    if (initActive) requestAnimationFrame(() => moveLine(initActive));
    tabs.forEach((t) => t.addEventListener('click', () => {
        const tg = t.dataset.mteamTab;
        tabs.forEach((x) => { const on = x === t; x.classList.toggle('is-active', on); x.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveLine(x); });
        panels.forEach((p) => { p.hidden = p.dataset.mteamPanel !== tg; });
    }));
    const staffBody = document.querySelector('#nv-mteam-stable tbody');
    const staffCnt = document.getElementById('nv-mteam-cnt');

    function esc(v) {
        return String(v == null ? '' : v)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function nameFromEmail(email) {
        const local = String(email || '').split('@')[0] || 'New Member';
        return local.split(/[._-]+/).filter(Boolean).map((p) => p.charAt(0).toUpperCase() + p.slice(1)).join(' ') || 'New Member';
    }

    document.getElementById('nv-mteam-saveroles').addEventListener('click', () => {
        const matrix = Array.from(document.querySelectorAll('#nv-mteam-rtable tbody tr')).map((tr) => {
            const entry = { cap: tr.dataset.cap || '' };
            tr.querySelectorAll('.nv-mteam-perm').forEach((cb) => {
                entry[cb.dataset.role] = cb.checked;
            });
            return entry;
        });
        window.nvMerchantApi?.dispatch('team.save_roles', { matrix });
        window.nvToast?.('Permissions matrix saved.');
    });
    const q = document.getElementById('nv-mteam-q');
    const rows = Array.from(document.querySelectorAll('#nv-mteam-atable tbody tr'));
    q.addEventListener('input', () => {
        const s = q.value.trim().toLowerCase();
        rows.forEach((tr) => { tr.hidden = s && !(tr.dataset.search || '').includes(s); });
    });
    const modal = document.getElementById('nv-mteam-modal');
    document.getElementById('nv-mteam-invbtn').addEventListener('click', () => { modal.hidden = false; });
    document.querySelectorAll('[data-mteam-close]').forEach((el) => el.addEventListener('click', () => { modal.hidden = true; }));
    document.getElementById('nv-mteam-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const email = document.getElementById('nv-mteam-email').value.trim();
        const role = document.getElementById('nv-mteam-role').value;
        if (!email) return;
        const name = nameFromEmail(email);
        const id = 'TM-' + String((staffBody ? staffBody.querySelectorAll('tr').length : 0) + 1).padStart(2, '0');
        if (staffBody) {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td data-label="Member"><strong>${esc(name)}</strong><div class="nv-muted" style="font-size:12px">${esc(email)}</div></td>`
                + `<td data-label="Role"><span class="nv-pill is-info">${esc(role)}</span></td>`
                + `<td data-label="2FA"><span class="nv-pill is-warn">Pending</span></td>`
                + `<td data-label="Last active"><span class="nv-muted">Invited just now</span></td>`
                + `<td data-label="Status"><span class="nv-pill is-warn">Invited</span></td>`;
            staffBody.appendChild(tr);
            if (staffCnt) staffCnt.textContent = String(staffBody.querySelectorAll('tr').length);
        }
        e.target.reset();
        modal.hidden = true;
        window.nvMerchantApi?.dispatch('team.invite', { id, name, email, role });
        window.nvToast?.('Invitation email sent.');
    });
})();
</script>
