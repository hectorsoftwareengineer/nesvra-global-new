<?php
/**
 * Homepage: a conversion journey from "what is NESVRA" to "start now".
 * Every section has data-home-section so administrators can hide, reorder and edit it from /admin/cms/homepage.
 */
$D = $GLOBALS['NV_DATA'];
$nav = require NESVRA_APP . '/data/navigation.php';
$pins = require NESVRA_APP . '/data/map-pins.php';
$gift = db()->products(['division' => 'gift-cards', 'limit' => 4]);
$gaming = db()->products(['division' => 'gaming', 'limit' => 4]);
$digital = db()->products(['division' => 'digital-products', 'limit' => 4]);
$esimPick = array_filter([db()->esimPlan('europe-10gb-30-days'), db()->esimPlan('usa-5gb-15-days'), db()->esimPlan('global-10gb-60-days'), db()->esimPlan('uae-3gb-7-days')]);
$articles = array_slice(array_values(db()->articles()), 0, 3);
$markets = count($D['countries']);
$from = fn(string $div) => money(min(array_column(db()->products(['division' => $div]), 'price_from') ?: [0]));
$esimFrom = money(min(array_column($D['esim'], 'price')));
$homeFaqs = [
    ['What is NESVRA?', 'NESVRA is a global digital marketplace. You can buy travel eSIMs, international airtime and data, gift cards, game credits, software, bill payments, flights and hotels from one account, and businesses can sell or integrate the same catalogue.'],
    ['How quickly do I receive what I buy?', 'Digital products are delivered by email and in your account once your payment is confirmed. Most gift card codes, recharges and eSIMs arrive within minutes. Each product page shows its delivery estimate.'],
    ['Which countries does NESVRA serve?', 'NESVRA lists services for ' . $markets . ' markets today, and you can shop from anywhere. Availability differs by product and country, and every product shows where it can be used before you buy. See <a href="/countries">countries and coverage</a>.'],
    ['Which currencies can I pay in?', 'You can view prices in several currencies. Converted prices are indicative; the exact amount in your payment currency is shown on the payment step before you pay.'],
    ['Is my account secure?', 'You can protect your account with 2-step verification, passkeys and trusted devices. A verification code is always required before money moves, and card details are handled on the payment provider\'s secure page.'],
    ['What if something goes wrong with an order?', 'If an order fails after payment, it is refunded. If a code does not work, contact support from the order page and we investigate with the supplier. See the <a href="/legal/refunds">refund policy</a>.'],
    ['Can my business use NESVRA?', 'Yes. Agents sell to walk-in customers, merchants add products to their store or app, corporates buy for staff and customers with approvals, developers integrate the API, and partners launch white-label stores.'],
    ['Do I need an account to buy?', 'You can browse without one. An account keeps your codes, receipts, saved numbers and eSIMs in one place and lets you protect purchases with 2-step verification.'],
];
faq_jsonld($homeFaqs);
?>
<!-- 1. Hero -->
<section class="home-hero" data-home-section="hero">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="container hero-grid2">
    <div class="hero-copy">
      <span class="pill-label"><span class="dot"><?= icon('global-line') ?></span><span data-cms-home="hero_badge"><?= e(tt('home.badge', 'The global marketplace for digital essentials')) ?></span></span>
      <h1 data-cms-home="hero_title"><?= e(tt('home.title', 'eSIMs, airtime, gift cards and more, for anyone, anywhere.')) ?></h1>
      <p class="lead" data-cms-home="hero_lead"><?= e(tt('home.lead', 'NESVRA is one account for the digital things modern life runs on: travel data, top-ups for family abroad, gifts, games, software, bills and trips. Pay once, receive it in minutes.')) ?></p>
      <div class="hero-ctas">
        <a class="btn btn-primary btn-lg" href="<?= url('/marketplace') ?>"><?= e(tt('home.cta_shop', 'Start shopping')) ?><?= icon('arrow-right-line', 'flip-rtl') ?></a>
        <a class="btn btn-lg btn-light" href="<?= url('/esim') ?>"><?= icon('sim-card-2-line') ?><?= e(tt('home.cta_esim', 'Get a travel eSIM')) ?></a>
      </div>
      <ul class="hero-proof">
        <li><?= icon('flashlight-line') ?><?= e(tt('home.proof1', 'Delivered digitally in minutes')) ?></li>
        <li><?= icon('money-dollar-circle-line') ?><?= e(tt('home.proof2', 'Full price shown before you pay')) ?></li>
        <li><?= icon('shield-keyhole-line') ?><?= e(tt('home.proof3', 'Protected by 2-step verification')) ?></li>
      </ul>
      <p class="hero-biz"><?= e(tt('home.biz_q', 'Running a business?')) ?> <a href="<?= url('/business') ?>"><?= e(tt('home.biz_a', 'Sell, distribute or integrate NESVRA')) ?> <?= icon('arrow-right-line', 'flip-rtl') ?></a></p>
    </div>
    <div class="hero-visual">
      <?php partial('mock-phone', ['screen' => 'home']); ?>
      <div class="float-chip fc-a"><span class="bg-esim"><?= icon('sim-card-2-line') ?></span><div><small>eSIM ready</small><b>Europe 10 GB</b></div></div>
      <div class="float-chip fc-b"><span class="bg-airtime"><?= icon('smartphone-line') ?></span><div><small>Airtime to +233</small><b><?= money(10) ?> sent</b></div></div>
      <div class="float-chip fc-c"><span class="bg-giftcard"><?= icon('gift-2-line') ?></span><div><small>Gift for Amina</small><b>Delivered</b></div></div>
    </div>
  </div>
