<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'report_type',
        'query',
        'parameters',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'parameters' => 'json',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reportExecutions()
    {
        return $this->hasMany(ReportExecution::class);
    }

    // Scopes for report types
    public function scopeSales($query)
    {
        return $query->where('report_type', 'sales');
    }

    public function scopeInventory($query)
    {
        return $query->where('report_type', 'inventory');
    }

    public function scopeFinancial($query)
    {
        return $query->where('report_type', 'financial');
    }

    public function scopeCustomer($query)
    {
        return $query->where('report_type', 'customer');
    }

    public function scopeCustom($query)
    {
        return $query->where('report_type', 'custom');
    }

    // Scope for active reports
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}