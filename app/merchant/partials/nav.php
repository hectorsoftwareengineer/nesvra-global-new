<?php
/**
 * Single Source of Truth: Merchant Workspace Sidebar Navigation (23 focused routes)
 * Structured per docs/MERCHANT-WORKSPACE-AUDIT-AND-PLAN.md.
 */
$dashNav = [
    [
        'group' => 'Overview',
        'items' => [
            [
                'slug'  => 'overview',
                'label' => 'Business overview',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
            [
                'slug'  => 'analytics',
                'label' => 'Analytics & reports',
                'svg'   => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            ],
            [
                'slug'  => 'notifications',
                'label' => 'Notifications',
                'badge' => '2',
                'svg'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            ],
        ],
    ],
    [
        'group' => 'Commerce & Sales',
        'items' => [
            [
                'slug'     => 'catalogue',
                'label'    => 'Products & orders',
                'svg'      => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
                'children' => [
                    ['catalogue',   'Wholesale catalogue'],
                    ['orders',      'Orders & fulfilment'],
                    ['bulk-orders', 'Bulk orders'],
                    ['inventory',   'Code vault (inventory)'],
                    ['pricing',     'Pricing & margins'],
                ],
            ],
            [
                'slug'     => 'customers',
                'label'    => 'Sales & billing',
                'svg'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/>',
                'children' => [
                    ['customers',     'Customer list'],
                    ['invoices',      'Invoices & billing'],
                    ['payment-links', 'Payment links'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Finance & API',
        'items' => [
            [
                'slug'     => 'balances',
                'label'    => 'Finance & money',
                'svg'      => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
                'children' => [
                    ['balances',     'Business wallet'],
                    ['payouts',      'Payouts & approvals'],
                    ['settlements',  'Settlements & statements'],
                    ['transactions', 'Transactions & ledger'],
                ],
            ],
            [
                'slug'     => 'developers',
                'label'    => 'Developers',
                'svg'      => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
                'children' => [
                    ['developers', 'API & keys'],
                    ['webhooks',   'Webhooks & events'],
                    ['api-logs',   'API logs & usage'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Account',
        'items' => [
            [
                'slug'     => 'business',
                'label'    => 'Business & team',
                'svg'      => '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9h.01"/><path d="M9 13h.01"/><path d="M9 17h.01"/>',
                'children' => [
                    ['business', 'Business & KYB'],
                    ['team',     'Team & permissions'],
                    ['security', 'Security'],
                    ['settings', 'Settings & terms'],
                ],
            ],
            [
                'slug'  => 'support',
                'label' => 'Support',
                'svg'   => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
            ],
        ],
    ],
];
