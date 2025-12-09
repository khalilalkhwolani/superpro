<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketingCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'status',
        'start_date',
        'end_date',
        'budget',
        'spent_amount',
        'target_audience',
        'criteria',
        'channels',
        'goals',
        'metrics',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'budget' => 'decimal:2',
        'spent_amount' => 'decimal:2',
        'target_audience' => 'array',
        'criteria' => 'array',
        'channels' => 'array',
        'goals' => 'array',
        'metrics' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the campaign audiences for this campaign.
     */
    public function campaignAudiences(): HasMany
    {
        return $this->hasMany(CampaignAudience::class);
    }

    /**
     * Get the customers targeted by this campaign.
     */
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'campaign_audiences')
                    ->withPivot('status', 'engaged_at', 'converted_at')
                    ->withTimestamps();
    }

    /**
     * Scope to get only active campaigns.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                    ->where('status', 'running')
                    ->where('start_date', '<=', now())
                    ->where(function ($q) {
                        $q->whereNull('end_date')
                          ->orWhere('end_date', '>=', now());
                    });
    }

    /**
     * Scope to get campaigns by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get campaigns by type.
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Check if campaign is within budget.
     */
    public function isWithinBudget(): bool
    {
        return $this->budget === null || $this->spent_amount < $this->budget;
    }

    /**
     * Get remaining budget.
     */
    public function getRemainingBudget(): float
    {
        if ($this->budget === null) {
            return 0;
        }

        return max(0, $this->budget - $this->spent_amount);
    }

    /**
     * Update spent amount.
     */
    public function updateSpentAmount(float $amount): bool
    {
        $this->increment('spent_amount', $amount);
        return true;
    }

    /**
     * Get campaign performance metrics.
     */
    public function getPerformanceMetrics(): array
    {
        $audiences = $this->campaignAudiences;

        return [
            'total_audience' => $audiences->count(),
            'engaged_count' => $audiences->where('status', 'engaged')->count(),
            'converted_count' => $audiences->where('status', 'converted')->count(),
            'engagement_rate' => $audiences->count() > 0 ?
                round(($audiences->where('status', 'engaged')->count() / $audiences->count()) * 100, 2) : 0,
            'conversion_rate' => $audiences->count() > 0 ?
                round(($audiences->where('status', 'converted')->count() / $audiences->count()) * 100, 2) : 0,
            'budget_utilization' => $this->budget > 0 ?
                round(($this->spent_amount / $this->budget) * 100, 2) : 0,
        ];
    }
}