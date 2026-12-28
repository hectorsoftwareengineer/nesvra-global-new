<?php

declare(strict_types=1);
/**
 * Admin Newsroom Press Releases (app/admin/pages/newsroom.php)
 * Strictly single-function page for Press releases (type === 'Press release').
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_editorial().
 */
$nrE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$nrProfile = nv_adm_get_profile();
$nrCan     = !empty($nrProfile['permissions']['can_manage_cms']);
$nrRows    = array_values(array_filter(
    nv_adm_get_editorial(),
    static fn(array $r): bool => (string) ($r['type'] ?? '') === 'Press release'
));

$nrTotal  = count($nrRows);
$nrPub    = 0;
$nrDraft  = 0;
$nrLatest = '-';
foreach ($nrRows as $r) {
    $st = strtolower(trim((string) ($r['status'] ?? '')));
    if (in_array($st, ['published', 'verified', 'active'], true)) {
        $nrPub++;
    } elseif (in_array($st, ['draft', 'in review'], true)) {
        $nrDraft++;
    }
    $dt = (string) ($r['date'] ?? '');
    if ($dt !== '' && ($nrLatest === '-' || strcmp($dt, $nrLatest) > 0)) {
        $nrLatest = $dt;
    }
}

$nrPayload = [
    'canManage' => $nrCan,
    'roleLabel' => (string) ($nrProfile['role_label'] ?? 'Read only'),
    'rows'      => $nrRows,
];
$nrFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-nr { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-nr button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-nr-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-nr-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-nr-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-nr-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-nr-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-nr-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--nr-bg); color: var(--nr-fg);
}
.nv-adm-nr-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-nr-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-nr-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.nr-tone-orange  { --nr-bg: rgba(255, 138, 0, 0.14);  --nr-fg: #c26400; }
.nr-tone-emerald { --nr-bg: rgba(10, 143, 94, 0.12);  --nr-fg: #0a8f5e; }
.nr-tone-amber   { --nr-bg: rgba(245, 158, 11, 0.14); --nr-fg: #b45309; }
.nr-tone-violet  { --nr-bg: rgba(123, 92, 250, 0.13); --nr-fg: #6d4aff; }
html[data-theme="dark"] .nr-tone-orange  { --nr-bg: rgba(251, 146, 60, 0.2);  --nr-fg: #fdba74; }
html[data-theme="dark"] .nr-tone-emerald { --nr-bg: rgba(52, 211, 153, 0.18); --nr-fg: #6ee7b7; }
html[data-theme="dark"] .nr-tone-amber   { --nr-bg: rgba(251, 191, 36, 0.18); --nr-fg: #fcd34d; }
html[data-theme="dark"] .nr-tone-violet  { --nr-bg: rgba(167, 139, 250, 0.18); --nr-fg: #c4b5fd; }

.nv-adm-nr-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-nr-in, .nv-adm-nr-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-nr-in, html[data-theme="dark"] .nv-adm-nr-sel { background: var(--nv-card-2); }

.nv-adm-nr .nv-table th:first-child, .nv-adm-nr .nv-table td:first-child { padding-left: 20px; }
.nv-adm-nr .nv-table th:last-child, .nv-adm-nr .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-nr-type {
    display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px;
    font-size: 11.5px; font-weight: 600; white-space: nowrap;
    background: rgba(255, 138, 0, 0.14); color: #c26400;
}
html[data-theme="dark"] .nv-adm-nr-type { background: rgba(251, 146, 60, 0.2); color: #fdba74; }
.nv-adm-nr-meta { margin-top: 3px; font-size: 11.5px; color: var(--nv-muted); line-height: 1.3; }
.nv-adm-nr-link { display: inline-flex; align-items: center; gap: 4px; text-decoration: none; height: 35px; padding: 0 13px; font-size: 12.5px; }
.nv-adm-nr-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-nr-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-nr-modal[hidden] { display: none; }
.nv-adm-nr-mbox {
    width: 100%; max-width: 530px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-nr-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-nr-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-nr-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-nr-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-nr-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-nr-fgrid input, .nv-adm-nr-fgrid select { width: 100%; height: 38px; }
.nv-adm-nr-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-nr-merr[hidden] { display: none; }
.nv-adm-nr-mfoot {
    display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;
    margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line);
}
.nv-adm-nr-mfoot__r { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

@media (max-width: 1024px) { .nv-adm-nr-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-nr-kgrid { grid-template-columns: 1fr; } .nv-adm-nr-fgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-nr">
    <?php if (!$nrCan): ?>
        <div class="nv-adm-rbac">Read-only newsroom view for <strong><?= $nrE($nrProfile['role_label'] ?? 'Read only') ?></strong>. Creating or editing press releases requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-nr-kgrid" aria-label="Press releases summary metrics">
        <article class="nv-adm-nr-kcard">
            <div class="nv-adm-nr-kcard__top">
                <span class="nv-adm-nr-kcard__lbl">Press releases</span>
                <span class="nv-adm-nr-kcard__ico nr-tone-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/></svg></span>
            </div>
            <strong class="nv-adm-nr-kcard__val" id="nr-kpi-total"><?= number_format($nrTotal) ?></strong>
            <span class="nv-adm-nr-kcard__sub">Official newsroom notices</span>
        </article>
        <article class="nv-adm-nr-kcard">
            <div class="nv-adm-nr-kcard__top">
                <span class="nv-adm-nr-kcard__lbl">Published</span>
                <span class="nv-adm-nr-kcard__ico nr-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>
            </div>
            <strong class="nv-adm-nr-kcard__val" id="nr-kpi-pub"><?= number_format($nrPub) ?></strong>
            <span class="nv-adm-nr-kcard__sub">Released publicly</span>
        </article>
        <article class="nv-adm-nr-kcard">
            <div class="nv-adm-nr-kcard__top">
                <span class="nv-adm-nr-kcard__lbl">Draft &amp; review</span>
                <span class="nv-adm-nr-kcard__ico nr-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>
            </div>
            <strong class="nv-adm-nr-kcard__val" id="nr-kpi-draft"><?= number_format($nrDraft) ?></strong>
            <span class="nv-adm-nr-kcard__sub">Awaiting sign-off</span>
        </article>
        <article class="nv-adm-nr-kcard">
            <div class="nv-adm-nr-kcard__top">
                <span class="nv-adm-nr-kcard__lbl">Latest date</span>
                <span class="nv-adm-nr-kcard__ico nr-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
            </div>
            <strong class="nv-adm-nr-kcard__val nv-mono" id="nr-kpi-latest" style="font-size:20px"><?= $nrE($nrLatest) ?></strong>
            <span class="nv-adm-nr-kcard__sub">Most recent release</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="Press releases">
        <div class="nv-chead">
            <div>
                <h2>Press releases</h2>
                <small>Official NESVRA newsroom announcements and briefings, audit-logged on every save</small>
            </div>
            <div class="nv-adm-nr-tools">
                <input type="search" id="nr-search" class="nv-adm-nr-in" style="height:34px;min-width:210px" placeholder="Search title, category, slug, or desk">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="nr-new-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$nrCan ? ' disabled' : '' ?>>+ New release</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Release title</th>
                        <th>Desk</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="nr-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Create / Edit Press Release Modal -->
<div class="nv-adm-nr-modal" id="nr-modal" hidden role="dialog" aria-modal="true" aria-labelledby="nr-m-title">
    <div class="nv-adm-nr-mbox">
        <div class="nv-adm-nr-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="nr-m-title" style="margin:0;font-size:17px">New press release</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Create or update an official newsroom press release.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nr-m-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="nr-form" novalidate>
                <div class="nv-adm-nr-fgrid">
                    <div>
                        <label for="nr-f-id">Entry ID</label>
                        <input id="nr-f-id" class="nv-adm-nr-in nv-mono" readonly>
                    </div>
                    <div>
                        <label for="nr-f-cat">Category</label>
                        <input id="nr-f-cat" class="nv-adm-nr-in" required maxlength="60" placeholder="e.g. Company News, Partnerships">
                    </div>
                    <div class="is-full">
                        <label for="nr-f-title">Release title</label>
                        <input id="nr-f-title" class="nv-adm-nr-in" required maxlength="180" placeholder="Enter press release headline">
                    </div>
                    <div>
                        <label for="nr-f-slug">URL slug</label>
                        <input id="nr-f-slug" class="nv-adm-nr-in nv-mono" maxlength="120" placeholder="auto-generated-from-title">
                    </div>
                    <div>
                        <label for="nr-f-read">Read time (min)</label>
                        <input id="nr-f-read" type="number" min="1" max="60" step="1" class="nv-adm-nr-in nv-mono" placeholder="3">
                    </div>
                    <div>
                        <label for="nr-f-author">Desk</label>
                        <input id="nr-f-author" class="nv-adm-nr-in" required maxlength="100" placeholder="e.g. Comms Desk">
                    </div>
                    <div>
                        <label for="nr-f-date">Date</label>
                        <input id="nr-f-date" type="date" class="nv-adm-nr-in nv-mono" required>
                    </div>
                    <div class="is-full">
                        <label for="nr-f-status">Status</label>
                        <select id="nr-f-status" class="nv-adm-nr-sel">
                            <option value="Published">Published</option>
                            <option value="Draft">Draft</option>
                            <option value="Verified">Verified</option>
                            <option value="Active">Active</option>
                            <option value="In review">In review</option>
                            <option value="Archived">Archived</option>
                        </select>
                    </div>
                </div>
                <p id="nr-m-err" class="nv-adm-nr-merr" role="alert" hidden></p>
                <div class="nv-adm-nr-mfoot">
                    <div>
                        <a id="nr-m-open" class="nv-pbtn nv-pbtn--ghost nv-adm-nr-link" href="#" target="_blank" rel="noopener noreferrer" hidden>Open live &rarr;</a>
                    </div>
                    <div class="nv-adm-nr-mfoot__r">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nr-m-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="nr-m-save" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$nrCan ? ' disabled' : '' ?>>Save release</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($nrPayload, $nrFlags) ?>;
    const ENTRY_TYPE = 'Press release';
    const ID_PREFIX = 'PRS';
    const DEFAULT_STATUS = 'Draft';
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
        let pub = 0, draft = 0, latest = '-';
        rows.forEach((r) => {
            const st = String(r.status || '').toLowerCase();
            if (['published', 'verified', 'active'].includes(st)) pub++;
            else if (['draft', 'in review'].includes(st)) draft++;
            const d = String(r.date || '');
            if (d && (latest === '-' || d > latest)) latest = d;
        });
        $('nr-kpi-total').textContent = rows.length.toLocaleString('en-US');
        $('nr-kpi-pub').textContent = pub.toLocaleString('en-US');
        $('nr-kpi-draft').textContent = draft.toLocaleString('en-US');
        $('nr-kpi-latest').textContent = latest;
    }

    function slugify(s) {
        return String(s || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 100);
    }

    function renderTable() {
        const q = ($('nr-search').value || '').trim().toLowerCase();
        const filtered = rows.filter((r) => !q || [r.id, r.title, r.category, r.slug, r.author, r.status].join(' ').toLowerCase().includes(q));
        const body = $('nr-body');
        if (!filtered.length) {
            body.innerHTML = '<tr><td colspan="7" class="nv-adm-nr-empty">No press releases match this filter.</td></tr>';
            return;
        }
        body.innerHTML = '';
        filtered.forEach((r) => {
            const cat = r.category || 'Company News';
            const readMin = Number(r.read || 0);
            const slugText = r.slug ? ('/' + r.slug) : '';
            const metaParts = [];
            if (slugText) metaParts.push('<span class="nv-mono">' + esc(slugText) + '</span>');
            if (readMin > 0) metaParts.push(esc(readMin) + ' min read');
            const metaHtml = metaParts.length ? '<div class="nv-adm-nr-meta">' + metaParts.join(' &middot; ') + '</div>' : '';

            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td class="nv-mono" data-label="ID"><b>' + esc(r.id) + '</b></td>' +
                '<td data-label="Category"><span class="nv-adm-nr-type">' + esc(cat) + '</span></td>' +
                '<td data-label="Release title"><b>' + esc(r.title) + '</b>' + metaHtml + '</td>' +
                '<td data-label="Desk">' + esc(r.author) + '</td>' +
                '<td class="nv-mono" data-label="Date">' + esc(r.date) + '</td>' +
                '<td data-label="Status"><span class="nv-pill ' + statusPill(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit</button></td>';
            tr.querySelector('button').addEventListener('click', () => openModal(r));
            body.appendChild(tr);
        });
    }

    function openModal(row) {
        editingId = row ? String(row.id) : null;
        $('nr-m-title').textContent = row ? ('Edit release ' + row.id) : 'New press release';
        $('nr-f-cat').value = row ? String(row.category || 'Company News') : 'Company News';
        $('nr-f-id').value = row ? String(row.id) : nextId();
        $('nr-f-title').value = row ? String(row.title || '') : '';
        $('nr-f-slug').value = row ? String(row.slug || '') : '';
        $('nr-f-read').value = row && Number(row.read || 0) > 0 ? String(row.read) : '3';
        $('nr-f-author').value = row ? String(row.author || '') : '';
        $('nr-f-date').value = row ? String(row.date || todayIso()) : todayIso();
        $('nr-f-status').value = row ? String(row.status || DEFAULT_STATUS) : DEFAULT_STATUS;
        const openLink = $('nr-m-open');
        if (row && row.slug) {
            openLink.href = '../newsroom.php?slug=' + encodeURIComponent(String(row.slug));
            openLink.hidden = false;
        } else {
            openLink.hidden = true;
            openLink.href = '#';
        }
        $('nr-m-err').hidden = true;
        $('nr-modal').hidden = false;
    }

    $('nr-search').addEventListener('input', renderTable);
    $('nr-new-btn').addEventListener('click', () => { if (canManage) openModal(null); });
    ['nr-m-close', 'nr-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { $('nr-modal').hidden = true; }));
    $('nr-modal').addEventListener('click', (e) => { if (e.target === $('nr-modal')) $('nr-modal').hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !$('nr-modal').hidden) $('nr-modal').hidden = true; });

    $('nr-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const id = $('nr-f-id').value.trim();
        const category = $('nr-f-cat').value.trim() || 'Company News';
        const title = $('nr-f-title').value.trim();
        const slug = slugify($('nr-f-slug').value.trim() || title);
        const read = Math.max(1, Math.min(60, Math.round(Number($('nr-f-read').value || 3))));
        const author = $('nr-f-author').value.trim();
        const date = $('nr-f-date').value.trim() || todayIso();
        const status = $('nr-f-status').value;
        const err = $('nr-m-err');
        if (!title || !author) {
            err.textContent = 'Release title and Desk are required.';
            err.hidden = false;
            return;
        }
        err.hidden = true;
        $('nr-modal').hidden = true;
        const isEdit = editingId !== null;
        window.nvAdminUi.openAuditReasonModal({
            title: isEdit ? ('Update ' + id) : ('Create press release ' + id),
            desc: '"' + title + '" (' + category + ' / ' + status + ') will be saved to the newsroom directory.',
            confirmLabel: isEdit ? 'Save changes' : 'Create release',
            onConfirm: async (reason) => {
                const payload = { id, type: ENTRY_TYPE, category, slug, read, title, author, date, status, reason };
                const res = await window.nvAdminApi.dispatch('editorial.save', payload);
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save release.'); return false; }
                if (isEdit) {
                    const existing = rows.find((r) => String(r.id) === editingId);
                    if (existing) {
                        existing.type = ENTRY_TYPE;
                        existing.category = category;
                        existing.slug = slug;
                        existing.read = read;
                        existing.title = title;
                        existing.author = author;
                        existing.date = date;
                        existing.status = status;
                    }
                } else {
                    rows.unshift({ id, type: ENTRY_TYPE, category, slug, read, title, author, date, status });
                }
                updateKpis();
                renderTable();
                window.nvAdminUi.toast('Release ' + id + ' saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
    renderTable();
})();
</script>
