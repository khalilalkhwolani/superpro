<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRegister extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'account_id',
        'currency_id',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function account()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\ChartOfAccount::class, 'account_id');
    }

    public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class);
    }

    public function cashSessions()
    {
        return $this->hasMany(CashSession::class);
    }

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class);
    }

    public function salesInvoices()
    {
        return $this->hasMany(\App\Domains\Sales\Models\SalesInvoice::class);
    }

    // Scopes for active registers
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}