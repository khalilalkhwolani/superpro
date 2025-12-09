<?php

namespace App\Domains\HumanResources\Listeners;

use App\Domains\HumanResources\Events\RoleAssigned;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogRoleAssignment implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'humanresources'; // Assign to humanresources queue

    /**
     * Handle the event.
     */
    public function handle(RoleAssigned $event): void
    {
        $user = $event->user;
        $role = $event->role;

        // Log role assignment for audit purposes
        Log::info('Role assigned to user', [
            'user_id' => $user->id,
            'user_name' => $user->full_name,
            'role_id' => $role->id,
            'role_name' => $role->name,
            'assigned_by' => $event->assignedBy,
            'assigned_at' => $event->assignedAt,
        ]);

        // TODO: Send notification to user about role assignment
        // $user->notify(new RoleAssignedNotification($role));

        // TODO: Update user permissions cache if using caching
        // Cache::forget("user_permissions_{$user->id}");

        // TODO: Log activity for compliance
        // Activity::log("Role '{$role->name}' assigned to user '{$user->full_name}'");
    }
}