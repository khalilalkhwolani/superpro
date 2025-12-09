<?php

namespace App\Domains\HumanResources\Commands;

use App\Shared\Infrastructure\BaseCommand;

class AssignRoleCommand extends BaseCommand
{
    public int $userId;
    public array $roleNames;
    public ?int $branchId;
    public ?int $assignedBy;
    public ?\Carbon\Carbon $expiresAt;

    public function __construct(
        int $userId,
        array $roleNames,
        ?int $branchId = null,
        ?int $assignedBy = null,
        ?\Carbon\Carbon $expiresAt = null
    ) {
        $this->userId = $userId;
        $this->roleNames = $roleNames;
        $this->branchId = $branchId;
        $this->assignedBy = $assignedBy;
        $this->expiresAt = $expiresAt;
    }
}