<?php

declare(strict_types=1);
/**
 * Shared Bills & Utilities Data Model (app/dashboard/partials/bills-data.php)
 * Real providers per country, used by pay-bill.php, bill-history.php, and saved-billers.php.
 * Syncs saved billers (nv_saved_billers_v1) and bill payment history (nv_bill_history_v1).
 */

$nvBillCategories = [
    'electricity' => 'Electricity',
    'cable-tv'    => 'Cable TV',
    'internet'    => 'Internet',
    'water'       => 'Water',
];

$nvBillCountries = [
    'NG' => ['name' => 'Nigeria',        'flag' => '../../assets/img/flags/ng.svg'],
    'GH' => ['name' => 'Ghana',          'flag' => '../../assets/img/flags/gh.svg'],
    'KE' => ['name' => 'Kenya',          'flag' => '../../assets/img/flags/ke.svg'],
    'ZA' => ['name' => 'South Africa',   'flag' => '../../assets/img/flags/za.svg'],
    'GB' => ['name' => 'United Kingdom', 'flag' => '../../assets/img/flags/gb.svg'],
    'US' => ['name' => 'United States',  'flag' => '../../assets/img/flags/us.svg'],
];

$nvBillProviders = [
    // Nigeria
    ['slug' => 'ekedc',     'name' => 'EKEDC Prepaid (Eko Electric)',  'cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#F59E0B', 'mono' => 'EK', 'packages' => null],
    ['slug' => 'ikedc',     'name' => 'IKEDC Prepaid (Ikeja Electric)','cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#EA580C', 'mono' => 'IK', 'packages' => null],
    ['slug' => 'aedc',      'name' => 'AEDC Prepaid (Abuja Electric)', 'cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#16A34A', 'mono' => 'AE', 'packages' => null],
    ['slug' => 'dstv-ng',   'name' => 'DStv Nigeria',                  'cat' => 'cable-tv',    'cc' => 'NG', 'idLabel' => 'Smartcard / IUC',  'color' => '#0284C7', 'mono' => 'DS', 'packages' => [['DStv Compact', 12.00], ['DStv Compact Plus', 19.50], ['DStv Premium', 29.00]]],
    ['slug' => 'gotv-ng',   'name' => 'GOtv Nigeria',                  'cat' => 'cable-tv',    'cc' => 'NG', 'idLabel' => 'IUC number',       'color' => '#16A34A', 'mono' => 'GO', 'packages' => [['GOtv Jinja', 3.50], ['GOtv Jolli', 5.00], ['GOtv Max', 7.50]]],
    ['slug' => 'spectranet','name' => 'Spectranet 4G LTE',             'cat' => 'internet',    'cc' => 'NG', 'idLabel' => 'User ID',          'color' => '#7C3AED', 'mono' => 'SP', 'packages' => [['30 GB Monthly', 14.00], ['100 GB Unlimited', 28.00]]],
    ['slug' => 'lwc-ng',    'name' => 'Lagos Water Corporation',       'cat' => 'water',       'cc' => 'NG', 'idLabel' => 'Customer ID',      'color' => '#0EA5E9', 'mono' => 'LW', 'packages' => null],
    // Ghana
    ['slug' => 'ecg-gh',    'name' => 'ECG PowerApp (Ghana)',          'cat' => 'electricity', 'cc' => 'GH', 'idLabel' => 'Meter number',     'color' => '#2563EB', 'mono' => 'EC', 'packages' => null],
    ['slug' => 'dstv-gh',   'name' => 'DStv Ghana',                    'cat' => 'cable-tv',    'cc' => 'GH', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'packages' => [['DStv Compact', 14.00], ['DStv Premium', 32.00]]],
    ['slug' => 'gwcl-gh',   'name' => 'Ghana Water Company (GWCL)',    'cat' => 'water',       'cc' => 'GH', 'idLabel' => 'Account number',   'color' => '#0EA5E9', 'mono' => 'GW', 'packages' => null],
    // Kenya
    ['slug' => 'kplc-ke',   'name' => 'Kenya Power (KPLC Prepaid)',    'cat' => 'electricity', 'cc' => 'KE', 'idLabel' => 'Meter number',     'color' => '#1D4ED8', 'mono' => 'KP', 'packages' => null],
    ['slug' => 'zuku-ke',   'name' => 'Zuku Fiber Kenya',              'cat' => 'internet',    'cc' => 'KE', 'idLabel' => 'Account number',   'color' => '#DB2777', 'mono' => 'ZK', 'packages' => [['20 Mbps Home', 24.00], ['60 Mbps Fiber', 39.00]]],
    ['slug' => 'dstv-ke',   'name' => 'DStv Kenya',                    'cat' => 'cable-tv',    'cc' => 'KE', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'packages' => [['DStv Compact', 15.00], ['DStv Premium', 34.00]]],
    // South Africa
    ['slug' => 'eskom-za',  'name' => 'Eskom Prepaid',                 'cat' => 'electricity', 'cc' => 'ZA', 'idLabel' => 'Meter number',     'color' => '#15803D', 'mono' => 'ES', 'packages' => null],
    ['slug' => 'dstv-za',   'name' => 'DStv South Africa',             'cat' => 'cable-tv',    'cc' => 'ZA', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'packages' => [['DStv Compact', 24.00], ['DStv Premium', 49.00]]],
    // UK & US
    ['slug' => 'bgas-gb',   'name' => 'British Gas Top-up',            'cat' => 'electricity', 'cc' => 'GB', 'idLabel' => 'Account / MPRN',   'color' => '#0284C7', 'mono' => 'BG', 'packages' => null],
    ['slug' => 'sky-gb',    'name' => 'Sky TV & Broadband UK',         'cat' => 'cable-tv',    'cc' => 'GB', 'idLabel' => 'Account number',   'color' => '#2563EB', 'mono' => 'SK', 'packages' => [['Sky Stream', 34.00], ['Sky Ultrafast', 48.00]]],
    ['slug' => 'coned-us',  'name' => 'Con Edison New York',           'cat' => 'electricity', 'cc' => 'US', 'idLabel' => 'Account number',   'color' => '#0369A1', 'mono' => 'CE', 'packages' => null],
];

