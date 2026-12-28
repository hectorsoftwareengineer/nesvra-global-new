<?php
/**
 * Blog: 12 complete original articles. Written by the NESVRA Editorial Team.
 * Brand names used in examples are catalogue brands.
 */
$A = [];
$a = function (string $slug, array $d) use (&$A) { $A[$slug] = ['slug' => $slug, 'author' => 'NESVRA Editorial Team', 'type' => 'blog'] + $d; };

$a('how-to-buy-international-gift-cards-online', [
 'title' => 'How to Buy International Gift Cards Online', 'category' => 'Gift Cards', 'date' => '2026-11-20', 'read' => 7, 'icon' => 'gift-2-line', 'bg' => 'var(--cat-giftcard)',
 'excerpt' => 'Buying a gift card for someone in another country is easy once you know about regions, currencies and delivery. Here is a simple checklist.',
 'seo_title' => 'How to buy international gift cards online safely', 'meta' => 'A step by step guide to buying gift cards for use in another country: regions, currencies, delivery and how to avoid common mistakes.',
 'body' => '<p>Gift cards are one of the easiest ways to send a present across borders. There is no shipping, no customs form and no waiting for a parcel. But a gift card that works perfectly in one country can be useless in another. This guide explains how to choose the right card, what to check before you pay and how delivery works.</p>
<h2>Start with where the card will be used</h2>
<p>Most gift cards are tied to a country or region. A card bought for a store in the United Kingdom will usually only work on that store\'s UK website or app. Before you choose a brand, ask yourself one question: <strong>where does the person who receives it live and shop?</strong></p>
<p>On NESVRA every product page shows the supported countries and any region restriction near the price. If a card is marked as global, it can be redeemed in most markets the brand serves. If it lists specific countries, it will only work there.</p>
<h2>Check the currency and the value</h2>
<p>Gift cards are issued in a currency. A 50 USD card holds 50 US dollars of value, even if you pay in naira, cedis or euros. When you pay in a different currency, the price you see includes the conversion. Look at two numbers on the product page:</p>
<ul><li><strong>Face value</strong>: what the recipient can spend.</li><li><strong>Price you pay</strong>: the face value converted to your currency, minus any discount, plus any fee shown before checkout.</li></ul>
<p>Some brands allow a custom value within a range. Others only sell fixed amounts such as 10, 25 or 50. Fixed values are often easier for the recipient because they match the amounts the brand expects.</p>
<h2>Choose how it is delivered</h2>
<p>Digital gift cards arrive as a code, sometimes with a PIN or a redemption link. You can usually send the card to yourself and forward it, or send it straight to the recipient\'s email with a short message. If you want it to be a surprise on a special day, write the message now and send the email on the day.</p>
<div class="callout"><strong>Tip:</strong> Double check the recipient\'s email address. Once a code is delivered and opened, it can be redeemed by anyone who has it, so it usually cannot be cancelled.</div>
<h2>Pay and keep your receipt</h2>
<p>At checkout you will see the full price, any service fee and the total before you confirm. After payment the order appears in your account with its status. Keep the order reference. If anything goes wrong, support will ask for it.</p>
<h2>Five mistakes to avoid</h2>
<ol><li>Buying a card for the wrong region.</li><li>Typing the recipient\'s email incorrectly.</li><li>Sharing the code in a public message or screenshot.</li><li>Buying from sellers who ask you to pay by unusual methods.</li><li>Assuming a card can be refunded once it has been delivered.</li></ol>
<h2>A quick example</h2>
<p>Say your brother lives in Canada and loves music. You pick a music streaming card, check that Canada is listed under supported countries, choose 30 USD, add his email and a message, and pay. A few minutes after payment is confirmed he gets an email with the code and instructions. You get a receipt in your account.</p>',
 'faqs' => [['Can I use a gift card from one country in another?', 'Usually not. Most cards are locked to the country or region shown on the product page. Global cards are the exception.'], ['How long does delivery take?', 'Most digital cards arrive within minutes after payment is confirmed. Some manual deliveries can take a little longer, and the product page shows the usual time.'], ['Can I cancel a gift card after it is delivered?', 'Delivered codes generally cannot be cancelled because they may already have been used. Read the refund policy before buying.']],
 'products' => ['/gift-cards' => 'Browse gift cards', '/gift-cards/brands' => 'Gift card brands', '/guides/redeem-gift-card' => 'How to redeem a gift card'],
 'related' => ['how-to-redeem-digital-gift-cards-safely', 'digital-gift-cards-vs-physical-gift-cards', 'where-to-buy-gaming-gift-cards-online']]);

