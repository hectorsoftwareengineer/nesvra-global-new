<?php

declare(strict_types=1);
/**
 * Admin Failover Routing (app/admin/pages/routing.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$rtE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rtProfile = nv_adm_get_profile();
$rtCan     = !empty($rtProfile['permissions']['can_manage_providers']);
$rtRoutes  = array_values(nv_adm_get_routing());

$rtAutoCount    = 0;
$rtStandbyCount = 0;
$rtMaxVer       = 0;
foreach ($rtRoutes as $r) {
    $sec = trim((string) ($r['secondary'] ?? 'None'));
    if ($sec !== '' && strcasecmp($sec, 'None') !== 0) {
        $rtAutoCount++;
    }
    $stb = trim((string) ($r['standby'] ?? 'None'));
    if ($stb !== '' && strcasecmp($stb, 'None') !== 0) {
        $rtStandbyCount++;
    }
    if (preg_match('/(\d+)/', (string) ($r['version'] ?? '0'), $m)) {
        $v = (int) $m[1];
        if ($v > $rtMaxVer) {
            $rtMaxVer = $v;
        }
    }
}

$rtPayload = [
    'canManage' => $rtCan,
    'routes'    => $rtRoutes,
];
$rtFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rt { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-rt-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rt-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-rt-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rt-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rt-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rt-bg); color: var(--rt-fg);
}
.nv-adm-rt-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-rt-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-rt-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.rt-tone-blue    { --rt-bg: rgba(43, 91, 255, 0.12);  --rt-fg: #2b5bff; }
.rt-tone-emerald { --rt-bg: rgba(10, 143, 94, 0.12);  --rt-fg: #0a8f5e; }
.rt-tone-violet  { --rt-bg: rgba(123, 92, 250, 0.13); --rt-fg: #6d4aff; }
.rt-tone-amber   { --rt-bg: rgba(245, 158, 11, 0.14); --rt-fg: #b45309; }
html[data-theme="dark"] .rt-tone-blue    { --rt-bg: rgba(96, 165, 250, 0.18);  --rt-fg: #93c5fd; }
html[data-theme="dark"] .rt-tone-emerald { --rt-bg: rgba(52, 211, 153, 0.18);  --rt-fg: #6ee7b7; }
html[data-theme="dark"] .rt-tone-violet  { --rt-bg: rgba(167, 139, 250, 0.18); --rt-fg: #c4b5fd; }
html[data-theme="dark"] .rt-tone-amber   { --rt-bg: rgba(245, 189, 92, 0.18);  --rt-fg: #f5bd5c; }

.nv-adm-rt .nv-table th:first-child, .nv-adm-rt .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rt .nv-table th:last-child, .nv-adm-rt .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rt-rowbtn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-adm-rt button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rt-none { color: var(--nv-muted); font-size: 12.5px; }
.nv-adm-rt-ver {
    display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 999px;
    background: var(--nv-card-2); border: 1px solid var(--nv-line); color: var(--nv-ink);
    font-size: 12px; font-weight: 700; font-variant-numeric: tabular-nums;
}

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rt-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-rt-sel { background: var(--nv-card-2); }
.nv-adm-rt-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-rt-notice {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 10px 12px; border-radius: 10px;
    border: 1px solid rgba(43, 91, 255, 0.28); background: rgba(43, 91, 255, 0.06);
    color: var(--nv-ink-2); font-size: 12.5px;
}
html[data-theme="dark"] .nv-adm-rt-notice { background: rgba(96, 165, 250, 0.1); border-color: rgba(96, 165, 250, 0.28); }
.nv-adm-rt-g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.nv-adm-rt-err { margin: 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-rt-err[hidden] { display: none; }

@media (max-width: 1180px) { .nv-adm-rt-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-rt-kgrid, .nv-adm-rt-g2 { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-rt">
    <?php if (!$rtCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only failover routing view for <strong><?= $rtE($rtProfile['role_label'] ?? 'Read only') ?></strong>. Updating failover chains requires Provider Operations or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-rt-kgrid" aria-label="Failover routing KPIs">
        <article class="nv-adm-rt-kcard rt-tone-blue">
            <div class="nv-adm-rt-kcard__top">
                <span class="nv-adm-rt-kcard__lbl">Active Failover Routes</span>
                <span class="nv-adm-rt-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M13 6h3a2 2 0 0 1 2 2v7"/><line x1="6" y1="9" x2="6" y2="21"/></svg></span>
            </div>
            <b class="nv-adm-rt-kcard__val" id="rt-kpi-total"><?= count($rtRoutes) ?></b>
            <span class="nv-adm-rt-kcard__sub">Configured service chains</span>
        </article>
        <article class="nv-adm-rt-kcard rt-tone-emerald">
            <div class="nv-adm-rt-kcard__top">
                <span class="nv-adm-rt-kcard__lbl">Auto-Failover Enabled</span>
                <span class="nv-adm-rt-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg></span>
            </div>
            <b class="nv-adm-rt-kcard__val" id="rt-kpi-auto"><?= $rtE($rtAutoCount . ' / ' . count($rtRoutes)) ?></b>
            <span class="nv-adm-rt-kcard__sub" id="rt-kpi-auto-sub"><?= $rtE((count($rtRoutes) - $rtAutoCount) . ' single-provider route(s)') ?></span>
        </article>
        <article class="nv-adm-rt-kcard rt-tone-violet">
            <div class="nv-adm-rt-kcard__top">
                <span class="nv-adm-rt-kcard__lbl">Standby Backups</span>
                <span class="nv-adm-rt-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <b class="nv-adm-rt-kcard__val" id="rt-kpi-standby"><?= $rtE((string) $rtStandbyCount) ?></b>
            <span class="nv-adm-rt-kcard__sub">Routes with tertiary backup</span>
        </article>
        <article class="nv-adm-rt-kcard rt-tone-amber">
            <div class="nv-adm-rt-kcard__top">
                <span class="nv-adm-rt-kcard__lbl">Latest Rule Version</span>
                <span class="nv-adm-rt-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-rt-kcard__val" id="rt-kpi-ver">v<?= $rtE((string) $rtMaxVer) ?></b>
            <span class="nv-adm-rt-kcard__sub">Auto-bumped on every save</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Service failover chains</h2>
                <small>Primary, secondary, and standby supplier priority order with automatic version bumping</small>
            </div>
            <span class="nv-pill is-info"><?= count($rtRoutes) ?> rules</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service</th>
                        <th>Primary</th>
                        <th>Secondary</th>
                        <th>Standby</th>
                        <th>Version</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="rt-routes-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Failover Route Edit Modal -->
<div class="nv-adm-dm" id="rt-route-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rt-rm-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="rt-rm-title" style="margin:0;font-size:17px">Edit failover route</h3>
                <p id="rt-rm-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)"></p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rt-close="rt-route-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="rt-route-form" novalidate style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div class="nv-adm-rt-notice">
                <span>Saving bumps rule revision automatically.</span>
                <span class="nv-adm-rt-ver" id="rt-rm-verbump">v14 -> v15</span>
            </div>
            <div>
                <label for="rt-rm-primary" class="nv-adm-rt-lbl">Primary supplier</label>
                <select id="rt-rm-primary" name="primary" class="nv-adm-rt-sel"></select>
            </div>
            <div class="nv-adm-rt-g2">
                <div>
                    <label for="rt-rm-secondary" class="nv-adm-rt-lbl">Secondary failover</label>
                    <select id="rt-rm-secondary" name="secondary" class="nv-adm-rt-sel"></select>
                </div>
                <div>
                    <label for="rt-rm-standby" class="nv-adm-rt-lbl">Standby backup</label>
                    <select id="rt-rm-standby" name="standby" class="nv-adm-rt-sel"></select>
                </div>
            </div>
            <p class="nv-adm-rt-err" id="rt-rm-err" role="alert" hidden></p>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-rt-close="rt-route-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$rtCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const state = <?= json_encode($rtPayload, $rtFlags) ?>;
    const routesBody = document.getElementById('rt-routes-body');
    const routeModal = document.getElementById('rt-route-modal');
    let activeRouteIdx = -1;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function isNone(v) {
        const s = String(v || '').trim().toLowerCase();
        return s === '' || s === 'none';
    }
    function bumpVersion(ver) {
        const m = String(ver || 'v0').match(/(\d+)/);
        const n = m ? parseInt(m[1], 10) : 0;
        return 'v' + (n + 1);
    }
    function closeModal(el) { if (el) el.hidden = true; }

    function updateKpis() {
        const routes = state.routes || [];
        const autoCount = routes.filter((r) => !isNone(r.secondary)).length;
        const standbyCount = routes.filter((r) => !isNone(r.standby)).length;
        let maxVer = 0;
        routes.forEach((r) => {
            const m = String(r.version || 'v0').match(/(\d+)/);
            const n = m ? parseInt(m[1], 10) : 0;
            if (n > maxVer) maxVer = n;
        });

        const elTotal = document.getElementById('rt-kpi-total');
        const elAuto = document.getElementById('rt-kpi-auto');
        const elAutoSub = document.getElementById('rt-kpi-auto-sub');
        const elStandby = document.getElementById('rt-kpi-standby');
        const elVer = document.getElementById('rt-kpi-ver');

        if (elTotal) elTotal.textContent = String(routes.length);
        if (elAuto) elAuto.textContent = autoCount + ' / ' + routes.length;
        if (elAutoSub) elAutoSub.textContent = (routes.length - autoCount) + ' single-provider route(s)';
        if (elStandby) elStandby.textContent = String(standbyCount);
        if (elVer) elVer.textContent = 'v' + maxVer;
    }

    function renderRoutes() {
        routesBody.innerHTML = '';
        state.routes.forEach((r, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(r.id) + '</b></td>' +
                '<td><b>' + esc(r.service) + '</b></td>' +
                '<td><span class="nv-pill is-good">' + esc(r.primary) + '</span></td>' +
                '<td>' + (isNone(r.secondary) ? '<span class="nv-adm-rt-none">None</span>' : '<span class="nv-pill is-info">' + esc(r.secondary) + '</span>') + '</td>' +
                '<td>' + (isNone(r.standby) ? '<span class="nv-adm-rt-none">None</span>' : '<span class="nv-pill is-warn">' + esc(r.standby) + '</span>') + '</td>' +
                '<td><span class="nv-adm-rt-ver">' + esc(r.version) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-rt-rowbtn"' + (!state.canManage ? ' disabled' : '') + '>Edit route</button></td>';
            tr.querySelector('button').addEventListener('click', () => openRouteModal(idx));
            routesBody.appendChild(tr);
        });
    }

    function fillSelect(sel, options, selected) {
        if (!sel) return;
        const list = Array.isArray(options) && options.length ? options : ['None'];
        sel.innerHTML = list.map((o) => '<option value="' + esc(o) + '">' + esc(o) + '</option>').join('');
        sel.value = list.includes(selected) ? selected : list[0];
    }

    function openRouteModal(idx) {
        const r = state.routes[idx];
        if (!r) return;
        activeRouteIdx = idx;
        const nextVer = bumpVersion(r.version);
        document.getElementById('rt-rm-title').textContent = 'Edit ' + r.id + ': ' + r.service;
        document.getElementById('rt-rm-sub').textContent = 'Assign distinct primary, secondary, and standby suppliers.';
        document.getElementById('rt-rm-verbump').textContent = r.version + ' -> ' + nextVer;
        const opts = Array.isArray(r.options) && r.options.length ? r.options : ['None'];
        fillSelect(document.getElementById('rt-rm-primary'), opts, r.primary);
        fillSelect(document.getElementById('rt-rm-secondary'), opts, r.secondary);
        fillSelect(document.getElementById('rt-rm-standby'), opts, r.standby);
        const err = document.getElementById('rt-rm-err');
        if (err) { err.hidden = true; err.textContent = ''; }
        routeModal.hidden = false;
    }

    document.querySelectorAll('[data-rt-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(document.getElementById(btn.getAttribute('data-rt-close'))));
    });
    if (routeModal) {
        routeModal.addEventListener('click', (e) => { if (e.target === routeModal) closeModal(routeModal); });
    }
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (routeModal && !routeModal.hidden) closeModal(routeModal);
    });

    document.getElementById('rt-route-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const r = state.routes[activeRouteIdx];
        if (!r || !state.canManage) return;
        const primary = document.getElementById('rt-rm-primary').value;
        const secondary = document.getElementById('rt-rm-secondary').value;
        const standby = document.getElementById('rt-rm-standby').value;
        const err = document.getElementById('rt-rm-err');

        if (isNone(primary)) {
            err.textContent = 'Primary supplier cannot be None.';
            err.hidden = false;
            return;
        }
        const chosen = [primary, secondary, standby].filter((v) => !isNone(v));
        const unique = new Set(chosen.map((v) => v.toLowerCase()));
        if (unique.size !== chosen.length) {
            err.textContent = 'Duplicate providers are not allowed across Primary, Secondary, and Standby.';
            err.hidden = false;
            return;
        }
        err.hidden = true;

        const prevVer = r.version;
        const nextVer = bumpVersion(prevVer);
        closeModal(routeModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save route ' + r.id + ' (' + prevVer + ' -> ' + nextVer + ')',
            desc: r.service + ': ' + primary + ' / ' + secondary + ' / ' + standby + '.',
            confirmLabel: 'Save & bump ' + nextVer,
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('routing.save', {
                    kind: 'failover',
                    id: r.id,
                    service: r.service,
                    primary,
                    secondary,
                    standby,
                    previous_version: prevVer,
                    version: nextVer,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save routing rule.');
                    return false;
                }
                r.primary = primary;
                r.secondary = secondary;
                r.standby = standby;
                r.version = nextVer;
                renderRoutes();
                updateKpis();
                window.nvAdminUi.toast(r.id + ' updated to ' + nextVer + '.');
                return true;
            },
        });
    });

    renderRoutes();
    updateKpis();
})();
</script>
