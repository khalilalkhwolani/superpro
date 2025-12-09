<?php

namespace App\Domains\Accounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntryLine extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'entry_id',
        'account_id',
        'line_no',
        'description',
        'debit_amount',
        'credit_amount',
        'branch_id',
    ];

    protected $casts = [
        'line_no' => 'integer',
        'debit_amount' => 'decimal:4',
        'credit_amount' => 'decimal:4',
    ];

    // Relationships
    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class, 'entry_id');
    }

    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    // Scope for debit lines
    public function scopeDebits($query)
    {
        return $query->where('debit_amount', '>', 0);
    }

    // Scope for credit lines
    public function scopeCredits($query)
    {
        return $query->where('credit_amount', '>', 0);
    }

    // Scope for account
    public function scopeForAccount($query, $accountId)
    {
        return $query->where('account_id', $accountId);
    }
}