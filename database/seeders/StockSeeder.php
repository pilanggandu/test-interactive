<?php

namespace Database\Seeders;

use App\Models\Stock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Stock::insert([
            ['product_id' => 1, 'quantity' => 10, 'sku' => 'SKU01'],
            ['product_id' => 2, 'quantity' => 5, 'sku' => 'SKU02'],
            ['product_id' => 2, 'quantity' => 10, 'sku' => 'SKU02'],
            ['product_id' => 3, 'quantity' => 5, 'sku' => 'SKU03'],
            ['product_id' => 5, 'quantity' => 15, 'sku' => 'SKU05'],
            ['product_id' => 5, 'quantity' => 20, 'sku' => 'SKU05'],
            ['product_id' => 5, 'quantity' => 10, 'sku' => 'SKU05'],
            ['product_id' => 8, 'quantity' => 5, 'sku' => 'SKU08'],
            ['product_id' => 10, 'quantity' => 5, 'sku' => 'SKU10'],
            ['product_id' => 10, 'quantity' => 10, 'sku' => 'SKU10'],
        ]);
    }
}
