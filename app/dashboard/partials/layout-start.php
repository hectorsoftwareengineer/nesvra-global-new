<?php

/**
 * Shared Dashboard Shell Start (app/dashboard/partials/layout-start.php)
 * Edge-to-edge layout + Tostra black sidebar curved ONLY on top-right & bottom-right.
 * Parameterized via optional $nvWorkspace array so Customer, Merchant, and future
 * workspaces share one shell with zero duplicated chrome.
 */
require_once __DIR__ . '/currency.php';
require_once __DIR__ . '/notifications-data.php';
require_once __DIR__ . '/brands.php';

$nvWs = isset($nvWorkspace) && is_array($nvWorkspace) ? $nvWorkspace : [];
$nvIsDefaultCustomer = !array_key_exists('nav', $nvWs);

$nvWsId        = (string) ($nvWs['id'] ?? 'customer');
$nvWsName      = (string) ($nvWs['name'] ?? 'Customer workspace');
$nvTitleSuffix = (string) ($nvWs['titleSuffix'] ?? 'NESVRA Dashboard');
$nvNavAria     = (string) ($nvWs['navAriaLabel'] ?? ($nvWsName . ' navigation'));
$nvAssetBase   = (string) ($nvWs['assetBase'] ?? 'assets/');
$nvBrandBase   = (string) ($nvWs['brandBase'] ?? '../../assets/img/brand/');
$nvHomeHref    = (string) ($nvWs['homeHref'] ?? '../index.php');
$nvSignoutHref = (string) ($nvWs['signoutHref'] ?? '../login.php');

if ($nvIsDefaultCustomer) {
    require __DIR__ . '/nav.php';
} else {
    $dashNav = $nvWs['nav'];
}

$nvAccountAlias = ['account' => 'profile', 'profile' => 'profile', 'preferences' => 'preferences', 'payment-methods' => 'payment-methods', 'verification' => 'verification', 'privacy' => 'preferences', 'close-account' => 'closure'];
$nvSecurityAlias = ['security' => 'overview', 'pin' => 'password', 'devices' => 'devices', 'sessions' => 'devices', 'login-history' => 'history', 'recovery' => 'history'];

$requestedSlug = strtolower(trim((string) ($_GET['page'] ?? ($activeSlug ?? 'overview'))));
if (array_key_exists('aliases', $nvWs) && is_array($nvWs['aliases'])) {
    $activeSlug = $nvWs['aliases'][$requestedSlug] ?? $requestedSlug;
} else {
    $activeSlug = isset($nvAccountAlias[$requestedSlug]) ? 'account' : (isset($nvSecurityAlias[$requestedSlug]) ? 'security' : $requestedSlug);
}

$nvShowCart      = array_key_exists('showCart', $nvWs) ? (bool) $nvWs['showCart'] : true;
$nvCartHref      = (string) ($nvWs['cartHref'] ?? 'index.php?page=cart');
$nvNotifHref     = (string) ($nvWs['notifHref'] ?? 'index.php?page=notifications');
$nvPopNotifs     = (array_key_exists('notifications', $nvWs) && is_array($nvWs['notifications'])) ? $nvWs['notifications'] : $nvNotifications;

$nvUser = array_merge([
    'name'   => 'Ada Okafor',
    'role'   => 'Customer · Level 1',
    'email'  => 'ada.okafor@nesvra.example',
    'avatar' => $nvAssetBase . 'avatar-ada.jpg',
], is_array($nvWs['user'] ?? null) ? $nvWs['user'] : []);

$nvOverviewGreeting = (string) ($nvWs['overviewGreeting'] ?? 'Good evening, Ada');
$nvOverviewSubtitle = (string) ($nvWs['overviewSubtitle'] ?? 'Here is what is happening across your wallet, orders, eSIMs and bookings.');
$nvPageSubtitles    = (isset($nvWs['pageSubtitles']) && is_array($nvWs['pageSubtitles'])) ? $nvWs['pageSubtitles'] : [];

$nvSpotlight = array_key_exists('spotlight', $nvWs)
    ? $nvWs['spotlight']
    : [
        'title' => 'Upgrade to Level 2',
        'sub'   => 'Unlock higher monthly limits',
        'href'  => 'index.php?page=account&tab=verification',
        'aria'  => 'Go to verification',
    ];

