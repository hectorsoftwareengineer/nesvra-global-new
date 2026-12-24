<?php
/** HTML/CSS phone mockup of the NESVRA customer app (decorative; the real interface is at /app). */
$screen = $screen ?? 'home';
?>
<div class="mk-phone" aria-hidden="true">
  <div class="mk-notch"></div>
  <div class="mk-screen">
    <div class="mk-status"><span>9:41</span><span><?= icon('signal-wifi-3-fill') ?> <?= icon('battery-2-fill') ?></span></div>
    <?php if ($screen === 'esim'): ?>
      <div class="mk-app-head"><span><?= icon('arrow-left-s-line') ?></span><strong>My eSIMs</strong><span><?= icon('add-line') ?></span></div>
      <div class="mk-esim"><div class="flex justify-between"><span class="mk-chip-w"><?= icon('sim-card-2-line') ?> Europe 10 GB</span><span class="mk-pill-ok">Active</span></div><div class="mk-ring"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="50" stroke="rgba(255,255,255,.25)" stroke-width="12" fill="none"/><circle cx="60" cy="60" r="50" stroke="#13C98B" stroke-width="12" fill="none" stroke-dasharray="314" stroke-dashoffset="110" stroke-linecap="round" transform="rotate(-90 60 60)"/></svg><div><b>6.4 GB</b><small>left of 10 GB</small></div></div><div class="flex justify-between small"><span>21 days left</span><span>Covers 35 countries</span></div></div>
      <div class="mk-list"><div class="mk-row"><span class="mk-ico bg-esim"><?= icon('global-line') ?></span><div><b>Top up data</b><small>Add 5 GB to this plan</small></div></div><div class="mk-row"><span class="mk-ico bg-airtime"><?= icon('install-line') ?></span><div><b>Installation details</b><small>QR code and manual setup</small></div></div><div class="mk-row"><span class="mk-ico bg-giftcard"><?= icon('map-pin-line') ?></span><div><b>Coverage</b><small>Networks in each country</small></div></div></div>
    <?php else: ?>
      <div class="mk-app-head"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="" style="height:16px;width:auto"><span class="mk-avatar">AO</span></div>
      <div class="mk-hello">Good morning, Ada</div>
      <div class="mk-balance"><small>Wallet balance</small><b>$248.60</b><div class="mk-balance-row"><span><?= icon('add-line') ?>Add</span><span><?= icon('send-plane-line') ?>Send</span><span><?= icon('exchange-line') ?>Convert</span></div></div>
      <div class="mk-tiles"><?php foreach ([['sim-card-2-line', 'eSIM', 'bg-esim'], ['smartphone-line', 'Airtime', 'bg-airtime'], ['gift-2-line', 'Gift cards', 'bg-giftcard'], ['gamepad-line', 'Gaming', 'bg-gaming'], ['plane-line', 'Flights', 'bg-travel'], ['bill-line', 'Bills', 'bg-bills'], ['apps-2-line', 'Software', 'bg-digital'], ['more-line', 'More', 'bg-brand']] as $tl): ?><span><i class="<?= $tl[2] ?>"><?= icon($tl[0]) ?></i><?= e($tl[1]) ?></span><?php endforeach; ?></div>
      <div class="mk-sec">Recent</div>
      <div class="mk-list"><div class="mk-row"><span class="mk-ico bg-airtime"><?= icon('smartphone-line') ?></span><div><b>Airtime to +234 803</b><small>Delivered · 2 min ago</small></div><em>$5.00</em></div><div class="mk-row"><span class="mk-ico bg-esim"><?= icon('sim-card-2-line') ?></span><div><b>Europe 10 GB eSIM</b><small>Ready to install</small></div><em>$24.00</em></div><div class="mk-row"><span class="mk-ico bg-giftcard"><?= icon('gift-2-line') ?></span><div><b>StreamWave gift card</b><small>Sent to amina@…</small></div><em>$30.00</em></div></div>
    <?php endif; ?>
    <div class="mk-tabbar"><span class="on"><?= icon('home-5-fill') ?></span><span><?= icon('file-list-3-line') ?></span><span><?= icon('store-3-line') ?></span><span><?= icon('wallet-3-line') ?></span><span><?= icon('user-3-line') ?></span></div>
  </div>
</div>
