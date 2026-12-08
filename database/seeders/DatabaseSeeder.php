<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        DB::table('users')->insert([
            ['name' => 'Rose Morgan', 'email' => 'rose@ordelle.com', 'password' => Hash::make('password'), 'role' => 'admin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Alex Kim', 'email' => 'alex@ordelle.com', 'password' => Hash::make('password'), 'role' => 'clerk', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 2. Customers
        DB::table('customers')->insert([
            ['name' => 'Marina Woods', 'email' => 'marina@example.com', 'phone' => '(415) 555-0120', 'address' => '123 Rose Ave, NY', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eleanor Pena', 'email' => 'eleanor@example.com', 'phone' => '(212) 555-0164', 'address' => '456 Blush St, CA', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jenny Wilson', 'email' => 'jenny@example.com', 'phone' => '(323) 555-0188', 'address' => '789 Lavender Blvd, TX', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Categories (Makeup)
        DB::table('categories')->insert([
            ['name' => 'Lips', 'description' => 'Lipsticks and glosses', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Face', 'description' => 'Foundations and blushes', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eyes', 'description' => 'Palettes and mascaras', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 4. Products (Makeup)
        DB::table('products')->insert([
            ['category_id' => 1, 'name' => 'Velvet Matte Lipstick', 'sku' => 'VML-001', 'price' => 25.00, 'stock_quantity' => 50, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 2, 'name' => 'Glow Serum Foundation', 'sku' => 'GSF-002', 'price' => 42.00, 'stock_quantity' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 3, 'name' => 'Rose Gold Eyeshadow Palette', 'sku' => 'RGP-003', 'price' => 55.00, 'stock_quantity' => 20, 'created_at' => now(), 'updated_at' => now()],
            ['category_id' => 1, 'name' => 'Hydrating Lip Gloss', 'sku' => 'HLG-004', 'price' => 18.00, 'stock_quantity' => 60, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}