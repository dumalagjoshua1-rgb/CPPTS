<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Phase;
use App\Models\User;
use App\Models\TimelineExtension;
use App\Notifications\TimelineExtensionNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class TimelineExtensionController extends Controller
{
    /**
     * Submit a request for timeline extension.
     */
    public function store(Request $request, Project $project, Phase $phase)
    {
        $validated = $request->validate([
            'reasons' => 'required|array|min:1',
            'suspension_date' => 'required|date',
            'resumption_date' => 'required|date|after:suspension_date',
            'remarks' => 'nullable|string'
        ]);

        $extension = $phase->timelineExtensions()->create([
            'user_id' => auth()->id(),
            'reasons' => $validated['reasons'],
            'suspension_date' => $validated['suspension_date'],
            'resumption_date' => $validated['resumption_date'],
            'remarks' => $validated['remarks'],
            'status' => 'pending'
        ]);

        // Notify project owner and admins
        $notifiables = collect([$project->owner]); // Project owner
        $teamAdmins = $project->teamMembers()
            ->whereJsonContains('permissions', 'approve_activity')
            ->get()
            ->pluck('user');
        
        $notifiables = $notifiables->concat($teamAdmins)->filter()->unique('id')->filter(fn($u) => $u->id !== auth()->id());

        if ($notifiables->isNotEmpty()) {
            Notification::send($notifiables, new TimelineExtensionNotification(
                $extension, 
                'requested', 
                "New timeline extension request for phase: {$phase->name}"
            ));
        }

        return response()->json([
            'message' => 'Timeline extension request submitted successfully.',
            'extension' => $extension
        ], 201);
    }

    /**
     * Approve a timeline extension request and adjust task dates.
     */
    public function approve(Request $request, TimelineExtension $extension)
    {
        $this->authorize('update', $extension->phase); // Basic check, assuming Admin/Owner can update phase

        if ($extension->status !== 'pending') {
            return response()->json(['message' => 'This request has already been processed.'], 422);
        }

        $suspension = Carbon::parse($extension->suspension_date);
        $resumption = Carbon::parse($extension->resumption_date);
        $durationInDays = $suspension->diffInDays($resumption);

        $phase = $extension->phase;
        $tasks = $phase->tasks;

        foreach ($tasks as $task) {
            $assignedDate = $task->assigned_date ? Carbon::parse($task->assigned_date) : null;
            $dueDate = $task->due_date ? Carbon::parse($task->due_date) : null;
            $updated = false;

            // Push start date if it falls within the suspension period
            if ($assignedDate && $assignedDate >= $suspension && $assignedDate < $resumption) {
                $task->assigned_date = $resumption->toDateString();
                $updated = true;
            }

            // Always push the due date if it's on or after the suspension date
            if ($dueDate && $dueDate >= $suspension) {
                $task->due_date = $dueDate->addDays($durationInDays)->toDateString();
                $updated = true;
            }

            if ($updated) {
                $task->save();
                
                // Add a record in the task remarks for history
                $task->remarks()->create([
                    'user_id' => auth()->id(),
                    'remark' => "Timeline Extension Approved: Adjusted dates based on suspension from {$suspension->format('M d, Y')} to {$resumption->format('M d, Y')}."
                ]);
            }
        }

        // Push Phase end date
        if($phase->end_date) {
            $phase->end_date = Carbon::parse($phase->end_date)->addDays($durationInDays)->toDateString();
            $phase->save();
        }

        // Push Project end date
        $project = $phase->project;
        if ($project && $project->end_date) {
            $project->end_date = Carbon::parse($project->end_date)->addDays($durationInDays)->toDateString();
            $project->save();
        }

        $extension->update([
            'status' => 'approved',
            'approved_by' => auth()->id()
        ]);

        // Notify the requester
        $extension->user->notify(new TimelineExtensionNotification(
            $extension,
            'approved',
            "Your timeline extension request for phase: {$phase->name} has been approved."
        ));

        return response()->json([
            'message' => 'Timeline extension approved and task dates adjusted.',
            'extension' => $extension
        ]);
    }

    /**
     * Reject a timeline extension request.
     */
    public function reject(Request $request, TimelineExtension $extension)
    {
        $this->authorize('update', $extension->phase);

        if ($extension->status !== 'pending') {
            return response()->json(['message' => 'This request has already been processed.'], 422);
        }

        $extension->update([
            'status' => 'rejected'
        ]);

        // Notify the requester
        $extension->user->notify(new TimelineExtensionNotification(
            $extension,
            'rejected',
            "Your timeline extension request for phase: {$extension->phase->name} has been rejected."
        ));

        return response()->json(['message' => 'Timeline extension request rejected.']);
    }

    /**
     * Get pending extensions for a phase.
     */
    public function index(Project $project, Phase $phase)
    {
        return response()->json($phase->timelineExtensions()->with('user', 'approver')->get());
    }
}
