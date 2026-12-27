<?php

declare(strict_types=1);

require_once __DIR__ . '/data/platform-api.php';

$gamingMeta = [
    'steam-pc-wallet' => [
        'platform'  => 'Windows, macOS, Linux',
        'code_type' => 'Wallet code',
        'redeem'    => 'Open Steam, click Games, choose Redeem a Steam Wallet Code and paste the key shown in your NESVRA receipt.',
    ],
    'playstation-console-credit' => [
        'platform'  => 'PS4, PS5',
        'code_type' => 'Store credit',
        'redeem'    => 'Sign in to the PlayStation Store on console or web, open Redeem Codes and enter your 12-digit voucher.',
    ],
    'roblox-digital-credit' => [
        'platform'  => 'Mobile, PC, Console',
        'code_type' => 'Digital PIN',
        'redeem'    => 'Visit roblox.com/redeem, sign in to your account and type the digital PIN from your email or account receipt.',
    ],
    'epic-games-store-card' => [
        'platform'  => 'PC, Console, Mobile',
        'code_type' => 'Store card',
        'redeem'    => 'Sign in at store.epicgames.com, open your account menu, choose Redeem Code and paste your digital voucher.',
    ],
];

$defaultGamingMeta = [
    'platform'  => 'PC, Console, Mobile',
    'code_type' => 'Digital code',
    'redeem'    => 'Sign in to your account for this brand, open Redeem Code and paste the digital key shown in your NESVRA receipt.',
];

$gamingCatalogue = [];
foreach (nv_platform_gift_cards('') as $item) {
    if (($item['division'] ?? '') !== 'gaming') {
        continue;
    }
    $itemSlug = (string) ($item['slug'] ?? '');
    if ($itemSlug === '') {
        continue;
    }
    $meta = $gamingMeta[$itemSlug] ?? $defaultGamingMeta;
    $eta = '5 minutes';
    if (preg_match('/(\d+\s*minutes?)/i', (string) ($item['delivery_estimate'] ?? ''), $m)) {
        $eta = $m[1];
    }
    $denoms = array_values(array_map('intval', (array) ($item['denominations'] ?? [])));
    $gamingCatalogue[$itemSlug] = [
        'brand'     => (string) ($item['brand'] ?? 'NESVRA'),
        'name'      => (string) ($item['name'] ?? $itemSlug),
        'category'  => (string) ($item['sub'] ?? 'Gaming'),
        'region'    => (string) ($item['region'] ?? 'Global'),
        'logo'      => (string) ($item['logo'] ?? ''),
        'colors'    => (is_array($item['colors'] ?? null) && count($item['colors']) >= 2) ? $item['colors'] : ['#1D1B2E', '#7A5CFA'],
        'denoms'    => !empty($denoms) ? $denoms : [10],
        'discount'  => (int) ($item['discount'] ?? 0),
        'eta'       => $eta,
        'platform'  => (string) $meta['platform'],
        'code_type' => (string) $meta['code_type'],
        'redeem'    => (string) $meta['redeem'],
    ];
}

