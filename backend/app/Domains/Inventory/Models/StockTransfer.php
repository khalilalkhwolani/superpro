<?php

namespace App\Domains\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Warehouse;
use App\Models\User;
use App\Domains\Inventory\Models\StockTransferItem;

class StockTransfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_warehouse_id',
        'notes',
        'received_at',
        'received_by',
        'requested_by',
        'status',
        'to_warehouse_id',
        'transfer_date',
        'transfer_number',
    ];

    protected $casts = [
        'transfer_date' => 'datetime',
    ];

    // Relationships
    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function stockTransferItems()
    {
        return $this->hasMany(StockTransferItem::class, 'transfer_id');
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}