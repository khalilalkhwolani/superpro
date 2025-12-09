<?php

namespace App\Domains\HumanResources\Listeners;

use App\Domains\HumanResources\Events\UserCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendWelcomeEmail implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'humanresources'; // Assign to humanresources queue

    /**
     * Handle the event.
     */
    public function handle(UserCreated $event): void
    {
        $user = $event->user;

        // Log user creation for audit purposes
        Log::info('New user created', [
            'user_id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'full_name' => $user->full_name,
            'created_at' => $user->created_at,
        ]);

        // TODO: Send welcome email
        // Mail::to($user->email)->send(new WelcomeEmail($user));

        // TODO: Create default user profile if not exists
        // if (!$user->userProfile) {
        //     $user->userProfile()->create([
        //         'bio' => 'Welcome to our system!',
        //     ]);
        // }

        // TODO: Send notification to admins about new user
        // Notification::send(User::role('admin')->get(), new NewUserNotification($user));
    }
}