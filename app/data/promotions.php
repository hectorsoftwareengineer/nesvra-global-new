<?php

declare(strict_types=1);
/**
 * Single Source of Truth: Promotions, Dashboard Promo Banners & Landing Page Square Popup
 * (app/data/promotions.php)
 * Shared by:
 *   - Customer promo carousel (app/dashboard/partials/promo-banner.php)
 *   - Customer shop offers & cart promo validation (app/dashboard/partials/shop-data.php)
 *   - Admin Promotions & Banners pages (app/admin/partials/admin-data.php)
 * Note: The standalone landing-page square greeting/advert popup lives in app/data/popup-banner.php.
 */

if (!function_exists('nv_data_promotions')) {
    /**
     * Canonical promo code registry driving Customer offers AND Admin Promotions.
     *
     * @return list<array<string, mixed>>
     */
    function nv_data_promotions(): array
    {
        return [
            [
                'code'       => 'NESVRA10',
                'badge'      => '10% OFF',
                'type'       => 'pct',
                'type_label' => 'Percent off',
                'val'        => 10,
                'value'      => '10%',
                'min'        => 25,
                'scope'      => 'Gift cards & gaming',
                'used'       => 412,
                'limit'      => 1000,
                'budget_usd' => 5000.00,
                'spent_usd'  => 2060.00,
                'title'      => '10% off gift cards & gaming',
                'desc'       => 'Applies to orders of $25.00 or more across Gift cards and Gaming.',
                'terms'      => 'Valid once per customer on orders of $25.00 USD or above. Cannot be combined with another promo code.',
                'ends'       => 'Dec 31, 2026',
                'expires'    => '2026-12-31',
                'status'     => 'Active',
            ],
            [
                'code'       => 'ESIM5',
                'badge'      => '$5 OFF',
                'type'       => 'fixed',
                'type_label' => 'Fixed USD',
                'val'        => 5,
                'value'      => '$5.00',
                'min'        => 12,
                'scope'      => 'Travel eSIM',
                'used'       => 189,
                'limit'      => 500,
                'budget_usd' => 2500.00,
                'spent_usd'  => 945.00,
                'title'      => 'Save $5 on any Travel eSIM',
                'desc'       => 'Instant $5.00 discount on any regional or global eSIM plan.',
                'terms'      => 'Valid on eSIM plans priced at $12.00 USD or more. Automatically deducted at checkout.',
                'ends'       => 'Jan 15, 2027',
                'expires'    => '2027-01-15',
                'status'     => 'Active',
            ],
            [
                'code'       => 'WELCOME5',
                'badge'      => '$5 OFF',
                'type'       => 'fixed',
                'type_label' => 'Fixed USD',
                'val'        => 5,
                'value'      => '$5.00',
                'min'        => 15,
                'scope'      => 'Digital & software',
                'used'       => 318,
                'limit'      => 600,
                'budget_usd' => 3000.00,
                'spent_usd'  => 1590.00,
                'title'      => 'Member appreciation credit',
                'desc'       => 'Flat $5.00 off software licences or digital gift bundles.',
                'terms'      => 'Minimum cart subtotal of $15.00 USD required. Expires Jan 31, 2027 at 23:59 UTC.',
                'ends'       => 'Jan 31, 2027',
                'expires'    => '2027-01-31',
                'status'     => 'Expiring soon',
            ],
            [
                'code'       => 'GAMING15',
                'badge'      => '15% OFF',
                'type'       => 'pct',
                'type_label' => 'Percent off',
                'val'        => 15,
                'value'      => '15%',
                'min'        => 40,
                'scope'      => 'Gaming',
                'used'       => 246,
                'limit'      => 500,
                'budget_usd' => 4000.00,
                'spent_usd'  => 1845.00,
                'title'      => 'Weekend Gaming Wallet Boost',
                'desc'       => '15% off PlayStation, Steam, and Roblox top-ups over $40.',
                'terms'      => 'Applies to Gaming orders of $40.00 USD or more. Maximum discount $15.00 USD.',
                'ends'       => 'Feb 14, 2027',
                'expires'    => '2027-02-14',
                'status'     => 'Active',
            ],
        ];
    }
}

if (!function_exists('nv_data_banners')) {
    /**
     * Canonical banner registry across Customer dashboard carousel and storefront strips.
     *
     * @return list<array<string, mixed>>
     */
    function nv_data_banners(): array
    {
        return [
            [
                'id'        => 'BNR-101',
                'placement' => 'Customer dashboard',
                'scope'     => 'Customer dashboard',
                'tag'       => 'Gift cards & gaming',
                'title'     => '10% off gift cards & gaming',
                'text'      => '10% off gift cards & gaming - use code NESVRA10 on orders of $25.00+.',
                'sub'       => 'Orders of $25.00+ across Gift cards and Gaming.',
                'off'       => '10% OFF',
                'code'      => 'NESVRA10',
                'cta'       => 'Apply to cart',
                'href'      => './?page=cart',
                'theme'     => 'cream',
                'tone'      => 'orange',
                'art'       => 'gift',
                'active'    => true,
            ],
            [
                'id'        => 'BNR-102',
                'placement' => 'Customer dashboard',
                'scope'     => 'Customer dashboard',
                'tag'       => 'Travel eSIM',
                'title'     => 'Save $5 on any Travel eSIM',
                'text'      => 'Save $5 on any Travel eSIM with code ESIM5.',
                'sub'       => 'Instant $5.00 off regional or global eSIM plans.',
                'off'       => '$5 OFF',
                'code'      => 'ESIM5',
                'cta'       => 'Apply to cart',
                'href'      => './?page=cart',
                'theme'     => 'blue',
                'tone'      => 'blue',
                'art'       => 'sim',
                'active'    => true,
            ],
            [
                'id'        => 'BNR-103',
                'placement' => 'Customer dashboard',
                'scope'     => 'Customer dashboard',
                'tag'       => 'Member credit',
                'title'     => 'Member appreciation credit',
                'text'      => 'Member appreciation credit: $5 off digital bundles with WELCOME5.',
                'sub'       => 'Flat $5.00 off software licences or digital bundles.',
                'off'       => '$5 OFF',
                'code'      => 'WELCOME5',
                'cta'       => 'Apply to cart',
                'href'      => './?page=cart',
                'theme'     => 'mint',
                'tone'      => 'emerald',
                'art'       => 'key',
                'active'    => true,
            ],
            [
                'id'        => 'BNR-104',
                'placement' => 'Customer dashboard',
                'scope'     => 'Customer dashboard',
                'tag'       => 'Gaming',
                'title'     => 'Weekend Gaming Wallet Boost',
                'text'      => 'Weekend Gaming Wallet Boost: 15% off with code GAMING15.',
                'sub'       => '15% off PlayStation, Steam, and Roblox top-ups over $40.',
                'off'       => '15% OFF',
                'code'      => 'GAMING15',
                'cta'       => 'Apply to cart',
                'href'      => './?page=cart',
                'theme'     => 'purple',
                'tone'      => 'amber',
                'art'       => 'pad',
                'active'    => true,
            ],
        ];
    }
}

