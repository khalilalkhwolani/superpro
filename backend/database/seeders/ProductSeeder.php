<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductPrice;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 20 products
        Product::factory(20)->create()->each(function ($product) {
            // For each product, create 1-3 variants (30% chance)
            if (fake()->boolean(30)) {
                ProductVariant::factory(fake()->numberBetween(1, 3))->create([
                    'product_id' => $product->id,
                ]);
            }

            // For each product, create 1-2 prices for different branches
            ProductPrice::factory(fake()->numberBetween(1, 2))->create([
                'product_id' => $product->id,
            ]);
        });
    }
}