$a('how-to-recharge-a-mobile-phone-from-another-country', [
 'title' => 'How to Recharge a Mobile Phone from Another Country', 'category' => 'Airtime', 'date' => '2026-11-18', 'read' => 6, 'icon' => 'smartphone-line', 'bg' => 'var(--cat-airtime)',
 'excerpt' => 'You can top up a family member\'s phone from anywhere in a minute. All you need is the right number format, the network and an amount.',
 'seo_title' => 'Recharge a phone in another country: a simple guide', 'meta' => 'Learn how international airtime recharge works, how to enter the number correctly, choose the network and avoid sending credit to the wrong phone.',
 'body' => '<p>International recharge lets you add calling credit or data to a phone in another country without being there. It is one of the most useful things you can do for family and friends abroad, especially when they need credit quickly. Here is how it works and how to get it right first time.</p>
<h2>What you need</h2>
<ul><li>The country the phone is registered in.</li><li>The full mobile number.</li><li>The mobile network, if we cannot detect it.</li><li>The amount you want to send.</li></ul>
<h2>Enter the number in the right format</h2>
<p>Choose the country first. We add the country code for you, so you only type the local number. Leave out the leading zero if the person usually writes it. For example, a number written locally as 0803 123 4567 becomes 803 123 4567 after the +234 country code.</p>
<p>We check how many digits the number should have. If the length looks wrong, you will see a warning before you can pay.</p>
<h2>Confirm the network</h2>
<p>We suggest a network based on the number. Many people keep their number when they switch network, so always check the suggestion with the person if you are not sure. You can choose the network yourself from the list.</p>
<h2>Pick the amount</h2>
<p>You can choose a common amount or enter your own within the allowed range. We show what the recipient should receive in local currency, the service fee and the total before you pay. Exchange rates change, so the final amount is confirmed at payment.</p>
<div class="callout"><strong>Important:</strong> Airtime sent to the wrong number usually cannot be taken back, because it is used straight away. Read the number out loud before you confirm.</div>
<h2>After you pay</h2>
<p>The recharge is sent to the network. Most arrive within seconds, but networks are sometimes slow. If the status shows pending, we are still waiting for the network to confirm. We never mark a recharge as successful until the network says so, and we check the status before trying again so you are not charged twice.</p>
<h2>Save numbers you use often</h2>
<p>Save a recipient after your first recharge. Next time you can top them up in two taps, or set up a scheduled recharge where it is available.</p>',
 'faqs' => [['Can I recharge any network?', 'Only networks supported in the selected country. The list shows every network available for that country.'], ['What if the recharge does not arrive?', 'Check the order status first. If it stays pending for more than 30 minutes, contact support with your order reference.'], ['Can I send data instead of airtime?', 'Yes. Choose Mobile data to pick a bundle by allowance and validity.']],
 'products' => ['/airtime' => 'Send airtime now', '/mobile-data' => 'Buy mobile data', '/help/recharge-recipient' => 'Recipient details help'],
 'related' => ['how-to-send-airtime-to-friends-and-family-abroad', 'the-complete-guide-to-international-mobile-recharge', 'how-to-buy-mobile-data-for-someone-in-another-country']]);

