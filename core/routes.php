<?php
/**
 * Central route registry. Every public page, template route and workspace page is registered here.
 * Keys are URL patterns. {param} segments match [A-Za-z0-9-_.]+
 * Workspace routes are generated from app/data/workspaces.php.
 */
$R = [];
$add = function (string $path, string $view, string $title, string $desc, array $o = []) use (&$R) {
    $R[$path] = array_merge(['path' => $path, 'view' => $view, 'title' => $title, 'desc' => $desc, 'layout' => 'public', 'env' => 'public'], $o);
};
$redirect = function (string $path, string $to, array $q = []) use (&$R) {
    $R[$path] = ['path' => $path, 'redirect' => $to, 'redirect_query' => $q, 'title' => 'Redirect', 'env' => 'public', 'view' => ''];
};
$D = $GLOBALS['NV_DATA'];

/* ---------- Core and company ---------- */
$add('/', 'public/home', 'NESVRA Global', 'Buy gift cards, international airtime, mobile data, eSIM, gaming credits, software and more in one global marketplace.', ['group' => 'Core']);
$add('/about', 'public/page', 'About NESVRA', 'What NESVRA is building: one global marketplace for digital products, connectivity and supported financial services.', ['vars' => ['page' => 'about'], 'group' => 'Company']);
$add('/how-it-works', 'public/how-it-works', 'How NESVRA works', 'Find a product, pay securely and receive it digitally. Here is how buying on NESVRA works.', ['group' => 'Company']);
$add('/services', 'public/services', 'Our services and platform', 'Every NESVRA division: marketplace, connectivity, travel, bills, wallet and business distribution.', ['group' => 'Company']);
$add('/countries', 'public/countries', 'Countries and coverage', 'See which NESVRA services are available in each country, with currencies and dialling codes.', ['group' => 'Company']);
$add('/contact', 'public/contact', 'Contact NESVRA', 'Contact NESVRA support, business, partnership or media teams.', ['group' => 'Company']);
$add('/careers', 'public/page', 'Careers at NESVRA', 'Careers at NESVRA. No vacancies are published at the moment.', ['vars' => ['page' => 'careers'], 'group' => 'Company']);
$add('/partnerships', 'public/page', 'Partnerships', 'Partner with NESVRA as a supplier, distributor, technology or media partner.', ['vars' => ['page' => 'partnerships'], 'group' => 'Company']);
$add('/security', 'public/page', 'Security at NESVRA', 'How NESVRA is designed to protect your account, payments and data.', ['vars' => ['page' => 'security'], 'group' => 'Company']);
$add('/accessibility', 'public/page', 'Accessibility', 'Our commitment to an accessible NESVRA for everyone.', ['vars' => ['page' => 'accessibility'], 'group' => 'Company']);
$add('/status', 'public/status', 'Service status', 'Current status of NESVRA services and recent incidents.', ['group' => 'Company', 'robots' => 'noindex,follow']);
$add('/workspaces', 'public/demo', 'Your NESVRA workspaces', 'Open the customer, agent, merchant, corporate, developer, partner, administration and operations workspaces.', ['group' => 'Company', 'robots' => 'noindex,follow']);
$redirect('/demo', '/workspaces');
$add('/app-download', 'public/app-download', 'NESVRA on your phone', 'Install NESVRA as an app on your phone. Native apps are not yet published.', ['group' => 'Company']);

