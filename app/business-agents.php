<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Agents & resellers',
    'eyebrow'    => 'Agents',
    'title'      => 'Earn commission selling what your community needs',
    'lead'       => 'Sell airtime, data, gift cards, eSIMs and bill payments to walk-in customers from one agent workspace with one float.',
    'image'      => '../assets/img/media/happy-customer.webp',
    'cta'        => ['Apply to become an agent', 'business-contact.php?topic=agents'],
    'secondary'  => ['How it works', '#how-it-works'],
    'benefits_title' => 'What you get as an agent',
    'benefits' => [
        ['ri-percent-line',  'Commission on every sale', 'Rates depend on product, country and tier, shown clearly before you confirm each sale.'],
        ['ri-wallet-3-line', 'One float you control',    'Top up once, allocate to branches or sub-agents, and reconcile every sale daily.'],
        ['ri-team-line',     'Staff and branches',       'Add tellers with individual daily spend limits and role permissions.'],
        ['ri-stack-line',    'Bulk CSV tools',           'Upload CSV files for repeat airtime and data batches in seconds.'],
    ],
    'steps' => [
        ['Apply online',     'Choose individual or business agent and share where you sell.'],
        ['Verify identity',  'Upload ID and proof of address (plus business docs if applicable).'],
        ['Fund your float',  'Top up your single balance using any enabled funding method.'],
        ['Start selling',    'Serve customers in seconds and track commission on every confirmed sale.'],
    ],
    'cases' => [
        ['ri-store-3-line',    'Kiosk & shop owner', 'Adds airtime, data and bill payments to an existing counter without extra stock.'],
        ['ri-map-pin-line',    'Market agent',       'Serves daily commuters and traders with fast recharges and printed/SMS receipts.'],
        ['ri-git-branch-line', 'Super-agent',        'Manages sub-agents and branches across multiple towns from one master float.'],
    ],
    'faqs' => [
        ['How much can I earn?', 'Commission depends on the product, country and tier. Exact rates are always shown inside your workspace before you sell.'],
        ['Do I need a physical shop?', 'You need a verified location or registered business. Share your setup details inside the application form.'],
        ['What happens if a sale is reversed?', 'Commission is calculated on confirmed sales and automatically reversed if a transaction is reversed or refunded.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
