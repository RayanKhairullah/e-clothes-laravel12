<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $colors = ['Black', 'White', 'Navy', 'Gray', 'Red', 'Blue'];
        
        return [
            'product_id' => Product::factory(),
            'size' => fake()->randomElement($sizes),
            'color' => fake()->randomElement($colors),
            'material' => fake()->randomElement(['Cotton', 'Polyester', 'Cotton Blend', 'Denim']),
            'sku' => strtoupper(fake()->unique()->bothify('VAR-####??')),
            'barcode' => fake()->unique()->numerify('89012345#####'),
            'stock' => fake()->numberBetween(0, 100),
            'price_adjustment' => fake()->randomFloat(2, 0, 10),
        ];
    }
}
