<?php

namespace App\Domains\HumanResources\Events;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Models\Role;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RoleAssigned
{
    use Dispatchable, SerializesModels;

    public $user;
    public $role;
    public $assignedBy;
    public $assignedAt;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Role $role, ?int $assignedBy = null, ?\Carbon\Carbon $assignedAt = null)
    {
        $this->user = $user;
        $this->role = $role;
        $this->assignedBy = $assignedBy;
        $this->assignedAt = $assignedAt ?? now();
    }
}