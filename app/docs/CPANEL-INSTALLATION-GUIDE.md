# cPanel deployment guide

Version 2.0.0, 7 December 2026. Installs or updates the NESVRA Global frontend on a cPanel shared, reseller or VPS account. A first installation takes about 15 minutes.

Throughout, `YOUR-DOMAIN` means the domain or subdomain you point at the installation.

## 1. Check the server

| Item | Required | Where in cPanel |
|---|---|---|
| PHP version | 8.1 or newer; 8.2 or 8.3 recommended | **MultiPHP Manager** or **Select PHP Version** |
| PHP extensions | `json`, `mbstring` (on by default); `curl` and `openssl` for Google and Facebook sign-in and the API adapter | **Select PHP Version > Extensions** |
| Apache modules | `mod_rewrite` (clean URLs), `mod_headers` (caching and security headers), `mod_deflate` (compression) | On by default on almost every cPanel host |
| Disk space | About 12 MB | |
| Database | Not needed | |

## 2. Back up first (updates only)

1. cPanel **File Manager**: select the current installation folder, choose **Compress**, ZIP, and download the archive.
2. Download `core/config.php` separately. It holds your settings.
3. If you set environment variables for OAuth (section 6), note them; they live outside the files and are not affected by an update.

## 3. Upload and extract

1. Open **File Manager** and the folder that serves the site:
   - main domain: `public_html`
   - addon domain or subdomain: the document root shown in **Domains**
   - subfolder install: create a folder, for example `public_html/nesvra`
2. In File Manager **Settings**, tick **Show Hidden Files (dotfiles)**. Without this, `.htaccess` is left behind when moving files.
3. **Upload** `NESVRA-Global-PHP-Frontend-v2.0.0-CPANEL-READY.zip`.
4. Right-click the ZIP and choose **Extract**. It creates a folder called `nesvra-global`.
5. Open `nesvra-global`, **Select All**, **Move**, and move everything up one level into the folder from step 1. For an update, confirm overwriting.
6. Delete the empty `nesvra-global` folder and the ZIP.

The folder must now contain `index.php`, `.htaccess`, `core`, `assets`, `docs`, `manifest.webmanifest`, `sw.js` and `README.md`. There is no `robots.txt` file on purpose: it is generated (section 8).

**Updating:** after moving the files, restore your saved `core/config.php`, then compare it with the new file's comments for any new settings (version 2.0.0 adds `access`, `oauth` and `security` blocks; keep the new file and copy your own values into it if in doubt).

## 4. Document root and subfolders

- The installation detects its own folder. A subfolder install is served at `https://YOUR-DOMAIN/nesvra/` with no configuration.
- If links in a subfolder install return 404, open `.htaccess`, remove the `#` in front of `RewriteBase` and set it to the folder, for example `RewriteBase /nesvra/`.
- If clean URLs still fail and `mod_rewrite` cannot be enabled, set `url.pretty_urls` to `false` in `core/config.php`. Links then use `index.php?route=/page`.
- `robots.txt` only works at the root of a domain. For subfolder installs, search engines still read `noindex` from each private page.

## 5. Permissions

| Item | Permission |
|---|---|
| Folders | 755 |
| Files | 644 |

Nothing needs to be writable: the frontend writes no files on the server. `core/` and `docs/` carry their own deny files as well as the rules in `.htaccess`.

## 6. Configure

Edit `core/config.php` with the File Manager editor. It contains no secrets and must never contain any.

| Setting | Value |
|---|---|
| `url.canonical_host` | `https://YOUR-DOMAIN` (or `https://www.YOUR-DOMAIN`). Used in canonical tags, Open Graph tags and the sitemap. |
| `url.base_url` | Leave empty unless automatic detection is wrong (rare, for example behind some proxies). |
| `api.adapter`, `api.base_url` | Keep `local` until the NESVRA backend is live. Then set `http` and the API origin without the version, for example `https://api.YOUR-DOMAIN`. |
| `access.mode` | `walkthrough` for review and training; `live` once the identity service is connected (see `docs/DASHBOARD-ACCESS-GUIDE.md`). |
| `seo.indexing` | `true` to let search engines index public pages; `false` keeps the whole site out of search results (use for staging copies). |
| `seo.twitter_site` | Your X (Twitter) handle, only if the account is verified as yours. |
| `company.*` | Verified legal name, registration, address, support, sales and press contacts, and verified social profile links. Empty values are hidden everywhere. |
| `apps.*` | App store and APK links once real listings exist. |

