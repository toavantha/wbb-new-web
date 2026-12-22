# Security findings

Static review of the Laravel CMS and public site on 4 Nov 2026. This was a source review, not a live penetration test.

Fix the three high findings first. Each item has a status checkbox for follow-up.

## High

### 1. Every proxy is trusted

- Status: open, reviewed, not implemented
- Location: `bootstrap/app.php:18`
- Continuation: `SESSION-HANDOFF.md`
- Impact: `trustProxies(at: '*')` on Laravel 12.70.2 trusts the direct TCP peer (`REMOTE_ADDR`), then accepts `X-Forwarded-For`, `X-Forwarded-Host`, `X-Forwarded-Port`, and `X-Forwarded-Proto` from that peer. A direct connection to the pod or Service can choose the client IP used by the login, registration, contact, and verification rate limits. `EnforceHttpsAndSecurityHeaders` also treats a raw `X-Forwarded-Proto: https` as secure. Signed URLs follow the request host because `APP_URL` is not forced. Through the OpenShift router’s default `append` policy, Symfony still keeps the client address the router appended; `if-none` and direct access are the cases that honor a client-supplied address.
- Fix: Proposed and waiting for approval. Remove `at: '*'`, read explicit IPs or CIDRs from `TRUSTED_PROXIES` via `config('trustedproxy.proxies')`, reject `*`, use `$request->isSecure()` only, and force production URLs to `APP_URL`. Do not invent router addresses. Set the OpenShift forwarded-header policy to `Replace` and confirm it in the generated HAProxy config before deploying.

### 2. Unpinned third-party scripts on the CMS login page

- Status: open
- Location: `resources/views/layouts/frontend.blade.php:24`
- Also: `resources/views/layouts/admin.blade.php`, `resources/views/admin/auth/login.blade.php`, `resources/views/admin/auth/register.blade.php`, `resources/js/app.js` (Conferbot), `app/Http/Middleware/EnforceHttpsAndSecurityHeaders.php`
- Impact: Public pages, the admin layout, and the login and registration pages load `https://unpkg.com/lucide@latest` with no version pin and no integrity check. Public pages also inject `https://cdn.conferbot.com/dist/v1/widget.min.js`. The content security policy allows the whole `unpkg.com` origin, plus Conferbot, and it allows inline event handlers. A compromise or substitution of either script runs in the origin of the CMS, including on the sign-in page.
- Fix: Ship Lucide from the Vite build, the same way fonts are already local. Pin Conferbot to a reviewed file and add an integrity attribute, or drop it if it is unused. Remove `script-src-attr 'unsafe-inline'` and drop unused script hosts from the policy in `EnforceHttpsAndSecurityHeaders`.

### 3. Unpublishing a document does not take the file offline

- Status: open
- Location: `config/filesystems.php:41`
- Also: publication, download, procurement, and career upload controllers store files with `store(..., 'public')`. Public download checks are in `app/Http/Controllers/PublicationController.php` and `app/Http/Controllers/ProcurementController.php` (`is_active || auth()->check()`).
- Impact: Publications, downloads, procurements, careers, news photos, and staff photos are stored on the public disk, which is exposed at `/storage` when the storage link exists. Download controllers return 404 for inactive records, but that check never runs for a direct `/storage` URL. Deactivating a circular, tender, or vacancy leaves the file readable by anyone who already has the path. Inactive publications and procurements are also served to any browser that still holds a CMS session, and those public routes do not apply the 10-minute CMS idle timeout.
- Fix: Store non-public and not-yet-published files on the local disk and serve them only through the download controllers. Delete or move the file when a record is deactivated. Drop the `auth()->check()` exception on public download routes, or put those routes behind the same session timeout as the CMS.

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

### 6. CMS passwords are short, and lockout is only an IP limit

- Status: open
- Location: `app/Http/Controllers/Admin/AuthController.php:74`
- Also: `app/Http/Controllers/Admin/PasswordController.php`, `app/Http/Controllers/Admin/UserRegistrationController.php`
- Impact: Registration, password change, and temporary passwords accept any 8-character string. There is no breach check, and no per-account lockout. The seed admin requires 12 characters, but later passwords do not. With the proxy trust issue above, the 5-per-minute login limit is not a reliable backstop.
- Fix: Use a longer password rule with mixed characters and an uncompromised-password check for CMS accounts. Add a per-account lockout that does not depend on the client IP.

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

- Status: open
- Location: `app/Models/User.php:22`
- Impact: `role`, `is_approved`, and `must_change_password` are fillable. The registration action overwrites `role` and `is_approved` after validation, so a registration request cannot set them today. A later `create()` or `update()` that passes request data through would be able to.
- Fix: Remove `role`, `is_approved`, and `must_change_password` from `$fillable` and set them only with `forceFill` in the admin actions that are allowed to change them.

### 10. Database sessions are stored unencrypted

- Status: open
- Location: `config/session.php:50`
- Impact: `SESSION_ENCRYPT` is false, and the session driver is the database. Anyone who can read the `sessions` table can read the session payload, including the authenticated user id. The cookie itself is HttpOnly, and it is marked Secure when `APP_ENV` is production.
- Fix: Set `SESSION_ENCRYPT` to true in deployed environments. Keep the cookie Secure there.

## Controls that already hold

- Login requires an approved, verified account and regenerates the session.
- CMS routes use a 10-minute idle timeout.
- Email verification links are signed, and the hash is compared with `hash_equals`.
- Forms include CSRF tokens, and Blade escapes CMS and contact text.
- Search uses bound parameters and escapes `LIKE` wildcards.
- Uploads are limited by MIME type and extension, and SVG is not accepted.
- Legacy publication redirects stay on `https://wbb.gov.lk` and `https://www.wbb.gov.lk`.
- The contact map URL must be an https Google Maps place link.
- Password changes require the current password.
- The last approved administrator cannot be removed or demoted, and a user cannot remove their own access.
- Outside the local environment the response also sets Content-Security-Policy, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, and HSTS on HTTPS.
