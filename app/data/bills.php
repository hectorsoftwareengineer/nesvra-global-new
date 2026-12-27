<?php

declare(strict_types=1);

/**
 * Master Data Foundation - Part 2: Bills & Utilities Registry (app/data/bills.php)
 *
 * Canonical single source of truth for bill categories, supported bill countries,
 * all 18 real utility/TV/internet/water providers enhanced with canonical brand_id,
 * fee_usd, and verify_required, plus saved billers and payment history seeds.
 *
 * Note: Zero em-dashes (U+2014) allowed.
 */

if (!function_exists('nv_data_bill_categories')) {
    /**
     * @return array<string, string>
     */
    function nv_data_bill_categories(): array
    {
        return [
            'electricity' => 'Electricity',
            'cable-tv'    => 'Cable TV',
            'internet'    => 'Internet',
            'water'       => 'Water',
        ];
    }
}

if (!function_exists('nv_data_bill_countries')) {
    /**
     * @return array<string, array{
     *   code: string,
     *   name: string,
     *   flag_file: string,
     *   currency: string,
     *   symbol: string,
     *   rate: float|int
     * }>
     */
    function nv_data_bill_countries(): array
    {
        return [
            'NG' => [
                'code'      => 'NG',
                'name'      => 'Nigeria',
                'flag_file' => 'ng.svg',
                'currency'  => 'NGN',
                'symbol'    => '₦',
                'rate'      => 1520,
            ],
            'GH' => [
                'code'      => 'GH',
                'name'      => 'Ghana',
                'flag_file' => 'gh.svg',
                'currency'  => 'GHS',
                'symbol'    => 'GH₵',
                'rate'      => 15.4,
            ],
            'KE' => [
                'code'      => 'KE',
                'name'      => 'Kenya',
                'flag_file' => 'ke.svg',
                'currency'  => 'KES',
                'symbol'    => 'KSh ',
                'rate'      => 129,
            ],
            'ZA' => [
                'code'      => 'ZA',
                'name'      => 'South Africa',
                'flag_file' => 'za.svg',
                'currency'  => 'ZAR',
                'symbol'    => 'R',
                'rate'      => 18.2,
            ],
            'GB' => [
                'code'      => 'GB',
                'name'      => 'United Kingdom',
                'flag_file' => 'gb.svg',
                'currency'  => 'GBP',
                'symbol'    => '£',
                'rate'      => 0.79,
            ],
            'US' => [
                'code'      => 'US',
                'name'      => 'United States',
                'flag_file' => 'us.svg',
                'currency'  => 'USD',
                'symbol'    => '$',
                'rate'      => 1,
            ],
        ];
    }
}

