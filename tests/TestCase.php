<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\Request;

abstract class TestCase extends BaseTestCase
{
    protected bool $rewritePublicLanguageUrls = true;

    protected function tearDown(): void
    {
        try {
            parent::tearDown();
        } finally {
            Request::setTrustedHosts([]);
        }
    }

    /**
     * Public pages live under /en, /si, and /ta. Tests that still request the
     * older unprefixed address, or a session language, are sent to that address.
     */
    protected function prepareUrlForRequest($uri)
    {
        $uri = parent::prepareUrlForRequest($uri);

        if (! $this->rewritePublicLanguageUrls) {
            return $uri;
        }

        $parts = parse_url($uri);

        if (! is_array($parts)) {
            return $uri;
        }

        $path = $parts['path'] ?? '/';

        if (! $this->isPublicLanguagePath($path)) {
            return $uri;
        }

        $locale = $this->app->bound('session') ? $this->app['session']->get('locale') : null;
        $locale = in_array($locale, ['en', 'si', 'ta'], true) ? $locale : 'en';

        if (preg_match('#^/(?:en|si|ta)(?=/|$)#', $path) === 1) {
            $path = preg_replace('#^/(?:en|si|ta)#', '/'.$locale, $path, 1) ?? $path;
        } else {
            $path = '/'.$locale.($path === '/' ? '' : $path);
        }

        $rebuilt = ($parts['scheme'] ?? 'http').'://'.($parts['host'] ?? 'localhost');

        if (isset($parts['port'])) {
            $rebuilt .= ':'.$parts['port'];
        }

        $rebuilt .= $path;

        if (isset($parts['query'])) {
            $rebuilt .= '?'.$parts['query'];
        }

        if (isset($parts['fragment'])) {
            $rebuilt .= '#'.$parts['fragment'];
        }

        return $rebuilt;
    }

    private function isPublicLanguagePath(string $path): bool
    {
        if (preg_match('#^/(?:en|si|ta)(?:/|$)#', $path) === 1) {
            return true;
        }

        return $path === '/' || preg_match(
            '#^/(?:about|employees|schemes|publications|faq|social-registry|rti|media|events|newsletters|videos|careers|procurements|contract-awards|contact|search|privacy-policy|copyright-notice|disclaimer)(?:/|$)#',
            $path
        ) === 1;
    }
}
