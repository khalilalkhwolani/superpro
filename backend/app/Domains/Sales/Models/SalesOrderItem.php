<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_order_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'product_sku',
        'quantity',
        'unit_price',
        'discount_rate',
        'discount_amount',
        'tax_rate',
        'tax_amount',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the sales order that owns the item.
     */
    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    /**
     * Get the product that owns the item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    /**
     * Get the product variant that owns the item.
     */
    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\ProductVariant::class, 'product_variant_id');
    }

    /**
     * Calculate line total.
     */
    public function calculateTotal(): float
    {
        $lineTotal = $this->quantity * $this->unit_price;
        $discountAmount = $lineTotal * ($this->discount_rate / 100);
        $taxAmount = ($lineTotal - $discountAmount) * ($this->tax_rate / 100);

        return $lineTotal - $discountAmount + $taxAmount;
    }

    /**
     * Update calculated fields.
     */
    public function updateCalculatedFields(): void
    {
        $lineTotal = $this->quantity * $this->unit_price;
        $this->discount_amount = $lineTotal * ($this->discount_rate / 100);
        $this->tax_amount = ($lineTotal - $this->discount_amount) * ($this->tax_rate / 100);
        $this->total_amount = $lineTotal - $this->discount_amount + $this->tax_amount;

        $this->save();
    }

    /**
     * Check if item is fully delivered.
     */
    public function isFullyDelivered(): bool
    {
        // This would be compared with delivery/shipping records
        // For now, return false as we don't have delivery tracking yet
        return false;
    }

    /**
     * Get remaining quantity to deliver.
     */
    public function getRemainingQuantity(): float
    {
        // This would calculate based on delivery records
        // For now, return the full quantity
        return $this->quantity;
    }
}