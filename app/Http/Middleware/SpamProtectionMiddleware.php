<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class SpamProtectionMiddleware
{
    /**
     * Handle an incoming request with rate limiting to prevent spam.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $maxAttempts = '10', string $decayMinutes = '1'): Response
    {
        // Create a unique key based on IP and route
        $key = $this->resolveRequestSignature($request);

        // Check if rate limit is exceeded
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            
            // If API request, return JSON response
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Too many requests. Please slow down.',
                    'retry_after' => $seconds,
                ], 429)->header('Retry-After', $seconds);
            }
            
            // For web requests, show the custom 429 error page
            abort(429, "Too many attempts. Please try again in {$seconds} seconds.");
        }

        // Increment the rate limiter
        RateLimiter::hit($key, $decayMinutes * 60);

        $response = $next($request);

        // Add rate limit headers
        $response->headers->add([
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => RateLimiter::remaining($key, $maxAttempts),
        ]);

        return $response;
    }

    /**
     * Resolve the request signature for rate limiting.
     */
    protected function resolveRequestSignature(Request $request): string
    {
        // Use IP + User Agent + Route for better fingerprinting
        return sha1(
            $request->ip() . '|' . 
            $request->userAgent() . '|' . 
            $request->path()
        );
    }
}
