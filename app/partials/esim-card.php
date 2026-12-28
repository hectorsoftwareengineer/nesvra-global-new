<?php
/**
 * Reusable Real-SIM Hardware eSIM Card Component
 *
 * Expected variables in scope:
 * - $plan        (array): slug, name, destination, scope ('country'|'regional'|'global'),
 *                         target, data_gb, days, price, networks (array), five_g (bool), hotspot (bool)
 * - $index       (int):   optional index for AOS stagger delay (default 0)
 * - $scopeLabels (array): optional map of scope => label
 */
$defaultScopeLabels = [
    'country' => 'Country eSIM',
    'regional' => 'Regional eSIM',
    'global' => 'Global eSIM',
];
$labelsMap = $scopeLabels ?? $defaultScopeLabels;

$isGlobal = ($plan['scope'] ?? '') === 'global';
$scopeLabel = $labelsMap[$plan['scope'] ?? ''] ?? 'eSIM';
$dataGb = (int) ($plan['data_gb'] ?? 0);
$dataLabel = $dataGb > 0 ? $dataGb . ' GB' : 'Unlimited*';
$fiveG = !empty($plan['five_g']);
$speedBadge = $fiveG ? '5G' : '4G';
$speedNote = $fiveG ? '5G where available' : '4G LTE';
$networksLine = implode(' · ', (array) ($plan['networks'] ?? []));
$flagPath = ($plan['scope'] ?? '') === 'country'
    ? 'assets/img/flags/' . strtolower((string) ($plan['target'] ?? '')) . '.svg'
    : '';
