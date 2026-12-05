<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - HSC Occupational Health System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Public Sans"', 'system-ui', 'sans-serif'],
                        serif: ['"Source Serif 4"', 'Georgia', 'serif'],
                    },
                    colors: {
                        ink: '#15231e',
                        muted: '#566660',
                        line: '#d7e0dc',
                        paper: '#f6f8f7',
                        hsc: { DEFAULT: '#0f5b45', dark: '#0a3f30', tint: '#e4f0ea' },
                        gold: '#e3a72f',
                    },
                },
            },
        }
    </script>
    <style>
        html { scroll-padding-top: 2rem; }
        .toc a[aria-current="true"] { color: #0f5b45; border-color: #0f5b45; font-weight: 600; }
        .prose-hsc p { max-width: 68ch; line-height: 1.7; }
        .prose-hsc li { line-height: 1.65; }
        a:focus-visible, summary:focus-visible { outline: 2px solid #0f5b45; outline-offset: 3px; border-radius: 2px; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
        
        /* Watermark logo */
        body::before {
            content: '';
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            background-image: url('{{ asset("images/hsc-logo.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.08;
            z-index: 0;
            pointer-events: none;
        }
        
        @media (max-width: 768px) {
            body::before {
                width: 250px;
                height: 250px;
            }
        }
    </style>
</head>
<body class="bg-paper font-sans text-ink antialiased">
    <!-- Title block -->
    <div class="border-b border-line bg-white">
        <div class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
            <div class="h-1 w-14 bg-gold"></div>
            <div class="mt-6 flex items-start justify-between gap-4">
                <h1 class="font-serif text-4xl font-semibold tracking-tight sm:text-5xl">Terms of Service</h1>
                <a href="{{ route('welcome') }}" class="inline-flex items-center gap-2 rounded-lg bg-hsc px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all hover:bg-hsc-dark hover:shadow-md focus:outline-none focus:ring-2 focus:ring-hsc focus:ring-offset-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Home
                </a>
            </div>
            <p class="mt-4 max-w-2xl text-lg text-muted">
                Rules and guidelines for using the HSC Occupational Health System.
            </p>
            <p class="mt-6 text-sm text-muted">Last updated {{ now()->format('j F Y') }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-10 lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-14 lg:px-8 lg:py-14">
        <!-- Table of contents -->
        <aside class="mb-10 lg:mb-0">
            <details class="rounded border border-line bg-white lg:hidden">
                <summary class="cursor-pointer px-4 py-3 text-sm font-semibold">On this page</summary>
                <nav class="border-t border-line px-4 py-3" aria-label="Terms sections">
                    <ol class="space-y-2 text-sm" id="toc-mobile"></ol>
                </nav>
            </details>
            <nav class="toc sticky top-8 hidden lg:block" aria-label="Terms sections">
                <p class="mb-3 text-sm font-semibold">On this page</p>
                <ol class="space-y-0.5 text-sm" id="toc-desktop"></ol>
            </nav>
        </aside>

        <!-- Content -->
        <main class="min-w-0">
            <!-- Summary -->
            <section class="mb-12 rounded border border-hsc/20 bg-hsc-tint p-6 sm:p-8" aria-labelledby="summary-title">
                <h2 id="summary-title" class="font-serif text-xl font-semibold text-hsc-dark">Key points</h2>
                <ul class="mt-4 grid gap-x-8 gap-y-3 text-[15px] sm:grid-cols-2">
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>The system is for work-related occupational health matters only.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>You must provide accurate information and keep your account secure.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>All medical and personal data is confidential and monitored.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>Violations may result in account suspension and legal action.</li>
                </ul>
            </section>

            <div class="prose-hsc divide-y divide-line [&>section]:py-9 [&>section:first-child]:pt-0">
                <section id="acceptance">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">1. Acceptance of terms</h2>
                    <p>
                        By accessing and using the Health Services Commission (HSC) Occupational Health System 
                        ("the System"), you agree to be bound by these Terms of Service ("Terms"). If you do not 
                        agree to these Terms, you must not use the System.
                    </p>
                </section>

                <section id="system-purpose">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">2. System purpose</h2>
                    <p class="mb-4">
                        The System is designed to manage and track occupational health incidents, injuries, and 
                        workplace safety matters for employees of health facilities under the Health Services Commission 
                        of Zimbabwe. It facilitates:
                    </p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Incident reporting and tracking</li>
                        <li>First aid record management</li>
                        <li>Medical review and board processes</li>
                        <li>Return to work coordination</li>
                        <li>Compliance and statutory reporting</li>
                        <li>Communication between stakeholders</li>
                    </ul>
                </section>

                <section id="user-eligibility">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">3. User eligibility</h2>
                    <p class="mb-3">The System is available to:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Employees of HSC health facilities</li>
                        <li>Supervisors and department heads</li>
                        <li>Human resources personnel</li>
                        <li>Medical officers and clinical staff</li>
                        <li>System administrators</li>
                        <li>Authorized government officials</li>
                    </ul>
                    <p class="mt-4">
                        User accounts require approval by authorized HSC personnel. Unauthorized access is prohibited.
                    </p>
                </section>

                <section id="user-accounts">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">4. User accounts and security</h2>
                    
                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">Account registration</h3>
                    <p class="mb-3">When creating an account, you agree to:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Provide accurate, complete, and current information</li>
                        <li>Maintain and update your information as needed</li>
                        <li>Use your real identity and work credentials</li>
                        <li>Not create multiple or duplicate accounts</li>
                    </ul>

                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">Password security</h3>
                    <p class="mb-3">You are responsible for:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Maintaining the confidentiality of your password</li>
                        <li>All activities that occur under your account</li>
                        <li>Immediately notifying HSC of any unauthorized access</li>
                        <li>Logging out when leaving your workstation</li>
                        <li>Not sharing your credentials with others</li>
                    </ul>
                </section>

                <section id="acceptable-use">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">5. Acceptable use policy</h2>
                    
                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">You MUST:</h3>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Use the System only for legitimate work-related purposes</li>
                        <li>Provide truthful and accurate information in incident reports</li>
                        <li>Respect the confidentiality of medical and personal information</li>
                        <li>Follow proper incident reporting procedures</li>
                        <li>Comply with all applicable laws and regulations</li>
                    </ul>

                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">You MUST NOT:</h3>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Submit false or fraudulent incident reports</li>
                        <li>Access data or records you are not authorized to view</li>
                        <li>Share sensitive information outside authorized channels</li>
                        <li>Attempt to breach system security measures</li>
                        <li>Use the System for personal or commercial purposes</li>
                        <li>Interfere with system operations or other users</li>
                        <li>Download, copy, or distribute data without authorization</li>
                        <li>Reverse engineer or attempt to extract source code</li>
                        <li>Use automated tools to access or scrape the System</li>
                    </ul>
                </section>

                <section id="data-accuracy">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">6. Data accuracy and reporting</h2>
                    <p class="mb-4">
                        Users submitting incident reports, medical information, or other data into the System 
                        certify that the information provided is true, accurate, and complete to the best of 
                        their knowledge. Intentional submission of false information may result in:
                    </p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Disciplinary action</li>
                        <li>Account suspension or termination</li>
                        <li>Legal consequences under Zimbabwean law</li>
                    </ul>
                </section>

                <section id="confidentiality">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">7. Confidentiality and privacy</h2>
                    <p class="mb-3">By using the System, you acknowledge that:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Medical and personal information is highly confidential</li>
                        <li>Access is granted on a need-to-know basis</li>
                        <li>Unauthorized disclosure is prohibited and may be prosecuted</li>
                        <li>Your activities are logged and monitored</li>
                        <li>Privacy rights are subject to legal and regulatory requirements</li>
                    </ul>
                    <p class="mt-4">
                        See our <a href="{{ route('privacy-policy') }}" class="font-medium text-hsc underline hover:text-hsc-dark">Privacy Policy</a> 
                        for detailed information on data handling.
                    </p>
                </section>

                <section id="system-availability">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">8. System availability</h2>
                    <p class="mb-3">While we strive to maintain continuous availability, HSC:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Does not guarantee uninterrupted access</li>
                        <li>May perform scheduled maintenance with notice</li>
                        <li>May suspend access for emergency repairs or security issues</li>
                        <li>Is not liable for temporary outages or data delays</li>
                    </ul>
                </section>

                <section id="intellectual-property">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">9. Intellectual property</h2>
                    <p class="mb-4">
                        The System, including all software, designs, text, graphics, and content, is the property 
                        of the Health Services Commission of Zimbabwe. You may not:
                    </p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Reproduce, modify, or distribute system components</li>
                        <li>Create derivative works</li>
                        <li>Remove or alter copyright notices</li>
                        <li>Use HSC branding without permission</li>
                    </ul>
                </section>

                <section id="notifications">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">10. Notifications and communications</h2>
                    <p class="mb-3">By using the System, you consent to receive:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Email notifications about incident status and updates</li>
                        <li>SMS messages for urgent notifications</li>
                        <li>System alerts and announcements</li>
                        <li>Administrative communications from HSC</li>
                    </ul>
                    <p class="mt-4">
                        These communications are essential to system operation and cannot be fully opted out of 
                        while maintaining an active account.
                    </p>
                </section>

                <section id="termination">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">11. Termination</h2>
                    
                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">Account termination</h3>
                    <p class="mb-3">HSC may suspend or terminate your account if:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>You violate these Terms</li>
                        <li>You engage in fraudulent or illegal activity</li>
                        <li>Your employment with HSC ends</li>
                        <li>Your account has been inactive for an extended period</li>
                        <li>System security is compromised</li>
                    </ul>

                    <h3 class="mb-2 mt-5 font-semibold text-hsc-dark">Effect of termination</h3>
                    <p>
                        Upon termination, your access will be revoked, but HSC will retain your data as required 
                        by law and for legitimate business purposes.
                    </p>
                </section>

                <section id="disclaimers">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">12. Disclaimers</h2>
                    <p class="mb-3">The System is provided "as is" without warranties of any kind. HSC disclaims:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Warranties of merchantability or fitness for a particular purpose</li>
                        <li>Guarantees of error-free or uninterrupted operation</li>
                        <li>Responsibility for decisions made based on system data</li>
                        <li>Liability for user-generated content or reports</li>
                    </ul>
                    <p class="mt-4 border-l-4 border-gold bg-white py-3 pl-4 pr-3 font-semibold">
                        The System is a tool for record-keeping and coordination. It does not replace professional 
                        medical judgment or legal advice.
                    </p>
                </section>

                <section id="limitation-of-liability">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">13. Limitation of liability</h2>
                    <p class="mb-3">To the maximum extent permitted by law, HSC shall not be liable for:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Indirect, incidental, or consequential damages</li>
                        <li>Loss of data or business interruption</li>
                        <li>Errors or omissions in content</li>
                        <li>Actions taken based on system information</li>
                        <li>Third-party service failures</li>
                    </ul>
                </section>

                <section id="indemnification">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">14. Indemnification</h2>
                    <p class="mb-3">You agree to indemnify and hold harmless HSC from any claims, damages, or expenses arising from:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Your violation of these Terms</li>
                        <li>Your misuse of the System</li>
                        <li>Your violation of any law or regulation</li>
                        <li>Your infringement of third-party rights</li>
                    </ul>
                </section>

                <section id="compliance">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">15. Compliance with laws</h2>
                    <p class="mb-3">Use of the System is subject to compliance with:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Zimbabwe Data Protection Act</li>
                        <li>Labour Act (Chapter 28:01)</li>
                        <li>Health Professions Act</li>
                        <li>National Social Security Authority (NSSA) regulations</li>
                        <li>All applicable occupational health and safety laws</li>
                    </ul>
                </section>

                <section id="modifications">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">16. Modifications to terms</h2>
                    <p>
                        HSC reserves the right to modify these Terms at any time. Changes will be effective upon 
                        posting to the System. Continued use after changes constitutes acceptance of the modified Terms. 
                        Significant changes will be communicated via system notification.
                    </p>
                </section>

                <section id="dispute-resolution">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">17. Dispute resolution</h2>
                    <p class="mb-3">Any disputes arising from these Terms or use of the System shall be resolved through:</p>
                    <ol class="list-decimal space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Internal HSC grievance procedures</li>
                        <li>Mediation if internal resolution fails</li>
                        <li>Jurisdiction of Zimbabwean courts</li>
                    </ol>
                </section>

                <section id="severability">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">18. Severability</h2>
                    <p>
                        If any provision of these Terms is found to be invalid or unenforceable, the remaining 
                        provisions shall continue in full force and effect.
                    </p>
                </section>

                <section id="acknowledgment">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">19. Acknowledgment</h2>
                    <p class="border-l-4 border-gold bg-white py-3 pl-4 pr-3 font-semibold">
                        By using the System, you acknowledge that you have read, understood, and agree to be bound 
                        by these Terms of Service and the Privacy Policy.
                    </p>
                </section>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-start gap-4 border-t border-line pt-6 text-sm font-medium">
                <a href="{{ route('privacy-policy') }}" class="text-hsc hover:text-hsc-dark hover:underline">&larr; Read the Privacy Policy</a>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-hsc-dark text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-8 text-sm sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p class="text-white/80">&copy; {{ now()->year }} Health Services Commission, Zimbabwe. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="{{ route('privacy-policy') }}" class="text-white/80 hover:text-white hover:underline underline-offset-4">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="underline underline-offset-4">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script>
        // Build the table of contents from the section headings and highlight the section being read.
        (function () {
            const sections = document.querySelectorAll('main .prose-hsc > section[id]');
            const desktop = document.getElementById('toc-desktop');
            const mobile = document.getElementById('toc-mobile');
            sections.forEach(function (s) {
                const title = s.querySelector('h2').textContent.replace(/^\d+\.\s*/, '');
                const d = document.createElement('li');
                d.innerHTML = '<a href="#' + s.id + '" class="block border-l-2 border-line py-1.5 pl-3 text-muted hover:text-ink">' + title + '</a>';
                desktop.appendChild(d);
                const m = document.createElement('li');
                m.innerHTML = '<a href="#' + s.id + '" class="block py-0.5 text-muted hover:text-ink">' + title + '</a>';
                mobile.appendChild(m);
            });
            const links = desktop.querySelectorAll('a');
            const byId = {};
            links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
            const observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) {
                        links.forEach(function (a) { a.removeAttribute('aria-current'); });
                        byId[e.target.id].setAttribute('aria-current', 'true');
                    }
                });
            }, { rootMargin: '-20% 0px -70% 0px' });
            sections.forEach(function (s) { observer.observe(s); });
        })();
    </script>
</body>
</html>
