<?php
$nav = require NESVRA_APP . '/data/navigation.php';
$F = $nav['footer'];
$social = array_filter((array) cfg('company.social', []));
$socialIcons = ['x' => 'twitter-x-line', 'twitter' => 'twitter-x-line', 'linkedin' => 'linkedin-box-line', 'facebook' => 'facebook-circle-line', 'instagram' => 'instagram-line', 'youtube' => 'youtube-line', 'tiktok' => 'tiktok-line'];
$col = function (string $key) use ($F) {
    if (empty($F[$key])) return '';
    $h = '<nav class="footer-col" aria-label="' . e(t($key)) . '"><h2 class="footer-h">' . e(t($key)) . '</h2><ul>';
    foreach ($F[$key] as $l) $h .= '<li><a href="' . url($l[1]) . '">' . e($l[0]) . '</a></li>';
    return $h . '</ul></nav>';
};
$mk = market();
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <img src="<?= e(asset('img/brand/nesvra-logo-white.png')) ?>" alt="NESVRA" width="128" height="48" style="height:44px;width:auto">
        <p class="footer-pitch"><?= e(t('foot.pitch')) ?></p>
        <ul class="footer-trust">
          <li><?= icon('shield-check-line') ?><?= e(t('foot.trust_secure')) ?></li>
          <li><?= icon('flashlight-line') ?><?= e(t('foot.trust_instant')) ?></li>
          <li><?= icon('customer-service-2-line') ?><?= e(t('foot.trust_support')) ?></li>
        </ul>
      </div>
      <form class="footer-news" data-validate data-endpoint="newsletter.subscribe" data-success="<?= e(t('foot.news_ok')) ?>">
        <h2 class="footer-h" style="margin-bottom:6px"><?= e(t('foot.newsletter')) ?></h2>
        <p class="small mb-8" style="color:#B9C3D6"><?= e(t('foot.news_sub')) ?></p>
        <div class="news-row"><div class="field"><label class="sr-only" for="nl-email"><?= e(t('form.email')) ?></label><input class="input" type="email" id="nl-email" name="email" placeholder="you@example.com" required autocomplete="email"></div><button class="btn btn-accent" type="submit"><?= e(t('act.subscribe')) ?></button></div>
        <div class="field mt-8"><label class="check" for="nl-consent"><input type="checkbox" id="nl-consent" name="consent" required data-msg-required="Please confirm you agree to receive emails."><span><?= e(t('foot.news_consent')) ?> <a href="<?= url('/legal/privacy') ?>"><?= e(t('foot.privacy')) ?></a>.</span></label></div>
        <div data-fail-panel hidden class="mt-8"></div>
      </form>
    </div>
    <div class="footer-grid">
      <div class="footer-stack"><?= $col('foot.company') ?><?= $col('foot.help') ?></div>
      <div class="footer-stack"><?= $col('foot.products') ?><?= $col('foot.gaming') ?></div>
      <div class="footer-stack"><?= $col('foot.connectivity') ?><?= $col('foot.travel') ?></div>
      <div class="footer-stack"><?= $col('foot.giftcards') ?><?= $col('foot.developers') ?></div>
      <div class="footer-stack"><?= $col('foot.business') ?><?= $col('foot.partners') ?></div>
      <div class="footer-stack"><?= $col('foot.legal') ?>
        <div class="footer-col"><h2 class="footer-h"><?= e(t('foot.region')) ?></h2>
          <div class="dropdown footer-locale">
            <button class="locale-btn locale-btn-dark" data-dropdown aria-expanded="false" aria-haspopup="true"><?= $mk === 'GLOBAL' ? icon('global-line') : flag($mk, 18) ?><span><?= e($mk === 'GLOBAL' ? 'Global' : country_name($mk)) ?> · <?= e(cfg('locale.languages.' . lang() . '.native')) ?> · <?= e(currency()) ?></span></button>
            <div class="dropdown-menu locale-panel" style="bottom:calc(100% + 8px);top:auto"><?php partial('locale-menu', ['mk' => $mk, 'langs' => cfg('locale.languages')]); ?></div>
          </div>
          <ul class="mt-16"><li><a href="<?= url('/countries') ?>"><?= e(t('foot.coverage')) ?></a></li><li><a href="<?= url('/guides/countries') ?>"><?= e(t('foot.country_guides')) ?></a></li></ul>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="footer-legal">
        <div>&copy; <?= date('Y') ?> <?= e(cfg('company.legal_entity') ?: 'NESVRA Global') ?>. <?= e(t('foot.rights')) ?></div>
        <?php if (cfg('company.address')): ?><div class="xs mt-8"><?= e(cfg('company.address')) ?></div><?php endif; ?>
        <div class="xs mt-8" style="color:#8E9AB2"><?= e(t('foot.regulated')) ?></div>
      </div>
      <div class="footer-meta">
        <?php if ($social): ?><ul class="footer-social" aria-label="NESVRA on social media"><?php foreach ($social as $k => $u): ?><li><a href="<?= e($u) ?>" rel="noopener me" aria-label="NESVRA on <?= e(ucfirst($k)) ?>"><?= icon($socialIcons[$k] ?? 'links-line') ?></a></li><?php endforeach; ?></ul><?php endif; ?>
        <?php if (cfg('company.support_email')): ?><a href="mailto:<?= e(cfg('company.support_email')) ?>" class="small"><?= icon('mail-line') ?> <?= e(cfg('company.support_email')) ?></a><?php endif; ?>
        <a class="small" href="<?= url('/status') ?>"><span class="status-dot sd-on" aria-hidden="true"></span> <?= e(t('foot.status')) ?></a>
      </div>
    </div>
  </div>
</footer>