/* ---------- Marketplace and discovery ---------- */
$add('/marketplace', 'public/marketplace', 'Marketplace', 'Browse gift cards, airtime, data, eSIM, gaming, software, travel and bills on NESVRA.', ['group' => 'Marketplace']);
$add('/marketplace/products', 'public/listing', 'All products', 'Every product in the NESVRA marketplace with filters for category, brand, country and price.', ['vars' => ['mode' => 'all'], 'group' => 'Marketplace']);
$add('/marketplace/popular', 'public/listing', 'Popular products', 'The most popular digital products on NESVRA right now.', ['vars' => ['mode' => 'popular'], 'group' => 'Marketplace']);
$add('/marketplace/new', 'public/listing', 'New arrivals', 'Products recently added to the NESVRA marketplace.', ['vars' => ['mode' => 'new'], 'group' => 'Marketplace']);
$add('/marketplace/categories', 'public/categories', 'Browse by category', 'Browse every NESVRA category from gift cards to bills.', ['group' => 'Marketplace']);
$add('/marketplace/countries', 'public/countries', 'Browse by country', 'Find products available in your country.', ['vars' => ['browse' => true], 'group' => 'Marketplace']);
$add('/marketplace/countries/{country}', 'public/country', 'Products by country', 'Products available in this country.', ['group' => 'Marketplace']);
$add('/deals', 'public/deals', 'Deals and offers', 'Current promotions and discounted products on NESVRA.', ['group' => 'Marketplace']);
$add('/search', 'public/search', 'Search results', 'Search the NESVRA marketplace and help content.', ['group' => 'Marketplace', 'robots' => 'noindex,follow']);
$add('/recently-viewed', 'public/recent', 'Recently viewed', 'Products you opened recently on this device.', ['group' => 'Marketplace', 'robots' => 'noindex,follow']);
$add('/wishlist', 'public/wishlist', 'Wishlist', 'Products you saved on this device.', ['group' => 'Marketplace', 'robots' => 'noindex,follow']);
$add('/compare', 'public/compare', 'Compare eSIM plans', 'Compare up to three eSIM plans side by side.', ['group' => 'Marketplace']);

/* ---------- Division templates (gift cards, gaming, digital products) ---------- */
foreach (['gift-cards' => 'gift_cards', 'gaming' => 'gaming', 'digital-products' => 'digital_products'] as $div => $mod) {
    $d = $D['divisions'][$div];
    $add('/' . $div, 'public/division', $d['name'], $d['intro'], ['vars' => ['division' => $div], 'module' => $mod, 'module_name' => $d['name'], 'group' => $d['name']]);
    foreach ($d['subs'] as $sub => $label) {
        $add('/' . $div . '/' . $sub, 'public/listing', $label . ($div === 'gift-cards' ? ' gift cards' : ''), $label . ' in the NESVRA ' . strtolower($d['name']) . ' catalogue.', ['vars' => ['mode' => 'sub', 'division' => $div, 'sub' => $sub], 'module' => $mod, 'module_name' => $d['name'], 'group' => $d['name']]);
    }
    $add('/' . $div . '/{slug}', 'public/product', $d['name'], $d['intro'], ['vars' => ['division' => $div], 'module' => $mod, 'module_name' => $d['name'], 'group' => $d['name'], 'template' => true]);
}
$add('/gift-cards/categories', 'public/categories', 'Gift card categories', 'Every gift card category on NESVRA.', ['vars' => ['division' => 'gift-cards'], 'module' => 'gift_cards', 'group' => 'Gift Cards']);
$add('/gift-cards/brands', 'public/brands', 'Gift card brands', 'Directory of gift card brands available on NESVRA.', ['vars' => ['division' => 'gift-cards'], 'module' => 'gift_cards', 'group' => 'Gift Cards']);
$add('/gift-cards/brand/{brand}', 'public/brand', 'Gift card brand', 'Gift cards from this brand.', ['vars' => ['division' => 'gift-cards'], 'module' => 'gift_cards', 'group' => 'Gift Cards', 'template' => true]);
$add('/gift-cards/delivery-and-refunds', 'public/guide', 'Gift card delivery and refunds', 'How gift card codes are delivered and when refunds apply.', ['vars' => ['guide' => 'giftcard-delivery'], 'group' => 'Gift Cards']);
$add('/gaming/brands', 'public/brands', 'Gaming brands', 'Gaming brands available on NESVRA.', ['vars' => ['division' => 'gaming'], 'module' => 'gaming', 'group' => 'Gaming']);
$add('/gaming/brand/{brand}', 'public/brand', 'Gaming brand', 'Gaming products from this brand.', ['vars' => ['division' => 'gaming'], 'module' => 'gaming', 'group' => 'Gaming', 'template' => true]);

