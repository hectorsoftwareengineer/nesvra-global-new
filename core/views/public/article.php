<?php
$type = $type ?? 'blog'; $slug = $params['slug'] ?? '';
$a = $type === 'blog' ? db()->article($slug) : ($type === 'press' ? db()->pressRelease($slug) : (db()->knowledge()[$slug] ?? null));
if (!$a) not_found('That article could not be found.');
$base = ['blog' => '/blog', 'press' => '/newsroom/press-releases', 'knowledge' => '/knowledge'][$type];
$crumbs = ['blog' => [['Blog', url('/blog')], [$a['category'], url('/blog/category/' . slugify($a['category']))], [$a['title']]], 'press' => [['Newsroom', url('/newsroom')], ['Press releases', url('/newsroom/press-releases')], [$a['title']]], 'knowledge' => [['Knowledge Centre', url('/knowledge')], [$a['title']]]][$type];
page_meta(['title' => $a['seo_title'] ?? $a['title'], 'description' => $a['meta'] ?? $a['excerpt'], 'og_type' => 'article']);
$GLOBALS['NV_PAGE']['jsonld'][] = ['@context' => 'https://schema.org', '@type' => $type === 'press' ? 'NewsArticle' : 'Article', 'headline' => $a['title'], 'description' => $a['excerpt'], 'datePublished' => $a['date'], 'author' => ['@type' => 'Organization', 'name' => $a['author']], 'publisher' => ['@type' => 'Organization', 'name' => 'NESVRA'], 'mainEntityOfPage' => abs_url($base . '/' . $a['slug'])];
if (!empty($a['faqs'])) faq_jsonld(array_map(fn($f) => [$f[0], e($f[1])], $a['faqs']));
preg_match_all('#<h2>(.*?)</h2>#', $a['body'], $hs);
$body = preg_replace_callback('#<h2>(.*?)</h2>#', fn($m) => '<h2 id="' . e(slugify(strip_tags($m[1]))) . '">' . $m[1] . '</h2>', $a['body']);
$related = [];
if ($type === 'blog') foreach ($a['related'] ?? [] as $r) if ($x = db()->article($r)) $related[] = $x;
if ($type === 'press') $related = array_slice(array_values(array_filter(db()->press(), fn($x) => $x['slug'] !== $a['slug'])), 0, 3);
if ($type === 'knowledge') $related = array_slice(array_values(array_filter(db()->knowledge(), fn($x) => $x['slug'] !== $a['slug'] && $x['category'] === $a['category'])), 0, 3);
$shareUrl = abs_url($base . '/' . $a['slug']);
?>
<section class="page-hero"><div class="container-narrow" style="max-width:900px">
  <?= breadcrumbs($crumbs) ?>
  <span class="badge badge-info"><?= $type === 'press' ? 'Press release · ' : '' ?><?= e($a['category']) ?></span>
  <h1 class="mt-16"><?= e($a['title']) ?></h1>
  <?php if (!empty($a['subtitle'])): ?><p class="lead"><?= e($a['subtitle']) ?></p><?php endif; ?>
  <div class="byline" style="font-size:.88rem"><span><?= icon('user-3-line') ?> <?= e($a['author']) ?></span><span><?= icon('calendar-line') ?> <?= e(fdate($a['date'])) ?></span><span><?= icon('time-line') ?> <?= (int) $a['read'] ?> min read</span></div>
</div></section>
<section class="section-sm section-white"><div class="container grid items-start" style="grid-template-columns:1fr 280px;gap:48px;max-width:1120px">
  <article class="prose" style="min-width:0">
    <?= rich($body) ?>
    <?php if (!empty($a['faqs'])): ?><h2 id="faqs">Frequently asked questions</h2><?= faq_list(array_map(fn($f) => [$f[0], e($f[1])], $a['faqs']), 'afaq') ?><?php endif; ?>
    <?php if (!empty($a['products'])): ?><h2>Related on NESVRA</h2><div class="flex wrap gap-8"><?php foreach ($a['products'] as $p => $l): ?><a class="btn btn-sm" href="<?= url($p) ?>"><?= e($l) ?><?= icon('arrow-right-line', 'flip-rtl') ?></a><?php endforeach; ?></div><?php endif; ?>
    <div class="card card-pad mt-32 flex items-center gap-12"><span class="avatar"><?= icon('quill-pen-line') ?></span><div><strong><?= e($a['author']) ?></strong><div class="small muted"><?= $type === 'press' ? 'Official statements and announcements from NESVRA.' : 'Guides written by the NESVRA team to help you buy and use digital products with confidence.' ?></div></div></div>
  </article>
  <aside class="sticky-side grid gap-16">
    <?php if ($hs[1]): ?><nav class="card card-pad toc" aria-label="On this page"><strong class="small">On this page</strong><?php foreach ($hs[1] as $h): ?><a href="#<?= e(slugify(strip_tags($h))) ?>"><?= e(strip_tags($h)) ?></a><?php endforeach; ?></nav><?php endif; ?>
    <div class="card card-pad"><strong class="small">Share</strong><div class="flex gap-8 mt-8 wrap"><button class="btn btn-sm" data-copy="<?= e($shareUrl) ?>"><?= icon('links-line') ?>Copy link</button><button class="btn btn-sm" data-print><?= icon('printer-line') ?>Print or PDF</button></div></div>
    <?php if ($type === 'press'): ?><div class="card card-pad"><strong class="small">Press contact</strong><p class="small muted mb-8">Verified press contact details will be added here.</p><a class="btn btn-sm" href="<?= url('/newsroom/media-enquiries') ?>">Media enquiries</a> <a class="btn btn-sm mt-8" href="<?= url('/newsroom/media-directory') ?>">Media kit</a></div><?php endif; ?>
  </aside>
</div></section>
<?php if ($related): ?><section class="section-sm"><div class="container"><h2>Related reading</h2><div class="grid g-3"><?php foreach ($related as $r) echo article_card($r, $base); ?></div></div></section><?php endif; ?>
<style>@media (max-width:1020px){.section-sm>.container[style*="280px"]{grid-template-columns:1fr!important}}</style>
