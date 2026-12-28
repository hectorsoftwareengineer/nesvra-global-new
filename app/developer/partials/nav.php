<?php
/**
 * Single Source of Truth: Developer Workspace Sidebar Navigation
 * Guided 6-group structure with 1 job per page. Alerts live in the header bell icon.
 */
$dashNav = [
    [
        'group' => 'Start',
        'items' => [
            [
                'slug'  => 'get-started',
                'label' => 'Get started',
                'svg'   => '<path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>',
            ],
            [
                'slug'  => 'overview',
                'label' => 'Overview',
                'svg'   => '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/>',
            ],
        ],
    ],
    [
        'group' => 'Build',
        'items' => [
            [
                'slug'  => 'apps',
                'label' => 'Apps',
                'svg'   => '<rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/>',
            ],
            [
                'slug'  => 'keys',
                'label' => 'API keys',
                'svg'   => '<path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>',
            ],
            [
                'slug'  => 'webhooks',
                'label' => 'Webhooks',
                'svg'   => '<path d="M18 16.98h-5.99c-1.1 0-1.95.94-2.48 1.9A4 4 0 0 1 2 17c.01-.7.2-1.4.57-2"/><path d="m6 17 3.13-5.78c.53-.97.1-2.18-.5-3.1a4 4 0 1 1 6.89-4.06"/><path d="m12 6 3.13 5.73C15.66 12.7 16.9 13 18 13a4 4 0 0 1 0 8"/>',
            ],
            [
                'slug'  => 'console',
                'label' => 'Test console',
                'svg'   => '<polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/>',
            ],
            [
                'slug'  => 'docs',
                'label' => 'API docs',
                'svg'   => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
            ],
        ],
    ],
    [
        'group' => 'Go live',
        'items' => [
            [
                'slug'  => 'production',
                'label' => 'Production access',
                'svg'   => '<path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"/><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"/><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"/><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"/>',
            ],
        ],
    ],
    [
        'group' => 'Monitor',
        'items' => [
            [
                'slug'  => 'logs',
                'label' => 'Request logs',
                'svg'   => '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>',
            ],
            [
                'slug'  => 'usage',
                'label' => 'Usage and limits',
                'svg'   => '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
            ],
            [
                'slug'  => 'status',
                'label' => 'API status',
                'svg'   => '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>',
            ],
        ],
    ],
    [
        'group' => 'Money',
        'items' => [
            [
                'slug'  => 'wallet',
                'label' => 'Wallet',
                'svg'   => '<path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/>',
            ],
            [
                'slug'  => 'plan',
                'label' => 'Plan',
                'svg'   => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
            ],
            [
                'slug'  => 'invoices',
                'label' => 'Invoices',
                'svg'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
            ],
        ],
    ],
    [
        'group' => 'Account',
        'items' => [
            [
                'slug'  => 'team',
                'label' => 'Team',
                'svg'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            ],
            [
                'slug'  => 'security',
                'label' => 'Security',
                'svg'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
            ],
            [
                'slug'  => 'support',
                'label' => 'Support',
                'svg'   => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
            ],
        ],
    ],
];
