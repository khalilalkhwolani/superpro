<?php

namespace App\Domains\Purchasing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class PurchaseInvoice extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['invoice_number', 'supplier_id', 'status', 'subtotal', 'grand_total', 'paid_amount'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->dontLogIfAttributesChangedOnly(['journal_entry_id']);
    }

    protected $fillable = [
        'invoice_number',
        'purchase_order_id',
        'branch_id',
        'supplier_id',
        'warehouse_id',
        'user_id',
        'invoice_date',
        'due_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'shipping_amount',
        'grand_total',
        'paid_amount',
        'status',
        'source',
        'notes',
        'journal_entry_id',
    ];

    protected $casts = [
        'invoice_date' => 'datetime',
        'due_date' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    // Accessor for due_amount (generated column)
    public function getDueAmountAttribute()
    {
        return $this->grand_total - $this->paid_amount;
    }

    // Relationships
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    // Domain Methods
    public function confirm(): void
    {
        if ($this->status !== 'draft') {
            throw new \Exception('Only draft invoices can be confirmed');
        }

        $this->status = 'confirmed';
        $this->save();
    }

    public function cancel(): void
    {
        if (in_array($this->status, ['paid', 'cancelled'])) {
            throw new \Exception('Invoice cannot be cancelled');
        }

        $this->status = 'cancelled';
        $this->save();
    }

    public function recordPayment(float $amount): void
    {
        $newPaidAmount = $this->paid_amount + $amount;

        if ($newPaidAmount > $this->grand_total) {
            throw new \Exception('Payment amount exceeds invoice total');
        }

        $this->paid_amount = $newPaidAmount;

        if ($newPaidAmount >= $this->grand_total) {
            $this->status = 'paid';
        } elseif ($newPaidAmount > 0) {
            $this->status = 'partially_paid';
        }

        $this->save();
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'paid';
    }

    public function markAsOverdue(): void
    {
        if ($this->isOverdue() && $this->status !== 'overdue') {
            $this->status = 'overdue';
            $this->save();
        }
    }

    public function getOutstandingAmount(): float
    {
        return $this->grand_total - $this->paid_amount;
    }

    public function isFullyPaid(): bool
    {
        return $this->paid_amount >= $this->grand_total;
    }

    public function canBeModified(): bool
    {
        return in_array($this->status, ['draft']);
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopePartiallyPaid($query)
    {
        return $query->where('status', 'partially_paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Scopes for source
    public function scopePos($query)
    {
        return $query->where('source', 'pos');
    }

    public function scopeOnline($query)
    {
        return $query->where('source', 'online');
    }

    public function scopeMobile($query)
    {
        return $query->where('source', 'mobile');
    }

    public function scopeApi($query)
    {
        return $query->where('source', 'api');
    }
}