<?php $isData = ($mode ?? '') === 'data'; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, $GLOBALS['NV_PAGE']['description'], [[$isData ? 'Mobile data' : 'Airtime', url($isData ? '/mobile-data' : '/airtime')], ['Bulk']], 'airtime') ?>
<section class="section-sm section-white"><div class="container grid g-2 items-start" style="gap:40px">
  <div class="prose"><h2>Who it is for</h2><p>Agents, merchants and companies that send credit or data to many people at once, for example staff phone allowances, customer rewards or campaign incentives.</p>
    <h2>How it works</h2><ol><li>Download the CSV template.</li><li>Add one row per recipient: country code, phone number and amount.</li><li>Upload the file. We check every row and show problems before anything is sent.</li><li>Submit valid rows for approval if your account requires it.</li><li>Download the results when the batch completes.</li></ol>
    <p>Bulk sending is available in the <a href="<?= url('/agent/bulk') ?>">agent</a>, <a href="<?= url('/merchant/bulk-order') ?>">merchant</a> and <a href="<?= url('/corporate/bulk-airtime') ?>">corporate</a> workspaces.</p></div>
  <div><h2 style="font-size:1.2rem">Try the file checker</h2><?php partial('bulk-tool', ['type' => 'recharge']); ?></div>
</div></section>
