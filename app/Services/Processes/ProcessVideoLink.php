<?php

declare(strict_types=1);

namespace App\Services\Processes;

/**
 * Reads a video address from another website. A YouTube or Vimeo page becomes the address of its player, so it
 * plays inside the dialog of the process page. Any other `https` address must point straight at an MP4 or WebM
 * file, which the page plays itself. Anything else cannot be played on the page and is refused by the form.
 */
class ProcessVideoLink
{
    /**
     * The embeddable player address of a YouTube or Vimeo link, or null for any other link.
     */
    public function embedUrl(string $url): ?string
    {
        $parts = parse_url($url);

        if (! is_array($parts) || ($parts['scheme'] ?? '') !== 'https' || ! isset($parts['host'])) {
            return null;
        }

        $host = strtolower(preg_replace('/^(www\.|m\.)/i', '', $parts['host']) ?? '');
        $path = $parts['path'] ?? '';
        parse_str($parts['query'] ?? '', $query);

        if ($host === 'youtu.be') {
            $id = trim($path, '/');
        } elseif ($host === 'youtube.com' || $host === 'youtube-nocookie.com') {
            $id = $path === '/watch' && is_string($query['v'] ?? null)
                ? $query['v']
                : (preg_match('#^/(?:embed|shorts|live)/([^/]+)#', $path, $match) === 1 ? $match[1] : '');
        } elseif ($host === 'vimeo.com' && preg_match('#^/(\d+)(?:/([0-9a-f]+))?/?$#', $path, $match) === 1) {
            return 'https://player.vimeo.com/video/'.$match[1].(isset($match[2]) ? '?h='.$match[2] : '');
        } elseif ($host === 'player.vimeo.com' && preg_match('#^/video/(\d+)/?$#', $path, $match) === 1) {
            return 'https://player.vimeo.com/video/'.$match[1].(is_string($query['h'] ?? null) && ctype_xdigit($query['h']) ? '?h='.$query['h'] : '');
        } else {
            return null;
        }

        return preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1 ? 'https://www.youtube-nocookie.com/embed/'.$id : null;
    }

    /**
     * Whether the link points straight at an MP4 or WebM file.
     */
    public function isVideoFile(string $url): bool
    {
        $path = parse_url($url, PHP_URL_PATH);

        return str_starts_with($url, 'https://') && is_string($path) && preg_match('/\.(mp4|webm)$/i', $path) === 1;
    }

    public function isPlayable(string $url): bool
    {
        return $this->embedUrl($url) !== null || $this->isVideoFile($url);
    }
}
