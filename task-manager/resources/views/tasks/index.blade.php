<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
</head>
<body>
    <h1>My Tasks</h1>
    <a href="{{ route('tasks.create') }}">Create Task</a>

    @foreach ($tasks as $task)
        <article>
            <h2>{{ $task['title'] }}</h2>
            <p>Status: {{ $task['status'] }}</p>
            <a href="{{ route('tasks.show', $task['id']) }}">View Task</a>
        </article>
    @endforeach
</body>
</html>
