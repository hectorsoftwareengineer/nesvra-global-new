<?php

declare(strict_types=1);
/**
 * Admin CMS Public Landing Pages (app/admin/pages/cms.php)
 * Hydrated directly from app/data/site-config.php + app/data/seo.php (all real app/*.php pages).
 */
$cmsE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$cmsProfile = nv_adm_get_profile();
$cmsCan     = !empty($cmsProfile['permissions']['can_manage_cms']);
$cmsData    = nv_adm_get_cms();
$cmsPages   = is_array($cmsData['pages'] ?? null) ? array_values($cmsData['pages']) : [];

$cmsGroups = [];
$cmsPubCnt = 0; $cmsDraftCnt = 0; $cmsLastUpd = '-';
foreach ($cmsPages as $p) {
    $g = trim((string) ($p['group'] ?? 'Storefront'));
    if ($g !== '' && !in_array($g, $cmsGroups, true)) { $cmsGroups[] = $g; }
    $st = strtolower(trim((string) ($p['status'] ?? '')));
    if ($st === 'published') { $cmsPubCnt++; }
    elseif ($st === 'draft') { $cmsDraftCnt++; }
    $u = (string) ($p['updated'] ?? '');
    if ($u !== '' && ($cmsLastUpd === '-' || strcmp($u, $cmsLastUpd) > 0)) { $cmsLastUpd = $u; }
}
sort($cmsGroups);

