<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Medicine>
 */
class MedicineFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Produk '.fake()->unique()->numerify('####'),
            'price' => fake()->numberBetween(1, 100) * 1000,
            'description' => 'Deskripsi produk uji.',
            'expired' => now()->addYear()->toDateString(),
            'medicine_image' => null,
            'category_id' => Category::factory(),
        ];
    }

    public function expired(): static
    {
        return $this->state(fn () => ['expired' => now()->subDay()->toDateString()]);
    }
}
