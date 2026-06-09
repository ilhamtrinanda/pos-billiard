<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\KasirController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\SuperAdmin\MerchantController;

// ── LANDING PAGE ──────────────────────────────────────────────────────────────
Route::get('/', fn() => view('landing.index'))->name('landing');

// ── AUTH (guest only) ─────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class,    'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class,    'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ── REDIRECT SETELAH LOGIN (berdasarkan role) ─────────────────────────────────
Route::get('/dashboard', function () {
    $user = auth()->user();
    return match ($user->role) {
        'superadmin' => redirect()->route('superadmin.dashboard'),
        'admin'      => redirect()->route('admin.dashboard'),
        default      => redirect()->route('meja.index'),
    };
})->middleware('auth')->name('dashboard.redirect');

// ── KASIR & ADMIN: Meja ───────────────────────────────────────────────────────
Route::middleware(['auth', 'merchant.active', 'role:admin,kasir'])
    ->group(function () {
        Route::get('/meja',         [MejaController::class, 'index'])->name('meja.index');
        Route::get('/meja/kelola',  [MejaController::class, 'kelola'])->name('meja.kelola');
        Route::post('/meja',        [MejaController::class, 'store'])->name('meja.store');
        Route::put('/meja/{id}',    [MejaController::class, 'update'])->name('meja.update');
        Route::delete('/meja/{id}', [MejaController::class, 'destroy'])->name('meja.destroy');

        // AJAX endpoints meja
        Route::post('/meja/on/{id}',      [MejaController::class, 'on']);
        Route::get('/meja/off/{id}',      [MejaController::class, 'off']);
        Route::post('/meja/tambah-waktu', [MejaController::class, 'tambahWaktu']);
        Route::get('/meja/cart/{id}',     [MejaController::class, 'cart']);
        Route::post('/meja/item/add',     [MejaController::class, 'addItem']);
        Route::post('/meja/item/remove',  [MejaController::class, 'removeItem']);
        Route::post('/meja/bayar',        [MejaController::class, 'bayar']);
        Route::get('/meja/{id}/card',     [MejaController::class, 'cardData']);
    });

// ── ADMIN ─────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'merchant.active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // Produk
        Route::get('/produk',            [ProdukController::class, 'index'])->name('produk.index');
        Route::post('/produk',           [ProdukController::class, 'store'])->name('produk.store');
        Route::put('/produk/{id}',       [ProdukController::class, 'update'])->name('produk.update');
        Route::post('/produk/{id}/stok', [ProdukController::class, 'tambahStok'])->name('produk.stok');
        Route::delete('/produk/{id}',    [ProdukController::class, 'destroy'])->name('produk.destroy');

        // Kasir
        Route::get('/kasir',                      [KasirController::class, 'index'])->name('kasir.index');
        Route::post('/kasir',                     [KasirController::class, 'store'])->name('kasir.store');
        Route::post('/kasir/{id}/toggle',         [KasirController::class, 'toggleStatus'])->name('kasir.toggle');
        Route::post('/kasir/{id}/reset-password', [KasirController::class, 'resetPassword'])->name('kasir.reset');
        Route::delete('/kasir/{id}',              [KasirController::class, 'destroy'])->name('kasir.destroy');

        // Laporan
        Route::get('/laporan',        [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    });

// ── SUPERADMIN ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', fn() => view('superadmin.dashboard'))->name('dashboard');
        Route::resource('merchant', MerchantController::class)->except(['edit', 'show']);
        Route::post('merchant/{merchant}/toggle', [MerchantController::class, 'toggleStatus'])
            ->name('merchant.toggle');
    });
