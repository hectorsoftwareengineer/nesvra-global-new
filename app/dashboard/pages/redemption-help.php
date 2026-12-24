<?php

declare(strict_types=1);
/**
 * Redemption Help (app/dashboard/pages/redemption-help.php)
 * Searchable Tostra-styled guide page with .nv-tabs category filter
 * and 1-per-row accordion cards so users open only the guide they need.
 */

$nvGuides = [
    [
        'cat'    => 'gift cards',
        'badge'  => 'Gift cards',
        'brand'  => 'Apple',
        'logo'   => '../assets/images/brands/apple.svg',
        'bg'     => '#1D1D1F',
        'title'  => 'Apple Gift Card & App Store Redemption',
        'note'   => 'Region check: Your Apple Account country must match the card currency (e.g. US card for a US Apple ID).',
        'steps'  => [
            'Open the App Store app on iPhone, iPad, or Mac and tap your profile icon.',
            'Tap Redeem Gift Card or Code, then sign in if prompted.',
            'Choose Enter Code Manually, paste your 16-character code, and tap Redeem.',
        ],
    ],
    [
        'cat'    => 'gift cards',
        'badge'  => 'Gift cards',
        'brand'  => 'Amazon',
        'logo'   => '../assets/images/brands/amazon.svg',
        'bg'     => '#FF9900',
        'title'  => 'Amazon Gift Card Balance Activation',
        'note'   => 'Region check: Amazon.com (USD) cards only apply to US accounts; Amazon.co.uk cards apply to UK accounts.',
        'steps'  => [
            'Go to amazon.com/redeem (or the matching regional Amazon domain) and sign in.',
            'Enter the claim code from Digital delivery & codes without spaces.',
            'Click Apply to Your Balance; funds never expire once added.',
        ],
    ],
    [
        'cat'    => 'gift cards',
        'badge'  => 'Gift cards',
        'brand'  => 'Netflix',
        'logo'   => '../assets/images/brands/netflix.svg',
        'bg'     => '#E50914',
        'title'  => 'Netflix Gift Card & Subscription Top-up',
        'note'   => 'Region check: Netflix codes must match the country currency your account is billed in.',
        'steps'  => [
            'Visit netflix.com/redeem in any browser and sign in to your Netflix account.',
            'Enter the 11-digit PIN and click Redeem.',
            'Your credit covers upcoming monthly billing cycles automatically.',
        ],
    ],
    [
        'cat'    => 'gift cards',
        'badge'  => 'Gift cards',
        'brand'  => 'Spotify',
        'logo'   => '../assets/images/brands/spotify.svg',
        'bg'     => '#1DB954',
        'title'  => 'Spotify Premium Voucher Redemption',
        'note'   => 'Region check: Works on Individual Premium plans in the matching country; not valid for Family or Student plans.',
        'steps'  => [
            'Open spotify.com/redeem and log in to your Spotify account.',
            'Type or paste your voucher PIN and complete the verification check.',
            'Click Redeem to extend your Premium Individual subscription immediately.',
        ],
    ],
    [
        'cat'    => 'gaming',
        'badge'  => 'Gaming',
        'brand'  => 'PlayStation',
        'logo'   => '../assets/images/brands/playstation.svg',
        'bg'     => '#00439C',
        'title'  => 'PlayStation Store Wallet & PS Plus Codes',
        'note'   => 'Region check: PSN vouchers are strictly region-locked to the store country (US, UK, EU).',
        'steps'  => [
            'Sign in on PS5, PS4, or store.playstation.com with your matching PSN account.',
            'Open PlayStation Store -> Redeem Codes from the menu.',
            'Enter the 12-character voucher code and confirm to credit your wallet.',
        ],
    ],
    [
        'cat'    => 'gaming',
        'badge'  => 'Gaming',
        'brand'  => 'Steam',
        'logo'   => '../assets/images/brands/steam.svg',
        'bg'     => '#1B2838',
        'title'  => 'Steam Wallet & PC Game Key Activation',
        'note'   => 'Region check: Steam converts global USD wallet codes or requires matching store currency.',
        'steps'  => [
            'Launch the Steam desktop app and sign in to your account.',
            'Click Games in the top menu bar, then choose Redeem a Steam Wallet Code.',
            'Enter the key and click Continue to add the balance to your Steam Wallet.',
        ],
    ],
    [
        'cat'    => 'gaming',
        'badge'  => 'Gaming',
        'brand'  => 'Roblox',
        'logo'   => '../assets/images/brands/roblox.svg',
        'bg'     => '#4F46E5',
        'title'  => 'Roblox Digital Credit & Robux Conversion',
        'note'   => 'Tip: Redeem on a web browser rather than mobile apps to avoid platform store fees.',
        'steps'  => [
            'Go to roblox.com/redeem and sign in to the target Roblox account.',
            'Enter your PIN into the Code field and click Redeem.',
            'Click Convert to Robux or apply the credit toward a Roblox Premium plan.',
        ],
    ],
    [
        'cat'    => 'gaming',
        'badge'  => 'Gaming',
        'brand'  => 'Epic Games',
        'logo'   => '../assets/images/brands/epicgames.svg',
        'bg'     => '#18181B',
        'title'  => 'Epic Games Launcher & Store Code Redemption',
        'note'   => 'Tip: Double-check you are signed into the correct Epic account before confirming.',
        'steps'  => [
            'Open the Epic Games Launcher or visit epicgames.com/redeem.',
            'Click your account name -> Redeem Code.',
            'Paste the 12-character code and click Redeem to add the item or funds.',
        ],
    ],
    [
        'cat'    => 'software & licences',
        'badge'  => 'Software & licences',
        'brand'  => 'Figma',
        'logo'   => '../assets/images/brands/figma.svg',
        'bg'     => '#7C3AED',
        'title'  => 'Figma Professional Seat & Licence Key',
        'note'   => 'Seat note: Workspace admin permissions are required to apply a team or annual key.',
        'steps'  => [
            'Sign in at figma.com and open your team Admin settings.',
            'Navigate to Billing -> Plan & Seats and select Apply Licence Key.',
            'Paste your key to activate the seat and assign an editor.',
        ],
    ],
    [
        'cat'    => 'software & licences',
        'badge'  => 'Software & licences',
        'brand'  => 'Notion',
        'logo'   => '../assets/images/brands/notion.svg',
        'bg'     => '#18181B',
        'title'  => 'Notion Plus Workspace Licence Activation',
        'note'   => 'Seat note: Keys apply to the selected workspace; assign members under Settings & Members.',
        'steps'  => [
            'Open Notion and go to Settings & Members -> Billing.',
            'Choose Redeem Activation Key under the Plus Plan options.',
            'Enter the key and confirm the member seats for your workspace.',
        ],
    ],
    [
        'cat'    => 'software & licences',
        'badge'  => 'Software & licences',
        'brand'  => 'NordVPN',
        'logo'   => '../assets/images/brands/nordvpn.svg',
        'bg'     => '#2563EB',
        'title'  => 'NordVPN Multi-Device Subscription Key',
        'note'   => 'Device limit: Each licence covers up to 6 simultaneous devices on one Nord Account.',
        'steps'  => [
            'Visit my.nordaccount.com/activate and sign in or register.',
            'Enter your activation key and confirm via email.',
            'Download the NordVPN app on your devices and log in with the same account.',
        ],
    ],
];

