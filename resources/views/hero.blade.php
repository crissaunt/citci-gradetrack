<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CITCI GradeTrack — Grading Management & Academic Forecasting</title>
    <meta name="description" content="CITCI GradeTrack is a modern Grading Management System with Academic Performance Forecasting for the CITCI College Department.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('g3.webp') }}">
    
    <!-- Google Fonts: Inter + JetBrains Mono + Calistoga -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Calistoga&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --bg-color:          #FAFAFA;
            --fg-color:          #0F172A;
            --muted-color:       #F1F5F9;
            --accent-color:      #0052FF;
            --accent-secondary:  #4D7CFF;
            --border-color:      #E2E8F0;
            --text-muted:        #64748B;
            --border-width:      1px;
            --border-width-thin: 1px;
            --font-family:       'Inter', sans-serif;
            --gradient-accent:   linear-gradient(135deg, #0052FF, #4D7CFF);
            --shadow-accent:     0 4px 14px rgba(0,82,255,0.25);
            --shadow-accent-lg:  0 8px 24px rgba(0,82,255,0.35);
        }

        /* Basic Resets */
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            border-radius: 0 !important; /* Strict Swiss international layout has NO rounded corners */
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--bg-color);
            color: var(--fg-color);
            font-family: var(--font-family);
            -webkit-font-smoothing: antialiased;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        /* SVG Noise Texture Overlay */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            filter: url(#noiseFilter);
            pointer-events: none;
            z-index: 9999;
            opacity: 0.15;
        }

        /* Standardized Grid Patterns */
        .swiss-grid-pattern {
            background-image: 
                linear-gradient(to right, rgba(0,0,0,0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(0,0,0,0.03) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .swiss-dots {
            background-image: radial-gradient(rgba(0,0,0,0.05) 1px, transparent 1px);
            background-size: 16px 16px;
        }

        .swiss-diagonal {
            background: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,0.02) 10px, rgba(0,0,0,0.02) 11px);
        }

        /* Asymmetric Layout Container */
        .grid-container {
            display: grid;
            grid-template-columns: 1fr;
            width: 100%;
        }

        @media(min-width: 1024px) {
            .grid-container-2col {
                display: grid;
                grid-template-columns: 7fr 5fr;
            }
        }

        /* Header / Navigation */
        header {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            border-bottom: 1px solid var(--border-color);
            background-color: var(--bg-color);
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
        }

        .brand-section {
            display: flex;
            align-items: center;
            padding: 20px 24px;
            border-right: 1px solid var(--border-color);
            text-decoration: none;
            color: var(--fg-color);
        }

        .brand-logo {
            height: 34px;
            width: auto;
            margin-right: 14px;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .nav-menu {
            display: none;
            align-items: center;
        }

        @media(min-width: 768px) {
            .nav-menu {
                display: flex;
            }
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0 24px;
            height: 100%;
            border-right: 1px solid var(--border-color);
            text-decoration: none;
            color: var(--fg-color);
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.01em;
            transition: color 0.15s ease, background 0.15s ease;
        }

        .nav-item:hover {
            color: var(--accent-color);
            background-color: rgba(0,82,255,0.05);
        }

        .nav-cta {
            display: flex;
            align-items: center;
            padding: 0 28px;
            text-decoration: none;
            color: #ffffff;
            background: var(--gradient-accent);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: -0.01em;
            border-radius: 0;
            transition: filter 0.2s ease, box-shadow 0.2s ease;
            box-shadow: var(--shadow-accent);
        }
        .nav-cta:hover {
            filter: brightness(1.1);
            box-shadow: var(--shadow-accent-lg);
        }

        /* Mobile Menu Button */
        .mobile-toggle {
            display: flex;
            align-items: center;
            padding: 0 24px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 24px;
        }

        @media(min-width: 768px) {
            .mobile-toggle {
                display: none;
            }
        }

        /* Main Hero Section */
        .hero-section {
            border-bottom: var(--border-width) solid var(--border-color);
        }

        .hero-info-pane {
            padding: 48px 24px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        @media(min-width: 768px) {
            .hero-info-pane {
                padding: 96px 48px;
            }
        }

        .section-prefix {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--accent-color);
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            background: rgba(0,82,255,0.07);
            border: 1px solid rgba(0,82,255,0.2);
            border-radius: 20px;
        }

        .hero-heading {
            font-family: 'Calistoga', Georgia, serif;
            font-size: clamp(3rem, 6vw, 5.25rem);
            line-height: 1.05;
            font-weight: 400; /* Calistoga's natural weight is expressive */
            letter-spacing: -0.02em;
            margin-bottom: 28px;
            text-align: left;
            color: var(--fg-color);
        }

        .hero-subheading {
            font-size: 18px;
            line-height: 1.7;
            color: var(--text-muted);
            max-width: 580px;
            margin-bottom: 44px;
            font-weight: 400;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-swiss-primary {
            display: inline-flex;
            align-items: center;
            background: var(--gradient-accent);
            color: #ffffff;
            border: none;
            padding: 16px 32px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: var(--shadow-accent);
            transition: all 0.2s ease;
        }
        .btn-swiss-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-accent-lg);
            filter: brightness(1.08);
        }
        .btn-swiss-primary:active { transform: scale(0.98); }

        .btn-swiss-secondary {
            display: inline-flex;
            align-items: center;
            background-color: transparent;
            color: var(--fg-color);
            border: 1px solid var(--border-color);
            padding: 16px 32px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-swiss-secondary:hover {
            background: var(--muted-color);
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        /* Hero Visual Showcase */
        .hero-visual-pane {
            border-top: var(--border-width) solid var(--border-color);
            min-height: 400px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 48px;
        }

        @media(min-width: 1024px) {
            .hero-visual-pane {
                border-top: none;
                border-left: var(--border-width) solid var(--border-color);
            }
        }

        /* Abstract Bauhaus Geometrics */
        .bauhaus-composition {
            position: relative;
            width: 100%;
            max-width: 420px;
            height: 420px;
            border: var(--border-width) solid var(--border-color);
            background-color: var(--muted-color);
        }

        .composition-element {
            position: absolute;
            border: 1px solid var(--border-color);
        }

        .comp-bg-image {
            top: 24px;
            left: 24px;
            width: calc(100% - 48px);
            height: calc(100% - 48px);
            background: url('{{ asset('g2.webp') }}') center/cover no-repeat;
            filter: grayscale(100%) contrast(120%);
        }

        .comp-accent-circle {
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50% !important;
            border: 1px solid var(--border-color);
            background: var(--gradient-accent);
            box-shadow: var(--shadow-accent);
        }

        .comp-logo-square {
            bottom: 24px;
            right: 24px;
            width: 100px;
            height: 100px;
            background-color: var(--bg-color);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }

        .comp-logo-square img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        .comp-stripes-block {
            bottom: -20px;
            left: -20px;
            width: 160px;
            height: 80px;
            background-color: var(--bg-color);
        }

        /* Key Features Grid */
        .features-section {
            border-bottom: 1px solid var(--border-color);
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
        }

        @media(min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(min-width: 1200px) {
            .features-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .feature-card {
            padding: 48px 32px;
            border-bottom: 1px solid var(--border-color);
            border-right: none;
            background-color: var(--bg-color);
            position: relative;
            cursor: pointer;
            transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            min-height: 320px;
            justify-content: space-between;
        }

        @media(min-width: 768px) {
            .feature-card:nth-child(odd) {
                border-right: 1px solid var(--border-color);
            }
        }

        @media(min-width: 1200px) {
            .feature-card {
                border-bottom: none;
                border-right: 1px solid var(--border-color);
            }
            .feature-card:last-child {
                border-right: none;
            }
        }

        .feature-card:hover {
            background-color: var(--accent-color);
            color: #ffffff;
            box-shadow: var(--shadow-accent);
        }

        .feature-card:hover .feature-num {
            color: var(--bg-color);
        }

        .feature-card:hover .feature-icon-spin {
            transform: rotate(90deg);
            color: var(--bg-color);
        }

        .feature-num {
            font-size: 14px;
            font-weight: 900;
            color: var(--accent-color);
            letter-spacing: 1px;
            transition: color 0.15s ease-in-out;
        }

        .feature-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .feature-icon-spin {
            font-size: 20px;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), color 0.15s ease-in-out;
            color: var(--fg-color);
        }

        .feature-card-content h3 {
            font-size: 24px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -0.5px;
            margin-bottom: 16px;
            line-height: 1.1;
        }

        .feature-card-content p {
            font-size: 14px;
            line-height: 1.5;
            opacity: 0.85;
        }

        /* How It Works Section */
        .process-section {
            border-bottom: var(--border-width) solid var(--border-color);
        }

        .process-header-pane {
            padding: 48px 24px;
            border-bottom: var(--border-width) solid var(--border-color);
        }

        @media(min-width: 1024px) {
            .process-header-pane {
                padding: 96px 48px;
                border-bottom: none;
                border-right: var(--border-width) solid var(--border-color);
            }
        }

        .process-title {
            font-family: 'Calistoga', Georgia, serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 400;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .process-flow-pane {
            display: flex;
            flex-direction: column;
        }

        .process-step {
            padding: 48px 24px;
            border-bottom: var(--border-width-thin) solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        @media(min-width: 768px) {
            .process-step {
                padding: 48px;
                flex-direction: row;
                align-items: flex-start;
            }
        }

        .process-step:last-child {
            border-bottom: none;
        }

        .step-number {
            font-family: 'Calistoga', Georgia, serif;
            font-size: 52px;
            font-weight: 400;
            line-height: 1;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            min-width: 80px;
        }

        .step-details h4 {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin-bottom: 10px;
        }

        .step-details p {
            font-size: 14px;
            line-height: 1.65;
            color: var(--text-muted);
            max-width: 540px;
        }

        /* Metric/Volume Section */
        .metric-section {
            border-bottom: var(--border-width) solid var(--border-color);
            background-color: var(--muted-color);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: 1fr;
        }

        @media(min-width: 768px) {
            .metric-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .metric-item {
            padding: 48px 24px;
            border-bottom: var(--border-width-thin) solid var(--border-color);
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        @media(min-width: 768px) {
            .metric-item {
                padding: 64px 48px;
                border-bottom: none;
                border-right: var(--border-width-thin) solid var(--border-color);
            }
            .metric-item:last-child {
                border-right: none;
            }
        }

        .metric-value {
            font-family: 'Calistoga', Georgia, serif;
            font-size: clamp(3rem, 6vw, 5rem);
            font-weight: 400;
            line-height: 1;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .metric-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* Footer */
        footer {
            background-color: var(--fg-color);
            color: #ffffff;
            padding: 64px 24px;
            border-top: 1px solid var(--border-color);
        }

        @media(min-width: 768px) {
            footer {
                padding: 96px 48px;
            }
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 48px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        @media(min-width: 1024px) {
            .footer-grid {
                grid-template-columns: 2fr 1fr 1fr;
            }
        }

        .footer-brand-column h3 {
            font-family: 'Calistoga', Georgia, serif;
            font-size: 26px;
            font-weight: 400;
            letter-spacing: -0.02em;
            margin-bottom: 14px;
        }

        .footer-brand-column p {
            font-size: 14px;
            line-height: 1.6;
            opacity: 0.7;
            max-width: 400px;
        }

        .footer-links-column h4 {
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 24px;
            color: var(--accent-color);
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-link {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .footer-link:hover {
            color: var(--accent-secondary);
        }

        .footer-bottom {
            border-top: var(--border-width-thin) solid rgba(255,255,255,0.15);
            margin-top: 64px;
            padding-top: 32px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }

        @media(min-width: 768px) {
            .footer-bottom {
                flex-direction: row;
                align-items: center;
            }
        }

        .footer-copy {
            font-size: 12px;
            opacity: 0.5;
        }

        /* Mobile Nav Drawer Overlay */
        .mobile-nav-drawer {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 320px;
            height: 100vh;
            background-color: var(--bg-color);
            border-left: var(--border-width) solid var(--border-color);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 48px 24px;
            transition: right 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .mobile-nav-drawer.open {
            right: 0;
        }

        .mobile-drawer-close {
            align-self: flex-end;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            margin-bottom: 48px;
        }

        .mobile-menu-links {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .mobile-nav-item {
            text-decoration: none;
            color: var(--fg-color);
            font-size: 18px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .mobile-nav-item:hover {
            color: var(--accent-color);
        }

        .drawer-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
        }

        .drawer-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- SVG Noise Filter for Screen Print Warmth -->
    <svg style="display:none;">
      <filter id="noiseFilter">
        <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="3" stitchTiles="stitch"/>
        <feColorMatrix type="matrix" values="0 0 0 0 0   0 0 0 0 0   0 0 0 0 0  0 0 0 0.015 0"/>
      </filter>
    </svg>

    <!-- Drawer Overlay -->
    <div class="drawer-overlay" id="drawerOverlay"></div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-nav-drawer" id="mobileDrawer">
        <button class="mobile-drawer-close" id="closeDrawer"><i class="fa-solid fa-xmark"></i></button>
        <div class="mobile-menu-links">
            <a href="#features" class="mobile-nav-item" onclick="toggleDrawer()">Features</a>
            <a href="#method" class="mobile-nav-item" onclick="toggleDrawer()">Method</a>
            <a href="{{ route('login') }}" class="mobile-nav-item" onclick="toggleDrawer()">Sign In</a>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div style="flex: 1; display: flex; flex-direction: column;">
        <!-- Header -->
        <header>
            <a href="{{ url('/') }}" class="brand-section">
                <img src="{{ asset('g3.webp') }}" class="brand-logo" alt="GradeTrack Logo">
                <span class="brand-name">GradeTrack</span>
            </a>
            
            <div class="nav-menu">
                <a href="#features" class="nav-item">Features</a>
                <a href="#method" class="nav-item">Method</a>
                <a href="{{ route('login') }}" class="nav-cta">Sign In <i class="fa-solid fa-arrow-right" style="margin-left: 8px;"></i></a>
            </div>

            <button class="mobile-toggle" id="openDrawer"><i class="fa-solid fa-bars"></i></button>
        </header>

        <!-- Section 01: Hero / System -->
        <section class="hero-section grid-container grid-container-2col">
            <!-- Left Info Pane -->
            <div class="hero-info-pane swiss-diagonal">
                <div class="section-prefix">01 / SYSTEM</div>
                <h1 class="hero-heading">Smarter Grading.<br>Clearer Futures.</h1>
                <p class="hero-subheading">
                    CITCI GradeTrack delivers unified gradebook administration and AI-driven predictive forecasting. Anticipate academic outcomes and optimize educational interventions instantly.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn-swiss-primary">Get Started</a>
                    <a href="#features" class="btn-swiss-secondary">Learn More</a>
                </div>
            </div>

            <!-- Right Visual Composition Pane -->
            <div class="hero-visual-pane swiss-grid-pattern">
                <div class="bauhaus-composition">
                    <!-- Dynamic layout showing frames -->
                    <div class="composition-element comp-bg-image"></div>
                    <div class="composition-element comp-accent-circle"></div>
                    <div class="composition-element comp-stripes-block swiss-diagonal" style="border: var(--border-width) solid var(--border-color);"></div>
                    <div class="composition-element comp-logo-square" style="border: var(--border-width) solid var(--border-color);">
                        <img src="{{ asset('g3.webp') }}" alt="GradeTrack Crest">
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 02: Method / Key Features -->
        <section id="features" class="features-section">
            <div class="features-grid">
                <!-- Card 01 -->
                <div class="feature-card">
                    <div class="feature-header">
                        <span class="feature-num">01 // TRACK</span>
                        <i class="fa-solid fa-plus feature-icon-spin"></i>
                    </div>
                    <div class="feature-card-content">
                        <h3>Gradebook</h3>
                        <p>Centralized spreadsheet entries for administrators and educators. Complete DepEd K-12 compatibility.</p>
                    </div>
                </div>

                <!-- Card 02 -->
                <div class="feature-card">
                    <div class="feature-header">
                        <span class="feature-num">02 // PREDICT</span>
                        <i class="fa-solid fa-plus feature-icon-spin"></i>
                    </div>
                    <div class="feature-card-content">
                        <h3>Forecasting</h3>
                        <p>Advanced predictive metrics modeling probability outputs. Detect passing capabilities in advance.</p>
                    </div>
                </div>

                <!-- Card 03 -->
                <div class="feature-card">
                    <div class="feature-header">
                        <span class="feature-num">03 // DETECT</span>
                        <i class="fa-solid fa-plus feature-icon-spin"></i>
                    </div>
                    <div class="feature-card-content">
                        <h3>At-Risk Alerts</h3>
                        <p>Early automated alerts identifying struggling students. Trigger targeted study path recommendations.</p>
                    </div>
                </div>

                <!-- Card 04 -->
                <div class="feature-card">
                    <div class="feature-header">
                        <span class="feature-num">04 // CONNECT</span>
                        <i class="fa-solid fa-plus feature-icon-spin"></i>
                    </div>
                    <div class="feature-card-content">
                        <h3>Roles</h3>
                        <p>Distinct structural views customized for students, instructors, and university administrators.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 03: Engine / How it Works -->
        <section id="method" class="process-section grid-container grid-container-2col">
            <div class="process-header-pane swiss-dots">
                <div class="section-prefix">02 / METHOD</div>
                <h2 class="process-title">The GradeTrack Process Engine</h2>
            </div>
            
            <div class="process-flow-pane">
                <!-- Step 1 -->
                <div class="process-step">
                    <div class="step-number">01.</div>
                    <div class="step-details">
                        <h4>Encode Core Grades</h4>
                        <p>Instructors log assessments and class requirements into the secure unified Gradebook database in real-time.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="process-step">
                    <div class="step-number">02.</div>
                    <div class="step-details">
                        <h4>Analyze & Predict</h4>
                        <p>Predictive analytics engines process current trends to forecast future quarter metrics and grade equivalents.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="process-step">
                    <div class="step-number">03.</div>
                    <div class="step-details">
                        <h4>Intervention Actions</h4>
                        <p>The system triggers alert items and lists optimal performance paths for students dropping below passing thresholds.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 04: Volume / Stats -->
        <section class="metric-section">
            <div class="metric-grid">
                <div class="metric-item">
                    <div class="metric-value">100%</div>
                    <div class="metric-label">Digital Accuracy</div>
                </div>
                <div class="metric-item">
                    <div class="metric-value">AI</div>
                    <div class="metric-label">Performance Forecasting</div>
                </div>
                <div class="metric-item">
                    <div class="metric-value">0ms</div>
                    <div class="metric-label">Latency Alerts</div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="footer-grid">
                <div class="footer-brand-column">
                    <h3>GradeTrack</h3>
                    <p>Designed for the CITCI College Department. Enabling precise educational tracking and student forecasting capabilities.</p>
                </div>
                <div class="footer-links-column">
                    <h4>Navigation</h4>
                    <ul class="footer-links">
                        <li><a href="#features" class="footer-link">Features</a></li>
                        <li><a href="#method" class="footer-link">Method</a></li>
                        <li><a href="{{ route('login') }}" class="footer-link">Sign In</a></li>
                    </ul>
                </div>
                <div class="footer-links-column">
                    <h4>Location</h4>
                    <ul class="footer-links" style="opacity: 0.7; font-size: 13px; line-height: 1.6;">
                        <li>Cabadbaran City</li>
                        <li>Agusan del Norte</li>
                        <li>Philippines</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span class="footer-copy">&copy; {{ date('Y') }} CITCI GradeTrack. All rights reserved.</span>
            </div>
        </footer>
    </div>

    <!-- Vanilla Javascript for Drawer navigation -->
    <script>
        const mobileDrawer = document.getElementById('mobileDrawer');
        const drawerOverlay = document.getElementById('drawerOverlay');
        const openDrawerBtn = document.getElementById('openDrawer');
        const closeDrawerBtn = document.getElementById('closeDrawer');

        function toggleDrawer() {
            mobileDrawer.classList.toggle('open');
            drawerOverlay.classList.toggle('active');
        }

        openDrawerBtn.addEventListener('click', toggleDrawer);
        closeDrawerBtn.addEventListener('click', toggleDrawer);
        drawerOverlay.addEventListener('click', toggleDrawer);
    </script>
</body>
</html>
