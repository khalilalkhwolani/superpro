<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'discount_type',
        'discount_value',
        'minimum_purchase',
        'maximum_discount',
        'start_date',
        'end_date',
        'is_active',
        'usage_limit',
        'usage_count',
        'applicable_products',
        'applicable_categories',
        'customer_restrictions',
        'priority',
        'created_by',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'minimum_purchase' => 'decimal:2',
        'maximum_discount' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'usage_limit' => 'integer',
        'usage_count' => 'integer',
        'applicable_products' => 'array',
        'applicable_categories' => 'array',
        'customer_restrictions' => 'array',
        'priority' => 'integer',
    ];

    /**
     * Get the promotion customers for this promotion.
     */
    public function promotionCustomers(): HasMany
    {
        return $this->hasMany(PromotionCustomer::class);
    }

    /**
     * Get the promotion products for this promotion.
     */
    public function promotionProducts(): HasMany
    {
        return $this->hasMany(PromotionProduct::class);
    }

    /**
     * Get the sales invoice promotions for this promotion.
     */
    public function salesInvoicePromotions(): HasMany
    {
        return $this->hasMany(SalesInvoicePromotion::class);
    }

    /**
     * Get the applicable products for this promotion.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(\App\Domains\Inventory\Models\Product::class, 'promotion_products')
                    ->withPivot('discount_override')
                    ->withTimestamps();
    }

    /**
     * Scope to get only active promotions.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    /**
     * Scope to get promotions available for a customer.
     */
    public function scopeAvailableForCustomer($query, $customerId)
    {
        return $query->where(function ($q) {
            $q->whereNull('customer_restrictions')
              ->orWhereJsonDoesntContain('customer_restrictions', ['exclude' => [$customerId]]);
        });
    }

    /**
     * Check if promotion is valid for a given amount.
     */
    public function isValidForAmount(float $amount): bool
    {
        return $amount >= ($this->minimum_purchase ?? 0);
    }

    /**
     * Calculate discount for a given amount.
     */
    public function calculateDiscount(float $amount): float
    {
        if (!$this->isValidForAmount($amount)) {
            return 0;
        }

        $discount = 0;

        if ($this->discount_type === 'percentage') {
            $discount = $amount * ($this->discount_value / 100);
        } elseif ($this->discount_type === 'fixed') {
            $discount = $this->discount_value;
        }

        // Apply maximum discount limit if set
        if ($this->maximum_discount && $discount > $this->maximum_discount) {
            $discount = $this->maximum_discount;
        }

        return $discount;
    }
}