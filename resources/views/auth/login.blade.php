<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — POS Billiard</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --black: #080c10;
            --card: #0e1318;
            --border: rgba(255, 255, 255, .08);
            --text: #e8edf2;
            --muted: #566270;
            --gold: #f59e0b;
            --gold2: #fbbf24;
            --green: #22c55e;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--black);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Noise */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* Glow orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .12;
            pointer-events: none;
        }

        .orb-1 {
            width: 500px;
            height: 500px;
            background: #16a34a;
            top: -160px;
            left: -160px;
            animation: float 9s ease-in-out infinite;
        }

        .orb-2 {
            width: 420px;
            height: 420px;
            background: #f59e0b;
            bottom: -120px;
            right: -120px;
            animation: float 9s ease-in-out infinite;
            animation-delay: -4.5s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) scale(1);
            }

            50% {
                transform: translateY(-28px) scale(1.04);
            }
        }

        /* Grid */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .022) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .022) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        /* Card */
        .card {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            margin: 16px;
            background: rgba(255, 255, 255, .035);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px 36px;
            backdrop-filter: blur(20px);
            animation: slideUp .5s cubic-bezier(.16, 1, .3, 1) both;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(32px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Brand */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 32px;
            justify-content: center;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 6px 24px rgba(22, 163, 74, .35);
        }

        .brand-text .title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: var(--text);
            line-height: 1.1;
        }

        .brand-text .sub {
            font-size: 11px;
            color: var(--muted);
        }

        /* Heading */
        .form-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 20px;
            color: var(--text);
            margin-bottom: 4px;
        }

        .form-sub {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 24px;
        }

        .form-sub a {
            color: var(--gold2);
            text-decoration: none;
            font-weight: 600;
        }

        /* Error */
        .error-box {
            background: rgba(239, 68, 68, .08);
            border: 1px solid rgba(239, 68, 68, .2);
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #f87171;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        /* Form */
        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            background: rgba(255, 255, 255, .045);
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 11px 14px 11px 40px;
            color: var(--text);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }

        input:focus {
            border-color: rgba(245, 158, 11, .45);
            background: rgba(245, 158, 11, .03);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, .07);
        }

        input.is-error {
            border-color: rgba(239, 68, 68, .45);
        }

        .pw-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: color .2s;
        }

        .pw-toggle:hover {
            color: var(--text);
        }

        /* Remember row */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--gold);
            cursor: pointer;
        }

        .remember-row span {
            font-size: 13px;
            color: var(--muted);
        }

        /* Buttons */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #080c10;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            border: none;
            border-radius: 11px;
            padding: 13px;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(245, 158, 11, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(245, 158, 11, .38);
        }

        .btn-login.loading {
            opacity: .7;
            pointer-events: none;
        }

        .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(0, 0, 0, .3);
            border-top-color: #080c10;
            border-radius: 50%;
            animation: spin .7s linear infinite;
            display: none;
        }

        .btn-login.loading .spinner {
            display: block;
        }

        .btn-login.loading .btn-label {
            display: none;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .btn-register {
            width: 100%;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            border-radius: 11px;
            padding: 11px;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-register:hover {
            border-color: rgba(245, 158, 11, .35);
            color: var(--gold2);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 14px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .divider span {
            font-size: 11px;
            color: var(--muted);
        }

        /* Footer */
        .card-footer {
            margin-top: 22px;
            text-align: center;
            font-size: 12px;
            color: var(--muted);
        }
    </style>
</head>

<body>

    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="bg-grid"></div>

    <div class="card">

        <!-- Brand -->
        <div class="brand">
            <div class="brand-icon">🎱</div>
            <div class="brand-text">
                <div class="title">POS Billiard</div>
                <div class="sub">Sistem Manajemen Meja</div>
            </div>
        </div>

        <h1 class="form-heading">Selamat Datang</h1>
        <p class="form-sub">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar gratis</a>
        </p>

        <!-- Error -->
        @if ($errors->any())
            <div class="error-box">
                <svg style="width:15px;height:15px;flex-shrink:0;margin-top:1px" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Session success (setelah logout) -->
        @if (session('status'))
            <div
                style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);border-radius:10px;padding:10px 14px;margin-bottom:18px;font-size:13px;color:#4ade80;">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <div class="input-wrap">
                    <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@merchant.com"
                        autocomplete="email" autofocus required class="{{ $errors->has('email') ? 'is-error' : '' }}">
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                    <input type="password" id="pw" name="password" placeholder="••••••••"
                        autocomplete="current-password" required
                        class="{{ $errors->has('password') ? 'is-error' : '' }}">
                    <button type="button" class="pw-toggle" onclick="togglePw()">
                        <svg id="eye-on" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eye-off" style="width:15px;height:15px;display:none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="remember-row">
                <input type="checkbox" id="remember" name="remember">
                <span>Ingat saya di perangkat ini</span>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <div class="spinner"></div>
                <span class="btn-label">Masuk</span>
            </button>

            <div class="divider"><span>atau</span></div>

            <a href="{{ route('register') }}" class="btn-register">
                Buat Akun Baru
            </a>
        </form>

        <div class="card-footer">
            © {{ date('Y') }} POS Billiard &mdash;
            <a href="{{ route('landing') }}" style="color:var(--muted);text-decoration:none;">Kembali ke Beranda</a>
        </div>

    </div>

    <script>
        function togglePw() {
            const pw = document.getElementById('pw');
            const on = document.getElementById('eye-on');
            const off = document.getElementById('eye-off');
            if (pw.type === 'password') {
                pw.type = 'text';
                on.style.display = 'none';
                off.style.display = 'block';
            } else {
                pw.type = 'password';
                on.style.display = 'block';
                off.style.display = 'none';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            document.getElementById('loginBtn').classList.add('loading');
        });
    </script>

</body>

</html>
