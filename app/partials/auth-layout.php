<?php
/**
 * Split-Screen Auth Layout (app/partials/auth-layout.php)
 *
 * - Natural document scroll + sticky full-height right hero pane on desktop
 *   (eliminates any ugly vertical scrollbar down the middle of the screen!)
 * - Feathered radial sky-blue cloud wisp behind top-left NESVRA logo (no hard center seam)
 * - Clean centered form column (semibold max) that fits 100% above the fold on Sign In / Verify / Reset
 */
$pageTitle = ($authPageTitle ?? $authTitle ?? 'Welcome') . ' | NESVRA Global';
$stageMaxW = $authMaxW ?? 'max-w-[400px]';
require __DIR__ . '/head.php';
?>

<body class="min-h-screen bg-white font-body text-dark antialiased">
    <div class="min-h-screen w-full lg:grid lg:grid-cols-12">

        <!-- =========================================================
             LEFT PANE: Form Column + Feathered Top-Left Cloud Wisp
             ========================================================= -->
        <div class="relative flex min-h-screen flex-col overflow-hidden bg-white lg:col-span-6">

            <!-- Feathered Sky-Blue Cloud Wisp (dissolves cleanly before center seam) -->
            <div
                class="pointer-events-none absolute inset-x-0 top-0 z-0 h-44 overflow-hidden"
                aria-hidden="true"
                style="mask-image: radial-gradient(ellipse 80% 95% at 32% 0%, #000 28%, transparent 76%); -webkit-mask-image: radial-gradient(ellipse 80% 95% at 32% 0%, #000 28%, transparent 76%);"
            >
                <div class="absolute inset-0 bg-gradient-to-b from-[#6CC0E5]/55 via-[#B8E1F5]/30 to-white"></div>
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full scale-105 object-cover object-bottom opacity-70 mix-blend-multiply"
                >
            </div>

            <!-- Top Bar: Brand Logo Top-Left (+ Mobile-Only Home Link) -->
            <header class="relative z-10 flex w-full items-center justify-between px-6 pt-6 sm:px-10 sm:pt-7">
                <a href="index.php" class="inline-flex items-center transition hover:opacity-85" aria-label="Back to NESVRA home">
                    <img src="../assets/img/brand/nesvra-logo.png" alt="NESVRA" class="h-8 w-auto object-contain sm:h-9">
                </a>

                <a
                    href="index.php"
                    class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/90 bg-white/90 px-3.5 py-1.5 text-xs font-semibold text-[#0F172A] backdrop-blur-sm transition hover:border-slate-300 hover:bg-white lg:hidden"
                >
                    <i class="ri-arrow-left-line text-sm"></i>
                    <span>Home</span>
                </a>
            </header>

            <!-- Vertically Centered Form Container -->
            <main class="relative z-10 mx-auto my-auto w-full <?= htmlspecialchars($stageMaxW, ENT_QUOTES, 'UTF-8') ?> px-6 py-8">
                <div class="text-center">
                    <h1 class="font-heading text-3xl font-semibold leading-[1.1] tracking-[-0.03em] text-[#111827] sm:text-[38px]">
                        <?= htmlspecialchars($authTitle ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <?php if (!empty($authLead)): ?>
                        <p class="mx-auto mt-1.5 max-w-sm text-[14px] leading-relaxed text-[#64748B]">
                            <?= htmlspecialchars($authLead, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="mt-6">
