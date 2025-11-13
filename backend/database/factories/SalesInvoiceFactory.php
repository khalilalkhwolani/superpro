<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesInvoice>
 */
class SalesInvoiceFactory extends Factory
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
            'invoice_number' => fake()->unique()->bothify('INV-#####'),
            'branch_id' => \App\Models\Branch::inRandomOrder()->first() ?? \App\Models\Branch::factory(),
            'customer_id' => fake()->optional(0.8)->randomElement(\App\Models\Customer::pluck('id')->toArray()),
            'user_id' => \App\Models\User::inRandomOrder()->first() ?? \App\Models\User::factory(),
            'cash_register_id' => fake()->optional(0.5)->randomElement(\App\Models\CashRegister::pluck('id')->toArray()),
            'cash_register_session_id' => fake()->optional(0.3)->randomElement(\App\Models\CashSession::pluck('id')->toArray()),
            'invoice_date' => fake()->dateTimeBetween('-30 days', 'now'),
            'due_date' => fake()->optional(0.7)->dateTimeBetween('now', '+30 days'),
            'subtotal' => fake()->randomFloat(2, 50, 5000),
            'tax_amount' => fake()->randomFloat(2, 0, 750),
            'discount_amount' => fake()->randomFloat(2, 0, 250),
            'shipping_amount' => fake()->randomFloat(2, 0, 100),
            'grand_total' => fake()->randomFloat(2, 50, 6000),
            'paid_amount' => fake()->randomFloat(2, 0, 6000),
            'status' => fake()->randomElement(['draft', 'confirmed', 'paid', 'partially_paid', 'overdue', 'cancelled', 'returned']),
            'source' => fake()->randomElement(['pos', 'online', 'mobile', 'api']),
            'notes' => $faker->optional(0.3)->sentence(),
        ];
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            $grandTotal = $attributes['grand_total'];
            return [
                'status' => 'paid',
                'paid_amount' => $grandTotal,
            ];
        });
    }

    /**
     * Indicate that the invoice is from POS.
     */
    public function pos(): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => 'pos',
        ]);
    }
}
