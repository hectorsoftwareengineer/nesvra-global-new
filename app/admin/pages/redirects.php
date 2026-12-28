<?php

declare(strict_types=1);
/**
 * Admin URL Redirects (app/admin/pages/redirects.php)
 * Strictly single-function page for URL redirects table and Add/Edit/Remove modal.
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_marketing().
 */
$rdE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$rdProfile = nv_adm_get_profile();
$rdCan     = !empty($rdProfile['permissions']['can_manage_cms']);
$rdData    = nv_adm_get_marketing();

$rdRedirects = is_array($rdData['redirects'] ?? null) ? array_values($rdData['redirects']) : [];
$rd301       = 0;
$rd302       = 0;
$rdDests     = [];
foreach ($rdRedirects as $r) {
    $code = (int) ($r['code'] ?? 301);
    if ($code === 302) {
        $rd302++;
    } else {
        $rd301++;
    }
    $to = trim((string) ($r['to'] ?? ''));
    if ($to !== '' && !in_array($to, $rdDests, true)) {
        $rdDests[] = $to;
    }
}

$rdPayload = [
    'canManage' => $rdCan,
    'roleLabel' => (string) ($rdProfile['role_label'] ?? 'Read only'),
    'redirects' => $rdRedirects,
];
$rdFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-rd { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-rd button[disabled] { opacity: 0.55; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-rd-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-rd-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-rd-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-rd-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-rd-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-rd-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--rd-bg); color: var(--rd-fg);
}
.nv-adm-rd-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-rd-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-rd-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.rd-tone-violet  { --rd-bg: rgba(123, 92, 250, 0.13); --rd-fg: #6d4aff; }
.rd-tone-emerald { --rd-bg: rgba(10, 143, 94, 0.12);  --rd-fg: #0a8f5e; }
.rd-tone-amber   { --rd-bg: rgba(245, 158, 11, 0.14); --rd-fg: #b45309; }
.rd-tone-blue    { --rd-bg: rgba(43, 91, 255, 0.12);  --rd-fg: #2b5bff; }
html[data-theme="dark"] .rd-tone-violet  { --rd-bg: rgba(167, 139, 250, 0.18); --rd-fg: #c4b5fd; }
html[data-theme="dark"] .rd-tone-emerald { --rd-bg: rgba(52, 211, 153, 0.18); --rd-fg: #6ee7b7; }
html[data-theme="dark"] .rd-tone-amber   { --rd-bg: rgba(251, 191, 36, 0.18); --rd-fg: #fcd34d; }
html[data-theme="dark"] .rd-tone-blue    { --rd-bg: rgba(96, 165, 250, 0.18); --rd-fg: #93c5fd; }

.nv-adm-rd-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.nv-adm-rd-in, .nv-adm-rd-sel {
    height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-rd-in, html[data-theme="dark"] .nv-adm-rd-sel { background: var(--nv-card-2); }

.nv-adm-rd .nv-table th:first-child, .nv-adm-rd .nv-table td:first-child { padding-left: 20px; }
.nv-adm-rd .nv-table th:last-child, .nv-adm-rd .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-rd-path {
    display: inline-block; padding: 3px 8px; border-radius: 7px;
    background: var(--nv-card-2); border: 1px solid var(--nv-line);
    font-family: var(--nv-mono); font-size: 12px; color: var(--nv-ink);
}
.nv-adm-rd-empty { text-align: center; padding: 28px 16px !important; color: var(--nv-muted); font-size: 13px; }

.nv-adm-rd-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-rd-modal[hidden] { display: none; }
.nv-adm-rd-mbox {
    width: 100%; max-width: 490px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-rd-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-rd-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-rd-fgrid { display: grid; grid-template-columns: 1fr; gap: 12px; margin-top: 14px; }
.nv-adm-rd-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-rd-fgrid input, .nv-adm-rd-fgrid select { width: 100%; }
.nv-adm-rd-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-rd-merr[hidden] { display: none; }
.nv-adm-rd-mfoot {
    display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;
    margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--nv-line);
}

@media (max-width: 1024px) { .nv-adm-rd-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-rd-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-rd">
    <?php if (!$rdCan): ?>
        <div class="nv-adm-rbac">Read-only redirects view for <strong><?= $rdE($rdProfile['role_label'] ?? 'Read only') ?></strong>. Adding, editing, or removing URL redirects requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-rd-kgrid" aria-label="URL redirects summary metrics">
        <article class="nv-adm-rd-kcard">
            <div class="nv-adm-rd-kcard__top">
                <span class="nv-adm-rd-kcard__lbl">Active redirects</span>
                <span class="nv-adm-rd-kcard__ico rd-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="15 14 20 9 15 4"/><path d="M4 20v-7a4 4 0 0 1 4-4h12"/></svg></span>
            </div>
            <strong class="nv-adm-rd-kcard__val" id="rd-kpi-total"><?= number_format(count($rdRedirects)) ?></strong>
            <span class="nv-adm-rd-kcard__sub">301 &amp; 302 routing rules</span>
        </article>
        <article class="nv-adm-rd-kcard">
            <div class="nv-adm-rd-kcard__top">
                <span class="nv-adm-rd-kcard__lbl">301 Permanent</span>
                <span class="nv-adm-rd-kcard__ico rd-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <strong class="nv-adm-rd-kcard__val" id="rd-kpi-301"><?= number_format($rd301) ?></strong>
            <span class="nv-adm-rd-kcard__sub">Cacheable SEO moves</span>
        </article>
        <article class="nv-adm-rd-kcard">
            <div class="nv-adm-rd-kcard__top">
                <span class="nv-adm-rd-kcard__lbl">302 Temporary</span>
                <span class="nv-adm-rd-kcard__ico rd-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg></span>
            </div>
            <strong class="nv-adm-rd-kcard__val" id="rd-kpi-302"><?= number_format($rd302) ?></strong>
            <span class="nv-adm-rd-kcard__sub">Campaign &amp; staging hops</span>
        </article>
        <article class="nv-adm-rd-kcard">
            <div class="nv-adm-rd-kcard__top">
                <span class="nv-adm-rd-kcard__lbl">Unique targets</span>
                <span class="nv-adm-rd-kcard__ico rd-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg></span>
            </div>
            <strong class="nv-adm-rd-kcard__val" id="rd-kpi-dests"><?= number_format(count($rdDests)) ?></strong>
            <span class="nv-adm-rd-kcard__sub">Distinct destination URLs</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="URL redirects">
        <div class="nv-chead">
            <div>
                <h2>URL redirects</h2>
                <small>Route legacy storefront and documentation paths cleanly with 301 or 302 HTTP status codes</small>
            </div>
            <div class="nv-adm-rd-tools">
                <input type="search" id="mk-redir-search" class="nv-adm-rd-in" style="height:34px;min-width:190px" placeholder="Filter from or to path">
                <button type="button" class="nv-pbtn nv-pbtn--add" id="mk-add-redir-btn" style="height:34px;padding:0 15px;font-size:12.5px"<?= !$rdCan ? ' disabled' : '' ?>>+ Add redirect</button>
            </div>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>From path</th>
                        <th>To destination</th>
                        <th>HTTP code</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="mk-redir-body"></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Redirect Add / Edit Modal -->
<div class="nv-adm-rd-modal" id="mk-redir-modal" hidden role="dialog" aria-modal="true" aria-labelledby="mk-rm-title">
    <div class="nv-adm-rd-mbox">
        <div class="nv-adm-rd-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <div>
                    <h3 id="mk-rm-title" style="margin:0;font-size:17px">Add redirect rule</h3>
                    <p style="margin:3px 0 0;font-size:12.5px;color:var(--nv-muted)">Configure source path, destination URL/path, and redirect code.</p>
                </div>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="mk-rm-close" style="height:30px;padding:0 11px;font-size:12px">Close</button>
            </div>
            <form id="mk-redir-form" novalidate>
                <div class="nv-adm-rd-fgrid">
                    <div>
                        <label for="mk-rf-from">From path</label>
                        <input id="mk-rf-from" class="nv-adm-rd-in nv-mono" required placeholder="/old-path">
                    </div>
                    <div>
                        <label for="mk-rf-to">To path or URL</label>
                        <input id="mk-rf-to" class="nv-adm-rd-in nv-mono" required placeholder="/new-path">
                    </div>
                    <div>
                        <label for="mk-rf-code">HTTP status code</label>
                        <select id="mk-rf-code" class="nv-adm-rd-sel">
                            <option value="301">301 - Permanent redirect</option>
                            <option value="302">302 - Temporary redirect</option>
                        </select>
                    </div>
                </div>
                <p id="mk-rm-err" class="nv-adm-rd-merr" role="alert" hidden></p>
                <div class="nv-adm-rd-mfoot">
                    <div>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="mk-rm-delete" style="height:35px;padding:0 14px;font-size:12.5px;color:var(--nv-bad,#d92d20)" hidden<?= !$rdCan ? ' disabled' : '' ?>>Remove</button>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="mk-rm-cancel" style="height:35px;padding:0 14px;font-size:12.5px">Cancel</button>
                        <button type="submit" class="nv-pbtn nv-pbtn--add" id="mk-rm-save" style="height:35px;padding:0 16px;font-size:12.5px"<?= !$rdCan ? ' disabled' : '' ?>>Save redirect</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($rdPayload, $rdFlags) ?>;
    const canManage = !!data.canManage;
    let redirects = Array.isArray(data.redirects) ? data.redirects.slice() : [];
    let editingIdx = -1;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function updateKpis() {
        let c301 = 0, c302 = 0;
        const dests = new Set();
        redirects.forEach((r) => {
            if (Number(r.code || 301) === 302) c302++;
            else c301++;
            const to = String(r.to || '').trim();
            if (to) dests.add(to);
        });
        $('rd-kpi-total').textContent = redirects.length.toLocaleString('en-US');
        $('rd-kpi-301').textContent = c301.toLocaleString('en-US');
        $('rd-kpi-302').textContent = c302.toLocaleString('en-US');
        $('rd-kpi-dests').textContent = dests.size.toLocaleString('en-US');
    }

    function renderRedirects() {
        const q = ($('mk-redir-search').value || '').trim().toLowerCase();
        const body = $('mk-redir-body');
        const items = redirects
            .map((r, idx) => ({ r, idx }))
            .filter(({ r }) => !q || (String(r.from || '') + ' ' + String(r.to || '') + ' ' + String(r.code || '')).toLowerCase().includes(q));

        if (!items.length) {
            body.innerHTML = '<tr><td colspan="4" class="nv-adm-rd-empty">No URL redirects match this filter.</td></tr>';
            return;
        }
        body.innerHTML = '';
        items.forEach(({ r, idx }) => {
            const code = Number(r.code || 301) === 302 ? 302 : 301;
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="From"><span class="nv-adm-rd-path">' + esc(r.from) + '</span></td>' +
                '<td data-label="To"><span class="nv-adm-rd-path">' + esc(r.to) + '</span></td>' +
                '<td data-label="HTTP code"><span class="nv-pill ' + (code === 301 ? 'is-good' : 'is-warn') + '">' + code + (code === 301 ? ' Permanent' : ' Temporary') + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit</button></td>';
            tr.querySelector('button').addEventListener('click', () => openRedirectModal(idx));
            body.appendChild(tr);
        });
    }

    function openRedirectModal(idx) {
        editingIdx = idx;
        const isEdit = idx >= 0 && !!redirects[idx];
        const row = isEdit ? redirects[idx] : null;
        $('mk-rm-title').textContent = isEdit ? ('Edit redirect ' + row.from) : 'Add redirect rule';
        $('mk-rf-from').value = row ? String(row.from || '') : '';
        $('mk-rf-to').value = row ? String(row.to || '') : '';
        $('mk-rf-code').value = row && Number(row.code) === 302 ? '302' : '301';
        $('mk-rm-delete').hidden = !isEdit;
        $('mk-rm-err').hidden = true;
        $('mk-redir-modal').hidden = false;
    }

    $('mk-redir-search').addEventListener('input', renderRedirects);
    $('mk-add-redir-btn').addEventListener('click', () => { if (canManage) openRedirectModal(-1); });
    ['mk-rm-close', 'mk-rm-cancel'].forEach((id) => $(id).addEventListener('click', () => { $('mk-redir-modal').hidden = true; }));
    $('mk-redir-modal').addEventListener('click', (e) => { if (e.target === $('mk-redir-modal')) $('mk-redir-modal').hidden = true; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !$('mk-redir-modal').hidden) $('mk-redir-modal').hidden = true; });

    $('mk-redir-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const from = $('mk-rf-from').value.trim();
        const to = $('mk-rf-to').value.trim();
        const code = Number($('mk-rf-code').value) === 302 ? 302 : 301;
        const err = $('mk-rm-err');
        if (!from.startsWith('/')) { err.textContent = 'Source path must start with "/".'; err.hidden = false; return; }
        if (!(to.startsWith('/') || to.startsWith('https://') || to.startsWith('http://'))) {
            err.textContent = 'Destination must start with "/", "https://", or "http://".';
            err.hidden = false;
            return;
        }
        err.hidden = true;
        $('mk-redir-modal').hidden = true;
        const isEdit = editingIdx >= 0;
        window.nvAdminUi.openAuditReasonModal({
            title: isEdit ? ('Update redirect ' + from) : ('Add redirect ' + from),
            desc: 'Routes ' + from + ' -> ' + to + ' (HTTP ' + code + ').',
            confirmLabel: isEdit ? 'Save redirect' : 'Add redirect',
            onConfirm: async (reason) => {
                const nextRedirects = redirects.slice();
                if (isEdit) {
                    nextRedirects[editingIdx] = { from, to, code };
                } else {
                    nextRedirects.unshift({ from, to, code });
                }
                const res = await window.nvAdminApi.dispatch('marketing.save', {
                    section: 'redirect',
                    from,
                    to,
                    code,
                    redirects: nextRedirects,
                    reason,
                });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save redirect.'); return false; }
                redirects = nextRedirects;
                renderRedirects();
                updateKpis();
                window.nvAdminUi.toast('Redirect ' + from + ' saved and audit-logged.');
                return true;
            },
        });
    });

    $('mk-rm-delete').addEventListener('click', () => {
        if (!canManage || editingIdx < 0 || !redirects[editingIdx]) return;
        const target = redirects[editingIdx];
        $('mk-redir-modal').hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Remove redirect ' + target.from,
            desc: 'Deletes the HTTP ' + target.code + ' rule forwarding to ' + target.to + '.',
            confirmLabel: 'Remove redirect',
            onConfirm: async (reason) => {
                const nextRedirects = redirects.filter((_, i) => i !== editingIdx);
                const res = await window.nvAdminApi.dispatch('marketing.save', {
                    section: 'redirect_delete',
                    from: target.from,
                    redirects: nextRedirects,
                    reason,
                });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to remove redirect.'); return false; }
                redirects = nextRedirects;
                renderRedirects();
                updateKpis();
                window.nvAdminUi.toast('Redirect ' + target.from + ' removed and audit-logged.');
                return true;
            },
        });
    });

    renderRedirects();
    updateKpis();
})();
</script>
