<?php $rows = db()->dataset('codes')['rows']; ?>
<?= notice('info', '<p>Codes are masked until you reveal them. Revealing a code asks for a verification code and is recorded, so treat revealed codes like cash.</p>', 'lock-2-line') ?>
<div class="grid g-2 mt-16"><?php foreach (array_slice($rows, 0, 10) as $i => $r): ?>
  <div class="card card-pad"><div class="flex justify-between items-start gap-8"><div><strong><?= e($r['product']) ?></strong><div class="xs muted"><?= e($r['type']) ?> · delivered <?= e(fdate($r['date'])) ?></div></div><?= badge($r['status']) ?></div>
  <div class="flex items-center gap-8 mt-16 wrap"><span class="mask bold" id="code-<?= $i ?>"><?= e($r['code']) ?></span><button class="btn btn-xs" data-secure-action="orders.codes.reveal" data-stepup="code_reveal" data-record="<?= e($r['id']) ?>">Show code</button><a class="btn btn-xs" href="<?= url($ws['base'] . '/redemption') ?>">How to redeem</a></div></div>
<?php endforeach; ?></div>
