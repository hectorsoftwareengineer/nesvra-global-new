<?php

declare(strict_types=1);
$pageTitle = 'Newsroom | NESVRA Global';

$pressItems = [
    [
        'cat'     => 'Press releases',
        'date'    => 'Nov 18, 2026',
        'read'    => '4 min read',
        'title'   => 'NESVRA Expands Travel eSIM & Bill Payment Coverage to 22 Markets',
        'excerpt' => 'Travellers and families can now buy data plans, airtime and utility payments from a single verified wallet.',
        'image'   => '../assets/img/media/globe.webp',
        'alt'     => 'NESVRA global market expansion',
        'href'    => 'country-guides.php',
    ],
    [
        'cat'     => 'Press releases',
        'date'    => 'Oct 30, 2026',
        'read'    => '3 min read',
        'title'   => 'Introducing Unified Agent & Merchant Workspaces for Resellers',
        'excerpt' => 'One float, transparent commissions and instant digital delivery for walk-in counters and online stores.',
        'image'   => '../assets/img/media/cta-wide.webp',
        'alt'     => 'NESVRA Business workspace launch',
        'href'    => 'business.php',
    ],
    [
        'cat'     => 'Press releases',
        'date'    => 'Oct 12, 2026',
        'read'    => '3 min read',
        'title'   => 'Developer API v1 & Live Sandbox Now Available for Integration',
        'excerpt' => 'Build gift card, eSIM and airtime checkouts directly into apps with signed webhooks and instant sandbox testing.',
        'image'   => '../assets/img/media/phone-app.webp',
        'alt'     => 'NESVRA Developer API and sandbox',
        'href'    => 'developers.php',
    ],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- =========================================================
             1. BLUE-COLORED HERO SECTION (Matches Blog)
             ========================================================= -->
        <section class="relative w-full overflow-hidden bg-[#2F5BFF] pb-24 pt-32 font-body text-white sm:pb-28 sm:pt-36">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_85%_20%,rgba(255,210,63,0.22),transparent_42%),radial-gradient(circle_at_15%_90%,rgba(255,255,255,0.16),transparent_45%)]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-white via-white/75 to-transparent" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/75">
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="help.php" class="transition hover:text-white">Resources</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#FFD23F]">Newsroom</span>
                        </nav>
                        <h1 class="mt-4 text-balance font-heading text-3xl font-semibold leading-[1.06] tracking-[-0.03em] text-white sm:text-5xl lg:text-[54px]">
                            Newsroom & press resources
                        </h1>
                        <p class="mt-4 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Official announcements written by NESVRA, verified media coverage and brand assets for journalists.
                        </p>
                    </div>

                    <div class="hidden justify-end lg:col-span-5 lg:flex" data-aos="fade-left" data-aos-delay="80">
                        <svg width="260" height="190" viewBox="0 0 260 190" fill="none" aria-hidden="true" class="opacity-90">
                            <rect x="28" y="24" width="204" height="140" rx="24" fill="white" fill-opacity="0.16" />
                            <rect x="52" y="50" width="90" height="14" rx="7" fill="#FFD23F" />
                            <rect x="52" y="78" width="156" height="8" rx="4" fill="white" fill-opacity="0.7" />
                            <rect x="52" y="96" width="136" height="8" rx="4" fill="white" fill-opacity="0.5" />
                            <rect x="52" y="114" width="110" height="8" rx="4" fill="white" fill-opacity="0.4" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. FILTER TABS + CONTENT (Reuses partials/blog-card.php)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pb-20 pt-4 font-body sm:pb-28" data-news-tabs>
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">

                <div class="flex flex-wrap items-center gap-2 pb-10" data-aos="fade-up">
                    <button type="button" data-news-tab="press" class="cursor-pointer rounded-full bg-[#111827] px-4 py-2 text-xs font-medium text-white transition">Press releases</button>
                    <button type="button" data-news-tab="coverage" class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-4 py-2 text-xs font-medium text-[#4B5563] transition hover:border-[#2F5BFF] hover:text-[#2F5BFF]">Independent coverage</button>
                    <button type="button" data-news-tab="resources" class="cursor-pointer rounded-full border border-[#E5E7EB] bg-white px-4 py-2 text-xs font-medium text-[#4B5563] transition hover:border-[#2F5BFF] hover:text-[#2F5BFF]">Press resources</button>
                </div>

                <!-- Press Releases -->
                <div data-news-panel="press">
                    <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                        <?php foreach ($pressItems as $index => $article): ?>
                            <?php require __DIR__ . '/partials/blog-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Independent Coverage -->
                <div data-news-panel="coverage" class="hidden max-w-xl py-8">
                    <i class="ri-newspaper-line text-3xl text-slate-300"></i>
                    <h2 class="mt-3 font-heading text-xl font-semibold text-[#111827]">No verified independent coverage yet</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#4B5563]">
                        We only list articles genuinely published by independent media after verification. We never invent media mentions or quotes.
                    </p>
                </div>

                <!-- Press Resources (Flat Hairline Rows) -->
                <div data-news-panel="resources" class="hidden max-w-3xl divide-y divide-[#EAECEF]">
                    <a href="business-contact.php?topic=partners" class="group flex items-center justify-between gap-4 py-6">
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-[#111827] transition group-hover:text-[#2F5BFF]">Brand assets & media kit</h2>
                            <p class="mt-1 text-sm text-[#4B5563]">Official logos, wordmarks and product photography for editorial use.</p>
                        </div>
                        <i class="ri-arrow-right-line text-lg text-[#6B7280] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#2F5BFF]"></i>
                    </a>
                    <a href="contact.php" class="group flex items-center justify-between gap-4 py-6">
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-[#111827] transition group-hover:text-[#2F5BFF]">Media enquiries</h2>
                            <p class="mt-1 text-sm text-[#4B5563]">Reach our communications team for interviews, quotes or launch details.</p>
                        </div>
                        <i class="ri-arrow-right-line text-lg text-[#6B7280] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#2F5BFF]"></i>
                    </a>
                    <a href="contact.php" class="group flex items-center justify-between gap-4 py-6">
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-[#111827] transition group-hover:text-[#2F5BFF]">Submit coverage or a correction</h2>
                            <p class="mt-1 text-sm text-[#4B5563]">Share a published article or request a factual update to an announcement.</p>
                        </div>
                        <i class="ri-arrow-right-line text-lg text-[#6B7280] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#2F5BFF]"></i>
                    </a>
                </div>

            </div>
        </section>

        <script>
            (function() {
                var btns = Array.prototype.slice.call(document.querySelectorAll('[data-news-tab]'));
                var panels = Array.prototype.slice.call(document.querySelectorAll('[data-news-panel]'));
                if (!btns.length) return;
                btns.forEach(function(b) {
                    b.addEventListener('click', function() {
                        var k = b.getAttribute('data-news-tab');
                        btns.forEach(function(x) {
                            var on = x === b;
                            x.classList.toggle('bg-[#111827]', on);
                            x.classList.toggle('text-white', on);
                            x.classList.toggle('border', !on);
                            x.classList.toggle('border-[#E5E7EB]', !on);
                            x.classList.toggle('bg-white', !on);
                            x.classList.toggle('text-[#4B5563]', !on);
                        });
                        panels.forEach(function(p) {
                            p.classList.toggle('hidden', p.getAttribute('data-news-panel') !== k);
                        });
                    });
                });
            })();
        </script>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
