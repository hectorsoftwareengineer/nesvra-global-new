<?php
$page = $GLOBALS['NV_PAGE'];
$appName = cfg('app.name');
$title = ($page['title'] ?? '') === $appName ? $appName . ' | ' . cfg('app.tagline') : ($page['title'] ?? '') . ' | ' . $appName;
$desc = $page['description'] ?? '';
$canonical = abs_url(current_path());
$mods = [];
foreach (require NESVRA_APP . '/data/modules.php' as $k => $m) {
    $mods[$k] = (bool) $m[2];
}
$tz = ['val.required', 'val.email', 'val.format', 'val.min_len', 'val.match', 'val.password', 'val.fix', 'val.problem', 'val.problems', 'msg.saved', 'msg.error', 'msg.copied'];
$cfgJs = [
    'i18n' => array_combine($tz, array_map('t', $tz)),
    'base' => base_path(), 'pretty' => (bool) cfg('url.pretty_urls', true), 'currency' => currency(), 'lang' => lang(), 'market' => market(),
    'currencies' => array_map(fn($c) => ['symbol' => $c['symbol'], 'rate' => $c['rate'], 'decimals' => $c['decimals']], currencies()),
    'modules' => $mods, 'env' => $page['env'] ?? 'public', 'sw' => base_path() . '/sw.js',
    'adapter' => cfg('api.adapter', 'local') === 'http' ? 'http' : 'local', 'access' => access_mode(), 'external' => api_external_prefixes(),
    'security' => array_intersect_key((array) cfg('security', []), array_flip(['otp_length', 'otp_ttl_seconds', 'otp_max_attempts', 'otp_resend_seconds', 'trusted_device_days', 'methods', 'step_up_actions'])),
];
if ($cfgJs['adapter'] === 'http') {
    $cfgJs['apiBase'] = rtrim((string) cfg('api.base_url'), '/');
    $cfgJs['apiTimeout'] = (int) cfg('api.timeout_ms', 15000);
    $cfgJs['registry'] = array_map(fn($d) => [$d['method'], $d['path'], !empty($d['idempotent'])], require NESVRA_APP . '/data/api-endpoints.php');
}
$langs = cfg('locale.languages');
?><!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="robots" content="<?= e(cfg('seo.indexing', true) ? ($page['robots'] ?? 'index,follow') : 'noindex,nofollow') ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (($page['env'] ?? 'public') === 'public'): foreach ($langs as $code => $l): ?>
<link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e($canonical . (str_contains($canonical, '?') ? '&' : '?') . 'lang=' . $code) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
<?php endif; ?>
<meta property="og:type" content="<?= e($page['og_type'] ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($appName) ?>">
<meta property="og:title" content="<?= e($page['title'] ?? $appName) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php $ogImg = og_image(); ?>
<meta property="og:image" content="<?= e($ogImg) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e($page['title'] ?? $appName) ?>">
<meta property="og:locale" content="<?= e(['en' => 'en_GB', 'fr' => 'fr_FR', 'es' => 'es_ES', 'pt' => 'pt_BR', 'ar' => 'ar_AR', 'de' => 'de_DE', 'zh' => 'zh_CN'][lang()] ?? 'en_GB') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?= e($ogImg) ?>">
<?php if (cfg('seo.twitter_site')): ?><meta name="twitter:site" content="<?= e(cfg('seo.twitter_site')) ?>"><?php endif; ?>
<meta name="twitter:title" content="<?= e($page['title'] ?? $appName) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#7900D8">
<link rel="icon" type="image/png" sizes="64x64" href="<?= e(asset('img/brand/favicon-64.png')) ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e(asset('img/brand/icon-192.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('img/brand/apple-touch-icon.png')) ?>">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="NESVRA">
<link rel="manifest" href="<?= e(base_path() . '/manifest.webmanifest') ?>">
<link rel="preload" href="<?= e(base_path() . '/assets/fonts/inter.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/remixicon.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/nesvra.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/nesvra-pro.css')) ?>">
<script id="nv-config" type="application/json"><?= json_script($cfgJs) ?></script>
</head>
