<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use App\Models\Merchant;
use App\Models\User;
use App\Models\Table;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'merchant_id' => null,
            'name'        => 'Super Admin',
            'email'       => 'superadmin@gmail.com',
            'password'    => Hash::make('password'),
            'role'        => 'superadmin',
        ]);

        // Demo Merchant
        $merchant = Merchant::create([
            'name'         => 'Billiard Tes',
            'slug'         => 'billiard-tes',
            'address'      => 'Jl. Raya No. 1',
            'phone'        => '08123456789',
            'status'       => 'active',
            'active_until' => now()->addYear(),
        ]);

        // Admin Merchant
        User::create([
            'merchant_id' => $merchant->id,
            'name'        => 'Admin',
            'email'       => 'admin@gmail.com',
            'password'    => Hash::make('password'),
            'role'        => 'admin',
        ]);

        // Kasir
        User::create([
            'merchant_id' => $merchant->id,
            'name'        => 'Kasir 1',
            'email'       => 'kasir@gmail.com',
            'password'    => Hash::make('password'),
            'role'        => 'kasir',
        ]);

        // Meja
        foreach (range(1, 6) as $i) {
            Table::create([
                'merchant_id'    => $merchant->id,
                'name'           => "Meja $i",
                'price_per_hour' => 20000,
                'status'         => 'available',
                'sort_order'     => $i,
            ]);
        }

        // Produk
        $products = [
            ['name' => 'Aqua 600ml', 'price' => 5000,  'stock' => 50, 'category' => 'minuman'],
            ['name' => 'Teh Botol',  'price' => 5000,  'stock' => 40, 'category' => 'minuman'],
            ['name' => 'Kopi Hitam', 'price' => 8000,  'stock' => 30, 'category' => 'minuman'],
            ['name' => 'Roti Bakar', 'price' => 12000, 'stock' => 20, 'category' => 'makanan'],
            ['name' => 'Indomie',    'price' => 15000, 'stock' => 25, 'category' => 'makanan'],
            ['name' => 'Rokok Surya', 'price' => 25000, 'stock' => 30, 'category' => 'lainnya'],
        ];

        foreach ($products as $p) {
            Product::create(array_merge($p, [
                'merchant_id' => $merchant->id,
                'is_active'   => true,
            ]));
        }
    }
}
