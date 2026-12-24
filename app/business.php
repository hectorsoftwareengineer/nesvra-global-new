<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Business',
    'eyebrow'    => 'NESVRA Business',
    'title'      => 'One platform to sell, distribute and integrate digital products',
    'lead'       => 'Agents, merchants, corporate buyers, developers and white-label partners share one catalogue, each with a workspace built for how they work.',
    'image'      => '../assets/img/media/cta-wide.webp',
    'cta'        => ['Talk to the business team', 'business-contact.php'],
    'secondary'  => ['Explore developer API', 'developers.php'],
    'benefits_title' => 'Choose the programme that fits you',
    'benefits' => [
        ['ri-user-star-line',    'Agents',      'Sell to walk-in customers from one float and earn commission on every sale.',     'business-agents.php'],
        ['ri-store-2-line',      'Merchants',   'Buy at wholesale pricing or integrate our REST API and webhooks into your app.',  'business-merchants.php'],
        ['ri-building-2-line',   'Corporate',   'Bulk buying, department budgets, multi-level approvals and employee rewards.',    'business-corporate.php'],
        ['ri-code-s-slash-line', 'Developers',  'Catalogue, idempotent orders and signed webhooks with a live sandbox.',           'developers.php'],
        ['ri-links-line',        'Affiliates',  'Share tracked links and earn commission on attributed first purchases.',          'business-affiliate.php'],
        ['ri-paint-brush-line',  'White-label', 'Launch your own branded digital store on NESVRA infrastructure.',                 'business-white-label.php'],
    ],
    'steps' => [
        ['Tell us about your business', 'Share your country, audience and the products you want to offer via the enquiry form.'],
        ['Complete verification',       'We confirm business documents and programme terms tailored to your account type.'],
        ['Open your workspace',         'Start selling from the portal, in bulk CSV batches or through the REST API.'],
        ['Track & reconcile',           'Monitor orders, commissions, float and settlements from one clean dashboard.'],
    ],
    'cases' => [
        ['ri-store-2-line',      'Phone & retail shop', 'Adds airtime, data bundles and gift cards directly to the counter.'],
        ['ri-building-2-line',   'HR & people team',    'Runs quarterly staff rewards under department budgets and approvals.'],
        ['ri-code-s-slash-line', 'Fintech & app team',  'Embeds bill payments, eSIMs and digital cards via one API.'],
    ],
    'faqs' => [
        ['Which account type is right for me?', 'Agents sell to walk-in customers, merchants sell through their store or app, corporates buy for staff and customers, and developers integrate the API.'],
        ['Can one company use multiple programmes?', 'Yes. You can start with corporate rewards or merchant ordering and add API access later as you grow.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
