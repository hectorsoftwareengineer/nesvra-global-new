<?php
$D = $GLOBALS['NV_DATA']; $p = db()->product($params['slug'] ?? '');
if (!$p || $p['division'] !== $division) not_found('We could not find that product.');
$d = $D['divisions'][$division]; $subLabel = $d['subs'][$p['sub']] ?? $p['sub'];
page_meta(['title' => $p['name'], 'description' => $p['name'] . ' from ' . $p['brand'] . '. ' . $subLabel . ', ' . countries_label($p['countries']) . '. From ' . money($p['price_from']) . '. Digital delivery.', 'viewed' => $p['slug'], 'og_type' => 'product']);
$avail = available_in_market($p);
$GLOBALS['NV_PAGE']['jsonld'][] = ['@context' => 'https://schema.org', '@type' => 'Product', 'name' => $p['name'], 'brand' => ['@type' => 'Brand', 'name' => $p['brand']], 'category' => $subLabel, 'sku' => $p['id'],
  'description' => $p['name'] . ' from ' . $p['brand'] . ', delivered digitally by NESVRA.', 'offers' => ['@type' => 'AggregateOffer', 'priceCurrency' => 'USD', 'lowPrice' => round($p['price_from'], 2), 'highPrice' => round(max($p['denominations']) * (1 - $p['discount'] / 100), 2), 'availability' => 'https://schema.org/PreOrder']];
