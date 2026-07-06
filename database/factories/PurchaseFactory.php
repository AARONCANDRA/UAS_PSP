<?php

namespace Database\Factories;

use App\Models\Purchase;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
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
            'purchase_number' => fake()->unique()->bothify('PB-#####'),
            'purchase_date' => Carbon::now(),
            'supplier_name' => fake()->company(),
            'total_amount' => fake()->numberBetween(100000, 1000000),
            'notes' => fake()->sentence(),
            'status' => 'confirmed',
        ];
    }
}
