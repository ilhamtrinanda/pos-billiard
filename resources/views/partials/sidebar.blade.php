{{-- resources/views/partials/sidebar.blade.php --}}
@php
    $user = auth()->user();
    $role = $user->role;
@endphp

{{-- Mobile Overlay --}}
<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen=false" class="fixed inset-0 bg-black/50 z-40 md:hidden"
    style="display:none;"></div>

<aside class="sidebar" :class="sidebarOpen ? 'open' : ''">

    {{-- Logo --}}
    <div class="sidebar-logo">
        <div class="icon">🎱</div>
        <div>
            <div class="brand">POS Billiard</div>
            <div class="brand-sub">
                @if ($role === 'superadmin')
                    Super Admin
                @elseif($role === 'admin')
                    Admin &mdash; {{ $user->merchant->name ?? '' }}
                @else
                    Kasir &mdash; {{ $user->merchant->name ?? '' }}
                @endif
            </div>
        </div>
    </div>

    {{-- Nav --}}
    <nav class="sidebar-nav">

        {{--  KASIR & ADMIN  --}}
        @if (in_array($role, ['kasir', 'admin']))
            <div class="nav-section">Operasional</div>

            <a href="{{ route('meja.index') }}" class="nav-item {{ ($activePage ?? '') === 'meja' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 5a1 1 0 011-1h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V5" />
                    <path d="M7 20h10" />
                </svg>
                Manajemen Meja
            </a>

            <a href="{{ route('meja.kelola') }}"
                class="nav-item {{ ($activePage ?? '') === 'kelola-meja' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                Kelola Meja
            </a>
        @endif

        {{--  ADMIN ONLY  --}}
        @if ($role === 'admin')
            <div class="nav-section">Manajemen</div>

            <a href="{{ route('admin.produk.index') }}"
                class="nav-item {{ ($activePage ?? '') === 'produk' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Produk / Barang
            </a>

            <a href="{{ route('admin.kasir.index') }}"
                class="nav-item {{ ($activePage ?? '') === 'kasir' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Manajemen Kasir
            </a>

            <div class="nav-section">Laporan</div>

            <a href="{{ route('admin.laporan.index') }}"
                class="nav-item {{ ($activePage ?? '') === 'laporan' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Laporan Transaksi
            </a>

            <div class="nav-section">Akun</div>

            <a href="{{ route('admin.dashboard') }}"
                class="nav-item {{ ($activePage ?? '') === 'dashboard' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>
        @endif

        {{--  SUPERADMIN  --}}
        @if ($role === 'superadmin')
            <div class="nav-section">Super Admin</div>

            <a href="{{ route('superadmin.dashboard') }}"
                class="nav-item {{ ($activePage ?? '') === 'sa-dashboard' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('superadmin.merchant.index') }}"
                class="nav-item {{ ($activePage ?? '') === 'sa-merchant' ? 'active' : '' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Kelola Merchant
            </a>
        @endif

    </nav>

    {{-- Footer: User info + logout --}}
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
            <div
                style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#ca8a04,#f59e0b);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;color:#0d1117;flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div style="min-width:0;">
                <div
                    style="font-size:12px;font-weight:600;color:#f1f5f9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $user->name }}</div>
                <div style="font-size:10px;color:#94a3b8;font-weight:500;">{{ ucfirst($role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-item"
                style="width:100%;border:none;background:none;cursor:pointer;text-align:left;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Keluar
            </button>
        </form>
    </div>

</aside>