$a('what-is-an-esim-and-how-does-it-work', [
 'title' => 'What Is an eSIM and How Does It Work?', 'category' => 'eSIM', 'date' => '2026-11-15', 'read' => 6, 'icon' => 'sim-card-2-line', 'bg' => 'var(--cat-esim)',
 'excerpt' => 'An eSIM is a SIM card built into your phone. Instead of inserting plastic, you download a mobile plan. Here is what that means for you.',
 'seo_title' => 'What is an eSIM? A plain English explanation', 'meta' => 'An eSIM is a digital SIM built into your phone. Learn how it works, which phones support it, and why travellers use eSIM data plans.',
 'body' => '<p>For years, connecting a phone to a mobile network meant putting a small plastic SIM card in a tray. An eSIM does the same job without the plastic. It is a tiny chip built into your phone that can hold one or more mobile plans, downloaded over the internet.</p>
<h2>How an eSIM works</h2>
<p>When you buy an eSIM plan, you receive a QR code or a set of activation details. Your phone uses them to download a profile from the mobile network. The profile tells your phone which network to join and how to connect. Once installed, the plan appears in your settings like a normal SIM.</p>
<h2>Why people use eSIM</h2>
<ul><li><strong>Travel</strong>: buy data for your destination before you leave and avoid expensive roaming.</li><li><strong>Two numbers</strong>: keep your home number on your physical SIM and use an eSIM for data.</li><li><strong>Speed</strong>: no shop visit, no waiting for a card in the post.</li></ul>
<h2>Does my phone support eSIM?</h2>
<p>Many recent smartphones do, but not all. Some models sold in certain countries do not include eSIM, and some phones are locked to one network. Use our <a href="/esim/compatibility">compatibility checker</a> and check your phone settings for an option such as "Add eSIM" before you buy. If you can dial *#06# and see an EID number, your phone has an eSIM chip.</p>
<h2>Data-only plans</h2>
<p>Most travel eSIM plans are data only. That means you can browse, use maps and send messages in apps, but you do not get a new local phone number for normal calls and texts. You can still make calls through internet apps.</p>
<div class="callout"><strong>Good to know:</strong> Install your eSIM while you have a good internet connection, ideally before your trip. Switch it on when you land.</div>
<h2>What happens when the plan runs out?</h2>
<p>When the data is used or the validity ends, the plan stops working. Some plans can be topped up. Others need a new eSIM. The plan page shows which applies.</p>',
 'faqs' => [['Can I keep my normal SIM when I add an eSIM?', 'Yes, on most dual SIM phones. You choose which line to use for data.'], ['Can I move an eSIM to a new phone?', 'It depends on the network. Many travel eSIMs can only be installed once.'], ['Will I get a phone number?', 'Most travel eSIM plans are data only and do not include a number.']],
 'products' => ['/esim' => 'Browse eSIM plans', '/esim/compatibility' => 'Check compatibility', '/esim/installation' => 'Installation guide'],
 'related' => ['how-to-choose-the-right-travel-esim', 'how-to-buy-mobile-data-for-someone-in-another-country', 'the-complete-guide-to-international-mobile-recharge']]);

$a('how-to-choose-the-right-travel-esim', [
 'title' => 'How to Choose the Right Travel eSIM', 'category' => 'eSIM', 'date' => '2026-11-12', 'read' => 7, 'icon' => 'suitcase-3-line', 'bg' => 'linear-gradient(135deg,#20BCEB,#13C98B)',
 'excerpt' => 'Country, regional or global? 3 GB or 10 GB? A short guide to picking a travel eSIM that fits your trip without paying for data you will not use.',
 'seo_title' => 'How to choose a travel eSIM: data, coverage and validity', 'meta' => 'Choose the right travel eSIM by estimating your data use, comparing country, regional and global plans and checking coverage and validity.',
 'body' => '<p>A good travel eSIM keeps you connected from the moment you land, without surprise roaming bills. But plans vary a lot. This guide helps you choose by thinking about three things: where you are going, how long you will stay and how much data you really use.</p>
<h2>1. Country, regional or global</h2>
<ul><li><strong>Country plans</strong> are best when you stay in one country. They are usually the cheapest per gigabyte.</li><li><strong>Regional plans</strong> cover a group of countries, such as Europe. They suit trips with several stops.</li><li><strong>Global plans</strong> work across many destinations. They cost more but save you buying a new plan in each country.</li></ul>
<h2>2. Estimate your data</h2>
<p>Here is a rough guide for typical use:</p>
<table><tr><th>Activity</th><th>Approximate data</th></tr><tr><td>Maps and messaging for a day</td><td>150 to 300 MB</td></tr><tr><td>Social media for an hour</td><td>100 to 200 MB</td></tr><tr><td>Video call for an hour</td><td>500 MB to 1.5 GB</td></tr><tr><td>Streaming HD video for an hour</td><td>1 to 3 GB</td></tr></table>
<p>For a one week city trip with maps, messaging and some social media, 3 to 5 GB is often enough. If you work remotely or share data with a laptop, choose 10 GB or more.</p>
<h2>3. Match the validity to your trip</h2>
<p>Validity is how long the plan lasts after activation. Pick a plan that covers your whole stay. On many plans the clock starts when the eSIM first connects in the destination, not when you buy it. Check the plan details.</p>
<h2>4. Check coverage and speed</h2>
<p>Plan pages list the partner networks and whether 5G is available where the network supports it. Coverage can still vary in rural areas.</p>
<h2>5. Confirm your phone works</h2>
<p>Your phone must support eSIM and be unlocked. Use the compatibility checker before buying.</p>
<div class="callout"><strong>Tip:</strong> Compare up to three plans side by side with the compare feature on the eSIM pages.</div>',
 'faqs' => [['Is unlimited data really unlimited?', 'Plans described as unlimited normally have a fair use limit, after which speed is reduced. The plan page explains the limit.'], ['Can I share data with my laptop?', 'Most plans allow hotspot use. The plan details say if it is allowed.'], ['What if I run out of data?', 'Some plans can be topped up. Otherwise you can buy another plan.']],
 'products' => ['/esim/regions' => 'Regional plans', '/esim/global' => 'Global plans', '/compare' => 'Compare plans'],
 'related' => ['what-is-an-esim-and-how-does-it-work', 'how-to-buy-mobile-data-for-someone-in-another-country', 'the-complete-guide-to-international-mobile-recharge']]);

