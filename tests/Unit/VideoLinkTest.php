<?php

namespace Tests\Unit;

use App\Support\VideoLink;
use PHPUnit\Framework\TestCase;

class VideoLinkTest extends TestCase
{
    public function test_supported_video_links_are_recognized(): void
    {
        $links = [
            ['https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'youtube', 'aqz-KE-bpKQ'],
            ['https://youtu.be/aqz-KE-bpKQ', 'youtube', 'aqz-KE-bpKQ'],
            ['https://www.youtube.com/shorts/aqz-KE-bpKQ', 'youtube', 'aqz-KE-bpKQ'],
            ['https://www.youtube.com/embed/aqz-KE-bpKQ', 'youtube', 'aqz-KE-bpKQ'],
            ['https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ', 'youtube', 'aqz-KE-bpKQ'],
            ['https://vimeo.com/123456789', 'vimeo', '123456789'],
            ['https://player.vimeo.com/video/123456789', 'vimeo', '123456789'],
            ['https://www.dailymotion.com/video/x7tgad0', 'dailymotion', 'x7tgad0'],
            ['https://dai.ly/x7tgad0', 'dailymotion', 'x7tgad0'],
            ['https://cdn.example.com/board/briefing.mp4?download=1', 'file', 'https://cdn.example.com/board/briefing.mp4?download=1'],
            ['https://cdn.example.com/board/briefing.webm', 'file', 'https://cdn.example.com/board/briefing.webm'],
            ['https://cdn.example.com/board/briefing.mov', 'file', 'https://cdn.example.com/board/briefing.mov'],
        ];

        foreach ($links as [$url, $provider, $source]) {
            $this->assertSame(['provider' => $provider, 'source' => $source], VideoLink::parse($url), $url);
        }
    }

    public function test_unsupported_video_links_are_rejected(): void
    {
        $links = [
            'https://example.com/page',
            'http://cdn.example.com/briefing.mp4',
            'javascript:alert(1)',
            'https://www.youtube.com/watch?v=short',
            'https://vimeo.com/channels/staffpicks',
            'not a url',
        ];

        foreach ($links as $url) {
            $this->assertNull(VideoLink::parse($url), $url);
        }
    }
}
