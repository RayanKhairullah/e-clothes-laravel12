<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 100, 2000);
        $tax = $subtotal * 0.1;
        $discount = fake()->randomFloat(2, 0, $subtotal * 0.1);
        $shippingCost = fake()->randomFloat(2, 0, 50);
        $total = $subtotal + $tax - $discount + $shippingCost;

        return [
            'order_number' => 'ORD-' . strtoupper(fake()->unique()->bothify('####??##')),
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('08##########'),
            'subtotal' => round($subtotal, 2),
            'tax' => round($tax, 2),
            'discount' => round($discount, 2),
            'shipping_cost' => round($shippingCost, 2),
            'total' => round($total, 2),
            'payment_method' => fake()->randomElement(['cash', 'card', 'qris', 'gopay', 'ovo', 'bank_transfer']),
            'payment_status' => fake()->randomElement(['pending', 'paid', 'refunded']),
            'status' => fake()->randomElement(['completed', 'cancelled', 'refunded']),
            'order_type' => fake()->randomElement(['online', 'offline']),
            'loyalty_points_earned' => fake()->numberBetween(0, 100),
            'loyalty_points_used' => fake()->numberBetween(0, 50),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
