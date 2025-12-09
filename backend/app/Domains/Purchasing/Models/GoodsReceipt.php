<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class GoodsReceipt extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['receipt_number', 'supplier_id', 'status', 'receipt_date'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->dontLogIfAttributesChangedOnly(['journal_entry_id']);
    }

    protected $fillable = [
        'receipt_number',
        'purchase_order_id',
        'branch_id',
        'warehouse_id',
        'supplier_id',
        'user_id',
        'receipt_date',
        'total_amount',
        'status',
        'notes',
        'journal_entry_id',
    ];

    protected $casts = [
        'receipt_date' => 'datetime',
    ];

    // Relationships
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function goodsReceiptItems()
    {
        return $this->hasMany(GoodsReceiptItem::class, 'receipt_id');
    }

    public function journalEntry()
    {
        return $this->belongsTo(\App\Domains\Accounting\Models\JournalEntry::class);
    }

    // Domain Methods
    public function complete(): void
    {
        if ($this->status !== 'draft') {
            throw new \Exception('Only draft receipts can be completed');
        }

        $this->status = 'completed';
        $this->save();
    }

    public function cancel(): void
    {
        if ($this->status === 'cancelled') {
            throw new \Exception('Receipt is already cancelled');
        }

        // Check if inventory has been adjusted
        if ($this->goodsReceiptItems()->whereHas('inventoryMovements')->exists()) {
            throw new \Exception('Cannot cancel receipt with inventory adjustments');
        }

        $this->status = 'cancelled';
        $this->save();
    }

    public function getTotalReceivedQuantity(): float
    {
        return $this->goodsReceiptItems->sum('quantity');
    }

    public function getTotalValue(): float
    {
        return $this->goodsReceiptItems->sum(function ($item) {
            return $item->quantity * $item->unit_cost;
        });
    }

    public function hasInventoryAdjustments(): bool
    {
        return $this->goodsReceiptItems()->whereHas('inventoryMovements')->exists();
    }

    public function canBeModified(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Scope a query to only include goods receipts with a given receipt number.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $receiptNumber
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeFindByReceiptNumber($query, string $receiptNumber)
    {
        return $query->where('receipt_number', $receiptNumber);
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }
}