<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = [
            ['name' => 'Super Admin', 'description' => 'Full system access'],
            ['name' => 'Manager', 'description' => 'Branch management access'],
            ['name' => 'Cashier', 'description' => 'POS and sales access'],
            ['name' => 'Inventory Clerk', 'description' => 'Inventory management access'],
            ['name' => 'Accountant', 'description' => 'Financial operations access'],
        ];

        $role = fake()->randomElement($roles);

        return [
            'name' => fake()->unique()->jobTitle(),
            'description' => $role['description'],
            'is_active' => fake()->boolean(90), // 90% chance of being active
        ];
    }

    /**
     * Indicate that the role is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }
}
