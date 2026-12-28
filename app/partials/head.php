<?php
require_once __DIR__ . '/geo-boot.php';
require_once dirname(__DIR__) . '/data/seo.php';
require_once dirname(__DIR__) . '/data/pwa-config.php';
$nvPwaCfg = nv_data_pwa_config();
$nvPwaEnabled = !empty($nvPwaCfg['pwa_enabled']);
$pageTitle = $pageTitle ?? 'NESVRA Global';
$pageLanguage = $pageLanguage ?? ($GLOBALS['NV_ACTIVE_LANG'] ?? 'en');
$nvSeo = nv_seo_meta();
$nvDesc = $pageDescription ?? $nvSeo['desc'];
$nvRobots = $pageRobots ?? $nvSeo['robots'];
$nvBaseUrl = nv_seo_base_url();
$nvFile = basename((string) ($_SERVER['SCRIPT_NAME'] ?? './'));
$nvSlug = $nvFile === './' ? '' : preg_replace('/\.php$/i', '', $nvFile);
$nvCanonical = $nvBaseUrl . '/' . $nvSlug;
$nvOgImage = $nvBaseUrl . '/' . ltrim((string) ($pageOgImage ?? $nvSeo['og']), '/');
$nvOgLocale = ['en' => 'en_GB', 'fr' => 'fr_FR', 'es' => 'es_ES', 'ar' => 'ar_AR'][$pageLanguage] ?? 'en_GB';
if (!$nvSeo['public'] && !headers_sent()) {
    header('Cache-Control: no-store, private, max-age=0');
    header('X-Robots-Tag: noindex, nofollow');
}
?>
<!doctype html>
<html lang="<?= htmlspecialchars($pageLanguage, ENT_QUOTES, 'UTF-8') ?>" dir="<?= $pageLanguage === 'ar' ? 'rtl' : 'ltr' ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($nvDesc, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($nvRobots, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($nvCanonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($nvSeo['public']): ?>
        <?php foreach (['en', 'fr', 'es', 'ar'] as $hl): ?>
            <link rel="alternate" hreflang="<?= $hl ?>" href="<?= htmlspecialchars($nvCanonical . '?lang=' . $hl, ENT_QUOTES, 'UTF-8') ?>">
        <?php endforeach; ?>
        <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($nvCanonical, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="NESVRA Global">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($nvDesc, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($nvCanonical, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($nvOgImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="<?= htmlspecialchars($nvOgLocale, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($nvDesc, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($nvOgImage, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="theme-color" content="#081F5C">
    <link rel="icon" type="image/png" sizes="64x64" href="assets/img/brand/favicon-64.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/img/brand/icon-192.png">
    <link rel="apple-touch-icon" href="assets/img/brand/apple-touch-icon.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="NESVRA">
    <?php if ($nvPwaEnabled): ?>
    <link rel="manifest" href="manifest.webmanifest">
    <?php endif; ?>
    <script>
        window.NV_GEO = <?= json_encode([
            'country'    => $GLOBALS['NV_ACTIVE_COUNTRY'] ?? 'GLOBAL',
            'currency'   => $GLOBALS['NV_ACTIVE_CUR'] ?? 'USD',
            'lang'       => $GLOBALS['NV_ACTIVE_LANG'] ?? 'en',
            'currencies' => $GLOBALS['NV_CURRENCIES'] ?? [],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        <?php if ($nvPwaEnabled): ?>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('sw.js').catch(function () {});
            });
        }
        <?php endif; ?>
    </script>
    
    <!-- Google Fonts (Figtree + Geist Mono from Wallet reference; Archivo, Rethink Sans & Inter kept for switching) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Figtree:ital,wght@0,400..800;1,400..800&family=Geist+Mono:wght@400;500;600&family=Inter:wght@400;500;600;700&family=Rethink+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons & Animation Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.6.0/fonts/remixicon.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?= @filemtime(__DIR__ . '/../assets/css/style.css') ?: 1 ?>">
    
    <!-- Tailwind v4 & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js" defer></script>
    
    <style type="text/tailwindcss">
        @theme {
            --color-royal: #081F5C;
            --color-electric: #2563FF;
            --color-brand-orange: #FF8A00;
            --color-dark: #121111;
            --color-soft: #4B5563;

            --font-figtree: "Figtree", sans-serif;
            --font-archivo: "Archivo", sans-serif;
            --font-rethink: "Rethink Sans", sans-serif;
            --font-mono: "Geist Mono", ui-monospace, SFMono-Regular, Menlo, monospace;

            /* Active typography pairing (Figtree 600 headings / 500 body + Geist Mono 500 labels): */
            --font-body: "Figtree", sans-serif;
            --font-heading: "Figtree", sans-serif;
            /* --font-heading: "Archivo", sans-serif; */
            /* --font-heading: "Rethink Sans", sans-serif; */
        }
    </style>
    
    <script src="assets/js/main.js?v=<?= @filemtime(__DIR__ . '/../assets/js/main.js') ?: 1 ?>" defer></script>
   <script src="https://cdn.jsdelivr.net/npm/globe.gl@2.35.1/dist/globe.gl.min.js" defer></script>
</head>