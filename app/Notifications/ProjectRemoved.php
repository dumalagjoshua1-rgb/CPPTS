<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ProjectRemoved extends Notification
{
    use Queueable;

    protected $projectName;

    public function __construct($projectName)
    {
        $this->projectName = $projectName;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'removal',
            'project_name' => $this->projectName,
            'message' => "You have been removed from the project \"{$this->projectName}\""
        ];
    }
}
