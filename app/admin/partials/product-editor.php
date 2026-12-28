<?php

declare(strict_types=1);
/**
 * Dedicated Admin Global Product Create / Edit Studio (app/admin/partials/product-editor.php)
 * Adapts automatically by Division:
 * - eSIM: Flag-first destination country/region selector + Data GB / Unlimited / Days / 5G / Hotspot / Networks
 * - Gift cards / Gaming / Digital / Telecom / Bills: Canonical Brand selector + Assured Market Dropdown
 */
$peE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$peProfile = nv_adm_get_profile();
$peCan     = !empty($peProfile['permissions']['can_manage_catalogue']);
$peBrands  = array_values(nv_adm_get_brands());
$peRows    = array_values(nv_adm_get_products());
$peMarkets = nv_adm_get_catalog_markets();

$peAction = strtolower(trim((string) ($_GET['action'] ?? '')));
$peSkuRaw = trim((string) ($_GET['sku'] ?? ''));
$peIsNew  = ($peAction === 'new' && $peSkuRaw === '');

$peProduct = null;
if (!$peIsNew && $peSkuRaw !== '') {
    foreach ($peRows as $row) {
        if (strcasecmp((string) ($row['sku'] ?? ''), $peSkuRaw) === 0) {
            $peProduct = $row;
            break;
        }
    }
}

