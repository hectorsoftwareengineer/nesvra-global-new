<?php
/**
 * Reusable Full-Bleed 3D Gift / Product Card Component
 *
 * Expected variables in scope:
 * - $card  (array): slug, brand, name, category, region, price_from, logo, colors [c1, c2]
 *                   optional: label (default 'Gift Card'), cat (default 'gift-cards'),
 *                   href (default '#gift-{slug}'), available (default true)
 * - $index (int):   optional index for AOS stagger delay (default 0)
 */
$c1 = htmlspecialchars($card['colors'][0] ?? '#081F5C', ENT_QUOTES, 'UTF-8');
$c2 = htmlspecialchars($card['colors'][1] ?? '#2563FF', ENT_QUOTES, 'UTF-8');
$slug = htmlspecialchars($card['slug'] ?? '', ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars($card['name'] ?? '', ENT_QUOTES, 'UTF-8');
$brand = htmlspecialchars($card['brand'] ?? '', ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars($card['category'] ?? '', ENT_QUOTES, 'UTF-8');
$region = htmlspecialchars($card['region'] ?? 'Global', ENT_QUOTES, 'UTF-8');
$logo = htmlspecialchars($card['logo'] ?? '', ENT_QUOTES, 'UTF-8');
$cardLabel = htmlspecialchars($card['label'] ?? 'Gift Card', ENT_QUOTES, 'UTF-8');
$cardCat = htmlspecialchars($card['cat'] ?? 'gift-cards', ENT_QUOTES, 'UTF-8');
$cardHref = htmlspecialchars($card['href'] ?? ('#gift-' . ($card['slug'] ?? '')), ENT_QUOTES, 'UTF-8');
$available = $card['available'] ?? true;
$priceFrom = (float) ($card['price_from'] ?? 0);
$discount = (int) ($card['discount'] ?? 0);
$originalPrice = isset($card['original_price']) ? (float) $card['original_price'] : 0.0;
$delay = ((int) ($index ?? 0)) * 75;
?>
<div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="gc-wrap flex">
    <article
        data-card
        data-name="<?= $name ?>"
        data-price="<?= number_format($priceFrom, 2, '.', '') ?>"
        data-cat="<?= $cardCat ?>"
        data-img="<?= $logo ?>"
        data-c1="<?= $c1 ?>"
        data-c2="<?= $c2 ?>"
        data-sub="<?= $category . ' · ' . $region ?>"
        data-label="<?= $cardLabel ?>"
        class="gc group flex w-full flex-col justify-between overflow-hidden rounded-3xl"
        style="--c1: <?= $c1 ?>; --c2: <?= $c2 ?>;"
    >
        <!-- Decorative rings (very subtle, adds a printed-card feel) -->
        <div class="pointer-events-none absolute -right-16 -bottom-20 z-0 h-56 w-56 rounded-full border border-white/10"></div>
        <div class="pointer-events-none absolute -right-8 -bottom-12 z-0 h-40 w-40 rounded-full border border-white/10"></div>

        <div class="gc-content">
            <!-- Logo area -->
            <div class="relative flex h-32 items-center justify-center px-6 pt-4">
                <?php if ($discount > 0): ?>
                    <span class="absolute top-3.5 left-3.5 z-10 inline-flex items-center rounded-full bg-brand-orange px-2.5 py-1 text-[10px] font-bold tracking-wider text-white shadow-sm">
                        -<?= $discount ?>%
                    </span>
                <?php endif; ?>

                <!-- Wishlist Heart -->
                <button
                    type="button"
                    data-wish="<?= $slug ?>"
                    aria-pressed="false"
                    aria-label="Save <?= $name ?> to wishlist"
                    class="absolute top-3.5 right-3.5 z-10 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-white/30 bg-white/20 text-white backdrop-blur-md transition-all duration-200 hover:scale-105 hover:bg-white hover:text-rose-500"
                >
                    <i class="ri-heart-3-line text-sm leading-none"></i>
                </button>

                <img
                    src="<?= $logo ?>"
                    alt="<?= $brand ?> logo"
                    class="h-11 max-w-[140px] object-contain brightness-0 invert drop-shadow-[0_4px_12px_rgba(0,0,0,0.25)] transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110"
                    loading="lazy"
                >
            </div>

            <!-- Title & meta -->
            <div class="px-3.5 sm:px-5">
                <p class="text-[8px] font-semibold uppercase tracking-[0.2em] text-white/70 sm:text-[9px] sm:tracking-[0.24em]"><?= $cardLabel ?></p>

                <h3 class="mt-1 line-clamp-1 font-heading text-sm font-semibold tracking-[-0.015em] text-white [text-shadow:0_1px_8px_rgba(0,0,0,0.18)] sm:text-lg">
                    <a href="<?= $cardHref ?>"><?= $name ?></a>
                </h3>

                <div class="mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[11px] font-medium text-white/80 sm:text-xs">
                    <span><?= $category ?></span>
                    <span aria-hidden="true">&middot;</span>
                    <span class="inline-flex items-center gap-1">
                        <i class="ri-global-line text-[11px] sm:text-xs"></i>
                        <?= $region ?>
                    </span>
                </div>

                <?php if (!$available): ?>
                    <p class="mt-2.5 inline-flex items-center gap-1 rounded-full border border-white/20 bg-black/20 px-2 py-0.5 text-[10px] font-semibold text-white/85 backdrop-blur-md sm:mt-3 sm:px-2.5 sm:py-1 sm:text-[11px]">
                        <i class="ri-close-circle-fill text-xs font-normal text-white/75"></i>
                        <span>Not sold in your market</span>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <div class="gc-content mt-4 px-3.5 pb-3.5 sm:mt-5 sm:px-5 sm:pb-5">
            <div class="border-t border-white/25 pt-3 sm:pt-3.5">
                <div class="flex items-baseline justify-between gap-1">
                    <span class="text-[11px] font-medium text-white/75 sm:text-xs">From</span>
                    <div class="flex items-baseline gap-1.5 sm:gap-2">
                        <?php if ($discount > 0 && $originalPrice > $priceFrom): ?>
                            <s class="text-[10px] font-medium text-white/60 sm:text-xs">
                                $<?= number_format($originalPrice, 2) ?>
                            </s>
                        <?php endif; ?>
                        <span class="font-heading text-lg font-semibold tracking-tight text-white [text-shadow:0_1px_8px_rgba(0,0,0,0.18)] sm:text-2xl">
                            $<?= number_format($priceFrom, 2) ?>
                        </span>
                    </div>
                </div>

                <div class="mt-2.5 grid grid-cols-2 gap-1.5 sm:mt-3 sm:gap-2">
                    <a
                        href="<?= $cardHref ?>"
                        class="inline-flex items-center justify-center rounded-full border border-white/35 bg-white/15 px-2 py-1.5 text-[11px] font-semibold text-white backdrop-blur-md transition-all duration-300 hover:bg-white/30 sm:px-3 sm:py-2 sm:text-xs"
                    >
                        Details
                    </a>

                    <button
                        type="button"
                        data-add-cart="<?= $slug ?>"
                        <?= $available ? '' : 'disabled' ?>
                        class="inline-flex cursor-pointer items-center justify-center gap-1 rounded-full bg-white px-2 py-1.5 text-[11px] font-semibold text-dark shadow-[0_8px_16px_-8px_rgba(0,0,0,0.35)] transition-all duration-300 hover:scale-[1.03] hover:shadow-[0_12px_20px_-8px_rgba(0,0,0,0.4)] disabled:cursor-not-allowed disabled:opacity-50 sm:gap-1.5 sm:px-3 sm:py-2 sm:text-xs"
                    >
                        <i class="ri-shopping-cart-2-line text-xs leading-none sm:text-sm"></i>
                        <span>Add</span>
                    </button>
                </div>
            </div>
        </div>
    </article>
</div>
