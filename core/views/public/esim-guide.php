<?php $t = $GLOBALS['NV_PAGE']['title']; $blocks = page_blocks('esim', $guide);
$devices = ['Apple' => [['iPhone 15 and later', 1], ['iPhone 13 and 14', 1], ['iPhone XS, XR, 11 and 12', 1], ['iPhone X and earlier', 0], ['iPhone SE (2020 and later)', 1]], 'Samsung' => [['Galaxy S21 and later', 1], ['Galaxy Z Fold and Flip series', 1], ['Galaxy A series (most models)', 0], ['Galaxy S20', 1]], 'Google' => [['Pixel 4 and later', 1], ['Pixel 3a', 1], ['Pixel 3 and earlier', 0]], 'Other' => [['Many recent flagship phones', 1], ['Most budget phones', 0], ['Phones locked to a network', 0]]]; ?>
<?= page_hero($t, $GLOBALS['NV_PAGE']['description'], [['eSIM', url('/esim')], [$t]], 'esim') ?>
<section class="section-sm section-white"><div class="container grid g-2 items-start" style="gap:40px">
  <div>
  <?php if ($guide === 'compatibility'): ?>
    <div class="card card-pad" data-esim-compat><script type="application/json"><?= json_script($devices) ?></script>
      <h2 style="font-size:1.2rem">Check your phone</h2>
      <div class="form-grid"><div class="field"><label for="ec-b">Brand</label><select class="select" id="ec-b" name="brand"></select></div><div class="field"><label for="ec-m">Model</label><select class="select" id="ec-m" name="model"><option value="">Choose brand first</option></select></div></div>
      <div class="mt-16" data-compat-out aria-live="polite"></div>
      <p class="xs muted mt-16 mb-0">Regional versions of a phone can differ. The quickest check is to dial *#06#: if you see an EID number, your phone has an eSIM chip.</p>
    </div>
  <?php endif; ?>
    <div class="prose<?= $guide === 'compatibility' ? ' mt-32' : '' ?>"><?= rich(info_blocks($blocks)) ?></div>
  </div>
  <aside class="card card-pad sticky-side"><h2 style="font-size:1.1rem">eSIM help</h2><ul class="toc" style="list-style:none;padding:0;margin:0">
    <?php foreach (['compatibility' => 'Device compatibility', 'how-it-works' => 'How eSIM works', 'installation' => 'Installation guide', 'activation' => 'Activation help', 'top-up' => 'Top-up help', 'coverage' => 'Coverage and networks'] as $s => $l): ?><li><a href="<?= url('/esim/' . $s) ?>"<?= $s === $guide ? ' aria-current="page" style="border-color:var(--purple);color:var(--purple)"' : '' ?>><?= e($l) ?></a></li><?php endforeach; ?></ul>
    <a class="btn btn-primary btn-block mt-16" href="<?= url('/esim') ?>">Browse eSIM plans</a><a class="btn btn-block mt-8" href="<?= url('/legal/esim') ?>">eSIM terms</a></aside>
</div></section>
