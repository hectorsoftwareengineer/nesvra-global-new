<?php

declare(strict_types=1);
$pageTitle = 'Gift Card Brand Directory | NESVRA Global';

// Brand directory mirroring core/views/public/brands.php & app/gift-cards.php catalogue.
// Clicking any brand card routes to gift-cards.php?brand={slug} to reuse the main listing page.
$brands = [
    ['slug' => 'amazon',      'name' => 'Amazon',      'category' => 'Shopping',          'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/amazon.svg',      'colors' => ['#FF9900', '#E47911']],
    ['slug' => 'netflix',     'name' => 'Netflix',     'category' => 'Streaming',         'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/netflix.svg',     'colors' => ['#E50914', '#831010']],
    ['slug' => 'apple',       'name' => 'Apple',       'category' => 'Digital stores',    'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/apple.svg',       'colors' => ['#2C2C30', '#111113']],
    ['slug' => 'playstation', 'name' => 'PlayStation', 'category' => 'Gaming',            'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/playstation.svg', 'colors' => ['#00439C', '#001F5C']],
    ['slug' => 'spotify',     'name' => 'Spotify',     'category' => 'Entertainment',     'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/spotify.svg',     'colors' => ['#1DB954', '#0F6B2F']],
    ['slug' => 'steam',       'name' => 'Steam',       'category' => 'Gaming',            'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/steam.svg',       'colors' => ['#2A475E', '#171A21']],
    ['slug' => 'roblox',      'name' => 'Roblox',      'category' => 'Gaming',            'region' => 'Global',          'count' => 1, 'logo' => 'assets/images/brands/roblox.svg',      'colors' => ['#3949AB', '#1A237E']],
    ['slug' => 'wanderly',    'name' => 'Wanderly',    'category' => 'Travel',            'region' => 'US, GB, FR +4',   'count' => 1, 'logo' => '',                                     'colors' => ['#20BCEB', '#0F766E']],
    ['slug' => 'staynest',    'name' => 'StayNest',    'category' => 'Travel',            'region' => 'US, GB, AE +2',   'count' => 1, 'logo' => '',                                     'colors' => ['#18243A', '#2563FF']],
    ['slug' => 'tasty-table', 'name' => 'Tasty Table', 'category' => 'Dining',            'region' => 'US, GB, NG +3',   'count' => 1, 'logo' => '',                                     'colors' => ['#E8553D', '#9A3412']],
    ['slug' => 'glow-and-co', 'name' => 'Glow & Co',   'category' => 'Lifestyle',         'region' => 'US, GB, FR +2',   'count' => 1, 'logo' => '',                                     'colors' => ['#DB2777', '#F59E0B']],
    ['slug' => 'nesvra',      'name' => 'NESVRA',      'category' => 'Corporate rewards', 'region' => 'Global',          'count' => 1, 'logo' => '',                                     'colors' => ['#081F5C', '#FF8A00']],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gift-store data-page-size="10">

        <!-- =========================================================
             1. WARM SAND HERO BLENDING INTO PURE WHITE (Matches Gift Cards #F3E8D6)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#1D1B2E] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #EDE0CB 0%, #F3E8D6 46%, #F9F2E8 74%, #FCF9F4 90%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/45 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Warm Sand Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-65 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#1D1B2E]/65">
                            <a href="index.php" class="transition hover:text-[#1D1B2E]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="gift-cards.php" class="transition hover:text-[#1D1B2E]">Gift cards</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#E8553D]">Brands</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1D1B2E] sm:text-5xl lg:text-[62px]">
                            Gift card brands
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1D1B2E]/75 sm:text-lg">
                            All gift card brands on NESVRA, with where each works. Select a brand to view its cards.
                        </p>

                        <!-- Live Brand Search Bar -->
                        <div class="relative mt-8 max-w-xl">
                            <div class="flex items-center rounded-full bg-white p-1.5 pl-5 shadow-[0_20px_50px_-14px_rgba(29,27,46,0.16)] ring-1 ring-[#1D1B2E]/10 focus-within:ring-2 focus-within:ring-[#E8553D]/40">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="br-search" class="sr-only">Filter brands</label>
                                <input
                                    id="br-search"
                                    data-gc-search
                                    type="search"
                                    autocomplete="off"
                                    placeholder="Filter brands (Amazon, Netflix, Apple...)"
                                    class="w-full bg-transparent px-3 py-2.5 text-sm font-medium text-dark placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <a href="gift-cards.php" class="shrink-0 rounded-full bg-[#1D1B2E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#E8553D] sm:px-6 sm:text-sm">
                                    All cards
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Homepage Gift Box Geometric SVG Artwork -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#E8553D]/16 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 rotate-6 drop-shadow-[0_24px_40px_rgba(29,27,46,0.12)] xl:h-80 xl:w-80">
                                <rect x="44" y="76" width="112" height="94" rx="10" fill="#E8553D"/>
                                <rect x="92" y="76" width="16" height="94" fill="#2F5BFF"/>
                                <rect x="34" y="54" width="132" height="30" rx="9" fill="#1D1B2E"/>
                                <rect x="92" y="54" width="16" height="30" fill="#2F5BFF"/>
                                <path d="M100 54c-6-22-34-22-30-6 3 11 20 8 30 6zm0 0c6-22 34-22 30-6-3 11-20 8-30 6z" fill="#2F5BFF"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. BRAND DIRECTORY GRID (Top visual matches gift-card.php, links to gift-cards.php?brand=)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pt-6 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                    <p class="text-sm text-soft">
                        <strong data-gc-count class="font-bold text-dark"><?= count($brands) ?></strong> brands
                    </p>
                    <a href="gift-cards.php" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1D1B2E] transition hover:text-[#E8553D] sm:text-sm">
                        <span>Browse all gift cards</span>
                        <i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <!-- 1-col mobile, 2-col tablet, 4-col desktop, paginated 10 at a time -->
                <div data-gc-grid class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($brands as $b): ?>
                        <?php
                        $c1 = htmlspecialchars($b['colors'][0], ENT_QUOTES, 'UTF-8');
                        $c2 = htmlspecialchars($b['colors'][1], ENT_QUOTES, 'UTF-8');
                        $hay = strtolower($b['name'] . ' ' . $b['category'] . ' ' . $b['region']);
                        ?>
                        <a
                            href="gift-cards.php?brand=<?= urlencode($b['slug']) ?>"
                            data-gc-item
                            data-sub="all"
                            data-price="0"
                            data-name="<?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>"
                            data-pop="100"
                            data-hay="<?= htmlspecialchars($hay, ENT_QUOTES, 'UTF-8') ?>"
                            class="group flex flex-col overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-[0_2px_12px_rgba(0,0,0,0.04)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_36px_-14px_rgba(29,27,46,0.18)]"
                        >
                            <!-- Brand tile: same gradient + concentric rings + white SVG logo as gift-card.php -->
                            <div
                                class="relative flex aspect-[2/1] w-full items-center justify-center overflow-hidden px-6"
                                style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);"
                            >
                                <div class="pointer-events-none absolute -right-10 -bottom-12 h-36 w-36 rounded-full border border-white/15"></div>
                                <div class="pointer-events-none absolute -right-4 -bottom-6 h-24 w-24 rounded-full border border-white/15"></div>

                                <?php if ($b['logo'] !== ''): ?>
                                    <img
                                        src="<?= htmlspecialchars($b['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?> logo"
                                        class="relative z-[1] h-10 max-w-[140px] object-contain brightness-0 invert drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)] transition-transform duration-300 group-hover:scale-110"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <span class="relative z-[1] font-heading text-2xl font-semibold tracking-tight text-white drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)] transition-transform duration-300 group-hover:scale-105">
                                        <?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="flex items-center justify-between p-5">
                                <div>
                                    <h2 class="font-heading text-base font-semibold text-dark"><?= htmlspecialchars($b['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                    <p class="mt-0.5 text-xs text-soft">
                                        <?= (int) $b['count'] ?> card<?= $b['count'] > 1 ? 's' : '' ?> &middot; <?= htmlspecialchars($b['region'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#F5F6F9] text-dark transition group-hover:bg-[#1D1B2E] group-hover:text-white">
                                    <i class="ri-arrow-right-line text-sm"></i>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination: View More (10 per page) -->
                <div data-gc-more-wrap class="mt-10 hidden flex-col items-center gap-3 text-center">
                    <p data-gc-more-label class="text-xs font-medium text-soft"></p>
                    <button
                        type="button"
                        data-gc-more
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-7 py-3 text-sm font-medium text-dark shadow-[0_2px_10px_rgba(0,0,0,0.04)] transition hover:border-[#1D1B2E] hover:bg-[#1D1B2E] hover:text-white"
                    >
                        <span>View more</span>
                        <i class="ri-arrow-down-line text-base leading-none"></i>
                    </button>
                </div>

                <!-- Empty State -->
                <div data-gc-empty class="mt-10 hidden py-14 text-center">
                    <h3 class="font-heading text-lg font-semibold text-dark">No matching brands</h3>
                    <p class="mt-1 text-sm text-soft">Try another brand name or browse all gift cards.</p>
                    <button type="button" data-gc-reset class="mt-4 cursor-pointer rounded-full bg-[#1D1B2E] px-5 py-2 text-xs font-medium text-white">Show all brands</button>
                </div>

            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