$a('where-to-buy-gaming-gift-cards-online', [
 'title' => 'Where to Buy Gaming Gift Cards Online', 'category' => 'Gaming', 'date' => '2026-11-10', 'read' => 6, 'icon' => 'gamepad-line', 'bg' => 'var(--cat-gaming)',
 'excerpt' => 'Game credits and vouchers are easy to buy online, but region locks and fake sellers trip people up. Here is how to buy safely.',
 'seo_title' => 'Buying gaming gift cards online: regions, platforms and safety', 'meta' => 'How to buy gaming gift cards, credits and activation keys online safely, choose the right platform and region, and avoid scams.',
 'body' => '<p>Gaming gift cards let you add money to a game store, buy in-game currency or pay for a subscription. They make great gifts and help you control spending. The trick is buying the right card for the right platform and region, from a seller you can trust.</p>
<h2>Know the platform</h2>
<p>Console, PC and mobile games use different stores. A credit for a console store will not work in a PC launcher. Before you buy, check which store the person uses and which account they sign in with.</p>
<h2>Know the region</h2>
<p>Game stores are usually split by region. A code for the European store often cannot be redeemed on an account registered in the United States. Product pages on NESVRA list the supported regions. Read our <a href="/guides/gaming-regions">gaming region guide</a> if you are unsure.</p>
<h2>Credits, vouchers, subscriptions and keys</h2>
<ul><li><strong>Wallet credits</strong> add money to a store account.</li><li><strong>In-game currency</strong> such as gems or coins is spent inside one game.</li><li><strong>Subscriptions</strong> unlock a service for a set time.</li><li><strong>Activation keys</strong> unlock a specific game.</li></ul>
<h2>Buy from a trusted marketplace</h2>
<p>Be careful with offers that look too cheap, sellers who ask you to pay outside the platform, or anyone who asks for your account password. A trustworthy seller shows the full price, the region and the delivery method before you pay, and gives you a receipt.</p>
<div class="callout"><strong>Safety tip:</strong> Never share a gift card code with someone who contacts you claiming to be from support. Real support teams do not ask for codes.</div>
<h2>How delivery works on NESVRA</h2>
<p>After payment is confirmed the code appears in your account and by email. Codes are masked in lists and shown in full only when you choose to reveal them.</p>',
 'faqs' => [['Can I gift a game code to a friend abroad?', 'Yes, if you choose a code for their store region.'], ['Do gaming codes expire?', 'Some do. The product page shows any expiry conditions.'], ['What if a code says already used?', 'Contact support with your order reference straight away. Do not share the code publicly.']],
 'products' => ['/gaming' => 'Gaming marketplace', '/gift-cards/gaming' => 'Gaming gift cards', '/guides/gaming-regions' => 'Gaming region guide'],
 'related' => ['how-to-buy-international-gift-cards-online', 'how-to-redeem-digital-gift-cards-safely', 'digital-gift-cards-vs-physical-gift-cards']]);

