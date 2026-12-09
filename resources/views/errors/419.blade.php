<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <title>Session expired | HSC Occupational Health System</title>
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
                --bg: #ffffff;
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
        }
        .code {
            margin: 0;
            font-size: clamp(5.5rem, 22vw, 11rem);
            font-weight: 800;
            line-height: .9;
            letter-spacing: -.04em;
            color: #10b981;
        }
        /* The one memorable element: a heartbeat that weakens as the sweep moves right and fades to a flat line, like a session timing out. */
        .trace { display: block; width: 100%; height: 90px; margin: 1.25rem auto 2rem; max-width: 600px; }
        h1.title { margin: 0 0 .75rem; font-size: clamp(1.6rem, 4.5vw, 2.25rem); line-height: 1.2; letter-spacing: -.01em; }
        .lede { margin: 0 auto; max-width: 38rem; color: var(--muted); font-size: 1.0625rem; }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            justify-content: center;
            margin-top: 2rem;
        }
        .btn {
            display: inline-block;
            padding: .75rem 1.5rem;
            border-radius: 8px;
            border: 2px solid var(--brand);
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease;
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
        .redirect {
            margin: 1.75rem auto 0;
            max-width: 38rem;
            color: var(--muted);
            font-size: .9375rem;
        }
        .redirect button {
            font: inherit;
            color: var(--brand);
            background: none;
            border: 0;
            padding: 0;
            text-decoration: underline;
            cursor: pointer;
        }
        .redirect[hidden] { display: none; }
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
        <p class="code" aria-hidden="true">419</p>
        <canvas id="monitor" class="trace" role="img" aria-label="Heart monitor showing a heartbeat that fades into a flat line, sweeping continuously from left to right"></canvas>
        <h1 class="title">Your session has expired</h1>
        <p class="lede">
            For your security, you were signed out after being inactive for a while, or because a form was left open for too long.
            Anything you hadn't submitted wasn't saved, so you may need to enter it again after signing in.
        </p>

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('login') }}">Return to sign in</a>
            <a class="btn btn-secondary" href="{{ url('/') }}">Go to home</a>
        </div>

        <p class="redirect" id="redirect">
            Taking you to sign in automatically in <span id="countdown">10</span> seconds.
            <button type="button" id="stop">Stay on this page</button>
        </p>
    </main>
    <script>
        (function () {
            // Auto-redirect to sign in, with a way to stop it for anyone who needs more time to read.
            var seconds = 10;
            var target = @json(route('login'));
            var countdown = document.getElementById('countdown');
            var box = document.getElementById('redirect');
            var timer = setInterval(function () {
                seconds--;
                countdown.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(timer);
                    window.location.href = target;
                }
            }, 1000);
            document.getElementById('stop').addEventListener('click', function () {
                clearInterval(timer);
                box.hidden = true;
            });

            // Don't leave the expired form's URL state behind in history.
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, null, window.location.href);
            }
        })();

        (function () {
            var c = document.getElementById('monitor');
            if (!c || !c.getContext) return;
            var ctx = c.getContext('2d');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var SPEED = 150;    // pixels per second
            var GAP = 36;       // erased band ahead of the sweep, like a real monitor
            var PERIOD = 150;   // pixels per heartbeat
            var FADE = 0.75;    // fraction of the width over which the beat fades out
            var w, h, n, ys, x, wander, last, brand, signal;

            function bump(p, centre, width, amp) {
                var d = (p - centre) / width;
                return amp * Math.exp(-d * d);
            }
            // One heartbeat: P wave, QRS complex, T wave. Returns a pixel offset from the baseline.
            function beat(px) {
                var p = (px % PERIOD) / PERIOD;
                return -(bump(p, 0.14, 0.035, 7) +
                         bump(p, 0.30, 0.012, -6) +
                         bump(p, 0.335, 0.014, 38) +
                         bump(p, 0.37, 0.014, -10) +
                         bump(p, 0.60, 0.05, 11));
            }
            function sample(i) {
                var life = Math.max(0, 1 - i / (n * FADE));
                wander = wander * 0.9 + (Math.random() - 0.5) * 0.7;
                return h / 2 + beat(i) * (h / 90) * life * life + wander * (1 - life);
            }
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
                    for (var i = 0; i < n; i++) ys[i] = sample(i);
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
                    ys[i % n] = sample(i % n);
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