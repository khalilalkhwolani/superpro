<?php

namespace App\Domains\Sales\Models;

use App\Shared\Domain\AggregateRoot;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Domains\Sales\Events\SalesInvoiceConfirmed;
use App\Domains\Sales\Events\SalesInvoicePaid;
use App\Domains\Sales\Events\SalesInvoiceCancelled;
use App\Domains\Sales\ValueObjects\Money;
use App\Domains\Sales\ValueObjects\Quantity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class SalesInvoice extends AggregateRoot
{
    use HasFactory, SoftDeletes; // Temporarily disabled LogsActivity

    /**
     * @var Collection
     */
    private Collection $domainEvents;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->domainEvents = collect();
    }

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

    // Business Logic - Aggregate Root Methods

    /**
     * Create a new sales invoice
     */
    public static function create(array $data): self
    {
        $invoice = new self($data);
        $invoice->status = 'draft';
        $invoice->invoice_number = $data['invoice_number'] ?? null;

        return $invoice;
    }

    /**
     * Confirm the sales invoice
     *
     * @throws \DomainException
     */
    public function confirm(): void
    {
        $this->ensureCanBeConfirmed();

        $this->status = 'confirmed';

        $this->recordEvent(new SalesInvoiceConfirmed($this->id, $this->invoice_number));
    }

    /**
     * Mark the invoice as paid
     *
     * @throws \DomainException
     */
    public function markAsPaid(): void
    {
        $this->ensureCanBePaid();

        $this->status = 'paid';

        $this->recordEvent(new SalesInvoicePaid($this->id, $this->invoice_number, $this->grand_total));
    }

    /**
     * Cancel the sales invoice
     *
     * @throws \DomainException
     */
    public function cancel(): void
    {
        if ($this->status === 'cancelled') {
            throw new \DomainException('Sales invoice is already cancelled');
        }

        if ($this->status === 'paid') {
            throw new \DomainException('Cannot cancel a paid invoice');
        }

        $this->status = 'cancelled';
    }

    /**
     * Add payment to the invoice
     */
    public function addPayment(float $amount): void
    {
        $paymentMoney = new Money($amount, 'SAR'); // Assuming SAR currency
        $currentPaid = new Money($this->paid_amount, 'SAR');
        $grandTotal = new Money($this->grand_total, 'SAR');

        $newPaidAmount = $currentPaid->add($paymentMoney);

        if ($newPaidAmount->isGreaterThan($grandTotal)) {
            throw new \DomainException('Payment amount exceeds invoice total');
        }

        $this->paid_amount = $newPaidAmount->toFloat();

        // Auto-mark as paid if fully paid
        if ($newPaidAmount->equals($grandTotal)) {
            $this->markAsPaid();
        } elseif ($this->paid_amount > 0 && $this->paid_amount < $this->grand_total) {
            $this->status = 'partially_paid';
        }
    }

    /**
     * Check if invoice is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->paid_amount < $this->grand_total;
    }

    /**
     * Get outstanding amount
     */
    public function getOutstandingAmount(): Money
    {
        $grandTotal = new Money($this->grand_total, 'SAR');
        $paidAmount = new Money($this->paid_amount, 'SAR');

        return $grandTotal->subtract($paidAmount);
    }

    /**
     * Recalculate totals from invoice items
     */
    public function recalculateTotals(): void
    {
        $items = $this->salesInvoiceItems;

        $this->subtotal = $items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        // Recalculate tax, discount, etc. based on business rules
        $this->grand_total = $this->subtotal + $this->tax_amount - $this->discount_amount + $this->shipping_amount;
    }

    /**
     * Ensure invoice can be confirmed
     *
     * @throws \DomainException
     */
    private function ensureCanBeConfirmed(): void
    {
        if ($this->status !== 'draft') {
            throw new \DomainException('Only draft invoices can be confirmed');
        }

        if ($this->salesInvoiceItems->isEmpty()) {
            throw new \DomainException('Invoice must have at least one item');
        }

        if (!$this->customer_id) {
            throw new \DomainException('Invoice must have a customer');
        }
    }

    /**
     * Ensure invoice can be marked as paid
     *
     * @throws \DomainException
     */
    private function ensureCanBePaid(): void
    {
        if ($this->status === 'paid') {
            throw new \DomainException('Invoice is already paid');
        }

        if ($this->paid_amount < $this->grand_total) {
            throw new \DomainException('Invoice is not fully paid');
        }
    }

    // Domain Events Implementation

    /**
     * Record a domain event
     */
    protected function recordEvent($event): void
    {
        $this->domainEvents->push($event);
    }

    /**
     * Get and clear recorded domain events
     */
    public function releaseEvents(): Collection
    {
        $events = $this->domainEvents;
        $this->domainEvents = collect();
        return $events;
    }

    /**
     * Get recorded domain events without clearing them
     */
    public function getRecordedEvents(): Collection
    {
        return $this->domainEvents;
    }

    /**
     * Clear all recorded domain events
     */
    public function clearEvents(): void
    {
        $this->domainEvents = collect();
    }

    // Relationships
    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(\App\Models\Warehouse::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesInvoiceItems()
    {
        return $this->hasMany(SalesInvoiceItem::class, 'sales_invoice_id');
    }

    public function salesInvoicePromotions()
    {
        return $this->hasMany(SalesInvoicePromotion::class, 'sales_invoice_id');
    }

    public function receivables()
    {
        return $this->hasMany(\App\Domains\Finance\Models\Receivable::class, 'sales_invoice_id');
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