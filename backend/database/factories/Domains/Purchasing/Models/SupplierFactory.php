<?php

namespace Database\Factories\Domains\Purchasing\Models;

use App\Domains\Purchasing\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'supplier_code' => $this->faker->unique()->bothify('SUP-###'),
            'name' => $this->faker->company(),
            'contact_person' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'tax_id' => $this->faker->numerify('TAX########'),
            'payment_terms' => $this->faker->randomElement(['net_30', 'net_15', 'net_60', 'net_90']),
            'is_active' => true,
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function local(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'local',
            'country' => 'Saudi Arabia',
        ]);
    }

    public function international(): static
    {
        return $this->state(fn (array $attributes) => [
            'category' => 'international',
            'country' => $this->faker->country(),
        ]);
    }
}