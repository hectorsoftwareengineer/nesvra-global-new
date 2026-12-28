<?php

declare(strict_types=1);
/**
 * Admin Marketing SEO & Sitemaps (app/admin/pages/marketing.php)
 * Strictly single-function page for SEO title suffix, live SERP preview, XML sitemaps, and llms.txt toggles.
 * Hydrated strictly via nv_adm_get_profile() and nv_adm_get_marketing().
 */
$mkE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$mkProfile = nv_adm_get_profile();
$mkCan     = !empty($mkProfile['permissions']['can_manage_cms']);
$mkData    = nv_adm_get_marketing();

$mkSeoSuffix = (string) ($mkData['seo_suffix'] ?? ' | NESVRA Global');
$mkSitemaps  = !empty($mkData['sitemaps']);
$mkLlmsTxt   = !empty($mkData['llms_txt']);
$mkSuffixLen = strlen($mkSeoSuffix);
$mkCrawler   = ($mkSitemaps && $mkLlmsTxt) ? 'Open' : (($mkSitemaps || $mkLlmsTxt) ? 'Partial' : 'Restricted');

$mkPayload = [
    'canManage'  => $mkCan,
    'roleLabel'  => (string) ($mkProfile['role_label'] ?? 'Read only'),
    'seo_suffix' => $mkSeoSuffix,
    'sitemaps'   => $mkSitemaps,
    'llms_txt'   => $mkLlmsTxt,
];
$mkFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-mk { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-mk button[disabled], .nv-adm-mk input[disabled] { opacity: 0.55; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }

.nv-adm-mk-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-mk-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
html[data-theme="dark"] .nv-adm-mk-kcard { box-shadow: inset 0 0 0 1px var(--nv-line); }
.nv-adm-mk-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-mk-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-mk-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--mk-bg); color: var(--mk-fg);
}
.nv-adm-mk-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-mk-kcard__val {
    display: block; margin-top: 9px; font-size: 24px; font-weight: 700;
    letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums;
}
.nv-adm-mk-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.mk-tone-blue    { --mk-bg: rgba(43, 91, 255, 0.12);  --mk-fg: #2b5bff; }
.mk-tone-emerald { --mk-bg: rgba(10, 143, 94, 0.12);  --mk-fg: #0a8f5e; }
.mk-tone-orange  { --mk-bg: rgba(255, 138, 0, 0.14);  --mk-fg: #c26400; }
.mk-tone-violet  { --mk-bg: rgba(123, 92, 250, 0.13); --mk-fg: #6d4aff; }
html[data-theme="dark"] .mk-tone-blue    { --mk-bg: rgba(96, 165, 250, 0.18); --mk-fg: #93c5fd; }
html[data-theme="dark"] .mk-tone-emerald { --mk-bg: rgba(52, 211, 153, 0.18); --mk-fg: #6ee7b7; }
html[data-theme="dark"] .mk-tone-orange  { --mk-bg: rgba(251, 146, 60, 0.2);  --mk-fg: #fdba74; }
html[data-theme="dark"] .mk-tone-violet  { --mk-bg: rgba(167, 139, 250, 0.18); --mk-fg: #c4b5fd; }

.nv-adm-mk-in {
    height: 38px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-mk-in { background: var(--nv-card-2); }

.nv-adm-mk-panel { padding: 20px; display: flex; flex-direction: column; gap: 16px; }
.nv-adm-mk-serp {
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line);
    background: var(--nv-surface); max-width: 640px;
}
html[data-theme="dark"] .nv-adm-mk-serp { background: var(--nv-card-2); }
.nv-adm-mk-serp__url { font-size: 11.5px; color: var(--nv-muted); font-family: var(--nv-mono); }
.nv-adm-mk-serp__t { margin-top: 4px; font-size: 16px; font-weight: 700; color: #2b5bff; }
html[data-theme="dark"] .nv-adm-mk-serp__t { color: #93c5fd; }
.nv-adm-mk-serp__d { margin-top: 4px; font-size: 12.5px; color: var(--nv-muted); line-height: 1.45; }

.nv-adm-mk-trow {
    display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap;
    padding: 14px 16px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-surface);
    max-width: 640px;
}
html[data-theme="dark"] .nv-adm-mk-trow { background: var(--nv-card-2); }
.nv-adm-mk-trow b { display: block; font-size: 13.5px; color: var(--nv-ink); }
.nv-adm-mk-trow small { display: block; margin-top: 2px; font-size: 12px; color: var(--nv-muted); }
.nv-adm-mk-switch { position: relative; display: inline-flex; align-items: center; cursor: pointer; flex: none; }
.nv-adm-mk-switch input { width: 18px; height: 18px; accent-color: #2b5bff; cursor: pointer; }

@media (max-width: 1024px) { .nv-adm-mk-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px)  { .nv-adm-mk-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-mk">
    <?php if (!$mkCan): ?>
        <div class="nv-adm-rbac">Read-only SEO view for <strong><?= $mkE($mkProfile['role_label'] ?? 'Read only') ?></strong>. Updating SEO metadata or indexing switches requires Content Editor or Super Admin CMS permissions.</div>
    <?php endif; ?>

    <section class="nv-adm-mk-kgrid" aria-label="SEO and indexing summary metrics">
        <article class="nv-adm-mk-kcard">
            <div class="nv-adm-mk-kcard__top">
                <span class="nv-adm-mk-kcard__lbl">Title suffix length</span>
                <span class="nv-adm-mk-kcard__ico mk-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg></span>
            </div>
            <strong class="nv-adm-mk-kcard__val" id="mk-kpi-len"><?= number_format($mkSuffixLen) ?></strong>
            <span class="nv-adm-mk-kcard__sub">Characters appended (max 80)</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <div class="nv-adm-mk-kcard__top">
                <span class="nv-adm-mk-kcard__lbl">XML sitemaps</span>
                <span class="nv-adm-mk-kcard__ico mk-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span>
            </div>
            <strong class="nv-adm-mk-kcard__val" id="mk-kpi-sitemap" style="font-size:21px"><?= $mkSitemaps ? 'Enabled' : 'Disabled' ?></strong>
            <span class="nv-adm-mk-kcard__sub">/sitemap.xml index feed</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <div class="nv-adm-mk-kcard__top">
                <span class="nv-adm-mk-kcard__lbl">llms.txt status</span>
                <span class="nv-adm-mk-kcard__ico mk-tone-orange"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></span>
            </div>
            <strong class="nv-adm-mk-kcard__val" id="mk-kpi-llms" style="font-size:21px"><?= $mkLlmsTxt ? 'Enabled' : 'Disabled' ?></strong>
            <span class="nv-adm-mk-kcard__sub">AI crawler manifest</span>
        </article>
        <article class="nv-adm-mk-kcard">
            <div class="nv-adm-mk-kcard__top">
                <span class="nv-adm-mk-kcard__lbl">Discovery posture</span>
                <span class="nv-adm-mk-kcard__ico mk-tone-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></span>
            </div>
            <strong class="nv-adm-mk-kcard__val" id="mk-kpi-posture" style="font-size:21px"><?= $mkE($mkCrawler) ?></strong>
            <span class="nv-adm-mk-kcard__sub">Search &amp; AI indexing state</span>
        </article>
    </section>

    <section class="nv-card nv-card--flush" aria-label="SEO metadata and crawler indexing">
        <div class="nv-chead">
            <div>
                <h2>SEO metadata &amp; crawler indexing</h2>
                <small>Control default document title suffix, automated XML sitemaps, and AI crawler discovery</small>
            </div>
        </div>
        <form id="mk-seo-form" class="nv-adm-mk-panel" novalidate>
            <div style="max-width:640px">
                <label for="mk-seo-suffix" style="display:block;font-size:12.5px;font-weight:600;color:var(--nv-ink-2);margin-bottom:6px">Title suffix</label>
                <input id="mk-seo-suffix" name="seo_suffix" class="nv-adm-mk-in" style="width:100%" maxlength="80" placeholder=" | NESVRA Global" value="<?= $mkE($mkSeoSuffix) ?>"<?= !$mkCan ? ' disabled' : '' ?>>
            </div>

            <div class="nv-adm-mk-serp" aria-label="Search result title preview">
                <div class="nv-adm-mk-serp__url">https://nesvra.com/gift-cards</div>
                <div class="nv-adm-mk-serp__t" id="mk-serp-preview">Gift Cards Storefront<?= $mkE($mkSeoSuffix) ?></div>
                <div class="nv-adm-mk-serp__d">Preview showing how public pages append the configured global title suffix in search engines.</div>
            </div>

            <div class="nv-adm-mk-trow">
                <div>
                    <b>XML sitemaps (/sitemap.xml)</b>
                    <small>Automatically expose published landing pages, blog entries, and storefronts to search crawlers.</small>
                </div>
                <label class="nv-adm-mk-switch">
                    <input type="checkbox" id="mk-seo-sitemaps"<?= $mkSitemaps ? ' checked' : '' ?><?= !$mkCan ? ' disabled' : '' ?>>
                </label>
            </div>

            <div class="nv-adm-mk-trow">
                <div>
                    <b>llms.txt manifest (/llms.txt)</b>
                    <small>Publish a structured plain-text index describing NESVRA public pages and API docs for AI agents.</small>
                </div>
                <label class="nv-adm-mk-switch">
                    <input type="checkbox" id="mk-seo-llms"<?= $mkLlmsTxt ? ' checked' : '' ?><?= !$mkCan ? ' disabled' : '' ?>>
                </label>
            </div>

            <div>
                <button type="submit" class="nv-pbtn nv-pbtn--add" id="mk-seo-save" style="height:38px;padding:0 18px;font-size:13px"<?= !$mkCan ? ' disabled' : '' ?>>Save SEO settings</button>
            </div>
        </form>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($mkPayload, $mkFlags) ?>;
    const canManage = !!data.canManage;
    const state = {
        seo_suffix: String(data.seo_suffix || ''),
        sitemaps: !!data.sitemaps,
        llms_txt: !!data.llms_txt,
    };

    const $ = (id) => document.getElementById(id);

    function updateKpis() {
        $('mk-kpi-len').textContent = state.seo_suffix.length.toLocaleString('en-US');
        $('mk-kpi-sitemap').textContent = state.sitemaps ? 'Enabled' : 'Disabled';
        $('mk-kpi-llms').textContent = state.llms_txt ? 'Enabled' : 'Disabled';
        $('mk-kpi-posture').textContent = (state.sitemaps && state.llms_txt) ? 'Open' : ((state.sitemaps || state.llms_txt) ? 'Partial' : 'Restricted');
    }

    $('mk-seo-suffix').addEventListener('input', () => {
        const val = $('mk-seo-suffix').value || '';
        $('mk-serp-preview').textContent = 'Gift Cards Storefront' + val;
    });

    $('mk-seo-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!canManage) return;
        const seo_suffix = $('mk-seo-suffix').value;
        const sitemaps = $('mk-seo-sitemaps').checked;
        const llms_txt = $('mk-seo-llms').checked;
        window.nvAdminUi.openAuditReasonModal({
            title: 'Save SEO & indexing settings',
            desc: 'Sitemaps: ' + (sitemaps ? 'Enabled' : 'Disabled') + ' · llms.txt: ' + (llms_txt ? 'Enabled' : 'Disabled') + '.',
            confirmLabel: 'Save settings',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('marketing.save', {
                    section: 'seo',
                    seo_suffix,
                    sitemaps,
                    llms_txt,
                    reason,
                });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed to save SEO settings.'); return false; }
                state.seo_suffix = seo_suffix;
                state.sitemaps = sitemaps;
                state.llms_txt = llms_txt;
                updateKpis();
                window.nvAdminUi.toast('SEO settings saved and audit-logged.');
                return true;
            },
        });
    });

    updateKpis();
})();
</script>