$nvProfileHref = (string) ($nvWs['profileHref'] ?? 'index.php?page=account');
$nvDefaultProfileMenu = [
    [
        'label' => 'Profile',
        'href'  => 'index.php?page=account',
        'svg'   => '<circle cx="12" cy="8" r="4" /><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />',
    ],
    [
        'label' => 'Verification',
        'href'  => 'index.php?page=account&tab=verification',
        'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="m9 12 2 2 4-4" />',
    ],
    [
        'label' => 'Settings',
        'href'  => 'index.php?page=account',
        'svg'   => '<circle cx="12" cy="12" r="3" /><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.68.3 1.15.96 1.15 1.72S20.08 14.7 19.4 15z" />',
    ],
];
$nvProfileMenu = (array_key_exists('profileMenu', $nvWs) && is_array($nvWs['profileMenu'])) ? $nvWs['profileMenu'] : $nvDefaultProfileMenu;
$nvExtraCss = (isset($nvWs['extraCss']) && is_array($nvWs['extraCss'])) ? $nvWs['extraCss'] : [];

$nvExtraTitles = array_key_exists('extraTitles', $nvWs) && is_array($nvWs['extraTitles'])
    ? $nvWs['extraTitles']
    : [
        'verify'         => ['Verify identity', 'Account & security'],
        'reset-password' => ['Reset password', 'Account & security'],
        'reset-pin'      => ['Reset transaction PIN', 'Account & security'],
    ];

$activeLabel = 'Overview';
$activeGroup = 'Main';
$flatNavItems = [];

foreach ($dashNav as $g) {
    foreach ($g['items'] as $item) {
        if (!empty($item['children'])) {
            foreach ($item['children'] as [$cSlug, $cLabel]) {
                $flatNavItems[] = ['slug' => $cSlug, 'label' => $cLabel, 'parent' => $item['label']];
                if ($cSlug === $activeSlug) {
                    $activeLabel = $cLabel;
                    $activeGroup = $item['label'];
                }
            }
        } else {
            $flatNavItems[] = ['slug' => $item['slug'], 'label' => $item['label'], 'parent' => $g['group']];
            if ($item['slug'] === $activeSlug) {
                $activeLabel = $item['label'];
                $activeGroup = $g['group'];
            }
        }
    }
}
if (isset($nvExtraTitles[$activeSlug])) {
    [$activeLabel, $activeGroup] = $nvExtraTitles[$activeSlug];
}
?>
<!doctype html>
<html lang="en" data-theme="light" data-workspace="<?= htmlspecialchars($nvWsId, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?> | <?= htmlspecialchars($nvTitleSuffix, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Same Figtree + Geist Mono pairing as the main website -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Tailwind v4 Browser Runtime (Base resets in dashboard.css are wrapped in @layer base) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-nv-orange: #FF8A00;
            --color-nv-orange-hi: #E67C00;
            --color-nv-blue: #2B5BFF;
            --color-nv-navy: #061B52;
            --color-nv-violet: #7B5CFA;
            --color-nv-emerald: #0A8F5E;
            --color-nv-coral: #E05237;
            --color-nv-pink: #DC2A6C;
            --font-sans: "Figtree", system-ui, sans-serif;
            --font-mono: "Geist Mono", ui-monospace, monospace;
        }
    </style>

    <!-- Shared Reusable Dashboard Design System -->
    <link rel="stylesheet" href="<?= htmlspecialchars($nvAssetBase, ENT_QUOTES, 'UTF-8') ?>dashboard.css?v=<?= @filemtime(__DIR__ . '/../assets/dashboard.css') ?: 1 ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($nvAssetBase, ENT_QUOTES, 'UTF-8') ?>tables.css?v=<?= @filemtime(__DIR__ . '/../assets/tables.css') ?: 1 ?>">
    <link rel="stylesheet" href="<?= htmlspecialchars($nvAssetBase, ENT_QUOTES, 'UTF-8') ?>forms.css?v=<?= @filemtime(__DIR__ . '/../assets/forms.css') ?: 1 ?>">
    <?php if ($nvIsDefaultCustomer && $activeSlug === 'marketplace'): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($nvAssetBase, ENT_QUOTES, 'UTF-8') ?>marketplace.css?v=<?= @filemtime(__DIR__ . '/../assets/marketplace.css') ?: 1 ?>">
    <?php endif; ?>
    <?php foreach ($nvExtraCss as $nvCssHref): ?>
    <link rel="stylesheet" href="<?= htmlspecialchars((string) $nvCssHref, ENT_QUOTES, 'UTF-8') ?>">
    <?php endforeach; ?>

    <!-- Early restore of saved theme & sidebar state to prevent flicker -->
    <script>
        (function(d) {
            try {
                var th = localStorage.getItem('nv_dash_theme');
                if (th === 'dark' || th === 'light') d.setAttribute('data-theme', th);
                if (localStorage.getItem('nv_dash_side') === '1') d.classList.add('nv-side-shut');
            } catch (e) {}
        })(document.documentElement);
    </script>
