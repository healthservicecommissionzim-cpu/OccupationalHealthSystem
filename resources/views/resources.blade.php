<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HSC-OHS | Resources & Compliance Hub - Zimbabwe Healthcare Workers</title>
    <meta name="description" content="Access comprehensive occupational health resources, compliance guidelines, clinical protocols, and wellness toolkits for Zimbabwe's healthcare workforce.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #0f172a;
        overflow-x: hidden;
        background: #ffffff;
    }

    /* Header */
    header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        padding: 1rem 4%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        text-decoration: none;
    }

    .logo img {
        height: 32px;
    }

    .logo-text {
        font-weight: 800;
        font-size: 1rem;
        color: #1d4533;
        letter-spacing: -0.02em;
    }

    nav {
        display: flex;
        gap: 2rem;
        align-items: center;
    }

    nav a {
        text-decoration: none;
        color: #475569;
        font-weight: 500;
        font-size: 0.95rem;
        transition: color 0.3s;
    }

    nav a:hover {
        color: #1d4533;
    }

    .nav-buttons {
        display: flex;
        gap: 0.75rem;
    }

    .btn {
        padding: 0.6rem 1.5rem;
        border-radius: 8px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: #1d4533;
        color: white;
        box-shadow: 0 4px 12px rgba(29, 69, 51, 0.2);
    }

    .btn-primary:hover {
        background: #163b28;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(29, 69, 51, 0.3);
    }

    @media (max-width: 768px) {
        nav {
            display: none;
        }
        
        .nav-buttons {
            display: none;
        }
        
        header {
            padding: 1rem 2%;
        }
    }

    .resources-hero {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .resources-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(29,69,51,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-content {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .hero-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
        line-height: 1.1;
    }

    .hero-title .highlight {
        color: #1d4533;
        position: relative;
        display: inline-block;
    }

    .hero-subtitle {
        font-size: 1.25rem;
        color: #475569;
        max-width: 700px;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .search-box {
        max-width: 600px;
        position: relative;
        margin: 2rem 0;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: inherit;
    }

    .search-input:focus {
        outline: none;
        border-color: #1d4533;
        box-shadow: 0 0 0 4px rgba(29,69,51,0.1);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 1.1rem;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1d4533;
        line-height: 1;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #64748b;
        margin-top: 0.5rem;
        font-weight: 600;
    }

    .resources-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 4rem 2rem;
    }

    .category-section {
        margin-bottom: 4rem;
    }

    .category-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border-left: 4px solid #1d4533;
    }

    .category-icon {
        font-size: 2.5rem;
        line-height: 1;
    }

    .category-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.01em;
    }

    .category-desc {
        font-size: 0.95rem;
        color: #64748b;
        margin: 0.5rem 0 0 0;
    }

    .resource-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.5rem;
    }

    .resource-card {
        background: white;
        border-radius: 12px;
        padding: 1.75rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .resource-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(29,69,51,0.15);
        border-color: #1d4533;
    }

    .resource-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .resource-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.75rem;
        line-height: 1.3;
    }

    .resource-desc {
        font-size: 0.9rem;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .resource-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.35rem 0.75rem;
        background: #f1f5f9;
        color: #475569;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge.type-regulatory { background: #fef3c7; color: #92400e; }
    .badge.type-clinical { background: #dbeafe; color: #1e40af; }
    .badge.type-wellness { background: #f3e8ff; color: #6b21a8; }
    .badge.type-training { background: #fce7f3; color: #9f1239; }

    .btn-download {
        width: 100%;
        padding: 0.75rem 1.25rem;
        background: #1d4533;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s;
    }

    .btn-download:hover {
        background: #163b28;
        transform: scale(1.02);
    }

    .info-banner {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-left: 4px solid #3b82f6;
        padding: 1.5rem;
        border-radius: 12px;
        margin: 3rem 0;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .info-banner-icon {
        font-size: 1.5rem;
        color: #3b82f6;
        flex-shrink: 0;
    }

    .info-banner-content h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.5rem;
    }

    .info-banner-content p {
        font-size: 0.9rem;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .btn-contact {
        padding: 0.6rem 1.25rem;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-contact:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .resources-hero {
            padding: 3rem 1.5rem;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }

        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .resources-container {
            padding: 2rem 1.5rem;
        }

        .resource-grid {
            grid-template-columns: 1fr;
        }

        .category-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
</head>
<body>
    <!-- Header -->
    <header>
        <a href="{{ route('welcome') }}" class="logo">
            <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo">
            <span class="logo-text">HEALTH SERVICE COMMISSION</span>
        </a>
        <nav>
            <a href="{{ route('welcome') }}">Home</a>
            <a href="{{ route('resources') }}">Resources</a>
            <a href="{{ route('safety_protocols') }}">Safety Protocols</a>
        </nav>
        <div class="nav-buttons">
            <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
        </div>
    </header>

<!-- Hero Section -->
<section class="resources-hero">
    <div class="hero-content">
        <h1 class="hero-title">
            Knowledge Hub & <span class="highlight">Compliance Resources</span>
        </h1>
        <p class="hero-subtitle">
            Centralized operational guidelines, legal frameworks, and wellness toolkits optimized for Zimbabwean healthcare facilities.
        </p>

        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input 
                type="text" 
                class="search-input" 
                id="resourceSearch" 
                placeholder="Search resources by keyword, form name, or regulation..."
            >
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-number">45+</div>
                <div class="stat-label">Documents</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">100%</div>
                <div class="stat-label">Compliant</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">24/7</div>
                <div class="stat-label">Access</div>
            </div>
        </div>
    </div>
</section>

<!-- Resources Container -->
<div class="resources-container">
    
    <!-- Category 1: National Regulatory & Compliance -->
    <section class="category-section" data-category="regulatory">
        <div class="category-header">
            <div>
                <span class="category-icon">🏛️</span>
            </div>
            <div style="flex: 1;">
                <h2 class="category-title">National Regulatory & Compliance</h2>
                <p class="category-desc">Official government legislation, NSSA forms, and Ministry of Health directives</p>
            </div>
        </div>

        <div class="resource-grid">
            <div class="resource-card">
                <div class="resource-icon">📋</div>
                <h3 class="resource-title">Occupational Safety and Health Bill, 2025</h3>
                <p class="resource-desc">Plain-English summary and full legal gazette text for Zimbabwe's updated occupational health legislation.</p>
                <div class="resource-meta">
                    <span class="badge">📄 PDF - 1.2MB</span>
                    <span class="badge type-regulatory">Regulatory</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Document
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📝</div>
                <h3 class="resource-title">NSSA Form WC.IF.1</h3>
                <p class="resource-desc">Mandatory Employer's Report of an Accident form for workers' compensation claims processing.</p>
                <div class="resource-meta">
                    <span class="badge">📋 Fillable PDF - 450KB</span>
                    <span class="badge type-regulatory">NSSA Official</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Form
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">🏥</div>
                <h3 class="resource-title">MoHCC IPC National Guidelines</h3>
                <p class="resource-desc">Official Ministry Infection Prevention and Control baseline protocols for all healthcare facilities.</p>
                <div class="resource-meta">
                    <span class="badge">📄 PDF - 3.1MB</span>
                    <span class="badge type-regulatory">Ministry Policy</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Guidelines
                </button>
            </div>
        </div>
    </section>

    <!-- Category 2: Clinical Protocols & Hazard Safety -->
    <section class="category-section" data-category="clinical">
        <div class="category-header">
            <div>
                <span class="category-icon">🩺</span>
            </div>
            <div style="flex: 1;">
                <h2 class="category-title">Clinical Protocols & Hazard Safety</h2>
                <p class="category-desc">Emergency response procedures, chemical safety data sheets, and ergonomic guidelines</p>
            </div>
        </div>

        <div class="resource-grid">
            <div class="resource-card">
                <div class="resource-icon">💉</div>
                <h3 class="resource-title">Needle-Stick & PEP Flowchart</h3>
                <p class="resource-desc">Immediate response protocol and decision tree for blood-borne pathogen exposure management.</p>
                <div class="resource-meta">
                    <span class="badge">🖼️ Infographic - 800KB</span>
                    <span class="badge type-clinical">Emergency Protocol</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Flowchart
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">⚗️</div>
                <h3 class="resource-title">Hospital Chemical SDS Directory</h3>
                <p class="resource-desc">Safe handling and spill procedures for sterilizers, chemotherapy agents, and hazardous materials.</p>
                <div class="resource-meta">
                    <span class="badge">📑 Directory - 2.4MB</span>
                    <span class="badge type-clinical">Hazardous Material</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Directory
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">🏋️</div>
                <h3 class="resource-title">Patient Ergonomics & Safe Lifting</h3>
                <p class="resource-desc">Visual guide to mechanical transfers and patient handling to eliminate lumbar and back injuries.</p>
                <div class="resource-meta">
                    <span class="badge">🖼️ Guide - 1.5MB</span>
                    <span class="badge type-clinical">Ergonomics</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Guide
                </button>
            </div>
        </div>
    </section>

    <!-- Category 3: Mental Health & Wellness -->
    <section class="category-section" data-category="wellness">
        <div class="category-header">
            <div>
                <span class="category-icon">🧠</span>
            </div>
            <div style="flex: 1;">
                <h2 class="category-title">Mental Health & Wellness Toolkits</h2>
                <p class="category-desc">Burnout assessments, resilience frameworks, and 24/7 crisis support resources</p>
            </div>
        </div>

        <div class="resource-grid">
            <div class="resource-card">
                <div class="resource-icon">📊</div>
                <h3 class="resource-title">Maslach Burnout Self-Assessment</h3>
                <p class="resource-desc">Anonymized psychological self-test for frontline medical staff to assess burnout risk levels.</p>
                <div class="resource-meta">
                    <span class="badge">📋 Interactive Form</span>
                    <span class="badge type-wellness">Anonymous</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Assessment
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">💚</div>
                <h3 class="resource-title">Wellness Action Plan Template</h3>
                <p class="resource-desc">Personalized mental resilience framework adapted from successful provincial pilot programs.</p>
                <div class="resource-meta">
                    <span class="badge">📄 Word Template - 200KB</span>
                    <span class="badge type-wellness">Staff Wellbeing</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Template
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📱</div>
                <h3 class="resource-title">24/7 Crisis Support Directory</h3>
                <p class="resource-desc">Fast-access contact numbers for peer-support networks and local counselors nationwide.</p>
                <div class="resource-meta">
                    <span class="badge">📱 Mobile View</span>
                    <span class="badge type-wellness">Urgent Support</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> View Directory
                </button>
            </div>
        </div>
    </section>

    <!-- Category 4: Training & Templates -->
    <section class="category-section" data-category="training">
        <div class="category-header">
            <div>
                <span class="category-icon">🎓</span>
            </div>
            <div style="flex: 1;">
                <h2 class="category-title">Institutional Training & Templates</h2>
                <p class="category-desc">Ready-to-use toolbox talks, risk assessment matrices, and committee governance frameworks</p>
            </div>
        </div>

        <div class="resource-grid">
            <div class="resource-card">
                <div class="resource-icon">⏱️</div>
                <h3 class="resource-title">5-Minute Ward Toolbox Talks</h3>
                <p class="resource-desc">Morning handover micro-presentation briefs covering PPE donning, heat stress, and daily hazards.</p>
                <div class="resource-meta">
                    <span class="badge">📦 ZIP Bundle - 4.2MB</span>
                    <span class="badge type-training">Training</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Bundle
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📊</div>
                <h3 class="resource-title">Ward Risk Assessment Matrix</h3>
                <p class="resource-desc">Standard pre-formatted risk matrix tool for departmental clinical heads to assess hazards.</p>
                <div class="resource-meta">
                    <span class="badge">📊 Excel Sheet - 150KB</span>
                    <span class="badge type-training">Admin Tools</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Matrix
                </button>
            </div>

            <div class="resource-card">
                <div class="resource-icon">📋</div>
                <h3 class="resource-title">OHS Committee SOP Template</h3>
                <p class="resource-desc">Turnkey framework for launching and governing localized hospital safety committees.</p>
                <div class="resource-meta">
                    <span class="badge">📄 Word Doc - 310KB</span>
                    <span class="badge type-training">Governance</span>
                </div>
                <button class="btn-download">
                    <i class="fas fa-download"></i> Download Template
                </button>
            </div>
        </div>
    </section>

    <!-- Info Banner -->
    <div class="info-banner">
        <div class="info-banner-icon">
            <i class="fas fa-info-circle"></i>
        </div>
        <div class="info-banner-content">
            <h3>Need a Resource Not Listed Here?</h3>
            <p>Can't find what you're looking for? Contact our support team and we'll help you locate the specific documentation, form, or guideline you need.</p>
            <a href="{{ route('support.create_ticket') }}" class="btn-contact">
                <i class="fas fa-envelope"></i> Contact Support
            </a>
        </div>
    </div>
</div>

<script>
    // Search functionality
    document.getElementById('resourceSearch').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.resource-card');
        
        cards.forEach(card => {
            const title = card.querySelector('.resource-title').textContent.toLowerCase();
            const desc = card.querySelector('.resource-desc').textContent.toLowerCase();
            const badges = Array.from(card.querySelectorAll('.badge')).map(b => b.textContent.toLowerCase()).join(' ');
            
            if (title.includes(searchTerm) || desc.includes(searchTerm) || badges.includes(searchTerm)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });

        // Show/hide category sections if all cards are hidden
        document.querySelectorAll('.category-section').forEach(section => {
            const visibleCards = section.querySelectorAll('.resource-card[style="display: flex;"]');
            if (visibleCards.length === 0) {
                section.style.display = 'none';
            } else {
                section.style.display = 'block';
            }
        });
    });

    // Download tracking (optional)
    document.querySelectorAll('.btn-download').forEach(btn => {
        btn.addEventListener('click', function() {
            const title = this.closest('.resource-card').querySelector('.resource-title').textContent;
            console.log('Download initiated:', title);
            // Add your download logic here
            alert('Download feature will be implemented soon. Resource: ' + title);
        });
    });
</script>

<!-- Footer -->
<footer style="background: #1d4533; color: rgba(255, 255, 255, 0.9); padding: 2rem 4%; margin-top: 4rem;">
    <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
        <h3 style="color: white; margin-bottom: 0.5rem; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em;">Health Service Commission</h3>
        <p style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.8); line-height: 1.6; margin-bottom: 1rem;">
            Occupational Health & Safety Management System
        </p>
        <div style="border-top: 1px solid rgba(255, 255, 255, 0.2); padding-top: 1.5rem; font-size: 0.8rem;">
            &copy; {{ date('Y') }} Health Service Commission, Zimbabwe. All rights reserved.
        </div>
    </div>
</footer>

</body>
</html>
