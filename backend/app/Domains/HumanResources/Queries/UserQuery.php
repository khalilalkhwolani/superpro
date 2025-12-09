<?php

namespace App\Domains\HumanResources\Queries;

use App\Domains\HumanResources\Models\User;
use App\Shared\Infrastructure\BaseQuery;
use Illuminate\Database\Eloquent\Builder;

class UserQuery extends BaseQuery
{
    public function __construct()
    {
        parent::__construct(User::query());
    }

    /**
     * Filter by active status
     */
    public function active(bool $isActive = true): self
    {
        $this->query->where('is_active', $isActive);
        return $this;
    }

    /**
     * Filter by branch
     */
    public function byBranch(int $branchId): self
    {
        $this->query->where('branch_id', $branchId);
        return $this;
    }

    /**
     * Filter by warehouse
     */
    public function byWarehouse(int $warehouseId): self
    {
        $this->query->where('warehouse_id', $warehouseId);
        return $this;
    }

    /**
     * Filter by role
     */
    public function hasRole(string $roleName): self
    {
        $this->query->whereHas('roles', function (Builder $query) use ($roleName) {
            $query->where('name', $roleName);
        });
        return $this;
    }

    /**
     * Filter by permission
     */
    public function hasPermission(string $permissionName): self
    {
        $this->query->whereHas('roles.permissions', function (Builder $query) use ($permissionName) {
            $query->where('name', $permissionName);
        })->orWhereHas('permissions', function (Builder $query) use ($permissionName) {
            $query->where('name', $permissionName);
        });
        return $this;
    }

    /**
     * Search by name, email, or username
     */
    public function search(string $searchTerm): self
    {
        $this->query->where(function (Builder $query) use ($searchTerm) {
            $query->where('full_name', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%")
                  ->orWhere('username', 'like', "%{$searchTerm}%");
        });
        return $this;
    }

    /**
     * Filter by creation date range
     */
    public function createdBetween(\Carbon\Carbon $startDate, \Carbon\Carbon $endDate): self
    {
        $this->query->whereBetween('created_at', [$startDate, $endDate]);
        return $this;
    }

    /**
     * Filter by last login date range
     */
    public function lastLoginBetween(\Carbon\Carbon $startDate, \Carbon\Carbon $endDate): self
    {
        $this->query->whereBetween('last_login', [$startDate, $endDate]);
        return $this;
    }

    /**
     * Include relationships
     */
    public function withRoles(): self
    {
        $this->query->with('roles');
        return $this;
    }

    public function withPermissions(): self
    {
        $this->query->with('permissions');
        return $this;
    }

    public function withProfile(): self
    {
        $this->query->with('userProfile');
        return $this;
    }

    public function withBranch(): self
    {
        $this->query->with('branch');
        return $this;
    }

    public function withWarehouse(): self
    {
        $this->query->with('warehouse');
        return $this;
    }

    public function withAllRelations(): self
    {
        $this->query->with(['roles.permissions', 'permissions', 'userProfile', 'branch', 'warehouse']);
        return $this;
    }

    /**
     * Order by specific field
     */
    public function orderByField(string $field, string $direction = 'asc'): self
    {
        $this->query->orderBy($field, $direction);
        return $this;
    }

    /**
     * Order by creation date
     */
    public function latest(): self
    {
        $this->query->latest();
        return $this;
    }

    /**
     * Order by last login
     */
    public function recentlyActive(): self
    {
        $this->query->orderBy('last_login', 'desc');
        return $this;
    }

    /**
     * Get users who haven't logged in for a certain period
     */
    public function inactiveSince(\Carbon\Carbon $date): self
    {
        $this->query->where('last_login', '<', $date)
                    ->orWhereNull('last_login');
        return $this;
    }

    /**
     * Get users created in the last N days
     */
    public function createdRecently(int $days = 30): self
    {
        $this->query->where('created_at', '>=', now()->subDays($days));
        return $this;
    }

    /**
     * Get users with expired roles
     */
    public function withExpiredRoles(): self
    {
        $this->query->whereHas('userRoles', function (Builder $query) {
            $query->where('expires_at', '<', now())
                  ->where('is_active', true);
        });
        return $this;
    }

    /**
     * Get users with roles expiring soon
     */
    public function withRolesExpiringSoon(int $days = 30): self
    {
        $this->query->whereHas('userRoles', function (Builder $query) use ($days) {
            $query->where('expires_at', '<=', now()->addDays($days))
                  ->where('expires_at', '>', now())
                  ->where('is_active', true);
        });
        return $this;
    }
}