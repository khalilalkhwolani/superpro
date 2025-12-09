<?php

namespace App\Domains\HumanResources\Events;

use App\Domains\HumanResources\Models\User;
use App\Domains\HumanResources\Models\Permission;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PermissionGranted
{
    use Dispatchable, SerializesModels;

    public $user;
    public $permission;
    public $grantedBy;
    public $grantedAt;
    public $isDirect; // true if granted directly to user, false if through role

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Permission $permission, ?int $grantedBy = null, ?\Carbon\Carbon $grantedAt = null, bool $isDirect = true)
    {
        $this->user = $user;
        $this->permission = $permission;
        $this->grantedBy = $grantedBy;
        $this->grantedAt = $grantedAt ?? now();
        $this->isDirect = $isDirect;
    }
}