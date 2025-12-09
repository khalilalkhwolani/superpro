<?php

namespace App\Domains\Accounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_code',
        'account_name',
        'system_name',
        'parent_id',
        'account_type',
        'account_category',
        'is_control_account',
        'is_bank_account',
        'bank_account_number',
        'bank_name',
        'currency_id',
        'is_active',
    ];

    protected $casts = [
        'is_control_account' => 'boolean',
        'is_bank_account' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }

    public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class);
    }

    public function accountBalances()
    {
        return $this->hasMany(AccountBalance::class, 'account_id');
    }

    public function journalEntryLines()
    {
        return $this->hasMany(JournalEntryLine::class, 'account_id');
    }

    public function paymentVouchers()
    {
        return $this->hasMany(\App\Models\PaymentVoucher::class, 'account_id');
    }

    public function expenseCategories()
    {
        return $this->hasMany(\App\Models\ExpenseCategory::class, 'account_id');
    }

    public function cashRegisters()
    {
        return $this->hasMany(\App\Models\CashRegister::class, 'account_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('account_type', $type);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('account_category', $category);
    }

    // Helper methods
    public function isAsset(): bool
    {
        return $this->account_type === 'asset';
    }

    public function isLiability(): bool
    {
        return $this->account_type === 'liability';
    }

    public function isEquity(): bool
    {
        return $this->account_type === 'equity';
    }

    public function isRevenue(): bool
    {
        return $this->account_type === 'revenue';
    }

    public function isExpense(): bool
    {
        return $this->account_type === 'expense';
    }

    public function getBalanceAttribute(): float
    {
        // Calculate balance from journal entries
        $debit = $this->journalEntryLines()->sum('debit_amount');
        $credit = $this->journalEntryLines()->sum('credit_amount');

        // For assets/liabilities: Debit - Credit
        // For equity/revenue/expenses: Credit - Debit
        if ($this->isAsset() || $this->isLiability()) {
            return $debit - $credit;
        } else {
            return $credit - $debit;
        }
    }
}