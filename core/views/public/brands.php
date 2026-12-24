<?php $D = $GLOBALS['NV_DATA']; $d = $D['divisions'][$division]; $brands = db()->brands($division); $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'All ' . strtolower($d['name']) . ' brands on NESVRA, with where each can be used and how it is delivered.', [[$d['name'], url('/' . $division)], ['Brands']], $d['tone']) ?>
<section class="section-sm section-white"><div class="container">
  <div class="search-field mb-24" style="max-width:340px"><?= icon('search-line') ?><label class="sr-only" for="bf">Filter brands</label><input id="bf" data-list-filter="#brand-grid" placeholder="Filter brands"></div>
  <div class="grid g-4" id="brand-grid"><?php foreach ($brands as $b): ?>
    <a class="card card-hover" data-filter-text="<?= e($b['name']) ?>" href="<?= url('/' . $division . '/brand/' . $b['slug']) ?>" style="overflow:hidden;color:inherit;text-decoration:none"><div class="p-art" style="background:<?= grad($b['colors']) ?>;aspect-ratio:2/1"><span class="p-brand"><?= e($b['name']) ?></span><?= icon($b['icon'], 'p-art-icon') ?></div><div class="card-body"><strong><?= e($b['name']) ?></strong><div class="xs muted"><?= (int) $b['count'] ?> product<?= $b['count'] > 1 ? 's' : '' ?></div></div></a>
  <?php endforeach; ?></div>
  <div data-filter-empty hidden><?= empty_state('No brands match', 'Try another name.') ?></div>
</div></section>
