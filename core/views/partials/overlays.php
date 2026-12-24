<!-- Rihana assistant -->
<button class="rihana-launcher no-print" data-rihana-open aria-expanded="false" aria-controls="rihana" data-module="rihana"><span class="r-av" aria-hidden="true">R</span><span class="r-label">Ask Rihana</span></button>
<section class="rihana-panel" id="rihana" role="dialog" aria-label="Chat with Rihana" aria-modal="false">
  <div class="r-head"><span class="r-av" aria-hidden="true">R</span><div><strong>Rihana</strong><small>NESVRA assistant · a person is available on request</small></div><button type="button" data-rihana-close aria-label="Minimise chat"><?= icon('subtract-line') ?></button></div>
  <div class="r-notice">Never share passwords, PINs, codes or card numbers in chat. Rihana never makes purchases for you.</div>
  <div class="r-msgs" aria-live="polite"></div>
  <div class="r-quick">
    <button type="button" class="chip" data-rq="Find a gift card for gaming">Gaming gift card</button>
    <button type="button" class="chip" data-rq="eSIM for Europe">eSIM for travel</button>
    <button type="button" class="chip" data-rq="Recharge airtime Nigeria">Send airtime</button>
    <button type="button" class="chip" data-rq="Where is my order">Track order</button>
    <button type="button" class="chip" data-rq="Talk to a human">Talk to a person</button>
  </div>
  <form class="r-input"><label class="sr-only" for="r-in">Message Rihana</label><input id="r-in" type="text" maxlength="400" placeholder="Type your question" autocomplete="off"><button class="btn btn-primary btn-icon" type="submit" aria-label="Send"><?= icon('send-plane-2-fill', 'flip-rtl') ?></button></form>
  <div class="flex justify-between" style="padding:0 14px 10px;background:#fff"><button type="button" class="link-btn xs" data-rihana-clear>Clear chat</button><button type="button" class="link-btn xs" data-rihana-end>End chat and rate</button></div>
</section>

<!-- Shared confirm dialog -->
<div class="modal" id="nv-confirm" role="dialog" aria-modal="true" aria-labelledby="nv-confirm-t" aria-hidden="true">
  <div class="modal-box">
    <div class="modal-head"><h2 id="nv-confirm-t" data-c-title>Please confirm</h2><button class="tool-btn modal-x" data-modal-close aria-label="Close"><?= icon('close-line') ?></button></div>
    <div class="modal-body" data-c-body></div>
    <div class="modal-foot"><button class="btn" data-modal-close>Cancel</button><button class="btn btn-primary" data-c-ok>Confirm</button></div>
  </div>
</div>

<!-- Cookie consent -->
<div id="cookie-consent" hidden class="no-print" style="position:fixed;left:16px;right:16px;bottom:16px;z-index:140;max-width:440px" role="region" aria-label="Cookie preferences">
  <div class="card card-pad" style="box-shadow:var(--sh-lg)">
    <h2 style="font-size:1.05rem"><?= icon('cookie-line') ?> Cookies on NESVRA</h2>
    <p class="small muted">We use necessary cookies to remember your country, language, currency and cart. With your permission we also use analytics and marketing cookies. You can change your choice at any time.</p>
    <div class="flex wrap gap-8"><button class="btn btn-primary btn-sm" data-consent="all">Accept all</button><button class="btn btn-sm" data-consent="necessary">Necessary only</button><a class="btn btn-ghost btn-sm" href="<?= url('/cookie-settings') ?>">Choose</a></div>
  </div>
</div>
<div class="toasts" role="status" aria-live="polite"></div>

<!-- Step-up verification for sensitive actions (assets/js/api.js NV.stepUp) -->
<div class="modal" id="nv-stepup" role="dialog" aria-modal="true" aria-labelledby="nv-stepup-t" aria-hidden="true">
  <form class="modal-box stepup-box" novalidate>
    <div class="modal-head"><h2 id="nv-stepup-t"><?= icon('shield-keyhole-line') ?> Confirm it's you</h2><button type="button" class="tool-btn modal-x" data-modal-close aria-label="Close"><?= icon('close-line') ?></button></div>
    <div class="modal-body">
      <p class="small">For your security we need a verification code to <strong data-su-action>continue</strong>.</p>
      <div class="flex wrap gap-8 mb-16" data-su-methods role="group" aria-label="Verification method"></div>
      <p class="small muted" data-su-info aria-live="polite"></p>
      <div class="field"><span class="label" id="su-l">6-digit code</span><div class="otp-inputs" role="group" aria-labelledby="su-l"><?php for ($i = 1; $i <= 6; $i++): ?><input inputmode="numeric" maxlength="1" aria-label="Digit <?= $i ?>" autocomplete="<?= $i === 1 ? 'one-time-code' : 'off' ?>"><?php endfor; ?></div></div>
      <div class="field-error" data-su-error role="alert" hidden></div>
      <div class="flex justify-between items-center wrap gap-8 mt-8"><span class="xs muted" data-su-expiry aria-live="off"></span><button type="button" class="link-btn small" data-su-resend>Request a new code</button></div>
      <label class="check small mt-16"><input type="checkbox" data-su-trust> Trust this device for 30 days for sign-in checks</label>
      <p class="xs muted mt-8 mb-0">Lost access to your codes? <a href="<?= url('/two-factor/recovery') ?>">Use a recovery code</a>. Money movements always ask for a code, even on trusted devices.</p>
    </div>
    <div class="modal-foot"><button type="button" class="btn" data-modal-close>Cancel</button><button class="btn btn-primary" type="submit" data-su-submit>Verify and continue</button></div>
  </form>
</div>
