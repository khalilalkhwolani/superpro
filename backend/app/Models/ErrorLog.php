<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErrorLog extends Model
{
    protected $fillable = [
        'error_type',
        'error_code',
        'message',
        'stack_trace',
        'file',
        'line',
        'class',
        'method',
        'context',
        'request_id',
        'url',
        'http_method',
        'ip_address',
        'user_agent',
        'user_id',
        'environment',
        'channel',
        'is_resolved',
        'resolved_at',
        'resolution_notes',
        'occurrence_count',
        'first_occurred_at',
        'last_occurred_at',
    ];

    protected $casts = [
        'context' => 'array',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
        'first_occurred_at' => 'datetime',
        'last_occurred_at' => 'datetime',
        'occurrence_count' => 'integer',
        'line' => 'integer',
    ];

    /**
     * Get the user that owns the error log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for unresolved errors
     */
    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    /**
     * Scope for errors by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('error_type', $type);
    }

    /**
     * Scope for errors in date range
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope for critical errors
     */
    public function scopeCritical($query)
    {
        return $query->where('error_type', 'critical');
    }

    /**
     * Mark error as resolved
     */
    public function markAsResolved(?string $notes = null): void
    {
        $this->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'resolution_notes' => $notes,
        ]);
    }

    /**
     * Increment occurrence count
     */
    public function incrementOccurrence(): void
    {
        $this->increment('occurrence_count');
        $this->update(['last_occurred_at' => now()]);
    }

    /**
     * Get similar errors (same message and file/line)
     */
    public function getSimilarErrors()
    {
        return static::where('message', $this->message)
            ->where('file', $this->file)
            ->where('line', $this->line)
            ->where('id', '!=', $this->id)
            ->get();
    }
}
