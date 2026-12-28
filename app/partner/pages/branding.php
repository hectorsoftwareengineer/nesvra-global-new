<?php

declare(strict_types=1);
/**
 * Partner White-label Branding Studio (app/partner/pages/branding.php)
 * Split-screen customizer + live storefront preview.
 * Tostra + NESVRA design craft with full Light & Dark mode support.
 * Scoped under .nv-pbrn-*.
 */

$pbrnE = static fn($v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$pbrnTenant = function_exists('nv_part_get_tenant') ? nv_part_get_tenant() : (is_array($nvPartTenant ?? null) ? $nvPartTenant : []);
$pbrnId      = (string) ($pbrnTenant['id'] ?? 'TNT-010372');
$pbrnBrand   = (string) ($pbrnTenant['brand'] ?? 'Coral Gifts');
$pbrnDomain  = (string) ($pbrnTenant['domain'] ?? 'shop.coralmedia.com');
$pbrnTagline = (string) ($pbrnTenant['tagline'] ?? 'Digital gifts, eSIMs & top-ups delivered in minutes.');
$pbrnPrimary = strtoupper((string) ($pbrnTenant['primary_color'] ?? '#FF8A00'));
$pbrnAccent  = strtoupper((string) ($pbrnTenant['accent_color'] ?? '#2B5BFF'));

if (!preg_match('/^#[0-9A-F]{6}$/', $pbrnPrimary)) {
    $pbrnPrimary = '#FF8A00';
}
if (!preg_match('/^#[0-9A-F]{6}$/', $pbrnAccent)) {
    $pbrnAccent = '#2B5BFF';
}

$pbrnInitials = static function (string $name): string {
    $clean = trim(preg_replace('/\s+/', ' ', $name) ?? '');
    if ($clean === '') {
        return 'CG';
    }
    $parts = explode(' ', $clean);
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    return strtoupper(substr($clean, 0, 2));
};

// Defensively resolve brand artwork via nv_brand_svg() when available, with crisp SVG fallbacks
$pbrnAmazonSvg = function_exists('nv_brand_svg')
    ? (string) nv_brand_svg('amazon')
    : '<svg viewBox="0 0 220 120" width="100%" height="100%" role="img" aria-label="Amazon Gift Card">'
        . '<defs><linearGradient id="pbrn-amz-bg" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0%" stop-color="#1e293b"/><stop offset="100%" stop-color="#0f172a"/>'
        . '</linearGradient></defs>'
        . '<rect width="220" height="120" rx="14" fill="url(#pbrn-amz-bg)"/>'
        . '<circle cx="195" cy="24" r="46" fill="#ff9900" opacity="0.16"/>'
        . '<text x="110" y="59" text-anchor="middle" fill="#ffffff" font-family="Figtree, system-ui, sans-serif" font-size="30" font-weight="800" letter-spacing="-0.8">amazon</text>'
        . '<path d="M58 70c26 17 68 18 96 1" fill="none" stroke="#ff9900" stroke-width="5.5" stroke-linecap="round"/>'
        . '<path d="M148 64l11 5-4 12" fill="none" stroke="#ff9900" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<text x="110" y="102" text-anchor="middle" fill="#cbd5e1" font-family="Figtree, system-ui, sans-serif" font-size="11" font-weight="600" letter-spacing="1.4">GIFT CARD</text>'
        . '</svg>';

$pbrnAiraloSvg = function_exists('nv_brand_svg')
    ? (string) nv_brand_svg('airalo')
    : '<svg viewBox="0 0 220 120" width="100%" height="100%" role="img" aria-label="Airalo eSIM">'
        . '<defs><linearGradient id="pbrn-air-bg" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0%" stop-color="#ff7a59"/><stop offset="52%" stop-color="#f55b7a"/><stop offset="100%" stop-color="#8b5cf6"/>'
        . '</linearGradient></defs>'
        . '<rect width="220" height="120" rx="14" fill="url(#pbrn-air-bg)"/>'
        . '<circle cx="28" cy="18" r="42" fill="#ffffff" opacity="0.12"/>'
        . '<circle cx="192" cy="100" r="44" fill="#ffffff" opacity="0.12"/>'
        . '<g transform="translate(26,34)">'
        . '<rect width="38" height="48" rx="7" fill="rgba(255,255,255,0.24)" stroke="#ffffff" stroke-width="2"/>'
        . '<rect x="8" y="14" width="22" height="18" rx="3" fill="none" stroke="#ffffff" stroke-width="2"/>'
        . '<line x1="19" y1="14" x2="19" y2="32" stroke="#ffffff" stroke-width="1.6"/>'
        . '<line x1="8" y1="23" x2="30" y2="23" stroke="#ffffff" stroke-width="1.6"/>'
        . '</g>'
        . '<text x="78" y="61" fill="#ffffff" font-family="Figtree, system-ui, sans-serif" font-size="30" font-weight="800" letter-spacing="-0.6">airalo</text>'
        . '<text x="79" y="81" fill="rgba(255,255,255,0.9)" font-family="Figtree, system-ui, sans-serif" font-size="11.5" font-weight="600" letter-spacing="0.8">GLOBAL eSIM</text>'
        . '</svg>';

$pbrnPriceAmazon = function_exists('nv_part_fmt') ? nv_part_fmt(50.0) : '50.00';
$pbrnPriceAiralo = function_exists('nv_part_fmt') ? nv_part_fmt(11.0) : '11.00';
$pbrnCurrency    = strtoupper((string) ($nvPartCurrency ?? ($pbrnTenant['default_currency'] ?? 'USD')));

$pbrnPresets = [
    ['id' => 'coral-sunset',  'name' => 'Coral Sunset',  'primary' => '#FF6B4A', 'accent' => '#2B5BFF'],
    ['id' => 'nesvra-orange', 'name' => 'NESVRA Orange', 'primary' => '#FF8A00', 'accent' => '#2B5BFF'],
    ['id' => 'cobalt-trust',  'name' => 'Cobalt Trust',  'primary' => '#2563EB', 'accent' => '#0EA5E9'],
    ['id' => 'emerald-fin',   'name' => 'Emerald Fin',   'primary' => '#10B981', 'accent' => '#0F766E'],
];

$pbrnClientDefaults = [
    'tenantId'     => $pbrnId,
    'domain'       => $pbrnDomain,
    'brand'        => $pbrnBrand,
    'tagline'      => $pbrnTagline,
    'primaryColor' => $pbrnPrimary,
    'accentColor'  => $pbrnAccent,
    'logoDataUrl'  => '',
    'logoName'     => '',
];
$pbrnJsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
?>
<style>
.nv-pbrn {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

/* Header */
.nv-pbrn-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px 20px;
}
.nv-pbrn-head__copy {
    min-width: 0;
    flex: 1 1 300px;
}
.nv-pbrn-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--nv-ink);
    line-height: 1.2;
}
.nv-pbrn-sub {
    margin: 6px 0 0;
    font-size: 13.5px;
    color: var(--nv-muted);
    line-height: 1.5;
}
.nv-pbrn-head__actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pbrn-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 32px;
    padding: 0 12px;
    font-size: 12px;
    font-weight: 650;
}
.nv-pbrn-status__dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}
.nv-pbrn-publish {
    height: 42px;
    padding: 0 20px;
    white-space: nowrap;
}

