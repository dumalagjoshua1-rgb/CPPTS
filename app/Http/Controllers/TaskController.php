<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Project;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Support\Facades\Auth;

use App\Notifications\TaskAssigned;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('view', $project); // Project view access is enough to see tasks
        return response()->json($project->tasks()->with('assignedUser')->orderBy('order')->get());
    }

    public function store(StoreTaskRequest $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);
        
        $data = $request->validated();
        // Use description as title for display purposes if title isn't provided
        if (!isset($data['title']) && isset($data['description'])) {
            $data['title'] = $data['description'];
        }
        
        $task = $project->tasks()->create($data);

        if ($task->assigned_to) {
            $user = \App\Models\User::find($task->assigned_to);
            if ($user && (int)$user->id !== (int)auth()->id()) {
                $user->notify(new TaskAssigned($task));
            }
        }

        return response()->json($task, 201);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);
        
        $data = $request->validated();
        $oldAssignedTo = $task->assigned_to;
        
        // Keep title in sync with description for display if needed
        if (isset($data['description']) && !isset($data['title'])) {
            $data['title'] = $data['description'];
        }

        $task->update($data);

        if ($task->assigned_to && (int)$task->assigned_to !== (int)$oldAssignedTo) {
            $user = \App\Models\User::find($task->assigned_to);
            if ($user && (int)$user->id !== (int)auth()->id()) {
                $user->notify(new TaskAssigned($task));
            }
        }

        return response()->json($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $task->delete();
        return response()->json(['message' => 'Task deleted']);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'tasks' => 'required|array',
            'tasks.*.id' => 'required|exists:tasks,id',
            'tasks.*.order' => 'required|integer',
            'tasks.*.status' => 'sometimes|in:todo,in_progress,review,complete'
        ]);

        foreach ($request->tasks as $taskData) {
            $task = Task::find($taskData['id']);
            $task->update([
                'order' => $taskData['order'],
                'status' => $taskData['status'] ?? $task->status
            ]);
        }

        return response()->json(['message' => 'Tasks reordered']);
    }
}
