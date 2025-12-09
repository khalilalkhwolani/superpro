<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_return_id',
        'sales_invoice_item_id',
        'product_id',
        'product_variant_id',
        'product_name',
        'product_sku',
        'quantity',
        'unit_price',
        'return_reason',
        'condition',
        'action', // 'refund', 'exchange', 'restock', 'repair'
        'refund_amount',
        'restock_quantity',
        'exchange_product_id',
        'exchange_quantity',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'restock_quantity' => 'decimal:2',
        'exchange_quantity' => 'decimal:2',
    ];

    /**
     * Get the sales return that owns the item.
     */
    public function salesReturn(): BelongsTo
    {
        return $this->belongsTo(SalesReturn::class);
    }

    /**
     * Get the sales invoice item that owns the return item.
     */
    public function salesInvoiceItem(): BelongsTo
    {
        return $this->belongsTo(SalesInvoiceItem::class);
    }

    /**
     * Get the product that owns the return item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    /**
     * Get the product variant that owns the return item.
     */
    public function productVariant(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\ProductVariant::class, 'product_variant_id');
    }

    /**
     * Get the exchange product.
     */
    public function exchangeProduct(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class, 'exchange_product_id');
    }

    /**
     * Scope to get items by action.
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to get items that require restocking.
     */
    public function scopeRequiresRestocking($query)
    {
        return $query->where('action', 'restock')->where('restock_quantity', '>', 0);
    }

    /**
     * Scope to get items that require refund.
     */
    public function scopeRequiresRefund($query)
    {
        return $query->whereIn('action', ['refund', 'exchange']);
    }

    /**
     * Check if item can be restocked.
     */
    public function canBeRestocked(): bool
    {
        return in_array($this->condition, ['new', 'like_new', 'good']) &&
               $this->action === 'restock';
    }

    /**
     * Calculate refund amount for this item.
     */
    public function calculateRefundAmount(): float
    {
        if ($this->refund_amount) {
            return $this->refund_amount;
        }

        return $this->quantity * $this->unit_price;
    }

    /**
     * Check if item is valid for return.
     */
    public function isValidForReturn(): bool
    {
        return $this->quantity > 0 &&
               !empty($this->return_reason) &&
               in_array($this->condition, ['new', 'like_new', 'good', 'fair', 'poor']);
    }
}