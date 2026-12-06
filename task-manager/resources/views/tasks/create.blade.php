@extends('layouts.app')

@section('title', 'Create Task')

@section('content')
    <h2>Create a New Task</h2>

    <form class="task-form" action="{{ route('tasks.store') }}" method="POST">
        @csrf
        @include('tasks.form', ['task' => null])
        <button type="submit">Create Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Back to Tasks</a>
@endsection
