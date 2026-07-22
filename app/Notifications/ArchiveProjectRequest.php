<?php

namespace App\Notifications;

use App\Models\Project;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ArchiveProjectRequest extends Notification
{
    use Queueable;

    protected $project;
    protected $requester;

    public function __construct(Project $project, User $requester)
    {
        $this->project = $project;
        $this->requester = $requester;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'archive_request',
            'project_id' => $this->project->id,
            'project_name' => $this->project->name,
            'message' => $this->requester->name . ' has requested to archive this workspace.',
            'actions' => [
                'approve' => route('projects.archive-approve', $this->project->id),
            ]
        ];
    }
}
