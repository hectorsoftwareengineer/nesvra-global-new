<?php

declare(strict_types=1);
/**
 * Developer API Reference & Documentation (app/developer/pages/docs.php)
 * Clean, airy reading experience inspired by app/developers.php, dynamically
 * personalized to the logged-in developer workspace (Nimbus Labs, NG / NGN,
 * active app key prefix, and active webhook URL).
 * Hydrated from core/data/api-endpoints.php & developer-data.php.
 * Scoped strictly under .nv-ddoc-*.
 */

$ddocEsc = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$ddocSections = [
    'start'     => 'Getting started',
    'auth'      => 'Authentication & Idempotency',
    'reference' => 'Endpoint reference',
    'webhooks'  => 'Webhooks & HMAC',
    'errors'    => 'Error codes',
];

$ddocSecParam  = strtolower(trim((string) ($_GET['section'] ?? 'start')));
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

$ddocEndpoints     = [];
$ddocModuleCounts  = [];
$ddocWebhookEvents = [];
$ddocSeenPaths     = [];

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
    $__path       = (string) ($__ep['path'] ?? '');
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
    if ($__mod === 'Commerce') {
        $__mod = 'Orders';
    }
    if (!in_array($__mod, $ddocAllowedModules, true)) {
        continue;
    }
    $__method = strtoupper((string) ($__ep['method'] ?? 'GET'));
    $ddocSeenPaths[$__method . ' ' . $__path] = true;
    $ddocEndpoints[] = [
        'key'        => (string) $__key,
        'method'     => $__method,
        'path'       => $__path,
        'purpose'    => (string) ($__ep['purpose'] ?? ''),
        'auth'       => (string) ($__ep['auth'] ?? 'api_key'),
        'perm'       => (string) ($__ep['perm'] ?? ''),
        'req'        => (string) ($__ep['req'] ?? ''),
        'res'        => (string) ($__ep['res'] ?? ''),
        'errors'     => (string) ($__ep['errors'] ?? ''),
        'page'       => (string) ($__ep['page'] ?? ''),
        'module'     => $__mod,
        'idempotent' => !empty($__ep['idempotent']),
        'console_ep' => $ddocConsoleMap[$__path] ?? '',
    ];
    $ddocModuleCounts[$__mod] = ($ddocModuleCounts[$__mod] ?? 0) + 1;
}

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

// Hydrate personalization context from developer-data.php globals
$ddocProfile       = is_array($nvDevProfile ?? null) ? $nvDevProfile : [];
$ddocOrg           = (string) ($ddocProfile['org'] ?? 'Nimbus Labs');
$ddocCountryName   = (string) ($ddocProfile['country'] ?? 'Nigeria');
$ddocCountryCode   = (string) ($nvDevDefaultCountry ?? 'NG');
$ddocCurrency      = (string) ($nvDevDefaultWallet ?? 'NGN');
$ddocEmail         = (string) ($ddocProfile['email'] ?? 'dev@nimbuslabs.example');
$ddocRateRpm       = (int) ($ddocProfile['rate_limit_rpm'] ?? 600);
$ddocScenarios     = is_array($nvDevSandboxScenarios ?? null) ? array_values($nvDevSandboxScenarios) : [];
$ddocEndpointCount = count($ddocEndpoints);

$ddocRawApps     = is_array($nvDevApps ?? null) ? array_values($nvDevApps) : [];
$ddocRawKeys     = is_array($nvDevApiKeys ?? null) ? array_values($nvDevApiKeys) : [];
$ddocRawWebhooks = is_array($nvDevWebhooks ?? null) ? array_values($nvDevWebhooks) : [];

// Resolve primary active webhook endpoint
$ddocActiveWebhook = null;
foreach ($ddocRawWebhooks as $__wh) {
    if (strtolower((string) ($__wh['status'] ?? '')) === 'active') {
        $ddocActiveWebhook = $__wh;
        break;
    }
}
if ($ddocActiveWebhook === null && !empty($ddocRawWebhooks)) {
    $ddocActiveWebhook = $ddocRawWebhooks[0];
}
$ddocWebhookUrl        = (string) ($ddocActiveWebhook['url'] ?? 'https://hooks.nimbuslabs.example/nesvra/orders');
$ddocWebhookSecretMask = (string) ($ddocActiveWebhook['secret_mask'] ?? 'whsec_7a2f...91de');
$ddocWebhookSecretFull = (string) ($ddocActiveWebhook['secret_full'] ?? 'whsec_7a2f84c1b0e291de');

// Resolve fallback active API key prefix
$ddocFallbackKey = 'nv_test_91a8...4f2c';
foreach ($ddocRawKeys as $__k) {
    if (strtolower((string) ($__k['status'] ?? '')) === 'active' && !empty($__k['prefix'])) {
        $ddocFallbackKey = (string) $__k['prefix'];
        break;
    }
}

// Build personalized app profiles for the topbar selector
$ddocAppProfiles = [];
foreach ($ddocRawApps as $__app) {
    $__appName  = (string) ($__app['name'] ?? 'Default App');
    $__appId    = (string) ($__app['id'] ?? 'APP-201');
    $__appEnv   = (string) ($__app['env'] ?? 'Sandbox');
    $__appStat  = (string) ($__app['status'] ?? 'Active');
    $__appRpm   = (int) ($__app['rpm'] ?? $ddocRateRpm);
    $__scopes   = is_array($__app['scopes'] ?? null) ? array_values($__app['scopes']) : ['catalogue.read', 'orders.write'];
    $__keyPfx   = '';
    $__keyLabel = '';

    foreach ($ddocRawKeys as $__k) {
        if ((string) ($__k['app'] ?? '') === $__appName && strtolower((string) ($__k['status'] ?? '')) === 'active') {
            $__keyPfx   = (string) ($__k['prefix'] ?? '');
            $__keyLabel = (string) ($__k['label'] ?? '');
            break;
        }
    }
    if ($__keyPfx === '') {
        foreach ($ddocRawKeys as $__k) {
            if ((string) ($__k['app'] ?? '') === $__appName && !empty($__k['prefix'])) {
                $__keyPfx   = (string) ($__k['prefix'] ?? '');
                $__keyLabel = (string) ($__k['label'] ?? '');
                break;
            }
        }
    }
    if ($__keyPfx === '') {
        $__keyPfx = $ddocFallbackKey;
    }

    $__isLive = strtolower($__appEnv) === 'production' || strtolower($__appEnv) === 'live';
    $ddocAppProfiles[] = [
        'id'            => $__appId,
        'name'          => $__appName,
        'env'           => $__appEnv,
        'status'        => $__appStat,
        'rpm'           => $__appRpm,
        'scopes'        => $__scopes,
        'key_prefix'    => $__keyPfx,
        'key_label'     => $__keyLabel,
        'base_url'      => $__isLive ? 'https://api.nesvra.com/v1' : 'https://sandbox.api.nesvra.com/v1',
        'webhook_url'   => $ddocWebhookUrl,
        'webhook_mask'  => $ddocWebhookSecretMask,
        'webhook_full'  => $ddocWebhookSecretFull,
    ];
}

if (empty($ddocAppProfiles)) {
    $ddocAppProfiles[] = [
        'id'            => 'APP-201',
        'name'          => 'Storefront Checkout',
        'env'           => 'Sandbox',
        'status'        => 'Active',
        'rpm'           => $ddocRateRpm,
        'scopes'        => ['catalogue.read', 'orders.write', 'webhooks.read'],
        'key_prefix'    => $ddocFallbackKey,
        'key_label'     => 'Primary server key',
        'base_url'      => 'https://sandbox.api.nesvra.com/v1',
        'webhook_url'   => $ddocWebhookUrl,
        'webhook_mask'  => $ddocWebhookSecretMask,
        'webhook_full'  => $ddocWebhookSecretFull,
    ];
}

$ddocDefaultApp = $ddocAppProfiles[0];
$ddocInitKey    = $ddocDefaultApp['key_prefix'];
$ddocInitBase   = $ddocDefaultApp['base_url'];
$ddocInitAppId  = $ddocDefaultApp['id'];
$ddocInitAppNm  = $ddocDefaultApp['name'];

