<?php $svc = ['Website and marketplace' => 'Operational', 'Account sign-in' => 'Operational', 'Search and catalogue' => 'Operational', 'Rihana assistant' => 'Operational', 'Checkout and payments' => 'Limited', 'Gift card delivery' => 'Limited', 'Airtime and data' => 'Limited', 'eSIM delivery' => 'Limited', 'Travel booking' => 'Limited', 'Bill payments' => 'Limited', 'Developer API' => 'Sandbox']; ?>
<?= page_hero('Service status', 'Current status of NESVRA services and any incidents that affect them.', [['Status']]) ?>
<section class="section-sm"><div class="container-narrow">
  <?= notice('info', '<p><strong>Limited</strong> means the service is available only in some markets or for some payment methods. You always see availability before you pay, and nothing is charged for an order we cannot fulfil.</p>') ?>
  <div class="card mt-16"><?php foreach ($svc as $s => $st): ?><div class="list-row" style="padding:16px 20px"><span class="status-dot <?= $st === 'Operational' ? 'sd-on' : 'sd-warn' ?>" aria-hidden="true"></span><span class="grow bold"><?= e($s) ?></span><?= badge($st) ?></div><?php endforeach; ?></div>
  <h2 class="mt-32" style="font-size:1.2rem">Incident history</h2><div class="card"><?= empty_state('No incidents reported', 'Incidents and maintenance windows are listed here with updates until they are resolved.', 'pulse-line') ?></div>
  <p class="small muted mt-16">Developers: see the <a href="<?= url('/developers/status') ?>">API status</a> page.</p>
</div></section>
