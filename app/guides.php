<?php

declare(strict_types=1);
$pageTitle = 'Knowledge Centre & Product Guides | NESVRA Global';

$guides = [
    'esim' => [
        'cat'   => 'Travel eSIM',
        'icon'  => 'ri-sim-card-2-line',
        'title' => 'Install & activate your travel eSIM',
        'lead'  => 'Follow these realistic steps on iPhone or Android so you land with mobile data already working.',
        'steps' => [
            ['Confirm your phone is unlocked', 'Check Settings > General > About (iPhone) or SIM settings (Android) to confirm carrier unlock and eSIM support before buying.'],
            ['Install over Wi-Fi before departure', 'Open your NESVRA order confirmation and scan the QR code under Add eSIM. Label it clearly as NESVRA Travel.'],
            ['Keep your primary SIM for calls & SMS', 'Leave your main line on for banking OTPs and WhatsApp, and set NESVRA Travel as your Mobile Data line once you land.'],
            ['Turn on Data Roaming only for NESVRA', 'Switch Data Roaming ON for the travel eSIM line and OFF for your home SIM to avoid carrier roaming charges.'],
        ],
        'cta'   => ['Open interactive iPhone/Android guide', 'esim-setup.php?tab=installation'],
    ],
    'gift-cards' => [
        'cat'   => 'Gift cards',
        'icon'  => 'ri-gift-2-line',
        'title' => 'Redeem a digital gift card safely',
        'lead'  => 'Always verify the region and currency before revealing or gifting a code.',
        'steps' => [
            ['Match the account country', 'A US gift card only redeems on a US store account. Confirm the region tag on the product card before checkout.'],
            ['Reveal your code in your account', 'Once payment is confirmed, your PIN appears in your order receipt and by email.'],
            ['Enter inside the official store', 'Open the brand\'s official app or website (never a third-party link) and paste the code into Redeem.'],
            ['Keep the receipt for support', 'If the store rejects a code, contact support with your NESVRA order reference and a screenshot of the error.'],
        ],
        'cta'   => ['Browse gift cards', 'gift-cards.php'],
    ],
    'software' => [
        'cat'   => 'Software',
        'icon'  => 'ri-window-2-line',
        'title' => 'Activate software licences & subscriptions',
        'lead'  => 'Download, enter your key and manage prepaid terms with zero surprise renewals.',
        'steps' => [
            ['Download from the official vendor', 'Always install directly from the publisher\'s official website or app store.'],
            ['Sign in to the right account', 'Check whether the licence is for a personal, student or business seat before activating.'],
            ['Apply your product key or link', 'Copy the key from your NESVRA receipt and enter it in the vendor\'s Activate or Redeem screen.'],
            ['Track expiry in your account', 'Prepaid licences do not auto-charge; return to NESVRA whenever you want to extend another term.'],
        ],
        'cta'   => ['Browse software licences', 'software.php'],
    ],
    'airtime' => [
        'cat'   => 'Airtime & data',
        'icon'  => 'ri-smartphone-line',
        'title' => 'Send international airtime & data',
        'lead'  => 'Top up prepaid mobile numbers in seconds across supported carriers.',
        'steps' => [
            ['Select country and enter number', 'Include the full international dialing code and double-check every digit before continuing.'],
            ['Confirm carrier detection', 'We show the matched operator automatically; switch manually if the recipient ported their number.'],
            ['Pick airtime or a data bundle', 'Choose a preset pill or enter a custom amount. You see the exact local value received before you pay.'],
            ['Receive instant confirmation', 'Credits usually arrive within seconds alongside a downloadable receipt in your account.'],
        ],
        'cta'   => ['Send airtime now', 'airtime.php'],
    ],
    'bills' => [
        'cat'   => 'Bill payments',
        'icon'  => 'ri-bill-line',
        'title' => 'Verify and pay utility bills',
        'lead'  => 'Pay electricity, cable TV, internet and water with mandatory account-name verification.',
        'steps' => [
            ['Pick country and biller', 'Select the utility category and the exact provider on the customer\'s bill or meter card.'],
            ['Enter meter or smartcard number', 'Click Verify to confirm the registered account holder name before entering an amount.'],
            ['Choose package or custom amount', 'Cable and internet plans show preset packages; electricity lets you enter any supported amount.'],
            ['Save your token or receipt', 'Prepaid electricity tokens appear instantly on screen, by email and inside your order history.'],
        ],
        'cta'   => ['Pay a bill', 'bills.php'],
    ],
    'gaming' => [
        'cat'   => 'Gaming',
        'icon'  => 'ri-gamepad-line',
        'title' => 'Check gaming regions before you redeem',
        'lead'  => 'PlayStation, Xbox, Steam and Nintendo enforce regional locks differently.',
        'steps' => [
            ['Check your console store region', 'Sign in to your account profile to confirm which country and currency your wallet is set to.'],
            ['Pick the matching voucher', 'Use our Gaming Region Guide to confirm compatibility before ordering.'],
            ['Redeem directly in the store', 'Paste the code inside the official PlayStation, Xbox, Steam or Nintendo redeem screen.'],
            ['Verify wallet credit', 'Balances update immediately and are ready for games, add-ons or memberships.'],
        ],
        'cta'   => ['Open Gaming Region Guide', 'gaming-regions.php'],
    ],
];

