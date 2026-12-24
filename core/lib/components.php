<?php
/**
 * Reusable UI components. Each returns an HTML string and escapes its own data.
 */

function product_url(array $p): string
{
    return url('/' . $p['division'] . '/' . $p['slug']);
}

function grad(array $colors): string
{
    return 'linear-gradient(135deg,' . e($colors[0]) . ' 0%,' . e($colors[1]) . ' 100%)';
}

function countries_label($countries): string
{
    if ($countries === '*') {
        return 'Global';
    }
    $n = count($countries);
    return $n <= 3 ? implode(', ', $countries) : implode(', ', array_slice($countries, 0, 3)) . ' +' . ($n - 3);
}

function available_in_market(array $p): bool
{
    $m = market();
    return $m === 'GLOBAL' || $p['countries'] === '*' || in_array($m, $p['countries'], true);
}

function product_card(array $p, bool $compact = false): string
{
    $u = product_url($p);
    $isNew = $p['created'] >= '2026-11-01';
    $avail = available_in_market($p);
    $cats = $GLOBALS['NV_DATA']['divisions'][$p['division']]['subs'][$p['sub']] ?? $p['sub'];
    $old = $p['discount'] ? '<s>' . money(min($p['denominations'])) . '</s>' : '';
    $quick = json_attr(['slug' => $p['slug'], 'name' => $p['name'] . ' ' . money(min($p['denominations'])), 'division' => $p['division'], 'type' => 'product', 'unit' => round($p['price_from'], 2), 'qty' => 1, 'meta' => ['value' => min($p['denominations'])], 'colors' => $p['colors'], 'icon' => $p['icon'], 'url' => $u, 'feeRate' => 0]);
    $data = sprintf(' data-card data-name="%s" data-price="%s" data-pop="%d" data-created="%s" data-brand="%s" data-sub="%s" data-cat="%s" data-countries="%s"',
        e($p['name']), e($p['price_from']), $p['popularity'], e($p['created']), e($p['brand_slug']), e($p['sub']), e($p['division']), e($p['countries'] === '*' ? '*' : implode(',', $p['countries'])));
    $h = '<article class="p-card"' . $data . '>';
    $h .= '<a href="' . e($u) . '" class="p-art" style="background:' . grad($p['colors']) . '" tabindex="-1" aria-hidden="true">';
    $h .= '<div class="p-art-row"><span class="p-brand">' . e($p['brand']) . '</span></div>';
    $h .= '<div class="p-art-row"><span class="flex items-center gap-8"><span class="p-chip"></span>' . ($p['discount'] ? '<span class="tag-discount">-' . (int) $p['discount'] . '%</span>' : '') . ($isNew ? '<span class="tag-new">New</span>' : '') . '</span>' . icon($p['icon'], 'p-art-icon') . '</div></a>';
    $h .= '<button type="button" class="p-fav" data-wish="' . e($p['slug']) . '" aria-pressed="false" aria-label="Add to wishlist">' . icon('heart-3-line') . '</button>';
    $h .= '<div class="p-body"><h3><a href="' . e($u) . '">' . e($p['name']) . '</a>' . ($isNew ? '<span class="sr-only"> (new)</span>' : '') . ($p['discount'] ? '<span class="sr-only"> (' . (int) $p['discount'] . ' percent off)</span>' : '') . '</h3>';
    $h .= '<div class="p-meta"><span>' . e($cats) . '</span><span aria-hidden="true">·</span><span>' . icon('global-line') . ' ' . e(countries_label($p['countries'])) . '</span></div>';
    $h .= '<span class="avail' . ($avail ? '' : ' no') . '">' . icon($avail ? 'checkbox-circle-fill' : 'close-circle-fill') . ($avail ? 'Available in your market' : 'Not sold in your market') . '</span>';
    $h .= '<div class="p-price"><span class="small muted">From</span><strong>' . money($p['price_from']) . '</strong>' . $old . '</div>';
    if (!$compact) {
        $h .= '<div class="p-actions"><a class="btn btn-sm grow" href="' . e($u) . '">Details</a><button type="button" class="btn btn-primary btn-sm grow" data-add-cart="' . $quick . '"' . ($avail ? '' : ' disabled title="Not available in your selected market"') . '>' . icon('shopping-cart-2-line') . 'Add</button></div>';
    }
    $h .= '</div></article>';
    return $h;
}