// Personalized initial server-rendered code snippets (kept in sync with JS template builder)
$ddocEnvSnippet = "# {$ddocOrg} - {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "NESVRA_BASE_URL={$ddocInitBase}\n"
    . "NESVRA_API_KEY={$ddocInitKey}\n"
    . "NESVRA_DEFAULT_COUNTRY={$ddocCountryCode}\n"
    . "NESVRA_DEFAULT_CURRENCY={$ddocCurrency}\n"
    . "NESVRA_WEBHOOK_URL={$ddocWebhookUrl}\n"
    . "NESVRA_WEBHOOK_SECRET={$ddocWebhookSecretMask}\n\n"
    . "# Production (swap only after approval)\n"
    . "# NESVRA_BASE_URL=https://api.nesvra.com/v1\n"
    . "# NESVRA_API_KEY=nv_live_your_live_key";

$ddocQuickCurl = "curl -X GET \"{$ddocInitBase}/catalogue/products?country={$ddocCountryCode}&currency={$ddocCurrency}\" \\\n"
    . "  -H \"Authorization: Bearer {$ddocInitKey}\" \\\n"
    . "  -H \"Accept: application/json\"";

$ddocQuickNode = "// App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "const res = await fetch('{$ddocInitBase}/catalogue/products?country={$ddocCountryCode}&currency={$ddocCurrency}', {\n"
    . "  headers: {\n"
    . "    'Authorization': 'Bearer {$ddocInitKey}',\n"
    . "    'Accept': 'application/json',\n"
    . "  },\n"
    . "});\n\n"
    . "if (!res.ok) throw new Error(\`HTTP \${res.status}\`);\n"
    . "const data = await res.json();\n"
    . "console.log(data.items);";

$ddocQuickPhp = "<?php\n"
    . "// App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "\$ch = curl_init('{$ddocInitBase}/catalogue/products?country={$ddocCountryCode}&currency={$ddocCurrency}');\n"
    . "curl_setopt_array(\$ch, [\n"
    . "    CURLOPT_RETURNTRANSFER => true,\n"
    . "    CURLOPT_HTTPHEADER => [\n"
    . "        'Authorization: Bearer {$ddocInitKey}',\n"
    . "        'Accept: application/json',\n"
    . "    ],\n"
    . "]);\n"
    . "\$body   = curl_exec(\$ch);\n"
    . "\$status = curl_getinfo(\$ch, CURLINFO_HTTP_CODE);\n"
    . "curl_close(\$ch);\n"
    . "\$data = json_decode(\$body, true);";

$ddocQuickPython = "# App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "import requests\n\n"
    . "res = requests.get(\n"
    . "    \"{$ddocInitBase}/catalogue/products\",\n"
    . "    params={\"country\": \"{$ddocCountryCode}\", \"currency\": \"{$ddocCurrency}\"},\n"
    . "    headers={\n"
    . "        \"Authorization\": \"Bearer {$ddocInitKey}\",\n"
    . "        \"Accept\": \"application/json\",\n"
    . "    },\n"
    . "    timeout=10,\n"
    . ")\n"
    . "res.raise_for_status()\n"
    . "print(res.json())";

$ddocAuthCurl = "curl -X POST \"{$ddocInitBase}/orders\" \\\n"
    . "  -H \"Authorization: Bearer {$ddocInitKey}\" \\\n"
    . "  -H \"Content-Type: application/json\" \\\n"
    . "  -H \"Idempotency-Key: 9b2f4e10-8c34-4a7b-9f1e-0d52b6318c44\" \\\n"
    . "  -d '{\n"
    . "    \"sku\": \"GC-AMZ-050\",\n"
    . "    \"country\": \"{$ddocCountryCode}\",\n"
    . "    \"currency\": \"{$ddocCurrency}\",\n"
    . "    \"amount\": 25000,\n"
    . "    \"recipient\": \"{$ddocEmail}\"\n"
    . "  }'";

$ddocAuthNode = "// App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "import crypto from 'node:crypto';\n\n"
    . "const idempotencyKey = crypto.randomUUID();\n"
    . "const res = await fetch('{$ddocInitBase}/orders', {\n"
    . "  method: 'POST',\n"
    . "  headers: {\n"
    . "    'Authorization': 'Bearer {$ddocInitKey}',\n"
    . "    'Content-Type': 'application/json',\n"
    . "    'Idempotency-Key': idempotencyKey,\n"
    . "  },\n"
    . "  body: JSON.stringify({\n"
    . "    sku: 'GC-AMZ-050',\n"
    . "    country: '{$ddocCountryCode}',\n"
    . "    currency: '{$ddocCurrency}',\n"
    . "    amount: 25000,\n"
    . "    recipient: '{$ddocEmail}',\n"
    . "  }),\n"
    . "});\n\n"
    . "const order = await res.json();\n"
    . "console.log(order.id, order.status);";

$ddocAuthPhp = "<?php\n"
    . "// App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "\$idempotencyKey = bin2hex(random_bytes(16));\n"
    . "\$payload = json_encode([\n"
    . "    'sku'       => 'GC-AMZ-050',\n"
    . "    'country'   => '{$ddocCountryCode}',\n"
    . "    'currency'  => '{$ddocCurrency}',\n"
    . "    'amount'    => 25000,\n"
    . "    'recipient' => '{$ddocEmail}',\n"
    . "]);\n\n"
    . "\$ch = curl_init('{$ddocInitBase}/orders');\n"
    . "curl_setopt_array(\$ch, [\n"
    . "    CURLOPT_POST           => true,\n"
    . "    CURLOPT_POSTFIELDS     => \$payload,\n"
    . "    CURLOPT_RETURNTRANSFER => true,\n"
    . "    CURLOPT_HTTPHEADER     => [\n"
    . "        'Authorization: Bearer {$ddocInitKey}',\n"
    . "        'Content-Type: application/json',\n"
    . "        'Idempotency-Key: ' . \$idempotencyKey,\n"
    . "    ],\n"
    . "]);\n"
    . "\$order = json_decode(curl_exec(\$ch), true);\n"
    . "curl_close(\$ch);";

$ddocAuthPython = "# App: {$ddocInitAppNm} ({$ddocInitAppId})\n"
    . "import uuid\n"
    . "import requests\n\n"
    . "res = requests.post(\n"
    . "    \"{$ddocInitBase}/orders\",\n"
    . "    headers={\n"
    . "        \"Authorization\": \"Bearer {$ddocInitKey}\",\n"
    . "        \"Content-Type\": \"application/json\",\n"
    . "        \"Idempotency-Key\": str(uuid.uuid4()),\n"
    . "    },\n"
    . "    json={\n"
    . "        \"sku\": \"GC-AMZ-050\",\n"
    . "        \"country\": \"{$ddocCountryCode}\",\n"
    . "        \"currency\": \"{$ddocCurrency}\",\n"
    . "        \"amount\": 25000,\n"
    . "        \"recipient\": \"{$ddocEmail}\",\n"
    . "    },\n"
    . "    timeout=15,\n"
    . ")\n"
    . "res.raise_for_status()\n"
    . "print(res.json())";

$ddocHmacCurl = "# Test your active webhook listener ({$ddocInitAppNm})\n"
    . "SECRET=\"{$ddocWebhookSecretMask}\"\n"
    . "TS=\"\$(date +%s)\"\n"
    . "BODY='{\"id\":\"EVT-7808\",\"type\":\"order.completed\",\"data\":{\"order_id\":\"ORD-88241\",\"currency\":\"{$ddocCurrency}\"}}'\n"
    . "SIG=\"\$(printf '%s.%s' \"\$TS\" \"\$BODY\" | openssl dgst -sha256 -hmac \"\$SECRET\" | awk '{print \$2}')\"\n\n"
    . "curl -X POST \"{$ddocWebhookUrl}\" \\\n"
    . "  -H \"Content-Type: application/json\" \\\n"
    . "  -H \"X-Nesvra-Timestamp: \$TS\" \\\n"
    . "  -H \"X-Nesvra-Signature: \$SIG\" \\\n"
    . "  -d \"\$BODY\"";

$ddocHmacNode = "// Verify deliveries sent to {$ddocWebhookUrl}\n"
    . "import crypto from 'node:crypto';\n\n"
    . "export function verifyWebhook(rawBody, timestampHeader, signatureHeader, secret = process.env.NESVRA_WEBHOOK_SECRET) {\n"
    . "  const ageSec = Math.abs(Math.floor(Date.now() / 1000) - Number(timestampHeader));\n"
    . "  if (!Number.isFinite(ageSec) || ageSec > 300) {\n"
    . "    return false;\n"
    . "  }\n\n"
    . "  const signedPayload = \`\${timestampHeader}.\${rawBody}\`;\n"
    . "  const expected = crypto\n"
    . "    .createHmac('sha256', secret)\n"
    . "    .update(signedPayload, 'utf8')\n"
    . "    .digest('hex');\n\n"
    . "  const a = Buffer.from(expected, 'hex');\n"
    . "  const b = Buffer.from(String(signatureHeader || ''), 'hex');\n"
    . "  if (a.length !== b.length) return false;\n\n"
    . "  return crypto.timingSafeEqual(a, b);\n"
    . "}";

$ddocHmacPhp = "<?php\n"
    . "// Verify deliveries sent to {$ddocWebhookUrl}\n"
    . "function verifyNesvraWebhook(string \$rawBody, string \$timestamp, string \$signature, string \$secret): bool\n"
    . "{\n"
    . "    if (!ctype_digit(\$timestamp) || abs(time() - (int) \$timestamp) > 300) {\n"
    . "        return false;\n"
    . "    }\n\n"
    . "    \$expected = hash_hmac('sha256', \$timestamp . '.' . \$rawBody, \$secret);\n"
    . "    return hash_equals(\$expected, strtolower(trim(\$signature)));\n"
    . "}\n\n"
    . "\$raw = file_get_contents('php://input');\n"
    . "\$ts  = \$_SERVER['HTTP_X_NESVRA_TIMESTAMP'] ?? '';\n"
    . "\$sig = \$_SERVER['HTTP_X_NESVRA_SIGNATURE'] ?? '';\n\n"
    . "if (!verifyNesvraWebhook(\$raw, \$ts, \$sig, getenv('NESVRA_WEBHOOK_SECRET'))) {\n"
    . "    http_response_code(401);\n"
    . "    exit('Invalid signature');\n"
    . "}\n"
    . "http_response_code(200);\n"
    . "echo '{\"received\":true}';";

$ddocHmacPython = "# Verify deliveries sent to {$ddocWebhookUrl}\n"
    . "import hashlib\n"
    . "import hmac\n"
    . "import time\n\n"
    . "def verify_nesvra_webhook(raw_body: bytes, timestamp: str, signature: str, secret: str) -> bool:\n"
    . "    try:\n"
    . "        ts_int = int(timestamp)\n"
    . "    except ValueError:\n"
    . "        return False\n"
    . "    if abs(int(time.time()) - ts_int) > 300:\n"
    . "        return False\n\n"
    . "    message = f\"{timestamp}.\".encode(\"utf-8\") + raw_body\n"
    . "    expected = hmac.new(secret.encode(\"utf-8\"), message, hashlib.sha256).hexdigest()\n"
    . "    return hmac.compare_digest(expected, signature.strip().lower())";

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

$ddocContract = is_array($nvDevContract ?? null) ? $nvDevContract : nv_developer_contract();
$ddocSandboxBase = (string) ($ddocContract['base_urls']['sandbox'] ?? 'https://sandbox.api.nesvra.com/v1');
$ddocLiveBase    = (string) ($ddocContract['base_urls']['live'] ?? 'https://api.nesvra.com/v1');

$ddocErrorNameMap = [
    400 => 'Bad Request',
    401 => 'Unauthorized',
    402 => 'Payment Required',
    403 => 'Forbidden',
    404 => 'Not Found',
    409 => 'Conflict',
    422 => 'Unprocessable Entity',
    429 => 'Too Many Requests',
    500 => 'Internal Server Error',
];
$ddocErrorRows = array_map(static function (array $row) use ($ddocErrorNameMap): array {
    $status = (int) ($row['status'] ?? 400);
    $retry = in_array($status, [429], true) ? 'Yes' : ($status >= 500 ? 'Conditional' : 'No');
    return [
        'code'    => (string) $status,
        'tone'    => $status >= 500 ? 'bad' : 'warn',
        'name'    => $ddocErrorNameMap[$status] ?? 'Error',
        'sample'  => (string) ($row['code'] ?? 'error'),
        'cause'   => (string) ($row['meaning'] ?? ''),
        'retry'   => $retry,
        'backoff' => (string) ($row['action'] ?? ''),
    ];
}, $ddocContract['errors']);

$ddocMethodCls = static function (string $m): string {
    return match (strtoupper($m)) {
        'POST'   => 'is-post',
        'DELETE' => 'is-delete',
        'PUT'    => 'is-put',
        'PATCH'  => 'is-patch',
        default  => 'is-get',
    };
};

$ddocJsonFlags     = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
$ddocActiveSecJson = json_encode($ddocActiveSec, $ddocJsonFlags) ?: '"start"';
$ddocCtxJson       = json_encode([
    'org'         => $ddocOrg,
    'country'     => $ddocCountryCode,
    'countryName' => $ddocCountryName,
    'currency'    => $ddocCurrency,
    'email'       => $ddocEmail,
    'rateRpm'     => $ddocRateRpm,
    'webhookUrl'  => $ddocWebhookUrl,
    'webhookMask' => $ddocWebhookSecretMask,
    'apps'        => $ddocAppProfiles,
], $ddocJsonFlags) ?: '{}';
?>

<style>
/* ============================================================================
   NESVRA Developer Documentation (app/developer/pages/docs.php)
   Clean, airy, zero-card-soup reading surface matching app/developers.php
   Scoped strictly under .nv-ddoc-*
   ============================================================================ */
.nv-ddoc-page {
    display: flex;
    flex-direction: column;
    gap: 0;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    border-radius: var(--nv-radius, 18px);
    overflow: hidden;
}

/* Personalized Reading Header (.nv-ddoc-topbar) */
.nv-ddoc-topbar {
    display: flex;
    flex-direction: column;
    gap: 18px;
    padding: 28px 34px 22px;
    border-bottom: 1px solid var(--nv-line);
}

.nv-ddoc-topbar__head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 18px;
    flex-wrap: wrap;
}

.nv-ddoc-topbar__intro {
    max-width: 720px;
    min-width: 240px;
    flex: 1 1 380px;
}

.nv-ddoc-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 10px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-accent-text);
}

