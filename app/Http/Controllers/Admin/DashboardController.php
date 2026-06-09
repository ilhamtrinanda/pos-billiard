<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $merchantId = Auth::user()->merchant_id;

        $stats = [
            'total_meja'        => Table::where('merchant_id', $merchantId)->count(),
            'meja_aktif'        => Table::where('merchant_id', $merchantId)->where('status', 'occupied')->count(),
            'transaksi_hari_ini' => Transaction::where('merchant_id', $merchantId)
                ->whereDate('created_at', today())
                ->where('status', 'completed')
                ->count(),
            'pendapatan_hari_ini' => Transaction::where('merchant_id', $merchantId)
                ->whereDate('paid_at', today())
                ->where('status', 'completed')
                ->sum('grand_total'),
            'total_produk'      => Product::where('merchant_id', $merchantId)->count(),
        ];

        $recentTransactions = Transaction::where('merchant_id', $merchantId)
            ->with('table', 'user')
            ->where('status', 'completed')
            ->latest('paid_at')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions'));
    }
}