</section>

<!-- 2. Positioning: who it is for -->
<section class="audience-strip" data-home-section="audience" aria-label="<?= e(tt('home.who', 'Who uses NESVRA')) ?>">
  <div class="container"><span class="as-label"><?= e(tt('home.who', 'Who uses NESVRA')) ?></span>
    <ul><?php foreach ([['suitcase-3-line', 'Travellers'], ['parent-line', 'Families abroad'], ['gamepad-line', 'Gamers'], ['shopping-bag-3-line', 'Gift givers'], ['store-2-line', 'Agents and shops'], ['building-2-line', 'Companies'], ['code-s-slash-line', 'Developers']] as $a): ?><li><?= icon($a[0]) ?><?= e($a[1]) ?></li><?php endforeach; ?></ul></div>
</section>

<!-- 3. Primary conversion: quick buy -->
<section class="section-sm" data-home-section="quickbuy">
  <div class="container"><div class="quickbuy card">
    <div class="qb-tabs" role="tablist" aria-label="<?= e(tt('home.qb', 'Buy in seconds')) ?>">
      <button role="tab" id="qb-t1" aria-controls="qb-p1" aria-selected="true" tabindex="0"><?= icon('smartphone-line') ?>Airtime</button>
      <button role="tab" id="qb-t2" aria-controls="qb-p2" aria-selected="false" tabindex="-1" data-module="esim"><?= icon('sim-card-2-line') ?>eSIM</button>
      <button role="tab" id="qb-t3" aria-controls="qb-p3" aria-selected="false" tabindex="-1"><?= icon('gift-2-line') ?>Gift cards</button>
      <button role="tab" id="qb-t4" aria-controls="qb-p4" aria-selected="false" tabindex="-1"><?= icon('bill-line') ?>Bills</button>
    </div>
    <div class="qb-panel" role="tabpanel" id="qb-p1" aria-labelledby="qb-t1"><div class="qb-grid"><div><h2><?= e(tt('home.qb_air', 'Top up a phone in under a minute')) ?></h2><p class="muted">Enter the number, confirm the suggested network and choose an amount. You see the exact price first.</p></div><div><?php partial('recharge-widget', ['mode' => 'airtime', 'compact' => true]); ?></div></div></div>
    <div class="qb-panel" role="tabpanel" id="qb-p2" aria-labelledby="qb-t2" hidden><div class="qb-grid"><div><h2>Where are you travelling?</h2><p class="muted">Pick a destination to see country, regional and global plans from <?= $esimFrom ?>.</p></div><form class="qb-search" action="<?= url('/search') ?>" role="search"><?= route_field('/search') ?><div class="search-field search-xl"><?= icon('map-pin-line') ?><label class="sr-only" for="qb-esim">Destination</label><input id="qb-esim" name="q" placeholder="Country or region, for example Japan" data-search></div><div class="flex wrap gap-8 mt-16"><?php foreach (['FR' => 'France', 'US' => 'United States', 'AE' => 'UAE', 'GB' => 'United Kingdom', 'JP' => 'Japan'] as $cc => $n): ?><a class="chip" href="<?= url('/esim/country/' . strtolower($cc)) ?>"><?= flag($cc, 16) ?> <?= e($n) ?></a><?php endforeach; ?><a class="chip" href="<?= url('/esim/regions') ?>">Regional plans</a></div></form></div></div>
    <div class="qb-panel" role="tabpanel" id="qb-p3" aria-labelledby="qb-t3" hidden><div class="qb-grid"><div><h2>Send a gift that arrives today</h2><p class="muted">Choose a category, then a brand and value. Add a message and we deliver it by email.</p></div><div class="qb-cats"><?php foreach ($D['divisions']['gift-cards']['subs'] as $s => $l): ?><a class="chip" href="<?= url('/gift-cards/' . $s) ?>"><?= e($l) ?></a><?php endforeach; ?></div></div></div>
    <div class="qb-panel" role="tabpanel" id="qb-p4" aria-labelledby="qb-t4" hidden><div class="qb-grid"><div><h2>Pay a household bill</h2><p class="muted">Electricity, TV, internet and water in Nigeria, Ghana, Kenya and South Africa. We confirm the account name before you pay.</p></div><div class="qb-cats"><?php foreach ($D['billCategories'] as $s => $c): ?><a class="chip" href="<?= url('/bills/' . $s) ?>"><?= icon($c['icon']) ?> <?= e($c['name']) ?></a><?php endforeach; ?></div></div></div>
  </div></div>
