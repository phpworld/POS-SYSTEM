<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Popped Rice Special Chocolate',
                'item_code' => 'PRD001',
                'category_id' => 8, // Bakery
                'description' => 'Delicious chocolate popped rice',
                'price' => 105.60,
                'old_price' => 120.00,
                'icon' => '🍫',
                'quantity' => 50,
                'alert_quantity' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Strawberry Juice Shortcake',
                'item_code' => 'PRD002',
                'category_id' => 8, // Bakery
                'description' => 'Fresh strawberry shortcake',
                'price' => 105.60,
                'old_price' => 110.00,
                'icon' => '🍓',
                'quantity' => 30,
                'alert_quantity' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Tangerine Bitter orange Lemon',
                'item_code' => 'PRD003',
                'category_id' => 6, // Fresh Fruits
                'description' => 'Citrus fruit mix',
                'price' => 105.60,
                'old_price' => 115.00,
                'icon' => '🍊',
                'quantity' => 100,
                'alert_quantity' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Almond Nut Dried Fruit Oil & Healthy',
                'item_code' => 'PRD004',
                'category_id' => 6, // Fresh Fruits
                'description' => 'Healthy dried fruits and nuts',
                'price' => 105.60,
                'old_price' => 125.00,
                'icon' => '🥜',
                'quantity' => 75,
                'alert_quantity' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Sausage Pump steak Ribs Beef',
                'item_code' => 'PRD005',
                'category_id' => 4, // Meat
                'description' => 'Premium beef products',
                'price' => 103.60,
                'old_price' => 105.60,
                'icon' => '🥩',
                'quantity' => 40,
                'alert_quantity' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Kaluma Organic Turmeric Immune Booster',
                'item_code' => 'PRD006',
                'category_id' => 1, // Vegetable
                'description' => 'Organic immunity booster',
                'price' => 105.60,
                'old_price' => 130.00,
                'icon' => '🥕',
                'quantity' => 60,
                'alert_quantity' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Halal Whole Chicken',
                'item_code' => 'PRD007',
                'category_id' => 4, // Meat
                'description' => 'Fresh halal chicken',
                'price' => 105.60,
                'old_price' => 120.00,
                'icon' => '🐔',
                'quantity' => 25,
                'alert_quantity' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Flower Mushroom',
                'item_code' => 'PRD008',
                'category_id' => 1, // Vegetable
                'description' => 'Premium mushrooms',
                'price' => 105.60,
                'old_price' => 115.00,
                'icon' => '🍄',
                'quantity' => 45,
                'alert_quantity' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
