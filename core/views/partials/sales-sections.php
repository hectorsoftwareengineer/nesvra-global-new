<?php
/** Sales storytelling sections for a product or business page. $key selects core/data/sales.php. */
$S = (require NESVRA_APP . '/data/sales.php')[$key] ?? null;
if (!$S) return;
$tone = $S['tone'] ?? 'brand';
$withCta = $withCta ?? true;
if (!empty($S['faqs'])) faq_jsonld($S['faqs']);
?>
<section class="section sales-why section-white" data-cms-page="<?= e($key) ?>">
  <div class="container sales-problem">
    <div><div class="eyebrow"><?= e($S['eyebrow']) ?></div><h2 data-cms-field="title"><?= e($S['title']) ?></h2><p class="lead" data-cms-field="lead"><?= e($S['lead']) ?></p></div>
    <div class="problem-card cat-band-<?= e($tone) ?>"><span class="pc-label"><?= icon('lightbulb-flash-line') ?> Why it matters</span><h3><?= e($S['problem'][0]) ?></h3><p><?= e($S['problem'][1]) ?></p></div>
  </div>
</section>
<?php if (!empty($S['benefits'])): ?>
<section class="section"><div class="container">
  <div class="sec-head"><div><h2>What you get</h2></div></div>
  <div class="benefit-grid"><?php foreach ($S['benefits'] as $b): ?><div class="benefit"><span class="icon-bubble ib-tone-<?= e($tone) ?>"><?= icon($b[0]) ?></span><h3><?= e($b[1]) ?></h3><p><?= e($b[2]) ?></p></div><?php endforeach; ?></div>
</div></section>
<?php endif; ?>
<?php if (!empty($S['steps'])): ?>
<section class="section section-white"><div class="container">
  <div class="sec-head"><div><h2>How it works</h2></div></div>
  <ol class="steps-row steps-<?= count($S['steps']) ?>"><?php foreach ($S['steps'] as $i => $st): ?><li><span class="step-n"><?= $i + 1 ?></span><h3><?= e($st[0]) ?></h3><p><?= e($st[1]) ?></p></li><?php endforeach; ?></ol>
</div></section>
<?php endif; ?>
<?php if (!empty($S['cases'])): ?>
<section class="section"><div class="container">
  <div class="sec-head"><div><h2>Who it is for</h2></div></div>
  <div class="grid g-3"><?php foreach ($S['cases'] as $c): ?><div class="case-card"><span class="icon-bubble ib-tone-<?= e($tone) ?>"><?= icon($c[0]) ?></span><h3><?= e($c[1]) ?></h3><p><?= e($c[2]) ?></p></div><?php endforeach; ?></div>
</div></section>
<?php endif; ?>
<?php if (!empty($S['faqs'])): ?>
<section class="section section-white"><div class="container-narrow">
  <h2 class="text-center">Questions people ask</h2>
  <div class="mt-24"><?= rich(faq_list($S['faqs'], 'sf-' . $key)) ?></div>
  <?php if (!empty($S['related'])): ?><div class="flex wrap gap-8 justify-center mt-24"><?php foreach ($S['related'] as $r): ?><a class="chip" href="<?= url($r[1]) ?>"><?= e($r[0]) ?> <?= icon('arrow-right-s-line', 'flip-rtl') ?></a><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php endif; ?>
<?php if ($withCta && !empty($S['cta'])): [$ch, $ct, $cp, $cs] = $S['cta']; ?>
<section class="section-sm"><div class="container"><div class="cta-panel cat-band-<?= e($tone) ?>">
  <div><h2><?= e($ch) ?></h2><p><?= e($ct) ?></p></div>
  <div class="flex wrap gap-12"><a class="btn btn-white btn-lg" href="<?= url($cp[1]) ?>"><?= e($cp[0]) ?></a><a class="btn btn-outline-white btn-lg" href="<?= url($cs[1]) ?>"><?= e($cs[0]) ?></a></div>
</div></div></section>
<?php endif; ?>
