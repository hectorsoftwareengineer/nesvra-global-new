<?php
/**
 * Social sign-in (OAuth 2.0 authorisation code flow with PKCE, plus OpenID Connect nonce where supported).
 *
 * Routes (handled before the page router in core/bootstrap.php):
 *   GET /auth/oauth/{provider}            start: creates state, nonce and PKCE verifier in the PHP session and redirects
 *   GET /auth/oauth/{provider}/callback   finish: validates state, exchanges the code on the server, reads the profile
 *                                         and hands it to the backend (auth.oauth.complete) to sign in, register or link
 *
 * Client IDs and secrets come from environment variables named in core/config.php (oauth.providers.*).
 * Nothing secret is ever sent to the browser. A provider is offered only when its credentials are present
 * and the http adapter is configured, because creating or linking the account needs the backend.
 */

function oauth_providers(): array
{
    return (array) cfg('oauth.providers', []);
}

function oauth_env(string $name): string
{
    $v = getenv($name);
    if ($v === false || $v === '') {
        $v = $_SERVER[$name] ?? ($_ENV[$name] ?? '');
    }
    return trim((string) $v);
}

/** True when the provider can complete a sign-in on this deployment. */
function oauth_ready(string $provider): bool
{
    $p = oauth_providers()[$provider] ?? null;
    if (!$p) {
        return false;
    }
    return oauth_env($p['client_id_env']) !== '' && oauth_env($p['client_secret_env']) !== ''
        && cfg('api.adapter') === 'http' && trim((string) cfg('api.base_url', '')) !== '' && function_exists('curl_init');
}

function oauth_b64url(string $bin): string
{
    return rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
}

function oauth_redirect_uri(string $provider): string
{
    return site_origin() . url('/auth/oauth/' . $provider . '/callback');
}

function oauth_fail(string $provider, string $reason): void
{
    header('Location: ' . url('/login', ['oauth' => $reason, 'provider' => $provider]), true, 302);
    exit;
}

/** Only allow returning to a local path after sign-in. */
function oauth_safe_next(?string $next): string
{
    $next = (string) $next;
    return ($next !== '' && $next[0] === '/' && (strlen($next) < 2 || $next[1] !== '/') && !preg_match('#[\r\n\\\\]#', $next)) ? $next : '/workspaces';
}

function oauth_start(string $provider): void
{
    $p = oauth_providers()[$provider] ?? null;
    if (!$p) {
        not_found();
    }
    if (!oauth_ready($provider)) {
        oauth_fail($provider, 'unavailable');
    }
    nv_session();
    $state = oauth_b64url(random_bytes(32));
    $nonce = oauth_b64url(random_bytes(32));
    $verifier = oauth_b64url(random_bytes(48));
    $mode = ($_GET['mode'] ?? '') === 'link' ? 'link' : (($_GET['mode'] ?? '') === 'register' ? 'register' : 'login');
    $_SESSION['nv_oauth'][$state] = ['provider' => $provider, 'nonce' => $nonce, 'verifier' => $verifier, 'mode' => $mode, 'next' => oauth_safe_next($_GET['next'] ?? null), 'at' => time()];
    // Keep at most five pending flows per session.
    $_SESSION['nv_oauth'] = array_slice($_SESSION['nv_oauth'], -5, null, true);
    $q = ['response_type' => 'code', 'client_id' => oauth_env($p['client_id_env']), 'redirect_uri' => oauth_redirect_uri($provider), 'scope' => $p['scope'], 'state' => $state];
    if (!empty($p['oidc'])) {
        $q['nonce'] = $nonce;
        $q['prompt'] = 'select_account';
    }
    if (!empty($p['pkce'])) {
        $q['code_challenge'] = oauth_b64url(hash('sha256', $verifier, true));
        $q['code_challenge_method'] = 'S256';
    }
    header('Cache-Control: no-store');
    header('Location: ' . $p['authorize_url'] . '?' . http_build_query($q), true, 302);
    exit;
}

function oauth_http(string $method, string $url, array $form = [], array $headers = []): array
{
    $ch = curl_init();
    curl_setopt_array($ch, [CURLOPT_URL => $url, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 15, CURLOPT_HTTPHEADER => array_merge(['Accept: application/json'], $headers)]);
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form));
    }
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$status, is_string($body) ? (json_decode($body, true) ?: []) : []];
}

