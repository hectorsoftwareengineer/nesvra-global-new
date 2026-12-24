<?php partial('head'); ?>
<body class="auth-body" data-rihana-context="<?= e($GLOBALS['NV_PAGE']['title'] ?? '') ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="auth-wrap">
  <aside class="auth-art" aria-label="About NESVRA">
    <a href="<?= url('/') ?>"><img src="<?= e(asset('img/brand/nesvra-logo-white.png')) ?>" alt="NESVRA home" style="height:40px;width:auto"></a>
    <div>
      <h2>One account for everything digital, everywhere.</h2>
      <p class="auth-art-lead">eSIMs, airtime and data, gift cards, games, software, travel and bills, plus workspaces for agents, merchants, corporate teams and developers.</p>
      <div class="auth-mock" aria-hidden="true">
        <div class="am-row"><span class="am-ico bg-esim"><?= icon('sim-card-2-line') ?></span><div><strong>Europe 10 GB eSIM</strong><small>Ready to install · 30 days</small></div><span class="am-tag">Ready</span></div>
        <div class="am-row"><span class="am-ico bg-airtime"><?= icon('smartphone-line') ?></span><div><strong>Airtime to +233</strong><small>Network checked before payment</small></div><span class="am-tag">Confirm</span></div>
        <div class="am-row"><span class="am-ico bg-giftcard"><?= icon('gift-2-line') ?></span><div><strong>Gift card for Amina</strong><small>Delivered by email with your message</small></div><span class="am-tag">Sent</span></div>
      </div>
      <ul class="auth-points">
        <li><?= icon('shield-keyhole-line') ?>2-step verification, passkeys and trusted devices</li>
        <li><?= icon('notification-badge-line') ?>Alerts for every new sign-in</li>
        <li><?= icon('lock-2-line') ?>Codes are required before money moves</li>
      </ul>
    </div>
    <p class="small" style="color:#9AA6C0">&copy; <?= date('Y') ?> NESVRA Global</p>
  </aside>
  <main class="auth-form" id="main" tabindex="-1">
    <div class="auth-card">
      <a class="hide-desktop mb-24" href="<?= url('/') ?>"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="NESVRA home" style="height:32px;width:auto"></a>
      <?= $content ?>
    </div>
  </main>
</div>
<?php partial('overlays'); ?>
<?php partial('scripts'); ?>
</body>
</html>
