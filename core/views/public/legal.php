<?php $docD = db()->legal()[$doc] ?? null; if (!$docD) not_found(); page_meta(['title' => $docD['title'], 'description' => $docD['summary']]); $all = db()->legal(); ?>
<?= page_hero($docD['title'], $docD['summary'], [['Legal'], [$docD['title']]]) ?>
<section class="section-sm section-white"><div class="container grid items-start" style="grid-template-columns:1fr 260px;gap:40px;max-width:1120px">
  <article class="prose" style="min-width:0">
    <?= notice('warning', '<p><strong>Draft for legal review.</strong> This document describes intended practice in plain language. It will be reviewed by qualified lawyers for each market before launch, and the operating entity and governing law will be added.</p>', 'scales-3-line') ?>
    <p class="small muted">Last updated: <?= e(fdate(cfg('app.release_date'))) ?> (draft)</p>
    <?php foreach ($docD['sections'] as $h => $html): ?><h2 id="<?= e(slugify($h)) ?>"><?= e($h) ?></h2><?= rich($html) ?><?php endforeach; ?>
  </article>
  <nav class="card card-pad toc sticky-side" aria-label="Legal documents"><strong class="small">Legal documents</strong><?php foreach ($all as $s => $d): ?><a href="<?= url('/legal/' . $s) ?>"<?= $s === $doc ? ' aria-current="page" style="border-color:var(--purple);color:var(--purple)"' : '' ?>><?= e($d['title']) ?></a><?php endforeach; ?><a href="<?= url('/cookie-settings') ?>">Cookie preferences</a></nav>
</div></section>
<style>@media (max-width:1020px){.section-sm>.container[style*="260px"]{grid-template-columns:1fr!important}}</style>
