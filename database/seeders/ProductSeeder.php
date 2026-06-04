<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Whiskas 400g',
                'price' => 50000,
                'stock' => 20,
                'image' => 'whiskas.png'
            ],
            [
                'name' => 'Litter Box Pink',
                'price' => 650000,
                'stock' => 5,
                'image' => 'litter_box_pink.png'
            ],
            [
                'name' => 'Pasir Kucing 5L',
                'price' => 75000,
                'stock' => 15,
                'image' => 'pasir_kucing.png'
            ],
            [
                'name' => 'Cat Treats Salmon',
                'price' => 35000,
                'stock' => 30,
                'image' => 'cat_treats_salmon.png'
            ],
            [
                'name' => 'Makanan Kucing',
                'price' => 20000,
                'stock' => 50,
                'image' => 'makanan_kucing.png'
            ],
            [
                'name' => 'Litter Box Standard',
                'price' => 150000,
                'stock' => 10,
                'image' => 'litter_box.png'
            ],
            [
                'name' => 'Carrier Pet Kit',
                'price' => 250000,
                'stock' => 8,
                'image' => 'carrier_pet_kit.png'
            ],
            [
                'name' => 'Litter Box Economy',
                'price' => 65000,
                'stock' => 12,
                'image' => 'litter_box_economy.png'
            ],
            [
                'name' => 'Cat Collar Bell',
                'price' => 15000,
                'stock' => 40,
                'image' => 'cat_collar.png'
            ],
            [
                'name' => 'Cat Toy Feather',
                'price' => 25000,
                'stock' => 25,
                'image' => 'cat_toy.png'
            ],
            [
                'name' => 'Wet Food Tuna 85g',
                'price' => 12000,
                'stock' => 100,
                'image' => 'wet_food_tuna.png'
            ],
            [
                'name' => 'Scratching Post',
                'price' => 180000,
                'stock' => 6,
                'image' => 'scratching_post.png'
            ],
            [
                'name' => 'Cat Shampoo 250ml',
                'price' => 45000,
                'stock' => 15,
                'image' => 'cat_shampoo.png'
            ],
            [
                'name' => 'Pet Bed Fluffy',
                'price' => 320000,
                'stock' => 4,
                'image' => 'pet_bed.png'
            ],
            [
                'name' => 'Dry Food Kitten 1kg',
                'price' => 85000,
                'stock' => 22,
                'image' => 'dry_food_kitten.png'
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['name' => $product['name']], $product);
        }
    }
}
