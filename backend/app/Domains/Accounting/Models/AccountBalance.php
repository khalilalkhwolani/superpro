<?php

namespace App\Domains\Accounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id',
        'currency_id',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:4',
    ];

    // Relationships
    public function account()
    {
        return $this->belongsTo(ChartOfAccount::class, 'account_id');
    }

    public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class);
    }

    // Scope for positive balances
    public function scopePositive($query)
    {
        return $query->where('balance', '>', 0);
    }

    // Scope for negative balances
    public function scopeNegative($query)
    {
        return $query->where('balance', '<', 0);
    }
}