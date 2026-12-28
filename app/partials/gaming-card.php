<?php
/**
 * Gaming Digital Key Card: soft cream ticket
 * Works on both white and black section backgrounds (notches are real cut-outs, not painted circles).
 *
 * Expected variables in scope:
 * - $card  (array): slug, brand, name, category, region, price_from, logo, colors [c1, c2]
 *                   optional: discount (int), original_price (float), href (string), available (bool)
 * - $index (int):   optional index for AOS stagger delay (default 0)
 */
$c1 = htmlspecialchars($card['colors'][0] ?? '#FF8A00', ENT_QUOTES, 'UTF-8');
$c2 = htmlspecialchars($card['colors'][1] ?? ($card['colors'][0] ?? '#E86F00'), ENT_QUOTES, 'UTF-8');
$slug = htmlspecialchars((string) ($card['slug'] ?? ''), ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars((string) ($card['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$brand = htmlspecialchars((string) ($card['brand'] ?? ''), ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars((string) ($card['category'] ?? 'Gaming'), ENT_QUOTES, 'UTF-8');
$region = htmlspecialchars((string) ($card['region'] ?? 'Global'), ENT_QUOTES, 'UTF-8');
$logo = htmlspecialchars((string) ($card['logo'] ?? ''), ENT_QUOTES, 'UTF-8');
$cardHref = htmlspecialchars((string) ($card['href'] ?? ('#gaming-' . ($card['slug'] ?? ''))), ENT_QUOTES, 'UTF-8');
$available = $card['available'] ?? true;
$priceFrom = (float) ($card['price_from'] ?? 0);
$discount = (int) ($card['discount'] ?? 0);
$originalPrice = isset($card['original_price']) ? (float) $card['original_price'] : 0.0;
$delay = ((int) ($index ?? 0)) * 75;
?>

<div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="gm-wrap flex">
    <article
        data-card
        data-name="<?= $name ?>"
        data-price="<?= number_format($priceFrom, 2, '.', '') ?>"
        data-cat="gaming"
        data-img="<?= $logo ?>"
        data-c1="<?= $c1 ?>"
        data-c2="<?= $c2 ?>"
        data-sub="<?= $category . ' · ' . $region ?>"
        data-label="Gaming"
        class="gm-card group relative flex w-full flex-col justify-between text-[#2b2218]"
        style="--accent: <?= $c1 ?>;"
    >
        <!-- Upper body -->
        <div class="p-4 pb-3">
            <!-- Brand tile -->
            <div class="gm-tile flex h-28 items-center justify-center px-4" style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);">
                <!-- Tiny confetti -->
                <span class="pointer-events-none absolute left-5 bottom-4 h-1.5 w-1.5 rounded-full bg-white/45"></span>
                <span class="pointer-events-none absolute left-11 top-5 h-1 w-1 rounded-full bg-white/50"></span>
                <span class="pointer-events-none absolute right-16 top-4 h-2 w-2 rounded-full border border-white/40"></span>

                <?php if ($discount > 0): ?>
                    <span class="absolute left-2.5 top-2.5 z-10 inline-flex items-center rounded-full bg-[#fffaf0] px-2 py-0.5 text-[10px] font-bold tracking-wide text-[#2b2218] shadow-sm">
                        -<?= $discount ?>%
                    </span>
                <?php endif; ?>

                <button
                    type="button"
                    data-wish="<?= $slug ?>"
                    aria-pressed="false"
                    aria-label="Save <?= $name ?> to wishlist"
                    class="absolute right-2.5 top-2.5 z-10 flex h-7 w-7 cursor-pointer items-center justify-center rounded-full bg-white/25 text-white backdrop-blur-sm transition-all duration-200 hover:scale-105 hover:bg-white hover:text-rose-500"
                >
                    <i class="ri-heart-3-line text-xs leading-none"></i>
                </button>

                <?php if ($logo !== ''): ?>
                    <img
                        src="<?= $logo ?>"
                        alt="<?= $brand ?> logo"
                        class="gm-logo relative z-[1] h-9 max-w-[120px] object-contain brightness-0 invert drop-shadow-[0_2px_8px_rgba(0,0,0,0.18)]"
                        loading="lazy"
                    >
                <?php else: ?>
                    <span class="gm-logo relative z-[1] font-heading text-xl font-semibold tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.18)] sm:text-2xl">
                        <?= $brand ?>
                    </span>
                <?php endif; ?>

                <!-- Original gamepad buddy -->
                <svg class="gm-buddy" viewBox="0 0 56 40" fill="none" aria-hidden="true">
                    <g class="gm-bob">
                        <!-- Body -->
                        <path d="M10 15C10 8.5 14 5 20.5 5H35.5C42 5 46 8.5 46 15C46 22 48 30 43 34C39.6 36.4 36 33.8 34 30H22C20 33.8 16.4 36.4 13 34C8 30 10 22 10 15Z" fill="#fff7e6" />
                        <path d="M10.6 24c.6 4 1.6 7 4 9.2" stroke="#000" stroke-opacity=".06" stroke-width="2" stroke-linecap="round" />
                        <!-- Top highlight -->
                        <path d="M15 11c2-3 5-4.2 9-4.2" stroke="#fff" stroke-width="1.6" stroke-linecap="round" opacity=".9" />
                        <!-- Plus + buttons -->
                        <path d="M15 8.6v3.6M13.2 10.4h3.6" stroke="<?= $c2 ?>" stroke-width="1.4" stroke-linecap="round" />
                        <circle cx="41" cy="9.6" r="1.3" fill="<?= $c1 ?>" />
                        <circle cx="43.6" cy="13" r="1.3" fill="<?= $c2 ?>" opacity=".7" />
                        <!-- Face -->
                        <ellipse class="gm-eye" cx="22" cy="15" rx="1.7" ry="2.2" fill="#2b2218" />
                        <ellipse class="gm-eye" cx="34" cy="15" rx="1.7" ry="2.2" fill="#2b2218" />
                        <circle cx="22.6" cy="14.2" r=".6" fill="#fff" />
                        <circle cx="34.6" cy="14.2" r=".6" fill="#fff" />
                        <ellipse cx="17.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75" />
                        <ellipse cx="38.5" cy="20" rx="3" ry="1.8" fill="#ff9db0" opacity=".75" />
                        <path d="M25.5 19.4c1.2 1.6 3.8 1.6 5 0" stroke="#2b2218" stroke-width="1.4" stroke-linecap="round" />
                    </g>
                    <!-- Sparkle -->
                    <path class="gm-twinkle" d="M51 3l1 2.5 2.5 1-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1z" fill="#fff" />
                </svg>
            </div>

            <!-- Title & meta -->
            <div class="px-1 pt-4">
                <h3 class="font-heading text-base font-semibold leading-snug tracking-[-0.015em] text-[#2b2218]">
                    <a href="<?= $cardHref ?>"><?= $name ?></a>
                </h3>

                <div class="mt-1 flex items-center gap-1.5 text-xs font-medium text-[#8b7e6a]">
                    <span><?= $category ?></span>
                    <span aria-hidden="true">&middot;</span>
                    <span class="inline-flex items-center gap-1">
                        <i class="ri-global-line text-xs"></i>
                        <?= $region ?>
                    </span>
                </div>

                <?php if ($available): ?>
                    <p class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        In stock
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Lower stub: dashed tear line runs between the two notches -->
        <div class="relative flex h-[116px] flex-col justify-between px-5 pt-3.5 pb-[18px]">
            <span class="pointer-events-none absolute left-[18px] right-[18px] top-0 border-t-[1.5px] border-dashed border-[#dccfb4]" aria-hidden="true"></span>

            <div class="flex items-baseline justify-between">
                <span class="text-xs font-medium text-[#8b7e6a]">From</span>
                <div class="flex items-baseline gap-2">
                    <?php if ($discount > 0 && $originalPrice > $priceFrom): ?>
                        <s class="text-xs font-medium text-[#b3a68f]">$<?= number_format($originalPrice, 2) ?></s>
                    <?php endif; ?>
                    <span class="font-heading text-xl font-semibold tracking-tight text-[#2b2218]">
                        $<?= number_format($priceFrom, 2) ?>
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a
                    href="<?= $cardHref ?>"
                    class="inline-flex items-center justify-center rounded-full border border-[#e0d3b8] bg-transparent px-3 py-2 text-xs font-semibold text-[#2b2218] transition-all duration-300 hover:bg-[#f1e8d3]"
                >
                    Details
                </a>

                <button
                    type="button"
                    data-add-cart="<?= $slug ?>"
                    <?= $available ? '' : 'disabled' ?>
                    class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full bg-[#2b2218] px-3 py-2 text-xs font-semibold text-[#fffaf0] transition-all duration-300 hover:bg-[#46372a] disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <i class="ri-shopping-cart-2-line text-sm leading-none"></i>
                    <span>Add</span>
                </button>
            </div>
        </div>
    </article>
</div>
