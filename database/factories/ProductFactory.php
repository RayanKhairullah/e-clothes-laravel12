<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $cost = fake()->randomFloat(2, 50, 200);
        $price = $cost * fake()->randomFloat(2, 2, 3);

        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->unique()->bothify('PRD-####??')),
            'description' => fake()->paragraph(),
            'price' => round($price, 2),
            'cost' => round($cost, 2),
            'stock' => fake()->numberBetween(0, 200),
            'category_id' => Category::factory(),
            'image' => null,
            'images' => null,
            'size_chart' => 'S: Chest 36", M: Chest 38", L: Chest 40", XL: Chest 42"',
            'material' => fake()->randomElement(['Cotton', 'Polyester', 'Cotton Blend', 'Denim', 'Linen']),
            'care_instructions' => 'Machine wash cold. Tumble dry low. Do not bleach.',
            'is_active' => fake()->boolean(90),
            'is_featured' => fake()->boolean(20),
            'views' => fake()->numberBetween(0, 1000),
        ];
    }
}
