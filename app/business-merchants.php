<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Merchants',
    'eyebrow'    => 'Merchants',
    'title'      => 'Add digital products to your store, app or website',
    'lead'       => 'One catalogue and one balance for gift cards, recharge, eSIM and more. Order from the portal, in bulk or through the REST API.',
    'image'      => '../assets/img/media/phone-hand.webp',
    'cta'        => ['Apply as a merchant', 'business-contact.php?topic=merchants'],
    'secondary'  => ['View API docs', 'developers.php'],
    'benefits_title' => 'What you get as a merchant',
    'benefits' => [
        ['ri-price-tag-3-line',  'Wholesale pricing', 'Buy below retail and see your cost, retail price and margin per product.'],
        ['ri-code-s-slash-line', 'API and webhooks',  'Integrate idempotent orders and HMAC-signed webhooks. Test in the sandbox first.'],
        ['ri-team-line',         'Team roles',        'Separate access for owners, finance, developers and support teams.'],
        ['ri-bank-line',         'Clear settlement',  'Automated statements, reconciliation exports and payouts where permitted.'],
    ],
    'steps' => [
        ['Apply with details', 'Share your business profile, target markets and expected use case.'],
        ['Verify business',    'Complete KYB checks and confirm commercial pricing tiers.'],
        ['Build or order',     'Use the portal immediately, upload bulk CSVs, or integrate sandbox API keys.'],
        ['Go live & scale',    'Request production credentials and track orders and settlement in one place.'],
    ],
    'cases' => [
        ['ri-store-2-line',    'Electronics retailer', 'Offers digital gift cards and gaming credit right at checkout.'],
        ['ri-smartphone-line', 'Super app & wallet',   'Embeds airtime, data and utility bills using one API integration.'],
        ['ri-plane-line',      'Travel agency',        'Bundles country and regional eSIM plans with every flight or hotel booking.'],
    ],
    'faqs' => [
        ['Do I have to integrate the API?', 'No. Many merchants order directly from the web portal or upload CSV batches. The API is ready whenever you want automation.'],
        ['How do webhook retries work?', 'Non-2xx responses are retried with increasing backoff for up to 24 hours. Use the event ID to keep handlers idempotent.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
