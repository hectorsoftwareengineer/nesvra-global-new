<?php
partial('head');
$page = $GLOBALS['NV_PAGE'];
$wsKey = $page['route']['vars']['ws'];
$ws = db()->workspaces()[$wsKey];
$cur = current_path();
$tones = ['brand' => 'bg-brand', 'airtime' => 'bg-airtime', 'esim' => 'bg-esim', 'wallet' => 'bg-wallet', 'digital' => 'bg-digital', 'giftcard' => 'bg-giftcard', 'navy' => 'bg-navy', 'bills' => 'bg-bills'];
$all = [];
foreach ($ws['groups'] as $items) foreach ($items as $it) $all[$it[0]] = $it;
$initials = implode('', array_map(fn($w) => $w[0], array_slice(explode(' ', $ws['user'][0]), 0, 2)));
$envs = ['app' => 'Customer', 'agent' => 'Agent', 'merchant' => 'Merchant', 'corporate' => 'Corporate', 'developer' => 'Developer', 'partner' => 'Partner', 'admin' => 'Admin', 'ops' => 'Operations'];
?>
<body class="ws-body" data-env="<?= e($wsKey) ?>" data-page-module="<?= e($page['module'] ?? '') ?>" data-rihana-context="<?= e($ws['name'] . ': ' . ($page['title'] ?? '')) ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="ws-shell">
  <aside class="ws-sidebar" aria-label="<?= e(tw($ws['name'])) ?>">
    <div class="ws-brand"><a href="<?= url('/') ?>"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="NESVRA home" width="83" height="28"></a><button class="tool-btn hide-desktop" style="margin-left:auto" data-drawer-close aria-label="Close menu"><?= icon('close-line') ?></button></div>
    <div class="ws-env <?= e($tones[$ws['tone']] ?? 'bg-brand') ?>"<?= in_array($ws['tone'], ['airtime', 'bills'], true) ? ' style="color:var(--navy)"' : '' ?>><span class="icon-bubble"><?= icon($ws['icon']) ?></span><div><strong><?= e(tw($ws['name'])) ?></strong><small><?= e($ws['user'][1]) ?></small></div></div>
    <nav class="ws-nav">
      <?php $gi = 0; foreach ($ws['groups'] as $group => $items): $gid = 'g-' . $wsKey . '-' . $gi++; ?>
      <div class="ws-group">
        <button class="ws-group-btn" aria-expanded="true" aria-controls="<?= e($gid) ?>"><?= e(tw($group)) ?><?= icon('arrow-down-s-line') ?></button>
        <div id="<?= e($gid) ?>">
          <?php foreach ($items as $it): $p = rtrim($ws['base'] . '/' . $it[0], '/'); $active = $cur === $p || ($it[0] !== '' && str_starts_with($cur, $p . '/') && !isset($all[substr($cur, strlen($ws['base']) + 1)])); ?>
          <a class="ws-link<?= $active ? ' is-active' : '' ?>" href="<?= url($p) ?>"<?= $active ? ' aria-current="page"' : '' ?>><?= icon($it[2]) ?><span><?= e(tw($it[1])) ?></span><?php if (!empty($it[3]['regulated'])): ?><span class="ws-tag" title="Regulated service, depends on licensing">Licensed</span><?php endif; ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="ws-group"><div class="ws-group-btn" style="cursor:default"><?= e(t('ws.switch')) ?></div>
        <?php foreach ($envs as $k => $l): if ($k === $wsKey) continue; ?><?php /* workspaces available to this sign-in */ ?><a class="ws-link" href="<?= url('/' . ($k === 'app' ? 'app' : $k)) ?>"><?= icon('arrow-left-right-line') ?><span><?= e(tw($l)) ?></span></a><?php endforeach; ?>
        <a class="ws-link" href="<?= url('/') ?>"><?= icon('home-5-line') ?><span><?= e(t('ws.public')) ?></span></a>
      </div>
    </nav>
  </aside>
  <div class="ws-main">
    <header class="ws-top">
      <button class="tool-btn hide-desktop" data-sidebar-toggle aria-label="Open navigation"><?= icon('menu-line') ?></button>
      <form class="search-field" role="search" action="<?= url('/search') ?>"><?= route_field('/search') ?><?= icon('search-line') ?><label class="sr-only" for="ws-q">Search</label><input id="ws-q" type="search" name="q" data-search placeholder="Search products, help and pages"></form>
      <div class="flex items-center gap-8" style="margin-left:auto">
        <label class="sr-only" for="role-prev">View as role</label>
        <select class="select hide-mobile" id="role-prev" data-role-preview="<?= e($wsKey) ?>" style="min-height:38px;width:auto;font-size:.82rem;padding:6px 30px 6px 10px" title="View the workspace as another role in your organisation">
          <?php foreach ($ws['roles'] as $rk => $rl): ?><option value="<?= e($rk) ?>"><?= e($rl) ?></option><?php endforeach; ?>
        </select>
        <a class="tool-btn" href="<?= url('/cart') ?>" aria-label="Cart"><?= icon('shopping-cart-2-line') ?><span class="count-dot" data-cart-count hidden>0</span></a>
        <a class="tool-btn" href="<?= url($ws['base'] . (isset($all['notifications']) ? '/notifications' : (isset($all['alerts']) ? '/alerts' : ''))) ?>" aria-label="<?= e(t('ws.notifications')) ?>"><?= icon('notification-3-line') ?><span class="count-dot">3</span></a>
        <div class="dropdown">
          <button class="flex items-center gap-8" data-dropdown aria-expanded="false" aria-haspopup="true" style="background:none;border:0;cursor:pointer;padding:4px"><span class="avatar sm" aria-hidden="true"><?= e($initials) ?></span><span class="hide-mobile text-left" style="line-height:1.2"><strong class="small" style="display:block"><?= e($ws['user'][0]) ?></strong><span class="xs muted"><?= e($ws['user'][1]) ?></span></span><?= icon('arrow-down-s-line') ?></button>
          <div class="dropdown-menu">
            <div class="dd-label"><?= e(t('ws.signed_in')) ?></div>
            <?php foreach (['profile' => ['Profile', 'user-3-line'], 'security' => ['Security', 'shield-keyhole-line'], 'settings' => ['Settings', 'settings-3-line'], 'help' => ['Help', 'question-line']] as $s => $m): if (isset($all[$s])): ?><a class="dd-item" href="<?= url($ws['base'] . '/' . $s) ?>"><?= icon($m[1]) ?><?= e($m[0]) ?></a><?php endif; endforeach; ?>
            <a class="dd-item" href="<?= url('/workspaces') ?>"><?= icon('apps-line') ?><?= e(t('ws.all')) ?></a>
            <a class="dd-item" href="<?= url('/login') ?>" data-signout><?= icon('logout-box-r-line') ?><?= e(t('ws.signout')) ?></a>
          </div>
        </div>
      </div>
    </header>
    <main class="ws-content" id="main" tabindex="-1">
      <?= live_read_notice() ?><?= $content ?>
    </main>
  </div>
</div>
<nav class="ws-bottom-nav" aria-label="Quick navigation">
  <?php foreach ($ws['bottom'] as $s): if (!isset($all[$s])) continue; $it = $all[$s]; $p = rtrim($ws['base'] . '/' . $s, '/'); ?>
  <a href="<?= url($p) ?>" class="<?= $cur === $p ? 'is-active' : '' ?>"<?= $cur === $p ? ' aria-current="page"' : '' ?>><?= icon($it[2]) ?><span><?= e($s === '' ? t('ws.overview') : explode(' ', tw($it[1]))[0]) ?></span></a>
  <?php endforeach; ?>
</nav>
<?php partial('overlays'); ?>
<?php partial('ws-modals', ['wsKey' => $wsKey]); ?>
<?php partial('scripts'); ?>
</body>
</html>
