<?php

declare(strict_types=1);

require_once __DIR__ . '/data/platform-api.php';

$softwareMeta = [
    'spotify-premium' => [
        'term'    => 'Prepaid (no auto-renew)',
        'devices' => 'All devices',
        'redeem'  => 'Visit spotify.com/redeem, sign in to your account and enter the prepaid membership code from your NESVRA receipt.',
    ],
    'nordvpn-1-year' => [
        'term'    => '12 months prepaid',
        'devices' => 'Up to 10 devices',
        'redeem'  => 'Open your NordVPN account dashboard, select Redeem Activation Code and apply the key delivered to your email.',
    ],
    'notion-plus-1-year' => [
        'term'    => '12 months prepaid',
        'devices' => 'Web, desktop, mobile',
        'redeem'  => 'Open Notion Settings, go to Billing, choose Apply Voucher or Licence Code and paste the code from your receipt.',
    ],
    'figma-pro-1-year' => [
        'term'    => '12 months prepaid',
        'devices' => 'Web, macOS, Windows',
        'redeem'  => 'Follow the activation link sent to your email to apply your 12-month Figma Pro seat to your workspace.',
    ],
];

$defaultSoftwareMeta = [
    'term'    => 'Prepaid licence',
    'devices' => 'All supported devices',
    'redeem'  => 'Sign in to your account for this service, open Billing or Redeem Code and apply the digital key from your NESVRA receipt.',
];

$softwareCatalogue = [];
foreach (nv_platform_gift_cards('') as $item) {
    if (($item['division'] ?? '') !== 'digital-products') {
        continue;
    }
    $itemSlug = (string) ($item['slug'] ?? '');
    if ($itemSlug === '') {
        continue;
    }
    $meta = $softwareMeta[$itemSlug] ?? $defaultSoftwareMeta;
    $eta = '5 minutes';
    if (preg_match('/(\d+\s*minutes?)/i', (string) ($item['delivery_estimate'] ?? ''), $m)) {
        $eta = $m[1];
    }
    $denoms = array_values(array_map('intval', (array) ($item['denominations'] ?? [])));
    $softwareCatalogue[$itemSlug] = [
        'brand'    => (string) ($item['brand'] ?? 'NESVRA'),
        'name'     => (string) ($item['name'] ?? $itemSlug),
        'category' => (string) ($item['sub'] ?? 'Digital products'),
        'region'   => (string) ($item['region'] ?? 'Global'),
        'logo'     => (string) ($item['logo'] ?? ''),
        'colors'   => (is_array($item['colors'] ?? null) && count($item['colors']) >= 2) ? $item['colors'] : ['#0F9D75', '#0B2A22'],
        'denoms'   => !empty($denoms) ? $denoms : [19],
        'discount' => (int) ($item['discount'] ?? 0),
        'eta'      => $eta,
        'term'     => (string) $meta['term'],
        'devices'  => (string) $meta['devices'],
        'redeem'   => (string) $meta['redeem'],
    ];
}

