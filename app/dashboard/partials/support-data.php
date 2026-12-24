<?php

declare(strict_types=1);
/**
 * Shared Support Data Model (app/dashboard/partials/support-data.php)
 * Single source of truth for tickets.php, new-ticket.php, help-centre.php, and feedback.php.
 * Syncs via localStorage: nv_support_tickets_v1 and nv_support_feedback_v1.
 */

$nvSupportTicketsSeed = [
    [
        'id'       => 'TKT-2094',
        'subject'  => 'Apple Gift Card code still showing pending',
        'topic'    => 'Orders',
        'ref'      => 'ORD-8421',
        'priority' => 'High',
        'status'   => 'Open',
        'updated'  => '14 mins ago',
        'messages' => [
            ['from' => 'Ada Okafor',     'role' => 'user',  'time' => 'Today, 09:42', 'text' => 'I paid for a $50 Apple Gift Card (ORD-8421) from my USD wallet. Payment cleared, but the code is still marked Pending.'],
            ['from' => 'NESVRA Support', 'role' => 'agent', 'time' => 'Today, 09:48', 'text' => 'Hi Ada, we see your payment cleared. Our supplier is completing the security check on this denomination and your code will appear in Digital Codes shortly. Reply here if it does not arrive within 15 minutes.'],
        ],
    ],
    [
        'id'       => 'TKT-2081',
        'subject'  => 'Europe 10 GB eSIM APN check on iPhone',
        'topic'    => 'eSIM',
        'ref'      => 'ESM-4102',
        'priority' => 'Normal',
        'status'   => 'In review',
        'updated'  => 'Yesterday',
        'messages' => [
            ['from' => 'Ada Okafor',     'role' => 'user',  'time' => 'Yesterday, 16:15', 'text' => 'Installed my Europe 10 GB eSIM before takeoff. Should Data Roaming be turned on for the Travel eSIM line?'],
            ['from' => 'NESVRA Support', 'role' => 'agent', 'time' => 'Yesterday, 16:22', 'text' => 'Yes! Keep Data Roaming ON for the Travel eSIM line and OFF for your primary home SIM so you avoid roaming fees from your home carrier.'],
        ],
    ],
    [
        'id'       => 'TKT-2065',
        'subject'  => 'Duplicate card authorisation released?',
        'topic'    => 'Payments',
        'ref'      => 'DEP-7712',
        'priority' => 'Normal',
        'status'   => 'Resolved',
        'updated'  => 'Nov 19, 2026',
        'messages' => [
            ['from' => 'Ada Okafor',     'role' => 'user',  'time' => 'Nov 19, 11:05', 'text' => 'My card attempt failed once before succeeding. Will the first hold drop off?'],
            ['from' => 'NESVRA Support', 'role' => 'agent', 'time' => 'Nov 19, 11:18', 'text' => 'Confirmed! Only the successful deposit (DEP-7712) was captured. The failed authorisation was voided automatically.'],
        ],
    ],
    [
        'id'       => 'TKT-2040',
        'subject'  => 'Prepaid electricity token for EKEDC meter',
        'topic'    => 'Recharge',
        'ref'      => 'BIL-7041',
        'priority' => 'Low',
        'status'   => 'Resolved',
        'updated'  => 'Nov 14, 2026',
        'messages' => [
            ['from' => 'Ada Okafor',     'role' => 'user',  'time' => 'Nov 14, 14:30', 'text' => 'Where can I copy my EKEDC prepaid token again after closing the modal?'],
            ['from' => 'NESVRA Support', 'role' => 'agent', 'time' => 'Nov 14, 14:35', 'text' => 'Open Travel & bills -> Bill history. Every electricity payment displays its 20-digit token with a one-click Copy button.'],
        ],
    ],
];

$nvSupportRefs = [
    ['ref' => 'ORD-8421', 'label' => 'ORD-8421 · Apple Gift Card ($50)'],
    ['ref' => 'BKG-4901', 'label' => 'BKG-4901 · Flight LOS to LHR (British Airways)'],
    ['ref' => 'BIL-7041', 'label' => 'BIL-7041 · EKEDC Prepaid Power'],
    ['ref' => 'ESM-4102', 'label' => 'ESM-4102 · Europe 10 GB Travel eSIM'],
    ['ref' => 'DEP-7712', 'label' => 'DEP-7712 · USD Wallet Deposit'],
];

