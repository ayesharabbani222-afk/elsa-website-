<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — ELSA Energy</title>
    @php
        use Illuminate\Support\Facades\DB;
        $settings = DB::table('site_settings')->first();
        $favicon = $settings && $settings->logo_path ? asset($settings->logo_path) : '';
    @endphp
    @if($favicon)<link rel="icon" type="image/png" href="{{ $favicon }}">@endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:#0ea5e9; --primary-dark:#0284c7;
            --accent:#06d6a0; --navy:#0c1830; --dark:#0f172a;
            --border:rgba(255,255,255,0.08);
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; min-height: 100vh; overflow: hidden; background: var(--navy); }

        /* Layout */
        .login-wrap { display: flex; min-height: 100vh; }

        /* Left panel — brand/illustration */
        .brand-panel {
            flex: 0 0 48%;
            background: linear-gradient(145deg, #071322 0%, #0c1e3a 50%, #0a2a4a 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.12) 0%, transparent 70%);
            top: -100px; left: -100px;
            pointer-events: none;
        }

        .brand-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6,214,160,0.08) 0%, transparent 70%);
            bottom: 20px; right: -50px;
            pointer-events: none;
        }

        .brand-logo { width: 64px; height: 64px; margin-bottom: 2rem; filter: brightness(1.2); }

        .brand-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .brand-title span {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-sub {
            color: rgba(255,255,255,0.45);
            font-size: 0.88rem;
            text-align: center;
            margin-bottom: 3rem;
            line-height: 1.6;
        }

        .stat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; width: 100%; max-width: 340px; }

        .stat-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 16px;
            padding: 1.25rem;
            text-align: center;
        }

        .stat-card .val {
            font-family: 'Poppins', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-card .lbl { font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-top: 2px; }

        /* Right panel — form */
        .form-panel {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            background: #fff;
            padding: 2rem;
            position: relative;
        }

        .form-panel::before {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: rgba(14,165,233,0.04);
            top: -60px; right: -60px;
        }

        .form-inner { width: 100%; max-width: 420px; position: relative; z-index: 1; }

        .form-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.5px; color: var(--primary);
            margin-bottom: 0.75rem;
        }
        .form-eyebrow::before {
            content: ''; display: block; width: 20px; height: 2px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .form-heading {
            font-family: 'Poppins', sans-serif;
            font-size: 1.9rem; font-weight: 800;
            color: var(--dark); letter-spacing: -0.03em;
            margin-bottom: 0.3rem;
        }

        .form-sub { font-size: 0.88rem; color: #64748b; margin-bottom: 2rem; }

        .field-group { margin-bottom: 1.2rem; }

        .field-group label {
            display: block; font-size: 0.8rem; font-weight: 600;
            color: #374151; margin-bottom: 0.4rem;
        }

        .field-wrap { position: relative; }

        .field-wrap .field-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; font-size: 0.9rem;
        }

        .field-wrap input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.6rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            color: var(--dark);
            background: #f8fafc;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .field-wrap input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(14,165,233,0.12);
        }

        .toggle-pw {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #94a3b8; font-size: 0.9rem; padding: 0;
            transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--primary); }

        .error-msg { font-size: 0.75rem; color: #ef4444; margin-top: 0.35rem; }

        .form-meta {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1.5rem;
        }

        .form-check-label { font-size: 0.82rem; color: #64748b; }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }

        .forgot-link {
            font-size: 0.82rem; font-weight: 600;
            color: var(--primary); text-decoration: none;
        }
        .forgot-link:hover { color: var(--primary-dark); text-decoration: underline; }

        .btn-login {
            display: block; width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff; border: none;
            border-radius: 10px;
            font-size: 0.95rem; font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(14,165,233,0.3);
            transition: all 0.25s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(14,165,233,0.4);
        }

        .alert-error {
            background: rgba(239,68,68,0.07);
            border: 1px solid rgba(239,68,68,0.2);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.82rem;
            color: #dc2626;
            margin-bottom: 1.25rem;
        }

        /* Responsive */
        @media (max-width: 767px) {
            .brand-panel { display: none; }
            .form-panel { background: linear-gradient(145deg, var(--navy), #0a2a4a); }
            .form-inner { max-width: 360px; }
            .form-heading, .form-eyebrow { color: #fff; }
            .form-sub { color: rgba(255,255,255,0.5); }
            .field-group label { color: rgba(255,255,255,0.7); }
            .field-wrap input { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.1); color: #fff; }
            .field-wrap input:focus { background: rgba(255,255,255,0.1); }
            .form-check-label, .forgot-link { color: rgba(255,255,255,0.55); }
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <!-- Brand panel -->
    <div class="brand-panel">
        @if($settings && $settings->logo_path)
            <img src="{{ asset($settings->logo_path) }}" alt="Logo" class="brand-logo">
        @endif
        <div class="brand-title">
            @if($settings && $settings->website_name)
                <span>{{ ucfirst(strtolower($settings->website_name)) }}</span>
            @else
                <span>ELSA Energy</span>
            @endif
        </div>
        <p class="brand-sub">Intelligent energy management platform<br>for modern enterprises.</p>

        <div class="stat-grid">
            <div class="stat-card"><div class="val">10K+</div><div class="lbl">Active Users</div></div>
            <div class="stat-card"><div class="val">99.9%</div><div class="lbl">Uptime</div></div>
            <div class="stat-card"><div class="val">500+</div><div class="lbl">Installations</div></div>
            <div class="stat-card"><div class="val">30%</div><div class="lbl">Avg. Savings</div></div>
        </div>
    </div>

    <!-- Form panel -->
    <div class="form-panel">
        <div class="form-inner">
            <div class="form-eyebrow">Admin Portal</div>
            <h1 class="form-heading">Welcome back</h1>
            <p class="form-sub">Sign in to your admin dashboard</p>

            <!-- Session errors -->
            @if (session('status'))
                <div class="alert-error">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email address</label>
                    <div class="field-wrap">
                        <i class="fa-regular fa-envelope field-icon"></i>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}" placeholder="admin@example.com"
                               autocomplete="email" autofocus required>
                    </div>
                    @if($errors->has('email'))
                        <div class="error-msg">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="field-wrap">
                        <i class="fa-solid fa-lock field-icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('password','pwIcon')">
                            <i id="pwIcon" class="fa-solid fa-eye-slash"></i>
                        </button>
                    </div>
                    @if($errors->has('password'))
                        <div class="error-msg">{{ $errors->first('password') }}</div>
                    @endif
                </div>

                <div class="form-meta">
                    <div class="form-check">
                        <input class="form-check-input" id="remember_me" type="checkbox" name="remember">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">Sign in to Dashboard</button>
            </form>
        </div>
    </div>
</div>

<script>
function togglePw(fieldId, iconId) {
    var f = document.getElementById(fieldId);
    var i = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        i.className = 'fa-solid fa-eye';
    } else {
        f.type = 'password';
        i.className = 'fa-solid fa-eye-slash';
    }
}
</script>
</body>
</html>
