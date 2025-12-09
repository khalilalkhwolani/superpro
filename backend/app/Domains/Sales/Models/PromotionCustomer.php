<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionCustomer extends Model
{
    use HasFactory;

    protected $table = 'promotion_customers';

    protected $fillable = [
        'promotion_id',
        'customer_id',
        'usage_count',
        'last_used_at',
        'is_eligible',
    ];

    protected $casts = [
        'usage_count' => 'integer',
        'last_used_at' => 'datetime',
        'is_eligible' => 'boolean',
    ];

    /**
     * Get the promotion that owns the promotion customer.
     */
    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    /**
     * Get the customer that owns the promotion customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Scope to get eligible customers for a promotion.
     */
    public function scopeEligible($query)
    {
        return $query->where('is_eligible', true);
    }

    /**
     * Scope to get customers who haven't reached usage limit.
     */
    public function scopeWithinUsageLimit($query, $limit)
    {
        return $query->where('usage_count', '<', $limit);
    }

    /**
     * Check if customer can use the promotion.
     */
    public function canUsePromotion(): bool
    {
        if (!$this->is_eligible) {
            return false;
        }

        $promotion = $this->promotion;
        if ($promotion && $promotion->usage_limit) {
            return $this->usage_count < $promotion->usage_limit;
        }

        return true;
    }

    /**
     * Increment usage count.
     */
    public function incrementUsage(): bool
    {
        $this->increment('usage_count');
        $this->update(['last_used_at' => now()]);

        return true;
    }
}