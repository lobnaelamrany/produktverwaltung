<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop Asus',
            'description' => '16GB RAM, 512GB SSD',
            'price' => 899.99,
            'stock' => 10,
            'category' => 'Elektronik'
        ]);

        Product::create([
            'name' => 'iPhone 15',
            'description' => '128GB, Schwarz',
            'price' => 999.99,
            'stock' => 5,
            'category' => 'Handy'
        ]);

        Product::create([
            'name' => 'USB-C Kabel',
            'description' => '2 Meter, Weiß',
            'price' => 12.99,
            'stock' => 100,
            'category' => 'Zubehör'
        ]);
    }
}