$related = array_slice(array_values(array_filter(db()->products(['division' => $division]), fn($x) => $x['slug'] !== $p['slug'] && ($x['sub'] === $p['sub'] || $x['brand'] === $p['brand']))), 0, 4);
if (count($related) < 4) $related = array_slice(array_merge($related, array_values(array_filter(db()->products(['division' => $division]), fn($x) => $x['slug'] !== $p['slug']))), 0, 4);
$isGift = $division === 'gift-cards';
$faqs = [['How will I receive it?', e($p['delivery']) . '. ' . e($p['delivery_estimate']) . '.'], ['Where can I use it?', $p['countries'] === '*' ? 'This product is sold as global and can be redeemed in most markets the brand serves.' : 'Only in: ' . e(implode(', ', array_map(fn($c) => $D['countries'][$c]['name'] ?? $c, $p['countries']))) . '. It will not work on accounts from other countries.'], ['Can I get a refund?', 'Only if the code is not delivered, or is faulty and has not been redeemed. See the <a href="' . url('/legal/refunds') . '">refund policy</a>.'], ['Does it expire?', 'Expiry depends on the brand. The delivered code shows any expiry date. The brand\'s terms are shown with your code.']];
faq_jsonld($faqs);
$steps = $division === 'gaming' ? ['Sign in to the game store or game.', 'Open the redeem or add funds section.', 'Enter the code and confirm.'] : ($division === 'digital-products' ? ['Download the software or open the service from the official link.', 'Choose activate or redeem.', 'Paste your key or code.'] : ['Open the ' . $p['brand'] . ' website or app.', 'Go to "redeem gift card".', 'Enter the code and PIN if one is provided.']);
?>
<section class="page-hero tone-<?= e($d['tone']) ?>" style="padding-bottom:56px"><div class="container">
  <?= breadcrumbs([[$d['name'], url('/' . $division)], [$subLabel, url('/' . $division . '/' . $p['sub'])], [$p['name']]]) ?>
  <div class="grid g-2 items-start mt-16" style="gap:40px">
    <div>
      <div class="p-art" style="background:<?= grad($p['colors']) ?>;border-radius:28px;aspect-ratio:16/10;box-shadow:var(--sh-lg);padding:28px">
        <div class="p-art-row"><span class="p-brand" style="font-size:2rem"><?= e($p['brand']) ?></span></div>
        <div class="p-art-row"><span class="p-chip" style="width:48px;height:36px"></span><?= icon($p['icon'], 'p-art-icon') ?></div>
      </div>
      <div class="grid g-3 mt-16">
        <div class="card card-pad text-center"><div class="xs muted">Delivery</div><strong class="small"><?= $p['source'] === 'manual' ? 'Managed stock' : 'Supplier' ?></strong></div>
        <div class="card card-pad text-center"><div class="xs muted">Usually arrives</div><strong class="small"><?= $p['source'] === 'manual' ? '15 minutes' : '5 minutes' ?></strong></div>
        <div class="card card-pad text-center"><div class="xs muted">Region</div><strong class="small"><?= e(countries_label($p['countries'])) ?></strong></div>
      </div>
    </div>
    <div>
      <div class="flex gap-8 wrap mb-8"><span class="badge badge-info"><?= e($subLabel) ?></span><span class="tag-source"><?= $p['source'] === 'manual' ? 'NESVRA managed inventory' : 'Provider supplied' ?></span><?php if ($p['discount']): ?><span class="tag-discount">-<?= (int) $p['discount'] ?>%</span><?php endif; ?></div>
      <h1 style="font-size:clamp(1.8rem,3.4vw,2.6rem)"><?= e($p['name']) ?></h1>
      <p class="muted"><?= e($d['intro']) ?></p>
      <p class="avail<?= $avail ? '' : ' no' ?>" style="font-size:.9rem"><?= icon($avail ? 'checkbox-circle-fill' : 'close-circle-fill') ?><?= $avail ? 'Available in your selected market' : 'Not sold in your selected market. Change your market in the header to buy.' ?></p>
      <form class="card card-pad mt-16" data-product-form="<?= json_attr(['slug' => $p['slug'], 'name' => $p['name'], 'division' => $p['division'], 'discount' => $p['discount'], 'colors' => $p['colors'], 'icon' => $p['icon'], 'url' => product_url($p), 'source' => $p['source']]) ?>" novalidate>
        <span class="label">Choose a value</span>
        <div class="amount-chips mt-8" data-chip-group role="group" aria-label="Value"><?php foreach ($p['denominations'] as $i => $v): ?><button type="button" class="amount-chip<?= $i === 0 ? ' is-active' : '' ?>" data-chip-toggle="<?= $v ?>" data-denom="<?= $v ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= money($v) ?></button><?php endforeach; ?></div>
        <?php if ($p['variable']): ?><div class="field mt-16"><label for="cv">Or enter a value (<?= money($p['variable'][0]) ?> to <?= money($p['variable'][1]) ?>, in USD)</label><input class="input" id="cv" name="custom_value" type="number" min="<?= $p['variable'][0] ?>" max="<?= $p['variable'][1] ?>" step="1"></div><?php endif; ?>
        <div class="form-grid mt-16">
          <div class="field"><label for="qty">Quantity</label><select class="select" id="qty" name="qty"><?php for ($i = 1; $i <= 10; $i++): ?><option><?= $i ?></option><?php endfor; ?></select></div>
          <?php if ($isGift): ?><div class="field"><label for="dlv">Send to</label><select class="select" id="dlv" name="delivery"><option value="self">My account and email</option><option value="gift">Someone else as a gift</option></select></div><?php endif; ?>
        </div>
        <?php if ($isGift): ?><div class="form-grid mt-16" data-gift-fields hidden>
          <?= field('recipient_name', 'Recipient name', 'text', ['id' => 'rn', 'maxlength' => 60, 'required' => true]) ?><?= field('recipient_email', 'Recipient email', 'email', ['id' => 're', 'required' => true]) ?>
          <?= field('message', 'Gift message (optional)', 'textarea', ['id' => 'rm', 'maxlength' => 240, 'full' => true, 'hint' => 'Up to 240 characters.']) ?>
        </div><?php endif; ?>
        <div class="flex justify-between items-end mt-16"><div><div class="xs muted" data-face-value></div><div style="font-family:var(--font-head);font-size:1.8rem;font-weight:800" data-unit-price aria-live="polite"><?= money($p['price_from']) ?></div><div class="xs muted">Shown in <?= e(currency()) ?> at an indicative rate; checkout shows the exact amount. No fee on gift cards and digital products.</div></div></div>
        <div class="flex gap-8 mt-16"><button class="btn btn-accent btn-lg grow" type="submit"<?= $avail ? '' : ' disabled' ?>><?= icon('shopping-cart-2-line') ?><?= e(t('act.add_to_cart')) ?></button><button class="btn btn-primary btn-lg grow" type="submit" data-buy-now<?= $avail ? '' : ' disabled' ?>><?= e(t('act.buy_now')) ?></button><button type="button" class="btn btn-lg btn-icon" data-wish="<?= e($p['slug']) ?>" aria-pressed="false" aria-label="Add to wishlist"><?= icon('heart-3-line') ?></button></div>
      </form>
    </div>
  </div>
