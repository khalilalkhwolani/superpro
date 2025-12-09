<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
    
            ->logOnly(['order_number', 'supplier_id', 'warehouse_id', 'status', 'subtotal', 'grand_total'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'order_number',
        'branch_id',
        'supplier_id',
        'warehouse_id',
        'user_id',
        'order_date',
        'expected_date',
        'status',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'shipping_amount',
        'grand_total',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'expected_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    // Relationships
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function supplier()
    {
        return $this->belongsTo(\App\Domains\Purchasing\Models\Supplier::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function purchaseOrderItems()
    {
        return $this->hasMany(\App\Domains\Purchasing\Models\PurchaseOrderItem::class, 'order_id');
    }

    // Domain Methods
    public function approve(): void
    {
        if ($this->status !== 'pending') {
            throw new \Exception('Only pending orders can be approved');
        }

        $this->status = 'approved';
        $this->save();
    }

    public function reject(): void
    {
        if ($this->status !== 'pending') {
            throw new \Exception('Only pending orders can be rejected');
        }

        $this->status = 'rejected';
        $this->save();
    }

    public function cancel(): void
    {
        if (in_array($this->status, ['completed', 'cancelled'])) {
            throw new \Exception('Order cannot be cancelled');
        }

        // Check if any items have been received
        if ($this->purchaseOrderItems()->where('received_quantity', '>', 0)->exists()) {
            throw new \Exception('Cannot cancel order with received items');
        }

        $this->status = 'cancelled';
        $this->save();
    }

    public function getTotalReceivedQuantity(): float
    {
        return $this->purchaseOrderItems->sum('received_quantity');
    }

    public function getTotalOrderedQuantity(): float
    {
        return $this->purchaseOrderItems->sum('quantity');
    }

    public function getRemainingQuantity(): float
    {
        return $this->getTotalOrderedQuantity() - $this->getTotalReceivedQuantity();
    }

    public function isFullyReceived(): bool
    {
        return $this->getRemainingQuantity() <= 0;
    }

    public function isPartiallyReceived(): bool
    {
        return $this->getTotalReceivedQuantity() > 0 && !$this->isFullyReceived();
    }

    public function updateStatusBasedOnReceipt(): void
    {
        if ($this->isFullyReceived()) {
            $this->status = 'fully_received';
        } elseif ($this->isPartiallyReceived()) {
            $this->status = 'partially_received';
        }

        $this->save();
    }

    public function canBeModified(): bool
    {
        return in_array($this->status, ['draft', 'pending']);
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopePartial($query)
    {
        return $query->where('status', 'partial');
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