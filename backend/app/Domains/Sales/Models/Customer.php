<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_code',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'customer_type',
        'tax_id',
        'credit_limit',
        'current_balance',
        'loyalty_points',
        'is_active',
        'created_by',
        'chart_of_account_id',
    ];

    protected $casts = [
        'customer_type' => 'string',
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'loyalty_points' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function salesInvoices()
    {
        return $this->hasMany(SalesInvoice::class);
    }

    public function receivables()
    {
        return $this->hasMany(\App\Domains\Finance\Models\Receivable::class);
    }

    public function customerSegmentAssignments()
    {
        return $this->hasMany(CustomerSegmentAssignment::class);
    }

    public function segments()
    {
        return $this->belongsToMany(CustomerSegment::class, 'customer_segment_assignments', 'customer_id', 'segment_id')
                    ->withPivot('assigned_at')
                    ->withTimestamps();
    }

    public function promotionCustomers()
    {
        return $this->hasMany(PromotionCustomer::class);
    }

    public function promotions()
    {
        return $this->belongsToMany(Promotion::class, 'promotion_customers', 'customer_id', 'promotion_id')
                    ->withTimestamps();
    }

    public function campaignAudience()
    {
        return $this->hasMany(CampaignAudience::class);
    }

    public function marketingCampaigns()
    {
        return $this->belongsToMany(MarketingCampaign::class, 'campaign_audience', 'customer_id', 'campaign_id')
                    ->withPivot(['sent_at', 'opened_at', 'clicked_at', 'converted_at'])
                    ->withTimestamps();
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\ChartOfAccount::class);
    }

    public function customerPayments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    // Scopes for customer types
    public function scopeRetail($query)
    {
        return $query->where('customer_type', 'retail');
    }

    public function scopeWholesale($query)
    {
        return $query->where('customer_type', 'wholesale');
    }

    public function scopeCorporate($query)
    {
        return $query->where('customer_type', 'corporate');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}