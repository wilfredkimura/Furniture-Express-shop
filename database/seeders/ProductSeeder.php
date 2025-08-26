<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Modern Leather Sofa',
                'description' => 'A sleek, brown leather sofa with minimalist design, perfect for contemporary living rooms.',
                'price' => 599.99,
                'image' => 'images/sofa.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Oak Dining Table',
                'description' => 'A sturdy oak dining table with a warm finish, ideal for family gatherings.',
                'price' => 799.99,
                'image' => 'images/dining_table.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Luxury King Bed',
                'description' => 'A luxurious king-sized bed with upholstered headboard in earthy tones.',
                'price' => 1299.99,
                'image' => 'images/bed.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Minimalist Coffee Table',
                'description' => 'A compact coffee table with clean lines and a walnut finish.',
                'price' => 249.99,
                'image' => 'images/coffee_table.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ergonomic Office Chair',
                'description' => 'Comfortable chair with adjustable features, designed for long work hours.',
                'price' => 349.99,
                'image' => 'images/office_chair.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
