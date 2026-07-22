<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use App\Models\TeamMember;
use App\Models\User;
use App\Notifications\InvitationReceived;
use App\Notifications\ProjectRemoved;
use App\Notifications\JoinRequestRejected;
use App\Notifications\JoinRequestApproved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index(Workspace $workspace)
    {
        $this->authorize('viewAny', [TeamMember::class, $workspace]);

        // Ensure workspace owner is in the team as PM (for older workspaces)
        if (!$workspace->teamMembers()->where('user_id', $workspace->user_id)->exists()) {
            $workspace->teamMembers()->create([
                'user_id' => $workspace->user_id,
                'role' => 'pm',
                'status' => 'accepted',
                'joined_at' => $workspace->created_at
            ]);
        }

        $members = $workspace->teamMembers()->with('user')->get();
        return response()->json($members);
    }

    public function store(Request $request, Workspace $workspace)
    {
        $this->authorize('create', [TeamMember::class, $workspace]);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|string|max:50',
            'project_ids' => 'nullable|array',
            'project_ids.*' => 'exists:projects,id',
            'permissions' => 'nullable|array'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($workspace->teamMembers()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'User already in team'], 422);
        }

        $member = $workspace->teamMembers()->create([
            'user_id' => $user->id,
            'role' => $validated['role'],
            'project_ids' => $validated['project_ids'] ?? [],
            'permissions' => isset($validated['permissions']) ? $validated['permissions'] : null,
            'status' => 'pending'
        ]);

        // Send Notification
        // Temporarily passing workspace instead of project to InvitationReceived
        $user->notify(new InvitationReceived($workspace, auth()->user()));

        return response()->json($member, 201);
    }

    public function acceptInvite(Workspace $workspace)
    {
        $member = $workspace->teamMembers()
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $member->update([
            'status' => 'accepted',
            'joined_at' => now()
        ]);

        // Update notification data to reflect acceptance
        $notification = auth()->user()->notifications()
            ->where('type', \App\Notifications\InvitationReceived::class)
            ->get()
            ->first(function($notif) use ($workspace) {
                $data = $notif->data;
                return isset($data['type']) && $data['type'] === 'invitation' && 
                       ((isset($data['project_id']) && $data['project_id'] == $workspace->id) || 
                        (isset($data['workspace_id']) && $data['workspace_id'] == $workspace->id));
            });

        if ($notification) {
            $notification->update([
                'data' => array_merge($notification->data, ['responded' => 'accepted', 'accepted' => true]),
                'read_at' => now()
            ]);
        }

        return redirect()->route('workspaces.show', $workspace)
            ->with('success', 'You have joined the workspace!');
    }

    public function denyInvite(Workspace $workspace)
    {
        $member = $workspace->teamMembers()
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $member->update([
            'status' => 'declined'
        ]);

        // Update notification data to reflect denial
        $notification = auth()->user()->notifications()
            ->where('type', \App\Notifications\InvitationReceived::class)
            ->get()
            ->first(function($notif) use ($workspace) {
                $data = $notif->data;
                return isset($data['type']) && $data['type'] === 'invitation' && 
                       ((isset($data['project_id']) && $data['project_id'] == $workspace->id) || 
                        (isset($data['workspace_id']) && $data['workspace_id'] == $workspace->id));
            });

        if ($notification) {
            $notification->update([
                'data' => array_merge($notification->data, ['responded' => 'denied', 'accepted' => false]),
                'read_at' => now()
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Invitation declined.');
    }

    public function update(Request $request, TeamMember $member)
    {
        $this->authorize('update', $member);

        $validated = $request->validate([
            'role' => 'required|string|max:50',
            'project_ids' => 'nullable|array',
            'project_ids.*' => 'exists:projects,id',
            'permissions' => 'nullable|array'
        ]);

        $oldProjectIds = $member->project_ids ?? [];
        $newProjectIds = $validated['project_ids'] ?? [];

        $updateData = [
            'role' => $validated['role'],
            'project_ids' => $newProjectIds,
            'permissions' => isset($validated['permissions']) ? $validated['permissions'] : null
        ];

        $member->update($updateData);

        // Check for newly assigned projects
        $assignedIds = array_diff($newProjectIds, $oldProjectIds);
        if (!empty($assignedIds)) {
            $assignedProjects = \App\Models\Project::whereIn('id', $assignedIds)->get();
            foreach ($assignedProjects as $proj) {
                $member->user->notify(new \App\Notifications\ProjectAssigned($proj->name));
            }
        }

        // Check for unassigned projects
        $unassignedIds = array_diff($oldProjectIds, $newProjectIds);
        if (!empty($unassignedIds)) {
            $unassignedProjects = \App\Models\Project::whereIn('id', $unassignedIds)->get();
            foreach ($unassignedProjects as $proj) {
                $member->user->notify(new \App\Notifications\ProjectUnassigned($proj->name));
            }
        }

        return response()->json($member);
    }

    public function destroy(TeamMember $member)
    {
        \Illuminate\Support\Facades\Log::info('Attempting to remove member', ['id' => $member->id, 'workspace_id' => $member->workspace_id]);
        try {
            $this->authorize('delete', $member);

            $user = $member->user;
            $workspaceName = $member->workspace->name;

            $member->delete();

            // Send Removal Notification
            $user->notify(new ProjectRemoved($workspaceName));

            return response()->json(['message' => 'Member removed']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Member removal error', ['error' => $e->getMessage()]);
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }

    public function approveRequest(TeamMember $member)
    {
        $this->authorize('update', $member);
        
        $member->update([
            'status' => 'accepted',
            'joined_at' => now()
        ]);

        // Notify user about approval
        $member->user->notify(new JoinRequestApproved($member->workspace));

        return response()->json(['message' => 'Request approved successfully.']);
    }

    public function rejectRequest(TeamMember $member)
    {
        $this->authorize('delete', $member);
        
        $user = $member->user;
        $workspaceName = $member->workspace->name;
        
        $member->delete();

        // Notify user about rejection
        $user->notify(new JoinRequestRejected($workspaceName));

        return response()->json(['message' => 'Request rejected successfully.']);
    }
}
