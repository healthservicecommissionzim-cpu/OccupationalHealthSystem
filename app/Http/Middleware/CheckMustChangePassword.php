<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMustChangePassword
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip check for certain routes
        $excludedRoutes = [
            'password.change.form',
            'password.change.update',
            'logout',
            'login',
            'register',
        ];

        // Skip if route is excluded
        if (in_array($request->route()->getName(), $excludedRoutes)) {
            return $next($request);
        }

        // Check if authenticated user must change password
        if (auth()->check() && auth()->user()->must_change_password) {
            // Store intended URL to redirect back after password change
            if (!$request->ajax() && !$request->wantsJson()) {
                session(['url.intended' => $request->url()]);
            }
            
            return redirect()->route('password.change.form')
                ->with('warning', 'You must change your password before accessing the system.');
        }

        return $next($request);
    }
}
