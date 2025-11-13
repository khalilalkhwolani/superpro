<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'campaign_type',
        'start_date',
        'end_date',
        'target_segment_id',
        'budget',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'budget' => 'decimal:2',
    ];

    // Relationships
    public function targetSegment()
    {
        return $this->belongsTo(CustomerSegment::class, 'target_segment_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function campaignAudience()
    {
        return $this->hasMany(CampaignAudience::class, 'campaign_id');
    }

    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'campaign_audience', 'campaign_id', 'customer_id')
                    ->withPivot(['sent_at', 'opened_at', 'clicked_at', 'converted_at'])
                    ->withTimestamps();
    }

    // Scopes for campaign types
    public function scopeEmail($query)
    {
        return $query->where('campaign_type', 'email');
    }

    public function scopeSms($query)
    {
        return $query->where('campaign_type', 'sms');
    }

    public function scopePushNotification($query)
    {
        return $query->where('campaign_type', 'push_notification');
    }

    public function scopeDiscount($query)
    {
        return $query->where('campaign_type', 'discount');
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}