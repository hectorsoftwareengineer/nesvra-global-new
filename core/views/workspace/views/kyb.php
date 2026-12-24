<?php $docs = db()->dataset('documents'); ?>
<div class="grid g-3 mb-24"><?= kpi('Verification status', badge('In review'), 'shield-check-line') ?><?= kpi('Documents approved', '3 of 7', 'file-check-line') ?><?= kpi('Next step', 'Upload proof of address', 'upload-2-line') ?></div>
<?= data_table(['id' => 'kyb-docs', 'columns' => $docs['columns'], 'rows' => $docs['rows'], 'idKey' => 'id', 'filters' => ['status']], 'Business documents', '<button class="btn btn-sm btn-primary" data-modal-open="m-import">' . icon('upload-2-line') . 'Upload document</button>') ?>
