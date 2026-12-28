<?php

declare(strict_types=1);
/**
 * Admin Media Coverage Records (app/admin/pages/media-coverage.php)
 * Strictly single-function page for Media records (type === 'Media record').
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_editorial().
 */
$mcE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mcProfile = nv_adm_get_profile();
$mcCan     = !empty($mcProfile['permissions']['can_manage_cms']);
$mcRows    = array_values(array_filter(
    nv_adm_get_editorial(),
    static fn(array $r): bool => (string) ($r['type'] ?? '') === 'Media record'
));

$mcTotal    = count($mcRows);
$mcVerified = 0;
$mcPending  = 0;
$mcLatest   = '-';
foreach ($mcRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    if (in_array($st, ['verified', 'published', 'active'], true)) {
        $mcVerified++;
    } elseif (in_array($st, ['draft', 'in review'], true)) {
        $mcPending++;
    }
    $dt = (string) ($r['date'] ?? '');
    if ($dt !== '' && ($mcLatest === '-' || strcmp($dt, $mcLatest) > 0)) {
        $mcLatest = $dt;
    }
}

$mcPayload = [
    'canManage' => $mcCan,
    'roleLabel' => (string) ($mcProfile['role_label'] ?? 'Read only'),
    'rows'      => $mcRows,
];
$mcFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-mc { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-mc button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-mc-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-mc-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-mc-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-mc-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-mc-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-mc-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--mc-bg); color: var(--mc-fg);
}
.nv-adm-mc-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-mc-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-mc-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.mc-tone-emerald { --mc-bg: rgba(10, 143, 94, 0.12);  --mc-fg: #0a8f5e; }
.mc-tone-blue    { --mc-bg: rgba(43, 91, 255, 0.12);  --mc-fg: #2b5bff; }
.mc-tone-amber   { --mc-bg: rgba(245, 158, 11, 0.14); --mc-fg: #b45309; }
.mc-tone-violet  { --mc-bg: rgba(123, 92, 250, 0.13); --mc-fg: #6d4aff; }
html[data-theme="dark"] .mc-tone-emerald { --mc-bg: rgba(52, 211, 153, 0.18); --mc-fg: #6ee7b7; }
html[data-theme="dark"] .mc-tone-blue    { --mc-bg: rgba(96, 165, 250, 0.18); --mc-fg: #93c5fd; }
html[data-theme="dark"] .mc-tone-amber   { --mc-bg: rgba(251, 191, 36, 0.18); --mc-fg: #fcd34d; }
html[data-theme="dark"] .mc-tone-violet  { --mc-bg: rgba(167, 139, 250, 0.18); --mc-fg: #c4b5fd; }

.nv-adm-mc-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-mc-in, .nv-adm-mc-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-mc-in, html[data-theme="dark"] .nv-adm-mc-sel { background: var(--nv-card-2); }

.nv-adm-mc .nv-table th:first-child, .nv-adm-mc .nv-table td:first-child { padding-left: 20px; }
.nv-adm-mc .nv-table th:last-child, .nv-adm-mc .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-mc-type {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600; white-space: nowrap;
    background: rgba(10, 143, 94, 0.12); color: #0a8f5e;
}
html[data-theme="dark"] .nv-adm-mc-type { background: rgba(52, 211, 153, 0.2); color: #6ee7b7; }
.nv-adm-mc-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-mc-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-mc-modal[hidden] { display: none; }
.nv-adm-mc-mbox {
    width: 100%; max-width: 530px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-mc-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-mc-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-mc-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-mc-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-mc-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-mc-fgrid input, .nv-adm-mc-fgrid select { width: 100%; height: 38px; }
.nv-adm-mc-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-mc-merr[hidden] { display: none; }
.nv-adm-mc-mfoot {
    display: flex; justify-content: flex-end; align-items: center; gap: 8px; flex-wrap: wrap;
    margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line);
}

@media (max-width: 1024px) { .nv-adm-mc-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-mc-kgrid { grid-template-columns: 1fr; } .nv-adm-mc-fgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-mc">
    <?php if (!$mcCan): ?>
        <div class="nv-adm-rbac">Read-only media coverage view for <strong><?= $mcE($mcProfile['role_label'] ?? 'Read only') ?></strong>. Creating or editing media records requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-mc-kgrid" aria-label="Media coverage summary metrics">
        <article class="nv-adm-mc-kcard">
            <div class="nv-adm-mc-kcard__top">
                <span class="nv-adm-mc-kcard__lbl">Media records</span>
                <span class="nv-adm-mc-kcard__ico mc-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <strong class="nv-adm-mc-kcard__val" id="mc-kpi-total"><?= number_format($mcTotal) ?></strong>
            <span class="nv-adm-mc-kcard__sub">External coverage log</span>
        </article>
        <article class="nv-adm-mc-kcard">
            <div class="nv-adm-mc-kcard__top">
                <span class="nv-adm-mc-kcard__lbl">Verified</span>
                <span class="nv-adm-mc-kcard__ico mc-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <strong class="nv-adm-mc-kcard__val" id="mc-kpi-ver"><?= number_format($mcVerified) ?></strong>
            <span class="nv-adm-mc-kcard__sub">Confirmed mentions</span>
        </article>
        <article class="nv-adm-mc-kcard">
            <div class="nv-adm-mc-kcard__top">
                <span class="nv-adm-mc-kcard__lbl">Pending review</span>
                <span class="nv-adm-mc-kcard__ico mc-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            </div>
            <strong class="nv-adm-mc-kcard__val" id="mc-kpi-pend"><?= number_format($mcPending) ?></strong>
            <span class="nv-adm-mc-kcard__sub">Draft or in review</span>
        </article>
        <article class="nv-adm-mc-kcard">
            <div class="nv-adm-mc-kcard__top">
                <span class="nv-adm-mc-kcard__lbl">Latest date</span>
                <span class="nv-adm-mc-kcard__ico mc-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
            </div>
            <strong class="nv-adm-mc-kcard__val nv-mono" id="mc-kpi-latest" style="font-size:20px"><?= $mcE($mcLatest) ?></strong>
            <span class="nv-adm-mc-kcard__sub">Most recent clipping</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Media records">
        <div class="nv-chead">
            <div>
                <h2>Media records</h2>
                <small>Verified third-party press mentions and roundups, audit-logged on every save</small>
            </div>
            <div class="nv-adm-mc-tools">
                <input type="search" id="mc-search" class="nv-adm-mc-in" style="height:34px;min-width:210px" placeholder="Search title, ID, or team">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="mc-new-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$mcCan ? ' disabled' : '' ?>>+ New record</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Record title</th>
                        <th>Team</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="mc-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create / Edit Media Record Modal -->
<div class="nv-adm-mc-modal" id="mc-modal" hidden role="dialog" aria-modal="true" aria-labelledby="mc-m-title">
    <div class="nv-adm-mc-mbox">
        <div class="nv-adm-mc-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="mc-m-title" style="margin:0;font-size:17px">New media record</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Create or update a verified media coverage record.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="mc-m-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="mc-form" novalidate>
                <div class="nv-adm-mc-fgrid">
                    <div>
                        <label for="mc-f-id">Entry ID</label>
                        <input id="mc-f-id" class="nv-adm-mc-in nv-mono" readonly>
                    </div>
                    <div>
                        <label for="mc-f-type">Type</label>
                        <input id="mc-f-type" class="nv-adm-mc-in" value="Media record" readonly>
                    </div>
                    <div class="is-full">
                        <label for="mc-f-title">Record title</label>
                        <input id="mc-f-title" class="nv-adm-mc-in" required maxlength="180" placeholder="Enter mention or roundup title">
                    </div>
                    <div>
                        <label for="mc-f-author">Team</label>
                        <input id="mc-f-author" class="nv-adm-mc-in" required maxlength="100" placeholder="e.g. PR Team">
                    </div>
                    <div>
                        <label for="mc-f-date">Date</label>
                        <input id="mc-f-date" type="date" class="nv-adm-mc-in nv-mono" required>
                    </div>
                    <div class="is-full">
                        <label for="mc-f-status">Status</label>
                        <select id="mc-f-status" class="nv-adm-mc-sel">
                            <option value="Verified">Verified</option>
                            <option value="Published">Published</option>
                            <option value="Active">Active</option>
                            <option value="Draft">Draft</option>
                            <option value="In review">In review</option>
                            <option value="Archived">Archived</option>
                        </select>
                    </div>
                </div>
                <p id="mc-m-err" class="nv-adm-mc-merr" role="alert" hidden></p>
                <div class="nv-adm-mc-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="mc-m-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="mc-m-save" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$mcCan ? ' disabled' : '' ?>>Save record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($mcPayload, $mcFlags) ?>;
    const ENTRY_TYPE = 'Media record';
    const ID_PREFIX = 'MED';
    const DEFAULT_STATUS = 'Verified';
    const canManage = !!data.canManage;
    const rows = Array.isArray(data.rows) ? data.rows : [];
    let editingId = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const todayIso = () => new Date().toISOString().slice(0, 10);

    function statusPill(st) {
        if (['Published', 'Verified', 'Active'].includes(st)) return 'is-good';
        if (['Draft', 'In review'].includes(st)) return 'is-warn';
        return 'is-bad';
    }
    function nextId() {
        let maxN = 100;
        rows.forEach((r) => {
            const s = String(r.id || '');
            if (s.startsWith(ID_PREFIX + '-')) {
                const n = parseInt(s.slice(ID_PREFIX.length + 1), 10);
                if (!Number.isNaN(n)) maxN = Math.max(maxN, n);
            }
        });
        return ID_PREFIX + '-' + String(maxN + 1).padStart(3, '0');
    }

    function updateKpis() {
        let ver = 0, pend = 0, latest = '-';
        rows.forEach((r) => {
            const st = String(r.status || '').toLowerCase();
            if (['verified', 'published', 'active'].includes(st)) ver++;
            else if (['draft', 'in review'].includes(st)) pend++;
            const d = String(r.date || '');
            if (d && (latest === '-' || d > latest)) latest = d;
        });
        $('mc-kpi-total').textContent = rows.length.toLocaleString('en-US');
        $('mc-kpi-ver').textContent = ver.toLocaleString('en-US');
        $('mc-kpi-pend').textContent = pend.toLocaleString('en-US');
        $('mc-kpi-latest').textContent = latest;
    }

    function renderTable() {
        const q = ($('mc-search').value || '').trim().toLowerCase();
        const filtered = rows.filter((r) => !q || (r.id + ' ' + r.title + ' ' + r.author + ' ' + r.status).toLowerCase().includes(q));
        const body = $('mc-body');
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="7" class="nv-adm-mc-empty">No media records match this filter.</td></tr>';
            return;
        }
        body.innerHTML = '';
        filtered.forEach((r) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="ID"><b>' + esc(r.id) + '</b></td>' +
                '<td data-label="Type"><span class="nv-adm-mc-type">' + esc(r.type) + '</span></td>' +
                '<td data-label="Record title"><b>' + esc(r.title) + '</b></td>' +
                '<td data-label="Team">' + esc(r.author) + '</td>' +
                '<td class="nv-mono" data-label="Date">' + esc(r.date) + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusPill(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit</button></td>';
            tr.querySelector('button').addEventListener('click', () => openModal(r));
            body.appendChild(tr);
        });
    }

    function openModal(row) {
        editingId = row ? String(row.id) : null;
        $('mc-m-title').textContent = row ? ('Edit record ' + row.id) : 'New media record';
        $('mc-f-type').value = ENTRY_TYPE;
        $('mc-f-id').value = row ? String(row.id) : nextId();
        $('mc-f-title').value = row ? String(row.title || '') : '';
        $('mc-f-author').value = row ? String(row.author || '') : '';
        $('mc-f-date').value = row ? String(row.date || todayIso()) : todayIso();
        $('mc-f-status').value = row ? String(row.status || DEFAULT_STATUS) : DEFAULT_STATUS;
        $('mc-m-err').hidden = true;
        $('mc-modal').hidden = false;
    }

    $('mc-search').addEventListener('input', renderTable);
    $('mc-new-btn').addEventListener('click', () => { if (canManage) openModal(null); });
    ['mc-m-close', 'mc-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { $('mc-modal').hidden = true; }));
    $('mc-modal').addEventListener('click', (e) => { if (e.target === $('mc-modal')) $('mc-modal').hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !$('mc-modal').hidden) $('mc-modal').hidden = true; });

    $('mc-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const id = $('mc-f-id').value.trim();
        const title = $('mc-f-title').value.trim();
        const author = $('mc-f-author').value.trim();
        const date = $('mc-f-date').value.trim() || todayIso();
        const status = $('mc-f-status').value;
        const err = $('mc-m-err');
        if (!title || !author) {
            err.textContent = 'Record title and Team are required.';
            err.hidden = false;
            return;
        }
        err.hidden = true;
        $('mc-modal').hidden = true;
        const isEdit = editingId !== null;
        window.nvAdminUi.openAuditReasonModal({
            title: isEdit ? ('Update ' + id) : ('Create media record ' + id),
            desc: '"' + title + '" (' + status + ') will be saved to the media coverage log.',
            confirmLabel: isEdit ? 'Save changes' : 'Create record',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('editorial.save', { id, type: ENTRY_TYPE, title, author, date, status, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save record.'); return false; }
                if (isEdit) {
                    const existing = rows.find((r) => String(r.id) === editingId);
                    if (existing) { existing.type = ENTRY_TYPE; existing.title = title; existing.author = author; existing.date = date; existing.status = status; }
                } else {
                    rows.unshift({ id, type: ENTRY_TYPE, title, author, date, status });
                }
                updateKpis();
                renderTable();
                window.nvAdminUi.toast('Record ' + id + ' saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
    renderTable();
})();
</script>
