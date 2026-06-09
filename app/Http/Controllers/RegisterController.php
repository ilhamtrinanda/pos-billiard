<?php
// app/Http/Controllers/RegisterController.php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard.redirect');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'merchant_name' => 'required|string|max:150',
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:8|confirmed',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'agree'         => 'accepted',
        ], [
            'merchant_name.required' => 'Nama tempat billiard wajib diisi.',
            'name.required'          => 'Nama lengkap wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.unique'           => 'Email sudah terdaftar, gunakan email lain.',
            'password.min'           => 'Password minimal 8 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
            'agree.accepted'         => 'Anda harus menyetujui syarat & ketentuan.',
        ]);

        // Buat merchant baru
        $merchant = Merchant::create([
            'name'         => $request->merchant_name,
            'slug'         => Str::slug($request->merchant_name) . '-' . Str::random(5),
            'phone'        => $request->phone,
            'address'      => $request->address,
            'status'       => 'active',
            'active_until' => now()->addDays(30), // trial 30 hari
        ]);

        // Buat akun admin untuk merchant ini
        $user = User::create([
            'merchant_id' => $merchant->id,
            'name'        => $request->name,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role'        => 'admin',
            'is_active'   => true,
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')
            ->with('success', "Selamat datang, {$user->name}! Akun Anda berhasil dibuat. Nikmati trial 30 hari gratis.");
    }
}
