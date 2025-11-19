<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Inventory;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if products with IDs 1 and 2 exist
        $products = Product::whereIn('id', [1, 2])->get();

        if ($products->count() < 2) {
            $this->command->error('Required products (IDs 1 and 2) not found. Please run ProductSeeder first.');
            return;
        }

        // Create initial inventory for each product
        foreach ([1, 2] as $productId) {
            Inventory::updateOrCreate(
                [
                    'product_id' => $productId,
                    'warehouse_id' => 1, // Default warehouse
                ],
                [
                    'quantity' => 100, // Initial stock level
                    'reserved_quantity' => 0,
                    'last_updated' => now(),
                ]
            );
        }

        $this->command->info('Initial inventory seeded for products 1 and 2 (100 units each in warehouse 1).');
    }
}