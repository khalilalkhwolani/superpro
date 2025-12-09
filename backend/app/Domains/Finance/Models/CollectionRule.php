<?php

namespace App\Domains\Finance\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollectionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'days_overdue',
        'action_type',
        'is_active',
    ];

    protected $casts = [
        'days_overdue' => 'integer',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function collectionRuns()
    {
        return $this->hasMany(CollectionRun::class, 'rule_id');
    }
}