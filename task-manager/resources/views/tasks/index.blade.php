@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
    <h2>My Tasks</h2>

    @if (session('success'))
        <p role="status" class="status status-completed">{{ session('success') }}</p>
    @endif

    <form class="task-form" method="GET" action="{{ route('tasks.index') }}">
        <label for="q">Search titles</label>
        <input id="q" name="q" value="{{ $search }}" maxlength="100">
        @error('q')
            <span class="field-error">{{ $message }}</span>
        @enderror

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">All statuses</option>
            @foreach ($statuses as $option)
                <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
            @endforeach
        </select>
        @error('status')
            <span class="field-error">{{ $message }}</span>
        @enderror

        <label for="tag">Tag</label>
        <select id="tag" name="tag">
            <option value="">All tags</option>
            @foreach ($tags as $tag)
                <option value="{{ $tag->id }}" @selected((string) $tagId === (string) $tag->id)>{{ $tag->name }}</option>
            @endforeach
        </select>
        @error('tag')
            <span class="field-error">{{ $message }}</span>
        @enderror

        <button type="submit">Apply filters</button>
        <a href="{{ route('tasks.index') }}">Clear filters</a>
    </form>

    <div class="task-grid">
        @forelse ($tasks as $task)
            <x-task-card
                :title="$task->title"
                :status="$task->status"
                :priority="$task->priority"
                :tags="$task->tags->pluck('name')->sort()->implode(', ')"
                :url="route('tasks.show', $task->id)"
            />
        @empty
            <p>No tasks available.</p>
        @endforelse
    </div>

    @if ($tasks->hasPages())
        <nav aria-label="Task pages">
            @if ($tasks->previousPageUrl())
                <a href="{{ $tasks->previousPageUrl() }}" rel="prev">Previous</a>
            @endif
            <span>Page {{ $tasks->currentPage() }} of {{ $tasks->lastPage() }}</span>
            @if ($tasks->nextPageUrl())
                <a href="{{ $tasks->nextPageUrl() }}" rel="next">Next</a>
            @endif
        </nav>
    @endif
@endsection
