<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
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
            'order_number' => fake()->unique()->bothify('PO-#####'),
            'order_date' => Carbon::now(),
            'total_amount' => fake()->numberBetween(100000, 1000000),
            'notes' => fake()->sentence(),
            'status' => 'submitted',
        ];
    }
}