$a('how-to-send-airtime-to-friends-and-family-abroad', [
 'title' => 'How to Send Airtime to Friends and Family Abroad', 'category' => 'Airtime', 'date' => '2026-11-08', 'read' => 5, 'icon' => 'user-heart-line', 'bg' => 'linear-gradient(135deg,#13C98B,#A6E3BD)',
 'excerpt' => 'Sending airtime is a quick way to help loved ones stay in touch. Here are practical tips for regular top-ups, saved numbers and scheduling.',
 'seo_title' => 'Send airtime abroad to friends and family', 'meta' => 'Practical tips for sending airtime to family abroad: saving numbers, choosing amounts, scheduling top-ups and keeping track of receipts.',
 'body' => '<p>For many families, sending airtime is a small act that makes a big difference. It keeps parents reachable, helps students stay online and lets friends call when it matters. Here is how to make it simple and reliable.</p>
<h2>Save the people you top up often</h2>
<p>After your first recharge, save the number with a name you will recognise. Next time you only need to pick the person and the amount.</p>
<h2>Pick amounts that match how they use their phone</h2>
<p>Ask what they use most. Someone who mainly uses messaging apps may prefer a data bundle. Someone who makes calls to landlines may prefer airtime. You can switch between airtime and data on NESVRA at any time.</p>
<h2>Schedule regular top-ups where available</h2>
<p>If you send the same amount every week or month, a scheduled recharge saves time. You choose the day and the amount, and you can pause it whenever you want. Scheduled recharges will only run once the scheduling service is live in your market.</p>
<h2>Keep an eye on fees and exchange rates</h2>
<p>We always show the fee and the total before you pay. If you send to the same country often, you will get to know the typical rate.</p>
<h2>Stay safe</h2>
<ul><li>Only send airtime to numbers you know.</li><li>Be careful with messages asking you to urgently send credit to a new number. Call the person first.</li><li>Keep your receipts so support can help if something goes wrong.</li></ul>',
 'faqs' => [['Can I send to several people at once?', 'Yes. Bulk recharge lets you upload a list. It is available to business accounts and, where enabled, to customers.'], ['Will they get a message when the airtime arrives?', 'Most networks send the recipient a text when credit is added.']],
 'products' => ['/airtime' => 'Send airtime', '/airtime/bulk' => 'Bulk airtime', '/mobile-data' => 'Mobile data'],
 'related' => ['how-to-recharge-a-mobile-phone-from-another-country', 'the-complete-guide-to-international-mobile-recharge', 'how-to-buy-mobile-data-for-someone-in-another-country']]);

$a('digital-gift-cards-vs-physical-gift-cards', [
 'title' => 'Digital Gift Cards vs Physical Gift Cards', 'category' => 'Gift Cards', 'date' => '2026-11-05', 'read' => 5, 'icon' => 'scales-3-line', 'bg' => 'linear-gradient(135deg,#F45191,#FFC52E)',
 'excerpt' => 'Plastic cards look nice in an envelope, but digital cards arrive in minutes and work across borders. Which one should you choose?',
 'seo_title' => 'Digital vs physical gift cards: which is better?', 'meta' => 'Compare digital and physical gift cards on speed, cost, security, international use and gifting experience.',
 'body' => '<p>Gift cards come in two forms: a physical card you hold in your hand, and a digital code delivered by email or in an app. Both carry the same value. The best choice depends on timing, distance and how you want the gift to feel.</p>
<h2>Speed</h2><p>Digital cards win easily. They usually arrive within minutes of payment. Physical cards need to be bought in a shop or posted.</p>
<h2>Sending abroad</h2><p>Digital cards can be sent anywhere with an email address, as long as you choose a card that works in the recipient\'s country. Posting a physical card internationally takes time and can get lost.</p>
<h2>Security</h2><p>Digital codes can be stored safely in your account, and you can re-open your order if you lose the email. A lost physical card is often lost for good. On the other hand, a digital code shared carelessly can be used by anyone, so treat it like cash.</p>
<h2>The gifting moment</h2><p>Physical cards are nice to hand over in person. Digital cards can include a personal message and can be printed if you want something to put in a card.</p>
<h2>Our view</h2><p>For distance, speed and convenience, digital is usually the better choice. For a birthday party where you will be in the room, a physical card can feel more personal. You can also print a digital card with your own message.</p>',
 'faqs' => [['Are digital gift cards worth the same?', 'Yes. The value of a digital card is the same as a physical card of the same amount.'], ['Can I print a digital gift card?', 'Yes. You can print the delivery page or email to give in person.']],
 'products' => ['/gift-cards' => 'Shop gift cards', '/gift-cards/delivery-and-refunds' => 'Delivery and refunds'],
 'related' => ['how-to-buy-international-gift-cards-online', 'how-to-redeem-digital-gift-cards-safely', 'how-digital-products-are-changing-online-shopping']]);

