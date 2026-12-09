<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <title>Access Denied | HSC Occupational Health System</title>
    {{-- Self-contained on purpose: an error page should still render when the CDN, build assets or a slow connection fail. --}}
    <style>
        :root {
            --bg: #f5f7f6;
            --surface: #ffffff;
            --ink: #14302b;
            --muted: #51655f;
            --line: #d5dfdb;
            --brand: #0b6e55;
            --brand-ink: #ffffff;
            --brand-hover: #09594a;
            --warning: #d97706;
            --warning-bg: #fef3c7;
            --focus: #0b6e55;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #0d1a17;
                --surface: #14251f;
                --ink: #e6f0ec;
                --muted: #9bb2aa;
                --line: #27413a;
                --brand: #3fb894;
                --brand-ink: #06231b;
                --brand-hover: #5fcaa8;
                --warning: #fbbf24;
                --warning-bg: #422006;
                --focus: #5fcaa8;
            }
        }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--bg);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            padding: 2rem;
        }
        a { 
            color: var(--brand); 
            text-decoration: none;
            font-weight: 500;
        }
        a:hover { 
            color: var(--brand-hover);
            text-decoration: underline;
        }
        :focus-visible { outline: 3px solid var(--focus); outline-offset: 3px; border-radius: 4px; }
        main {
            width: 100%;
            max-width: 56rem;
            text-align: center;
        }
        .code {
            margin: 0;
            font-size: clamp(5.5rem, 22vw, 11rem);
            font-weight: 800;
            line-height: .9;
            letter-spacing: -.04em;
            color: var(--warning);
        }
        .icon-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.25rem auto 2rem;
            width: 120px;
            height: 120px;
        }
        .lock-icon {
            width: 100%;
            height: 100%;
            stroke: var(--warning);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        h1.title { 
            margin: 0 0 .75rem; 
            font-size: clamp(1.6rem, 4.5vw, 2.25rem); 
            line-height: 1.2; 
            letter-spacing: -.01em; 
        }
        .lede { 
            margin: 0 auto 2rem; 
            max-width: 38rem; 
            color: var(--muted); 
            font-size: 1.0625rem; 
        }
        .info-box {
            background: var(--warning-bg);
            border: 2px solid var(--warning);
            border-radius: 8px;
            padding: 1.25rem;
            margin: 2rem auto;
            max-width: 38rem;
            text-align: left;
        }
        .info-box-title {
            font-weight: 600;
            color: var(--warning);
            margin: 0 0 0.5rem;
            font-size: 0.9375rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .info-box-content {
            margin: 0;
            font-size: 0.9375rem;
            line-height: 1.5;
        }
        .actions {
            margin-top: 2.5rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .btn-primary {
            background: var(--brand);
            color: var(--brand-ink);
        }
        .btn-primary:hover {
            background: var(--brand-hover);
            text-decoration: none;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .btn-secondary {
            background: var(--surface);
            color: var(--ink);
            border: 2px solid var(--line);
        }
        .btn-secondary:hover {
            background: var(--bg);
            text-decoration: none;
            border-color: var(--brand);
        }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
            .btn-primary:hover { transform: none; }
        }
    </style>
</head>
<body>
    <main>
        <p class="code" aria-hidden="true">403</p>
        
        <div class="icon-container" role="img" aria-label="Lock icon indicating access is restricted">
            <svg class="lock-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <rect x="5" y="11" width="14" height="10" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                <circle cx="12" cy="16" r="1"></circle>
            </svg>
        </div>

        <h1 class="title">Access Denied</h1>
        
        <p class="lede">
            You don't have permission to perform this action. This area requires specific privileges that haven't been granted to your account.
        </p>

        @if(isset($exception) && $exception->getMessage())
        <div class="info-box">
            <p class="info-box-title">Why am I seeing this?</p>
            <p class="info-box-content">
                {{ $exception->getMessage() }}
            </p>
        </div>
        @endif

        <div class="actions">
            <a href="javascript:history.back()" class="btn btn-secondary">
                <span>← Go Back</span>
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                <span>Go to Dashboard</span>
            </a>
        </div>

        <p class="lede" style="margin-top: 3rem; font-size: 0.9375rem;">
            If you believe you should have access to this feature, please contact your system administrator or the IT support team.
        </p>
    </main>
</body>
</html>
