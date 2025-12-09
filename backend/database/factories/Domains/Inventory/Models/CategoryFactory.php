<?php

namespace Database\Factories\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Inventory\Models\Category>
 */
class CategoryFactory extends Factory
{
    protected $model = \App\Domains\Inventory\Models\Category::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = [
            'Electronics',
            'Clothing',
            'Food & Beverages',
            'Home & Garden',
            'Sports & Outdoors',
            'Books & Media',
            'Health & Beauty',
            'Automotive',
            'Toys & Games',
            'Office Supplies',
            'Jewelry',
            'Furniture',
            'Appliances',
            'Pet Supplies',
            'Baby Products',
        ];

        return [
            'name' => fake()->randomElement($categories),
            'description' => fake()->optional(0.7)->sentence(),
            'image_url' => fake()->optional(0.5)->imageUrl(400, 400, 'products'),
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the category is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create a child category.
     */
    public function child(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'parent_id' => \App\Domains\Inventory\Models\Category::factory(),
            ];
        });
    }
}