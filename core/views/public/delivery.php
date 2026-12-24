<?php $ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper($params['ref'] ?? '')); ?>
<?= page_hero('Codes and delivery', 'Gift card codes, PINs, licence keys and eSIM details for order ' . $ref . '.', [['Order ' . $ref, url('/order/confirmation/' . $ref)], ['Delivery']]) ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:28px">
  <div class="card card-pad-lg" data-delivery="<?= e($ref) ?>"><h2 style="font-size:1.15rem">Your codes</h2>
    <div data-delivery-items><?= empty_state('No codes released yet', 'Codes appear here as soon as your payment is confirmed and the supplier delivers them. We also email them to you.', 'key-2-line') ?></div>
    <h3 class="mt-24">Keep codes safe</h3><ul class="small"><li>Treat a code like cash: anyone who has it can use it.</li><li>NESVRA will never ask you for a code by phone, chat or email.</li><li>Revealing a code asks for a verification code and is recorded.</li></ul></div>
  <div class="card card-pad"><h2 style="font-size:1.15rem">eSIM installation</h2><p class="small muted">When an eSIM is delivered you get a QR code plus manual activation details (SM-DP+ address and activation code). Install it on Wi-Fi before you travel.</p><ol class="small"><li>Open Settings and choose Mobile data or Connections.</li><li>Add eSIM, then scan the QR code or enter the details manually.</li><li>Turn on the eSIM line and data roaming when you arrive.</li></ol><a class="btn btn-sm" href="<?= url('/esim/installation') ?>">Full installation guide</a></div>
</div></section>
