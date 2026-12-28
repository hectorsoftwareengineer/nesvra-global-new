<?php

declare(strict_types=1);
require_once __DIR__ . '/data/blog.php';
$pageTitle = 'Blog & Stories | NESVRA Global';

$articles = nv_blog_posts();
$cats     = nv_blog_categories();
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- =========================================================
             1. BLUE-COLORED HERO SECTION (Left-aligned 7/5 + Cloud Fade)
             ========================================================= -->
        <section class="relative w-full overflow-hidden bg-[#2F5BFF] pb-24 pt-32 font-body text-white sm:pb-28 sm:pt-36">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_85%_20%,rgba(255,210,63,0.22),transparent_42%),radial-gradient(circle_at_15%_90%,rgba(255,255,255,0.16),transparent_45%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/75 to-transparent" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/75">
                            <a href="./" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="help" class="transition hover:text-white">Resources</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#FFD23F]">Blog</span>
                        </nav>
                        <h1 class="mt-4 text-balance font-heading text-3xl font-semibold leading-[1.06] tracking-[-0.03em] text-white sm:text-5xl lg:text-[54px]">
                            NESVRA Blog & guides
                        </h1>
                        <p class="mt-4 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Practical guides to buying, sending and using digital products, written in plain language.
                        </p>
                    </div>

                    <div class="hidden justify-end lg:col-span-5 lg:flex" data-aos="fade-left" data-aos-delay="80">
                        <svg width="260" height="190" viewBox="0 0 260 190" fill="none" aria-hidden="true" class="opacity-90">
                            <rect x="24" y="18" width="150" height="106" rx="22" fill="white" fill-opacity="0.16" />
                            <rect x="46" y="42" width="84" height="12" rx="6" fill="#FFD23F" />
                            <rect x="46" y="66" width="106" height="8" rx="4" fill="white" fill-opacity="0.7" />
                            <rect x="46" y="84" width="76" height="8" rx="4" fill="white" fill-opacity="0.45" />
                            <rect x="116" y="78" width="124" height="92" rx="22" fill="white" fill-opacity="0.22" />
                            <rect x="138" y="102" width="60" height="10" rx="5" fill="white" fill-opacity="0.9" />
                            <rect x="138" y="122" width="82" height="8" rx="4" fill="white" fill-opacity="0.55" />
                            <rect x="138" y="138" width="54" height="8" rx="4" fill="#FFD23F" fill-opacity="0.9" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. FILTER BUTTONS + BLOG CARD GRID (Reuses partials/blog-card.php)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pb-20 pt-4 font-body sm:pb-28">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <!-- Category Filter Buttons -->
                <div class="flex flex-wrap items-center gap-2 pb-10" data-blog-filters data-aos="fade-up">
                    <?php foreach ($cats as $ci => $c): ?>
                        <button
                            type="button"
                            data-blog-filter="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>"
                            class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition <?= $ci === 0 ? 'bg-[#111827] text-white' : 'border border-[#E5E7EB] bg-white text-[#4B5563] hover:border-[#2F5BFF] hover:text-[#2F5BFF]' ?>"
                        >
                            <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Cards Grid -->
                <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3" data-blog-grid>
                    <?php foreach ($articles as $index => $article): ?>
                        <div data-blog-cat="<?= htmlspecialchars($article['cat'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php require __DIR__ . '/partials/blog-card.php'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <script>
            (function() {
                var btns = Array.prototype.slice.call(document.querySelectorAll('[data-blog-filter]'));
                var cards = Array.prototype.slice.call(document.querySelectorAll('[data-blog-cat]'));
                if (!btns.length || !cards.length) return;
                btns.forEach(function(b) {
                    b.addEventListener('click', function() {
                        var target = b.getAttribute('data-blog-filter');
                        btns.forEach(function(x) {
                            var on = x === b;
                            x.classList.toggle('bg-[#111827]', on);
                            x.classList.toggle('text-white', on);
                            x.classList.toggle('border', !on);
                            x.classList.toggle('border-[#E5E7EB]', !on);
                            x.classList.toggle('bg-white', !on);
                            x.classList.toggle('text-[#4B5563]', !on);
                        });
                        cards.forEach(function(c) {
                            var match = target === 'All' || c.getAttribute('data-blog-cat') === target;
                            c.classList.toggle('hidden', !match);
                        });
                    });
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
