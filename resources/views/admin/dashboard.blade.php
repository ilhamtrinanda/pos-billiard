<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
</head>

<body x-data="{ sidebarOpen: false }">

    @include('partials.sidebar', ['activePage' => 'dashboard'])

    <div class="main-content">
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
                    <h1 class="font-bold text-lg"
                        style="color:var(--text-primary);font-family:'Plus Jakarta Sans',sans-serif;">
                        Dashboard</h1>
                    <p class="text-xs" style="color:var(--text-secondary);">{{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>
            @include('partials.theme-toggle')
        </div>

        <div class="p-4 sm:p-6">

            {{-- Stats --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                @foreach ([['label' => 'Total Meja', 'value' => $stats['total_meja'], 'icon' => '', 'color' => '#3b82f6'], ['label' => 'Meja Aktif', 'value' => $stats['meja_aktif'], 'icon' => '', 'color' => '#16a34a'], ['label' => 'Transaksi Hari Ini', 'value' => $stats['transaksi_hari_ini'], 'icon' => '', 'color' => '#f59e0b'], ['label' => 'Pendapatan Hari Ini', 'value' => 'Rp ' . number_format($stats['pendapatan_hari_ini'], 0, ',', '.'), 'icon' => '', 'color' => '#22c55e']] as $s)
                    <div
                        style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;padding:20px;">
                        <div style="font-size:24px;margin-bottom:8px;">{{ $s['icon'] }}</div>
                        <div
                            style="font-size:22px;font-weight:800;color:{{ $s['color'] }};font-family:'Plus Jakarta Sans',sans-serif;">
                            {{ $s['value'] }}
                        </div>
                        <div
                            style="font-size:12px;color:var(--text-secondary);margin-top:2px;font-family:'Inter',sans-serif;">
                            {{ $s['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Transaksi Terbaru --}}
            <div
                style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;overflow:hidden;">
                <div style="padding:16px 20px;border-bottom:1px solid var(--border-base);">
                    <h2
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:15px;color:var(--text-primary);">
                        Transaksi Terbaru
                    </h2>
                </div>
                @if ($recentTransactions->count() > 0)
                    <div style="overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:rgba(255,255,255,.02);">
                                    @foreach (['Invoice', 'Meja', 'Kasir', 'Total', 'Metode', 'Waktu'] as $h)
                                        <th
                                            style="padding:10px 20px;text-align:left;font-size:11px;font-weight:600;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;font-family:'Inter',sans-serif;">
                                            {{ $h }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentTransactions as $t)
                                    <tr style="border-top:1px solid var(--border-base);">
                                        <td
                                            style="padding:12px 20px;font-size:12px;color:var(--text-secondary);font-family:monospace;">
                                            {{ $t->invoice_number }}
                                        </td>
                                        <td
                                            style="padding:12px 20px;font-size:13px;font-weight:600;color:var(--text-primary);font-family:'Inter',sans-serif;">
                                            {{ $t->table->name ?? '-' }}
                                        </td>
                                        <td
                                            style="padding:12px 20px;font-size:13px;color:var(--text-primary);font-family:'Inter',sans-serif;">
                                            {{ $t->user->name ?? '-' }}
                                        </td>
                                        <td
                                            style="padding:12px 20px;font-size:13px;font-weight:700;color:#4ade80;font-family:'Inter',sans-serif;">
                                            Rp {{ number_format($t->grand_total, 0, ',', '.') }}
                                        </td>
                                        <td style="padding:12px 20px;">
                                            @php
                                                $badge = match ($t->payment_method) {
                                                    'cash' => ['💵 Tunai', '#16a34a'],
                                                    'qris' => ['📱 QRIS', '#2563eb'],
                                                    'transfer' => ['🏦 Transfer', '#7c3aed'],
                                                    default => ['-', '#6b7280'],
                                                };
                                            @endphp
                                            <span
                                                style="font-size:11px;font-weight:600;color:{{ $badge[1] }};font-family:'Inter',sans-serif;">
                                                {{ $badge[0] }}
                                            </span>
                                        </td>
                                        <td
                                            style="padding:12px 20px;font-size:12px;color:var(--text-secondary);font-family:'Inter',sans-serif;">
                                            {{ $t->paid_at?->format('H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div
                        style="padding:40px;text-align:center;color:var(--text-secondary);font-size:13px;font-family:'Inter',sans-serif;">
                        Belum ada transaksi hari ini.
                    </div>
                @endif
            </div>

        </div>
    </div>

</body>

</html>
