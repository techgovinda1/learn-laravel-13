<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()->latest()->orderByDesc('id')->get();

        return view('tasks.index', compact('tasks'));
    }

    public function show(string $id): string
    {
        return "Viewing task ID: {$id}";
    }

    public function create(): View
    {
        return view('tasks.create');
    }

    public function store(Request $request): Response
    {
        $title = $request->input('title');
        abort_unless(is_string($title), 422, 'Provide a task title.');

        return response("Task submitted: {$title}")->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function search(Request $request): Response
    {
        $keyword = $request->query('keyword', '');
        abort_unless(is_string($keyword), 422, 'Provide a single search keyword.');

        return response("Searching for: {$keyword}")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
