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

test('public booking and auth rate limiters are registered', function (): void {
    expect(RateLimiter::limiter('public-booking'))->not->toBeNull()
        ->and(RateLimiter::limiter('auth-login'))->not->toBeNull()
        ->and(RateLimiter::limiter('payment-webhook'))->not->toBeNull();
});

test('custom 404 error page renders cleanly with security headers', function (): void {
    $response = $this->get('/halaman-yang-tidak-pernah-ada-404');

    $response->assertNotFound()
        ->assertSee('Halaman Tidak Ditemukan')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
});
