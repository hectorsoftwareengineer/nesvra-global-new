<?php $D = $GLOBALS['NV_DATA']; $scope = $scope ?? 'country'; $target = null; $title = $GLOBALS['NV_PAGE']['title'];
if (isset($params['country'])) { $target = strtoupper($params['country']); if (!isset($D['countries'][$target])) not_found(); page_meta(['title' => 'eSIM for ' . $D['countries'][$target]['name'], 'description' => 'eSIM data plans that work in ' . $D['countries'][$target]['name'] . ', including regional and global plans.']); }
if (isset($params['region'])) { $target = $params['region']; if (!isset($D['regions'][$target])) not_found(); page_meta(['title' => $D['regions'][$target]['name'] . ' eSIM plans', 'description' => $D['regions'][$target]['blurb']]); }
$plans = $target ? db()->esimPlans(['target' => $target]) : db()->esimPlans(['scope' => $scope]);
$extra = [];
if (isset($params['country'])) { $reg = ['Europe' => 'europe', 'Africa' => 'africa', 'Asia Pacific' => 'asia', 'Middle East & North Africa' => 'middle-east', 'Latin America' => 'latin-america', 'North America' => 'north-america'][$D['countries'][$target]['region']] ?? null; $extra = array_merge($reg ? db()->esimPlans(['target' => $reg]) : [], db()->esimPlans(['scope' => 'global'])); }
$title = $GLOBALS['NV_PAGE']['title'];
?>
<?= page_hero($title, $GLOBALS['NV_PAGE']['description'], [['eSIM', url('/esim')], [$title]], 'esim') ?>
<section class="section-sm"><div class="container" data-grid data-per="12">
  <div class="listing-bar"><p class="mb-0"><strong data-grid-count><?= count($plans) ?></strong> plans</p><div class="flex gap-8 items-center"><label class="small" for="es-s">Sort</label><select class="select" id="es-s" name="sort" data-f style="width:auto"><option value="popular">Most popular</option><option value="price-asc">Price low to high</option><option value="price-desc">Price high to low</option><option value="name">Name</option></select></div></div>
  <?php if ($scope === 'country' && !$target): ?><div class="flex wrap gap-8 mb-24"><?php foreach ($D['countries'] as $cc => $c): if (!in_array('esim', $c['services'], true)) continue; ?><a class="chip" href="<?= url('/esim/country/' . strtolower($cc)) ?>"><span class="cc"><?= e($cc) ?></span><?= e($c['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
  <?php if ($scope === 'regional' && !$target): ?><div class="flex wrap gap-8 mb-24"><?php foreach ($D['regions'] as $s => $r): ?><a class="chip" href="<?= url('/esim/region/' . $s) ?>"><?= e($r['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
  <div class="grid g-4" data-grid-items><?php foreach ($plans as $p) echo esim_card($p); ?></div>
  <div data-grid-empty hidden><?= empty_state('No plans yet', 'There is no single-country plan for this destination yet. A regional or global plan below covers it.', 'sim-card-2-line') ?></div>
  <nav class="pager mt-24 justify-center" aria-label="Pagination" data-grid-pager></nav>
  <?php if ($extra): ?><h2 class="mt-48">Regional and global plans that also cover <?= e($D['countries'][$target]['name']) ?></h2><div class="grid g-4"><?php foreach ($extra as $p) echo esim_card($p); ?></div><?php endif; ?>
  <div class="compare-bar" data-compare-bar hidden style="position:sticky;bottom:16px;margin-top:16px;z-index:20"><div class="card card-pad flex items-center justify-between" style="box-shadow:var(--sh-lg)"><span><strong data-compare-n>0</strong> plans selected</span><a class="btn btn-primary btn-sm" href="<?= url('/compare') ?>">Compare plans</a></div></div>
</div></section>
<?php if (empty($params)) partial('sales-sections', ['key' => ['country' => 'esim-country', 'regional' => 'esim-regional', 'global' => 'esim-global'][$scope] ?? 'esim', 'withCta' => true]); ?>
