<?php $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'From the NESVRA Help Centre.', [['Help Centre', url('/help')], [$t]]) ?>
<section class="section-sm section-white"><div class="container-narrow prose"><?= rich(info_blocks(page_blocks('help', $topic))) ?>
<div class="flex wrap gap-8 mt-32"><button class="btn btn-primary" data-rihana-launch="">Ask Rihana</button><a class="btn" href="<?= url('/support/new') ?>">Contact support</a></div></div></section>
