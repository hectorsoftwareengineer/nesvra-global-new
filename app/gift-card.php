<?php

declare(strict_types=1);

$giftCatalogue = [
    'amazon-gift-card' => [
        'brand' => 'Amazon', 'name' => 'Amazon Gift Card', 'category' => 'Shopping', 'region' => 'Global',
        'logo' => 'assets/images/brands/amazon.svg', 'colors' => ['#FF9900', '#E47911'],
        'denoms' => [10, 25, 50, 100, 200], 'custom' => [5, 500], 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Open the Amazon website or app, go to Account &rarr; Gift Cards &rarr; Redeem a Gift Card, and enter your code.',
    ],
    'netflix-gift-card' => [
        'brand' => 'Netflix', 'name' => 'Netflix Gift Card', 'category' => 'Streaming', 'region' => 'Global',
        'logo' => 'assets/images/brands/netflix.svg', 'colors' => ['#E50914', '#831010'],
        'denoms' => [15, 30, 60], 'custom' => null, 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Visit netflix.com/redeem, sign in to your account and paste the digital code.',
    ],
    'apple-store-card' => [
        'brand' => 'Apple', 'name' => 'Apple Store Card', 'category' => 'Digital stores', 'region' => 'Global',
        'logo' => 'assets/images/brands/apple.svg', 'colors' => ['#2C2C30', '#111113'],
        'denoms' => [10, 25, 50, 100], 'custom' => null, 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Open the App Store, tap your profile picture, select Redeem Gift Card or Code and enter your PIN.',
    ],
    'playstation-gift-card' => [
        'brand' => 'PlayStation', 'name' => 'PlayStation Gift Card', 'category' => 'Gaming', 'region' => 'Global',
        'logo' => 'assets/images/brands/playstation.svg', 'colors' => ['#00439C', '#001F5C'],
        'denoms' => [10, 20, 50, 100], 'custom' => null, 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Sign in to the PlayStation Store, select Redeem Codes and enter your 12-digit voucher code.',
    ],
    'spotify-gift-card' => [
        'brand' => 'Spotify', 'name' => 'Spotify Gift Card', 'category' => 'Entertainment', 'region' => 'Global',
        'logo' => 'assets/images/brands/spotify.svg', 'colors' => ['#1DB954', '#0F6B2F'],
        'denoms' => [10, 30, 60], 'custom' => null, 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Open spotify.com/redeem, log in to your account and type the code shown in your NESVRA receipt.',
    ],
    'steam-gift-card' => [
        'brand' => 'Steam', 'name' => 'Steam Wallet Gift Card', 'category' => 'Gaming', 'region' => 'Global',
        'logo' => 'assets/images/brands/steam.svg', 'colors' => ['#2A475E', '#171A21'],
        'denoms' => [10, 20, 50, 100], 'custom' => null, 'discount' => 3, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Open Steam, click Games &rarr; Redeem a Steam Wallet Code and paste the key.',
    ],
    'roblox-gift-card' => [
        'brand' => 'Roblox', 'name' => 'Roblox Digital Card', 'category' => 'Gaming', 'region' => 'Global',
        'logo' => 'assets/images/brands/roblox.svg', 'colors' => ['#3949AB', '#1A237E'],
        'denoms' => [10, 25, 50, 100], 'custom' => null, 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Go to roblox.com/redeem, sign in to your account and enter the digital PIN.',
    ],
    'wanderly-travel-card' => [
        'brand' => 'Wanderly', 'name' => 'Wanderly Travel Card', 'category' => 'Travel', 'region' => 'US, GB, FR +4',
        'logo' => '', 'colors' => ['#20BCEB', '#0F766E'],
        'denoms' => [50, 100, 250, 500], 'custom' => [25, 1000], 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Apply the voucher code at checkout when booking flights or stays with Wanderly.',
    ],
    'staynest-hotel-card' => [
        'brand' => 'StayNest', 'name' => 'StayNest Hotel Card', 'category' => 'Travel', 'region' => 'US, GB, AE +2',
        'logo' => '', 'colors' => ['#18243A', '#2563FF'],
        'denoms' => [50, 100, 200], 'custom' => null, 'discount' => 2, 'eta' => '5 minutes',
        'source' => 'Supplier stock', 'redeem' => 'Enter your StayNest gift code on the payment screen of any eligible hotel booking.',
    ],
    'tasty-table-dining-card' => [
        'brand' => 'Tasty Table', 'name' => 'Tasty Table Dining Card', 'category' => 'Dining', 'region' => 'US, GB, NG +3',
        'logo' => '', 'colors' => ['#E8553D', '#9A3412'],
        'denoms' => [20, 50, 100], 'custom' => null, 'discount' => 4, 'eta' => '15 minutes',
        'source' => 'Managed stock', 'redeem' => 'Show your digital barcode in person or enter the code during online ordering.',
    ],
    'glow-and-co-beauty-card' => [
        'brand' => 'Glow & Co', 'name' => 'Glow & Co Beauty Card', 'category' => 'Lifestyle', 'region' => 'US, GB, FR +2',
        'logo' => '', 'colors' => ['#DB2777', '#F59E0B'],
        'denoms' => [25, 50, 100], 'custom' => null, 'discount' => 0, 'eta' => '15 minutes',
        'source' => 'Managed stock', 'redeem' => 'Sign in to Glow & Co, add items to bag and paste your gift card code at checkout.',
    ],
    'nesvra-rewards-card' => [
        'brand' => 'NESVRA', 'name' => 'NESVRA Rewards Card', 'category' => 'Corporate rewards', 'region' => 'Global',
        'logo' => '', 'colors' => ['#081F5C', '#FF8A00'],
        'denoms' => [10, 25, 50, 100, 250], 'custom' => [5, 1000], 'discount' => 0, 'eta' => '5 minutes',
        'source' => 'Managed stock', 'redeem' => 'Redeem in your NESVRA account to shop across eSIMs, airtime, gift cards and more.',
    ],
];

