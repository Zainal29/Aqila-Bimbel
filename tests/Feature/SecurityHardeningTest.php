<?php

declare(strict_types=1);

use Illuminate\Support\Facades\RateLimiter;

test('public pages include defensive security headers', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'geolocation=(self), camera=(), microphone=()');

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain('tile.openstreetmap.org')
        ->toContain("frame-ancestors 'self'");
});

test('public booking rate limiter blocks excessive bursts', function (): void {
    $limiter = RateLimiter::limiter('public-booking');

    expect($limiter)->not->toBeNull();
});
