<?php

namespace App\Domains\Accounting\Models;

use App\Shared\Domain\AggregateRoot;
use App\Domains\Accounting\Events\JournalEntryPosted;
use App\Domains\Accounting\ValueObjects\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Collection;

class JournalEntry extends AggregateRoot
{
    use HasFactory;

    protected $fillable = [
        'entry_number',
        'entry_date',
        'description',
        'currency_id',
        'exchange_rate',
        'total_debit',
        'total_credit',
        'status',
        'posted_at',
        'created_by',
        'source_type',
        'source_id',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'exchange_rate' => 'decimal:8',
        'total_debit' => 'decimal:4',
        'total_credit' => 'decimal:4',
        'posted_at' => 'datetime',
        'source_id' => 'integer',
    ];

    /**
     * @var Collection
     */
    private Collection $domainEvents;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->domainEvents = collect();
    }

    // Relationships
    public function currency()
    {
        return $this->belongsTo(\App\Models\Currency::class);
    }

    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function journalEntryLines()
    {
        return $this->hasMany(JournalEntryLine::class, 'entry_id');
    }

    // Scopes for status
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopePosted($query)
    {
        return $query->where('status', 'posted');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Scope for date range
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('entry_date', [$startDate, $endDate]);
    }

    // Business Logic - Aggregate Root Methods

    /**
     * Check if the journal entry is balanced (debits = credits)
     */
    public function isBalanced(): bool
    {
        return abs($this->total_debit - $this->total_credit) < 0.01;
    }

    /**
     * Post the journal entry - Business Invariant: must be balanced
     *
     * @throws \DomainException
     */
    public function post(): void
    {
        $this->ensureCanBePosted();

        $this->status = 'posted';
        $this->posted_at = now();

        $this->recordEvent(new JournalEntryPosted($this->id, $this->entry_number));
    }

    /**
     * Cancel the journal entry
     *
     * @throws \DomainException
     */
    public function cancel(): void
    {
        if ($this->status === 'cancelled') {
            throw new \DomainException('Journal entry is already cancelled');
        }

        if ($this->status === 'posted') {
            throw new \DomainException('Cannot cancel a posted journal entry');
        }

        $this->status = 'cancelled';
    }

    /**
     * Add a journal entry line
     */
    public function addLine(JournalEntryLine $line): void
    {
        // Business rule: ensure the line belongs to this entry
        if ($line->entry_id !== $this->id) {
            $line->entry_id = $this->id;
        }

        // Recalculate totals
        $this->recalculateTotals();
    }

    /**
     * Remove a journal entry line
     */
    public function removeLine(JournalEntryLine $line): void
    {
        if ($line->entry_id !== $this->id) {
            throw new \DomainException('Line does not belong to this journal entry');
        }

        $line->delete();
        $this->recalculateTotals();
    }

    /**
     * Recalculate total debit and credit amounts
     */
    private function recalculateTotals(): void
    {
        $lines = $this->journalEntryLines;

        $this->total_debit = $lines->sum('debit_amount');
        $this->total_credit = $lines->sum('credit_amount');
    }

    /**
     * Ensure the journal entry can be posted
     *
     * @throws \DomainException
     */
    private function ensureCanBePosted(): void
    {
        if (!$this->isBalanced()) {
            throw new \DomainException('Cannot post unbalanced journal entry');
        }

        if ($this->status !== 'draft') {
            throw new \DomainException('Only draft journal entries can be posted');
        }

        if ($this->journalEntryLines->isEmpty()) {
            throw new \DomainException('Journal entry must have at least one line');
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
}