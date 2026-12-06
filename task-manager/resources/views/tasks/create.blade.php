@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
    <h2>Create a New Task</h2>

    <form class="task-form" action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label for="title">Task Title</label>
        <input type="text" id="title" name="title" required>
        <button type="submit">Submit Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Back to Tasks</a>
@endsection
