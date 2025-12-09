<?php

namespace App\Domains\HumanResources\Repositories;

use App\Domains\HumanResources\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;
    public function findByEmail(string $email): ?User;
    public function findByUsername(string $username): ?User;
    public function getAll(): Collection;
    public function getActiveUsers(): Collection;
    public function getUsersByBranch(int $branchId): Collection;
    public function getUsersByRole(string $roleName): Collection;
    public function create(array $data): User;
    public function update(User $user, array $data): User;
    public function delete(User $user): bool;
    public function searchUsers(string $query, array $filters = []): Collection;
    public function getUsersWithRolesAndPermissions(): Collection;
}