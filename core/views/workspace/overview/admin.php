<?php $b = $ws['base']; $inc = array_slice(db()->dataset('incidents')['rows'], 0, 4); ?>
<div class="grid g-4 mb-16">
  <?= kpi('Gross transaction value', money(1284520), 'funds-line', '+11.2%', 'navy') ?>
  <?= kpi('Revenue', money(68240), 'money-dollar-circle-line', '+9.8%') ?>
  <?= kpi('Realised profit', money(31480), 'line-chart-line', '+7.1%') ?>
  <?= kpi('Wallet liabilities', money(412300), 'safe-2-line', '', '', 'Across all wallet currencies') ?>
</div>
<div class="grid g-4 mb-24">
  <?= kpi('Successful fulfilment', '98.4%', 'checkbox-circle-line') ?>
  <?= kpi('Pending orders', '126', 'loader-4-line') ?>
  <?= kpi('Unknown outcomes', '7', 'question-line', '', '', 'Status checks queued') ?>
  <?= kpi('Refunds and reversals', money(2140), 'refund-2-line', '-3%') ?>
</div>
<div class="flex wrap gap-8 mb-16 items-center"><label class="small bold" for="ad-range">Date range</label><select class="select" id="ad-range" style="width:auto"><option>Last 30 days</option><option>Last 7 days</option><option>This quarter</option><option>Year to date</option></select><button class="btn btn-sm" data-export-report="admin-overview"><?= icon('download-2-line') ?>Export report</button></div>
<div class="grid" style="grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:24px">
  <div class="card"><div class="card-head"><h2>GTV and revenue</h2></div><div class="card-body"><?= chart(['type' => 'line', 'labels' => ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'], 'money' => true, 'datasets' => [['label' => 'GTV', 'data' => [812000, 905000, 968000, 1041000, 1155000, 1284520]], ['label' => 'Revenue', 'data' => [42100, 46800, 50200, 55400, 61900, 68240], 'color' => '#13C98B']]], 'Gross transaction value and revenue by month') ?></div></div>
  <div class="card card-pad"><h2 style="font-size:1.05rem">Revenue by division</h2><?= chart(['type' => 'doughnut', 'labels' => ['Gift cards', 'Airtime and data', 'eSIM', 'Gaming', 'Digital', 'Bills'], 'datasets' => [['label' => 'Share', 'data' => [34, 28, 12, 11, 9, 6]]]], 'Revenue share by division', 'sm') ?></div>
</div>
<div class="grid g-3 mt-24">
  <div class="card card-pad"><h2 style="font-size:1.05rem">Provider health</h2><?php foreach ([['Recharge routes', 'Credentials required'], ['Gift card routes', 'Credentials required'], ['eSIM routes', 'Credentials required'], ['Payment gateways', 'Credentials required']] as $p): ?><div class="list-row"><span class="status-dot sd-off"></span><span class="grow small"><?= e($p[0]) ?></span><?= badge($p[1]) ?></div><?php endforeach; ?><a class="btn btn-sm mt-8" href="<?= url($b . '/providers') ?>">Providers</a></div>
  <div class="card card-pad"><h2 style="font-size:1.05rem">Top countries</h2><?php if (db()->live()): ?><p class="small muted" data-kpi="top-countries">&ndash;</p><?php endif; ?><?php foreach (db()->live() ? [] : [['NG', 31], ['GH', 14], ['KE', 12], ['GB', 10], ['US', 9]] as $c): ?><div class="mb-8"><div class="flex justify-between small"><span><span class="cc"><?= $c[0] ?></span> <?= e($GLOBALS['NV_DATA']['countries'][$c[0]]['name']) ?></span><span><?= $c[1] ?>%</span></div><div class="progress mt-8"><span style="width:<?= $c[1] * 3 ?>%"></span></div></div><?php endforeach; ?></div>
  <div class="card card-pad"><h2 style="font-size:1.05rem">Incidents</h2><?php foreach ($inc as $i): ?><a class="list-row" href="<?= url($b . '/provider-incidents/' . $i['id']) ?>" style="color:inherit;text-decoration:none"><span class="grow small"><?= e($i['title']) ?></span><?= badge($i['status']) ?></a><?php endforeach; ?></div>
</div>
<div class="quick-actions mt-24"><?php foreach ([['modules', 'Modules', 'toggle-line'], ['kyc', 'KYC queue', 'shield-check-line'], ['refunds', 'Refunds', 'refund-2-line'], ['inventory', 'Inventory', 'archive-line'], ['rihana', 'Rihana', 'robot-2-line'], ['audit', 'Audit log', 'file-search-line']] as $q): ?><a class="qa" href="<?= url($b . '/' . $q[0]) ?>"><span class="icon-bubble ib-navy"><?= icon($q[2]) ?></span><?= e($q[1]) ?></a><?php endforeach; ?></div>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.6fr"]{grid-template-columns:1fr!important}}</style>
