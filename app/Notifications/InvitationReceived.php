<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvitationReceived extends Notification
{
    use Queueable;

    protected $project;
    protected $inviter;

    public function __construct($project, $inviter)
    {
        $this->project = $project;
        $this->inviter = $inviter;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'invitation',
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'message' => "{$this->inviter->name} invited you to join \"{$this->project->name}\"",
            'actions' => [
                'accept' => route('workspace.team.accept', $this->project->id, false),
                'deny' => route('workspace.team.deny', $this->project->id, false)
            ],
            'responded' => null // 'accepted' or 'denied'
        ];
    }
}
