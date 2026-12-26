<?php
/**
 * Dashboard multi-currency wallet card (app/dashboard/partials/wallet-balance.php)
 * Retains the signature radiant glossy-blue header, glass pills, soft rounded frame,
 * and crisp circular SVG flags in two balanced height modes:
 *   $wbMode = 'compact'  -> KPI-row height card with < / > arrows + horizontal flag switcher
 *   $wbMode = 'hero'     -> Wide wallet-hub card with 3x2 currency grid + 3 bottom action pills
 *
 * Optional caller overrides:
 *   $wbWallets    array   (defaults to nv_get_wallets())
 *   $wbLinks      array   (['deposit', 'fund', 'activity'])
 *   $wbLabels     array   (['deposit', 'fund', 'activity', 'activity_short'])
 *   $wbDefaultCur string  (defaults to 'USD')
 *   $wbFill       bool    (true = fill container width cleanly)
 *   $wbMode       string  ('compact' | 'hero', defaults to 'compact')
 *   $wbWalletHref string  (compact-mode right pill link, defaults to 'index.php?page=wallet')
 */
require_once __DIR__ . '/wallets-data.php';

$wbEsc = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$wbRows = (isset($wbWallets) && is_array($wbWallets) && !empty($wbWallets))
    ? array_values($wbWallets)
    : nv_get_wallets();

$wbLinksUse = array_merge([
    'deposit'  => 'index.php?page=deposits',
    'fund'     => 'index.php?page=exchange',
    'activity' => 'index.php?page=activity',
], (isset($wbLinks) && is_array($wbLinks)) ? $wbLinks : []);

$wbLabelsUse = array_merge([
    'deposit'        => 'Deposit',
    'fund'           => 'Exchange',
    'activity'       => 'Account Activity',
    'activity_short' => 'Activity',
], (isset($wbLabels) && is_array($wbLabels)) ? $wbLabels : []);

$wbModeUse    = (isset($wbMode) && $wbMode === 'hero') ? 'hero' : 'compact';
$wbWalletUrl  = (string) ($wbWalletHref ?? 'index.php?page=wallet');
$wbDefCur     = strtoupper((string) ($wbDefaultCur ?? ($wbRows[0]['code'] ?? 'USD')));
$wbIsFill     = !empty($wbFill);
$wbActiveIdx  = 0;
foreach ($wbRows as $idx => $wr) {
    if (strtoupper((string) $wr['code']) === $wbDefCur) {
        $wbActiveIdx = $idx;
        break;
    }
}
$wbFirst = $wbRows[$wbActiveIdx];

/* 5-point star polygon points */
$wbStar = static function (float $cx, float $cy, float $r): string {
    $pts = [];
    for ($i = 0; $i < 10; $i++) {
        $rad = ($i % 2 === 0) ? $r : $r * 0.42;
        $a = -M_PI / 2 + $i * M_PI / 5;
        $pts[] = round($cx + $rad * cos($a), 2) . ',' . round($cy + $rad * sin($a), 2);
    }
    return implode(' ', $pts);
};

