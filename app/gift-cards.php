<?php

declare(strict_types=1);
require_once __DIR__ . '/data/platform-api.php';
$pageTitle = 'Digital Gift Cards | NESVRA Global';

// Gift cards catalogue mirroring core/data/catalogue.php categories & real card schema for app/partials/gift-card.php
$giftCategories = [
    'all'           => 'All cards',
    'shopping'      => 'Shopping',
    'streaming'     => 'Streaming',
    'entertainment' => 'Entertainment',
    'digital-stores'=> 'Digital stores',
    'gaming'        => 'Gaming',
    'travel'        => 'Travel',
    'restaurants'   => 'Dining',
    'lifestyle'     => 'Lifestyle',
    'corporate'     => 'Corporate rewards',
];

$allGiftCards = [];
foreach (nv_platform_gift_cards('') as $item) {
    if (($item['division'] ?? '') !== 'gift-cards') {
        continue;
    }
    $subLabel = (string) ($item['sub'] ?? 'Shopping');
    $subSlug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(str_replace('&', 'and', $subLabel))), '-');
    $discount = (int) ($item['discount'] ?? 0);
    $priceFrom = (float) ($item['price_from'] ?? 0);
    $card = [
        'slug'       => (string) $item['slug'],
        'brand'      => (string) $item['brand'],
        'name'       => (string) $item['name'],
        'sub'        => $subSlug,
        'category'   => $subLabel,
        'region'     => (string) ($item['region'] ?? 'Global'),
        'available'  => true,
        'price_from' => $priceFrom,
        'discount'   => $discount,
        'logo'       => (string) ($item['logo'] ?? ''),
        'colors'     => (array) ($item['colors'] ?? ['#081F5C', '#2563FF']),
        'href'       => 'gift-card.php?slug=' . $item['slug'],
        'pop'        => (int) ($item['popularity'] ?? 80),
    ];
    if ($discount > 0 && $discount < 100) {
        $card['original_price'] = round($priceFrom / (1 - $discount / 100), 2);
    }
    $allGiftCards[] = $card;
}

$initialCat = isset($giftCategories[$_GET['cat'] ?? '']) ? (string) $_GET['cat'] : 'all';
$initialBrand = strtolower(trim((string) ($_GET['brand'] ?? '')));
$slugifyBrand = static fn(string $name): string => trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(str_replace('&', 'and', $name))), '-');
$initialBrandName = '';
if ($initialBrand !== '') {
    foreach ($allGiftCards as $c) {
        if ($slugifyBrand($c['brand']) === $initialBrand) {
            $initialBrandName = $c['brand'];
            break;
        }
    }
    if ($initialBrandName === '') {
        $initialBrand = '';
    }
}

$giftSteps = [
    ['num' => '01', 'icon' => 'ri-gift-2-line',      'title' => 'Choose a brand',      'desc' => 'Pick from shopping, streaming, gaming, dining or travel brands with clear region labels.'],
    ['num' => '02', 'icon' => 'ri-price-tag-3-line', 'title' => 'Select value & send', 'desc' => 'Choose a fixed or custom value. Send to yourself or straight to someone else by email.'],
    ['num' => '03', 'icon' => 'ri-shield-check-line','title' => 'Zero hidden fees',    'desc' => 'See the exact amount in your currency with zero surprise markup before you confirm.'],
    ['num' => '04', 'icon' => 'ri-mail-check-line',  'title' => 'Arrives in minutes',  'desc' => 'Codes stay masked in your NESVRA account until you choose to reveal them.'],
];

