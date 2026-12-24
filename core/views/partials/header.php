<?php
$nav = require NESVRA_APP . '/data/navigation.php';
$mk = market();
$langs = cfg('locale.languages');
$cur = current_path();
$isCurrent = function (array $m) use ($cur): bool {
    foreach ($m['match'] ?? [] as $p) {
        if ($cur === $p || strpos($cur, rtrim($p, '/') . '/') === 0) return true;
    }
    return false;
};
$mkName = $mk === 'GLOBAL' ? 'Global' : country_name($mk);
?>
<a class="skip-link" href="#main">Skip to main content</a>
<div class="announce" id="announce-bar" data-persist="1" data-announcement hidden>
  <div class="container"><span data-announce-text></span><a data-announce-link href="<?= url('/deals') ?>"></a>
    <button class="announce-close" data-dismiss="announce-bar" aria-label="Dismiss announcement"><?= icon('close-line') ?></button></div>
</div>
<div class="topbar" role="navigation" aria-label="Utility">
  <div class="container topbar-row">
    <ul class="topbar-links">
      <?php foreach ($nav['topbar'] as $l): ?><li><a href="<?= url($l[1]) ?>"><?= icon($l[2]) ?><?= e($l[0]) ?></a></li><?php endforeach; ?>
    </ul>
    <div class="dropdown topbar-locale">
      <button class="locale-btn locale-btn-dark" data-dropdown aria-expanded="false" aria-haspopup="true" aria-label="Country, language and currency: <?= e($mkName . ', ' . ($langs[lang()]['label'] ?? 'English') . ', ' . currency()) ?>">
        <?= $mk === 'GLOBAL' ? icon('global-line') : flag($mk, 18) ?><span><?= e($mkName) ?> · <?= e($langs[lang()]['native'] ?? 'English') ?> · <?= e(currency()) ?></span><?= icon('arrow-down-s-line') ?>
      </button>
      <div class="dropdown-menu dropdown-menu-end locale-panel"><?php partial('locale-menu', ['mk' => $mk, 'langs' => $langs]); ?></div>
    </div>
  </div>
</div>
<header class="site-header" data-site-header>
  <div class="container header-row">
    <button class="tool-btn nav-toggle" data-drawer-open="nav-drawer" aria-label="<?= e(t('act.menu')) ?>" aria-controls="nav-drawer" aria-expanded="false"><?= icon('menu-line') ?></button>
    <a class="brand" href="<?= url('/') ?>" aria-label="NESVRA Global home"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="NESVRA" width="119" height="40"></a>
    <nav class="main-nav" aria-label="Main">
      <ul class="main-nav-list">
      <?php foreach ($nav['menus'] as $key => $m): ?>
        <li<?= !empty($m['module']) ? ' data-module="' . e($m['module']) . '"' : '' ?>><button class="nav-link<?= $isCurrent($m) ? ' is-current' : '' ?>" data-mega="mega-<?= e($key) ?>" aria-expanded="false" aria-controls="mega-<?= e($key) ?>"<?= $isCurrent($m) ? ' aria-current="true"' : '' ?>><?= e(t($m['label'])) ?><?= icon('arrow-down-s-line', 'nav-caret') ?></button></li>
      <?php endforeach; ?>
        <li class="dropdown nav-company"><button class="nav-link" data-dropdown aria-expanded="false" aria-haspopup="true"><?= e(t('nav.company')) ?><?= icon('arrow-down-s-line', 'nav-caret') ?></button>
          <div class="dropdown-menu"><?php foreach ($nav['company'] as $l): ?><a class="dd-item<?= $cur === $l[1] ? ' is-current' : '' ?>" href="<?= url($l[1]) ?>"<?= $cur === $l[1] ? ' aria-current="page"' : '' ?>><?= e($l[0]) ?></a><?php endforeach; ?></div></li>
      </ul>
    </nav>
    <div class="header-tools">
      <button class="tool-btn" data-mega="mega-search" aria-expanded="false" aria-controls="mega-search" aria-label="<?= e(t('act.search')) ?>"><?= icon('search-line') ?></button>
      <a class="tool-btn hide-mobile" href="<?= url('/wishlist') ?>" aria-label="<?= e(t('act.wishlist')) ?>"><?= icon('heart-3-line') ?><span class="count-dot" data-wish-count hidden>0</span></a>
      <a class="tool-btn" href="<?= url('/cart') ?>" aria-label="<?= e(t('act.cart')) ?>"><?= icon('shopping-cart-2-line') ?><span class="count-dot" data-cart-count hidden>0</span></a>
      <span class="header-sep hide-mobile" aria-hidden="true"></span>
      <a class="btn btn-ghost btn-sm hide-mobile" href="<?= url('/login') ?>" data-account-link><?= icon('user-3-line') ?><span data-account-label><?= e(t('act.signin')) ?></span></a>
      <a class="btn btn-primary btn-sm btn-register" href="<?= url('/register') ?>" data-register-link><?= e(t('act.register')) ?></a>
    </div>
  </div>
  <div class="mega mega-search" id="mega-search"><div class="container"><form role="search" action="<?= url('/search') ?>"><?= route_field('/search') ?><div class="search-field search-xl"><?= icon('search-line') ?><label class="sr-only" for="mg-search"><?= e(t('act.search')) ?></label><input id="mg-search" type="search" name="q" data-search placeholder="<?= e(t('search.placeholder')) ?>"></div></form>
    <div class="flex wrap gap-8 mt-16"><span class="small muted"><?= e(t('search.popular')) ?>:</span><?php foreach ([['eSIM Europe', '/search', ['q' => 'eSIM Europe']], ['Airtime Nigeria', '/airtime/country/ng', []], ['Gaming credit', '/gaming', []], ['Streaming gift card', '/gift-cards/streaming', []], ['Flights', '/flights', []]] as $p): ?><a class="chip" href="<?= e(url($p[1], $p[2])) ?>"><?= e($p[0]) ?></a><?php endforeach; ?></div></div></div>
  <?php foreach ($nav['menus'] as $key => $m): ?>
  <div class="mega" id="mega-<?= e($key) ?>" role="region" aria-label="<?= e(t($m['label'])) ?>">
    <div class="container mega-grid">
      <?php foreach ($m['cols'] as $h => $links): ?>
      <div class="mega-col"><h3 class="mega-h"><?= e($h) ?></h3><ul>
        <?php foreach ($links as $l): ?><li<?= !empty($l[4]) ? ' data-module="' . e($l[4]) . '"' : '' ?>><a href="<?= url($l[1]) ?>" class="mega-link"><span class="mega-ico"><?= icon($l[2]) ?></span><span><strong><?= e($l[0]) ?></strong><small><?= e($l[3]) ?></small></span></a></li><?php endforeach; ?>
      </ul></div>
      <?php endforeach; ?>
      <?php if (!empty($m['feature'])): [$fh, $fp, $fu, $fl, $ft, $fi] = $m['feature']; ?>
      <a class="mega-feature" href="<?= url($fu) ?>" style="background:var(--<?= e($ft) ?>)"><span class="mf-ico"><?= icon($fi) ?></span><strong><?= e($fh) ?></strong><span><?= e($fp) ?></span><span class="mf-cta"><?= e($fl) ?> <?= icon('arrow-right-line', 'flip-rtl') ?></span></a>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</header>

