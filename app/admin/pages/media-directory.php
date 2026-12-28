<?php

declare(strict_types=1);
/**
 * Admin Media Directory / PR Contacts (app/admin/pages/media-directory.php)
 * Strictly single-function page for PR contacts (type === 'PR contact').
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_editorial().
 */
$mdE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mdProfile = nv_adm_get_profile();
$mdCan     = !empty($mdProfile['permissions']['can_manage_cms']);
$mdRows    = array_values(array_filter(
    nv_adm_get_editorial(),
    static fn(array $r): bool => (string) ($r['type'] ?? '') === 'PR contact'
));

$mdTotal   = count($mdRows);
$mdActive  = 0;
$mdOutlets = [];
$mdLatest  = '-';
foreach ($mdRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    if (in_array($st, ['active', 'verified', 'published'], true)) {
        $mdActive++;
    }
    $out = trim((string) ($r['author'] ?? ''));
    if ($out !== '' && !in_array($out, $mdOutlets, true)) {
        $mdOutlets[] = $out;
    }
    $dt = (string) ($r['date'] ?? '');
    if ($dt !== '' && ($mdLatest === '-' || strcmp($dt, $mdLatest) > 0)) {
        $mdLatest = $dt;
    }
}

$mdPayload = [
    'canManage' => $mdCan,
    'roleLabel' => (string) ($mdProfile['role_label'] ?? 'Read only'),
    'rows'      => $mdRows,
];
$mdFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-md { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-md button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-md-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-md-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-md-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-md-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-md-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-md-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--md-bg); color: var(--md-fg);
}
.nv-adm-md-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-md-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-md-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.md-tone-violet  { --md-bg: rgba(123, 92, 250, 0.13); --md-fg: #6d4aff; }
.md-tone-emerald { --md-bg: rgba(10, 143, 94, 0.12);  --md-fg: #0a8f5e; }
.md-tone-blue    { --md-bg: rgba(43, 91, 255, 0.12);  --md-fg: #2b5bff; }
.md-tone-amber   { --md-bg: rgba(245, 158, 11, 0.14); --md-fg: #b45309; }
html[data-theme="dark"] .md-tone-violet  { --md-bg: rgba(167, 139, 250, 0.18); --md-fg: #c4b5fd; }
html[data-theme="dark"] .md-tone-emerald { --md-bg: rgba(52, 211, 153, 0.18); --md-fg: #6ee7b7; }
html[data-theme="dark"] .md-tone-blue    { --md-bg: rgba(96, 165, 250, 0.18); --md-fg: #93c5fd; }
html[data-theme="dark"] .md-tone-amber   { --md-bg: rgba(251, 191, 36, 0.18); --md-fg: #fcd34d; }

.nv-adm-md-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-md-in, .nv-adm-md-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-md-in, html[data-theme="dark"] .nv-adm-md-sel { background: var(--nv-card-2); }

.nv-adm-md .nv-table th:first-child, .nv-adm-md .nv-table td:first-child { padding-left: 20px; }
.nv-adm-md .nv-table th:last-child, .nv-adm-md .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-md-type {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600; white-space: nowrap;
    background: rgba(123, 92, 250, 0.13); color: #6d4aff;
}
html[data-theme="dark"] .nv-adm-md-type { background: rgba(167, 139, 250, 0.2); color: #c4b5fd; }
.nv-adm-md-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-md-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-md-modal[hidden] { display: none; }
.nv-adm-md-mbox {
    width: 100%; max-width: 530px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-md-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-md-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-md-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-md-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-md-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-md-fgrid input, .nv-adm-md-fgrid select { width: 100%; height: 38px; }
.nv-adm-md-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-md-merr[hidden] { display: none; }
.nv-adm-md-mfoot {
    display: flex; justify-content: flex-end; align-items: center; gap: 8px; flex-wrap: wrap;
    margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line);
}

@media (max-width: 1024px) { .nv-adm-md-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-md-kgrid { grid-template-columns: 1fr; } .nv-adm-md-fgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-md">
    <?php if (!$mdCan): ?>
        <div class="nv-adm-rbac">Read-only media directory for <strong><?= $mdE($mdProfile['role_label'] ?? 'Read only') ?></strong>. Creating or editing PR contacts requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-md-kgrid" aria-label="PR contacts summary metrics">
        <article class="nv-adm-md-kcard">
            <div class="nv-adm-md-kcard__top">
                <span class="nv-adm-md-kcard__lbl">PR contacts</span>
                <span class="nv-adm-md-kcard__ico md-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
            </div>
            <strong class="nv-adm-md-kcard__val" id="md-kpi-total"><?= number_format($mdTotal) ?></strong>
            <span class="nv-adm-md-kcard__sub">Journalists &amp; desks</span>
        </article>
        <article class="nv-adm-md-kcard">
            <div class="nv-adm-md-kcard__top">
                <span class="nv-adm-md-kcard__lbl">Active contacts</span>
                <span class="nv-adm-md-kcard__ico md-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-md-kcard__val" id="md-kpi-active"><?= number_format($mdActive) ?></strong>
            <span class="nv-adm-md-kcard__sub">Available for outreach</span>
        </article>
        <article class="nv-adm-md-kcard">
            <div class="nv-adm-md-kcard__top">
                <span class="nv-adm-md-kcard__lbl">Outlets covered</span>
                <span class="nv-adm-md-kcard__ico md-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
            </div>
            <strong class="nv-adm-md-kcard__val" id="md-kpi-outlets"><?= number_format(count($mdOutlets)) ?></strong>
            <span class="nv-adm-md-kcard__sub">Unique publications</span>
        </article>
        <article class="nv-adm-md-kcard">
            <div class="nv-adm-md-kcard__top">
                <span class="nv-adm-md-kcard__lbl">Latest update</span>
                <span class="nv-adm-md-kcard__ico md-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
            </div>
            <strong class="nv-adm-md-kcard__val nv-mono" id="md-kpi-latest" style="font-size:20px"><?= $mdE($mdLatest) ?></strong>
            <span class="nv-adm-md-kcard__sub">Most recent entry</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="PR contacts directory">
        <div class="nv-chead">
            <div>
                <h2>PR contacts</h2>
                <small>Media directory of journalists, editors, and beats, audit-logged on every save</small>
            </div>
            <div class="nv-adm-md-tools">
                <input type="search" id="md-search" class="nv-adm-md-in" style="height:34px;min-width:210px" placeholder="Search name, ID, or outlet">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="md-new-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$mdCan ? ' disabled' : '' ?>>+ New contact</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Name &amp; beat</th>
                        <th>Outlet</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="md-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create / Edit PR Contact Modal -->
<div class="nv-adm-md-modal" id="md-modal" hidden role="dialog" aria-modal="true" aria-labelledby="md-m-title">
    <div class="nv-adm-md-mbox">
        <div class="nv-adm-md-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="md-m-title" style="margin:0;font-size:17px">New PR contact</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Create or update a journalist or media desk contact.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="md-m-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="md-form" novalidate>
                <div class="nv-adm-md-fgrid">
                    <div>
                        <label for="md-f-id">Entry ID</label>
                        <input id="md-f-id" class="nv-adm-md-in nv-mono" readonly>
                    </div>
                    <div>
                        <label for="md-f-type">Type</label>
                        <input id="md-f-type" class="nv-adm-md-in" value="PR contact" readonly>
                    </div>
                    <div class="is-full">
                        <label for="md-f-title">Name &amp; beat</label>
                        <input id="md-f-title" class="nv-adm-md-in" required maxlength="180" placeholder="Enter contact name and beat">
                    </div>
                    <div>
                        <label for="md-f-author">Outlet</label>
                        <input id="md-f-author" class="nv-adm-md-in" required maxlength="100" placeholder="e.g. TechCabal">
                    </div>
                    <div>
                        <label for="md-f-date">Date</label>
                        <input id="md-f-date" type="date" class="nv-adm-md-in nv-mono" required>
                    </div>
                    <div class="is-full">
                        <label for="md-f-status">Status</label>
                        <select id="md-f-status" class="nv-adm-md-sel">
                            <option value="Active">Active</option>
                            <option value="Verified">Verified</option>
                            <option value="Published">Published</option>
                            <option value="Draft">Draft</option>
                            <option value="In review">In review</option>
                            <option value="Archived">Archived</option>
                        </select>
                    </div>
                </div>
                <p id="md-m-err" class="nv-adm-md-merr" role="alert" hidden></p>
                <div class="nv-adm-md-mfoot">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="md-m-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" id="md-m-save" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$mdCan ? ' disabled' : '' ?>>Save contact</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($mdPayload, $mdFlags) ?>;
    const ENTRY_TYPE = 'PR contact';
    const ID_PREFIX = 'JRN';
    const DEFAULT_STATUS = 'Active';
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
        let active = 0, latest = '-';
        const outlets = new Set();
        rows.forEach((r) => {
            const st = String(r.status || '').toLowerCase();
            if (['active', 'verified', 'published'].includes(st)) active++;
            const o = String(r.author || '').trim();
            if (o) outlets.add(o);
            const d = String(r.date || '');
            if (d && (latest === '-' || d > latest)) latest = d;
        });
        $('md-kpi-total').textContent = rows.length.toLocaleString('en-US');
        $('md-kpi-active').textContent = active.toLocaleString('en-US');
        $('md-kpi-outlets').textContent = outlets.size.toLocaleString('en-US');
        $('md-kpi-latest').textContent = latest;
    }

    function renderTable() {
        const q = ($('md-search').value || '').trim().toLowerCase();
        const filtered = rows.filter((r) => !q || (r.id + ' ' + r.title + ' ' + r.author + ' ' + r.status).toLowerCase().includes(q));
        const body = $('md-body');
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="7" class="nv-adm-md-empty">No PR contacts match this filter.</td></tr>';
            return;
        }
        body.innerHTML = '';
        filtered.forEach((r) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="ID"><b>' + esc(r.id) + '</b></td>' +
                '<td data-label="Type"><span class="nv-adm-md-type">' + esc(r.type) + '</span></td>' +
                '<td data-label="Name &amp; beat"><b>' + esc(r.title) + '</b></td>' +
                '<td data-label="Outlet">' + esc(r.author) + '</td>' +
                '<td class="nv-mono" data-label="Date">' + esc(r.date) + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusPill(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit</button></td>';
            tr.querySelector('button').addEventListener('click', () => openModal(r));
            body.appendChild(tr);
        });
    }

    function openModal(row) {
        editingId = row ? String(row.id) : null;
        $('md-m-title').textContent = row ? ('Edit contact ' + row.id) : 'New PR contact';
        $('md-f-type').value = ENTRY_TYPE;
        $('md-f-id').value = row ? String(row.id) : nextId();
        $('md-f-title').value = row ? String(row.title || '') : '';
        $('md-f-author').value = row ? String(row.author || '') : '';
        $('md-f-date').value = row ? String(row.date || todayIso()) : todayIso();
        $('md-f-status').value = row ? String(row.status || DEFAULT_STATUS) : DEFAULT_STATUS;
        $('md-m-err').hidden = true;
        $('md-modal').hidden = false;
    }

    $('md-search').addEventListener('input', renderTable);
    $('md-new-btn').addEventListener('click', () => { if (canManage) openModal(null); });
    ['md-m-close', 'md-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { $('md-modal').hidden = true; }));
    $('md-modal').addEventListener('click', (e) => { if (e.target === $('md-modal')) $('md-modal').hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !$('md-modal').hidden) $('md-modal').hidden = true; });

    $('md-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const id = $('md-f-id').value.trim();
        const title = $('md-f-title').value.trim();
        const author = $('md-f-author').value.trim();
        const date = $('md-f-date').value.trim() || todayIso();
        const status = $('md-f-status').value;
        const err = $('md-m-err');
        if (!title || !author) {
            err.textContent = 'Name & beat and Outlet are required.';
            err.hidden = false;
            return;
        }
        err.hidden = true;
        $('md-modal').hidden = true;
        const isEdit = editingId !== null;
        window.nvAdminUi.openAuditReasonModal({
            title: isEdit ? ('Update ' + id) : ('Create PR contact ' + id),
            desc: '"' + title + '" (' + status + ') will be saved to the media directory.',
            confirmLabel: isEdit ? 'Save changes' : 'Create contact',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('editorial.save', { id, type: ENTRY_TYPE, title, author, date, status, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save contact.'); return false; }
                if (isEdit) {
                    const existing = rows.find((r) => String(r.id) === editingId);
                    if (existing) { existing.type = ENTRY_TYPE; existing.title = title; existing.author = author; existing.date = date; existing.status = status; }
                } else {
                    rows.unshift({ id, type: ENTRY_TYPE, title, author, date, status });
                }
                updateKpis();
                renderTable();
                window.nvAdminUi.toast('Contact ' + id + ' saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
    renderTable();
})();
</script>
