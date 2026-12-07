<?php

namespace App\Http\Controllers;

use App\Events\TaskCompleted;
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
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = ['Pending', 'In Progress', 'Completed'];
        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in($statuses)],
            'tag' => ['nullable', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            throw (new ValidationException($validator))->redirectTo(route('tasks.index'));
        }

        $filters = $validator->validated();
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;
        $tagId = $filters['tag'] ?? null;
        $query = $request->user()->tasks()->with('tags');

        if ($search !== '') {
            $query->where('title', 'like', '%'.$search.'%');
        }

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($tagId !== null) {
            $query->whereHas('tags', fn ($tags) => $tags->whereKey($tagId));
        }

        $tasks = $query->latest()->orderByDesc('id')->paginate(10)->withQueryString();
        $tags = Tag::query()->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'tags', 'statuses', 'search', 'status', 'tagId'));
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
            $wasCompleted = $lockedTask->status === 'Completed';

            $lockedTask->update(Arr::except($validated, ['tag_ids']));
            $lockedTask->tags()->sync($validated['tag_ids'] ?? []);

            if (! $wasCompleted && $lockedTask->status === 'Completed' && $lockedTask->user_id !== null) {
                event(new TaskCompleted($lockedTask->id, $lockedTask->user_id, $lockedTask->title));
            }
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
