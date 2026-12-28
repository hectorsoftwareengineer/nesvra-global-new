<?php

declare(strict_types=1);
/**
 * Admin Interface Languages (app/admin/pages/languages.php)
 * Single-function page hydrated strictly via nv_adm_get_*() getters.
 */
$lgE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$lgProfile   = nv_adm_get_profile();
$lgCan       = !empty($lgProfile['permissions']['can_toggle_modules']);
$lgData      = nv_adm_get_markets();
$lgLanguages = is_array($lgData['languages'] ?? null) ? array_values($lgData['languages']) : [];

$lgLive   = 0;
$lgReview = 0;
$lgSumPct = 0.0;
foreach ($lgLanguages as $l) {
    $st = strtolower(trim((string) ($l['status'] ?? '')));
    if ($st === 'live') {
        $lgLive++;
    } elseif ($st === 'review' || $st === 'draft') {
        $lgReview++;
    }
    $lgSumPct += (float) ($l['coverage'] ?? 0);
}
$lgAvgPct = count($lgLanguages) > 0 ? round($lgSumPct / count($lgLanguages)) : 0;

$lgPayload = [
    'canManage' => $lgCan,
    'languages' => $lgLanguages,
];
$lgFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-lg { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-lg button[disabled],
.nv-adm-lg input[disabled],
.nv-adm-lg select[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 11px 15px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.38); background: var(--nv-warn-soft, rgba(245, 158, 11, 0.12));
    color: var(--nv-warn, #9a5b00); font-size: 12.5px; font-weight: 600; line-height: 1.45;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); border-color: rgba(245, 189, 92, 0.34); }
.nv-adm-lg-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-lg-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
    display: flex; flex-direction: column; gap: 4px;
}
html[data-theme="dark"] .nv-adm-lg-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-lg-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-lg-kcard__val { font-size: 26px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); line-height: 1.15; margin-top: 4px; font-variant-numeric: tabular-nums; }
.nv-adm-lg-kcard__sub { font-size: 12px; color: var(--nv-muted); }
.nv-adm-lg .nv-table th:first-child, .nv-adm-lg .nv-table td:first-child { padding-left: 20px; }
.nv-adm-lg .nv-table th:last-child, .nv-adm-lg .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }
.nv-adm-lg-prog { display: flex; align-items: center; gap: 10px; min-width: 140px; }
.nv-adm-lg-prog__track {
    flex: 1 1 100px; height: 7px; border-radius: 999px; background: var(--nv-surface);
    overflow: hidden; box-shadow: inset 0 0 0 1px var(--nv-line);
}
html[data-theme="dark"] .nv-adm-lg-prog__track { background: var(--nv-card-2); }
.nv-adm-lg-prog__fill { height: 100%; border-radius: 999px; background: var(--nv-good); }
.nv-adm-lg-prog__fill.is-warn { background: var(--nv-accent, #ff8a00); }
.nv-adm-lg-prog__fill.is-info { background: var(--nv-brand-blue, #2b5bff); }
.nv-adm-lg-act { height: 30px; padding: 0 13px; font-size: 12px; }
.nv-adm-lg-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-lg-modal[hidden] { display: none; }
.nv-adm-lg-mbox {
    width: 100%; max-width: 470px; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-lg-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-lg-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-lg-lbl { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-lg-in, .nv-adm-lg-sel {
    width: 100%; height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-family: inherit; font-size: 13px;
}
html[data-theme="dark"] .nv-adm-lg-in,
html[data-theme="dark"] .nv-adm-lg-sel { background: var(--nv-card-2); }
@media (max-width: 1020px) { .nv-adm-lg-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-lg-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-lg">
    <?php if (!$lgCan): ?>
        <div class="nv-adm-rbac" role="note">
            Read-only interface languages view for <strong><?= $lgE($lgProfile['role_label'] ?? 'Current role') ?></strong>. Updating locale rollout or coverage requires <code>can_toggle_modules</code> (Super administrator) permission.
        </div>
    <?php endif; ?>

    <section class="nv-adm-lg-kgrid" aria-label="Interface languages metrics">
        <article class="nv-adm-lg-kcard">
            <span class="nv-adm-lg-kcard__lbl">Configured Locales</span>
            <span class="nv-adm-lg-kcard__val" id="lg-kpi-total"><?= count($lgLanguages) ?></span>
            <span class="nv-adm-lg-kcard__sub">Customer &amp; dashboard UI</span>
        </article>
        <article class="nv-adm-lg-kcard">
            <span class="nv-adm-lg-kcard__lbl">Live Languages</span>
            <span class="nv-adm-lg-kcard__val" id="lg-kpi-live"><?= $lgLive ?></span>
            <span class="nv-adm-lg-kcard__sub" id="lg-kpi-live-sub">Of <?= count($lgLanguages) ?> configured locales</span>
        </article>
        <article class="nv-adm-lg-kcard">
            <span class="nv-adm-lg-kcard__lbl">Review / Draft</span>
            <span class="nv-adm-lg-kcard__val" id="lg-kpi-review"><?= $lgReview ?></span>
            <span class="nv-adm-lg-kcard__sub">Awaiting QA or translation</span>
        </article>
        <article class="nv-adm-lg-kcard">
            <span class="nv-adm-lg-kcard__lbl">Avg Coverage</span>
            <span class="nv-adm-lg-kcard__val" id="lg-kpi-avg"><?= $lgE((string) $lgAvgPct) ?>%</span>
            <span class="nv-adm-lg-kcard__sub">Mean string completion</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead">
            <div>
                <h2>Interface languages</h2>
                <small>Translation coverage and rollout status for customer and dashboard UIs</small>
            </div>
            <span class="nv-pill is-info"><?= count($lgLanguages) ?> locales</span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>Translation Coverage</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="lg-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-lg-modal" id="lg-lang-modal" hidden role="dialog" aria-modal="true" aria-labelledby="lg-lm-title">
    <div class="nv-adm-lg-mbox"><div class="nv-adm-lg-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="lg-lm-title" style="margin:0;font-size:17px">Manage language</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" data-lg-close="lg-lang-modal" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <p id="lg-lm-sub" style="margin:6px 0 14px;font-size:12.5px;color:var(--nv-muted)"></p>
        <form id="lg-lang-form" novalidate style="display:flex;flex-direction:column;gap:12px">
            <div>
                <label class="nv-adm-lg-lbl" for="lg-lm-coverage">Translation coverage (%)</label>
                <input type="number" id="lg-lm-coverage" class="nv-adm-lg-in nv-mono" min="0" max="100" step="1">
            </div>
            <div>
                <label class="nv-adm-lg-lbl" for="lg-lm-status">Rollout status</label>
                <select id="lg-lm-status" class="nv-adm-lg-sel">
                    <option value="Live">Live</option>
                    <option value="Review">Review</option>
                    <option value="Draft">Draft</option>
                    <option value="Disabled">Disabled</option>
                </select>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:6px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" data-lg-close="lg-lang-modal" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$lgCan ? ' disabled' : '' ?>>Save language</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($lgPayload, $lgFlags) ?>;
    const languages = Array.isArray(data.languages) ? data.languages : [];
    const canManage = Boolean(data.canManage);
    let curLang = null;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    function langStatusClass(st) {
        const s = String(st || '').toLowerCase();
        if (s === 'live') return 'is-good';
        if (s === 'review') return 'is-warn';
        if (s === 'disabled') return 'is-bad';
        return 'is-info';
    }

    function updateKpis() {
        const live = languages.filter((l) => String(l.status || '').toLowerCase() === 'live').length;
        const review = languages.filter((l) => ['review', 'draft'].includes(String(l.status || '').toLowerCase())).length;
        const avg = languages.length ? Math.round(languages.reduce((a, l) => a + Number(l.coverage || 0), 0) / languages.length) : 0;
        $('lg-kpi-total').textContent = String(languages.length);
        $('lg-kpi-live').textContent = String(live);
        $('lg-kpi-live-sub').textContent = 'Of ' + languages.length + ' configured locales';
        $('lg-kpi-review').textContent = String(review);
        $('lg-kpi-avg').textContent = avg + '%';
    }

    function openLangModal(l) {
        curLang = l;
        $('lg-lm-title').textContent = 'Manage language: ' + l.name;
        $('lg-lm-sub').textContent = 'Locale code: ' + l.code;
        $('lg-lm-coverage').value = String(Number(l.coverage || 0));
        $('lg-lm-status').value = l.status || 'Draft';
        $('lg-lang-modal').hidden = false;
    }

    function renderLanguages() {
        const body = $('lg-body');
        body.innerHTML = '';
        languages.forEach((l) => {
            const pct = Math.max(0, Math.min(100, Number(l.coverage || 0)));
            const fillCls = pct >= 90 ? '' : (pct >= 80 ? ' is-warn' : ' is-info');
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td data-label="Name"><strong>' + esc(l.name) + '</strong></td>' +
                '<td class="nv-mono" data-label="Code">' + esc(l.code) + '</td>' +
                '<td data-label="Translation Coverage"><div class="nv-adm-lg-prog"><div class="nv-adm-lg-prog__track"><div class="nv-adm-lg-prog__fill' + fillCls + '" style="width:' + pct + '%"></div></div><span class="nv-mono" style="font-size:12px;font-weight:600;color:var(--nv-ink)">' + pct + '%</span></div></td>' +
                '<td data-label="Status"><span class="nv-pill ' + langStatusClass(l.status) + '">' + esc(l.status) + '</span></td>' +
                '<td class="is-right" data-label="Action"><button type="button" class="nv-pbtn nv-pbtn--ghost nv-adm-lg-act"' + (!canManage ? ' disabled' : '') + '>Manage</button></td>';
            tr.querySelector('button').addEventListener('click', () => openLangModal(l));
            body.appendChild(tr);
        });
    }

    document.querySelectorAll('[data-lg-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const m = $(btn.getAttribute('data-lg-close'));
            if (m) m.hidden = true;
        });
    });
    const modal = $('lg-lang-modal');
    modal?.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const rm = document.getElementById('nv-adm-reason-modal');
        if (rm && !rm.hidden) return;
        if (modal && !modal.hidden) modal.hidden = true;
    });

    $('lg-lang-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage || !curLang) return;
        const target = curLang;
        const cov = Math.max(0, Math.min(100, parseInt($('lg-lm-coverage').value || '0', 10) || 0));
        const st = $('lg-lm-status').value;
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Update language: ' + target.name + ' (' + target.code + ')',
            desc: 'Set translation coverage to ' + cov + '% and rollout status to "' + st + '".',
            confirmLabel: 'Confirm & log',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('markets.toggle', {
                    entity: 'language',
                    code: target.code,
                    coverage: cov,
                    status: st,
                    reason,
                });
                if (!res || !res.ok) {
                    window.nvAdminUi.toast((res && res.error) || 'Language update failed.');
                    return false;
                }
                target.coverage = cov;
                target.status = st;
                updateKpis();
                renderLanguages();
                window.nvAdminUi.toast(target.name + ' (' + target.code + ') updated.');
                return true;
            },
        });
    });

    updateKpis();
    renderLanguages();
})();
</script>
