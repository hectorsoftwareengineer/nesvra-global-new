<?php $b = $ws['base']; ?>
<div class="grid g-4 mb-24"><?= kpi('Clicks (30 days)', '12,940', 'cursor-line', '+14%', 'giftcard') ?><?= kpi('Conversions', '418', 'shopping-bag-3-line', '+9%') ?><?= kpi('Commission earned', money(1284.20), 'percent-line') ?><?= kpi('Tenant status', 'Pending', 'layout-masonry-line', '', '', 'Domain not verified') ?></div>
<div class="grid" style="grid-template-columns:minmax(0,1.5fr) minmax(0,1fr);gap:24px">
  <div class="card"><div class="card-head"><h2>Conversions by week</h2></div><div class="card-body"><?= chart(['type' => 'bar', 'labels' => ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'], 'datasets' => [['label' => 'Conversions', 'data' => [52, 61, 70, 66, 81, 88]]]], 'Conversions by week') ?></div></div>
  <div class="card card-pad"><h2 style="font-size:1.05rem">White-label setup</h2><ul class="timeline mt-16"><li class="is-done">Agreement signed</li><li class="is-done">Branding uploaded</li><li class="is-current">Domain verification<time>Add the DNS record</time></li><li>Go live</li></ul><a class="btn btn-sm" href="<?= url($b . '/domain') ?>">Verify domain</a></div>
</div>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.5fr"]{grid-template-columns:1fr!important}}</style>
