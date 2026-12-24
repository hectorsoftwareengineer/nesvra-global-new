<?php

declare(strict_types=1);
$pageTitle = 'About NESVRA | NESVRA Global';

$metrics = [
    ['22',  'Local markets served directly'],
    ['249', 'Countries & territories for eSIM'],
    ['8',   'Digital services in one account'],
    ['24/7','Automated delivery & support'],
];

$values = [
    ['01', 'Clarity before checkout', 'Every product shows its region, currency, delivery estimate and cancellation rule before you pay. No hidden surcharges or guesswork.'],
    ['02', 'Built for real borders', 'Families, travellers and businesses move across currencies every day. We design workflows around real international numbers, regions and networks.'],
    ['03', 'One platform, two audiences', 'Everyday shoppers and high-volume agents, merchants and developers run on the same reliable catalogue and verified supply rails.'],
    ['04', 'Security by default', 'Passkeys, 2-step verification, trusted devices and payment-provider isolation protect every wallet and digital code.'],
];

$links = [
    ['How NESVRA works', 'From search to verified delivery in four clear steps.', 'index.php#how-it-works'],
    ['Our eight services', 'eSIM, airtime, data, gift cards, gaming, software, travel and bills.', 'marketplace.php'],
    ['Countries & coverage', 'Check exact availability across markets before buying or integrating.', 'country-guides.php'],
    ['Trust & security', 'How we protect accounts, payments and API traffic.', 'security.php'],
    ['Partnerships', 'Direct supply, reseller distribution and white-label launches.', 'business-partners.php'],
    ['Careers', 'Join our remote-first team building cross-border digital commerce.', 'careers.php'],
];

require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- =========================================================
             1. EDITORIAL HERO (Chatwoot/Stripe 12-Col Rhythm)
             ========================================================= -->
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-14 pt-32 font-body sm:pb-20 sm:pt-40">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-4xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#2F5BFF]">About NESVRA</p>
                    <h1 class="mt-4 text-balance font-heading text-4xl font-semibold leading-[1.05] tracking-[-0.035em] text-[#111827] sm:text-6xl">
                        One global marketplace for everything digital
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-[#4B5563]">
                        NESVRA brings travel eSIMs, international airtime, gift cards, gaming credits, software licences, utility bills and travel bookings into one trusted account for people and businesses worldwide.
                    </p>
                </div>

                <!-- Atmospheric Visual Break -->
                <div class="mt-14 overflow-hidden rounded-[28px] bg-[#F1F5F9]" data-aos="fade-up" data-aos-delay="80">
                    <img
                        src="../assets/img/media/cta-wide.webp"
                        alt="NESVRA global digital commerce"
                        class="h-[280px] w-full object-cover object-center sm:h-[400px] lg:h-[460px]"
                    >
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. MISSION & KEY METRICS (Clean Hairline Numbers)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-5" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-brand-orange">Our mission</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            Make cross-border digital purchases effortless
                        </h2>
                    </div>
                    <div class="space-y-5 text-[15.5px] leading-relaxed text-[#4B5563] lg:col-span-7" data-aos="fade-up" data-aos-delay="60">
                        <p>
                            Buying a gift card for someone in another country, landing abroad with working mobile data, or topping up a family member's phone shouldn't require five different apps, confusing region rules or unpredictable fees.
                        </p>
                        <p>
                            We built NESVRA to solve that in one place: verified suppliers, transparent local pricing and instant digital delivery for individuals, alongside agent workspaces, merchant tools and clean developer APIs for businesses scaling across borders.
                        </p>
                    </div>
                </div>

                <!-- 4-Column Metric Strip -->
                <div class="mt-16 grid grid-cols-2 gap-x-8 gap-y-8 border-t border-[#EAECEF] pt-12 lg:grid-cols-4">
                    <?php foreach ($metrics as $idx => $m): ?>
                        <div data-aos="fade-up" data-aos-delay="<?= $idx * 60 ?>">
                            <p class="font-heading text-4xl font-semibold tracking-[-0.03em] text-[#0B1F5C] sm:text-5xl">
                                <?= htmlspecialchars($m[0], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="mt-2 text-sm font-medium text-[#4B5563]"><?= htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. OPERATING PRINCIPLES (Flat Numbered Hairline Rows)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-20">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-4" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-[#2F5BFF]">How we build</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            Principles we don't compromise
                        </h2>
                    </div>

                    <div class="lg:col-span-8">
                        <?php foreach ($values as $idx => $v): ?>
                            <div
                                data-aos="fade-up"
                                data-aos-delay="<?= $idx * 50 ?>"
                                class="grid grid-cols-1 gap-2 border-t border-[#EAECEF] py-7 first:border-t-0 first:pt-0 sm:grid-cols-12 sm:items-baseline sm:gap-6"
                            >
                                <div class="flex items-center gap-3 sm:col-span-5">
                                    <span class="font-heading text-xs font-semibold tabular-nums text-brand-orange"><?= htmlspecialchars($v[0], ENT_QUOTES, 'UTF-8') ?></span>
                                    <h3 class="font-heading text-lg font-semibold text-[#111827]"><?= htmlspecialchars($v[1], ENT_QUOTES, 'UTF-8') ?></h3>
                                </div>
                                <p class="text-[15px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                    <?= htmlspecialchars($v[2], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             4. EXPLORE NESVRA (Clean Directory Rows)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white pb-24 pt-10 font-body sm:pb-32">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <h2 class="font-heading text-2xl font-semibold tracking-[-0.02em] text-[#111827]" data-aos="fade-up">Explore more about NESVRA</h2>

                <div class="mt-8 grid grid-cols-1 gap-x-10 gap-y-2 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($links as $idx => $l): ?>
                        <a
                            href="<?= htmlspecialchars($l[2], ENT_QUOTES, 'UTF-8') ?>"
                            data-aos="fade-up"
                            data-aos-delay="<?= ($idx % 3) * 50 ?>"
                            class="group border-t border-[#EAECEF] py-6 transition"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-heading text-base font-semibold text-[#111827] transition group-hover:text-[#2F5BFF]"><?= htmlspecialchars($l[0], ENT_QUOTES, 'UTF-8') ?></h3>
                                <i class="ri-arrow-right-line text-base text-[#9CA3AF] transition-transform duration-200 group-hover:translate-x-1 group-hover:text-[#2F5BFF]"></i>
                            </div>
                            <p class="mt-1.5 text-sm leading-relaxed text-[#4B5563]"><?= htmlspecialchars($l[1], ENT_QUOTES, 'UTF-8') ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
