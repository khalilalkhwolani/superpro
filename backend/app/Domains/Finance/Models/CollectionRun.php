<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_id',
        'run_date',
        'customers_count',
        'success_count',
        'status',
        'notes',
    ];

    protected $casts = [
        'run_date' => 'date',
        'customers_count' => 'integer',
        'success_count' => 'integer',
    ];

    // Relationships
    public function collectionRule()
    {
        return $this->belongsTo(CollectionRule::class, 'rule_id');
    }

    // Scopes for status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRunning($query)
    {
        return $query->where('status', 'running');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('run_date', [$startDate, $endDate]);
    }
}