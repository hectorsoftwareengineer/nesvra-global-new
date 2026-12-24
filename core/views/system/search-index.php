<?php
/** Search index for autocomplete, wishlist rendering and Rihana. Built from the catalogue and content. */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');
$D = $GLOBALS['NV_DATA'];
$items = [];
foreach ($D['products'] as $p) {
    $div = $D['divisions'][$p['division']];
    $items[] = ['g' => $div['name'], 't' => $p['name'], 'b' => $p['brand'], 's' => $p['slug'], 'u' => product_url($p), 'i' => $p['icon'], 'bg' => 'linear-gradient(135deg,' . $p['colors'][0] . ',' . $p['colors'][1] . ')',
        'd' => ($div['subs'][$p['sub']] ?? '') . ' · ' . countries_label($p['countries']), 'k' => $p['brand'] . ' ' . $p['sub'] . ' ' . $p['division'] . ' gift card voucher code ' . ($p['countries'] === '*' ? 'global' : implode(' ', array_map(fn($c) => $D['countries'][$c]['name'] ?? $c, $p['countries']))), 'pr' => round($p['price_from'], 2), 'p' => $p['popularity']];
}
foreach ($D['esim'] as $p) {
    $where = $p['scope'] === 'country' ? $D['countries'][$p['target']]['name'] : ($D['regions'][$p['target']]['name'] ?? 'Global');
    $items[] = ['g' => 'eSIM', 't' => $p['name'] . ' eSIM', 's' => 'esim:' . $p['slug'], 'u' => url('/esim/' . $p['slug']), 'i' => 'sim-card-2-line', 'bg' => 'var(--cat-esim)', 'd' => $p['days'] . ' days · ' . $where, 'k' => 'esim travel data roaming ' . $where . ' ' . $p['scope'], 'pr' => $p['price'], 'p' => $p['popularity']];
}
foreach ($D['countries'] as $code => $c) {
    if (in_array('airtime', $c['services'], true)) {
        $items[] = ['g' => 'Airtime and data', 't' => 'Airtime for ' . $c['name'], 'u' => url('/airtime/country/' . strtolower($code)), 'i' => 'smartphone-line', 'bg' => 'var(--cat-airtime)', 'd' => 'Recharge ' . $c['dial'] . ' numbers', 'k' => 'airtime recharge top up mobile credit ' . $c['name'] . ' ' . $code, 'p' => 70];
    }
    foreach ($D['operators'][$code] ?? [] as $op) {
        $items[] = ['g' => 'Airtime and data', 't' => $op[0], 'u' => url('/airtime/operator/' . slugify($op[0])), 'i' => 'signal-tower-line', 'bg' => 'var(--cat-airtime)', 'd' => 'Network in ' . $c['name'] . '', 'k' => 'operator network airtime data ' . $c['name'], 'p' => 40];
    }
}
$pages = [
    ['Flights', '/flights', 'plane-line', 'Search flights', 'flight travel booking airline ticket'], ['Hotels', '/hotels', 'hotel-line', 'Search hotels', 'hotel accommodation stay booking'],
    ['Pay bills', '/bills', 'bill-line', 'Electricity, TV, internet and water', 'bills utility electricity cable tv internet water meter'], ['Mobile data', '/mobile-data', 'wifi-line', 'Data bundles', 'data bundle internet mobile'],
    ['eSIM compatibility checker', '/esim/compatibility', 'smartphone-line', 'Check your phone', 'esim compatible phone device iphone android'], ['Track an order', '/track-order', 'truck-line', 'Order status', 'track order status delivery where is my'],
    ['Become an agent', '/business/agents', 'user-star-line', 'Earn commission', 'agent reseller earn commission business'], ['Developer API', '/developers', 'code-s-slash-line', 'Integrate NESVRA', 'api developer integration webhook'],
    ['Refund policy', '/legal/refunds', 'refund-2-line', 'When refunds apply', 'refund money back cancel'], ['Help Centre', '/help', 'question-line', 'Answers and support', 'help support contact'],
    ['Wallet', '/help/wallet', 'wallet-3-line', 'Wallet availability', 'wallet balance funds deposit withdraw'], ['Corporate rewards', '/business/rewards', 'award-line', 'Reward your team', 'corporate employee reward bulk'],
];
foreach ($pages as $pg) {
    $items[] = ['g' => 'Pages', 't' => $pg[0], 'u' => url($pg[1]), 'i' => $pg[2], 'bg' => 'var(--grad-navy)', 'd' => $pg[3], 'k' => $pg[4], 'p' => 30];
}
foreach (db()->articles() as $a) {
    $items[] = ['g' => 'Articles', 't' => $a['title'], 'u' => url('/blog/' . $a['slug']), 'i' => 'article-line', 'bg' => $a['bg'], 'd' => $a['category'] . ' guide', 'k' => $a['category'] . ' ' . $a['excerpt'], 'p' => 20];
}
foreach (db()->knowledge() as $a) {
    $items[] = ['g' => 'Help', 't' => $a['title'], 'u' => url('/knowledge/' . $a['slug']), 'i' => 'book-open-line', 'bg' => $a['bg'], 'd' => $a['category'], 'k' => $a['excerpt'], 'p' => 15];
}
echo json_encode(['items' => $items, 'popular' => ['Gaming gift card', 'eSIM Europe', 'Airtime Nigeria', 'StreamWave', 'Office suite', 'Data Ghana']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
