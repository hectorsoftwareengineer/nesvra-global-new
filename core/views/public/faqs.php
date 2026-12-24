<?php $faqs = db()->faqs(); $only = null;
if (isset($params['slug'])) { if (isset($faqs[$params['slug']])) $only = $params['slug']; else { $found = null; foreach ($faqs as $k => $c) foreach ($c['q'] as $q) if (slugify($q[0]) === $params['slug']) $found = [$k, $q]; if (!$found) not_found(); } }
if (!empty($found)) { page_meta(['title' => $found[1][0], 'description' => strip_tags($found[1][1])]); faq_jsonld([[$found[1][0], strip_tags($found[1][1])]]); }
elseif ($only) page_meta(['title' => $faqs[$only]['name'] . ' FAQs', 'description' => 'Questions about ' . strtolower($faqs[$only]['name']) . '.']);
$t = $GLOBALS['NV_PAGE']['title']; ?>
<?= page_hero($t, 'Short answers. If you need more, our team is here to help.', ($only || !empty($found)) ? [['FAQs', url('/faqs')], [$t]] : [['FAQs']]) ?>
<section class="section-sm"><div class="container grid items-start" style="grid-template-columns:260px 1fr;gap:32px">
  <nav class="card card-pad toc sticky-side" aria-label="FAQ categories"><a href="<?= url('/faqs') ?>">All questions</a><?php foreach ($faqs as $k => $c): ?><a href="<?= url('/faqs/' . $k) ?>"<?= $only === $k ? ' aria-current="page" style="border-color:var(--purple);color:var(--purple)"' : '' ?>><?= e($c['name']) ?></a><?php endforeach; ?></nav>
  <div>
  <?php if (!empty($found)): ?><div class="card card-pad-lg prose"><h2><?= e($found[1][0]) ?></h2><p><?= rich($found[1][1]) ?></p><a href="<?= url('/faqs/' . $found[0]) ?>">More <?= e(strtolower($faqs[$found[0]]['name'])) ?> questions</a></div>
  <?php else: $all = []; foreach ($faqs as $k => $c): if ($only && $only !== $k) continue; $all = array_merge($all, $c['q']); ?>
    <h2 class="mt-16" style="font-size:1.25rem"><?= icon($c['icon']) ?> <?= e($c['name']) ?></h2>
    <?= faq_list(array_map(fn($f) => [$f[0] . ' ', rich($f[1]) . ' <a class="small" href="' . url('/faqs/' . slugify($f[0])) . '">Link to this answer</a>'], $c['q']), 'fq-' . $k) ?>
  <?php endforeach; faq_jsonld(array_map(fn($f) => [$f[0], strip_tags($f[1])], $all)); endif; ?>
  </div>
</div></section>
<style>@media (max-width:1020px){.section-sm>.container[style*="260px"]{grid-template-columns:1fr!important}}</style>
