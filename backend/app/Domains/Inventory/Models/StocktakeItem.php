<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class StocktakeItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'stocktake_id',
        'product_id',
        'variant_id',
        'system_quantity',
        'counted_quantity',
        'adjustment_status',
        'adjustment_notes',
        'adjusted_by',
        'adjusted_at',
    ];

    protected $casts = [
        'system_quantity' => 'decimal:4',
        'counted_quantity' => 'decimal:4',
        'adjusted_at' => 'datetime',
    ];

    // Accessor for difference (generated column)
    public function getDifferenceAttribute()
    {
        return $this->counted_quantity - $this->system_quantity;
    }

    // Relationships
    public function stocktake()
    {
        return $this->belongsTo(Stocktake::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function adjuster()
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }

    // Scopes for adjustment status
    public function scopePending($query)
    {
        return $query->where('adjustment_status', 'pending');
    }

    public function scopeAdjusted($query)
    {
        return $query->where('adjustment_status', 'adjusted');
    }

    public function scopeSkipped($query)
    {
        return $query->where('adjustment_status', 'skipped');
    }
}