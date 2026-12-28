<?php

declare(strict_types=1);
/**
 * Local Persistence API for Admin Site Popups (app/admin/api/site-popups.php)
 * Saves uploaded 1:1 square artwork to app/assets/images/banners/ and writes popup records
 * to app/data/site-popups.json so changes appear immediately on the landing page.
 */
header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

require_once dirname(__DIR__, 2) . '/data/popup-banner.php';

$rawBody = file_get_contents('php://input');
$body = is_string($rawBody) && trim($rawBody) !== '' ? json_decode($rawBody, true) : null;
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload.']);
    exit;
}

$action = strtolower(trim((string) ($body['action'] ?? '')));
$items  = nv_data_site_popups();

if ($action === 'save') {
    $label = trim((string) ($body['label'] ?? ''));
    if ($label === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Campaign name is required.']);
        exit;
    }

    $origId = strtoupper(trim((string) ($body['orig_id'] ?? '')));
    $rawId  = strtoupper(trim((string) ($body['id'] ?? '')));
    $cleanId = preg_replace('/[^A-Z0-9_-]/', '', $rawId) ?: '';
    if ($cleanId === '') {
        $slug = strtoupper(preg_replace('/[^A-Za-z0-9]+/', '-', $label) ?: 'CAMPAIGN');
        $slug = trim($slug, '-');
        $cleanId = 'SPOP-' . substr($slug, 0, 14) . '-' . gmdate('His');
    }

    $existingIdx = -1;
    $existingItem = null;
    if ($origId !== '') {
        foreach ($items as $idx => $it) {
            if (strtoupper((string) ($it['id'] ?? '')) === $origId) {
                $existingIdx = $idx;
                $existingItem = $it;
                break;
            }
        }
    }

    // Prevent duplicate IDs when creating new or renaming to an existing ID
    foreach ($items as $idx => $it) {
        if ($idx !== $existingIdx && strtoupper((string) ($it['id'] ?? '')) === $cleanId) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Popup ID "' . $cleanId . '" is already in use.']);
            exit;
        }
    }

    $imageUrl = $existingItem ? (string) ($existingItem['image_url'] ?? '') : 'assets/images/banners/site-popup-default.svg';
    if (!empty($body['reset_image'])) {
        $imageUrl = 'assets/images/banners/site-popup-default.svg';
    } elseif (isset($body['image_url']) && trim((string) $body['image_url']) !== '') {
        $candidate = ltrim(trim((string) $body['image_url']), '/');
        if (!str_contains($candidate, '..') && !str_starts_with(strtolower($candidate), 'javascript:') && !str_starts_with(strtolower($candidate), 'data:')) {
            $imageUrl = $candidate;
        }
    }

    $dataUrl = isset($body['image_data_url']) ? trim((string) $body['image_data_url']) : '';
    if ($dataUrl !== '') {
        if (!preg_match('/^data:(image\/(?:png|jpeg|webp|svg\+xml));base64,(.+)$/si', $dataUrl, $m)) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Unsupported image format. Use PNG, JPG, WebP, or SVG.']);
            exit;
        }
        $mime = strtolower($m[1]);
        $extMap = [
            'image/png'     => 'png',
            'image/jpeg'    => 'jpg',
            'image/webp'    => 'webp',
            'image/svg+xml' => 'svg',
        ];
        $ext = $extMap[$mime] ?? 'png';
        $decodedImg = base64_decode($m[2], true);
        if ($decodedImg === false || $decodedImg === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Failed to decode uploaded image data.']);
            exit;
        }
        if (strlen($decodedImg) > 2 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Uploaded image exceeds the 2 MB limit.']);
            exit;
        }

        $bannersDir = dirname(__DIR__, 2) . '/assets/images/banners';
        if (!is_dir($bannersDir) && !@mkdir($bannersDir, 0775, true)) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Could not create banners upload directory.']);
            exit;
        }

        $safeFileId = strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '-', $cleanId) ?: 'popup');
        $fileName   = 'popup-' . substr($safeFileId, 0, 32) . '-' . time() . '.' . $ext;
        $destPath   = $bannersDir . '/' . $fileName;
        if (@file_put_contents($destPath, $decodedImg, LOCK_EX) === false) {
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Failed to write uploaded image to disk.']);
            exit;
        }
        $imageUrl = 'assets/images/banners/' . $fileName;
    }

    $maxSort = 0;
    foreach ($items as $it) {
        $maxSort = max($maxSort, (int) ($it['sort_order'] ?? 0));
    }

    $record = nv_data_site_popup_normalize([
        'id'         => $cleanId,
        'enabled'    => !empty($body['enabled']),
        'label'      => $label,
        'image_url'  => $imageUrl,
        'image_alt'  => (string) ($body['image_alt'] ?? $label),
        'cta_label'  => (string) ($body['cta_label'] ?? ''),
        'cta_href'   => (string) ($body['cta_href'] ?? ''),
        'cta_bg'     => (string) ($body['cta_bg'] ?? '#FF8A00'),
        'cta_color'  => (string) ($body['cta_color'] ?? '#FFFFFF'),
        'delay_ms'   => (int) ($body['delay_ms'] ?? 900),
        'frequency'  => (string) ($body['frequency'] ?? 'once_per_session'),
        'starts'     => (string) ($body['starts'] ?? ''),
        'ends'       => (string) ($body['ends'] ?? ''),
        'sort_order' => isset($body['sort_order']) ? max(1, (int) $body['sort_order']) : ($existingItem ? (int) ($existingItem['sort_order'] ?? 1) : ($maxSort + 1)),
        'updated_at' => gmdate('c'),
    ], $existingIdx >= 0 ? $existingIdx : count($items));

    if ($existingIdx >= 0) {
        $items[$existingIdx] = $record;
    } else {
        $items[] = $record;
    }

    if (!nv_data_site_popups_save($items)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save app/data/site-popups.json.']);
        exit;
    }

    echo json_encode(['ok' => true, 'item' => $record, 'items' => nv_data_site_popups()]);
    exit;
}

