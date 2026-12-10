<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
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

        foreach ($defaultCategories as $category) {
            Category::query()->firstOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
