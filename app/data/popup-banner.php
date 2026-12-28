<?php

declare(strict_types=1);
/**
 * Standalone Site Greeting / Advert Square Popups Data Layer (app/data/popup-banner.php)
 * Completely separate from promo codes / checkout offers (app/data/promotions.php).
 *
 * Persists multiple popups to app/data/site-popups.json so Admin edits, image uploads,
 * and active/inactive toggles take effect immediately on the landing page.
 */

if (!function_exists('nv_data_site_popups_path')) {
    function nv_data_site_popups_path(): string
    {
        return __DIR__ . '/site-popups.json';
    }
}

if (!function_exists('nv_data_site_popups_default')) {
    /**
     * @return list<array<string, mixed>>
     */
    function nv_data_site_popups_default(): array
    {
        $bannersDir = dirname(__DIR__) . '/assets/images/banners';
        $imageRel   = 'assets/images/banners/site-popup-default.svg';
        foreach (['site-popup.png', 'site-popup.webp', 'site-popup.jpg', 'site-popup.jpeg'] as $candidate) {
            if (is_file($bannersDir . '/' . $candidate)) {
                $imageRel = 'assets/images/banners/' . $candidate;
                break;
            }
        }

        return [
            [
                'id'         => 'SPOP-NEWYEAR-2027',
                'enabled'    => true,
                'label'      => 'New Year greeting popup',
                'image_url'  => $imageRel,
                'image_alt'  => 'Happy New Year from NESVRA: shop gifts and digital top-ups with us',
                'cta_label'  => 'Shop with us',
                'cta_href'   => 'gift-cards.php',
                'cta_bg'     => '#FF8A00',
                'cta_color'  => '#FFFFFF',
                'delay_ms'   => 900,
                'frequency'  => 'once_per_session',
                'starts'     => '2026-12-20',
                'ends'       => '2027-01-10',
                'sort_order' => 1,
                'updated_at' => '2026-12-28T00:00:00Z',
            ],
        ];
    }
}

if (!function_exists('nv_data_site_popup_normalize')) {
    /**
     * Normalizes a single popup record and rejects unsafe image/color values.
     *
     * @param array<string, mixed> $raw
     * @return array<string, mixed>
     */
    function nv_data_site_popup_normalize(array $raw, int $idx = 0): array
    {
        $rawId = strtoupper(trim((string) ($raw['id'] ?? '')));
        $id = preg_replace('/[^A-Z0-9_-]/', '', $rawId) ?: ('SPOP-ITEM-' . ($idx + 1));

        $img = trim((string) ($raw['image_url'] ?? ''));
        $imgLower = strtolower($img);
        if (
            $img === ''
            || str_contains($img, '..')
            || str_starts_with($imgLower, 'javascript:')
            || str_starts_with($imgLower, 'data:')
        ) {
            $img = 'assets/images/banners/site-popup-default.svg';
        }
        $img = ltrim($img, '/');

        $href = trim((string) ($raw['cta_href'] ?? ''));
        if (str_starts_with(strtolower($href), 'javascript:')) {
            $href = '';
        }

        $normHex = static function ($v, string $fb): string {
            $s = strtoupper(trim((string) $v));
            return preg_match('/^#[0-9A-F]{6}$/', $s) ? $s : $fb;
        };

        $freq = (string) ($raw['frequency'] ?? 'once_per_session');
        if (!in_array($freq, ['once_per_session', 'once_per_day', 'always'], true)) {
            $freq = 'once_per_session';
        }

        $delay = (int) ($raw['delay_ms'] ?? 900);
        $delay = max(0, min(15000, $delay));

        $starts = trim((string) ($raw['starts'] ?? ''));
        if ($starts !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $starts)) {
            $starts = '';
        }
        $ends = trim((string) ($raw['ends'] ?? ''));
        if ($ends !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $ends)) {
            $ends = '';
        }

        $sortOrder = isset($raw['sort_order']) ? max(0, (int) $raw['sort_order']) : ($idx + 1);
        $label = trim((string) ($raw['label'] ?? ''));
        if ($label === '') {
            $label = 'Site popup ' . ($idx + 1);
        }

        return [
            'id'         => $id,
            'enabled'    => !empty($raw['enabled']),
            'label'      => $label,
            'image_url'  => $img,
            'image_alt'  => trim((string) ($raw['image_alt'] ?? $label)),
            'cta_label'  => trim((string) ($raw['cta_label'] ?? '')),
            'cta_href'   => $href,
            'cta_bg'     => $normHex($raw['cta_bg'] ?? '', '#FF8A00'),
            'cta_color'  => $normHex($raw['cta_color'] ?? '', '#FFFFFF'),
            'delay_ms'   => $delay,
            'frequency'  => $freq,
            'starts'     => $starts,
            'ends'       => $ends,
            'sort_order' => $sortOrder,
            'updated_at' => trim((string) ($raw['updated_at'] ?? '2026-12-28T00:00:00Z')),
        ];
    }
}