</section>

<!-- 4. Product and service overview -->
<section class="section" data-home-section="services">
  <div class="container">
    <div class="sec-head center"><div><div class="eyebrow"><?= e(tt('home.svc_eye', 'One account, everything digital')) ?></div><h2><?= e(tt('home.svc_title', 'What you can do with NESVRA')) ?></h2><p><?= e(tt('home.svc_lead', 'Eight services in one checkout, with every receipt and code kept together.')) ?></p></div></div>
    <div class="svc-grid">
      <?php foreach ([
        ['esim', 'sim-card-2-line', 'Travel eSIM', 'Data plans you install before you fly.', '/esim', 'From ' . $esimFrom, 'esim'],
        ['airtime', 'smartphone-line', 'Airtime and data', 'Top up any supported phone, at home or abroad.', '/airtime', 'Any amount', 'airtime'],
        ['giftcard', 'gift-2-line', 'Gift cards', 'Shopping, streaming, dining and travel brands.', '/gift-cards', 'From ' . $from('gift-cards'), 'gift_cards'],
        ['gaming', 'gamepad-line', 'Gaming', 'Credits, keys and memberships for every platform.', '/gaming', 'From ' . $from('gaming'), 'gaming'],
        ['digital', 'apps-2-line', 'Software and subscriptions', 'Licences and memberships with clear activation.', '/digital-products', 'From ' . $from('digital-products'), 'digital_products'],
        ['travel', 'plane-line', 'Flights and hotels', 'Search, compare and book your trip.', '/travel', 'Fares re-checked', 'travel'],
        ['bills', 'bill-line', 'Bill payments', 'Electricity, TV, internet and water.', '/bills', '4 countries', 'utilities'],
        ['wallet', 'wallet-3-line', 'NESVRA wallet', 'Balances and faster checkout where licensed.', '/help/wallet', 'Where available', 'wallet'],
      ] as $s): ?>
      <a class="svc-card" href="<?= url($s[4]) ?>" data-module="<?= e($s[6]) ?>"><span class="svc-ico bg-<?= e($s[0]) ?>"><?= icon($s[1]) ?></span><h3><?= e($s[2]) ?></h3><p><?= e($s[3]) ?></p><span class="svc-meta"><?= e($s[5]) ?><?= icon('arrow-right-line', 'flip-rtl') ?></span></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Global coverage -->
<section class="section coverage-band" data-home-section="coverage">
  <div class="container coverage-grid">
    <div>
      <div class="eyebrow e-light"><?= icon('earth-line') ?> <?= e(tt('home.cov_eye', 'Global coverage')) ?></div>
      <h2><?= e(tt('home.cov_title', 'Shop from anywhere. Send to the people you care about.')) ?></h2>
      <p class="lead"><?= e(tt('home.cov_lead', 'NESVRA lists services in markets across Africa, Europe, the Americas, the Middle East and Asia Pacific, and you can browse from any country. Every product shows where it can be used before you buy.')) ?></p>
      <div class="cov-stats"><div><b><?= $markets ?></b><span>markets with local services</span></div><div><b><?= count($D['world']) ?></b><span>countries in our directory</span></div><div><b><?= count(currencies()) ?></b><span>display currencies</span></div><div><b><?= count(cfg('locale.languages')) ?></b><span>languages</span></div></div>
      <a class="btn btn-white" href="<?= url('/countries') ?>"><?= e(tt('home.cov_cta', 'See countries and coverage')) ?></a>
    </div>
    <div class="world-map" role="img" aria-label="Map of the markets where NESVRA lists services">
      <img src="<?= e(asset('img/illustrations/world-dots.svg')) ?>" alt="" width="1000" height="480" loading="lazy">
      <?php foreach ($pins as $cc => $p): if (!isset($D['countries'][$cc])) continue; ?><a class="map-pin" style="left:<?= $p[0] ?>%;top:<?= $p[1] ?>%" href="<?= url('/marketplace/countries/' . strtolower($cc)) ?>"><span class="sr-only"><?= e($D['countries'][$cc]['name']) ?></span><em><?= e($D['countries'][$cc]['name']) ?></em></a><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. eSIM showcase -->
