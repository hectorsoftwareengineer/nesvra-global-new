<?php

declare(strict_types=1);
/**
 * Admin Global Catalogue Directory (app/admin/pages/products.php)
 * Strictly single-purpose: browse, filter, and open global SKUs in the dedicated Product Editor.
 * eSIM products render their circular destination Country Flag SVG or Region Badge (flag-first).
 * Routes ?action=new or ?sku=<SKU> to app/admin/partials/product-editor.php.
 */
$prE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$prAction  = strtolower(trim((string) ($_GET['action'] ?? '')));
$prEditSku = trim((string) ($_GET['sku'] ?? ''));
if ($prAction === 'new' || $prEditSku !== '') {
    require dirname(__DIR__) . '/partials/product-editor.php';
    return;
}

$prProfile = nv_adm_get_profile();
$prCan     = !empty($prProfile['permissions']['can_manage_catalogue']);
$prRows    = array_values(nv_adm_get_products());
$prBrands  = array_values(nv_adm_get_brands());
$prPresetDiv = trim((string) ($_GET['division'] ?? 'All'));

$prTotalSkus = count($prRows);
$prPublished = count(array_filter($prRows, static fn(array $r): bool => ($r['status'] ?? '') === 'Published'));
$prEsimTel   = count(array_filter($prRows, static fn(array $r): bool => in_array((string) ($r['division'] ?? ''), ['eSIM', 'Airtime & data'], true)));
$prAttention = count(array_filter($prRows, static fn(array $r): bool => in_array((string) ($r['status'] ?? ''), ['Low stock', 'Draft', 'Paused'], true)));

$prDivisions = [];
$prMarkets   = [];
foreach ($prRows as $r) {
    $d = trim((string) ($r['division'] ?? ''));
    if ($d !== '' && !in_array($d, $prDivisions, true)) {
        $prDivisions[] = $d;
    }
    foreach (preg_split('/\s*,\s*/', (string) ($r['countries'] ?? '')) ?: [] as $tok) {
        $tok = strtoupper(trim($tok));
        if ($tok !== '' && !in_array($tok, $prMarkets, true)) {
            $prMarkets[] = $tok;
        }
    }
}
sort($prDivisions);
sort($prMarkets);
if (!in_array($prPresetDiv, $prDivisions, true)) {
    $prPresetDiv = 'All';
}

