<?php

namespace App\Http\Controllers;

use App\Models\ActivityEditRequest;
use App\Models\Task;
use App\Models\Project;
use App\Notifications\ActivityEditNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ActivityEditRequestController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'new_data' => 'required|array',
            'reason' => 'nullable|string|max:1000'
        ]);

        $project = $task->project;
        
        // Prepare old data for comparison/rollback
        $oldData = [];
        foreach ($validated['new_data'] as $key => $value) {
            $oldData[$key] = $task->{$key};
        }

        $editRequest = ActivityEditRequest::create([
            'task_id' => $task->id,
            'user_id' => auth()->id(),
            'old_data' => $oldData,
            'new_data' => $validated['new_data'],
            'reason' => $validated['reason'],
            'status' => 'pending'
        ]);

        // Notify admins
        $notifiables = collect([$project->owner]);
        $teamAdmins = $project->workspace ? $project->workspace->teamMembers()
            ->whereJsonContains('permissions', 'approve_activity')
            ->get()
            ->pluck('user') : collect([]);
        
        $notifiables = $notifiables->concat($teamAdmins)->filter()->unique('id')->filter(fn($u) => $u->id !== auth()->id());

        if ($notifiables->isNotEmpty()) {
            Notification::send($notifiables, new ActivityEditNotification(
                $editRequest,
                'requested',
                "New edit request for activity: {$task->title}"
            ));
        }

        return response()->json([
            'message' => 'Edit request submitted for approval.',
            'request' => $editRequest
        ]);
    }

    public function approve(ActivityEditRequest $editRequest)
    {
        $task = $editRequest->task;
        $project = $task->project;

        // Authorization: Only project owner or admins
        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
        if ($project->workspace && $project->workspace->user_id !== auth()->id() && (!$membership || $membership->role !== 'Admin')) {
            abort(403, 'Unauthorized.');
        }

        if ($editRequest->status !== 'pending') {
            return response()->json(['message' => 'Request already processed.'], 422);
        }

        // Apply changes
        $task->update($editRequest->new_data);
        if (isset($editRequest->new_data['dependencies'])) {
            $task->predecessors()->sync($editRequest->new_data['dependencies']);
        }

        // Record a remark for history
        $details = [];
        foreach ($editRequest->new_data as $key => $value) {
            $old = $editRequest->old_data[$key] ?? 'N/A';
            $oldStr = is_array($old) ? json_encode($old) : $old;
            $valueStr = is_array($value) ? json_encode($value) : $value;
            $details[] = "{$key}: {$oldStr} -> {$valueStr}";
        }
        $changeLog = implode(", ", $details);

        $task->remarks()->create([
            'user_id' => auth()->id(),
            'remark' => "Activity Edit Approved: " . $changeLog . ($editRequest->reason ? " | Reason: {$editRequest->reason}" : "")
        ]);

        $editRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id()
        ]);

        // Refresh task progress and status based on potential manual changes
        $qty = ($task->qty ?: 1);
        $progressPercent = ($task->cumulative_accomplished_qty / $qty) * 100;
        $task->progress = (int) min(100, max(0, $progressPercent));
        $task->cumulative_actual_amount = ($task->progress / 100) * $task->amount;

        if ($task->progress >= 100) {
            $task->status = 'complete';
        } elseif ($task->progress > 0 && ($task->status === 'todo' || !$task->status)) {
            $task->status = 'in_progress';
        }
        $task->save();

        if ($task->phase) {
            $task->phase->syncProgress();
        }
        $project->syncProgress();

        // Notify requester
        $editRequest->user->notify(new ActivityEditNotification(
            $editRequest,
            'approved',
            "Your edit request for activity: {$task->title} has been approved."
        ));

        return response()->json([
            'message' => 'Edit request approved and changes applied.',
            'task' => $task->load('updates')
        ]);
    }

    public function reject(Request $request, ActivityEditRequest $editRequest)
    {
        $task = $editRequest->task;
        $project = $task->project;

        // Authorization
        $membership = $project->workspace ? $project->workspace->teamMembers()->where('user_id', auth()->id())->first() : null;
        if ($project->workspace && $project->workspace->user_id !== auth()->id() && (!$membership || $membership->role !== 'Admin')) {
            abort(403, 'Unauthorized.');
        }

        if ($editRequest->status !== 'pending') {
            return response()->json(['message' => 'Request already processed.'], 422);
        }

        $editRequest->update(['status' => 'rejected']);

        // Notify requester
        $editRequest->user->notify(new ActivityEditNotification(
            $editRequest,
            'rejected',
            "Your edit request for activity: {$task->title} has been rejected."
        ));

        return response()->json(['message' => 'Edit request rejected.']);
    }

    public function index(Task $task)
    {
        $requests = ActivityEditRequest::where('task_id', $task->id)
            ->with(['user', 'approver'])
            ->latest()
            ->get();

        return response()->json($requests);
    }
}
