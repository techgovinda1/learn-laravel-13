@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
    <h2>My Tasks</h2>

    @if (session('success'))
        <p role="status" class="status status-completed">{{ session('success') }}</p>
    @endif

    <div class="task-grid">
        @forelse ($tasks as $task)
            <x-task-card
                :title="$task->title"
                :status="$task->status"
                :priority="$task->priority"
                :url="route('tasks.show', $task->id)"
            />
        @empty
            <p>No tasks available.</p>
        @endforelse
    </div>
@endsection
