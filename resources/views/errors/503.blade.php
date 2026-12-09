<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="color-scheme" content="light dark">
    <title>Down for maintenance | HSC Occupational Health System</title>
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
            align-items: center;
            justify-content: center;
            background: var(--bg);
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
            color: var(--brand);
        }
        /* The one memorable element: a slow, low standby heartbeat, because the system is resting while it is updated. */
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
            padding: .75rem 1.5rem;
            border-radius: 8px;
            border: 2px solid var(--brand);
            font: inherit;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease, color .15s ease, border-color .15s ease;
        }
        .btn-primary { background: var(--brand); color: var(--brand-ink); }
        .btn-primary:hover { background: var(--brand-hover); border-color: var(--brand-hover); }
        .btn-secondary { background: transparent; color: var(--brand); }
        .btn-secondary:hover { background: var(--surface); }
        .help { margin: 2rem auto 0; max-width: 38rem; color: var(--muted); font-size: .9375rem; }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>
    @php
        $retryAfter = (isset($exception) && method_exists($exception, 'getHeaders'))
            ? ($exception->getHeaders()['Retry-After'] ?? null)
            : null;
    @endphp
    <main>
        <p class="code" aria-hidden="true">503</p>
        <canvas id="monitor" class="trace" role="img" aria-label="Heart monitor showing a slow, calm heartbeat in standby, sweeping continuously from left to right"></canvas>
        <h1 class="title">We'll be back soon</h1>
        <p class="lede">
            The system is down for scheduled maintenance or an update. Nothing is wrong with your account. Please check again in a few minutes.
        </p>
        @if (is_numeric($retryAfter) && $retryAfter > 0)
            <p class="reason">You can try again in about {{ $retryAfter >= 120 ? ceil($retryAfter / 60) . ' minutes' : (int) $retryAfter . ' seconds' }}.</p>
        @endif

        <div class="actions">
            <button type="button" class="btn btn-primary" data-action="reload">Check again</button>
        </div>
        <p class="help">
            If something is urgent, contact your supervisor or system administrator directly.
        </p>
    </main>
    <script>
        (function () {
            // Buttons that need JavaScript: reload the page, or step back (falling back to the home page).
            var buttons = document.querySelectorAll('[data-action]');
            for (var i = 0; i < buttons.length; i++) {
                buttons[i].addEventListener('click', function () {
                    if (this.getAttribute('data-action') === 'reload') {
                        window.location.reload();
                    } else if (window.history.length > 1) {
                        window.history.back();
                    } else {
                        window.location.href = '/';
                    }
                });
            }
        })();

        (function () {
            var c = document.getElementById('monitor');
            if (!c || !c.getContext) return;
            var ctx = c.getContext('2d');
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var MODE = 'standby';
            var BARRIER = 0; // dashed barrier position as a fraction of the width, 0 for none
            var SPEED = 150;    // pixels per second
            var GAP = 36;       // erased band ahead of the sweep, like a real monitor
            var PERIOD = 150;   // pixels per heartbeat
            var w, h, n, bx, ys, x, wander, last, brand, signal, amps;

            function bump(p, centre, width, amp) {
                var d = (p - centre) / width;
                return amp * Math.exp(-d * d);
            }
            // One heartbeat: P wave, QRS complex, T wave. Returns a pixel offset from the baseline (negative is up).
            function beat(px) {
                var p = (((px % PERIOD) + PERIOD) % PERIOD) / PERIOD;
                return -(bump(p, 0.14, 0.035, 7) +
                         bump(p, 0.30, 0.012, -6) +
                         bump(p, 0.335, 0.014, 38) +
                         bump(p, 0.37, 0.014, -10) +
                         bump(p, 0.60, 0.05, 11));
            }
            function sample(i) {
                var mid = h / 2, k = h / 90, lim = mid - 5, off;
                wander = wander * 0.9 + (Math.random() - 0.5) * 0.7;
                switch (MODE) {
                    case 'erratic': // irregular, jittery beats: something is wrong
                        var idx = Math.floor(i / PERIOD);
                        if (amps[idx] === undefined) amps[idx] = 0.3 + Math.random() * 1.4;
                        off = beat(i) * k * amps[idx] + (Math.random() - 0.5) * 5;
                        break;
                    case 'standby': // slow, low, calm beat
                        off = beat(i * 0.55) * k * 0.5;
                        break;
                    case 'fast': // rapid beats
                        off = beat(i * 1.7) * k * 0.8;
                        break;
                    case 'gated': // flat until the barrier, then a heartbeat
                        off = i < bx ? wander : beat(i - bx) * k;
                        break;
                    case 'slowing': // beats stretch out and slow down
                        off = beat(n * Math.log(1 + 1.5 * i / n) / 1.5) * k;
                        break;
                    case 'stepped': // blocky, badly formatted trace
                        off = Math.round(beat(i) * k / 9) * 9;
                        break;
                    case 'inverted': // upside down: wrong way round
                        off = -beat(i) * k;
                        break;
                    case 'clipped': // too big: peaks are cut off flat
                        off = Math.max(-lim, Math.min(lim, beat(i) * k * 3.2));
                        break;
                    default:
                        off = wander;
                }
                return mid + off;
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
                bx = Math.floor(n * BARRIER);
                ys = new Array(n);
                x = 0; wander = 0; last = 0; amps = {};
                if (reduce) {
                    for (var i = 0; i < n; i++) ys[i] = sample(i);
                }
                readColors();
                draw();
            }
            function drawBarrier() {
                if (!BARRIER) return;
                ctx.save();
                ctx.strokeStyle = signal;
                ctx.lineWidth = 2;
                ctx.setLineDash([6, 6]);
                ctx.beginPath();
                ctx.moveTo(bx + .5, 4);
                ctx.lineTo(bx + .5, h - 4);
                ctx.stroke();
                ctx.restore();
            }
            function draw() {
                ctx.clearRect(0, 0, w, h);
                drawBarrier();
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
                if (x >= n) { x -= n; amps = {}; }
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
