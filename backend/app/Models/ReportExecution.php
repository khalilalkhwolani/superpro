<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportExecution extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'parameters',
        'execution_time',
        'rows_count',
        'file_path',
        'executed_by',
    ];

    protected $casts = [
        'parameters' => 'json',
        'execution_time' => 'decimal:2',
        'rows_count' => 'integer',
    ];

    // Relationships
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function executor()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('executed_at', [$startDate, $endDate]);
    }

    // Scope for successful executions
    public function scopeSuccessful($query)
    {
        return $query->whereNotNull('rows_count');
    }
}