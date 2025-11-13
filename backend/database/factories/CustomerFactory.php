<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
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
            'customer_code' => fake()->unique()->bothify('CUST-#####'),
            'name' => $faker->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => $faker->phoneNumber(),
            'address' => $faker->address(),
            'city' => $faker->city(),
            'customer_type' => fake()->randomElement(['retail', 'wholesale', 'corporate']),
            'tax_id' => fake()->optional(0.3)->numerify('#########'),
            'credit_limit' => fake()->randomFloat(2, 1000, 50000),
            'current_balance' => fake()->randomFloat(2, 0, 10000),
            'loyalty_points' => fake()->numberBetween(0, 1000),
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'created_by' => \App\Models\User::factory(),
        ];
    }

    /**
     * Indicate that the customer is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create a retail customer.
     */
    public function retail(): static
    {
        return $this->state(fn (array $attributes) => [
            'customer_type' => 'retail',
        ]);
    }

    /**
     * Create a wholesale customer.
     */
    public function wholesale(): static
    {
        return $this->state(fn (array $attributes) => [
            'customer_type' => 'wholesale',
        ]);
    }

    /**
     * Create a corporate customer.
     */
    public function corporate(): static
    {
        return $this->state(fn (array $attributes) => [
            'customer_type' => 'corporate',
        ]);
    }
}