<?php $type = $type ?? 'recharge'; $uid = 'bk' . substr(md5($type . mt_rand()), 0, 4); ?>
<div class="card card-pad" data-bulk-csv="<?= e($type) ?>">
  <div class="flex wrap gap-8 mb-16"><button type="button" class="btn btn-sm" data-bulk-template><?= icon('download-2-line') ?>Download template</button><button type="button" class="btn btn-sm" data-bulk-sample><?= icon('file-list-3-line') ?>Load example rows</button></div>
  <label class="dropzone" for="<?= $uid ?>"><?= icon('upload-cloud-2-line', 'xl') ?><div class="bold mt-8">Choose a CSV file or drop it here</div><div class="xs muted">Columns: <?= $type === 'recharge' ? 'country, phone, amount' : 'name, email, amount' ?>. Up to 1,000 rows. The file stays in your browser.</div><input type="file" id="<?= $uid ?>" accept=".csv,text/csv" class="sr-only"></label>
  <div class="field mt-16"><label for="<?= $uid ?>-t">Or paste rows</label><textarea class="textarea mono" id="<?= $uid ?>-t" rows="5" placeholder="<?= $type === 'recharge' ? 'country,phone,amount' : 'name,email,amount' ?>"></textarea></div>
  <div class="mt-16" data-bulk-out aria-live="polite"></div>
</div>
