<?php $q = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : ''); $q = mb_substr($q, 0, 80); $res = $q !== '' ? db()->products(['q' => $q]) : [];
$esim = $q !== '' ? array_values(array_filter(db()->esimPlans(), function ($p) use ($q) { $D = $GLOBALS['NV_DATA']; $where = $p['scope'] === 'country' ? $D['countries'][$p['target']]['name'] : ($D['regions'][$p['target']]['name'] ?? 'global'); return stripos($p['name'] . ' ' . $where . ' esim', $q) !== false || stripos('esim ' . $where, $q) !== false; })) : [];
$arts = $q !== '' ? array_values(array_filter(db()->articles(), fn($a) => stripos($a['title'] . ' ' . $a['excerpt'] . ' ' . $a['category'], $q) !== false)) : [];
page_meta(['title' => $q !== '' ? 'Search results for "' . $q . '"' : 'Search']); ?>
<section class="page-hero"><div class="container">
  <?= breadcrumbs([['Search']]) ?>
  <h1><?= $q !== '' ? 'Results for "' . e($q) . '"' : 'Search NESVRA' ?></h1>
  <form class="hero-search" role="search" action="<?= url('/search') ?>" style="margin-top:12px"><?= route_field('/search') ?><div class="search-field"><?= icon('search-line') ?><label class="sr-only" for="sp-q">Search</label><input id="sp-q" name="q" value="<?= e($q) ?>" data-search placeholder="<?= e(t('search.placeholder')) ?>"></div><button class="btn btn-primary btn-lg">Search</button></form>
</div></section>
<section class="section-sm"><div class="container">
<?php if ($q === ''): ?>
  <p class="lead">Type a brand, product, country, network or question. Popular: <a href="<?= url('/search', ['q' => 'gaming']) ?>">gaming</a>, <a href="<?= url('/search', ['q' => 'Europe']) ?>">Europe eSIM</a>, <a href="<?= url('/search', ['q' => 'streaming']) ?>">streaming</a>.</p>
<?php elseif (!$res && !$esim && !$arts): ?>
  <div class="card"><?= empty_state('No results for "' . $q . '"', 'Check the spelling, try a shorter word, or browse the categories. The suggestions box also tolerates small typos.', 'search-eye-line', '<a class="btn btn-primary" href="' . url('/marketplace/categories') . '">Browse categories</a> <button class="btn" data-rihana-launch="' . e($q) . '">Ask Rihana</button>') ?></div>
<?php else: ?>
  <p class="muted"><?= count($res) + count($esim) + count($arts) ?> results</p>
  <?php if ($res): ?><h2>Products</h2><div class="grid g-4 mb-48"><?php foreach ($res as $p) echo product_card($p); ?></div><?php endif; ?>
  <?php if ($esim): ?><h2>eSIM plans</h2><div class="grid g-4 mb-48"><?php foreach ($esim as $p) echo esim_card($p); ?></div><?php endif; ?>
  <?php if ($arts): ?><h2>Articles</h2><div class="grid g-4"><?php foreach ($arts as $a) echo article_card($a); ?></div><?php endif; ?>
<?php endif; ?>
</div></section>
