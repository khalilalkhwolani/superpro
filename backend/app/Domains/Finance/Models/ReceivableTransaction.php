<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivableTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'receivable_id',
        'transaction_type',
        'amount',
        'transaction_date',
        'reference_number',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    // Relationships
    public function receivable()
    {
        return $this->belongsTo(Receivable::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Scopes for transaction types
    public function scopePayments($query)
    {
        return $query->where('transaction_type', 'payment');
    }

    public function scopeAdjustments($query)
    {
        return $query->where('transaction_type', 'adjustment');
    }

    public function scopeWriteOffs($query)
    {
        return $query->where('transaction_type', 'write_off');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }
}