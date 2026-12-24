<?php $deals = array_values(array_filter(db()->products(), fn($p) => $p['discount'] > 0)); $coupons = db()->dataset('coupons'); ?>
<?= page_hero('Deals and offers', 'Current promotions and discounted products. Each offer shows its dates and terms.', [['Deals']], 'giftcard') ?>
<section class="section section-white"><div class="container">
  <h2>Promo codes</h2>
  <div class="grid g-3 mb-48"><?php foreach (array_slice($coupons['rows'], 0, 6) as $c): ?><div class="card card-pad"><div class="flex justify-between items-center"><span class="mono bold" style="font-size:1.1rem"><?= e($c['code']) ?></span><?= badge($c['status']) ?></div><p class="small muted mt-8 mb-8"><?= e($c['type']) ?> · <?= e($c['value']) ?> · ends <?= e(fdate($c['ends'])) ?></p><button class="btn btn-sm" data-copy="<?= e($c['code']) ?>"><?= icon('file-copy-line') ?>Copy code</button></div><?php endforeach; ?></div>
  <p class="small"><a href="<?= url('/promotions/terms') ?>">Promotion terms</a>. Enter codes in your cart; each code shows its end date.</p>
  <h2 class="mt-32">Discounted products</h2>
  <div class="grid g-4"><?php foreach ($deals as $p) echo product_card($p); ?></div>
</div></section>
