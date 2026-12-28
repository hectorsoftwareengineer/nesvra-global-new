<?php

/**
 * Public Site CTA + Footer (app/partials/footer.php)
 *
 * 1. Floating CTA image card overlaps cleanly onto the white footer top.
 * 2. Crisp white footer blends seamlessly into a soft light-blue cloud horizon at the bottom,
 *    with hairline-separated link columns, large centered NESVRA wordmark, and minimal copyright bar.
 */

$ctaImage = 'assets/images/hero-image.png';

$footerGroups = [
    'Shop' => [
        ['Marketplace', 'marketplace'],
        ['Travel eSIM', 'esim'],
        ['Airtime and data', 'airtime'],
        ['Gift cards', 'gift-cards'],
        ['Gaming', 'gaming'],
        ['Travel', 'travel'],
        ['Pay bills', 'bills'],
    ],
    'Company' => [
        ['About NESVRA', 'about'],
        ['How it works', './#how-it-works'],
        ['Careers', 'careers'],
        ['Newsroom', 'newsroom'],
        ['Contact', 'contact'],
    ],
    'Support' => [
        ['Help Centre', 'help'],
        ['FAQs', 'faqs'],
        ['Track an order', 'track-order'],
        ['Report a problem', 'contact'],
        ['Service status', 'developers?doc=status'],
    ],
    'Business' => [
        ['Become a merchant', 'business-merchants'],
        ['Corporate solutions', 'business-corporate'],
        ['Become an agent', 'business-agents'],
        ['Partners', 'business-partners'],
        ['Developers', 'developers'],
    ],
];

$footerLegal = [
    ['Legal center', 'legal'],
    ['Terms', 'legal?doc=terms'],
    ['Privacy', 'legal?doc=privacy'],
    ['Cookies', 'legal?doc=cookies'],
];

$footerSocials = [
    ['label' => 'NESVRA on X',         'icon' => 'ri-twitter-x-line',       'href' => '#x'],
    ['label' => 'NESVRA on LinkedIn',  'icon' => 'ri-linkedin-box-line',    'href' => '#linkedin'],
    ['label' => 'NESVRA on Instagram', 'icon' => 'ri-instagram-line',       'href' => '#instagram'],
    ['label' => 'NESVRA on Facebook',  'icon' => 'ri-facebook-circle-line', 'href' => '#facebook'],
];

$e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>

<!-- ============ FLOATING CTA CARD (sits cleanly on top of white footer) ============ -->
<div class="relative z-30 -mb-16 px-4 sm:-mb-20 sm:px-6 lg:px-10">
    <section
        aria-labelledby="cta-heading"
        class="relative mx-auto max-w-[1200px] overflow-hidden rounded-[32px] bg-[#0B1F5C] shadow-[0_28px_64px_-20px_rgba(8,31,92,0.38)]">
        <img
            src="<?= $e($ctaImage) ?>"
            alt=""
            aria-hidden="true"
            class="pointer-events-none absolute inset-0 h-full w-full object-cover object-[70%_22%]"
            loading="lazy">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#061233]/85 via-[#061233]/55 to-[#061233]/15"></div>

        <div class="relative z-10 px-6 py-16 sm:px-10 sm:py-20 lg:px-16">
            <h2 id="cta-heading" class="max-w-3xl font-heading text-3xl font-semibold leading-[1.06] tracking-[-0.03em] text-white sm:text-5xl">
                Everything digital, one account away
            </h2>
            <p class="mt-4 max-w-xl text-base leading-relaxed text-white/85 sm:text-lg">
                Create your free account to keep codes, eSIMs, receipts and saved numbers in one place.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-6">
                <a href="register" class="group btn-primary">
                    <span>Create account</span>
                    <i class="ri-arrow-right-s-line"></i>
                </a>
                <a href="business-contact" class="btn-secondary-light">
                    <span>Talk to our business team</span>
                </a>
            </div>
        </div>
    </section>
</div>

