<?php
/**
 * PRODUCT CATALOGUE (local adapter)
 * Catalogue brands, plans and billers used by the local adapter. Supplier catalogues replace this file
 * They do not represent real brands, supplier contracts, stock or verified prices.
 * through the catalogue API (see docs/DATA-CONTRACTS.md) without changing the views.
 */

$divisions = [
    'gift-cards' => ['name' => 'Gift Cards', 'icon' => 'gift-2-line', 'module' => 'gift_cards', 'tone' => 'giftcard',
        'intro' => 'Send a gift that arrives in minutes. Choose a brand, pick a value and deliver it by email or to your own account.',
        'subs' => ['shopping' => 'Shopping', 'entertainment' => 'Entertainment', 'gaming' => 'Gaming', 'streaming' => 'Streaming', 'travel' => 'Travel', 'lifestyle' => 'Lifestyle', 'restaurants' => 'Restaurants', 'digital-stores' => 'Digital stores', 'corporate' => 'Corporate rewards']],
    'gaming' => ['name' => 'Gaming', 'icon' => 'gamepad-line', 'module' => 'gaming', 'tone' => 'gaming',
        'intro' => 'Top up your games, unlock subscriptions and grab activation keys for console, PC and mobile.',
        'subs' => ['console' => 'Console', 'pc' => 'PC', 'mobile' => 'Mobile gaming', 'subscriptions' => 'Gaming subscriptions', 'credits' => 'Gaming wallet credits', 'vouchers' => 'Gaming vouchers', 'activation-keys' => 'Activation keys']],
    'digital-products' => ['name' => 'Digital Products', 'icon' => 'apps-2-line', 'module' => 'digital_products', 'tone' => 'digital',
        'intro' => 'Software licences, subscriptions and memberships delivered straight to your account.',
        'subs' => ['software' => 'Software licences', 'productivity' => 'Productivity tools', 'design' => 'Design tools', 'cloud' => 'Cloud services', 'education' => 'Education subscriptions', 'memberships' => 'Streaming and memberships', 'activation-codes' => 'Activation codes', 'downloads' => 'Downloadable products']],
    'esim' => ['name' => 'eSIM', 'icon' => 'sim-card-2-line', 'module' => 'esim', 'tone' => 'esim',
        'intro' => 'Get mobile data for your trip before you land. Install a digital SIM on a compatible phone in a few taps.',
        'subs' => ['country' => 'Country eSIM', 'regional' => 'Regional eSIM', 'global' => 'Global eSIM']],
];

