<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(), // Otomatis bikin kategori dummy
            'name' => $this->faker->word(),
            'price' => $this->faker->numberBetween(10000, 5000000),
            'quantity' => $this->faker->numberBetween(1, 50),
        ];
    }
}