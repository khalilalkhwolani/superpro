<?php

namespace App\Domains\HumanResources\Services;

use App\Domains\HumanResources\Models\Permission;
use App\Domains\HumanResources\Models\PermissionGroup;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class PermissionService
{
    /**
     * Create a new permission
     */
    public function createPermission(array $data): Permission
    {
        return Permission::create([
            'group_id' => $data['group_id'],
            'code' => $data['code'],
            'name' => $data['name'],
            'module' => $data['module'],
            'description' => $data['description'] ?? null,
        ])->load(['group']);
    }

    /**
     * Update permission information
     */
    public function updatePermission(Permission $permission, array $data): Permission
    {
        $permission->update([
            'group_id' => $data['group_id'] ?? $permission->group_id,
            'code' => $data['code'] ?? $permission->code,
            'name' => $data['name'] ?? $permission->name,
            'module' => $data['module'] ?? $permission->module,
            'description' => $data['description'] ?? $permission->description,
        ]);

        return $permission->load(['group']);
    }

    /**
     * Delete permission
     */
    public function deletePermission(Permission $permission): bool
    {
        // Check if permission is assigned to any roles or users
        if ($permission->roles()->count() > 0 || $permission->users()->count() > 0) {
            throw new \Exception('Cannot delete permission that is assigned to roles or users');
        }

        return $permission->delete();
    }

    /**
     * Create a new permission group
     */
    public function createPermissionGroup(array $data): PermissionGroup
    {
        return PermissionGroup::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'module' => $data['module'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);
    }

    /**
     * Update permission group
     */
    public function updatePermissionGroup(PermissionGroup $group, array $data): PermissionGroup
    {
        $group->update([
            'name' => $data['name'] ?? $group->name,
            'description' => $data['description'] ?? $group->description,
            'module' => $data['module'] ?? $group->module,
            'is_active' => $data['is_active'] ?? $group->is_active,
        ]);

        return $group->load(['permissions']);
    }

    /**
     * Delete permission group
     */
    public function deletePermissionGroup(PermissionGroup $group): bool
    {
        // Check if group has permissions
        if ($group->permissions()->count() > 0) {
            throw new \Exception('Cannot delete permission group that contains permissions');
        }

        return $group->delete();
    }

    /**
     * Get all permissions with groups
     */
    public function getAllPermissions(): Collection
    {
        return Permission::with(['group'])->orderBy('module')->orderBy('name')->get();
    }

    /**
     * Get permissions by module
     */
    public function getPermissionsByModule(string $module): Collection
    {
        return Permission::where('module', $module)->with(['group'])->orderBy('name')->get();
    }

    /**
     * Get permissions by group
     */
    public function getPermissionsByGroup(int $groupId): Collection
    {
        return Permission::where('group_id', $groupId)->with(['group'])->orderBy('name')->get();
    }

    /**
     * Get all permission groups
     */
    public function getAllPermissionGroups(): Collection
    {
        return PermissionGroup::with(['permissions'])->orderBy('module')->orderBy('name')->get();
    }

    /**
     * Get permission group by ID
     */
    public function getPermissionGroupById(int $groupId): PermissionGroup
    {
        return PermissionGroup::with(['permissions'])->findOrFail($groupId);
    }

    /**
     * Get permission by ID
     */
    public function getPermissionById(int $permissionId): Permission
    {
        return Permission::with(['group'])->findOrFail($permissionId);
    }

    /**
     * Get permissions grouped by module
     */
    public function getPermissionsGroupedByModule(): array
    {
        $permissions = Permission::with(['group'])->orderBy('module')->orderBy('name')->get();

        return $permissions->groupBy('module')->toArray();
    }

    /**
     * Get permissions grouped by group
     */
    public function getPermissionsGroupedByGroup(): array
    {
        $groups = PermissionGroup::with(['permissions'])->orderBy('module')->orderBy('name')->get();

        $result = [];
        foreach ($groups as $group) {
            $result[$group->name] = $group->permissions->toArray();
        }

        return $result;
    }

    /**
     * Assign permissions to group
     */
    public function assignPermissionsToGroup(PermissionGroup $group, array $permissionIds): PermissionGroup
    {
        // This is handled by the Permission model relationship
        // Permissions are assigned to groups when created/updated
        return $group->load(['permissions']);
    }

    /**
     * Move permission to different group
     */
    public function movePermissionToGroup(Permission $permission, int $newGroupId): Permission
    {
        $permission->update(['group_id' => $newGroupId]);

        return $permission->load(['group']);
    }

    /**
     * Check if permission code exists
     */
    public function permissionCodeExists(string $code, ?int $excludeId = null): bool
    {
        $query = Permission::where('code', $code);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Check if permission name exists
     */
    public function permissionNameExists(string $name, ?int $excludeId = null): bool
    {
        $query = Permission::where('name', $name);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Get permissions tree structure
     */
    public function getPermissionsTree(): array
    {
        $groups = PermissionGroup::with(['permissions' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('module')->orderBy('name')->get();

        $tree = [];
        foreach ($groups as $group) {
            $tree[] = [
                'group' => $group->toArray(),
                'permissions' => $group->permissions->toArray(),
            ];
        }

        return $tree;
    }

    /**
     * Bulk create permissions
     */
    public function bulkCreatePermissions(array $permissionsData): array
    {
        $created = [];

        DB::transaction(function () use ($permissionsData, &$created) {
            foreach ($permissionsData as $data) {
                $created[] = $this->createPermission($data);
            }
        });

        return $created;
    }

    /**
     * Get permission statistics
     */
    public function getPermissionStatistics(): array
    {
        return [
            'total_permissions' => Permission::count(),
            'total_groups' => PermissionGroup::count(),
            'permissions_by_module' => Permission::select('module', DB::raw('count(*) as count'))
                ->groupBy('module')
                ->pluck('count', 'module')
                ->toArray(),
            'groups_by_module' => PermissionGroup::select('module', DB::raw('count(*) as count'))
                ->groupBy('module')
                ->pluck('count', 'module')
                ->toArray(),
        ];
    }
}