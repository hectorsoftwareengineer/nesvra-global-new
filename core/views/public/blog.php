<?php $all = db()->articles(); $cats = array_values(array_unique(array_column($all, 'category'))); $cat = null;
if (isset($params['cat'])) { foreach ($cats as $c) if (slugify($c) === $params['cat']) $cat = $c; if (!$cat) not_found(); page_meta(['title' => $cat . ' articles', 'description' => 'NESVRA blog articles about ' . strtolower($cat) . '.']); }
$list = $cat ? array_filter($all, fn($a) => $a['category'] === $cat) : $all; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Practical guides to buying, sending and using digital products, written in plain language.', $cat ? [['Blog', url('/blog')], [$cat]] : [['Blog']]) ?>
<section class="section-sm"><div class="container">
  <div class="flex wrap gap-8 mb-24"><a class="chip<?= !$cat ? ' is-active' : '' ?>" href="<?= url('/blog') ?>">All</a><?php foreach ($cats as $c): ?><a class="chip<?= $cat === $c ? ' is-active' : '' ?>" href="<?= url('/blog/category/' . slugify($c)) ?>"><?= e($c) ?></a><?php endforeach; ?></div>
  <div class="grid g-3"><?php foreach ($list as $a) echo article_card($a); ?></div>
</div></section>
