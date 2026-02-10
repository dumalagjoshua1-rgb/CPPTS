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

        return view('dashboard', compact('projects'));
    }

    public function store(StoreProjectRequest $request) // Changed Request to StoreProjectRequest
    {
        $validated = $request->validated(); // Changed validation method
        
        $project = Auth::user()->projects()->create($validated);

        return response()->json($project, 201); // Changed return statement
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        
        // Redirect to the first workspace view (activity)
        return redirect()->route('workspace.activity', $project);
    }
}
