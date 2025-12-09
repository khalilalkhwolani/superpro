<?php

namespace App\Domains\HumanResources\Commands;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Services\UserService;

class CreateUserHandler
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function handle(CreateUserCommand $command): User
    {
        return $this->userService->createUser([
            'username' => $command->username,
            'email' => $command->email,
            'password' => $command->password,
            'full_name' => $command->fullName,
            'phone' => $command->phone,
            'branch_id' => $command->branchId,
            'warehouse_id' => $command->warehouseId,
            'roles' => $command->roles,
            'permissions' => $command->permissions,
            'profile' => $command->profileData,
            'is_active' => $command->isActive,
        ]);
    }
}