<?php
/**
 * Single Source of Truth: Developer Workspace Sidebar Navigation
 * Consolidates all 16 demo Developer routes plus Alerts & Security into 12 clean routes across 4 groups.
 */
$dashNav = [
    [
        'group' => 'Overview',
        'items' => [
            [
                'slug'  => 'overview',
                'label' => 'Developer overview',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
            [
                'slug'  => 'checklist',
                'label' => 'Integration checklist',
                'svg'   => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
            ],
            [
                'slug'  => 'notifications',
                'label' => 'Alerts & events',
                'badge' => '',
                'svg'   => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            ],
        ],
    ],
    [
        'group' => 'Build',
        'items' => [
            [
                'slug'     => 'apps',
                'label'    => 'Build & API',
                'svg'      => '<polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>',
                'children' => [
                    ['apps',     'Apps & credentials'],
                    ['webhooks', 'Webhooks & deliveries'],
                    ['console',  'API sandbox console'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Monitor',
        'items' => [
            [
                'slug'     => 'logs',
                'label'    => 'Monitor & docs',
                'svg'      => '<polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>',
                'children' => [
                    ['logs', 'Logs, usage & status'],
                    ['docs', 'API reference & docs'],
                ],
            ],
        ],
    ],
    [
        'group' => 'Organisation',
        'items' => [
            [
                'slug'     => 'team',
                'label'    => 'Org & account',
                'svg'      => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                'children' => [
                    ['team',     'Team & audit'],
                    ['billing',  'Billing & usage'],
                    ['security', 'Security'],
                    ['support',  'Support & help'],
                ],
            ],
        ],
    ],
];