// Legacy non-canonical software items preserved for existing catalogue links
$legacySoftwareItems = [
    'cloudkeep-storage' => [
        'brand' => 'CloudKeep', 'name' => 'CloudKeep Storage 2 TB, 1 year', 'category' => 'Cloud services', 'region' => 'Global',
        'logo' => '', 'colors' => ['#0284C7', '#4338CA'],
        'denoms' => [99], 'discount' => 5, 'eta' => '5 minutes',
        'term' => '12 months prepaid', 'devices' => 'Unlimited devices',
        'redeem' => 'Sign in to CloudKeep, navigate to Storage Plan, enter your licence key and your 2 TB quota activates immediately.',
    ],
    'guardwise-antivirus' => [
        'brand' => 'GuardWise', 'name' => 'GuardWise Antivirus, 3 devices', 'category' => 'Software licences', 'region' => 'Global',
        'logo' => '', 'colors' => ['#0F9D75', '#0B2A22'],
        'denoms' => [29], 'discount' => 0, 'eta' => '5 minutes',
        'term' => '12 months prepaid', 'devices' => '3 devices',
        'redeem' => 'Install GuardWise on your phone or computer, sign in and paste the licence key to protect up to 3 devices.',
    ],
    'learnloop-academy' => [
        'brand' => 'LearnLoop', 'name' => 'LearnLoop Academy, 6 months', 'category' => 'Education', 'region' => 'Global',
        'logo' => '', 'colors' => ['#D97706', '#6D28D9'],
        'denoms' => [59], 'discount' => 0, 'eta' => '5 minutes',
        'term' => '6 months prepaid', 'devices' => 'Web & mobile apps',
        'redeem' => 'Create or sign in to your LearnLoop account, visit Redeem Access Code and paste the code from your receipt.',
    ],
    'photocraft-studio' => [
        'brand' => 'PhotoCraft', 'name' => 'PhotoCraft Studio Licence', 'category' => 'Design tools', 'region' => 'Global',
        'logo' => '', 'colors' => ['#7C3AED', '#EA580C'],
        'denoms' => [49], 'discount' => 0, 'eta' => '15 minutes',
        'term' => 'Single-user licence', 'devices' => 'macOS, Windows',
        'redeem' => 'Download PhotoCraft Studio, open Help, click Activate Licence and paste the serial key sent by email.',
    ],
    'codenest-ide-licence' => [
        'brand' => 'CodeNest', 'name' => 'CodeNest IDE Licence', 'category' => 'Software licences', 'region' => 'Global',
        'logo' => '', 'colors' => ['#0F172A', '#0F9D75'],
        'denoms' => [89], 'discount' => 0, 'eta' => '15 minutes',
        'term' => '12 months prepaid', 'devices' => 'Windows, macOS, Linux',
        'redeem' => 'Open CodeNest IDE, select Register Licence and enter your activation key or link from your NESVRA account.',
    ],
    'keyhub-activation-code' => [
        'brand' => 'KeyHub', 'name' => 'KeyHub Activation Code', 'category' => 'Activation codes', 'region' => 'Global',
        'logo' => '', 'colors' => ['#0D9488', '#0284C7'],
        'denoms' => [15, 30], 'discount' => 0, 'eta' => '15 minutes',
        'term' => 'Prepaid code', 'devices' => 'All supported devices',
        'redeem' => 'Open your KeyHub portal, choose Enter Activation Code and apply your digital key to unlock access.',
    ],
    'fontory-type-pack' => [
        'brand' => 'Fontory', 'name' => 'Fontory Type Pack', 'category' => 'Downloads', 'region' => 'Global',
        'logo' => '', 'colors' => ['#1E293B', '#BE185D'],
        'denoms' => [19], 'discount' => 0, 'eta' => '15 minutes',
        'term' => 'Desktop & web licence', 'devices' => 'macOS, Windows',
        'redeem' => 'Click the secure download link in your NESVRA receipt to download the typeface files and licence PDF.',
    ],
];
$softwareCatalogue += $legacySoftwareItems;

$softwareAliases = [
    'streamwave-premium'   => 'spotify-premium',
    'secureshield-vpn'     => 'nordvpn-1-year',
    'docflow-office-suite' => 'notion-plus-1-year',
    'canvasly-pro'         => 'figma-pro-1-year',
];

$rawSlug = (string) ($_GET['slug'] ?? 'nordvpn-1-year');
$slug = $softwareAliases[$rawSlug] ?? $rawSlug;
$defaultSlug = isset($softwareCatalogue['nordvpn-1-year'])
    ? 'nordvpn-1-year'
    : (string) (array_key_first($softwareCatalogue) ?? 'nordvpn-1-year');
$product = $softwareCatalogue[$slug] ?? $softwareCatalogue[$defaultSlug];
$c1 = htmlspecialchars($product['colors'][0], ENT_QUOTES, 'UTF-8');
$c2 = htmlspecialchars($product['colors'][1], ENT_QUOTES, 'UTF-8');
$defaultVal = (float) $product['denoms'][0];
$disc = (int) $product['discount'];
$unitPay = $defaultVal * (1 - $disc / 100);

// Deterministic contour rings & barcode art (matches app/partials/software-card.php)
$seed = crc32($slug);
$rnd = static function () use (&$seed): float {
    $seed = ($seed * 1664525 + 1013904223) % 4294967296;
    return $seed / 4294967296;
};
$p1 = $rnd() * 6.2832;
$p2 = $rnd() * 6.2832;
$p3 = $rnd() * 6.2832;
$rings = [];
for ($k = 0; $k < 11; $k++) {
    $base = 12 + $k * 13;
    $d = '';
    for ($j = 0; $j < 56; $j++) {
        $th = $j / 56 * 6.2832;
        $wob = 0.11 * sin(2 * $th + $p1) + 0.07 * sin(3 * $th + $p2) + 0.045 * sin(5 * $th + $p3);
        $r = $base * (1 + $wob * (1 + $k * 0.06));
        $x = 240 + $r * cos($th) * 1.18;
        $y = 115 + $r * sin($th) * 0.9;
        $d .= ($j === 0 ? 'M' : 'L') . number_format($x, 1, '.', '') . ' ' . number_format($y, 1, '.', '');
    }
    $rings[] = $d . 'Z';
}
$bars = '';
$bx = 0;
$on = true;
while ($bx < 100) {
    $wd = [1, 1, 2, 3][(int) ($rnd() * 4)];
    if ($bx + $wd > 100) {
        $wd = 100 - $bx;
    }
    if ($on) {
        $bars .= 'M' . $bx . ' 0h' . $wd . 'v30h-' . $wd . 'z';
    }
    $bx += $wd;
    $on = !$on;
}