// Legacy non-canonical gaming items preserved for existing catalogue links
$legacyGamingItems = [
    'skyclash-coins' => [
        'brand' => 'SkyClash', 'name' => 'SkyClash Coins', 'category' => 'Mobile gaming', 'region' => 'Global',
        'logo' => '', 'colors' => ['#0EA5E9', '#0369A1'],
        'denoms' => [2, 5, 10, 20], 'discount' => 0, 'eta' => '5 minutes',
        'platform' => 'iOS, Android', 'code_type' => 'In-game currency',
        'redeem' => 'Open SkyClash, go to Shop, tap Redeem Voucher and paste your code to credit coins immediately.',
    ],
    'arcadehub-pass' => [
        'brand' => 'ArcadeHub', 'name' => 'ArcadeHub Pass, 3 months', 'category' => 'Subscriptions', 'region' => 'US, GB, CA +3',
        'logo' => '', 'colors' => ['#7A5CFA', '#4C1D95'],
        'denoms' => [25], 'discount' => 0, 'eta' => '5 minutes',
        'platform' => 'Console, PC', 'code_type' => '3-month membership',
        'redeem' => 'Log in to your ArcadeHub account, open Subscriptions, select Activate Pass and enter your membership code.',
    ],
    'gameforge-wallet-credit' => [
        'brand' => 'GameForge', 'name' => 'GameForge Wallet Credit', 'category' => 'Wallet credits', 'region' => 'Global',
        'logo' => '', 'colors' => ['#1E293B', '#7A5CFA'],
        'denoms' => [10, 25, 50], 'discount' => 0, 'eta' => '5 minutes',
        'platform' => 'PC, Web', 'code_type' => 'Wallet credit',
        'redeem' => 'Sign in to GameForge, open Wallet Balance, select Top up with code and paste the key.',
    ],
    'level-up-voucher' => [
        'brand' => 'Level Up', 'name' => 'Level Up Gaming Voucher', 'category' => 'Vouchers', 'region' => 'NG, GH, KE +3',
        'logo' => '', 'colors' => ['#0F9D75', '#065F46'],
        'denoms' => [10, 25, 50], 'discount' => 0, 'eta' => '15 minutes',
        'platform' => 'Mobile, PC, Console', 'code_type' => 'Multi-game voucher',
        'redeem' => 'Visit the Level Up redemption portal, select your supported game or store and enter the voucher PIN.',
    ],
    'questkey-activation-key' => [
        'brand' => 'QuestKey', 'name' => 'QuestKey Activation Key', 'category' => 'Activation keys', 'region' => 'Global',
        'logo' => '', 'colors' => ['#DB2777', '#5B21B6'],
        'denoms' => [30, 60], 'discount' => 10, 'eta' => '15 minutes',
        'platform' => 'PC', 'code_type' => 'Activation key',
        'redeem' => 'Open your QuestKey launcher, select Activate a Product, paste the licence key and begin your download.',
    ],
    'arcadehub-pass-12' => [
        'brand' => 'ArcadeHub', 'name' => 'ArcadeHub Pass, 12 months', 'category' => 'Subscriptions', 'region' => 'US, GB, CA +3',
        'logo' => '', 'colors' => ['#6D28D9', '#0F766E'],
        'denoms' => [80], 'discount' => 8, 'eta' => '5 minutes',
        'platform' => 'Console, PC', 'code_type' => '12-month membership',
        'redeem' => 'Log in to your ArcadeHub account, open Subscriptions, select Activate Pass and enter your 12-month code.',
    ],
];
$gamingCatalogue += $legacyGamingItems;

$gamingAliases = [
    'gameforge-pc-wallet'      => 'steam-pc-wallet',
    'playvault-console-credit' => 'playstation-console-credit',
    'legends-arena-gems'       => 'roblox-digital-credit',
    'nexus-console-store-card' => 'epic-games-store-card',
];

$rawSlug = (string) ($_GET['slug'] ?? 'steam-pc-wallet');
$slug = $gamingAliases[$rawSlug] ?? $rawSlug;
$defaultSlug = (string) (array_key_first($gamingCatalogue) ?? 'steam-pc-wallet');
$product = $gamingCatalogue[$slug] ?? $gamingCatalogue[$defaultSlug];
$c1 = htmlspecialchars($product['colors'][0], ENT_QUOTES, 'UTF-8');
$c2 = htmlspecialchars($product['colors'][1], ENT_QUOTES, 'UTF-8');
$defaultVal = (float) $product['denoms'][0];
$disc = (int) $product['discount'];
$unitPay = $defaultVal * (1 - $disc / 100);