$slug = htmlspecialchars((string) ($plan['slug'] ?? ''), ENT_QUOTES, 'UTF-8');
$planHref = htmlspecialchars((string) ($plan['href'] ?? ('#esim-' . ($plan['slug'] ?? ''))), ENT_QUOTES, 'UTF-8');
$delay = ((int) ($index ?? 0)) * 75;
?>
<div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="sim-wrap flex w-full">
    <article
        data-card
        data-name="<?= htmlspecialchars((string) ($plan['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
        data-price="<?= htmlspecialchars((string) ($plan['price'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>"
        data-sub="<?= htmlspecialchars($dataLabel . ' · ' . (int) ($plan['days'] ?? 0) . ' days · ' . $speedBadge, ENT_QUOTES, 'UTF-8') ?>"
        data-cat="esim"
        data-img="<?= htmlspecialchars($flagPath, ENT_QUOTES, 'UTF-8') ?>"
        data-c1="<?= $isGlobal ? '#081F5C' : '#2563FF' ?>"
        data-c2="<?= $isGlobal ? '#2563FF' : '#081F5C' ?>"
        data-label="<?= htmlspecialchars($scopeLabel, ENT_QUOTES, 'UTF-8') ?>"
        class="sim <?= $isGlobal ? 'sim--global text-white' : 'sim--country text-dark' ?> group flex w-full flex-col justify-between overflow-hidden rounded-[22px] p-5"
    >
        <!-- Card finishing layers -->
        <div class="sim-print" aria-hidden="true"></div>
        <div class="sim-edge" aria-hidden="true"></div>

        <!-- Compare-selected ring (sits inside the card so the notch stays clean) -->
        <div class="pointer-events-none absolute inset-0 z-[3] rounded-[inherit] opacity-0 ring-2 ring-inset transition-opacity duration-300 group-has-[input[data-compare]:checked]:opacity-100 <?= $isGlobal ? 'ring-brand-orange' : 'ring-electric' ?>" aria-hidden="true"></div>

        <div class="sim-content">
            <!-- Top row: gold contact chip + network badge -->
           

            <!-- Scope, destination & partner networks -->
            <div class="mt-2">
               

                <div class="mt-1.5 flex items-center gap-3">
                    <?php if ($flagPath !== ''): ?>
                        <div class="relative h-7 w-7 shrink-0 overflow-hidden rounded-full shadow-[0_2px_6px_rgba(8,31,92,0.25)] ring-2 <?= $isGlobal ? 'ring-white/20' : 'ring-white' ?>">
                            <img
                                src="<?= htmlspecialchars($flagPath, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars((string) ($plan['destination'] ?? ''), ENT_QUOTES, 'UTF-8') ?> flag"
                                class="h-full w-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110"
                                loading="lazy"
                            >
                        </div>
                    <?php elseif ($isGlobal): ?>
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-orange text-white shadow-[0_2px_6px_rgba(0,0,0,0.3)] ring-2 ring-white/20 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
                            <i class="ri-global-line text-base leading-none"></i>
                        </div>
                    <?php else: ?>
                        <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-royal/10 text-royal shadow-sm ring-2 ring-white transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-110">
                            <i class="ri-earth-line text-base leading-none"></i>
                        </div>
                    <?php endif; ?>

                    <h3 class="font-heading text-lg font-semibold tracking-[-0.015em] <?= $isGlobal ? 'text-white' : 'text-dark' ?>">
                        <?= htmlspecialchars((string) ($plan['destination'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </h3>
                </div>

                <p class="mt-3 truncate text-xs font-medium <?= $isGlobal ? 'text-slate-300' : 'text-soft' ?>" title="<?= htmlspecialchars($networksLine, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($networksLine, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>

            <!-- Data allowance: engraved panel -->
            <div class="mt-4 rounded-xl border px-3.5 py-3 <?= $isGlobal
                ? 'border-white/10 bg-black/20 shadow-[inset_0_2px_6px_rgba(0,0,0,0.35),inset_0_-1px_0_rgba(255,255,255,0.06)]'
                : 'border-[#E6E1D8] bg-[#F7F4EF] shadow-[inset_0_2px_5px_rgba(8,31,92,0.07),inset_0_-1px_0_#fff]' ?>">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-heading text-2xl font-semibold tracking-tight <?= $isGlobal ? 'text-white' : 'text-royal' ?>">
                        <?= htmlspecialchars($dataLabel, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold <?= $isGlobal ? 'bg-white/10 text-slate-200' : 'border border-slate-200/70 bg-white text-dark shadow-sm' ?>">
                        <?= (int) ($plan['days'] ?? 0) ?> days
                    </span>
                </div>
                <p class="mt-1.5 flex items-center gap-1.5 text-[11px] font-medium <?= $isGlobal ? 'text-slate-300/90' : 'text-soft' ?>">
                    <i class="ri-wifi-line text-xs <?= $isGlobal ? 'text-brand-orange' : 'text-royal' ?>"></i>
                    <span><?= !empty($plan['hotspot']) ? 'Hotspot allowed' : 'Data only' ?> · <?= htmlspecialchars($speedNote, ENT_QUOTES, 'UTF-8') ?></span>
                </p>
            </div>
        </div>

        <!-- Bottom: price + compare + details -->
        <div class="sim-content mt-5 border-t pt-4 <?= $isGlobal ? 'border-white/10' : 'border-slate-200/70' ?>">
            <div class="flex items-baseline justify-between">
                <span class="text-xs font-medium <?= $isGlobal ? 'text-slate-300' : 'text-soft' ?>">
                    Prepaid total
                </span>
                <span class="font-heading text-xl font-semibold tracking-tight <?= $isGlobal ? 'text-white' : 'text-dark' ?>">
                    $<?= number_format((float) ($plan['price'] ?? 0), 2) ?>
                </span>
            </div>

            <div class="mt-3.5 grid grid-cols-2 gap-2">
                <label
                    class="group/compare inline-flex cursor-pointer select-none items-center justify-center gap-1.5 rounded-full border px-3 py-2 text-xs font-semibold transition-all duration-300 <?= $isGlobal
                        ? 'border-white/25 bg-white/[0.06] text-slate-100 hover:border-white hover:bg-white/12 has-[:checked]:border-brand-orange has-[:checked]:bg-brand-orange/20 has-[:checked]:text-white'
                        : 'border-slate-200 bg-white text-dark hover:border-royal/40 hover:bg-slate-50 hover:text-royal has-[:checked]:border-electric has-[:checked]:bg-electric/[0.08] has-[:checked]:text-electric' ?>"
                >
                    <input
                        type="checkbox"
                        data-compare
                        value="<?= $slug ?>"
                        class="peer sr-only"
                    >
                    <span
                        class="flex h-3.5 w-3.5 shrink-0 items-center justify-center rounded-[4px] border transition-colors <?= $isGlobal
                            ? 'border-white/40 bg-transparent peer-checked:border-brand-orange peer-checked:bg-brand-orange peer-checked:text-white'
                            : 'border-slate-300 bg-white peer-checked:border-electric peer-checked:bg-electric peer-checked:text-white' ?>"
                        aria-hidden="true"
                    >
                        <i class="ri-check-line text-[10px] font-bold leading-none opacity-0 transition-opacity group-has-[:checked]/compare:opacity-100"></i>
                    </span>
                    <span class="peer-checked:hidden">Compare</span>
                    <span class="hidden peer-checked:inline">Selected</span>
                </label>

                <a
                    href="<?= $planHref ?>"
                    class="inline-flex items-center justify-center gap-1.5 rounded-full px-3 py-2 text-xs font-semibold text-white transition-all duration-300 <?= $isGlobal
                        ? 'bg-brand-orange shadow-[inset_0_1px_0_rgba(255,255,255,0.28),0_3px_6px_-3px_rgba(0,0,0,0.4)] hover:bg-brand-orange/90'
                        : 'bg-royal shadow-[inset_0_1px_0_rgba(255,255,255,0.16),0_3px_6px_-3px_rgba(8,31,92,0.4)] hover:bg-electric' ?>"
                >
                    <span>Details</span>
                    <i class="ri-arrow-right-up-line text-sm leading-none"></i>
                </a>
            </div>
        </div>
    </article>
</div>
