<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds security headers to all responses.
 *
 * Covers: Content-Security-Policy, X-Frame-Options, X-Content-Type-Options,
 * Referrer-Policy, Permissions-Policy, HSTS.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options',   'nosniff');
        $response->headers->set('X-Frame-Options',          'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection',         '1; mode=block');
        $response->headers->set('Referrer-Policy',          'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy',       'camera=(), microphone=(), geolocation=(self)');
        $response->headers->set('Strict-Transport-Security','max-age=31536000; includeSubDomains');
        $response->headers->set('Content-Security-Policy',
            "default-src 'self'; " .
            "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://maps.googleapis.com; " .
            "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com https://cdnjs.cloudflare.com; " .
            "img-src 'self' data: http: https: blob:; " .
            "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; " .
            "connect-src 'self' https://maps.googleapis.com https://maps.gstatic.com; " .
            "frame-src 'self' https://www.google.com; " .
            "object-src 'none'; " .
            "base-uri 'self';"
        );

        return $response;
    }
}
