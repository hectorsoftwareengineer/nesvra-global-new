<?= page_hero('Review your flight booking', 'Check everything before payment. Nothing is booked until you confirm and pay.', [['Flights', url('/flights')], ['Review']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px">
  <div class="card card-pad-lg"><h2 style="font-size:1.2rem">Flight</h2><div data-flight-summary></div></div>
  <form class="card card-pad-lg" data-validate data-travel-confirm="flights"><h2 style="font-size:1.2rem">Before you pay</h2>
    <?= notice('info', '<p>When you continue we re-check the fare with the airline, take payment through our secure travel checkout and issue your e-ticket only after the airline confirms.</p>', 'information-line') ?><div data-fail-panel hidden class="mt-16"></div>
    <div class="field mt-16"><label class="check" for="ft"><input type="checkbox" id="ft" required>I have checked passenger names and accept the fare conditions and <a href="<?= url('/legal/travel') ?>">travel terms</a>.</label></div>
    <button class="btn btn-primary btn-lg btn-block mt-16" type="submit">Continue to payment</button></form>
</div></section>
