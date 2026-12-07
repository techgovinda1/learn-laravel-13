<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Task Manager')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <h1>Task Management System</h1>
            <nav aria-label="Main navigation">
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('tasks.index') }}" @if (request()->routeIs('tasks.index')) aria-current="page" @endif>Tasks</a>
                    <a href="{{ route('tasks.create') }}" @if (request()->routeIs('tasks.create')) aria-current="page" @endif>Create Task</a>
                    <a href="{{ route('profile') }}">Profile</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="container">
        <p>Task Manager · Laravel 13</p>
    </footer>
</body>
</html>
