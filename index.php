<?php
/**
 * NESVRA Global frontend
 * Front controller. Every page request is routed through this file.
 * Works with clean URLs (via .htaccess) and with ?route=/path query URLs.
 */
declare(strict_types=1);

// Built-in development server: serve existing static files directly.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (is_file($file) && !str_ends_with($file, '.php')) {
        return false;
    }
}

define('NESVRA_ROOT', __DIR__);
define('NESVRA_APP', __DIR__ . '/core');

if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    http_response_code(500);
    echo 'NESVRA requires PHP 8.1 or newer (8.2 or newer recommended). This server runs PHP ' . htmlspecialchars(PHP_VERSION) . '.';
    exit;
}

require NESVRA_APP . '/bootstrap.php';

nesvra_dispatch();
