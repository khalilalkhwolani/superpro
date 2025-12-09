<?php

namespace App\Domains\HumanResources\Services;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Models\UserProfile;
use App\Domains\HumanResources\Models\UserRole;
use App\Domains\HumanResources\Events\UserCreated;
use App\Domains\HumanResources\Events\RoleAssigned;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

class UserService
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Create a new user
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'username' => $data['username'],
                'email' => $data['email'],
                'password_hash' => Hash::make($data['password']),
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'branch_id' => $data['branch_id'] ?? null,
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Create user profile if profile data is provided
            if (isset($data['profile'])) {
                $this->createOrUpdateUserProfile($user, $data['profile']);
            }

            // Assign roles if provided
            if (isset($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            // Assign direct permissions if provided
            if (isset($data['permissions'])) {
                $user->syncPermissions($data['permissions']);
            }

            // Fire user created event
            event(new UserCreated($user));

            return $user->load(['branch', 'warehouse', 'userProfile', 'roles.permissions', 'permissions']);
        });
    }

    /**
     * Update user information
     */
    public function updateUser(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $updateData = [
                'username' => $data['username'] ?? $user->username,
                'email' => $data['email'] ?? $user->email,
                'full_name' => $data['full_name'] ?? $user->full_name,
                'phone' => $data['phone'] ?? $user->phone,
                'branch_id' => $data['branch_id'] ?? $user->branch_id,
                'warehouse_id' => $data['warehouse_id'] ?? $user->warehouse_id,
                'is_active' => $data['is_active'] ?? $user->is_active,
            ];

            // Update password if provided
            if (isset($data['password'])) {
                $updateData['password_hash'] = Hash::make($data['password']);
            }

            $user->update($updateData);

            // Update profile if provided
            if (isset($data['profile'])) {
                $this->createOrUpdateUserProfile($user, $data['profile']);
            }

            // Update roles if provided
            if (isset($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            // Update direct permissions if provided
            if (isset($data['permissions'])) {
                $user->syncPermissions($data['permissions']);
            }

            return $user->load(['branch', 'warehouse', 'userProfile', 'roles.permissions', 'permissions']);
        });
    }

    /**
     * Delete user
     */
    public function deleteUser(User $user): bool
    {
        // Prevent deleting current authenticated user
        if ($user->id === auth()->id()) {
            throw new \Exception('Cannot delete your own account');
        }

        return $user->delete();
    }

    /**
     * Assign roles to user
     */
    public function assignRoles(User $user, array $roles, ?int $branchId = null, ?int $assignedBy = null): User
    {
        DB::transaction(function () use ($user, $roles, $branchId, $assignedBy) {
            $user->syncRoles($roles);

            // Create user role records with additional metadata
            foreach ($roles as $roleName) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    UserRole::updateOrCreate(
                        ['user_id' => $user->id, 'role_id' => $role->id],
                        [
                            'branch_id' => $branchId,
                            'assigned_by' => $assignedBy ?? auth()->id(),
                            'assigned_at' => now(),
                            'is_active' => true,
                        ]
                    );

                    // Fire role assigned event
                    event(new RoleAssigned($user, $role));
                }
            }
        });

        return $user->load(['roles.permissions']);
    }

    /**
     * Remove role from user
     */
    public function removeRole(User $user, Role $role): User
    {
        $user->removeRole($role);

        // Update user role record
        UserRole::where('user_id', $user->id)
                ->where('role_id', $role->id)
                ->update(['is_active' => false]);

        return $user->load(['roles.permissions']);
    }

    /**
     * Assign direct permissions to user
     */
    public function assignPermissions(User $user, array $permissions): User
    {
        $user->syncPermissions($permissions);

        return $user->load(['permissions']);
    }

    /**
     * Toggle user active status
     */
    public function toggleActiveStatus(User $user): User
    {
        // Prevent deactivating current authenticated user
        if ($user->id === auth()->id()) {
            throw new \Exception('Cannot deactivate your own account');
        }

        $user->update(['is_active' => !$user->is_active]);

        return $user;
    }

    /**
     * Get users with filtering and pagination
     */
    public function getUsers(array $filters = [], int $perPage = 15): Collection
    {
        $query = User::with(['branch', 'warehouse', 'userProfile', 'roles.permissions', 'permissions']);

        // Apply filters
        if (isset($filters['role']) && $filters['role']) {
            $query->whereHas('roles', function ($q) use ($filters) {
                $q->where('name', $filters['role']);
            });
        }

        if (isset($filters['branch_id']) && $filters['branch_id']) {
            $query->where('branch_id', $filters['branch_id']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Create or update user profile
     */
    private function createOrUpdateUserProfile(User $user, array $profileData): UserProfile
    {
        return UserProfile::updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );
    }

    /**
     * Get user by ID with relationships
     */
    public function getUserById(int $userId): User
    {
        return User::with(['branch', 'warehouse', 'userProfile', 'roles.permissions', 'permissions'])
                  ->findOrFail($userId);
    }

    /**
     * Get users by role
     */
    public function getUsersByRole(string $roleName): Collection
    {
        return User::role($roleName)->with(['branch', 'userProfile'])->get();
    }

    /**
     * Get users by branch
     */
    public function getUsersByBranch(int $branchId): Collection
    {
        return User::where('branch_id', $branchId)
                  ->with(['userProfile', 'roles'])
                  ->get();
    }
}