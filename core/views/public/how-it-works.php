<?= page_hero('How NESVRA works', 'Find what you need, pay securely and receive it digitally. Most orders take a few minutes from search to delivery.', [['How NESVRA works']]) ?>
<section class="section section-white"><div class="container">
  <div class="steps-row">
    <?php foreach ([['search-line', 'ib-purple', 'Find it', 'Search or browse by category, brand or country. Every product shows where it works and how it is delivered.'], ['shopping-cart-2-line', 'ib-emerald', 'Add to cart', 'Choose a value or plan and add recipient details where needed. Mix gift cards, recharges and more in one cart.'], ['secure-payment-line', 'ib-cyan', 'Pay securely', 'See the full price, fees and total before you pay with an enabled method for your country.'], ['mail-send-line', 'ib-pink', 'Receive it', 'Codes arrive in your account and by email. Recharges go straight to the phone. We confirm only what the supplier confirms.']] as $s): ?>
    <div class="card step-card"><span class="icon-bubble <?= $s[1] ?>"><?= icon($s[0]) ?></span><h3 class="mt-16"><?= e($s[2]) ?></h3><p class="muted mb-0"><?= e($s[3]) ?></p></div>
    <?php endforeach; ?>
  </div>
</div></section>
<section class="section"><div class="container grid g-2 items-center" style="gap:48px">
  <div><h2>What happens behind the scenes</h2>
    <ul class="timeline mt-24">
      <li class="is-done"><strong>Order created</strong> with a unique reference.<time>Immediately after you confirm</time></li>
      <li class="is-done"><strong>Payment confirmed</strong> by the payment provider.<time>Seconds to minutes</time></li>
      <li class="is-current"><strong>Fulfilment</strong> from managed inventory or an approved supplier.<time>Usually under 5 minutes</time></li>
      <li><strong>Delivery verified</strong> and your receipt is ready.<time>When the supplier confirms</time></li>
    </ul>
    <?= notice('info', '<p>If a supplier is slow to answer we show your order as pending and check the status before trying again. That prevents double delivery and double charges.</p>') ?>
  </div>
  <div class="media-frame"><img src="<?= e(asset('img/media/phone-hand.webp')) ?>" alt="A customer using the NESVRA app" loading="lazy"></div>
</div></section>
<section class="section section-white"><div class="container"><?= section_head('For businesses', 'Agents, merchants, corporates and developers get their own workspace.', url('/business'), 'Business') ?>
<div class="grid g-4"><?php foreach ([['Agents', '/business/agents', 'user-star-line'], ['Merchants', '/business/merchants', 'store-2-line'], ['Corporate', '/business/corporate', 'building-2-line'], ['Developers', '/developers', 'code-s-slash-line']] as $b): ?><a class="card card-hover feature-card" href="<?= url($b[1]) ?>" style="color:inherit;text-decoration:none"><span class="icon-bubble ib-emerald"><?= icon($b[2]) ?></span><h3><?= e($b[0]) ?></h3></a><?php endforeach; ?></div></div></section>