/* ---------- Airtime and data ---------- */
$add('/airtime', 'public/recharge', 'Airtime recharge', 'Send airtime to a phone in another country. Enter the number, check the network and choose an amount.', ['vars' => ['mode' => 'airtime'], 'module' => 'airtime', 'module_name' => 'Airtime', 'group' => 'Airtime & Data']);
$add('/airtime/international', 'public/recharge', 'International airtime', 'Top up phones abroad with international airtime from NESVRA.', ['vars' => ['mode' => 'airtime', 'variant' => 'international'], 'module' => 'airtime', 'group' => 'Airtime & Data']);
$add('/airtime/country/{country}', 'public/recharge', 'Airtime by country', 'Recharge phones in this country.', ['vars' => ['mode' => 'airtime', 'variant' => 'country'], 'module' => 'airtime', 'group' => 'Airtime & Data', 'template' => true]);
$add('/airtime/operator/{operator}', 'public/recharge', 'Airtime by operator', 'Recharge numbers on this network.', ['vars' => ['mode' => 'airtime', 'variant' => 'operator'], 'module' => 'airtime', 'group' => 'Airtime & Data', 'template' => true]);
$add('/airtime/bulk', 'public/bulk-info', 'Bulk airtime', 'Recharge hundreds of phones at once with a CSV upload.', ['vars' => ['mode' => 'airtime'], 'module' => 'airtime', 'group' => 'Airtime & Data']);
$add('/mobile-data', 'public/recharge', 'Mobile data bundles', 'Buy mobile data for any supported number. Pick a plan by allowance and validity.', ['vars' => ['mode' => 'data'], 'module' => 'mobile_data', 'module_name' => 'Mobile data', 'group' => 'Airtime & Data']);
$add('/mobile-data/country/{country}', 'public/recharge', 'Mobile data by country', 'Data bundles for this country.', ['vars' => ['mode' => 'data', 'variant' => 'country'], 'module' => 'mobile_data', 'group' => 'Airtime & Data', 'template' => true]);
$add('/mobile-data/network/{operator}', 'public/recharge', 'Mobile data by network', 'Data bundles on this network.', ['vars' => ['mode' => 'data', 'variant' => 'operator'], 'module' => 'mobile_data', 'group' => 'Airtime & Data', 'template' => true]);
$add('/mobile-data/bulk', 'public/bulk-info', 'Bulk mobile data', 'Send data bundles to many numbers at once.', ['vars' => ['mode' => 'data'], 'module' => 'mobile_data', 'group' => 'Airtime & Data']);

/* ---------- eSIM ---------- */
$add('/esim', 'public/esim', 'Travel eSIM plans', 'Buy country, regional and global eSIM data plans. Install before you travel and connect when you land.', ['module' => 'esim', 'module_name' => 'eSIM', 'group' => 'eSIM']);
$add('/esim/countries', 'public/esim-list', 'Country eSIM plans', 'eSIM plans for single countries.', ['vars' => ['scope' => 'country'], 'module' => 'esim', 'group' => 'eSIM']);
$add('/esim/regions', 'public/esim-list', 'Regional eSIM plans', 'eSIM plans that cover a whole region.', ['vars' => ['scope' => 'regional'], 'module' => 'esim', 'group' => 'eSIM']);
$add('/esim/global', 'public/esim-list', 'Global eSIM plans', 'eSIM plans for travel across many countries.', ['vars' => ['scope' => 'global'], 'module' => 'esim', 'group' => 'eSIM']);
$add('/esim/country/{country}', 'public/esim-list', 'eSIM for this country', 'eSIM plans that work in this country.', ['vars' => ['scope' => 'country'], 'module' => 'esim', 'group' => 'eSIM', 'template' => true]);
$add('/esim/region/{region}', 'public/esim-list', 'Regional eSIM', 'eSIM plans for this region.', ['vars' => ['scope' => 'regional'], 'module' => 'esim', 'group' => 'eSIM', 'template' => true]);
foreach (['compatibility' => ['Device compatibility checker', 'Check whether your phone supports eSIM before you buy.'], 'how-it-works' => ['How eSIM works', 'What an eSIM is, how it works and when to use one.'], 'installation' => ['eSIM installation guide', 'Step-by-step eSIM installation for iPhone and Android.'], 'activation' => ['eSIM activation help', 'Turn on your eSIM and data roaming when you arrive.'], 'top-up' => ['eSIM top-up help', 'How to add more data to an eSIM where top-ups are supported.'], 'coverage' => ['eSIM coverage and network guide', 'How coverage, networks and speeds work for eSIM plans.']] as $slug => $m) {
    $add('/esim/' . $slug, 'public/esim-guide', $m[0], $m[1], ['vars' => ['guide' => $slug], 'module' => 'esim', 'group' => 'eSIM']);
}
$add('/esim/{plan}', 'public/esim-plan', 'eSIM plan', 'eSIM plan details.', ['module' => 'esim', 'module_name' => 'eSIM', 'group' => 'eSIM', 'template' => true]);

