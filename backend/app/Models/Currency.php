<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'is_default',
        'exchange_rate',
        'is_active',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'exchange_rate' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function companyProfiles()
    {
        return $this->hasMany(CompanyProfile::class);
    }

    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class);
    }

    public function accountBalances()
    {
        return $this->hasMany(AccountBalance::class);
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }

    public function paymentVouchers()
    {
        return $this->hasMany(PaymentVoucher::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function cashRegisters()
    {
        return $this->hasMany(CashRegister::class);
    }
}