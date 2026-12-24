<?php $all = db()->knowledge(); $cats = array_values(array_unique(array_column($all, 'category'))); $cat = null;
if (isset($params['cat'])) { foreach ($cats as $c) if (slugify($c) === $params['cat']) $cat = $c; if (!$cat) not_found(); page_meta(['title' => $cat, 'description' => $cat . ' in the NESVRA Knowledge Centre.']); }
$list = $cat ? array_filter($all, fn($a) => $a['category'] === $cat) : $all; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Step-by-step guides for gift cards, recharge, eSIM, gaming, software, payments and business accounts.', $cat ? [['Knowledge Centre', url('/knowledge')], [$cat]] : [['Knowledge Centre']], 'digital') ?>
<section class="section-sm"><div class="container">
  <div class="flex wrap gap-8 mb-24"><a class="chip<?= !$cat ? ' is-active' : '' ?>" href="<?= url('/knowledge') ?>">All</a><?php foreach ($cats as $c): ?><a class="chip<?= $cat === $c ? ' is-active' : '' ?>" href="<?= url('/knowledge/category/' . slugify($c)) ?>"><?= e($c) ?></a><?php endforeach; ?></div>
  <div class="grid g-3"><?php foreach ($list as $a) echo article_card($a, '/knowledge'); ?></div>
  <div class="grid g-3 mt-32"><a class="card card-hover card-pad" href="<?= url('/guides') ?>" style="color:inherit;text-decoration:none"><strong>Product guides</strong></a><a class="card card-hover card-pad" href="<?= url('/guides/countries') ?>" style="color:inherit;text-decoration:none"><strong>Country guides</strong></a><a class="card card-hover card-pad" href="<?= url('/developers/api') ?>" style="color:inherit;text-decoration:none"><strong>Developer documentation</strong></a></div>
</div></section>
