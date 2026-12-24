<?php

declare(strict_types=1);

$biz = [
    'breadcrumb' => 'Corporate solutions',
    'eyebrow'    => 'For organisations',
    'title'      => 'Reward people and control spending in one place',
    'lead'       => 'Gift cards, airtime and data for staff, customers and partners, with department budgets, approvals and monthly invoices.',
    'image'      => '../assets/img/media/cta-wide.webp',
    'cta'        => ['Open a corporate account', 'business-contact.php?topic=corporate'],
    'secondary'  => ['Try bulk CSV tool', 'bulk-airtime.php'],
    'benefits_title' => 'Controls built for finance & HR',
    'benefits' => [
        ['ri-organization-chart',  'Departments & budgets', 'Set monthly limits by department and cost centre with full visibility.'],
        ['ri-checkbox-multiple-line', 'Approval thresholds','Require one or two approvers automatically above amounts you choose.'],
        ['ri-gift-2-line',         'Rewards & campaigns',   'Send gift cards, airtime and data on birthdays, anniversaries or targets.'],
        ['ri-truck-line',          'Delivery tracking',     'Monitor every recipient and fix failed email deliveries immediately.'],
    ],
    'steps' => [
        ['Set up organisation', 'Create departments, cost centres, budgets and approver thresholds.'],
        ['Verify account',      'Complete organisation verification to unlock bulk invoicing.'],
        ['Upload recipients',   'Add team members manually or upload a validated CSV batch.'],
        ['Approve & deliver',   'Approvers sign off and digital codes arrive by email in minutes.'],
    ],
    'cases' => [
        ['ri-award-line',              'Employee recognition', 'Monthly awards sent automatically to top performers across countries.'],
        ['ri-customer-service-2-line', 'Customer goodwill',    'Instant gift card compensation after a support resolution.'],
        ['ri-smartphone-line',         'Field connectivity',   'Automated monthly data bundles for remote and on-site staff.'],
    ],
    'faqs' => [
        ['Can we require two approvers?', 'Yes. Configure thresholds above which a second approver must sign off before funds are released.'],
        ['Do we receive monthly invoices?', 'Yes. Export spend reports by department, campaign or recipient along with monthly statements.'],
    ],
];

require __DIR__ . '/partials/business-page.php';
