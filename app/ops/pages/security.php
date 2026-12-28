<?php

declare(strict_types=1);
/**
 * Ops Security (app/ops/pages/security.php)
 * Delegates to the shared security module hydrated from ops-data.php.
 */
$opSecProfile = nv_ops_get_profile();

$nvSecCfg = [
    'email'          => (string) ($opSecProfile['email'] ?? 'omar.haddad@nesvra.example'),
    'phone'          => (string) ($opSecProfile['phone'] ?? '+971 50 555 0142'),
    'totp_key'       => $nvOpsSecurity['totp_key'],
    'twofa_method'   => $nvOpsSecurity['twofa_method'],
    'alerts_enabled' => $nvOpsSecurity['alerts_enabled'],
    'pin_desc'       => $nvOpsSecurity['pin_desc'],
    'devices'        => $nvOpsSecurity['devices'],
    'sessions'       => $nvOpsSecurity['sessions'],
    'api'            => $nvOpsSecurity['api'],
];

require dirname(__DIR__, 2) . '/dashboard/partials/security-module.php';
