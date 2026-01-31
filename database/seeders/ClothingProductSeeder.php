<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ClothingProductSeeder extends Seeder
{
    public function run(): void
    {
        $mensClothing = Category::where('name', 'Men\'s Clothing')->first();
        $womensClothing = Category::where('name', 'Women\'s Clothing')->first();
        $kidsClothing = Category::where('name', 'Kids Clothing')->first();
        $accessories = Category::where('name', 'Accessories')->first();
        $footwear = Category::where('name', 'Footwear')->first();

        // Men's Products
        $mensProducts = [
            [
                'name' => 'Classic White T-Shirt',
                'sku' => 'MEN-TSH-001',
                'description' => 'Premium cotton white t-shirt for everyday wear',
                'price' => 150000,
                'cost' => 75000,
                'category_id' => $mensClothing?->id,
                'material' => 'Cotton',
                'size_chart' => 'S: Chest 36", M: Chest 38", L: Chest 40", XL: Chest 42", XXL: Chest 44"',
                'care_instructions' => 'Machine wash cold. Tumble dry low. Do not bleach.',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1576566582149-1345516363ad?auto=format&fit=crop&q=80&w=800',
                ],
                'variants' => [
                    ['size' => 'S', 'color' => 'White', 'stock' => 50],
                    ['size' => 'M', 'color' => 'White', 'stock' => 75],
                    ['size' => 'L', 'color' => 'White', 'stock' => 60],
                    ['size' => 'XL', 'color' => 'White', 'stock' => 40],
                ],
            ],
            [
                'name' => 'Slim Fit Jeans',
                'sku' => 'MEN-JNS-001',
                'description' => 'Modern slim fit denim jeans',
                'price' => 450000,
                'cost' => 225000,
                'category_id' => $mensClothing?->id,
                'material' => 'Denim',
                'size_chart' => '28: Waist 28", 30: Waist 30", 32: Waist 32", 34: Waist 34", 36: Waist 36"',
                'care_instructions' => 'Machine wash cold. Hang dry. Iron if needed.',
                'variants' => [
                    ['size' => '30', 'color' => 'Blue', 'stock' => 30],
                    ['size' => '32', 'color' => 'Blue', 'stock' => 45],
                    ['size' => '34', 'color' => 'Blue', 'stock' => 35],
                    ['size' => '32', 'color' => 'Black', 'stock' => 40],
                    ['size' => '34', 'color' => 'Black', 'stock' => 30],
                ],
            ],
            [
                'name' => 'Formal Dress Shirt',
                'sku' => 'MEN-SHT-001',
                'description' => 'Professional dress shirt for office wear',
                'price' => 350000,
                'cost' => 175000,
                'category_id' => $mensClothing?->id,
                'material' => 'Cotton Blend',
                'size_chart' => 'S: Chest 36", M: Chest 38", L: Chest 40", XL: Chest 42"',
                'care_instructions' => 'Machine wash cold. Iron on medium heat.',
                'variants' => [
                    ['size' => 'M', 'color' => 'White', 'stock' => 40],
                    ['size' => 'L', 'color' => 'White', 'stock' => 50],
                    ['size' => 'M', 'color' => 'Blue', 'stock' => 35],
                    ['size' => 'L', 'color' => 'Blue', 'stock' => 45],
                ],
            ],
        ];

        // Women's Products
        $womensProducts = [
            [
                'name' => 'Floral Summer Dress',
                'sku' => 'WMN-DRS-001',
                'description' => 'Beautiful floral print summer dress',
                'price' => 550000,
                'cost' => 275000,
                'category_id' => $womensClothing?->id,
                'material' => 'Cotton',
                'size_chart' => 'S: Bust 32", M: Bust 34", L: Bust 36", XL: Bust 38"',
                'care_instructions' => 'Hand wash cold. Hang dry. Do not bleach.',
                'image' => 'https://images.unsplash.com/photo-1572804013307-a9a111d7248e?auto=format&fit=crop&q=80&w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1515372039744-b8f02a3ae446?auto=format&fit=crop&q=80&w=800',
                    'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&q=80&w=800',
                ],
                'variants' => [
                    ['size' => 'S', 'color' => 'Pink', 'stock' => 25],
                    ['size' => 'M', 'color' => 'Pink', 'stock' => 35],
                    ['size' => 'L', 'color' => 'Pink', 'stock' => 30],
                    ['size' => 'M', 'color' => 'Blue', 'stock' => 30],
                ],
            ],
            [
                'name' => 'Casual Blouse',
                'sku' => 'WMN-BLS-001',
                'description' => 'Comfortable casual blouse for everyday wear',
                'price' => 280000,
                'cost' => 140000,
                'category_id' => $womensClothing?->id,
                'material' => 'Polyester',
                'size_chart' => 'S: Bust 32", M: Bust 34", L: Bust 36", XL: Bust 38"',
                'care_instructions' => 'Machine wash cold. Tumble dry low.',
                'variants' => [
                    ['size' => 'S', 'color' => 'White', 'stock' => 40],
                    ['size' => 'M', 'color' => 'White', 'stock' => 50],
                    ['size' => 'L', 'color' => 'White', 'stock' => 35],
                    ['size' => 'M', 'color' => 'Black', 'stock' => 45],
                ],
            ],
            [
                'name' => 'High-Waist Jeans',
                'sku' => 'WMN-JNS-001',
                'description' => 'Trendy high-waist denim jeans',
                'price' => 480000,
                'cost' => 240000,
                'category_id' => $womensClothing?->id,
                'material' => 'Denim',
                'size_chart' => '26: Waist 26", 28: Waist 28", 30: Waist 30", 32: Waist 32"',
                'care_instructions' => 'Machine wash cold. Hang dry.',
                'variants' => [
                    ['size' => '26', 'color' => 'Blue', 'stock' => 30],
                    ['size' => '28', 'color' => 'Blue', 'stock' => 40],
                    ['size' => '30', 'color' => 'Blue', 'stock' => 35],
                    ['size' => '28', 'color' => 'Black', 'stock' => 35],
                ],
            ],
        ];

        // Kids Products
        $kidsProducts = [
            [
                'name' => 'Kids Graphic T-Shirt',
                'sku' => 'KID-TSH-001',
                'description' => 'Fun graphic t-shirt for kids',
                'price' => 120000,
                'cost' => 60000,
                'category_id' => $kidsClothing?->id,
                'material' => 'Cotton',
                'size_chart' => '2-3Y, 4-5Y, 6-7Y, 8-9Y, 10-11Y',
                'care_instructions' => 'Machine wash cold. Tumble dry low.',
                'variants' => [
                    ['size' => '4-5Y', 'color' => 'Red', 'stock' => 30],
                    ['size' => '6-7Y', 'color' => 'Red', 'stock' => 35],
                    ['size' => '8-9Y', 'color' => 'Red', 'stock' => 25],
                    ['size' => '6-7Y', 'color' => 'Blue', 'stock' => 30],
                ],
            ],
        ];

        // Accessories
        $accessoriesProducts = [
            [
                'name' => 'Leather Belt',
                'sku' => 'ACC-BLT-001',
                'description' => 'Genuine leather belt',
                'price' => 180000,
                'cost' => 90000,
                'category_id' => $accessories?->id,
                'material' => 'Leather',
                'size_chart' => 'S: 28-30", M: 32-34", L: 36-38", XL: 40-42"',
                'care_instructions' => 'Wipe clean with damp cloth.',
                'variants' => [
                    ['size' => 'M', 'color' => 'Brown', 'stock' => 40],
                    ['size' => 'L', 'color' => 'Brown', 'stock' => 35],
                    ['size' => 'M', 'color' => 'Black', 'stock' => 45],
                    ['size' => 'L', 'color' => 'Black', 'stock' => 40],
                ],
            ],
        ];

        // Footwear
        $footwearProducts = [
            [
                'name' => 'Canvas Sneakers',
                'sku' => 'FTW-SNK-001',
                'description' => 'Comfortable canvas sneakers',
                'price' => 380000,
                'cost' => 190000,
                'category_id' => $footwear?->id,
                'material' => 'Canvas',
                'size_chart' => 'US 7, 8, 9, 10, 11',
                'care_instructions' => 'Wipe clean. Air dry.',
                'variants' => [
                    ['size' => '8', 'color' => 'White', 'stock' => 25],
                    ['size' => '9', 'color' => 'White', 'stock' => 30],
                    ['size' => '10', 'color' => 'White', 'stock' => 25],
                    ['size' => '9', 'color' => 'Black', 'stock' => 28],
                ],
            ],
        ];

        $allProducts = array_merge(
            $mensProducts,
            $womensProducts,
            $kidsProducts,
            $accessoriesProducts,
            $footwearProducts
        );

        foreach ($allProducts as $productData) {
            $variants = $productData['variants'];
            unset($productData['variants']);

            $product = Product::query()->updateOrCreate(
                ['sku' => $productData['sku']],
                array_merge($productData, [
                    'stock' => 0, // Stock will be in variants
                    'images' => $productData['images'] ?? [],
                    'is_active' => true,
                    'is_featured' => fake()->boolean(30),
                    'views' => fake()->numberBetween(0, 500),
                ])
            );

            // Create variants
            foreach ($variants as $index => $variantData) {
                ProductVariant::query()->updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'size' => $variantData['size'],
                        'color' => $variantData['color'],
                    ],
                    [
                        'material' => $product->material,
                        'sku' => $product->sku . '-' . strtoupper(substr($variantData['color'], 0, 3)) . '-' . $variantData['size'],
                        'barcode' => '890123456' . str_pad($product->id, 4, '0', STR_PAD_LEFT) . str_pad($index, 2, '0', STR_PAD_LEFT),
                        'stock' => $variantData['stock'],
                        'price_adjustment' => 0,
                    ]
                );
            }
        }
    }
}
