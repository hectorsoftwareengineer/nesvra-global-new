<?php $t = $GLOBALS['NV_PAGE']['title']; $eps = require NESVRA_APP . '/data/api-endpoints.php';
$docs = [
 'api' => [['h' => 'What the API does', 'p' => ['The NESVRA API lets approved partners browse the product catalogue, check recharge numbers, create orders and receive delivery results by webhook.']], ['h' => 'Design principles', 'ul' => ['REST over HTTPS with JSON.', 'Versioned paths, starting at /v1.', 'Money as strings with an explicit currency, never floating point numbers.', 'Idempotency keys on every create request.', 'Signed webhooks for every status change.']], ['note' => 'Use the sandbox while you build. Production access is granted after a short review of your integration.']],
 'catalogue' => [['h' => 'Product families', 'ul' => ['Gift cards and vouchers', 'Airtime and mobile data', 'eSIM data plans', 'Gaming credits and keys', 'Software and subscriptions', 'Bill payments (selected countries)', 'Travel search and booking (partner access only)']], ['p' => ['Which families you can use depends on your agreement and the countries you are approved for.']]],
 'use-cases' => [['ul' => ['Rewards platforms sending gift cards to users.', 'Fintech and banking apps adding airtime and bills.', 'Travel apps selling eSIM plans at checkout.', 'Point of sale systems in shops selling digital products.', 'Games and loyalty programmes paying out digital rewards.']]],
 'getting-started' => [['ol' => ['Register for developer access.', 'Create a sandbox application.', 'Copy your sandbox key (shown once).', 'List products with a GET request.', 'Create a test order with an Idempotency-Key header.', 'Add a webhook endpoint and verify the signature.', 'Complete the integration checklist and request production access.']]],
 'authentication' => [['h' => 'API keys', 'p' => ['Send your secret key in the Authorization header as a Bearer token. Keys start with nv_test_ in sandbox and nv_live_ in production. Never put a secret key in a browser, mobile app or public repository.']], ['h' => 'Scopes', 'ul' => ['catalogue.read', 'orders.read', 'orders.write', 'webhooks.manage', 'wallet.read (licensed markets only)']], ['h' => 'Rotation', 'p' => ['Rotate keys from your workspace. The new secret is shown once and the old key keeps working for the grace period you choose.']]],
 'sdks' => [['p' => ['Official SDKs are not published yet. The examples below show the expected request shape.']]],
 'webhooks' => [['h' => 'Verifying signatures', 'p' => ['Each webhook includes X-Nesvra-Timestamp and X-Nesvra-Signature headers. Compute HMAC-SHA256 of timestamp + "." + raw body with your signing secret and compare in constant time. Reject requests older than 5 minutes.']], ['h' => 'Retries', 'p' => ['Non-2xx responses are retried with increasing delays for up to 24 hours. Make your handler idempotent using the event id.']]],
 'errors' => [['p' => ['Errors use one format: {"error": {"code", "message", "details"}}.']], ['ul' => ['400 bad_request', '401 unauthenticated', '403 forbidden or module_unavailable', '404 not_found', '409 conflict or price_changed', '422 validation_failed', '429 rate_limited', '500 internal_error', '504 upstream_timeout: result unknown, check status before retrying']]],
 'rate-limits' => [['p' => ['Default sandbox limit: 120 requests per minute per key. Production limits are set in your agreement. Responses include X-RateLimit-Limit, X-RateLimit-Remaining and Retry-After when throttled.']]],
 'sandbox' => [['p' => ['The sandbox returns test results and never moves money or delivers products. Use these test numbers to trigger outcomes:']], ['ul' => ['Phone ending 0001: success', 'Phone ending 0002: failure', 'Phone ending 0003: pending, then success after 60 seconds', 'Phone ending 0004: timeout, use status check']]],
 'status' => [['p' => ['Component status and incident history are published on the status page.']], ['note' => 'See the <a href="/status">status page</a>.']],
 'faqs' => [['h' => 'Is there a test environment?', 'p' => ['Yes, the sandbox. Nothing real is delivered.']], ['h' => 'Do you support refunds by API?', 'p' => ['Refund requests can be raised by API. Decisions follow the refund policy.']]],
];
?>
<?= page_hero($t, $GLOBALS['NV_PAGE']['description'], [['Developers', url('/developers')], [$t]], 'digital') ?>
<section class="section-sm section-white"><div class="container grid items-start" style="grid-template-columns:240px 1fr;gap:32px">
  <aside class="toc card card-pad sticky-side"><?php foreach (['api' => 'Overview', 'getting-started' => 'Getting started', 'authentication' => 'Authentication', 'reference' => 'API reference', 'webhooks' => 'Webhooks', 'errors' => 'Errors', 'rate-limits' => 'Rate limits', 'sandbox' => 'Sandbox', 'sdks' => 'Code examples', 'catalogue' => 'Product catalogue', 'use-cases' => 'Use cases', 'status' => 'Status', 'faqs' => 'FAQs'] as $s => $l): ?><a href="<?= url('/developers/' . $s) ?>"<?= $s === $doc ? ' aria-current="page" style="border-color:var(--purple);color:var(--purple)"' : '' ?>><?= e($l) ?></a><?php endforeach; ?><a href="<?= url('/legal/api-terms') ?>">API terms</a></aside>
  <div class="prose" style="min-width:0">
    
    <?php if ($doc === 'reference'): ?>
      <p>Proposed endpoints grouped by module. Full request and response contracts are in the project documentation.</p>
      <div class="search-field mb-16" style="max-width:340px"><?= icon('search-line') ?><label class="sr-only" for="ep-f">Filter endpoints</label><input id="ep-f" data-list-filter="#ep-list" placeholder="Filter endpoints"></div>
      <div id="ep-list"><?php foreach ($eps as $name => $e): ?><details class="card card-pad mb-8" data-filter-text="<?= e($name . ' ' . $e['path'] . ' ' . $e['purpose'] . ' ' . $e['module']) ?>"><summary style="cursor:pointer;list-style:none" class="flex gap-12 items-center wrap"><span class="badge <?= ['GET' => 'badge-info', 'POST' => 'badge-success', 'PATCH' => 'badge-warning', 'PUT' => 'badge-warning', 'DELETE' => 'badge-danger', 'EVENT' => 'badge-neutral'][$e['method']] ?>"><?= e($e['method']) ?></span><code><?= e($e['path']) ?></code><span class="small muted"><?= e($e['purpose']) ?></span></summary>
        <dl class="kv mt-16 small"><dt>Name</dt><dd class="mono"><?= e($name) ?></dd><dt>Authentication</dt><dd><?= e($e['auth']) ?></dd><?php if ($e['perm']): ?><dt>Permission</dt><dd class="mono"><?= e($e['perm']) ?></dd><?php endif; ?><?php if ($e['req']): ?><dt>Request</dt><dd><?= e($e['req']) ?></dd><?php endif; ?><?php if ($e['res']): ?><dt>Response</dt><dd><?= e($e['res']) ?></dd><?php endif; ?><dt>Errors</dt><dd><?= e($e['errors']) ?></dd><?php if ($e['page']): ?><dt>Pagination</dt><dd><?= e($e['page']) ?></dd><?php endif; ?><dt>Idempotency key</dt><dd><?= $e['idempotent'] ? 'Required' : 'Not required' ?></dd><dt>Availability</dt><dd><?= badge('Sandbox') ?> Production on approval</dd></dl></details><?php endforeach; ?></div>
      <div data-filter-empty hidden><?= empty_state('No endpoints match', 'Try another word.') ?></div>
    <?php else: ?>
      <?= rich(info_blocks($docs[$doc] ?? [])) ?>
      <?php if (in_array($doc, ['sdks', 'getting-started', 'authentication'], true)): ?>
      <h2>Example: create an order</h2>
      <div class="code-block">curl -X POST https://api.example.com/v1/orders \
  -H "Authorization: Bearer nv_test_****" \
  -H "Idempotency-Key: 6f1c2a1e-9d3b-4b1e-8f7e-2c4d5a6b7c8d" \
  -H "Content-Type: application/json" \
  -d '{"items":[{"product_id":"PRD-1A2B3C","value":"25.00","currency":"USD","recipient":{"email":"friend@example.com"}}]}'</div>
      <div class="code-block mt-16"><span class="c-c">// PHP: verify a webhook signature</span>
$payload = file_get_contents('php://input');
$expected = hash_hmac('sha256', $_SERVER['HTTP_X_NESVRA_TIMESTAMP'] . '.' . $payload, getenv('NESVRA_WEBHOOK_SECRET'));
if (!hash_equals($expected, $_SERVER['HTTP_X_NESVRA_SIGNATURE'] ?? '')) { http_response_code(400); exit; }</div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</div></section>
<style>@media (max-width:1020px){.section-sm>.container[style*="240px"]{grid-template-columns:1fr!important}}</style>
