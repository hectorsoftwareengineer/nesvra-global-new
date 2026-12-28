<?php
/**
 * Unified Expanding Glassmorphic Navbar (app/partials/navbar.php)
 * Mirrors all menus, columns, featured spotlights, search, locale & auth states from core/data/navigation.php.
 * Supports logged-out (Brand-Orange "Sign in" pill) and logged-in (Circled user profile avatar with border,
 * auto-activated via sessionStorage.nv_session or ?logged_in=1).
 */

$isLoggedInPreview = isset($_GET['logged_in']) && $_GET['logged_in'] === '1';

$navMegaMenus = [
    'shop' => [
        'label' => 'Shop',
        'cols' => [
            'Connectivity' => [
                ['Travel eSIM', 'esim', 'ri-sim-card-2-line', 'Country, regional and global data plans'],
                ['International airtime', 'airtime', 'ri-smartphone-line', 'Top up any supported phone, at home or abroad'],
                ['Mobile data bundles', 'mobile-data', 'ri-wifi-line', 'Data plans by allowance and validity'],
                ['Bulk recharge', 'bulk-airtime', 'ri-stack-line', 'Recharge many numbers from one CSV'],
            ],
            'Gift cards & gaming' => [
                ['Gift cards', 'gift-cards', 'ri-gift-2-line', 'Shopping, streaming, dining and travel brands'],
                ['Gaming', 'gaming', 'ri-gamepad-line', 'Console, PC and mobile credits and keys'],
                ['Brand directory', 'brands', 'ri-bookmark-3-line', 'Every brand, with where it works'],
                ['Gaming region guide', 'gaming-regions', 'ri-map-2-line', 'Pick the right region before you buy'],
            ],
            'Software, bills & more' => [
                ['Software and subscriptions', 'software', 'ri-apps-2-line', 'Licences, memberships and activation codes'],
                ['Pay bills', 'bills', 'ri-bill-line', 'Electricity, TV, internet and water'],
                ['Deals and offers', 'deals', 'ri-price-tag-3-line', 'Current promotions with clear terms'],
                ['Whole marketplace', 'marketplace', 'ri-store-3-line', 'Browse every category in one place'],
            ],
        ],
        'feature' => [
            'tag'   => 'Travel eSIM',
            'title' => 'Land connected',
            'desc'  => 'Install an eSIM before you fly and switch it on when you arrive. No roaming surprises.',
            'cta'   => 'Shop eSIM plans',
            'href'  => 'esim',
            'icon'  => 'ri-sim-card-2-line',
            'image' => 'assets/img/media/happy-traveller.webp',
        ],
    ],
    'travel' => [
        'label' => 'Travel',
        'cols' => [
            'Book' => [
                ['Flights', 'flights', 'ri-plane-line', 'One-way, return and multi-city'],
                ['Hotels', 'hotels', 'ri-hotel-line', 'Rooms with clear cancellation rules'],
                ['Plan a trip', 'travel', 'ri-suitcase-3-line', 'Flights, stays and connectivity together'],
            ],
            'Travel extras' => [
                ['Travel eSIM', 'esim', 'ri-sim-card-2-line', 'Data for your destination'],
                ['Travel gift cards', 'gift-cards?cat=travel', 'ri-gift-2-line', 'Gifts for the traveller in your life'],
                ['Device compatibility', 'esim-setup?tab=compatibility', 'ri-smartphone-line', 'Check your phone supports eSIM'],
            ],
            'Help' => [
                ['Travel help and policies', 'travel-help', 'ri-question-line', 'Changes, cancellations and refunds'],
                ['Travel terms', 'travel-help#terms', 'ri-file-list-3-line', 'The rules for bookings'],
                ['Manage a booking', 'travel-manage', 'ri-bookmark-3-line', 'Tickets, changes and refund tracking'],
            ],
        ],
        'feature' => [
            'tag'   => 'Flights & Stays',
            'title' => 'Plan the whole trip',
            'desc'  => 'Search flights and hotels, then add an eSIM so you are online the moment you land.',
            'cta'   => 'Explore travel',
            'href'  => 'travel',
            'icon'  => 'ri-plane-line',
            'image' => 'assets/images/travel-hotel.jpg',
        ],
    ],
    'business' => [
        'label' => 'Business',
        'cols' => [
            'Sell with NESVRA' => [
                ['Become an agent', 'business-agents', 'ri-user-star-line', 'Earn commission on every sale'],
                ['Become a merchant', 'business-merchants', 'ri-store-2-line', 'Add digital products to your store or app'],
                ['Affiliate programme', 'business-affiliate', 'ri-links-line', 'Earn by recommending NESVRA'],
            ],
            'For organisations' => [
                ['Corporate solutions', 'business-corporate', 'ri-building-2-line', 'Budgets, approvals and bulk orders'],
                ['Bulk purchasing', 'bulk-airtime', 'ri-stack-line', 'Gift cards, airtime and data at scale'],
                ['Employee rewards', 'business-corporate', 'ri-award-line', 'Recognise teams with instant rewards'],
            ],
            'Platform' => [
                ['White-label services', 'business-white-label', 'ri-paint-brush-line', 'Your own branded digital store'],
                ['Partner programme', 'business-partners', 'ri-shake-hands-line', 'Supply, distribution and technology'],
                ['Developer API', 'developers', 'ri-code-s-slash-line', 'Catalogue, orders and webhooks'],
            ],
        ],
        'feature' => [
            'tag'   => 'NESVRA Business',
            'title' => 'Grow with NESVRA',
            'desc'  => 'Agents, merchants, corporate buyers and partners on one platform with one catalogue.',
            'cta'   => 'Talk to our team',
            'href'  => 'business-contact',
            'icon'  => 'ri-briefcase-4-line',
            'image' => 'assets/img/media/cta-wide.webp',
        ],
    ],
    'developers' => [
        'label' => 'Developers',
        'cols' => [
            'Start building' => [
                ['Developer overview', 'developers?doc=overview', 'ri-code-s-slash-line', 'What you can build with NESVRA'],
                ['Getting started', 'developers?doc=getting-started', 'ri-rocket-line', 'From sign-up to your first sandbox order'],
                ['Authentication', 'developers?doc=authentication', 'ri-key-2-line', 'Keys, scopes and request signing'],
            ],
            'Reference' => [
                ['API reference', 'developers?doc=reference', 'ri-book-open-line', 'Endpoints, parameters and responses'],
                ['Webhooks', 'developers?doc=webhooks', 'ri-webhook-line', 'Receive and verify events'],
                ['Errors and rate limits', 'developers?doc=errors', 'ri-error-warning-line', 'Codes, retries and limits'],
            ],
            'Tools' => [
                ['Sandbox', 'developers?doc=sandbox', 'ri-flask-line', 'Test numbers and outcomes'],
                ['SDKs and examples', 'developers?doc=sdks', 'ri-terminal-box-line', 'Code for common languages'],
                ['API status', 'developers?doc=status', 'ri-pulse-line', 'Component status and incidents'],
            ],
        ],
        'feature' => [
            'tag'   => 'REST API & Webhooks',
            'title' => 'Ship in days, not months',
            'desc'  => 'One integration for gift cards, recharge, eSIM and more, with signed webhooks and idempotent orders.',
            'cta'   => 'Open developer workspace',
            'href'  => 'developers?doc=sandbox',
            'icon'  => 'ri-terminal-window-line',
            'image' => 'assets/images/globe-bg.png',
        ],
    ],
    'resources' => [
        'label' => 'Resources',
        'cols' => [
            'Get help' => [
                ['Help Centre', 'help', 'ri-question-line', 'Orders, payments, delivery and accounts'],
                ['Frequently asked questions', 'faqs', 'ri-questionnaire-line', 'Quick answers'],
                ['Contact support', 'contact', 'ri-customer-service-2-line', 'Rihana or a person'],
                ['Track an order', 'track-order', 'ri-truck-line', 'Status with your reference'],
            ],
            'Learn' => [
                ['Knowledge Centre', 'guides', 'ri-book-2-line', 'Practical guides for every service'],
                ['eSIM installation', 'esim-setup?tab=installation', 'ri-install-line', 'iPhone and Android, step by step'],
                ['Product guides', 'guides?g=gift-cards', 'ri-compass-3-line', 'Redeem, activate and install'],
                ['Country guides', 'country-guides', 'ri-earth-line', 'What NESVRA offers where you are'],
            ],
            'News' => [
                ['Blog', 'blog', 'ri-article-line', 'Guides and stories'],
                ['Newsroom', 'newsroom', 'ri-newspaper-line', 'Press releases and media'],
                ['Service status', 'developers?doc=status', 'ri-pulse-line', 'Current status of each service'],
            ],
        ],
        'feature' => [
            'tag'   => '24/7 Support',
            'title' => 'Ask Rihana',
            'desc'  => 'Our assistant answers questions about products, delivery and your account, and hands over to a person when needed.',
            'cta'   => 'Get support',
            'href'  => 'contact',
            'icon'  => 'ri-sparkling-2-line',
            'image' => 'assets/img/media/happy-customer.webp',
        ],
    ],
];

