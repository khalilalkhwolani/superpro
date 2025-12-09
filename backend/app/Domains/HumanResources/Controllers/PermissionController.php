<?php

namespace App\Domains\HumanResources\Controllers;

use App\Domains\HumanResources\Models\Permission;
use App\Domains\HumanResources\Services\PermissionService;
use App\Http\Controllers\Controller;
use App\Http\Resources\PermissionResource;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    protected $permissionService;

    public function __construct(PermissionService $permissionService)
    {
        $this->middleware('permission:manage-permissions');
        $this->permissionService = $permissionService;
    }

    /**
     * Display a listing of permissions
     */
    public function index(Request $request)
    {
        $query = Permission::with('group');

        // Filter by module
        if ($request->has('module') && $request->module) {
            $query->where('module', $request->module);
        }

        // Search by name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $permissions = $query->paginate($request->get('per_page', 15));

        return PermissionResource::collection($permissions);
    }

    /**
     * Store a newly created permission
     */
    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:permission_groups,id',
            'code' => 'required|string|max:255|unique:permissions,code',
            'name' => 'required|string|max:255|unique:permissions,name',
            'module' => 'required|string|max:255',
            'description' => 'nullable|string|max:500'
        ]);

        $permission = $this->permissionService->createPermission($request->all());

        return new PermissionResource($permission);
    }

    /**
     * Display the specified permission
     */
    public function show(Permission $permission)
    {
        return new PermissionResource($permission->load('group'));
    }

    /**
     * Update the specified permission
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'group_id' => 'sometimes|exists:permission_groups,id',
            'code' => 'sometimes|string|max:255|unique:permissions,code,' . $permission->id,
            'name' => 'sometimes|string|max:255|unique:permissions,name,' . $permission->id,
            'module' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500'
        ]);

        $permission = $this->permissionService->updatePermission($permission, $request->all());

        return new PermissionResource($permission);
    }

    /**
     * Remove the specified permission
     */
    public function destroy(Permission $permission)
    {
        try {
            $this->permissionService->deletePermission($permission);
            return response()->json(['message' => 'Permission deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    /**
     * Get roles that have this permission
     */
    public function roles(Permission $permission)
    {
        // Since domain Permission may not have direct roles relationship like Spatie
        // This might need adjustment based on how roles are linked
        return response()->json([]);
    }

    /**
     * Get users that have this permission directly
     */
    public function users(Permission $permission)
    {
        // Similar to roles
        return response()->json([]);
    }

    /**
     * Get all available modules
     */
    public function modules()
    {
        $modules = Permission::distinct('module')->pluck('module')->values();

        return response()->json($modules);
    }
}