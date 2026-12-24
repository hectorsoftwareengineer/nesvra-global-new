<?php $step = max(1, min(4, (int) ($_GET['step'] ?? 1))); ?>
<?= page_hero('Checkout', 'Four short steps. You see the full price before you confirm.', [['Cart', url('/cart')], ['Checkout']]) ?>
<section class="section-sm"><div class="container">
  <div data-checkout data-wizard data-start="<?= $step ?>">
    <ol class="stepper"><li>1. Review</li><li>2. Your details</li><li>3. Payment</li><li>4. Confirm</li></ol>
    <div class="grid items-start" style="grid-template-columns:1.6fr 1fr;gap:28px">
      <div>
        <section class="wizard-step card card-pad-lg" aria-labelledby="co-1"><h2 id="co-1" style="font-size:1.2rem">Review your items</h2><div data-co-items></div>
          <?= notice('info', '<p>Digital items may be delivered separately. Recharges and bills are sent to the numbers and accounts shown.</p>') ?>
          <div class="flex justify-between mt-16"><a class="btn" href="<?= url('/cart') ?>">Edit cart</a><button class="btn btn-primary" data-wz-next>Continue</button></div></section>
        <section class="wizard-step card card-pad-lg" aria-labelledby="co-2"><h2 id="co-2" style="font-size:1.2rem">Your details</h2>
          <p class="small muted">Already have an account? <a href="<?= url('/login') ?>">Sign in</a> to use saved details.</p>
          <div class="form-grid"><?= field('name', 'Full name', 'text', ['required' => true, 'autocomplete' => 'name', 'id' => 'co-name']) ?><?= field('email', 'Email for receipts and codes', 'email', ['required' => true, 'autocomplete' => 'email', 'id' => 'co-email']) ?><?= field('phone', 'Mobile number (optional)', 'tel', ['autocomplete' => 'tel', 'id' => 'co-phone']) ?><?= field('country', 'Country', 'select', ['required' => true, 'options' => country_options(), 'selected' => market() === 'GLOBAL' ? '' : market(), 'id' => 'co-country']) ?></div>
          <label class="check mt-16 small"><input type="checkbox" name="create_account">Create an account with these details so I can find my orders later</label>
          <div class="flex justify-between mt-16"><button class="btn" data-wz-prev>Back</button><button class="btn btn-primary" data-wz-next>Continue</button></div></section>
        <section class="wizard-step card card-pad-lg" aria-labelledby="co-3"><h2 id="co-3" style="font-size:1.2rem">How would you like to pay?</h2>
          <div class="grid gap-12" role="radiogroup" aria-label="Payment method">
          <?php foreach ([['Card', 'bank-card-line', 'Visa and Mastercard debit and credit cards, on the payment provider\'s secure page.', true], ['Bank transfer', 'bank-line', 'Pay from your bank. Confirmation can take a few minutes.', true], ['Mobile money', 'smartphone-line', 'Where supported in your country.', in_array(market(), ['GH', 'KE', 'NG', 'SN', 'CI', 'GLOBAL'], true)], ['USSD', 'hashtag', 'Nigeria and Ghana where supported.', in_array(market(), ['NG', 'GH', 'GLOBAL'], true)], ['NESVRA wallet', 'wallet-3-line', 'Needs a verified account in a market where wallets are licensed.', false]] as $i => $m): ?>
            <label class="card card-pad flex items-center gap-12" style="cursor:pointer<?= $m[3] ? '' : ';opacity:.6' ?>"><input type="radio" name="pay_method" value="<?= e($m[0]) ?>"<?= $i === 0 ? ' checked' : '' ?><?= $m[3] ? '' : ' disabled' ?> style="accent-color:var(--purple);width:18px;height:18px"><span class="icon-bubble ib-purple"><?= icon($m[1]) ?></span><span class="grow"><strong><?= e($m[0]) ?></strong><span class="small muted" style="display:block"><?= e($m[2]) ?></span></span><?= $m[3] ? '' : badge('Not available in your market') ?></label>
          <?php endforeach; ?></div>
          <?= notice('info', '<p><strong>Secure payment.</strong> Card details are entered on the payment provider\'s secure page, so card numbers never touch NESVRA servers. You see the exact amount in your currency before you pay.</p>', 'lock-2-line') ?>
          <div class="flex justify-between mt-16"><button class="btn" data-wz-prev>Back</button><button class="btn btn-primary" data-wz-next>Continue</button></div></section>
        <section class="wizard-step card card-pad-lg" aria-labelledby="co-4"><h2 id="co-4" style="font-size:1.2rem">Confirm your order</h2>
          <dl class="kv"><dt>Email</dt><dd data-co-email>-</dd><dt>Payment method</dt><dd data-co-pm>-</dd></dl>
          <div class="field mt-16"><label class="check" for="co-terms"><input type="checkbox" id="co-terms" required>I agree to the <a href="<?= url('/legal/terms') ?>">Terms</a> and understand that delivered codes cannot usually be refunded (<a href="<?= url('/legal/refunds') ?>">refund policy</a>).</label></div>
          <?= notice('info', '<p>When you place the order we take you to the payment step. Codes, recharges and eSIMs are delivered only after the payment is confirmed.</p>', 'shield-check-line') ?>
          <div class="flex justify-between mt-16"><button class="btn" data-wz-prev>Back</button><button class="btn btn-primary btn-lg" data-place-order><?= icon('lock-2-line') ?>Place order and pay</button></div></section>
      </div>
      <aside class="card card-pad sticky-side"><h2 style="font-size:1.15rem">Summary</h2><div data-co-summary></div></aside>
    </div>
  </div>
</div></section>
<style>@media (max-width:1020px){[data-checkout] .grid{grid-template-columns:1fr!important}}</style>
