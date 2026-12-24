<?php $q = fn($k) => is_string($_GET[$k] ?? null) ? $_GET[$k] : ''; $from = strtoupper(substr($q('from'), 0, 3)); $to = strtoupper(substr($q('to'), 0, 3)); ?>
<section class="page-hero tone-travel"><div class="container"><?= breadcrumbs([['Travel', url('/travel')], ['Flights', url('/flights')], ['Results']]) ?><h1><?= e($from ?: '?') ?> to <?= e($to ?: '?') ?></h1><p class="lead"><?= e($q('depart')) ?><?= $q('trip') === 'return' ? ' to ' . e($q('return')) : '' ?> · <?= (int) ($q('adults') ?: 1) ?> adult(s) · <?= e(ucfirst($q('cabin') ?: 'economy')) ?></p>
<details class="card card-pad mt-16"><summary class="bold" style="cursor:pointer">Change search</summary><div class="mt-16"><?php partial('flight-form', []); ?></div></details></div></section>
<section class="section-sm"><div class="container listing">
  <aside class="card card-pad filter-panel" aria-label="Filters"><h2 style="font-size:1.05rem">Filters</h2>
    <div class="filter-group"><h3 style="font-size:.86rem">Stops</h3><?php foreach (['any' => 'Any', '0' => 'Direct only', '1' => '1 stop', '2' => '2 stops'] as $v => $l): ?><label class="check"><input type="radio" name="stops" value="<?= $v ?>"<?= $v === 'any' ? ' checked' : '' ?>><?= $l ?></label><?php endforeach; ?></div>
    <div class="filter-group"><label class="label" for="fr-a">Airline</label><select class="select mt-8" id="fr-a" name="airline"></select></div>
    <div class="filter-group"><label class="label" for="fr-s">Sort by</label><select class="select mt-8" id="fr-s" name="sort"><option value="price">Lowest price</option><option value="duration">Shortest</option><option value="dep">Earliest departure</option></select></div></aside>
  <div><div class="listing-bar"><p class="mb-0"><strong data-fr-count>0</strong> offers</p></div><div class="grid gap-16" data-flight-results aria-live="polite"></div>
  <p class="xs muted mt-16">Fares include taxes and are confirmed with the airline before you pay. Prices may change until the booking is confirmed.</p></div>
</div></section>
