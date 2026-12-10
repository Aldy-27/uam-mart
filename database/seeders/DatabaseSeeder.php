<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@uammart.test'],
            [
                'name' => 'Admin Kasir UAM Mart',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN_KASIR,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pemilik@uammart.test'],
            [
                'name' => 'Pemilik Kopma',
                'password' => Hash::make('password'),
                'role' => User::ROLE_PEMILIK,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $defaultCategories = [
            ['name' => 'Makanan & Camilan', 'description' => 'Makanan ringan, roti, dan camilan harian'],
            ['name' => 'Minuman', 'description' => 'Air mineral, minuman dingin, dan minuman kemasan'],
            ['name' => 'Alat Tulis (ATK)', 'description' => 'Pulpen, buku tulis, map, dan perlengkapan kuliah'],
            ['name' => 'Kebutuhan Harian', 'description' => 'Tisu, sabun, perlengkapan pribadi mahasiswa'],
        ];

        $categories = [];
        foreach ($defaultCategories as $category) {
            $categories[$category['name']] = Category::query()->firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true,
                ],
            );
        }

        Vendor::query()->firstOrCreate(
            ['code' => 'VND-001'],
            [
                'type' => Vendor::TYPE_VENDOR,
                'name' => 'CV Sumber Makmur Grosir',
                'whatsapp' => '081234567890',
                'address' => 'Jl. Pendidikan No. 12',
                'notes' => 'Pemasok utama minuman dan ATK Kopma',
                'is_active' => true,
            ],
        );

        $penitip = Vendor::query()->firstOrCreate(
            ['code' => 'PNT-001'],
            [
                'type' => Vendor::TYPE_PENITIP,
                'name' => 'Dapur Bu Sari (UMKM Mahasiswa)',
                'whatsapp' => '085612345678',
                'address' => 'Kantin Mahasiswa Blok B',
                'notes' => 'Penitip keripik dan camilan harian',
                'is_active' => true,
            ],
        );

        Product::query()->firstOrCreate(
            ['code' => 'KPM-001'],
            [
                'name' => 'Air Mineral 600ml',
                'category_id' => $categories['Minuman']->id,
                'unit' => 'botol',
                'ownership_type' => Product::OWNERSHIP_KOPMA,
                'purchase_price' => 3000,
                'moving_average_cost' => 0,
                'consignment_price' => 0,
                'selling_price' => 4500,
                'stock' => 0,
                'min_stock' => 10,
                'is_active' => true,
            ],
        );

        Product::query()->firstOrCreate(
            ['code' => 'KPM-002'],
            [
                'name' => 'Pulpen Gel Hitam 0.5mm',
                'category_id' => $categories['Alat Tulis (ATK)']->id,
                'unit' => 'pcs',
                'ownership_type' => Product::OWNERSHIP_KOPMA,
                'purchase_price' => 2500,
                'moving_average_cost' => 0,
                'consignment_price' => 0,
                'selling_price' => 4000,
                'stock' => 0,
                'min_stock' => 5,
                'is_active' => true,
            ],
        );

        Product::query()->firstOrCreate(
            ['code' => 'TTP-001'],
            [
                'name' => 'Keripik Singkong Pedas 100g',
                'category_id' => $categories['Makanan & Camilan']->id,
                'unit' => 'bungkus',
                'ownership_type' => Product::OWNERSHIP_TITIPAN,
                'consignor_id' => $penitip->id,
                'purchase_price' => 0,
                'moving_average_cost' => 0,
                'consignment_price' => 5000,
                'selling_price' => 6500,
                'stock' => 0,
                'min_stock' => 0,
                'is_active' => true,
            ],
        );
    }
}
