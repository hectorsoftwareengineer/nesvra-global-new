<?php
/**
 * Single Source of Truth: Operations & Support Sidebar Navigation
 * Focused 6-group, 13-page structure replacing 30 fragmented demo links.
 * Legacy demo slugs remain accessible as route/tab aliases in app/ops/index.php.
 * Alerts live in the header bell icon (notifications.php).
 */
$dashNav = [
    [
        'group' => 'Start',
        'items' => [
            [
                'slug'  => 'overview',
                'label' => 'Work queues',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
        ],
    ],
    [
        'group' => 'Transactions',
        'items' => [
            [
                'slug'  => 'monitor',
                'label' => 'Live monitor',
                'svg'   => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
            ],
            [
                'slug'  => 'fulfilment',
                'label' => 'Fulfilment queues',
                'svg'   => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
            ],
            [
                'slug'  => 'codes',
                'label' => 'Codes & batches',
                'svg'   => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
            ],
            [
                'slug'  => 'investigate',
                'label' => 'Investigate',
                'svg'   => '<circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
            ],
        ],
    ],
    [
        'group' => 'Finance ops',
        'items' => [
            [
                'slug'  => 'approvals',
                'label' => 'Finance approvals',
                'svg'   => '<polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
            ],
            [
                'slug'  => 'reconciliation',
                'label' => 'Reconciliation',
                'svg'   => '<line x1="12" y1="3" x2="12" y2="21"/><path d="M5 7l7-2 7 2"/><path d="M5 7l-3 7h6l-3-7z"/><path d="M19 7l-3 7h6l-3-7z"/><line x1="8" y1="21" x2="16" y2="21"/>',
            ],
        ],
    ],
    [
        'group' => 'Support',
        'items' => [
            [
                'slug'  => 'inbox',
                'label' => 'Support & Rihana',
                'svg'   => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
            ],
            [
                'slug'  => 'disputes',
                'label' => 'Disputes & SLA',
                'svg'   => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
            ],
        ],
    ],
    [
        'group' => 'Providers',
        'items' => [
            [
                'slug'  => 'providers',
                'label' => 'Health & incidents',
                'svg'   => '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
            ],
            [
                'slug'  => 'routing',
                'label' => 'Routing & logs',
                'svg'   => '<circle cx="18" cy="18" r="3"/><circle cx="6" cy="6" r="3"/><path d="M13 6h3a2 2 0 0 1 2 2v7"/><line x1="6" y1="9" x2="6" y2="21"/>',
            ],
        ],
    ],
    [
        'group' => 'Account',
        'items' => [
            [
                'slug'  => 'audit',
                'label' => 'Audit log',
                'svg'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
            ],
            [
                'slug'  => 'security',
                'label' => 'Security',
                'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            ],
        ],
    ],
];
