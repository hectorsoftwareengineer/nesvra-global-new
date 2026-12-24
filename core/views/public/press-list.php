<?php $press = db()->press(); $cats = array_values(array_unique(array_column($press, 'category'))); ?>
<?= page_hero('Press releases', 'Official announcements from NESVRA.', [['Newsroom', url('/newsroom')], ['Press releases']]) ?>
<section class="section-sm"><div class="container">
  <div class="flex wrap gap-8 mb-24" data-chip-group data-chip-filter="#pr-grid"><button class="chip is-active" aria-pressed="true" data-chip-toggle="">All</button><?php foreach ($cats as $c): ?><button class="chip" aria-pressed="false" data-chip-toggle="<?= e($c) ?>"><?= e($c) ?></button><?php endforeach; ?></div>
  <div class="grid g-3" id="pr-grid"><?php foreach ($press as $p): ?><div data-cat="<?= e($p['category']) ?>"><?= article_card($p, '/newsroom/press-releases') ?></div><?php endforeach; ?></div>
</div></section>