$prPayload = [
    'rows'      => $prRows,
    'brands'    => $prBrands,
    'presetDiv' => $prPresetDiv,
];
$prFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-adm-pr { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.nv-adm-pr a[aria-disabled="true"] { opacity: 0.48; pointer-events: none; }
.nv-adm-pr-kgrid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.nv-adm-pr-kcard {
    padding: 16px 18px; border-radius: 18px; background: var(--nv-card);
    box-shadow: inset 0 0 0 1px var(--nv-line), 0 6px 18px -16px rgba(15, 23, 42, 0.16);
}
.nv-adm-pr-kcard__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nv-adm-pr-kcard__lbl { font-size: 12.5px; font-weight: 600; color: var(--nv-muted); }
.nv-adm-pr-kcard__ico {
    width: 36px; height: 36px; border-radius: 11px; display: grid; place-items: center; flex: none;
    background: var(--pr-bg); color: var(--pr-fg);
}
.nv-adm-pr-kcard__ico svg { width: 17px; height: 17px; stroke-width: 1.9; }
.nv-adm-pr-kcard__val { display: block; margin-top: 9px; font-size: 24px; font-weight: 700; letter-spacing: -0.025em; color: var(--nv-ink); font-variant-numeric: tabular-nums; }
.nv-adm-pr-kcard__sub { display: block; margin-top: 4px; font-size: 12px; color: var(--nv-muted); }
.pr-tone-blue    { --pr-bg: rgba(43, 91, 255, 0.12);  --pr-fg: #2b5bff; }
.pr-tone-emerald { --pr-bg: rgba(10, 143, 94, 0.12);  --pr-fg: #0a8f5e; }
.pr-tone-cyan    { --pr-bg: rgba(14, 165, 233, 0.14); --pr-fg: #0284c7; }
.pr-tone-amber   { --pr-bg: rgba(245, 158, 11, 0.14); --pr-fg: #b45309; }
html[data-theme="dark"] .pr-tone-blue    { --pr-bg: rgba(96, 165, 250, 0.18); --pr-fg: #93c5fd; }
html[data-theme="dark"] .pr-tone-emerald { --pr-bg: rgba(52, 211, 153, 0.18); --pr-fg: #6ee7b7; }
html[data-theme="dark"] .pr-tone-cyan    { --pr-bg: rgba(56, 189, 248, 0.18); --pr-fg: #7dd3fc; }
html[data-theme="dark"] .pr-tone-amber   { --pr-bg: rgba(245, 189, 92, 0.18); --pr-fg: #f5bd5c; }

.nv-adm-pr-filters { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; padding: 14px 20px; border-bottom: 1px solid var(--nv-line); }
.nv-adm-pr-in, .nv-adm-pr-sel {
    height: 36px; padding: 0 11px; border-radius: 10px; border: 1px solid var(--nv-line-2);
    background: var(--nv-surface); color: var(--nv-ink); font-size: 12.5px; font-weight: 500; font-family: inherit;
}
html[data-theme="dark"] .nv-adm-pr-in, html[data-theme="dark"] .nv-adm-pr-sel { background: var(--nv-card-2); }
.nv-adm-pr-search { min-width: 220px; flex: 1; max-width: 320px; }
.nv-adm-pr-count { margin-left: auto; font-size: 12px; color: var(--nv-muted); font-weight: 600; }
.nv-adm-pr .nv-table th:first-child, .nv-adm-pr .nv-table td:first-child { padding-left: 20px; }
.nv-adm-pr .nv-table th:last-child, .nv-adm-pr .nv-table td:last-child { padding-right: 20px; white-space: nowrap; }

.nv-adm-pr-prodcell { display: flex; align-items: center; gap: 11px; min-width: 220px; }
.nv-adm-pr-badge {
    width: 38px; height: 38px; border-radius: 10px; flex: none; overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid rgba(15, 23, 42, 0.1); font-size: 11px; font-weight: 800; letter-spacing: 0.02em;
}
.nv-adm-pr-badge img { width: 100%; height: 100%; object-fit: contain; padding: 4px; display: block; }
.nv-adm-pr-flagico {
    width: 38px; height: 38px; border-radius: 50%; flex: none; overflow: hidden;
    display: inline-flex; align-items: center; justify-content: center;
    box-shadow: inset 0 0 0 1.5px rgba(15, 23, 42, 0.12), 0 4px 10px -6px rgba(15, 23, 42, 0.35);
}
.nv-adm-pr-flagico svg { width: 100%; height: 100%; display: block; }
.nv-adm-pr-dots { display: inline-flex; align-items: center; gap: 3px; margin-left: 6px; vertical-align: middle; }
.nv-adm-pr-dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.16); }
.nv-adm-pr-sub { font-size: 11.5px; color: var(--nv-muted); margin-top: 2px; }
.nv-adm-pr-mwarn { color: #be123c; font-weight: 700; }
html[data-theme="dark"] .nv-adm-pr-mwarn { color: #fda4af; }
.nv-adm-pr-mok { color: #0a8f5e; font-weight: 700; }
html[data-theme="dark"] .nv-adm-pr-mok { color: #6ee7b7; }
.nv-adm-pr-pager {
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
    padding: 12px 20px; border-top: 1px solid var(--nv-line); font-size: 12.5px; color: var(--nv-muted);
}
.nv-adm-pr-pager__btns { display: flex; align-items: center; gap: 6px; }
@media (max-width: 1020px) { .nv-adm-pr-kgrid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) { .nv-adm-pr-kgrid { grid-template-columns: 1fr; } }
</style>

<div class="nv-adm-pr">
    <div class="nv-adm-pr-kgrid">
        <div class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top"><span class="nv-adm-pr-kcard__lbl">Global products</span><span class="nv-adm-pr-kcard__ico pr-tone-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg></span></div>
            <span class="nv-adm-pr-kcard__val"><?= number_format($prTotalSkus) ?></span>
            <span class="nv-adm-pr-kcard__sub">Across <?= count($prDivisions) ?> divisions</span>
        </div>
        <div class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top"><span class="nv-adm-pr-kcard__lbl">Published SKUs</span><span class="nv-adm-pr-kcard__ico pr-tone-emerald"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span></div>
            <span class="nv-adm-pr-kcard__val"><?= number_format($prPublished) ?></span>
            <span class="nv-adm-pr-kcard__sub">Live on storefronts &amp; API</span>
        </div>
        <div class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top"><span class="nv-adm-pr-kcard__lbl">eSIM &amp; telecom routes</span><span class="nv-adm-pr-kcard__ico pr-tone-cyan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg></span></div>
            <span class="nv-adm-pr-kcard__val"><?= number_format($prEsimTel) ?></span>
            <span class="nv-adm-pr-kcard__sub">Flag-based eSIM &amp; 19 telco markets</span>
        </div>
        <div class="nv-adm-pr-kcard">
            <div class="nv-adm-pr-kcard__top"><span class="nv-adm-pr-kcard__lbl">Paused / Draft / Low</span><span class="nv-adm-pr-kcard__ico pr-tone-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span></div>
            <span class="nv-adm-pr-kcard__val"><?= number_format($prAttention) ?></span>
            <span class="nv-adm-pr-kcard__sub">Hidden or requiring review</span>
        </div>
    </div>

    <section class="nv-card nv-card--flush">
        <div class="nv-chead" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <div>
                <h2>Global catalogue</h2>
                <small>Single source of truth from platform-api. eSIM plans use destination country flags; all other divisions inherit brand SVG or monogram badges.</small>
            </div>
            <a href="./?page=products&amp;action=new" class="nv-pbtn nv-pbtn--add" style="height:36px;padding:0 16px;text-decoration:none"<?= !$prCan ? ' aria-disabled="true"' : '' ?>>+ Add product</a>
        </div>
        <div class="nv-adm-pr-filters">
            <input type="search" id="pr-search" class="nv-adm-pr-in nv-adm-pr-search" placeholder="Search SKU, product, brand, destination, or network">
            <select id="pr-div-filter" class="nv-adm-pr-sel">
                <option value="All">All divisions</option>
                <?php foreach ($prDivisions as $div): ?>
                    <option value="<?= $prE($div) ?>"<?= $prPresetDiv === $div ? ' selected' : '' ?>><?= $prE($div) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="pr-mkt-filter" class="nv-adm-pr-sel">
                <option value="All">All markets</option>
                <?php foreach ($prMarkets as $mkt): ?>
                    <option value="<?= $prE($mkt) ?>"><?= $prE($mkt) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="pr-st-filter" class="nv-adm-pr-sel">
                <option value="All">All statuses</option>
                <option value="Published">Published</option>
                <option value="Paused">Paused</option>
                <option value="Low stock">Low stock</option>
                <option value="Draft">Draft</option>
            </select>
            <span class="nv-adm-pr-count" id="pr-row-count"></span>
        </div>
        <div class="nv-table-wrap">
            <table class="nv-table">
                <thead>
                    <tr>
                        <th>Product &amp; identity</th>
                        <th>Division &amp; spec</th>
                        <th>Market / Scope</th>
                        <th>Source</th>
                        <th class="is-right">Wholesale</th>
                        <th class="is-right">Retail</th>
                        <th class="is-right">Margin</th>
                        <th>Status</th>
                        <th class="is-right">Action</th>
                    </tr>
                </thead>
                <tbody id="pr-body"></tbody>
            </table>
        </div>
        <div class="nv-adm-pr-pager">
            <span id="pr-page-info">Showing 0-0 of 0</span>
            <div class="nv-adm-pr-pager__btns">
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pr-prev-btn" style="height:30px;padding:0 12px;font-size:12px">Previous</button>
                <span id="pr-page-num" class="nv-mono" style="font-size:12px;padding:0 6px">1 / 1</span>
                <button type="button" class="nv-pbtn nv-pbtn--ghost" id="pr-next-btn" style="height:30px;padding:0 12px;font-size:12px">Next</button>
            </div>
        </div>
    </section>
</div>

<script>
(() => {
    const data = <?= json_encode($prPayload, $prFlags) ?>;
    const rowsAll = Array.isArray(data.rows) ? data.rows : [];
    const brands = Array.isArray(data.brands) ? data.brands : [];
    let page = 1;
    const perPage = 15;

    const $ = (id) => document.getElementById(id);
    const esc = (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    const usd = (v) => '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: Number(v || 0) < 2 ? 3 : 2 });
    const normHex = (v, fb) => /^#[0-9a-f]{6}$/i.test(String(v || '').trim()) ? String(v).trim().toUpperCase() : fb;
    const findBrand = (bid) => brands.find((b) => String(b.id).toLowerCase() === String(bid || '').toLowerCase()) || null;
    const statusCls = (s) => s === 'Published' ? 'is-good' : (s === 'Low stock' ? 'is-bad' : 'is-warn');

    function identityHtml(r) {
        if (r.is_esim) {
            const flag = String(r.flag_svg || '');
            const scopeLbl = String(r.esim_scope || 'country').toUpperCase();
            return '<div class="nv-adm-pr-prodcell">' +
                '<span class="nv-adm-pr-flagico" title="' + esc(r.esim_destination || r.name) + ' flag">' + flag + '</span>' +
                '<div><div style="font-weight:600;color:var(--nv-ink)">' + esc(r.name) + '</div>' +
                '<div class="nv-adm-pr-sub"><span class="nv-mono">' + esc(r.sku) + '</span> &middot; ' + esc(scopeLbl) + (r.networks ? (' &middot; ' + esc(r.networks)) : '') + '</div></div></div>';
        }
        const b = findBrand(r.brand_id) || {
            name: r.brand_name || r.name, mono: r.mono || 'NV',
            colors: [r.color_primary || '#061B52', r.color_secondary || '#2B5BFF'],
            bg: r.bg || '#061B52', logo_url: r.logo_url || '',
        };
        const c1 = normHex((b.colors && b.colors[0]) || r.color_primary, '#061B52');
        const c2 = normHex((b.colors && b.colors[1]) || r.color_secondary, '#2B5BFF');
        const bg = normHex(b.bg, c1);
        const logo = String(b.logo_url || '').trim();
        const mono = esc(String(b.mono || b.name || 'NV').slice(0, 3).toUpperCase());
        const ico = (logo && /^(https?:|\.\.\/|\/|data:image\/svg\+xml;base64,)/i.test(logo))
            ? '<span class="nv-adm-pr-badge" style="background:' + esc(bg) + '"><img src="' + esc(logo) + '" alt="' + esc(b.name || mono) + '" loading="lazy"></span>'
            : '<span class="nv-adm-pr-badge" style="background:linear-gradient(135deg,' + esc(c1) + ',' + esc(c2) + ');color:#fff">' + mono + '</span>';
        return '<div class="nv-adm-pr-prodcell">' + ico +
            '<div><div style="font-weight:600;color:var(--nv-ink)">' + esc(r.name) + '</div>' +
            '<div class="nv-adm-pr-sub"><span class="nv-mono">' + esc(r.sku) + '</span> &middot; ' + esc(b.name || r.brand_id) +
            '<span class="nv-adm-pr-dots" title="' + esc(c1) + ' / ' + esc(c2) + '"><i class="nv-adm-pr-dot" style="background:' + esc(c1) + '"></i><i class="nv-adm-pr-dot" style="background:' + esc(c2) + '"></i></span></div></div></div>';
    }

    function filtered() {
        const q = String($('pr-search').value || '').trim().toLowerCase();
        const div = $('pr-div-filter').value;
        const mkt = $('pr-mkt-filter').value;
        const st = $('pr-st-filter').value;
        return rowsAll.filter((r) => {
            if (div !== 'All' && r.division !== div) return false;
            if (st !== 'All' && r.status !== st) return false;
            if (mkt !== 'All') {
                const toks = String(r.countries || '').toUpperCase().split(/\s*,\s*/);
                if (!toks.includes(mkt)) return false;
            }
            if (q) {
                const hay = [r.sku, r.name, r.brand_name, r.brand_id, r.source, r.countries, r.division, r.networks, r.esim_destination].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function render() {
        const list = filtered();
        const total = list.length;
        const pages = Math.max(1, Math.ceil(total / perPage));
        if (page > pages) page = pages;
        if (page < 1) page = 1;
        const start = (page - 1) * perPage;
        const slice = list.slice(start, start + perPage);
        $('pr-row-count').textContent = total + ' of ' + rowsAll.length + ' products';
        $('pr-page-info').textContent = total === 0 ? 'No matching products' : ('Showing ' + (start + 1) + '-' + Math.min(start + slice.length, total) + ' of ' + total);
        $('pr-page-num').textContent = page + ' / ' + pages;
        $('pr-prev-btn').disabled = page <= 1;
        $('pr-next-btn').disabled = page >= pages;

        const body = $('pr-body');
        body.innerHTML = '';
        if (!slice.length) {
            body.innerHTML = '<tr><td colspan="9" style="text-align:center;padding:30px;color:var(--nv-muted)">No global products match the selected filters.</td></tr>';
            return;
        }
        slice.forEach((r) => {
            const breach = Number(r.margin_pct || 0) < Number(r.min_margin_pct || 0);
            const tr = document.createElement('tr');
            tr.innerHTML =
                '<td>' + identityHtml(r) + '</td>' +
                '<td><span class="nv-pill ' + (r.is_esim ? 'is-good' : 'is-info') + '">' + esc(r.division) + '</span><div class="nv-adm-pr-sub">' + esc(r.spec || r.sub || '') + '</div></td>' +
                '<td><span class="nv-mono" style="font-size:12px">' + esc(r.countries || 'GLOBAL') + '</span>' + (r.is_esim ? ('<div class="nv-adm-pr-sub">' + esc(r.esim_destination || '') + '</div>') : '') + '</td>' +
                '<td>' + esc(r.source) + '</td>' +
                '<td class="is-right nv-mono">' + usd(r.cost_usd) + '</td>' +
                '<td class="is-right nv-mono">' + usd(r.retail_usd) + '</td>' +
                '<td class="is-right"><span class="' + (breach ? 'nv-adm-pr-mwarn' : 'nv-adm-pr-mok') + '">' + Number(r.margin_pct || 0).toFixed(1) + '%</span><div class="nv-adm-pr-sub">min ' + Number(r.min_margin_pct || 0).toFixed(1) + '%</div></td>' +
                '<td><span class="nv-pill ' + statusCls(r.status) + '">' + esc(r.status) + '</span></td>' +
                '<td class="is-right"><a href="./?page=products&amp;sku=' + encodeURIComponent(r.sku) + '" class="nv-pbtn nv-pbtn--ghost" style="height:30px;padding:0 13px;font-size:12px;text-decoration:none">Manage &rarr;</a></td>';
            body.appendChild(tr);
        });
    }

    ['pr-search', 'pr-div-filter', 'pr-mkt-filter', 'pr-st-filter'].forEach((id) => {
        $(id).addEventListener(id === 'pr-search' ? 'input' : 'change', () => { page = 1; render(); });
    });
    $('pr-prev-btn').addEventListener('click', () => { page--; render(); });
    $('pr-next-btn').addEventListener('click', () => { page++; render(); });
    render();
})();
</script>
