<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <script>
        (function() {
            const t = localStorage.getItem('pos-theme') || 'dark';
            if (t === 'light') document.documentElement.classList.add('light');
        })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Meja — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
    <style>
        .meja-card {
            border-radius: 20px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
        }

        .meja-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, .3);
        }

        .meja-aktif {
            background: linear-gradient(135deg, #16a34a, #22c55e);
        }

        .meja-nonaktif {
            background: linear-gradient(135deg, #374151, #4b5563);
        }

        .meja-habis {
            background: linear-gradient(135deg, #dc2626, #ef4444);
        }

        .pos-left {
            border-right: 1px solid var(--border-base);
            height: 420px;
            display: flex;
            flex-direction: column;
            padding: 16px;
        }

        .pos-right {
            height: 420px;
            display: flex;
            flex-direction: column;
            padding: 16px;
        }

        .pos-scroll {
            flex: 1;
            overflow-y: auto;
            padding-right: 4px;
        }

        .barang-card {
            border: 1px solid var(--border-base);
            border-radius: 12px;
            padding: 10px 8px;
            cursor: pointer;
            transition: all .18s;
            text-align: center;
            background: var(--bg-card);
        }

        .barang-card:hover {
            border-color: rgba(245, 158, 11, .5);
            background: rgba(245, 158, 11, .08);
            transform: translateY(-2px);
        }

        .barang-card.habis {
            opacity: .4;
            cursor: not-allowed;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-base);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .btn-qty {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: none;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .btn-qty-minus {
            background: rgba(239, 68, 68, .2);
            color: #f87171;
        }

        .btn-qty-plus {
            background: rgba(34, 197, 94, .2);
            color: #4ade80;
        }

        .btn-green {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            font-weight: 700;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: .875rem;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-bottom: 8px;
            transition: opacity .2s;
        }

        .btn-green:hover {
            opacity: .9;
        }

        .btn-yellow {
            background: linear-gradient(135deg, #ca8a04, #eab308);
            color: #0d1117;
            font-weight: 700;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: .875rem;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-bottom: 8px;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-base);
            color: var(--text-secondary);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: .875rem;
            cursor: pointer;
            width: 100%;
            transition: all .2s;
        }

        .btn-outline:hover {
            border-color: rgba(239, 68, 68, .4);
            color: #f87171;
            background: rgba(239, 68, 68, .08);
        }

        .btn-gold-sm {
            background: var(--gold-500);
            color: #0d1117;
            font-weight: 700;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: .8rem;
            border: none;
            cursor: pointer;
        }

        .modal-box {
            max-width: 880px;
        }

        .modal-sm {
            max-width: 400px;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-base);
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border-base);
        }

        .arduino-connected {
            background: rgba(34, 197, 94, .15);
            border: 1px solid rgba(34, 197, 94, .3);
            color: #16a34a;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .arduino-disconnected {
            background: rgba(239, 68, 68, .15);
            border: 1px solid rgba(239, 68, 68, .3);
            color: #dc2626;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        html.light .arduino-connected {
            color: #15803d;
        }

        html.light .arduino-disconnected {
            color: #b91c1c;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-green {
            background: #16a34a;
            animation: pulse-green 1.5s infinite;
        }

        .dot-red {
            background: #dc2626;
        }

        @keyframes pulse-green {

            0%,
            100% {
                box-shadow: 0 0 4px #16a34a
            }

            50% {
                box-shadow: 0 0 10px #16a34a
            }
        }

        html.light .cart-item .text-gray-400 {
            color: #475569 !important;
        }

        /* Fix select font color di dark/light mode */
        .input-field {
            color: var(--text-primary);
            font-family: 'Inter', 'DM Sans', sans-serif;
        }

        .input-field option {
            background: #1a2230;
            color: #e8edf2;
            font-family: 'Inter', 'DM Sans', sans-serif;
        }

        html.light .input-field {
            color: #0f172a;
            background: #f8fafc;
        }

        html.light .input-field option {
            background: #ffffff;
            color: #0f172a;
        }

        /* Label di modal */
        .modal-body label {
            font-family: 'Inter', 'DM Sans', sans-serif;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        body: ['Inter', 'sans-serif']
                    },
                    colors: {
                        gold: {
                            400: '#fbbf24',
                            500: '#f59e0b'
                        }
                    }
                }
            }
        }
    </script>
</head>

