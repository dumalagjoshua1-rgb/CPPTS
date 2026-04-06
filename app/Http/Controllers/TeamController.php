<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TeamMember;
use App\Models\User;
use App\Notifications\InvitationReceived;
use App\Notifications\ProjectRemoved;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index(Project $project)
    {
        $this->authorize('viewAny', [TeamMember::class, $project]);

        // Ensure project owner is in the team as PM (for older projects)
        if (!$project->teamMembers()->where('user_id', $project->user_id)->exists()) {
            $project->teamMembers()->create([
                'user_id' => $project->user_id,
                'role' => 'pm',
                'status' => 'accepted',
                'joined_at' => $project->created_at
            ]);
        }

        $members = $project->teamMembers()->with('user')->get();
        return response()->json($members);
    }

    public function store(Request $request, Project $project)
    {
        $this->authorize('create', [TeamMember::class, $project]);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|string'
        ]);

        $user = User::where('email', $validated['email'])->first();

        if ($project->teamMembers()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'User already in team'], 422);
        }

        $member = $project->teamMembers()->create([
            'user_id' => $user->id,
            'role' => $validated['role'],
            'status' => 'pending'
        ]);

        // Send Notification
        $user->notify(new InvitationReceived($project, auth()->user()));

        return response()->json($member, 201);
    }

    public function acceptInvite(Project $project)
    {
        $member = $project->teamMembers()
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        $member->update([
            'status' => 'accepted',
            'joined_at' => now()
        ]);

        // Update notification data to reflect acceptance
        $notification = auth()->user()->notifications()
            ->where('data->project_id', $project->id)
            ->where('data->type', 'invitation')
            ->first();

        if ($notification) {
            $data = $notification->data;
            $data['accepted'] = true;
            $notification->data = $data;
            $notification->save();
        }

        return redirect()->route('workspace.activity', $project->id)
            ->with('success', 'You have joined the project!');
    }

    public function update(Request $request, TeamMember $member)
    {
        $this->authorize('update', $member);

        $validated = $request->validate([
            'role' => 'required|string|in:pm,engineer,contractor,client,viewer'
        ]);

        $member->update($validated);

        return response()->json($member);
    }

    public function destroy(TeamMember $member)
    {
        \Illuminate\Support\Facades\Log::info('Attempting to remove member', ['id' => $member->id, 'project_id' => $member->project_id]);
        try {
            $this->authorize('delete', $member);

            $user = $member->user;
            $projectName = $member->project->name;

            $member->delete();

            // Send Removal Notification
            $user->notify(new ProjectRemoved($projectName));

            return response()->json(['message' => 'Member removed']);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Member removal error', ['error' => $e->getMessage()]);
            return response()->json(['message' => $e->getMessage()], 403);
        }
    }
}
