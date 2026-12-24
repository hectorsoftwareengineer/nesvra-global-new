<?php $t = $GLOBALS['NV_PAGE']['title']; $blocks = page_blocks('guides', $guide); ?>
<?= page_hero($t, $GLOBALS['NV_PAGE']['description'], [['Guides', url('/guides')], [$t]]) ?>
<section class="section-sm section-white"><div class="container-narrow prose"><?= rich(info_blocks($blocks)) ?>
<div class="flex wrap gap-8 mt-32"><a class="btn" href="<?= url('/help') ?>">Help Centre</a><a class="btn" href="<?= url('/support/new') ?>">Contact support</a></div></div></section>
