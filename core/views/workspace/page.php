<?php
$wsAll = db()->workspaces(); $ws = $wsAll[$ws]; $it = $item; $kind = $it['kind'];
$section = $GLOBALS['NV_PAGE']['route']['section'] ?? '';
$wsKey = $GLOBALS['NV_PAGE']['route']['vars']['ws'];
$mods = require NESVRA_APP . '/data/modules.php';
$actions = '';
foreach ($it['actions'] ?? [] as $a) {
    [$label, $ic, $do] = $a; [$type, $arg] = explode(':', $do, 2);
    if ($type === 'link') $actions .= '<a class="btn btn-sm" href="' . url($arg) . '">' . icon($ic) . e($label) . '</a>';
    elseif ($type === 'modal') $actions .= '<button class="btn btn-sm btn-primary" data-modal-open="m-' . e($arg) . '">' . icon($ic) . e($label) . '</button>';
    elseif ($type === 'confirm') $actions .= '<button class="btn btn-sm" data-confirm="' . e($arg) . '">' . icon($ic) . e($label) . '</button>';
}
?>
<div class="ws-head">
  <div>
    <nav aria-label="Breadcrumb"><ol class="breadcrumbs"><li><a href="<?= url($ws['base']) ?>"><?= e(tw($ws['short'])) ?></a></li><?php if ($it['slug'] !== ''): ?><li><?= e(tw($section)) ?></li><li><span aria-current="page"><?= e(tw($it['label'])) ?></span></li><?php endif; ?></ol></nav>
    <h1<?= $it['slug'] === '' && $wsKey === 'app' ? ' data-greet="Ada"' : '' ?>><?= e($it['slug'] === '' ? ($wsKey === 'app' ? 'Welcome back, Ada' : tw($it['label'])) : tw($it['label'])) ?></h1>
    <p><?= e($it['desc'] ?? '') ?></p>
  </div>
  <div class="flex gap-8 wrap items-center"><?= $kind !== 'table' ? $actions : '' ?></div>
</div>
<?php if (!empty($it['regulated'])): ?>
  <?= notice('info', '<p><strong>Licensed service.</strong> Wallet, deposit, transfer, withdrawal, exchange and card features are offered only in markets where NESVRA or its licensed partners are authorised to provide them, and only after identity verification. Where the service is not yet available in your market, requests are not submitted and nothing is charged.</p>', 'scales-3-line') ?><div class="mb-24"></div>
<?php endif; ?>
<?php
switch ($kind) {
  case 'overview':
    include view_path('workspace/overview/' . $wsKey);
    break;
  case 'table':
    $ds = db()->dataset($it['ds']);
    if (!empty($ds['unavailable'])) echo notice('warning', '<p><strong>' . e(tt('msg.list_unavailable', 'These records could not be loaded right now.')) . '</strong> ' . e(tt('msg.list_unavailable_hint', 'Nothing has changed. Reload the page in a moment.')) . '</p>', 'cloud-off-line') . '<div class="mb-16"></div>';
    if (!empty($it['kpis'])) { echo '<div class="grid g-3 mb-24">'; foreach ($it['kpis'] as $k) echo kpi($k[0], e($k[1]), $k[2]); echo '</div>'; }
    $detailBase = rtrim($ws['base'] . '/' . $it['slug'], '/');
    echo data_table(['id' => $wsKey . '-' . slugify($it['slug'] ?: 'home'), 'columns' => $ds['columns'], 'rows' => $ds['rows'], 'filters' => $ds['filters'], 'idKey' => $ds['id'], 'detail' => $detailBase, 'preset' => $it['preset'] ?? null, 'select' => !empty($it['select']), 'bulk' => $it['bulk'] ?? null], tw($it['label']), $actions);
    break;
  case 'form':
    $forms = require NESVRA_APP . '/data/forms.php'; $f = $forms[$it['form']];
    include view_path('workspace/form');
    break;
  case 'settings':
    $sets = require NESVRA_APP . '/data/settings.php'; $set = $sets[$it['set']];
    include view_path('workspace/settings');
    break;
  case 'bulk':
    echo '<div class="grid g-2 items-start" style="gap:24px"><div>'; partial('bulk-tool', ['type' => $it['type']]); echo '</div><div class="card card-pad"><h2 style="font-size:1.1rem">How bulk sending works</h2><ol class="small" style="padding-left:1.2em"><li>Download the template and add one row per recipient.</li><li>Upload or paste the rows. Every row is checked in your browser.</li><li>Fix the rows marked with problems, or submit only valid rows.</li><li>The batch is checked again on submission, priced and sent for approval if your rules require.</li><li>Download the results file when the batch finishes.</li></ol>' . notice('info', '<p>Limits per batch: 1,000 rows, amounts up to ' . money($it['type'] === 'recharge' ? 200 : 1000) . ' per row.</p>') . '</div></div>';
    break;
  case 'info':
    echo '<div class="card card-pad-lg prose">' . rich(info_blocks(page_blocks('info', $it['info']))) . '</div>';
    break;
  case 'view':
    $view = $it['view'];
    include view_path('workspace/views/' . $view);
    break;
}
