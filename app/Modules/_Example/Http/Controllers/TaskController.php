<?php

namespace App\Modules\_Example\Http\Controllers;

use App\Modules\_Example\Http\Requests\StoreTaskRequest;
use App\Modules\_Example\Http\Requests\UpdateTaskRequest;
use App\Modules\_Example\Http\Resources\TaskResource;
use App\Modules\_Example\Models\Task;
use App\Modules\_Example\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TaskController
{
    public function __construct(private readonly TaskService $tasks) {}

    public function index(Request $request): Response
    {
        $tasks = $this->tasks->listFor($request->user());

        return Inertia::render('modules/_example/Pages/Index', [
            // resolve() removes the "data" wrapper, so the page receives a plain list.
            'tasks' => TaskResource::collection($tasks)->resolve($request),
            'remaining' => $this->tasks->countRemaining($tasks),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->tasks->create($request->string('title')->value(), $request->user());

        return to_route('example.tasks.index');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->tasks->changeStatus($task, $request->status());

        return to_route('example.tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $this->tasks->delete($task);

        return to_route('example.tasks.index');
    }
}
