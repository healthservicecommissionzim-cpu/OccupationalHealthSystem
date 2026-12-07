<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Case Workflow · System Configuration</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { margin: 0; background: #f5f7fa; color: #263149; font: 14px Inter, 'Segoe UI', Arial, sans-serif; }
        .page { max-width: 1600px; margin: auto; padding: 35px 25px 70px; }
        
        /* Header */
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; }
        .head { display: flex; gap: 14px; }
        .icon { width: 46px; height: 46px; border-radius: 12px; background: #e9f8f3; color: #079b6d; display: grid; place-items: center; font-size: 22px; }
        .title { margin: 0; color: #101a31; font-size: 24px; font-weight: 750; }
        .sub { margin-top: 5px; color: #718096; font-size: 13px; }
        .case { display: inline-block; margin-top: 9px; padding: 5px 10px; border-radius: 6px; background: #eef2f6; color: #5d687b; font-size: 11px; font-weight: 700; }
        .back { padding: 10px 17px; border: 1px solid #ccd6df; border-radius: 8px; background: white; color: #101a31; font-weight: 650; font-size: 12px; text-decoration: none; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .back:hover { background: #f8fafb; }
        
        /* Card */
        .card { background: #fff; border: 1px solid #e1e7ee; border-radius: 14px; box-shadow: 0 8px 25px rgba(16,26,49,.06); overflow: hidden; margin-bottom: 22px; }
        .chead { padding: 18px 22px; border-bottom: 1px solid #e1e7ee; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .ctitle { display: flex; align-items: center; gap: 9px; color: #101a31; font-size: 12px; font-weight: 750; text-transform: uppercase; letter-spacing: .55px; }
        .cbody { padding: 30px; }
        
        /* Tabs */
        .tabs { display: flex; gap: 8px; padding: 0 22px; border-bottom: 1px solid #e1e7ee; overflow-x: auto; }
        .tab { padding: 12px 20px; border: none; background: transparent; color: #8a95a5; font-size: 12px; font-weight: 650; cursor: pointer; border-bottom: 3px solid transparent; transition: all 0.2s; white-space: nowrap; }
        .tab.active { color: #079b6d; border-bottom-color: #079b6d; }
        .tab:hover:not(.active) { color: #4e596c; }
        
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        
        /* Workflow Diagram */
        .workflow { max-width: 100%; overflow-x: auto; padding: 20px; }
        .workflow-container { min-width: 800px; }
        
        .workflow-title { font-size: 18px; font-weight: 700; color: #101a31; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #e1e7ee; }
        
        .flow-row { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        
        .flow-step { background: #fff; border: 2px solid #e1e7ee; border-radius: 12px; padding: 16px 20px; min-width: 200px; position: relative; transition: all 0.3s; }
        .flow-step:hover { border-color: #079b6d; box-shadow: 0 4px 16px rgba(7, 155, 109, 0.15); transform: translateY(-2px); }
        
        .flow-step.start { border-color: #3b82f6; background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
        .flow-step.supervisor { border-color: #8b5cf6; background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); }
        .flow-step.resolved { border-color: #079b6d; background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); font-weight: 700; }
        
        .flow-step-label { font-size: 11px; font-weight: 700; color: #8a95a5; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .flow-step-title { font-size: 14px; font-weight: 700; color: #101a31; margin-bottom: 4px; }
        
        .flow-arrow { color: #cbd5e1; font-size: 24px; flex-shrink: 0; }
        
        .flow-condition { background: #fef3c7; border: 2px dashed #f59e0b; border-radius: 8px; padding: 12px 16px; font-size: 11px; color: #92400e; font-weight: 600; margin: 10px 0; }
        
        /* Coming Soon */
        .coming-soon { text-align: center; padding: 80px 20px; }
        .coming-soon i { font-size: 64px; color: #cbd5e1; margin-bottom: 20px; }
        .coming-soon h3 { font-size: 24px; font-weight: 700; color: #4e596c; margin-bottom: 10px; }
        .coming-soon p { color: #8a95a5; font-size: 14px; }
        
        /* Responsive */
        @media (max-width: 900px) {
            .flow-row { flex-direction: column; }
            .flow-arrow { transform: rotate(90deg); }
        }
        @media (max-width: 650px) {
            .page { padding: 22px 15px; }
            .header { flex-direction: column; gap: 15px; }
            .back { width: 100%; text-align: center; justify-content: center; }
            .cbody { padding: 20px 15px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="head">
                <div class="icon"><i class="fa-solid fa-route"></i></div>
                <div>
                    <h1 class="title">Case Workflow</h1>
                    <div class="sub">Visual diagram showing how cases flow through different facility types</div>
                    <span class="case">System Configuration</span>
                </div>
            </div>
            <a href="{{ route('dashboards.super_admin') }}" class="back"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <!-- Workflow Card -->
        <div class="card">
            <div class="tabs">
                <button class="tab active" onclick="switchTab('primary')">Level 1: Primary (RHC, Clinics)</button>
                <button class="tab" onclick="switchTab('secondary')">Level 2: Secondary (District)</button>
                <button class="tab" onclick="switchTab('tertiary')">Level 3: Tertiary (Provincial)</button>
                <button class="tab" onclick="switchTab('quaternary')">Level 4: Quaternary (Central)</button>
            </div>

            <!-- Level 1: Primary Facilities Workflow -->
            <div id="primary" class="tab-content active">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-house-chimney-medical"></i> Injury on Duty (IOD) Reporting Flow - Primary-Level Health Facilities in Zimbabwe
                            </div>

                            <!-- Step 1: Injury Occurs -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step start">
                                    <div class="flow-step-label">1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-injured"></i> Injury Occurs</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 2: Immediate Response -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;">
                                    <div class="flow-step-label">2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-first-aid"></i> Immediate Response</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 3: Register the Injury -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step start">
                                    <div class="flow-step-label">3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-laptop-medical"></i> Register the Injury</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 4: Decision - What Type of Facility? -->
                            <div class="flow-condition" style="max-width: 400px; margin: 0 auto 30px;">
                                <div style="font-weight: 700; text-align: center; font-size: 14px;">4. What Type of Facility?</div>
                            </div>

                            <!-- Two Branches Side by Side -->
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
                                <!-- Left Branch: Polyclinic / Rural Hospital -->
                                <div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <div style="background: #dbeafe; border: 2px solid #3b82f6; border-radius: 20px; padding: 10px; display: inline-block; font-weight: 700; color: #1e40af;">
                                            Polyclinic / Rural Hospital
                                        </div>
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                                    </div>
                                    <div class="flow-step supervisor" style="margin-bottom: 15px;">
                                        <div class="flow-step-title"><i class="fa-solid fa-clipboard-check"></i> Departmental Supervisor</div>
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                                    </div>
                                    <div class="flow-step supervisor">
                                        <div class="flow-step-title"><i class="fa-solid fa-magnifying-glass"></i> Facility Manager / Matron</div>
                                    </div>
                                </div>

                                <!-- Right Branch: RHC / Clinic / Health Post -->
                                <div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <div style="background: #dbeafe; border: 2px solid #3b82f6; border-radius: 20px; padding: 10px; display: inline-block; font-weight: 700; color: #1e40af;">
                                            RHC / Clinic / Health Post
                                        </div>
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                                    </div>
                                    <div class="flow-step supervisor" style="margin-bottom: 15px;">
                                        <div class="flow-step-title"><i class="fa-solid fa-user-nurse"></i> Sister-in-Charge</div>
                                    </div>
                                    <div style="text-align: center; margin-bottom: 15px;">
                                        <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                                    </div>
                                    <div class="flow-step" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-color: #6366f1;">
                                        <div class="flow-step-title"><i class="fa-solid fa-users"></i> Redirect to MoHCC District HR</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Branches Converge -->
                            <div style="text-align: center; margin: 30px 0;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 20px;">
                                    <div style="height: 2px; width: 150px; background: #cbd5e1;"></div>
                                    <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                                    <div style="height: 2px; width: 150px; background: #cbd5e1;"></div>
                                </div>
                            </div>

                            <!-- Step 5: District HR -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;">
                                    <div class="flow-step-label">5</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> District HR</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 6: DMO -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;">
                                    <div class="flow-step-label">6</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> DMO</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 7: PMD -->
                            <div class="flow-row" style="justify-content: center; margin-bottom: 20px;">
                                <div class="flow-step" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-color: #6366f1;">
                                    <div class="flow-step-label">7</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-stethoscope"></i> PMD</div>
                                </div>
                            </div>
                            <div style="text-align: center; margin-bottom: 20px;">
                                <i class="fa-solid fa-arrow-down flow-arrow" style="transform: rotate(90deg);"></i>
                            </div>

                            <!-- Step 8: Health Service Commission -->
                            <div class="flow-row" style="justify-content: center;">
                                <div class="flow-step resolved" style="max-width: 500px;">
                                    <div class="flow-step-label" style="color: #d1fae5;">8</div>
                                    <div class="flow-step-title" style="color: white;"><i class="fa-solid fa-landmark"></i> Health Service Commission</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 2: Secondary Facilities Workflow -->
            <div id="secondary" class="tab-content">
                <div class="cbody">
                    <div class="coming-soon">
                        <i class="fa-solid fa-hospital"></i>
                        <h3>Level 2: Secondary Level Facilities</h3>
                        <p>District Hospitals · Mission Hospitals</p>
                        <p style="margin-top: 15px; color: #cbd5e1;">Official workflow diagram coming soon</p>
                    </div>
                </div>
            </div>

            <!-- Level 3: Tertiary Facilities Workflow -->
            <div id="tertiary" class="tab-content">
                <div class="cbody">
                    <div class="coming-soon">
                        <i class="fa-solid fa-hospital-user"></i>
                        <h3>Level 3: Tertiary Level Facilities</h3>
                        <p>Provincial Hospitals · General Hospitals</p>
                        <p style="margin-top: 15px; color: #cbd5e1;">Official workflow diagram coming soon</p>
                    </div>
                </div>
            </div>

            <!-- Level 4: Quaternary Facilities Workflow -->
            <div id="quaternary" class="tab-content">
                <div class="cbody">
                    <div class="coming-soon">
                        <i class="fa-solid fa-building"></i>
                        <h3>Level 4: Quaternary Level Facilities</h3>
                        <p>Central Hospitals · Specialised Hospitals</p>
                        <p style="margin-top: 15px; color: #cbd5e1;">Official workflow diagram coming soon</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(level) {
            // Hide all tabs and content
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
            
            // Show selected tab and content
            event.target.classList.add('active');
            document.getElementById(level).classList.add('active');
        }
    </script>
</body>
</html>
