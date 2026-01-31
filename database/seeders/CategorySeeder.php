<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Men\'s Clothing', 'description' => 'Clothing for men', 'is_active' => true],
            ['name' => 'Women\'s Clothing', 'description' => 'Clothing for women', 'is_active' => true],
            ['name' => 'Kids Clothing', 'description' => 'Clothing for children', 'is_active' => true],
            ['name' => 'Accessories', 'description' => 'Fashion accessories', 'is_active' => true],
            ['name' => 'Footwear', 'description' => 'Shoes and sandals', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
