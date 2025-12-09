<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receivable extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'sales_invoice_id',
        'amount',
        'paid_amount',
        'due_date',
        'status',
        'last_reminder_date',
        'reminder_count',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'last_reminder_date' => 'date',
        'reminder_count' => 'integer',
    ];

    // Accessor for due_amount (generated column)
    public function getDueAmountAttribute()
    {
        return $this->amount - $this->paid_amount;
    }

    // Relationships
    public function customer()
    {
        return $this->belongsTo(\App\Domains\Sales\Models\Customer::class);
    }

    public function salesInvoice()
    {
        return $this->belongsTo(\App\Domains\Sales\Models\SalesInvoice::class, 'sales_invoice_id');
    }

    public function receivableTransactions()
    {
        return $this->hasMany(ReceivableTransaction::class);
    }

    // Scopes for status
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeBadDebt($query)
    {
        return $query->where('status', 'bad_debt');
    }

    // Scope for overdue receivables
    public function scopeOverdueNow($query)
    {
        return $query->where('due_date', '<', now())
                    ->where('status', '!=', 'paid')
                    ->where('status', '!=', 'bad_debt');
    }
}