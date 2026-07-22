<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Task;
use App\Models\TaskUpdate;

class TaskAnomaly extends Notification
{
    use Queueable;

    public $task;
    public $update;
    public $anomalyType;

    /**
     * Create a new notification instance.
     */
    public function __construct(Task $task, TaskUpdate $update, string $anomalyType = 'Suspicious Activity Detected')
    {
        $this->task = $task;
        $this->update = $update;
        $this->anomalyType = $anomalyType;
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
            'task_id' => $this->task->id,
            'project_id' => $this->task->project_id,
            'project_name' => $this->task->project->name,
            'description' => $this->task->description,
            'type' => 'issue',
            'message' => "{$this->anomalyType}: {$this->task->description}"
        ];
    }
}
