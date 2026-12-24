<?php
/**
 * Single Source of Truth: Customer Dashboard Sidebar Navigation
 * Dedicated inline SVG icons for every top-level item + collapsible dropdowns
 * covering all 69 customer pages from core/data/workspaces.php cleanly.
 */
$dashNav = [
    [
        'group' => 'Main',
        'items' => [
            [
                'slug'  => 'overview',
                'label' => 'Overview',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
            [
                'slug'  => 'marketplace',
                'label' => 'Marketplace',
                'svg'   => '<path d="M3 9l1.5-5h15L21 9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7"/>',
            ],
            [
                'slug'  => 'notifications',
                'label' => 'Notifications',
                'badge' => '3',
                'svg'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            ],
        ],
    ],
    [
        'group' => 'Activity & Money',
        'items' => [
            [
                'slug'     => 'orders',
                'label'    => 'Orders & codes',
                'svg'      => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/>',
                'children' => [
                    ['orders',   'All orders'],
                    ['codes',    'Digital delivery & codes'],
                    ['receipts', 'Receipts & invoices'],
                    ['reorder',  'Reorder'],
                ],
            ],
            [
                'slug'     => 'wallet',
                'label'    => 'Wallet & money',
                'svg'      => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
                'children' => [
                    ['wallet',        'Wallet overview'],
                    ['deposits',      'Add money & deposits'],
                    ['send',          'Send & beneficiaries'],
                    ['withdraw',      'Withdraw & requests'],
                    ['exchange',      'Currency exchange'],
                    ['cards',         'Virtual cards'],
                    ['activity',      'Activity & statements'],
                    ['limits',        'Spending limits'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Services & Shop',
        'items' => [
            [
                'slug'     => 'services',
                'label'    => 'Connectivity',
                'svg'      => '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>',
                'children' => [
                    ['esims',              'My eSIMs'],
                    ['airtime',            'Buy airtime'],
                    ['mobile-data',        'Buy mobile data'],
                    ['saved-numbers',      'Saved phone numbers'],
                    ['bulk-recharge',      'Bulk recharge'],
                    ['scheduled-recharge', 'Scheduled recharge'],
                ],
            ],
            [
                'slug'     => 'digital',
                'label'    => 'Gift cards & digital',
                'svg'      => '<polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/>',
                'children' => [
                    ['giftcards',       'Gift card purchases'],
                    ['gift-recipients', 'Gift recipients'],
                    ['gaming',          'Gaming purchases'],
                    ['software',        'Software & licences'],
                    ['redemption-help', 'Redemption help'],
                ],
            ],
            [
                'slug'     => 'travel-bills',
                'label'    => 'Travel & bills',
                'svg'      => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="2" y1="13" x2="22" y2="13"/>',
                'children' => [
                    ['flights',       'Flight search'],
                    ['hotels',        'Hotel search'],
                    ['bookings',      'My bookings'],
                    ['passengers',    'Passenger profiles'],
                    ['pay-bill',      'Pay a bill'],
                    ['bill-history',  'Bill payment history'],
                    ['saved-billers', 'Saved billers'],
                ],
            ],
            [
                'slug'     => 'shop',
                'label'    => 'Shop & rewards',
                'svg'      => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>',
                'children' => [
                    ['cart',        'Cart & saved for later'],
                    ['wishlist',    'Wishlist & saved'],
                    ['compare',     'Compare eSIMs'],
                    ['offers',      'Coupons & offers'],
                    ['rewards',     'My rewards'],
                    ['referrals',   'My referrals'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Account',
        'items' => [
            [
                'slug'     => 'support',
                'label'    => 'Support',
                'svg'      => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
                'children' => [
                    ['tickets',     'My support tickets'],
                    ['new-ticket',  'Create support ticket'],
                    ['help-centre', 'Help Centre'],
                    ['feedback',    'Feedback & complaints'],
                ],
            ],
            [
                'slug'     => 'settings',
                'label'    => 'Account & security',
                'svg'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                'children' => [
                    ['account',  'Account'],
                    ['security', 'Security'],
                ],
            ],
        ],
    ],
];
