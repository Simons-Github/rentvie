<?php

use App\Support\VideoTourUrl;

it('converts youtube watch, share, embed and shorts urls to a nocookie embed', function (string $url) {
    expect(VideoTourUrl::embedSrc($url))->toBe('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ');
})->with([
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=42s',
    'https://youtu.be/dQw4w9WgXcQ',
    'https://www.youtube.com/embed/dQw4w9WgXcQ',
    'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ',
    'https://www.youtube.com/shorts/dQw4w9WgXcQ',
    'http://m.youtube.com/watch?v=dQw4w9WgXcQ',
]);

it('converts vimeo urls to the player embed', function (string $url) {
    expect(VideoTourUrl::embedSrc($url))->toBe('https://player.vimeo.com/video/347119375');
})->with([
    'https://vimeo.com/347119375',
    'https://player.vimeo.com/video/347119375',
]);

it('rejects urls that are not youtube or vimeo', function (?string $url) {
    expect(VideoTourUrl::embedSrc($url))->toBeNull();
})->with([
    null,
    '',
    'javascript:alert(1)',
    'https://evil.example/embed/dQw4w9WgXcQ',
    'https://www.youtube.com/watch?v=short',
    'https://example.com',
]);
