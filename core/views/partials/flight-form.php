<?php
$ap = $GLOBALS['NV_DATA']['airports'];
$uid = 'ff' . substr(md5(mt_rand()), 0, 5);
$q = fn($k, $d = '') => e(is_string($_GET[$k] ?? null) ? $_GET[$k] : $d);
$d1 = date('Y-m-d', strtotime('+21 days')); $d2 = date('Y-m-d', strtotime('+28 days'));
?>
<form action="<?= url('/flights/results') ?>" method="get" data-validate data-native data-flight-form><?= route_field('/flights/results') ?>
  <div class="tabs-pill" role="radiogroup" aria-label="Trip type">
    <?php foreach (['return' => 'Return', 'oneway' => 'One way', 'multicity' => 'Multi-city'] as $v => $l): ?><label class="tab" style="cursor:pointer"><input type="radio" name="trip" value="<?= $v ?>" <?= ($_GET['trip'] ?? 'return') === $v ? 'checked' : '' ?> style="accent-color:var(--purple)"> <?= $l ?></label><?php endforeach; ?>
  </div>
  <datalist id="<?= $uid ?>-ap"><?php foreach ($ap as $a): ?><option value="<?= e($a[0]) ?>"><?= e($a[1] . ', ' . $a[2]) ?></option><?php endforeach; ?></datalist>
  <div class="form-grid">
    <div class="field"><label for="<?= $uid ?>-f">From</label><input class="input" id="<?= $uid ?>-f" name="from" list="<?= $uid ?>-ap" required pattern="[A-Za-z]{3}" data-msg-pattern="Use a 3 letter airport code, for example LOS." value="<?= $q('from', 'LOS') ?>" maxlength="3"></div>
    <div class="field"><label for="<?= $uid ?>-t">To</label><input class="input" id="<?= $uid ?>-t" name="to" list="<?= $uid ?>-ap" required pattern="[A-Za-z]{3}" data-msg-pattern="Use a 3 letter airport code, for example LHR." value="<?= $q('to', 'LHR') ?>" maxlength="3"></div>
    <div class="field"><label for="<?= $uid ?>-d">Depart</label><input class="input" type="date" id="<?= $uid ?>-d" name="depart" required min="<?= date('Y-m-d') ?>" value="<?= $q('depart', $d1) ?>"></div>
    <div class="field"><label for="<?= $uid ?>-r">Return</label><input class="input" type="date" id="<?= $uid ?>-r" name="return" min="<?= date('Y-m-d') ?>" value="<?= $q('return', $d2) ?>"></div>
    <?php if (empty($compact)): ?>
    <div class="field"><label for="<?= $uid ?>-a">Adults</label><select class="select" id="<?= $uid ?>-a" name="adults"><?php for ($i = 1; $i <= 9; $i++): ?><option<?= (int) ($_GET['adults'] ?? 1) === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <div class="field"><label for="<?= $uid ?>-ch">Children (2 to 11)</label><select class="select" id="<?= $uid ?>-ch" name="children"><?php for ($i = 0; $i <= 6; $i++): ?><option<?= (int) ($_GET['children'] ?? 0) === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <div class="field"><label for="<?= $uid ?>-in">Infants (under 2)</label><select class="select" id="<?= $uid ?>-in" name="infants"><?php for ($i = 0; $i <= 4; $i++): ?><option<?= (int) ($_GET['infants'] ?? 0) === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <?php else: ?><input type="hidden" name="adults" value="1"><?php endif; ?>
    <div class="field"><label for="<?= $uid ?>-cb">Cabin</label><select class="select" id="<?= $uid ?>-cb" name="cabin"><?php foreach (['economy' => 'Economy', 'premium' => 'Premium economy', 'business' => 'Business', 'first' => 'First'] as $v => $l): ?><option value="<?= $v ?>"<?= ($_GET['cabin'] ?? '') === $v ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
    <div class="field full" data-multicity hidden><span class="label">Second flight (multi-city)</span><div class="form-grid"><input class="input" name="from2" aria-label="Second flight from" list="<?= $uid ?>-ap" placeholder="From, for example LHR" maxlength="3"><input class="input" name="to2" aria-label="Second flight to" list="<?= $uid ?>-ap" placeholder="To, for example CDG" maxlength="3"></div></div>
  </div>
  <button class="btn btn-primary btn-block mt-16" type="submit"><?= icon('search-line') ?>Search flights</button>
</form>
