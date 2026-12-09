<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Pages Testing Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f5f7f6;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #0b6e55;
            margin-bottom: 0.5rem;
            font-size: 2rem;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 2rem;
            font-size: 1rem;
        }
        
        .warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 1rem;
            margin-bottom: 2rem;
            border-radius: 4px;
        }
        
        .warning strong {
            color: #856404;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .error-card {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 1.5rem;
            transition: all 0.2s ease;
            background: white;
        }
        
        .error-card:hover {
            border-color: #0b6e55;
            box-shadow: 0 4px 12px rgba(11, 110, 85, 0.1);
            transform: translateY(-2px);
        }
        
        .error-code {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0b6e55;
            margin-bottom: 0.5rem;
        }
        
        .error-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .error-desc {
            font-size: 0.875rem;
            color: #666;
            margin-bottom: 1rem;
        }
        
        .test-link {
            display: inline-block;
            background: #0b6e55;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background 0.2s ease;
        }
        
        .test-link:hover {
            background: #09594a;
        }
        
        .instructions {
            background: #e8f5f1;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 2rem;
        }
        
        .instructions h2 {
            color: #0b6e55;
            margin-bottom: 1rem;
            font-size: 1.25rem;
        }
        
        .instructions ol {
            margin-left: 1.5rem;
        }
        
        .instructions li {
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        .instructions code {
            background: white;
            padding: 0.2rem 0.4rem;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            color: #c7254e;
        }
        
        .footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e0e0e0;
            color: #666;
            font-size: 0.875rem;
        }
        
        @media (max-width: 768px) {
            .grid {
                grid-template-columns: 1fr;
            }
            
            body {
                padding: 1rem;
            }
            
            .container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Error Pages Testing Dashboard</h1>
        <p class="subtitle">Test all custom error pages for the HSC Occupational Health System</p>
        
        <div class="warning">
            <strong>⚠️ IMPORTANT:</strong> Make sure <code>APP_DEBUG=false</code> in your <code>.env</code> file, otherwise you'll see Laravel's debug page instead of custom error pages.
        </div>
        
        <div class="grid">
            <div class="error-card">
                <div class="error-code">401</div>
                <div class="error-name">Unauthorized</div>
                <div class="error-desc">Authentication required - user not logged in</div>
                <a href="{{ url('/test-errors/401') }}" class="test-link">View 401 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">403</div>
                <div class="error-name">Forbidden</div>
                <div class="error-desc">Permission denied - user lacks required permissions</div>
                <a href="{{ url('/test-errors/403') }}" class="test-link">View 403 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">404</div>
                <div class="error-name">Not Found</div>
                <div class="error-desc">Page or resource doesn't exist</div>
                <a href="{{ url('/test-errors/404') }}" class="test-link">View 404 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">405</div>
                <div class="error-name">Method Not Allowed</div>
                <div class="error-desc">Wrong HTTP method used for route</div>
                <a href="{{ url('/test-errors/405') }}" class="test-link">View 405 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">408</div>
                <div class="error-name">Request Timeout</div>
                <div class="error-desc">Request took too long to process</div>
                <a href="{{ url('/test-errors/408') }}" class="test-link">View 408 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">413</div>
                <div class="error-name">Payload Too Large</div>
                <div class="error-desc">Upload exceeds file size limit</div>
                <a href="{{ url('/test-errors/413') }}" class="test-link">View 413 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">419</div>
                <div class="error-name">Session Expired</div>
                <div class="error-desc">CSRF token mismatch or session timeout</div>
                <a href="{{ url('/test-errors/419') }}" class="test-link">View 419 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">422</div>
                <div class="error-name">Unprocessable Entity</div>
                <div class="error-desc">Validation failed on form submission</div>
                <a href="{{ url('/test-errors/422') }}" class="test-link">View 422 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">429</div>
                <div class="error-name">Too Many Requests</div>
                <div class="error-desc">Rate limit exceeded</div>
                <a href="{{ url('/test-errors/429') }}" class="test-link">View 429 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">500</div>
                <div class="error-name">Internal Server Error</div>
                <div class="error-desc">Unexpected server error occurred</div>
                <a href="{{ url('/test-errors/500') }}" class="test-link">View 500 Page →</a>
            </div>
            
            <div class="error-card">
                <div class="error-code">503</div>
                <div class="error-name">Service Unavailable</div>
                <div class="error-desc">Application in maintenance mode</div>
                <a href="{{ url('/test-errors/503') }}" class="test-link">View 503 Page →</a>
            </div>
        </div>
        
        <div class="instructions">
            <h2>📋 Testing Instructions</h2>
            <ol>
                <li>Ensure <code>APP_DEBUG=false</code> in your <code>.env</code> file</li>
                <li>Click each button above to view the error page</li>
                <li>Check on desktop and mobile views (use browser DevTools)</li>
                <li>Verify:
                    <ul style="margin-top: 0.5rem;">
                        <li>White background (not green)</li>
                        <li>Flatline animation displays correctly</li>
                        <li>Buttons are small and uniform</li>
                        <li>No duplicate information</li>
                        <li>All action buttons work</li>
                    </ul>
                </li>
                <li>After testing, delete the test routes from <code>routes/web.php</code></li>
            </ol>
        </div>
        
        <div class="footer">
            <p><strong>Remember:</strong> Delete the test routes from <code>routes/web.php</code> after testing!</p>
            <p>Search for "TEMPORARY ERROR PAGE TESTING ROUTES" and remove that entire section.</p>
        </div>
    </div>
</body>
</html>