$a('how-to-buy-mobile-data-for-someone-in-another-country', [
 'title' => 'How to Buy Mobile Data for Someone in Another Country', 'category' => 'Mobile Data', 'date' => '2026-11-02', 'read' => 5, 'icon' => 'wifi-line', 'bg' => 'linear-gradient(135deg,#20BCEB,#7900D8)',
 'excerpt' => 'Data bundles can be cheaper and more useful than airtime. Learn how to choose a bundle by allowance and validity for someone far away.',
 'seo_title' => 'Buy mobile data for someone abroad', 'meta' => 'How to buy a mobile data bundle for a phone in another country, choose the right allowance and validity, and check the network.',
 'body' => '<p>Many people now use messaging and video apps more than normal calls. For them, a data bundle is often more useful than airtime. Here is how to buy data for someone in another country.</p>
<h2>Step 1: Choose the country and enter the number</h2><p>Just like airtime, start with the country and the local number. We check the length and suggest the network.</p>
<h2>Step 2: Pick a bundle</h2><p>Bundles show the data allowance and how long it lasts. A daily bundle is good for an urgent need. A monthly bundle is better value for regular use.</p>
<h2>Step 3: Check the network</h2><p>Bundles are specific to each network. If the person has moved their number to a different network, choose that network instead.</p>
<h2>Step 4: Review and pay</h2><p>See the price, fee and total, then confirm. The bundle is sent to the network and usually activates within a few minutes.</p>
<div class="callout"><strong>Tip:</strong> If you are not sure which bundle to pick, ask how much they usually spend in a week. A weekly bundle a little above that is a safe choice.</div>',
 'faqs' => [['Does the data roll over?', 'Usually not. Unused data normally expires at the end of the validity period.'], ['Can I buy data for an eSIM?', 'Travel eSIMs have their own plans. See the eSIM section.']],
 'products' => ['/mobile-data' => 'Buy mobile data', '/mobile-data/bulk' => 'Bulk data'],
 'related' => ['how-to-recharge-a-mobile-phone-from-another-country', 'how-to-send-airtime-to-friends-and-family-abroad', 'what-is-an-esim-and-how-does-it-work']]);

$a('how-to-redeem-digital-gift-cards-safely', [
 'title' => 'How to Redeem Digital Gift Cards Safely', 'category' => 'How-to Guides', 'date' => '2026-10-29', 'read' => 5, 'icon' => 'shield-check-line', 'bg' => 'linear-gradient(135deg,#18243A,#7900D8)',
 'excerpt' => 'A gift card code is like cash. Here is how to redeem it, keep it safe and spot the scams that target gift card holders.',
 'seo_title' => 'Redeem digital gift cards safely', 'meta' => 'Step by step instructions for redeeming digital gift cards and the warning signs of gift card scams.',
 'body' => '<p>You have received a digital gift card. Great. Before you use it, a few minutes of care can make sure the value goes where you want it.</p>
<h2>Redeem it in the right place</h2><p>Every card comes with redemption instructions. Usually you sign in to the brand\'s website or app, find the "redeem" or "add gift card" option and type or scan the code. Only enter the code on the brand\'s official website or app.</p>
<h2>Redeem it soon</h2><p>Once a code is added to your own account, it is much safer than a code sitting in an email. Some cards also have expiry dates.</p>
<h2>Watch out for these scams</h2><ul><li>Someone asks you to pay a bill, a fine or a tax with gift cards. Real organisations do not do this.</li><li>A "support agent" asks you to read the code to them to "verify" it.</li><li>A stranger offers to buy your gift card for cash at a good rate.</li></ul>
<div class="callout"><strong>Remember:</strong> NESVRA staff and Rihana will never ask you for a gift card code, password or PIN.</div>
<h2>If something goes wrong</h2><p>If a code does not work, do not keep retrying. Note the exact error message, then contact support with your order reference.</p>',
 'faqs' => [['What if the code is already redeemed?', 'Contact support immediately with your order reference. We will check delivery records with the supplier.'], ['Can I check my balance?', 'Most brands show the balance in your account after you redeem the card.']],
 'products' => ['/guides/redeem-gift-card' => 'Redemption guide', '/support' => 'Contact support'],
 'related' => ['how-to-buy-international-gift-cards-online', 'digital-gift-cards-vs-physical-gift-cards', 'where-to-buy-gaming-gift-cards-online']]);

