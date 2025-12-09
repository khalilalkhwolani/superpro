<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PurchaseOrderItem>
 */
class PurchaseOrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = fake()->numberBetween(1, 100);
        $unitPrice = fake()->randomFloat(2, 1, 500);
        $discountPercent = fake()->randomFloat(2, 0, 15);
        $taxPercent = fake()->randomFloat(2, 0, 15);

        $discountAmount = ($unitPrice * $quantity) * ($discountPercent / 100);
        $taxAmount = (($unitPrice * $quantity) - $discountAmount) * ($taxPercent / 100);
        $total = ($unitPrice * $quantity) - $discountAmount + $taxAmount;

        return [
            'order_id' => \App\Models\PurchaseOrder::factory(),
            'product_id' => \App\Domains\Inventory\Models\Product::inRandomOrder()->first() ?? \App\Domains\Inventory\Models\Product::factory(),
            'variant_id' => fake()->optional(0.2)->randomElement(\App\Domains\Inventory\Models\ProductVariant::pluck('id')->toArray()),
            'quantity' => $quantity,
            'received_quantity' => fake()->numberBetween(0, $quantity),
            'unit_price' => $unitPrice,
            'discount_percent' => $discountPercent,
            'discount_amount' => $discountAmount,
            'tax_percent' => $taxPercent,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ];
    }
}
