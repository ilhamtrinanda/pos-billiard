<?php
// app/Http/Controllers/SuperAdmin/MerchantController.php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class MerchantController extends Controller
{
    public function index()
    {
        $merchants = Merchant::withCount(['users', 'tables', 'transactions'])
            ->latest()
            ->paginate(15);

        return view('superadmin.merchant.index', compact('merchants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:150',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string|max:255',
            'active_until'   => 'nullable|date|after:today',
            'admin_name'     => 'required|string|max:100',
            'admin_email'    => 'required|email|unique:users,email',
            'admin_password' => 'required|min:8',
        ]);

        $merchant = Merchant::create([
            'name'         => $request->name,
            'slug'         => Str::slug($request->name) . '-' . Str::random(4),
            'phone'        => $request->phone,
            'address'      => $request->address,
            'active_until' => $request->active_until,
            'status'       => 'active',
        ]);

        User::create([
            'merchant_id' => $merchant->id,
            'name'        => $request->admin_name,
            'email'       => $request->admin_email,
            'password'    => Hash::make($request->admin_password),
            'role'        => 'admin',
            'is_active'   => true,
        ]);

        return back()->with('success', "Merchant \"{$merchant->name}\" berhasil dibuat.");
    }

    public function toggleStatus(Merchant $merchant)
    {
        $merchant->update([
            'status' => $merchant->status === 'active' ? 'suspended' : 'active',
        ]);

        $label = $merchant->status === 'active' ? 'diaktifkan' : 'disuspend';
        return back()->with('success', "Merchant \"{$merchant->name}\" berhasil {$label}.");
    }

    public function destroy(Merchant $merchant)
    {
        $merchant->delete();
        return back()->with('success', "Merchant \"{$merchant->name}\" berhasil dihapus.");
    }
}
