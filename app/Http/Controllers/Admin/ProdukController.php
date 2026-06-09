<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    private function merchantId(): int
    {
        return Auth::user()->merchant_id;
    }

    public function index(Request $request)
    {
        $query = Product::where('merchant_id', $this->merchantId());

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }

        $produk = $query->orderBy('name')->paginate(15)->withQueryString();

        $kategori = Product::where('merchant_id', $this->merchantId())
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return view('admin.produk.index', compact('produk', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:150',
            'price'    => 'required|numeric|min:0',
            'stock'    => 'required|integer|min:0',
            'category' => 'nullable|string|max:50',
        ]);

        Product::create([
            'merchant_id' => $this->merchantId(),
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'category'    => $request->category,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'name'      => 'required|string|max:150',
            'price'     => 'required|numeric|min:0',
            'stock'     => 'required|integer|min:0',
            'category'  => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $produk = Product::where('merchant_id', $this->merchantId())->findOrFail($id);
        $produk->update([
            'name'      => $request->name,
            'price'     => $request->price,
            'stock'     => $request->stock,
            'category'  => $request->category,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function tambahStok(Request $request, int $id)
    {
        $request->validate(['jumlah' => 'required|integer|min:1|max:9999']);

        $produk = Product::where('merchant_id', $this->merchantId())->findOrFail($id);
        $produk->increment('stock', $request->jumlah);

        return back()->with('success', "Stok {$produk->name} ditambah {$request->jumlah}.");
    }

    public function destroy(int $id)
    {
        $produk = Product::where('merchant_id', $this->merchantId())->findOrFail($id);
        $produk->delete();

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
