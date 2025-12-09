<?php

namespace App\Domains\HumanResources\Controllers;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Services\UserService;
use App\Domains\HumanResources\Queries\UserQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\AssignRoleRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->middleware('permission:manage-users');
        $this->userService = $userService;
    }

    /**
     * Display a listing of users with pagination and filtering
     */
    public function index(Request $request)
    {
        $query = new UserQuery();

        // Apply filters
        if ($request->has('role') && $request->role) {
            $query->hasRole($request->role);
        }

        if ($request->has('branch_id') && $request->branch_id) {
            $query->byBranch($request->branch_id);
        }

        if ($request->has('is_active')) {
            $query->active($request->boolean('is_active'));
        }

        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Include relationships
        $query->withAllRelations();

        $users = $query->paginate($request->get('per_page', 15));

        return UserResource::collection($users);
    }

    /**
     * Store a newly created user
     */
    public function store(CreateUserRequest $request)
    {
        $validated = $request->validated();

        $user = $this->userService->createUser([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'] ?? null,
            'branch_id' => $validated['branch_id'] ?? null,
            'warehouse_id' => $validated['warehouse_id'] ?? null,
            'roles' => $validated['roles'] ?? null,
            'permissions' => $validated['permissions'] ?? null,
            'profile' => $validated['profile'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return new UserResource($user);
    }

    /**
     * Display the specified user
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);

        return new UserResource($user->load(['branch', 'warehouse', 'userProfile', 'roles.permissions', 'permissions']));
    }

    /**
     * Update the specified user
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $validated = $request->validated();

        $updateData = [
            'username' => $validated['username'] ?? $user->username,
            'email' => $validated['email'] ?? $user->email,
            'full_name' => $validated['full_name'] ?? $user->full_name,
            'phone' => $validated['phone'] ?? $user->phone,
            'branch_id' => $validated['branch_id'] ?? $user->branch_id,
            'warehouse_id' => $validated['warehouse_id'] ?? $user->warehouse_id,
            'is_active' => $validated['is_active'] ?? $user->is_active,
        ];

        // Update password if provided
        if (isset($validated['password'])) {
            $updateData['password'] = $validated['password'];
        }

        $user = $this->userService->updateUser($user, $updateData);

        return new UserResource($user);
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $this->userService->deleteUser($user);

        return response()->json(['message' => 'User deleted successfully']);
    }

    /**
     * Assign roles to a user
     */
    public function assignRoles(AssignRoleRequest $request, User $user)
    {
        $this->authorize('assignRoles', $user);

        $user = $this->userService->assignRoles($user, $request->validated()['roles']);

        return new UserResource($user);
    }

    /**
     * Remove a role from a user
     */
    public function removeRole(User $user, Role $role)
    {
        $this->authorize('assignRoles', $user);

        $user = $this->userService->removeRole($user, $role);

        return new UserResource($user);
    }

    /**
     * Assign direct permissions to a user
     */
    public function assignPermissions(Request $request, User $user)
    {
        $this->authorize('assignPermissions', $user);

        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string|exists:permissions,name'
        ]);

        $user = $this->userService->assignPermissions($user, $request->permissions);

        return new UserResource($user);
    }

    /**
     * Send password reset link to user
     */
    public function sendPasswordReset(User $user)
    {
        $this->authorize('resetPassword', $user);

        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json(['message' => 'Password reset link sent successfully']);
        }

        return response()->json(['message' => 'Failed to send password reset link'], 500);
    }

    /**
     * Toggle user active status
     */
    public function toggleActive(User $user)
    {
        $this->authorize('toggleActive', $user);

        $user = $this->userService->toggleActiveStatus($user);

        return new UserResource($user);
    }

    /**
     * Get user activity log
     */
    public function activity(User $user)
    {
        $this->authorize('view', $user);

        $activities = $user->activities()->latest()->paginate(20);

        return response()->json($activities);
    }
}