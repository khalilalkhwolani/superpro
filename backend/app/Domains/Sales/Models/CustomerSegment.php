<?php

namespace App\Domains\Sales\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerSegment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'criteria',
        'is_active',
        'color',
        'priority',
    ];

    protected $casts = [
        'criteria' => 'array',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    /**
     * Get the customer segment assignments for this segment.
     */
    public function customerSegmentAssignments(): HasMany
    {
        return $this->hasMany(CustomerSegmentAssignment::class);
    }

    /**
     * Get the customers assigned to this segment.
     */
    public function customers()
    {
        return $this->belongsToMany(Customer::class, 'customer_segment_assignments')
                    ->withPivot('assigned_at', 'assigned_by')
                    ->withTimestamps();
    }

    /**
     * Scope to get only active segments.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by priority.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('priority', 'desc')->orderBy('name');
    }
}