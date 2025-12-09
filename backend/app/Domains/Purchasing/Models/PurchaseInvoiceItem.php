<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceItem extends Model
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

    // Relationships
    public function purchaseInvoice()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'sales_invoice_id');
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