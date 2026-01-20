<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
                'name' => 'Smartphone X',
                'description' => 'Latest model with high-res camera and long battery life.',
                'price' => 999.99,
                'stock' => 50,
            ],
            [
                'name' => 'Laptop Pro 15',
                'description' => 'Powerful laptop for professionals and creatives.',
                'price' => 1999.00,
                'stock' => 30,
            ],
            [
                'name' => 'Wireless Earbuds',
                'description' => 'Noise-cancelling earbuds with premium sound quality.',
                'price' => 149.50,
                'stock' => 100,
            ],
            [
                'name' => 'Smart Watch Series 5',
                'description' => 'Track your fitness and stay connected on the go.',
                'price' => 299.99,
                'stock' => 75,
            ],
            [
                'name' => '4K Monitor 27"',
                'description' => 'Crystal clear display for work and gaming.',
                'price' => 349.00,
                'stock' => 20,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'description' => 'Tactile switches for the ultimate typing experience.',
                'price' => 89.99,
                'stock' => 40,
            ],
            [
                'name' => 'Gaming Mouse',
                'description' => 'High precision sensor and ergonomic design.',
                'price' => 59.99,
                'stock' => 60,
            ],
            [
                'name' => 'USB-C Hub',
                'description' => 'Expand your connectivity with multiple ports.',
                'price' => 39.99,
                'stock' => 150,
            ],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
