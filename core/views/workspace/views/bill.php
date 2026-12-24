<?php $D = $GLOBALS['NV_DATA']; ?>
<div class="card card-pad-lg" data-bill style="max-width:760px"><script type="application/json"><?= json_script(['billers' => $D['billers']]) ?></script>
  <div class="form-grid">
    <div class="field"><label for="wb-cat">Bill type</label><select class="select" id="wb-cat" name="category"><option value="">All types</option><?php foreach ($D['billCategories'] as $s => $c): ?><option value="<?= e($s) ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="wb-ct">Country</label><select class="select" id="wb-ct" name="country"><option value="">All countries</option><?php foreach (['NG', 'GH', 'KE', 'ZA'] as $c): ?><option value="<?= $c ?>"><?= e($D['countries'][$c]['name']) ?></option><?php endforeach; ?></select></div>
    <div class="field full"><label for="wb-b">Provider</label><select class="select" id="wb-b" name="biller"></select></div>
    <div class="field full"><label for="wb-r" data-out="idlabel">Account number</label><div class="input-group"><input class="input" id="wb-r" name="reference" inputmode="numeric" maxlength="16"><button type="button" class="btn" data-bill-verify style="border-radius:0 12px 12px 0">Check</button></div></div>
    <div class="field full" data-out="verify" aria-live="polite"></div>
    <div class="field full" data-pkg-wrap hidden><label for="wb-p">Package</label><select class="select" id="wb-p" name="package"></select></div>
    <div class="field full" data-amt-wrap><label for="wb-a">Amount (USD)</label><input class="input" id="wb-a" name="amount" type="number" min="1" max="500"></div>
  </div>
  <div class="mt-16"><div class="summary-row"><span>Amount</span><strong data-out="amount">-</strong></div><div class="summary-row"><span>Fee</span><span data-out="fee">-</span></div><div class="summary-row total"><span>Total</span><span data-out="total">-</span></div></div>
  <button class="btn btn-primary mt-16" data-bill-add><?= icon('shopping-cart-2-line') ?>Add to cart</button>
</div>
