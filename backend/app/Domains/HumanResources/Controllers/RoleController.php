<?php

namespace App\Domains\HumanResources\Controllers;

use App\Domains\HumanResources\Models\Role;
use App\Domains\HumanResources\Services\RoleService;
use App\Http\Controllers\Controller;
use App\Http\Resources\RoleResource;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    protected $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->middleware('permission:manage-roles');
        $this->roleService = $roleService;
    }

    /**
     * Display a listing of roles
     */
    public function index(Request $request)
    {
        $query = Role::query();

        // Search by name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->paginate($request->get('per_page', 15));

        return RoleResource::collection($roles);
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string|max:500',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        $role = $this->roleService->createRole([
            'name' => $request->name,
            'description' => $request->description,
            'permissions' => $request->permissions ?? []
        ]);

        return new RoleResource($role);
    }

    /**
     * Display the specified role
     */
    public function show(Role $role)
    {
        return new RoleResource($role->load(['permissionGroups.permissions', 'permissions']));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:500',
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        $role = $this->roleService->updateRole($role, [
            'name' => $request->name,
            'description' => $request->description,
            'permissions' => $request->permissions ?? []
        ]);

        return new RoleResource($role);
    }

    /**
     * Remove the specified role
     */
    public function destroy(Role $role)
    {
        try {
            $this->roleService->deleteRole($role);
            return response()->json(['message' => 'Role deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Assign permissions to a role
     */
    public function assignPermissions(Request $request, Role $role)
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        $role = $this->roleService->assignPermissionsToRole($role, $request->permissions);

        return new RoleResource($role);
    }

    /**
     * Remove a permission from a role
     */
    public function removePermission(Role $role, Permission $permission)
    {
        $role->revokePermissionTo($permission);

        return new RoleResource($role->load('permissions'));
    }

    /**
     * Get users assigned to a role
     */
    public function users(Role $role)
    {
        $users = $this->roleService->getUsersByRole($role);

        return response()->json($users);
    }
}