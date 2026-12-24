<?php

declare(strict_types=1);
$pageTitle = 'Gaming Region Guide | NESVRA Global';

$regionSteps = [
    ['num' => '01', 'title' => 'Check your store account country', 'desc' => 'Sign in to Steam, PlayStation, Epic Games or Roblox and check the country listed under account billing or store region.'],
    ['num' => '02', 'title' => 'Match the label on the ticket',   'desc' => 'Every NESVRA gaming card displays either Global or specific country codes (for example US, GB, DE +4).'],
    ['num' => '03', 'title' => 'Never rely on a VPN to bypass',     'desc' => 'Most publishers block cross-region redemptions even with a VPN and may restrict accounts that mismatch billing regions.'],
    ['num' => '04', 'title' => 'Double-check before revealing',     'desc' => 'Codes remain masked in your account after purchase. Once revealed, digital keys cannot usually be exchanged.'],
];

$platformRules = [
    ['platform' => 'Steam Wallet',       'lock' => 'Currency / Country locked', 'tip' => 'Global USD wallet codes convert only when your Steam store supports USD. Check your wallet currency first.'],
    ['platform' => 'PlayStation Store',  'lock' => 'Strictly country locked',   'tip' => 'A US voucher only redeems on a US PSN account, UK on UK, and so on. Match the flag on the card exactly.'],
    ['platform' => 'Epic Games',         'lock' => 'Regional store locked',     'tip' => 'Check your country in Epic Account Settings before buying store cards or add-on vouchers.'],
    ['platform' => 'Roblox',             'lock' => 'Mostly global',             'tip' => 'Roblox digital PINs generally convert to your account currency automatically when redeemed at roblox.com/redeem.'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Electric Violet Left-Aligned Split Hero (Matches Gaming #7A5CFA) -->
        <section
            class="relative w-full overflow-hidden pt-28 pb-16 font-body text-white sm:pt-32 sm:pb-20 lg:pt-36 lg:pb-24"
            style="background: linear-gradient(180deg, #5F40EA 0%, #7A5CFA 44%, #A993FC 70%, #DDD3FE 86%, #FFFFFF 100%);"
        >
            <div class="pointer-events-none absolute -top-24 left-1/3 h-[360px] w-[560px] -translate-x-1/2 rounded-full bg-white/15 blur-[130px]" aria-hidden="true"></div>

            <!-- Cloud Horizon Fade -->
            <div
                class="pointer-events-none absolute inset-x-0 bottom-0 h-52 sm:h-60"
                style="-webkit-mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%); mask-image: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.45) 38%, #000000 72%, #000000 100%);"
                aria-hidden="true"
            >
                <img src="assets/images/hero-clouds.png" alt="" class="h-full w-full object-cover object-bottom opacity-60 mix-blend-screen saturate-0">
                <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.52) 56%, rgba(255,255,255,0.92) 84%, #ffffff 100%);"></div>
            </div>

            <div class="relative z-10 mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="text-left lg:col-span-7" data-aos="fade-up">
                        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/75">
                            <a href="index.php" class="transition hover:text-white">Home</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="gaming.php" class="transition hover:text-white">Gaming</a>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <span class="text-[#C8F03C]">Region guide</span>
                        </nav>

                        <h1 class="mt-5 max-w-2xl font-heading text-4xl font-semibold leading-[1.03] tracking-[-0.035em] text-white sm:text-5xl lg:text-[58px]">
                            Pick the right region before you buy
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                            Console and store codes are often locked to your account country. Check this quick guide so every key redeems on the first try.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-6">
                            <a href="gaming.php" class="group btn-primary">
                                <span>Browse gaming codes</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                            <a href="#platform-rules" class="btn-secondary-light">
                                <span>Platform rules</span>
                            </a>
                        </div>
                    </div>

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

        <!-- Clean Open Editorial Content (Zero Section Borders, Zero Card Soup) -->
        <section class="relative z-10 w-full bg-white py-14 font-body sm:py-20">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#7A5CFA]">Before checkout</p>
                    <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827]">Four quick checks</h2>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-x-12 gap-y-8 md:grid-cols-2">
                    <?php foreach ($regionSteps as $idx => $s): ?>
                        <div class="flex items-start gap-4" data-aos="fade-up" data-aos-delay="<?= $idx * 60 ?>">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#7A5CFA]/12 font-heading text-xs font-semibold text-[#7A5CFA]">
                                <?= htmlspecialchars($s['num'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <div>
                                <h3 class="font-heading text-lg font-semibold text-[#111827]"><?= htmlspecialchars($s['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="mt-1.5 text-[15px] leading-7 text-[#4B5563]"><?= htmlspecialchars($s['desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Platform Rules on Subtle Tinted Band (No Borders Between Sections) -->
        <section id="platform-rules" class="relative z-10 w-full bg-[#F9F9FB] py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1200px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#7A5CFA]">Platform reference</p>
                    <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827]">How major stores handle regions</h2>
                </div>

                <div class="mt-10 overflow-x-auto" data-aos="fade-up" data-aos-delay="80">
                    <table class="w-full border-collapse text-left text-[14.5px]">
                        <thead>
                            <tr class="border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 pr-6">Platform</th>
                                <th class="py-3 pr-6">Region rule</th>
                                <th class="py-3">What to check</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/60 text-[#374151]">
                            <?php foreach ($platformRules as $pr): ?>
                                <tr>
                                    <td class="py-4 pr-6 font-heading font-semibold text-[#111827] whitespace-nowrap"><?= htmlspecialchars($pr['platform'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="py-4 pr-6 whitespace-nowrap">
                                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#7A5CFA]"><?= htmlspecialchars($pr['lock'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                    <td class="py-4 leading-relaxed text-[#4B5563]"><?= htmlspecialchars($pr['tip'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-12 flex flex-wrap items-center gap-6" data-aos="fade-up">
                    <a href="gaming.php" class="group btn-primary">
                        <span>Shop gaming credits</span>
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                    <a href="gift-cards.php?cat=gaming" class="btn-secondary">
                        <span>Gaming gift cards</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
