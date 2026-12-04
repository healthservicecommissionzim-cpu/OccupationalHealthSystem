<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - HSC Occupational Health System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/hsc-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #1D4533;
            --brand-dark: #0f2818;
            --brand-light: #f0fdf4;
            --slate: #475569;
            --light: #FBFBFA;
            --footer-card: #1d4533;
            --footer-line: rgba(255, 255, 255, 0.15);
            --footer-mute: rgba(255, 255, 255, 0.75);
            --footer-deep: #ffffff;
            --footer-fresh: #079b6d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            background: linear-gradient(to bottom, #ffffff 0%, #f9fafb 100%);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            padding: 1.25rem 4%;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }
        
        .logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }
        
        .logo-text {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--brand);
            letter-spacing: -0.02em;
        }
        
        .back-link {
            color: var(--brand);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: opacity 0.3s;
        }
        
        .back-link:hover {
            opacity: 0.7;
        }
        
        main {
            flex: 1;
            max-width: 900px;
            margin: 0 auto;
            padding: 3rem 4%;
            width: 100%;
        }
        
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--brand);
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .last-updated {
            font-size: 0.875rem;
            color: var(--slate);
            margin-bottom: 2.5rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e5e7eb;
        }
        
        h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--brand);
            margin-top: 2.5rem;
            margin-bottom: 1rem;
        }
        
        h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        
        p {
            margin-bottom: 1rem;
            color: #374151;
        }
        
        ul {
            margin: 1rem 0;
            padding-left: 1.5rem;
        }
        
        li {
            margin-bottom: 0.75rem;
            color: #374151;
        }
        
        li strong {
            color: var(--brand);
            font-weight: 600;
        }
        
        .contact-box {
            background: var(--brand-light);
            border-left: 4px solid var(--brand);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }
        
        .contact-box p {
            margin-bottom: 0.5rem;
        }
        
        .contact-box a {
            color: var(--brand);
            font-weight: 600;
            text-decoration: none;
        }
        
        .contact-box a:hover {
            text-decoration: underline;
        }
        
        .navigation-footer {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .navigation-footer a {
            color: var(--brand);
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        
        .navigation-footer a:hover {
            opacity: 0.7;
        }
        
        footer {
            background: var(--footer-card);
            border-top: 1px solid var(--footer-line);
            padding: 3rem 4%;
            margin-top: auto;
            width: 100%;
        }
        
        .footer-wrap {
            max-width: 1280px;
            margin: 0 auto;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        
        .footer-logo img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }
        
        .footer-logo strong {
            font-size: 1.125rem;
            font-weight: 700;
            color: white;
        }
        
        .footer-section p {
            font-size: 0.875rem;
            color: var(--footer-mute);
            line-height: 1.6;
            margin: 0.5rem 0;
        }
        
        .footer-section h3 {
            color: var(--footer-deep);
            font-size: 0.875rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-section ul li {
            margin-bottom: 0.625rem;
        }
        
        .footer-section a {
            color: var(--footer-mute);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s;
            display: inline-block;
        }
        
        .footer-section a:hover {
            color: var(--footer-fresh);
        }
        
        .footer-copy {
            border-top: 1px solid var(--footer-line);
            padding-top: 2rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .footer-copy p {
            font-size: 0.8125rem;
            color: var(--footer-mute);
            margin: 0;
        }
        
        @media (max-width: 980px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .content-card {
                padding: 2rem 1.5rem;
            }
            
            main {
                padding: 2rem 4%;
            }
        }
        
        @media (max-width: 600px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            footer {
                padding: 2rem 4%;
            }
            
            .logo-text {
                font-size: 0.9rem;
            }
            
            .logo img {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-content">
            <a href="{{ route('welcome') }}" class="logo">
                <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo">
                <span class="logo-text">HEALTH SERVICE COMMISSION</span>
            </a>
            <a href="{{ route('welcome') }}" class="back-link">← Back to Home</a>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="content-card">
            <h1>Privacy Policy</h1>
            
            <p class="last-updated">Last Updated: {{ now()->format('F d, Y') }}</p>

            <div>
                    <section>
                        <h2>1. Introduction</h2>
                        <p>
                            The Health Services Commission (HSC) of Zimbabwe is committed to protecting the privacy and security 
                            of personal information collected through the Occupational Health System ("the System"). This Privacy 
                            Policy explains how we collect, use, disclose, and safeguard your information when you use our system.
                        </p>
                    </section>

                    <section>
                        <h2>2. Information We Collect</h2>
                        <h3>Personal Information</h3>
                        <ul>
                            <li>Full name, employee number, and national ID</li>
                            <li>Contact information (phone number, email address)</li>
                            <li>Employment details (facility, department, designation)</li>
                            <li>Organizational affiliation and role</li>
                        </ul>

                        <h3>Health Information</h3>
                        <ul>
                            <li>Incident reports and injury details</li>
                            <li>Medical certificates and treatment records</li>
                            <li>First aid records</li>
                            <li>Return to work assessments</li>
                            <li>Medical board recommendations</li>
                        </ul>

                        <h3>System Usage Information</h3>
                        <ul>
                            <li>Login credentials and access logs</li>
                            <li>IP addresses and device information</li>
                            <li>System interaction data and timestamps</li>
                            <li>Communication logs (SMS and email notifications)</li>
                        </ul>
                    </section>

                    <section>
                        <h2>3. How We Use Your Information</h2>
                        <p>We use the collected information for the following purposes:</p>
                        <ul>
                            <li><strong>Incident Management:</strong> To process, track, and manage occupational health incidents</li>
                            <li><strong>Healthcare Coordination:</strong> To facilitate medical care, treatment, and return to work processes</li>
                            <li><strong>Compliance:</strong> To meet statutory reporting requirements and workplace safety regulations</li>
                            <li><strong>Communication:</strong> To send notifications, reminders, and updates regarding incidents and cases</li>
                            <li><strong>System Administration:</strong> To manage user accounts, access control, and system security</li>
                            <li><strong>Analytics:</strong> To generate reports, identify trends, and improve workplace safety</li>
                            <li><strong>Audit:</strong> To maintain accountability and track system activities</li>
                        </ul>
                    </section>

                    <section>
                        <h2>4. Legal Basis for Processing</h2>
                        <p>We process your personal data under the following legal bases:</p>
                        <ul>
                            <li><strong>Legal Obligation:</strong> Compliance with Zimbabwean labor laws and health regulations</li>
                            <li><strong>Legitimate Interests:</strong> Ensuring workplace safety and health of employees</li>
                            <li><strong>Public Interest:</strong> Managing occupational health in the public health sector</li>
                            <li><strong>Vital Interests:</strong> Protecting the life and health of workers</li>
                        </ul>
                    </section>

                    <section>
                        <h2>5. Information Sharing and Disclosure</h2>
                        <p>Your information may be shared with:</p>
                        <ul>
                            <li><strong>Healthcare Providers:</strong> District Medical Officers, medical boards, and treating physicians</li>
                            <li><strong>HR Personnel:</strong> Human resources staff managing your case</li>
                            <li><strong>Supervisors:</strong> Your immediate supervisors for incident management</li>
                            <li><strong>Government Authorities:</strong> Ministry of Health, labor authorities when legally required</li>
                            <li><strong>System Administrators:</strong> IT support personnel for technical purposes only</li>
                        </ul>
                        <p><strong>We do NOT sell, rent, or trade your personal information to third parties.</strong></p>
                    </section>

                    <section>
                        <h2>6. Data Security</h2>
                        <p>We implement comprehensive security measures including:</p>
                        <ul>
                            <li>HTTPS encryption for all data transmission</li>
                            <li>Secure password hashing using industry-standard algorithms</li>
                            <li>Role-based access control limiting data access to authorized personnel</li>
                            <li>Regular security audits and system monitoring</li>
                            <li>Secure database storage with encrypted sensitive fields</li>
                            <li>Activity logging and suspicious activity detection</li>
                            <li>Regular security updates and patches</li>
                        </ul>
                    </section>

                    <section>
                        <h2>7. Data Retention</h2>
                        <p>
                            We retain your personal information for as long as necessary to fulfill the purposes outlined 
                            in this policy and to comply with legal requirements:
                        </p>
                        <ul>
                            <li><strong>Incident Records:</strong> Retained for 7 years after case closure (per labor regulations)</li>
                            <li><strong>Medical Records:</strong> Retained permanently for occupational health tracking</li>
                            <li><strong>System Logs:</strong> Retained for 2 years for security and audit purposes</li>
                            <li><strong>User Accounts:</strong> Retained while employment is active, archived upon termination</li>
                        </ul>
                    </section>

                    <section>
                        <h2>8. Your Rights</h2>
                        <p>You have the following rights regarding your personal information:</p>
                        <ul>
                            <li><strong>Access:</strong> Request a copy of your personal data we hold</li>
                            <li><strong>Correction:</strong> Request correction of inaccurate or incomplete data</li>
                            <li><strong>Explanation:</strong> Understand how your data is being used</li>
                            <li><strong>Objection:</strong> Object to processing of your data in certain circumstances</li>
                        </ul>
                        <p>
                            To exercise these rights, please contact the HSC Data Protection Officer at 
                            <a href="mailto:dpo@hsc.org.zw">dpo@hsc.org.zw</a>
                        </p>
                    </section>

                    <section>
                        <h2>9. Cookies and Tracking</h2>
                        <p>
                            The System uses essential cookies for:
                        </p>
                        <ul>
                            <li>Session management and user authentication</li>
                            <li>Security protection (CSRF tokens)</li>
                            <li>System functionality and user preferences</li>
                        </ul>
                        <p>
                            We do not use advertising or tracking cookies. All cookies are essential for system operation.
                        </p>
                    </section>

                    <section>
                        <h2>10. Third-Party Services</h2>
                        <p>The System integrates with the following third-party services:</p>
                        <ul>
                            <li><strong>Econet SMS Service:</strong> For sending SMS notifications (Zimbabwe-based)</li>
                            <li><strong>Email Services:</strong> For sending system notifications</li>
                            <li><strong>Google Maps:</strong> For incident location mapping (optional feature)</li>
                        </ul>
                        <p>
                            These services are bound by their own privacy policies and data protection agreements.
                        </p>
                    </section>

                    <section>
                        <h2>11. Children's Privacy</h2>
                        <p>
                            This system is designed for healthcare workers and administrative staff. We do not knowingly 
                            collect information from individuals under 18 years of age.
                        </p>
                    </section>

                    <section>
                        <h2>12. Changes to This Policy</h2>
                        <p>
                            We may update this Privacy Policy from time to time. Changes will be posted on this page with 
                            an updated revision date. Significant changes will be communicated via system notifications.
                        </p>
                    </section>

                    <section>
                        <h2>13. Contact Information</h2>
                        <p>For questions or concerns about this Privacy Policy, please contact:</p>
                        <div class="contact-box">
                            <p><strong>Health Services Commission</strong></p>
                            <p>Data Protection Officer</p>
                            <p>Email: <a href="mailto:dpo@hsc.org.zw">dpo@hsc.org.zw</a></p>
                            <p>Phone: +263 4 XXX XXX</p>
                            <p>Address: HSC Headquarters, Harare, Zimbabwe</p>
                        </div>
                    </section>

                    <section>
                        <h2>14. Governing Law</h2>
                        <p>
                            This Privacy Policy is governed by the laws of Zimbabwe, including but not limited to:
                        </p>
                        <ul>
                            <li>Data Protection Act (Zimbabwe)</li>
                            <li>Labour Act (Chapter 28:01)</li>
                            <li>Health Professions Act</li>
                        </ul>
                    </section>
                </div>

                <div class="navigation-footer">
                    <a href="{{ route('welcome') }}">← Back to Home</a>
                    <a href="{{ route('terms') }}">View Terms of Service →</a>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer>
            <div class="footer-wrap">
                <div class="footer-grid">
                    <div class="footer-section">
                        <div class="footer-logo">
                            <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo">
                            <strong>HSC</strong>
                        </div>
                        <p>Health Service Commission - Working Together for People's Health</p>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="{{ route('login') }}">Login</a></li>
                            <li><a href="{{ route('register') }}">Register</a></li>
                            <li><a href="{{ route('incidents.create') }}">Report Incident</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Legal</h3>
                        <ul>
                            <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
                            <li><a href="{{ route('terms') }}">Terms of Service</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-section">
                        <h3>Support</h3>
                        <ul>
                            <li><a href="mailto:support@hsc.org.zw">support@hsc.org.zw</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="footer-copy">
                    <p>© 2026 Health Service Commission. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </body>
</html>
