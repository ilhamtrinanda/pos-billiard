<?php
// app/Http/Middleware/CheckMerchantActive.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckMerchantActive
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        // Superadmin bebas akses
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }

        // Cek merchant aktif
        if (!$user || !$user->merchant || !$user->merchant->isActive()) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun merchant tidak aktif atau masa langganan habis.']);
        }

        return $next($request);
    }
}
