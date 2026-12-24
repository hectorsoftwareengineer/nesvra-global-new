<?php

declare(strict_types=1);
$pageTitle = 'Careers | NESVRA Global';

$perks = [
    ['01', 'Remote-first flexibility', 'Work asynchronously from where you live best with clear written communication and minimal unnecessary meetings.'],
    ['02', 'High-ownership work', 'Ship directly to customers across 22 markets without layers of bureaucracy slowing down good decisions.'],
    ['03', 'Real global impact', 'Build tools that help travellers stay connected, families support loved ones and merchants grow digital revenue.'],
    ['04', 'Learning & tooling budget', 'We invest in the software, hardware and courses that help you do your best work every day.'],
];

$roles = [
    ['eng-1', 'Senior Full-Stack Engineer',  'Engineering',      'Remote',          'Full-time', 'Build marketplace checkouts, supplier connectors and reliable webhook pipelines across PHP, TypeScript and SQL.'],
    ['eng-2', 'Integrations & API Engineer', 'Engineering',      'Remote',          'Full-time', 'Connect global eSIM, airtime, gift card and travel suppliers with clean unified REST interfaces.'],
    ['des-1', 'Product Designer',            'Product & Design', 'Remote',          'Full-time', 'Craft clean, accessible shopping, travel and business workspace flows across mobile and desktop web.'],
    ['ops-1', 'Partner Operations Manager',  'Operations',       'Remote / Hybrid', 'Full-time', 'Onboard agents, merchants and suppliers while maintaining delivery reliability and SLA standards.'],
    ['gro-1', 'Growth & Partnerships Lead',  'Growth',           'Remote',          'Full-time', 'Expand distribution across Africa, Europe and North America through affiliate and reseller programmes.'],
];

