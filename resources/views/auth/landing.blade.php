<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CITCI GradeTrack — Grading Management & Academic Forecasting</title>
    <meta name="description" content="CITCI GradeTrack is a modern Grading Management System with Academic Performance Forecasting for the CITCI College Department.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('g3.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy-900: #0f1d32;
            --navy-800: #152238;
            --primary: #1e3a5f;
            --primary-dark: #15294a;
            --primary-light: #3b82f6;
            --accent: #06b6d4;
            --text: #ffffff;
            --text-secondary: rgba(255,255,255,0.85);
            --text-muted: rgba(255,255,255,0.65);
            --text-dim: rgba(255,255,255,0.45);
            --bg-card: rgba(255,255,255,0.08);
            --bg-card-hover: rgba(255,255,255,0.12);
            --border: rgba(255,255,255,0.12);
            --border-strong: rgba(255,255,255,0.22);
            --success: #16a34a;
            --warning: #d97706;
            --danger: #dc2626;
            --radius: 16px;
            --radius-sm: 10px;
        }

        html, body { height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .hero-bg {
            position: fixed;
            inset: 0;
            background: url('{{ asset('g2.webp') }}') center/cover no-repeat;
            z-index: 0;
        }
        .hero-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(180deg, rgba(15,29,50,0.55) 0%, rgba(15,29,50,0.72) 50%, rgba(15,29,50,0.92) 100%);
            z-index: 1;
        }

        .landing-wrapper {
            position: relative;
            z-index: 2;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .landing-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 32px;
        }
        .landing-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .landing-brand img {
            height: 28px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        .landing-brand .brand-text {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.01em;
        }
        .nav-cta {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.35);
            color: #ffffff;
            transition: all 0.2s;
            background: transparent;
        }
        .nav-cta:hover { background: rgba(255,255,255,0.12); border-color: #ffffff; }

        .landing-hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px 60px;
            text-align: center;
        }
        .landing-hero-inner {
            max-width: 720px;
        }
        .landing-hero img {
            height: 48px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
            margin-bottom: 20px;
        }
        .landing-hero h1 {
            font-size: clamp(28px, 4.2vw, 44px);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 14px;
        }
        .landing-hero p {
            font-size: clamp(14px, 1.6vw, 17px);
            color: var(--text-muted);
            max-width: 560px;
            margin: 0 auto 26px;
            line-height: 1.6;
        }
        .hero-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-primary-lg {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-family: inherit;
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 10px 30px rgba(0,0,0,0.25);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-primary-lg:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 36px rgba(0,0,0,0.35);
        }
        .btn-outline-lg {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-size: 14.5px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.4);
            cursor: pointer;
            font-family: inherit;
            background: transparent;
            color: #ffffff;
            transition: all 0.2s;
        }
        .btn-outline-lg:hover { background: rgba(255,255,255,0.12); border-color:#ffffff; }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            padding: 0 32px 60px;
            max-width: 1080px;
            margin: 0 auto;
            width: 100%;
        }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 20px;
            backdrop-filter: blur(12px);
            transition: all 0.2s;
            text-align: left;
        }
        .feature-card:hover { background: var(--bg-card-hover); border-color: var(--border-strong); transform: translateY(-2px); }
        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            margin-bottom: 14px;
            background: rgba(59,130,246,0.25);
            color: var(--primary-light);
        }
        .feature-card h3 {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }
        .feature-card p {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.55;
        }

        .landing-footer {
            text-align: center;
            padding: 20px 24px 28px;
            color: var(--text-dim);
            font-size: 12px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .features { grid-template-columns: 1fr; padding: 0 20px 40px; }
            .landing-nav { padding: 16px 20px; }
            .landing-hero { padding: 30px 20px 50px; }
        }
        @media (max-width: 1024px) and (min-width: 769px) {
            .features { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>

    <div class="landing-wrapper">
        <nav class="landing-nav">
            <a href="{{ url('/') }}" class="landing-brand">
                <img src="{{ asset('g3.webp') }}" alt="GradeTrack" onerror="this.style.display='none'">
                <span class="brand-text">GradeTrack</span>
            </a>
            <a href="{{ route('login') }}" class="nav-cta">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </a>
        </nav>

        <section class="landing-hero">
            <div class="landing-hero-inner">
                <img src="{{ asset('g3.webp') }}" alt="GradeTrack" onerror="this.style.display='none'">
                <h1>Grading Management with Academic Performance Forecasting</h1>
                <p>Streamline grade encoding, monitor student performance trends, and identify at-risk learners early — built for CITCI College Department.</p>
                <div class="hero-actions">
                    <a href="{{ route('login') }}" class="btn-primary-lg">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                    <a href="{{ route('login') }}" class="btn-outline-lg">
                        <i class="fas fa-play-circle"></i> Get Started
                    </a>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-table"></i></div>
                <h3>Grade Management</h3>
                <p>Spreadsheet-like gradebook with bulk entry, inline editing, and automated quarter summary computation aligned to DepEd K–12 standards.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-brain"></i></div>
                <h3>Performance Forecasting</h3>
                <p>AI-assisted at-risk detection and final-grade predictions, with confidence indicators and recommended interventions.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Analytics & Reports</h3>
                <p>Visual trend charts, class comparisons, and exportable grade/forecast reports for administrators, instructors, and students.</p>
            </div>
        </section>

        <footer class="landing-footer">
            Developed for CITCI College Dept. · Cabadbaran, Agusan del Norte
        </footer>
    </div>
</body>
</html>
