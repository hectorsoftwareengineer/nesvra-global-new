<?php $D = $GLOBALS['NV_DATA']; $d = $D['divisions'][$division]; $list = db()->products(['division' => $division, 'brand' => $params['brand'] ?? '']);
if (!$list) not_found('We could not find that brand.'); $b = $list[0];
page_meta(['title' => $b['brand'] . ' ' . strtolower($d['name']), 'description' => 'Buy ' . $b['brand'] . ' ' . strtolower($d['name']) . ' on NESVRA, delivered digitally with clear redemption steps.']); ?>
<section class="page-hero tone-<?= e($d['tone']) ?>"><div class="container"><?= breadcrumbs([[$d['name'], url('/' . $division)], ['Brands', url('/' . $division . '/brands')], [$b['brand']]]) ?>
  <div class="flex items-center gap-16"><span class="icon-bubble" style="width:72px;height:72px;font-size:2rem;color:#fff;background:<?= grad($b['colors']) ?>"><?= icon($b['icon']) ?></span><div><h1 class="mb-0"><?= e($b['brand']) ?></h1><p class="lead mb-0"><?= count($list) ?> product<?= count($list) > 1 ? 's' : '' ?></p></div></div></div></section>
<section class="section-sm"><div class="container"><div class="grid g-4"><?php foreach ($list as $p) echo product_card($p); ?></div></div></section>
<?php $guide = $division === 'gaming' ? ['/guides/gaming-regions', 'Match the game region'] : ['/guides/redeem-gift-card', 'How to redeem a gift card']; ?>
<section class="section-sm"><div class="container"><div class="grid g-3">
  <div class="card card-pad"><span class="icon-bubble"><?= icon('global-line') ?></span><h3 class="h4 mt-12">1. Check the region</h3><p class="mb-0">Each <?= e($b['brand']) ?> product shows the country or region it works in. Choose the one that matches the account you will redeem it on.</p></div>
  <div class="card card-pad"><span class="icon-bubble"><?= icon('secure-payment-line') ?></span><h3 class="h4 mt-12">2. Pay securely</h3><p class="mb-0">The exact amount in your payment currency is shown before you confirm. The code is issued only after the payment provider confirms your payment.</p></div>
  <div class="card card-pad"><span class="icon-bubble"><?= icon('key-2-line') ?></span><h3 class="h4 mt-12">3. Reveal and redeem</h3><p class="mb-0">Your code is kept in your account and emailed to you. Reveal it when you are ready and redeem it on the official <?= e($b['brand']) ?> website or app.</p></div>
</div>
<p class="mt-16 text-muted"><?= icon('information-line') ?> <a href="<?= e(url($guide[0])) ?>"><?= e($guide[1]) ?></a> &middot; <a href="<?= e(url('/help/delivery')) ?>">Where to find your codes</a> &middot; <a href="<?= e(url('/legal/refunds')) ?>">Refund policy</a>. <?= e($b['brand']) ?> is a trademark of its owner; brand names are shown to identify the products sold.</p>
</div></section>