/* ---------- Travel ---------- */
$add('/travel', 'public/travel', 'Travel', 'Search flights and hotels, then add an eSIM and travel gift cards.', ['module' => 'travel', 'module_name' => 'Travel', 'group' => 'Travel']);
$add('/travel/help', 'public/guide', 'Travel help and policies', 'How flight and hotel bookings, changes and refunds will work.', ['vars' => ['guide' => 'travel-help'], 'group' => 'Travel']);
$add('/flights', 'public/flights', 'Flight search', 'Search one-way, return and multi-city flights.', ['module' => 'travel', 'module_name' => 'Flights', 'group' => 'Travel']);
$add('/flights/results', 'public/flight-results', 'Flight results', 'Indicative flight offers for your search.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow']);
$add('/flights/offer/{ref}', 'public/flight-offer', 'Flight offer details', 'Fare, baggage and conditions for this offer.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow', 'template' => true]);
$add('/flights/passengers', 'public/flight-passengers', 'Passenger details', 'Enter passenger details exactly as shown on passports.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow']);
$add('/flights/review', 'public/flight-review', 'Review your flight booking', 'Check flight details and conditions before payment.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow']);
$add('/flights/confirmation/{ref}', 'public/travel-confirm', 'Flight booking status', 'Status of your flight booking request.', ['vars' => ['kind' => 'flight'], 'module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex', 'template' => true]);
$add('/flights/manage/{ref}', 'public/travel-manage', 'Manage flight booking', 'View or change a flight booking.', ['vars' => ['kind' => 'flight'], 'module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex', 'template' => true]);
$add('/flights/manage/{ref}/change', 'public/travel-change', 'Change or cancel a flight', 'Request a change or cancellation.', ['vars' => ['kind' => 'flight'], 'module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex', 'template' => true]);
$add('/hotels', 'public/hotels', 'Hotel search', 'Search hotels and places to stay.', ['module' => 'travel', 'module_name' => 'Hotels', 'group' => 'Travel']);
$add('/hotels/results', 'public/hotel-results', 'Hotel results', 'Indicative hotel results for your search.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow']);
$add('/hotels/booking', 'public/hotel-booking', 'Guest details', 'Enter guest details for your stay.', ['module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex,follow']);
$add('/hotels/confirmation/{ref}', 'public/travel-confirm', 'Hotel booking status', 'Status of your hotel booking request.', ['vars' => ['kind' => 'hotel'], 'module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex', 'template' => true]);
$add('/hotels/manage/{ref}', 'public/travel-manage', 'Manage hotel booking', 'View or cancel a hotel booking.', ['vars' => ['kind' => 'hotel'], 'module' => 'travel', 'group' => 'Travel', 'robots' => 'noindex', 'template' => true]);
$add('/hotels/{hotel}', 'public/hotel', 'Hotel details', 'Rooms, amenities and policies.', ['module' => 'travel', 'group' => 'Travel', 'template' => true]);
$add('/hotels/{hotel}/rooms', 'public/hotel', 'Room selection', 'Choose a room.', ['vars' => ['rooms' => true], 'module' => 'travel', 'group' => 'Travel', 'template' => true]);

