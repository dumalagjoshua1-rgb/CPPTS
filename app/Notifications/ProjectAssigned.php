<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectAssigned extends Notification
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
            'type' => 'project_assignment',
            'project_name' => $this->projectName,
            'message' => "You have been assigned to project \"{$this->projectName}\""
        ];
    }
}
