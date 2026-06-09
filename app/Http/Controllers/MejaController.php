<?php
// app/Http/Controllers/MejaController.php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MejaController extends Controller
{
    private function merchantId(): int
    {
        return Auth::user()->merchant_id;
    }

    // ── INDEX ────────────────────────────────────────────────────────────────────
    public function index()
    {
        $tables  = Table::where('merchant_id', $this->merchantId())
            ->orderBy('sort_order')
            ->with('activeTransaction.items')
            ->get();

        $mejas = $tables->map(fn($t) => $this->formatTable($t));
        $barang = Product::where('merchant_id', $this->merchantId())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('meja.index', compact('mejas', 'barang'));
    }

    // ── FORMAT DATA MEJA (untuk view & AJAX) ─────────────────────────────────────
    private function formatTable(Table $table): array
    {
        $trx = $table->activeTransaction;

        if ($table->status !== 'occupied' || !$trx) {
            return [
                'id'             => $table->id,
                'name'           => $table->name,
                'status'         => $table->status,
                'price_per_hour' => $table->price_per_hour,
            ];
        }

        $biayaMeja   = (float) $trx->table_fee;
        $belanja     = (float) $trx->product_total;
        $totalTagihan = $biayaMeja + $belanja;
        $durasiMenit = $trx->duration_minutes;
        $jam         = intdiv($durasiMenit, 60);
        $menit       = $durasiMenit % 60;
        $lamaText    = $jam > 0 ? "{$jam}j" . ($menit > 0 ? " {$menit}m" : '') : "{$menit}m";

        return [
            'id'            => $table->id,
            'name'          => $table->name,
            'status'        => 'occupied',
            'price_per_hour' => $table->price_per_hour,
            'id_transaksi'  => $trx->id,
            'tanggal'       => $trx->started_at->toDateString(),
            'iso_mulai'     => $trx->started_at->toIso8601String(),
            'iso_selesai'   => $trx->ended_at->toIso8601String(),
            'biaya_meja'    => $biayaMeja,
            'belanja'       => $belanja,
            'total_tagihan' => $totalTagihan,
            'lama_text'     => $lamaText,
        ];
    }

    // ── AKTIFKAN MEJA ─────────────────────────────────────────────────────────────
    public function on(Request $request, int $tableId)
    {
        $request->validate(['lama_bermain' => 'required|integer|min:30|max:720']);

        $table = Table::where('merchant_id', $this->merchantId())->findOrFail($tableId);

        if ($table->status === 'occupied') {
            return response()->json(['success' => false, 'message' => 'Meja sudah aktif.']);
        }

        DB::transaction(function () use ($table, $request) {
            $menit     = (int) $request->lama_bermain;
            $mulai     = now();
            $selesai   = $mulai->copy()->addMinutes($menit);
            $biayaMeja = Transaction::calcTableFee((float) $table->price_per_hour, $menit);

            $trx = Transaction::create([
                'merchant_id'      => $this->merchantId(),
                'table_id'         => $table->id,
                'user_id'          => Auth::id(),
                'invoice_number'   => Transaction::generateInvoice($this->merchantId()),
                'started_at'       => $mulai,
                'ended_at'         => $selesai,
                'duration_minutes' => $menit,
                'table_fee'        => $biayaMeja,
                'product_total'    => 0,
                'grand_total'      => $biayaMeja,
                'status'           => 'active',
            ]);

            $table->update(['status' => 'occupied']);
        });

        // Reload untuk response
        $table->refresh()->load('activeTransaction');
        return response()->json([
            'success' => true,
            'meja'    => $this->formatTable($table),
        ]);
    }

    // ── NONAKTIFKAN (tanpa bayar) ─────────────────────────────────────────────────
    public function off(int $tableId)
    {
        $table = Table::where('merchant_id', $this->merchantId())->findOrFail($tableId);
        $trx   = $table->activeTransaction;

        DB::transaction(function () use ($table, $trx) {
            if ($trx) {
                // Kembalikan stok produk
                foreach ($trx->items as $item) {
                    $item->product()->increment('stock', $item->quantity);
                }
                $trx->update(['status' => 'cancelled']);
            }
            $table->update(['status' => 'available']);
        });

        return response()->json([
            'success' => true,
            'meja'    => [
                'id'             => $table->id,
                'name'           => $table->name,
                'status'         => 'available',
                'price_per_hour' => $table->price_per_hour,
            ],
        ]);
    }

    // ── TAMBAH WAKTU ──────────────────────────────────────────────────────────────
    public function tambahWaktu(Request $request)
    {
        $request->validate([
            'id_meja'      => 'required|integer',
            'tambah_menit' => 'required|integer|min:30|max:360',
        ]);

        $table = Table::where('merchant_id', $this->merchantId())
            ->findOrFail($request->id_meja);
        $trx   = $table->activeTransaction;

        if (!$trx) {
            return response()->json(['success' => false, 'message' => 'Tidak ada transaksi aktif.']);
        }

        $tambahMenit       = (int) $request->tambah_menit;
        $selesaiBaru       = Carbon::parse($trx->ended_at)->addMinutes($tambahMenit);
        $durasiTotal       = $trx->duration_minutes + $tambahMenit;
        $biayaBaru         = Transaction::calcTableFee((float) $table->price_per_hour, $durasiTotal);

        $trx->update([
            'ended_at'         => $selesaiBaru,
            'duration_minutes' => $durasiTotal,
            'table_fee'        => $biayaBaru,
            'grand_total'      => $biayaBaru + $trx->product_total,
        ]);
    
        return response()->json([
            'success'         => true,
            'jam_selesai_baru' => $selesaiBaru->toIso8601String(),
            'biaya_baru'      => $biayaBaru,
        ]);
    }

    // ── CART: LOAD ────────────────────────────────────────────────────────────────
    public function cart(int $idTransaksi)
    {
        $trx = Transaction::where('merchant_id', $this->merchantId())
            ->findOrFail($idTransaksi);

        $cart = $trx->items->map(fn($item) => [
            'id'        => $item->id,
            'id_barang' => $item->product_id,
            'nama'      => $item->product_name,
            'harga'     => $item->product_price,
            'jumlah'    => $item->quantity,
            'total'     => $item->subtotal,
        ]);

        return response()->json([
            'success'     => true,
            'cart'        => $cart,
            'grand_total' => (float) $trx->product_total,
        ]);
    }

    // ── CART: ADD ITEM ────────────────────────────────────────────────────────────
    public function addItem(Request $request)
    {
        $request->validate([
            'id_transaksi' => 'required|integer',
            'id_barang'    => 'required|integer',
            'jumlah'       => 'required|integer|min:1',
        ]);

        $trx     = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'active')
            ->findOrFail($request->id_transaksi);
        $product = Product::where('merchant_id', $this->merchantId())
            ->findOrFail($request->id_barang);

        if ($product->stock < $request->jumlah) {
            return response()->json(['success' => false, 'message' => 'Stok tidak cukup.']);
        }

        DB::transaction(function () use ($trx, $product, $request) {
            // Cek apakah item sudah ada di cart
            $existing = $trx->items()->where('product_id', $product->id)->first();

            if ($existing) {
                $existing->increment('quantity', $request->jumlah);
                $existing->update(['subtotal' => $existing->product_price * $existing->quantity]);
            } else {
                $trx->items()->create([
                    'product_id'    => $product->id,
                    'product_name'  => $product->name,
                    'product_price' => $product->price,
                    'quantity'      => $request->jumlah,
                    'subtotal'      => $product->price * $request->jumlah,
                ]);
            }

            $product->decrement('stock', $request->jumlah);
            $trx->recalcTotal();
        });

        $trx->refresh()->load('items');
        $cart = $trx->items->map(fn($item) => [
            'id'        => $item->id,
            'id_barang' => $item->product_id,
            'nama'      => $item->product_name,
            'harga'     => $item->product_price,
            'jumlah'    => $item->quantity,
            'total'     => $item->subtotal,
        ]);

        return response()->json([
            'success'     => true,
            'cart'        => $cart,
            'grand_total' => (float) $trx->product_total,
        ]);
    }

    // ── CART: REMOVE / DECREASE ───────────────────────────────────────────────────
    public function removeItem(Request $request)
    {
        $request->validate([
            'id_detail'    => 'required|integer',
            'id_transaksi' => 'required|integer',
            'action'       => 'required|in:decrease,remove',
        ]);

        $trx  = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'active')
            ->findOrFail($request->id_transaksi);
        $item = TransactionItem::where('transaction_id', $trx->id)
            ->findOrFail($request->id_detail);

        DB::transaction(function () use ($trx, $item, $request) {
            if ($request->action === 'decrease' && $item->quantity > 1) {
                $item->decrement('quantity');
                $item->update(['subtotal' => $item->product_price * $item->quantity]);
                $item->product()->increment('stock', 1);
            } else {
                $item->product()->increment('stock', $item->quantity);
                $item->delete();
            }
            $trx->recalcTotal();
        });

        $trx->refresh()->load('items');
        $cart = $trx->items->map(fn($item) => [
            'id'        => $item->id,
            'id_barang' => $item->product_id,
            'nama'      => $item->product_name,
            'harga'     => $item->product_price,
            'jumlah'    => $item->quantity,
            'total'     => $item->subtotal,
        ]);

        return response()->json([
            'success'     => true,
            'cart'        => $cart,
            'grand_total' => (float) $trx->product_total,
        ]);
    }

    // ── BAYAR & SELESAI ───────────────────────────────────────────────────────────
    public function bayar(Request $request)
    {
        $request->validate([
            'id_transaksi'  => 'required|integer',
            'id_metode'     => 'required|in:0,1,2',
            'id_meja'       => 'required|integer',
        ]);

        $metodePeta = ['0' => 'cash', '1' => 'qris', '2' => 'transfer'];
        $trx = Transaction::where('merchant_id', $this->merchantId())
            ->where('status', 'active')
            ->with('items.product', 'table')
            ->findOrFail($request->id_transaksi);

        DB::transaction(function () use ($trx, $request, $metodePeta) {
            $trx->update([
                'payment_method' => $metodePeta[$request->id_metode],
                'status'         => 'completed',
                'paid_at'        => now(),
                'grand_total'    => $trx->table_fee + $trx->product_total,
            ]);
            $trx->table->update(['status' => 'available']);
        });

        return response()->json([
            'success'       => true,
            'total_potongan' => $trx->grand_total,
            'potongan_meja' => $trx->table_fee,
            'total_barang'  => $trx->product_total,
            'meja'          => [
                'id'             => $trx->table->id,
                'name'           => $trx->table->name,
                'status'         => 'available',
                'price_per_hour' => $trx->table->price_per_hour,
            ],
        ]);
    }

    // ── CARD DATA (fallback AJAX) ─────────────────────────────────────────────────
    public function cardData(int $tableId)
    {
        $table = Table::where('merchant_id', $this->merchantId())
            ->with('activeTransaction.items')
            ->findOrFail($tableId);

        return response()->json($this->formatTable($table));
    }

    // ── KELOLA MEJA (CRUD) ────────────────────────────────────────────────────────
    public function kelola()
    {
        $tables = Table::where('merchant_id', $this->merchantId())
            ->orderBy('sort_order')
            ->get();
        return view('meja.kelola', compact('tables'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'price_per_hour' => 'required|numeric|min:0',
        ]);

        $last = Table::where('merchant_id', $this->merchantId())->max('sort_order') ?? 0;

        Table::create([
            'merchant_id'    => $this->merchantId(),
            'name'           => $request->name,
            'price_per_hour' => $request->price_per_hour,
            'status'         => 'available',
            'sort_order'     => $last + 1,
        ]);

        return back()->with('success', 'Meja berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name'           => 'required|string|max:100',
            'price_per_hour' => 'required|numeric|min:0',
            'status'         => 'required|in:available,maintenance',
        ]);

        $table = Table::where('merchant_id', $this->merchantId())->findOrFail($id);

        if ($table->status === 'occupied') {
            return back()->withErrors(['error' => 'Tidak bisa ubah meja yang sedang aktif.']);
        }

        $table->update($request->only('name', 'price_per_hour', 'status'));
        return back()->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $table = Table::where('merchant_id', $this->merchantId())->findOrFail($id);

        if ($table->status === 'occupied') {
            return back()->withErrors(['error' => 'Tidak bisa hapus meja yang sedang aktif.']);
        }

        $table->delete();
        return back()->with('success', 'Meja berhasil dihapus.');
    }
}
