<?php
$page = $GLOBALS['NV_PAGE'];
$org = ['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'NESVRA Global', 'alternateName' => 'NESVRA', 'url' => abs_url('/'), 'logo' => site_origin() . base_path() . '/assets/img/brand/icon-512.png', 'description' => cfg('app.positioning')];
if ($social = array_values(array_filter((array) cfg('company.social', [])))) {
    $org['sameAs'] = $social;
}
if (cfg('company.support_email')) {
    $org['contactPoint'] = [['@type' => 'ContactPoint', 'contactType' => 'customer support', 'email' => cfg('company.support_email')]];
}
$site = ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => cfg('app.name'), 'url' => abs_url('/'), 'potentialAction' => ['@type' => 'SearchAction', 'target' => abs_url('/search') . '?q={search_term_string}', 'query-input' => 'required name=search_term_string']];
$ld = ($page['env'] ?? 'public') === 'public' ? array_merge([$org, $site], $page['jsonld'] ?? []) : [];
foreach ($ld as $block): ?>
<script type="application/ld+json"><?= json_script($block) ?></script>
<?php endforeach; ?>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
<script src="<?= e(asset('js/api.js')) ?>" defer></script>
<script src="<?= e(asset('js/platform.js')) ?>" defer></script>
<script src="<?= e(asset('js/commerce.js')) ?>" defer></script>
<?php if (!empty($page['charts']) || ($page['env'] ?? 'public') !== 'public'): ?><script src="<?= e(asset('js/chart.umd.min.js')) ?>" defer></script><?php endif; ?>
<script src="<?= e(asset('js/workspace.js')) ?>" defer></script>
<script src="<?= e(asset('js/rihana.js')) ?>" defer></script>
