<?php $uid = substr(md5(uniqid('', true)), 0, 5); $W = $GLOBALS['NV_DATA']['world']; $markets = $GLOBALS['NV_DATA']['countries']; ?>
<div class="grid gap-12 locale-form" data-locale-form>
  <div class="field"><label for="lc-c-<?= $uid ?>"><?= e(t('sel.country')) ?></label>
    <select class="select" id="lc-c-<?= $uid ?>" data-pref="nv_country" data-country-picker>
      <option value="GLOBAL"<?= $mk === 'GLOBAL' ? ' selected' : '' ?>><?= e(t('sel.global')) ?></option>
      <optgroup label="<?= e(t('sel.markets')) ?>"><?php foreach ($markets as $code => $c): ?><option value="<?= e($code) ?>"<?= $mk === $code ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></optgroup>
      <optgroup label="<?= e(t('sel.all_countries')) ?>"><?php foreach ($W as $code => $c): if (isset($markets[$code])) continue; ?><option value="<?= e($code) ?>"<?= $mk === $code ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></optgroup>
    </select></div>
  <div class="field"><label for="lc-l-<?= $uid ?>"><?= e(t('sel.language')) ?></label>
    <select class="select" id="lc-l-<?= $uid ?>" data-pref="nv_lang" data-lang-select>
      <?php foreach ($langs as $code => $l): ?><option value="<?= e($code) ?>"<?= lang() === $code ? ' selected' : '' ?> lang="<?= e($code) ?>"><?= e($l['native']) ?><?= $l['native'] !== $l['label'] ? ' (' . e($l['label']) . ')' : '' ?></option><?php endforeach; ?>
    </select></div>
  <div class="field"><label for="lc-m-<?= $uid ?>"><?= e(t('sel.currency')) ?></label>
    <select class="select" id="lc-m-<?= $uid ?>" data-pref="nv_currency" data-currency-select>
      <?php foreach (currencies() as $code => $c): ?><option value="<?= e($code) ?>"<?= currency() === $code ? ' selected' : '' ?>><?= e($code) ?> · <?= e($c['name']) ?></option><?php endforeach; ?>
    </select></div>
  <button type="button" class="btn btn-primary btn-sm" data-apply-locale><?= e(t('act.save_prefs')) ?></button>
  <p class="xs muted mb-0"><?= e(t('sel.note')) ?></p>
</div>
