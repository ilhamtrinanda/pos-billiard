<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir — POS Billiard</title>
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

        .kasir-card {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 16px;
            padding: 20px;
            transition: border-color .2s;
        }

        .kasir-card:hover {
            border-color: rgba(245, 158, 11, .3);
        }

        .avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: #0d1117;
            flex-shrink: 0;
        }

        .action-btn {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false, modalTambah: false, modalReset: false, modalHapus: false, selected: {} }">

    @include('partials.sidebar', ['activePage' => 'kasir'])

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
                        Manajemen Kasir</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <button @click="modalTambah=true" class="btn-gold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                     Tambah Kasir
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

            @if ($kasir->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($kasir as $k)
                        @php
                            $colors = ['#f59e0b', '#3b82f6', '#8b5cf6', '#ec4899', '#14b8a6', '#f97316'];
                            $color = $colors[$k->id % count($colors)];
                        @endphp
                        <div class="kasir-card">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="avatar"
                                    style="background:{{ $color }}20;color:{{ $color }};border:2px solid {{ $color }}40;">
                                    {{ strtoupper(substr($k->name, 0, 1)) }}
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div
                                        style="font-weight:700;font-size:14px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $k->name }}</div>
                                    <div
                                        style="font-size:12px;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                        {{ $k->email }}</div>
                                </div>
                                @if ($k->is_active)
                                    <span
                                        style="background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.25);padding:2px 8px;border-radius:999px;font-size:10px;font-weight:600;flex-shrink:0;">Aktif</span>
                                @else
                                    <span
                                        style="background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.25);padding:2px 8px;border-radius:999px;font-size:10px;font-weight:600;flex-shrink:0;">Nonaktif</span>
                                @endif
                            </div>

                            <div
                                style="background:rgba(255,255,255,.03);border:1px solid var(--border-base);border-radius:10px;padding:10px 14px;margin-bottom:14px;">
                                <div style="font-size:11px;color:var(--text-secondary);">Total Transaksi</div>
                                <div
                                    style="font-size:20px;font-weight:800;color:{{ $color }};font-family:'Plus Jakarta Sans',sans-serif;">
                                    {{ $k->transactions_count }}</div>
                            </div>

                            <div class="flex gap-2 flex-wrap">
                                {{-- Toggle status --}}
                                <form method="POST" action="{{ route('admin.kasir.toggle', $k->id) }}"
                                    style="margin:0;">
                                    @csrf
                                    <button type="submit" class="action-btn"
                                        style="background:{{ $k->is_active ? 'rgba(239,68,68,.15)' : 'rgba(34,197,94,.15)' }};color:{{ $k->is_active ? '#f87171' : '#4ade80' }};">
                                        {{ $k->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                {{-- Reset password --}}
                                <button
                                    @click="selected={{ json_encode(['id' => $k->id, 'name' => $k->name]) }};modalReset=true"
                                    class="action-btn" style="background:rgba(245,158,11,.15);color:#fbbf24;">
                                    Reset PW
                                </button>
                                {{-- Hapus --}}
                                <button
                                    @click="selected={{ json_encode(['id' => $k->id, 'name' => $k->name]) }};modalHapus=true"
                                    class="action-btn" style="background:rgba(239,68,68,.15);color:#f87171;">
                                    Hapus
                                </button>
                            </div>

                            <div style="margin-top:10px;font-size:11px;color:var(--text-secondary);">
                                Dibuat: {{ $k->created_at->format('d M Y') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div
                    style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;padding:60px;text-align:center;">
                    <div style="font-size:40px;margin-bottom:12px;"></div>
                    <div style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum ada
                        kasir</div>
                    <div style="font-size:13px;color:var(--text-secondary);">Klik "Tambah Kasir" untuk membuat akun
                        kasir baru.</div>
                </div>
            @endif

        </div>
    </div>

    {{-- ===== MODAL TAMBAH KASIR ===== --}}
    <div class="modal-overlay" x-show="modalTambah" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">👤
                    Tambah Kasir</h3>
                <button @click="modalTambah=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" action="{{ route('admin.kasir.store') }}">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Nama
                            Lengkap *</label>
                        <input type="text" name="name" required class="input-field"
                            placeholder="cth: Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Email
                            *</label>
                        <input type="email" name="email" required class="input-field"
                            placeholder="kasir@merchant.com">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Password
                            *</label>
                        <input type="password" name="password" required minlength="6" class="input-field"
                            placeholder="Min. 6 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required class="input-field"
                            placeholder="Ulangi password">
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalTambah=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL RESET PASSWORD ===== --}}
    <div class="modal-overlay" x-show="modalReset" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">🔑
                    Reset Password</h3>
                <button @click="modalReset=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" :action="`/admin/kasir/${selected.id}/reset-password`">
                @csrf
                <div class="p-5 space-y-4">
                    <div
                        style="background:rgba(255,255,255,.03);border:1px solid var(--border-base);border-radius:12px;padding:12px 16px;font-size:13px;color:var(--text-secondary);">
                        Reset password untuk: <strong style="color:var(--text-primary);"
                            x-text="selected.name"></strong>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Password Baru *</label>
                        <input type="password" name="password" required minlength="6" class="input-field"
                            placeholder="Min. 6 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Konfirmasi *</label>
                        <input type="password" name="password_confirmation" required class="input-field">
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalReset=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Reset</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div class="modal-overlay" x-show="modalHapus" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">🗑️
                    Hapus Kasir?</h3>
            </div>
            <div class="p-5">
                <p style="font-size:13px;color:var(--text-secondary);">
                    Yakin hapus akun kasir <strong style="color:var(--text-primary);"
                        x-text="selected.name"></strong>?
                </p>
            </div>
            <form method="POST" :action="`/admin/kasir/${selected.id}`">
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
