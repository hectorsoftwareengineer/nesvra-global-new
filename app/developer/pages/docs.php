<?php

declare(strict_types=1);
/**
 * Developer API Reference & Documentation (app/developer/pages/docs.php)
 * Completely self-contained inside the Developer workspace (zero external /developers/* links).
 * Hydrated from core/data/api-endpoints.php. Scoped strictly under .nv-ddoc-*.
 */

$ddocEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ddocSections = [
    'start'      => 'Getting started',
    'auth'       => 'Authentication & Idempotency',
    'reference'  => 'Endpoint reference',
    'webhooks'   => 'Webhooks & HMAC',
    'errors'     => 'Error codes',
];

$ddocSecParam = strtolower(trim((string) ($_GET['section'] ?? 'start')));
$ddocActiveSec = array_key_exists($ddocSecParam, $ddocSections) ? $ddocSecParam : 'start';

// Safely isolate require of api-endpoints.php
$ddocAllEndpoints = (static function (string $file): array {
    if (!is_file($file)) {
        return [];
    }
    $loaded = require $file;
    return is_array($loaded) ? $loaded : [];
})(dirname(__DIR__, 3) . '/core/data/api-endpoints.php');

$ddocAllowedModules = [
    'Catalogue',
    'Connectivity',
    'eSIM',
    'Bills',
    'Orders',
    'Public API',
    'Webhooks',
];

$ddocInternalPathPrefixes = [
    '/v1/cart',
    '/v1/checkout',
    '/v1/orders/lookup',
    '/v1/developer/applications',
    '/v1/developer/webhooks',
    '/v1/apps/',
];

$ddocConsoleMap = [
    '/v1/catalogue/products' => 'catalogue.products',
    '/v1/orders'             => 'orders.create',
    '/v1/orders/{reference}' => 'orders.get',
    '/v1/recharge/lookup'    => 'recharge.lookup',
    '/v1/esim/plans'         => 'esim.plans',
    '/v1/bills/validate'     => 'bills.validate',
    '/v1/webhooks'           => 'webhooks.list',
];

$ddocEndpoints = [];
$ddocModuleCounts = [];
$ddocWebhookEvents = [];
$ddocSeenPaths = [];

foreach ($ddocAllEndpoints as $__key => $__ep) {
    if (!is_array($__ep)) {
        continue;
    }
    $__mod = (string) ($__ep['module'] ?? '');
    if ($__mod === 'Webhooks') {
        $ddocWebhookEvents[] = [
            'name'    => preg_replace('/^event\./', '', (string) $__key),
            'purpose' => (string) ($__ep['purpose'] ?? ''),
            'res'     => (string) ($__ep['res'] ?? ''),
            'errors'  => (string) ($__ep['errors'] ?? ''),
        ];
        continue;
    }
    $__path = (string) ($__ep['path'] ?? '');
    $__isInternal = false;
    foreach ($ddocInternalPathPrefixes as $__pfx) {
        if (str_starts_with($__path, $__pfx)) {
            $__isInternal = true;
            break;
        }
    }
    if ($__isInternal) {
        continue;
    }
    // Map partner-facing Commerce endpoints (e.g. GET /v1/orders) to Orders module
    if ($__mod === 'Commerce') {
        $__mod = 'Orders';
    }
    if (!in_array($__mod, $ddocAllowedModules, true)) {
        continue;
    }
    $__method = strtoupper((string) ($__ep['method'] ?? 'GET'));
    $ddocSeenPaths[$__method . ' ' . $__path] = true;
    $ddocEndpoints[] = [
        'key'         => (string) $__key,
        'method'      => $__method,
        'path'        => $__path,
        'purpose'     => (string) ($__ep['purpose'] ?? ''),
        'auth'        => (string) ($__ep['auth'] ?? 'api_key'),
        'perm'        => (string) ($__ep['perm'] ?? ''),
        'req'         => (string) ($__ep['req'] ?? ''),
        'res'         => (string) ($__ep['res'] ?? ''),
        'errors'      => (string) ($__ep['errors'] ?? ''),
        'page'        => (string) ($__ep['page'] ?? ''),
        'module'      => $__mod,
        'idempotent'  => !empty($__ep['idempotent']),
        'console_ep'  => $ddocConsoleMap[$__path] ?? '',
    ];
    $ddocModuleCounts[$__mod] = ($ddocModuleCounts[$__mod] ?? 0) + 1;
}

// Include canonical external webhooks listing contract matched by Sandbox Console
if (empty($ddocSeenPaths['GET /v1/webhooks'])) {
    $ddocEndpoints[] = [
        'key'        => 'webhooks.list',
        'method'     => 'GET',
        'path'       => '/v1/webhooks',
        'purpose'    => 'List registered partner webhook endpoints and masked signing secrets for your workspace.',
        'auth'       => 'api_key',
        'perm'       => 'webhooks.read scope',
        'req'        => 'status? (active|paused)',
        'res'        => 'count, active, items[{id, url, events[], secret_mask, status, success_rate}]',
        'errors'     => '401, 403, 429, 500',
        'page'       => '',
        'module'     => 'Webhooks',
        'idempotent' => false,
        'console_ep' => 'webhooks.list',
    ];
    $ddocModuleCounts['Webhooks'] = ($ddocModuleCounts['Webhooks'] ?? 0) + 1;
}

$ddocScenarios = is_array($nvDevSandboxScenarios ?? null) ? array_values($nvDevSandboxScenarios) : [];
$ddocEndpointCount = count($ddocEndpoints);
$ddocProfile = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$ddocRateRpm = (int) ($ddocProfile['rate_limit_rpm'] ?? 600);

$ddocEnvSnippet = <<<'CODE'
# Sandbox (safe test mode, zero real funds)
NESVRA_BASE_URL=https://sandbox.api.nesvra.com/v1
NESVRA_API_KEY=nv_test_your_sandbox_key
NESVRA_WEBHOOK_SECRET=whsec_your_signing_secret

# Production (swap only after approval)
# NESVRA_BASE_URL=https://api.nesvra.com/v1
# NESVRA_API_KEY=nv_live_your_live_key
CODE;

$ddocErrorRows = [
    [
        'code'    => '400',
        'tone'    => 'warn',
        'name'    => 'Bad Request',
        'sample'  => 'invalid_request',
        'cause'   => 'Malformed JSON syntax, missing required headers, or unsupported query parameter value.',
        'retry'   => 'No',
        'backoff' => 'Fix the request payload or header format before resending.',
    ],
    [
        'code'    => '401',
        'tone'    => 'warn',
        'name'    => 'Unauthorized',
        'sample'  => 'invalid_api_key',
        'cause'   => 'Missing Authorization header, revoked API key, or expired bearer token.',
        'retry'   => 'No',
        'backoff' => 'Rotate or supply an active nv_test_ or nv_live_ key from Apps & credentials.',
    ],
    [
        'code'    => '403',
        'tone'    => 'warn',
        'name'    => 'Forbidden',
        'sample'  => 'insufficient_scope',
        'cause'   => 'Authenticated key lacks the required scope (e.g. orders.write) or request IP is not allowlisted.',
        'retry'   => 'No',
        'backoff' => 'Update app scopes or add your egress CIDR to the IP allowlist.',
    ],
    [
        'code'    => '404',
        'tone'    => 'warn',
        'name'    => 'Not Found',
        'sample'  => 'resource_not_found',
        'cause'   => 'Requested SKU, order reference, webhook ID, or operator slug does not exist in this environment.',
        'retry'   => 'No',
        'backoff' => 'Confirm the resource ID and verify you are querying sandbox vs production.',
    ],
    [
        'code'    => '422',
        'tone'    => 'warn',
        'name'    => 'Unprocessable Entity',
        'sample'  => 'validation_failed',
        'cause'   => 'Semantically invalid input such as an invalid meter number, unsupported denomination, or wrong country code.',
        'retry'   => 'No',
        'backoff' => 'Inspect error.details and correct field values before submitting again.',
    ],
    [
        'code'    => '429',
        'tone'    => 'warn',
        'name'    => 'Too Many Requests',
        'sample'  => 'rate_limited',
        'cause'   => 'Workspace exceeded its rolling rate limit (' . $ddocRateRpm . ' req/min) or burst quota.',
        'retry'   => 'Yes',
        'backoff' => 'Wait for Retry-After seconds, then retry with exponential backoff and random jitter.',
    ],
    [
        'code'    => '500',
        'tone'    => 'bad',
        'name'    => 'Internal Server Error',
        'sample'  => 'provider_timeout',
        'cause'   => 'Unexpected platform error or upstream supplier timeout while processing the request.',
        'retry'   => 'Conditional',
        'backoff' => 'For POST /v1/orders, poll GET /v1/orders/{reference} first. Retry only with the same Idempotency-Key.',
    ],
];

