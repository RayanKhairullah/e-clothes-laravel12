<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $beverages = Category::where('name', 'Beverages')->first();
        $coffee = Category::where('name', 'Coffee')->first();
        $food = Category::where('name', 'Food')->first();
        $snacks = Category::where('name', 'Snacks')->first();
        $desserts = Category::where('name', 'Desserts')->first();

        $products = [
            // Beverages
            ['name' => 'Mineral Water', 'sku' => 'BEV-001', 'price' => 5.00, 'cost' => 2.00, 'stock' => 100, 'category_id' => $beverages?->id],
            ['name' => 'Orange Juice', 'sku' => 'BEV-002', 'price' => 15.00, 'cost' => 7.00, 'stock' => 50, 'category_id' => $beverages?->id],
            ['name' => 'Iced Tea', 'sku' => 'BEV-003', 'price' => 10.00, 'cost' => 4.00, 'stock' => 75, 'category_id' => $beverages?->id],
            
            // Coffee
            ['name' => 'Espresso', 'sku' => 'COF-001', 'price' => 20.00, 'cost' => 8.00, 'stock' => 200, 'category_id' => $coffee?->id],
            ['name' => 'Cappuccino', 'sku' => 'COF-002', 'price' => 25.00, 'cost' => 10.00, 'stock' => 150, 'category_id' => $coffee?->id],
            ['name' => 'Latte', 'sku' => 'COF-003', 'price' => 25.00, 'cost' => 10.00, 'stock' => 150, 'category_id' => $coffee?->id],
            ['name' => 'Americano', 'sku' => 'COF-004', 'price' => 22.00, 'cost' => 9.00, 'stock' => 180, 'category_id' => $coffee?->id],
            
            // Food
            ['name' => 'Chicken Sandwich', 'sku' => 'FOD-001', 'price' => 35.00, 'cost' => 15.00, 'stock' => 40, 'category_id' => $food?->id],
            ['name' => 'Beef Burger', 'sku' => 'FOD-002', 'price' => 45.00, 'cost' => 20.00, 'stock' => 30, 'category_id' => $food?->id],
            ['name' => 'Caesar Salad', 'sku' => 'FOD-003', 'price' => 30.00, 'cost' => 12.00, 'stock' => 25, 'category_id' => $food?->id],
            
            // Snacks
            ['name' => 'French Fries', 'sku' => 'SNK-001', 'price' => 15.00, 'cost' => 6.00, 'stock' => 60, 'category_id' => $snacks?->id],
            ['name' => 'Onion Rings', 'sku' => 'SNK-002', 'price' => 18.00, 'cost' => 7.00, 'stock' => 50, 'category_id' => $snacks?->id],
            ['name' => 'Nachos', 'sku' => 'SNK-003', 'price' => 20.00, 'cost' => 8.00, 'stock' => 45, 'category_id' => $snacks?->id],
            
            // Desserts
            ['name' => 'Chocolate Cake', 'sku' => 'DES-001', 'price' => 28.00, 'cost' => 12.00, 'stock' => 20, 'category_id' => $desserts?->id],
            ['name' => 'Ice Cream', 'sku' => 'DES-002', 'price' => 18.00, 'cost' => 7.00, 'stock' => 35, 'category_id' => $desserts?->id],
            ['name' => 'Cheesecake', 'sku' => 'DES-003', 'price' => 32.00, 'cost' => 14.00, 'stock' => 15, 'category_id' => $desserts?->id],
        ];

        foreach ($products as $product) {
            if ($product['category_id']) {
                Product::query()->updateOrCreate(
                    ['sku' => $product['sku']],
                    array_merge($product, [
                        'description' => 'Delicious ' . strtolower($product['name']),
                        'is_active' => true,
                    ])
                );
            }
        }
    }
}
