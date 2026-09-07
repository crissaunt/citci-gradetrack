<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CITCI GradeTrack') — CITCI GradeTrack</title>
    <meta name="description" content="Grading Management System with Academic Performance Forecasting for CITCI College Department">
    <link rel="icon" type="image/webp" href="{{ asset('g3.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Calistoga&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            /* ── Minimalist Modern Palette ─────────────────────── */
            --bg:                 #FAFAFA;
            --bg-card:            #FFFFFF;
            --bg-card-alt:        #F1F5F9;
            --foreground:         #0F172A;
            --muted:              #F1F5F9;
            --muted-foreground:   #64748B;
            --accent:             #0052FF;
            --accent-secondary:   #4D7CFF;
            --accent-foreground:  #FFFFFF;
            --border:             #E2E8F0;
            --border-strong:      #CBD5E1;
            --text:               #0F172A;
            --text-secondary:     #334155;
            --text-muted:         #64748B;
            --text-dim:           #94A3B8;

            /* ── Semantic Colors ───────────────────────────────── */
            --success:            #16a34a;
            --success-bg:         #f0fdf4;
            --warning:            #d97706;
            --warning-bg:         #fffbeb;
            --danger:             #dc2626;
            --danger-bg:          #fef2f2;
            --primary:            #0052FF;
            --primary-dark:       #003FCC;
            --primary-light:      #4D7CFF;

            /* ── Layout ────────────────────────────────────────── */
            --sidebar-w:          260px;
            --header-h:           64px;
            --radius:             12px;
            --radius-sm:          8px;

            /* ── Shadow System ─────────────────────────────────── */
            --shadow-sm:          0 1px 3px rgba(0,0,0,0.06);
            --shadow:             0 4px 6px rgba(0,0,0,0.07);
            --shadow-lg:          0 10px 15px rgba(0,0,0,0.08);
            --shadow-xl:          0 20px 25px rgba(0,0,0,0.10);
            --shadow-accent:      0 4px 14px rgba(0,82,255,0.25);
            --shadow-accent-lg:   0 8px 24px rgba(0,82,255,0.35);

            /* ── Gradients ─────────────────────────────────────── */
            --gradient-accent: linear-gradient(135deg, #0052FF, #4D7CFF);
        }

        html { font-size: 15px; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Sidebar ───────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--foreground); /* Deep slate #0F172A */
            border-right: 1px solid rgba(255,255,255,0.06);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .sidebar-logo {
            padding: 22px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar-logo-img {
            height: 32px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }
        .sidebar-logo-text { line-height: 1.2; }
        .sidebar-logo-text .brand {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
            display: block;
        }
        .sidebar-logo-text .product {
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            display: block;
            letter-spacing: -0.02em;
        }

        .sidebar-nav { flex: 1; padding: 16px 0; overflow-y: auto; }

        .nav-section-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.28);
            padding: 18px 20px 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            margin: 2px 10px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: all 0.18s ease;
            position: relative;
        }
        .nav-link:hover {
            background: rgba(255,255,255,0.07);
            color: #ffffff;
        }
        .nav-link.active {
            background: rgba(0,82,255,0.18);
            color: #ffffff;
            font-weight: 600;
        }
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: -12px; top: 8px; bottom: 8px;
            width: 3px;
            background: var(--gradient-accent);
            border-radius: 0 3px 3px 0;
        }
        .nav-link i { width: 18px; text-align: center; font-size: 13.5px; opacity: 0.8; }
        .nav-link .badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,0.07);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }
        .sidebar-avatar {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            background: var(--gradient-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            box-shadow: var(--shadow-accent);
        }
        .sidebar-user-info { min-width: 0; }
        .sidebar-user-name {
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 11px;
            color: rgba(255,255,255,0.45);
            text-transform: capitalize;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.05em;
        }
        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-sm);
            background: transparent;
            color: rgba(255,255,255,0.55);
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }
        .logout-btn:hover {
            background: rgba(220,38,38,0.12);
            color: #fca5a5;
            border-color: rgba(220,38,38,0.3);
        }

        /* ── Main Content ───────────────────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: var(--bg);
        }

        /* ── Topbar ─────────────────────────────────────────────── */
        .topbar {
            height: var(--header-h);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }
        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.01em;
        }
        .topbar-title span { color: var(--text-muted); font-weight: 400; font-size: 14px; margin-left: 8px; }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .notification-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }
        .notification-btn:hover {
            background: var(--muted);
            color: var(--text);
            border-color: var(--border-strong);
            box-shadow: var(--shadow-sm);
        }
        .notification-btn .notif-dot {
            position: absolute;
            top: 7px; right: 7px;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--danger);
            border: 2px solid var(--bg-card);
        }

        /* ── Page Content ───────────────────────────────────────── */
        .page-content { padding: 28px; flex: 1; }

        /* ── Cards ──────────────────────────────────────────────── */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.25s ease, transform 0.25s ease;
        }
        .card:hover {
            box-shadow: var(--shadow-lg);
        }
        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 18px;
            gap: 12px;
        }
        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.01em;
        }
        .card-subtitle { font-size: 12.5px; color: var(--text-muted); margin-top: 4px; font-weight: 500; }

        /* ── Stat Cards ─────────────────────────────────────────── */
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-sm);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--gradient-accent);
            opacity: 0;
            transition: opacity 0.25s;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }
        .stat-icon.blue    { background: rgba(0,82,255,0.1); color: var(--accent); }
        .stat-icon.green   { background: var(--success-bg); color: var(--success); }
        .stat-icon.orange  { background: var(--warning-bg); color: var(--warning); }
        .stat-icon.red     { background: var(--danger-bg); color: var(--danger); }
        .stat-icon.cyan    { background: #ecfeff; color: #0891b2; }
        .stat-icon.gradient {
            background: var(--gradient-accent);
            color: white;
            box-shadow: var(--shadow-accent);
        }
        .stat-value { font-size: 28px; font-weight: 800; color: var(--text); line-height: 1; letter-spacing: -0.03em; }
        .stat-label { font-size: 12px; color: var(--text-muted); margin-top: 6px; font-weight: 500; }

        /* ── Tables ─────────────────────────────────────────────── */
        .table-wrap {
            overflow-x: auto;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            background: var(--bg-card);
            box-shadow: var(--shadow-sm);
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        thead th {
            background: var(--muted);
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            font-family: 'JetBrains Mono', monospace;
        }
        tbody td { padding: 13px 16px; border-bottom: 1px solid var(--border); color: var(--text); vertical-align: middle; }
        tbody tr { transition: background 0.15s ease; }
        tbody tr:hover { background: var(--muted); }
        tbody tr:last-child td { border-bottom: none; }
        .student-name-cell {
            position: sticky;
            left: 0;
            background: var(--bg-card);
            z-index: 2;
            min-width: 180px;
            border-right: 1px solid var(--border);
            font-weight: 600;
        }
        .student-name-cell .muted { font-size: 12px; color: var(--text-muted); font-weight: 500; }

        /* ── Badges ─────────────────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
            letter-spacing: 0.01em;
        }
        .badge-success { background: var(--success-bg); color: #15803d; border: 1px solid #bbf7d0; }
        .badge-warning { background: var(--warning-bg); color: #92400e; border: 1px solid #fde68a; }
        .badge-danger  { background: var(--danger-bg);  color: #991b1b; border: 1px solid #fecaca; }
        .badge-info    { background: rgba(0,82,255,0.08); color: var(--accent); border: 1px solid rgba(0,82,255,0.2); }
        .badge-primary { background: rgba(0,82,255,0.08); color: var(--accent); border: 1px solid rgba(0,82,255,0.2); }
        .badge-gray    { background: var(--muted); color: var(--text-muted); border: 1px solid var(--border); }

        .risk-low      { background: var(--success-bg); color: #15803d; border: 1px solid #bbf7d0; }
        .risk-moderate { background: var(--warning-bg); color: #92400e; border: 1px solid #fde68a; }
        .risk-high     { background: #fff7ed; color: #c2410c; border: 1px solid #fed7aa; }
        .risk-critical { background: var(--danger-bg);  color: #991b1b; border: 1px solid #fecaca; }

        /* ── Buttons ─────────────────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
            font-family: inherit;
            letter-spacing: -0.01em;
        }
        .btn-primary {
            background: var(--gradient-accent);
            color: #ffffff;
            border-color: transparent;
            box-shadow: var(--shadow-accent);
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-accent-lg);
            filter: brightness(1.08);
        }
        .btn-primary:active { transform: scale(0.98); }
        .btn-outline {
            background: transparent;
            border-color: var(--border-strong);
            color: var(--text-secondary);
        }
        .btn-outline:hover {
            background: var(--muted);
            border-color: var(--accent);
            color: var(--text);
        }
        .btn-success { background: var(--success); color: #ffffff; border-color: var(--success); }
        .btn-success:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .btn-danger  { background: var(--danger);  color: #ffffff; border-color: var(--danger); }
        .btn-danger:hover  { filter: brightness(1.08); transform: translateY(-1px); }
        .btn-warning { background: var(--warning); color: #ffffff; border-color: var(--warning); }
        .btn-sm { padding: 6px 12px; font-size: 12.5px; }
        .btn-ghost { background: transparent; border-color: transparent; color: var(--text-muted); }
        .btn-ghost:hover { background: var(--muted); color: var(--text); }

        /* ── Forms ───────────────────────────────────────────────── */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 6px;
            letter-spacing: 0.03em;
        }
        .form-control {
            width: 100%;
            background: var(--bg-card);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            padding: 10px 14px;
            font-size: 14px;
            color: var(--text);
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
            height: 44px;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,82,255,0.12);
        }
        .form-control::placeholder { color: var(--text-dim); }
        select.form-control { cursor: pointer; }
        textarea.form-control { height: auto; }

        .form-error { font-size: 12px; color: var(--danger); margin-top: 5px; font-weight: 500; }
        .form-row { display: grid; gap: 16px; }
        .form-row-2 { grid-template-columns: 1fr 1fr; }
        .form-row-3 { grid-template-columns: 1fr 1fr 1fr; }

        /* ── Alerts ──────────────────────────────────────────────── */
        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid transparent;
        }
        .alert-success { background: var(--success-bg); border-color: #bbf7d0; color: #15803d; }
        .alert-danger  { background: var(--danger-bg);  border-color: #fecaca; color: #991b1b; }
        .alert-warning { background: var(--warning-bg); border-color: #fde68a; color: #92400e; }
        .alert-info    { background: rgba(0,82,255,0.06); border-color: rgba(0,82,255,0.2); color: var(--accent); }

        /* ── Progress Bar ────────────────────────────────────────── */
        .progress { height: 8px; background: var(--muted); border-radius: 20px; overflow: hidden; }
        .progress-bar { height: 100%; border-radius: 20px; transition: width 0.6s ease; }
        .progress-bar.primary { background: var(--gradient-accent); }
        .progress-bar.success { background: var(--success); }
        .progress-bar.warning { background: var(--warning); }
        .progress-bar.danger  { background: var(--danger); }

        /* ── Page Header ─────────────────────────────────────────── */
        .page-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 24px; gap: 16px; }
        .page-header-left h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.03em;
        }
        .page-header-left p  { font-size: 13.5px; color: var(--text-muted); margin-top: 4px; }
        .breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-muted); margin-bottom: 8px; font-weight: 500; }
        .breadcrumb a { color: var(--accent); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }

        /* ── Pagination ──────────────────────────────────────────── */
        .pagination { display: flex; gap: 6px; align-items: center; margin-top: 16px; flex-wrap: wrap; }
        .pagination a, .pagination span {
            padding: 7px 13px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            text-decoration: none;
            border: 1px solid var(--border);
            color: var(--text-secondary);
            background: var(--bg-card);
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .pagination .active {
            background: var(--gradient-accent);
            color: white;
            border-color: transparent;
            box-shadow: var(--shadow-accent);
        }
        .pagination a:hover { background: var(--muted); border-color: var(--accent); color: var(--accent); }
        .pagination .disabled { opacity: 0.4; pointer-events: none; }

        /* ── Grade-specific ──────────────────────────────────────── */
        .grade-input {
            width: 72px;
            background: var(--bg-card);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            padding: 6px 8px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text);
            text-align: center;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .grade-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,82,255,0.12);
        }
        .grade-input.modified { border-color: var(--warning); background: var(--warning-bg); }
        .grade-input.saved    { border-color: var(--success); background: var(--success-bg); animation: flash 0.6s ease; }
        @keyframes flash {
            0%,100% { background: var(--bg-card); }
            50%      { background: var(--success-bg); }
        }

        .save-bar {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: var(--shadow-xl);
            z-index: 200;
            transition: all 0.3s ease;
            transform: translateY(80px);
            opacity: 0;
        }
        .save-bar.visible { transform: translateY(0); opacity: 1; }

        .category-header { background: var(--muted); color: var(--text-secondary); text-align: center; font-weight: 700; letter-spacing: 0.04em; font-size: 11.5px; }
        .assessment-header { background: var(--bg-card); color: var(--text-muted); }
        .final-grade-cell { font-weight: 700; text-align: center; }
        .grade-1   { color: var(--success); }
        .grade-125 { color: #22c55e; }
        .grade-15  { color: #84cc16; }
        .grade-175 { color: var(--warning); }
        .grade-2   { color: #f97316; }
        .grade-5   { color: var(--danger); }

        /* ── Tabs ────────────────────────────────────────────────── */
        .tabs-container { display: flex; gap: 4px; border-bottom: 1px solid var(--border); padding-bottom: 0; flex-wrap: wrap; }
        .tab-link {
            padding: 10px 18px;
            text-decoration: none;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 2px solid transparent;
            margin-bottom: -1px;
            transition: all 0.2s;
            font-size: 13.5px;
        }
        .tab-link:hover { color: var(--text); }
        .tab-link.active { color: var(--accent); border-bottom-color: var(--accent); }

        /* ── Logout form ─────────────────────────────────────────── */
        .logout-form { margin: 0; }

        /* ── Grid Utilities ──────────────────────────────────────── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .mt-4  { margin-top: 16px; }
        .mt-6  { margin-top: 24px; }
        .mb-4  { margin-bottom: 16px; }
        .flex  { display: flex; }
        .inline-flex { display: inline-flex; }
        .items-center { align-items: center; }
        .items-start  { align-items: flex-start; }
        .justify-between { justify-content: space-between; }
        .justify-end     { justify-content: flex-end; }
        .gap-3 { gap: 12px; }
        .gap-2 { gap: 8px; }
        .gap-4 { gap: 16px; }
        .text-muted { color: var(--text-muted); }
        .text-sm { font-size: 12.5px; }
        .text-xs { font-size: 11.5px; }
        .font-semibold { font-weight: 600; }
        .font-bold     { font-weight: 700; }
        .w-full  { width: 100%; }
        .text-right { text-align: right; }
        .hidden { display: none !important; }
        .truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* ── Scrollbar ───────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-strong); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-dim); }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 1024px) {
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .form-row-2, .form-row-3, .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .stat-grid { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: stretch; }
            .topbar { padding: 0 16px; }
            .page-content { padding: 20px 16px; }
        }

        /* ── Misc ────────────────────────────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 40px; margin-bottom: 16px; display: block; color: var(--text-dim); }

        /* ── Section Label Badge ─────────────────────────────────── */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            background: rgba(0,82,255,0.07);
            border: 1px solid rgba(0,82,255,0.2);
            border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--accent);
            margin-bottom: 12px;
        }
        .section-label-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            display: inline-block;
            animation: pulseDot 2s ease-in-out infinite;
        }
        @keyframes pulseDot {
            0%,100% { opacity: 1; transform: scale(1); }
            50%      { opacity: 0.5; transform: scale(1.3); }
        }

        /* ── Skeleton Loading ────────────────────────────────────── */
        @keyframes skeletonShimmer {
            0%   { background-position: -600px 0; }
            100% { background-position:  600px 0; }
        }
        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 600px 100%;
            animation: skeletonShimmer 1.4s ease-in-out infinite;
            border-radius: 6px;
        }
        .skeleton-text    { height: 14px; border-radius: 4px; }
        .skeleton-title   { height: 20px; border-radius: 4px; }
        .skeleton-heading { height: 28px; border-radius: 6px; }
        .skeleton-circle  { border-radius: 50% !important; }
        .skeleton-btn     { height: 38px; width: 120px; border-radius: 8px; }
        .skeleton-badge   { height: 24px; width: 72px; border-radius: 20px; }
        .skeleton-avatar  { width: 36px; height: 36px; border-radius: 8px; }

        /* Page transition overlay */
        #page-skeleton-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: var(--bg);
            display: flex;
            flex-direction: column;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.18s ease;
        }
        #page-skeleton-overlay.visible { opacity: 1; pointer-events: all; }
        #page-skeleton-overlay.hiding  { opacity: 0; }

        .pso-sidebar {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--foreground);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .pso-sidebar .sk-logo {
            height: 32px; width: 80px;
            margin-bottom: 16px;
        }
        .pso-sidebar .sk-nav  { height: 36px; border-radius: 8px; opacity: 0.18; }
        .pso-sidebar .sk-nav.wide  { width: 85%; }
        .pso-sidebar .sk-nav.med   { width: 60%; }
        .pso-sidebar .sk-nav.slim  { width: 45%; }
        .pso-sidebar .sk-nav-label { height: 10px; width: 40%; border-radius: 4px; margin-top: 10px; opacity: 0.1; }

        .pso-main {
            position: absolute;
            left: var(--sidebar-w);
            right: 0; top: 0; bottom: 0;
            display: flex;
            flex-direction: column;
        }
        .pso-topbar {
            height: var(--header-h);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 28px;
            gap: 12px;
            flex-shrink: 0;
        }
        .pso-topbar .sk-title { height: 18px; width: 160px; }
        .pso-topbar .sk-sub   { height: 13px; width: 90px;  margin-top: 0; }
        .pso-content {
            flex: 1;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow: hidden;
        }
        /* Stat card row */
        .pso-stat-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }
        .pso-stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .pso-stat-card .sk-icon  { width: 48px; height: 48px; border-radius: 8px; flex-shrink: 0; }
        .pso-stat-card .sk-lines { flex: 1; display: flex; flex-direction: column; gap: 8px; }
        .pso-stat-card .sk-val   { height: 26px; width: 60%; border-radius: 5px; }
        .pso-stat-card .sk-lbl   { height: 12px; width: 80%; border-radius: 4px; }
        /* Table card */
        .pso-table-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            flex: 1;
        }
        .pso-table-head {
            background: var(--muted);
            padding: 12px 20px;
            display: flex;
            gap: 20px;
        }
        .pso-table-head .sk-th { height: 11px; border-radius: 4px; opacity: 0.6; }
        .pso-table-row {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            border-bottom: 1px solid var(--border);
        }
        .pso-table-row .sk-td { height: 13px; border-radius: 4px; }
        .pso-table-row .sk-avatar { width: 28px; height: 28px; border-radius: 6px; flex-shrink: 0; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ── Sidebar ──────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('g3.webp') }}" alt="GradeTrack" class="sidebar-logo-img" onerror="this.style.display='none'">
        <div class="sidebar-logo-text">
            <span class="brand">CITCI</span>
            <span class="product">GradeTrack</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        @auth
            @if(auth()->user()->isSystemAdmin())
                <div class="nav-section-label">System Administrator</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> User Management
                </a>
                <a href="{{ route('admin.subjects.index') }}" class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i> Subjects
                </a>
                <a href="{{ route('admin.forecasts.index') }}" class="nav-link {{ request()->routeIs('admin.forecasts.*') ? 'active' : '' }}">
                    <i class="fas fa-brain"></i> System Forecasting
                </a>

            @elseif(auth()->user()->isDean())
                <div class="nav-section-label">{{ auth()->user()->college ? auth()->user()->college->code . ' Dean Portal' : 'Dean Portal' }}</div>
                <a href="{{ route('dean.dashboard') }}" class="nav-link {{ request()->routeIs('dean.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> College Dashboard
                </a>
                <a href="{{ route('dean.faculty') }}" class="nav-link {{ request()->routeIs('dean.faculty') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Faculty & Loads
                </a>
                <a href="{{ route('dean.subjects') }}" class="nav-link {{ request()->routeIs('dean.subjects') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i> College Subjects
                </a>
                @php
                    $college = auth()->user()->college;
                    $deanPendingCount = $college
                        ? \App\Models\Subject::whereIn('department_id', $college->departments()->pluck('id')->toArray())->pendingApproval()->count()
                        : 0;
                @endphp
                <a href="{{ route('dean.approvals') }}" class="nav-link {{ request()->routeIs('dean.approvals') ? 'active' : '' }}" style="{{ $deanPendingCount > 0 ? 'position:relative;' : '' }}">
                    <i class="fas fa-clipboard-check"></i> Subject Approvals
                    @if($deanPendingCount > 0)
                        <span class="badge" style="margin-left:auto;background:#f59e0b;color:white;font-size:10px;padding:2px 7px;border-radius:20px;">{{ $deanPendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('dean.students') }}" class="nav-link {{ request()->routeIs('dean.students') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i> Enrolled Students
                </a>
                <a href="{{ route('dean.forecasts.index') }}" class="nav-link {{ request()->routeIs('dean.forecasts.*') ? 'active' : '' }}">
                    <i class="fas fa-brain"></i> At-Risk Analytics
                </a>


            @elseif(auth()->user()->isDepartmentHead())
                <div class="nav-section-label">{{ auth()->user()->department ? auth()->user()->department->code . ' Chair Portal' : 'Department Head' }}</div>
                <a href="{{ route('dept-head.dashboard') }}" class="nav-link {{ request()->routeIs('dept-head.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Department Dashboard
                </a>
                <a href="{{ route('dept-head.subjects.index') }}" class="nav-link {{ request()->routeIs('dept-head.subjects.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i> Manage Subjects
                </a>
                <a href="{{ route('dept-head.students') }}" class="nav-link {{ request()->routeIs('dept-head.students') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i> Department Students
                </a>
                <a href="{{ route('dept-head.forecasts.index') }}" class="nav-link {{ request()->routeIs('dept-head.forecasts.*') ? 'active' : '' }}">
                    <i class="fas fa-brain"></i> Department Forecasts
                </a>

            @elseif(auth()->user()->isInstructor())
                <div class="nav-section-label">Instructor</div>
                <a href="{{ route('instructor.dashboard') }}" class="nav-link {{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <div class="nav-section-label">My Classes</div>
                @foreach(auth()->user()->taughtSubjects()->active()->get() as $subject)
                <a href="{{ route('instructor.gradebook.show', $subject) }}" class="nav-link {{ request()->is('instructor/gradebook/'.$subject->id.'*') ? 'active' : '' }}">
                    <i class="fas fa-table"></i> {{ $subject->code }}
                </a>
                @endforeach

            @elseif(auth()->user()->isStudent())
                <div class="nav-section-label">Student</div>
                <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i> My Grades
                </a>
                <a href="{{ route('student.forecast') }}" class="nav-link {{ request()->routeIs('student.forecast') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Forecast
                </a>
                <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> My Profile
                </a>
            @endif

            <div class="nav-section-label">Account</div>
            <a href="{{ route('notifications.index') }}" class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell"></i> Notifications
                @php $unread = auth()->user()->unreadNotificationsCount(); @endphp
                @if($unread > 0)
                <span class="badge">{{ $unread }}</span>
                @endif
            </a>
        @endauth
    </nav>

    <div class="sidebar-footer">
        @auth
        <div class="sidebar-user">
            <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">{{ auth()->user()->role_display_name }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
        </form>
        @endauth
    </div>
</aside>

{{-- ── Main ──────────────────────────────────────────────── --}}
<div class="main-wrapper">
    <header class="topbar">
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('sidebar').classList.toggle('open')" style="display:none;background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:18px;" id="menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <div class="topbar-title">@yield('page-title', 'Dashboard') <span>@yield('page-subtitle', '')</span></div>
            </div>
        </div>
        <div class="topbar-actions">
            @auth
            <a href="{{ route('notifications.index') }}" class="notification-btn" title="Notifications">
                <i class="fas fa-bell"></i>
                @if(auth()->user()->unreadNotificationsCount() > 0)
                <span class="notif-dot"></span>
                @endif
            </a>
            @endauth
        </div>
    </header>

    <main class="page-content">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top:6px;padding-left:16px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<!-- Page Skeleton Overlay -->
<div id="page-skeleton-overlay">
    <!-- Sidebar skeleton -->
    <div class="pso-sidebar">
        <div class="skeleton sk-logo"></div>
        <div class="skeleton sk-nav-label"></div>
        <div class="skeleton sk-nav wide"></div>
        <div class="skeleton sk-nav med"></div>
        <div class="skeleton sk-nav wide"></div>
        <div class="skeleton sk-nav-label"></div>
        <div class="skeleton sk-nav slim"></div>
        <div class="skeleton sk-nav wide"></div>
        <div class="skeleton sk-nav med"></div>
        <div class="skeleton sk-nav-label"></div>
        <div class="skeleton sk-nav wide"></div>
    </div>
    <!-- Main skeleton -->
    <div class="pso-main">
        <div class="pso-topbar">
            <div style="flex:1;display:flex;flex-direction:column;gap:7px;">
                <div class="skeleton pso-topbar sk-title" style="height:18px;width:160px;"></div>
                <div class="skeleton sk-sub" style="height:12px;width:90px;"></div>
            </div>
            <div class="skeleton" style="width:38px;height:38px;border-radius:8px;"></div>
        </div>
        <div class="pso-content">
            <!-- Stat cards -->
            <div class="pso-stat-row">
                @for($i = 0; $i < 4; $i++)
                <div class="pso-stat-card">
                    <div class="skeleton sk-icon"></div>
                    <div class="sk-lines">
                        <div class="skeleton sk-val"></div>
                        <div class="skeleton sk-lbl"></div>
                    </div>
                </div>
                @endfor
            </div>
            <!-- Table card -->
            <div class="pso-table-card">
                <div class="pso-table-head">
                    <div class="skeleton sk-th" style="width:120px;"></div>
                    <div class="skeleton sk-th" style="width:80px;"></div>
                    <div class="skeleton sk-th" style="width:100px;"></div>
                    <div class="skeleton sk-th" style="width:80px;"></div>
                    <div class="skeleton sk-th" style="width:60px;"></div>
                </div>
                @for($i = 0; $i < 7; $i++)
                <div class="pso-table-row">
                    <div class="skeleton sk-avatar"></div>
                    <div class="skeleton sk-td" style="width:130px;"></div>
                    <div class="skeleton sk-td" style="width:80px;"></div>
                    <div class="skeleton sk-td" style="width:100px;"></div>
                    <div class="skeleton sk-td" style="width:70px;"></div>
                    <div class="skeleton sk-badge" style="width:72px;height:22px;border-radius:20px;"></div>
                </div>
                @endfor
            </div>
        </div>
    </div>
</div>

<script>
    // ── Page Skeleton Loading ──────────────────────────────────────────
    const _pso = document.getElementById('page-skeleton-overlay');

    function hidePageSkeleton() {
        if (!_pso) return;
        _pso.classList.add('hiding');
        setTimeout(() => {
            _pso.classList.remove('visible', 'hiding');
        }, 220);
    }
    window.hidePageSkeleton = hidePageSkeleton;

    // Show skeleton initially, hide once ready
    if (_pso) {
        if (document.readyState === 'complete') {
            hidePageSkeleton();
        } else {
            _pso.classList.add('visible');
            window.addEventListener('load', hidePageSkeleton);
            document.addEventListener('DOMContentLoaded', () => {
                setTimeout(hidePageSkeleton, 300);
            });
        }
    }
    window.addEventListener('pageshow', hidePageSkeleton);

    // Show skeleton on internal page navigation click (excluding downloads/exports)
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href]');
        if (!anchor) return;
        const href = anchor.getAttribute('href');
        // Skip external, hash-only, javascript: links, downloads
        if (!href || href.startsWith('#') || href.startsWith('javascript') || anchor.target === '_blank' || anchor.hasAttribute('download')) return;
        if (href.includes('export') || href.includes('template') || href.includes('download')) return;
        // Skip non-same-origin
        try {
            const url = new URL(href, window.location.origin);
            if (url.origin !== window.location.origin) return;
        } catch { return; }
        if (_pso) {
            _pso.classList.add('visible');
            _pso.classList.remove('hiding');
        }
    });

    // Only show on actual non-prevented, standard form submissions
    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (form.dataset.noSkeleton !== undefined || form.target === '_blank') return;
        // Delay slightly so preventDefault handlers can fire first if attached
        setTimeout(() => {
            if (e.defaultPrevented) return;
            if (_pso) {
                _pso.classList.add('visible');
                _pso.classList.remove('hiding');
            }
        }, 10);
    });

    // Mobile sidebar toggle
    const menuBtn = document.getElementById('menu-btn');
    if (menuBtn) {
        if (window.innerWidth <= 768) menuBtn.style.display = 'block';
        window.addEventListener('resize', () => {
            menuBtn.style.display = window.innerWidth <= 768 ? 'block' : 'none';
        });
    }
</script>
@include('partials.forecast_loading_modal')
@stack('scripts')
</body>
</html>
