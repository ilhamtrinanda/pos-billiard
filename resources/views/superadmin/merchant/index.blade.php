<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Merchant — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
    <style>
        /*  Modal  */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .72);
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
            max-width: 500px;
            /* Kunci: batas tinggi + scroll di dalam */
            max-height: calc(100vh - 40px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-base);
            flex-shrink: 0;
            /* header tidak ikut scroll */
        }

        .modal-body {
            flex: 1;
            overflow-y: auto;
            /* scroll hanya di body */
            padding: 20px;
        }

        /* scrollbar tipis */
        .modal-body::-webkit-scrollbar {
            width: 4px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: transparent;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, .1);
            border-radius: 4px;
        }

        .modal-footer {
            padding: 14px 20px;
            border-top: 1px solid var(--border-base);
            flex-shrink: 0;
            /* footer tidak ikut scroll */
        }

        /*  Buttons  */
        .btn-gold {
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #0d1117;
            font-weight: 700;
            border-radius: 10px;
            padding: 10px 20px;
            font-size: .875rem;
            border: none;
            cursor: pointer;
            transition: opacity .2s;
        }

        .btn-gold:hover {
            opacity: .9;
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
            transition: all .2s;
        }

        .btn-outline:hover {
            border-color: rgba(239, 68, 68, .4);
            color: #f87171;
        }

        .action-btn {
            padding: 5px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: opacity .2s;
        }

        .action-btn:hover {
            opacity: .75;
        }

        /*  Table  */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 10px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: .06em;
            background: rgba(255, 255, 255, .02);
        }

        td {
            padding: 14px 20px;
            border-top: 1px solid var(--border-base);
            font-size: 13px;
            color: var(--text-primary);
        }

        /*  Pills  */
        .pill {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .pill-green {
            background: rgba(34, 197, 94, .12);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, .2);
        }

        .pill-red {
            background: rgba(239, 68, 68, .12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, .2);
        }

        .pill-gray {
            background: rgba(107, 114, 128, .12);
            color: #9ca3af;
            border: 1px solid rgba(107, 114, 128, .2);
        }

        /*  Form helpers  */
        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 12px;
        }

        .section-divider {
            border: none;
            border-top: 1px solid var(--border-base);
            margin: 16px 0;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false, modalTambah: false, modalHapus: false, selected: {} }">

    @include('partials.sidebar', ['activePage' => 'sa-merchant'])

    <div class="main-content">

        {{-- TOPBAR --}}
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
                        Kelola Merchant</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ $merchants->total() }} merchant terdaftar
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <button @click="modalTambah=true" class="btn-gold">Tambah Merchant</button>
            </div>
        </div>

        {{-- KONTEN --}}
        <div class="p-4 sm:p-6">

            @if (session('success'))
                <div
                    style="background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);border-radius:12px;padding:12px 16px;margin-bottom:16px;color:#4ade80;font-size:13px;font-weight:600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div
                    style="background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.2);border-radius:12px;padding:12px 16px;margin-bottom:16px;color:#f87171;font-size:13px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <div
                style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;overflow:hidden;">
                @if ($merchants->count() > 0)
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Merchant</th>
                                    <th>Status</th>
                                    <th>User</th>
                                    <th>Meja</th>
                                    <th>Transaksi</th>
                                    <th>Aktif Sampai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($merchants as $m)
                                    <tr>
                                        <td>
                                            <div style="font-weight:700;font-size:14px;margin-bottom:2px;">
                                                {{ $m->name }}</div>
                                            <div style="font-size:11px;color:var(--text-secondary);">{{ $m->slug }}
                                            </div>
                                            @if ($m->phone)
                                                <div style="font-size:11px;color:var(--text-secondary);">
                                                    {{ $m->phone }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($m->status === 'active')
                                                <span class="pill pill-green">Aktif</span>
                                            @elseif($m->status === 'suspended')
                                                <span class="pill pill-red">Suspended</span>
                                            @else
                                                <span class="pill pill-gray">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td style="font-weight:600;color:#60a5fa;">{{ $m->users_count }}</td>
                                        <td style="font-weight:600;color:#f59e0b;">{{ $m->tables_count }}</td>
                                        <td style="font-weight:600;color:#a78bfa;">{{ $m->transactions_count }}</td>
                                        <td style="font-size:12px;">
                                            @if ($m->active_until)
                                                @if ($m->active_until->isPast())
                                                    <span style="color:#f87171;font-weight:600;">
                                                        {{ $m->active_until->format('d M Y') }}
                                                        <br><span style="font-size:10px;">Expired</span>
                                                    </span>
                                                @elseif($m->active_until->diffInDays() <= 7)
                                                    <span style="color:#f59e0b;font-weight:600;">
                                                        {{ $m->active_until->format('d M Y') }}
                                                        <br><span
                                                            style="font-size:10px;">{{ $m->active_until->diffInDays() }}
                                                            hari lagi</span>
                                                    </span>
                                                @else
                                                    <span
                                                        style="color:var(--text-secondary);">{{ $m->active_until->format('d M Y') }}</span>
                                                @endif
                                            @else
                                                <span style="color:#4ade80;font-weight:600;">Selamanya</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                                <form method="POST"
                                                    action="{{ route('superadmin.merchant.toggle', $m->id) }}"
                                                    style="margin:0;">
                                                    @csrf
                                                    <button type="submit" class="action-btn"
                                                        style="background:{{ $m->status === 'active' ? 'rgba(239,68,68,.12)' : 'rgba(34,197,94,.12)' }};
                                                   color:{{ $m->status === 'active' ? '#f87171' : '#4ade80' }};">
                                                        {{ $m->status === 'active' ? 'Suspend' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                                <button
                                                    @click="selected={{ json_encode(['id' => $m->id, 'name' => $m->name]) }};modalHapus=true"
                                                    class="action-btn"
                                                    style="background:rgba(239,68,68,.12);color:#f87171;">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="padding:14px 20px;border-top:1px solid var(--border-base);">
                        {{ $merchants->links() }}
                    </div>
                @else
                    <div style="padding:64px;text-align:center;">
                        <div style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:8px;">Belum
                            ada merchant</div>
                        <div style="font-size:13px;color:var(--text-secondary);">Klik "Tambah Merchant" untuk
                            mendaftarkan client baru.</div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{--
     MODAL TAMBAH MERCHANT
     max-height + flex-column + overflow-y:auto di .modal-body
      --}}
    <div class="modal-overlay" x-show="modalTambah" x-transition style="display:none;">
        <div class="modal-box">

            {{-- Header — fixed, tidak scroll --}}
            <div class="modal-header flex items-center justify-between">
                <h3
                    style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:15px;color:var(--text-primary);">
                    Tambah Merchant Baru
                </h3>
                <button @click="modalTambah=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;font-size:22px;line-height:1;padding:0 4px;">
                    ×
                </button>
            </div>

            <form method="POST" action="{{ route('superadmin.merchant.store') }}" style="display:contents;">
                @csrf

                {{-- Body — scrollable --}}
                <div class="modal-body">

                    <div
                        style="background:rgba(245,158,11,.06);border:1px solid rgba(245,158,11,.15);border-radius:10px;padding:11px 14px;font-size:12px;color:var(--text-secondary);line-height:1.6;margin-bottom:18px;">
                        Sistem akan otomatis membuat akun <strong style="color:var(--text-primary);">Admin</strong>
                        untuk merchant ini. Admin bisa langsung login dan mengelola meja, produk, serta kasir.
                    </div>

                    {{-- Data Merchant --}}
                    <p class="section-title">Data Merchant</p>

                    <div class="form-group">
                        <label class="form-label">Nama Merchant *</label>
                        <input type="text" name="name" required class="input-field"
                            placeholder="cth: Billiard Maju Jaya">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="input-field" placeholder="08xx">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Aktif Sampai</label>
                            <input type="date" name="active_until" class="input-field"
                                min="{{ now()->addDay()->format('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="address" class="input-field"
                            placeholder="Alamat lengkap (opsional)">
                    </div>

                    <hr class="section-divider">

                    {{-- Akun Admin --}}
                    <p class="section-title">Akun Admin Merchant</p>

                    <div class="form-group">
                        <label class="form-label">Nama Admin *</label>
                        <input type="text" name="admin_name" required class="input-field"
                            placeholder="cth: Budi Owner">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Admin *</label>
                        <input type="email" name="admin_email" required class="input-field"
                            placeholder="admin@merchant.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Admin * <span
                                style="font-weight:400;text-transform:none;">(min. 8 karakter)</span></label>
                        <input type="password" name="admin_password" required minlength="8" class="input-field"
                            placeholder="••••••••">
                    </div>

                </div>

                {{-- Footer — fixed, tidak scroll --}}
                <div class="modal-footer" style="display:flex;gap:10px;">
                    <button type="button" @click="modalTambah=false" class="btn-outline"
                        style="flex:1;">Batal</button>
                    <button type="submit" class="btn-green" style="flex:1;margin:0;">✅ Buat Merchant</button>
                </div>

            </form>
        </div>
    </div>

    {{--
     MODAL HAPUS
      --}}
    <div class="modal-overlay" x-show="modalHapus" x-transition style="display:none;">
        <div class="modal-box" style="max-width:400px;">
            <div class="modal-header">
                <h3
                    style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:15px;color:var(--text-primary);">
                    🗑️ Hapus Merchant</h3>
            </div>
            <div class="modal-body" style="padding:20px;">
                <p style="font-size:13px;color:var(--text-secondary);line-height:1.7;">
                    Yakin ingin menghapus merchant
                    <strong style="color:var(--text-primary);" x-text="selected.name"></strong>?
                    <br>Semua data termasuk meja, transaksi, dan user akan ikut terhapus secara permanen.
                </p>
            </div>
            <form method="POST" :action="`/superadmin/merchant/${selected.id}`" style="display:contents;">
                @csrf
                @method('DELETE')
                <div class="modal-footer" style="display:flex;gap:10px;">
                    <button type="button" @click="modalHapus=false" class="btn-outline"
                        style="flex:1;">Batal</button>
                    <button type="submit"
                        style="flex:1;background:rgba(239,68,68,.85);color:#fff;font-weight:700;border-radius:10px;padding:10px 20px;font-size:.875rem;border:none;cursor:pointer;">
                        Hapus Permanen
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>
