<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EndOfDayReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'report_date',
        'sales_count',
        'sales_amount',
        'cash_sales',
        'card_sales',
        'credit_sales',
        'returns_count',
        'returns_amount',
        'expenses_amount',
        'cash_in_hand',
        'system_calculated_cash',
        'difference',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'report_date' => 'date',
        'sales_count' => 'integer',
        'sales_amount' => 'decimal:2',
        'cash_sales' => 'decimal:2',
        'card_sales' => 'decimal:2',
        'credit_sales' => 'decimal:2',
        'returns_count' => 'integer',
        'returns_amount' => 'decimal:2',
        'expenses_amount' => 'decimal:2',
        'cash_in_hand' => 'decimal:2',
        'system_calculated_cash' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('report_date', [$startDate, $endDate]);
    }

    // Scope for branch
    public function scopeForBranch($query, $branchId)
    {
        return $query->where('branch_id', $branchId);
    }
}