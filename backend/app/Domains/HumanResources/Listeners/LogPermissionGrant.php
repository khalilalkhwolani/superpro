<?php

namespace App\Domains\HumanResources\Listeners;

use App\Domains\HumanResources\Events\PermissionGranted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogPermissionGrant implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'humanresources'; // Assign to humanresources queue

    /**
     * Handle the event.
     */
    public function handle(PermissionGranted $event): void
    {
        $user = $event->user;
        $permission = $event->permission;

        // Log permission grant for audit purposes
        Log::info('Permission granted to user', [
            'user_id' => $user->id,
            'user_name' => $user->full_name,
            'permission_id' => $permission->id,
            'permission_name' => $permission->name,
            'permission_code' => $permission->code,
            'granted_by' => $event->grantedBy,
            'granted_at' => $event->grantedAt,
            'is_direct' => $event->isDirect,
        ]);

        // TODO: Clear user permission cache
        // Cache::forget("user_permissions_{$user->id}");

        // TODO: Send notification if it's a sensitive permission
        // if (in_array($permission->code, ['delete-users', 'manage-system-settings'])) {
        //     Notification::send(User::role('admin')->get(), new SensitivePermissionGrantedNotification($user, $permission));
        // }

        // TODO: Log security event for compliance
        // SecurityLog::create([
        //     'event_type' => 'permission_granted',
        //     'user_id' => $user->id,
        //     'permission_id' => $permission->id,
        //     'granted_by' => $event->grantedBy,
        //     'ip_address' => request()->ip(),
        // ]);
    }
}