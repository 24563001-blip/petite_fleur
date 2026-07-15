<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin Contoh
        User::create([
            'name' => 'Admin Catering',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Buat Data Kategori
        $nasiBox = Category::create(['name' => 'Nasi Box']);
        $prasmanan = Category::create(['name' => 'Paket Prasmanan']);

        // 3. Buat Data Menu Kategori Nasi Box
        Menu::create([
            'category_id' => $nasiBox->id,
            'name' => 'Nasi Box Ayam Bakar',
            'description' => 'Nasi, Ayam Bakar, Tahu, Tempe, Sambal, Lalapan, Kerupuk',
            'price' => 25000,
            'image' => null,
        ]);

        Menu::create([
            'category_id' => $nasiBox->id,
            'name' => 'Nasi Box Rendang Daging',
            'description' => 'Nasi, Rendang Sapi, Sayur Nangka, Sambal Hijau',
            'price' => 30000,
            'image' => null,
        ]);

        // 4. Buat Data Menu Kategori Prasmanan
        Menu::create([
            'category_id' => $prasmanan->id,
            'name' => 'Paket Prasmanan Standard',
            'description' => 'Nasi Putih, Sop Kimlo, Ayam Goreng Mentega, Kakap Asam Manis, Es Sarang Burung',
            'price' => 55000,
            'image' => null,
        ]);
    }
}