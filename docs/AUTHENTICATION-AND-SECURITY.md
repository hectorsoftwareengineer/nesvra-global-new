# Authentication and security

Version 2.0.0, 7 December 2026. The backend is the authority for every rule here; the frontend mirrors the rules so people see the right step at the right time, and never relies on the browser for security decisions.

## 1. Access modes

| `access.mode` | Sign-in, registration and verification | Use |
|---|---|---|
| `walkthrough` (supplied) | Run against the local adapter. Well-formed details are accepted, no account is created, no email or SMS is sent. Any 6-digit code is accepted except `000000`, which is always treated as incorrect so error, attempt-count and lockout states can be reviewed. | Review, training, acceptance testing |
| `live` | Performed by the identity service through the `http` adapter. If the service is unreachable, sign-in says it is unavailable. | Production |

## 2. Screens and flows

| Flow | Route | Endpoint |
|---|---|---|
| Sign in (email and password, passkey, Google, Facebook) | `/login` | `auth.login`, `auth.passkeys.*`, `/auth/oauth/{provider}` |
| Register (name, email, country with flag, phone with dial code, password strength meter, consents) | `/register` | `auth.register` |
| Account type (personal, agent, merchant, corporate, developer, partner) | `/register/account-type` | `me.update` |
| Email and phone verification with resend timer | `/verify-email`, `/verify-phone` | `auth.verify`, `auth.code.resend` |
| 2-step verification at sign-in (authenticator app, email, SMS; trusted device) | `/two-factor` | `auth.verify` |
| Recovery code sign-in | `/two-factor/recovery` | `auth.recovery` |
| Forgot and reset password | `/forgot-password`, `/reset-password` | `auth.password.forgot`, `auth.password.reset` |
| Trusted devices and passkeys | `/security/devices` | `me.devices.revoke`, `auth.passkeys.*` |
| Link a social account to an existing account | `/auth/link` | `auth.oauth.link` |
| Session expired, account restricted, account closure | `/session-expired`, `/account/restricted`, `/account/close` | `me.close` |
| 2-step setup with QR code and recovery codes | `/app/security/two-factor` (and the equivalent page in every workspace) | `me.2fa.enable` |

All authentication pages send `Cache-Control: no-store` and `X-Robots-Tag: noindex`.

## 3. Verification policy (`security` in `core/config.php`)

| Setting | Value |
|---|---|
| Code length | 6 digits |
| Code lifetime | 300 seconds |
| Attempts before lockout | 5, then 15 minutes |
| Resend wait | 30 seconds |
| Trusted device | 30 days (skips the sign-in code only) |
| Methods | Authenticator app (TOTP), email code, SMS |

**Risk-based step-up.** These actions always ask for a code, even on a trusted device: withdrawal, transfer, payout, new beneficiary, wallet funding, virtual card actions, API key creation and rotation, password, email or phone change, 2-step changes, PIN change, account closure, role change, module change, provider change, security policy change, and revealing a delivered code. Markup marks them with `data-stepup="<action>"`; `NV.guard()` opens the verification dialog and calls `auth.stepup.verify`. The backend must enforce the same list.

**2-step setup.** The setup page generates a 160-bit secret in the browser, shows it as an `otpauth://` QR code (vendored qrcode-generator) and as text, asks for a code to confirm, and shows eight single-use recovery codes to download or print. In live access the secret is generated and stored by the identity service instead. Neither the secret nor the recovery codes are written to browser storage.

**Passkeys.** WebAuthn options come from `auth.passkeys.options`; binary fields are base64url-decoded, and the full attestation or assertion (client data, attestation object or authenticator data, signature, user handle, transports) is returned to `auth.passkeys.verify`. Without a server challenge the button says passkeys are not available.

## 4. Social sign-in (Google and Facebook)

Implemented in `core/lib/OAuth.php` as the OAuth 2.0 authorization code flow:

1. `/auth/oauth/{provider}` creates a random `state`, an OIDC `nonce` (Google) and a PKCE `code_verifier`, keeps them in the PHP session (at most five open attempts, ten-minute expiry) and redirects to the provider with the S256 code challenge.
2. `/auth/oauth/{provider}/callback` checks `state` (single use), exchanges the code with the verifier and client secret, checks the ID token `nonce` and `aud` (the backend verifies the signature again), fetches the profile and calls `auth.oauth.complete`.
3. The backend signs the person in, creates the account, or returns `account_exists`, which sends the person to `/auth/link` to confirm with their password before the accounts are linked.
4. Cancelled, expired, failed and unavailable attempts return to the sign-in page with a plain message. Nothing ever reports success unless the backend confirmed it.

**Configuration.** Set these as server environment variables (cPanel: **Setup PHP App** environment variables, or `SetEnv` in a non-public `.htaccess` above the web root), never in `core/config.php`:

| Variable | Value |
|---|---|
| `NESVRA_GOOGLE_CLIENT_ID`, `NESVRA_GOOGLE_CLIENT_SECRET` | From Google Cloud Console, OAuth client of type Web application |
| `NESVRA_FACEBOOK_APP_ID`, `NESVRA_FACEBOOK_APP_SECRET` | From Meta for Developers, Facebook Login |

Authorised redirect URIs: `https://YOUR-DOMAIN/auth/oauth/google/callback` and `https://YOUR-DOMAIN/auth/oauth/facebook/callback` (add the subfolder if installed in one). A provider becomes usable only when both variables are set, `api.adapter` is `http`, `api.base_url` is set and PHP has `curl`. In live access, unusable providers are hidden; in walkthrough access they are shown and return "not available".

## 5. Transport and headers

| Header | Value |
|---|---|
| Content-Security-Policy | `default-src 'self'; script-src 'self'; connect-src 'self'` plus the API origin when `api.adapter` is `http`; `frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'` plus the two OAuth providers |
| Strict-Transport-Security | `max-age=31536000; includeSubDomains`, sent only over HTTPS |
| Cross-Origin-Opener-Policy | `same-origin` |
| X-Content-Type-Options, X-Frame-Options, Referrer-Policy, Permissions-Policy | `nosniff`, `SAMEORIGIN`, `strict-origin-when-cross-origin`, camera, microphone, geolocation and payment off |
| Cache-Control on private pages | `no-store, private, max-age=0` with `X-Robots-Tag: noindex` for every workspace, account, authentication, checkout and order page |

## 6. Sessions, cookies and CSRF

- The PHP session (`nv_sid`) is used only for OAuth state and the CSRF token: HttpOnly, SameSite=Lax, Secure on HTTPS.
- With the `http` adapter the browser sends `credentials: 'include'`. If the backend sets an `XSRF-TOKEN` cookie, its value is returned in `X-XSRF-TOKEN` on every write; otherwise the page token is sent as `X-CSRF-Token`. Money movement and order creation carry an `Idempotency-Key`.
- Session tokens live only in cookies the backend sets as HttpOnly. The browser never stores them.

## 7. What is never stored in the browser

Passwords, one-time codes, recovery codes, TOTP secrets, card and bank details, identity documents, API secrets and session tokens. Form drafts skip any field whose name matches `NV.SENSITIVE` and every password and file input. Delivered codes are masked and revealed only through step-up and the backend.

## 8. Responsibilities of the backend

Password hashing (Argon2id), breached-password checks, rate limiting per account and IP, lockout, device fingerprint and risk scoring, step-up enforcement for the action list above, TOTP verification with drift window, recovery-code hashing and single use, WebAuthn verification, OAuth ID token signature checks and account linking rules, session rotation on privilege change, audit logging of every security event, and role-based access control with tenant isolation on every request.
