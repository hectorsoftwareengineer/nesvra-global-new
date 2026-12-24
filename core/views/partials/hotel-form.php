<?php
$cities = $GLOBALS['NV_DATA']['hotelCities'];
$uid = 'hf' . substr(md5(mt_rand()), 0, 5);
$d1 = date('Y-m-d', strtotime('+21 days')); $d2 = date('Y-m-d', strtotime('+24 days'));
$g = fn($k, $d = '') => is_string($_GET[$k] ?? null) ? $_GET[$k] : $d;
?>
<form action="<?= url('/hotels/results') ?>" method="get" data-validate data-native><?= route_field('/hotels/results') ?>
  <div class="form-grid">
    <div class="field full"><label for="<?= $uid ?>-c">Destination</label><select class="select" id="<?= $uid ?>-c" name="city" required><option value="">Choose a city</option><?php foreach ($cities as $c): ?><option<?= $g('city') === $c ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label for="<?= $uid ?>-i">Check-in</label><input class="input" type="date" id="<?= $uid ?>-i" name="checkin" required min="<?= date('Y-m-d') ?>" value="<?= e($g('checkin', $d1)) ?>"></div>
    <div class="field"><label for="<?= $uid ?>-o">Check-out</label><input class="input" type="date" id="<?= $uid ?>-o" name="checkout" required min="<?= date('Y-m-d') ?>" value="<?= e($g('checkout', $d2)) ?>"></div>
    <div class="field"><label for="<?= $uid ?>-r">Rooms</label><select class="select" id="<?= $uid ?>-r" name="rooms"><?php for ($i = 1; $i <= 5; $i++): ?><option<?= (int) $g('rooms', '1') === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
    <div class="field"><label for="<?= $uid ?>-g">Guests</label><select class="select" id="<?= $uid ?>-g" name="guests"><?php for ($i = 1; $i <= 10; $i++): ?><option<?= (int) $g('guests', '2') === $i ? ' selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
  </div>
  <button class="btn btn-primary btn-block mt-16" type="submit"><?= icon('search-line') ?>Search hotels</button>
</form>
