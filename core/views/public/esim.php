<?php $D = $GLOBALS['NV_DATA']; $plans = db()->esimPlans(); ?>
<section class="hero" style="background:radial-gradient(900px 500px at 85% 0,rgba(32,188,235,.28),transparent 60%),radial-gradient(800px 500px at 0 0,rgba(121,0,216,.16),transparent 60%),#F4FAFE"><div class="container hero-grid">
  <div><?= breadcrumbs([['eSIM']]) ?><span class="pill-label"><span class="dot"><?= icon('sim-card-2-line') ?></span>Travel data without roaming surprises</span>
    <h1>Land connected with a travel eSIM</h1><p class="lead">Choose a plan for your destination, install it before you fly and switch it on when you arrive. No plastic SIM, no shop visit.</p>
    <form class="hero-search" action="<?= url('/esim/countries') ?>"><?= route_field('/esim/countries') ?><div class="search-field"><?= icon('map-pin-line') ?><label class="sr-only" for="es-q">Where are you going?</label><input id="es-q" type="search" data-search placeholder="Where are you going? Try France or Europe"></div><button class="btn btn-primary btn-lg">Find plans</button></form>
    <div class="flex wrap gap-8 mt-16"><a class="chip" href="<?= url('/esim/countries') ?>">Country plans</a><a class="chip" href="<?= url('/esim/regions') ?>">Regional plans</a><a class="chip" href="<?= url('/esim/global') ?>">Global plans</a><a class="chip" href="<?= url('/esim/compatibility') ?>"><?= icon('smartphone-line') ?>Is my phone compatible?</a></div></div>
  <div class="hero-art" style="min-height:400px"><div class="media-frame" style="max-width:480px;margin-left:auto"><img src="<?= e(asset('img/media/in-flight.webp')) ?>" alt="A traveller relaxing on a plane with a tablet" fetchpriority="high"></div><div class="float-card fc-3" style="top:20px;right:auto;left:0"><small>Europe 10 GB</small><strong>Installed, ready to use</strong></div></div>
</div></section>
<section class="section-sm section-white"><div class="container">
  <?= section_head('Popular destinations', 'Country plans for single-country trips.', url('/esim/countries')) ?>
  <div class="grid g-4"><?php foreach (array_slice(db()->esimPlans(['scope' => 'country']), 0, 8) as $p) echo esim_card($p); ?></div>
</div></section>
<section class="section-sm"><div class="container">
  <?= section_head('Regional plans', 'One plan for a multi-country trip.', url('/esim/regions')) ?>
  <div class="grid g-3"><?php foreach ($D['regions'] as $slug => $r): ?><a class="card card-hover card-pad" href="<?= url('/esim/region/' . $slug) ?>" style="color:inherit;text-decoration:none"><div class="flex justify-between items-center"><h3 class="mb-0"><?= e($r['name']) ?></h3><span class="badge badge-info"><?= (int) $r['countries'] ?> countries</span></div><p class="small muted mt-8 mb-0"><?= e($r['blurb']) ?></p></a><?php endforeach; ?></div>
  <div class="mt-32"><?= section_head('Global plans', 'For trips across continents.', url('/esim/global')) ?><div class="grid g-4"><?php foreach (db()->esimPlans(['scope' => 'global']) as $p) echo esim_card($p); ?></div></div>
  <div class="compare-bar" data-compare-bar hidden style="position:sticky;bottom:16px;margin-top:16px;z-index:20"><div class="card card-pad flex items-center justify-between" style="box-shadow:var(--sh-lg)"><span><strong data-compare-n>0</strong> plans selected</span><a class="btn btn-primary btn-sm" href="<?= url('/compare') ?>">Compare plans</a></div></div>
</div></section>
<section class="section-sm section-white"><div class="container"><div class="steps-row">
  <?php foreach ([['smartphone-line', 'Check your phone', 'Make sure it supports eSIM and is unlocked.', '/esim/compatibility'], ['shopping-cart-2-line', 'Choose a plan', 'Compare data, validity and coverage.', '/compare'], ['qr-code-line', 'Install the eSIM', 'Scan the QR code on Wi-Fi before you travel.', '/esim/installation'], ['signal-tower-line', 'Switch it on', 'Turn on data roaming for the eSIM when you land.', '/esim/activation']] as $s): ?>
  <a class="card step-card" href="<?= url($s[3]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble ib-cyan"><?= icon($s[0]) ?></span><h3 class="mt-16"><?= e($s[1]) ?></h3><p class="muted mb-0"><?= e($s[2]) ?></p></a>
  <?php endforeach; ?>
</div></div></section>
<?php partial('sales-sections', ['key' => 'esim']); ?>
