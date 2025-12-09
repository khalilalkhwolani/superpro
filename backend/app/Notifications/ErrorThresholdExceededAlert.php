<?php

namespace App\Notifications;

use App\Models\ErrorLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ErrorThresholdExceededAlert extends Notification implements ShouldQueue
{
    use Queueable;

    public ErrorLog $error;

    /**
     * Create a new notification instance.
     */
    public function __construct(ErrorLog $error)
    {
        $this->error = $error;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = "⚠️ ERROR THRESHOLD EXCEEDED: {$this->error->occurrence_count} occurrences";

        return (new MailMessage)
            ->subject($subject)
            ->greeting('⚠️ Error Threshold Alert')
            ->line("An error has exceeded the threshold with **{$this->error->occurrence_count}** occurrences in the last hour.")
            ->line("**Error Type:** {$this->error->error_type}")
            ->line("**Error:** {$this->error->message}")
            ->when($this->error->file && $this->error->line, function ($mail) {
                return $mail->line("**Location:** {$this->error->file}:{$this->error->line}");
            })
            ->line("**First Occurred:** {$this->error->first_occurred_at?->format('Y-m-d H:i:s T')}")
            ->line("**Last Occurred:** {$this->error->last_occurred_at?->format('Y-m-d H:i:s T')}")
            ->when($this->error->url, function ($mail) {
                return $mail->line("**URL:** {$this->error->url}");
            })
            ->line("**Environment:** {$this->error->environment}")
            ->action('View Error Details', url("/admin/errors/{$this->error->id}"))
            ->action('View All Errors', url('/admin/errors'))
            ->line('Please review this recurring error pattern and take appropriate action.')
            ->salutation('ERP System Monitoring');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'error_id' => $this->error->id,
            'error_type' => $this->error->error_type,
            'message' => $this->error->message,
            'occurrence_count' => $this->error->occurrence_count,
            'first_occurred_at' => $this->error->first_occurred_at,
            'last_occurred_at' => $this->error->last_occurred_at,
        ];
    }
}
