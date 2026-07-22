<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JoinRequestApproved extends Notification
{
    use Queueable;

    protected $workspace;

    public function __construct($workspace)
    {
        $this->workspace = $workspace;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'info',
            'project_name' => $this->workspace->name,
            'message' => 'Your request to join the workspace "' . $this->workspace->name . '" has been approved. You can now access the workspace.',
            'url' => route('workspaces.show', $this->workspace->id),
            'workspace_id' => $this->workspace->id
        ];
    }
}
