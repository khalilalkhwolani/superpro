<?php

namespace Database\Factories\Domains\Sales\Models;

use App\Domains\Sales\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'customer_code' => $this->faker->unique()->numerify('CUST-#####'),
            'name' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'city' => $this->faker->city(),
            'customer_type' => $this->faker->randomElement(['retail', 'wholesale', 'corporate']),
            'tax_id' => $this->faker->numerify('TAX########'),
            'credit_limit' => $this->faker->randomFloat(2, 1000, 50000),
            'current_balance' => 0,
            'loyalty_points' => 0,
            'is_active' => true,
            'created_by' => 1,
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
}
