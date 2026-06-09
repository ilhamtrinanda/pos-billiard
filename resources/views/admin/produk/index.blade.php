<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Produk — POS Billiard</title>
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
            max-width: 440px;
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
        }

        .btn-outline:hover {
            border-color: rgba(239, 68, 68, .4);
            color: #f87171;
        }

        .badge-aktif {
            background: rgba(34, 197, 94, .15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, .25);
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-nonaktif {
            background: rgba(107, 114, 128, .15);
            color: #9ca3af;
            border: 1px solid rgba(107, 114, 128, .25);
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-habis {
            background: rgba(239, 68, 68, .15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, .25);
            padding: 2px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 10px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: .06em;
            background: rgba(255, 255, 255, .02);
        }

        td {
            padding: 12px 16px;
            border-top: 1px solid var(--border-base);
            font-size: 13px;
            color: var(--text-primary);
        }

        .action-btn {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all .2s;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false, modalTambah: false, modalEdit: false, modalStok: false, modalHapus: false, selected: {} }">

    @include('partials.sidebar', ['activePage' => 'produk'])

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
                        Produk & Barang</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <button @click="modalTambah=true" class="btn-gold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                     Tambah Produk
                </button>
            </div>
        </div>

        <div class="p-4 sm:p-6">

            {{-- Alert --}}
            @if (session('success'))
                <div
                    style="background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.25);border-radius:12px;padding:12px 16px;margin-bottom:16px;color:#4ade80;font-size:13px;font-weight:600;">
                    ✅ {{ session('success') }}
                </div>
            @endif

            {{-- Stats --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                @php
                    $merchantId = auth()->user()->merchant_id;
                    $totalProduk = \App\Models\Product::where('merchant_id', $merchantId)->count();
                    $stokHabis = \App\Models\Product::where('merchant_id', $merchantId)->where('stock', 0)->count();
                    $stokRendah = \App\Models\Product::where('merchant_id', $merchantId)
                        ->whereBetween('stock', [1, 5])
                        ->count();
                @endphp
                @foreach ([['label' => 'Total Produk', 'value' => $totalProduk, 'icon' => '', 'color' => '#3b82f6'], ['label' => 'Stok Habis', 'value' => $stokHabis, 'icon' => '', 'color' => '#ef4444'], ['label' => 'Stok Menipis', 'value' => $stokRendah, 'icon' => '', 'color' => '#f59e0b']] as $s)
                    <div
                        style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;padding:18px;">
                        <div style="font-size:22px;margin-bottom:6px;">{{ $s['icon'] }}</div>
                        <div
                            style="font-size:24px;font-weight:800;color:{{ $s['color'] }};font-family:'Plus Jakarta Sans',sans-serif;">
                            {{ $s['value'] }}</div>
                        <div style="font-size:12px;color:var(--text-secondary);">{{ $s['label'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Filter --}}
            <form method="GET" class="flex gap-3 mb-4 flex-wrap">
                <input type="text" name="search" value="{{ request('search') }}" placeholder=" Cari produk..."
                    class="input-field" style="max-width:260px;padding:9px 14px;font-size:.85rem;">
                <select name="kategori" class="input-field" style="max-width:180px;padding:9px 14px;font-size:.85rem;">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k }}" {{ request('kategori') === $k ? 'selected' : '' }}>
                            {{ ucfirst($k) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-gold" style="padding:9px 18px;">Filter</button>
                @if (request('search') || request('kategori'))
                    <a href="{{ route('admin.produk.index') }}" class="btn-outline"
                        style="padding:9px 18px;text-decoration:none;display:inline-flex;align-items:center;">Reset</a>
                @endif
            </form>

            {{-- Tabel --}}
            <div
                style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;overflow:hidden;">
                @if ($produk->count() > 0)
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk as $p)
                                    <tr>
                                        <td>
                                            <div style="font-weight:600;">{{ $p->name }}</div>
                                        </td>
                                        <td>
                                            @if ($p->category)
                                                <span
                                                    style="background:rgba(99,102,241,.15);color:#818cf8;border:1px solid rgba(99,102,241,.2);padding:2px 10px;border-radius:999px;font-size:11px;font-weight:600;">
                                                    {{ ucfirst($p->category) }}
                                                </span>
                                            @else
                                                <span style="color:var(--text-secondary);">—</span>
                                            @endif
                                        </td>
                                        <td style="font-weight:700;color:#4ade80;">Rp
                                            {{ number_format($p->price, 0, ',', '.') }}</td>
                                        <td>
                                            <span
                                                style="font-weight:700;color:{{ $p->stock === 0 ? '#f87171' : ($p->stock <= 5 ? '#fbbf24' : 'var(--text-primary)') }}">
                                                {{ $p->stock }}
                                            </span>
                                        </td>
                                        <td>
                                            @if (!$p->is_active)
                                                <span class="badge-nonaktif">Nonaktif</span>
                                            @elseif($p->stock === 0)
                                                <span class="badge-habis">Habis</span>
                                            @else
                                                <span class="badge-aktif">Tersedia</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="flex gap-2 flex-wrap">
                                                {{-- Tambah Stok --}}
                                                <button @click="selected={{ $p->toJson() }};modalStok=true"
                                                    class="action-btn"
                                                    style="background:rgba(34,197,94,.15);color:#4ade80;">
                                                    + Stok
                                                </button>
                                                {{-- Edit --}}
                                                <button @click="selected={{ $p->toJson() }};modalEdit=true"
                                                    class="action-btn"
                                                    style="background:rgba(245,158,11,.15);color:#fbbf24;">
                                                    Edit
                                                </button>
                                                {{-- Hapus --}}
                                                <button @click="selected={{ $p->toJson() }};modalHapus=true"
                                                    class="action-btn"
                                                    style="background:rgba(239,68,68,.15);color:#f87171;">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="padding:16px 20px;border-top:1px solid var(--border-base);">
                        {{ $produk->links() }}
                    </div>
                @else
                    <div style="padding:60px;text-align:center;color:var(--text-secondary);">
                        <div style="font-size:40px;margin-bottom:12px;"></div>
                        <div style="font-size:15px;font-weight:600;margin-bottom:6px;">Belum ada produk</div>
                        <div style="font-size:13px;">Klik "Tambah Produk" untuk mulai.</div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ===== MODAL TAMBAH ===== --}}
    <div class="modal-overlay" x-show="modalTambah" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">Tambah
                    Produk</h3>
                <button @click="modalTambah=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" action="{{ route('admin.produk.store') }}">
                @csrf
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Nama
                            Produk *</label>
                        <input type="text" name="name" required class="input-field"
                            placeholder="cth: Aqua 600ml">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1.5"
                                style="color:var(--text-secondary);">Harga (Rp) *</label>
                            <input type="number" name="price" min="0" required class="input-field"
                                placeholder="5000">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1.5"
                                style="color:var(--text-secondary);">Stok Awal *</label>
                            <input type="number" name="stock" min="0" required class="input-field"
                                placeholder="10">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Kategori</label>
                        <input type="text" name="category" class="input-field"
                            placeholder="cth: minuman / makanan / lainnya">
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalTambah=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">✅ Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL EDIT ===== --}}
    <div class="modal-overlay" x-show="modalEdit" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">✏️
                    Edit Produk</h3>
                <button @click="modalEdit=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" :action="`/admin/produk/${selected.id}`">
                @csrf
                @method('PUT')
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Nama
                            Produk</label>
                        <input type="text" name="name" :value="selected.name" required class="input-field">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1.5"
                                style="color:var(--text-secondary);">Harga (Rp)</label>
                            <input type="number" name="price" :value="selected.price" min="0" required
                                class="input-field">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold mb-1.5"
                                style="color:var(--text-secondary);">Stok</label>
                            <input type="number" name="stock" :value="selected.stock" min="0" required
                                class="input-field">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5"
                            style="color:var(--text-secondary);">Kategori</label>
                        <input type="text" name="category" :value="selected.category" class="input-field">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_active" value="1" id="cb-aktif"
                            :checked="selected.is_active" style="width:18px;height:18px;accent-color:#f59e0b;">
                        <label for="cb-aktif" style="font-size:13px;color:var(--text-primary);cursor:pointer;">Produk
                            aktif (tampil di POS)</label>
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalEdit=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL TAMBAH STOK ===== --}}
    <div class="modal-overlay" x-show="modalStok" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header flex items-center justify-between">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">📦
                    Tambah Stok</h3>
                <button @click="modalStok=false"
                    style="color:var(--text-secondary);background:none;border:none;cursor:pointer;"></button>
            </div>
            <form method="POST" :action="`/admin/produk/${selected.id}/stok`">
                @csrf
                <div class="p-5 space-y-4">
                    <div
                        style="background:rgba(255,255,255,.03);border:1px solid var(--border-base);border-radius:12px;padding:14px;">
                        <div style="font-size:13px;color:var(--text-secondary);">Produk</div>
                        <div style="font-size:15px;font-weight:700;color:var(--text-primary);" x-text="selected.name">
                        </div>
                        <div style="font-size:13px;color:#4ade80;margin-top:4px;">Stok saat ini: <span
                                x-text="selected.stock"></span></div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-secondary);">Jumlah
                            Tambahan *</label>
                        <input type="number" name="jumlah" min="1" max="9999" required
                            class="input-field" placeholder="cth: 10">
                    </div>
                </div>
                <div class="modal-footer flex gap-3">
                    <button type="button" @click="modalStok=false" class="btn-outline flex-1">Batal</button>
                    <button type="submit" class="btn-green flex-1" style="margin:0;">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL HAPUS ===== --}}
    <div class="modal-overlay" x-show="modalHapus" x-transition style="display:none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;color:var(--text-primary);">🗑️
                    Hapus Produk?</h3>
            </div>
            <div class="p-5">
                <p style="font-size:13px;color:var(--text-secondary);">
                    Yakin ingin menghapus produk <strong style="color:var(--text-primary);"
                        x-text="selected.name"></strong>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <form method="POST" :action="`/admin/produk/${selected.id}`">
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
