<?php
$http = cfg('api.adapter') === 'http' && cfg('api.base_url');
$svc = [
    ['Web application', 'Operational', 'global-line', 'PHP ' . PHP_VERSION . ', ' . count($GLOBALS['NV_ROUTES']) . ' routes'],
    ['Data source', $http ? 'Connected' : 'Local adapter', 'database-2-line', $http ? (string) cfg('api.base_url') : 'Bundled catalogue and datasets'],
    ['Search index', 'Operational', 'search-line', 'Served from /search-index.json'],
    ['Payments', 'Credentials required', 'bank-card-line', 'Gateway agreement and server credentials needed'],
    ['Supplier routes', 'Credentials required', 'plug-line', 'See Provider directory'],
    ['Email and SMS', 'Credentials required', 'mail-line', 'Messaging provider not yet selected'],
    ['Identity verification', 'Credentials required', 'shield-user-line', 'Verification partner not yet selected'],
    ['Rihana assistant', 'Operational', 'robot-2-line', 'Rule-based answers from catalogue and Help Centre'],
];
?>
<p class="muted">Live status of the platform's components. Components that depend on an external service show what they need before they can process traffic.</p>
<div class="grid g-4 mt-16"><?php foreach ($svc as $s): ?><div class="card kpi"><span class="kpi-label"><?= icon($s[2]) ?><?= e($s[0]) ?></span><?= badge($s[1]) ?><span class="xs muted"><?= e($s[3]) ?></span></div><?php endforeach; ?></div>
<div class="card mt-24"><div class="card-head"><h2>Queues</h2></div><?= data_table(['id' => 'queues-h', 'columns' => db()->dataset('queues')['columns'], 'rows' => db()->dataset('queues')['rows'], 'idKey' => 'id'], '') ?></div>