$navCompanyCards = [
    ['About NESVRA',           'about',              'ri-building-4-line',       'Our mission and global reach'],
    ['How NESVRA works',       './#how-it-works', 'ri-compass-3-line',        'From search to delivery in minutes'],
    ['Our services',           'marketplace',        'ri-apps-2-line',           'Eight digital services in one account'],
    ['Countries and coverage', 'country-guides',     'ri-global-line',           '22 local markets and 249 countries'],
    ['Security',               'security',           'ri-shield-keyhole-line',   '2-step verification, passkeys and alerts'],
    ['Partnerships',           'business-partners',  'ri-shake-hands-line',      'Supply, distribution and white-label'],
    ['Careers',                'careers',            'ri-team-line',             'Build cross-border digital commerce'],
    ['Contact',                'contact',            'ri-chat-smile-2-line',     'Reach customer support or our sales team'],
];

$navPopularSearches = [
    ['eSIM Europe', './#esim', 'ri-sim-card-2-line'],
    ['Airtime Nigeria', './#airtime', 'ri-smartphone-line'],
    ['Gaming credit', 'gaming', 'ri-gamepad-line'],
    ['Streaming gift card', './#gift-cards', 'ri-netflix-fill'],
    ['Flights', 'flights', 'ri-plane-line'],
];