.nv-ddoc-eyebrow__sep {
    color: var(--nv-line-2);
}

.nv-ddoc-eyebrow__meta {
    color: var(--nv-muted);
    font-weight: 500;
}

.nv-ddoc-topbar__title {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.025em;
    line-height: 1.2;
    color: var(--nv-ink);
}

.nv-ddoc-topbar__sub {
    margin: 8px 0 0;
    font-size: 14.5px;
    line-height: 1.65;
    color: var(--nv-muted);
}

.nv-ddoc-topbar__actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    align-self: flex-start;
}

/* Personalization Control Strip */
.nv-ddoc-personalize {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-top: 16px;
    border-top: 1px solid var(--nv-line);
}

.nv-ddoc-personalize__left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.nv-ddoc-personalize__label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-ddoc-personalize__right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.nv-ddoc-ctx-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 7px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-ddoc-host {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 7px;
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

/* Clean Section Underline Navigation */
.nv-ddoc-nav {
    display: flex;
    align-items: center;
    gap: 6px;
    overflow-x: auto;
    padding: 0 34px;
    border-bottom: 1px solid var(--nv-line);
    background: var(--nv-surface);
}

.nv-ddoc-nav__btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 46px;
    padding: 0 12px;
    border: 0;
    border-bottom: 2px solid transparent;
    background: transparent;
    color: var(--nv-muted);
    font-family: var(--nv-font);
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: color 0.15s ease, border-color 0.15s ease;
}

.nv-ddoc-nav__btn:hover {
    color: var(--nv-ink);
}

.nv-ddoc-nav__btn[aria-selected="true"] {
    color: var(--nv-accent-text);
    border-bottom-color: var(--nv-accent);
}

.nv-ddoc-nav__cnt {
    font-family: var(--nv-mono);
    font-size: 11px;
    padding: 1px 7px;
    border-radius: 999px;
    background: var(--nv-card-2);
    color: var(--nv-ink-2);
}

