<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RealisticDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clear existing data (Except Users so you don't lose your admin accounts)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('order_items')->truncate();
        DB::table('payments')->truncate();
        DB::table('orders')->truncate();
        DB::table('products')->truncate();
        DB::table('customers')->truncate();
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Categories
        $catLips = DB::table('categories')->insertGetId(['name' => 'Lips', 'description' => 'Lipsticks, glosses, and tints', 'created_at' => now(), 'updated_at' => now()]);
        $catFace = DB::table('categories')->insertGetId(['name' => 'Face', 'description' => 'Foundations, blushes, and highlighters', 'created_at' => now(), 'updated_at' => now()]);
        $catEyes = DB::table('categories')->insertGetId(['name' => 'Eyes', 'description' => 'Palettes, mascaras, and eyeliners', 'created_at' => now(), 'updated_at' => now()]);
        $catSkin = DB::table('categories')->insertGetId(['name' => 'Skincare', 'description' => 'Serums, moisturizers, and treatments', 'created_at' => now(), 'updated_at' => now()]);
        $catTools = DB::table('categories')->insertGetId(['name' => 'Tools', 'description' => 'Brushes, sponges, and applicators', 'created_at' => now(), 'updated_at' => now()]);

        // 3. 65 Realistic Makeup Products with PHP Pricing
        $makeupProducts = [
            // --- LIPS (15 items) ---
            ['Lips', 'Velvet Matte Lipstick', 450.00, 50], ['Lips', 'Hydrating Lip Gloss', 350.00, 60], ['Lips', 'Satin Lip Tint', 400.00, 45],
            ['Lips', 'Liquid Lipstick', 550.00, 30], ['Lips', 'Lip Liner Pencil', 250.00, 80], ['Lips', 'Plumping Lip Oil', 450.00, 40],
            ['Lips', 'Sheer Lip Balm', 200.00, 100], ['Lips', 'Metallic Lip Cream', 500.00, 25], ['Lips', 'Lip and Cheek Tint', 380.00, 55],
            ['Lips', 'Long-Wear Lip Stain', 600.00, 20], ['Lips', 'Matte Lip Mud', 450.00, 40], ['Lips', 'Lip Plumper', 650.00, 30],
            ['Lips', 'Glossy Lip Plumper', 650.00, 40], ['Lips', 'Matte Lip Liner', 300.00, 70], ['Lips', 'Lip Sleeping Mask', 600.00, 70],

            // --- FACE (15 items) ---
            ['Face', 'Glow Serum Foundation', 1200.00, 30], ['Face', 'Matte Powder Blush', 850.00, 40], ['Face', 'Liquid Highlighter', 900.00, 35],
            ['Face', 'Full Coverage Concealer', 750.00, 50], ['Face', 'Setting Powder', 950.00, 45], ['Face', 'Cream Contour Stick', 800.00, 30],
            ['Face', 'Tinted Moisturizer', 1100.00, 25], ['Face', 'Setting Spray', 850.00, 60], ['Face', 'Bronzing Powder', 1000.00, 20],
            ['Face', 'Color Corrector', 600.00, 40], ['Face', 'BB Cream', 700.00, 50], ['Face', 'Liquid Blush', 750.00, 50],
            ['Face', 'Blurring Primer', 950.00, 45], ['Face', 'Baking Powder', 800.00, 35], ['Face', 'Luminous Foundation', 1350.00, 25],

            // --- EYES (16 items) ---
            ['Eyes', 'Rose Gold Eyeshadow Palette', 1500.00, 20], ['Eyes', 'Volumizing Mascara', 550.00, 70], ['Eyes', 'Liquid Eyeliner', 450.00, 80],
            ['Eyes', 'Kohl Eyeliner Pencil', 350.00, 90], ['Eyes', 'Brow Gel', 400.00, 60], ['Eyes', 'Micro Brow Pencil', 500.00, 75],
            ['Eyes', 'Shimmer Eyeshadow Duo', 850.00, 30], ['Eyes', 'Length & Curl Mascara', 600.00, 55], ['Eyes', 'Glitter Eyeshadow', 450.00, 40],
            ['Eyes', 'Smudge-Proof Eyeliner', 400.00, 65], ['Eyes', 'Neutral Nude Palette', 1800.00, 25], ['Eyes', 'White Eyeliner', 300.00, 50],
            ['Eyes', 'Precision Eyeliner Brush', 350.00, 60], ['Eyes', 'Eyeshadow Base', 450.00, 55], ['Eyes', 'Liquid Glitter', 450.00, 45],
            ['Eyes', 'Waterproof Mascara', 650.00, 50],

            // --- SKINCARE (12 items) ---
            ['Skincare', 'Hydrating Face Mist', 650.00, 60], ['Skincare', 'Vitamin C Serum', 1200.00, 30], ['Skincare', 'Gentle Foam Cleanser', 550.00, 80],
            ['Skincare', 'Niacinamide Toner', 700.00, 45], ['Skincare', 'Hyaluronic Acid Moisturizer', 950.00, 40], ['Skincare', 'Sunscreen SPF 50', 800.00, 100],
            ['Skincare', 'Micellar Cleansing Water', 450.00, 60], ['Skincare', 'Retinol Night Cream', 1500.00, 20], ['Skincare', 'Clay Detox Mask', 850.00, 35],
            ['Skincare', 'Rose Water Toner', 600.00, 50], ['Skincare', 'Aloe Vera Gel', 350.00, 90], ['Skincare', 'Centella Blemish Cream', 900.00, 30],

            // --- TOOLS (5 items) ---
            ['Tools', 'Beauty Sponge', 250.00, 100], ['Tools', 'Foundation Brush', 450.00, 50], ['Tools', 'Blush Brush', 400.00, 45],
            ['Tools', 'Eyeshadow Blending Brush', 300.00, 60], ['Tools', 'Lash Curler', 350.00, 40]
        ];

        $categories = ['Lips' => $catLips, 'Face' => $catFace, 'Eyes' => $catEyes, 'Skincare' => $catSkin, 'Tools' => $catTools];

        foreach ($makeupProducts as $index => $p) {
            DB::table('products')->insert([
                'category_id' => $categories[$p[0]],
                'name' => $p[1],
                'sku' => 'MKP-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'price' => $p[2],
                'stock_quantity' => $p[3],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 4. Made-Up Names
        $madeUpNames = [
            'Haris Usman', 'Jeany Ann Butalid', 'Ash Lascuna', 'Jovy Maala', 'JonRoy Gapusan', 
            'Vincent Torejas', 'Clarence Monggas', 'Sofia Tamayo', 'John Paul Diuyan',
            'Janna Rhea Ybanez', 'Mark Villanueva', 'Sarah Lim', 'Miguel Torres', 'Chloe Grace', 
            'Liam Cruz', 'Emma Santos', 'Noah Reyes', 'Isabella Garcia', 'Lucas Mendoza', 
            'Mia Ramos', 'Ethan Flores', 'Ava Bautista', 'Daniel Navarro', 'Zoe Aquino',
            'Gabriel David', 'Patricia Cruz', 'Rafael Santos', 'Bea Alonzo', 'Kian Mercado', 'Trisha Cortez'
        ];

        $cities = ['Quezon City', 'Makati', 'Taguig', 'Pasig', 'Mandaluyong', 'Manila', 'Cebu City', 'Davao City', 'Baguio', 'Iloilo'];

        $customerIds = [];
        foreach ($madeUpNames as $name) {
            $customerIds[] = DB::table('customers')->insertGetId([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '', $name)) . '@gmail.com',
                'phone' => '+639' . rand(10, 99) . rand(100, 999) . rand(1000, 9999),
                'address' => rand(1, 999) . ' ' . $cities[array_rand($cities)] . ', Philippines',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5. Generate 60 Realistic Orders
        $paymentMethods = ['GCash', 'Maya', 'Credit Card', 'Cash on Delivery', 'Bank Transfer'];
        $productIds = DB::table('products')->pluck('id')->toArray();
        $prices = DB::table('products')->pluck('price', 'id')->toArray();

        for ($i = 0; $i < 60; $i++) {
            $customerId = $customerIds[array_rand($customerIds)];
            $orderDate = now()->startOfYear()->addDays(rand(0, 300)); // Spread across the year
            $status = ['pending', 'delivered', 'delivered', 'delivered', 'cancelled'][rand(0, 4)]; 
            
            $numItems = rand(1, 4); // 1 to 4 items per order
            $orderProductIds = array_rand(array_flip($productIds), $numItems);
            if (!is_array($orderProductIds)) $orderProductIds = [$orderProductIds]; 

            $totalAmount = 0;
            $orderItems = [];

            foreach ($orderProductIds as $pid) {
                $qty = rand(1, 2); // 1 to 2 quantity
                $price = $prices[$pid];
                $subtotal = $qty * $price;
                $totalAmount += $subtotal;
                $orderItems[] = [
                    'product_id' => $pid,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $orderId = DB::table('orders')->insertGetId([
                'customer_id' => $customerId,
                'user_id' => 2, 
                'order_date' => $orderDate,
                'total_amount' => $totalAmount,
                'status' => $status,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            foreach ($orderItems as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);

                DB::table('products')->where('id', $item['product_id'])->decrement('stock_quantity', $item['quantity']);
            }

            if ($status === 'delivered') {
                DB::table('payments')->insert([
                    'order_id' => $orderId,
                    'payment_date' => $orderDate->copy()->addHours(rand(1, 24)),
                    'amount_paid' => $totalAmount,
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }
        }
    }
}