$ddocMethodCls = static function (string $m): string {
    return match (strtoupper($m)) {
        'POST'   => 'is-post',
        'DELETE' => 'is-delete',
        'PUT'    => 'is-put',
        'PATCH'  => 'is-patch',
        default  => 'is-get',
    };
};

$ddocJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$ddocActiveSecJson = json_encode($ddocActiveSec, $ddocJsonFlags) ?: '"start"';

// Reusable code samples
$ddocQuickCurl = <<<'CODE'
curl -X GET "https://sandbox.api.nesvra.com/v1/catalogue/products?country=NG" \
  -H "Authorization: Bearer nv_test_91a8...4f2c" \
  -H "Accept: application/json"
CODE;

$ddocQuickNode = <<<'CODE'
const res = await fetch('https://sandbox.api.nesvra.com/v1/catalogue/products?country=NG', {
  headers: {
    'Authorization': `Bearer ${process.env.NESVRA_API_KEY}`,
    'Accept': 'application/json',
  },
});

if (!res.ok) throw new Error(`HTTP ${res.status}`);
const data = await res.json();
console.log(data.items);
CODE;

$ddocQuickPhp = <<<'CODE'
<?php
$ch = curl_init('https://sandbox.api.nesvra.com/v1/catalogue/products?country=NG');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . getenv('NESVRA_API_KEY'),
        'Accept: application/json',
    ],
]);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$data = json_decode($body, true);
CODE;

$ddocQuickPython = <<<'CODE'
import os
import requests

res = requests.get(
    "https://sandbox.api.nesvra.com/v1/catalogue/products",
    params={"country": "NG"},
    headers={
        "Authorization": f"Bearer {os.environ['NESVRA_API_KEY']}",
        "Accept": "application/json",
    },
    timeout=10,
)
res.raise_for_status()
print(res.json())
CODE;

$ddocAuthCurl = <<<'CODE'
curl -X POST "https://sandbox.api.nesvra.com/v1/orders" \
  -H "Authorization: Bearer nv_test_91a8...4f2c" \
  -H "Content-Type: application/json" \
  -H "Idempotency-Key: 9b2f4e10-8c34-4a7b-9f1e-0d52b6318c44" \
  -d '{
    "sku": "GC-AMZ-050",
    "amount_usd": 50.00,
    "recipient": "buyer@nimbuslabs.example"
  }'
CODE;

$ddocAuthNode = <<<'CODE'
import crypto from 'node:crypto';

