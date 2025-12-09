<?php

namespace App\Domains\HumanResources\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'module',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function permissions()
    {
        return $this->hasMany(Permission::class, 'group_id');
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission_groups', 'permission_group_id', 'role_id')
                    ->withTimestamps();
    }
}