<?php
/** Workspace chooser shown after sign-in (/workspaces). /demo redirects here for older links. */
$all = db()->workspaces();
$purpose = [
    'app' => 'Buy and manage eSIMs, recharges, gift cards, travel and bills. Orders, codes, wallet and security.',
    'agent' => 'Sell to walk-in customers, manage float, branches and sub-agents, and track commission.',
    'merchant' => 'Sell NESVRA products in your store, app or website. Orders, API keys, payouts and settlement.',
    'corporate' => 'Buy in bulk, reward staff, run gift campaigns and control spend with budgets and approvals.',
    'developer' => 'Build on the NESVRA API: applications, keys, webhooks, logs and production access.',
    'partner' => 'Affiliate links and commission, plus your white-label storefront, branding and domain.',
    'admin' => 'Run the platform: users, roles, catalogue, finance, providers, CMS, SEO, geography and modules.',
    'ops' => 'Monitor transactions, resolve support cases, refunds, disputes and provider incidents.',
];
$order = ['app', 'agent', 'merchant', 'corporate', 'developer', 'partner', 'admin', 'ops'];
?>
<?= page_hero('Choose your workspace', 'Your NESVRA sign-in opens every workspace your account has access to. Pick where you want to continue.', [['Workspaces']]) ?>
<section class="section-sm section-white"><div class="container">
  <div class="ws-chooser" data-ws-chooser>
    <?php foreach ($order as $k): $w = $all[$k]; $staff = in_array($k, ['admin', 'ops'], true); ?>
    <a class="ws-choice card card-hover" href="<?= url($w['base']) ?>" data-ws-key="<?= e($k) ?>">
      <span class="ws-choice-ico <?= e(['brand' => 'bg-brand', 'airtime' => 'bg-airtime', 'esim' => 'bg-esim', 'wallet' => 'bg-wallet', 'digital' => 'bg-digital', 'giftcard' => 'bg-giftcard', 'navy' => 'bg-navy', 'bills' => 'bg-bills'][$w['tone']] ?? 'bg-brand') ?>"><?= icon($w['icon']) ?></span>
      <span class="ws-choice-body"><strong><?= e($w['name']) ?></strong><span class="xs mono muted"><?= e($w['base']) ?></span><span class="small muted"><?= e($purpose[$k]) ?></span>
        <span class="flex wrap gap-4 mt-8"><?php foreach (array_slice($w['roles'], 0, 3) as $r): ?><span class="badge badge-neutral"><?= e($r) ?></span><?php endforeach; ?><?= $staff ? '<span class="badge badge-warning">Staff only</span>' : '' ?></span></span>
      <?= icon('arrow-right-line', 'flip-rtl ws-choice-go') ?>
    </a>
    <?php endforeach; ?>
  </div>
  <div class="grid g-2 mt-32">
    <div class="card card-pad"><h2 style="font-size:1.1rem"><?= icon('smartphone-line') ?> NESVRA on your phone</h2><p class="small muted">Install NESVRA from your browser for a full-screen app with offline access to pages you have opened.</p><?php if (cfg('apps.play_store') || cfg('apps.ios_store') || cfg('apps.android_apk')): ?><div class="flex wrap gap-8"><?php if (cfg('apps.play_store')): ?><a class="btn btn-sm" href="<?= e(cfg('apps.play_store')) ?>" rel="noopener">Google Play</a><?php endif; ?><?php if (cfg('apps.ios_store')): ?><a class="btn btn-sm" href="<?= e(cfg('apps.ios_store')) ?>" rel="noopener">App Store</a><?php endif; ?></div><?php else: ?><a class="btn btn-sm" href="<?= url('/app-download') ?>">How to install</a><?php endif; ?></div>
    <div class="card card-pad"><h2 style="font-size:1.1rem"><?= icon('delete-back-2-line') ?> Data on this device</h2><p class="small muted">Your cart, wishlist, drafts and display preferences are kept in this browser. Clear them on shared computers.</p><button class="btn btn-sm" id="reset-local-data" data-confirm="Clear NESVRA data on this device?">Clear data on this device</button></div>
  </div>
</div></section>
