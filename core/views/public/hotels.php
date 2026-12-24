<?= page_hero('Hotel search', 'Search places to stay by destination, dates, rooms and guests.', [['Travel', url('/travel')], ['Hotels']], 'travel') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px">
  <div class="card card-pad-lg"><?php partial('hotel-form', []); ?></div>
  <div class="grid gap-16"><div class="media-frame"><img src="<?= e(asset('img/media/happy-traveller.webp')) ?>" alt="A happy traveller in front of world landmarks" loading="lazy"></div><?= notice('info', '<p>Rates and availability are confirmed with the property before you pay. Nothing is reserved until you confirm.</p>', 'information-line') ?></div>
</div></section>
<?php partial('sales-sections', ['key' => 'hotels']); ?>
