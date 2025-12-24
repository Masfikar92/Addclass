<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Sample UMKM Owner
        User::create([
            'name' => 'UMKM Owner Demo',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role' => 'umkm_owner',
        ]);

        // Create Sample Categories
        $categories = ['Makanan & Minuman', 'Fashion', 'Kerajinan Tangan', 'Kecantikan', 'Jasa', 'Elektronik'];
        foreach ($categories as $category) {
            Category::create([
                'name' => $category,
                'slug' => \Illuminate\Support\Str::slug($category),
                'description' => 'Kategori untuk produk ' . strtolower($category),
            ]);
        }
    }
}
