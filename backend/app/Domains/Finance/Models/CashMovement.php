<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_register_id',
        'movement_type',
        'amount',
        'reference_number',
        'description',
        'movement_date',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'movement_date' => 'datetime',
    ];

    // Relationships
    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Scopes for movement types
    public function scopeDeposits($query)
    {
        return $query->where('movement_type', 'deposit');
    }

    public function scopeWithdrawals($query)
    {
        return $query->where('movement_type', 'withdrawal');
    }

    public function scopeTransfersIn($query)
    {
        return $query->where('movement_type', 'transfer_in');
    }

    public function scopeTransfersOut($query)
    {
        return $query->where('movement_type', 'transfer_out');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('movement_date', [$startDate, $endDate]);
    }
}