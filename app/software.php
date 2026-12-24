<?php

declare(strict_types=1);
$pageTitle = 'Software & Subscriptions | NESVRA Global';

// Software & Digital Products catalogue mirroring core/data/catalogue.php digital-products division
$softwareCategories = [
    'all'              => 'All software',
    'software'         => 'Software licences',
    'productivity'     => 'Productivity',
    'design'           => 'Design tools',
    'cloud'            => 'Cloud services',
    'education'        => 'Education',
    'memberships'      => 'Memberships',
    'activation-codes' => 'Activation codes',
    'downloads'        => 'Downloads',
];

$allSoftwareCards = [
    [
        'slug' => 'streamwave-premium', 'brand' => 'Spotify', 'name' => 'Spotify Premium Membership',
        'sub' => 'memberships', 'category' => 'Streaming and memberships', 'region' => 'Global', 'available' => true,
        'price_from' => 12.00, 'discount' => 0, 'logo' => 'assets/images/brands/spotify.svg',
        'colors' => ['#1DB954', '#128C3D'], 'href' => 'software-item.php?slug=streamwave-premium', 'pop' => 89,
    ],
    [
        'slug' => 'secureshield-vpn', 'brand' => 'NordVPN', 'name' => 'NordVPN, 1 year',
        'sub' => 'software', 'category' => 'Software licences', 'region' => 'Global', 'available' => true,
        'price_from' => 31.20, 'discount' => 20, 'original_price' => 39.00, 'logo' => 'assets/images/brands/nordvpn.svg',
        'colors' => ['#4687FF', '#1E40AF'], 'href' => 'software-item.php?slug=secureshield-vpn', 'pop' => 87,
    ],
    [
        'slug' => 'docflow-office-suite', 'brand' => 'Notion', 'name' => 'Notion Plus, 1 year',
        'sub' => 'productivity', 'category' => 'Productivity tools', 'region' => 'Global', 'available' => true,
        'price_from' => 58.65, 'discount' => 15, 'original_price' => 69.00, 'logo' => 'assets/images/brands/notion.svg',
        'colors' => ['#1F2937', '#0F172A'], 'href' => 'software-item.php?slug=docflow-office-suite', 'pop' => 82,
    ],
    [
        'slug' => 'canvasly-pro', 'brand' => 'Figma', 'name' => 'Figma Pro, 1 year',
        'sub' => 'design', 'category' => 'Design tools', 'region' => 'Global', 'available' => true,
        'price_from' => 107.10, 'discount' => 10, 'original_price' => 119.00, 'logo' => 'assets/images/brands/figma.svg',
        'colors' => ['#A259FF', '#6D28D9'], 'href' => 'software-item.php?slug=canvasly-pro', 'pop' => 77,
    ],
    [
        'slug' => 'cloudkeep-storage', 'brand' => 'CloudKeep', 'name' => 'CloudKeep Storage 2 TB, 1 year',
        'sub' => 'cloud', 'category' => 'Cloud services', 'region' => 'Global', 'available' => true,
        'price_from' => 94.05, 'discount' => 5, 'original_price' => 99.00, 'logo' => '',
        'colors' => ['#0284C7', '#4338CA'], 'href' => 'software-item.php?slug=cloudkeep-storage', 'pop' => 69,
    ],
    [
        'slug' => 'guardwise-antivirus', 'brand' => 'GuardWise', 'name' => 'GuardWise Antivirus, 3 devices',
        'sub' => 'software', 'category' => 'Software licences', 'region' => 'Global', 'available' => true,
        'price_from' => 29.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#0F9D75', '#0B2A22'], 'href' => 'software-item.php?slug=guardwise-antivirus', 'pop' => 63,
    ],
    [
        'slug' => 'learnloop-academy', 'brand' => 'LearnLoop', 'name' => 'LearnLoop Academy, 6 months',
        'sub' => 'education', 'category' => 'Education', 'region' => 'Global', 'available' => true,
        'price_from' => 59.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#D97706', '#6D28D9'], 'href' => 'software-item.php?slug=learnloop-academy', 'pop' => 57,
    ],
    [
        'slug' => 'photocraft-studio', 'brand' => 'PhotoCraft', 'name' => 'PhotoCraft Studio Licence',
        'sub' => 'design', 'category' => 'Design tools', 'region' => 'Global', 'available' => true,
        'price_from' => 49.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#7C3AED', '#EA580C'], 'href' => 'software-item.php?slug=photocraft-studio', 'pop' => 46,
    ],
    [
        'slug' => 'codenest-ide-licence', 'brand' => 'CodeNest', 'name' => 'CodeNest IDE Licence',
        'sub' => 'software', 'category' => 'Software licences', 'region' => 'Global', 'available' => true,
        'price_from' => 89.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#0F172A', '#0F9D75'], 'href' => 'software-item.php?slug=codenest-ide-licence', 'pop' => 41,
    ],
    [
        'slug' => 'keyhub-activation-code', 'brand' => 'KeyHub', 'name' => 'KeyHub Activation Code',
        'sub' => 'activation-codes', 'category' => 'Activation codes', 'region' => 'Global', 'available' => true,
        'price_from' => 15.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#0D9488', '#0284C7'], 'href' => 'software-item.php?slug=keyhub-activation-code', 'pop' => 38,
    ],
    [
        'slug' => 'fontory-type-pack', 'brand' => 'Fontory', 'name' => 'Fontory Type Pack',
        'sub' => 'downloads', 'category' => 'Downloads', 'region' => 'Global', 'available' => true,
        'price_from' => 19.00, 'discount' => 0, 'logo' => '',
        'colors' => ['#1E293B', '#BE185D'], 'href' => 'software-item.php?slug=fontory-type-pack', 'pop' => 33,
    ],
];

