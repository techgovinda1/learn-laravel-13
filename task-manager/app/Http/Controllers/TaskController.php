<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()->latest()->orderByDesc('id')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(Task $task): View
    {
        return view('tasks.show', compact('task'));
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Task::create($request->validate($this->rules()));

        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function edit(Task $task): View
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($request->validate($this->rules()));

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    public function search(Request $request): Response
    {
        $keyword = $request->query('keyword', '');
        abort_unless(is_string($keyword), 422, 'Provide a single search keyword.');

        return response("Searching for: {$keyword}")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /** @return array<string, list<string>> */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:Pending,In Progress,Completed'],
            'priority' => ['required', 'in:Low,Normal,High'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
