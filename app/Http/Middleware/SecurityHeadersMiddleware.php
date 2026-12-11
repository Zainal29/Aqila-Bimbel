<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class SecurityHeadersMiddleware
{
    /**
     * Terapkan HTTP security headers defensif untuk seluruh respons web.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Cegah clickjacking via iframe lintas origin
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Cegah browser menebak MIME type secara sembarangan
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Batasi kebocoran URL referrer sensitif (seperti kode pendaftaran/invoice)
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Izinkan Geolocation hanya untuk domain sendiri (dibutuhkan fitur GPS Leaflet)
        $response->headers->set('Permissions-Policy', 'geolocation=(self), camera=(), microphone=()');

        // Content Security Policy yang kompatibel dengan Livewire, Alpine, dan Leaflet OSM
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://unpkg.com https://cdn.jsdelivr.net",
            "style-src 'self' 'unsafe-inline' https://unpkg.com https://fonts.bunny.net https://fonts.googleapis.com",
            "img-src 'self' data: blob: https://*.tile.openstreetmap.org https://unpkg.com",
            "font-src 'self' data: https://fonts.bunny.net https://fonts.gstatic.com",
            "connect-src 'self' https://nominatim.openstreetmap.org",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);

        if ($request->isSecure() || app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
