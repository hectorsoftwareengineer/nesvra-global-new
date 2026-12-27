<?php
/**
 * Single Source of Truth: Corporate Workspace Sidebar Navigation (14 focused routes across 5 groups)
 * Structured per docs/CORPORATE-WORKSPACE-AUDIT-AND-PLAN.md.
 */
$dashNav = [
    [
        'group' => 'Home',
        'items' => [
            ['slug' => 'overview',      'label' => 'Organisation overview',  'svg' => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>'],
            ['slug' => 'analytics',     'label' => 'Spend reports & exports','svg' => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>'],
            ['slug' => 'notifications', 'label' => 'Notifications',          'badge' => '3', 'svg' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>'],
        ],
    ],
    [
        'group' => 'Approvals & Budgets',
        'items' => [
            [
                'slug' => 'approvals', 'label' => 'Approvals & budgets',
                'svg'  => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
                'children' => [
                    ['approvals', 'Approvals & requests'],
                    ['budgets',   'Departments & budgets'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Purchasing & Rewards',
        'items' => [
            [
                'slug' => 'catalogue', 'label' => 'Buying & rewards',
                'svg'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
                'children' => [
                    ['catalogue', 'Corporate catalogue'],
                    ['bulk',      'Bulk orders'],
                    ['campaigns', 'Rewards & campaigns'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Finance',
        'items' => [
            [
                'slug' => 'wallet', 'label' => 'Corporate finance',
                'svg'  => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
                'children' => [
                    ['wallet',   'Corporate wallet'],
                    ['invoices', 'Invoices & refunds'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Organisation',
        'items' => [
            [
                'slug' => 'organisation', 'label' => 'Organisation & team',
                'svg'  => '<path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/>',
                'children' => [
                    ['organisation', 'Organisation & policy'],
                    ['employees',    'Employees'],
                    ['staff',        'Dashboard access'],
                    ['security',     'Security'],
                    ['support',      'Corporate support'],
                ],
            ],
        ],
    ],
];
