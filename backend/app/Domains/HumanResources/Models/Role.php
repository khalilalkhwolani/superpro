<?php

namespace App\Domains\HumanResources\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles', 'role_id', 'user_id')
                    ->withPivot('branch_id')
                    ->withTimestamps();
    }

    public function permissionGroups()
    {
        return $this->belongsToMany(PermissionGroup::class, 'role_permission_groups', 'role_id', 'permission_group_id')
                    ->withTimestamps();
    }
}