<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
    <style>
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 16px;
            padding: 22px 24px;
        }

        .section-box {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 16px;
            overflow: hidden;
        }

        .section-head {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-base);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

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
            padding: 13px 20px;
            border-top: 1px solid var(--border-base);
            font-size: 13px;
            color: var(--text-primary);
        }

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
    </style>
</head>

<body x-data="{ sidebarOpen: false }">

    @include('partials.sidebar', ['activePage' => 'sa-dashboard'])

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
                        Dashboard Super Admin</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <a href="{{ route('superadmin.merchant.index') }}"
                    style="background:linear-gradient(135deg,#ca8a04,#f59e0b);color:#0d1117;font-weight:700;border-radius:10px;padding:9px 18px;font-size:.85rem;text-decoration:none;">
                    Kelola Merchant
                </a>
            </div>
        </div>

        <div class="p-4 sm:p-6 space-y-6">

            @php
                $totalMerchant = \App\Models\Merchant::count();
                $merchantAktif = \App\Models\Merchant::where('status', 'active')->count();
                $merchantSuspend = \App\Models\Merchant::where('status', 'suspended')->count();
                $totalUser = \App\Models\User::whereNotNull('merchant_id')->count();
                $totalMeja = \App\Models\Table::count();
                $mejaOccupied = \App\Models\Table::where('status', 'occupied')->count();
                $totalTrx = \App\Models\Transaction::where('status', 'completed')->count();
                $pendapatanTotal = \App\Models\Transaction::where('status', 'completed')->sum('grand_total');
            @endphp

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([['icon' => '🏢', 'label' => 'Total Merchant', 'value' => $totalMerchant, 'sub' => $merchantAktif . ' aktif, ' . $merchantSuspend . ' suspend', 'color' => '#3b82f6'], ['icon' => '👥', 'label' => 'Total User', 'value' => $totalUser, 'sub' => 'kasir & admin semua merchant', 'color' => '#f59e0b'], ['icon' => '📋', 'label' => 'Total Transaksi', 'value' => number_format($totalTrx), 'sub' => 'transaksi selesai', 'color' => '#8b5cf6'], ['icon' => '💰', 'label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($pendapatanTotal, 0, ',', '.'), 'sub' => 'dari semua merchant', 'color' => '#22c55e']] as $s)
                    <div class="stat-card">
                        <div style="font-size:22px;margin-bottom:8px;">{{ $s['icon'] ?? '' }}</div>
                        <div
                            style="font-size:24px;font-weight:800;color:{{ $s['color'] }};font-family:'Plus Jakarta Sans',sans-serif;line-height:1.1;margin-bottom:6px;">
                            {{ $s['value'] }}</div>
                        <div style="font-size:13px;font-weight:600;color:var(--text-primary);">{{ $s['label'] }}</div>
                        <div style="font-size:11px;color:var(--text-secondary);margin-top:3px;">{{ $s['sub'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Status Ringkas --}}
            <div class="grid grid-cols-3 gap-4">
                @foreach ([['icon' => '🟢', 'label' => 'Meja Sedang Digunakan', 'value' => $mejaOccupied, 'color' => '#22c55e'], ['icon' => '⚪', 'label' => 'Meja Tersedia', 'value' => $totalMeja - $mejaOccupied, 'color' => '#6b7280'], ['icon' => '🚫', 'label' => 'Merchant Suspended', 'value' => $merchantSuspend, 'color' => '#ef4444']] as $s)
                    <div class="stat-card" style="text-align:center;">
                        <div
                            style="font-size:32px;font-weight:800;color:{{ $s['color'] }};font-family:'Plus Jakarta Sans',sans-serif;">
                            {{ $s['value'] }}</div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:4px;">{{ $s['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Merchant Terbaru --}}
                <div class="section-box">
                    <div class="section-head">
                        <h3
                            style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;color:var(--text-primary);">
                            🏢 Merchant Terdaftar</h3>
                        <a href="{{ route('superadmin.merchant.index') }}"
                            style="font-size:12px;color:#f59e0b;text-decoration:none;font-weight:600;">Lihat Semua →</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Status</th>
                                <th>User</th>
                                <th>Aktif Sampai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (\App\Models\Merchant::withCount('users', 'tables')->latest()->take(6)->get() as $m)
                                <tr>
                                    <td>
                                        <div style="font-weight:600;">{{ $m->name }}</div>
                                        <div style="font-size:11px;color:var(--text-secondary);">{{ $m->tables_count }}
                                            meja</div>
                                    </td>
                                    <td>
                                        @if ($m->status === 'active')
                                            <span class="pill pill-green">Aktif</span>
                                        @elseif($m->status === 'suspended')
                                            <span class="pill pill-red">Suspend</span>
                                        @else
                                            <span class="pill pill-gray">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td style="color:var(--text-secondary);">{{ $m->users_count }}</td>
                                    <td style="font-size:12px;color:var(--text-secondary);">
                                        {{ $m->active_until ? $m->active_until->format('d M Y') : 'Selamanya' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Transaksi Global Terbaru --}}
                <div class="section-box">
                    <div class="section-head">
                        <h3
                            style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;color:var(--text-primary);">
                            💳 Transaksi Terbaru (Global)</h3>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Merchant</th>
                                <th>Invoice</th>
                                <th>Total</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (\App\Models\Transaction::with('merchant', 'table')->where('status', 'completed')->latest('paid_at')->take(8)->get() as $t)
                                <tr>
                                    <td style="color:var(--text-secondary);font-size:12px;">
                                        {{ $t->merchant->name ?? '-' }}</td>
                                    <td style="font-family:monospace;font-size:11px;color:var(--text-secondary);">
                                        {{ Str::limit($t->invoice_number, 16) }}</td>
                                    <td style="font-weight:700;color:#4ade80;font-size:12px;">Rp
                                        {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                                    <td style="font-size:11px;color:var(--text-secondary);">
                                        {{ $t->paid_at?->format('d/m H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
