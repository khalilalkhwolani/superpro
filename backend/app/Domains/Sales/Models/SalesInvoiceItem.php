<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesInvoiceItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_invoice_id',
        'product_id',
        'variant_id',
        'quantity',
        'unit_price',
        'discount_percent',
        'discount_amount',
        'tax_percent',
        'tax_amount',
        'total',
        'cost_price',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'discount_percent' => 'decimal:2',
        'discount_amount' => 'decimal:4',
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:4',
        'total' => 'decimal:4',
        'cost_price' => 'decimal:4',
    ];

    // Accessor for profit (generated column)
    public function getProfitAttribute()
    {
        return $this->total - ($this->quantity * $this->cost_price);
    }

    // Relationships
    public function salesInvoice()
    {
        return $this->belongsTo(\App\Domains\Sales\Models\SalesInvoice::class, 'sales_invoice_id');
    }

    public function product()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(\App\Domains\Inventory\Models\ProductVariant::class, 'variant_id');
    }
}