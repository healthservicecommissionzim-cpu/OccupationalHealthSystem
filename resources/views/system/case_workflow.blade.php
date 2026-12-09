<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
<title>Case Workflow · System Configuration</title>
<meta name="claude:search" content="Interactive Case Workflow diagram for Injury on Duty reporting across Zimbabwe health facility levels: primary, secondary, tertiary and quaternary. Tabs, step navigation and guided walkthrough. Looks like a clean green flowchart dashboard." />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<script defer src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
<style>
:root{--brand:#079b6d;--brand-dark:#057a56;--brand-soft:#e9f8f3;--ink:#101a31;--text:#263149;--muted:#718096;--line:#e1e7ee;--line-strong:#cbd5e1;--bg:#f5f7fa;--amber:#f59e0b}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px);scroll-padding-top:env(safe-area-inset-top,0px)}
body{background:var(--bg);color:var(--text);font:14px/1.5 Inter,'Segoe UI',Arial,sans-serif;-webkit-font-smoothing:antialiased}
.page{max-width:1280px;margin:auto;padding:35px 25px 70px}
button{font-family:inherit}
:focus-visible{outline:3px solid rgba(7,155,109,.45);outline-offset:2px}
svg.svg-inline--fa{height:1em;width:1em;vertical-align:-.125em}
.header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:24px}
.head{display:flex;gap:14px}
.icon{width:48px;height:48px;flex:none;border-radius:13px;background:var(--brand-soft);color:var(--brand);display:grid;place-items:center;font-size:22px}
.title{color:var(--ink);font-size:26px;font-weight:800;letter-spacing:-.3px;line-height:1.2}
.sub{margin-top:5px;color:var(--muted);font-size:13px;max-width:560px}
.case{display:inline-block;margin-top:10px;padding:4px 10px;border-radius:6px;background:#eef2f6;color:#5d687b;font-size:11px;font-weight:700}
.actions{display:flex;gap:10px;flex-wrap:wrap}
.btn{padding:10px 16px;border:1px solid #ccd6df;border-radius:9px;background:#fff;color:var(--ink);font-weight:650;font-size:12px;text-decoration:none;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:7px;white-space:nowrap}
.btn:hover{background:#f8fafb;border-color:#b9c6d2}
.btn.primary{background:var(--brand);border-color:var(--brand);color:#fff}
.btn.primary:hover{background:var(--brand-dark)}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 8px 25px rgba(16,26,49,.06);overflow:hidden}
.tabs{display:flex;gap:6px;padding:0 18px;border-bottom:1px solid var(--line);overflow-x:auto;background:#fbfcfd}
.tab{padding:15px 18px;border:none;background:transparent;color:#8a95a5;font-size:12.5px;font-weight:650;cursor:pointer;border-bottom:3px solid transparent;transition:color .2s,border-color .2s;white-space:nowrap;display:inline-flex;align-items:center;gap:8px}
.tab .lvl{width:22px;height:22px;border-radius:50%;background:#eef2f6;color:#8a95a5;display:grid;place-items:center;font-size:11px;font-weight:800;transition:all .2s}
.tab small{font-weight:500;opacity:.75}
.tab.active{color:var(--brand);border-bottom-color:var(--brand)}
.tab.active .lvl{background:var(--brand);color:#fff}
.tab:hover:not(.active){color:#4e596c}
.tab-content{display:none}
.tab-content.active{display:block;animation:fade .35s ease}
@keyframes fade{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.cbody{padding:28px 30px 36px}
.toolbar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:22px}
.workflow-title{font-size:17px;font-weight:750;color:var(--ink);display:flex;align-items:center;gap:10px}
.workflow-title>svg,.workflow-title>i{color:var(--brand)}
.workflow-title small{display:block;font-size:12px;font-weight:500;color:var(--muted);margin-top:2px}
.tools{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.seg{display:inline-flex;background:#eef2f6;border-radius:10px;padding:3px}
.seg button{border:0;background:transparent;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:650;color:#5d687b;cursor:pointer;transition:all .2s}
.seg button.on{background:#fff;color:var(--ink);box-shadow:0 1px 4px rgba(16,26,49,.12)}
.stepper{display:flex;gap:6px;overflow-x:auto;padding:4px 2px 14px;margin-bottom:8px}
.st{flex:1 0 auto;min-width:96px;border:1px solid var(--line);background:#fff;border-radius:10px;padding:8px 10px;cursor:pointer;display:flex;align-items:center;gap:8px;text-align:left;transition:all .2s;font-size:11px;font-weight:650;color:#5d687b}
.st b{width:22px;height:22px;border-radius:50%;background:#eef2f6;display:grid;place-items:center;font-size:11px;color:#5d687b;flex:none;transition:all .2s}
.st:hover{border-color:var(--brand);color:var(--ink)}
.st.on{border-color:var(--brand);background:var(--brand-soft);color:var(--brand-dark)}
.st.on b{background:var(--brand);color:#fff}
.st.done b{background:#d1fae5;color:var(--brand-dark)}
.diagram{max-width:880px;margin:0 auto}
.stage{background:transparent;border:0;padding:0;position:relative}
.stage-body{display:flex;flex-direction:column;align-items:center}
.node{width:min(360px,100%);display:flex;align-items:center;gap:13px;padding:13px 16px;background:#fff;border:1.5px solid color-mix(in srgb,var(--c) 35%,white);border-radius:14px;box-shadow:0 2px 8px rgba(16,26,49,.06);position:relative;transition:transform .25s,box-shadow .25s,border-color .25s,opacity .3s;cursor:default}
.node:hover{transform:translateY(-2px);border-color:var(--c);box-shadow:0 8px 22px color-mix(in srgb,var(--c) 22%,transparent)}
.badge{width:32px;height:32px;border-radius:50%;flex:none;display:grid;place-items:center;background:var(--c);color:#fff;font-size:12px;font-weight:800;box-shadow:0 0 0 4px color-mix(in srgb,var(--c) 16%,white)}
.node-ico{width:38px;height:38px;border-radius:10px;flex:none;display:grid;place-items:center;background:var(--soft);color:var(--c);font-size:16px}
.node-txt{min-width:0}
.node-title{font-weight:750;font-size:14px;color:var(--ink);line-height:1.25}
.node-sub{font-size:11.5px;color:var(--muted);margin-top:2px;line-height:1.3}
.node.active{border-color:var(--c);box-shadow:0 0 0 4px color-mix(in srgb,var(--c) 25%,transparent),0 10px 26px color-mix(in srgb,var(--c) 28%,transparent);transform:scale(1.03);z-index:2}
.node.done::after{content:"✓";position:absolute;top:-8px;right:-8px;width:20px;height:20px;border-radius:50%;background:var(--brand);color:#fff;font-size:11px;font-weight:800;display:grid;place-items:center;border:2px solid #fff}
.node.pulse{animation:pulse .9s ease 2}
@keyframes pulse{50%{box-shadow:0 0 0 8px color-mix(in srgb,var(--c) 30%,transparent)}}
.node.decision{background:#fffbeb;border:2px dashed var(--amber);--c:#d97706;--soft:#fef3c7}
.node.decision .node-title{color:#92400e}
.node.decision .node-sub{color:#b45309}
.link{width:2px;height:30px;background:var(--line-strong);margin:0 auto;position:relative;flex:none}
.link::after{content:"";position:absolute;bottom:-1px;left:50%;transform:translateX(-50%);border:5px solid transparent;border-top:7px solid var(--line-strong);border-bottom:0}
.link.long{height:38px}
.between{display:flex;justify-content:center}
.handoff{display:flex;flex-direction:column;align-items:center}
.data-packet{position:absolute;width:8px;height:8px;border-radius:50%;background:var(--brand);box-shadow:0 0 8px rgba(7,155,109,.6);animation:dataFlow 3s ease-in-out infinite}
@keyframes dataFlow{0%{transform:translateX(-10px);opacity:0}10%{opacity:1}90%{opacity:1}100%{transform:translateX(calc(100% + 10px));opacity:0}}
@keyframes dataFlowVertical{0%{transform:translateY(-10px);opacity:0}10%{opacity:1}90%{opacity:1}100%{transform:translateY(calc(100% + 10px));opacity:0}}
.parallel-animate{animation:parallelGlow 3s ease-in-out infinite}
@keyframes parallelGlow{0%,100%{box-shadow:0 2px 8px rgba(16,26,49,.06)}50%{box-shadow:0 0 20px rgba(7,155,109,.4),0 2px 8px rgba(16,26,49,.06)}}
.branches{display:grid;grid-template-columns:1fr 1fr;width:100%}
.branch{position:relative;padding:34px 10px;display:flex;flex-direction:column;align-items:center;transition:opacity .3s,filter .3s}
.branch::before,.branch::after,.branch .join{content:"";position:absolute;background:var(--line-strong)}
.branch::before{top:0;height:2px}
.branch:first-child::before{left:50%;right:0}
.branch:last-child::before{left:0;right:50%}
.branch::after{top:0;left:calc(50% - 1px);width:2px;height:34px}
.branch .join{bottom:0;height:2px}
.branch:first-child .join{left:50%;right:0}
.branch:last-child .join{left:0;right:50%}
.branch .join::before{content:"";position:absolute;left:calc(50% - 1px);bottom:0;width:2px;height:34px;background:var(--line-strong)}
.branch:first-child .join::before{left:0}
.branch:last-child .join::before{left:auto;right:0}
.branch.dim{opacity:.28;filter:grayscale(1)}
.branch .fill{flex:1;width:2px;background:var(--line-strong);min-height:14px}
.branch-head{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:#fff;border:2px solid #3b82f6;color:#1e40af;font-weight:750;font-size:12.5px;text-align:center}
.branch .node{width:min(300px,100%)}
.branch-note{font-size:11px;color:var(--muted);margin:7px 0 0;text-align:center;max-width:260px}
.legend{display:flex;gap:18px;flex-wrap:wrap;justify-content:center;margin-top:26px;padding-top:18px;border-top:1px dashed var(--line);font-size:11.5px;color:var(--muted);font-weight:600}
.legend span{display:inline-flex;align-items:center;gap:7px}
.legend i.dot{width:10px;height:10px;border-radius:50%;display:inline-block}
.coming-soon{text-align:center;padding:60px 20px 50px;max-width:520px;margin:auto}
.coming-soon .big{width:92px;height:92px;border-radius:26px;background:#f1f5f9;color:#94a3b8;display:grid;place-items:center;font-size:38px;margin:0 auto 22px}
.coming-soon h3{font-size:22px;font-weight:800;color:var(--ink);margin-bottom:8px}
.chips{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin:12px 0 20px}
.chip{padding:5px 12px;border-radius:999px;background:#eef2f6;color:#4e596c;font-size:12px;font-weight:650}
.pill-soon{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border-radius:999px;background:#fffbeb;border:1px dashed var(--amber);color:#92400e;font-size:12px;font-weight:700}
.ghost{margin:28px auto 0;display:flex;flex-direction:column;align-items:center;gap:10px;opacity:.55}
.ghost div{height:14px;border-radius:7px;background:linear-gradient(90deg,#eef2f6,#f8fafc,#eef2f6);background-size:200% 100%;animation:shimmer 1.6s infinite linear}
@keyframes shimmer{to{background-position:-200% 0}}
.cc{padding:10px 14px;background:#fef3c7;border:1px dashed #f59e0b;border-radius:10px;display:flex;align-items:center;gap:10px;font-size:11.5px;color:#92400e}
.cc svg,.cc i{color:#d97706;font-size:16px}
.cc small{font-size:10.5px;color:#b45309}
.routebox{text-align:center;padding:12px 20px;margin:10px auto;max-width:480px;background:#f0fdf4;border:1px solid #86efac;border-radius:10px;font-size:11.5px;color:#166534;font-weight:600}
.hsc{width:100%;margin-top:40px;padding:24px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px solid #059669;border-radius:16px;position:relative}
.hsc-badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:#059669;color:#fff;padding:4px 16px;border-radius:999px;font-size:10px;font-weight:800;letter-spacing:1px;text-transform:uppercase;white-space:nowrap}
.hsc-in{display:flex;flex-direction:column;align-items:center;gap:16px;margin-top:12px}
.hsc .node{border:3px solid #059669;box-shadow:0 8px 30px rgba(5,150,105,.3);max-width:500px;width:100%}
.hsc-desc{max-width:600px;padding:16px 20px;background:#fff;border-radius:12px;border:1px dashed #059669;display:flex;align-items:flex-start;gap:12px}
.hsc-desc>svg,.hsc-desc>i{color:#059669;font-size:20px;margin-top:2px;flex-shrink:0}
.hsc-desc b.h{display:block;font-weight:700;color:#047857;margin-bottom:6px;font-size:13px}
.hsc-desc div{font-size:12px;color:#065f46;line-height:1.6}
.hsc-mon{display:flex;gap:8px;align-items:center;margin-top:8px}
.hsc-mon span{font-size:10px;color:#059669;font-weight:700;letter-spacing:.5px}
.hsc-mon i.l{width:80px;height:2px;display:block;background:linear-gradient(90deg,transparent,#059669)}
.hsc-mon i.r{width:80px;height:2px;display:block;background:linear-gradient(90deg,#059669,transparent)}
.side{position:absolute;width:215px}
.side.l{left:0;transform:translateX(-110%)}
.side.r{right:0;transform:translateX(110%)}
.side .tick{position:absolute;top:50%;width:20px;height:2px;background:var(--line-strong)}
.side.l .tick{right:-20px}
.side.r .tick{left:-20px}
.side .node{width:100%}
.mid{position:relative;display:flex;justify-content:center;align-items:center;margin:20px 0}
@media(max-width:900px){.hsc-mon i{width:30px!important}}
@media(max-width:720px){
.branches{grid-template-columns:1fr}
.branch::before,.branch .join{display:none}
.branch{padding:20px 0}
.branch::after{height:20px}
.branch .join::before{display:none}
.branch+.branch{border-top:1px dashed var(--line-strong)}
.side{position:static;transform:none!important;width:100%;max-width:300px;margin:10px auto}
.side .tick{display:none}
.mid{flex-direction:column;gap:10px}
}
@media(max-width:650px){
.page{padding:22px 14px 50px}
.header{flex-direction:column}
.actions{width:100%}
.actions .btn{flex:1;justify-content:center}
.cbody{padding:20px 14px 26px}
.title{font-size:22px}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}html{scroll-behavior:auto}}
@media print{
body{background:#fff}
.actions,.tabs,.toolbar .tools,.stepper{display:none!important}
.card{box-shadow:none;border:0}
.tab-content{display:none!important}
.tab-content.active{display:block!important}
.node,.stage{break-inside:avoid}
}
</style>
</head>
<body>
<div class="page">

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

<main class="card">
<div class="tabs" role="tablist" aria-label="Facility levels">
<button class="tab active" role="tab" id="tab-primary" aria-selected="true" aria-controls="primary" data-level="primary"><span class="lvl">1</span> Primary <small>(RHC, Clinics)</small></button>
<button class="tab" role="tab" id="tab-secondary" aria-selected="false" aria-controls="secondary" data-level="secondary" tabindex="-1"><span class="lvl">2</span> Secondary <small>(District)</small></button>
<button class="tab" role="tab" id="tab-tertiary" aria-selected="false" aria-controls="tertiary" data-level="tertiary" tabindex="-1"><span class="lvl">3</span> Tertiary <small>(Provincial)</small></button>
<button class="tab" role="tab" id="tab-quaternary" aria-selected="false" aria-controls="quaternary" data-level="quaternary" tabindex="-1"><span class="lvl">4</span> Quaternary <small>(Central)</small></button>
<button class="tab" role="tab" id="tab-complete" aria-selected="false" aria-controls="complete" data-level="complete" tabindex="-1" style="border-left:2px solid var(--line-strong)"><span class="lvl" style="background:linear-gradient(135deg,#079b6d,#4f46e5);color:#fff"><i class="fa-solid fa-layer-group" style="font-size:11px"></i></span> Complete Flow <small>(All Levels)</small></button>
</div>

<!-- ================= Level 1: Primary ================= -->
<div id="primary" class="tab-content active" role="tabpanel" aria-labelledby="tab-primary">
<div class="cbody">
<div class="toolbar">
<div class="workflow-title">
<i class="fa-solid fa-house-chimney-medical"></i>
<div>Injury on Duty (IOD) Reporting Flow<small>Primary-level health facilities in Zimbabwe</small></div>
</div>
<div class="tools">
<div class="seg" role="group" aria-label="Highlight facility path" id="pathSeg">
<button type="button" class="on" data-path="all">Both paths</button>
<button type="button" data-path="hospital">Polyclinic / Rural Hosp.</button>
<button type="button" data-path="rhc">RHC / Clinic / Post</button>
</div>
<button type="button" class="btn primary" id="playBtn"><span class="ico">▶</span> <span class="lbl">Walk through</span></button>
</div>
</div>

<nav class="stepper" id="stepper" aria-label="Jump to step">
<button type="button" class="st" data-go="1"><b>1</b>Injury</button>
<button type="button" class="st" data-go="2"><b>2</b>Register</button>
<button type="button" class="st" data-go="3"><b>3</b>Response</button>
<button type="button" class="st" data-go="4"><b>4</b>Facility type</button>
<button type="button" class="st" data-go="5"><b>5</b>District HR</button>
<button type="button" class="st" data-go="6"><b>6</b>DMO</button>
<button type="button" class="st" data-go="7"><b>7</b>PMD</button>
<button type="button" class="st" data-go="8" style="background:#d1fae5;border-color:#059669"><b><i class="fa-solid fa-eye" style="font-size:9px"></i></b>HSC Oversight</button>
</nav>

<div class="diagram" id="diagram" data-path="all">
<section class="stage">
<div class="stage-body">
<div class="node" data-seq="1" data-step="1" style="--c:#3b82f6;--soft:#eff6ff">
<span class="badge">1</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">Health worker is injured on duty</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.1s"></div></div>

<div class="mid">
<div class="side l">
<div class="node parallel-animate" data-seq="3" data-step="3" style="--c:#10b981;--soft:#d1fae5">
<span class="badge">3a</span><span class="node-ico"><i class="fa-solid fa-truck-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Immediate Response</div><div class="node-sub" style="font-size:10px">First aid care</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0"></div></div>
</div>
<div class="node" data-seq="2" data-step="2" style="--c:#3b82f6;--soft:#eff6ff;position:relative;z-index:2">
<span class="badge">2</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title">Register the Injury</div><div class="node-sub">Record the case in the system</div></div>
<div style="position:absolute;left:0;top:50%;width:10px;height:10px;margin:-5px 0 0 -15px;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
<div style="position:absolute;right:0;top:50%;width:10px;height:10px;margin:-5px -15px 0 0;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
</div>
<div class="side r">
<div class="node parallel-animate" data-seq="3" data-step="3" style="--c:#f59e0b;--soft:#fef3c7">
<span class="badge">3b</span><span class="node-ico"><i class="fa-solid fa-users-viewfinder"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Witness Statements</div><div class="node-sub" style="font-size:10px">Collect reports</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0;animation-delay:.1s"></div></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.3s"></div></div>

<div class="node decision" data-seq="4" data-step="4">
<span class="badge"><i class="fa-solid fa-code-branch"></i></span><span class="node-ico"><i class="fa-solid fa-circle-question"></i></span>
<div class="node-txt"><div class="node-title">4. What Type of Facility?</div><div class="node-sub">Decision: determines who reviews first</div></div>
</div>

<div class="branches">
<div class="branch" data-branch="hospital">
<div class="branch-head"><i class="fa-solid fa-hospital"></i> Polyclinic / Rural Hospital</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.5s"></div></div>
<div class="node" data-seq="5" data-step="4" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">4a</span><span class="node-ico"><i class="fa-solid fa-clipboard-check"></i></span>
<div class="node-txt"><div class="node-title">Departmental Supervisor</div><div class="node-sub">First-line review</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.7s"></div></div>
<div class="node" data-seq="6" data-step="4" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">4b</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Facility Manager / Matron</div><div class="node-sub">Facility-level review</div></div>
</div>
<div class="join"></div>
</div>
<div class="branch" data-branch="rhc">
<div class="branch-head"><i class="fa-solid fa-house-medical"></i> RHC / Clinic / Health Post</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.6s"></div></div>
<div class="node" data-seq="5" data-step="4" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">4a</span><span class="node-ico"><i class="fa-solid fa-user-nurse"></i></span>
<div class="node-txt"><div class="node-title">Sister-in-Charge</div><div class="node-sub">Goes directly to District HR</div></div>
</div>
<div class="fill"></div>
<div class="join"></div>
</div>
</div>
</div>
</section>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.9s"></div></div></div></div>

<section class="stage"><div class="stage-body">
<div class="node" data-seq="7" data-step="5" style="--c:#db2777;--soft:#fdf2f8">
<span class="badge">5</span><span class="node-ico"><i class="fa-solid fa-users"></i></span>
<div class="node-txt"><div class="node-title">District HR</div><div class="node-sub">MoHCC District Human Resources</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.1s"></div></div>
<div class="node" data-seq="8" data-step="6" style="--c:#059669;--soft:#ecfdf5">
<span class="badge">6</span><span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
<div class="node-txt"><div class="node-title">DMO</div><div class="node-sub">District Medical Officer</div></div>
</div>
</div></section>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.3s"></div></div></div></div>

<section class="stage"><div class="stage-body">
<div class="node" data-seq="9" data-step="7" style="--c:#4f46e5;--soft:#eef2ff">
<span class="badge">7</span><span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
<div class="node-txt"><div class="node-title">PMD</div><div class="node-sub">Provincial Medical Director</div></div>
</div>
<div class="cc" style="margin-top:16px;max-width:360px"><i class="fa-solid fa-copy"></i><div><strong>CC: HR Notified</strong><br><small>HR receives copy to stay in the loop</small></div></div>
</div></section>

<div class="between"><div class="handoff"><div class="link long"></div></div></div>

<section class="stage"><div class="stage-body">
<div style="text-align:center;padding:20px;color:#64748b;font-size:13px;font-style:italic">Additional steps in the workflow are being finalized</div>
</div></section>

<div class="hsc" style="width:auto">
<div class="hsc-badge"><i class="fa-solid fa-eye"></i> Oversight &amp; Accountability</div>
<div class="hsc-in">
<div class="node" style="--c:#047857;--soft:#ecfdf5">
<span class="badge" style="background:#059669"><i class="fa-solid fa-landmark"></i></span>
<span class="node-ico" style="background:#d1fae5;color:#047857"><i class="fa-solid fa-users-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:16px">Health Service Commission (HSC)</div><div class="node-sub" style="color:#047857;font-weight:600">Accounting Manager of All Cases</div></div>
</div>
<div class="hsc-desc"><i class="fa-solid fa-circle-info"></i><div><b class="h">Bird’s Eye View of All Cases</b>The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. It tracks case progress, ensures compliance, and provides accountability across all facility levels. While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.</div></div>
<div class="hsc-mon"><i class="l"></i><span><i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE</span><i class="r"></i></div>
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
<div>Injury on Duty (IOD) Reporting Flow<small>Secondary-level facilities: District &amp; Mission Hospitals</small></div>
</div>
<div class="tools">
<div class="seg" role="group" aria-label="Highlight hospital path" id="pathSeg2">
<button type="button" class="on" data-path="all">Both paths</button>
<button type="button" data-path="district">District Hospital</button>
<button type="button" data-path="mission">Mission Hospital</button>
</div>
<button type="button" class="btn primary" id="playBtn2"><span class="ico">▶</span> <span class="lbl">Walk through</span></button>
</div>
</div>

<nav class="stepper" id="stepper2" aria-label="Jump to step">
<button type="button" class="st" data-go="1"><b>0</b>Emergency</button>
<button type="button" class="st" data-go="2"><b>1</b>Register</button>
<button type="button" class="st" data-go="3"><b>2</b>Supervisor</button>
<button type="button" class="st" data-go="4"><b>3</b>DMO</button>
<button type="button" class="st" data-go="5"><b>4</b>PMD</button>
<button type="button" class="st" data-go="6" style="background:#d1fae5;border-color:#059669"><b><i class="fa-solid fa-eye" style="font-size:9px"></i></b>HSC</button>
</nav>

<div class="diagram" id="diagram2" data-path="all">
<div class="stage-body">
<div class="node" data-seq="1" data-step="1" style="--c:#3b82f6;--soft:#eff6ff">
<span class="badge">0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">Worker injured at district/mission hospital</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.2s"></div></div>

<div class="mid">
<div class="side l">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0a</span><span class="node-ico"><i class="fa-solid fa-truck-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Emergency Treatment</div><div class="node-sub" style="font-size:10px">Casualty/Transfer</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0"></div></div>
</div>
<div class="node" data-seq="2" data-step="2" style="--c:#0ea5e9;--soft:#e0f2fe;position:relative;z-index:2">
<span class="badge">1</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title">Register the Injury</div><div class="node-sub">Logged in system by worker or witness</div></div>
<div style="position:absolute;left:0;top:50%;width:10px;height:10px;margin:-5px 0 0 -15px;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
<div style="position:absolute;right:0;top:50%;width:10px;height:10px;margin:-5px -15px 0 0;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
</div>
<div class="side r">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0b</span><span class="node-ico"><i class="fa-solid fa-shield"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Statutory Alerts</div><div class="node-sub" style="font-size:10px">ZRP &amp; NSSA (24hrs)</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0;animation-delay:.1s"></div></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.4s"></div></div>

<div style="position:relative;display:flex;justify-content:center">
<div class="node" data-seq="4" data-step="3" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">2</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Immediate Supervisor</div><div class="node-sub">Line manager notified</div></div>
</div>
<div class="side r" style="top:50%;margin-top:-30px">
<div class="cc"><i class="fa-solid fa-copy"></i><div><strong>CC: Departmental Head</strong><br><small>Receives a copy only</small></div></div>
<div style="position:absolute;top:50%;left:-20px;width:20px;border-top:2px dashed #f59e0b"></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.5s"></div></div>

<div class="routebox"><i class="fa-solid fa-route"></i> <span id="routeNote">Routed through relevant departments (HR, Finance, Nursing, etc.)</span></div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.7s"></div></div>

<div class="node decision" data-seq="5" data-step="4">
<span class="badge"><i class="fa-solid fa-code-branch"></i></span><span class="node-ico"><i class="fa-solid fa-circle-question"></i></span>
<div class="node-txt"><div class="node-title">Hospital Type?</div><div class="node-sub">District (MoHCC) or Mission (ZACH)</div></div>
</div>

<div class="branches">
<div class="branch" data-branch="district">
<div class="branch-head" style="visibility:hidden" aria-hidden="true">&nbsp;</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.9s"></div></div>
<div class="node" data-seq="6" data-step="4" style="--c:#0ea5e9;--soft:#e0f2fe">
<span class="badge">3a</span><span class="node-ico"><i class="fa-solid fa-users"></i></span>
<div class="node-txt"><div class="node-title">District HR</div><div class="node-sub">MoHCC District Human Resources</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.95s"></div></div>
<div class="node" data-seq="7" data-step="4" style="--c:#059669;--soft:#d1fae5">
<span class="badge">3b</span><span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
<div class="node-txt"><div class="node-title">District Medical Officer (DMO)</div><div class="node-sub">Reviews and approves report</div></div>
</div>
<div class="branch-note" style="margin-top:8px;font-size:10px;color:#047857;font-weight:600"><i class="fa-solid fa-check-circle"></i> Per official IOD flow: DMO ensures follow-up actions</div>
<div class="fill"></div>
<div class="join"></div>
</div>
<div class="branch" data-branch="mission">
<div class="branch-head"><i class="fa-solid fa-users"></i> HR</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1s"></div></div>
<div class="node" data-seq="6" data-step="4" style="--c:#10b981;--soft:#d1fae5">
<span class="badge">3a</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Medical Superintendent</div><div class="node-sub">Heads the hospital · all department heads report here</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.1s"></div></div>
<div class="node" data-seq="7" data-step="4" style="--c:#10b981;--soft:#d1fae5">
<span class="badge">3b</span><span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
<div class="node-txt"><div class="node-title">DMO</div><div class="node-sub">District Medical Officer</div></div>
</div>
<div class="join"></div>
</div>
</div>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.2s"></div></div></div></div>

<div class="node" data-seq="8" data-step="5" style="--c:#4f46e5;--soft:#eef2ff">
<span class="badge">4</span><span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
<div class="node-txt"><div class="node-title">Provincial Medical Director (PMD)</div><div class="node-sub">Provincial-level review</div></div>
</div>
<div class="cc" style="margin:16px auto 0;max-width:360px"><i class="fa-solid fa-copy"></i><div><strong>CC: HR</strong><br><small>PMD copies HR</small></div></div>

<div class="hsc">
<div class="hsc-badge"><i class="fa-solid fa-eye"></i> Oversight &amp; Accountability</div>
<div class="hsc-in">
<div class="node" data-seq="9" data-step="6" style="--c:#047857;--soft:#ecfdf5">
<span class="badge" style="background:#059669"><i class="fa-solid fa-landmark"></i></span>
<span class="node-ico" style="background:#d1fae5;color:#047857"><i class="fa-solid fa-users-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:16px">Health Service Commission (HSC)</div><div class="node-sub" style="color:#047857;font-weight:600">Accounting Manager of All Cases</div></div>
</div>
<div class="hsc-desc"><i class="fa-solid fa-circle-info"></i><div><b class="h">Bird’s Eye View of All Cases</b>The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. It tracks case progress, ensures compliance, and provides accountability across all facility levels. While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.</div></div>
<div class="hsc-mon"><i class="l"></i><span><i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE</span><i class="r"></i></div>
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
<span><i class="fa-solid fa-circle-info"></i> DMO = District Medical Officer</span>
</div>
</div>
</div>
</div>

<!-- ================= Level 3: Tertiary (same structure as the Mission flow) ================= -->
<div id="tertiary" class="tab-content" role="tabpanel" aria-labelledby="tab-tertiary">
<div class="cbody">
<div class="toolbar">
<div class="workflow-title">
<i class="fa-solid fa-city"></i>
<div>Injury on Duty (IOD) Reporting Flow<small>Tertiary-level facilities: Provincial Hospitals and General Hospitals</small></div>
</div>
<div class="tools">
<button type="button" class="btn primary" id="playBtn3"><span class="ico">▶</span> <span class="lbl">Walk through</span></button>
</div>
</div>

<nav class="stepper" id="stepper3" aria-label="Jump to step">
<button type="button" class="st" data-go="1"><b>0</b>Emergency</button>
<button type="button" class="st" data-go="2"><b>1</b>Register</button>
<button type="button" class="st" data-go="3"><b>2</b>Supervisor</button>
<button type="button" class="st" data-go="4"><b>3</b>Med. Superintendent</button>
<button type="button" class="st" data-go="5"><b>4</b>PMD</button>
<button type="button" class="st" data-go="6" style="background:#d1fae5;border-color:#059669"><b><i class="fa-solid fa-eye" style="font-size:9px"></i></b>HSC</button>
</nav>

<div class="diagram" id="diagram3">
<div class="stage-body">
<div class="node" data-seq="1" data-step="1" style="--c:#3b82f6;--soft:#eff6ff">
<span class="badge">0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">Worker injured at provincial hospital</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.2s"></div></div>

<div class="mid">
<div class="side l">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0a</span><span class="node-ico"><i class="fa-solid fa-notes-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Record First Aid</div><div class="node-sub" style="font-size:10px">Document treatment given</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0"></div></div>
</div>
<div class="node" data-seq="2" data-step="2" style="--c:#0ea5e9;--soft:#e0f2fe;position:relative;z-index:2">
<span class="badge">1</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title">Register the Injury</div><div class="node-sub">Logged in system by worker or witness</div></div>
<div style="position:absolute;left:0;top:50%;width:10px;height:10px;margin:-5px 0 0 -15px;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
<div style="position:absolute;right:0;top:50%;width:10px;height:10px;margin:-5px -15px 0 0;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
</div>
<div class="side r">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0b</span><span class="node-ico"><i class="fa-solid fa-users"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Witness Statement</div><div class="node-sub" style="font-size:10px">Collect witness accounts</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0;animation-delay:.1s"></div></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.4s"></div></div>

<div style="position:relative;display:flex;justify-content:center">
<div class="node" data-seq="4" data-step="3" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">2</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Immediate Supervisor</div><div class="node-sub">Line manager notified</div></div>
</div>
<div class="side r" style="top:50%;margin-top:-30px">
<div class="cc"><i class="fa-solid fa-copy"></i><div><strong>CC: Departmental Head</strong><br><small>Receives a copy only</small></div></div>
<div style="position:absolute;top:50%;left:-20px;width:20px;border-top:2px dashed #f59e0b"></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.5s"></div></div>

<div class="routebox"><i class="fa-solid fa-route"></i> <span>Routed through relevant departments (HR, Finance, Nursing, etc.)</span></div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.7s"></div></div>

<div class="node" data-seq="5" data-step="4" style="--c:#10b981;--soft:#d1fae5">
<span class="badge">3</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Medical Superintendent</div><div class="node-sub">Heads the hospital · all department heads report here</div></div>
</div>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.9s"></div></div></div></div>

<div class="node" data-seq="6" data-step="5" style="--c:#4f46e5;--soft:#eef2ff">
<span class="badge">4</span><span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
<div class="node-txt"><div class="node-title">Provincial Medical Director (PMD)</div><div class="node-sub">Provincial-level review</div></div>
</div>
<div class="cc" style="margin:16px auto 0;max-width:360px"><i class="fa-solid fa-copy"></i><div><strong>CC: HR</strong><br><small>PMD copies HR</small></div></div>

<div class="hsc">
<div class="hsc-badge"><i class="fa-solid fa-eye"></i> Oversight &amp; Accountability</div>
<div class="hsc-in">
<div class="node" data-seq="7" data-step="6" style="--c:#047857;--soft:#ecfdf5">
<span class="badge" style="background:#059669"><i class="fa-solid fa-landmark"></i></span>
<span class="node-ico" style="background:#d1fae5;color:#047857"><i class="fa-solid fa-users-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:16px">Health Service Commission (HSC)</div><div class="node-sub" style="color:#047857;font-weight:600">Accounting Manager of All Cases</div></div>
</div>
<div class="hsc-desc"><i class="fa-solid fa-circle-info"></i><div><b class="h">Bird’s Eye View of All Cases</b>The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. It tracks case progress, ensures compliance, and provides accountability across all facility levels. While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.</div></div>
<div class="hsc-mon"><i class="l"></i><span><i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE</span><i class="r"></i></div>
</div>
</div>
</div>

<div class="legend" aria-label="Legend">
<span><i class="dot" style="background:#3b82f6"></i> Hospital</span>
<span><i class="dot" style="background:#8b5cf6"></i> Verification</span>
<span><i class="dot" style="background:#10b981"></i> Medical Superintendent</span>
<span><i class="dot" style="background:#4f46e5"></i> Provincial</span>
<span><i class="dot" style="background:#059669"></i> HSC Oversight</span>
<span><i class="fa-solid fa-circle-info"></i> PMD = Provincial Medical Director</span>
</div>
</div>
</div>
</div>

<!-- ================= Level 4 ================= -->
<div id="quaternary" class="tab-content" role="tabpanel" aria-labelledby="tab-quaternary">
<div class="cbody">
<div class="toolbar">
<div class="workflow-title">
<i class="fa-solid fa-building"></i>
<div>Injury on Duty (IOD) Reporting Flow<small>Quaternary-level facilities: Central Hospitals and Specialised Hospitals</small></div>
</div>
<div class="tools">
<button type="button" class="btn primary" id="playBtn4"><span class="ico">▶</span> <span class="lbl">Walk through</span></button>
</div>
</div>

<nav class="stepper" id="stepper4" aria-label="Jump to step">
<button type="button" class="st" data-go="1"><b>0</b>Emergency</button>
<button type="button" class="st" data-go="2"><b>1</b>Register</button>
<button type="button" class="st" data-go="3"><b>2</b>Supervisor</button>
<button type="button" class="st" data-go="4"><b>3</b>Director</button>
<button type="button" class="st" data-go="5"><b>4</b>CMO</button>
<button type="button" class="st" data-go="6" style="background:#d1fae5;border-color:#059669"><b><i class="fa-solid fa-eye" style="font-size:9px"></i></b>HSC</button>
</nav>

<div class="diagram" id="diagram4">
<div class="stage-body">
<div class="node" data-seq="1" data-step="1" style="--c:#3b82f6;--soft:#eff6ff">
<span class="badge">0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">Worker injured at central/specialised hospital</div></div>
</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.2s"></div></div>

<div class="mid">
<div class="side l">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0a</span><span class="node-ico"><i class="fa-solid fa-notes-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Record First Aid</div><div class="node-sub" style="font-size:10px">Document treatment given</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0"></div></div>
</div>
<div class="node" data-seq="2" data-step="2" style="--c:#0ea5e9;--soft:#e0f2fe;position:relative;z-index:2">
<span class="badge">1</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title">Register the Injury</div><div class="node-sub">Logged in system by worker or witness</div></div>
<div style="position:absolute;left:0;top:50%;width:10px;height:10px;margin:-5px 0 0 -15px;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
<div style="position:absolute;right:0;top:50%;width:10px;height:10px;margin:-5px -15px 0 0;border-radius:50%;background:var(--brand);animation:pulse 2s ease-in-out infinite"></div>
</div>
<div class="side r">
<div class="node parallel-animate" data-seq="3" data-step="1" style="--c:#dc2626;--soft:#fee2e2">
<span class="badge">0b</span><span class="node-ico"><i class="fa-solid fa-users"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:12px">Witness Statement</div><div class="node-sub" style="font-size:10px">Collect witness accounts</div></div>
</div>
<div class="tick"><div class="data-packet" style="top:-3px;left:0;animation-delay:.1s"></div></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.4s"></div></div>

<div style="position:relative;display:flex;justify-content:center">
<div class="node" data-seq="4" data-step="3" style="--c:#8b5cf6;--soft:#f3e8ff">
<span class="badge">2</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title">Immediate Supervisor</div><div class="node-sub">Line manager notified</div></div>
</div>
<div class="side r" style="top:50%;margin-top:-30px">
<div class="cc"><i class="fa-solid fa-copy"></i><div><strong>CC: Departmental Head</strong><br><small>Receives a copy only</small></div></div>
<div style="position:absolute;top:50%;left:-20px;width:20px;border-top:2px dashed #f59e0b"></div>
</div>
</div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.5s"></div></div>

<div class="routebox"><i class="fa-solid fa-route"></i> <span>Routed through relevant departments (HR, Finance, Nursing, etc.)</span></div>

<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.7s"></div></div>

<!-- Decision: Department Type -->
<div class="node decision" data-seq="5" data-step="4">
<span class="badge"><i class="fa-solid fa-code-branch"></i></span>
<span class="node-ico"><i class="fa-solid fa-circle-question"></i></span>
<div class="node-txt">
<div class="node-title">Department Type?</div>
<div class="node-sub">Clinical or Non-Clinical</div>
</div>
</div>

<!-- Branches: Clinical vs Non-Clinical -->
<div class="branches">
<!-- Left: Clinical Departments -->
<div class="branch" data-branch="clinical">
<div class="branch-head">Clinical</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:.9s"></div></div>
<div class="node" data-seq="6" data-step="4" style="--c:#6366f1;--soft:#eef2ff">
<span class="badge">3a</span>
<span class="node-ico"><i class="fa-solid fa-user-doctor"></i></span>
<div class="node-txt">
<div class="node-title">Director Clinical Services</div>
<div class="node-sub">Clinical departments oversight</div>
</div>
</div>
<div class="fill"></div>
<div class="join"></div>
</div>

<!-- Right: Non-Clinical Departments -->
<div class="branch" data-branch="nonclinical">
<div class="branch-head">Non-Clinical</div>
<div class="link"><div class="data-packet" style="top:0;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.0s"></div></div>
<div class="node" data-seq="6" data-step="4" style="--c:#f59e0b;--soft:#fef3c7">
<span class="badge">3b</span>
<span class="node-ico"><i class="fa-solid fa-sack-dollar"></i></span>
<div class="node-txt">
<div class="node-title">Director Finance</div>
<div class="node-sub">Admin, Finance, Procurement</div>
</div>
</div>
<div class="fill"></div>
<div class="join"></div>
</div>
</div>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.1s"></div></div></div></div>

<div class="node" data-seq="7" data-step="5" style="--c:#10b981;--soft:#d1fae5">
<span class="badge">4</span><span class="node-ico"><i class="fa-solid fa-user-md"></i></span>
<div class="node-txt"><div class="node-title">Chief Medical Officer (CMO)</div><div class="node-sub">Central/Specialised hospital head</div></div>
</div>

<div class="between"><div class="handoff"><div class="link long"><div class="data-packet" style="top:10px;left:-3px;animation:dataFlowVertical 2s ease-in-out infinite;animation-delay:1.3s"></div></div></div></div>

<div class="hsc">
<div class="hsc-badge"><i class="fa-solid fa-eye"></i> Oversight &amp; Accountability</div>
<div class="hsc-in">
<div class="node" data-seq="8" data-step="6" style="--c:#047857;--soft:#ecfdf5">
<span class="badge" style="background:#059669"><i class="fa-solid fa-landmark"></i></span>
<span class="node-ico" style="background:#d1fae5;color:#047857"><i class="fa-solid fa-users-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:16px">Health Service Commission (HSC)</div><div class="node-sub" style="color:#047857;font-weight:600">Accounting Manager of All Cases</div></div>
</div>
<div class="hsc-desc"><i class="fa-solid fa-circle-info"></i><div><b class="h">Bird's Eye View of All Cases</b>The HSC maintains complete oversight and monitoring of <strong>all cases</strong> from registration through closure. It tracks case progress, ensures compliance, and provides accountability across all facility levels. While shown here for reference, HSC oversight is <strong>continuous throughout the entire workflow</strong>, not a final sequential step.</div></div>
<div class="hsc-mon"><i class="l"></i><span><i class="fa-solid fa-chart-line"></i> MONITORS FROM REGISTRATION TO CLOSURE</span><i class="r"></i></div>
</div>
</div>
</div>

<div class="legend" aria-label="Legend">
<span><i class="dot" style="background:#3b82f6"></i> Hospital</span>
<span><i class="dot" style="background:#8b5cf6"></i> Verification</span>
<span><i class="dot" style="background:#10b981"></i> Leadership</span>
<span><i class="dot" style="background:#047857"></i> Oversight</span>
</div>
</div>
</div>
</div>

<!-- ================= Complete Flow: All Levels Combined ================= -->
<div id="complete" class="tab-content" role="tabpanel" aria-labelledby="tab-complete">
<div class="cbody">
<div class="toolbar">
<div class="workflow-title">
<i class="fa-solid fa-layer-group"></i>
<div>Complete IOD Reporting Flow<small>Zimbabwe Health System - All 4 Levels Combined</small></div>
</div>
</div>

<div style="margin-bottom:20px;padding:16px;background:linear-gradient(135deg,#f0fdf4,#dbeafe);border:2px solid var(--brand);border-radius:12px">
<div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
<i class="fa-solid fa-info-circle" style="color:var(--brand);font-size:20px"></i>
<div style="font-size:13px;font-weight:700;color:var(--ink)">Understanding the Complete Workflow</div>
</div>
<div style="font-size:12px;color:var(--text);line-height:1.6">
This comprehensive view shows how injury cases flow through Zimbabwe's 4-level health facility hierarchy. Each level has its own reporting structure, with cases ultimately reaching the <strong>Health Service Commission (HSC)</strong> for oversight and accountability. The workflow varies by facility type and department.
</div>
</div>

<div class="diagram" id="diagram5">
<div class="stage-body">

<!-- LEVEL 1: PRIMARY -->
<div style="padding:20px;background:linear-gradient(135deg,#f0f9ff,#e0f2fe);border:2px solid #0ea5e9;border-radius:16px;margin-bottom:30px">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
<div style="width:32px;height:32px;border-radius:8px;background:#0ea5e9;color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px">1</div>
<div style="font-size:16px;font-weight:800;color:#075985">LEVEL 1: PRIMARY FACILITIES</div>
<div style="margin-left:auto;font-size:11px;color:#0369a1;font-weight:600">RHC • Clinics • Rural Hospitals • Polyclinics</div>
</div>

<div class="node" style="--c:#3b82f6;--soft:#dbeafe;margin-bottom:12px">
<span class="badge">1.0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">At primary facility</div></div>
</div>

<div style="display:flex;gap:12px;margin:12px 0">
<div class="node tiny" style="--c:#0ea5e9;--soft:#e0f2fe;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Register</div></div>
</div>
<div class="node tiny" style="--c:#0ea5e9;--soft:#e0f2fe;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Supervisor</div></div>
</div>
<div class="node tiny" style="--c:#0ea5e9;--soft:#e0f2fe;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Facility Head</div></div>
</div>
</div>

<div style="text-align:center;margin:12px 0;padding:8px;background:#f0f9ff;border:1px dashed #0ea5e9;border-radius:8px;font-size:11px;font-weight:600;color:#0369a1">
<i class="fa-solid fa-code-branch"></i> Splits: Polyclinic/Rural Hospital → <strong>MoH</strong> • RHC/Clinic → <strong>DMO</strong>
</div>

<div class="node" style="--c:#0ea5e9;--soft:#e0f2fe;max-width:400px;margin:12px auto 0">
<span class="badge">1.F</span><span class="node-ico"><i class="fa-solid fa-building-shield"></i></span>
<div class="node-txt"><div class="node-title">Ministry of Health (MoH) or DMO</div><div class="node-sub">Depending on facility type</div></div>
</div>
</div>

<!-- LEVEL 2: SECONDARY -->
<div style="padding:20px;background:linear-gradient(135deg,#fef3c7,#fef9c3);border:2px solid #f59e0b;border-radius:16px;margin-bottom:30px">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
<div style="width:32px;height:32px;border-radius:8px;background:#f59e0b;color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px">2</div>
<div style="font-size:16px;font-weight:800;color:#92400e">LEVEL 2: SECONDARY FACILITIES</div>
<div style="margin-left:auto;font-size:11px;color:#b45309;font-weight:600">District Hospitals • Mission Hospitals</div>
</div>

<div class="node" style="--c:#f59e0b;--soft:#fef3c7;margin-bottom:12px">
<span class="badge">2.0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">At secondary facility</div></div>
</div>

<div style="display:flex;gap:12px;margin:12px 0">
<div class="node tiny" style="--c:#f59e0b;--soft:#fef3c7;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Register</div></div>
</div>
<div class="node tiny" style="--c:#f59e0b;--soft:#fef3c7;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Supervisor</div></div>
</div>
<div class="node tiny" style="--c:#f59e0b;--soft:#fef3c7;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-gear"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Dept Head</div></div>
</div>
</div>

<div style="text-align:center;margin:12px 0;padding:8px;background:#fef9c3;border:1px dashed #f59e0b;border-radius:8px;font-size:11px;font-weight:600;color:#92400e">
<i class="fa-solid fa-code-branch"></i> Splits: District → <strong>District HR + DMO</strong> • Mission → <strong>Med. Superintendent + DMO</strong>
</div>

<div class="node" style="--c:#4f46e5;--soft:#eef2ff;max-width:400px;margin:12px auto 0">
<span class="badge">2.F</span><span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
<div class="node-txt"><div class="node-title">Provincial Medical Director (PMD)</div><div class="node-sub">Provincial-level review</div></div>
</div>
</div>

<!-- LEVEL 3: TERTIARY -->
<div style="padding:20px;background:linear-gradient(135deg,#f3e8ff,#ede9fe);border:2px solid #8b5cf6;border-radius:16px;margin-bottom:30px">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
<div style="width:32px;height:32px;border-radius:8px;background:#8b5cf6;color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px">3</div>
<div style="font-size:16px;font-weight:800;color:#5b21b6">LEVEL 3: TERTIARY FACILITIES</div>
<div style="margin-left:auto;font-size:11px;color:#6d28d9;font-weight:600">Provincial Hospitals • General Hospitals</div>
</div>

<div class="node" style="--c:#8b5cf6;--soft:#f3e8ff;margin-bottom:12px">
<span class="badge">3.0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">At tertiary facility</div></div>
</div>

<div style="display:flex;gap:12px;margin:12px 0">
<div class="node tiny" style="--c:#8b5cf6;--soft:#f3e8ff;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Register</div></div>
</div>
<div class="node tiny" style="--c:#8b5cf6;--soft:#f3e8ff;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Supervisor</div></div>
</div>
<div class="node tiny" style="--c:#8b5cf6;--soft:#f3e8ff;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Med. Supt</div></div>
</div>
</div>

<div class="node" style="--c:#4f46e5;--soft:#eef2ff;max-width:400px;margin:12px auto 0">
<span class="badge">3.F</span><span class="node-ico"><i class="fa-solid fa-stethoscope"></i></span>
<div class="node-txt"><div class="node-title">Provincial Medical Director (PMD)</div><div class="node-sub">Provincial-level review</div></div>
</div>
</div>

<!-- LEVEL 4: QUATERNARY -->
<div style="padding:20px;background:linear-gradient(135deg,#d1fae5,#a7f3d0);border:2px solid #10b981;border-radius:16px;margin-bottom:30px">
<div style="display:flex;align-items:center;gap:10px;margin-bottom:16px">
<div style="width:32px;height:32px;border-radius:8px;background:#10b981;color:#fff;display:grid;place-items:center;font-weight:800;font-size:14px">4</div>
<div style="font-size:16px;font-weight:800;color:#065f46">LEVEL 4: QUATERNARY FACILITIES</div>
<div style="margin-left:auto;font-size:11px;color:#047857;font-weight:600">Central Hospitals • Specialised Hospitals</div>
</div>

<div class="node" style="--c:#10b981;--soft:#d1fae5;margin-bottom:12px">
<span class="badge">4.0</span><span class="node-ico"><i class="fa-solid fa-user-injured"></i></span>
<div class="node-txt"><div class="node-title">Injury Occurs</div><div class="node-sub">At quaternary facility</div></div>
</div>

<div style="display:flex;gap:12px;margin:12px 0">
<div class="node tiny" style="--c:#10b981;--soft:#d1fae5;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-laptop-medical"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Register</div></div>
</div>
<div class="node tiny" style="--c:#10b981;--soft:#d1fae5;flex:1">
<span class="badge">→</span><span class="node-ico"><i class="fa-solid fa-user-tie"></i></span>
<div class="node-txt"><div class="node-title" style="font-size:11px">Supervisor</div></div>
</div>
</div>

<div style="text-align:center;margin:12px 0;padding:8px;background:#d1fae5;border:1px dashed #10b981;border-radius:8px;font-size:11px;font-weight:600;color:#065f46">
<i class="fa-solid fa-code-branch"></i> Splits: Clinical → <strong>Dir. Clinical Services</strong> • Non-Clinical → <strong>Dir. Finance</strong>
</div>

<div class="node" style="--c:#10b981;--soft:#d1fae5;max-width:400px;margin:12px auto 0">
<span class="badge">4.F</span><span class="node-ico"><i class="fa-solid fa-user-md"></i></span>
<div class="node-txt"><div class="node-title">Chief Medical Officer (CMO)</div><div class="node-sub">Central/Specialised hospital head</div></div>
</div>
</div>

<!-- FINAL: HSC OVERSIGHT -->
<div style="margin-top:40px;padding:28px;background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:3px solid #059669;border-radius:20px;text-align:center">
<div style="display:inline-flex;align-items:center;gap:8px;padding:6px 16px;background:#059669;color:#fff;border-radius:999px;font-size:11px;font-weight:800;letter-spacing:1px;margin-bottom:20px">
<i class="fa-solid fa-eye"></i> FINAL OVERSIGHT & ACCOUNTABILITY
</div>

<div class="node" style="--c:#047857;--soft:#ecfdf5;border:3px solid #059669;box-shadow:0 12px 40px rgba(5,150,105,0.3);max-width:600px;margin:0 auto">
<span class="badge" style="background:#059669;width:48px;height:48px;font-size:20px"><i class="fa-solid fa-landmark"></i></span>
<span class="node-ico" style="background:#d1fae5;color:#047857;width:56px;height:56px;font-size:24px"><i class="fa-solid fa-users-gear"></i></span>
<div class="node-txt">
<div class="node-title" style="font-size:18px;margin-bottom:4px">Health Service Commission (HSC)</div>
<div class="node-sub" style="color:#047857;font-weight:700;font-size:13px">Accounting Manager of All Cases Across All 4 Levels</div>
</div>
</div>

<div style="max-width:600px;margin:20px auto 0;padding:16px;background:#fff;border:2px solid #a7f3d0;border-radius:12px;text-align:left">
<div style="font-size:12px;font-weight:700;color:#047857;margin-bottom:8px"><i class="fa-solid fa-shield-halved"></i> HSC Responsibilities</div>
<ul style="margin:0;padding-left:20px;font-size:11px;line-height:1.8;color:#065f46">
<li>Monitors cases from <strong>all 4 facility levels</strong> (Primary → Secondary → Tertiary → Quaternary)</li>
<li>Ensures compliance with reporting procedures and timelines</li>
<li>Tracks worker compensation and case outcomes</li>
<li>Provides policy guidance to MoHCC and health facilities</li>
<li>Maintains oversight from <strong>registration through case closure</strong></li>
</ul>
</div>
</div>

</div>
</div>

<div style="margin-top:24px;padding:16px;background:#f8fafc;border:1px solid var(--line);border-radius:12px">
<div style="font-size:12px;font-weight:700;color:var(--ink);margin-bottom:12px"><i class="fa-solid fa-circle-info"></i> Key Workflow Principles</div>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px">
<div style="font-size:11px;line-height:1.6;color:var(--text)">
<strong style="color:var(--brand)">• Hierarchical Routing:</strong> Cases escalate through facility levels based on complexity
</div>
<div style="font-size:11px;line-height:1.6;color:var(--text)">
<strong style="color:var(--brand)">• Multiple Pathways:</strong> Flow varies by facility type (Government vs Mission) and department
</div>
<div style="font-size:11px;line-height:1.6;color:var(--text)">
<strong style="color:var(--brand)">• Central Oversight:</strong> HSC maintains visibility across all levels and facilities
</div>
<div style="font-size:11px;line-height:1.6;color:var(--text)">
<strong style="color:var(--brand)">• Accountability Chain:</strong> Clear reporting structure from facility to national level
</div>
</div>
</div>
</div>
</div>

</main>
</div>

<script>
(function () {
'use strict';
var $ = function (s, r) { return (r || document).querySelector(s); };
var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

/* ---------- Generic walkthrough / stepper / path filter ---------- */
function setupFlow(diagram, stepper, btn, maxSeq) {
    var steps = $$('.st', stepper), timer = null, seq = 0;
    function mark(n, done) {
        steps.forEach(function (b) {
            var v = +b.dataset.go;
            b.classList.toggle('on', v === n);
            b.classList.toggle('done', !!done && v < n);
        });
    }
    function visible(sel) {
        return $$(sel, diagram).filter(function (el) { return !el.closest('.branch.dim'); });
    }
    function setPlaying(on) {
        $('.ico', btn).textContent = on ? '■' : '▶';
        $('.lbl', btn).textContent = on ? 'Stop' : 'Walk through';
    }
    function stop() {
        if (timer) { clearInterval(timer); timer = null; setPlaying(false); }
    }
    function tick() {
        $$('.node.active', diagram).forEach(function (n) { n.classList.remove('active'); n.classList.add('done'); });
        seq++;
        if (seq > maxSeq) {
            stop(); mark(-1);
            steps.forEach(function (b) { b.classList.add('done'); b.classList.remove('on'); });
            return;
        }
        var nodes = visible('.node[data-seq="' + seq + '"]');
        if (!nodes.length) { return tick(); }
        nodes.forEach(function (n) { n.classList.add('active'); });
        mark(+nodes[0].dataset.step, true);
        nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    steps.forEach(function (b) {
        b.addEventListener('click', function () {
            stop();
            var n = +b.dataset.go, nodes = visible('.node[data-step="' + n + '"]');
            if (!nodes.length) return;
            mark(n);
            nodes[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            nodes.forEach(function (el) { el.classList.remove('pulse'); void el.offsetWidth; el.classList.add('pulse'); });
        });
    });
    btn.addEventListener('click', function () {
        if (timer) { stop(); return; }
        $$('.node', diagram).forEach(function (n) { n.classList.remove('active', 'done', 'pulse'); });
        mark(-1);
        seq = 0;
        setPlaying(true);
        tick();
        timer = setInterval(tick, 1300);
    });
    return stop;
}

function setupPaths(diagram, segSel, stop, onPick) {
    var branches = $$('.branch', diagram), btns = $$(segSel + ' button');
    btns.forEach(function (b) {
        b.addEventListener('click', function () {
            var p = b.dataset.path;
            diagram.dataset.path = p;
            btns.forEach(function (x) { x.classList.toggle('on', x === b); });
            branches.forEach(function (br) { br.classList.toggle('dim', p !== 'all' && br.dataset.branch !== p); });
            stop();
            if (onPick) onPick(p);
        });
    });
}

var stops = [];
var stop1 = setupFlow($('#diagram'), $('#stepper'), $('#playBtn'), 10);
var stop2 = setupFlow($('#diagram2'), $('#stepper2'), $('#playBtn2'), 9);
var stop3 = setupFlow($('#diagram3'), $('#stepper3'), $('#playBtn3'), 7);
var stop4 = setupFlow($('#diagram4'), $('#stepper4'), $('#playBtn4'), 8);
stops.push(stop1, stop2, stop3, stop4);
function stopAll() { stops.forEach(function (s) { s(); }); }

setupPaths($('#diagram'), '#pathSeg', stop1);

var routeNote = $('#routeNote');
var routeDefault = routeNote ? routeNote.textContent : '';
setupPaths($('#diagram2'), '#pathSeg2', stop2, function (p) {
    if (routeNote) {
        routeNote.textContent = p === 'mission'
            ? 'Routed through relevant departments: Matron II (Nursing), Hospital Administrator, Pharmacist, Principal HR Officer, Principal Accountant, Procurement Officer, Principal Tutor'
            : routeDefault;
    }
});

/* ---------- Tabs ---------- */
var tabs = $$('[role="tab"]'), panels = $$('.tab-content');
function activate(tab, focus) {
    tabs.forEach(function (t) {
        var on = t === tab;
        t.classList.toggle('active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.tabIndex = on ? 0 : -1;
    });
    panels.forEach(function (p) { p.classList.toggle('active', p.id === tab.getAttribute('aria-controls')); });
    if (focus) tab.focus();
    stopAll();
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

/* ---------- Print ---------- */
$('#printBtn').addEventListener('click', function () { window.print(); });
})();
</script>
</body>
</html>