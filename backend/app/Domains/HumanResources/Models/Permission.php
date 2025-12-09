<?php

namespace App\Domains\HumanResources\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'code',
        'name',
        'module',
        'description',
    ];

    // Relationships
    public function group()
    {
        return $this->belongsTo(PermissionGroup::class, 'group_id');
    }
}