$pageTitle = $product['name'] . ' | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gc-detail data-discount="<?= $disc ?>" data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">

        <!-- Electric Violet Blended Hero Header -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-14 font-body text-white sm:pt-32 lg:pt-36"
            style="background: linear-gradient(180deg, #5F40EA 0%, #7A5CFA 48%, #CFC2FE 84%, #FFFFFF 100%);"
        >
            <!-- Signature Gaming D-Pad SVG Artwork -->
            <div class="pointer-events-none absolute -top-8 -right-10 sm:top-0 sm:right-4 lg:right-12" aria-hidden="true">
                <div class="absolute inset-6 rounded-full bg-[#C8F03C]/20 blur-3xl"></div>
                <svg viewBox="0 0 200 200" class="relative h-44 w-44 rotate-6 opacity-80 sm:h-56 sm:w-56">
                    <path d="M82 40h36v42h42v36h-42v42H82v-42H40V82h42z" fill="#C8F03C"/>
                    <circle cx="150" cy="150" r="20" fill="#FFB4D2"/>
                    <rect x="26" y="140" width="34" height="34" rx="8" fill="#FFFFFF"/>
                </svg>
            </div>
            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-white/75">
                    <a href="index.php" class="transition hover:text-white">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="gaming.php" class="transition hover:text-white">Gaming</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-[#C8F03C]"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </nav>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-[#1D1B2E] shadow-2xs">
                            <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($disc > 0): ?>
                                <span class="ml-1 rounded-full bg-[#7A5CFA] px-2 py-0.5 text-[10px] text-white">-<?= $disc ?>%</span>
                            <?php endif; ?>
                        </span>
                        <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.03em] text-white drop-shadow-xs sm:text-4xl">
                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                    </div>
                    <a href="gaming.php" class="inline-flex items-center gap-1.5 rounded-full border border-white/30 bg-white/95 px-4 py-2 text-xs font-semibold text-[#1D1B2E] transition hover:bg-white">
                        <i class="ri-arrow-left-line"></i>
                        <span>All gaming</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Main Split: Ticket Visual & Specs (Left) | Denomination Picker & Checkout (Right) -->
        <section class="relative z-10 w-full bg-white pt-4 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    <!-- LEFT (6 cols): True-Proportion Gaming Ticket + Flat Hairline Specs -->
                    <div class="order-2 space-y-8 lg:order-1 lg:col-span-6" data-aos="fade-up">
                        <!-- Signature Cream Ticket Preview (Retains original card proportions, scaled cleanly) -->
                        <article
                            class="gm-card group relative mx-auto w-full max-w-[340px] text-[#2b2218]"
                            style="--accent: <?= $c1 ?>;"
                        >
                            <!-- Upper body -->
                            <div class="p-4 pb-3">
                                <!-- Brand tile with confetti & gamepad buddy -->
                                <div
                                    class="gm-tile flex h-36 items-center justify-center px-5"
                                    style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);"
                                >
                                    <!-- Tiny confetti -->
                                    <span class="pointer-events-none absolute left-6 bottom-6 h-2 w-2 rounded-full bg-white/45"></span>
                                    <span class="pointer-events-none absolute left-14 top-7 h-1.5 w-1.5 rounded-full bg-white/50"></span>
                                    <span class="pointer-events-none absolute right-24 top-6 h-2.5 w-2.5 rounded-full border border-white/40"></span>

                                    <?php if ($disc > 0): ?>
                                        <span class="absolute left-3.5 top-3.5 z-10 inline-flex items-center rounded-full bg-[#fffaf0] px-2.5 py-1 text-[11px] font-bold tracking-wide text-[#2b2218] shadow-sm">
                                            -<?= $disc ?>%
                                        </span>
                                    <?php endif; ?>

                                    <span class="absolute right-3.5 top-3.5 z-10 rounded-full bg-white/25 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                                        <?= htmlspecialchars($product['code_type'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>

                                    <?php if (!empty($product['logo'])): ?>
                                        <img
                                            src="<?= htmlspecialchars($product['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?> logo"
                                            class="gm-logo relative z-[1] h-14 max-w-[180px] object-contain brightness-0 invert drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)]"
                                        >
                                    <?php else: ?>
                                        <span class="gm-logo relative z-[1] font-heading text-3xl font-semibold tracking-tight text-white drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)] sm:text-4xl">
                                            <?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>

                                    <!-- Original gamepad buddy -->
                                    <svg class="gm-buddy" viewBox="0 0 56 40" fill="none" aria-hidden="true">
                                        <g class="gm-bob">
                                            <path d="M10 15C10 8.5 14 5 20.5 5H35.5C42 5 46 8.5 46 15C46 22 48 30 43 34C39.6 36.4 36 33.8 34 30H22C20 33.8 16.4 36.4 13 34C8 30 10 22 10 15Z" fill="#fff7e6" />
                                            <path d="M10.6 24c.6 4 1.6 7 4 9.2" stroke="#000" stroke-opacity=".06" stroke-width="2" stroke-linecap="round" />
                                            <path d="M15 11c2-3 5-4.2 9-4.2" stroke="#fff" stroke-width="1.6" stroke-linecap="round" opacity=".9" />
                                            <path d="M15 8.6v3.6M13.2 10.4h3.6" stroke="<?= $c2 ?>" stroke-width="1.4" stroke-linecap="round" />
                                            <circle cx="41" cy="9.6" r="1.3" fill="<?= $c1 ?>" />
                                            <circle cx="43.6" cy="13" r="1.3" fill="<?= $c2 ?>" opacity=".7" />
                                            <ellipse class="gm-eye" cx="22" cy="15" rx="1.7" ry="2.2" fill="#2b2218" />
                                            <ellipse class="gm-eye" cx="34" cy="15" rx="1.7" ry="2.2" fill="#2b2218" />
                                            <circle cx="22.6" cy="14.2" r=".6" fill="#fff" />
                                            <circle cx="34.6" cy="14.2" r=".6" fill="#fff" />
                                            <ellipse cx="17.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75" />
                                            <ellipse cx="38.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75" />
                                            <path d="M25.5 19.4c1.2 1.6 3.8 1.6 5 0" stroke="#2b2218" stroke-width="1.4" stroke-linecap="round" />
                                        </g>
                                        <path class="gm-twinkle" d="M51 3l1 2.5 2.5 1-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1z" fill="#fff" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Lower ticket stub with dashed tear line -->
                            <div class="relative flex items-center justify-between px-6 pt-5 pb-6">
                                <span class="pointer-events-none absolute left-[22px] right-[22px] top-0 border-t-[1.5px] border-dashed border-[#dccfb4]" aria-hidden="true"></span>
                                <div>
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#8b7e6a]">
                                        <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <p class="mt-1 font-heading text-lg font-semibold text-[#2b2218]">
                                        <?= htmlspecialchars($product['platform'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#8b7e6a]">Value</p>
                                    <span data-gcd-card-val class="font-heading text-3xl font-semibold tracking-tight text-[#2b2218] sm:text-4xl">$<?= number_format($defaultVal, 0) ?></span>
                                </div>
                            </div>
                        </article>

                        <div class="grid grid-cols-3 gap-4 border-y border-[#EAECEF] py-5 text-center">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Delivery</p>
                                <p class="mt-1 text-sm font-bold text-[#111827]"><?= htmlspecialchars($product['eta'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="border-x border-[#EAECEF] px-2">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Region</p>
                                <p class="mt-1 text-sm font-bold text-[#111827]"><?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Platform</p>
                                <p class="mt-1 text-sm font-bold text-[#111827]"><?= htmlspecialchars($product['platform'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>

                        <!-- Region Notice -->
                        <div class="border-l-2 border-[#7A5CFA] bg-[#F8F6FF] py-3.5 pl-4 pr-3 text-sm leading-relaxed text-[#374151]">
                            <p class="font-semibold text-[#111827]">Check your account region</p>
                            <p class="mt-0.5 text-xs text-[#4B5563] sm:text-sm">
                                Valid for <strong><?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?></strong> accounts. Digital keys cannot usually be swapped once revealed.
                            </p>
                        </div>

                        <div class="space-y-2">
                            <h2 class="font-heading text-lg font-semibold text-[#111827]">How to redeem</h2>
                            <p class="text-[15px] leading-7 text-[#4B5563]"><?= $product['redeem'] ?></p>
                        </div>
                    </div>

                    <!-- RIGHT (6 cols): Flat Hairline Checkout Rail -->
                    <div class="order-1 border-b border-[#EAECEF] pb-8 lg:order-2 lg:col-span-6 lg:border-b-0 lg:border-l lg:pb-0 lg:pl-10" data-aos="fade-up" data-aos-delay="100">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-dark">Choose amount (USD)</h2>

                            <div class="mt-3.5 grid grid-cols-3 gap-2.5 sm:grid-cols-5">
                                <?php foreach ($product['denoms'] as $di => $dv): ?>
                                    <button
                                        type="button"
                                        data-gcd-denom="<?= (float) $dv ?>"
                                        class="cursor-pointer rounded-2xl border py-3 text-sm font-bold transition <?= $di === 0 ? 'border-[#1D1B2E] bg-[#1D1B2E] text-white shadow-xs' : 'border-slate-200 bg-[#F9F9FA] text-dark hover:border-[#1D1B2E]/40 hover:bg-white' ?>"
                                    >
                                        $<?= (int) $dv ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="gcd-qty" class="block text-xs font-bold uppercase tracking-wider text-soft">Quantity</label>
                                    <select id="gcd-qty" data-gcd-qty class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#1D1B2E] focus:bg-white focus:outline-none">
                                        <?php for ($q = 1; $q <= 10; $q++): ?><option value="<?= $q ?>"><?= $q ?></option><?php endfor; ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="gcd-send-to" class="block text-xs font-bold uppercase tracking-wider text-soft">Send to</label>
                                    <select id="gcd-send-to" data-gcd-send-to class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#1D1B2E] focus:bg-white focus:outline-none">
                                        <option value="self">My account &amp; email</option>
                                        <option value="gift">Someone else as a gift</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Recipient Fields (Shown only when sending as a gift) -->
                            <div data-gcd-gift-fields class="mt-4 hidden space-y-3 rounded-2xl bg-[#F9F9FA] p-4">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <input type="text" placeholder="Recipient name" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none">
                                    <input type="email" placeholder="Recipient email" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none">
                                </div>
                                <textarea rows="2" maxlength="240" placeholder="Message (optional)" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none"></textarea>
                            </div>

                            <!-- Upfront Total -->
                            <div class="mt-6 flex items-end justify-between rounded-2xl bg-[#F9F9FA] p-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-soft">Total you pay</p>
                                    <p class="text-[11px] font-semibold text-emerald-700">No extra fee on gaming codes</p>
                                </div>
                                <span data-gcd-total class="font-heading text-3xl font-semibold text-royal">$<?= number_format($unitPay, 2) ?></span>
                            </div>

                            <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                                <button type="button" data-gcd-buy class="group btn-primary flex-1 justify-center">
                                    <span>Buy now</span>
                                    <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                                </button>
                                <button type="button" data-gcd-cart class="btn-secondary flex-1 justify-center">
                                    <i class="ri-shopping-cart-2-line text-base leading-none"></i>
                                    <span>Add to cart</span>
                                </button>
                            </div>

                            <p data-gcd-feedback class="mt-3 hidden rounded-xl bg-emerald-50 px-3.5 py-2.5 text-xs font-semibold text-emerald-800"></p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