$giftFaqs = [
    ['Where can my gift card be redeemed?', 'Every gift card displays its supported country or region right on the card and product page. Global cards work across most markets the brand serves.'],
    ['Can I email a gift card straight to someone else?', 'Yes. On the product page, switch "Send to" to "Someone else as a gift", add their name, email and an optional message.'],
    ['How fast are digital codes delivered?', 'Most codes arrive by email and inside your NESVRA account within minutes after payment confirmation.'],
    ['Can I get a refund on a delivered code?', 'Delivered digital codes cannot usually be cancelled once revealed, so please double-check the brand region and recipient email before buying.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gift-store data-initial-cat="<?= htmlspecialchars($initialCat, ENT_QUOTES, 'UTF-8') ?>" data-initial-brand="<?= htmlspecialchars($initialBrand, ENT_QUOTES, 'UTF-8') ?>">

        <!-- =========================================================
             1. WARM SAND HERO BLENDING INTO PURE WHITE (Matches Homepage Gift Cards #F3E8D6)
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
                            <span class="text-[#E8553D]">Gift cards</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#1D1B2E] sm:text-5xl lg:text-[62px]">
                            Gifts that arrive in minutes
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[#1D1B2E]/75 sm:text-lg">
                            Every card shows where it works before you buy, so your gift always redeems smoothly.
                        </p>

                        <!-- Live Gift Card Search Bar -->
                        <div class="relative mt-8 max-w-xl">
                            <div class="flex items-center rounded-full bg-white p-1.5 pl-5 shadow-[0_20px_50px_-14px_rgba(29,27,46,0.16)] ring-1 ring-[#1D1B2E]/10 focus-within:ring-2 focus-within:ring-[#E8553D]/40">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="gc-search" class="sr-only">Search gift card brands</label>
                                <input
                                    id="gc-search"
                                    data-gc-search
                                    type="search"
                                    autocomplete="off"
                                    placeholder="Search Amazon, Netflix, Apple, PlayStation..."
                                    class="w-full bg-transparent px-3 py-2.5 text-sm font-medium text-dark placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <a href="#gift-catalog" class="shrink-0 rounded-full bg-[#1D1B2E] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#E8553D] sm:px-6 sm:text-sm">
                                    Browse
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
             2. GIFT CARD CATALOGUE (Category Pills + Sort + Reuse gift-card.php)
             ========================================================= -->
        <section id="gift-catalog" class="relative z-10 w-full bg-white pt-6 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Filter Bar -->
                <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-6 lg:flex-row lg:items-center">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <?php foreach ($giftCategories as $slug => $label): ?>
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
                        <a href="brands.php" class="inline-flex items-center gap-1 rounded-full bg-[#F5F6F9] px-3.5 py-2 text-xs font-semibold text-dark transition hover:bg-[#1D1B2E] hover:text-white">
                            <i class="ri-bookmark-3-line text-xs"></i>
                            <span>Brands</span>
                        </a>
                        <span class="text-xs font-medium text-soft"><strong data-gc-count class="text-dark"><?= count($allGiftCards) ?></strong> cards</span>
                        <select data-gc-sort aria-label="Sort gift cards" class="cursor-pointer rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-dark focus:border-[#1D1B2E] focus:outline-none">
                            <option value="popular">Sort: Popular</option>
                            <option value="price-asc">Price: Low to high</option>
                            <option value="price-desc">Price: High to low</option>
                            <option value="name">Name: A to Z</option>
                        </select>
                    </div>
                </div>

                <?php if ($initialBrand !== ''): ?>
                    <div data-gc-brand-bar class="mt-5 flex items-center gap-2">
                        <span class="inline-flex items-center gap-2 rounded-full bg-[#F3E8D6] px-4 py-1.5 text-xs font-semibold text-[#1D1B2E]">
                            <span>Brand: <?= htmlspecialchars($initialBrandName, ENT_QUOTES, 'UTF-8') ?></span>
                            <button type="button" data-gc-clear-brand aria-label="Clear brand filter" class="flex h-4 w-4 cursor-pointer items-center justify-center rounded-full bg-[#1D1B2E]/15 text-[#1D1B2E] transition hover:bg-[#1D1B2E] hover:text-white">
                                <i class="ri-close-line text-xs leading-none"></i>
                            </button>
                        </span>
                    </div>
                <?php endif; ?>

                <!-- Responsive Marketplace Grid (1-col mobile, 2-col tablet, 4-col desktop, paginated 10 at a time) -->
                <div data-gc-grid class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($allGiftCards as $index => $card): ?>
                        <?php
                        $brandSlug = $slugifyBrand($card['brand']);
                        $hay = strtolower($card['name'] . ' ' . $card['brand'] . ' ' . $card['category'] . ' ' . $card['region']);
                        $showInit = ($initialCat === 'all' || $card['sub'] === $initialCat) && ($initialBrand === '' || $brandSlug === $initialBrand);
                        ?>
                        <div
                            data-gc-item
                            data-sub="<?= htmlspecialchars($card['sub'], ENT_QUOTES, 'UTF-8') ?>"
                            data-brand="<?= htmlspecialchars($brandSlug, ENT_QUOTES, 'UTF-8') ?>"
                            data-price="<?= (float) $card['price_from'] ?>"
                            data-name="<?= htmlspecialchars($card['name'], ENT_QUOTES, 'UTF-8') ?>"
                            data-pop="<?= (int) $card['pop'] ?>"
                            data-hay="<?= htmlspecialchars($hay, ENT_QUOTES, 'UTF-8') ?>"
                            class="<?= $showInit ? '' : 'hidden' ?>"
                        >
                            <?php require __DIR__ . '/partials/gift-card.php'; ?>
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
                    <h3 class="font-heading text-lg font-semibold text-dark">No matching gift cards</h3>
                    <p class="mt-1 text-sm text-soft">Try another brand name or clear the category filter.</p>
                    <button type="button" data-gc-reset class="mt-4 cursor-pointer rounded-full bg-[#1D1B2E] px-5 py-2 text-xs font-medium text-white">Show all cards</button>
                </div>

            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Scroll-Timeline Steps Component)
             ========================================================= -->
        <?php
        $hwId      = 'how-gift-cards-work';
        $hwBgClass = 'bg-[#F9F9FB]';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How gift cards work';
        $hwLead    = 'From choosing a brand to instant delivery in four steps.';
        $hwSkin    = 'coral';
        $hwSteps   = $giftSteps;
        require __DIR__ . '/partials/steps-section.php';
        ?>

        <!-- =========================================================
             4. GIFT CARD FAQs (Shared FAQ Component)
             ========================================================= -->
        <?php
        $faqId      = 'gift-card-faqs';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Gift card FAQs';
        $faqLead    = 'Good to know about regions, delivery and refunds before you buy.';
        $faqItems   = $giftFaqs;
        require __DIR__ . '/partials/faq-section.php';
        ?>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
