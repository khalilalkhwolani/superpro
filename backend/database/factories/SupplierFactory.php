<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Purchasing\Models\Supplier>
 */
class SupplierFactory extends Factory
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
            'supplier_code' => fake()->unique()->bothify('SUP-#####'),
            'name' => $faker->company(),
            'contact_person' => $faker->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => $faker->phoneNumber(),
            'address' => $faker->address(),
            'tax_id' => fake()->optional(0.4)->numerify('#########'),
            'payment_terms' => fake()->randomElement(['Net 30', 'Net 60', 'Net 15', 'Cash on Delivery']),
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the supplier is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create a supplier with specific payment terms.
     */
    public function withPaymentTerms(string $terms): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_terms' => $terms,
        ]);
    }
}