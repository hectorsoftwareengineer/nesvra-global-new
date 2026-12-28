<?php

declare(strict_types=1);
/**
 * Local Persistence API for Admin PWA & Download Our App Section
 * (app/admin/api/pwa-config.php)
 * Writes validated settings to app/data/pwa-config.json so landing page
 * updates take effect immediately.
 */
header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

require_once dirname(__DIR__, 2) . '/data/pwa-config.php';

$rawBody = file_get_contents('php://input');
$body = is_string($rawBody) && trim($rawBody) !== '' ? json_decode($rawBody, true) : null;
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload.']);
    exit;
}

foreach (['ios_url' => 'iOS App Store URL', 'android_url' => 'Google Play Store URL'] as $field => $label) {
    if (!array_key_exists($field, $body)) {
        continue;
    }
    $val = trim((string) $body[$field]);
    if ($val !== '' && !preg_match('/^https:\/\/[^\s]+$/i', $val)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => $label . ' must be empty or start with https://']);
        exit;
    }
}

$allowedKeys = [
    'pwa_enabled',
    'download_section_enabled',
    'download_eyebrow',
    'download_title',
    'download_subtitle',
    'ios_url',
    'android_url',
];

$next = nv_data_pwa_config();
foreach ($allowedKeys as $key) {
    if (array_key_exists($key, $body)) {
        $next[$key] = $body[$key];
    }
}

if (!nv_data_pwa_config_save($next)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to save app/data/pwa-config.json.']);
    exit;
}

echo json_encode([
    'ok'     => true,
    'config' => nv_data_pwa_config(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
