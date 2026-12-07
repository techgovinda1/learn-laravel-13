@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <h2>{{ $task->title }}</h2>

    <dl>
        <dt>Owner</dt>
        <dd>{{ $task->user?->name ?? 'Unassigned' }}</dd>
        <dt>Description</dt>
        <dd>{{ $task->description ?? 'Not specified' }}</dd>
        <dt>Status</dt>
        <dd>{{ $task->status }}</dd>
        <dt>Priority</dt>
        <dd>{{ $task->priority }}</dd>
        <dt>Due Date</dt>
        <dd>{{ $task->due_date ?? 'Not specified' }}</dd>
        <dt>Tags</dt>
        <dd>{{ $task->tags->pluck('name')->sort()->implode(', ') ?: 'None' }}</dd>
    </dl>

    @can('update', $task)
        <a href="{{ route('tasks.edit', $task) }}">Edit Task</a>
    @endcan
    @can('delete', $task)
        <form class="delete-form" action="{{ route('tasks.destroy', $task) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete Task</button>
        </form>
    @endcan
    <a href="{{ route('tasks.index') }}">Back to Tasks</a>
@endsection