function oauth_callback(string $provider): void
{
    $p = oauth_providers()[$provider] ?? null;
    if (!$p) {
        not_found();
    }
    nv_session();
    header('Cache-Control: no-store');
    if (isset($_GET['error'])) {
        oauth_fail($provider, $_GET['error'] === 'access_denied' ? 'cancelled' : 'failed');
    }
    $state = (string) ($_GET['state'] ?? '');
    $flow = $_SESSION['nv_oauth'][$state] ?? null;
    unset($_SESSION['nv_oauth'][$state]);
    if (!$flow || $flow['provider'] !== $provider || time() - $flow['at'] > 600) {
        oauth_fail($provider, 'expired');
    }
    if (!oauth_ready($provider) || empty($_GET['code'])) {
        oauth_fail($provider, 'unavailable');
    }
    $form = ['grant_type' => 'authorization_code', 'code' => (string) $_GET['code'], 'redirect_uri' => oauth_redirect_uri($provider),
        'client_id' => oauth_env($p['client_id_env']), 'client_secret' => oauth_env($p['client_secret_env'])];
    if (!empty($p['pkce'])) {
        $form['code_verifier'] = $flow['verifier'];
    }
    [$st, $tok] = oauth_http('POST', $p['token_url'], $form, ['Content-Type: application/x-www-form-urlencoded']);
    if ($st !== 200 || empty($tok['access_token'])) {
        oauth_fail($provider, 'failed');
    }
    // OpenID Connect: check the nonce inside the ID token. The signature is verified again by the backend.
    if (!empty($p['oidc'])) {
        $parts = explode('.', (string) ($tok['id_token'] ?? ''));
        $claims = count($parts) === 3 ? json_decode((string) base64_decode(strtr($parts[1], '-_', '+/')), true) : null;
        if (!is_array($claims) || !hash_equals($flow['nonce'], (string) ($claims['nonce'] ?? '')) || ($claims['aud'] ?? '') !== oauth_env($p['client_id_env'])) {
            oauth_fail($provider, 'failed');
        }
    }
    [$st2, $profile] = oauth_http('GET', $p['userinfo_url'], [], ['Authorization: Bearer ' . $tok['access_token']]);
    if ($st2 !== 200 || empty($profile)) {
        oauth_fail($provider, 'failed');
    }
    // The backend signs the person in, creates the account or reports a conflict with an existing account.
    $res = nesvra_adapter()->call('auth.oauth.complete', ['provider' => $provider, 'mode' => $flow['mode'], 'id_token' => $tok['id_token'] ?? '',
        'subject' => (string) ($profile['sub'] ?? ($profile['id'] ?? '')), 'email' => (string) ($profile['email'] ?? ''), 'email_verified' => (bool) ($profile['email_verified'] ?? false), 'name' => (string) ($profile['name'] ?? '')]);
    if (!$res['ok']) {
        $code = $res['error']['code'] ?? 'failed';
        if ($code === 'account_exists') {
            header('Location: ' . url('/auth/link', ['provider' => $provider, 'email' => (string) ($profile['email'] ?? '')]), true, 302);
            exit;
        }
        oauth_fail($provider, $code === 'service_unavailable' ? 'unavailable' : 'failed');
    }
    $next = !empty($res['data']['needs_profile']) ? '/register/account-type' : $flow['next'];
    header('Location: ' . url($next), true, 302);
    exit;
}

/** Messages shown on the sign-in page after an unsuccessful social sign-in. */
function oauth_message(string $reason, string $provider): string
{
    $label = oauth_providers()[$provider]['label'] ?? 'that provider';
    return match ($reason) {
        'cancelled' => 'You cancelled signing in with ' . $label . '. Nothing was changed.',
        'expired' => 'That sign-in attempt expired or was already used. Please try again.',
        'unavailable' => 'Signing in with ' . $label . ' isn\'t available right now. Please use your email and password.',
        default => 'We couldn\'t sign you in with ' . $label . '. Nothing was changed. Please try again or use your email and password.',
    };
}

function oauth_buttons(string $mode = 'login', string $next = ''): string
{
    // Live access shows only providers that are fully configured. Walkthrough access shows all of them so the
    // flow can be reviewed; selecting one returns a clear "not available" message and never signs anyone in.
    $h = '';
    foreach (oauth_providers() as $key => $p) {
        if (access_mode() === 'live' && !oauth_ready($key)) {
            continue;
        }
        $q = array_filter(['mode' => $mode === 'login' ? '' : $mode, 'next' => $next]);
        $h .= '<a class="btn btn-oauth btn-oauth-' . e($key) . '" href="' . e(url('/auth/oauth/' . $key, $q)) . '" rel="nofollow">' . icon($p['icon']) . e(($mode === 'register' ? 'Sign up with ' : ($mode === 'link' ? 'Link ' : 'Continue with ')) . $p['label']) . '</a>';
    }
    return $h === '' ? '' : '<div class="oauth-buttons">' . $h . '</div>';
}