$pageTitle = $product['name'] . ' | NESVRA Global';
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app" data-gc-detail data-discount="<?= $disc ?>" data-name="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">

        <!-- Fresh Mint Blended Hero Header -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-14 font-body text-[#0B2A22] sm:pt-32 lg:pt-36"
            style="background: linear-gradient(180deg, #BBE8D4 0%, #CDEFE0 48%, #EBF8F2 82%, #FFFFFF 100%);"
        >
            <!-- Signature Software 4-Shape Geometric SVG Artwork -->
            <div class="pointer-events-none absolute -top-8 -right-10 sm:top-0 sm:right-4 lg:right-12" aria-hidden="true">
                <div class="absolute inset-6 rounded-full bg-[#0F9D75]/18 blur-3xl"></div>
                <svg viewBox="0 0 200 200" class="relative h-44 w-44 rotate-6 opacity-85 sm:h-56 sm:w-56">
                    <rect x="34" y="34" width="62" height="62" rx="12" fill="#0F9D75"/>
                    <circle cx="135" cy="65" r="31" fill="#FF8A00"/>
                    <circle cx="65" cy="135" r="31" fill="#0B2A22"/>
                    <rect x="104" y="104" width="62" height="62" rx="12" fill="#0F9D75" opacity="0.55"/>
                </svg>
            </div>
            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-[#0B2A22]/65">
                    <a href="index.php" class="transition hover:text-[#0B2A22]">Home</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <a href="software.php" class="transition hover:text-[#0B2A22]">Software</a>
                    <i class="ri-arrow-right-s-line text-sm"></i>
                    <span class="text-[#0F9D75]"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                </nav>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 text-[11px] font-bold text-[#0B2A22] shadow-2xs">
                            <?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?> &bull; <?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($disc > 0): ?>
                                <span class="ml-1 rounded-full bg-[#0F9D75] px-2 py-0.5 text-[10px] text-white">-<?= $disc ?>%</span>
                            <?php endif; ?>
                        </span>
                        <h1 class="mt-3 font-heading text-3xl font-semibold tracking-[-0.03em] text-[#0B2A22] sm:text-4xl">
                            <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                    </div>
                    <a href="software.php" class="inline-flex items-center gap-1.5 rounded-full border border-[#0B2A22]/15 bg-white/90 px-4 py-2 text-xs font-semibold text-[#0B2A22] transition hover:bg-white">
                        <i class="ri-arrow-left-line"></i>
                        <span>All software</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Main Split: Licence Visual & Specs (Left) | Plan Picker & Checkout (Right) -->
        <section class="relative z-10 w-full bg-white pt-4 pb-20 font-body sm:pb-28">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12">

                    <!-- LEFT (6 cols): True-Proportion Software Ticket + Flat Hairline Specs -->
                    <div class="order-2 space-y-8 lg:order-1 lg:col-span-6" data-aos="fade-up">
                        <!-- Signature Licence Ticket Preview (Retains original card proportions, scaled cleanly) -->
                        <article
                            class="sw-ticket group relative mx-auto w-full max-w-[340px]"
                            style="--c1: <?= $c1 ?>; --c2: <?= $c2 ?>;"
                        >
                            <!-- Bold brand colour block with generated contour art -->
                            <div
                                class="sw-block relative flex h-44 flex-col justify-between px-5 py-5"
                                style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);"
                            >
                                <svg class="sw-contour" viewBox="0 0 320 180" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
                                    <?php foreach ($rings as $k => $ringPath): ?>
                                        <path class="<?= $k % 2 === 0 ? 'sw-ring-a' : 'sw-ring-b' ?>" d="<?= $ringPath ?>" />
                                    <?php endforeach; ?>
                                </svg>

                                <div class="relative z-[1] flex items-start justify-between gap-3">
                                    <?php if (!empty($product['logo'])): ?>
                                        <img
                                            src="<?= htmlspecialchars($product['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?> logo"
                                            class="h-12 max-w-[170px] object-contain object-left brightness-0 invert drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)]"
                                        >
                                    <?php else: ?>
                                        <span class="font-heading text-3xl font-semibold tracking-tight text-white drop-shadow-[0_4px_12px_rgba(0,0,0,0.22)]">
                                            <?= htmlspecialchars($product['brand'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>

                                    <div class="flex items-center gap-2">
                                        <?php if ($disc > 0): ?>
                                            <span class="inline-flex items-center rounded-full bg-[#fffefb] px-2.5 py-1 text-[11px] font-bold tracking-wide text-dark shadow-sm">
                                                -<?= $disc ?>%
                                            </span>
                                        <?php endif; ?>
                                        <span class="rounded-full bg-white/25 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-sm">
                                            <?= htmlspecialchars($product['term'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="relative z-[1]">
                                    <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-white/75"><?= htmlspecialchars($product['category'], ENT_QUOTES, 'UTF-8') ?></p>
                                    <p class="mt-1 font-heading text-xl font-semibold tracking-[-0.02em] text-white sm:text-2xl"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                            </div>

                            <!-- Ticket stub with dashed tear line, live value & barcode scan line -->
                            <div class="relative flex items-center justify-between gap-4 px-6 pt-5 pb-6 sm:px-7">
                                <span class="pointer-events-none absolute left-[22px] right-[22px] top-0 border-t-[1.5px] border-dashed border-slate-300" aria-hidden="true"></span>
                                <div>
                                    <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-soft">Licence value</span>
                                    <span data-gcd-card-val class="font-heading text-3xl font-semibold leading-none tracking-[-0.02em] text-dark sm:text-4xl">$<?= number_format($defaultVal, 0) ?></span>
                                    <p class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.06em] text-dark">
                                        <i class="ri-global-line text-xs"></i>
                                        <?= htmlspecialchars($product['region'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>

                                <div class="relative h-10 w-[132px] shrink-0 text-dark" aria-hidden="true">
                                    <svg viewBox="0 0 100 30" preserveAspectRatio="none" class="h-full w-full" fill="currentColor">
                                        <path d="<?= $bars ?>" />
                                    </svg>
                                    <span class="sw-scan"></span>
                                </div>
                            </div>
                        </article>

                        <div class="grid grid-cols-3 gap-4 border-y border-[#EAECEF] py-5 text-center">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Delivery</p>
                                <p class="mt-1 text-sm font-bold text-[#111827]"><?= htmlspecialchars($product['eta'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div class="border-x border-[#EAECEF] px-2">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Devices</p>
                                <p class="mt-1 text-sm font-bold text-[#111827]"><?= htmlspecialchars($product['devices'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Term</p>
                                <p class="mt-1 text-sm font-bold text-emerald-700">No auto-renew</p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <h2 class="font-heading text-lg font-semibold text-[#111827]">How to activate</h2>
                            <p class="text-[15px] leading-7 text-[#4B5563]"><?= $product['redeem'] ?></p>
                        </div>
                    </div>

                    <!-- RIGHT (6 cols): Flat Hairline Checkout Rail -->
                    <div class="order-1 border-b border-[#EAECEF] pb-8 lg:order-2 lg:col-span-6 lg:border-b-0 lg:border-l lg:pb-0 lg:pl-10" data-aos="fade-up" data-aos-delay="100">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-dark">Select plan value (USD)</h2>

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
                                    <label for="gcd-qty" class="block text-xs font-bold uppercase tracking-wider text-soft">Seats / Qty</label>
                                    <select id="gcd-qty" data-gcd-qty class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#1D1B2E] focus:bg-white focus:outline-none">
                                        <?php for ($q = 1; $q <= 10; $q++): ?><option value="<?= $q ?>"><?= $q ?></option><?php endfor; ?>
                                    </select>
                                </div>
                                <div>
                                    <label for="gcd-send-to" class="block text-xs font-bold uppercase tracking-wider text-soft">Deliver to</label>
                                    <select id="gcd-send-to" data-gcd-send-to class="mt-1.5 w-full rounded-2xl border border-slate-200 bg-[#F9F9FA] px-3.5 py-2.5 text-sm font-semibold text-dark focus:border-[#1D1B2E] focus:bg-white focus:outline-none">
                                        <option value="self">My account &amp; email</option>
                                        <option value="gift">Someone else as a gift</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Recipient Fields (Shown only when sending to someone else) -->
                            <div data-gcd-gift-fields class="mt-4 hidden space-y-3 rounded-2xl bg-[#F9F9FA] p-4">
                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <input type="text" placeholder="Recipient name" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none">
                                    <input type="email" placeholder="Recipient email" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none">
                                </div>
                                <textarea rows="2" maxlength="240" placeholder="Activation note (optional)" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-dark focus:border-[#1D1B2E] focus:outline-none"></textarea>
                            </div>

                            <!-- Upfront Total -->
                            <div class="mt-6 flex items-end justify-between rounded-2xl bg-[#F9F9FA] p-4">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-soft">Total you pay</p>
                                    <p class="text-[11px] font-semibold text-emerald-700">Prepaid, no recurring charges</p>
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
