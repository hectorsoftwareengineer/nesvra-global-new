<?php $ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper($params['ref'] ?? '')); $isF = $kind === 'flight'; ?>
<?= page_hero(($isF ? 'Flight' : 'Hotel') . ' booking ' . $ref, 'The status of your booking request.', [['Travel', url('/travel')], ['Booking status']], 'travel') ?>
<section class="section-sm"><div class="container-narrow">
  <div class="card card-pad-lg text-center" data-travel-status="<?= e($ref) ?>"><div class="icon-bubble ib-yellow center-x" style="width:72px;height:72px;font-size:2rem"><?= icon('time-line') ?></div><h2 class="mt-16">Awaiting confirmation</h2>
  <p class="muted">Reference <strong class="mono"><?= e($ref) ?></strong>. A booking is confirmed only when the <?= $isF ? 'airline' : 'property' ?> returns its own reference and we issue your <?= $isF ? 'e-ticket' : 'voucher' ?>. Until then nothing is charged.</p>
  <ul class="timeline text-left mt-24" style="max-width:420px;margin-left:auto;margin-right:auto"><li class="is-done">Details entered</li><li class="is-current">Price and availability check</li><li>Payment</li><li><?= $isF ? 'Airline' : 'Property' ?> confirmation and <?= $isF ? 'e-ticket' : 'voucher' ?></li></ul>
  <div class="flex wrap gap-12 justify-center mt-24"><a class="btn" href="<?= url($isF ? '/flights/manage/' . $ref : '/hotels/manage/' . $ref) ?>">Manage booking</a><a class="btn btn-primary" href="<?= url('/esim') ?>">Add a travel eSIM</a></div></div>
</div></section>
