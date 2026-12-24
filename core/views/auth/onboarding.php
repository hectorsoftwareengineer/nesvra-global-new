<?php
$flows = require NESVRA_APP . '/data/onboarding.php'; $f = $flows[$flow]; $steps = $f['steps']; $st = $steps[$step]; $last = $step === count($steps) - 1;
$next = $last ? $f['done'] : $steps[$step + 1][0];
$isStatus = empty($st[3]);
?>
<div class="flex items-center gap-12 mb-16"><span class="icon-bubble ib-purple"><?= icon($f['icon']) ?></span><div><div class="xs muted bold" style="text-transform:uppercase;letter-spacing:.08em"><?= e($f['name']) ?></div><div class="small">Step <?= $step + 1 ?> of <?= count($steps) ?></div></div></div>
<ol class="stepper" aria-label="Progress"><?php foreach ($steps as $i => $x): ?><li class="<?= $i < $step ? 'is-done' : ($i === $step ? 'is-current' : '') ?>"<?= $i === $step ? ' aria-current="step"' : '' ?>><span class="sr-only"><?= e($x[1]) ?></span></li><?php endforeach; ?></ol>
<h1 style="font-size:1.7rem"><?= e($st[1]) ?></h1><p class="muted"><?= e($st[2]) ?></p>
<?php if (!$isStatus): ?>
<form data-validate data-draft="ob-<?= e($flow) ?>" data-next="<?= e(url($next)) ?>" data-endpoint="onboarding.<?= e($flow) ?>.step" data-collection="onboarding_<?= e($flow) ?>"<?= in_array('file', array_column($st[3], 2), true) ? ' data-endpoint-files="kyc.submit"' : '' ?> class="grid gap-16"><div data-fail-panel hidden></div>
  <div class="form-grid">
  <?php foreach ($st[3] as $fd): [$n, $l, $t, $o] = $fd; if ($t === 'checkbox'): ?>
    <div class="field full"><label class="check" for="ob-<?= e($n) ?>"><input type="checkbox" id="ob-<?= e($n) ?>" name="<?= e($n) ?>"<?= !empty($o['required']) ? ' required' : '' ?>><?= e($l) ?></label></div>
  <?php elseif ($t === 'file'): ?>
    <div class="field full"><span class="label"><?= e($l) ?></span><label class="dropzone" for="ob-<?= e($n . "-" . slugify($l)) ?>"><?= icon('upload-cloud-2-line') ?> <span>Choose a file</span><input class="sr-only" type="file" id="ob-<?= e($n . "-" . slugify($l)) ?>" accept=".pdf,.jpg,.jpeg,.png" data-file-preview="obp-<?= e(slugify($l)) ?>"></label><div id="obp-<?= e(slugify($l)) ?>"></div><span class="hint"><?= e($o['hint'] ?? '') ?></span></div>
  <?php else: echo field($n, $l, $t, $o + ['id' => 'ob-' . $n, 'full' => !empty($o['full'])]); endif; endforeach; ?>
  </div>
  <div class="flex justify-between gap-8"><?php if ($step > 0): ?><a class="btn" href="<?= url($steps[$step - 1][0]) ?>">Back</a><?php else: ?><span></span><?php endif; ?><button class="btn btn-primary" type="submit"><?= $last ? 'Finish' : 'Continue' ?></button></div>
  <?php if ($flow === 'customer' && in_array($step, [3], true)): ?><a class="small text-center" href="<?= url($next) ?>">Skip for now</a><?php endif; ?>
</form>
<?php else: ?>
  <?php if ($last && $flow === 'customer'): ?>
    <div class="grid g-2"><a class="card card-hover card-pad" href="<?= url('/marketplace') ?>" style="color:inherit;text-decoration:none"><strong><?= icon('store-3-line') ?> Explore the marketplace</strong></a><a class="card card-hover card-pad" href="<?= url('/app') ?>" style="color:inherit;text-decoration:none"><strong><?= icon('dashboard-3-line') ?> Open my account</strong></a><a class="card card-hover card-pad" href="<?= url('/app/security') ?>" style="color:inherit;text-decoration:none"><strong><?= icon('shield-keyhole-line') ?> Check security settings</strong></a><a class="card card-hover card-pad" href="<?= url('/app/verification') ?>" style="color:inherit;text-decoration:none"><strong><?= icon('shield-user-line') ?> Verify identity</strong></a></div>
  <?php else: ?>
    <div class="card card-pad"><ul class="timeline mb-0"><li class="is-done">Application received<time data-local-date></time></li><li class="is-current">Documents and checks under review<time>Usually 1 to 3 business days</time></li><li>Decision and terms</li><li>Workspace access</li></ul></div>
    <?= notice('info', '<p>We email you at each stage and may ask for more information. You can follow the status here at any time.</p>') ?>
    <div class="flex gap-8 mt-16"><?php if ($step > 0): ?><a class="btn" href="<?= url($steps[$step - 1][0]) ?>">Back</a><?php endif; ?><a class="btn btn-primary" href="<?= url($next) ?>"><?= $last ? 'Open the ' . e(strtolower(str_replace([' application', ' setup', ' access', ' account'], '', $f['name']))) . ' workspace' : 'Continue' ?></a></div>
  <?php endif; ?>
<?php endif; ?>
<p class="xs muted text-center mt-24">Your answers are saved as a draft as you go, so you can come back later. Passwords and documents are never kept in drafts.</p>
