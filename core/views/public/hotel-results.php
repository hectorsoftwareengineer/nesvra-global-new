<?php $city = is_string($_GET['city'] ?? null) ? $_GET['city'] : ''; ?>
<script type="application/json" id="nv-hotels"><?= json_script(array_values(sample_hotels())) ?></script>
<section class="page-hero tone-travel"><div class="container"><?= breadcrumbs([['Travel', url('/travel')], ['Hotels', url('/hotels')], ['Results']]) ?><h1>Hotels in <?= e($city ?: 'all cities') ?></h1><p class="lead"><?= e(($_GET['checkin'] ?? '') . ' to ' . ($_GET['checkout'] ?? '')) ?> · <?= (int) ($_GET['rooms'] ?? 1) ?> room(s) · <?= (int) ($_GET['guests'] ?? 2) ?> guest(s)</p>
<details class="card card-pad mt-16"><summary class="bold" style="cursor:pointer">Change search</summary><div class="mt-16"><?php partial('hotel-form', []); ?></div></details></div></section>
<section class="section-sm"><div class="container listing">
  <aside class="card card-pad filter-panel" aria-label="Filters"><h2 style="font-size:1.05rem">Filters</h2>
    <div class="filter-group"><label class="label" for="hr-st">Minimum stars</label><select class="select mt-8" id="hr-st" name="stars"><option value="">Any</option><option value="3">3 stars and up</option><option value="4">4 stars and up</option><option value="5">5 stars</option></select></div>
    <div class="filter-group"><label class="label" for="hr-so">Sort by</label><select class="select mt-8" id="hr-so" name="hsort"><option value="price">Lowest price</option><option value="rating">Guest score</option></select></div></aside>
  <div><div class="listing-bar"><p class="mb-0"><strong data-hr-count>0</strong> properties</p></div><div class="grid gap-16" data-hotel-results aria-live="polite"></div></div>
</div></section>
