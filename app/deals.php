<?php

declare(strict_types=1);
$pageTitle = 'Deals & Offers | NESVRA Global';

$promoCodes = [
    ['code' => 'NESVRA10',  'desc' => '10% off gift cards and digital products in your cart', 'ends' => '31 Jan 2027', 'badge' => 'Active'],
    ['code' => 'WELCOME5',  'desc' => '5% off your first travel eSIM order',                  'ends' => '28 Feb 2027', 'badge' => 'New users'],
    ['code' => 'GAMER3',    'desc' => '3% off eligible console and PC wallet codes',          'ends' => '15 Jan 2027', 'badge' => 'Gaming'],
];

$discountedGifts = [
    ['slug' => 'steam-gift-card',          'brand' => 'Steam',       'name' => 'Steam Wallet Gift Card',   'category' => 'Gaming',      'region' => 'Global',          'available' => true, 'price_from' => 10.00, 'discount' => 3, 'original_price' => 10.30, 'logo' => 'assets/images/brands/steam.svg',       'colors' => ['#2A475E', '#171A21'], 'href' => 'gift-card.php?slug=steam-gift-card'],
    ['slug' => 'tasty-table-dining-card',  'brand' => 'Tasty Table', 'name' => 'Tasty Table Dining Card',  'category' => 'Dining',      'region' => 'US, GB, NG +3',   'available' => true, 'price_from' => 20.00, 'discount' => 4, 'original_price' => 20.85, 'logo' => '',                                     'colors' => ['#E8553D', '#9A3412'], 'href' => 'gift-card.php?slug=tasty-table-dining-card'],
    ['slug' => 'staynest-hotel-card',      'brand' => 'StayNest',    'name' => 'StayNest Hotel Card',      'category' => 'Travel',      'region' => 'US, GB, AE +2',   'available' => true, 'price_from' => 50.00, 'discount' => 2, 'original_price' => 51.00, 'logo' => '',                                     'colors' => ['#18243A', '#2563FF'], 'href' => 'gift-card.php?slug=staynest-hotel-card'],
    ['slug' => 'nexus-console-store-card', 'brand' => 'Epic Games',  'name' => 'Epic Games Store Card',    'category' => 'Console',     'region' => 'US, GB, CA +2',   'available' => true, 'price_from' => 14.55, 'discount' => 3, 'original_price' => 15.00, 'logo' => 'assets/images/brands/epicgames.svg',   'colors' => ['#059669', '#064E3B'], 'href' => 'gaming-item.php?slug=nexus-console-store-card'],
];

