<?php
/**
 * Reusable Wide Cloud-Topped Cookie Consent Banner (app/partials/cookie-banner.php)
 *
 * - Wide rounded-[28px] banner with soft sky-blue hero-clouds header melting into white
 * - Left-aligned copy matching core demo wording + link to Cookie Policy
 * - 3 action buttons on one row: Accept all, Necessary only, Reject
 * - Syncs with localStorage.nv_cookie_consent (shared with app/legal.php?doc=cookies)
 */
?>
<div
    id="nv-cookie-banner"
    role="region"
    aria-label="Cookie preferences"
    class="fixed bottom-4 left-4 right-4 z-[140] hidden max-w-[700px] font-body opacity-0 translate-y-4 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] sm:bottom-6 sm:left-6 sm:right-auto sm:w-[700px]"
>
    <div class="relative overflow-hidden rounded-[28px] border border-slate-200/80 bg-white shadow-[0_24px_60px_-18px_rgba(8,31,92,0.28)]">

        <!-- Sky-Blue Cloud Header Melting Into Pure White -->
        <div class="pointer-events-none relative h-24 w-full overflow-hidden" aria-hidden="true">
            <div class="absolute inset-0 bg-gradient-to-b from-[#6CC0E5]/70 via-[#B8E1F5]/45 to-white"></div>
            <img
                src="assets/images/hero-clouds.png"
                alt=""
                class="h-full w-full scale-110 object-cover object-bottom opacity-65 mix-blend-multiply"
            >
            <div class="absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-white via-white/85 to-transparent"></div>
        </div>

        <!-- Dismiss button -->
        <button
            type="button"
            data-nv-cookie="reject"
            aria-label="Dismiss cookie banner"
            class="absolute right-4 top-4 z-10 flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-slate-600 transition hover:bg-white/70 hover:text-slate-900"
        >
            <i class="ri-close-line text-lg leading-none"></i>
        </button>

        <!-- Left-to-Right Content -->
        <div class="relative z-10 -mt-10 px-6 pb-6 text-left sm:px-7">
            <div class="flex items-center gap-3.5">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border border-slate-100 bg-white text-[#FF8A00] shadow-[0_10px_24px_-8px_rgba(8,31,92,0.22)]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M21 12a9 9 0 1 1-9-9 4 4 0 0 0 4 4 3 3 0 0 0 3 3 2 2 0 0 0 2 2Z" fill="#FFF3E0" stroke="#FF8A00" stroke-width="1.8" stroke-linejoin="round" />
                        <circle cx="9.5" cy="10" r="1.2" fill="#FF8A00" />
                        <circle cx="13.5" cy="14" r="1.2" fill="#FF8A00" />
                        <circle cx="8.5" cy="15.5" r="1" fill="#FF8A00" />
                        <circle cx="15" cy="9.5" r="1" fill="#FF8A00" />
                    </svg>
                </div>
                <h2 class="font-heading text-xl font-semibold leading-tight tracking-[-0.02em] text-[#111827] sm:text-[22px]">
                    Cookies on NESVRA
                </h2>
            </div>

            <p class="mt-3 max-w-2xl text-[13.5px] leading-relaxed text-[#4B5563]">
                We use necessary cookies to remember your country, language, currency and cart. With your permission we also use analytics and marketing cookies. Read our
                <a href="legal.php?doc=cookies" class="font-semibold text-[#111827] underline decoration-slate-300 underline-offset-2 transition hover:text-[#0B57D0]">Cookie Policy</a>
                or change your choice at any time.
            </p>

            <!-- 3 Action Buttons on One Row -->
            <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                <button
                    type="button"
                    data-nv-cookie="all"
                    class="btn-primary w-full"
                >
                    <span>Accept all</span>
                    <i class="ri-arrow-right-s-line"></i>
                </button>

                <button
                    type="button"
                    data-nv-cookie="necessary"
                    class="w-full cursor-pointer rounded-full border border-slate-200 bg-white px-5 py-2.5 text-[13.5px] font-medium text-[#111827] transition hover:border-slate-300 hover:bg-[#F8FAFC]"
                >
                    Necessary only
                </button>

                <button
                    type="button"
                    data-nv-cookie="reject"
                    class="w-full cursor-pointer rounded-full border border-slate-200 bg-[#F8FAFC] px-5 py-2.5 text-[13.5px] font-medium text-[#4B5563] transition hover:border-slate-300 hover:bg-slate-100 hover:text-[#111827]"
                >
                    Reject
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    (function() {
        var KEY = 'nv_cookie_consent';
        var el = document.getElementById('nv-cookie-banner');
        if (!el) return;

        var existing = null;
        try { existing = localStorage.getItem(KEY); } catch (e) {}
        if (existing) return;

        setTimeout(function() {
            el.classList.remove('hidden');
            requestAnimationFrame(function() {
                el.classList.remove('opacity-0', 'translate-y-4');
            });
        }, 700);

        el.querySelectorAll('[data-nv-cookie]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var mode = btn.getAttribute('data-nv-cookie');
                var payload = {
                    necessary: true,
                    analytics: mode === 'all',
                    marketing: mode === 'all',
                    rejected: mode === 'reject',
                    ts: Date.now()
                };
                try { localStorage.setItem(KEY, JSON.stringify(payload)); } catch (e) {}
                el.classList.add('opacity-0', 'translate-y-4');
                setTimeout(function() {
                    el.classList.add('hidden');
                }, 280);
            });
        });
    })();
</script>