function esim_card(array $p): string
{
    $geo = $GLOBALS['NV_DATA'];
    $where = $p['scope'] === 'country' ? ($geo['countries'][$p['target']]['name'] ?? $p['target']) : ($p['scope'] === 'regional' ? ($geo['regions'][$p['target']]['name'] ?? $p['target']) . ' region' : '120+ destinations');
    $tones = ['country' => 'tone-sky', 'regional' => 'tone-lilac', 'global' => 'tone-mint'];
    $u = url('/esim/' . $p['slug']);
    $data = $p['data_gb'] ? $p['data_gb'] . ' GB' : 'Unlimited*';
    $h = '<article class="plan-card ' . $tones[$p['scope']] . '" data-card data-name="' . e($p['name']) . '" data-price="' . e($p['price']) . '" data-pop="' . (int) $p['popularity'] . '" data-created="' . e($p['created']) . '" data-sub="' . e($p['scope']) . '" data-cat="esim" data-brand="" data-countries="*">';
    $h .= '<div class="plan-top"><span class="plan-name"><span class="plan-ico">' . icon('sim-card-2-line') . '</span><a href="' . e($u) . '" style="color:var(--navy)">' . e($p['name']) . '</a></span>' . ($p['five_g'] ? '<span class="badge badge-info">5G where available</span>' : '<span class="badge badge-neutral">4G</span>') . '</div>';
    $h .= '<div class="small" style="color:var(--charcoal)">' . icon('map-pin-line') . ' ' . e($where) . '</div>';
    $h .= '<div class="flex justify-between items-end mt-16"><div><div class="plan-alloc">' . e($data) . '</div><div class="plan-val">' . (int) $p['days'] . ' days · hotspot allowed</div></div><div class="plan-price">' . money($p['price']) . '</div></div>';
    $h .= '<div class="flex gap-8 mt-16"><a class="btn btn-white btn-sm grow" href="' . e($u) . '">Details</a>';
    $h .= '<label class="chip" style="background:rgba(255,255,255,.7)"><input type="checkbox" data-compare value="' . e($p['slug']) . '" style="accent-color:var(--purple)"> Compare</label></div></article>';
    return $h;
}

function section_head(string $title, string $sub = '', string $link = '', string $linkText = '', string $eyebrow = '', string $eyeClass = ''): string
{
    $h = '<div class="sec-head"><div>';
    if ($eyebrow) $h .= '<div class="eyebrow ' . e($eyeClass) . '">' . e($eyebrow) . '</div>';
    $h .= '<h2>' . e($title) . '</h2>' . ($sub ? '<p>' . e($sub) . '</p>' : '') . '</div>';
    if ($link) $h .= '<a class="btn btn-sm" href="' . e($link) . '">' . e($linkText ?: t('act.view_all')) . icon('arrow-right-line', 'flip-rtl') . '</a>';
    return $h . '</div>';
}

function breadcrumbs(array $items): string
{
    $h = '<nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="' . url('/') . '">Home</a></li>';
    $last = count($items) - 1;
    foreach ($items as $i => $it) {
        [$label, $href] = $it + [1 => null];
        $h .= '<li>' . ($href && $i !== $last ? '<a href="' . e($href) . '">' . e($label) . '</a>' : '<span aria-current="page">' . e($label) . '</span>') . '</li>';
    }
    $h .= '</ol></nav>';
    // Structured data for breadcrumbs (qualifies on every public page with a trail)
    $list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => abs_url('/')]];
    foreach ($items as $i => $it) {
        $list[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $it[0]] + (!empty($it[1]) ? ['item' => site_origin() . $it[1]] : []);
    }
    $GLOBALS['NV_PAGE']['jsonld'][] = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
    return $h;
}

