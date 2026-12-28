<?php
/**
 * Markets, display currencies and operators for the local adapter.
 * - 'world' (core/data/geo-world.php): every ISO 3166-1 country with dialling code, currency and flag.
 * - 'currencyRegistry' (core/data/geo-currencies.php): every ISO 4217 currency with symbol and minor units.
 * - 'countries': markets where NESVRA lists services, with their default display currency.
 * - 'currencies': display currencies with an indicative reference rate against USD (set by administrators,
 *   not a live market rate; checkout always shows the exact amount charged).
 * Operator names and number prefixes are catalogue reference data used for network suggestions.
 */

$currencies = [
    'USD' => ['name' => 'US Dollar',          'symbol' => '$',    'rate' => 1,       'decimals' => 2],
    'EUR' => ['name' => 'Euro',               'symbol' => '€',    'rate' => 0.92,    'decimals' => 2],
    'GBP' => ['name' => 'British Pound',      'symbol' => '£',    'rate' => 0.79,    'decimals' => 2],
    'NGN' => ['name' => 'Nigerian Naira',     'symbol' => '₦',    'rate' => 1520,    'decimals' => 0],
    'GHS' => ['name' => 'Ghanaian Cedi',      'symbol' => 'GH₵',  'rate' => 15.4,    'decimals' => 2],
    'KES' => ['name' => 'Kenyan Shilling',    'symbol' => 'KSh ', 'rate' => 129,     'decimals' => 0],
    'ZAR' => ['name' => 'South African Rand', 'symbol' => 'R',    'rate' => 18.2,    'decimals' => 2],
    'CAD' => ['name' => 'Canadian Dollar',    'symbol' => 'CA$',  'rate' => 1.37,    'decimals' => 2],
    'AED' => ['name' => 'UAE Dirham',         'symbol' => 'AED ', 'rate' => 3.67,    'decimals' => 2],
    'INR' => ['name' => 'Indian Rupee',       'symbol' => '₹',    'rate' => 84.1,    'decimals' => 0],
    'XOF' => ['name' => 'West African CFA',   'symbol' => 'CFA ', 'rate' => 604,     'decimals' => 0],
    'BRL' => ['name' => 'Brazilian Real',     'symbol' => 'R$',   'rate' => 5.6,     'decimals' => 2],
    'JPY' => ['name' => 'Japanese Yen',       'symbol' => '¥',    'rate' => 151,     'decimals' => 0],
];

