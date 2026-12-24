<?php
/**
 * Reusable FAQ Accordion Component (smooth 320ms animation, clean white surface, site typography)
 *
 * Accepts optional variables (unset automatically at end of include):
 * - $faqId      (string) section id, default 'faq'
 * - $faqBgClass (string) background class, default 'bg-white'
 * - $faqTitle   (string) section heading, default 'Frequently asked questions'
 * - $faqLead    (string) subtitle below heading
 * - $faqCta     (array|null) optional ['label' => '...', 'href' => '...'] for the footer help bar
 * - $faqItems   (array) list of [question, answer]
 */
$faqSectionId = $faqId ?? 'faq';
$faqHeading   = $faqTitle ?? 'Frequently asked questions';
$faqSubtitle  = $faqLead ?? 'Everything you need to know.';
$faqAction    = $faqCta ?? ['label' => 'Contact Support', 'href' => 'business-contact.php'];
$faqList      = $faqItems ?? [];
$faqBg        = 'bg-white';
?>
<?php if (!empty($faqList)): ?>
<section id="<?= htmlspecialchars($faqSectionId, ENT_QUOTES, 'UTF-8') ?>" class="akfaq-section relative z-10 w-full <?= htmlspecialchars($faqBg, ENT_QUOTES, 'UTF-8') ?> py-16 font-body sm:py-24" data-faq-section>
    <div class="mx-auto w-full max-w-[820px] px-6">

        <div data-aos="fade-up">
            <h2 class="section-title text-dark">
                <?= htmlspecialchars($faqHeading, ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <?php if ($faqSubtitle !== ''): ?>
                <p class="section-lead mt-3">
                    <?= htmlspecialchars($faqSubtitle, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Live Search -->
        <div class="relative mt-7" data-aos="fade-up" data-aos-delay="50">
            <svg width="15" height="15" viewBox="0 0 16 16" fill="none" class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true">
                <circle cx="6.5" cy="6.5" r="5" stroke="#64748B" stroke-width="1.5"></circle>
                <line x1="10.5" y1="10.5" x2="14" y2="14" stroke="#64748B" stroke-width="1.5" stroke-linecap="round"></line>
            </svg>
            <input
                type="text"
                data-faq-search
                placeholder="Search questions..."
                aria-label="Search frequently asked questions"
                class="akfaq-search w-full rounded-xl bg-[#F9F9FB] py-3 pl-10 pr-4 text-[14.5px] font-medium leading-none text-dark placeholder:font-normal placeholder:text-slate-400 focus:bg-white focus:outline-none"
            >
        </div>

        <!-- Accordion Items -->
        <div class="mt-4 flex flex-col gap-2" data-faq-list data-aos="fade-up" data-aos-delay="90">
            <?php foreach ($faqList as $fi => $fq): ?>
                <?php $isOpen = $fi === 0; ?>
                <div
                    data-faq-item
                    data-open="<?= $isOpen ? 'true' : 'false' ?>"
                    class="akfaq-item rounded-xl bg-white"
                >
                    <button
                        type="button"
                        data-faq-btn
                        aria-expanded="<?= $isOpen ? 'true' : 'false' ?>"
                        class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left"
                    >
                        <span class="flex flex-1 items-start gap-3">
                            <span class="min-w-[24px] pt-[2px] font-heading text-xs font-semibold tabular-nums text-slate-400">
                                <?= str_pad((string) ($fi + 1), 2, '0', STR_PAD_LEFT) ?>
                            </span>
                            <span class="flex-1 font-heading text-[15.5px] font-semibold leading-[1.4] text-dark">
                                <?= htmlspecialchars($fq[0], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </span>
                        <span class="akfaq-toggle flex h-6 w-6 shrink-0 items-center justify-center rounded-full" data-faq-icon aria-hidden="true">
                            <svg width="11" height="11" viewBox="0 0 10 10" fill="none">
                                <line x1="5" y1="1" x2="5" y2="9" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></line>
                                <line x1="1" y1="5" x2="9" y2="5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"></line>
                            </svg>
                        </span>
                    </button>
                    <div data-faq-body class="akfaq-panel"<?= $isOpen ? ' style="max-height: 400px; opacity: 1;"' : '' ?>>
                        <div class="px-5 pb-5 pl-[56px] text-[14.5px] leading-relaxed text-[#4B5563]">
                            <?= htmlspecialchars($fq[1], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <p data-faq-empty class="mt-4 hidden rounded-xl bg-[#F9F9FB] px-5 py-7 text-center text-[14.5px] font-medium text-soft">
            No questions match your search.
        </p>

        <!-- Footer Help Strip -->
        <?php if (!empty($faqAction['label']) && !empty($faqAction['href'])): ?>
            <div class="akfaq-footer mt-6 flex flex-wrap items-center justify-between gap-4 rounded-xl px-5 py-4" data-aos="fade-up" data-aos-delay="120">
                <div class="flex flex-col gap-0.5">
                    <span class="font-heading text-[14.5px] font-semibold leading-[1.35] text-dark">Still have questions?</span>
                    <span class="text-[13.5px] leading-[1.5] text-[#4B5563]">We're here to help.</span>
                </div>
                <a
                    href="<?= htmlspecialchars($faqAction['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="akfaq-cta inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl bg-white px-4 py-2.5 text-[13px] font-semibold leading-none text-dark transition hover:bg-dark hover:text-white"
                >
                    <span><?= htmlspecialchars($faqAction['label'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>
<?php
unset($faqId, $faqBgClass, $faqEyebrow, $faqTitle, $faqLead, $faqCta, $faqItems);
?>
