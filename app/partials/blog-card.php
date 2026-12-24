<?php
/**
 * Reusable Minimal Editorial Blog Card Component
 *
 * Expected variables in scope:
 * - $article (array): title, date, read, image, href
 *                     optional: excerpt, alt
 * - $index   (int):   optional index for AOS stagger delay (default 0)
 */
$title   = htmlspecialchars($article['title'] ?? '', ENT_QUOTES, 'UTF-8');
$date    = htmlspecialchars($article['date'] ?? '', ENT_QUOTES, 'UTF-8');
$read    = htmlspecialchars($article['read'] ?? '', ENT_QUOTES, 'UTF-8');
$image   = htmlspecialchars($article['image'] ?? '', ENT_QUOTES, 'UTF-8');
$alt     = htmlspecialchars($article['alt'] ?? ($article['title'] ?? ''), ENT_QUOTES, 'UTF-8');
$href    = htmlspecialchars($article['href'] ?? '#', ENT_QUOTES, 'UTF-8');
$excerpt = htmlspecialchars($article['excerpt'] ?? '', ENT_QUOTES, 'UTF-8');
$delay   = (int) ($index ?? 0) * 80;
?>
<div data-aos="fade-up" data-aos-delay="<?= $delay ?>" class="flex">
    <a href="<?= $href ?>" class="group flex w-full flex-col">
        <div class="h-[350px] w-full overflow-hidden rounded-[20px] bg-[#F5F6F9]">
            <img
                src="<?= $image ?>"
                alt="<?= $alt ?>"
                class="h-full w-full object-cover object-center transition-transform duration-500 ease-[cubic-bezier(0.25,0.8,0.25,1)] group-hover:scale-105"
                loading="lazy">
        </div>

        <p class="mt-4 flex items-center gap-2 text-[13px] font-medium text-soft">
            <span><?= $date ?></span>
            <?php if ($read !== ''): ?>
                <span aria-hidden="true">&bull;</span>
                <span><?= $read ?></span>
            <?php endif; ?>
        </p>

        <h3 class="mt-2 font-heading text-lg font-semibold leading-snug tracking-[-0.015em] text-dark transition-colors duration-200 group-hover:text-royal sm:text-[19px]">
            <?= $title ?>
        </h3>

        <?php if ($excerpt !== ''): ?>
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-soft">
                <?= $excerpt ?>
            </p>
        <?php endif; ?>
    </a>
</div>
