<?php

declare(strict_types=1);
/**
 * Admin Security (app/admin/pages/security.php)
 * Delegates to the shared security module hydrated via nv_adm_get_*().
 */
$adSecProfile = nv_adm_get_profile();
$adSec        = nv_adm_get_security();

$nvSecCfg = [
    'email'          => (string) ($adSecProfile['email'] ?? 'grace.mwangi@nesvra.example'),
    'phone'          => (string) ($adSecProfile['phone'] ?? '+254 700 555 010'),
    'totp_key'       => $adSec['totp_key'],
    'twofa_method'   => $adSec['twofa_method'],
    'alerts_enabled' => $adSec['alerts_enabled'],
    'pin_desc'       => $adSec['pin_desc'],
    'devices'        => $adSec['devices'],
    'sessions'       => $adSec['sessions'],
    'api'            => $adSec['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