// [slug, name, brand, sub, color1, color2, icon, denoms(USD), variable [min,max] or null, discount %, countries ('*' = global), source, popularity, created]
$raw = [
  // Gift cards
  ['shopsphere-gift-card', 'ShopSphere Gift Card', 'ShopSphere', 'gift-cards:shopping', '#7900D8', '#F45191', 'shopping-bag-3-line', [10,25,50,100,200], [5,500], 0, '*', 'provider', 98, '2026-09-02'],
  ['marketly-gift-card', 'Marketly Gift Card', 'Marketly', 'gift-cards:shopping', '#FF8A3D', '#FFC52E', 'store-2-line', [15,25,50,100], null, 3, ['US','CA','GB','DE','FR'], 'provider', 86, '2026-07-14'],
  ['streamwave-gift-card', 'StreamWave Gift Card', 'StreamWave', 'gift-cards:streaming', '#20BCEB', '#7900D8', 'tv-2-line', [15,30,60], null, 0, '*', 'provider', 95, '2026-08-21'],
  ['reelnight-cinema-card', 'ReelNight Cinema Card', 'ReelNight', 'gift-cards:entertainment', '#F45191', '#FF8A3D', 'film-line', [20,40,75], null, 5, ['US','GB','AE','ZA','NG'], 'manual', 71, '2026-10-30'],
  ['tunebox-music-card', 'TuneBox Music Card', 'TuneBox', 'gift-cards:entertainment', '#13C98B', '#20BCEB', 'music-2-line', [10,30,60], null, 0, '*', 'provider', 79, '2026-06-18'],
  ['wanderly-travel-card', 'Wanderly Travel Card', 'Wanderly', 'gift-cards:travel', '#20BCEB', '#13C98B', 'flight-takeoff-line', [50,100,250,500], [25,1000], 0, ['US','GB','FR','DE','ES','AE','AU'], 'provider', 68, '2026-05-09'],
  ['staynest-hotel-card', 'StayNest Hotel Card', 'StayNest', 'gift-cards:travel', '#18243A', '#20BCEB', 'hotel-bed-line', [50,100,200], null, 2, ['US','GB','FR','AE','ZA'], 'provider', 55, '2026-11-12'],
  ['glow-and-co-beauty-card', 'Glow & Co Beauty Card', 'Glow & Co', 'gift-cards:lifestyle', '#F45191', '#FFC52E', 'sparkling-2-line', [25,50,100], null, 0, ['US','GB','FR','NG','ZA'], 'manual', 62, '2026-09-27'],
  ['fitpulse-membership-card', 'FitPulse Membership Card', 'FitPulse', 'gift-cards:lifestyle', '#13C98B', '#7900D8', 'run-line', [30,60,120], null, 0, ['US','GB','CA','AU'], 'provider', 40, '2026-11-19'],
  ['tasty-table-dining-card', 'Tasty Table Dining Card', 'Tasty Table', 'gift-cards:restaurants', '#FF8A3D', '#F45191', 'restaurant-2-line', [20,50,100], null, 4, ['US','GB','AE','NG','GH','KE'], 'manual', 58, '2026-08-03'],
  ['bean-street-coffee-card', 'Bean Street Coffee Card', 'Bean Street', 'gift-cards:restaurants', '#18243A', '#FF8A3D', 'cup-line', [10,25,50], null, 0, '*', 'provider', 64, '2026-07-01'],
  ['appverse-store-card', 'AppVerse Store Card', 'AppVerse', 'gift-cards:digital-stores', '#7900D8', '#20BCEB', 'apps-line', [10,25,50,100], null, 0, '*', 'provider', 92, '2026-06-30'],
  ['pixelmart-store-card', 'PixelMart Store Card', 'PixelMart', 'gift-cards:digital-stores', '#20BCEB', '#F45191', 'computer-line', [15,30,75], null, 2, ['US','GB','DE','IN','JP'], 'provider', 49, '2026-10-05'],
  ['playvault-gift-card', 'PlayVault Gift Card', 'PlayVault', 'gift-cards:gaming', '#7900D8', '#13C98B', 'gamepad-line', [10,20,50,100], null, 0, '*', 'provider', 90, '2026-04-22'],
  ['nesvra-rewards-card', 'NESVRA Rewards Card', 'NESVRA', 'gift-cards:corporate', '#13C98B', '#7900D8', 'award-line', [10,25,50,100,250], [5,1000], 0, '*', 'manual', 60, '2026-11-01'],
  ['teamthanks-multi-brand-card', 'TeamThanks Multi-Brand Card', 'TeamThanks', 'gift-cards:corporate', '#FFC52E', '#13C98B', 'team-line', [25,50,100], [10,500], 0, ['US','GB','NG','KE','ZA'], 'provider', 44, '2026-11-21'],
  // Gaming
  ['playvault-console-credit', 'PlayVault Console Credit', 'PlayVault', 'gaming:console', '#7900D8', '#20BCEB', 'gamepad-line', [10,20,50,75], null, 0, ['US','GB','DE','FR','AE','SA','JP'], 'provider', 93, '2026-08-11'],
  ['nexus-console-store-card', 'Nexus Console Store Card', 'Nexus', 'gaming:console', '#13C98B', '#18243A', 'game-line', [15,25,50,100], null, 3, ['US','GB','CA','AU','DE'], 'provider', 88, '2026-07-19'],
  ['gameforge-pc-wallet', 'GameForge PC Wallet Code', 'GameForge', 'gaming:pc', '#18243A', '#20BCEB', 'computer-line', [5,10,20,50,100], null, 0, '*', 'provider', 96, '2026-05-30'],
  ['questkey-activation-key', 'QuestKey Game Activation Key', 'QuestKey', 'gaming:activation-keys', '#F45191', '#7900D8', 'key-2-line', [30,60], null, 10, '*', 'manual', 59, '2026-11-18'],
  ['legends-arena-gems', 'Legends Arena Gems', 'Legends Arena', 'gaming:mobile', '#FFC52E', '#F45191', 'vip-diamond-line', [5,10,25,50], null, 0, '*', 'provider', 91, '2026-09-14'],
  ['skyclash-coins', 'SkyClash Coins', 'SkyClash', 'gaming:mobile', '#20BCEB', '#FFC52E', 'coin-line', [2,5,10,20], null, 0, '*', 'provider', 84, '2026-10-21'],
  ['arcadehub-pass', 'ArcadeHub Pass, 3 months', 'ArcadeHub', 'gaming:subscriptions', '#7900D8', '#F45191', 'vip-crown-2-line', [25], null, 0, ['US','GB','CA','AU','DE','FR'], 'provider', 73, '2026-08-08'],
  ['arcadehub-pass-12', 'ArcadeHub Pass, 12 months', 'ArcadeHub', 'gaming:subscriptions', '#7900D8', '#13C98B', 'vip-crown-2-line', [80], null, 8, ['US','GB','CA','AU','DE','FR'], 'provider', 52, '2026-08-08'],
  ['level-up-voucher', 'Level Up Gaming Voucher', 'Level Up', 'gaming:vouchers', '#13C98B', '#FFC52E', 'coupon-3-line', [10,25,50], null, 0, ['NG','GH','KE','ZA','IN','PH'], 'manual', 66, '2026-10-02'],
  ['gameforge-wallet-credit', 'GameForge Wallet Credit', 'GameForge', 'gaming:credits', '#18243A', '#7900D8', 'wallet-3-line', [10,25,50], null, 0, '*', 'provider', 70, '2026-06-06'],
  // Digital products
  ['docflow-office-suite', 'DocFlow Office Suite, 1 year', 'DocFlow', 'digital-products:productivity', '#20BCEB', '#13C98B', 'file-text-line', [69], null, 15, '*', 'provider', 82, '2026-07-22'],
  ['canvasly-pro', 'Canvasly Pro, 1 year', 'Canvasly', 'digital-products:design', '#F45191', '#7900D8', 'palette-line', [119], null, 10, '*', 'provider', 77, '2026-09-09'],
  ['photocraft-studio', 'PhotoCraft Studio Licence', 'PhotoCraft', 'digital-products:design', '#7900D8', '#FF8A3D', 'camera-lens-line', [49], null, 0, '*', 'manual', 46, '2026-11-15'],
  ['cloudkeep-storage', 'CloudKeep Storage 2 TB, 1 year', 'CloudKeep', 'digital-products:cloud', '#20BCEB', '#7900D8', 'cloud-line', [99], null, 5, '*', 'provider', 69, '2026-06-25'],
  ['secureshield-vpn', 'SecureShield VPN, 1 year', 'SecureShield', 'digital-products:software', '#13C98B', '#18243A', 'shield-keyhole-line', [39], null, 20, '*', 'provider', 87, '2026-05-15'],
  ['codenest-ide-licence', 'CodeNest IDE Licence', 'CodeNest', 'digital-products:software', '#18243A', '#13C98B', 'code-s-slash-line', [89], null, 0, '*', 'manual', 41, '2026-11-20'],
  ['guardwise-antivirus', 'GuardWise Antivirus, 3 devices', 'GuardWise', 'digital-products:software', '#FFC52E', '#13C98B', 'bug-line', [29], null, 0, '*', 'provider', 63, '2026-04-11'],
  ['learnloop-academy', 'LearnLoop Academy, 6 months', 'LearnLoop', 'digital-products:education', '#FFC52E', '#7900D8', 'graduation-cap-line', [59], null, 0, '*', 'provider', 57, '2026-09-29'],
  ['streamwave-premium', 'StreamWave Premium Membership', 'StreamWave', 'digital-products:memberships', '#20BCEB', '#F45191', 'vip-line', [12, 33], null, 0, '*', 'provider', 89, '2026-08-21'],
  ['fontory-type-pack', 'Fontory Type Pack', 'Fontory', 'digital-products:downloads', '#18243A', '#F45191', 'font-size', [19], null, 0, '*', 'manual', 33, '2026-11-23'],
  ['keyhub-activation-code', 'KeyHub Activation Code', 'KeyHub', 'digital-products:activation-codes', '#13C98B', '#20BCEB', 'key-line', [15, 30], null, 0, '*', 'manual', 38, '2026-10-17'],
];

