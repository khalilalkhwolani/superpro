<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_id',
        'quantity',
        'received_quantity',
        'unit_price',
        'discount_percent',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'received_quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'discount_percent' => 'decimal:2',
        'discount_amount' => 'decimal:4',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:4',
        'total' => 'decimal:4',
    ];

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\ProductVariant::class, 'variant_id');
    }

    // Accessor for remaining quantity
    public function getRemainingQuantityAttribute()
    {
        return $this->quantity - $this->received_quantity;
    }
}