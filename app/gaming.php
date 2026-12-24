<?php

declare(strict_types=1);
$pageTitle = 'Gaming Credits, Keys & Passes | NESVRA Global';

// Gaming catalogue mirroring core/data/catalogue.php gaming division
$gamingCategories = [
    'all'             => 'All gaming',
    'console'         => 'Console',
    'pc'              => 'PC',
    'mobile'          => 'Mobile gaming',
    'subscriptions'   => 'Subscriptions',
    'credits'         => 'Wallet credits',
    'vouchers'        => 'Vouchers',
    'activation-keys' => 'Activation keys',
];

$allGamingCards = [
    [
        'slug' => 'gameforge-pc-wallet', 'brand' => 'Steam', 'name' => 'Steam PC Wallet Code',
        'sub' => 'pc', 'category' => 'PC', 'region' => 'Global', 'available' => true,
        'price_from' => 5.00, 'discount' => 0, 'logo' => 'assets/images/brands/steam.svg',
        'colors' => ['#1B2838', '#2A475E'], 'href' => 'gaming-item.php?slug=gameforge-pc-wallet', 'pop' => 96,
    ],
    [
        'slug' => 'playvault-console-credit', 'brand' => 'PlayStation', 'name' => 'PlayStation Console Credit',
        'sub' => 'console', 'category' => 'Console', 'region' => 'US, GB, DE +4', 'available' => true,
        'price_from' => 10.00, 'discount' => 0, 'logo' => 'assets/images/brands/playstation.svg',
        'colors' => ['#0070D1', '#003791'], 'href' => 'gaming-item.php?slug=playvault-console-credit', 'pop' => 93,
    ],
    [
        'slug' => 'legends-arena-gems', 'brand' => 'Roblox', 'name' => 'Roblox Digital Credit',
        'sub' => 'mobile', 'category' => 'Mobile gaming', 'region' => 'Global', 'available' => true,
        'price_from' => 5.00, 'discount' => 0, 'logo' => 'assets/images/brands/roblox.svg',
        'colors' => ['#4F46E5', '#2E1065'], 'href' => 'gaming-item.php?slug=legends-arena-gems', 'pop' => 91,
    ],
    [
        'slug' => 'nexus-console-store-card', 'brand' => 'Epic Games', 'name' => 'Epic Games Store Card',
        'sub' => 'console', 'category' => 'Console', 'region' => 'US, GB, CA +2', 'available' => true,
        'price_from' => 14.55, 'discount' => 3, 'original_price' => 15.00, 'logo' => 'assets/images/brands/epicgames.svg',
        'colors' => ['#059669', '#064E3B'], 'href' => 'gaming-item.php?slug=nexus-console-store-card', 'pop' => 88,
    ],
    [
        'slug' => 'skyclash-coins', 'brand' => 'SkyClash', 'name' => 'SkyClash Coins',
        'sub' => 'mobile', 'category' => 'Mobile gaming', 'region' => 'Global', 'available' => true,
        'price_from' => 2.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#0EA5E9', '#0369A1'], 'href' => 'gaming-item.php?slug=skyclash-coins', 'pop' => 84,
    ],
    [
        'slug' => 'arcadehub-pass', 'brand' => 'ArcadeHub', 'name' => 'ArcadeHub Pass, 3 months',
        'sub' => 'subscriptions', 'category' => 'Subscriptions', 'region' => 'US, GB, CA +3', 'available' => true,
        'price_from' => 25.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#7A5CFA', '#4C1D95'], 'href' => 'gaming-item.php?slug=arcadehub-pass', 'pop' => 73,
    ],
    [
        'slug' => 'gameforge-wallet-credit', 'brand' => 'GameForge', 'name' => 'GameForge Wallet Credit',
        'sub' => 'credits', 'category' => 'Wallet credits', 'region' => 'Global', 'available' => true,
        'price_from' => 10.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#1E293B', '#7A5CFA'], 'href' => 'gaming-item.php?slug=gameforge-wallet-credit', 'pop' => 70,
    ],
    [
        'slug' => 'level-up-voucher', 'brand' => 'Level Up', 'name' => 'Level Up Gaming Voucher',
        'sub' => 'vouchers', 'category' => 'Vouchers', 'region' => 'NG, GH, KE +3', 'available' => true,
        'price_from' => 10.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#0F9D75', '#065F46'], 'href' => 'gaming-item.php?slug=level-up-voucher', 'pop' => 66,
    ],
    [
        'slug' => 'questkey-activation-key', 'brand' => 'QuestKey', 'name' => 'QuestKey Activation Key',
        'sub' => 'activation-keys', 'category' => 'Activation keys', 'region' => 'Global', 'available' => true,
        'price_from' => 27.00, 'discount' => 10, 'original_price' => 30.00, 'logo' => '',
        'colors' => ['#DB2777', '#5B21B6'], 'href' => 'gaming-item.php?slug=questkey-activation-key', 'pop' => 59,
    ],
    [
        'slug' => 'arcadehub-pass-12', 'brand' => 'ArcadeHub', 'name' => 'ArcadeHub Pass, 12 months',
        'sub' => 'subscriptions', 'category' => 'Subscriptions', 'region' => 'US, GB, CA +3', 'available' => true,
        'price_from' => 73.60, 'discount' => 8, 'original_price' => 80.00, 'logo' => '',
        'colors' => ['#6D28D9', '#0F766E'], 'href' => 'gaming-item.php?slug=arcadehub-pass-12', 'pop' => 52,
    ],
];