$a('the-complete-guide-to-international-mobile-recharge', [
 'title' => 'The Complete Guide to International Mobile Recharge', 'category' => 'Airtime', 'date' => '2026-10-25', 'read' => 9, 'icon' => 'global-line', 'bg' => 'linear-gradient(135deg,#13C98B,#20BCEB 60%,#7900D8)',
 'excerpt' => 'Everything you need to know about international top-up: how it works behind the scenes, pricing, delivery, failures and refunds.',
 'seo_title' => 'International mobile recharge: the complete guide', 'meta' => 'How international mobile recharge works, how prices and exchange rates are set, why some recharges fail and what happens next.',
 'body' => '<p>International recharge, also called international top-up, lets you buy prepaid credit or data for a phone registered in another country. This guide explains what happens from the moment you press pay to the moment the credit arrives.</p>
<h2>How it works behind the scenes</h2><p>When you buy a recharge, NESVRA sends a request to an approved recharge provider, which passes it to the mobile network. The network adds the credit and confirms the result. The provider reports the result back to us and we update your order.</p>
<h2>How prices are set</h2><p>The price you pay depends on the amount, the exchange rate between your currency and the recipient\'s currency, and a service fee. We show all three before you pay. Exchange rates move during the day, which is why the amount received in local currency is shown as an estimate until payment is confirmed.</p>
<h2>Why recharges sometimes fail</h2><ul><li>The number is wrong or not prepaid.</li><li>The network is having technical problems.</li><li>The amount is outside what the network allows.</li><li>The number has moved to a different network.</li></ul>
<h2>What we do when a result is unknown</h2><p>Sometimes a network takes too long to answer. When that happens we do not guess. We check the status with the provider before doing anything else. This prevents the same recharge from being sent twice. Your order shows a pending status while we check.</p>
<h2>Refunds</h2><p>If a recharge fails and no credit was delivered, the payment is refunded in line with our refund policy. If credit was delivered to the number you entered, it cannot usually be reversed, even if the number was wrong.</p>
<h2>Bulk and scheduled recharge</h2><p>Businesses and agents can upload many numbers at once. Each row is checked before anything is sent, and you can download the results. Scheduled recharges send the same top-up on a set day.</p>
<h2>Choosing between airtime and data</h2><p>Airtime is flexible and can be used for calls, texts or data depending on the network. Data bundles often give better value for internet use.</p>',
 'faqs' => [['Is international recharge safe?', 'Yes, when you buy from a platform that shows the full price, confirms the number and gives you a receipt.'], ['How fast is it?', 'Usually seconds, but network delays can happen.'], ['Can I get a refund?', 'If no credit was delivered, yes. See the refund policy for details.']],
 'products' => ['/airtime/international' => 'International airtime', '/help/recharge-status' => 'Recharge status help', '/legal/refunds' => 'Refund policy'],
 'related' => ['how-to-recharge-a-mobile-phone-from-another-country', 'how-to-send-airtime-to-friends-and-family-abroad', 'how-businesses-can-make-money-reselling-digital-products']]);