<section class="section section-white" data-home-section="esim" data-module="esim">
  <div class="container">
    <div class="split-head"><div><div class="eyebrow e-cyan"><?= icon('sim-card-2-line') ?> eSIM</div><h2><?= e(tt('home.esim_title', 'Land connected, skip the roaming bill')) ?></h2><p class="lead">Install a prepaid data plan before you fly and switch it on when you land. Your usual number keeps working for calls and texts.</p></div>
      <ol class="mini-steps"><li><b>1</b>Check your phone</li><li><b>2</b>Choose a plan</li><li><b>3</b>Install on Wi-Fi</li><li><b>4</b>Switch on when you land</li></ol></div>
    <div class="grid g-4 mt-24"><?php foreach ($esimPick as $p) echo esim_card($p); ?></div>
    <div class="flex wrap gap-12 mt-24"><a class="btn btn-primary" href="<?= url('/esim') ?>">Explore eSIM plans</a><a class="btn" href="<?= url('/esim/compatibility') ?>"><?= icon('smartphone-line') ?>Check my phone</a><a class="btn btn-ghost" href="<?= url('/esim/installation') ?>">Installation guide</a></div>
    <div class="compare-bar" data-compare-bar hidden style="position:sticky;bottom:16px;margin-top:16px;z-index:20"><div class="card card-pad flex items-center justify-between"><span><strong data-compare-n>0</strong> plans selected</span><a class="btn btn-primary btn-sm" href="<?= url('/compare') ?>" data-compare-go>Compare</a></div></div>
  </div>
</section>

<!-- 7. Airtime and mobile data -->
<section class="section" data-home-section="airtime" data-module="airtime">
  <div class="container grid g-2 items-center" style="gap:48px">
    <div>
      <div class="eyebrow e-emerald"><?= icon('smartphone-line') ?> Airtime and data</div>
      <h2><?= e(tt('home.air_title', 'Keep family connected, wherever they live')) ?></h2>
      <p class="lead">Send airtime or a data bundle to a phone in another country in under a minute. Save numbers you top up often, or schedule monthly recharges.</p>
      <ul class="check-list"><li>Network suggested from the number, for you to confirm</li><li>See what you pay and what they receive</li><li>Recharge many numbers at once from a CSV</li></ul>
      <div class="flex wrap gap-12 mt-16"><a class="btn btn-primary" href="<?= url('/airtime') ?>">Send airtime</a><a class="btn" href="<?= url('/mobile-data') ?>">Buy data</a></div>
    </div>
    <div class="grid g-2">
      <?php $tones = ['tone-pink', 'tone-mint', 'tone-sky', 'tone-lilac']; foreach ([['Kora Mobile', 'NG', 2], ['NovaTel Ghana', 'GH', 3], ['Savanna Mobile', 'KE', 1], ['Protea Mobile', 'ZA', 4]] as $i => $b): $bd = $D['dataBundles'][$b[2]] ?? null; if (!$bd) continue; ?>
      <a class="plan-card <?= $tones[$i] ?>" href="<?= url('/mobile-data/country/' . strtolower($b[1])) ?>" style="color:var(--navy);text-decoration:none">
        <div class="plan-top"><span class="plan-name"><span class="plan-ico"><?= icon('signal-tower-line') ?></span><?= e($b[0]) ?></span><?= flag($b[1], 20) ?></div>
        <div class="flex justify-between items-end"><div><div class="plan-alloc"><?= (int) $bd[1] ?> GB</div><div class="plan-val"><?= (int) $bd[2] ?> days</div></div><div class="plan-price"><?= money($bd[3]) ?></div></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. Gift cards -->
<section class="section section-white" data-home-section="giftcards" data-module="gift_cards">
  <div class="container">
    <?= section_head(tt('home.gift_title', 'Gifts that arrive in minutes'), 'Every card shows where it can be used before you buy, so the gift works when it arrives.', url('/gift-cards'), 'All gift cards', 'Gift cards', 'e-pink') ?>
    <div class="grid g-4"><?php foreach ($gift as $p) echo product_card($p); ?></div>
  </div>
</section>

