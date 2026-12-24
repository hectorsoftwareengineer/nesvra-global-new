<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Partners',
    'eyebrow'    => 'Partner programme',
    'title'      => 'Build supply, distribution and technology together',
    'lead'       => 'We work with digital brands, regional distributors, payment networks and technology providers to expand cross-border commerce.',
    'image'      => '../assets/img/media/globe.webp',
    'cta'        => ['Become a partner', 'business-contact.php?topic=partners'],
    'secondary'  => ['White-label services', 'business-white-label.php'],
    'benefits_title' => 'How we partner',
    'benefits' => [
        ['ri-store-3-line',       'Suppliers',    'Gift card brands, mobile aggregators, eSIM carriers and travel inventory partners.'],
        ['ri-share-forward-line', 'Distributors', 'Retail networks and platforms bringing digital products to everyday customers.'],
        ['ri-cpu-line',           'Technology',   'Payment processors, identity verification, messaging and cloud infrastructure.'],
        ['ri-mic-line',           'Media',        'Publishers, creators and ecosystems introducing cross-border digital tools.'],
    ],
    'steps' => [
        ['Start a conversation', 'Share your product, coverage or integration proposal.'],
        ['Technical & legal fit','Review API specs, SLA targets and compliance requirements.'],
        ['Sandbox integration',  'Test fulfilment, error handling and reconciliation flows.'],
        ['Launch & grow',        'Co-market and expand supported countries together.'],
    ],
    'faqs' => [
        ['How do suppliers integrate with NESVRA?', 'Through REST APIs or managed catalogue feeds with automated stock and pricing checks.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
