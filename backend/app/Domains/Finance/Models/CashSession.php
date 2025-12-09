<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_register_id',
        'user_id',
        'opening_balance',
        'closing_balance',
        'system_calculated_cash',
        'status',
        'session_start',
        'session_end',
        'notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'system_calculated_cash' => 'decimal:2',
        'session_start' => 'datetime',
        'session_end' => 'datetime',
    ];

    // Accessor for difference (generated column)
    public function getDifferenceAttribute()
    {
        return ($this->closing_balance ?? 0) - ($this->system_calculated_cash ?? 0);
    }

    // Relationships
    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function salesInvoices()
    {
        return $this->hasMany(\App\Domains\Sales\Models\SalesInvoice::class);
    }

    // Scopes for status
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopePendingVerification($query)
    {
        return $query->where('status', 'pending_verification');
    }
}