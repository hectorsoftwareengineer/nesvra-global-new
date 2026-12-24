<?php $pg = page_blocks('pages', $page); $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, $pg['lead'] ?? '', [[$t]]) ?>
<section class="section section-white"><div class="container grid <?= !empty($pg['img']) ? 'g-2' : '' ?> items-start" style="gap:48px">
  <div class="prose"><?= rich(info_blocks($pg['blocks'] ?? [])) ?></div>
  <?php if (!empty($pg['img'])): ?><div class="media-frame sticky-side"><img src="<?= e(asset('img/media/' . $pg['img'])) ?>" alt="" loading="lazy"></div><?php endif; ?>
</div></section>
<section class="section-sm"><div class="container"><div class="cta-band flex wrap items-center justify-between gap-16"><div><h2 class="mb-8">Questions?</h2><p class="mb-0" style="color:#C9C2EC">Ask Rihana or contact the team.</p></div><div class="flex gap-12 wrap"><a class="btn btn-white" href="<?= url('/contact') ?>">Contact us</a><a class="btn btn-outline-white" href="<?= url('/help') ?>">Help Centre</a></div></div></div></section>
