<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Processes;

use App\Services\Processes\ProcessVideoLink;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ProcessVideoLinkTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function embeddable(): array
    {
        $youtube = 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ';

        return [
            'youtube watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10s', $youtube],
            'youtube mobile' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ', $youtube],
            'youtube short link' => ['https://youtu.be/dQw4w9WgXcQ?si=abc', $youtube],
            'youtube shorts' => ['https://youtube.com/shorts/dQw4w9WgXcQ', $youtube],
            'youtube embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ', $youtube],
            'vimeo' => ['https://vimeo.com/76979871', 'https://player.vimeo.com/video/76979871'],
            'vimeo unlisted' => ['https://vimeo.com/76979871/8272103f6e', 'https://player.vimeo.com/video/76979871?h=8272103f6e'],
            'vimeo player' => ['https://player.vimeo.com/video/76979871', 'https://player.vimeo.com/video/76979871'],
        ];
    }

    #[DataProvider('embeddable')]
    public function test_youtube_and_vimeo_links_become_player_addresses(string $url, string $embed): void
    {
        $link = new ProcessVideoLink;

        $this->assertSame($embed, $link->embedUrl($url));
        $this->assertTrue($link->isPlayable($url));
    }

    public function test_a_direct_mp4_or_webm_link_is_playable_without_a_player(): void
    {
        $link = new ProcessVideoLink;

        foreach (['https://cdn.example.com/a/flow.mp4', 'https://cdn.example.com/flow.WEBM?token=1'] as $url) {
            $this->assertNull($link->embedUrl($url));
            $this->assertTrue($link->isVideoFile($url));
            $this->assertTrue($link->isPlayable($url));
        }
    }

    public function test_other_links_are_not_playable(): void
    {
        $link = new ProcessVideoLink;

        foreach ([
            'http://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://www.youtube.com/watch?v=short',
            'https://www.youtube.com/channel/abc',
            'https://vimeo.com/channels/staffpicks',
            'https://example.com/page',
            'http://cdn.example.com/flow.mp4',
            'https://youtube.com.evil.test/watch?v=dQw4w9WgXcQ',
            'not a url',
        ] as $url) {
            $this->assertFalse($link->isPlayable($url), $url);
        }
    }
}