$activeKey = strtolower(trim((string) ($_GET['g'] ?? 'esim')));
if (!array_key_exists($activeKey, $guides)) {
    $activeKey = 'esim';
}
$active = $guides[$activeKey];
require __DIR__ . '/partials/head.php';
?>

<body class="bg-white text-dark">
    <?php require __DIR__ . '/partials/navbar.php'; ?>

    <main id="app">
        <!-- Chatwoot-style Clean 3-Column Documentation Layout -->
        <section class="relative w-full bg-white pb-20 pt-28 font-body sm:pb-28 sm:pt-32">
            <div class="mx-auto max-w-[1280px] px-6 sm:px-10 lg:px-16">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-14">

                    <!-- Left Sidebar: Product Guide Navigation -->
                    <aside class="lg:col-span-3" aria-label="Product guides">
                        <div class="lg:sticky lg:top-28">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">Knowledge Centre</p>
                            <nav class="mt-4 flex flex-col gap-1 border-l border-[#EAECEF]">
                                <?php foreach ($guides as $key => $g): ?>
                                    <?php $on = $key === $activeKey; ?>
                                    <a
                                        href="guides.php?g=<?= $key ?>"
                                        class="-ml-px flex items-center gap-2.5 border-l-2 py-2 pl-4 text-sm font-medium transition <?= $on ? 'border-[#2F5BFF] font-semibold text-[#2F5BFF]' : 'border-transparent text-[#4B5563] hover:border-slate-300 hover:text-[#111827]' ?>"
                                    >
                                        <i class="<?= htmlspecialchars($g['icon'], ENT_QUOTES, 'UTF-8') ?> text-base leading-none"></i>
                                        <span><?= htmlspecialchars($g['cat'], ENT_QUOTES, 'UTF-8') ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </nav>

                            <div class="mt-8 border-t border-[#EAECEF] pt-6">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#6B7280]">More resources</p>
                                <div class="mt-3 flex flex-col gap-2 text-sm font-medium text-[#4B5563]">
                                    <a href="country-guides.php" class="transition hover:text-[#2F5BFF]">Country guides &rarr;</a>
                                    <a href="help.php" class="transition hover:text-[#2F5BFF]">Help Centre &rarr;</a>
                                    <a href="faqs.php" class="transition hover:text-[#2F5BFF]">All FAQs &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <!-- Main Editorial Guide Content -->
                    <article class="lg:col-span-9" data-aos="fade-up">
                        <p class="text-xs font-semibold text-[#2F5BFF]"><?= htmlspecialchars($active['cat'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h1 class="mt-2 font-heading text-3xl font-semibold leading-[1.08] tracking-[-0.03em] text-[#111827] sm:text-4xl">
                            <?= htmlspecialchars($active['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h1>
                        <p class="mt-3 max-w-2xl text-[15.5px] leading-relaxed text-[#4B5563]">
                            <?= htmlspecialchars($active['lead'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <!-- Clean Numbered Steps (Zero Boxed Card Soup) -->
                        <div class="mt-10 divide-y divide-[#EAECEF] border-t border-[#EAECEF]">
                            <?php foreach ($active['steps'] as $si => $st): ?>
                                <div class="grid grid-cols-1 gap-2 py-7 sm:grid-cols-12 sm:items-baseline sm:gap-6">
                                    <div class="flex items-center gap-3 sm:col-span-5">
                                        <span class="font-heading text-xs font-semibold tabular-nums text-[#2F5BFF]">
                                            0<?= $si + 1 ?>
                                        </span>
                                        <h2 class="font-heading text-base font-semibold text-[#111827]">
                                            <?= htmlspecialchars($st[0], ENT_QUOTES, 'UTF-8') ?>
                                        </h2>
                                    </div>
                                    <p class="text-[14.5px] leading-relaxed text-[#4B5563] sm:col-span-7">
                                        <?= htmlspecialchars($st[1], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="<?= htmlspecialchars($active['cta'][1], ENT_QUOTES, 'UTF-8') ?>" class="btn-primary px-6 py-3 text-sm">
                                <span><?= htmlspecialchars($active['cta'][0], ENT_QUOTES, 'UTF-8') ?></span>
                                <i class="ri-arrow-right-line text-base"></i>
                            </a>
                            <a href="contact.php" class="text-sm font-semibold text-[#4B5563] transition hover:text-[#2F5BFF]">
                                Need help with this step?
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/partials/footer.php'; ?>
</body>

</html>