<!-- 9. Gaming -->
<section class="section gaming-band" data-home-section="gaming" data-module="gaming">
  <div class="container">
    <div class="sec-head"><div><div class="eyebrow" style="color:#C7A6FF"><?= icon('gamepad-line') ?> Gaming</div><h2 style="color:#fff"><?= e(tt('home.game_title', 'Credits and keys, matched to your region')) ?></h2><p style="color:#C9C2EC">Console, PC and mobile credits, activation keys and memberships. The region is on every product, so the code works on your account.</p></div><a class="btn btn-white btn-sm" href="<?= url('/gaming') ?>">Explore gaming <?= icon('arrow-right-line', 'flip-rtl') ?></a></div>
    <div class="grid g-4"><?php foreach ($gaming as $p) echo product_card($p); ?></div>
  </div>
</section>

<!-- 10. Software and subscriptions -->
<section class="section" data-home-section="software" data-module="digital_products">
  <div class="container">
    <?= section_head(tt('home.soft_title', 'Software and subscriptions, paid your way'), 'Licences, productivity and design tools, education and memberships, priced in your currency with activation steps included.', url('/digital-products'), 'All software', 'Software', '') ?>
    <div class="grid g-4"><?php foreach ($digital as $p) echo product_card($p); ?></div>
  </div>
</section>

<!-- 11. Travel -->
<section class="section section-white" data-home-section="travel" data-module="travel">
  <div class="container grid g-2 items-start" style="gap:40px">
    <div><div class="eyebrow e-cyan"><?= icon('plane-line') ?> Travel</div><h2><?= e(tt('home.travel_title', 'Plan the whole trip in one place')) ?></h2><p class="lead">Search flights and hotels, see baggage and cancellation rules up front, then add an eSIM so you are online the moment you land.</p>
      <div class="media-frame mt-16"><img src="<?= e(asset('img/media/in-flight.webp')) ?>" alt="A traveller relaxing in an aircraft seat with a tablet" width="700" height="875" loading="lazy" style="max-height:360px;width:100%;object-fit:cover"></div></div>
    <div class="card card-pad-lg"><div class="seg-tabs" role="tablist" aria-label="Travel search"><button role="tab" id="tv-t1" aria-controls="tv-p1" aria-selected="true"><?= icon('plane-line') ?> Flights</button><button role="tab" id="tv-t2" aria-controls="tv-p2" aria-selected="false" tabindex="-1"><?= icon('hotel-line') ?> Hotels</button></div>
      <div role="tabpanel" id="tv-p1" aria-labelledby="tv-t1" class="mt-16"><?php partial('flight-form', ['compact' => true]); ?></div>
      <div role="tabpanel" id="tv-p2" aria-labelledby="tv-t2" class="mt-16" hidden><?php partial('hotel-form', ['compact' => true]); ?></div></div>
  </div>
</section>

<!-- 12. Bills -->
<section class="section" data-home-section="bills" data-module="utilities">
  <div class="container">
    <?= section_head(tt('home.bills_title', 'Pay household bills without the queue'), 'We confirm the account name with the biller before you pay, and you get a token or receipt every time.', url('/bills'), 'Pay bills', 'Bills', '') ?>
    <div class="grid g-5"><?php foreach ($D['billCategories'] as $s => $c): ?><a class="card card-hover feature-card text-center" href="<?= url('/bills/' . $s) ?>" style="text-decoration:none"><span class="icon-bubble ib-yellow center-x"><?= icon($c['icon']) ?></span><h3 style="font-size:1rem"><?= e($c['name']) ?></h3></a><?php endforeach; ?></div>
  </div>
</section>

<!-- 13. Use cases -->
<section class="section section-white" data-home-section="usecases">
  <div class="container">
    <div class="sec-head center"><div><div class="eyebrow"><?= e(tt('home.uc_eye', 'Real situations')) ?></div><h2><?= e(tt('home.uc_title', 'Made for the moments that matter')) ?></h2></div></div>
    <div class="usecase-grid">
      <?php foreach ([
        ['happy-traveller.webp', 'A traveller', 'Lands in Paris with maps and messages working before passport control, on an eSIM installed the night before.', '/esim', 'Travel eSIM'],
        ['happy-customer.webp', 'A daughter in London', 'Tops up her mother\'s phone in Accra on the first of every month, with the network checked before she pays.', '/airtime/international', 'International airtime'],
        ['cta-wide.webp', 'A team lead', 'Sends 40 gift cards after a record quarter, approved by finance and delivered by email the same day.', '/business/corporate', 'Corporate rewards'],
      ] as $u): ?>
      <article class="usecase"><img src="<?= e(asset('img/media/' . $u[0])) ?>" alt="" loading="lazy" width="600" height="340"><div><h3><?= e($u[1]) ?></h3><p><?= e($u[2]) ?></p><a class="link-arrow" href="<?= url($u[3]) ?>"><?= e($u[4]) ?> <?= icon('arrow-right-line', 'flip-rtl') ?></a></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 14. Consumer benefits -->
