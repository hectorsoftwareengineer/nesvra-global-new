<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'White-label',
    'eyebrow'    => 'White-label services',
    'title'      => 'Launch your own branded digital store',
    'lead'       => 'Your brand, your domain and your choice of products and countries, running on NESVRA catalogue, fulfilment and support infrastructure.',
    'image'      => '../assets/img/media/phone-app.webp',
    'cta'        => ['Ask about white-label', 'business-contact.php?topic=white-label'],
    'secondary'  => ['Partner programme', 'business-partners.php'],
    'benefits_title' => 'Your brand, our infrastructure',
    'benefits' => [
        ['ri-palette-line',       'Your brand',        'Apply your own logo, colour palette and customer-facing storefront.'],
        ['ri-toggle-line',        'Modular catalogue', 'Enable only the services and countries covered in your agreement.'],
        ['ri-shield-check-line',  'Fulfilment ready',  'Built-in catalogue sourcing, checkout, delivery and support tools.'],
        ['ri-bar-chart-box-line', 'Full reporting',    'Track sales, active customers, margins and usage in real time.'],
    ],
    'steps' => [
        ['Agree terms',          'Commercial scope, selected modules and compliance review.'],
        ['Brand & configure',    'Connect your domain, branding assets and retail pricing rules.'],
        ['Test end-to-end',      'Verify checkout flows, emails and fulfilment in staging.'],
        ['Launch to customers',  'Open your branded digital storefront with ongoing support.'],
    ],
    'cases' => [
        ['ri-bank-line',      'Banks & wallets',     'Offer a branded rewards and digital lifestyle store to account holders.'],
        ['ri-community-line', 'Community platforms', 'Give members seamless access to gift cards, airtime and data.'],
        ['ri-broadcast-line', 'Media brands',        'Run a dedicated gaming and digital products shop for your audience.'],
    ],
    'faqs' => [
        ['Who handles customer support?', 'You choose during onboarding: your own team, NESVRA support, or a shared hybrid model.'],
        ['Can we use our own custom domain?', 'Yes. Connect your domain and SSL directly to your white-label storefront.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
