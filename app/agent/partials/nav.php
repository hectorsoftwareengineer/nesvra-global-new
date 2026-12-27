<?php
/**
 * Single Source of Truth: Agent Workspace Sidebar Navigation (16 focused routes across 5 groups)
 * Structured per docs/AGENT-WORKSPACE-AUDIT-AND-PLAN.md.
 */
$dashNav = [
    [
        'group' => 'Home',
        'items' => [
            [
                'slug'  => 'overview',
                'label' => 'Agent overview',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
            [
                'slug'  => 'analytics',
                'label' => 'Reports & exports',
                'svg'   => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            ],
            [
                'slug'  => 'notifications',
                'label' => 'Alerts & tasks',
                'badge' => '3',
                'svg'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            ],
        ],
    ],
    [
        'group' => 'Point of Sale',
        'items' => [
            [
                'slug'     => 'sell',
                'label'    => 'Sell & catalogue',
                'svg'      => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
                'children' => [
                    ['sell',      'Quick sell (POS)'],
                    ['catalogue', 'Catalogue & margins'],
                    ['bulk',      'Bulk & scheduled'],
                    ['sales',     'Sales history'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Network',
        'items' => [
            [
                'slug'     => 'customers',
                'label'    => 'Customers & network',
                'svg'      => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
                'children' => [
                    ['customers',  'Customers & recipients'],
                    ['referrals',  'Referral links'],
                    ['sub-agents', 'Sub-agents'],
                    ['branches',   'Branches & staff'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Float & Earnings',
        'items' => [
            [
                'slug'     => 'float',
                'label'    => 'Float & payouts',
                'svg'      => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
                'children' => [
                    ['float',       'Float wallet'],
                    ['commissions', 'Commissions'],
                    ['payouts',     'Payouts'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Account',
        'items' => [
            [
                'slug'     => 'profile',
                'label'    => 'Agent account',
                'svg'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                'children' => [
                    ['profile',  'Profile & settings'],
                    ['security', 'Security'],
                    ['support',  'Support & help'],
                ],
            ],
        ],
    ],
];
