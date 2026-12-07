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
        .flow-step.hod { border-color: #f59e0b; background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); }
        .flow-step.hr { border-color: #ec4899; background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); }
        .flow-step.dmo { border-color: #10b981; background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); }
        .flow-step.resolved { border-color: #079b6d; background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); font-weight: 700; }
        
        .flow-step-label { font-size: 11px; font-weight: 700; color: #8a95a5; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; }
        .flow-step-title { font-size: 14px; font-weight: 700; color: #101a31; margin-bottom: 4px; }
        .flow-step-desc { font-size: 11px; color: #718096; line-height: 1.5; }
        
        .flow-arrow { color: #cbd5e1; font-size: 24px; flex-shrink: 0; }
        
        .flow-condition { background: #fef3c7; border: 2px dashed #f59e0b; border-radius: 8px; padding: 12px 16px; font-size: 11px; color: #92400e; font-weight: 600; margin: 10px 0; }
        
        .flow-branch { margin-left: 40px; padding-left: 20px; border-left: 3px solid #e1e7ee; }
        
        /* Legend */
        .legend { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 30px; padding: 20px; background: #f8fafb; border-radius: 10px; border: 1px solid #e1e7ee; }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 11px; }
        .legend-box { width: 20px; height: 20px; border-radius: 4px; border: 2px solid; }
        
        /* Facility Types */
        .facility-selector { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .facility-btn { padding: 8px 16px; background: white; border: 2px solid #e1e7ee; border-radius: 8px; font-size: 12px; font-weight: 600; color: #4e596c; cursor: pointer; transition: all 0.2s; }
        .facility-btn.active { background: #079b6d; border-color: #079b6d; color: white; }
        .facility-btn:hover:not(.active) { border-color: #079b6d; color: #079b6d; }
        
        /* Responsive */
        @media (max-width: 900px) {
            .flow-row { flex-direction: column; }
            .flow-arrow { transform: rotate(90deg); }
            .flow-branch { margin-left: 20px; }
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
                                <i class="fa-solid fa-house-chimney-medical"></i> Level 1: Primary Level Facilities
                            </div>
                            
                            <div style="background: #f0f9ff; border: 2px solid #3b82f6; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                                <strong style="color: #1e40af;">Facilities:</strong> Rural Health Centres (RHC), Clinics, Health Posts, Rural Hospitals, Polyclinics<br>
                                <strong style="color: #1e40af;">Characteristics:</strong> Basic community care level, no onsite HR department
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-injured"></i> Injury Occurs</div>
                                    <div class="flow-step-desc">Worker is injured while on duty</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-first-aid"></i> Immediate Response</div>
                                    <div class="flow-step-desc">First aid provided, record incident in register</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-laptop-medical"></i> Register the Injury</div>
                                    <div class="flow-step-desc">Details entered in system (within 24 hours)</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> What Type of Facility?
                            </div>

                            <!-- Branch 1: Polyclinic / Rural Hospital -->
                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #3b82f6; margin-bottom: 10px;">
                                    <i class="fa-solid fa-hospital"></i> Polyclinic / Rural Hospital
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step supervisor">
                                        <div class="flow-step-label">Step 4A</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Departmental Supervisor</div>
                                        <div class="flow-step-desc">Verifies duty roster and witness statements</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step supervisor">
                                        <div class="flow-step-label">Step 5A</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Facility Manager / Matron</div>
                                        <div class="flow-step-desc">Reviews investigation, approves within 24-48 hours</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Branch 2: RHC / Clinic / Health Post -->
                            <div class="flow-branch" style="margin-top: 15px;">
                                <div style="font-weight: 700; color: #10b981; margin-bottom: 10px;">
                                    <i class="fa-solid fa-clinic-medical"></i> RHC / Clinic / Health Post
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step supervisor">
                                        <div class="flow-step-label">Step 4B</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-nurse"></i> Sister-in-Charge</div>
                                        <div class="flow-step-desc">Verifies duty status and witness accounts</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step hr" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-color: #6366f1;">
                                        <div class="flow-step-label">Step 5B</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-users"></i> Redirect to MoHCC District HR</div>
                                        <div class="flow-step-desc">Case forwarded for further processing</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Both paths converge -->
                            <div style="margin-top: 20px; text-align: center; font-weight: 700; color: #059669;">
                                <i class="fa-solid fa-arrow-down"></i> Both Paths Converge <i class="fa-solid fa-arrow-down"></i>
                            </div>

                            <div class="flow-row" style="margin-top: 15px; justify-content: center;">
                                <div class="flow-step resolved" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); border-color: #047857; color: white;">
                                    <div class="flow-step-label" style="color: #d1fae5;">Final Step</div>
                                    <div class="flow-step-title" style="color: white;"><i class="fa-solid fa-check-double"></i> Follow Through</div>
                                    <div class="flow-step-desc" style="color: #d1fae5;">MoHCC District HR collects payslip and medical report, checks documents before claim processed</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>Injury Occurs / Register</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Immediate Response</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor / Sister-in-Charge</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); border-color: #6366f1;"></div>
                            <span>Redirect to District HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); border-color: #047857;"></div>
                            <span>MoHCC District HR Follow Through</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 2: Secondary Facilities Workflow -->
            <div id="secondary" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-hospital"></i> Central Hospital Workflow
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident via system or phone</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Immediate supervisor investigates and submits report</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD reviews, approves, and submits departmental report</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> Does case need medical board review?
                            </div>

                            <!-- Branch 1: Needs Medical Board -->
                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #f59e0b; margin-bottom: 10px;">
                                    <i class="fa-solid fa-check-circle"></i> YES - Requires Medical Assessment
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step hr">
                                        <div class="flow-step-label">Step 4A</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-users"></i> Central HR</div>
                                        <div class="flow-step-desc">HR processes case and routes to DMO</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step dmo">
                                        <div class="flow-step-label">Step 5</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> DMO Panel</div>
                                        <div class="flow-step-desc">Medical board assesses fitness to work</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Medical decision issued, case closed</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Branch 2: No Medical Board Needed -->
                            <div class="flow-branch" style="margin-top: 15px;">
                                <div style="font-weight: 700; color: #8b5cf6; margin-bottom: 10px;">
                                    <i class="fa-solid fa-times-circle"></i> NO - Administrative Only
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step hr">
                                        <div class="flow-step-label">Step 4B</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-users"></i> Central HR</div>
                                        <div class="flow-step-desc">HR reviews and closes case administratively</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Administrative closure, no medical assessment needed</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>HR Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>Medical Board (DMO)</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 2: Secondary Facilities Workflow -->
            <div id="secondary" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-hospital"></i> Level 2: Secondary Level Facilities
                            </div>

                            <div style="background: #fef3c7; border: 2px solid #f59e0b; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                                <strong style="color: #92400e;">Facilities:</strong> District Hospitals, Mission Hospitals<br>
                                <strong style="color: #92400e;">Characteristics:</strong> District referral level, has District HR department
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Immediate supervisor investigates incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD reviews and submits departmental report</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 4</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> District HR</div>
                                    <div class="flow-step-desc">District HR processes and reviews case</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> Medical assessment required?
                            </div>

                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #10b981; margin-bottom: 10px;">
                                    <i class="fa-solid fa-check-circle"></i> YES - Medical Board Required
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step dmo">
                                        <div class="flow-step-label">Step 5</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> DMO Panel</div>
                                        <div class="flow-step-desc">Medical board assesses fitness to work</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Medical decision issued</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flow-branch" style="margin-top: 15px;">
                                <div style="font-weight: 700; color: #8b5cf6; margin-bottom: 10px;">
                                    <i class="fa-solid fa-times-circle"></i> NO - Administrative Closure
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">District HR closes administratively</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>District HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>DMO Panel</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 3: Tertiary Facilities Workflow -->
            <div id="tertiary" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-hospital-user"></i> Level 3: Tertiary Level Facilities
                            </div>

                            <div style="background: #fce7f3; border: 2px solid #ec4899; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                                <strong style="color: #9f1239;">Facilities:</strong> Provincial Hospitals, General Hospitals<br>
                                <strong style="color: #9f1239;">Characteristics:</strong> Provincial referral level, has Provincial/Hospital HR
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Supervisor investigates and reports</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD reviews and submits report</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 4</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> Provincial HR</div>
                                    <div class="flow-step-desc">Provincial/Hospital HR reviews case</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> Requires Medical Superintendent review?
                            </div>

                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #10b981; margin-bottom: 10px;">
                                    <i class="fa-solid fa-check-circle"></i> YES - Medical Assessment Required
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step dmo">
                                        <div class="flow-step-label">Step 5</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> Medical Superintendent</div>
                                        <div class="flow-step-desc">Medical Superintendent / PMD reviews</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Medical decision issued</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flow-branch" style="margin-top: 15px;">
                                <div style="font-weight: 700; color: #8b5cf6; margin-bottom: 10px;">
                                    <i class="fa-solid fa-times-circle"></i> NO - Administrative Closure
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Provincial HR closes administratively</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>Provincial HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>Medical Superintendent</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 4: Quaternary Facilities Workflow -->
            <div id="quaternary" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-hospital-user"></i> Provincial Hospital Workflow
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Supervisor investigates and reports</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD reviews and submits report</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> Case routed based on severity
                            </div>

                            <!-- Provincial HR Route -->
                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #ec4899; margin-bottom: 10px;">
                                    <i class="fa-solid fa-map-pin"></i> Provincial HR Handles Case
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step hr">
                                        <div class="flow-step-label">Step 4</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-users"></i> Provincial HR</div>
                                        <div class="flow-step-desc">Provincial HR reviews and processes</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step dmo">
                                        <div class="flow-step-label">Step 5 (If Needed)</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> DMO Panel</div>
                                        <div class="flow-step-desc">Medical assessment if required</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Resolved</div>
                                        <div class="flow-step-desc">Case closed</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>Provincial HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>Medical Board (DMO)</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Level 4: Quaternary Facilities Workflow -->
            <div id="quaternary" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-hospital"></i> Level 4: Quaternary Level Facilities
                            </div>

                            <div style="background: #dcfce7; border: 2px solid #10b981; border-radius: 10px; padding: 15px; margin-bottom: 20px;">
                                <strong style="color: #065f46;">Facilities:</strong> Central Hospitals, Specialized Hospitals<br>
                                <strong style="color: #065f46;">Characteristics:</strong> National specialized care level, has Central HR department
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Supervisor investigates incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD reviews and submits report</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 4</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> Central HR</div>
                                    <div class="flow-step-desc">Central HR processes case</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Decision Point:</strong> Does case need Chief Medical Officer review?
                            </div>

                            <!-- Branch 1: Needs CMO Review -->
                            <div class="flow-branch">
                                <div style="font-weight: 700; color: #f59e0b; margin-bottom: 10px;">
                                    <i class="fa-solid fa-check-circle"></i> YES - Requires CMO/Medical Assessment
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step dmo">
                                        <div class="flow-step-label">Step 5</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> CMO / DMO Panel</div>
                                        <div class="flow-step-desc">Chief Medical Officer or DMO assesses fitness to work</div>
                                    </div>
                                    <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Medical decision issued, case closed</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Branch 2: No CMO Needed -->
                            <div class="flow-branch" style="margin-top: 15px;">
                                <div style="font-weight: 700; color: #8b5cf6; margin-bottom: 10px;">
                                    <i class="fa-solid fa-times-circle"></i> NO - Administrative Only
                                </div>
                                <div class="flow-row">
                                    <div class="flow-step resolved">
                                        <div class="flow-step-label">Final</div>
                                        <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                        <div class="flow-step-desc">Central HR closes case administratively</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>Central HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>CMO / DMO Panel</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-house-medical"></i> District Hospital Workflow
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Supervisor Review</div>
                                    <div class="flow-step-desc">Supervisor investigates</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hod">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-gear"></i> Head of Department</div>
                                    <div class="flow-step-desc">HOD submits report</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 4</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> District HR</div>
                                    <div class="flow-step-desc">District HR processes case</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-code-branch"></i> <strong>Note:</strong> District cases follow same medical board protocol as Central/Provincial if needed
                            </div>

                            <div class="flow-row">
                                <div class="flow-step dmo">
                                    <div class="flow-step-label">Step 5 (If Required)</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-doctor"></i> DMO Panel</div>
                                    <div class="flow-step-desc">Medical assessment when necessary</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step resolved">
                                    <div class="flow-step-label">Final</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Case Resolved</div>
                                    <div class="flow-step-desc">Administrative or medical closure</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Supervisor Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #f59e0b;"></div>
                            <span>HOD Level</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>District HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #10b981;"></div>
                            <span>Medical Board (DMO)</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rural Health Center Workflow -->
            <div id="rural" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-house-chimney-medical"></i> Rural Health Center Workflow
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Sister-in-Charge</div>
                                    <div class="flow-step-desc">Senior nurse/officer reviews</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> District HR</div>
                                    <div class="flow-step-desc">Escalated to district level</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step resolved">
                                    <div class="flow-step-label">Final</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Resolved</div>
                                    <div class="flow-step-desc">Case processed at district</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-info-circle"></i> <strong>Note:</strong> Rural health centers typically have simpler hierarchy. Cases escalate to district HR quickly.
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Sister-in-Charge</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>District HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Clinic Workflow -->
            <div id="clinic" class="tab-content">
                <div class="cbody">
                    <div class="workflow">
                        <div class="workflow-container">
                            <div class="workflow-title">
                                <i class="fa-solid fa-clinic-medical"></i> Clinic Workflow
                            </div>

                            <!-- Flow Steps -->
                            <div class="flow-row">
                                <div class="flow-step start">
                                    <div class="flow-step-label">Step 1</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-file-medical"></i> Incident Reported</div>
                                    <div class="flow-step-desc">Worker reports injury/incident</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step supervisor">
                                    <div class="flow-step-label">Step 2</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-user-tie"></i> Clinic Officer</div>
                                    <div class="flow-step-desc">Officer-in-charge reviews</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step hr">
                                    <div class="flow-step-label">Step 3</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-users"></i> District HR</div>
                                    <div class="flow-step-desc">Escalated to district</div>
                                </div>
                                <i class="fa-solid fa-arrow-right flow-arrow"></i>
                                <div class="flow-step resolved">
                                    <div class="flow-step-label">Final</div>
                                    <div class="flow-step-title"><i class="fa-solid fa-check-double"></i> Resolved</div>
                                    <div class="flow-step-desc">Case closed</div>
                                </div>
                            </div>

                            <div class="flow-condition">
                                <i class="fa-solid fa-info-circle"></i> <strong>Note:</strong> Clinics follow simplified workflow due to small staff size. All cases route to district HR.
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="legend">
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #3b82f6;"></div>
                            <span>Incident Reported</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%); border-color: #8b5cf6;"></div>
                            <span>Clinic Officer</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); border-color: #ec4899;"></div>
                            <span>District HR</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-box" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); border-color: #079b6d;"></div>
                            <span>Resolved/Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
