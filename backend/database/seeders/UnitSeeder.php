<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coreUnits = [
            ['name' => 'قطعة', 'abbreviation' => 'قطعة', 'is_base_unit' => true],
            ['name' => 'كيلوجرام', 'abbreviation' => 'كجم', 'is_base_unit' => true],
            ['name' => 'جرام', 'abbreviation' => 'جم', 'is_base_unit' => false],
            ['name' => 'لتر', 'abbreviation' => 'لتر', 'is_base_unit' => true],
            ['name' => 'مليلتر', 'abbreviation' => 'مل', 'is_base_unit' => false],
            ['name' => 'صندوق', 'abbreviation' => 'صندوق', 'is_base_unit' => false],
            ['name' => 'كرتون', 'abbreviation' => 'كرتون', 'is_base_unit' => false],
            ['name' => 'متر', 'abbreviation' => 'م', 'is_base_unit' => true],
            ['name' => 'حبة', 'abbreviation' => 'حبة', 'is_base_unit' => false],
            ['name' => 'علبة', 'abbreviation' => 'علبة', 'is_base_unit' => false],
            ['name' => 'كيس', 'abbreviation' => 'كيس', 'is_base_unit' => false],
            ['name' => 'رزمة', 'abbreviation' => 'رزمة', 'is_base_unit' => false],
            ['name' => 'طن', 'abbreviation' => 'طن', 'is_base_unit' => false],
            ['name' => 'متر مربع', 'abbreviation' => 'م²', 'is_base_unit' => false],
            ['name' => 'متر مكعب', 'abbreviation' => 'م³', 'is_base_unit' => false],
        ];

        foreach ($coreUnits as $unit) {
            Unit::firstOrCreate(['name' => $unit['name']], $unit);
        }
    }
}