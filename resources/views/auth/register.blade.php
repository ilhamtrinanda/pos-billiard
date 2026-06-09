<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Merchant — POS Billiard</title>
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
            --red: #ef4444;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--black);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /*  NOISE  */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /*  LAYOUT: kiri dekorasi | kanan form  */
        .left-panel {
            display: none;
            position: relative;
            flex: 1;
            background: linear-gradient(160deg, #0a1a10 0%, #080c10 60%);
            border-right: 1px solid var(--border);
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .left-panel {
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 60px;
            }
        }

        .left-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(34, 197, 94, .15), transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .left-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 70% 70% at 50% 50%, black 30%, transparent 80%);
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 56px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .brand-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: var(--text);
        }

        .left-headline {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 36px;
            line-height: 1.15;
            color: var(--text);
            margin-bottom: 16px;
        }

        .left-headline span {
            background: linear-gradient(90deg, #f59e0b, #fbbf24);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .left-sub {
            font-size: 15px;
            font-weight: 300;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 48px;
            max-width: 380px;
        }

        .benefit-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .benefit-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .15);
            border: 1px solid rgba(34, 197, 94, .3);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .benefit-dot svg {
            width: 10px;
            height: 10px;
            color: #4ade80;
        }

        .benefit-text {
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
        }

        .benefit-text strong {
            color: var(--text);
            font-weight: 500;
        }

        .trial-badge {
            margin-top: 48px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(245, 158, 11, .08);
            border: 1px solid rgba(245, 158, 11, .2);
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 13px;
            color: var(--gold2);
            font-weight: 500;
        }

        .trial-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 22px;
            color: var(--gold);
        }

        /*  RIGHT PANEL: FORM  */
        .right-panel {
            flex: 0 0 auto;
            width: 100%;
            max-width: 520px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 32px;
            overflow-y: auto;
        }

        @media (min-width: 1024px) {
            .right-panel {
                padding: 48px 52px;
            }
        }

        .form-top {
            margin-bottom: 32px;
        }

        /* Mobile brand */
        .mobile-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        @media (min-width: 1024px) {
            .mobile-brand {
                display: none;
            }
        }

        .form-top h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 22px;
            color: var(--text);
            margin-bottom: 6px;
        }

        .form-top p {
            font-size: 13px;
            color: var(--muted);
        }

        /* Stepper */
        .stepper {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 28px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
        }

        .step-num {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all .3s;
        }

        .step-num.done {
            background: rgba(34, 197, 94, .2);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, .3);
        }

        .step-num.active {
            background: rgba(245, 158, 11, .2);
            color: var(--gold2);
            border: 1px solid rgba(245, 158, 11, .3);
        }

        .step-num.pending {
            background: rgba(255, 255, 255, .04);
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            transition: color .3s;
        }

        .step-label.active {
            color: var(--gold2);
        }

        .step-label.pending {
            color: var(--muted);
        }

        .step-label.done {
            color: #4ade80;
        }

        .step-line {
            flex: 1;
            height: 1px;
            background: var(--border);
            margin: 0 8px;
        }

        /* Error box */
        .error-box {
            background: rgba(239, 68, 68, .08);
            border: 1px solid rgba(239, 68, 68, .2);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 13px;
            color: #f87171;
            margin-bottom: 18px;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        /* Form sections */
        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
        }

        .section-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 13px;
            color: var(--text);
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .form-label .req {
            color: var(--gold);
            margin-left: 2px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            pointer-events: none;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="tel"],
        textarea {
            width: 100%;
            background: rgba(255, 255, 255, .04);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 11px 14px 11px 38px;
            color: var(--text);
            font-size: 13.5px;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }

        input.no-icon,
        textarea.no-icon {
            padding-left: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 72px;
            padding-top: 10px;
        }

        input:focus,
        textarea:focus {
            border-color: rgba(245, 158, 11, .45);
            background: rgba(245, 158, 11, .03);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, .07);
        }

        input.is-error {
            border-color: rgba(239, 68, 68, .45) !important;
        }

        .field-error {
            font-size: 11px;
            color: #f87171;
            margin-top: 5px;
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
        }

        .pw-toggle:hover {
            color: var(--text);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Agree checkbox */
        .agree-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: rgba(255, 255, 255, .02);
            margin-bottom: 18px;
        }

        .agree-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--gold);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .agree-row label {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
            cursor: pointer;
        }

        .agree-row label a {
            color: var(--gold2);
            text-decoration: none;
        }

        /* Buttons */
        .btn-next {
            width: 100%;
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #080c10;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 13px;
            border: none;
            border-radius: 11px;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(245, 158, 11, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-next:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(245, 158, 11, .35);
        }

        .btn-next:active {
            transform: translateY(0);
        }

        .btn-next.loading {
            opacity: .7;
            pointer-events: none;
        }

        .btn-back {
            width: 100%;
            background: transparent;
            border: 1px solid var(--border);
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            padding: 11px;
            border-radius: 11px;
            cursor: pointer;
            margin-top: 8px;
            transition: all .2s;
        }

        .btn-back:hover {
            border-color: rgba(255, 255, 255, .15);
            color: var(--text);
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 13px;
            border: none;
            border-radius: 11px;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(34, 197, 94, .2);
        }

        .btn-submit:hover {
            opacity: .92;
            transform: translateY(-1px);
        }

        /* Bottom link */
        .form-bottom {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: var(--muted);
        }

        .form-bottom a {
            color: var(--gold2);
            text-decoration: none;
            font-weight: 600;
        }

        .form-bottom a:hover {
            text-decoration: underline;
        }

        /* Summary card (step 2 preview) */
        .summary-card {
            background: rgba(255, 255, 255, .03);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
            border-bottom: 1px solid var(--border);
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-key {
            color: var(--muted);
            font-size: 12px;
        }

        .summary-val {
            color: var(--text);
            font-weight: 600;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="left-panel">
        <div class="left-glow"></div>
        <div class="left-grid"></div>
        <div class="left-content">

            <div class="left-brand">
                <div class="brand-logo">🎱</div>
                <span class="brand-name">POS Billiard</span>
            </div>

            <h2 class="left-headline">
                Kelola meja,<br>
                <span>tingkatkan profit.</span>
            </h2>

            <p class="left-sub">
                Sistem POS modern untuk tempat billiard Anda.
                Daftar gratis dan mulai kelola meja, produk, serta
                kasir dalam hitungan menit.
            </p>

            <div class="benefit-list">
                @foreach ([['Tidak perlu keahlian teknis', 'Setup cepat, langsung bisa digunakan'], ['Multi kasir, satu dashboard', 'Bagi akses ke staf tanpa risiko data bocor'], ['Timer otomatis per meja', 'Tidak perlu hitung manual, sistem yang bekerja'], ['Laporan transaksi lengkap', 'Export CSV untuk keperluan pembukuan Anda']] as $b)
                    <div class="benefit-item">
                        <div class="benefit-dot">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="benefit-text">
                            <strong>{{ $b[0] }}</strong><br>{{ $b[1] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="trial-badge">
                <span class="trial-num">30</span>
                <div>
                    <div style="font-weight:700;font-size:13px;color:var(--gold2);">Hari Trial Gratis</div>
                    <div style="font-size:11px;color:var(--muted);">Daftar langsung aktif</div>
                </div>
            </div>

        </div>
    </div>

    <!-- RIGHT: FORM -->
    <div class="right-panel">

        <!-- Mobile brand -->
        <div class="mobile-brand">
            <div class="brand-logo" style="width:34px;height:34px;border-radius:10px;font-size:18px;"></div>
            <span class="brand-name"
                style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:16px;">POS Billiard</span>
        </div>

        <div class="form-top">
            <h1>Daftar Akun</h1>
            <p>Sudah punya akun? <a href="{{ route('login') }}"
                    style="color:var(--gold2);text-decoration:none;font-weight:600;">Masuk di sini</a></p>
        </div>

        {{-- Error global --}}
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

        {{-- Stepper --}}
        <div class="stepper" id="stepper">
            <div class="step">
                <div class="step-num active" id="snum-1">1</div>
                <span class="step-label active" id="slabel-1">Tempat Usaha</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-num pending" id="snum-2">2</div>
                <span class="step-label pending" id="slabel-2">Akun Admin</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-num pending" id="snum-3">3</div>
                <span class="step-label pending" id="slabel-3">Konfirmasi</span>
            </div>
        </div>

        <form method="POST" action="{{ route('register.post') }}" id="registerForm">
            @csrf

            {{--  STEP 1: Data Tempat Usaha  --}}
            <div class="form-section active" id="step-1">
                <p class="section-heading">Data Tempat Billiard</p>

                <div class="form-group">
                    <label class="form-label">Nama Tempat Billiard <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                        </svg>
                        <input type="text" id="f-merchant" name="merchant_name" value="{{ old('merchant_name') }}"
                            placeholder="cth: Billiard Maju Jaya"
                            class="{{ $errors->has('merchant_name') ? 'is-error' : '' }}" required>
                    </div>
                    @error('merchant_name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">No. Telepon</label>
                        <div class="input-wrap">
                            <svg class="input-icon" style="width:15px;height:15px" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <input type="tel" name="phone" value="{{ old('phone') }}"
                                placeholder="08xx-xxxx-xxxx">
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">Kota / Daerah</label>
                        <div class="input-wrap">
                            <svg class="input-icon" style="width:15px;height:15px" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <input type="text" name="address" value="{{ old('address') }}"
                                placeholder="cth: Padang, Sumbar">
                        </div>
                    </div>
                </div>

                <div style="margin-top:20px;">
                    <button type="button" class="btn-next" onclick="goStep(2)">
                        Lanjut — Data Akun
                        <svg style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            {{--  STEP 2: Akun Admin  --}}
            <div class="form-section" id="step-2">
                <p class="section-heading">Akun Admin Anda</p>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda"
                            class="{{ $errors->has('name') ? 'is-error' : '' }}" required>
                    </div>
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <input type="email" name="email" value="{{ old('email') }}"
                            placeholder="email@merchant.com" class="{{ $errors->has('email') ? 'is-error' : '' }}"
                            required>
                    </div>
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <input type="password" id="pw1" name="password" placeholder="Min. 8 karakter"
                            class="{{ $errors->has('password') ? 'is-error' : '' }}" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('pw1','eye1')">
                            <svg id="eye1" style="width:15px;height:15px" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password <span class="req">*</span></label>
                    <div class="input-wrap">
                        <svg class="input-icon" style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <input type="password" id="pw2" name="password_confirmation"
                            placeholder="Ulangi password" required>
                        <button type="button" class="pw-toggle" onclick="togglePw('pw2','eye2')">
                            <svg id="eye2" style="width:15px;height:15px" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div style="margin-top:20px;display:flex;flex-direction:column;gap:8px;">
                    <button type="button" class="btn-next" onclick="goStep(3)">
                        Lanjut — Konfirmasi
                        <svg style="width:15px;height:15px" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <button type="button" class="btn-back" onclick="goStep(1)">← Kembali</button>
                </div>
            </div>

            {{--  STEP 3: Konfirmasi  --}}
            <div class="form-section" id="step-3">
                <p class="section-heading">Konfirmasi Pendaftaran</p>

                <div class="summary-card" id="summary-box">
                    <div class="summary-row">
                        <span class="summary-key">Nama Tempat</span>
                        <span class="summary-val" id="s-merchant">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Telepon</span>
                        <span class="summary-val" id="s-phone">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Lokasi</span>
                        <span class="summary-val" id="s-address">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Nama Admin</span>
                        <span class="summary-val" id="s-name">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Email</span>
                        <span class="summary-val" id="s-email">—</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-key">Trial</span>
                        <span class="summary-val" style="color:#4ade80;">30 Hari Gratis</span>
                    </div>
                </div>

                <div class="agree-row">
                    <input type="checkbox" name="agree" id="cb-agree" value="1">
                    <label for="cb-agree">
                        Saya setuju dengan
                        <a href="#">Syarat & Ketentuan</a> dan
                        <a href="#">Kebijakan Privasi</a>
                        POS Billiard.
                    </label>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    Buat Akun Sekarang
                </button>

                <button type="button" class="btn-back" onclick="goStep(2)">← Kembali</button>
            </div>

        </form>

        <div class="form-bottom">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk sekarang</a>
        </div>

    </div>

    <script>
        let currentStep = {{ $errors->any() ? 1 : 1 }};

        // Jika ada error dari server, langkah ke step yang relevan
        @if ($errors->has('merchant_name'))
            currentStep = 1;
        @elseif ($errors->hasAny(['name', 'email', 'password']))
            currentStep = 2;
        @endif

        window.addEventListener('DOMContentLoaded', () => {
            if (currentStep > 1) goStep(currentStep, true);
        });

        function goStep(n, skipValidate = false) {
            // Validasi client-side sebelum lanjut
            if (!skipValidate && n > currentStep) {
                if (currentStep === 1 && !validateStep1()) return;
                if (currentStep === 2 && !validateStep2()) return;
            }

            // Update summary di step 3
            if (n === 3) fillSummary();

            document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
            document.getElementById('step-' + n).classList.add('active');

            // Update stepper UI
            for (let i = 1; i <= 3; i++) {
                const num = document.getElementById('snum-' + i);
                const label = document.getElementById('slabel-' + i);
                if (i < n) {
                    num.className = 'step-num done';
                    num.innerHTML = '';
                    label.className = 'step-label done';
                } else if (i === n) {
                    num.className = 'step-num active';
                    num.textContent = i;
                    label.className = 'step-label active';
                } else {
                    num.className = 'step-num pending';
                    num.textContent = i;
                    label.className = 'step-label pending';
                }
            }

            currentStep = n;
        }

        function validateStep1() {
            const m = document.getElementById('f-merchant').value.trim();
            if (!m) {
                showFieldError('f-merchant', 'Nama tempat billiard wajib diisi.');
                return false;
            }
            clearFieldError('f-merchant');
            return true;
        }

        function validateStep2() {
            let ok = true;
            const name = document.querySelector('input[name="name"]').value.trim();
            const email = document.querySelector('input[name="email"]').value.trim();
            const pw = document.getElementById('pw1').value;
            const pw2 = document.getElementById('pw2').value;

            if (!name) {
                showFieldError('f-name', 'Nama wajib diisi.');
                ok = false;
            } else clearFieldError('f-name');

            if (!email || !email.includes('@')) {
                showFieldError('f-email', 'Email tidak valid.');
                ok = false;
            } else clearFieldError('f-email');

            if (pw.length < 8) {
                showFieldError('f-pw', 'Password min. 8 karakter.');
                ok = false;
            } else clearFieldError('f-pw');

            if (pw !== pw2) {
                showFieldError('f-pw2', 'Password tidak cocok.');
                ok = false;
            } else clearFieldError('f-pw2');

            return ok;
        }

        function showFieldError(id, msg) {
            // Cukup alert simpel — atau bisa extend dengan inline error
        }

        function clearFieldError(id) {}

        function fillSummary() {
            const get = n => document.querySelector(`input[name="${n}"]`)?.value.trim() || '—';
            document.getElementById('s-merchant').textContent = get('merchant_name');
            document.getElementById('s-phone').textContent = get('phone') || '—';
            document.getElementById('s-address').textContent = get('address') || '—';
            document.getElementById('s-name').textContent = get('name');
            document.getElementById('s-email').textContent = get('email');
        }

        function togglePw(inputId, iconId) {
            const inp = document.getElementById(inputId);
            inp.type = inp.type === 'password' ? 'text' : 'password';
        }

        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.textContent = 'Memproses...';
            btn.disabled = true;
        });
    </script>

</body>

</html>
