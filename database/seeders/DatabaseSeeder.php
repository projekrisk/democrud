<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@kasirku.test'],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $kasir = User::query()->updateOrCreate(
            ['email' => 'kasir@kasirku.test'],
            [
                'name' => 'Budi Kasir',
                'role' => 'kasir',
                'password' => Hash::make('password'),
            ]
        );

        $categories = [
            'Makanan' => Category::query()->updateOrCreate(
                ['slug' => 'makanan'],
                ['name' => 'Makanan', 'description' => 'Menu makanan berat dan siap saji', 'is_active' => true]
            ),
            'Minuman' => Category::query()->updateOrCreate(
                ['slug' => 'minuman'],
                ['name' => 'Minuman', 'description' => 'Minuman dingin, kopi, dan teh', 'is_active' => true]
            ),
            'Snack & Roti' => Category::query()->updateOrCreate(
                ['slug' => 'snack-roti'],
                ['name' => 'Snack & Roti', 'description' => 'Camilan ringan dan aneka roti', 'is_active' => true]
            ),
            'Kebutuhan Harian' => Category::query()->updateOrCreate(
                ['slug' => 'kebutuhan-harian'],
                ['name' => 'Kebutuhan Harian', 'description' => 'Produk kebutuhan rumah tangga', 'is_active' => true]
            ),
        ];

        $productsData = [
            ['Makanan', 'MKN-001', '899100100001', 'Nasi Goreng Spesial', 25000, 15000, 40, 5, 'porsi'],
            ['Makanan', 'MKN-002', '899100100002', 'Mie Ayam Bakso', 20000, 12000, 35, 5, 'porsi'],
            ['Makanan', 'MKN-003', '899100100003', 'Ayam Geprek Sambal Matah', 23000, 14000, 28, 5, 'porsi'],
            ['Minuman', 'MNM-001', '899100200001', 'Es Teh Manis', 6000, 2000, 100, 10, 'gelas'],
            ['Minuman', 'MNM-002', '899100200002', 'Kopi Susu Gula Aren', 18000, 9000, 50, 10, 'gelas'],
            ['Minuman', 'MNM-003', '899100200003', 'Air Mineral 600ml', 4000, 2500, 120, 15, 'botol'],
            ['Snack & Roti', 'SNK-001', '899100300001', 'Roti Bakar Cokelat Keju', 15000, 8000, 25, 5, 'porsi'],
            ['Snack & Roti', 'SNK-002', '899100300002', 'Kentang Goreng', 14000, 7000, 30, 5, 'porsi'],
            ['Snack & Roti', 'SNK-003', '899100300003', 'Keripik Singkong Balado', 10000, 6000, 4, 5, 'bungkus'],
            ['Kebutuhan Harian', 'KBH-001', '899100400001', 'Sabun Mandi Cair 250ml', 22000, 17000, 18, 5, 'botol'],
            ['Kebutuhan Harian', 'KBH-002', '899100400002', 'Minyak Goreng 1 Liter', 19500, 16500, 3, 5, 'botol'],
            ['Kebutuhan Harian', 'KBH-003', '899100400003', 'Gula Pasir 1 Kg', 17500, 15000, 24, 5, 'kg'],
        ];

        $products = [];
        foreach ($productsData as [$catName, $sku, $barcode, $name, $price, $cost, $stock, $minStock, $unit]) {
            $products[] = Product::query()->updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $categories[$catName]->id,
                    'barcode' => $barcode,
                    'name' => $name,
                    'price' => $price,
                    'cost_price' => $cost,
                    'stock' => $stock,
                    'min_stock' => $minStock,
                    'unit' => $unit,
                    'is_active' => true,
                ]
            );
        }

        $customers = [
            Customer::query()->updateOrCreate(['phone' => '081234567891'], ['name' => 'Siti Aminah', 'email' => 'siti@example.com', 'address' => 'Jl. Sudirman No. 12']),
            Customer::query()->updateOrCreate(['phone' => '081234567892'], ['name' => 'Andi Pratama', 'email' => 'andi@example.com', 'address' => 'Jl. Ahmad Yani No. 45']),
            Customer::query()->updateOrCreate(['phone' => '081234567893'], ['name' => 'Dewi Lestari', 'email' => 'dewi@example.com', 'address' => 'Jl. Diponegoro No. 8']),
        ];

        if (Transaction::query()->count() === 0) {
            for ($day = 3; $day >= 0; $day--) {
                $createdAt = now()->subDays($day)->setTime(10 + $day, 15);
                $p1 = $products[0];
                $p2 = $products[4];
                $subtotal = ($p1->price * 2) + ($p2->price * 1);

                $trx = Transaction::create([
                    'invoice_number' => 'INV-' . $createdAt->format('Ymd') . '-0001',
                    'user_id' => $day % 2 === 0 ? $kasir->id : $admin->id,
                    'customer_id' => $customers[$day % count($customers)]->id,
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'tax' => 0,
                    'total' => $subtotal,
                    'paid_amount' => 100000,
                    'change_amount' => 100000 - $subtotal,
                    'payment_method' => $day === 0 ? 'qris' : 'tunai',
                    'status' => 'selesai',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $trx->items()->createMany([
                    [
                        'product_id' => $p1->id,
                        'product_name' => $p1->name,
                        'unit_price' => $p1->price,
                        'quantity' => 2,
                        'subtotal' => $p1->price * 2,
                    ],
                    [
                        'product_id' => $p2->id,
                        'product_name' => $p2->name,
                        'unit_price' => $p2->price,
                        'quantity' => 1,
                        'subtotal' => $p2->price,
                    ],
                ]);
            }
        }
    }
}