function page_hero(string $title, string $lead = '', array $crumbs = [], string $tone = '', string $extra = ''): string
{
    $h = '<section class="page-hero ' . ($tone ? 'tone-' . e($tone) : '') . '"><div class="container">';
    if ($crumbs) $h .= breadcrumbs($crumbs);
    $h .= '<h1>' . e($title) . '</h1>';
    if ($lead) $h .= '<p class="lead maxw-760">' . e($lead) . '</p>';
    return $h . $extra . '</div></section>';
}

function empty_state(string $title, string $text, string $icon = 'inbox-line', string $action = ''): string
{
    return '<div class="empty-state"><div class="icon-bubble ib-purple">' . icon($icon) . '</div><h3>' . e($title) . '</h3><p>' . e($text) . '</p>' . $action . '</div>';
}

function notice(string $type, string $html, string $icon = 'information-line'): string
{
    return '<div class="notice notice-' . e($type) . '" role="note">' . icon($icon) . '<div>' . $html . '</div></div>';
}

/** Informational note about how a service works (availability, verification, fulfilment). */
function service_notice(string $html, string $icon = 'information-line'): string
{
    return notice('info', '<p>' . $html . '</p>', $icon);
}

/** Kept for compatibility: older views called preview_notice(). Prints a neutral service note when given text. */
function preview_notice(string $what = ''): string
{
    return $what ? service_notice(e($what)) : '';
}

/** Shown at the top of a page when a live read failed during this request (http adapter only). */
function live_read_notice(): string
{
    if (!db()->live() || !db()->errors) {
        return '';
    }
    return '<div class="container mt-16">' . notice('warning', '<p><strong>' . e(tt('msg.live_unavailable', 'Some information could not be loaded right now.')) . '</strong> '
        . e(tt('msg.live_unavailable_hint', 'Lists on this page may be incomplete. Nothing has been changed; please reload in a moment.')) . '</p>', 'cloud-off-line') . '</div>';
}

function module_unavailable(string $name): string
{
    return '<div class="module-unavailable container section-sm"><div class="card card-pad-lg text-center">' . '<div class="icon-bubble ib-yellow center-x">' . icon('tools-line') . '</div><h2 class="mt-16">' . e($name) . ' is not available right now</h2><p class="muted maxw-640 center-x">This service is temporarily unavailable in your market. Your past orders and records stay available in your account.</p><a class="btn btn-primary" href="' . url('/marketplace') . '">Browse other products</a></div></div>';
}

/**
 * Operational figure. With the http adapter, figures written into views are never shown as if they were live:
 * the tile starts empty and assets/js/workspace.js fills it from workspace.metrics (key = slug of the label).
 */
function kpi(string $label, string $value, string $icon = '', string $delta = '', string $tone = '', string $sub = ''): string
{
    if (db()->live()) {
        return kpi_fact($label, '<span data-kpi="' . e(slugify($label)) . '" aria-live="polite">&ndash;</span>', $icon, '', $tone, '');
    }
    return kpi_fact($label, $value, $icon, $delta, $tone, $sub);
}

/** Inline figure (balance, count, rate) written into a view: shown as is locally, filled from workspace.metrics live. */
function fig(string $display, string $key): string
{
    return db()->live() ? '<span data-kpi="' . e($key) . '" aria-live="polite">&ndash;</span>' : $display;
}

/** Figure computed from registries in this request (counts of countries, products, currencies): always shown. */
function kpi_fact(string $label, string $value, string $icon = '', string $delta = '', string $tone = '', string $sub = ''): string
{
    $color = $tone ? ' kpi-color bg-' . e($tone) : '';
    $h = '<div class="card kpi' . $color . '"><span class="kpi-label">' . ($icon ? icon($icon) : '') . e($label) . '</span><span class="kpi-value">' . $value . '</span>';
    if ($delta) {
        $up = $delta[0] !== '-';
        $h .= '<span class="kpi-delta ' . ($up ? 'up' : 'down') . '">' . icon($up ? 'arrow-up-line' : 'arrow-down-line') . e($delta) . ' <span class="muted" style="font-weight:500">vs last period</span></span>';
    }
    if ($sub) $h .= '<span class="xs ' . ($tone ? '' : 'muted') . '">' . e($sub) . '</span>';
    return $h . '</div>';
}

