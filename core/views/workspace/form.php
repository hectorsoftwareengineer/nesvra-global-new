<?php $fid = 'wf-' . slugify($it['form']); ?>
<div class="grid items-start" style="grid-template-columns:minmax(0,1.6fr) minmax(0,1fr);gap:24px">
  <form class="card card-pad-lg" data-validate data-draft="<?= e($fid) ?>" data-endpoint="<?= e($f['api'] ?? 'forms.' . $it['form']) ?>" data-collection="<?= e($it['form']) ?>"<?= !empty($f['stepup']) ? ' data-stepup="' . e($f['stepup']) . '"' : '' ?> data-success="<?= e($f['success'] ?? 'Saved. The change is recorded in the activity log.') ?>"><div data-fail-panel hidden class="mb-16"></div>
    <div class="form-grid">
    <?php foreach ($f['fields'] as $fd): [$n, $l, $t, $o] = $fd; $id = $fid . '-' . $n;
      if ($t === 'checkbox'): ?><div class="field full"><label class="check" for="<?= e($id) ?>"><input type="checkbox" id="<?= e($id) ?>" name="<?= e($n) ?>"<?= !empty($o['required']) ? ' required' : '' ?>><?= e($l) ?></label></div>
    <?php elseif ($t === 'file'): ?><div class="field full"><span class="label"><?= e($l) ?></span><label class="dropzone" for="<?= e($id) ?>"><?= icon('upload-cloud-2-line') ?> Choose a file<input class="sr-only" type="file" id="<?= e($id) ?>" data-file-preview="<?= e($id) ?>-p"></label><div id="<?= e($id) ?>-p"></div></div>
    <?php else: echo field($n, $l, $t, $o + ['id' => $id]); endif; endforeach; ?>
    </div>
    <?php if (!empty($f['notice'])): ?><div class="mt-16"><?= notice('info', '<p>' . e($f['notice']) . '</p>') ?></div><?php endif; ?>
    <div class="flex gap-8 mt-24"><button class="btn <?= !empty($f['danger']) ? 'btn-danger' : 'btn-primary' ?>" type="submit"><?= e($f['submit']) ?></button><button class="btn" type="reset">Reset</button></div>
  </form>
  <aside class="card card-pad"><h2 style="font-size:1.05rem"><?= icon('information-line') ?> About this form</h2>
    <ul class="small" style="padding-left:1.2em"><li>Fields marked * are required.</li><li>Non-sensitive answers are saved as a draft on this device. Passwords and PINs are never saved.</li><?php if (!empty($f['stepup'])): ?><li>You will be asked for a verification code before this is submitted.</li><?php endif; ?><li>Every submission is checked against your permissions and recorded in the activity log.</li></ul>
    <?php if (!empty($f['api']) && in_array($wsKey, ['admin', 'developer', 'merchant'], true)): ?><p class="xs muted mb-0">API: <code><?= e($f['api']) ?></code></p><?php endif; ?></aside>
</div>
<style>@media (max-width:1020px){.ws-content .grid[style*="1.6fr"]{grid-template-columns:1fr!important}}</style>
