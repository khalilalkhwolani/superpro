<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesInvoicePromotion extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'promotion_id',
        'discount_amount',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
    ];

    // Relationships
    public function salesInvoice()
    {
        return $this->belongsTo(SalesInvoice::class, 'invoice_id');
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }
}