/* Split-screen 2-column layout */
.nv-pbrn-split {
    display: grid;
    grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
    gap: 18px;
    align-items: start;
}

/* Left Customizer Card */
.nv-pbrn-controls {
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}
.nv-pbrn-section {
    display: flex;
    flex-direction: column;
    gap: 11px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--nv-line);
}
.nv-pbrn-section:last-of-type {
    padding-bottom: 0;
    border-bottom: 0;
}
.nv-pbrn-sechead h2 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pbrn-sechead p {
    margin: 2px 0 0;
    font-size: 12px;
    color: var(--nv-muted);
}
.nv-pbrn-field label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
    font-size: 12.5px;
    font-weight: 650;
    color: var(--nv-ink-2);
}
.nv-pbrn-char {
    font-family: var(--nv-mono);
    font-size: 11px;
    font-weight: 500;
    color: var(--nv-muted);
}
.nv-pbrn-input {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border-radius: 11px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink);
    font-family: inherit;
    font-size: 13.5px;
    transition: border-color .16s ease, box-shadow .16s ease;
}
.nv-pbrn-input:focus {
    outline: none;
    border-color: var(--nv-brand-blue, #2b5bff);
    box-shadow: 0 0 0 3px rgba(43, 91, 255, 0.14);
}
.nv-pbrn-err {
    margin: 5px 0 0;
    font-size: 12px;
    font-weight: 600;
    color: var(--nv-bad);
}

/* Color Pickers */
.nv-pbrn-colors {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
}
.nv-pbrn-colorcard {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 11px;
    border-radius: 12px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card-2);
    transition: border-color .15s ease;
}
.nv-pbrn-colorcard:focus-within {
    border-color: var(--nv-brand-blue, #2b5bff);
}
.nv-pbrn-swatch {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    border: 1px solid rgba(15, 23, 42, 0.16);
    padding: 0;
    background: transparent;
    cursor: pointer;
    flex: none;
    overflow: hidden;
}
.nv-pbrn-swatch::-webkit-color-swatch-wrapper {
    padding: 0;
}
.nv-pbrn-swatch::-webkit-color-swatch {
    border: 0;
    border-radius: 8px;
}
.nv-pbrn-swatch::-moz-color-swatch {
    border: 0;
    border-radius: 8px;
}
.nv-pbrn-colorinfo {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 1px;
}
.nv-pbrn-colorinfo span {
    font-size: 11px;
    font-weight: 600;
    color: var(--nv-muted);
}
.nv-pbrn-hex {
    font-family: var(--nv-mono);
    font-size: 13px;
    font-weight: 700;
    color: var(--nv-ink);
    letter-spacing: 0.02em;
}

/* Preset Pills */
.nv-pbrn-presets {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.nv-pbrn-preset {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 34px;
    padding: 0 11px 0 8px;
    border-radius: 999px;
    border: 1px solid var(--nv-line-2);
    background: var(--nv-card);
    color: var(--nv-ink-2);
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease, transform .14s ease;
}
.nv-pbrn-preset:hover {
    border-color: var(--nv-brand-blue, #2b5bff);
    transform: translateY(-1px);
}
.nv-pbrn-preset.is-active {
    border-color: #151515;
    background: #151515;
    color: #fff;
}
html[data-theme="dark"] .nv-pbrn-preset.is-active {
    border-color: #ff8a00;
    background: rgba(255, 138, 0, 0.2);
    color: #fff;
}
.nv-pbrn-pdots {
    display: inline-flex;
    align-items: center;
}
.nv-pbrn-pdot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 1.5px solid #fff;
    box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.14);
}
.nv-pbrn-pdot + .nv-pbrn-pdot {
    margin-left: -5px;
}

/* Logo Dropzone */
.nv-pbrn-drop {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 20px 16px;
    border-radius: 14px;
    border: 1.5px dashed var(--nv-line-2);
    background: var(--nv-card-2);
    text-align: center;
    cursor: pointer;
    transition: border-color .16s ease, background-color .16s ease;
}
.nv-pbrn-drop:hover,
.nv-pbrn-drop.is-drag {
    border-color: var(--nv-brand-blue, #2b5bff);
    background: rgba(43, 91, 255, 0.06);
}
html[data-theme="dark"] .nv-pbrn-drop:hover,
html[data-theme="dark"] .nv-pbrn-drop.is-drag {
    background: rgba(43, 91, 255, 0.14);
}
.nv-pbrn-drop__ico {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    background: var(--nv-card);
    border: 1px solid var(--nv-line);
    color: var(--nv-brand-blue, #2b5bff);
}
html[data-theme="dark"] .nv-pbrn-drop__ico {
    color: #93c5fd;
}
.nv-pbrn-drop strong {
    font-size: 13px;
    font-weight: 650;
    color: var(--nv-ink);
}
.nv-pbrn-drop span {
    font-size: 11.5px;
    color: var(--nv-muted);
}
.nv-pbrn-logoprev {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--nv-line);
    background: var(--nv-card-2);
}
.nv-pbrn-logoprev[hidden] {
    display: none;
}
.nv-pbrn-logoprev__left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.nv-pbrn-logothumb {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid var(--nv-line);
    display: grid;
    place-items: center;
    overflow: hidden;
    padding: 4px;
    flex: none;
}
.nv-pbrn-logothumb img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.nv-pbrn-logometa {
    min-width: 0;
}
.nv-pbrn-logometa b {
    display: block;
    font-size: 12.5px;
    color: var(--nv-ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 190px;
}
.nv-pbrn-logometa small {
    font-size: 11.5px;
    color: var(--nv-muted);
}

/* Right Preview Card */
.nv-pbrn-previewcard {
    display: flex;
    flex-direction: column;
    gap: 14px;
    position: sticky;
    top: 18px;
    min-width: 0;
}
.nv-pbrn-prevhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pbrn-prevhead h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: var(--nv-ink);
}
.nv-pbrn-prevhead__tags {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* macOS Browser Chrome */
.nv-pbrn-browser {
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--nv-line-2);
    background: #ffffff;
    box-shadow: 0 20px 44px -26px rgba(15, 23, 42, 0.28);
}
html[data-theme="dark"] .nv-pbrn-browser {
    border-color: rgba(255, 255, 255, 0.14);
    box-shadow: 0 24px 50px -24px rgba(0, 0, 0, 0.72);
}
.nv-pbrn-chrome {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: #f1f3f6;
    border-bottom: 1px solid #e2e5eb;
}
html[data-theme="dark"] .nv-pbrn-chrome {
    background: #23252c;
    border-bottom-color: rgba(255, 255, 255, 0.08);
}
.nv-pbrn-dots {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex: none;
}
.nv-pbrn-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}
.nv-pbrn-dot--red { background: #ff5f57; }
.nv-pbrn-dot--yel { background: #febc2e; }
.nv-pbrn-dot--grn { background: #28c840; }
.nv-pbrn-urlbar {
    flex: 1;
    min-width: 0;
    height: 28px;
    padding: 0 11px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e0e3e9;
    display: flex;
    align-items: center;
    gap: 6px;
    font-family: var(--nv-mono);
    font-size: 11.5px;
    color: #3f4652;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}
html[data-theme="dark"] .nv-pbrn-urlbar {
    background: #17181d;
    border-color: rgba(255, 255, 255, 0.1);
    color: #d4d7de;
}
.nv-pbrn-urlbar svg {
    width: 12px;
    height: 12px;
    color: #16a34a;
    flex: none;
}

/* Storefront Canvas inside Browser */
.nv-pbrn-store {
    background: #f8f9fc;
    color: #111827;
}
.nv-pbrn-storehead {
    position: relative;
    overflow: hidden;
    padding: 18px 20px 22px;
    color: #ffffff;
    background: linear-gradient(125deg, var(--pbrn-primary, #FF8A00) 0%, var(--pbrn-accent, #2B5BFF) 100%);
    transition: background .2s ease;
}
.nv-pbrn-storehead::after {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: radial-gradient(70% 100% at 15% -20%, rgba(255, 255, 255, 0.34), rgba(255, 255, 255, 0) 68%);
}
.nv-pbrn-storehead > * {
    position: relative;
    z-index: 1;
}
.nv-pbrn-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.nv-pbrn-brandrow {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.nv-pbrn-mark {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: rgba(255, 255, 255, 0.94);
    color: #111827;
    display: grid;
    place-items: center;
    font-size: 14px;
    font-weight: 800;
    letter-spacing: -0.02em;
    flex: none;
    overflow: hidden;
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.14);
}
.nv-pbrn-mark img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 3px;
}
.nv-pbrn-storename {
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.15;
    text-shadow: 0 1px 6px rgba(0, 0, 0, 0.14);
}
.nv-pbrn-powered {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 24px;
    padding: 0 9px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.34);
    font-size: 10.5px;
    font-weight: 650;
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    white-space: nowrap;
}
.nv-pbrn-hero {
    margin-top: 18px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 11px;
}
.nv-pbrn-eyebrow {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    opacity: 0.9;
}
.nv-pbrn-tagline {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.3;
    max-width: 34ch;
    text-shadow: 0 1px 8px rgba(0, 0, 0, 0.14);
}
.nv-pbrn-shopbtn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 36px;
    padding: 0 16px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.45);
    background: var(--pbrn-primary, #FF8A00);
    color: var(--pbrn-cta-ink, #ffffff);
    font-size: 12.5px;
    font-weight: 700;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.22);
    cursor: default;
}

/* Storefront Product Cards */
.nv-pbrn-body {
    padding: 18px 20px 16px;
}
.nv-pbrn-bodyhead {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}
.nv-pbrn-bodyhead strong {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
}
.nv-pbrn-bodyhead span {
    font-size: 11.5px;
    font-weight: 600;
    color: #6b7280;
}
.nv-pbrn-prods {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}
.nv-pbrn-prod {
    border-radius: 13px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 6px 16px -12px rgba(15, 23, 42, 0.2);
}
.nv-pbrn-prodart {
    padding: 9px 9px 0;
}
.nv-pbrn-prodart > svg {
    display: block;
    width: 100%;
    height: auto;
    aspect-ratio: 220 / 120;
    border-radius: 9px;
    overflow: hidden;
}
.nv-pbrn-prodmeta {
    padding: 10px 11px 12px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.nv-pbrn-prodcat {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--pbrn-accent, #2B5BFF);
}
.nv-pbrn-prodname {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
    line-height: 1.25;
}
.nv-pbrn-prodfoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-top: 2px;
}
.nv-pbrn-price {
    font-size: 14px;
    font-weight: 800;
    color: #111827;
    font-variant-numeric: tabular-nums;
}
.nv-pbrn-buy {
    display: inline-flex;
    align-items: center;
    height: 24px;
    padding: 0 10px;
    border-radius: 999px;
    background: var(--pbrn-accent, #2B5BFF);
    color: var(--pbrn-accent-ink, #ffffff);
    font-size: 11px;
    font-weight: 700;
}

.nv-pbrn-storefoot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    padding: 11px 20px;
    background: #eef1f6;
    border-top: 1px solid #e2e6ee;
    font-size: 11px;
    font-weight: 600;
    color: #5b6370;
}
.nv-pbrn-storefoot span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.nv-pbrn-storefoot svg {
    width: 12px;
    height: 12px;
    color: #16a34a;
}

@media (max-width: 1080px) {
    .nv-pbrn-split {
        grid-template-columns: 1fr;
    }
    .nv-pbrn-previewcard {
        position: static;
    }
}
@media (max-width: 600px) {
    .nv-pbrn-title {
        font-size: 21px;
    }
    .nv-pbrn-head__actions {
        width: 100%;
    }
    .nv-pbrn-publish {
        flex: 1 1 auto;
    }
    .nv-pbrn-colors,
    .nv-pbrn-prods {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="nv-pbrn" id="nv-pbrn-page">
    <!-- Header -->
    <div class="nv-pbrn-head" style="justify-content:flex-end">
        <div class="nv-pbrn-head__actions">
            <span class="nv-pill is-good nv-pbrn-status" id="nv-pbrn-dirty-badge" aria-live="polite">
                <span class="nv-pbrn-status__dot" aria-hidden="true"></span>
                <span id="nv-pbrn-dirty-text">All changes published</span>
            </span>
            <button type="button" class="nv-pbtn nv-pbtn--add nv-pbrn-publish" id="nv-pbrn-publish">
                Publish branding
            </button>
        </div>
    </div>

    <!-- Split-Screen 2-Column Layout -->
    <div class="nv-pbrn-split">
        <!-- Left: Customizer Card -->
        <section class="nv-card nv-pbrn-controls" aria-label="Branding controls">
            <!-- Identity -->
            <div class="nv-pbrn-section">
                <div class="nv-pbrn-sechead">
                    <h2>Store identity</h2>
                    <p>Appears in your browser title bar, storefront header, and customer receipts.</p>
                </div>

                <div class="nv-pbrn-field">
                    <label for="nv-pbrn-brand">
                        <span>Store name</span>
                        <span class="nv-pbrn-char" id="nv-pbrn-brand-cnt"><?= strlen($pbrnBrand) ?>/48</span>
                    </label>
                    <input
                        type="text"
                        class="nv-pbrn-input"
                        id="nv-pbrn-brand"
                        maxlength="48"
                        value="<?= $pbrnE($pbrnBrand) ?>"
                        placeholder="e.g. Coral Gifts">
                    <p class="nv-pbrn-err" id="nv-pbrn-brand-err" hidden>Store name is required.</p>
                </div>

                <div class="nv-pbrn-field">
                    <label for="nv-pbrn-tagline">
                        <span>Hero tagline</span>
                        <span class="nv-pbrn-char" id="nv-pbrn-tag-cnt"><?= strlen($pbrnTagline) ?>/120</span>
                    </label>
                    <input
                        type="text"
                        class="nv-pbrn-input"
                        id="nv-pbrn-tagline"
                        maxlength="120"
                        value="<?= $pbrnE($pbrnTagline) ?>"
                        placeholder="Digital gifts, eSIMs & top-ups delivered in minutes.">
                </div>
            </div>

            <!-- Palette -->
            <div class="nv-pbrn-section">
                <div class="nv-pbrn-sechead">
                    <h2>Color palette</h2>
                    <p>Pick custom brand colors or apply a curated 1-click preset.</p>
                </div>

                <div class="nv-pbrn-colors">
                    <label class="nv-pbrn-colorcard" for="nv-pbrn-primary">
                        <input type="color" class="nv-pbrn-swatch" id="nv-pbrn-primary" value="<?= $pbrnE($pbrnPrimary) ?>" aria-label="Primary brand color">
                        <div class="nv-pbrn-colorinfo">
                            <span>Primary color</span>
                            <code class="nv-pbrn-hex" id="nv-pbrn-primary-hex"><?= $pbrnE($pbrnPrimary) ?></code>
                        </div>
                    </label>

                    <label class="nv-pbrn-colorcard" for="nv-pbrn-accent">
                        <input type="color" class="nv-pbrn-swatch" id="nv-pbrn-accent" value="<?= $pbrnE($pbrnAccent) ?>" aria-label="Accent brand color">
                        <div class="nv-pbrn-colorinfo">
                            <span>Accent color</span>
                            <code class="nv-pbrn-hex" id="nv-pbrn-accent-hex"><?= $pbrnE($pbrnAccent) ?></code>
                        </div>
                    </label>
                </div>

                <div class="nv-pbrn-presets" role="group" aria-label="Color palette presets">
                    <?php foreach ($pbrnPresets as $preset):
                        $isActive = (strtoupper($preset['primary']) === $pbrnPrimary && strtoupper($preset['accent']) === $pbrnAccent);
                    ?>
                        <button
                            type="button"
                            class="nv-pbrn-preset<?= $isActive ? ' is-active' : '' ?>"
                            data-pbrn-primary="<?= $pbrnE($preset['primary']) ?>"
                            data-pbrn-accent="<?= $pbrnE($preset['accent']) ?>">
                            <span class="nv-pbrn-pdots" aria-hidden="true">
                                <span class="nv-pbrn-pdot" style="background:<?= $pbrnE($preset['primary']) ?>"></span>
                                <span class="nv-pbrn-pdot" style="background:<?= $pbrnE($preset['accent']) ?>"></span>
                            </span>
                            <span><?= $pbrnE($preset['name']) ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Logo Upload -->
            <div class="nv-pbrn-section">
                <div class="nv-pbrn-sechead">
                    <h2>Storefront logo</h2>
                    <p>Upload a transparent PNG or SVG (max 2 MB). Falls back to your brand initials.</p>
                </div>

                <input type="file" id="nv-pbrn-logo-input" accept="image/png,image/svg+xml,.png,.svg" hidden>

                <div class="nv-pbrn-drop" id="nv-pbrn-dropzone" role="button" tabindex="0" aria-label="Upload logo PNG or SVG">
                    <span class="nv-pbrn-drop__ico" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="17 8 12 3 7 8"/>
                            <line x1="12" y1="3" x2="12" y2="15"/>
                        </svg>
                    </span>
                    <strong>Click to upload or drag &amp; drop</strong>
                    <span>PNG or SVG, recommended square ratio</span>
                </div>

                <div class="nv-pbrn-logoprev" id="nv-pbrn-logo-preview" hidden>
                    <div class="nv-pbrn-logoprev__left">
                        <span class="nv-pbrn-logothumb">
                            <img id="nv-pbrn-logo-thumb" src="" alt="Uploaded logo preview">
                        </span>
                        <div class="nv-pbrn-logometa">
                            <b id="nv-pbrn-logo-name">logo.svg</b>
                            <small>Ready in live preview</small>
                        </div>
                    </div>
                    <button type="button" class="nv-pbtn nv-pbtn--ghost" id="nv-pbrn-logo-remove" style="height:32px;padding:0 12px;font-size:12px">Remove logo</button>
                </div>
                <p class="nv-pbrn-err" id="nv-pbrn-logo-err" hidden></p>
            </div>
        </section>

        <!-- Right: Live Storefront Preview Card -->
        <section class="nv-card nv-pbrn-previewcard" aria-label="Live storefront preview">
            <div class="nv-pbrn-prevhead">
                <h2>Live storefront preview</h2>
                <div class="nv-pbrn-prevhead__tags">
                    <span class="nv-pill is-info"><?= $pbrnE($pbrnCurrency) ?> prices</span>
                    <span class="nv-pill is-good">Live sync</span>
                </div>
            </div>

            <div class="nv-pbrn-browser" id="nv-pbrn-browser" style="--pbrn-primary:<?= $pbrnE($pbrnPrimary) ?>;--pbrn-accent:<?= $pbrnE($pbrnAccent) ?>;">
                <!-- macOS Browser Chrome -->
                <div class="nv-pbrn-chrome">
                    <span class="nv-pbrn-dots" aria-hidden="true">
                        <span class="nv-pbrn-dot nv-pbrn-dot--red"></span>
                        <span class="nv-pbrn-dot nv-pbrn-dot--yel"></span>
                        <span class="nv-pbrn-dot nv-pbrn-dot--grn"></span>
                    </span>
                    <div class="nv-pbrn-urlbar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                        <span>https://<?= $pbrnE($pbrnDomain) ?></span>
                    </div>
                </div>

                <!-- Live Storefront Viewport -->
                <div class="nv-pbrn-store">
                    <div class="nv-pbrn-storehead" id="nv-pbrn-storehead">
                        <div class="nv-pbrn-topbar">
                            <div class="nv-pbrn-brandrow">
                                <span class="nv-pbrn-mark" id="nv-pbrn-prev-mark">
                                    <span id="nv-pbrn-prev-initials"><?= $pbrnE($pbrnInitials($pbrnBrand)) ?></span>
                                    <img id="nv-pbrn-prev-logo" src="" alt="" hidden>
                                </span>
                                <span class="nv-pbrn-storename" id="nv-pbrn-prev-brand"><?= $pbrnE($pbrnBrand) ?></span>
                            </div>
                            <span class="nv-pbrn-powered">Powered by NESVRA</span>
                        </div>

                        <div class="nv-pbrn-hero">
                            <span class="nv-pbrn-eyebrow">Instant digital fulfilment</span>
                            <h3 class="nv-pbrn-tagline" id="nv-pbrn-prev-tagline"><?= $pbrnE($pbrnTagline) ?></h3>
                            <span class="nv-pbrn-shopbtn" id="nv-pbrn-shopbtn">
                                <span>Shop now</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"/>
                                    <polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </span>
                        </div>
                    </div>

                    <div class="nv-pbrn-body">
                        <div class="nv-pbrn-bodyhead">
                            <strong>Featured digital items</strong>
                            <span>Instant delivery</span>
                        </div>

                        <div class="nv-pbrn-prods">
                            <article class="nv-pbrn-prod">
                                <div class="nv-pbrn-prodart"><?= $pbrnAmazonSvg ?></div>
                                <div class="nv-pbrn-prodmeta">
                                    <span class="nv-pbrn-prodcat">Gift card</span>
                                    <span class="nv-pbrn-prodname">Amazon Gift Card</span>
                                    <div class="nv-pbrn-prodfoot">
                                        <span class="nv-pbrn-price"><?= $pbrnE($pbrnPriceAmazon) ?></span>
                                        <span class="nv-pbrn-buy">Buy</span>
                                    </div>
                                </div>
                            </article>

                            <article class="nv-pbrn-prod">
                                <div class="nv-pbrn-prodart"><?= $pbrnAiraloSvg ?></div>
                                <div class="nv-pbrn-prodmeta">
                                    <span class="nv-pbrn-prodcat">Travel eSIM</span>
                                    <span class="nv-pbrn-prodname">Airalo Global eSIM</span>
                                    <div class="nv-pbrn-prodfoot">
                                        <span class="nv-pbrn-price"><?= $pbrnE($pbrnPriceAiralo) ?></span>
                                        <span class="nv-pbrn-buy">Buy</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="nv-pbrn-storefoot">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            SSL secured checkout
                        </span>
                        <span>Tenant <?= $pbrnE($pbrnId) ?></span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const STORAGE_KEY = 'nv_partner_branding_v1';
    const defaults = <?= json_encode($pbrnClientDefaults, $pbrnJsonFlags) ?>;

    const brandInput = document.getElementById('nv-pbrn-brand');
    const brandCnt = document.getElementById('nv-pbrn-brand-cnt');
    const brandErr = document.getElementById('nv-pbrn-brand-err');
    const tagInput = document.getElementById('nv-pbrn-tagline');
    const tagCnt = document.getElementById('nv-pbrn-tag-cnt');
    const primaryInput = document.getElementById('nv-pbrn-primary');
    const primaryHex = document.getElementById('nv-pbrn-primary-hex');
    const accentInput = document.getElementById('nv-pbrn-accent');
    const accentHex = document.getElementById('nv-pbrn-accent-hex');
    const presetBtns = Array.from(document.querySelectorAll('[data-pbrn-primary]'));

    const dropzone = document.getElementById('nv-pbrn-dropzone');
    const logoInput = document.getElementById('nv-pbrn-logo-input');
    const logoPrev = document.getElementById('nv-pbrn-logo-preview');
    const logoThumb = document.getElementById('nv-pbrn-logo-thumb');
    const logoNameEl = document.getElementById('nv-pbrn-logo-name');
    const logoRemove = document.getElementById('nv-pbrn-logo-remove');
    const logoErr = document.getElementById('nv-pbrn-logo-err');

    const browser = document.getElementById('nv-pbrn-browser');
    const prevBrand = document.getElementById('nv-pbrn-prev-brand');
    const prevTag = document.getElementById('nv-pbrn-prev-tagline');
    const prevInitials = document.getElementById('nv-pbrn-prev-initials');
    const prevLogo = document.getElementById('nv-pbrn-prev-logo');

    const dirtyBadge = document.getElementById('nv-pbrn-dirty-badge');
    const dirtyText = document.getElementById('nv-pbrn-dirty-text');
    const publishBtn = document.getElementById('nv-pbrn-publish');

    function toast(msg) {
        if (window.nvPartnerUi && typeof window.nvPartnerUi.toast === 'function') {
            window.nvPartnerUi.toast(msg);
        }
    }

    function computeInitials(name) {
        const clean = String(name || '').trim().replace(/\s+/g, ' ');
        if (!clean) return 'CG';
        const parts = clean.split(' ');
        if (parts.length >= 2) return (parts[0][0] + parts[1][0]).toUpperCase();
        return clean.slice(0, 2).toUpperCase();
    }

    function readableInk(hex) {
        const m = /^#?([0-9a-f]{6})$/i.exec(String(hex || ''));
        if (!m) return '#ffffff';
        const num = parseInt(m[1], 16);
        const r = (num >> 16) & 255;
        const g = (num >> 8) & 255;
        const b = num & 255;
        const yiq = (r * 299 + g * 587 + b * 114) / 1000;
        return yiq >= 182 ? '#111827' : '#ffffff';
    }

    function normalizeHex(val, fallback) {
        const upper = String(val || '').trim().toUpperCase();
        return /^#[0-9A-F]{6}$/.test(upper) ? upper : fallback;
    }

    function loadSaved() {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (!raw) return null;
            const parsed = JSON.parse(raw);
            if (!parsed || typeof parsed !== 'object') return null;
            return {
                brand: typeof parsed.brand === 'string' && parsed.brand.trim() ? parsed.brand.trim().slice(0, 48) : defaults.brand,
                tagline: typeof parsed.tagline === 'string' ? parsed.tagline.slice(0, 120) : defaults.tagline,
                primaryColor: normalizeHex(parsed.primaryColor, defaults.primaryColor),
                accentColor: normalizeHex(parsed.accentColor, defaults.accentColor),
                logoDataUrl: typeof parsed.logoDataUrl === 'string' && parsed.logoDataUrl.startsWith('data:image/') ? parsed.logoDataUrl : '',
                logoName: typeof parsed.logoName === 'string' ? parsed.logoName : '',
            };
        } catch (e) {
            return null;
        }
    }

    const initial = loadSaved() || {
        brand: defaults.brand,
        tagline: defaults.tagline,
        primaryColor: defaults.primaryColor,
        accentColor: defaults.accentColor,
        logoDataUrl: defaults.logoDataUrl,
        logoName: defaults.logoName,
    };

    const state = { ...initial };
    let publishedSnapshot = JSON.stringify(initial);

    function syncPresetActive() {
        presetBtns.forEach((btn) => {
            const p = normalizeHex(btn.getAttribute('data-pbrn-primary'), '');
            const a = normalizeHex(btn.getAttribute('data-pbrn-accent'), '');
            btn.classList.toggle('is-active', p === state.primaryColor && a === state.accentColor);
        });
    }

    function syncDirty() {
        const dirty = JSON.stringify(state) !== publishedSnapshot;
        if (dirtyBadge) {
            dirtyBadge.classList.toggle('is-warn', dirty);
            dirtyBadge.classList.toggle('is-good', !dirty);
        }
        if (dirtyText) {
            dirtyText.textContent = dirty ? 'Unsaved changes' : 'All changes published';
        }
    }

    function render() {
        if (brandInput && brandInput.value !== state.brand) brandInput.value = state.brand;
        if (tagInput && tagInput.value !== state.tagline) tagInput.value = state.tagline;
        if (brandCnt) brandCnt.textContent = `${state.brand.length}/48`;
        if (tagCnt) tagCnt.textContent = `${state.tagline.length}/120`;

        if (primaryInput) primaryInput.value = state.primaryColor.toLowerCase();
        if (primaryHex) primaryHex.textContent = state.primaryColor;
        if (accentInput) accentInput.value = state.accentColor.toLowerCase();
        if (accentHex) accentHex.textContent = state.accentColor;

        if (browser) {
            browser.style.setProperty('--pbrn-primary', state.primaryColor);
            browser.style.setProperty('--pbrn-accent', state.accentColor);
            browser.style.setProperty('--pbrn-cta-ink', readableInk(state.primaryColor));
            browser.style.setProperty('--pbrn-accent-ink', readableInk(state.accentColor));
        }

        const displayBrand = state.brand.trim() || defaults.brand;
        if (prevBrand) prevBrand.textContent = displayBrand;
        if (prevTag) prevTag.textContent = state.tagline.trim() || defaults.tagline;
        if (prevInitials) prevInitials.textContent = computeInitials(displayBrand);

        if (state.logoDataUrl) {
            if (prevLogo) {
                prevLogo.src = state.logoDataUrl;
                prevLogo.alt = displayBrand + ' logo';
                prevLogo.hidden = false;
            }
            if (prevInitials) prevInitials.hidden = true;
            if (logoThumb) logoThumb.src = state.logoDataUrl;
            if (logoNameEl) logoNameEl.textContent = state.logoName || 'Uploaded logo';
            if (logoPrev) logoPrev.hidden = false;
        } else {
            if (prevLogo) {
                prevLogo.removeAttribute('src');
                prevLogo.hidden = true;
            }
            if (prevInitials) prevInitials.hidden = false;
            if (logoPrev) logoPrev.hidden = true;
        }

        syncPresetActive();
        syncDirty();
    }

    function handleLogoFile(file) {
        if (!file) return;
        logoErr.hidden = true;
        logoErr.textContent = '';

        const validTypes = ['image/png', 'image/svg+xml'];
        const isExtOk = /\.(png|svg)$/i.test(file.name || '');
        if (!validTypes.includes(file.type) && !isExtOk) {
            logoErr.textContent = 'Please upload a PNG or SVG image file.';
            logoErr.hidden = false;
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            logoErr.textContent = 'Logo file must be 2 MB or smaller.';
            logoErr.hidden = false;
            return;
        }

        const reader = new FileReader();
        reader.onload = () => {
            const result = typeof reader.result === 'string' ? reader.result : '';
            if (!result.startsWith('data:image/')) {
                logoErr.textContent = 'Could not read image file. Please try another file.';
                logoErr.hidden = false;
                return;
            }
            state.logoDataUrl = result;
            state.logoName = file.name || 'logo.png';
            render();
        };
        reader.onerror = () => {
            logoErr.textContent = 'Could not read image file.';
            logoErr.hidden = false;
        };
        reader.readAsDataURL(file);
    }

    if (brandInput) {
        brandInput.addEventListener('input', () => {
            state.brand = brandInput.value;
            if (state.brand.trim()) brandErr.hidden = true;
            render();
        });
    }
    if (tagInput) {
        tagInput.addEventListener('input', () => {
            state.tagline = tagInput.value;
            render();
        });
    }
    if (primaryInput) {
        primaryInput.addEventListener('input', () => {
            state.primaryColor = normalizeHex(primaryInput.value, state.primaryColor);
            render();
        });
    }
    if (accentInput) {
        accentInput.addEventListener('input', () => {
            state.accentColor = normalizeHex(accentInput.value, state.accentColor);
            render();
        });
    }

    presetBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            state.primaryColor = normalizeHex(btn.getAttribute('data-pbrn-primary'), state.primaryColor);
            state.accentColor = normalizeHex(btn.getAttribute('data-pbrn-accent'), state.accentColor);
            render();
        });
    });

    if (dropzone && logoInput) {
        dropzone.addEventListener('click', () => logoInput.click());
        dropzone.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                logoInput.click();
            }
        });
        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('is-drag');
            });
        });
        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-drag');
            });
        });
        dropzone.addEventListener('drop', (e) => {
            const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (file) handleLogoFile(file);
        });
        logoInput.addEventListener('change', () => {
            const file = logoInput.files && logoInput.files[0];
            if (file) handleLogoFile(file);
            logoInput.value = '';
        });
    }

    if (logoRemove) {
        logoRemove.addEventListener('click', () => {
            state.logoDataUrl = '';
            state.logoName = '';
            logoErr.hidden = true;
            render();
        });
    }

    if (publishBtn) {
        publishBtn.addEventListener('click', async () => {
            const cleanBrand = state.brand.trim();
            if (!cleanBrand) {
                brandErr.hidden = false;
                if (brandInput) brandInput.focus();
                return;
            }
            brandErr.hidden = true;
            state.brand = cleanBrand;

            const payload = {
                tenant_id: defaults.tenantId,
                brand: state.brand,
                tagline: state.tagline.trim(),
                primary_color: state.primaryColor,
                accent_color: state.accentColor,
                logo_name: state.logoName,
                logo_data_url: state.logoDataUrl,
            };

            const origLabel = publishBtn.textContent;
            publishBtn.disabled = true;
            publishBtn.textContent = 'Publishing...';

            try {
                let res = { ok: true };
                if (window.nvPartnerApi && typeof window.nvPartnerApi.dispatch === 'function') {
                    res = await window.nvPartnerApi.dispatch('branding.publish', payload);
                }
                if (!res || res.ok === false) {
                    toast((res && res.error) ? res.error : 'Could not publish branding. Please try again.');
                    return;
                }

                let savedLocal = true;
                try {
                    window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
                } catch (err) {
                    savedLocal = false;
                }

                publishedSnapshot = JSON.stringify(state);
                render();

                if (savedLocal) {
                    toast(`Branding published for ${defaults.domain}.`);
                } else {
                    toast(`Branding published. Logo was too large for browser preview storage.`);
                }
            } finally {
                publishBtn.disabled = false;
                publishBtn.textContent = origLabel;
            }
        });
    }

    render();
})();
</script>
