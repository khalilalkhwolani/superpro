<?php

namespace Database\Factories\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Domains\Sales\Models\SalesInvoiceItem;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domains\Sales\Models\SalesInvoiceItem>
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
            'sales_invoice_id' => \App\Domains\Sales\Models\SalesInvoice::factory(),
            'product_id' => \App\Domains\Inventory\Models\Product::inRandomOrder()->first() ?? \App\Domains\Inventory\Models\Product::factory(),
            'variant_id' => fake()->optional(0.2)->randomElement(\App\Domains\Inventory\Models\ProductVariant::pluck('id')->toArray()),
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'discount_amount' => $discountAmount,
            'total' => $total,
            'cost_price' => fake()->randomFloat(2, 1, $unitPrice),
        ];
    }
}
