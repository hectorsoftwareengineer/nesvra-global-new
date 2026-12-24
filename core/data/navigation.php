<?php
/**
 * Public navigation: header menus, footer columns and quick categories. Every link resolves to a registered route.
 * Link format: [label, path, icon, short description (menus only), module key (optional, hides the link when the module is off)]
 * Administrators reorder and relabel these from /admin/cms/navigation; overrides apply on top of this file.
 */
return [
    'menus' => [
        'shop' => ['label' => 'nav.shop', 'type' => 'mega', 'match' => ['/marketplace', '/gift-cards', '/airtime', '/mobile-data', '/gaming', '/digital-products', '/bills', '/deals', '/esim'], 'cols' => [
            'Connectivity' => [
                ['Travel eSIM', '/esim', 'sim-card-2-line', 'Country, regional and global data plans', 'esim'],
                ['International airtime', '/airtime', 'smartphone-line', 'Top up any supported phone, at home or abroad', 'airtime'],
                ['Mobile data bundles', '/mobile-data', 'wifi-line', 'Data plans by allowance and validity', 'mobile_data'],
                ['Bulk recharge', '/airtime/bulk', 'stack-line', 'Recharge many numbers from one CSV', 'airtime'],
            ],
            'Gift cards and gaming' => [
                ['Gift cards', '/gift-cards', 'gift-2-line', 'Shopping, streaming, dining and travel brands', 'gift_cards'],
                ['Gaming', '/gaming', 'gamepad-line', 'Console, PC and mobile credits and keys', 'gaming'],
                ['Brand directory', '/gift-cards/brands', 'bookmark-3-line', 'Every brand, with where it works', 'gift_cards'],
                ['Gaming region guide', '/guides/gaming-regions', 'map-2-line', 'Pick the right region before you buy', 'gaming'],
            ],
            'Software, bills and more' => [
                ['Software and subscriptions', '/digital-products', 'apps-2-line', 'Licences, memberships and activation codes', 'digital_products'],
                ['Pay bills', '/bills', 'bill-line', 'Electricity, TV, internet and water', 'utilities'],
                ['Deals and offers', '/deals', 'price-tag-3-line', 'Current promotions with clear terms', ''],
                ['Whole marketplace', '/marketplace', 'store-3-line', 'Browse every category in one place', ''],
            ],
        ], 'feature' => ['Land connected', 'Install an eSIM before you fly and switch it on when you arrive. No roaming surprises.', '/esim', 'Shop eSIM plans', 'cat-esim', 'sim-card-2-line']],
        'travel' => ['label' => 'nav.travel', 'type' => 'mega', 'module' => 'travel', 'match' => ['/travel', '/flights', '/hotels'], 'cols' => [
            'Book' => [
                ['Flights', '/flights', 'plane-line', 'One-way, return and multi-city', 'travel'],
                ['Hotels', '/hotels', 'hotel-line', 'Rooms with clear cancellation rules', 'travel'],
                ['Plan a trip', '/travel', 'suitcase-3-line', 'Flights, stays and connectivity together', 'travel'],
            ],
            'Travel extras' => [
                ['Travel eSIM', '/esim', 'sim-card-2-line', 'Data for your destination', 'esim'],
                ['Travel gift cards', '/gift-cards/travel', 'gift-2-line', 'Gifts for the traveller in your life', 'gift_cards'],
                ['Device compatibility', '/esim/compatibility', 'smartphone-line', 'Check your phone supports eSIM', 'esim'],
            ],
            'Help' => [
                ['Travel help and policies', '/travel/help', 'question-line', 'Changes, cancellations and refunds', ''],
                ['Travel terms', '/legal/travel', 'file-list-3-line', 'The rules for bookings', ''],
            ],
        ], 'feature' => ['Plan the whole trip', 'Search flights and hotels, then add an eSIM so you are online the moment you land.', '/travel', 'Explore travel', 'cat-travel', 'plane-line']],
        'business' => ['label' => 'nav.business', 'type' => 'mega', 'match' => ['/business'], 'cols' => [
            'Sell with NESVRA' => [
                ['Become an agent', '/business/agents', 'user-star-line', 'Earn commission on every sale', ''],
                ['Become a merchant', '/business/merchants', 'store-2-line', 'Add digital products to your store or app', ''],
                ['Affiliate programme', '/business/affiliate', 'links-line', 'Earn by recommending NESVRA', ''],
            ],
            'For organisations' => [
                ['Corporate solutions', '/business/corporate', 'building-2-line', 'Budgets, approvals and bulk orders', ''],
                ['Bulk purchasing', '/business/bulk-purchasing', 'stack-line', 'Gift cards, airtime and data at scale', ''],
                ['Employee rewards', '/business/rewards', 'award-line', 'Recognise teams with instant rewards', ''],
            ],
            'Platform' => [
                ['White-label services', '/business/white-label', 'paint-brush-line', 'Your own branded digital store', ''],
                ['Partner programme', '/business/partners', 'shake-hands-line', 'Supply, distribution and technology', ''],
                ['Developer API', '/developers', 'code-s-slash-line', 'Catalogue, orders and webhooks', ''],
            ],
        ], 'feature' => ['Grow with NESVRA', 'Agents, merchants, corporate buyers and partners on one platform with one catalogue.', '/business/contact', 'Talk to our team', 'cat-wallet', 'briefcase-4-line']],
        'developers' => ['label' => 'nav.developers', 'type' => 'mega', 'match' => ['/developers'], 'cols' => [
            'Start building' => [
                ['Developer overview', '/developers', 'code-s-slash-line', 'What you can build with NESVRA', ''],
                ['Getting started', '/developers/getting-started', 'rocket-line', 'From sign-up to your first sandbox order', ''],
                ['Authentication', '/developers/authentication', 'key-2-line', 'Keys, scopes and request signing', ''],
            ],
            'Reference' => [
                ['API reference', '/developers/reference', 'book-open-line', 'Endpoints, parameters and responses', ''],
                ['Webhooks', '/developers/webhooks', 'webhook-line', 'Receive and verify events', ''],
                ['Errors and rate limits', '/developers/errors', 'error-warning-line', 'Codes, retries and limits', ''],
            ],
            'Tools' => [
                ['Sandbox', '/developers/sandbox', 'flask-line', 'Test numbers and outcomes', ''],
                ['SDKs and examples', '/developers/sdks', 'terminal-box-line', 'Code for common languages', ''],
                ['API status', '/developers/status', 'pulse-line', 'Component status and incidents', ''],
            ],
        ], 'feature' => ['Ship in days, not months', 'One integration for gift cards, recharge, eSIM and more, with signed webhooks and idempotent orders.', '/developer', 'Open developer workspace', 'cat-digital', 'terminal-window-line']],
        'resources' => ['label' => 'nav.resources', 'type' => 'mega', 'match' => ['/help', '/knowledge', '/blog', '/guides', '/faqs', '/newsroom', '/support'], 'cols' => [
            'Get help' => [
                ['Help Centre', '/help', 'question-line', 'Orders, payments, delivery and accounts', ''],
                ['Frequently asked questions', '/faqs', 'questionnaire-line', 'Quick answers', ''],
                ['Contact support', '/support', 'customer-service-2-line', 'Rihana or a person', ''],
                ['Track an order', '/track-order', 'truck-line', 'Status with your reference', ''],
            ],
            'Learn' => [
                ['Knowledge Centre', '/knowledge', 'book-2-line', 'Practical guides for every service', ''],
                ['eSIM installation', '/esim/installation', 'install-line', 'iPhone and Android, step by step', ''],
                ['Product guides', '/guides', 'compass-3-line', 'Redeem, activate and install', ''],
                ['Country guides', '/guides/countries', 'earth-line', 'What NESVRA offers where you are', ''],
            ],
            'News' => [
                ['Blog', '/blog', 'article-line', 'Guides and stories', ''],
                ['Newsroom', '/newsroom', 'newspaper-line', 'Press releases and media', ''],
                ['Service status', '/status', 'pulse-line', 'Current status of each service', ''],
            ],
        ], 'feature' => ['Ask Rihana', 'Our assistant answers questions about products, delivery and your account, and hands over to a person when needed.', '/support', 'Get support', 'cat-giftcard', 'robot-2-line']],
    ],
    'company' => [['About NESVRA', '/about'], ['How NESVRA works', '/how-it-works'], ['Our services', '/services'], ['Countries and coverage', '/countries'], ['Security', '/security'], ['Partnerships', '/partnerships'], ['Careers', '/careers'], ['Contact', '/contact']],
    'topbar' => [['Help Centre', '/help', 'question-line'], ['Track an order', '/track-order', 'truck-line'], ['For business', '/business', 'briefcase-4-line'], ['Install the app', '/app-download', 'smartphone-line']],
    'footer' => [
        'foot.company' => [['About NESVRA', '/about'], ['How it works', '/how-it-works'], ['Our services', '/services'], ['Countries and coverage', '/countries'], ['Partnerships', '/partnerships'], ['Careers', '/careers'], ['Newsroom', '/newsroom'], ['Contact', '/contact']],
        'foot.products' => [['Marketplace', '/marketplace'], ['All products', '/marketplace/products'], ['Deals and offers', '/deals'], ['Pay bills', '/bills'], ['Compare eSIM plans', '/compare'], ['Install the app', '/app-download']],
        'foot.connectivity' => [['Travel eSIM', '/esim'], ['Country eSIM', '/esim/countries'], ['Regional eSIM', '/esim/regions'], ['Global eSIM', '/esim/global'], ['International airtime', '/airtime/international'], ['Mobile data', '/mobile-data']],
        'foot.giftcards' => [['Gift cards', '/gift-cards'], ['Brand directory', '/gift-cards/brands'], ['Software and subscriptions', '/digital-products'], ['Activation codes', '/digital-products/activation-codes'], ['Delivery and refunds', '/gift-cards/delivery-and-refunds']],
        'foot.gaming' => [['Gaming', '/gaming'], ['Console', '/gaming/console'], ['PC', '/gaming/pc'], ['Mobile gaming', '/gaming/mobile'], ['Gaming brands', '/gaming/brands'], ['Region guide', '/guides/gaming-regions']],
        'foot.travel' => [['Travel', '/travel'], ['Flights', '/flights'], ['Hotels', '/hotels'], ['Travel help', '/travel/help'], ['Travel terms', '/legal/travel']],
        'foot.business' => [['Business with NESVRA', '/business'], ['Become a merchant', '/business/merchants'], ['Corporate solutions', '/business/corporate'], ['Bulk purchasing', '/business/bulk-purchasing'], ['Employee rewards', '/business/rewards'], ['Business enquiry', '/business/contact']],
        'foot.partners' => [['Become an agent', '/business/agents'], ['Agent programme', '/business/agents/how-it-works'], ['Affiliate programme', '/business/affiliate'], ['Partner programme', '/business/partners'], ['White-label services', '/business/white-label']],
        'foot.developers' => [['Developer overview', '/developers'], ['Getting started', '/developers/getting-started'], ['API reference', '/developers/reference'], ['Webhooks', '/developers/webhooks'], ['Sandbox', '/developers/sandbox'], ['API status', '/developers/status']],
        'foot.help' => [['Help Centre', '/help'], ['FAQs', '/faqs'], ['Contact support', '/support'], ['Track an order', '/track-order'], ['Report a problem', '/support/report-problem'], ['Service status', '/status'], ['Knowledge Centre', '/knowledge'], ['Blog', '/blog']],
        'foot.legal' => [['Terms and conditions', '/legal/terms'], ['Privacy policy', '/legal/privacy'], ['Cookie policy', '/legal/cookies'], ['Cookie preferences', '/cookie-settings'], ['Refund policy', '/legal/refunds'], ['Digital delivery policy', '/legal/digital-delivery'], ['Acceptable use', '/legal/acceptable-use'], ['Complaints', '/legal/complaints'], ['Security', '/security'], ['Accessibility', '/accessibility']],
    ],
    'quick' => [['eSIM', '/esim', 'sim-card-2-line', 'esim', 'esim'], ['Airtime', '/airtime', 'smartphone-line', 'airtime', 'airtime'], ['Data', '/mobile-data', 'wifi-line', 'data', 'mobile_data'], ['Gift cards', '/gift-cards', 'gift-2-line', 'giftcard', 'gift_cards'], ['Gaming', '/gaming', 'gamepad-line', 'gaming', 'gaming'], ['Software', '/digital-products', 'apps-2-line', 'digital', 'digital_products'], ['Flights', '/flights', 'plane-line', 'travel', 'travel'], ['Hotels', '/hotels', 'hotel-line', 'travel', 'travel'], ['Bills', '/bills', 'bill-line', 'bills', 'utilities'], ['Deals', '/deals', 'price-tag-3-line', 'giftcard', '']],
];