if (!function_exists('nv_data_bill_providers')) {
    /**
     * @return list<array{
     *   slug: string,
     *   brand_id: string,
     *   name: string,
     *   cat: string,
     *   cc: string,
     *   idLabel: string,
     *   color: string,
     *   mono: string,
     *   fee_usd: float,
     *   verify_required: bool,
     *   packages: list<array{0: string, 1: float}>|null
     * }>
     */
    function nv_data_bill_providers(): array
    {
        return [
            // Nigeria
            ['slug' => 'ekedc',      'brand_id' => 'ekedc',      'name' => 'EKEDC Prepaid (Eko Electric)',   'cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#F59E0B', 'mono' => 'EK', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'ikedc',      'brand_id' => 'ikedc',      'name' => 'IKEDC Prepaid (Ikeja Electric)', 'cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#EA580C', 'mono' => 'IK', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'aedc',       'brand_id' => 'aedc',       'name' => 'AEDC Prepaid (Abuja Electric)',  'cat' => 'electricity', 'cc' => 'NG', 'idLabel' => 'Meter number',     'color' => '#16A34A', 'mono' => 'AE', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'dstv-ng',    'brand_id' => 'dstv',       'name' => 'DStv Nigeria',                   'cat' => 'cable-tv',    'cc' => 'NG', 'idLabel' => 'Smartcard / IUC',  'color' => '#0284C7', 'mono' => 'DS', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['DStv Compact', 12.00], ['DStv Compact Plus', 19.50], ['DStv Premium', 29.00]]],
            ['slug' => 'gotv-ng',    'brand_id' => 'gotv',       'name' => 'GOtv Nigeria',                   'cat' => 'cable-tv',    'cc' => 'NG', 'idLabel' => 'IUC number',       'color' => '#16A34A', 'mono' => 'GO', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['GOtv Jinja', 3.50], ['GOtv Jolli', 5.00], ['GOtv Max', 7.50]]],
            ['slug' => 'spectranet', 'brand_id' => 'spectranet', 'name' => 'Spectranet 4G LTE',              'cat' => 'internet',    'cc' => 'NG', 'idLabel' => 'User ID',          'color' => '#7C3AED', 'mono' => 'SP', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['30 GB Monthly', 14.00], ['100 GB Unlimited', 28.00]]],
            ['slug' => 'lwc-ng',     'brand_id' => 'lwc',        'name' => 'Lagos Water Corporation',        'cat' => 'water',       'cc' => 'NG', 'idLabel' => 'Customer ID',      'color' => '#0EA5E9', 'mono' => 'LW', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            // Ghana
            ['slug' => 'ecg-gh',     'brand_id' => 'ecg',        'name' => 'ECG PowerApp (Ghana)',           'cat' => 'electricity', 'cc' => 'GH', 'idLabel' => 'Meter number',     'color' => '#2563EB', 'mono' => 'EC', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'dstv-gh',    'brand_id' => 'dstv',       'name' => 'DStv Ghana',                     'cat' => 'cable-tv',    'cc' => 'GH', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['DStv Compact', 14.00], ['DStv Premium', 32.00]]],
            ['slug' => 'gwcl-gh',    'brand_id' => 'gwcl',       'name' => 'Ghana Water Company (GWCL)',     'cat' => 'water',       'cc' => 'GH', 'idLabel' => 'Account number',   'color' => '#0EA5E9', 'mono' => 'GW', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            // Kenya
            ['slug' => 'kplc-ke',    'brand_id' => 'kplc',       'name' => 'Kenya Power (KPLC Prepaid)',     'cat' => 'electricity', 'cc' => 'KE', 'idLabel' => 'Meter number',     'color' => '#1D4ED8', 'mono' => 'KP', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'zuku-ke',    'brand_id' => 'zuku',       'name' => 'Zuku Fiber Kenya',               'cat' => 'internet',    'cc' => 'KE', 'idLabel' => 'Account number',   'color' => '#DB2777', 'mono' => 'ZK', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['20 Mbps Home', 24.00], ['60 Mbps Fiber', 39.00]]],
            ['slug' => 'dstv-ke',    'brand_id' => 'dstv',       'name' => 'DStv Kenya',                     'cat' => 'cable-tv',    'cc' => 'KE', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['DStv Compact', 15.00], ['DStv Premium', 34.00]]],
            // South Africa
            ['slug' => 'eskom-za',   'brand_id' => 'eskom',      'name' => 'Eskom Prepaid',                  'cat' => 'electricity', 'cc' => 'ZA', 'idLabel' => 'Meter number',     'color' => '#15803D', 'mono' => 'ES', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'dstv-za',    'brand_id' => 'dstv',       'name' => 'DStv South Africa',              'cat' => 'cable-tv',    'cc' => 'ZA', 'idLabel' => 'Smartcard number', 'color' => '#0284C7', 'mono' => 'DS', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['DStv Compact', 24.00], ['DStv Premium', 49.00]]],
            // UK & US
            ['slug' => 'bgas-gb',    'brand_id' => 'bgas',       'name' => 'British Gas Top-up',             'cat' => 'electricity', 'cc' => 'GB', 'idLabel' => 'Account / MPRN',   'color' => '#0284C7', 'mono' => 'BG', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
            ['slug' => 'sky-gb',     'brand_id' => 'sky',        'name' => 'Sky TV & Broadband UK',          'cat' => 'cable-tv',    'cc' => 'GB', 'idLabel' => 'Account number',   'color' => '#2563EB', 'mono' => 'SK', 'fee_usd' => 0.00, 'verify_required' => true, 'packages' => [['Sky Stream', 34.00], ['Sky Ultrafast', 48.00]]],
            ['slug' => 'coned-us',   'brand_id' => 'coned',      'name' => 'Con Edison New York',            'cat' => 'electricity', 'cc' => 'US', 'idLabel' => 'Account number',   'color' => '#0369A1', 'mono' => 'CE', 'fee_usd' => 0.50, 'verify_required' => true, 'packages' => null],
        ];
    }
}

