<?= page_hero('NESVRA on your phone', 'Install NESVRA on your phone in a few seconds, straight from your browser.', [['App download']]) ?>
<section class="section-sm"><div class="container grid g-2 items-center" style="gap:48px">
  <div><h2>Install the web app</h2><ol class="prose"><li><strong>Android (Chrome):</strong> open the menu and tap "Install app" or "Add to home screen".</li><li><strong>iPhone (Safari):</strong> tap Share, then "Add to Home Screen".</li><li><strong>Desktop (Chrome or Edge):</strong> click the install icon in the address bar.</li></ol>
  <?= notice('info', '<p>The web app opens full screen and keeps pages you have opened available when the connection drops. Purchases always need a connection.</p>') ?>
  <button class="btn btn-primary mt-16" data-pwa-install hidden><?= icon('download-2-line') ?>Install NESVRA</button>
  <?php if (cfg('apps.play_store') || cfg('apps.ios_store')): ?><h2 class="mt-32">App stores</h2><div class="flex wrap gap-12"><?php if (cfg('apps.play_store')): ?><a class="btn" href="<?= e(cfg('apps.play_store')) ?>" rel="noopener"><?= icon('google-play-line') ?>Get it on Google Play</a><?php endif; ?><?php if (cfg('apps.ios_store')): ?><a class="btn" href="<?= e(cfg('apps.ios_store')) ?>" rel="noopener"><?= icon('apple-line') ?>Download on the App Store</a><?php endif; ?></div><?php endif; ?>
  <h2 class="mt-32">Why install</h2><ul class="prose"><li>Opens full screen from your home screen, like any app.</li><li>Pages you have opened stay available when your connection drops.</li><li>Your account, codes and orders always load fresh and are never stored for offline use.</li></ul></div>
  <div style="max-width:360px;margin:auto"><?php partial('mock-phone', ['screen' => 'home']); ?></div>
</div></section>
