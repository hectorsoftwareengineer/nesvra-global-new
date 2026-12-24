<?php
/**
 * Shared helper functions: escaping, URLs, assets, locale, currency, rendering.
 */

function cfg(string $key, $default = null)
{
    $parts = explode('.', $key);
    $value = $GLOBALS['NESVRA_CONFIG'] ?? [];
    foreach ($parts as $p) {
        if (!is_array($value) || !array_key_exists($p, $value)) {
            return $default;
        }
        $value = $value[$p];
    }
    return $value;
}

/** Escape any value for HTML output. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Escape a value for a JSON block embedded in HTML. */
function json_attr($value): string
{
    return e(json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

function json_script($value): string
{
    // Safe for <script type="application/json"> blocks.
    return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}

/** Detected base path, for example '' at domain root or '/nesvra' in a subdirectory. */
function base_path(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $configured = trim((string) cfg('url.base_url', ''));
    if ($configured !== '') {
        $path = parse_url($configured, PHP_URL_PATH) ?: '';
        return $base = rtrim($path, '/');
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    if (basename($script) !== 'index.php') {
        return $base = '';
    }
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return $base = ($dir === '.' ? '' : $dir);
}

function site_origin(): string
{
    $configured = trim((string) cfg('url.canonical_host', ''));
    if ($configured !== '') {
        return rtrim($configured, '/');
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $host);
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Build an application URL from a route path. */
function url(string $path = '/', array $query = []): string
{
    $path = '/' . ltrim($path, '/');
    if ($path !== '/') {
        $path = rtrim($path, '/');
    }
    $fragment = '';
    if (($hashPos = strpos($path, '#')) !== false) {
        $fragment = substr($path, $hashPos);
        $path = substr($path, 0, $hashPos);
    }
    if (cfg('url.pretty_urls', true)) {
        $u = base_path() . $path;
        if ($query) {
            $u .= '?' . http_build_query($query);
        }
    } else {
        $u = base_path() . '/index.php?' . http_build_query(array_merge(['route' => $path], $query));
    }
    return $u . $fragment;
}

function abs_url(string $path = '/'): string
{
    return site_origin() . url($path);
}

function asset(string $path): string
{
    $file = NESVRA_ROOT . '/' . cfg('url.asset_path', 'assets') . '/' . ltrim($path, '/');
    $v = is_file($file) ? substr((string) filemtime($file), -6) : '1';
    return base_path() . '/' . cfg('url.asset_path', 'assets') . '/' . ltrim($path, '/') . '?v=' . $v;
}

function current_path(): string
{
    return $GLOBALS['NESVRA_PATH'] ?? '/';
}

function is_active(string $path, bool $prefix = false): bool
{
    $cur = current_path();
    if ($prefix) {
        return $cur === $path || strpos($cur, rtrim($path, '/') . '/') === 0;
    }
    return $cur === $path;
}

/* ---------------- Locale, currency and country ---------------- */

function lang(): string
{
    static $lang = null;
    if ($lang) {
        return $lang;
    }
    $langs = cfg('locale.languages', []);
    $q = is_string($_GET['lang'] ?? null) ? $_GET['lang'] : '';
    if ($q !== '' && isset($langs[$q])) {
        return $lang = $q;
    }
    $c = $_COOKIE['nv_lang'] ?? '';
    return $lang = isset($langs[$c]) ? $c : cfg('locale.default_language', 'en');
}

function lang_dir(): string
{
    return cfg('locale.languages.' . lang() . '.dir', 'ltr');
}

/** Translate a UI key. Falls back to English, then to the key text. */
function t(string $key, array $vars = []): string
{
    static $dict = null;
    if ($dict === null) {
        $dict = require NESVRA_APP . '/data/i18n.php';
    }
    $l = lang();
    $text = $dict[$l][$key] ?? $dict['en'][$key] ?? $key;
    foreach ($vars as $k => $v) {
        $text = str_replace('{' . $k . '}', (string) $v, $text);
    }
    return $text;
}

/** Translate with an inline English default: tt('home.hero.title', 'Everything digital...'). */
function tt(string $key, string $english, array $vars = []): string
{
    $txt = t($key, $vars);
    if ($txt === $key) {
        $txt = $english;
        foreach ($vars as $k => $v) $txt = str_replace('{' . $k . '}', (string) $v, $txt);
    }
    return $txt;
}

/** Translate a workspace label (menus, headings, breadcrumbs) using core/data/i18n-workspace.php. */
function tw(string $english): string
{
    static $dict = null;
    $l = lang();
    if ($l === 'en') return $english;
    if ($dict === null) $dict = require NESVRA_APP . '/data/i18n-workspace.php';
    return $dict[$english][$l] ?? $english;
}

function currencies(): array
{
    return $GLOBALS['NV_DATA']['currencies'];
}

function currency(): string
{
    static $cur = null;
    if ($cur) {
        return $cur;
    }
    $c = strtoupper($_COOKIE['nv_currency'] ?? '');
    return $cur = isset(currencies()[$c]) ? $c : cfg('locale.default_currency', 'USD');
}

function market(): string
{
    $c = strtoupper((string) ($_COOKIE['nv_country'] ?? ''));
    return isset($GLOBALS['NV_DATA']['world'][$c]) ? $c : 'GLOBAL';
}

/** Country display name for any ISO code (markets first, then the world registry). */
function country_name(string $cc): string
{
    $cc = strtoupper($cc);
    return $GLOBALS['NV_DATA']['countries'][$cc]['name'] ?? ($GLOBALS['NV_DATA']['world'][$cc]['name'] ?? $cc);
}

/** Flag image for an ISO country code (decorative; the country name is always shown next to it). */
function flag(string $cc, int $w = 20): string
{
    $cc = strtolower($cc);
    if (!preg_match('/^[a-z]{2}$/', $cc) || !is_file(NESVRA_ROOT . '/assets/img/flags/' . $cc . '.svg')) {
        return '<span class="flag flag-none" aria-hidden="true">' . icon('global-line') . '</span>';
    }
    return '<img class="flag" src="' . e(base_path() . '/assets/img/flags/' . $cc . '.svg') . '" width="' . $w . '" height="' . (int) round($w * 0.75) . '" alt="" loading="lazy" decoding="async">';
}

/** Convert a USD catalogue amount to the display currency (indicative reference rate) and format it. */
function money($usd, ?string $code = null, bool $convert = true): string
{
    $code = $code ?: currency();
    $cur = currencies()[$code] ?? currencies()['USD'];
    $amount = $convert ? (float) $usd * $cur['rate'] : (float) $usd;
    $dec = $cur['decimals'];
    return $cur['symbol'] . number_format($amount, $dec);
}

/** Format an amount already in the given currency (no conversion). */
function amount($value, string $code = 'USD'): string
{
    return money($value, $code, false);
}

function fdate(string $date, bool $time = false): string
{
    $ts = strtotime($date);
    if (!$ts) {
        return e($date);
    }
    return date($time ? 'd M Y, H:i' : 'd M Y', $ts) . ($time ? ' UTC' : '');
}

/* ---------------- Rendering ---------------- */

function view_path(string $view): string
{
    return NESVRA_APP . '/views/' . $view . '.php';
}

function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    include view_path('partials/' . $name);
}

function render_page(string $view, array $vars = [], string $layout = 'public'): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    include view_path($view);
    $content = ob_get_clean();
    $page = $GLOBALS['NV_PAGE'];
    include view_path('layouts/' . $layout);
}

function icon(string $name, string $class = ''): string
{
    return '<i class="ri-' . e($name) . ($class ? ' ' . e($class) : '') . '" aria-hidden="true"></i>';
}

/** Consistent status badge. Text is always shown, colour is never the only signal. */
function badge(string $status): string
{
    $s = strtolower($status);
    $map = [
        'success' => ['completed', 'delivered', 'active', 'approved', 'paid', 'settled', 'verified', 'resolved', 'published', 'healthy', 'enabled', 'available', 'live', 'matched', 'confirmed', 'sold', 'accepted', 'balanced', 'connected', 'open'],
        'warning' => ['pending', 'processing', 'in review', 'under review', 'scheduled', 'reserved', 'awaiting approval', 'queued', 'draft', 'follow-up', 'degraded', 'partial', 'submitted', 'investigating', 'low stock', 'ready', 'in progress', 'awaiting provider', 'requested', 'escalated', 'unmatched', 'sandbox only'],
        'danger'  => ['failed', 'rejected', 'declined', 'suspended', 'cancelled', 'expired', 'disabled', 'blocked', 'frozen', 'overdue', 'down', 'breached', 'revoked', 'chargeback', 'high risk', 'closed'],
        'info'    => ['unknown', 'refunded', 'reversed', 'candidate', 'evaluation', 'credentials required', 'indicative', 'new', 'standby', 'test', 'sandbox', 'not published', 'not configured', 'unavailable', 'maintenance', 'medium risk', 'low risk', 'assigned', 'secondary', 'primary'],
    ];
    $tone = 'neutral';
    foreach ($map as $k => $list) {
        if (in_array($s, $list, true)) {
            $tone = $k;
            break;
        }
    }
    return '<span class="badge badge-' . $tone . '"><span class="badge-dot" aria-hidden="true"></span>' . e($status) . '</span>';
}

/**
 * Kept for compatibility with older views. Records are labelled by their own status badges,
 * so this no longer prints anything.
 */
function sample_tag(string $text = ''): string
{
    return '';
}

/* ---------------- Session, CSRF and access ---------------- */

/** Start a hardened PHP session only when a feature needs one (OAuth state, CSRF). */
function nv_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE || PHP_SAPI === 'cli') {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_name('nv_sid');
    session_set_cookie_params(['lifetime' => 0, 'path' => (base_path() ?: '/'), 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    @session_start();
}

function csrf_token(): string
{
    nv_session();
    if (empty($_SESSION['nv_csrf'])) {
        $_SESSION['nv_csrf'] = bin2hex(random_bytes(32));
    }
    return (string) $_SESSION['nv_csrf'];
}

function csrf_valid(?string $token): bool
{
    nv_session();
    return is_string($token) && !empty($_SESSION['nv_csrf']) && hash_equals((string) $_SESSION['nv_csrf'], $token);
}

function access_mode(): string
{
    return cfg('access.mode', 'walkthrough') === 'live' ? 'live' : 'walkthrough';
}

/* ---------------- SEO ---------------- */

/** Social sharing image for the current page: explicit page image, route image or the site default. */
function og_image(): string
{
    $img = $GLOBALS['NV_PAGE']['image'] ?? ($GLOBALS['NV_PAGE']['route']['image'] ?? '');
    if (!$img) {
        $img = seo_image_for_path(current_path());
    }
    $file = NESVRA_ROOT . '/' . cfg('url.asset_path', 'assets') . '/' . ltrim($img, '/');
    if (!is_file($file)) {
        $img = cfg('seo.default_image', 'img/og/og-default.png');
    }
    return site_origin() . base_path() . '/' . cfg('url.asset_path', 'assets') . '/' . ltrim($img, '/');
}

/** Map a public path to its section sharing image (assets/img/og/og-*.png). */
function seo_image_for_path(string $path): string
{
    static $map = [
        '/esim' => 'esim', '/airtime' => 'airtime', '/mobile-data' => 'data', '/gift-cards' => 'giftcards', '/gaming' => 'gaming',
        '/digital-products' => 'digital', '/travel' => 'travel', '/flights' => 'travel', '/hotels' => 'travel', '/bills' => 'bills',
        '/business/agents' => 'agents', '/business/merchants' => 'merchants', '/business/corporate' => 'corporate', '/business/bulk-purchasing' => 'corporate',
        '/business/rewards' => 'corporate', '/business/white-label' => 'partners', '/business/partners' => 'partners', '/business/affiliate' => 'partners',
        '/business' => 'business', '/developers' => 'developers', '/marketplace' => 'marketplace', '/deals' => 'marketplace', '/security' => 'security',
        '/help' => 'help', '/faqs' => 'help', '/support' => 'help', '/knowledge' => 'knowledge', '/guides' => 'knowledge', '/blog' => 'knowledge',
        '/newsroom' => 'newsroom', '/countries' => 'coverage', '/about' => 'default', '/how-it-works' => 'default',
    ];
    $best = '';
    foreach ($map as $prefix => $name) {
        if (($path === $prefix || strpos($path, $prefix . '/') === 0) && strlen($prefix) > strlen($best)) {
            $best = $prefix;
        }
    }
    return 'img/og/og-' . ($best ? $map[$best] : ($path === '/' ? 'home' : 'default')) . '.png';
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function excerpt(string $text, int $len = 140): string
{
    $text = trim(strip_tags($text));
    return mb_strlen($text) > $len ? rtrim(mb_substr($text, 0, $len)) . '...' : $text;
}

function page_meta(array $meta): void
{
    $GLOBALS['NV_PAGE'] = array_merge($GLOBALS['NV_PAGE'] ?? [], $meta);
}

function not_found(string $message = ''): void
{
    http_response_code(404);
    $GLOBALS['NV_PAGE'] = ['title' => 'Page not found', 'description' => 'The page you were looking for could not be found.', 'robots' => 'noindex', 'env' => 'public'];
    render_page('public/error-404', ['message' => $message], 'public');
    exit;
}

/** Rewrite root-relative links inside trusted content so they work in subdirectory installs and query-URL mode. */
function rich(string $html): string
{
    return preg_replace_callback('#href="(/[^"]*)"#', fn($m) => 'href="' . e(url($m[1])) . '"', $html);
}

function page_blocks(string $group, string $key): array
{
    return db()->pages()[$group][$key] ?? [];
}

/** True when the given workspace has a page with this slug. */
function ws_has(array $ws, string $slug): bool
{
    foreach ($ws['groups'] as $items) {
        foreach ($items as $it) {
            if ($it[0] === $slug) return true;
        }
    }
    return false;
}

/**
 * Hidden route field for GET forms. Browsers drop the query string of a GET form action,
 * so in query-URL mode (pretty_urls = false) the route has to travel as a form field.
 */
function route_field(string $path): string
{
    if (cfg('url.pretty_urls', true)) {
        return '';
    }
    return '<input type="hidden" name="route" value="' . e('/' . ltrim($path, '/')) . '">';
}
