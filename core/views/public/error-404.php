<section class="section"><div class="container-narrow text-center">
  <div class="icon-bubble ib-purple center-x" style="width:84px;height:84px;font-size:2.2rem;border-radius:26px"><?= icon('compass-3-line') ?></div>
  <h1 class="mt-24">We could not find that page</h1>
  <p class="lead">The link may be old, or the page may have moved. <?= !empty($message) ? e($message) : '' ?></p>
  <form class="hero-search center-x" role="search" action="<?= url('/search') ?>"><?= route_field('/search') ?><div class="search-field"><?= icon('search-line') ?><label class="sr-only" for="nf-q">Search</label><input id="nf-q" name="q" data-search placeholder="Search products and help"></div><button class="btn btn-primary">Search</button></form>
  <div class="flex wrap gap-12 justify-center mt-24"><a class="btn btn-primary" href="<?= url('/') ?>">Go to the homepage</a><a class="btn" href="<?= url('/marketplace') ?>">Browse the marketplace</a><a class="btn" href="<?= url('/help') ?>">Help Centre</a></div>
</div></section>
