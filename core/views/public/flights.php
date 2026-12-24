<?= page_hero('Flight search', 'One-way, return and multi-city searches with passengers and cabin class.', [['Travel', url('/travel')], ['Flights']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px;grid-template-columns:1.2fr .8fr">
  <div class="card card-pad-lg"><?php partial('flight-form', []); ?></div>
  <div class="grid gap-16"><?= notice('info', '<p>Fares, baggage and availability are re-checked with the airline before you pay. Nothing is booked until you confirm.</p>', 'information-line') ?>
  <div class="card card-pad"><h2 style="font-size:1.1rem">How booking works</h2><ol class="small" style="padding-left:1.2em"><li>Search and compare offers.</li><li>Choose an offer and check fare conditions.</li><li>We re-check the live price.</li><li>Enter passenger details exactly as on passports.</li><li>Pay, then receive your booking reference and e-ticket from the airline.</li></ol></div></div>
</div></section>
<?php partial('sales-sections', ['key' => 'flights']); ?>
