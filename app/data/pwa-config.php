<?php

declare(strict_types=1);
/**
 * PWA & Download Our App Section Configuration Data Layer
 * (app/data/pwa-config.php)
 *
 * Persists settings to app/data/pwa-config.json so Admin edits take effect
 * immediately on the public landing page and PWA runtime.
 */

if (!function_exists('nv_data_pwa_config_path')) {
    function nv_data_pwa_config_path(): string
    {
        return __DIR__ . '/pwa-config.json';
    }
}

if (!function_exists('nv_data_pwa_config_default')) {
    /**
     * @return array<string, mixed>
     */
    function nv_data_pwa_config_default(): array
    {
        return [
            'pwa_enabled'              => true,
            'download_section_enabled' => true,
            'download_eyebrow'         => 'Mobile App',
            'download_title'           => 'Download the NESVRA app',
            'download_subtitle'        => 'Send airtime, buy travel eSIMs, grab gift cards, and pay bills in seconds from your phone.',
            'ios_url'                  => 'https://apps.apple.com/app/nesvra',
            'android_url'              => 'https://play.google.com/store/apps/details?id=com.nesvra.global',
            'updated_at'               => '2026-12-28T00:00:00Z',
        ];
    }
}

if (!function_exists('nv_data_pwa_config_normalize')) {
    /**
     * Normalizes booleans, copy fields, and HTTPS store URLs.
     *
     * @param array<string, mixed> $raw
     * @return array<string, mixed>
     */
    function nv_data_pwa_config_normalize(array $raw): array
    {
        $defaults = nv_data_pwa_config_default();

        $cleanText = static function (string $key, int $maxLen) use ($raw, $defaults): string {
            if (!array_key_exists($key, $raw)) {
                return (string) $defaults[$key];
            }
            $val = trim(strip_tags((string) $raw[$key]));
            if ($val === '') {
                return (string) $defaults[$key];
            }
            if (function_exists('mb_substr')) {
                return mb_substr($val, 0, $maxLen, 'UTF-8');
            }
            return substr($val, 0, $maxLen);
        };

        $cleanHttpsUrl = static function (string $key) use ($raw, $defaults): string {
            if (!array_key_exists($key, $raw)) {
                return (string) $defaults[$key];
            }
            $val = trim((string) $raw[$key]);
            if ($val === '') {
                return '';
            }
            if (!preg_match('/^https:\/\/[^\s]+$/i', $val)) {
                return '';
            }
            return substr($val, 0, 500);
        };

        $updatedAt = array_key_exists('updated_at', $raw) ? trim((string) $raw['updated_at']) : (string) $defaults['updated_at'];
        if ($updatedAt === '') {
            $updatedAt = (string) $defaults['updated_at'];
        }

        return [
            'pwa_enabled'              => array_key_exists('pwa_enabled', $raw) ? (bool) $raw['pwa_enabled'] : (bool) $defaults['pwa_enabled'],
            'download_section_enabled' => array_key_exists('download_section_enabled', $raw) ? (bool) $raw['download_section_enabled'] : (bool) $defaults['download_section_enabled'],
            'download_eyebrow'         => $cleanText('download_eyebrow', 60),
            'download_title'           => $cleanText('download_title', 120),
            'download_subtitle'        => $cleanText('download_subtitle', 260),
            'ios_url'                  => $cleanHttpsUrl('ios_url'),
            'android_url'              => $cleanHttpsUrl('android_url'),
            'updated_at'               => $updatedAt,
        ];
    }
}

if (!function_exists('nv_data_pwa_config')) {
    /**
     * Reads app/data/pwa-config.json merged with defaults and returns normalized config.
     *
     * @return array<string, mixed>
     */
    function nv_data_pwa_config(): array
    {
        $defaults = nv_data_pwa_config_default();
        $path = nv_data_pwa_config_path();
        if (!is_file($path)) {
            return nv_data_pwa_config_normalize($defaults);
        }

        $raw = @file_get_contents($path);
        if (!is_string($raw) || trim($raw) === '') {
            return nv_data_pwa_config_normalize($defaults);
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return nv_data_pwa_config_normalize($defaults);
        }

        return nv_data_pwa_config_normalize(array_merge($defaults, $decoded));
    }
}

if (!function_exists('nv_data_pwa_config_save')) {
    /**
     * Normalizes, stamps updated_at, and persists JSON atomically with LOCK_EX.
     *
     * @param array<string, mixed> $cfg
     */
    function nv_data_pwa_config_save(array $cfg): bool
    {
        $normalized = nv_data_pwa_config_normalize($cfg);
        $normalized['updated_at'] = gmdate('c');

        $json = json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!is_string($json)) {
            return false;
        }
        $json .= "\n";

        $path = nv_data_pwa_config_path();
        $tmpPath = $path . '.tmp.' . getmypid() . '.' . mt_rand(1000, 9999);

        if (@file_put_contents($tmpPath, $json, LOCK_EX) === false) {
            return false;
        }

        if (@rename($tmpPath, $path)) {
            return true;
        }

        // Windows fallback when destination handle prevents direct rename replacement
        @unlink($tmpPath);
        return @file_put_contents($path, $json, LOCK_EX) !== false;
    }
}
