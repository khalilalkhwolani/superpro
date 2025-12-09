<?php

namespace App\Notifications;

use App\Models\ErrorLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalErrorAlert extends Notification implements ShouldQueue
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
        $subject = "🚨 CRITICAL ERROR: {$this->error->error_type} - " . substr($this->error->message, 0, 50);

        return (new MailMessage)
            ->subject($subject)
            ->greeting('🚨 Critical Error Alert')
            ->line("A **{$this->error->error_type}** error has occurred in your application.")
            ->line("**Error:** {$this->error->message}")
            ->when($this->error->file && $this->error->line, function ($mail) {
                return $mail->line("**Location:** {$this->error->file}:{$this->error->line}");
            })
            ->when($this->error->url, function ($mail) {
                return $mail->line("**URL:** {$this->error->url}");
            })
            ->when($this->error->http_method, function ($mail) {
                return $mail->line("**Method:** {$this->error->http_method}");
            })
            ->when($this->error->user_id, function ($mail) {
                return $mail->line("**User ID:** {$this->error->user_id}");
            })
            ->when($this->error->ip_address, function ($mail) {
                return $mail->line("**IP Address:** {$this->error->ip_address}");
            })
            ->line("**Environment:** {$this->error->environment}")
            ->line("**Time:** {$this->error->created_at->format('Y-m-d H:i:s T')}")
            ->when($this->error->stack_trace && !app()->environment('production'), function ($mail) {
                return $mail->line("**Stack Trace:**")
                    ->line("```")
                    ->line(substr($this->error->stack_trace, 0, 1000) . (strlen($this->error->stack_trace) > 1000 ? '...' : ''))
                    ->line("```");
            })
            ->action('View Error Details', url("/admin/errors/{$this->error->id}"))
            ->line('Please investigate this critical error immediately!')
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
            'file' => $this->error->file,
            'line' => $this->error->line,
            'url' => $this->error->url,
            'created_at' => $this->error->created_at,
        ];
    }
}
