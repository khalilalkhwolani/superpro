<?php

namespace App\Domains\HumanResources\Commands;

use App\Shared\Infrastructure\BaseCommand;

class CreateUserCommand extends BaseCommand
{
    public string $username;
    public string $email;
    public string $password;
    public string $fullName;
    public ?string $phone;
    public ?int $branchId;
    public ?int $warehouseId;
    public ?array $roles;
    public ?array $permissions;
    public ?array $profileData;
    public bool $isActive;

    public function __construct(
        string $username,
        string $email,
        string $password,
        string $fullName,
        ?string $phone = null,
        ?int $branchId = null,
        ?int $warehouseId = null,
        ?array $roles = null,
        ?array $permissions = null,
        ?array $profileData = null,
        bool $isActive = true
    ) {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->fullName = $fullName;
        $this->phone = $phone;
        $this->branchId = $branchId;
        $this->warehouseId = $warehouseId;
        $this->roles = $roles;
        $this->permissions = $permissions;
        $this->profileData = $profileData;
        $this->isActive = $isActive;
    }
}