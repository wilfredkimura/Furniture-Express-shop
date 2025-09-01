<?php

   namespace Database\Seeders;

   use App\Models\Product;
   use Illuminate\Database\Seeder;

   class ProductSeeder extends Seeder
   {
       public function run()
       {
           $products = [
               [
                   'name' => 'Modern Leather Sofa',
                   'description' => 'A sleek, modern leather sofa perfect for contemporary living spaces.',
                   'price' => 999.99,
                   'image' => 'images/sofa.jpg',
               ],
               [
                   'name' => 'Oak Dining Table',
                   'description' => 'A sturdy oak dining table with a rustic finish.',
                   'price' => 499.99,
                   'image' => 'images/dining_table.jpg',
               ],
               [
                   'name' => 'Velvet Armchair',
                   'description' => 'A luxurious velvet armchair for ultimate comfort.',
                   'price' => 299.99,
                   'image' => 'images/armchair.jpg',
               ],
           ];

           foreach ($products as $product) {
               Product::create($product);
           }
       }
   }