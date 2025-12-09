<?php

namespace Database\Factories\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Inventory\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = \App\Domains\Inventory\Models\Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sku' => fake()->unique()->bothify('PRD-#####'),
            'barcode' => fake()->optional(0.8)->ean13(),
            'name' => fake()->words(2, true),
            'description' => fake()->optional(0.7)->paragraph(),
            'category_id' => \App\Domains\Inventory\Models\Category::factory(),
            'is_taxable' => fake()->boolean(80), // 80% chance of being taxable
            'is_trackable' => fake()->boolean(90), // 90% chance of being trackable
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'created_by' => 1,
        ];
    }

    /**
     * Indicate that the product is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the product is taxable.
     */
    public function taxable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_taxable' => true,
        ]);
    }

    /**
     * Indicate that the product is trackable.
     */
    public function trackable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_trackable' => true,
        ]);
    }
}