<aside class="drawer" id="nav-drawer" aria-label="Menu" aria-hidden="true" inert>
  <div class="drawer-head"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="NESVRA" style="height:30px;width:auto"><button class="tool-btn" data-drawer-close aria-label="<?= e(t('act.close')) ?>"><?= icon('close-line') ?></button></div>
  <div class="drawer-body">
    <form role="search" action="<?= url('/search') ?>" class="mb-16"><?= route_field('/search') ?><div class="search-field"><?= icon('search-line') ?><label class="sr-only" for="drw-search"><?= e(t('act.search')) ?></label><input id="drw-search" type="search" name="q" data-search placeholder="<?= e(t('search.placeholder')) ?>"></div></form>
    <div class="quick-cats">
      <?php foreach (array_slice($nav['quick'], 0, 8) as $q): ?><a href="<?= url($q[1]) ?>"<?= $q[4] ? ' data-module="' . e($q[4]) . '"' : '' ?>><span class="bg-<?= e($q[3]) ?>"><?= icon($q[2]) ?></span><?= e($q[0]) ?></a><?php endforeach; ?>
    </div>
    <div class="acc-nav">
      <?php foreach ($nav['menus'] as $key => $m): ?>
      <details<?= !empty($m['module']) ? ' data-module="' . e($m['module']) . '"' : '' ?><?= $isCurrent($m) ? ' open' : '' ?>><summary><?= e(t($m['label'])) ?></summary><ul>
        <?php foreach ($m['cols'] as $links): foreach ($links as $l): ?><li<?= !empty($l[4]) ? ' data-module="' . e($l[4]) . '"' : '' ?>><a href="<?= url($l[1]) ?>"><?= icon($l[2]) ?><?= e($l[0]) ?></a></li><?php endforeach; endforeach; ?>
      </ul></details>
      <?php endforeach; ?>
      <details><summary><?= e(t('nav.company')) ?></summary><ul><?php foreach ($nav['company'] as $l): ?><li><a href="<?= url($l[1]) ?>"><?= e($l[0]) ?></a></li><?php endforeach; ?></ul></details>
      <details><summary><?= e(t('sel.country')) ?>, <?= e(t('sel.language')) ?>, <?= e(t('sel.currency')) ?></summary><div style="padding-bottom:12px"><?php partial('locale-menu', ['mk' => $mk, 'langs' => $langs]); ?></div></details>
    </div>
  </div>
  <div class="drawer-foot grid g-2"><a class="btn" href="<?= url('/login') ?>"><?= e(t('act.signin')) ?></a><a class="btn btn-primary" href="<?= url('/register') ?>"><?= e(t('act.register')) ?></a></div>
</aside>
