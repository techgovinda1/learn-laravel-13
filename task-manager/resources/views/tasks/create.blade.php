<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Task</title>
</head>
<body>
    <h1>Create a New Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label for="title">Task Title</label>
        <input type="text" id="title" name="title" required>
        <button type="submit">Submit Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Back to Tasks</a>
</body>
</html>
