# Security findings

Static review of the Laravel CMS and public site on 4 Nov 2026, supplemented by targeted production-mode checks on 23 Dec 2026. This was not a full live penetration test.

Local SRI and cross-domain-script scans may flag Vite HMR assets served from `http://127.0.0.1:5173` (`@vite/client` and the app bundle). These development-server URLs are replaced by app-origin compiled assets in production; scan compiled production assets separately.

Fix the three high findings first. Each item has a status checkbox for follow-up.

## High

### 1. Every proxy is trusted

- Status: application code hardened; OpenShift proxy configuration still pending
- Location: `config/trustedproxy.php`, `bootstrap/app.php`
- Continuation: `SESSION-HANDOFF.md`
- Impact: Wildcard trust accepts forwarded headers from any connecting peer. A peer can spoof the client IP used by IP-keyed rate limits or claim HTTPS with `X-Forwarded-Proto`. The application now trusts no proxies when `TRUSTED_PROXIES` is empty and rejects `*`/`**`; until the actual router source IP/CIDR is configured, edge-terminated HTTPS may redirect repeatedly and IP rate limits may group visitors under the router IP.
- Fix: The app now accepts only explicit proxy IPs or CIDRs from `TRUSTED_PROXIES`, and the HTTPS middleware uses `$request->isSecure()`. Production URL generation is already forced to `APP_URL`. Before deployment, set the OpenShift forwarded-header policy to `Replace`, confirm it in the generated HAProxy config, and populate `TRUSTED_PROXIES` with the router source IP/CIDRs observed by the app. Do not guess addresses.

### 2. Unpinned third-party scripts on the CMS login page

- Status: open
- Location: `resources/views/layouts/frontend.blade.php:24`
- Also: `resources/views/layouts/admin.blade.php`, `resources/views/admin/auth/login.blade.php`, `resources/views/admin/auth/register.blade.php`, `resources/js/app.js` (Conferbot), `app/Http/Middleware/EnforceHttpsAndSecurityHeaders.php`
- Impact: Public pages, the admin layout, and the login and registration pages load `https://unpkg.com/lucide@latest` with no version pin and no integrity check. Public pages also inject `https://cdn.conferbot.com/dist/v1/widget.min.js`. The content security policy allows the whole `unpkg.com` origin, plus Conferbot, and it allows inline event handlers. A compromise or substitution of either script runs in the origin of the CMS, including on the sign-in page.
- Fix: Ship Lucide from the Vite build, the same way fonts are already local. Pin Conferbot to a reviewed file and add an integrity attribute, or drop it if it is unused. Remove `script-src-attr 'unsafe-inline'` and drop unused script hosts from the policy in `EnforceHttpsAndSecurityHeaders`.

### 3. Public-disk files can bypass publication checks

- Status: open; direct access to files remaining on the public disk is still possible
- Location: `config/filesystems.php:41`
- Also: the `public` disk is exposed at `/storage` when the storage link exists. Publication and procurement endpoints reject inactive records and return 404 for unavailable files; career document downloads reject inactive careers and return 404 when a requested document is unavailable.
- Impact: Controller-level `is_active`/publication checks return 404, but cannot protect files that remain on the public disk and are requested directly through a known `/storage` URL. Legacy or still-public files may remain accessible after their records are deactivated.
- Fix: Keep non-public and unpublished files off the public disk, migrate any legacy files that should not be public, and serve them only through the checked endpoints. Use the public disk only for assets intended to be public.

## Medium

### 4. Language switch follows an external Referer

- Status: open
- Location: `app/Http/Controllers/LocaleController.php:19`
- Impact: `GET /locale/{lang}` stores the locale and then calls `redirect()->back()`. Laravel's previous URL uses the Referer header when one is present, and an absolute URL is returned unchanged. A link on another site can send a visitor to this app and immediately bounce them to an external address, with the Welfare Benefits Board host as the redirecting site.
- Fix: Redirect only to a same-origin path. If the previous URL is missing or belongs to another host, send the visitor to the home page.

### 5. Every approved editor can read and delete citizen inquiries

- Status: open
- Location: `routes/web.php:134`
- Impact: News, documents, careers, procurements, and the contact inbox sit behind `auth` only. The `manage-cms-users` gate covers user administration and a few settings pages, not citizen messages. Those messages store name, email, phone, and free text. Registration is public, so one approval turns a self-registered editor into someone who can read that inbox and delete the records.
- Fix: Put citizen inquiries behind an explicit permission, separate from content editing. Keep self-registration if you need it, and treat approval as granting only the content role you intend.

### 6. CMS login lockout is only an IP limit

