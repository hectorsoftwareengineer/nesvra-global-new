<?php
/** HTML/CSS mockups of NESVRA workspaces, matching the real workspace layout (decorative). */
$kind = $kind ?? 'customer';
$cfg = [
  'customer' => ['My NESVRA', 'user-smile-line', 'bg-brand', ['Overview', 'Orders', 'eSIMs', 'Wallet', 'Security'], [['Orders this month', '12'], ['Active eSIMs', '2'], ['Reward points', '1,240']], 'Spending by month'],
  'merchant' => ['Merchant', 'store-2-line', 'bg-esim', ['Dashboard', 'Orders', 'API keys', 'Payouts', 'Settlements'], [['Gross sales', '$48,210'], ['Orders', '3,904'], ['Margin', '6.8%']], 'Sales and margin'],
  'agent' => ['Agent', 'user-star-line', 'bg-airtime', ['Overview', 'Quick sell', 'Float', 'Commission', 'Branches'], [['Sales today', '$1,284'], ['Float', '$3,420'], ['Commission', '$96.40']], 'Sales by product'],
  'corporate' => ['Corporate', 'building-2-line', 'bg-wallet', ['Overview', 'Approvals', 'Bulk orders', 'Budgets', 'Reports'], [['Spend this quarter', '$22,960'], ['Awaiting approval', '4'], ['Recipients', '418']], 'Spend by department'],
  'admin' => ['Administration', 'command-line', 'bg-navy', ['Executive', 'Users', 'Catalogue', 'Finance', 'Modules'], [['GTV', '$1.28M'], ['Fulfilment', '98.1%'], ['Open cases', '17']], 'GTV and revenue'],
  'developer' => ['Developer', 'code-s-slash-line', 'bg-digital', ['Overview', 'Apps', 'Keys', 'Webhooks', 'Logs'], [['Requests today', '4,812'], ['Error rate', '0.8%'], ['p95 latency', '310 ms']], 'Requests per day'],
][$kind] ?? null;
if (!$cfg) return;
$bars = $kind === 'admin' ? [38, 46, 52, 49, 61, 70, 78] : [42, 55, 48, 66, 60, 74, 82];
?>
<div class="mk-dash" aria-hidden="true">
  <div class="mk-dash-bar"><span></span><span></span><span></span><em>NESVRA · /<?= e(['customer' => 'app', 'merchant' => 'merchant', 'agent' => 'agent', 'corporate' => 'corporate', 'admin' => 'admin', 'developer' => 'developer'][$kind]) ?></em></div>
  <div class="mk-dash-body">
    <div class="mk-side"><div class="mk-env <?= e($cfg[2]) ?>"><?= icon($cfg[1]) ?><b><?= e($cfg[0]) ?></b></div><?php foreach ($cfg[3] as $i => $l): ?><div class="mk-nav<?= $i === 0 ? ' on' : '' ?>"><?= e($l) ?></div><?php endforeach; ?></div>
    <div class="mk-main">
      <div class="mk-top"><span class="mk-search"><?= icon('search-line') ?> Search</span><span class="mk-avatar">NV</span></div>
      <div class="mk-kpis"><?php foreach ($cfg[4] as $k): ?><div><small><?= e($k[0]) ?></small><b><?= e($k[1]) ?></b></div><?php endforeach; ?></div>
      <div class="mk-chart"><small><?= e($cfg[5]) ?></small><div class="mk-bars"><?php foreach ($bars as $b): ?><span style="height:<?= (int) $b ?>%"></span><?php endforeach; ?></div></div>
      <div class="mk-table"><?php foreach ([['NV-7Q2K9A', 'Completed'], ['NV-3M8P1C', 'Pending'], ['NV-9X4T6B', 'Completed']] as $r): ?><div><span class="mono"><?= e($r[0]) ?></span><span class="mk-st <?= $r[1] === 'Completed' ? 'ok' : 'wait' ?>"><?= e($r[1]) ?></span></div><?php endforeach; ?></div>
    </div>
  </div>
</div>
