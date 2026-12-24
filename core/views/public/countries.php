<?php $D = $GLOBALS['NV_DATA']; $byRegion = []; foreach ($D['countries'] as $c => $d) $byRegion[$d['region']][$c] = $d;
$svcLabels = ['airtime' => 'Airtime', 'data' => 'Data', 'giftcards' => 'Gift cards', 'gaming' => 'Gaming', 'digital' => 'Digital', 'esim' => 'eSIM', 'travel' => 'Travel', 'bills' => 'Bills']; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Services differ by country. See what NESVRA offers in each market, the local currency and the dialling code.', [[$t]]) ?>
<section class="section section-white"><div class="container">
  <div class="flex wrap gap-12 items-center mb-24"><div class="search-field" style="max-width:320px;flex:1"><?= icon('search-line') ?><label class="sr-only" for="cf">Filter countries</label><input id="cf" data-list-filter="#country-grid" placeholder="Filter countries"></div></div>
  <div id="country-grid">
  <?php foreach ($byRegion as $region => $list): ?>
    <h2 class="h3 mt-32" style="font-size:1.2rem"><?= e($region) ?></h2>
    <div class="grid g-3">
    <?php foreach ($list as $c => $d): ?>
      <a class="card card-hover country-card" data-filter-text="<?= e($d['name'] . ' ' . $c . ' ' . $region) ?>" href="<?= url('/marketplace/countries/' . strtolower($c)) ?>" style="color:inherit;text-decoration:none;align-items:flex-start">
        <span class="cc"><?= e($c) ?></span><div><strong><?= e($d['name']) ?></strong><div class="xs muted mb-8"><?= e($d['currency']) ?> · <?= e($d['dial']) ?></div><div class="flex wrap gap-4"><?php foreach ($d['services'] as $s): ?><span class="badge badge-neutral"><?= e($svcLabels[$s] ?? $s) ?></span><?php endforeach; ?></div></div>
      </a>
    <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  </div>
  <div data-filter-empty hidden><?= empty_state('No countries match', 'Try another name or code.', 'earth-line') ?></div>
  <?= notice('warning', '<p>Wallet and money services are not listed here because they are not live in any market. They will appear country by country once licensed.</p>', 'scales-3-line') ?>
</div></section>