$nvSavedBillersSeed = [
    ['id' => 'BLR-101', 'label' => 'Lekki Home Meter',   'cc' => 'NG', 'cat' => 'electricity', 'provider' => 'ekedc',   'providerName' => 'EKEDC Prepaid (Eko Electric)', 'account' => '45091827361', 'customer' => 'Ada Okafor'],
    ['id' => 'BLR-102', 'label' => 'Living Room DStv',   'cc' => 'NG', 'cat' => 'cable-tv',    'provider' => 'dstv-ng', 'providerName' => 'DStv Nigeria',                 'account' => '7029418821',  'customer' => 'Ada Okafor'],
    ['id' => 'BLR-103', 'label' => 'Accra Office Power', 'cc' => 'GH', 'cat' => 'electricity', 'provider' => 'ecg-gh',  'providerName' => 'ECG PowerApp (Ghana)',         'account' => '2901847712',  'customer' => 'Kofi Mensah'],
    ['id' => 'BLR-104', 'label' => 'Westlands Fiber',    'cc' => 'KE', 'cat' => 'internet',    'provider' => 'zuku-ke', 'providerName' => 'Zuku Fiber Kenya',             'account' => '88412093',    'customer' => 'Amina Njoroge'],
];

$nvBillHistorySeed = [
    ['id' => 'BIL-7041', 'ref' => 'TXN-990812', 'date' => 'Nov 22, 2026', 'cc' => 'NG', 'cat' => 'electricity', 'providerName' => 'EKEDC Prepaid (Eko Electric)', 'account' => '45091827361', 'detail' => 'Prepaid Power Top-up', 'token' => '4819-2041-9932-1104-8821', 'usd' => 25.00, 'fee' => 0.50, 'status' => 'Completed'],
    ['id' => 'BIL-7028', 'ref' => 'TXN-988901', 'date' => 'Nov 16, 2026', 'cc' => 'NG', 'cat' => 'cable-tv',    'providerName' => 'DStv Nigeria',                 'account' => '7029418821',  'detail' => 'DStv Compact Plus',    'token' => '',                         'usd' => 19.50, 'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'BIL-7004', 'ref' => 'TXN-986410', 'date' => 'Nov 05, 2026', 'cc' => 'KE', 'cat' => 'internet',    'providerName' => 'Zuku Fiber Kenya',             'account' => '88412093',    'detail' => '20 Mbps Home',         'token' => '',                         'usd' => 24.00, 'fee' => 0.00, 'status' => 'Completed'],
    ['id' => 'BIL-6982', 'ref' => 'TXN-983901', 'date' => 'Oct 27, 2026', 'cc' => 'GH', 'cat' => 'electricity', 'providerName' => 'ECG PowerApp (Ghana)',         'account' => '2901847712',  'detail' => 'Prepaid Power Top-up', 'token' => '7721-9048-3310-5582-1940', 'usd' => 18.00, 'fee' => 0.50, 'status' => 'Completed'],
];
