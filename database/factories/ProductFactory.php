<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true); // Nama produk 3 kata

        return [
            'category_id' => Category::factory(), // Default relasi (nanti kita override di Seeder)
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'price' => $this->faker->numberBetween(50, 2000) * 1000, // Harga kelipatan 1000 (50rb - 2jt)
            'stock' => $this->faker->numberBetween(0, 50), // Ada kemungkinan stok 0 (habis)
            'description' => $this->faker->paragraphs(3, true),
            'is_active' => true,
            'image' => null, // Kita biarkan null dulu, atau nanti diisi placeholder
        ];
    }
}
