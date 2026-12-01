<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - HSC Occupational Health System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex justify-between items-center">
                    <h1 class="text-2xl font-bold text-gray-900">HSC Occupational Health System</h1>
                    <a href="{{ route('welcome') }}" class="text-blue-600 hover:text-blue-800">Back to Home</a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="bg-white shadow rounded-lg p-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">Privacy Policy</h1>
                
                <p class="text-sm text-gray-600 mb-8">Last Updated: {{ now()->format('F d, Y') }}</p>

                <div class="space-y-6 text-gray-700">
                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">1. Introduction</h2>
                        <p>
                            The Health Services Commission (HSC) of Zimbabwe is committed to protecting the privacy and security 
                            of personal information collected through the Occupational Health System ("the System"). This Privacy 
                            Policy explains how we collect, use, disclose, and safeguard your information when you use our system.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">2. Information We Collect</h2>
                        <h3 class="text-lg font-medium text-gray-800 mb-2">Personal Information</h3>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li>Full name, employee number, and national ID</li>
                            <li>Contact information (phone number, email address)</li>
                            <li>Employment details (facility, department, designation)</li>
                            <li>Organizational affiliation and role</li>
                        </ul>

                        <h3 class="text-lg font-medium text-gray-800 mb-2 mt-4">Health Information</h3>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li>Incident reports and injury details</li>
                            <li>Medical certificates and treatment records</li>
                            <li>First aid records</li>
                            <li>Return to work assessments</li>
                            <li>Medical board recommendations</li>
                        </ul>

                        <h3 class="text-lg font-medium text-gray-800 mb-2 mt-4">System Usage Information</h3>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li>Login credentials and access logs</li>
                            <li>IP addresses and device information</li>
                            <li>System interaction data and timestamps</li>
                            <li>Communication logs (SMS and email notifications)</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">3. How We Use Your Information</h2>
                        <p class="mb-2">We use the collected information for the following purposes:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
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
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">4. Legal Basis for Processing</h2>
                        <p class="mb-2">We process your personal data under the following legal bases:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li><strong>Legal Obligation:</strong> Compliance with Zimbabwean labor laws and health regulations</li>
                            <li><strong>Legitimate Interests:</strong> Ensuring workplace safety and health of employees</li>
                            <li><strong>Public Interest:</strong> Managing occupational health in the public health sector</li>
                            <li><strong>Vital Interests:</strong> Protecting the life and health of workers</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">5. Information Sharing and Disclosure</h2>
                        <p class="mb-2">Your information may be shared with:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li><strong>Healthcare Providers:</strong> District Medical Officers, medical boards, and treating physicians</li>
                            <li><strong>HR Personnel:</strong> Human resources staff managing your case</li>
                            <li><strong>Supervisors:</strong> Your immediate supervisors for incident management</li>
                            <li><strong>Government Authorities:</strong> Ministry of Health, labor authorities when legally required</li>
                            <li><strong>System Administrators:</strong> IT support personnel for technical purposes only</li>
                        </ul>
                        <p class="mt-4">
                            <strong>We do NOT sell, rent, or trade your personal information to third parties.</strong>
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">6. Data Security</h2>
                        <p class="mb-2">We implement comprehensive security measures including:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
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
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">7. Data Retention</h2>
                        <p>
                            We retain your personal information for as long as necessary to fulfill the purposes outlined 
                            in this policy and to comply with legal requirements:
                        </p>
                        <ul class="list-disc list-inside space-y-2 ml-4 mt-2">
                            <li><strong>Incident Records:</strong> Retained for 7 years after case closure (per labor regulations)</li>
                            <li><strong>Medical Records:</strong> Retained permanently for occupational health tracking</li>
                            <li><strong>System Logs:</strong> Retained for 2 years for security and audit purposes</li>
                            <li><strong>User Accounts:</strong> Retained while employment is active, archived upon termination</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">8. Your Rights</h2>
                        <p class="mb-2">You have the following rights regarding your personal information:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li><strong>Access:</strong> Request a copy of your personal data we hold</li>
                            <li><strong>Correction:</strong> Request correction of inaccurate or incomplete data</li>
                            <li><strong>Explanation:</strong> Understand how your data is being used</li>
                            <li><strong>Objection:</strong> Object to processing of your data in certain circumstances</li>
                        </ul>
                        <p class="mt-4">
                            To exercise these rights, please contact the HSC Data Protection Officer at 
                            <a href="mailto:dpo@hsc.org.zw" class="text-blue-600 hover:underline">dpo@hsc.org.zw</a>
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">9. Cookies and Tracking</h2>
                        <p>
                            The System uses essential cookies for:
                        </p>
                        <ul class="list-disc list-inside space-y-2 ml-4 mt-2">
                            <li>Session management and user authentication</li>
                            <li>Security protection (CSRF tokens)</li>
                            <li>System functionality and user preferences</li>
                        </ul>
                        <p class="mt-4">
                            We do not use advertising or tracking cookies. All cookies are essential for system operation.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">10. Third-Party Services</h2>
                        <p class="mb-2">The System integrates with the following third-party services:</p>
                        <ul class="list-disc list-inside space-y-2 ml-4">
                            <li><strong>Econet SMS Service:</strong> For sending SMS notifications (Zimbabwe-based)</li>
                            <li><strong>Email Services:</strong> For sending system notifications</li>
                            <li><strong>Google Maps:</strong> For incident location mapping (optional feature)</li>
                        </ul>
                        <p class="mt-4">
                            These services are bound by their own privacy policies and data protection agreements.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">11. Children's Privacy</h2>
                        <p>
                            This system is designed for healthcare workers and administrative staff. We do not knowingly 
                            collect information from individuals under 18 years of age.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">12. Changes to This Policy</h2>
                        <p>
                            We may update this Privacy Policy from time to time. Changes will be posted on this page with 
                            an updated revision date. Significant changes will be communicated via system notifications.
                        </p>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">13. Contact Information</h2>
                        <p class="mb-2">For questions or concerns about this Privacy Policy, please contact:</p>
                        <div class="bg-gray-50 p-4 rounded-lg mt-4">
                            <p><strong>Health Services Commission</strong></p>
                            <p>Data Protection Officer</p>
                            <p>Email: <a href="mailto:dpo@hsc.org.zw" class="text-blue-600 hover:underline">dpo@hsc.org.zw</a></p>
                            <p>Phone: +263 4 XXX XXX</p>
                            <p>Address: HSC Headquarters, Harare, Zimbabwe</p>
                        </div>
                    </section>

                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 mb-3">14. Governing Law</h2>
                        <p>
                            This Privacy Policy is governed by the laws of Zimbabwe, including but not limited to:
                        </p>
                        <ul class="list-disc list-inside space-y-2 ml-4 mt-2">
                            <li>Data Protection Act (Zimbabwe)</li>
                            <li>Labour Act (Chapter 28:01)</li>
                            <li>Health Professions Act</li>
                        </ul>
                    </section>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <a href="{{ route('welcome') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            ← Back to Home
                        </a>
                        <a href="{{ route('terms') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            View Terms of Service →
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="text-center">
                    <p>&copy; {{ now()->year }} Health Services Commission, Zimbabwe. All rights reserved.</p>
                    <div class="mt-2 space-x-4">
                        <a href="{{ route('privacy-policy') }}" class="text-gray-300 hover:text-white">Privacy Policy</a>
                        <span class="text-gray-500">|</span>
                        <a href="{{ route('terms') }}" class="text-gray-300 hover:text-white">Terms of Service</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
