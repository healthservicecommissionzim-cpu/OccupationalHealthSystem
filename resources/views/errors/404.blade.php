<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <title>Page not found | HSC Occupational Health System</title>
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
            --signal: #c98a00;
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
                --signal: #f0b429;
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
            background: var(--bg);
            color: var(--ink);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
        }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--focus); outline-offset: 3px; border-radius: 4px; }
        .bar {
            padding: 1.25rem clamp(1.25rem, 5vw, 3rem);
            font-weight: 600;
            letter-spacing: .01em;
            border-bottom: 1px solid var(--line);
        }
        .bar span { color: var(--muted); font-weight: 400; }
        main {
            flex: 1;
            width: 100%;
            max-width: 56rem;
            margin: 0 auto;
            padding: clamp(2rem, 7vw, 4.5rem) clamp(1.25rem, 5vw, 3rem);
        }
        .code {
            margin: 0;
            font-size: clamp(5.5rem, 22vw, 11rem);
            font-weight: 800;
            line-height: .9;
            letter-spacing: -.04em;
            color: var(--brand);
        }
        /* The one memorable element: a live monitor sweeping left to right on a flat line, because the page has no signal. */
        .trace { display: block; width: 100%; height: 90px; margin: 1.25rem 0 2rem; }
        h1.title { margin: 0 0 .75rem; font-size: clamp(1.6rem, 4.5vw, 2.25rem); line-height: 1.2; letter-spacing: -.01em; }
        .lede { margin: 0; max-width: 38rem; color: var(--muted); font-size: 1.0625rem; }
        .actions { margin-top: 2.25rem; display: grid; gap: .75rem; max-width: 38rem; }
        .primary {
            display: flex; flex-direction: column; gap: .15rem;
            padding: 1.1rem 1.25rem;
            background: var(--brand); color: var(--brand-ink);
            border-radius: 10px; text-decoration: none;
            transition: background-color .15s;
        }
        .primary:hover { background: var(--brand-hover); }
        .primary strong { font-size: 1.125rem; }
        .primary small { font-size: .9rem; opacity: .9; }
        .row { display: grid; grid-template-columns: repeat(auto-fit, minmax(10.5rem, 1fr)); gap: .75rem; }
        .secondary {
            display: block;
            padding: .85rem 1rem;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: border-color .15s;
        }
        .secondary:hover { border-color: var(--brand); }
        .secondary small { display: block; font-weight: 400; color: var(--muted); font-size: .875rem; }
        button.back {
            justify-self: start;
            background: none; border: 0; padding: .35rem 0;
            color: var(--muted); font: inherit; text-decoration: underline; text-underline-offset: 3px;
            cursor: pointer;
        }
        button.back:hover { color: var(--ink); }
        .help { margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--line); max-width: 38rem; color: var(--muted); }
        .help a { color: var(--brand); font-weight: 600; }
        .debug { margin-top: 1.5rem; padding: 1rem; background: var(--surface); border: 1px dashed var(--line); border-radius: 8px; font-size: .85rem; color: var(--muted); word-break: break-all; }
        .debug code { color: var(--ink); }
        footer { padding: 1.25rem clamp(1.25rem, 5vw, 3rem); border-top: 1px solid var(--line); font-size: .875rem; color: var(--muted); }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>
    <header class="bar">
        Health Services Commission <span>· Occupational Health System</span>
    </header>
    <main>
        <p class="code" aria-hidden="true">404</p>
        <canvas id="monitor" class="trace" role="img" aria-label="Heart monitor showing a flat line, sweeping continuously from left to right"></canvas>
        <h1 class="title">We can't find that page</h1>
        <p class="lede">
            The link may be out of date, or the page may have moved. Nothing you entered has been lost.
            If you came here to report or check on an incident, you can do that below.
        </p>
        <nav class="actions" aria-label="Where to go next">
            <a class="primary" href="{{ route('incidents.create') }}">
                <strong>Report an incident</strong>
                <small>Takes a few minutes. No account needed.</small>
            </a>
            <div class="row">
                <a class="secondary" href="{{ route('incidents.track') }}">
                    Track an incident
                    <small>Check progress with your reference</small>
                </a>
                @auth
                    <a class="secondary" href="{{ route('dashboard') }}">
                        Dashboard
                        <small>Return to your workspace</small>
                    </a>
                @else
                    <a class="secondary" href="{{ route('login') }}">
                        Log in
                        <small>Staff and case managers</small>
                    </a>
                @endauth
                <a class="secondary" href="{{ route('welcome') }}">
                    Home page
                    <small>Start from the beginning</small>
                </a>
            </div>
            <button type="button" class="back" onclick="if (history.length > 1) { history.back(); } else { location.href = '{{ route('welcome') }}'; }">
                Go back to the previous page
            </button>
        </nav>
        <p class="help">
            Still stuck? Tell IT support which link brought you here and we'll fix it.
            <a href="{{ route('support.public_request') }}">Contact support</a>
        </p>
        @auth
            @if(config('app.debug'))
                <div class="debug">
                    <strong>Debug info</strong><br>
                    Requested URL: <code>{{ Request::fullUrl() }}</code><br>
                    Time: {{ now()->format('Y-m-d H:i:s') }}
                </div>
            @endif
        @endauth
    </main>
    <footer>
        &copy; {{ now()->year }} Health Services Commission, Zimbabwe
    </footer>
    <script>
        (function () {
            var c = document.getElementById('monitor');
            if (!c || !c.getContext) return;
            var ctx = c.getContext('2d');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var SPEED = 150;   // pixels per second
            var GAP = 36;      // erased band ahead of the sweep, like a real monitor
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
