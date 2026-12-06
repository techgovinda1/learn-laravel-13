@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h2>Edit Task</h2>

    <form class="task-form" action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        @include('tasks.form', ['task' => $task])
        <button type="submit">Save Changes</button>
    </form>

    <a href="{{ route('tasks.show', $task) }}">Back to Task</a>
@endsection
