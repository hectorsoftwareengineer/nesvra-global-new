<?php $ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper($params['ref'] ?? '')); ?>
<section class="section-sm"><div class="container-narrow">
  <div class="card card-pad-lg" data-order-confirm="<?= e($ref) ?>">
    <div class="flex justify-between items-start"><img src="<?= e(asset('img/brand/nesvra-logo.png')) ?>" alt="NESVRA" style="height:32px;width:auto"><div class="text-right"><h1 style="font-size:1.4rem;margin:0">Receipt</h1><span class="mono small"><?= e($ref) ?></span></div></div>
    <p class="xs muted mt-16">Order receipt. A tax invoice is issued where local rules require one.</p>
    <dl class="kv mt-16"><dt>Date</dt><dd><?= e(date('d M Y')) ?></dd><dt>Payment method</dt><dd data-order-method>-</dd><dt>Seller</dt><dd><?= e(cfg('company.legal_entity') ?: 'NESVRA Global') ?><?= cfg('company.address') ? '<br><span class="small muted">' . e(cfg('company.address')) . '</span>' : '' ?></dd></dl>
    <div class="mt-16" data-order-items></div>
    <div class="flex gap-8 mt-24 no-print"><button class="btn btn-primary" data-print><?= icon('printer-line') ?>Print or save as PDF</button><a class="btn" href="<?= url('/order/confirmation/' . $ref) ?>">Back to order</a></div>
  </div></div></section>
