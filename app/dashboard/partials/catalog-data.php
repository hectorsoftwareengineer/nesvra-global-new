<?php

declare(strict_types=1);
/**
 * Shared Real-Brand Product Catalog Adapter (app/dashboard/partials/catalog-data.php)
 * Delegates directly to app/data/platform-api.php so Customer, Merchant, Agent,
 * Corporate, and Landing all consume one single source of truth.
 */
require_once dirname(__DIR__, 2) . '/data/platform-api.php';

if (!function_exists('nv_get_catalog_products')) {
    /**
     * Returns all core digital products hydrated with canonical brand colors & SVGs.
     */
    function nv_get_catalog_products(): array
    {
        return nv_platform_gift_cards('../');
    }
}
