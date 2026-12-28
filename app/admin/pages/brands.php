<?php

declare(strict_types=1);
/**
 * Admin Dedicated Brand Registry (app/admin/pages/brands.php)
 * Strictly single-purpose: control canonical brand names, gradient colors, badge backgrounds,
 * sanitized SVG icons, monogram fallbacks, and assured market scope.
 * Note: Travel eSIM uses destination country flags & region badges inside Global Catalogue, not brand rows.
 */
$brE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$brProfile = nv_adm_get_profile();
$brCan     = !empty($brProfile['permissions']['can_manage_catalogue']);
$brBrands  = array_values(nv_adm_get_brands());
$brMarkets = nv_adm_get_catalog_markets();

$brTotal   = count($brBrands);
$brWithSvg = count(array_filter($brBrands, static fn(array $b): bool => trim((string) ($b['logo_url'] ?? '')) !== ''));
$brMono    = $brTotal - $brWithSvg;
$brLinked  = array_sum(array_map(static fn(array $b): int => (int) ($b['product_count'] ?? 0), $brBrands));

$brCats = [];
foreach ($brBrands as $b) {
    $c = trim((string) ($b['category'] ?? ''));
    if ($c !== '' && !in_array($c, $brCats, true)) {
        $brCats[] = $c;
    }
}
sort($brCats);

