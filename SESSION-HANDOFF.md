# Session handoff

Saved 4 Nov 2026. No application code has been changed for these findings. Continue from this file.

## Where things stand

1. A source review of the Laravel CMS and public site is recorded in `SECURITY-FINDINGS.md`. Ten findings: 3 high, 5 medium, 2 low.
2. Finding 1 has application-level fail-closed changes and regression tests. OpenShift proxy configuration and trusted source ranges still need to be verified before deployment.
3. The repository has no Route, IngressController, or NetworkPolicy. Do not guess OpenShift router IP addresses or CIDR ranges.
4. Do not change database, session, EFS, or deployment settings as part of finding 1.

## Next step

Identify the internal router source IP/CIDR seen by the application, set `TRUSTED_PROXIES` to that explicit value, and verify the OpenShift forwarded-header policy before deployment. Leave findings 2–10 unchanged until asked.

## Finding 1: proxy trust

Wildcard proxy trust previously accepted forwarded headers from any connecting peer. The app now rejects wildcard trust and defaults to trusting no proxies. `EnforceHttpsAndSecurityHeaders` uses `$request->isSecure()`, and `AppServiceProvider` already forces production URL generation to `APP_URL`. The remaining deployment risk is that OpenShift edge TLS may cause redirect loops, and IP rate limits may group visitors under the router IP, until the app trusts the correct internal router source IP/CIDR. The public ingress IP is not needed; use the router address as seen by the application.

### Application changes implemented

```php
<?php

$proxies = env('TRUSTED_PROXIES');

if (is_string($proxies) && trim($proxies) !== '') {
    $proxies = array_values(array_filter(
        array_map('trim', explode(',', $proxies)),
        static fn (string $proxy): bool => $proxy !== '',
    ));

    if (in_array('*', $proxies, true) || in_array('**', $proxies, true)) {
        throw new RuntimeException('TRUSTED_PROXIES must contain explicit proxy IP addresses or CIDR ranges.');
    }
} else {
    $proxies = null;
}

return [
    'proxies' => $proxies ?: null,
];
```

The config rejects `*`/`**` and treats an empty `TRUSTED_PROXIES` as trusting no proxies. `bootstrap/app.php` reads the config without hard-coding a proxy address. `EnforceHttpsAndSecurityHeaders` uses `$request->isSecure()`, and `AppServiceProvider` already forces production URL generation to `APP_URL`. `.env.example` documents the empty fail-closed default.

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

### Regression tests implemented

`tests/Feature/SecurityHeadersTest.php` covers the no-proxy default ignoring spoofed forwarded HTTPS, trusted-proxy HTTPS recognition, untrusted forwarded client IP/host, and rejection of wildcard proxy configuration. The suite also retains production HTTP redirect and URL host checks.

After deploy, with the router on `replace` and `TRUSTED_PROXIES` set to the observed router source: the public HTTPS route loads, the session cookie is `Secure`, and a canary `X-Forwarded-For` plus `X-Forwarded-Proto: http` does not change the scheme or client IP.

## Findings still open

| Item | Severity | Status |
|---|---|---|
| 1. Trusted proxies | High | App hardened; trusted OpenShift router range and forwarded-header policy still need deployment verification. |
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
