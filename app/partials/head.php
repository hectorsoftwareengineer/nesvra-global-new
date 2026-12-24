<?php
$pageTitle = $pageTitle ?? 'NESVRA Design Workspace';
$pageLanguage = $pageLanguage ?? 'en';
?>
<!doctype html>
<html lang="<?= htmlspecialchars($pageLanguage, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    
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