<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HSC-OHS | Occupational Health & Safety Portal - Zimbabwe Healthcare Workers</title>
    <meta name="description" content="Report workplace incidents, exposures, and access occupational health services for Zimbabwe healthcare workers. Secure, fast, and confidential.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/hsc-logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/hsc-logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/hsc-logo.png') }}">
    
    <!-- DNS Prefetch for faster external resource loading -->
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="https://cdn.botpress.cloud">
    <link rel="dns-prefetch" href="https://files.bpcontent.cloud">
    
    <!-- Preconnect for critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Optimized font loading with media trick -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"></noscript>
    

    
    <!-- Preload critical assets -->
    <link rel="preload" href="{{ asset('images/hsc-logo.png') }}" as="image">
    <link rel="preload" href="{{ asset('images/hero image.jpg') }}" as="image" fetchpriority="high">
    
    <!-- Critical CSS will be inlined below, rest loaded async -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-Avb2QiuDEEvB4bZJYdft2mNjVShBftLdPG8FJ0V7irTLQ8Uo0qcPxh4Plq7G5tGm0rU+1SPhVotteLpBERwTkw==" crossorigin="anonymous"></noscript>
    
    <!-- Botpress Chatbot Script - Lazy loaded after page load -->
    <script>
        // Defer Botpress loading until after page is fully loaded
        window.addEventListener('load', function() {
            setTimeout(function() {
                var script1 = document.createElement('script');
                script1.src = 'https://cdn.botpress.cloud/webchat/v5.0/inject.js';
                script1.async = true;
                document.body.appendChild(script1);
                
                script1.onload = function() {
                    var script2 = document.createElement('script');
                    script2.src = 'https://files.bpcontent.cloud/2026/10/21/16/20261021161004-5GQMAHNX.js';
                    script2.async = true;
                    document.body.appendChild(script2);
                };
            }, 2000); // Load 2 seconds after page load
        });
    </script>
    
    @vite(['resources/css/app.css'])
    <style>
        :root {
            --brand: #1D4533;
            --brand-dark: #0f2818;
            --brand-light: #f0fdf4;
            --dark: #000000;
            --slate: #475569;
            --light: #FBFBFA;
            --white: #ffffff;
            --yellow: #fef3c7;
            --yellow-dark: #92400e;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Screen reader only utility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
        
        html {
            height: 100%;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0f172a;
            overflow-x: hidden;
            background: linear-gradient(to bottom, #ffffff 0%, #f9fafb 100%);
            position: relative;
            min-height: 100%;
            display: flex;
            flex-direction: column;
            margin: 0;
            padding: 0;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(29, 69, 51, 0.02) 1px, transparent 1px),
                radial-gradient(circle at 90% 80%, rgba(29, 69, 51, 0.02) 1px, transparent 1px);
            background-size: 50px 50px, 80px 80px;
            z-index: -1;
            pointer-events: none;
            will-change: transform;
        }
        
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: transparent;
            z-index: -1;
            pointer-events: none;
        }
        
        /* Emergency Banner */
        .emergency-banner {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            padding: 0.6rem 4%;
            text-align: center;
            font-weight: 600;
            color: var(--yellow-dark);
            border-bottom: 2px solid #fbbf24;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            font-size: 0.8rem;
            flex-wrap: wrap;
        }
        
        .emergency-banner i {
            color: #f59e0b;
        }
        
        /* Header should stay visible when menu is open on mobile */
        header {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            padding: 0.75rem 2%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        @media (min-width: 768px) {
            header {
                padding: 0.75rem 4%;
            }
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            flex-shrink: 0;
            max-width: 70%;
        }
        
        .logo:hover {
            text-decoration: none !important;
        }
        
        .logo img {
            height: 45px;
            width: auto;
            max-height: 45px;
            object-fit: contain;
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .logo img {
                height: 48px;
            }
            
            .logo {
                max-width: none;
            }
        }
        
        .logo-text {
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--brand);
            letter-spacing: -0.02em;
        }
        
        nav {
            display: flex;
            gap: 1.75rem;
            align-items: center;
        }
        
        nav a {
            text-decoration: none !important;
            color: var(--slate);
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s;
            position: relative;
        }
        
        nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #10b981, #059669);
            transition: width 0.3s ease;
        }
        
        nav a:hover {
            color: var(--brand);
            text-decoration: none !important;
        }
        
        nav a:hover::after {
            width: 100%;
        }
        
        .nav-buttons {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none !important;
            transition: all 0.3s;
            font-size: 0.8rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-outline {
            background: transparent;
            color: var(--brand);
            border: 1.5px solid var(--brand);
        }
        
        .btn-outline:hover {
            background: var(--brand);
            color: white;
            text-decoration: none !important;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            color: white !important;
            text-decoration: none !important;
        }
        
        /* Hero Section - Modern Redesign with optimized background */
        .hero {
            background-color: #1a1a1a;
            background-image: 
                linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.5) 100%), 
                url('{{ asset("images/hero image.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 6rem 4% 5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: white;
            content-visibility: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4rem;
        }

        /* Remove heavy animations */
        .hero::before {
            display: none;
        }
        
        .hero-content {
            flex: 1;
            max-width: 600px;
            z-index: 2;
        }
        
        .hero-image {
            display: none;
        }
        
        /* Desktop/Laptop: Split layout with image on right */
        @media (min-width: 1024px) {
            .hero {
                background: linear-gradient(135deg, #0a3f30 0%, #1D4533 100%);
                padding: 4rem 6%;
                text-align: left;
                min-height: 600px;
            }
            
            .hero-content {
                flex: 1;
                max-width: 550px;
            }
            
            .hero-image {
                display: block;
                flex: 1;
                max-width: 500px;
                position: relative;
            }
            
            .hero-image img {
                width: 100%;
                height: auto;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                object-fit: cover;
                max-height: 550px;
            }
            
            .hero-actions {
                justify-content: flex-start;
            }
        }

        /* Mobile hero */
        @media (max-width: 500px) {
            .hero {
                padding: 4rem 4% 3.5rem;
                min-height: 550px;
            }
        }
        
        .hero-badge {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: white;
            text-transform: uppercase;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            margin-bottom: 0;
            opacity: 0;
            animation: fadeIn 0.6s ease-out 0.8s forwards;
        }
        
        .hero-subtitle-heading {
            position: relative;
            z-index: 2;
            font-weight: 800;
            font-size: 0.875rem;
            color: white;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
            margin-top: 0;
            text-transform: uppercase;
            opacity: 0;
            animation: fadeIn 0.6s ease-out 0.1s forwards;
        }
        
        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
        
        .hero h1 {
            position: relative;
            z-index: 2;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: clamp(2rem, 6vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.03em;
            color: white;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
            opacity: 0;
            animation: fadeIn 0.6s ease-out 0.2s forwards;
        }
        
        .hero h1 span {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
        }
        
        .hero h1 span::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, transparent, #10b981, transparent);
            border-radius: 2px;
        }
        
        .hero p {
            position: relative;
            z-index: 2;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 1.15rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.95);
            max-width: 700px;
            margin: 0 auto 2.5rem;
            font-weight: 400;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            opacity: 0;
            animation: fadeIn 0.6s ease-out 0.4s forwards;
        }
        
        /* Hero Action Buttons */
        .hero-actions {
            position: relative;
            z-index: 2;
            display: flex;
            gap: 1rem;
            justify-content: center;
            align-items: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            opacity: 0;
            animation: fadeIn 0.6s ease-out 0.6s forwards;
        }
        
        .btn-hero-secondary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white !important;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none !important;
        }
        
        .btn-hero-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(16, 185, 129, 0.5);
            color: white !important;
            text-decoration: none !important;
        }
        
        @media (max-width: 500px) {
            .hero-actions {
                flex-direction: column;
                width: 100%;
                gap: 0.75rem;
                align-items: center;
            }
            
            .btn-hero-secondary {
                width: 85%;
                max-width: 280px;
                justify-content: center;
                padding: 0.875rem 1.5rem;
                font-size: 0.95rem;
            }
        }
        
        /* Benefits Section */
        .features {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            max-width: 1600px;
            margin: 0 auto;
            padding: 4rem 2% 4rem;
            position: relative;
            background: linear-gradient(to bottom, #f8fdfb 0%, #ffffff 100%);
            content-visibility: auto;
        }
        
        .benefits-header {
            text-align: center;
            margin-bottom: 2rem;
            grid-column: 1 / -1;
        }
        
        .benefits-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--brand);
            margin-bottom: 1rem;
        }
        
        .benefits-header p {
            font-size: 1.1rem;
            color: var(--slate);
            max-width: 600px;
            margin: 0 auto;
        }
        
        @media (max-width: 500px) {
            .benefits-header h2 {
                font-size: 1.75rem;
            }
            
            .benefits-header p {
                font-size: 0.95rem;
            }
        }
        
        /* Tablet: 2 columns */
        @media (min-width: 501px) and (max-width: 768px) {
            .features {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
                padding: 3rem 4% 3rem;
                max-width: 100%;
            }
        }
        
        /* Desktop: 4 columns in single row */
        @media (min-width: 769px) {
            .features {
                grid-template-columns: repeat(4, 1fr);
                gap: 1.75rem;
            }
        }
        
        /* Large Desktop: 4 columns maintained with more spacing */
        @media (min-width: 1440px) {
            .features {
                grid-template-columns: repeat(4, 1fr);
                gap: 2rem;
            }
        }
        
        /* Mobile: 1 column stacked */
        @media (max-width: 500px) {
            .features {
                background: #ffffff;
                padding: 3rem 4% 2.5rem;
                gap: 1.5rem;
                position: relative;
                max-width: 100%;
                margin-top: 2rem;
            }
            
            .benefits-header {
                padding: 0 5%;
                margin-bottom: 2rem;
            }
            
            .benefits-header p {
                font-size: 0.9rem;
                padding: 0;
                line-height: 1.6;
            }
            
            .benefit-card {
                padding: 1.75rem 1.25rem;
            }
        }
        
        .benefit-card {
            background: white;
            border-radius: 20px;
            padding: 2rem 1.5rem;
            box-shadow: 0 4px 24px rgba(29, 69, 51, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            text-decoration: none !important;
            color: inherit;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.75rem;
            position: relative;
            border: 1px solid rgba(29, 69, 51, 0.08);
            overflow: hidden;
            will-change: transform;
        }
        
        .benefit-card-number {
            position: absolute;
            top: 1rem;
            right: 1rem;
            font-size: 0.875rem;
            font-weight: 700;
            color: #d1d5db;
            line-height: 1;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            z-index: 1;
        }
        
        .benefit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981, #059669);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        .benefit-card:hover::before {
            transform: scaleX(1);
        }
        
        .benefit-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 32px rgba(29, 69, 51, 0.12);
        }
        
        .benefit-card h3,
        .benefit-card p {
            text-decoration: none !important;
        }
        
        .benefit-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            color: var(--brand);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
            transition: transform 0.3s ease;
        }
        
        .benefit-card:hover .benefit-icon {
            transform: scale(1.05);
        }
        
        .benefit-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0;
            color: var(--dark);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        .benefit-card p {
            font-size: 0.8rem;
            line-height: 1.5;
            opacity: 1;
            margin: 0;
            color: #475569;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        
        
        
        /* Services Section */
        .services {
            padding: 4rem 1% 3rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            content-visibility: auto;
        }
        
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .service-card {
            text-align: center;
            padding: 2rem;
        }
        
        .service-icon {
            width: 60px;
            height: 60px;
            background: var(--brand-light);
            color: var(--brand);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1rem;
        }
        
        .service-card h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--dark);
        }
        
        .service-card p {
            font-size: 0.9rem;
            color: var(--slate);
            line-height: 1.6;
        }
        
        /* Stats Section */
        .stats {
            background: var(--light);
            padding: 3rem 4%;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .stat-item h2 {
            font-size: 3rem;
            font-weight: 800;
            color: var(--brand);
            margin-bottom: 0.5rem;
        }
        
        .stat-item p {
            font-size: 0.85rem;
            color: var(--slate);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }
        
        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, var(--brand) 0%, #2d5a47 100%);
            color: white;
            padding: 4rem 4%;
            text-align: center;
        }
        
        .cta h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        
        .cta .btn {
            background: white;
            color: var(--brand);
            font-size: 1rem;
            padding: 0.9rem 2rem;
        }
        
        .cta .btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
        }
        
        /* Testimonials */

        /* Footer - Professional Design with HSC Green Branding */
        footer {
            --footer-card: #1d4533;
            --footer-line: rgba(255, 255, 255, 0.15);
            --footer-mute: rgba(255, 255, 255, 0.75);
            --footer-deep: #ffffff;
            --footer-fresh: #079b6d;
            
            background: var(--footer-card);
            border-top: 1px solid var(--footer-line);
            padding: 1.5rem 4%;
            margin-top: auto;
            width: 100%;
        }
        
        @media (prefers-color-scheme: dark) {
            footer {
                --footer-card: #152e23;
                --footer-line: rgba(255, 255, 255, 0.1);
                --footer-mute: rgba(255, 255, 255, 0.7);
            }
        }
        
        .footer-wrap {
            max-width: 1280px;
            margin: 0 auto;
        }
        
        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 980px) {
            .footer-grid {
                grid-template-columns: 1fr 1fr 1fr;
                gap: 1.5rem;
                row-gap: 2rem;
            }
            
            .footer-section:first-child {
                grid-column: 1 / -1;
                text-align: left;
                padding-bottom: 1.5rem;
                border-bottom: 1px solid var(--footer-line);
            }
            
            .footer-logo {
                justify-content: flex-start;
            }
        }
        
        @media (max-width: 600px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            footer {
                padding: 1.5rem 4%;
            }
            
            .footer-section:first-child {
                grid-column: 1;
                text-align: left;
                padding-bottom: 0;
                border-bottom: none;
            }
            
            .footer-logo {
                justify-content: flex-start;
            }
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .footer-logo img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }
        
        .footer-logo strong {
            font-size: 0.9375rem;
            font-weight: 700;
            color: white;
        }
        
        .footer-section p {
            font-size: 0.75rem;
            color: var(--footer-mute);
            line-height: 1.4;
            margin: 0.25rem 0;
        }
        
        .footer-section h3 {
            color: var(--footer-deep);
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-section ul li {
            margin-bottom: 0.375rem;
        }
        
        .footer-section a {
            color: var(--footer-mute);
            text-decoration: none;
            font-size: 0.75rem;
            transition: color 0.2s;
            display: inline-block;
        }
        
        .footer-section a:hover {
            color: var(--footer-fresh);
        }
        
        .footer-copy {
            border-top: 1px solid var(--footer-line);
            padding-top: 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .footer-copy p {
            font-size: 0.6875rem;
            color: var(--footer-mute);
            margin: 0;
        }
        
        .footer-copy p {
            font-size: 0.8125rem;
            color: var(--footer-mute);
            margin: 0;
        }
        
        .footer-secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem 0;
            margin: 1rem 0 0.5rem;
            border-top: 1px solid var(--footer-line);
            border-bottom: 1px solid var(--footer-line);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #22c55e;
            text-transform: uppercase;
        }
        
        .footer-secure-badge i {
            font-size: 1rem;
            color: #22c55e;
        }
        
        @media (max-width: 600px) {
            .footer-secure-badge {
                font-size: 0.7rem;
                padding: 0.75rem 0;
            }
            
            .footer-secure-badge i {
                font-size: 0.9rem;
            }
        }
        
        /* Mobile Menu */
        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            border-radius: 8px;
            transition: background-color 0.3s;
            z-index: 1002;
            position: relative;
        }

        @media (max-width: 768px) {
            nav {
                display: none;
            }

            .nav-buttons {
                display: none;
            }

            .menu-toggle {
                display: flex;
            }
        }
        
        .menu-toggle:hover {
            background-color: rgba(29, 69, 51, 0.1);
        }
        
        .menu-toggle:focus-visible {
            outline: 2px solid var(--brand);
            outline-offset: 2px;
        }
        
        .hamburger-icon {
            width: 24px;
            height: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            pointer-events: none;
        }
        
        .hamburger-line {
            width: 100%;
            height: 3px;
            background-color: var(--brand);
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        
        /* When menu is open, transform to X */
        .menu-toggle.open .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }
        
        .menu-toggle.open .hamburger-line:nth-child(2) {
            opacity: 0;
            transform: translateX(-20px);
        }
        
        .menu-toggle.open .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(6px, -6px);
        }
        
        /* Mobile Menu Backdrop */
        .mobile-menu-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 2000;
            pointer-events: none;
        }

        .mobile-menu-backdrop.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100dvh;
            background: white;
            opacity: 0;
            transform: translateY(-100%);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease;
            z-index: 2001;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            pointer-events: none;
        }
        
        .mobile-menu.active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background: var(--brand-light);
        }

        .mobile-menu-close {
            background: none;
            border: none;
            font-size: 1.8rem;
            color: var(--brand);
            cursor: pointer;
            padding: 0.5rem;
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .mobile-menu-close:hover {
            background: rgba(29, 69, 51, 0.1);
        }
        
        .mobile-menu-content {
            padding: 0;
            display: flex;
            flex-direction: column;
            flex: 1;
            justify-content: center;
        }
        
        .close-menu {
            display: none;
        }
        
        .mobile-menu-nav {
            display: flex !important;
            flex-direction: column;
            padding: 2rem 0;
            gap: 0.5rem;
            flex: 1;
            justify-content: center;
        }
        
        .mobile-menu-nav a {
            text-decoration: none !important;
            color: var(--dark) !important;
            font-weight: 600;
            font-size: 1.5rem;
            padding: 1.25rem 2rem;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            text-align: left;
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
        
        .mobile-menu-nav a:hover {
            background: var(--brand-light);
            color: var(--brand);
            border-left-color: var(--brand);
            padding-left: 2.5rem;
        }
        
        .mobile-menu-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            padding: 2rem;
            margin-top: auto;
        }
        
        .mobile-menu-buttons .btn {
            width: 100%;
            justify-content: center;
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }
        
        /* Floating Chat Widget - Reduced animation complexity */
        .floating-chat-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(29, 69, 51, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 998;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            padding-top: 0.5rem;
        }
        
        .floating-chat-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 30px rgba(29, 69, 51, 0.4);
        }
        
        .floating-chat-btn:active {
            transform: scale(0.95);
        }
        
        /* Support Modal */
        .support-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }
        
        .support-modal.active {
            display: flex;
        }
        
        .support-modal-content {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 450px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            position: relative;
            animation: slideUp 0.3s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .close-support-modal {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--slate);
            cursor: pointer;
            padding: 0;
            transition: color 0.3s;
        }
        
        .close-support-modal:hover {
            color: var(--brand);
        }
        
        .support-modal-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .support-modal-header i {
            font-size: 2.5rem;
            color: var(--brand);
            margin-bottom: 0.75rem;
        }
        
        .support-modal-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0.5rem 0;
        }
        
        .support-modal-header p {
            font-size: 0.9rem;
            color: var(--slate);
            margin: 0.5rem 0 0;
        }
        
        .support-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-group label {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 0.75rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.9rem;
            color: #000000 !important;
            background-color: #ffffff !important;
            transition: all 0.3s;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af !important;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(29, 69, 51, 0.1);
            background-color: #ffffff !important;
            color: #000000 !important;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
            color: #000000 !important;
            background-color: #ffffff !important;
        }

        .form-group select {
            color: #000000 !important;
            background-color: #ffffff !important;
        }

        .form-group select option {
            color: #000000 !important;
            background-color: #ffffff !important;
        }
        
        /* Response Modal */
        .response-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .response-modal.active {
            display: flex;
        }
        
        .response-modal-content {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease;
        }
        
        .response-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .response-icon.success::before {
            content: '✓';
            color: #10b981;
        }
        
        .response-icon.error::before {
            content: '✕';
            color: #ef4444;
        }
        
        .response-modal-content h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }
        
        .response-modal-content p {
            font-size: 0.9rem;
            color: var(--slate);
            line-height: 1.6;
        }

        /* Chat Modal Backdrop - Simplified animations */
        .chat-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 50%, #fef3c7 100%);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 2040;
            pointer-events: none;
        }

        .chat-modal-backdrop.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* Interactive Chat Modal */
        .chat-modal {
            position: fixed;
            bottom: 0;
            right: 0;
            width: 100%;
            height: 0;
            max-width: 420px;
            max-height: 600px;
            background: white;
            border-radius: 16px 16px 0 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.15);
            z-index: 2050;
            transition: all 0.3s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .chat-modal.active {
            height: auto;
            max-height: 90vh;
            border-radius: 16px;
            bottom: auto;
            top: 50%;
            left: 50%;
            right: auto;
            transform: translate(-50%, -50%);
            margin: 0;
            width: calc(100% - 2rem);
            max-width: 500px;
            z-index: 2051;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* Desktop/Laptop (769px+) */
        @media (min-width: 769px) {
            .chat-modal.active {
                max-width: 520px;
                max-height: 85vh;
            }
            
            #supportModal .chat-messages {
                max-height: calc(85vh - 180px) !important;
                overflow-y: auto !important;
            }
        }

        /* Tablet responsive (481px - 768px) */
        @media (min-width: 481px) and (max-width: 768px) {
            .chat-modal.active {
                width: 85%;
                max-width: 500px;
                max-height: 90vh;
            }
            
            #supportModal .chat-messages {
                padding: 1.5rem 1.25rem !important;
                max-height: calc(90vh - 180px) !important;
                overflow-y: auto !important;
            }
        }
        
        /* Mobile responsive */
        @media (max-width: 480px) {
            .chat-modal.active {
                width: calc(100% - 1rem);
                max-height: 92vh;
            }
            
            #supportModal .chat-messages {
                padding: 1rem !important;
                max-height: calc(92vh - 160px) !important;
                overflow-y: auto !important;
            }
            
            #supportModal .form-group {
                margin-bottom: 0.75rem !important;
            }
            
            /* Reduce info banner padding on mobile */
            #supportModal .chat-messages > div:first-child {
                padding: 1rem !important;
                margin-bottom: 1rem !important;
            }
            
            #supportModal .chat-messages > div:first-child h4 {
                font-size: 0.85rem !important;
            }
            
            #supportModal .chat-messages > div:first-child p {
                font-size: 0.75rem !important;
            }
        }

        .chat-modal-content {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .chat-header {
            background: white;
            color: var(--dark);
            padding: 1.25rem;
            border-radius: 16px 16px 0 0;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .chat-title i {
            font-size: 1.5rem;
            color: var(--brand);
        }

        .chat-title h3 {
            font-size: 1rem;
            font-weight: 700;
            margin: 0;
            color: var(--dark);
        }

        .chat-title p {
            font-size: 0.75rem;
            margin: 0;
            opacity: 0.7;
            color: var(--slate);
        }

        .chat-close {
            background: #f5f7fa;
            border: 1px solid #e2e8f0;
            color: var(--slate);
            font-size: 1.25rem;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s;
        }

        .chat-close:hover {
            background: #e2e8f0;
            color: var(--dark);
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            background: #f9fafb;
        }

        .chat-message {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .chat-message.user-message {
            align-items: flex-end;
        }

        .chat-message.bot-message {
            align-items: flex-start;
        }

        .message-content {
            background: white;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            max-width: 85%;
            word-wrap: break-word;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .user-message .message-content {
            background: var(--brand);
            color: white;
            border-radius: 12px 4px 12px 12px;
        }

        .bot-message .message-content {
            background: #e5e7eb;
            color: var(--dark);
            border-radius: 4px 12px 12px 12px;
        }

        .message-content p {
            margin: 0;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .message-time {
            font-size: 0.7rem;
            color: var(--slate-400);
            padding: 0 1rem;
        }

        .chat-input-area {
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        .chat-form {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .chat-input {
            flex: 1;
            padding: 0.65rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.9rem;
            transition: border-color 0.2s;
        }

        .chat-input:focus {
            outline: none;
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(29, 69, 51, 0.1);
        }

        .chat-send-btn {
            background: var(--brand);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.65rem 1rem;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-send-btn:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
        }

        .chat-send-btn:active {
            transform: translateY(0);
        }

        .chat-hint {
            font-size: 0.7rem;
            color: var(--slate-500);
            margin: 0;
            text-align: center;
        }

        /* Loading State Styles */
        .chat-send-btn.loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .chat-send-btn.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Result Modal Styles */
        .result-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #f0fdf4 0%, #e0f2fe 50%, #fef3c7 100%);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 2040;
            pointer-events: none;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .result-modal-backdrop.active {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .result-modal-content {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 420px;
            width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease;
            position: relative;
            z-index: 2051;
        }

        .result-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeIn 0.5s ease;
        }

        .result-icon.success {
            color: #10b981;
        }

        .result-icon.error {
            color: #ef4444;
        }

        .result-modal-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.75rem;
        }

        .result-modal-content p {
            font-size: 0.95rem;
            color: var(--slate);
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .result-button {
            background: var(--brand);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .result-button:hover {
            background: var(--brand-dark);
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        .chat-loading {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--brand);
            border-radius: 50%;
            animation: blink 1.4s infinite;
        }

        .chat-loading:nth-child(2) {
            animation-delay: 0.2s;
        }

        .chat-loading:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes blink {
            0%, 60%, 100% { opacity: 0.3; }
            30% { opacity: 1; }
        }
        
        /* Mobile Responsive */
        @media (max-width: 768px) {
            .floating-chat-btn {
                width: 50px;
                height: 50px;
                bottom: 1.5rem;
                right: 1.5rem;
                font-size: 1.2rem;
            }
            
            .support-modal-content {
                max-width: 95%;
                padding: 1.5rem;
            }
        }
        /* Hero Section - Responsive Breakpoints */
        
        /* Mobile: 320px-500px */
        @media (max-width: 500px) {
            .hero {
                padding: 1.5rem 4%;
            }
            
            .hero h1 {
                font-size: 1.5rem;
                color: white;
                text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
                position: relative;
                z-index: 2;
            }
            
            .hero h1 span {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            .hero p {
                font-size: 0.95rem;
                color: rgba(255, 255, 255, 0.95);
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
                position: relative;
                z-index: 2;
            }
            
            .hero-badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.8rem;
                position: relative;
                z-index: 2;
                margin-top: 1.5rem;
            }
            
            .hero-subtitle-heading {
                font-size: 0.75rem;
            }
        }
        
        /* Tablet: 501px-768px */
        @media (min-width: 501px) and (max-width: 768px) {
            .hero {
                padding: 3rem 4%;
            }
            
            .hero h1 {
                font-size: 2.25rem;
            }
            
            .hero p {
                font-size: 1.05rem;
            }
            
            .hero-actions {
                flex-wrap: wrap;
                gap: 0.75rem;
            }
            
            .btn-hero-secondary {
                flex: 1 1 calc(50% - 0.375rem);
                min-width: 200px;
            }
        }
        
        /* Tablet: 501px-768px */
        @media (min-width: 501px) and (max-width: 768px) {
            .hero {
                padding: 2.5rem 3%;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
        }
        
        /* Desktop: 769px+ */
        @media (min-width: 769px) {
            .hero {
                padding: 4rem 4% 3rem;
            }
            
            .hero h1 {
                font-size: clamp(2.5rem, 5vw, 3.5rem);
            }
            
            .hero p {
                font-size: 1.1rem;
            }
        }
        
        @media (max-width: 768px) {
            .emergency-banner {
                font-size: 0.7rem;
                padding: 0.5rem 2%;
            }
            
            header {
                padding: 1rem 2%;
            }
            
            nav {
                display: none !important;
            }
            
            .nav-buttons {
                display: none !important;
            }
            
            .menu-toggle {
                display: flex;
            }
            
            .features {
                grid-template-columns: 1fr;
                padding: 0 2%;
                gap: 2.5rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .cta h2 {
                font-size: 1.8rem;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">
            <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo" fetchpriority="high" width="48" height="48">
            <a href="https://hsc.org.zw/" target="_blank" rel="noopener noreferrer" class="logo-text" style="text-decoration: none; color: inherit;">HEALTH SERVICE COMMISSION</a>
        </div>
        
        <nav>
            <a href="{{ route('resources') }}">Resources</a>
            <a href="{{ route('safety_protocols') }}">Safety Protocols</a>
            <a href="#support" onclick="openSupportModal(); return false;">Help Desk</a>
        </nav>
        
        <div class="nav-buttons">
            <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
        </div>
        
        <button class="menu-toggle" onclick="toggleMobileMenu()" aria-label="Open Navigation Menu">
            <div class="hamburger-icon">
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
                <div class="hamburger-line"></div>
            </div>
        </button>
    </header>

    <!-- Mobile Menu Backdrop -->
    <div class="mobile-menu-backdrop" onclick="toggleMobileMenu()"></div>
    
    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <div class="mobile-menu-header">
            <span style="font-weight: 700; color: var(--brand); font-size: 1.2rem;">Menu</span>
            <button class="mobile-menu-close" onclick="toggleMobileMenu()" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mobile-menu-nav">
            <a href="{{ route('welcome') }}">Home</a>
            <a href="{{ route('resources') }}">Resources</a>
            <a href="{{ route('safety_protocols') }}">Safety Protocols</a>
            <a href="#support" onclick="openSupportModal(); toggleMobileMenu(); return false;">Help Desk</a>
        </nav>
        <div class="mobile-menu-buttons">
            <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <p class="hero-subtitle-heading">INJURY ON DUTY / DEATH ON DUTY</p>
                
                <h1>Occupational <span>Health</span><br>Reimagined.</h1>
                
                <p>Empowering Zimbabwe's healthcare workforce with a modern, secure, and comprehensive occupational health, safety, and wellness management system.</p>
                
                <div class="hero-actions">
                    <a href="{{ route('incidents.create') }}" class="btn btn-hero-secondary">
                        <i class="fas fa-file-medical"></i>
                        Report Incident
                    </a>
                    <a href="{{ route('incidents.track') }}" class="btn btn-hero-secondary">
                        <i class="fas fa-search"></i>
                        Track & Document Upload
                    </a>
                    <a href="{{ route('first_aid.token_form') }}" class="btn btn-hero-secondary">
                        <i class="fas fa-notes-medical"></i>
                        First Aid Log
                    </a>
                </div>
            </div>
            
            <div class="hero-image">
                <img src="{{ asset('images/hero image.jpg') }}" alt="Healthcare workers" loading="eager">
            </div>
        </section>

    <!-- Key Benefits Section -->
    <section class="features">
        <div class="benefits-header">
            <h2 class="sr-only">Why Choose HSC-OHS</h2>
            <p>Comprehensive occupational health management designed for Zimbabwe's healthcare workforce</p>
        </div>
        
        <div class="benefit-card">
            <h6 class="benefit-card-number">01</h6>
            <div class="benefit-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Secure & Confidential</h3>
            <p>End-to-end encryption ensures your sensitive health data remains private and protected at all times.</p>
        </div>
        
        <div class="benefit-card">
            <h6 class="benefit-card-number">02</h6>
            <div class="benefit-icon">
                <i class="fas fa-clock"></i>
            </div>
            <h3>24/7 Accessibility</h3>
            <p>Report incidents, track cases, and access your health records anytime, anywhere from any device.</p>
        </div>
        
        <div class="benefit-card">
            <h6 class="benefit-card-number">03</h6>
            <div class="benefit-icon">
                <i class="fas fa-file-medical"></i>
            </div>
            <h3>Streamlined Reporting</h3>
            <p>Simplified incident reporting process that takes minutes, not hours. Focus on care, not paperwork.</p>
        </div>
        
        <div class="benefit-card">
            <h6 class="benefit-card-number">04</h6>
            <div class="benefit-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Real-Time Tracking</h3>
            <p>Monitor your case status in real-time with instant notifications and transparent progress updates.</p>
        </div>
    </section>

    <!-- Support Modal Backdrop -->
    <div class="chat-modal-backdrop" id="supportModalBackdrop"></div>

    <!-- Support Ticket Form Modal -->
    <div class="chat-modal" id="supportModal">
        <div class="chat-modal-content">
            <div class="chat-header">
                <div class="chat-title">
                    <i class="fas fa-headset"></i>
                    <div>
                        <h3>IT Help Desk</h3>
                        <p>Submit your support request</p>
                    </div>
                </div>
                <button class="chat-close" id="closeSupportBtn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chat-messages" style="background: #f8fafb; padding: 2rem 1.5rem; overflow-y: auto;">
                <!-- Welcome Message -->
                <div style="background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); padding: 1.25rem; border-radius: 12px; margin-bottom: 1.5rem; border-left: 4px solid var(--brand);">
                    <div style="display: flex; align-items: start; gap: 0.75rem;">
                        <i class="fas fa-info-circle" style="color: var(--brand); font-size: 1.25rem; margin-top: 2px;"></i>
                        <div>
                            <h4 style="font-size: 0.9rem; font-weight: 700; color: var(--brand); margin: 0 0 0.5rem 0;">Quick Help</h4>
                            <p style="font-size: 0.8rem; color: var(--slate); margin: 0; line-height: 1.5;">Our IT team typically responds within 24 Working hours. For urgent issues, please call our helpdesk at <strong style="color: var(--brand);">+263 784 158 452</strong>.</p>
                        </div>
                    </div>
                </div>
                
                <form id="supportForm" class="support-form">
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="support_name" style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class="fas fa-user" style="font-size: 0.75rem; color: var(--brand);"></i>
                                Full Name *
                            </label>
                            <input type="text" id="support_name" name="name" placeholder="John Doe" required>
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="support_email" style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class="fas fa-envelope" style="font-size: 0.75rem; color: var(--brand);"></i>
                                Email *
                            </label>
                            <input type="email" id="support_email" name="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1rem;">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="support_phone" style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class="fas fa-phone" style="font-size: 0.75rem; color: var(--brand);"></i>
                                Phone (Optional)
                            </label>
                            <input type="tel" id="support_phone" name="phone" placeholder="+263 712 345 678">
                        </div>
                        
                        <div class="form-group" style="margin-bottom: 0;">
                            <label for="support_category" style="display: flex; align-items: center; gap: 0.35rem;">
                                <i class="fas fa-tag" style="font-size: 0.75rem; color: var(--brand);"></i>
                                Category *
                            </label>
                            <select id="support_category" name="category" required>
                                <option value="">Select issue type</option>
                                <option value="technical">🔧 Technical Problem</option>
                                <option value="account">👤 Account Issue</option>
                                <option value="incident">📋 Report Incident</option>
                                <option value="general">💬 General Inquiry</option>
                                <option value="other">📌 Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="support_message" style="display: flex; align-items: center; gap: 0.35rem;">
                            <i class="fas fa-comment-dots" style="font-size: 0.75rem; color: var(--brand);"></i>
                            Describe Your Issue *
                        </label>
                        <textarea id="support_message" name="description" placeholder="Please provide as much detail as possible to help us resolve your issue quickly..." required minlength="10" style="min-height: 120px;"></textarea>
                        <small style="font-size: 0.7rem; color: var(--slate-400); margin-top: 0.25rem; display: block;">Minimum 10 characters required</small>
                    </div>
                </form>
            </div>
            
            <div class="chat-input-area" style="background: white; border-top: 2px solid #e5e7eb;">
                <button type="submit" form="supportForm" class="chat-send-btn" style="width: 100%; justify-content: center; font-size: 1rem; padding: 1rem; background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%); font-weight: 700;">
                    <i class="fas fa-paper-plane" style="margin-right: 0.5rem;"></i> Submit Support Request
                </button>
                <p class="chat-hint" style="text-align: center; margin-top: 0.75rem;">
                    <i class="fas fa-shield-alt" style="color: var(--brand); margin-right: 0.25rem;"></i>
                    Your information is secure and will only be shared with our IT support team
                </p>
            </div>
        </div>
    </div>

    <!-- Chat Modal Backdrop -->
    <div class="chat-modal-backdrop" id="chatModalBackdrop"></div>

    <!-- Interactive Chatbot Modal -->
    <div class="chat-modal" id="chatModal">
        <div class="chat-modal-content">
            <div class="chat-header">
                <div class="chat-title">
                    <i class="fas fa-robot"></i>
                    <div>
                        <h3>HSC-OHS Assistant</h3>
                        <p>Online</p>
                    </div>
                </div>
                <button class="chat-close" id="closeChatBtn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chat-messages" id="chatMessages">
                <div class="chat-message bot-message">
                    <div class="message-content">
                        <p>👋 Hello! I'm your HSC-OHS assistant. I'm here to help you with questions about incident reporting, account access, system features, and more. What can I help you with today?</p>
                    </div>
                    <span class="message-time">now</span>
                </div>
            </div>
            
            <div class="chat-input-area">
                <form id="chatForm" class="chat-form">
                    <input 
                        type="text" 
                        id="chatInput" 
                        class="chat-input" 
                        placeholder="Type your message..." 
                        autocomplete="off"
                        required
                    >
                    <button type="submit" class="chat-send-btn" title="Send message">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                <p class="chat-hint">💡 Try asking: "How do I report an incident?" or "I forgot my password"</p>
            </div>
        </div>
    </div>

    <!-- Result Modal Backdrop -->
    <div class="result-modal-backdrop" id="resultModalBackdrop"></div>

    <!-- Result Modal -->
    <div id="resultModal" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2051; display: none;">
        <div class="result-modal-content">
            <div class="result-icon" id="resultIcon"></div>
            <h2 id="resultTitle"></h2>
            <p id="resultMessage"></p>
            <button class="result-button" id="resultButton">Close</button>
        </div>
    </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-wrap">
            <div class="footer-grid">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="{{ asset('images/hsc-logo.png') }}" alt="HSC Logo" width="32" height="32">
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
                        <li><a href="#" onclick="openSupportModal(); return false;">Contact Support</a></li>
                        <li><a href="mailto:support@hsc.org.zw">support@hsc.org.zw</a></li>
                        <li><a href="tel:+263784158452">+263 784 158 452</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-secure-badge">
                <i class="fas fa-shield-alt"></i>
                SECURE & CONFIDENTIAL PORTAL
            </div>
            
            <div class="footer-copy">
                <p>© 2026 Health Service Commission. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const menu = document.querySelector('.mobile-menu');
            const backdrop = document.querySelector('.mobile-menu-backdrop');
            const toggle = document.querySelector('.menu-toggle');
            
            menu.classList.toggle('active');
            backdrop.classList.toggle('active');
            toggle.classList.toggle('open');
            
            document.body.style.overflow = menu.classList.contains('active') ? 'hidden' : '';
        }

        // Support Modal Functions
        function openSupportModal() {
            const supportModal = document.getElementById('supportModal');
            const supportBackdrop = document.getElementById('supportModalBackdrop');
            supportModal.classList.add('active');
            supportBackdrop.classList.add('active');
        }

        function closeSupportModal() {
            const supportModal = document.getElementById('supportModal');
            const supportBackdrop = document.getElementById('supportModalBackdrop');
            supportModal.classList.remove('active');
            supportBackdrop.classList.remove('active');
        }

        // Ensure modal is closed on page load unless explicitly shown
        document.addEventListener('DOMContentLoaded', () => {
            // Check if user just logged in (set by LoginController)
            const justLoggedIn = {{ session('just_logged_in') ? 'true' : 'false' }};
            
            if (justLoggedIn) {
                // Only show modal on fresh login
                openSupportModal();
                
                // Clear the session flag via AJAX so it doesn't show again
                fetch('{{ route("welcome") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ clear_login_flag: true })
                }).catch(err => console.error('Error clearing login flag:', err));
            } else {
                // Otherwise keep modal closed
                closeSupportModal();
            }
        });

        // Support Modal Event Listeners
        document.getElementById('closeSupportBtn')?.addEventListener('click', closeSupportModal);
        document.getElementById('supportModalBackdrop')?.addEventListener('click', closeSupportModal);
        
        // Handle support form submission
        const setupFormSubmission = () => {
            const form = document.getElementById('supportForm');
            if (!form) return;
            
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const submitBtn = document.querySelector('button[form="supportForm"]');
                const formData = new FormData(form);
                const data = {
                    name: formData.get('name'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    category: formData.get('category'),
                    description: formData.get('description'),
                };

                // Show loading state
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;

                try {
                    const response = await fetch('{{ route("support.public_request") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(data),
                    });

                    // Hide loading state
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;

                    if (response.ok) {
                        const result = await response.json();
                        showResultModal('success', 'Request Submitted!', 'Your support request has been submitted successfully.\n\nReference: ' + (result.ticket_number || 'Pending') + '\n\nOur IT team will respond within 24-48 hours.');
                        form.reset();
                        
                        // Close support modal after 1.5 seconds
                        setTimeout(() => {
                            closeSupportModal();
                        }, 1500);
                    } else {
                        const result = await response.json();
                        showResultModal('error', 'Submission Failed', result.message || 'An error occurred while submitting your request. Please try again.');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;
                    showResultModal('error', 'Error', 'An error occurred while submitting your request. Please check your connection and try again.');
                }
            });
        };

        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupFormSubmission);
        } else {
            setupFormSubmission();
        }

        // Show result modal
        function showResultModal(type, title, message) {
            const backdrop = document.getElementById('resultModalBackdrop');
            const modal = document.getElementById('resultModal');
            const icon = document.getElementById('resultIcon');
            const titleEl = document.getElementById('resultTitle');
            const msgEl = document.getElementById('resultMessage');
            const btn = document.getElementById('resultButton');

            icon.className = 'result-icon ' + type;
            icon.innerHTML = type === 'success' ? '✓' : '✕';
            titleEl.textContent = title;
            msgEl.textContent = message;
            
            modal.style.display = 'block';
            backdrop.classList.add('active');

            btn.onclick = () => {
                modal.style.display = 'none';
                backdrop.classList.remove('active');
            };

            // Close on backdrop click
            backdrop.onclick = () => {
                modal.style.display = 'none';
                backdrop.classList.remove('active');
            };

            // Close on Escape key
            const escapeHandler = (e) => {
                if (e.key === 'Escape') {
                    modal.style.display = 'none';
                    backdrop.classList.remove('active');
                    document.removeEventListener('keydown', escapeHandler);
                }
            };
            document.addEventListener('keydown', escapeHandler);
        }

        // Escape key closes modals
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeSupportModal();
            }
        });
    </script>
    
    <!-- Botpress Chatbot Widget -->
    <script src="https://cdn.botpress.cloud/webchat/v5.0/inject.js"></script>
    <script src="https://files.bpcontent.cloud/2026/10/21/16/20261021161004-5GQMAHNX.js" defer></script>
    
    <!-- Customize Botpress Widget Colors -->
    <style>
        /* Customize Botpress chat button to match brand colors */
        #bp-web-widget-container button[aria-label*="button" i],
        #bp-web-widget-container .bpHeader,
        #bp-web-widget-container .bpButton {
            background-color: #1D4533 !important;
        }
        
        #bp-web-widget-container button[aria-label*="button" i]:hover {
            background-color: #0f2818 !important;
        }
        
        /* Custom styling for the widget */
        #bp-web-widget-container {
            --primary-color: #1D4533;
            --primary-hover: #0f2818;
        }
        
        /* Style the floating chat button */
        div[id^="bp-"] > button {
            background-color: #1D4533 !important;
            box-shadow: 0 4px 12px rgba(29, 69, 51, 0.3) !important;
        }
        
        div[id^="bp-"] > button:hover {
            background-color: #0f2818 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(29, 69, 51, 0.4) !important;
        }
        
        /* Hide "⚡ by Botpress" branding */
        #bp-web-widget-container a[href*="botpress"],
        #bp-web-widget-container [class*="powered"],
        #bp-web-widget-container [class*="branding"],
        div[id^="bp-"] a[href*="botpress"],
        div[id^="bp-"] [class*="powered"],
        div[id^="bp-"] [class*="branding"] {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            height: 0 !important;
            overflow: hidden !important;
        }
        
        /* Also hide any footer with Botpress link */
        #bp-web-widget-container footer,
        div[id^="bp-"] footer {
            display: none !important;
        }
    </style>

    @if(session('info'))
    <div id="infoToast" style="position: fixed; top: 100px; left: 50%; transform: translateX(-50%); z-index: 9999; background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%); color: #047857; padding: 1.25rem 2rem; border-radius: 12px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15); border-left: 4px solid #10b981; max-width: 90%; display: none; animation: slideDown 0.4s ease;">
        <div style="display: flex; align-items: start; gap: 1rem;">
            <i class="fas fa-info-circle" style="font-size: 1.5rem; color: #10b981; margin-top: 2px;"></i>
            <div style="flex: 1;">
                <h4 style="margin: 0 0 0.5rem 0; font-size: 1rem; font-weight: 700; color: #047857;">Health Service Commission</h4>
                <p style="margin: 0; font-size: 0.9rem; line-height: 1.5;">{{ session("info") }}</p>
            </div>
            <button onclick="document.getElementById('infoToast').style.display='none'" style="background: none; border: none; color: #047857; font-size: 1.25rem; cursor: pointer; padding: 0; margin-left: 0.5rem;">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <style>
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('infoToast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s ease';
                setTimeout(() => toast.style.display = 'none', 300);
            }, 5000);
        });
    </script>
    @endif
</body>
</html>
