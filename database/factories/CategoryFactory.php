<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Men\'s Clothing',
                'Women\'s Clothing',
                'Kids Clothing',
                'Accessories',
                'Footwear',
                'Sportswear',
                'Formal Wear',
                'Casual Wear',
            ]),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
