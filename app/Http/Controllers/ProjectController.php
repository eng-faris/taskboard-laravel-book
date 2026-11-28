<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Jobs\SendProjectDigest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $projects = Project::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->withCount('tasks')
            ->latest()
            ->get();

        return view('projects.index', ['projects' => $projects]);
    }

    public function create()
    {
        Gate::authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        Gate::authorize('create', Project::class);

        $project = $request->user()->projects()->create($request->validated());

        return redirect()->route('projects.show', $project)->with('status', 'Project created.');
    }

    public function show(Project $project)
    {
        Gate::authorize('view', $project);

        $tasks = $project->tasks()
            ->whereNull('parent_id')
            ->with(['subtasks', 'assignee', 'tags'])
            ->get();

        return view('projects.show', ['project' => $project, 'tasks' => $tasks]);
    }

    public function destroy(Project $project): RedirectResponse
    {
        Gate::authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')->with('status', 'Project deleted.');
    }

    public function digest(Project $project): RedirectResponse
    {
        Gate::authorize('view', $project);

        SendProjectDigest::dispatch($project);

        return back()->with('status', 'Digest queued.');
    }
}