$brPayload = [
    'canManage'      => $brCan,
    'brands'         => $brBrands,
    'catalogMarkets' => $brMarkets,
];
$brFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-br { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-br button[disabled] { opacity: 0.48; cursor: not-allowed; }
.nv-adm-rbac {
    padding: 10px 14px; border-radius: 12px;
    border: 1px solid rgba(245, 158, 11, 0.35); background: rgba(245, 158, 11, 0.09);
    color: var(--nv-warn, #b45309); font-size: 12.5px; font-weight: 600;
}
html[data-theme="dark"] .nv-adm-rbac { color: #f5bd5c; background: rgba(245, 158, 11, 0.14); }
.nv-adm-br-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-br-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-br-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-br-kcard__val { display: block; margin-top: 8px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-br-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }

.nv-adm-br-filters { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 14px 20px; border-bottom: 1px solid var(--nv-line); }
.nv-adm-br-in, .nv-adm-br-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-br-in, html[data-theme="dark"] .nv-adm-br-sel { background: var(--nv-card-2); }
.nv-adm-br-search { min-width: 220px; flex: 1; max-width: 320px; }
.nv-adm-br-count { margin-left: auto; font-size: 12px; color: var(--nv-muted); font-weight: 600; }
.nv-adm-br .nv-table th:first-child, .nv-adm-br .nv-table td:first-child { padding-left: 20px; }
.nv-adm-br .nv-table th:last-child, .nv-adm-br .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-br-cell { display: flex; align-items: center; gap: 11px; }
.nv-adm-br-badge {
    width: 38px; height: 38px; border-radius: 10px; flex: none; overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid rgba(15, 23, 42, 0.1); font-size: 11px; font-weight: 800; letter-spacing: 0.02em;
}
.nv-adm-br-badge--lg { width: 48px; height: 48px; border-radius: 12px; font-size: 14px; }
.nv-adm-br-badge img { width: 100%; height: 100%; object-fit: contain; padding: 4px; display: block; }
.nv-adm-br-swatch {
    display: inline-flex; align-items: center; gap: 6px; padding: 3px 8px 3px 4px;
    border-radius: 999px; background: var(--nv-card-2); border: 1px solid var(--nv-line);
    font-family: var(--nv-mono); font-size: 11px; font-weight: 600; color: var(--nv-ink-2);
}
.nv-adm-br-swatch i { width: 12px; height: 12px; border-radius: 50%; display: inline-block; box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.18); }

.nv-adm-br-modal {
    position: fixed; inset: 0; z-index: 136; display: flex; align-items: center; justify-content: center;
    padding: 16px; background: rgba(15, 23, 42, 0.56); backdrop-filter: blur(4px);
}
.nv-adm-br-modal[hidden] { display: none; }
.nv-adm-br-mbox {
    width: 100%; max-width: 600px; max-height: 92vh; overflow: auto; padding: 8px; border-radius: 22px;
    background: linear-gradient(180deg, #fcfcfd 0%, #f1f3f7 100%); box-shadow: 0 28px 64px rgba(15, 23, 42, 0.34);
}
html[data-theme="dark"] .nv-adm-br-mbox { background: linear-gradient(180deg, #24252b 0%, #1a1b20 100%); }
.nv-adm-br-minner { border-radius: 16px; padding: 22px; background: var(--nv-card); border: 1px solid var(--nv-line); }
.nv-adm-br-fgrid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 14px; }
.nv-adm-br-fgrid .is-full { grid-column: 1 / -1; }
.nv-adm-br-fgrid label { display: block; font-size: 12px; font-weight: 600; color: var(--nv-ink-2); margin-bottom: 4px; }
.nv-adm-br-fgrid input:not([type="color"]):not([type="file"]), .nv-adm-br-fgrid select { width: 100%; }
.nv-adm-br-cpick { width: 38px; height: 36px; padding: 2px; border-radius: 9px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); cursor: pointer; flex: none; }
.nv-adm-br-bcard { display: flex; align-items: center; gap: 14px; padding: 14px; border-radius: 14px; border: 1px solid var(--nv-line); background: var(--nv-card-2); margin-top: 12px; }
.nv-adm-br-minicard { margin-left: auto; width: 152px; height: 84px; border-radius: 12px; padding: 10px 12px; display: flex; flex-direction: column; justify-content: space-between; color: #fff; flex: none; box-shadow: 0 10px 24px -10px rgba(15, 23, 42, 0.35); }
.nv-adm-br-svgbox { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 11px 13px; border-radius: 12px; border: 1.5px dashed var(--nv-line-2); background: var(--nv-surface); }
.nv-adm-br-merr { margin: 10px 0 0; font-size: 12px; font-weight: 600; color: var(--nv-bad, #d92d20); }
.nv-adm-br-merr[hidden] { display: none; }

.nv-adm-bm-scope { display: flex; gap: 6px; margin-bottom: 8px; flex-wrap: wrap; }
.nv-adm-bm-scbtn { height: 30px; padding: 0 11px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink-2); font-size: 12px; font-weight: 600; cursor: pointer; }
.nv-adm-bm-scbtn.is-active { background: var(--nv-ink); border-color: var(--nv-ink); color: var(--nv-card); }
.nv-adm-bm-mswrap { position: relative; }
.nv-adm-bm-mstrig { width: 100%; height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2); background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-weight: 600; display: flex; align-items: center; justify-content: space-between; cursor: pointer; }
.nv-adm-bm-mspop { position: absolute; left: 0; right: 0; top: calc(100% + 5px); z-index: 150; border-radius: 12px; border: 1px solid var(--nv-line-2); background: var(--nv-card); box-shadow: 0 18px 40px rgba(15, 23, 42, 0.25); overflow: hidden; }
.nv-adm-bm-mspop[hidden] { display: none; }
.nv-adm-bm-mslist { max-height: 190px; overflow-y: auto; padding: 6px; }
.nv-adm-bm-msopt { display: flex; align-items: center; gap: 8px; padding: 6px 8px; border-radius: 8px; cursor: pointer; font-size: 12px; color: var(--nv-ink); }
.nv-adm-bm-msopt:hover { background: var(--nv-card-2); }
.nv-adm-bm-flag { width: 17px; height: 17px; border-radius: 50%; overflow: hidden; display: inline-flex; flex: none; box-shadow: inset 0 0 0 1px var(--nv-line-2); }
.nv-adm-bm-chips { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 7px; }
.nv-adm-bm-chip { display: inline-flex; align-items: center; gap: 5px; height: 24px; padding: 0 6px 0 4px; border-radius: 999px; border: 1px solid var(--nv-line-2); background: var(--nv-card-2); font-size: 11.5px; font-weight: 600; }
.nv-adm-bm-chip button { border: none; background: none; color: var(--nv-muted); cursor: pointer; font-size: 13px; padding: 0 2px; line-height: 1; }
@media (max-width: 1020px) { .nv-adm-br-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-br-kgrid, .nv-adm-br-fgrid { grid-template-columns: 1fr; } .nv-adm-br-bcard { flex-wrap: wrap; } .nv-adm-br-minicard { margin-left: 0; width: 100%; } }
</style>

<div class="nv-adm-br">
    <?php if (!$brCan): ?>
        <div class="nv-adm-rbac">Read-only brand registry for <strong><?= $brE($brProfile['role_label']) ?></strong>. Creating or editing brand colors, SVGs, or fallbacks requires Catalogue or Super Admin permissions.</div>
    <?php endif; ?>

    <div class="nv-adm-br-kgrid">
        <div class="nv-adm-br-kcard"><span class="nv-adm-br-kcard__lbl">Total global brands</span><span class="nv-adm-br-kcard__val" id="br-k-total"><?= $brTotal ?></span><span class="nv-adm-br-kcard__sub">Gift cards, gaming, software, telco, bills</span></div>
        <div class="nv-adm-br-kcard"><span class="nv-adm-br-kcard__lbl">SVG icon assets</span><span class="nv-adm-br-kcard__val" id="br-k-svg"><?= $brWithSvg ?></span><span class="nv-adm-br-kcard__sub">Verified vector logos active</span></div>
        <div class="nv-adm-br-kcard"><span class="nv-adm-br-kcard__lbl">Monogram fallbacks</span><span class="nv-adm-br-kcard__val" id="br-k-mono"><?= $brMono ?></span><span class="nv-adm-br-kcard__sub">Using brand gradient + initials</span></div>
        <div class="nv-adm-br-kcard"><span class="nv-adm-br-kcard__lbl">Linked global SKUs</span><span class="nv-adm-br-kcard__val"><?= number_format($brLinked) ?></span><span class="nv-adm-br-kcard__sub">eSIM plans use country flags instead</span></div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div><h2>Global brand registry</h2><small>Edit brand names, primary/secondary gradient colors, badge backgrounds, sanitized SVG icons, and monogram fallbacks.</small></div>
            <button type="button" class="nv-pbtn nv-pbtn--add" id="br-add-btn" style="height:36px;padding:0 16px"<?= !$brCan ? ' disabled' : '' ?>>+ Add brand</button>
        </div>
        <div class="nv-adm-br-filters">
            <input type="search" id="br-search" class="nv-adm-br-in nv-adm-br-search" placeholder="Search brand name, slug ID, or country">
            <select id="br-cat" class="nv-adm-br-sel">
                <option value="All">All categories</option>
                <?php foreach ($brCats as $cat): ?>
                    <option value="<?= $brE($cat) ?>"><?= $brE(str_replace('_', ' ', ucfirst($cat))) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="br-asset" class="nv-adm-br-sel">
                <option value="All">All icon types</option>
                <option value="svg">Has SVG asset</option>
                <option value="mono">Monogram fallback</option>
            </select>
            <span class="nv-adm-br-count" id="br-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Brand &amp; ID</th>
                        <th>Category</th>
                        <th>Brand colors</th>
                        <th>Icon type</th>
                        <th>Markets</th>
                        <th class="is-right">Products</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="br-body"></tbody>
            </table>
        </div>
    </section>
</div>

<div class="nv-adm-br-modal" id="br-modal" hidden role="dialog" aria-modal="true" aria-labelledby="br-m-title">
    <div class="nv-adm-br-mbox">
        <div class="nv-adm-br-minner">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
                <h3 id="br-m-title" style="margin:0;font-size:17px">Add global brand</h3>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="br-m-close" style="height:30px;padding:0 12px;font-size:12px">Close</button>
            </div>
            <p style="margin:5px 0 0;font-size:12.5px;color:var(--nv-muted)">In the absence of an SVG icon, the brand gradient colors and monogram render cleanly across every dashboard.</p>
            <div class="nv-adm-br-bcard">
                <div id="br-p-badge"></div>
                <div style="min-width:0"><div id="br-p-name" style="font-weight:700;font-size:14px">Brand name</div><div id="br-p-mode" style="font-size:11.5px;color:var(--nv-muted)">Monogram fallback</div></div>
                <div class="nv-adm-br-minicard" id="br-p-card"><small id="br-p-mono" class="nv-mono" style="font-size:10px;opacity:.9">NV</small><b id="br-p-cname" style="font-size:13px">Brand Card</b></div>
            </div>
            <form id="br-form" novalidate>
                <div class="nv-adm-br-fgrid">
                    <div><label for="br-f-name">Brand name</label><input type="text" id="br-f-name" class="nv-adm-br-in" placeholder="e.g. Uber Eats"></div>
                    <div><label for="br-f-id">Brand ID (slug)</label><input type="text" id="br-f-id" class="nv-adm-br-in nv-mono" placeholder="e.g. uber_eats"></div>
                    <div><label for="br-f-cat">Category</label>
                        <select id="br-f-cat" class="nv-adm-br-sel">
                            <option value="gift_card">Gift card</option><option value="gaming">Gaming</option>
                            <option value="software">Software / Digital</option><option value="telecom">Telecom operator</option>
                            <option value="utility">Utility biller</option>
                        </select>
                    </div>
                    <div><label for="br-f-mono">Fallback monogram (2-3 chars)</label><input type="text" id="br-f-mono" class="nv-adm-br-in nv-mono" maxlength="3" placeholder="UE"></div>
                    <div class="is-full">
                        <label>Supported markets / countries (assured dropdown)</label>
                        <div class="nv-adm-bm-scope">
                            <button type="button" class="nv-adm-bm-scbtn is-active" data-bm-scope="GLOBAL">Global (All markets)</button>
                            <button type="button" class="nv-adm-bm-scbtn" data-bm-scope="SELECTED">Selected markets only</button>
                        </div>
                        <div class="nv-adm-bm-mswrap" id="br-ms-wrap" hidden>
                            <button type="button" class="nv-adm-bm-mstrig" id="br-ms-trig"><span id="br-ms-lbl">Select markets...</span><span style="font-size:11px;color:var(--nv-muted)">&#9662;</span></button>
                            <div class="nv-adm-bm-mspop" id="br-ms-pop" hidden>
                                <div style="padding:8px;border-bottom:1px solid var(--nv-line)"><input type="search" id="br-ms-search" class="nv-adm-br-in" style="width:100%;height:32px" placeholder="Search country, ISO code, or region..."></div>
                                <div class="nv-adm-bm-mslist" id="br-ms-list"></div>
                            </div>
                            <div class="nv-adm-bm-chips" id="br-ms-chips"></div>
                        </div>
                    </div>
                    <div><label for="br-f-c1">Primary brand color</label><div style="display:flex;gap:6px"><input type="color" id="br-f-c1p" class="nv-adm-br-cpick" value="#2B5BFF"><input type="text" id="br-f-c1" class="nv-adm-br-in nv-mono" value="#2B5BFF" maxlength="7"></div></div>
                    <div><label for="br-f-c2">Secondary gradient color</label><div style="display:flex;gap:6px"><input type="color" id="br-f-c2p" class="nv-adm-br-cpick" value="#061B52"><input type="text" id="br-f-c2" class="nv-adm-br-in nv-mono" value="#061B52" maxlength="7"></div></div>
                    <div class="is-full"><label for="br-f-bg">Icon badge background</label>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                            <input type="color" id="br-f-bgp" class="nv-adm-br-cpick" value="#FFFFFF">
                            <input type="text" id="br-f-bg" class="nv-adm-br-in nv-mono" value="#FFFFFF" maxlength="7" style="max-width:130px">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="br-bg-white" style="height:34px;padding:0 11px;font-size:12px">Use white</button>
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="br-bg-pri" style="height:34px;padding:0 11px;font-size:12px">Use primary</button>
                        </div>
                    </div>
                    <div class="is-full"><label>Brand SVG icon (optional, sanitized)</label>
                        <div class="nv-adm-br-svgbox">
                            <input type="file" id="br-f-svg" accept=".svg,image/svg+xml" style="font-size:12px;max-width:260px">
                            <button type="button" class="nv-pbtn nv-pbtn--ghost" id="br-svg-clear" style="height:32px;padding:0 12px;font-size:12px">Clear SVG (use monogram)</button>
                        </div>
                        <div id="br-svg-meta" style="font-size:11.5px;color:var(--nv-muted);margin-top:5px">Max 150 KB. Scripts and inline event handlers are stripped automatically.</div>
                    </div>
                </div>
                <p class="nv-adm-br-merr" id="br-m-err" hidden></p>
                <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:18px">
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="br-m-cancel" style="height:36px;padding:0 15px">Cancel</button>
                    <button type="submit" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 18px"<?= !$brCan ? ' disabled' : '' ?>>Save global brand</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const data = <?= json_encode($brPayload, $brFlags) ?>;
    const state = {
        brands: Array.isArray(data.brands) ? data.brands.slice() : [],
        markets: Array.isArray(data.catalogMarkets) ? data.catalogMarkets.slice() : [],
        canManage: Boolean(data.canManage),
        editingId: null,
        scope: 'GLOBAL',
        selectedMarkets: [],
        pendingSvgUrl: '',
        pendingSvgName: '',
    };
    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const normHex = (v, fb) => /^#[0-9a-f]{6}$/i.test(String(v || '').trim()) ? String(v).trim().toUpperCase() : fb;
    const isLight = (hex) => {
        const h = normHex(hex, '#061B52').slice(1);
        return (parseInt(h.slice(0,2),16)*299 + parseInt(h.slice(2,4),16)*587 + parseInt(h.slice(4,6),16)*114)/1000 > 180;
    };
    const findBrand = (id) => state.brands.find((b) => String(b.id).toLowerCase() === String(id || '').toLowerCase()) || null;
    const findMarket = (code) => state.markets.find((m) => String(m.code).toUpperCase() === String(code || '').toUpperCase()) || null;

    function badgeHtml(b, lg) {
        const c1 = normHex(b.colors && b.colors[0], '#061B52');
        const c2 = normHex(b.colors && b.colors[1], '#2B5BFF');
        const bg = normHex(b.bg, c1);
        const logo = String(b.logo_url || '').trim();
        const mono = esc(String(b.mono || b.name || 'NV').slice(0, 3).toUpperCase());
        const cls = 'nv-adm-br-badge' + (lg ? ' nv-adm-br-badge--lg' : '');
        if (logo && /^(https?:|\.\.\/|\/|data:image\/svg\+xml;base64,)/i.test(logo)) {
            return '<span class="' + cls + '" style="background:' + esc(bg) + '"><img src="' + esc(logo) + '" alt="' + esc(b.name || mono) + '" loading="lazy"></span>';
        }
        return '<span class="' + cls + '" style="background:linear-gradient(135deg,' + esc(c1) + ',' + esc(c2) + ');color:#fff">' + mono + '</span>';
    }

    function updateKpis() {
        const t = state.brands.length;
        const s = state.brands.filter((b) => String(b.logo_url || '').trim() !== '').length;
        $('br-k-total').textContent = String(t);
        $('br-k-svg').textContent = String(s);
        $('br-k-mono').textContent = String(t - s);
    }

    function render() {
        const q = String($('br-search').value || '').trim().toLowerCase();
        const cat = $('br-cat').value;
        const asset = $('br-asset').value;
        const rows = state.brands.filter((b) => {
            if (cat !== 'All' && b.category !== cat) return false;
            const hasSvg = String(b.logo_url || '').trim() !== '';
            if (asset === 'svg' && !hasSvg) return false;
            if (asset === 'mono' && hasSvg) return false;
            if (q && ![b.id, b.name, b.category, b.countries, b.mono].join(' ').toLowerCase().includes(q)) return false;
            return true;
        });
        $('br-count').textContent = rows.length + ' of ' + state.brands.length + ' brands';
        const body = $('br-body');
        body.innerHTML = '';
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--nv-muted)">No brands match the selected filters.</td></tr>';
            return;
        }
        rows.forEach((b) => {
            const c1 = normHex(b.colors && b.colors[0], '#061B52');
            const c2 = normHex(b.colors && b.colors[1], '#2B5BFF');
            const bg = normHex(b.bg, '#FFFFFF');
            const hasSvg = String(b.logo_url || '').trim() !== '';
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td><div class="nv-adm-br-cell">' + badgeHtml(b, false) + '<div><div style="font-weight:600;color:var(--nv-ink)">' + esc(b.name) + '</div><div class="nv-mono" style="font-size:11.5px;color:var(--nv-muted)">' + esc(b.id) + ' &middot; ' + esc(b.mono) + '</div></div></div></td>' +
                '<td><span class="nv-pill is-info">' + esc(String(b.category || 'gift_card').replace(/_/g, ' ')) + '</span></td>' +
                '<td><div style="display:flex;gap:5px;flex-wrap:wrap"><span class="nv-adm-br-swatch"><i style="background:' + esc(c1) + '"></i>' + esc(c1) + '</span><span class="nv-adm-br-swatch"><i style="background:' + esc(c2) + '"></i>' + esc(c2) + '</span><span class="nv-adm-br-swatch"><i style="background:' + esc(bg) + '"></i>BG</span></div></td>' +
                '<td><span class="nv-pill ' + (hasSvg ? 'is-good' : 'is-warn') + '">' + (hasSvg ? 'SVG asset' : 'Monogram fallback') + '</span></td>' +
                '<td><span class="nv-mono" style="font-size:11.5px">' + esc(b.countries || 'GLOBAL') + '</span></td>' +
                '<td class="is-right nv-mono"><strong>' + Number(b.product_count || 0) + '</strong></td>' +
                '<td class="is-right"><button type="button" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px">Edit brand</button></td>';
            tr.querySelector('button').addEventListener('click', () => openModal(b));
            body.appendChild(tr);
        });
    }

    function renderMarkets() {
        document.querySelectorAll('[data-bm-scope]').forEach((b) => b.classList.toggle('is-active', b.getAttribute('data-bm-scope') === state.scope));
        $('br-ms-wrap').hidden = state.scope !== 'SELECTED';
        const n = state.selectedMarkets.length;
        $('br-ms-lbl').textContent = n === 0 ? 'Select countries or regions...' : (n + ' market' + (n > 1 ? 's' : '') + ' selected');
        const chips = $('br-ms-chips');
        chips.innerHTML = '';
        state.selectedMarkets.forEach((code) => {
            const m = findMarket(code); if (!m) return;
            const sp = document.createElement('span');
            sp.className = 'nv-adm-bm-chip';
            sp.innerHTML = '<span class="nv-adm-bm-flag" style="width:14px;height:14px">' + m.flag_svg + '</span>' + esc(m.code) + '<button type="button">&times;</button>';
            sp.querySelector('button').addEventListener('click', () => {
                state.selectedMarkets = state.selectedMarkets.filter((x) => x !== code);
                renderMarketList(); renderMarkets();
            });
            chips.appendChild(sp);
        });
    }
    function renderMarketList() {
        const q = String($('br-ms-search').value || '').trim().toLowerCase();
        const box = $('br-ms-list');
        box.innerHTML = '';
        state.markets.filter((m) => m.code !== 'GLOBAL' && (!q || (m.name + ' ' + m.code + ' ' + m.currency).toLowerCase().includes(q))).forEach((m) => {
            const lbl = document.createElement('label');
            lbl.className = 'nv-adm-bm-msopt';
            lbl.innerHTML = '<input type="checkbox"' + (state.selectedMarkets.includes(m.code) ? ' checked' : '') + ' style="accent-color:#2b5bff"><span class="nv-adm-bm-flag">' + m.flag_svg + '</span><span>' + esc(m.name) + ' <span class="nv-mono" style="color:var(--nv-muted);font-size:11px">(' + esc(m.code) + ')</span></span>';
            lbl.querySelector('input').addEventListener('change', (e) => {
                if (e.target.checked) { if (!state.selectedMarkets.includes(m.code)) state.selectedMarkets.push(m.code); }
                else state.selectedMarkets = state.selectedMarkets.filter((x) => x !== m.code);
                renderMarkets();
            });
            box.appendChild(lbl);
        });
    }

    function updatePreview() {
        const name = $('br-f-name').value.trim() || 'Brand Name';
        const mono = ($('br-f-mono').value.trim() || name.replace(/[^A-Za-z0-9]/g, '').slice(0, 2) || 'NV').toUpperCase();
        const c1 = normHex($('br-f-c1').value, '#2B5BFF');
        const c2 = normHex($('br-f-c2').value, '#061B52');
        const bg = normHex($('br-f-bg').value, '#FFFFFF');
        $('br-p-badge').innerHTML = badgeHtml({ name, mono, colors: [c1, c2], bg, logo_url: state.pendingSvgUrl }, true);
        $('br-p-name').textContent = name;
        $('br-p-mode').textContent = state.pendingSvgUrl ? ('SVG icon active' + (state.pendingSvgName ? (' · ' + state.pendingSvgName) : '')) : ('Monogram fallback (' + mono + ')');
        const card = $('br-p-card');
        card.style.background = 'linear-gradient(135deg,' + c1 + ',' + c2 + ')';
        card.style.color = isLight(c1) && isLight(c2) ? '#151518' : '#FFFFFF';
        $('br-p-mono').textContent = mono;
        $('br-p-cname').textContent = name;
    }

    function sanitizeSvg(raw) {
        const t = String(raw || '').trim();
        if (!/<svg[\s>]/i.test(t) || !/<\/svg>/i.test(t)) return { ok: false, error: 'File must contain a valid <svg>...</svg> document.' };
        const clean = t.replace(/<script[\s\S]*?<\/script>/gi, '').replace(/<foreignObject[\s\S]*?<\/foreignObject>/gi, '')
            .replace(/\son[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '').replace(/(href|xlink:href)\s*=\s*(['"])\s*javascript:[\s\S]*?\2/gi, '');
        return { ok: true, dataUrl: 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(clean))) };
    }

    const modal = $('br-modal');
    function openModal(b) {
        state.editingId = b ? b.id : null;
        $('br-m-title').textContent = b ? ('Edit brand: ' + b.name) : 'Add global brand';
        $('br-f-name').value = b ? b.name : '';
        $('br-f-id').value = b ? b.id : '';
        $('br-f-id').readOnly = Boolean(b);
        $('br-f-cat').value = b ? b.category : 'gift_card';
        $('br-f-mono').value = b ? b.mono : '';
        const rawMkts = String((b && b.countries) || 'GLOBAL').toUpperCase().split(/\s*,\s*/).filter(Boolean);
        if (!rawMkts.length || rawMkts.includes('GLOBAL')) { state.scope = 'GLOBAL'; state.selectedMarkets = []; }
        else { state.scope = 'SELECTED'; state.selectedMarkets = rawMkts.filter((c) => Boolean(findMarket(c))); }
        $('br-ms-pop').hidden = true; renderMarkets();
        const c1 = normHex(b && b.colors && b.colors[0], '#2B5BFF');
        const c2 = normHex(b && b.colors && b.colors[1], '#061B52');
        const bg = normHex(b && b.bg, '#FFFFFF');
        $('br-f-c1').value = c1; $('br-f-c1p').value = c1;
        $('br-f-c2').value = c2; $('br-f-c2p').value = c2;
        $('br-f-bg').value = bg; $('br-f-bgp').value = bg;
        state.pendingSvgUrl = b ? String(b.logo_url || '') : '';
        state.pendingSvgName = b && b.logo_file ? String(b.logo_file) : '';
        $('br-f-svg').value = '';
        $('br-svg-meta').textContent = state.pendingSvgUrl ? ('Current icon: ' + (state.pendingSvgName || 'Uploaded SVG') + '. Upload to replace or clear for monogram fallback.') : 'No SVG attached. Gradient monogram fallback will render across dashboards.';
        $('br-m-err').hidden = true;
        updatePreview();
        modal.hidden = false;
    }

    $('br-add-btn').addEventListener('click', () => { if (state.canManage) openModal(null); });
    ['br-m-close', 'br-m-cancel'].forEach((id) => $(id).addEventListener('click', () => { modal.hidden = true; }));
    modal.addEventListener('click', (e) => { if (e.target === modal) modal.hidden = true; });
    document.querySelectorAll('[data-bm-scope]').forEach((b) => b.addEventListener('click', () => { state.scope = b.getAttribute('data-bm-scope'); if (state.scope === 'SELECTED') renderMarketList(); renderMarkets(); }));
    $('br-ms-trig').addEventListener('click', () => { const p = $('br-ms-pop'); p.hidden = !p.hidden; if (!p.hidden) { renderMarketList(); $('br-ms-search').focus(); } });
    $('br-ms-search').addEventListener('input', renderMarketList);
    document.addEventListener('click', (e) => { const w = $('br-ms-wrap'); if (w && !w.contains(e.target)) $('br-ms-pop').hidden = true; });
    $('br-f-name').addEventListener('input', () => {
        if (!state.editingId) {
            const raw = $('br-f-name').value.trim();
            $('br-f-id').value = raw.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
            if (!$('br-f-mono').dataset.touched) $('br-f-mono').value = raw.replace(/[^A-Za-z0-9]/g, '').slice(0, 3).toUpperCase();
        }
        updatePreview();
    });
    $('br-f-mono').addEventListener('input', () => { $('br-f-mono').dataset.touched = '1'; updatePreview(); });
    [['br-f-c1', 'br-f-c1p'], ['br-f-c2', 'br-f-c2p'], ['br-f-bg', 'br-f-bgp']].forEach(([t, p]) => {
        $(p).addEventListener('input', () => { $(t).value = $(p).value.toUpperCase(); updatePreview(); });
        $(t).addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test($(t).value)) $(p).value = $(t).value; updatePreview(); });
    });
    $('br-bg-white').addEventListener('click', () => { $('br-f-bg').value = '#FFFFFF'; $('br-f-bgp').value = '#FFFFFF'; updatePreview(); });
    $('br-bg-pri').addEventListener('click', () => { const c = normHex($('br-f-c1').value, '#2B5BFF'); $('br-f-bg').value = c; $('br-f-bgp').value = c; updatePreview(); });
    $('br-svg-clear').addEventListener('click', () => { state.pendingSvgUrl = ''; state.pendingSvgName = ''; $('br-f-svg').value = ''; updatePreview(); });
    $('br-f-svg').addEventListener('change', (e) => {
        const f = e.target.files && e.target.files[0]; if (!f) return;
        if (f.size > 153600) { $('br-m-err').textContent = 'SVG exceeds 150 KB limit.'; $('br-m-err').hidden = false; e.target.value = ''; return; }
        const r = new FileReader();
        r.onload = () => {
            const res = sanitizeSvg(String(r.result || ''));
            if (!res.ok) { $('br-m-err').textContent = res.error; $('br-m-err').hidden = false; e.target.value = ''; return; }
            $('br-m-err').hidden = true; state.pendingSvgUrl = res.dataUrl; state.pendingSvgName = f.name;
            $('br-svg-meta').textContent = 'Loaded & sanitized: ' + f.name; updatePreview();
        };
        r.readAsText(f);
    });
    $('br-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!state.canManage) return;
        const err = $('br-m-err');
        const name = $('br-f-name').value.trim();
        const id = $('br-f-id').value.trim().toLowerCase().replace(/[^a-z0-9_-]/g, '');
        if (!name || !id) { err.textContent = 'Brand name and valid slug ID are required.'; err.hidden = false; return; }
        if (state.scope === 'SELECTED' && state.selectedMarkets.length === 0) { err.textContent = 'Select at least 1 canonical market or switch to Global.'; err.hidden = false; return; }
        if (!state.editingId && findBrand(id)) { err.textContent = 'Brand ID already exists.'; err.hidden = false; return; }
        const countries = state.scope === 'GLOBAL' ? 'GLOBAL' : state.selectedMarkets.join(', ');
        const payload = {
            id, name, category: $('br-f-cat').value,
            mono: ($('br-f-mono').value.trim() || name.slice(0, 2)).toUpperCase(),
            colors: [normHex($('br-f-c1').value, '#2B5BFF'), normHex($('br-f-c2').value, '#061B52')],
            bg: normHex($('br-f-bg').value, '#FFFFFF'),
            logo_url: state.pendingSvgUrl || '', logo_file: state.pendingSvgName || '', countries, status: 'Active',
        };
        modal.hidden = true;
        window.nvAdminUi.openAuditReasonModal({
            title: (state.editingId ? 'Update brand ' : 'Create global brand ') + name,
            desc: 'Saves brand identity, colors, SVG/monogram fallback, and markets (' + countries + ').',
            confirmLabel: 'Save brand',
            onConfirm: async (reason) => {
                const res = await window.nvAdminApi.dispatch('brands.save', Object.assign({}, payload, { reason }));
                if (!res || !res.ok) { window.nvAdminUi.toast((res && res.error) || 'Failed.'); return false; }
                const idx = state.brands.findIndex((x) => x.id === id);
                if (idx >= 0) state.brands[idx] = Object.assign({}, state.brands[idx], payload);
                else state.brands.unshift(Object.assign({ product_count: 0 }, payload));
                updateKpis(); render();
                window.nvAdminUi.toast('Brand ' + name + ' saved.');
                return true;
            },
        });
    });

    ['br-search', 'br-cat', 'br-asset'].forEach((id) => $(id).addEventListener(id === 'br-search' ? 'input' : 'change', render));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) modal.hidden = true; });
    render();
})();
</script>
