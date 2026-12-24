<?= page_hero('Your cart', 'Items stay in your cart on this device. Travel bookings use their own checkout and are not added here.', [['Cart']]) ?>
<section class="section-sm"><div class="container" data-cart-root>
  <div class="grid items-start" style="grid-template-columns:1.6fr 1fr;gap:28px">
    <div><div data-cart-items><div class="skeleton" style="height:120px"></div></div><div data-cart-saved></div></div>
    <aside class="card card-pad sticky-side"><h2 style="font-size:1.15rem">Order summary</h2>
      <form class="flex gap-8 mb-16" data-promo-form><label class="sr-only" for="promo">Promo code</label><input class="input" id="promo" placeholder="Promo code" autocomplete="off"><button class="btn" type="submit">Apply</button></form><div data-promo-msg class="mb-8 small"></div>
      <label class="check small mb-8"><input type="checkbox" id="use-reward">Use my reward credit (up to <?= money(2) ?>)</label>
      <div data-cart-summary aria-live="polite"></div>
      <div class="flex gap-8 mt-16 wrap"><span class="small muted"><?= icon('lock-2-line') ?> Secure checkout</span><a class="small" href="<?= url('/legal/refunds') ?>">Refund policy</a></div>
    </aside>
  </div>
</div></section>
<style>@media (max-width:1020px){[data-cart-root]>.grid{grid-template-columns:1fr!important}}</style>
