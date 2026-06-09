<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Billiard — Sistem Manajemen Meja Modern</title>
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
            --border: rgba(255, 255, 255, .07);
            --text: #e8edf2;
            --muted: #566270;
            --gold: #f59e0b;
            --gold2: #fbbf24;
            --green: #22c55e;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--black);
            color: var(--text);
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /*  NAV  */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 90;
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(8, 12, 16, .88);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .nav-logo {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .nav-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 16px;
            color: var(--text);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            list-style: none;
            margin-right: 20px;
        }

        .nav-links a {
            font-size: 13px;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .btn-nav-login {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            border: 1px solid var(--border);
            padding: 8px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-nav-login:hover {
            border-color: rgba(255, 255, 255, .18);
        }

        .btn-nav-register {
            font-size: 13px;
            font-weight: 700;
            color: #080c10;
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            padding: 8px 18px;
            border-radius: 10px;
            text-decoration: none;
            transition: opacity .2s;
            box-shadow: 0 2px 12px rgba(245, 158, 11, .25);
        }

        .btn-nav-register:hover {
            opacity: .88;
        }

        @media (max-width: 768px) {
            nav {
                padding: 0 20px;
            }

            .nav-links {
                display: none;
            }
        }

        /*  HERO  */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 120px 24px 80px;
            overflow: hidden;
        }

        .hero-glow {
            position: absolute;
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            width: 900px;
            height: 600px;
            background: radial-gradient(ellipse at center,
                    rgba(245, 158, 11, .12) 0%,
                    rgba(34, 197, 94, .06) 40%,
                    transparent 70%);
            pointer-events: none;
        }

        .hero-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, .025) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .025) 1px, transparent 1px);
            background-size: 64px 64px;
            pointer-events: none;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 40%, black 40%, transparent 80%);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(245, 158, 11, .1);
            border: 1px solid rgba(245, 158, 11, .25);
            border-radius: 999px;
            padding: 6px 18px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gold2);
            margin-bottom: 28px;
            animation: fadeUp .6s ease both;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: .5;
                transform: scale(1.5);
            }
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(36px, 6vw, 72px);
            line-height: 1.08;
            letter-spacing: -.02em;
            color: var(--text);
            margin-bottom: 20px;
            animation: fadeUp .6s .1s ease both;
        }

        .hero h1 span {
            background: linear-gradient(90deg, #f59e0b, #fbbf24, #f59e0b);
            background-size: 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }

        @keyframes shimmer {
            to {
                background-position: 200% center;
            }
        }

        .hero-sub {
            max-width: 540px;
            font-size: 17px;
            font-weight: 300;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 36px;
            animation: fadeUp .6s .2s ease both;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 56px;
            animation: fadeUp .6s .3s ease both;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #080c10;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 14px 30px;
            border-radius: 12px;
            text-decoration: none;
            transition: all .25s;
            box-shadow: 0 4px 24px rgba(245, 158, 11, .3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(245, 158, 11, .45);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, .05);
            border: 1px solid var(--border);
            color: var(--text);
            font-size: 14px;
            font-weight: 500;
            padding: 14px 30px;
            border-radius: 12px;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, .09);
        }

        /* Trust indicators */
        .trust-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
            animation: fadeUp .6s .4s ease both;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
        }

        .trust-check {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .15);
            border: 1px solid rgba(34, 197, 94, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .trust-check svg {
            width: 9px;
            height: 9px;
            color: #4ade80;
        }

        /*  VIDEO  */
        .video-section {
            padding: 0 24px 100px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            max-width: 900px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 0 0 1px rgba(245, 158, 11, .06), 0 40px 80px rgba(0, 0, 0, .6);
        }

        .video-bar {
            background: #141920;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .video-dots {
            display: flex;
            gap: 6px;
        }

        .video-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .dot-r {
            background: #ff5f57;
        }

        .dot-y {
            background: #ffbd2e;
        }

        .dot-g {
            background: #28c840;
        }

        .video-url-bar {
            flex: 1;
            background: rgba(255, 255, 255, .04);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 5px 12px;
            font-size: 11px;
            color: var(--muted);
            font-family: monospace;
        }

        .video-container {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            background: #0a0f14;
        }

        .video-container iframe,
        .video-container video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }

        .video-placeholder {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0f14, #0e1318);
            gap: 16px;
        }

        .play-ring {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 2px solid rgba(245, 158, 11, .4);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .play-ring::before {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 1px solid rgba(245, 158, 11, .12);
            animation: ring-pulse 2.5s ease-in-out infinite;
        }

        @keyframes ring-pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.18);
                opacity: 0;
            }
        }

        .play-icon {
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 12px 0 12px 22px;
            border-color: transparent transparent transparent var(--gold);
            margin-left: 4px;
        }

        .placeholder-text {
            font-size: 13px;
            color: var(--muted);
            text-align: center;
            line-height: 1.6;
        }

        /* Video guide */
        /*  FEATURES  */
        .section {
            padding: 80px 24px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .section-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: .12em;
            margin-bottom: 10px;
            text-align: center;
        }

        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(26px, 4vw, 42px);
            text-align: center;
            color: var(--text);
            margin-bottom: 12px;
            line-height: 1.15;
        }

        .section-sub {
            text-align: center;
            color: var(--muted);
            font-size: 15px;
            font-weight: 300;
            max-width: 500px;
            margin: 0 auto 52px;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 14px;
        }

        .feature-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            transition: all .25s;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0;
            transition: opacity .25s;
        }

        .feature-card:hover {
            border-color: rgba(245, 158, 11, .2);
            transform: translateY(-3px);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            font-size: 18px;
        }

        .feature-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            margin-bottom: 7px;
        }

        .feature-desc {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.65;
        }

        /*  HOW IT WORKS  */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        .step-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 24px;
            text-align: center;
            position: relative;
        }

        .step-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 42px;
            color: rgba(245, 158, 11, .15);
            line-height: 1;
            margin-bottom: 14px;
        }

        .step-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .step-desc {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
        }

        /*  PRICING / TRIAL  */
        .trial-section {
            padding: 0 24px 80px;
        }

        .trial-card {
            max-width: 680px;
            margin: 0 auto;
            background: var(--card);
            border: 1px solid rgba(245, 158, 11, .15);
            border-radius: 24px;
            padding: 52px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .trial-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ca8a04, #f59e0b, #fbbf24, #f59e0b, #ca8a04);
            background-size: 200%;
            animation: shimmer 3s linear infinite;
        }

        .trial-badge-large {
            display: inline-flex;
            align-items: baseline;
            gap: 6px;
            margin-bottom: 20px;
        }

        .trial-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 64px;
            color: var(--gold);
            line-height: 1;
        }

        .trial-unit {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 18px;
            color: var(--gold2);
        }

        .trial-card h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: clamp(22px, 3vw, 32px);
            color: var(--text);
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .trial-card p {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .trial-features {
            display: flex;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .trial-feat {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            color: var(--muted);
        }

        .trial-feat-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: rgba(34, 197, 94, .15);
            border: 1px solid rgba(34, 197, 94, .25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .trial-feat-dot svg {
            width: 8px;
            height: 8px;
            color: #4ade80;
        }

        /*  FAQ  */
        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 720px;
            margin: 0 auto;
        }

        .faq-item {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }

        .faq-q {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            background: none;
            border: none;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            gap: 12px;
        }

        .faq-q svg {
            flex-shrink: 0;
            transition: transform .25s;
            color: var(--muted);
        }

        .faq-item.open .faq-q svg {
            transform: rotate(180deg);
            color: var(--gold);
        }

        .faq-a {
            max-height: 0;
            overflow: hidden;
            transition: max-height .3s ease, padding .3s ease;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.7;
            padding: 0 22px;
        }

        .faq-item.open .faq-a {
            max-height: 200px;
            padding: 0 22px 18px;
        }

        /*  FOOTER  */
        .footer {
            border-top: 1px solid var(--border);
            padding: 32px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--muted);
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer a {
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .footer a:hover {
            color: var(--text);
        }

        /*  ANIMATIONS  */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .6s ease, transform .6s ease;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

    <!--  NAVBAR  -->
    <nav>
        <a href="#" class="nav-brand">
            <div class="nav-logo">🎱</div>
            <span class="nav-name">POS Billiard</span>
        </a>
        <ul class="nav-links">
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#cara-kerja"> Cara Kerja</a></li>
            <li><a href="#demo"> Demo</a></li>
            <li><a href="#faq"> FAQ</a></li>
        </ul>
        <div class="nav-right">
            <a href="{{ route('login') }}" class="btn-nav-login">Masuk</a>
            <a href="{{ route('register') }}" class="btn-nav-register"> Daftar</a>
        </div>
    </nav>


    <!--  HERO  -->
    <section class="hero">
        <div class="hero-glow"></div>
        <div class="hero-grid"></div>

        <div class="hero-badge">
            <span class="badge-dot"></span>
            Trial 30 Hari — Tanpa Biaya
        </div>

        <h1>
            Sistem POS Billiard<br>
            <span>yang Fungsional dan Siap Digunakan</span>
        </h1>

        <p class="hero-sub">
            Kelola meja, timer, produk, dan kasir dari satu dashboard.
            Dirancang khusus untuk tempat billiard — setup cepat,
            langsung bisa dipakai.
        </p>

        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-primary">Daftar Gratis Sekarang</a>
            <a href="#demo" class="btn-ghost">▶ Lihat Demo</a>
        </div>

        <div class="trust-row">
            @foreach (['Cocok untuk semua pengguna', 'Langsung siap digunakan', '30 hari trial gratis'] as $t)
                <div class="trust-item">
                    <div class="trust-check">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <span>{{ $t }}</span>
                </div>
            @endforeach
        </div>
    </section>


    <!--  VIDEO  -->
    <div id="demo" class="video-section reveal">
        <div class="video-wrapper">
            <div class="video-bar">
                <div class="video-dots">
                    <span class="dot-r"></span><span class="dot-y"></span><span class="dot-g"></span>
                </div>
                <div class="video-url-bar">pos-billiard.com/demo</div>
            </div>
            <div class="video-container">

                <video autoplay muted loop playsinline controls>
                    <source src="{{ asset('storage/videos/demo.mp4') }}" type="video/mp4">
                </video>

            </div>
        </div>



        <!--  FITUR  -->
        <section id="fitur" class="section">
            <p class="section-label reveal">Mengapa POS Billiard?</p>
            <h2 class="section-title reveal">Dirancang sesuai kebutuhan<br>operasional billiard</h2>
            <p class="section-sub reveal">Dirancang sesuai kebutuhan billiard dan fokus untuk pengelolaan billiard.</p>

            <div class="features-grid">
                @php
                    $features = [
                        [
                            'bg' => 'rgba(34,197,94,.12)',
                            'icon' => '⏱️',
                            'color' => '#22c55e',
                            'title' => 'Timer Real-Time per Meja',
                            'desc' =>
                                'Countdown otomatis, peringatan warna saat waktu mendekati habis. Tidak ada meja lupa dimatikan.',
                        ],
                        [
                            'bg' => 'rgba(245,158,11,.12)',
                            'icon' => '🛒',
                            'color' => '#f59e0b',
                            'title' => 'POS Produk Terintegrasi',
                            'desc' =>
                                'Tambah pesanan minuman & makanan langsung dari layar meja aktif. Stok terpotong otomatis.',
                        ],
                        [
                            'bg' => 'rgba(59,130,246,.12)',
                            'icon' => '📊',
                            'color' => '#60a5fa',
                            'title' => 'Laporan & Export CSV',
                            'desc' =>
                                'Rekap pendapatan harian hingga bulanan. Export data untuk keperluan pembukuan Anda.',
                        ],
                        [
                            'bg' => 'rgba(168,85,247,.12)',
                            'icon' => '👥',
                            'color' => '#a78bfa',
                            'title' => 'Manajemen Kasir',
                            'desc' =>
                                'Buat akun kasir terpisah. Mereka hanya bisa akses fitur operasional, data bisnis tetap aman.',
                        ],
                        [
                            'bg' => 'rgba(239,68,68,.12)',
                            'icon' => '🔌',
                            'color' => '#f87171',
                            'title' => 'Kontrol Arduino',
                            'desc' =>
                                'Nyalakan dan matikan lampu meja secara otomatis via Web Serial API langsung dari browser.',
                        ],
                        [
                            'bg' => 'rgba(20,184,166,.12)',
                            'icon' => '🖨️',
                            'color' => '#2dd4bf',
                            'title' => 'Cetak Struk',
                            'desc' =>
                                'Struk transaksi bisa langsung dicetak setelah pembayaran. Profesional di mata pelanggan.',
                        ],
                    ];
                @endphp

                @foreach ($features as $i => $f)
                    <div class="feature-card reveal" style="transition-delay:{{ $i * 0.06 }}s">
                        <div class="feature-icon" style="background:{{ $f['bg'] }};">
                            <span style="font-size:18px;">{{ $f['icon'] }}</span>
                        </div>
                        <div class="feature-title">{{ $f['title'] }}</div>
                        <div class="feature-desc">{{ $f['desc'] }}</div>
                    </div>
                @endforeach
            </div>
        </section>


        <!--  CARA KERJA  -->
        <section id="cara-kerja" style="padding:0 24px 80px;">
            <div style="max-width:1100px;margin:0 auto;">
                <p class="section-label reveal">Mudah & Cepat</p>
                <h2 class="section-title reveal">Mulai dalam 3 langkah</h2>
                <p class="section-sub reveal">Tidak perlu instalasi server, tidak perlu keahlian teknis.</p>

                <div class="steps-grid reveal">
                    @foreach ([['1', '📝 Daftar Akun', 'Isi data tempat billiard dan buat akun admin. Selesai dalam 2 menit.'], ['2', '🎱 Tambah Meja & Produk', 'Daftarkan meja beserta harga per jam dan produk yang dijual.'], ['3', '💳 Mulai Operasional', 'Aktifkan meja, pantau timer, catat pesanan, proses pembayaran.']] as $s)
                        <div class="step-card">
                            <div class="step-number">{{ $s[0] }}</div>
                            <div class="step-title">{{ $s[1] }}</div>
                            <div class="step-desc">{{ $s[2] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>


        <!--  TRIAL  -->
        <section class="trial-section">
            <div class="trial-card reveal">
                <div class="trial-badge-large">
                    <span class="trial-num">30</span>
                    <span class="trial-unit">Hari</span>
                </div>
                <h2>Trial Gratis, Tanpa Risiko</h2>
                <p>Coba semua fitur selama 30 hari. Tidak ada yang perlu diinstal — langsung jalan dari browser.</p>

                <div class="trial-features">
                    @foreach (['Semua fitur aktif', 'Unlimited kasir', 'Data aman & terpisah', 'Bantuan via WhatsApp'] as $f)
                        <div class="trial-feat">
                            <div class="trial-feat-dot">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span>{{ $f }}</span>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('register') }}" class="btn-primary"
                    style="display:inline-block;font-size:15px;padding:15px 36px;">
                    Mulai Trial Gratis
                </a>
                <p style="margin-top:14px;font-size:12px;color:var(--muted);">Sudah punya akun? <a
                        href="{{ route('login') }}" style="color:var(--gold2);text-decoration:none;">Masuk di
                        sini</a></p>
            </div>
        </section>


        <!--  FAQ  -->
        <section id="faq" style="padding:0 24px 80px;">
            <div style="max-width:720px;margin:0 auto;">
                <p class="section-label reveal">FAQ</p>
                <h2 class="section-title reveal" style="margin-bottom:36px;">Pertanyaan Umum</h2>

                <div class="faq-list reveal">
                    @php
                        $faqs = [
                            [
                                'Apakah benar-benar gratis 30 hari?',
                                'Ya, benar-benar gratis. Tidak ada biaya tersembunyi untuk mendaftar.',
                            ],
                            [
                                'Apakah data saya aman?',
                                'Setiap merchant memiliki data yang sepenuhnya terpisah. Admin di merchant lain tidak bisa mengakses data Anda.',
                            ],
                            [
                                'Berapa banyak kasir yang bisa dibuat?',
                                'Tidak ada batasan jumlah kasir selama masa trial. Anda bisa buat sebanyak yang dibutuhkan.',
                            ],
                            [
                                'Apakah bisa digunakan di HP?',
                                'Bisa. Tampilan responsif dan bisa diakses dari browser di smartphone, tablet, maupun laptop.',
                            ],
                            [
                                'Apa yang terjadi setelah 30 hari trial?',
                                'Kami akan menghubungi Anda untuk melanjutkan langganan. Jika tidak ingin lanjut, data Anda tetap aman selama 30 hari setelahnya.',
                            ],
                        ];
                    @endphp

                    @foreach ($faqs as $i => $faq)
                        <div class="faq-item" id="faq-{{ $i }}">
                            <button class="faq-q" onclick="toggleFaq({{ $i }})">
                                <span>{{ $faq[0] }}</span>
                                <svg style="width:16px;height:16px" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="faq-a">{{ $faq[1] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>


        <!--  FOOTER  -->
        <footer class="footer">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="nav-logo" style="width:28px;height:28px;border-radius:8px;font-size:14px;">🎱</div>
                <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text);">POS
                    Billiard</span>
            </div>
            <div style="display:flex;gap:20px;">
                <a href="#">Syarat & Ketentuan</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="{{ route('login') }}">→ Masuk</a>
            </div>
            <div>🎱 © {{ date('Y') }} POS Billiard · Dibuat dengan Laravel 13</div>
        </footer>


        <script>
            // FAQ accordion
            function toggleFaq(i) {
                const item = document.getElementById('faq-' + i);
                const isOpen = item.classList.contains('open');
                document.querySelectorAll('.faq-item').forEach(f => f.classList.remove('open'));
                if (!isOpen) item.classList.add('open');
            }

            // Scroll reveal
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('visible');
                        observer.unobserve(e.target);
                    }
                });
            }, {
                threshold: 0.08
            });

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        </script>

</body>

</html>
