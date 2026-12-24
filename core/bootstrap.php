<?php
/**
 * Application bootstrap: configuration, helpers, data providers, routing and dispatch.
 */

$GLOBALS['NESVRA_CONFIG'] = require NESVRA_APP . '/config.php';
date_default_timezone_set((string) ($GLOBALS['NESVRA_CONFIG']['locale']['timezone'] ?? 'UTC'));
mb_internal_encoding('UTF-8');

require NESVRA_APP . '/lib/helpers.php';
require NESVRA_APP . '/lib/components.php';
require NESVRA_APP . '/lib/generator.php';
require NESVRA_APP . '/lib/DataProvider.php';
require NESVRA_APP . '/lib/ApiClient.php';
require NESVRA_APP . '/lib/OAuth.php';

// Data layer. Views read data through the provider, never from files directly.
$GLOBALS['NV_DATA'] = array_merge(
    require NESVRA_APP . '/data/geo.php',
    require NESVRA_APP . '/data/catalogue.php'
);
$GLOBALS['NV_DB'] = new NesvraData(nesvra_adapter());

$GLOBALS['NV_ROUTES'] = require NESVRA_APP . '/routes.php';

/** Send baseline security headers. HSTS is added automatically when the request arrives over HTTPS. */
function nesvra_headers(): void
{
    if (headers_sent()) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    if ($https) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
    header('Cross-Origin-Opener-Policy: same-origin');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    // With the http adapter the browser calls the API origin directly, so it is the only addition to connect-src.
    $connect = "'self'";
    if (cfg('api.adapter') === 'http' && ($api = parse_url((string) cfg('api.base_url', ''))) && !empty($api['scheme']) && !empty($api['host'])) {
        $connect .= ' ' . $api['scheme'] . '://' . $api['host'] . (isset($api['port']) ? ':' . $api['port'] : '');
    }
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self' 'unsafe-inline'; script-src 'self'; font-src 'self'; connect-src {$connect}; frame-ancestors 'self'; base-uri 'self'; form-action 'self' https://accounts.google.com https://www.facebook.com; object-src 'none'");
}

function nesvra_request_path(): string
{
    if (isset($_GET['route']) && is_string($_GET['route'])) {
        $path = $_GET['route'];
    } else {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = rawurldecode($uri);
        $base = base_path();
        if ($base !== '' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }
        if (strpos($uri, '/index.php') === 0) {
            $uri = substr($uri, 10);
        }
        $path = $uri;
    }
    $path = '/' . trim(preg_replace('#/+#', '/', (string) $path), '/');
    // Reject unexpected characters early.
    if (!preg_match('#^[A-Za-z0-9/\-_.{}]*$#', $path)) {
        return '/__invalid__';
    }
    return $path;
}

function nesvra_match(string $path): ?array
{
    $routes = $GLOBALS['NV_ROUTES'];
    if (isset($routes[$path])) {
        return [$routes[$path], []];
    }
    foreach ($routes as $pattern => $r) {
        if (strpos($pattern, '{') === false) {
            continue;
        }
        $re = '#^' . preg_replace('#\\\\\{([a-z_]+)\\\\\}#', '(?P<$1>[A-Za-z0-9\-_.]+)', preg_quote($pattern, '#')) . '$#';
        if (preg_match($re, $path, $m)) {
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            return [$r, $params];
        }
    }
    return null;
}

function nesvra_dispatch(): void
{
    nesvra_headers();
    $path = nesvra_request_path();
    $GLOBALS['NESVRA_PATH'] = $path;

    // Machine-readable endpoints
    if ($path === '/sitemap.xml') {
        require NESVRA_APP . '/views/system/sitemap.php';
        return;
    }
    if ($path === '/search-index.json') {
        require NESVRA_APP . '/views/system/search-index.php';
        return;
    }
    if ($path === '/robots.txt') {
        require NESVRA_APP . '/views/system/robots.php';
        return;
    }
    // Social sign-in endpoints (core/lib/OAuth.php)
    if (preg_match('#^/auth/oauth/([a-z]+)(/callback)?$#', $path, $om)) {
        empty($om[2]) ? oauth_start($om[1]) : oauth_callback($om[1]);
        return;
    }

    $match = nesvra_match($path);
    if (!$match) {
        not_found();
    }
    [$route, $params] = $match;

    if (!empty($route['redirect'])) {
        $target = $route['redirect'];
        foreach ($params as $k => $v) {
            $target = str_replace('{' . $k . '}', $v, $target);
        }
        header('Location: ' . url($target, $route['redirect_query'] ?? []), true, 302);
        return;
    }

    $GLOBALS['NV_PAGE'] = [
        'title' => $route['title'] ?? 'NESVRA Global',
        'description' => $route['desc'] ?? 'NESVRA Global digital marketplace.',
        'env' => $route['env'] ?? 'public',
        'module' => $route['module'] ?? null,
        'robots' => $route['robots'] ?? (($route['env'] ?? 'public') === 'public' ? 'index,follow' : 'noindex,nofollow'),
        'route' => $route,
        'params' => $params,
        'crumbs' => $route['crumbs'] ?? null,
    ];
    // Workspaces, account, authentication and transactional pages must never be stored by browsers or shared
    // caches (proxies, CDNs). Public marketing pages revalidate on every visit.
    $private = $GLOBALS['NV_PAGE']['env'] !== 'public' || str_contains($GLOBALS['NV_PAGE']['robots'], 'noindex');
    if ($private) {
        header('Cache-Control: no-store, private, max-age=0');
        header('Pragma: no-cache');
        header('X-Robots-Tag: ' . str_replace(',', ', ', $GLOBALS['NV_PAGE']['robots']));
    } else {
        header('Cache-Control: no-cache, public');
    }
    if (!in_array($GLOBALS['NV_PAGE']['env'], ['public', 'auth'], true)) {
        $GLOBALS['NV_PAGE']['title'] = implode(' · ', array_map('tw', explode(' · ', (string) $GLOBALS['NV_PAGE']['title'])));
    }
    $vars = array_merge($route['vars'] ?? [], ['params' => $params, 'route' => $route]);
    render_page($route['view'], $vars, $route['layout'] ?? 'public');
}
