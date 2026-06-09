<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    private function merchantId(): int
    {
        return Auth::user()->merchant_id;
    }

    public function index(Request $request)
    {
        $from = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfMonth();

        $to = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        $query = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->with('table', 'user');

        // Filter metode
        if ($request->filled('metode')) {
            $query->where('payment_method', $request->metode);
        }

        $transaksi = $query->latest('paid_at')->paginate(20)->withQueryString();

        // Summary
        $summary = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('
                COUNT(*) as total_transaksi,
                SUM(grand_total) as total_pendapatan,
                SUM(table_fee) as total_meja,
                SUM(product_total) as total_barang,
                AVG(grand_total) as rata_rata
            ')
            ->first();

        // Chart: pendapatan per hari
        $chartData = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->selectRaw('DATE(paid_at) as tanggal, SUM(grand_total) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->map(fn($r) => [
                'tanggal' => Carbon::parse($r->tanggal)->format('d/m'),
                'total'   => (float) $r->total,
            ]);

        return view('admin.laporan.index', compact(
            'transaksi',
            'summary',
            'chartData',
            'from',
            'to'
        ));
    }

    public function exportCsv(Request $request)
    {
        $from = $request->filled('dari')
            ? Carbon::parse($request->dari)->startOfDay()
            : now()->startOfMonth();

        $to = $request->filled('sampai')
            ? Carbon::parse($request->sampai)->endOfDay()
            : now()->endOfDay();

        $transaksi = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'completed')
            ->whereBetween('paid_at', [$from, $to])
            ->with('table', 'user')
            ->latest('paid_at')
            ->get();

        $filename = 'laporan_' . $from->format('Ymd') . '_' . $to->format('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($transaksi) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Invoice', 'Meja', 'Kasir', 'Biaya Meja', 'Belanja', 'Total', 'Metode', 'Waktu Bayar']);

            foreach ($transaksi as $t) {
                fputcsv($file, [
                    $t->invoice_number,
                    $t->table->name ?? '-',
                    $t->user->name ?? '-',
                    $t->table_fee,
                    $t->product_total,
                    $t->grand_total,
                    $t->payment_method,
                    $t->paid_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