</head>

<body>
    <div class="nv-app">

        <!-- Mobile Backdrop -->
        <div id="nv-side-backdrop" class="nv-side-backdrop" aria-hidden="true"></div>

        <!-- Tostra Black Sidebar (Curved Top-Right & Bottom-Right Only) -->
        <aside id="nv-side" class="nv-side" aria-label="<?= htmlspecialchars($nvNavAria, ENT_QUOTES, 'UTF-8') ?>">
            <div class="nv-side__body">

                <!-- Brand + Collapse Button -->
                <div class="nv-side__head">
                    <a href="<?= htmlspecialchars($nvHomeHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-side__brand" aria-label="Back to NESVRA">
                        <img src="<?= htmlspecialchars($nvBrandBase, ENT_QUOTES, 'UTF-8') ?>nesvra-logo-white.png" alt="NESVRA" class="nv-side__logo">
                        <span class="nv-side__mark">
                            <img src="<?= htmlspecialchars($nvBrandBase, ENT_QUOTES, 'UTF-8') ?>favicon.png" alt="NESVRA">
                        </span>
                    </a>
                    <button type="button" class="nv-side__toggle" data-nv-side-toggle aria-label="Toggle sidebar">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <line x1="9" y1="3" x2="9" y2="21" />
                            <path d="m14 9-3 3 3 3" />
                        </svg>
                    </button>
                </div>

                <!-- Quick Search Trigger (⌘K) -->
                <button type="button" class="nv-side__search" data-nv-finder-open aria-label="Search dashboard pages">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <span class="nv-side__search-label">Search menu...</span>
                    <span class="nv-side__kbd">&#8984;K</span>
                </button>

                <!-- Navigation Groups + Collapsible Dropdowns -->
                <div class="nv-side__scroll">
                    <nav class="nv-side__nav">
                        <!-- Sliding Orange Active Pill -->
                        <div class="nv-side__pill" aria-hidden="true"></div>

                        <?php foreach ($dashNav as $g): ?>
                            <div class="nv-side__group-lbl"><?= htmlspecialchars($g['group'], ENT_QUOTES, 'UTF-8') ?></div>

                            <?php foreach ($g['items'] as $item): ?>
                                <?php
                                $hasChildren = !empty($item['children']);
                                $childSlugs = $hasChildren ? array_column($item['children'], 0) : [];
                                $isParentActive = $hasChildren && in_array($activeSlug, $childSlugs, true);
                                $isDirectActive = !$hasChildren && $activeSlug === $item['slug'];
                                ?>

                                <?php if ($hasChildren): ?>
                                    <div class="nv-dd" data-open="<?= $isParentActive ? 'true' : 'false' ?>">
                                        <button
                                            type="button"
                                            class="nv-nav-row<?= $isParentActive ? ' is-active' : '' ?>"
                                            data-nv-dd-toggle
                                            aria-expanded="<?= $isParentActive ? 'true' : 'false' ?>">
                                            <span class="nv-nav-ico">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $item['svg'] ?></svg>
                                            </span>
                                            <span class="nv-nav-lbl"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <svg class="nv-nav-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9" />
                                            </svg>
                                        </button>

                                        <div class="nv-dd-panel">
                                            <div class="nv-dd-inner">
                                                <div class="nv-dd-list">
                                                    <?php foreach ($item['children'] as [$cSlug, $cLabel]): ?>
                                                        <a
                                                            href="index.php?page=<?= urlencode($cSlug) ?>"
                                                            class="nv-dd-link"
                                                            <?= $activeSlug === $cSlug ? 'aria-current="page"' : '' ?>>
                                                            <?= htmlspecialchars($cLabel, ENT_QUOTES, 'UTF-8') ?>
                                                        </a>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <a
                                        href="index.php?page=<?= urlencode($item['slug']) ?>"
                                        class="nv-nav-row<?= $isDirectActive ? ' is-active' : '' ?>"
                                        <?= $isDirectActive ? 'aria-current="page"' : '' ?>>
                                        <span class="nv-nav-ico">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?= $item['svg'] ?></svg>
                                        </span>
                                        <span class="nv-nav-lbl"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php if (!empty($item['badge'])): ?>
                                            <span class="nv-nav-count"<?= $item['slug'] === 'notifications' ? ' data-nv-unread-badge' : '' ?>><?= htmlspecialchars($item['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </nav>
                </div>

                <!-- Bottom Spotlight Card -->
                <?php if (is_array($nvSpotlight)): ?>
                <div class="nv-side__spot">
                    <div class="nv-side__spot-copy">
                        <b><?= htmlspecialchars((string) $nvSpotlight['title'], ENT_QUOTES, 'UTF-8') ?></b>
                        <small><?= htmlspecialchars((string) $nvSpotlight['sub'], ENT_QUOTES, 'UTF-8') ?></small>
                    </div>
                    <a href="<?= htmlspecialchars((string) $nvSpotlight['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-side__spot-go" aria-label="<?= htmlspecialchars((string) ($nvSpotlight['aria'] ?? $nvSpotlight['title']), ENT_QUOTES, 'UTF-8') ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>
                <?php endif; ?>

            </div>
        </aside>

        <!-- Right Main Workspace Column -->
        <div class="nv-main-col">

            <!-- Mobile-only Sticky Top Bar (Tostra .top — 62px) -->
            <header class="nv-mtop">
                <button type="button" class="nv-menu-btn" data-nv-menu-open aria-label="Open menu">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7" />
                        <line x1="4" y1="12" x2="20" y2="12" />
                        <line x1="4" y1="17" x2="20" y2="17" />
                    </svg>
                </button>
                <span class="nv-mtop__title"><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></span>
                <?php if ($nvShowCart): ?>
                <a href="<?= htmlspecialchars($nvCartHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-tbtn" aria-label="Cart">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1" />
                        <circle cx="20" cy="21" r="1" />
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                    </svg>
                </a>
                <?php endif; ?>
                <a href="<?= htmlspecialchars($nvNotifHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-tbtn" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <span class="nv-tbtn__dot"></span>
                </a>
                <a href="<?= htmlspecialchars($nvProfileHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-avatar" aria-label="<?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?> profile">
                    <img src="<?= htmlspecialchars($nvUser['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?>">
                </a>
            </header>

            <!-- Desktop Header Row (Tostra .phead + .tools — Greeting + Circular Icons + Profile) -->
            <div class="nv-dhead">
                <div class="nv-dhead__text">
                    <?php if ($activeSlug === 'overview'): ?>
                        <h1><?= htmlspecialchars($nvOverviewGreeting, ENT_QUOTES, 'UTF-8') ?></h1>
                        <p><?= htmlspecialchars($nvOverviewSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                        <h1><?= htmlspecialchars($activeLabel, ENT_QUOTES, 'UTF-8') ?></h1>
                        <?php if (!empty($nvPageSubtitles[$activeSlug])): ?>
                            <p><?= htmlspecialchars((string) $nvPageSubtitles[$activeSlug], ENT_QUOTES, 'UTF-8') ?></p>
                        <?php else: ?>
                            <p><?= htmlspecialchars($activeGroup, ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars($nvWsName, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="nv-tools">
                    <!-- 1. Light / Dark Theme Toggle -->
                    <button type="button" class="nv-tbtn" data-nv-theme aria-label="Switch theme"></button>

                    <!-- 2. Cart (optional per workspace) -->
                    <?php if ($nvShowCart): ?>
                    <a href="<?= htmlspecialchars($nvCartHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-tbtn" aria-label="Cart">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                    </a>
                    <?php endif; ?>

                    <!-- 3. Notifications Popup (Synced with ?page=notifications via dashboard.js) -->
                    <div class="nv-ntf-pop" id="nv-ntf-pop">
                        <button type="button" class="nv-tbtn" data-nv-ntf-toggle aria-expanded="false" aria-haspopup="true" aria-label="Notifications">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                            <span class="nv-tbtn__dot" data-nv-unread-dot></span>
                        </button>

                        <div class="nv-ntf-menu" role="region" aria-label="Recent notifications">
                            <div class="nv-ntf-menu__head">
                                <div>
                                    <b>Notifications</b>
                                    <span class="nv-ntf-menu__cnt"><span data-nv-unread-badge>0</span> unread</span>
                                </div>
                                <button type="button" class="nv-ntf-menu__all" data-nv-mark-all>Mark all read</button>
                            </div>

                            <div class="nv-ntf-menu__list">
                                <?php foreach (array_slice($nvPopNotifs, 0, 5) as $n): ?>
                                    <a
                                        href="<?= htmlspecialchars($n['href'], ENT_QUOTES, 'UTF-8') ?>"
                                        class="nv-ntf-mitem<?= !empty($n['unread']) ? ' is-unread' : '' ?>"
                                        data-ntf-pop-id="<?= htmlspecialchars($n['id'], ENT_QUOTES, 'UTF-8') ?>">
                                        <span class="nv-ntf-ico tone-<?= htmlspecialchars($n['tone'], ENT_QUOTES, 'UTF-8') ?>" style="width:34px;height:34px;border-radius:10px" aria-hidden="true">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><?= nv_notif_icon_svg($n['cat']) ?></svg>
                                        </span>
                                        <span class="nv-ntf-mitem__copy">
                                            <b><?= htmlspecialchars($n['title'], ENT_QUOTES, 'UTF-8') ?></b>
                                            <small><?= htmlspecialchars($n['time'], ENT_QUOTES, 'UTF-8') ?></small>
                                        </span>
                                        <span class="nv-ntf-dot" aria-hidden="true"></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>

                            <a href="<?= htmlspecialchars($nvNotifHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-ntf-menu__foot">
                                View all notifications
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 18 15 12 9 6" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Profile Trigger + Dropdown Menu (Tostra .mebtn) -->
                    <div class="nv-prof" id="nv-prof">
                        <button type="button" class="nv-user-chip" data-nv-prof-toggle aria-expanded="false" aria-haspopup="menu" aria-label="Account menu">
                            <span class="nv-avatar"><img src="<?= htmlspecialchars($nvUser['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?>"></span>
                            <span class="nv-user-meta">
                                <b><?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?></b>
                                <small><?= htmlspecialchars($nvUser['role'], ENT_QUOTES, 'UTF-8') ?></small>
                            </span>
                            <svg class="nv-user-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>

                        <div class="nv-prof-menu" role="menu">
                            <div class="nv-prof-head">
                                <span class="nv-avatar"><img src="<?= htmlspecialchars($nvUser['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?>"></span>
                                <div>
                                    <b><?= htmlspecialchars($nvUser['name'], ENT_QUOTES, 'UTF-8') ?></b>
                                    <small><?= htmlspecialchars($nvUser['email'], ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                            </div>
                            <div class="nv-menu-sep"></div>
                            <div class="nv-menu-label">Account</div>
                            <?php foreach ($nvProfileMenu as $pm): ?>
                            <a href="<?= htmlspecialchars((string) $pm['href'], ENT_QUOTES, 'UTF-8') ?>" class="nv-menu-item" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <?= $pm['svg'] ?>
                                </svg>
                                <?= htmlspecialchars((string) $pm['label'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                            <?php endforeach; ?>
                            <button type="button" class="nv-menu-item" role="menuitem" data-nv-finder-open>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                                </svg>
                                Quick search
                                <span class="nv-menu-kbd">&#8984;K</span>
                            </button>
                            <div class="nv-menu-sep"></div>
                            <a href="<?= htmlspecialchars($nvSignoutHref, ENT_QUOTES, 'UTF-8') ?>" class="nv-menu-item nv-menu-item--danger" role="menuitem">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                Sign out
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Slot -->
            <main class="nv-content" id="main">