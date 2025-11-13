<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Part A: Simulate Purchases
        $this->seedPurchases();

        // Part B: Simulate Sales
        $this->seedSales();
    }

    /**
     * Seed purchase orders and their items
     */
    private function seedPurchases(): void
    {
        // Fetch existing entities
        $suppliers = \App\Models\Supplier::inRandomOrder()->take(5)->get();
        $users = \App\Models\User::inRandomOrder()->take(5)->get();
        $products = \App\Models\Product::inRandomOrder()->take(20)->get();

        // Create 5 purchase orders
        for ($i = 0; $i < 5; $i++) {
            $supplier = $suppliers->random();
            $user = $users->random();

            // Create purchase order
            $purchaseOrder = \App\Models\PurchaseOrder::factory()->create([
                'supplier_id' => $supplier->id,
                'user_id' => $user->id,
            ]);

            // Create 2-5 purchase order items
            $itemCount = fake()->numberBetween(2, 5);
            $subtotal = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = fake()->numberBetween(10, 100);
                $unitPrice = fake()->randomFloat(2, 5, 50);
                $discountPercent = fake()->randomFloat(2, 0, 10);
                $taxPercent = fake()->randomFloat(2, 0, 15);

                $discountAmount = ($unitPrice * $quantity) * ($discountPercent / 100);
                $taxAmount = (($unitPrice * $quantity) - $discountAmount) * ($taxPercent / 100);
                $total = ($unitPrice * $quantity) - $discountAmount + $taxAmount;

                \App\Models\PurchaseOrderItem::factory()->create([
                    'order_id' => $purchaseOrder->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                ]);

                $subtotal += $total;
            }

            // Update purchase order totals
            $taxAmount = $subtotal * 0.15; // 15% tax
            $discountAmount = $subtotal * 0.05; // 5% discount
            $shippingAmount = fake()->randomFloat(2, 10, 100);

            $purchaseOrder->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'grand_total' => $subtotal + $taxAmount - $discountAmount + $shippingAmount,
            ]);
        }
    }

    /**
     * Seed sales invoices and their items
     */
    private function seedSales(): void
    {
        // Fetch existing entities
        $customers = \App\Models\Customer::inRandomOrder()->take(10)->get();
        $users = \App\Models\User::inRandomOrder()->take(5)->get();
        $products = \App\Models\Product::inRandomOrder()->take(30)->get();

        // Create 10 sales invoices
        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $user = $users->random();

            // Create sales invoice
            $salesInvoice = \App\Models\SalesInvoice::factory()->create([
                'customer_id' => $customer->id,
                'user_id' => $user->id,
            ]);

            // Create 1-4 sales invoice items
            $itemCount = fake()->numberBetween(1, 4);
            $subtotal = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $products->random();
                $quantity = fake()->numberBetween(1, 10);
                $unitPrice = fake()->randomFloat(2, 10, 200);
                $discountPercent = fake()->randomFloat(2, 0, 20);
                $taxPercent = fake()->randomFloat(2, 0, 15);

                $discountAmount = ($unitPrice * $quantity) * ($discountPercent / 100);
                $taxAmount = (($unitPrice * $quantity) - $discountAmount) * ($taxPercent / 100);
                $total = ($unitPrice * $quantity) - $discountAmount + $taxAmount;

                \App\Models\SalesInvoiceItem::factory()->create([
                    'invoice_id' => $salesInvoice->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                    'tax_percent' => $taxPercent,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                ]);

                $subtotal += $total;
            }

            // Update sales invoice totals
            $taxAmount = $subtotal * 0.15; // 15% tax
            $discountAmount = $subtotal * 0.10; // 10% discount
            $shippingAmount = fake()->randomFloat(2, 5, 50);

            $salesInvoice->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'grand_total' => $subtotal + $taxAmount - $discountAmount + $shippingAmount,
                'paid_amount' => fake()->randomFloat(2, 0, $subtotal + $taxAmount - $discountAmount + $shippingAmount),
            ]);
        }
    }
}