if ($action === 'toggle') {
    $id = strtoupper(trim((string) ($body['id'] ?? '')));
    if ($id === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Popup ID is required.']);
        exit;
    }
    $foundIdx = -1;
    foreach ($items as $idx => $it) {
        if (strtoupper((string) ($it['id'] ?? '')) === $id) {
            $foundIdx = $idx;
            break;
        }
    }
    if ($foundIdx < 0) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Popup not found.']);
        exit;
    }
    $items[$foundIdx]['enabled'] = !empty($body['enabled']);
    $items[$foundIdx]['updated_at'] = gmdate('c');

    if (!nv_data_site_popups_save($items)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to update site-popups.json.']);
        exit;
    }
    echo json_encode(['ok' => true, 'item' => $items[$foundIdx], 'items' => nv_data_site_popups()]);
    exit;
}

if ($action === 'delete') {
    $id = strtoupper(trim((string) ($body['id'] ?? '')));
    if ($id === '') {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Popup ID is required.']);
        exit;
    }
    $next = [];
    $removed = false;
    foreach ($items as $it) {
        if (strtoupper((string) ($it['id'] ?? '')) === $id) {
            $removed = true;
            continue;
        }
        $next[] = $it;
    }
    if (!$removed) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Popup not found.']);
        exit;
    }
    if (!nv_data_site_popups_save($next)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to write site-popups.json.']);
        exit;
    }
    echo json_encode(['ok' => true, 'items' => nv_data_site_popups()]);
    exit;
}

if ($action === 'reorder') {
    $order = isset($body['order']) && is_array($body['order']) ? $body['order'] : [];
    if (empty($order)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Order array is required.']);
        exit;
    }
    $rank = [];
    foreach (array_values($order) as $pos => $oid) {
        $rank[strtoupper(trim((string) $oid))] = $pos + 1;
    }
    $fallbackRank = count($rank) + 1;
    foreach ($items as &$it) {
        $k = strtoupper((string) ($it['id'] ?? ''));
        $it['sort_order'] = $rank[$k] ?? $fallbackRank++;
        $it['updated_at'] = gmdate('c');
    }
    unset($it);

    if (!nv_data_site_popups_save($items)) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'Failed to save reorder to site-popups.json.']);
        exit;
    }
    echo json_encode(['ok' => true, 'items' => nv_data_site_popups()]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Unknown action. Use save, toggle, delete, or reorder.']);
