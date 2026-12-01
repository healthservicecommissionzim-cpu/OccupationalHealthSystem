@extends('layouts.app')

@section('title', 'Security Monitor')

@section('content')
<div class="container-fluid px-4 py-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-shield-alt text-green-600 mr-2"></i>
                        Security Monitor
                    </h1>
                    <p class="text-gray-600 mt-1">Production security features and monitoring</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i> All Systems Operational
                    </span>
                </div>
            </div>
        </div>

        <!-- HTTPS Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-lock text-green-600 mr-2"></i>
                HTTPS & SSL Configuration
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Force HTTPS</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($httpsStatus['enabled'])
                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Enabled</span>
                        @else
                            <span class="text-yellow-600"><i class="fas fa-exclamation-triangle"></i> Disabled</span>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Environment</div>
                    <div class="text-lg font-semibold mt-1">{{ ucfirst($httpsStatus['environment']) }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Current Connection</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($httpsStatus['is_secure'])
                            <span class="text-green-600"><i class="fas fa-lock"></i> HTTPS</span>
                        @else
                            <span class="text-red-600"><i class="fas fa-unlock"></i> HTTP</span>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Base URL</div>
                    <div class="text-sm font-mono mt-1 truncate">{{ $httpsStatus['url'] }}</div>
                </div>
            </div>
        </div>

        <!-- Session Security -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-user-shield text-blue-600 mr-2"></i>
                Session Security
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Session Driver</div>
                    <div class="text-lg font-semibold mt-1">{{ $sessionSecurity['driver'] }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Lifetime</div>
                    <div class="text-lg font-semibold mt-1">{{ $sessionSecurity['lifetime'] }} minutes</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Secure Cookie</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($sessionSecurity['secure_cookie'])
                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Yes</span>
                        @else
                            <span class="text-yellow-600"><i class="fas fa-exclamation-triangle"></i> No</span>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">HTTP Only</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($sessionSecurity['http_only'])
                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Yes</span>
                        @else
                            <span class="text-red-600"><i class="fas fa-times-circle"></i> No</span>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Same Site Policy</div>
                    <div class="text-lg font-semibold mt-1">{{ ucfirst($sessionSecurity['same_site']) }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Session Encryption</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($sessionSecurity['encrypt'])
                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Yes</span>
                        @else
                            <span class="text-gray-600">No</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Rate Limiting (Spam Protection) -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-tachometer-alt text-purple-600 mr-2"></i>
                Rate Limiting (Spam Protection)
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route/Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rate Limit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Time Window</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($rateLimitStats as $name => $config)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $config['limit'] }} requests</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $config['decay_minutes'] }} minutes</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ $config['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Security Headers -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-file-shield text-indigo-600 mr-2"></i>
                Security Headers
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($securityHeaders as $header => $value)
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600 font-mono">{{ $header }}</div>
                    <div class="text-sm font-semibold mt-1 text-green-600">
                        <i class="fas fa-check-circle mr-1"></i>{{ $value }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- API Key Security -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-key text-yellow-600 mr-2"></i>
                API Key Security
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Storage Configuration</h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Storage Location</span>
                            <span class="text-sm font-mono bg-gray-100 px-2 py-1 rounded">{{ $apiKeySecurity['storage_location'] }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Frontend Exposed</span>
                            <span class="text-sm font-semibold {{ $apiKeySecurity['frontend_exposed'] ? 'text-red-600' : 'text-green-600' }}">
                                @if($apiKeySecurity['frontend_exposed'])
                                    <i class="fas fa-times-circle"></i> Yes (Unsafe)
                                @else
                                    <i class="fas fa-check-circle"></i> No (Safe)
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">.env File Exists</span>
                            <span class="text-sm font-semibold {{ $apiKeySecurity['env_file_exists'] ? 'text-green-600' : 'text-red-600' }}">
                                @if($apiKeySecurity['env_file_exists'])
                                    <i class="fas fa-check-circle"></i> Yes
                                @else
                                    <i class="fas fa-times-circle"></i> No
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">File Permissions</span>
                            <span class="text-sm font-mono {{ $apiKeySecurity['env_permissions'] === $apiKeySecurity['recommended_permissions'] ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $apiKeySecurity['env_permissions'] }}
                                @if($apiKeySecurity['env_permissions'] !== $apiKeySecurity['recommended_permissions'])
                                    (Recommended: {{ $apiKeySecurity['recommended_permissions'] }})
                                @endif
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Git Ignored</span>
                            <span class="text-sm font-semibold {{ $apiKeySecurity['git_ignored'] ? 'text-green-600' : 'text-red-600' }}">
                                @if($apiKeySecurity['git_ignored'])
                                    <i class="fas fa-check-circle"></i> Yes
                                @else
                                    <i class="fas fa-times-circle"></i> No
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">API Keys Configured</h3>
                    <div class="space-y-2">
                        @foreach($apiKeySecurity['keys_configured'] as $service => $configured)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">{{ $service }}</span>
                            <span class="text-sm font-semibold {{ $configured ? 'text-green-600' : 'text-gray-400' }}">
                                @if($configured)
                                    <i class="fas fa-check-circle"></i> Configured
                                @else
                                    <i class="fas fa-minus-circle"></i> Not Set
                                @endif
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Failed Logins -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                Recent Failed Login Attempts
            </h2>
            @if($failedLogins->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Timestamp</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email/User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User Agent</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($failedLogins as $login)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $login['timestamp'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $login['email'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">{{ $login['ip_address'] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600 truncate max-w-xs">{{ $login['user_agent'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-check-circle text-4xl text-green-500 mb-2"></i>
                <p>No failed login attempts recorded recently</p>
            </div>
            @endif
        </div>

        <!-- System Security Info -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-server text-gray-600 mr-2"></i>
                System Security Information
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">PHP Version</div>
                    <div class="text-lg font-semibold mt-1">{{ $systemInfo['php_version'] }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Laravel Version</div>
                    <div class="text-lg font-semibold mt-1">{{ $systemInfo['laravel_version'] }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Environment</div>
                    <div class="text-lg font-semibold mt-1">{{ ucfirst($systemInfo['environment']) }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Debug Mode</div>
                    <div class="text-lg font-semibold mt-1">
                        @if($systemInfo['debug_mode'])
                            <span class="text-yellow-600"><i class="fas fa-exclamation-triangle"></i> Enabled</span>
                        @else
                            <span class="text-green-600"><i class="fas fa-check-circle"></i> Disabled</span>
                        @endif
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Bcrypt Rounds</div>
                    <div class="text-lg font-semibold mt-1">{{ $systemInfo['bcrypt_rounds'] }}</div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="text-sm text-gray-600">Trusted Proxies</div>
                    <div class="text-sm font-semibold mt-1">{{ $systemInfo['trusted_proxies'] }}</div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="text-sm font-semibold text-blue-900 mb-2">
                <i class="fas fa-link mr-1"></i> Quick Access
            </h3>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('privacy-policy') }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-white border border-blue-300 rounded-md text-sm text-blue-700 hover:bg-blue-50">
                    <i class="fas fa-external-link-alt mr-1"></i> Privacy Policy
                </a>
                <a href="{{ route('terms') }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-white border border-blue-300 rounded-md text-sm text-blue-700 hover:bg-blue-50">
                    <i class="fas fa-external-link-alt mr-1"></i> Terms of Service
                </a>
                <a href="{{ route('sitemap') }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-white border border-blue-300 rounded-md text-sm text-blue-700 hover:bg-blue-50">
                    <i class="fas fa-external-link-alt mr-1"></i> Sitemap
                </a>
                <a href="{{ route('robots') }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-white border border-blue-300 rounded-md text-sm text-blue-700 hover:bg-blue-50">
                    <i class="fas fa-external-link-alt mr-1"></i> Robots.txt
                </a>
                <a href="{{ route('security.failed_login_attempts') }}" class="inline-flex items-center px-3 py-1 bg-white border border-blue-300 rounded-md text-sm text-blue-700 hover:bg-blue-50">
                    <i class="fas fa-history mr-1"></i> Full Security Logs
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