$navQuickCategories = [
    ['eSIM', './#esim', 'ri-sim-card-2-line'],
    ['Airtime', './#airtime', 'ri-smartphone-line'],
    ['Data', 'mobile-data', 'ri-wifi-line'],
    ['Gift cards', './#gift-cards', 'ri-gift-2-line'],
    ['Gaming', 'gaming', 'ri-gamepad-line'],
    ['Software', 'software', 'ri-apps-2-line'],
    ['Flights', 'flights', 'ri-plane-line'],
    ['Hotels', 'hotels', 'ri-hotel-line'],
    ['Bills', 'bills', 'ri-bill-line'],
    ['Deals', 'deals', 'ri-price-tag-3-line'],
];
?>

<!-- Subtle Page Scrim When Glass Navbar Expands -->
<div
    data-nav-backdrop
    class="pointer-events-none fixed inset-0 z-40 bg-slate-950/15 opacity-0 transition-opacity duration-300"
    aria-hidden="true"
></div>

<!-- Floating Morphing Glassmorphic Navbar (Contracts Smoothly on Scroll, Expands Downward on Hover) -->
<?php require __DIR__ . '/campaign.php'; ?>

<!-- Floating Morphing Glassmorphic Navbar (Contracts Smoothly on Scroll, Expands Downward on Hover) -->
<header
    data-site-header
    class="pointer-events-none fixed inset-x-0 top-0 z-50 px-3 pt-3 transition-[padding,top] duration-300 ease-[cubic-bezier(0.25,0.8,0.25,1)] sm:px-6 sm:pt-4"
