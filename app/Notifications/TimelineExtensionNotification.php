<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\TimelineExtension;

class TimelineExtensionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public TimelineExtension $extension,
        public string $type, // 'requested', 'approved', 'rejected'
        public string $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = $this->message;
        if ($this->type === 'approved' && $this->extension->approver) {
            $message = "Your timeline extension request for phase: {$this->extension->phase->name} has been approved by {$this->extension->approver->name}.";
        }

        return [
            'extension_id' => $this->extension->id,
            'phase_id' => $this->extension->phase_id,
            'project_id' => $this->extension->phase->project_id,
            'project_name' => $this->extension->phase->project->name,
            'type' => 'extension_' . $this->type,
            'message' => $message,
        ];
    }
}
