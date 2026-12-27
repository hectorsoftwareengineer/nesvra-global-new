<?php

declare(strict_types=1);
/**
 * Shared Bills & Utilities Data Adapter (app/dashboard/partials/bills-data.php)
 * Delegates directly to app/data/platform-api.php (country-keyed providers).
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

$nvBillCategories = nv_data_bill_categories();

$nvBillCountries = [];
foreach (nv_data_bill_countries() as $cc => $meta) {
    $nvBillCountries[$cc] = [
        'name' => (string) $meta['name'],
        'flag' => '../../assets/img/flags/' . (string) ($meta['flag_file'] ?? (strtolower((string) $cc) . '.svg')),
    ];
}

$nvBillProviders    = nv_platform_bills(null, '../');
$nvSavedBillersSeed = nv_data_saved_billers_seed();
$nvBillHistorySeed  = nv_data_bill_history_seed();
