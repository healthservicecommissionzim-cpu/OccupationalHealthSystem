<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Handle an incoming request and add security headers.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Prevent clickjacking attacks
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Enable XSS protection
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Referrer policy
        $response->headers->set('Referrer-Policy', 'no-referrer-when-downgrade');

        // Strict Transport Security (HSTS) - Only enable when using HTTPS
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // Content Security Policy
        // Note: 'unsafe-inline' and 'unsafe-eval' are required for:
        // - Tailwind CDN (JIT compilation requires unsafe-eval)
        // - Inline scripts in Blade templates
        // - ApexCharts dynamic rendering
        // TODO: Remove unsafe directives by:
        // 1. Replacing Tailwind CDN with build-time compilation
        // 2. Moving inline scripts to external .js files
        // 3. Implementing CSP nonces for required inline scripts
        $csp = [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.tailwindcss.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://cdn.botpress.cloud https://files.bpcontent.cloud https://maps.googleapis.com https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://unpkg.com",
            "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com data:",
            "img-src 'self' data: https: https://*.googleapis.com https://*.gstatic.com",
            "connect-src 'self' https://*.botpress.cloud https://cdn.botpress.cloud https://maps.googleapis.com https://nominatim.openstreetmap.org",
            "frame-src 'self' https://cdn.botpress.cloud",
            "frame-ancestors 'self'",
            "base-uri 'self'",
            "form-action 'self' https:",
            "upgrade-insecure-requests", // Automatically upgrade HTTP to HTTPS
        ];
        $response->headers->set('Content-Security-Policy', implode('; ', $csp));

        // Permissions Policy (formerly Feature Policy)
        $permissionsPolicy = [
            'geolocation=(self)',
            'microphone=()',
            'camera=()',
            'payment=()',
            'usb=()',
            'magnetometer=()',
            'gyroscope=()',
            'accelerometer=()',
        ];
        $response->headers->set('Permissions-Policy', implode(', ', $permissionsPolicy));

        return $response;
    }
}
