<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <title>Access denied | HSC Occupational Health System</title>
    {{-- Self-contained on purpose: an error page should still render when the CDN, build assets or a slow connection fail. --}}
    <style>
        :root {
            --bg: #ffffff;
            --surface: #ffffff;
            --ink: #14302b;
            --muted: #51655f;
            --line: #d5dfdb;
            --brand: #0b6e55;
            --brand-ink: #ffffff;
            --brand-hover: #09594a;
            --signal: #c98a00;
            --focus: #0b6e55;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #ffffff;
                --surface: #ffffff;
                --ink: #14302b;
                --muted: #51655f;
                --line: #d5dfdb;
                --brand: #10b981;
                --brand-ink: #ffffff;
                --brand-hover: #059669;
                --signal: #c98a00;
                --focus: #10b981;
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
            background: #ffffff;
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            padding: 2rem;
        }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--focus); outline-offset: 3px; border-radius: 4px; }
        main {
            width: 100%;
            max-width: 56rem;
            text-align: center;
            padding: 0 1rem;
        }
        .code {
            margin: 0;
            font-size: clamp(5.5rem, 22vw, 11rem);
            font-weight: 800;
            line-height: .9;
            letter-spacing: -.04em;
            color: #10b981;
        }
        /* The one memorable element: a flat line (asystole) sweeping left to right, like a monitor showing no heartbeat. */
        .trace { display: block; width: 100%; height: 90px; margin: 1.25rem auto 2rem; max-width: 600px; }
        h1.title { margin: 0 0 .75rem; font-size: clamp(1.6rem, 4.5vw, 2.25rem); line-height: 1.2; letter-spacing: -.01em; }
        .lede { margin: 0 auto; max-width: 38rem; color: var(--muted); font-size: 1.0625rem; }
        .reason {
            display: inline-block;
            margin: 1.25rem auto 0;
            padding: .5rem .9rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-left: 4px solid var(--signal);
            border-radius: 6px;
            color: var(--muted);
            font-size: .95rem;
            text-align: left;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.625rem 1.25rem;
            border-radius: 10px;
            border: 2px solid #10b981;
            font: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all .2s ease;
        }
        .btn-primary { 
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-color: #10b981;
        }
        .btn-primary:hover { 
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        .btn-secondary { 
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-color: #10b981;
        }
        .btn-secondary:hover { 
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        .help { margin: 2rem auto 0; max-width: 38rem; color: var(--muted); font-size: .9375rem; }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    
        @media (max-width: 768px) {
            .btn {
                padding: 0.75rem 1.25rem;
                font-size: 0.875rem;
                width: auto;
                min-width: 140px;
            }
            
            .actions {
                flex-direction: column;
                width: 100%;
                max-width: 320px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main>
        <p class="code" aria-hidden="true">403</p>
        <canvas id="monitor" class="trace" role="img" aria-label="Heart monitor showing a flat line (asystole), sweeping continuously from left to right"></canvas>
        <h1 class="title">You don't have access to this page</h1>
        <p class="lede">
            Your account doesn't have permission to view this area. If you think that's a mistake,
            ask your system administrator to check your role. Nothing you entered has been lost.
        </p>

        @if (isset($exception) && trim((string) $exception->getMessage()) !== '')
            <p class="reason">{{ $exception->getMessage() }}</p>
        @endif

        <div class="actions">
            <a class="btn btn-primary" href="{{ url('/') }}">Go to home</a>
            <a class="btn btn-secondary" href="{{ url('/login') }}">Sign in with a different account</a>
            <a class="btn btn-secondary" href="javascript:history.back()">Go back</a>
        </div>

        
    </main>
        <script>
        (function () {
            var c = document.getElementById('monitor');
            if (!c || !c.getContext) return;
            var ctx = c.getContext('2d');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var SPEED = 150;   // pixels per second
            var GAP = 36;      // erased band ahead of the sweep
            var w, h, n, ys, x, wander, last, brand, signal;
            
            function readColors() {
                var st = getComputedStyle(document.documentElement);
                brand = st.getPropertyValue('--brand').trim() || '#0b6e55';
                signal = st.getPropertyValue('--signal').trim() || '#c98a00';
            }
            
            function setup() {
                var dpr = window.devicePixelRatio || 1;
                w = c.clientWidth; h = c.clientHeight;
                c.width = Math.round(w * dpr); c.height = Math.round(h * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                n = Math.max(1, Math.ceil(w));
                ys = new Array(n);
                x = 0; wander = 0; last = 0;
                if (reduce) {
                    for (var i = 0; i < n; i++) ys[i] = h / 2;
                }
                readColors();
                draw();
            }
            
            function draw() {
                ctx.clearRect(0, 0, w, h);
                ctx.lineWidth = 2.5;
                ctx.lineJoin = 'round';
                ctx.strokeStyle = brand;
                ctx.beginPath();
                var pen = false;
                for (var i = 0; i < n; i++) {
                    if (ys[i] == null) { pen = false; continue; }
                    if (!pen) { ctx.moveTo(i, ys[i]); pen = true; } else { ctx.lineTo(i, ys[i]); }
                }
                ctx.stroke();
                if (!reduce) {
                    var ix = Math.floor(x) % n;
                    if (ys[ix] != null) {
                        ctx.fillStyle = signal;
                        ctx.shadowColor = signal;
                        ctx.shadowBlur = 10;
                        ctx.beginPath();
                        ctx.arc(ix, ys[ix], 3.5, 0, Math.PI * 2);
                        ctx.fill();
                        ctx.shadowBlur = 0;
                    }
                }
            }
            
            function frame(t) {
                var dt = Math.min((t - (last || t)) / 1000, 0.05);
                last = t;
                var from = Math.floor(x);
                x += SPEED * dt;
                var to = Math.floor(x);
                for (var i = from; i <= to; i++) {
                    // Asystole: a flat baseline with only faint electrical drift.
                    wander = wander * 0.9 + (Math.random() - 0.5) * 0.7;
                    ys[i % n] = h / 2 + wander;
                }
                for (var k = 1; k <= GAP; k++) ys[(to + k) % n] = null;
                if (x >= n) x -= n;
                draw();
                requestAnimationFrame(frame);
            }
            
            setup();
            if (!reduce) requestAnimationFrame(frame);
            var timer;
            window.addEventListener('resize', function () {
                clearTimeout(timer);
                timer = setTimeout(setup, 150);
            });
            if (window.matchMedia) {
                var mq = window.matchMedia('(prefers-color-scheme: dark)');
                var onScheme = function () { readColors(); if (reduce) draw(); };
                if (mq.addEventListener) mq.addEventListener('change', onScheme);
            }
        })();
    </script>
</body>
</html>