if (!function_exists('nv_data_saved_billers_seed')) {
    /**
     * @return list<array{
     *   id: string,
     *   label: string,
     *   cc: string,
     *   cat: string,
     *   provider: string,
     *   providerName: string,
     *   account: string,
     *   customer: string
     * }>
     */
    function nv_data_saved_billers_seed(): array
    {
        return [
            ['id' => 'BLR-101', 'label' => 'Lekki Home Meter',   'cc' => 'NG', 'cat' => 'electricity', 'provider' => 'ekedc',   'providerName' => 'EKEDC Prepaid (Eko Electric)', 'account' => '45091827361', 'customer' => 'Ada Okafor'],
            ['id' => 'BLR-102', 'label' => 'Living Room DStv',   'cc' => 'NG', 'cat' => 'cable-tv',    'provider' => 'dstv-ng', 'providerName' => 'DStv Nigeria',                 'account' => '7029418821',  'customer' => 'Ada Okafor'],
            ['id' => 'BLR-103', 'label' => 'Accra Office Power', 'cc' => 'GH', 'cat' => 'electricity', 'provider' => 'ecg-gh',  'providerName' => 'ECG PowerApp (Ghana)',         'account' => '2901847712',  'customer' => 'Kofi Mensah'],
            ['id' => 'BLR-104', 'label' => 'Westlands Fiber',    'cc' => 'KE', 'cat' => 'internet',    'provider' => 'zuku-ke', 'providerName' => 'Zuku Fiber Kenya',             'account' => '88412093',    'customer' => 'Amina Njoroge'],
        ];
    }
}

if (!function_exists('nv_data_bill_history_seed')) {
    /**
     * @return list<array{
     *   id: string,
     *   ref: string,
     *   date: string,
     *   cc: string,
     *   cat: string,
     *   providerName: string,
     *   account: string,
     *   detail: string,
     *   token: string,
     *   usd: float,
     *   fee: float,
     *   status: string
     * }>
     */
    function nv_data_bill_history_seed(): array
    {
        return [
            ['id' => 'BIL-7041', 'ref' => 'TXN-990812', 'date' => 'Nov 22, 2026', 'cc' => 'NG', 'cat' => 'electricity', 'providerName' => 'EKEDC Prepaid (Eko Electric)', 'account' => '45091827361', 'detail' => 'Prepaid Power Top-up', 'token' => '4819-2041-9932-1104-8821', 'usd' => 25.00, 'fee' => 0.50, 'status' => 'Completed'],
            ['id' => 'BIL-7028', 'ref' => 'TXN-988901', 'date' => 'Nov 16, 2026', 'cc' => 'NG', 'cat' => 'cable-tv',    'providerName' => 'DStv Nigeria',                 'account' => '7029418821',  'detail' => 'DStv Compact Plus',    'token' => '',                         'usd' => 19.50, 'fee' => 0.00, 'status' => 'Completed'],
            ['id' => 'BIL-7004', 'ref' => 'TXN-986410', 'date' => 'Nov 05, 2026', 'cc' => 'KE', 'cat' => 'internet',    'providerName' => 'Zuku Fiber Kenya',             'account' => '88412093',    'detail' => '20 Mbps Home',         'token' => '',                         'usd' => 24.00, 'fee' => 0.00, 'status' => 'Completed'],
            ['id' => 'BIL-6982', 'ref' => 'TXN-983901', 'date' => 'Oct 27, 2026', 'cc' => 'GH', 'cat' => 'electricity', 'providerName' => 'ECG PowerApp (Ghana)',         'account' => '2901847712',  'detail' => 'Prepaid Power Top-up', 'token' => '7721-9048-3310-5582-1940', 'usd' => 18.00, 'fee' => 0.50, 'status' => 'Completed'],
        ];
    }
}
