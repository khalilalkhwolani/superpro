<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create parent categories first
        $parentElectronics = \App\Models\Category::firstOrCreate(['name' => 'الإلكترونيات']);
        $parentFoods = \App\Models\Category::firstOrCreate(['name' => 'المواد الغذائية']);
        $parentClothing = \App\Models\Category::firstOrCreate(['name' => 'الملابس']);
        $parentHome = \App\Models\Category::firstOrCreate(['name' => 'المنزل والحديقة']);
        $parentSports = \App\Models\Category::firstOrCreate(['name' => 'الرياضة والترفيه']);

        // Now, define child categories
        $childCategories = [
            ['name' => 'الجوالات', 'parent_id' => $parentElectronics->id],
            ['name' => 'شاشات التلفزيون', 'parent_id' => $parentElectronics->id],
            ['name' => 'أجهزة الكمبيوتر', 'parent_id' => $parentElectronics->id],
            ['name' => 'المعلبات', 'parent_id' => $parentFoods->id],
            ['name' => 'المشروبات', 'parent_id' => $parentFoods->id],
            ['name' => 'الخضروات والفواكه', 'parent_id' => $parentFoods->id],
            ['name' => 'ملابس رجالية', 'parent_id' => $parentClothing->id],
            ['name' => 'ملابس نسائية', 'parent_id' => $parentClothing->id],
            ['name' => 'ملابس أطفال', 'parent_id' => $parentClothing->id],
            ['name' => 'أثاث المنزل', 'parent_id' => $parentHome->id],
            ['name' => 'أدوات المطبخ', 'parent_id' => $parentHome->id],
            ['name' => 'أدوات رياضية', 'parent_id' => $parentSports->id],
            ['name' => 'ألعاب', 'parent_id' => $parentSports->id],
        ];

        foreach ($childCategories as $category) {
            \App\Models\Category::firstOrCreate(['name' => $category['name']], $category);
        }
    }
}