if (!function_exists('nv_data_site_popups')) {
    /**
     * Reads all configured site popups from site-popups.json (falling back to default).
     *
     * @return list<array<string, mixed>>
     */
    function nv_data_site_popups(): array
    {
        $path = nv_data_site_popups_path();
        $rawList = null;

        if (is_file($path)) {
            $json = @file_get_contents($path);
            if (is_string($json) && trim($json) !== '') {
                $decoded = json_decode($json, true);
                if (is_array($decoded)) {
                    $rawList = $decoded;
                }
            }
        }

        if ($rawList === null) {
            $rawList = nv_data_site_popups_default();
        }

        $out = [];
        foreach (array_values($rawList) as $i => $row) {
            if (is_array($row)) {
                $out[] = nv_data_site_popup_normalize($row, $i);
            }
        }

        usort($out, static function (array $a, array $b): int {
            $cmp = ((int) $a['sort_order']) <=> ((int) $b['sort_order']);
            return $cmp !== 0 ? $cmp : strcmp((string) $a['id'], (string) $b['id']);
        });

        return $out;
    }
}

if (!function_exists('nv_data_site_popups_active')) {
    /**
     * Returns only enabled popups whose optional start/end window covers $today.
     *
     * @return list<array<string, mixed>>
     */
    function nv_data_site_popups_active(?string $today = null): array
    {
        $day = $today ?? gmdate('Y-m-d');
        $active = [];
        foreach (nv_data_site_popups() as $item) {
            if (empty($item['enabled'])) {
                continue;
            }
            $starts = (string) ($item['starts'] ?? '');
            $ends   = (string) ($item['ends'] ?? '');
            if ($starts !== '' && strcmp($day, $starts) < 0) {
                continue;
            }
            if ($ends !== '' && strcmp($day, $ends) > 0) {
                continue;
            }
            $active[] = $item;
        }
        return $active;
    }
}

if (!function_exists('nv_data_site_popups_save')) {
    /**
     * Persists all site popups atomically to app/data/site-popups.json.
     *
     * @param list<array<string, mixed>> $items
     */
    function nv_data_site_popups_save(array $items): bool
    {
        $normalized = [];
        foreach (array_values($items) as $i => $row) {
            if (is_array($row)) {
                $normalized[] = nv_data_site_popup_normalize($row, $i);
            }
        }
        usort($normalized, static function (array $a, array $b): int {
            $cmp = ((int) $a['sort_order']) <=> ((int) $b['sort_order']);
            return $cmp !== 0 ? $cmp : strcmp((string) $a['id'], (string) $b['id']);
        });

        $json = json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        if (!is_string($json)) {
            return false;
        }

        $path = nv_data_site_popups_path();
        $dir = dirname($path);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        return @file_put_contents($path, $json . "\n", LOCK_EX) !== false;
    }
}

if (!function_exists('nv_data_site_popup')) {
    /**
     * Backwards-compatible single-popup getter (returns first active, else first item, else default).
     *
     * @return array<string, mixed>
     */
    function nv_data_site_popup(): array
    {
        $active = nv_data_site_popups_active();
        if (!empty($active)) {
            return $active[0];
        }
        $all = nv_data_site_popups();
        if (!empty($all)) {
            return $all[0];
        }
        $def = nv_data_site_popups_default();
        return $def[0];
    }
}
