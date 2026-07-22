<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Notifications\JoinRequestReceived;

class WorkspaceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get workspaces the user owns OR is a team member of
        $ownedWorkspaces = $user->workspaces()->with('projects')->get();
        $memberWorkspaces = $user->memberWorkspaces()->with('projects')->get();
        
        // Merge and remove duplicates
        $workspaces = $ownedWorkspaces->merge($memberWorkspaces)->unique('id');

        $ownsWorkspace = $ownedWorkspaces->isNotEmpty();

        return view('dashboard', compact('workspaces', 'ownsWorkspace'));
    }

    public function show(Workspace $workspace)
    {
        // Check if user is owner or member
        $isOwner = $workspace->user_id === Auth::id();
        $isMember = $workspace->teamMembers()->where('user_id', Auth::id())->where('status', 'accepted')->exists();
        
        if (!$isOwner && !$isMember) {
            abort(403, 'Unauthorized access to this workspace.');
        }

        // Self-healing: If owner is somehow not in the team_members table, add them.
        if ($isOwner) {
            $workspace->teamMembers()->firstOrCreate(
                ['user_id' => Auth::id()],
                [
                    'role' => 'Admin',
                    'status' => 'accepted',
                    'permissions' => ['create_project', 'archive_project'],
                    'joined_at' => now(),
                ]
            );
        }

        $projectsQuery = $workspace->projects();
        
        $membership = $workspace->teamMembers()->where('user_id', Auth::id())->where('status', 'accepted')->first();
        
        if (!$isOwner && $membership && $membership->role !== 'Admin') {
            // Strict filtering for non-admin roles: only show the assigned project
            $projectsQuery->whereIn('id', $membership->project_ids ?? []);
        }
        
        $projects = $projectsQuery->orderBy('created_at', 'desc')->get();
        
        // Get team members for the directory view
        $teamMembers = $workspace->teamMembers()->with(['user'])->get();

        $stats = [
            'total_projects' => $projects->count(),
            'active_projects' => $projects->where('status', '!=', 'archived')->count(),
            'total_members' => $teamMembers->count(),
            'total_activities' => \App\Models\Task::whereIn('project_id', $projects->pluck('id'))->count(),
        ];

        return view('workspace_dashboard', compact('workspace', 'projects', 'teamMembers', 'isOwner', 'stats'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->workspaces()->exists()) {
            return redirect()->back()->with('error', 'You can only create one workspace per account.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'location' => 'nullable|string|max:255',
        ]);

        $userEmail = strtolower(Auth::user()->email);
        
        // Verification Logic
        $isVerified = false;
        if (Str::endsWith($userEmail, '.gov.ph') || 
            Str::endsWith($userEmail, '.net') || 
            Str::endsWith($userEmail, '.org') || 
            str_contains($userEmail, 'construction')) {
            $isVerified = true;
        }

        $workspace = Workspace::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'location' => $validated['location'],
            'is_verified' => $isVerified,
        ]);

        // Automatically add the creator as an Admin in the team directory
        $workspace->teamMembers()->create([
            'user_id' => Auth::id(),
            'role' => 'Admin',
            'status' => 'accepted',
            'permissions' => ['create_project', 'archive_project'],
            'joined_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Workspace created successfully.');
    }

    public function update(Request $request, Workspace $workspace)
    {
        // Only allow owner to update
        if ($workspace->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized access'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'location' => 'nullable|string|max:255',
        ]);

        $workspace->update($validated);

        return response()->json($workspace, 200);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        if (!$query) {
            return response()->json([]);
        }

        $workspaces = Workspace::where('name', 'like', "%{$query}%")
            ->with('user')
            ->limit(10)
            ->get()
            ->map(function ($workspace) {
                $status = null;
                // Check if user is owner
                if ($workspace->user_id === Auth::id()) {
                    $status = 'owner';
                } else {
                    // Check team membership
                    $member = $workspace->teamMembers()->where('user_id', Auth::id())->first();
                    if ($member) {
                        $status = $member->status; // 'accepted' or 'requested'
                    }
                }

                return [
                    'id' => $workspace->id,
                    'name' => $workspace->name,
                    'type' => $workspace->type,
                    'owner' => $workspace->user->name,
                    'is_verified' => $workspace->is_verified,
                    'status' => $status
                ];
            });

        return response()->json($workspaces);
    }

    public function requestJoin(Workspace $workspace)
    {
        if ($workspace->user_id === Auth::id()) {
            return response()->json(['message' => 'You are the owner of this workspace.'], 400);
        }

        $existing = $workspace->teamMembers()->where('user_id', Auth::id())->first();
        if ($existing) {
            return response()->json(['message' => 'You have already requested or joined this workspace.'], 400);
        }

        // Add as viewer, status requested
        $workspace->teamMembers()->create([
            'user_id' => Auth::id(),
            'role' => 'Viewer',
            'status' => 'requested'
        ]);

        // Notify the workspace owner
        $workspace->user->notify(new JoinRequestReceived($workspace, Auth::user()));

        return response()->json(['message' => 'Join request sent successfully.'], 200);
    }
}
