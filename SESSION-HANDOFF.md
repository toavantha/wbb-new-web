# Session handoff

Saved 4 Nov 2026. No application code has been changed for these findings. Continue from this file.

## Where things stand

1. A source review of the Laravel CMS and public site is recorded in `SECURITY-FINDINGS.md`. Ten findings: 3 high, 5 medium, 2 low. None are fixed.
2. Finding 1 was reviewed in detail against Laravel 12.70.2 and the OpenShift HAProxy router. The proposal below is waiting for approval before implementation.
3. The repository has no Route, IngressController, or NetworkPolicy. Do not guess OpenShift router IP addresses or CIDR ranges.
4. Do not change database, session, EFS, or deployment settings as part of finding 1.

## Next step

Implement finding 1 only after the proposal in this file is accepted. Leave findings 2–10 unchanged until asked.

## Finding 1 proposal

`trustProxies(at: '*')` in `bootstrap/app.php` marks `REMOTE_ADDR` as the trusted proxy. Forwarded headers are accepted from whoever opens that connection. Symfony drops trusted proxies from the right of `X-Forwarded-For`, so the OpenShift router’s default `append` mode still yields the address the router added. Direct access to the pod or Service, and the router `if-none` mode, honor a client-supplied address. `EnforceHttpsAndSecurityHeaders` also reads the raw `X-Forwarded-Proto` header. Signed URLs use the request root; `URL::forceRootUrl()` is not set. The production session cookie is already `Secure` because `APP_ENV` is `production`.

### Application changes to make

Add `config/trustedproxy.php`:

```php
<?php

$proxies = env('TRUSTED_PROXIES');

if ($proxies === '*' || $proxies === '**') {
    throw new RuntimeException('TRUSTED_PROXIES must list explicit IP addresses or CIDR ranges.');
}

return [
    'proxies' => filled($proxies) ? $proxies : null,
];
```

In `bootstrap/app.php`, remove `at: '*'` and keep these headers:

```php
$middleware->trustProxies(
    headers: Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_HOST
        | Request::HEADER_X_FORWARDED_PORT
        | Request::HEADER_X_FORWARDED_PROTO,
);
```

Laravel already uses `config('trustedproxy.proxies')` when no `at` list is passed. An empty `TRUSTED_PROXIES` trusts nobody.

In `EnforceHttpsAndSecurityHeaders`, set `$isReallySecure` from `$request->isSecure()` only. Keep redirecting to `config('app.url')` when that value is set.

In production, `AppServiceProvider` should call `URL::forceRootUrl(config('app.url'))` and, when `APP_URL` is https, `URL::forceScheme('https')`.

Add `TRUSTED_PROXIES=` to `.env.example`. The value is a comma-separated list of observed router source addresses or CIDRs. Leave it empty until those addresses are observed on the cluster.

### OpenShift checks before deploy

```text
oc get ingresscontroller default -n openshift-ingress-operator -o jsonpath="{.spec.httpHeaders.forwardedHeaderPolicy}{'\n'}"
oc get route -n <app-namespace> -o jsonpath="{range .items[*]}{.metadata.name}{'\t'}{.metadata.annotations['haproxy\.router\.openshift\.io/set-forwarded-headers']}{'\n'}{end}"
oc -n openshift-ingress rsh deploy/router-default grep -n "X-Forwarded-" /var/lib/haproxy/conf/haproxy.config
```

The current router template defaults `ROUTER_SET_FORWARDED_HEADERS` to `append`. `replace` is in effect only when the generated config contains `http-request set-header X-Forwarded-For` and `http-request set-header X-Forwarded-Proto`. `append` shows `option forwardfor` and `http-request add-header X-Forwarded-Proto`.

Cluster settings, not repo files:

- Set `spec.httpHeaders.forwardedHeaderPolicy: Replace`, or annotate the route with `haproxy.router.openshift.io/set-forwarded-headers: replace`.
- Use edge or reencrypt termination. Passthrough cannot write these headers.
- Set `APP_URL` to the public https route.
- Allow app ingress only from the same sources placed in `TRUSTED_PROXIES`.

An empty `TRUSTED_PROXIES` behind edge TLS redirects forever, because the pod sees HTTP and the router connects over HTTP again.

### Tests to add

Extend `tests/Feature/SecurityHeadersTest.php`:

- Production HTTP with no forwarded headers still returns 301 to the `APP_URL` host.
- `X-Forwarded-Proto: https` from an address outside `TRUSTED_PROXIES` still returns 301 and does not set HSTS.
- The same header from an address inside `TRUSTED_PROXIES` returns 200 and sets HSTS.
- `X-Forwarded-For: 203.0.113.50` from an untrusted peer leaves the rate-limit key as `REMOTE_ADDR`.
- A signed verification URL generated with `X-Forwarded-Host: evil.example` uses the `APP_URL` host.
- `TRUSTED_PROXIES=*` fails while the config file loads.

After deploy, with the router on `replace` and `TRUSTED_PROXIES` set to the observed router source: the public HTTPS route loads, the session cookie is `Secure`, and a canary `X-Forwarded-For` plus `X-Forwarded-Proto: http` does not change the scheme or client IP.

## Findings still open

| Item | Severity | Status |
|---|---|---|
| 1. Trusted proxies | High | Reviewed. Proposal in this file. Not implemented. |
| 2. Unpinned unpkg and Conferbot scripts | High | Open |
| 3. Public disk leaves unpublished files online | High | Open |
| 4. Locale switch follows an external Referer | Medium | Open |
| 5. Editors can read and delete citizen inquiries | Medium | Open |
| 6. Short CMS passwords and IP-only lockout | Medium | Open |
| 7. Turnstile always-pass test keys | Medium | Open |
| 8. Email change leaves the account verified | Medium | Open |
| 9. Role and approval are mass-assignable | Low | Open |
| 10. Database sessions are unencrypted | Low | Open |

Details, locations, and the original fixes are in `SECURITY-FINDINGS.md`.
