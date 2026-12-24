<?php
/** Airtime or data recharge widget. $mode = airtime|data, $compact, $country (preselect), $operator (preselect) */
$D = $GLOBALS['NV_DATA'];
$mode = $mode ?? 'airtime';
$svc = $mode === 'data' ? 'data' : 'airtime';
$ctrs = [];
foreach ($D['countries'] as $c => $d) {
    if (in_array($svc, $d['services'], true)) $ctrs[$c] = ['name' => $d['name'], 'dial' => $d['dial'], 'len' => $d['len'], 'currency' => $d['currency']];
}
$cfgJ = ['countries' => $ctrs, 'operators' => $D['operators'], 'bundles' => $D['dataBundles']];
$pre = $country ?? (isset($ctrs[market()]) ? market() : 'NG');
$uid = 'rc' . substr(md5($mode . ($compact ?? '') . mt_rand()), 0, 5);
?>
<div class="card card-pad<?= empty($compact) ? '-lg' : '' ?>" data-recharge="<?= e($mode) ?>">
  <script type="application/json"><?= json_script($cfgJ) ?></script>
  <div class="form-grid">
    <div class="field"><label for="<?= $uid ?>-c">Country</label>
      <select class="select" id="<?= $uid ?>-c" name="country"><?php foreach ($ctrs as $c => $d): ?><option value="<?= e($c) ?>"<?= $c === $pre ? ' selected' : '' ?>><?= e($d['name']) ?> (<?= e($d['dial']) ?>)</option><?php endforeach; ?></select></div>
    <div class="field"><label for="<?= $uid ?>-p">Phone number</label>
      <div class="input-group"><span class="addon" data-out="dial">+</span><input class="input" id="<?= $uid ?>-p" name="phone" type="tel" inputmode="numeric" autocomplete="off" placeholder="803 123 4567"></div></div>
    <div class="field full" aria-live="polite" data-out="detect"></div>
    <div class="field"><label for="<?= $uid ?>-o">Network</label><select class="select" id="<?= $uid ?>-o" name="operator"><option value="">Detect automatically</option></select></div>
    <?php if ($mode === 'airtime'): ?>
    <div class="field"><label for="<?= $uid ?>-a">Custom amount (USD)</label><input class="input" id="<?= $uid ?>-a" name="custom_amount" type="number" min="1" max="200" step="0.5" placeholder="1 to 200"></div>
    <div class="field full"><span class="label">Choose an amount</span><div class="amount-chips" role="group" aria-label="Amount"><?php foreach ([2, 5, 10, 20, 50] as $a): ?><button type="button" class="amount-chip" data-amt="<?= $a ?>" aria-pressed="false"><?= money($a) ?></button><?php endforeach; ?></div></div>
    <?php else: ?>
    <div class="field full"><span class="label">Choose a data plan</span><div class="grid g-2" data-bundles role="group" aria-label="Data plans"></div></div>
    <?php endif; ?>
  </div>
  <div class="card mt-16" style="background:var(--soft);border:0"><div class="card-body" style="padding:14px 18px">
    <div class="summary-row"><span>Amount</span><strong data-out="amount">-</strong></div>
    <div class="summary-row"><span><?= $mode === 'data' ? 'Plan' : 'Recipient gets about' ?></span><span data-out="local">-</span></div>
    <div class="summary-row"><span>Service fee</span><span data-out="fee">-</span></div>
    <div class="summary-row total"><span>Total</span><span data-out="total">-</span></div>
    <p class="xs muted mb-0" data-out="rate"></p>
  </div></div>
  <div class="flex wrap gap-8 mt-16">
    <button type="button" class="btn btn-accent grow" data-recharge-add><?= icon('shopping-cart-2-line') ?>Add to cart</button>
    <button type="button" class="btn btn-primary grow" data-recharge-add data-go-checkout><?= e(t('act.buy_now')) ?></button>
    <?php if (empty($compact)): ?><button type="button" class="btn" data-save-recipient><?= icon('bookmark-line') ?>Save number</button><?php endif; ?>
  </div>
  <?php if (empty($compact)): ?><div class="mt-16"><span class="label">Recent numbers on this device</span><div class="flex wrap gap-8 mt-8" data-recents></div></div><?php endif; ?>
  <p class="xs muted mt-16 mb-0"><?= icon('information-line') ?> We suggest the network from the number prefix. Always confirm the network, because numbers can move between networks. A recharge sent to the wrong number cannot usually be reversed.</p>
</div>