$discountedSoftware = [
    ['slug' => 'secureshield-vpn',    'brand' => 'NordVPN',   'name' => 'NordVPN, 1 year',               'category' => 'Software licences',  'region' => 'Global', 'available' => true, 'price_from' => 31.20,  'discount' => 20, 'original_price' => 39.00,  'logo' => 'assets/images/brands/nordvpn.svg', 'colors' => ['#4687FF', '#1E40AF'], 'href' => 'software-item.php?slug=secureshield-vpn'],
    ['slug' => 'docflow-office-suite','brand' => 'Notion',    'name' => 'Notion Plus, 1 year',           'category' => 'Productivity tools', 'region' => 'Global', 'available' => true, 'price_from' => 58.65,  'discount' => 15, 'original_price' => 69.00,  'logo' => 'assets/images/brands/notion.svg',  'colors' => ['#1F2937', '#0F172A'], 'href' => 'software-item.php?slug=docflow-office-suite'],
    ['slug' => 'canvasly-pro',        'brand' => 'Figma',     'name' => 'Figma Pro, 1 year',             'category' => 'Design tools',       'region' => 'Global', 'available' => true, 'price_from' => 107.10, 'discount' => 10, 'original_price' => 119.00, 'logo' => 'assets/images/brands/figma.svg',   'colors' => ['#A259FF', '#6D28D9'], 'href' => 'software-item.php?slug=canvasly-pro'],
    ['slug' => 'cloudkeep-storage',   'brand' => 'CloudKeep', 'name' => 'CloudKeep Storage 2 TB, 1 year','category' => 'Cloud services',     'region' => 'Global', 'available' => true, 'price_from' => 94.05,  'discount' => 5,  'original_price' => 99.00,  'logo' => '',                                 'colors' => ['#0284C7', '#4338CA'], 'href' => 'software-item.php?slug=cloudkeep-storage'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Warm Sand Left-Aligned Split Hero (Matches Gift Cards #F3E8D6) -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-[#1D1B2E] sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #EDE0CB 0%, #F3E8D6 46%, #F9F2E8 74%, #FCF9F4 90%, #FFFFFF 100%);"
        >
            <div class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/45 blur-[130px]" aria-hidden="true"></div>

            <!-- Cloud Horizon Fade -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img src="assets/images/hero-clouds.png" alt="" class="h-full w-full object-cover object-bottom opacity-65 mix-blend-screen saturate-0">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#1D1B2E]/65">
                            <a href="index.php" class="transition hover:text-[#1D1B2E]">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#E8553D]">Deals &amp; offers</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1D1B2E] sm:text-5xl lg:text-[60px]">
                            Current deals with clear terms
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1D1B2E]/75 sm:text-lg">
                            Copy active promo codes straight into your cart or browse discounted gift cards, gaming codes and software licences.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <a href="#discounted" class="group btn-primary">
                                <span>View discounted items</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="marketplace.php" class="btn-secondary">
                                <span>Whole marketplace</span>
                            </a>
                        </div>
                    </div>

                    <div class="hidden justify-center lg:col-span-5 lg:flex lg:justify-end" aria-hidden="true" data-aos="fade-left" data-aos-delay="100">
                        <div class="relative">
                            <div class="absolute inset-8 rounded-full bg-[#E8553D]/18 blur-3xl"></div>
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

        <!-- Promo Codes Strip (Clean Open Layout, No Section Border) -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-16">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#E8553D]">Promo codes</p>
                    <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Apply at checkout</h2>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                    <?php foreach ($promoCodes as $idx => $pc): ?>
                        <div
                            data-aos="fade-up"
                            data-aos-delay="<?= $idx * 70 ?>"
                            class="flex flex-col justify-between rounded-[24px] bg-[#FAF9F7] p-6"
                        >
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <code class="font-mono text-lg font-bold text-[#1D1B2E]"><?= htmlspecialchars($pc['code'], ENT_QUOTES, 'UTF-8') ?></code>
                                    <span class="rounded-full bg-white px-2.5 py-0.5 text-[11px] font-semibold text-[#E8553D]"><?= htmlspecialchars($pc['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <p class="mt-2.5 text-sm leading-relaxed text-[#4B5563]"><?= htmlspecialchars($pc['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="mt-5 flex items-center justify-between">
                                <span class="text-xs text-slate-400">Ends <?= htmlspecialchars($pc['ends'], ENT_QUOTES, 'UTF-8') ?></span>
                                <button
                                    type="button"
                                    data-copy-code="<?= htmlspecialchars($pc['code'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-dark px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-orange"
                                >
                                    <i class="ri-file-copy-line text-xs"></i>
                                    <span>Copy</span>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Discounted Products (Zero Section Border) -->
        <section id="discounted" class="relative z-10 w-full bg-[#F9F9FB] py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#E8553D]">Price drops</p>
                        <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Discounted gift cards &amp; gaming</h2>
                    </div>
                    <a href="gift-cards.php" class="inline-flex items-center gap-1 text-sm font-semibold text-dark hover:text-brand-orange">
                        <span>All gift cards</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($discountedGifts as $index => $card): ?>
                        <?php require __DIR__ . '/partials/gift-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <div class="mt-16 flex flex-wrap items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#0F9D75]">Software savings</p>
                        <h2 class="mt-1.5 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Discounted software licences</h2>
                    </div>
                    <a href="software.php" class="inline-flex items-center gap-1 text-sm font-semibold text-dark hover:text-[#0F9D75]">
                        <span>All software</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>

                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($discountedSoftware as $index => $card): ?>
                        <?php require __DIR__ . '/partials/software-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
