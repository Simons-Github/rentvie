<?php

it('sends security headers on public pages', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertSee('What is included in the rent?')
        ->assertSee('What residents say');
});

it('keeps the production CSP free of the Vite dev server', function () {
    $csp = $this->get(route('home'))->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain("style-src 'self' 'unsafe-inline' https://fonts.bunny.net")
        ->toContain("frame-src 'self' blob: https://www.openstreetmap.org https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com")
        ->not->toContain('5173');
});

it('allows the Vite dev server in the local CSP', function () {
    $this->app['env'] = 'local';

    $csp = $this->get(route('home'))->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain('http://127.0.0.1:5173')
        ->toContain('ws://127.0.0.1:5173');
});