/* ---------- Bills ---------- */
$add('/bills', 'public/bills', 'Pay bills and utilities', 'Pay electricity, cable TV, internet and water bills in supported countries.', ['module' => 'utilities', 'module_name' => 'Bill payments', 'group' => 'Bills']);
foreach ($D['billCategories'] as $slug => $c) {
    $add('/bills/' . $slug, 'public/bills', $c['name'], 'Pay ' . strtolower($c['name']) . ' in supported countries.', ['vars' => ['category' => $slug], 'module' => 'utilities', 'module_name' => 'Bill payments', 'group' => 'Bills']);
}
$add('/bills/providers', 'public/bill-providers', 'Bill provider directory', 'Billers by country and category.', ['module' => 'utilities', 'group' => 'Bills']);
$add('/bills/help', 'public/guide', 'Bill payment help', 'How bill payments, tokens and receipts work.', ['vars' => ['guide' => 'bills-help'], 'group' => 'Bills']);

/* ---------- Commerce ---------- */
$add('/cart', 'public/cart', 'Your cart', 'Review the items in your cart.', ['group' => 'Commerce', 'robots' => 'noindex,follow']);
$add('/checkout', 'public/checkout', 'Checkout', 'Review your order, add details and choose how to pay.', ['group' => 'Commerce', 'robots' => 'noindex,follow']);
foreach (['details' => 2, 'delivery' => 2, 'payment' => 3, 'review' => 4] as $s => $n) {
    $redirect('/checkout/' . $s, '/checkout', ['step' => $n]);
}
$add('/checkout/payment-result', 'public/payment-result', 'Payment result', 'What happened with your payment.', ['group' => 'Commerce', 'robots' => 'noindex']);
$add('/order/confirmation/{ref}', 'public/order-confirm', 'Order status', 'Status of your order.', ['group' => 'Commerce', 'robots' => 'noindex', 'template' => true]);
$add('/track-order', 'public/track', 'Track an order', 'Check the status of an order with your reference and email.', ['group' => 'Commerce']);
$add('/track-order/lookup', 'public/track', 'Order lookup', 'Find an order using your reference.', ['vars' => ['lookup' => true], 'group' => 'Commerce', 'robots' => 'noindex,follow']);
$add('/orders/{ref}/receipt', 'public/receipt', 'Receipt', 'Receipt for your order.', ['group' => 'Commerce', 'robots' => 'noindex', 'template' => true]);
$add('/orders/{ref}/delivery', 'public/delivery', 'Digital delivery', 'Codes and activation details for your order.', ['group' => 'Commerce', 'robots' => 'noindex', 'template' => true]);
$add('/refunds', 'public/guide', 'Refunds', 'When and how refunds work on NESVRA.', ['vars' => ['guide' => 'refunds'], 'group' => 'Commerce']);
$add('/promotions/terms', 'public/guide', 'Promotions and coupon terms', 'Terms that apply to NESVRA promotions and coupons.', ['vars' => ['guide' => 'promo-terms'], 'group' => 'Commerce']);

