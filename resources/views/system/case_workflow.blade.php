<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="x" />
    <title>Case Workflow · System Configuration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        :root {
            --brand: #079b6d;
            --brand-dark: #057a56;
            --brand-soft: #e9f8f3;
            --ink: #101a31;
            --text: #263149;
            --muted: #718096;
            --line: #e1e7ee;
            --line-strong: #cbd5e1;
            --bg: #f5f7fa;
            --amber: #f59e0b;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg); color: var(--text); font: 14px/1.5 Inter, 'Segoe UI', Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        .page { max-width: 1280px; margin: auto; padding: 35px 25px 70px; }
        button { font-family: inherit; }
        :focus-visible { outline: 3px solid rgba(7,155,109,.45); outline-offset: 2px; }

        /* ---------- Header ---------- */
        .header { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 24px; }
        .head { display: flex; gap: 14px; }
        .icon { width: 48px; height: 48px; flex: none; border-radius: 13px; background: var(--brand-soft); color: var(--brand); display: grid; place-items: center; font-size: 22px; }
        .title { color: var(--ink); font-size: 26px; font-weight: 800; letter-spacing: -.3px; line-height: 1.2; }
        .sub { margin-top: 5px; color: var(--muted); font-size: 13px; max-width: 560px; }
        .case { display: inline-block; margin-top: 10px; padding: 4px 10px; border-radius: 6px; background: #eef2f6; color: #5d687b; font-size: 11px; font-weight: 700; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { padding: 10px 16px; border: 1px solid #ccd6df; border-radius: 9px; background: #fff; color: var(--ink); font-weight: 650; font-size: 12px; text-decoration: none; cursor: pointer; transition: all .2s; display: inline-flex; align-items: center; gap: 7px; white-space: nowrap; }
        .btn:hover { background: #f8fafb; border-color: #b9c6d2; }
        .btn.primary { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn.primary:hover { background: var(--brand-dark); }

        /* ---------- Card & tabs ---------- */
        .card { background: #fff; border: 1px solid var(--line); border-radius: 16px; box-shadow: 0 8px 25px rgba(16,26,49,.06); overflow: hidden; }
        .tabs { display: flex; gap: 6px; padding: 0 18px; border-bottom: 1px solid var(--line); overflow-x: auto; background: #fbfcfd; }
        .tab { padding: 15px 18px; border: none; background: transparent; color: #8a95a5; font-size: 12.5px; font-weight: 650; cursor: pointer; border-bottom: 3px solid transparent; transition: color .2s, border-color .2s; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; }
        .tab .lvl { width: 22px; height: 22px; border-radius: 50%; background: #eef2f6; color: #8a95a5; display: grid; place-items: center; font-size: 11px; font-weight: 800; transition: all .2s; }
        .tab small { font-weight: 500; opacity: .75; }
        .tab.active { color: var(--brand); border-bottom-color: var(--brand); }
        .tab.active .lvl { background: var(--brand); color: #fff; }
        .tab:hover:not(.active) { color: #4e596c; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fade .35s ease; }
        @keyframes fade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
        .cbody { padding: 28px 30px 36px; }

        /* ---------- Toolbar ---------- */
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-bottom: 22px; }
        .workflow-title { font-size: 17px; font-weight: 750; color: var(--ink); display: flex; align-items: center; gap: 10px; }
        .workflow-title i { color: var(--brand); }
        .workflow-title small { display: block; font-size: 12px; font-weight: 500; color: var(--muted); margin-top: 2px; }
        .tools { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .seg { display: inline-flex; background: #eef2f6; border-radius: 10px; padding: 3px; }
        .seg button { border: 0; background: transparent; padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 650; color: #5d687b; cursor: pointer; transition: all .2s; }
        .seg button.on { background: #fff; color: var(--ink); box-shadow: 0 1px 4px rgba(16,26,49,.12); }

        /* ---------- Stepper ---------- */
        .stepper { display: flex; gap: 6px; overflow-x: auto; padding: 4px 2px 14px; margin-bottom: 8px; }
        .st { flex: 1 0 auto; min-width: 96px; border: 1px solid var(--line); background: #fff; border-radius: 10px; padding: 8px 10px; cursor: pointer; display: flex; align-items: center; gap: 8px; text-align: left; transition: all .2s; font-size: 11px; font-weight: 650; color: #5d687b; }
        .st b { width: 22px; height: 22px; border-radius: 50%; background: #eef2f6; display: grid; place-items: center; font-size: 11px; color: #5d687b; flex: none; transition: all .2s; }
        .st:hover { border-color: var(--brand); color: var(--ink); }
        .st.on { border-color: var(--brand); background: var(--brand-soft); color: var(--brand-dark); }
        .st.on b { background: var(--brand); color: #fff; }
        .st.done b { background: #d1fae5; color: var(--brand-dark); }

        /* ---------- Diagram ---------- */
        .diagram { max-width: 880px; margin: 0 auto; }

        .stage { background: transparent; border: 0; padding: 0; position: relative; }
        .stage-tag { display: none; }
        .stage-body { display: flex; flex-direction: column; align-items: center; }

        /* Node */
        .node { width: min(360px, 100%); display: flex; align-items: center; gap: 13px; padding: 13px 16px; background: #fff; border: 1.5px solid color-mix(in srgb, var(--c) 35%, white); border-radius: 14px; box-shadow: 0 2px 8px rgba(16,26,49,.06); position: relative; transition: transform .25s, box-shadow .25s, border-color .25s, opacity .3s; cursor: default; }
        .node:hover { transform: translateY(-2px); border-color: var(--c); box-shadow: 0 8px 22px color-mix(in srgb, var(--c) 22%, transparent); }
        .badge { width: 32px; height: 32px; border-radius: 50%; flex: none; display: grid; place-items: center; background: var(--c); color: #fff; font-size: 12px; font-weight: 800; box-shadow: 0 0 0 4px color-mix(in srgb, var(--c) 16%, white); }
        .node-ico { width: 38px; height: 38px; border-radius: 10px; flex: none; display: grid; place-items: center; background: var(--soft); color: var(--c); font-size: 16px; }
        .node-txt { min-width: 0; }
        .node-title { font-weight: 750; font-size: 14px; color: var(--ink); line-height: 1.25; }
        .node-sub { font-size: 11.5px; color: var(--muted); margin-top: 2px; line-height: 1.3; }
        .node.active { border-color: var(--c); box-shadow: 0 0 0 4px color-mix(in srgb, var(--c) 25%, transparent), 0 10px 26px color-mix(in srgb, var(--c) 28%, transparent); transform: scale(1.03); z-index: 2; }
        .node.done::after { content: "\f00c"; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; top: -8px; right: -8px; width: 20px; height: 20px; border-radius: 50%; background: var(--brand); color: #fff; font-size: 9px; display: grid; place-items: center; border: 2px solid #fff; }
        .node.pulse { animation: pulse .9s ease 2; }
        @keyframes pulse { 50% { box-shadow: 0 0 0 8px color-mix(in srgb, var(--c) 30%, transparent); } }

        .node.final { background: linear-gradient(135deg, #064e3b, #047857); border-color: #047857; }
        .node.final .node-title { color: #fff; }
        .node.final .node-sub { color: #a7f3d0; }
        .node.final .node-ico { background: rgba(255,255,255,.14); color: #fff; }
        .node.final .badge { background: #fff; color: #047857; box-shadow: 0 0 0 4px rgba(255,255,255,.18); }

        .node.decision { background: #fffbeb; border: 2px dashed var(--amber); --c: #d97706; --soft: #fef3c7; }
        .node.decision .node-title { color: #92400e; }
        .node.decision .node-sub { color: #b45309; }

        /* Connector links */
        .link { width: 2px; height: 30px; background: var(--line-strong); margin: 0 auto; position: relative; flex: none; }
        .link::after { content: ""; position: absolute; bottom: -1px; left: 50%; transform: translateX(-50%); border: 5px solid transparent; border-top: 7px solid var(--line-strong); border-bottom: 0; }
        .link.long { height: 38px; }
        .between { display: flex; justify-content: center; }
        .handoff { display: flex; flex-direction: column; align-items: center; gap: 0; }

        /* Animated flow lines */
        .flow-line {
            position: absolute;
            background: linear-gradient(90deg, transparent 0%, var(--brand) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: flowPulse 2s ease-in-out infinite;
        }
        .flow-line-h { height: 2px; }
        .flow-line-v { width: 2px; }
        
        @keyframes flowPulse {
            0%, 100% { background-position: -100% 0; opacity: 0.4; }
            50% { background-position: 100% 0; opacity: 1; }
        }

        /* Animated data packet dots */
        .data-packet {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--brand);
            box-shadow: 0 0 8px rgba(7, 155, 109, 0.6);
            animation: dataFlow 3s ease-in-out infinite;
        }
        
        @keyframes dataFlow {
            0% { transform: translateX(-10px); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateX(calc(100% + 10px)); opacity: 0; }
        }
        
        @keyframes dataFlowVertical {
            0% { transform: translateY(-10px); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(calc(100% + 10px)); opacity: 0; }
        }

        /* Simultaneous parallel animation for 3a and 3b */
        [data-seq="3"].parallel-animate {
            animation: parallelGlow 3s ease-in-out infinite;
        }
        
        @keyframes parallelGlow {
            0%, 100% { box-shadow: 0 2px 8px rgba(16,26,49,.06); }
            50% { box-shadow: 0 0 20px rgba(7, 155, 109, 0.4), 0 2px 8px rgba(16,26,49,.06); }
        }
        .handoff .lbl { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: #8a95a5; background: var(--bg); padding: 2px 9px; border-radius: 999px; border: 1px solid var(--line); margin: -1px 0; z-index: 1; }

        /* Branching */
        .branches { display: grid; grid-template-columns: 1fr 1fr; width: 100%; margin-top: 0; }
        .branch { position: relative; padding: 34px 10px 34px; display: flex; flex-direction: column; align-items: center; transition: opacity .3s, filter .3s; }
        .branch::before, .branch::after, .branch .join { content: ""; position: absolute; background: var(--line-strong); }
        /* top split lines */
        .branch::before { top: 0; height: 2px; }
        .branch:first-child::before { left: 50%; right: 0; }
        .branch:last-child::before { left: 0; right: 50%; }
        .branch::after { top: 0; left: calc(50% - 1px); width: 2px; height: 34px; }
        /* bottom merge lines */
        .branch .join { bottom: 0; height: 2px; }
        .branch:first-child .join { left: 50%; right: 0; }
        .branch:last-child .join { left: 0; right: 50%; }
        .branch .join::before { content: ""; position: absolute; left: calc(50% - 1px); bottom: 0; width: 2px; height: 34px; background: var(--line-strong); }
        .branch:first-child .join::before { left: 0; }
        .branch:last-child .join::before { left: auto; right: 0; }
        .branch.dim { opacity: .28; filter: grayscale(1); }

        .branch-head { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; background: #fff; border: 2px solid #3b82f6; color: #1e40af; font-weight: 750; font-size: 12.5px; text-align: center; margin-bottom: 0; }
        .branch .node { width: min(300px, 100%); }
        .branch-note { font-size: 11px; color: var(--muted); margin: 7px 0 0; text-align: center; max-width: 260px; }

        .merge-spacer { height: 0; }

        /* Legend */
        .legend { display: flex; gap: 18px; flex-wrap: wrap; justify-content: center; margin-top: 26px; padding-top: 18px; border-top: 1px dashed var(--line); font-size: 11.5px; color: var(--muted); font-weight: 600; }
        .legend span { display: inline-flex; align-items: center; gap: 7px; }
        .legend i.dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }

        /* ---------- Coming soon ---------- */
        .coming-soon { text-align: center; padding: 60px 20px 50px; max-width: 520px; margin: auto; }
        .coming-soon .big { width: 92px; height: 92px; border-radius: 26px; background: #f1f5f9; color: #94a3b8; display: grid; place-items: center; font-size: 38px; margin: 0 auto 22px; }
        .coming-soon h3 { font-size: 22px; font-weight: 800; color: var(--ink); margin-bottom: 8px; }
        .chips { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin: 12px 0 20px; }
        .chip { padding: 5px 12px; border-radius: 999px; background: #eef2f6; color: #4e596c; font-size: 12px; font-weight: 650; }
        .pill-soon { display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 999px; background: #fffbeb; border: 1px dashed var(--amber); color: #92400e; font-size: 12px; font-weight: 700; }
        .ghost { margin: 28px auto 0; display: flex; flex-direction: column; align-items: center; gap: 10px; opacity: .55; }
        .ghost div { height: 14px; border-radius: 7px; background: linear-gradient(90deg, #eef2f6, #f8fafc, #eef2f6); background-size: 200% 100%; animation: shimmer 1.6s infinite linear; }
        @keyframes shimmer { to { background-position: -200% 0; } }

        /* ---------- Responsive ---------- */
        @media (max-width: 900px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 720px) {
            .branches { grid-template-columns: 1fr; }
            .diagram > div[style*="grid-template-columns: 1fr 1fr 1fr"] { grid-template-columns: 1fr !important; }
            .branch::before, .branch .join { display: none; }
            .branch { padding: 20px 0; }
            .branch::after { height: 20px; }
            .branch .join::before { display: none; }
            .branch + .branch { border-top: 1px dashed var(--line-strong); }
            /* Side protruding nodes - stack vertically on mobile */
            div[style*="position: absolute"][style*="translateX"] {
                position: static !important;
                transform: none !important;
                width: 100% !important;
                max-width: 300px;
                margin: 10px auto !important;
            }
            div[style*="position: absolute"][style*="translateX"] + div + div[style*="position: absolute"] {
                margin-top: 10px !important;
            }
        }
        @media (max-width: 650px) {
            .page { padding: 22px 14px 50px; }
            .header { flex-direction: column; }
            .actions { width: 100%; }
            .actions .btn { flex: 1; justify-content: center; }
            .cbody { padding: 20px 14px 26px; }
            .title { font-size: 22px; }
        }
        @media (prefers-reduced-motion: reduce) {
            * { animation: none !important; transition: none !important; }
            html { scroll-behavior: auto; }
            .data-packet, .flow-line, .parallel-animate { animation: none !important; }
        }
        @media print {
            body { background: #fff; }
            .actions, .tabs, .toolbar .tools, .stepper { display: none !important; }
            .card { box-shadow: none; border: 0; }
            .tab-content { display: none !important; }
            .tab-content.active { display: block !important; }
            .node, .stage { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="page">

        <!-- Header -->
        <header class="header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-route"></i></div>
                <div>
                    <h1 class="title">Case Workflow</h1>
                    <p class="sub">Visual diagram showing how cases flow through different facility types, from the point of injury to final review.</p>
                    <span class="case"><i class="fa-solid fa-gear"></i>&nbsp; System Configuration</span>
                </div>
            </div>
            <div class="actions">
                <button type="button" class="btn" id="printBtn"><i class="fa-solid fa-print"></i> Print</button>
                <a href="#" class="btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
            </div>
        </header>

        <!-- Workflow Card -->
        <main class="card">
            <div class="tabs" role="tablist" aria-label="Facility levels">
                <button class="tab active" role="tab" id="tab-primary" aria-selected="true" aria-controls="primary" data-level="primary"><span class="lvl">1</span> Primary <small>(RHC, Clinics)</small></button>
                <button class="tab" role="tab" id="tab-secondary" aria-selected="false" aria-controls="secondary" data-level="secondary" tabindex="-1"><span class="lvl">2</span> Secondary <small>(District)</small></button>
                <button class="tab" role="tab" id="tab-tertiary" aria-selected="false" aria-controls="tertiary" data-level="tertiary" tabindex="-1"><span class="lvl">3</span> Tertiary <small>(Provincial)</small></button>
                <button class="tab" role="tab" id="tab-quaternary" aria-selected="false" aria-controls="quaternary" data-level="quaternary" tabindex="-1"><span class="lvl">4</span> Quaternary <small>(Central)</small></button>
            </div>

            <!-- ================= Level 1: Primary ================= -->
            <div id="primary" class="tab-content active" role="tabpanel" aria-labelledby="tab-primary">
                <div class="cbody">

                    <div class="toolbar">
                        <div class="workflow-title">
                            <i class="fa-solid fa-house-chimney-medical"></i>
                            <div>
                                Injury on Duty (IOD) Reporting Flow
                                <small>Primary-level health facilities in Zimbabwe</small>
                            </div>
                        </div>
                        <div class="tools">
                            <div class="seg" role="group" aria-label="Highlight facility path" id="pathSeg">
                                <button type="button" class="on" data-path="all">Both paths</button>
                                <button type="button" data-path="hospital">Polyclinic / Rural Hosp.</button>
                                <button type="button" data-path="rhc">RHC / Clinic / Post</button>
                            </div>
                            <button type="button" class="btn primary" id="playBtn"><i class="fa-solid fa-play"></i> <span>Walk through</span></button>
                        </div>
                    </div>

                    <!-- Stepper -->
                    <nav class="stepper" id="stepper" aria-label="Jump to step">
                        <button type="button" class="st" data-go="1"><b>1</b>Injury</button>
                        <button type="button" class="st" data-go="2"><b>2</b>Register</button>
                        <button type="button" class="st" data-go="3"><b>3</b>Response</button>
                        <button type="button" class="st" data-go="4"><b>4</b>Facility type</button>
                        <button type="button" class="st" data-go="5"><b>5</b>District HR</button>
                        <button type="button" class="st" data-go="6"><b>6</b>DMO</button>
                        <button type="button" class="st" data-go="7"><b>7</b>PMD</button>
                        <button type="button" class="st" data-go="8" style="background: #d1fae5; border-color: #059669;"><b><i class="fa-solid fa-eye" style="font-size: 9px;"></i></b>HSC Oversight</button>
                    </nav>

                    <div class="diagram" id="diagram" data-path="all">

                        <!-- ===== Stage: Facility ===== -->
                        <section class="stage" style="--c:#3b82f6; --soft:#eff6ff;">
                            <div class="stage-tag"><i class="fa-solid fa-hospital"></i> Facility level</div>
                            <div class="stage-body">

                                <div class="node" data-seq="1" data-step="1" style="--c:#3b82f6; --soft:#eff6ff;">
                                    <span class="badge">1</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">Injury Occurs</div>
                                        <div class="node-sub">Health worker is injured on duty</div>
                                    </div>
                                </div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.1s;"></div>
                                </div>

                                <!-- Register node with side branches -->
                                <div style="position: relative; display: flex; justify-content: center; align-items: center; margin: 20px 0;">
                                    <!-- Left side: Immediate Response -->
                                    <div style="position: absolute; left: 0; transform: translateX(-110%); width: 215px;">
                                        <div class="node parallel-animate" data-seq="3" data-step="3" style="--c:#10b981; --soft:#d1fae5;">
                                            <span class="badge">3a</span>
                                            <span class="node-ico"><i class="fa-solid fa-truck-medical"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title" style="font-size: 12px;">Immediate Response</div>
                                                <div class="node-sub" style="font-size: 10px;">First aid care</div>
                                            </div>
                                        </div>
                                        <!-- Animated connecting line -->
                                        <div style="position: absolute; top: 50%; right: -20px; width: 20px; height: 2px; background: var(--line-strong);">
                                            <div class="data-packet" style="top: -3px; left: 0;"></div>
                                        </div>
                                    </div>

                                    <!-- Center: Register node -->
                                    <div class="node" data-seq="2" data-step="2" style="--c:#3b82f6; --soft:#eff6ff; position: relative; z-index: 2;">
                                        <span class="badge">2</span>
                                        <span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
                                        <div class="node-txt">
                                            <div class="node-title">Register the Injury</div>
                                            <div class="node-sub">Record the case in the system</div>
                                        </div>
                                        <!-- Pulse indicator showing data flowing out to sides -->
                                        <div style="position: absolute; left: 0; top: 50%; width: 10px; height: 10px; margin: -5px 0 0 -15px; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                                        <div style="position: absolute; right: 0; top: 50%; width: 10px; height: 10px; margin: -5px -15px 0 0; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                                    </div>

                                    <!-- Right side: Witness Statements -->
                                    <div style="position: absolute; right: 0; transform: translateX(110%); width: 215px;">
                                        <div class="node parallel-animate" data-seq="3" data-step="3" style="--c:#f59e0b; --soft:#fef3c7;">
                                            <span class="badge">3b</span>
                                            <span class="node-ico"><i class="fa-solid fa-users-viewfinder"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title" style="font-size: 12px;">Witness Statements</div>
                                                <div class="node-sub" style="font-size: 10px;">Collect reports</div>
                                            </div>
                                        </div>
                                        <!-- Animated connecting line -->
                                        <div style="position: absolute; top: 50%; left: -20px; width: 20px; height: 2px; background: var(--line-strong);">
                                            <div class="data-packet" style="top: -3px; left: 0; animation-delay: 0.1s;"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.3s;"></div>
                                </div>

                                <!-- Decision: What Type of Facility -->
                                <div class="node decision" data-seq="4" data-step="4">
                                    <span class="badge"><i class="fa-solid fa-code-branch"></i></span>
                                    <span class="node-ico"><i class="fa-solid fa-circle-question"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">4. What Type of Facility?</div>
                                        <div class="node-sub">Decision: determines who reviews first</div>
                                    </div>
                                </div>

                                <!-- Branches -->
                                <div class="branches">
                                    <!-- Left: Polyclinic / Rural Hospital -->
                                    <div class="branch" data-branch="hospital">
                                        <div class="branch-head"><i class="fa-solid fa-hospital"></i> Polyclinic / Rural Hospital</div>
                                        <div class="link" style="position: relative;">
                                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.5s;"></div>
                                        </div>
                                        <div class="node" data-seq="5" data-step="4" style="--c:#8b5cf6; --soft:#f3e8ff;">
                                            <span class="badge">4a</span>
                                            <span class="node-ico"><i class="fa-solid fa-clipboard-check"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title">Departmental Supervisor</div>
                                                <div class="node-sub">First-line review</div>
                                            </div>
                                        </div>
                                        <div class="link" style="position: relative;">
                                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.7s;"></div>
                                        </div>
                                        <div class="node" data-seq="6" data-step="4" style="--c:#8b5cf6; --soft:#f3e8ff;">
                                            <span class="badge">4b</span>
                                            <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title">Facility Manager / Matron</div>
                                                <div class="node-sub">Facility-level review</div>
                                            </div>
                                        </div>
                                        <div class="join"></div>
                                    </div>

                                    <!-- Right: RHC / Clinic / Health Post -->
                                    <div class="branch" data-branch="rhc">
                                        <div class="branch-head"><i class="fa-solid fa-house-medical"></i> RHC / Clinic / Health Post</div>
                                        <div class="link" style="position: relative;">
                                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.6s;"></div>
                                        </div>
                                        <div class="node" data-seq="5" data-step="4" style="--c:#8b5cf6; --soft:#f3e8ff;">
                                            <span class="badge">4a</span>
                                            <span class="node-ico"><i class="fa-solid fa-user-nurse"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title">Sister-in-Charge</div>
                                                <div class="node-sub">Goes directly to District HR</div>
                                            </div>
                                        </div>
                                        <!-- Add spacing to match left branch height -->
                                        <div class="link" style="position: relative;">
                                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.8s;"></div>
                                        </div>
                                        <!-- Empty spacer node to maintain alignment -->
                                        <div style="height: 94px;"></div>
                                        <!-- 
                                        REMOVED: Redirect to MoHCC District HR step
                                        This intermediary step has been removed - Sister-in-Charge now flows directly to District HR
                                        <div class="node" data-seq="6" data-step="4">
                                            <span class="badge">4b</span>
                                            <span class="node-ico"><i class="fa-solid fa-share-from-square"></i></span>
                                            <div class="node-txt">
                                                <div class="node-title">Redirect to MoHCC District HR</div>
                                                <div class="node-sub">Hand-off to the district</div>
                                            </div>
                                        </div>
                                        -->
                                        <div class="join"></div>
                                    </div>
                                </div>

                            </div>
                        </section>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.9s;"></div>
                        </div></div></div>

                        <!-- ===== Stage: District ===== -->
                        <section class="stage" style="--c:#db2777; --soft:#fdf2f8;">
                            <div class="stage-tag"><i class="fa-solid fa-map-location-dot"></i> District level</div>
                            <div class="stage-body">
                                <div class="node" data-seq="7" data-step="5" style="--c:#db2777; --soft:#fdf2f8;">
                                    <span class="badge">5</span>
                                    <span class="node-ico"><i class="fa-solid fa-users"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">District HR</div>
                                        <div class="node-sub">MoHCC District Human Resources</div>
                                    </div>
                                </div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.1s;"></div>
                                </div>
                                <div class="node" data-seq="8" data-step="6" style="--c:#059669; --soft:#ecfdf5;">
                                    <span class="badge">6</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">DMO</div>
                                        <div class="node-sub">District Medical Officer</div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.3s;"></div>
                        </div></div></div>

                        <!-- ===== Stage: Provincial ===== -->
                        <section class="stage" style="--c:#4f46e5; --soft:#eef2ff;">
                            <div class="stage-tag"><i class="fa-solid fa-city"></i> Provincial level</div>
                            <div class="stage-body">
                                <div class="node" data-seq="9" data-step="7" style="--c:#4f46e5; --soft:#eef2ff;">
                                    <span class="badge">7</span>
                                    <span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">PMD</div>
                                        <div class="node-sub">Provincial Medical Director</div>
                                    </div>
                                </div>

                                <!-- CC Notification -->
                                <div style="margin-top: 16px; padding: 10px 14px; background: #fef3c7; border: 1px dashed #f59e0b; border-radius: 10px; max-width: 360px; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-copy" style="color: #d97706; font-size: 16px;"></i>
                                    <div style="font-size: 11.5px; color: #92400e;">
                                        <strong style="font-weight: 700;">CC: HR Notified</strong><br>
                                        <span style="font-size: 10.5px; color: #b45309;">HR receives copy to stay in the loop</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="between"><div class="handoff"><div class="link long"></div></div></div>

                        <!-- ===== Stage: More steps to come ===== -->
                        <section class="stage" style="--c:#94a3b8; --soft:#f1f5f9;">
                            <div class="stage-tag"><i class="fa-solid fa-ellipsis"></i> Workflow continues...</div>
                            <div class="stage-body">
                                <div style="text-align: center; padding: 20px; color: #64748b; font-size: 13px; font-style: italic;">
                                    Additional steps in the workflow are being finalized
                                </div>
                            </div>
                        </section>

                        <!-- Health Service Commission - Oversight Panel -->
                        <div style="margin-top: 40px; padding: 24px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 2px solid #059669; border-radius: 16px; position: relative;">
                            <!-- Oversight badge -->
                            <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #059669; color: white; padding: 4px 16px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                                <i class="fa-solid fa-eye"></i> OVERSIGHT & ACCOUNTABILITY
                            </div>

                            <!-- HSC Panel -->
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px; margin-top: 12px;">
                                <div class="node" style="--c:#047857; --soft:#ecfdf5; border: 3px solid #059669; box-shadow: 0 8px 30px rgba(5, 150, 105, 0.3); max-width: 500px;">
                                    <span class="badge" style="background: #059669; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.2);">
                                        <i class="fa-solid fa-landmark"></i>
                                    </span>
                                    <span class="node-ico" style="background: #d1fae5; color: #047857;"><i class="fa-solid fa-users-gear"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title" style="font-size: 16px;">Health Service Commission (HSC)</div>
                                        <div class="node-sub" style="color: #047857; font-weight: 600;">Accounting Manager of All Cases</div>
                                    </div>
                                </div>

                                <!-- Description Box -->
                                <div style="max-width: 600px; text-align: center; padding: 16px 20px; background: white; border-radius: 12px; border: 1px dashed #059669;">
                                    <div style="display: flex; align-items: start; gap: 12px;">
                                        <i class="fa-solid fa-circle-info" style="color: #059669; font-size: 20px; margin-top: 2px; flex-shrink: 0;"></i>
                                        <div style="text-align: left;">
                                            <div style="font-weight: 700; color: #047857; margin-bottom: 6px; font-size: 13px;">
                                                Bird's Eye View of All Cases
                                            </div>
                                            <div style="font-size: 12px; color: #065f46; line-height: 1.6;">
                                                The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. 
                                                It tracks case progress, ensures compliance, and provides accountability across all facility levels. 
                                                While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Visual representation of oversight -->
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 8px;">
                                    <div style="width: 80px; height: 2px; background: linear-gradient(90deg, transparent, #059669);"></div>
                                    <div style="font-size: 10px; color: #059669; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap;">
                                        <i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE
                                    </div>
                                    <div style="width: 80px; height: 2px; background: linear-gradient(90deg, #059669, transparent);"></div>
                                </div>
                            </div>
                        </div>

                        <div class="legend" aria-label="Legend">
                            <span><i class="dot" style="background:#3b82f6"></i> Facility</span>
                            <span><i class="dot" style="background:#db2777"></i> District</span>
                            <span><i class="dot" style="background:#4f46e5"></i> Provincial</span>
                            <span><i class="dot" style="background:#059669"></i> HSC Oversight</span>
                            <span><i class="dot" style="background:#d97706"></i> Decision point</span>
                            <span><i class="fa-solid fa-circle-info"></i> RHC = Rural Health Centre · MoHCC = Ministry of Health and Child Care</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= Level 2: Secondary ================= -->
            <div id="secondary" class="tab-content" role="tabpanel" aria-labelledby="tab-secondary">
                <div class="cbody">
                    <div class="toolbar">
                        <div class="workflow-title">
                            <i class="fa-solid fa-hospital"></i>
                            <div>
                                Injury on Duty (IOD) Reporting Flow
                                <small>Secondary-level facilities: District & Mission Hospitals</small>
                            </div>
                        </div>
                        <div class="tools">
                            <div class="seg" role="group" aria-label="Highlight hospital path" id="pathSeg2">
                                <button type="button" class="on" data-path="all">Both paths</button>
                                <button type="button" data-path="district">District Hospital</button>
                                <button type="button" data-path="mission">Mission Hospital</button>
                            </div>
                            <button type="button" class="btn primary" id="playBtn2"><i class="fa-solid fa-play"></i> <span>Walk through</span></button>
                        </div>
                    </div>

                    <!-- Stepper -->
                    <nav class="stepper" id="stepper2" aria-label="Jump to step">
                        <button type="button" class="st" data-go="1"><b>0</b>Emergency</button>
                        <button type="button" class="st" data-go="2"><b>1</b>Register</button>
                        <button type="button" class="st" data-go="3"><b>2</b>Supervisor</button>
                        <button type="button" class="st" data-go="4"><b>3</b>Dept Head</button>
                        <button type="button" class="st" data-go="5"><b>4</b>Exec Asst</button>
                        <button type="button" class="st" data-go="6"><b>5</b>DMO</button>
                        <button type="button" class="st" data-go="7"><b>6</b>PMD</button>
                        <button type="button" class="st" data-go="8"><b>7</b>NSSA</button>
                        <button type="button" class="st" data-go="9" style="background: #d1fae5; border-color: #059669;"><b><i class="fa-solid fa-eye" style="font-size: 9px;"></i></b>HSC</button>
                    </nav>

                    <div class="diagram" id="diagram2" data-path="all">

                        <!-- Emergency Response (Side-protruding) -->
                        <div style="position: relative; display: flex; justify-content: center; align-items: center; margin: 20px 0;">
                            <!-- Left side: Emergency Treatment -->
                            <div style="position: absolute; left: 0; transform: translateX(-110%); width: 215px;">
                                <div class="node parallel-animate" data-seq="0" data-step="1" style="--c:#dc2626; --soft:#fee2e2;">
                                    <span class="badge">0a</span>
                                    <span class="node-ico"><i class="fa-solid fa-truck-medical"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title" style="font-size: 12px;">Emergency Treatment</div>
                                        <div class="node-sub" style="font-size: 10px;">Casualty/Transfer</div>
                                    </div>
                                </div>
                                <!-- Animated connecting line -->
                                <div style="position: absolute; top: 50%; right: -20px; width: 20px; height: 2px; background: var(--line-strong);">
                                    <div class="data-packet" style="top: -3px; left: 0;"></div>
                                </div>
                            </div>

                            <!-- Center: Injury occurs -->
                            <div class="node" data-seq="1" data-step="1" style="--c:#3b82f6; --soft:#eff6ff; position: relative; z-index: 2;">
                                <span class="badge">0</span>
                                <span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
                                <div class="node-txt">
                                    <div class="node-title">Injury Occurs</div>
                                    <div class="node-sub">Worker injured at district/mission hospital</div>
                                </div>
                                <!-- Pulse indicators -->
                                <div style="position: absolute; left: 0; top: 50%; width: 10px; height: 10px; margin: -5px 0 0 -15px; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                                <div style="position: absolute; right: 0; top: 50%; width: 10px; height: 10px; margin: -5px -15px 0 0; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                            </div>

                            <!-- Right side: Statutory Alerts -->
                            <div style="position: absolute; right: 0; transform: translateX(110%); width: 215px;">
                                <div class="node parallel-animate" data-seq="0" data-step="1" style="--c:#dc2626; --soft:#fee2e2;">
                                    <span class="badge">0b</span>
                                    <span class="node-ico"><i class="fa-solid fa-shield"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title" style="font-size: 12px;">Statutory Alerts</div>
                                        <div class="node-sub" style="font-size: 10px;">ZRP & NSSA (24hrs)</div>
                                    </div>
                                </div>
                                <!-- Animated connecting line -->
                                <div style="position: absolute; top: 50%; left: -20px; width: 20px; height: 2px; background: var(--line-strong);">
                                    <div class="data-packet" style="top: -3px; left: 0; animation-delay: 0.1s;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.2s;"></div>
                        </div>

                        <!-- Register Case -->
                        <div class="node" data-seq="2" data-step="2" style="--c:#0ea5e9; --soft:#e0f2fe;">
                            <span class="badge">1</span>
                            <span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Register the Injury</div>
                                <div class="node-sub">Logged by worker, witness, or health staff</div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.4s;"></div>
                        </div>

                        <!-- Step 3: Report to Immediate Supervisor -->
                        <div class="node" data-seq="3" data-step="3" style="--c:#8b5cf6; --soft:#f3e8ff;">
                            <span class="badge">2</span>
                            <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Report to Immediate Supervisor</div>
                                <div class="node-sub">Line manager notified about the incident</div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.5s;"></div>
                        </div>

                        <!-- Step 4: Departmental Head -->
                        <div class="node" data-seq="4" data-step="4" style="--c:#10b981; --soft:#d1fae5;">
                            <span class="badge">3</span>
                            <span class="node-ico"><i class="fa-solid fa-users"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Departmental Head</div>
                                <div class="node-sub">Reviews the case and forwards the report</div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.6s;"></div>
                        </div>

                        <!-- Step 5: Through Departmental Structure -->
                        <div style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 2px solid #10b981; border-radius: 16px; padding: 20px; margin: 20px 0;">
                            <div style="font-weight: 800; color: #065f46; margin-bottom: 12px; font-size: 13px; text-align: center; text-transform: uppercase; letter-spacing: 1px;">
                                <i class="fa-solid fa-sitemap"></i> Through the Departmental Structure
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); gap: 8px; margin-top: 12px;">
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-stethoscope" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Clinical Services
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-user-nurse" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Nursing Services
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-pills" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Pharmacy
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-hospital-user" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Health Services Admin
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-sack-dollar" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Finance
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-users" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Human Resources
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-flask" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Laboratory
                                </div>
                                <div style="background: white; padding: 8px 10px; border-radius: 8px; border: 1px solid #10b981; text-align: center; font-size: 10px; font-weight: 600; color: #047857;">
                                    <i class="fa-solid fa-shield-halved" style="display: block; font-size: 14px; margin-bottom: 4px;"></i>
                                    Risk Management
                                </div>
                            </div>
                            <div style="margin-top: 12px; padding: 8px 12px; background: #ecfdf5; border-radius: 8px; text-align: center; font-size: 10px; color: #065f46; font-style: italic;">
                                Case routed through relevant departments based on incident type
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.7s;"></div>
                        </div>

                        <!-- Step 6: Executive Assistant -->
                        <div class="node" data-seq="5" data-step="5" style="--c:#3b82f6; --soft:#dbeafe;">
                            <span class="badge">4</span>
                            <span class="node-ico"><i class="fa-solid fa-clipboard-user"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Executive Assistant</div>
                                <div class="node-sub">Coordinates process and submits report to DMO</div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.8s;"></div>
                        </div>

                        <!-- Decision: Hospital Type -->
                        <div class="node decision" data-seq="6" data-step="6">
                            <span class="badge"><i class="fa-solid fa-code-branch"></i></span>
                            <span class="node-ico"><i class="fa-solid fa-circle-question"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Hospital Type?</div>
                                <div class="node-sub">District (MoHCC) or Mission (ZACH)</div>
                            </div>
                        </div>

                        <!-- Branches: District vs Mission -->
                        <div class="branches">
                            <!-- Left: District Hospital -->
                            <div class="branch" data-branch="district">
                                <div class="branch-head"><i class="fa-solid fa-building"></i> District Hospital (MoHCC)</div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.9s;"></div>
                                </div>
                                <div class="node" data-seq="7" data-step="6" style="--c:#059669; --soft:#d1fae5;">
                                    <span class="badge">5</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">District Medical Officer (DMO)</div>
                                        <div class="node-sub">Reviews and approves report</div>
                                    </div>
                                </div>
                                <div class="branch-note" style="margin-top: 8px; font-size: 10px; color: #047857; font-weight: 600;">
                                    <i class="fa-solid fa-check-circle"></i> Per official IOD flow: DMO ensures follow-up actions
                                </div>
                                <div class="join"></div>
                            </div>

                            <!-- Right: Mission Hospital -->
                            <div class="branch" data-branch="mission">
                                <div class="branch-head"><i class="fa-solid fa-church"></i> Mission Hospital (ZACH)</div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.0s;"></div>
                                </div>
                                <div class="node" data-seq="8" data-step="6" style="--c:#10b981; --soft:#d1fae5;">
                                    <span class="badge">5a</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">Medical Superintendent</div>
                                        <div class="node-sub">Mission authority sign-off</div>
                                    </div>
                                </div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.1s;"></div>
                                </div>
                                <div class="node" data-seq="9" data-step="6" style="--c:#10b981; --soft:#d1fae5;">
                                    <span class="badge">5b</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">DMO Countersign</div>
                                        <div class="node-sub">District oversight & HSC link</div>
                                    </div>
                                </div>
                                <div class="join"></div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.2s;"></div>
                        </div></div></div>

                        <!-- Provincial Medical Director -->
                        <section class="stage" style="--c:#4f46e5; --soft:#eef2ff;">
                            <div class="stage-body">
                                <div class="node" data-seq="10" data-step="7" style="--c:#4f46e5; --soft:#eef2ff;">
                                    <span class="badge">6</span>
                                    <span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">Provincial Medical Director (PMD)</div>
                                        <div class="node-sub">Provincial-level review and endorsement</div>
                                    </div>
                                </div>

                                <!-- CC Notification -->
                                <div style="margin-top: 16px; padding: 10px 14px; background: #fef3c7; border: 1px dashed #f59e0b; border-radius: 10px; max-width: 360px; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-copy" style="color: #d97706; font-size: 16px;"></i>
                                    <div style="font-size: 11.5px; color: #92400e;">
                                        <strong style="font-weight: 700;">CC: HSC National IOD Unit</strong><br>
                                        <span style="font-size: 10.5px; color: #b45309;">Approves IOD leave & benefits</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.4s;"></div>
                        </div></div></div>

                        <!-- NSSA Compensation -->
                        <section class="stage">
                            <div class="stage-body">
                                <div class="node final" data-seq="11" data-step="8" style="--c:#047857; --soft:#ecfdf5;">
                                    <span class="badge">7</span>
                                    <span class="node-ico"><i class="fa-solid fa-landmark-flag"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">NSSA WCIF</div>
                                        <div class="node-sub">External compensation (within 14 days)</div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <!-- Health Service Commission - Oversight Panel -->
                        <div style="margin-top: 40px; padding: 24px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 2px solid #059669; border-radius: 16px; position: relative;">
                            <!-- Oversight badge -->
                            <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #059669; color: white; padding: 4px 16px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                                <i class="fa-solid fa-eye"></i> OVERSIGHT & ACCOUNTABILITY
                            </div>

                            <!-- HSC Panel -->
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px; margin-top: 12px;">
                                <div class="node" style="--c:#047857; --soft:#ecfdf5; border: 3px solid #059669; box-shadow: 0 8px 30px rgba(5, 150, 105, 0.3); max-width: 500px;">
                                    <span class="badge" style="background: #059669; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.2);">
                                        <i class="fa-solid fa-landmark"></i>
                                    </span>
                                    <span class="node-ico" style="background: #d1fae5; color: #047857;"><i class="fa-solid fa-users-gear"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title" style="font-size: 16px;">Health Service Commission (HSC)</div>
                                        <div class="node-sub" style="color: #047857; font-weight: 600;">Accounting Manager of All Cases</div>
                                    </div>
                                </div>

                                <!-- Description Box -->
                                <div style="max-width: 600px; text-align: center; padding: 16px 20px; background: white; border-radius: 12px; border: 1px dashed #059669;">
                                    <div style="display: flex; align-items: start; gap: 12px;">
                                        <i class="fa-solid fa-circle-info" style="color: #059669; font-size: 20px; margin-top: 2px; flex-shrink: 0;"></i>
                                        <div style="text-align: left;">
                                            <div style="font-weight: 700; color: #047857; margin-bottom: 6px; font-size: 13px;">
                                                Bird's Eye View of All Cases
                                            </div>
                                            <div style="font-size: 12px; color: #065f46; line-height: 1.6;">
                                                The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. 
                                                It tracks case progress, ensures compliance, and provides accountability across all facility levels. 
                                                While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Visual representation of oversight -->
                                <div style="display: flex; gap: 8px; align-items: center; margin-top: 8px;">
                                    <div style="width: 80px; height: 2px; background: linear-gradient(90deg, transparent, #059669);"></div>
                                    <div style="font-size: 10px; color: #059669; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap;">
                                        <i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE
                                    </div>
                                    <div style="width: 80px; height: 2px; background: linear-gradient(90deg, #059669, transparent);"></div>
                                </div>
                            </div>
                        </div>

                        <div class="legend" aria-label="Legend">
                            <span><i class="dot" style="background:#3b82f6"></i> Hospital</span>
                            <span><i class="dot" style="background:#8b5cf6"></i> Verification</span>
                            <span><i class="dot" style="background:#0ea5e9"></i> District</span>
                            <span><i class="dot" style="background:#10b981"></i> Mission</span>
                            <span><i class="dot" style="background:#4f46e5"></i> Provincial</span>
                            <span><i class="dot" style="background:#059669"></i> HSC Oversight</span>
                            <span><i class="fa-solid fa-circle-info"></i> DMO = District Medical Officer · WCIF = Workers' Compensation Insurance Fund</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ================= Level 3 ================= -->
            <div id="tertiary" class="tab-content" role="tabpanel" aria-labelledby="tab-tertiary">
                <div class="cbody">
                    <div class="coming-soon">
                        <div class="big"><i class="fa-solid fa-hospital-user"></i></div>
                        <h3>Level 3: Tertiary Level Facilities</h3>
                        <div class="chips"><span class="chip">Provincial Hospitals</span><span class="chip">General Hospitals</span></div>
                        <span class="pill-soon"><i class="fa-solid fa-hourglass-half"></i> Official workflow diagram coming soon</span>
                        <div class="ghost" aria-hidden="true"><div style="width:200px"></div><div style="width:2px;height:22px"></div><div style="width:240px"></div><div style="width:2px;height:22px"></div><div style="width:180px"></div></div>
                    </div>
                </div>
            </div>

            <!-- ================= Level 4 ================= -->
            <div id="quaternary" class="tab-content" role="tabpanel" aria-labelledby="tab-quaternary">
                <div class="cbody">
                    <div class="coming-soon">
                        <div class="big"><i class="fa-solid fa-building"></i></div>
                        <h3>Level 4: Quaternary Level Facilities</h3>
                        <div class="chips"><span class="chip">Central Hospitals</span><span class="chip">Specialised Hospitals</span></div>
                        <span class="pill-soon"><i class="fa-solid fa-hourglass-half"></i> Official workflow diagram coming soon</span>
                        <div class="ghost" aria-hidden="true"><div style="width:200px"></div><div style="width:2px;height:22px"></div><div style="width:240px"></div><div style="width:2px;height:22px"></div><div style="width:180px"></div></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        (function () {
            'use strict';

            /* ---------- Tabs (accessible, keyboard + hash aware) ---------- */
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[role="tab"]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('.tab-content'));

            function activate(tab, focus) {
                tabs.forEach(function (t) {
                    var on = t === tab;
                    t.classList.toggle('active', on);
                    t.setAttribute('aria-selected', on ? 'true' : 'false');
                    t.tabIndex = on ? 0 : -1;
                });
                panels.forEach(function (p) {
                    p.classList.toggle('active', p.id === tab.getAttribute('aria-controls'));
                });
                if (focus) tab.focus();
                stopWalk();
                try { history.replaceState(null, '', '#' + tab.dataset.level); } catch (e) {}
            }

            tabs.forEach(function (tab, i) {
                tab.addEventListener('click', function () { activate(tab); });
                tab.addEventListener('keydown', function (e) {
                    var n = null;
                    if (e.key === 'ArrowRight') n = tabs[(i + 1) % tabs.length];
                    if (e.key === 'ArrowLeft') n = tabs[(i - 1 + tabs.length) % tabs.length];
                    if (e.key === 'Home') n = tabs[0];
                    if (e.key === 'End') n = tabs[tabs.length - 1];
                    if (n) { e.preventDefault(); activate(n, true); }
                });
            });

            var initial = tabs.filter(function (t) { return t.dataset.level === location.hash.slice(1); })[0];
            if (initial) activate(initial);

            /* ---------- Path filter ---------- */
            var diagram = document.getElementById('diagram');
            var branches = Array.prototype.slice.call(diagram.querySelectorAll('.branch'));
            var segBtns = Array.prototype.slice.call(document.querySelectorAll('#pathSeg button'));

            segBtns.forEach(function (b) {
                b.addEventListener('click', function () {
                    var p = b.dataset.path;
                    diagram.dataset.path = p;
                    segBtns.forEach(function (x) { x.classList.toggle('on', x === b); });
                    branches.forEach(function (br) {
                        br.classList.toggle('dim', p !== 'all' && br.dataset.branch !== p);
                    });
                    stopWalk();
                });
            });

            /* ---------- Stepper: jump to step ---------- */
            var stepBtns = Array.prototype.slice.call(document.querySelectorAll('#stepper .st'));

            function markStep(n, done) {
                stepBtns.forEach(function (b) {
                    var v = +b.dataset.go;
                    b.classList.toggle('on', v === n);
                    b.classList.toggle('done', !!done && v < n);
                });
            }

            stepBtns.forEach(function (b) {
                b.addEventListener('click', function () {
                    stopWalk();
                    var n = +b.dataset.go;
                    var nodes = Array.prototype.slice.call(diagram.querySelectorAll('.node[data-step="' + n + '"]'))
                        .filter(function (el) { return !el.closest('.branch.dim'); });
                    if (!nodes.length) return;
                    markStep(n);
                    nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    nodes.forEach(function (el) {
                        el.classList.remove('pulse');
                        void el.offsetWidth;
                        el.classList.add('pulse');
                    });
                });
            });

            /* ---------- Guided walkthrough ---------- */
            var playBtn = document.getElementById('playBtn');
            var timer = null, seq = 0, MAX_SEQ = 10;

            function clearState() {
                diagram.querySelectorAll('.node').forEach(function (n) { n.classList.remove('active', 'done', 'pulse'); });
                markStep(-1);
            }

            function setPlaying(on) {
                playBtn.querySelector('i').className = on ? 'fa-solid fa-stop' : 'fa-solid fa-play';
                playBtn.querySelector('span').textContent = on ? 'Stop' : 'Walk through';
            }

            function stopWalk() {
                if (timer) { clearInterval(timer); timer = null; setPlaying(false); }
            }

            function tick() {
                // mark previous as done
                diagram.querySelectorAll('.node.active').forEach(function (n) { n.classList.remove('active'); n.classList.add('done'); });
                seq++;
                if (seq > MAX_SEQ) { stopWalk(); markStep(9, true); stepBtns.forEach(function (b) { b.classList.add('done'); b.classList.remove('on'); }); return; }
                var nodes = Array.prototype.slice.call(diagram.querySelectorAll('.node[data-seq="' + seq + '"]'))
                    .filter(function (el) { return !el.closest('.branch.dim'); });
                if (!nodes.length) { return tick(); }
                nodes.forEach(function (n) { n.classList.add('active'); });
                markStep(+nodes[0].dataset.step, true);
                nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            playBtn.addEventListener('click', function () {
                if (timer) { stopWalk(); return; }
                clearState();
                seq = 0;
                setPlaying(true);
                tick();
                timer = setInterval(tick, 1300);
            });

            /* ---------- Level 2: Path filter ---------- */
            var diagram2 = document.getElementById('diagram2');
            if (diagram2) {
                var branches2 = Array.prototype.slice.call(diagram2.querySelectorAll('.branch'));
                var segBtns2 = Array.prototype.slice.call(document.querySelectorAll('#pathSeg2 button'));

                segBtns2.forEach(function (b) {
                    b.addEventListener('click', function () {
                        var p = b.dataset.path;
                        diagram2.dataset.path = p;
                        segBtns2.forEach(function (x) { x.classList.toggle('on', x === b); });
                        branches2.forEach(function (br) {
                            br.classList.toggle('dim', p !== 'all' && br.dataset.branch !== p);
                        });
                        stopWalk2();
                    });
                });
            }

            /* ---------- Level 2: Stepper ---------- */
            var stepBtns2 = Array.prototype.slice.call(document.querySelectorAll('#stepper2 .st'));

            function markStep2(n, done) {
                stepBtns2.forEach(function (b) {
                    var v = +b.dataset.go;
                    b.classList.toggle('on', v === n);
                    b.classList.toggle('done', !!done && v < n);
                });
            }

            stepBtns2.forEach(function (b) {
                b.addEventListener('click', function () {
                    stopWalk2();
                    var n = +b.dataset.go;
                    var nodes = Array.prototype.slice.call(diagram2.querySelectorAll('.node[data-step="' + n + '"]'))
                        .filter(function (el) { return !el.closest('.branch.dim'); });
                    if (!nodes.length) return;
                    markStep2(n);
                    nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    nodes.forEach(function (el) {
                        el.classList.remove('pulse');
                        void el.offsetWidth;
                        el.classList.add('pulse');
                    });
                });
            });

            /* ---------- Level 2: Guided walkthrough ---------- */
            var playBtn2 = document.getElementById('playBtn2');
            var timer2 = null, seq2 = 0, MAX_SEQ2 = 10;

            function clearState2() {
                if (diagram2) {
                    diagram2.querySelectorAll('.node').forEach(function (n) { n.classList.remove('active', 'done', 'pulse'); });
                }
                markStep2(-1);
            }

            function setPlaying2(on) {
                playBtn2.querySelector('i').className = on ? 'fa-solid fa-stop' : 'fa-solid fa-play';
                playBtn2.querySelector('span').textContent = on ? 'Stop' : 'Walk through';
            }

            function stopWalk2() {
                if (timer2) { clearInterval(timer2); timer2 = null; setPlaying2(false); }
            }

            function tick2() {
                diagram2.querySelectorAll('.node.active').forEach(function (n) { n.classList.remove('active'); n.classList.add('done'); });
                seq2++;
                if (seq2 > MAX_SEQ2) { stopWalk2(); markStep2(7, true); stepBtns2.forEach(function (b) { b.classList.add('done'); b.classList.remove('on'); }); return; }
                var nodes = Array.prototype.slice.call(diagram2.querySelectorAll('.node[data-seq="' + seq2 + '"]'))
                    .filter(function (el) { return !el.closest('.branch.dim'); });
                if (!nodes.length) { return tick2(); }
                nodes.forEach(function (n) { n.classList.add('active'); });
                markStep2(+nodes[0].dataset.step, true);
                nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            if (playBtn2) {
                playBtn2.addEventListener('click', function () {
                    if (timer2) { stopWalk2(); return; }
                    clearState2();
                    seq2 = 0;
                    setPlaying2(true);
                    tick2();
                    timer2 = setInterval(tick2, 1300);
                });
            }

            /* ---------- Print ---------- */
            document.getElementById('printBtn').addEventListener('click', function () { window.print(); });
        })();
    </script>
</body>
</html>