<?php

namespace App\Support;

final class VideoTourUrl
{
    /**
     * @return list<string>
     */
    public static function allowedFrameHosts(): array
    {
        return [
            'https://www.youtube.com',
            'https://www.youtube-nocookie.com',
            'https://player.vimeo.com',
        ];
    }

    public static function embedSrc(?string $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $url = trim($url);

        if ($url === '' || (! str_starts_with($url, 'https://') && ! str_starts_with($url, 'http://'))) {
            return null;
        }

        $parts = parse_url($url);

        if (! is_array($parts) || empty($parts['host'])) {
            return null;
        }

        $host = strtolower($parts['host']);
        $path = $parts['path'] ?? '/';
        $query = [];

        if (isset($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        $youtubeId = self::youtubeId($host, $path, $query);

        if ($youtubeId !== null) {
            return 'https://www.youtube-nocookie.com/embed/'.$youtubeId;
        }

        $vimeoId = self::vimeoId($host, $path);

        if ($vimeoId !== null) {
            return 'https://player.vimeo.com/video/'.$vimeoId;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $query
     */
    private static function youtubeId(string $host, string $path, array $query): ?string
    {
        $youtubeHosts = [
            'youtube.com',
            'www.youtube.com',
            'm.youtube.com',
            'youtu.be',
            'www.youtu.be',
            'youtube-nocookie.com',
            'www.youtube-nocookie.com',
        ];

        if (! in_array($host, $youtubeHosts, true)) {
            return null;
        }

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            return self::validYoutubeId(ltrim($path, '/'));
        }

        if (preg_match('#^/(?:embed|shorts)/([A-Za-z0-9_-]{11})#', $path, $matches) === 1) {
            return $matches[1];
        }

        $videoId = $query['v'] ?? null;

        return is_string($videoId) ? self::validYoutubeId($videoId) : null;
    }

    private static function vimeoId(string $host, string $path): ?string
    {
        $vimeoHosts = ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'];

        if (! in_array($host, $vimeoHosts, true)) {
            return null;
        }

        if (preg_match('#(?:/video)?/(\d+)$#', $path, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    private static function validYoutubeId(string $id): ?string
    {
        $id = explode('?', $id)[0];
        $id = explode('/', $id)[0];

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1 ? $id : null;
    }
}
