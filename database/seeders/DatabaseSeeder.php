<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Reset Storage Gambar (Opsional: Hapus folder lama agar bersih)
        Storage::deleteDirectory('public/products');
        Storage::makeDirectory('public/products');

        // 2. Buat User Admin untuk Login Filament
        User::factory()->create([
            'name' => 'Admin Tokoku',
            'email' => 'admin@tokoku.com',
            'password' => bcrypt('password'), // Password default
        ]);

        // 3. Daftar Kategori Realistis
        $categories = [
            'Elektronik & Gadget',
            'Fashion Pria',
            'Fashion Wanita',
            'Sepatu & Sneaker',
            'Hobi & Koleksi',
            'Peralatan Rumah',
        ];

        foreach ($categories as $catName) {
            // Buat Kategori
            $category = Category::create([
                'name' => $catName,
                'slug' => Str::slug($catName),
            ]);

            // Buat 10 Produk untuk setiap Kategori
            Product::factory()->count(20)->create([
                'category_id' => $category->id,
                // Kita override namanya agar agak nyambung dengan kategori (sedikit random tapi oke)
                'name' => fn() => ucfirst($category->name) . ' ' . fake()->words(2, true) . ' ' . fake()->biasedNumberBetween(100, 999),

                // LOGIKA GAMBAR DUMMY (Placeholder)
                // Kita gunakan layanan placehold.co untuk membuat gambar dummy simple
                // File akan disimpan sebagai text url atau didownload.
                // Disini kita biarkan null agar loading cepat,
                // TAPI jika Anda ingin gambar, uncomment baris di bawah ini (butuh koneksi internet saat seeding):

                'image' => 'products/default.jpeg'
            ]);
        }
    }
}