function chart(array $spec, string $label, string $class = ''): string
{
    if (db()->live()) {
        // Filled from workspace.metrics (charts[key]); stays an empty state if the service does not return it.
        return '<div class="chart-box ' . e($class) . '" data-chart-key="' . e(slugify($label)) . '" data-chart-type="' . e($spec['type'] ?? 'line') . '"' . (!empty($spec['stacked']) ? ' data-chart-stacked' : '') . '><div class="chart-empty muted small">' . icon('bar-chart-2-line') . ' ' . e($label) . '</div></div>';
    }
    // Accessible summary: a text alternative listing the series totals
    $summary = [];
    foreach ($spec['datasets'] as $d) {
        $vals = array_map('floatval', $d['data']);
        $summary[] = $d['label'] . ': ' . (count($vals) ? 'from ' . round($vals[0], 2) . ' to ' . round(end($vals), 2) : 'no data');
    }
    return '<div class="chart-box ' . e($class) . '"><canvas role="img" aria-label="' . e($label . '. ' . implode('. ', $summary)) . '" data-chart="' . json_attr($spec) . '"></canvas></div>';
}

/**
 * Data table. $spec: id, columns [k,l,t], rows, filters (keys), detail (route base), idKey, per, select, preset, bulk (actions)
 */
function data_table(array $spec, string $title = '', string $actions = ''): string
{
    $id = $spec['id'] ?? 't' . substr(md5(json_encode($spec['columns'])), 0, 6);
    $spec['id'] = $id;
    $h = '<div class="card" data-table>';
    $h .= '<script type="application/json">' . json_script($spec) . '</script>';
    if ($title || $actions) $h .= '<div class="card-head"><h2>' . e($title) . '</h2><div class="flex gap-8 wrap">' . $actions . '</div></div>';
    $h .= '<div class="table-toolbar"><div class="search-field">' . icon('search-line') . '<label class="sr-only" for="ts-' . e($id) . '">Search ' . e($title ?: 'records') . '</label><input id="ts-' . e($id) . '" type="search" placeholder="' . e(t('tbl.search')) . '" data-t-search></div>';
    $h .= '<div class="flex gap-8 wrap" data-t-filters></div>';
    $h .= '<div class="flex gap-8" style="margin-left:auto"><label class="sr-only" for="tp-' . e($id) . '">Rows per page</label><select class="select" id="tp-' . e($id) . '" data-per><option>10</option><option>25</option><option>50</option></select><button type="button" class="btn btn-sm" data-export>' . icon('download-2-line') . e(t('tbl.export')) . '</button></div></div>';
    if (!empty($spec['select'])) {
        $h .= '<div class="table-toolbar" data-t-bulk hidden style="background:var(--purple-50)"><strong><span data-bulk-n>0</span> selected</strong>';
        foreach (($spec['bulk'] ?? ['Export selected']) as $b) {
            $h .= '<button type="button" class="btn btn-sm" data-confirm="' . e($b) . '" data-confirm-body="The action is applied to the selected records and written to the activity log.">' . e($b) . '</button>';
        }
        $h .= '</div>';
    }
    $h .= '<div class="table-wrap"><table class="table table-responsive-cards"><caption class="sr-only">' . e($title ?: 'Records') . '</caption><thead><tr></tr></thead><tbody>';
    for ($i = 0; $i < 4; $i++) {
        $h .= '<tr>' . str_repeat('<td><div class="skeleton" aria-hidden="true"></div></td>', min(5, count($spec['columns']))) . '</tr>';
    }
    $h .= '</tbody></table></div>';
    $h .= '<div data-t-empty hidden>' . empty_state(t('tbl.empty'), t('tbl.empty_hint'), 'search-eye-line') . '</div>';
    $h .= '<div class="table-foot"><span data-t-info aria-live="polite">' . e(t('tbl.loading')) . '</span><div class="pager" data-t-pager></div></div></div>';
    return $h;
}