/* ---------- Business ---------- */
foreach ([
    '/business' => ['Business with NESVRA', 'Sell, distribute and integrate digital products with NESVRA.', 'business'],
    '/business/agents' => ['Become a NESVRA agent', 'Earn commission selling airtime, data, gift cards and more in your community.', 'agents'],
    '/business/agents/how-it-works' => ['Agent programme details', 'How the NESVRA agent programme works, from application to payout.', 'agents-how'],
    '/business/merchants' => ['Become a NESVRA merchant', 'Add NESVRA products to your store, app or website.', 'merchants'],
    '/business/merchants/how-it-works' => ['Merchant programme details', 'How merchant onboarding, pricing, API access and settlement work.', 'merchants-how'],
    '/business/corporate' => ['Corporate solutions', 'Buy digital products in bulk, reward staff and manage spending with approvals.', 'corporate'],
    '/business/bulk-purchasing' => ['Bulk purchasing', 'Buy gift cards, airtime and data in bulk with CSV upload and approvals.', 'bulk'],
    '/business/rewards' => ['Employee rewards', 'Recognise your team with digital rewards delivered instantly.', 'rewards'],
    '/business/affiliate' => ['Affiliate programme', 'Earn commission by recommending NESVRA products.', 'affiliate'],
    '/business/partners' => ['Partner programme', 'Supplier, distribution and technology partnerships with NESVRA.', 'partners'],
    '/business/white-label' => ['White-label services', 'Launch your own branded digital store on NESVRA infrastructure.', 'white-label'],
] as $p => $m) {
    $add($p, 'public/business', $m[0], $m[1], ['vars' => ['b' => $m[2]], 'group' => 'Business']);
}
$add('/business/contact', 'public/business-contact', 'Business enquiry', 'Tell us about your business and how you want to work with NESVRA.', ['group' => 'Business']);
$add('/developers', 'public/developers', 'NESVRA for developers', 'Integrate the NESVRA catalogue, ordering and webhooks into your product.', ['group' => 'Developers']);
foreach ([
    'api' => ['API overview', 'Overview of the NESVRA REST API.'], 'catalogue' => ['Product API catalogue', 'The product families exposed by the API.'], 'use-cases' => ['Use cases', 'What developers can build with NESVRA.'],
    'getting-started' => ['Getting started', 'From sign-up to your first sandbox order.'], 'authentication' => ['Authentication guide', 'API keys, scopes and request signing.'], 'reference' => ['API reference', 'Endpoints, parameters and responses.'],
    'sdks' => ['SDKs and code examples', 'Code examples for common languages.'], 'webhooks' => ['Webhook guide', 'Receive and verify NESVRA events.'], 'errors' => ['Error codes', 'Error format and codes.'],
    'rate-limits' => ['Rate limits', 'How rate limits work and how to handle them.'], 'sandbox' => ['Sandbox', 'Test safely with sandbox credentials and test data.'], 'status' => ['API status', 'Status of the NESVRA API and its components.'], 'faqs' => ['Developer FAQs', 'Answers for developers.'],
] as $s => $m) {
    $add('/developers/' . $s, 'public/dev-doc', $m[0], $m[1], ['vars' => ['doc' => $s], 'group' => 'Developers']);
}