// services: which marketplace divisions the catalogue lists in this market
$countries = [
    'US' => ['name' => 'United States',  'region' => 'North America', 'currency' => 'USD', 'dial' => '+1',   'len' => 10, 'tz' => 'America/New_York', 'services' => ['airtime','data','giftcards','gaming','digital','esim','travel']],
    'CA' => ['name' => 'Canada',         'region' => 'North America', 'currency' => 'CAD', 'dial' => '+1',   'len' => 10, 'tz' => 'America/Toronto',  'services' => ['airtime','giftcards','gaming','digital','esim','travel']],
    'MX' => ['name' => 'Mexico',         'region' => 'Latin America', 'currency' => 'USD', 'dial' => '+52',  'len' => 10, 'tz' => 'America/Mexico_City', 'services' => ['airtime','data','giftcards','gaming','esim','travel']],
    'BR' => ['name' => 'Brazil',         'region' => 'Latin America', 'currency' => 'BRL', 'dial' => '+55',  'len' => 11, 'tz' => 'America/Sao_Paulo', 'services' => ['airtime','data','giftcards','gaming','esim']],
    'GB' => ['name' => 'United Kingdom', 'region' => 'Europe',        'currency' => 'GBP', 'dial' => '+44',  'len' => 10, 'tz' => 'Europe/London',   'services' => ['airtime','data','giftcards','gaming','digital','esim','travel']],
    'FR' => ['name' => 'France',         'region' => 'Europe',        'currency' => 'EUR', 'dial' => '+33',  'len' => 9,  'tz' => 'Europe/Paris',    'services' => ['airtime','giftcards','gaming','digital','esim','travel']],
    'DE' => ['name' => 'Germany',        'region' => 'Europe',        'currency' => 'EUR', 'dial' => '+49',  'len' => 11, 'tz' => 'Europe/Berlin',   'services' => ['giftcards','gaming','digital','esim','travel']],
    'ES' => ['name' => 'Spain',          'region' => 'Europe',        'currency' => 'EUR', 'dial' => '+34',  'len' => 9,  'tz' => 'Europe/Madrid',   'services' => ['airtime','giftcards','gaming','esim','travel']],
    'TR' => ['name' => 'Türkiye',        'region' => 'Europe',        'currency' => 'EUR', 'dial' => '+90',  'len' => 10, 'tz' => 'Europe/Istanbul', 'services' => ['airtime','data','esim','travel']],
    'NG' => ['name' => 'Nigeria',        'region' => 'Africa',        'currency' => 'NGN', 'dial' => '+234', 'len' => 10, 'tz' => 'Africa/Lagos',    'services' => ['airtime','data','giftcards','gaming','digital','esim','travel','bills']],
    'GH' => ['name' => 'Ghana',          'region' => 'Africa',        'currency' => 'GHS', 'dial' => '+233', 'len' => 9,  'tz' => 'Africa/Accra',    'services' => ['airtime','data','giftcards','gaming','esim','bills']],
    'KE' => ['name' => 'Kenya',          'region' => 'Africa',        'currency' => 'KES', 'dial' => '+254', 'len' => 9,  'tz' => 'Africa/Nairobi',  'services' => ['airtime','data','giftcards','esim','bills']],
    'ZA' => ['name' => 'South Africa',   'region' => 'Africa',        'currency' => 'ZAR', 'dial' => '+27',  'len' => 9,  'tz' => 'Africa/Johannesburg', 'services' => ['airtime','data','giftcards','gaming','digital','esim','bills','travel']],
    'SN' => ['name' => 'Senegal',        'region' => 'Africa',        'currency' => 'XOF', 'dial' => '+221', 'len' => 9,  'tz' => 'Africa/Dakar',    'services' => ['airtime','data','esim']],
    'CI' => ['name' => "Côte d'Ivoire",  'region' => 'Africa',        'currency' => 'XOF', 'dial' => '+225', 'len' => 10, 'tz' => 'Africa/Abidjan',  'services' => ['airtime','data','esim']],
    'EG' => ['name' => 'Egypt',          'region' => 'Middle East & North Africa', 'currency' => 'USD', 'dial' => '+20', 'len' => 10, 'tz' => 'Africa/Cairo', 'services' => ['airtime','data','esim','travel']],
    'AE' => ['name' => 'United Arab Emirates', 'region' => 'Middle East & North Africa', 'currency' => 'AED', 'dial' => '+971', 'len' => 9, 'tz' => 'Asia/Dubai', 'services' => ['airtime','data','giftcards','gaming','digital','esim','travel']],
    'SA' => ['name' => 'Saudi Arabia',   'region' => 'Middle East & North Africa', 'currency' => 'USD', 'dial' => '+966', 'len' => 9, 'tz' => 'Asia/Riyadh', 'services' => ['airtime','giftcards','gaming','esim','travel']],
    'IN' => ['name' => 'India',          'region' => 'Asia Pacific',  'currency' => 'INR', 'dial' => '+91',  'len' => 10, 'tz' => 'Asia/Kolkata',    'services' => ['airtime','data','giftcards','gaming','digital','esim']],
    'PH' => ['name' => 'Philippines',    'region' => 'Asia Pacific',  'currency' => 'USD', 'dial' => '+63',  'len' => 10, 'tz' => 'Asia/Manila',     'services' => ['airtime','data','giftcards','esim']],
    'JP' => ['name' => 'Japan',          'region' => 'Asia Pacific',  'currency' => 'JPY', 'dial' => '+81',  'len' => 10, 'tz' => 'Asia/Tokyo',      'services' => ['giftcards','gaming','esim','travel']],
    'AU' => ['name' => 'Australia',      'region' => 'Asia Pacific',  'currency' => 'USD', 'dial' => '+61',  'len' => 9,  'tz' => 'Australia/Sydney','services' => ['giftcards','gaming','digital','esim','travel']],
];

