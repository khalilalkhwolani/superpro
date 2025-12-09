<?php

namespace Database\Factories\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Inventory\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    protected $model = \App\Domains\Inventory\Models\ProductVariant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $attributes = [];

        // Randomly add some attributes
        if (fake()->boolean(60)) {
            $attributes['color'] = fake()->colorName();
        }
        if (fake()->boolean(40)) {
            $attributes['size'] = fake()->randomElement(['S', 'M', 'L', 'XL', 'XXL']);
        }
        if (fake()->boolean(30)) {
            $attributes['material'] = fake()->randomElement(['Cotton', 'Polyester', 'Wool', 'Silk', 'Leather']);
        }
        if (fake()->boolean(20)) {
            $attributes['weight'] = fake()->randomFloat(2, 0.1, 10) . 'kg';
        }

        return [
            'product_id' => \App\Domains\Inventory\Models\Product::factory(),
            'sku' => fake()->unique()->bothify('VAR-#####'),
            'attributes' => json_encode($attributes),
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the variant is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create a variant with specific attributes.
     */
    public function withAttributes(array $attributes): static
    {
        return $this->state(fn (array $attributesArray) => [
            'attributes' => json_encode($attributes),
        ]);
    }
}
