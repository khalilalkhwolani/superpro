<?php

namespace Database\Factories\Domains\Accounting\Models;

use App\Domains\Accounting\Models\ChartOfAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class ChartOfAccountFactory extends Factory
{
    protected $model = ChartOfAccount::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        static $accountCounter = 1000;

        return [
            'account_code' => (string) $accountCounter++,
            'account_name' => $this->faker->words(2, true),
            'account_type' => $this->faker->randomElement(['asset', 'liability', 'equity', 'revenue', 'expense']),
            'account_category' => $this->faker->randomElement([
                'Current Assets', 'Fixed Assets', 'Current Liabilities',
                'Long-term Liabilities', 'Equity', 'Revenue', 'Cost of Goods Sold'
            ]),
            'parent_id' => null,
            'is_control_account' => $this->faker->boolean(20), // 20% chance
            'is_bank_account' => $this->faker->boolean(10), // 10% chance
            'bank_account_number' => $this->faker->optional(0.3)->bankAccountNumber(),
            'bank_name' => $this->faker->optional(0.3)->company(),
            'currency_id' => null, // Nullable currency
            'is_active' => $this->faker->boolean(90), // 90% active
            'path' => null,
            'depth' => 0,
        ];
    }

    /**
     * Indicate that the account is a child account.
     */
    public function childOf(ChartOfAccount $parent): static
    {
        return $this->state(function (array $attributes) use ($parent) {
            return [
                'parent_id' => $parent->id,
                'depth' => $parent->depth + 1,
                'path' => $parent->path ? $parent->path . ',' . $parent->id : (string) $parent->id,
            ];
        });
    }

    /**
     * Indicate that the account is active.
     */
    public function active(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => true,
            ];
        });
    }

    /**
     * Indicate that the account is inactive.
     */
    public function inactive(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_active' => false,
            ];
        });
    }

    /**
     * Create an asset account.
     */
    public function asset(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'account_type' => 'asset',
                'account_category' => $this->faker->randomElement(['Current Assets', 'Fixed Assets']),
            ];
        });
    }

    /**
     * Create a liability account.
     */
    public function liability(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'account_type' => 'liability',
                'account_category' => $this->faker->randomElement(['Current Liabilities', 'Long-term Liabilities']),
            ];
        });
    }

    /**
     * Create an equity account.
     */
    public function equity(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'account_type' => 'equity',
                'account_category' => 'Equity',
            ];
        });
    }

    /**
     * Create a revenue account.
     */
    public function revenue(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'account_type' => 'revenue',
                'account_category' => 'Revenue',
            ];
        });
    }

    /**
     * Create an expense account.
     */
    public function expense(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'account_type' => 'expense',
                'account_category' => $this->faker->randomElement(['Cost of Goods Sold', 'Operating Expenses']),
            ];
        });
    }

    /**
     * Create a bank account.
     */
    public function bankAccount(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_bank_account' => true,
                'bank_account_number' => $this->faker->bankAccountNumber(),
                'bank_name' => $this->faker->company(),
            ];
        });
    }

    /**
     * Create a control account.
     */
    public function controlAccount(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'is_control_account' => true,
            ];
        });
    }
}