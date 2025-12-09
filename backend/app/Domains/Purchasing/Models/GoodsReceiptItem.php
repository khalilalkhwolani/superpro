<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodsReceiptItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_id',
        'product_id',
        'variant_id',
        'quantity',
        'unit_cost',
        'batch_number',
        'expiry_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_cost' => 'decimal:4',
        'expiry_date' => 'date',
    ];

    // Relationships
    public function goodsReceipt()
    {
        return $this->belongsTo(GoodsReceipt::class, 'receipt_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\ProductVariant::class, 'variant_id');
    }

    // Scope for expired items
    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    // Scope for items with batch numbers
    public function scopeWithBatch($query)
    {
        return $query->whereNotNull('batch_number');
    }
}