$a('how-digital-products-are-changing-online-shopping', [
 'title' => 'How Digital Products Are Changing Online Shopping', 'category' => 'Digital Commerce', 'date' => '2026-10-21', 'read' => 6, 'icon' => 'shopping-bag-3-line', 'bg' => 'var(--cat-digital)',
 'excerpt' => 'From software keys to streaming memberships, more of what we buy never needs a delivery van. Here is what that changes for shoppers.',
 'seo_title' => 'How digital products are changing online shopping', 'meta' => 'Why digital products such as gift cards, software, subscriptions and eSIM are changing how people shop online, and what to look for.',
 'body' => '<p>Ten years ago, buying software often meant a box and a disc. Today it means a licence key in your inbox. The same shift has happened to gift cards, phone credit, travel connectivity and memberships. Here is why it matters.</p>
<h2>Instant delivery is now normal</h2><p>Shoppers expect digital products to arrive within minutes. That changes how people shop for last minute gifts and urgent needs, such as data for a trip that starts tomorrow.</p>
<h2>Borders matter less, but they still matter</h2><p>A digital product can be sent anywhere in seconds, but many are still locked to a country. Good marketplaces make this clear before you buy.</p>
<h2>One place for many needs</h2><p>Instead of visiting a different site for each product, people increasingly prefer one trusted marketplace for gift cards, recharge, eSIM, games and software, with one account and one set of receipts.</p>
<h2>New ways to pay</h2><p>Wallets, mobile money and local payment methods have made digital products available to people who do not use cards. Availability depends on the country.</p>
<h2>What shoppers should look for</h2><ul><li>Clear region and compatibility information.</li><li>The full price before payment.</li><li>A delivery time estimate.</li><li>A clear refund policy for digital goods.</li><li>Real support when something goes wrong.</li></ul>',
 'faqs' => [['Are digital products refundable?', 'Usually only if they were not delivered or were faulty. Rules are shown before you buy.']],
 'products' => ['/digital-products' => 'Digital products', '/marketplace' => 'Marketplace'],
 'related' => ['how-businesses-can-make-money-reselling-digital-products', 'digital-gift-cards-vs-physical-gift-cards', 'what-is-an-esim-and-how-does-it-work']]);

$a('how-businesses-can-make-money-reselling-digital-products', [
 'title' => 'How Businesses Can Make Money Reselling Digital Products', 'category' => 'Business', 'date' => '2026-10-17', 'read' => 8, 'icon' => 'briefcase-4-line', 'bg' => 'var(--cat-wallet)',
 'excerpt' => 'Airtime, data, gift cards and vouchers can add a steady income to shops, kiosks and online stores. Here is how reselling works.',
 'seo_title' => 'Reselling digital products: a guide for businesses', 'meta' => 'How agents, shops and online businesses earn by reselling airtime, data, gift cards and digital products, and what to consider before starting.',
 'body' => '<p>Selling digital products needs no stock room, no shipping and very little space. That makes it a popular addition for phone shops, convenience stores, cafes and online businesses. Here is how it works and how to do it well.</p>
<h2>How you earn</h2><p>Resellers buy at a wholesale or agent price and sell at the retail price, or earn a commission on each sale. Margins on airtime and data are usually small but frequent. Gift cards and software can offer higher margins per sale.</p>
<h2>Choose the right model</h2><ul><li><strong>Agent</strong>: sell to walk-in customers with a float balance. Good for shops and kiosks.</li><li><strong>Merchant</strong>: buy in bulk or connect through the API to sell in your own store or app.</li><li><strong>Affiliate</strong>: recommend products with a link and earn commission on sales.</li><li><strong>White-label</strong>: run your own branded store on top of NESVRA.</li></ul>
<h2>Manage your float carefully</h2><p>Agents sell from a pre-funded float. Keep enough float for busy times and reconcile it every day so you spot problems early.</p>
<h2>Offer the products your customers ask for</h2><p>Start with what people already ask you for, usually airtime and data, then add gift cards for festive seasons and gaming credits if you have younger customers.</p>
<h2>Do the paperwork</h2><p>You will need to complete verification. Business accounts may need registration documents. Some products and money services need extra approvals in some countries.</p>
<h2>Track and grow</h2><p>Use your sales and commission reports to see which products and hours make the most money. Many agents grow by adding sub-agents or branches.</p>',
 'faqs' => [['Do I need a registered business?', 'Individual agents may be accepted in some markets. Merchants need a registered business.'], ['How do I get paid?', 'Commission is paid to a verified account according to the payout schedule, where payouts are enabled.']],
 'products' => ['/business/agents' => 'Become an agent', '/business/merchants' => 'Become a merchant', '/business/affiliate' => 'Affiliate programme'],
 'related' => ['how-digital-products-are-changing-online-shopping', 'the-complete-guide-to-international-mobile-recharge', 'how-to-buy-international-gift-cards-online']]);

return $A;
