<?php
/**
 * Software & Subscriptions License Ticket
 * Bold brand colour block with generated contour art, big editorial type,
 * perforated tear line (real cut-out notches, works on white or black sections) and a barcode stub.
 *
 * Expected variables in scope:
 * - $card  (array): slug, brand, name, category, region, price_from, logo, colors [c1, c2]
 *                   optional: discount (int), original_price (float), href (string), available (bool)
 * - $index (int):   optional index for AOS stagger delay (default 0)
 */
$c1 = htmlspecialchars($card['colors'][0] ?? '#2563FF', ENT_QUOTES, 'UTF-8');
$c2 = htmlspecialchars($card['colors'][1] ?? ($card['colors'][0] ?? '#081F5C'), ENT_QUOTES, 'UTF-8');
$slug = htmlspecialchars((string) ($card['slug'] ?? ''), ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars((string) ($card['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$brand = htmlspecialchars((string) ($card['brand'] ?? ''), ENT_QUOTES, 'UTF-8');
$category = htmlspecialchars((string) ($card['category'] ?? 'Software'), ENT_QUOTES, 'UTF-8');
$region = htmlspecialchars((string) ($card['region'] ?? 'Global'), ENT_QUOTES, 'UTF-8');
$logo = htmlspecialchars((string) ($card['logo'] ?? ''), ENT_QUOTES, 'UTF-8');
$cardHref = htmlspecialchars((string) ($card['href'] ?? ('#software-' . ($card['slug'] ?? ''))), ENT_QUOTES, 'UTF-8');
$available = $card['available'] ?? true;
$priceFrom = (float) ($card['price_from'] ?? 0);
$discount = (int) ($card['discount'] ?? 0);
$originalPrice = isset($card['original_price']) ? (float) $card['original_price'] : 0.0;
$delay = ((int) ($index ?? 0)) * 75;

/* ------------------------------------------------------------------
 * Generated art, seeded by the slug so every product gets its own
 * stable contour pattern and barcode.
 * ------------------------------------------------------------------ */
$seed = crc32((string) ($card['slug'] ?? 'sw'));
$rnd = static function () use (&$seed): float {
    $seed = ($seed * 1664525 + 1013904223) % 4294967296;
    return $seed / 4294967296;
};

// Wobbly concentric contour rings (like a topographic map / wood grain)
$p1 = $rnd() * 6.2832;
$p2 = $rnd() * 6.2832;
$p3 = $rnd() * 6.2832;
$cx = 232;
$cy = 118;
$ringCount = 11;
$segments = 56;
$rings = [];
for ($k = 0; $k < $ringCount; $k++) {
    $base = 10 + $k * 12;
    $d = '';
    for ($j = 0; $j < $segments; $j++) {
        $th = $j / $segments * 6.2832;
        $wob = 0.11 * sin(2 * $th + $p1) + 0.07 * sin(3 * $th + $p2) + 0.045 * sin(5 * $th + $p3);
        $r = $base * (1 + $wob * (1 + $k * 0.06));
        $x = $cx + $r * cos($th) * 1.15;
        $y = $cy + $r * sin($th) * 0.9;
        $d .= ($j === 0 ? 'M' : 'L') . number_format($x, 1, '.', '') . ' ' . number_format($y, 1, '.', '');
    }
    $rings[] = $d . 'Z';
}

// Barcode (decorative)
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
?>

<div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="sw-wrap flex">
    <article
        data-card
        data-name="<?= $name ?>"
        data-price="<?= number_format($priceFrom, 2, '.', '') ?>"
        data-cat="digital-products"
        data-img="<?= $logo ?>"
        data-c1="<?= $c1 ?>"
        data-c2="<?= $c2 ?>"
        data-sub="<?= $category . ' · ' . $region ?>"
        data-label="Software"
        class="sw-ticket group relative flex w-full flex-col justify-between"
        style="--c1: <?= $c1 ?>; --c2: <?= $c2 ?>;"
    >
        <div>
            <!-- Brand colour block with generated contour art -->
            <div class="sw-block h-36 px-5 pt-5" style="background: linear-gradient(135deg, <?= $c1 ?> 0%, <?= $c2 ?> 100%);">
                <svg class="sw-contour" viewBox="0 0 300 150" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
                    <?php foreach ($rings as $k => $ringPath): ?>
                        <path class="<?= $k % 2 === 0 ? 'sw-ring-a' : 'sw-ring-b' ?>" d="<?= $ringPath ?>" />
                    <?php endforeach; ?>
                </svg>

                <div class="relative z-[1] flex items-start justify-between">
                    <?php if ($logo !== ''): ?>
                        <img
                            src="<?= $logo ?>"
                            alt="<?= $brand ?> logo"
                            class="h-9 max-w-[130px] object-contain object-left brightness-0 invert drop-shadow-[0_2px_8px_rgba(0,0,0,0.18)]"
                            loading="lazy"
                        >
                    <?php else: ?>
                        <span class="font-heading text-xl font-semibold tracking-tight text-white drop-shadow-[0_2px_8px_rgba(0,0,0,0.18)] sm:text-2xl">
                            <?= $brand ?>
                        </span>
                    <?php endif; ?>

                    <div class="flex items-center gap-1.5">
                        <?php if ($discount > 0): ?>
                            <span class="inline-flex items-center rounded-full bg-[#fffefb] px-2 py-0.5 text-[10px] font-bold tracking-wide text-dark shadow-sm">
                                -<?= $discount ?>%
                            </span>
                        <?php endif; ?>

                        <button
                            type="button"
                            data-wish="<?= $slug ?>"
                            aria-pressed="false"
                            aria-label="Save <?= $name ?> to wishlist"
                            class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full bg-white/25 text-white backdrop-blur-sm transition-all duration-200 hover:scale-105 hover:bg-white hover:text-rose-500"
                        >
                            <i class="ri-heart-3-line text-xs leading-none"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Editorial title block -->
            <div class="px-5 pt-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-soft"><?= $category ?></p>

                <h3 class="mt-1.5 font-heading text-[22px] font-semibold leading-[1.05] tracking-[-0.03em] text-dark">
                    <a href="<?= $cardHref ?>"><?= $name ?></a>
                </h3>

                <div class="mt-3 space-y-0.5">
                    <p class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.06em] text-dark">
                        <i class="ri-global-line text-xs"></i>
                        <?= $region ?>
                    </p>
                    <?php if (!$available): ?>
                        <p class="flex items-center gap-1.5 text-[11px] font-semibold text-amber-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                            Not sold in your market
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Stub: dashed tear line between the notches, price + barcode, actions -->
        <div class="relative mt-4 flex h-[124px] flex-col justify-between px-5 pt-3.5 pb-[18px]">
            <span class="pointer-events-none absolute left-[18px] right-[18px] top-0 border-t-[1.5px] border-dashed border-slate-300" aria-hidden="true"></span>

            <div class="flex items-end justify-between gap-3">
                <div>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-soft">From</span>
                    <div class="flex items-baseline gap-2">
                        <span class="font-heading text-2xl font-semibold leading-none tracking-[-0.02em] text-dark">
                            $<?= number_format($priceFrom, 2) ?>
                        </span>
                        <?php if ($discount > 0 && $originalPrice > $priceFrom): ?>
                            <s class="text-xs font-medium text-slate-400">$<?= number_format($originalPrice, 2) ?></s>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="relative h-8 w-[104px] shrink-0 text-dark" aria-hidden="true">
                    <svg viewBox="0 0 100 30" preserveAspectRatio="none" class="h-full w-full" fill="currentColor">
                        <path d="<?= $bars ?>" />
                    </svg>
                    <span class="sw-scan"></span>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-2">
                <a
                    href="<?= $cardHref ?>"
                    class="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-dark transition-all duration-300 hover:border-royal/40 hover:bg-slate-50 hover:text-royal"
                >
                    Details
                </a>

                <button
                    type="button"
                    data-add-cart="<?= $slug ?>"
                    <?= $available ? '' : 'disabled' ?>
                    class="inline-flex cursor-pointer items-center justify-center gap-1.5 rounded-full bg-royal px-3 py-2 text-xs font-semibold text-white transition-all duration-300 hover:bg-electric disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <i class="ri-shopping-cart-2-line text-sm leading-none"></i>
                    <span>Add</span>
                </button>
            </div>
        </div>
    </article>
</div>
