<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            ['name' => 'Keyboard', 'sku' => 'SKU01'],
            ['name' => 'Mouse', 'sku' => 'SKU02'],
            ['name' => 'Monitor', 'sku' => 'SKU03'],
            ['name' => 'Laptop', 'sku' => 'SKU04'],
            ['name' => 'Chipset', 'sku' => 'SKU05'],
            ['name' => 'Printer', 'sku' => 'SKU06'],
            ['name' => 'SSD', 'sku' => 'SKU07'],
            ['name' => 'RAM', 'sku' => 'SKU08'],
            ['name' => 'Router', 'sku' => 'SKU09'],
            ['name' => 'Kamera', 'sku' => 'SKU10'],
        ]);
    }
}
