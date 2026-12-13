<?php

namespace Database\Factories;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'nama_menu' => fake()->unique()->words(3, true),
            'kategori' => fake()->randomElement(Menu::KATEGORI),
            'harga' => fake()->numberBetween(10, 100) * 1000,
            'deskripsi' => fake()->sentence(12),
            'gambar' => 'menu/placeholder-test.jpg',
            'is_rekomendasi' => fake()->boolean(25),
            'level_pedas' => fake()->numberBetween(0, 3),
        ];
    }
}
