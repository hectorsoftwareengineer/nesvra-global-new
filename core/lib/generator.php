<?php
/**
 * Deterministic dataset generator used by the local adapter for workspace records.
 * Names and references are generated. The same dataset name always produces the same rows,
 * so related pages show consistent information between visits.
 */

function gen_pools(): array
{
    static $p = null;
    if ($p) return $p;
    return $p = [
        'first' => ['Ada', 'Kofi', 'Amina', 'Lucas', 'Mei', 'Tunde', 'Sofia', 'Omar', 'Grace', 'Ravi', 'Chloe', 'Yusuf', 'Zara', 'Daniel', 'Fatou', 'Hiro', 'Nadia', 'Samuel', 'Leila', 'Mateo', 'Ifeoma', 'Kwame', 'Aisha', 'Pierre', 'Wanjiru', 'Thabo', 'Elena', 'Musa', 'Priya', 'Jonas'],
        'last' => ['Okafor', 'Mensah', 'Diallo', 'Martin', 'Chen', 'Adeyemi', 'Rossi', 'Haddad', 'Mwangi', 'Patel', 'Dubois', 'Bello', 'Khan', 'Silva', 'Ndiaye', 'Tanaka', 'Moreau', 'Kariuki', 'Nkosi', 'Garcia', 'Eze', 'Owusu', 'Ibrahim', 'Laurent', 'Otieno', 'Dlamini', 'Novak', 'Abubakar', 'Sharma', 'Becker'],
        'company' => ['Brightpath Retail', 'Lumen Telecom Kiosk', 'Harbor Gifts Ltd', 'Kite Digital', 'Sunrise Mobile Hub', 'Northstar Trading', 'Pine & Co Stores', 'Atlas Rewards', 'Vela Payments Kiosk', 'Coral Media', 'Bluefin Electronics', 'Orchid Travel Desk', 'Summit Supplies', 'Granite Logistics', 'Nimbus Labs', 'Maple Corner Shop', 'Zenith Learning', 'Delta Gaming Lounge', 'Echo Cafe Group', 'Prism Software'],
        'city' => ['Lagos', 'Accra', 'Nairobi', 'Johannesburg', 'London', 'Paris', 'Dubai', 'New York', 'Toronto', 'Mumbai', 'Dakar', 'Abidjan', 'Cairo', 'Istanbul', 'Madrid'],
        'cc' => ['NG', 'GH', 'KE', 'ZA', 'GB', 'FR', 'AE', 'US', 'CA', 'IN', 'SN', 'CI', 'EG', 'TR', 'ES'],
        'cur' => ['USD', 'EUR', 'GBP', 'NGN', 'GHS', 'KES', 'ZAR'],
        'products' => array_merge(array_map(fn($p) => $p['name'], array_values($GLOBALS['NV_DATA']['products'])), ['Airtime top-up', 'Mobile data bundle', 'Europe 10 GB eSIM', 'Global 3 GB eSIM', 'Metro Power Prepaid', 'StarView TV Family']),
        'services' => ['Gift card', 'Airtime', 'Mobile data', 'eSIM', 'Gaming', 'Digital product', 'Bill payment', 'Flight', 'Hotel'],
        'providers' => ['Recharge route A', 'Recharge route B', 'Recharge route C', 'Billing route A', 'Gift card route A', 'Gift card route B', 'eSIM route A', 'eSIM route B', 'Travel route A', 'Hotel route A', 'Internal inventory'],
        'methods' => ['Card', 'Bank transfer', 'Wallet', 'Mobile money', 'USSD'],
        'channels' => ['Web', 'Mobile web', 'API', 'Agent', 'Merchant'],
    ];
}

