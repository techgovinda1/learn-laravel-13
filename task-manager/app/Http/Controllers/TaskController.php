<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = $request->user()->tasks()->latest()->orderByDesc('id')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task): View
    {
        Gate::authorize('view', $task);

        $task->load('tags');

        return view('tasks.show', compact('task'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        Gate::authorize('update', $task);

        $tags = Tag::query()->orderBy('name')->get();
        $selectedTagIds = $task->tags()->pluck('tags.id')->all();

        return view('tasks.edit', compact('task', 'tags', 'selectedTagIds'));
    }

    public function update(StoreTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($task, $validated): void {
            $lockedTask = Task::query()->lockForUpdate()->findOrFail($task->id);
            $lockedTask->update(Arr::except($validated, ['tag_ids']));
            $lockedTask->tags()->sync($validated['tag_ids'] ?? []);
        });

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    public function search(Request $request): Response
    {
        $keyword = $request->query('keyword', '');
        abort_unless(is_string($keyword), 422, 'Provide a single search keyword.');

        return response("Searching for: {$keyword}")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