$products = [];
foreach ($raw as $r) {
    [$slug, $name, $brand, $cat, $c1, $c2, $ic, $denoms, $variable, $disc, $countries, $source, $pop, $created] = $r;
    [$division, $sub] = explode(':', $cat);
    $products[$slug] = [
        'id' => 'PRD-' . strtoupper(substr(md5($slug), 0, 6)),
        'slug' => $slug, 'name' => $name, 'brand' => $brand, 'brand_slug' => slugify($brand),
        'division' => $division, 'sub' => $sub, 'colors' => [$c1, $c2], 'icon' => $ic,
        'denominations' => $denoms, 'variable' => $variable, 'discount' => $disc,
        'countries' => $countries, 'source' => $source, 'popularity' => $pop, 'created' => $created,
        'price_from' => min($denoms) * (1 - $disc / 100),
        'delivery' => $division === 'digital-products' ? 'Licence key or activation link by email and in your account' : 'Digital code by email and in your account',
        'delivery_estimate' => $source === 'manual' ? 'Usually within 15 minutes after payment is confirmed' : 'Usually within 5 minutes after payment is confirmed',
    ];
}

// eSIM plans: [slug, name, scope, target, data GB (0 = unlimited fair use), days, price USD, networks, five_g]
$esimRaw = [
  ['usa-5gb-15-days', 'United States 5 GB', 'country', 'US', 5, 15, 13, ['Liberty Wireless', 'Prairie Mobile'], true],
  ['usa-20gb-30-days', 'United States 20 GB', 'country', 'US', 20, 30, 34, ['Liberty Wireless', 'Prairie Mobile'], true],
  ['uk-3gb-7-days', 'United Kingdom 3 GB', 'country', 'GB', 3, 7, 7, ['Albion Mobile', 'Thames Telecom'], true],
  ['uk-10gb-30-days', 'United Kingdom 10 GB', 'country', 'GB', 10, 30, 18, ['Albion Mobile', 'Thames Telecom'], true],
  ['france-5gb-15-days', 'France 5 GB', 'country', 'FR', 5, 15, 11, ['Seine Mobile'], true],
  ['uae-3gb-7-days', 'United Arab Emirates 3 GB', 'country', 'AE', 3, 7, 14, ['Falcon Mobile'], true],
  ['nigeria-5gb-30-days', 'Nigeria 5 GB', 'country', 'NG', 5, 30, 16, ['NovaTel Nigeria', 'Kora Mobile'], false],
  ['kenya-3gb-15-days', 'Kenya 3 GB', 'country', 'KE', 3, 15, 12, ['Savanna Mobile'], false],
  ['japan-10gb-15-days', 'Japan 10 GB', 'country', 'JP', 10, 15, 22, ['Partner network'], true],
  ['turkiye-5gb-15-days', 'Türkiye 5 GB', 'country', 'TR', 5, 15, 12, ['Bosphorus Cell'], true],
  ['south-africa-5gb-30-days', 'South Africa 5 GB', 'country', 'ZA', 5, 30, 15, ['Protea Mobile', 'Cape Connect'], true],
  ['ghana-3gb-15-days', 'Ghana 3 GB', 'country', 'GH', 3, 15, 11, ['NovaTel Ghana'], false],
  ['europe-10gb-30-days', 'Europe 10 GB', 'regional', 'europe', 10, 30, 24, ['Multiple partner networks'], true],
  ['europe-unlimited-15-days', 'Europe Unlimited (fair use)', 'regional', 'europe', 0, 15, 49, ['Multiple partner networks'], true],
  ['africa-5gb-30-days', 'Africa 5 GB', 'regional', 'africa', 5, 30, 39, ['Multiple partner networks'], false],
  ['asia-8gb-30-days', 'Asia 8 GB', 'regional', 'asia', 8, 30, 29, ['Multiple partner networks'], true],
  ['middle-east-5gb-15-days', 'Middle East 5 GB', 'regional', 'middle-east', 5, 15, 27, ['Multiple partner networks'], true],
  ['latin-america-6gb-30-days', 'Latin America 6 GB', 'regional', 'latin-america', 6, 30, 31, ['Multiple partner networks'], false],
  ['north-america-10gb-30-days', 'North America 10 GB', 'regional', 'north-america', 10, 30, 32, ['Multiple partner networks'], true],
  ['global-3gb-15-days', 'Global 3 GB', 'global', 'global', 3, 15, 25, ['Global partner networks'], false],
  ['global-10gb-60-days', 'Global 10 GB', 'global', 'global', 10, 60, 69, ['Global partner networks'], true],
];
$esim = [];
foreach ($esimRaw as $r) {
    [$slug, $name, $scope, $target, $gb, $days, $price, $nets, $g5] = $r;
    $esim[$slug] = ['id' => 'ESM-' . strtoupper(substr(md5($slug), 0, 6)), 'slug' => $slug, 'name' => $name, 'scope' => $scope, 'target' => $target,
        'data_gb' => $gb, 'days' => $days, 'price' => $price, 'networks' => $nets, 'five_g' => $g5, 'hotspot' => true,
        'popularity' => 100 - count($esim) * 3, 'created' => '2026-' . str_pad((string) (4 + count($esim) % 8), 2, '0', STR_PAD_LEFT) . '-12'];
}