function gen_value(string $g, int $i, string $name)
{
    $P = gen_pools();
    $parts = explode(':', $g, 2);
    $type = $parts[0];
    $arg = $parts[1] ?? '';
    $pick = function (array $a) { return $a[mt_rand(0, count($a) - 1)]; };
    switch ($type) {
        case 'id': return $arg . '-' . str_pad((string) (10000 + $i * 37 + crc32($name) % 977), 6, '0', STR_PAD_LEFT);
        case 'seq': return $arg . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT);
        case 'ref': return $arg . strtoupper(substr(md5($name . $i), 0, 8));
        case 'person': return $pick($P['first']) . ' ' . $pick($P['last']);
        case 'company': return $P['company'][($i + crc32($name)) % count($P['company'])];
        case 'email': return strtolower($pick($P['first'])) . '.' . mt_rand(10, 99) . '@example.com';
        case 'pick': return $pick(explode('|', $arg));
        case 'w': // weighted pick "a*5|b*2|c"
            $opts = [];
            foreach (explode('|', $arg) as $o) { [$v, $w] = array_pad(explode('*', $o), 2, 1); for ($k = 0; $k < (int) $w; $k++) $opts[] = $v; }
            return $pick($opts);
        case 'money': [$a, $b] = array_map('floatval', explode(':', $arg ?: '5:500')); return round($a + (mt_rand() / mt_getrandmax()) * ($b - $a), 2);
        case 'int': [$a, $b] = array_map('intval', explode(':', $arg ?: '1:100')); return mt_rand($a, $b);
        case 'pct': [$a, $b] = array_map('floatval', explode(':', $arg ?: '0:100')); return round($a + (mt_rand() / mt_getrandmax()) * ($b - $a), 1);
        case 'date': return date('Y-m-d', strtotime('2026-11-25') - mt_rand(0, (int) ($arg ?: 120)) * 86400);
        case 'future': return date('Y-m-d', strtotime('2026-11-27') + mt_rand(0, (int) ($arg ?: 60)) * 86400);
        case 'datetime': return date('Y-m-d H:i', strtotime('2026-11-25 18:00') - mt_rand(0, (int) ($arg ?: 30) * 86400));
        case 'country': return $pick($P['cc']);
        case 'city': return $pick($P['city']);
        case 'cur': return $pick($P['cur']);
        case 'product': return $pick($P['products']);
        case 'service': return $pick($P['services']);
        case 'provider': return $pick($P['providers']);
        case 'method': return $pick($P['methods']);
        case 'channel': return $pick($P['channels']);
        case 'phone': return '+' . $pick(['234', '233', '254', '27', '44', '1']) . ' ' . mt_rand(70, 99) . '** *** ' . mt_rand(100, 999);
        case 'mask': return str_repeat('*', 4) . ' ' . str_repeat('*', 4) . ' ' . strtoupper(substr(md5($name . $i), 0, 4));
        case 'ip': return '203.0.113.' . mt_rand(1, 254);
        case 'bool': return mt_rand(0, 100) < (int) ($arg ?: 50);
        case 'device': return $pick(['Chrome on Windows', 'Safari on iPhone', 'Chrome on Android', 'Firefox on Linux', 'Edge on Windows', 'Safari on Mac']);
        case 'const': return $arg;
        case 'text': return $pick(explode('|', $arg));
        case 'version': return 'v' . mt_rand(1, 4) . '.' . mt_rand(0, 9);
        case 'url': return 'https://example.com/' . $pick(['hooks/nesvra', 'api/callback', 'webhooks/orders', 'events']);
        case 'key': return $arg . '_' . str_repeat('*', 12) . substr(md5($name . $i), 0, 4);
        case 'ms': return mt_rand(80, 2400);
        case 'gb': return mt_rand(1, 20) . ' GB';
        case 'qty': return mt_rand(1, 5);
        default: return $g;
    }
}

/**
 * Generate a dataset from a compact spec.
 * spec: ['id' => key, 'n' => rows, 'cols' => [[key, label, displayType, generator], ...], 'sort' => key]
 */
function generate_dataset(array $spec, string $name): array
{
    mt_srand(crc32($name));
    $rows = [];
    $n = $spec['n'] ?? 36;
    for ($i = 0; $i < $n; $i++) {
        $r = [];
        foreach ($spec['cols'] as $c) {
            $r[$c[0]] = gen_value($c[3] ?? 'const:-', $i, $name);
        }
        if (isset($spec['after'])) {
            $r = ($spec['after'])($r, $i);
        }
        $rows[] = $r;
    }
    if (!empty($spec['sort'])) {
        $k = $spec['sort'];
        usort($rows, fn($a, $b) => strcmp((string) $b[$k], (string) $a[$k]));
    }
    mt_srand();
    return [
        'id' => $spec['id'] ?? $spec['cols'][0][0],
        'columns' => array_values(array_map(fn($c) => ['k' => $c[0], 'l' => $c[1], 't' => $c[2]], array_filter($spec['cols'], fn($c) => empty($c[4])))),
        'all_columns' => array_map(fn($c) => ['k' => $c[0], 'l' => $c[1], 't' => $c[2]], $spec['cols']),
        'rows' => $rows,
        'filters' => $spec['filters'] ?? [],
        'title' => $spec['title'] ?? '',
    ];
}