$wbFlag = static function (string $k) use ($wbStar): string {
    $o = '<svg viewBox="0 0 72 72" width="100%" height="100%" aria-hidden="true" focusable="false">';
    if ($k === 'us') {
        for ($i = 0; $i < 13; $i++) {
            $o .= '<rect x="0" y="' . round($i * 72 / 13, 2) . '" width="72" height="' . round(72 / 13 + .3, 2) . '" fill="' . ($i % 2 ? '#fff' : '#d8283a') . '"/>';
        }
        $o .= '<rect width="38" height="39" fill="#2d3e98"/>';
        for ($r = 0; $r < 5; $r++) {
            for ($c = 0; $c < 6; $c++) {
                $o .= '<circle cx="' . (4.5 + $c * 6.3) . '" cy="' . (4.6 + $r * 7.6) . '" r="1.15" fill="#fff"/>';
            }
        }
    } elseif ($k === 'eu') {
        $o .= '<rect width="72" height="72" fill="#1c3a9f"/>';
        for ($i = 0; $i < 12; $i++) {
            $a = $i * M_PI / 6;
            $o .= '<polygon points="' . $wbStar(36 + 20 * cos($a), 36 + 20 * sin($a), 3.3) . '" fill="#ffd400"/>';
        }
    } elseif ($k === 'gb') {
        $o .= '<rect width="72" height="72" fill="#1f3a8a"/>';
        $o .= '<path d="M0 0L72 72M72 0L0 72" stroke="#fff" stroke-width="13"/>';
        $o .= '<path d="M0 0L72 72M72 0L0 72" stroke="#d8283a" stroke-width="4.5"/>';
        $o .= '<path d="M36 0V72M0 36H72" stroke="#fff" stroke-width="20"/>';
        $o .= '<path d="M36 0V72M0 36H72" stroke="#d8283a" stroke-width="11"/>';
    } elseif ($k === 'ng') {
        $o .= '<rect width="72" height="72" fill="#fff"/><rect width="24" height="72" fill="#0a9a46"/><rect x="48" width="24" height="72" fill="#0a9a46"/>';
    } elseif ($k === 'gh') {
        $o .= '<rect width="72" height="24" fill="#ce1126"/><rect y="24" width="72" height="24" fill="#fcd116"/><rect y="48" width="72" height="24" fill="#006b3f"/>';
        $o .= '<polygon points="' . $wbStar(36, 36.5, 9.8) . '" fill="#111111"/>';
    } elseif ($k === 'ke') {
        $o .= '<rect width="72" height="21" fill="#111111"/>';
        $o .= '<rect y="21" width="72" height="4" fill="#ffffff"/>';
        $o .= '<rect y="25" width="72" height="22" fill="#bb0000"/>';
        $o .= '<rect y="47" width="72" height="4" fill="#ffffff"/>';
        $o .= '<rect y="51" width="72" height="21" fill="#006600"/>';
        $o .= '<path d="M26 14 L46 58 M46 14 L26 58" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round"/>';
        $o .= '<ellipse cx="36" cy="36" rx="9.5" ry="18" fill="#bb0000" stroke="#111111" stroke-width="2.2"/>';
        $o .= '<ellipse cx="36" cy="36" rx="4.2" ry="16" fill="#111111"/>';
        $o .= '<ellipse cx="36" cy="36" rx="2.2" ry="4.2" fill="#ffffff"/>';
        $o .= '<path d="M29.5 24 Q32 36 29.5 48 M42.5 24 Q40 36 42.5 48" stroke="#ffffff" stroke-width="1.4" fill="none"/>';
    } elseif ($k === 'ca') {
        $o .= '<rect width="72" height="72" fill="#fff"/><rect width="18" height="72" fill="#d8283a"/><rect x="54" width="18" height="72" fill="#d8283a"/><path d="M36 18l3 9 8-3-4 8 7 3-8 4 2 6h-5v9h-6v-9h-5l2-6-8-4 7-3-4-8 8 3z" fill="#d8283a"/>';
    } elseif ($k === 'za') {
        $o .= '<rect width="72" height="36" fill="#e03c31"/><rect y="36" width="72" height="36" fill="#001489"/><path d="M0 0L36 36L0 72" fill="#111111"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#ffffff" stroke-width="10" fill="none"/><path d="M0 6L30 36L0 66M30 36H72" stroke="#007749" stroke-width="6" fill="none"/>';
    } elseif ($k === 'in') {
        $o .= '<rect width="72" height="24" fill="#ff9933"/><rect y="24" width="72" height="24" fill="#ffffff"/><rect y="48" width="72" height="24" fill="#138808"/><circle cx="36" cy="36" r="7.5" fill="none" stroke="#000080" stroke-width="1.8"/><circle cx="36" cy="36" r="1.5" fill="#000080"/>';
    } elseif ($k === 'ae') {
        $o .= '<rect width="72" height="24" fill="#00732f"/><rect y="24" width="72" height="24" fill="#ffffff"/><rect y="48" width="72" height="24" fill="#111111"/><rect width="20" height="72" fill="#ff0000"/>';
    } elseif ($k === 'jp') {
        $o .= '<rect width="72" height="72" fill="#ffffff"/><circle cx="36" cy="36" r="16" fill="#bc002d"/>';
    } elseif ($k === 'br') {
        $o .= '<rect width="72" height="72" fill="#009c3b"/><polygon points="36,10 62,36 36,62 10,36" fill="#ffdf00"/><circle cx="36" cy="36" r="11" fill="#002776"/>';
    } else {
        $o .= '<rect width="72" height="72" fill="#2b5bff"/><text x="36" y="43" text-anchor="middle" fill="#fff" font-size="22" font-weight="700">' . strtoupper(substr($k, 0, 2)) . '</text>';
    }
    return $o . '</svg>';
};