>
    <div
        data-nav-shell
        class="nav-glass-shell pointer-events-auto mx-auto w-full"
    >
        <!-- =========================================================
             TOP BAR ROW (Always Visible Inside the Unified Glass Shell)
             ========================================================= -->
        <div class="flex h-[60px] items-center justify-between gap-2 px-4 sm:h-[60px] sm:px-5">

            <!-- Left: Brand Logo -->
            <a
                href="./"
                class="flex shrink-0 items-center gap-2 focus:outline-none"
                aria-label="NESVRA Global home"
            >
                <img
                    src="assets/images/nesvra-logo.png"
                    alt="NESVRA"
                    class="h-7 w-auto object-contain sm:h-8"
                >
            </a>

            <!-- Center: Desktop Hover Mega-Menu Triggers -->
            <nav class="hidden items-center gap-0.5 lg:flex" aria-label="Main navigation">
                <?php foreach ($navMegaMenus as $key => $menu): ?>
                    <button
                        type="button"
                        data-nav-trigger="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                        aria-expanded="false"
                        aria-controls="nav-panel-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                        class="nav-pill-trigger group inline-flex cursor-pointer items-center gap-1 rounded-full px-3 py-2 text-[13.5px] font-medium whitespace-nowrap text-[#1E293B] transition-all duration-200 hover:bg-white/80 hover:text-[#0F172A]"
                    >
                        <span><?= htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        <i data-nav-caret class="ri-arrow-down-s-line text-sm leading-none text-slate-500 transition-transform duration-300"></i>
                    </button>
                <?php endforeach; ?>

                <button
                    type="button"
                    data-nav-trigger="company"
                    aria-expanded="false"
                    aria-controls="nav-panel-company"
                    class="nav-pill-trigger group inline-flex cursor-pointer items-center gap-1 rounded-full px-3 py-2 text-[13.5px] font-medium whitespace-nowrap text-[#1E293B] transition-all duration-200 hover:bg-white/80 hover:text-[#0F172A]"
                >
                    <span>Company</span>
                    <i data-nav-caret class="ri-arrow-down-s-line text-sm leading-none text-slate-500 transition-transform duration-300"></i>
                </button>
            </nav>

            <!-- Right: Search Trigger, Locale, Wishlist, Cart & Auth (Orange Sign-In OR Circled Profile Avatar) -->
            <div class="flex items-center gap-1.5 sm:gap-2">

                <!-- Search Dropdown Trigger -->
                <button
                    type="button"
                    data-nav-trigger="search"
                    aria-expanded="false"
                    aria-controls="nav-panel-search"
                    aria-label="Search NESVRA"
                    class="nav-pill-trigger flex h-9 w-9 cursor-pointer items-center justify-center rounded-full text-[#1E293B] transition-all duration-200 hover:bg-white/90 hover:text-royal sm:h-10 sm:w-10"
                >
                    <i class="ri-search-line text-[18px] leading-none"></i>
                </button>

                <!-- Location & Currency Switcher Trigger -->
                <?php
                $nvNavCountry = $GLOBALS['NV_ACTIVE_COUNTRY'] ?? 'GLOBAL';
                $nvNavCur = $GLOBALS['NV_ACTIVE_CUR'] ?? 'USD';
                $nvNavLabel = ($nvNavCountry === 'GLOBAL' ? 'Global' : $nvNavCountry) . ' · ' . $nvNavCur;
                $nvNavFlagSrc = $nvNavCountry !== 'GLOBAL' ? 'assets/img/flags/' . strtolower($nvNavCountry) . '.svg' : '';
                ?>
                <button
                    type="button"
                    data-nav-trigger="locale"
                    aria-expanded="false"
                    aria-controls="nav-panel-locale"
                    aria-label="Country and currency"
                    class="nav-pill-trigger hidden h-9 cursor-pointer items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/80 px-3 text-xs font-semibold text-[#1E293B] transition-all duration-200 hover:bg-white hover:text-royal sm:inline-flex"
                >
                    <span data-nav-locale-flag class="inline-flex h-4 w-4 shrink-0 items-center justify-center overflow-hidden rounded-full">
                        <?php if ($nvNavFlagSrc !== ''): ?>
                            <img src="<?= htmlspecialchars($nvNavFlagSrc, ENT_QUOTES, 'UTF-8') ?>" alt="" class="h-full w-full object-cover">
                        <?php else: ?>
                            <i class="ri-global-line text-sm leading-none text-royal"></i>
                        <?php endif; ?>
                    </span>
                    <span data-nav-locale-label><?= htmlspecialchars($nvNavLabel, ENT_QUOTES, 'UTF-8') ?></span>
                </button>

                <!-- Wishlist -->
                <a
                    href="favourites"
                    aria-label="Favourites"
                    class="relative hidden h-10 w-10 items-center justify-center rounded-full text-[#1E293B] transition-all duration-200 hover:bg-white/90 hover:text-royal sm:flex"
                >
                    <i class="ri-heart-3-line text-[18px] leading-none"></i>
                    <span
                        data-wish-count
                        hidden
                        class="hidden absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-brand-orange px-1 text-[10px] font-bold text-white shadow-xs"
                    ></span>
                </a>

                <!-- Cart -->
                <a
                    href="cart"
                    aria-label="Shopping cart"
                    class="relative flex h-9 w-9 items-center justify-center rounded-full text-[#1E293B] transition-all duration-200 hover:bg-white/90 hover:text-royal sm:h-10 sm:w-10"
                >
                    <i class="ri-shopping-cart-2-line text-[18px] leading-none"></i>
                    <span
                        data-cart-count
                        hidden
                        class="hidden absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-royal px-1 text-[10px] font-bold text-white shadow-xs"
                    ></span>
                </a>

                <!-- AUTH STATE A (Logged Out): Brand-Orange "Sign in" Pill Button (Kept Orange, Medium Font) -->
                <a
                    href="login"
                    data-account-link
                    data-nav-signin
                    aria-label="Sign in"
                    class="nav-signin <?= $isLoggedInPreview ? 'hidden' : 'inline-flex' ?> ml-1 shrink-0 items-center justify-center gap-1.5 rounded-full bg-brand-orange px-4 py-2 text-xs font-medium text-white shadow-[0_6px_16px_-4px_rgba(255,138,0,0.45)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand-orange/90 sm:px-5 sm:py-2.5 sm:text-sm"
                >
                    <i class="nav-signin-icon-full ri-user-3-line text-base leading-none"></i>
                    <i class="nav-signin-icon-compact ri-user-add-line text-[17px] leading-none"></i>
                    <span data-account-label class="nav-signin-label">Sign in</span>
                </a>

                <!-- AUTH STATE B (Logged In): Circled User Profile Picture With Crisp Border -->
                <button
                    type="button"
                    data-nav-avatar
                    data-nav-trigger="account"
                    aria-expanded="false"
                    aria-controls="nav-panel-account"
                    aria-label="Your NESVRA account"
                    class="<?= $isLoggedInPreview ? 'inline-flex' : 'hidden' ?> relative ml-1 h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full border-2 border-brand-orange bg-white p-0.5 shadow-[0_4px_12px_rgba(8,31,92,0.14)] transition-transform duration-300 hover:scale-105"
                >
                    <img
                        src="assets/img/media/happy-customer.webp"
                        alt="Account profile"
                        class="h-full w-full rounded-full object-cover"
                    >
                    <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-white bg-emerald-500"></span>
                </button>

                <!-- Mobile Menu Toggle (< lg) -->
                <button
                    type="button"
                    data-nav-mobile-toggle
                    aria-expanded="false"
                    aria-controls="nav-panel-mobile"
                    aria-label="Open menu"
                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-white/75 text-[#0F172A] shadow-2xs transition hover:bg-white lg:hidden"
                >
                    <i data-nav-mobile-icon class="ri-menu-3-line text-lg leading-none"></i>
                </button>
            </div>
        </div>

        <!-- =========================================================
             UNIFIED DOWNWARD-EXPANDING GLASS TRAY (Zero-Gap Morphing Body)
             ========================================================= -->
        <div data-nav-tray class="nav-expand-tray">
            <div class="nav-expand-inner">
                <div class="border-t border-slate-900/[0.07] px-4 pt-5 pb-6 sm:px-7 sm:pt-6 sm:pb-7">

                    <!-- 1–5. FIVE MEGA-MENUS (3 Link Columns + 1 Full-Bleed Image Spotlight Card) -->
                    <?php foreach ($navMegaMenus as $key => $menu): ?>
                        <?php $feat = $menu['feature']; ?>
                        <div
                            id="nav-panel-<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                            data-nav-panel="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                            class="hidden"
                            role="region"
                            aria-label="<?= htmlspecialchars($menu['label'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-7">

                                <!-- Left 9 Columns: 3 Clean Structured Link Columns -->
                                <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 lg:col-span-8 xl:col-span-9">
                                    <?php foreach ($menu['cols'] as $colHeading => $links): ?>
                                        <div>
                                            <h3 class="px-2.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#334155]">
                                                <?= htmlspecialchars($colHeading, ENT_QUOTES, 'UTF-8') ?>
                                            </h3>

                                            <ul class="mt-2.5 space-y-1">
                                                <?php foreach ($links as $lnk): ?>
                                                    <li>
                                                        <a
                                                            href="<?= htmlspecialchars($lnk[1], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-nav-close-link
                                                            class="group flex items-start gap-3 rounded-2xl px-2.5 py-2.5 transition-colors duration-200 hover:bg-white/85"
                                                        >
                                                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-[#1E293B] shadow-[0_2px_8px_rgba(15,23,42,0.06)] transition-colors duration-200 group-hover:bg-royal group-hover:text-white">
                                                                <i class="<?= htmlspecialchars($lnk[2], ENT_QUOTES, 'UTF-8') ?> text-[15px] leading-none"></i>
                                                            </span>
                                                            <span class="min-w-0">
                                                                <span class="block text-[13.5px] font-semibold leading-snug text-[#0F172A] group-hover:text-royal">
                                                                    <?= htmlspecialchars($lnk[0], ENT_QUOTES, 'UTF-8') ?>
                                                                </span>
                                                                <span class="mt-0.5 block text-[12px] leading-snug text-[#475569]">
                                                                    <?= htmlspecialchars($lnk[3], ENT_QUOTES, 'UTF-8') ?>
                                                                </span>
                                                            </span>
                                                        </a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <!-- Right 3 Columns: Featured Image Card With Text Overlaid On Top -->
                                <div class="lg:col-span-4 xl:col-span-3">
                                    <a
                                        href="<?= htmlspecialchars($feat['href'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-nav-close-link
                                        class="group relative flex h-full min-h-[245px] flex-col justify-between overflow-hidden rounded-[22px] bg-slate-900 p-5 text-white shadow-[0_14px_32px_-12px_rgba(8,31,92,0.35)]"
                                    >
                                        <!-- Full-Bleed Background Image -->
                                        <img
                                            src="<?= htmlspecialchars($feat['image'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($feat['title'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.25,0.8,0.25,1)] group-hover:scale-105"
                                            loading="lazy"
                                        >

                                        <!-- Multi-Stop Dark Scrim For Effortless White Text Legibility -->
                                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/92 via-slate-950/55 to-slate-950/25"></div>

                                        <!-- Top Frosted Tag Pill -->
                                        <div class="relative z-10 flex items-center justify-between gap-2">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-white/15 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.13em] text-white backdrop-blur-md">
                                                <i class="<?= htmlspecialchars($feat['icon'], ENT_QUOTES, 'UTF-8') ?> text-xs text-brand-orange"></i>
                                                <span><?= htmlspecialchars($feat['tag'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </span>

                                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur-md transition-colors duration-300 group-hover:border-brand-orange group-hover:bg-brand-orange">
                                                <i class="ri-arrow-right-up-line text-sm leading-none"></i>
                                            </span>
                                        </div>

                                        <!-- Bottom Text Overlaid On Image -->
                                        <div class="relative z-10 mt-6">
                                            <h4 class="font-heading text-lg font-semibold leading-snug tracking-[-0.015em] text-white">
                                                <?= htmlspecialchars($feat['title'], ENT_QUOTES, 'UTF-8') ?>
                                            </h4>
                                            <p class="mt-1.5 text-xs leading-relaxed text-white/85">
                                                <?= htmlspecialchars($feat['desc'], ENT_QUOTES, 'UTF-8') ?>
                                            </p>
                                            <span class="mt-3.5 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-orange">
                                                <span><?= htmlspecialchars($feat['cta'], ENT_QUOTES, 'UTF-8') ?></span>
                                                <i class="ri-arrow-right-line text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                                            </span>
                                        </div>
                                    </a>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- 6. COMPANY PANEL (Clean 4x2 Grid Inside the Same Expanding Glass Shell) -->
                    <div
                        id="nav-panel-company"
                        data-nav-panel="company"
                        class="hidden"
                        role="region"
                        aria-label="Company"
                    >
                        <div class="mb-3 flex items-center justify-between px-2">
                            <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#334155]">About &amp; Company</span>
                            <span class="text-xs font-medium text-[#64748B]">NESVRA Global</span>
                        </div>
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                            <?php foreach ($navCompanyCards as $co): ?>
                                <a
                                    href="<?= htmlspecialchars($co[1], ENT_QUOTES, 'UTF-8') ?>"
                                    data-nav-close-link
                                    class="group flex items-start gap-3 rounded-2xl px-3 py-3 transition-colors duration-200 hover:bg-white/85"
                                >
                                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-[#1E293B] shadow-[0_2px_8px_rgba(15,23,42,0.06)] transition-colors duration-200 group-hover:bg-royal group-hover:text-white">
                                        <i class="<?= htmlspecialchars($co[2], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-[13.5px] font-semibold text-[#0F172A] group-hover:text-royal">
                                            <?= htmlspecialchars($co[0], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="mt-0.5 block text-xs text-[#475569]">
                                            <?= htmlspecialchars($co[3], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 7. FULL SEARCH DROPDOWN PANEL (Search Bar + Popular Chips + Quick Categories) -->
                    <div
                        id="nav-panel-search"
                        data-nav-panel="search"
                        class="hidden"
                        role="region"
                        aria-label="Search NESVRA"
                    >
                        <form action="../search" method="get" class="mx-auto max-w-4xl">
                            <div class="relative flex items-center rounded-2xl border border-slate-300/70 bg-white px-4 py-3 shadow-[0_8px_24px_-8px_rgba(8,31,92,0.10)] focus-within:border-royal focus-within:ring-2 focus-within:ring-royal/15">
                                <i class="ri-search-line text-lg text-slate-400"></i>
                                <label for="nav-global-search" class="sr-only">Search NESVRA</label>
                                <input
                                    id="nav-global-search"
                                    data-nav-search-input
                                    type="search"
                                    name="q"
                                    placeholder="Search eSIM, airtime, gift cards, games, software..."
                                    class="w-full bg-transparent px-3 text-sm font-medium text-[#0F172A] placeholder:text-slate-400 focus:outline-none sm:text-base"
                                >
                                <button
                                    type="submit"
                                    class="shrink-0 cursor-pointer rounded-full bg-brand-orange px-4 py-1.5 text-xs font-medium text-white shadow-2xs transition hover:bg-brand-orange/90"
                                >
                                    Search
                                </button>
                            </div>

                            <!-- Popular Searches -->
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                <span class="mr-1 text-xs font-semibold text-[#475569]">Popular:</span>
                                <?php foreach ($navPopularSearches as $pop): ?>
                                    <a
                                        href="<?= htmlspecialchars($pop[1], ENT_QUOTES, 'UTF-8') ?>"
                                        data-nav-close-link
                                        class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white/85 px-3 py-1.5 text-xs font-semibold text-[#1E293B] shadow-2xs transition hover:border-royal/30 hover:bg-white hover:text-royal"
                                    >
                                        <i class="<?= htmlspecialchars($pop[2], ENT_QUOTES, 'UTF-8') ?> text-xs text-brand-orange"></i>
                                        <span><?= htmlspecialchars($pop[0], ENT_QUOTES, 'UTF-8') ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>

                            <!-- Quick Browse Categories Strip -->
                            <div class="mt-5 border-t border-slate-900/[0.06] pt-4">
                                <span class="block text-[11px] font-bold uppercase tracking-[0.14em] text-[#475569]">Browse categories</span>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <?php foreach ($navQuickCategories as $qc): ?>
                                        <a
                                            href="<?= htmlspecialchars($qc[1], ENT_QUOTES, 'UTF-8') ?>"
                                            data-nav-close-link
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-white/75 px-3 py-2 text-xs font-semibold text-[#0F172A] ring-1 ring-slate-200/70 transition hover:bg-royal hover:text-white hover:ring-royal"
                                        >
                                            <i class="<?= htmlspecialchars($qc[2], ENT_QUOTES, 'UTF-8') ?> text-sm"></i>
                                            <span><?= htmlspecialchars($qc[0], ENT_QUOTES, 'UTF-8') ?></span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- ==================== PANEL: LOCALE & CURRENCY ==================== -->
                    <div
                        id="nav-panel-locale"
                        data-nav-panel="locale"
                        class="nav-panel hidden"
                        role="region"
                        aria-label="Country and currency preferences"
                    >
                        <div class="mx-auto max-w-2xl">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-heading text-base font-semibold text-[#0F172A]">Country &amp; display currency</h3>
                                    <p class="mt-0.5 text-xs text-[#475569]">Syncs across the marketplace and all your NESVRA dashboards.</p>
                                </div>
                            </div>

                            <div class="mt-4 space-y-4">
                                <div>
                                    <span class="block text-xs font-semibold text-[#334155]">Country / Market</span>
                                    <input type="hidden" data-nav-country value="<?= htmlspecialchars((string) ($GLOBALS['NV_ACTIVE_COUNTRY'] ?? 'GLOBAL'), ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-3" role="radiogroup" aria-label="Country or market">
                                        <?php foreach (($GLOBALS['NV_MARKETS'] ?? ['GLOBAL' => 'Global']) as $mCode => $mName):
                                            $isCurCountry = ($mCode === ($GLOBALS['NV_ACTIVE_COUNTRY'] ?? 'GLOBAL'));
                                            $mFlag = $mCode !== 'GLOBAL' ? 'assets/img/flags/' . strtolower((string) $mCode) . '.svg' : '';
                                        ?>
                                            <button
                                                type="button"
                                                data-nav-flag-opt="<?= htmlspecialchars((string) $mCode, ENT_QUOTES, 'UTF-8') ?>"
                                                aria-pressed="<?= $isCurCountry ? 'true' : 'false' ?>"
                                                class="flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2 text-left text-xs font-semibold transition <?= $isCurCountry ? 'border-royal bg-[#EEF4FF] text-royal' : 'border-slate-200 bg-white text-[#1E293B] hover:border-royal/40' ?>"
                                            >
                                                <span class="inline-flex h-4 w-4 shrink-0 items-center justify-center overflow-hidden rounded-full ring-1 ring-slate-200/80">
                                                    <?php if ($mFlag !== ''): ?>
                                                        <img src="<?= htmlspecialchars($mFlag, ENT_QUOTES, 'UTF-8') ?>" alt="" class="h-full w-full object-cover" loading="lazy">
                                                    <?php else: ?>
                                                        <i class="ri-global-line text-xs text-royal"></i>
                                                    <?php endif; ?>
                                                </span>
                                                <span class="truncate"><?= htmlspecialchars((string) $mName, ENT_QUOTES, 'UTF-8') ?></span>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div>
                                    <label for="nav-currency-sel" class="block text-xs font-semibold text-[#334155]">Display currency</label>
                                    <select id="nav-currency-sel" data-nav-currency class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm font-medium text-[#0F172A] focus:border-royal focus:outline-none">
                                        <?php foreach (($GLOBALS['NV_CURRENCIES'] ?? ['USD' => ['name' => 'US Dollar', 'symbol' => '$']]) as $cCode => $cMeta): ?>
                                            <option value="<?= htmlspecialchars((string) $cCode, ENT_QUOTES, 'UTF-8') ?>"<?= $cCode === ($GLOBALS['NV_ACTIVE_CUR'] ?? 'USD') ? ' selected' : '' ?>>
                                                <?= htmlspecialchars((string) $cCode . ' — ' . ($cMeta['name'] ?? $cCode), ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-end gap-2">
                                <button type="button" data-nav-save-locale class="cursor-pointer rounded-full bg-royal px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-electric">
                                    Save preferences
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 9. LOGGED-IN ACCOUNT PANEL (Shown When Hovering/Clicking the Circled User Profile Avatar) -->
                    <div
                        id="nav-panel-account"
                        data-nav-panel="account"
                        class="hidden"
                        role="region"
                        aria-label="Your account"
                    >
                        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                            <div class="flex items-center gap-3.5">
                                <span class="h-12 w-12 shrink-0 overflow-hidden rounded-full border-2 border-brand-orange bg-white p-0.5 shadow-xs">
                                    <img src="assets/img/media/happy-customer.webp" alt="" class="h-full w-full rounded-full object-cover">
                                </span>
                                <div>
                                    <p data-nav-user-name class="font-heading text-base font-semibold text-[#0F172A]">Adaora Mensah</p>
                                    <p data-nav-user-email class="text-xs font-medium text-[#475569]">adaora@nesvra.com · Verified account</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="../app" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] shadow-2xs ring-1 ring-slate-200/80 transition hover:bg-royal hover:text-white hover:ring-royal">
                                    <i class="ri-dashboard-line text-sm"></i>
                                    <span>My NESVRA</span>
                                </a>
                                <a href="../app/orders" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] shadow-2xs ring-1 ring-slate-200/80 transition hover:bg-royal hover:text-white hover:ring-royal">
                                    <i class="ri-sim-card-2-line text-sm"></i>
                                    <span>Orders &amp; eSIMs</span>
                                </a>
                                <a href="../workspaces" class="inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#0F172A] shadow-2xs ring-1 ring-slate-200/80 transition hover:bg-royal hover:text-white hover:ring-royal">
                                    <i class="ri-apps-line text-sm"></i>
                                    <span>Switch workspace</span>
                                </a>
                                <button
                                    type="button"
                                    data-nav-signout
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-rose-50 px-4 py-2 text-xs font-medium text-rose-700 transition hover:bg-rose-100"
                                >
                                    <i class="ri-logout-box-r-line text-sm"></i>
                                    <span>Sign out</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 10. MOBILE EXPANDED MENU (< lg) -->
                    <div
                        id="nav-panel-mobile"
                        data-nav-panel="mobile"
                        class="max-h-[76vh] overflow-y-auto pr-1 lg:hidden hidden"
                    >
                        <!-- Mobile Search -->
                        <form action="../search" method="get" class="mb-4">
                            <div class="flex items-center rounded-2xl border border-slate-200 bg-white px-3.5 py-2.5">
                                <i class="ri-search-line text-base text-slate-400"></i>
                                <input
                                    type="search"
                                    name="q"
                                    placeholder="Search eSIM, airtime, gift cards..."
                                    class="w-full bg-transparent px-2.5 text-sm text-[#0F172A] placeholder:text-slate-400 focus:outline-none"
                                >
                            </div>
                        </form>

                        <!-- Mobile Quick Categories -->
                        <div class="mb-4 grid grid-cols-4 gap-2">
                            <?php foreach (array_slice($navQuickCategories, 0, 8) as $mq): ?>
                                <a
                                    href="<?= htmlspecialchars($mq[1], ENT_QUOTES, 'UTF-8') ?>"
                                    data-nav-close-link
                                    class="flex flex-col items-center gap-1.5 rounded-2xl bg-white/80 p-2.5 text-center text-[11px] font-semibold text-[#0F172A] shadow-2xs"
                                >
                                    <i class="<?= htmlspecialchars($mq[2], ENT_QUOTES, 'UTF-8') ?> text-base text-brand-orange"></i>
                                    <span><?= htmlspecialchars($mq[0], ENT_QUOTES, 'UTF-8') ?></span>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Mobile Accordion Menus -->
                        <div class="divide-y divide-slate-200/70">
                            <?php foreach ($navMegaMenus as $mKey => $mData): ?>
                                <details class="group py-2.5">
                                    <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-[#0F172A]">
                                        <span><?= htmlspecialchars($mData['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <i class="ri-arrow-down-s-line text-base text-slate-400 transition-transform duration-200 group-open:rotate-180"></i>
                                    </summary>
                                    <div class="mt-2.5 space-y-3 pl-1">
                                        <?php foreach ($mData['cols'] as $cTitle => $cLinks): ?>
                                            <div>
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400"><?= htmlspecialchars($cTitle, ENT_QUOTES, 'UTF-8') ?></p>
                                                <ul class="mt-1 space-y-1">
                                                    <?php foreach ($cLinks as $cl): ?>
                                                        <li>
                                                            <a href="<?= htmlspecialchars($cl[1], ENT_QUOTES, 'UTF-8') ?>" data-nav-close-link class="flex items-center gap-2.5 rounded-xl py-1.5 text-xs font-medium text-[#1E293B]">
                                                                <i class="<?= htmlspecialchars($cl[2], ENT_QUOTES, 'UTF-8') ?> text-sm text-royal"></i>
                                                                <span><?= htmlspecialchars($cl[0], ENT_QUOTES, 'UTF-8') ?></span>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </details>
                            <?php endforeach; ?>

                            <details class="group py-2.5">
                                <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-semibold text-[#0F172A]">
                                    <span>Company</span>
                                    <i class="ri-arrow-down-s-line text-base text-slate-400 transition-transform duration-200 group-open:rotate-180"></i>
                                </summary>
                                <ul class="mt-2 grid grid-cols-2 gap-1.5 pl-1">
                                    <?php foreach ($navCompanyCards as $mco): ?>
                                        <li>
                                            <a href="<?= htmlspecialchars($mco[1], ENT_QUOTES, 'UTF-8') ?>" data-nav-close-link class="flex items-center gap-2 rounded-xl py-1.5 text-xs font-medium text-[#1E293B]">
                                                <i class="<?= htmlspecialchars($mco[2], ENT_QUOTES, 'UTF-8') ?> text-sm text-royal"></i>
                                                <span><?= htmlspecialchars($mco[0], ENT_QUOTES, 'UTF-8') ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        </div>

                        <!-- Mobile Utility Links -->
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/70 pt-3 text-xs font-semibold text-[#475569]">
                            <a href="#benefits" data-nav-close-link>Help Centre</a>
                            <a href="#benefits" data-nav-close-link>Track an order</a>
                            <a href="../register" class="text-royal">Create account</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>
