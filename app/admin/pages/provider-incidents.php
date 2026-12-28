<?php

declare(strict_types=1);
/**
 * Admin Provider Incidents (app/admin/pages/provider-incidents.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$inE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$inProfile   = nv_adm_get_profile();
$inCan       = !empty($inProfile['permissions']['can_manage_providers']);
$inData      = nv_adm_get_providers();
$inSuppliers = is_array($inData['suppliers'] ?? null) ? array_values($inData['suppliers']) : [];
$inGateways  = is_array($inData['gateways'] ?? null) ? array_values($inData['gateways']) : [];
$inIncidents = array_values(nv_adm_get_incidents());

$inProviderNames = [];
foreach ($inSuppliers as $sup) {
    $nm = trim((string) ($sup['name'] ?? ''));
    if ($nm !== '' && !in_array($nm, $inProviderNames, true)) {
        $inProviderNames[] = $nm;
    }
}
foreach ($inGateways as $gw) {
    $nm = trim((string) ($gw['name'] ?? ''));
    if ($nm !== '' && !in_array($nm, $inProviderNames, true)) {
        $inProviderNames[] = $nm;
    }
}

$inOpen     = 0;
$inMajor    = 0;
$inResolved = 0;
foreach ($inIncidents as $inc) {
    $st = strtolower(trim((string) ($inc['status'] ?? '')));
    if ($st === 'resolved') {
        $inResolved++;
    } else {
        $inOpen++;
        if (in_array(strtolower(trim((string) ($inc['severity'] ?? ''))), ['major', 'critical'], true)) {
            $inMajor++;
        }
    }
}

$inPayload = [
    'canManage'     => $inCan,
    'providerNames' => $inProviderNames,
    'incidents'     => $inIncidents,
];
$inFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-inc { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 189, 92, 0.12); border-color: rgba(245, 189, 92, 0.32); }

.nv-adm-inc-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-inc-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-inc-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-inc-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-inc-kcard__ico {
    width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--in-bg); color: var(--in-fg);
}
.nv-adm-inc-kcard__ico svg { width: 18px; height: 18px; stroke-width: 1.9; }
.nv-adm-inc-kcard__val { display: block; margin-top: 10px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-inc-kcard__sub { display: block; margin-top: 5px; font-size: 12px; color: var(--nv-muted); font-variant-numeric: tabular-nums; }

.in-tone-rose    { --in-bg: rgba(225, 29, 72, 0.12);  --in-fg: #be123c; }
.in-tone-amber   { --in-bg: rgba(245, 158, 11, 0.14); --in-fg: #b45309; }
.in-tone-emerald { --in-bg: rgba(10, 143, 94, 0.12);  --in-fg: #0a8f5e; }
.in-tone-blue    { --in-bg: rgba(43, 91, 255, 0.12);  --in-fg: #2b5bff; }
html[data-theme="dark"] .in-tone-rose    { --in-bg: rgba(251, 113, 133, 0.18); --in-fg: #fda4af; }
html[data-theme="dark"] .in-tone-amber   { --in-bg: rgba(245, 189, 92, 0.18);  --in-fg: #f5bd5c; }
html[data-theme="dark"] .in-tone-emerald { --in-bg: rgba(52, 211, 153, 0.18);  --in-fg: #6ee7b7; }
html[data-theme="dark"] .in-tone-blue    { --in-bg: rgba(96, 165, 250, 0.18);  --in-fg: #93c5fd; }

.nv-adm-inc-bar { display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap; }
.nv-adm-inc .nv-table th:first-child, .nv-adm-inc .nv-table td:first-child { padding-left: 20px; }
.nv-adm-inc .nv-table th:last-child, .nv-adm-inc .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-inc-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-inc-rowbtn { height: 30px; padding: 0 12px; font-size: 12px; white-space: nowrap; }
.nv-adm-inc button[disabled] { opacity: 0.48; cursor: not-allowed; }

.nv-adm-dm { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-dm[hidden] { display: none; }
.nv-adm-dm-box { width: 100%; max-width: 500px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-dm-box { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-dm-in { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-inc-in, .nv-adm-inc-sel, .nv-adm-inc-ta {
    width: 100%; padding: 0 11px; border-radius: 10px;
    border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
.nv-adm-inc-in, .nv-adm-inc-sel { height: 38px; }
.nv-adm-inc-ta { min-height: 76px; padding: 9px 11px; resize: vertical; }
html[data-theme="dark"] .nv-adm-inc-in,
html[data-theme="dark"] .nv-adm-inc-sel,
html[data-theme="dark"] .nv-adm-inc-ta { background: var(--nv-card-2); }
.nv-adm-inc-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-inc-g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
.nv-adm-inc-err { margin: 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-inc-err[hidden] { display: none; }

@media (max-width: 1180px) { .nv-adm-inc-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px)  { .nv-adm-inc-kgrid, .nv-adm-inc-g2 { grid-template-columns: minmax(0, 1fr); } }
</style>

<div class="nv-adm-inc">
    <?php if (!$inCan): ?>
        <div class="nv-adm-rbac" role="note">Read-only provider incidents view for <strong><?= $inE($inProfile['role_label'] ?? 'Read only') ?></strong>. Logging or updating incidents requires Provider Operations or Super Admin permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-inc-kgrid" aria-label="Incident KPIs">
        <article class="nv-adm-inc-kcard in-tone-rose">
            <div class="nv-adm-inc-kcard__top">
                <span class="nv-adm-inc-kcard__lbl">Open Incidents</span>
                <span class="nv-adm-inc-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
            </div>
            <b class="nv-adm-inc-kcard__val" id="inc-kpi-open"><?= $inE((string) $inOpen) ?></b>
            <span class="nv-adm-inc-kcard__sub" id="inc-kpi-open-sub"><?= $inOpen > 0 ? $inE($inMajor . ' Major/Crit &middot; ' . ($inOpen - $inMajor) . ' Minor open') : 'All incidents resolved' ?></span>
        </article>
        <article class="nv-adm-inc-kcard in-tone-amber">
            <div class="nv-adm-inc-kcard__top">
                <span class="nv-adm-inc-kcard__lbl">Major / Critical Open</span>
                <span class="nv-adm-inc-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            </div>
            <b class="nv-adm-inc-kcard__val" id="inc-kpi-major"><?= $inE((string) $inMajor) ?></b>
            <span class="nv-adm-inc-kcard__sub">High-severity active events</span>
        </article>
        <article class="nv-adm-inc-kcard in-tone-emerald">
            <div class="nv-adm-inc-kcard__top">
                <span class="nv-adm-inc-kcard__lbl">Resolved</span>
                <span class="nv-adm-inc-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <b class="nv-adm-inc-kcard__val" id="inc-kpi-resolved"><?= $inE((string) $inResolved) ?></b>
            <span class="nv-adm-inc-kcard__sub">Closed with status note</span>
        </article>
        <article class="nv-adm-inc-kcard in-tone-blue">
            <div class="nv-adm-inc-kcard__top">
                <span class="nv-adm-inc-kcard__lbl">Total Tracked</span>
                <span class="nv-adm-inc-kcard__ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
            </div>
            <b class="nv-adm-inc-kcard__val" id="inc-kpi-total"><?= count($inIncidents) ?></b>
            <span class="nv-adm-inc-kcard__sub">Across <?= count($inProviderNames) ?> providers</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Provider incidents</h2>
                <small>Track supplier outages, latency degradations, public status notes, and resolutions</small>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <span class="nv-pill <?= $inOpen > 0 ? 'is-warn' : 'is-good' ?>" id="inc-badge"><?= $inOpen > 0 ? $inE($inOpen . ' open') : 'All clear' ?></span>
                <button type="button" class="nv-pbtn nv-pbtn--add" id="inc-log-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$inCan ? ' disabled' : '' ?>>+ Log incident</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Provider</th>
                        <th>Severity</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="inc-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Log Incident Modal -->
<div class="nv-adm-dm" id="inc-create-modal" hidden role="dialog" aria-modal="true" aria-labelledby="inc-cm-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="inc-cm-title" style="margin:0;font-size:17px">Log new incident</h3>
                <p style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)">Record a supplier or gateway incident with public status context.</p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-inc-close="inc-create-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="inc-create-form" novalidate style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div class="nv-adm-inc-g2">
                <div>
                    <label for="inc-cm-provider" class="nv-adm-inc-lbl">Provider</label>
                    <select id="inc-cm-provider" name="provider" class="nv-adm-inc-sel"></select>
                </div>
                <div>
                    <label for="inc-cm-severity" class="nv-adm-inc-lbl">Severity</label>
                    <select id="inc-cm-severity" name="severity" class="nv-adm-inc-sel">
                        <option value="Critical">Critical</option>
                        <option value="Major" selected>Major</option>
                        <option value="Minor">Minor</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="inc-cm-headline" class="nv-adm-inc-lbl">Incident title</label>
                <input id="inc-cm-headline" name="title" class="nv-adm-inc-in" placeholder="e.g. Elevated timeout rate on MTN Nigeria route">
            </div>
            <div>
                <label for="inc-cm-status" class="nv-adm-inc-lbl">Status</label>
                <select id="inc-cm-status" name="status" class="nv-adm-inc-sel">
                    <option value="Investigating">Investigating</option>
                    <option value="Identified">Identified</option>
                    <option value="Monitoring">Monitoring</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>
            <div>
                <label for="inc-cm-note" class="nv-adm-inc-lbl">Public status note</label>
                <textarea id="inc-cm-note" name="public_note" class="nv-adm-inc-ta" placeholder="Customer-facing status summary or mitigation details."></textarea>
            </div>
            <p class="nv-adm-inc-err" id="inc-cm-err" role="alert" hidden></p>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-inc-close="inc-create-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$inCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Update Incident Modal -->
<div class="nv-adm-dm" id="inc-update-modal" hidden role="dialog" aria-modal="true" aria-labelledby="inc-um-title">
    <div class="nv-adm-dm-box"><div class="nv-adm-dm-in">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px">
            <div>
                <h3 id="inc-um-title" style="margin:0;font-size:17px">Update incident</h3>
                <p id="inc-um-sub" style="margin:4px 0 0;font-size:12.5px;color:var(--nv-muted)">Updates are recorded in the immutable audit log.</p>
            </div>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-inc-close="inc-update-modal" style="height:29px;padding:0 11px;font-size:12px">Close</button>
        </div>
        <form id="inc-update-form" novalidate style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div class="nv-adm-inc-g2">
                <div>
                    <label for="inc-um-provider" class="nv-adm-inc-lbl">Provider</label>
                    <select id="inc-um-provider" name="provider" class="nv-adm-inc-sel"></select>
                </div>
                <div>
                    <label for="inc-um-severity" class="nv-adm-inc-lbl">Severity</label>
                    <select id="inc-um-severity" name="severity" class="nv-adm-inc-sel">
                        <option value="Critical">Critical</option>
                        <option value="Major">Major</option>
                        <option value="Minor">Minor</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="inc-um-headline" class="nv-adm-inc-lbl">Incident title</label>
                <input id="inc-um-headline" name="title" class="nv-adm-inc-in">
            </div>
            <div>
                <label for="inc-um-status" class="nv-adm-inc-lbl">Status</label>
                <select id="inc-um-status" name="status" class="nv-adm-inc-sel">
                    <option value="Investigating">Investigating</option>
                    <option value="Identified">Identified</option>
                    <option value="Monitoring">Monitoring</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>
            <div>
                <label for="inc-um-note" class="nv-adm-inc-lbl">Public status note</label>
                <textarea id="inc-um-note" name="public_note" class="nv-adm-inc-ta" placeholder="Customer-facing status summary or mitigation details."></textarea>
            </div>
            <p class="nv-adm-inc-err" id="inc-um-err" role="alert" hidden></p>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:2px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-inc-close="inc-update-modal" style="height:36px;padding:0 15px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$inCan ? ' disabled' : '' ?>>Continue to audit</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const state = <?= json_encode($inPayload, $inFlags) ?>;
    const incBody = document.getElementById('inc-body');
    const createModal = document.getElementById('inc-create-modal');
    const updateModal = document.getElementById('inc-update-modal');
    let activeIncIdx = -1;

    function esc(v) {
        return String(v ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
    function sevClass(sev) {
        const s = String(sev || '').toLowerCase();
        if (s === 'critical' || s === 'major') return 'is-bad';
        if (s === 'minor') return 'is-warn';
        return 'is-info';
    }
    function incStatusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'resolved') return 'is-good';
        if (s === 'monitoring') return 'is-warn';
        if (s === 'identified') return 'is-info';
        return 'is-bad';
    }
    function closeModal(el) { if (el) el.hidden = true; }

    function populateProviders(sel, selected) {
        if (!sel) return;
        const names = (state.providerNames || []).slice();
        if (selected && !names.includes(selected)) names.unshift(selected);
        sel.innerHTML = names.map((n) => '<option value="' + esc(n) + '">' + esc(n) + '</option>').join('');
        if (selected) sel.value = selected;
    }

    function updateKpis() {
        const incs = state.incidents || [];
        const openIncs = incs.filter((i) => String(i.status || '').toLowerCase() !== 'resolved');
        const majorOpen = openIncs.filter((i) => ['major', 'critical'].includes(String(i.severity || '').toLowerCase())).length;
        const minorOpen = openIncs.length - majorOpen;
        const resolved = incs.length - openIncs.length;

        const elOpen = document.getElementById('inc-kpi-open');
        const elOpenSub = document.getElementById('inc-kpi-open-sub');
        const elMajor = document.getElementById('inc-kpi-major');
        const elRes = document.getElementById('inc-kpi-resolved');
        const elTotal = document.getElementById('inc-kpi-total');
        const elBadge = document.getElementById('inc-badge');

        if (elOpen) elOpen.textContent = String(openIncs.length);
        if (elOpenSub) elOpenSub.textContent = openIncs.length ? (majorOpen + ' Major/Crit \u00B7 ' + minorOpen + ' Minor open') : 'All incidents resolved';
        if (elMajor) elMajor.textContent = String(majorOpen);
        if (elRes) elRes.textContent = String(resolved);
        if (elTotal) elTotal.textContent = String(incs.length);
        if (elBadge) {
            elBadge.className = 'nv-pill ' + (openIncs.length ? 'is-warn' : 'is-good');
            elBadge.textContent = openIncs.length ? (openIncs.length + ' open') : 'All clear';
        }
    }

    function renderIncidents() {
        incBody.innerHTML = '';
        if (!state.incidents.length) {
            incBody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--nv-muted);padding:24px">No incidents logged.</td></tr>';
            return;
        }
        state.incidents.forEach((inc, idx) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><b class="nv-mono">' + esc(inc.id) + '</b></td>' +
                '<td>' + esc(inc.provider) + '</td>' +
                '<td><span class="nv-pill ' + sevClass(inc.severity) + '">' + esc(inc.severity) + '</span></td>' +
                '<td><span>' + esc(inc.title) + '</span>' + (inc.public_note ? '<div class="nv-adm-inc-sub">' + esc(inc.public_note) + '</div>' : '') + '</td>' +
                '<td><span class="nv-pill ' + incStatusClass(inc.status) + '">' + esc(inc.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-inc-rowbtn"' + (!state.canManage ? ' disabled' : '') + '>Update</button></td>';
            tr.querySelector('button').addEventListener('click', () => openUpdateModal(idx));
            incBody.appendChild(tr);
        });
    }

    function openCreateModal() {
        if (!state.canManage) return;
        const err = document.getElementById('inc-cm-err');
        if (err) { err.hidden = true; err.textContent = ''; }
        populateProviders(document.getElementById('inc-cm-provider'), '');
        document.getElementById('inc-cm-severity').value = 'Major';
        document.getElementById('inc-cm-headline').value = '';
        document.getElementById('inc-cm-status').value = 'Investigating';
        document.getElementById('inc-cm-note').value = '';
        createModal.hidden = false;
    }

    function openUpdateModal(idx) {
        const inc = state.incidents[idx];
        if (!inc) return;
        activeIncIdx = idx;
        const err = document.getElementById('inc-um-err');
        if (err) { err.hidden = true; err.textContent = ''; }
        document.getElementById('inc-um-title').textContent = 'Update ' + inc.id;
        document.getElementById('inc-um-sub').textContent = 'Post a status update and public note for ' + inc.provider + '.';
        populateProviders(document.getElementById('inc-um-provider'), inc.provider);
        document.getElementById('inc-um-severity').value = inc.severity || 'Minor';
        document.getElementById('inc-um-headline').value = inc.title || '';
        document.getElementById('inc-um-status').value = inc.status || 'Investigating';
        document.getElementById('inc-um-note').value = inc.public_note || '';
        updateModal.hidden = false;
    }

    document.querySelectorAll('[data-inc-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(document.getElementById(btn.getAttribute('data-inc-close'))));
    });
    [createModal, updateModal].forEach((m) => {
        if (m) m.addEventListener('click', (e) => { if (e.target === m) closeModal(m); });
    });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        [createModal, updateModal].forEach((m) => { if (m && !m.hidden) closeModal(m); });
    });

    document.getElementById('inc-log-btn')?.addEventListener('click', openCreateModal);

    document.getElementById('inc-create-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!state.canManage) return;
        const provider = document.getElementById('inc-cm-provider').value.trim();
        const severity = document.getElementById('inc-cm-severity').value;
        const title = document.getElementById('inc-cm-headline').value.trim();
        const status = document.getElementById('inc-cm-status').value;
        const publicNote = document.getElementById('inc-cm-note').value.trim();
        const err = document.getElementById('inc-cm-err');
        if (title.length < 6) {
            err.textContent = 'Enter a descriptive incident title (at least 6 characters).';
            err.hidden = false;
            document.getElementById('inc-cm-headline').focus();
            return;
        }
        err.hidden = true;
        const incId = 'INC-' + (403 + state.incidents.length);
        closeModal(createModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Log ' + incId,
            desc: provider + ' \u00B7 ' + severity + ' \u00B7 Status: ' + status + '.',
            confirmLabel: 'Log incident',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('incidents.update', {
                    mode: 'create',
                    id: incId,
                    provider,
                    severity,
                    title,
                    status,
                    public_note: publicNote,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to save incident.');
                    return false;
                }
                state.incidents.unshift({ id: incId, provider, severity, title, status, public_note: publicNote });
                renderIncidents();
                updateKpis();
                window.nvAdminUi.toast('Logged ' + incId + ' (' + status + ').');
                return true;
            },
        });
    });

    document.getElementById('inc-update-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (!state.canManage || activeIncIdx < 0 || !state.incidents[activeIncIdx]) return;
        const provider = document.getElementById('inc-um-provider').value.trim();
        const severity = document.getElementById('inc-um-severity').value;
        const title = document.getElementById('inc-um-headline').value.trim();
        const status = document.getElementById('inc-um-status').value;
        const publicNote = document.getElementById('inc-um-note').value.trim();
        const err = document.getElementById('inc-um-err');
        if (title.length < 6) {
            err.textContent = 'Enter a descriptive incident title (at least 6 characters).';
            err.hidden = false;
            document.getElementById('inc-um-headline').focus();
            return;
        }
        err.hidden = true;
        const incId = state.incidents[activeIncIdx].id;
        closeModal(updateModal);
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update ' + incId,
            desc: provider + ' \u00B7 ' + severity + ' \u00B7 Status: ' + status + '.',
            confirmLabel: 'Save update',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('incidents.update', {
                    mode: 'update',
                    id: incId,
                    provider,
                    severity,
                    title,
                    status,
                    public_note: publicNote,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Failed to update incident.');
                    return false;
                }
                Object.assign(state.incidents[activeIncIdx], { provider, severity, title, status, public_note: publicNote });
                renderIncidents();
                updateKpis();
                window.nvAdminUi.toast('Updated ' + incId + ' (' + status + ').');
                return true;
            },
        });
    });

    renderIncidents();
    updateKpis();
})();
</script>
