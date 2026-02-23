<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Vegetable', 'icon' => '🥬', 'description' => 'Fresh vegetables', 'is_active' => true],
            ['name' => 'Coffee & Drinks', 'icon' => '☕', 'description' => 'Hot and cold beverages', 'is_active' => true],
            ['name' => 'Milk & Dairy', 'icon' => '🥛', 'description' => 'Dairy products', 'is_active' => true],
            ['name' => 'Meat', 'icon' => '🥩', 'description' => 'Fresh meat products', 'is_active' => true],
            ['name' => 'Cleaning Essential', 'icon' => '🧹', 'description' => 'Cleaning supplies', 'is_active' => true],
            ['name' => 'Fresh Fruits', 'icon' => '🍎', 'description' => 'Fresh seasonal fruits', 'is_active' => true],
            ['name' => 'Beverages', 'icon' => '🧃', 'description' => 'Soft drinks and juices', 'is_active' => true],
            ['name' => 'Bakery', 'icon' => '🍞', 'description' => 'Fresh bakery items', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
