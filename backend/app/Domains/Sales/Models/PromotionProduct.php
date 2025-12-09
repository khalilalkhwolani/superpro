<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionProduct extends Model
{
    use HasFactory;

    protected $table = 'promotion_products';

    protected $fillable = [
        'promotion_id',
        'product_id',
        'discount_override',
        'is_excluded',
    ];

    protected $casts = [
        'discount_override' => 'decimal:2',
        'is_excluded' => 'boolean',
    ];

    /**
     * Get the promotion that owns the promotion product.
     */
    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Get the product that owns the promotion product.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    /**
     * Scope to get included products.
     */
    public function scopeIncluded($query)
    {
        return $query->where('is_excluded', false);
    }

    /**
     * Scope to get excluded products.
     */
    public function scopeExcluded($query)
    {
        return $query->where('is_excluded', true);
    }

    /**
     * Get the effective discount for this product.
     */
    public function getEffectiveDiscount(): ?float
    {
        return $this->discount_override ?? $this->promotion->discount_value;
    }
}