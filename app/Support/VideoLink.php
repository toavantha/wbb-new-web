<?php

namespace App\Support;

class VideoLink
{
    /**
     * Turn a public video link into a provider and a safe playback source.
     *
     * The source is a platform id for YouTube, Vimeo, and Dailymotion, or the
     * original https URL for a direct video file.
     *
     * @return array{provider: string, source: string}|null
     */
    public static function parse(string $url): ?array
    {
        $url = trim($url);

        if ($url === '' || strlen($url) > 2048 || preg_match('/[\s<>]/', $url) === 1) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts) || ! isset($parts['scheme'], $parts['host'])) {
            return null;
        }

        $scheme = strtolower((string) $parts['scheme']);

        if (! in_array($scheme, ['http', 'https'], true) || isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }

        $host = strtolower((string) $parts['host']);

        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        $path = (string) ($parts['path'] ?? '');
        $query = [];

        if (isset($parts['query']) && is_string($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $youtubeId = self::youtubeId($host, $path, $query);

        if ($youtubeId !== null) {
            return ['provider' => 'youtube', 'source' => $youtubeId];
        }

        $vimeoId = self::vimeoId($host, $path);

        if ($vimeoId !== null) {
            return ['provider' => 'vimeo', 'source' => $vimeoId];
        }

        $dailymotionId = self::dailymotionId($host, $path);

        if ($dailymotionId !== null) {
            return ['provider' => 'dailymotion', 'source' => $dailymotionId];
        }

        if ($scheme === 'https' && preg_match('/\.(mp4|webm|ogg|ogv|mov|m4v)$/i', $path) === 1) {
            return ['provider' => 'file', 'source' => $url];
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private static function youtubeId(string $host, string $path, array $query): ?string
    {
        if (! in_array($host, ['youtube.com', 'm.youtube.com', 'music.youtube.com', 'youtube-nocookie.com', 'youtu.be'], true)) {
            return null;
        }

        if ($host === 'youtu.be') {
            return self::youtubeVideoId(ltrim($path, '/'));
        }

        if (preg_match('~^/(?:embed|shorts|live)/([^/?]+)~', $path, $matches) === 1) {
            return self::youtubeVideoId($matches[1]);
        }

        $identifier = $query['v'] ?? null;

        return is_string($identifier) ? self::youtubeVideoId($identifier) : null;
    }

    private static function youtubeVideoId(string $value): ?string
    {
        $value = explode('&', $value)[0];

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $value) === 1 ? $value : null;
    }

    private static function vimeoId(string $host, string $path): ?string
    {
        if (! in_array($host, ['vimeo.com', 'player.vimeo.com'], true)) {
            return null;
        }

        if (preg_match('~/(\d{5,12})(?:/|$)~', $path.'/', $matches) !== 1) {
            return null;
        }

        return $matches[1];
    }

    private static function dailymotionId(string $host, string $path): ?string
    {
        if (! in_array($host, ['dailymotion.com', 'dai.ly'], true)) {
            return null;
        }

        if (preg_match('~/(?:video/)?([A-Za-z0-9]+)(?:_|/)~', $path.'/', $matches) !== 1) {
            return null;
        }

        return preg_match('/^x[a-z0-9]+$/i', $matches[1]) === 1 ? $matches[1] : null;
    }
}
