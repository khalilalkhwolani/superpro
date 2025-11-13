<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SalesInvoiceItem>
 */
class SalesInvoiceItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 10);
        $unitPrice = fake()->randomFloat(2, 5, 500);
        $discountPercent = fake()->randomFloat(2, 0, 20);
        $taxPercent = fake()->randomFloat(2, 0, 15);

        $discountAmount = ($unitPrice * $quantity) * ($discountPercent / 100);
        $taxAmount = (($unitPrice * $quantity) - $discountAmount) * ($taxPercent / 100);
        $total = ($unitPrice * $quantity) - $discountAmount + $taxAmount;

        return [
            'invoice_id' => \App\Models\SalesInvoice::factory(),
            'product_id' => \App\Models\Product::inRandomOrder()->first() ?? \App\Models\Product::factory(),
            'variant_id' => fake()->optional(0.2)->randomElement(\App\Models\ProductVariant::pluck('id')->toArray()),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'cost_price' => fake()->randomFloat(2, 1, $unitPrice),
        ];
    }
}
