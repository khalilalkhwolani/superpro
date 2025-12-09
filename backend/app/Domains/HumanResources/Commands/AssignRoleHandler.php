<?php

namespace App\Domains\HumanResources\Commands;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Services\UserService;

class AssignRoleHandler
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function handle(AssignRoleCommand $command): User
    {
        $user = User::findOrFail($command->userId);

        return $this->userService->assignRoles(
            $user,
            $command->roleNames,
            $command->branchId,
            $command->assignedBy
        );
    }
}