.nv-ddoc-nav__btn[aria-selected="true"] .nv-ddoc-nav__cnt {
    background: var(--nv-accent-soft);
    color: var(--nv-accent-text);
}

/* Airy Reading Canvas */
.nv-ddoc-canvas {
    padding: 36px 34px 44px;
}

.nv-ddoc-sec {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.nv-ddoc-sec[hidden] {
    display: none !important;
}

.nv-ddoc-prose {
    max-width: 820px;
}

.nv-ddoc-hr {
    border: 0;
    border-top: 1px solid var(--nv-line);
    margin: 34px 0;
}

.nv-ddoc-h2 {
    margin: 0;
    font-size: 21px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
}

.nv-ddoc-h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: -0.015em;
    color: var(--nv-ink);
}

.nv-ddoc-p {
    margin: 10px 0 0;
    font-size: 14.5px;
    line-height: 1.72;
    color: var(--nv-ink-2);
}

.nv-ddoc-muted {
    margin: 6px 0 0;
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--nv-muted);
}

.nv-ddoc-canvas code:not(.nv-ddoc-code-raw) {
    font-family: var(--nv-mono);
    font-size: 12.2px;
    padding: 2px 6px;
    border-radius: 6px;
    background: var(--nv-card-2);
    border: 1px solid var(--nv-line);
    color: var(--nv-ink);
}

.nv-ddoc-link {
    color: var(--nv-accent-text);
    font-weight: 600;
    text-decoration: none;
}

.nv-ddoc-link:hover {
    text-decoration: underline;
}

.nv-ddoc-sec-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

/* Buttons */
.nv-ddoc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 36px;
    padding: 0 14px;
    border-radius: 9px;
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

/* 4-Step Playbook (Clean hairline columns, zero heavy nested cards) */
.nv-ddoc-steps {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 24px;
    margin-top: 22px;
    padding-top: 20px;
    border-top: 1px solid var(--nv-line);
}

.nv-ddoc-step {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}

.nv-ddoc-step__num {
    width: 26px;
    height: 26px;
    border-radius: 8px;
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
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
}

.nv-ddoc-step p {
    margin: 0;
    font-size: 13px;
    line-height: 1.58;
    color: var(--nv-muted);
    flex: 1;
}

.nv-ddoc-step__apis {
    display: flex;
    flex-direction: column;
    gap: 4px;
    margin: 4px 0 6px;
    padding-left: 10px;
    border-left: 2px solid var(--nv-line-2);
}

.nv-ddoc-step__apis code {
    font-family: var(--nv-mono);
    font-size: 11px;
    line-height: 1.45;
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    color: var(--nv-ink-2);
    word-break: break-word;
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

/* Base URLs hairline strip */
.nv-ddoc-base-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin: 22px 0 18px;
}

.nv-ddoc-base-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
}

.nv-ddoc-base-box small {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--nv-muted);
    margin-bottom: 3px;
}

.nv-ddoc-base-box code {
    padding: 0 !important;
    border: 0 !important;
    background: transparent !important;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--nv-ink);
    word-break: break-all;
}

/* Crisp #0F172A Dark Code Blocks (app/developers.php style) */
.nv-ddoc-codebox {
    border-radius: 10px;
    border: 1px solid #1e293b;
    overflow: hidden;
    background: #0F172A;
    margin-top: 16px;
}

.nv-ddoc-codebox__bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 8px 14px;
    background: rgba(255, 255, 255, 0.03);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.nv-ddoc-lang-tabs {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex-wrap: wrap;
}

.nv-ddoc-lang-btn {
    height: 27px;
    padding: 0 10px;
    border-radius: 6px;
    border: 0;
    background: transparent;
    color: #94a3b8;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.14s ease, color 0.14s ease;
}

.nv-ddoc-lang-btn:hover {
    color: #f8fafc;
}

.nv-ddoc-lang-btn[aria-selected="true"] {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
}

.nv-ddoc-code-label {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: #94a3b8;
}

.nv-ddoc-copy-code {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 27px;
    padding: 0 10px;
    border-radius: 6px;
    border: 1px solid rgba(255, 255, 255, 0.14);
    background: rgba(255, 255, 255, 0.05);
    color: #e2e8f0;
    font-family: var(--nv-font);
    font-size: 11.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.14s ease, border-color 0.14s ease, color 0.14s ease;
}

.nv-ddoc-copy-code:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.28);
    color: #ffffff;
}

.nv-ddoc-pre {
    margin: 0;
    padding: 16px 18px;
    color: #e2e8f0;
    font-family: var(--nv-mono);
    font-size: 12.5px;
    line-height: 1.62;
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
    margin-top: 14px;
}

.nv-ddoc-scope {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 7px;
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 11.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
}

.nv-ddoc-scope.is-active {
    background: var(--nv-accent-soft);
    border-color: var(--nv-accent);
    color: var(--nv-accent-text);
}

/* Inputs & Selects */
.nv-ddoc-input,
.nv-ddoc-select {
    height: 36px;
    border-radius: 9px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: var(--nv-font);
    font-size: 13px;
    font-weight: 500;
    padding: 0 12px;
}

.nv-ddoc-input:focus,
.nv-ddoc-select:focus {
    outline: none;
    border-color: var(--nv-accent);
    box-shadow: 0 0 0 3px var(--nv-accent-soft);
}

/* Endpoint Reference (Hairline list, zero card soup) */
.nv-ddoc-ref-toolbar {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 16px 0 18px;
    border-top: 1px solid var(--nv-line);
    border-bottom: 1px solid var(--nv-line);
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
    max-width: 400px;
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

.nv-ddoc-search .nv-ddoc-input {
    width: 100%;
    padding-left: 36px;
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
    padding: 20px 0;
    border-bottom: 1px solid var(--nv-line);
}

.nv-ddoc-ep:last-child {
    border-bottom: 0;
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
    min-width: 56px;
    padding: 3px 8px;
    border-radius: 6px;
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
    border-radius: 7px;
    border: 1px solid var(--nv-line);
    background: var(--nv-surface);
    color: var(--nv-ink);
    font-family: var(--nv-mono);
    font-size: 12.5px;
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
    background: var(--nv-surface);
    border: 1px solid var(--nv-line);
    font-family: var(--nv-mono);
    font-size: 10.5px;
    font-weight: 600;
    color: var(--nv-ink-2);
    white-space: nowrap;
}

.nv-ddoc-tag.is-ext {
    background: var(--nv-good-soft);
    border-color: transparent;
    color: var(--nv-good);
    font-family: var(--nv-font);
    font-weight: 700;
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
    font-size: 13.5px;
    line-height: 1.55;
    color: var(--nv-ink-2);
    max-width: 820px;
}

.nv-ddoc-ep__specs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 10px;
    margin-top: 2px;
}

.nv-ddoc-spec {
    padding: 9px 12px;
    border-radius: 8px;
    background: var(--nv-surface);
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
    margin-bottom: 3px;
}

.nv-ddoc-spec code {
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: var(--nv-ink);
    background: transparent !important;
    border: 0 !important;
    padding: 0 !important;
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

/* Clean Hairline Tables */
.nv-ddoc-table-wrap {
    width: 100%;
    overflow-x: auto;
    border-top: 1px solid var(--nv-line);
    border-bottom: 1px solid var(--nv-line);
}

.nv-ddoc-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 660px;
}

.nv-ddoc-table th {
    padding: 12px 14px;
    text-align: left;
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: 0.02em;
    color: var(--nv-muted);
    border-bottom: 1px solid var(--nv-line);
    white-space: nowrap;
}

.nv-ddoc-table th:first-child,
.nv-ddoc-table td:first-child {
    padding-left: 0;
}

.nv-ddoc-table th:last-child,
.nv-ddoc-table td:last-child {
    padding-right: 0;
}

