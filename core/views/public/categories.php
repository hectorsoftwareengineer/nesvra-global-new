<?php $D = $GLOBALS['NV_DATA']; $only = $division ?? null; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Every category, with the number of products available in each.', $only ? [['Gift cards', url('/gift-cards')], [$t]] : [['Marketplace', url('/marketplace')], [$t]], $only ? 'giftcard' : '') ?>
<section class="section section-white"><div class="container">
<?php foreach ($D['divisions'] as $div => $d): if ($only && $only !== $div) continue; if ($div === 'esim') continue; ?>
  <div class="mb-48" data-module="<?= e($d['module']) ?>"><h2><?= icon($d['icon']) ?> <?= e($d['name']) ?></h2><div class="grid g-4">
  <?php foreach ($d['subs'] as $s => $l): $n = count(db()->products(['division' => $div, 'sub' => $s])); ?>
    <a class="card card-hover card-pad flex items-center gap-12" href="<?= url('/' . $div . '/' . $s) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble bg-<?= e($d['tone']) ?>" style="color:#fff"><?= icon($d['icon']) ?></span><div><strong><?= e($l) ?></strong><div class="xs muted"><?= $n ?> product<?= $n === 1 ? '' : 's' ?></div></div></a>
  <?php endforeach; ?></div></div>
<?php endforeach; ?>
<?php if (!$only): ?><h2>Services</h2><div class="grid g-4"><?php foreach ([['Airtime', '/airtime', 'smartphone-line', 'airtime'], ['Mobile data', '/mobile-data', 'wifi-line', 'data'], ['eSIM', '/esim', 'sim-card-2-line', 'esim'], ['Flights', '/flights', 'plane-line', 'travel'], ['Hotels', '/hotels', 'hotel-line', 'hotel'], ['Bills', '/bills', 'bill-line', 'bills']] as $s): ?><a class="card card-hover card-pad flex items-center gap-12" href="<?= url($s[1]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble bg-<?= $s[3] ?>" style="color:#fff"><?= icon($s[2]) ?></span><strong><?= e($s[0]) ?></strong></a><?php endforeach; ?></div><?php endif; ?>
</div></section>
