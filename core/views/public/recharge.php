<?php
$D = $GLOBALS['NV_DATA']; $mode = $mode ?? 'airtime'; $variant = $variant ?? ''; $isData = $mode === 'data';
$base = $isData ? '/mobile-data' : '/airtime'; $label = $isData ? 'Mobile data' : 'Airtime';
$country = null; $opName = null;
if ($variant === 'country') { $cc = strtoupper($params['country'] ?? ''); if (!isset($D['countries'][$cc]) || !in_array($isData ? 'data' : 'airtime', $D['countries'][$cc]['services'], true)) not_found('We do not offer ' . strtolower($label) . ' for that country yet.'); $country = $cc;
  page_meta(['title' => $label . ' for ' . $D['countries'][$cc]['name'], 'description' => 'Send ' . strtolower($label) . ' to ' . $D['countries'][$cc]['name'] . ' (' . $D['countries'][$cc]['dial'] . ') numbers. See the network, fee and total before you pay.']); }
if ($variant === 'operator') { foreach ($D['operators'] as $cc => $ops) foreach ($ops as $o) if (slugify($o[0]) === ($params['operator'] ?? '')) { $opName = $o; $country = $cc; }
  if (!$opName) not_found('We could not find that network.');
  page_meta(['title' => $label . ' for ' . $opName[0], 'description' => ($mode === 'data' ? 'Buy ' . $opName[0] . ' data bundles for numbers in ' . $D['countries'][$country]['name'] . '. See each bundle\'s data, validity and price before you pay.' : 'Recharge ' . $opName[0] . ' numbers in ' . $D['countries'][$country]['name'] . '. We check the number and network before you pay.')]); }
$title = $GLOBALS['NV_PAGE']['title'];
$crumbs = [[$label, url($base)]]; if ($country) $crumbs[] = [$opName ? $opName[0] : $D['countries'][$country]['name']]; else $crumbs = [[$title]];
?>
<?= page_hero($title, $GLOBALS['NV_PAGE']['description'], $crumbs, 'airtime') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:40px;grid-template-columns:1.1fr .9fr">
  <div><?php partial('recharge-widget', ['mode' => $mode, 'country' => $country]); ?></div>
  <div class="grid gap-16">
    <div class="card card-pad"><h2 style="font-size:1.15rem"><?= icon('list-check-3') ?> How it works</h2><ol class="small" style="padding-left:1.2em"><li>Choose the country and type the number without the leading zero.</li><li>Check the network we suggest, or choose it yourself.</li><li><?= $isData ? 'Pick a data plan.' : 'Pick an amount or type your own.' ?></li><li>Review the fee and total, then pay.</li></ol></div>
    <div class="card card-pad" id="scheduled"><h2 style="font-size:1.15rem"><?= icon('calendar-schedule-line') ?> Scheduled recharge</h2><p class="small muted">Send the same top-up every week or month. Create a schedule from your account. Each run asks you to confirm if the price changes.</p><a class="btn btn-sm" href="<?= url('/app/scheduled-recharge') ?>">Manage schedules</a></div>
    <div class="card card-pad"><h2 style="font-size:1.15rem"><?= icon('stack-line') ?> Sending to many numbers?</h2><p class="small muted">Upload a CSV and we check every row before anything is sent.</p><a class="btn btn-sm" href="<?= url($base . '/bulk') ?>">Bulk <?= e(strtolower($label)) ?></a></div>
    <?php if ($country && !$opName): ?><div class="card card-pad"><h2 style="font-size:1.15rem">Networks in <?= e($D['countries'][$country]['name']) ?></h2><div class="flex wrap gap-8"><?php foreach ($D['operators'][$country] ?? [] as $o): ?><a class="chip" href="<?= url($base . ($isData ? '/network/' : '/operator/') . slugify($o[0])) ?>"><span class="status-dot" style="background:<?= e($o[2]) ?>"></span><?= e($o[0]) ?></a><?php endforeach; ?></div></div><?php endif; ?>
  </div>
</div></section>
<section class="section-sm section-white"><div class="container">
  <h2>Recharge by country</h2>
  <div class="flex wrap gap-8"><?php foreach ($D['countries'] as $cc => $c): if (!in_array($isData ? 'data' : 'airtime', $c['services'], true)) continue; ?><a class="chip<?= $country === $cc ? ' is-active' : '' ?>" href="<?= url($base . '/country/' . strtolower($cc)) ?>"><span class="cc"><?= e($cc) ?></span><?= e($c['name']) ?></a><?php endforeach; ?></div>
  <div class="grid g-3 mt-32">
    <?php foreach ([['Recipient details help', '/help/recharge-recipient', 'contacts-line'], ['Recharge status help', '/help/recharge-status', 'loader-4-line'], ['The complete guide to international recharge', '/blog/the-complete-guide-to-international-mobile-recharge', 'article-line']] as $l): ?><a class="card card-hover card-pad flex gap-12 items-center" href="<?= url($l[1]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble ib-emerald"><?= icon($l[2]) ?></span><strong><?= e($l[0]) ?></strong></a><?php endforeach; ?>
  </div>
</div></section>
<?php if (empty($variant)) partial('sales-sections', ['key' => $mode === 'data' ? 'mobile-data' : 'airtime']); elseif ($variant === 'international') partial('sales-sections', ['key' => 'airtime-international']); ?>
