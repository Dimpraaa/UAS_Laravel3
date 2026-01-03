<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Kopi Susu Gula Aren', 'price' => 18000, 'stock' => 50],
            ['name' => 'Ice Americano', 'price' => 15000, 'stock' => 100],
            ['name' => 'Hazelnut Latte', 'price' => 22000, 'stock' => 40],
            ['name' => 'Lychee Tea', 'price' => 18000, 'stock' => 50],
            ['name' => 'Roti Bakar Coklat', 'price' => 15000, 'stock' => 20],
            ['name' => 'Kentang Goreng', 'price' => 12000, 'stock' => 30],
            ['name' => 'Dimsum Ayam (Isi 4)', 'price' => 20000, 'stock' => 25],
        ];

        foreach ($data as $item) {
            Product::create($item);
        }
    }
}