<body x-data="{ sidebarOpen: false }">

    @include('partials.sidebar', ['activePage' => 'meja'])

    <div class="main-content">
        {{-- TOPBAR --}}
        <div class="topbar px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen=!sidebarOpen"
                    class="md:hidden p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div>
                    <h1 class="text-white font-display font-bold text-lg">Manajemen Meja</h1>
                    <p class="text-gray-500 text-xs">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div id="arduino-status" class="arduino-disconnected">
                    <span class="status-dot dot-red" id="status-dot"></span>
                    <span id="status-text">Terputus</span>
                </div>
                @include('partials.theme-toggle')
                <button onclick="demoConnect()" id="connect-btn" class="btn-gold-sm flex items-center gap-1.5">🔌
                    Hubungkan Arduino</button>
                <a href="{{ route('meja.kelola') }}"
                    class="flex items-center gap-1.5 text-sm text-gray-400 hover:text-yellow-400 border border-white/10 hover:border-yellow-500/40 px-3 py-2 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4" />
                    </svg>
                    Kelola Meja
                </a>
            </div>
        </div>

        {{-- KONTEN --}}
        <div class="p-4 sm:p-6">
            @if ($mejas->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="grid-meja">
                    @foreach ($mejas as $meja)
                        @if ($meja['status'] === 'occupied')
                            <div id="col-meja-{{ $meja['id'] }}">
                                <div class="meja-card meja-aktif meja-card-el p-5" data-table="{{ $meja['id'] }}"
                                    data-tanggal="{{ $meja['tanggal'] }}" data-mulai="{{ $meja['iso_mulai'] }}"
                                    data-selesai="{{ $meja['iso_selesai'] }}"
                                    data-biaya-meja="{{ $meja['biaya_meja'] }}" data-belanja="{{ $meja['belanja'] }}"
                                    onclick="bukaModalPOS({{ $meja['id'] }}, {{ $meja['id_transaksi'] ?? 0 }})">
                                    <svg viewBox="0 0 500 200"
                                        style="position:absolute;bottom:0;left:0;width:100%;opacity:.12;pointer-events:none;">
                                        <path fill="#fff" d="M0,160 C150,220 350,80 500,150 L500,200 L0,200 Z" />
                                    </svg>
                                    <div class="relative">
                                        <div class="flex items-start justify-between mb-3">
                                            <div>
                                                <p class="text-white/60 text-xs font-medium status-label">Aktif</p>
                                                <h2 class="text-white font-display font-bold text-xl mt-0.5">
                                                    {{ $meja['name'] }}</h2>
                                            </div>
                                            <svg class="w-10 h-10 text-white/80" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M3 5a1 1 0 011-1h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V5" />
                                                <path d="M7 20h10" />
                                            </svg>
                                        </div>
                                        <div class="space-y-1.5">
                                            <div class="flex justify-between items-center">
                                                <span class="text-white/60 text-xs">🎱 Meja
                                                    ({{ $meja['lama_text'] }})
                                                </span>
                                                <span class="text-white text-xs font-semibold">Rp
                                                    {{ number_format($meja['biaya_meja'], 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-white/60 text-xs">🛒 Belanja</span>
                                                <span class="text-white text-xs font-semibold"
                                                    id="card-belanja-{{ $meja['id'] }}">Rp
                                                    {{ number_format($meja['belanja'], 0, ',', '.') }}</span>
                                            </div>
                                            <div style="border-top:1px solid rgba(255,255,255,.2);margin:6px 0;"></div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-white/80 text-xs font-bold">Total Tagihan</span>
                                                <span class="text-white text-xs font-bold"
                                                    id="card-total-{{ $meja['id'] }}">Rp
                                                    {{ number_format($meja['total_tagihan'], 0, ',', '.') }}</span>
                                            </div>
                                            <div class="flex justify-end mt-1">
                                                <span class="text-white/70 text-xs countdown-card"
                                                    data-id="{{ $meja['id'] }}"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div id="col-meja-{{ $meja['id'] }}">
                                <div class="meja-card meja-nonaktif p-5" data-table-nonaktif="{{ $meja['id'] }}"
                                    onclick="bukaModalAktifkan({{ $meja['id'] }}, '{{ $meja['name'] }}')">
                                    <svg viewBox="0 0 500 200"
                                        style="position:absolute;bottom:0;left:0;width:100%;opacity:.12;pointer-events:none;">
                                        <path fill="#fff" d="M0,160 C150,220 350,80 500,150 L500,200 L0,200 Z" />
                                    </svg>
                                    <div class="relative">
                                        <div class="flex items-start justify-between mb-3">
                                            <div>
                                                <p class="text-white/60 text-xs font-medium">
                                                    {{ $meja['status'] === 'maintenance' ? 'Maintenance' : 'Tidak Aktif' }}
                                                </p>
                                                <h2 class="text-white font-display font-bold text-xl mt-0.5">
                                                    {{ $meja['name'] }}</h2>
                                            </div>
                                            <svg class="w-10 h-10 text-white/60" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M8 4h12a1 1 0 011 1v10a1 1 0 01-1 1m-4 0H4a1 1 0 01-1-1V5a1 1 0 011-1" />
                                                <path d="M7 20h10M9 16v4M15 16v4M3 3l18 18" />
                                            </svg>
                                        </div>
                                        <div class="flex justify-between items-center mt-4">
                                            <span class="text-white/60 text-xs">Klik untuk aktifkan</span>
                                            <span class="text-xs font-semibold"
                                                style="background:rgba(255,255,255,.15);padding:3px 10px;border-radius:999px;color:#fff;">
                                                Rp {{ number_format($meja['price_per_hour'], 0, ',', '.') }}/jam
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <svg class="w-16 h-16 text-gray-700 mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <p class="text-gray-400 text-lg font-display font-semibold mb-2">Belum ada meja</p>
                    <p class="text-gray-600 text-sm mb-5">Tambahkan meja terlebih dahulu sebelum memulai sesi.</p>
                    <a href="{{ route('meja.kelola') }}"
                        class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-400 text-gray-900 font-bold text-sm px-5 py-2.5 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Meja Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- ===== MODAL AKTIFKAN ===== --}}
    <div id="modal-aktifkan" class="modal-overlay" style="display:none;">
        <div class="modal-box modal-sm">
            <div class="modal-header flex items-center justify-between">
                <h3 class="text-white font-display font-bold text-base" id="aktifkan-title">Aktifkan Meja</h3>
                <button onclick="tutupModal('modal-aktifkan')" class="text-gray-500 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5 space-y-4">
                <div>
                    <label class="block text-xs text-gray-400 font-medium mb-1.5">Lama Bermain</label>
                    <select id="lama-aktifkan" class="input-field">
                        <option value="60">1 Jam</option>
                        <option value="120">2 Jam</option>
                        <option value="180">3 Jam</option>
                        <option value="240">4 Jam</option>
                        <option value="300">5 Jam</option>
                        <option value="360">6 Jam</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer flex gap-3">
                <button onclick="tutupModal('modal-aktifkan')" class="btn-outline flex-1">Batal</button>
                <button onclick="ajaxAktifkan()" class="btn-green flex-1" style="margin-bottom:0;">✅ Ya,
                    Aktifkan</button>
            </div>
        </div>
    </div>

    {{-- ===== MODAL POS ===== --}}
    <div id="modal-pos" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <div class="modal-header" style="background:linear-gradient(135deg,#16a34a,#22c55e);">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-display font-bold text-base" id="pos-title">🎱 Meja</h3>
                        <p class="text-white/70 text-xs mt-0.5">
                            Mulai: <span id="pos-mulai">-</span> &nbsp;|&nbsp;
                            Selesai: <span id="pos-selesai">-</span> &nbsp;|&nbsp;
                            Sisa: <span id="pos-countdown" class="font-bold text-white"></span>
                        </p>
                    </div>
                    <button onclick="tutupModal('modal-pos')" class="text-white/70 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            <div class="modal-body">
                <div style="display:flex;height:420px;">
                    {{-- KIRI: Katalog --}}
                    <div class="pos-left" style="flex:1.4;">
                        <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-2">Pilih Barang</p>
                        <input type="text" id="search-barang" placeholder="🔍 Cari barang..."
                            class="input-field mb-3" style="padding:8px 12px;font-size:.8rem;"
                            oninput="filterBarang()" />
                        <div class="pos-scroll">
                            @if ($barang->count() > 0)
                                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;"
                                    id="grid-barang">
                                    @foreach ($barang as $b)
                                        <div class="barang-wrapper" data-nama="{{ strtolower($b->name) }}"
                                            data-barang-id="{{ $b->id }}">
                                            <div class="barang-card {{ $b->stock <= 0 ? 'habis' : '' }}"
                                                @if ($b->stock > 0) onclick="addToCart({{ $b->id }})" @endif>
                                                <div
                                                    style="font-weight:700;font-size:11px;color:#e5e5e5;margin-bottom:3px;line-height:1.3;">
                                                    {{ $b->name }}</div>
                                                <div style="font-size:11px;color:#4ade80;font-weight:700;">Rp
                                                    {{ number_format($b->price, 0, ',', '.') }}</div>
                                                <div class="stok-label" data-barang-id="{{ $b->id }}"
                                                    data-stock="{{ $b->stock }}"
                                                    style="font-size:10px;color:#6b7280;margin-top:2px;">
                                                    @if ($b->stock <= 0)
                                                        <span style="color:#f87171;">Habis</span>
                                                    @else
                                                        Stok: {{ $b->stock }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div style="text-align:center;color:#6b7280;padding:40px 0;font-size:13px;">Belum ada
                                    produk.</div>
                            @endif
                        </div>
                    </div>
                    {{-- KANAN: Cart --}}
                    <div class="pos-right" style="flex:1;min-width:0;">
                        <p class="text-gray-500 text-xs font-semibold uppercase tracking-widest mb-2">Pesanan</p>
                        <div class="pos-scroll" id="cart-container">
                            <div style="text-align:center;color:#6b7280;padding:32px 0;font-size:13px;">Belum ada
                                pesanan.<br>Pilih barang di kiri.</div>
                        </div>
                        <div style="padding-top:12px;border-top:1px solid rgba(255,255,255,.08);">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-gray-400 text-sm font-semibold">Total Belanja</span>
                                <span id="cart-total" style="font-size:18px;font-weight:800;color:#4ade80;">Rp
                                    0</span>
                            </div>
                            <select id="metode-bayar" class="input-field mb-2"
                                style="padding:8px 12px;font-size:.8rem;">
                                <option value="0">💵 Tunai (Cash)</option>
                                <option value="1">📱 QRIS</option>
                                <option value="2">🏦 Transfer Bank</option>
                            </select>
                            <button onclick="simpanPesanan()" class="btn-green"
                                style="font-size:.8rem;padding:9px;">💾 Simpan Pesanan</button>
                            <button onclick="bukaKonfirmasiBayar()" class="btn-green"
                                style="background:linear-gradient(135deg,#16a34a,#22c55e);font-size:.8rem;padding:9px;">💳
                                Bayar & Selesai</button>
                            <button onclick="bukaTambahWaktu()" class="btn-yellow"
                                style="font-size:.8rem;padding:9px;">⏱️ Tambah Waktu</button>
                            <button onclick="konfirmasiMatikan()" class="btn-outline"
                                style="font-size:.8rem;padding:9px;">⏹ Matikan Tanpa Bayar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH WAKTU ===== --}}
    <div id="modal-tambah-waktu" class="modal-overlay" style="display:none;">
        <div class="modal-box modal-sm">
            <div class="modal-header flex items-center justify-between"
                style="background:linear-gradient(135deg,#ca8a04,#eab308);">
                <h3 class="text-gray-900 font-display font-bold text-base">⏱️ Tambah Waktu</h3>
                <button onclick="tutupModal('modal-tambah-waktu')" class="text-gray-700 hover:text-gray-900">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5 space-y-4">
                <div>
                    <label class="block text-xs text-gray-400 font-medium mb-1.5">Tambah Berapa Lama?</label>
                    <select id="tambah-waktu-pilihan" class="input-field">
                        <option value="60">1 Jam</option>
                        <option value="120">2 Jam</option>
                        <option value="180">3 Jam</option>
                        <option value="240">4 Jam</option>
                    </select>
                </div>
                <div class="px-4 py-3 rounded-xl text-xs leading-6"
                    style="background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.2);">
                    Selesai saat ini: <strong id="info-selesai-waktu" class="text-yellow-400">-</strong>
                </div>
            </div>
            <div class="modal-footer flex gap-3">
                <button onclick="tutupModal('modal-tambah-waktu')" class="btn-outline flex-1">Batal</button>
                <button onclick="ajaxTambahWaktu()" class="btn-yellow flex-1" style="margin-bottom:0;">✅
                    Tambah</button>
            </div>
        </div>
    </div>

    {{-- ===== MODAL KONFIRMASI BAYAR ===== --}}
    <div id="modal-konfirmasi-bayar" class="modal-overlay" style="display:none;">
        <div class="modal-box modal-sm">
            <div class="modal-header flex items-center justify-between"
                style="background:linear-gradient(135deg,#16a34a,#22c55e);">
                <h3 class="text-white font-display font-bold text-base">💳 Konfirmasi Pembayaran</h3>
                <button onclick="tutupModal('modal-konfirmasi-bayar')" class="text-white/70 hover:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body p-5 space-y-4">
                <div class="p-4 rounded-xl space-y-2"
                    style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);">
                    <div class="flex justify-between text-xs"><span class="text-gray-400">🎱 Biaya Meja</span><span
                            class="text-white font-semibold" id="kb-biaya-meja">Rp 0</span></div>
                    <div class="flex justify-between text-xs"><span class="text-gray-400">🛒 Belanja
                            Barang</span><span class="text-white font-semibold" id="kb-belanja">Rp 0</span></div>
                    <div style="border-top:1px solid rgba(34,197,94,.2);margin:6px 0;"></div>
                    <div class="flex justify-between"><span class="text-white font-bold text-sm">Total
                            Tagihan</span><span class="text-green-400 font-bold text-lg" id="kb-total">Rp 0</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 font-medium mb-1.5">Metode Pembayaran</label>
                    <select id="kb-metode" class="input-field">
                        <option value="0">💵 Tunai (Cash)</option>
                        <option value="1">📱 QRIS</option>
                        <option value="2">🏦 Transfer Bank</option>
                    </select>
                </div>
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl"
                    style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.08);">
                    <input type="checkbox" id="cb-print" checked
                        style="width:18px;height:18px;accent-color:#f59e0b;">
                    <label for="cb-print" class="text-sm text-gray-300 cursor-pointer">🖨️ Cetak struk setelah
                        bayar</label>
                </div>
            </div>
            <div class="modal-footer flex gap-3">
                <button onclick="tutupModal('modal-konfirmasi-bayar')" class="btn-outline flex-1">Batal</button>
                <button onclick="prosesBayar()" class="btn-green flex-1" style="margin-bottom:0;">✅ Proses
                    Bayar</button>
            </div>
        </div>
    </div>

    {{-- ===== MODAL KONFIRMASI MATIKAN ===== --}}
    <div id="modal-matikan" class="modal-overlay" style="display:none;">
        <div class="modal-box modal-sm">
            <div class="modal-header">
                <h3 class="text-white font-display font-bold text-base">⏹ Matikan Meja?</h3>
            </div>
            <div class="modal-body p-5">
                <p class="text-gray-400 text-sm">Meja akan dinonaktifkan <strong class="text-white">tanpa proses
                        pembayaran</strong>. Transaksi aktif akan dibatalkan.</p>
            </div>
            <div class="modal-footer flex gap-3">
                <button onclick="tutupModal('modal-matikan')" class="btn-outline flex-1">Batal</button>
                <button onclick="ajaxNonaktifkan()"
                    style="background:rgba(239,68,68,.8);color:#fff;font-weight:700;border-radius:10px;padding:10px 16px;font-size:.875rem;border:none;cursor:pointer;flex:1;">Ya,
                    Matikan</button>
            </div>
        </div>
    </div>

    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;

        let activeMejaId = null;
        let activeTransaksi = null;
        let activeBiayaMeja = 0;
        let activeJamMulai = '-';
        let activeJamSelesai = '-';
        let activeNama = '';
        let cartGrandTotal = 0;

        let tableCommandState = {};
        let pendingCommands = {};
        const mejaTimerRegistry = {};

        let demoPort = null,
            demoWriter = null,
            demoConnected = false;

        async function connectToPort(port) {
            try {
                await port.open({
                    baudRate: 9600
                });
                demoPort = port;
                demoConnected = true;
                const enc = new TextEncoderStream();
                enc.readable.pipeTo(port.writable);
                demoWriter = enc.writable.getWriter();
                const dec = new TextDecoderStream();
                port.readable.pipeTo(dec.writable);
                readSerial(dec.readable.getReader());
                updateArduinoUI(true);
                await flushPendingCommands();
                port.addEventListener('disconnect', () => {
                    demoConnected = false;
                    demoWriter = null;
                    updateArduinoUI(false);
                });
            } catch (e) {
                console.error('Gagal buka port:', e);
                updateArduinoUI(false);
            }
        }

        async function demoConnect() {
            if (!('serial' in navigator)) {
                alert('Web Serial API tidak didukung. Gunakan Chrome/Edge.');
                return;
            }
            try {
                await connectToPort(await navigator.serial.requestPort());
            } catch (e) {
                console.warn('Dibatalkan:', e);
            }
        }

        async function readSerial(reader) {
            let buf = '';
            try {
                while (true) {
                    const {
                        value,
                        done
                    } = await reader.read();
                    if (done) break;
                    buf += value;
                    const lines = buf.split('\n');
                    buf = lines.pop();
                    lines.forEach(line => {
                        const t = line.trim();
                        if (!t) return;
                        console.log('📥 ARDUINO:', t);
                        if (t.toLowerCase().includes('ready')) syncAllToArduino();
                    });
                }
            } catch (e) {
                console.warn('Reader berhenti:', e);
            }
        }

        async function sendCmd(cmd) {
            if (!demoConnected || !demoWriter) {
                console.warn('Serial belum terhubung, antri:', cmd);
                const m = cmd.match(/^TABLE(\d+)_(ON|OFF)$/);
                if (m) pendingCommands[m[1]] = m[2];
                return;
            }
            try {
                await demoWriter.write(cmd + '\n');
                console.log('📤', cmd);
                const m = cmd.match(/^TABLE(\d+)_(ON|OFF)$/);
                if (m) delete pendingCommands[m[1]];
            } catch (e) {
                console.error('Gagal kirim:', cmd, e);
                const m = cmd.match(/^TABLE(\d+)_(ON|OFF)$/);
                if (m) pendingCommands[m[1]] = m[2];
            }
        }

        function sendIfChanged(id, action) {
            const k = String(id);
            if (action === 'ON' && tableCommandState[k] === 'OFF') return;
            if (tableCommandState[k] === action) return;
            tableCommandState[k] = action;
            sendCmd('TABLE' + id + '_' + action);
        }

        async function forceOFF(tableId) {
            const k = String(tableId);
            tableCommandState[k] = 'OFF';
            pendingCommands[k] = 'OFF';
            await sendCmd('TABLE' + tableId + '_OFF');
            let attempt = 0;
            const iv = setInterval(async () => {
                if (!pendingCommands[k] || pendingCommands[k] !== 'OFF') {
                    clearInterval(iv);
                    return;
                }
                if (++attempt > 10) {
                    clearInterval(iv);
                    console.warn('forceOFF: max retry TABLE' + tableId);
                    return;
                }
                console.log('🔁 Retry OFF TABLE' + tableId + ' attempt ' + attempt);
                await sendCmd('TABLE' + tableId + '_OFF');
            }, 1000);
        }

        async function flushPendingCommands() {
            for (const [id, action] of Object.entries(pendingCommands)) {
                console.log('🚀 Flush TABLE' + id + '_' + action);
                await sendCmd('TABLE' + id + '_' + action);
            }
        }

        function syncAllToArduino() {
            document.querySelectorAll('.meja-card-el').forEach(card => {
                const id = card.dataset.table,
                    selesai = card.dataset.selesai,
                    tanggal = card.dataset.tanggal,
                    mulai = card.dataset.mulai;
                if (!tanggal || !selesai) return;
                const action = (buildEndTime(tanggal, mulai, selesai) - Date.now() > 0) ? 'ON' : 'OFF';
                if (tableCommandState[String(id)] !== action) {
                    tableCommandState[String(id)] = action;
                    sendCmd('TABLE' + id + '_' + action);
                }
            });
        }

        function startHeartbeat() {
            setInterval(async () => {
                if (!demoConnected) return;
                for (const [id, action] of Object.entries(pendingCommands))
                    await sendCmd('TABLE' + id + '_' + action);
                Object.keys(tableCommandState).forEach(id => {
                    if (tableCommandState[id] === 'ON') sendCmd('TABLE' + id + '_ON');
                });
            }, 5000);
        }

        function updateArduinoUI(connected) {
            const status = document.getElementById('arduino-status');
            const dot = document.getElementById('status-dot');
            const text = document.getElementById('status-text');
            const btn = document.getElementById('connect-btn');
            if (connected) {
                status.className = 'arduino-connected';
                dot.className = 'status-dot dot-green';
                text.textContent = 'Terhubung';
                btn.textContent = '✓ Terhubung';
                btn.disabled = true;
            } else {
                status.className = 'arduino-disconnected';
                dot.className = 'status-dot dot-red';
                text.textContent = 'Terputus';
                btn.textContent = '🔌 Hubungkan Arduino';
                btn.disabled = false;
            }
        }

        function registerTimer(tableId, intervalId) {
            if (!mejaTimerRegistry[tableId]) mejaTimerRegistry[tableId] = [];
            mejaTimerRegistry[tableId].push(intervalId);
        }

        function stopMejaTimers(tableId) {
            (mejaTimerRegistry[tableId] || []).forEach(iv => clearInterval(iv));
            mejaTimerRegistry[tableId] = [];
            console.log('⏹ Timer stopped TABLE' + tableId);
        }

        function buildEndTime(tanggal, mulai, selesai) {
            if (selesai && selesai.includes('T')) return new Date(selesai).getTime();
            let dateStr;
            if (mulai && selesai < mulai) {
                const p = tanggal.split('-');
                const d = new Date(+p[0], +p[1] - 1, +p[2]);
                d.setDate(d.getDate() + 1);
                dateStr = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate())
                    .padStart(2, '0') + 'T' + selesai;
            } else {
                dateStr = tanggal + 'T' + selesai;
            }
            return new Date(dateStr).getTime();
        }

        function startTimerSystem() {
            document.querySelectorAll('.meja-card-el').forEach(card => startSingleTimer(card));
        }

        function startSingleTimer(card) {
            const id = card.dataset.table;
            const tanggal = card.dataset.tanggal;
            const mulai = card.dataset.mulai;
            const countdownEl = card.querySelector('.countdown-card');

            if (!tanggal || !card.dataset.selesai) {
                if (countdownEl) countdownEl.textContent = '–';
                return;
            }

            tick();
            registerTimer(id, setInterval(tick, 1000));

            function tick() {
                const selesaiFresh = card.dataset.selesai;
                const dist = buildEndTime(tanggal, mulai, selesaiFresh) - Date.now();

                if (dist <= 0) {
                    if (countdownEl) countdownEl.textContent = '⏰ Waktu Habis';
                    card.className = card.className.replace(/meja-\w+/, 'meja-habis');
                    stopMejaTimers(id);
                    forceOFF(id);
                    if (String(activeMejaId) === String(id))
                        document.getElementById('pos-countdown').textContent = '⏰ Waktu Habis';
                    return;
                }

                const h = Math.floor(dist / 3600000),
                    m = Math.floor((dist % 3600000) / 60000),
                    s = Math.floor((dist % 60000) / 1000);
                const parts = [];
                if (h > 0) parts.push(h + 'j');
                parts.push(m + 'm');
                parts.push(s + 'd');
                const str = parts.join(' ');
                if (countdownEl) countdownEl.textContent = str;
                if (String(activeMejaId) === String(id))
                    document.getElementById('pos-countdown').textContent = str;

                sendIfChanged(id, 'ON');

                if (dist <= 5 * 60000) card.style.background = 'linear-gradient(135deg,#dc2626,#ef4444)';
                else if (dist <= 15 * 60000) card.style.background = 'linear-gradient(135deg,#f97316,#fb923c)';
                else if (dist <= 30 * 60000) card.style.background = 'linear-gradient(135deg,#ca8a04,#eab308)';
                else card.style.background = 'linear-gradient(135deg,#16a34a,#22c55e)';
            }
        }

        function buildActiveCard(d) {
            return `
            <div class="meja-card meja-aktif meja-card-el p-5"
                 data-table="${d.id}" data-tanggal="${d.tanggal}" data-mulai="${d.iso_mulai}"
                 data-selesai="${d.iso_selesai}" data-biaya-meja="${d.biaya_meja}" data-belanja="${d.belanja}"
                 onclick="bukaModalPOS(${d.id}, ${d.id_transaksi ?? 0})">
                <svg viewBox="0 0 500 200" style="position:absolute;bottom:0;left:0;width:100%;opacity:.12;pointer-events:none;">
                    <path fill="#fff" d="M0,160 C150,220 350,80 500,150 L500,200 L0,200 Z"/>
                </svg>
                <div class="relative">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="text-white/60 text-xs font-medium status-label">Aktif</p>
                            <h2 class="text-white font-display font-bold text-xl mt-0.5">${d.name}</h2>
                        </div>
                        <svg class="w-10 h-10 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a1 1 0 011-1h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V5"/><path d="M7 20h10"/>
                        </svg>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex justify-between items-center">
                            <span class="text-white/60 text-xs">🎱 Meja (${d.lama_text})</span>
                            <span class="text-white text-xs font-semibold">Rp ${fmtNum(d.biaya_meja)}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-white/60 text-xs">🛒 Belanja</span>
                            <span class="text-white text-xs font-semibold" id="card-belanja-${d.id}">Rp ${fmtNum(d.belanja)}</span>
                        </div>
                        <div style="border-top:1px solid rgba(255,255,255,.2);margin:6px 0;"></div>
                        <div class="flex justify-between items-center">
                            <span class="text-white/80 text-xs font-bold">Total Tagihan</span>
                            <span class="text-white text-xs font-bold" id="card-total-${d.id}">Rp ${fmtNum(d.total_tagihan)}</span>
                        </div>
                        <div class="flex justify-end mt-1">
                            <span class="text-white/70 text-xs countdown-card" data-id="${d.id}"></span>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function buildInactiveCard(d) {
            return `
            <div class="meja-card meja-nonaktif p-5"
                 data-table-nonaktif="${d.id}"
                 onclick="bukaModalAktifkan(${d.id}, '${d.name}')">
                <svg viewBox="0 0 500 200" style="position:absolute;bottom:0;left:0;width:100%;opacity:.12;pointer-events:none;">
                    <path fill="#fff" d="M0,160 C150,220 350,80 500,150 L500,200 L0,200 Z"/>
                </svg>
                <div class="relative">
                    <div class="flex items-start justify-between mb-3">
                        <div>
                            <p class="text-white/60 text-xs font-medium">Tidak Aktif</p>
                            <h2 class="text-white font-display font-bold text-xl mt-0.5">${d.name}</h2>
                        </div>
                        <svg class="w-10 h-10 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 4h12a1 1 0 011 1v10a1 1 0 01-1 1m-4 0H4a1 1 0 01-1-1V5a1 1 0 011-1"/>
                            <path d="M7 20h10M9 16v4M15 16v4M3 3l18 18"/>
                        </svg>
                    </div>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-white/60 text-xs">Klik untuk aktifkan</span>
                        <span class="text-xs font-semibold" style="background:rgba(255,255,255,.15);padding:3px 10px;border-radius:999px;color:#fff;">
                            Rp ${fmtNum(d.price_per_hour)}/jam
                        </span>
                    </div>
                </div>
            </div>`;
        }

        function aktivasiKartuDOM(mejaId, data) {
            const col = document.getElementById('col-meja-' + mejaId);
            if (!col) return;
            col.innerHTML = buildActiveCard(data);
            const newCard = col.querySelector('.meja-card-el');
            if (newCard) startSingleTimer(newCard);
        }

        function nonaktifKartuDOM(mejaId, nama, pricePerHour) {
            const col = document.getElementById('col-meja-' + mejaId);
            if (!col) return;
            col.innerHTML = buildInactiveCard({
                id: mejaId,
                name: nama,
                price_per_hour: pricePerHour
            });
        }

        async function refreshMejaCard(mejaId) {
            try {
                const res = await fetch('/meja/' + mejaId + '/card', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!res.ok) return;
                const d = await res.json();
                const col = document.getElementById('col-meja-' + mejaId);
                if (!col) return;
                col.innerHTML = d.status === 'occupied' ? buildActiveCard(d) : buildInactiveCard(d);
                if (d.status === 'occupied') {
                    const newCard = col.querySelector('.meja-card-el');
                    if (newCard) startSingleTimer(newCard);
                }
            } catch (e) {
                console.error('Gagal refresh kartu meja:', e);
            }
        }

        function bukaModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function tutupModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function bukaModalAktifkan(mejaId, namaMeja) {
            activeMejaId = mejaId;
            activeNama = namaMeja;
            document.getElementById('aktifkan-title').textContent = 'Aktifkan ' + namaMeja;
            bukaModal('modal-aktifkan');
        }

        async function ajaxAktifkan() {
            const lama = document.getElementById('lama-aktifkan').value;
            tutupModal('modal-aktifkan');
            try {
                const res = await fetch('/meja/on/' + activeMejaId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        lama_bermain: lama
                    }),
                });
                const d = await res.json();
                if (d.success) {
                    console.log('✅ Meja aktif, iso_selesai:', d.meja?.iso_selesai, '| iso_mulai:', d.meja?.iso_mulai);
                    tableCommandState[String(activeMejaId)] = null;
                    await sendCmd('TABLE' + activeMejaId + '_ON');
                    tableCommandState[String(activeMejaId)] = 'ON';
                    toast('✅ ' + activeNama + ' berhasil diaktifkan!', '#16a34a');
                    const col = document.getElementById('col-meja-' + activeMejaId);
                    if (col) {
                        col.innerHTML = buildActiveCard(d.meja);
                        const newCard = col.querySelector('.meja-card-el');
                        if (newCard) startSingleTimer(newCard);
                    }
                } else {
                    toast('❌ Gagal mengaktifkan meja, coba lagi.', '#dc2626');
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function bukaModalPOS(mejaId, idTransaksi) {
            activeMejaId = mejaId;
            activeTransaksi = idTransaksi;
            const card = document.querySelector('.meja-card-el[data-table="' + mejaId + '"]');
            activeBiayaMeja = parseFloat(card?.dataset.biayaMeja || 0);
            const isoMulai = card?.dataset.mulai || '';
            const isoSelesai = card?.dataset.selesai || '';
            activeJamMulai = isoMulai ? new Date(isoMulai).toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }) : '-';
            activeJamSelesai = isoSelesai ? new Date(isoSelesai).toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            }) : '-';
            activeNama = card?.querySelector('h2')?.textContent || 'Meja';
            document.getElementById('pos-title').textContent = '🎱 ' + activeNama;
            document.getElementById('pos-mulai').textContent = activeJamMulai;
            document.getElementById('pos-selesai').textContent = activeJamSelesai;
            bukaModal('modal-pos');
            if (idTransaksi && idTransaksi != 0) await loadCart(idTransaksi);
        }

        async function loadCart(idTransaksi) {
            try {
                const res = await fetch('/meja/cart/' + idTransaksi);
                const d = await res.json();
                if (d.success) renderCart(d.cart, d.grand_total);
            } catch (e) {
                console.error(e);
            }
        }

        async function addToCart(idBarang) {
            if (!activeTransaksi || activeTransaksi == 0) {
                toast('⚠️ Tidak ada transaksi aktif.', '#f97316');
                return;
            }
            try {
                const res = await fetch('/meja/item/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        id_transaksi: activeTransaksi,
                        id_barang: idBarang,
                        jumlah: 1
                    }),
                });
                const d = await res.json();
                if (d.success) {
                    renderCart(d.cart, d.grand_total);
                    updateStokKatalog(idBarang, -1);
                } else toast('⚠️ ' + (d.message || 'Gagal tambah'), '#f97316');
            } catch (e) {
                console.error(e);
            }
        }

        async function changeQty(idDetail, action) {
            try {
                const res = await fetch('/meja/item/remove', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        id_detail: idDetail,
                        id_transaksi: activeTransaksi,
                        action
                    }),
                });
                const d = await res.json();
                if (d.success) renderCart(d.cart, d.grand_total);
            } catch (e) {
                console.error(e);
            }
        }

        function renderCart(cart, grandTotal) {
            cartGrandTotal = grandTotal;
            const container = document.getElementById('cart-container');
            const totalEl = document.getElementById('cart-total');
            const card = document.querySelector('.meja-card-el[data-table="' + activeMejaId + '"]');
            if (card) card.dataset.belanja = grandTotal;
            const cardBelanja = document.getElementById('card-belanja-' + activeMejaId);
            const cardTotal = document.getElementById('card-total-' + activeMejaId);
            if (cardBelanja) cardBelanja.textContent = 'Rp ' + fmtNum(grandTotal);
            if (cardTotal) cardTotal.textContent = 'Rp ' + fmtNum(activeBiayaMeja + grandTotal);
            if (!cart || cart.length === 0) {
                container.innerHTML =
                    '<div style="text-align:center;color:#6b7280;padding:32px 0;font-size:13px;">Belum ada pesanan.<br>Pilih barang di kiri.</div>';
                totalEl.textContent = 'Rp 0';
                return;
            }
            let html = '';
            cart.forEach(item => {
                html += `
                <div class="cart-item">
                    <div style="flex:1;">
                        <div style="font-weight:700;font-size:13px;color:#e5e5e5;">${item.nama}</div>
                        <div style="font-size:11px;color:#6b7280;">Rp ${fmtNum(item.harga)} / pcs</div>
                    </div>
                    <div style="display:flex;align-items:center;gap:5px;">
                        <button class="btn-qty btn-qty-minus" onclick="changeQty(${item.id},'decrease')">−</button>
                        <span style="font-weight:700;font-size:14px;min-width:20px;text-align:center;">${item.jumlah}</span>
                        <button class="btn-qty btn-qty-plus" onclick="addToCart(${item.id_barang})">+</button>
                    </div>
                    <div style="font-size:12px;font-weight:700;color:#e5e5e5;min-width:70px;text-align:right;">Rp ${fmtNum(item.total)}</div>
                </div>`;
            });
            container.innerHTML = html;
            totalEl.textContent = 'Rp ' + fmtNum(grandTotal);
        }

        function updateStokKatalog(idBarang, delta) {
            document.querySelectorAll('.stok-label[data-barang-id="' + idBarang + '"]').forEach(el => {
                const stokBaru = Math.max(0, (parseInt(el.dataset.stock) || 0) + delta);
                el.dataset.stock = stokBaru;
                const barangCard = el.closest('.barang-card');
                if (stokBaru <= 0) {
                    el.innerHTML = '<span style="color:#f87171;">Habis</span>';
                    if (barangCard) {
                        barangCard.classList.add('habis');
                        barangCard.removeAttribute('onclick');
                    }
                } else {
                    el.textContent = 'Stok: ' + stokBaru;
                }
            });
        }

        function filterBarang() {
            const kw = document.getElementById('search-barang').value.toLowerCase();
            document.querySelectorAll('.barang-wrapper').forEach(el => {
                el.style.display = el.dataset.nama.includes(kw) ? '' : 'none';
            });
        }

        function simpanPesanan() {
            if (!cartGrandTotal) {
                toast('⚠️ Belum ada pesanan.', '#f97316');
                return;
            }
            toast('💾 Pesanan berhasil disimpan!', '#2563eb');
        }

        function bukaTambahWaktu() {
            document.getElementById('info-selesai-waktu').textContent = activeJamSelesai;
            tutupModal('modal-pos');
            setTimeout(() => bukaModal('modal-tambah-waktu'), 150);
        }

        async function ajaxTambahWaktu() {
            const tambah = document.getElementById('tambah-waktu-pilihan').value;
            try {
                const res = await fetch('/meja/tambah-waktu', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        id_meja: activeMejaId,
                        tambah_menit: tambah
                    }),
                });
                const d = await res.json();
                if (d.success) {
                    const biayaBaru = Number(d.biaya_baru);
                    const isoSelesai = d.jam_selesai_baru;
                    const jamSelesaiFmt = new Date(isoSelesai).toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });
                    activeJamSelesai = jamSelesaiFmt;
                    activeBiayaMeja = biayaBaru;
                    const card = document.querySelector('.meja-card-el[data-table="' + activeMejaId + '"]');
                    if (card) {
                        card.dataset.selesai = isoSelesai;
                        card.dataset.biayaMeja = biayaBaru;
                        const belanjaFresh = parseFloat(card.dataset.belanja || 0);
                        const cardTotal = document.getElementById('card-total-' + activeMejaId);
                        if (cardTotal) cardTotal.textContent = 'Rp ' + fmtNum(biayaBaru + belanjaFresh);
                        card.style.background = 'linear-gradient(135deg,#16a34a,#22c55e)';
                        const sl = card.querySelector('.status-label');
                        if (sl) sl.textContent = 'Aktif';
                        tableCommandState[String(activeMejaId)] = null;
                        stopMejaTimers(activeMejaId);
                        startSingleTimer(card);
                    }
                    const posSelesaiEl = document.getElementById('pos-selesai');
                    if (posSelesaiEl) posSelesaiEl.textContent = jamSelesaiFmt;
                    await sendCmd('TABLE' + activeMejaId + '_ON');
                    tableCommandState[String(activeMejaId)] = 'ON';
                    tutupModal('modal-tambah-waktu');
                    setTimeout(() => bukaModal('modal-pos'), 150);
                    toast('⏱️ Waktu ditambah! Selesai: ' + jamSelesaiFmt, '#f59e0b');
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function bukaKonfirmasiBayar() {
            let gt = cartGrandTotal;
            if (activeTransaksi && activeTransaksi != 0) {
                try {
                    const res = await fetch('/meja/cart/' + activeTransaksi);
                    const d = await res.json();
                    if (d.success) {
                        gt = d.grand_total;
                        cartGrandTotal = gt;
                    }
                } catch (e) {}
            }
            document.getElementById('kb-biaya-meja').textContent = 'Rp ' + fmtNum(activeBiayaMeja);
            document.getElementById('kb-belanja').textContent = 'Rp ' + fmtNum(gt);
            document.getElementById('kb-total').textContent = 'Rp ' + fmtNum(activeBiayaMeja + gt);
            const metodePOS = document.getElementById('metode-bayar');
            const metodeKB = document.getElementById('kb-metode');
            if (metodePOS && metodeKB) metodeKB.value = metodePOS.value;
            tutupModal('modal-pos');
            setTimeout(() => bukaModal('modal-konfirmasi-bayar'), 150);
        }

        async function prosesBayar() {
            if (!activeTransaksi || activeTransaksi == 0) {
                toast('❌ Tidak ada transaksi aktif.', '#dc2626');
                return;
            }
            const idMetode = document.getElementById('kb-metode').value;
            const cetakPrint = document.getElementById('cb-print').checked;
            const total = activeBiayaMeja + cartGrandTotal;
            const metodeNama = document.getElementById('kb-metode').options[document.getElementById('kb-metode')
                .selectedIndex].text;
            const _mejaId = activeMejaId,
                _nama = activeNama,
                _mulai = activeJamMulai,
                _selesai = activeJamSelesai;
            if (!confirm(`Konfirmasi pembayaran?\n\nTotal: Rp ${fmtNum(total)}\nMetode: ${metodeNama}`)) return;
            tutupModal('modal-konfirmasi-bayar');
            tutupModal('modal-pos');
            stopMejaTimers(_mejaId);
            await forceOFF(_mejaId);
            try {
                const res = await fetch('/meja/bayar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: JSON.stringify({
                        id_transaksi: activeTransaksi,
                        id_metode: idMetode,
                        id_meja: _mejaId
                    }),
                });
                const d = await res.json();
                if (d.success) {
                    toast('✅ Bayar berhasil! Total: Rp ' + fmtNum(d.total_potongan), '#16a34a');
                    if (cetakPrint) cetakStruk(_nama, _mulai, _selesai, Number(d.potongan_meja), Number(d.total_barang),
                        metodeNama);
                    const col = document.getElementById('col-meja-' + _mejaId);
                    if (col) col.innerHTML = buildInactiveCard(d.meja);
                    activeMejaId = null;
                    activeTransaksi = null;
                    activeBiayaMeja = 0;
                    activeJamMulai = '-';
                    activeJamSelesai = '-';
                    activeNama = '';
                    cartGrandTotal = 0;
                }
            } catch (e) {
                console.error(e);
            }
        }

        function konfirmasiMatikan() {
            tutupModal('modal-pos');
            setTimeout(() => bukaModal('modal-matikan'), 150);
        }

        async function ajaxNonaktifkan() {
            const _mejaId = activeMejaId;
            tutupModal('modal-matikan');
            tutupModal('modal-pos');
            stopMejaTimers(_mejaId);
            await forceOFF(_mejaId);
            try {
                const res = await fetch('/meja/off/' + _mejaId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const d = await res.json();
                if (d.success) {
                    toast('⏹ Meja dimatikan.', '#6b7280');
                    const col = document.getElementById('col-meja-' + _mejaId);
                    if (col) col.innerHTML = buildInactiveCard(d.meja);
                    activeMejaId = null;
                    activeTransaksi = null;
                    activeBiayaMeja = 0;
                    activeJamMulai = '-';
                    activeJamSelesai = '-';
                    activeNama = '';
                    cartGrandTotal = 0;
                }
            } catch (e) {
                console.error(e);
            }
        }

        function cetakStruk(namaMeja, jamMulai, jamSelesai, biayaMeja, totalBarang, metode) {
            biayaMeja = Number(biayaMeja) || 0;
            totalBarang = Number(totalBarang) || 0;
            const totalTagihan = biayaMeja + totalBarang;
            const now = new Date().toLocaleString('id-ID', {
                dateStyle: 'short',
                timeStyle: 'short'
            });
            const win = window.open('', '_blank', 'width=380,height=600');
            win.document.write(`<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Struk</title>
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Courier New',monospace;font-size:13px;line-height:1.6;width:57mm;margin:0 auto;padding:8px}.center{text-align:center}.title{font-size:15px;font-weight:bold;margin:6px 0}.divider{border:none;border-top:1px dashed #000;margin:8px 0}table{width:100%;border-collapse:collapse}td{padding:3px 0;vertical-align:top;line-height:1.5}.label{color:#555}.total-row td{font-weight:bold;font-size:14px;padding-top:5px}.footer{margin-top:12px;font-size:11px;color:#555;line-height:1.6}@media print{body{width:57mm}@page{margin:2mm;size:57mm auto}}</style>
</head><body>
<div class="center"><div class="title">🎱 POS BILLIARD</div><div>${namaMeja}</div><div class="label">${now}</div></div>
<hr class="divider">
<table>
<tr><td class="label">Jam Mulai</td><td style="text-align:right">${jamMulai}</td></tr>
<tr><td class="label">Jam Selesai</td><td style="text-align:right">${jamSelesai}</td></tr>
</table>
<hr class="divider">
<table>
<tr><td class="label">Biaya Meja</td><td style="text-align:right">Rp ${fmtNum(biayaMeja)}</td></tr>
<tr><td class="label">Subtotal Barang</td><td style="text-align:right">Rp ${fmtNum(totalBarang)}</td></tr>
<tr class="total-row"><td>TOTAL TAGIHAN</td><td style="text-align:right">Rp ${fmtNum(totalTagihan)}</td></tr>
<tr><td class="label">Metode Bayar</td><td style="text-align:right">${metode}</td></tr>
</table>
<hr class="divider">
<div class="center footer">Terima kasih sudah bermain!<br>Sampai jumpa 🎱</div>
</body></html>`);
            win.document.close();
            win.focus();
            setTimeout(() => win.print(), 400);
        }

        function fmtNum(num) {
            return Number(num).toLocaleString('id-ID');
        }

        function fmt(num) {
            return Number(num).toLocaleString('id-ID');
        }

        function toast(msg, bg) {
            const t = document.createElement('div');
            t.textContent = msg;
            t.style.cssText =
                `position:fixed;top:20px;right:20px;background:${bg};color:#fff;padding:12px 22px;border-radius:10px;font-weight:700;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2);font-size:14px;max-width:380px;`;
            document.body.appendChild(t);
            setTimeout(() => t.remove(), 2500);
        }

        window.addEventListener('DOMContentLoaded', async () => {
            startTimerSystem();
            startHeartbeat();
            if (!('serial' in navigator)) return;
            try {
                const ports = await navigator.serial.getPorts();
                if (ports.length > 0) await connectToPort(ports[0]);
            } catch (e) {}
        });
    </script>
</body>

</html>