const idempotencyKey = crypto.randomUUID();
const res = await fetch('https://sandbox.api.nesvra.com/v1/orders', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${process.env.NESVRA_API_KEY}`,
    'Content-Type': 'application/json',
    'Idempotency-Key': idempotencyKey,
  },
  body: JSON.stringify({
    sku: 'GC-AMZ-050',
    amount_usd: 50.00,
    recipient: 'buyer@nimbuslabs.example',
  }),
});

const order = await res.json();
console.log(order.id, order.status);
CODE;

$ddocAuthPhp = <<<'CODE'
<?php
$idempotencyKey = bin2hex(random_bytes(16));
$payload = json_encode([
    'sku' => 'GC-AMZ-050',
    'amount_usd' => 50.00,
    'recipient' => 'buyer@nimbuslabs.example',
]);

$ch = curl_init('https://sandbox.api.nesvra.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . getenv('NESVRA_API_KEY'),
        'Content-Type: application/json',
        'Idempotency-Key: ' . $idempotencyKey,
    ],
]);
$order = json_decode(curl_exec($ch), true);
curl_close($ch);
CODE;

$ddocAuthPython = <<<'CODE'
import os
import uuid
import requests

res = requests.post(
    "https://sandbox.api.nesvra.com/v1/orders",
    headers={
        "Authorization": f"Bearer {os.environ['NESVRA_API_KEY']}",
        "Content-Type": "application/json",
        "Idempotency-Key": str(uuid.uuid4()),
    },
    json={
        "sku": "GC-AMZ-050",
        "amount_usd": 50.00,
        "recipient": "buyer@nimbuslabs.example",
    },
    timeout=15,
)
res.raise_for_status()
print(res.json())
CODE;

$ddocHmacCurl = <<<'CODE'
# Test your local webhook listener with a simulated HMAC-SHA256 signature
SECRET="whsec_7a2f84c1b0e291de"
TS="$(date +%s)"
BODY='{"id":"EVT-7808","type":"order.completed","data":{"order_id":"ORD-88241"}}'
SIG="$(printf '%s.%s' "$TS" "$BODY" | openssl dgst -sha256 -hmac "$SECRET" | awk '{print $2}')"

curl -X POST "https://hooks.nimbuslabs.example/nesvra/orders" \
  -H "Content-Type: application/json" \
  -H "X-Nesvra-Timestamp: $TS" \
  -H "X-Nesvra-Signature: $SIG" \
  -d "$BODY"
CODE;

$ddocHmacNode = <<<'CODE'
import crypto from 'node:crypto';

export function verifyWebhook(rawBody, timestampHeader, signatureHeader, secret) {
  const ageSec = Math.abs(Math.floor(Date.now() / 1000) - Number(timestampHeader));
  if (!Number.isFinite(ageSec) || ageSec > 300) {
    return false;
  }

  const signedPayload = `${timestampHeader}.${rawBody}`;
  const expected = crypto
    .createHmac('sha256', secret)
    .update(signedPayload, 'utf8')
    .digest('hex');

  const a = Buffer.from(expected, 'hex');
  const b = Buffer.from(String(signatureHeader || ''), 'hex');
  if (a.length !== b.length) return false;

  return crypto.timingSafeEqual(a, b);
}
CODE;

$ddocHmacPhp = <<<'CODE'
<?php
function verifyNesvraWebhook(string $rawBody, string $timestamp, string $signature, string $secret): bool
{
    if (!ctype_digit($timestamp) || abs(time() - (int) $timestamp) > 300) {
        return false;
    }

    $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);
    return hash_equals($expected, strtolower(trim($signature)));
}

$raw = file_get_contents('php://input');
$ts  = $_SERVER['HTTP_X_NESVRA_TIMESTAMP'] ?? '';
$sig = $_SERVER['HTTP_X_NESVRA_SIGNATURE'] ?? '';

if (!verifyNesvraWebhook($raw, $ts, $sig, getenv('NESVRA_WEBHOOK_SECRET'))) {
    http_response_code(401);
    exit('Invalid signature');
}
http_response_code(200);
echo '{"received":true}';
CODE;

$ddocHmacPython = <<<'CODE'
import hashlib
import hmac
import time

def verify_nesvra_webhook(raw_body: bytes, timestamp: str, signature: str, secret: str) -> bool:
    try:
        ts_int = int(timestamp)
    except ValueError:
        return False
    if abs(int(time.time()) - ts_int) > 300:
        return False

    message = f"{timestamp}.".encode("utf-8") + raw_body
    expected = hmac.new(secret.encode("utf-8"), message, hashlib.sha256).hexdigest()
    return hmac.compare_digest(expected, signature.strip().lower())
CODE;

$ddocErrorEnvelope = <<<'CODE'
{
  "error": {
    "code": "rate_limited",
    "message": "Rate limit exceeded. Retry after 4 seconds.",
    "retry_after": 4,
    "request_id": "REQ-50905"
  }
}
CODE;
?>

<style>
.nv-ddoc-page {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

/* Header Banner */
.nv-ddoc-hero {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding: 20px 24px;
    border-radius: var(--nv-radius, 18px);
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-hero__main {
    min-width: 240px;
    flex: 1 1 360px;
}

.nv-ddoc-hero__meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 8px;
}

.nv-ddoc-hero__title {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.025em;
    color: var(--nv-ink);
}

.nv-ddoc-hero__sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    line-height: 1.5;
    color: var(--nv-muted);
    max-width: 68ch;
}

.nv-ddoc-hero__actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    align-self: center;
}

.nv-ddoc-host {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 8px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    cursor: pointer;
    transition: border-color 0.15s ease, color 0.15s ease;
}

.nv-ddoc-host:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

/* Section Switcher Pills */
.nv-ddoc-nav {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 6px;
    border-radius: 14px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-nav__btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 36px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--nv-muted);
    font-family: var(--nv-font);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
}

.nv-ddoc-nav__btn:hover {
    color: var(--nv-ink);
    background: var(--nv-card-2);
}

.nv-ddoc-nav__btn[aria-selected="true"] {
    background: var(--nv-ink);
    color: var(--nv-card);
}

.nv-ddoc-nav__cnt {
    font-family: var(--nv-mono);
    font-size: 11px;
    padding: 1px 6px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}

.nv-ddoc-nav__btn[aria-selected="true"] .nv-ddoc-nav__cnt {
    background: rgba(255, 255, 255, 0.18);
    color: inherit;
}

/* Sections */
.nv-ddoc-sec {
    display: flex;
    flex-direction: column;
    gap: var(--nv-gap, 18px);
}

.nv-ddoc-sec[hidden] {
    display: none !important;
}

/* Buttons */
.nv-ddoc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
}

.nv-ddoc-btn:hover {
    border-color: var(--nv-accent);
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

.nv-ddoc-btn--primary {
    border-color: var(--nv-accent);
    background: var(--nv-accent);
    color: #ffffff;
}

.nv-ddoc-btn--primary:hover {
    background: var(--nv-accent-hi, #e67c00);
    border-color: var(--nv-accent-hi, #e67c00);
    color: #ffffff;
}

.nv-ddoc-btn--sm {
    height: 30px;
    padding: 0 11px;
    border-radius: 8px;
    font-size: 12px;
}

/* Cards */
.nv-ddoc-card {
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: var(--nv-radius, 18px);
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    min-width: 0;
}

.nv-ddoc-card__title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-ddoc-card__sub {
    margin: 0;
    font-size: 13px;
    line-height: 1.55;
    color: var(--nv-muted);
}

.nv-ddoc-card code {
    font-family: var(--nv-mono);
    font-size: 12px;
    padding: 1px 6px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}

/* Quickstart 4-step grid */
.nv-ddoc-steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
}

.nv-ddoc-step {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 18px;
    border-radius: 16px;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-step__num {
    width: 28px;
    height: 28px;
    border-radius: 9px;
    display: grid;
    place-items: center;
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
    font-family: var(--nv-mono);
    font-size: 12px;
    font-weight: 700;
}

.nv-ddoc-step h3 {
    margin: 2px 0 0;
    font-size: 14px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-ddoc-step p {
    margin: 0;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--nv-muted);
    flex: 1;
}

.nv-ddoc-step a {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-accent-text);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.nv-ddoc-step a:hover {
    text-decoration: underline;
}

.nv-ddoc-step__apis {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin: 2px 0 4px;
    padding: 8px 10px;
    border-radius: 10px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-step__apis code {
    font-family: var(--nv-mono);
    font-size: 10.8px;
    line-height: 1.45;
    padding: 0;
    border: 0;
    background: none;
    color: var(--nv-ink);
    word-break: break-word;
}

.nv-ddoc-tag.is-ext {
    background: var(--nv-good-soft);
    border-color: transparent;
    color: var(--nv-good);
    font-family: var(--nv-font);
    font-weight: 700;
    letter-spacing: 0.01em;
}

.nv-ddoc-base-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.nv-ddoc-base-box {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-base-box small {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    color: var(--nv-muted);
}

.nv-ddoc-base-box code {
    font-family: var(--nv-mono);
    font-size: 12px;
    padding: 0;
    border: 0;
    background: none;
    color: var(--nv-ink);
    word-break: break-all;
}

/* 2-col info grid */
.nv-ddoc-2col {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

/* Code Blocks with Language Tabs */
.nv-ddoc-codebox {
    border-radius: 14px;
    border: 1px solid var(--nv-line);
    overflow: hidden;
    background: #141416;
}

html[data-theme="dark"] .nv-ddoc-codebox {
    background: #101012;
    border-color: var(--nv-line-2);
}

.nv-ddoc-codebox__bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 8px 12px;
    background: rgba(255, 255, 255, 0.04);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.nv-ddoc-lang-tabs {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
}

.nv-ddoc-lang-btn {
    height: 28px;
    padding: 0 11px;
    border-radius: 7px;
    border: 0;
    background: transparent;
    color: #9ca3af;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.14s ease, color 0.14s ease;
}

.nv-ddoc-lang-btn:hover {
    color: #f3f4f6;
}

.nv-ddoc-lang-btn[aria-selected="true"] {
    background: rgba(255, 255, 255, 0.14);
    color: #ffffff;
}

.nv-ddoc-code-label {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: #9ca3af;
}

.nv-ddoc-copy-code {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 28px;
    padding: 0 10px;
    border-radius: 7px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    background: rgba(255, 255, 255, 0.06);
    color: #f3f4f6;
    font-family: var(--nv-font);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.14s ease, border-color 0.14s ease;
}

.nv-ddoc-copy-code:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.28);
}

.nv-ddoc-pre {
    margin: 0;
    padding: 15px 16px;
    color: #f3f4f6;
    font-family: var(--nv-mono);
    font-size: 12.2px;
    line-height: 1.58;
    overflow-x: auto;
    white-space: pre;
    tab-size: 2;
}

.nv-ddoc-pre[hidden] {
    display: none !important;
}

/* Scope chips */
.nv-ddoc-scopes {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.nv-ddoc-scope {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 8px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink);
}

/* Endpoint Reference */
.nv-ddoc-chead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-ddoc-chead__title {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-ddoc-chead__sub {
    margin: 3px 0 0;
    font-size: 12.5px;
    color: var(--nv-muted);
}

.nv-ddoc-ref-toolbar {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 14px 22px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-ddoc-ref-top {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-ddoc-search {
    position: relative;
    flex: 1 1 240px;
    max-width: 380px;
    min-width: 190px;
}

.nv-ddoc-search svg {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 15px;
    height: 15px;
    color: var(--nv-muted);
    pointer-events: none;
}

.nv-ddoc-input,
.nv-ddoc-select {
    height: 38px;
    border-radius: 10px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 13px;
    padding: 0 12px;
}

.nv-ddoc-search .nv-ddoc-input {
    width: 100%;
    padding-left: 36px;
}

.nv-ddoc-input:focus,
.nv-ddoc-select:focus {
    outline: none;
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

.nv-ddoc-mod-pills {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-ddoc-pill-btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 30px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card);
    color: var(--nv-muted);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: border-color 0.14s ease, color 0.14s ease, background-color 0.14s ease;
}

.nv-ddoc-pill-btn:hover {
    color: var(--nv-ink);
    border-color: var(--nv-line-2);
}

.nv-ddoc-pill-btn[aria-pressed="true"] {
    background: var(--nv-accent-soft);
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

.nv-ddoc-pill-btn span {
    font-family: var(--nv-mono);
    font-size: 10.5px;
    opacity: 0.8;
}

.nv-ddoc-ep-list {
    display: flex;
    flex-direction: column;
}

.nv-ddoc-ep {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 18px 22px;
    border-bottom: 1px solid var(--nv-line);
    transition: background-color 0.14s ease;
}

.nv-ddoc-ep:last-child {
    border-bottom: 0;
}

.nv-ddoc-ep:hover {
    background: var(--nv-surface);
}

.nv-ddoc-ep[hidden] {
    display: none !important;
}

.nv-ddoc-ep__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.nv-ddoc-ep__route {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    min-width: 0;
}

.nv-ddoc-method {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 58px;
    padding: 3px 9px;
    border-radius: 7px;
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    white-space: nowrap;
}

.nv-ddoc-method.is-get    { background: var(--nv-info-soft); color: var(--nv-info); }
.nv-ddoc-method.is-post   { background: var(--nv-good-soft); color: var(--nv-good); }
.nv-ddoc-method.is-delete { background: var(--nv-bad-soft);  color: var(--nv-bad); }
.nv-ddoc-method.is-put,
.nv-ddoc-method.is-patch  { background: var(--nv-warn-soft); color: var(--nv-warn); }

.nv-ddoc-path-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 4px 10px;
    border-radius: 8px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 12.2px;
    font-weight: 600;
    cursor: pointer;
    word-break: break-all;
    text-align: left;
    transition: border-color 0.14s ease, color 0.14s ease, background-color 0.14s ease;
}

.nv-ddoc-path-chip:hover {
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
    background: var(--nv-accent-soft);
}

.nv-ddoc-path-chip svg {
    width: 12px;
    height: 12px;
    opacity: 0.7;
    flex: none;
}

.nv-ddoc-ep__badges {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.nv-ddoc-tag {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-ddoc-tag.is-auth-api {
    background: var(--nv-accent-soft);
    border-color: transparent;
    color: var(--nv-accent-text);
}

.nv-ddoc-tag.is-auth-open {
    background: var(--nv-good-soft);
    border-color: transparent;
    color: var(--nv-good);
}

.nv-ddoc-tag.is-auth-sess {
    background: var(--nv-info-soft);
    border-color: transparent;
    color: var(--nv-info);
}

.nv-ddoc-ep__desc {
    margin: 0;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-ink-2);
}

.nv-ddoc-ep__specs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 8px;
}

.nv-ddoc-spec {
    padding: 8px 11px;
    border-radius: 9px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-size: 12px;
    color: var(--nv-muted);
    word-break: break-word;
}

.nv-ddoc-spec strong {
    display: block;
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--nv-ink-2);
    margin-bottom: 2px;
}

.nv-ddoc-spec code {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-ink);
    background: none;
    border: 0;
    padding: 0;
}

.nv-ddoc-empty {
    padding: 40px 20px;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: var(--nv-muted);
    font-size: 13.5px;
}

.nv-ddoc-empty strong {
    color: var(--nv-ink);
    font-size: 15px;
}

.nv-ddoc-empty[hidden] {
    display: none !important;
}

/* Tables (Webhook events & Error codes) */
.nv-ddoc-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.nv-ddoc-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 680px;
}

.nv-ddoc-table th {
    padding: 12px 18px;
    text-align: left;
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.02em;
    color: var(--nv-muted);
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-card);
    white-space: nowrap;
}

.nv-ddoc-table td {
    padding: 14px 18px;
    border-bottom: 1px solid var(--nv-line);
    vertical-align: top;
    font-size: 13px;
    line-height: 1.5;
    color: var(--nv-ink-2);
}

.nv-ddoc-table tbody tr:last-child td {
    border-bottom: 0;
}

.nv-ddoc-code-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}

.nv-ddoc-code-pill.is-warn { background: var(--nv-warn-soft); color: var(--nv-warn); }
.nv-ddoc-code-pill.is-bad  { background: var(--nv-bad-soft);  color: var(--nv-bad); }
.nv-ddoc-code-pill.is-good { background: var(--nv-good-soft); color: var(--nv-good); }
.nv-ddoc-code-pill.is-info { background: var(--nv-info-soft); color: var(--nv-info); }

.nv-ddoc-callout {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    border-radius: 12px;
    background: var(--nv-info-soft);
    color: var(--nv-ink);
    font-size: 12.5px;
    line-height: 1.5;
}

.nv-ddoc-callout.is-warn {
    background: var(--nv-warn-soft);
}

.nv-ddoc-callout svg {
    width: 17px;
    height: 17px;
    flex: none;
    margin-top: 1px;
    color: var(--nv-info);
}

.nv-ddoc-callout.is-warn svg {
    color: var(--nv-warn);
}

@media (max-width: 1080px) {
    .nv-ddoc-steps {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-ddoc-2col,
    .nv-ddoc-base-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 680px) {
    .nv-ddoc-steps {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-ddoc-table {
        min-width: 0;
    }
}
</style>

<div class="nv-ddoc-page" id="nv-ddoc-root">

    <!-- Header Banner -->
    <header class="nv-ddoc-hero">
        <div class="nv-ddoc-hero__main">
            <div class="nv-ddoc-hero__meta">
                <span class="nv-pill is-good">API v1.4</span>
                <button type="button" class="nv-ddoc-host" data-ddoc-copy="https://sandbox.api.nesvra.com" title="Copy sandbox base URL">
                    https://sandbox.api.nesvra.com
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                </button>
            </div>
            <h2 class="nv-ddoc-hero__title">NESVRA Developer Documentation</h2>
            <p class="nv-ddoc-hero__sub">
                Self-contained reference for integrating gift cards, airtime and data recharge, eSIM plans, bill payments, orders, and signed webhooks directly from your workspace.
            </p>
        </div>
        <div class="nv-ddoc-hero__actions">
            <a href="index.php?page=console" class="nv-ddoc-btn nv-ddoc-btn--primary">Open Sandbox Console</a>
            <a href="index.php?page=apps&amp;tab=keys" class="nv-ddoc-btn">API Keys</a>
        </div>
    </header>

    <!-- Section Switcher Pills -->
    <nav class="nv-ddoc-nav" role="tablist" aria-label="Documentation sections">
        <?php foreach ($ddocSections as $__secKey => $__secLabel): ?>
            <button type="button" role="tab"
                    class="nv-ddoc-nav__btn"
                    id="nv-ddoc-tab-<?= $ddocEsc($__secKey) ?>"
                    aria-controls="nv-ddoc-sec-<?= $ddocEsc($__secKey) ?>"
                    aria-selected="<?= $ddocActiveSec === $__secKey ? 'true' : 'false' ?>"
                    data-ddoc-sec="<?= $ddocEsc($__secKey) ?>">
                <?= $ddocEsc($__secLabel) ?>
                <?php if ($__secKey === 'reference'): ?>
                    <span class="nv-ddoc-nav__cnt"><?= $ddocEndpointCount ?></span>
                <?php endif; ?>
            </button>
        <?php endforeach; ?>
    </nav>

    <!-- SECTION 1: GETTING STARTED -->
    <section class="nv-ddoc-sec" id="nv-ddoc-sec-start" role="tabpanel" aria-labelledby="nv-ddoc-tab-start" data-ddoc-panel="start" <?= $ddocActiveSec !== 'start' ? 'hidden' : '' ?>>
        <article class="nv-ddoc-card">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <h3 class="nv-ddoc-card__title">4-Step "Zero to First Live Order" Playbook</h3>
                    <p class="nv-ddoc-card__sub" style="margin-top:4px">
                        The exact external partner APIs to wire into your backend before switching from <code>nv_test_</code> to <code>nv_live_</code>.
                    </p>
                </div>
                <span class="nv-pill is-good">External Partner API</span>
            </div>

            <div class="nv-ddoc-steps">
                <article class="nv-ddoc-step">
                    <span class="nv-ddoc-step__num">1</span>
                    <h3>Configure .env &amp; Auth</h3>
                    <p>Keep secret bearer keys strictly server-side. Point staging to sandbox and swap only the base URL and key for live traffic.</p>
                    <div class="nv-ddoc-step__apis">
                        <code>sandbox.api.nesvra.com/v1</code>
                        <code>api.nesvra.com/v1</code>
                        <code>Bearer nv_test_...</code>
                    </div>
                    <a href="index.php?page=apps&amp;tab=keys">Apps &amp; credentials &rarr;</a>
                </article>
                <article class="nv-ddoc-step">
                    <span class="nv-ddoc-step__num">2</span>
                    <h3>Discover &amp; Validate</h3>
                    <p>Query available SKUs, detect mobile carriers, verify meter references, and list travel eSIM plans before debiting a user.</p>
                    <div class="nv-ddoc-step__apis">
                        <code>GET /v1/catalogue/products</code>
                        <code>POST /v1/recharge/lookup</code>
                        <code>POST /v1/bills/validate</code>
                        <code>GET /v1/esim/plans</code>
                    </div>
                    <a href="index.php?page=docs&amp;section=reference" data-ddoc-jump="reference">Endpoint reference &rarr;</a>
                </article>
                <article class="nv-ddoc-step">
                    <span class="nv-ddoc-step__num">3</span>
                    <h3>Fulfill Safely</h3>
                    <p>Send a unique <code>Idempotency-Key</code> on every order. Poll order status on <code>202 Accepted</code> or timeout before any retry.</p>
                    <div class="nv-ddoc-step__apis">
                        <code>POST /v1/orders</code>
                        <code>Idempotency-Key: uuid</code>
                        <code>GET /v1/orders/{reference}</code>
                    </div>
                    <a href="index.php?page=docs&amp;section=auth" data-ddoc-jump="auth">Auth &amp; idempotency &rarr;</a>
                </article>
                <article class="nv-ddoc-step">
                    <span class="nv-ddoc-step__num">4</span>
                    <h3>Verify Webhooks Async</h3>
                    <p>Confirm final status server-side by verifying <code>X-Nesvra-Signature</code> with HMAC-SHA256 on raw request bytes.</p>
                    <div class="nv-ddoc-step__apis">
                        <code>X-Nesvra-Signature</code>
                        <code>order.completed</code>
                        <code>order.failed</code>
                    </div>
                    <a href="index.php?page=docs&amp;section=webhooks" data-ddoc-jump="webhooks">Webhook HMAC guide &rarr;</a>
                </article>
            </div>

            <div class="nv-ddoc-base-grid">
                <div class="nv-ddoc-base-box">
                    <small>Sandbox Base URL (nv_test_)</small>
                    <code>https://sandbox.api.nesvra.com/v1</code>
                </div>
                <div class="nv-ddoc-base-box">
                    <small>Production Base URL (nv_live_)</small>
                    <code>https://api.nesvra.com/v1</code>
                </div>
            </div>

            <div class="nv-ddoc-codebox">
                <div class="nv-ddoc-codebox__bar">
                    <span class="nv-ddoc-code-label">.env (backend server only)</span>
                    <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy="<?= $ddocEsc($ddocEnvSnippet) ?>">Copy .env</button>
                </div>
                <pre class="nv-ddoc-pre"><?= $ddocEsc($ddocEnvSnippet) ?></pre>
            </div>
        </article>

        <?php if (!empty($ddocScenarios)): ?>
        <article class="nv-card nv-card--flush">
            <div class="nv-ddoc-chead">
                <div>
                    <h3 class="nv-ddoc-chead__title">Sandbox test scenarios</h3>
                    <p class="nv-ddoc-chead__sub">Use these deterministic triggers to test happy paths, async polling, balance errors, validation, rate limits, and timeouts.</p>
                </div>
                <a href="index.php?page=console" class="nv-ddoc-btn nv-ddoc-btn--sm">Open Console</a>
            </div>
            <div class="nv-ddoc-table-wrap">
                <table class="nv-ddoc-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Trigger</th>
                            <th>Endpoint</th>
                            <th>HTTP Code</th>
                            <th>Expected behavior</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ddocScenarios as $__sc): ?>
                            <?php
                            $__scId   = (string) ($__sc['id'] ?? '');
                            $__scTone = (string) ($__sc['tone'] ?? 'info');
                            $__scPill = match ($__scTone) {
                                'good' => 'is-good',
                                'warn' => 'is-warn',
                                'bad'  => 'is-bad',
                                default => 'is-info',
                            };
                            ?>
                            <tr>
                                <td data-label="Trigger">
                                    <div style="font-weight:700;color:var(--nv-ink);margin-bottom:3px"><?= $ddocEsc($__sc['label'] ?? $__scId) ?></div>
                                    <code style="font-family:var(--nv-mono);font-size:11.5px;color:var(--nv-muted)"><?= $ddocEsc($__sc['trigger'] ?? '') ?></code>
                                </td>
                                <td data-label="Endpoint">
                                    <code style="font-family:var(--nv-mono);font-size:12px"><?= $ddocEsc($__sc['endpoint'] ?? '') ?></code>
                                </td>
                                <td data-label="HTTP Code">
                                    <span class="nv-ddoc-code-pill <?= $__scPill ?>"><?= (int) ($__sc['http'] ?? 200) ?></span>
                                </td>
                                <td data-label="Expected behavior"><?= $ddocEsc($__sc['summary'] ?? '') ?></td>
                                <td data-label="Action" style="text-align:right;white-space:nowrap">
                                    <a href="index.php?page=console&amp;scenario=<?= rawurlencode($__scId) ?>" class="nv-ddoc-btn nv-ddoc-btn--sm">Test in Console</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </article>
        <?php endif; ?>

        <article class="nv-ddoc-card">
            <div>
                <h3 class="nv-ddoc-card__title">Your first API request</h3>
                <p class="nv-ddoc-card__sub" style="margin-top:4px">
                    All endpoints accept and return UTF-8 JSON over HTTPS. Replace the masked token with your sandbox key from
                    <a href="index.php?page=apps&amp;tab=keys" style="color:var(--nv-accent-text);font-weight:600;text-decoration:none">Apps &amp; credentials</a>.
                </p>
            </div>

            <div class="nv-ddoc-codebox" data-ddoc-codegroup>
                <div class="nv-ddoc-codebox__bar">
                    <div class="nv-ddoc-lang-tabs" role="tablist" aria-label="First request language">
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="true" data-ddoc-lang="curl">cURL</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="node">Node.js</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="php">PHP</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="python">Python</button>
                    </div>
                    <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy-active>Copy</button>
                </div>
                <pre class="nv-ddoc-pre" data-ddoc-code="curl"><?= $ddocEsc($ddocQuickCurl) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="node" hidden><?= $ddocEsc($ddocQuickNode) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="php" hidden><?= $ddocEsc($ddocQuickPhp) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="python" hidden><?= $ddocEsc($ddocQuickPython) ?></pre>
            </div>

            <div class="nv-ddoc-callout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <span>
                    Keep secret API keys strictly on your backend server. Check your go-live progress anytime in the
                    <a href="index.php?page=checklist" style="color:var(--nv-accent-text);font-weight:600;text-decoration:none">Go-live checklist</a>.
                </span>
            </div>
        </article>
    </section>

    <!-- SECTION 2: AUTHENTICATION & IDEMPOTENCY -->
    <section class="nv-ddoc-sec" id="nv-ddoc-sec-auth" role="tabpanel" aria-labelledby="nv-ddoc-tab-auth" data-ddoc-panel="auth" <?= $ddocActiveSec !== 'auth' ? 'hidden' : '' ?>>
        <div class="nv-ddoc-2col">
            <article class="nv-ddoc-card">
                <h3 class="nv-ddoc-card__title">Bearer / API key authentication</h3>
                <p class="nv-ddoc-card__sub">
                    Authenticate server-to-server calls using your app secret in the <code>Authorization</code> header as a bearer token. Sandbox keys start with <code>nv_test_</code> and production keys start with <code>nv_live_</code>.
                </p>
                <div class="nv-ddoc-scopes" aria-label="Available API scopes">
                    <span class="nv-ddoc-scope">catalogue.read</span>
                    <span class="nv-ddoc-scope">orders.write</span>
                    <span class="nv-ddoc-scope">recharge.write</span>
                    <span class="nv-ddoc-scope">esim.read</span>
                    <span class="nv-ddoc-scope">webhooks.read</span>
                </div>
                <p class="nv-ddoc-card__sub">
                    When rotating keys, the previous secret remains valid during a 24-hour grace period so you can deploy updates without downtime.
                </p>
            </article>

            <article class="nv-ddoc-card">
                <h3 class="nv-ddoc-card__title">Idempotency-Key header</h3>
                <p class="nv-ddoc-card__sub">
                    Pass a unique <code>Idempotency-Key</code> (such as UUID v4) on every mutating request like <code>POST /v1/orders</code>.
                </p>
                <p class="nv-ddoc-card__sub">
                    Retrying the exact same request with the same key within <strong>24 hours</strong> safely returns the original cached response instead of creating a duplicate order or double charge.
                </p>
                <div class="nv-ddoc-callout is-warn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span>Never reuse the same <code>Idempotency-Key</code> for a different customer, SKU, or order amount.</span>
                </div>
            </article>
        </div>

        <article class="nv-ddoc-card">
            <div>
                <h3 class="nv-ddoc-card__title">Authenticated idempotent order example</h3>
                <p class="nv-ddoc-card__sub" style="margin-top:4px">
                    Create a gift card order safely using bearer auth and a generated <code>Idempotency-Key</code>.
                </p>
            </div>

            <div class="nv-ddoc-codebox" data-ddoc-codegroup>
                <div class="nv-ddoc-codebox__bar">
                    <div class="nv-ddoc-lang-tabs" role="tablist" aria-label="Authentication example language">
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="true" data-ddoc-lang="curl">cURL</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="node">Node.js</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="php">PHP</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="python">Python</button>
                    </div>
                    <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy-active>Copy</button>
                </div>
                <pre class="nv-ddoc-pre" data-ddoc-code="curl"><?= $ddocEsc($ddocAuthCurl) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="node" hidden><?= $ddocEsc($ddocAuthNode) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="php" hidden><?= $ddocEsc($ddocAuthPhp) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="python" hidden><?= $ddocEsc($ddocAuthPython) ?></pre>
            </div>
        </article>
    </section>

    <!-- SECTION 3: ENDPOINT REFERENCE -->
    <section class="nv-ddoc-sec" id="nv-ddoc-sec-reference" role="tabpanel" aria-labelledby="nv-ddoc-tab-reference" data-ddoc-panel="reference" <?= $ddocActiveSec !== 'reference' ? 'hidden' : '' ?>>
        <article class="nv-card nv-card--flush">
            <div class="nv-ddoc-chead">
                <div>
                    <h3 class="nv-ddoc-chead__title">Endpoint reference</h3>
                    <p class="nv-ddoc-chead__sub">
                        <span id="nv-ddoc-ref-count"><?= $ddocEndpointCount ?></span> external partner APIs across <?= count($ddocModuleCounts) ?> modules. Internal customer session routes are excluded.
                    </p>
                </div>
                <a href="index.php?page=console" class="nv-ddoc-btn nv-ddoc-btn--sm">Try in Console</a>
            </div>

            <div class="nv-ddoc-ref-toolbar">
                <div class="nv-ddoc-ref-top">
                    <div class="nv-ddoc-search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="search" class="nv-ddoc-input" id="nv-ddoc-ep-search" placeholder="Filter by path, purpose, module, or field..." aria-label="Search endpoints">
                    </div>
                    <select class="nv-ddoc-select" id="nv-ddoc-ep-method" aria-label="Filter endpoints by HTTP method">
                        <option value="ALL">Method: All</option>
                        <option value="GET">GET</option>
                        <option value="POST">POST</option>
                        <option value="PUT">PUT</option>
                        <option value="PATCH">PATCH</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                </div>

                <div class="nv-ddoc-mod-pills" role="group" aria-label="Filter endpoints by module">
                    <button type="button" class="nv-ddoc-pill-btn" data-ddoc-mod="ALL" aria-pressed="true">All <span><?= $ddocEndpointCount ?></span></button>
                    <?php foreach ($ddocAllowedModules as $__mod): ?>
                        <?php if (!empty($ddocModuleCounts[$__mod])): ?>
                            <button type="button" class="nv-ddoc-pill-btn" data-ddoc-mod="<?= $ddocEsc($__mod) ?>" aria-pressed="false">
                                <?= $ddocEsc($__mod) ?> <span><?= (int) $ddocModuleCounts[$__mod] ?></span>
                            </button>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="nv-ddoc-ep-list" id="nv-ddoc-ep-list">
                <?php foreach ($ddocEndpoints as $__ep): ?>
                    <?php
                    $__authVal = strtolower(trim($__ep['auth']));
                    $__authCls = 'is-auth-sess';
                    if ($__authVal === 'none') {
                        $__authCls = 'is-auth-open';
                    } elseif ($__authVal === 'api_key' || $__authVal === 'bearer') {
                        $__authCls = 'is-auth-api';
                    }
                    $__searchHay = strtolower(implode(' ', [
                        $__ep['key'],
                        $__ep['method'],
                        $__ep['path'],
                        $__ep['purpose'],
                        $__ep['module'],
                        $__ep['req'],
                        $__ep['res'],
                        $__ep['perm'],
                    ]));
                    ?>
                    <article class="nv-ddoc-ep"
                             data-ddoc-ep
                             data-method="<?= $ddocEsc($__ep['method']) ?>"
                             data-module="<?= $ddocEsc($__ep['module']) ?>"
                             data-search="<?= $ddocEsc($__searchHay) ?>">
                        <div class="nv-ddoc-ep__top">
                            <div class="nv-ddoc-ep__route">
                                <span class="nv-ddoc-method <?= $ddocMethodCls($__ep['method']) ?>"><?= $ddocEsc($__ep['method']) ?></span>
                                <button type="button" class="nv-ddoc-path-chip" data-ddoc-copy="<?= $ddocEsc($__ep['path']) ?>" title="Copy endpoint path">
                                    <?= $ddocEsc($__ep['path']) ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                </button>
                            </div>
                            <div class="nv-ddoc-ep__badges">
                                <span class="nv-ddoc-tag is-ext">External API</span>
                                <span class="nv-ddoc-tag <?= $__authCls ?>">auth: <?= $ddocEsc($__ep['auth']) ?></span>
                                <span class="nv-ddoc-tag"><?= $ddocEsc($__ep['module']) ?></span>
                                <?php if ($__ep['idempotent']): ?>
                                    <span class="nv-ddoc-tag">Idempotent</span>
                                <?php endif; ?>
                                <a href="<?= $ddocEsc(!empty($__ep['console_ep']) ? 'index.php?page=console&endpoint=' . rawurlencode($__ep['console_ep']) : 'index.php?page=console') ?>" class="nv-ddoc-btn nv-ddoc-btn--sm">Try in Console</a>
                            </div>
                        </div>

                        <p class="nv-ddoc-ep__desc"><?= $ddocEsc($__ep['purpose']) ?></p>

                        <?php if ($__ep['req'] !== '' || $__ep['res'] !== '' || $__ep['perm'] !== '' || $__ep['errors'] !== '' || $__ep['page'] !== ''): ?>
                            <div class="nv-ddoc-ep__specs">
                                <?php if ($__ep['req'] !== ''): ?>
                                    <div class="nv-ddoc-spec"><strong>Request</strong><code><?= $ddocEsc($__ep['req']) ?></code></div>
                                <?php endif; ?>
                                <?php if ($__ep['res'] !== ''): ?>
                                    <div class="nv-ddoc-spec"><strong>Response</strong><code><?= $ddocEsc($__ep['res']) ?></code></div>
                                <?php endif; ?>
                                <?php if ($__ep['perm'] !== ''): ?>
                                    <div class="nv-ddoc-spec"><strong>Permission / Scope</strong><code><?= $ddocEsc($__ep['perm']) ?></code></div>
                                <?php endif; ?>
                                <?php if ($__ep['page'] !== ''): ?>
                                    <div class="nv-ddoc-spec"><strong>Pagination &amp; Filters</strong><code><?= $ddocEsc($__ep['page']) ?></code></div>
                                <?php endif; ?>
                                <?php if ($__ep['errors'] !== ''): ?>
                                    <div class="nv-ddoc-spec"><strong>Error codes</strong><code><?= $ddocEsc($__ep['errors']) ?></code></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="nv-ddoc-empty" id="nv-ddoc-ep-empty" hidden>
                <strong>No endpoints match your filter</strong>
                <span>Clear the search input or choose a different module or HTTP method.</span>
                <button type="button" class="nv-ddoc-btn" id="nv-ddoc-ep-reset">Reset filters</button>
            </div>
        </article>
    </section>

    <!-- SECTION 4: WEBHOOKS & HMAC -->
    <section class="nv-ddoc-sec" id="nv-ddoc-sec-webhooks" role="tabpanel" aria-labelledby="nv-ddoc-tab-webhooks" data-ddoc-panel="webhooks" <?= $ddocActiveSec !== 'webhooks' ? 'hidden' : '' ?>>
        <article class="nv-ddoc-card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap">
                <div>
                    <h3 class="nv-ddoc-card__title">HMAC-SHA256 webhook signature verification</h3>
                    <p class="nv-ddoc-card__sub" style="margin-top:4px">
                        Every delivery includes <code>X-Nesvra-Timestamp</code> and <code>X-Nesvra-Signature</code> computed as
                        <code>HMAC-SHA256("{timestamp}.{raw_body}", secret)</code> using your endpoint <code>whsec_</code> secret.
                    </p>
                </div>
                <a href="index.php?page=webhooks" class="nv-ddoc-btn nv-ddoc-btn--sm">Manage webhooks</a>
            </div>

            <div class="nv-ddoc-codebox" data-ddoc-codegroup>
                <div class="nv-ddoc-codebox__bar">
                    <div class="nv-ddoc-lang-tabs" role="tablist" aria-label="Webhook verification language">
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="true" data-ddoc-lang="curl">cURL</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="node">Node.js</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="php">PHP</button>
                        <button type="button" role="tab" class="nv-ddoc-lang-btn" aria-selected="false" data-ddoc-lang="python">Python</button>
                    </div>
                    <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy-active>Copy</button>
                </div>
                <pre class="nv-ddoc-pre" data-ddoc-code="curl"><?= $ddocEsc($ddocHmacCurl) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="node" hidden><?= $ddocEsc($ddocHmacNode) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="php" hidden><?= $ddocEsc($ddocHmacPhp) ?></pre>
                <pre class="nv-ddoc-pre" data-ddoc-code="python" hidden><?= $ddocEsc($ddocHmacPython) ?></pre>
            </div>

            <div class="nv-ddoc-callout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>
                    Verify signatures against the exact raw request body before parsing JSON, enforce a 5-minute timestamp window against replay attacks, compare digests with constant-time equality, and return HTTP <code>200</code> quickly before running async jobs.
                </span>
            </div>
        </article>

        <article class="nv-card nv-card--flush">
            <div class="nv-ddoc-chead">
                <div>
                    <h3 class="nv-ddoc-chead__title">Subscribed event types</h3>
                    <p class="nv-ddoc-chead__sub">Non-2xx responses are retried automatically with exponential backoff.</p>
                </div>
                <a href="index.php?page=webhooks&amp;tab=deliveries" class="nv-ddoc-btn nv-ddoc-btn--sm">Delivery history</a>
            </div>
            <div class="nv-ddoc-table-wrap">
                <table class="nv-ddoc-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Payload shape</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ddocWebhookEvents as $__ev): ?>
                            <tr>
                                <td><span class="nv-ddoc-code-pill is-info"><?= $ddocEsc($__ev['name']) ?></span></td>
                                <td data-label="Payload"><code style="font-family:var(--nv-mono);font-size:12px"><?= $ddocEsc($__ev['res']) ?></code></td>
                                <td data-label="Description"><?= $ddocEsc($__ev['purpose']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <!-- SECTION 5: ERROR CODES -->
    <section class="nv-ddoc-sec" id="nv-ddoc-sec-errors" role="tabpanel" aria-labelledby="nv-ddoc-tab-errors" data-ddoc-panel="errors" <?= $ddocActiveSec !== 'errors' ? 'hidden' : '' ?>>
        <article class="nv-ddoc-card">
            <h3 class="nv-ddoc-card__title">Standard error response envelope</h3>
            <p class="nv-ddoc-card__sub">
                Every non-2xx API response returns a structured JSON object containing a machine-readable <code>code</code>, human-readable <code>message</code>, and correlation <code>request_id</code> you can inspect under
                <a href="index.php?page=logs" style="color:var(--nv-accent-text);font-weight:600;text-decoration:none">Request logs</a>.
            </p>
            <div class="nv-ddoc-codebox">
                <div class="nv-ddoc-codebox__bar">
                    <span class="nv-ddoc-code-label">application/json</span>
                    <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy="<?= $ddocEsc($ddocErrorEnvelope) ?>">Copy</button>
                </div>
                <pre class="nv-ddoc-pre"><?= $ddocEsc($ddocErrorEnvelope) ?></pre>
            </div>
        </article>

        <article class="nv-card nv-card--flush">
            <div class="nv-ddoc-chead">
                <div>
                    <h3 class="nv-ddoc-chead__title">HTTP status &amp; retry guidance</h3>
                    <p class="nv-ddoc-chead__sub">Recommended handling for 4xx client responses, rate limiting, and 5xx supplier errors.</p>
                </div>
                <a href="index.php?page=logs&amp;tab=usage" class="nv-ddoc-btn nv-ddoc-btn--sm">Monitor 429 limits</a>
            </div>
            <div class="nv-ddoc-table-wrap">
                <table class="nv-ddoc-table nv-table--cards">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Typical code</th>
                            <th>Common cause</th>
                            <th>Retryable</th>
                            <th>Recommended handling</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ddocErrorRows as $__err): ?>
                            <?php
                            $__retryTone = $__err['retry'] === 'Yes' ? 'is-good' : ($__err['retry'] === 'Conditional' ? 'is-warn' : 'is-info');
                            ?>
                            <tr>
                                <td>
                                    <span class="nv-ddoc-code-pill is-<?= $ddocEsc($__err['tone']) ?>"><?= $ddocEsc($__err['code']) ?></span>
                                    <div style="font-size:11.5px;color:var(--nv-muted);margin-top:4px"><?= $ddocEsc($__err['name']) ?></div>
                                </td>
                                <td data-label="Code"><code style="font-family:var(--nv-mono);font-size:12px"><?= $ddocEsc($__err['sample']) ?></code></td>
                                <td data-label="Cause"><?= $ddocEsc($__err['cause']) ?></td>
                                <td data-label="Retryable"><span class="nv-ddoc-code-pill <?= $__retryTone ?>"><?= $ddocEsc($__err['retry']) ?></span></td>
                                <td data-label="Handling"><?= $ddocEsc($__err['backoff']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </article>
    </section>

</div>

<script>
(() => {
    'use strict';

    const INIT_SEC = <?= $ddocActiveSecJson ?>;
    const VALID_SECS = ['start', 'auth', 'reference', 'webhooks', 'errors'];

    const secBtns = Array.from(document.querySelectorAll('[data-ddoc-sec]'));
    const secPanels = Array.from(document.querySelectorAll('[data-ddoc-panel]'));

    const epSearch = document.getElementById('nv-ddoc-ep-search');
    const epMethod = document.getElementById('nv-ddoc-ep-method');
    const epReset = document.getElementById('nv-ddoc-ep-reset');
    const epModBtns = Array.from(document.querySelectorAll('[data-ddoc-mod]'));
    const epCards = Array.from(document.querySelectorAll('[data-ddoc-ep]'));
    const epEmpty = document.getElementById('nv-ddoc-ep-empty');
    const epCount = document.getElementById('nv-ddoc-ref-count');

    let activeMod = 'ALL';

    function notify(msg, tone) {
        if (typeof window.nvToast === 'function') {
            window.nvToast(msg, tone || 'good');
        }
    }

    function copyText(text, msg) {
        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(text).then(() => notify(msg, 'good')).catch(() => fallbackCopy(text, msg));
        } else {
            fallbackCopy(text, msg);
        }
    }

    function fallbackCopy(text, msg) {
        try {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.setAttribute('readonly', '');
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            notify(msg, 'good');
        } catch (e) {
            notify('Unable to copy automatically.', 'warn');
        }
    }

    function switchSection(sec, syncUrl) {
        const target = VALID_SECS.includes(sec) ? sec : 'start';
        secBtns.forEach((btn) => {
            btn.setAttribute('aria-selected', btn.dataset.ddocSec === target ? 'true' : 'false');
        });
        secPanels.forEach((panel) => {
            panel.hidden = panel.dataset.ddocPanel !== target;
        });
        if (syncUrl !== false) {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('page', 'docs');
                url.searchParams.set('section', target);
                window.history.replaceState({}, '', url.toString());
            } catch (e) {}
        }
    }

    secBtns.forEach((btn) => {
        btn.addEventListener('click', () => switchSection(btn.dataset.ddocSec, true));
    });

    document.querySelectorAll('[data-ddoc-jump]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const sec = link.getAttribute('data-ddoc-jump');
            if (sec && VALID_SECS.includes(sec)) {
                e.preventDefault();
                switchSection(sec, true);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });

    // Multi-language code example switcher (synced per codebox)
    document.querySelectorAll('[data-ddoc-codegroup]').forEach((group) => {
        const btns = Array.from(group.querySelectorAll('[data-ddoc-lang]'));
        const pres = Array.from(group.querySelectorAll('[data-ddoc-code]'));
        const copyBtn = group.querySelector('[data-ddoc-copy-active]');

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const lang = btn.dataset.ddocLang;
                btns.forEach((b) => b.setAttribute('aria-selected', b === btn ? 'true' : 'false'));
                pres.forEach((pre) => {
                    pre.hidden = pre.dataset.ddocCode !== lang;
                });
            });
        });

        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                const visible = pres.find((p) => !p.hidden) || pres[0];
                if (visible) {
                    copyText(visible.textContent || '', 'Code snippet copied to clipboard.');
                    const prev = copyBtn.textContent;
                    copyBtn.textContent = 'Copied';
                    setTimeout(() => { copyBtn.textContent = prev; }, 1400);
                }
            });
        }
    });

    // Generic copy triggers (base URL, path chips, error envelope)
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-ddoc-copy]');
        if (!btn) return;
        const val = btn.getAttribute('data-ddoc-copy') || '';
        if (!val) return;
        const msg = val.indexOf('/v1/') === 0
            ? 'Copied path ' + val
            : (val.indexOf('http') === 0 ? 'Base URL copied.' : 'Snippet copied to clipboard.');
        copyText(val, msg);
    });

    // Endpoint reference filtering
    function filterEndpoints() {
        const q = String((epSearch && epSearch.value) || '').trim().toLowerCase();
        const method = String((epMethod && epMethod.value) || 'ALL').toUpperCase();
        let shown = 0;

        epCards.forEach((card) => {
            const cMethod = String(card.dataset.method || '').toUpperCase();
            const cMod = String(card.dataset.module || '');
            const cHay = String(card.dataset.search || '');
            let ok = true;
            if (method !== 'ALL' && cMethod !== method) ok = false;
            if (ok && activeMod !== 'ALL' && cMod !== activeMod) ok = false;
            if (ok && q && cHay.indexOf(q) === -1) ok = false;
            card.hidden = !ok;
            if (ok) shown++;
        });

        if (epCount) epCount.textContent = String(shown);
        if (epEmpty) epEmpty.hidden = shown > 0;
    }

    if (epSearch) epSearch.addEventListener('input', filterEndpoints);
    if (epMethod) epMethod.addEventListener('change', filterEndpoints);

    epModBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeMod = String(btn.dataset.ddocMod || 'ALL');
            epModBtns.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
            filterEndpoints();
        });
    });

    if (epReset) {
        epReset.addEventListener('click', () => {
            if (epSearch) epSearch.value = '';
            if (epMethod) epMethod.value = 'ALL';
            activeMod = 'ALL';
            epModBtns.forEach((b) => b.setAttribute('aria-pressed', b.dataset.ddocMod === 'ALL' ? 'true' : 'false'));
            filterEndpoints();
        });
    }

    switchSection(INIT_SEC, false);
    filterEndpoints();
})();
</script>