- Status: password policy implemented; per-account lockout still open
- Location: `app/Http/Controllers/Admin/AuthController.php`
- Also: `app/Http/Controllers/Admin/PasswordController.php`, `app/Http/Controllers/Admin/UserRegistrationController.php`
- Impact: The 5-per-minute login limit is IP-keyed and is not a reliable backstop if client IP forwarding is misconfigured. Password creation and reset now require at least 12 characters, mixed case, a number, and a symbol, and reject passwords found in known breaches. There is still no per-account lockout.
- Fix: Add a per-account lockout that does not depend on the client IP.

### 7. Contact captcha is the Cloudflare test key that always passes

- Status: open
- Location: `.env.example:73`
- Also: the local `.env` uses the same Cloudflare Turnstile test keys.
- Impact: Those documented test keys make siteverify succeed for any token. The contact form then relies on the 5-per-minute IP limit, which the proxy setting can undermine. Copying this example into production would leave the form open to scripted submissions.
- Fix: Replace the test keys with a real Turnstile site key and secret before any shared or production deploy. Fail closed when the keys are missing, which the form already does, and do not ship the always-pass pair in the example used for deployment.

### 8. Changing a CMS email leaves the account verified

- Status: open
- Location: `app/Http/Controllers/Admin/UserRegistrationController.php:62`
- Impact: An administrator can set a new email on an approved user and `email_verified_at` stays set. The account remains able to sign in for an address that never received a verification link. That breaks the same check login uses to require a verified email.
- Fix: Clear `email_verified_at` when the email changes and send a new verification message. Block sign-in until that address is confirmed.

## Low

### 9. Role and approval are mass-assignable

- Status: implemented
- Location: `app/Models/User.php`
- Impact: None known. Privileged account attributes are excluded from mass assignment and are set explicitly by trusted registration, admin-management, password, and seeding flows.
- Fix: Keep privileged account assignments explicit and restricted to validated, authorized code paths.

### 10. Database sessions are stored unencrypted

- Status: application defaults hardened; deployment overrides still need verification
- Location: `.env`, `.env.example`, `config/session.php`
- Impact: If a deployment explicitly sets `SESSION_ENCRYPT=false`, database session payloads, including authenticated user ids, remain readable to anyone who can read the `sessions` table. The cookie itself is HttpOnly and is marked Secure when `APP_ENV` is production.
- Fix: Keep `SESSION_ENCRYPT=true` in deployed environments and verify no deployment-level override disables it. Enabling encryption may invalidate existing unencrypted sessions, requiring users to sign in again.

## Controls that already hold

- Login requires an approved, verified account and regenerates the session.
- CMS routes use a 10-minute idle timeout.
- Email verification links are signed, and the hash is compared with `hash_equals`.
- Forms include CSRF tokens, and Blade escapes CMS and contact text.
- Search `whereRaw` clauses use fixed, grammar-wrapped column names and bound values; `LIKE` wildcards are escaped. The remaining raw `whereRaw` condition is the constant `0 = 1`.
- The sole raw Blade echo applies `e()` before `nl2br`; video playlist JSON uses `JSON_HEX_*` flags in an escaped data attribute.
- Uploads are limited by MIME type and extension, and SVG is not accepted.
- Legacy publication redirects stay on `https://wbb.gov.lk` and `https://www.wbb.gov.lk`.
- The contact map URL must be an https Google Maps place link.
- Password changes require the current password.
- The last approved administrator cannot be removed or demoted, and a user cannot remove their own access.
- Unauthenticated requests to `/admin` and `/admin/files/<traversal>` redirect to login; admin file streaming validates safe paths and database ownership/active status. This does not address direct public `/storage` URLs in Finding 3.
- Laravel responses remove PHP's `X-Powered-By` header and set `X-Content-Type-Options: nosniff`; Apache's public-directory configuration also applies `nosniff` to directly served static files. The PHP development server bypasses `.htaccess` for existing files, so local static-asset scans do not verify this Apache setting.
- CSP is enabled in local development by default with the fixed Vite origin allowed; CSP source and port wildcards have been removed. In production-mode checks, `Host: evil.example` is rejected with 400, and the generic 404 page exposes no stack trace with `APP_DEBUG=false`. HTTPS responses include Content-Security-Policy, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, and HSTS; the session cookie is `Secure`, `HttpOnly`, and `SameSite=Lax`. Admin and search responses also include `X-Robots-Tag: noindex, nofollow`.
- Frontend accessibility preferences run from the Vite bundle, and video playlist data is provided through an escaped data attribute rather than an inline script.
