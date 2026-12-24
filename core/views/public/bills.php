<?php $D = $GLOBALS['NV_DATA']; $cat = $category ?? ''; $t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Pay bills in Nigeria, Ghana, Kenya and South Africa. We check the account details before you pay and give you a token or receipt.', $cat ? [['Bills', url('/bills')], [$t]] : [['Bills']], 'bills') ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:32px;grid-template-columns:1.1fr .9fr">
  <div class="card card-pad-lg" data-bill data-category="<?= e($cat) ?>"><script type="application/json"><?= json_script(['billers' => $D['billers']]) ?></script>
    <div class="form-grid">
      <div class="field"><label for="bl-cat">Bill type</label><select class="select" id="bl-cat" name="category"><option value="">All types</option><?php foreach ($D['billCategories'] as $s => $c): ?><option value="<?= e($s) ?>"<?= $s === $cat ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label for="bl-ct">Country</label><select class="select" id="bl-ct" name="country"><option value="">All countries</option><?php foreach (['NG', 'GH', 'KE', 'ZA'] as $c): ?><option value="<?= $c ?>"<?= market() === $c ? ' selected' : '' ?>><?= e($D['countries'][$c]['name']) ?></option><?php endforeach; ?></select></div>
      <div class="field full"><label for="bl-b">Provider</label><select class="select" id="bl-b" name="biller"></select></div>
      <div class="field full"><label for="bl-r" data-out="idlabel">Account, meter or smartcard number</label><div class="input-group"><input class="input" id="bl-r" name="reference" inputmode="numeric" autocomplete="off" maxlength="16"><button type="button" class="btn" data-bill-verify style="border-radius:0 12px 12px 0">Check</button></div></div>
      <div class="field full" data-out="verify" aria-live="polite"></div>
      <div class="field full" data-pkg-wrap hidden><label for="bl-p">Package</label><select class="select" id="bl-p" name="package"></select></div>
      <div class="field full" data-amt-wrap><label for="bl-a">Amount (USD)</label><input class="input" id="bl-a" name="amount" type="number" min="1" max="500" step="0.5"></div>
    </div>
    <div class="card mt-16" style="background:var(--soft);border:0"><div class="card-body" style="padding:14px 18px"><div class="summary-row"><span>Amount</span><strong data-out="amount">-</strong></div><div class="summary-row"><span>Service fee</span><span data-out="fee">-</span></div><div class="summary-row total"><span>Total</span><span data-out="total">-</span></div></div></div>
    <button class="btn btn-primary btn-lg btn-block mt-16" data-bill-add><?= icon('shopping-cart-2-line') ?>Add to cart</button>
    <p class="xs muted mt-16 mb-0">A bill is never shown as paid until the biller confirms it. You get a token or receipt for every payment.</p>
  </div>
  <div class="grid gap-16">
    <?php foreach ($D['billCategories'] as $s => $c): ?><a class="card card-hover card-pad flex items-center gap-12" href="<?= url('/bills/' . $s) ?>" style="color:inherit;text-decoration:none<?= $s === $cat ? ';border-color:var(--orange)' : '' ?>"><span class="icon-bubble ib-yellow"><?= icon($c['icon']) ?></span><strong><?= e($c['name']) ?></strong></a><?php endforeach; ?>
    <a class="btn" href="<?= url('/bills/providers') ?>">All providers</a><a class="btn" href="<?= url('/bills/help') ?>">Bill payment help</a>
  </div>
</div></section>
<?php if (empty($category)) partial('sales-sections', ['key' => 'bills']); ?>
