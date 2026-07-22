<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\ActivityEditRequest;

class ActivityEditNotification extends Notification
{
    use Queueable;

    protected $request;
    protected $type;
    protected $message;

    public function __construct(ActivityEditRequest $request, string $type, string $message)
    {
        $this->request = $request;
        $this->type = $type; // requested, approved, rejected
        $this->message = $message;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = $this->message;
        if ($this->type === 'approved' && $this->request->approver) {
            $message = "Your edit request for activity: {$this->request->task->title} has been approved by {$this->request->approver->name}.";
        }

        return [
            'edit_request_id' => $this->request->id,
            'task_id' => $this->request->task_id,
            'project_id' => $this->request->task->project_id,
            'project_name' => $this->request->task->project->name,
            'type' => 'activity_edit_' . $this->type,
            'message' => $message,
        ];
    }
}