$peDivisions = ['Gift cards', 'Gaming', 'Digital', 'eSIM', 'Airtime & data', 'Bills'];
$peSources   = ['Instant API', 'Code Vault', 'Tillo', 'eSIM Go', 'Airalo', 'Reloadly / DT One', 'VTpass / Direct', 'Manual Vault'];
$peStockOpts = ['API live', 'In stock', 'Code Vault', 'Low stock', 'Ready'];
$peStatuses  = ['Published', 'Draft', 'Low stock', 'Paused'];
$peFlags     = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pe { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pe button[disabled], .nv-adm-pe a[aria-disabled="true"] { opacity: 0.48; cursor: not-allowed; pointer-events: none; }
.nv-adm-pe-top {
    display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    padding: 14px 18px; border-radius: 16px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line);
}
.nv-adm-pe-top__left, .nv-adm-pe-top__right { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
.nv-adm-pe-back {
    display: inline-flex; align-items: center; gap: 6px; height: 33px; padding: 0 12px;
    border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-surface);
    color: var(--nv-ink); font-size: 12.5px; font-weight: 600; text-decoration: none;
}
.nv-adm-pe-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(300px, 1fr); gap: 18px; align-items: start; }
.nv-adm-pe-col { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pe-sticky { position: sticky; top: 82px; display: flex; flex-direction: column; gap: 16px; }
.nv-adm-pe-card { padding: 20px; border-radius: 18px; background: var(--nv-card); box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.14); }
.nv-adm-pe-card h2 { margin: 0; font-size: 15.5px; font-weight: 700; color: var(--nv-ink); }
.nv-adm-pe-card__sub { margin: 3px 0 0; font-size: 12.5px; color: var(--nv-muted); }
.nv-adm-pe-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; margin-top: 15px; }
.nv-adm-pe-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-pe-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 5px; }
.nv-adm-pe-in, .nv-adm-pe-sel {
    width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-pe-in, html[data-theme="dark"] .nv-adm-pe-sel { background: var(--nv-card-2); }
.nv-adm-pe-hint { font-size: 11.5px; color: var(--nv-muted); margin-top: 4px; }
.nv-adm-pe-err { margin: 6px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-pe-err[hidden] { display: none; }

.nv-adm-pe-badge { width: 40px; height: 40px; border-radius: 11px; flex: none; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; border: 1px solid rgba(15, 23, 42, 0.1); font-size: 12px; font-weight: 800; }
.nv-adm-pe-badge--lg { width: 48px; height: 48px; border-radius: 13px; font-size: 14px; }
.nv-adm-pe-badge img { width: 100%; height: 100%; object-fit: contain; padding: 4px; display: block; }
.nv-adm-pe-flaglg { width: 48px; height: 48px; border-radius: 50%; flex: none; overflow: hidden; display: inline-flex; box-shadow: 0 0 0 2.5px rgba(255,255,255,0.75), 0 6px 14px -6px rgba(15,23,42,0.45); }
.nv-adm-pe-flaglg svg, .nv-adm-pe-flagmd svg { width: 100%; height: 100%; display: block; }
.nv-adm-pe-flagmd { width: 38px; height: 38px; border-radius: 50%; flex: none; overflow: hidden; display: inline-flex; box-shadow: inset 0 0 0 1.5px rgba(15,23,42,0.14); }
.nv-adm-pe-dots { display: inline-flex; align-items: center; gap: 4px; margin-left: 4px; }
.nv-adm-pe-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; box-shadow: inset 0 0 0 1px rgba(15,23,42,.18); }

.nv-adm-ms-scope { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
.nv-adm-ms-pill {
    flex: 1; min-width: 145px; display: flex; align-items: center; gap: 9px; padding: 10px 13px;
    border-radius: 12px; border: 1.5px solid var(--nv-line-2); background: var(--nv-surface);
    color: var(--nv-ink-2); font-size: 12.5px; font-weight: 600; cursor: pointer; text-align: left;
}
html[data-theme="dark"] .nv-adm-ms-pill { background: var(--nv-card-2); }
.nv-adm-ms-pill.is-active { border-color: #2b5bff; background: rgba(43, 91, 255, 0.08); color: var(--nv-ink); box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.12); }
.nv-adm-ms-wrap { position: relative; margin-top: 13px; }
.nv-adm-ms-trig { width: 100%; min-height: 42px; padding: 8px 12px; border-radius: 11px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 13px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; gap: 10px; cursor: pointer; }
.nv-adm-ms-pop { position: absolute; left: 0; right: 0; top: calc(100% + 6px); z-index: 95; border-radius: 14px; border: 1px solid var(--nv-line-2); background: var(--nv-card); box-shadow: 0 22px 48px rgba(15, 23, 42, 0.22); overflow: hidden; }
.nv-adm-ms-pop[hidden] { display: none; }
.nv-adm-ms-head { padding: 10px 12px; border-bottom: 1px solid var(--nv-line); display: flex; flex-direction: column; gap: 8px; }
.nv-adm-ms-presets { display: flex; gap: 5px; flex-wrap: wrap; }
.nv-adm-ms-pre { height: 25px; padding: 0 9px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card-2); color: var(--nv-ink-2); font-size: 11px; font-weight: 600; cursor: pointer; }
.nv-adm-ms-list { max-height: 250px; overflow-y: auto; padding: 6px; }
.nv-adm-ms-grp { padding: 7px 9px 4px; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--nv-muted); }
.nv-adm-ms-opt { display: flex; align-items: center; gap: 9px; padding: 7px 9px; border-radius: 9px; cursor: pointer; font-size: 12.5px; color: var(--nv-ink); }
.nv-adm-ms-opt:hover { background: var(--nv-card-2); }
.nv-adm-ms-flag { width: 19px; height: 19px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-ms-cur { margin-left: auto; font-family: var(--nv-mono); font-size: 11px; color: var(--nv-muted); }
.nv-adm-ms-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.nv-adm-ms-chip { display: inline-flex; align-items: center; gap: 6px; height: 28px; padding: 0 7px 0 5px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card-2); font-size: 12px; font-weight: 600; color: var(--nv-ink); }
.nv-adm-ms-chip button { border: none; background: transparent; color: var(--nv-muted); font-size: 14px; line-height: 1; cursor: pointer; padding: 0 2px; }
.nv-adm-ms-assure { margin-top: 10px; padding: 9px 12px; border-radius: 10px; font-size: 12px; font-weight: 600; border: 1px solid rgba(10, 143, 94, 0.28); background: rgba(10, 143, 94, 0.08); color: #065f46; }
html[data-theme="dark"] .nv-adm-ms-assure { color: #6ee7b7; background: rgba(52, 211, 153, 0.12); }
.nv-adm-ms-assure.is-warn { border-color: rgba(225, 29, 72, 0.3); background: rgba(225, 29, 72, 0.07); color: #9f1239; }
html[data-theme="dark"] .nv-adm-ms-assure.is-warn { color: #fda4af; background: rgba(225, 29, 72, 0.14); }

.nv-adm-es-toggles { display: flex; gap: 16px; flex-wrap: wrap; padding-top: 4px; }
.nv-adm-es-chk { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; font-weight: 600; color: var(--nv-ink-2); cursor: pointer; }
.nv-adm-pe-guard { margin-top: 14px; padding: 13px 15px; border-radius: 12px; border: 1px solid var(--nv-line); background: var(--nv-card-2); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.nv-adm-pe-hero { border-radius: 16px; padding: 18px; color: #fff; min-height: 175px; display: flex; flex-direction: column; justify-content: space-between; gap: 14px; box-shadow: 0 18px 34px -18px rgba(15, 23, 42, 0.45); }
.nv-adm-pe-hero__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-pe-hero__pill { padding: 4px 10px; border-radius: 999px; background: rgba(255, 255, 255, 0.22); backdrop-filter: blur(4px); font-size: 11px; font-weight: 700; }
.nv-adm-pe-sync { display: flex; flex-direction: column; gap: 9px; margin-top: 12px; }
.nv-adm-pe-srow { display: flex; align-items: center; justify-content: space-between; gap: 10px; font-size: 12.5px; color: var(--nv-ink-2); }

.nv-adm-pe-modal { position: fixed; inset: 0; z-index: 138; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px); }
.nv-adm-pe-modal[hidden] { display: none; }
.nv-adm-pe-mbox { width: 100%; max-width: 560px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px; background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34); }
html[data-theme="dark"] .nv-adm-pe-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-pe-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-pe-cpick { width: 38px; height: 36px; padding: 2px; border-radius: 9px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); cursor: pointer; flex: none; }
.nv-adm-pe-svgbox { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 10px 12px; border-radius: 11px; border: 1.5px dashed var(--nv-line-2); background: var(--nv-surface); }
@media (max-width: 980px) { .nv-adm-pe-grid { grid-template-columns: 1fr; } .nv-adm-pe-sticky { position: static; } }
@media (max-width: 640px) { .nv-adm-pe-fgrid { grid-template-columns: 1fr; } }
</style>

<?php if (!$peIsNew && $peProduct === null): ?>
    <div class="nv-adm-pe">
        <div class="nv-adm-pe-card" style="text-align:center;padding:42px 24px">
            <span class="nv-pill is-warn">SKU not found</span>
            <h2 style="margin:12px 0 6px;font-size:20px">Product "<?= $peE($peSkuRaw) ?>" was not found</h2>
            <p class="nv-adm-pe-card__sub" style="max-width:460px;margin:0 auto 18px">Return to the global catalogue or create it as a new global product.</p>
            <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap">
                <a href="./?page=products" class="nv-pbtn nv-pbtn--ghost" style="height:38px;padding:0 16px">&larr; Global catalogue</a>
                <a href="./?page=products&amp;action=new" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 18px">+ Create product</a>
            </div>
        </div>
    </div>
<?php return; endif; ?>

<?php
$pePayload = [
    'isNew'        => $peIsNew,
    'canManage'    => $peCan,
    'roleLabel'    => (string) ($peProfile['role_label'] ?? 'Read only'),
    'product'      => $peProduct,
    'brands'       => $peBrands,
    'markets'      => $peMarkets,
    'existingSkus' => array_map(static fn(array $r): string => strtoupper((string) ($r['sku'] ?? '')), $peRows),
];
?>
<div class="nv-adm-pe">
    <?php if (!$peCan): ?>
        <div style="padding:10px 14px;border-radius:12px;border:1px solid rgba(245,158,11,.35);background:rgba(245,158,11,.09);color:var(--nv-warn,#b45309);font-size:12.5px;font-weight:600">
            Read-only product editor for <strong><?= $peE($peProfile['role_label']) ?></strong>. Saving changes requires Catalogue or Super Admin permissions.
        </div>
    <?php endif; ?>

    <div class="nv-adm-pe-top">
        <div class="nv-adm-pe-top__left">
            <a href="./?page=products" class="nv-adm-pe-back">&larr; Global catalogue</a>
            <span class="nv-pill is-info"><?= $peIsNew ? 'New global product' : ('Editing ' . $peE($peProduct['sku'])) ?></span>
            <span class="nv-pill <?= $peIsNew ? 'is-warn' : (($peProduct['status'] ?? '') === 'Published' ? 'is-good' : 'is-warn') ?>" id="pe-top-status"><?= $peIsNew ? 'Draft' : $peE($peProduct['status'] ?? 'Published') ?></span>
        </div>
        <div class="nv-adm-pe-top__right">
            <?php if (!$peIsNew): ?>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pe-toggle-btn" style="height:36px;padding:0 14px"<?= !$peCan ? ' disabled' : '' ?>><?= ($peProduct['status'] ?? '') === 'Published' ? 'Pause SKU' : 'Publish SKU' ?></button>
            <?php endif; ?>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="pe-save-btn" style="height:36px;padding:0 18px"<?= !$peCan ? ' disabled' : '' ?>><?= $peIsNew ? 'Create global product' : 'Save changes' ?></button>
        </div>
    </div>

    <div class="nv-adm-pe-grid">
        <div class="nv-adm-pe-col">
            <!-- Card 1: Product Type & Division-Aware Identity -->
            <section class="nv-adm-pe-card">
                <h2>Product division &amp; identity</h2>
                <p class="nv-adm-pe-card__sub">Choose the division first. eSIM uses destination country flags &amp; plan specs; all other divisions use the canonical brand registry.</p>
                <div class="nv-adm-pe-fgrid">
                    <div>
                        <label for="pe-div">Division</label>
                        <select id="pe-div" class="nv-adm-pe-sel">
                            <?php foreach ($peDivisions as $d): ?>
                                <option value="<?= $peE($d) ?>"<?= (($peProduct['division'] ?? 'Gift cards') === $d) ? ' selected' : '' ?>><?= $peE($d) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="pe-sku">Global SKU</label>
                        <input type="text" id="pe-sku" class="nv-adm-pe-in nv-mono" placeholder="e.g. ES-KE-5G30D" value="<?= $peE($peProduct['sku'] ?? '') ?>"<?= !$peIsNew ? ' readonly' : '' ?>>
                        <p class="nv-adm-pe-err" id="pe-err-sku" hidden></p>
                    </div>

                    <!-- Standard Brand Block (Hidden for eSIM) -->
                    <div class="is-full" id="pe-brand-block">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                            <label for="pe-brand" style="margin:0">Global brand</label>
                            <button type="button" id="pe-new-brand-btn" style="background:none;border:none;padding:0;color:#2b5bff;font-size:12px;font-weight:600;cursor:pointer"<?= !$peCan ? ' disabled' : '' ?>>+ Create new brand</button>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div id="pe-brand-badge"></div>
                            <select id="pe-brand" class="nv-adm-pe-sel" style="flex:1"></select>
                        </div>
                        <div class="nv-adm-pe-hint" id="pe-brand-meta">Colors and SVG/monogram icon inherit directly from the Brand registry.</div>
                    </div>

                    <!-- Flag-First eSIM Studio Block (Shown ONLY for eSIM) -->
                    <div class="is-full" id="pe-esim-block" hidden>
                        <label>eSIM coverage scope (flag-first identity)</label>
                        <div class="nv-adm-ms-scope" style="margin-top:6px">
                            <button type="button" class="nv-adm-ms-pill is-active" data-es-scope="country"><span><strong>Country eSIM</strong><br><small style="color:var(--nv-muted);font-weight:500">Uses country flag</small></span></button>
                            <button type="button" class="nv-adm-ms-pill" data-es-scope="regional"><span><strong>Regional eSIM</strong><br><small style="color:var(--nv-muted);font-weight:500">Multi-country badge</small></span></button>
                            <button type="button" class="nv-adm-ms-pill" data-es-scope="global"><span><strong>Global eSIM</strong><br><small style="color:var(--nv-muted);font-weight:500">Worldwide globe</small></span></button>
                        </div>
                        <div style="display:flex;align-items:center;gap:12px;margin-top:13px">
                            <span class="nv-adm-pe-flagmd" id="pe-es-flag-prev"></span>
                            <select id="pe-es-dest" class="nv-adm-pe-sel" style="flex:1"></select>
                        </div>
                        <div class="nv-adm-pe-fgrid" style="margin-top:13px">
                            <div>
                                <label for="pe-es-gb">Data allowance (GB)</label>
                                <input type="number" id="pe-es-gb" class="nv-adm-pe-in nv-mono" min="1" step="1" value="<?= $peE(isset($peProduct['data_gb']) && (int) $peProduct['data_gb'] > 0 ? (int) $peProduct['data_gb'] : 10) ?>">
                            </div>
                            <div>
                                <label for="pe-es-days">Validity (Days)</label>
                                <input type="number" id="pe-es-days" class="nv-adm-pe-in nv-mono" min="1" step="1" value="<?= $peE((int) ($peProduct['days'] ?? 30)) ?>">
                            </div>
                            <div class="is-full">
                                <label for="pe-es-nets">Partner mobile networks</label>
                                <input type="text" id="pe-es-nets" class="nv-adm-pe-in" placeholder="e.g. AT&amp;T, T-Mobile" value="<?= $peE($peProduct['networks'] ?? '') ?>">
                            </div>
                            <div class="is-full">
                                <div class="nv-adm-es-toggles">
                                    <label class="nv-adm-es-chk"><input type="checkbox" id="pe-es-unlim"<?= (isset($peProduct['is_esim']) && $peProduct['is_esim'] && (int) ($peProduct['data_gb'] ?? 1) === 0) ? ' checked' : '' ?> style="accent-color:#2b5bff"> Unlimited (fair use)</label>
                                    <label class="nv-adm-es-chk"><input type="checkbox" id="pe-es-5g"<?= (!isset($peProduct['five_g']) || !empty($peProduct['five_g'])) ? ' checked' : '' ?> style="accent-color:#2b5bff"> 5G Ready</label>
                                    <label class="nv-adm-es-chk"><input type="checkbox" id="pe-es-hot"<?= (!isset($peProduct['hotspot']) || !empty($peProduct['hotspot'])) ? ' checked' : '' ?> style="accent-color:#2b5bff"> Hotspot Allowed</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="is-full">
                        <label for="pe-name">Product name</label>
                        <input type="text" id="pe-name" class="nv-adm-pe-in" placeholder="e.g. Kenya 10 GB eSIM or Amazon Gift Card" value="<?= $peE($peProduct['name'] ?? '') ?>">
                        <p class="nv-adm-pe-err" id="pe-err-name" hidden></p>
                    </div>
                    <div id="pe-sub-wrap">
                        <label for="pe-sub">Sub-category / label</label>
                        <input type="text" id="pe-sub" class="nv-adm-pe-in" placeholder="e.g. Shopping, Streaming" value="<?= $peE($peProduct['sub'] ?? '') ?>">
                    </div>
                    <div id="pe-spec-wrap">
                        <label for="pe-spec">Spec / denominations</label>
                        <input type="text" id="pe-spec" class="nv-adm-pe-in" placeholder="e.g. $10 - $200" value="<?= $peE($peProduct['spec'] ?? ($peIsNew ? '$10 - $100' : '')) ?>">
                    </div>
                </div>
            </section>

            <!-- Card 2: Market & Availability Assurance -->
            <section class="nv-adm-pe-card">
                <h2>Market &amp; availability assurance</h2>
                <p class="nv-adm-pe-card__sub" id="pe-mkt-sub">Select verified ISO countries or regions from the canonical registry.</p>
                <div id="pe-mkt-standard">
                    <div class="nv-adm-ms-scope" role="radiogroup">
                        <button type="button" class="nv-adm-ms-pill" data-pe-scope="GLOBAL">
                            <span class="nv-adm-ms-flag"><?= nv_adm_flag_svg('gl') ?></span>
                            <span><strong>Global (All markets)</strong><br><small style="font-weight:500;color:var(--nv-muted)">Available everywhere</small></span>
                        </button>
                        <button type="button" class="nv-adm-ms-pill" data-pe-scope="SELECTED">
                            <span class="nv-adm-ms-flag"><?= nv_adm_flag_svg('ng') ?></span>
                            <span><strong>Selected markets only</strong><br><small style="font-weight:500;color:var(--nv-muted)">Country or region locked</small></span>
                        </button>
                    </div>
                    <div class="nv-adm-ms-wrap" id="pe-ms-wrap" hidden>
                        <button type="button" class="nv-adm-ms-trig" id="pe-ms-trig"><span id="pe-ms-trig-lbl">Select markets...</span><span style="font-size:11px;color:var(--nv-muted)">&#9662;</span></button>
                        <div class="nv-adm-ms-pop" id="pe-ms-pop" hidden>
                            <div class="nv-adm-ms-head">
                                <input type="search" id="pe-ms-search" class="nv-adm-pe-in" style="height:34px" placeholder="Search country, ISO code, or currency...">
                                <div class="nv-adm-ms-presets">
                                    <button type="button" class="nv-adm-ms-pre" data-pe-preset="NG,GH">West Africa</button>
                                    <button type="button" class="nv-adm-ms-pre" data-pe-preset="KE,ZA">East &amp; South</button>
                                    <button type="button" class="nv-adm-ms-pre" data-pe-preset="GB,US,EUROPE">UK, US &amp; EU</button>
                                    <button type="button" class="nv-adm-ms-pre" data-pe-preset="CLEAR">Clear</button>
                                </div>
                            </div>
                            <div class="nv-adm-ms-list" id="pe-ms-list"></div>
                        </div>
                        <div class="nv-adm-ms-chips" id="pe-ms-chips"></div>
                    </div>
                </div>
                <div class="nv-adm-ms-assure" id="pe-ms-assure">Global availability verified.</div>
            </section>

            <!-- Card 3: Pricing, Guardrails & Fulfillment -->
            <section class="nv-adm-pe-card">
                <h2>Pricing, margin guardrails &amp; fulfillment</h2>
                <p class="nv-adm-pe-card__sub">Configure wholesale cost, retail price, floor protection, and supplier routing state.</p>
                <div class="nv-adm-pe-fgrid">
                    <div>
                        <label for="pe-source">Fulfillment source</label>
                        <select id="pe-source" class="nv-adm-pe-sel">
                            <?php $curSrc = (string) ($peProduct['source'] ?? 'Instant API'); if (!in_array($curSrc, $peSources, true)) { $peSources[] = $curSrc; } foreach ($peSources as $s): ?>
                                <option value="<?= $peE($s) ?>"<?= ($curSrc === $s) ? ' selected' : '' ?>><?= $peE($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="pe-stock">Supply state</label>
                        <select id="pe-stock" class="nv-adm-pe-sel">
                            <?php $curStk = (string) ($peProduct['stock_state'] ?? 'API live'); if (!in_array($curStk, $peStockOpts, true)) { $peStockOpts[] = $curStk; } foreach ($peStockOpts as $st): ?>
                                <option value="<?= $peE($st) ?>"<?= ($curStk === $st) ? ' selected' : '' ?>><?= $peE($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="pe-cost">Wholesale cost (USD)</label>
                        <input type="number" id="pe-cost" class="nv-adm-pe-in nv-mono" step="0.01" min="0.01" value="<?= $peE(isset($peProduct['cost_usd']) ? number_format((float) $peProduct['cost_usd'], 2, '.', '') : '9.40') ?>">
                        <p class="nv-adm-pe-err" id="pe-err-cost" hidden></p>
                    </div>
                    <div>
                        <label for="pe-retail">Retail price (USD)</label>
                        <input type="number" id="pe-retail" class="nv-adm-pe-in nv-mono" step="0.01" min="0.01" value="<?= $peE(isset($peProduct['retail_usd']) ? number_format((float) $peProduct['retail_usd'], 2, '.', '') : '10.00') ?>">
                        <p class="nv-adm-pe-err" id="pe-err-retail" hidden></p>
                    </div>
                    <div>
                        <label for="pe-floor">Minimum margin floor (%)</label>
                        <input type="number" id="pe-floor" class="nv-adm-pe-in nv-mono" step="0.1" min="0" max="90" value="<?= $peE(isset($peProduct['min_margin_pct']) ? number_format((float) $peProduct['min_margin_pct'], 1, '.', '') : '4.0') ?>">
                    </div>
                    <div>
                        <label for="pe-status">Publication status</label>
                        <select id="pe-status" class="nv-adm-pe-sel">
                            <?php $curSt = (string) ($peProduct['status'] ?? ($peIsNew ? 'Draft' : 'Published')); foreach ($peStatuses as $st): ?>
                                <option value="<?= $peE($st) ?>"<?= ($curSt === $st) ? ' selected' : '' ?>><?= $peE($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="nv-adm-pe-guard">
                    <div>
                        <div style="font-size:11.5px;color:var(--nv-muted);font-weight:600">Gross margin &amp; unit profit</div>
                        <div><strong id="pe-m-pct" class="nv-mono">0.0%</strong> &middot; <span id="pe-m-usd" class="nv-mono" style="color:var(--nv-muted)">$0.00</span></div>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <span class="nv-pill is-good" id="pe-m-pill">Above floor</span>
                        <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pe-apply-floor" style="height:30px;padding:0 11px;font-size:12px" hidden<?= !$peCan ? ' disabled' : '' ?>>Apply floor retail</button>
                    </div>
                </div>
            </section>
        </div>

        <aside class="nv-adm-pe-sticky">
            <section class="nv-adm-pe-card">
                <h2>Live storefront preview</h2>
                <p class="nv-adm-pe-card__sub" id="pe-prev-sub">Live card appearance across NESVRA stores.</p>
                <div class="nv-adm-pe-hero" id="pe-prev-hero" style="margin-top:13px">
                    <div class="nv-adm-pe-hero__top">
                        <div id="pe-prev-badge"></div>
                        <span class="nv-adm-pe-hero__pill" id="pe-prev-div">Gift cards</span>
                    </div>
                    <div>
                        <div id="pe-prev-name" style="font-size:18px;font-weight:800;letter-spacing:-0.02em">Product Name</div>
                        <div id="pe-prev-spec" style="font-size:12.5px;opacity:0.92;margin-top:3px">$10 - $100</div>
                        <div id="pe-prev-nets" style="font-size:11.5px;opacity:0.84;margin-top:3px" hidden></div>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap">
                        <span id="pe-prev-price" class="nv-mono" style="font-size:16px;font-weight:700">From $10.00</span>
                        <span id="pe-prev-mkts" class="nv-adm-pe-hero__pill">GLOBAL</span>
                    </div>
                </div>
            </section>
            <section class="nv-adm-pe-card">
                <h2>Channel sync visibility</h2>
                <div class="nv-adm-pe-sync" id="pe-sync-list"></div>
            </section>
        </aside>
    </div>
</div>

<!-- Inline Quick Brand Creator Modal (non-eSIM) -->
<div class="nv-adm-pe-modal" id="pe-brand-modal" hidden role="dialog" aria-modal="true" aria-labelledby="pe-bm-title">
    <div class="nv-adm-pe-mbox"><div class="nv-adm-pe-minner">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
            <h3 id="pe-bm-title" style="margin:0;font-size:17px">Create global brand</h3>
            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pe-bm-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
        </div>
        <div style="display:flex;align-items:center;gap:12px;margin-top:12px;padding:12px;border-radius:12px;background:var(--nv-card-2);border:1px solid var(--nv-line)">
            <div id="pe-bm-prev"></div>
            <div><div id="pe-bm-prev-name" style="font-weight:700;font-size:14px">Brand name</div><div id="pe-bm-prev-mode" style="font-size:11.5px;color:var(--nv-muted)">Monogram fallback</div></div>
        </div>
        <form id="pe-bm-form" novalidate>
            <div class="nv-adm-pe-fgrid">
                <div><label for="pe-bf-name">Brand name</label><input type="text" id="pe-bf-name" class="nv-adm-pe-in" placeholder="e.g. Uber Eats"></div>
                <div><label for="pe-bf-id">Brand ID</label><input type="text" id="pe-bf-id" class="nv-adm-pe-in nv-mono" placeholder="e.g. uber_eats"></div>
                <div><label for="pe-bf-mono">Monogram</label><input type="text" id="pe-bf-mono" class="nv-adm-pe-in nv-mono" maxlength="3" placeholder="UE"></div>
                <div><label for="pe-bf-cat">Category</label><select id="pe-bf-cat" class="nv-adm-pe-sel"><option value="gift_card">Gift card</option><option value="gaming">Gaming</option><option value="software">Software</option><option value="telecom">Telecom</option><option value="utility">Utility</option></select></div>
                <div><label for="pe-bf-c1">Primary</label><div style="display:flex;gap:6px"><input type="color" id="pe-bf-c1p" class="nv-adm-pe-cpick" value="#2B5BFF"><input type="text" id="pe-bf-c1" class="nv-adm-pe-in nv-mono" value="#2B5BFF" maxlength="7"></div></div>
                <div><label for="pe-bf-c2">Secondary</label><div style="display:flex;gap:6px"><input type="color" id="pe-bf-c2p" class="nv-adm-pe-cpick" value="#061B52"><input type="text" id="pe-bf-c2" class="nv-adm-pe-in nv-mono" value="#061B52" maxlength="7"></div></div>
                <div class="is-full"><label>SVG icon (optional, sanitized)</label><div class="nv-adm-pe-svgbox"><input type="file" id="pe-bf-svg" accept=".svg,image/svg+xml" style="font-size:12px;max-width:250px"><button type="button" class="nv-pbtn nv-pbtn--ghost" id="pe-bf-svg-clear" style="height:30px;padding:0 11px;font-size:12px">Clear SVG</button></div></div>
            </div>
            <p class="nv-adm-pe-err" id="pe-bm-err" hidden></p>
            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pe-bm-cancel" style="height:35px;padding:0 14px">Cancel</button>
                <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:35px;padding:0 16px"<?= !$peCan ? ' disabled' : '' ?>>Create &amp; select brand</button>
            </div>
        </form>
    </div></div>
</div>

<script>
(() => {
    const data = <?= json_encode($pePayload, $peFlags) ?>;
    const prod = data.product || null;
    const state = {
        isNew: Boolean(data.isNew),
        canManage: Boolean(data.canManage),
        brands: Array.isArray(data.brands) ? data.brands.slice() : [],
        markets: Array.isArray(data.markets) ? data.markets.slice() : [],
        existingSkus: Array.isArray(data.existingSkus) ? data.existingSkus.slice() : [],
        scope: 'GLOBAL',
        selectedMarkets: [],
        esimScope: (prod && prod.esim_scope) ? String(prod.esim_scope) : 'country',
        esimTarget: (prod && prod.esim_target) ? String(prod.esim_target) : 'US',
        pendingSvgUrl: '',
        pendingSvgName: '',
        skuTouched: !data.isNew,
    };
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const normHex = (v, fb) => /^#[0-9a-f]{6}$/i.test(String(v || '').trim()) ? String(v).trim().toUpperCase() : fb;
    const usd = (v) => '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: Number(v || 0) < 2 ? 3 : 2 });
    const isLight = (hex) => { const h = normHex(hex, '#061B52').slice(1); return (parseInt(h.slice(0,2),16)*299 + parseInt(h.slice(2,4),16)*587 + parseInt(h.slice(4,6),16)*114)/1000 > 180; };
    const findBrand = (id) => state.brands.find((b) => String(b.id).toLowerCase() === String(id || '').toLowerCase()) || null;
    const findMarket = (code) => state.markets.find((m) => String(m.code).toUpperCase() === String(code || '').toUpperCase()) || null;
    const isEsim = () => $('pe-div').value === 'eSIM';

    function brandBadgeHtml(b, lg) {
        const obj = b || { name: 'NV', mono: 'NV', colors: ['#061B52', '#2B5BFF'], bg: '#061B52', logo_url: '' };
        const c1 = normHex(obj.colors && obj.colors[0], '#061B52');
        const c2 = normHex(obj.colors && obj.colors[1], '#2B5BFF');
        const bg = normHex(obj.bg, c1);
        const logo = String(obj.logo_url || '').trim();
        const mono = esc(String(obj.mono || obj.name || 'NV').slice(0, 3).toUpperCase());
        const cls = 'nv-adm-pe-badge' + (lg ? ' nv-adm-pe-badge--lg' : '');
        if (logo && /^(https?:|\.\.\/|\/|data:image\/svg\+xml;base64,)/i.test(logo)) return '<span class="' + cls + '" style="background:' + esc(bg) + '"><img src="' + esc(logo) + '" alt="' + esc(obj.name || mono) + '"></span>';
        return '<span class="' + cls + '" style="background:linear-gradient(135deg,' + esc(c1) + ',' + esc(c2) + ');color:#fff">' + mono + '</span>';
    }

    function populateBrands(selId) {
        const sel = $('pe-brand'); sel.innerHTML = '';
        state.brands.slice().sort((a, b) => a.name.localeCompare(b.name)).forEach((b) => {
            const opt = document.createElement('option'); opt.value = b.id;
            opt.textContent = b.name + ' (' + b.id + ')' + (b.logo_url ? '' : ' [mono]');
            if (selId && b.id === selId) opt.selected = true; sel.appendChild(opt);
        });
    }

    function populateEsimDest() {
        const sel = $('pe-es-dest'); sel.innerHTML = '';
        const grp = state.esimScope === 'country' ? 'Country' : (state.esimScope === 'regional' ? 'Region' : 'Global');
        const items = state.markets.filter((m) => m.group === grp);
        items.forEach((m) => {
            const opt = document.createElement('option'); opt.value = m.code;
            opt.textContent = m.name + ' (' + m.code + ')';
            if (m.code === state.esimTarget) opt.selected = true;
            sel.appendChild(opt);
        });
        if (!items.some((m) => m.code === state.esimTarget) && items[0]) {
            state.esimTarget = items[0].code;
            sel.value = state.esimTarget;
        }
        const curM = findMarket(state.esimTarget) || findMarket('GLOBAL');
        $('pe-es-flag-prev').innerHTML = curM ? curM.flag_svg : '';
    }

    function syncDivisionMode() {
        const es = isEsim();
        $('pe-brand-block').hidden = es;
        $('pe-esim-block').hidden = !es;
        $('pe-sub-wrap').hidden = es;
        $('pe-spec-wrap').hidden = es;
        $('pe-mkt-standard').hidden = es;
        if (es) {
            document.querySelectorAll('[data-es-scope]').forEach((b) => b.classList.toggle('is-active', b.getAttribute('data-es-scope') === state.esimScope));
            populateEsimDest();
            $('pe-es-gb').disabled = $('pe-es-unlim').checked;
            $('pe-mkt-sub').textContent = 'Coverage is automatically bound to the selected eSIM destination country, region, or global bundle.';
            if (state.isNew && $('pe-source').value === 'Instant API') $('pe-source').value = 'eSIM Go';
        } else {
            const div = $('pe-div').value;
            $('pe-mkt-sub').textContent = (div === 'Airtime & data' || div === 'Bills')
                ? 'Telecom and utility SKUs normally target a single country from the canonical market dropdown.'
                : 'Select verified ISO countries or regions from the canonical registry.';
        }
        renderMarketScope();
        updateLivePreview();
    }

    const initRaw = prod ? String(prod.countries || 'GLOBAL').toUpperCase() : 'GLOBAL';
    const initTokens = initRaw.split(/\s*,\s*/).filter(Boolean);
    if (!initTokens.length || initTokens.includes('GLOBAL')) { state.scope = 'GLOBAL'; state.selectedMarkets = []; }
    else { state.scope = 'SELECTED'; state.selectedMarkets = initTokens.filter((t) => Boolean(findMarket(t))); }

    function renderMarketScope() {
        const es = isEsim();
        const assure = $('pe-ms-assure');
        if (es) {
            const m = findMarket(state.esimTarget);
            assure.classList.remove('is-warn');
            assure.textContent = 'Flag-verified eSIM coverage: ' + (m ? (m.name + ' (' + m.code + ')') : state.esimTarget) + ' [' + state.esimScope.toUpperCase() + '].';
            return;
        }
        document.querySelectorAll('[data-pe-scope]').forEach((b) => b.classList.toggle('is-active', b.getAttribute('data-pe-scope') === state.scope));
        $('pe-ms-wrap').hidden = state.scope !== 'SELECTED';
        if (state.scope === 'GLOBAL') {
            assure.classList.remove('is-warn');
            assure.textContent = 'Global availability verified across all active NESVRA markets.';
            return;
        }
        const n = state.selectedMarkets.length;
        $('pe-ms-trig-lbl').textContent = n === 0 ? 'Select countries or regions...' : (n + ' market' + (n > 1 ? 's' : '') + ' selected');
        const chips = $('pe-ms-chips'); chips.innerHTML = '';
        state.selectedMarkets.forEach((code) => {
            const m = findMarket(code); if (!m) return;
            const sp = document.createElement('span'); sp.className = 'nv-adm-ms-chip';
            sp.innerHTML = '<span class="nv-adm-ms-flag" style="width:16px;height:16px">' + m.flag_svg + '</span>' + esc(m.code) + '<button type="button">&times;</button>';
            sp.querySelector('button').addEventListener('click', () => { state.selectedMarkets = state.selectedMarkets.filter((x) => x !== code); renderMarketList(); renderMarketScope(); updateLivePreview(); });
            chips.appendChild(sp);
        });
        if (n === 0) { assure.classList.add('is-warn'); assure.textContent = 'Select at least 1 canonical market or switch scope back to Global.'; }
        else { assure.classList.remove('is-warn'); assure.textContent = 'Verified: ' + n + ' canonical market' + (n > 1 ? 's' : '') + ' (' + state.selectedMarkets.join(', ') + ') assured.'; }
    }

    function renderMarketList() {
        const q = String($('pe-ms-search').value || '').trim().toLowerCase();
        const box = $('pe-ms-list'); box.innerHTML = '';
        ['Country', 'Region'].forEach((grp) => {
            const items = state.markets.filter((m) => m.group === grp && (!q || (m.name + ' ' + m.code + ' ' + m.currency).toLowerCase().includes(q)));
            if (!items.length) return;
            const hd = document.createElement('div'); hd.className = 'nv-adm-ms-grp'; hd.textContent = grp === 'Country' ? 'Countries' : 'Regional bundles'; box.appendChild(hd);
            items.forEach((m) => {
                const lbl = document.createElement('label'); lbl.className = 'nv-adm-ms-opt';
                lbl.innerHTML = '<input type="checkbox"' + (state.selectedMarkets.includes(m.code) ? ' checked' : '') + ' style="accent-color:#2b5bff"><span class="nv-adm-ms-flag">' + m.flag_svg + '</span><span><strong>' + esc(m.name) + '</strong> <span class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">(' + esc(m.code) + ')</span></span><span class="nv-adm-ms-cur">' + esc(m.currency) + '</span>';
                lbl.querySelector('input').addEventListener('change', (e) => {
                    if (e.target.checked) { if (!state.selectedMarkets.includes(m.code)) state.selectedMarkets.push(m.code); }
                    else state.selectedMarkets = state.selectedMarkets.filter((x) => x !== m.code);
                    renderMarketScope(); updateLivePreview();
                });
                box.appendChild(lbl);
            });
        });
    }

    function calcFloorRetail(cost, floorPct) { const f = floorPct / 100; return f < 1 ? Math.ceil((cost / (1 - f)) * 100) / 100 : cost; }

    function updateLivePreview() {
        const es = isEsim();
        const name = $('pe-name').value.trim() || (es ? 'Travel eSIM Plan' : 'Product Name');
        const div = $('pe-div').value;
        const cost = parseFloat($('pe-cost').value || '0');
        const retail = parseFloat($('pe-retail').value || '0');
        const floor = parseFloat($('pe-floor').value || '0');
        const status = $('pe-status').value;
        const margin = retail > 0 ? ((retail - cost) / retail) * 100 : 0;
        const profit = retail - cost;
        const ok = margin >= floor;

        $('pe-m-pct').textContent = margin.toFixed(1) + '%';
        $('pe-m-usd').textContent = (profit >= 0 ? '+' : '') + usd(profit) + ' / unit';
        const mp = $('pe-m-pill'); mp.className = 'nv-pill ' + (ok ? 'is-good' : 'is-bad'); mp.textContent = ok ? 'Above floor' : ('Below ' + floor.toFixed(1) + '% floor');
        $('pe-apply-floor').hidden = ok || !state.canManage || cost <= 0;
        $('pe-top-status').textContent = status;
        $('pe-top-status').className = 'nv-pill ' + (status === 'Published' ? 'is-good' : (status === 'Low stock' ? 'is-bad' : 'is-warn'));

        const hero = $('pe-prev-hero');
        if (es) {
            const m = findMarket(state.esimTarget) || findMarket('GLOBAL');
            hero.style.background = 'linear-gradient(135deg, #0B63CE 0%, #0EA5E9 100%)';
            hero.style.color = '#FFFFFF';
            $('pe-prev-badge').innerHTML = '<span class="nv-adm-pe-flaglg">' + (m ? m.flag_svg : '') + '</span>';
            $('pe-prev-div').textContent = state.esimScope.toUpperCase() + ' eSIM';
            $('pe-prev-name').textContent = name;
            const gb = $('pe-es-unlim').checked ? 'Unlimited' : ((parseInt($('pe-es-gb').value || '10', 10)) + ' GB');
            const days = parseInt($('pe-es-days').value || '30', 10) + ' days';
            const flags = [$('pe-es-5g').checked ? '5G' : '4G', $('pe-es-hot').checked ? 'Hotspot' : ''].filter(Boolean).join(' · ');
            $('pe-prev-spec').textContent = gb + ' · ' + days + (flags ? (' · ' + flags) : '');
            const nets = $('pe-es-nets').value.trim();
            $('pe-prev-nets').hidden = !nets;
            $('pe-prev-nets').textContent = nets ? ('Networks: ' + nets) : '';
            $('pe-prev-mkts').textContent = m ? m.code : state.esimTarget;
            $('pe-prev-sub').textContent = 'Flag-first eSIM card preview across stores.';
        } else {
            const b = findBrand($('pe-brand').value);
            const c1 = normHex(b && b.colors && b.colors[0], '#061B52');
            const c2 = normHex(b && b.colors && b.colors[1], '#2B5BFF');
            $('pe-brand-badge').innerHTML = brandBadgeHtml(b, false);
            $('pe-brand-meta').innerHTML = b ? ('Inherits <strong>' + esc(b.name) + '</strong> (' + (b.logo_url ? 'SVG icon' : 'Monogram fallback') + ')<span class="nv-adm-pe-dots"><i class="nv-adm-pe-dot" style="background:' + esc(c1) + '"></i><i class="nv-adm-pe-dot" style="background:' + esc(c2) + '"></i></span>') : '';
            hero.style.background = 'linear-gradient(135deg,' + c1 + ' 0%,' + c2 + ' 100%)';
            hero.style.color = isLight(c1) && isLight(c2) ? '#151518' : '#FFFFFF';
            $('pe-prev-badge').innerHTML = brandBadgeHtml(b, true);
            $('pe-prev-div').textContent = div;
            $('pe-prev-name').textContent = name;
            $('pe-prev-spec').textContent = $('pe-spec').value.trim() || 'Standard';
            $('pe-prev-nets').hidden = true;
            $('pe-prev-mkts').textContent = state.scope === 'GLOBAL' ? 'GLOBAL' : (state.selectedMarkets.length ? state.selectedMarkets.slice(0, 3).join(', ') : 'NO MARKET');
            $('pe-prev-sub').textContent = 'Live card appearance across NESVRA stores.';
        }
        $('pe-prev-price').textContent = 'From ' + usd(retail > 0 ? retail : 0);

        const live = status === 'Published' && (es || state.scope === 'GLOBAL' || state.selectedMarkets.length > 0);
        $('pe-sync-list').innerHTML = ['Public landing page', 'Customer store', 'Merchant wholesale', 'Agent POS', 'Corporate rewards', 'Developer API (/v1)'].map((ch) =>
            '<div class="nv-adm-pe-srow"><span>' + esc(ch) + '</span><span class="nv-pill ' + (live ? 'is-good' : 'is-warn') + '">' + (live ? 'Live' : status) + '</span></div>'
        ).join('');
    }

    function autoSuggestSku() {
        if (!state.isNew || state.skuTouched) return;
        if (isEsim()) {
            const gb = $('pe-es-unlim').checked ? 'UNL' : (parseInt($('pe-es-gb').value || '10', 10) + 'G');
            $('pe-sku').value = 'ES-' + state.esimTarget.slice(0, 4) + '-' + gb + parseInt($('pe-es-days').value || '30', 10) + 'D';
            return;
        }
        const pfxMap = { 'Gift cards': 'GC', 'Gaming': 'GM', 'Digital': 'DG', 'Airtime & data': 'TEL', 'Bills': 'BIL' };
        const b = findBrand($('pe-brand').value);
        const bPart = b ? String(b.mono || b.id).toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 4) : 'NEW';
        const mPart = state.scope === 'GLOBAL' ? 'GL' : (state.selectedMarkets[0] || 'XX').slice(0, 2);
        $('pe-sku').value = (pfxMap[$('pe-div').value] || 'PR') + '-' + bPart + '-' + mPart;
    }

    // Wire events
    $('pe-div').addEventListener('change', () => { syncDivisionMode(); autoSuggestSku(); });
    document.querySelectorAll('[data-es-scope]').forEach((b) => b.addEventListener('click', () => {
        state.esimScope = b.getAttribute('data-es-scope');
        document.querySelectorAll('[data-es-scope]').forEach((x) => x.classList.toggle('is-active', x === b));
        populateEsimDest(); renderMarketScope(); autoSuggestSku(); updateLivePreview();
    }));
    $('pe-es-dest').addEventListener('change', () => {
        state.esimTarget = $('pe-es-dest').value;
        const m = findMarket(state.esimTarget);
        $('pe-es-flag-prev').innerHTML = m ? m.flag_svg : '';
        renderMarketScope(); autoSuggestSku(); updateLivePreview();
    });
    ['pe-es-gb', 'pe-es-days', 'pe-es-nets'].forEach((id) => $(id).addEventListener('input', () => { autoSuggestSku(); updateLivePreview(); }));
    ['pe-es-unlim', 'pe-es-5g', 'pe-es-hot'].forEach((id) => $(id).addEventListener('change', () => { $('pe-es-gb').disabled = $('pe-es-unlim').checked; autoSuggestSku(); updateLivePreview(); }));
    document.querySelectorAll('[data-pe-scope]').forEach((b) => b.addEventListener('click', () => { state.scope = b.getAttribute('data-pe-scope'); if (state.scope === 'SELECTED') renderMarketList(); renderMarketScope(); autoSuggestSku(); updateLivePreview(); }));
    $('pe-ms-trig').addEventListener('click', () => { const p = $('pe-ms-pop'); p.hidden = !p.hidden; if (!p.hidden) { renderMarketList(); $('pe-ms-search').focus(); } });
    $('pe-ms-search').addEventListener('input', renderMarketList);
    document.querySelectorAll('[data-pe-preset]').forEach((b) => b.addEventListener('click', () => {
        const pr = b.getAttribute('data-pe-preset');
        state.selectedMarkets = pr === 'CLEAR' ? [] : pr.split(',').filter((c) => Boolean(findMarket(c)));
        renderMarketList(); renderMarketScope(); autoSuggestSku(); updateLivePreview();
    }));
    document.addEventListener('click', (e) => { const w = $('pe-ms-wrap'); if (w && !w.contains(e.target)) $('pe-ms-pop').hidden = true; });
    $('pe-sku').addEventListener('input', () => { state.skuTouched = true; });
    ['pe-brand', 'pe-name', 'pe-spec', 'pe-cost', 'pe-retail', 'pe-floor', 'pe-status'].forEach((id) => $(id).addEventListener(id === 'pe-brand' || id === 'pe-status' ? 'change' : 'input', () => { autoSuggestSku(); updateLivePreview(); }));
    $('pe-apply-floor').addEventListener('click', () => { $('pe-retail').value = calcFloorRetail(parseFloat($('pe-cost').value || '0'), parseFloat($('pe-floor').value || '0')).toFixed(2); updateLivePreview(); });

    $('pe-save-btn').addEventListener('click', () => {
        if (!state.canManage) return;
        ['pe-err-name', 'pe-err-sku', 'pe-err-cost', 'pe-err-retail'].forEach((id) => { $(id).hidden = true; });
        let bad = false;
        const name = $('pe-name').value.trim();
        const sku = $('pe-sku').value.trim().toUpperCase();
        const cost = parseFloat($('pe-cost').value || '0');
        const retail = parseFloat($('pe-retail').value || '0');
        const es = isEsim();
        if (!name) { $('pe-err-name').textContent = 'Product name is required.'; $('pe-err-name').hidden = false; bad = true; }
        if (!sku) { $('pe-err-sku').textContent = 'SKU is required.'; $('pe-err-sku').hidden = false; bad = true; }
        else if (state.isNew && state.existingSkus.includes(sku)) { $('pe-err-sku').textContent = 'SKU already exists.'; $('pe-err-sku').hidden = false; bad = true; }
        if (cost <= 0) { $('pe-err-cost').textContent = 'Enter a positive cost.'; $('pe-err-cost').hidden = false; bad = true; }
        if (retail <= 0) { $('pe-err-retail').textContent = 'Enter a positive retail price.'; $('pe-err-retail').hidden = false; bad = true; }
        if (!es && state.scope === 'SELECTED' && state.selectedMarkets.length === 0) {
            $('pe-ms-assure').classList.add('is-warn'); $('pe-ms-assure').textContent = 'Select at least 1 canonical market.'; bad = true;
        }
        if (bad) return;
        const countries = es ? state.esimTarget : (state.scope === 'GLOBAL' ? 'GLOBAL' : state.selectedMarkets.join(', '));
        const b = es ? null : findBrand($('pe-brand').value);
        const payload = {
            sku, name, division: $('pe-div').value, source: $('pe-source').value, stock_state: $('pe-stock').value,
            status: $('pe-status').value, countries, cost_usd: cost, retail_usd: retail,
            min_margin_pct: parseFloat($('pe-floor').value || '0'),
            margin_pct: Math.round(((retail - cost) / retail) * 1000) / 10,
            is_esim: es,
        };
        if (es) {
            Object.assign(payload, {
                esim_scope: state.esimScope, esim_target: state.esimTarget,
                data_gb: $('pe-es-unlim').checked ? 0 : parseInt($('pe-es-gb').value || '10', 10),
                days: parseInt($('pe-es-days').value || '30', 10),
                five_g: $('pe-es-5g').checked, hotspot: $('pe-es-hot').checked,
                networks: $('pe-es-nets').value.trim(),
            });
        } else {
            Object.assign(payload, { brand_id: b ? b.id : 'generic', brand_name: b ? b.name : 'NESVRA', sub: $('pe-sub').value.trim(), spec: $('pe-spec').value.trim() });
        }
        window.nvAdminUi.openAuditReasonModal({
            title: (state.isNew ? 'Create ' : 'Update ') + sku,
            desc: 'Saves canonical product metadata, market scope (' + countries + '), and margin rules.',
            confirmLabel: state.isNew ? 'Create product' : 'Save changes',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('products.save', Object.assign({}, payload, { reason }));
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                window.nvAdminUi.toast(sku + ' saved (' + countries + ').');
                if (state.isNew) setTimeout(() => { window.location.href = './?page=products&sku=' + encodeURIComponent(sku); }, 650);
                return true;
            },
        });
    });

    const togBtn = $('pe-toggle-btn');
    if (togBtn) togBtn.addEventListener('click', () => {
        if (!state.canManage || state.isNew) return;
        const next = $('pe-status').value === 'Published' ? 'Paused' : 'Published';
        const sku = $('pe-sku').value.trim();
        window.nvAdminUi.openAuditReasonModal({
            title: (next === 'Published' ? 'Publish ' : 'Pause ') + sku,
            desc: 'Updates live visibility across all storefront and API channels.',
            confirmLabel: next === 'Published' ? 'Publish SKU' : 'Pause SKU',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('products.toggle', { sku, status: next, reason });
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                $('pe-status').value = next; togBtn.textContent = next === 'Published' ? 'Pause SKU' : 'Publish SKU'; updateLivePreview();
                window.nvAdminUi.toast(sku + ' marked ' + next + '.'); return true;
            },
        });
    });

    // Quick Brand Creator Modal (non-eSIM)
    const bm = $('pe-brand-modal');
    function sanitizeSvg(raw) {
        const t = String(raw || '').trim();
        if (!/<svg[\s>]/i.test(t) || !/<\/svg>/i.test(t)) return { ok: false, error: 'Invalid SVG file.' };
        return { ok: true, dataUrl: 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(t.replace(/<script[\s\S]*?<\/script>/gi, '').replace(/<foreignObject[\s\S]*?<\/foreignObject>/gi, '').replace(/\son[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '').replace(/(href|xlink:href)\s*=\s*(['"])\s*javascript:[\s\S]*?\2/gi, '')))) };
    }
    function updateBmPrev() {
        const name = $('pe-bf-name').value.trim() || 'Brand';
        const mono = ($('pe-bf-mono').value.trim() || name.slice(0, 2) || 'NV').toUpperCase();
        const c1 = normHex($('pe-bf-c1').value, '#2B5BFF');
        const c2 = normHex($('pe-bf-c2').value, '#061B52');
        $('pe-bm-prev').innerHTML = brandBadgeHtml({ name, mono, colors: [c1, c2], bg: state.pendingSvgUrl ? '#FFFFFF' : c1, logo_url: state.pendingSvgUrl }, true);
        $('pe-bm-prev-name').textContent = name;
        $('pe-bm-prev-mode').textContent = state.pendingSvgUrl ? 'SVG icon ready' : ('Monogram fallback (' + mono + ')');
    }
    $('pe-new-brand-btn').addEventListener('click', () => { if (!state.canManage) return; state.pendingSvgUrl = ''; state.pendingSvgName = ''; $('pe-bf-name').value = ''; $('pe-bf-id').value = ''; $('pe-bf-mono').value = ''; $('pe-bf-svg').value = ''; $('pe-bm-err').hidden = true; updateBmPrev(); bm.hidden = false; });
    ['pe-bm-close', 'pe-bm-cancel'].forEach((id) => $(id).addEventListener('click', () => { bm.hidden = true; }));
    $('pe-bf-name').addEventListener('input', () => { const r = $('pe-bf-name').value.trim(); $('pe-bf-id').value = r.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, ''); $('pe-bf-mono').value = r.replace(/[^A-Za-z0-9]/g, '').slice(0, 3).toUpperCase(); updateBmPrev(); });
    [['pe-bf-c1', 'pe-bf-c1p'], ['pe-bf-c2', 'pe-bf-c2p']].forEach(([t, p]) => { $(p).addEventListener('input', () => { $(t).value = $(p).value.toUpperCase(); updateBmPrev(); }); $(t).addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test($(t).value)) $(p).value = $(t).value; updateBmPrev(); }); });
    $('pe-bf-svg-clear').addEventListener('click', () => { state.pendingSvgUrl = ''; state.pendingSvgName = ''; $('pe-bf-svg').value = ''; updateBmPrev(); });
    $('pe-bf-svg').addEventListener('change', (e) => { const f = e.target.files && e.target.files[0]; if (!f) return; if (f.size > 153600) { $('pe-bm-err').textContent = 'SVG exceeds 150 KB.'; $('pe-bm-err').hidden = false; e.target.value = ''; return; } const r = new FileReader(); r.onload = () => { const res = sanitizeSvg(String(r.result || '')); if (!res.ok) { $('pe-bm-err').textContent = res.error; $('pe-bm-err').hidden = false; e.target.value = ''; return; } $('pe-bm-err').hidden = true; state.pendingSvgUrl = res.dataUrl; state.pendingSvgName = f.name; updateBmPrev(); }; r.readAsText(f); });
    $('pe-bm-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = $('pe-bf-name').value.trim(); const id = $('pe-bf-id').value.trim().toLowerCase().replace(/[^a-z0-9_-]/g, '');
        if (!name || !id) { $('pe-bm-err').textContent = 'Brand name and ID required.'; $('pe-bm-err').hidden = false; return; }
        const payload = { id, name, category: $('pe-bf-cat').value, mono: ($('pe-bf-mono').value.trim() || name.slice(0,2)).toUpperCase(), colors: [normHex($('pe-bf-c1').value, '#2B5BFF'), normHex($('pe-bf-c2').value, '#061B52')], bg: state.pendingSvgUrl ? '#FFFFFF' : normHex($('pe-bf-c1').value, '#2B5BFF'), logo_url: state.pendingSvgUrl || '', logo_file: state.pendingSvgName || '', countries: 'GLOBAL', status: 'Active' };
        bm.hidden = true;
        window.nvAdminUi.openAuditReasonModal({ title: 'Create brand ' + name, desc: 'Adds brand to canonical registry.', confirmLabel: 'Create brand', onConfirm: async (reason) => {
            const res = await window.nvAdminApi.dispatch('brands.save', Object.assign({}, payload, { reason }));
            if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
            state.brands.push(payload); populateBrands(id); autoSuggestSku(); updateLivePreview(); window.nvAdminUi.toast('Brand ' + name + ' created.'); return true;
        }});
    });

    populateBrands(prod ? prod.brand_id : (state.brands[0] ? state.brands[0].id : ''));
    syncDivisionMode();
    autoSuggestSku();
})();
</script>
