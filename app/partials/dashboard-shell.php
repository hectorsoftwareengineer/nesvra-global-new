<?php
/**
 * Reusable Authenticated Dashboard Shell (app/partials/dashboard-shell.php)
 *
 * Clean, calm fintech layout (Wise / Linear / Stripe inspired):
 * - Left white sidebar (252px, collapsible drawer on mobile) with only 7 core groups
 * - Top bar with page title, quick search, notifications icon & user profile
 * - Figtree 600 headings / 500 body + Geist Mono for numbers, IDs & codes
 */
$dashSection = $dashSection ?? 'overview';
$dashPageTitle = $dashPageTitle ?? 'Overview';
$pageTitle = $dashPageTitle . ' | My NESVRA Dashboard';

$dashNavMain = [
    ['overview',  'Overview',           'ri-dashboard-3-line'],
    ['wallet',    'Wallet',             'ri-wallet-3-line'],
    ['orders',    'Orders & codes',     'ri-file-list-3-line'],
    ['connect',   'Connectivity',       'ri-sim-card-2-line'],
    ['travel',    'Travel & bills',     'ri-suitcase-3-line'],
    ['rewards',   'Rewards & shop',     'ri-award-line'],
];

$dashNavBottom = [
    ['account',   'Account & security', 'ri-shield-user-line'],
    ['support',   'Help & tickets',     'ri-customer-service-2-line'],
];

require __DIR__ . '/head.php';
?>

<body class="min-h-screen bg-[#F7F8FA] font-body text-[#121111] antialiased">
    <div class="flex min-h-screen w-full">

        <!-- Mobile Sidebar Backdrop -->
        <div id="dash-backdrop" class="fixed inset-0 z-40 hidden bg-black/35 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>

        <!-- Sidebar -->
        <aside
            id="dash-sidebar"
            class="fixed inset-y-0 left-0 z-50 flex w-[256px] -translate-x-full flex-col border-r border-[#EAECEF] bg-white transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
            aria-label="Dashboard navigation"
        >
            <!-- Logo + Mobile Close -->
            <div class="flex h-16 shrink-0 items-center justify-between px-5">
                <a href="index.php" class="inline-flex items-center transition hover:opacity-85" aria-label="NESVRA home">
                    <img src="../assets/img/brand/nesvra-logo.png" alt="NESVRA" class="h-7 w-auto object-contain">
                </a>
                <button
                    type="button"
                    id="dash-close"
                    aria-label="Close navigation"
                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100 lg:hidden"
                >
                    <i class="ri-close-line text-lg"></i>
                </button>
            </div>

            <!-- Main Navigation (6 Calm Core Destinations) -->
            <nav class="flex-1 overflow-y-auto px-3 py-3">
                <p class="px-3 pb-2 font-mono text-[10px] font-medium uppercase tracking-[0.08em] text-[#94A3B8]">
                    My NESVRA
                </p>
                <ul class="space-y-0.5">
                    <?php foreach ($dashNavMain as [$slug, $label, $icon]): ?>
                        <?php $active = $dashSection === $slug; ?>
                        <li>
                            <a
                                href="dashboard.php?section=<?= $slug ?>"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[14px] font-medium transition <?= $active ? 'bg-[#EEF4FF] text-[#0B57D0]' : 'text-[#4B5563] hover:bg-[#F4F5F7] hover:text-[#121111]' ?>"
                            >
                                <i class="<?= $icon ?> text-[18px] leading-none <?= $active ? 'text-[#0B57D0]' : 'text-[#6B7280]' ?>"></i>
                                <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p class="mt-7 px-3 pb-2 font-mono text-[10px] font-medium uppercase tracking-[0.08em] text-[#94A3B8]">
                    Account
                </p>
                <ul class="space-y-0.5">
                    <?php foreach ($dashNavBottom as [$slug, $label, $icon]): ?>
                        <?php $active = $dashSection === $slug; ?>
                        <li>
                            <a
                                href="dashboard.php?section=<?= $slug ?>"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-[14px] font-medium transition <?= $active ? 'bg-[#EEF4FF] text-[#0B57D0]' : 'text-[#4B5563] hover:bg-[#F4F5F7] hover:text-[#121111]' ?>"
                            >
                                <i class="<?= $icon ?> text-[18px] leading-none <?= $active ? 'text-[#0B57D0]' : 'text-[#6B7280]' ?>"></i>
                                <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <!-- Footer Shortcut + User Card -->
            <div class="shrink-0 border-t border-[#EAECEF] p-3">
                <a
                    href="marketplace.php"
                    class="mb-2 flex items-center justify-between rounded-xl px-3 py-2 text-[13px] font-medium text-[#4B5563] transition hover:bg-[#F4F5F7] hover:text-[#121111]"
                >
                    <span class="flex items-center gap-2.5">
                        <i class="ri-store-3-line text-base text-[#6B7280]"></i>
                        <span>Browse marketplace</span>
                    </span>
                    <i class="ri-arrow-right-up-line text-sm text-[#9CA3AF]"></i>
                </a>

                <div class="flex items-center gap-3 rounded-xl bg-[#F7F8FA] px-3 py-2.5">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#0B57D0] text-xs font-semibold text-white">
                        AO
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-[13px] font-semibold leading-tight text-[#121111]">Ada Okafor</p>
                        <p class="truncate text-[11px] font-medium text-[#6B7280]">Verified · Level 1</p>
                    </div>
                    <a href="login.php" title="Sign out" aria-label="Sign out" class="text-[#6B7280] transition hover:text-[#121111]">
                        <i class="ri-logout-box-r-line text-base"></i>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Column -->
        <div class="flex min-w-0 flex-1 flex-col">

            <!-- Clean Top Bar -->
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-4 border-b border-[#EAECEF] bg-white/95 px-4 backdrop-blur-md sm:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="dash-open"
                        aria-label="Open navigation"
                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-[#EAECEF] text-[#121111] lg:hidden"
                    >
                        <i class="ri-menu-line text-lg"></i>
                    </button>
                    <h1 class="font-heading text-lg font-semibold tracking-[-0.02em] text-[#121111] sm:text-xl">
                        <?= htmlspecialchars($dashPageTitle, ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                </div>

                <div class="flex items-center gap-2.5">
                    <a
                        href="marketplace.php"
                        class="hidden items-center gap-2 rounded-full border border-[#EAECEF] bg-[#F7F8FA] px-3.5 py-1.5 text-xs font-medium text-[#4B5563] transition hover:border-[#D1D5DB] hover:text-[#121111] sm:inline-flex"
                    >
                        <i class="ri-search-line text-sm"></i>
                        <span>Search products</span>
                    </a>

                    <a
                        href="cart.php"
                        aria-label="Cart"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-[#EAECEF] bg-white text-[#4B5563] transition hover:border-[#D1D5DB] hover:text-[#121111]"
                    >
                        <i class="ri-shopping-cart-2-line text-base"></i>
                    </a>

                    <a
                        href="dashboard.php?section=account&tab=notifications"
                        aria-label="Notifications"
                        class="relative flex h-9 w-9 items-center justify-center rounded-full border border-[#EAECEF] bg-white text-[#4B5563] transition hover:border-[#D1D5DB] hover:text-[#121111]"
                    >
                        <i class="ri-notification-3-line text-base"></i>
                        <span class="absolute right-2 top-2 h-1.5 w-1.5 rounded-full bg-brand-orange"></span>
                    </a>
                </div>
            </header>

            <!-- Scrollable Content Canvas -->
            <main class="mx-auto w-full max-w-[1180px] flex-1 px-4 py-6 sm:px-8 sm:py-8">
