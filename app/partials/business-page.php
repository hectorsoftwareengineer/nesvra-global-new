<?php
/**
 * Reusable Business Page Template (flat, border-minimal, AOS-animated)
 *
 * Expected variable: $biz (array)
 * - eyebrow, title, lead, image, cta [label, href], secondary [label, href] (optional)
 * - benefits [[icon, title, desc, optional href], ...]
 * - steps [[title, desc], ...]
 * - cases [[who, story], ...] (optional)
 * - faqs [[q, a], ...] (optional)
 * - breadcrumb (string)
 */
$pageTitle = ($biz['title'] ?? 'NESVRA Business') . ' | NESVRA Global';
require __DIR__ . '/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/navbar.php'; ?>

    <main id="app">

        <!-- =========================================================
             1. FULL-BLEED 70% HEIGHT HERO (bg-black/50 overlay, zero shadow, zero border)
             ========================================================= -->
        <section class="relative flex h-[70vh] min-h-[520px] max-h-[680px] w-full items-center overflow-hidden font-body text-white">
            <img
                src="<?= htmlspecialchars($biz['image'] ?? '../assets/img/media/cta-wide.webp', ENT_QUOTES, 'UTF-8') ?>"
                alt=""
                class="pointer-events-none absolute inset-0 h-full w-full object-cover object-center"
            >
            <div class="pointer-events-none absolute inset-0 bg-black/50" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto w-full max-w-[1280px] px-6 pb-12 pt-28 sm:px-10 lg:px-16">
                <div class="max-w-3xl" data-aos="fade-up">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-white/80">
                        <a href="index.php" class="transition hover:text-white">Home</a>
                        <?php if (!empty($biz['breadcrumb']) && $biz['breadcrumb'] !== 'Business'): ?>
                            <i class="ri-arrow-right-s-line text-sm"></i>
                            <a href="business.php" class="transition hover:text-white">Business</a>
                        <?php endif; ?>
                        <i class="ri-arrow-right-s-line text-sm"></i>
                        <span class="text-brand-orange"><?= htmlspecialchars($biz['breadcrumb'] ?? 'Business', ENT_QUOTES, 'UTF-8') ?></span>
                    </nav>

                    <h1 class="mt-4 text-balance font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-white sm:text-5xl lg:text-[52px]">
                        <?= htmlspecialchars($biz['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </h1>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">
                        <?= htmlspecialchars($biz['lead'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-6">
                        <a href="<?= htmlspecialchars($biz['cta'][1] ?? 'business-contact.php', ENT_QUOTES, 'UTF-8') ?>" class="group btn-primary">
                            <span><?= htmlspecialchars($biz['cta'][0] ?? 'Talk to our team', ENT_QUOTES, 'UTF-8') ?></span>
                            <i class="ri-arrow-right-s-line"></i>
                        </a>
                        <?php if (!empty($biz['secondary'])): ?>
                            <a
                                href="<?= htmlspecialchars($biz['secondary'][1], ENT_QUOTES, 'UTF-8') ?>"
                                class="btn-secondary-light"
                            >
                                <span><?= htmlspecialchars($biz['secondary'][0], ENT_QUOTES, 'UTF-8') ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
             2. WHAT YOU GET (Clean Open Grid, Zero Section Borders)
             ========================================================= -->
        <section class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-brand-orange"><?= htmlspecialchars($biz['eyebrow'] ?? 'What you get', ENT_QUOTES, 'UTF-8') ?></p>
                    <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                        <?= htmlspecialchars($biz['benefits_title'] ?? 'Built for scale and clarity', ENT_QUOTES, 'UTF-8') ?>
                    </h2>
                </div>

                <?php $bCount = count($biz['benefits'] ?? []); ?>
                <div class="mt-12 grid grid-cols-1 gap-x-10 gap-y-10 sm:grid-cols-2 <?= $bCount % 3 === 0 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' ?>">
                    <?php foreach (($biz['benefits'] ?? []) as $idx => $pt): ?>
                        <?php $hasLink = isset($pt[3]) && $pt[3] !== ''; ?>
                        <div class="border-t border-slate-200/80 pt-6" data-aos="fade-up" data-aos-delay="<?= ($idx % 4) * 60 ?>">
                            <i class="<?= htmlspecialchars($pt[0], ENT_QUOTES, 'UTF-8') ?> text-xl leading-none text-royal"></i>
                            <h3 class="mt-4 font-heading text-lg font-semibold tracking-[-0.015em] text-[#111827]">
                                <?php if ($hasLink): ?>
                                    <a href="<?= htmlspecialchars($pt[3], ENT_QUOTES, 'UTF-8') ?>" class="transition hover:text-brand-orange"><?= htmlspecialchars($pt[1], ENT_QUOTES, 'UTF-8') ?></a>
                                <?php else: ?>
                                    <?= htmlspecialchars($pt[1], ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </h3>
                            <p class="mt-2 text-[14.5px] leading-relaxed text-[#4B5563]"><?= htmlspecialchars($pt[2], ENT_QUOTES, 'UTF-8') ?></p>
                            <?php if ($hasLink): ?>
                                <a href="<?= htmlspecialchars($pt[3], ENT_QUOTES, 'UTF-8') ?>" class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-royal transition hover:text-brand-orange">
                                    <span>Learn more</span>
                                    <i class="ri-arrow-right-line text-xs"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- =========================================================
             3. HOW IT WORKS (Reusable Landing Scroll-Timeline Component)
             ========================================================= -->
        <?php if (!empty($biz['steps'])): ?>
            <?php
            $hwId      = 'how-it-works';
            $hwBgClass = 'bg-[#F9F9FB]';
            $hwEyebrow = 'How it works';
            $hwTitle   = 'From enquiry to live in simple steps';
            $hwLead    = $biz['steps_lead'] ?? '';
            $hwSkin    = $biz['skin'] ?? 'orange';
            $hwSteps   = $biz['steps'];
            require __DIR__ . '/steps-section.php';
            ?>
        <?php endif; ?>

        <!-- =========================================================
             4. WHO IT'S FOR (Flat Editorial Rows — Zero Card Boxes)
             ========================================================= -->
        <?php if (!empty($biz['cases'])): ?>
            <section class="relative z-10 w-full bg-white py-16 font-body sm:py-24">
                <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                    <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                        <div class="lg:col-span-4" data-aos="fade-up">
                            <p class="text-[13px] font-semibold text-royal">Who it is for</p>
                            <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">Built around real teams and counters</h2>
                        </div>

                        <div class="lg:col-span-8">
                            <?php foreach ($biz['cases'] as $idx => $c): ?>
                                <div
                                    data-aos="fade-up"
                                    data-aos-delay="<?= $idx * 60 ?>"
                                    class="grid grid-cols-1 gap-2 border-t border-slate-200/80 py-7 first:border-t-0 first:pt-0 sm:grid-cols-12 sm:items-baseline sm:gap-6"
                                >
                                    <div class="flex items-center gap-3 sm:col-span-5">
                                        <span class="font-heading text-xs font-semibold tabular-nums text-brand-orange">
                                            0<?= $idx + 1 ?>
                                        </span>
                                        <h3 class="font-heading text-lg font-semibold tracking-[-0.015em] text-[#111827]">
                                            <?= htmlspecialchars($c[1], ENT_QUOTES, 'UTF-8') ?>
                                        </h3>
                                    </div>
                                    <p class="text-[15px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                        <?= htmlspecialchars($c[2], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- =========================================================
             5. FAQs (Reusable Split 5/7 Accordion Component)
             ========================================================= -->
        <?php if (!empty($biz['faqs'])): ?>
            <?php
            $faqId      = 'business-faqs';
            $faqBgClass = 'bg-[#F9F9FB]';
            $faqEyebrow = 'Questions';
            $faqTitle   = 'Programme FAQs';
            $faqLead    = 'Programme terms, commission rates and available countries are confirmed during onboarding.';
            $faqItems   = $biz['faqs'];
            require __DIR__ . '/faq-section.php';
            ?>
        <?php endif; ?>

    </main>

    <?php require __DIR__ . '/footer.php'; ?>
</body>

</html>
