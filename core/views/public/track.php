<?= page_hero(!empty($lookup) ? 'Order lookup' : 'Track an order', 'Enter your order reference and the email you used. Orders started on this device are listed too.', [['Track an order']]) ?>
<section class="section-sm"><div class="container grid g-2 items-start" style="gap:28px">
  <form class="card card-pad-lg" data-validate data-track-order><div data-fail-panel hidden class="mb-16"></div>
    <?= field('ref', 'Order reference', 'text', ['required' => true, 'placeholder' => 'For example ORD-012345 or NV-AB12CD34', 'pattern' => '[A-Za-z]{2,3}-[A-Za-z0-9]{6,10}', 'data-msg-pattern' => 'Use the format shown on your receipt, for example ORD-012345.']) ?>
    <div class="mt-16"><?= field('email', 'Email used for the order', 'email', ['required' => true]) ?></div>
    <button class="btn btn-primary mt-16" type="submit">Find my order</button>
    <p class="xs muted mt-16 mb-0">For your security we only show order details when the reference and email match.</p></form>
  <div class="card card-pad"><h2 style="font-size:1.1rem">Recent orders on this device</h2><div data-recent-orders></div></div>
</div></section>
