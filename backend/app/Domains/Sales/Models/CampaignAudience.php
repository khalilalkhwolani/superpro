<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignAudience extends Model
{
    use HasFactory;

    protected $table = 'campaign_audiences';

    protected $fillable = [
        'marketing_campaign_id',
        'customer_id',
        'status',
        'engaged_at',
        'converted_at',
        'engagement_score',
        'notes',
    ];

    protected $casts = [
        'engaged_at' => 'datetime',
        'converted_at' => 'datetime',
        'engagement_score' => 'decimal:2',
    ];

    /**
     * Get the marketing campaign that owns the campaign audience.
     */
    public function marketingCampaign(): BelongsTo
    {
        return $this->belongsTo(MarketingCampaign::class);
    }

    /**
     * Get the customer that owns the campaign audience.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Scope to get audiences by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get engaged audiences.
     */
    public function scopeEngaged($query)
    {
        return $query->where('status', 'engaged');
    }

    /**
     * Scope to get converted audiences.
     */
    public function scopeConverted($query)
    {
        return $query->where('status', 'converted');
    }

    /**
     * Mark audience as engaged.
     */
    public function markAsEngaged(): bool
    {
        $this->update([
            'status' => 'engaged',
            'engaged_at' => now(),
        ]);

        return true;
    }

    /**
     * Mark audience as converted.
     */
    public function markAsConverted(): bool
    {
        $this->update([
            'status' => 'converted',
            'converted_at' => now(),
        ]);

        return true;
    }

    /**
     * Update engagement score.
     */
    public function updateEngagementScore(float $score): bool
    {
        $this->update(['engagement_score' => $score]);
        return true;
    }

    /**
     * Check if audience has been engaged.
     */
    public function hasBeenEngaged(): bool
    {
        return $this->status === 'engaged' || $this->status === 'converted';
    }

    /**
     * Check if audience has been converted.
     */
    public function hasBeenConverted(): bool
    {
        return $this->status === 'converted';
    }
}