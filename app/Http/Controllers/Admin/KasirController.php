<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    private function merchantId(): int
    {
        return Auth::user()->merchant_id;
    }

    public function index()
    {
        $kasir = User::where('merchant_id', $this->merchantId())
            ->where('role', 'kasir')
            ->withCount('transactions')
            ->latest()
            ->get();

        return view('admin.kasir.index', compact('kasir'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'merchant_id' => $this->merchantId(),
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => 'kasir',
            'is_active'   => true,
        ]);

        return back()->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function toggleStatus(int $id)
    {
        $kasir = User::where('merchant_id', $this->merchantId())
            ->where('role', 'kasir')
            ->findOrFail($id);

        $kasir->update(['is_active' => !$kasir->is_active]);

        $status = $kasir->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kasir {$kasir->name} berhasil {$status}.");
    }

    public function resetPassword(Request $request, int $id)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $kasir = User::where('merchant_id', $this->merchantId())
            ->where('role', 'kasir')
            ->findOrFail($id);

        $kasir->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Password {$kasir->name} berhasil direset.");
    }

    public function destroy(int $id)
    {
        $kasir = User::where('merchant_id', $this->merchantId())
            ->where('role', 'kasir')
            ->findOrFail($id);

        $kasir->delete();

        return back()->with('success', 'Akun kasir berhasil dihapus.');
    }
}
