<?php
/**
 * Replaceable data access layer.
 *
 * Views call NesvraData, which calls an adapter that implements NesvraAdapter.
 * LocalAdapter serves the bundled catalogue and keeps platform-owned records locally. HttpApiAdapter
 * is selected by setting config api.adapter = 'http' and api.base_url, without changing views.
 *
 * Endpoint names map to docs/API-INTEGRATION-SPECIFICATION.md and app/data/api-endpoints.php.
 */

interface NesvraAdapter
{
    /**
     * @param string $endpoint Registry name, for example 'catalogue.products.list'
     * @param array  $params   Query or body parameters
     * @return array{ok:bool,status:int,data:mixed,error:?array,meta:array}
     */
    public function call(string $endpoint, array $params = []): array;
}

/** Normalised error used by every adapter. */
function api_error(int $status, string $code, string $message, array $details = []): array
{
    return ['ok' => false, 'status' => $status, 'data' => null, 'error' => ['code' => $code, 'message' => $message, 'details' => $details], 'meta' => []];
}

function api_ok($data, array $meta = []): array
{
    return ['ok' => true, 'status' => 200, 'data' => $data, 'error' => null, 'meta' => $meta];
}

/**
 * Endpoints whose effect happens outside NESVRA (money movement, supplier fulfilment, messaging,
 * identity checks, bookings). The local adapter never pretends these succeeded.
 */
function api_external_prefixes(): array
{
    return ['payments.', 'checkout.', 'public.orders.create', 'orders.create', 'cart.revalidate', 'wallet.deposits', 'wallet.withdrawals', 'wallet.transfers',
        'wallet.fx.execute', 'agent.payouts', 'merchant.payouts', 'payouts.', 'agent.float.topup', 'agent.sales.create', 'cards.', 'travel.flights.search',
        'travel.flights.price', 'travel.flights.book', 'travel.hotels.search', 'travel.hotels.book', 'esim.order', 'recharge.send', 'bills.pay', 'bulk.batches.submit',
        'kyc.submit', 'notifications.send', 'newsletter.', 'support.tickets.create', 'auth.oauth.', 'rihana.message', 'rihana.handover', 'admin.providers.test',
        'admin.orders.retry', 'merchant.invoices.send', 'orders.codes', 'apps.keys.reveal',
        'agent.float.allocate', 'merchant.payment_links.create', 'admin.refunds.decide', 'admin.adjustments.create'];
}

function api_is_external(string $endpoint): bool
{
    foreach (api_external_prefixes() as $p) {
        if (strpos($endpoint, $p) === 0) {
            return true;
        }
    }
    return false;
}

/**
 * Local adapter (api.adapter = 'local').
 * Serves catalogue, content and configuration from core/data. Platform-owned writes (profile, settings,
 * CMS, configuration) are accepted for the browser's local store. External operations return
 * 'service_unavailable' so the interface can show a truthful result: nothing was charged, sent or booked.
 */
class LocalAdapter implements NesvraAdapter
{
    public function call(string $endpoint, array $params = []): array
    {
        $registry = require NESVRA_APP . '/data/api-endpoints.php';
        $def = $registry[$endpoint] ?? null;
        if (!$def) {
            return api_error(404, 'unknown_endpoint', 'This endpoint is not in the registry.');
        }
        if (api_is_external($endpoint)) {
            return api_error(503, 'service_unavailable', 'This service is not available at the moment. Nothing was charged, sent or booked.');
        }
        if (($def['method'] ?? 'GET') !== 'GET') {
            return api_ok(['stored' => 'local'], ['source' => 'local']);
        }
        return api_ok(['source' => 'local'], ['source' => 'catalogue']);
    }
}

/** Backwards-compatible name used by earlier integrations. */
class PreviewAdapter extends LocalAdapter
{
}

/** Build the adapter selected in core/config.php. */
function nesvra_adapter(): NesvraAdapter
{
    if (cfg('api.adapter', 'local') === 'http' && trim((string) cfg('api.base_url', '')) !== '') {
        return new HttpApiAdapter((string) cfg('api.base_url'), (string) cfg('api.version', 'v1'), (int) cfg('api.timeout_ms', 15000));
    }
    return new LocalAdapter();
}

/**
 * HTTP adapter (api.adapter = 'http').
 * Implements base URL handling, JSON and multipart bodies, auth header placeholder,
 * CSRF expectation, timeout and error mapping. Requires the curl extension.
 */
class HttpApiAdapter implements NesvraAdapter
{
    public function __construct(private string $baseUrl, private string $version = 'v1', private int $timeoutMs = 15000, private ?string $bearer = null, private ?string $csrf = null)
    {
    }

    public function call(string $endpoint, array $params = []): array
    {
        $registry = require NESVRA_APP . '/data/api-endpoints.php';
        $def = $registry[$endpoint] ?? null;
        if (!$def) {
            return api_error(404, 'unknown_endpoint', 'Unknown endpoint.');
        }
        if ($this->baseUrl === '' || !function_exists('curl_init')) {
            return api_error(503, 'not_configured', 'The API base URL is not configured.');
        }
        $path = $def['path'];
        foreach ($params as $k => $v) {
            if (is_scalar($v) && strpos($path, '{' . $k . '}') !== false) {
                $path = str_replace('{' . $k . '}', rawurlencode((string) $v), $path);
                unset($params[$k]);
            }
        }
        $url = rtrim($this->baseUrl, '/') . $path;
        $method = $def['method'];
        $headers = ['Accept: application/json', 'X-Client: nesvra-web-frontend'];
        if ($this->bearer) {
            $headers[] = 'Authorization: Bearer ' . $this->bearer;
        }
        if ($this->csrf && $method !== 'GET') {
            $headers[] = 'X-CSRF-Token: ' . $this->csrf;
        }
        if ($method !== 'GET' && !empty($def['idempotent'])) {
            $headers[] = 'Idempotency-Key: ' . bin2hex(random_bytes(16));
        }
        // Server-side reads on behalf of the signed-in person: forward only the session cookies named in
        // api.forward_cookies (set by the backend on the shared parent domain) and the interface language.
        $fwd = [];
        foreach ((array) cfg('api.forward_cookies', []) as $name) {
            if (isset($_COOKIE[$name]) && is_string($_COOKIE[$name])) {
                $fwd[] = $name . '=' . rawurlencode($_COOKIE[$name]);
            }
        }
        if ($fwd) {
            $headers[] = 'Cookie: ' . implode('; ', $fwd);
        }
        $headers[] = 'Accept-Language: ' . lang();
        $ch = curl_init();
        if ($method === 'GET' && $params) {
            $url .= '?' . http_build_query($params);
        } elseif ($method !== 'GET') {
            if (!empty($def['multipart'])) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
            } else {
                $headers[] = 'Content-Type: application/json';
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
            }
        }
        curl_setopt_array($ch, [CURLOPT_URL => $url, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT_MS => $this->timeoutMs,
            CURLOPT_CONNECTTIMEOUT_MS => min(3000, $this->timeoutMs), CURLOPT_FOLLOWLOCATION => false]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        if ($body === false) {
            return api_error(504, 'network_error', 'The service did not respond in time. The result is unknown, please check status before retrying.', ['transport' => $err]);
        }
        $json = json_decode((string) $body, true);
        if ($status >= 400) {
            return api_error($status, $json['error']['code'] ?? 'http_' . $status, $json['error']['message'] ?? 'The request failed.', $json['error']['details'] ?? []);
        }
        return api_ok($json['data'] ?? $json, $json['meta'] ?? []);
    }
}