$cmsPayload = ['canManage' => $cmsCan, 'pages' => $cmsPages];
$cmsFlags   = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-cms { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-cms button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac { padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245,158,11,.35); background: rgba(245,158,11,.09); color: var(--nv-warn,#b45309); font-size: 12.5px; font-weight: 600; }
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245,158,11,.14); }
.nv-adm-cms-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-cms-kcard { padding: 16px 18px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15,23,42,.16); }
.nv-adm-cms-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-cms-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); }
.nv-adm-cms-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-cms-filters { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 14px 20px; border-bottom: 1px solid var(--nv-line); }
.nv-adm-cms-in, .nv-adm-cms-sel { height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit; }
html[data-theme="dark"] .nv-adm-cms-in, html[data-theme="dark"] .nv-adm-cms-sel { background: var(--nv-card-2); }
.nv-adm-cms .nv-table th:first-child, .nv-adm-cms .nv-table td:first-child { padding-left: 20px; }
.nv-adm-cms .nv-table th:last-child, .nv-adm-cms .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-cms-modal { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-adm-cms-modal[hidden] { display: none; }
.nv-adm-cms-mbox { width: 100%; max-width: 520px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-adm-cms-mbox { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-adm-cms-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
@media (max-width: 1020px) { .nv-adm-cms-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-cms-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-cms">
    <?php if (!$cmsCan): ?>
        <div class="nv-adm-rbac">Read-only CMS view for <strong><?= $cmsE($cmsProfile['role_label']) ?></strong>. Editing public landing pages requires Content or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-cms-kgrid">
        <div class="nv-adm-cms-kcard"><span class="nv-adm-cms-kcard__lbl">Public landing pages</span><span class="nv-adm-cms-kcard__val" id="cms-k-total"><?= count($cmsPages) ?></span><span class="nv-adm-cms-kcard__sub">Verified live in app/*.php</span></div>
        <div class="nv-adm-cms-kcard"><span class="nv-adm-cms-kcard__lbl">Published</span><span class="nv-adm-cms-kcard__val" id="cms-k-pub"><?= $cmsPubCnt ?></span><span class="nv-adm-cms-kcard__sub">SEO metadata hydrated</span></div>
        <div class="nv-adm-cms-kcard"><span class="nv-adm-cms-kcard__lbl">Draft / Review</span><span class="nv-adm-cms-kcard__val" id="cms-k-draft"><?= $cmsDraftCnt ?></span><span class="nv-adm-cms-kcard__sub">Unpublished changes</span></div>
        <div class="nv-adm-cms-kcard"><span class="nv-adm-cms-kcard__lbl">Latest update</span><span class="nv-adm-cms-kcard__val" style="font-size:18px" id="cms-k-upd"><?= $cmsE($cmsLastUpd) ?></span><span class="nv-adm-cms-kcard__sub">From filemtime on disk</span></div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead"><div><h2>Public landing pages</h2><small>Live directory of every verified public page in app/*.php hydrated from app/data/site-config.php &amp; seo.php</small></div></div>
        <div class="nv-adm-cms-filters">
            <input type="search" id="cms-search" class="nv-adm-cms-in" style="min-width:220px;flex:1;max-width:320px" placeholder="Search title, file, slug, or description">
            <select id="cms-group" class="nv-adm-cms-sel">
                <option value="All">All groups</option>
                <?php foreach ($cmsGroups as $g): ?>
                    <option value="<?= $cmsE($g) ?>"><?= $cmsE($g) ?></option>
                <?php endforeach; ?>
            </select>
            <span id="cms-count" style="margin-left:auto;font-size:12px;color:var(--nv-muted);font-weight:600"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Page &amp; file</th>
                        <th>Group</th>
                        <th>SEO description</th>
                        <th>Updated</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="cms-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-cms-modal" id="cms-modal" hidden role="dialog" aria-modal="true" aria-labelledby="cms-m-title">
    <div class="nv-adm-cms-mbox"><div class="nv-adm-cms-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="cms-m-title" style="margin:0;font-size:17px">Edit landing page</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="cms-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <form id="cms-form" novalidate style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div><label for="cms-f-title" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Display title</label><input type="text" id="cms-f-title" class="nv-adm-cms-in" style="width:100%"></div>
            <div><label for="cms-f-desc" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Meta description</label><textarea id="cms-f-desc" class="nv-adm-cms-in" style="width:100%;height:84px;padding:9px 11px;resize:vertical"></textarea></div>
            <div><label for="cms-f-status" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Status</label><select id="cms-f-status" class="nv-adm-cms-sel" style="width:100%"><option value="Published">Published</option><option value="Draft">Draft</option><option value="Archived">Archived</option></select></div>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px;flex-wrap:wrap">
                <a id="cms-m-open" href="../index.php" target="_blank" rel="noopener" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 12px;font-size:12px;text-decoration:none">Open live page &rarr;</a>
                <div style="display:flex;gap:8px"><button type="button" class="nv-pbtn nv-pbtn--ghost" id="cms-m-cancel" style="height:34px;padding:0 14px">Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 16px"<?= !$cmsCan ? ' disabled' : '' ?>>Save page</button></div>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($cmsPayload, $cmsFlags) ?>;
    const pages = Array.isArray(data.pages) ? data.pages.slice() : [];
    const canManage = Boolean(data.canManage);
    let cur = null;
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const modal = $('cms-modal');

    function render() {
        const q = String($('cms-search').value || '').trim().toLowerCase();
        const grp = $('cms-group').value;
        const list = pages.filter((p) => (grp === 'All' || p.group === grp) && (!q || [p.title, p.file, p.slug, p.desc].join(' ').toLowerCase().includes(q)));
        $('cms-count').textContent = list.length + ' of ' + pages.length + ' pages';
        const body = $('cms-body');
        body.innerHTML = '';
        if (!list.length) {
            body.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:28px;color:var(--nv-muted)">No public pages match your filter.</td></tr>';
            return;
        }
        list.forEach((p) => {
            const cls = p.status === 'Published' ? 'is-good' : (p.status === 'Draft' ? 'is-warn' : 'is-bad');
            const descShort = String(p.desc || '').slice(0, 72) + (String(p.desc || '').length > 72 ? '...' : '');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><strong>' + esc(p.title) + '</strong><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(p.file || p.slug) + '</div></td>' +
                '<td><span class="nv-pill is-info">' + esc(p.group || 'Storefront') + '</span></td>' +
                '<td style="font-size:12.5px;color:var(--nv-muted);max-width:300px">' + esc(descShort || 'No meta description') + '</td>' +
                '<td class="nv-mono" style="font-size:12px">' + esc(p.updated) + '</td>' +
                '<td><span class="nv-pill ' + cls + '">' + esc(p.status) + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                cur = p;
                $('cms-m-title').textContent = 'Edit: ' + p.title;
                $('cms-f-title').value = p.title || '';
                $('cms-f-desc').value = p.desc || '';
                $('cms-f-status').value = p.status || 'Published';
                $('cms-m-open').href = p.href || ('../' + (p.file || 'index.php'));
                modal.hidden = false;
            });
            body.appendChild(tr);
        });
    }
    ['cms-m-close', 'cms-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    $('cms-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !cur) return;
        const title = $('cms-f-title').value.trim();
        const desc = $('cms-f-desc').value.trim();
        const status = $('cms-f-status').value;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update page ' + cur.file,
            desc: 'Saves display title, meta description, and status for the public landing page.',
            confirmLabel: 'Save page',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('cms.save', { section: 'page', slug: cur.slug, file: cur.file, title, desc, status, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                cur.title = title; cur.desc = desc; cur.status = status; cur.updated = new Date().toISOString().slice(0, 10);
                $('cms-k-pub').textContent = String(pages.filter((x) => x.status === 'Published').length);
                $('cms-k-draft').textContent = String(pages.filter((x) => x.status === 'Draft').length);
                render();
                window.nvAdminUi.toast(cur.file + ' updated.');
                return true;
            },
        });
    });
    $('cms-search').addEventListener('input', render);
    $('cms-group').addEventListener('change', render);
    render();
})();
</script>
