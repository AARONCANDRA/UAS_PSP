<?php

namespace Database\Factories;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'sale_number' => fake()->unique()->bothify('SL-#####'),
            'sale_date' => Carbon::now(),
            'total_amount' => fake()->numberBetween(100000, 1000000),
            'notes' => fake()->sentence(),
            'status' => 'confirmed',
        ];
    }
}
