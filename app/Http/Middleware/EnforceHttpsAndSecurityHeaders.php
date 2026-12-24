<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceHttpsAndSecurityHeaders
{
    public const CONTENT_SECURITY_POLICY =
        "default-src 'self'; ".
        "base-uri 'self'; ".
        "object-src 'none'; ".
        "frame-ancestors 'self'; ".
        "form-action 'self'; ".
        "script-src 'self' https://challenges.cloudflare.com https://maps.googleapis.com; ".
        "style-src 'self' https://fonts.googleapis.com https://maps.googleapis.com; ".
        "style-src-elem 'self' 'unsafe-inline' https://fonts.googleapis.com https://maps.googleapis.com; ".
        "style-src-attr 'unsafe-inline'; ".
        "font-src 'self' https://fonts.gstatic.com data:; ".
        "img-src 'self' data: blob: https://wbb.gov.lk https://www.wbb.gov.lk https://maps.googleapis.com https://maps.google.com https://www.google.com https://maps.gstatic.com https://challenges.cloudflare.com https://api-v2.conferbot.com https://www.conferbot.com https://prd.media.cdn.conferbot.com https://i.ytimg.com; ".
        "connect-src 'self' https://challenges.cloudflare.com https://maps.googleapis.com https://maps.gstatic.com https://wdt.conferbot.com https://api-v2.conferbot.com https://prd.media.cdn.conferbot.com wss://wdt.conferbot.com; ".
        "frame-src 'self' https://challenges.cloudflare.com https://www.google.com https://www.openstreetmap.org https://www.conferbot.com https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com https://www.dailymotion.com https://geo.dailymotion.com; ".
        "media-src 'self' blob: https:; ".
        "worker-src 'self' blob:; ".
        'upgrade-insecure-requests';

    public const ADMIN_CONTENT_SECURITY_POLICY =
        "default-src 'self'; ".
        "base-uri 'self'; ".
        "object-src 'none'; ".
        "frame-ancestors 'none'; ".
        "form-action 'self'; ".
        "script-src 'self'; ".
        "style-src 'self' 'unsafe-inline'; ".
        "style-src-elem 'self' 'unsafe-inline'; ".
        "font-src 'self' data:; ".
        "img-src 'self' data: blob: https://wbb.gov.lk https://www.wbb.gov.lk; ".
        "connect-src 'self'; ".
        "frame-src 'none'; ".
        "worker-src 'self' blob:; ".
        'upgrade-insecure-requests';

    private const CSP_STYLE_REPORT_ONLY =
        "style-src 'self' https://fonts.googleapis.com https://maps.googleapis.com; ".
        "style-src-elem 'self' 'unsafe-inline' https://fonts.googleapis.com https://maps.googleapis.com; ".
        "style-src-attr 'unsafe-inline'";

    private const CSP_TRUSTED_TYPES_REPORT_ONLY = "require-trusted-types-for 'script'";

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        header_remove('X-Powered-By');

        if (app()->isLocal() && $request->getHost() === 'localhost') {
            // This Turnstile site key accepts 127.0.0.1 and rejects localhost.
            $port = $request->getPort();
            $authority = '127.0.0.1'.(in_array($port, [80, 443], true) ? '' : ':'.$port);

            return redirect()->away($request->getScheme().'://'.$authority.$request->getRequestUri());
        }

        $isProduction = app()->isProduction();

        // 🚀 Cloud-Safe Verification: Honors secure OpenShift proxy router parameters
        $isReallySecure = $request->isSecure();

        if ($isProduction && ! $isReallySecure) {
            // Fall back gracefully to the actual request host if config('app.url') resolves poorly
            $baseUrl = config('app.url');
            if (empty($baseUrl) || str_contains($baseUrl, 'localhost')) {
                $baseUrl = 'https://'.$request->getHttpHost();
            }

            $secureBaseUrl = preg_replace('/^http:/i', 'https:', rtrim((string) $baseUrl, '/'));
            $securePath = '/'.ltrim($request->getPathInfo(), '/');
            $queryString = $request->getQueryString();

            if ($queryString !== null) {
                $securePath .= '?'.$queryString;
            }

            return redirect()->to($secureBaseUrl.$securePath, 301);
        }

        $response = $next($request);

        $isAdminRequest = $request->is('admin', 'admin/*');
        $shouldApplyCsp = ! app()->isLocal() || (bool) config('cms.enable_csp_in_local', false);

        if ($shouldApplyCsp) {
            $reportEndpoint = route('csp-reports');
            $response->headers->set('Reporting-Endpoints', 'csp="'.$reportEndpoint.'"');

            if ($isAdminRequest) {
                $response->headers->set(
                    'Content-Security-Policy',
                    $this->withCspReporting($this->contentSecurityPolicy(isAdminRequest: true), $reportEndpoint)
                );
                $response->headers->set(
                    'Content-Security-Policy-Report-Only',
                    $this->withCspReporting(self::CSP_TRUSTED_TYPES_REPORT_ONLY, $reportEndpoint)
                );
            } else {
                $response->headers->set(
                    'Content-Security-Policy',
                    $this->withCspReporting($this->contentSecurityPolicy(isAdminRequest: false), $reportEndpoint)
                );
                $reportOnlyPolicy = self::CSP_TRUSTED_TYPES_REPORT_ONLY;

                if (! app()->isLocal()) {
                    // Temporary diagnostic policy for public frontend; does not block styles.
                    $reportOnlyPolicy = self::CSP_STYLE_REPORT_ONLY.'; '.self::CSP_TRUSTED_TYPES_REPORT_ONLY;
                }

                $response->headers->set(
                    'Content-Security-Policy-Report-Only',
                    $this->withCspReporting($reportOnlyPolicy, $reportEndpoint)
                );
            }
        }

        if ($request->routeIs('rti.file') && $response->headers->has('Content-Security-Policy')) {
            $policy = $response->headers->get('Content-Security-Policy');

            if (is_string($policy)) {
                $response->headers->set(
                    'Content-Security-Policy',
                    str_replace("object-src 'none'", "object-src 'self'", $policy),
                );
            }
        }

        $response->headers->set('X-Frame-Options', $isAdminRequest ? 'DENY' : 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        if ($isAdminRequest || $request->routeIs('search')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if ($isProduction && $isReallySecure) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }

    /**
     * Resolve the policy for this request.
     *
     * Local development keeps every unsafe-inline directive and adds the Vite
     * dev server. upgrade-insecure-requests is omitted locally because it would
     * rewrite those http://localhost assets to HTTPS.
     */
    private function contentSecurityPolicy(bool $isAdminRequest): string
    {
        $policy = $isAdminRequest ? self::ADMIN_CONTENT_SECURITY_POLICY : self::CONTENT_SECURITY_POLICY;

        if (! app()->isLocal()) {
            return $policy;
        }

        return $this->withLocalDevelopmentSources($policy);
    }

    private function withCspReporting(string $policy, string $reportEndpoint): string
    {
        return $policy.'; report-to csp; report-uri '.$reportEndpoint;
    }

    private function withLocalDevelopmentSources(string $policy): string
    {
        $policy = str_replace(' upgrade-insecure-requests', '', $policy);
        $httpOrigins = 'http://127.0.0.1:5173 https://127.0.0.1:5173';
        $webSocketOrigins = 'ws://127.0.0.1:5173 wss://127.0.0.1:5173';

        foreach ([
            'script-src' => $httpOrigins,
            'style-src' => $httpOrigins,
            'style-src-elem' => $httpOrigins,
            'font-src' => $httpOrigins,
            'img-src' => $httpOrigins,
            'media-src' => $httpOrigins,
            'connect-src' => $httpOrigins.' '.$webSocketOrigins,
        ] as $directive => $sources) {
            $policy = $this->appendDirectiveSources($policy, $directive, $sources);
        }

        return $policy;
    }

    private function appendDirectiveSources(string $policy, string $directive, string $sources): string
    {
        $pattern = '/(^|; )('.preg_quote($directive, '/').') ([^;]*)/';

        if (preg_match($pattern, $policy, $matches) !== 1) {
            return $policy.'; '.$directive.' '.$sources;
        }

        $existingSources = $matches[3];
        $mergedSources = $existingSources;

        foreach (preg_split('/\s+/', trim($sources)) ?: [] as $source) {
            if (! str_contains(' '.$existingSources.' ', ' '.$source.' ')) {
                $mergedSources .= ' '.$source;
            }
        }

        if ($mergedSources === $existingSources) {
            return $policy;
        }

        $updatedPolicy = preg_replace($pattern, '$1$2 '.$mergedSources, $policy, 1);

        return is_string($updatedPolicy) ? $updatedPolicy : $policy;
    }
}
