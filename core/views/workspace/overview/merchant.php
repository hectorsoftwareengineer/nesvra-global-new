<?php $orders = array_slice(db()->dataset('merchant_orders')['rows'], 0, 6); $b = $ws['base']; ?>
<div class="grid g-4 mb-24">
  <?= kpi('Gross sales (30 days)', money(48210), 'funds-line', '+6.4%', 'esim') ?>
  <?= kpi('Available balance', money(12480.75), 'wallet-3-line', '', '', money(2310) . ' pending settlement') ?>
  <?= kpi('Orders (30 days)', '3,184', 'shopping-bag-3-line', '+3.1%') ?>
  <?= kpi('Fulfilment success', '98.7%', 'checkbox-circle-line', '', '', '41 pending, 0 unknown') ?>
</div>
<div class="grid" style="grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:24px">
  <div class="card"><div class="card-head"><h2>Sales and margin</h2></div><div class="card-body"><?= chart(['type' => 'line', 'labels' => ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'], 'money' => true, 'datasets' => [['label' => 'Sales', 'data' => [31200, 35800, 38900, 41200, 45100, 48210]], ['label' => 'Margin', 'data' => [2100, 2480, 2610, 2890, 3150, 3420], 'color' => '#13C98B']]], 'Sales and margin by month') ?></div></div>
  <div class="grid gap-16">
    <div class="card card-pad"><h2 style="font-size:1.05rem">Integration</h2><div class="list-row"><?= icon('apps-line') ?><span class="grow small"><?= fig('3', 'applications') ?> applications</span><?= badge('Active') ?></div><div class="list-row"><?= icon('webhook-line') ?><span class="grow small">Webhook success <?= db()->live() ? '<span data-kpi="webhook-success">&ndash;</span>' : '99.2%' ?></span><?= badge('Healthy') ?></div><div class="list-row"><?= icon('key-2-line') ?><span class="grow small">Key rotation due in 21 days</span><a class="small" href="<?= url($b . '/developers/keys') ?>">Rotate</a></div></div>
    <div class="card card-pad"><h2 style="font-size:1.05rem">Next settlement</h2><div style="font-family:var(--font-head);font-size:1.6rem;font-weight:800"><?= fig(money(2310), 'pending-settlement') ?></div><div class="xs muted">Scheduled for tomorrow</div><a class="btn btn-sm mt-16" href="<?= url($b . '/settlements') ?>">Settlements</a></div>
  </div>
</div>
<div class="card mt-24"><div class="card-head"><h2>Recent orders</h2><a class="btn btn-sm" href="<?= url($b . '/orders') ?>">All orders</a></div><div class="table-wrap"><table class="table table-responsive-cards"><thead><tr><th>Order</th><th>Product</th><th>Channel</th><th class="t-num">Qty</th><th class="t-num">Value</th><th>Status</th></tr></thead><tbody><?php foreach ($orders as $o): ?><tr><td data-label="Order" class="t-mono"><a href="<?= url($b . '/orders/' . $o['id']) ?>"><?= e($o['id']) ?></a></td><td data-label="Product"><?= e($o['product']) ?></td><td data-label="Channel"><?= e($o['channel']) ?></td><td data-label="Qty" class="t-num"><?= (int) $o['qty'] ?></td><td data-label="Value" class="t-num"><?= money($o['value']) ?></td><td data-label="Status"><?= badge($o['status']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.6fr"]{grid-template-columns:1fr!important}}</style>
