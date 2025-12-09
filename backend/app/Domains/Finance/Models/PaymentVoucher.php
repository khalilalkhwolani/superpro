<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'voucher_number',
        'voucher_type',
        'voucher_date',
        'amount',
        'currency_id',
        'exchange_rate',
        'payee_name',
        'payment_method',
        'reference_number',
        'account_id',
        'description',
        'status',
        'created_by',
        'approved_by',
    ];

    protected $casts = [
        'voucher_date' => 'date',
        'amount' => 'decimal:2',
        'exchange_rate' => 'decimal:8',
    ];

    // Relationships
    public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class);
    }

    public function account()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\ChartOfAccount::class, 'account_id');
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    // Scopes for voucher types
    public function scopeReceipts($query)
    {
        return $query->where('voucher_type', 'receipt');
    }

    public function scopePayments($query)
    {
        return $query->where('voucher_type', 'payment');
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Scopes for payment methods
    public function scopeCash($query)
    {
        return $query->where('payment_method', 'cash');
    }

    public function scopeBankTransfer($query)
    {
        return $query->where('payment_method', 'bank_transfer');
    }

    public function scopeCheque($query)
    {
        return $query->where('payment_method', 'cheque');
    }

    public function scopeCreditCard($query)
    {
        return $query->where('payment_method', 'credit_card');
    }
}