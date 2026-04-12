<?php

namespace Database\Factories;

use App\Models\Order;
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
            'product_id' => \App\Models\Product::pluck('id')->random(),
            'customer_id' => \App\Models\Customer::pluck('id')->random(),
            'product_quantity' => fake()->numberBetween(1, 40),
            'order_status' => fake()->randomElement(['pending','processed','cancelled']),
            'order_date' => fake()->date()
             
        ];
    }
}
