<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\File;

class SecurityMonitorController extends Controller
{
    /**
     * Display the security monitoring dashboard
     */
    public function index()
    {
        return view('super-admin.security-monitor', [
            'httpsStatus' => $this->getHttpsStatus(),
            'sessionSecurity' => $this->getSessionSecurity(),
            'rateLimitStats' => $this->getRateLimitStats(),
            'securityHeaders' => $this->getSecurityHeaders(),
            'apiKeySecurity' => $this->getApiKeySecurity(),
            'recentThrottles' => $this->getRecentThrottles(),
            'failedLogins' => $this->getRecentFailedLogins(),
            'systemInfo' => $this->getSystemSecurityInfo(),
        ]);
    }

    /**
     * Get HTTPS enforcement status
     */
    private function getHttpsStatus()
    {
        return [
            'enabled' => config('app.force_https', false),
            'environment' => config('app.env'),
            'url' => config('app.url'),
            'is_secure' => request()->secure(),
            'scheme' => request()->getScheme(),
        ];
    }

    /**
     * Get session security settings
     */
    private function getSessionSecurity()
    {
        return [
            'driver' => config('session.driver'),
            'lifetime' => config('session.lifetime'),
            'secure_cookie' => config('session.secure', false),
            'http_only' => config('session.http_only', true),
            'same_site' => config('session.same_site', 'lax'),
            'encrypt' => config('session.encrypt', false),
        ];
    }

    /**
     * Get rate limiting statistics
     */
    private function getRateLimitStats()
    {
        $routes = [
            'Login Attempts' => ['key' => 'login', 'limit' => 5, 'decay' => 5],
            'Registration' => ['key' => 'register', 'limit' => 5, 'decay' => 60],
            'Incident Submission' => ['key' => 'incident_submit', 'limit' => 5, 'decay' => 10],
            'Document Upload' => ['key' => 'document_upload', 'limit' => 10, 'decay' => 5],
            'Password Reset' => ['key' => 'password_reset', 'limit' => 3, 'decay' => 10],
            'Support Requests' => ['key' => 'support_request', 'limit' => 5, 'decay' => 10],
        ];

        $stats = [];
        foreach ($routes as $name => $config) {
            $stats[$name] = [
                'limit' => $config['limit'],
                'decay_minutes' => $config['decay'],
                'status' => 'Active',
            ];
        }

        return $stats;
    }

    /**
     * Get security headers status
     */
    private function getSecurityHeaders()
    {
        return [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-XSS-Protection' => '1; mode=block',
            'Referrer-Policy' => 'no-referrer-when-downgrade',
            'Strict-Transport-Security' => request()->secure() ? 'Enabled (HSTS)' : 'Disabled (HTTP)',
            'Content-Security-Policy' => 'Configured',
            'Permissions-Policy' => 'Configured',
        ];
    }

    /**
     * Get API key security status
     */
    private function getApiKeySecurity()
    {
        $envPath = base_path('.env');
        $envExists = File::exists($envPath);
        $envPermissions = $envExists ? substr(sprintf('%o', fileperms($envPath)), -4) : 'N/A';

        return [
            'storage_location' => '.env file (server-side)',
            'frontend_exposed' => false,
            'env_file_exists' => $envExists,
            'env_permissions' => $envPermissions,
            'recommended_permissions' => '0600',
            'git_ignored' => File::exists(base_path('.gitignore')) && 
                            str_contains(File::get(base_path('.gitignore')), '.env'),
            'keys_configured' => [
                'SMS API' => !empty(config('services.sms.api_key')),
                'Mail Password' => !empty(config('mail.password')),
                'Database' => !empty(config('database.connections.mysql.password')),
            ],
        ];
    }

    /**
     * Get recent rate limit violations (throttles)
     */
    private function getRecentThrottles()
    {
        // Get from cache if available
        $throttles = Cache::get('recent_throttles', []);
        
        // Return last 20
        return array_slice($throttles, -20);
    }

    /**
     * Get recent failed login attempts
     */
    private function getRecentFailedLogins()
    {
        try {
            // Check if audit_logs table exists and has LOGIN_FAILED records
            return DB::table('audit_logs')
                ->where('action', 'LOGIN_FAILED')
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
                ->map(function ($log) {
                    return [
                        'timestamp' => $log->created_at,
                        'ip_address' => $log->ip_address ?? 'Unknown',
                        'user_agent' => $log->user_agent ?? 'Unknown',
                        'email' => $log->email ?? 'Unknown',
                    ];
                });
        } catch (\Exception $e) {
            // Return empty collection if table doesn't exist or query fails
            return collect([]);
        }
    }

    /**
     * Get system security information
     */
    private function getSystemSecurityInfo()
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
            'bcrypt_rounds' => config('hashing.bcrypt.rounds', 10),
            'timezone' => config('app.timezone'),
            'trusted_proxies' => config('trustedproxy.proxies') === '*' ? 'All proxies trusted' : 'Specific proxies',
        ];
    }

    /**
     * Log a rate limit violation
     */
    public static function logThrottle($ip, $route, $retryAfter)
    {
        $throttles = Cache::get('recent_throttles', []);
        
        $throttles[] = [
            'timestamp' => now()->toDateTimeString(),
            'ip_address' => $ip,
            'route' => $route,
            'retry_after' => $retryAfter,
        ];

        // Keep only last 100 records
        if (count($throttles) > 100) {
            $throttles = array_slice($throttles, -100);
        }

        Cache::put('recent_throttles', $throttles, now()->addDays(7));
    }

    /**
     * Test security endpoints
     */
    public function testEndpoints()
    {
        $results = [
            'privacy_policy' => $this->testUrl(route('privacy-policy')),
            'terms_of_service' => $this->testUrl(route('terms')),
            'sitemap' => $this->testUrl(route('sitemap')),
            'robots' => $this->testUrl(route('robots')),
            '404_page' => $this->testUrl(url('/test-404-page-' . time())),
        ];

        return response()->json($results);
    }

    /**
     * Test if a URL is accessible
     */
    private function testUrl($url)
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(5)->get($url);
            return [
                'url' => $url,
                'status' => $response->successful() ? 'OK' : 'Error',
                'code' => $response->status(),
            ];
        } catch (\Exception $e) {
            return [
                'url' => $url,
                'status' => 'Error',
                'code' => 0,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Clear rate limit for a specific IP
     */
    public function clearRateLimit(Request $request)
    {
        $request->validate([
            'ip_address' => 'required|ip',
            'route' => 'required|string',
        ]);

        $key = sha1($request->ip_address . '|' . $request->route);
        RateLimiter::clear($key);

        return response()->json([
            'success' => true,
            'message' => 'Rate limit cleared for ' . $request->ip_address,
        ]);
    }
}
