<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number',
        'customer_id',
        'amount',
        'payment_date',
        'cash_account_id',
        'journal_entry_id',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'payment_date' => 'date',
    ];

    // Relationships
    public function customer()
    {
        return $this->belongsTo(\App\Domains\Sales\Models\Customer::class);
    }

    public function cashAccount()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\ChartOfAccount::class, 'cash_account_id');
    }

    public function journalEntry()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\JournalEntry::class);
    }
}