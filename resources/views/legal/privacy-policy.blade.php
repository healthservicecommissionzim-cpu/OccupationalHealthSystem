<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - HSC Occupational Health System</title>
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
        html { scroll-padding-top: 5.5rem; }
        .toc a[aria-current="true"] { color: #0f5b45; border-color: #0f5b45; font-weight: 600; }
        .prose-hsc p { max-width: 68ch; line-height: 1.7; }
        .prose-hsc li { line-height: 1.65; }
        a:focus-visible, summary:focus-visible { outline: 2px solid #0f5b45; outline-offset: 3px; border-radius: 2px; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
    </style>
</head>
<body class="bg-paper font-sans text-ink antialiased">
    <!-- Header -->
    <header class="sticky top-0 z-20 border-b border-line bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3 lg:px-8">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded bg-hsc text-lg font-serif font-semibold text-white" aria-hidden="true">H</span>
                <div class="leading-tight">
                    <p class="text-sm font-semibold">HSC Occupational Health System</p>
                    <p class="text-xs text-muted">Health Services Commission, Zimbabwe</p>
                </div>
            </div>
            <a href="{{ route('welcome') }}" class="text-sm font-medium text-hsc hover:text-hsc-dark hover:underline">Back to home</a>
        </div>
    </header>

    <!-- Title block -->
    <div class="border-b border-line bg-white">
        <div class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
            <div class="h-1 w-14 bg-gold"></div>
            <h1 class="mt-6 font-serif text-4xl font-semibold tracking-tight sm:text-5xl">Privacy Policy</h1>
            <p class="mt-4 max-w-2xl text-lg text-muted">
                How the Health Services Commission collects, uses, shares and protects your information in the Occupational Health System.
            </p>
            <p class="mt-6 text-sm text-muted">Last updated {{ now()->format('j F Y') }}</p>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-10 lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-14 lg:px-8 lg:py-14">
        <!-- Table of contents -->
        <aside class="mb-10 lg:mb-0">
            <details class="rounded border border-line bg-white lg:hidden">
                <summary class="cursor-pointer px-4 py-3 text-sm font-semibold">On this page</summary>
                <nav class="border-t border-line px-4 py-3" aria-label="Policy sections">
                    <ol class="space-y-2 text-sm" id="toc-mobile"></ol>
                </nav>
            </details>
            <nav class="toc sticky top-24 hidden lg:block" aria-label="Policy sections">
                <p class="mb-3 text-sm font-semibold">On this page</p>
                <ol class="space-y-0.5 text-sm" id="toc-desktop"></ol>
            </nav>
        </aside>

        <!-- Content -->
        <main class="min-w-0">
            <!-- Summary -->
            <section class="mb-12 rounded border border-hsc/20 bg-hsc-tint p-6 sm:p-8" aria-labelledby="summary-title">
                <h2 id="summary-title" class="font-serif text-xl font-semibold text-hsc-dark">The short version</h2>
                <ul class="mt-4 grid gap-x-8 gap-y-3 text-[15px] sm:grid-cols-2">
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>We collect the personal, employment and health details needed to manage workplace incidents.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>Only people involved in your case, such as clinicians, HR and supervisors, can see it.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>We never sell, rent or trade your personal information.</li>
                    <li class="flex gap-3"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-hsc"></span>You can ask to see, correct or object to how we use your data at <a href="mailto:dpo@hsc.org.zw" class="font-medium text-hsc underline">dpo@hsc.org.zw</a>.</li>
                </ul>
            </section>

            <div class="prose-hsc divide-y divide-line [&>section]:py-9 [&>section:first-child]:pt-0">
                <section id="introduction">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">1. Introduction</h2>
                    <p>
                        The Health Services Commission (HSC) of Zimbabwe is committed to protecting the privacy and security
                        of personal information collected through the Occupational Health System ("the System"). This Privacy
                        Policy explains how we collect, use, disclose, and safeguard your information when you use our system.
                    </p>
                </section>

                <section id="information-we-collect">
                    <h2 class="mb-5 font-serif text-2xl font-semibold">2. Information we collect</h2>
                    <div class="grid gap-8 md:grid-cols-3">
                        <div>
                            <h3 class="mb-2 font-semibold text-hsc-dark">Personal information</h3>
                            <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                                <li>Full name, employee number, and national ID</li>
                                <li>Contact information (phone number, email address)</li>
                                <li>Employment details (facility, department, designation)</li>
                                <li>Organizational affiliation and role</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="mb-2 font-semibold text-hsc-dark">Health information</h3>
                            <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                                <li>Incident reports and injury details</li>
                                <li>Medical certificates and treatment records</li>
                                <li>First aid records</li>
                                <li>Return to work assessments</li>
                                <li>Medical board recommendations</li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="mb-2 font-semibold text-hsc-dark">System usage information</h3>
                            <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                                <li>Login credentials and access logs</li>
                                <li>IP addresses and device information</li>
                                <li>System interaction data and timestamps</li>
                                <li>Communication logs (SMS and email notifications)</li>
                            </ul>
                        </div>
                    </div>
                </section>

                <section id="how-we-use-your-information">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">3. How we use your information</h2>
                    <p class="mb-4">We use the collected information for the following purposes:</p>
                    <dl class="grid gap-x-8 gap-y-4 text-[15px] sm:grid-cols-[11rem_1fr]">
                        <dt class="font-semibold">Incident management</dt><dd>To process, track, and manage occupational health incidents</dd>
                        <dt class="font-semibold">Healthcare coordination</dt><dd>To facilitate medical care, treatment, and return to work processes</dd>
                        <dt class="font-semibold">Compliance</dt><dd>To meet statutory reporting requirements and workplace safety regulations</dd>
                        <dt class="font-semibold">Communication</dt><dd>To send notifications, reminders, and updates regarding incidents and cases</dd>
                        <dt class="font-semibold">System administration</dt><dd>To manage user accounts, access control, and system security</dd>
                        <dt class="font-semibold">Analytics</dt><dd>To generate reports, identify trends, and improve workplace safety</dd>
                        <dt class="font-semibold">Audit</dt><dd>To maintain accountability and track system activities</dd>
                    </dl>
                </section>

                <section id="legal-basis">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">4. Legal basis for processing</h2>
                    <p class="mb-4">We process your personal data under the following legal bases:</p>
                    <dl class="grid gap-x-8 gap-y-4 text-[15px] sm:grid-cols-[11rem_1fr]">
                        <dt class="font-semibold">Legal obligation</dt><dd>Compliance with Zimbabwean labor laws and health regulations</dd>
                        <dt class="font-semibold">Legitimate interests</dt><dd>Ensuring workplace safety and health of employees</dd>
                        <dt class="font-semibold">Public interest</dt><dd>Managing occupational health in the public health sector</dd>
                        <dt class="font-semibold">Vital interests</dt><dd>Protecting the life and health of workers</dd>
                    </dl>
                </section>

                <section id="sharing">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">5. Information sharing and disclosure</h2>
                    <p class="mb-4">Your information may be shared with:</p>
                    <dl class="grid gap-x-8 gap-y-4 text-[15px] sm:grid-cols-[11rem_1fr]">
                        <dt class="font-semibold">Healthcare providers</dt><dd>District Medical Officers, medical boards, and treating physicians</dd>
                        <dt class="font-semibold">HR personnel</dt><dd>Human resources staff managing your case</dd>
                        <dt class="font-semibold">Supervisors</dt><dd>Your immediate supervisors for incident management</dd>
                        <dt class="font-semibold">Government authorities</dt><dd>Ministry of Health, labor authorities when legally required</dd>
                        <dt class="font-semibold">System administrators</dt><dd>IT support personnel for technical purposes only</dd>
                    </dl>
                    <p class="mt-6 border-l-4 border-gold bg-white py-3 pl-4 pr-3 font-semibold">
                        We do NOT sell, rent, or trade your personal information to third parties.
                    </p>
                </section>

                <section id="data-security">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">6. Data security</h2>
                    <p class="mb-4">We implement comprehensive security measures including:</p>
                    <ul class="grid gap-x-8 gap-y-2 text-[15px] sm:grid-cols-2">
                        @foreach ([
                            'HTTPS encryption for all data transmission',
                            'Secure password hashing using industry-standard algorithms',
                            'Role-based access control limiting data access to authorized personnel',
                            'Regular security audits and system monitoring',
                            'Secure database storage with encrypted sensitive fields',
                            'Activity logging and suspicious activity detection',
                            'Regular security updates and patches',
                        ] as $measure)
                            <li class="flex gap-3">
                                <svg class="mt-1 h-4 w-4 shrink-0 text-hsc" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M4 10.5l4 4 8-9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span>{{ $measure }}</span>
                            </li>
                        @endforeach
                    </ul>
                </section>

                <section id="data-retention">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">7. Data retention</h2>
                    <p class="mb-5">
                        We retain your personal information for as long as necessary to fulfill the purposes outlined
                        in this policy and to comply with legal requirements:
                    </p>
                    <div class="overflow-x-auto rounded border border-line bg-white">
                        <table class="w-full min-w-[30rem] text-left text-[15px]">
                            <thead class="bg-paper text-sm text-muted">
                                <tr><th class="px-4 py-3 font-semibold">Record</th><th class="px-4 py-3 font-semibold">How long we keep it</th></tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                <tr><td class="px-4 py-3 font-medium">Incident records</td><td class="px-4 py-3">7 years after case closure (per labor regulations)</td></tr>
                                <tr><td class="px-4 py-3 font-medium">Medical records</td><td class="px-4 py-3">Permanently, for occupational health tracking</td></tr>
                                <tr><td class="px-4 py-3 font-medium">System logs</td><td class="px-4 py-3">2 years, for security and audit purposes</td></tr>
                                <tr><td class="px-4 py-3 font-medium">User accounts</td><td class="px-4 py-3">While employment is active; archived upon termination</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="your-rights">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">8. Your rights</h2>
                    <p class="mb-4">You have the following rights regarding your personal information:</p>
                    <dl class="grid gap-x-8 gap-y-4 text-[15px] sm:grid-cols-[11rem_1fr]">
                        <dt class="font-semibold">Access</dt><dd>Request a copy of your personal data we hold</dd>
                        <dt class="font-semibold">Correction</dt><dd>Request correction of inaccurate or incomplete data</dd>
                        <dt class="font-semibold">Explanation</dt><dd>Understand how your data is being used</dd>
                        <dt class="font-semibold">Objection</dt><dd>Object to processing of your data in certain circumstances</dd>
                    </dl>
                    <p class="mt-5">
                        To exercise these rights, contact the HSC Data Protection Officer at
                        <a href="mailto:dpo@hsc.org.zw" class="font-medium text-hsc underline hover:text-hsc-dark">dpo@hsc.org.zw</a>.
                    </p>
                </section>

                <section id="cookies">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">9. Cookies and tracking</h2>
                    <p class="mb-3">The System uses essential cookies for:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Session management and user authentication</li>
                        <li>Security protection (CSRF tokens)</li>
                        <li>System functionality and user preferences</li>
                    </ul>
                    <p class="mt-4">We do not use advertising or tracking cookies. All cookies are essential for system operation.</p>
                </section>

                <section id="third-party-services">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">10. Third-party services</h2>
                    <p class="mb-4">The System integrates with the following third-party services:</p>
                    <dl class="grid gap-x-8 gap-y-4 text-[15px] sm:grid-cols-[11rem_1fr]">
                        <dt class="font-semibold">Econet SMS Service</dt><dd>For sending SMS notifications (Zimbabwe-based)</dd>
                        <dt class="font-semibold">Email services</dt><dd>For sending system notifications</dd>
                        <dt class="font-semibold">Google Maps</dt><dd>For incident location mapping (optional feature)</dd>
                    </dl>
                    <p class="mt-4">These services are bound by their own privacy policies and data protection agreements.</p>
                </section>

                <section id="childrens-privacy">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">11. Children's privacy</h2>
                    <p>
                        This system is designed for healthcare workers and administrative staff. We do not knowingly
                        collect information from individuals under 18 years of age.
                    </p>
                </section>

                <section id="changes">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">12. Changes to this policy</h2>
                    <p>
                        We may update this Privacy Policy from time to time. Changes will be posted on this page with
                        an updated revision date. Significant changes will be communicated via system notifications.
                    </p>
                </section>

                <section id="contact">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">13. Contact information</h2>
                    <p class="mb-4">For questions or concerns about this Privacy Policy, please contact:</p>
                    <address class="rounded border border-line bg-white p-5 not-italic leading-relaxed">
                        <p class="font-semibold">Health Services Commission</p>
                        <p class="text-muted">Data Protection Officer</p>
                        <p class="mt-3">Email: <a href="mailto:dpo@hsc.org.zw" class="font-medium text-hsc underline hover:text-hsc-dark">dpo@hsc.org.zw</a></p>
                        <p>Phone: +263 4 XXX XXX</p>
                        <p>Address: HSC Headquarters, Harare, Zimbabwe</p>
                    </address>
                </section>

                <section id="governing-law">
                    <h2 class="mb-3 font-serif text-2xl font-semibold">14. Governing law</h2>
                    <p class="mb-3">This Privacy Policy is governed by the laws of Zimbabwe, including but not limited to:</p>
                    <ul class="list-disc space-y-1.5 pl-5 text-[15px] marker:text-gold">
                        <li>Data Protection Act (Zimbabwe)</li>
                        <li>Labour Act (Chapter 28:01)</li>
                        <li>Health Professions Act</li>
                    </ul>
                </section>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6 text-sm font-medium">
                <a href="{{ route('welcome') }}" class="text-hsc hover:text-hsc-dark hover:underline">&larr; Back to home</a>
                <a href="{{ route('terms') }}" class="text-hsc hover:text-hsc-dark hover:underline">Read the Terms of Service &rarr;</a>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-hsc-dark text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-8 text-sm sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p class="text-white/80">&copy; {{ now()->year }} Health Services Commission, Zimbabwe. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="{{ route('privacy-policy') }}" class="underline underline-offset-4">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="text-white/80 hover:text-white hover:underline underline-offset-4">Terms of Service</a>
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