/* ---------- Content ---------- */
$add('/blog', 'public/blog', 'Blog', 'Guides and stories about gift cards, recharge, eSIM, gaming and digital commerce.', ['group' => 'Content']);
$add('/blog/category/{cat}', 'public/blog', 'Blog category', 'Articles in this category.', ['group' => 'Content', 'template' => true]);
$add('/blog/{slug}', 'public/article', 'Article', 'NESVRA blog article.', ['vars' => ['type' => 'blog'], 'group' => 'Content', 'template' => true]);
$add('/knowledge', 'public/knowledge', 'Knowledge Centre', 'Practical guides for every NESVRA product and service.', ['group' => 'Content']);
$add('/knowledge/category/{cat}', 'public/knowledge', 'Knowledge category', 'Guides in this category.', ['group' => 'Content', 'template' => true]);
$add('/knowledge/{slug}', 'public/article', 'Guide', 'NESVRA knowledge guide.', ['vars' => ['type' => 'knowledge'], 'group' => 'Content', 'template' => true]);
$add('/guides', 'public/guides', 'Product guides', 'Step-by-step guides for redeeming, activating and installing products.', ['group' => 'Content']);
$add('/guides/countries', 'public/country-guides', 'Country guides', 'What NESVRA offers in each country.', ['group' => 'Content']);
$add('/guides/countries/{country}', 'public/country', 'Country guide', 'Country guide.', ['vars' => ['guide' => true], 'group' => 'Content', 'template' => true]);
foreach (['redeem-gift-card' => ['How to redeem a gift card', 'Redeem a digital gift card safely.'], 'gaming-regions' => ['Gaming region guide', 'Why game codes are locked to regions and how to choose the right one.'], 'activate-digital-product' => ['Activate a digital product', 'How to activate software licences and subscriptions.']] as $s => $m) {
    $add('/guides/' . $s, 'public/guide', $m[0], $m[1], ['vars' => ['guide' => $s], 'group' => 'Content']);
}
$add('/newsroom', 'public/newsroom', 'Newsroom', 'NESVRA press releases, media coverage and press resources.', ['group' => 'Newsroom']);
$add('/newsroom/press-releases', 'public/press-list', 'Press releases', 'All NESVRA press releases.', ['group' => 'Newsroom']);
$add('/newsroom/press-releases/{slug}', 'public/article', 'Press release', 'NESVRA press release.', ['vars' => ['type' => 'press'], 'group' => 'Newsroom', 'template' => true]);
$add('/newsroom/in-the-press', 'public/in-the-press', 'NESVRA in the Press', 'Independent media coverage of NESVRA. Only verified coverage is listed.', ['group' => 'Newsroom']);
$add('/newsroom/media-directory', 'public/media-directory', 'Media resources', 'Brand assets and resources for journalists.', ['group' => 'Newsroom']);
$add('/newsroom/media-enquiries', 'public/media-enquiries', 'Media enquiries', 'Contact the NESVRA press team.', ['group' => 'Newsroom']);
$add('/newsroom/submit', 'public/media-enquiries', 'Media submission', 'Submit coverage, an interview request or a correction.', ['vars' => ['submit' => true], 'group' => 'Newsroom']);

/* ---------- Help ---------- */
$add('/help', 'public/help', 'Help Centre', 'Answers about orders, payments, delivery, accounts and every NESVRA service.', ['group' => 'Help']);
$add('/faqs', 'public/faqs', 'Frequently asked questions', 'Quick answers to common questions about NESVRA.', ['group' => 'Help']);
$add('/faqs/{slug}', 'public/faqs', 'FAQ', 'Frequently asked questions.', ['group' => 'Help', 'template' => true]);
$add('/support', 'public/support', 'Contact support', 'Get help from Rihana or the NESVRA support team.', ['group' => 'Help']);
$add('/support/new', 'public/support-new', 'Submit a support request', 'Tell us what happened and we will help.', ['group' => 'Help']);
$add('/support/report-problem', 'public/support-new', 'Report a problem', 'Report a bug, a security concern or a problem with the site.', ['vars' => ['problem' => true], 'group' => 'Help']);
$add('/support/ticket/{ref}', 'public/ticket', 'Support ticket', 'Track your support ticket.', ['group' => 'Help', 'robots' => 'noindex', 'template' => true]);
foreach (['payments' => 'Payment help', 'wallet' => 'Wallet help', 'account' => 'Account help', 'refunds' => 'Refund help', 'delivery' => 'Digital delivery help', 'recharge-recipient' => 'Recharge recipient help', 'recharge-status' => 'Recharge status help'] as $s => $t) {
    $add('/help/' . $s, 'public/help-topic', $t, $t . ' from the NESVRA Help Centre.', ['vars' => ['topic' => $s], 'group' => 'Help']);
}

/* ---------- Legal ---------- */
foreach (['terms', 'privacy', 'cookies', 'refunds', 'digital-delivery', 'acceptable-use', 'payments', 'wallet', 'agent-terms', 'merchant-terms', 'corporate-terms', 'api-terms', 'travel', 'esim', 'complaints'] as $s) {
    $add('/legal/' . $s, 'public/legal', 'Legal', 'NESVRA legal document.', ['vars' => ['doc' => $s], 'group' => 'Legal']);
}
$add('/cookie-settings', 'public/cookie-settings', 'Cookie preferences', 'Choose which cookies NESVRA may use on this device.', ['group' => 'Legal']);