$nvSupportFeedbackSeed = [
    ['id' => 'FDB-312', 'type' => 'Product feedback', 'category' => 'Travel & Bills',    'ref' => '',         'date' => 'Nov 20, 2026', 'summary' => 'Love the one-click saved biller chips on Pay a Bill. Would be great to schedule monthly DStv renewals too.', 'status' => 'Reviewed'],
    ['id' => 'FDB-298', 'type' => 'Formal complaint', 'category' => 'Checkout & Wallet', 'ref' => 'ORD-8390', 'date' => 'Nov 11, 2026', 'summary' => 'Card 3DS prompt timed out on slow hotel Wi-Fi and took 10 minutes to reflect void.',                       'status' => 'Resolved'],
];

$nvHelpCentreFaqs = [
    ['cat' => 'payments', 'badge' => 'Payments', 'q' => 'Which payment methods can I use on NESVRA?', 'a' => 'You can pay using your single-USD Wallet balance, debit/credit cards (Visa & Mastercard), bank transfer, or mobile money where supported locally. Available methods appear automatically at checkout.'],
    ['cat' => 'payments', 'badge' => 'Payments', 'q' => 'My payment failed, but money left my account. What happens next?', 'a' => 'If an order shows Payment not completed, the charge is a temporary bank authorisation that is automatically voided and released within 1 to 5 business days. Open a ticket with your reference if it stays pending longer.'],
    ['cat' => 'wallet',   'badge' => 'Wallet',   'q' => 'How does the single-USD wallet and local display currency work?', 'a' => 'Your NESVRA wallet holds a single USD balance so every product price stays transparent. Choose your preferred display currency in Preferences to automatically see live local equivalents across the dashboard.'],
    ['cat' => 'wallet',   'badge' => 'Wallet',   'q' => 'What is the difference between Available and Pending wallet balance?', 'a' => 'Available funds can be spent or withdrawn immediately. Pending funds are awaiting bank or card settlement confirmation, or reserved for an in-flight order.'],
    ['cat' => 'delivery', 'badge' => 'Delivery & codes', 'q' => 'Where do I find my gift card, gaming, or software keys?', 'a' => 'Every delivered PIN, voucher, or licence key appears in Digital codes (and in Gift card purchases / Gaming / Software) and is emailed to your account address. Codes stay masked until you click Reveal.'],
    ['cat' => 'delivery', 'badge' => 'Delivery & codes', 'q' => 'A digital code or PIN did not work. What should I do?', 'a' => 'First confirm your store account region matches the voucher currency (for example, US Apple ID for a US Apple card). If it still fails, open a support ticket with the order reference and a screenshot of the error.'],
    ['cat' => 'refunds',  'badge' => 'Refunds',  'q' => 'When am I eligible for an automatic refund?', 'a' => 'You are refunded automatically if a recharge or bill payment is rejected by the carrier/biller, or if an order fails before any code is issued. Revealed digital codes and completed top-ups to valid numbers cannot be reversed.'],
    ['cat' => 'esim',     'badge' => 'Recharge & eSIM', 'q' => 'How do I install and activate my travel eSIM?', 'a' => 'Open My eSIMs, scan the QR code under Settings -> Mobile Service -> Add eSIM (or use manual SM-DP+ entry), label the line Travel, and turn Data Roaming ON for the eSIM line only when you land.'],
    ['cat' => 'esim',     'badge' => 'Recharge & eSIM', 'q' => 'What if a recipient number was entered incorrectly?', 'a' => 'Always verify the country code and carrier before confirming. Recharges sent to a valid number on a network cannot be reversed, whereas invalid numbers fail and refund automatically to your USD wallet.'],
    ['cat' => 'account',  'badge' => 'Account',  'q' => 'How do I secure my wallet and account?', 'a' => 'Enable Two-step verification and set a 4 to 6 digit Transaction PIN in Account & security. Withdrawals, transfers, and email/password changes always require verification.'],
];
