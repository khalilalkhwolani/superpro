<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_number',
        'customer_id',
        'sales_invoice_id',
        'return_date',
        'status',
        'return_reason',
        'subtotal',
        'tax_rate',
        'tax_amount',
        'discount_rate',
        'discount_amount',
        'refund_amount',
        'restock_fee',
        'processing_fee',
        'net_refund',
        'notes',
        'approved_by',
        'approved_at',
        'processed_by',
        'processed_at',
        'branch_id',
        'created_by',
    ];

    protected $casts = [
        'return_date' => 'datetime',
        'approved_at' => 'datetime',
        'processed_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'restock_fee' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'net_refund' => 'decimal:2',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($return) {
            if (empty($return->return_number)) {
                $return->return_number = 'SR-' . date('Y') . '-' . str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Get the sales return items for this return.
     */
    public function salesReturnItems(): HasMany
    {
        return $this->hasMany(SalesReturnItem::class);
    }

    /**
     * Get the customer that owns the return.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the sales invoice that owns the return.
     */
    public function salesInvoice(): BelongsTo
    {
        return $this->belongsTo(SalesInvoice::class);
    }

    /**
     * Get the user who approved the return.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }

    /**
     * Get the user who processed the return.
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'processed_by');
    }

    /**
     * Get the user who created the return.
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Scope to get returns by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get returns for a specific customer.
     */
    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope to get returns for a specific invoice.
     */
    public function scopeForInvoice($query, $invoiceId)
    {
        return $query->where('sales_invoice_id', $invoiceId);
    }

    /**
     * Scope to get pending returns.
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending_approval', 'approved']);
    }

    /**
     * Check if return can be processed.
     */
    public function canBeProcessed(): bool
    {
        return in_array($this->status, ['approved', 'pending_approval']);
    }

    /**
     * Calculate net refund amount.
     */
    public function calculateNetRefund(): float
    {
        return $this->refund_amount - $this->restock_fee - $this->processing_fee;
    }

    /**
     * Check if return affects inventory.
     */
    public function affectsInventory(): bool
    {
        return $this->salesReturnItems->contains(function ($item) {
            return $item->action === 'restock';
        });
    }
}