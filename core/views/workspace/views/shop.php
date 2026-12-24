<?php $div = $it['division'] ?? null; $list = db()->products(['division' => $div]); ?>
<div data-grid data-per="12">
  <div class="listing-bar"><div class="flex gap-8 wrap items-center"><div class="search-field" style="max-width:280px"><?= icon('search-line') ?><label class="sr-only" for="sh-q">Filter products</label><input id="sh-q" name="q" data-f placeholder="Filter products"></div>
  <?php if (!$div): ?><label class="sr-only" for="sh-c">Category</label><select class="select" id="sh-c" name="cat" data-f style="width:auto"><option value="">All categories</option><option value="gift-cards">Gift cards</option><option value="gaming">Gaming</option><option value="digital-products">Digital products</option></select><?php endif; ?></div>
  <div class="flex gap-8 items-center"><span class="small muted"><strong data-grid-count><?= count($list) ?></strong> products</span><label class="sr-only" for="sh-s">Sort</label><select class="select" id="sh-s" name="sort" data-f style="width:auto"><option value="popular">Popular</option><option value="price-asc">Price low to high</option><option value="newest">Newest</option></select></div></div>
  <?php if (in_array($GLOBALS['NV_PAGE']['env'], ['agent', 'merchant', 'corporate'], true)): ?><?= notice('info', '<p>Business accounts see retail prices here. Your buy price and margin are on the <a href="' . url($ws['base'] . ($GLOBALS['NV_PAGE']['env'] === 'merchant' ? '/pricing' : '/catalogue')) . '">price list</a>.</p>') ?><div class="mb-16"></div><?php endif; ?>
  <div class="grid g-4" data-grid-items><?php foreach ($list as $p) echo product_card($p); ?></div>
  <div data-grid-empty hidden class="card"><?= empty_state('No products match', 'Clear the filter to see everything.') ?></div>
  <nav class="pager mt-24 justify-center" aria-label="Pagination" data-grid-pager></nav>
</div>
