<?php
$st = is_string($_GET['status'] ?? null) ? $_GET['status'] : 'pending';
$ref = preg_replace('/[^A-Z0-9\-]/', '', strtoupper((string) ($_GET['ref'] ?? '')));
$map = [
  'success' => ['checkbox-circle-line', 'ib-emerald', 'Payment confirmed', 'Your payment was confirmed by the payment provider. Delivery is in progress and your codes will appear in your account.'],
  'failed' => ['close-circle-line', 'ib-pink', 'Payment not completed', 'Your payment was declined or cancelled, so no money was taken. Try again or choose another payment method.'],
  'pending' => ['time-line', 'ib-yellow', 'Waiting for confirmation', 'We are waiting for your payment provider. Please do not pay again. This page updates when we hear back.'],
  'unavailable' => ['error-warning-line', 'ib-yellow', 'We couldn\'t start your payment', 'The payment service is not available right now, so your order was not placed and nothing has been charged. Your cart is saved, so you can try again later.'],
];
$m = $map[$st] ?? $map['pending'];
page_meta(['title' => $m[2]]);
?>
<?= page_hero('Payment', 'The result of your payment, as confirmed by the payment provider.', [['Cart', url('/cart')], ['Payment']]) ?>
<section class="section-sm"><div class="container-narrow"><div class="card card-pad-lg text-center"><div class="icon-bubble <?= $m[1] ?> center-x" style="width:72px;height:72px;font-size:2rem"><?= icon($m[0]) ?></div><h2 class="mt-16"><?= e($m[2]) ?></h2><p class="muted"><?= e($m[3]) ?></p>
<?php if ($ref): ?><p class="small">Reference <span class="mono"><?= e($ref) ?></span></p><?php endif; ?>
<div class="flex wrap gap-8 justify-center mt-16">
  <?php if (in_array($st, ['failed', 'unavailable'], true)): ?><a class="btn btn-primary" href="<?= url('/cart') ?>"><?= icon('shopping-cart-2-line') ?>Return to cart</a><a class="btn" href="<?= url('/help/payments') ?>">Payment help</a>
  <?php elseif ($st === 'success' && $ref): ?><a class="btn btn-primary" href="<?= url('/order/confirmation/' . $ref) ?>">View order</a>
  <?php else: ?><a class="btn" href="<?= url('/track-order') ?>">Track an order</a><?php endif; ?>
</div>
<p class="xs muted mt-16 mb-0">This page shows the status reported by the payment provider. We never mark an order as paid from your browser.</p></div></div></section>
