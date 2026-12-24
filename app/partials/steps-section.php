<?php
/**
 * Reusable Scroll-Timeline Steps Component (extracted from app/index.php #how-it-works)
 *
 * Accepts optional variables (unset automatically at end of include):
 * - $hwId          (string) section id, default 'how-it-works'
 * - $hwBgClass     (string) Tailwind background class, default 'bg-white'
 * - $hwEyebrow     (string) eyebrow label, default 'Simple from start to finish'
 * - $hwEyebrowIcon (string) RemixIcon class, default 'ri-route-line'
 * - $hwTitle       (string) section heading, default 'How NESVRA works'
 * - $hwLead        (string) optional subtitle
 * - $hwSteps       (array)  list of ['num'=>?, 'title'=>..., 'desc'=>...] or [title, desc]
 * - $hwSkin        (string|array) preset name ('royal','orange','coral','violet','mint','blush','navy')
 *                           or custom array ['badge_bg','badge_active_bg','badge_active_color','glow','icon']
 */
$hwPresets = [
    'royal' => [
        'badge_bg'           => 'rgba(37, 99, 255, 0.10)',
        'badge_active_bg'    => 'rgba(37, 99, 255, 0.16)',
        'badge_active_color' => '#081F5C',
        'glow'               => '#2563FF',
        'icon'               => '#FF8A00',
    ],
    'orange' => [
        'badge_bg'           => 'rgba(255, 138, 0, 0.12)',
        'badge_active_bg'    => 'rgba(255, 138, 0, 0.20)',
        'badge_active_color' => '#C25E00',
        'glow'               => '#FF8A00',
        'icon'               => '#FF8A00',
    ],
    'coral' => [
        'badge_bg'           => 'rgba(232, 85, 61, 0.12)',
        'badge_active_bg'    => 'rgba(232, 85, 61, 0.20)',
        'badge_active_color' => '#B83622',
        'glow'               => '#E8553D',
        'icon'               => '#E8553D',
    ],
    'violet' => [
        'badge_bg'           => 'rgba(122, 92, 250, 0.12)',
        'badge_active_bg'    => 'rgba(122, 92, 250, 0.20)',
        'badge_active_color' => '#5A38D4',
        'glow'               => '#7A5CFA',
        'icon'               => '#7A5CFA',
    ],
    'mint' => [
        'badge_bg'           => 'rgba(15, 157, 117, 0.12)',
        'badge_active_bg'    => 'rgba(15, 157, 117, 0.20)',
        'badge_active_color' => '#0B7356',
        'glow'               => '#0F9D75',
        'icon'               => '#0F9D75',
    ],
    'blush' => [
        'badge_bg'           => 'rgba(232, 51, 107, 0.12)',
        'badge_active_bg'    => 'rgba(232, 51, 107, 0.20)',
        'badge_active_color' => '#B51F4E',
        'glow'               => '#E8336B',
        'icon'               => '#E8336B',
    ],
    'navy' => [
        'badge_bg'           => 'rgba(11, 31, 92, 0.10)',
        'badge_active_bg'    => 'rgba(11, 31, 92, 0.18)',
        'badge_active_color' => '#0B1F5C',
        'glow'               => '#0B1F5C',
        'icon'               => '#FF8A00',
    ],
];

$hwSkinKey = $hwSkin ?? 'royal';
$hwColors = is_array($hwSkinKey)
    ? array_merge($hwPresets['royal'], $hwSkinKey)
    : ($hwPresets[$hwSkinKey] ?? $hwPresets['royal']);

$hwSectionId   = $hwId ?? 'how-it-works';
$hwBg          = 'bg-white';
$hwEyebrowText = $hwEyebrow ?? 'Simple from start to finish';
$hwIconClass   = $hwEyebrowIcon ?? 'ri-route-line';
$hwHeading     = $hwTitle ?? 'How NESVRA works';
$hwSubtitle    = $hwLead ?? 'From search to delivery in four steps.';
$hwList        = $hwSteps ?? [];

$hwStyleVars = sprintf(
    '--hw-badge-bg:%s;--hw-badge-active-bg:%s;--hw-badge-active-color:%s;--hw-glow-color:%s;--hw-icon-color:%s;',
    htmlspecialchars($hwColors['badge_bg'], ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($hwColors['badge_active_bg'], ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($hwColors['badge_active_color'], ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($hwColors['glow'], ENT_QUOTES, 'UTF-8'),
    htmlspecialchars($hwColors['icon'], ENT_QUOTES, 'UTF-8')
);
?>
<?php if (!empty($hwList)): ?>
<section
    id="<?= htmlspecialchars($hwSectionId, ENT_QUOTES, 'UTF-8') ?>"
    data-hw-section
    style="<?= $hwStyleVars ?>"
    class="hw-section relative z-10 w-full <?= htmlspecialchars($hwBg, ENT_QUOTES, 'UTF-8') ?> py-20 font-body text-dark sm:py-28"
>
    <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-16">

        <div class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <span class="eyebrow justify-center">
                <i class="<?= htmlspecialchars($hwIconClass, ENT_QUOTES, 'UTF-8') ?> text-sm" style="color: var(--hw-icon-color);"></i>
                <span><?= htmlspecialchars($hwEyebrowText, ENT_QUOTES, 'UTF-8') ?></span>
            </span>
            <h2 class="section-title"><?= htmlspecialchars($hwHeading, ENT_QUOTES, 'UTF-8') ?></h2>
            <?php if ($hwSubtitle !== ''): ?>
                <p class="section-lead mt-3"><?= htmlspecialchars($hwSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        </div>

        <ol data-hw-track class="relative mx-auto mt-16 max-w-5xl list-none sm:mt-20">
            <!-- Centre line: faint full-height track + themed glow that follows the reading line -->
            <div class="pointer-events-none absolute inset-y-0 left-2 w-px md:left-1/2" aria-hidden="true">
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-slate-200 to-transparent"></div>
                <div
                    data-hw-glow
                    class="hw-glow absolute left-0 top-0 h-64 w-px opacity-0"
                ></div>
            </div>

            <?php foreach ($hwList as $si => $step): ?>
                <?php
                $isRight = $si % 2 === 1;
                $sNum    = $step['num'] ?? str_pad((string) ($si + 1), 2, '0', STR_PAD_LEFT);
                $sTitle  = $step['title'] ?? ($step[0] ?? '');
                $sDesc   = $step['desc'] ?? ($step[1] ?? '');
                ?>
                <li
                    data-hw-step
                    data-active="false"
                    class="hw-step relative pb-12 pl-9 md:grid md:min-h-[10.5rem] md:grid-cols-2 md:pb-0 md:pl-0"
                >
                    <div class="<?= $isRight ? 'md:col-start-2 md:pl-20' : 'md:pr-20' ?>">
                        <span class="hw-badge inline-flex rounded-lg px-3.5 py-1.5 text-xs font-medium">
                            Step <?= htmlspecialchars($sNum, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <h3 class="mt-4 font-heading text-xl font-semibold tracking-[-0.025em] text-dark sm:text-[22px]">
                            <?= htmlspecialchars($sTitle, ENT_QUOTES, 'UTF-8') ?>
                        </h3>
                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-soft">
                            <?= htmlspecialchars($sDesc, ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>

    </div>
</section>
<?php endif; ?>
<?php
unset($hwId, $hwBgClass, $hwEyebrow, $hwEyebrowIcon, $hwTitle, $hwLead, $hwSteps, $hwSkin);
?>
