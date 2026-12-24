<?php $D = $GLOBALS['NV_DATA']; $nav = require NESVRA_APP . '/data/navigation.php'; ?>
<section class="hero" style="padding:44px 0 52px"><div class="container">
  <?= breadcrumbs([['Marketplace']]) ?>
  <h1>The NESVRA marketplace</h1><p class="lead maxw-760">Gift cards, recharge, eSIM, games, software, travel and bills. Prices are shown in <?= e(currency()) ?>. Change your market to see what is sold where you are.</p>
  <form class="hero-search" role="search" action="<?= url('/search') ?>"><?= route_field('/search') ?><div class="search-field"><?= icon('search-line') ?><label class="sr-only" for="mk-q">Search</label><input id="mk-q" name="q" data-search placeholder="<?= e(t('search.placeholder')) ?>"></div><button class="btn btn-primary btn-lg">Search</button></form>
</div></section>
<section class="section-sm section-white"><div class="container"><div class="cat-tiles"><?php foreach ($nav['quick'] as $q): ?><a class="cat-tile" href="<?= url($q[1]) ?>" data-module="<?= e($q[4]) ?>"><span class="ct-icon bg-<?= e($q[3]) ?>"><?= icon($q[2]) ?></span><?= e($q[0]) ?></a><?php endforeach; ?></div></div></section>
<section class="section"><div class="container">
  <div class="grid g-4 mb-48"><?php foreach ([['All products', '/marketplace/products', 'apps-line', 'brand'], ['Popular', '/marketplace/popular', 'fire-line', 'warm'], ['New arrivals', '/marketplace/new', 'sparkling-line', 'airtime'], ['Deals', '/deals', 'price-tag-3-line', 'giftcard']] as $l): ?><a class="kpi card card-hover kpi-color bg-<?= $l[3] ?>" href="<?= url($l[1]) ?>" style="text-decoration:none"><span class="kpi-label"><?= icon($l[2]) ?> Shop</span><span class="kpi-value"><?= e($l[0]) ?></span></a><?php endforeach; ?></div>
  <?php foreach (['gift-cards', 'gaming', 'digital-products'] as $div): $d = $D['divisions'][$div]; ?>
  <div class="mb-48" data-module="<?= e($d['module']) ?>"><?= section_head($d['name'], $d['intro'], url('/' . $div)) ?><div class="grid g-4"><?php foreach (db()->products(['division' => $div, 'limit' => 4]) as $p) echo product_card($p); ?></div></div>
  <?php endforeach; ?>
  <div data-module="esim"><?= section_head('eSIM plans', $D['divisions']['esim']['intro'], url('/esim')) ?><div class="grid g-4"><?php foreach (array_slice(db()->esimPlans(), 12, 4) as $p) echo esim_card($p); ?></div></div>
</div></section>
<?php partial('sales-sections', ['key' => 'marketplace']); ?>