$wbFmtHeader = static function (array $w): string {
    $sym = trim((string) ($w['symbol'] ?? '$'));
    $dec = (int) ($w['decimals'] ?? 2);
    return $sym . ' ' . number_format((float) $w['amount'], $dec);
};

$wbFmtShort = static function (array $w): string {
    $sym = (string) ($w['symbol'] ?? '$');
    $dec = (int) ($w['decimals'] ?? 2);
    return $sym . number_format((float) $w['amount'], $dec);
};

$wbStatusText = static function (array $w) use ($wbModeUse): string {
    $pend = (float) ($w['pending'] ?? 0);
    $resv = (float) ($w['reserved'] ?? 0);
    $dec = (int) ($w['decimals'] ?? 2);
    $sym = (string) ($w['symbol'] ?? '$');
    if ($wbModeUse === 'hero') {
        return 'Pending ' . $sym . number_format($pend, $dec) . ' · Reserved ' . $sym . number_format($resv, $dec);
    }
    if ($pend <= 0 && $resv <= 0) {
        return 'Available balance';
    }
    $parts = [];
    if ($pend > 0) {
        $parts[] = 'Pending ' . $sym . number_format($pend, $dec);
    }
    if ($resv > 0) {
        $parts[] = 'Reserved ' . $sym . number_format($resv, $dec);
    }
    return implode(' · ', $parts);
};