$slug = (string) ($_GET['slug'] ?? 'amazon-gift-card');
$product = $giftCatalogue[$slug] ?? $giftCatalogue['amazon-gift-card'];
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

        <!-- Warm Sand Blended Hero Header -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-14 font-body text-[#1D1B2E] sm:pt-32 lg:pt-36"
            style="background: linear-gradient(180deg, #EDE0CB 0%, #F3E8D6 48%, #FBF6EE 82%, #FFFFFF 100%);"
        >
            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-[#1D1B2E]/65">
                    <a href="index.php" class="transition hover:text-[#1D1B2E]">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="gift-cards.php" class="transition hover:text-[#1D1B2E]">Gift cards</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-[#E8553D]"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </nav>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1 text-[11px] font-bold text-[#1D1B2E] shadow-2xs">
                            <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($disc > 0): ?>
                                <span class="ml-1 rounded-full bg-[#E8553D] px-2 py-0.5 text-[10px] text-white">-<?= $disc ?>%</span>
                            <?php endif; ?>
                        </span>
                        <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.03em] text-[#1D1B2E] sm:text-4xl">
                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                    </div>
                    <a href="gift-cards.php" class="inline-flex items-center gap-1.5 rounded-full border border-[#1D1B2E]/15 bg-white/90 px-4 py-2 text-xs font-semibold text-[#1D1B2E] transition hover:bg-white">
                        <i class="ri-arrow-left-line"></i>
                        <span>All gift cards</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Main Split: Card Visual & Redeem Info (Left) | Value Picker & Send as Gift (Right) -->
        <section class="relative z-10 w-full bg-white pt-4 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    <!-- LEFT (6 cols): True-Proportion Gift Card + Flat Hairline Specs -->
                    <div class="order-2 space-y-8 lg:order-1 lg:col-span-6" data-aos="fade-up">
                        <div
                            class="relative mx-auto flex aspect-[16/10] w-full max-w-[380px] flex-col justify-between overflow-hidden rounded-[26px] p-7 text-white shadow-[0_24px_56px_-18px_rgba(0,0,0,0.28)]"
                            style="background: linear-gradient(145deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);"
                        >
                            <!-- Decorative printed-card rings (matches gift-card.php) -->
                            <div class="pointer-events-none absolute -right-16 -bottom-20 h-64 w-64 rounded-full border border-white/12"></div>
                            <div class="pointer-events-none absolute -right-8 -bottom-12 h-44 w-44 rounded-full border border-white/12"></div>

                            <div class="relative z-[1] flex items-center justify-between">
                                <span class="font-heading text-xl font-semibold"><?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="rounded-full bg-white/20 px-3 py-1 text-[11px] font-semibold backdrop-blur-sm">Digital code</span>
                            </div>

                            <div class="relative z-[1] flex items-end justify-between">
                                <?php if (!empty($product['logo'])): ?>
                                    <img src="<?= htmlspecialchars($product['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?>" class="h-12 w-auto brightness-0 invert drop-shadow-md">
                                <?php else: ?>
                                    <span class="font-heading text-2xl font-semibold text-white/90"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                                <span data-gcd-card-val class="font-heading text-4xl font-semibold tracking-tight">$<?= number_format($defaultVal, 0) ?></span>
                            </div>
                        </div>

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
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Fee</p>
                                <p class="mt-1 text-sm font-bold text-emerald-700">$0.00</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <h2 class="font-heading text-lg font-semibold text-[#111827]">How to redeem</h2>
                            <p class="text-[15px] leading-7 text-[#4B5563]"><?= $product['redeem'] ?></p>
                        </div>
                    </div>

                    <!-- RIGHT (6 cols): Flat Hairline Checkout Rail -->
                    <div class="order-1 border-b border-[#EAECEF] pb-8 lg:order-2 lg:col-span-6 lg:border-b-0 lg:border-l lg:pb-0 lg:pl-10" data-aos="fade-up" data-aos-delay="100">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-dark">Choose a value (USD)</h2>

                            <?php if (!empty($product['custom'])): ?>
                                <div class="mt-3.5">
                                    <label for="gcd-custom" class="sr-only">Enter amount (USD)</label>
                                    <div class="flex items-center rounded-2xl border border-slate-200 bg-[#F9F9FA] px-4 focus-within:border-[#1D1B2E] focus-within:bg-white focus-within:ring-2 focus-within:ring-[#1D1B2E]/10">
                                        <span class="text-base font-bold text-slate-400">$</span>
                                        <input
                                            id="gcd-custom"
                                            data-gcd-custom
                                            type="number"
                                            min="<?= (int) $product['custom'][0] ?>"
                                            max="<?= (int) $product['custom'][1] ?>"
                                            value="<?= (int) $product['denoms'][0] ?>"
                                            placeholder="Enter amount (<?= (int) $product['custom'][0] ?> to <?= (int) $product['custom'][1] ?>)"
                                            class="w-full bg-transparent px-2.5 py-3 text-base font-bold text-dark placeholder:font-normal placeholder:text-slate-400 focus:outline-none"
                                        >
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">USD</span>
                                    </div>
                                    <p class="mt-1.5 text-xs text-soft">Enter any amount from $<?= (int) $product['custom'][0] ?> to $<?= (int) $product['custom'][1] ?>, or pick a suggestion below.</p>
                                </div>
                            <?php endif; ?>

                            <div class="mt-3.5 flex flex-wrap gap-2">
                                <?php foreach ($product['denoms'] as $di => $dv): ?>
                                    <button
                                        type="button"
                                        data-gcd-denom="<?= (float) $dv ?>"
                                        class="cursor-pointer rounded-full border px-5 py-2.5 text-sm font-bold transition <?= $di === 0 ? 'border-[#1D1B2E] bg-[#1D1B2E] text-white shadow-xs' : 'border-slate-200 bg-[#F9F9FA] text-dark hover:border-[#1D1B2E]/40 hover:bg-white' ?>"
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
                                <textarea rows="2" maxlength="240" placeholder="Gift message (optional)" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none"></textarea>
                            </div>

                            <!-- Upfront Total -->
                            <div class="mt-6 flex items-end justify-between rounded-2xl bg-[#F9F9FA] p-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-soft">Total you pay</p>
                                    <p class="text-[11px] text-emerald-700 font-semibold">No fee on gift cards</p>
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
