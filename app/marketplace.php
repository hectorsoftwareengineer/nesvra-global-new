<?php

declare(strict_types=1);
require_once __DIR__ . '/data/platform-api.php';
$pageTitle = 'Whole Marketplace | NESVRA Global';

$categories = [
    ['label' => 'Travel eSIM',   'href' => 'esim.php',        'icon' => 'ri-sim-card-2-line', 'bg' => '#2F5BFF', 'ink' => '#FFFFFF'],
    ['label' => 'Airtime',       'href' => 'airtime.php',     'icon' => 'ri-smartphone-line', 'bg' => '#FF8A00', 'ink' => '#1B1206'],
    ['label' => 'Mobile data',   'href' => 'mobile-data.php', 'icon' => 'ri-wifi-line',       'bg' => '#FFE0B5', 'ink' => '#1B1206'],
    ['label' => 'Gift cards',    'href' => 'gift-cards.php',  'icon' => 'ri-gift-2-line',     'bg' => '#F3E8D6', 'ink' => '#1D1B2E'],
    ['label' => 'Gaming',        'href' => 'gaming.php',      'icon' => 'ri-gamepad-line',    'bg' => '#7A5CFA', 'ink' => '#FFFFFF'],
    ['label' => 'Software',      'href' => 'software.php',    'icon' => 'ri-apps-2-line',     'bg' => '#CDEFE0', 'ink' => '#0B2A22'],
    ['label' => 'Pay bills',     'href' => 'bills.php',       'icon' => 'ri-bill-line',       'bg' => '#FFD3DF', 'ink' => '#3A0F1C'],
    ['label' => 'Deals',         'href' => 'deals.php',       'icon' => 'ri-price-tag-3-line','bg' => '#DDE3F4', 'ink' => '#0B1B3F'],
];

$mkAllCatalog = nv_platform_gift_cards('');
$mkMapCard = static function (array $item, string $detailPage): array {
    $discount = (int) ($item['discount'] ?? 0);
    $priceFrom = (float) ($item['price_from'] ?? 0);
    $card = [
        'slug'       => (string) $item['slug'],
        'brand'      => (string) $item['brand'],
        'name'       => (string) $item['name'],
        'category'   => (string) ($item['sub'] ?? ''),
        'region'     => (string) ($item['region'] ?? 'Global'),
        'available'  => true,
        'price_from' => $priceFrom,
        'discount'   => $discount,
        'logo'       => (string) ($item['logo'] ?? ''),
        'colors'     => (array) ($item['colors'] ?? ['#081F5C', '#2563FF']),
        'href'       => $detailPage . '?slug=' . $item['slug'],
    ];
    if ($discount > 0 && $discount < 100) {
        $card['original_price'] = round($priceFrom / (1 - $discount / 100), 2);
    }
    return $card;
};

$mkGiftCards = [];
$mkGaming = [];
$mkSoftware = [];
foreach ($mkAllCatalog as $item) {
    $division = (string) ($item['division'] ?? '');
    if ($division === 'gift-cards' && count($mkGiftCards) < 4) {
        $mkGiftCards[] = $mkMapCard($item, 'gift-card.php');
    } elseif ($division === 'gaming' && count($mkGaming) < 4) {
        $mkGaming[] = $mkMapCard($item, 'gaming-item.php');
    } elseif ($division === 'digital-products' && count($mkSoftware) < 4) {
        $mkSoftware[] = $mkMapCard($item, 'software-item.php');
    }
}

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Clean Soft Blue Left-Aligned Hero -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-14 font-body text-[#0B1B3F] sm:pt-32 sm:pb-16 lg:pt-36"
            style="background: linear-gradient(180deg, #E2ECFF 0%, #EFF4FF 56%, #FFFFFF 100%);"
        >
            <div class="relative z-10 mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-2xl" data-aos="fade-up">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-[#0B1B3F]/60">
                        <a href="index.php" class="transition hover:text-[#0B1B3F]">Home</a>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-royal">Marketplace</span>
                    </nav>

                    <h1 class="mt-4 font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-[#0B1B3F] sm:text-5xl lg:text-[58px]">
                        The NESVRA marketplace
                    </h1>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-[#0B1B3F]/75 sm:text-lg">
                        Gift cards, eSIMs, airtime, mobile data, gaming codes, software licences and bills — all in one place with clear region labels.
                    </p>
                </div>

                <!-- 8-Category Quick Jump Row -->
                <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-8" data-aos="fade-up" data-aos-delay="80">
                    <?php foreach ($categories as $cat): ?>
                        <a
                            href="<?= htmlspecialchars($cat['href'], ENT_QUOTES, 'UTF-8') ?>"
                            class="group flex flex-col items-center justify-center rounded-2xl bg-white p-4 text-center shadow-[0_2px_12px_rgba(8,31,92,0.05)] transition hover:-translate-y-1 hover:shadow-[0_14px_28px_-12px_rgba(8,31,92,0.16)]"
                        >
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-full transition-transform duration-300 group-hover:scale-105"
                                style="background: <?= htmlspecialchars($cat['bg'], ENT_QUOTES, 'UTF-8') ?>; color: <?= htmlspecialchars($cat['ink'], ENT_QUOTES, 'UTF-8') ?>;"
                            >
                                <i class="<?= htmlspecialchars($cat['icon'], ENT_QUOTES, 'UTF-8') ?> text-lg leading-none"></i>
                            </span>
                            <span class="mt-2.5 text-xs font-semibold text-dark"><?= htmlspecialchars($cat['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Gift Cards Band (Clean White, Zero Section Border) -->
        <section class="relative z-10 w-full bg-white py-14 font-body sm:py-20">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#E8553D]">Gift cards</p>
                        <h2 class="mt-1 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Popular digital cards</h2>
                    </div>
                    <a href="gift-cards.php" class="inline-flex items-center gap-1 text-sm font-semibold text-dark hover:text-brand-orange">
                        <span>All gift cards</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($mkGiftCards as $index => $card): ?>
                        <?php require __DIR__ . '/partials/gift-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Gaming Band (Soft Tint Shift, Zero Section Border) -->
        <section class="relative z-10 w-full bg-[#F9F9FB] py-14 font-body sm:py-20">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#7A5CFA]">Gaming</p>
                        <h2 class="mt-1 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Credits &amp; keys</h2>
                    </div>
                    <a href="gaming.php" class="inline-flex items-center gap-1 text-sm font-semibold text-dark hover:text-[#7A5CFA]">
                        <span>All gaming</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($mkGaming as $index => $card): ?>
                        <?php require __DIR__ . '/partials/gaming-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Software Band (Clean White, Zero Section Border) -->
        <section class="relative z-10 w-full bg-white py-14 font-body sm:py-24">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-wrap items-end justify-between gap-4" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#0F9D75]">Software</p>
                        <h2 class="mt-1 font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-3xl">Licences &amp; memberships</h2>
                    </div>
                    <a href="software.php" class="inline-flex items-center gap-1 text-sm font-semibold text-dark hover:text-[#0F9D75]">
                        <span>All software</span><i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($mkSoftware as $index => $card): ?>
                        <?php require __DIR__ . '/partials/software-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
