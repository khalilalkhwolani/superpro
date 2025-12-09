<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesInvoicePromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_invoice_id',
        'promotion_id',
        'discount_amount',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
    ];

    // Relationships
    public function salesInvoice()
    {
        return $this->belongsTo(\App\Domains\Sales\Models\SalesInvoice::class, 'sales_invoice_id');
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}