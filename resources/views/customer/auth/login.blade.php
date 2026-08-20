<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Portal — ELSA Energy</title>
    @php
        use Illuminate\Support\Facades\DB;
        $settings = DB::table('site_settings')->first();
        $favicon = $settings && $settings->logo_path ? asset($settings->logo_path) : asset('frontend/images/logo1.png');
    @endphp
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:#0ea5e9; --primary-dark:#0284c7;
            --accent:#06d6a0; --navy:#0c1830; --dark:#0f172a;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; min-height: 100vh; overflow: hidden; background: var(--navy); }

        .login-wrap { display: flex; min-height: 100vh; }

        /* Right side — brand panel */
        .brand-panel {
            flex: 0 0 48%;
            order: 2;
            background: linear-gradient(145deg, #071322 0%, #0c1e3a 50%, #0a2a4a 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem;
            position: relative; overflow: hidden;
        }
        .brand-panel::before {
            content: '';
            position: absolute;
            width: 450px; height: 450px; border-radius: 50%;
            background: radial-gradient(circle, rgba(6,214,160,0.1) 0%, transparent 70%);
            bottom: -60px; right: -60px;
        }
        .brand-panel::after {
            content: '';
            position: absolute;
            width: 320px; height: 320px; border-radius: 50%;
            background: radial-gradient(circle, rgba(14,165,233,0.08) 0%, transparent 70%);
            top: 20px; left: -80px;
        }

        .brand-logo { width: 64px; height: 64px; margin-bottom: 1.75rem; filter: brightness(1.15); }

        .brand-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem; font-weight: 800;
            color: #fff; letter-spacing: -0.03em;
            margin-bottom: 0.5rem; text-align: center;
        }
        .brand-title span {
            background: linear-gradient(135deg, var(--accent), var(--primary));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .brand-sub {
            color: rgba(255,255,255,0.45); font-size: 0.88rem;
            text-align: center; margin-bottom: 2.5rem; line-height: 1.65;
        }

        .feature-list { width: 100%; max-width: 320px; }
        .feature-item {
            display: flex; align-items: center; gap: 12px;
            padding: 0.85rem 1rem;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
            margin-bottom: 0.75rem;
        }
        .feature-item .fi-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: #fff; flex-shrink: 0;
        }
        .feature-item p { margin: 0; font-size: 0.82rem; color: rgba(255,255,255,0.55); line-height: 1.4; }
        .feature-item strong { display: block; color: rgba(255,255,255,0.85); font-size: 0.88rem; margin-bottom: 1px; }

        /* Left side — form */
        .form-panel {
            flex: 1; order: 1;
            display: flex; align-items: center; justify-content: center;
            background: #fff; padding: 2rem;
            position: relative; overflow: hidden;
        }
        .form-panel::before {
            content: '';
            position: absolute;
            width: 250px; height: 250px; border-radius: 50%;
            background: rgba(14,165,233,0.04);
            top: -50px; left: -50px;
        }

        .form-inner { width: 100%; max-width: 400px; position: relative; z-index: 1; }

        .form-eyebrow {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.5px; color: var(--accent); margin-bottom: 0.75rem;
        }
        .form-eyebrow::before {
            content: ''; display: block; width: 20px; height: 2px;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            border-radius: 2px;
        }
        .form-heading {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem; font-weight: 800;
            color: var(--dark); letter-spacing: -0.03em; margin-bottom: 0.3rem;
        }
        .form-sub { font-size: 0.88rem; color: #64748b; margin-bottom: 1.75rem; }

        .field-group { margin-bottom: 1.1rem; }
        .field-group label { display: block; font-size: 0.8rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.88rem; }
        .field-wrap input {
            width: 100%; padding: 0.72rem 1rem 0.72rem 2.5rem;
            border: 1.5px solid #e2e8f0; border-radius: 10px;
            font-size: 0.9rem; color: var(--dark); background: #f8fafc;
            transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        }
        .field-wrap input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(14,165,233,0.12); }
        .toggle-pw {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 0.88rem; padding: 0;
            transition: color 0.2s;
        }
        .toggle-pw:hover { color: var(--primary); }
        .error-msg { font-size: 0.75rem; color: #ef4444; margin-top: 0.3rem; }
        .form-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.4rem; }
        .form-check-label { font-size: 0.82rem; color: #64748b; }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .forgot-link { font-size: 0.82rem; font-weight: 600; color: var(--primary); text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }
        .btn-login {
            display: block; width: 100%; padding: 0.82rem;
            background: linear-gradient(135deg, var(--accent), var(--primary));
            color: #fff; border: none; border-radius: 10px;
            font-size: 0.95rem; font-weight: 700; letter-spacing: 0.3px;
            cursor: pointer; box-shadow: 0 4px 20px rgba(6,214,160,0.25);
            transition: all 0.25s ease; margin-bottom: 1.25rem;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(6,214,160,0.35); }
        .register-link {
            text-align: center; font-size: 0.84rem; color: #64748b;
        }
        .register-link a { color: var(--primary); font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }
        .alert-error {
            background: rgba(239,68,68,0.07); border: 1px solid rgba(239,68,68,0.2);
            border-radius: 10px; padding: 0.75rem 1rem;
            font-size: 0.82rem; color: #dc2626; margin-bottom: 1.1rem;
        }
        .home-link {
            position: absolute; top: 1.5rem; left: 1.75rem;
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 0.82rem; font-weight: 600; color: #64748b;
            text-decoration: none; transition: color 0.2s;
        }
        .home-link:hover { color: var(--primary); }

        @media (max-width: 767px) {
            .brand-panel { display: none; }
            body { background: #fff; }
        }
    </style>
</head>
<body>
<div class="login-wrap">
    <!-- Form panel (left) -->
    <div class="form-panel">
        <a href="/" class="home-link"><i class="fa-solid fa-arrow-left"></i> Back to site</a>
        <div class="form-inner">
            <div class="form-eyebrow">Customer Portal</div>
            <h1 class="form-heading">Sign in</h1>
            <p class="form-sub">Access your orders and account settings</p>

            @if (session('status'))
                <div class="alert-error">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('cfcustomer.login') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email address</label>
                    <div class="field-wrap">
                        <i class="fa-regular fa-envelope field-icon"></i>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}" placeholder="you@example.com"
                               autocomplete="email" autofocus required>
                    </div>
                    @if($errors->has('email'))<div class="error-msg">{{ $errors->first('email') }}</div>@endif
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="field-wrap">
                        <i class="fa-solid fa-lock field-icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw()">
                            <i id="pwIcon" class="fa-solid fa-eye-slash"></i>
                        </button>
                    </div>
                    @if($errors->has('password'))<div class="error-msg">{{ $errors->first('password') }}</div>@endif
                </div>

                <div class="form-meta">
                    <div class="form-check">
                        <input class="form-check-input" id="remember_me" type="checkbox" name="remember">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>
                    @if (Route::has('cfcustomer.password.request'))
                        <a class="forgot-link" href="{{ route('cfcustomer.password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">Sign in to Portal</button>
            </form>

            <div class="register-link">
                Don't have an account?
                @if (Route::has('cfcustomer.register'))
                    <a href="{{ route('cfcustomer.register') }}">Create one →</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Brand panel (right) -->
    <div class="brand-panel">
        @if($settings && $settings->logo_path)
            <img src="{{ asset($settings->logo_path) }}" alt="Logo" class="brand-logo">
        @endif
        <div class="brand-title">
            <span>@if($settings && $settings->website_name){{ ucfirst(strtolower($settings->website_name)) }}@else ELSA Energy @endif</span>
        </div>
        <p class="brand-sub">Your personal energy management<br>portal — track, control, save.</p>

        <div class="feature-list">
            <div class="feature-item">
                <div class="fi-icon"><i class="fa-solid fa-file-invoice"></i></div>
                <div><strong>Order Tracking</strong><p>Monitor all your orders in real-time</p></div>
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div><strong>Address Management</strong><p>Manage delivery addresses easily</p></div>
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="fa-solid fa-bolt"></i></div>
                <div><strong>Energy Insights</strong><p>View your energy saving reports</p></div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePw() {
    var f = document.getElementById('password');
    var i = document.getElementById('pwIcon');
    if (f.type === 'password') { f.type = 'text'; i.className = 'fa-solid fa-eye'; }
    else { f.type = 'password'; i.className = 'fa-solid fa-eye-slash'; }
}
</script>
</body>
</html>
