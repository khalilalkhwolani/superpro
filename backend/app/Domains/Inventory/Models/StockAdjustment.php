<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $table = 'inventory_adjustments';

    protected $fillable = [
        'reference_number',
        'warehouse_id',
        'adjustment_date',
        'reason',
        'status',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'adjustment_date' => 'datetime',
    ];

    // Relationships
    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    public function inventoryAdjustmentItems()
    {
        return $this->hasMany(\App\Domains\Inventory\Models\InventoryAdjustmentItem::class, 'adjustment_id');
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeApplied($query)
    {
        return $query->where('status', 'applied');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}