function field(string $name, string $label, string $type = 'text', array $o = []): string
{
    $id = $o['id'] ?? 'f-' . $name . '-' . substr(md5($label), 0, 4);
    $req = !empty($o['required']);
    $attrs = '';
    foreach (['placeholder', 'pattern', 'minlength', 'maxlength', 'min', 'max', 'step', 'autocomplete', 'inputmode', 'data-match', 'data-msg-pattern', 'value'] as $a) {
        if (isset($o[$a])) $attrs .= ' ' . $a . '="' . e($o[$a]) . '"';
    }
    if ($req) $attrs .= ' required';
    if (!empty($o['readonly'])) $attrs .= ' readonly';
    if (!empty($o['password_rules'])) $attrs .= ' data-password="1"';
    if ($type === 'select' && (str_contains($name, 'country') || !empty($o['country_picker']))) $attrs .= ' data-country-picker';
    $cls = !empty($o['full']) ? ' full' : '';
    $h = '<div class="field' . $cls . '"><label for="' . e($id) . '">' . e($label) . ($req ? ' <span class="req" aria-hidden="true">*</span>' : '') . '</label>';
    if ($type === 'select') {
        $h .= '<select class="select" id="' . e($id) . '" name="' . e($name) . '"' . $attrs . '>';
        foreach ($o['options'] ?? [] as $v => $l) {
            $val = is_int($v) ? $l : $v;
            $h .= '<option value="' . e($val) . '"' . (($o['selected'] ?? null) === $val ? ' selected' : '') . '>' . e($l) . '</option>';
        }
        $h .= '</select>';
    } elseif ($type === 'textarea') {
        $h .= '<textarea class="textarea" id="' . e($id) . '" name="' . e($name) . '"' . $attrs . '>' . e($o['text'] ?? '') . '</textarea>';
    } elseif ($type === 'password') {
        $h .= '<div class="input-group"><input class="input" type="password" id="' . e($id) . '" name="' . e($name) . '"' . $attrs . '><button type="button" class="addon" data-toggle-password="' . e($id) . '" aria-label="Show password" aria-pressed="false" style="cursor:pointer">' . icon('eye-line') . '</button></div>';
    } else {
        $h .= '<input class="input" type="' . e($type) . '" id="' . e($id) . '" name="' . e($name) . '"' . $attrs . '>';
    }
    if (!empty($o['hint'])) $h .= '<span class="hint">' . e($o['hint']) . '</span>';
    return $h . '</div>';
}

/**
 * Country options for selects. Without a service filter every ISO country is offered (registration,
 * billing and profile addresses); with a service only markets that list that service are offered.
 */
function country_options(bool $withGlobal = false, ?string $service = null): array
{
    $out = $withGlobal ? ['' => 'All countries'] : ['' => 'Choose country'];
    if ($service) {
        foreach ($GLOBALS['NV_DATA']['countries'] as $code => $c) {
            if (in_array($service, $c['services'], true)) $out[$code] = $c['name'];
        }
        return $out;
    }
    foreach ($GLOBALS['NV_DATA']['world'] as $code => $c) {
        $out[$code] = $c['name'];
    }
    return $out;
}

/** Dialling code options (+234 Nigeria ...) for phone fields, every ISO country. */
function dial_options(): array
{
    $out = ['' => 'Code'];
    foreach ($GLOBALS['NV_DATA']['world'] as $code => $c) {
        if ($c['dial'] !== '') $out[$code] = $c['name'] . ' (' . $c['dial'] . ')';
    }
    return $out;
}

