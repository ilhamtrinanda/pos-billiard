<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Meja — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
    <style>
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            backdrop-filter: blur(4px);
        }

        .modal-box {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-base);
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--border-base);
        }

        .btn-gold {
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #0d1117;
            font-weight: 700;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: .875rem;
            border: none;
            cursor: pointer;
        }

        .btn-green {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            font-weight: 700;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: .875rem;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-base);
            color: var(--text-secondary);
            border-radius: 10px;
            padding: 10px 20px;
            font-size: .875rem;
            cursor: pointer;
        }

        .meja-row {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 14px;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: border-color .2s;
        }

        .meja-row:hover {
            border-color: rgba(245, 158, 11, .3);
        }

        .action-btn {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false, modalTambah: false, modalEdit: false, modalHapus: false, selected: {} }">

    @include('partials.sidebar', ['activePage' => 'kelola-meja'])

    <div class="main-content">

        <div class="topbar px-4 sm:px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen=!sidebarOpen" class="md:hidden p-2 rounded-lg"
                    style="color:var(--text-secondary);">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div>
                    <h1
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:800;font-size:18px;color:var(--text-primary);">
                        Kelola Meja</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ $tables->count() }} meja terdaftar</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <a href="{{ route('meja.index') }}"
                    style="font-size:13px;color:var(--text-secondary);border:1px solid var(--border-base);padding:8px 14px;border-radius:10px;text-decoration:none;display:flex;align-items:center;gap:6px;transition:all .2s;"
                    onmouseover="this.style.color='#f59e0b';this.style.borderColor='rgba(245,158,11,.4)'"
                    onmouseout="this.style.color='';this.style.borderColor=''">
                    Kembali ke Meja
                </a>
                <button @click="modalTambah=true" class="btn-gold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Meja
                </button>
            </div>
        </div>

        <div class="p-4 sm:p-6">

            @if (session('success'))
                <div
                    style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.25);border-radius:12px;padding:12px 16px;margin-bottom:16px;color:#4ade80;font-size:13px;font-weight:600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    style="background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.25);border-radius:12px;padding:12px 16px;margin-bottom:16px;color:#f87171;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            @if ($tables->count() > 0)
                <div class="space-y-3">
                    @foreach ($tables as $t)
                        @php
                            $statusColor = match ($t->status) {
                                'occupied' => ['#22c55e', 'rgba(34,197,94,.15)', 'rgba(34,197,94,.25)', 'Aktif'],
                                'maintenance' => [
                                    '#f59e0b',
                                    'rgba(245,158,11,.15)',
                                    'rgba(245,158,11,.25)',
                                    'Maintenance',
                                ],
                                default => ['#6b7280', 'rgba(107,114,128,.15)', 'rgba(107,114,128,.25)', 'Tersedia'],
                            };
                        @endphp
                        <div class="meja-row">
                            {{-- Icon --}}
                            <div
                                style="width:48px;height:48px;border-radius:14px;background:rgba(245,158,11,.1);border:1px solid rgba(245,158,11,.2);display:flex;align-items:center;justify-content:center;font-size:22px;">
                                🎱
                            </div>

                            {{-- Info --}}
                            <div style="flex:1;min-width:0;">
                                <div
                                    style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:15px;color:var(--text-primary);">
                                    {{ $t->name }}</div>
                                <div style="font-size:12px;color:var(--text-secondary);">Rp
                                    {{ number_format($t->price_per_hour, 0, ',', '.') }}/jam · Urutan:
                                    #{{ $t->sort_order }}</div>
                            </div>

                            {{-- Status --}}
                            <span
                                style="background:{{ $statusColor[1] }};color:{{ $statusColor[0] }};border:1px solid {{ $statusColor[2] }};padding:4px 12px;border-radius:999px;font-size:11px;font-weight:600;flex-shrink:0;">
                                {{ $statusColor[3] }}
                            </span>

                            {{-- Aksi --}}
                            <div class="flex gap-2" style="flex-shrink:0;">
                                @if ($t->status !== 'occupied')
                                    <button @click="selected={{ $t->toJson() }};modalEdit=true" class="action-btn"
                                        style="background:rgba(245,158,11,.15);color:#fbbf24;">
                                        Edit
                                    </button>
                                    <button @click="selected={{ $t->toJson() }};modalHapus=true" class="action-btn"
                                        style="background:rgba(239,68,68,.15);color:#f87171;">
                                        Hapus
                                    </button>
                                @else
                                    <span style="font-size:11px;color:var(--text-secondary);padding:6px 12px;">Sedang
                                        aktif</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;padding:60px;text-align:center;">
                    <div style="font-size:40px;margin-bottom:12px;"></div>
                    <div style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum ada
                        meja</div>
                    <div style="font-size:13px;color:var(--text-secondary);">Klik "Tambah Meja" untuk mendaftarkan meja
                        pertama.</div>
                </div>
            @endif

        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div class="modal-overlay" x-show="modalTambah" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">🎱
                    Tambah Meja</h3>
                <button @click="modalTambah=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" action="{{ route('meja.store') }}">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Nama Meja
                            *</label>
                        <input type="text" name="name" required class="input-field"
                            placeholder="cth: Meja 1 / VIP A">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Harga per
                            Jam (Rp) *</label>
                        <input type="number" name="price_per_hour" min="0" required class="input-field"
                            placeholder="cth: 20000">
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalTambah=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL EDIT ===== --}}
    <div class="modal-overlay" x-show="modalEdit" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">✏️
                    Edit Meja</h3>
                <button @click="modalEdit=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" :action="`/meja/${selected.id}`">
                @csrf
                @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Nama
                            Meja</label>
                        <input type="text" name="name" :value="selected.name" required class="input-field">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Harga
                            per Jam (Rp)</label>
                        <input type="number" name="price_per_hour" :value="selected.price_per_hour" min="0"
                            required class="input-field">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Status</label>
                        <select name="status" class="input-field">
                            <option value="available" :selected="selected.status === 'available'">Tersedia</option>
                            <option value="maintenance" :selected="selected.status === 'maintenance'">Maintenance
                            </option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalEdit=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div class="modal-overlay" x-show="modalHapus" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">🗑️
                    Hapus Meja?</h3>
            </div>
            <div class="p-5">
                <p style="font-size:13px;color:var(--text-secondary);">
                    Yakin hapus <strong style="color:var(--text-primary);" x-text="selected.name"></strong>?
                    Semua histori transaksi meja ini tetap tersimpan.
                </p>
            </div>
            <form method="POST" :action="`/meja/${selected.id}`">
                @csrf
                @method('DELETE')
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalHapus=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit"
                        style="background:rgba(239,68,68,.8);color:#fff;font-weight:700;border-radius:10px;padding:10px 20px;font-size:.875rem;border:none;cursor:pointer;flex:1;">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
