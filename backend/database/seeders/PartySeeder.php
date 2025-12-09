<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Domains\Sales\Models\Customer;
use \App\Domains\Purchasing\Models\Supplier;

class PartySeeder extends Seeder
{
    public function run(): void
    {
        // Create customers
        Customer::factory()->count(10)->create();

        // Create suppliers
        Supplier::factory()->count(5)->create();
    }
}