<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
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
        'usage_limit_per_customer',
        'usage_count',
        'customer_restrictions',
        'product_restrictions',
        'category_restrictions',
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
        'usage_limit_per_customer' => 'integer',
        'usage_count' => 'integer',
        'customer_restrictions' => 'array',
        'product_restrictions' => 'array',
        'category_restrictions' => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($coupon) {
            if (empty($coupon->code)) {
                $coupon->code = strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the sales invoice promotions for this coupon.
     */
    public function salesInvoicePromotions(): HasMany
    {
        return $this->hasMany(SalesInvoicePromotion::class);
    }

    /**
     * Scope to get only active coupons.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('start_date', '<=', now())
                    ->where(function ($q) {
                        $q->whereNull('end_date')
                          ->orWhere('end_date', '>=', now());
                    });
    }

    /**
     * Scope to get coupons available for a customer.
     */
    public function scopeAvailableForCustomer($query, $customerId)
    {
        return $query->where(function ($q) use ($customerId) {
            $q->whereNull('customer_restrictions')
              ->orWhereJsonDoesntContain('customer_restrictions', ['exclude' => [$customerId]]);
        });
    }

    /**
     * Check if coupon is valid for a given amount.
     */
    public function isValidForAmount(float $amount): bool
    {
        return $amount >= ($this->minimum_purchase ?? 0);
    }

    /**
     * Check if coupon can be used by a customer.
     */
    public function canBeUsedByCustomer(int $customerId, int $usageCount = 0): bool
    {
        // Check usage limit per customer
        if ($this->usage_limit_per_customer && $usageCount >= $this->usage_limit_per_customer) {
            return false;
        }

        // Check customer restrictions
        if ($this->customer_restrictions) {
            $excluded = $this->customer_restrictions['exclude'] ?? [];
            if (in_array($customerId, $excluded)) {
                return false;
            }

            $allowed = $this->customer_restrictions['include'] ?? [];
            if (!empty($allowed) && !in_array($customerId, $allowed)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Check if coupon has reached its global usage limit.
     */
    public function hasReachedUsageLimit(): bool
    {
        return $this->usage_limit && $this->usage_count >= $this->usage_limit;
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

    /**
     * Increment usage count.
     */
    public function incrementUsage(): bool
    {
        $this->increment('usage_count');
        return true;
    }
}