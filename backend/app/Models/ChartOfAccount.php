<?php

namespace App\Models;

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
        return $this->belongsTo(Currency::class);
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
        return $this->hasMany(PaymentVoucher::class, 'account_id');
    }

    public function expenseCategories()
    {
        return $this->hasMany(ExpenseCategory::class, 'account_id');
    }

    public function cashRegisters()
    {
        return $this->hasMany(CashRegister::class, 'account_id');
    }
}