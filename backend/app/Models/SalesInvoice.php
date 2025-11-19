<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SalesInvoice extends Model
{
    use HasFactory, SoftDeletes; // Temporarily disabled LogsActivity

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['invoice_number', 'customer_id', 'status', 'subtotal', 'grand_total', 'paid_amount'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->dontLogIfAttributesChangedOnly(['journal_entry_id']);
    }

    protected $fillable = [
        'invoice_number',
        'branch_id',
        'warehouse_id',
        'customer_id',
        'user_id',
        'cash_register_id',
        'cash_register_session_id',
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
        return $this->belongsTo(Branch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function cashSession()
    {
        return $this->belongsTo(CashSession::class, 'cash_register_session_id');
    }

    public function salesInvoiceItems()
    {
        return $this->hasMany(SalesInvoiceItem::class, 'invoice_id');
    }

    public function salesInvoicePromotions()
    {
        return $this->hasMany(SalesInvoicePromotion::class, 'invoice_id');
    }

    public function receivables()
    {
        return $this->hasMany(Receivable::class, 'invoice_id');
    }

    public function journalEntry()
    {
        return $this->belongsTo(JournalEntry::class);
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

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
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