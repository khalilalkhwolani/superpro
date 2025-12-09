<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerSegmentAssignment extends Model
{
    use HasFactory;

    protected $table = 'customer_segment_assignments';

    protected $fillable = [
        'customer_id',
        'customer_segment_id',
        'assigned_at',
        'assigned_by',
        'notes',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
    ];

    /**
     * Get the customer that owns the assignment.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the customer segment that owns the assignment.
     */
    public function customerSegment(): BelongsTo
    {
        return $this->belongsTo(CustomerSegment::class);
    }

    /**
     * Get the user who assigned the segment.
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'assigned_by');
    }

    /**
     * Scope to get assignments for a specific customer.
     */
    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope to get assignments for a specific segment.
     */
    public function scopeForSegment($query, $segmentId)
    {
        return $query->where('customer_segment_id', $segmentId);
    }

    /**
     * Scope to get current assignments (not ended).
     */
    public function scopeCurrent($query)
    {
        return $query->whereNull('ended_at');
    }
}