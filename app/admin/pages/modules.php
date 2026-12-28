<?php

declare(strict_types=1);
/**
 * Admin Module Controls & Global Kill-Switches (app/admin/pages/modules.php)
 * Governs all 28 NESVRA platform modules with compliance gating, audit reasons, and session change history.
 */

$mdE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mdProfile = nv_adm_get_profile();
$mdCan     = !empty($mdProfile['permissions']['can_toggle_modules']);
$mdRawMods = nv_adm_get_modules();

$mdModules = [];
$mdGroups  = [];
foreach ($mdRawMods as $m) {
    $group = trim((string) ($m['group'] ?? 'Platform'));
    if ($group === '') {
        $group = 'Platform';
    }
    if (!in_array($group, $mdGroups, true)) {
        $mdGroups[] = $group;
    }
    $mdModules[] = [
        'key'       => (string) ($m['key'] ?? ''),
        'name'      => (string) ($m['name'] ?? ($m['key'] ?? 'Module')),
        'group'     => $group,
        'enabled'   => !empty($m['enabled']),
        'countries' => (string) ($m['countries'] ?? 'All'),
        'provider'  => (string) ($m['provider'] ?? 'Internal'),
        'status'    => (string) ($m['status'] ?? (!empty($m['enabled']) ? 'Enabled' : 'Disabled')),
        'note'      => (string) ($m['note'] ?? ''),
        'regulated' => !empty($m['regulated']),
    ];
}
sort($mdGroups, SORT_NATURAL | SORT_FLAG_CASE);

$mdTotal      = count($mdModules);
$mdEnabledCnt = count(array_filter($mdModules, static fn(array $r): bool => $r['enabled']));
$mdRegCnt     = count(array_filter($mdModules, static fn(array $r): bool => $r['regulated']));
$mdOffCnt     = $mdTotal - $mdEnabledCnt;
$mdGatedCnt   = count(array_filter($mdModules, static fn(array $r): bool => !$r['enabled'] || $r['regulated']));

$mdPayload = [
    'canToggle' => $mdCan,
    'actor'     => (string) ($mdProfile['name'] ?? 'Admin'),
    'roleLabel' => (string) ($mdProfile['role_label'] ?? 'Administrator'),
    'modules'   => $mdModules,
];
$mdFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-md { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-md button[disabled],
.nv-adm-md input[disabled],
.nv-adm-md select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-md-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-md-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-md-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-md-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-md-kcard__val { font-size: 26px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; }
.nv-adm-md-kcard__val.is-good { color: var(--nv-good); }
.nv-adm-md-kcard__val.is-warn { color: var(--nv-warn); }
.nv-adm-md-kcard__val.is-bad { color: var(--nv-bad); }
.nv-adm-md-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-md-bar {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;
    padding: 14px 18px; border-radius: 16px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line);
}
.nv-adm-md-controls { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1 1 320px; min-width: 0; }
.nv-adm-md-search {
    flex: 1 1 210px; max-width: 310px; height: 36px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px;
}
.nv-adm-md-select {
    height: 36px; padding: 0 12px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink);
    font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-md-search,