$initialCat = isset($gamingCategories[$_GET['cat'] ?? '']) ? (string) $_GET['cat'] : 'all';

$gamingSteps = [
    ['num' => '01', 'icon' => 'ri-gamepad-line',      'title' => 'Match your region',    'desc' => 'Every listing shows supported countries so the code works on your console or PC account.'],
    ['num' => '02', 'icon' => 'ri-price-tag-3-line',  'title' => 'Pick value or pass',   'desc' => 'Choose wallet credits, in-game currency, activation keys or multi-month memberships.'],
    ['num' => '03', 'icon' => 'ri-shield-check-line', 'title' => 'Transparent pricing',  'desc' => 'Discounts apply automatically and the total shows in your currency before you pay.'],
    ['num' => '04', 'icon' => 'ri-flashlight-line',   'title' => 'Redeem in minutes',    'desc' => 'Your digital key arrives by email and stays masked in your account until you reveal it.'],
];

$gamingFaqs = [
    ['Why do gaming credits show regions?', 'Most console and store wallets are region-locked to match the country on your PlayStation, Steam or Epic account. Always match the region label before buying.'],
    ['How fast do activation keys arrive?', 'Provider-backed codes usually arrive within 5 minutes after payment confirmation, while manual keys take up to 15 minutes.'],
    ['Are discounts applied automatically?', 'Yes. Percentage discounts shown on the ticket are already deducted from the listed price.'],
    ['Can I send a gaming code to a friend?', 'Yes. Just enter their account region when selecting the product and share the code once it arrives in your account.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gift-store data-initial-cat="<?= htmlspecialchars($initialCat, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. ELECTRIC VIOLET HERO BLENDING INTO PURE WHITE (Matches Homepage Gaming #7A5CFA)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #5F40EA 0%, #7A5CFA 44%, #A993FC 70%, #DDD3FE 86%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/15 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Violet Into Pure White Page -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    class="h-full w-full object-cover object-bottom opacity-60 mix-blend-screen saturate-0"
                >
                <div
                    class="absolute inset-0"
                    style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"
                ></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/75">
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#C8F03C]">Gaming</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white sm:text-5xl lg:text-[62px]">
                            Credits and keys, matched to your region
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Console, PC and mobile credits, activation keys and memberships. The region is on every product, so the code works on your account.
                        </p>

                        <!-- Live Gaming Search Bar -->
                        <div class="relative mt-8 max-w-xl">
                            <div class="flex items-center rounded-full bg-white p-1.5 pl-5 shadow-[0_20px_50px_-14px_rgba(29,27,46,0.22)] ring-1 ring-white/40 focus-within:ring-2 focus-within:ring-[#C8F03C]">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="gm-search" class="sr-only">Search gaming credits and keys</label>
                                <input
                                    id="gm-search"
                                    data-gc-search
                                    type="search"
                                    autocomplete="off"
                                    placeholder="Search Steam, PlayStation, Roblox, Epic Games..."
                                    class="w-full bg-transparent px-3 py-2.5 text-sm font-medium text-dark placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <a href="#gaming-catalog" class="shrink-0 rounded-full bg-[#1D1B2E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#7A5CFA] sm:px-6 sm:text-sm">
                                    Browse
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Homepage Gaming D-Pad Geometric SVG Artwork -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#C8F03C]/22 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 rotate-6 drop-shadow-[0_24px_40px_rgba(29,27,46,0.22)] xl:h-80 xl:w-80">
                                <path d="M82 40h36v42h42v36h-42v42H82v-42H40V82h42z" fill="#C8F03C"/>
                                <circle cx="150" cy="150" r="20" fill="#FFB4D2"/>
                                <rect x="26" y="140" width="34" height="34" rx="8" fill="#FFFFFF"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. GAMING CATALOGUE (Category Pills + Sort + Reuse gaming-card.php)
             ========================================================= -->
        <section id="gaming-catalog" class="relative z-10 w-full bg-white pt-6 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Filter Bar -->
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 lg:flex-row lg:items-center">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <?php foreach ($gamingCategories as $slug => $label): ?>
                            <?php $on = $slug === $initialCat; ?>
                            <button
                                type="button"
                                data-gc-cat="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                                class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition sm:text-sm <?= $on ? 'bg-[#1D1B2E] text-white shadow-xs' : 'bg-[#F5F6F9] text-soft hover:text-dark' ?>"
                            >
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-xs font-medium text-soft"><strong data-gc-count class="text-dark"><?= count($allGamingCards) ?></strong> products</span>
                        <select data-gc-sort aria-label="Sort gaming products" class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-dark focus:border-[#1D1B2E] focus:outline-none">
                            <option value="popular">Sort: Popular</option>
                            <option value="price-asc">Price: Low to high</option>
                            <option value="price-desc">Price: High to low</option>
                            <option value="name">Name: A to Z</option>
                        </select>
                    </div>
                </div>

                <!-- Responsive Marketplace Grid (1-col mobile, 2-col tablet, 4-col desktop, paginated 10 at a time) -->
                <div data-gc-grid class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($allGamingCards as $index => $card): ?>
                        <?php
                        $hay = strtolower($card['name'] . ' ' . $card['brand'] . ' ' . $card['category'] . ' ' . $card['region']);
                        $showInit = ($initialCat === 'all' || $card['sub'] === $initialCat);
                        ?>
                        <div
                            data-gc-item
                            data-sub="<?= htmlspecialchars($card['sub'], ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= (float) $card['price_from'] ?>"
                            data-name="<?= htmlspecialchars($card['name'], ENT_QUOTES, 'UTF-8') ?>"
                            data-pop="<?= (int) $card['pop'] ?>"
                            data-hay="<?= htmlspecialchars($hay, ENT_QUOTES, 'UTF-8') ?>"
                            class="<?= $showInit ? '' : 'hidden' ?>"
                        >
                            <?php require __DIR__ . '/partials/gaming-card.php'; ?>
                        </div>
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
                    <h3 class="font-heading text-lg font-semibold text-dark">No matching gaming products</h3>
                    <p class="mt-1 text-sm text-soft">Try another platform or clear the category filter.</p>
                    <button type="button" data-gc-reset class="mt-4 cursor-pointer rounded-full bg-[#1D1B2E] px-5 py-2 text-xs font-medium text-white">Show all gaming</button>
                </div>

            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-gaming-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How gaming credits work';
        $hwLead    = 'From region match to instant key delivery in four steps.';
        $hwSkin    = 'violet';
        $hwSteps   = $gamingSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. GAMING FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'gaming-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Gaming FAQs';
        $faqLead    = 'Everything to know about account regions, delivery times and memberships.';
        $faqItems   = $gamingFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
