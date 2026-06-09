<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan — POS Billiard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    @include('partials.theme')
    <style>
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

        .btn-gold {
            background: linear-gradient(135deg, #ca8a04, #f59e0b);
            color: #0d1117;
            font-weight: 700;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: .85rem;
            border: none;
            cursor: pointer;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-base);
            color: var(--text-secondary);
            border-radius: 10px;
            padding: 9px 18px;
            font-size: .85rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-base);
            border-radius: 16px;
            padding: 20px;
        }
    </style>
</head>

<body x-data="{ sidebarOpen: false }">

    @include('partials.sidebar', ['activePage' => 'laporan'])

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
                        Laporan Transaksi</h1>
                    <p style="font-size:12px;color:var(--text-secondary);">{{ $from->format('d M Y') }} —
                        {{ $to->format('d M Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.theme-toggle')
                <a href="{{ route('admin.laporan.export', request()->query()) }}"
                    style="background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.25);padding:9px 16px;border-radius:10px;font-size:.85rem;font-weight:600;text-decoration:none;display:flex;align-items:center;gap:6px;">
                    📥 Export CSV
                </a>
            </div>
        </div>

        <div class="p-4 sm:p-6 space-y-6">

            {{-- Filter --}}
            <form method="GET" class="flex gap-3 flex-wrap items-end"
                style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;padding:16px 20px;">
                <div>
                    <label
                        style="display:block;font-size:11px;font-weight:600;color:var(--text-secondary);margin-bottom:6px;text-transform:uppercase;">Dari
                        Tanggal</label>
                    <input type="date" name="dari" value="{{ $from->format('Y-m-d') }}" class="input-field"
                        style="padding:8px 12px;font-size:.85rem;width:auto;">
                </div>
                <div>
                    <label
                        style="display:block;font-size:11px;font-weight:600;color:var(--text-secondary);margin-bottom:6px;text-transform:uppercase;">Sampai
                        Tanggal</label>
                    <input type="date" name="sampai" value="{{ $to->format('Y-m-d') }}" class="input-field"
                        style="padding:8px 12px;font-size:.85rem;width:auto;">
                </div>
                <div>
                    <label
                        style="display:block;font-size:11px;font-weight:600;color:var(--text-secondary);margin-bottom:6px;text-transform:uppercase;">Metode</label>
                    <select name="metode" class="input-field" style="padding:8px 12px;font-size:.85rem;width:auto;">
                        <option value="">Semua</option>
                        <option value="cash" {{ request('metode') === 'cash' ? 'selected' : '' }}>Tunai</option>
                        <option value="qris" {{ request('metode') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="transfer" {{ request('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>
                <button type="submit" class="btn-gold">Tampilkan</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn-outline">Reset</a>

                {{-- Shortcut tanggal --}}
                <div style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;">
                    @foreach ([['label' => 'Hari ini', 'dari' => now()->format('Y-m-d'), 'sampai' => now()->format('Y-m-d')], ['label' => '7 Hari', 'dari' => now()->subDays(6)->format('Y-m-d'), 'sampai' => now()->format('Y-m-d')], ['label' => 'Bulan Ini', 'dari' => now()->startOfMonth()->format('Y-m-d'), 'sampai' => now()->format('Y-m-d')]] as $sc)
                        <a href="{{ route('admin.laporan.index', ['dari' => $sc['dari'], 'sampai' => $sc['sampai']]) }}"
                            style="font-size:11px;font-weight:600;padding:6px 12px;border-radius:8px;background:rgba(245,158,11,.1);color:#f59e0b;border:1px solid rgba(245,158,11,.2);text-decoration:none;">
                            {{ $sc['label'] }}
                        </a>
                    @endforeach
                </div>
            </form>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([['icon' => '📋', 'label' => 'Total Transaksi', 'value' => number_format($summary->total_transaksi ?? 0), 'icon' => '', 'color' => '#3b82f6'], ['icon' => '💰', 'label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($summary->total_pendapatan ?? 0, 0, ',', '.'), 'icon' => '', 'color' => '#22c55e'], ['icon' => '🎱', 'label' => 'Dari Meja', 'value' => 'Rp ' . number_format($summary->total_meja ?? 0, 0, ',', '.'), 'icon' => '', 'color' => '#f59e0b'], ['icon' => '🛒', 'label' => 'Dari Belanja', 'value' => 'Rp ' . number_format($summary->total_barang ?? 0, 0, ',', '.'), 'icon' => '', 'color' => '#8b5cf6']] as $s)
                    <div class="stat-card">
                        <div style="font-size:22px;margin-bottom:8px;">{{ $s['icon'] }}</div>
                        <div
                            style="font-size:18px;font-weight:800;color:{{ $s['color'] }};font-family:'Plus Jakarta Sans',sans-serif;line-height:1.2;">
                            {{ $s['value'] }}</div>
                        <div style="font-size:12px;color:var(--text-secondary);margin-top:4px;">{{ $s['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Chart --}}
            @if ($chartData->count() > 1)
                <div class="stat-card">
                    <h3
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;color:var(--text-primary);margin-bottom:16px;">
                        Grafik Pendapatan Harian</h3>
                    <div style="height:220px;">
                        <canvas id="chartPendapatan"></canvas>
                    </div>
                </div>
            @endif

            {{-- Tabel Transaksi --}}
            <div
                style="background:var(--bg-card);border:1px solid var(--border-base);border-radius:16px;overflow:hidden;">
                <div
                    style="padding:14px 20px;border-bottom:1px solid var(--border-base);display:flex;align-items:center;justify-content:space-between;">
                    <h3
                        style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:14px;color:var(--text-primary);">
                        Riwayat Transaksi
                        <span
                            style="font-size:12px;color:var(--text-secondary);font-weight:400;margin-left:8px;">({{ $transaksi->total() }}
                            data)</span>
                    </h3>
                </div>

                @if ($transaksi->count() > 0)
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Meja</th>
                                    <th>Kasir</th>
                                    <th>Biaya Meja</th>
                                    <th>Belanja</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $t)
                                    <tr>
                                        <td style="font-family:monospace;font-size:11px;color:var(--text-secondary);">
                                            {{ $t->invoice_number }}</td>
                                        <td style="font-weight:600;">{{ $t->table->name ?? '-' }}</td>
                                        <td style="color:var(--text-secondary);">{{ $t->user->name ?? '-' }}</td>
                                        <td>Rp {{ number_format($t->table_fee, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($t->product_total, 0, ',', '.') }}</td>
                                        <td style="font-weight:700;color:#4ade80;">Rp
                                            {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                                        <td>
                                            @php
                                                $badge = match ($t->payment_method) {
                                                    'cash' => ['Tunai', 'rgba(34,197,94,.15)', '#4ade80'],
                                                    'qris' => ['QRIS', 'rgba(59,130,246,.15)', '#60a5fa'],
                                                    'transfer' => ['Transfer', 'rgba(139,92,246,.15)', '#a78bfa'],
                                                    default => ['-', 'transparent', '#9ca3af'],
                                                };
                                            @endphp
                                            <span
                                                style="background:{{ $badge[1] }};color:{{ $badge[2] }};padding:2px 10px;border-radius:999px;font-size:11px;font-weight:600;">
                                                {{ $badge[0] }}
                                            </span>
                                        </td>
                                        <td style="font-size:12px;color:var(--text-secondary);">
                                            {{ $t->paid_at?->format('d/m H:i') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div style="padding:16px 20px;border-top:1px solid var(--border-base);">
                        {{ $transaksi->links() }}
                    </div>
                @else
                    <div style="padding:60px;text-align:center;color:var(--text-secondary);">
                        <div style="font-size:40px;margin-bottom:12px;"></div>
                        <div style="font-size:15px;font-weight:600;color:var(--text-primary);margin-bottom:6px;">Belum
                            ada transaksi</div>
                        <div style="font-size:13px;">Tidak ada transaksi pada rentang tanggal ini.</div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    @if ($chartData->count() > 1)
        <script>
            const labels = @json($chartData->pluck('tanggal'));
            const values = @json($chartData->pluck('total'));

            const isDark = !document.documentElement.classList.contains('light');
            const gridColor = isDark ? 'rgba(255,255,255,.06)' : 'rgba(0,0,0,.06)';
            const labelColor = isDark ? '#6b7280' : '#9ca3af';

            new Chart(document.getElementById('chartPendapatan'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Pendapatan',
                        data: values,
                        backgroundColor: 'rgba(245,158,11,.25)',
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => 'Rp ' + Number(ctx.raw).toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: gridColor
                            },
                            ticks: {
                                color: labelColor,
                                font: {
                                    family: 'Inter',
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: gridColor
                            },
                            ticks: {
                                color: labelColor,
                                font: {
                                    family: 'Inter',
                                    size: 11
                                },
                                callback: v => 'Rp ' + Number(v).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        </script>
    @endif

</body>

</html>