$cntAll  = count($nvGuides);
$cntGift = count(array_filter($nvGuides, static fn($g) => $g['cat'] === 'gift cards'));
$cntGame = count(array_filter($nvGuides, static fn($g) => $g['cat'] === 'gaming'));
$cntSoft = count(array_filter($nvGuides, static fn($g) => $g['cat'] === 'software & licences'));
?>
<style>
.nv-rh-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}
.nv-rh-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.nv-rh-acc {
    padding: 0;
    overflow: hidden;
    transition: border-color .18s ease, box-shadow .18s ease;
}
.nv-rh-acc.is-open {
    border-color: rgba(43, 91, 255, 0.32);
}
.nv-rh-trigger {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 16px 20px;
    background: transparent;
    border: 0;
    color: var(--nv-ink);
    font: inherit;
    text-align: left;
    cursor: pointer;
}
.nv-rh-trigger:hover {
    background: var(--nv-card-2);
}
.nv-rh-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}
.nv-rh-brand__copy {
    min-width: 0;
}
.nv-rh-brand__copy h3 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.3;
    color: var(--nv-ink);
}
.nv-rh-brand__copy small {
    display: block;
    font-size: 12px;
    color: var(--nv-muted);
    margin-top: 2px;
}
.nv-rh-right {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    flex: none;
}
.nv-rh-chev {
    display: grid;
    place-items: center;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: var(--nv-card-2);
    color: var(--nv-muted);
    transition: transform .2s ease, background-color .18s ease, color .18s ease;
}
.nv-rh-acc.is-open .nv-rh-chev {
    transform: rotate(180deg);
    background: rgba(43, 91, 255, 0.12);
    color: #2B5BFF;
}
.nv-rh-body {
    padding: 0 20px 18px 68px;
    border-top: 1px solid var(--nv-line);
    padding-top: 14px;
}
.nv-rh-body[hidden] { display: none !important; }
@media (max-width: 640px) {
    .nv-rh-body { padding: 14px 18px 18px; }
    .nv-rh-right .nv-pill { display: none; }
}
.nv-rh-steps {
    margin: 0 0 12px;
    padding-left: 18px;
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-ink-2);
}
.nv-rh-note {
    padding: 10px 12px;
    border-radius: 12px;
    background: var(--nv-card-2);
    font-size: 12.5px;
    line-height: 1.45;
    color: var(--nv-ink-2);
}
.nv-rh-trouble {
    margin-top: 16px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.nv-rh-trouble__copy { max-width: 620px; }
.nv-rh-trouble__copy h3 { margin: 0 0 4px; font-size: 15px; font-weight: 600; }
.nv-rh-trouble__copy p { margin: 0; font-size: 13px; line-height: 1.55; color: var(--nv-muted); }
.nv-rh-trouble__ctas { display: flex; flex-wrap: wrap; gap: 8px; }
</style>

<div class="nv-ov" id="nv-rh-page">

    <!-- Tostra Underline Tabs -->
    <div class="nv-tabs" role="tablist" aria-label="Redemption guide categories">
        <?php foreach ([
            ['all',                 'All guides',          $cntAll],
            ['gift cards',          'Gift cards',          $cntGift],
            ['gaming',              'Gaming',              $cntGame],
            ['software & licences', 'Software & licences', $cntSoft],
        ] as [$k, $lbl, $cnt]): ?>
            <button
                type="button"
                data-rh-cat="<?= htmlspecialchars($k, ENT_QUOTES, 'UTF-8') ?>"
                role="tab"
                aria-selected="<?= $k === 'all' ? 'true' : 'false' ?>"
            >
                <?= htmlspecialchars($lbl, ENT_QUOTES, 'UTF-8') ?>
                <span class="nv-tabs__badge"><?= $cnt ?></span>
            </button>
        <?php endforeach; ?>
        <span class="nv-tabs__line" aria-hidden="true"></span>
    </div>

    <!-- Search Bar -->
    <div class="nv-rh-bar">
        <div class="nv-mkt-search" style="max-width:360px;height:40px;box-shadow:none">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" id="nv-rh-q" placeholder="Search brand or redemption step..." autocomplete="off">
        </div>
        <span id="nv-rh-count" style="font-size:12.5px;color:var(--nv-muted)"></span>
    </div>

    <!-- 1-per-row Accordion Guide Cards -->
    <div class="nv-rh-list" id="nv-rh-list">
        <?php foreach ($nvGuides as $idx => $g): ?>
            <article
                class="nv-card nv-rh-acc"
                data-rh-card
                data-cat="<?= htmlspecialchars($g['cat'], ENT_QUOTES, 'UTF-8') ?>"
                data-q="<?= htmlspecialchars(strtolower($g['brand'] . ' ' . $g['badge'] . ' ' . $g['title'] . ' ' . $g['note'] . ' ' . implode(' ', $g['steps'])), ENT_QUOTES, 'UTF-8') ?>"
            >
                <button
                    type="button"
                    class="nv-rh-trigger"
                    aria-expanded="false"
                    aria-controls="nv-rh-body-<?= $idx ?>"
                >
                    <div class="nv-rh-brand">
                        <span class="nv-brand-sq" style="background:<?= htmlspecialchars($g['bg'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
                            <img src="<?= htmlspecialchars($g['logo'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                        </span>
                        <div class="nv-rh-brand__copy">
                            <h3><?= htmlspecialchars($g['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <small><?= htmlspecialchars($g['brand'], ENT_QUOTES, 'UTF-8') ?> &middot; Click to view steps</small>
                        </div>
                    </div>
                    <div class="nv-rh-right">
                        <span class="nv-pill is-info"><?= htmlspecialchars($g['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="nv-rh-chev" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><polyline points="6 9 12 15 18 9"/></svg>
                        </span>
                    </div>
                </button>

                <div class="nv-rh-body" id="nv-rh-body-<?= $idx ?>" hidden>
                    <ol class="nv-rh-steps">
                        <?php foreach ($g['steps'] as $step): ?>
                            <li><?= htmlspecialchars($step, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ol>
                    <div class="nv-rh-note"><?= htmlspecialchars($g['note'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="nv-card nv-empty" id="nv-rh-empty" hidden>
        <span class="nv-empty__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </span>
        <b>No matching redemption guides</b>
        <p>Try another brand name or switch back to all guides.</p>
        <button type="button" class="nv-link-pill" id="nv-rh-reset" style="margin-top:8px">Reset filters</button>
    </div>

    <!-- Troubleshooting Rejected or Already-Redeemed Codes -->
    <section class="nv-card nv-rh-trouble" aria-label="Code troubleshooting">
        <div class="nv-rh-trouble__copy">
            <h3>Troubleshooting a rejected or already-redeemed code</h3>
            <p>
                Verify your account region matches the voucher currency and check for lookalike characters (0 vs O, 1 vs I). If the store reports a code as already redeemed, open a support ticket with your order ID.
            </p>
        </div>
        <div class="nv-rh-trouble__ctas">
            <a href="index.php?page=codes" class="nv-link-pill">View my codes</a>
            <a href="index.php?page=new-ticket" class="nv-pbtn nv-pbtn--add" style="height:38px;padding:0 16px">Open support ticket</a>
        </div>
    </section>

    <p class="nv-ord-spent-line">
        Active display currency: <?= htmlspecialchars($nvCurMeta['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($nvActiveCur, ENT_QUOTES, 'UTF-8') ?>). Never share unredeemed PINs or licence keys with third parties.
    </p>
</div>

<script>
(function () {
    'use strict';
    const cards   = Array.from(document.querySelectorAll('[data-rh-card]'));
    const catBtns = Array.from(document.querySelectorAll('button[data-rh-cat]'));
    const qInput  = document.getElementById('nv-rh-q');
    const listEl  = document.getElementById('nv-rh-list');
    const emptyEl = document.getElementById('nv-rh-empty');
    const cntEl   = document.getElementById('nv-rh-count');
    let curCat    = 'all';

    /* Accordion toggle (one open at a time) */
    cards.forEach((card) => {
        const btn  = card.querySelector('.nv-rh-trigger');
        const body = card.querySelector('.nv-rh-body');
        btn.addEventListener('click', () => {
            const willOpen = body.hidden;
            cards.forEach((other) => {
                other.classList.remove('is-open');
                other.querySelector('.nv-rh-trigger').setAttribute('aria-expanded', 'false');
                other.querySelector('.nv-rh-body').hidden = true;
            });
            if (willOpen) {
                card.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
                body.hidden = false;
            }
        });
    });

    function render() {
        const q = (qInput.value || '').trim().toLowerCase();
        let shown = 0;
        cards.forEach((c) => {
            const ok = (curCat === 'all' || c.dataset.cat === curCat) && (!q || c.dataset.q.includes(q));
            c.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        listEl.style.display = shown > 0 ? '' : 'none';
        emptyEl.hidden = shown > 0;
        cntEl.textContent = `${shown} ${shown === 1 ? 'guide' : 'guides'}`;
    }

    catBtns.forEach((b) => {
        b.addEventListener('click', () => {
            curCat = b.dataset.rhCat;
            catBtns.forEach((x) => x.setAttribute('aria-selected', x === b ? 'true' : 'false'));
            window.dispatchEvent(new Event('resize'));
            render();
        });
    });

    qInput.addEventListener('input', render);

    document.getElementById('nv-rh-reset').addEventListener('click', () => {
        qInput.value = '';
        curCat = 'all';
        catBtns.forEach((x, i) => x.setAttribute('aria-selected', i === 0 ? 'true' : 'false'));
        window.dispatchEvent(new Event('resize'));
        render();
    });

    render();
})();
</script>