function article_card(array $a, string $base = '/blog'): string
{
    $u = url($base . '/' . $a['slug']);
    $h = '<article class="card card-hover article-card"><a class="article-thumb" href="' . e($u) . '" style="background:' . e($a['bg'] ?? 'var(--grad-brand)') . '" tabindex="-1" aria-hidden="true">' . icon($a['icon'] ?? 'article-line') . '<span class="badge">' . e($a['category']) . '</span></a>';
    $h .= '<div class="card-body"><h3><a href="' . e($u) . '">' . e($a['title']) . '</a></h3><p class="small muted mb-0">' . e($a['excerpt']) . '</p>';
    $h .= '<div class="byline"><span>' . icon('user-3-line') . ' ' . e($a['author']) . '</span><span>' . icon('calendar-line') . ' ' . e(fdate($a['date'])) . '</span>' . (!empty($a['read']) ? '<span>' . icon('time-line') . ' ' . (int) $a['read'] . ' min read</span>' : '') . '</div></div></article>';
    return $h;
}

function info_blocks(array $blocks): string
{
    // blocks: [ ['h' => heading, 'p' => [para,...], 'ul' => [...], 'ol' => [...]] ]
    $h = '';
    foreach ($blocks as $b) {
        if (!empty($b['h'])) $h .= '<h2 id="' . e(slugify($b['h'])) . '">' . e($b['h']) . '</h2>';
        foreach ($b['p'] ?? [] as $p) $h .= '<p>' . $p . '</p>';
        if (!empty($b['ul'])) $h .= '<ul>' . implode('', array_map(fn($x) => '<li>' . $x . '</li>', $b['ul'])) . '</ul>';
        if (!empty($b['ol'])) $h .= '<ol>' . implode('', array_map(fn($x) => '<li>' . $x . '</li>', $b['ol'])) . '</ol>';
        if (!empty($b['note'])) $h .= '<div class="callout">' . $b['note'] . '</div>';
    }
    return $h;
}

function faq_list(array $faqs, string $idPrefix = 'faq'): string
{
    $h = '<div class="accordion">';
    foreach ($faqs as $i => $f) {
        $id = $idPrefix . '-' . $i;
        $h .= '<div class="acc-item"><h3 style="margin:0"><button class="acc-btn" aria-expanded="false" aria-controls="' . e($id) . '">' . e($f[0]) . icon('add-line') . '</button></h3><div class="acc-panel" id="' . e($id) . '" hidden><p>' . $f[1] . '</p></div></div>';
    }
    return $h . '</div>';
}

function faq_jsonld(array $faqs): void
{
    $GLOBALS['NV_PAGE']['jsonld'][] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])]], $faqs)];
}

/** Hotel content used by the travel search pages (property data from the bundled catalogue). */
function sample_hotels(): array
{
    static $h = null;
    if ($h) return $h;
    $names = ['Harbour View Suites', 'Palm Court Hotel', 'The Meridian Residence', 'Sunrise Garden Inn', 'Skyline Business Hotel'];
    $areas = ['City centre', 'Waterfront', 'Airport district', 'Old town', 'Business district'];
    $amen = ['Free Wi-Fi', 'Breakfast available', 'Airport shuttle', 'Pool', 'Gym', '24 hour front desk', 'Family rooms', 'Air conditioning'];
    $cols = [['#20BCEB', '#7900D8'], ['#13C98B', '#20BCEB'], ['#F45191', '#FF8A3D'], ['#7900D8', '#F45191'], ['#18243A', '#13C98B']];
    $h = [];
    foreach ($GLOBALS['NV_DATA']['hotelCities'] as $ci => $city) {
        foreach ($names as $i => $n) {
            mt_srand(crc32($city . $n));
            $slug = slugify($n . ' ' . $city);
            $h[$slug] = ['slug' => $slug, 'name' => $n, 'city' => $city, 'area' => $areas[$i], 'stars' => 3 + ($i + $ci) % 3, 'rating' => round(7 + mt_rand(0, 25) / 10, 1), 'price' => 60 + mt_rand(0, 220), 'amen' => array_slice($amen, $i % 3, 5), 'c1' => $cols[$i][0], 'c2' => $cols[$i][1]];
        }
    }
    mt_srand();
    return $h;
}