$depts = ['All', 'Engineering', 'Product & Design', 'Operations', 'Growth'];
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Chatwoot-Style Clean Careers Hero -->
        <section class="relative w-full bg-gradient-to-b from-[#F4F7FF] to-white pb-14 pt-32 font-body sm:pb-20 sm:pt-40">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="max-w-3xl" data-aos="fade-up">
                    <p class="text-[13px] font-semibold text-[#2F5BFF]">Careers</p>
                    <h1 class="mt-4 text-balance font-heading text-4xl font-semibold leading-[1.06] tracking-[-0.035em] text-[#111827] sm:text-6xl">
                        Build the rails for global digital commerce
                    </h1>
                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-[#4B5563]">
                        We're a remote-first team turning fragmented cross-border digital products into one simple, trustworthy experience.
                    </p>
                    <div class="mt-8">
                        <a href="#open-roles" class="group btn-primary px-7 py-3.5 text-sm">
                            <span>View open roles</span>
                            <i class="ri-arrow-down-line text-base leading-none"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Why Work Here (Flat Hairline Rows) -->
        <section class="relative z-10 w-full bg-white py-12 font-body sm:py-20">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-12 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-4" data-aos="fade-up">
                        <p class="text-[13px] font-semibold text-brand-orange">How we work</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">
                            Autonomy, clarity and real ownership
                        </h2>
                    </div>
                    <div class="lg:col-span-8">
                        <?php foreach ($perks as $idx => $p): ?>
                            <div
                                data-aos="fade-up"
                                data-aos-delay="<?= $idx * 50 ?>"
                                class="grid grid-cols-1 gap-2 border-t border-[#EAECEF] py-7 first:border-t-0 first:pt-0 sm:grid-cols-12 sm:items-baseline sm:gap-6"
                            >
                                <div class="flex items-center gap-3 sm:col-span-5">
                                    <span class="font-heading text-xs font-semibold tabular-nums text-brand-orange"><?= htmlspecialchars($p[0], ENT_QUOTES, 'UTF-8') ?></span>
                                    <h3 class="font-heading text-base font-semibold text-[#111827]"><?= htmlspecialchars($p[1], ENT_QUOTES, 'UTF-8') ?></h3>
                                </div>
                                <p class="text-[14.5px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                    <?= htmlspecialchars($p[2], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Open Roles (Filterable Rows -> Opens Slide-Over Application Drawer) -->
        <section id="open-roles" class="relative z-10 w-full bg-white pb-24 pt-12 font-body sm:pb-32">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="flex flex-col justify-between gap-6 pb-8 sm:flex-row sm:items-end" data-aos="fade-up">
                    <div>
                        <p class="text-[13px] font-semibold text-[#2F5BFF]">Open roles</p>
                        <h2 class="mt-2 font-heading text-3xl font-semibold tracking-[-0.025em] text-[#111827] sm:text-4xl">Join our team</h2>
                    </div>

                    <div class="flex flex-wrap gap-2" data-role-filters>
                        <?php foreach ($depts as $di => $d): ?>
                            <button
                                type="button"
                                data-role-filter="<?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?>"
                                class="cursor-pointer rounded-full px-4 py-2 text-xs font-semibold transition <?= $di === 0 ? 'bg-[#111827] text-white' : 'border border-[#E5E7EB] bg-white text-[#4B5563] hover:border-[#2F5BFF] hover:text-[#2F5BFF]' ?>"
                            >
                                <?= htmlspecialchars($d, ENT_QUOTES, 'UTF-8') ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="divide-y divide-[#EAECEF] border-t border-[#EAECEF]">
                    <?php foreach ($roles as $r): ?>
                        <div data-role-row data-dept="<?= htmlspecialchars($r[2], ENT_QUOTES, 'UTF-8') ?>" class="py-7">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-center">
                                <div class="sm:col-span-5">
                                    <h3 class="font-heading text-lg font-semibold text-[#111827]"><?= htmlspecialchars($r[1], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p class="mt-1 text-sm leading-relaxed text-[#4B5563]"><?= htmlspecialchars($r[5], ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-semibold text-[#6B7280] sm:col-span-4 sm:justify-center">
                                    <span><?= htmlspecialchars($r[2], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($r[3], ENT_QUOTES, 'UTF-8') ?></span>
                                    <span>&bull;</span>
                                    <span><?= htmlspecialchars($r[4], ENT_QUOTES, 'UTF-8') ?></span>
                                </div>
                                <div class="sm:col-span-3 sm:text-right">
                                    <button
                                        type="button"
                                        data-apply-open
                                        data-role-title="<?= htmlspecialchars($r[1], ENT_QUOTES, 'UTF-8') ?>"
                                        data-role-meta="<?= htmlspecialchars($r[2] . ' · ' . $r[3] . ' · ' . $r[4], ENT_QUOTES, 'UTF-8') ?>"
                                        class="cursor-pointer rounded-full border border-[#D1D5DB] bg-white px-5 py-2.5 text-xs font-semibold text-[#111827] transition hover:border-[#0B1F5C] hover:bg-[#0B1F5C] hover:text-white"
                                    >
                                        Apply now &rarr;
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Slide-Over Application Drawer (Linear / Stripe / Greenhouse Quality) -->
    <div id="career-drawer" class="fixed inset-0 z-[130] hidden" role="dialog" aria-modal="true" aria-labelledby="drawer-role-title">
        <!-- Soft dark backdrop -->
        <div data-drawer-close class="absolute inset-0 bg-[#0B1F5C]/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300" data-drawer-backdrop></div>

        <!-- Drawer panel -->
        <div
            data-drawer-panel
            class="absolute inset-y-0 right-0 flex w-full max-w-lg translate-x-full flex-col bg-white font-body shadow-[0_0_60px_rgba(11,31,92,0.22)] transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"
        >
            <!-- Drawer Header -->
            <div class="flex items-start justify-between gap-4 border-b border-[#EAECEF] px-6 py-5 sm:px-8">
                <div class="min-w-0">
                    <p id="drawer-role-meta" class="text-xs font-semibold text-[#2F5BFF]">Engineering &middot; Remote &middot; Full-time</p>
                    <h2 id="drawer-role-title" class="mt-1 font-heading text-xl font-semibold tracking-[-0.02em] text-[#111827] sm:text-2xl">
                        Apply for role
                    </h2>
                </div>
                <button
                    type="button"
                    data-drawer-close
                    aria-label="Close application drawer"
                    class="flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-full border border-[#E5E7EB] text-lg text-[#4B5563] transition hover:border-[#111827] hover:text-[#111827]"
                >
                    <i class="ri-close-line"></i>
                </button>
            </div>

            <!-- Scrollable Form Body -->
            <form id="career-form" class="flex flex-1 flex-col overflow-hidden">
                <div class="flex-1 space-y-5 overflow-y-auto px-6 py-6 sm:px-8">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="cf-name" class="block text-xs font-semibold text-[#374151]">Full name *</label>
                            <input id="cf-name" type="text" required placeholder="Ada Okafor" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                        </div>
                        <div>
                            <label for="cf-email" class="block text-xs font-semibold text-[#374151]">Email address *</label>
                            <input id="cf-email" type="email" required placeholder="you@example.com" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label for="cf-location" class="block text-xs font-semibold text-[#374151]">Location / Country *</label>
                        <input id="cf-location" type="text" required placeholder="e.g. Lagos, London, Remote (UTC+1)" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="cf-url" class="block text-xs font-semibold text-[#374151]">LinkedIn, GitHub or portfolio URL</label>
                        <input id="cf-url" type="url" placeholder="https://" class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label for="cf-cv" class="block text-xs font-semibold text-[#374151]">Resume / CV (PDF or DOCX)</label>
                        <label for="cf-cv" class="mt-1.5 flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-dashed border-[#CBD5E1] bg-[#FAFBFB] px-4 py-3.5 text-sm text-[#4B5563] transition hover:border-[#2F5BFF] hover:bg-[#F4F7FF]">
                            <span id="cf-cv-name" class="truncate font-medium">Choose a file or drop it here</span>
                            <i class="ri-upload-2-line shrink-0 text-base text-[#2F5BFF]"></i>
                        </label>
                        <input id="cf-cv" type="file" accept=".pdf,.doc,.docx" class="sr-only">
                    </div>

                    <div>
                        <label for="cf-note" class="block text-xs font-semibold text-[#374151]">Why NESVRA?</label>
                        <textarea id="cf-note" rows="4" placeholder="Tell us about something you built or led that you are proud of..." class="mt-1.5 w-full rounded-xl border border-[#E5E7EB] bg-[#FAFBFB] px-4 py-3 text-sm font-medium text-[#111827] focus:border-[#2F5BFF] focus:bg-white focus:outline-none"></textarea>
                    </div>

                    <!-- Success state -->
                    <div id="cf-success" class="hidden rounded-2xl bg-emerald-50 p-5 text-emerald-900">
                        <div class="flex items-center gap-2.5 font-heading text-base font-semibold">
                            <i class="ri-checkbox-circle-fill text-lg text-emerald-600"></i>
                            <span>Application ready</span>
                        </div>
                        <p class="mt-1.5 text-sm leading-relaxed text-emerald-800">
                            Thanks for applying for <strong id="cf-success-role"></strong>. Live application delivery activates once backend routing is connected.
                        </p>
                    </div>
                </div>

                <!-- Sticky Footer -->
                <div class="flex items-center justify-between gap-3 border-t border-[#EAECEF] bg-white px-6 py-4 sm:px-8">
                    <button type="button" data-drawer-close class="cursor-pointer px-2 py-2 text-sm font-medium text-[#6B7280] transition hover:text-[#111827]">
                        Cancel
                    </button>
                    <button type="submit" id="cf-submit" class="group btn-primary px-7 py-3 text-sm">
                        <span>Submit application</span>
                        <i class="ri-arrow-right-line text-base leading-none transition-transform duration-300 group-hover:translate-x-1"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function() {
            // Department filter
            var btns = Array.prototype.slice.call(document.querySelectorAll('[data-role-filter]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-role-row]'));
            btns.forEach(function(b) {
                b.addEventListener('click', function() {
                    var target = b.getAttribute('data-role-filter');
                    btns.forEach(function(x) {
                        var on = x === b;
                        x.classList.toggle('bg-[#111827]', on);
                        x.classList.toggle('text-white', on);
                        x.classList.toggle('border', !on);
                        x.classList.toggle('border-[#E5E7EB]', !on);
                        x.classList.toggle('bg-white', !on);
                        x.classList.toggle('text-[#4B5563]', !on);
                    });
                    rows.forEach(function(r) {
                        var match = target === 'All' || r.getAttribute('data-dept') === target;
                        r.classList.toggle('hidden', !match);
                    });
                });
            });

            // Slide-over drawer
            var drawer = document.getElementById('career-drawer');
            if (!drawer) return;
            var backdrop = drawer.querySelector('[data-drawer-backdrop]');
            var panel = drawer.querySelector('[data-drawer-panel]');
            var titleEl = document.getElementById('drawer-role-title');
            var metaEl = document.getElementById('drawer-role-meta');
            var form = document.getElementById('career-form');
            var success = document.getElementById('cf-success');
            var successRole = document.getElementById('cf-success-role');
            var cvInput = document.getElementById('cf-cv');
            var cvName = document.getElementById('cf-cv-name');

            function openDrawer(role, meta) {
                if (titleEl) titleEl.textContent = role;
                if (metaEl) metaEl.textContent = meta;
                if (successRole) successRole.textContent = role;
                if (success) success.classList.add('hidden');
                if (form) form.reset();
                if (cvName) cvName.textContent = 'Choose a file or drop it here';

                drawer.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                requestAnimationFrame(function() {
                    if (backdrop) backdrop.classList.remove('opacity-0');
                    if (panel) panel.classList.remove('translate-x-full');
                });
            }

            function closeDrawer() {
                if (backdrop) backdrop.classList.add('opacity-0');
                if (panel) panel.classList.add('translate-x-full');
                setTimeout(function() {
                    drawer.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 280);
            }

            document.querySelectorAll('[data-apply-open]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    openDrawer(
                        btn.getAttribute('data-role-title') || 'Open role',
                        btn.getAttribute('data-role-meta') || ''
                    );
                });
            });

            drawer.querySelectorAll('[data-drawer-close]').forEach(function(el) {
                el.addEventListener('click', closeDrawer);
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) closeDrawer();
            });

            if (cvInput && cvName) {
                cvInput.addEventListener('change', function() {
                    cvName.textContent = cvInput.files && cvInput.files[0] ? cvInput.files[0].name : 'Choose a file or drop it here';
                });
            }

            if (form && success) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    success.classList.remove('hidden');
                    success.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            }
        })();
    </script>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