// Mobile data bundles template: [name, GB, days, USD]
$dataBundles = [
    ['Daily 1 GB', 1, 1, 0.8], ['Weekly 3 GB', 3, 7, 2.5], ['Monthly 10 GB', 10, 30, 7], ['Monthly 25 GB', 25, 30, 14], ['Social Pack 2 GB', 2, 7, 1.6], ['Mega 75 GB', 75, 30, 32],
];

// Utility billers. [slug, name, category, country, id_label, packages]
$billers = [
    ['metro-power-prepaid', 'Metro Power Prepaid', 'electricity', 'NG', 'Meter number', null],
    ['metro-power-postpaid', 'Metro Power Postpaid', 'electricity', 'NG', 'Account number', null],
    ['coastline-electric', 'Coastline Electric', 'electricity', 'GH', 'Meter number', null],
    ['highveld-energy', 'Highveld Energy', 'electricity', 'ZA', 'Meter number', null],
    ['savanna-power', 'Savanna Power', 'electricity', 'KE', 'Meter number', null],
    ['starview-tv', 'StarView TV', 'cable-tv', 'NG', 'Smartcard number', [['Lite', 6], ['Family', 12], ['Premium', 28]]],
    ['sky-box-tv', 'SkyBox TV', 'cable-tv', 'GH', 'Decoder number', [['Basic', 5], ['Plus', 11]]],
    ['rainbow-tv', 'Rainbow TV', 'cable-tv', 'KE', 'Smartcard number', [['Bronze', 4], ['Gold', 15]]],
    ['fibrelink-home', 'FibreLink Home Internet', 'internet', 'NG', 'Customer ID', [['30 Mbps monthly', 25], ['100 Mbps monthly', 48]]],
    ['swiftnet-broadband', 'SwiftNet Broadband', 'internet', 'ZA', 'Account number', [['Uncapped 25 Mbps', 22], ['Uncapped 50 Mbps', 35]]],
    ['city-water-board', 'City Water Board', 'water', 'NG', 'Customer reference', null],
    ['accra-water', 'Capital Water Services', 'water', 'GH', 'Account number', null],
    ['waste-collection-levy', 'Waste Collection Levy', 'other', 'NG', 'Property reference', null],
];
$billCategories = [
    'electricity' => ['name' => 'Electricity', 'icon' => 'flashlight-line'],
    'cable-tv'    => ['name' => 'Cable television', 'icon' => 'tv-line'],
    'internet'    => ['name' => 'Internet subscriptions', 'icon' => 'wifi-line'],
    'water'       => ['name' => 'Water bills', 'icon' => 'drop-line'],
    'other'       => ['name' => 'Other supported bills', 'icon' => 'bill-line'],
];

