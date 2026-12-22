<?php

namespace App\Http\Controllers;

use App\Support\LocalizedUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;

class LocaleController extends Controller
{
    /**
     * Switch application language.
     */
    public function switch(Request $request, string $lang): RedirectResponse
    {
        $request->session()->put('locale', $lang);
        App::setLocale($lang);
        URL::defaults(['language' => $lang]);

        return new RedirectResponse($this->switchDestination($request, $lang));
    }

    private function switchDestination(Request $request, string $lang): string
    {
        $previous = $request->headers->get('referer');
        $previousPath = is_string($previous) ? $this->sameOriginPath($request, $previous) : null;
        $home = '/'.$lang;

        if ($previousPath === null) {
            return $home;
        }

        $localized = LocalizedUrl::fromUrl($previousPath, $lang);

        return $this->sameOriginPath($request, $localized) ?? $home;
    }

    /**
     * @return string|null A path on this request's origin, including its query and fragment.
     */
    private function sameOriginPath(Request $request, string $url): ?string
    {
        $parts = parse_url($url);

        if (! is_array($parts) || ! $this->belongsToRequestOrigin($request, $parts)) {
            return null;
        }

        $path = $parts['path'] ?? '/';

        if (! is_string($path) || preg_match('#^/(?!/)[A-Za-z0-9._~%/-]*$#', $path) !== 1 || str_contains($path, '//')) {
            return null;
        }

        if (isset($parts['query']) && is_string($parts['query']) && $parts['query'] !== '' && preg_match('/[\r\n]/', $parts['query']) !== 1) {
            $path .= '?'.$parts['query'];
        }

        if (isset($parts['fragment']) && is_string($parts['fragment']) && preg_match('#^[A-Za-z0-9._~%-]*$#', $parts['fragment']) === 1) {
            $path .= '#'.$parts['fragment'];
        }

        return $path;
    }

    /**
     * @param  array<string, mixed>  $parts
     */
    private function belongsToRequestOrigin(Request $request, array $parts): bool
    {
        $path = $parts['path'] ?? null;
        $isRelativePath = ! isset($parts['host'])
            && ! isset($parts['scheme'])
            && is_string($path)
            && str_starts_with($path, '/')
            && ! str_starts_with($path, '//');

        if ($isRelativePath) {
            return true;
        }

        if (! isset($parts['host']) || ! is_string($parts['host'])) {
            return false;
        }

        if (strcasecmp($parts['host'], $request->getHost()) !== 0) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? 'http'));
        $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);

        return $port === (int) $request->getPort();
    }

    public function root(Request $request): RedirectResponse
    {
        $language = $request->session()->get('locale', config('app.locale', 'en'));

        if (! in_array($language, LocalizedUrl::languages(), true)) {
            $language = 'en';
        }

        return redirect()->route('home', ['language' => $language]);
    }
}
