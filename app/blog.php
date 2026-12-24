<?php

declare(strict_types=1);
$pageTitle = 'Blog & Stories | NESVRA Global';

$articles = [
    [
        'cat'     => 'Gift cards',
        'date'    => 'Nov 20, 2026',
        'read'    => '7 min read',
        'title'   => 'How to Buy International Gift Cards Online',
        'excerpt' => 'Buying a gift card for someone in another country is easy once you know about regions, currencies and delivery. Here is a simple checklist.',
        'image'   => '../assets/img/media/happy-customer.webp',
        'alt'     => 'Customer buying a digital gift card online on a phone',
        'href'    => 'gift-cards.php',
    ],
    [
        'cat'     => 'Travel eSIM',
        'date'    => 'Nov 14, 2026',
        'read'    => '6 min read',
        'title'   => 'What Is a Travel eSIM and How Does It Work?',
        'excerpt' => 'A travel eSIM lets you land with mobile data already waiting on your phone. Here is how to install it over Wi-Fi before you fly.',
        'image'   => '../assets/img/media/happy-traveller.webp',
        'alt'     => 'Traveller using a mobile eSIM abroad',
        'href'    => 'esim-setup.php',
    ],
    [
        'cat'     => 'Airtime & bills',
        'date'    => 'Nov 08, 2026',
        'read'    => '5 min read',
        'title'   => 'Sending Airtime & Data Home Without Hidden Fees',
        'excerpt' => 'How to double-check country codes, compare data bundles and send prepaid mobile credit in seconds.',
        'image'   => '../assets/img/media/phone-hand.webp',
        'alt'     => 'Sending mobile airtime from a smartphone',
        'href'    => 'airtime.php',
    ],
    [
        'cat'     => 'Travel',
        'date'    => 'Oct 29, 2026',
        'read'    => '6 min read',
        'title'   => 'Before You Fly: Baggage Rules and Fare Re-checks Explained',
        'excerpt' => 'Why ticket prices sometimes change before checkout and how to spot refundable fares and checked bag allowances upfront.',
        'image'   => '../assets/img/media/travel-flight.webp',
        'alt'     => 'Wing view from a passenger flight',
        'href'    => 'flights.php',
    ],
    [
        'cat'     => 'Gaming & software',
        'date'    => 'Oct 19, 2026',
        'read'    => '4 min read',
        'title'   => 'Avoiding Region Locks on Gaming Vouchers and Codes',
        'excerpt' => 'PlayStation, Xbox, Steam and Nintendo all enforce store regions differently. Check yours before redeeming a code.',
        'image'   => '../assets/img/media/in-flight.webp',
        'alt'     => 'Digital entertainment and gaming setup',
        'href'    => 'gaming-regions.php',
    ],
    [
        'cat'     => 'Security',
        'date'    => 'Oct 11, 2026',
        'read'    => '5 min read',
        'title'   => 'Protecting Your Wallet with Passkeys and 2-Step Verification',
        'excerpt' => 'Simple steps to lock down your NESVRA account so codes, receipts and saved phone numbers stay strictly yours.',
        'image'   => '../assets/img/media/security-shield.webp',
        'alt'     => 'Account security protection',
        'href'    => 'faqs.php?cat=security',
    ],
];

$cats = ['All', 'Gift cards', 'Travel eSIM', 'Airtime & bills', 'Travel', 'Gaming & software', 'Security'];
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
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="help.php" class="transition hover:text-white">Resources</a>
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
