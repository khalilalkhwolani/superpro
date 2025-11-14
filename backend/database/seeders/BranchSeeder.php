<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default branch with id=1
        Branch::firstOrCreate(
            ['id' => 1],
            [
                'code' => 'MAIN',
                'name' => 'Main Branch',
                'address' => '123 Main Street',
                'phone' => '+966501234567',
                'email' => 'main@branch.com',
                'manager_id' => null, // Will be set later
                'is_active' => true,
            ]
        );

        // Create additional branches
        Branch::factory(4)->create();
    }
}
