
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — ELSA Energy</title>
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
        :root { --primary:#0ea5e9; --accent:#06d6a0; --navy:#0c1830; --dark:#0f172a; }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; min-height: 100vh; background: var(--navy); }
        .login-wrap { display: flex; min-height: 100vh; }
        .brand-panel {
            flex: 0 0 42%; order: 2;
            background: linear-gradient(145deg, #071322 0%, #0c1e3a 60%, #0a2a4a 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 3rem; position: relative; overflow: hidden;
        }
        .brand-panel::before { content:''; position:absolute; width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(6,214,160,0.09) 0%,transparent 70%);bottom:-80px;right:-60px; }
        .brand-logo { width:60px;height:60px;margin-bottom:1.5rem;filter:brightness(1.15); }
        .brand-title { font-family:'Poppins',sans-serif;font-size:1.9rem;font-weight:800;color:#fff;letter-spacing:-0.03em;margin-bottom:0.4rem;text-align:center; }
        .brand-title span { background:linear-gradient(135deg,var(--accent),var(--primary));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text; }
        .brand-sub { color:rgba(255,255,255,0.4);font-size:0.85rem;text-align:center;margin-bottom:2rem;line-height:1.6; }
        .steps { width:100%;max-width:300px; }
        .step { display:flex;align-items:flex-start;gap:12px;margin-bottom:1.25rem; }
        .step-num { width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:#fff;flex-shrink:0;margin-top:2px; }
        .step-text strong { display:block;color:rgba(255,255,255,0.85);font-size:0.88rem; }
        .step-text p { color:rgba(255,255,255,0.4);font-size:0.78rem;margin:0; }
        .form-panel {
            flex:1;order:1;
            display:flex;align-items:center;justify-content:center;
            background:#fff;padding:2rem;position:relative;overflow-y:auto;
        }
        .form-inner { width:100%;max-width:420px;position:relative;z-index:1;padding:1.5rem 0; }
        .form-eyebrow { display:inline-flex;align-items:center;gap:8px;font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--accent);margin-bottom:0.6rem; }
        .form-eyebrow::before { content:'';display:block;width:20px;height:2px;background:linear-gradient(135deg,var(--accent),var(--primary));border-radius:2px; }
        .form-heading { font-family:'Poppins',sans-serif;font-size:1.75rem;font-weight:800;color:var(--dark);letter-spacing:-0.03em;margin-bottom:0.25rem; }
        .form-sub { font-size:0.86rem;color:#64748b;margin-bottom:1.5rem; }
        .field-group { margin-bottom:1rem; }
        .field-group label { display:block;font-size:0.79rem;font-weight:600;color:#374151;margin-bottom:0.35rem; }
        .field-wrap { position:relative; }
        .field-icon { position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:0.85rem; }
        .field-wrap input { width:100%;padding:0.7rem 1rem 0.7rem 2.4rem;border:1.5px solid #e2e8f0;border-radius:10px;font-size:0.88rem;color:var(--dark);background:#f8fafc;transition:border-color 0.2s,box-shadow 0.2s;outline:none; }
        .field-wrap input:focus { border-color:var(--primary);background:#fff;box-shadow:0 0 0 3px rgba(14,165,233,0.12); }
        .toggle-pw { position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:0.85rem;padding:0;transition:color 0.2s; }
        .toggle-pw:hover { color:var(--primary); }
        .error-msg { font-size:0.74rem;color:#ef4444;margin-top:0.28rem; }
        .btn-register { display:block;width:100%;padding:0.8rem;background:linear-gradient(135deg,var(--accent),var(--primary));color:#fff;border:none;border-radius:10px;font-size:0.95rem;font-weight:700;letter-spacing:0.3px;cursor:pointer;box-shadow:0 4px 20px rgba(6,214,160,0.25);transition:all 0.25s ease;margin-bottom:1rem; }
        .btn-register:hover { transform:translateY(-2px);box-shadow:0 8px 28px rgba(6,214,160,0.35); }
        .signin-link { text-align:center;font-size:0.83rem;color:#64748b; }
        .signin-link a { color:var(--primary);font-weight:600;text-decoration:none; }
        .signin-link a:hover { text-decoration:underline; }
        .alert-error { background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.2);border-radius:10px;padding:0.7rem 1rem;font-size:0.8rem;color:#dc2626;margin-bottom:1rem; }
        .home-link { position:absolute;top:1.25rem;left:1.5rem;display:inline-flex;align-items:center;gap:6px;font-size:0.8rem;font-weight:600;color:#64748b;text-decoration:none;transition:color 0.2s; }
        .home-link:hover { color:var(--primary); }
        @media (max-width: 767px) { .brand-panel { display:none; } body { background:#fff; } }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="form-panel">
        <a href="/" class="home-link"><i class="fa-solid fa-arrow-left"></i> Back</a>
        <div class="form-inner">
            <div class="form-eyebrow">New Account</div>
            <h1 class="form-heading">Create account</h1>
            <p class="form-sub">Join ELSA Energy portal today</p>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('cfcustomer.register') }}">
                @csrf
                <div class="field-group">
                    <label for="name">Full Name</label>
                    <div class="field-wrap">
                        <i class="fa-solid fa-user field-icon"></i>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" autofocus required>
                    </div>
                    @if($errors->has('name'))<div class="error-msg">{{ $errors->first('name') }}</div>@endif
                </div>

                <div class="field-group">
                    <label for="email">Email address</label>
                    <div class="field-wrap">
                        <i class="fa-regular fa-envelope field-icon"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required>
                    </div>
                    @if($errors->has('email'))<div class="error-msg">{{ $errors->first('email') }}</div>@endif
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="field-wrap">
                        <i class="fa-solid fa-lock field-icon"></i>
                        <input type="password" id="password" name="password" placeholder="Min 8 characters" autocomplete="new-password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('password','pwIcon1')"><i id="pwIcon1" class="fa-solid fa-eye-slash"></i></button>
                    </div>
                    @if($errors->has('password'))<div class="error-msg">{{ $errors->first('password') }}</div>@endif
                </div>

                <div class="field-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <div class="field-wrap">
                        <i class="fa-solid fa-lock field-icon"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>
                        <button type="button" class="toggle-pw" onclick="togglePw('password_confirmation','pwIcon2')"><i id="pwIcon2" class="fa-solid fa-eye-slash"></i></button>
                    </div>
                </div>

                <button type="submit" class="btn-register">Create My Account</button>
            </form>

            <div class="signin-link">
                Already have an account? <a href="{{ url('cfcustomer/login') }}">Sign in →</a>
            </div>
        </div>
    </div>

    <div class="brand-panel">
        @if($settings && $settings->logo_path)
            <img src="{{ asset($settings->logo_path) }}" alt="Logo" class="brand-logo">
        @endif
        <div class="brand-title"><span>@if($settings && $settings->website_name){{ ucfirst(strtolower($settings->website_name)) }}@else ELSA Energy @endif</span></div>
        <p class="brand-sub">Create your free account and start managing<br>your energy smarter today.</p>
        <div class="steps">
            <div class="step"><div class="step-num">1</div><div class="step-text"><strong>Create your account</strong><p>Fill the form and get started instantly</p></div></div>
            <div class="step"><div class="step-num">2</div><div class="step-text"><strong>Verify your email</strong><p>Check your inbox for a confirmation link</p></div></div>
            <div class="step"><div class="step-num">3</div><div class="step-text"><strong>Start managing energy</strong><p>Track orders and view energy insights</p></div></div>
        </div>
    </div>
</div>
<script>
function togglePw(f, i) {
    var field = document.getElementById(f); var icon = document.getElementById(i);
    if (field.type === 'password') { field.type = 'text'; icon.className = 'fa-solid fa-eye'; }
    else { field.type = 'password'; icon.className = 'fa-solid fa-eye-slash'; }
}
</script>
</body>
</html>
