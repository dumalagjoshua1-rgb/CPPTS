<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $ownedProjects = $user->projects()->latest()->get();
        $memberProjects = $user->memberProjects()->latest()->get();

        $projects = $ownedProjects->merge($memberProjects)->unique('id')->sortByDesc('created_at');

        // Lazy-sync progress for dashboard accuracy
        $projects->each->syncProgress();

        return view('dashboard', compact('projects'));
    }

    public function store(StoreProjectRequest $request) // Changed Request to StoreProjectRequest
    {
        $validated = $request->validated(); // Changed validation method

        $project = Auth::user()->projects()->create($validated);

        // Automatically assign creator as Project Manager
        $project->teamMembers()->create([
            'user_id' => Auth::id(),
            'role' => 'pm',
            'status' => 'accepted',
            'joined_at' => now(),
        ]);

        $project->syncProgress();

        return response()->json($project, 201);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->syncProgress();

        // Redirect to the first workspace view (activity)
        return redirect()->route('workspace.activity', $project);
    }
}
