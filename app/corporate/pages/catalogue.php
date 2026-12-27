<?php

declare(strict_types=1);
/**
 * Corporate Catalogue (app/corporate/pages/catalogue.php)
 * Configures the shared real-brand catalogue module with Northstar Trading departments,
 * wallets, and approval governance thresholds.
 */
$nvCatCfg = [
    'departments'         => array_column($nvCorpDepartments, 'name'),
    'wallets'             => $nvCorpWallets,
    'single_approval_usd' => (float) $nvCorpProfile['single_approval_usd'],
    'dual_approval_usd'   => (float) $nvCorpProfile['dual_approval_usd'],
    'cta_label'           => 'Submit order request',
    'api_route'           => 'catalogue.order',
];

require dirname(__DIR__, 2) . '/dashboard/partials/catalogue-module.php';
