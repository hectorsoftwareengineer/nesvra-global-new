<?php

declare(strict_types=1);
/**
 * Admin Homepage Sections (app/admin/pages/sections.php)
 * Hydrated directly from app/data/site-config.php (all 19 real sections in app/index.php).
 */
$secE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$secProfile = nv_adm_get_profile();
$secCan     = !empty($secProfile['permissions']['can_manage_cms']);
$secData    = nv_adm_get_cms();
$secList    = is_array($secData['sections'] ?? null) ? array_values($secData['sections']) : [];
usort($secList, static fn(array $a, array $b): int => ((int) ($a['order'] ?? 0)) <=> ((int) ($b['order'] ?? 0)));

$secTotal  = count($secList);
$secActive = count(array_filter($secList, static fn(array $s): bool => !empty($s['enabled'])));
$secHidden = $secTotal - $secActive;
$secDark   = count(array_filter($secList, static fn(array $s): bool => ($s['theme'] ?? 'light') === 'dark'));

$secPayload = ['canManage' => $secCan, 'sections' => $secList];
$secFlags   = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-sec { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-sec button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac { padding: 10px 14px; border-radius: 12px; border: 1px solid rgba(245,158,11,.35); background: rgba(245,158,11,.09); color: var(--nv-warn,#b45309); font-size: 12.5px; font-weight: 600; }
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245,158,11,.14); }
.nv-adm-sec-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-sec-kcard { padding: 16px 18px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15,23,42,.16); }
.nv-adm-sec-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-sec-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); }
.nv-adm-sec-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-sec .nv-table th:first-child, .nv-adm-sec .nv-table td:first-child { padding-left: 20px; }
.nv-adm-sec .nv-table th:last-child, .nv-adm-sec .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-sec-ord { display: inline-grid; place-items: center; min-width: 30px; height: 26px; padding: 0 8px; border-radius: 8px; background: var(--nv-card-2); border: 1px solid var(--nv-line-2); font-family: var(--nv-mono); font-size: 12px; font-weight: 700; }
.nv-adm-sec-modal { position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15,23,42,.56); backdrop-filter: blur(4px); }
.nv-adm-sec-modal[hidden] { display: none; }
.nv-adm-sec-mbox { width: 100%; max-width: 480px; padding: 8px; border-radius: 22px; background: linear-gradient(180deg,#fcfcfd 0%,#f1f3f7 100%); box-shadow: 0 28px 64px rgba(15,23,42,.34); }
html[data-theme="dark"] .nv-adm-sec-mbox { background: linear-gradient(180deg,#24252b 0%,#1a1b20 100%); }
.nv-adm-sec-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-sec-in { width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; }
@media (max-width: 1020px) { .nv-adm-sec-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 560px) { .nv-adm-sec-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-sec">
    <?php if (!$secCan): ?>
        <div class="nv-adm-rbac">Read-only homepage layout for <strong><?= $secE($secProfile['role_label']) ?></strong>. Reordering or toggling sections requires Content or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-sec-kgrid">
        <div class="nv-adm-sec-kcard"><span class="nv-adm-sec-kcard__lbl">Homepage sections</span><span class="nv-adm-sec-kcard__val" id="sec-k-total"><?= $secTotal ?></span><span class="nv-adm-sec-kcard__sub">Exact DOM order of app/index.php</span></div>
        <div class="nv-adm-sec-kcard"><span class="nv-adm-sec-kcard__lbl">Visible live</span><span class="nv-adm-sec-kcard__val" id="sec-k-act"><?= $secActive ?></span><span class="nv-adm-sec-kcard__sub">Rendered to visitors</span></div>
        <div class="nv-adm-sec-kcard"><span class="nv-adm-sec-kcard__lbl">Hidden</span><span class="nv-adm-sec-kcard__val" id="sec-k-hid"><?= $secHidden ?></span><span class="nv-adm-sec-kcard__sub">Temporarily suppressed</span></div>
        <div class="nv-adm-sec-kcard"><span class="nv-adm-sec-kcard__lbl">Dark-frame sections</span><span class="nv-adm-sec-kcard__val"><?= $secDark ?></span><span class="nv-adm-sec-kcard__sub">Navy/dark visual bands</span></div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div><h2>Homepage sections (app/index.php)</h2><small>Control display order, anchors, and live visibility for all <?= $secTotal ?> real homepage bands</small></div>
            <a href="../index.php" target="_blank" rel="noopener" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 13px;font-size:12px;text-decoration:none">Open homepage &rarr;</a>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Section &amp; anchor</th>
                        <th>Source partial</th>
                        <th>Band theme</th>
                        <th>Visibility</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="sec-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-sec-modal" id="sec-modal" hidden role="dialog" aria-modal="true">
    <div class="nv-adm-sec-mbox"><div class="nv-adm-sec-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="sec-m-title" style="margin:0;font-size:17px">Configure section</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="sec-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <form id="sec-form" novalidate style="display:flex;flex-direction:column;gap:12px;margin-top:14px">
            <div><label for="sec-f-ord" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px">Display order (1..<?= $secTotal ?>)</label><input type="number" id="sec-f-ord" class="nv-adm-sec-in nv-mono" min="1" max="<?= max(1, $secTotal) ?>"></div>
            <label style="display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;cursor:pointer"><input type="checkbox" id="sec-f-en" style="accent-color:#0a8f5e"> Show section on homepage</label>
            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:6px;flex-wrap:wrap">
                <a id="sec-m-jump" href="../index.php" target="_blank" rel="noopener" class="nv-pbtn nv-pbtn--ghost" style="height:34px;padding:0 12px;font-size:12px;text-decoration:none">Jump to anchor &rarr;</a>
                <div style="display:flex;gap:8px"><button type="button" class="nv-pbtn nv-pbtn--ghost" id="sec-m-cancel" style="height:34px;padding:0 14px">Cancel</button><button type="submit" class="nv-pbtn nv-pbtn--add" style="height:34px;padding:0 16px"<?= !$secCan ? ' disabled' : '' ?>>Save section</button></div>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($secPayload, $secFlags) ?>;
    const list = Array.isArray(data.sections) ? data.sections.slice() : [];
    const canManage = Boolean(data.canManage);
    let cur = null;
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    const modal = $('sec-modal');

    function render() {
        list.sort((a, b) => Number(a.order || 0) - Number(b.order || 0));
        $('sec-k-act').textContent = String(list.filter((s) => s.enabled).length);
        $('sec-k-hid').textContent = String(list.filter((s) => !s.enabled).length);
        const body = $('sec-body'); body.innerHTML = '';
        list.forEach((s) => {
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><span class="nv-adm-sec-ord">' + Number(s.order || 0) + '</span></td>' +
                '<td><strong>' + esc(s.name) + '</strong><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(s.anchor || '') + '</div></td>' +
                '<td><span class="nv-mono" style="font-size:12px;color:var(--nv-muted)">' + esc(s.partial || 'app/index.php') + '</span></td>' +
                '<td><span class="nv-pill ' + (s.theme === 'dark' ? 'is-info' : 'is-warn') + '">' + esc((s.theme || 'light').toUpperCase()) + '</span></td>' +
                '<td><span class="nv-pill ' + (s.enabled ? 'is-good' : 'is-warn') + '">' + (s.enabled ? 'Visible' : 'Hidden') + '</span></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Configure</button></td>';
            tr.querySelector('button').addEventListener('click', () => {
                cur = s;
                $('sec-m-title').textContent = s.name;
                $('sec-f-ord').value = String(s.order || 1);
                $('sec-f-en').checked = Boolean(s.enabled);
                $('sec-m-jump').href = '../index.php' + (s.anchor || '');
                modal.hidden = false;
            });
            body.appendChild(tr);
        });
    }
    ['sec-m-close', 'sec-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    $('sec-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !cur) return;
        const ord = Math.max(1, Math.min(list.length, parseInt($('sec-f-ord').value || '1', 10)));
        const en = $('sec-f-en').checked;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update section ' + cur.name,
            desc: 'Sets homepage position #' + ord + ' and visibility (' + (en ? 'Visible' : 'Hidden') + ').',
            confirmLabel: 'Save section',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('cms.save', { section: 'homepage_section', anchor: cur.anchor, name: cur.name, order: ord, enabled: en, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                const idx = list.indexOf(cur);
                if (idx >= 0) list.splice(idx, 1);
                cur.enabled = en;
                list.splice(ord - 1, 0, cur);
                list.forEach((x, i) => { x.order = i + 1; });
                render();
                window.nvAdminUi.toast(cur.name + ' updated.');
                return true;
            },
        });
    });
    render();
})();
</script>
