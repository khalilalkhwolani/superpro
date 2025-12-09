<?php

namespace Database\Factories\Domains\Inventory\Models;


use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Inventory\Models\ProductPrice>
 */
class ProductPriceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = \App\Domains\Inventory\Models\ProductPrice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $costPrice = fake()->randomFloat(2, 5, 500);
        $sellingPrice = $costPrice * fake()->randomFloat(2, 1.1, 2.5); // 10-150% markup

        return [
            'product_id' => \App\Domains\Inventory\Models\Product::factory(),
            'unit_id' => \App\Models\Unit::inRandomOrder()->first() ?? \App\Models\Unit::factory(),
            'branch_id' => \App\Models\Branch::inRandomOrder()->first() ?? \App\Models\Branch::factory(),
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'min_price' => fake()->optional(0.3)->randomFloat(2, $costPrice * 0.8, $costPrice),
            'max_price' => fake()->optional(0.3)->randomFloat(2, $sellingPrice, $sellingPrice * 1.5),
            'effective_date' => fake()->date(),
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the price is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create a price with specific markup.
     */
    public function withMarkup(float $markup): static
    {
        return $this->state(function (array $attributes) use ($markup) {
            $costPrice = $attributes['cost_price'];
            return [
                'selling_price' => $costPrice * $markup,
            ];
        });
    }
}