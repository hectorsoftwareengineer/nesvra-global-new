<?php

declare(strict_types=1);
$section = strtolower(trim((string) ($_GET['section'] ?? 'overview')));
$titles = [
    'overview' => 'Overview',
    'wallet'   => 'Wallet',
    'orders'   => 'Orders & codes',
    'connect'  => 'Connectivity',
    'travel'   => 'Travel & bills',
    'rewards'  => 'Rewards & shop',
    'account'  => 'Account & security',
    'support'  => 'Help & tickets',
];
if (!array_key_exists($section, $titles)) {
    $section = 'overview';
}
$tab = strtolower(trim((string) ($_GET['tab'] ?? '')));

// Structured sample customer records (mirrors core/views/workspace/overview/app.php)
$orders = [
    ['id' => 'NV-84920', 'item' => 'Europe 10 GB eSIM',       'service' => 'eSIM',       'date' => '14 Dec 2026', 'status' => 'Completed', 'amount' => '$24.00', 'code' => 'QR-EUR10-4821-90PL'],
    ['id' => 'NV-84877', 'item' => 'Amazon Gift Card · $50',  'service' => 'Gift card',  'date' => '11 Dec 2026', 'status' => 'Completed', 'amount' => '$50.00', 'code' => 'K7QM-92XD-4PLA-8812'],
    ['id' => 'NV-84840', 'item' => 'MTN Nigeria Airtime',     'service' => 'Airtime',    'date' => '09 Dec 2026', 'status' => 'Pending',   'amount' => '$15.00', 'code' => ''],
    ['id' => 'NV-84795', 'item' => 'PlayStation Store · $25', 'service' => 'Gaming',     'date' => '05 Dec 2026', 'status' => 'Completed', 'amount' => '$25.00', 'code' => 'PSN4-71MR-90QX-1129'],
    ['id' => 'NV-84711', 'item' => 'IKEDC Prepaid Meter',     'service' => 'Bill',       'date' => '02 Dec 2026', 'status' => 'Completed', 'amount' => '$18.50', 'code' => '4501-8829-1034-9941'],
    ['id' => 'NV-84650', 'item' => 'Steam Wallet · $20',      'service' => 'Gaming',     'date' => '28 Nov 2026', 'status' => 'Failed',    'amount' => '$20.00', 'code' => ''],
];

$badgeClass = static function (string $status): string {
    return match ($status) {
        'Completed', 'Active', 'Verified', 'Open' => 'bg-emerald-50 text-emerald-700',
        'Pending', 'In progress', 'Awaiting'      => 'bg-amber-50 text-amber-800',
        'Failed', 'Cancelled'                     => 'bg-rose-50 text-rose-700',
        default                                   => 'bg-slate-100 text-slate-600',
    };
};

$dashSection = $section;
$dashPageTitle = $titles[$section];
require __DIR__ . '/partials/dashboard-shell.php';
?>

