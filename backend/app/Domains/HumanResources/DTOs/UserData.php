<?php

namespace App\Domains\HumanResources\DTOs;

class UserData
{
    public int $id;
    public string $username;
    public string $email;
    public string $fullName;
    public ?string $phone;
    public ?int $branchId;
    public ?int $warehouseId;
    public bool $isActive;
    public ?\Carbon\Carbon $lastLogin;
    public ?\Carbon\Carbon $createdAt;
    public ?\Carbon\Carbon $updatedAt;
    public array $roles = [];
    public array $permissions = [];
    public ?array $profile = null;

    public function __construct(array $data = [])
    {
        $this->id = $data['id'] ?? 0;
        $this->username = $data['username'] ?? '';
        $this->email = $data['email'] ?? '';
        $this->fullName = $data['full_name'] ?? '';
        $this->phone = $data['phone'] ?? null;
        $this->branchId = $data['branch_id'] ?? null;
        $this->warehouseId = $data['warehouse_id'] ?? null;
        $this->isActive = $data['is_active'] ?? true;
        $this->lastLogin = isset($data['last_login']) ? \Carbon\Carbon::parse($data['last_login']) : null;
        $this->createdAt = isset($data['created_at']) ? \Carbon\Carbon::parse($data['created_at']) : null;
        $this->updatedAt = isset($data['updated_at']) ? \Carbon\Carbon::parse($data['updated_at']) : null;
        $this->roles = $data['roles'] ?? [];
        $this->permissions = $data['permissions'] ?? [];
        $this->profile = $data['profile'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'full_name' => $this->fullName,
            'phone' => $this->phone,
            'branch_id' => $this->branchId,
            'warehouse_id' => $this->warehouseId,
            'is_active' => $this->isActive,
            'last_login' => $this->lastLogin?->toISOString(),
            'created_at' => $this->createdAt?->toISOString(),
            'updated_at' => $this->updatedAt?->toISOString(),
            'roles' => $this->roles,
            'permissions' => $this->permissions,
            'profile' => $this->profile,
        ];
    }
}