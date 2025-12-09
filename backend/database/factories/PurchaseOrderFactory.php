<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = \Faker\Factory::create('ar_SA');

        return [
            'order_number' => fake()->unique()->bothify('PO-#####'),
            'branch_id' => \App\Models\Branch::inRandomOrder()->first() ?? \App\Models\Branch::factory(),
            'supplier_id' => \App\Domains\Purchasing\Models\Supplier::inRandomOrder()->first() ?? \App\Domains\Purchasing\Models\Supplier::factory(),
            'warehouse_id' => \App\Models\Warehouse::inRandomOrder()->first() ?? \App\Models\Warehouse::factory(),
            'user_id' => \App\Models\User::inRandomOrder()->first() ?? \App\Models\User::factory(),
            'order_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'expected_date' => fake()->dateTimeBetween('now', '+30 days'),
            'status' => fake()->randomElement(['draft', 'sent', 'confirmed', 'partial', 'received', 'cancelled']),
            'subtotal' => fake()->randomFloat(2, 100, 10000),
            'tax_amount' => fake()->randomFloat(2, 0, 1500),
            'discount_amount' => fake()->randomFloat(2, 0, 500),
            'shipping_amount' => fake()->randomFloat(2, 0, 200),
            'grand_total' => fake()->randomFloat(2, 100, 12000),
            'notes' => $faker->optional(0.3)->sentence(),
        ];
    }

    /**
     * Indicate that the purchase order is in draft status.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }

    /**
     * Indicate that the purchase order is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
        ]);
    }
}
