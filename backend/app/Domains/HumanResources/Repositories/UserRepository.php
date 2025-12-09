<?php

namespace App\Domains\HumanResources\Repositories;

use App\Domains\HumanResources\Models\User;
use App\Shared\Infrastructure\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findById(int $id): ?User
    {
        return $this->model->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function findByUsername(string $username): ?User
    {
        return $this->model->where('username', $username)->first();
    }

    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getActiveUsers(): Collection
    {
        return $this->model->where('is_active', true)->get();
    }

    public function getUsersByBranch(int $branchId): Collection
    {
        return $this->model->where('branch_id', $branchId)->get();
    }

    public function getUsersByRole(string $roleName): Collection
    {
        return $this->model->role($roleName)->get();
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function update(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function searchUsers(string $query, array $filters = []): Collection
    {
        $builder = $this->model->where(function ($q) use ($query) {
            $q->where('full_name', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%")
              ->orWhere('username', 'like', "%{$query}%");
        });

        // Apply additional filters
        if (isset($filters['is_active'])) {
            $builder->where('is_active', $filters['is_active']);
        }

        if (isset($filters['branch_id'])) {
            $builder->where('branch_id', $filters['branch_id']);
        }

        if (isset($filters['role'])) {
            $builder->whereHas('roles', function ($q) use ($filters) {
                $q->where('name', $filters['role']);
            });
        }

        return $builder->get();
    }

    public function getUsersWithRolesAndPermissions(): Collection
    {
        return $this->model->with(['roles.permissions', 'permissions'])->get();
    }
}