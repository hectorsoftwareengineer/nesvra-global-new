<?php
/**
 * Full-Width Top Campaign Bar (app/partials/campaign.php)
 *
 * Clean, solid-background announcement bar at the very top of the page.
 * Dismissible & admin-configurable via localStorage (`nv_cfg_announcement` / `nv_dismiss_campaign_v1`).
 */
?>
<div
    id="nv-announce-bar"
    role="region"
    aria-label="Campaign announcement"
    class="relative z-40 block w-full bg-[#081F5C] text-white"
>
    <div class="mx-auto flex min-h-[40px] max-w-[1360px] items-center justify-between gap-3 px-4 py-2 sm:px-8">
        <div class="hidden w-6 shrink-0 sm:block" aria-hidden="true"></div>

        <div class="flex min-w-0 flex-1 flex-wrap items-center justify-center gap-x-3 gap-y-1 text-center text-xs sm:text-[13px]">
            <p data-announce-text class="truncate font-medium text-white/95">
                Going away? Install a travel eSIM before you fly and land connected in 190+ countries.
            </p>
            <a
                data-announce-link
                href="esim"
                class="inline-flex shrink-0 items-center gap-1 font-semibold text-white underline decoration-white/45 underline-offset-4 transition hover:text-[#FFB357] hover:decoration-[#FFB357]"
            >
                <span>Shop eSIM plans</span>
                <i class="ri-arrow-right-line text-xs leading-none"></i>
            </a>
        </div>

        <button
            type="button"
            data-dismiss-announce
            aria-label="Dismiss campaign"
            class="flex h-6 w-6 shrink-0 cursor-pointer items-center justify-center rounded-full text-white/75 transition hover:bg-white/10 hover:text-white"
        >
            <i class="ri-close-line text-sm leading-none"></i>
        </button>
    </div>
</div>
