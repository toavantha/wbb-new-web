<?php

namespace App\Support;

class LocalizedUrl
{
    /**
     * @return list<string>
     */
    public static function languages(): array
    {
        return ['en', 'si', 'ta'];
    }

    public static function current(string $language, bool $withQuery = false): string
    {
        $route = request()->route();
        $name = $route?->getName();

        if (! is_string($name) || $name === '') {
            return self::fromUrl(request()->fullUrl(), $language, $withQuery);
        }

        $parameters = $route->parameters();
        $parameters['language'] = $language;
        $url = route($name, $parameters);

        if (! $withQuery) {
            return $url;
        }

        return self::withQuery($url, request()->getQueryString());
    }

    public static function fromUrl(string $url, string $language, bool $withQuery = true): string
    {
        if (! in_array($language, self::languages(), true)) {
            $language = 'en';
        }

        $parts = parse_url($url);
        $path = is_array($parts) ? ($parts['path'] ?? '/') : '/';

        if (! self::isSafePath($path) || preg_match('#^/(?:admin|locale|up)(?:/|$)#', $path) === 1) {
            return url('/'.$language);
        }

        if (preg_match('#^/(?:en|si|ta)(?P<rest>/.*)?$#', $path, $matches) === 1) {
            $rest = $matches['rest'] ?? '';
        } else {
            $rest = $path === '/' ? '' : $path;
        }

        $localized = url('/'.$language.$rest);

        if ($withQuery && is_array($parts)) {
            $localized = self::withQuery($localized, $parts['query'] ?? null);
        }

        if (is_array($parts) && isset($parts['fragment']) && is_string($parts['fragment']) && self::isSafeFragment($parts['fragment'])) {
            $localized .= '#'.$parts['fragment'];
        }

        return $localized;
    }

    private static function withQuery(string $url, mixed $query): string
    {
        if (! is_string($query) || $query === '' || preg_match('/[\r\n]/', $query) === 1) {
            return $url;
        }

        return $url.'?'.$query;
    }

    private static function isSafePath(string $path): bool
    {
        return preg_match('#^/[A-Za-z0-9._~%/-]*$#', $path) === 1;
    }

    private static function isSafeFragment(string $fragment): bool
    {
        return preg_match('#^[A-Za-z0-9._~%-]*$#', $fragment) === 1;
    }
}