<section class="section" data-home-section="benefits">
  <div class="container">
    <div class="sec-head center"><div><h2><?= e(tt('home.ben_title', 'Why people choose NESVRA')) ?></h2></div></div>
    <div class="benefit-grid">
      <?php foreach ([
        ['flashlight-line', 'Fast digital delivery', 'Codes, recharges and eSIMs arrive by email and in your account once payment is confirmed.'],
        ['price-tag-3-line', 'No surprises', 'The full price, any fee and the region are shown before you pay.'],
        ['earth-line', 'Built for cross-border life', 'Buy for people in other countries, in the currency you choose to view.'],
        ['archive-drawer-line', 'Everything in one place', 'Orders, codes, receipts, eSIMs and saved numbers in one account.'],
        ['shield-keyhole-line', 'Security you control', '2-step verification, passkeys, trusted devices and sign-in alerts.'],
        ['customer-service-2-line', 'Help when you need it', 'Rihana answers instantly and hands over to a person when needed.'],
      ] as $b): ?><div class="benefit"><span class="icon-bubble ib-purple"><?= icon($b[0]) ?></span><h3><?= e($b[1]) ?></h3><p><?= e($b[2]) ?></p></div><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 15. Business and merchants -->
<section class="section biz-band" data-home-section="merchants">
  <div class="container grid g-2 items-center" style="gap:56px">
    <div>
      <div class="eyebrow e-light"><?= icon('store-2-line') ?> For merchants</div>
      <h2><?= e(tt('home.mer_title', 'Add digital products to your store, app or website')) ?></h2>
      <p class="lead">One catalogue and one balance for gift cards, recharge, eSIM and more. Order from the portal, in bulk or through the API, and track settlement in one place.</p>
      <ul class="check-list light"><li>Wholesale pricing with your margin per product</li><li>Signed webhooks and idempotent orders</li><li>Team roles, key rotation and IP allowlists</li></ul>
      <div class="flex wrap gap-12 mt-16"><a class="btn btn-white" href="<?= url('/business/merchants') ?>">Become a merchant</a><a class="btn btn-outline-white" href="<?= url('/business') ?>">All business solutions</a></div>
    </div>
    <?php partial('mock-dashboard', ['kind' => 'merchant']); ?>
  </div>
</section>

<!-- 16. Agents -->
<section class="section section-white" data-home-section="agents">
  <div class="container grid g-2 items-center" style="gap:56px">
    <?php partial('mock-dashboard', ['kind' => 'agent']); ?>
    <div>
      <div class="eyebrow e-emerald"><?= icon('user-star-line') ?> For agents and resellers</div>
      <h2><?= e(tt('home.agent_title', 'Earn commission selling what your community needs')) ?></h2>
      <p class="lead">Sell airtime, data, gift cards, eSIMs and bill payments to walk-in customers from one workspace, with one float and commission you can see on every sale.</p>
      <div class="mini-cards"><div><?= icon('flashlight-line') ?><b>Quick sell</b><span>Serve a customer in seconds</span></div><div><?= icon('wallet-3-line') ?><b>One float</b><span>Top up once, sell everything</span></div><div><?= icon('git-branch-line') ?><b>Grow a network</b><span>Branches and sub-agents</span></div></div>
      <a class="btn btn-primary mt-16" href="<?= url('/business/agents') ?>">Become an agent</a>
    </div>
  </div>
</section>

<!-- 17. Corporate -->
<section class="section" data-home-section="corporate">
  <div class="container grid g-2 items-center" style="gap:56px">
    <div>
      <div class="eyebrow"><?= icon('building-2-line') ?> For organisations</div>
      <h2><?= e(tt('home.corp_title', 'Reward people and control spending in one place')) ?></h2>
      <p class="lead">Gift cards, airtime and data for staff, customers and partners, with departments, budgets, approvals and monthly invoices.</p>
      <ul class="check-list"><li>Budgets and limits by department and cost centre</li><li>Approval thresholds with a second approver</li><li>Bulk orders and scheduled gift campaigns</li><li>Spend reports you can export</li></ul>
      <a class="btn btn-primary mt-16" href="<?= url('/business/corporate') ?>">Corporate solutions</a>
    </div>
    <?php partial('mock-dashboard', ['kind' => 'corporate']); ?>
  </div>
</section>

