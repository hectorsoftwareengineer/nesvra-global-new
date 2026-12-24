<?php $sel = array_filter(explode(',', is_string($_GET['plans'] ?? null) ? $_GET['plans'] : ''));
$plans = array_values(array_filter(array_map(fn($s) => db()->esimPlan($s), array_slice($sel, 0, 3))));
if (!$plans) $plans = array_values(array_filter([db()->esimPlan('europe-10gb-30-days'), db()->esimPlan('global-10gb-60-days'), db()->esimPlan('uk-10gb-30-days')]));
$D = $GLOBALS['NV_DATA']; ?>
<?= page_hero('Compare eSIM plans', 'Side by side comparison of up to three plans. Tick "Compare" on any eSIM plan to choose what appears here.', [['eSIM', url('/esim')], ['Compare']], 'esim') ?>
<section class="section-sm"><div class="container">
  <div class="card"><div class="table-wrap"><table class="table compare-table"><caption class="sr-only">eSIM plan comparison</caption><thead><tr><th scope="col">Feature</th><?php foreach ($plans as $p): ?><th scope="col"><?= e($p['name']) ?></th><?php endforeach; ?></tr></thead><tbody>
  <?php $rows = ['Coverage' => fn($p) => $p['scope'] === 'country' ? $D['countries'][$p['target']]['name'] : ($p['scope'] === 'regional' ? $D['regions'][$p['target']]['name'] . ' (' . $D['regions'][$p['target']]['countries'] . ' countries)' : 'Global'),
    'Data' => fn($p) => $p['data_gb'] ? $p['data_gb'] . ' GB' : 'Unlimited, fair use', 'Validity' => fn($p) => $p['days'] . ' days', 'Price' => fn($p) => money($p['price']),
    'Price per GB' => fn($p) => $p['data_gb'] ? money($p['price'] / $p['data_gb']) : 'Not applicable', 'Speed' => fn($p) => $p['five_g'] ? '5G where available' : '4G', 'Hotspot' => fn($p) => $p['hotspot'] ? 'Allowed' : 'Not allowed', 'Networks' => fn($p) => implode(', ', $p['networks'])];
  foreach ($rows as $label => $fn): ?><tr><th scope="row"><?= e($label) ?></th><?php foreach ($plans as $p): ?><td><?= e($fn($p)) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
  <tr><th scope="row"><span class="sr-only">Actions</span></th><?php foreach ($plans as $p): ?><td><a class="btn btn-primary btn-sm" href="<?= url('/esim/' . $p['slug']) ?>">Choose</a></td><?php endforeach; ?></tr>
  </tbody></table></div></div>
  <p class="xs muted mt-16">Coverage and speed depend on the partner networks in each country. Check the coverage list on each plan before you buy.</p>
</div></section>
