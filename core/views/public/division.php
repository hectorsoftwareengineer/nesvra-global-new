<?php $D = $GLOBALS['NV_DATA']; $d = $D['divisions'][$division]; $all = db()->products(['division' => $division]); $brands = db()->brands($division);
$heroImg = ['gift-cards' => null, 'gaming' => null, 'digital-products' => null][$division]; ?>
<?= page_hero($d['name'], $d['intro'], [[$d['name']]], $d['tone'], '<div class="flex wrap gap-8 mt-16">' . implode('', array_map(fn($s, $l) => '<a class="chip" href="' . url('/' . $division . '/' . $s) . '">' . e($l) . '</a>', array_keys($d['subs']), $d['subs'])) . '</div>') ?>
<section class="section-sm section-white"><div class="container">
  <?= section_head('Featured', 'The most popular ' . strtolower($d['name']) . ' right now.', url('/' . $division . ($division === 'gift-cards' ? '/categories' : '/' . array_key_first($d['subs']))), 'See categories') ?>
  <div class="grid g-4"><?php foreach (array_slice($all, 0, 4) as $p) echo product_card($p); ?></div>
</div></section>
<section class="section-sm"><div class="container">
  <?= section_head('Popular brands', 'The brands customers buy most, with the regions where each works.', $division !== 'digital-products' ? url('/' . $division . '/brands') : '', 'All brands') ?>
  <div class="flex wrap gap-12"><?php foreach ($brands as $b): ?><a class="chip" href="<?= $division !== 'digital-products' ? url('/' . $division . '/brand/' . $b['slug']) : url('/search', ['q' => $b['name']]) ?>"><span class="ac-icon" style="width:26px;height:26px;border-radius:8px;display:grid;place-items:center;color:#fff;background:<?= grad($b['colors']) ?>"><?= icon($b['icon']) ?></span><?= e($b['name']) ?> <span class="muted">(<?= (int) $b['count'] ?>)</span></a><?php endforeach; ?></div>
</div></section>
<section class="section-sm section-white"><div class="container">
  <?= section_head('All ' . strtolower($d['name']), count($all) . ' products. Use filters on a category page for more control.', url('/marketplace/products', ['cat' => $division]), 'Filter all') ?>
  <div class="grid g-4"><?php foreach ($all as $p) echo product_card($p); ?></div>
</div></section>
<section class="section-sm"><div class="container grid g-3">
  <?php foreach ([['How delivery works', 'mail-send-line', $division === 'gift-cards' ? '/gift-cards/delivery-and-refunds' : '/help/delivery'], [$division === 'gaming' ? 'Gaming region guide' : ($division === 'gift-cards' ? 'Redeem a gift card' : 'Activate a product'), 'question-line', $division === 'gaming' ? '/guides/gaming-regions' : ($division === 'gift-cards' ? '/guides/redeem-gift-card' : '/guides/activate-digital-product')], ['Refund policy', 'refund-2-line', '/legal/refunds']] as $l): ?>
  <a class="card card-hover card-pad flex items-center gap-12" href="<?= url($l[2]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble ib-purple"><?= icon($l[1]) ?></span><strong><?= e($l[0]) ?></strong></a>
  <?php endforeach; ?>
</div></section>
<?php partial('sales-sections', ['key' => $division]); ?>
