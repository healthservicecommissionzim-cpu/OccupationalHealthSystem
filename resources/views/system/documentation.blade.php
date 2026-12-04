<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $currentDoc ? $currentDoc['title'] . ' | ' : '' }}System Documentation - HSC OHS</title>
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
        .prose-hsc h2 { scroll-margin-top: 2rem; }
        .prose-hsc h3 { scroll-margin-top: 2rem; }
        .prose-hsc h4 { scroll-margin-top: 2rem; }
        a:focus-visible, summary:focus-visible { outline: 2px solid #0f5b45; outline-offset: 3px; border-radius: 2px; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } }
        
        /* Role cards styling */
        .role-card { margin: 1.5rem 0; padding: 1.5rem; border: 1px solid #d7e0dc; border-radius: 12px; background: white; }
        .role-card-header { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1rem; }
        .role-card-icon { width: 48px; height: 48px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: #e4f0ea; color: #0f5b45; font-size: 1.25rem; }
        .role-card-title h3 { margin: 0 0 0.25rem !important; padding: 0 !important; border: 0 !important; font-size: 1.125rem !important; color: #0a3f30; }
        .role-purpose { margin: 0 !important; color: #566660 !important; font-size: 0.875rem !important; }
        .role-card h4 { margin-top: 1rem; color: #0f5b45; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700; }
        .role-card ul { margin: 0.5rem 0; }
        
        /* Alert styling */
        .alert { padding: 1rem; border-radius: 8px; margin: 1.5rem 0; border-left: 4px solid; }
        .alert-info { background: #e4f0ea; border-color: #0f5b45; color: #0a3f30; }
        .alert-success { background: #d1fae5; border-color: #10b981; color: #065f46; }
        .alert-warning { background: #fef3c7; border-color: #f59e0b; color: #92400e; }
        .alert-danger { background: #fee2e2; border-color: #ef4444; color: #991b1b; }
        .alert i { margin-right: 0.5rem; }
        .me-2 { margin-right: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
    </style>
</head>
<body class="bg-paper font-sans text-ink antialiased">
    <!-- Title block -->
    <div class="border-b border-line bg-white">
        <div class="mx-auto max-w-6xl px-5 py-12 lg:px-8 lg:py-16">
            <a href="{{ route('dashboards.super_admin') }}" class="inline-flex items-center gap-2 text-sm font-medium text-hsc hover:text-hsc-dark mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                Back to dashboard
            </a>
            <div class="h-1 w-14 bg-gold"></div>
            <h1 class="mt-6 font-serif text-4xl font-semibold tracking-tight sm:text-5xl">
                {{ $currentDoc ? $currentDoc['title'] : 'System Documentation' }}
            </h1>
            <p class="mt-4 max-w-2xl text-lg text-muted">
                @if($currentDoc)
                    Comprehensive guide for the HSC Occupational Health System
                @else
                    Learn how to use the HSC Occupational Health System effectively
                @endif
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-5 py-10 lg:grid lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-14 lg:px-8 lg:py-14">
        <!-- Table of contents -->
        <aside class="mb-10 lg:mb-0">
            <details class="rounded border border-line bg-white lg:hidden">
                <summary class="cursor-pointer px-4 py-3 text-sm font-semibold">Documentation topics</summary>
                <nav class="border-t border-line px-4 py-3" aria-label="Documentation topics">
                    <ol class="space-y-2 text-sm" id="toc-mobile">
                        @foreach($docs as $doc)
                            <li>
                                <a href="{{ route('system.documentation.show', $doc['slug']) }}" 
                                   class="block py-0.5 {{ $currentDoc && $currentDoc['slug'] === $doc['slug'] ? 'text-hsc font-semibold' : 'text-muted hover:text-ink' }}">
                                    {{ $doc['title'] }}
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </nav>
            </details>
            <nav class="toc sticky top-8 hidden lg:block" aria-label="Documentation topics">
                <p class="mb-3 text-sm font-semibold">Documentation</p>
                <ol class="space-y-0.5 text-sm">
                    @foreach($docs as $doc)
                        <li>
                            <a href="{{ route('system.documentation.show', $doc['slug']) }}" 
                               class="block border-l-2 py-1.5 pl-3 {{ $currentDoc && $currentDoc['slug'] === $doc['slug'] ? 'border-hsc text-hsc font-semibold' : 'border-line text-muted hover:text-ink' }}">
                                {{ $doc['title'] }}
                            </a>
                        </li>
                    @endforeach
                </ol>
            </nav>
        </aside>

        <!-- Content -->
        <main class="min-w-0">
            @if($currentDoc)
                <article class="prose-hsc">
                    <div class="rounded border border-line bg-white p-6 sm:p-8">
                        {!! $currentDoc['content'] !!}
                    </div>
                </article>

                @php
                    $currentIndex = array_search($currentDoc, $docs);
                    $prevDoc = $currentIndex !== false && $currentIndex > 0 ? $docs[$currentIndex - 1] : null;
                    $nextDoc = $currentIndex !== false && $currentIndex < count($docs) - 1 ? $docs[$currentIndex + 1] : null;
                @endphp

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6 text-sm font-medium">
                    @if($prevDoc)
                        <a href="{{ route('system.documentation.show', $prevDoc['slug']) }}" class="text-hsc hover:text-hsc-dark hover:underline">
                            &larr; {{ $prevDoc['title'] }}
                        </a>
                    @else
                        <span></span>
                    @endif
                    
                    @if($nextDoc)
                        <a href="{{ route('system.documentation.show', $nextDoc['slug']) }}" class="text-hsc hover:text-hsc-dark hover:underline">
                            {{ $nextDoc['title'] }} &rarr;
                        </a>
                    @else
                        <span></span>
                    @endif
                </div>
            @else
                <!-- Overview page -->
                <div class="rounded border border-hsc/20 bg-hsc-tint p-6 sm:p-8 mb-8">
                    <h2 class="font-serif text-xl font-semibold text-hsc-dark">Welcome to the documentation</h2>
                    <p class="mt-3 text-[15px] text-muted leading-relaxed">
                        Select a topic from the left sidebar to view detailed guides on using the HSC Occupational Health System.
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach($docs as $doc)
                        <a href="{{ route('system.documentation.show', $doc['slug']) }}" 
                           class="rounded border border-line bg-white p-5 hover:border-hsc/50 hover:shadow-md transition-all">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-hsc-tint text-hsc">
                                    <i class="fa-solid {{ $doc['icon'] }}"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-ink">{{ $doc['title'] }}</h3>
                                    <p class="mt-1 text-sm text-muted">Learn more &rarr;</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <!-- Help section -->
            <div class="mt-8 rounded border border-line bg-gradient-to-br from-hsc-tint to-white p-6">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-hsc text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-ink">Need additional help?</h3>
                        <p class="mt-1 text-sm text-muted">Contact IT Support for assistance with the system.</p>
                        <a href="mailto:support@hsc.org.zw" class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-hsc hover:text-hsc-dark">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            support@hsc.org.zw
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-hsc-dark text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-8 text-sm sm:flex-row sm:items-center sm:justify-between lg:px-8">
            <p class="text-white/80">&copy; {{ now()->year }} Health Services Commission, Zimbabwe. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="{{ route('privacy-policy') }}" class="text-white/80 hover:text-white hover:underline underline-offset-4">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="text-white/80 hover:text-white hover:underline underline-offset-4">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>
</html>
