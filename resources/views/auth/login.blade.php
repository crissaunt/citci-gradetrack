<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — CITCI GradeTrack</title>
    <meta name="description" content="Sign in to CITCI GradeTrack — Grading Management System with Academic Performance Forecasting">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/webp" href="{{ asset('g3.webp') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Calistoga&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:              #FAFAFA;
            --bg-card:         #FFFFFF;
            --bg-card-alt:     #F1F5F9;
            --foreground:      #0F172A;
            --muted:           #F1F5F9;
            --accent:          #0052FF;
            --accent-secondary:#4D7CFF;
            --border:          #E2E8F0;
            --border-strong:   #CBD5E1;
            --text:            #0F172A;
            --text-secondary:  #334155;
            --text-muted:      #64748B;
            --text-dim:        #94A3B8;
            --success:         #16a34a;
            --danger:          #dc2626;
            --primary:         #0052FF;
            --primary-dark:    #003FCC;
            --radius:          12px;
            --radius-sm:       8px;
            --shadow-lg:       0 20px 40px rgba(0,0,0,0.12);
            --shadow-accent:   0 4px 14px rgba(0,82,255,0.25);
            --shadow-accent-lg:0 8px 24px rgba(0,82,255,0.35);
            --gradient-accent: linear-gradient(135deg, #0052FF, #4D7CFF);
        }

        html, body { height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            -webkit-font-smoothing: antialiased;
            background: var(--bg);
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
            background: linear-gradient(180deg, rgba(15,29,50,0.55) 0%, rgba(15,29,50,0.75) 60%, rgba(15,29,50,0.92) 100%);
            z-index: 1;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 24px;
            position: relative;
            z-index: 2;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 28px;
        }
        .login-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
            filter: brightness(0) invert(1);
            margin-bottom: 14px;
        }
        .login-brand h1 {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }
        .login-brand p {
            font-size: 13px;
            color: rgba(255,255,255,0.7);
            margin-top: 8px;
            font-weight: 400;
        }

        .login-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 36px;
            box-shadow: var(--shadow-lg);
        }

        .login-card h2 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 4px;
        }
        .login-card p.subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 24px;
        }

        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text-secondary);
            margin-bottom: 7px;
        }
        .form-input-wrap { position: relative; }
        .form-input-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-dim);
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            padding: 11px 12px 11px 38px;
            font-size: 14px;
            color: var(--text);
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0,82,255,0.12);
        }
        .form-control::placeholder { color: var(--text-dim); }

        .form-error {
            font-size: 12px;
            color: var(--danger);
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .remember-row label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: var(--text-muted);
            cursor: pointer;
            font-weight: 500;
        }
        .remember-row input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--accent); }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--gradient-accent);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            letter-spacing: -0.01em;
            box-shadow: var(--shadow-accent);
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-accent-lg);
            filter: brightness(1.08);
        }
        .btn-login:active { transform: scale(0.98); }

        .login-divider {
            text-align: center;
            margin: 22px 0 18px;
            font-size: 12px;
            color: var(--text-muted);
            position: relative;
            font-weight: 500;
        }
        .login-divider::before, .login-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: calc(50% - 44px);
            height: 1px;
            background: var(--border);
        }
        .login-divider::before { left: 0; }
        .login-divider::after { right: 0; }

        .demo-accounts { display: grid; gap: 8px; }
        .demo-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg);
            color: var(--text-muted);
            font-size: 12.5px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            text-align: left;
            width: 100%;
        }
        .demo-btn:hover { background: var(--muted); border-color: var(--accent); color: var(--text); box-shadow: 0 0 0 2px rgba(0,82,255,0.08); }
        .demo-btn i { width: 16px; text-align: center; }
        .demo-btn .role-label { font-weight: 700; color: var(--text); }
        .demo-btn .email-text { font-size: 11px; margin-left: auto; color: var(--text-dim); font-family: 'JetBrains Mono', monospace; }

        .alert {
            padding: 11px 14px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .alert-danger { background: var(--danger-bg); border: 1px solid #fecaca; color: #991b1b; }

        .login-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>

<div class="login-wrapper">
    <div class="login-brand">
        <img src="{{ asset('g3.webp') }}" alt="GradeTrack" onerror="this.style.display='none'">
        <h1>GradeTrack</h1>
        <p>Grading Management System with Academic Performance Forecasting</p>
    </div>

    <div class="login-card">
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your account to continue</p>

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" id="login-form">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="form-input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input id="email" type="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="you@citci.edu.ph" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="form-input-wrap">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" name="password" class="form-control"
                           placeholder="••••••••" required>
                </div>
            </div>

            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember" id="remember">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn-login" id="login-btn">
                <i class="fas fa-sign-in-alt" style="margin-right:6px;"></i> Sign In
            </button>
        </form>

        <div class="login-divider">Quick sign-in with demo accounts</div>

        <div class="demo-accounts">
            <button class="demo-btn" onclick="fillDemo('admin@citci.edu.ph')" type="button">
                <i class="fas fa-shield-alt" style="color:var(--accent);"></i>
                <span class="role-label">Administrator</span>
                <span class="email-text">admin@citci.edu.ph</span>
            </button>
            <button class="demo-btn" onclick="fillDemo('dean.cite@citci.edu.ph')" type="button">
                <i class="fas fa-university" style="color:#9333ea;"></i>
                <span class="role-label">Dean (CITE)</span>
                <span class="email-text">dean.cite@citci.edu.ph</span>
            </button>
            <button class="demo-btn" onclick="fillDemo('head.it@citci.edu.ph')" type="button">
                <i class="fas fa-user-tie" style="color:#d97706;"></i>
                <span class="role-label">Dept Head (BSIT)</span>
                <span class="email-text">head.it@citci.edu.ph</span>
            </button>
            <button class="demo-btn" onclick="fillDemo('instructor1@citci.edu.ph')" type="button">
                <i class="fas fa-chalkboard-teacher" style="color:#0891b2;"></i>
                <span class="role-label">Instructor</span>
                <span class="email-text">instructor1@citci.edu.ph</span>
            </button>
            <button class="demo-btn" onclick="fillDemo('student1@citci.edu.ph')" type="button">
                <i class="fas fa-user-graduate" style="color:var(--success);"></i>
                <span class="role-label">Student</span>
                <span class="email-text">student1@citci.edu.ph</span>
            </button>
        </div>
    </div>

    <div class="login-footer">
        Developed for CITCI College Dept. · Cabadbaran, Agusan del Norte
    </div>
</div>

<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password123';
}
document.getElementById('login-form').addEventListener('submit', function() {
    const btn = document.getElementById('login-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:6px;"></i> Signing in...';
});
</script>
</body>
</html>
