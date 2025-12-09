<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryAdjustmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'adjustment_id',
        'product_id',
        'variant_id',
        'current_quantity',
        'adjusted_quantity',
        'adjustment_quantity',
        'reason',
    ];

    protected $casts = [
        'current_quantity' => 'decimal:4',
        'adjusted_quantity' => 'decimal:4',
        'adjustment_quantity' => 'decimal:4',
    ];

    // Relationships
    public function adjustment()
    {
        return $this->belongsTo(InventoryAdjustment::class, 'adjustment_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }
}