<?php if ($section === 'overview'): ?>
    <!-- =========================================================
         1. OVERVIEW (Balances + Quick Actions + Recent Orders + Checklist)
         ========================================================= -->
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="font-mono text-[11px] font-medium uppercase tracking-[0.08em] text-[#6B7280]">Welcome back</p>
            <h2 class="mt-1 font-heading text-2xl font-semibold tracking-[-0.03em] text-[#121111]">Here's your account summary</h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="dashboard.php?section=wallet&tab=add" class="btn-primary">
                <span>Add money</span>
                <i class="ri-arrow-right-s-line"></i>
            </a>
        </div>
    </div>

    <!-- 4 Clean Summary Metric Surfaces (Balances + Rewards) -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-[#0F0F0F] p-5 text-white">
            <div class="flex items-center justify-between text-xs text-white/65">
                <span>US Dollar</span>
                <span class="font-mono text-[11px] text-white/80">USD</span>
            </div>
            <p class="mt-6 font-heading text-3xl font-semibold tracking-[-0.03em] tabular-nums">$248.50</p>
            <p class="mt-1 text-xs text-white/55">$12.00 pending</p>
        </div>

        <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
            <div class="flex items-center justify-between text-xs text-[#6B7280]">
                <span>Nigerian Naira</span>
                <span class="font-mono text-[11px] text-[#121111]">NGN</span>
            </div>
            <p class="mt-6 font-heading text-3xl font-semibold tracking-[-0.03em] text-[#121111] tabular-nums">&#8358;85,400</p>
            <p class="mt-1 text-xs text-[#6B7280]">Available balance</p>
        </div>

        <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
            <div class="flex items-center justify-between text-xs text-[#6B7280]">
                <span>Euro</span>
                <span class="font-mono text-[11px] text-[#121111]">EUR</span>
            </div>
            <p class="mt-6 font-heading text-3xl font-semibold tracking-[-0.03em] text-[#121111] tabular-nums">&euro;32.10</p>
            <p class="mt-1 text-xs text-[#6B7280]">Available balance</p>
        </div>

        <a href="dashboard.php?section=rewards" class="group rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <div class="flex items-center justify-between text-xs text-[#6B7280]">
                <span>Reward points</span>
                <i class="ri-award-line text-base text-brand-orange"></i>
            </div>
            <p class="mt-6 font-heading text-3xl font-semibold tracking-[-0.03em] text-[#121111] tabular-nums">1,240</p>
            <p class="mt-1 text-xs text-[#0B57D0] group-hover:underline">Worth $12.40 &rarr;</p>
        </a>
    </div>

    <!-- Quick Actions Row (Clean Hairline Pills) -->
    <div class="mt-6 flex flex-wrap gap-2">
        <?php foreach ([
            ['airtime.php',                          'ri-smartphone-line', 'Airtime'],
            ['mobile-data.php',                      'ri-wifi-line',       'Data'],
            ['gift-cards.php',                       'ri-gift-2-line',     'Gift cards'],
            ['esim.php',                             'ri-sim-card-2-line', 'Travel eSIM'],
            ['bills.php',                            'ri-bill-line',       'Pay bill'],
            ['flights.php',                          'ri-plane-line',      'Flights'],
            ['dashboard.php?section=wallet&tab=send','ri-send-plane-line', 'Send money'],
        ] as [$href, $ic, $lbl]): ?>
            <a
                href="<?= $href ?>"
                class="inline-flex items-center gap-2 rounded-full border border-[#EAECEF] bg-white px-4 py-2 text-[13px] font-medium text-[#121111] transition hover:border-[#0B57D0] hover:text-[#0B57D0]"
            >
                <i class="<?= $ic ?> text-base text-[#0B57D0]"></i>
                <span><?= $lbl ?></span>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Main 2-Column Split: Recent Orders + Action Checklist -->
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Recent Orders -->
        <section class="rounded-2xl border border-[#EAECEF] bg-white lg:col-span-8">
            <div class="flex items-center justify-between border-b border-[#EAECEF] px-5 py-4">
                <h3 class="font-heading text-base font-semibold text-[#121111]">Recent orders</h3>
                <a href="dashboard.php?section=orders" class="text-xs font-medium text-[#0B57D0] hover:underline">All orders &rarr;</a>
            </div>
            <div class="divide-y divide-[#EAECEF]">
                <?php foreach (array_slice($orders, 0, 5) as $o): ?>
                    <a href="dashboard.php?section=orders" class="flex items-center justify-between gap-4 px-5 py-3.5 transition hover:bg-[#FAFBFB]">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-[#121111]"><?= htmlspecialchars($o['item'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="mt-0.5 font-mono text-[11px] text-[#6B7280]"><?= $o['id'] ?> &middot; <?= $o['service'] ?> &middot; <?= $o['date'] ?></p>
                        </div>
                        <span class="hidden shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-medium sm:inline-flex <?= $badgeClass($o['status']) ?>">
                            <?= $o['status'] ?>
                        </span>
                        <span class="shrink-0 font-mono text-sm font-medium tabular-nums text-[#121111]"><?= $o['amount'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Right Rail: Verification & Needs Attention -->
        <div class="space-y-4 lg:col-span-4">
            <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
                <div class="flex items-center justify-between">
                    <h3 class="font-heading text-sm font-semibold text-[#121111]">Verification level</h3>
                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Level 1</span>
                </div>
                <p class="mt-2 text-xs text-[#6B7280]">Monthly limit: <span class="font-mono text-[#121111]">$1,000.00</span></p>
                <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full w-1/2 rounded-full bg-[#0B57D0]"></div>
                </div>
                <a href="dashboard.php?section=account&tab=verify" class="mt-4 inline-flex text-xs font-medium text-[#0B57D0] hover:underline">
                    Upgrade to Level 2 &rarr;
                </a>
            </div>

            <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
                <h3 class="font-heading text-sm font-semibold text-[#121111]">Needs attention</h3>
                <ul class="mt-3 divide-y divide-[#EAECEF] text-[13px]">
                    <li class="flex items-center justify-between gap-2 py-2.5 first:pt-0">
                        <span class="text-[#4B5563]">1 pending airtime order</span>
                        <a href="dashboard.php?section=orders" class="font-medium text-[#0B57D0] hover:underline">View</a>
                    </li>
                    <li class="flex items-center justify-between gap-2 py-2.5">
                        <span class="text-[#4B5563]">Turn on 2-step verification</span>
                        <a href="dashboard.php?section=account&tab=security" class="font-medium text-[#0B57D0] hover:underline">Set up</a>
                    </li>
                    <li class="flex items-center justify-between gap-2 py-2.5 last:pb-0">
                        <span class="text-[#4B5563]">eSIM not installed yet</span>
                        <a href="dashboard.php?section=connect" class="font-medium text-[#0B57D0] hover:underline">Install</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

<?php elseif ($section === 'wallet'): ?>
    <!-- =========================================================
         2. WALLET (Balances + Add/Send/Withdraw/Exchange/Cards/Activity)
         ========================================================= -->
    <?php $wt = $tab ?: 'balances'; ?>
    <div class="mb-6 flex flex-wrap gap-1 border-b border-[#EAECEF]" data-dash-tabs>
        <?php foreach ([
            'balances' => 'Balances & activity',
            'add'      => 'Add money',
            'send'     => 'Send',
            'withdraw' => 'Withdraw',
            'exchange' => 'Exchange',
            'cards'    => 'Virtual cards',
        ] as $k => $lbl): ?>
            <button
                type="button"
                data-dt-btn="<?= $k ?>"
                class="-mb-px cursor-pointer whitespace-nowrap border-b-2 px-4 py-3 text-[13.5px] font-medium transition <?= $wt === $k ? 'border-[#0B57D0] text-[#0B57D0]' : 'border-transparent text-[#6B7280] hover:text-[#121111]' ?>"
            ><?= $lbl ?></button>
        <?php endforeach; ?>
    </div>

    <div data-dt-panel="balances" class="<?= $wt === 'balances' ? '' : 'hidden' ?>">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl bg-[#0F0F0F] p-5 text-white">
                <p class="font-mono text-xs text-white/60">USD</p>
                <p class="mt-4 font-heading text-3xl font-semibold tabular-nums">$248.50</p>
                <p class="mt-1 text-xs text-white/55">Available · $12.00 pending</p>
            </div>
            <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
                <p class="font-mono text-xs text-[#6B7280]">NGN</p>
                <p class="mt-4 font-heading text-3xl font-semibold tabular-nums text-[#121111]">&#8358;85,400</p>
                <p class="mt-1 text-xs text-[#6B7280]">Available balance</p>
            </div>
            <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
                <p class="font-mono text-xs text-[#6B7280]">EUR</p>
                <p class="mt-4 font-heading text-3xl font-semibold tabular-nums text-[#121111]">&euro;32.10</p>
                <p class="mt-1 text-xs text-[#6B7280]">Available balance</p>
            </div>
        </div>

        <div class="mt-6 rounded-2xl border border-[#EAECEF] bg-white">
            <div class="flex items-center justify-between border-b border-[#EAECEF] px-5 py-4">
                <h2 class="font-heading text-base font-semibold">Recent wallet activity</h2>
                <span class="font-mono text-xs text-[#6B7280]">December 2026</span>
            </div>
            <div class="divide-y divide-[#EAECEF] text-sm">
                <?php foreach ([
                    ['Card deposit',           '14 Dec · Visa ••4242',     '+$100.00', 'text-emerald-700'],
                    ['Europe 10 GB eSIM',      '14 Dec · Order NV-84920',  '−$24.00',  'text-[#121111]'],
                    ['Refund · Steam Wallet',  '28 Nov · Auto-refund',     '+$20.00',  'text-emerald-700'],
                    ['MTN Nigeria Airtime',    '09 Dec · Order NV-84840',  '−$15.00',  'text-[#121111]'],
                ] as [$t, $sub, $amt, $cls]): ?>
                    <div class="flex items-center justify-between gap-4 px-5 py-3.5">
                        <div>
                            <p class="font-medium text-[#121111]"><?= $t ?></p>
                            <p class="text-xs text-[#6B7280]"><?= $sub ?></p>
                        </div>
                        <span class="font-mono font-medium tabular-nums <?= $cls ?>"><?= $amt ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div data-dt-panel="add" class="<?= $wt === 'add' ? '' : 'hidden' ?> max-w-lg rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Add money to wallet</h2>
        <p class="mt-1 text-sm text-[#6B7280]">Wallet funding depends on country availability and Level 1 verification.</p>
        <form onsubmit="event.preventDefault(); this.querySelector('[data-ok]').classList.remove('hidden');" class="mt-5 space-y-4">
            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-[#374151]">Amount</label>
                    <input type="number" min="5" required placeholder="50.00" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono text-sm focus:border-[#0B57D0] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-[#374151]">Currency</label>
                    <select class="mt-1.5 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#0B57D0] focus:outline-none">
                        <option>USD</option><option>NGN</option><option>EUR</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-primary w-full">Continue to payment</button>
            <p data-ok class="hidden rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800">Deposit preview ready. Live checkout activates when payment rails are connected.</p>
        </form>
    </div>

    <div data-dt-panel="send" class="<?= $wt === 'send' ? '' : 'hidden' ?> max-w-lg rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Send money</h2>
        <form onsubmit="event.preventDefault(); this.querySelector('[data-ok]').classList.remove('hidden');" class="mt-4 space-y-4">
            <div>
                <label class="block text-xs font-medium text-[#374151]">Recipient email or phone</label>
                <input type="text" required placeholder="name@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-[#0B57D0] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-[#374151]">Amount (USD)</label>
                <input type="number" min="1" required placeholder="25.00" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono text-sm focus:border-[#0B57D0] focus:outline-none">
            </div>
            <button type="submit" class="btn-primary w-full">Review transfer</button>
            <p data-ok class="hidden rounded-xl bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-800">Transfer preview ready. Verification code is always required before money moves.</p>
        </form>
    </div>

    <div data-dt-panel="withdraw" class="<?= $wt === 'withdraw' ? '' : 'hidden' ?> max-w-lg rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Withdraw to bank or mobile money</h2>
        <p class="mt-2 text-sm text-[#6B7280]">Add a verified payout account in Account &amp; security to enable withdrawals.</p>
        <a href="dashboard.php?section=account&tab=verify" class="btn-primary mt-5">Complete verification</a>
    </div>

    <div data-dt-panel="exchange" class="<?= $wt === 'exchange' ? '' : 'hidden' ?> max-w-lg rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Currency exchange</h2>
        <p class="mt-1 text-sm text-[#6B7280]">Convert between your USD, NGN and EUR balances at the displayed rate.</p>
        <div class="mt-5 grid grid-cols-2 gap-3">
            <div class="rounded-xl border border-slate-200 p-3">
                <p class="font-mono text-[11px] text-[#6B7280]">FROM USD</p>
                <p class="mt-1 font-mono text-lg font-medium">$100.00</p>
            </div>
            <div class="rounded-xl border border-slate-200 p-3">
                <p class="font-mono text-[11px] text-[#6B7280]">TO EUR (EST.)</p>
                <p class="mt-1 font-mono text-lg font-medium">&euro;92.40</p>
            </div>
        </div>
        <button type="button" class="btn-primary mt-5 w-full">Preview conversion</button>
    </div>

    <div data-dt-panel="cards" class="<?= $wt === 'cards' ? '' : 'hidden' ?> rounded-2xl border border-[#EAECEF] bg-white p-8">
        <i class="ri-bank-card-line text-3xl text-[#0B57D0]"></i>
        <h2 class="mt-3 font-heading text-lg font-semibold">Virtual cards</h2>
        <p class="mt-1 max-w-md text-sm text-[#6B7280]">Virtual cards are issued only in supported regions after identity verification.</p>
    </div>

<?php elseif ($section === 'orders'): ?>
    <!-- =========================================================
         3. ORDERS & CODES (Replaces 8 separate sidebar links!)
         ========================================================= -->
    <div class="mb-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div class="flex flex-wrap gap-1.5" data-order-filters>
            <?php foreach (['All', 'Completed', 'Pending', 'Failed', 'Codes'] as $idx => $fl): ?>
                <button
                    type="button"
                    data-order-filter="<?= $fl ?>"
                    class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-medium transition <?= $idx === 0 ? 'bg-[#121111] text-white' : 'border border-[#EAECEF] bg-white text-[#4B5563] hover:border-[#121111]' ?>"
                ><?= $fl ?></button>
            <?php endforeach; ?>
        </div>
        <input
            type="search"
            id="ord-search"
            placeholder="Search order ID or item..."
            class="w-full rounded-xl border border-[#EAECEF] bg-white px-3.5 py-2 text-xs font-medium focus:border-[#0B57D0] focus:outline-none sm:w-56"
        >
    </div>

    <div class="overflow-hidden rounded-2xl border border-[#EAECEF] bg-white">
        <div class="divide-y divide-[#EAECEF]">
            <?php foreach ($orders as $o): ?>
                <div
                    data-order-row
                    data-status="<?= $o['status'] ?>"
                    data-has-code="<?= $o['code'] !== '' ? '1' : '0' ?>"
                    class="flex flex-col gap-3 px-5 py-4 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-medium text-[#121111]"><?= htmlspecialchars($o['item'], ENT_QUOTES, 'UTF-8') ?></p>
                            <span class="rounded-full px-2 py-0.5 text-[11px] font-medium <?= $badgeClass($o['status']) ?>"><?= $o['status'] ?></span>
                        </div>
                        <p class="mt-0.5 font-mono text-[11px] text-[#6B7280]"><?= $o['id'] ?> &middot; <?= $o['service'] ?> &middot; <?= $o['date'] ?></p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <?php if ($o['code'] !== ''): ?>
                            <div class="flex items-center gap-2 rounded-lg border border-[#EAECEF] bg-[#F7F8FA] px-2.5 py-1.5 font-mono text-xs">
                                <span data-code-mask>&bull;&bull;&bull;&bull;-&bull;&bull;&bull;&bull;-&bull;&bull;&bull;&bull;</span>
                                <span data-code-plain class="hidden text-[#121111]"><?= htmlspecialchars($o['code'], ENT_QUOTES, 'UTF-8') ?></span>
                                <button type="button" data-code-reveal class="cursor-pointer font-sans text-[11px] font-medium text-[#0B57D0] hover:underline">Reveal</button>
                            </div>
                        <?php endif; ?>
                        <span class="w-16 text-right font-mono text-sm font-medium tabular-nums text-[#121111]"><?= $o['amount'] ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php elseif ($section === 'connect'): ?>
    <!-- =========================================================
         4. CONNECTIVITY (My eSIMs + Airtime/Data + Saved Numbers + Bulk)
         ========================================================= -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
            <div class="flex items-center justify-between">
                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800">Ready to install</span>
                <span class="font-mono text-xs text-[#6B7280]">10 GB · 30d</span>
            </div>
            <h2 class="mt-4 font-heading text-lg font-semibold">Europe Regional eSIM</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Validity starts when you connect in Europe.</p>
            <div class="mt-5 flex items-center gap-4">
                <a href="esim-setup.php?tab=installation" class="btn-primary">Install guide</a>
            </div>
        </div>

        <a href="airtime.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <i class="ri-smartphone-line text-2xl text-brand-orange"></i>
            <h2 class="mt-4 font-heading text-lg font-semibold">Buy airtime &amp; data</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Top up numbers across 22+ markets instantly.</p>
            <span class="mt-4 inline-flex text-xs font-medium text-[#0B57D0]">Open recharge tool &rarr;</span>
        </a>

        <a href="bulk-airtime.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <i class="ri-stack-line text-2xl text-[#0B57D0]"></i>
            <h2 class="mt-4 font-heading text-lg font-semibold">Bulk CSV recharge</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Send airtime to multiple recipients in one upload.</p>
            <span class="mt-4 inline-flex text-xs font-medium text-[#0B57D0]">Upload CSV &rarr;</span>
        </a>
    </div>

    <div class="mt-6 rounded-2xl border border-[#EAECEF] bg-white">
        <div class="flex items-center justify-between border-b border-[#EAECEF] px-5 py-4">
            <h3 class="font-heading text-base font-semibold">Saved phone numbers</h3>
            <a href="airtime.php" class="text-xs font-medium text-[#0B57D0] hover:underline">+ Recharge number</a>
        </div>
        <div class="divide-y divide-[#EAECEF] text-sm">
            <div class="flex items-center justify-between px-5 py-3.5">
                <div><p class="font-medium">Mum · Lagos</p><p class="font-mono text-xs text-[#6B7280]">+234 803 ••• 4421 · MTN</p></div>
                <a href="airtime.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Top up</a>
            </div>
            <div class="flex items-center justify-between px-5 py-3.5">
                <div><p class="font-medium">Kwame · Accra</p><p class="font-mono text-xs text-[#6B7280]">+233 24 ••• 9104 · MTN Ghana</p></div>
                <a href="airtime.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Top up</a>
            </div>
        </div>
    </div>

<?php elseif ($section === 'travel'): ?>
    <!-- =========================================================
         5. TRAVEL & BILLS
         ========================================================= -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <a href="flights.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <i class="ri-plane-line text-2xl text-[#0B57D0]"></i>
            <h2 class="mt-3 font-heading text-base font-semibold">Search flights</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Compare fares and baggage rules upfront.</p>
        </a>
        <a href="hotels.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <i class="ri-hotel-line text-2xl text-[#0B57D0]"></i>
            <h2 class="mt-3 font-heading text-base font-semibold">Search hotels</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Rooms with clear cancellation policies.</p>
        </a>
        <a href="bills.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <i class="ri-bill-line text-2xl text-brand-orange"></i>
            <h2 class="mt-3 font-heading text-base font-semibold">Pay a bill</h2>
            <p class="mt-1 text-xs text-[#6B7280]">Electricity, cable TV, internet and water.</p>
        </a>
    </div>

    <div class="mt-6 rounded-2xl border border-[#EAECEF] bg-white">
        <div class="flex items-center justify-between border-b border-[#EAECEF] px-5 py-4">
            <h3 class="font-heading text-base font-semibold">Saved billers</h3>
            <a href="bills.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Pay new bill &rarr;</a>
        </div>
        <div class="divide-y divide-[#EAECEF] text-sm">
            <div class="flex items-center justify-between px-5 py-3.5">
                <div><p class="font-medium">Home Meter · IKEDC</p><p class="font-mono text-xs text-[#6B7280]">Meter 4501 ••• 882 · Prepaid</p></div>
                <a href="bills.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Pay again</a>
            </div>
            <div class="flex items-center justify-between px-5 py-3.5">
                <div><p class="font-medium">DSTV Compact</p><p class="font-mono text-xs text-[#6B7280]">Smartcard 7029 ••• 119</p></div>
                <a href="bills.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Renew</a>
            </div>
        </div>
    </div>

<?php elseif ($section === 'rewards'): ?>
    <!-- =========================================================
         6. REWARDS & SHOP (Points + Referrals + Coupons + Wishlist)
         ========================================================= -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl bg-[#0F0F0F] p-5 text-white">
            <p class="font-mono text-xs text-white/60">POINTS BALANCE</p>
            <p class="mt-4 font-heading text-3xl font-semibold tabular-nums">1,240 pts</p>
            <p class="mt-1 text-xs text-white/60">Worth $12.40 at checkout</p>
        </div>
        <div class="rounded-2xl border border-[#EAECEF] bg-white p-5">
            <p class="font-mono text-xs text-[#6B7280]">ACTIVE COUPON</p>
            <p class="mt-4 font-mono text-2xl font-semibold text-[#121111]">NESVRA10</p>
            <p class="mt-1 text-xs text-[#6B7280]">10% off eligible gift cards</p>
        </div>
        <a href="favourites.php" class="rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
            <p class="font-mono text-xs text-[#6B7280]">SAVED ITEMS</p>
            <p class="mt-4 font-heading text-2xl font-semibold text-[#121111]">Open wishlist</p>
            <p class="mt-1 text-xs text-[#0B57D0]">View saved products &rarr;</p>
        </a>
    </div>

    <div class="mt-6 rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Invite friends, earn rewards</h2>
        <p class="mt-1 max-w-lg text-sm text-[#6B7280]">Share your referral link and both of you earn reward points when they complete a first order.</p>
        <div class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center">
            <input readonly value="https://nesvra.com/r/ada-okafor" class="flex-1 rounded-xl border border-[#EAECEF] bg-[#F7F8FA] px-4 py-2.5 font-mono text-xs text-[#121111]">
            <button type="button" data-copy-code="https://nesvra.com/r/ada-okafor" class="btn-primary shrink-0">
                <span>Copy link</span>
                <i class="ri-file-copy-line"></i>
            </button>
        </div>
    </div>

<?php elseif ($section === 'account'): ?>
    <!-- =========================================================
         7. ACCOUNT & SECURITY (Consolidates 15+ settings links into 4 clean tabs!)
         ========================================================= -->
    <?php $at = $tab ?: 'profile'; ?>
    <div class="mb-6 flex flex-wrap gap-1 border-b border-[#EAECEF]" data-dash-tabs>
        <?php foreach ([
            'profile'       => 'Profile & preferences',
            'security'      => 'Security & 2FA',
            'verify'        => 'Verification',
            'notifications' => 'Notifications & privacy',
        ] as $k => $lbl): ?>
            <button
                type="button"
                data-dt-btn="<?= $k ?>"
                class="-mb-px cursor-pointer whitespace-nowrap border-b-2 px-4 py-3 text-[13.5px] font-medium transition <?= $at === $k ? 'border-[#0B57D0] text-[#0B57D0]' : 'border-transparent text-[#6B7280] hover:text-[#121111]' ?>"
            ><?= $lbl ?></button>
        <?php endforeach; ?>
    </div>

    <div data-dt-panel="profile" class="<?= $at === 'profile' ? '' : 'hidden' ?> max-w-xl rounded-2xl border border-[#EAECEF] bg-white p-6">
        <h2 class="font-heading text-lg font-semibold">Personal details</h2>
        <form onsubmit="event.preventDefault(); this.querySelector('[data-ok]').classList.remove('hidden');" class="mt-5 space-y-4">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><label class="block text-xs font-medium text-[#374151]">First name</label><input type="text" value="Ada" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"></div>
                <div><label class="block text-xs font-medium text-[#374151]">Last name</label><input type="text" value="Okafor" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"></div>
            </div>
            <div><label class="block text-xs font-medium text-[#374151]">Email</label><input type="email" value="ada.okafor@example.com" class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"></div>
            <div><label class="block text-xs font-medium text-[#374151]">Display currency</label><select class="mt-1.5 w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm"><option>USD ($)</option><option>NGN (&#8358;)</option><option>GBP (&pound;)</option><option>EUR (&euro;)</option></select></div>
            <button type="submit" class="btn-primary">Save changes</button>
            <p data-ok class="hidden text-xs font-medium text-emerald-700">Profile updated.</p>
        </form>
    </div>

    <div data-dt-panel="security" class="<?= $at === 'security' ? '' : 'hidden' ?> max-w-2xl divide-y divide-[#EAECEF] rounded-2xl border border-[#EAECEF] bg-white">
        <label class="flex cursor-pointer items-center justify-between gap-4 p-5">
            <div><p class="text-sm font-medium text-[#121111]">Two-step verification (2FA)</p><p class="text-xs text-[#6B7280]">Require a verification code on new sign-ins.</p></div>
            <input type="checkbox" checked class="sr-only"><span class="nv-switch"></span>
        </label>
        <label class="flex cursor-pointer items-center justify-between gap-4 p-5">
            <div><p class="text-sm font-medium text-[#121111]">New device alerts</p><p class="text-xs text-[#6B7280]">Email me whenever someone signs in from a new browser.</p></div>
            <input type="checkbox" checked class="sr-only"><span class="nv-switch"></span>
        </label>
        <div class="flex items-center justify-between gap-4 p-5">
            <div><p class="text-sm font-medium text-[#121111]">Password</p><p class="text-xs text-[#6B7280]">Last changed 2 months ago.</p></div>
            <a href="reset-password.php" class="text-xs font-medium text-[#0B57D0] hover:underline">Change</a>
        </div>
    </div>

    <div data-dt-panel="verify" class="<?= $at === 'verify' ? '' : 'hidden' ?> max-w-xl rounded-2xl border border-[#EAECEF] bg-white p-6">
        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-medium text-emerald-700">Level 1 verified</span>
        <h2 class="mt-3 font-heading text-lg font-semibold">Upgrade to Level 2</h2>
        <p class="mt-1 text-sm text-[#6B7280]">Upload a government ID to raise your monthly limit above $1,000 and unlock transfers and withdrawals.</p>
        <button type="button" class="btn-primary mt-5">Start verification</button>
    </div>

    <div data-dt-panel="notifications" class="<?= $at === 'notifications' ? '' : 'hidden' ?> max-w-2xl divide-y divide-[#EAECEF] rounded-2xl border border-[#EAECEF] bg-white">
        <label class="flex cursor-pointer items-center justify-between gap-4 p-5">
            <div><p class="text-sm font-medium text-[#121111]">Order &amp; delivery emails</p><p class="text-xs text-[#6B7280]">Receipts, eSIM QR codes and recharge confirmations.</p></div>
            <input type="checkbox" checked class="sr-only"><span class="nv-switch"></span>
        </label>
        <label class="flex cursor-pointer items-center justify-between gap-4 p-5">
            <div><p class="text-sm font-medium text-[#121111]">Deals &amp; promo offers</p><p class="text-xs text-[#6B7280]">Discounts on gift cards, gaming and travel eSIMs.</p></div>
            <input type="checkbox" class="sr-only"><span class="nv-switch"></span>
        </label>
    </div>

<?php else: ?>
    <!-- =========================================================
         8. HELP & TICKETS
         ========================================================= -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="rounded-2xl border border-[#EAECEF] bg-white p-6 lg:col-span-7">
            <h2 class="font-heading text-lg font-semibold">My support tickets</h2>
            <div class="mt-4 divide-y divide-[#EAECEF] text-sm">
                <div class="flex items-center justify-between py-3.5">
                    <div><p class="font-medium">Pending MTN top-up · NV-84840</p><p class="font-mono text-xs text-[#6B7280]">#TK-2041 · Opened 09 Dec</p></div>
                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800">Open</span>
                </div>
            </div>
            <a href="contact.php" class="btn-primary mt-5">New support ticket</a>
        </div>

        <div class="space-y-3 lg:col-span-5">
            <a href="help.php" class="block rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
                <h3 class="font-heading text-sm font-semibold">Help Centre</h3>
                <p class="mt-1 text-xs text-[#6B7280]">Search answers across orders, payments and eSIMs.</p>
            </a>
            <a href="guides.php" class="block rounded-2xl border border-[#EAECEF] bg-white p-5 transition hover:border-[#0B57D0]/35">
                <h3 class="font-heading text-sm font-semibold">Product guides</h3>
                <p class="mt-1 text-xs text-[#6B7280]">Step-by-step activation and redemption guides.</p>
            </a>
        </div>
    </div>
<?php endif; ?>

            </main>
        </div>
    </div>

    <script>
        (function() {
            // Mobile sidebar drawer
            var sb = document.getElementById('dash-sidebar');
            var bd = document.getElementById('dash-backdrop');
            var openBtn = document.getElementById('dash-open');
            var closeBtn = document.getElementById('dash-close');
            function toggle(show) {
                if (!sb || !bd) return;
                sb.classList.toggle('-translate-x-full', !show);
                bd.classList.toggle('hidden', !show);
            }
            if (openBtn) openBtn.addEventListener('click', function() { toggle(true); });
            if (closeBtn) closeBtn.addEventListener('click', function() { toggle(false); });
            if (bd) bd.addEventListener('click', function() { toggle(false); });

            // In-page tabs (Wallet / Account)
            document.querySelectorAll('[data-dash-tabs]').forEach(function(bar) {
                var btns = Array.prototype.slice.call(bar.querySelectorAll('[data-dt-btn]'));
                var panels = Array.prototype.slice.call(document.querySelectorAll('[data-dt-panel]'));
                btns.forEach(function(b) {
                    b.addEventListener('click', function() {
                        var k = b.getAttribute('data-dt-btn');
                        btns.forEach(function(x) {
                            var on = x === b;
                            x.classList.toggle('border-[#0B57D0]', on);
                            x.classList.toggle('text-[#0B57D0]', on);
                            x.classList.toggle('border-transparent', !on);
                            x.classList.toggle('text-[#6B7280]', !on);
                        });
                        panels.forEach(function(p) {
                            p.classList.toggle('hidden', p.getAttribute('data-dt-panel') !== k);
                        });
                    });
                });
            });

            // Orders filter + live search + code reveal
            var fBtns = Array.prototype.slice.call(document.querySelectorAll('[data-order-filter]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-order-row]'));
            var ordSearch = document.getElementById('ord-search');
            var activeFilter = 'All';
            function applyOrders() {
                var q = ordSearch ? ordSearch.value.trim().toLowerCase() : '';
                rows.forEach(function(r) {
                    var st = r.getAttribute('data-status');
                    var hasCode = r.getAttribute('data-has-code') === '1';
                    var okFilter = activeFilter === 'All' || (activeFilter === 'Codes' ? hasCode : st === activeFilter);
                    var okSearch = !q || r.textContent.toLowerCase().indexOf(q) !== -1;
                    r.classList.toggle('hidden', !(okFilter && okSearch));
                });
            }
            fBtns.forEach(function(b) {
                b.addEventListener('click', function() {
                    activeFilter = b.getAttribute('data-order-filter');
                    fBtns.forEach(function(x) {
                        var on = x === b;
                        x.classList.toggle('bg-[#121111]', on);
                        x.classList.toggle('text-white', on);
                        x.classList.toggle('border', !on);
                        x.classList.toggle('border-[#EAECEF]', !on);
                        x.classList.toggle('bg-white', !on);
                        x.classList.toggle('text-[#4B5563]', !on);
                    });
                    applyOrders();
                });
            });
            if (ordSearch) ordSearch.addEventListener('input', applyOrders);

            document.querySelectorAll('[data-code-reveal]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var wrap = btn.parentElement;
                    var mask = wrap.querySelector('[data-code-mask]');
                    var plain = wrap.querySelector('[data-code-plain]');
                    var shown = !plain.classList.contains('hidden');
                    plain.classList.toggle('hidden', shown);
                    mask.classList.toggle('hidden', !shown);
                    btn.textContent = shown ? 'Reveal' : 'Hide';
                });
            });
        })();
    </script>
</body>

</html>