<!-- 18. Developers -->
<section class="section dev-band" data-home-section="developers">
  <div class="container grid g-2 items-center" style="gap:56px">
    <div>
      <div class="eyebrow e-light"><?= icon('code-s-slash-line') ?> For developers</div>
      <h2 style="color:#fff"><?= e(tt('home.dev_title', 'One API for the whole digital catalogue')) ?></h2>
      <p style="color:#C9D3E6" class="lead">Browse products, place idempotent orders and receive signed webhooks. Build in the sandbox, then request production access.</p>
      <div class="flex wrap gap-12 mt-16"><a class="btn btn-white" href="<?= url('/developers/getting-started') ?>">Getting started</a><a class="btn btn-outline-white" href="<?= url('/developers/reference') ?>">API reference</a></div>
    </div>
    <pre class="code-window" aria-label="Example API request"><span class="cw-bar"><i></i><i></i><i></i> POST /v1/orders</span><code><span class="c-k">curl</span> $NESVRA_API/v1/orders \
  -H <span class="c-s">"Authorization: Bearer $NESVRA_KEY"</span> \
  -H <span class="c-s">"Idempotency-Key: 7d1c-..."</span> \
  -d <span class="c-s">'{"product":"europe-10gb-30-days",
       "quantity":1,
       "recipient":{"email":"ada@example.com"}}'</span>

<span class="c-c"># 201 Created</span>
{ <span class="c-s">"reference"</span>: <span class="c-s">"ORD-7Q2K9A"</span>, <span class="c-s">"status"</span>: <span class="c-s">"pending"</span> }</code></pre>
  </div>
</section>

<!-- 19. Partners and white-label -->
<section class="section section-white" data-home-section="partners">
  <div class="container grid g-2 items-center" style="gap:56px">
    <div class="storefront-mock" aria-hidden="true"><div class="sf-head"><b>Coral Gifts</b><span>Powered by NESVRA</span></div><div class="sf-hero"><b>Gifts and top-ups for our members</b><span>Shop now</span></div><div class="sf-grid"><span></span><span></span><span></span><span></span></div></div>
    <div>
      <div class="eyebrow e-pink"><?= icon('shake-hands-line') ?> Partners and white-label</div>
      <h2><?= e(tt('home.wl_title', 'Launch your own branded digital store')) ?></h2>
      <p class="lead">Your brand, your domain and your choice of products and markets, running on NESVRA's catalogue, checkout and support tools. Affiliates earn commission on referred orders.</p>
      <div class="flex wrap gap-12 mt-16"><a class="btn btn-primary" href="<?= url('/business/white-label') ?>">White-label services</a><a class="btn" href="<?= url('/business/affiliate') ?>">Affiliate programme</a></div>
    </div>
  </div>
</section>

<!-- 20. How it works -->
<section class="section" data-home-section="howitworks">
  <div class="container">
    <div class="sec-head center"><div><h2><?= e(tt('home.how_title', 'How NESVRA works')) ?></h2><p>From search to delivery in four steps.</p></div></div>
    <ol class="steps-row steps-4">
      <li><span class="step-n">1</span><h3>Find it</h3><p>Search or browse by category, brand or country. Each product shows where it works.</p></li>
      <li><span class="step-n">2</span><h3>Check the price</h3><p>See the full price in your currency, any fee and the delivery estimate.</p></li>
      <li><span class="step-n">3</span><h3>Pay securely</h3><p>Pay on the provider's secure page. We never store your card number.</p></li>
      <li><span class="step-n">4</span><h3>Receive it</h3><p>Codes, recharges and eSIMs arrive by email and in your account once payment is confirmed.</p></li>
    </ol>
  </div>
</section>

<!-- 21. Platform showcase -->
<section class="section section-white" data-home-section="showcase">
  <div class="container">
    <div class="sec-head center"><div><div class="eyebrow"><?= e(tt('home.show_eye', 'The NESVRA platform')) ?></div><h2><?= e(tt('home.show_title', 'A workspace for every way people use NESVRA')) ?></h2><p>Customers, agents, merchants, corporate teams, developers and our own operations staff each get tools designed for their job.</p></div></div>
    <div class="showcase">
      <div class="seg-tabs center-tabs" role="tablist" aria-label="Workspaces">
        <?php $sc = ['customer' => 'Customers', 'agent' => 'Agents', 'merchant' => 'Merchants', 'corporate' => 'Corporate', 'developer' => 'Developers', 'admin' => 'Operations']; $i = 0; foreach ($sc as $k => $l): ?><button role="tab" id="sc-t-<?= $k ?>" aria-controls="sc-p-<?= $k ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i++ ? ' tabindex="-1"' : '' ?>><?= e($l) ?></button><?php endforeach; ?>
      </div>
      <?php $i = 0; foreach ($sc as $k => $l): ?><div class="mt-24" role="tabpanel" id="sc-p-<?= $k ?>" aria-labelledby="sc-t-<?= $k ?>"<?= $i++ ? ' hidden' : '' ?>><?php partial('mock-dashboard', ['kind' => $k]); ?></div><?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 22. Security -->
