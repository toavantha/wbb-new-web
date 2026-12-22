<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectLegacyPublicUrls
{
    /**
     * Send the previous unprefixed public addresses to their English addresses.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            return $next($request);
        }

        $path = ltrim($request->getPathInfo(), '/');

        if ($path === '' || $this->hasLanguagePrefix($path) || ! $this->isLegacyPublicPath($path)) {
            return $next($request);
        }

        $target = '/en/'.$path;
        $query = $request->getQueryString();

        if (is_string($query) && $query !== '') {
            $target .= '?'.$query;
        }

        return redirect($target, 301);
    }

    private function hasLanguagePrefix(string $path): bool
    {
        return preg_match('#^(?:en|si|ta)(?:/|$)#', $path) === 1;
    }

    private function isLegacyPublicPath(string $path): bool
    {
        return preg_match(
            '#^(?:about|employees|schemes|publications|faq|social-registry|rti|media|events|newsletters|videos|careers|procurements|contract-awards|contact|search|privacy-policy|copyright-notice|disclaimer)(?:/|$)#',
            $path
        ) === 1;
    }
}
