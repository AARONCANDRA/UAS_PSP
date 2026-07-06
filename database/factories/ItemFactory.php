<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => \App\Models\Category::factory(),
            'sku' => fake()->unique()->bothify('SKU-###'),
            'name' => fake()->words(2, true),
            'description' => fake()->sentence(),
            'sale_price' => fake()->numberBetween(10000, 500000),
            'purchase_price' => fake()->numberBetween(5000, 400000),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'photo_path' => null,
            'status' => 'active',
        ];
    }
}
