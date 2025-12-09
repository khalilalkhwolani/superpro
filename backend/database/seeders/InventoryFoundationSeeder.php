<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Domains\Inventory\Models\Category;
use \App\Models\Unit;
use \App\Domains\Inventory\Models\Product;

class InventoryFoundationSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories
        Category::factory()->count(5)->create();

        // Create units (use firstOrCreate to avoid duplicates)
        $unitNames = ['Piece', 'Kilogram', 'Liter', 'Meter', 'Box'];
        foreach ($unitNames as $name) {
            Unit::firstOrCreate(['name' => $name], [
                'abbreviation' => substr($name, 0, 3),
                'is_base_unit' => $name === 'Piece' ? 1 : 0,
            ]);
        }

        // Create products - the factory should handle relationships
        Product::factory()->count(20)->create();
    }
}