<!-- ============ FOOTER (White Top â†’ Light-Blue Cloud Horizon at Bottom) ============ -->
<footer class="relative z-20 w-full overflow-hidden bg-white font-body text-[#4B5563]">

    <!-- Bottom Sky-Blue Cloud Layer (matches cookie banner's crisp cloud treatment) -->
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[360px] overflow-hidden sm:h-[440px]" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-b from-white via-[#B8E1F5]/55 to-[#6CC0E5]/85"></div>
        <img
            src="assets/images/hero-clouds.png"
            alt=""
            class="h-full w-full scale-105 object-cover object-bottom opacity-75 mix-blend-multiply"
            loading="lazy"
        >
        <div class="absolute inset-x-0 top-0 h-36 bg-gradient-to-b from-white via-white/85 to-transparent"></div>
    </div>

    <!-- Main Footer Content -->
    <div class="relative z-10 mx-auto max-w-[1440px] px-6 pt-28 sm:px-10 sm:pt-36 lg:px-16">

        <!-- Top Grid: Brand/Subscribe Left + 4 Hairline-Separated Link Columns Right -->
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-10">

            <!-- Brand Column -->
            <div class="lg:col-span-4 lg:pr-8">
                <a href="./" class="inline-block" aria-label="NESVRA Global home">
                    <img src="assets/img/brand/nesvra-logo.png" alt="NESVRA" class="h-9 w-auto object-contain" loading="lazy">
                </a>

                <p class="mt-4 max-w-sm text-sm leading-relaxed text-[#4B5563]">
                    A global digital marketplace for travel eSIMs, airtime, gift cards, gaming, software, travel and bill payments.
                </p>

                <form
                    action="#newsletter"
                    method="post"
                    onsubmit="event.preventDefault(); this.querySelector('[data-nl-ok]').classList.remove('hidden');"
                    class="mt-6 max-w-sm"
                >
                    <label for="footer-nl-email" class="text-xs font-semibold text-[#111827]">Get new brands and eSIM deals first</label>
                    <div class="mt-2.5 flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-1.5 focus-within:border-[#2F5BFF]">
                        <input
                            id="footer-nl-email"
                            type="email"
                            required
                            placeholder="Email address"
                            class="min-w-0 flex-1 bg-transparent px-3 py-2 text-sm text-[#111827] placeholder:text-slate-400 focus:outline-none"
                        >
                        <button
                            type="submit"
                            class="shrink-0 cursor-pointer rounded-lg bg-[#111827] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#0B1F5C]"
                        >
                            Subscribe
                        </button>
                    </div>
                    <p data-nl-ok role="status" class="mt-2 hidden text-xs font-semibold text-emerald-700">
                        Thanks! Please confirm from the email we send you.
                    </p>
                </form>

                <ul class="mt-6 flex items-center gap-2.5" aria-label="NESVRA on social media">
                    <?php foreach ($footerSocials as $soc): ?>
                        <li>
                            <a
                                href="<?= $e($soc['href']) ?>"
                                aria-label="<?= $e($soc['label']) ?>"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-base text-[#374151] transition hover:border-[#0B1F5C] hover:bg-[#0B1F5C] hover:text-white"
                            >
                                <i class="<?= $e($soc['icon']) ?>" aria-hidden="true"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- 4 Link Columns (clean open spacing, no borders) -->
            <div class="grid grid-cols-2 gap-x-6 gap-y-10 sm:grid-cols-4 lg:col-span-8 lg:gap-8">
                <?php foreach ($footerGroups as $title => $links): ?>
                    <nav aria-label="<?= $e($title) ?>">
                        <h3 class="font-heading text-[13px] font-semibold text-[#111827]"><?= $e($title) ?></h3>
                        <ul class="mt-4 space-y-2.5 text-[13.5px]">
                            <?php foreach ($links as $lnk): ?>
                                <li>
                                    <a href="<?= $e($lnk[1]) ?>" class="font-medium text-[#4B5563] transition hover:text-[#0B1F5C]">
                                        <?= $e($lnk[0]) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </nav>
                <?php endforeach; ?>
            </div>

        </div>

        <!-- Minimal Centered Copyright & Legal Bar Inside the Cloud Horizon -->
        <div class="mt-14 flex flex-col items-center justify-between gap-4 pb-28 pt-6 text-xs text-[#334155] sm:mt-16 sm:flex-row sm:pb-36 lg:pb-48">
            <p class="font-medium">&copy; <?= date('Y') ?> NESVRA Global. All rights reserved.</p>
            <nav aria-label="Legal and policies">
                <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 font-medium">
                    <?php foreach ($footerLegal as $lnk): ?>
                        <li><a href="<?= $e($lnk[1]) ?>" class="transition hover:text-[#0B1F5C]"><?= $e($lnk[0]) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;" class="transition hover:text-[#0B1F5C]">Back to top &uarr;</a></li>
                </ul>
            </nav>
        </div>

    </div>

    <!-- Bleeding wordmark: softly blends and dissolves into the light-blue cloud horizon -->
    <div class="pointer-events-none absolute bottom-0 left-0 w-full select-none px-4" aria-hidden="true">
        <p class="-mb-[0.20em] bg-gradient-to-b from-white/95 via-white/65 to-white/0 bg-clip-text text-center font-heading text-[clamp(9.5rem,33vw,32rem)] font-extrabold leading-[0.8] tracking-tighter text-transparent">
            NESVRA
        </p>
    </div>
</footer>

<?php
if (function_exists('nv_seo_meta')) {
    $nvFooterSeo = nv_seo_meta();
    if (!empty($nvFooterSeo['public'])) {
        $nvBase = nv_seo_base_url();
        $nvOrgLd = [
            '@context'      => 'https://schema.org',
            '@type'         => 'Organization',
            'name'          => 'NESVRA Global',
            'alternateName' => 'NESVRA',
            'url'           => $nvBase . '/',
            'logo'          => $nvBase . '/assets/img/brand/icon-512.png',
            'description'   => 'eSIMs, airtime and data, gift cards, gaming, software, travel and bill payments in one account.',
        ];
        $nvSiteLd = [
            '@context' => 'https://schema.org',
            '@type'    => 'WebSite',
            'name'     => 'NESVRA Global',
            'url'      => $nvBase . '/',
        ];
        echo '<script type="application/ld+json">' . json_encode($nvOrgLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        echo '<script type="application/ld+json">' . json_encode($nvSiteLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
?>
<?php require __DIR__ . '/cookie-banner.php'; ?>
<?php
$rihanaAppPrefix = '';
require __DIR__ . '/rihana-toggle.php';
require __DIR__ . '/rihana-chatbot.php';
require __DIR__ . '/offline-runtime.php';
?>
