# Asset usage report

Source: the legacy NESVRA application archive (`assets.zip`, 405 files). Images were reviewed visually before use. Used images were checked for third-party names and logos, resized and converted to WebP (quality 80 to 85) to keep pages light. Originals were not modified.

## Brand assets

| Package file | Source | Use |
|---|---|---|
| `assets/img/brand/nesvra-logo.png` | `assets/logo-colored.png` | Header and auth pages |
| `assets/img/brand/nesvra-logo-white.png` | `assets/nesvra-white.png` | Footer and dark panels |
| `assets/img/brand/favicon.png` | `assets/favicon.png` | Favicon, PWA icon 192 |
| `assets/img/brand/icon-512.png` | Generated from `assets/favicon.png` on a square canvas | PWA icon 512 |

## Photography and illustrations

| Package file | Source | Where it is used |
|---|---|---|
| `img/media/happy-customer.webp` | `assets/cta-img.webp` | About page, business pages |
| `img/media/happy-traveller.webp` | `assets/happy-user.webp` | Hotels landing |
| `img/media/travel-flight.webp` | `assets/book-flight.webp` | Travel landing |
| `img/media/in-flight.webp` | `assets/user.webp` (cropped) | eSIM landing hero |
| `img/media/cta-wide.webp` | `assets/cta-img2.webp` | Business and corporate pages |
| `img/media/phone-hand.webp` | `assets/nesvra-fintech-phone.png` (edited: a mobile operator name in the on-screen transaction list replaced with "Mobile data") | How it works, business pages, app download |
| `img/media/phone-app.webp` | `assets/Phone-mockup.png` (edited: a mobile operator name and a TV provider name in the on-screen transaction list replaced with "Mobile network" and "TV subscription") | Home hero |
| `img/media/security-shield.webp` | `assets/security.png` | Security page |
| `img/media/globe.webp` | `assets/globe.jpeg` | Careers page |
| `img/media/nesvra-n.webp` | `assets/step-join.jpg` | Partnerships page |
| `img/media/hero-hand.webp` | `assets/hero-hand-v2.png` | Home (wallet section, marked as a regulated service) and Accessibility page |

Every image has descriptive `alt` text where it carries meaning, or empty `alt` where decorative. Below-the-fold images use `loading="lazy"`.

## Reviewed and excluded

| Source | Reason |
|---|---|
| `assets/hero-img.png`, `assets/mobile-deposit.png` | Show third-party brands (MoniCard and mobile operator logos) |
| `assets/monicard-virtual-card-lml,.png` | Third-party card brand |
| `assets/revolut-globe.jpg`, `revolut-cards.jpg`, `revolut-shopping.jpg`, `revolut-phone.jpg`, `revolut-budget.jpg` | Third-party brand material (Revolut) |
| `assets/Nesvra-virtual-card.png` | Shows a card network logo on the virtual card and a real retailer name in the transaction list |
| `assets/nesvra-card-protection.jpg` | Shows a payment network logo on the card; no processor agreement |
| `assets/nesvra-regulatory-transparency.jpg` | Shows a "compliance certificate"; would imply a certification that has not been supplied |
| `assets/nesvra-data-protection.jpg` | Suitable, but no page needed it after the above; not included to keep the package small |
| `assets/voucher-deposit.png`, `sdk-deposit.png`, `enter-amount.png`, `enter-recepient.png`, `track-transfer.png` | Screens of the old transfer flow with outdated interface and sample balances; the new flows are rendered by the application itself |
| `assets/hero-hand.png` | Superseded by `hero-hand-v2.png` |
| `assets/logo.png`, `assets/logo-2.jpg` | Older logo variants; the coloured and white logos were used |
| `assets/cta-img.jpeg` | Duplicate of `cta-img.webp` |
| `*/Asset/PROMO_BANNER.png`, `PROMO_BANNER2.png`, `refer-img.png`, `across.png`, `virtual-nesvra.webp` (User, Agent, Merchant apps) | Old promotional banners with legacy offers and copy that cannot be verified |

## Third-party libraries bundled

| Library | Version | Licence | Location |
|---|---|---|---|
| Chart.js | 4.6.2 (UMD build) | MIT | `assets/js/chart.umd.min.js` |
| Remix Icon | 4.9.1 | Remix Icon License 1.0 (free for commercial use; check the licence text before redistributing the icons on their own) | `assets/css/remixicon.css`, `assets/fonts/` |
| Inter | variable | SIL Open Font Licence 1.1 | `assets/fonts/` |
| Plus Jakarta Sans | variable | SIL Open Font Licence 1.1 | `assets/fonts/` |

## Reference archives

Celebuild-Dashboard-v1 and Delivo-v1 were inspected for layout patterns only. No file, name, logo, colour, copy or image from them is included in the package.

## Version 2.0 additions (7 December 2026)

| Asset | Source and licence | Location |
|---|---|---|
| Country flags (249 SVG) | flag-icons 7.6.0 by Panayiotis Lipiridis, MIT licence (licence text included) | `assets/img/flags/`, `assets/img/flags/LICENSE-flag-icons.txt` |
| QR code generator | qrcode-generator 1.4.4 by Kazuhiko Arase, MIT licence (header retained in the file) | `assets/js/vendor-qrcode.js` |
| World dot map | Generated for NESVRA from the global-land-mask package's land/sea grid (MIT); no third-party artwork | `assets/img/illustrations/world-dots.svg` |
| Open Graph images (22) | Generated for NESVRA with the brand palette, Inter typography and Remix Icon glyphs; no photographs or third-party marks | `assets/img/og/` |
| App icons (192, maskable 192 and 512, Apple touch, 64 px favicon) | Derived from the existing NESVRA icon | `assets/img/brand/` |
| Dashboard and phone mock-ups | Built in HTML and CSS inside the page, not images | `core/views/partials/mock-dashboard.php`, `mock-phone.php` |

No stock photography of people was added. Brand names on product pages identify the products sold and are not used as logos.
