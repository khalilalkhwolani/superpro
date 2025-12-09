<?php

namespace App\Domains\HumanResources\Services;

use App\Domains\HumanResources\Models\Role;
use App\Domains\HumanResources\Models\PermissionGroup;
use App\Domains\HumanResources\Models\UserRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Permission;

class RoleService
{
    /**
     * Create a new role
     */
    public function createRole(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Assign permission groups if provided
            if (isset($data['permission_groups'])) {
                $this->assignPermissionGroupsToRole($role, $data['permission_groups']);
            }

            // Assign direct permissions if provided
            if (isset($data['permissions'])) {
                $role->syncPermissions($data['permissions']);
            }

            return $role->load(['permissionGroups.permissions', 'permissions']);
        });
    }

    /**
     * Update role information
     */
    public function updateRole(Role $role, array $data): Role
    {
        return DB::transaction(function () use ($role, $data) {
            $role->update([
                'name' => $data['name'] ?? $role->name,
                'description' => $data['description'] ?? $role->description,
                'is_active' => $data['is_active'] ?? $role->is_active,
            ]);

            // Update permission groups if provided
            if (isset($data['permission_groups'])) {
                $this->assignPermissionGroupsToRole($role, $data['permission_groups']);
            }

            // Update direct permissions if provided
            if (isset($data['permissions'])) {
                $role->syncPermissions($data['permissions']);
            }

            return $role->load(['permissionGroups.permissions', 'permissions']);
        });
    }

    /**
     * Delete role
     */
    public function deleteRole(Role $role): bool
    {
        // Check if role is assigned to any users
        if ($role->users()->count() > 0) {
            throw new \Exception('Cannot delete role that is assigned to users');
        }

        return $role->delete();
    }

    /**
     * Assign permission groups to role
     */
    public function assignPermissionGroupsToRole(Role $role, array $permissionGroupIds): Role
    {
        $role->permissionGroups()->sync($permissionGroupIds);

        return $role->load(['permissionGroups.permissions']);
    }

    /**
     * Assign permissions to role
     */
    public function assignPermissionsToRole(Role $role, array $permissions): Role
    {
        $role->syncPermissions($permissions);

        return $role->load(['permissions']);
    }

    /**
     * Get all roles with relationships
     */
    public function getAllRoles(): Collection
    {
        return Role::with(['permissionGroups.permissions', 'permissions', 'users'])->get();
    }

    /**
     * Get role by ID with relationships
     */
    public function getRoleById(int $roleId): Role
    {
        return Role::with(['permissionGroups.permissions', 'permissions', 'users'])->findOrFail($roleId);
    }

    /**
     * Get roles by permission group
     */
    public function getRolesByPermissionGroup(int $permissionGroupId): Collection
    {
        return Role::whereHas('permissionGroups', function ($query) use ($permissionGroupId) {
            $query->where('permission_group_id', $permissionGroupId);
        })->with(['permissionGroups.permissions'])->get();
    }

    /**
     * Get active roles
     */
    public function getActiveRoles(): Collection
    {
        return Role::where('is_active', true)->with(['permissionGroups.permissions'])->get();
    }

    /**
     * Toggle role active status
     */
    public function toggleActiveStatus(Role $role): Role
    {
        $role->update(['is_active' => !$role->is_active]);

        return $role;
    }

    /**
     * Get users assigned to role
     */
    public function getUsersByRole(Role $role): Collection
    {
        return $role->users()->with(['branch', 'userProfile'])->get();
    }

    /**
     * Get role permissions (from both permission groups and direct assignments)
     */
    public function getRolePermissions(Role $role): array
    {
        $permissions = collect();

        // Get permissions from permission groups
        foreach ($role->permissionGroups as $group) {
            $permissions = $permissions->merge($group->permissions);
        }

        // Get direct permissions
        $permissions = $permissions->merge($role->permissions);

        return $permissions->unique('id')->values()->toArray();
    }

    /**
     * Duplicate role with all permissions
     */
    public function duplicateRole(Role $originalRole, string $newRoleName, ?string $description = null): Role
    {
        return DB::transaction(function () use ($originalRole, $newRoleName, $description) {
            $newRole = Role::create([
                'name' => $newRoleName,
                'description' => $description ?? "Duplicate of {$originalRole->name}",
                'is_active' => true,
            ]);

            // Copy permission groups
            $permissionGroupIds = $originalRole->permissionGroups->pluck('id')->toArray();
            $newRole->permissionGroups()->sync($permissionGroupIds);

            // Copy direct permissions
            $permissionNames = $originalRole->permissions->pluck('name')->toArray();
            $newRole->syncPermissions($permissionNames);

            return $newRole->load(['permissionGroups.permissions', 'permissions']);
        });
    }

    /**
     * Check if role has specific permission
     */
    public function roleHasPermission(Role $role, string $permission): bool
    {
        return $role->hasPermissionTo($permission);
    }

    /**
     * Get roles with user count
     */
    public function getRolesWithUserCount(): Collection
    {
        return Role::withCount('users')->get();
    }

    /**
     * Assign role to user with metadata
     */
    public function assignRoleToUser(Role $role, int $userId, ?int $branchId = null, ?int $assignedBy = null, ?\Carbon\Carbon $expiresAt = null): UserRole
    {
        return UserRole::updateOrCreate(
            ['user_id' => $userId, 'role_id' => $role->id],
            [
                'branch_id' => $branchId,
                'assigned_by' => $assignedBy ?? auth()->id(),
                'assigned_at' => now(),
                'expires_at' => $expiresAt,
                'is_active' => true,
            ]
        );
    }
}