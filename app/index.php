<?php

declare(strict_types=1);
$pageTitle = 'NESVRA Design Workspace';
require __DIR__ . '/partials/head.php';
?>

<body>
    <?php require __DIR__ . '/partials/navbar.php'; ?>
    <main id="app">


        <?php
        // 3D Glossy Squircle Brand & Network Tiles for Hero Cloud-Landing Marquee
        $heroBrandTiles = [
            ['name' => 'Apple',       'svg' => 'assets/images/brands/apple.svg',       'top' => '#44444B', 'mid' => '#1D1D20', 'bot' => '#0A0A0C', 'glow' => 'rgba(15,15,20,0.28)'],
            ['name' => 'Netflix',     'svg' => 'assets/images/brands/netflix.svg',     'top' => '#FF4752', 'mid' => '#E50914', 'bot' => '#99040C', 'glow' => 'rgba(229,9,20,0.34)'],
            ['name' => 'Amazon',      'ri'  => 'ri-amazon-fill',                       'top' => '#FFB443', 'mid' => '#FF9900', 'bot' => '#CC7000', 'glow' => 'rgba(255,153,0,0.34)'],
            ['name' => 'PlayStation', 'svg' => 'assets/images/brands/playstation.svg', 'top' => '#2E7BFF', 'mid' => '#00439C', 'bot' => '#00255E', 'glow' => 'rgba(0,67,156,0.34)'],
            ['name' => 'Spotify',     'svg' => 'assets/images/brands/spotify.svg',     'top' => '#43E87E', 'mid' => '#1DB954', 'bot' => '#0F7D36', 'glow' => 'rgba(29,185,84,0.34)'],
            ['name' => 'Steam',       'svg' => 'assets/images/brands/steam.svg',       'top' => '#36628E', 'mid' => '#1B2838', 'bot' => '#0D151F', 'glow' => 'rgba(27,40,56,0.32)'],
            ['name' => 'MTN',         'txt' => 'MTN',                                  'top' => '#FFD43B', 'mid' => '#FFBC00', 'bot' => '#D49200', 'glow' => 'rgba(255,188,0,0.34)'],
            ['name' => 'Roblox',      'svg' => 'assets/images/brands/roblox.svg',      'top' => '#5472FF', 'mid' => '#2641D9', 'bot' => '#14248A', 'glow' => 'rgba(38,65,217,0.34)'],
            ['name' => 'Vodafone',    'svg' => 'assets/images/networks/vodafone.svg',  'top' => '#FF4545', 'mid' => '#E60000', 'bot' => '#9E0000', 'glow' => 'rgba(230,0,0,0.32)'],
            ['name' => 'NordVPN',     'svg' => 'assets/images/brands/nordvpn.svg',     'top' => '#75A6FF', 'mid' => '#3E7BFF', 'bot' => '#1B4FD1', 'glow' => 'rgba(62,123,255,0.34)'],
            ['name' => 'Orange',      'svg' => 'assets/images/networks/orange.svg',    'top' => '#FFA33B', 'mid' => '#FF7900', 'bot' => '#C95700', 'glow' => 'rgba(255,121,0,0.34)'],
            ['name' => 'Epic Games',  'svg' => 'assets/images/brands/epicgames.svg',   'top' => '#4A4E5A', 'mid' => '#282B33', 'bot' => '#14161B', 'glow' => 'rgba(25,28,35,0.30)'],
            ['name' => 'T-Mobile',    'svg' => 'assets/images/networks/tmobile.svg',   'top' => '#FF47A3', 'mid' => '#E20074', 'bot' => '#99004E', 'glow' => 'rgba(226,0,116,0.32)'],
            ['name' => 'Figma',       'svg' => 'assets/images/brands/figma.svg',       'top' => '#9B6BFF', 'mid' => '#6E3AFF', 'bot' => '#451CB8', 'glow' => 'rgba(110,58,255,0.32)'],
            ['name' => 'Airtel',      'svg' => 'assets/images/networks/airtel.svg',    'top' => '#FF4D4D', 'mid' => '#E40000', 'bot' => '#990000', 'glow' => 'rgba(228,0,0,0.32)'],
            ['name' => 'Notion',      'svg' => 'assets/images/brands/notion.svg',      'top' => '#464442', 'mid' => '#252423', 'bot' => '#111010', 'glow' => 'rgba(25,24,23,0.28)'],
            ['name' => 'O2',          'svg' => 'assets/images/networks/o2.svg',        'top' => '#3362FF', 'mid' => '#0019A5', 'bot' => '#000D63', 'glow' => 'rgba(0,25,165,0.34)'],
        ];
        ?>

        <!-- Hero Section (Payno Sky-Cloud Stage + Hand-Held NESVRA App + Floating Cards + 3D Brand Marquee) -->
        <section id="hero" class="relative w-full overflow-hidden bg-white font-body text-dark">

            <!-- Sky & Cloud Stage (Melts Seamlessly Into Pure White Above the 3D Brand Marquee) -->
            <div class="relative w-full overflow-hidden pt-28 sm:pt-32 lg:pt-36">
                <!-- Full-Bleed Soft Sky & Fluffy Clouds Backdrop -->
                <img
                    src="assets/images/hero-clouds.png"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center select-none">

                <!-- Payno Bottom Cloud-to-White Mist Fade (Softly Envelops Lower Wrist Into White Ground) -->
                <div
                    class="pointer-events-none absolute inset-x-0 bottom-0 z-20 h-[220px] sm:h-[280px]"
                    style="background: linear-gradient(180deg, rgba(236, 245, 251, 0) 0%, rgba(212, 239, 253, 0.74) 58%, #ffffff 100%);"
                    aria-hidden="true"></div>

                <!-- Hero Foreground Container -->
                <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-12">

                    <!-- Top Split Header Row (Payno Layout: Display Headline Left | Copy & CTAs Right) -->
                    <div class="flex flex-col items-start justify-between gap-7 lg:flex-row lg:items-center lg:gap-12">
                        <!-- Left Headline (~58%) -->
                        <div class="max-w-[680px] lg:flex-[1.35]" data-aos="fade-up">
                            <h1 class="font-heading text-[2.35rem] font-semibold leading-[1.06] tracking-[-0.035em] text-[#121111] sm:text-5xl lg:text-[58px]">
                                eSIMs, airtime, gift cards and more, for anyone, anywhere.
                            </h1>
                        </div>

                        <!-- Right Copy & Dual Actions (~42%) -->
                        <div class="max-w-[440px] lg:flex-1" data-aos="fade-up" data-aos-delay="90">
                            <p class="text-[15px] leading-relaxed text-[#17254C]/75 sm:text-base">
                                One global account for travel data, top-ups for family abroad, digital gift cards, gaming credits, software and bills, delivered in minutes.
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-6">
                                <a href="#marketplace" class="group btn-primary">
                                    <span>Start shopping</span>
                                    <i class="ri-arrow-right-s-line"></i>
                                </a>

                                <a href="esim.php" class="btn-secondary">
                                    <span>Get a travel eSIM</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Center Stage: Hand Holding iPhone + Live NESVRA Screen + 3 Floating Glass Cards -->
                    <div class="relative mx-auto mt-10 flex w-full max-w-[1060px] justify-center sm:mt-12">

                        <!-- =====================================================
                             FLOATING CARD 1 (Top-Left): Travel eSIM Coverage
                             ===================================================== -->
                        <div class="hero-bob-1 absolute top-10 left-0 z-30 hidden md:block lg:top-16 lg:left-4">
                            <!-- Payno Frosted Ghost Backing -->
                            <div class="hero-float-ghost pointer-events-none absolute top-6 left-4 h-[118px] w-[242px] rounded-[21px]"></div>

                            <!-- Crisp White Card -->
                            <div class="relative w-[272px] rounded-[21px] bg-white p-4 shadow-[0_14px_36px_rgba(39,56,105,0.10)]">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="font-medium text-[#131F40]/70">Travel eSIM</span>
                                    <span class="inline-flex items-center gap-1 text-[#131F40]/50">
                                        <span>120+ countries</span>
                                        <i class="ri-earth-line text-xs text-electric"></i>
                                    </span>
                                </div>

                                <div class="mt-3 flex items-end justify-between gap-3">
                                    <div>
                                        <p class="font-heading text-2xl font-semibold tracking-tight text-[#131F40]">10 GB</p>
                                        <p class="mt-1 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-600">
                                            <i class="ri-flashlight-fill text-xs text-brand-orange"></i>
                                            <span>QR ready in 12s</span>
                                        </p>
                                    </div>

                                    <!-- Mini 7-Pill Activity Bars (Payno Signature Accent) -->
                                    <div class="flex items-end gap-1.5" aria-hidden="true">
                                        <?php
                                        $esimMiniBars = [
                                            ['l' => 'U', 'h' => 24, 'on' => false],
                                            ['l' => 'K', 'h' => 32, 'on' => false],
                                            ['l' => 'E', 'h' => 52, 'on' => true],
                                            ['l' => 'A', 'h' => 28, 'on' => false],
                                            ['l' => 'J', 'h' => 36, 'on' => false],
                                            ['l' => 'N', 'h' => 22, 'on' => false],
                                            ['l' => 'G', 'h' => 30, 'on' => false],
                                        ];
                                        foreach ($esimMiniBars as $mb):
                                        ?>
                                            <div class="flex flex-col items-center gap-1">
                                                <span
                                                    class="w-3 rounded-full <?= $mb['on'] ? 'bg-[#243465]' : 'bg-[#EEF2F7]' ?>"
                                                    style="height: <?= $mb['h'] ?>px;"></span>
                                                <span class="text-[8px] font-semibold <?= $mb['on'] ? 'text-[#243465]' : 'text-slate-400' ?>"><?= $mb['l'] ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- =====================================================
                             FLOATING CARD 2 (Bottom-Left): Instant Airtime Top-up
                             ===================================================== -->
                        <div class="hero-bob-2 absolute bottom-24 left-4 z-30 hidden md:block lg:bottom-28 lg:left-16">
                            <div class="hero-float-ghost pointer-events-none absolute top-4 left-3 h-[76px] w-[224px] rounded-[20px]"></div>

                            <div class="relative flex w-[248px] items-center justify-between gap-3 rounded-[20px] bg-white px-4 py-3.5 shadow-[0_14px_36px_rgba(39,56,105,0.10)]">
                                <div>
                                    <p class="text-[11px] font-medium text-[#131F40]/65">International Airtime</p>
                                    <div class="mt-1 flex items-baseline gap-1.5">
                                        <span class="font-heading text-xl font-semibold tracking-tight text-[#131F40]">Under 10s</span>
                                    </div>
                                    <p class="mt-0.5 text-[10px] font-medium text-emerald-600">Network auto-verified</p>
                                </div>

                                <!-- Overlapping Country Flag Stack -->
                                <div class="flex -space-x-2" aria-hidden="true">
                                    <img src="../assets/img/flags/gh.svg" alt="" class="h-7 w-7 rounded-full object-cover ring-2 ring-white">
                                    <img src="../assets/img/flags/ng.svg" alt="" class="h-7 w-7 rounded-full object-cover ring-2 ring-white">
                                    <img src="../assets/img/flags/gb.svg" alt="" class="h-7 w-7 rounded-full object-cover ring-2 ring-white">
                                </div>
                            </div>
                        </div>

                        <!-- =====================================================
                             FLOATING CARD 3 (Bottom-Right): Upfront Price & Region Check
                             ===================================================== -->
                        <div class="hero-bob-3 absolute right-0 bottom-20 z-30 hidden md:block lg:right-4 lg:bottom-24">
                            <div class="hero-float-ghost pointer-events-none absolute top-6 left-4 h-[142px] w-[262px] rounded-[22px]"></div>

                            <div class="relative w-[290px] rounded-[22px] bg-white p-4.5 shadow-[0_16px_40px_rgba(39,56,105,0.11)]">
                                <div class="flex items-center justify-between">
                                    <div class="inline-flex items-center gap-2 text-xs font-medium text-[#131F40]/70">
                                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-[#F3F6FB] text-[#243465]">
                                            <i class="ri-shield-check-line text-xs"></i>
                                        </span>
                                        <span>Upfront Checkout</span>
                                    </div>

                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#243465] text-white">
                                        <i class="ri-arrow-right-up-line text-xs"></i>
                                    </span>
                                </div>

                                <div class="mt-3 flex items-baseline gap-2">
                                    <span class="font-heading text-[28px] font-semibold leading-none tracking-tight text-[#131F40]">$0.00</span>
                                    <span class="text-xs font-medium text-emerald-600">hidden markup</span>
                                </div>

                                <div class="mt-3.5 flex items-center justify-between text-[11px]">
                                    <span class="text-[#131F40]/60">Region &amp; fee checked</span>
                                    <span class="font-semibold text-[#131F40]">100% upfront</span>
                                </div>

                                <!-- Payno Signature Diagonal-Hatched Progress Bar -->
                                <div class="mt-2 flex h-3.5 w-full items-center rounded-full bg-[#EEF2F7] p-0.5">
                                    <div class="hero-stripe-bar h-full w-[86%] rounded-full"></div>
                                    <span class="-ml-3 rounded-full bg-white px-1.5 py-0.5 text-[8px] font-bold text-[#243465] shadow-2xs">OK</span>
                                </div>
                            </div>
                        </div>

                        <!-- =====================================================
                             CENTER HAND HOLDING IPHONE + PIXEL-LOCKED NESVRA SCREEN
                             ===================================================== -->
                        <div class="hero-hand-stage select-none" aria-label="NESVRA mobile marketplace preview">
                            <div class="hero-hand-inner">
                                <!-- Real Hand + iPhone Hardware Frame (Exact Payno 1401x1051 Crop) -->
                                <div class="pointer-events-none absolute -top-[107px] -left-[418px] h-[1051px] w-[1401px] overflow-hidden">
                                    <img
                                        src="assets/images/hero-hand.png"
                                        alt="Hand holding phone running NESVRA"
                                        class="block h-full w-full max-w-none object-cover object-center">
                                </div>

                                <!-- Pixel-Exact Custom NESVRA iPhone Screen Overlay (304x660 at top:21px left:131px) -->
                                <div class=" absolute top-[21px] left-[131px] flex h-[660px] w-[304px] flex-col justify-between overflow-hidden rounded-[42px] bg-[#F4F7FB] px-4 pt-3 pb-4 text-[#131F40]">

                                    <!-- Top iOS Status Bar + Dynamic Island -->
                                    <div>
                                        <div class="relative flex items-center justify-between px-2 pt-0.5 text-[11px] font-semibold text-[#131F40]">
                                            <span>9:41</span>
                                            <!-- Dynamic Island -->
                                            <span class="h-[25px] w-[92px] rounded-full bg-black"></span>
                                            <div class="flex items-center gap-1 text-[11px]">
                                                <i class="ri-bar-chart-fill text-[10px]"></i>
                                                <i class="ri-wifi-line text-[11px]"></i>
                                                <i class="ri-battery-fill text-xs"></i>
                                            </div>
                                        </div>

                                        <!-- App Greeting Header -->
                                        <div class="mt-3.5 flex items-center justify-between">
                                            <div class="flex items-center gap-2.5">
                                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#243465] font-heading text-xs font-semibold text-white shadow-xs">
                                                    NV
                                                </span>
                                                <div class="leading-tight">
                                                    <span class="block text-[10px] text-slate-400">NESVRA Global</span>
                                                    <span class="block text-[13px] font-bold text-[#131F40]">Adaora Mensah</span>
                                                </div>
                                            </div>

                                            <span class="relative flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#131F40] shadow-2xs">
                                                <i class="ri-notification-3-line text-sm"></i>
                                                <span class="absolute top-1.5 right-2 h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                                            </span>
                                        </div>

                                        <!-- Wallet & Multi-Currency Card -->
                                        <div class="mt-3.5 rounded-[22px] bg-white p-4 shadow-[0_8px_24px_rgba(23,37,76,0.05)]">
                                            <div class="flex items-center justify-between">
                                                <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-slate-400">
                                                    <i class="ri-wallet-3-line text-xs text-brand-orange"></i>
                                                    <span>NESVRA Balance · USD</span>
                                                </span>
                                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#243465] text-white">
                                                    <i class="ri-arrow-right-up-line text-xs"></i>
                                                </span>
                                            </div>

                                            <p class="mt-3 font-heading text-[28px] font-semibold leading-none tracking-tight text-[#131F40]">
                                                $248.50
                                            </p>

                                            <div class="mt-2.5 inline-flex items-center gap-1 rounded-full bg-[#F3F6FB] px-2.5 py-1 text-[9px] font-semibold text-[#243465]">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                <span>22 markets · Instant digital delivery</span>
                                            </div>
                                        </div>

                                        <!-- 4 Circular Quick Actions -->
                                        <div class="mt-4">
                                            <p class="text-xs font-bold text-[#131F40]">Quick Actions</p>
                                            <div class="mt-2.5 grid grid-cols-4 gap-2 text-center">
                                                <?php
                                                $phoneQuick = [
                                                    ['icon' => 'ri-sim-card-2-line', 'lbl' => 'eSIM'],
                                                    ['icon' => 'ri-smartphone-line', 'lbl' => 'Airtime'],
                                                    ['icon' => 'ri-gift-line',       'lbl' => 'Gifts'],
                                                    ['icon' => 'ri-bill-line',       'lbl' => 'Bills'],
                                                ];
                                                foreach ($phoneQuick as $pq):
                                                ?>
                                                    <div class="flex flex-col items-center gap-1">
                                                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-[#243465] shadow-[0_4px_12px_rgba(15,23,42,0.05)]">
                                                            <i class="<?= $pq['icon'] ?> text-base"></i>
                                                        </span>
                                                        <span class="text-[10px] font-medium text-[#131F40]/80"><?= $pq['lbl'] ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Recent Orders List -->
                                        <div class="mt-4">
                                            <div class="flex items-center justify-between">
                                                <p class="text-xs font-bold text-[#131F40]">Recent deliveries</p>
                                                <span class="text-[10px] font-medium text-slate-400">See all</span>
                                            </div>

                                            <div class="mt-2 space-y-2 rounded-[20px] bg-gradient-to-b from-white to-[#E6EEF9]/80 p-2.5 shadow-[0_6px_18px_rgba(23,37,76,0.04)]">
                                                <div class="flex items-center justify-between gap-2 rounded-xl bg-white/90 px-2.5 py-2">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF3FB] text-[#243465]">
                                                            <i class="ri-sim-card-2-fill text-xs"></i>
                                                        </span>
                                                        <div class="leading-tight">
                                                            <p class="text-[11px] font-bold text-[#131F40]">Europe 10 GB eSIM</p>
                                                            <p class="text-[9px] text-emerald-600">QR installed · 30 days</p>
                                                        </div>
                                                    </div>
                                                    <span class="text-[11px] font-bold text-[#131F40]">$24.00</span>
                                                </div>

                                                <div class="flex items-center justify-between gap-2 rounded-xl bg-white/80 px-2.5 py-2">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                                                            <i class="ri-smartphone-fill text-xs"></i>
                                                        </span>
                                                        <div class="leading-tight">
                                                            <p class="text-[11px] font-bold text-[#131F40]">MTN Ghana Top-up</p>
                                                            <p class="text-[9px] text-slate-400">Accra · Delivered 4s</p>
                                                        </div>
                                                    </div>
                                                    <span class="text-[11px] font-bold text-[#131F40]">$15.00</span>
                                                </div>

                                                <div class="flex items-center justify-between gap-2 rounded-xl bg-white/70 px-2.5 py-2">
                                                    <div class="flex items-center gap-2.5">
                                                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-50 text-rose-600">
                                                            <i class="ri-netflix-fill text-xs"></i>
                                                        </span>
                                                        <div class="leading-tight">
                                                            <p class="text-[11px] font-bold text-[#131F40]">Netflix Gift Card</p>
                                                            <p class="text-[9px] text-slate-400">Code in vault</p>
                                                        </div>
                                                    </div>
                                                    <span class="text-[11px] font-bold text-[#131F40]">$30.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Floating Glass Bottom App Dock -->
                                    <div class="relative z-10 flex items-center justify-around rounded-full border border-white/70 bg-white/80 px-2 py-2 shadow-[0_8px_20px_rgba(23,37,76,0.10)] backdrop-blur-md">
                                        <span class="flex flex-col items-center text-[#243465]">
                                            <i class="ri-home-5-fill text-sm"></i>
                                            <span class="text-[8px] font-bold">Home</span>
                                        </span>
                                        <span class="flex flex-col items-center text-slate-400">
                                            <i class="ri-apps-2-line text-sm"></i>
                                            <span class="text-[8px] font-medium">Shop</span>
                                        </span>
                                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#243465] text-white shadow-sm">
                                            <i class="ri-add-line text-base"></i>
                                        </span>
                                        <span class="flex flex-col items-center text-slate-400">
                                            <i class="ri-file-list-3-line text-sm"></i>
                                            <span class="text-[8px] font-medium">Orders</span>
                                        </span>
                                        <span class="flex flex-col items-center text-slate-400">
                                            <i class="ri-user-3-line text-sm"></i>
                                            <span class="text-[8px] font-medium">Vault</span>
                                        </span>
                                    </div>

                                    <!-- Subtle Glass Screen Sheen -->
                                    <div
                                        class="pointer-events-none absolute inset-0 rounded-[42px]"
                                        style="background: linear-gradient(135deg, rgba(255,255,255,0.28) 0%, rgba(255,255,255,0) 42%);"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Cloud-Landing 3D Glossy Squircle Brand & Network Marquee (Bridges Into #marketplace) -->
            <div class="relative z-30 bg-white pt-4 pb-8 sm:pt-6 sm:pb-10">
                <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16" data-aos="fade-up">
                    <p class="text-center text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                        Global brands, carriers &amp; digital platforms available on NESVRA
                    </p>

                    <!-- Smooth Infinite 3D App-Icon Marquee With Soft Edge Masks -->
                    <div
                        class="hero-brand-marquee relative mt-6 overflow-hidden py-3"
                        style="-webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 10%, #000 90%, transparent 100%); mask-image: linear-gradient(90deg, transparent 0%, #000 10%, #000 90%, transparent 100%);">
                        <div class="hero-brand-track items-center gap-4 sm:gap-5">
                            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                                <?php foreach ($heroBrandTiles as $bt): ?>
                                    <div
                                        title="<?= htmlspecialchars($bt['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $loop === 1 ? 'aria-hidden="true"' : '' ?>
                                        style="--tile-top: <?= $bt['top'] ?>; --tile-mid: <?= $bt['mid'] ?>; --tile-bot: <?= $bt['bot'] ?>; --tile-glow: <?= $bt['glow'] ?>;"
                                        class="brand-tile-3d flex h-14 w-14 shrink-0 items-center justify-center sm:h-[60px] sm:w-[60px]">
                                        <?php if (!empty($bt['svg'])): ?>
                                            <img
                                                src="<?= htmlspecialchars($bt['svg'], ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= htmlspecialchars($bt['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                class="brand-tile-icon h-7 w-7 object-contain"
                                                loading="lazy">
                                        <?php elseif (!empty($bt['ri'])): ?>
                                            <i class="<?= htmlspecialchars($bt['ri'], ENT_QUOTES, 'UTF-8') ?> brand-tile-svg-white text-[28px] leading-none text-white"></i>
                                        <?php elseif (!empty($bt['txt'])): ?>
                                            <span class="brand-tile-svg-white rounded-full border-2 border-white px-2 py-0.5 font-heading text-[11px] font-extrabold tracking-tight text-white">
                                                <?= htmlspecialchars($bt['txt'], ENT_QUOTES, 'UTF-8') ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>

        </section>


        <?php
        $services = [
            [
                'title' => 'Travel eSIM',
                'description' => 'Data plans you install before you fly.',
                'badge' => 'From $7.00',
                'icon' => 'ri-sim-card-2-line',
                'href' => '#esim',
            ],
            [
                'title' => 'Airtime and data',
                'description' => 'Top up any supported phone, at home or abroad.',
                'badge' => 'Any amount',
                'icon' => 'ri-smartphone-line',
                'href' => '#airtime',
            ],
            [
                'title' => 'Gift cards',
                'description' => 'Shopping, streaming, dining and travel brands.',
                'badge' => 'From $10.00',
                'icon' => 'ri-gift-line',
                'href' => '#gift-cards',
            ],
            [
                'title' => 'Gaming',
                'description' => 'Credits, keys and memberships for every platform.',
                'badge' => 'From $2.00',
                'icon' => 'ri-gamepad-line',
                'href' => '#gaming',
            ],
            [
                'title' => 'Software and subscriptions',
                'description' => 'Licences and memberships with clear activation.',
                'badge' => 'From $12.00',
                'icon' => 'ri-apps-2-line',
                'href' => '#software',
            ],
            [
                'title' => 'Flights and hotels',
                'description' => 'Search, compare and book your trip.',
                'badge' => 'Fares re-checked',
                'icon' => 'ri-plane-line',
                'href' => '#travel',
            ],
            [
                'title' => 'Bill payments',
                'description' => 'Electricity, TV, internet and water.',
                'badge' => '4 countries',
                'icon' => 'ri-bill-line',
                'href' => '#bills',
            ],
            [
                'title' => 'NESVRA wallet',
                'description' => 'Balances and faster checkout where licensed.',
                'badge' => 'Where available',
                'icon' => 'ri-wallet-3-line',
                'href' => '#wallet',
            ],
        ];

        // Flat colours per card (same order as $services): background, text/ink, two accent colours, illustration key
        $themes = [
            ['bg' => '#2F5BFF', 'ink' => '#FFFFFF', 'a1' => '#FFD23F', 'a2' => '#FFFFFF', 'art' => 'esim'],
            ['bg' => '#FF8A00', 'ink' => '#1B1206', 'a1' => '#FFFFFF', 'a2' => '#1B1206', 'art' => 'airtime'],
            ['bg' => '#F3E8D6', 'ink' => '#1D1B2E', 'a1' => '#E8553D', 'a2' => '#2F5BFF', 'art' => 'gift'],
            ['bg' => '#7A5CFA', 'ink' => '#FFFFFF', 'a1' => '#C8F03C', 'a2' => '#FFB4D2', 'art' => 'game'],
            ['bg' => '#CDEFE0', 'ink' => '#0B2A22', 'a1' => '#0F9D75', 'a2' => '#FF8A00', 'art' => 'soft'],
            ['bg' => '#0B1F5C', 'ink' => '#FFFFFF', 'a1' => '#FF8A00', 'a2' => '#FFD23F', 'art' => 'flight'],
            ['bg' => '#FFD3DF', 'ink' => '#3A0F1C', 'a1' => '#E8336B', 'a2' => '#2F5BFF', 'art' => 'bills'],
            ['bg' => '#DDE3F4', 'ink' => '#0B1B3F', 'a1' => '#2F5BFF', 'a2' => '#FFB000', 'art' => 'wallet'],
        ];

        // Original geometric illustrations. Each part reads --a (0 = idle, 1 = active) so the shapes morph into place.
        $arts = [
            'esim' => '
        <g class="e-body"><path d="M52 26h66l34 34v114a8 8 0 0 1-8 8H52a8 8 0 0 1-8-8V34a8 8 0 0 1 8-8z" fill="var(--a1)"/></g>
        <g class="e-chip"><rect x="72" y="86" width="56" height="46" rx="9" fill="var(--ink)"/><path d="M72 109h56M100 86v46" stroke="var(--a1)" stroke-width="3"/></g>
        <circle class="e-dot" cx="100" cy="154" r="6" fill="var(--a2)"/>',
            'airtime' => '
        <circle class="r1" cx="100" cy="100" r="74" fill="none" stroke="var(--ink)" stroke-width="8" opacity=".25"/>
        <circle class="r2" cx="100" cy="100" r="50" fill="none" stroke="var(--ink)" stroke-width="8" opacity=".5"/>
        <circle class="r3" cx="100" cy="100" r="26" fill="var(--a1)"/>
        <g class="orb"><circle cx="100" cy="26" r="9" fill="var(--a2)"/></g>',
            'gift' => '
        <rect x="44" y="76" width="112" height="94" rx="10" fill="var(--a1)"/>
        <rect x="92" y="76" width="16" height="94" fill="var(--a2)"/>
        <g class="g-lid"><rect x="34" y="54" width="132" height="30" rx="9" fill="var(--ink)"/><rect x="92" y="54" width="16" height="30" fill="var(--a2)"/></g>
        <path class="g-bow" d="M100 54c-6-22-34-22-30-6 3 11 20 8 30 6zm0 0c6-22 34-22 30-6-3 11-20 8-30 6z" fill="var(--a2)"/>',
            'game' => '
        <g class="p-pad"><path d="M82 40h36v42h42v36h-42v42H82v-42H40V82h42z" fill="var(--a1)"/></g>
        <circle class="p-b1" cx="150" cy="150" r="20" fill="var(--a2)"/>
        <rect class="p-b2" x="26" y="140" width="34" height="34" rx="8" fill="var(--ink)"/>',
            'soft' => '
        <rect class="s1" x="34" y="34" width="62" height="62" rx="12" fill="var(--a1)"/>
        <circle class="s2" cx="135" cy="65" r="31" fill="var(--a2)"/>
        <circle class="s3" cx="65" cy="135" r="31" fill="var(--ink)"/>
        <rect class="s4" x="104" y="104" width="62" height="62" rx="12" fill="var(--a1)" opacity=".55"/>',
            'flight' => '
        <path d="M24 150Q100 20 176 150" fill="none" stroke="var(--ink)" stroke-opacity=".35" stroke-width="5" stroke-dasharray="2 10" stroke-linecap="round"/>
        <path d="M24 172h152" stroke="var(--ink)" stroke-opacity=".2" stroke-width="4" stroke-linecap="round"/>
        <circle class="f-sun" cx="100" cy="64" r="22" fill="var(--a2)"/>
        <g transform="translate(24 150)"><g class="f-plane"><path d="M-10 -11L16 0L-10 11L-4 0Z" fill="var(--a1)"/></g></g>',
            'bills' => '
        <rect class="b1" x="30" y="44" width="140" height="24" rx="12" fill="var(--a1)"/>
        <rect class="b2" x="30" y="82" width="110" height="24" rx="12" fill="var(--ink)"/>
        <rect class="b3" x="30" y="120" width="128" height="24" rx="12" fill="var(--a2)"/>
        <rect class="b4" x="30" y="158" width="84" height="24" rx="12" fill="var(--ink)" opacity=".4"/>',
            'wallet' => '
        <rect class="w-card" x="52" y="40" width="96" height="62" rx="10" fill="var(--a2)"/>
        <rect x="30" y="66" width="140" height="102" rx="16" fill="var(--a1)"/>
        <g class="w-flap"><rect x="108" y="100" width="62" height="36" rx="12" fill="var(--ink)"/><circle cx="130" cy="118" r="6" fill="var(--a1)"/></g>',
        ];

        $e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $total = count($services);
        ?>
        <style>
            /* ---------- Services: scroll-driven shape-shift card row ---------- */
            .sx-stage {
                position: relative;
                z-index: 10;
                width: 100%;
                background: #fff;
                color: #0b1b3f;
                --gut: 24px;
            }

            @media (min-width: 640px) {
                .sx-stage {
                    --gut: 40px;
                }
            }

            @media (min-width: 1024px) {
                .sx-stage {
                    --gut: 64px;
                }
            }

            .sx-pin {
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: clamp(18px, 3.2vh, 36px);
                padding: 80px 0;
            }

            .sx-stage.is-armed .sx-pin {
                position: sticky;
                top: 0;
                height: 100vh;
                height: 100svh;
                overflow: hidden;
                padding: 0;
            }

            .sx-head {
                width: 100%;
                max-width: 1440px;
                margin: 0 auto;
                padding: 0 var(--gut);
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            @media (min-width: 1024px) {
                .sx-head {
                    flex-direction: row;
                    align-items: flex-end;
                    justify-content: space-between;
                }
            }

            .sx-head .section-title {
                margin-top: 12px;
            }

            @media (max-width: 639px) {
                .sx-lead {
                    display: none;
                }

                .sx-head {
                    gap: 0;
                }
            }

            /* The row: native horizontal scroll by default, scroll-driven translate once armed */
            .sx-row {
                --cw: clamp(272px, 70vw, 350px);
                --ch: clamp(400px, calc(100svh - 300px), 580px);
                --pad: max(var(--gut), calc((100vw - 1440px) / 2 + var(--gut)));
                position: relative;
                display: flex;
                gap: 20px;
                padding: 14px var(--pad) 18px;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                scroll-padding: 0 var(--pad);
                scrollbar-width: none;
            }

            .sx-row::-webkit-scrollbar {
                display: none;
            }

            .sx-stage.is-armed .sx-row {
                width: max-content;
                overflow: visible;
                scroll-snap-type: none;
                will-change: transform;
            }

            /* Card */
            .sx-card {
                --a: 0;
                flex: none;
                width: var(--cw);
                height: var(--ch);
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                padding: 24px;
                border-radius: 32px;
                background: var(--bg);
                color: var(--ink);
                text-decoration: none;
                scroll-snap-align: center;
                transform: translateY(calc(var(--a) * -10px));
                overflow: hidden;
            }

            .sx-card:focus-visible {
                outline: 3px solid #0b1b3f;
                outline-offset: 3px;
            }

            .sx-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .sx-idx {
                font-size: 13px;
                font-weight: 700;
                letter-spacing: .14em;
                opacity: .7;
            }

            .sx-ico {
                width: 44px;
                height: 44px;
                border-radius: 999px;
                display: grid;
                place-items: center;
                background: color-mix(in srgb, var(--ink) 14%, transparent);
                font-size: 22px;
                line-height: 1;
            }

            .sx-art {
                position: relative;
                flex: 1;
                min-height: 0;
            }

            .sx-art svg {
                position: absolute;
                left: 0;
                right: 0;
                top: 8px;
                width: 100%;
                height: calc(100% - 16px);
                overflow: visible;
            }

            .sx-art svg * {
                transform-box: fill-box;
                transform-origin: center;
            }

            .sx-title {
                margin: 0;
                font-size: clamp(24px, 2.2vw, 30px);
                font-weight: 700;
                line-height: 1.08;
                letter-spacing: -.025em;
            }

            .sx-desc {
                margin: 10px 0 0;
                font-size: 15px;
                line-height: 1.5;
                opacity: .82;
            }

            .sx-foot {
                margin-top: 16px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .sx-badge {
                padding: 6px 14px;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 600;
                background: color-mix(in srgb, var(--ink) 14%, transparent);
            }

            .sx-go {
                width: 40px;
                height: 40px;
                border-radius: 999px;
                display: grid;
                place-items: center;
                flex: none;
                background: var(--ink);
                color: var(--bg);
                font-size: 18px;
                transition: transform .35s cubic-bezier(.22, 1, .36, 1);
            }

            .sx-card:hover .sx-go {
                transform: translate(3px, -3px);
            }

            /* ----- Shape shift: every part reads --a (0 idle, 1 active) ----- */
            .e-body {
                transform: rotate(calc((1 - var(--a)) * -16deg));
            }

            .e-chip {
                transform: translateY(calc((1 - var(--a)) * 10px));
            }

            .e-dot {
                transform: scale(calc(.4 + .6 * var(--a)));
            }

            .r1 {
                transform: scale(calc(.72 + .28 * var(--a)));
            }

            .r2 {
                transform: scale(calc(.7 + .3 * var(--a)));
            }

            .r3 {
                transform: scale(calc(.6 + .4 * var(--a)));
            }

            .sx-art svg .orb {
                transform-box: view-box;
                transform-origin: 50% 50%;
                transform: rotate(calc((1 - var(--a)) * -120deg));
            }

            .g-lid {
                transform: translateY(calc(var(--a) * -12px)) rotate(calc(var(--a) * -5deg));
            }

            .g-bow {
                transform: translateY(calc(var(--a) * -12px)) scale(calc(.8 + .2 * var(--a)));
            }

            .p-pad {
                transform: rotate(calc((1 - var(--a)) * 45deg));
            }

            .p-b1 {
                transform: translate(calc((1 - var(--a)) * -24px), calc((1 - var(--a)) * -24px)) scale(calc(.75 + .25 * var(--a)));
            }

            .p-b2 {
                transform: translate(calc((1 - var(--a)) * 20px), calc((1 - var(--a)) * -20px)) rotate(calc((1 - var(--a)) * 30deg));
            }

            .s1 {
                transform: translate(calc((1 - var(--a)) * -14px), calc((1 - var(--a)) * -14px)) rotate(calc((1 - var(--a)) * -12deg));
            }

            .s2 {
                transform: translate(calc((1 - var(--a)) * 14px), calc((1 - var(--a)) * -14px));
            }

            .s3 {
                transform: translate(calc((1 - var(--a)) * -14px), calc((1 - var(--a)) * 14px));
            }

            .s4 {
                transform: translate(calc((1 - var(--a)) * 14px), calc((1 - var(--a)) * 14px)) rotate(calc((1 - var(--a)) * 12deg));
            }

            .f-sun {
                transform: translateY(calc((1 - var(--a)) * 10px)) scale(calc(.8 + .2 * var(--a)));
            }

            .f-plane {
                transform: translate(calc(var(--a) * 152px), calc(-260px * var(--a) * (1 - var(--a)))) rotate(calc(-35deg + var(--a) * 70deg));
            }

            .b1,
            .b2,
            .b3,
            .b4 {
                transform-origin: 0 50% !important;
            }

            .b1 {
                transform: scaleX(calc(.5 + .5 * var(--a)));
            }

            .b2 {
                transform: scaleX(calc(.62 + .38 * var(--a)));
            }

            .b3 {
                transform: scaleX(calc(.55 + .45 * var(--a)));
            }

            .b4 {
                transform: scaleX(calc(.7 + .3 * var(--a)));
            }

            .w-card {
                transform: translateY(calc(var(--a) * -18px)) rotate(calc((1 - var(--a)) * 8deg));
            }

            .w-flap {
                transform: translateX(calc((1 - var(--a)) * -8px));
            }

            /* ----- Tracker ----- */
            .sx-tracker {
                width: 100%;
                max-width: 1440px;
                margin: 0 auto;
                padding: 0 var(--gut);
            }

            .sx-count {
                display: flex;
                align-items: baseline;
                gap: 10px;
                font-size: 14px;
                font-weight: 600;
            }

            .sx-num {
                font-size: 22px;
                font-weight: 800;
                letter-spacing: -.02em;
                font-variant-numeric: tabular-nums;
            }

            .sx-of {
                color: #94a3b8;
            }

            .sx-label {
                margin-left: 6px;
                color: #475569;
            }

            .sx-segs {
                margin-top: 6px;
                display: grid;
                grid-template-columns: repeat(<?= $total ?>, 1fr);
                gap: 6px;
            }

            .sx-seg {
                appearance: none;
                border: 0;
                background: none;
                padding: 10px 0;
                cursor: pointer;
            }

            .sx-seg::before {
                content: "";
                display: block;
                height: 4px;
                border-radius: 4px;
                background: #e2e8f0;
                transition: background .3s ease, transform .3s ease;
            }

            .sx-seg.is-on::before {
                background: #081f5c;
            }

            .sx-seg.is-current::before {
                background: #ff8a00;
                transform: scaleY(1.6);
            }

            .sx-seg:focus-visible {
                outline: 2px solid #0b1b3f;
                outline-offset: 2px;
            }

            @media (prefers-reduced-motion: reduce) {
                .sx-seg::before {
                    transition: none;
                }
            }
        </style>

        <!-- Services / Marketplace Section -->
        <section id="marketplace" data-sx-stage class="sx-stage font-body py-20">
            <div data-sx-pin class="sx-pin">

                <div class="sx-head">
                    <div class="max-w-2xl" data-aos="fade-up">
                        <span class="eyebrow">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                            <span>One account, everything digital</span>
                        </span>
                        <h2 class="section-title">What you can do with NESVRA</h2>
                    </div>

                    <p class="section-lead sx-lead max-w-md lg:text-right" data-aos="fade-up" data-aos-delay="100">
                        Eight services in one checkout, with every receipt and code kept together.
                    </p>
                </div>

                <div data-sx-row class="sx-row">
                    <?php foreach ($services as $i => $service): $t = $themes[$i]; ?>
                        <a
                            data-sx-card
                            data-sx-title="<?= $e($service['title']) ?>"
                            href="<?= $e($service['href']) ?>"
                            class="sx-card"
                            style="--bg: <?= $e($t['bg']) ?>; --ink: <?= $e($t['ink']) ?>; --a1: <?= $e($t['a1']) ?>; --a2: <?= $e($t['a2']) ?>;">

                            <div class="sx-top">
                                <span class="sx-idx"><?= sprintf('%02d', $i + 1) ?></span>
                                <span class="sx-ico"><i class="<?= $e($service['icon']) ?>"></i></span>
                            </div>

                            <div class="sx-art" aria-hidden="true">
                                <svg viewBox="0 0 200 200"><?= $arts[$t['art']] ?></svg>
                            </div>

                            <div>
                                <h3 class="sx-title font-heading"><?= $e($service['title']) ?></h3>
                                <p class="sx-desc"><?= $e($service['description']) ?></p>
                                <div class="sx-foot">
                                    <span class="sx-badge"><?= $e($service['badge']) ?></span>
                                    <span class="sx-go"><i class="ri-arrow-right-up-line"></i></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <div class="sx-tracker">
                    <div class="sx-count" aria-live="polite">
                        <span class="sx-num" data-sx-num>01</span>
                        <span class="sx-of">/ <?= sprintf('%02d', $total) ?></span>
                        <span class="sx-label" data-sx-label><?= $e($services[0]['title']) ?></span>
                    </div>
                    <div class="sx-segs">
                        <?php foreach ($services as $i => $service): ?>
                            <button type="button" class="sx-seg<?= $i === 0 ? ' is-on is-current' : '' ?>" data-sx-seg aria-label="Show <?= $e($service['title']) ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </section>

        <script>
            /* Services row: vertical scroll drives the cards right to left; the active card's shapes snap into place. */
            (function() {
                var stage = document.querySelector('[data-sx-stage]');
                if (!stage) return;

                var pin = stage.querySelector('[data-sx-pin]');
                var row = stage.querySelector('[data-sx-row]');
                var cards = Array.prototype.slice.call(stage.querySelectorAll('[data-sx-card]'));
                var segs = Array.prototype.slice.call(stage.querySelectorAll('[data-sx-seg]'));
                var numEl = stage.querySelector('[data-sx-num]');
                var labelEl = stage.querySelector('[data-sx-label]');
                var n = cards.length;
                if (!row || !n) return;

                var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                var clamp = function(v, a, b) {
                    return Math.min(Math.max(v, a), b);
                };
                var smooth = function(a, b, x) {
                    var t = clamp((x - a) / (b - a), 0, 1);
                    return t * t * (3 - 2 * t);
                };

                var vw = 0,
                    vh = 0,
                    cw = 0,
                    overflow = 0,
                    runway = 1,
                    C = [];
                var active = -1,
                    target = 0,
                    cur = 0,
                    raf = null;

                function setActive(i) {
                    if (i === active) return;
                    active = i;
                    numEl.textContent = (i + 1 < 10 ? '0' : '') + (i + 1);
                    labelEl.textContent = cards[i].getAttribute('data-sx-title');
                    segs.forEach(function(s, k) {
                        s.classList.toggle('is-on', k <= i);
                        s.classList.toggle('is-current', k === i);
                    });
                }

                function measure() {
                    vw = pin.clientWidth;
                    vh = window.innerHeight;
                    cw = cards[0].offsetWidth;
                    C = cards.map(function(c) {
                        return c.offsetLeft + c.offsetWidth / 2;
                    });
                    if (!reduce) {
                        var padR = parseFloat(getComputedStyle(row).paddingRight) || 0;
                        overflow = Math.max(C[n - 1] + cw / 2 + padR - vw, 0);
                        stage.style.height = Math.round(vh + overflow * 0.9) + 'px';
                        runway = Math.max(stage.offsetHeight - vh, 1);
                    }
                }

                /* ---- Scroll-driven mode ---- */
                function computeTarget() {
                    var r = stage.getBoundingClientRect();
                    target = clamp(-r.top / runway, 0, 1);
                }

                function render() {
                    cur += (target - cur) * 0.12;
                    if (Math.abs(target - cur) < 0.0004) cur = target;
                    var p = cur;

                    row.style.transform = 'translate3d(' + (-overflow * p).toFixed(1) + 'px,0,0)';

                    // Focus point glides from the first card's centre to the last card's on-screen centre
                    var F = C[0] + p * (C[n - 1] - overflow - C[0]);
                    var best = 0,
                        bestA = -1;
                    for (var i = 0; i < n; i++) {
                        var d = Math.abs(C[i] - overflow * p - F);
                        var a = 1 - smooth(0, cw * 1.15, d);
                        cards[i].style.setProperty('--a', a.toFixed(3));
                        if (a > bestA) {
                            bestA = a;
                            best = i;
                        }
                    }
                    setActive(best);

                    raf = Math.abs(target - cur) > 0.0004 ? requestAnimationFrame(render) : null;
                }

                function kick() {
                    computeTarget();
                    if (!raf) raf = requestAnimationFrame(render);
                }

                function goTo(i) {
                    if (reduce) {
                        cards[i].scrollIntoView({
                            inline: 'center',
                            block: 'nearest',
                            behavior: 'smooth'
                        });
                        return;
                    }
                    var p = n > 1 ? (C[i] - C[0]) / (C[n - 1] - C[0]) : 0;
                    var top = stage.getBoundingClientRect().top + window.pageYOffset + p * runway;
                    window.scrollTo({
                        top: top,
                        behavior: 'smooth'
                    });
                }

                segs.forEach(function(s, i) {
                    s.addEventListener('click', function() {
                        goTo(i);
                    });
                });

                if (reduce) {
                    /* Reduced motion: plain horizontal scroll with snap, tracker follows */
                    var onRowScroll = function() {
                        var F = row.scrollLeft + row.clientWidth / 2,
                            best = 0,
                            bestA = -1;
                        for (var i = 0; i < n; i++) {
                            var a = 1 - smooth(0, cw * 1.15, Math.abs(C[i] - F));
                            cards[i].style.setProperty('--a', a.toFixed(3));
                            if (a > bestA) {
                                bestA = a;
                                best = i;
                            }
                        }
                        setActive(best);
                    };
                    row.addEventListener('scroll', onRowScroll, {
                        passive: true
                    });
                    window.addEventListener('resize', function() {
                        measure();
                        onRowScroll();
                    }, {
                        passive: true
                    });
                    measure();
                    onRowScroll();
                    return;
                }

                stage.classList.add('is-armed');
                cards.forEach(function(c, i) {
                    c.addEventListener('focus', function() {
                        goTo(i);
                    });
                });
                window.addEventListener('scroll', kick, {
                    passive: true
                });
                window.addEventListener('resize', function() {
                    measure();
                    kick();
                }, {
                    passive: true
                });
                window.addEventListener('load', function() {
                    measure();
                    kick();
                });

                measure();
                computeTarget();
                cur = target;
                render();
            })();
        </script>



        <?php
        include __DIR__ . '/partials/coverage-section.php';
        ?>
<script src="assets/js/nesvra-globe-land.js"></script>
        




        <?php
        // Mirrors the exact eSIM schema from core/data/catalogue.php (homepage picks)
        $esimPlans = [
            [
                'slug' => 'europe-10gb-30-days',
                'name' => 'Europe 10 GB',
                'destination' => 'Europe',
                'scope' => 'regional',
                'target' => 'europe',
                'data_gb' => 10,
                'days' => 30,
                'price' => 24,
                'networks' => ['Multiple partner networks'],
                'five_g' => true,
                'hotspot' => true,
            ],
            [
                'slug' => 'usa-5gb-15-days',
                'name' => 'United States 5 GB',
                'destination' => 'United States',
                'scope' => 'country',
                'target' => 'US',
                'data_gb' => 5,
                'days' => 15,
                'price' => 13,
                'networks' => ['Liberty Wireless', 'Prairie Mobile'],
                'five_g' => true,
                'hotspot' => true,
            ],
            [
                'slug' => 'global-10gb-60-days',
                'name' => 'Global 10 GB',
                'destination' => 'Global',
                'scope' => 'global',
                'target' => 'global',
                'data_gb' => 10,
                'days' => 60,
                'price' => 69,
                'networks' => ['120+ destinations', 'Global partner networks'],
                'five_g' => true,
                'hotspot' => true,
            ],
            [
                'slug' => 'uae-3gb-7-days',
                'name' => 'United Arab Emirates 3 GB',
                'destination' => 'United Arab Emirates',
                'scope' => 'country',
                'target' => 'AE',
                'data_gb' => 3,
                'days' => 7,
                'price' => 14,
                'networks' => ['Falcon Mobile'],
                'five_g' => true,
                'hotspot' => true,
            ],
        ];

        $scopeLabels = [
            'country' => 'Country eSIM',
            'regional' => 'Regional eSIM',
            'global' => 'Global eSIM',
        ];
        ?>

        <!-- Travel eSIM Section -->
        <section id="esim" class="relative z-10 w-full bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Section Header -->
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-sim-card-2-fill text-sm text-brand-orange font-normal"></i>
                            <span>eSIM</span>
                        </span>

                        <h2 class="section-title">
                            Land connected, skip the roaming bill
                        </h2>
                    </div>

                    <p
                        class="section-lead max-w-md lg:text-right"
                        data-aos="fade-up"
                        data-aos-delay="100">
                        Install a prepaid data plan before you fly and switch it on when you land. Your usual number keeps working for calls and texts.
                    </p>
                </div>

                <!-- 4 Authentic eSIM Hardware Cards (Reusable Component: app/partials/esim-card.php) -->
                <div class="mobile-card-row mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($esimPlans as $index => $plan): ?>
                        <?php require __DIR__ . '/partials/esim-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <?php require __DIR__ . '/partials/esim-compare.php'; ?>

                <!-- Bottom Section CTAs -->
                <div
                    class="mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200/80 pt-8"
                    data-aos="fade-up">
                    <a
                        href="#all-esims"
                        class="group btn-primary">
                        <span>Explore eSIM plans</span>
                        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>

                    <div class="flex flex-wrap items-center gap-6">
                        <a
                            href="#check-phone"
                            class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-royal transition hover:text-electric sm:text-[13px]">
                            <i class="ri-smartphone-line text-base text-brand-orange"></i>
                            <span>Check my phone</span>
                        </a>

                        <span class="hidden h-4 w-px bg-slate-200 sm:inline-block"></span>

                        <a
                            href="#installation-guide"
                            class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-royal transition hover:text-electric sm:text-[13px]">
                            <i class="ri-book-open-line text-base text-brand-orange"></i>
                            <span>Installation guide</span>
                        </a>
                    </div>
                </div>

            </div>
        </section>




        <?php
        $airtimeFeatures = [
            'Network suggested from the number, for you to confirm',
            'See what you pay and what they receive',
            'Recharge many numbers at once from a CSV',
        ];

        $phoneNetworks = [
            ['name' => 'MTN', 'logo' => 'assets/images/networks/mtn.svg'],
            ['name' => 'Glo', 'logo' => 'assets/images/networks/glo.svg'],
            ['name' => 'Airtel', 'logo' => 'assets/images/networks/airtel.svg'],
            ['name' => 'Vodafone', 'logo' => 'assets/images/networks/vodafone.svg'],
            ['name' => 'Orange', 'logo' => 'assets/images/networks/orange.svg'],
        ];

        $marqueeNetworks = [
            ['name' => 'MTN', 'tag' => 'NG · GH · ZA', 'logo' => 'assets/images/networks/mtn.svg'],
            ['name' => 'Glo', 'tag' => 'NG · GH', 'logo' => 'assets/images/networks/glo.svg'],
            ['name' => 'Airtel', 'tag' => 'NG · KE · GH', 'logo' => 'assets/images/networks/airtel.svg'],
            ['name' => 'Vodafone', 'tag' => 'GB · DE · GH', 'logo' => 'assets/images/networks/vodafone.svg'],
            ['name' => 'Orange', 'tag' => 'FR · SN · CI', 'logo' => 'assets/images/networks/orange.svg'],
            ['name' => 'T-Mobile', 'tag' => 'US · EU', 'logo' => 'assets/images/networks/tmobile.svg'],
            ['name' => 'AT&T', 'tag' => 'US · MX', 'logo' => 'assets/images/networks/att.svg'],
            ['name' => 'Verizon', 'tag' => 'US', 'logo' => 'assets/images/networks/verizon.svg'],
            ['name' => 'O2', 'tag' => 'GB · DE', 'logo' => 'assets/images/networks/o2.svg'],
            ['name' => '9mobile', 'tag' => 'NG', 'logo' => 'assets/images/networks/9mobile.svg'],
        ];
        ?>

        <!-- Airtime & Mobile Data Section -->
        <section id="airtime" class="relative z-10 w-full  bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Split Grid: Left Content + Right Cloud Phone Showcase -->
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">

                    <!-- Left Column: Copy, Checklist & CTAs -->
                    <div class="lg:col-span-6" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-smartphone-line text-sm text-brand-orange"></i>
                            <span>Airtime and data</span>
                        </span>

                        <h2 class="section-title">
                            Keep family connected, wherever they live
                        </h2>

                        <p class="section-lead mt-4 max-w-xl">
                            Send airtime or a data bundle to a phone in another country in under a minute. Save numbers you top up often, or schedule monthly recharges.
                        </p>

                        <!-- 3 Feature Highlights -->
                        <ul class="mt-6 space-y-3">
                            <?php foreach ($airtimeFeatures as $feature): ?>
                                <li class="flex items-start gap-3 text-sm font-medium text-dark sm:text-base">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-brand-orange">
                                        <i class="ri-check-line text-sm font-semibold"></i>
                                    </span>
                                    <span><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <!-- Primary & Secondary CTAs -->
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a
                                href="#send-airtime"
                                class="group btn-primary">
                                <span>Send airtime</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </a>

                            <a
                                href="#buy-data"
                                class="btn-secondary">
                                <span>Buy data</span>
                                <i class="ri-wifi-line text-base leading-none"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: 38px Rounded Cloud Backdrop + Cropped Premium Phone Frame -->
                    <div class="lg:col-span-6" data-aos="fade-up" data-aos-delay="120">
                        <div
                            class="relative mx-auto flex w-full max-w-[560px] items-end justify-center overflow-hidden rounded-[32px] bg-gradient-to-b from-[#CBE7FF] via-[#E6F4FF] to-[#F5FAFF] px-4 pt-8 shadow-[0_24px_60px_-20px_rgba(8,31,92,0.16)] sm:rounded-[38px] sm:px-10 sm:pt-12">
                            <!-- Soft Cloud Background Image -->
                            <img
                                src="assets/images/airtime-clouds.jpg"
                                alt=""
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-95"
                                loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-sky-200/20 via-transparent to-white/25"></div>

                            <!-- Cropped Frosted White iPhone Frame (Wallet Balance + Purchase + Network Picker) -->
                            <div
                                data-wallet-balance="142.50"
                                class="relative z-10 w-full max-w-[395px] translate-y-2 rounded-t-[36px] border-[5px] border-b-0 border-white/90 bg-[#F5F7FB] px-3.5 pt-3.5 pb-7 shadow-[0_25px_70px_-12px_rgba(8,31,92,0.22)] ring-1 ring-slate-900/[0.04] sm:rounded-t-[44px] sm:border-[6px] sm:px-5 sm:pb-8">
                                <!-- iOS Status Bar + Dynamic Island -->
                                <div class="flex items-center justify-between px-2 text-[11px] font-semibold text-slate-900">
                                    <span>9:41</span>
                                    <div class="h-5 w-24 rounded-full bg-white shadow-2xs ring-1 ring-slate-200/70"></div>
                                    <div class="flex items-center gap-1.5 text-slate-800">
                                        <i class="ri-signal-wifi-fill text-xs leading-none"></i>
                                        <i class="ri-battery-2-fill text-sm leading-none"></i>
                                    </div>
                                </div>

                                <!-- Phone App Bar -->
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow-2xs ring-1 ring-slate-200/70">
                                        <i class="ri-arrow-left-s-line text-base"></i>
                                    </span>
                                    <span class="font-heading text-base font-semibold tracking-tight text-royal">
                                        Airtime &amp; Data
                                    </span>
                                    <span class="relative flex h-9 w-9 items-center justify-center rounded-full bg-white text-slate-700 shadow-2xs ring-1 ring-slate-200/70">
                                        <i class="ri-notification-3-line text-base"></i>
                                        <span class="absolute top-2 right-2.5 h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                                    </span>
                                </div>

                                <!-- Main Inner White Card -->
                                <div class="mt-4 rounded-[22px] border border-white bg-white/95 p-3.5 shadow-[0_12px_32px_-12px_rgba(8,31,92,0.08)] sm:rounded-[26px] sm:p-4.5">
                                    <!-- Wallet Balance Pill -->
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-[#FAFBFD] px-3 py-1 text-[11px] font-medium text-slate-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Wallet · <strong class="font-semibold text-royal">$142.50</strong></span>
                                        </span>
                                        <span data-phone-net-label class="text-[11px] font-semibold text-electric">
                                            MTN
                                        </span>
                                    </div>

                                    <!-- Centered Purchase Amount (Framer-style numeral) -->
                                    <div class="mt-4 text-center">
                                        <p class="text-[11px] font-medium text-slate-500">
                                            Purchase Amount
                                        </p>
                                        <div class="mt-1 inline-flex items-baseline justify-center font-heading tracking-[-0.03em]">
                                            <span data-phone-whole class="text-[44px] font-medium leading-none text-royal">$7</span>
                                            <span data-phone-cents class="text-[44px] font-normal leading-none text-slate-400">.00</span>
                                            <i class="ri-arrow-right-up-line ml-1 text-base font-semibold text-emerald-500"></i>
                                        </div>
                                        <p class="mt-2 text-[11px] font-medium text-slate-500">
                                            Remaining balance: <strong data-phone-remaining class="font-semibold text-slate-700">$135.50</strong>
                                        </p>
                                    </div>

                                    <!-- Interactive Network Picker Inside Phone -->
                                    <div class="mt-4">
                                        <p class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-slate-400">
                                            Choose network
                                        </p>
                                        <div class="grid grid-cols-5 gap-1.5">
                                            <?php foreach ($phoneNetworks as $ni => $pnet): ?>
                                                <button
                                                    type="button"
                                                    data-phone-net-btn
                                                    data-net-name="<?= htmlspecialchars($pnet['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                    aria-pressed="<?= $ni === 0 ? 'true' : 'false' ?>"
                                                    title="<?= htmlspecialchars($pnet['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                    class="flex h-11 cursor-pointer items-center justify-center rounded-xl border p-1.5 transition-all <?= $ni === 0 ? 'border-royal bg-royal/[0.04] ring-2 ring-royal/15' : 'border-slate-200/80 bg-[#FAFBFD] hover:border-slate-300 hover:bg-white' ?>">
                                                    <img
                                                        src="<?= htmlspecialchars($pnet['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                                        alt="<?= htmlspecialchars($pnet['name'], ENT_QUOTES, 'UTF-8') ?>"
                                                        class="h-6 w-6 object-contain">
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <!-- Two Mini Stat Cards Side by Side -->
                                    <div class="mt-4 grid grid-cols-2 gap-2 sm:gap-2.5">
                                        <div class="min-w-0 rounded-2xl border border-slate-100 bg-[#FAFBFD] p-2.5 sm:p-3">
                                            <p class="text-[10px] font-medium text-slate-400">
                                                Selected Plan
                                            </p>
                                            <div class="mt-2 flex flex-wrap items-center justify-between gap-1">
                                                <span data-phone-gb class="whitespace-nowrap font-heading text-xs font-semibold text-royal sm:text-sm">
                                                    10 GB
                                                </span>
                                                <span data-phone-days class="whitespace-nowrap rounded-full bg-emerald-100/90 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                    30 days
                                                </span>
                                            </div>
                                        </div>

                                        <div class="min-w-0 rounded-2xl border border-slate-100 bg-[#FAFBFD] p-2.5 sm:p-3">
                                            <p class="text-[10px] font-medium text-slate-400">
                                                Delivery
                                            </p>
                                            <div class="mt-2 flex flex-wrap items-center justify-between gap-1">
                                                <span class="whitespace-nowrap font-heading text-xs font-semibold text-royal sm:text-sm">
                                                    Instant
                                                </span>
                                                <span class="whitespace-nowrap rounded-full bg-electric/10 px-2 py-0.5 text-[10px] font-semibold text-electric">
                                                    0% fee
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- Premium Single-Row Network Logo Marquee -->
                <div class="mt-16" data-aos="fade-up">
                    <div class="flex flex-col items-start justify-between gap-2 sm:flex-row sm:items-center">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-soft">
                            Supported mobile networks worldwide
                        </p>
                        <span class="text-xs font-medium text-soft">
                            Auto-detected from the recipient's number
                        </span>
                    </div>

                    <div class="nv-marquee-mask relative mt-5 overflow-hidden py-1">
                        <div class="nv-marquee-track gap-3.5">
                            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                                <div class="flex shrink-0 items-center gap-3.5 pr-3.5" <?= $loop === 1 ? ' aria-hidden="true"' : '' ?>>
                                    <?php foreach ($marqueeNetworks as $net): ?>
                                        <div class="flex h-14 shrink-0 items-center gap-3.5 rounded-2xl border border-slate-200/80 bg-white px-5 shadow-[0_4px_14px_-6px_rgba(8,31,92,0.06)] transition-all duration-300 hover:border-royal/25 hover:shadow-[0_10px_24px_-8px_rgba(8,31,92,0.12)]">
                                            <img
                                                src="<?= htmlspecialchars($net['logo'], ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= htmlspecialchars($net['name'], ENT_QUOTES, 'UTF-8') ?> logo"
                                                class="h-7 w-7 shrink-0 object-contain"
                                                loading="lazy">
                                            <div class="leading-tight">
                                                <span class="block font-heading text-sm font-semibold tracking-tight text-dark">
                                                    <?= htmlspecialchars($net['name'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                                
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <?php
        // 100% maintainable schema mirroring core/data/catalogue.php (just 2 brand hex colors + logo per card)
        $giftCards = [
            [
                'slug' => 'amazon-gift-card',
                'brand' => 'Amazon',
                'name' => 'Amazon Gift Card',
                'category' => 'Shopping',
                'region' => 'Global',
                'available' => true,
                'price_from' => 10.00,
                'range' => '$10 – $200',
                'logo' => 'assets/images/brands/amazon.svg',
                'colors' => ['#FF9900', '#FFB84D'],
            ],
            [
                'slug' => 'netflix-gift-card',
                'brand' => 'Netflix',
                'name' => 'Netflix Gift Card',
                'category' => 'Streaming',
                'region' => 'Global',
                'available' => true,
                'price_from' => 15.00,
                'range' => '$15 – $60',
                'logo' => 'assets/images/brands/netflix.svg',
                'colors' => ['#E50914', '#7A0610'],
            ],
            [
                'slug' => 'apple-gift-card',
                'brand' => 'Apple',
                'name' => 'Apple Gift Card',
                'category' => 'Digital stores',
                'region' => 'Global',
                'available' => true,
                'price_from' => 10.00,
                'range' => '$10 – $100',
                'logo' => 'assets/images/brands/apple.svg',
                'colors' => ['#1E293B', '#475569'],
            ],
            [
                'slug' => 'playstation-gift-card',
                'brand' => 'PlayStation',
                'name' => 'PlayStation Store Card',
                'category' => 'Gaming',
                'region' => 'Global',
                'available' => true,
                'price_from' => 10.00,
                'range' => '$10 – $100',
                'logo' => 'assets/images/brands/playstation.svg',
                'colors' => ['#0070D1', '#003791'],
            ],
        ];
        ?>

        <!-- Gift Cards Section -->
        <section id="gift-cards" class="relative z-10 w-full   bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Section Header -->
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-gift-2-line text-sm text-brand-orange"></i>
                            <span>Gift cards</span>
                        </span>

                        <h2 class="section-title">
                            Gifts that arrive in minutes
                        </h2>
                    </div>

                    <div class="flex flex-col items-start gap-4 lg:items-end" data-aos="fade-up" data-aos-delay="100">
                        <p class="section-lead max-w-md lg:text-right">
                            Every card shows where it can be used before you buy, so the gift works when it arrives.
                        </p>
                        <a href="#all-gift-cards" class="group btn-primary">
                            <span>All gift cards</span>
                            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                <!-- 4 Realistic Gift Cards (Reusable Component: app/partials/gift-card.php) -->
                <div class="mobile-card-row mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($giftCards as $index => $card): ?>
                        <?php require __DIR__ . '/partials/gift-card.php'; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <?php
        // Gaming showcase cards (mirrors core/data/catalogue.php gaming division)
        $gamingCards = [
            [
                'slug' => 'steam-pc-wallet',
                'brand' => 'Steam',
                'name' => 'Steam PC Wallet Code',
                'label' => 'Gaming',
                'cat' => 'gaming',
                'category' => 'PC',
                'region' => 'Global',
                'available' => true,
                'price_from' => 5.00,
                'logo' => 'assets/images/brands/steam.svg',
                'colors' => ['#1B2838', '#2A475E'],
                'href' => '#gaming-steam-pc-wallet',
            ],
            [
                'slug' => 'playstation-console-credit',
                'brand' => 'PlayStation',
                'name' => 'PlayStation Console Credit',
                'label' => 'Gaming',
                'cat' => 'gaming',
                'category' => 'Console',
                'region' => 'US, GB, DE +4',
                'available' => true,
                'price_from' => 10.00,
                'logo' => 'assets/images/brands/playstation.svg',
                'colors' => ['#0070D1', '#003791'],
                'href' => '#gaming-playstation-console-credit',
            ],
            [
                'slug' => 'roblox-gaming-credit',
                'brand' => 'Roblox',
                'name' => 'Roblox Digital Credit',
                'label' => 'Gaming',
                'cat' => 'gaming',
                'category' => 'Mobile gaming',
                'region' => 'Global',
                'available' => true,
                'price_from' => 5.00,
                'logo' => 'assets/images/brands/roblox.svg',
                'colors' => ['#4F46E5', '#2E1065'],
                'href' => '#gaming-roblox-gaming-credit',
            ],
            [
                'slug' => 'epic-console-store-card',
                'brand' => 'Epic Games',
                'name' => 'Epic Games Store Card',
                'label' => 'Gaming',
                'cat' => 'gaming',
                'category' => 'Console',
                'region' => 'US, GB, CA +2',
                'available' => true,
                'price_from' => 14.55,
                'original_price' => 15.00,
                'discount' => 3,
                'logo' => 'assets/images/brands/epicgames.svg',
                'colors' => ['#059669', '#064E3B'],
                'href' => '#gaming-epic-console-store-card',
            ],
        ];
        ?>

        <!-- Gaming Section (Framed #0F0F0F 32px Rounded Dark Shell — Wallet Reference Layout) -->
        <section id="gaming" class="nv-dark-frame font-body">
            <div class="nv-dark-shell py-20 sm:py-28">
                <!-- Subtle Concentric Rings at Top-Right -->
                <div class="pointer-events-none absolute -top-48 -right-48 h-[460px] w-[460px] rounded-full border border-white/[0.06]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -top-64 -right-64 h-[660px] w-[660px] rounded-full border border-white/[0.04]" aria-hidden="true"></div>

                <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-14">

                    <!-- Section Header (Split Left Title / Left-Aligned Right Copy + Action, Matching Reference) -->
                    <div class="flex flex-col justify-between gap-7 lg:flex-row lg:items-start lg:gap-14">
                        <div class="max-w-xl" data-aos="fade-up">
                            <span class="eyebrow text-brand-orange">
                                <i class="ri-gamepad-line text-sm leading-none"></i>
                                <span>Gaming</span>
                            </span>

                            <h2 class="section-title text-white">
                                Credits and keys, matched to your region
                            </h2>
                        </div>

                        <div class="flex max-w-md flex-col items-start gap-5 lg:pt-7" data-aos="fade-up" data-aos-delay="100">
                            <p class="section-lead text-left">
                                Console, PC and mobile credits, activation keys and memberships. The region is on every product, so the code works on your account.
                            </p>
                            <a href="gaming.php" class="group btn-primary">
                                <span>Explore gaming</span>
                                <i class="ri-arrow-right-s-line"></i>
                            </a>
                        </div>
                    </div>

                    <!-- 4 Gaming Digital Key Ticket Cards (Reusable Component: app/partials/gaming-card.php) -->
                    <div class="mobile-card-row mt-14 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <?php foreach ($gamingCards as $index => $card): ?>
                            <?php require __DIR__ . '/partials/gaming-card.php'; ?>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </section>

        <?php
        // Software & Subscriptions showcase (mirrors core/data/catalogue.php digital-products division)
        $softwareCards = [
            [
                'slug' => 'spotify-premium-membership',
                'brand' => 'Spotify',
                'name' => 'Spotify Premium Membership',
                'category' => 'Streaming and memberships',
                'region' => 'Global',
                'available' => true,
                'price_from' => 12.00,
                'logo' => 'assets/images/brands/spotify.svg',
                'colors' => ['#1DB954', '#128C3D'],
                'href' => '#software-spotify-premium',
            ],
            [
                'slug' => 'nordvpn-1-year',
                'brand' => 'NordVPN',
                'name' => 'NordVPN, 1 year',
                'category' => 'Software licences',
                'region' => 'Global',
                'available' => true,
                'price_from' => 31.20,
                'original_price' => 39.00,
                'discount' => 20,
                'logo' => 'assets/images/brands/nordvpn.svg',
                'colors' => ['#4687FF', '#1E40AF'],
                'href' => '#software-nordvpn',
            ],
            [
                'slug' => 'notion-plus-1-year',
                'brand' => 'Notion',
                'name' => 'Notion Plus, 1 year',
                'category' => 'Productivity tools',
                'region' => 'Global',
                'available' => true,
                'price_from' => 58.65,
                'original_price' => 69.00,
                'discount' => 15,
                'logo' => 'assets/images/brands/notion.svg',
                'colors' => ['#1F2937', '#0F172A'],
                'href' => '#software-notion-plus',
            ],
            [
                'slug' => 'figma-pro-1-year',
                'brand' => 'Figma',
                'name' => 'Figma Pro, 1 year',
                'category' => 'Design tools',
                'region' => 'Global',
                'available' => true,
                'price_from' => 107.10,
                'original_price' => 119.00,
                'discount' => 10,
                'logo' => 'assets/images/brands/figma.svg',
                'colors' => ['#A259FF', '#6D28D9'],
                'href' => '#software-figma-pro',
            ],
        ];
        ?>

        <!-- Software & Subscriptions Section -->
        <section id="software" class="relative z-10 w-full bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Section Header -->
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-apps-2-line text-sm text-brand-orange"></i>
                            <span>Software</span>
                        </span>

                        <h2 class="section-title">
                            Software and subscriptions, paid your way
                        </h2>
                    </div>

                    <div class="flex flex-col items-start gap-4 lg:items-end" data-aos="fade-up" data-aos-delay="100">
                        <p class="section-lead max-w-md lg:text-right">
                            Licences, productivity and design tools, education and memberships, priced in your currency with activation steps included.
                        </p>
                        <a href="#all-software" class="group btn-primary">
                            <span>All software</span>
                            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                <!-- 4 Software & Subscription Cards (Reusable Component: app/partials/software-card.php) -->
                <div class="mobile-card-row mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($softwareCards as $index => $card): ?>
                        <?php require __DIR__ . '/partials/software-card.php'; ?>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <?php
        // Exact airports & hotel cities from core/data/catalogue.php
        $travelAirports = [
            ['LOS', 'Lagos', 'Nigeria'],
            ['ABV', 'Abuja', 'Nigeria'],
            ['ACC', 'Accra', 'Ghana'],
            ['NBO', 'Nairobi', 'Kenya'],
            ['JNB', 'Johannesburg', 'South Africa'],
            ['CPT', 'Cape Town', 'South Africa'],
            ['CAI', 'Cairo', 'Egypt'],
            ['DXB', 'Dubai', 'United Arab Emirates'],
            ['LHR', 'London Heathrow', 'United Kingdom'],
            ['CDG', 'Paris Charles de Gaulle', 'France'],
            ['FRA', 'Frankfurt', 'Germany'],
            ['MAD', 'Madrid', 'Spain'],
            ['IST', 'Istanbul', 'Türkiye'],
            ['JFK', 'New York JFK', 'United States'],
            ['ATL', 'Atlanta', 'United States'],
            ['YYZ', 'Toronto', 'Canada'],
            ['GRU', 'São Paulo', 'Brazil'],
            ['BOM', 'Mumbai', 'India'],
            ['NRT', 'Tokyo Narita', 'Japan'],
            ['SYD', 'Sydney', 'Australia'],
        ];
        $travelCities = ['Lagos', 'Accra', 'Nairobi', 'Cape Town', 'Dubai', 'London', 'Paris', 'Istanbul', 'New York', 'Tokyo'];
        $travelPerks = [
            'Baggage allowance and cancellation rules shown up front',
            'Indicative fares and stays priced in your display currency',
            'Add a travel eSIM before checkout so you land connected',
        ];
        $todayIso = date('Y-m-d');
        $departDefault = date('Y-m-d', strtotime('+21 days'));
        $returnDefault = date('Y-m-d', strtotime('+28 days'));
        $checkoutDefault = date('Y-m-d', strtotime('+24 days'));
        ?>

        <!-- Travel Section: Combined Flights & Hotels Split Showcase -->
        <section id="travel" data-travel-stage class="relative z-10 w-full   bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto w-full max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-14">

                    <!-- Left Column: Copy & Travel Perks -->
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-plane-line text-sm text-brand-orange"></i>
                            <span>Travel</span>
                        </span>

                        <h2 class="section-title">
                            Plan the whole trip in one place
                        </h2>

                        <p class="section-lead mt-4 max-w-lg">
                            Search flights and hotels, see baggage and cancellation rules up front, then add an eSIM so you are online the moment you land.
                        </p>

                        <ul class="mt-7 space-y-3">
                            <?php foreach ($travelPerks as $perk): ?>
                                <li class="flex items-start gap-3 text-sm font-medium text-dark sm:text-base">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-brand-orange">
                                        <i class="ri-check-line text-sm font-semibold"></i>
                                    </span>
                                    <span><?= htmlspecialchars($perk, ENT_QUOTES, 'UTF-8') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="#esim" class="btn-secondary">
                                <i class="ri-sim-card-2-line text-base leading-none text-brand-orange"></i>
                                <span>Pair with a travel eSIM</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column: Full-Bleed Photo Frame + Bottom-Docked Booking Card (Reference Style) -->
                    <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="120">
                        <div class="relative mx-auto flex min-h-[500px] w-full max-w-[650px] flex-col justify-between overflow-hidden rounded-[34px] border-[6px] border-white bg-slate-900 p-3 shadow-[0_28px_70px_-18px_rgba(8,31,92,0.22)] ring-1 ring-slate-200/80 sm:min-h-[550px] ">

                            <!-- Full-Bleed Background Photos Filling the Entire Frame -->
                            <img
                                src="https://i.pinimg.com/1200x/81/ba/34/81ba34ce3769c3acbcf87036bea5c5b4.jpg"
                                alt="Aircraft wing above sunlit clouds"
                                data-travel-photo="flights"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-700 opacity-100"
                                loading="lazy">
                            <img
                                src="assets/images/travel-hotel.jpg"
                                alt="Sunlit boutique hotel suite overlooking the skyline"
                                data-travel-photo="hotels"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center transition-opacity duration-700 opacity-0"
                                loading="lazy">
                            <!-- Subtle Atmospheric Gradient so Top Tabs & Bottom Card Pop Cleanly -->
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-slate-950/35 via-transparent to-slate-950/45"></div>

                            <!-- Top Bar: Floating Segmented Tabs (Flights | Hotels) -->
                            <div class="relative z-20 flex items-center justify-between gap-3">
                                <div
                                    role="tablist"
                                    aria-label="Travel booking mode"
                                    class="inline-flex items-center rounded-full border border-white/25 bg-slate-950/40 p-1 backdrop-blur-md">
                                    <button
                                        type="button"
                                        role="tab"
                                        id="tv-tab-flights"
                                        aria-controls="tv-panel-flights"
                                        aria-selected="true"
                                        data-travel-tab="flights"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-white px-4 py-1.5 text-xs font-medium text-royal shadow-xs transition-all duration-300">
                                        <i class="ri-plane-line text-sm leading-none"></i>
                                        <span>Flights</span>
                                    </button>
                                    <button
                                        type="button"
                                        role="tab"
                                        id="tv-tab-hotels"
                                        aria-controls="tv-panel-hotels"
                                        aria-selected="false"
                                        data-travel-tab="hotels"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-medium text-white/90 transition-all duration-300 hover:text-white">
                                        <i class="ri-hotel-line text-sm leading-none"></i>
                                        <span>Hotels</span>
                                    </button>
                                </div>

                                <span data-travel-badge class="hidden items-center gap-1.5 rounded-full border border-white/25 bg-slate-950/35 px-3 py-1.5 text-[11px] font-medium text-white backdrop-blur-md sm:inline-flex">
                                    <i class="ri-luggage-cart-line text-xs text-brand-orange"></i>
                                    <span>Baggage rules up front</span>
                                </span>
                            </div>

                            <!-- Bottom-Docked White Booking Card -->
                            <div class="relative z-30 mt-24 rounded-[26px] bg-white p-5 shadow-[0_24px_54px_-16px_rgba(8,31,92,0.32)] ring-1 ring-black/[0.04] sm:mt-32 sm:p-6">

                                <!-- ================= FLIGHTS TAB PANEL ================= -->
                                <form
                                    id="tv-panel-flights"
                                    role="tabpanel"
                                    aria-labelledby="tv-tab-flights"
                                    data-travel-panel="flights"
                                    data-flight-form
                                    action="#flights-results"
                                    method="get">
                                    <!-- Trip Type Pills -->
                                    <div class="flex flex-wrap items-center gap-1.5" role="radiogroup" aria-label="Trip type">
                                        <?php foreach (['return' => 'Return', 'oneway' => 'One way', 'multicity' => 'Multi-city'] as $tv => $tl): ?>
                                            <label class="cursor-pointer">
                                                <input type="radio" name="trip" value="<?= $tv ?>" class="peer sr-only" <?= $tv === 'return' ? ' checked' : '' ?>>
                                                <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-[11px] font-semibold text-soft transition-all peer-checked:border-royal peer-checked:bg-royal peer-checked:text-white hover:border-slate-300">
                                                    <?= $tl ?>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Reference-Style Route Row: LOS — ✈ — LHR (Custom Searchable Airport Popovers) -->
                                    <div class="mt-4 grid grid-cols-[1fr_auto_1fr] items-center gap-2 sm:gap-4">

                                        <!-- FROM Airport Custom Dropdown -->
                                        <div class="relative min-w-0" data-tv-dropdown="airport-from">
                                            <input type="hidden" name="from" value="LOS" data-airport-input="from">
                                            <button
                                                type="button"
                                                data-tv-trigger
                                                aria-expanded="false"
                                                class="group/ap w-full cursor-pointer rounded-2xl px-2 py-1.5 -ml-2 text-left transition-colors hover:bg-slate-50">
                                                <span class="flex items-center gap-1 text-[11px] font-medium text-soft">
                                                    <span>From</span>
                                                    <i class="ri-arrow-down-s-line text-xs text-slate-400 transition-transform group-aria-expanded/ap:rotate-180"></i>
                                                </span>
                                                <span data-airport-code="from" class="mt-0.5 block font-heading text-2xl font-semibold uppercase tracking-tight text-dark sm:text-3xl">LOS</span>
                                                <span data-airport-name="from" class="block truncate text-xs font-medium text-soft">Lagos</span>
                                            </button>

                                            <!-- Upward Floating Airport Popover -->
                                            <div data-tv-menu hidden class="absolute bottom-full left-0 z-50 mb-2 w-68 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-[0_20px_50px_-12px_rgba(8,31,92,0.28)] sm:w-72">
                                                <div class="border-b border-slate-100 p-2.5">
                                                    <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200/70 focus-within:bg-white focus-within:ring-royal/40">
                                                        <i class="ri-search-line text-xs text-soft"></i>
                                                        <input type="text" data-airport-search placeholder="Search city or code..." class="w-full bg-transparent text-xs font-medium text-dark placeholder:text-slate-400 focus:outline-none">
                                                    </div>
                                                </div>
                                                <div class="max-h-52 overflow-y-auto p-1.5" data-airport-list="from">
                                                    <?php foreach ($travelAirports as $ap): ?>
                                                        <button
                                                            type="button"
                                                            data-airport-opt
                                                            data-code="<?= htmlspecialchars($ap[0], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-city="<?= htmlspecialchars($ap[1], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-country="<?= htmlspecialchars($ap[2], ENT_QUOTES, 'UTF-8') ?>"
                                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-slate-50">
                                                            <div class="min-w-0">
                                                                <span class="block truncate text-xs font-semibold text-dark"><?= htmlspecialchars($ap[1], ENT_QUOTES, 'UTF-8') ?></span>
                                                                <span class="block truncate text-[10px] text-soft"><?= htmlspecialchars($ap[2], ENT_QUOTES, 'UTF-8') ?></span>
                                                            </div>
                                                            <span class="shrink-0 rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-bold text-royal"><?= htmlspecialchars($ap[0], ENT_QUOTES, 'UTF-8') ?></span>
                                                        </button>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Center Flight Path + Swap Button -->
                                        <div class="flex flex-col items-center gap-1 px-1">
                                            <span class="text-[10px] font-semibold uppercase tracking-wider text-soft">Direct / 1+</span>
                                            <div class="flex items-center gap-1.5">
                                                <span class="hidden h-px w-8 border-t border-dashed border-slate-300 sm:block"></span>
                                                <button
                                                    type="button"
                                                    data-flight-swap
                                                    title="Swap departure and arrival"
                                                    aria-label="Swap departure and arrival airports"
                                                    class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-dark text-white shadow-sm transition-all duration-300 hover:scale-105 hover:bg-royal">
                                                    <i class="ri-plane-fill text-sm leading-none rotate-45"></i>
                                                </button>
                                                <span class="hidden h-px w-8 border-t border-dashed border-slate-300 sm:block"></span>
                                            </div>
                                            <span class="text-[10px] font-medium text-slate-400">Swap</span>
                                        </div>

                                        <!-- TO Airport Custom Dropdown -->
                                        <div class="relative min-w-0 text-right" data-tv-dropdown="airport-to">
                                            <input type="hidden" name="to" value="LHR" data-airport-input="to">
                                            <button
                                                type="button"
                                                data-tv-trigger
                                                aria-expanded="false"
                                                class="group/ap w-full cursor-pointer rounded-2xl px-2 py-1.5 ml-2 text-right transition-colors hover:bg-slate-50">
                                                <span class="flex items-center justify-end gap-1 text-[11px] font-medium text-soft">
                                                    <span>To</span>
                                                    <i class="ri-arrow-down-s-line text-xs text-slate-400 transition-transform group-aria-expanded/ap:rotate-180"></i>
                                                </span>
                                                <span data-airport-code="to" class="mt-0.5 block font-heading text-2xl font-semibold uppercase tracking-tight text-dark sm:text-3xl">LHR</span>
                                                <span data-airport-name="to" class="block truncate text-xs font-medium text-soft">London Heathrow</span>
                                            </button>

                                            <!-- Upward Floating Airport Popover -->
                                            <div data-tv-menu hidden class="absolute right-0 bottom-full z-50 mb-2 w-68 overflow-hidden rounded-2xl border border-slate-200/90 bg-white text-left shadow-[0_20px_50px_-12px_rgba(8,31,92,0.28)] sm:w-72">
                                                <div class="border-b border-slate-100 p-2.5">
                                                    <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3 py-2 ring-1 ring-slate-200/70 focus-within:bg-white focus-within:ring-royal/40">
                                                        <i class="ri-search-line text-xs text-soft"></i>
                                                        <input type="text" data-airport-search placeholder="Search city or code..." class="w-full bg-transparent text-xs font-medium text-dark placeholder:text-slate-400 focus:outline-none">
                                                    </div>
                                                </div>
                                                <div class="max-h-52 overflow-y-auto p-1.5" data-airport-list="to">
                                                    <?php foreach ($travelAirports as $ap): ?>
                                                        <button
                                                            type="button"
                                                            data-airport-opt
                                                            data-code="<?= htmlspecialchars($ap[0], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-city="<?= htmlspecialchars($ap[1], ENT_QUOTES, 'UTF-8') ?>"
                                                            data-country="<?= htmlspecialchars($ap[2], ENT_QUOTES, 'UTF-8') ?>"
                                                            class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-xl px-2.5 py-2 text-left transition-colors hover:bg-slate-50">
                                                            <div class="min-w-0">
                                                                <span class="block truncate text-xs font-semibold text-dark"><?= htmlspecialchars($ap[1], ENT_QUOTES, 'UTF-8') ?></span>
                                                                <span class="block truncate text-[10px] text-soft"><?= htmlspecialchars($ap[2], ENT_QUOTES, 'UTF-8') ?></span>
                                                            </div>
                                                            <span class="shrink-0 rounded-md bg-slate-100 px-2 py-0.5 font-mono text-[11px] font-bold text-royal"><?= htmlspecialchars($ap[0], ENT_QUOTES, 'UTF-8') ?></span>
                                                        </button>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Multi-City Second Leg (Hidden unless Multi-city selected) -->
                                    <div data-multicity hidden class="mt-3.5 grid grid-cols-2 gap-2.5 rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-3">
                                        <div>
                                            <label for="tv-from2" class="block text-[10px] font-semibold uppercase tracking-wider text-soft">Leg 2 From (IATA)</label>
                                            <input id="tv-from2" name="from2" maxlength="3" placeholder="e.g. LHR" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold uppercase text-dark focus:border-royal focus:outline-none">
                                        </div>
                                        <div>
                                            <label for="tv-to2" class="block text-[10px] font-semibold uppercase tracking-wider text-soft">Leg 2 To (IATA)</label>
                                            <input id="tv-to2" name="to2" maxlength="3" placeholder="e.g. CDG" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold uppercase text-dark focus:border-royal focus:outline-none">
                                        </div>
                                    </div>

                                    <!-- Reference-Style 3-Column Pill Tray: Depart | Return | Class -->
                                    <div class="mt-4 grid grid-cols-1 gap-3 rounded-2xl border border-slate-100 bg-[#F8FAFC] p-3.5 sm:grid-cols-3">
                                        <div>
                                            <label for="tv-depart" class="block text-[11px] font-medium text-soft">Depart</label>
                                            <input
                                                id="tv-depart"
                                                type="date"
                                                name="depart"
                                                min="<?= $todayIso ?>"
                                                value="<?= $departDefault ?>"
                                                required
                                                class="mt-1 w-full cursor-pointer bg-transparent text-xs font-semibold text-dark focus:outline-none">
                                        </div>

                                        <div data-flight-return-wrap class="border-t border-slate-200/70 pt-2.5 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-3">
                                            <label for="tv-return" class="block text-[11px] font-medium text-soft">Return</label>
                                            <input
                                                id="tv-return"
                                                type="date"
                                                name="return"
                                                min="<?= $todayIso ?>"
                                                value="<?= $returnDefault ?>"
                                                required
                                                class="mt-1 w-full cursor-pointer bg-transparent text-xs font-semibold text-dark focus:outline-none">
                                        </div>

                                        <!-- Custom Cabin Class Dropdown -->
                                        <div class="relative border-t border-slate-200/70 pt-2.5 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-3" data-tv-dropdown="cabin">
                                            <input type="hidden" name="cabin" value="economy" data-cabin-input>
                                            <span class="block text-[11px] font-medium text-soft">Class</span>
                                            <button
                                                type="button"
                                                data-tv-trigger
                                                aria-expanded="false"
                                                class="group/cb mt-1 flex w-full cursor-pointer items-center justify-between gap-1 text-left text-xs font-medium text-dark">
                                                <span data-cabin-label class="truncate">Economy</span>
                                                <i class="ri-arrow-down-s-line shrink-0 text-sm text-soft transition-transform group-aria-expanded/cb:rotate-180"></i>
                                            </button>

                                            <div data-tv-menu hidden class="absolute right-0 bottom-full z-50 mb-2 w-48 rounded-2xl border border-slate-200/90 bg-white p-1.5 shadow-[0_20px_50px_-12px_rgba(8,31,92,0.25)]">
                                                <?php foreach (['economy' => 'Economy', 'premium' => 'Premium economy', 'business' => 'Business', 'first' => 'First'] as $cv => $cl): ?>
                                                    <button
                                                        type="button"
                                                        data-cabin-opt="<?= $cv ?>"
                                                        data-label="<?= $cl ?>"
                                                        class="flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-left text-xs font-medium transition-colors hover:bg-slate-50 <?= $cv === 'economy' ? 'bg-royal/[0.06] font-semibold text-royal' : 'text-dark' ?>">
                                                        <span><?= $cl ?></span>
                                                        <i class="ri-check-line text-sm text-royal <?= $cv === 'economy' ? '' : 'opacity-0' ?>" data-check></i>
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <input type="hidden" name="adults" value="1">

                                    <button type="submit" class="btn-primary mt-4 w-full cursor-pointer">
                                        <i class="ri-search-line text-sm leading-none"></i>
                                        <span>Search flights</span>
                                    </button>
                                </form>

                                <!-- ================= HOTELS TAB PANEL ================= -->
                                <form
                                    id="tv-panel-hotels"
                                    role="tabpanel"
                                    aria-labelledby="tv-tab-hotels"
                                    data-travel-panel="hotels"
                                    hidden
                                    action="#hotels-results"
                                    method="get">
                                    <!-- Custom Destination City Picker Header -->
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="relative min-w-0 flex-1" data-tv-dropdown="hotel-city">
                                            <input type="hidden" name="city" value="Dubai" data-city-input>
                                            <span class="block text-[11px] font-medium text-soft">Destination</span>
                                            <button
                                                type="button"
                                                data-tv-trigger
                                                aria-expanded="false"
                                                class="group/ct mt-0.5 inline-flex max-w-full cursor-pointer items-center gap-2 rounded-2xl py-1 pr-3 -ml-2 pl-2 text-left transition-colors hover:bg-slate-50">
                                                <span data-city-label class="truncate font-heading text-2xl font-semibold tracking-tight text-dark sm:text-3xl">Dubai</span>
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-soft transition-transform group-aria-expanded/ct:rotate-180">
                                                    <i class="ri-arrow-down-s-line text-base leading-none"></i>
                                                </span>
                                            </button>
                                            <span class="block text-xs font-medium text-soft">Verified stays · Pay in your currency</span>

                                            <!-- Upward Floating City Dropdown -->
                                            <div data-tv-menu hidden class="absolute bottom-full left-0 z-50 mb-2 w-64 overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-1.5 shadow-[0_20px_50px_-12px_rgba(8,31,92,0.28)]">
                                                <div class="max-h-56 overflow-y-auto">
                                                    <?php foreach ($travelCities as $city): ?>
                                                        <?php $isDefaultCity = ($city === 'Dubai'); ?>
                                                        <button
                                                            type="button"
                                                            data-city-opt="<?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?>"
                                                            class="flex w-full cursor-pointer items-center justify-between rounded-xl px-3 py-2 text-left text-xs font-medium transition-colors hover:bg-slate-50 <?= $isDefaultCity ? 'bg-royal/[0.06] font-semibold text-royal' : 'text-dark' ?>">
                                                            <span class="inline-flex items-center gap-2">
                                                                <i class="ri-map-pin-2-line text-sm text-brand-orange"></i>
                                                                <span><?= htmlspecialchars($city, ENT_QUOTES, 'UTF-8') ?></span>
                                                            </span>
                                                            <i class="ri-check-line text-sm text-royal <?= $isDefaultCity ? '' : 'opacity-0' ?>" data-check></i>
                                                        </button>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex shrink-0 flex-col items-end gap-1">
                                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-dark text-white shadow-sm">
                                                <i class="ri-hotel-bed-line text-base leading-none"></i>
                                            </span>
                                            <span data-hotel-nights class="rounded-full bg-royal/[0.07] px-2.5 py-0.5 text-[11px] font-semibold text-royal">3 nights</span>
                                        </div>
                                    </div>

                                    <!-- Reference-Style 3-Column Pill Tray: Check-in | Check-out | Rooms & Guests -->
                                    <div class="mt-4 grid grid-cols-1 gap-3 rounded-2xl border border-slate-100 bg-[#F8FAFC] p-3.5 sm:grid-cols-3">
                                        <div>
                                            <label for="tv-checkin" class="block text-[11px] font-medium text-soft">Check-in</label>
                                            <input
                                                id="tv-checkin"
                                                type="date"
                                                name="checkin"
                                                min="<?= $todayIso ?>"
                                                value="<?= $departDefault ?>"
                                                required
                                                class="mt-1 w-full cursor-pointer bg-transparent text-xs font-semibold text-dark focus:outline-none">
                                        </div>

                                        <div class="border-t border-slate-200/70 pt-2.5 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-3">
                                            <label for="tv-checkout" class="block text-[11px] font-medium text-soft">Check-out</label>
                                            <input
                                                id="tv-checkout"
                                                type="date"
                                                name="checkout"
                                                min="<?= $todayIso ?>"
                                                value="<?= $checkoutDefault ?>"
                                                required
                                                class="mt-1 w-full cursor-pointer bg-transparent text-xs font-semibold text-dark focus:outline-none">
                                        </div>

                                        <!-- Custom Rooms & Guests Stepper Popover -->
                                        <div class="relative border-t border-slate-200/70 pt-2.5 sm:border-t-0 sm:border-l sm:pt-0 sm:pl-3" data-tv-dropdown="guests">
                                            <input type="hidden" name="rooms" value="1" data-rooms-input>
                                            <input type="hidden" name="guests" value="2" data-guests-input>
                                            <span class="block text-[11px] font-medium text-soft">Rooms &amp; Guests</span>
                                            <button
                                                type="button"
                                                data-tv-trigger
                                                aria-expanded="false"
                                                class="group/rg mt-1 flex w-full cursor-pointer items-center justify-between gap-1 text-left text-xs font-medium text-dark">
                                                <span data-rg-summary class="truncate">1 room · 2 guests</span>
                                                <i class="ri-arrow-down-s-line shrink-0 text-sm text-soft transition-transform group-aria-expanded/rg:rotate-180"></i>
                                            </button>

                                            <div data-tv-menu hidden class="absolute right-0 bottom-full z-50 mb-2 w-60 rounded-2xl border border-slate-200/90 bg-white p-4 shadow-[0_20px_50px_-12px_rgba(8,31,92,0.28)]">
                                                <!-- Rooms Stepper -->
                                                <div class="flex items-center justify-between">
                                                    <div>
                                                        <span class="block text-xs font-semibold text-dark">Rooms</span>
                                                        <span class="block text-[10px] text-soft">Max 5 rooms</span>
                                                    </div>
                                                    <div class="flex items-center gap-2.5">
                                                        <button type="button" data-step-target="rooms" data-step="-1" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-slate-200 text-dark transition hover:border-royal hover:text-royal">
                                                            <i class="ri-subtract-line text-xs"></i>
                                                        </button>
                                                        <span data-rooms-val class="w-4 text-center text-xs font-bold text-dark">1</span>
                                                        <button type="button" data-step-target="rooms" data-step="1" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-slate-200 text-dark transition hover:border-royal hover:text-royal">
                                                            <i class="ri-add-line text-xs"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Guests Stepper -->
                                                <div class="mt-3.5 flex items-center justify-between   pt-3.5">
                                                    <div>
                                                        <span class="block text-xs font-semibold text-dark">Guests</span>
                                                        <span class="block text-[10px] text-soft">Adults &amp; children</span>
                                                    </div>
                                                    <div class="flex items-center gap-2.5">
                                                        <button type="button" data-step-target="guests" data-step="-1" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-slate-200 text-dark transition hover:border-royal hover:text-royal">
                                                            <i class="ri-subtract-line text-xs"></i>
                                                        </button>
                                                        <span data-guests-val class="w-4 text-center text-xs font-bold text-dark">2</span>
                                                        <button type="button" data-step-target="guests" data-step="1" class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-slate-200 text-dark transition hover:border-royal hover:text-royal">
                                                            <i class="ri-add-line text-xs"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-primary mt-4 w-full cursor-pointer">
                                        <i class="ri-search-line text-sm leading-none"></i>
                                        <span>Search hotels</span>
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php
        // Exact 5 bill categories from core/data/catalogue.php ($billCategories)
        // Drop your images into app/assets/images/bills/ using the filenames below.
        $billCards = [
            [
                'slug' => 'electricity',
                'name' => 'Electricity',
                'note' => 'Prepaid tokens & postpaid',
                'icon' => 'ri-flashlight-line',
                'image' => 'https://i.pinimg.com/736x/21/34/84/2134841133536366a64a1691f794668f.jpg',
                'fallback' => 'from-[#0B2265] via-[#133288] to-[#081538]',
            ],
            [
                'slug' => 'cable-tv',
                'name' => 'Cable television',
                'note' => 'Instant bouquet renewal',
                'icon' => 'ri-tv-line',
                'image' => 'https://i.pinimg.com/736x/6f/bd/72/6fbd7252404b743244efd395df66aaa0.jpg',
                'fallback' => 'from-[#1E1B4B] via-[#312E81] to-[#0F172A]',
            ],
            [
                'slug' => 'internet',
                'name' => 'Internet subscriptions',
                'note' => 'Fibre & home broadband',
                'icon' => 'ri-wifi-line',
                'image' => 'https://i.pinimg.com/1200x/1b/04/49/1b0449a4e2128cb8375821342981e54a.jpg',
                'fallback' => 'from-[#0C4A6E] via-[#0369A1] to-[#082F49]',
            ],
            [
                'slug' => 'water',
                'name' => 'Water bills',
                'note' => 'Municipal water utilities',
                'icon' => 'ri-drop-line',
                'image' => 'https://i.pinimg.com/1200x/0b/14/e1/0b14e15a08c0b1ffeb213fb814159965.jpg',
                'fallback' => 'from-[#134E4A] via-[#0F766E] to-[#042F2E]',
            ],
            [
                'slug' => 'other',
                'name' => 'Other supported bills',
                'note' => 'Levies & local services',
                'icon' => 'ri-bill-line',
                'image' => 'https://i.pinimg.com/736x/3b/0e/b3/3b0eb399da2729b2d286ecccbefee5a3.jpg',
                'fallback' => 'from-[#292524] via-[#44403C] to-[#1C1917]',
            ],
        ];
        ?>

        <!-- Bills & Utilities Section -->
        <section id="bills" class="relative z-10 w-full   bg-[#FAF8F5] py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Section Header -->
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-bill-line text-sm text-brand-orange"></i>
                            <span>Bills</span>
                        </span>

                        <h2 class="section-title">
                            Pay household bills without the queue
                        </h2>
                    </div>

                    <div class="flex flex-col items-start gap-4 lg:items-end" data-aos="fade-up" data-aos-delay="100">
                        <p class="section-lead max-w-md lg:text-right">
                            We confirm the account name with the biller before you pay, and you get a token or receipt every time.
                        </p>
                        <a href="#pay-bills" class="group btn-primary">
                            <span>Pay bills</span>
                            <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </div>

                <!-- 5 Editorial Image Cards -->
                <div class="mobile-card-row mt-12 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <?php foreach ($billCards as $index => $bill): ?>
                        <div data-aos="fade-up" data-aos-delay="<?= $index * 70 ?>" class="flex">
                            <a
                                href="#bills-<?= htmlspecialchars($bill['slug'], ENT_QUOTES, 'UTF-8') ?>"
                                class="group relative flex h-[320px] w-full flex-col justify-between overflow-hidden rounded-[24px] bg-gradient-to-br p-5 text-white shadow-[0_14px_34px_-14px_rgba(8,31,92,0.28)] transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] hover:-translate-y-1.5 hover:shadow-[0_24px_48px_-14px_rgba(8,31,92,0.38)] sm:h-[360px] <?= $bill['fallback'] ?>">
                                <!-- Full-Bleed Background Image (gracefully falls back to gradient until image is added) -->
                                <img
                                    src="<?= htmlspecialchars($bill['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($bill['name'], ENT_QUOTES, 'UTF-8') ?>"
                                    onerror="this.style.display='none'"
                                    class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105"
                                    loading="lazy">

                                <!-- Bottom Scrim for Sharp Text Legibility Over Any Photo -->
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/30 to-slate-950/15 transition-opacity duration-500 group-hover:from-slate-950/90"></div>

                                <!-- Top Row: Category Icon + Action Arrow -->
                                <div class="relative z-10 flex items-center justify-between">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/15 text-white backdrop-blur-md">
                                        <i class="<?= htmlspecialchars($bill['icon'], ENT_QUOTES, 'UTF-8') ?> text-lg leading-none"></i>
                                    </span>

                                    <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white backdrop-blur-md transition-all duration-300 group-hover:border-brand-orange group-hover:bg-brand-orange group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                                        <i class="ri-arrow-right-up-line text-base leading-none"></i>
                                    </span>
                                </div>

                                <!-- Bottom Content: Title & Short Descriptor -->
                                <div class="relative z-10">
                                    <h3 class="font-heading text-lg font-semibold leading-snug tracking-[-0.015em] text-white">
                                        <?= htmlspecialchars($bill['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="mt-1 text-xs font-medium text-white/80">
                                        <?= htmlspecialchars($bill['note'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>

        <?php
        // Real Situations / Moments (3 original stories from core/views/public/home.php + 4th agent story)
        $moments = [
            [
                'num' => '01',
                'tag' => 'Travel eSIM',
                'title' => 'A traveller',
                'story' => 'Touches down in Paris and opens maps and messages before passport control, using an eSIM installed the night before without hunting for a local SIM kiosk.',
                'cta' => 'Travel eSIM',
                'href' => '#esim',
                'icon' => 'ri-sim-card-2-line',
                'image' => '../assets/img/media/happy-traveller.webp',
            ],
            [
                'num' => '02',
                'tag' => 'International airtime',
                'title' => 'A daughter in London',
                'story' => 'Tops up her mother\'s phone in Accra on the first of every month. She sees the confirmed network and exact amount received before paying, and it arrives in seconds.',
                'cta' => 'International airtime',
                'href' => '#airtime',
                'icon' => 'ri-smartphone-line',
                'image' => '../assets/img/media/happy-customer.webp',
            ],
            [
                'num' => '03',
                'tag' => 'Corporate rewards',
                'title' => 'A team lead',
                'story' => 'Sends 40 gift cards to staff after a record quarter. Finance approves the batch in one click, and every employee receives a card that works in their country the same day.',
                'cta' => 'Corporate rewards',
                'href' => '#gift-cards',
                'icon' => 'ri-gift-2-line',
                'image' => '../assets/img/media/cta-wide.webp',
            ],
            [
                'num' => '04',
                'tag' => 'Agent workspace',
                'title' => 'A neighbourhood shop',
                'story' => 'Sells airtime, data bundles, gift cards, and electricity tokens to walk-in customers from one float, with commission tracked automatically on every receipt.',
                'cta' => 'Become an agent',
                'href' => '#agents',
                'icon' => 'ri-store-2-line',
                'image' => '../assets/img/media/phone-hand.webp',
            ],
        ];
        ?>

        <!-- Real Situations / Moments Section (Framed #0F0F0F 32px Rounded Dark Shell) -->
        <section id="moments" class="nv-dark-frame font-body">
            <div class="nv-dark-shell py-20 sm:py-28">
                <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-14">

                    <!-- Section Header (Wallet Reference Split) -->
                    <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end lg:gap-14">
                        <div class="max-w-xl" data-aos="fade-up">
                            <span class="eyebrow text-brand-orange">
                                <i class="ri-sparkling-2-line text-sm leading-none"></i>
                                <span>Real situations</span>
                            </span>

                            <h2 class="section-title text-white">
                                Made for the moments that matter
                            </h2>
                        </div>

                        <p class="section-lead max-w-md text-left" data-aos="fade-up" data-aos-delay="100">
                            Hover or tap any story to see how people and teams use NESVRA across borders every day.
                        </p>
                    </div>

                <!-- 4 Horizontal Expanding Accordion Cards -->
                <div
                    data-moments-accordion
                    class="mt-12 flex flex-col gap-3.5 lg:flex-row"
                    data-aos="fade-up"
                    data-aos-delay="120">
                    <?php foreach ($moments as $i => $m): ?>
                        <article
                            data-moment-card
                            data-moment-index="<?= $i ?>"
                            tabindex="0"
                            class="moment-card group border border-white/10 bg-slate-900<?= $i === 0 ? ' is-active is-playing' : '' ?>">
                            <!-- Full-Bleed Editorial Photo -->
                            <img
                                src="<?= htmlspecialchars($m['image'], ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($m['title'], ENT_QUOTES, 'UTF-8') ?>"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105"
                                loading="lazy">

                            <!-- Cinematic Dark Gradient Overlay -->
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/25 transition-opacity duration-500"></div>

                            <!-- Collapsed State Label (Mobile horizontal bar / Desktop vertical strip) -->
                            <div class="moment-collapsed absolute inset-0 z-10 flex items-center justify-between px-5 lg:flex-col lg:items-center lg:justify-between lg:px-0 lg:py-6">
                                <span class="font-heading text-sm font-semibold tracking-widest text-brand-orange">
                                    <?= htmlspecialchars($m['num'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="moment-vertical-label font-heading text-base font-semibold tracking-tight text-white/95 lg:text-lg">
                                    <?= htmlspecialchars($m['title'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <span class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-md">
                                    <i class="<?= htmlspecialchars($m['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
                                </span>
                            </div>

                            <!-- Expanded Spotlight Content -->
                            <div class="moment-body absolute inset-0 z-20 flex flex-col justify-between p-6 sm:p-8">
                                <!-- Top Pill Bar -->
                                <div class="flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/35 px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.14em] text-white backdrop-blur-md">
                                        <i class="<?= htmlspecialchars($m['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm text-brand-orange"></i>
                                        <span><?= htmlspecialchars($m['tag'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </span>

                                    <span class="font-heading text-sm font-semibold tracking-widest text-white/70">
                                        <?= htmlspecialchars($m['num'], ENT_QUOTES, 'UTF-8') ?> / 04
                                    </span>
                                </div>

                                <!-- Bottom Story & CTA -->
                                <div class="max-w-lg">
                                    <h3 class="font-heading text-2xl font-semibold leading-tight tracking-[-0.02em] text-white sm:text-3xl">
                                        <?= htmlspecialchars($m['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <p class="mt-3 text-sm leading-relaxed text-slate-200/95 sm:text-base">
                                        <?= htmlspecialchars($m['story'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <div class="mt-6">
                                        <a
                                            href="<?= htmlspecialchars($m['href'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="group btn-primary">
                                            <span><?= htmlspecialchars($m['cta'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <i class="ri-arrow-right-s-line"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                </div>
            </div>
        </section>

        <?php
        // Interactive data for Why People Choose NESVRA (Framer-style Animated Bento Grid)
        // Hub coordinates mapped to the 1232x596 dotted world map
        $mapHubs = [
            ['id' => 'dubai',   'city' => 'Dubai',    'detail' => 'UAE 5 GB eSIM · 2s',       'x' => 778, 'y' => 264],
            ['id' => 'london',  'city' => 'London',   'detail' => '£40 Gift card · 3s',       'x' => 592, 'y' => 166],
            ['id' => 'accra',   'city' => 'Accra',    'detail' => '$15 Airtime sent · 2s',    'x' => 584, 'y' => 332],
            ['id' => 'lagos',   'city' => 'Lagos',    'detail' => '10 GB Data bundle · 4s',   'x' => 606, 'y' => 330],
            ['id' => 'newyork', 'city' => 'New York', 'detail' => '$50 Steam code · 1s',      'x' => 328, 'y' => 204],
            ['id' => 'tokyo',   'city' => 'Tokyo',    'detail' => 'Japan 10 GB eSIM · 3s',    'x' => 1044, 'y' => 222],
        ];

        $noSurpriseItems = [
            [
                'tab' => 'eSIM',
                'icon' => 'ri-sim-card-2-fill',
                'name' => 'Europe 10 GB eSIM',
                'region' => '32 European countries',
                'price' => '$24.00',
                'fee' => '$0.00',
                'total' => '$24.00',
            ],
            [
                'tab' => 'Gift card',
                'icon' => 'ri-gift-2-fill',
                'name' => 'Amazon Gift Card',
                'region' => 'United States store',
                'price' => '$50.00',
                'fee' => '$0.00',
                'total' => '$50.00',
            ],
            [
                'tab' => 'Airtime',
                'icon' => 'ri-smartphone-fill',
                'name' => 'MTN Ghana Top-up',
                'region' => 'Ghana (+233) · GHS 230',
                'price' => '$15.00',
                'fee' => '$0.00',
                'total' => '$15.00',
            ],
            [
                'tab' => 'Gaming',
                'icon' => 'ri-gamepad-fill',
                'name' => 'Steam Wallet Code',
                'region' => 'Global account',
                'price' => '$20.00',
                'fee' => '$0.00',
                'total' => '$20.00',
            ],
        ];

        $deliveryFeed = [
            ['icon' => 'ri-sim-card-2-fill',  'title' => 'Europe 10 GB eSIM', 'sub' => 'QR code in account & email', 'tag' => '2s ago'],
            ['icon' => 'ri-smartphone-fill',  'title' => 'MTN Airtime +233',  'sub' => 'Network confirmed · Accra',  'tag' => '4s ago'],
            ['icon' => 'ri-netflix-fill',     'title' => 'Netflix Gift Card', 'sub' => 'Digital code delivered',     'tag' => '1s ago'],
        ];

        $accountVaultTabs = [
            [
                'key' => 'esims',
                'label' => 'eSIMs',
                'icon' => 'ri-sim-card-2-line',
                'items' => [
                    ['icon' => 'ri-sim-card-2-fill', 'title' => 'Europe 10 GB', 'sub' => 'Active · 7.4 GB remaining', 'pill' => 'QR Ready'],
                    ['icon' => 'ri-global-line',     'title' => 'UAE 3 GB Plan', 'sub' => '7 days · Install before flight', 'pill' => 'Saved'],
                ],
            ],
            [
                'key' => 'codes',
                'label' => 'Codes',
                'icon' => 'ri-key-2-line',
                'items' => [
                    ['icon' => 'ri-netflix-fill', 'title' => 'Netflix Card · $30', 'sub' => 'PIN: ••••-94K2-88PL', 'pill' => 'Copy'],
                    ['icon' => 'ri-steam-fill',   'title' => 'Steam Wallet · $20', 'sub' => 'KEY: ••••-31M9-70QA', 'pill' => 'Copy'],
                ],
            ],
            [
                'key' => 'receipts',
                'label' => 'Receipts',
                'icon' => 'ri-file-list-3-line',
                'items' => [
                    ['icon' => 'ri-file-pdf-2-line', 'title' => 'Order #NV-84920', 'sub' => '14 Dec · Paid $24.00', 'pill' => 'PDF'],
                    ['icon' => 'ri-file-pdf-2-line', 'title' => 'Order #NV-84711', 'sub' => '02 Dec · Paid $15.00', 'pill' => 'PDF'],
                ],
            ],
            [
                'key' => 'numbers',
                'label' => 'Numbers',
                'icon' => 'ri-contacts-book-2-line',
                'items' => [
                    ['icon' => 'ri-user-heart-line', 'title' => 'Mum · Accra',       'sub' => '+233 24 ••• 9104 · MTN', 'pill' => '1-tap'],
                    ['icon' => 'ri-flashlight-line', 'title' => 'Home Meter · Lagos', 'sub' => '4501 ••• 882 · Prepaid', 'pill' => '1-tap'],
                ],
            ],
        ];
        ?>

        <!-- Why People Choose NESVRA (Framer-Style Animated & Reactive Bento Showcase) -->
        <section id="benefits" class="relative z-10 w-full bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

                <!-- Section Header -->
                <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <span class="eyebrow justify-center">
                        <i class="ri-shield-star-line text-sm text-brand-orange"></i>
                        <span>Built for everyday reliability</span>
                    </span>

                    <h2 class="section-title">
                        Why people choose NESVRA
                    </h2>

                    <p class="section-lead mx-auto mt-4 max-w-xl">
                        Clear pricing, fast digital fulfilment, and account security designed for modern cross-border life.
                    </p>
                </div>

                <!-- 12-Column Framer Bento Grid -->
                <div class="mt-14 grid grid-cols-1 gap-5 lg:grid-cols-12">

                    <!-- =========================================================
                         1. WIDE CARD (6 cols): Built for cross-border life (Interactive Dotted World Map)
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-bento-map
                        class="bento-card flex flex-col justify-between p-6 sm:p-8 lg:col-span-6 ">
                        <!-- Interactive Dotted World Map Canvas -->
                        <div class="relative mx-auto flex h-60 w-full items-center justify-center sm:h-68">
                            <div class="relative aspect-[1232/596] w-full">
                                <!-- Dotted World Map Image (Framer Dot-Matrix Projection, Royal-Slate Tinted) -->
                                <img
                                    src="https://framerusercontent.com/images/Nn0nCQtNvEzBqPco5LgVGrM.png?width=1232&amp;height=596"
                                    onerror="this.onerror=null;this.src='../assets/img/illustrations/world-dots.svg';"
                                    alt="Global cross-border coverage map"
                                    class="pointer-events-none h-full w-full object-contain opacity-90 hue-rotate-[38deg] saturate-90 select-none"
                                    loading="lazy">

                                <!-- Animated Transfer Arcs & Interactive City Pins (SVG 1232x596) -->
                                <svg
                                    viewBox="0 0 1232 596"
                                    class=" absolute inset-0 h-full w-full overflow-visible"
                                    fill="none">
                                    <!-- Static Base Arcs -->
                                    <g stroke="#081F5C" stroke-opacity="0.22" stroke-width="2">
                                        <path id="arc-ny-lon" d="M328 204 Q 460 70 592 166" />
                                        <path id="arc-lon-dxb" d="M592 166 Q 695 105 778 264" />
                                        <path id="arc-lon-acc" d="M592 166 Q 540 250 584 332" />
                                        <path id="arc-dxb-tok" d="M778 264 Q 920 115 1044 222" />
                                        <path id="arc-ny-acc" d="M328 204 Q 455 180 584 332" />
                                        <path id="arc-lag-dxb" d="M606 330 Q 700 245 778 264" />
                                        <path d="M210 232 Q 280 140 328 204" />
                                        <path d="M402 418 Q 500 320 584 332" />
                                    </g>

                                    <!-- Animated Glowing Light Pulses Traveling Along Arcs -->
                                    <g stroke="#2563FF" stroke-width="2.6" stroke-linecap="round">
                                        <path class="bento-arc-pulse" d="M328 204 Q 460 70 592 166" />
                                        <path class="bento-arc-pulse bento-arc-pulse--d2" d="M592 166 Q 695 105 778 264" />
                                        <path class="bento-arc-pulse bento-arc-pulse--d3" d="M592 166 Q 540 250 584 332" />
                                        <path class="bento-arc-pulse bento-arc-pulse--d2" d="M778 264 Q 920 115 1044 222" />
                                    </g>

                                    <!-- Passive Secondary Pins -->
                                    <g fill="#FFFFFF" stroke="#081F5C" stroke-width="3">
                                        <circle cx="210" cy="232" r="6.5" />
                                        <circle cx="402" cy="418" r="6.5" />
                                        <circle cx="672" cy="454" r="6.5" />
                                        <circle cx="1058" cy="396" r="6.5" />
                                    </g>

                                    <!-- Interactive Hub Pins -->
                                    <?php foreach ($mapHubs as $hi => $hub): ?>
                                        <g
                                            data-map-pin="<?= $hi ?>"
                                            data-city="<?= htmlspecialchars($hub['city'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-detail="<?= htmlspecialchars($hub['detail'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-xp="<?= round(($hub['x'] / 1232) * 100, 2) ?>"
                                            data-yp="<?= round(($hub['y'] / 596) * 100, 2) ?>"
                                            class="cursor-pointer">
                                            <!-- Invisible Larger Hit Target -->
                                            <circle cx="<?= $hub['x'] ?>" cy="<?= $hub['y'] ?>" r="22" fill="transparent" />
                                            <!-- Expanding Ripple (Visible when active) -->
                                            <circle
                                                data-pin-ripple
                                                cx="<?= $hub['x'] ?>"
                                                cy="<?= $hub['y'] ?>"
                                                r="10"
                                                fill="#2563FF"
                                                class="bento-pin-ripple <?= $hi === 0 ? '' : 'hidden' ?>" />
                                            <!-- Core Pin -->
                                            <circle
                                                data-pin-dot
                                                cx="<?= $hub['x'] ?>"
                                                cy="<?= $hub['y'] ?>"
                                                r="<?= $hi === 0 ? '9' : '7' ?>"
                                                fill="<?= $hi === 0 ? '#081F5C' : '#FFFFFF' ?>"
                                                stroke="#081F5C"
                                                stroke-width="3" />
                                        </g>
                                    <?php endforeach; ?>
                                </svg>

                                <!-- Floating Live City Activity Pill (Snaps to Active Pin) -->
                                <div
                                    data-map-tooltip
                                    style="left: 63.15%; top: 44.3%;"
                                    class="pointer-events-none absolute z-20 -translate-x-1/2 -translate-y-[125%] rounded-2xl border border-slate-200/80 bg-white px-3.5 py-2 shadow-[0_12px_28px_-6px_rgba(8,31,92,0.18)] transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
                                    <p data-map-city class="text-xs font-bold leading-tight text-dark">Dubai</p>
                                    <p data-map-detail class="mt-0.5 whitespace-nowrap text-[11px] font-medium text-soft">UAE 5 GB eSIM · 2s</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                                Built for cross-border life
                            </h3>
                            <p class="mt-2 max-w-md text-sm leading-relaxed text-soft">
                                Buy for people in other countries, in the currency you choose to view.
                            </p>
                        </div>
                    </article>

                    <!-- =========================================================
                         2. WIDE CARD (6 cols): No surprises (Interactive Upfront Checkout Breakdown)
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-aos-delay="80"
                        data-bento-pricing
                        class="bento-card flex flex-col justify-between p-6 sm:p-8 lg:col-span-6">
                        <div class="flex h-60 w-full flex-col justify-between sm:h-68">
                            <!-- Interactive Product Switcher Pills -->
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-[#F3F5F9] p-1 ring-1 ring-slate-200/60">
                                    <?php foreach ($noSurpriseItems as $pi => $item): ?>
                                        <button
                                            type="button"
                                            data-price-tab="<?= $pi ?>"
                                            data-icon="<?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-name="<?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-region="<?= htmlspecialchars($item['region'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-price="<?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-fee="<?= htmlspecialchars($item['fee'], ENT_QUOTES, 'UTF-8') ?>"
                                            data-total="<?= htmlspecialchars($item['total'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-semibold transition-all duration-300 <?= $pi === 0 ? 'bg-white text-royal shadow-xs' : 'text-soft hover:text-dark' ?>">
                                            <?= htmlspecialchars($item['tab'], ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>

                                <span class="hidden items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 sm:inline-flex">
                                    <i class="ri-shield-check-fill text-xs text-emerald-500"></i>
                                    <span>Before you pay</span>
                                </span>
                            </div>

                            <!-- Floating Checkout Transparency Card -->
                            <div data-price-card class="mx-auto w-full max-w-[460px] rounded-2xl border border-slate-200/80 bg-white p-4 shadow-[0_16px_38px_-12px_rgba(8,31,92,0.13)] transition-all duration-300 sm:p-5">
                                <!-- Top Row: Product + Explicit Region Badge -->
                                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-royal text-white">
                                            <i data-price-icon class="ri-sim-card-2-fill text-base leading-none"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p data-price-name class="truncate text-sm font-bold text-dark">Europe 10 GB eSIM</p>
                                            <p class="mt-0.5 inline-flex items-center gap-1 text-xs font-medium text-soft">
                                                <i class="ri-earth-line text-xs text-electric"></i>
                                                <span data-price-region class="truncate">32 European countries</span>
                                            </p>
                                        </div>
                                    </div>

                                    <span class="shrink-0 rounded-full bg-[#F5F6F9] px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-royal">
                                        Region checked
                                    </span>
                                </div>

                                <!-- Line Items: Price + $0.00 Fee + Exact Total -->
                                <div class="mt-3.5 space-y-2 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-soft">Product price</span>
                                        <span data-price-sub class="font-semibold text-dark">$24.00</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-soft">Service &amp; hidden fees</span>
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-600">
                                            <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">Zero markup</span>
                                            <span data-price-fee>$0.00</span>
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-dashed border-slate-200 pt-2.5">
                                        <span class="font-semibold text-dark">Exact total you pay</span>
                                        <span data-price-total class="font-heading text-lg font-semibold tracking-tight text-royal">$24.00</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                                No surprises
                            </h3>
                            <p class="mt-2 max-w-md text-sm leading-relaxed text-soft">
                                The full price, any fee and the region are shown before you pay.
                            </p>
                        </div>
                    </article>

                    <!-- =========================================================
                         3. TALL CARD (4 cols): Fast digital delivery (Live Cycling 3-Card Feed Stack)
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-bento-stack
                        class="bento-card flex flex-col justify-between p-6 sm:p-8 lg:col-span-4">
                        <div class="relative flex h-64 w-full items-center justify-center">
                            <?php foreach ($deliveryFeed as $di => $tx): ?>
                                <?php $isFront = ($di === 2); ?>
                                <div
                                    data-tx-card
                                    data-pos="<?= $di ?>"
                                    class="bento-tx-item absolute w-full max-w-[295px] cursor-pointer rounded-2xl border border-slate-200/80 bg-white px-4 py-3.5">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <span
                                                data-tx-badge
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl transition-colors duration-500 <?= $isFront ? 'bg-royal text-white' : 'bg-[#DCE6F9] text-royal/70' ?>">
                                                <i class="<?= htmlspecialchars($tx['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-xs font-bold text-dark"><?= htmlspecialchars($tx['title'], ENT_QUOTES, 'UTF-8') ?></p>
                                                <p class="mt-0.5 truncate text-[11px] text-soft"><?= htmlspecialchars($tx['sub'], ENT_QUOTES, 'UTF-8') ?></p>
                                            </div>
                                        </div>
                                        <span
                                            data-tx-time
                                            class="shrink-0 text-xs font-bold transition-colors duration-500 <?= $isFront ? 'text-brand-orange' : 'text-slate-400' ?>">
                                            <?= htmlspecialchars($tx['tag'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                                Fast digital delivery
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-soft">
                                Codes, recharges and eSIMs arrive by email and in your account once payment is confirmed.
                            </p>
                        </div>
                    </article>

                    <!-- =========================================================
                         4. TALL CARD (4 cols): Everything in one place (Interactive Unified Account Vault)
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-aos-delay="80"
                        data-bento-vault
                        class="bento-card flex flex-col justify-between p-6 sm:p-8 lg:col-span-4">
                        <div class="flex h-64 w-full flex-col justify-between">
                            <!-- 4 Unified Account Tabs: eSIMs | Codes | Receipts | Numbers -->
                            <div class="grid grid-cols-4 gap-1 rounded-2xl bg-[#F3F5F9] p-1 ring-1 ring-slate-200/60">
                                <?php foreach ($accountVaultTabs as $vi => $vtab): ?>
                                    <button
                                        type="button"
                                        data-vault-tab="<?= $vi ?>"
                                        class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-xl py-2 text-[11px] font-semibold transition-all duration-300 <?= $vi === 0 ? 'bg-white text-royal shadow-2xs' : 'text-soft hover:text-dark' ?>">
                                        <i class="<?= htmlspecialchars($vtab['icon'], ENT_QUOTES, 'UTF-8') ?> text-sm leading-none"></i>
                                        <span><?= htmlspecialchars($vtab['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <!-- Live Account Pocket Panels -->
                            <div class="relative flex-1 pt-3.5">
                                <?php foreach ($accountVaultTabs as $vi => $vtab): ?>
                                    <div
                                        data-vault-panel="<?= $vi ?>"
                                        class="space-y-2.5 transition-all duration-300 <?= $vi === 0 ? 'block' : 'hidden' ?>">
                                        <?php foreach ($vtab['items'] as $vItem): ?>
                                            <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-[0_10px_24px_-10px_rgba(8,31,92,0.12)]">
                                                <div class="flex min-w-0 items-center gap-3">
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-royal/[0.06] text-royal">
                                                        <i class="<?= htmlspecialchars($vItem['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <p class="truncate text-xs font-bold text-dark"><?= htmlspecialchars($vItem['title'], ENT_QUOTES, 'UTF-8') ?></p>
                                                        <p class="mt-0.5 truncate text-[11px] text-soft"><?= htmlspecialchars($vItem['sub'], ENT_QUOTES, 'UTF-8') ?></p>
                                                    </div>
                                                </div>
                                                <span class="shrink-0 rounded-full bg-[#F5F6F9] px-2.5 py-1 text-[10px] font-bold text-royal">
                                                    <?= htmlspecialchars($vItem['pill'], ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Single Account Footer Indicator -->
                            <div class="flex items-center justify-between text-[11px] text-soft">
                                <span class="inline-flex items-center gap-1.5 font-medium">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Synced to one NESVRA login</span>
                                </span>
                                <span class="font-semibold text-royal">All records</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                                Everything in one place
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-soft">
                                Orders, codes, receipts, eSIMs and saved numbers in one account.
                            </p>
                        </div>
                    </article>

                    <!-- =========================================================
                         5. TALL CARD (4 cols): Security you control (Concentric Radar Shield + Floating Pills)
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-aos-delay="160"
                        data-bento-security
                        class="bento-card flex flex-col justify-between p-6 sm:p-8 lg:col-span-4">
                        <div class="relative flex h-64 w-full items-center justify-center overflow-hidden">
                            <!-- Subtle Horizontal Crosshair Line -->
                            <div class="pointer-events-none absolute inset-x-4 top-1/2 h-px -translate-y-1/2 bg-slate-200/70"></div>

                            <!-- 3 Concentric Rings + Rotating Radar Sweep -->
                            <div class="pointer-events-none absolute h-60 w-60 rounded-full border border-slate-200/60"></div>
                            <div class="pointer-events-none absolute h-44 w-44 rounded-full border border-slate-200/90"></div>
                            <div class="bento-radar-sweep pointer-events-none absolute h-44 w-44 rounded-full" style="background: conic-gradient(from 0deg, rgba(37,99,255,0.12) 0deg, transparent 70deg);"></div>
                            <div class="pointer-events-none absolute h-28 w-28 rounded-full bg-royal/[0.04]"></div>

                            <!-- Center Hexagonal Royal Shield with Padlock -->
                            <div data-sec-shield class="relative z-10 flex h-20 w-20 items-center justify-center transition-transform duration-500">
                                <svg viewBox="0 0 80 88" class="h-full w-full drop-shadow-[0_12px_22px_rgba(8,31,92,0.24)]">
                                    <path d="M40 3 L74 22 V64 L40 85 L6 64 V22 Z" fill="#081F5C" />
                                </svg>
                                <i data-sec-icon class="ri-lock-fill absolute text-2xl text-white transition-transform duration-300"></i>
                            </div>

                            <!-- 3 Interactive Orbiting White Pill Badges -->
                            <button
                                type="button"
                                data-sec-pill="Passkeys verified on trusted device"
                                data-icon="ri-fingerprint-line"
                                class="bento-float-a absolute top-5 left-1/2 z-20 -translate-x-1/2 cursor-pointer rounded-full border border-slate-200/85 bg-white px-3.5 py-1 text-[11px] font-medium text-dark shadow-[0_8px_20px_-6px_rgba(8,31,92,0.16)] transition hover:border-royal hover:text-royal">
                                Passkeys
                            </button>

                            <button
                                type="button"
                                data-sec-pill="2-step code required before money moves"
                                data-icon="ri-shield-keyhole-fill"
                                class="bento-float-b absolute top-20 left-6 z-20 cursor-pointer rounded-full border border-slate-200/85 bg-white px-3.5 py-1 text-[11px] font-medium text-dark shadow-[0_8px_20px_-6px_rgba(8,31,92,0.16)] transition hover:border-royal hover:text-royal sm:left-8">
                                2-Step
                            </button>

                            <button
                                type="button"
                                data-sec-pill="Instant alert on every new sign-in"
                                data-icon="ri-notification-badge-fill"
                                class="bento-float-c absolute top-20 right-6 z-20 cursor-pointer rounded-full border border-slate-200/85 bg-white px-3.5 py-1 text-[11px] font-medium text-dark shadow-[0_8px_20px_-6px_rgba(8,31,92,0.16)] transition hover:border-royal hover:text-royal sm:right-8">
                                Alerts
                            </button>

                            <!-- Subtle Dynamic Caption Pill at Bottom of Radar -->
                            <span data-sec-status class="absolute bottom-2 z-20 rounded-full border border-slate-200/70 bg-slate-50 px-3 py-1 text-[10px] font-semibold text-soft">
                                Protected before money moves
                            </span>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-heading text-xl font-semibold tracking-[-0.02em] text-dark">
                                Security you control
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-soft">
                                2-step verification, passkeys, trusted devices and sign-in alerts.
                            </p>
                        </div>
                    </article>

                    <!-- =========================================================
                         6. TALLER FULL-WIDTH CONVERSATIONAL CARD (12 cols): Help when you need it
                         ========================================================= -->
                    <article
                        data-aos="fade-up"
                        data-bento-chat
                        class="bento-card grid min-h-[380px] grid-cols-1 items-center gap-8 p-7 sm:min-h-[430px] sm:p-11 lg:col-span-12 lg:grid-cols-12 lg:gap-12">
                        <!-- Left: Title, Copy & Clickable Live Prompts -->
                        <div class="flex h-full flex-col justify-between py-2 lg:col-span-5">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-orange/10 px-3 py-1 text-[11px] font-semibold text-brand-orange">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                                    <span>Rihana + Human Support</span>
                                </span>

                                <h3 class="mt-4 font-heading text-2xl font-semibold tracking-[-0.02em] text-dark sm:text-3xl">
                                    Help when you need it
                                </h3>

                                <p class="mt-3 max-w-md text-sm leading-relaxed text-soft sm:text-base">
                                    Rihana answers instantly with full context on your orders, codes, and eSIMs, and hands over to a live specialist whenever you need a person.
                                </p>
                            </div>

                            <div class="mt-7">
                                <p class="mb-2.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                    Try asking Rihana
                                </p>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        data-chat-prompt="Where is my eSIM QR code?"
                                        data-chat-reply="Your Europe 10 GB QR code is ready in My eSIMs and was emailed 14 seconds ago. Want step-by-step install help?"
                                        class="cursor-pointer rounded-full border border-royal bg-royal px-4 py-2 text-xs font-medium text-white transition">
                                        Where is my eSIM QR?
                                    </button>
                                    <button
                                        type="button"
                                        data-chat-prompt="Did my Accra airtime top-up arrive?"
                                        data-chat-reply="Confirmed by MTN Ghana at 09:41 UTC. +233 24 ••• 9104 received the full bundle and your receipt is saved."
                                        class="cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-medium text-dark transition hover:border-royal/40">
                                        Check my top-up
                                    </button>
                                    <button
                                        type="button"
                                        data-chat-prompt="Can I speak with a support agent?"
                                        data-chat-reply="Connecting you to a live specialist now with your order #NV-84920 attached so you will not have to repeat anything."
                                        class="cursor-pointer rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-medium text-dark transition hover:border-royal/40">
                                        Talk to a person
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Taller Live Animated Support Window -->
                        <div class="lg:col-span-7">
                            <div class="flex min-h-[300px] flex-col justify-between rounded-3xl border border-slate-200/80 bg-[#F7F9FC] p-5 sm:min-h-[340px] sm:p-7">
                                <!-- Support Window Header -->
                                <div class="flex items-center justify-between border-b border-slate-200/70 pb-4">
                                    <div class="flex items-center gap-3">
                                        <span class="relative flex h-10 w-10 items-center justify-center rounded-full bg-brand-orange text-white shadow-xs">
                                            <i class="ri-sparkling-2-fill text-sm"></i>
                                            <span class="absolute right-0 bottom-0 h-2.5 w-2.5 rounded-full border-2 border-[#F8F9FB] bg-emerald-500"></span>
                                        </span>
                                        <div>
                                            <p class="text-xs font-bold text-dark sm:text-sm">Rihana Support Assistant</p>
                                            <p class="text-[11px] font-medium text-soft">Instant answers · Live human handoff</p>
                                        </div>
                                    </div>

                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold text-emerald-700">
                                        Online 24/7
                                    </span>
                                </div>

                                <!-- Middle Conversation Area -->
                                <div class="my-5 space-y-4">
                                    <!-- Customer Message -->
                                    <div class="flex justify-end">
                                        <div data-chat-q class="max-w-sm rounded-2xl rounded-br-sm bg-white px-4 py-3 text-xs font-semibold text-dark shadow-2xs ring-1 ring-slate-200/60 sm:text-sm">
                                            Where is my eSIM QR code?
                                        </div>
                                    </div>

                                    <!-- Typing Indicator -->
                                    <div data-chat-typing class="hidden items-center gap-2.5">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-orange text-white shadow-xs">
                                            <i class="ri-sparkling-2-fill text-xs"></i>
                                        </span>
                                        <div class="inline-flex items-center gap-1 rounded-2xl rounded-tl-sm bg-white px-4 py-3.5 shadow-2xs ring-1 ring-slate-200/60">
                                            <span class="bento-dot h-1.5 w-1.5 rounded-full bg-royal"></span>
                                            <span class="bento-dot h-1.5 w-1.5 rounded-full bg-royal"></span>
                                            <span class="bento-dot h-1.5 w-1.5 rounded-full bg-royal"></span>
                                        </div>
                                    </div>

                                    <!-- Rihana Live Reply -->
                                    <div data-chat-a-wrap class="flex items-start gap-2.5 transition-all duration-300">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-orange text-white shadow-xs">
                                            <i class="ri-sparkling-2-fill text-xs"></i>
                                        </span>
                                        <div class="max-w-lg rounded-2xl rounded-tl-sm bg-royal px-4 py-3.5 text-xs leading-relaxed text-white shadow-[0_12px_28px_-10px_rgba(8,31,92,0.35)] sm:text-sm">
                                            <div class="flex items-center justify-between gap-4">
                                                <span class="font-bold">Rihana</span>
                                                <span class="text-[10px] font-medium text-emerald-300">Instant reply</span>
                                            </div>
                                            <p data-chat-a class="mt-1 text-slate-100">
                                                Your Europe 10 GB QR code is ready in My eSIMs and was emailed 14 seconds ago. Want step-by-step install help?
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Input Bar Preview -->
                                <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-4 py-2.5 text-xs text-slate-400">
                                    <span>Ask about an order, code, receipt, or eSIM...</span>
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-royal text-white">
                                        <i class="ri-arrow-up-line text-xs"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </article>

                </div>

            </div>
        </section>

        <?php
        $merchantFeatures = [
            'Wholesale pricing with your margin per product',
            'Signed webhooks and idempotent orders',
            'Team roles, key rotation and IP allowlists',
        ];
        $merchantNav = ['Dashboard', 'Orders', 'API keys', 'Payouts', 'Settlements'];
        $merchantBars = [42, 55, 48, 66, 60, 74, 88];
        $merchantOrders = [
            ['id' => 'NV-7Q2K9A', 'item' => 'Amazon Gift Card · $50', 'status' => 'Completed', 'ok' => true],
            ['id' => 'NV-3M8P1C', 'item' => 'Europe 10 GB eSIM', 'status' => 'Pending', 'ok' => false],
            ['id' => 'NV-9X4T6B', 'item' => 'MTN Airtime · +234', 'status' => 'Completed', 'ok' => true],
        ];
        ?>

        <!-- For Merchants Section (40 / 60 Split: Copy Left + Cloud-Framed Dashboard Right) -->
        <section id="merchants" class="relative z-10 w-full   bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">

                    <!-- Left Column (~40%): Copy, Checklist & CTAs -->
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-store-2-line text-sm text-brand-orange"></i>
                            <span>For merchants</span>
                        </span>

                        <h2 class="section-title">
                            Add digital products to your store, app or website
                        </h2>

                        <p class="section-lead mt-4">
                            One catalogue and one balance for gift cards, recharge, eSIM and more. Order from the portal, in bulk or through the API, and track settlement in one place.
                        </p>

                        <ul class="mt-6 space-y-3">
                            <?php foreach ($merchantFeatures as $feat): ?>
                                <li class="flex items-start gap-3 text-sm font-medium text-dark sm:text-base">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-brand-orange">
                                        <i class="ri-check-line text-sm font-semibold"></i>
                                    </span>
                                    <span><?= htmlspecialchars($feat, ENT_QUOTES, 'UTF-8') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="#become-merchant" class="group btn-primary">
                                <span>Become a merchant</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </a>

                            <a href="#business" class="btn-secondary">
                                <span>All business solutions</span>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column (~60%): Framer Cloud Canvas + Realistic Merchant Dashboard -->
                    <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="120">
                        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-b from-[#CBE7FF] via-[#E6F4FF] to-[#F5FAFF] pt-7 pl-4 shadow-[0_24px_60px_-20px_rgba(8,31,92,0.16)] sm:rounded-[38px] sm:pt-11 sm:pl-9">
                            <!-- Same Pastel Cloud Background as Airtime Section -->
                            <img
                                src="assets/images/airtime-clouds.jpg"
                                alt=""
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-95"
                                loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-sky-200/20 via-transparent to-white/25"></div>

                            <!-- Cropped Merchant Portal Window -->
                            <div class="relative z-10 overflow-hidden rounded-tl-[24px] border-t-[5px] border-l-[5px] border-white/90 bg-white shadow-[0_28px_70px_-14px_rgba(8,31,92,0.26)] ring-1 ring-slate-900/[0.05] sm:rounded-tl-[28px] sm:border-t-[6px] sm:border-l-[6px]">

                                <!-- Window Chrome Bar -->
                                <div class="flex items-center justify-between border-b border-slate-100 bg-[#FAFBFD] px-4 py-3">
                                    <div class="flex items-center gap-1.5" aria-hidden="true">
                                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                                    </div>

                                    <div class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-0.5 text-[11px] font-medium text-soft">
                                        <i class="ri-lock-line text-[10px] text-emerald-600"></i>
                                        <span>nesvra.com/merchant</span>
                                    </div>

                                    <span class="hidden items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-semibold text-emerald-700 sm:inline-flex">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        <span>API Live</span>
                                    </span>
                                </div>

                                <!-- Dashboard Shell: Sidebar + Main Workspace -->
                                <div class="flex bg-[#F7F9FC]">
                                    <!-- Mini Workspace Sidebar -->
                                    <aside class="hidden w-40 shrink-0 flex-col border-r border-slate-200/70 bg-white p-3.5 sm:flex">
                                        <div class="flex items-center gap-2 rounded-xl bg-royal px-2.5 py-2 text-white">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/15 text-xs">
                                                <i class="ri-store-2-line"></i>
                                            </span>
                                            <div class="leading-tight">
                                                <span class="block text-[11px] font-semibold">Merchant</span>
                                                <span class="block text-[9px] text-slate-300">Portal</span>
                                            </div>
                                        </div>

                                        <nav class="mt-3 space-y-1" aria-hidden="true">
                                            <?php foreach ($merchantNav as $ni => $navLabel): ?>
                                                <div class="rounded-lg px-2.5 py-1.5 text-[11px] font-medium <?= $ni === 0 ? 'bg-royal/[0.07] font-semibold text-royal' : 'text-soft' ?>">
                                                    <?= htmlspecialchars($navLabel, ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </nav>
                                    </aside>

                                    <!-- Main Dashboard Content -->
                                    <div class="min-w-0 flex-1 p-4 sm:p-5">
                                        <!-- Top KPI Strip -->
                                        <div class="grid grid-cols-3 gap-2.5">
                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Gross sales</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-royal sm:text-lg">$48,210</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-semibold text-emerald-700">+14.2%</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Orders</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-dark sm:text-lg">3,904</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-electric/10 px-1.5 py-0.5 text-[9px] font-semibold text-electric">99.2% ok</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Margin</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-dark sm:text-lg">6.8%</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-brand-orange/12 px-1.5 py-0.5 text-[9px] font-semibold text-brand-orange">Settled</span>
                                            </div>
                                        </div>

                                        <!-- Sales & Margin Bar Chart Card -->
                                        <div class="mt-3.5 rounded-2xl border border-slate-200/70 bg-white p-3.5 shadow-2xs">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold text-dark">Sales and margin</p>
                                                <span class="text-[10px] font-medium text-soft">Last 7 days</span>
                                            </div>

                                            <div class="mt-3 flex h-24 items-end gap-2">
                                                <?php foreach ($merchantBars as $bi => $bh): ?>
                                                    <div class="flex flex-1 flex-col items-center justify-end h-full">
                                                        <div
                                                            class="w-full rounded-t-lg transition-all duration-300 <?= $bi === count($merchantBars) - 1 ? 'bg-brand-orange' : 'bg-royal/15 hover:bg-royal/30' ?>"
                                                            style="height: <?= (int) $bh ?>%;"></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Recent API / Portal Orders -->
                                        <div class="mt-3.5 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-2xs">
                                            <div class="divide-y divide-slate-100">
                                                <?php foreach ($merchantOrders as $ord): ?>
                                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-[11px]">
                                                        <div class="flex min-w-0 items-center gap-2.5">
                                                            <span class="font-mono font-semibold text-royal"><?= htmlspecialchars($ord['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                                            <span class="truncate text-soft"><?= htmlspecialchars($ord['item'], ENT_QUOTES, 'UTF-8') ?></span>
                                                        </div>
                                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold <?= $ord['ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                                            <?= htmlspecialchars($ord['status'], ENT_QUOTES, 'UTF-8') ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php
        $agentPillars = [
            ['icon' => 'ri-flashlight-line', 'title' => 'Quick sell', 'desc' => 'Serve a customer in seconds'],
            ['icon' => 'ri-wallet-3-line', 'title' => 'One float', 'desc' => 'Top up once, sell everything'],
            ['icon' => 'ri-git-branch-line', 'title' => 'Grow a network', 'desc' => 'Branches and sub-agents'],
        ];
        $agentNav = ['Overview', 'Quick sell', 'Float', 'Commission', 'Branches'];
        $agentBars = [52, 68, 58, 74, 64, 82, 92];
        $agentSales = [
            ['id' => 'NV-6K2R8M', 'item' => 'MTN Data · 10 GB', 'comm' => '+$0.48', 'ok' => true],
            ['id' => 'NV-4P9T1W', 'item' => 'Electricity Token · NG', 'comm' => '+$1.15', 'ok' => true],
            ['id' => 'NV-8L3N5D', 'item' => 'Netflix Gift Card · $15', 'comm' => '+$0.90', 'ok' => true],
        ];
        ?>

        <!-- For Agents & Resellers Section (Inverted 60 / 40 Split: Cloud Dashboard Left + Copy Right) -->
        <section id="agents" class="relative z-10 w-full   bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">

                    <!-- Left Column (~60%): Framer Cloud Canvas + Mirrored Agent Dashboard -->
                    <div class="order-2 lg:order-1 lg:col-span-7" data-aos="fade-up" data-aos-delay="120">
                        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-b from-[#CBE7FF] via-[#E6F4FF] to-[#F5FAFF] pt-7 pr-4 shadow-[0_24px_60px_-20px_rgba(8,31,92,0.16)] sm:rounded-[38px] sm:pt-11 sm:pr-9">
                            <!-- Same Pastel Cloud Background -->
                            <img
                                src="assets/images/airtime-clouds.jpg"
                                alt=""
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-95"
                                loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-sky-200/20 via-transparent to-white/25"></div>

                            <!-- Cropped Agent Workspace Window (Mirrored to Top-Right Corner) -->
                            <div class="relative z-10 overflow-hidden rounded-tr-[24px] border-t-[5px] border-r-[5px] border-white/90 bg-white shadow-[0_28px_70px_-14px_rgba(8,31,92,0.26)] ring-1 ring-slate-900/[0.05] sm:rounded-tr-[28px] sm:border-t-[6px] sm:border-r-[6px]">

                                <!-- Window Chrome Bar -->
                                <div class="flex items-center justify-between border-b border-slate-100 bg-[#FAFBFD] px-4 py-3">
                                    <div class="flex items-center gap-1.5" aria-hidden="true">
                                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                                    </div>

                                    <div class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-0.5 text-[11px] font-medium text-soft">
                                        <i class="ri-lock-line text-[10px] text-emerald-600"></i>
                                        <span>nesvra.com/agent</span>
                                    </div>

                                    <span class="hidden items-center gap-1.5 rounded-full bg-brand-orange/12 px-2.5 py-0.5 text-[10px] font-semibold text-brand-orange sm:inline-flex">
                                        <span class="h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                                        <span>POS Ready</span>
                                    </span>
                                </div>

                                <!-- Dashboard Shell -->
                                <div class="flex bg-[#F7F9FC]">
                                    <!-- Mini Workspace Sidebar -->
                                    <aside class="hidden w-40 shrink-0 flex-col border-r border-slate-200/70 bg-white p-3.5 sm:flex">
                                        <div class="flex items-center gap-2 rounded-xl bg-brand-orange px-2.5 py-2 text-white">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/20 text-xs">
                                                <i class="ri-user-star-line"></i>
                                            </span>
                                            <div class="leading-tight">
                                                <span class="block text-[11px] font-semibold">Agent</span>
                                                <span class="block text-[9px] text-white/80">Counter POS</span>
                                            </div>
                                        </div>

                                        <nav class="mt-3 space-y-1" aria-hidden="true">
                                            <?php foreach ($agentNav as $ni => $navLabel): ?>
                                                <div class="rounded-lg px-2.5 py-1.5 text-[11px] font-medium <?= $ni === 0 ? 'bg-royal/[0.07] font-semibold text-royal' : 'text-soft' ?>">
                                                    <?= htmlspecialchars($navLabel, ENT_QUOTES, 'UTF-8') ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </nav>
                                    </aside>

                                    <!-- Main Agent Dashboard Content -->
                                    <div class="min-w-0 flex-1 p-4 sm:p-5">
                                        <!-- Top KPI Strip -->
                                        <div class="grid grid-cols-3 gap-2.5">
                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Sales today</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-royal sm:text-lg">$1,284</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-semibold text-emerald-700">42 sales</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Float</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-dark sm:text-lg">$3,420</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-electric/10 px-1.5 py-0.5 text-[9px] font-semibold text-electric">Active</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Commission</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-emerald-700 sm:text-lg">$96.40</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-semibold text-emerald-700">Earned</span>
                                            </div>
                                        </div>

                                        <!-- Sales by Product Bar Chart Card -->
                                        <div class="mt-3.5 rounded-2xl border border-slate-200/70 bg-white p-3.5 shadow-2xs">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold text-dark">Sales by product</p>
                                                <span class="text-[10px] font-medium text-soft">Today</span>
                                            </div>

                                            <div class="mt-3 flex h-24 items-end gap-2">
                                                <?php foreach ($agentBars as $bi => $bh): ?>
                                                    <div class="flex h-full flex-1 flex-col items-center justify-end">
                                                        <div
                                                            class="w-full rounded-t-lg transition-all duration-300 <?= $bi === count($agentBars) - 1 ? 'bg-royal' : 'bg-brand-orange/20 hover:bg-brand-orange/40' ?>"
                                                            style="height: <?= (int) $bh ?>%;"></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Recent Walk-in Sales with Commission -->
                                        <div class="mt-3.5 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-2xs">
                                            <div class="divide-y divide-slate-100">
                                                <?php foreach ($agentSales as $sale): ?>
                                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-[11px]">
                                                        <div class="flex min-w-0 items-center gap-2.5">
                                                            <span class="font-mono font-semibold text-royal"><?= htmlspecialchars($sale['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                                            <span class="truncate text-soft"><?= htmlspecialchars($sale['item'], ENT_QUOTES, 'UTF-8') ?></span>
                                                        </div>
                                                        <span class="shrink-0 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                                                            <?= htmlspecialchars($sale['comm'], ENT_QUOTES, 'UTF-8') ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Right Column (~40%): Copy, 3 Feature Pillars & CTA -->
                    <div class="order-1 lg:order-2 lg:col-span-5" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-user-star-line text-sm text-brand-orange"></i>
                            <span>For agents and resellers</span>
                        </span>

                        <h2 class="section-title">
                            Earn commission selling what your community needs
                        </h2>

                        <p class="section-lead mt-4">
                            Sell airtime, data, gift cards, eSIMs and bill payments to walk-in customers from one workspace, with one float and commission you can see on every sale.
                        </p>

                        <!-- 3 Compact Feature Cards -->
                        <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <?php foreach ($agentPillars as $pillar): ?>
                                <div class="rounded-2xl border border-slate-200/80 bg-[#FAF8F5] p-4 transition-all duration-300 hover:border-royal/25 hover:bg-white hover:shadow-xs">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-brand-orange shadow-2xs ring-1 ring-slate-200/70">
                                        <i class="<?= htmlspecialchars($pillar['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                    </span>
                                    <h3 class="mt-3 font-heading text-sm font-semibold text-dark">
                                        <?= htmlspecialchars($pillar['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="mt-1 text-xs leading-snug text-soft">
                                        <?= htmlspecialchars($pillar['desc'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="#become-agent" class="group btn-primary">
                                <span>Become an agent</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <?php
        $corporateFeatures = [
            'Budgets and limits by department and cost centre',
            'Approval thresholds with a second approver',
            'Bulk orders and scheduled gift campaigns',
            'Spend reports you can export',
        ];
        $corporateNav = ['Overview', 'Approvals', 'Bulk orders', 'Budgets', 'Reports'];
        $corporateBars = [
            ['dept' => 'Sales',   'pct' => 78],
            ['dept' => 'People',  'pct' => 92],
            ['dept' => 'Eng',     'pct' => 54],
            ['dept' => 'Support', 'pct' => 66],
            ['dept' => 'Mktg',    'pct' => 84],
            ['dept' => 'Ops',     'pct' => 48],
            ['dept' => 'Finance', 'pct' => 62],
        ];
        $corporateBatches = [
            ['id' => 'NV-7Q2K9A', 'item' => 'Q4 Staff Rewards · 40 gift cards', 'status' => 'Completed', 'ok' => true],
            ['id' => 'NV-3M8P1C', 'item' => 'Partner Campaign · 2nd approver',  'status' => 'Pending',   'ok' => false],
            ['id' => 'NV-9X4T6B', 'item' => 'Field Team Data · 85 lines',       'status' => 'Completed', 'ok' => true],
        ];
        ?>

        <!-- For Organisations / Corporate Section (40 / 60 Split: Copy Left + Cloud-Framed Dashboard Right) -->
        <section id="corporate" class="relative z-10 w-full bg-[#FAF8F5] py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-12">

                    <!-- Left Column (~40%): Copy, 4 Controls Checklist & CTA -->
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <span class="eyebrow">
                            <i class="ri-building-2-line text-sm text-brand-orange"></i>
                            <span>For organisations</span>
                        </span>

                        <h2 class="section-title">
                            Reward people and control spending in one place
                        </h2>

                        <p class="section-lead mt-4">
                            Gift cards, airtime and data for staff, customers and partners, with departments, budgets, approvals and monthly invoices.
                        </p>

                        <ul class="mt-6 space-y-3">
                            <?php foreach ($corporateFeatures as $feat): ?>
                                <li class="flex items-start gap-3 text-sm font-medium text-dark sm:text-base">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-brand-orange">
                                        <i class="ri-check-line text-sm font-semibold"></i>
                                    </span>
                                    <span><?= htmlspecialchars($feat, ENT_QUOTES, 'UTF-8') ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="mt-8 flex flex-wrap items-center gap-3.5">
                            <a href="#corporate-solutions" class="group btn-primary">
                                <span>Corporate solutions</span>
                                <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Right Column (~60%): Framer Cloud Canvas + Realistic Corporate Workspace -->
                    <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="120">
                        <div class="relative overflow-hidden rounded-[32px] bg-gradient-to-b from-[#CBE7FF] via-[#E6F4FF] to-[#F5FAFF] pt-7 pl-4 shadow-[0_24px_60px_-20px_rgba(8,31,92,0.16)] sm:rounded-[38px] sm:pt-11 sm:pl-9">
                            <!-- Same Pastel Cloud Background -->
                            <img
                                src="assets/images/airtime-clouds.jpg"
                                alt=""
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center opacity-95"
                                loading="lazy">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-sky-200/20 via-transparent to-white/25"></div>

                            <!-- Cropped Corporate Portal Window -->
                            <div class="relative z-10 overflow-hidden rounded-tl-[24px] border-t-[5px] border-l-[5px] border-white/90 bg-white shadow-[0_28px_70px_-14px_rgba(8,31,92,0.26)] ring-1 ring-slate-900/[0.05] sm:rounded-tl-[28px] sm:border-t-[6px] sm:border-l-[6px]">

                                <!-- Window Chrome Bar -->
                                <div class="flex items-center justify-between border-b border-slate-100 bg-[#FAFBFD] px-4 py-3">
                                    <div class="flex items-center gap-1.5" aria-hidden="true">
                                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                                    </div>

                                    <div class="inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-white px-3 py-0.5 text-[11px] font-medium text-soft">
                                        <i class="ri-lock-line text-[10px] text-emerald-600"></i>
                                        <span>nesvra.com/corporate</span>
                                    </div>

                                    <span class="hidden items-center gap-1.5 rounded-full bg-electric/10 px-2.5 py-0.5 text-[10px] font-semibold text-electric sm:inline-flex">
                                        <span class="h-1.5 w-1.5 rounded-full bg-electric"></span>
                                        <span>Monthly Invoice</span>
                                    </span>
                                </div>

                                <!-- Dashboard Shell: Sidebar + Main Workspace -->
                                <div class="flex bg-[#F7F9FC]">
                                    <!-- Mini Workspace Sidebar -->
                                    <aside class="hidden w-40 shrink-0 flex-col border-r border-slate-200/70 bg-white p-3.5 sm:flex">
                                        <div class="flex items-center gap-2 rounded-xl bg-electric px-2.5 py-2 text-white">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-white/20 text-xs">
                                                <i class="ri-building-2-line"></i>
                                            </span>
                                            <div class="leading-tight">
                                                <span class="block text-[11px] font-semibold">Corporate</span>
                                                <span class="block text-[9px] text-white/80">Spend &amp; Rewards</span>
                                            </div>
                                        </div>

                                        <nav class="mt-3 space-y-1" aria-hidden="true">
                                            <?php foreach ($corporateNav as $ni => $navLabel): ?>
                                                <div class="flex items-center justify-between rounded-lg px-2.5 py-1.5 text-[11px] font-medium <?= $ni === 0 ? 'bg-royal/[0.07] font-semibold text-royal' : 'text-soft' ?>">
                                                    <span><?= htmlspecialchars($navLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                                    <?php if ($navLabel === 'Approvals'): ?>
                                                        <span class="rounded-full bg-amber-100 px-1.5 py-0.2 text-[9px] font-bold text-amber-800">4</span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </nav>
                                    </aside>

                                    <!-- Main Corporate Workspace Content -->
                                    <div class="min-w-0 flex-1 p-4 sm:p-5">
                                        <!-- Workspace Search + NV Org Avatar Row -->
                                        <div class="mb-3 flex items-center justify-between gap-3">
                                            <div class="inline-flex flex-1 items-center gap-2 rounded-xl border border-slate-200/70 bg-white px-3 py-1.5 text-[11px] text-slate-400">
                                                <i class="ri-search-line text-xs text-slate-400"></i>
                                                <span class="truncate">Search departments, batches, invoices...</span>
                                            </div>
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-royal text-[10px] font-bold text-white shadow-2xs">
                                                NV
                                            </span>
                                        </div>

                                        <!-- Top KPI Strip -->
                                        <div class="grid grid-cols-3 gap-2.5">
                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Spend this quarter</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-royal sm:text-lg">$22,960</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-emerald-50 px-1.5 py-0.5 text-[9px] font-semibold text-emerald-700">On budget</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Awaiting approval</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-dark sm:text-lg">4</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-amber-50 px-1.5 py-0.5 text-[9px] font-semibold text-amber-700">2nd approver</span>
                                            </div>

                                            <div class="rounded-2xl border border-slate-200/70 bg-white p-3 shadow-2xs">
                                                <p class="text-[10px] font-medium text-soft">Recipients</p>
                                                <p class="mt-1 font-heading text-base font-semibold tracking-tight text-dark sm:text-lg">418</p>
                                                <span class="mt-1 inline-flex items-center rounded-full bg-electric/10 px-1.5 py-0.5 text-[9px] font-semibold text-electric">7 depts</span>
                                            </div>
                                        </div>

                                        <!-- Spend by Department Chart Card -->
                                        <div class="mt-3.5 rounded-2xl border border-slate-200/70 bg-white p-3.5 shadow-2xs">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold text-dark">Spend by department</p>
                                                <span class="text-[10px] font-medium text-soft">Q4 cost centres</span>
                                            </div>

                                            <div class="mt-3 flex h-24 items-end gap-2">
                                                <?php foreach ($corporateBars as $bi => $bar): ?>
                                                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                                                        <div class="flex w-full flex-1 items-end">
                                                            <div
                                                                class="w-full rounded-t-lg transition-all duration-300 <?= $bi === 1 ? 'bg-electric' : 'bg-royal/15 hover:bg-royal/30' ?>"
                                                                style="height: <?= (int) $bar['pct'] ?>%;"></div>
                                                        </div>
                                                        <span class="text-[9px] font-medium text-slate-400"><?= htmlspecialchars($bar['dept'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <!-- Recent Batch Orders & Approvals -->
                                        <div class="mt-3.5 overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-2xs">
                                            <div class="divide-y divide-slate-100">
                                                <?php foreach ($corporateBatches as $batch): ?>
                                                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 text-[11px]">
                                                        <div class="flex min-w-0 items-center gap-2.5">
                                                            <span class="font-mono font-semibold text-royal"><?= htmlspecialchars($batch['id'], ENT_QUOTES, 'UTF-8') ?></span>
                                                            <span class="truncate text-soft"><?= htmlspecialchars($batch['item'], ENT_QUOTES, 'UTF-8') ?></span>
                                                        </div>
                                                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold <?= $batch['ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' ?>">
                                                            <?= htmlspecialchars($batch['status'], ENT_QUOTES, 'UTF-8') ?>
                                                        </span>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- For Developers Section (Framed #0F0F0F 32px Rounded Dark Shell) -->
        <section id="developers" class="nv-dark-frame font-body">
            <div class="nv-dark-shell py-20 sm:py-28">
                <div class="pointer-events-none absolute -top-48 -right-48 h-[460px] w-[460px] rounded-full border border-white/[0.06]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -top-64 -right-64 h-[660px] w-[660px] rounded-full border border-white/[0.04]" aria-hidden="true"></div>

                <div class="relative z-10 mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-14">

                    <!-- Interactive Code Snippet (Wallet #171717 surface + #292929 border) -->
                    <div class="relative mx-auto max-w-5xl" data-dev-playground data-aos="fade-up">
                        <div class="dev-code-fade overflow-hidden rounded-[26px] border border-[#292929] bg-[#171717]">

                        <!-- Chrome Bar: Dots + Endpoint + Language / Copy / Send -->
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/[0.08] px-4 py-3.5 sm:px-6">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-1.5" aria-hidden="true">
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                    <span class="h-2.5 w-2.5 rounded-full bg-white/20"></span>
                                </div>
                                <div class="flex items-center gap-2 rounded-lg bg-white/[0.04] px-2.5 py-1 ring-1 ring-white/10">
                                    <span data-dev-method class="rounded-md bg-emerald-500/15 px-2 py-0.5 font-mono text-[10px] font-bold text-emerald-300 ring-1 ring-emerald-400/25">POST</span>
                                    <span data-dev-path class="font-mono text-xs text-slate-300">/v1/orders</span>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <div class="inline-flex items-center gap-0.5 rounded-xl bg-white/[0.04] p-1 ring-1 ring-white/10">
                                    <button type="button" data-dev-lang="curl" class="cursor-pointer rounded-lg bg-white/12 px-2.5 py-1 font-mono text-[11px] font-medium text-white transition">cURL</button>
                                    <button type="button" data-dev-lang="node" class="cursor-pointer rounded-lg px-2.5 py-1 font-mono text-[11px] font-medium text-slate-400 transition hover:text-white">Node.js</button>
                                    <button type="button" data-dev-lang="php" class="cursor-pointer rounded-lg px-2.5 py-1 font-mono text-[11px] font-medium text-slate-400 transition hover:text-white">PHP</button>
                                </div>
                                <button type="button" data-dev-copy class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-white/12 bg-white/[0.04] px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:border-white/25 hover:text-white">
                                    <i class="ri-file-copy-line text-xs"></i>
                                    <span data-copy-label>Copy</span>
                                </button>
                                <button type="button" data-dev-run class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-brand-orange px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-brand-orange/90">
                                    <i class="ri-play-fill text-xs"></i>
                                    <span>Send</span>
                                </button>
                            </div>
                        </div>

                        <!-- Scenario Tabs -->
                        <div class="flex flex-wrap items-center gap-1.5 border-b border-white/[0.06] px-4 py-2.5 sm:px-6">
                            <button type="button" data-dev-scenario="order" class="cursor-pointer rounded-full bg-white/14 px-3 py-1 text-xs font-medium text-white ring-1 ring-white/20 transition">Place idempotent order</button>
                            <button type="button" data-dev-scenario="catalogue" class="cursor-pointer rounded-full px-3 py-1 text-xs font-medium text-slate-400 transition hover:bg-white/[0.06] hover:text-slate-200">Browse catalogue</button>
                            <button type="button" data-dev-scenario="webhook" class="cursor-pointer rounded-full px-3 py-1 text-xs font-medium text-slate-400 transition hover:bg-white/[0.06] hover:text-slate-200">Verify signed webhook</button>
                        </div>

                        <!-- Request + Response Panes -->
                        <div class="grid grid-cols-1 divide-y divide-white/[0.06] lg:grid-cols-12 lg:divide-x lg:divide-y-0">
                            <div class="p-5 pb-10 sm:p-6 lg:col-span-7 lg:pb-28">
                                <div class="mb-3 flex items-center justify-between text-[11px]">
                                    <span class="uppercase tracking-wider text-slate-500">Request</span>
                                    <span class="font-mono text-slate-500">api.nesvra.com</span>
                                </div>
                                <pre class="overflow-x-auto font-mono text-xs leading-6 text-slate-200 sm:text-[13px]"><code data-dev-req><span class="text-brand-orange">curl</span> $NESVRA_API/v1/orders \
  -H <span class="text-emerald-300">"Authorization: Bearer $NESVRA_KEY"</span> \
  -H <span class="text-emerald-300">"Idempotency-Key: 7d1c-49a2-9b0e"</span> \
  -H <span class="text-emerald-300">"Content-Type: application/json"</span> \
  -d <span class="text-sky-300">'{
    "product": "europe-10gb-30-days",
    "quantity": 1,
    "recipient": { "email": "ada@example.com" }
  }'</span></code></pre>
                                <div class="mt-4 hidden space-y-1 font-mono text-[11px] text-slate-500/80 select-none lg:block" aria-hidden="true">
                                    <p>&gt; Idempotency lock acquired · key=7d1c-49a2-9b0e</p>
                                    <p>&gt; Signed webhook queued -&gt; order.created</p>
                                </div>
                            </div>

                            <div class="bg-black/20 p-5 pb-24 sm:p-6 sm:pb-28 lg:col-span-5">
                                <div class="mb-3 flex items-center justify-between text-[11px]">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/12 px-2.5 py-0.5 font-mono font-semibold text-emerald-300">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        <span data-dev-status>201 Created</span>
                                    </span>
                                    <span data-dev-ms class="font-mono text-slate-400">118 ms</span>
                                </div>
                                <pre data-dev-res class="overflow-x-auto font-mono text-xs leading-6 text-slate-200 transition-all duration-300 sm:text-[13px]"><span class="text-slate-500"># 201 Created</span>
{
  <span class="text-sky-300">"reference"</span>: <span class="text-emerald-300">"ORD-7Q2K9A"</span>,
  <span class="text-sky-300">"status"</span>: <span class="text-brand-orange">"pending"</span>,
  <span class="text-sky-300">"product"</span>: <span class="text-emerald-300">"europe-10gb-30-days"</span>,
  <span class="text-sky-300">"idempotent"</span>: <span class="text-purple-300">true</span>,
  <span class="text-sky-300">"delivery"</span>: {
    <span class="text-sky-300">"channel"</span>: <span class="text-emerald-300">"email"</span>,
    <span class="text-sky-300">"webhook"</span>: <span class="text-emerald-300">"queued"</span>
  }
}</pre>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Text Content Sitting Directly On Top Of The Faded-Out Lower Part Of The Code Snippet -->
                <div class="relative z-20 mx-auto -mt-20 max-w-2xl pt-2 text-center sm:-mt-28" data-aos="fade-up" data-aos-delay="100">
                    <span class="eyebrow justify-center text-brand-orange">
                        <i class="ri-code-s-slash-line text-sm leading-none"></i>
                        <span>For developers</span>
                    </span>

                    <h2 class="section-title text-white">
                        One API for the whole digital catalogue
                    </h2>

                    <p class="section-lead mx-auto mt-4 max-w-xl">
                        Browse products, place idempotent orders and receive signed webhooks. Build in the sandbox, then request production access.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-6">
                        <a href="developers.php" class="group btn-primary">
                            <span>Getting started</span>
                            <i class="ri-arrow-right-s-line"></i>
                        </a>
                        <a href="developers.php#endpoints" class="btn-secondary-light">
                            <span>API reference</span>
                        </a>
                    </div>
                </div>

                </div>
            </div>
        </section>

        <?php
        /**
         * Partners & White-label section: NESVRA connected to your brands.
         *
         * Optional variables (set before including):
         * - $nesvraFavicon (string) path/URL to the NESVRA favicon. Empty = only the NESVRA text shows.
         * - $whiteLabelHref / $affiliateHref (string) button links.
         */
        $nesvraFavicon = $nesvraFavicon ?? '../assets/img/brand/favicon.png';
        $whiteLabelHref = $whiteLabelHref ?? 'http://localhost/nesvra-global-new/app/index.php#white-label';
        $affiliateHref = $affiliateHref ?? 'http://localhost/nesvra-global-new/app/index.php#affiliate';

        $e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        $VW = 760;
        $VH = 340;
        $pct = static fn(float $v, float $of): string => rtrim(rtrim(number_format($v / $of * 100, 3, '.', ''), '0'), '.') . '%';

        // Brand boxes: [x, y]
        $brands = [[100, 70], [100, 270], [660, 70], [660, 270]];
        $paths = [
            'M168 70 C250 70 240 170 312 170',
            'M168 270 C250 270 240 170 312 170',
            'M448 170 C520 170 510 70 592 70',
            'M448 170 C520 170 510 270 592 270',
        ];
        ?>

        <section id="partners" class="w-full py-20 font-body text-dark sm:py-28">
            <div class="mx-auto w-full max-w-[1240px] px-6 sm:px-10">

                <div class="mb-12 sm:mb-16" role="img" aria-label="Diagram: NESVRA connected to your brands.">

                    <!-- Desktop / tablet -->
                    <div class="nv-diagram" aria-hidden="true">
                        <svg class="nv-lines" viewBox="0 0 <?= $VW ?> <?= $VH ?>" preserveAspectRatio="none">
                            <?php foreach ($paths as $i => $d): ?>
                                <path class="nv-base" d="<?= $d ?>" />
                                <path class="nv-beam" pathLength="100" d="<?= $d ?>" style="animation-delay: <?= $i * 0.7 ?>s" />
                            <?php endforeach; ?>
                        </svg>

                        <div class="nv-hub" style="left: <?= $pct(380, $VW) ?>; top: <?= $pct(170, $VH) ?>">
                            <?php if ($nesvraFavicon !== ''): ?><img src="<?= $e($nesvraFavicon) ?>" alt=""><?php endif; ?>

                        </div>

                        <?php foreach ($brands as [$x, $y]): ?>
                            <div class="nv-node" style="left: <?= $pct($x, $VW) ?>; top: <?= $pct($y, $VH) ?>">
                                <i class="ri-store-2-line"></i>
                                <span>Your brand</span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Mobile -->
                    <div class="nv-stack" aria-hidden="true">
                        <div class="nv-hub">
                            <?php if ($nesvraFavicon !== ''): ?><img src="<?= $e($nesvraFavicon) ?>" alt=""><?php endif; ?>
                            <span>NESVRA</span>
                        </div>
                        <div class="nv-vline"></div>
                        <div class="nv-grid">
                            <?php for ($i = 0; $i < 4; $i++): ?>
                                <div class="nv-node"><i class="ri-store-2-line"></i><span>Your brand</span></div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="mx-auto max-w-3xl text-center">
                    <span class="eyebrow">
                        <i class="ri-store-3-line text-sm text-brand-orange"></i>
                        <span>Partners and white-label</span>
                    </span>

                    <h2 class="section-title">Launch your own branded digital store</h2>

                    <p class="section-lead mx-auto mt-4 max-w-2xl">
                        Your brand, your domain and your choice of products and markets, running on NESVRA&rsquo;s catalogue, checkout and support tools. Affiliates earn commission on referred orders.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                        <a href="<?= $e($whiteLabelHref) ?>" class="btn-primary">
                            <i class="ri-store-3-line text-base leading-none"></i>
                            <span>White-label services</span>
                        </a>
                        <a href="<?= $e($affiliateHref) ?>" class="btn-secondary">
                            <i class="ri-links-line text-base leading-none text-brand-orange"></i>
                            <span>Affiliate programme</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <?php
        $hwId      = 'how-it-works';
        $hwBgClass = 'bg-white';
        $hwEyebrow = 'Simple from start to finish';
        $hwTitle   = 'How NESVRA works';
        $hwLead    = 'From search to delivery in four steps.';
        $hwSkin    = 'royal';
        $hwSteps   = [
            ['num' => '01', 'title' => 'Find it',         'desc' => 'Search or browse by category, brand or country. Each product shows where it works.'],
            ['num' => '02', 'title' => 'Check the price', 'desc' => 'See the full price in your currency, any fee and the delivery estimate.'],
            ['num' => '03', 'title' => 'Pay securely',    'desc' => 'Pay on the provider\'s secure page. We never store your card number.'],
            ['num' => '04', 'title' => 'Receive it',      'desc' => 'Codes, recharges and eSIMs arrive by email and in your account once payment is confirmed.'],
        ];
        require __DIR__ . '/partials/steps-section.php';
        ?>
<?php
/**
 * Security section: six safeguards shown as small product moments (not icon + sentence).
 * Copy is unchanged. Diagram/demo CSS is self-contained (sc-*); heading/eyebrow use your site tokens.
 */
$securityControls = [
    ['ri-shield-keyhole-line',   '2-step verification and passkeys',               'Add a second step at sign-in, or sign in with your face or fingerprint.'],
    ['ri-lock-password-line',    'Codes before money moves',                      'Withdrawals, transfers, payouts and key changes always need a verification code.'],
    ['ri-bank-card-line',        'Card details stay with the payment provider',   'Card numbers are entered on the provider\'s secure page, never stored by NESVRA.'],
    ['ri-eye-off-line',          'Codes masked until you reveal them',            'Gift card codes and keys stay hidden in your account until you choose to see them.'],
    ['ri-notification-badge-line', 'Alerts for every new sign-in',                 'Know straight away if someone signs in from a new device.'],
    ['ri-refund-2-line',         'Refunds when delivery fails',                   'If an order fails after payment, it is refunded.'],
];

$e = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// Small inline icons (no icon-font dependency inside the demos)
$tick = '<svg viewBox="0 0 16 16" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8.5l3.2 3L13 4.8"/></svg>';
$cross = '<svg viewBox="0 0 16 16" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M4 4l8 8M12 4l-8 8"/></svg>';
$lock = '<svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="7" width="10" height="7" rx="2"/><path d="M5.2 7V5.2a2.8 2.8 0 0 1 5.6 0V7"/></svg>';
$finger = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M12 4a7 7 0 0 0-7 7v1.5M12 4a7 7 0 0 1 7 7v2.2M8.5 20c.8-1.4 1.2-2.9 1.2-4.6V11a2.3 2.3 0 0 1 4.6 0v1.2c0 2.2.5 4.2 1.7 6M12 11v2.8c0 1.8-.4 3.4-1.2 4.8M5 15c0 1.9-.4 3.3-1 4.4M19 17c-.2.9-.5 1.7-.9 2.4"/></svg>';
$eye = '<svg viewBox="0 0 16 16" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1.5 8S4 3.5 8 3.5 14.5 8 14.5 8 12 12.5 8 12.5 1.5 8 1.5 8z"/><circle cx="8" cy="8" r="2"/></svg>';
$bell = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11V7.5a4 4 0 0 1 8 0V11l1 1.5H3zM6.5 14h3"/></svg>';
?>
<style>
    /* ---------- Security: six safeguards inside Framed #0F0F0F 32px Rounded Dark Shell (Wallet Reference) ---------- */
    .sc-wrap { max-width: 1320px; margin: 0 auto; padding: 0 24px; }
    @media (min-width: 640px)  { .sc-wrap { padding: 0 40px; } }
    @media (min-width: 1024px) { .sc-wrap { padding: 0 56px; } }

    .sc-head { display: flex; flex-direction: column; gap: 24px; margin-bottom: 52px; }
    @media (min-width: 1024px) { .sc-head { flex-direction: row; align-items: flex-start; justify-content: space-between; gap: 56px; } }
    .sc-head .section-title { margin-top: 12px; max-width: 19ch; color: #ffffff; font-weight: 600; letter-spacing: -0.035em; line-height: 1.08; }

    .sc-grid { display: grid; grid-template-columns: 1fr; gap: 18px; }
    @media (min-width: 700px)  { .sc-grid { grid-template-columns: 1fr 1fr; } }
    @media (min-width: 1100px) { .sc-grid { grid-template-columns: repeat(3, 1fr); gap: 20px; } }

    /* Wallet reference dark bento card tokens: bg rgb(23,23,23) #171717, border rgb(41,41,41) #292929, radius 26px */
    .sc-card { display: flex; flex-direction: column; background: #171717; border: 1px solid #292929; border-radius: 26px; padding: 14px 14px 26px; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05); transition: transform .45s cubic-bezier(.22, 1, .36, 1), border-color .3s ease; }
    .sc-card:hover { transform: translateY(-4px); border-color: #3d3d3d; }
    .sc-text { padding: 22px 12px 0; }
    .sc-text h3 { margin: 0; font-size: 19px; font-weight: 600; letter-spacing: -.025em; line-height: 1.25; color: #ffffff; }
    .sc-text p { margin: 8px 0 0; font-size: 14.5px; font-weight: 500; line-height: 1.55; color: rgba(255, 255, 255, 0.68); }

    /* Dark Demo stage */
    .sc-stage { position: relative; height: 196px; border-radius: 18px; background: #111111; border: 1px solid rgba(255, 255, 255, 0.05); display: grid; place-items: center; padding: 18px; overflow: hidden; }
    .sc-panel { width: 100%; max-width: 270px; background: #1c1c1e; border: 1px solid #2c2c30; border-radius: 16px; padding: 14px; color: #ffffff; }
    .sc-lbl { font-size: 11px; font-weight: 500; color: rgba(255, 255, 255, 0.55); letter-spacing: .01em; }
    .sc-ok { display: inline-grid; place-items: center; width: 18px; height: 18px; border-radius: 999px; background: rgba(16, 185, 129, 0.18); color: #34d399; flex: none; }
    .sc-bad { background: rgba(244, 63, 94, 0.18); color: #fb7185; }

    /* 1 - two steps */
    .sc-steps { display: grid; gap: 10px; }
    .sc-step { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 500; color: #ffffff; }
    .sc-step .sc-fp { width: 34px; height: 34px; border-radius: 999px; display: grid; place-items: center; background: rgba(16, 185, 129, 0.15); color: #34d399; flex: none; }
    .sc-step small { display: block; font-size: 11px; font-weight: 400; color: rgba(255, 255, 255, 0.55); margin-top: 1px; }
    .sc-step + .sc-step { padding-top: 10px; border-top: 1px dashed rgba(255, 255, 255, 0.12); }

    /* 2 - one-time code */
    .sc-amt { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 12px; }
    .sc-amt b { font-size: 17px; font-weight: 500; letter-spacing: -.02em; color: #ffffff; }
    .sc-otp { display: flex; gap: 6px; }
    .sc-d { flex: 1; height: 36px; border-radius: 10px; border: 1px solid #2e2e32; background: #131315; display: grid; place-items: center; font-size: 15px; font-weight: 500; color: #ffffff; font-variant-numeric: tabular-nums; }
    .sc-otp-note { margin-top: 12px; display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 500; color: #34d399; }
    .sc-live .sc-d span { animation: sc-digit 6s calc(var(--i) * .3s) infinite backwards; }
    .sc-live .sc-otp-note { animation: sc-verified 6s 2.4s infinite backwards; }
    @keyframes sc-digit { 0% { opacity: 0; transform: translateY(5px); } 6%, 80% { opacity: 1; transform: none; } 90%, 100% { opacity: 0; } }
    @keyframes sc-verified { 0% { opacity: 0; } 5%, 58% { opacity: 1; } 66%, 100% { opacity: 0; } }

    /* 3 - card details stay with provider */
    .sc-flow { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 8px; width: 100%; max-width: 300px; }
    .sc-box { background: #1c1c1e; border: 1px solid #2c2c30; border-radius: 14px; padding: 10px; min-height: 92px; display: flex; flex-direction: column; justify-content: center; gap: 6px; color: #ffffff; }
    .sc-box b { font-size: 12px; font-weight: 500; letter-spacing: -.01em; color: #ffffff; }
    .sc-field { height: 22px; border-radius: 6px; background: #121214; border: 1px solid #292929; display: flex; align-items: center; padding: 0 7px; font-size: 10px; letter-spacing: .1em; color: rgba(255, 255, 255, 0.55); }
    .sc-link { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 999px; background: #0B57D0; color: #fff; }
    .sc-none { font-size: 10.5px; font-weight: 500; color: #34d399; display: flex; align-items: center; gap: 5px; }

    /* 4 - masked code */
    .sc-code { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 13.5px; font-weight: 500; letter-spacing: .04em; white-space: nowrap; padding: 11px 12px; border-radius: 10px; background: #131315; border: 1px solid #2e2e32; color: #ffffff; margin-top: 8px; display: flex; align-items: center; justify-content: space-between; gap: 8px; min-height: 42px; }
    .sc-code .sc-mask, .sc-code .sc-plain { min-width: 0; overflow: hidden; text-overflow: clip; }
    .sc-code .sc-plain { display: none; }
    .sc-vault.is-shown .sc-code .sc-plain { display: inline; }
    .sc-vault.is-shown .sc-code .sc-mask { display: none; }
    .sc-reveal { appearance: none; border: 1px solid #38383d; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; padding: 6px 11px; border-radius: 999px; background: #232326; color: #fff; font: 500 11px/1 inherit; font-family: inherit; letter-spacing: 0; flex: none; transition: background-color .2s ease; }
    .sc-reveal:hover { background: #0B57D0; border-color: #0B57D0; }
    .sc-reveal:focus-visible { outline: 2px solid #34d399; outline-offset: 2px; }

    /* 5 - sign-in alert */
    .sc-alert { display: flex; gap: 10px; }
    .sc-bell { width: 30px; height: 30px; border-radius: 999px; background: rgba(255, 138, 0, 0.16); color: #ff9f2e; display: grid; place-items: center; flex: none; }
    .sc-alert b { display: block; font-size: 13px; font-weight: 500; color: #ffffff; }
    .sc-alert small { display: block; margin-top: 2px; font-size: 11px; color: rgba(255, 255, 255, 0.55); }
    .sc-btns { margin-top: 10px; display: flex; gap: 6px; }
    .sc-btns span { padding: 6px 11px; border-radius: 999px; font-size: 11px; font-weight: 500; border: 1px solid #2e2e32; color: rgba(255, 255, 255, 0.75); }
    .sc-btns span:first-child { background: #0B57D0; color: #fff; border-color: #0B57D0; }

    /* 6 - refund timeline */
    .sc-tl { display: grid; gap: 0; }
    .sc-row { display: flex; align-items: center; gap: 10px; font-size: 12.5px; font-weight: 500; color: #ffffff; position: relative; padding: 5px 0; }
    .sc-row + .sc-row::before { content: ""; position: absolute; left: 8.5px; top: -8px; height: 14px; border-left: 1.5px dashed rgba(255, 255, 255, 0.18); }
    .sc-row em { margin-left: auto; font-style: normal; font-weight: 500; color: #34d399; font-variant-numeric: tabular-nums; }

    @media (prefers-reduced-motion: reduce) {
        .sc-card { transition: none; }
        .sc-live .sc-d span, .sc-live .sc-otp-note { animation: none; }
    }
</style>

<!-- Security Section (Framed #0F0F0F 32px Rounded Dark Shell — Wallet Reference) -->
<section id="security" class="nv-dark-frame font-body">
    <div class="nv-dark-shell py-20 sm:py-28">
    <div class="sc-wrap">

        <div class="sc-head" data-aos="fade-up">
            <div>
                <span class="eyebrow text-emerald-400">
                    <i class="ri-shield-check-line text-sm leading-none"></i>
                    <span>Security and protection</span>
                </span>
                <h2 class="section-title">
                    <span class="text-white/65">Your account, your codes</span> and your money, protected
                </h2>
            </div>
            <div class="flex max-w-md flex-col items-start gap-5 lg:pt-6">
                <p class="section-lead text-left">
                    Passkeys, verification codes before funds move, masked gift card PINs and instant device alerts built into every account.
                </p>
                <a href="security.php" class="group btn-primary">
                    <span>How we protect you</span>
                    <i class="ri-arrow-right-s-line"></i>
                </a>
            </div>
        </div>

        <div class="sc-grid">
            <?php foreach ($securityControls as $i => $sec): ?>
                <article class="sc-card" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 75 ?>">

                    <div class="sc-stage" aria-hidden="true">
                        <?php if ($i === 0): ?>
                            <div class="sc-panel">
                                <div class="sc-steps">
                                    <div class="sc-step">
                                        <span class="sc-ok" style="width:34px;height:34px"><?= str_replace('width="10" height="10"', 'width="15" height="15"', $tick) ?></span>
                                        <span>Password<small>Step 1 of 2</small></span>
                                    </div>
                                    <div class="sc-step">
                                        <span class="sc-fp"><?= $finger ?></span>
                                        <span>Face or fingerprint<small>Step 2 of 2 &middot; passkey</small></span>
                                        <span class="sc-ok" style="margin-left:auto"><?= $tick ?></span>
                                    </div>
                                </div>
                            </div>

                        <?php elseif ($i === 1): ?>
                            <div class="sc-panel sc-otp-wrap" data-sc-otp>
                                <div class="sc-amt"><span class="sc-lbl">Withdraw</span><b>$250.00</b></div>
                                <div class="sc-lbl" style="margin-bottom:6px">Verification code</div>
                                <div class="sc-otp">
                                    <?php foreach (['4', '8', '2', '9', '1', '7'] as $d => $digit): ?>
                                        <div class="sc-d"><span style="--i: <?= $d ?>"><?= $digit ?></span></div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="sc-otp-note"><span class="sc-ok"><?= $tick ?></span>Code verified</div>
                            </div>

                        <?php elseif ($i === 2): ?>
                            <div class="sc-flow">
                                <div class="sc-box">
                                    <b>NESVRA</b>
                                    <span class="sc-none"><span class="sc-ok"><?= $tick ?></span>Payment received</span>
                                    <span class="sc-lbl" style="font-size:10px">No card number</span>
                                </div>
                                <span class="sc-link"><?= $lock ?></span>
                                <div class="sc-box">
                                    <b>Payment provider</b>
                                    <div class="sc-field">&bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull; &bull;&bull;&bull;&bull;</div>
                                    <span class="sc-lbl" style="font-size:10px">Secure page</span>
                                </div>
                            </div>

                        <?php elseif ($i === 3): ?>
                            <div class="sc-panel sc-vault" data-sc-vault>
                                <span class="sc-lbl">Gift card code</span>
                                <div class="sc-code">
                                    <span class="sc-mask">&bull;&bull;&bull;&bull;-&bull;&bull;&bull;&bull;-&bull;&bull;&bull;&bull;</span>
                                    <span class="sc-plain">K7QM-92XD-4PLA</span>
                                    <button type="button" class="sc-reveal" data-sc-reveal aria-pressed="false" tabindex="-1"><?= $eye ?><span data-sc-reveal-label>Reveal</span></button>
                                </div>
                            </div>

                        <?php elseif ($i === 4): ?>
                            <div class="sc-panel">
                                <div class="sc-alert">
                                    <span class="sc-bell"><?= $bell ?></span>
                                    <div><b>New sign-in</b><small>Chrome on Windows &middot; just now</small></div>
                                </div>
                                <div class="sc-btns"><span>It was me</span><span>Not me</span></div>
                            </div>

                        <?php else: ?>
                            <div class="sc-panel">
                                <div class="sc-tl">
                                    <div class="sc-row"><span class="sc-ok"><?= $tick ?></span>Order paid<em style="color:rgba(255,255,255,0.55)">$25.00</em></div>
                                    <div class="sc-row"><span class="sc-ok sc-bad"><?= $cross ?></span>Delivery failed</div>
                                    <div class="sc-row"><span class="sc-ok"><?= $tick ?></span>Refunded<em>+ $25.00</em></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="sc-text">
                        <h3 class="font-heading"><?= $e($sec[1]) ?></h3>
                        <p><?= $e($sec[2]) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
    </div>
</section>

<script>
    (function () {
        /* Code entry loop runs only while on screen (one ambient animation) */
        var otp = document.querySelector('[data-sc-otp]');
        if (otp && 'IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            new IntersectionObserver(function (en) { otp.classList.toggle('sc-live', en[0].isIntersecting); }, { threshold: 0.4 }).observe(otp);
        }

        /* Reveal / hide the sample gift card code (the one user-triggered interaction) */
        var vault = document.querySelector('[data-sc-vault]');
        if (!vault) return;
        var btn = vault.querySelector('[data-sc-reveal]');
        var label = vault.querySelector('[data-sc-reveal-label]');
        var timer = null;
        var stage = vault.closest('.sc-stage');
        if (stage) { stage.removeAttribute('aria-hidden'); }   // make the demo reachable
        btn.removeAttribute('tabindex');
        function setShown(on) {
            vault.classList.toggle('is-shown', on);
            btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            label.textContent = on ? 'Hide' : 'Reveal';
            clearTimeout(timer);
            if (on) timer = setTimeout(function () { setShown(false); }, 6000);   // re-masks itself
        }
        btn.addEventListener('click', function () { setShown(!vault.classList.contains('is-shown')); });
    })();
</script>

        <?php
        $faqId      = 'faq';
        $faqBgClass = 'bg-white';
        $faqEyebrow = 'Questions';
        $faqTitle   = 'Frequently asked questions';
        $faqLead    = 'Straight answers on delivery speed, supported countries, currencies and account protection.';
        $faqCta     = ['label' => 'All FAQs', 'href' => '#benefits'];
        $faqItems   = [
            ['What is NESVRA?', 'NESVRA is a global digital marketplace. You can buy travel eSIMs, international airtime and data, gift cards, game credits, software, bill payments, flights and hotels from one account, and businesses can sell or integrate the same catalogue.'],
            ['How quickly do I receive what I buy?', 'Digital products are delivered by email and in your account once your payment is confirmed. Most gift card codes, recharges and eSIMs arrive within minutes. Each product page shows its delivery estimate.'],
            ['Which countries does NESVRA serve?', 'NESVRA lists services for 22 markets today, and you can shop from anywhere. Availability differs by product and country, and every product shows where it can be used before you buy.'],
            ['Which currencies can I pay in?', 'You can view prices in several currencies. Converted prices are indicative; the exact amount in your payment currency is shown on the payment step before you pay.'],
            ['Is my account secure?', 'You can protect your account with 2-step verification, passkeys and trusted devices. A verification code is always required before money moves, and card details are handled on the payment provider\'s secure page.'],
            ['What if something goes wrong with an order?', 'If an order fails after payment, it is refunded. If a code does not work, contact support from the order page and we investigate with the supplier.'],
            ['Can my business use NESVRA?', 'Yes. Agents sell to walk-in customers, merchants add products to their store or app, corporates buy for staff and customers with approvals, developers integrate the API, and partners launch white-label stores.'],
            ['Do I need an account to buy?', 'You can browse without one. An account keeps your codes, receipts, saved numbers and eSIMs in one place and lets you protect purchases with 2-step verification.'],
        ];
        require __DIR__ . '/partials/faq-section.php';
        ?>

        <?php
        $guideArticles = [
            [
                'date'    => 'Nov 20, 2026',
                'read'    => '7 min read',
                'title'   => 'How to Buy International Gift Cards Online',
                'excerpt' => 'Buying a gift card for someone in another country is easy once you know about regions, currencies and delivery. Here is a simple checklist.',
                'image'   => '../assets/img/media/happy-customer.webp',
                'alt'     => 'Customer buying a digital gift card online on a phone',
                'href'    => '#gift-cards',
            ],
            [
                'date'    => 'Nov 18, 2026',
                'read'    => '6 min read',
                'title'   => 'How to Recharge a Mobile Phone from Another Country',
                'excerpt' => 'You can top up a family member\'s phone from anywhere in a minute. All you need is the right number format, the network and an amount.',
                'image'   => '../assets/img/media/phone-hand.webp',
                'alt'     => 'Hand holding a smartphone during an international airtime recharge',
                'href'    => '#airtime',
            ],
            [
                'date'    => 'Nov 15, 2026',
                'read'    => '6 min read',
                'title'   => 'What Is an eSIM and How Does It Work?',
                'excerpt' => 'An eSIM is a SIM card built into your phone. Instead of inserting plastic, you download a mobile plan. Here is what that means for you.',
                'image'   => '../assets/img/media/happy-traveller.webp',
                'alt'     => 'Traveller using mobile data abroad with a travel eSIM',
                'href'    => '#esim',
            ],
        ];
        ?>

        <!-- Helpful Guides / Blog Section (Minimal Editorial Layout) -->
        <section id="resources" class="relative z-10 w-full bg-white py-20 font-body text-dark sm:py-28">
            <div class="mx-auto max-w-[1320px] px-6 sm:px-10 lg:px-16">

                <!-- Centered Header -->
                <div class="mx-auto max-w-xl text-center" data-aos="fade-up">
                    <h2 class="section-title mt-0">Read our latest guides</h2>
                    <p class="section-lead mx-auto mt-3.5 max-w-md">
                        Practical how-tos for eSIM, recharge, gift cards and staying safe online.
                    </p>
                </div>

                <!-- 3 Borderless Editorial Blog Cards (Reusable Component: app/partials/blog-card.php) -->
                <div class="mobile-card-row mt-14 grid grid-cols-1 gap-7 sm:grid-cols-2 md:grid-cols-3 lg:gap-8">
                    <?php foreach ($guideArticles as $index => $article): ?>
                        <?php require __DIR__ . '/partials/blog-card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <!-- Centered Primary Action -->
                <div class="mt-12 text-center" data-aos="fade-up" data-aos-delay="120">
                    <a href="blog.php" class="group btn-primary">
                        <span>View all articles</span>
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </div>

            </div>
        </section>

    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
