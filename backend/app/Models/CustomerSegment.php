<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'criteria',
        'is_active',
    ];

    protected $casts = [
        'criteria' => 'json',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_segment_assignments', 'segment_id', 'customer_id')
                    ->withPivot('assigned_at')
                    ->withTimestamps();
    }

    public function marketingCampaigns()
    {
        return $this->hasMany(MarketingCampaign::class, 'target_segment_id');
    }
}