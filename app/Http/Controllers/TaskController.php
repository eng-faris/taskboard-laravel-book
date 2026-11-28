<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Notifications\TaskAssigned;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request, Project $project): RedirectResponse
    {
        Gate::authorize('update', $project);

        $task = $project->tasks()->create($request->validated());

        if ($task->assignee) {
            $task->assignee->notify(new TaskAssigned($task));
        }

        return back()->with('status', 'Task added.');
    }

    public function update(StoreTaskRequest $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $task->update($request->validated());

        return back()->with('status', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return back()->with('status', 'Task deleted.');
    }
}
