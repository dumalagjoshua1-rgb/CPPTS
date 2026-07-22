<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // This is now handled by WorkspaceController@index
        return redirect()->route('dashboard');
    }

    public function store(Request $request, \App\Models\Workspace $workspace)
    {
        // Check permissions (Admin/Owner or user with create_project permission)
        $isOwner = $workspace->user_id === Auth::id();
        $teamMember = $workspace->teamMembers()->where('user_id', Auth::id())->where('status', 'accepted')->first();
        $hasPermission = $teamMember && in_array('create_project', $teamMember->permissions ?? []);

        if (!$isOwner && !$hasPermission) {
            abort(403, 'Unauthorized to create projects in this workspace.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                \Illuminate\Validation\Rule::unique('projects')->where(function ($query) use ($workspace, $request) {
                    return $query->where('workspace_id', $workspace->id)
                                 ->where('fiscal_year', $request->fiscal_year);
                })
            ],
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'update_frequency' => 'required|string|in:daily,weekly,biweekly,monthly',
            'number_of_phases' => 'required|integer|min:1|max:10',
            'is_historical' => 'boolean',
            'coordinates' => 'nullable|string|max:255',
            'fiscal_year' => 'required|integer',
            'contract_id' => 'nullable|string|max:255'
        ]);

        if (!$request->boolean('force_create')) {
            $conflicts = [];

            // Check for active projects with the exact same name
            $activeMatch = $workspace->projects()
                ->where('name', $request->name)
                ->where('status', 'active')
                ->first();

            if ($activeMatch) {
                $conflicts[] = [
                    'type' => 'active_match',
                    'message' => 'An active project exists for this name. Would you like to create a new phase/variation or close the current project first?',
                    'project' => $activeMatch
                ];
            }

            // Fuzzy match for similar names
            $fuzzyMatches = $workspace->projects()
                ->where('name', 'like', '%' . trim($request->name) . '%')
                ->where('id', '!=', $activeMatch ? $activeMatch->id : 0) // Avoid duplicate conflict reports
                ->limit(5)
                ->get();

            if ($fuzzyMatches->isNotEmpty()) {
                foreach ($fuzzyMatches as $match) {
                    // Only flag if it's not the exact same project we already caught
                    $conflicts[] = [
                        'type' => 'fuzzy_match',
                        'message' => 'A project with similar details already exists: ' . $match->name . ' (' . $match->fiscal_year . ')',
                        'project' => $match
                    ];
                }
            }

            if (!empty($conflicts)) {
                return response()->json([
                    'message' => 'Potential duplicates or active projects found.',
                    'conflicts' => $conflicts,
                    'requires_confirmation' => true
                ], 409);
            }
        }

        $project = $workspace->projects()->create(array_merge($validated, [
            'user_id' => Auth::id(),
            'status' => 'active',
            'progress' => 0
        ]));

        // Handle initial phase creation
        if (!empty($validated['number_of_phases'])) {
            $numPhases = (int) $validated['number_of_phases'];
            for ($i = 1; $i <= $numPhases; $i++) {
                $project->phases()->create([
                    'name' => 'Phase ' . $i,
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                    'status' => 'active',
                    'progress' => 0,
                ]);
            }
        }

        $project->syncProgress();

        return response()->json($project, 201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->syncProgress();

        // Redirect to the first workspace view (phases)
        return redirect()->route('workspace.phases', $project);
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'budget' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'coordinates' => 'nullable|string|max:255',
            'update_frequency' => 'required|string|in:daily,weekly,biweekly,monthly',
            'is_historical' => 'boolean'
        ]);

        $project->update($validated);

        return response()->json($project, 200);
    }

    public function archiveRequest(Project $project)
    {
        $this->authorize('delete', $project); // delete policy logic acts as archive permission

        $project->update(['status' => 'archived']);
        
        return response()->json(['message' => 'Project successfully archived.']);
    }

    public function approveArchive(Project $project)
    {
        $isOwner = Auth::id() === $project->user_id;
        $workspace = $project->workspace;
        $isWorkspaceOwner = $workspace && $workspace->user_id === Auth::id();
        
        $isAdminOrEngineer = $workspace ? $workspace->teamMembers()
            ->where('user_id', Auth::id())
            ->whereIn('role', ['Admin', 'Engineer'])
            ->exists() : false;

        if (!$isOwner && !$isWorkspaceOwner && !$isAdminOrEngineer && Auth::id() !== 1) {
            abort(403, 'Unauthorized to approve archive request.');
        }

        $project->update(['status' => 'archived']);

        $notification = Auth::user()->notifications()
            ->where('type', 'App\Notifications\ArchiveProjectRequest')
            ->get()
            ->first(function($notif) use ($project) {
                return isset($notif->data['project_id']) && $notif->data['project_id'] == $project->id;
            });
            
        if ($notification) {
            $notification->delete();
        }

        return response()->json(['message' => 'Workspace successfully archived.']);
    }

    public function unarchive(Project $project)
    {
        $this->authorize('restore', $project);

        $project->update(['status' => 'active']);

        return response()->json(['message' => 'Project successfully unarchived.']);
    }
}
