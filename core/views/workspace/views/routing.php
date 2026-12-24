<?php $svc = ['Airtime (NG)' => ['Recharge route A', 'Recharge route B', 'Recharge route C'], 'Mobile data (GH)' => ['Recharge route B', 'Recharge route A', 'None'], 'Gift cards (global)' => ['Gift card route A', 'Gift card route B', 'Internal inventory'], 'eSIM (global)' => ['eSIM route A', 'eSIM route B', 'None'], 'Bills (NG)' => ['Billing route A', 'None', 'None']]; ?>
<?= notice('info', '<p>When a provider times out, the order stays pending and a status check runs before any failover, so the same order is never fulfilled twice. Changes need a reason and are versioned.</p>') ?>
<div class="card mt-16">
    <div class="table-wrap">
        <table class="table table-responsive-cards">
            <caption class="sr-only">Provider routing</caption>
            <thead>
                <tr>
                    <th>Service and market</th>
                    <th>Primary</th>
                    <th>Secondary</th>
                    <th>Standby</th>
                    <th>Failover rule</th>
                    <th><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($svc as $s => $p): ?><tr>
                        <td data-label="Service" class="t-strong"><?= e($s) ?></td><?php foreach ($p as $i => $x): ?><td data-label="<?= ['Primary', 'Secondary', 'Standby'][$i] ?>"><label class="sr-only" for="rt-<?= e(slugify($s . $i)) ?>"><?= ['Primary', 'Secondary', 'Standby'][$i] ?> for <?= e($s) ?></label><select class="select" id="rt-<?= e(slugify($s . $i)) ?>" style="min-height:36px;padding:6px 30px 6px 10px;font-size:.85rem"><?php foreach (array_unique(array_merge($p, ['None'])) as $o): ?><option<?= $o === $x ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select></td><?php endforeach; ?><td data-label="Failover">After 2 status checks</td>
                        <td><button class="btn btn-xs" data-confirm="Save routing for <?= e($s) ?>?" data-confirm-body="In-flight orders keep their current provider. New orders use the new order of providers." data-requires-role="super_admin,operations,ops_agent,supervisor">Save</button></td>
                    </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>