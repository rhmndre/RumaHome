<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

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
            'user_id' => User::factory(),
            'order_number' => 'RH'.fake()->unique()->numerify('########'),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'shipping_address' => fake()->address(),
            'notes' => null,
            'status' => 'pending',
            'total' => fake()->randomFloat(2, 1, 1000000),
        ];
    }
}
