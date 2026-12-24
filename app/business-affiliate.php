<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Affiliate programme',
    'eyebrow'    => 'Affiliates',
    'title'      => 'Earn by recommending NESVRA',
    'lead'       => 'Share tracked links with your audience across travel, tech, gaming or diaspora communities and earn on attributed first purchases.',
    'image'      => '../assets/img/media/happy-traveller.webp',
    'cta'        => ['Apply to the programme', 'business-contact.php?topic=affiliate'],
    'secondary'  => ['How it works', '#how-it-works'],
    'benefits_title' => 'What affiliates get',
    'benefits' => [
        ['ri-links-line',      'Tracked links', 'Create dedicated referral links for every channel, video or newsletter.'],
        ['ri-percent-line',    'Commission',    'Earn on attributed first purchases with rates confirmed upon approval.'],
        ['ri-line-chart-line', 'Reporting',     'Monitor clicks, conversions and pending earnings from one clean view.'],
        ['ri-hand-coin-line',  'Payouts',       'Receive eligible commission to a verified payout account where enabled.'],
    ],
    'steps' => [
        ['Apply online',       'Tell us about your website, social channel or community audience.'],
        ['Get tracked links',  'Generate custom links for travel eSIMs, gift cards or airtime.'],
        ['Share with context', 'Publish honest guides, comparisons or recommendations.'],
        ['Earn & withdraw',    'Track confirmed conversions and withdraw eligible payouts.'],
    ],
    'cases' => [
        ['ri-flight-takeoff-line', 'Travel creators',      'Recommend country and regional eSIM plans alongside destination guides.'],
        ['ri-gamepad-line',        'Gaming communities',   'Share region-matched console and PC top-ups with members.'],
        ['ri-article-line',        'Publishers & blogs',   'Monetise product comparison guides with clean tracked links.'],
    ],
    'faqs' => [
        ['When are commissions confirmed?', 'Commissions confirm once the attributed purchase completes and passes the return/reversal window.'],
        ['How do payouts work?', 'Eligible balances are paid to a verified account where supported by your country.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
