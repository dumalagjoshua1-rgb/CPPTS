<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ProjectUnassigned extends Notification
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
            'type' => 'project_unassignment',
            'project_name' => $this->projectName,
            'message' => "You have been unassigned from project \"{$this->projectName}\""
        ];
    }
}
