<form data-validate data-settings-form="<?= e($it['set']) ?>" class="grid gap-16" style="max-width:860px">
<?php foreach ($set as $group => $rows): ?>
  <fieldset class="card card-pad"><legend class="bold" style="padding:0 6px"><?= e($group) ?></legend>
  <?php foreach ($rows as $r): [$n, $l, $t, $d, $x] = $r; $id = 'st-' . $it['set'] . '-' . $n; ?>
    <div class="list-row">
    <?php if ($t === 'switch'): ?><label class="switch grow" for="<?= e($id) ?>"><input type="checkbox" id="<?= e($id) ?>" name="<?= e($n) ?>"<?= $d ? ' checked' : '' ?>><span class="track"></span><span><?= e($l) ?><?= $x ? '<br><span class="xs muted">' . e($x) . '</span>' : '' ?></span></label>
    <?php elseif ($t === 'select'): ?><label class="grow small bold" for="<?= e($id) ?>"><?= e($l) ?></label><select class="select" id="<?= e($id) ?>" name="<?= e($n) ?>" style="max-width:300px"><?php foreach ($x as $o): ?><option<?= $o === $d ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select>
    <?php else: ?><div class="field grow"><label for="<?= e($id) ?>"><?= e($l) ?></label><input class="input" type="<?= $t === 'number' ? 'number' : 'text' ?>" id="<?= e($id) ?>" name="<?= e($n) ?>" value="<?= e($d) ?>"<?= $t === 'number' ? ' min="0"' : '' ?>><?= $x ? '<span class="hint">' . e($x) . '</span>' : '' ?></div><?php endif; ?>
    </div>
  <?php endforeach; ?></fieldset>
<?php endforeach; ?>
  <div class="flex gap-8"><button class="btn btn-primary" type="submit">Save settings</button><span class="small muted" style="align-self:center">Changes apply straight away and are recorded in the activity log with your name and time.</span></div>
</form>