<section class="section" data-home-section="security">
  <div class="container grid g-2 items-center" style="gap:56px">
    <div class="media-frame" style="max-width:420px;margin:auto;background:none;box-shadow:none"><img src="<?= e(asset('img/media/security-shield.webp')) ?>" alt="A shield with a padlock representing account security" width="600" height="600" loading="lazy"></div>
    <div>
      <div class="eyebrow e-emerald"><?= icon('shield-check-line') ?> <?= e(tt('home.sec_eye', 'Security and protection')) ?></div>
      <h2><?= e(tt('home.sec_title', 'Your account, your codes and your money, protected')) ?></h2>
      <div class="sec-list">
        <?php foreach ([['shield-keyhole-line', '2-step verification and passkeys', 'Add a second step at sign-in, or sign in with your face or fingerprint.'], ['lock-password-line', 'Codes before money moves', 'Withdrawals, transfers, payouts and key changes always need a verification code.'], ['bank-card-line', 'Card details stay with the payment provider', 'Card numbers are entered on the provider\'s secure page, never stored by NESVRA.'], ['eye-off-line', 'Codes masked until you reveal them', 'Gift card codes and keys stay hidden in your account until you choose to see them.'], ['notification-badge-line', 'Alerts for every new sign-in', 'Know straight away if someone signs in from a new device.'], ['refund-2-line', 'Refunds when delivery fails', 'If an order fails after payment, it is refunded.']] as $s): ?>
        <div><span class="icon-bubble ib-emerald"><?= icon($s[0]) ?></span><div><h3><?= e($s[1]) ?></h3><p><?= e($s[2]) ?></p></div></div>
        <?php endforeach; ?>
      </div>
      <a class="link-arrow mt-16" href="<?= url('/security') ?>">How we protect you <?= icon('arrow-right-line', 'flip-rtl') ?></a>
    </div>
  </div>
</section>

<!-- 23. FAQ -->
<section class="section section-white" data-home-section="faq">
  <div class="container-narrow"><h2 class="text-center"><?= e(tt('home.faq_title', 'Frequently asked questions')) ?></h2><div class="mt-24"><?= rich(faq_list($homeFaqs, 'hf')) ?></div><p class="text-center mt-24"><a class="btn" href="<?= url('/faqs') ?>">All FAQs</a></p></div>
</section>

<!-- 24. Resources -->
<section class="section" data-home-section="resources">
  <div class="container">
    <?= section_head(tt('home.res_title', 'Helpful guides'), 'Practical how-tos for eSIM, recharge, gift cards and staying safe online.', url('/knowledge'), 'Knowledge Centre', 'Resources', '') ?>
    <div class="grid g-3"><?php foreach ($articles as $a) echo article_card($a); ?></div>
    <div class="flex wrap gap-8 mt-24"><?php foreach ([['eSIM installation', '/esim/installation'], ['Redeem a gift card', '/guides/redeem-gift-card'], ['Gaming regions', '/guides/gaming-regions'], ['Payment help', '/help/payments'], ['Refunds', '/refunds']] as $r): ?><a class="chip" href="<?= url($r[1]) ?>"><?= e($r[0]) ?></a><?php endforeach; ?></div>
  </div>
</section>

<!-- 25. Final conversion -->
<section class="section-sm" data-home-section="finalcta">
  <div class="container"><div class="final-cta">
    <div><h2><?= e(tt('home.final_title', 'Everything digital, one account away')) ?></h2><p><?= e(tt('home.final_lead', 'Create your free account to keep codes, eSIMs, receipts and saved numbers in one place.')) ?></p></div>
    <div class="flex wrap gap-12"><a class="btn btn-white btn-lg" href="<?= url('/register') ?>"><?= e(t('act.register')) ?></a><a class="btn btn-outline-white btn-lg" href="<?= url('/business/contact') ?>"><?= e(tt('home.final_biz', 'Talk to our business team')) ?></a></div>
  </div></div>
</section>
<?php
$nvRootSitePopup = dirname(__DIR__, 3) . '/app/partials/site-popup.php';
if (is_file($nvRootSitePopup)) {
    $sitePopupAssetPrefix = 'app/';
    require $nvRootSitePopup;
}
?>