.nv-ddoc-table td {
    padding: 14px;
    border-bottom: 1px solid var(--nv-line);
    vertical-align: top;
    font-size: 13px;
    line-height: 1.55;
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

/* Calm Inline Callouts */
.nv-ddoc-callout {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    margin-top: 18px;
    border-radius: 10px;
    border-left: 3px solid var(--nv-info);
    background: var(--nv-info-soft);
    color: var(--nv-ink);
    font-size: 13px;
    line-height: 1.55;
}

.nv-ddoc-callout.is-warn {
    border-left-color: var(--nv-warn);
    background: var(--nv-warn-soft);
}

.nv-ddoc-callout svg {
    width: 17px;
    height: 17px;
    flex: none;
    margin-top: 2px;
    color: var(--nv-info);
}

.nv-ddoc-callout.is-warn svg {
    color: var(--nv-warn);
}

@media (max-width: 1080px) {
    .nv-ddoc-steps {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .nv-ddoc-base-grid {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 720px) {
    .nv-ddoc-topbar,
    .nv-ddoc-canvas {
        padding-left: 20px;
        padding-right: 20px;
    }
    .nv-ddoc-nav {
        padding-left: 16px;
        padding-right: 16px;
    }
    .nv-ddoc-steps {
        grid-template-columns: minmax(0, 1fr);
    }
    .nv-ddoc-table {
        min-width: 0;
    }
}
</style>

<div class="nv-ddoc-page" id="nv-ddoc-root">

    <!-- Personalized Reading Header -->
    <header class="nv-ddoc-topbar">
        <div class="nv-ddoc-topbar__head">
            <div class="nv-ddoc-topbar__intro">
                <div class="nv-ddoc-eyebrow">
                    <span>API Documentation</span>
                    <span class="nv-ddoc-eyebrow__sep">/</span>
                    <span class="nv-ddoc-eyebrow__meta"><?= $ddocEsc($ddocOrg) ?></span>
                    <span class="nv-ddoc-eyebrow__sep">&middot;</span>
                    <span class="nv-ddoc-eyebrow__meta"><?= $ddocEsc($ddocCountryName) ?> (<?= $ddocEsc($ddocCountryCode) ?> / <?= $ddocEsc($ddocCurrency) ?>)</span>
                    <span class="nv-pill is-good">v1.4</span>
                </div>
                <h1 class="nv-ddoc-topbar__title">NESVRA Developer Reference</h1>
                <p class="nv-ddoc-topbar__sub">
                    Integrate gift cards, airtime and data recharge, eSIM plans, bill payments, idempotent orders, and HMAC-signed webhooks directly from your backend.
                </p>
            </div>
            <div class="nv-ddoc-topbar__actions">
                <a href="index.php?page=console" class="nv-ddoc-btn nv-ddoc-btn--primary">Open Sandbox Console</a>
                <a href="index.php?page=keys" class="nv-ddoc-btn">API Keys</a>
                <a href="index.php?page=production" class="nv-ddoc-btn">Go Live</a>
            </div>
        </div>

        <div class="nv-ddoc-personalize">
            <div class="nv-ddoc-personalize__left">
                <label for="nv-ddoc-app-select" class="nv-ddoc-personalize__label">Personalize examples for:</label>
                <select id="nv-ddoc-app-select" class="nv-ddoc-select" aria-label="Personalize code examples for application">
                    <?php foreach ($ddocAppProfiles as $__idx => $__ap): ?>
                        <option value="<?= $ddocEsc($__ap['id']) ?>" <?= $__idx === 0 ? 'selected' : '' ?>>
                            <?= $ddocEsc($__ap['name']) ?> (<?= $ddocEsc($__ap['env']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="nv-ddoc-ctx-chip" id="nv-ddoc-active-key" title="Active API key prefix for selected app">
                    <?= $ddocEsc($ddocInitKey) ?>
                </span>
            </div>

            <div class="nv-ddoc-personalize__right">
                <button type="button" class="nv-ddoc-host" id="nv-ddoc-base-copy" data-ddoc-copy="<?= $ddocEsc($ddocInitBase) ?>" title="Copy API base URL">
                    <span id="nv-ddoc-base-label"><?= $ddocEsc($ddocInitBase) ?></span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Section Switcher Tabs -->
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

    <div class="nv-ddoc-canvas">

        <!-- SECTION 1: GETTING STARTED -->
        <section class="nv-ddoc-sec" id="nv-ddoc-sec-start" role="tabpanel" aria-labelledby="nv-ddoc-tab-start" data-ddoc-panel="start" <?= $ddocActiveSec !== 'start' ? 'hidden' : '' ?>>
            <div class="nv-ddoc-sec-head">
                <div class="nv-ddoc-prose">
                    <h2 class="nv-ddoc-h2">4-Step "Zero to First Live Order" Playbook</h2>
                    <p class="nv-ddoc-p">
                        Wire these external partner APIs into your backend before requesting live credentials in
                        <a href="index.php?page=production" class="nv-ddoc-link">Production access</a> and funding your settlement wallet under
                        <a href="index.php?page=billing" class="nv-ddoc-link">Billing &amp; wallet</a>.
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
                    <a href="index.php?page=keys">API keys &amp; apps &rarr;</a>
                </article>
                <article class="nv-ddoc-step">
                    <span class="nv-ddoc-step__num">2</span>
                    <h3>Discover &amp; Validate</h3>
                    <p>Query available SKUs for <?= $ddocEsc($ddocCountryName) ?> (<?= $ddocEsc($ddocCountryCode) ?>), detect carriers, verify meters, and list travel eSIM plans before debiting a user.</p>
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

            <div class="nv-ddoc-prose">
                <div class="nv-ddoc-base-grid">
                    <div class="nv-ddoc-base-box">
                        <div>
                            <small>Sandbox Base URL (nv_test_)</small>
                            <code>https://sandbox.api.nesvra.com/v1</code>
                        </div>
                        <button type="button" class="nv-ddoc-btn nv-ddoc-btn--sm" data-ddoc-copy="https://sandbox.api.nesvra.com/v1">Copy</button>
                    </div>
                    <div class="nv-ddoc-base-box">
                        <div>
                            <small>Production Base URL (nv_live_)</small>
                            <code>https://api.nesvra.com/v1</code>
                        </div>
                        <button type="button" class="nv-ddoc-btn nv-ddoc-btn--sm" data-ddoc-copy="https://api.nesvra.com/v1">Copy</button>
                    </div>
                </div>

                <div class="nv-ddoc-codebox" data-ddoc-singlecode>
                    <div class="nv-ddoc-codebox__bar">
                        <span class="nv-ddoc-code-label">.env (backend server only)</span>
                        <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy-single>Copy .env</button>
                    </div>
                    <pre class="nv-ddoc-pre" data-ddoc-tpl="env"><?= $ddocEsc($ddocEnvSnippet) ?></pre>
                </div>
            </div>

            <hr class="nv-ddoc-hr">

            <div class="nv-ddoc-prose">
                <h2 class="nv-ddoc-h2">Your first API request</h2>
                <p class="nv-ddoc-p">
                    All endpoints accept and return UTF-8 JSON over HTTPS. The examples below are pre-filled for
                    <strong data-ddoc-app-name><?= $ddocEsc($ddocInitAppNm) ?></strong> using region <code><?= $ddocEsc($ddocCountryCode) ?></code> and currency <code><?= $ddocEsc($ddocCurrency) ?></code>. Manage or rotate keys anytime in
                    <a href="index.php?page=keys" class="nv-ddoc-link">API keys &amp; apps</a>.
                </p>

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
                    <pre class="nv-ddoc-pre" data-ddoc-code="curl" data-ddoc-tpl="quick.curl"><?= $ddocEsc($ddocQuickCurl) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="node" data-ddoc-tpl="quick.node" hidden><?= $ddocEsc($ddocQuickNode) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="php" data-ddoc-tpl="quick.php" hidden><?= $ddocEsc($ddocQuickPhp) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="python" data-ddoc-tpl="quick.python" hidden><?= $ddocEsc($ddocQuickPython) ?></pre>
                </div>

                <div class="nv-ddoc-callout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>
                        Keep secret API keys strictly on your backend server. Track your integration readiness in the
                        <a href="index.php?page=checklist" class="nv-ddoc-link">Go-live checklist</a> or submit your live review under
                        <a href="index.php?page=production" class="nv-ddoc-link">Production access</a>.
                    </span>
                </div>
            </div>

            <?php if (!empty($ddocScenarios)): ?>
                <hr class="nv-ddoc-hr">

                <div class="nv-ddoc-sec-head">
                    <div class="nv-ddoc-prose">
                        <h2 class="nv-ddoc-h2">Sandbox test scenarios</h2>
                        <p class="nv-ddoc-muted">
                            Deterministic triggers for happy paths, async polling, low wallet balance, validation errors, rate limits, and supplier timeouts.
                        </p>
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
                                        <div style="font-weight:700;color:var(--nv-ink);margin-bottom:4px"><?= $ddocEsc($__sc['label'] ?? $__scId) ?></div>
                                        <code><?= $ddocEsc($__sc['trigger'] ?? '') ?></code>
                                    </td>
                                    <td data-label="Endpoint">
                                        <code><?= $ddocEsc($__sc['endpoint'] ?? '') ?></code>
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
            <?php endif; ?>
        </section>

        <!-- SECTION 2: AUTHENTICATION & IDEMPOTENCY -->
        <section class="nv-ddoc-sec" id="nv-ddoc-sec-auth" role="tabpanel" aria-labelledby="nv-ddoc-tab-auth" data-ddoc-panel="auth" <?= $ddocActiveSec !== 'auth' ? 'hidden' : '' ?>>
            <div class="nv-ddoc-prose">
                <h2 class="nv-ddoc-h2">Bearer / API key authentication</h2>
                <p class="nv-ddoc-p">
                    Authenticate server-to-server calls using your application secret in the <code>Authorization</code> header as a bearer token. Sandbox keys start with <code>nv_test_</code> and production keys start with <code>nv_live_</code>.
                </p>
                <p class="nv-ddoc-p">
                    When rotating keys in <a href="index.php?page=keys" class="nv-ddoc-link">API keys &amp; apps</a>, the previous secret remains valid during a 24-hour grace window so you can deploy updates without downtime. Highlighted scopes below are active on <strong data-ddoc-app-name><?= $ddocEsc($ddocInitAppNm) ?></strong>:
                </p>
                <div class="nv-ddoc-scopes" id="nv-ddoc-scope-list" aria-label="Available API scopes">
                    <?php
                    $__allScopes = array_keys($ddocContract['scopes'] ?? []);
                    foreach ($__allScopes as $__scName):
                        $__isOn = in_array($__scName, $ddocDefaultApp['scopes'], true);
                    ?>
                        <span class="nv-ddoc-scope <?= $__isOn ? 'is-active' : '' ?>" data-ddoc-scope="<?= $ddocEsc($__scName) ?>" title="<?= $ddocEsc($ddocContract['scopes'][$__scName] ?? '') ?>">
                            <?= $ddocEsc($__scName) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
                <div class="nv-ddoc-callout is-info" style="margin-top:14px">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span><strong>Partner API vs Dashboard API:</strong> External apps call <code><?= $ddocEsc($ddocContract['api_separation']['partner']['prefix'] ?? '/v1') ?></code> with a Bearer API key (<code><?= $ddocEsc($ddocSandboxBase) ?></code> / <code><?= $ddocEsc($ddocLiveBase) ?></code>). The dashboard UI uses <code><?= $ddocEsc($ddocContract['api_separation']['dashboard']['prefix'] ?? '/api/developer') ?></code> with session cookies and CSRF tokens only.</span>
                </div>
            </div>

            <hr class="nv-ddoc-hr">

            <div class="nv-ddoc-prose">
                <h2 class="nv-ddoc-h2">Idempotency-Key header</h2>
                <p class="nv-ddoc-p">
                    Pass a unique <code>Idempotency-Key</code> (such as UUID v4) on every mutating request like <code>POST /v1/orders</code>. Retrying the exact same request with the same key within <strong>24 hours</strong> safely returns the original cached response instead of creating a duplicate order or double debit.
                </p>
                <div class="nv-ddoc-callout is-warn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <span>Never reuse the same <code>Idempotency-Key</code> for a different customer, SKU, or order amount.</span>
                </div>
            </div>

            <hr class="nv-ddoc-hr">

            <div class="nv-ddoc-prose">
                <h2 class="nv-ddoc-h2">Authenticated idempotent order example</h2>
                <p class="nv-ddoc-p">
                    Create a gift card order safely using bearer auth for <strong data-ddoc-app-name><?= $ddocEsc($ddocInitAppNm) ?></strong>, settlement currency <code><?= $ddocEsc($ddocCurrency) ?></code>, and a freshly generated <code>Idempotency-Key</code>.
                </p>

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
                    <pre class="nv-ddoc-pre" data-ddoc-code="curl" data-ddoc-tpl="auth.curl"><?= $ddocEsc($ddocAuthCurl) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="node" data-ddoc-tpl="auth.node" hidden><?= $ddocEsc($ddocAuthNode) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="php" data-ddoc-tpl="auth.php" hidden><?= $ddocEsc($ddocAuthPhp) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="python" data-ddoc-tpl="auth.python" hidden><?= $ddocEsc($ddocAuthPython) ?></pre>
                </div>
            </div>
        </section>

        <!-- SECTION 3: ENDPOINT REFERENCE -->
        <section class="nv-ddoc-sec" id="nv-ddoc-sec-reference" role="tabpanel" aria-labelledby="nv-ddoc-tab-reference" data-ddoc-panel="reference" <?= $ddocActiveSec !== 'reference' ? 'hidden' : '' ?>>
            <div class="nv-ddoc-sec-head">
                <div class="nv-ddoc-prose">
                    <h2 class="nv-ddoc-h2">Endpoint reference</h2>
                    <p class="nv-ddoc-muted">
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
        </section>

        <!-- SECTION 4: WEBHOOKS & HMAC -->
        <section class="nv-ddoc-sec" id="nv-ddoc-sec-webhooks" role="tabpanel" aria-labelledby="nv-ddoc-tab-webhooks" data-ddoc-panel="webhooks" <?= $ddocActiveSec !== 'webhooks' ? 'hidden' : '' ?>>
            <div class="nv-ddoc-prose">
                <div class="nv-ddoc-sec-head" style="margin-bottom:10px">
                    <div>
                        <h2 class="nv-ddoc-h2">HMAC-SHA256 webhook signature verification</h2>
                    </div>
                    <a href="index.php?page=webhooks" class="nv-ddoc-btn nv-ddoc-btn--sm">Manage webhooks</a>
                </div>
                <p class="nv-ddoc-p">
                    Every delivery to your active endpoint <code id="nv-ddoc-wh-url"><?= $ddocEsc($ddocWebhookUrl) ?></code> includes <code>X-Nesvra-Timestamp</code> and <code>X-Nesvra-Signature</code> computed as
                    <code>HMAC-SHA256("{timestamp}.{raw_body}", secret)</code> using your signing secret (<code><?= $ddocEsc($ddocWebhookSecretMask) ?></code>).
                </p>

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
                    <pre class="nv-ddoc-pre" data-ddoc-code="curl" data-ddoc-tpl="hmac.curl"><?= $ddocEsc($ddocHmacCurl) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="node" data-ddoc-tpl="hmac.node" hidden><?= $ddocEsc($ddocHmacNode) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="php" data-ddoc-tpl="hmac.php" hidden><?= $ddocEsc($ddocHmacPhp) ?></pre>
                    <pre class="nv-ddoc-pre" data-ddoc-code="python" data-ddoc-tpl="hmac.python" hidden><?= $ddocEsc($ddocHmacPython) ?></pre>
                </div>

                <div class="nv-ddoc-callout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>
                        Verify signatures against the exact raw request body before parsing JSON, enforce a 5-minute timestamp window against replay attacks, compare digests with constant-time equality, and return HTTP <code>200</code> quickly before running async jobs.
                    </span>
                </div>
            </div>

            <hr class="nv-ddoc-hr">

            <div class="nv-ddoc-sec-head">
                <div class="nv-ddoc-prose">
                    <h2 class="nv-ddoc-h2">Subscribed event types</h2>
                    <p class="nv-ddoc-muted">Non-2xx responses are retried automatically with exponential backoff.</p>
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
                                <td data-label="Payload"><code><?= $ddocEsc($__ev['res']) ?></code></td>
                                <td data-label="Description"><?= $ddocEsc($__ev['purpose']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- SECTION 5: ERROR CODES -->
        <section class="nv-ddoc-sec" id="nv-ddoc-sec-errors" role="tabpanel" aria-labelledby="nv-ddoc-tab-errors" data-ddoc-panel="errors" <?= $ddocActiveSec !== 'errors' ? 'hidden' : '' ?>>
            <div class="nv-ddoc-prose">
                <h2 class="nv-ddoc-h2">Standard error response envelope</h2>
                <p class="nv-ddoc-p">
                    Every non-2xx API response returns a structured JSON object containing a machine-readable <code>code</code>, human-readable <code>message</code>, and correlation <code>request_id</code> you can inspect under
                    <a href="index.php?page=logs" class="nv-ddoc-link">Request logs</a>. For wallet balance errors (<code>402</code>), top up your <?= $ddocEsc($ddocCurrency) ?> balance in
                    <a href="index.php?page=billing" class="nv-ddoc-link">Billing &amp; wallet</a>.
                </p>

                <div class="nv-ddoc-codebox" data-ddoc-singlecode>
                    <div class="nv-ddoc-codebox__bar">
                        <span class="nv-ddoc-code-label">application/json</span>
                        <button type="button" class="nv-ddoc-copy-code" data-ddoc-copy-single>Copy</button>
                    </div>
                    <pre class="nv-ddoc-pre"><?= $ddocEsc($ddocErrorEnvelope) ?></pre>
                </div>
            </div>

            <hr class="nv-ddoc-hr">

            <div class="nv-ddoc-sec-head">
                <div class="nv-ddoc-prose">
                    <h2 class="nv-ddoc-h2">HTTP status &amp; retry guidance</h2>
                    <p class="nv-ddoc-muted">Recommended handling for 4xx client responses, rate limiting, and 5xx supplier errors.</p>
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
                                <td data-label="Code"><code><?= $ddocEsc($__err['sample']) ?></code></td>
                                <td data-label="Cause"><?= $ddocEsc($__err['cause']) ?></td>
                                <td data-label="Retryable"><span class="nv-ddoc-code-pill <?= $__retryTone ?>"><?= $ddocEsc($__err['retry']) ?></span></td>
                                <td data-label="Handling"><?= $ddocEsc($__err['backoff']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </div>

</div>

<script>
(() => {
    'use strict';

    const INIT_SEC   = <?= $ddocActiveSecJson ?>;
    const DDOC_CTX   = <?= $ddocCtxJson ?>;
    const VALID_SECS = ['start', 'auth', 'reference', 'webhooks', 'errors'];

    const secBtns   = Array.from(document.querySelectorAll('[data-ddoc-sec]'));
    const secPanels = Array.from(document.querySelectorAll('[data-ddoc-panel]'));

    const appSelect    = document.getElementById('nv-ddoc-app-select');
    const activeKeyEl  = document.getElementById('nv-ddoc-active-key');
    const baseCopyBtn  = document.getElementById('nv-ddoc-base-copy');
    const baseLabelEl  = document.getElementById('nv-ddoc-base-label');
    const whUrlEl      = document.getElementById('nv-ddoc-wh-url');
    const appNameNodes = Array.from(document.querySelectorAll('[data-ddoc-app-name]'));
    const scopeNodes   = Array.from(document.querySelectorAll('[data-ddoc-scope]'));
    const tplNodes     = Array.from(document.querySelectorAll('[data-ddoc-tpl]'));

    const epSearch  = document.getElementById('nv-ddoc-ep-search');
    const epMethod  = document.getElementById('nv-ddoc-ep-method');
    const epReset   = document.getElementById('nv-ddoc-ep-reset');
    const epModBtns = Array.from(document.querySelectorAll('[data-ddoc-mod]'));
    const epCards   = Array.from(document.querySelectorAll('[data-ddoc-ep]'));
    const epEmpty   = document.getElementById('nv-ddoc-ep-empty');
    const epCount   = document.getElementById('nv-ddoc-ref-count');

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

    // Dynamic snippet personalization (zero page reload)
    function buildSnippets(app) {
        const org      = DDOC_CTX.org || 'Nimbus Labs';
        const country  = DDOC_CTX.country || 'NG';
        const currency = DDOC_CTX.currency || 'NGN';
        const email    = DDOC_CTX.email || 'dev@nimbuslabs.example';
        const key      = app.key_prefix || 'nv_test_your_sandbox_key';
        const base     = app.base_url || 'https://sandbox.api.nesvra.com/v1';
        const whUrl    = app.webhook_url || DDOC_CTX.webhookUrl || 'https://hooks.nimbuslabs.example/nesvra/orders';
        const whMask   = app.webhook_mask || DDOC_CTX.webhookMask || 'whsec_7a2f...91de';

        return {
            'env': [
                `# ${org} - ${app.name} (${app.id})`,
                `NESVRA_BASE_URL=${base}`,
                `NESVRA_API_KEY=${key}`,
                `NESVRA_DEFAULT_COUNTRY=${country}`,
                `NESVRA_DEFAULT_CURRENCY=${currency}`,
                `NESVRA_WEBHOOK_URL=${whUrl}`,
                `NESVRA_WEBHOOK_SECRET=${whMask}`,
                '',
                '# Production (swap only after approval)',
                '# NESVRA_BASE_URL=https://api.nesvra.com/v1',
                '# NESVRA_API_KEY=nv_live_your_live_key',
            ].join('\n'),

            'quick.curl': [
                `curl -X GET "${base}/catalogue/products?country=${country}&currency=${currency}" \\`,
                `  -H "Authorization: Bearer ${key}" \\`,
                '  -H "Accept: application/json"',
            ].join('\n'),

            'quick.node': [
                `// App: ${app.name} (${app.id})`,
                `const res = await fetch('${base}/catalogue/products?country=${country}&currency=${currency}', {`,
                '  headers: {',
                `    'Authorization': 'Bearer ${key}',`,
                "    'Accept': 'application/json',",
                '  },',
                '});',
                '',
                'if (!res.ok) throw new Error(`HTTP ${res.status}`);',
                'const data = await res.json();',
                'console.log(data.items);',
            ].join('\n'),

            'quick.php': [
                '<?php',
                `// App: ${app.name} (${app.id})`,
                `$ch = curl_init('${base}/catalogue/products?country=${country}&currency=${currency}');`,
                'curl_setopt_array($ch, [',
                '    CURLOPT_RETURNTRANSFER => true,',
                '    CURLOPT_HTTPHEADER => [',
                `        'Authorization: Bearer ${key}',`,
                "        'Accept: application/json',",
                '    ],',
                ']);',
                '$body   = curl_exec($ch);',
                '$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);',
                'curl_close($ch);',
                '$data = json_decode($body, true);',
            ].join('\n'),

            'quick.python': [
                `# App: ${app.name} (${app.id})`,
                'import requests',
                '',
                'res = requests.get(',
                `    "${base}/catalogue/products",`,
                `    params={"country": "${country}", "currency": "${currency}"},`,
                '    headers={',
                `        "Authorization": "Bearer ${key}",`,
                '        "Accept": "application/json",',
                '    },',
                '    timeout=10,',
                ')',
                'res.raise_for_status()',
                'print(res.json())',
            ].join('\n'),

            'auth.curl': [
                `curl -X POST "${base}/orders" \\`,
                `  -H "Authorization: Bearer ${key}" \\`,
                '  -H "Content-Type: application/json" \\',
                '  -H "Idempotency-Key: 9b2f4e10-8c34-4a7b-9f1e-0d52b6318c44" \\',
                "  -d '{",
                '    "sku": "GC-AMZ-050",',
                `    "country": "${country}",`,
                `    "currency": "${currency}",`,
                '    "amount": 25000,',
                `    "recipient": "${email}"`,
                "  }'",
            ].join('\n'),

            'auth.node': [
                `// App: ${app.name} (${app.id})`,
                "import crypto from 'node:crypto';",
                '',
                'const idempotencyKey = crypto.randomUUID();',
                `const res = await fetch('${base}/orders', {`,
                "  method: 'POST',",
                '  headers: {',
                `    'Authorization': 'Bearer ${key}',`,
                "    'Content-Type': 'application/json',",
                "    'Idempotency-Key': idempotencyKey,",
                '  },',
                '  body: JSON.stringify({',
                "    sku: 'GC-AMZ-050',",
                `    country: '${country}',`,
                `    currency: '${currency}',`,
                '    amount: 25000,',
                `    recipient: '${email}',`,
                '  }),',
                '});',
                '',
                'const order = await res.json();',
                'console.log(order.id, order.status);',
            ].join('\n'),

            'auth.php': [
                '<?php',
                `// App: ${app.name} (${app.id})`,
                '$idempotencyKey = bin2hex(random_bytes(16));',
                '$payload = json_encode([',
                "    'sku'       => 'GC-AMZ-050',",
                `    'country'   => '${country}',`,
                `    'currency'  => '${currency}',`,
                "    'amount'    => 25000,",
                `    'recipient' => '${email}',`,
                ']);',
                '',
                `$ch = curl_init('${base}/orders');`,
                'curl_setopt_array($ch, [',
                '    CURLOPT_POST           => true,',
                '    CURLOPT_POSTFIELDS     => $payload,',
                '    CURLOPT_RETURNTRANSFER => true,',
                '    CURLOPT_HTTPHEADER     => [',
                `        'Authorization: Bearer ${key}',`,
                "        'Content-Type: application/json',",
                "        'Idempotency-Key: ' . $idempotencyKey,",
                '    ],',
                ']);',
                '$order = json_decode(curl_exec($ch), true);',
                'curl_close($ch);',
            ].join('\n'),

            'auth.python': [
                `# App: ${app.name} (${app.id})`,
                'import uuid',
                'import requests',
                '',
                'res = requests.post(',
                `    "${base}/orders",`,
                '    headers={',
                `        "Authorization": "Bearer ${key}",`,
                '        "Content-Type": "application/json",',
                '        "Idempotency-Key": str(uuid.uuid4()),',
                '    },',
                '    json={',
                '        "sku": "GC-AMZ-050",',
                `        "country": "${country}",`,
                `        "currency": "${currency}",`,
                '        "amount": 25000,',
                `        "recipient": "${email}",`,
                '    },',
                '    timeout=15,',
                ')',
                'res.raise_for_status()',
                'print(res.json())',
            ].join('\n'),

            'hmac.curl': [
                `# Test your active webhook listener (${app.name})`,
                `SECRET="${whMask}"`,
                'TS="$(date +%s)"',
                `BODY='{"id":"EVT-7808","type":"order.completed","data":{"order_id":"ORD-88241","currency":"${currency}"}}'`,
                'SIG="$(printf \'%s.%s\' "$TS" "$BODY" | openssl dgst -sha256 -hmac "$SECRET" | awk \'{print $2}\')"',
                '',
                `curl -X POST "${whUrl}" \\`,
                '  -H "Content-Type: application/json" \\',
                '  -H "X-Nesvra-Timestamp: $TS" \\',
                '  -H "X-Nesvra-Signature: $SIG" \\',
                '  -d "$BODY"',
            ].join('\n'),

            'hmac.node': [
                `// Verify deliveries sent to ${whUrl}`,
                "import crypto from 'node:crypto';",
                '',
                'export function verifyWebhook(rawBody, timestampHeader, signatureHeader, secret = process.env.NESVRA_WEBHOOK_SECRET) {',
                '  const ageSec = Math.abs(Math.floor(Date.now() / 1000) - Number(timestampHeader));',
                '  if (!Number.isFinite(ageSec) || ageSec > 300) {',
                '    return false;',
                '  }',
                '',
                '  const signedPayload = `${timestampHeader}.${rawBody}`;',
                '  const expected = crypto',
                "    .createHmac('sha256', secret)",
                "    .update(signedPayload, 'utf8')",
                "    .digest('hex');",
                '',
                "  const a = Buffer.from(expected, 'hex');",
                "  const b = Buffer.from(String(signatureHeader || ''), 'hex');",
                '  if (a.length !== b.length) return false;',
                '',
                '  return crypto.timingSafeEqual(a, b);',
                '}',
            ].join('\n'),

            'hmac.php': [
                '<?php',
                `// Verify deliveries sent to ${whUrl}`,
                'function verifyNesvraWebhook(string $rawBody, string $timestamp, string $signature, string $secret): bool',
                '{',
                '    if (!ctype_digit($timestamp) || abs(time() - (int) $timestamp) > 300) {',
                '        return false;',
                '    }',
                '',
                "    $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);",
                '    return hash_equals($expected, strtolower(trim($signature)));',
                '}',
                '',
                "$raw = file_get_contents('php://input');",
                "$ts  = $_SERVER['HTTP_X_NESVRA_TIMESTAMP'] ?? '';",
                "$sig = $_SERVER['HTTP_X_NESVRA_SIGNATURE'] ?? '';",
                '',
                "if (!verifyNesvraWebhook($raw, $ts, $sig, getenv('NESVRA_WEBHOOK_SECRET'))) {",
                '    http_response_code(401);',
                "    exit('Invalid signature');",
                '}',
                'http_response_code(200);',
                'echo \'{"received":true}\';',
            ].join('\n'),

            'hmac.python': [
                `# Verify deliveries sent to ${whUrl}`,
                'import hashlib',
                'import hmac',
                'import time',
                '',
                'def verify_nesvra_webhook(raw_body: bytes, timestamp: str, signature: str, secret: str) -> bool:',
                '    try:',
                '        ts_int = int(timestamp)',
                '    except ValueError:',
                '        return False',
                '    if abs(int(time.time()) - ts_int) > 300:',
                '        return False',
                '',
                '    message = f"{timestamp}.".encode("utf-8") + raw_body',
                '    expected = hmac.new(secret.encode("utf-8"), message, hashlib.sha256).hexdigest()',
                '    return hmac.compare_digest(expected, signature.strip().lower())',
            ].join('\n'),
        };
    }

    function applyPersonalization(appId, announce) {
        const apps = Array.isArray(DDOC_CTX.apps) ? DDOC_CTX.apps : [];
        const app  = apps.find((a) => a.id === appId) || apps[0];
        if (!app) return;

        const snippets = buildSnippets(app);
        tplNodes.forEach((node) => {
            const key = node.getAttribute('data-ddoc-tpl');
            if (key && Object.prototype.hasOwnProperty.call(snippets, key)) {
                node.textContent = snippets[key];
            }
        });

        if (activeKeyEl) activeKeyEl.textContent = app.key_prefix;
        if (baseLabelEl) baseLabelEl.textContent = app.base_url;
        if (baseCopyBtn) baseCopyBtn.setAttribute('data-ddoc-copy', app.base_url);
        if (whUrlEl)     whUrlEl.textContent     = app.webhook_url;

        appNameNodes.forEach((el) => {
            el.textContent = app.name;
        });

        const activeScopes = Array.isArray(app.scopes) ? app.scopes : [];
        scopeNodes.forEach((el) => {
            const sc = el.getAttribute('data-ddoc-scope') || '';
            el.classList.toggle('is-active', activeScopes.includes(sc));
        });

        if (announce) {
            notify('Code examples updated for ' + app.name + ' (' + app.key_prefix + ').', 'good');
        }
    }

    if (appSelect) {
        appSelect.addEventListener('change', () => {
            applyPersonalization(appSelect.value, true);
        });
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
        const btns    = Array.from(group.querySelectorAll('[data-ddoc-lang]'));
        const pres    = Array.from(group.querySelectorAll('[data-ddoc-code]'));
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

    // Single code block copy (.env, error envelope)
    document.querySelectorAll('[data-ddoc-singlecode]').forEach((box) => {
        const pre     = box.querySelector('pre');
        const copyBtn = box.querySelector('[data-ddoc-copy-single]');
        if (copyBtn && pre) {
            copyBtn.addEventListener('click', () => {
                copyText(pre.textContent || '', 'Snippet copied to clipboard.');
                const prev = copyBtn.textContent;
                copyBtn.textContent = 'Copied';
                setTimeout(() => { copyBtn.textContent = prev; }, 1400);
            });
        }
    });

    // Generic copy triggers (base URL, path chips)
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
        const q      = String((epSearch && epSearch.value) || '').trim().toLowerCase();
        const method = String((epMethod && epMethod.value) || 'ALL').toUpperCase();
        let shown = 0;

        epCards.forEach((card) => {
            const cMethod = String(card.dataset.method || '').toUpperCase();
            const cMod    = String(card.dataset.module || '');
            const cHay    = String(card.dataset.search || '');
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