**Secrets (environment variables).** Social sign-in credentials are read from the server environment, never from files in the web root:

| Variable | Purpose |
|---|---|
| `NESVRA_GOOGLE_CLIENT_ID`, `NESVRA_GOOGLE_CLIENT_SECRET` | Google sign-in |
| `NESVRA_FACEBOOK_APP_ID`, `NESVRA_FACEBOOK_APP_SECRET` | Facebook sign-in |

Set them in **Setup PHP App** (if your host offers it) or ask your host to add them to the virtual host. The provider callback URLs to register are in `docs/AUTHENTICATION-AND-SECURITY.md`.

## 7. HTTPS

1. **SSL/TLS Status**: run AutoSSL for the domain and any `www` alias.
2. Force HTTPS by adding these lines to `.htaccess` directly after `RewriteEngine On`:

```apache
RewriteCond %{HTTPS} !=on
RewriteCond %{HTTP:X-Forwarded-Proto} !=https
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

3. Once HTTPS works, the site sends `Strict-Transport-Security` automatically. Do not add HSTS before the certificate is valid for every name you serve.

## 8. Search engines, sitemap and PWA

- `/robots.txt` and `/sitemap.xml` are generated from the route registry and `seo.indexing`. Workspaces, account, checkout and authentication pages are excluded and also send `noindex` and `no-store`.
- Submit `https://YOUR-DOMAIN/sitemap.xml` in Google Search Console and Bing Webmaster Tools after go-live.
- The progressive web app (install prompt, offline page) works only over HTTPS. The service worker updates itself on the next visit after an update; it never stores private pages.

## 9. Verify the installation

Open each address and compare.

| Address | Expected |
|---|---|
| `/` | Home page with header, mega menus and hero |
| `/esim`, `/gift-cards`, `/travel` | Sales pages |
| `/login` | Sign-in page |
| `/workspaces` | The eight workspaces |
| `/admin` | Administration overview |
| `/robots.txt` | Rules listing private paths and the sitemap address |
| `/sitemap.xml` | XML sitemap index |
| `/core/config.php` | **403 Forbidden** |
| `/docs/CPANEL-INSTALLATION-GUIDE.md` | **403 Forbidden** |
| `/README.md` | **403 Forbidden** |
| `/this-page-does-not-exist` | NESVRA "page not found" page with status 404 |

Then check headers in the browser developer tools (Network tab) on `/admin`: `Cache-Control: no-store, private, max-age=0`, `X-Robots-Tag: noindex, nofollow` and a `Content-Security-Policy` containing `script-src 'self'`.

## 10. Rollback

1. In File Manager, delete or rename the installation folder's contents (keep the folder).
2. Upload the backup ZIP from section 2 and extract it in place.
3. Ask users to reload twice if they still see the newer version; the service worker switches back on the next visit.

## 11. Troubleshooting

| Symptom | Cause and fix |
|---|---|
| Every page except home returns 404 | `.htaccess` missing (hidden files not shown when moving) or `mod_rewrite` off. Upload `.htaccess` again, set `RewriteBase`, or set `pretty_urls` to `false`. |
| "NESVRA requires PHP 8.1 or newer" | Change the PHP version in MultiPHP Manager. |
| 500 Internal Server Error straight after upload | A directive the host does not allow. Comment out `Options -Indexes`, retry, then check **Errors** in cPanel. |
| Unstyled pages | `assets` folder incomplete, or `url.base_url` set wrongly. Clear `base_url`. |
| `/core/config.php` displays or downloads | The server ignores `.htaccess`. Ask the host to enable `AllowOverride All`, or move `core` above the web root and update `NESVRA_APP` in `index.php`. |
| Sign-in says it is unavailable | `access.mode` is `live` but the API is not reachable. Check `api.base_url`, or use `walkthrough`. |
| Old pages after an update | Reload twice, or clear site data for the domain. |