// Operator reference data and number prefixes used to suggest the network for a number.
$operators = [
    'NG' => [['NovaTel Nigeria', ['803','806','813','816','903','906'], '#FFC52E'], ['Skyline Mobile NG', ['802','808','812','902','907'], '#F45191'], ['Kora Mobile', ['805','807','815','905'], '#13C98B'], ['Bluewave NG', ['809','817','818','909'], '#20BCEB']],
    'GH' => [['NovaTel Ghana', ['24','54','55','59'], '#FFC52E'], ['Volta Mobile', ['20','50'], '#F45191'], ['Akwaaba Tel', ['26','56','27','57'], '#20BCEB']],
    'KE' => [['Savanna Mobile', ['70','71','72','79'], '#13C98B'], ['Rift Telecom', ['73','75','78'], '#F45191'], ['Pwani Tel', ['77'], '#7900D8']],
    'ZA' => [['Protea Mobile', ['82','72','76'], '#F45191'], ['Cape Connect', ['83','73','78'], '#FFC52E'], ['Karoo Cell', ['81','74'], '#20BCEB']],
    'US' => [['Liberty Wireless', ['212','310','415'], '#7900D8'], ['Prairie Mobile', ['312','512','713'], '#20BCEB']],
    'CA' => [['Maple Mobile', ['416','604','514'], '#F45191']],
    'MX' => [['Sol Movil', ['55','33','81'], '#13C98B'], ['Azteca Cel', ['56','34'], '#20BCEB']],
    'BR' => [['Rio Movel', ['21','11'], '#13C98B'], ['Amazonia Tel', ['31','41'], '#FFC52E']],
    'GB' => [['Albion Mobile', ['74','75'], '#7900D8'], ['Thames Telecom', ['77','78','79'], '#20BCEB']],
    'FR' => [['Seine Mobile', ['6'], '#F45191'], ['Riviera Tel', ['7'], '#20BCEB']],
    'ES' => [['Iberia Movil', ['6'], '#FFC52E']],
    'TR' => [['Bosphorus Cell', ['53','54'], '#F45191']],
    'SN' => [['Teranga Mobile', ['77','78'], '#13C98B'], ['Dakar Tel', ['76','70'], '#FFC52E']],
    'CI' => [['Lagune Mobile', ['07','05'], '#FFC52E'], ['Ebene Tel', ['01'], '#13C98B']],
    'EG' => [['Nile Mobile', ['10','11','12','15'], '#F45191']],
    'AE' => [['Falcon Mobile', ['50','52','56'], '#20BCEB'], ['Oasis Tel', ['54','55','58'], '#7900D8']],
    'SA' => [['Najd Mobile', ['50','53','55'], '#13C98B']],
    'IN' => [['Ganga Telecom', ['98','99','97'], '#F45191'], ['Deccan Mobile', ['70','80','90'], '#20BCEB']],
    'PH' => [['Islas Mobile', ['917','918','919'], '#13C98B'], ['Luzon Tel', ['920','921'], '#7900D8']],
];

$regions = [
    'europe'        => ['name' => 'Europe',         'countries' => 35, 'blurb' => 'One plan across France, Germany, Spain, Italy, Portugal, the Netherlands and more.'],
    'africa'        => ['name' => 'Africa',         'countries' => 18, 'blurb' => 'Stay connected across Nigeria, Ghana, Kenya, South Africa and other supported markets.'],
    'asia'          => ['name' => 'Asia',           'countries' => 14, 'blurb' => 'Coverage for business and holiday travel across major Asian destinations.'],
    'middle-east'   => ['name' => 'Middle East',    'countries' => 9,  'blurb' => 'Travel between the UAE, Saudi Arabia, Qatar, Oman and nearby countries on one plan.'],
    'latin-america' => ['name' => 'Latin America',  'countries' => 12, 'blurb' => 'Data for Mexico, Brazil, Colombia, Chile, Peru and other supported countries.'],
    'north-america' => ['name' => 'North America',  'countries' => 3,  'blurb' => 'United States, Canada and Mexico on a single data plan.'],
];

$world = require __DIR__ . '/geo-world.php';
$currencyRegistry = require __DIR__ . '/geo-currencies.php';
foreach ($countries as $cc => &$c) {
    $c += ['iso3' => $world[$cc]['iso3'] ?? '', 'continent' => $world[$cc]['continent'] ?? ''];
}
unset($c);

return compact('currencies', 'countries', 'operators', 'regions', 'world', 'currencyRegistry');
