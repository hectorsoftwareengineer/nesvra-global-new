<?php $ref = preg_replace('/[^A-Z0-9]/', '', strtoupper($params['ref'] ?? '')); ?>
<?= page_hero('Flight offer ' . $ref, 'Check the fare, baggage and conditions before you continue.', [['Flights', url('/flights')], ['Offer']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px">
  <div class="card card-pad-lg" data-flight-offer="<?= e($ref) ?>">
    <h2 style="font-size:1.2rem"><?= icon('plane-line') ?> <span data-fo="route"></span></h2>
    <dl class="kv"><dt>Airline</dt><dd data-fo="airline"></dd><dt>Departure date</dt><dd data-fo="depart"></dd><dt>Departure time</dt><dd data-fo="dep"></dd><dt>Duration</dt><dd><span data-fo="dur"></span> hours</dd><dt>Stops</dt><dd data-fo="stops"></dd><dt>Baggage</dt><dd data-fo="bag"></dd><dt>Cabin</dt><dd data-fo="cabin"></dd><dt>Indicative total</dt><dd class="bold" data-fo="price"></dd></dl>
    <?= notice('info', '<p>Before payment we re-check the live price and seats with the airline. If the price changes, we show you the new price and you decide.</p>') ?>
    <a class="btn btn-primary btn-lg btn-block mt-16" href="<?= url('/flights/passengers') ?>">Continue to passenger details</a>
  </div>
  <div class="card card-pad"><h2 style="font-size:1.1rem">Fare conditions</h2><ul class="small"><li>Changes: allowed with a fee before departure.</li><li>Cancellation: depends on the fare shown on the offer.</li><li>Name changes: not allowed.</li><li>No-show: fare may be lost.</li></ul><a href="<?= url('/legal/travel') ?>">Travel booking terms</a></div>
</div></section>
