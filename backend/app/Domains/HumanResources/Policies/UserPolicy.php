<?php

namespace App\Domains\HumanResources\Policies;

use App\Domains\HumanResources\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-users');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        // Users can view their own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Admins can view all users
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers can view users in their branch
        if ($user->hasRole('manager') && $user->branch_id === $model->branch_id) {
            return true;
        }

        return $user->hasPermissionTo('view-users');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-users');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        // Users can update their own profile
        if ($user->id === $model->id) {
            return true;
        }

        // Admins can update all users
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers can update users in their branch
        if ($user->hasRole('manager') && $user->branch_id === $model->branch_id) {
            return true;
        }

        return $user->hasPermissionTo('update-users');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Prevent users from deleting themselves
        if ($user->id === $model->id) {
            return false;
        }

        // Only admins can delete users
        return $user->hasRole('admin') && $user->hasPermissionTo('delete-users');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('restore-users');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return $user->hasRole('admin') && $user->hasPermissionTo('force-delete-users');
    }

    /**
     * Determine whether the user can assign roles to the model.
     */
    public function assignRoles(User $user, User $model): bool
    {
        // Admins can assign roles to anyone
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers can assign roles to users in their branch (but not admin roles)
        if ($user->hasRole('manager') && $user->branch_id === $model->branch_id) {
            return true;
        }

        return $user->hasPermissionTo('assign-roles');
    }

    /**
     * Determine whether the user can assign permissions to the model.
     */
    public function assignPermissions(User $user, User $model): bool
    {
        // Only admins can assign direct permissions
        return $user->hasRole('admin') && $user->hasPermissionTo('assign-permissions');
    }

    /**
     * Determine whether the user can toggle user active status.
     */
    public function toggleActive(User $user, User $model): bool
    {
        // Prevent users from deactivating themselves
        if ($user->id === $model->id) {
            return false;
        }

        // Admins can toggle any user
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers can toggle users in their branch
        if ($user->hasRole('manager') && $user->branch_id === $model->branch_id) {
            return true;
        }

        return $user->hasPermissionTo('manage-user-status');
    }

    /**
     * Determine whether the user can reset password for the model.
     */
    public function resetPassword(User $user, User $model): bool
    {
        // Users can reset their own password
        if ($user->id === $model->id) {
            return true;
        }

        // Admins can reset any password
        if ($user->hasRole('admin')) {
            return true;
        }

        // Managers can reset passwords for users in their branch
        if ($user->hasRole('manager') && $user->branch_id === $model->branch_id) {
            return true;
        }

        return $user->hasPermissionTo('reset-user-passwords');
    }
}