// Airports and hotel cities for travel search
$airports = [
    ['LOS', 'Lagos', 'Nigeria'], ['ABV', 'Abuja', 'Nigeria'], ['ACC', 'Accra', 'Ghana'], ['NBO', 'Nairobi', 'Kenya'], ['JNB', 'Johannesburg', 'South Africa'],
    ['CPT', 'Cape Town', 'South Africa'], ['CAI', 'Cairo', 'Egypt'], ['DXB', 'Dubai', 'United Arab Emirates'], ['LHR', 'London Heathrow', 'United Kingdom'],
    ['CDG', 'Paris Charles de Gaulle', 'France'], ['FRA', 'Frankfurt', 'Germany'], ['MAD', 'Madrid', 'Spain'], ['IST', 'Istanbul', 'Türkiye'],
    ['JFK', 'New York JFK', 'United States'], ['ATL', 'Atlanta', 'United States'], ['YYZ', 'Toronto', 'Canada'], ['GRU', 'São Paulo', 'Brazil'],
    ['BOM', 'Mumbai', 'India'], ['NRT', 'Tokyo Narita', 'Japan'], ['SYD', 'Sydney', 'Australia'],
];
$hotelCities = ['Lagos', 'Accra', 'Nairobi', 'Cape Town', 'Dubai', 'London', 'Paris', 'Istanbul', 'New York', 'Tokyo'];

return compact('divisions', 'products', 'esim', 'dataBundles', 'billers', 'billCategories', 'airports', 'hotelCities');
