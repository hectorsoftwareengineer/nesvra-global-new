<?php
$D = $GLOBALS['NV_DATA']; $mode = $mode ?? 'all'; $division = $division ?? null; $sub = $sub ?? null;
$f = ['division' => $division]; if ($mode === 'sub') $f['sub'] = $sub;
$list = db()->products($f);
if ($mode === 'new') usort($list, fn($a, $b) => strcmp($b['created'], $a['created']));
if ($mode === 'popular') $list = array_slice($list, 0, 16);
$title = $GLOBALS['NV_PAGE']['title'];
$crumbs = $division ? [[$D['divisions'][$division]['name'], url('/' . $division)], [$title]] : [['Marketplace', url('/marketplace')], [$title]];
$tone = ['gift-cards' => 'giftcard', 'gaming' => 'gaming', 'digital-products' => 'digital'][$division] ?? '';
$brands = []; foreach ($list as $p) $brands[$p['brand_slug']] = $p['brand'];
asort($brands);
$sort = $mode === 'new' ? 'newest' : 'popular';
?>
<?= page_hero($title, $GLOBALS['NV_PAGE']['description'], $crumbs, $tone) ?>
<section class="section-sm"><div class="container" data-grid data-per="12">
  <div class="listing">
    <aside class="filter-panel is-collapsible card card-pad" aria-label="Filters">
      <div class="flex justify-between items-center mb-16"><h2 style="font-size:1.05rem;margin:0">Filters</h2><button class="link-btn small" type="button" data-grid-clear>Clear all</button></div>
      <div class="filter-group"><label class="label" for="lf-q">Name contains</label><input class="input mt-8" id="lf-q" name="q" data-f placeholder="Type to filter"></div>
      <?php if (!$division): ?><div class="filter-group"><h3 class="h4" style="font-size:.86rem">Category</h3><?php foreach (['gift-cards', 'gaming', 'digital-products'] as $dv): ?><label class="check"><input type="checkbox" name="cat" value="<?= e($dv) ?>" data-f><?= e($D['divisions'][$dv]['name']) ?></label><?php endforeach; ?></div>
      <?php elseif ($mode !== 'sub'): ?><div class="filter-group"><h3 style="font-size:.86rem">Category</h3><?php foreach ($D['divisions'][$division]['subs'] as $s => $l): ?><label class="check"><input type="checkbox" name="sub" value="<?= e($s) ?>" data-f><?= e($l) ?></label><?php endforeach; ?></div><?php endif; ?>
      <div class="filter-group"><label class="label" for="lf-c">Country or region</label><select class="select mt-8" id="lf-c" name="country" data-f><?php foreach (country_options(true) as $v => $l): ?><option value="<?= e($v) ?>"><?= e($l) ?></option><?php endforeach; ?></select>
        <label class="check mt-8"><input type="checkbox" name="avail" value="1" data-f>Only products sold in my market (<?= e(market() === 'GLOBAL' ? 'Global' : $D['countries'][market()]['name']) ?>)</label></div>
      <div class="filter-group"><h3 style="font-size:.86rem">Brand</h3><div style="max-height:200px;overflow:auto"><?php foreach ($brands as $s => $b): ?><label class="check"><input type="checkbox" name="brand" value="<?= e($s) ?>" data-f><?= e($b) ?></label><?php endforeach; ?></div></div>
      <div class="filter-group"><h3 style="font-size:.86rem">Price from (USD)</h3><div class="flex gap-8"><label class="sr-only" for="lf-min">Minimum</label><input class="input" id="lf-min" type="number" min="0" name="min" placeholder="Min" data-f><label class="sr-only" for="lf-max">Maximum</label><input class="input" id="lf-max" type="number" min="0" name="max" placeholder="Max" data-f></div></div>
    </aside>
    <div>
      <div class="listing-bar"><p class="mb-0"><strong data-grid-count><?= count($list) ?></strong> products</p>
        <div class="flex gap-8 items-center"><button class="btn btn-sm hide-desktop" type="button" data-filter-toggle><?= icon('filter-3-line') ?>Filters</button><label class="small" for="lf-s">Sort</label><select class="select" id="lf-s" name="sort" data-f style="width:auto"><option value="popular"<?= $sort === 'popular' ? ' selected' : '' ?>>Most popular</option><option value="newest"<?= $sort === 'newest' ? ' selected' : '' ?>>Newest</option><option value="price-asc">Price low to high</option><option value="price-desc">Price high to low</option><option value="name">Name A to Z</option></select></div></div>
      <div class="grid g-3" data-grid-items><?php foreach ($list as $p) echo product_card($p); ?></div>
      <div data-grid-empty hidden class="card"><?= empty_state('No products match these filters', 'Try removing a filter or choosing another country.', 'filter-off-line', '<button class="btn btn-sm" data-grid-clear type="button">Clear filters</button>') ?></div>
      <nav class="pager mt-24 justify-center" aria-label="Pagination" data-grid-pager></nav>
    </div>
  </div>
</div></section>
