<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        // ==========================
        // User
        // ==========================
        User::updateOrCreate(
            ['email' => 'admin@smkn4.sch.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@smkn4.sch.id'],
            [
                'name' => 'Staff Inventaris',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        // ==========================
        // Kategori
        // ==========================
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Laptop, Proyektor, Printer'
            ],
            [
                'name' => 'Furniture',
                'description' => 'Meja, Kursi, Lemari'
            ],
            [
                'name' => 'ATK',
                'description' => 'Alat Tulis Kantor'
            ],
            [
                'name' => 'Olahraga',
                'description' => 'Peralatan Olahraga'
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        // ==========================
        // Barang
        // ==========================
        $items = [

            [
                'code' => 'ELK-001',
                'name' => 'Laptop ASUS Vivobook',
                'category' => 'Elektronik',
                'stock' => 15,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'ELK-002',
                'name' => 'Proyektor Epson',
                'category' => 'Elektronik',
                'stock' => 5,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'ELK-003',
                'name' => 'Printer HP LaserJet',
                'category' => 'Elektronik',
                'stock' => 8,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'ELK-004',
                'name' => 'Mouse Wireless Logitech',
                'category' => 'Elektronik',
                'stock' => 20,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'ELK-005',
                'name' => 'Keyboard Mechanical',
                'category' => 'Elektronik',
                'stock' => 18,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'FRN-001',
                'name' => 'Meja Guru',
                'category' => 'Furniture',
                'stock' => 30,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'FRN-002',
                'name' => 'Kursi Siswa',
                'category' => 'Furniture',
                'stock' => 120,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'FRN-003',
                'name' => 'Lemari Arsip',
                'category' => 'Furniture',
                'stock' => 10,
                'unit' => 'Unit',
                'condition' => 'rusak_ringan',
            ],

            [
                'code' => 'OLA-001',
                'name' => 'Bola Basket',
                'category' => 'Olahraga',
                'stock' => 6,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

            [
                'code' => 'OLA-002',
                'name' => 'Net Voli',
                'category' => 'Olahraga',
                'stock' => 3,
                'unit' => 'Unit',
                'condition' => 'baik',
            ],

        ];

        foreach ($items as $item) {

            $category = Category::where('name', $item['category'])->first();

            Item::updateOrCreate(
                [
                    'code' => $item['code']
                ],
                [
                    'name' => $item['name'],
                    'category_id' => $category->id,
                    'stock' => $item['stock'],
                    'unit' => $item['unit'],
                    'condition' => $item['condition'],
                    'location' => null,
                    'description' => null,
                    'image' => null,
                ]
            );
        }

        // ==========================
        // Peminjaman
        // ==========================

        $borrowings = [

            [
                'borrower_name' => 'Ahmad Rizki',
                'item_code' => 'ELK-001',
                'quantity' => 1,
                'days_ago' => 5,
                'due_days' => 2,
                'status' => 'dipinjam',
            ],

            [
                'borrower_name' => 'Siti Nurhaliza',
                'item_code' => 'ELK-002',
                'quantity' => 1,
                'days_ago' => 10,
                'due_days' => -3,
                'status' => 'dipinjam',
            ],

            [
                'borrower_name' => 'Budi Santoso',
                'item_code' => 'FRN-003',
                'quantity' => 2,
                'days_ago' => 15,
                'due_days' => -8,
                'return_days' => -9,
                'status' => 'dikembalikan',
            ],

        ];

        foreach ($borrowings as $borrow) {

            $item = Item::where('code', $borrow['item_code'])->first();

            if (!$item) {
                continue;
            }

            Borrowing::create([
                'item_id' => $item->id,
                'borrower_name' => $borrow['borrower_name'],
                'borrower_phone' => null,
                'quantity' => $borrow['quantity'],
                'borrow_date' => Carbon::now()->subDays($borrow['days_ago']),
                'due_date' => Carbon::now()->addDays($borrow['due_days']),
                'return_date' => isset($borrow['return_days'])
                    ? Carbon::now()->addDays($borrow['return_days'])
                    : null,
                'status' => $borrow['status'],
                'notes' => null,
            ]);
        }
    }
}