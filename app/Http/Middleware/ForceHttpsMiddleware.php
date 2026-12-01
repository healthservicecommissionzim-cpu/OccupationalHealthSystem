<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttpsMiddleware
{
    /**
     * Handle an incoming request.
     * Redirects HTTP requests to HTTPS in production environment.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only force HTTPS in production and when FORCE_HTTPS is enabled
        if (config('app.env') === 'production' && config('app.force_https', false)) {
            if (!$request->secure()) {
                // Redirect to HTTPS version
                return redirect()->secure($request->getRequestUri(), 301);
            }
        }

        return $next($request);
    }
}