$initialCat = isset($softwareCategories[$_GET['cat'] ?? '']) ? (string) $_GET['cat'] : 'all';

$softwareSteps = [
    ['num' => '01', 'icon' => 'ri-apps-2-line',        'title' => 'Pick your tool',       'desc' => 'Browse productivity, design, VPN, cloud storage, education and streaming plans.'],
    ['num' => '02', 'icon' => 'ri-global-line',        'title' => 'Check licence terms',  'desc' => 'Every ticket lists duration, region availability and device count clearly upfront.'],
    ['num' => '03', 'icon' => 'ri-bank-card-line',     'title' => 'Pay your way',         'desc' => 'Checkout in your preferred currency with clear pricing and zero surprise renewals.'],
    ['num' => '04', 'icon' => 'ri-key-2-line',         'title' => 'Activate instantly',   'desc' => 'Receive your licence key or activation link by email with clear setup steps included.'],
];

$softwareFaqs = [
    ['Are these subscriptions auto-renewing?', 'No. Prepaid licences and memberships bought on NESVRA do not auto-charge your card when the term ends.'],
    ['How will I receive my licence key?', 'Keys and activation links arrive by email and inside your NESVRA account, usually within 5 to 15 minutes after payment confirmation.'],
    ['Do the tools work worldwide?', 'Most software licences in our catalogue are global. Any region-specific restriction is shown on the card before checkout.'],
    ['Can businesses buy multiple seats?', 'Yes. Merchants and corporate teams can order in bulk or manage department spend from the business workspace.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gift-store data-initial-cat="<?= htmlspecialchars($initialCat, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. FRESH MINT HERO BLENDING INTO PURE WHITE (Matches Homepage Software #CDEFE0)
             ========================================================= -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#0B2A22] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #BBE8D4 0%, #CDEFE0 46%, #E6F7F0 74%, #F4FBF8 90%, #FFFFFF 100%);"
        >
            <div
                class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/45 blur-[130px]"
                aria-hidden="true"
            ></div>

            <!-- Atmospheric Cloud Horizon Blending Mint Into Pure White Page -->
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
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#0B2A22]/65">
                            <a href="index.php" class="transition hover:text-[#0B2A22]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#0F9D75]">Software</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#0B2A22] sm:text-5xl lg:text-[62px]">
                            Software and subscriptions, paid your way
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#0B2A22]/75 sm:text-lg">
                            Licences, productivity and design tools, education and memberships, priced in your currency with activation steps included.
                        </p>

                        <!-- Live Software Search Bar -->
                        <div class="relative mt-8 max-w-xl">
                            <div class="flex items-center rounded-full bg-white p-1.5 pl-5 shadow-[0_20px_50px_-14px_rgba(11,42,34,0.16)] ring-1 ring-[#0B2A22]/10 focus-within:ring-2 focus-within:ring-[#0F9D75]/45">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="sw-search" class="sr-only">Search software and subscriptions</label>
                                <input
                                    id="sw-search"
                                    data-gc-search
                                    type="search"
                                    autocomplete="off"
                                    placeholder="Search NordVPN, Notion, Figma, Spotify..."
                                    class="w-full bg-transparent px-3 py-2.5 text-sm font-medium text-dark placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <a href="#software-catalog" class="shrink-0 rounded-full bg-[#0B2A22] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#0F9D75] sm:px-6 sm:text-sm">
                                    Browse
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Signature Homepage Software 4-Shape Geometric SVG Artwork -->
                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#0F9D75]/18 blur-3xl"></div>
                            <svg viewBox="0 0 200 200" class="relative h-72 w-72 rotate-6 drop-shadow-[0_24px_40px_rgba(11,42,34,0.12)] xl:h-80 xl:w-80">
                                <rect x="34" y="34" width="62" height="62" rx="12" fill="#0F9D75"/>
                                <circle cx="135" cy="65" r="31" fill="#FF8A00"/>
                                <circle cx="65" cy="135" r="31" fill="#0B2A22"/>
                                <rect x="104" y="104" width="62" height="62" rx="12" fill="#0F9D75" opacity="0.55"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. SOFTWARE CATALOGUE (Category Pills + Sort + Reuse software-card.php)
             ========================================================= -->
        <section id="software-catalog" class="relative z-10 w-full bg-white pt-6 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Filter Bar -->
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 lg:flex-row lg:items-center">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <?php foreach ($softwareCategories as $slug => $label): ?>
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
                        <span class="text-xs font-medium text-soft"><strong data-gc-count class="text-dark"><?= count($allSoftwareCards) ?></strong> products</span>
                        <select data-gc-sort aria-label="Sort software products" class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-dark focus:border-[#1D1B2E] focus:outline-none">
                            <option value="popular">Sort: Popular</option>
                            <option value="price-asc">Price: Low to high</option>
                            <option value="price-desc">Price: High to low</option>
                            <option value="name">Name: A to Z</option>
                        </select>
                    </div>
                </div>

                <!-- Responsive Marketplace Grid (1-col mobile, 2-col tablet, 4-col desktop, paginated 10 at a time) -->
                <div data-gc-grid class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($allSoftwareCards as $index => $card): ?>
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
                            <?php require __DIR__ . '/partials/software-card.php'; ?>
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
                    <h3 class="font-heading text-lg font-semibold text-dark">No matching software</h3>
                    <p class="mt-1 text-sm text-soft">Try another tool name or clear the category filter.</p>
                    <button type="button" data-gc-reset class="mt-4 cursor-pointer rounded-full bg-[#1D1B2E] px-5 py-2 text-xs font-medium text-white">Show all software</button>
                </div>

            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-software-works';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How software licences work';
        $hwLead    = 'From choosing a plan to instant activation in four steps.';
        $hwSkin    = 'mint';
        $hwSteps   = $softwareSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. SOFTWARE FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'software-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Software FAQs';
        $faqLead    = 'Answers on prepaid terms, activation links and multi-seat orders.';
        $faqItems   = $softwareFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