$wbStylePrinted = !empty($GLOBALS['__nv_wb_css_done']);
$GLOBALS['__nv_wb_css_done'] = true;
?>
<section class="wb wb--<?= $wbEsc($wbModeUse) ?><?= $wbIsFill ? ' wb--fill' : '' ?>" aria-label="Multi-currency wallet" data-wb>
    <?php if (!$wbStylePrinted): ?>
    <style>
        .wb { --wb-ink: #1f2230; --wb-mute: #6b7280; width: 100%; font-family: inherit; color: var(--wb-ink); min-width: 0; }
        .wb:not(.wb--fill) { max-width: 440px; }
        .wb.wb--fill { max-width: none; height: 100%; display: flex; flex-direction: column; }
        .wb * { box-sizing: border-box; }

        /* Shared signature soft outer frame */
        .wb-card {
            display: flex; flex-direction: column; height: 100%; width: 100%;
            background: linear-gradient(180deg, #fcfcfd 0%, #f3f4f6 100%);
            box-shadow: 0 0 0 1px var(--nv-line, rgba(15, 23, 42, .08)), 0 16px 32px -24px rgba(15, 23, 42, .22), inset 0 1.5px 0 #fff;
        }
        .wb-card--compact {
            padding: 8px 8px 10px; border-radius: 22px;
        }
        .wb-card--hero {
            padding: 10px 10px 12px; border-radius: 28px; height: auto;
        }

        /* Signature radiant glossy-blue header */
        .wb-head {
            position: relative; overflow: hidden; text-align: center; color: #fff;
            background:
                radial-gradient(62% 95% at 38% -8%, rgba(255, 255, 255, .74), rgba(255, 255, 255, 0) 70%),
                linear-gradient(180deg, #6ea0f9 0%, #4a8bf6 45%, #3b82f6 100%);
            box-shadow: inset 0 -10px 24px -12px rgba(30, 64, 175, .36);
        }
        .wb-card--compact .wb-head {
            flex: 1; display: flex; flex-direction: column; justify-content: space-between;
            min-height: 134px;
            border-radius: 17px; padding: 14px 14px 18px;
        }
        .wb-card--hero .wb-head {
            border-radius: 22px; padding: 14px 18px 20px;
        }

        .wb-top {
            display: flex; align-items: center; justify-content: space-between; gap: 6px;
        }
        .wb-glass {
            border: 1px solid rgba(255, 255, 255, .44);
            background: rgba(255, 255, 255, .2);
            color: #fff;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }
        .wb-navbtn {
            flex: none; display: grid; place-items: center; width: 26px; height: 26px;
            border-radius: 50%; cursor: pointer; transition: background-color .16s ease, transform .16s ease;
        }
        .wb-navbtn:hover { background: rgba(255, 255, 255, .34); transform: scale(1.05); }
        .wb-navbtn svg { width: 13px; height: 13px; }

        .wb-label {
            display: inline-flex; align-items: center; gap: 6px;
            height: 24px; line-height: 1; padding: 0 10px 0 5px;
            border-radius: 999px; font-size: 11.5px; font-weight: 600;
            transition: opacity .16s ease;
            white-space: nowrap;
        }
        .wb-label .wb-lbl-flag {
            width: 15px; height: 15px; border-radius: 50%; overflow: hidden; flex: none;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, .55);
        }
        .wb-card--hero .wb-label {
            height: 26px; padding: 0 12px 0 6px; font-size: 12px;
        }
        .wb-card--hero .wb-label .wb-lbl-flag { width: 17px; height: 17px; }

        .wb-amt-wrap {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            margin-top: 8px;
        }
        .wb-card--hero .wb-amt-wrap { margin-top: 12px; }
        .wb-amt {
            display: block; font-weight: 700; letter-spacing: -.025em;
            line-height: 1.08; font-variant-numeric: tabular-nums;
            transition: opacity .16s ease;
        }
        .wb-card--compact .wb-amt { font-size: 30px; }
        .wb-card--hero .wb-amt { font-size: 36px; }
        .wb-sub {
            display: block; margin-top: 4px; font-size: 11.5px; font-weight: 500;
            color: rgba(255, 255, 255, .88); transition: opacity .16s ease;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;
        }
        .wb-card--hero .wb-sub { font-size: 12.5px; margin-top: 6px; }
        .wb-amt.is-swap, .wb-label.is-swap, .wb-sub.is-swap { opacity: 0; }

        /* Compact bottom flag strip + Wallet link */
        .wb-strip {
            display: flex; align-items: center; justify-content: space-between; gap: 6px;
            padding: 10px 6px 2px;
        }
        .wb-flags {
            display: flex; align-items: center; gap: 6px; flex-wrap: nowrap; min-width: 0;
        }
        .wb-flagbtn {
            flex: none; display: grid; place-items: center;
            width: 26px; height: 26px; padding: 0; border-radius: 50%;
            overflow: hidden; border: 2px solid transparent; background: #fff;
            box-shadow: 0 0 0 1px rgba(15, 23, 42, .12);
            cursor: pointer; transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }
        .wb-flagbtn:hover { transform: translateY(-1px) scale(1.06); }
        .wb-flagbtn.is-active {
            border-color: #ffffff;
            box-shadow: 0 0 0 2px #2b5bff, 0 4px 10px -2px rgba(43, 91, 255, .45);
            transform: scale(1.08);
        }
        .wb-wlink {
            flex: none; display: grid; place-items: center;
            width: 28px; height: 28px; padding: 0; border-radius: 50%;
            text-decoration: none;
            background: rgba(43, 91, 255, .1); color: #2b5bff;
            transition: background-color .16s ease, color .16s ease, transform .16s ease;
        }
        .wb-wlink:hover { background: #2b5bff; color: #fff; transform: translateX(1px); }
        .wb-wlink svg { width: 13px; height: 13px; }

        /* Hero 3x2 currency pill grid (no tall vertical stack) */
        .wb-grid {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px; list-style: none; margin: 12px 0 0; padding: 0;
        }
        .wb-pill {
            display: flex; align-items: center; gap: 9px; width: 100%;
            min-height: 50px; padding: 7px 10px; border-radius: 15px;
            border: 1px solid rgba(15, 23, 42, .06); text-align: left; cursor: pointer;
            background: linear-gradient(180deg, #fff, #fafafb); color: inherit; font-family: inherit;
            box-shadow: 0 5px 12px -8px rgba(15, 23, 42, .18), inset 0 1px 0 #fff;
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease, background .16s ease;
        }
        .wb-pill:hover { transform: translateY(-1px); box-shadow: 0 8px 16px -9px rgba(15, 23, 42, .24), inset 0 1px 0 #fff; }
        .wb-pill.is-active {
            background: linear-gradient(180deg, #f3f7ff, #e8f0fe);
            border-color: #93b4fd;
            box-shadow: 0 0 0 1px rgba(59, 130, 246, .2), 0 6px 14px -8px rgba(37, 99, 235, .28);
        }
        .wb-pill__flag {
            flex: none; width: 28px; height: 28px; border-radius: 50%; overflow: hidden;
            box-shadow: 0 0 0 1px rgba(15, 23, 42, .08);
        }
        .wb-pill__copy { min-width: 0; flex: 1; }
        .wb-pill__copy b { display: block; font-size: 12px; font-weight: 700; color: var(--wb-mute); line-height: 1.15; }
        .wb-pill.is-active .wb-pill__copy b { color: #2b5bff; }
        .wb-pill__copy span {
            display: block; font-size: 13.5px; font-weight: 700; color: var(--wb-ink);
            font-variant-numeric: tabular-nums; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            margin-top: 2px;
        }

        /* Hero bottom utility bar */
        .wb-hero-foot {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            margin-top: 12px; padding: 10px 4px 0;
            border-top: 1px solid rgba(15, 23, 42, .06);
        }
        .wb-hero-count {
            font-size: 12px; font-weight: 600; color: var(--wb-mute);
        }
        .wb-hero-add {
            display: inline-flex; align-items: center; gap: 5px;
            height: 30px; padding: 0 12px; border-radius: 999px;
            border: 1px solid rgba(43, 91, 255, .28);
            background: rgba(43, 91, 255, .08); color: #2b5bff;
            font-size: 12px; font-weight: 600; cursor: pointer;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease;
        }
        .wb-hero-add:hover { background: #2b5bff; border-color: #2b5bff; color: #fff; }
        html[data-theme="dark"] .wb-hero-foot { border-top-color: rgba(255, 255, 255, .08); }
        html[data-theme="dark"] .wb-hero-add {
            background: rgba(96, 165, 250, .16); border-color: rgba(96, 165, 250, .35); color: #93c5fd;
        }
        html[data-theme="dark"] .wb-hero-add:hover { background: #2b5bff; border-color: #2b5bff; color: #fff; }

        .wb-flagbtn:focus-visible, .wb-navbtn:focus-visible, .wb-pill:focus-visible, .wb-act:focus-visible, .wb-wlink:focus-visible {
            outline: 2px solid #2b5bff; outline-offset: 2px;
        }

        /* Dark theme support */
        html[data-theme="dark"] .wb { --wb-ink: #f3f4f6; --wb-mute: #a1a1aa; }
        html[data-theme="dark"] .wb-card {
            background: linear-gradient(180deg, #1d1e22 0%, #16171a 100%);
            box-shadow: 0 0 0 1px rgba(255, 255, 255, .07), 0 18px 36px -22px rgba(0, 0, 0, .7), inset 0 1px 0 rgba(255, 255, 255, .06);
        }
        html[data-theme="dark"] .wb-flagbtn { background: #19191a; box-shadow: 0 0 0 1px rgba(255, 255, 255, .14); }
        html[data-theme="dark"] .wb-flagbtn.is-active { border-color: #19191a; box-shadow: 0 0 0 2px #60a5fa; }
        html[data-theme="dark"] .wb-wlink { background: rgba(96, 165, 250, .18); color: #93c5fd; }
        html[data-theme="dark"] .wb-wlink:hover { background: #2b5bff; color: #fff; }
        html[data-theme="dark"] .wb-pill {
            background: linear-gradient(180deg, #25262b, #202126);
            border-color: rgba(255, 255, 255, .06);
            box-shadow: 0 5px 12px -8px rgba(0, 0, 0, .45), inset 0 1px 0 rgba(255, 255, 255, .05);
        }
        html[data-theme="dark"] .wb-pill.is-active {
            background: linear-gradient(180deg, #223052, #1b2642);
            border-color: rgba(96, 165, 250, .5);
        }
        html[data-theme="dark"] .wb-pill.is-active .wb-pill__copy b { color: #93c5fd; }
        html[data-theme="dark"] .wb-acts { border-top-color: rgba(255, 255, 255, .08); }
        html[data-theme="dark"] .wb-act {
            background: linear-gradient(180deg, #25262b, #1f2024); color: #f3f4f6;
            box-shadow: 0 6px 14px -9px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 255, 255, .06);
        }
        html[data-theme="dark"] .wb-act i { background: rgba(255, 255, 255, .09); color: #f3f4f6; }

        @media (max-width: 640px) {
            .wb-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .wb-full { display: none; }
            .wb-short { display: inline; }
            .wb-card--hero .wb-amt { font-size: 31px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .wb-navbtn, .wb-flagbtn, .wb-pill, .wb-act, .wb-amt, .wb-label, .wb-sub { transition: none; }
        }
    </style>
    <?php endif; ?>

    <div class="wb-card wb-card--<?= $wbEsc($wbModeUse) ?>">
        <div class="wb-head">
            <div class="wb-top">
                <button type="button" class="wb-glass wb-navbtn" data-wb-prev aria-label="Previous currency wallet">
                    <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7.5 2.5 4 6l3.5 3.5"/></svg>
                </button>
                <span class="wb-glass wb-label" data-wb-label aria-live="polite">
                    <span class="wb-lbl-flag" data-wb-lbl-flag><?= $wbFlag((string) $wbFirst['flag']) ?></span>
                    <span data-wb-lbl-text><?= $wbEsc($wbFirst['code']) ?> Balance</span>
                </span>
                <button type="button" class="wb-glass wb-navbtn" data-wb-next aria-label="Next currency wallet">
                    <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 2.5 8 6 4.5 9.5"/></svg>
                </button>
            </div>
            <div class="wb-amt-wrap">
                <b class="wb-amt" data-wb-amt><?= $wbEsc($wbFmtHeader($wbFirst)) ?></b>
                <small class="wb-sub" data-wb-sub><?= $wbEsc($wbStatusText($wbFirst)) ?></small>
            </div>
        </div>

        <?php if ($wbModeUse === 'compact'): ?>
            <div class="wb-strip">
                <div class="wb-flags" role="listbox" aria-label="Switch currency wallet">
                    <?php foreach ($wbRows as $i => $w):
                        $isActive = ($i === $wbActiveIdx);
                        $code = strtoupper((string) $w['code']);
                        $rawPend = (float) ($w['pending'] ?? 0);
                        $rawResv = (float) ($w['reserved'] ?? 0);
                    ?>
                        <button
                            type="button"
                            class="wb-flagbtn<?= $isActive ? ' is-active' : '' ?>"
                            role="option"
                            aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                            aria-label="<?= $wbEsc($code . ' balance ' . $wbFmtShort($w)) ?>"
                            title="<?= $wbEsc($code . ': ' . $wbFmtShort($w)) ?>"
                            data-wb-row
                            data-idx="<?= $i ?>"
                            data-code="<?= $wbEsc($code) ?>"
                            data-name="<?= $wbEsc($w['name'] ?? $code) ?>"
                            data-symbol="<?= $wbEsc($w['symbol'] ?? '$') ?>"
                            data-decimals="<?= (int) ($w['decimals'] ?? 2) ?>"
                            data-amt="<?= $wbEsc($wbFmtHeader($w)) ?>"
                            data-sub="<?= $wbEsc($wbStatusText($w)) ?>"
                            data-raw-avail="<?= $wbEsc((string) ($w['amount'] ?? 0)) ?>"
                            data-raw-pending="<?= $wbEsc((string) $rawPend) ?>"
                            data-raw-reserved="<?= $wbEsc((string) $rawResv) ?>"
                            data-rate="<?= $wbEsc((string) ($w['rate'] ?? 1)) ?>"
                        ><?= $wbFlag((string) $w['flag']) ?></button>
                    <?php endforeach; ?>
                </div>
                <a href="<?= $wbEsc($wbWalletUrl) ?>" class="wb-wlink" data-wb-link="wallet" aria-label="View all wallets" title="View all wallets">
                    <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 2.5 8 6 4.5 9.5"/></svg>
                </a>
            </div>
        <?php else: ?>
            <ul class="wb-grid" role="listbox" aria-label="Currency wallets">
                <?php foreach ($wbRows as $i => $w):
                    $isActive = ($i === $wbActiveIdx);
                    $code = strtoupper((string) $w['code']);
                    $rawPend = (float) ($w['pending'] ?? 0);
                    $rawResv = (float) ($w['reserved'] ?? 0);
                ?>
                    <li>
                        <button
                            type="button"
                            class="wb-pill<?= $isActive ? ' is-active' : '' ?>"
                            role="option"
                            aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                            data-wb-row
                            data-idx="<?= $i ?>"
                            data-code="<?= $wbEsc($code) ?>"
                            data-name="<?= $wbEsc($w['name'] ?? $code) ?>"
                            data-symbol="<?= $wbEsc($w['symbol'] ?? '$') ?>"
                            data-decimals="<?= (int) ($w['decimals'] ?? 2) ?>"
                            data-amt="<?= $wbEsc($wbFmtHeader($w)) ?>"
                            data-sub="<?= $wbEsc($wbStatusText($w)) ?>"
                            data-raw-avail="<?= $wbEsc((string) ($w['amount'] ?? 0)) ?>"
                            data-raw-pending="<?= $wbEsc((string) $rawPend) ?>"
                            data-raw-reserved="<?= $wbEsc((string) $rawResv) ?>"
                            data-rate="<?= $wbEsc((string) ($w['rate'] ?? 1)) ?>"
                        >
                            <span class="wb-pill__flag"><?= $wbFlag((string) $w['flag']) ?></span>
                            <span class="wb-pill__copy">
                                <b><?= $wbEsc($code) ?></b>
                                <span><?= $wbEsc($wbFmtShort($w)) ?></span>
                            </span>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="wb-hero-foot">
                <span class="wb-hero-count" data-wb-count><?= count($wbRows) ?> active wallets</span>
                <button type="button" class="wb-hero-add" data-wb-add-trigger>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add wallet
                </button>
            </div>
        <?php endif; ?>
    </div>

    <script>
    (function () {
        var root = document.currentScript.parentNode;
        var label = root.querySelector('[data-wb-label]');
        var lblText = root.querySelector('[data-wb-lbl-text]');
        var lblFlag = root.querySelector('[data-wb-lbl-flag]');
        var amt = root.querySelector('[data-wb-amt]');
        var sub = root.querySelector('[data-wb-sub]');
        var rows = Array.from(root.querySelectorAll('[data-wb-row]'));
        var grid = root.querySelector('.wb-grid');
        var countEl = root.querySelector('[data-wb-count]');
        var prevBtn = root.querySelector('[data-wb-prev]');
        var nextBtn = root.querySelector('[data-wb-next]');
        if (!rows.length) return;

        var activeIdx = Math.max(0, rows.findIndex(function (x) { return x.classList.contains('is-active'); }));

        function syncCount() {
            if (countEl) countEl.textContent = rows.length + (rows.length === 1 ? ' active wallet' : ' active wallets');
        }

        function setCurQuery(url, code) {
            if (!url || url.charAt(0) === '#') return url;
            try {
                var u = new URL(url, window.location.href);
                u.searchParams.set('cur', code);
                return u.pathname.split('/').pop() + u.search + u.hash;
            } catch (e) {
                return url;
            }
        }

        function updateLinks(code) {
            root.querySelectorAll('[data-wb-link]').forEach(function (a) {
                if (!a.dataset.baseHref) a.dataset.baseHref = a.getAttribute('href');
                if (a.dataset.baseHref && a.dataset.baseHref.indexOf('index.php?page=') === 0) {
                    a.setAttribute('href', setCurQuery(a.dataset.baseHref, code));
                }
            });
        }

        function activate(idx) {
            activeIdx = (idx + rows.length) % rows.length;
            var r = rows[activeIdx];
            rows.forEach(function (x) {
                var on = (x === r);
                x.classList.toggle('is-active', on);
                x.setAttribute('aria-selected', on ? 'true' : 'false');
            });

            if (label) label.classList.add('is-swap');
            if (amt) amt.classList.add('is-swap');
            if (sub) sub.classList.add('is-swap');

            var flagSvg = r.querySelector('svg');
            setTimeout(function () {
                if (lblText) lblText.textContent = r.dataset.code + ' Balance';
                if (lblFlag && flagSvg) lblFlag.innerHTML = flagSvg.outerHTML;
                if (amt) amt.textContent = r.dataset.amt;
                if (sub) sub.textContent = r.dataset.sub || 'Available balance';
                if (label) label.classList.remove('is-swap');
                if (amt) amt.classList.remove('is-swap');
                if (sub) sub.classList.remove('is-swap');
            }, 130);

            updateLinks(r.dataset.code);
            root.dispatchEvent(new CustomEvent('wb:select', {
                bubbles: true,
                detail: {
                    code: r.dataset.code,
                    name: r.dataset.name,
                    symbol: r.dataset.symbol,
                    decimals: parseInt(r.dataset.decimals || '2', 10),
                    amt: r.dataset.amt,
                    sub: r.dataset.sub,
                    avail: parseFloat(r.dataset.rawAvail || '0'),
                    pending: parseFloat(r.dataset.rawPending || '0'),
                    reserved: parseFloat(r.dataset.rawReserved || '0'),
                    rate: parseFloat(r.dataset.rate || '1')
                }
            }));
        }

        rows.forEach(function (r) {
            r.addEventListener('click', function () {
                var i = rows.indexOf(r);
                if (i >= 0) activate(i);
            });
        });
        prevBtn && prevBtn.addEventListener('click', function () { activate(activeIdx - 1); });
        nextBtn && nextBtn.addEventListener('click', function () { activate(activeIdx + 1); });

        root.wbAddWallet = function (w) {
            if (!grid || !w || !w.code) return false;
            var existing = rows.findIndex(function (x) { return x.dataset.code === w.code; });
            if (existing >= 0) { activate(existing); return true; }
            var li = document.createElement('li');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'wb-pill';
            btn.setAttribute('role', 'option');
            btn.setAttribute('aria-selected', 'false');
            btn.setAttribute('data-wb-row', '');
            btn.dataset.code = w.code;
            btn.dataset.name = w.name || w.code;
            btn.dataset.symbol = w.symbol || '$';
            btn.dataset.decimals = String(w.decimals != null ? w.decimals : 2);
            var dec = w.decimals != null ? w.decimals : 2;
            var sym = w.symbol || '$';
            var zeroVal = sym + (0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
            btn.dataset.amt = sym.trim() + ' ' + Number(w.amount || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
            btn.dataset.sub = root.querySelector('.wb-card--hero') ? ('Pending ' + zeroVal + ' · Reserved ' + zeroVal) : 'Available balance';
            btn.dataset.rawAvail = String(w.amount || 0);
            btn.dataset.rawPending = '0';
            btn.dataset.rawReserved = '0';
            btn.dataset.rate = String(w.rate || 1);
            var shortVal = sym + Number(w.amount || 0).toLocaleString(undefined, { minimumFractionDigits: dec, maximumFractionDigits: dec });
            btn.innerHTML = '<span class="wb-pill__flag">' + (w.flagSvg || '') + '</span><span class="wb-pill__copy"><b>' + w.code + '</b><span>' + shortVal + '</span></span>';
            btn.addEventListener('click', function () {
                var i = rows.indexOf(btn);
                if (i >= 0) activate(i);
            });
            li.appendChild(btn);
            grid.appendChild(li);
            rows.push(btn);
            syncCount();
            activate(rows.length - 1);
            return true;
        };

        root.wbRemoveWallet = function (code) {
            var idx = rows.findIndex(function (x) { return x.dataset.code === code; });
            if (idx < 0 || rows.length <= 1) return false;
            var btn = rows[idx];
            var li = btn.closest('li');
            if (li) li.remove();
            rows.splice(idx, 1);
            syncCount();
            activate(0);
            return true;
        };
    })();
    </script>
</section>