</div></section>
<section class="section-sm section-white"><div class="container grid g-2 items-start" style="gap:40px">
  <div>
    <div class="tabs" role="tablist" aria-label="Product information">
      <button class="tab" role="tab" id="t-desc" aria-controls="p-desc" aria-selected="true">Details</button>
      <button class="tab" role="tab" id="t-red" aria-controls="p-red" aria-selected="false" tabindex="-1">How to redeem</button>
      <button class="tab" role="tab" id="t-res" aria-controls="p-res" aria-selected="false" tabindex="-1">Restrictions</button>
    </div>
    <div class="tab-panel prose" role="tabpanel" id="p-desc" aria-labelledby="t-desc">
      <p><?= e($p['name']) ?> is a <?= e(strtolower($subLabel)) ?> product from <?= e($p['brand']) ?>, delivered digitally by NESVRA. Choose a value, pay securely and receive your <?= $p['division'] === 'digital-products' ? 'licence key or activation code' : 'code' ?> by email and in your account, usually within minutes. <?= e($p['delivery_estimate'] ?? '') ?></p><p>Before you buy, check the region: <?= e(countries_label($p['countries'])) ?>. Codes are locked to the region shown and cannot be used elsewhere.</p>
      <dl class="kv"><dt>Brand</dt><dd><?= e($p['brand']) ?></dd><dt>Category</dt><dd><?= e($subLabel) ?></dd><dt>Values</dt><dd><?= e(implode(', ', array_map(fn($v) => money($v), $p['denominations']))) ?><?= $p['variable'] ? ' or a custom value' : '' ?></dd><dt>Face value currency</dt><dd>USD</dd><dt>Delivery</dt><dd><?= e($p['delivery']) ?></dd><dt>Delivery estimate</dt><dd><?= e($p['delivery_estimate']) ?></dd><dt>Product ID</dt><dd class="mono"><?= e($p['id']) ?></dd><dt>Published</dt><dd><?= e(fdate($p['created'])) ?></dd></dl>
    </div>
    <div class="tab-panel prose" role="tabpanel" id="p-red" aria-labelledby="t-red" hidden><ol><?php foreach ($steps as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ol><p>Keep your code private. NESVRA will never ask you for it.</p></div>
    <div class="tab-panel prose" role="tabpanel" id="p-res" aria-labelledby="t-res" hidden><ul><li>Region: <?= e($p['countries'] === '*' ? 'global' : implode(', ', array_map(fn($c) => $D['countries'][$c]['name'] ?? $c, $p['countries']))) ?>.</li><li>Cannot be exchanged for cash.</li><li>Delivered codes cannot be cancelled.</li><li>Maximum 10 per order.</li></ul></div>
  </div>
  <div><h2 style="font-size:1.3rem">Frequently asked questions</h2><?= faq_list($faqs, 'pfaq') ?></div>
</div></section>
<section class="section-sm"><div class="container"><?= section_head('Related products', '', url('/' . $division . '/' . $p['sub']), 'More in ' . $subLabel) ?><div class="grid g-4"><?php foreach ($related as $r) echo product_card($r); ?></div></div></section>
