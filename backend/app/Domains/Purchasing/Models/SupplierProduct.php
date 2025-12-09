<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'product_id',
        'sku',
        'cost_price',
        'min_order_quantity',
        'lead_time_days',
        'is_preferred',
    ];

    protected $casts = [
        'cost_price' => 'decimal:4',
        'min_order_quantity' => 'decimal:4',
        'lead_time_days' => 'integer',
        'is_preferred' => 'boolean',
    ];

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    // Scopes for preferred suppliers
    public function scopePreferred($query)
    {
        return $query->where('is_preferred', true);
    }

    // Scope for products with minimum order quantity
    public function scopeWithMinOrder($query, $quantity)
    {
        return $query->where('min_order_quantity', '<=', $quantity);
    }
}