/* ---------- Authentication and onboarding ---------- */
foreach ([
    '/login' => ['Sign in', 'Sign in to your NESVRA account.', 'login'], '/register' => ['Create your account', 'Create a NESVRA account in a few steps.', 'register'],
    '/register/account-type' => ['Choose account type', 'Customer, agent, merchant, corporate or developer.', 'account-type'], '/verify-email' => ['Verify your email', 'Confirm your email address.', 'verify-email'],
    '/verify-phone' => ['Verify your phone', 'Confirm your phone number.', 'verify-phone'], '/verify-code' => ['Enter your code', 'Enter the one-time code we sent you.', 'verify-code'],
    '/forgot-password' => ['Forgot password', 'Reset your password.', 'forgot'], '/reset-password' => ['Choose a new password', 'Set a new password.', 'reset'],
    '/two-factor' => ['Two-step verification', 'Confirm it is you.', 'two-factor'], '/two-factor/recovery' => ['Use a recovery code', 'Sign in with a recovery code.', 'recovery'],
    '/security/devices' => ['Trusted devices and passkeys', 'Manage devices and passkeys.', 'devices'], '/login/challenge' => ['Extra security check', 'We need to confirm this sign-in.', 'challenge'],
    '/session-expired' => ['Session expired', 'You were signed out to keep your account safe.', 'expired'], '/account/restricted' => ['Account restricted', 'Your account has limited access.', 'restricted'],
    '/account/close' => ['Close your account', 'Request account closure.', 'close'], '/auth/link' => ['Link your account', 'Link a social sign-in to your NESVRA account.', 'link'],
] as $p => $m) {
    $add($p, 'auth/auth', $m[0], $m[1], ['vars' => ['screen' => $m[2]], 'layout' => 'auth', 'env' => 'auth', 'group' => 'Authentication', 'robots' => 'noindex,follow']);
}
$onboarding = require NESVRA_APP . '/data/onboarding.php';
foreach ($onboarding as $flow => $f) {
    foreach ($f['steps'] as $i => $st) {
        $add($st[0], 'auth/onboarding', $f['name'] . ': ' . $st[1], $st[2] ?? ($f['name'] . ' step ' . ($i + 1)), ['vars' => ['flow' => $flow, 'step' => $i], 'layout' => 'auth', 'env' => 'auth', 'group' => 'Onboarding', 'robots' => 'noindex,follow']);
    }
}

/* ---------- Workspaces (generated) ---------- */
$workspaces = require NESVRA_APP . '/data/workspaces.php';
foreach ($workspaces as $envKey => $env) {
    foreach ($env['groups'] as $group => $items) {
        foreach ($items as $it) {
            [$slug, $label, $ic, $opt] = $it;
            $path = rtrim($env['base'] . '/' . $slug, '/');
            if ($path === '') $path = '/';
            $R[$path] = ['path' => $path, 'view' => 'workspace/page', 'title' => $label . ($slug === '' ? '' : ' · ' . $env['short']), 'desc' => $opt['desc'] ?? '', 'layout' => 'workspace', 'env' => $envKey, 'group' => $env['name'], 'section' => $group,
                'vars' => ['ws' => $envKey, 'item' => ['slug' => $slug, 'label' => $label, 'icon' => $ic] + $opt], 'robots' => 'noindex,nofollow'];
            if (($opt['kind'] ?? '') === 'table' && empty($opt['no_detail'])) {
                $R[$path . '/{id}'] = ['path' => $path . '/{id}', 'view' => 'workspace/detail', 'title' => 'Record · ' . $label, 'desc' => 'Record detail', 'layout' => 'workspace', 'env' => $envKey, 'group' => $env['name'], 'template' => true,
                    'vars' => ['ws' => $envKey, 'item' => ['slug' => $slug, 'label' => $label, 'icon' => $ic] + $opt], 'robots' => 'noindex,nofollow'];
            }
        }
    }
}

// Renamed workspace pages keep their old URLs working.
$redirect('/admin/demo-access', '/admin/app-links');

return $R;
