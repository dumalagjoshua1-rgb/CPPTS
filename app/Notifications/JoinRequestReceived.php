<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JoinRequestReceived extends Notification
{
    use Queueable;

    protected $workspace;
    protected $requester;

    public function __construct($workspace, $requester)
    {
        $this->workspace = $workspace;
        $this->requester = $requester;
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
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->line('The introduction to the notification.')
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'join_request',
            'message' => $this->requester->name . ' has requested to join your workspace.',
            'workspace_id' => $this->workspace->id,
            'workspace_name' => $this->workspace->name,
            'requester_id' => $this->requester->id,
            'requester_name' => $this->requester->name,
            'accepted' => false,
            'url' => route('workspaces.show', $this->workspace->id) . '?tab=team'
        ];
    }
}
