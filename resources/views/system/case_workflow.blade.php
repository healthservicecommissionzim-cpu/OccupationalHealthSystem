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
        /* ---------- Mission Hospital organogram ---------- */
        .org-btn { margin-top: 10px; display: inline-flex; align-items: center; gap: 7px; padding: 7px 13px; border-radius: 999px; border: 1px solid #10b981; background: #ecfdf5; color: #047857; font-size: 11.5px; font-weight: 750; cursor: pointer; transition: all .2s; }
        .org-btn:hover { background: #10b981; color: #fff; }
        .org-linkbar { display: flex; justify-content: flex-end; margin: -6px 0 14px; animation: fade .3s ease; }
        .org-linkbar[hidden] { display: none; }
        .org-link { display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 750; color: #047857; text-decoration: none; padding: 7px 14px; border-radius: 999px; background: #ecfdf5; border: 1px solid #a7f3d0; transition: all .2s; }
        .org-link:hover { background: #10b981; border-color: #10b981; color: #fff; }
        .org-modal { position: fixed; inset: 0; z-index: 100; display: flex; align-items: center; justify-content: center; padding: 24px; background: rgba(16,26,49,.55); backdrop-filter: blur(3px); }
        .org-modal[hidden] { display: none; }
        .org-panel { background: #fff; border-radius: 18px; width: min(1600px, 98%); max-height: 95vh; display: flex; flex-direction: column; box-shadow: 0 30px 80px rgba(16,26,49,.4); overflow: hidden; animation: fade .25s ease; }
        .org-head { display: flex; justify-content: space-between; gap: 16px; padding: 20px 24px 14px; border-bottom: 1px solid var(--line); }
        .org-head h3 { font-size: 18px; font-weight: 800; color: var(--ink); display: flex; align-items: center; gap: 10px; }
        .org-head h3 i { color: #10b981; }
        .org-head p { font-size: 12px; color: var(--muted); margin-top: 3px; }
        .org-x { width: 34px; height: 34px; border-radius: 50%; border: 1px solid var(--line); background: #fff; font-size: 18px; cursor: pointer; color: #5d687b; flex: none; }
        .org-x:hover { background: #f1f5f9; }
        .org-bar { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; padding: 12px 24px; background: #fbfcfd; border-bottom: 1px solid var(--line); }
        .org-bar input[type=search] { flex: 1; min-width: 180px; max-width: 320px; padding: 8px 12px; border: 1px solid #ccd6df; border-radius: 9px; font: inherit; font-size: 12.5px; }
        .org-chk { font-size: 12px; font-weight: 650; color: #4e596c; display: inline-flex; gap: 7px; align-items: center; cursor: pointer; }
        .org-count { font-size: 11.5px; color: var(--muted); font-weight: 600; }
        .org-body { padding: 22px 24px; overflow-x: auto; overflow-y: auto; }
        .org { min-width: fit-content; }
        .org-grid { display: flex; flex-wrap: nowrap; gap: 10px; margin-top: 0; padding-top: 14px; }
        
        /* Horizontal scroll indicator */
        .org-body::-webkit-scrollbar { height: 10px; width: 10px; }
        .org-body::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .org-body::-webkit-scrollbar-thumb { background: #10b981; border-radius: 10px; }
        .org-body::-webkit-scrollbar-thumb:hover { background: #059669; }
        
        .org-foot { padding: 11px 24px; border-top: 1px solid var(--line); font-size: 11.5px; color: var(--muted); display: flex; gap: 18px; flex-wrap: wrap; align-items: center; }
        .org-foot .sw { display: inline-block; width: 12px; height: 12px; border-radius: 3px; vertical-align: -2px; margin-right: 6px; }

        .org-top { display: flex; justify-content: center; align-items: center; gap: 0; }
        .org-top .ea-wrap { display: flex; align-items: center; }
        .org-top .ea-wrap::before { content: ""; width: 26px; border-top: 2px solid var(--line-strong); }
        .org-bus { width: 2px; height: 26px; background: var(--line-strong); margin: 0 auto; }
        .org-busline { height: 2px; background: var(--line-strong); margin: 0 auto 0; width: calc(100% - 80px); }
        .org-card { border: 1px solid var(--line); border-radius: 12px; padding: 10px 10px 11px; background: #fff; position: relative; width: 180px; flex-shrink: 0; }
        .org-card::before { content: ""; position: absolute; left: 50%; top: -14px; height: 14px; border-left: 2px solid var(--line-strong); }
        .org-card > .role.head { display: block; text-align: center; font-weight: 750; margin-bottom: 7px; background: #f1f5f9; border-color: #d6dee8; font-size: 11px; padding: 5px 8px; }
        .role { display: inline-block; padding: 5px 8px; border: 1px solid #cdd8e4; border-radius: 7px; background: #fff; color: var(--ink); font-size: 11px; font-weight: 600; line-height: 1.3; transition: all .2s; }
        .role.g { background: #dcfce7; border-color: #86efac; }
        .role.u { font-style: italic; color: #64748b; border-style: dashed; }
        .role.big { background: #064e3b; border-color: #064e3b; color: #fff; font-size: 13px; font-weight: 800; padding: 9px 16px; border-radius: 11px; }
        .role.ea { background: #eff6ff; border-color: #93c5fd; }
        .org ul { list-style: none; margin: 0; padding-left: 16px; }
        .org li { position: relative; padding-top: 4px; font-size: 11px; }
        .org li::before { content: ""; position: absolute; left: -10px; top: 0; bottom: 0; border-left: 2px solid var(--line-strong); }
        .org li:last-child::before { bottom: auto; height: 19px; }
        .org li::after { content: ""; position: absolute; left: -10px; top: 19px; width: 10px; border-top: 2px solid var(--line-strong); }
        .org.show-heads .org-card > .role.head { background: #10b981; border-color: #059669; color: #fff; }
        .org.searching .role { opacity: .3; }
        .org.searching .role.hit { opacity: 1; background: #fef3c7; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.25); }
        .org-scan { text-align: center; }
        .org-scan img { max-width: 100%; border: 1px solid var(--line); border-radius: 10px; }
        .org-scan p { font-size: 11.5px; color: var(--muted); margin-top: 8px; }
        .route-note-org { display: block; margin-top: 4px; font-size: 10.5px; font-weight: 600; color: #15803d; }
        @media (max-width: 650px) { .org-modal { padding: 8px; } .org-body { padding: 16px 12px; } .org-busline { display: none; } }
        @media print { .org-modal, .org-btn { display: none !important; } }

        .branch .fill { flex: 1; width: 2px; background: var(--line-strong); min-height: 14px; }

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
                <a href="{{ route('dashboards.super_admin') }}" class="btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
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
                    <div class="org-linkbar" id="orgLinkBar" hidden>
                        <a href="#" class="org-link" id="orgOpen"><i class="fa-solid fa-sitemap"></i> View Mission Hospital organogram <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <nav class="stepper" id="stepper2" aria-label="Jump to step">
                        <button type="button" class="st" data-go="1"><b>0</b>Emergency</button>
                        <button type="button" class="st" data-go="2"><b>1</b>Register</button>
                        <button type="button" class="st" data-go="3"><b>2</b>Supervisor</button>
                        <button type="button" class="st" data-go="4"><b>3</b>DMO</button>
                        <button type="button" class="st" data-go="5"><b>4</b>PMD</button>
                        <button type="button" class="st" data-go="6" style="background: #d1fae5; border-color: #059669;"><b><i class="fa-solid fa-eye" style="font-size: 9px;"></i></b>HSC</button>
                    </nav>

                    <div class="diagram" id="diagram2" data-path="all">
                    <div class="stage-body">

                        <!-- Injury Occurs -->
                        <div class="node" data-seq="1" data-step="1" style="--c:#3b82f6; --soft:#eff6ff;">
                            <span class="badge">0</span>
                            <span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Injury Occurs</div>
                                <div class="node-sub">Worker injured at district/mission hospital</div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.2s;"></div>
                        </div>

                        <!-- Register node with side branches -->
                        <div style="position: relative; display: flex; justify-content: center; align-items: center; margin: 20px 0;">
                            <!-- Left side: Emergency Treatment -->
                            <div style="position: absolute; left: 0; transform: translateX(-110%); width: 215px;">
                                <div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626; --soft:#fee2e2;">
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

                            <!-- Center: Register node -->
                            <div class="node" data-seq="2" data-step="2" style="--c:#0ea5e9; --soft:#e0f2fe; position: relative; z-index: 2;">
                                <span class="badge">1</span>
                                <span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
                                <div class="node-txt">
                                    <div class="node-title">Register the Injury</div>
                                    <div class="node-sub">Logged in system by worker or witness</div>
                                </div>
                                <!-- Pulse indicator showing data flowing out to sides -->
                                <div style="position: absolute; left: 0; top: 50%; width: 10px; height: 10px; margin: -5px 0 0 -15px; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                                <div style="position: absolute; right: 0; top: 50%; width: 10px; height: 10px; margin: -5px -15px 0 0; border-radius: 50%; background: var(--brand); animation: pulse 2s ease-in-out infinite;"></div>
                            </div>

                            <!-- Right side: Statutory Alerts -->
                            <div style="position: absolute; right: 0; transform: translateX(110%); width: 215px;">
                                <div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626; --soft:#fee2e2;">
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
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.4s;"></div>
                        </div>

                        <!-- Immediate Supervisor, with Departmental Head copied (not part of the chain) -->
                        <div style="position: relative; display: flex; justify-content: center;">
                            <div class="node" data-seq="4" data-step="3" style="--c:#8b5cf6; --soft:#f3e8ff;">
                            <span class="badge">2</span>
                            <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Immediate Supervisor</div>
                                <div class="node-sub">Line manager notified</div>
                            </div>
                        </div>
                            <div style="position: absolute; right: 0; transform: translateX(110%); top: 50%; margin-top: -30px; width: 215px;">
                                <div style="padding: 10px 14px; background: #fef3c7; border: 1px dashed #f59e0b; border-radius: 10px; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-copy" style="color: #d97706; font-size: 16px;"></i>
                                    <div style="font-size: 11.5px; color: #92400e;">
                                        <strong style="font-weight: 700;">CC: Departmental Head</strong><br>
                                        <span style="font-size: 10.5px; color: #b45309;">Receives a copy only</span>
                                    </div>
                                </div>
                                <div style="position: absolute; top: 50%; left: -20px; width: 20px; border-top: 2px dashed #f59e0b;"></div>
                            </div>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.5s;"></div>
                        </div>

                        <!-- Through Departments (simple note) -->
                        <div style="text-align: center; padding: 12px 20px; margin: 10px auto; max-width: 480px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; font-size: 11.5px; color: #166534; font-weight: 600;">
                            <i class="fa-solid fa-route"></i> <span id="routeNote">Routed through relevant departments (HR, Finance, Nursing, etc.)</span>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.7s;"></div>
                        </div>

                        <!-- Decision: Hospital Type -->
                        <div class="node decision" data-seq="5" data-step="4">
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
                                <div class="branch-head" style="visibility:hidden;" aria-hidden="true">&nbsp;</div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.9s;"></div>
                                </div>
                                <div class="node" data-seq="6" data-step="4" style="--c:#0ea5e9; --soft:#e0f2fe;">
                                    <span class="badge">3a</span>
                                    <span class="node-ico"><i class="fa-solid fa-users"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">District HR</div>
                                        <div class="node-sub">MoHCC District Human Resources</div>
                                    </div>
                                </div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.95s;"></div>
                                </div>
                                <div class="node" data-seq="7" data-step="4" style="--c:#059669; --soft:#d1fae5;">
                                    <span class="badge">3b</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">District Medical Officer (DMO)</div>
                                        <div class="node-sub">Reviews and approves report</div>
                                    </div>
                                </div>
                                <div class="branch-note" style="margin-top: 8px; font-size: 10px; color: #047857; font-weight: 600;">
                                    <i class="fa-solid fa-check-circle"></i> Per official IOD flow: DMO ensures follow-up actions
                                </div>
                                <div class="fill"></div>
                                <div class="join"></div>
                            </div>

                            <!-- Right: Mission Hospital -->
                            <div class="branch" data-branch="mission">
                                <div class="branch-head"><i class="fa-solid fa-users"></i> HR</div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.0s;"></div>
                                </div>
                                <div class="node" data-seq="6" data-step="4" style="--c:#10b981; --soft:#d1fae5;">
                                    <span class="badge">3a</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">Medical Superintendent</div>
                                        <div class="node-sub">Heads the hospital · all department heads report here</div>
                                    </div>
                                </div>
                                <div class="link" style="position: relative;">
                                    <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.1s;"></div>
                                </div>
                                <div class="node" data-seq="7" data-step="4" style="--c:#10b981; --soft:#d1fae5;">
                                    <span class="badge">3b</span>
                                    <span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">DMO</div>
                                        <div class="node-sub">District Medical Officer</div>
                                    </div>
                                </div>
                                <div class="join"></div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.2s;"></div>
                        </div></div></div>

                        <!-- Provincial Medical Director -->
                        <div class="node" data-seq="8" data-step="5" style="--c:#4f46e5; --soft:#eef2ff;">
                            <span class="badge">4</span>
                            <span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Provincial Medical Director (PMD)</div>
                                <div class="node-sub">Provincial-level review</div>
                            </div>
                        </div>

                        <!-- CC: HR copied by the PMD -->
                        <div style="margin: 16px auto 0; padding: 10px 14px; background: #fef3c7; border: 1px dashed #f59e0b; border-radius: 10px; max-width: 360px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-copy" style="color: #d97706; font-size: 16px;"></i>
                            <div style="font-size: 11.5px; color: #92400e;">
                                <strong style="font-weight: 700;">CC: HR</strong><br>
                                <span style="font-size: 10.5px; color: #b45309;">PMD copies HR</span>
                            </div>
                        </div>

                        <!-- Health Service Commission - Oversight Panel -->
                        <div style="width: 100%; margin-top: 40px; padding: 24px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 2px solid #059669; border-radius: 16px; position: relative;">
                            <!-- Oversight badge -->
                            <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #059669; color: white; padding: 4px 16px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                                <i class="fa-solid fa-eye"></i> OVERSIGHT & ACCOUNTABILITY
                            </div>

                            <!-- HSC Panel -->
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px; margin-top: 12px;">
                                <div class="node" data-seq="9" data-step="6" style="--c:#047857; --soft:#ecfdf5; border: 3px solid #059669; box-shadow: 0 8px 30px rgba(5, 150, 105, 0.3); max-width: 500px;">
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

                        </div><!-- /stage-body -->

                        <div class="legend" aria-label="Legend">
                            <span><i class="dot" style="background:#3b82f6"></i> Hospital</span>
                            <span><i class="dot" style="background:#8b5cf6"></i> Verification</span>
                            <span><i class="dot" style="background:#0ea5e9"></i> District</span>
                            <span><i class="dot" style="background:#10b981"></i> Mission</span>
                            <span><i class="dot" style="background:#4f46e5"></i> Provincial</span>
                            <span><i class="dot" style="background:#059669"></i> HSC Oversight</span>
                            <span><i class="fa-solid fa-circle-info"></i> DMO = District Medical Officer</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- ================= Level 3 ================= -->
            <div id="tertiary" class="tab-content" role="tabpanel" aria-labelledby="tab-tertiary">
                <div class="cbody">
                    <div class="flow-wrap">
                        <!-- Injury Occurs -->
                        <div class="node" data-seq="1" data-step="0" style="--c:#dc2626; --soft:#fee2e2;">
                            <span class="badge">0</span>
                            <span class="node-ico"><i class="fa-solid fa-triangle-exclamation"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Injury Occurs</div>
                                <div class="node-sub">Accident or incident happens</div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.1s;"></div>
                        </div></div></div>

                        <!-- Register the Injury -->
                        <div class="node" data-seq="2" data-step="1" style="--c:#ea580c; --soft:#ffedd5;">
                            <span class="badge">1</span>
                            <span class="node-ico"><i class="fa-solid fa-clipboard-list"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Register the Injury</div>
                                <div class="node-sub">Record incident details</div>
                            </div>
                        </div>

                        <div class="branches side-prong">
                            <div class="branch" data-branch="left">
                                <div class="fill"></div>
                                <div class="node tiny" style="--c:#dc2626; --soft:#fee2e2;">
                                    <span class="badge">0a</span>
                                    <span class="node-ico"><i class="fa-solid fa-truck-medical"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">Emergency Treatment</div>
                                        <div class="node-sub">Casualty/Transfer</div>
                                    </div>
                                </div>
                            </div>
                            <div class="branch" data-branch="right">
                                <div class="fill"></div>
                                <div class="node tiny" style="--c:#ea580c; --soft:#ffedd5;">
                                    <span class="badge">1a</span>
                                    <span class="node-ico"><i class="fa-solid fa-file-medical"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title">OHS Accident Book</div>
                                        <div class="node-sub">Log in facility register</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.3s;"></div>
                        </div></div></div>

                        <!-- Immediate Supervisor -->
                        <div class="node" data-seq="3" data-step="2" style="--c:#2563eb; --soft:#dbeafe;">
                            <span class="badge">2</span>
                            <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Immediate Supervisor</div>
                                <div class="node-sub">First-line acknowledgment</div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.5s;"></div>
                        </div></div></div>

                        <!-- Departmental Head -->
                        <div class="node" data-seq="4" data-step="3" style="--c:#7c3aed; --soft:#f3e8ff;">
                            <span class="badge">3</span>
                            <span class="node-ico"><i class="fa-solid fa-user-gear"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Departmental Head</div>
                                <div class="node-sub">Department-level review</div>
                            </div>
                        </div>

                        <!-- Through Departments (simple note) -->
                        <div style="text-align: center; padding: 12px 20px; margin: 10px auto; max-width: 480px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 10px; font-size: 11.5px; color: #166534; font-weight: 600;">
                            <i class="fa-solid fa-route"></i> <span>Routed through relevant departments (HR, Finance, Nursing, etc.)</span>
                        </div>

                        <div class="link" style="position: relative;">
                            <div class="data-packet" style="top: 0; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.7s;"></div>
                        </div>

                        <!-- Medical Superintendent -->
                        <div class="node" data-seq="5" data-step="4" style="--c:#10b981; --soft:#d1fae5;">
                            <span class="badge">4</span>
                            <span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Medical Superintendent</div>
                                <div class="node-sub">Hospital head · oversees all departments</div>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 0.9s;"></div>
                        </div></div></div>

                        <!-- Provincial Medical Director -->
                        <div class="node" data-seq="6" data-step="5" style="--c:#4f46e5; --soft:#eef2ff;">
                            <span class="badge">5</span>
                            <span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
                            <div class="node-txt">
                                <div class="node-title">Provincial Medical Director (PMD)</div>
                                <div class="node-sub">Provincial-level review</div>
                            </div>
                        </div>

                        <!-- CC: HR copied by the PMD -->
                        <div style="margin: 16px auto 0; padding: 10px 14px; background: #fef3c7; border: 1px dashed #f59e0b; border-radius: 10px; max-width: 360px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-copy" style="color: #d97706; font-size: 16px;"></i>
                            <div style="font-size: 11.5px; color: #92400e;">
                                <strong style="font-weight: 700;">CC: HR</strong><br>
                                <span style="font-size: 10.5px; color: #b45309;">PMD copies HR</span>
                            </div>
                        </div>

                        <div class="between"><div class="handoff"><div class="link long" style="position: relative;">
                            <div class="data-packet" style="top: 10px; left: -3px; animation: dataFlowVertical 2s ease-in-out infinite; animation-delay: 1.1s;"></div>
                        </div></div></div>

                        <!-- Health Service Commission - Oversight Panel -->
                        <div style="width: 100%; margin-top: 40px; padding: 24px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 2px solid #059669; border-radius: 16px; position: relative;">
                            <!-- Oversight badge -->
                            <div style="position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: #059669; color: white; padding: 4px 16px; border-radius: 999px; font-size: 10px; font-weight: 800; letter-spacing: 1px; text-transform: uppercase;">
                                <i class="fa-solid fa-eye"></i> OVERSIGHT & ACCOUNTABILITY
                            </div>

                            <!-- HSC Panel -->
                            <div style="display: flex; flex-direction: column; align-items: center; gap: 16px; margin-top: 12px;">
                                <div class="node" data-seq="7" data-step="6" style="--c:#047857; --soft:#ecfdf5; border: 3px solid #059669; box-shadow: 0 8px 30px rgba(5, 150, 105, 0.3); max-width: 500px;">
                                    <span class="badge" style="background: #059669; box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.2);">
                                        <i class="fa-solid fa-landmark"></i>
                                    </span>
                                    <span class="node-ico" style="background: #d1fae5; color: #047857;"><i class="fa-solid fa-users-gear"></i></span>
                                    <div class="node-txt">
                                        <div class="node-title" style="font-size: 16px;">Health Service Commission (HSC)</div>
                                        <div class="node-sub" style="color: #047857; font-weight: 600;">Accounting Manager of All Cases</div>
                                    </div>
                                </div>

                                <div style="max-width: 480px; padding: 12px 18px; background: white; border: 1px solid #a7f3d0; border-radius: 8px; font-size: 11px; line-height: 1.6; color: #065f46;">
                                    <div style="margin-bottom: 6px; font-weight: 700; color: #047857;"><i class="fa-solid fa-info-circle"></i> HSC Mandate</div>
                                    <ul style="margin: 0; padding-left: 18px;">
                                        <li>Reviews compliance across all health facilities</li>
                                        <li>Tracks case outcomes and worker compensation</li>
                                        <li>Issues policy guidance to MoHCC and facilities</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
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


    <!-- Mission Hospital organogram viewer -->
    <div class="org-modal" id="orgModal" role="dialog" aria-modal="true" aria-labelledby="orgTitle" hidden>
        <div class="org-panel">
            <div class="org-head">
                <div>
                    <h3 id="orgTitle"><i class="fa-solid fa-sitemap"></i> Mission Hospital Organogram</h3>
                    <p>Rebuilt from the scanned copy stamped by the Health Service Commission Chairperson, 22 May 2025.</p>
                </div>
                <button type="button" class="org-x" id="orgClose" aria-label="Close organogram">&times;</button>
            </div>
            <div class="org-bar">
                <div class="seg" id="orgSeg" role="group" aria-label="View">
                    <button type="button" class="on" data-v="chart">Chart</button>
                    <button type="button" data-v="scan">Original scan</button>
                </div>
                <input type="search" id="orgSearch" placeholder="Find a role…" aria-label="Find a role" />
                <label class="org-chk"><input type="checkbox" id="orgHeads" /> Highlight department heads</label>
                <span class="org-count" id="orgCount"></span>
            </div>
            <div class="org-body">
                <div class="org" id="orgChart"></div>
                <div class="org-scan" id="orgScan" hidden>
                    <img src="data:image/jpeg;base64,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" alt="Scanned Mission Hospital organogram" />
                    <p>Original document as supplied (rotated upright). Use the Chart view for a readable version.</p>
                </div>
            </div>
            <div class="org-foot">
                <span><i class="sw" style="background:#dcfce7;border:1px solid #86efac"></i>Green box in the original scan</span>
                <span><i class="sw" style="background:#fff;border:1px dashed #94a3b8"></i>Box with no legible title</span>
                <span><i class="fa-solid fa-circle-info"></i> Every department head reports to the Medical Superintendent.</span>
                <span style="margin-left: auto; color: #10b981; font-weight: 700;"><i class="fa-solid fa-arrows-left-right"></i> Scroll horizontally to view all departments</span>
            </div>
        </div>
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
            var timer2 = null, seq2 = 0, MAX_SEQ2 = 9;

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
                if (seq2 > MAX_SEQ2) { stopWalk2(); markStep2(-1); stepBtns2.forEach(function (b) { b.classList.add('done'); b.classList.remove('on'); }); return; }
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

            /* ---------- Mission Hospital organogram ---------- */
            var ORG = {
                top: 'Medical Superintendent',
                side: 'Executive Assistant',
                heads: [
                    { n: 'Government Medical Officer', c: [ { n: 'Clinical Officer' }, { n: 'Social Worker', g: 1, c: [ { n: 'X-Ray Operator' } ] } ] },
                    { n: 'Physiotherapist / Occupational Therapist', c: [ { n: 'Rehabilitation Technician' }, { n: 'Audiologist', g: 1 } ] },
                    { n: 'Matron II', c: [
                        { n: 'Sister in Charge', c: [
                            { n: 'Registered General Nurse', c: [ { n: 'Primary Care Nurse', c: [ { n: 'Nurse Aide' } ] } ] },
                            { n: 'Specialist Nurse' } ] },
                        { n: 'Laboratory Technician' } ] },
                    { n: 'Health Promotion Officer', g: 1 },
                    { n: 'Communication & Advocacy Officer', g: 1 },
                    { n: 'Nursing Tutor', c: [ { n: 'Clinical Instructor' } ] },
                    { n: 'Hospital Administrator', c: [
                        { n: 'Administration Assistant', c: [
                            { n: 'IT / Records' }, { n: 'Librarian' }, { n: 'Store Person' }, { n: 'Mortuary Attendant' },
                            { n: 'Seamstress' }, { n: 'Warden' }, { n: 'General Hand' }, { n: 'Ambulance Driver' } ] },
                        { n: 'Loss Control Officer', c: [ { n: 'Security Guard' } ] },
                        { n: 'Hospital Food Services Supervisor', c: [ { n: '(title not legible)', u: 1, c: [ { n: 'Cook' } ] } ] } ] },
                    { n: 'Pharmacist', c: [ { n: 'Pharmacy Technician', c: [ { n: 'Dispensary Assistant' } ] } ] },
                    { n: 'Principal Human Resources Officer', c: [ { n: 'Human Resources Assistant' } ] },
                    { n: 'Mainstreaming, Inclusivity & Wellness (title partly legible)', g: 1, c: [
                        { n: 'Gender Mainstreaming & Inclusivity Officer', g: 1, c: [ { n: 'Wellness Officer', g: 1 } ] } ] },
                    { n: 'Principal Accountant', c: [ { n: 'Accounting Assistant' } ] },
                    { n: 'Procurement Officer' },
                    { n: 'Principal Tutor', c: [ { n: 'Senior Tutor', c: [ { n: 'Junior Tutor', c: [
                        { n: 'Clinical Instructor', c: [ { n: 'Executive Assistants' }, { n: 'Librarian' } ] } ] } ] } ] },
                    { n: 'Risk Management & Compliance Officer', g: 1, c: [ { n: 'Risk Management & Compliance Assistant', g: 1 } ] }
                ]
            };

            function role(text, cls) {
                var s = document.createElement('span');
                s.className = 'role' + (cls ? ' ' + cls : '');
                s.textContent = text;
                return s;
            }
            function tree(list) {
                var ul = document.createElement('ul');
                list.forEach(function (n) {
                    var li = document.createElement('li');
                    li.appendChild(role(n.n, (n.g ? 'g ' : '') + (n.u ? 'u' : '')));
                    if (n.c) li.appendChild(tree(n.c));
                    ul.appendChild(li);
                });
                return ul;
            }

            var orgModal = document.getElementById('orgModal');
            var orgChart = document.getElementById('orgChart');
            var orgBuilt = false;

            function buildOrg() {
                if (orgBuilt) return;
                orgBuilt = true;
                var top = document.createElement('div');
                top.className = 'org-top';
                top.appendChild(role(ORG.top, 'big'));
                var w = document.createElement('div'); w.className = 'ea-wrap'; w.appendChild(role(ORG.side, 'ea'));
                top.appendChild(w);
                orgChart.appendChild(top);
                var bus = document.createElement('div'); bus.className = 'org-bus'; orgChart.appendChild(bus);
                var line = document.createElement('div'); line.className = 'org-busline'; orgChart.appendChild(line);
                var grid = document.createElement('div'); grid.className = 'org-grid';
                ORG.heads.forEach(function (h) {
                    var card = document.createElement('div'); card.className = 'org-card';
                    card.appendChild(role(h.n, 'head' + (h.g ? ' g' : '')));
                    if (h.c) card.appendChild(tree(h.c));
                    grid.appendChild(card);
                });
                orgChart.appendChild(grid);
            }

            var lastFocus = null;
            function openOrg() {
                buildOrg();
                lastFocus = document.activeElement;
                orgModal.hidden = false;
                document.body.style.overflow = 'hidden';
                document.getElementById('orgClose').focus();
            }
            function closeOrg() {
                orgModal.hidden = true;
                document.body.style.overflow = '';
                if (lastFocus && lastFocus.focus) lastFocus.focus();
            }
            var orgOpenBtn = document.getElementById('orgOpen');
            if (orgOpenBtn) orgOpenBtn.addEventListener('click', function (e) { e.preventDefault(); openOrg(); });
            document.getElementById('orgClose').addEventListener('click', closeOrg);
            orgModal.addEventListener('click', function (e) { if (e.target === orgModal) closeOrg(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !orgModal.hidden) closeOrg(); });

            // chart / scan switch
            var orgSegBtns = Array.prototype.slice.call(document.querySelectorAll('#orgSeg button'));
            orgSegBtns.forEach(function (b) {
                b.addEventListener('click', function () {
                    orgSegBtns.forEach(function (x) { x.classList.toggle('on', x === b); });
                    var chart = b.dataset.v === 'chart';
                    orgChart.hidden = !chart;
                    document.getElementById('orgScan').hidden = chart;
                });
            });

            // highlight department heads
            document.getElementById('orgHeads').addEventListener('change', function () {
                orgChart.classList.toggle('show-heads', this.checked);
            });

            // search
            document.getElementById('orgSearch').addEventListener('input', function () {
                var q = this.value.trim().toLowerCase(), hits = 0;
                orgChart.classList.toggle('searching', !!q);
                orgChart.querySelectorAll('.role').forEach(function (r) {
                    var m = !!q && r.textContent.toLowerCase().indexOf(q) > -1;
                    r.classList.toggle('hit', m);
                    if (m) hits++;
                });
                document.getElementById('orgCount').textContent = q ? hits + ' match' + (hits === 1 ? '' : 'es') : '';
            });

            // Mission path: name the department heads from the organogram
            var routeNote = document.getElementById('routeNote');
            var routeDefault = routeNote ? routeNote.textContent : '';
            Array.prototype.slice.call(document.querySelectorAll('#pathSeg2 button')).forEach(function (b) {
                b.addEventListener('click', function () {
                    var lb = document.getElementById('orgLinkBar'); if (lb) lb.hidden = b.dataset.path !== 'mission';
                    if (!routeNote) return;
                    routeNote.textContent = b.dataset.path === 'mission'
                        ? 'Routed through relevant departments (per organogram): Matron II (Nursing), Hospital Administrator, Pharmacist, Principal HR Officer, Principal Accountant, Procurement Officer, Principal Tutor'
                        : routeDefault;
                });
            });

            /* ---------- Print ---------- */
            document.getElementById('printBtn').addEventListener('click', function () { window.print(); });
        })();
    </script>
</body>
</html>