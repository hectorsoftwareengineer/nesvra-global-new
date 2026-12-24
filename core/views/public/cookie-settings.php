<?= page_hero('Cookie preferences', 'Choose which cookies NESVRA may use on this device. Your choice is stored only on this device.', [['Legal'], ['Cookie preferences']]) ?>
<section class="section-sm"><div class="container-narrow"><div class="card card-pad-lg grid gap-16">
  <label class="switch"><input type="checkbox" checked disabled><span class="track"></span><span><strong>Necessary</strong><br><span class="small muted">Country, language, currency, cart and security. Always on.</span></span></label>
  <label class="switch"><input type="checkbox" id="cc-analytics"><span class="track"></span><span><strong>Analytics</strong><br><span class="small muted">Help us understand how the site is used so we can improve it.</span></span></label>
  <label class="switch"><input type="checkbox" id="cc-marketing"><span class="track"></span><span><strong>Marketing</strong><br><span class="small muted">Measure our campaigns and show you relevant offers on other sites.</span></span></label>
  <div class="flex wrap gap-8"><button class="btn btn-primary" data-consent="custom">Save my choices</button><button class="btn" data-consent="all">Accept all</button><button class="btn" data-consent="necessary">Necessary only</button></div>
  <p class="small muted mb-0">Read the <a href="<?= url('/legal/cookies') ?>">Cookie Policy</a>.</p></div></div></section>