html[data-theme="dark"] .nv-adm-md-select { background: var(--nv-card-2); }
.nv-adm-md-states { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
.nv-adm-md-chip {
    height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--nv-line);
    background: var(--nv-surface); color: var(--nv-muted); font-size: 12.5px; font-weight: 600; cursor: pointer;
    transition: background 0.14s ease, color 0.14s ease, border-color 0.14s ease;
}
html[data-theme="dark"] .nv-adm-md-chip { background: var(--nv-card-2); }
.nv-adm-md-chip:hover { color: var(--nv-ink); border-color: var(--nv-line-2); }
.nv-adm-md-chip.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-md-meta { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); white-space: nowrap; }
.nv-adm-md .nv-table th:first-child, .nv-adm-md .nv-table td:first-child { padding-left: 20px; }
.nv-adm-md .nv-table th:last-child, .nv-adm-md .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-md-name { font-weight: 600; color: var(--nv-ink); font-size: 13.5px; }
.nv-adm-md-key { font-family: var(--nv-mono); font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-md-note { font-size: 11.5px; color: var(--nv-warn); margin-top: 3px; line-height: 1.35; }
.nv-adm-md-empty { padding: 34px 20px; text-align: center; color: var(--nv-muted); font-size: 13px; }
.nv-adm-md-hist-list { display: flex; flex-direction: column; }
.nv-adm-md-hrow {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; flex-wrap: wrap;
    padding: 13px 20px; border-top: 1px solid var(--nv-line); font-size: 13px;
}
.nv-adm-md-hrow__main { display: flex; flex-direction: column; gap: 3px; min-width: 0; flex: 1 1 280px; }
.nv-adm-md-hrow__top { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-md-hrow__reason { color: var(--nv-ink-2); font-size: 12.5px; line-height: 1.4; }
.nv-adm-md-hrow__meta { font-family: var(--nv-mono); font-size: 11.5px; color: var(--nv-muted); white-space: nowrap; text-align: right; }
.nv-adm-md-tbtn { height: 30px; padding: 0 13px; font-size: 12px; }
@media (max-width: 1020px) { .nv-adm-md-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) {
    .nv-adm-md-kgrid { grid-template-columns: 1fr; }
    .nv-adm-md-search { max-width: 100%; }
    .nv-adm-md-hrow__meta { text-align: left; }
}
</style>

<div class="nv-adm-md">
    <?php if (!$mdCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only module registry for <strong><?= $mdE($mdProfile['role_label'] ?? 'Current role') ?></strong>. Toggling global kill-switches requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-md-kgrid" aria-label="Module registry summary">
        <article class="nv-adm-md-kcard">
            <span class="nv-adm-md-kcard__lbl">Total Modules</span>
            <span class="nv-adm-md-kcard__val" id="md-kpi-total"><?= $mdTotal ?></span>
            <span class="nv-adm-md-kcard__sub">Across <?= count($mdGroups) ?> functional groups</span>
        </article>
        <article class="nv-adm-md-kcard">
            <span class="nv-adm-md-kcard__lbl">Enabled Live</span>
            <span class="nv-adm-md-kcard__val is-good" id="md-kpi-enabled"><?= $mdEnabledCnt ?></span>
            <span class="nv-adm-md-kcard__sub">Active global kill-switches</span>
        </article>
        <article class="nv-adm-md-kcard">
            <span class="nv-adm-md-kcard__lbl">Disabled / Gated</span>
            <span class="nv-adm-md-kcard__val is-warn" id="md-kpi-gated"><?= $mdGatedCnt ?></span>
            <span class="nv-adm-md-kcard__sub" id="md-kpi-gated-sub"><?= $mdOffCnt ?> disabled &middot; <?= $mdRegCnt ?> licence-gated</span>
        </article>
        <article class="nv-adm-md-kcard">
            <span class="nv-adm-md-kcard__lbl">Regulated / Licence-Gated</span>
            <span class="nv-adm-md-kcard__val is-bad" id="md-kpi-regulated"><?= $mdRegCnt ?></span>
            <span class="nv-adm-md-kcard__sub">Compliance warning on toggle</span>
        </article>
    </section>

    <div class="nv-adm-md-bar">
        <div class="nv-adm-md-controls">
            <input type="search" id="md-search" class="nv-adm-md-search" placeholder="Search module, key, provider, or note..." aria-label="Search modules">
            <select id="md-group" class="nv-adm-md-select" aria-label="Filter by group">
                <option value="">All groups (<?= count($mdGroups) ?>)</option>
                <?php foreach ($mdGroups as $g): ?>
                    <option value="<?= $mdE($g) ?>"><?= $mdE($g) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="nv-adm-md-states" role="group" aria-label="Filter by module state">
                <button type="button" class="nv-adm-md-chip is-active" data-md-state="all">All</button>
                <button type="button" class="nv-adm-md-chip" data-md-state="enabled">Enabled</button>
                <button type="button" class="nv-adm-md-chip" data-md-state="disabled">Disabled</button>
                <button type="button" class="nv-adm-md-chip" data-md-state="regulated">Regulated</button>
            </div>
        </div>
        <span class="nv-adm-md-meta" id="md-count">Showing <?= $mdTotal ?> of <?= $mdTotal ?></span>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Global platform modules</h2>
                <small>All <?= $mdTotal ?> registered modules with instant kill-switch controls and mandatory audit reasons</small>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Name / Key</th>
                        <th>Group</th>
                        <th>Countries</th>
                        <th>Provider</th>
                        <th>Regulated</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="md-body"></tbody>
            </table>
        </div>
        <div id="md-empty" class="nv-adm-md-empty" hidden>No modules match your current search and filter criteria.</div>
    </section>

    <section class="nv-card nv-card--flush" aria-live="polite">
        <div class="nv-chead">
            <div>
                <h2>Session change history</h2>
                <small>Append-only audit trail of module toggles dispatched during this session</small>
            </div>
            <span class="nv-pill is-info" id="md-hist-count">0 entries</span>
        </div>
        <div id="md-hist-empty" class="nv-adm-md-empty">No module toggles recorded in this session yet.</div>
        <div id="md-hist-list" class="nv-adm-md-hist-list"></div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($mdPayload, $mdFlags) ?>;
    const modules = Array.isArray(data.modules) ? data.modules : [];
    const canToggle = Boolean(data.canToggle);
    const historyLog = [];
    let stateFilter = 'all';

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function statusClass(m) {
        if (!m.enabled) return 'is-bad';
        if (String(m.status || '').toLowerCase().includes('licence') || m.regulated) return 'is-warn';
        return 'is-good';
    }

    function updateKpis() {
        const total = modules.length;
        const enabled = modules.filter((m) => m.enabled).length;
        const disabled = total - enabled;
        const regulated = modules.filter((m) => m.regulated).length;
        const gated = modules.filter((m) => !m.enabled || m.regulated).length;

        $('md-kpi-total').textContent = String(total);
        $('md-kpi-enabled').textContent = String(enabled);
        $('md-kpi-gated').textContent = String(gated);
        $('md-kpi-gated-sub').textContent = disabled + ' disabled \u00B7 ' + regulated + ' licence-gated';
        $('md-kpi-regulated').textContent = String(regulated);
    }

    function getFiltered() {
        const q = ($('md-search').value || '').trim().toLowerCase();
        const grp = $('md-group').value || '';
        return modules.filter((m) => {
            if (grp && m.group !== grp) return false;
            if (stateFilter === 'enabled' && !m.enabled) return false;
            if (stateFilter === 'disabled' && m.enabled) return false;
            if (stateFilter === 'regulated' && !m.regulated) return false;
            if (q) {
                const hay = (m.name + ' ' + m.key + ' ' + m.group + ' ' + m.provider + ' ' + m.countries + ' ' + m.note).toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function renderHistory() {
        const list = $('md-hist-list');
        const empty = $('md-hist-empty');
        $('md-hist-count').textContent = historyLog.length + (historyLog.length === 1 ? ' entry' : ' entries');
        if (!historyLog.length) {
            empty.hidden = false;
            list.innerHTML = '';
            return;
        }
        empty.hidden = true;
        list.innerHTML = '';
        for (let i = historyLog.length - 1; i >= 0; i--) {
            const h = historyLog[i];
            const row = document.createElement('div');
            row.className = 'nv-adm-md-hrow';
            row.innerHTML =
                '<div class="nv-adm-md-hrow__main">' +
                    '<div class="nv-adm-md-hrow__top">' +
                        '<strong>' + esc(h.name) + '</strong>' +
                        '<code class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(h.key) + '</code>' +
                        '<span class="nv-pill ' + (h.nextEnabled ? 'is-good' : 'is-bad') + '">' + esc(h.transition) + '</span>' +
                        (h.regulated ? '<span class="nv-pill is-warn">Regulated</span>' : '') +
                    '</div>' +
                    '<div class="nv-adm-md-hrow__reason">Reason: ' + esc(h.reason) + '</div>' +
                '</div>' +
                '<div class="nv-adm-md-hrow__meta">' +
                    '<div>' + esc(h.actor) + ' &middot; ' + esc(h.timeUtc) + '</div>' +
                    '<div>' + esc(h.modeLabel) + (h.idemShort ? ' &middot; ' + esc(h.idemShort) : '') + '</div>' +
                '</div>';
            list.appendChild(row);
        }
    }

    function handleToggle(m) {
        if (!canToggle) return;
        const nextEnabled = !m.enabled;
        const actionWord = nextEnabled ? 'Enable' : 'Disable';
        let desc = 'Change "' + m.name + '" (' + m.key + ') from ' + (m.enabled ? 'Enabled' : 'Disabled') + ' to ' + (nextEnabled ? 'Enabled' : 'Disabled') + '. This takes effect immediately across scoped channels.';
        if (m.regulated) {
            desc = 'COMPLIANCE WARNING: "' + m.name + '" (' + m.key + ') is a regulated, licence-gated financial module. ' + (nextEnabled ? 'Enabling' : 'Disabling') + ' it impacts licensed jurisdictions and requires documented Compliance/Legal sign-off. ' + (m.note ? ('Note: ' + m.note) : '');
        }
        window.nvAdminUi.openAuditReasonModal({
            title: (m.regulated ? '[Regulated] ' : '') + actionWord + ' module: ' + m.name,
            desc,
            confirmLabel: actionWord + ' & log',
            onConfirm: async (reason) => {
                const payload = {
                    key: m.key,
                    name: m.name,
                    enabled: nextEnabled,
                    regulated: Boolean(m.regulated),
                    previous_status: m.status,
                    reason,
                };
                const res = await window.nvAdminApi.dispatch('modules.toggle', payload);
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Module toggle failed.');
                    return false;
                }
                const prevLabel = m.enabled ? 'Enabled' : 'Disabled';
                m.enabled = nextEnabled;
                m.status = nextEnabled ? (m.regulated ? 'Licence required' : 'Enabled') : 'Disabled';
                const ts = new Date().toISOString().replace('T', ' ').slice(0, 19) + ' UTC';
                const idem = String(res.idempotencyKey || '');
                historyLog.push({
                    key: m.key,
                    name: m.name,
                    regulated: Boolean(m.regulated),
                    nextEnabled,
                    transition: prevLabel + ' -> ' + (nextEnabled ? 'Enabled' : 'Disabled'),
                    reason,
                    actor: String(data.actor || 'Admin'),
                    timeUtc: ts,
                    modeLabel: res.mode === 'live' ? 'LIVE' : 'PREVIEW',
                    idemShort: idem ? idem.slice(-10) : '',
                });
                updateKpis();
                render();
                renderHistory();
                window.nvAdminUi.toast(m.name + ' ' + (nextEnabled ? 'enabled' : 'disabled') + ' and audit-logged.');
                return true;
            },
        });
    }

    function render() {
        const rows = getFiltered();
        const body = $('md-body');
        const empty = $('md-empty');
        $('md-count').textContent = 'Showing ' + rows.length + ' of ' + modules.length;
        body.innerHTML = '';
        if (!rows.length) {
            empty.hidden = false;
            return;
        }
        empty.hidden = true;
        rows.forEach((m) => {
            const tr = document.createElement('tr');
            const noteHtml = m.note ? '<div class="nv-adm-md-note">' + esc(m.note) + '</div>' : '';
            const regPill = m.regulated
                ? '<span class="nv-pill is-warn">Regulated</span>'
                : '<span class="nv-pill is-info">Standard</span>';
            const statusText = m.enabled ? m.status : 'Disabled';
            tr.innerHTML =
                '<td data-label="Name / Key"><div class="nv-adm-md-name">' + esc(m.name) + '</div><div class="nv-adm-md-key">' + esc(m.key) + '</div>' + noteHtml + '</td>' +
                '<td data-label="Group"><span class="nv-pill is-info">' + esc(m.group) + '</span></td>' +
                '<td data-label="Countries">' + esc(m.countries) + '</td>' +
                '<td data-label="Provider">' + esc(m.provider) + '</td>' +
                '<td data-label="Regulated">' + regPill + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusClass(m) + '">' + esc(statusText) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-md-tbtn" aria-label="' + (m.enabled ? 'Disable ' : 'Enable ') + esc(m.name) + '"' + (!canToggle ? ' disabled' : '') + '>Toggle</button></td>';
            tr.querySelector('button').addEventListener('click', () => handleToggle(m));
            body.appendChild(tr);
        });
    }

    $('md-search').addEventListener('input', render);
    $('md-group').addEventListener('change', render);
    document.querySelectorAll('[data-md-state]').forEach((btn) => {
        btn.addEventListener('click', () => {
            stateFilter = btn.getAttribute('data-md-state') || 'all';
            document.querySelectorAll('[data-md-state]').forEach((b) => b.classList.toggle('is-active', b === btn));
            render();
        });
    });

    updateKpis();
    render();
    renderHistory();
})();
</script>
